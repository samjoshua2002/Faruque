<?php
// specializations: delete one entry (POST + CSRF only)
require __DIR__ . '/../includes/admin/boot.php';
crud_delete('specializations');
