<?php
/**
 * Footer situs publik (index.php, guru.php, kegiatan.php, akreditasi.php,
 * post.php, page.php, privacy.php, search.php, ...).
 *
 * Variabel opsional:
 * - $setting : array setting situs (site_footer, fb_link, tiktok_link, threads_link, youtube_link)
 * - $footer_class : class tambahan untuk <footer> hasil render
 */

$footerSetting = (isset($setting) && is_array($setting)) ? $setting : [];

$socialLinks = [
    'facebook' => [
        'label' => 'Facebook',
        'url' => $footerSetting['fb_link'] ?? '',
        'path' => 'M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z',
    ],
    'tiktok' => [
        'label' => 'TikTok',
        'url' => $footerSetting['tiktok_link'] ?? '',
        'path' => 'M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z',
    ],
    'threads' => [
        'label' => 'Threads',
        'url' => $footerSetting['threads_link'] ?? '',
        'path' => 'M6.321 6.016c-.27 0-.44.202-.44.496 0 .287.17.499.44.499.271 0 .444-.212.444-.499 0-.294-.173-.496-.444-.496ZM6.325 9.017c-.526 0-.884.356-.884.886 0 .528.358.887.884.887.524 0 .881-.359.881-.887 0-.53-.357-.886-.881-.886Z',
    ],
    'youtube' => [
        'label' => 'YouTube',
        'url' => $footerSetting['youtube_link'] ?? '',
        'path' => 'M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.043-.074 1.957l-.008.104-.022.26-.01.104c-.048.519-.119 1.023-.22 1.402a2.007 2.007 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.367-.102-2.99-.268a2.011 2.011 0 0 1-1.415-1.42c-.101-.38-.172-.883-.22-1.402l-.01-.104-.022-.26-.008-.104C.065 8.952.05 8.091.05 7.904v-.075c0-.188.015-1.049.08-1.963l.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.007 2.007 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A99.788 99.788 0 0 1 7.858 2h.193zM6.4 5.209v4.818l4.157-2.408L6.4 5.209z',
    ],
];

$footerClass = trim('site-footer ' . ($footer_class ?? ''));

$footerCurrentPage = basename($_SERVER['PHP_SELF']);
$footerNavItems = [
    'index.php' => 'Beranda',
    'guru.php' => 'Profil Guru',
    'kegiatan.php' => 'Kegiatan',
    'akreditasi.php' => 'Akreditasi',
];
?>
<footer class="<?= htmlspecialchars($footerClass) ?>">
    <div class="site-footer-inner">
        <div class="site-footer-brand">
            <?php if (!empty($footerSetting['logo']) && file_exists(__DIR__ . '/../uploads/' . $footerSetting['logo'])): ?>
                <img src="uploads/<?= htmlspecialchars($footerSetting['logo']) ?>" alt="<?= htmlspecialchars($footerSetting['site_name'] ?? 'Logo sekolah') ?>" class="site-footer-logo" loading="lazy">
            <?php endif; ?>
            <div>
                <p class="site-footer-name"><?= htmlspecialchars($footerSetting['site_name'] ?? 'Sekolah') ?></p>
                <?php if (!empty($footerSetting['site_subtitle'])): ?>
                    <p class="site-footer-tagline"><?= htmlspecialchars($footerSetting['site_subtitle']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <nav class="site-footer-links" aria-label="Navigasi footer">
            <?php foreach ($footerNavItems as $footerHref => $footerLabel): ?>
                <a href="<?= htmlspecialchars($footerHref) ?>"<?= $footerCurrentPage === $footerHref ? ' class="active"' : '' ?>><?= htmlspecialchars($footerLabel) ?></a>
            <?php endforeach; ?>
            <a href="privacy.php"<?= $footerCurrentPage === 'privacy.php' ? ' class="active"' : '' ?>>Kebijakan Privasi</a>
            <a href="search.php">Cari</a>
        </nav>

        <?php if (array_filter(array_column($socialLinks, 'url'))): ?>
            <div class="site-footer-social" aria-label="Media sosial sekolah">
                <?php foreach ($socialLinks as $socialLink): ?>
                    <?php if (empty($socialLink['url'])) continue; ?>
                    <a href="<?= htmlspecialchars($socialLink['url']) ?>" target="_blank" rel="noopener noreferrer" title="<?= htmlspecialchars($socialLink['label']) ?>" aria-label="<?= htmlspecialchars($socialLink['label']) ?>">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="<?= $socialLink['path'] ?>"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="site-footer-bottom">
        <p><?= $footerSetting['site_footer'] ?? ('&copy; ' . date('Y') . ' ' . htmlspecialchars($footerSetting['site_name'] ?? 'Sekolah') . '. All rights reserved.') ?></p>
    </div>
</footer>
