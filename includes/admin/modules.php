<?php
/*
|--------------------------------------------------------------------------
| Content modules: one entry per database list the website shows.
|--------------------------------------------------------------------------
| Each module gets its own pages in admin/:
|   <page>.php          list (view)
|   <page>-edit.php     create (no id) / edit (?id=)
|   <page>-delete.php   delete (POST only)
|   <page>-reorder.php  save the drag & drop order from the list page (POST only)
|
| Display order is never a form field: it is set by dragging rows on the list page.
| Modules with a 'filter' are ordered within each group (e.g. per team category).
| 'sortable' => false turns dragging off (publications are ordered by year).
|
| Field types: text, textarea, url, number, select, toggle, image
*/

const TEAM_CATEGORIES   = ['postdoc' => 'Post-doctoral researcher', 'phd' => 'Ph.D. scholar', 'ms' => 'M.S. scholar'];
const ALUMNI_CATEGORIES = ['postdoc' => 'Post-doctoral researchers', 'phd' => 'Ph.D. scholars', 'ms' => 'M.S. scholars', 'mtech' => 'M.Tech students', 'dual' => 'Dual degree students'];

function admin_modules(): array {
    $active = ['type' => 'toggle', 'label' => 'Show on website', 'default' => 1];

    return [

        'timeline' => [
            'table' => 'about_timeline', 'page' => 'timeline', 'group' => 'about',
            'title' => 'Timeline', 'singular' => 'timeline entry', 'site' => 'pages/about.php',
            'intro' => 'Education and career milestones on the About page.',
            'order' => 'sort_order, id', 'label_field' => 'title',
            'columns' => ['year_label' => 'Year', 'title' => 'Title', 'subtitle' => 'Details'],
            'search' => ['year_label', 'title', 'subtitle'],
            'fields' => [
                'year_label' => ['type' => 'text', 'label' => 'Year / period', 'required' => true, 'max' => 40, 'placeholder' => 'e.g. 2010 – 2014', 'width' => 'third'],
                'title'      => ['type' => 'text', 'label' => 'Title', 'required' => true, 'max' => 255],
                'subtitle'   => ['type' => 'text', 'label' => 'Details', 'max' => 255, 'placeholder' => 'Institution, place'],
            ],
        ],

        'awards' => [
            'table' => 'about_awards', 'page' => 'awards', 'group' => 'about',
            'title' => 'Awards & Honours', 'singular' => 'award', 'site' => 'pages/about.php',
            'intro' => 'Awards listed on the About page.',
            'order' => 'sort_order, id', 'label_field' => 'title',
            'columns' => ['year_label' => 'Year', 'title' => 'Award'],
            'search' => ['year_label', 'title'],
            'fields' => [
                'year_label' => ['type' => 'text', 'label' => 'Year', 'required' => true, 'max' => 40, 'width' => 'third'],
                'title'      => ['type' => 'text', 'label' => 'Award', 'required' => true, 'max' => 255],
            ],
        ],

        'specializations' => [
            'table' => 'about_specializations', 'page' => 'specializations', 'group' => 'about',
            'title' => 'Specializations', 'singular' => 'specialization', 'site' => 'pages/about.php',
            'intro' => 'Areas of expertise shown as tags on the About page.',
            'order' => 'sort_order, id', 'label_field' => 'title',
            'columns' => ['title' => 'Specialization'],
            'search' => ['title'],
            'fields' => [
                'title'      => ['type' => 'text', 'label' => 'Specialization', 'required' => true, 'max' => 120],
            ],
        ],

        'research-areas' => [
            'table' => 'research_areas', 'page' => 'research-areas', 'group' => 'research',
            'title' => 'Research Areas', 'singular' => 'research area', 'site' => 'pages/research.php',
            'intro' => 'Shown as cards on the Home page and as full sections on the Research page.',
            'order' => 'sort_order, id', 'label_field' => 'title',
            'columns' => ['image' => 'Image', 'title' => 'Title', 'description' => 'Home card text', 'is_active' => 'Status'],
            'search' => ['title', 'description', 'page_description'],
            'fields' => [
                'title'            => ['type' => 'text', 'label' => 'Title', 'required' => true, 'max' => 120],
                'description'      => ['type' => 'textarea', 'label' => 'Short text (Home page card)', 'required' => true, 'rows' => 3, 'max' => 400],
                'page_description' => ['type' => 'textarea', 'label' => 'Full text (Research page)', 'rows' => 8, 'max' => 6000, 'format' => true, 'help' => 'Leave a blank line between paragraphs.'],
                'image'            => ['type' => 'image', 'label' => 'Card image (Home page)', 'dir' => 'research', 'max_width' => 900, 'width' => 'half'],
                'page_image'       => ['type' => 'image', 'label' => 'Section image (Research page)', 'dir' => 'research', 'max_width' => 1400, 'width' => 'half'],
                'is_active'        => $active,
            ],
        ],

        'facilities' => [
            'table' => 'research_facilities', 'page' => 'facilities', 'group' => 'research',
            'title' => 'Facility Photos', 'singular' => 'photo', 'site' => 'pages/research.php',
            'intro' => 'Photo gallery in the "From Simulation to Experiment" section of the Research page.',
            'order' => 'sort_order, id', 'label_field' => 'caption',
            'columns' => ['image' => 'Photo', 'caption' => 'Caption'],
            'search' => ['caption'],
            'fields' => [
                'image'      => ['type' => 'image', 'label' => 'Photo', 'required' => true, 'dir' => 'facilities', 'max_width' => 1400],
                'caption'    => ['type' => 'text', 'label' => 'Caption / alt text', 'max' => 255, 'help' => 'Describes the photo for screen readers.'],
            ],
        ],

        'project-categories' => [
            'table' => 'project_categories', 'page' => 'project-categories', 'group' => 'projects',
            'title' => 'Project Categories', 'singular' => 'category', 'site' => 'pages/projects.php',
            'intro' => 'Each category is one table on the Projects page.',
            'order' => 'sort_order, id', 'label_field' => 'title',
            'columns' => ['title' => 'Category', 'title_label' => 'Title column', 'show_role' => 'Role column', '_count' => 'Projects'],
            'count' => ['table' => 'projects', 'fk' => 'category_id'],
            'delete_warning' => 'All projects in this category will be deleted too.',
            'search' => ['title'],
            'fields' => [
                'title'       => ['type' => 'text', 'label' => 'Category name', 'required' => true, 'max' => 150],
                'title_label' => ['type' => 'text', 'label' => 'Heading of the title column', 'required' => true, 'max' => 100, 'default' => 'Project Title', 'width' => 'half'],
                'show_role'   => ['type' => 'toggle', 'label' => 'Show the "Role" column', 'default' => 1],
            ],
        ],

        'projects' => [
            'table' => 'projects', 'page' => 'projects', 'group' => 'projects',
            'title' => 'Projects', 'singular' => 'project', 'site' => 'pages/projects.php',
            'intro' => 'Sponsored, consultancy and international projects.',
            'order' => '(SELECT c.sort_order FROM project_categories c WHERE c.id = projects.category_id), sort_order, id', 'label_field' => 'title',
            'columns' => ['title' => 'Project', 'category_id' => 'Category', 'duration' => 'Duration', 'amount' => 'Amount', 'is_active' => 'Status'],
            'search' => ['title', 'sponsor', 'role', 'duration'],
            'filter' => 'category_id',
            'fields' => [
                'category_id' => ['type' => 'select', 'label' => 'Category', 'required' => true, 'options_sql' => 'SELECT id, title FROM project_categories ORDER BY sort_order, id', 'width' => 'half'],
                'title'       => ['type' => 'textarea', 'label' => 'Project title', 'required' => true, 'rows' => 2, 'max' => 255],
                'duration'    => ['type' => 'text', 'label' => 'Duration', 'max' => 60, 'placeholder' => 'e.g. 2021 – 2024', 'width' => 'third'],
                'amount'      => ['type' => 'text', 'label' => 'Amount', 'max' => 60, 'placeholder' => 'e.g. ₹ 45 Lakhs', 'width' => 'third'],
                'role'        => ['type' => 'text', 'label' => 'Role', 'max' => 150, 'placeholder' => 'e.g. Principal Investigator', 'width' => 'third'],
                'sponsor'     => ['type' => 'text', 'label' => 'Sponsor / funding agency', 'max' => 255],
                'is_active'   => $active,
            ],
        ],

        'publications' => [
            'table' => 'publications', 'page' => 'publications', 'group' => 'publications',
            'title' => 'Publications', 'singular' => 'publication', 'site' => 'pages/publications.php',
            'intro' => 'Newest year first on the website. Hidden ones stay here but are not shown.',
            'order' => 'year IS NULL, year DESC, sort_order, id', 'label_field' => 'title', 'per_page' => 25, 'sortable' => false,
            'columns' => ['title' => 'Title', 'venue' => 'Journal / conference', 'year' => 'Year', 'is_active' => 'Status'],
            'search' => ['title', 'authors', 'venue', 'year'],
            'badges' => 'pub_badges', 'suggest' => 'pub_suggestions',
            'facets' => [
                'year'   => ['label' => 'Year', 'all' => 'All years', 'options_sql' => 'SELECT DISTINCT year, year FROM publications WHERE year IS NOT NULL ORDER BY year DESC', 'where' => 'year = ?'],
                'status' => ['label' => 'Status', 'all' => 'Visible and hidden', 'options' => ['1' => 'Visible on the website', '0' => 'Hidden from the website'], 'where' => 'is_active = ?'],
                'check'  => ['label' => 'Needs attention', 'all' => 'Everything', 'options' => ['nolink' => 'No link', 'noyear' => 'No year', 'novenue' => 'No journal or conference', 'dup' => 'Possible duplicates'],
                             'where_map' => PUB_CHECKS],
            ],
            'fields' => [
                'title'      => ['type' => 'textarea', 'label' => 'Title', 'required' => true, 'rows' => 2, 'max' => 500],
                'authors'    => ['type' => 'text', 'label' => 'Authors', 'max' => 500, 'placeholder' => 'SF Ali, A Kumar, …'],
                'venue'      => ['type' => 'text', 'label' => 'Journal / conference', 'max' => 500],
                'year'       => ['type' => 'number', 'label' => 'Year', 'min' => 1950, 'max_value' => 2100, 'width' => 'third'],
                'url'        => ['type' => 'url', 'label' => 'Link (DOI or publisher page)', 'max' => 500, 'placeholder' => 'https://doi.org/…'],
                'is_active'  => $active,
            ],
        ],

        'courses' => [
            'table' => 'courses', 'page' => 'courses', 'group' => 'teaching',
            'title' => 'Courses', 'singular' => 'course', 'site' => 'pages/teaching.php',
            'intro' => 'Graduate and undergraduate courses on the Teaching page.',
            'order' => "FIELD(level, 'graduate', 'undergraduate'), sort_order, id", 'label_field' => 'title',
            'columns' => ['code' => 'Code', 'title' => 'Course', 'level' => 'Level', 'syllabus_url' => 'Syllabus', 'notes_url' => 'Notes', 'is_active' => 'Status'],
            'search' => ['code', 'title'],
            'filter' => 'level',
            'fields' => [
                'level'        => ['type' => 'select', 'label' => 'Level', 'required' => true, 'options' => ['graduate' => 'Graduate', 'undergraduate' => 'Undergraduate'], 'width' => 'third'],
                'code'         => ['type' => 'text', 'label' => 'Course code', 'required' => true, 'max' => 30, 'placeholder' => 'AM5116', 'width' => 'third'],
                'title'        => ['type' => 'text', 'label' => 'Course title', 'required' => true, 'max' => 255],
                'syllabus_url' => ['type' => 'url', 'label' => 'Syllabus link', 'max' => 500, 'help' => 'Leave empty to show the button greyed out.'],
                'notes_url'    => ['type' => 'url', 'label' => 'Course notes link', 'max' => 500],
                'is_active'    => $active,
            ],
        ],

        'team' => [
            'table' => 'team_members', 'page' => 'team', 'group' => 'team',
            'title' => 'Team Members', 'singular' => 'member', 'site' => 'pages/team.php',
            'intro' => 'Current post-docs, Ph.D. and M.S. scholars.',
            'order' => "FIELD(category, 'postdoc', 'phd', 'ms'), sort_order, id", 'label_field' => 'name',
            'columns' => ['photo' => 'Photo', 'name' => 'Name', 'category' => 'Category', 'research_area' => 'Research area', 'is_active' => 'Status'],
            'search' => ['name', 'research_area', 'research_problem'],
            'filter' => 'category',
            'fields' => [
                'category'         => ['type' => 'select', 'label' => 'Category', 'required' => true, 'options' => TEAM_CATEGORIES, 'width' => 'half'],
                'name'             => ['type' => 'text', 'label' => 'Full name', 'required' => true, 'max' => 150, 'width' => 'half'],
                'photo'            => ['type' => 'image', 'label' => 'Photo', 'dir' => 'team', 'max_width' => 700, 'help' => 'Portrait photo works best.', 'width' => 'half'],
                'photo_position'   => ['type' => 'select', 'label' => 'Photo crop', 'options' => ['0%' => 'Top of photo', '20%' => 'Upper part', '35%' => 'Slightly above centre', '50%' => 'Centre', '65%' => 'Slightly below centre', '80%' => 'Lower part', '100%' => 'Bottom of photo'], 'default' => '50%', 'required' => true, 'help' => 'Which part of the photo stays visible in the card.', 'width' => 'half'],
                'research_area'    => ['type' => 'text', 'label' => 'Research area', 'max' => 255],
                'research_problem' => ['type' => 'textarea', 'label' => 'Research problem', 'rows' => 4, 'max' => 3000, 'format' => true],
                'is_active'        => $active,
            ],
        ],

        'alumni' => [
            'table' => 'alumni', 'page' => 'alumni', 'group' => 'team',
            'title' => 'Alumni', 'singular' => 'alumnus', 'site' => 'pages/team.php',
            'intro' => 'Former members, listed under the Alumni tab.',
            'order' => "FIELD(category, 'postdoc', 'phd', 'ms', 'mtech', 'dual'), sort_order, id", 'label_field' => 'details',
            'columns' => ['details' => 'Name & current position', 'category' => 'Category'],
            'search' => ['details'],
            'filter' => 'category',
            'fields' => [
                'category'   => ['type' => 'select', 'label' => 'Category', 'required' => true, 'options' => ALUMNI_CATEGORIES, 'width' => 'half'],
                'details'    => ['type' => 'textarea', 'label' => 'Name & current position', 'required' => true, 'rows' => 2, 'max' => 500, 'placeholder' => 'Dr. A. Kumar, Assistant Professor, IIT …'],
            ],
        ],

        'navigation' => [
            'table' => 'nav_links', 'page' => 'navigation', 'group' => 'site',
            'title' => 'Menu Links', 'singular' => 'menu link', 'site' => '',
            'intro' => 'Links in the top menu and the footer "Quick Links".',
            'order' => 'sort_order, id', 'label_field' => 'label',
            'columns' => ['label' => 'Label', 'url' => 'Link', 'in_header' => 'Top menu', 'in_footer' => 'Footer'],
            'search' => ['label', 'url'],
            'badges' => 'nav_badges', 'suggest' => 'nav_suggestions', 'preview' => 'nav_preview', 'protect' => 'nav_protect', 'prefill' => 'nav_prefill',
            'delete_warning' => 'The page itself stays on the website; only this menu entry is removed.',
            'fields' => [
                'url'        => ['type' => 'sitepage', 'label' => 'Page', 'required' => true, 'max' => 255, 'help' => 'Pick one of the site’s pages. The name below fills in by itself.'],
                'label'      => ['type' => 'text', 'label' => 'Name in the menu', 'required' => true, 'max' => 80, 'width' => 'half'],
                'in_header'  => ['type' => 'toggle', 'label' => 'Show in the top menu', 'default' => 1],
                'in_footer'  => ['type' => 'toggle', 'label' => 'Show in the footer', 'default' => 1],
            ],
        ],

        'useful-links' => [
            'table' => 'useful_links', 'page' => 'useful-links', 'group' => 'site',
            'title' => 'Useful Links', 'singular' => 'link', 'site' => '',
            'intro' => 'The "Useful Links" column in the footer.',
            'order' => 'sort_order, id', 'label_field' => 'label',
            'columns' => ['label' => 'Label', 'url' => 'Link'],
            'search' => ['label', 'url'],
            'fields' => [
                'label'      => ['type' => 'text', 'label' => 'Label', 'required' => true, 'max' => 160],
                'url'        => ['type' => 'url', 'label' => 'Link', 'required' => true, 'max' => 255, 'placeholder' => 'https://'],
            ],
        ],
    ];
}

function admin_module(string $key): array {
    $m = admin_modules()[$key] ?? null;
    if (!$m) throw new RuntimeException('Unknown admin module ' . $key);
    $m['key'] = $key;
    return $m;
}
