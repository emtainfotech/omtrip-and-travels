<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Database;
use App\Models\{Setting, Vehicle, TourPackage, BlogPost};
use App\Helpers\ImageUploader;
use App\Controllers\SeoController as PublicSeoController;

/**
 * SeoController — Full Admin SEO & Digital Marketing Dashboard.
 */
class SeoController extends Controller
{
    private function ensureSeoSchema(): void
    {
        $db = Database::getInstance();
        if (!$db->isConnected()) {
            return;
        }
        $pdo = $db->getPdo();
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        $needed = [
            'meta_keywords' => $driver === 'sqlite' ? 'TEXT NULL' : 'TEXT NULL AFTER `meta_description`',
            'robots'        => $driver === 'sqlite' ? "TEXT NULL DEFAULT 'index, follow'" : "VARCHAR(100) NULL DEFAULT 'index, follow' AFTER `meta_keywords`",
            'page_heading'  => $driver === 'sqlite' ? 'TEXT NULL' : 'VARCHAR(255) NULL AFTER `canonical`',
            'seo_content'   => $driver === 'sqlite' ? 'TEXT NULL' : 'LONGTEXT NULL AFTER `page_heading`',
        ];
        try {
            $existing = [];
            if ($driver === 'sqlite') {
                foreach ($pdo->query("PRAGMA table_info(pages_seo)") as $col) {
                    $existing[] = $col['name'];
                }
            } else {
                foreach ($pdo->query("SHOW COLUMNS FROM `pages_seo`") as $col) {
                    $existing[] = $col['Field'];
                }
            }
            foreach ($needed as $colName => $colDef) {
                if (!in_array($colName, $existing, true)) {
                    $pdo->exec("ALTER TABLE `pages_seo` ADD COLUMN `{$colName}` {$colDef}");
                }
            }
        } catch (\Throwable $e) {
            error_log('SEO Schema check note: ' . $e->getMessage());
        }
    }

    private function publicDir(): string
    {
        return defined('PUBLIC_PATH') ? PUBLIC_PATH : dirname(__DIR__, 3) . '/public';
    }

    private function resolvePublicAppUrl(): string
    {
        $appUrl = rtrim((string) env('APP_URL', ''), '/');
        if ($appUrl && !str_contains($appUrl, '127.0.0.1') && !str_contains($appUrl, 'localhost')) {
            return $appUrl;
        }
        return 'https://omtripandtravels.com';
    }

