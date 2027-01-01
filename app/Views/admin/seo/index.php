<?php
/**
 * Admin SEO & Digital Marketing Dashboard View.
 */
$baseUrl = rtrim((string) env('APP_URL', 'https://omtripandtravels.com'), '/');
$val = fn(string $k, string $d = '') => htmlspecialchars((string)($settings[$k] ?? $d), ENT_QUOTES, 'UTF-8');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>SEO &amp; Digital Marketing Dashboard</h2>
        <p class="text-muted small mb-0">Manage page keywords, editable SEO content, Google/Meta tracking pixels, audit scores, and technical marketing files.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <form action="/admin/seo/regenerate" method="POST" class="d-inline">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="bi bi-arrow-repeat me-1"></i>Regenerate Sitemap &amp; RSS Feed
            </button>
        </form>
        <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addPageSeoModal">
            <i class="bi bi-plus-lg me-1"></i>Add Page SEO
        </button>
    </div>
</div>

<!-- TOP SEO AUDIT KPI STRIP -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="admin-card card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small fw-semibold">Overall SEO Health</span>
                <span class="badge <?= $seoScore >= 85 ? 'bg-success' : ($seoScore >= 60 ? 'bg-warning text-dark' : 'bg-danger') ?>"><?= $seoScore ?>%</span>
            </div>
            <div class="h3 fw-bold mb-1"><?= $seoScore ?> / 100</div>
            <div class="progress" style="height:6px;">
                <div class="progress-bar bg-success" style="width: <?= $seoScore ?>%"></div>
            </div>
            <small class="text-muted mt-2"><?= (int)$pagesHealthy ?> / <?= count($pages) ?> pages optimized with keywords</small>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="admin-card card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small fw-semibold">Indexed Sitemap URLs</span>
                <i class="bi bi-diagram-3-fill text-primary"></i>
            </div>
            <div class="h3 fw-bold mb-1"><?= (int)$sitemapUrls ?> URLs</div>
            <div class="d-flex gap-2 mt-auto pt-1">
                <a href="/sitemap.xml" target="_blank" class="small text-decoration-none fw-semibold">sitemap.xml <i class="bi bi-box-arrow-up-right"></i></a>
                <span class="text-muted">&bull;</span>
                <a href="/feed.xml" target="_blank" class="small text-decoration-none fw-semibold">feed.xml <i class="bi bi-rss-fill"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="admin-card card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small fw-semibold">Content Meta Coverage</span>
                <i class="bi bi-check2-all text-success"></i>
            </div>
            <div class="small mt-1">
                <div class="d-flex justify-content-between"><span>Fleet Vehicles:</span><strong><?= $vehComplete ?>/<?= count($vehicles) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Tour Packages:</span><strong><?= $pkgComplete ?>/<?= count($packages) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Published Blogs:</span><strong><?= $blogComplete ?>/<?= count($blogs) ?></strong></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="admin-card card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small fw-semibold">Marketing &amp; Analytics</span>
                <i class="bi bi-bar-chart-line-fill text-warning"></i>
            </div>
            <div class="h3 fw-bold mb-1"><?= (int)$connectedTools ?> / <?= count($trackingKeys) ?></div>
            <small class="text-muted mt-auto">GA4, GTM, Search Console, Bing, Meta Pixel &amp; Clarity</small>
        </div>
    </div>
</div>

