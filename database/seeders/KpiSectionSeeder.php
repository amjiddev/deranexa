<?php

namespace Database\Seeders;

use App\Models\KpiSection;
use Illuminate\Database\Seeder;

class KpiSectionSeeder extends Seeder
{
    public function run(): void
    {
        $kpis = [
            [
                'title'           => 'Projects Delivered',
                'description'     => 'Successfully completed projects across all service areas.',
                'count'           => '250+',
                'icon'            => 'fa-project-diagram',
                'show_on_landing' => true,
                'order'           => 1,
            ],
            [
                'title'           => 'Client Satisfaction',
                'description'     => 'Consistently rated by clients across all engagements.',
                'count'           => '98%',
                'icon'            => 'fa-smile',
                'show_on_landing' => true,
                'order'           => 2,
            ],
            [
                'title'           => 'Years of Excellence',
                'description'     => 'Delivering premium solutions since our founding.',
                'count'           => '12+',
                'icon'            => 'fa-history',
                'show_on_landing' => true,
                'order'           => 3,
            ],
            [
                'title'           => 'Expert Team Members',
                'description'     => 'Specialists across technology, marketing, and consulting.',
                'count'           => '40+',
                'icon'            => 'fa-users',
                'show_on_landing' => true,
                'order'           => 4,
            ],
        ];

        foreach ($kpis as $kpi) {
            KpiSection::firstOrCreate(
                ['title' => $kpi['title']],
                $kpi
            );
        }
    }
}
