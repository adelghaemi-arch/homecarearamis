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
    const frame = wp.media({
      title: "انتخاب فایل از کتابخانه رسانه",
      button: { text: "انتخاب فایل" },
      multiple: false,
    });
    frame.on("select", function () {
      const attachment = frame.state().get("selection").first().toJSON();
      $("#" + inputId).val(attachment.url);
    });
    frame.open();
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