<!-- DASHBOARD TABS -->
<ul class="nav nav-tabs mb-3 fw-semibold" id="seoTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="btn-tab-pages" data-bs-toggle="tab" data-bs-target="#tab-pages" type="button" role="tab">
            <i class="bi bi-file-earmark-text me-1"></i>Pages, Keywords &amp; Content (<?= count($pages) ?>)
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="btn-tab-marketing" data-bs-toggle="tab" data-bs-target="#tab-marketing" type="button" role="tab">
            <i class="bi bi-megaphone me-1"></i>Digital Marketing &amp; Pixels
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="btn-tab-audit" data-bs-toggle="tab" data-bs-target="#tab-audit" type="button" role="tab">
            <i class="bi bi-clipboard2-pulse me-1"></i>Vehicles, Packages &amp; Blog Audit
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="btn-tab-files" data-bs-toggle="tab" data-bs-target="#tab-files" type="button" role="tab">
            <i class="bi bi-folder-check me-1"></i>SEO &amp; Marketing Files
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- TAB 1: PAGES SEO, KEYWORDS & EDITABLE CONTENT -->
    <div class="tab-pane fade show active" id="tab-pages" role="tabpanel">
        <div class="admin-card card">
            <div class="table-responsive">
                <table class="table admin-table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Page</th>
                            <th>Meta Title &amp; Content</th>
                            <th>Focus Keywords</th>
                            <th>Robots</th>
                            <th>Health</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $p):
                            $tLen  = strlen(trim((string)($p['title'] ?? '')));
                            $dLen  = strlen(trim((string)($p['meta_description'] ?? '')));
                            $kwStr = trim((string)($p['meta_keywords'] ?? ''));
                            $kwCnt = $kwStr !== '' ? count(array_filter(array_map('trim', explode(',', $kwStr)))) : 0;
                            $hasCustomBody = trim((string)($p['seo_content'] ?? '')) !== '';
                            $isOk = $tLen >= 25 && $dLen >= 80 && $kwCnt > 0;
                            $livePath = $p['page_key'] === 'home' ? '/' : '/' . $p['page_key'];
                        ?>
                        <tr>
                            <td>
                                <code><?= htmlspecialchars($p['page_key']) ?></code>
                                <div><a href="<?= htmlspecialchars($livePath) ?>" target="_blank" class="small text-muted text-decoration-none"><?= htmlspecialchars($livePath) ?> <i class="bi bi-box-arrow-up-right" style="font-size:.7rem;"></i></a></div>
                            </td>
                            <td style="max-width:340px;">
                                <div class="fw-semibold text-truncate"><?= htmlspecialchars($p['title'] ?? 'Missing title') ?></div>
                                <small class="text-muted d-block text-truncate"><?= htmlspecialchars($p['meta_description'] ?? 'No meta description') ?></small>
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    <span class="badge bg-light text-dark border" style="font-size:.68rem;">Title: <?= $tLen ?>c</span>
                                    <span class="badge bg-light text-dark border" style="font-size:.68rem;">Desc: <?= $dLen ?>c</span>
                                    <?php if ($hasCustomBody): ?>
                                    <span class="badge bg-info-subtle text-info border" style="font-size:.68rem;">+ Custom Page Content</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($kwCnt > 0): ?>
                                <span class="badge bg-primary-subtle text-primary border"><?= $kwCnt ?> Keywords</span>
                                <small class="d-block text-muted text-truncate mt-1" style="max-width:190px;"><?= htmlspecialchars($kwStr) ?></small>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark">Uses Global Default</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-light text-secondary border"><?= htmlspecialchars($p['robots'] ?? 'index, follow') ?></span></td>
                            <td>
                                <span class="badge <?= $isOk ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= $isOk ? 'Optimized' : 'Review' ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="/admin/seo/<?= htmlspecialchars($p['page_key']) ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit Keywords &amp; SEO
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: DIGITAL MARKETING, TRACKING PIXELS & GLOBAL KEYWORDS -->
    <div class="tab-pane fade" id="tab-marketing" role="tabpanel">
        <form action="/admin/seo/marketing" method="POST">
            <?= csrfField() ?>
            <div class="row g-4">
                <!-- Analytics & Ad Pixels -->
                <div class="col-lg-6">
                    <div class="admin-card card h-100">
                        <div class="card-header"><i class="bi bi-bullseye text-primary me-2"></i>Analytics &amp; Ad Conversion Pixels</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Google Analytics 4 (GA4 ID)</label>
                                    <input type="text" name="marketing[ga4_id]" class="form-control" value="<?= $val('ga4_id') ?>" placeholder="e.g. G-XXXXXXXXXX">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Google Tag Manager (GTM ID)</label>
                                    <input type="text" name="marketing[gtm_id]" class="form-control" value="<?= $val('gtm_id') ?>" placeholder="e.g. GTM-XXXXXXX">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Google Ads ID</label>
                                    <input type="text" name="marketing[gads_id]" class="form-control" value="<?= $val('gads_id') ?>" placeholder="e.g. AW-XXXXXXXXXX">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Meta / Facebook Pixel ID</label>
                                    <input type="text" name="marketing[meta_pixel_id]" class="form-control" value="<?= $val('meta_pixel_id') ?>" placeholder="e.g. 123456789012345">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Microsoft Clarity Project ID (Heatmaps &amp; Recordings)</label>
                                    <input type="text" name="marketing[clarity_id]" class="form-control" value="<?= $val('clarity_id') ?>" placeholder="e.g. abcd12ef34">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Engine Verification & Social Links -->
                <div class="col-lg-6">
                    <div class="admin-card card h-100">
                        <div class="card-header"><i class="bi bi-patch-check-fill text-success me-2"></i>Webmaster Verification &amp; Social Profiles</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Google Search Console Code</label>
                                    <input type="text" name="marketing[google_site_verification]" class="form-control" value="<?= $val('google_site_verification') ?>" placeholder="content token only">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Bing Webmaster Code</label>
                                    <input type="text" name="marketing[bing_site_verification]" class="form-control" value="<?= $val('bing_site_verification') ?>" placeholder="msvalidate.01 token">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Facebook Domain Verification</label>
                                    <input type="text" name="marketing[facebook_domain_verification]" class="form-control" value="<?= $val('facebook_domain_verification') ?>" placeholder="domain verification code">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">X / Twitter Handle</label>
                                    <input type="text" name="marketing[twitter_handle]" class="form-control" value="<?= $val('twitter_handle') ?>" placeholder="@omtripindore">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Google Business Profile URL</label>
                                    <input type="url" name="marketing[google_business_url]" class="form-control" value="<?= $val('google_business_url') ?>" placeholder="https://g.page/...">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Instagram URL</label>
                                    <input type="url" name="marketing[instagram_url]" class="form-control" value="<?= $val('instagram_url') ?>" placeholder="https://instagram.com/...">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Facebook Page URL</label>
                                    <input type="url" name="marketing[facebook_url]" class="form-control" value="<?= $val('facebook_url') ?>" placeholder="https://facebook.com/...">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">YouTube Channel URL</label>
                                    <input type="url" name="marketing[youtube_url]" class="form-control" value="<?= $val('youtube_url') ?>" placeholder="https://youtube.com/@...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Global Keywords & Site Content -->
                <div class="col-12">
                    <div class="admin-card card">
                        <div class="card-header"><i class="bi bi-tags-fill text-primary me-2"></i>Global Default Keywords &amp; Website Marketing Copy</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Global Default Meta Keywords (comma-separated fallback across site)</label>
                                    <textarea name="marketing[default_meta_keywords]" class="form-control" rows="2"><?= $val('default_meta_keywords', 'Force Urbania 16+1 on rent Indore, Force Urbania Maharaja Indore, Tempo Traveller Indore, 14+1 Tempo Traveller Indore, 17+1 Tempo Traveller Indore, 25+1 Tempo Traveller Indore, Indore to Ujjain taxi, Khatu Shyam Ji tour from Indore, Sanwaliya Seth darshan, OM Trip and Travels') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Site Tagline / Top Bar Subtitle</label>
                                    <input type="text" name="marketing[tagline]" class="form-control" value="<?= $val('tagline') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">WhatsApp General Lead Template</label>
                                    <input type="text" name="marketing[wa_message_general]" class="form-control" value="<?= $val('wa_message_general') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Footer SEO &amp; About Summary Copy</label>
                                    <textarea name="marketing[footer_about]" class="form-control" rows="2"><?= $val('footer_about') ?></textarea>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary fw-bold px-4">
                                    <i class="bi bi-check-circle-fill me-1"></i>Save Marketing &amp; SEO Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- TAB 3: FLEET, PACKAGES & BLOG SEO AUDIT -->
    <div class="tab-pane fade" id="tab-audit" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-truck-front text-primary me-1"></i>Fleet Vehicles (<?= count($vehicles) ?>)</span>
                        <a href="/admin/vehicles" class="btn btn-xs btn-outline-secondary py-0 px-2 small">Manage</a>
                    </div>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($vehicles as $v):
                            $ok = !empty($v['meta_title']) && !empty($v['meta_description']); ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="me-2 text-truncate">
                                <strong><?= htmlspecialchars($v['name']) ?></strong>
                                <div class="text-muted text-truncate"><?= htmlspecialchars($v['meta_title'] ?: 'Missing meta title') ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge <?= $ok ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $ok ? 'OK' : 'Fix' ?></span>
                                <a href="/admin/vehicles/<?= (int)$v['id'] ?>/edit" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-map-fill text-primary me-1"></i>Tour Packages (<?= count($packages) ?>)</span>
                        <a href="/admin/packages" class="btn btn-xs btn-outline-secondary py-0 px-2 small">Manage</a>
                    </div>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($packages as $pk):
                            $ok = !empty($pk['meta_title']) && !empty($pk['meta_description']); ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="me-2 text-truncate">
                                <strong><?= htmlspecialchars($pk['name']) ?></strong>
                                <div class="text-muted text-truncate"><?= htmlspecialchars($pk['meta_title'] ?: 'Missing meta title') ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge <?= $ok ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $ok ? 'OK' : 'Fix' ?></span>
                                <a href="/admin/packages/<?= (int)$pk['id'] ?>/edit" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="admin-card card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-journal-richtext text-primary me-1"></i>Published Blogs (<?= count($blogs) ?>)</span>
                        <a href="/admin/blog" class="btn btn-xs btn-outline-secondary py-0 px-2 small">Manage</a>
                    </div>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($blogs as $b):
                            $ok = !empty($b['meta_title']) && !empty($b['meta_description']); ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="me-2 text-truncate">
                                <strong><?= htmlspecialchars($b['title']) ?></strong>
                                <div class="text-muted text-truncate"><?= htmlspecialchars($b['meta_title'] ?: 'Missing meta title') ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge <?= $ok ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $ok ? 'OK' : 'Fix' ?></span>
                                <a href="/admin/blog/<?= (int)$b['id'] ?>/edit" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: TECHNICAL SEO & DIGITAL MARKETING FILES -->
    <div class="tab-pane fade" id="tab-files" role="tabpanel">
        <div class="admin-card card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-files text-primary me-2"></i>All Required SEO, AI Discovery &amp; Digital Marketing Files</span>
                <form action="/admin/seo/regenerate" method="POST" class="d-inline">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-repeat me-1"></i>Regenerate Sitemap &amp; Feed</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table admin-table mb-0 small align-middle">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Size</th>
                            <th>Last Modified</th>
                            <th class="text-end">Open</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($seoFiles as $sf): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($sf['name']) ?></code></td>
                            <td><?= htmlspecialchars($sf['desc']) ?></td>
                            <td><span class="badge <?= $sf['exists'] ? 'bg-success' : 'bg-danger' ?>"><?= $sf['exists'] ? 'Active' : 'Missing' ?></span></td>
                            <td><?= number_format((int)$sf['size']) ?> B</td>
                            <td><?= htmlspecialchars($sf['modified']) ?></td>
                            <td class="text-end">
                                <a href="<?= htmlspecialchars($sf['url']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2">View <i class="bi bi-box-arrow-up-right"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <form action="/admin/seo/files" method="POST" class="admin-card card p-4">
            <?= csrfField() ?>
            <h5 class="fw-bold mb-3"><i class="bi bi-code-square text-primary me-2"></i>Direct File Editor (robots.txt, llms.txt &amp; ads.txt)</h5>
            <div class="row g-3">
                <div class="col-lg-4">
                    <label class="form-label fw-bold">robots.txt</label>
                    <textarea name="robots_txt" class="form-control font-monospace small" rows="10"><?= htmlspecialchars($fileContents['robots']) ?></textarea>
                </div>
                <div class="col-lg-4">
                    <label class="form-label fw-bold">llms.txt (AI Search Guide)</label>
                    <textarea name="llms_txt" class="form-control font-monospace small" rows="10"><?= htmlspecialchars($fileContents['llms']) ?></textarea>
                </div>
                <div class="col-lg-4">
                    <label class="form-label fw-bold">ads.txt (Google AdSense / Digital Ads)</label>
                    <textarea name="ads_txt" class="form-control font-monospace small" rows="10"><?= htmlspecialchars($fileContents['ads']) ?></textarea>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary fw-bold px-4">
                    <i class="bi bi-save-fill me-1"></i>Save Technical Files
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ADD PAGE SEO MODAL -->
<div class="modal fade" id="addPageSeoModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="/admin/seo/create" method="POST" class="modal-content">
            <?= csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Custom Page SEO Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Page Key / URL Slug *</label>
                    <input type="text" name="page_key" class="form-control" required placeholder="e.g. indore-to-ujjain-cab">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Page title | OM Trip and Travels">
                </div>
                <div class="mb-3">
                    <label class="form-label">Focus Keywords (comma-separated)</label>
                    <input type="text" name="meta_keywords" class="form-control" placeholder="keyword 1, keyword 2, keyword 3">
                </div>
                <div class="mb-2">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Create &amp; Edit</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash) {
        var btn = document.querySelector('[data-bs-target="' + window.location.hash + '"]');
        if (btn && window.bootstrap) {
            new bootstrap.Tab(btn).show();
        }
    }
});
</script>
