<?php
/**
 * Header Component
 * Reusable navigation header for all pages
 */
?>
<header class="navbar">
    <div class="navbar-container">
        <a href="index.php">
            <img src="assets/images/logo-rumah.png" alt="Logo" class="navbar-logo">
        </a>
        
        <nav>
            <ul class="navbar-menu">
                <li><a href="index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Beranda</a></li>
                <li><a href="history.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'history.php') ? 'active' : ''; ?>">Sejarah</a></li>
                <li><a href="contact.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">Kontak</a></li>
                <li><a href="documentation.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'documentation.php') ? 'active' : ''; ?>">Dokumentasi</a></li>
            </ul>
        </nav>
        
        <div class="navbar-actions">
            <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                <a href="profile.php" class="account-icon">
                    <svg width="68" height="60" viewBox="0 0 68 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M34 30C39.5228 30 44 25.5228 44 20C44 14.4772 39.5228 10 34 10C28.4772 10 24 14.4772 24 20C24 25.5228 28.4772 30 34 30Z" fill="#0A4174"/>
                        <path d="M34 35C22.9543 35 14 43.9543 14 55H54C54 43.9543 45.0457 35 34 35Z" fill="#0A4174"/>
                    </svg>
                </a>
            <?php else: ?>
                <a href="login.php" class="btn-signin">Sign in</a>
            <?php endif; ?>
        </div>
    </div>
</header>

