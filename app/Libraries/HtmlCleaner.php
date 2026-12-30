<?php

namespace App\Libraries;

use DOMDocument;
use DOMElement;
use DOMNode;

/** Allow-list cleaner for text typed in the rich text editor. */
class HtmlCleaner
{
    private const TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'a', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td'];
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'noscript', 'form', 'input', 'textarea', 'select', 'button', 'title', 'head', 'meta', 'link'];

    public static function clean(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        if (! str_contains($html, '<')) {
            $html = '<p>' . $html . '</p>';
        }
        $doc = new DOMDocument();
        $old = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($old);
        $body = $doc->getElementsByTagName('body')->item(0);

        if (! $body) {
            return '';
        }
        self::walk($body);
        $out = '';

        foreach ($body->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    /** Points site-relative links at this installation. */
    public static function output(string $html): string
    {
        return preg_replace_callback('/href="(\/[^\/"][^"]*|\/)"/', static fn ($m) => 'href="' . esc(link_to_url(html_entity_decode($m[1])), 'attr') . '"', $html);
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->nodeName);

                if (in_array($tag, self::DROP, true)) {
                    $node->removeChild($child);

                    continue;
                }
                self::walk($child);

                if ($tag === 'div') {
                    $p = $node->ownerDocument->createElement('p');

                    while ($child->firstChild) {
                        $p->appendChild($child->firstChild);
                    }
                    $node->replaceChild($p, $child);

                    continue;
                }

                if (! in_array($tag, self::TAGS, true)) {
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);

                    continue;
                }

                foreach (iterator_to_array($child->attributes) as $attr) {
                    $keep = $tag === 'a' && $attr->nodeName === 'href'
                        && preg_match('#^(https?://|mailto:|tel:|/(?!/)|\#)#i', trim($attr->nodeValue));

                    if (! $keep) {
                        $child->removeAttribute($attr->nodeName);
                    }
                }
            } elseif ($child->nodeType !== XML_TEXT_NODE) {
                $node->removeChild($child);
            }
        }
    }
}
