<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\{Vehicle, TourPackage, BlogPost, VehicleCategory};

/**
 * SeoController — dynamic XML sitemap (with image tags) and robots.txt.
 */
class SeoController extends Controller
{
    private function resolveBaseUrl(): string
    {
        $appUrl = rtrim((string) env('APP_URL', ''), '/');
        if ($appUrl && !str_contains($appUrl, '127.0.0.1') && !str_contains($appUrl, 'localhost')) {
            return $appUrl;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'omtripandtravels.com';
        return $appUrl ?: "{$scheme}://{$host}";
    }

    public function sitemap(array $params = []): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        echo self::buildSitemapXml($this->resolveBaseUrl());
        exit;
    }

    public function feed(array $params = []): void
    {
        header('Content-Type: application/rss+xml; charset=utf-8');
        echo self::buildRssFeedXml($this->resolveBaseUrl());
        exit;
    }

    public static function buildSitemapXml(string $appUrl): string
    {
        $appUrl     = rtrim($appUrl, '/');
        $vehicles   = (new Vehicle())->getActiveVehicles();
        $packages   = (new TourPackage())->getActive();
        $posts      = (new BlogPost())->all(['status' => 'published'], 'published_at DESC');
        $categories = (new VehicleCategory())->getActive();

        $out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        $today = date('Y-m-d');

        // Static pages
        $staticUrls = [
            ['loc' => '/',                  'priority' => '1.0',  'changefreq' => 'daily'],
            ['loc' => '/fleet',             'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => '/packages',          'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => '/airport-transfers', 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => '/booking',           'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => '/contact',           'priority' => '0.80', 'changefreq' => 'monthly'],
            ['loc' => '/about',             'priority' => '0.75', 'changefreq' => 'monthly'],
            ['loc' => '/gallery',           'priority' => '0.70', 'changefreq' => 'weekly'],
            ['loc' => '/testimonials',      'priority' => '0.70', 'changefreq' => 'weekly'],
            ['loc' => '/faq',               'priority' => '0.70', 'changefreq' => 'monthly'],
            ['loc' => '/blog',              'priority' => '0.80', 'changefreq' => 'daily'],
            ['loc' => '/privacy',           'priority' => '0.30', 'changefreq' => 'yearly'],
            ['loc' => '/terms',             'priority' => '0.30', 'changefreq' => 'yearly'],
        ];

        foreach ($staticUrls as $u) {
            $out .= "  <url>\n";
            $out .= "    <loc>" . htmlspecialchars($appUrl . $u['loc'], ENT_XML1) . "</loc>\n";
            $out .= "    <lastmod>{$today}</lastmod>\n";
            $out .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $out .= "    <priority>{$u['priority']}</priority>\n";
            $out .= "  </url>\n";
        }

        // Fleet category filters
        foreach ($categories as $cat) {
            $out .= "  <url>\n";
            $out .= "    <loc>" . htmlspecialchars($appUrl . '/fleet?category=' . $cat['slug'], ENT_XML1) . "</loc>\n";
            $out .= "    <lastmod>{$today}</lastmod>\n";
            $out .= "    <changefreq>weekly</changefreq>\n";
            $out .= "    <priority>0.85</priority>\n";
            $out .= "  </url>\n";
        }

        // Vehicles (include primary + all gallery images for Google Image SEO)
        $vehModel = new Vehicle();
        $vehImgs  = $vehModel->getImagesForVehicleIds(array_column($vehicles, 'id'));
        foreach ($vehicles as $v) {
            $lastmod = !empty($v['updated_at']) ? date('Y-m-d', strtotime($v['updated_at'])) : $today;
            $out .= "  <url>\n";
            $out .= "    <loc>" . htmlspecialchars($appUrl . '/fleet/' . $v['slug'], ENT_XML1) . "</loc>\n";
            $out .= "    <lastmod>{$lastmod}</lastmod>\n";
            $out .= "    <changefreq>weekly</changefreq>\n";
            $out .= "    <priority>0.90</priority>\n";
            $seenImgs = [];
            if (!empty($v['primary_image'])) {
                $seenImgs[$v['primary_image']] = $v['name'] . ' on Rent in Indore - OM Trip and Travels';
            }
            foreach (($vehImgs[(int)$v['id']] ?? []) as $vi) {
                if (!empty($vi['image_path']) && !isset($seenImgs[$vi['image_path']])) {
                    $seenImgs[$vi['image_path']] = $vi['alt_text'] ?: ($v['name'] . ' - OM Trip and Travels');
                }
            }
            foreach ($seenImgs as $imgPath => $imgTitle) {
                $out .= "    <image:image>\n";
                $out .= "      <image:loc>" . htmlspecialchars($appUrl . $imgPath, ENT_XML1) . "</image:loc>\n";
                $out .= "      <image:title>" . htmlspecialchars($imgTitle, ENT_XML1) . "</image:title>\n";
                $out .= "    </image:image>\n";
            }
            $out .= "  </url>\n";
        }

        // Packages
        foreach ($packages as $pkg) {
            $lastmod = !empty($pkg['updated_at']) ? date('Y-m-d', strtotime($pkg['updated_at'])) : $today;
            $out .= "  <url>\n";
            $out .= "    <loc>" . htmlspecialchars($appUrl . '/packages/' . $pkg['slug'], ENT_XML1) . "</loc>\n";
            $out .= "    <lastmod>{$lastmod}</lastmod>\n";
            $out .= "    <changefreq>weekly</changefreq>\n";
            $out .= "    <priority>0.90</priority>\n";
            if (!empty($pkg['primary_image'])) {
                $out .= "    <image:image>\n";
                $out .= "      <image:loc>" . htmlspecialchars($appUrl . $pkg['primary_image'], ENT_XML1) . "</image:loc>\n";
                $out .= "      <image:title>" . htmlspecialchars($pkg['name'] . ' - OM Trip and Travels', ENT_XML1) . "</image:title>\n";
                $out .= "    </image:image>\n";
            }
            $out .= "  </url>\n";
        }

        // Blog posts
        foreach ($posts as $post) {
            $lastmod = !empty($post['updated_at']) ? date('Y-m-d', strtotime($post['updated_at'])) : $today;
            $out .= "  <url>\n";
            $out .= "    <loc>" . htmlspecialchars($appUrl . '/blog/' . $post['slug'], ENT_XML1) . "</loc>\n";
            $out .= "    <lastmod>{$lastmod}</lastmod>\n";
            $out .= "    <changefreq>monthly</changefreq>\n";
            $out .= "    <priority>0.75</priority>\n";
            if (!empty($post['featured_image'])) {
                $out .= "    <image:image>\n";
                $out .= "      <image:loc>" . htmlspecialchars($appUrl . $post['featured_image'], ENT_XML1) . "</image:loc>\n";
                $out .= "      <image:title>" . htmlspecialchars($post['title'], ENT_XML1) . "</image:title>\n";
                $out .= "    </image:image>\n";
            }
            $out .= "  </url>\n";
        }

        $out .= '</urlset>' . "\n";
        return $out;
    }

    public static function buildRssFeedXml(string $appUrl): string
    {
        $appUrl   = rtrim($appUrl, '/');
        $posts    = (new BlogPost())->all(['status' => 'published'], 'published_at DESC');
        $packages = (new TourPackage())->getActive();

        $out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $out .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $out .= "  <channel>\n";
        $out .= "    <title>OM Trip and Travels Indore — Travel Guides &amp; Tour Packages</title>\n";
        $out .= "    <link>" . htmlspecialchars($appUrl . '/', ENT_XML1) . "</link>\n";
        $out .= "    <description>Latest road trip guides, pilgrimage packages (Ujjain, Omkareshwar, Khatu Shyam Ji, Rajasthan) and Force Urbania / Tempo Traveller fleet updates from Indore.</description>\n";
        $out .= "    <language>en-in</language>\n";
        $out .= "    <lastBuildDate>" . gmdate(DATE_RSS) . "</lastBuildDate>\n";
        $out .= '    <atom:link href="' . htmlspecialchars($appUrl . '/feed.xml', ENT_XML1) . '" rel="self" type="application/rss+xml" />' . "\n";

        foreach ($posts as $post) {
            $link = $appUrl . '/blog/' . $post['slug'];
            $pub  = !empty($post['published_at']) ? date(DATE_RSS, strtotime($post['published_at'])) : gmdate(DATE_RSS);
            $desc = strip_tags($post['excerpt'] ?? $post['meta_description'] ?? '');
            $out .= "    <item>\n";
            $out .= "      <title>" . htmlspecialchars($post['title'], ENT_XML1) . "</title>\n";
            $out .= "      <link>" . htmlspecialchars($link, ENT_XML1) . "</link>\n";
            $out .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1) . "</guid>\n";
            $out .= "      <pubDate>{$pub}</pubDate>\n";
            $out .= "      <category>Travel Guide</category>\n";
            $out .= "      <description>" . htmlspecialchars($desc, ENT_XML1) . "</description>\n";
            $out .= "    </item>\n";
        }

        foreach (array_slice($packages, 0, 12) as $pkg) {
            $link = $appUrl . '/packages/' . $pkg['slug'];
            $pub  = !empty($pkg['updated_at']) ? date(DATE_RSS, strtotime($pkg['updated_at'])) : gmdate(DATE_RSS);
            $desc = strip_tags($pkg['short_description'] ?? $pkg['meta_description'] ?? '');
            $out .= "    <item>\n";
            $out .= "      <title>" . htmlspecialchars($pkg['name'] . ' (' . (int)$pkg['duration_days'] . ' Days)', ENT_XML1) . "</title>\n";
            $out .= "      <link>" . htmlspecialchars($link, ENT_XML1) . "</link>\n";
            $out .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1) . "</guid>\n";
            $out .= "      <pubDate>{$pub}</pubDate>\n";
            $out .= "      <category>Tour Package</category>\n";
            $out .= "      <description>" . htmlspecialchars($desc, ENT_XML1) . "</description>\n";
            $out .= "    </item>\n";
        }

