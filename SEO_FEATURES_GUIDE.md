# DeraNexa SEO Features — Complete Guide

Yeh guide project ke SEO aur tracking pages ka practical introduction hai: admin screens, public endpoints, data flow, code locations, validation, cache, tests aur manual verification. Is mein pehle se maujood SEO code aur recent additions dono cover hain. Yeh poori Laravel application ke har business page ka code reference nahi hai; scope SEO features aur un se directly related public output hai.

## 1. Feature overview

| Feature / page | Admin location | Public URL / output |
|---|---|---|
| Search engine verification | `/admin/settings/search-engine-verification` | Public pages ke `<head>` mein Google/Bing verification meta tags |
| SEO Analytics & Tracking | `/admin/seo-analytics` | Public homepage aur technical SEO endpoints ka status |
| General settings / tracking | `/admin/settings/general` | Analytics, Clarity, AdSense, OG image, site/contact details |
| Robots.txt | `/admin/settings/robots.txt` | `/robots.txt` |
| Managed sitemap URLs | `/admin/sitemap` | `/sitemap.xml` |
| llms.txt | `/admin/settings/llms.txt` | `/llms.txt` |
| Schema Markup (JSON-LD) | `/admin/settings/schema-markup` | Homepage `<script type="application/ld+json">` |
| AdSense publisher declaration | No editor; publisher record is currently defined in code | `/ads.txt` |

Admin pages are registered in `routes/web.php` in the settings permission group. They use the existing admin authentication, verified-email, admin, and `manage_settings` permission middleware. Sidebar entries are in `resources/views/admin/partials/settings-sidebar.blade.php` and `resources/views/layouts/admin/sidebar.blade.php`.

## 2. Settings storage and cache behavior

SEO and site-wide values are stored in the existing `general_settings` table through `App\Models\GeneralSetting`; this project does not use a separate `settings` table.

Relevant columns include:

- Site/contact: `site_name`, `meta_description`, `site_email`, `phone`, `logo`, `social_links`
- Search and analytics: `google_site_verification`, `bing_site_verification`, `google_analytics_id`, `clarity_project_id`
- Ads and sharing: `adsense_client_id`, `adsense_slot_homepage`, `adsense_slot_sidebar`, `adsense_slot_footer`, `og_image`
- Text/schema: `robots_txt`, `llms_txt`, `schema_markup`

`GeneralSetting::getCached()` reads the settings record into a 24-hour application cache. `GeneralSetting::clearCache()` clears the settings cache, SEO Analytics homepage-result cache, and llms.txt content cache. Settings controllers call it after updates. Blog, Service and CaseStudy model save/delete hooks clear the llms.txt generated-content cache.

Related source:

- `app/Models/GeneralSetting.php`
- `app/Http/Controllers/Admin/GeneralSettingController.php`
- `database/migrations/2026_10_20_000001_add_tracking_fields_to_general_settings.php`
- `database/migrations/2026_10_20_000003_add_llms_txt_to_general_settings.php`
- `database/migrations/2026_10_20_000004_add_schema_markup_to_general_settings.php`

## 3. Search Engine Verification page

**Admin screen:** `/admin/settings/search-engine-verification`

