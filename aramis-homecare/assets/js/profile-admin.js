jQuery(function($){
  $(document).on('click','.aramis-profile-media',function(e){
    e.preventDefault(); var button=$(this), field=button.siblings('input');
    var frame=wp.media({title:'انتخاب تصویر پروفایل',button:{text:'استفاده از تصویر'},multiple:false,library:{type:'image'}});
    frame.on('select',function(){var item=frame.state().get('selection').first().toJSON();field.val(item.url).trigger('change');}); frame.open();
  });
  $('#aramis-intro-page').on('change',function(){ $('#aramis-intro-url').val($(this).val()||''); });
  $('#aramis-intro-copy').on('click',function(){ var field=document.getElementById('aramis-intro-url'); if(!field.value)return; field.select(); if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(field.value);}else{document.execCommand('copy');} $(this).text('کپی شد'); setTimeout(()=>$(this).text('کپی لینک'),1500); });
});

/* Native controls: add only intentional rows; changes persist through the existing profile save. */
document.addEventListener('DOMContentLoaded', function () {
  var numerals = new Intl.NumberFormat('fa-IR');
  document.querySelectorAll('[data-timeline-group]').forEach(function (group) {
    var rows = group.querySelector('[data-timeline-rows]');
    var template = group.querySelector('[data-timeline-template]');
    var add = group.querySelector('[data-timeline-add]');
    var empty = group.querySelector('[data-timeline-empty]');
    var status = group.querySelector('[data-timeline-status]');
    var manual = group.querySelector('[data-timeline-manual]');
    var cap = Number(group.dataset.timelineCap);
    function refresh(message) {
      var count = rows.children.length;
      empty.hidden = count > 0;
      add.disabled = count >= cap;
      Array.from(rows.children).forEach(function (row, index) {
        row.dataset.timelineRow = String(index);
        row.querySelectorAll('[name]').forEach(function (input) {
          input.name = input.name.replace(/(\[(?:work_timeline|credentials_timeline)\])\[(?:\d+|__row__)\]/, '$1[' + index + ']');
        });
        row.querySelector('[data-timeline-move="up"]').disabled = index === 0;
        row.querySelector('[data-timeline-move="down"]').disabled = index === count - 1;
      });
      status.textContent = (message ? message + ' ' : '') + numerals.format(count) + ' از ' + numerals.format(cap);
    }
    function bind(row) {
      var heading = row.querySelector('[data-timeline-title]');
      var title = row.querySelector('[data-timeline-field="title"]');
      var initial = template.content.querySelector('[data-timeline-title]').textContent;
      title.addEventListener('input', function () { heading.textContent = title.value.trim() || initial; });
      var mode = row.querySelector('[data-timeline-field="period_mode"]');
      var year = row.querySelector('[data-timeline-field="year"]');
      var from = row.querySelector('[data-timeline-field="from_year"]');
      var to = row.querySelector('[data-timeline-field="to_year"]');
      var ongoing = row.querySelector('[data-timeline-ongoing]');
      function ascii(value) {
        return value.replace(/[۰-۹٠-٩]/g, function (n) {
          return String(n.charCodeAt(0) - (n >= '۰' ? 1776 : 1632));
        });
      }
      function checkYears() {
        var a = ascii(from.value);
        var b = ascii(to.value);
        to.setCustomValidity(!to.disabled && /^\d{4}$/.test(a) && /^\d{4}$/.test(b) && a > b ? 'سال پایان نمی‌تواند پیش از سال شروع باشد.' : '');
      }
      function updateMode(focusInput) {
        var range = mode.value === 'range';
        row.querySelectorAll('[data-timeline-only]').forEach(function (label) {
          var input = label.querySelector('input');
          label.hidden = label.dataset.timelineOnly !== mode.value || (label.hasAttribute('data-timeline-end') && ongoing.checked);
          input.disabled = label.hidden;
          input.required = range && !label.hidden && input !== ongoing;
        });
        checkYears();
        if (focusInput) (range ? from : year).focus();
      }
      mode.addEventListener('change', function () { updateMode(true); });
      ongoing.addEventListener('change', function () { updateMode(false); });
      row.querySelectorAll('[data-timeline-move]').forEach(function (button) {
        button.hidden = false;
        button.addEventListener('click', function () {
          var up = button.dataset.timelineMove === 'up';
          var sibling = up ? row.previousElementSibling : row.nextElementSibling;
          if (!sibling || button.disabled) return;
          if (up) rows.insertBefore(row, sibling);
          else rows.insertBefore(sibling, row);
          manual.value = '1';
          refresh('ردیف به جایگاه ' + numerals.format(Number(row.dataset.timelineRow) + 1) + ' منتقل شد. برای ثبت، پروفایل را ذخیره کنید.');
          var alternate = row.querySelector('[data-timeline-move="' + (up ? 'down' : 'up') + '"]');
          (button.disabled ? alternate : button).focus();
        });
      });
      [year, from, to].forEach(function (input) {
        input.addEventListener('input', checkYears);
        input.addEventListener('invalid', function () { row.open = true; });
      });
      updateMode(false);

      var remove = row.querySelector('[data-timeline-remove]');
      remove.hidden = false;
      remove.addEventListener('click', function () {
        var next = row.nextElementSibling || row.previousElementSibling;
        row.remove();
        refresh('ردیف پس از ذخیرهٔ پروفایل حذف می‌شود.');
        (next ? next.querySelector('summary') : add).focus();
      });
    }
    add.hidden = false;
    rows.querySelectorAll('[data-timeline-row]').forEach(bind);
    refresh();
    add.addEventListener('click', function () {
      if (rows.children.length >= cap) return;
      var indexes = Array.from(rows.children, function (row) { return Number(row.dataset.timelineRow); });
      var index = 0;
      while (indexes.indexOf(index) !== -1) index++;
      var row = template.content.firstElementChild.cloneNode(true);
      row.dataset.timelineRow = String(index);
      row.querySelectorAll('[name]').forEach(function (input) { input.name = input.name.replace('__row__',String(index)); });
      rows.appendChild(row);
      bind(row);
      row.open = true;
      refresh('ردیف جدید اضافه شد.');
      row.querySelector('[data-timeline-field="title"]').focus();
    });
  });
});
