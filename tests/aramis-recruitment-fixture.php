<?php
/** Isolated template fixture. Run: php -n tests/aramis-recruitment-fixture.php */
define('ABSPATH', __DIR__);
class WP_Post {
    public $post_type='page',$post_status='publish',$post_password='';
}
function get_post($id){return $GLOBALS['post'];}
function get_page_template_slug($id){return $GLOBALS['template'];}
function is_preview(){return $GLOBALS['preview'];}
function aramis_get_option($key){if ($key === 'phone_1_tel') return '+982191009331'; if ($key === 'phone_1') return '۰۲۱-۹۱۰۰۹۳۳۱'; if ($key !== 'recruitment_portal_enabled') throw new Exception($key); return $GLOBALS['enabled'];}
function get_header(){}
function get_footer(){}
function have_posts(){return ++$GLOBALS['loop']===1;}
function the_post(){}
function get_the_ID(){return 1;}
function post_password_required(){return (bool) $GLOBALS['post']->post_password;}
function get_the_password_form(){return '<p>Protected</p>';}
function esc_url($url){return htmlspecialchars($url);}
function esc_html($text){return htmlspecialchars($text);}
require __DIR__.'/../aramis-homecare/inc/clinician-recruitment.php';
function render($enabled=0,$status='publish',$preview=false,$pass='',$template='templates/join-care-team.php',$type='page'){
    $GLOBALS['post']=new WP_Post();$GLOBALS['post']->post_status=$status;$GLOBALS['post']->post_password=$pass;$GLOBALS['post']->post_type=$type;
    $GLOBALS['template']=$template;$GLOBALS['preview']=$preview;$GLOBALS['enabled']=$enabled;$GLOBALS['loop']=0;
    ob_start();include __DIR__.'/../aramis-homecare/templates/join-care-team.php';return ob_get_clean();
}
function verify($condition,$name){if(!$condition){fwrite(STDERR,$name.PHP_EOL);exit(1);}}
$url='https://dr.homecarearamis.ir/';
$on=render(1);
verify(substr_count($on,'<h1')===1 && strpos($on,'href="'.$url.'"')!==false,'enabled public page should show exactly one H1 and fixed portal');
verify(strpos($on,$url)<strpos($on,'tel:+982191009331') && strpos($on,'گزینهٔ جذب و همکاری')!==false,'portal first and phone second');
verify(strpos(render(),'btn-primary" href="tel:+982191009331')!==false,'phone primary while portal is off');
verify(strpos($on,'<form')===false && strpos($on,'<input')===false && strpos($on,'<iframe')===false,'landing must not collect or transmit details');
foreach ([render(),render(1,'draft'),render(1,'private'),render(1,'publish',true),render(1,'publish',false,'','default'),render(1,'publish',false,'','templates/join-care-team.php','post')] as $off) {
    verify(strpos($off,$url)===false && strpos($off,'سامانه درخواست همکاری به‌زودی فعال می‌شود')!==false,'CTA must stay off on draft/private/preview/wrong-template/default-off');
}
$protected=render(1,'publish',false,'fixture');
verify(strpos($protected,$url)===false && strpos($protected,'Protected')!==false && strpos($protected,'فرصت همکاری')===false,'password-protected content leaked');
echo "Verified actual recruitment template, fixed portal, no collection, and all activation guards.\n";
