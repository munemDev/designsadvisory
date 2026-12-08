<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\PortfolioCategory;
use Illuminate\Database\Seeder;

/** Original site content. No copy, reviews, statistics or legal text from the reference site is reused. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['logo-design', 'Logo Design', 'Marks, wordmarks and monograms'],
            ['branding', 'Branding', 'Stationery and brand systems'],
            ['website-design', 'Website Design', 'Marketing sites and online stores'],
            ['animated-logos', 'Animated Logos', 'Logo reveals and intros'],
            ['social-media', 'Social Media', 'Covers, avatars and post templates'],
            ['stationery', 'Stationery', 'Cards, letterheads and envelopes'],
        ] as $i => [$slug, $name, $desc]) {
            PortfolioCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $desc, 'sort_order' => $i, 'is_active' => true]);
        }

        $faqs = [
            ['general', 'How does the online logo maker work?', 'Enter your business name, choose an industry and a few style preferences, and the maker combines our own library of symbols, fonts, colour palettes and layouts into editable concepts that use your actual name. Pick one, fine-tune it in the editor and preview it on mockups before choosing a package.'],
            ['general', 'What is the difference between the logo maker and custom design?', 'The logo maker is self-service and template-based: you create and edit the design yourself in minutes. Custom design starts with a creative brief and a professional designer creates original concepts for you, with revisions included in your package.'],
            ['general', 'Can I skip the creative brief?', 'Yes. Use "Skip brief" on any step. We keep everything you have already answered, ask only for your contact details and package, and a designer will follow up for anything else they need.'],
            ['logo-maker', 'Do I need an account to use the logo maker?', 'No. You can generate, edit and preview logos as a guest. Your designs are saved to this browser; create an account to keep them permanently and access them from any device.'],
            ['logo-maker', 'Which file formats will I receive?', 'Logo-maker downloads are provided as SVG (scalable vector) and high-resolution transparent PNG. Which formats you can download depends on the package you choose — each package lists its formats on the pricing page.'],
            ['logo-maker', 'Is my logo-maker design unique?', 'Designs are assembled from a shared library of symbols and fonts, so similar elements can appear in other people\'s logos. If you need a fully original mark, choose a custom design package and a designer will create one from scratch.'],
            ['logo-maker', 'Can a designer refine my logo-maker design?', 'Yes. Save your design and choose a custom logo package — the saved design is attached to your order so the designer can start from it.'],
            ['ordering', 'How do I place an order?', 'Choose a package on the pricing page or at the end of the logo maker or brief, review your order summary, add any extras and submit. You will receive an order reference by email straight away.'],
            ['ordering', 'When do I pay?', 'Your order is created with a "pending payment" status. Our team confirms the scope and sends a secure payment link. Work starts as soon as payment is confirmed.'],
            ['ordering', 'How long does delivery take?', 'Each package shows its typical delivery time. The clock starts once your brief is complete and payment is confirmed.'],
            ['ordering', 'How many revisions do I get?', 'Revisions are listed on every package. Packages marked "unlimited revisions" include revisions until you are happy with the chosen concept, within the original scope.'],
            ['ordering', 'Who owns the final logo?', 'Once your order is paid in full, ownership of the final delivered artwork transfers to you as described in our terms and conditions. Logo-maker designs built from shared library elements are licensed for your exclusive brand use but the underlying library elements are not exclusive.'],
            ['ordering', 'Can I get a refund?', 'Please read our refund and cancellation policies, which explain when refunds are available and how to request one.'],
            ['website', 'What is included in a website package?', 'Every website package lists its pages, features and design assets. We confirm content, hosting and launch details with you before development starts.'],
            ['website', 'Do you provide hosting and domains?', 'We can launch on hosting you already own or recommend a provider. Domain and hosting fees are separate from design and development packages.'],
            ['designers', 'How do I join the design team?', 'Apply through the designer page with your details, specialties and portfolio. Our team reviews every application and replies by email.'],
            ['designers', 'What do you look for in a designer application?', 'A portfolio that shows original work, strong typography and the ability to follow a brief. Please only submit work you created and have the right to share.'],
            ['designers', 'How long does the review take?', 'We aim to review applications within a few working days. We may contact you to ask for more information or additional samples.'],
        ];
        foreach ($faqs as $i => [$group, $q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['group' => $group, 'answer' => $a, 'sort_order' => $i, 'is_published' => true]);
        }

        foreach ($this->legalPages() as $slug => [$title, $body]) {
            Page::updateOrCreate(['slug' => $slug], ['title' => $title, 'template' => 'legal', 'body' => $body, 'needs_legal_review' => true, 'is_published' => true]);
        }
    }

    /** Neutral templates. Tokens {{brand}}, {{email}}, {{address}} are replaced at render time. Must be reviewed by counsel before launch. */
    private function legalPages(): array
    {
        return [
            'privacy-policy' => ['Privacy Policy', <<<'HTML'
<p>This policy explains how {{brand}} ("we", "us") collects and uses personal information when you use this website, our online logo maker and our design services.</p>
<h2>Information we collect</h2>
<ul><li><strong>Information you give us</strong> — your name, email address, phone number, country, business details, design briefs, uploaded reference files and order details.</li>
<li><strong>Designs you create</strong> — the configuration and preview images of logos you make in the logo maker.</li>
<li><strong>Technical information</strong> — IP address, browser type, pages visited and, where present in the link you followed, campaign parameters (for example utm_source).</li></ul>
<h2>How we use it</h2>
<ul><li>To provide the logo maker, prepare quotes, deliver orders and respond to enquiries.</li>
<li>To send service messages about your order or account.</li>
<li>To send marketing emails or SMS <strong>only if you opted in</strong> separately for each channel. You can withdraw consent at any time.</li>
<li>To keep the website secure and prevent abuse.</li></ul>
<h2>Sharing</h2>
<p>We share information only with service providers who help us operate (for example hosting, email delivery and payment processing) under appropriate agreements, or where required by law. We do not sell personal information.</p>
<h2>Retention</h2>
<p>We keep order records for as long as required for accounting and legal purposes, and other data only as long as needed for the purposes above.</p>
<h2>Your rights</h2>
<p>Depending on where you live, you may have the right to access, correct, delete or export your data and to object to certain processing. Contact us at {{email}}.</p>
<h2>Contact</h2>
<p>{{brand}} · {{email}} · {{address}}</p>
HTML],
            'terms-and-conditions' => ['Terms and Conditions', <<<'HTML'
<p>These terms govern your use of the {{brand}} website, online logo maker and design services. By placing an order or creating an account you agree to them.</p>
<h2>1. Services</h2>
<p>We provide a self-service template-based logo maker and professional design services (logo, branding, website, animation and related services) as described in each package.</p>
<h2>2. Orders and payment</h2>
<p>An order is accepted when we confirm it by email. Prices are shown in the currency displayed at checkout and are calculated by our system at the time of ordering. Work begins after payment is confirmed.</p>
<h2>3. Revisions and delivery</h2>
<p>Revision counts and delivery times are those listed in the package you purchased. Delivery times start when your brief is complete and payment is confirmed.</p>
<h2>4. Your content</h2>
<p>You confirm that you have the right to use any names, text, images and references you provide, and that they do not infringe anyone else's rights.</p>
<h2>5. Ownership and licence</h2>
<p>On full payment, ownership of final custom artwork created specifically for you transfers to you. Logo-maker designs are assembled from shared library elements (symbols and open-licence fonts); you receive a licence to use the resulting logo for your brand, but the individual library elements are not exclusive to you.</p>
<h2>6. Trademarks</h2>
<p>We do not guarantee that a design can be registered as a trademark. We recommend a trademark search before use.</p>
<h2>7. Liability</h2>
<p>To the extent permitted by law, our liability is limited to the amount you paid for the relevant order.</p>
<h2>8. Changes</h2>
<p>We may update these terms. The version in force when you place an order applies to that order.</p>
<h2>Contact</h2>
<p>{{brand}} · {{email}}</p>
HTML],
            'cancellation-policy' => ['Cancellation Policy', <<<'HTML'
<p>You can cancel an order by contacting {{email}} with your order reference.</p>
<h2>Before work starts</h2>
<p>If you cancel before a designer has started work, the order is cancelled and any payment is returned in full.</p>
<h2>After work starts</h2>
<p>If concepts have already been delivered, cancellation is handled under the refund policy.</p>
<h2>Orders we cancel</h2>
<p>We may cancel an order if the brief requests content that is unlawful or infringes third-party rights, or if payment is not completed. Any payment received for such an order is returned.</p>
HTML],
            'refund-policy' => ['Refund Policy', <<<'HTML'
<p>We want you to be happy with your design. This policy explains when refunds are available.</p>
<h2>Eligible requests</h2>
<ul><li>Payment received but work not yet started — full refund.</li>
<li>We fail to deliver initial concepts within the stated delivery time — contact us to discuss a refund.</li></ul>
<h2>Not eligible</h2>
<ul><li>Logo-maker designs that have already been downloaded.</li>
<li>Orders where final files have been approved and delivered.</li>
<li>Change of mind after revisions have been requested on a concept.</li></ul>
<h2>How to request</h2>
<p>Email {{email}} with your order reference and the reason for your request. We respond within a few working days. Approved refunds are returned to the original payment method.</p>
HTML],
        ];
    }
}
