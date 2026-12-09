<?php

namespace App\Config;

/**
 * Google AdSense Configuration Helper
 * 
 * This helper class provides easy access to AdSense configuration
 * and helps manage ad placement across the application.
 */
class AdSenseConfig
{
    /**
     * Get the AdSense client ID
     */
    public static function getClientId(): string
    {
        return config('services.adsense.client_id', env('ADSENSE_CLIENT_ID', 'ca-pub-xxxxxxxxxxxxxxxx'));
    }

    /**
     * Get the AdSense ad slot ID
     */
    public static function getAdSlot(): string
    {
        return config('services.adsense.ad_slot', env('ADSENSE_AD_SLOT', '0000000000'));
    }

    /**
     * Check if AdSense is enabled
     */
    public static function isEnabled(): bool
    {
        $clientId = self::getClientId();
        return $clientId !== 'ca-pub-xxxxxxxxxxxxxxxx' && !empty($clientId);
    }

    /**
     * Get specific ad slot by name
     * 
     * Example usage:
     * AdSenseConfig::getSlotByName('homepage')
     */
    public static function getSlotByName(string $name): ?string
    {
        $slots = config('services.adsense.slots', [
            'homepage' => '0000000000',
            'sidebar' => '1111111111',
            'footer' => '2222222222',
        ]);

        return $slots[$name] ?? null;
    }

    /**
     * Validate ad slot format
     */
    public static function isValidSlot(string $slot): bool
    {
        return preg_match('/^\d{16}$/', $slot) === 1;
    }

    /**
     * Validate client ID format
     */
    public static function isValidClientId(string $clientId): bool
    {
        return preg_match('/^ca-pub-\d{16}$/', $clientId) === 1;
    }
}
