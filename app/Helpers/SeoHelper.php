<?php

namespace App\Helpers;

use App\Models\GeneralSetting;

class SeoHelper
{
    /**
     * Generate SEO title with site name
     */
    public static function title(string $pageTitle = ''): string
    {
        $siteName = setting('site_name', 'DeraNexa');
        
        if (!$pageTitle) {
            return $siteName . ' - Premium IT Solutions & Digital Marketing';
        }

        return $pageTitle . ' - ' . $siteName;
    }

    /**
     * Generate meta description (150-160 characters)
     */
    public static function description(string $description = ''): string
    {
        if (!$description) {
            $description = setting('meta_description', 'Premium IT solutions, digital marketing, and business consulting services');
        }

        // Trim to 160 characters
        if (strlen($description) > 160) {
            $description = substr($description, 0, 157) . '...';
        }

        return $description;
    }

    /**
     * Generate meta keywords
     */
    public static function keywords(string $keywords = ''): string
    {
        if (!$keywords) {
            $keywords = setting('meta_keywords', 'IT solutions, digital marketing, web development, consulting');
        }

        return $keywords;
    }

    /**
     * Generate Open Graph image URL
     */
    public static function ogImage(string $image = ''): string
    {
        if (!$image) {
            $image = setting('og_image') ?: setting('logo');
        }

        if (!$image) {
            return asset('images/og-default.jpg');
        }

        if (str_starts_with($image, 'http')) {
            return $image;
        }

        return asset('storage/' . $image);
    }

    /**
     * Generate canonical URL
     */
    public static function canonical(string $url = ''): string
    {
        if (!$url) {
            $url = request()->url();
        }

        // Remove query parameters except those that affect content
        $url = parse_url($url);
        return $url['scheme'] . '://' . $url['host'] . ($url['path'] ?? '/');
    }

    /**
     * Get robots meta tag
     */
    public static function robots(string $robots = 'index, follow'): string
    {
        return $robots;
    }

    /**
     * Get current page breadcrumbs for schema
     */
    public static function breadcrumbs(array $items = []): array
    {
        $breadcrumbs = [
            [
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
        ];

        foreach ($items as $index => $item) {
            $breadcrumbs[] = [
                'position' => count($breadcrumbs) + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? '#',
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Get organization schema
     */
    public static function organizationSchema(): array
    {
        $settings = GeneralSetting::getCached();
        $socialLinks = array_values(array_filter($settings->social_links ?? []));
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $settings->site_name,
            'url' => url('/'),
            'description' => $settings->meta_description,
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'telephone' => $settings->phone,
                'email' => $settings->site_email,
                'contactType' => 'customer service',
            ]],
            'sameAs' => $socialLinks,
        ];

        if ($settings->og_image || $settings->logo) {
            $schema['logo'] = self::ogImage();
        }

        return $schema;
    }

    /**
     * Get website schema
     */
    public static function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => setting('site_name'),
            'url' => url('/'),
            'description' => setting('meta_description'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => url('/blog') . '?search={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function homepageSchema(): array
    {
        $customSchema = GeneralSetting::getCached()->schema_markup;
        if (filled($customSchema)) {
            $decodedSchema = json_decode($customSchema, true, 512, JSON_THROW_ON_ERROR);

            if (is_array($decodedSchema)) {
                return $decodedSchema;
            }
        }

        $website = self::websiteSchema();
        $organization = self::organizationSchema();
        unset($website['@context'], $organization['@context']);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [$website, $organization],
        ];
    }

    /**
     * Get breadcrumb schema
     */
    public static function breadcrumbSchema(array $items = []): array
    {
        $breadcrumbItems = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
        ];

        foreach ($items as $index => $item) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => count($breadcrumbItems) + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? '#',
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];
    }

    /**
     * Get service schema
     */
    public static function serviceSchema($service): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->name,
            'description' => $service->description ?? '',
            'image' => $service->image ? asset('storage/' . $service->image) : '',
            'provider' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
                'url' => config('app.url'),
            ],
            'areaServed' => 'US',
            'serviceType' => $service->name,
        ];
    }

    /**
     * Get blog posting schema
     */
    public static function blogPostingSchema($blog): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $blog->title,
            'description' => $blog->getExcerpt(160) ?? '',
            'image' => $blog->thumbnail ? asset('storage/' . $blog->thumbnail) : '',
            'datePublished' => $blog->created_at->toIso8601String(),
            'dateModified' => $blog->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::ogImage(),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => route('blog.detail', $blog->slug),
            ],
        ];
    }

    /**
     * Get portfolio/product schema
     */
    public static function productSchema($portfolio): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $portfolio->title,
            'description' => $portfolio->description ?? '',
            'image' => $portfolio->image ? asset('storage/' . $portfolio->image) : '',
            'brand' => [
                '@type' => 'Brand',
                'name' => $portfolio->client ?? setting('site_name', 'DeraNexa'),
            ],
            'manufacturer' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
            ],
            'offers' => [
                '@type' => 'Offer',
                'availability' => 'https://schema.org/Available',
                'priceCurrency' => 'USD',
                'price' => 'Contact for price',
            ],
        ];
    }

    /**
     * Get case study schema
     */
    public static function caseStudySchema($caseStudy): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Case',
            'name' => $caseStudy->title,
            'description' => $caseStudy->description ?? '',
            'image' => $caseStudy->featured_image ? asset('storage/' . $caseStudy->featured_image) : '',
            'datePublished' => $caseStudy->created_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'DeraNexa'),
            ],
        ];
    }

    /**
     * Get local business schema
     */
    public static function localBusinessSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => setting('site_name', 'DeraNexa'),
            'image' => self::ogImage(),
            'description' => setting('meta_description'),
            'url' => config('app.url'),
            'telephone' => setting('phone', ''),
            'email' => setting('site_email', ''),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => setting('address', ''),
                'addressCountry' => 'US',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '0',
                'longitude' => '0',
            ],
            'sameAs' => [
                setting('social_links.facebook', ''),
                setting('social_links.twitter', ''),
                setting('social_links.linkedin', ''),
            ],
        ];
    }
}
