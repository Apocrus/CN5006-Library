<?php
/**
 * renders the context-aware top navigation bar for guests and authenticated users
 */
require_once __DIR__ . '/../classes/Auth.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$basePath = $basePath ?? '';
$isLoggedIn = Auth::isLoggedIn();
?>

<nav class="topnav">
    <div class="topnav-left">
        <a class="<?= ($currentPage === 'index.php') ? 'button' : '' ?>" href="<?= $basePath ?>index.php">ΙΝΣΕΡΤ ΛΑΙΜΠΡΑΡΙ ΧΙΑΡ</a>
        <a class="<?= ($currentPage === 'books.php') ? 'button' : '' ?>" href="<?= $basePath ?>books.php">Βιβλία</a>
    </div>

    <div class="topnav-centre">
        <input class="searchbar" type="text" placeholder="Search..">
    </div>

    <div class="topnav-right">
        <?php if (!$isLoggedIn): ?>
            <a href="<?= $basePath ?>register.php" class="button">Sign Up</a>
            <a href="<?= $basePath ?>login.php" class="button">Log In</a>
        <?php else: ?>
            <a href="<?= $basePath ?>logout.php" class="button">Log out</a>
            <a href="<?= $basePath ?>dashboard.php" id="usrbutton" class="button" aria-label="User profile">
                <img src="<?= $basePath ?>pictures/user-shield.svg" alt="User profile">
            </a>
        <?php endif; ?>
    </div>
</nav>
