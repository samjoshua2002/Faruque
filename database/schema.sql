CREATE DATABASE IF NOT EXISTS faruque_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faruque_lab;

CREATE TABLE IF NOT EXISTS settings (
  `key` VARCHAR(64) PRIMARY KEY,
  `value` TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS nav_links (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(80) NOT NULL,
  url VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  in_header TINYINT(1) NOT NULL DEFAULT 1,
  in_footer TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS useful_links (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(160) NOT NULL,
  url VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS research_areas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

TRUNCATE settings; TRUNCATE nav_links; TRUNCATE useful_links; TRUNCATE research_areas;

INSERT INTO settings (`key`,`value`) VALUES
('site_name','Vibration Control and Energy Harvesting Lab'),
('hero_heading','Engineering Smarter Structures Through Dynamics, Control & Energy Harvesting'),
('hero_text','Researching smart materials and structures, vibration-based energy harvesting, nonlinear control, structural dynamics and reduced-order modelling.'),
('hero_tags','IIT Madras|Structural Dynamics|Energy Harvesting|Smart Structures'),
('about_name','Dr. Shaikh Faruque Ali'),
('about_text','Ali: Dr. Shaikh Faruque Ali is a Professor in the Department of Applied Mechanics and Biomedical Engineering at IIT Madras and a Dr. V. Ramamurthi Faculty Fellow. His research covers modelling, dynamics, and control of linear and nonlinear continuous systems, with applications in energy harvesting, smart systems, and soft and composite materials. He leads the Vibration Energy Harvesting and Control Lab, and his work has received over 3,700 citations and several honours, including the INAE Young Engineer Award and the IIT Madras Young Faculty Recognition Award. He is also Vice President of ACDOS, India.'),
('about_image','assets/images/professor.png'),
('contact_office','4054'),
('contact_email','sfali [at] iitm [dot] ac [dot]'),
('contact_address','MSB 231, Mechanical Sciences Block, Alumni Avenue, IIT Madras'),
('linkedin_url','https://www.linkedin.com/');

INSERT INTO nav_links (label,url,sort_order,in_header,in_footer) VALUES
('About','pages/about.php',1,1,1),
('Research','pages/research.php',2,1,1),
('Project and Funding','pages/projects.php',3,1,0),
('Projects','pages/projects.php',3,0,1),
('Publications','pages/publications.php',4,1,1),
('Facilities','pages/facilities.php',5,1,0),
('Research Team','pages/team.php',6,1,0),
('Research Group','pages/team.php',6,0,1),
('Teaching','pages/teaching.php',7,1,1),
('Contact','pages/contact.php',8,1,1);

INSERT INTO useful_links (label,url,sort_order) VALUES
('VEHC Lab Home page','https://sites.google.com/view/vcehl-iitm/home?authuser=0',1),
('Department of Applied Mechanics (IIT-M) Home page','https://apm.iitm.ac.in/',2),
('IIT Madras Home page','https://www.iitm.ac.in/',3);

INSERT INTO research_areas (title,description,image,sort_order) VALUES
('Structural Dynamics & Control','Understanding and controlling vibrations in structures and mechanical systems.','assets/images/research-1.jpg',1),
('Energy Harvesting','Developing vibration-based systems for harvesting usable energy from mechanical motion.','assets/images/research-2.jpg',2),
('Smart Structures','Designing structures that sense, respond and adapt to changing environments.','assets/images/research-3.jpg',3),
('Reduced Order Modelling','Developing computationally efficient models for large-scale dynamical systems.','assets/images/research-4.jpg',4),
('Nonlinear & PDE Control','Control strategies for complex nonlinear and distributed-parameter systems.','assets/images/research-5.jpg',5);
