<?php

namespace App\Helpers;

use App\Models\GeneralSetting;

class SettingsHelper
{
    /**
     * Get a setting value by key from GeneralSetting.
     * Supports dot notation for array access.
     * 
     * @param string $key The setting key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = GeneralSetting::getCached();

        if (str_contains($key, '.')) {
            return data_get($settings, $key, $default);
        }

        return $settings->{$key} ?? $default;
    }

    /**
     * Get site name.
     */
    public static function siteName(): ?string
    {
        return self::get('site_name');
    }

    /**
     * Get site email.
     */
    public static function siteEmail(): ?string
    {
        return self::get('site_email');
    }

    /**
     * Get phone.
     */
    public static function phone(): ?string
    {
        return self::get('phone');
    }

    /**
     * Get address.
     */
    public static function address(): ?string
    {
        return self::get('address');
    }

    /**
     * Get logo URL.
     */
    public static function logoUrl(): ?string
    {
        return GeneralSetting::getCached()->getLogoUrl();
    }

    /**
     * Get favicon URL.
     */
    public static function faviconUrl(): ?string
    {
        return GeneralSetting::getCached()->getFaviconUrl();
    }

    /**
     * Get social link by platform.
     */
    public static function socialLink(string $platform): ?string
    {
        return self::get("social_links.{$platform}");
    }

    /**
     * Get all social links.
     */
    public static function socialLinks(): array
    {
        return self::get('social_links', []);
    }
}
