<?php
require_once 'config/database.php';

if(!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if(!$post) {
    header('Location: index.php');
    exit;
}

// Ambil setting sekolah
$setRes = $conn->query("SELECT * FROM settings WHERE id=1");
$setting = $setRes->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title'] ?? '') ?> - <?= htmlspecialchars($setting['site_name'] ?? '') ?></title>
    <?php if(!empty($setting['seo_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($setting['seo_keywords']) ?>">
    <?php endif; ?>
    <?php if(!empty($setting['seo_description'])): ?>
    <meta name="description" content="<?= htmlspecialchars($setting['seo_description']) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="uploads/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=1.2">
    <link rel="stylesheet" href="css/footer-fix.css?v=1.0">
    <style>
        .post-detail-container {
            max-width: 800px;
            margin: 4rem auto;
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .post-detail-header {
            margin-bottom: 2rem;
        }
        .post-detail-title {
            font-size: 2.5rem;
            color: #0f172a;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        .post-detail-meta {
            color: #64748b;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .post-detail-image {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        .post-detail-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #334155;
        }
        .post-detail-content p {
            margin-bottom: 1.5rem;
        }
        .post-detail-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 2rem;
            transition: all 0.2s;
        }
        .back-btn:hover {
            transform: translateX(-5px);
        }
    </style>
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
                    <a href="kegiatan.php">Kegiatan</a>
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
            </nav>
        </div>
    </header>

    <div class="container" style="display: block;">
        <div class="post-detail-container">
            <a href="index.php" class="back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Kembali ke Beranda
            </a>

            <div class="post-detail-header">
                <div class="post-detail-meta">
                    <?php
                    $timestamp = strtotime($post['created_at']);
                    $date_str = ($timestamp !== false && $timestamp > 0) ? date('d F Y', $timestamp) : 'Baru saja';
                    ?>
                    <span>ðŸ“… <?= $date_str ?></span>
                    <span>âœï¸ Oleh Admin</span>
                </div>
                <h1 class="post-detail-title"><?= htmlspecialchars($post['title'] ?? '') ?></h1>
            </div>

            <?php 
            $image_src = '';
            if(!empty($post['image'])) {
                if(filter_var($post['image'], FILTER_VALIDATE_URL)) {
                    $image_src = $post['image'];
                } elseif(file_exists("uploads/posts/" . $post['image'])) {
                    $image_src = "uploads/posts/" . $post['image'];
                } elseif(file_exists("uploads/" . $post['image'])) {
                    $image_src = "uploads/" . $post['image'];
                }
            }
            if(!empty($image_src)): 
            ?>
                <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($post['title'] ?? '') ?>" loading="lazy" class="post-detail-image">
            <?php endif; ?>

            <div class="post-detail-content">
                <?= $post['content'] // Tampilkan HTML langsung karena ini dari CKEditor/WP ?>
            </div>

            <div class="ad-space" style="margin-top: 3rem; padding: 0; background: #f8fafc; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 200px; border-radius: 12px;">
                <?php if(!empty($setting['ads_code'])): ?>
                    <?= $setting['ads_code'] ?>
                <?php else: ?>
                    <div style="width: 100%; min-height: 200px; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; display: flex; align-items: center; justify-content: space-between; padding: 2rem; gap: 2rem;">
                        <div style="flex: 1;">
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: white;"><?= htmlspecialchars($setting['ppdb_title']) ?></h3>
                            <p style="font-size: 0.9rem; opacity: 0.9;"><?= nl2br(htmlspecialchars($setting['ppdb_subtitle'])) ?></p>
                        </div>
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone']) ?>" class="btn" style="background: white; color: #6366f1; white-space: nowrap;"><?= htmlspecialchars($setting['ppdb_btn_text']) ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include_once __DIR__ . '/includes/site_footer.php'; ?>
    <?php include 'includes/mobile_nav.php'; ?>
</body>
</html>
