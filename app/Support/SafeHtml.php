<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;

/**
 * Sanitizes rich text written by admins (CKEditor output) before it is rendered
 * on public pages, so stored content can never inject scripts or event handlers.
 */
class SafeHtml
{
    private static ?HTMLPurifier $purifier = null;

    /** Clean rich text: keep formatting, links, images, and tables; drop scripts, iframes, and inline handlers. */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        return self::purifier()->purify($html);
    }

    /**
     * Rebuild a Google Maps embed from whatever the admin pasted (an <iframe> snippet or a bare URL).
     * Only https://www.google.com/maps/embed URLs are accepted; anything else returns an empty string.
     */
    public static function mapsEmbed(?string $input): string
    {
        if ($input === null || trim($input) === '') {
            return '';
        }

        $src = trim($input);
        if (preg_match('/\ssrc\s*=\s*["\']([^"\']+)["\']/i', $input, $m)) {
            $src = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
        }

        $parts = parse_url($src);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        $allowedHost = in_array($host, ['www.google.com', 'google.com', 'maps.google.com'], true);
        if (($parts['scheme'] ?? '') !== 'https' || ! $allowedHost || ! str_starts_with($path, '/maps/embed')) {
            return '';
        }

        return sprintf(
            '<iframe src="%s" width="100%%" height="100%%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi"></iframe>',
            e($src)
        );
    }

    private static function purifier(): HTMLPurifier
    {
        if (self::$purifier !== null) {
            return self::$purifier;
        }

        $cacheDir = storage_path('framework/cache/htmlpurifier');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', is_writable($cacheDir) ? $cacheDir : null);
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');
        $config->set('HTML.Allowed', implode(',', [
            'p', 'br', 'span', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup',
            'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code', 'hr',
            'ul', 'ol', 'li',
            'a[href|title|target|rel]',
            'img[src|alt|title|width|height]',
            'figure', 'figcaption', 'oembed[url]',
            'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'th[colspan|rowspan]', 'td[colspan|rowspan]',
            '*[class|style]',
        ]));
        $config->set('CSS.AllowedProperties', ['text-align', 'width', 'height', 'float', 'margin-left', 'margin-right']);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('HTML.TargetNoopener', true);
        $config->set('HTML.TargetNoreferrer', true);
        $config->set('AutoFormat.RemoveEmpty', false);

        // CKEditor 5 emits HTML5 elements that HTML Purifier does not know by default.
        $config->set('HTML.DefinitionID', 'blumbang-ckeditor');
        $config->set('HTML.DefinitionRev', 1);
        if ($def = $config->maybeGetRawHTMLDefinition()) {
            $def->addElement('figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common');
            $def->addElement('figcaption', 'Inline', 'Flow', 'Common');
            $def->addElement('oembed', 'Block', 'Empty', 'Common', ['url' => 'URI']);
        }

        return self::$purifier = new HTMLPurifier($config);
    }
}
