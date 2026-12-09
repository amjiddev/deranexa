<?php

namespace Database\Seeders;

use App\Models\AboutPageSettings;
use App\Models\ContactPageSettings;
use App\Models\Disclaimer;
use App\Models\GeneralSetting;
use App\Models\LandingPageSettings;
use App\Models\PortfolioPageSettings;
use App\Models\PrivacyPolicy;
use App\Models\ServicesPageSettings;
use App\Models\TermsAndConditions;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // General Settings
        if (GeneralSetting::count() === 0) {
            GeneralSetting::create([
                'site_name'        => 'DeraNexa',
                'site_email'       => 'hello@deranexa.com',
                'phone'            => '+1 (234) 567-890',
                'address'          => 'Premium Business District, Suite 100, New York, NY 10001',
                'social_links'     => [
                    'linkedin'  => 'https://linkedin.com/company/deranexa',
                    'twitter'   => 'https://twitter.com/deranexa',
                    'instagram' => 'https://instagram.com/deranexa',
                    'facebook'  => 'https://facebook.com/deranexa',
                ],
                'meta_keywords'    => 'IT solutions, digital marketing, business consulting, web development, cybersecurity, brand identity',
                'meta_description' => 'DeraNexa — A premium IT solutions, digital marketing, and business consulting platform delivering excellence for forward-thinking enterprises.',
            ]);
        }

        // Privacy Policy
        if (PrivacyPolicy::count() === 0) {
            PrivacyPolicy::create([
                'title'          => 'Privacy Policy',
                'content'        => '<h2>Introduction</h2>
<p>DeraNexa ("we," "us," "our," or "Company") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website and services.</p>

<h2>Information We Collect</h2>
<p>We may collect information about you in a variety of ways. The information we may collect on the Site includes:</p>
<ul>
<li><strong>Personal Data:</strong> Name, email address, phone number, company name, job title</li>
<li><strong>Device Data:</strong> Device type, browser, IP address, operating system</li>
<li><strong>Usage Data:</strong> Pages visited, time spent, links clicked, referral source</li>
</ul>

<h2>Use of Your Information</h2>
<p>Having accurate information about you permits us to provide you with a smooth, efficient, and customized experience. Specifically, we may use information collected about you via the Site to:</p>
<ul>
<li>Fulfill and manage purchases, orders, payments, and other transactions related to the Site</li>
<li>Email regarding an order or account</li>
<li>Generate a personal profile about you so that future visits to the Site will be personalized</li>
<li>Respond to your inquiries, questions, and other requests</li>
</ul>

<h2>Disclosure of Your Information</h2>
<p>We may share information we have collected about you in certain situations:</p>
<ul>
<li><strong>By Law or to Protect Rights:</strong> If we believe the release of information is necessary to comply with the law</li>
<li><strong>Business Transfers:</strong> If we are involved in a merger, acquisition, or sale of assets</li>
<li><strong>Third-Party Service Providers:</strong> We may share your information with third parties that perform services on our behalf</li>
</ul>

<h2>Contact Us</h2>
<p>If you have questions or comments about this Privacy Policy, please contact us at: hello@deranexa.com</p>',
                'version'        => '1.0',
                'published_date' => now(),
            ]);
        }

        // Terms and Conditions
        if (TermsAndConditions::count() === 0) {
            TermsAndConditions::create([
                'title'          => 'Terms and Conditions',
                'content'        => '<h2>Agreement to Terms</h2>
<p>These Terms and Conditions constitute a legally binding agreement made between you ("User" or "you") and DeraNexa ("Company," "we," or "us"), concerning your access to and use of the Website and all related applications, software, tools, and services provided by Company.</p>

<h2>Intellectual Property Rights</h2>
<p>Unless otherwise indicated, the Site is our proprietary property and all source code, databases, functionality, software, website designs, audio, video, text, photographs, and graphics on the Site (collectively, the "Content") and the trademarks, service marks, and logos contained therein (the "Marks") are owned or controlled by us or licensed to us.</p>

<h2>User Representations</h2>
<p>By using the Site, you represent and warrant that:</p>
<ul>
<li>All registration information you submit will be true, accurate, current, and complete</li>
<li>You will maintain the accuracy of such information and promptly update such registration information as necessary</li>
<li>You have the legal capacity and agree to comply with these Terms and Conditions</li>
</ul>

<h2>Limitation of Liability</h2>
<p>In no event shall the Company or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on the Company\'s website.</p>

<h2>Governing Law</h2>
<p>These Terms and Conditions and any separate agreements we provide will be governed by and construed in accordance with the laws of the jurisdiction in which the Company is located.</p>

<h2>Contact Information</h2>
<p>If you have any questions about these Terms and Conditions, please contact us at: hello@deranexa.com</p>',
                'version'        => '1.0',
                'published_date' => now(),
            ]);
        }

        // Disclaimer
        if (Disclaimer::count() === 0) {
            Disclaimer::create([
                'title'          => 'Disclaimer',
                'content'        => '<h2>No Professional Advice</h2>
<p>The information on this website is for general informational purposes only and should not be construed as professional advice. While we strive to provide accurate and up-to-date information, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability, or availability of the information.</p>

<h2>Limitation of Liability</h2>
<p>To the fullest extent permitted by law, DeraNexa shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including lost profits, data loss, or business interruption, arising from your use of or inability to use the website or its contents.</p>

<h2>External Links</h2>
<p>This website may contain links to external websites. We are not responsible for the content, accuracy, or practices of external sites. Your use of external websites is at your own risk and subject to their terms and conditions.</p>

<h2>Changes to Disclaimer</h2>
<p>We reserve the right to modify this disclaimer at any time. Changes will be effective immediately upon posting to the website. Your continued use of the website constitutes your acceptance of any modifications.</p>

<h2>Contact Us</h2>
<p>If you have questions about this disclaimer, please contact us at: hello@deranexa.com</p>',
                'version'        => '1.0',
                'published_date' => now(),
            ]);
        }

        // Landing Page Settings
        if (LandingPageSettings::count() === 0) {
            LandingPageSettings::create([
                'hero_title'                  => 'Elevate Your Business with DeraNexa',
                'hero_description'            => 'We craft cutting-edge IT solutions, results-driven digital marketing campaigns, and strategic consulting services that transform ambitious businesses into industry leaders.',
                'hero_primary_cta_text'       => 'Explore Services',
                'hero_primary_cta_link'       => '/services',
                'hero_secondary_cta_text'     => 'Book Consultation',
                'hero_secondary_cta_link'     => '/contact',
                'show_hero'                   => true,
                'show_kpi'                    => true,
                'show_services'               => true,
                'show_portfolio'              => true,
                'show_testimonials'           => true,
                'show_brands'                 => true,
                'show_faq'                    => true,
                'sections_config'             => [
                    'hero'         => ['enabled' => true, 'order' => 1],
                    'kpi'          => ['enabled' => true, 'order' => 2],
                    'services'     => ['enabled' => true, 'order' => 3],
                    'portfolio'    => ['enabled' => true, 'order' => 4],
                    'testimonials' => ['enabled' => true, 'order' => 5],
                    'brands'       => ['enabled' => true, 'order' => 6],
                    'cta'          => ['enabled' => true, 'order' => 7],
                ],
            ]);
        }

        // About Page Settings
        if (AboutPageSettings::count() === 0) {
            AboutPageSettings::create([
                'hero_title'          => 'About DeraNexa',
                'hero_description'    => 'We are a premium IT and business consulting firm dedicated to elevating organisations through technology, strategy, and creative excellence.',
                'welcome_title'       => 'Who We Are',
                'welcome_description' => 'Founded over a decade ago, DeraNexa has grown from a boutique technology consultancy into a full-service digital transformation partner trusted by hundreds of businesses globally.',
                'engagement_content'  => "At DeraNexa, we believe the most valuable thing we can offer a client is not a deliverable — it is a transformation. Every engagement begins with deep discovery, moves through rigorous strategy, and culminates in measurable, sustained results.\n\nOur multidisciplinary team of engineers, strategists, designers, and consultants works as one cohesive unit, bringing diverse expertise to every challenge. This integrated approach consistently delivers outcomes that siloed agencies simply cannot match.",
                'values_content'      => [
                    ['title' => 'Excellence',    'description' => 'We hold ourselves to the highest standards in everything we do — from code quality to client communication.'],
                    ['title' => 'Integrity',     'description' => 'Transparency and honesty are non-negotiable. We tell clients what they need to hear, not just what they want to hear.'],
                    ['title' => 'Innovation',    'description' => 'We embrace emerging technologies and methodologies to keep our clients ahead of the curve.'],
                    ['title' => 'Partnership',   'description' => 'We measure our success by our clients\' success. Long-term relationships drive everything we do.'],
                ],
                'values_description'  => 'DeraNexa\'s team is united by the ambition towards corporate success through innovation, integrity, excellence, and partnership.',
                'show_team'  => true,
                'team_title' => 'The Minds Behind DeraNexa',
            ]);
        }

        // Contact Page Settings
        if (ContactPageSettings::count() === 0) {
            ContactPageSettings::create([
                'hero_title'       => 'Get In Touch',
                'hero_description' => 'Have a project in mind? Ready to elevate your business? We would love to hear from you.',
                'form_title'       => 'Send Us a Message',
                'form_description' => 'Fill in the form and a member of our team will be in touch within one business day.',
                'working_hours'    => "Monday – Friday: 9:00 AM – 6:00 PM EST\nSaturday: 10:00 AM – 2:00 PM EST\nSunday: Closed",
            ]);
        }

        // Services Page Settings
        if (ServicesPageSettings::count() === 0) {
            ServicesPageSettings::create([
                'page_title'        => 'Our Services',
                'page_description'  => 'End-to-end solutions tailored to accelerate your growth, modernise operations, and position your brand at the forefront of your industry.',
                'layout_type'       => 'grid',
                'services_per_page' => 9,
            ]);
        }

        // Portfolio Page Settings
        if (PortfolioPageSettings::count() === 0) {
            PortfolioPageSettings::create([
                'page_title'       => 'Our Portfolio',
                'page_description' => 'A curated selection of our most impactful projects across industries and disciplines.',
                'layout_type'      => 'grid',
                'items_per_page'   => 12,
            ]);
        }
    }
}
