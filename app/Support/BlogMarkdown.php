<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use Illuminate\Support\Str;

/**
 * Turns a blog post written in Markdown into the HTML the blog page shows.
 *
 * Used by "Markdown mode" in the blog form (app/Filament/Resources/BlogResource.php).
 * The result is saved in the normal "content" column, so no database change is needed.
 *
 *   ## Heading            -> section heading (h2)
 *   ### Heading           -> smaller heading (h3)
 *   - item / 1. item      -> bulleted / numbered list
 *   **bold**, [text](url) -> bold text, link
 *   | a | b | tables      -> table
 *
 * FAQ: a "## Frequently Asked Questions" (or "## FAQs") heading, followed by one
 * "### Question" line per question with its answer underneath, becomes the
 * click-to-open FAQ accordion automatically.
 */
class BlogMarkdown
{
    public static function toHtml(?string $markdown): string
    {
        $markdown = trim((string) $markdown);
        if ($markdown === '') {
            return '';
        }

        $html = Str::markdown($markdown, [
            'html_input' => 'allow',          // HTML written inside the Markdown is kept
            'allow_unsafe_links' => false,
        ]);

        return static::buildFaqs($html);
    }

    /**
     * Wrap every FAQ section (an h2 "Frequently Asked Questions" / "FAQ(s)" followed
     * by h3 questions) in the accordion markup the blog page styles.
     */
    protected static function buildFaqs(string $html): string
    {
        if (! preg_match('/<h2[^>]*>\s*(frequently asked questions|faqs?)\b/i', $html)) {
            return $html;
        }

        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="blog-md-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('blog-md-root');
        if (! $root) {
            return $html;
        }

        $faqCount = 0;
        $nodes = iterator_to_array($root->childNodes);

        foreach ($nodes as $index => $node) {
            if (! $node instanceof DOMElement || strtolower($node->nodeName) !== 'h2'
                || ! preg_match('/^\s*(frequently asked questions|faqs?)\b/i', $node->textContent)) {
                continue;
            }

            // Everything after the FAQ heading, up to the next h2, belongs to the FAQ
            $section = [];
            for ($i = $index + 1; $i < count($nodes); $i++) {
                $next = $nodes[$i];
                if ($next instanceof DOMElement && strtolower($next->nodeName) === 'h2') {
                    break;
                }
                $section[] = $next;
            }

            // Group it as: h3 question + the elements below it (the answer)
            $items = [];
            $intro = [];
            foreach ($section as $child) {
                if (! $child instanceof DOMElement) {
                    continue;
                }
                if (strtolower($child->nodeName) === 'h3') {
                    $items[] = ['question' => $child, 'answer' => []];
                } elseif ($items) {
                    $items[count($items) - 1]['answer'][] = $child;
                } else {
                    $intro[] = $child;
                }
            }
            if (! $items) {
                continue;
            }

            $faqCount++;
            $wrapper = $doc->createElement('div');
            $wrapper->setAttribute('class', 'blog-faqs');
            $root->insertBefore($wrapper, $node);
            $wrapper->appendChild($node);              // the FAQ heading
            foreach ($intro as $el) {
                $wrapper->appendChild($el);            // text between heading and first question
            }

            $accordion = $doc->createElement('div');
            $accordion->setAttribute('class', 'accordion');
            $wrapper->appendChild($accordion);

            foreach ($items as $n => $item) {
                $id = 'faq-' . $faqCount . '-' . ($n + 1);

                $input = $doc->createElement('input');
                $input->setAttribute('id', $id);
                $input->setAttribute('type', 'checkbox');
                $accordion->appendChild($input);

                $h3 = $doc->createElement('h3');
                $label = $doc->createElement('label');
                $label->setAttribute('for', $id);
                while ($item['question']->firstChild) {
                    $label->appendChild($item['question']->firstChild);
                }
                $h3->appendChild($label);
                $accordion->appendChild($h3);
                $item['question']->parentNode->removeChild($item['question']);

                $content = $doc->createElement('div');
                $content->setAttribute('class', 'content');
                foreach ($item['answer'] as $el) {
                    $content->appendChild($el);
                }
                $accordion->appendChild($content);
            }

            // Drop the blank text left between the moved elements
            foreach ($section as $child) {
                if (! $child instanceof DOMElement && $child->parentNode === $root && trim($child->textContent) === '') {
                    $root->removeChild($child);
                }
            }
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }
}
