<?php
require_once 'config/database.php';

// Ambil setting sekolah
$setRes = $conn->query("SELECT * FROM settings WHERE id=1");
$setting = $setRes ? $setRes->fetch_assoc() : [];

// Daftar dokumen akreditasi
$documents = [
    [
        'file'        => 'akreditasi-2026-2031.pdf',
        'periode'     => '2026 â€” 2031',
        'tahun_awal'  => 2026,
        'peringkat'   => null,
        'nomor'       => null,
        'ditetapkan'  => null,
        'berlaku'     => '2031',
        'status'      => 'Berlaku',
        'catatan'     => 'Sertifikat akreditasi periode 2026 â€” 2031 sebagai dokumen akreditasi terbaru sekolah.',
    ],
    [
        'file'        => 'akreditasi-2021-2026.pdf',
        'periode'     => '2021 â€” 2026',
        'tahun_awal'  => 2021,
        'peringkat'   => 'A (Unggul)',
        'nomor'       => '1347/BAN-SM/SK/2021',
        'ditetapkan'  => '8 Desember 2021',
        'berlaku'     => '31 Desember 2026',
        'status'      => 'Arsip',
        'catatan'     => 'Dokumen akreditasi periode sebelumnya, disimpan sebagai arsip sekolah.',
    ],
    [
        'file'        => 'akreditasi-2016-2021.pdf',
        'periode'     => '2016 â€” 2021',
        'tahun_awal'  => 2016,
        'peringkat'   => null,
        'nomor'       => null,
        'ditetapkan'  => null,
        'berlaku'     => '2021',
        'status'      => 'Arsip',
        'catatan'     => 'Dokumen akreditasi periode sebelumnya, disimpan sebagai arsip sekolah.',
    ],
    [
        'file'        => 'akreditasi-2010-2016.pdf',
        'periode'     => '2010 â€” 2016',
        'tahun_awal'  => 2010,
        'peringkat'   => null,
        'nomor'       => null,
        'ditetapkan'  => null,
        'berlaku'     => '2016',
        'status'      => 'Arsip',
        'catatan'     => 'Dokumen akreditasi periode sebelumnya, disimpan sebagai arsip sekolah.',
    ],
    [
        'file'        => 'akreditasi-2007-2010.pdf',
        'periode'     => '2007 â€” 2010',
        'tahun_awal'  => 2007,
        'peringkat'   => null,
        'nomor'       => null,
        'ditetapkan'  => null,
        'berlaku'     => '2010',
        'status'      => 'Arsip',
        'catatan'     => 'Dokumen akreditasi tertua dalam arsip digital sekolah.',
    ],
];

$baseDir = __DIR__ . '/uploads/akreditasi/';
foreach ($documents as $i => $doc) {
    $path = $baseDir . $doc['file'];
    $documents[$i]['ada'] = is_file($path);
    $documents[$i]['ukuran'] = $documents[$i]['ada'] ? filesize($path) : null;
}

$totalDocs = count(array_filter($documents, fn($d) => $d['ada']));

function formatUkuran(?int $bytes): string
{
    if ($bytes === null) {
        return 'â€”';
    }
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
    }
    return number_format($bytes / 1024, 0, ',', '.') . ' KB';
}

