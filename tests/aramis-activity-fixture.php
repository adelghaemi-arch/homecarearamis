<?php
/** Isolated source fixture. Run: php -n tests/aramis-activity-fixture.php */
define('ABSPATH', __DIR__);
class WP_Term {
    public $term_id, $slug, $name, $parent;
    function __construct($id, $slug, $name, $parent) { $this->term_id=$id; $this->slug=$slug; $this->name=$name; $this->parent=$parent; }
}
class WP_Post {
    public $ID, $post_name, $post_type, $post_status, $post_password, $post_parent;
    function __construct($id,$name,$type='page',$status='publish',$pass='',$parent=0) {
        $this->ID=$id;$this->post_name=$name;$this->post_type=$type;$this->post_status=$status;$this->post_password=$pass;$this->post_parent=$parent;
    }
}
function add_action($name,$callback,...$extra) {$GLOBALS['hooks'][$name][]=$callback;}
function add_filter($name,$callback,...$extra) {$GLOBALS['filters'][$name][]=$callback;}
function current_user_can(...$args) {return true;}
function get_option($key) {return $GLOBALS['opts'][$key]??false;}
function update_option($key,$value,...$extra) {$GLOBALS['opts'][$key]=$value;}
function is_wp_error($value) {return false;}
function get_term($id,$taxonomy) {return $GLOBALS['terms'][$id]??null;}
function get_term_by($field,$value,$tax) {foreach($GLOBALS['terms'] as $term) if ($term->$field===$value) return $term; return false;}
function wp_insert_term($name,$tax,$args) {
    $id=1+count($GLOBALS['terms']); $GLOBALS['terms'][$id]=new WP_Term($id,$args['slug'],$name,$args['parent']);
    return ['term_id'=>$id];
}
function wp_get_object_terms($id,$tax,$args) {return $GLOBALS['assigned'][$id]??[];}
function wp_set_object_terms($id,$ids,$tax,$append) {$GLOBALS['assigned'][$id]=$ids;return $ids;}
function get_post_meta($id,$key,$single) {return $GLOBALS['meta'][$id][$key]??'';}
function update_post_meta($id,$key,$value) {$GLOBALS['meta'][$id][$key]=$value;}
function get_post($id) {return $GLOBALS['pages'][$id]??null;}
function get_permalink($p) {return home_url('/'.$p->post_name.'/');}
function home_url($path) {return 'https://fixture.invalid'.$path;}
function untrailingslashit($url) {return rtrim($url,'/');}
function get_posts($query) {
    $GLOBALS['last_query']=$query; $results=[];
    foreach ($GLOBALS['pages'] as $p) {
        if (array_intersect($GLOBALS['assigned'][$p->ID]??[],$query['tax_query'][0]['terms'])) $results[]=$p;
    }
    return $results;
}
function esc_url($x) {return htmlspecialchars($x);}
function esc_html($x) {return htmlspecialchars($x);}
function get_the_title($p) {return $p->post_name;}
function verify($condition,$name) {if (!$condition) {fwrite(STDERR,$name.PHP_EOL);exit(1);}}
require __DIR__.'/../aramis-homecare/inc/clinic-directory.php';
require __DIR__.'/../aramis-homecare/inc/medical-activity.php';
$GLOBALS['terms']=[];
$seed=$GLOBALS['hooks']['admin_init'][0];
$seed();
verify(count($GLOBALS['terms'])===30,'expected 7 parents, 23 leaves');
$root=get_term_by('slug','medical-visits',ARAMIS_ACTIVITY_TAX);
$leaf=get_term_by('slug','general-physician',ARAMIS_ACTIVITY_TAX);
$sibling=get_term_by('slug','internal-medicine',ARAMIS_ACTIVITY_TAX);
$root->name='نام دست‌ساز';
$GLOBALS['opts']['aramis_activity_seed_version']=0;
$seed();
verify(count($GLOBALS['terms'])===30 && $root->name==='نام دست‌ساز','seed rerun must preserve names');
$edit_parent=$GLOBALS['filters']['wp_update_term_parent'][0];
function get_terms($query) {return array_values(array_filter($GLOBALS['terms'],static function ($term) use ($query) {return !isset($query['parent']) || $term->parent===$query['parent'];}));}
verify($edit_parent($leaf->term_id,$sibling->term_id,ARAMIS_ACTIVITY_TAX)===$root->term_id,'depth edit guard');
$GLOBALS['pages']=[
  101=>new WP_Post(101,'public-a'),102=>new WP_Post(102,'public-overlap'),103=>new WP_Post(103,'sibling-only'),
  104=>new WP_Post(104,'draft','page','draft'),105=>new WP_Post(105,'private','page','private'),
  106=>new WP_Post(106,'with-password','page','publish','fixture'),107=>new WP_Post(107,'article','post'),
  108=>new WP_Post(108,'children','page','publish','',32),109=>new WP_Post(109,'home-lab-tests'),
  110=>new WP_Post(110,'former-profile','aramis_profile'),111=>new WP_Post(111,'parent-only'),
  112=>new WP_Post(112,'redirect-canonical'),113=>new WP_Post(113,'noindex'),114=>new WP_Post(114,'legacy-page'),
  115=>new WP_Post(115,'public-fourth'),116=>new WP_Post(116,'public-fifth'),117=>new WP_Post(117,'public-third'),
];
$a=$leaf->term_id; $b=$sibling->term_id; $g=$root->term_id;
foreach ([101,104,105,106,107,108,109,112,113,115,116,117] as $i) $GLOBALS['assigned'][$i]=[$a];
$GLOBALS['assigned'][102]=[$a,$b]; $GLOBALS['assigned'][103]=[$b];$GLOBALS['assigned'][111]=[$g];
$GLOBALS['meta'][110]['_aramis_cooperation_ended']='1';
$GLOBALS['meta'][112]['_aramis_canonical_url']='https://fixture.invalid/different/';
$GLOBALS['meta'][113]['_aramis_robots_directive']='noindex,follow';
$GLOBALS['meta'][800]['_aramis_related_page_ids']=[114];
verify(array_keys(aramis_activity_profile_pages(800))===[114],'legacy is read-only fallback for unclassified');
aramis_activity_store_leaves(800,[$a,$g]);
verify(array_keys(aramis_activity_profile_pages(800))===[101,102,115,116,117],'partial exact-leaf matching / visibility');
verify(!$GLOBALS['last_query']['tax_query'][0]['include_children'],'no expansion of relations');
ob_start(); aramis_profile_render_related_pages(800); $markup=ob_get_clean();
[$first,$rest]=explode('<details>',$markup);
verify(substr_count($first,'<li>')===4 && substr_count($rest,'<li>')===1,'first four and native expansion');
aramis_activity_store_leaves(800,[$a,$b,$a]);
verify(array_keys(aramis_activity_profile_pages(800))===[101,102,103,115,116,117],'full explicit selection deduplicates intersection');
$new=wp_insert_term('زیرحوزه تازه',ARAMIS_ACTIVITY_TAX,['slug'=>'new-leaf','parent'=>$g])['term_id'];
$GLOBALS['assigned'][114]=[$new];
verify(!isset(aramis_activity_profile_pages(800)[114]),'new leaf never included in an earlier selection');
aramis_activity_store_leaves(800,[]);
verify(aramis_activity_profile_pages(800)===[],'explicit clear never restores legacy');
aramis_activity_store_leaves(110,[$a]);
verify(aramis_activity_profile_pages(110)===[],'ended profile must have no associations');
$active=new WP_Post(900,'active','aramis_profile');
verify(aramis_profile_can_intro($active,get_post(107)) && !aramis_profile_can_intro($active,get_post(106)) && !aramis_profile_can_intro(get_post(110),get_post(101)),'referral visibility unchanged');
echo "Activity fixtures passed: seed, depth, exact leaves, no widening, overlaps, privacy, transition and referral.\n";
