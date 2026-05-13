<?php
$assetPrefix = $assetPrefix ?? '../';
$dashboardLabel = $dashboardLabel ?? 'WIN Dashboard';
?>
        <header class="dashboard-header">
            <a class="brand" href="<?php echo htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8'); ?>index.php">
                <span class="brand-mark">
                    <img src="<?php echo htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8'); ?>images/logo.png" alt="WIN logo">
                </span>
                <span>
                    <strong><?php echo htmlspecialchars($dashboardLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
                    <small>Student Management Sytem</small>
                </span>
            </a>

            <div class="header-actions">
                <a class="button" href="<?php echo htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8'); ?>index.php">Home</a>
                <a class="button button-primary" href="<?php echo htmlspecialchars($assetPrefix, ENT_QUOTES, 'UTF-8'); ?>logout.php">Logout</a>
            </div>
        </header>
