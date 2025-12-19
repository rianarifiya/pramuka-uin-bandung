<?php
session_start();
$page_title = "Kontak";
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
    <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <main class="contact-main">
        <div class="contact-container">
            <h1 class="contact-title">Kontak Kami</h1>
            <div class="contact-content">
                <p>Informasi kontak tersedia di footer halaman.</p>
            </div>
        </div>
    </main>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>

