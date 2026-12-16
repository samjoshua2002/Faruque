<?php
// Home > "About Dr. ..." preview block
require __DIR__ . '/../includes/admin/boot.php';

settings_page('About preview', 'home', [
    'about_name'  => ['type' => 'text', 'label' => 'Name', 'required' => true, 'max' => 120, 'help' => 'Shown as "About <name>".'],
    'about_text'  => ['type' => 'textarea', 'label' => 'Short biography', 'required' => true, 'rows' => 6, 'max' => 1500, 'format' => true],
    'about_image' => ['type' => 'image', 'label' => 'Photo', 'dir' => 'home', 'max_width' => 900],
], ['intro' => 'The photo and short biography on the Home page, with the "Learn More" button.', 'site' => '/']);
