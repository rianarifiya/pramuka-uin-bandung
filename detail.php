<?php
session_start();
$page_title = "Detail Unit";
$unit = isset($_GET['unit']) ? $_GET['unit'] : 'protokol';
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
    <link rel="stylesheet" href="assets/css/detail.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <main class="detail-main">
        <div class="detail-container">
            <!-- Unit Info Section -->
            <section class="unit-info-section">
                <div class="unit-header">
                    <div class="unit-logo">
                        <img src="assets/images/unit-<?php echo $unit; ?>-logo.png" alt="Unit Logo">
                    </div>
                    <div class="unit-header-text">
                        <h2 class="unit-question">UNIT PROTOKOL ITU APA SI?</h2>
                        <p class="unit-description">
                            Unit Korps Protokol merupakan unit kegiatan yang mewadahi minat Mahasiswa dalam bidang Keprotokolan, pembinaan karakter dan kepribadian serta pengembangan kepemimpinan dilingkungan UIN Sunan Gunung Djati Bandung.
                        </p>
                    </div>
                </div>
            </section>
            
            <!-- Vision & Mission Section -->
            <section class="vision-mission-section">
                <h2 class="section-title">VISI & MISI</h2>
                <div class="vision-mission-content">
                    <p class="vision-mission-text">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
                        Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                        Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                </div>
            </section>
            
            <!-- Gallery/Carousel Section -->
            <section class="gallery-section">
                <div class="gallery-container">
                    <div class="gallery-label">KAROUSEL</div>
                    <div class="gallery-images">
                        <img src="assets/images/gallery-placeholder.jpg" alt="Gallery Image 1">
                        <img src="assets/images/gallery-placeholder.jpg" alt="Gallery Image 2">
                        <img src="assets/images/gallery-placeholder.jpg" alt="Gallery Image 3">
                    </div>
                    <button class="gallery-arrow">
                        <svg width="73" height="71" viewBox="0 0 73 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36.5 0L73 35.5L36.5 71L0 35.5L36.5 0Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </section>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>

