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
              <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" style="background:#e6f4f4;color:#074e53;padding:4px 12px;border-radius:999px;font-size:0.78rem;font-weight:700;"><?php echo esc_html($cat->name); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <h1 style="font-size:clamp(1.45rem,2.6vw,2rem);color:var(--primary-dark);line-height:1.5;margin-bottom:12px;"><?php the_title(); ?></h1>

        <div style="font-size:0.82rem;color:var(--muted);margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid #eef4f5;display:flex;flex-wrap:wrap;gap:14px;">
          <span>نویسنده: تیم تخصصی آرامیس</span>
          <span>• تاریخ انتشار: <?php echo esc_html(function_exists('aramis_jalali_datetime') ? aramis_jalali_datetime(get_post_timestamp()) : get_the_date()); ?></span>
        </div>

        <?php if (has_post_thumbnail()) : ?>
          <div style="margin-bottom:22px;border-radius:14px;overflow:hidden;">
            <?php the_post_thumbnail('aramis-discover', ['style' => 'width:100%;height:auto;display:block;']); ?>
          </div>
        <?php endif; ?>

        <div class="aramis-article-content" style="font-size:0.98rem;line-height:2.05;color:#1e293b;">
          <?php the_content(); ?>
        </div>

        <?php if (function_exists('aramis_render_medical_review_badge')) { aramis_render_medical_review_badge(get_the_ID()); } ?>

        <!-- Hashtag Tags (#) -->
        <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
          <div style="margin-top:26px;padding-top:16px;border-top:1px solid #eef4f5;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <strong style="font-size:0.86rem;color:var(--primary-dark);margin-left:4px;">برچسب‌ها:</strong>
            <?php foreach ($tags as $tag) : ?>
              <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" style="background:#f2f8f9;border:1px solid #d6e6e8;color:#0b6e75;padding:4px 11px;border-radius:8px;font-size:0.82rem;font-weight:700;">#<?php echo esc_html(str_replace(' ', '_', $tag->name)); ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Share Box -->
        <div style="margin-top:20px;padding:16px;background:#f8fbfc;border:1px solid #e2ecee;border-radius:14px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;">
          <strong style="font-size:0.88rem;color:var(--primary-dark);">اشتراک‌گذاری این مطلب:</strong>
          <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <a href="https://wa.me/?text=<?php echo $share_txt . '%20' . $share_url; ?>" target="_blank" rel="noopener" style="background:#16a34a;color:#fff;padding:7px 13px;border-radius:9px;font-size:0.8rem;font-weight:700;">واتساپ</a>
            <a href="https://t.me/share/url?url=<?php echo $share_url; ?>&text=<?php echo $share_txt; ?>" target="_blank" rel="noopener" style="background:#0284c7;color:#fff;padding:7px 13px;border-radius:9px;font-size:0.8rem;font-weight:700;">تلگرام</a>
            <a href="https://eitaa.com/share/url?url=<?php echo $share_url; ?>&text=<?php echo $share_txt; ?>" target="_blank" rel="noopener" style="background:#ea580c;color:#fff;padding:7px 13px;border-radius:9px;font-size:0.8rem;font-weight:700;">ایتا</a>
            <button type="button" onclick="navigator.clipboard.writeText('<?php echo esc_js($permalink); ?>');this.textContent='✓ کپی شد';" style="background:#0b6e75;color:#fff;border:none;padding:7px 13px;border-radius:9px;font-size:0.8rem;font-weight:700;cursor:pointer;font-family:inherit;">کپی لینک</button>
          </div>
        </div>

        <!-- CTA to Admission -->
        <div style="margin-top:22px;padding:18px;background:linear-gradient(135deg,#074e53,#0b6e75);border-radius:14px;color:#fff;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;">
          <div>
            <strong style="display:block;font-size:1rem;">نیاز به مشاوره یا اعزام تیم درمانی آرامیس دارید؟</strong>
            <span style="font-size:0.84rem;color:#d6f2f2;">کارشناسان ما در اولین فرصت جهت هماهنگی با شما تماس می‌گیرند.</span>
          </div>
          <a href="<?php echo esc_url(home_url('/#admission')); ?>" class="btn" style="background:#fff;color:#074e53;">ثبت درخواست آنلاین</a>
        </div>
      </article>

      <!-- Comments with Simple 2-Digit + 1-Digit Math CAPTCHA -->
      <section id="comments" style="margin-top:28px;background:#fff;border:1px solid var(--border);border-radius:20px;padding:24px;box-shadow:var(--shadow);">
        <h2 style="font-size:1.15rem;color:var(--primary-dark);margin-bottom:16px;">دیدگاه‌ها و پرسش‌های کاربران (<?php echo esc_html((string) get_comments_number()); ?>)</h2>
        <?php
        $approved_comments = get_comments(['post_id' => get_the_ID(), 'status' => 'approve', 'order' => 'DESC']);
        if (!empty($approved_comments)) : ?>
          <ul style="list-style:none;margin:0 0 22px;padding:0;display:grid;gap:12px;">
            <?php foreach ($approved_comments as $cm) : ?>
              <li style="background:#f8fbfc;border:1px solid #e6f0f2;border-radius:12px;padding:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:0.82rem;">
                  <strong style="color:#074e53;"><?php echo esc_html($cm->comment_author); ?></strong>
                  <span style="color:var(--muted);"><?php echo esc_html(get_comment_date('', $cm)); ?></span>
                </div>
                <div style="font-size:0.9rem;line-height:1.8;color:#334155;"><?php echo wpautop(esc_html($cm->comment_content)); ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else : ?>
          <p style="font-size:0.88rem;color:var(--muted);margin-bottom:18px;">هنوز دیدگاهی ثبت نشده است. اولین نفری باشید که سوال یا نظر خود را می‌نویسید.</p>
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
            'label_submit'         => 'ارسال دیدگاه',
            'class_submit'         => 'btn btn-primary',
            'comment_notes_before' => '<p style="font-size:0.82rem;color:var(--muted);margin:0 0 14px;">شماره موبایل شما صرفاً برای پاسخگویی کارشناسان است و هرگز منتشر نمی‌شود.</p>',
            'fields'               => [
              'author' => '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">'
                . '<div><label for="author" style="display:block;font-weight:700;font-size:0.84rem;color:#074e53;margin-bottom:5px;">نام و نام خانوادگی *</label>'
                . '<input id="author" name="author" type="text" required placeholder="نام شما" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;" /></div>',
              'phone'  => '<div><label for="aramis_cm_phone" style="display:block;font-weight:700;font-size:0.84rem;color:#074e53;margin-bottom:5px;">شماره موبایل (اختیاری)</label>'
                . '<input id="aramis_cm_phone" name="aramis_cm_phone" type="tel" dir="ltr" placeholder="0912xxxxxxx" style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;text-align:right;" /></div>'
                . '</div>',
              'cookies' => '',
            ],
            'comment_field'        => '<div style="margin-bottom:12px;"><label for="comment" style="display:block;font-weight:700;font-size:0.84rem;color:#074e53;margin-bottom:5px;">متن دیدگاه یا سوال شما *</label>'
              . '<textarea id="comment" name="comment" rows="4" required placeholder="دیدگاه یا سوال خود را بنویسید..." style="width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:0.9rem;background:#fbfdfe;"></textarea></div>'
              . '<div style="margin-bottom:16px;padding:12px 14px;background:#f2fafa;border:1px solid #cce6e8;border-radius:12px;display:flex;flex-wrap:wrap;align-items:center;gap:12px;">'
              . '<label for="aramis_cm_answer" style="font-weight:800;font-size:0.86rem;color:#074e53;margin:0;">سوال امنیتی: حاصل جمع ' . esc_html((string) $n1) . ' + ' . esc_html((string) $n2) . ' چند می‌شود؟ *</label>'
              . '<input type="hidden" name="aramis_cm_token" value="' . esc_attr($tok) . '" />'
              . '<input id="aramis_cm_answer" type="number" name="aramis_cm_answer" required placeholder="پاسخ" style="width:120px;padding:8px 10px;border:1.5px solid #0b6e75;border-radius:8px;font-family:inherit;font-size:0.9rem;background:#fff;" />'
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
