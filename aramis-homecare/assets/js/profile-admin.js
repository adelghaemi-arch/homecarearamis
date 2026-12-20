jQuery(function($){
  $(document).on('click','.aramis-profile-media',function(e){
    e.preventDefault(); var button=$(this), field=button.siblings('input');
    var frame=wp.media({title:'انتخاب تصویر پروفایل',button:{text:'استفاده از تصویر'},multiple:false,library:{type:'image'}});
    frame.on('select',function(){var item=frame.state().get('selection').first().toJSON();field.val(item.url).trigger('change');}); frame.open();
  });
  $('#aramis-intro-page').on('change',function(){ $('#aramis-intro-url').val($(this).val()||''); });
  $('#aramis-intro-copy').on('click',function(){ var field=document.getElementById('aramis-intro-url'); if(!field.value)return; field.select(); if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(field.value);}else{document.execCommand('copy');} $(this).text('کپی شد'); setTimeout(()=>$(this).text('کپی لینک'),1500); });
});
