<?php
/** Internal Aramis team management and About-page rendering. */
if (!defined('ABSPATH')) exit;

const ARAMIS_TEAM_POST_TYPE = 'aramis_team_member';

add_action('init', static function (): void {
    register_post_type(ARAMIS_TEAM_POST_TYPE, [
        'labels'=>[
            'name'=>'تیم آرامیس', 'singular_name'=>'عضو تیم', 'menu_name'=>'تیم آرامیس',
            'add_new'=>'افزودن عضو', 'add_new_item'=>'افزودن عضو تیم آرامیس',
            'edit_item'=>'ویرایش عضو تیم', 'all_items'=>'همه اعضای تیم',
            'search_items'=>'جست‌وجوی اعضای تیم', 'not_found'=>'عضوی ثبت نشده است.',
            'featured_image'=>'تصویر عضو تیم', 'set_featured_image'=>'انتخاب تصویر عضو تیم',
            'remove_featured_image'=>'حذف تصویر عضو تیم',
        ],
        'public'=>false, 'publicly_queryable'=>false, 'exclude_from_search'=>true,
        'show_ui'=>true, 'show_in_menu'=>ARAMIS_ADMIN_PARENT, 'show_in_rest'=>false,
        'capability_type'=>'page', 'map_meta_cap'=>true,
        'has_archive'=>false, 'rewrite'=>false, 'query_var'=>false,
        'menu_icon'=>'dashicons-groups', 'menu_position'=>26,
        'supports'=>['title','excerpt','thumbnail'],
    ]);
});

add_filter('enter_title_here', static function ($title, WP_Post $post) {
    return $post->post_type === ARAMIS_TEAM_POST_TYPE ? 'نامی که در صفحه درباره ما نمایش داده می‌شود' : $title;
}, 10, 2);

function aramis_team_public_role(int $post_id): string {
    return trim((string) get_post_meta($post_id,'_aramis_team_role',true));
}

function aramis_team_sort_order(int $post_id): int {
    return max(0,min(9999,(int) get_post_meta($post_id,'_aramis_team_order',true)));
}

function aramis_team_visible(int $post_id): bool {
    return get_post_meta($post_id,'_aramis_team_show_about',true) === '1';
}

add_action('add_meta_boxes_'.ARAMIS_TEAM_POST_TYPE, static function (): void {
    add_meta_box('aramis-team-details','نمایش در صفحه «درباره ما»','aramis_team_metabox',ARAMIS_TEAM_POST_TYPE,'normal','high');
});

function aramis_team_metabox(WP_Post $post): void {
    wp_nonce_field('aramis_team_save_'.$post->ID,'aramis_team_nonce');
    echo '<p><label for="aramis-team-role"><strong>نقش یا حوزهٔ مسئولیت</strong></label><br><input id="aramis-team-role" name="aramis_team_role" type="text" class="widefat" maxlength="100" value="'.esc_attr(aramis_team_public_role($post->ID)).'" placeholder="مثلاً هماهنگی خدمات"></p>';
    echo '<p><label for="aramis-team-order"><strong>ترتیب نمایش</strong></label><br><input id="aramis-team-order" name="aramis_team_order" type="number" min="0" max="9999" step="1" value="'.esc_attr((string) aramis_team_sort_order($post->ID)).'"><span class="description"> اعداد کوچک‌تر ابتدا نمایش داده می‌شوند. برای افزودن نفرات بین دو عضو از فاصله‌های ۱۰تایی استفاده کنید.</span></p>';
    echo '<p><label><input name="aramis_team_show_about" type="checkbox" value="1" '.checked(aramis_team_visible($post->ID),true,false).'> این عضو در برگهٔ «درباره ما» نمایش داده شود.</label></p>';
    echo '<p class="description">نام و نقش ضروری‌اند. تصویر در جعبهٔ «تصویر عضو تیم» و معرفی کوتاه (حداکثر ۴۲ کلمه) در جعبهٔ «چکیده» ثبت می‌شوند. برای نمایش، هم این گزینه را روشن کنید و هم عضو را منتشر کنید. این رکورد وارد فهرست پزشکان و مراکز درمانی نمی‌شود.</p>';
}

add_action('save_post_'.ARAMIS_TEAM_POST_TYPE, static function (int $post_id): void {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) || !current_user_can('edit_post',$post_id)) return;
    if (!isset($_POST['aramis_team_nonce']) || !is_string($_POST['aramis_team_nonce'])
        || !wp_verify_nonce(wp_unslash($_POST['aramis_team_nonce']),'aramis_team_save_'.$post_id)) return;
    $role=isset($_POST['aramis_team_role']) && is_string($_POST['aramis_team_role']) ? sanitize_text_field(wp_unslash($_POST['aramis_team_role'])) : '';
    if (function_exists('mb_substr')) $role=mb_substr($role,0,100);
    $order=isset($_POST['aramis_team_order']) && is_string($_POST['aramis_team_order']) ? (int) wp_unslash($_POST['aramis_team_order']) : 0;
    $show=isset($_POST['aramis_team_show_about']) && $_POST['aramis_team_show_about']==='1';
    update_post_meta($post_id,'_aramis_team_role',$role);
    update_post_meta($post_id,'_aramis_team_order',max(0,min(9999,$order)));
    update_post_meta($post_id,'_aramis_team_show_about',$show?'1':'0');
},10,1);

