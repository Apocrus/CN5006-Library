<?php
/**
 * shared document footer and scripts
 */
$basePath = $basePath ?? '';
?>
<hr class="footer-horizontal-line">
<footer class="site-footer">
    <p>
        &copy; 2026 Δημοτική Βιβλιοθήκη &bull; Τηλ: +30 210 727 7687 &bull; Ωράριο: Δευ–Παρ 09:00–20:00
    </p>
</footer>
<script src="<?= $basePath ?>assets/js/validation.js"></script>
<?php if (!empty($includeLeaflet)): ?>
    <script src="<?= $basePath ?>assets/js/map.js"></script>
<?php endif; ?>
</body>
</html>
