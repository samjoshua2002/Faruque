<?php
// Publications > how the list is shown
require __DIR__ . '/../includes/admin/boot.php';

settings_page('Publications settings', 'publications', [
    'publications_per_page'    => ['type' => 'number', 'label' => 'Publications shown at first', 'required' => true, 'min' => 1, 'max_value' => 200, 'width' => 'third', 'help' => '"View More" reveals the rest.'],
    'publications_scholar_url' => ['type' => 'url', 'label' => 'Google Scholar profile', 'max' => 500, 'help' => 'Used by the "View All on Google Scholar" button.'],
], ['intro' => 'How the Publications page lists papers.', 'site' => 'pages/publications.php']);