add_filter('manage_'.ARAMIS_TEAM_POST_TYPE.'_posts_columns', static function (array $columns): array {
    $out=[];
    foreach ($columns as $key=>$label) {
        $out[$key]=$label;
        if ($key==='title') {
            $out['aramis_team_role']='نقش در آرامیس';
            $out['aramis_team_order']='ترتیب';
            $out['aramis_team_visible']='نمایش در درباره ما';
        }
    }
    return $out;
});
add_action('manage_'.ARAMIS_TEAM_POST_TYPE.'_posts_custom_column', static function (string $column,int $post_id): void {
    if ($column==='aramis_team_role') echo esc_html(aramis_team_public_role($post_id) ?: '—');
    elseif ($column==='aramis_team_order') echo esc_html((string) aramis_team_sort_order($post_id));
    elseif ($column==='aramis_team_visible') {
        echo esc_html(aramis_team_visible($post_id) && get_post_status($post_id)==='publish'
            && trim((string) get_post_field('post_title',$post_id))!=='' && aramis_team_public_role($post_id)!==''
            ? 'نمایش داده می‌شود' : 'نمایش داده نمی‌شود');
    }
}, 10, 2);

/** Resolve the official About page, never a partial match or a child page. */
function aramis_team_about_id(): int {
    static $id=null;
    if ($id!==null) return $id;
    $id=0;
    foreach (['about-us','درباره-ما'] as $slug) {
        $p=get_page_by_path($slug,OBJECT,'page');
        if ($p instanceof WP_Post && $p->post_status==='publish' && (int) $p->post_parent===0 && $p->post_password==='') {
            $id=(int) $p->ID;
            break;
        }
    }
    return $id;
}

function aramis_team_public_members(): array {
    static $result=null;
    if ($result!==null) return $result;
    $posts=get_posts([
        'post_type'=>ARAMIS_TEAM_POST_TYPE,'post_status'=>'publish','has_password'=>false,
        'posts_per_page'=>-1,'no_found_rows'=>true,'suppress_filters'=>true,
        'meta_query'=>['visibility'=>['key'=>'_aramis_team_show_about','value'=>'1'],
                       'team_order'=>['key'=>'_aramis_team_order','compare'=>'EXISTS','type'=>'NUMERIC']],
        'orderby'=>['team_order'=>'ASC','title'=>'ASC','ID'=>'ASC'],
    ]);
    return $result=array_values(array_filter($posts,static function (WP_Post $post): bool {
        return trim((string) $post->post_title)!=='' && aramis_team_public_role((int) $post->ID)!=='';
    }));
}

add_action('wp_enqueue_scripts', static function (): void {
    if (!is_singular('page') || is_preview() || (int) get_queried_object_id()!==aramis_team_about_id()) return;
    $rel='/assets/css/aramis-team.css';
    $path=get_template_directory().$rel;
    $version=is_file($path)?(string) filemtime($path):null;
    wp_enqueue_style('aramis-internal-team',get_template_directory_uri().$rel,['aramis-style'],$version);
});

function aramis_team_render_about(int $page_id): void {
    if (!$page_id || is_preview() || $page_id!==aramis_team_about_id()) return;
    $members=aramis_team_public_members();
    if (!$members) return;
    ?>
    <section class="aramis-internal-team" aria-labelledby="aramis-internal-team-title">
      <header class="aramis-internal-team__head">
        <p class="aramis-internal-team__eyebrow">آشنایی با آرامیس</p>
        <h2 id="aramis-internal-team-title">تیم آرامیس</h2>
        <p class="aramis-internal-team__lead">با همکارانی آشنا شوید که در بخش‌های مختلف آرامیس کنار شما هستند.</p>
      </header>
      <ul class="aramis-internal-team__grid">
        <?php foreach ($members as $member):
          $id=(int) $member->ID;
          $name=trim((string) $member->post_title);
          $role=aramis_team_public_role($id);
          $bio=wp_trim_words(wp_strip_all_tags((string) $member->post_excerpt),42,'…');
          // The name is already assigned as a visible heading, so the adjacent thumbnail is decorative.
          $image=get_the_post_thumbnail($id,'medium',['loading'=>'lazy','decoding'=>'async','alt'=>'']);
          $initial=function_exists('mb_substr')?mb_substr($name,0,1):'';
        ?>
          <li class="aramis-internal-team__card">
            <div class="aramis-internal-team__avatar" aria-hidden="true">
              <?php if ($image) echo $image; else echo '<span>'.esc_html($initial).'</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress thumbnail markup. ?>
            </div>
            <div class="aramis-internal-team__copy">
              <h3><?php echo esc_html($name); ?></h3>
              <p class="aramis-internal-team__role"><?php echo esc_html($role); ?></p>
              <?php if ($bio!==''): ?><p class="aramis-internal-team__bio"><?php echo esc_html($bio); ?></p><?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php
}

/** Team records are displayed on About, so invalidate the About page, not a member URL. */
function aramis_team_purge_about(): void {
    $id=aramis_team_about_id();
    if ($id) {
        do_action('litespeed_purge_post',$id);
    }
}
add_action('save_post_'.ARAMIS_TEAM_POST_TYPE, static function (int $post_id): void {
    if (!wp_is_post_revision($post_id) && !wp_is_post_autosave($post_id)) aramis_team_purge_about();
}, 99);
add_action('deleted_post', static function ($post_id, WP_Post $post): void {
    if ($post->post_type===ARAMIS_TEAM_POST_TYPE) aramis_team_purge_about();
}, 10, 2);
