<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'a', 'blockquote', 'br', 'code', 'em', 'i', 'li', 'ol', 'p', 'strong', 'u', 'ul',
    ];

    public static function sanitize(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="faq-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        $root = $document->getElementsByTagName('div')->item(0);
        if (!$root) {
            return '';
        }

        return self::sanitizeChildren($root);
    }

    private static function sanitizeChildren(DOMNode $parent): string
    {
        $content = '';

        foreach ($parent->childNodes as $node) {
            $content .= self::sanitizeNode($node);
        }

        return $content;
    }

    private static function sanitizeNode(DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue ?? '', ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        if (!$node instanceof DOMElement) {
            return '';
        }

        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math'], true)) {
            return '';
        }

        $content = self::sanitizeChildren($node);
        if (!in_array($tag, self::ALLOWED_TAGS, true)) {
            return $content;
        }

        $attributes = '';
        if ($tag === 'a') {
            $href = $node->getAttribute('href');
            if (self::isSafeLink($href)) {
                $attributes .= ' href="' . htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
            }

            $title = $node->getAttribute('title');
            if ($title !== '') {
                $attributes .= ' title="' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
            }
        }

        if ($tag === 'br') {
            return '<br>';
        }

        return '<' . $tag . $attributes . '>' . $content . '</' . $tag . '>';
    }

    private static function isSafeLink(string $href): bool
    {
        if (str_starts_with($href, '//')) {
            return false;
        }

        $scheme = parse_url($href, PHP_URL_SCHEME);

        return $scheme === null
            ? !str_contains($href, ':')
            : ($scheme !== false && in_array(strtolower($scheme), ['http', 'https', 'mailto'], true));
    }
}
