<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CaseStudySeeder extends Seeder
{
    public function run(): void
    {
        $studies = [
            [
                'title'       => 'How DeraNexa Grew Apex Retail\'s Revenue by 140%',
                'industry'    => 'Retail',
                'description' => 'A deep dive into how a 6-month digital transformation programme — combining SEO, paid media, and a platform rebuild — delivered 140% revenue growth for a mid-market retailer.',
                'content'     => "## The Challenge\n\nApex Retail faced declining foot traffic and a fragmented online presence. Their legacy e-commerce platform was slow, mobile-unfriendly, and invisible to search engines.\n\n## Our Approach\n\nWe began with a comprehensive audit of their digital ecosystem, identifying critical gaps in SEO, site performance, and conversion optimisation. A phased transformation programme was proposed and approved within two weeks.\n\n## The Solution\n\n**Phase 1 – Platform Rebuild:** We rebuilt the e-commerce platform on a headless architecture, achieving a PageSpeed score of 97 and sub-2-second load times globally.\n\n**Phase 2 – SEO & Content:** A technical SEO overhaul combined with a targeted content strategy grew organic traffic by 320% within six months.\n\n**Phase 3 – Paid Media:** Precision-targeted Google and Meta campaigns delivered a 4.8x ROAS from the first month.\n\n## The Results\n\n- 140% increase in total revenue\n- 320% growth in organic traffic\n- 4.8x return on ad spend\n- 65% improvement in conversion rate",
                'download_count' => 127,
            ],
            [
                'title'       => 'Enterprise Cloud Migration: Horizon Manufacturing',
                'industry'    => 'Manufacturing',
                'description' => 'How we migrated a 20-year-old on-premise infrastructure to a fully managed cloud environment, cutting operational costs by 45% and achieving 99.98% uptime.',
                'content'     => "## Background\n\nHorizon Manufacturing operated on legacy servers that were expensive to maintain, prone to downtime, and unable to scale with growing production demands.\n\n## Discovery & Planning\n\nOur infrastructure team conducted a 3-week discovery sprint, mapping every system, dependency, and data flow. The migration was planned in 5 phases with zero-downtime commitments at each stage.\n\n## Migration Execution\n\nUsing AWS as the primary cloud provider, we migrated workloads using a lift-and-shift approach for time-sensitive systems, followed by re-architecture for core operational platforms.\n\n## Outcomes\n\n- 45% reduction in infrastructure costs\n- 99.98% uptime achieved (up from 94.2%)\n- Disaster recovery time reduced from 72 hours to 4 hours\n- Full ISO 27001 compliance maintained throughout",
                'download_count' => 89,
            ],
            [
                'title'       => 'Rebuilding Trust: Nexus Capital\'s Brand Transformation',
                'industry'    => 'Finance',
                'description' => 'A brand transformation case study — how a complete identity overhaul repositioned Nexus Capital as a premium investment firm and contributed to a 60% increase in qualified leads.',
                'content'     => "## The Brief\n\nNexus Capital had grown through acquisitions but its brand had become fragmented and inconsistent. Prospective clients perceived a disconnect between the firm's premium positioning and its visual identity.\n\n## Strategy\n\nOur brand team ran stakeholder workshops, competitor analysis, and audience research to define a clear brand architecture and positioning statement.\n\n## Design & Execution\n\nA comprehensive identity system was developed: new wordmark, typographic system, colour palette, photography guidelines, and a 60-page brand standards document.\n\n## Impact\n\n- 60% increase in qualified inbound leads within 90 days\n- Brand recognition scores up 44% in client surveys\n- Full rollout across all touchpoints in 8 weeks",
                'download_count' => 64,
            ],
        ];

        foreach ($studies as $study) {
            CaseStudy::firstOrCreate(
                ['slug' => Str::slug($study['title'])],
                array_merge($study, [
                    'slug'             => Str::slug($study['title']),
                    'thumbnail'        => null,
                    'meta_title'       => $study['title'] . ' | DeraNexa',
                    'meta_description' => substr($study['description'], 0, 160),
                    'file_download'    => null,
                    'status'           => 'active',
                ])
            );
        }
    }
}
