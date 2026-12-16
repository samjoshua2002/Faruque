<?php
// Project and Funding > page heading and introduction
require __DIR__ . '/../includes/admin/boot.php';

settings_page('Projects page text', 'projects', [
    'projectspage_heading' => ['type' => 'text', 'label' => 'Heading', 'required' => true, 'max' => 160],
    'projectspage_intro'   => ['type' => 'textarea', 'label' => 'Introduction', 'rows' => 5, 'max' => 1500, 'format' => true],
], ['intro' => 'Text above the project tables.', 'site' => 'pages/projects.php']);