    public function index(array $params = []): void
    {
        $this->requireSuperAdmin();
        $this->ensureSeoSchema();

        $db = Database::getInstance();
        $pages = $db->isConnected() ? $db->fetchAll("SELECT * FROM pages_seo ORDER BY id ASC") : [];
        $settings = (new Setting())->getAllFlat();

        $vehicles = (new Vehicle())->all(['is_active' => 1], 'sort_order ASC');
        $packages = (new TourPackage())->all(['is_active' => 1], 'sort_order ASC');
        $blogs    = (new BlogPost())->all([], 'published_at DESC');

        // Calculate SEO Health Metrics
        $pagesHealthy = 0;
        foreach ($pages as $pg) {
            $tLen = strlen(trim((string)($pg['title'] ?? '')));
            $dLen = strlen(trim((string)($pg['meta_description'] ?? '')));
            $hasKw = trim((string)($pg['meta_keywords'] ?? '')) !== '';
            if ($tLen >= 25 && $dLen >= 80 && $hasKw) {
                $pagesHealthy++;
            }
        }

        $vehComplete = count(array_filter($vehicles, fn($v) => !empty($v['meta_title']) && !empty($v['meta_description'])));
        $pkgComplete = count(array_filter($packages, fn($p) => !empty($p['meta_title']) && !empty($p['meta_description'])));
        $blogPublished = array_filter($blogs, fn($b) => ($b['status'] ?? '') === 'published');
        $blogComplete  = count(array_filter($blogPublished, fn($b) => !empty($b['meta_title']) && !empty($b['meta_description'])));

        $totalChecks = count($pages) + count($vehicles) + count($packages) + count($blogPublished);
        $passedChecks = $pagesHealthy + $vehComplete + $pkgComplete + $blogComplete;
        $seoScore = $totalChecks > 0 ? (int) round(($passedChecks / $totalChecks) * 100) : 100;

        // Marketing & Verification active count
        $trackingKeys = [
            'google_site_verification' => 'Google Search Console',
            'bing_site_verification'   => 'Bing Webmaster',
            'ga4_id'                   => 'Google Analytics 4',
            'gtm_id'                   => 'Google Tag Manager',
            'meta_pixel_id'            => 'Meta Pixel',
            'clarity_id'               => 'Microsoft Clarity',
        ];
        $connectedTools = 0;
        foreach ($trackingKeys as $k => $_) {
            if (trim((string)($settings[$k] ?? '')) !== '') {
                $connectedTools++;
            }
        }

        // Public SEO & Digital Marketing files status
        $pub = $this->publicDir();
        $fileDefs = [
            ['name' => 'sitemap.xml',                'url' => '/sitemap.xml',                'desc' => 'XML Sitemap + Google Image tags',       'editable' => false],
            ['name' => 'feed.xml',                   'url' => '/feed.xml',                   'desc' => 'RSS 2.0 Syndication & Discover Feed',   'editable' => false],
            ['name' => 'robots.txt',                 'url' => '/robots.txt',                 'desc' => 'Crawler & AI Search Bot Rules',         'editable' => true],
            ['name' => 'llms.txt',                   'url' => '/llms.txt',                   'desc' => 'AI Engine Summary (ChatGPT/Perplexity)','editable' => true],
            ['name' => 'llms-full.txt',              'url' => '/llms-full.txt',              'desc' => 'Extended AI Fleet & Guide Reference',   'editable' => false],
            ['name' => 'ads.txt',                    'url' => '/ads.txt',                    'desc' => 'Authorized Digital Sellers (IAB)',      'editable' => true],
            ['name' => 'humans.txt',                 'url' => '/humans.txt',                 'desc' => 'Business & Technical Credits',          'editable' => false],
            ['name' => 'site.webmanifest',           'url' => '/site.webmanifest',           'desc' => 'PWA / Mobile Web App Manifest',         'editable' => false],
            ['name' => '.well-known/security.txt',   'url' => '/.well-known/security.txt',   'desc' => 'RFC 9116 Security Contact Policy',      'editable' => false],
        ];
        $seoFiles = [];
        $sitemapUrls = 0;
        foreach ($fileDefs as $fd) {
            $full = $pub . '/' . $fd['name'];
            $exists = file_exists($full);
            if ($fd['name'] === 'sitemap.xml' && $exists) {
                $sitemapUrls = substr_count((string) file_get_contents($full), '<url>');
            }
            $seoFiles[] = array_merge($fd, [
                'exists'   => $exists,
                'size'     => $exists ? filesize($full) : 0,
                'modified' => $exists ? date('d M Y, h:i A', (int) filemtime($full)) : 'Missing',
            ]);
        }

        $fileContents = [
            'robots' => file_exists($pub . '/robots.txt') ? (string) file_get_contents($pub . '/robots.txt') : '',
            'llms'   => file_exists($pub . '/llms.txt') ? (string) file_get_contents($pub . '/llms.txt') : '',
            'ads'    => file_exists($pub . '/ads.txt') ? (string) file_get_contents($pub . '/ads.txt') : '',
        ];

        $this->view('admin/seo/index', [
            'pageTitle'      => 'SEO & Digital Marketing Dashboard',
            'pages'          => $pages,
            'settings'       => $settings,
            'vehicles'       => $vehicles,
            'packages'       => $packages,
            'blogs'          => $blogPublished,
            'seoScore'       => $seoScore,
            'pagesHealthy'   => $pagesHealthy,
            'vehComplete'    => $vehComplete,
            'pkgComplete'    => $pkgComplete,
            'blogComplete'   => $blogComplete,
            'sitemapUrls'    => $sitemapUrls,
            'trackingKeys'   => $trackingKeys,
            'connectedTools' => $connectedTools,
            'seoFiles'       => $seoFiles,
            'fileContents'   => $fileContents,
        ], 'layouts/admin');
    }

