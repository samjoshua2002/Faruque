<?php
// About > page heading, tagline and biography
require __DIR__ . '/../includes/admin/boot.php';

settings_page('About page text', 'about', [
    'aboutpage_heading' => ['type' => 'text', 'label' => 'Heading', 'required' => true, 'max' => 120],
    'aboutpage_tagline' => ['type' => 'text', 'label' => 'Tagline', 'max' => 200],
    'aboutpage_bio'     => ['type' => 'textarea', 'label' => 'Biography', 'required' => true, 'rows' => 12, 'max' => 8000, 'format' => true, 'help' => 'Leave a blank line between paragraphs.'],
], ['intro' => 'Text at the top of the About page. Timeline, awards and specializations have their own pages.', 'site' => 'pages/about.php']);
