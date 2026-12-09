<?php

namespace Database\Seeders;

use App\Models\Disclaimer;
use App\Models\PrivacyPolicy;
use App\Models\TermsAndConditions;
use Illuminate\Database\Seeder;

class LegalSeeder extends Seeder
{
    public function run(): void
    {
        // Privacy Policy
        if (PrivacyPolicy::count() === 0) {
            PrivacyPolicy::create([
                'title'          => 'Privacy Policy',
                'version'        => '1.0',
                'published_date' => now()->toDateString(),
                'content'        => "## 1. Introduction\n\nDeraNexa (\"we\", \"our\", or \"us\") is committed to protecting your personal information and your right to privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our services.\n\n## 2. Information We Collect\n\nWe may collect information that you provide directly to us, including:\n\n- **Contact Information:** Name, email address, phone number, and company name when you submit forms.\n- **Account Information:** Username, password, and profile details when you create an account.\n- **Project Information:** Details about your project requirements, budget, and timeline.\n- **Communications:** Messages and correspondence you send to us.\n\n## 3. How We Use Your Information\n\nWe use the information we collect to:\n\n- Provide, maintain, and improve our services\n- Respond to your inquiries and fulfil service requests\n- Send administrative communications and updates\n- Send marketing communications (with your consent)\n- Analyse usage patterns to improve our platform\n- Comply with legal obligations\n\n## 4. Information Sharing\n\nWe do not sell, trade, or rent your personal information to third parties. We may share information with trusted service providers who assist in operating our platform, provided they agree to keep this information confidential.\n\n## 5. Data Security\n\nWe implement appropriate technical and organisational security measures to protect your personal information against unauthorised access, alteration, disclosure, or destruction.\n\n## 6. Your Rights\n\nDepending on your location, you may have the right to access, correct, delete, or restrict the processing of your personal data. To exercise these rights, contact us at privacy@deranexa.com.\n\n## 7. Contact Us\n\nFor questions about this Privacy Policy, please contact us at privacy@deranexa.com.",
            ]);
        }

        // Terms and Conditions
        if (TermsAndConditions::count() === 0) {
            TermsAndConditions::create([
                'title'          => 'Terms and Conditions',
                'version'        => '1.0',
                'published_date' => now()->toDateString(),
                'content'        => "## 1. Agreement to Terms\n\nBy accessing and using the DeraNexa platform and services, you agree to be bound by these Terms and Conditions. If you do not agree to all terms, please discontinue use immediately.\n\n## 2. Services\n\nDeraNexa provides IT solutions, digital marketing, business consulting, web development, brand identity, and cybersecurity services. The scope, timeline, and deliverables of each engagement are defined in separate service agreements.\n\n## 3. Intellectual Property\n\nAll content, features, and functionality of our platform — including but not limited to text, graphics, logos, and software — are owned by DeraNexa and protected by applicable intellectual property laws.\n\nUpon full payment, client-specific deliverables created exclusively for a client project are assigned to that client, unless otherwise stipulated in the project agreement.\n\n## 4. Payment Terms\n\nPayment terms are specified in individual project agreements. DeraNexa reserves the right to suspend services for overdue accounts. All fees are non-refundable unless expressly stated otherwise.\n\n## 5. Limitation of Liability\n\nDeraNexa shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of our services. Our total liability shall not exceed the fees paid for the specific service giving rise to the claim.\n\n## 6. Confidentiality\n\nBoth parties agree to maintain the confidentiality of proprietary information exchanged during the course of an engagement. This obligation survives the termination of any service agreement.\n\n## 7. Termination\n\nEither party may terminate a service agreement with written notice as specified in the project agreement. Obligations accrued prior to termination remain in effect.\n\n## 8. Governing Law\n\nThese Terms are governed by the laws of the State of New York, without regard to its conflict of law provisions.\n\n## 9. Contact\n\nFor questions regarding these Terms, contact legal@deranexa.com.",
            ]);
        }

        // Disclaimer
        if (Disclaimer::count() === 0) {
            Disclaimer::create([
                'title'          => 'Disclaimer',
                'version'        => '1.0',
                'published_date' => now()->toDateString(),
                'content'        => "## General Disclaimer\n\nThe information provided on the DeraNexa website is for general informational purposes only. While we endeavour to keep information accurate and current, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, or suitability of the information.\n\n## Professional Advice\n\nContent on this website does not constitute professional legal, financial, or technical advice. For specific professional advice tailored to your situation, please consult with a qualified professional or contact our team directly.\n\n## Results Disclaimer\n\nCase studies, testimonials, and performance metrics presented on this website reflect actual client results but are not guarantees of future performance. Results vary based on individual circumstances, market conditions, and numerous other factors.\n\n## External Links\n\nOur website may contain links to external websites. DeraNexa is not responsible for the content, privacy practices, or accuracy of information on third-party sites.\n\n## Limitation of Liability\n\nIn no event shall DeraNexa be liable for any loss or damage arising from your use of or reliance on information published on this website.\n\n## Updates\n\nThis disclaimer is subject to change without notice. Continued use of our website constitutes acceptance of the current disclaimer.\n\n## Contact\n\nFor questions, contact us at hello@deranexa.com.",
            ]);
        }
    }
}