        $out .= "  </channel>\n</rss>\n";
        return $out;
    }

    public function robots(array $params = []): void
    {
        $robotsFile = (defined('PUBLIC_PATH') ? PUBLIC_PATH : dirname(__DIR__, 2) . '/public') . '/robots.txt';
        header('Content-Type: text/plain; charset=utf-8');
        if (file_exists($robotsFile)) {
            readfile($robotsFile);
            exit;
        }
        $appUrl = $this->resolveBaseUrl();
        echo "User-agent: *\n";
        echo "Allow: /\nAllow: /llms.txt\nAllow: /llms-full.txt\nAllow: /feed.xml\n";
        echo "Disallow: /admin/\nDisallow: /api/\nDisallow: /app/\nDisallow: /bin/\nDisallow: /storage/\nDisallow: /vendor/\n\n";
        echo "User-agent: OAI-SearchBot\nAllow: /\nAllow: /llms.txt\nAllow: /llms-full.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "User-agent: PerplexityBot\nAllow: /\nAllow: /llms.txt\nAllow: /llms-full.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "User-agent: ClaudeBot\nAllow: /\nAllow: /llms.txt\nAllow: /llms-full.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "Sitemap: {$appUrl}/sitemap.xml\n";
        echo "Sitemap: {$appUrl}/feed.xml\n";
        exit;
    }
}
