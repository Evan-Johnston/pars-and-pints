<?php
/**
 * Small SEO helpers shared by the pages.
 *
 * A page can set $page_faqs (a list of ['q' => ..., 'a' => ...]) before it
 * includes head.php. head.php turns them into FAQPage structured data, and
 * the page prints them with pp_faq_section() so the visible text matches.
 */

if (!function_exists('pp_faq_schema')) {
    function pp_faq_schema(array $faqs): array
    {
        return [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f['a'])],
            ], $faqs),
        ];
    }

    /** Print an FAQ accordion. Answers may contain simple links. */
    function pp_faq_section(array $faqs, string $label = 'Good to Know', string $title = 'Common <em>Questions</em>'): void
    {
        if (!$faqs) return;
        echo '<section class="section section-faq"><div class="container container-narrow">';
        echo '<div class="section-label center">' . e($label) . '</div>';
        echo '<h2 class="section-title center">' . $title . '</h2>';
        echo '<div class="faq-list">';
        foreach ($faqs as $i => $f) {
            echo '<details class="faq-item"' . ($i === 0 ? ' open' : '') . '>';
            echo '<summary>' . e($f['q']) . '</summary>';
            echo '<div class="faq-answer">' . $f['a'] . '</div>';
            echo '</details>';
        }
        echo '</div></div></section>';
    }

    /** Breadcrumb trail for structured data: Home > This page. */
    function pp_breadcrumb_schema(string $site_url, string $path, string $name): array
    {
        return [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site_url . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $site_url . $path],
            ],
        ];
    }
}
