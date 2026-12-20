(function () {
  // Sticky header compact mode (icon-only phone on scroll)
  const siteHeader = document.querySelector("header.header");
  if (siteHeader) {
    const compactAt = 24;
    const syncHeaderCompact = () => {
      siteHeader.classList.toggle("is-compact", window.scrollY > compactAt);
    };
    syncHeaderCompact();
    window.addEventListener("scroll", syncHeaderCompact, { passive: true });
  }

  // Mobile Slide-Over Sidebar
  const menuBtn = document.getElementById("menuBtn");
  const mobileDrawer = document.getElementById("mobileDrawer");
  const mobileBackdrop = document.getElementById("mobileBackdrop");
  if (menuBtn && mobileDrawer) {
    menuBtn.addEventListener("click", () => {
      mobileDrawer.classList.toggle("open");
      if (mobileBackdrop) mobileBackdrop.classList.toggle("open");
    });
  }
  window.aramisCloseMenu = function () {
    if (mobileDrawer) mobileDrawer.classList.remove("open");
    if (mobileBackdrop) mobileBackdrop.classList.remove("open");
  };

  // Select service/package & scroll to admission form (or hand off to the external request system)
  window.aramisSelectService = function (val) {
    if (typeof AramisConfig !== "undefined" && AramisConfig.referralUrl) {
      if (AramisConfig.referralNewTab) {
        window.open(AramisConfig.referralUrl, "_blank", "noopener");
      } else {
        window.location.href = AramisConfig.referralUrl;
      }
      return;
    }
    const sel = document.getElementById("fService");
    const notes = document.getElementById("fNotes");
    if (sel) {
      let found = false;
      for (const opt of sel.options) {
        if (opt.value === val) {
          sel.value = val;
          found = true;
          break;
        }
      }
      if (!found) {
        sel.value = "سایر خدمات";
        if (notes && !notes.value.includes(val)) {
          notes.value = "خدمت انتخابی: " + val + (notes.value ? "\n" + notes.value : "");
        }
      }
    }
    const target = document.getElementById("admission");
    if (target) target.scrollIntoView({ behavior: "smooth" });
  };

  // Aparat video playlist switcher
  window.aramisSetVideo = function (btn, title, embedUrl) {
    document.querySelectorAll(".vid-item").forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    const box = document.getElementById("aparatPlayerBox");
    if (!box) return;
    if (embedUrl) {
      box.innerHTML = `<iframe src="${embedUrl}" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true" title="${title}"></iframe>`;
    } else {
      box.innerHTML = `<div class="aparat-inner"><h3 style="font-size:1.1rem;margin-bottom:6px;">${title}</h3><p style="font-size:0.84rem;color:#cbe4e6;">لینک Embed آپارات این ویدئو را از بخش «تنظیمات آرامیس» وارد کنید.</p></div>`;
    }
  };

  // Optional Map Location Picker (labeled "ثبت موقعیت روی نقشه", zero auto geolocation)
  let mapInstance = null;
  let mapMarker = null;
  const toggleMapBtn = document.getElementById("toggleMapBtn");
  const clearLocBtn = document.getElementById("clearLocBtn");
  const myLocBtn = document.getElementById("myLocBtn");
  const mapWrap = document.getElementById("mapWrap");
  const locStatus = document.getElementById("locStatus");
  const fLat = document.getElementById("fLat");
  const fLng = document.getElementById("fLng");

  function setPickedLocation(lat, lng) {
    if (!fLat || !fLng) return;
    fLat.value = lat.toFixed(6);
    fLng.value = lng.toFixed(6);
    if (!mapMarker) {
      mapMarker = L.marker([lat, lng], { draggable: true }).addTo(mapInstance);
      mapMarker.on("dragend", () => {
        const p = mapMarker.getLatLng();
        setPickedLocation(p.lat, p.lng);
      });
    } else {
      mapMarker.setLatLng([lat, lng]);
    }
    if (locStatus) {
      locStatus.innerHTML = `✓ موقعیت روی نقشه ثبت شد: <strong dir="ltr">${fLat.value}, ${fLng.value}</strong>`;
    }
    if (clearLocBtn) clearLocBtn.style.display = "inline-flex";
  }

  if (toggleMapBtn && mapWrap) {
    toggleMapBtn.addEventListener("click", () => {
      const isHidden = mapWrap.style.display === "none";
      mapWrap.style.display = isHidden ? "block" : "none";
      toggleMapBtn.textContent = isHidden ? "بستن نقشه" : "📍 ثبت موقعیت روی نقشه";
      if (isHidden && !mapInstance && typeof L !== "undefined") {
        mapInstance = L.map("aramisMap").setView([35.7575, 51.4100], 12);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
          maxZoom: 19,
          attribution: "© نقشه تهران",
        }).addTo(mapInstance);
        mapInstance.on("click", (ev) => setPickedLocation(ev.latlng.lat, ev.latlng.lng));
      }
      if (isHidden && mapInstance) {
        setTimeout(() => {
          mapInstance.invalidateSize();
          mapWrap.scrollIntoView({ behavior: "smooth", block: "center" });
        }, 160);
      }
    });
  }

  if (clearLocBtn) {
    clearLocBtn.addEventListener("click", () => {
      if (fLat) fLat.value = "";
      if (fLng) fLng.value = "";
      if (mapMarker && mapInstance) {
        mapInstance.removeLayer(mapMarker);
        mapMarker = null;
      }
      clearLocBtn.style.display = "none";
      if (locStatus) locStatus.textContent = "موقعیت حذف شد. در صورت تمایل دوباره روی نقشه کلیک کنید.";
    });
  }

  if (myLocBtn) {
    myLocBtn.addEventListener("click", () => {
      if (!navigator.geolocation) {
        if (locStatus) locStatus.textContent = "مرورگر از موقعیت‌یابی پشتیبانی نمی‌کند؛ لطفاً دستی روی نقشه کلیک کنید.";
        return;
      }
      if (locStatus) locStatus.textContent = "در حال دریافت موقعیت شما...";
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const { latitude, longitude } = pos.coords;
          if (mapInstance) mapInstance.setView([latitude, longitude], 15);
          setPickedLocation(latitude, longitude);
        },
        () => {
          if (locStatus) locStatus.textContent = "دسترسی موقعیت داده نشد؛ می‌توانید به‌سادگی روی نقشه کلیک کنید.";
        }
      );
    });
  }

  // Conditional CAPTCHA helpers (3 attempts in 30 minutes per browser/IP)
  const captchaBox = document.getElementById("captchaBox");
  const captchaLabel = document.getElementById("captchaLabel");
  const fCaptcha = document.getElementById("fCaptcha");
  const fCaptchaToken = document.getElementById("fCaptchaToken");
  const refreshCaptchaBtn = document.getElementById("refreshCaptchaBtn");

  function getRecentAttempts() {
    try {
      const now = Date.now();
      const list = JSON.parse(localStorage.getItem("aramis_submits") || "[]");
      const fresh = list.filter((ts) => now - ts < 30 * 60 * 1000);
      localStorage.setItem("aramis_submits", JSON.stringify(fresh));
      return fresh;
    } catch (_) {
      return [];
    }
  }

  function recordAttempt() {
    try {
      const fresh = getRecentAttempts();
      fresh.push(Date.now());
      localStorage.setItem("aramis_submits", JSON.stringify(fresh));
    } catch (_) {}
  }

  async function parseAjaxPayload(res) {
    const text = await res.text();
    const trimmed = String(text || "").trim();
    if (trimmed === "-1" || trimmed === "0") {
      return { expired: true, json: null };
    }
    try {
      const json = JSON.parse(trimmed);
      if (json === -1 || json === 0) {
        return { expired: true, json: null };
      }
      return { expired: res.status === 403, json };
    } catch (_) {
      return { expired: res.status === 403, json: null };
    }
  }

  async function refreshLeadNonce() {
    if (typeof AramisConfig === "undefined") return null;
    const fd = new FormData();
    fd.append("action", "aramis_refresh_lead_nonce");
    try {
      const res = await fetch(AramisConfig.ajaxUrl, {
        method: "POST",
        body: fd,
        credentials: "same-origin",
        cache: "no-store",
      });
      const parsed = await parseAjaxPayload(res);
      const nonce = parsed.json && parsed.json.success && parsed.json.data && parsed.json.data.nonce;
      if (nonce) {
        AramisConfig.nonce = nonce;
        return nonce;
      }
    } catch (_) {}
    return AramisConfig.nonce || null;
  }

  async function postLeadAjax(fields) {
    const send = async () => {
      const fd = new FormData();
      Object.keys(fields).forEach((key) => fd.append(key, fields[key]));
      fd.append("nonce", AramisConfig.nonce);
      const res = await fetch(AramisConfig.ajaxUrl, {
        method: "POST",
        body: fd,
        credentials: "same-origin",
        cache: "no-store",
      });
      return parseAjaxPayload(res);
    };

    await refreshLeadNonce();
    let parsed = await send();
    if (parsed.expired || !parsed.json) {
      await refreshLeadNonce();
      parsed = await send();
    }
    return parsed;
  }

  async function loadCaptcha() {
    if (!captchaBox || typeof AramisConfig === "undefined") return;
    try {
      const parsed = await postLeadAjax({ action: "aramis_get_captcha" });
      const json = parsed.json;
      if (json && json.success) {
        captchaBox.style.display = "block";
        if (captchaLabel) captchaLabel.textContent = "سوال امنیتی: " + json.data.question;
        if (fCaptchaToken) fCaptchaToken.value = json.data.token;
        if (fCaptcha) fCaptcha.value = "";
      }
    } catch (_) {}
  }

  if (refreshCaptchaBtn) {
    refreshCaptchaBtn.addEventListener("click", loadCaptcha);
  }
  if (getRecentAttempts().length >= 3) {
    loadCaptcha();
  }

  // Admission Form AJAX Submission -> WordPress Lead CRM + Kavenegar SMS
  const form = document.getElementById("admissionForm");
  if (form && typeof AramisConfig !== "undefined") {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const okBox = document.getElementById("formOk");
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "در حال ثبت درخواست...";
      }

      const fields = {
        action: "aramis_submit_lead",
        name: document.getElementById("fName")?.value.trim() || "",
        phone: document.getElementById("fPhone")?.value.trim() || "",
        service: document.getElementById("fService")?.value || "",
        area: document.getElementById("fArea")?.value || "",
        notes: document.getElementById("fNotes")?.value.trim() || "",
        lat: fLat?.value || "",
        lng: fLng?.value || "",
      };
      if (fCaptchaToken?.value) {
        fields.captcha_token = fCaptchaToken.value;
        fields.captcha_answer = fCaptcha?.value.trim() || "";
      }

      try {
        const parsed = await postLeadAjax(fields);
        const json = parsed.json;
        if (!json) {
          throw new Error("invalid_ajax_payload");
        }
        if (okBox) {
          okBox.style.display = "block";
          if (json.success) {
            recordAttempt();
            okBox.style.background = "#ecfdf5";
            okBox.style.color = "#065f46";
            okBox.textContent = "✓ " + json.data.message;
            form.reset();
            if (getRecentAttempts().length >= 3) {
              loadCaptcha();
            } else if (captchaBox) {
              captchaBox.style.display = "none";
            }
          } else {
            okBox.style.background = "#fef2f2";
            okBox.style.color = "#991b1b";
            okBox.textContent = json.data?.message || "خطا در ثبت درخواست.";
            if (json.data?.require_captcha && captchaBox) {
              captchaBox.style.display = "block";
              if (captchaLabel) captchaLabel.textContent = "سوال امنیتی: " + json.data.captcha_question;
              if (fCaptchaToken) fCaptchaToken.value = json.data.captcha_token;
              if (fCaptcha) {
                fCaptcha.value = "";
                fCaptcha.focus();
              }
            }
          }
        }
      } catch (err) {
        if (okBox) {
          okBox.style.display = "block";
          okBox.style.background = "#fef2f2";
          okBox.style.color = "#991b1b";
          okBox.textContent = "خطای ارتباط با سرور. لطفاً با شماره تماس مرکز در ارتباط باشید.";
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = "ثبت نهایی درخواست";
        }
      }
    });
  }
})();
