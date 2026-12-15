(function ($) {
  // Tab switching
  $(".aramis-tab-btn").on("click", function () {
    const target = $(this).data("tab");
    $(".aramis-tab-btn").removeClass("active");
    $(this).addClass("active");
    $(".aramis-panel").removeClass("active");
    $("#panel-" + target).addClass("active");
    try {
      localStorage.setItem("aramis_admin_tab", target);
    } catch (_) {}
  });

  // Restore last active tab
  try {
    const saved = localStorage.getItem("aramis_admin_tab");
    if (saved && $("#panel-" + saved).length) {
      $('.aramis-tab-btn[data-tab="' + saved + '"]').trigger("click");
    }
  } catch (_) {}

  // WordPress Media Library uploader
  $(".aramis-upload-btn").on("click", function (e) {
    e.preventDefault();
    const inputId = $(this).data("target");
    const requiredMime = $(this).data("mime") || "";
    const frame = wp.media({
      title: requiredMime ? "انتخاب PDF بروشور" : "انتخاب فایل از کتابخانه رسانه",
      button: { text: "انتخاب فایل" },
      library: requiredMime ? { type: "application" } : {},
      multiple: false,
    });
    frame.on("select", function () {
      const attachment = frame.state().get("selection").first().toJSON();
      if (requiredMime && attachment.mime !== requiredMime) {
        window.alert("برای این گزینه فقط فایل PDF مجاز است.");
        return;
      }
      $("#" + inputId).val(attachment.url).trigger("change");
    });
    frame.open();
  });

  $(".aramis-clear-media-btn").on("click", function (e) {
    e.preventDefault();
    const inputId = $(this).data("target");
    const input = $("#" + inputId);
    if (!input.length) return;
    input.val("").trigger("change");
  });
  // Test Kavenegar SMS button
  $("#aramisTestSmsBtn").on("click", function () {
    const btn = $(this);
    const out = $("#aramisTestSmsResult");
    btn.prop("disabled", true).text("در حال ارسال تست...");
    out.text("");
    $.post(ajaxurl, {
      action: "aramis_test_kavenegar_sms",
      nonce: btn.data("nonce"),
    })
      .done(function (res) {
        out.css("color", res.success ? "#065f46" : "#991b1b").text(res.data?.message || "پاسخ نامشخص");
      })
      .fail(function () {
        out.css("color", "#991b1b").text("خطا در ارتباط با سرور وردپرس.");
      })
      .always(function () {
        btn.prop("disabled", false).text("ارسال پیامک تست (بعد از ذخیره تنظیمات)");
      });
  });
})(jQuery);

/* ------------------------------------------------------------------
 * Color theme picker + live palette preview (v3.0.0)
 * ---------------------------------------------------------------- */
(function ($) {
  const config = window.AramisPalettes || { themes: {}, custom: {} };
  const $cards = $(".aramis-palette-card");
  if (!$cards.length) return;

  const $preview = $("#aramisPalettePreview");
  const $customCard = $('.aramis-palette-card[data-palette="custom"]');

  function hexToRgb(hex) {
    hex = String(hex || "").replace("#", "").trim();
    if (hex.length === 3) hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
    if (hex.length !== 6 || !/^[0-9a-f]{6}$/i.test(hex)) return [11, 110, 117];
    return [parseInt(hex.substr(0, 2), 16), parseInt(hex.substr(2, 2), 16), parseInt(hex.substr(4, 2), 16)];
  }
  function mix(a, b, ratio) {
    const A = hexToRgb(a);
    const B = hexToRgb(b);
    const out = A.map((v, i) => Math.round(v + (B[i] - v) * ratio));
    return "#" + out.map((v) => ("0" + v.toString(16)).slice(-2)).join("");
  }
  function customTokens() {
    const primary = $("#aramisPrimaryColor").val() || "#0b6e75";
    const dark = $("#aramisPrimaryDark").val() || "#074e53";
    return {
      primary: primary,
      primary_dark: dark,
      accent: mix(primary, "#ffffff", 0.18),
      primary_light: mix(primary, "#ffffff", 0.88),
      primary_soft: mix(primary, "#ffffff", 0.95),
      text: mix(dark, "#0b1a24", 0.72),
      muted: mix(dark, "#64748b", 0.55),
      border: mix(primary, "#ffffff", 0.9),
      footer_bg: mix(dark, "#04161a", 0.6),
      footer_text: mix(dark, "#cbd5e1", 0.78),
    };
  }
  function selectedKey() {
    const checked = $('input[name="aramis_theme_options[color_theme]"]:checked');
    return checked.length ? checked.val() : "aramis_teal";
  }
  function paint() {
    if (!$preview.length) return;
    const key = selectedKey();
    const tokens = key === "custom" ? customTokens() : config.themes[key] || config.custom || {};
    const map = {
      "--aramis-pv-primary": tokens.primary,
      "--aramis-pv-dark": tokens.primary_dark,
      "--aramis-pv-light": tokens.primary_light,
      "--aramis-pv-soft": tokens.primary_soft,
      "--aramis-pv-text": tokens.text,
      "--aramis-pv-muted": tokens.muted,
      "--aramis-pv-border": tokens.border,
      "--aramis-pv-footer": tokens.footer_bg,
      "--aramis-pv-footer-text": tokens.footer_text,
    };
    Object.keys(map).forEach((name) => {
      if (map[name]) $preview[0].style.setProperty(name, map[name]);
    });
    // Keep the little swatches of the custom card in sync
    if ($customCard.length) {
      const t = customTokens();
      $customCard
        .find(".aramis-swatch-row i")
        .each(function (i) {
          const colors = [t.primary, t.primary_dark, t.accent, t.primary_light, t.footer_bg];
          $(this).css("background", colors[i]);
        });
    }
  }

  $cards.on("click", function () {
    $cards.removeClass("selected");
    $(this).addClass("selected");
    $(this).find('input[type="radio"]').prop("checked", true);
    paint();
  });

  $("#aramisPrimaryColor, #aramisPrimaryDark").on("input change", function () {
    if ($customCard.length) {
      $cards.removeClass("selected");
      $customCard.addClass("selected");
      $customCard.find('input[type="radio"]').prop("checked", true);
    }
    paint();
  });

  paint();
})(jQuery);

/* Keep the selected settings tab visible inside the grouped, scrollable menu (v3.1.0) */
(function () {
  document.querySelectorAll(".aramis-tab-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      try { btn.scrollIntoView({ block: "nearest" }); } catch (_) {}
    });
  });
})();
