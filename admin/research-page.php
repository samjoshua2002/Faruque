<?php
// Research > page heading, overview and facilities texts
require __DIR__ . '/../includes/admin/boot.php';

settings_page('Research page text', 'research', [
    'researchpage_heading'            => ['type' => 'text', 'label' => 'Heading', 'required' => true, 'max' => 160],
    'researchpage_intro'              => ['type' => 'textarea', 'label' => 'Introduction', 'rows' => 3, 'max' => 800],
    'researchpage_tags'               => ['type' => 'tags', 'label' => 'Tags', 'rows' => 4, 'max' => 400],
    'researchpage_overview_heading'   => ['type' => 'text', 'label' => 'Heading', 'max' => 160],
    'researchpage_overview_text'      => ['type' => 'textarea', 'label' => 'Text', 'rows' => 8, 'max' => 5000, 'format' => true, 'help' => 'Leave a blank line between paragraphs.'],
    'researchpage_overview_image'     => ['type' => 'image', 'label' => 'Image', 'dir' => 'research', 'max_width' => 1400],
    'researchpage_facilities_heading' => ['type' => 'text', 'label' => 'Heading', 'max' => 160],
    'researchpage_facilities_text'    => ['type' => 'textarea', 'label' => 'Text', 'rows' => 4, 'max' => 1500, 'format' => true],
], [
    'intro' => 'Fixed text on the Research page. The research areas and facility photos are edited separately.',
    'site'  => 'pages/research.php',
    'sections' => [
        'Top of the page'               => ['researchpage_heading', 'researchpage_intro', 'researchpage_tags'],
        'Overview section'              => ['researchpage_overview_heading', 'researchpage_overview_text', 'researchpage_overview_image'],
        '"From Simulation to Experiment"' => ['researchpage_facilities_heading', 'researchpage_facilities_text'],
    ],
]);
