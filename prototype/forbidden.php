<?php
/**
 * displays HTTP 403 Forbidden Action page on unauthorized role access
 */
http_response_code(403);
$pageTitle = 'Forbidden Action - CN5006 Library';
$bodyId = 'body-forbidden';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="forbidden-edits-text">
    <h1>Forbidden Action</h1>
    <p>Δεν έχετε πρόσβαση σε αυτή την ιστοσελίδα λόγω του ρόλου σας.</p>
    <a href="dashboard.php" class="button">Return to Dashboard</a>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
