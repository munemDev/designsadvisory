<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

/**
 * Allow-list SVG sanitizer for admin-uploaded logo symbols.
 * Keeps only drawing elements/attributes; strips scripts, event handlers, external references and foreignObject.
 */
final class SvgSanitizer
{
    private const ELEMENTS = ['svg', 'g', 'path', 'circle', 'ellipse', 'rect', 'line', 'polyline', 'polygon', 'defs', 'lineargradient', 'radialgradient', 'stop', 'clippath', 'title'];

    private const ATTRIBUTES = [
        'd', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'width', 'height', 'points', 'transform',
        'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'fill-rule', 'clip-rule',
        'opacity', 'fill-opacity', 'stroke-opacity', 'id', 'class', 'viewbox', 'offset', 'stop-color', 'stop-opacity',
        'gradientunits', 'gradienttransform', 'clip-path', 'data-role', 'xmlns',
    ];

    /** Returns sanitized *inner* markup (children of root <svg>), or null if invalid. */
    public static function sanitizeInner(string $svg): ?string
    {
        $svg = trim($svg);
        if (! str_starts_with($svg, '<svg')) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'.$svg.'</svg>';
        }
        if (preg_match('/<!DOCTYPE|<!ENTITY/i', $svg)) {
            return null;
        }
        $doc = new DOMDocument;
        $prev = libxml_use_internal_errors(true);
        $ok = $doc->loadXML($svg, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (! $ok || ! $doc->documentElement || strtolower($doc->documentElement->localName) !== 'svg') {
            return null;
        }
        self::clean($doc->documentElement);
        $out = '';
        foreach ($doc->documentElement->childNodes as $child) {
            $out .= $doc->saveXML($child);
        }

        return trim($out);
    }

    private static function clean(DOMElement $el): void
    {
        foreach (iterator_to_array($el->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                if (! in_array(strtolower($child->localName), self::ELEMENTS, true)) {
                    $el->removeChild($child);

                    continue;
                }
                self::clean($child);
            } elseif ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $el->removeChild($child);
            }
        }
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            $value = $attr->nodeValue ?? '';
            $bad = ! in_array($name, self::ATTRIBUTES, true)
                || str_starts_with($name, 'on')
                || preg_match('/(javascript:|data:|url\s*\(\s*["\']?\s*(?!#))/i', $value);
            if ($bad) {
                $el->removeAttribute($attr->nodeName);
            }
        }
    }
}
