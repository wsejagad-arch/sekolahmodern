<?php
require_once 'config/database.php';
$result = $conn->query("SELECT * FROM posts WHERE created_at <= NOW() ORDER BY created_at DESC LIMIT 5");

// Ambil setting sekolah
$setRes = $conn->query("SELECT * FROM settings WHERE id=1");
$setting = $setRes->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - <?= htmlspecialchars($setting['site_name']) ?></title>
    <?php if(!empty($setting['seo_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($setting['seo_keywords']) ?>">
    <?php endif; ?>
    <?php if(!empty($setting['seo_description'])): ?>
    <meta name="description" content="<?= htmlspecialchars($setting['seo_description']) ?>">
    <?php endif; ?>
    <link rel="icon" type="image/png" href="uploads/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=1.4">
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
                    <a href="index.php" class="active">Beranda</a>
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
            <div id="berita" class="latest-posts" style="margin-bottom: 4rem;">
                <h2 class="section-title" style="font-size: 2rem; margin-bottom: 1.5rem; text-align: left;">Postingan Terbaru</h2>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <article class="post-card" style="margin-bottom: 2rem;">
                            <?php 
                            $image_src = '';
                            if(!empty($row['image'])) {
                                if(filter_var($row['image'], FILTER_VALIDATE_URL)) {
                                    $image_src = $row['image'];
                                } elseif(file_exists("uploads/posts/" . $row['image'])) {
                                    $image_src = "uploads/posts/" . $row['image'];
                                } elseif(file_exists("uploads/" . $row['image'])) {
                                    $image_src = "uploads/" . $row['image'];
                                }
                            }
                            
                            // Jika tidak ada image di kolom image, coba cari dari content (regex img tag)
                            if(empty($image_src)) {
                                preg_match('/<img.+src=[\'"]([^\'"]+)[\'"]/', $row['content'], $matches);
                                if(isset($matches[1])) {
                                    $image_src = $matches[1];
                                }
                            }
                            ?>

                            <?php if(!empty($image_src)): ?>
                                <img src="<?= $image_src ?>" alt="<?= htmlspecialchars($row['title']) ?>" loading="lazy" class="post-image">
                            <?php else: ?>
                                <div class="post-image" style="background: #e2e8f0; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size: 1.2rem; font-weight: 600;">
                                    Gambar tidak tersedia
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <span class="post-date"><?= date('d F Y, H:i', strtotime($row['created_at'])) ?></span>
                                <h2 class="post-title"><?= htmlspecialchars($row['title']) ?></h2>
                                <p class="post-excerpt"><?= nl2br(htmlspecialchars(mb_substr(html_entity_decode(strip_tags($row['content']), ENT_QUOTES, 'UTF-8'), 0, 200, 'UTF-8'))) ?>...</p>
                                <a href="post.php?id=<?= $row['id'] ?>" class="btn">Baca Selengkapnya</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="post-card" style="padding: 3rem; text-align: center; margin-bottom: 2rem;">
                        <h2 class="post-title">Belum ada informasi.</h2>
                        <p class="post-excerpt">Informasi terbaru akan segera diperbarui oleh admin.</p>
                    </div>
                <?php endif; ?>
            </div>


        </main>

        <aside class="sidebar">
            <!-- Widget Pengumuman -->
            <div class="post-card" style="padding: 1.5rem; margin-bottom: 2rem; border-top: 4px solid var(--primary);">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 1.5rem;">??</span> Pengumuman Terbaru
                </h3>
                <?php
                $annRes = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3");
                if($annRes && $annRes->num_rows > 0):
                    while($ann = $annRes->fetch_assoc()):
                        $badgeClass = 'badge-' . $ann['type'];
                ?>
                    <div style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600;"><?= date('d M Y', strtotime($ann['created_at'])) ?></span>
                            <span class="badge <?= $badgeClass ?>" style="padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; 
                                <?php 
                                    if($ann['type'] == 'Penting') echo 'background: #fee2e2; color: #ef4444;';
                                    elseif($ann['type'] == 'Kegiatan') echo 'background: #dcfce3; color: #22c55e;';
                                    else echo 'background: #f1f5f9; color: #64748b;';
                                ?>
                            "><?= $ann['type'] ?></span>
                        </div>
                        <h4 style="font-size: 1rem; margin-bottom: 0.5rem; color: var(--text-main); line-height: 1.4;"><?= htmlspecialchars($ann['title']) ?></h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.5;"><?= nl2br(htmlspecialchars($ann['content'])) ?></p>
                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                    <p style="font-size: 0.9rem; color: var(--text-muted); text-align: center;">Belum ada pengumuman.</p>
                <?php endif; ?>
            </div>

            <div class="ad-space" style="padding: 0; background: #f8fafc; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 600px;">
                <?php if(!empty($setting['ads_code'])): ?>
                    <?= $setting['ads_code'] ?>
                <?php else: ?>
                    <div style="width: 100%; height: 600px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 2rem;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">??</div>
                        <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: white;"><?= htmlspecialchars($setting['ppdb_title']) ?></h3>
                        <p style="font-size: 0.9rem; opacity: 0.9; margin-bottom: 2rem;"><?= nl2br(htmlspecialchars($setting['ppdb_subtitle'])) ?></p>
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $setting['phone']) ?>" class="btn" style="background: white; color: #2563eb;"><?= htmlspecialchars($setting['ppdb_btn_text']) ?></a>
                        <div style="margin-top: auto; font-size: 0.7rem; opacity: 0.5;">Space Google Ads 300x600</div>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>

    <!-- Section Pengaduan -->
    <section id="formPengaduan" style="background: #f1f5f9; padding: 5rem 2rem; border-top: 1px solid var(--border); scroll-margin-top: 90px;">
        <div class="nav-container" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 4rem; align-items: center;">
            <div>
                <div style="display: inline-block; padding: 0.5rem 1rem; background: rgba(37,99,235,0.1); color: var(--primary); border-radius: 20px; font-size: 0.85rem; font-weight: 700; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px;">Layanan Suara Masyarakat</div>
                <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem; font-weight: 800; line-height: 1.2;">Layanan Pengaduan Online</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.7; margin-bottom: 2rem;">
                    Kami berkomitmen untuk terus meningkatkan kualitas pelayanan. Jika Anda memiliki keluhan, saran, atau masukan, silakan sampaikan melalui formulir ini. Pesan Anda akan langsung terkirim ke WhatsApp resmi sekolah.
                </p>
                <div style="display: flex; gap: 1.5rem;">
                    <div style="flex: 1; background: white; padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">??</div>
                        <div style="font-weight: 800; font-size: 1rem;">WhatsApp Hotlink</div>
                        <div style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($setting['phone']) ?></div>
                    </div>
                    <div style="flex: 1; background: white; padding: 1.5rem; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 1.5rem; margin-bottom: 0.5rem;">??</div>
                        <div style="font-weight: 800; font-size: 1rem;">Waktu Respon</div>
                        <div style="color: var(--text-muted); font-size: 0.9rem;">Senin - Jumat (07:00 - 15:00)</div>
                    </div>
                </div>
            </div>
            <div style="background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); border: 1px solid var(--border);">
                <form id="pengaduanForm">
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label style="font-weight: 700; margin-bottom: 0.5rem; display: block;">Nama Lengkap / Wali Murid</label>
                        <input type="text" id="pengaduan_nama" class="form-control" placeholder="Masukkan nama Anda" required style="background: #f8fafc;">
                    </div>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label style="font-weight: 700; margin-bottom: 0.5rem; display: block;">Status / Hubungan</label>
                        <select id="pengaduan_status" class="form-control" style="background: #f8fafc;">
                            <option value="Siswa">Siswa</option>
                            <option value="Orang Tua / Wali">Orang Tua / Wali</option>
                            <option value="Alumni">Alumni</option>
                            <option value="Masyarakat Umum">Masyarakat Umum</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label style="font-weight: 700; margin-bottom: 0.5rem; display: block;">Isi Pengaduan / Pesan</label>
                        <textarea id="pengaduan_pesan" class="form-control" rows="4" placeholder="Tuliskan pengaduan atau masukan Anda di sini..." required style="background: #f8fafc;"></textarea>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; padding: 1rem; border-radius: 12px; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M12.166 8.94c-.524-.232-1.864-.92-2.111-1.012-.247-.092-.426-.138-.606.138-.18.276-.693.874-.847 1.058-.155.183-.31.206-.834-.025-1.147-.573-2.019-1.339-2.74-2.592-.183-.313-.025-.483.13-.637.14-.139.31-.362.466-.544.155-.182.206-.31.31-.516.104-.206.052-.387-.026-.544-.078-.157-.606-1.459-.83-2-.22-.524-.442-.452-.606-.46L5.34 1.5c-.18 0-.473.068-.72.338-.247.27-1.002.978-1.002 2.39 0 1.41 1.026 2.775 1.17 2.96 1.156 1.554 2.168 2.302 3.513 2.87.82.35 1.458.558 1.956.716.824.262 1.572.225 2.165.137.66-.1 1.864-.761 2.127-1.46.264-.7.264-1.3.186-1.46-.078-.158-.283-.251-.807-.483z"/>
                        </svg>
                        Kirim via WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('pengaduanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nama = document.getElementById('pengaduan_nama').value;
            const status = document.getElementById('pengaduan_status').value;
            const pesan = document.getElementById('pengaduan_pesan').value;
            const phone = "<?= preg_replace('/\D/', '', $setting['phone']) ?>";
            
            const text = `Halo Admin Sekolah,\n\nSaya ingin menyampaikan pengaduan/masukan:\n\n*Nama:* ${nama}\n*Status:* ${status}\n*Pesan:* ${pesan}\n\nTerima kasih.`;
            const encodedText = encodeURIComponent(text);
            
            window.open(`https://wa.me/${phone}?text=${encodedText}`, '_blank');
        });
    </script>


    <?php include_once __DIR__ . '/includes/site_footer.php'; ?>
    <?php include 'includes/mobile_nav.php'; ?>
</body>
</html>
