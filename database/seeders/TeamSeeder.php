<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'full_name'    => 'Robert Sterling',
                'position'     => 'Chief Executive Officer',
                'bio'          => 'Robert brings over 20 years of experience in technology and business leadership, having previously led enterprise transformation projects across Fortune 500 companies.',
                'email'        => 'robert.sterling@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/robertsterling'],
                'order'        => 1,
                'status'       => 'active',
            ],
            [
                'full_name'    => 'Elena Vasquez',
                'position'     => 'Chief Technology Officer',
                'bio'          => 'Elena is a seasoned engineer with deep expertise in cloud architecture, cybersecurity, and scalable system design. She leads our technical strategy and innovation initiatives.',
                'email'        => 'elena.vasquez@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/elenavasquez', 'github' => 'https://github.com/elenavasquez'],
                'order'        => 2,
                'status'       => 'active',
            ],
            [
                'full_name'    => 'James Caldwell',
                'position'     => 'Head of Digital Marketing',
                'bio'          => 'James has spearheaded digital campaigns for over 150 brands, delivering consistent revenue growth through data-driven strategy and creative execution.',
                'email'        => 'james.caldwell@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/jamescaldwell', 'twitter' => 'https://twitter.com/jamescaldwell'],
                'order'        => 3,
                'status'       => 'active',
            ],
            [
                'full_name'    => 'Naomi Okafor',
                'position'     => 'Lead Business Consultant',
                'bio'          => 'Naomi specialises in operational transformation and strategic growth planning. Her analytical approach has generated over $50M in documented client value.',
                'email'        => 'naomi.okafor@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/naomiokafor'],
                'order'        => 4,
                'status'       => 'active',
            ],
            [
                'full_name'    => 'Daniel Park',
                'position'     => 'Senior Full-Stack Developer',
                'bio'          => 'Daniel architects and builds high-performance web platforms. With expertise in Laravel, React, and cloud-native technologies, he leads our core development team.',
                'email'        => 'daniel.park@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/danielpark', 'github' => 'https://github.com/danielpark'],
                'order'        => 5,
                'status'       => 'active',
            ],
            [
                'full_name'    => 'Isabelle Moreau',
                'position'     => 'Creative Director',
                'bio'          => 'Isabelle oversees all brand and design work at DeraNexa. Her award-winning design philosophy marries luxury aesthetics with measurable business impact.',
                'email'        => 'isabelle.moreau@deranexa.com',
                'social_links' => ['linkedin' => 'https://linkedin.com/in/isabellemoreau'],
                'order'        => 6,
                'status'       => 'active',
            ],
        ];

        foreach ($members as $member) {
            Team::firstOrCreate(
                ['email' => $member['email']],
                $member
            );
        }
    }
}
