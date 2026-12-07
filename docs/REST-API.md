# REST API مقاله‌های آرامیس

ریشهٔ API: `/wp-json/aramis/v1/`

در پیشخوان، API باید فعال باشد و کلید آن تنظیم شده باشد. کلید را فقط در هدر `X-Aramis-Api-Key` بفرستید؛ آن را در URL یا query string قرار ندهید. درخواست‌ها/رویدادها در گزارش ممیزی API ثبت می‌شوند.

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
