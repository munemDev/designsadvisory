<?php

namespace Database\Seeders;

use App\Models\BriefStep;
use Illuminate\Database\Seeder;

/**
 * Custom design brief — configurable steps (editable in Admin → Brief questions).
 * Field types: text, textarea, url, email, tel, select, cards (single), cards-multi, chips, palettes, colors, checkbox,
 * radio, country, files, portfolio. Conditional display: show_if {field: value|[values]}.
 * The reference brief was not publicly accessible, so this is the spec's configurable fallback (docs/REFERENCE-AUDIT.md §4).
 */
class BriefStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            [1, 'business', 'Tell us about your business', 'The basics your designer needs before sketching.', false, [
                ['name' => 'business_name', 'type' => 'text', 'label' => 'Business name', 'required' => true, 'max' => 60],
                ['name' => 'tagline', 'type' => 'text', 'label' => 'Tagline or slogan', 'help' => 'Optional — leave blank if you do not have one yet.', 'max' => 80],
                ['name' => 'industry', 'type' => 'select', 'label' => 'Industry', 'required' => true, 'options' => 'industries'],
                ['name' => 'description', 'type' => 'textarea', 'label' => 'What does your business do?', 'required' => true, 'max' => 1500, 'help' => 'Who you serve, what you sell and what makes you different.'],
                ['name' => 'website', 'type' => 'url', 'label' => 'Current website', 'max' => 255],
            ]],
            [2, 'logo_type', 'Which type of logo do you want?', 'Not sure? Choose "Combination" — it is the most flexible.', true, [
                ['name' => 'logo_type', 'type' => 'cards', 'label' => 'Logo type', 'required' => true, 'options' => [
                    'wordmark' => 'Wordmark', 'lettermark' => 'Lettermark', 'icon' => 'Icon-based', 'combination' => 'Combination', 'emblem' => 'Emblem', 'mascot' => 'Mascot',
                ]],
                ['name' => 'letters', 'type' => 'text', 'label' => 'Which letters should the monogram use?', 'max' => 6, 'show_if' => ['logo_type' => 'lettermark'], 'required' => true],
                ['name' => 'mascot_description', 'type' => 'textarea', 'label' => 'Describe your mascot', 'help' => 'Animal, person or object? Personality? Pose?', 'max' => 800, 'show_if' => ['logo_type' => 'mascot'], 'required' => true],
            ]],
            [3, 'style', 'Pick the styles that fit', 'Choose up to three.', true, [
                ['name' => 'styles', 'type' => 'cards-multi', 'label' => 'Design style', 'required' => true, 'max_items' => 3, 'options' => [
                    'minimal' => 'Minimal', 'modern' => 'Modern', 'classic' => 'Classic', 'luxury' => 'Luxury', 'corporate' => 'Corporate', 'bold' => 'Bold', 'playful' => 'Playful', 'vintage' => 'Vintage',
                ]],
            ]],
            [4, 'colors', 'Colour direction', 'Pick palettes you like, add specific colours, or let the designer decide.', true, [
                ['name' => 'designer_decides', 'type' => 'checkbox', 'label' => 'Let the designer decide'],
                ['name' => 'palettes', 'type' => 'palettes', 'label' => 'Palettes you like', 'show_if' => ['designer_decides' => [null, false, '0', '']], 'max_items' => 4],
                ['name' => 'custom_colors', 'type' => 'colors', 'label' => 'Specific colours', 'show_if' => ['designer_decides' => [null, false, '0', '']], 'max_items' => 5],
                ['name' => 'avoid_colors', 'type' => 'text', 'label' => 'Colours to avoid', 'max' => 200],
            ]],
            [5, 'typography', 'Typography', 'How should your name be lettered?', true, [
                ['name' => 'font_style', 'type' => 'cards', 'label' => 'Type style', 'required' => true, 'options' => [
                    'serif' => 'Serif', 'sans-serif' => 'Sans-serif', 'script' => 'Script', 'display' => 'Display', 'modern' => 'Modern geometric', 'custom' => 'Custom lettering', 'no-preference' => 'No preference',
                ]],
                ['name' => 'custom_font', 'type' => 'text', 'label' => 'Describe the lettering you have in mind', 'max' => 300, 'show_if' => ['font_style' => 'custom'], 'required' => true],
            ]],
            [6, 'audience', 'Personality & audience', 'Help the designer understand who the logo needs to speak to.', true, [
                ['name' => 'target_audience', 'type' => 'textarea', 'label' => 'Who are your customers?', 'required' => true, 'max' => 800],
                ['name' => 'personality', 'type' => 'chips', 'label' => 'Brand personality', 'max_items' => 5, 'options' => [
                    'trustworthy' => 'Trustworthy', 'friendly' => 'Friendly', 'premium' => 'Premium', 'innovative' => 'Innovative', 'energetic' => 'Energetic', 'calm' => 'Calm', 'expert' => 'Expert', 'fun' => 'Fun', 'eco' => 'Eco-conscious', 'bold' => 'Bold',
                ]],
                ['name' => 'brand_values', 'type' => 'text', 'label' => 'Brand values', 'help' => 'Three or four words, separated by commas.', 'max' => 200],
                ['name' => 'competitors', 'type' => 'textarea', 'label' => 'Competitors', 'help' => 'Names or websites. We will make sure you look different.', 'max' => 800],
                ['name' => 'perception', 'type' => 'textarea', 'label' => 'How should people feel when they see your logo?', 'max' => 800],
            ]],
            [7, 'inspiration', 'Inspiration', 'Show us what you like — and what you do not.', true, [
                ['name' => 'portfolio_refs', 'type' => 'portfolio', 'label' => 'Work from our portfolio you like', 'max_items' => 6],
                ['name' => 'reference_urls', 'type' => 'textarea', 'label' => 'Links to logos you like', 'help' => 'One link per line.', 'max' => 1500],
                ['name' => 'uploads', 'type' => 'files', 'label' => 'Upload references', 'help' => 'JPG, PNG, PDF or SVG · up to 5 files · 8 MB each.', 'max_items' => 5],
                ['name' => 'instructions', 'type' => 'textarea', 'label' => 'Anything else?', 'max' => 2000],
            ]],
            [8, 'contact', 'Where should we send your concepts?', 'We only use these details for this project unless you opt in below.', false, [
                ['name' => 'full_name', 'type' => 'text', 'label' => 'Full name', 'required' => true, 'max' => 120],
                ['name' => 'email', 'type' => 'email', 'label' => 'Email', 'required' => true, 'max' => 190],
                ['name' => 'country', 'type' => 'country', 'label' => 'Country', 'required' => true],
                ['name' => 'preferred_channel', 'type' => 'radio', 'label' => 'Preferred way to reach you', 'required' => true, 'options' => ['email' => 'Email', 'phone' => 'Phone call', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp']],
                ['name' => 'phone', 'type' => 'tel', 'label' => 'Phone', 'required_if' => ['preferred_channel' => ['phone', 'sms', 'whatsapp']]],
            ]],
        ];

        foreach ($steps as [$n, $key, $title, $intro, $skippable, $fields]) {
            BriefStep::updateOrCreate(['number' => $n], ['key' => $key, 'title' => $title, 'intro' => $intro, 'fields' => $fields, 'is_skippable' => $skippable, 'is_active' => true]);
        }
    }
}
