<?php
session_start();
$page_title = "Beranda";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Gerakan Pramuka UIN Sunan Gunung Djati Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800;900&family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h1 class="hero-title">Selamat Datang di<br>Gerakan Pramuka UIN Sunan Gunung Djati Bandung</h1>
                        <div class="hero-video">
                            <div class="video-thumbnail">
                                <img src="assets/images/video-thumbnail.png" alt="Video Thumbnail">
                                <button class="play-button">
                                    <svg width="51" height="52" viewBox="0 0 51 52" fill="none">
                                        <path d="M25.5 0L51 26L25.5 52L0 26L25.5 0Z" fill="currentColor"/>
                                    </svg>
                                </button>
                                <span class="video-label">WATCH OUR PROFILE</span>
                            </div>
                        </div>
                    </div>
                    <div class="hero-image">
                        <img src="assets/images/hero-image.png" alt="Pramuka Hero">
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Units Section -->
        <section class="units-section">
            <div class="container">
                <h2 class="section-title">Unit Gerakan Pramuka<br>UIN Sunan Gunung Djati Bandung</h2>
                <p class="section-description">
                    Bergabunglah dengan berbagai unit kegiatan untuk mengembangkan minat dan bakat Anda serta berkontribusi dalam membangun generasi pemimpin masa depan.
                </p>
                
                <div class="units-grid">
                    <div class="unit-card">
                        <div class="unit-avatar unit-protokol">
                            <img src="assets/images/unit-protokol.png" alt="Unit Protokol">
                        </div>
                        <h3 class="unit-name">Unit Protokol</h3>
                        <a href="detail.php?unit=protokol" class="btn-primary">Lihat Detail</a>
                    </div>
                    
                    <div class="unit-card">
                        <div class="unit-avatar unit-perskom">
                            <img src="assets/images/unit-perskom.png" alt="Unit Perskom">
                        </div>
                        <h3 class="unit-name">Unit Perskom</h3>
                        <a href="detail.php?unit=perskom" class="btn-primary">Lihat Detail</a>
                    </div>
                    
                    <div class="unit-card">
                        <div class="unit-avatar unit-liska">
                            <img src="assets/images/unit-liska.png" alt="Unit Liska">
                        </div>
                        <h3 class="unit-name">Unit Liska</h3>
                        <a href="detail.php?unit=liska" class="btn-primary">Lihat Detail</a>
                    </div>
                </div>
                
                <div class="units-coming-soon">
                    <div class="coming-soon-card">
                        <div class="coming-soon-image">
                            <img src="assets/images/coming-soon-1.png" alt="Coming Soon">
                        </div>
                        <div class="coming-soon-content">
                            <p class="coming-soon-label">COMING SOON</p>
                            <a href="#" class="btn-primary">Daftar sekarang</a>
                        </div>
                    </div>
                    
                    <div class="coming-soon-card">
                        <div class="coming-soon-image">
                            <img src="assets/images/coming-soon-2.png" alt="Coming Soon">
                        </div>
                        <div class="coming-soon-content">
                            <p class="coming-soon-label coming-soon-active">COMING SOON</p>
                            <a href="#" class="btn-primary">Daftar sekarang</a>
                        </div>
                    </div>
                </div>
                
                <div class="view-more">
                    <a href="documentation.php" class="btn-primary">Lihat Unit Lainnya</a>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>

