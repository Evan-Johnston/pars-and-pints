<?php
/**
 * Pre-deploy check, run by GitHub Actions against `php -S` serving site/.
 *
 * For every page in sitemap.xml (plus the 404 page) it checks that the page:
 *   - returns 200 with no PHP errors, warnings or notices in the output
 *   - has a <title>, a meta description, exactly one <h1>
 *   - has a canonical URL that matches the sitemap
 *   - has structured data (JSON-LD) that parses
 * Exits non-zero on any problem so the deploy never runs.
 *
 * Usage: php check-site.php http://127.0.0.1:8080 site/sitemap.xml
 */

[$self, $base, $sitemap] = $argv + [null, 'http://127.0.0.1:8080', 'site/sitemap.xml'];

$xml = simplexml_load_file($sitemap);
if (!$xml) { fwrite(STDERR, "Could not read $sitemap\n"); exit(1); }

$pages = [];
foreach ($xml->url as $u) {
    $loc  = (string) $u->loc;
    $path = parse_url($loc, PHP_URL_PATH) ?: '/';
    $pages[$loc] = $path === '/' ? '/index.php' : $path . '.php';
}
$pages['(404 page)'] = '/404.php';

$failures = 0;
foreach ($pages as $loc => $file) {
    $ctx  = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 20]]);
    $html = @file_get_contents($base . $file, false, $ctx);
    $status = 0;
    foreach ($http_response_header ?? [] as $h) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) $status = (int) $m[1];
    }

    $problems = [];
    $want = $file === '/404.php' ? [200, 404] : [200];
    if ($html === false || !in_array($status, $want, true)) $problems[] = "HTTP $status";
    $html = (string) $html;

    if (preg_match('/<b>(Fatal error|Parse error|Warning|Notice|Deprecated)<\/b>|(Fatal error|Parse error|Warning|Notice|Deprecated): .+ on line \d+/i', $html, $m)) {
        $problems[] = 'PHP error in output: ' . trim(strip_tags(substr($html, max(0, strpos($html, $m[0]) - 10), 300)));
    }
    if (!preg_match('/<title>[^<]{10,}<\/title>/', $html)) $problems[] = 'missing <title>';

    if ($file !== '/404.php') {
        if (!preg_match('/<meta name="description" content="[^"]{50,}"/', $html)) $problems[] = 'missing meta description';
        $h1 = preg_match_all('/<h1[\s>]/i', $html);
        if ($h1 !== 1) $problems[] = "$h1 <h1> tags (want 1)";
        if (!preg_match('/<link rel="canonical" href="([^"]+)"/', $html, $m)) {
            $problems[] = 'missing canonical';
        } elseif (html_entity_decode($m[1]) !== $loc) {
            $problems[] = "canonical is {$m[1]}, sitemap says $loc";
        }
        if (!preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks) || !$blocks[1]) {
            $problems[] = 'no structured data';
        }
        foreach ($blocks[1] ?? [] as $json) {
            if (json_decode($json) === null) $problems[] = 'structured data is not valid JSON: ' . json_last_error_msg();
        }
    }

    if ($problems) {
        $failures++;
        echo "FAIL  $loc\n      - " . implode("\n      - ", $problems) . "\n";
    } else {
        echo "ok    $loc\n";
    }
}

echo $failures ? "\n$failures page(s) failed.\n" : "\nAll " . count($pages) . " pages passed.\n";
exit($failures ? 1 : 0);
