<?php
/**
 * librarian book management placeholder page (Part B)
 */
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../config/Database.php';

Auth::requireRole(Database::roleLibID, '../');

$basePath = '../';
$pageTitle = 'Διαχείριση Βιβλίων - Δημοτική Βιβλιοθήκη';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <h1>Διαχείριση Βιβλίων</h1>
    <p>Η λειτουργικότητα διαχείρισης βιβλίων θα υλοποιηθεί στο Β΄ Μέρος της εργασίας.</p>
    <a href="../dashboard.php" class="button">Επιστροφή στον Πίνακα Ελέγχου</a>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
