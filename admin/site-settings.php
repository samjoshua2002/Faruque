<?php
// Site settings > general
require __DIR__ . '/../includes/admin/boot.php';

settings_page('General settings', 'site', [
    'site_name' => ['type' => 'text', 'label' => 'Lab name', 'required' => true, 'max' => 120, 'help' => 'Shown in the header, footer and browser tab.'],
    'lab_url'   => ['type' => 'url', 'label' => 'Lab website (Google Sites)', 'max' => 255, 'help' => 'Linked from the About page.'],
], ['intro' => 'Names and links used across the whole website.', 'site' => '/']);
