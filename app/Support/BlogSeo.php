<?php

namespace App\Support;

use App\Models\Blog;
use Illuminate\Support\Str;

/**
 * SEO details for a blog post, stored WITHOUT a database change.
 *
 * The blog form's SEO fields (SEO Title, SEO Description, SEO Tags, Focus Keyword)
 * are saved inside the post's "content" column as a hidden note at the very top:
 *
 *   <!--bookora-seo {"title":"...","description":"...","tags":"...","keyword":"..."}-->
 *
 * Visitors never see it. The blog form hides it while you edit and puts it back when
 * you save. If you open a post in "HTML code" mode, do not delete that first line.
 */
class BlogSeo
{
    public const FIELDS = ['title', 'description', 'tags', 'keyword'];

    protected const PATTERN = '/^\s*<!--bookora-seo\s(.*?)-->\s*/s';

    /** The SEO values saved in a post's content (empty strings when none). */
    public static function read(?string $content): array
    {
        $data = array_fill_keys(self::FIELDS, '');
        if ($content && preg_match(self::PATTERN, $content, $m)) {
            $json = json_decode($m[1], true);
            if (is_array($json)) {
                foreach (self::FIELDS as $field) {
                    $data[$field] = trim((string) ($json[$field] ?? ''));
                }
            }
        }

        return $data;
    }

    /** The post content without the hidden SEO note. */
    public static function strip(?string $content): string
    {
        return (string) preg_replace(self::PATTERN, '', (string) $content, 1);
    }

    /** Put the SEO values back at the top of the content (no note when all are empty). */
    public static function attach(array $seo, ?string $content): string
    {
        $content = self::strip($content);
        $data = [];
        foreach (self::FIELDS as $field) {
            $value = trim((string) ($seo[$field] ?? ''));
            if ($value !== '') {
                $data[$field] = $value;
            }
        }
        if (! $data) {
            return $content;
        }

        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
        $json = str_replace('--', '-\u002d', $json);   // "--" would end the HTML comment early

        return '<!--bookora-seo ' . $json . '-->' . "\n" . $content;
    }

    /**
     * Everything the blog post page needs for Google and social sharing,
     * with sensible fallbacks when a field was left empty.
     */
    public static function forPage(Blog $blog): array
    {
        $seo = self::read($blog->content);
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags(self::strip($blog->content))));

        $title = $seo['title'] !== '' ? $seo['title'] : $blog->title . ' | Bookora Publishing';
        $description = $seo['description'] !== ''
            ? $seo['description']
            : ($blog->excerpt ? trim(preg_replace('/\s+/u', ' ', strip_tags($blog->excerpt))) : Str::limit($plain, 155, '…'));

        $image = $blog->featured_image ? self::absoluteUrl('/' . ltrim($blog->featured_image, '/')) : null;

        return [
            'title' => $title,
            'description' => $description,
            'tags' => $seo['tags'],
            'url' => self::absoluteUrl('/blog/' . $blog->slug),
            'image' => $image,
        ];
    }

    /** Live-site address for a path (matches the canonical links on the other pages). */
    public static function absoluteUrl(string $path): string
    {
        return 'https://bookorapublishing.com' . (str_starts_with($path, '/') ? '' : '/') . $path;
    }

    /** Focus keyword checklist shown in the blog form. */
    public static function checks(string $keyword, array $fields): array
    {
        $keyword = trim($keyword);
        $title = trim((string) ($fields['seo_title'] ?: $fields['title']));
        $description = trim((string) ($fields['seo_description'] ?: $fields['excerpt']));
        $content = strip_tags(self::strip(Str::markdown((string) $fields['content'], ['html_input' => 'allow'])));
        $slug = (string) $fields['slug'];

        $has = fn (string $text) => $keyword !== '' && mb_stripos($text, $keyword) !== false;
        $count = $keyword === '' ? 0 : mb_substr_count(mb_strtolower($content), mb_strtolower($keyword));
        $titleLen = mb_strlen($title);
        $descLen = mb_strlen($description);

        $list = [];
        if ($keyword !== '') {
            $list[] = [$has($title), 'Focus keyword is in the SEO title'];
            $list[] = [$has($description), 'Focus keyword is in the SEO description'];
            $list[] = [$has(str_replace('-', ' ', $slug)), 'Focus keyword is in the slug (web address)'];
            $list[] = [$count > 0, 'Focus keyword appears in the content (' . $count . ' ' . ($count === 1 ? 'time' : 'times') . ')'];
        }
        $list[] = [$titleLen >= 30 && $titleLen <= 60, 'SEO title length: ' . $titleLen . ' characters (best 30 to 60)'];
        $list[] = [$descLen >= 120 && $descLen <= 160, 'SEO description length: ' . $descLen . ' characters (best 120 to 160)'];

        return $list;
    }
}
