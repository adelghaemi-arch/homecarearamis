# REST API مقاله‌های آرامیس

## اجرای بازسازی taxonomy (نسخهٔ ۳.۱۱.۰)

پس از نصب قالب ۳.۱۱.۰، مدیر سایت از پیشخوان به **ابزارها ← بازسازی taxonomy آرامیس** برود. صفحه ابتدا نگاشت مقصد را نشان می‌دهد؛ ابزار فقط در صورت تطابق دقیق مجموعهٔ شناسه‌ها و عنوان نوشته‌ها با موجودی مبنا ادامه می‌دهد. نوشتهٔ تازه/حذف‌شده یا تغییریافته باعث توقف امن می‌شود.

پیش از اعمال، از پشتیبان کامل سایت استفاده کنید. ابزار هم snapshot taxonomy، متادیتای termها (شامل گزینهٔ آرشیو Yoast)، تخصیص‌های دسته/تگ نوشته‌ها و برگه‌ها و دستهٔ پیش‌فرض را در پایگاه‌داده ذخیره می‌کند. برای اعمال عبارت `REBUILD` لازم است. نسخهٔ پشتیبان JSON از همان صفحه قابل دانلود است و بازگردانی با عبارت `RESTORE` انجام می‌شود. شکست در میانهٔ اجرا نیز تلاش می‌کند snapshot را خودکار بازگرداند.

نگاشت این نسخه برای ۱۵ نوشتهٔ موجود طراحی شده است: ۸ دستهٔ هدف و ۱۲ تگ موضوعی؛ دسته و تگ همهٔ برگه‌ها پاک می‌شود. termهای بیرون از فهرست هدف حذف خواهند شد. متن محتوا، نامک نوشته‌ها و فیلدهای SEO/GEO مقاله‌ها تغییر نمی‌کنند. آرشیو دسته‌ها/تگ‌هایی که حذف می‌شوند redirect خودکار نمی‌گیرند؛ URL آرشیو دسته‌های هدف موجود تا جای ممکن با حفظ نامک همان term نگه داشته می‌شود. این عملیات روی سایت زنده از طرف این محیط قابل اجرا نیست و باید مدیر آن را پس از نصب قالب اجرا کند.

ریشهٔ API: `/wp-json/aramis/v1/`

در پیشخوان، API باید فعال باشد و کلید آن تنظیم شده باشد. کلید را فقط در هدر `X-Aramis-Api-Key` بفرستید؛ آن را در URL یا query string قرار ندهید. درخواست‌ها/رویدادها در گزارش ممیزی API ثبت می‌شوند.

## موجودی فقط‌خواندنی تگ‌ها/دسته‌ها برای بازبینی

```http
GET /wp-json/aramis/v1/taxonomy/inventory?page=1&per_page=100
X-Aramis-Api-Key: <API_KEY>
```

این endpoint همهٔ category/tag termها را با `id`, `name`, `slug`, `description`, `parent_id`, `count`, نشانی آرشیو و متادیتای SEO آرشیوها برمی‌گرداند. در بخش `articles` (صفحه‌بندی‌شده) برای هر مقاله/برگه، ID، عنوان، نامک، وضعیت، نشانی، term IDهای دسته/تگ و فیلدهای SEO ثبت شده است. **متن مقاله، کلید API و هیچ تغییری در سایت** در این فراخوانی نیست. فهرست termها در هر صفحه تکرار می‌شود تا هر فایل صفحه مستقل بماند.

برای گرفتن صفحه‌های بعدی فقط `page=2`, `page=3` و… را قرار دهید تا به `total_pages` برسید. نمونهٔ ذخیرهٔ صفحهٔ اول در ترمینال خودتان:

```sh
export ARAMIS_SITE='https://your-site.example'
export ARAMIS_API_KEY='کلید را فقط در ترمینال محلی وارد کنید'
curl -fsS -H "X-Aramis-Api-Key: $ARAMIS_API_KEY" "$ARAMIS_SITE/wp-json/aramis/v1/taxonomy/inventory?page=1&per_page=100" -o taxonomy-inventory-1.json
```

اگر `total_pages` بیشتر از ۱ است، همین درخواست را با شمارهٔ صفحهٔ بعد تکرار کنید. فایل‌های JSON را می‌توان به‌صورت محلی ذخیره کرد؛ کلید API را در گفتگو یا URL نفرستید.

## فهرست مقاله‌ها

```http
GET /wp-json/aramis/v1/content?page=1&per_page=50&status=all
X-Aramis-Api-Key: <API_KEY>
```

