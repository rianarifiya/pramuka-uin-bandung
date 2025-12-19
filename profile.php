<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header('Location: login.php');
    exit;
}

$page_title = "Profile";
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
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <main class="profile-main">
        <div class="profile-container">
            <!-- Profile Header -->
            <section class="profile-header">
                <h1 class="profile-title">PROFILE</h1>
            </section>
            
            <!-- Profile Content -->
            <section class="profile-content">
                <div class="profile-info-section">
                    <div class="profile-avatar">
                        <img src="assets/images/profile-avatar.png" alt="Profile Avatar">
                    </div>
                    
                    <div class="profile-details">
                        <h2 class="profile-section-title">Informasi Anggota</h2>
                        <div class="profile-info-list">
                            <div class="profile-info-item">
                                <span class="info-label">Nama</span>
                                <span class="info-value">: Sab0</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">NTA</span>
                                <span class="info-value">: 12345678</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">Unit</span>
                                <span class="info-value">: SAR</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">Angkatan</span>
                                <span class="info-value">: 2023</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">Email</span>
                                <span class="info-value">: Sab0@uinsgd.ac.id</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">Telefon</span>
                                <span class="info-value">: 08xx xxxx xxxx</span>
                            </div>
                            <div class="profile-info-item">
                                <span class="info-label">Status</span>
                                <span class="info-value">: Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- My Activities Section -->
            <section class="activities-history-section">
                <h2 class="activities-title">Kegiatan Saya</h2>
                
                <div class="activities-list">
                    <div class="activity-item">
                        <div class="activity-date">12 Okt 2025</div>
                        <div class="activity-status status-registered">Terdaftar</div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-date">05 Okt 2025</div>
                        <div class="activity-status status-completed">Selesai</div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-date">01 Okt 2025</div>
                        <div class="activity-status status-waiting">Menunnggu</div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>

