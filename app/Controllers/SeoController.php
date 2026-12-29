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
        $appUrl = $this->resolveBaseUrl();

        $vehicles   = (new Vehicle())->getActiveVehicles();
        $packages   = (new TourPackage())->getActive();
        $posts      = (new BlogPost())->all(['status' => 'published'], 'published_at DESC');
        $categories = (new VehicleCategory())->getActive();

        header('Content-Type: application/xml; charset=utf-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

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
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($appUrl . $u['loc'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>{$u['changefreq']}</changefreq>\n";
            echo "    <priority>{$u['priority']}</priority>\n";
            echo "  </url>\n";
        }

        // Fleet category filters
        foreach ($categories as $cat) {
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($appUrl . '/fleet?category=' . $cat['slug'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.85</priority>\n";
            echo "  </url>\n";
        }

        // Vehicles (include primary + all gallery images for Google Image SEO)
        $vehModel = new Vehicle();
        $vehImgs  = $vehModel->getImagesForVehicleIds(array_column($vehicles, 'id'));
        foreach ($vehicles as $v) {
            $lastmod = !empty($v['updated_at']) ? date('Y-m-d', strtotime($v['updated_at'])) : $today;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($appUrl . '/fleet/' . $v['slug'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.90</priority>\n";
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
                echo "    <image:image>\n";
                echo "      <image:loc>" . htmlspecialchars($appUrl . $imgPath, ENT_XML1) . "</image:loc>\n";
                echo "      <image:title>" . htmlspecialchars($imgTitle, ENT_XML1) . "</image:title>\n";
                echo "    </image:image>\n";
            }
            echo "  </url>\n";
        }

        // Packages
        foreach ($packages as $pkg) {
            $lastmod = !empty($pkg['updated_at']) ? date('Y-m-d', strtotime($pkg['updated_at'])) : $today;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($appUrl . '/packages/' . $pkg['slug'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.90</priority>\n";
            if (!empty($pkg['primary_image'])) {
                echo "    <image:image>\n";
                echo "      <image:loc>" . htmlspecialchars($appUrl . $pkg['primary_image'], ENT_XML1) . "</image:loc>\n";
                echo "      <image:title>" . htmlspecialchars($pkg['name'] . ' - OM Trip and Travels', ENT_XML1) . "</image:title>\n";
                echo "    </image:image>\n";
            }
            echo "  </url>\n";
        }

        // Blog posts
        foreach ($posts as $post) {
            $lastmod = !empty($post['updated_at']) ? date('Y-m-d', strtotime($post['updated_at'])) : $today;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($appUrl . '/blog/' . $post['slug'], ENT_XML1) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.75</priority>\n";
            if (!empty($post['featured_image'])) {
                echo "    <image:image>\n";
                echo "      <image:loc>" . htmlspecialchars($appUrl . $post['featured_image'], ENT_XML1) . "</image:loc>\n";
                echo "      <image:title>" . htmlspecialchars($post['title'], ENT_XML1) . "</image:title>\n";
                echo "    </image:image>\n";
            }
            echo "  </url>\n";
        }

        echo '</urlset>' . "\n";
        exit;
    }

    public function robots(array $params = []): void
    {
        $appUrl = $this->resolveBaseUrl();

        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /api/\n";
        echo "Disallow: /app/\n";
        echo "Disallow: /bin/\n";
        echo "Disallow: /storage/\n";
        echo "Disallow: /vendor/\n\n";
        echo "User-agent: OAI-SearchBot\nAllow: /\nAllow: /llms.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "User-agent: PerplexityBot\nAllow: /\nAllow: /llms.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "User-agent: ClaudeBot\nAllow: /\nAllow: /llms.txt\nDisallow: /admin/\nDisallow: /api/\n\n";
        echo "Sitemap: {$appUrl}/sitemap.xml\n";
        exit;
    }
}
