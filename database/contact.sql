USE faruque_lab;

-- Contact page enquiry form (Figma frame "Contact", 382:2730).
-- Every submission is stored in full so a future admin page can list, read and export them.
CREATE TABLE IF NOT EXISTS contact_enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(190) NOT NULL,
  message TEXT NOT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  referrer VARCHAR(500) DEFAULT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,      -- for the admin inbox
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY (created_at),
  KEY (is_read),
  KEY (ip_address, created_at)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Page text (editable later from admin). Contact details reuse the contact_* settings shared with the footer.
DELETE FROM settings WHERE `key` LIKE 'contactpage_%';
INSERT INTO settings (`key`,`value`) VALUES
('contactpage_form_heading','Send Us an Enquiry'),
('contactpage_form_intro','Fill out the form below and an engineer will review your project requirements.'),
('contactpage_success','Thank you — your enquiry has been sent. We will get back to you soon.'),
('contactpage_map_query','Mechanical Sciences Block, IIT Madras, Chennai 600036');
