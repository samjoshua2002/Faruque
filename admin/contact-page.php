<?php
// Contact > contact details (also used in the footer), enquiry form texts, map
require __DIR__ . '/../includes/admin/boot.php';

settings_page('Contact details & form', 'contact', [
    'contact_office'           => ['type' => 'text', 'label' => 'Office', 'max' => 60, 'width' => 'third'],
    'contact_email'            => ['type' => 'text', 'label' => 'Email (as displayed)', 'max' => 120, 'help' => 'Written out as shown, e.g. "name [at] iitm [dot] ac [dot] in" to avoid spam.'],
    'contact_address'          => ['type' => 'textarea', 'label' => 'Address', 'rows' => 2, 'max' => 300],
    'linkedin_url'             => ['type' => 'url', 'label' => 'LinkedIn profile', 'max' => 255],
    'contactpage_map_query'    => ['type' => 'text', 'label' => 'Map location', 'max' => 200, 'help' => 'The place searched on Google Maps for the embedded map.'],
    'contactpage_form_heading' => ['type' => 'text', 'label' => 'Form heading', 'max' => 120],
    'contactpage_form_intro'   => ['type' => 'textarea', 'label' => 'Form introduction', 'rows' => 2, 'max' => 400],
    'contactpage_success'      => ['type' => 'textarea', 'label' => 'Message after sending', 'rows' => 2, 'max' => 300],
], [
    'intro' => 'The office, email and address also appear in the footer of every page.',
    'site'  => 'pages/contact.php',
    'sections' => [
        'Contact details' => ['contact_office', 'contact_email', 'contact_address', 'linkedin_url'],
        'Map'             => ['contactpage_map_query'],
        'Enquiry form'    => ['contactpage_form_heading', 'contactpage_form_intro', 'contactpage_success'],
    ],
]);
