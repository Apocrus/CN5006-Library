<?php
/**
 * public landing page displaying library overview, book gallery, and Leaflet.js map
 */
$includeLeaflet = true;
$pageTitle = 'CN5006 Library';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main>

    <section class="hero">
        <h1 class="hero-title">ΙΝΣΕΡΤ ΛΑΙΜΠΡΑΡΙ ΧΙΑΡ</h1>
        <p class="hero-desc">
            Ψηφιακή βιβλιοθήκη με συλλογή διαφορετικών βιβλίων στην πρωτότυπη γλώσσα τους.
        </p>
    </section>
</main>

<section class="recbar">
    <div class="recommended-tab">RECOMMENDED</div>

    <!-- THE BOOKS DISPLAYS -->
    <div class="book-row">
        <a href="#" class="book-card">
            <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
            <span class="book-title">μπουκ ταϊτλ</span>
        </a>
        <a href="#" class="book-card">
            <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
            <span class="book-title">μπουκ ταϊτλ</span>
        </a>
        <a href="#" class="book-card">
            <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
            <span class="book-title">μπουκ ταϊτλ</span>
        </a>
        <a href="#" class="book-card">
            <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
            <span class="book-title">μπουκ ταϊτλ</span>
        </a>
    </div>
</section>

<section class="location-section">
    <div class="location-map">
        <div id="map"></div>
    </div>
    <div class="location-info">

<h2> Πού μπορείτε να μας βρείτε </h2>
<p> +30 210 727 7687 </p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>