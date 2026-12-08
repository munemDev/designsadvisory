<?php

namespace App\Support;

/** Option lists for the logo-maker preferences stage (values map onto engine tags/personalities/families). */
final class MakerOptions
{
    /** icon theme => [label, engine tags] */
    public const ICONS = [
        'nature' => 'Nature & growth', 'tech' => 'Technology', 'community' => 'People & community', 'travel' => 'Travel & outdoors',
        'health' => 'Health & care', 'food' => 'Food & drink', 'property' => 'Home & property', 'creative' => 'Creative & design',
        'energy' => 'Energy & motion', 'security' => 'Security & trust', 'luxury' => 'Luxury & premium', 'education' => 'Education',
    ];

    public const PERSONALITY = [
        'modern' => 'Modern', 'classic' => 'Classic', 'friendly' => 'Friendly', 'playful' => 'Playful', 'bold' => 'Bold',
        'elegant' => 'Elegant', 'luxury' => 'Luxurious', 'minimal' => 'Minimal', 'corporate' => 'Professional', 'vintage' => 'Vintage',
    ];

    /** palette family => swatch */
    public const COLORS = [
        'blue' => '#1F4FFF', 'green' => '#2BA84A', 'teal' => '#0F9D9A', 'red' => '#E63946', 'orange' => '#FF6B35',
        'yellow' => '#F4B400', 'purple' => '#6C2BD9', 'pink' => '#E75480', 'neutral' => '#111111',
    ];

    public const FONTS = [
        'sans' => ['Sans-serif', 'Clean and contemporary'], 'serif' => ['Serif', 'Established and refined'],
        'display' => ['Display', 'Loud and condensed'], 'modern' => ['Geometric', 'Rounded and modern'], 'script' => ['Script', 'Handwritten flair'],
    ];

    public const LAYOUTS = ['stacked' => 'Icon above', 'inline' => 'Icon beside', 'badge' => 'Badge', 'wordmark' => 'Text only'];
}
