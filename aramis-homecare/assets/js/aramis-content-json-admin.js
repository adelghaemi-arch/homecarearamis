/* Aramis content JSON workspace. No native editor form inputs are submitted. */
(() => {
  'use strict';
  const labels = {
    title: 'عنوان', slug: 'نامک', excerpt: 'خلاصهٔ محتوا', content: 'متن اصلی',
    seo_title: 'عنوان سئو', meta_description: 'توضیح متا', focus_keyword: 'عبارت کانونی',
    related_keywords: 'عبارت‌های مرتبط', geo_summary: 'خلاصهٔ GEO',
    geo_primary_service: 'خدمت یا موضوع GEO', geo_target_area: 'محدودهٔ GEO',
    geo_entity_name: 'نام موجودیت GEO', canonical_url: 'آدرس مرجع',
    robots_directive: 'دستور ایندکس', featured_image: 'تصویر شاخص',
    work_timeline: 'سوابق کاری', credentials_timeline: 'مدارک و دوره‌ها',
    categories: 'دسته‌ها', tags: 'برچسب‌ها', activities: 'حوزه‌های فعالیت'
  };
  const bound = new WeakSet();
  function bind(panel) {
    if (bound.has(panel)) return;
    bound.add(panel);
    const find = (name) => panel.querySelector(name);
    const tabs = Array.from(panel.querySelectorAll('[data-json-tab]'));
    const panes = Array.from(panel.querySelectorAll('[data-json-pane]'));
    const message = find('[data-json-message]');
    const input = find('[data-json-input]');
    const mode = find('[data-json-mode]');
    const file = find('[data-json-file]');
    const review = find('[data-json-preview]');
    const diff = find('[data-json-diff]');
    const note = find('[data-json-preview-note]');
    const result = find('[data-json-result]');
    const postForm = panel.closest('form#post') || document.querySelector('form#post');
    const lockKey = 'aramis-content-json-inline-' + panel.dataset.source;
    let nativeDirty = false;
    let busy = false;
    let locked = false;
    let lockAfterSave = false;
    let generation = 0;
    let token = '';
    let frozen = null;

    function say(text, tone = 'info') {
      message.textContent = text;
      message.dataset.tone = tone;
    }
    function select(name, focus = false) {
      for (const tab of tabs) {
        const on = tab.dataset.jsonTab === name;
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        if (on && focus) tab.focus();
      }
      for (const pane of panes) pane.hidden = pane.dataset.jsonPane !== name;
    }
    function resetPreview() {
      generation += 1;
      token = '';
      frozen = null;
      diff.replaceChildren();
      note.textContent = '';
      review.hidden = true;
    }
    function selectInput(text) {
      input.value = text;
      resetPreview();
      select('import');
      input.focus();
    }
    function blockEditor() {
      try { return window.wp && wp.data && wp.data.select('core/editor'); } catch (ignore) { return null; }
    }
    function blockDispatch() {
      try { return window.wp && wp.data && wp.data.dispatch('core/editor'); } catch (ignore) { return null; }
    }
    function editorChanged() {
      if (nativeDirty) return true;
      const store = blockEditor();
      if (store && typeof store.isEditedPostDirty === 'function' && store.isEditedPostDirty()) return true;
      if (store && typeof store.isSavingPost === 'function' && store.isSavingPost()) return true;
      if (store && typeof store.isAutosavingPost === 'function' && store.isAutosavingPost()) return true;
      const editor = window.tinymce && tinymce.get('content');
      return Boolean(editor && typeof editor.isDirty === 'function' && editor.isDirty());
    }
    function setLocked(on) {
      locked = on;
      const actions = blockDispatch();
      if (actions && on && typeof actions.lockPostSaving === 'function') actions.lockPostSaving(lockKey);
      if (actions && !on && typeof actions.unlockPostSaving === 'function') actions.unlockPostSaving(lockKey);
      const submit = postForm && postForm.querySelector('#publish, #save-post');
      if (submit) {
        if (on && !submit.disabled) {
          submit.dataset.aramisLocked = '1';
          submit.disabled = true;
        } else if (!on && submit.dataset.aramisLocked) {
          delete submit.dataset.aramisLocked;
          submit.disabled = false;
        }
      }
    }
    function setBusy(on) {
      busy = on;
      panel.setAttribute('aria-busy', String(on));
      for (const action of panel.querySelectorAll('[data-json-action="preview"], [data-json-action="apply"]')) {
        if (on && !action.disabled) {
          action.dataset.aramisBusy = '1';
          action.disabled = true;
        } else if (!on && action.dataset.aramisBusy) {
          delete action.dataset.aramisBusy;
          action.disabled = false;
        }
      }
    }
    function snapshot() {
      return { json: input.value, mode: mode.value };
    }
    function parse(validateFormat) {
      const raw = input.value.replace(/^\uFEFF/, '');
      const limit = Number(panel.dataset.limit) || 1048576;
      if (new Blob([raw]).size > limit) throw new Error('متن JSON از حد یک مگابایت بیشتر است.');
      if (!raw.trim()) throw new Error('ابتدا فایل JSON را باز کنید یا متن را جای‌گذاری کنید.');
      let value;
      try { value = JSON.parse(raw); } catch (error) {
        const located = String(error.message || '').match(/line\s+(\d+)\s+column\s+(\d+)/i);
        throw new Error(located ? ('ساختار JSON نامعتبر است؛ سطر ' + located[1] + '، ستون ' + located[2] + '.') : 'ساختار JSON نامعتبر است؛ گیومه‌ها، ویرگول‌ها و پرانتزها را بررسی کنید.');
      }
      if (validateFormat && (!value || Array.isArray(value) || typeof value !== 'object'
        || !['aramis-content', 'aramis-article'].includes(value.format) || value.version !== 1
        || value.post_type !== panel.dataset.type || !value.fields || typeof value.fields !== 'object' || Array.isArray(value.fields))) {
        throw new Error('قالب JSON باید نسخهٔ ۱ آرامیس، نوع محتوای همین ویرایشگر و شیء fields را داشته باشد.');
      }
      return value;
    }
    async function copy(box) {
      if (!box || !box.value) return say('متنی برای کپی وجود ندارد.', 'error');
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(box.value);
          say('JSON کپی شد.', 'success');
          return;
        }
      } catch (error) { /* Select as a fallback without replacing native editing state. */ }
      box.focus();
      box.select();
      let done = false;
      try { done = document.execCommand('copy'); } catch (error) { /* no clipboard access */ }
      say(done ? 'JSON کپی شد.' : 'متن انتخاب شده است؛ Ctrl+C یا ⌘C را بزنید.', done ? 'success' : 'info');
    }
    async function request(step, payload = {}) {
      const form = new FormData();
      for (const [key, value] of Object.entries({
        source_id: panel.dataset.source, nonce: panel.dataset.nonce,
        action: 'aramis_content_json_inline', step, ...payload
      })) form.append(key, value);
      const response = await fetch(panel.dataset.ajax, {
        method: 'POST', credentials: 'same-origin', cache: 'no-store', body: form
      });
      let received;
      try { received = await response.json(); } catch (error) {
        throw new Error('پاسخ وردپرس معتبر نبود؛ در صورت نیاز دوباره وارد پنل شوید.');
      }
      if (!response.ok || !received || !received.success) {
        throw new Error(received?.data?.message || 'انجام این کار ممکن نشد. دوباره تلاش کنید.');
      }
      return received.data;
    }
    function addDifference(field) {
      const row = document.createElement('details');
      row.className = 'aramis-json-inline__diff';
      row.open = field.field !== 'content';
      const title = document.createElement('summary');
      title.textContent = labels[field.field] || field.field;
      row.appendChild(title);
      const comparison = document.createElement('div');
      comparison.className = 'aramis-json-inline__comparison';
      const addVersion = (caption, value) => {
        const section = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = caption;
        const text = document.createElement('pre');
        text.dir = 'auto';
        text.textContent = value;
        section.append(name, text);
        comparison.appendChild(section);
      };
      addVersion('قبل', field.before);
      addVersion('بعد', field.after);
      row.appendChild(comparison);
      diff.appendChild(row);
    }
    async function preview() {
      if (busy || lockAfterSave) return;
      parse(true);
      resetPreview();
      result.hidden = true;
      const requested = snapshot();
      const seq = generation;
      setBusy(true);
      say('در حال بررسی تغییرات…');
      try {
        const data = await request('preview', { mode: requested.mode, payload: requested.json });
        if (seq !== generation) return;
        token = data.token;
        frozen = requested;
        for (const row of data.diff) addDifference(row);
        const description = data.mode === 'current' ? 'مقصد: همین پیش‌نویس.' : 'مقصد: پیش‌نویس مستقل. محتوای فعلی تغییر نمی‌کند.';
        note.textContent = description + (data.slug_conflict ? ' نامک پیشنهادی قبلاً استفاده شده و وردپرس نامک دیگری می‌سازد.' : '');
        review.hidden = false;
        say('پیش‌نمایش آماده است. هنوز چیزی ذخیره نشده است.', 'success');
        queueMicrotask(() => find('[data-json-action="apply"]').focus());
      } finally { setBusy(false); }
    }
    async function apply() {
      if (busy || lockAfterSave) return;
      if (!token || !frozen || frozen.mode !== mode.value || frozen.json !== input.value) {
        resetPreview();
        throw new Error('متن یا مقصد تغییر کرده است. ابتدا یک پیش‌نمایش تازه بگیرید.');
      }
      const current = frozen.mode === 'current';
      if (current && editorChanged()) {
        throw new Error('ویرایشگر تغییر ذخیره‌نشده یا ذخیرهٔ در حال اجرا دارد. اول تغییرات وردپرس را ذخیره کنید یا «ایجاد پیش‌نویس مستقل» را انتخاب کنید.');
      }
      if (current) setLocked(true);
      setBusy(true);
      say('در حال ذخیرهٔ تغییرات تأییدشده…');
      try {
        const done = await request('apply', { token });
        resetPreview();
        lockAfterSave = Boolean(done.same_item);
        result.replaceChildren();
        const explanation = document.createElement('p');
        explanation.textContent = lockAfterSave
          ? 'تغییرات ذخیره شد. برای ادامهٔ ویرایش، نسخهٔ تازه را باز کنید تا فرم وردپرس اطلاعات قدیمی را دوباره ذخیره نکند.'
          : 'پیش‌نویس مستقل ایجاد شد. محتوای باز در این صفحه تغییر نکرد.';
        result.appendChild(explanation);
        if (done.edit_url) {
          const next = new URL(done.edit_url, window.location.href);
          if (next.origin === window.location.origin) {
            const link = document.createElement('a');
            link.className = 'button button-primary';
            link.href = next.href;
            link.textContent = lockAfterSave ? 'بازخوانی ویرایشگر' : 'باز کردن پیش‌نویس جدید';
            result.appendChild(link);
          }
        }
        result.hidden = false;
        if (lockAfterSave) for (const action of panel.querySelectorAll('[data-json-action="copy-export"], [data-json-action="load-export"]')) action.disabled = true;
        say('ذخیره انجام شد.', 'success');
      } catch (error) {
        resetPreview();
        throw error;
      } finally {
        if (!lockAfterSave) setLocked(false);
        setBusy(false);
      }
    }

    panel.addEventListener('click', async (event) => {
      const tab = event.target.closest('[data-json-tab]');
      if (tab && panel.contains(tab)) return select(tab.dataset.jsonTab);
      const button = event.target.closest('[data-json-action]');
      if (!button || !panel.contains(button)) return;
      try {
        switch (button.dataset.jsonAction) {
          case 'copy-export': await copy(find('[data-json-export]')); break;
          case 'copy-input': await copy(input); break;
          case 'load-export': selectInput(find('[data-json-export]').value); say('خروجی ذخیره‌شده آمادهٔ ویرایش است.'); break;
          case 'load-example': selectInput(find('[data-json-example]').value); say('نمونه بارگذاری شد.'); break;
          case 'format': input.value = JSON.stringify(parse(false), null, 2); resetPreview(); say('JSON مرتب شد.', 'success'); break;
          case 'check': parse(true); say('قالب JSON درست است. برای بررسی فیلدها و مجوزها، پیش‌نمایش بگیرید.', 'success'); break;
          case 'preview': await preview(); break;
          case 'apply': await apply(); break;
          case 'cancel': resetPreview(); say('پیش‌نمایش لغو شد؛ چیزی ذخیره نشد.'); break;
        }
      } catch (error) { say(error.message || 'خطای نامشخص.', 'error'); }
    });
    input.addEventListener('input', () => {
      if (frozen || busy) {
        resetPreview();
        say('متن تغییر کرد. برای ادامه، پیش‌نمایش تازه بگیرید.');
      }
    });
    mode.addEventListener('change', () => { resetPreview(); });
    file.addEventListener('change', async () => {
      const picked = file.files && file.files[0];
      if (!picked) return;
      try {
        if (picked.size > Number(panel.dataset.limit)) throw new Error('اندازهٔ فایل نباید از یک مگابایت بیشتر باشد.');
        const contents = await picked.text();
        selectInput(contents.replace(/^\uFEFF/, ''));
        say('فایل خوانده شد. می‌توانید آن را بررسی یا ویرایش کنید.', 'success');
      } catch (error) { say(error.message, 'error'); }
      finally { file.value = ''; }
    });
    panel.addEventListener('keydown', (event) => {
      if (event.target === input && event.key === 'Enter' && (event.ctrlKey || event.metaKey)) {
        event.preventDefault();
        preview().catch((error) => say(error.message, 'error'));
        return;
      }
      const idx = tabs.indexOf(event.target);
      if (idx < 0 || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
      event.preventDefault();
      const rtl = getComputedStyle(panel).direction === 'rtl';
      const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1
        : (idx + ((event.key === 'ArrowRight') !== rtl ? 1 : -1) + tabs.length) % tabs.length;
      select(tabs[next].dataset.jsonTab, true);
    });
    if (postForm) {
      const dirty = (event) => { if (!panel.contains(event.target) && event.isTrusted) nativeDirty = true; };
      postForm.addEventListener('input', dirty, true);
      postForm.addEventListener('change', dirty, true);
      postForm.addEventListener('submit', (event) => {
        if (!locked) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        select('import');
        say('برای جلوگیری از بازنویسی، پس از ذخیرهٔ JSON ابتدا ویرایشگر را بازخوانی کنید.', 'error');
      }, true);
    }
  }
  function boot(root = document) { for (const node of root.querySelectorAll('[data-aramis-json-inline]')) bind(node); }

  // Gutenberg can collapse all legacy metaboxes. This opens the native drawer
  // and focuses this workspace without relocating it or changing editor state.
  function addJsonDockShortcut() {
    const dock = document.querySelector('.edit-post-meta-boxes-main');
    if (!dock || !dock.querySelector('[data-aramis-json-inline]') || dock.querySelector('[data-aramis-json-dock]')) return;
    const toggle = [...dock.querySelectorAll('button[aria-expanded]')].find((item) => !item.closest('.edit-post-meta-boxes-main__liner'));
    if (!toggle || !toggle.parentElement) return;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'aramis-json-dock-button';
    button.dataset.aramisJsonDock = '';
    button.textContent = 'JSON محتوا';
    button.setAttribute('aria-controls', 'aramis-content-json');
    toggle.parentElement.classList.add('aramis-json-dock-anchor');
    toggle.insertAdjacentElement('afterend', button);
    button.addEventListener('click', () => {
      if (toggle.getAttribute('aria-expanded') === 'false') toggle.click();
      let attempts = 0;
      const reveal = () => {
        const panel = dock.querySelector('[data-aramis-json-inline]');
        const collapsed = panel?.closest('.postbox.closed');
        if (collapsed) collapsed.querySelector('.handlediv')?.click();
        if (panel?.getBoundingClientRect().height > 0) {
          panel.closest('.postbox')?.scrollIntoView({ block: 'nearest', behavior: 'instant' });
          panel.querySelector('[role="tab"][aria-selected="true"]')?.focus({ preventScroll: true });
        } else if (++attempts < 30) {
          requestAnimationFrame(reveal);
        }
      };
      requestAnimationFrame(reveal);
    });
  }
  function start() {
    boot();
    addJsonDockShortcut();
    const observer = new MutationObserver((changes) => {
      for (const change of changes) for (const node of change.addedNodes) {
        if (node.nodeType !== 1) continue;
        if (node.matches('[data-aramis-json-inline]')) bind(node);
        else if (node.querySelector('[data-aramis-json-inline]')) boot(node);
      }
      addJsonDockShortcut();
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
