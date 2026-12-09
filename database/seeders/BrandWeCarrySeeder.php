<?php

namespace Database\Seeders;

use App\Models\BrandWeCarry;
use Illuminate\Database\Seeder;

class BrandWeCarrySeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['brand_name' => 'Microsoft',    'website_url' => 'https://microsoft.com',    'order' => 1],
            ['brand_name' => 'Google',        'website_url' => 'https://google.com',        'order' => 2],
            ['brand_name' => 'AWS',           'website_url' => 'https://aws.amazon.com',    'order' => 3],
            ['brand_name' => 'Salesforce',    'website_url' => 'https://salesforce.com',    'order' => 4],
            ['brand_name' => 'HubSpot',       'website_url' => 'https://hubspot.com',       'order' => 5],
            ['brand_name' => 'Cloudflare',    'website_url' => 'https://cloudflare.com',    'order' => 6],
            ['brand_name' => 'Shopify',       'website_url' => 'https://shopify.com',       'order' => 7],
            ['brand_name' => 'Adobe',         'website_url' => 'https://adobe.com',         'order' => 8],
        ];

        foreach ($brands as $brand) {
            BrandWeCarry::firstOrCreate(
                ['brand_name' => $brand['brand_name']],
                array_merge($brand, ['status' => 'active'])
            );
        }
    }
}