$siteName = $setting['site_name'] ?? 'SMA Negeri 1 Sumber';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Akreditasi - <?= htmlspecialchars($siteName) ?></title>
    <meta name="description" content="Arsip dokumen akreditasi <?= htmlspecialchars($siteName) ?> dari periode 2007 hingga 2031. Tersedia dalam format PDF dan dapat diunduh.">
    <?php if(!empty($setting['seo_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($setting['seo_keywords']) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="uploads/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=1.1">
    <link rel="stylesheet" href="css/akreditasi.css?v=1.0">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px; text-align: left; flex: 1;">
                <?php if(!empty($setting['logo']) && file_exists("uploads/" . $setting['logo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($setting['logo']) ?>" alt="Logo" loading="lazy" style="height: 40px; width: auto; object-fit: contain;">
                <?php endif; ?>
                <div style="display: flex; flex-direction: column; line-height: 1.1;">
                    <span style="font-size: 1.2rem; font-weight: 800; white-space: nowrap;"><?= htmlspecialchars($siteName) ?></span>
                    <span style="font-size: 0.6rem; font-weight: 400; color: #94a3b8; white-space: nowrap;"><?= htmlspecialchars($setting['site_subtitle'] ?? '') ?></span>
                </div>
            </a>

            <div class="mobile-header-extras" style="display: none; gap: 10px; align-items: center;">
                <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone'] ?? '') ?>" style="color: white; background: #22c55e; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;" title="Contact Person">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.061 3.972L0 16l4.14-1.086A7.98 7.98 0 0 0 7.994 14.5c4.366 0 7.99-3.557 7.994-7.926a7.86 7.86 0 0 0-2.387-5.248zM7.994 13.255a6.62 6.62 0 0 1-3.371-.92l-.24-.143-2.513.658.67-2.457-.156-.248a6.622 6.622 0 0 1-1.034-3.52c.002-3.649 2.987-6.632 6.64-6.632a6.62 6.62 0 0 1 4.67 1.944 6.613 6.613 0 0 1 1.969 4.675c-.004 3.65-2.988 6.633-6.64 6.633z"/>
                    </svg>
                </a>
            </div>

            <nav>
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <a href="index.php">Beranda</a>
                    <a href="guru.php">Profil Guru</a>
                    <a href="kegiatan.php">Kegiatan</a>
                    <a href="akreditasi.php" class="active">Akreditasi</a>
                    <?php
                    try {
                        $menuRes = $conn->query("SELECT title, slug FROM pages WHERE show_in_menu = 1 ORDER BY id ASC");
                    } catch (Throwable $e) {
                        $menuRes = false;
                    }
                    if($menuRes && $menuRes->num_rows > 0) {
                        while($m = $menuRes->fetch_assoc()) {
                            echo '<a href="page.php?slug='.urlencode($m['slug']).'">'.htmlspecialchars($m['title']).'</a>';
                        }
                    }
                    ?>
                </div>
                <div class="nav-contact">
                    <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone'] ?? '') ?>" class="contact-link wa-badge" target="_blank" title="Chat WhatsApp">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M12.166 8.94c-.524-.232-1.864-.92-2.111-1.012-.247-.092-.426-.138-.606.138-.18.276-.693.874-.847 1.058-.155.183-.31.206-.834-.025-1.147-.573-2.019-1.339-2.74-2.592-.183-.313-.025-.483.13-.637.14-.139.31-.362.466-.544.155-.182.206-.31.31-.516.104-.206.052-.387-.026-.544-.078-.157-.606-1.459-.83-2-.22-.524-.442-.452-.606-.46L5.34 1.5c-.18 0-.473.068-.72.338-.247.27-1.002.978-1.002 2.39 0 1.41 1.026 2.775 1.17 2.96 1.156 1.554 2.168 2.302 3.513 2.87.82.35 1.458.558 1.956.716.824.262 1.572.225 2.165.137.66-.1 1.864-.761 2.127-1.46.264-.7.264-1.3.186-1.46-.078-.158-.283-.251-.807-.483z"/>
                        </svg>
                        <span><?= htmlspecialchars($setting['phone'] ?? '') ?></span>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="akre-page">
        <div class="akre-wrap">

            <nav class="akre-crumb" aria-label="Breadcrumb">
                <a href="index.php">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Data Akreditasi</span>
            </nav>

            <div class="akre-intro">
                <div class="akre-intro-main">
                    <p class="akre-eyebrow">Arsip Dokumen Resmi</p>
                    <h1>Data Akreditasi Sekolah</h1>
                    <p class="akre-lede">
                        Kumpulan sertifikat akreditasi <?= htmlspecialchars($siteName) ?> yang diterbitkan oleh
                        Badan Akreditasi Nasional Sekolah/Madrasah. Seluruh dokumen tersedia dalam bentuk PDF asli
                        dan dapat diunduh untuk keperluan verifikasi maupun arsip.
                    </p>
                </div>

                <dl class="akre-facts">
                    <div>
                        <dt>Jumlah dokumen</dt>
                        <dd><?= $totalDocs ?> berkas PDF</dd>
                    </div>
                    <div>
                        <dt>Rentang periode</dt>
                        <dd>2007 &ndash; 2031</dd>
                    </div>
                    <div>
                        <dt>Status terkini</dt>
                        <dd>Terakreditasi A (Unggul)</dd>
                    </div>
                </dl>
            </div>

            <section class="akre-list" aria-labelledby="akre-list-title">
                <div class="akre-list-head">
                    <h2 id="akre-list-title">Daftar Dokumen</h2>
                    <p>Diurutkan dari periode terbaru.</p>
                </div>

                <?php if ($totalDocs === 0): ?>
                    <div class="akre-empty">
                        <h3>Dokumen belum tersedia</h3>
                        <p>Berkas akreditasi sedang dalam proses pengunggahan. Silakan periksa kembali nanti.</p>
                    </div>
                <?php else: ?>
                    <ol class="akre-rows">
                        <?php foreach ($documents as $doc): ?>
                            <?php if (!$doc['ada']) { continue; } ?>
                            <?php $href = 'uploads/akreditasi/' . $doc['file']; ?>
                            <li class="akre-row">
                                <div class="akre-row-period">
                                    <span class="akre-period"><?= htmlspecialchars($doc['periode']) ?></span>
                                    <span class="akre-tag<?= $doc['status'] === 'Berlaku' ? ' akre-tag-live' : '' ?>"><?= htmlspecialchars($doc['status']) ?></span>
                                </div>

                                <div class="akre-row-body">
                                    <h3>Sertifikat Akreditasi <?= htmlspecialchars($doc['periode']) ?></h3>
                                    <p class="akre-desc"><?= htmlspecialchars($doc['catatan']) ?></p>

                                    <dl class="akre-meta">
                                        <?php if ($doc['peringkat']): ?>
                                        <div>
                                            <dt>Peringkat</dt>
                                            <dd><?= htmlspecialchars($doc['peringkat']) ?></dd>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($doc['nomor']): ?>
                                        <div>
                                            <dt>Nomor SK</dt>
                                            <dd><?= htmlspecialchars($doc['nomor']) ?></dd>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($doc['ditetapkan']): ?>
                                        <div>
                                            <dt>Ditetapkan</dt>
                                            <dd><?= htmlspecialchars($doc['ditetapkan']) ?></dd>
                                        </div>
                                        <?php endif; ?>
                                        <div>
                                            <dt>Berlaku s.d.</dt>
                                            <dd><?= htmlspecialchars($doc['berlaku']) ?></dd>
                                        </div>
                                        <div>
                                            <dt>Berkas</dt>
                                            <dd>PDF &middot; <?= formatUkuran($doc['ukuran']) ?></dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="akre-row-actions">
                                    <a class="akre-btn akre-btn-primary" href="<?= htmlspecialchars($href) ?>" download>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4.5-4.5M12 15l-4.5-4.5M4 20h16"/>
                                        </svg>
                                        Unduh PDF
                                    </a>
                                    <a class="akre-btn akre-btn-ghost" href="<?= htmlspecialchars($href) ?>" target="_blank" rel="noopener">
                                        Lihat
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>

            <p class="akre-note">
                Dokumen bersumber dari Badan Akreditasi Nasional Sekolah/Madrasah. Apabila menemukan perbedaan data,
                silakan hubungi bagian Tata Usaha sekolah untuk klarifikasi.
            </p>
        </div>
    </main>

    <?php include_once __DIR__ . '/includes/site_footer.php'; ?>

    <?php include 'includes/mobile_nav.php'; ?>
</body>
</html>