    public function create(array $params = []): void
    {
        $this->requireSuperAdmin();
        $this->ensureSeoSchema();
        if (!$this->isPost()) {
            $this->redirect('/admin/seo');
        }
        $this->verifyCsrf();
        $pageKey = preg_replace('/[^a-z0-9\-_]/', '', strtolower(trim((string) $this->post('page_key'))));
        if ($pageKey === '') {
            Session::flash('error', 'Please enter a valid page key (letters, numbers, hyphens).');
            $this->redirect('/admin/seo');
        }
        $db = Database::getInstance();
        $exists = $db->fetchOne("SELECT id FROM pages_seo WHERE page_key = ? LIMIT 1", [$pageKey]);
        if ($exists) {
            Session::flash('warning', "SEO entry '{$pageKey}' already exists. Opening editor.");
            $this->redirect('/admin/seo/' . $pageKey);
        }
        $baseUrl = $this->resolvePublicAppUrl();
        $db->insert('pages_seo', [
            'page_key'         => $pageKey,
            'title'            => sanitize($this->post('title')) ?: (ucwords(str_replace('-', ' ', $pageKey)) . ' | OM Trip and Travels Indore'),
            'meta_description' => sanitize($this->post('meta_description')),
            'meta_keywords'    => sanitize($this->post('meta_keywords')),
            'robots'           => 'index, follow',
            'canonical'        => $baseUrl . '/' . ltrim($pageKey, '/'),
            'og_image'         => $baseUrl . '/assets/images/og-default.jpg',
        ]);
        logActivity(Session::getAdmin()['id'] ?? 0, 'create_seo', 'pages_seo', 0, "Created SEO page '{$pageKey}'");
        Session::flash('success', "Created SEO entry for '{$pageKey}'.");
        $this->redirect('/admin/seo/' . $pageKey);
    }

    public function edit(array $params = []): void
    {
        $this->requireSuperAdmin();
        $this->ensureSeoSchema();

        $pageKey = sanitize($params['page_key'] ?? '');
        $db = Database::getInstance();
        $page = $db->fetchOne("SELECT * FROM pages_seo WHERE page_key = ? LIMIT 1", [$pageKey]);

        if (!$page) {
            Session::flash('error', 'SEO entry not found.');
            $this->redirect('/admin/seo');
        }

        if ($this->isPost()) {
            $this->verifyCsrf();
            $title       = sanitize($this->post('title'));
            $metaDesc    = sanitize($this->post('meta_description'));
            $metaKw      = sanitize($this->post('meta_keywords'));
            $robots      = sanitize($this->post('robots', 'index, follow')) ?: 'index, follow';
            $canonical   = sanitize($this->post('canonical'));
            $pageHeading = sanitize($this->post('page_heading'));
            $seoContent  = trim((string) $this->post('seo_content'));
            $ogTitle     = sanitize($this->post('og_title'));
            $ogDesc      = sanitize($this->post('og_description'));
            $ogImage     = sanitize($this->post('og_image'));
            $schemaJson  = trim((string) $this->post('schema_json'));

            if (!empty($_FILES['og_image_file']['name'])) {
                $upload = ImageUploader::upload($_FILES['og_image_file'], 'seo');
                if ($upload['success']) {
                    $ogImage = $this->resolvePublicAppUrl() . $upload['path'];
                }
            }

            $db->update('pages_seo', [
                'title'            => $title ?: null,
                'meta_description' => $metaDesc ?: null,
                'meta_keywords'    => $metaKw ?: null,
                'robots'           => $robots,
                'canonical'        => $canonical ?: null,
                'page_heading'     => $pageHeading ?: null,
                'seo_content'      => $seoContent !== '' ? $seoContent : null,
                'og_title'         => $ogTitle ?: null,
                'og_description'   => $ogDesc ?: null,
                'og_image'         => $ogImage ?: null,
                'schema_json'      => $schemaJson !== '' ? $schemaJson : null,
                'updated_at'       => date('Y-m-d H:i:s'),
            ], ['page_key' => $pageKey]);

            logActivity(Session::getAdmin()['id'] ?? 0, 'update_seo', 'pages_seo', (int)$page['id'], "Updated SEO & keywords for '{$pageKey}'");
            Session::flash('success', "SEO settings, keywords & content for '{$pageKey}' saved.");
            $this->redirect('/admin/seo/' . $pageKey);
        }

        $this->view('admin/seo/form', [
            'pageTitle' => "Edit SEO & Keywords: {$pageKey}",
            'page'      => $page,
        ], 'layouts/admin');
    }