- `per_page` بین ۱ تا ۱۰۰ است؛ `page` برای صفحه‌بندی استفاده می‌شود.
- وضعیت پیش‌فرض `publish` است. `status=all` نوشته‌های منتشرشده، پیش‌نویس، در انتظار بررسی، زمان‌بندی‌شده، خصوصی و در انتظار بررسی پزشکی را می‌آورد (نوشته‌های زباله‌دان را شامل نمی‌شود).
- هر رکورد شامل ID، نامک، وضعیت، نشانی، زمان آخرین ویرایش و endpoint دریافت جزئیات است.
- فیلد `in_news_sitemap` مشخص می‌کند مقاله در `/news-sitemap.xml` فعلی آمده یا نه. نقشهٔ خبری فعلی حداکثر ۵۰ مقالهٔ منتشرشدهٔ جدیدتر را فهرست می‌کند؛ endpoint صفحه‌بندی‌شدهٔ API برای دسترسی به کل فهرست است.

## خواندن همهٔ جزئیات

با شناسه:

```http
GET /wp-json/aramis/v1/content/item/123
X-Aramis-Api-Key: <API_KEY>
```

با نامک مقاله:

```http
GET /wp-json/aramis/v1/content/item/home-nursing-guide?key_type=slug
X-Aramis-Api-Key: <API_KEY>
```

برای برگه، `post_type=page` را هم بفرستید. اگر نامک صرفاً عدد است، `key_type=slug` ابهام با ID را برطرف می‌کند. API در پاسخ، `id`, `status`, `modified_gmt`, `url` و شیء کامل `fields` را می‌دهد.

## ویرایش جزئی یا جایگزینی کامل

`PATCH` فقط فیلدهای ارسال‌شده را تغییر می‌دهد:

```http
PATCH /wp-json/aramis/v1/content/item/123
Content-Type: application/json
X-Aramis-Api-Key: <API_KEY>

{
  "fields": {
    "slug": "home-nursing-guide",
    "seo_title": "راهنمای خدمات پرستاری در منزل",
    "meta_description": "توضیح متای مقاله",
    "focus_keyword": "پرستاری در منزل",
    "canonical_url": "",
    "robots_directive": "",
    "og_title": "عنوان اشتراک‌گذاری",
    "og_description": "توضیح اشتراک‌گذاری",
    "geo_primary_service": "پرستاری در منزل",
    "geo_target_area": "تهران",
    "geo_entity_name": "آرامیس",
    "geo_latitude": "",
    "geo_longitude": "",
    "tags": ["پرستاری در منزل", "مراقبت در منزل"],
    "categories": ["مقالات پزشکی"],
    "featured_image": null
  }
}
```

همین endpoint با `PUT` **جایگزینی کامل** انجام می‌دهد و وجود تمام ۱۹ فیلد زیر را لازم دارد؛ برای این کار، می‌توان شیء `fields` را از پاسخ GET ویرایش کرد و دوباره فرستاد:

- محتوای اصلی: `title`, `slug`, `excerpt`, `content`
- SEO: `seo_title`, `meta_description`, `focus_keyword`, `canonical_url`, `robots_directive`, `og_title`, `og_description`
- GEO: `geo_primary_service`, `geo_target_area`, `geo_entity_name`, `geo_latitude`, `geo_longitude`
- طبقه‌بندی و تصویر: `tags`, `categories`, `featured_image`

در `PUT`، آرایهٔ خالی برای `tags` یا `categories` آن طبقه‌بندی را پاک می‌کند، رشتهٔ خالی متادیتای همان فیلد را پاک می‌کند، و `featured_image: null` تصویر شاخص را برمی‌دارد. برای مختصات، عرض و طول باید با هم ارائه شوند یا هر دو خالی باشند. دسته‌بندی باید از قبل در سایت وجود داشته باشد. تصویر خارجی خودکار دریافت نمی‌شود؛ تصویر باید در رسانه‌های همین سایت موجود باشد و شیء آن به شکل `{"id": 123, "url": "https://…", "alt": "…"}` فرستاده شود.

نامک فقط حروف کوچک انگلیسی، عدد و خط تیره می‌پذیرد. دستورهای robots مجاز عبارت‌اند از: رشتهٔ خالی، `index,follow`, `noindex,follow`, `index,nofollow` و `noindex,nofollow`؛ canonical باید خالی یا HTTPS معتبر باشد.

اگر متن مقالهٔ منتشرشده واقعاً تغییر کند، API آن را به وضعیت بازبینی پزشکی منتقل می‌کند و در پاسخ `review_required: true` می‌دهد. وضعیت انتشار با این endpoint مستقیماً قابل تغییر نیست.