The screen accepts only the verification token (the value inside the meta tag's `content` attribute), not a full HTML tag. The controller validates each value as nullable text, maximum 100 characters, and restricted to letters, digits, `_`, and `-`.

After saving:

1. `SearchEngineVerificationController@update` stores the codes in `general_settings`.
2. It clears the settings and homepage-status caches.
3. The public layout reads the current cached settings.
4. If configured, it safely escapes these tags into the public `<head>`:

```html
<meta name="google-site-verification" content="...">
<meta name="msvalidate.01" content="...">
```

Relevant files:

- `app/Http/Controllers/Admin/SearchEngineVerificationController.php`
- `resources/views/admin/settings/search-engine-verification/edit.blade.php`
- `resources/views/layouts/frontend.blade.php`

## 4. Analytics, Clarity, AdSense, and consent

**Admin screen:** `/admin/settings/general`

The General Settings form includes GA measurement ID, Clarity project ID, AdSense client ID/slot configuration, and a dedicated OG image field. Tracking inputs are validated as nullable strings, up to 100 characters, with a restricted identifier character set.

On the public layout, `components/premium-cookie-consent.blade.php` reads the saved GA and Clarity IDs as safely encoded JavaScript values. They load only after the visitor grants analytics consent. AdSense elements are rendered only for valid client/slot configuration; the AdSense script and ad initialization are deferred until marketing consent. Admin layout does not use this public consent/tracking component.

### Consent banner UI and behavior

The consent component is a compact fixed banner at the bottom of the viewport, not an in-flow footer section or a full-screen blocking backdrop. Its dark panel uses a responsive flex layout on wide screens and stacks content/buttons on small screens. The current panel max-width is 1040px; spacing, text, and buttons are intentionally compact.

The Alpine component is initialized with `x-data="premiumCookieConsent()"`; its JavaScript factory is emitted in a separate `<script>` block rather than embedded in a quoted HTML attribute. This prevents injected setting values or JavaScript source from breaking the HTML attribute and appearing as raw page text. CSS is emitted directly by the component so it is available even though the component renders after the layout head's `@stack('styles')`.

- First visit: show the banner after a short delay.
- Accept All: save all optional preferences, load analytics/Clarity and marketing ads, then dismiss.
- Reject Optional: save the rejection and dismiss without loading optional trackers/ads.
- Customize: expose the category toggles; Save Preferences stores the selection and loads only the opted-in categories.
- Reload: read the stored `cookie_consent` choice from `localStorage` and keep the banner hidden; malformed saved JSON is cleared and the banner is offered again.
- Dismissal uses Alpine's transition; the banner itself does not leave a backdrop blocking the page.

The accepted/rejected status is also mirrored in a browser cookie. Cookie persistence is browser-local; clearing local storage/cookies or using another browser can show the banner again.

Relevant files:

- `resources/views/admin/settings/general/index.blade.php`
- `app/Http/Controllers/Admin/GeneralSettingController.php`
- `resources/views/components/premium-cookie-consent.blade.php`
- `resources/views/components/adsense-ad.blade.php`
- `resources/views/layouts/partials/navbar.blade.php`
- `tests/Feature/AdSenseConsentTest.php` checks that ad markup is deferred and the consent JavaScript is not rendered as visible page text.

`/ads.txt` currently returns the configured publisher record from the stateless route definition:

```text
google.com, pub-6622968716122106, DIRECT, f08c47fec0942fa0
```

If the publisher account changes, update that route record to match the real AdSense account.

## 5. SEO Analytics & Tracking dashboard

**Admin screen:** `/admin/seo-analytics`

The dashboard combines published-content metadata counts with checks against the public site. The homepage request has a short HTTP timeout and is cached for five minutes; settings saves clear that result cache.

Technical checks include:

- Google/Bing verification values: compares saved token to matching rendered homepage meta tag.
- Google Analytics: checks that a configured measurement ID appears in public homepage HTML.
- Microsoft Clarity: reports whether a project ID is saved.
- Robots: reports a global crawl block only when `User-agent: *` has `Disallow: /`. A bot-specific rule alone does not trigger the warning.
- llms.txt: reports Custom vs Auto-generated, checks status 200/non-empty, and links to its editor.
- ads.txt, canonical URL, valid JSON-LD, sitemap XML URL count, and homepage noindex.
- Schema Markup JSON-LD status explicitly reports **Custom** or **Auto-generated**, its rendered validity/status, and an Edit link.

The robots group logic is in `app/Support/RobotsTxtAnalyzer.php`. Dashboard controller and view:

- `app/Http/Controllers/Admin/SeoAnalyticsController.php`
- `resources/views/admin/seo-analytics/index.blade.php`

These are configuration and rendering checks; they do not import Google Search Console rankings, Google Analytics visitor data, or external account reports.

## 6. Robots.txt

**Admin screen:** `/admin/settings/robots.txt`  
**Public endpoint:** `/robots.txt`

The admin textarea stores the directives in `general_settings.robots_txt`. The public controller serves the saved file (or `config/robots.php` default) and replaces `{sitemap_url}` with the current application's `/sitemap.xml` URL.

Public response:

- `Content-Type: text/plain; charset=utf-8`
- `Cache-Control: public, max-age=3600`
- No web session, CSRF, cookie encryption, or queued-cookie middleware

The admin editor is `app/Http/Controllers/Admin/RobotsSettingController.php` and `resources/views/admin/settings/robots/edit.blade.php`. Robots directives are user-managed text, so review the resulting public file before saving if rules are being changed.

## 7. XML Sitemap

**Admin screen:** `/admin/sitemap`  
**Public endpoint:** `/sitemap.xml`

The managed sitemap screen lets an authorized administrator add, edit, activate/deactivate, and delete custom URLs. URL validation allows relative paths or absolute HTTP(S) URLs, rejects duplicate managed URL records, and validates priority, change frequency, last modified date, and optional image URLs.

The public sitemap combines:

- Active managed `SitemapEntry` records
- Active services
- Active portfolio/case-study entries
- Published blogs
- Case studies

Relative managed URLs and image paths are converted with `url()`. Dynamic entries matching managed URLs are excluded. Published blog entries with identical normalized content are deduplicated in sitemap output. `/team` is included through the managed sitemap setup when its migration/entry exists.

Public response is XML (`application/xml`) with public one-hour cache. Relevant files:

- `app/Http/Controllers/Admin/SitemapController.php`
- `app/Http/Controllers/SitemapController.php`
- `resources/views/admin/sitemap/index.blade.php`
- `resources/views/sitemap.blade.php`
- `database/migrations/2026_10_20_000002_add_team_to_sitemap_entries.php`

## 8. llms.txt

**Admin screen:** `/admin/settings/llms.txt`  
**Public endpoint:** `/llms.txt`

The admin editor can save custom text, preview the public file, or reset to recommended generated content. A saved `llms_txt` value takes precedence. If it is null/empty, `LlmsContentGenerator` builds a fresh Markdown guide using database/site settings:

1. Site name and cleaned site description
2. `## Pages`: About, Services, Portfolio, Blog, Contact, Privacy Policy, Terms and Conditions, Disclaimer
3. Active services
4. Active case studies
5. Up to 10 latest published blogs
6. Contact email and formatted phone

Item descriptions use meta description first, then available excerpt/body fields. HTML/Markdown is removed, whitespace is collapsed, and text is truncated at a word boundary at 160 characters with one Unicode ellipsis. A long single word with no spaces is hard-cut at 160 characters, then receives `…`.

Generated links use Laravel `url()` rather than a hardcoded site hostname. Locally saved phone numbers are formatted with the Pakistan `+92` prefix.

Caching:

- Public output cache key: `public.llms_txt`
- Response content type: `text/plain; charset=utf-8`
- Public cache header: `Cache-Control: public, max-age=3600`
- Application content cache lasts five minutes
- Settings and relevant content saves/deletes invalidate generated llms content

Relevant files:

- `app/Support/LlmsContentGenerator.php`
- `app/Http/Controllers/LlmsController.php`
- `app/Http/Controllers/Admin/LlmsSettingController.php`
- `resources/views/admin/settings/llms/edit.blade.php`
- `tests/Unit/Support/LlmsContentGeneratorTest.php`
- `tests/Feature/LlmsTxtTest.php`

The generated text reflects the current database. Review titles, descriptions, contact details, and published/active status in admin; this guide does not modify site content.

## 9. Schema Markup (JSON-LD)

**Admin screen:** `/admin/settings/schema-markup`  
**Public output:** homepage HTML `<head>`

The editor accepts a JSON object or array only (maximum 100,000 characters). Do not include `<script>` wrappers. Invalid JSON is rejected. Saving custom JSON replaces the generated homepage schema; **Reset to generated** clears the saved value.

When there is no saved custom schema, `SeoHelper::homepageSchema()` produces:

- A `WebSite` block with site name, description, URL, and SearchAction
- An `Organization` block with site name, URL, logo if available, contact email/phone, and saved social links

The frontend layout encodes the schema using `JSON_UNESCAPED_SLASHES`, `JSON_UNESCAPED_UNICODE`, `JSON_HEX_TAG`, and `JSON_HEX_AMP` before placing it inside `<script type="application/ld+json">`. This keeps the JSON valid while preventing unsafe tag termination.

Relevant files:

- `app/Http/Controllers/Admin/SchemaMarkupController.php`
- `resources/views/admin/settings/schema-markup/edit.blade.php`
- `app/Helpers/SeoHelper.php`
- `resources/views/layouts/frontend.blade.php`

## 10. Shared public layout SEO output

The frontend layout (`resources/views/layouts/frontend.blade.php`) provides shared head metadata and schema output:

- Canonical and Open Graph URL use `url()->current()` so query parameters are omitted.
- Verification meta tags appear only when values are configured.
- Open Graph image uses a page override, dedicated saved OG image, or existing fallback helper.
- OG image width/height are included on the homepage or when a dedicated OG image is configured; image alt text is included.
- The page includes one `theme-color` value and `mobile-web-app-capable`.
- Homepage JSON-LD uses custom or generated schema; other public pages use their page-provided schema or the Organization schema.

Page-specific title/description/image sections can still override shared defaults where the Blade page supplies them.

## 11. Stateless endpoint routing and headers

`bootstrap/app.php` loads `routes/web.php` as the Laravel `web` group, then loads `routes/stateless.php` in the routing callback. The latter declares only the four public SEO endpoints and does not attach `web` or another middleware group. Admin routes stay in `routes/web.php` and keep their existing middleware.

| Endpoint | Content type | Cache |
|---|---|---|
| `/llms.txt` | `text/plain; charset=utf-8` | Public, 3600 seconds |
| `/robots.txt` | `text/plain; charset=utf-8` | Public, 3600 seconds |
| `/sitemap.xml` | `application/xml` | Public, 3600 seconds |
| `/ads.txt` | `text/plain; charset=utf-8` | Public, 3600 seconds |

The stateless endpoint tests assert no `Set-Cookie` for llms, robots, and sitemap; Ads.txt has its own publisher-record test. Relevant files are `bootstrap/app.php`, `routes/stateless.php`, and `tests/Feature/`.

## 12. Other directly related SEO work

Recent homepage work also addressed server-rendering FAQs rather than relying on a client-side fetch, sitemap URL normalization/deduplication, public layout canonical/OG metadata, and image loading metadata. Check the actual FAQ content and public homepage rendering after deploying because the rendered output uses the current database settings/content.

## 13. Database migrations and deployment

The recent SEO additions include migrations for tracking/OG settings, the managed `/team` sitemap entry, llms custom text, and custom schema. Before deployment:

1. Back up the production database.
2. Deploy the code and run `php artisan migrate --force`.
3. Confirm the migrations complete and the settings record has the expected fields.
4. Save/review the values in Admin → Settings.
5. Run `php artisan optimize:clear` (or the project's deployment cache procedure) if application config/routes/views were cached.
6. Check the public endpoints and public homepage after deployment.

Do not run migrations in production without the usual backup/deployment process. This guide does not change database records.

## 14. Verification commands

From the Laravel project root:

```powershell
php artisan route:list --path=llms -v
php artisan route:list --path=robots -v
php artisan route:list --path=sitemap.xml -v
php artisan route:list --path=ads.txt -v
php artisan route:list --path=admin/settings/schema-markup -v

php artisan test tests\Unit\Support\LlmsContentGeneratorTest.php
php artisan test tests\Feature\StatelessSeoEndpointsTest.php
php artisan test tests\Feature\LlmsTxtTest.php
php artisan test tests\Feature\AdsTxtTest.php
```

Inspect response headers from a running local server:

```powershell
curl.exe -I http://localhost:8000/llms.txt
curl.exe -I http://localhost:8000/robots.txt
curl.exe -I http://localhost:8000/sitemap.xml
curl.exe -I http://localhost:8000/ads.txt
```

Expected: HTTP 200, the endpoint-specific content type, `Cache-Control` containing `public` and `max-age=3600`, and no `Set-Cookie`.

## 15. Manual admin/public checklist

- [ ] Save valid Google and Bing tokens; verify the tags appear in the public homepage source.
- [ ] Save GA and Clarity IDs; reject analytics consent and confirm neither loads; accept consent and confirm they load on the public site only.
- [ ] Save valid AdSense client/slot values; reject marketing consent and confirm no ad script loads; accept marketing consent and verify the ad renders.
- [ ] Check `/ads.txt` publisher ID against the real AdSense account.
- [ ] Save a robots rule and confirm `{sitemap_url}` resolves to the current domain.
- [ ] Add/disable a managed sitemap URL and inspect `/sitemap.xml`; verify `/team` is listed if its entry is active.
- [ ] Preview `/llms.txt`; confirm the site data, page links, descriptions, and contact details are correct. Review any generated content that may be placeholder-like or duplicated in the database.
- [ ] Save custom JSON-LD and check that the homepage contains one valid JSON-LD script; reset and confirm WebSite and Organization schema return.
- [ ] Check SEO Analytics statuses after saving settings and allow for its five-minute public homepage cache.
- [ ] Confirm logged-out access to all `/admin/...` routes redirects to login; do not confuse these protected screens with the four stateless public text/XML endpoints.
