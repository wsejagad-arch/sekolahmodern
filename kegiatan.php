<?php
require_once 'config/database.php';
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 5");

// Ambil setting sekolah
$setRes = $conn->query("SELECT * FROM settings WHERE id=1");
$setting = $setRes->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kegiatan - <?= htmlspecialchars($setting['site_name']) ?></title>
    <?php if(!empty($setting['seo_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($setting['seo_keywords']) ?>">
    <?php endif; ?>
    <?php if(!empty($setting['seo_description'])): ?>
    <meta name="description" content="<?= htmlspecialchars($setting['seo_description']) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="uploads/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=1.2">
    <link rel="stylesheet" href="css/footer-fix.css?v=1.0">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo" style="display: flex; align-items: center; gap: 10px; text-align: left; flex: 1;">
                <?php if(!empty($setting['logo']) && file_exists("uploads/" . $setting['logo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($setting['logo']) ?>" alt="Logo" loading="lazy" style="height: 40px; width: auto; object-fit: contain;">
                <?php endif; ?>
                <div style="display: flex; flex-direction: column; line-height: 1.1;">
                    <span style="font-size: 1.2rem; font-weight: 800; white-space: nowrap;"><?= htmlspecialchars($setting['site_name']) ?></span>
                    <span style="font-size: 0.6rem; font-weight: 400; color: #94a3b8; white-space: nowrap;"><?= htmlspecialchars($setting['site_subtitle']) ?></span>
                </div>
            </a>
            
            <div class="mobile-header-extras" style="display: none; gap: 10px; align-items: center;">
                <a href="javascript:void(0)" onclick="toggleSearch()" style="color: white; background: #3b82f6; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;" title="Cari di Situs">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </a>
                <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone']) ?>" style="color: white; background: #22c55e; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;" title="Contact Person">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.061 3.972L0 16l4.14-1.086A7.98 7.98 0 0 0 7.994 14.5c4.366 0 7.99-3.557 7.994-7.926a7.86 7.86 0 0 0-2.387-5.248zM7.994 13.255a6.62 6.62 0 0 1-3.371-.92l-.24-.143-2.513.658.67-2.457-.156-.248a6.622 6.622 0 0 1-1.034-3.52c.002-3.649 2.987-6.632 6.64-6.632a6.62 6.62 0 0 1 4.67 1.944 6.613 6.613 0 0 1 1.969 4.675c-.004 3.65-2.988 6.633-6.64 6.633z"/>
                    </svg>
                </a>
                <a href="https://www.google.com/maps?q=<?= urlencode($setting['address_text']) ?>" target="_blank" style="color: white; background: #ef4444; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;" title="Alamat Sekolah">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                    </svg>
                </a>
            </div>
            <nav>
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    <a href="index.php">Beranda</a>
                    <a href="guru.php">Profil Guru</a>
                    <a href="kegiatan.php" class="active" style="color: white;">Kegiatan</a>
                    <a href="akreditasi.php">Akreditasi</a>
                    <?php 
                    $menuRes = $conn->query("SELECT title, slug FROM pages WHERE show_in_menu = 1 ORDER BY id ASC");
                    if($menuRes && $menuRes->num_rows > 0) {
                        while($m = $menuRes->fetch_assoc()) {
                            echo '<a href="page.php?slug='.$m['slug'].'">'.htmlspecialchars($m['title']).'</a>';
                        }
                    }
                    ?>
                </div>
                <div class="nav-contact">
                    <form action="search.php" method="GET" class="search-form-desktop" style="position: relative; display: flex; align-items: center; margin-right: 0.5rem;">
                        <input type="text" name="q" placeholder="Cari..." style="padding: 0.5rem 1rem 0.5rem 2.2rem; border-radius: 12px; border: 1px solid var(--border); background: #f1f5f9; font-size: 0.85rem; width: 150px; transition: all 0.3s ease;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="var(--text-muted)" viewBox="0 0 16 16" style="position: absolute; left: 0.8rem;">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </form>
                    <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone']) ?>" class="contact-link wa-badge" target="_blank" title="Chat WhatsApp">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M12.166 8.94c-.524-.232-1.864-.92-2.111-1.012-.247-.092-.426-.138-.606.138-.18.276-.693.874-.847 1.058-.155.183-.31.206-.834-.025-1.147-.573-2.019-1.339-2.74-2.592-.183-.313-.025-.483.13-.637.14-.139.31-.362.466-.544.155-.182.206-.31.31-.516.104-.206.052-.387-.026-.544-.078-.157-.606-1.459-.83-2-.22-.524-.442-.452-.606-.46L5.34 1.5c-.18 0-.473.068-.72.338-.247.27-1.002.978-1.002 2.39 0 1.41 1.026 2.775 1.17 2.96 1.156 1.554 2.168 2.302 3.513 2.87.82.35 1.458.558 1.956.716.824.262 1.572.225 2.165.137.66-.1 1.864-.761 2.127-1.46.264-.7.264-1.3.186-1.46-.078-.158-.283-.251-.807-.483z"/>
                        </svg>
                        <span><?= htmlspecialchars($setting['phone']) ?></span>
                    </a>
                    <div class="contact-link" style="cursor: default;" title="Lokasi Sekolah">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                        </svg>
                        <span><?= htmlspecialchars($setting['address_name']) ?></span>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div class="hero" style="background-image: url('uploads/<?= htmlspecialchars($setting['hero_bg']) ?>');">
        <div class="hero-overlay"></div>
        <div class="hero-content nav-container">
            <div class="hero-text">
                <h1><?= htmlspecialchars($setting['hero_title']) ?></h1>
                <p><?= nl2br(htmlspecialchars($setting['hero_subtitle'])) ?></p>
                <a href="#" class="btn btn-light">Profil Sekolah</a>
            </div>
            <div class="hero-image-wrapper">
                <img src="uploads/<?= htmlspecialchars($setting['principal_photo']) ?>" alt="Kepala Sekolah" loading="lazy" class="hero-principal">
                <div class="hero-badge">
                    <strong><?= htmlspecialchars($setting['principal_name']) ?></strong>
                    <span><?= htmlspecialchars($setting['principal_welcome']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <main class="main-content">

            <div id="kegiatan" class="kegiatan-content">
                <div class="section-header" style="margin-bottom: 2rem; text-align: left;">
                    <h2 class="section-title" style="font-size: 2rem;">Kegiatan & Ekstrakurikuler</h2>
                    <p class="section-subtitle" style="margin: 0;">Kembangkan minat dan bakatmu melalui berbagai kegiatan unggulan di SekolahKu.</p>
                </div>
                <div class="kegiatan-grid">
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">ðŸ•ï¸</div>
                        <h3 style="font-size: 1.1rem;">Pramuka</h3>
                        <p style="font-size: 0.9rem;">Membentuk karakter disiplin, mandiri, dan berjiwa kepemimpinan.</p>
                    </div>
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">ðŸš‘</div>
                        <h3 style="font-size: 1.1rem;">PMR (Palang Merah Remaja)</h3>
                        <p style="font-size: 0.9rem;">Melatih keterampilan pertolongan pertama dan kepedulian sosial.</p>
                    </div>
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">ðŸ‡®ðŸ‡©</div>
                        <h3 style="font-size: 1.1rem;">Paskibra</h3>
                        <p style="font-size: 0.9rem;">Menumbuhkan rasa nasionalisme dan kedisiplinan baris-berbaris.</p>
                    </div>
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">âš½</div>
                        <h3 style="font-size: 1.1rem;">Olahraga</h3>
                        <p style="font-size: 0.9rem;">Wadah penyaluran bakat di bidang futsal, basket, voli, dan bulu tangkis.</p>
                    </div>
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">ðŸŽ­</div>
                        <h3 style="font-size: 1.1rem;">Seni & Budaya</h3>
                        <p style="font-size: 0.9rem;">Eksplorasi kreativitas melalui seni tari, musik, dan teater.</p>
                    </div>
                    <div class="kegiatan-card">
                        <div class="kegiatan-icon" style="font-size: 2.5rem; margin-bottom: 1rem; padding: 0.8rem;">ðŸ’»</div>
                        <h3 style="font-size: 1.1rem;">Klub IT</h3>
                        <p style="font-size: 0.9rem;">Mempelajari teknologi masa kini, pemrograman, dan desain grafis.</p>
                    </div>
                </div>
            </div>
        </main>

        <aside class="sidebar">
            <div class="ad-space" style="padding: 0; background: #f8fafc; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 600px;">
                <?php if(!empty($setting['ads_code'])): ?>
                    <?= $setting['ads_code'] ?>
                <?php else: ?>
                    <div style="width: 100%; height: 600px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 2rem;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">ðŸ†</div>
                        <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: white;">Prestasi & Kegiatan</h3>
                        <p style="font-size: 0.9rem; opacity: 0.9; margin-bottom: 2rem;">Siswa kami aktif berprestasi di tingkat Nasional dan Internasional.</p>
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone']) ?>" class="btn" style="background: white; color: #10b981;">Gabung Sekarang</a>
                        <div style="margin-top: auto; font-size: 0.7rem; opacity: 0.5;">Space Google Ads 300x600</div>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>


    <?php include_once __DIR__ . '/includes/site_footer.php'; ?>
    <?php include 'includes/mobile_nav.php'; ?>
</body>
</html>
