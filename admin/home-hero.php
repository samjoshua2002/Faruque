<?php
// Home > Hero banner and the introduction below it
require __DIR__ . '/../includes/admin/boot.php';

settings_page('Hero & introduction', 'home', [
    'hero_image'   => ['type' => 'image', 'label' => 'Banner image', 'dir' => 'home', 'max_width' => 2400, 'fallback' => 'assets/images/hero.png', 'help' => 'Wide image, at least 1600 px across.'],
    'hero_heading' => ['type' => 'text', 'label' => 'Heading', 'required' => true, 'max' => 160],
    'hero_text'    => ['type' => 'textarea', 'label' => 'Introduction', 'required' => true, 'rows' => 3, 'max' => 600],
    'hero_tags'    => ['type' => 'tags', 'label' => 'Tags under the introduction', 'rows' => 4, 'max' => 400],
], ['intro' => 'The banner at the top of the Home page and the text right below it.', 'site' => '/']);
