<?php
session_start();
$page_title = "Dokumentasi";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Gerakan Pramuka UIN Sunan Gunung Djati Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800;900&family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;700&family=Inter:wght@400;600;700&family=Kulim+Park:wght@275;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/documentation.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <main class="documentation-main">
        <div class="documentation-container">
            <!-- Header Section -->
            <section class="documentation-header">
                <div class="header-content">
                    <div class="header-text">
                        <h1 class="documentation-title">Dokumentasi</h1>
                        <p class="documentation-description">
                            Pada bagian ini, terdapat foto atau video dari kegiatan yang telah diselenggarakan. Sehingga dapat melihat ulang moment tersebut melalui foto atau video yang telah diupload pada website.
                        </p>
                    </div>
                    <div class="header-image">
                        <img src="assets/images/documentation-header.png" alt="Documentation">
                    </div>
                </div>
            </section>
            
            <!-- Upload Section (Admin only) -->
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
            <section class="upload-section">
                <div class="upload-container">
                    <button class="btn-upload">
                        Upload Dokumenstasi
                    </button>
                    
                    <div class="upload-filters">
                        <input type="text" class="filter-input" placeholder="Kode Kegaiatan">
                        <input type="text" class="filter-input" placeholder="NTA">
                    </div>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- Activities Grid -->
            <section class="activities-section">
                <div class="activities-grid">
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 1">
                        <h3 class="activity-title">Kegiatan 1</h3>
                    </div>
                    
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 2">
                        <h3 class="activity-title">Kegiatan 2</h3>
                    </div>
                    
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 3">
                        <h3 class="activity-title">Kegiatan 3</h3>
                    </div>
                    
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 4">
                        <h3 class="activity-title">Kegiatan 4</h3>
                    </div>
                    
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 5">
                        <h3 class="activity-title">Kegiatan 5</h3>
                    </div>
                    
                    <div class="activity-card">
                        <img src="assets/images/activity-placeholder.jpg" alt="Kegiatan 6">
                        <h3 class="activity-title">Kegiatan 6</h3>
                    </div>
                </div>
            </section>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>