    public function saveMarketing(array $params = []): void
    {
        $this->requireSuperAdmin();
        if (!$this->isPost()) {
            $this->redirect('/admin/seo#tab-marketing');
        }
        $this->verifyCsrf();

        $allowedKeys = [
            'default_meta_keywords',
            'tagline',
            'footer_about',
            'google_site_verification',
            'bing_site_verification',
            'facebook_domain_verification',
            'ga4_id',
            'gtm_id',
            'gads_id',
            'meta_pixel_id',
            'clarity_id',
            'twitter_handle',
            'google_business_url',
            'facebook_url',
            'instagram_url',
            'youtube_url',
            'twitter_url',
            'wa_message_general',
            'wa_message_vehicle',
            'wa_message_package',
        ];

        $settingModel = new Setting();
        $posted = $_POST['marketing'] ?? [];
        foreach ($allowedKeys as $k) {
            if (array_key_exists($k, $posted)) {
                $settingModel->set($k, trim((string) $posted[$k]));
            }
        }

        logActivity(Session::getAdmin()['id'] ?? 0, 'update_marketing_seo', 'settings', 0, 'Updated Digital Marketing & Tracking SEO settings');
        Session::flash('success', 'Digital Marketing, Tracking Pixels & Global Keywords saved successfully.');
        $this->redirect('/admin/seo#tab-marketing');
    }

    public function saveFiles(array $params = []): void
    {
        $this->requireSuperAdmin();
        if (!$this->isPost()) {
            $this->redirect('/admin/seo#tab-files');
        }
        $this->verifyCsrf();

        $pub = $this->publicDir();
        $map = [
            'robots_txt' => $pub . '/robots.txt',
            'llms_txt'   => $pub . '/llms.txt',
            'ads_txt'    => $pub . '/ads.txt',
        ];
        foreach ($map as $field => $dest) {
            if (isset($_POST[$field])) {
                $content = str_replace("\r\n", "\n", (string) $_POST[$field]);
                file_put_contents($dest, rtrim($content) . "\n");
            }
        }

        logActivity(Session::getAdmin()['id'] ?? 0, 'update_seo_files', 'seo_files', 0, 'Updated robots.txt / llms.txt / ads.txt');
        Session::flash('success', 'SEO files (robots.txt, llms.txt, ads.txt) saved to public/.');
        $this->redirect('/admin/seo#tab-files');
    }

    public function regenerate(array $params = []): void
    {
        $this->requireSuperAdmin();
        if (!$this->isPost()) {
            $this->redirect('/admin/seo');
        }
        $this->verifyCsrf();

        $baseUrl = $this->resolvePublicAppUrl();
        $pub     = $this->publicDir();

        $sitemapXml = PublicSeoController::buildSitemapXml($baseUrl);
        $feedXml    = PublicSeoController::buildRssFeedXml($baseUrl);

        file_put_contents($pub . '/sitemap.xml', $sitemapXml);
        file_put_contents($pub . '/feed.xml', $feedXml);

        $urlCount = substr_count($sitemapXml, '<url>');
        logActivity(Session::getAdmin()['id'] ?? 0, 'regenerate_sitemap', 'seo_files', 0, "Regenerated sitemap.xml ({$urlCount} URLs) and feed.xml");
        Session::flash('success', "Regenerated sitemap.xml ({$urlCount} URLs) and feed.xml successfully.");
        $this->redirect('/admin/seo');
    }
}
