<?php
get_header();
?>
<main class="section" style="padding-top:32px;padding-bottom:60px;">
  <div class="container" style="max-width:860px;">
    <?php while (have_posts()) : the_post();
      $cats = get_the_category();
      $tags = get_the_tags();
      $permalink = get_permalink();
      $title = get_the_title();
      $share_url = rawurlencode($permalink);
      $share_txt = rawurlencode($title . ' - مرکز خدمات درمانی در منزل آرامیس');
    ?>
      <nav aria-label="breadcrumb" style="font-size:0.84rem;color:var(--muted);margin-bottom:14px;display:flex;flex-wrap:wrap;gap:6px;align-items:center;">
        <a href="<?php echo esc_url(home_url('/')); ?>" style="color:var(--primary);font-weight:700;">صفحه اصلی آرامیس</a>
        <span>/</span>
        <?php if (!empty($cats)) : ?>
          <a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>" style="color:var(--primary);"><?php echo esc_html($cats[0]->name); ?></a>
          <span>/</span>
        <?php endif; ?>
        <span><?php echo esc_html($title); ?></span>
      </nav>

      <article style="background:#fff;border:1px solid var(--border);border-radius:20px;padding:28px;box-shadow:var(--shadow);">
        <?php if (!empty($cats)) : ?>
          <div style="margin-bottom:10px;display:flex;flex-wrap:wrap;gap:6px;">
            <?php foreach ($cats as $cat) : ?>
              <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" style="background:var(--primary-light);color:var(--primary-dark);padding:4px 12px;border-radius:999px;font-size:0.78rem;font-weight:700;"><?php echo esc_html($cat->name); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <h1 style="font-size:clamp(1.45rem,2.6vw,2rem);color:var(--primary-dark);line-height:1.5;margin-bottom:12px;"><?php the_title(); ?></h1>

        <div style="font-size:0.82rem;color:var(--muted);margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid #eef4f5;display:flex;flex-wrap:wrap;gap:14px;">
          <span><?php echo aramis_text_e('article_author_prefix'); ?></span>
          <span>• تاریخ انتشار: <?php echo esc_html(function_exists('aramis_jalali_datetime') ? aramis_jalali_datetime(get_post_timestamp()) : get_the_date()); ?></span>
        </div>

        <?php if (has_post_thumbnail()) : ?>
          <div style="margin-bottom:22px;border-radius:14px;overflow:hidden;">
            <?php the_post_thumbnail('aramis-discover', ['style' => 'width:100%;height:auto;display:block;']); ?>
          </div>
        <?php endif; ?>

        <div class="aramis-article-content" style="font-size:0.98rem;line-height:2.05;color:var(--text);">
          <?php the_content(); ?>
        </div>

        <?php if (function_exists('aramis_render_medical_review_badge')) { aramis_render_medical_review_badge(get_the_ID()); } ?>

        <!-- Hashtag Tags (#) -->
        <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
          <div style="margin-top:26px;padding-top:16px;border-top:1px solid #eef4f5;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <strong style="font-size:0.86rem;color:var(--primary-dark);margin-left:4px;"><?php echo aramis_text_e('article_tags_label'); ?></strong>
            <?php foreach ($tags as $tag) : ?>
              <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" style="background:var(--primary-soft);border:1px solid var(--border);color:var(--primary);padding:4px 11px;border-radius:8px;font-size:0.82rem;font-weight:700;">#<?php echo esc_html(str_replace(' ', '_', $tag->name)); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Share Box -->
        <div style="margin-top:20px;padding:14px 16px;background:var(--primary-soft);border:1px solid var(--border);border-radius:14px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;">
          <strong style="font-size:0.88rem;color:var(--primary-dark);"><?php echo aramis_text_e('article_share_label'); ?></strong>
          <div style="display:flex;flex-wrap:wrap;gap:9px;align-items:center;">
            <a href="https://wa.me/?text=<?php echo $share_txt . '%20' . $share_url; ?>" target="_blank" rel="noopener" title="اشتراک در واتساپ" aria-label="اشتراک در واتساپ" style="background:#25D366;color:#fff;width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.78 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36h.56c.18 0 .42-.07.66.5.24.58.83 2.01.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.07 1.31 2.36 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>
            </a>
            <a href="https://t.me/share/url?url=<?php echo $share_url; ?>&text=<?php echo $share_txt; ?>" target="_blank" rel="noopener" title="اشتراک در تلگرام" aria-label="اشتراک در تلگرام" style="background:#229ED9;color:#fff;width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M21.94 4.18c.26-1.08-.4-1.5-1.35-1.15L2.94 9.84c-1.2.48-1.18 1.15-.21 1.45l4.52 1.41 10.48-6.61c.49-.3.94-.13.57.2l-8.48 7.66-.32 4.69c.46 0 .67-.21.93-.46l2.24-2.18 4.65 3.43c.86.47 1.47.23 1.68-.79l2.94-14.46z"/></svg>
            </a>
            <a href="https://ble.ir/share/url?url=<?php echo $share_url; ?>&text=<?php echo $share_txt; ?>" target="_blank" rel="noopener" title="اشتراک در بله" aria-label="اشتراک در بله" style="background:#00B894;color:#fff;width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/><path d="M9.5 12.2l1.8 1.8 3.6-3.8"/></svg>
            </a>
            <a href="https://eitaa.com/share/url?url=<?php echo $share_url; ?>&text=<?php echo $share_txt; ?>" target="_blank" rel="noopener" title="اشتراک در ایتا" aria-label="اشتراک در ایتا" style="background:#EE7223;color:#fff;width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.6 7.4l-5.2 6.8a1 1 0 0 1-1.56.06l-2.6-2.9a1 1 0 1 1 1.49-1.33l1.79 2 4.46-5.84a1 1 0 1 1 1.62 1.21z"/></svg>
            </a>
            <button type="button" title="کپی لینک مطلب" aria-label="کپی لینک مطلب" onclick="navigator.clipboard.writeText('<?php echo esc_js($permalink); ?>');var b=this,o=b.innerHTML;b.innerHTML='<svg width=&quot;19&quot; height=&quot;19&quot; viewBox=&quot;0 0 24 24&quot; fill=&quot;none&quot; stroke=&quot;currentColor&quot; stroke-width=&quot;2.5&quot;><polyline points=&quot;20 6 9 17 4 12&quot;/></svg>';setTimeout(function(){b.innerHTML=o;},1800);" style="background:var(--primary);color:#fff;border:none;width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
          </div>
        </div>

        <!-- CTA to Admission -->
        <div style="margin-top:22px;padding:18px;background:linear-gradient(135deg,var(--primary-dark),var(--primary));border-radius:14px;color:#fff;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;">
          <div>
            <strong style="display:block;font-size:1rem;"><?php echo aramis_text_e('article_cta_title'); ?></strong>
            <span style="font-size:0.84rem;color:rgba(255,255,255,0.85);"><?php echo aramis_text_e('article_cta_sub'); ?></span>
          </div>
          <a href="<?php echo esc_url(aramis_admission_href(home_url('/#admission'))); ?>"<?php echo aramis_admission_link_attrs(); ?> class="btn" style="background:var(--bg);color:var(--primary-dark);"><?php echo aramis_text_e('article_cta_btn'); ?></a>
        </div>
      </article>

      <!-- Comments with Simple 2-Digit + 1-Digit Math CAPTCHA -->
      <section id="comments" style="margin-top:28px;background:#fff;border:1px solid var(--border);border-radius:20px;padding:24px;box-shadow:var(--shadow);">
        <h2 style="font-size:1.15rem;color:var(--primary-dark);margin-bottom:16px;"><?php echo esc_html(str_replace('{count}', (string) get_comments_number(), aramis_text('comments_title'))); ?></h2>
        <?php
        $approved_comments = get_comments(['post_id' => get_the_ID(), 'status' => 'approve', 'order' => 'DESC']);
        if (!empty($approved_comments)) : ?>
          <ul style="list-style:none;margin:0 0 22px;padding:0;display:grid;gap:12px;">
            <?php foreach ($approved_comments as $cm) : ?>
              <li style="background:var(--primary-soft);border:1px solid var(--border);border-radius:12px;padding:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:0.82rem;">
                  <strong style="color:var(--primary-dark);"><?php echo esc_html($cm->comment_author); ?></strong>
                  <span style="color:var(--muted);"><?php echo esc_html(get_comment_date('', $cm)); ?></span>
                </div>
                <div style="font-size:0.9rem;line-height:1.8;color:#334155;"><?php echo wpautop(esc_html($cm->comment_content)); ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else : ?>
          <p style="font-size:0.88rem;color:var(--muted);margin-bottom:18px;"><?php echo aramis_text_e('comments_empty'); ?></p>
        <?php endif; ?>

        <?php
        if (comments_open()) :
          $n1 = wp_rand(11, 89); // 2-digit number
          $n2 = wp_rand(2, 9);   // 1-digit number
          $tok = wp_generate_password(12, false, false);
          set_transient('aramis_cm_cap_' . $tok, (string) ($n1 + $n2), 30 * MINUTE_IN_SECONDS);
          comment_form([
            'title_reply'          => 'ثبت دیدگاه یا پرسش جدید',
            'title_reply_before'   => '<h3 id="reply-title" style="font-size:1.05rem;color:var(--primary-dark);margin:0 0 12px;">',
            'title_reply_after'    => '</h3>',
            'label_submit'         => aramis_text('comments_submit'),
            'class_submit'         => 'btn btn-primary',
            'comment_notes_before' => '<p style="font-size:0.82rem;color:var(--muted);margin:0 0 14px;">' . esc_html(aramis_text('comments_note')) . '</p>',
            'fields'               => [
              'author' => '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">'
                . '<div><label for="author" style="display:block;font-weight:700;font-size:0.84rem;color:var(--primary-dark);margin-bottom:5px;">' . esc_html(aramis_text('comments_name_label')) . '</label>'
                . '<input id="author" name="author" type="text" required placeholder="نام شما" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;" /></div>',
              'phone'  => '<div><label for="aramis_cm_phone" style="display:block;font-weight:700;font-size:0.84rem;color:var(--primary-dark);margin-bottom:5px;">' . esc_html(aramis_text('comments_phone_label')) . '</label>'
                . '<input id="aramis_cm_phone" name="aramis_cm_phone" type="tel" dir="ltr" placeholder="0912xxxxxxx" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;text-align:right;" /></div>'
                . '</div>',
              'cookies' => '',
            ],
            'comment_field'        => '<div style="margin-bottom:12px;"><label for="comment" style="display:block;font-weight:700;font-size:0.84rem;color:var(--primary-dark);margin-bottom:5px;">' . esc_html(aramis_text('comments_comment_label')) . '</label>'
              . '<textarea id="comment" name="comment" rows="4" required placeholder="دیدگاه یا سوال خود را بنویسید..." style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;"></textarea></div>'
              . '<div style="margin-bottom:16px;padding:12px 14px;background:var(--primary-soft);border:1px solid var(--border);border-radius:12px;display:flex;flex-wrap:wrap;align-items:center;gap:12px;">'
              . '<label for="aramis_cm_answer" style="font-weight:800;font-size:0.86rem;color:var(--primary-dark);margin:0;">سوال امنیتی: حاصل جمع ' . esc_html((string) $n1) . ' + ' . esc_html((string) $n2) . ' چند می‌شود؟ *</label>'
              . '<input type="hidden" name="aramis_cm_token" value="' . esc_attr($tok) . '" />'
              . '<input id="aramis_cm_answer" type="number" name="aramis_cm_answer" required placeholder="پاسخ" style="width:120px;padding:8px 10px;border:1.5px solid var(--primary);border-radius:8px;font-family:inherit;font-size:0.9rem;background:#fff;" />'
              . '</div>',
          ]);
        endif;
        ?>
      </section>
    <?php endwhile; ?>
  </div>
</main>
<?php
get_footer();
