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
    var cap = Number(group.dataset.timelineCap);
    function refresh(message) {
      var count = rows.children.length;
      empty.hidden = count > 0;
      add.disabled = count >= cap;
      status.textContent = (message ? message + ' ' : '') + numerals.format(count) + ' از ' + numerals.format(cap);
    }
    function bind(row) {
      var heading = row.querySelector('[data-timeline-title]');
      var title = row.querySelector('[data-timeline-field="title"]');
      var initial = template.content.querySelector('[data-timeline-title]').textContent;
      title.addEventListener('input', function () { heading.textContent = title.value.trim() || initial; });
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
