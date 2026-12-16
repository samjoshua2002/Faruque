<?php
// specializations: save the drag & drop order from the list page (POST + CSRF, JSON reply)
require __DIR__ . '/../includes/admin/boot.php';
crud_reorder('specializations');
