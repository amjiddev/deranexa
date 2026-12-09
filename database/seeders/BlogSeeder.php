<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author   = User::where('email', 'admin@deranexa.com')->first();
        $categories = Category::where('type', 'blog')->get()->keyBy('name');

        $posts = [
            [
                'title'    => '10 IT Infrastructure Trends That Will Define 2025',
                'category' => 'Technology Insights',
                'tags'     => ['technology', 'infrastructure', 'trends', 'cloud'],
                'content'  => "The technology landscape continues to evolve at an unprecedented pace. Here are the ten infrastructure trends every enterprise leader must understand heading into 2025.\n\n## 1. AI-Native Infrastructure\n\nOrganisations are no longer retrofitting AI onto existing infrastructure. In 2025, AI-native architectures designed from the ground up for machine learning workloads will become the baseline for competitive enterprises.\n\n## 2. Edge Computing Proliferation\n\nWith data volumes growing exponentially, processing at the edge — closer to the source — reduces latency and bandwidth costs significantly. Expect edge deployments to triple in the next 18 months.\n\n## 3. Zero-Trust Security Models\n\nPerimeter-based security is obsolete. Zero-trust architectures — where every request is verified regardless of origin — are rapidly becoming the industry standard across all verticals.\n\n## 4. Sustainable Infrastructure\n\nCarbonefficiency is now a board-level concern. Green data centres, efficient workload scheduling, and renewable energy commitments are becoming key criteria in vendor selection.\n\n## 5. Multi-Cloud by Default\n\nVendor lock-in anxiety is driving enterprises toward multi-cloud strategies. Kubernetes and cloud-agnostic tooling are making this increasingly practical.",
            ],
            [
                'title'    => 'The ROI of Premium Brand Identity: Data from 50 Rebrands',
                'category' => 'Marketing Strategy',
                'tags'     => ['branding', 'marketing', 'roi', 'design'],
                'content'  => "Does investing in premium brand identity actually move the revenue needle? We analysed 50 rebrand projects to find out.\n\n## The Data\n\nAcross 50 rebrands conducted over the past three years, companies that invested in a comprehensive brand identity system saw:\n\n- Average 23% increase in brand awareness within 90 days\n- 34% improvement in qualified lead generation\n- 18% reduction in customer acquisition cost\n- 41% increase in premium pricing power\n\n## Why It Works\n\nBrand identity is not vanity — it is signal. In saturated markets, consistent, premium brand presentation communicates credibility, competence, and value before a single conversation takes place.\n\n## What 'Premium' Actually Means\n\nPremium brand identity is not about expensive logos. It is about systematising every visual and verbal touchpoint to communicate a coherent, compelling story to your specific audience.\n\n## The Compounding Effect\n\nThe most significant finding: brand investment compounds. Companies that maintained brand consistency over three years saw 2.3x the ROI of those that treated branding as a one-time exercise.",
            ],
            [
                'title'    => 'Digital Transformation in Manufacturing: Lessons from the Field',
                'category' => 'Business Consulting',
                'tags'     => ['digital-transformation', 'manufacturing', 'consulting', 'operations'],
                'content'  => "Manufacturing is undergoing its most significant transformation since the introduction of assembly lines. Here is what we have learned from working with 30+ manufacturers on their digital journeys.\n\n## The Resistance Is Real\n\nEvery transformation engagement begins with the same challenge: organisational resistance. The most successful transformations address the human dimension first — before touching a single system.\n\n## Start With the Data Layer\n\nManufacturers sitting on decades of production data have a gold mine. Before automating processes, organisations must invest in data infrastructure that makes that information accessible and actionable.\n\n## Quick Wins Build Momentum\n\nThe engagements that sustained momentum were those that delivered a measurable quick win within the first 90 days. This builds executive confidence and employee buy-in simultaneously.\n\n## Integration Is the Hard Part\n\nModernising individual systems is straightforward. Integrating legacy OT systems with new IT infrastructure — while maintaining production continuity — requires meticulous planning and experienced execution.",
            ],
        ];

        foreach ($posts as $post) {
            $category = $categories->get($post['category']);

            Blog::firstOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title'          => $post['title'],
                    'slug'           => Str::slug($post['title']),
                    'category_id'    => $category?->id,
                    'content'        => $post['content'],
                    'thumbnail'      => null,
                    'author_id'      => $author?->id,
                    'published_date' => now()->subDays(rand(10, 90)),
                    'meta_title'     => $post['title'] . ' | DeraNexa',
                    'meta_description' => Str::limit(strip_tags($post['content']), 155),
                    'tags'           => $post['tags'],
                    'status'         => 'published',
                ]
            );
        }
    }
}
