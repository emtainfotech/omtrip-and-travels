<?php
/**
 * Admin SEO Page Editor — Live SERP Preview, Focus Keywords & Editable SEO Content.
 */
$pk = $page['page_key'] ?? '';
$kwSuggestions = [
    'Force Urbania 16+1 Indore',
    'Force Urbania Maharaja Indore',
    '14+1 Tempo Traveller Indore',
    '17+1 Tempo Traveller Indore',
    '25+1 Tempo Traveller Indore',
    'Indore to Ujjain Mahakal taxi',
    'Khatu Shyam Ji tour from Indore',
    'Sanwaliya Seth darshan cab',
    'Indore Airport transfer cab',
    'OM Trip and Travels Indore',
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <a href="/admin/seo" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to SEO Dashboard</a>
        <h2 class="h4 fw-bold mb-0 mt-1"><?= htmlspecialchars($pageTitle) ?></h2>
    </div>
    <a href="<?= $pk === 'home' ? '/' : '/' . htmlspecialchars($pk) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-box-arrow-up-right me-1"></i>View Live Page
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card card">
            <div class="card-header">
                <span><i class="bi bi-search text-primary me-2"></i>Meta Tags, Focus Keywords &amp; Page SEO Content</span>
            </div>
            <div class="card-body p-4">
                <form action="/admin/seo/<?= htmlspecialchars($pk) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label mb-1">Meta Title * <small class="text-muted">(Ideal: 45&ndash;60 chars)</small></label>
                            <small id="titleCountBadge" class="badge bg-light text-dark border">0 / 60</small>
                        </div>
                        <input type="text" name="title" id="seoTitleInput" class="form-control" required value="<?= htmlspecialchars($page['title'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label mb-1">Meta Description * <small class="text-muted">(Ideal: 120&ndash;160 chars)</small></label>
                            <small id="descCountBadge" class="badge bg-light text-dark border">0 / 160</small>
                        </div>
                        <textarea name="meta_description" id="seoDescInput" class="form-control" rows="3" required><?= htmlspecialchars($page['meta_description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label mb-1">Focus &amp; Meta Keywords <small class="text-muted">(comma-separated)</small></label>
                        <textarea name="meta_keywords" id="seoKwInput" class="form-control" rows="2" placeholder="Force Urbania Indore, Tempo Traveller on rent Indore, ..."><?= htmlspecialchars($page['meta_keywords'] ?? '') ?></textarea>
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Quick-add popular local keywords:</small>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($kwSuggestions as $kw): ?>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small seo-kw-chip" data-kw="<?= htmlspecialchars($kw) ?>">+ <?= htmlspecialchars($kw) ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Canonical URL</label>
                            <input type="url" name="canonical" id="seoCanonicalInput" class="form-control" value="<?= htmlspecialchars($page['canonical'] ?? '') ?>" placeholder="https://omtripandtravels.com/fleet">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Search Robots</label>
                            <select name="robots" class="form-select">
                                <?php $curRob = $page['robots'] ?? 'index, follow'; ?>
                                <option value="index, follow" <?= $curRob === 'index, follow' ? 'selected' : '' ?>>index, follow (Default)</option>
                                <option value="index, follow, max-image-preview:large, max-snippet:-1" <?= $curRob === 'index, follow, max-image-preview:large, max-snippet:-1' ? 'selected' : '' ?>>index, follow + rich snippets</option>
                                <option value="noindex, follow" <?= $curRob === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                <option value="noindex, nofollow" <?= $curRob === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-file-richtext me-1"></i>Editable On-Page SEO Content Block (Optional)</h6>
                    <div class="mb-3">
                        <label class="form-label">Section Heading (shown above footer when content below is filled)</label>
                        <input type="text" name="page_heading" class="form-control" value="<?= htmlspecialchars($page['page_heading'] ?? '') ?>" placeholder="e.g. Force Urbania &amp; Tempo Traveller Hire Guide in Indore">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">SEO Content Copy (HTML or plain paragraphs)</label>
                        <textarea name="seo_content" class="form-control" rows="5" placeholder="Write keyword-rich travel copy, route highlights, pickup areas, or fare overview to display on this page..."><?= htmlspecialchars($page['seo_content'] ?? '') ?></textarea>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-share me-1"></i>Social Media (Open Graph) &amp; Structured Schema</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">OG Title</label>
                            <input type="text" name="og_title" class="form-control" value="<?= htmlspecialchars($page['og_title'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">OG Description</label>
                            <input type="text" name="og_description" class="form-control" value="<?= htmlspecialchars($page['og_description'] ?? '') ?>">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">OG Image URL (1200x630 recommended)</label>
                            <input type="text" name="og_image" class="form-control" value="<?= htmlspecialchars($page['og_image'] ?? '') ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Or Upload New OG Image</label>
                            <input type="file" name="og_image_file" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Custom JSON-LD Schema (optional)</label>
                        <textarea name="schema_json" id="schemaJsonInput" class="form-control font-monospace small" rows="5" placeholder='{"@context": "https://schema.org", ...}'><?= htmlspecialchars($page['schema_json'] ?? '') ?></textarea>
                        <div id="schemaValidateMsg" class="small mt-1 text-muted"></div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Save SEO Settings &amp; Content
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDEBAR: LIVE GOOGLE SERP PREVIEW -->
    <div class="col-lg-4">
        <div class="admin-card card p-4 sticky-top" style="top: 84px;">
            <h6 class="fw-bold mb-3"><i class="bi bi-google text-primary me-2"></i>Live Google Search Preview</h6>
            <div class="p-3 rounded border bg-white">
                <div class="text-success small text-truncate mb-1" id="serpUrl"><?= htmlspecialchars($page['canonical'] ?? ('https://omtripandtravels.com/' . ($pk === 'home' ? '' : $pk))) ?></div>
                <div class="h6 fw-semibold mb-1" style="color:#1a0dab; line-height:1.3;" id="serpTitle"><?= htmlspecialchars($page['title'] ?? '') ?></div>
                <div class="small text-secondary" style="line-height:1.45;" id="serpDesc"><?= htmlspecialchars($page['meta_description'] ?? '') ?></div>
            </div>

            <div class="mt-3 p-3 rounded bg-light border small">
                <div class="fw-bold mb-2">SEO Checklist</div>
                <div class="d-flex justify-content-between mb-1"><span>Meta Title (30&ndash;65 chars)</span><span id="chkTitle" class="fw-bold">&mdash;</span></div>
                <div class="d-flex justify-content-between mb-1"><span>Meta Desc (100&ndash;165 chars)</span><span id="chkDesc" class="fw-bold">&mdash;</span></div>
                <div class="d-flex justify-content-between"><span>Focus Keywords Set</span><span id="chkKw" class="fw-bold">&mdash;</span></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var titleEl = document.getElementById('seoTitleInput');
    var descEl  = document.getElementById('seoDescInput');
    var kwEl    = document.getElementById('seoKwInput');
    var canEl   = document.getElementById('seoCanonicalInput');
    var schEl   = document.getElementById('schemaJsonInput');

    function updatePreview() {
        var t = (titleEl.value || '').trim();
        var d = (descEl.value || '').trim();
        var k = (kwEl.value || '').trim();
        document.getElementById('serpTitle').textContent = t || 'Meta Title Preview';
        document.getElementById('serpDesc').textContent  = d || 'Meta description snippet preview will appear here...';
        if (canEl.value.trim()) {
            document.getElementById('serpUrl').textContent = canEl.value.trim();
        }
        var tb = document.getElementById('titleCountBadge');
        tb.textContent = t.length + ' / 60';
        tb.className = 'badge ' + (t.length >= 30 && t.length <= 65 ? 'bg-success' : 'bg-warning text-dark');

        var db = document.getElementById('descCountBadge');
        db.textContent = d.length + ' / 160';
        db.className = 'badge ' + (d.length >= 100 && d.length <= 165 ? 'bg-success' : 'bg-warning text-dark');

        document.getElementById('chkTitle').textContent = (t.length >= 30 && t.length <= 65) ? 'PASS' : 'Check (' + t.length + ')';
        document.getElementById('chkDesc').textContent  = (d.length >= 100 && d.length <= 165) ? 'PASS' : 'Check (' + d.length + ')';
        document.getElementById('chkKw').textContent    = k.length > 0 ? 'PASS' : 'Empty';
    }

    [titleEl, descEl, kwEl, canEl].forEach(function (el) { el.addEventListener('input', updatePreview); });
    document.querySelectorAll('.seo-kw-chip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var word = this.getAttribute('data-kw');
            var cur = (kwEl.value || '').split(',').map(function (s) { return s.trim(); }).filter(Boolean);
            if (cur.indexOf(word) === -1) {
                cur.push(word);
                kwEl.value = cur.join(', ');
                updatePreview();
            }
        });
    });

    if (schEl) {
        schEl.addEventListener('input', function () {
            var msg = document.getElementById('schemaValidateMsg');
            var txt = schEl.value.trim();
            if (!txt) { msg.textContent = ''; return; }
            try { JSON.parse(txt); msg.textContent = 'Valid JSON-LD syntax.'; msg.className = 'small mt-1 text-success'; }
            catch (e) { msg.textContent = 'Invalid JSON: ' + e.message; msg.className = 'small mt-1 text-danger'; }
        });
    }
    updatePreview();
});
</script>
