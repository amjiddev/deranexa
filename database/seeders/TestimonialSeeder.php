<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Alexandra Chen',
                'title'         => 'CEO',
                'company'       => 'TechVentures Ltd.',
                'review'        => 'DeraNexa transformed our entire digital infrastructure. Their team\'s expertise and absolute dedication is unmatched in the industry. Revenue grew by 40% in just six months.',
                'rating'        => 5,
                'order'         => 1,
                'status'        => 'active',
            ],
            [
                'customer_name' => 'Marcus Williams',
                'title'         => 'CMO',
                'company'       => 'Global Brands Inc.',
                'review'        => 'The digital marketing strategy they developed was exceptional. Clear, measurable ROI from day one and a team that genuinely understands the premium market segment.',
                'rating'        => 5,
                'order'         => 2,
                'status'        => 'active',
            ],
            [
                'customer_name' => 'Sophia Laurent',
                'title'         => 'Founder',
                'company'       => 'Prestige Consulting Group',
                'review'        => 'Working with DeraNexa elevated our brand to an entirely new level. Their attention to detail and unwavering commitment to excellence is simply extraordinary.',
                'rating'        => 5,
                'order'         => 3,
                'status'        => 'active',
            ],
            [
                'customer_name' => 'James Thornton',
                'title'         => 'CTO',
                'company'       => 'Nexus Technologies',
                'review'        => 'The cybersecurity audit they conducted was thorough and revelatory. Their team identified critical vulnerabilities and provided a clear, actionable remediation roadmap.',
                'rating'        => 5,
                'order'         => 4,
                'status'        => 'active',
            ],
            [
                'customer_name' => 'Priya Sharma',
                'title'         => 'Director of Operations',
                'company'       => 'Apex Retail Solutions',
                'review'        => 'Their consulting team helped us streamline operations and cut costs by 30% without compromising quality. A true strategic partner — highly recommended.',
                'rating'        => 5,
                'order'         => 5,
                'status'        => 'active',
            ],
            [
                'customer_name' => 'David Park',
                'title'         => 'VP of Marketing',
                'company'       => 'Horizon Financial',
                'review'        => 'DeraNexa\'s web development team built a platform that exceeded our expectations in every way. Performance, design, and security — all world-class.',
                'rating'        => 5,
                'order'         => 6,
                'status'        => 'active',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(
                ['customer_name' => $testimonial['customer_name'], 'company' => $testimonial['company']],
                $testimonial
            );
        }
    }
}
