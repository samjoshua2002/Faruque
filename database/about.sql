USE faruque_lab;

CREATE TABLE IF NOT EXISTS about_timeline (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year_label VARCHAR(40) NOT NULL,
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS about_awards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year_label VARCHAR(40) NOT NULL,
  title VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS about_specializations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0
);
TRUNCATE about_timeline; TRUNCATE about_awards; TRUNCATE about_specializations;

-- Page text (paragraphs separated by a blank line)
DELETE FROM settings WHERE `key` IN ('aboutpage_heading','aboutpage_tagline','aboutpage_bio','lab_url');
INSERT INTO settings (`key`,`value`) VALUES
('aboutpage_heading','ABOUT DR. SHAIKH FARUQUE ALI'),
('aboutpage_tagline','Curiosity drives discovery. Engineering turns it into impact.'),
('lab_url','https://sites.google.com/view/vcehl-iitm/home?authuser=0'),
('aboutpage_bio','Dr. Ali is a Dr. V Ramamurthi faculty fellow and a Professor in the Department of Applied Mechanics and Biomedical Engineering at IIT Madras. His research encompasses continuous system modelling, dynamics of such systems, reduced order and data based modelling, linear and nonlinear systems modelling, analysis and control. Applications to smart systems, energy harvesting, soft and composite materials.

He received his B.E. in Civil Engineering from Jadavpur University (2003) and his Ph.D. from IISc Bangalore (2008), where he studied semi-active control of earthquake-induced vibrations using magnetorheological dampers. After postdoctoral positions at CRAN-CNRS, France, and Swansea University, UK (Newton International Fellow), he joined IIT Madras in 2011 and became Professor in 2022.

He founded and leads the Vibration Energy Harvesting and Control Lab, whose research covers nonlinear and hybrid piezoelectric-electromagnetic harvesters, bistable and chaotic dynamics for broadband power generation, mistuned rotor blades, camber-morphing airfoils, and nonlinear control. His work, supported by DRDO, DST, the Royal Society, and DAAD, has appeared in leading journals such as Mechanical Systems and Signal Processing and the Journal of Sound and Vibration, with over 3,700 citations. He is a recipient of the INAE Young Engineer Award (2014), ISSS Young Scientist Award, IITM Young Researcher Award and IIT Madras Young Faculty Recognition Award (2018). He currently hold Dr. V. Ramamurthi faculty fellow position and Vice President of ACDOS, India.');

INSERT INTO about_timeline (year_label,title,subtitle,sort_order) VALUES
('Present','Dr. V. Ramamurthi Faculty Fellow; Vice President, ACDOS, India',NULL,1),
('2022','Promoted to Professor (November)',NULL,2),
('2018','IIT Madras Young Faculty Recognition Award',NULL,3),
('2017','Promoted to Associate Professor',NULL,4),
('2014','INAE Young Engineer Award',NULL,5),
('2012','Founded the Vibration Energy Harvesting and Control Lab',NULL,6),
('2011–Present','Joined IIT Madras as Assistant Professor (December)',NULL,7),
('2010 – 2011','Newton International Fellow, Swansea University, UK',NULL,8),
('2009 – 2010','Postdoctoral Research Fellow, CRAN-CNRS, Nancy, France',NULL,9),
('2008 - 2009','Centenary Research Associate, IISc Bangalore',NULL,10),
('2003 - 2008','Ph.D. — Indian Institute of Science Bangalore','semi-active control of earthquake-induced vibrations using MR dampers',11),
('2003','B.E. in Civil Engineering, Jadavpur University, Kolkata',NULL,12);

INSERT INTO about_awards (year_label,title,sort_order) VALUES
('2018','Young Scientist Award, Institute of Smart Structures and Systems—IISc Bangalore',1),
('2018','Institute Research and Development Award – IIT Madras',2),
('2017','Young Faculty Recognition Award – IIT Madras',3),
('2015 – 2016','DAAD Research exchange Award',4),
('2014 – 2024','Associate Fellow, Indian National Academy of Engineering, India',5),
('2014','Young Engineer Award, Indian National Academy of Engineering, India',6),
('2009','Newton International Fellowship, Royal Society, UK',7),
('2008','Centenary Fellowship, Indian Institute of Science – Bangalore',8);

INSERT INTO about_specializations (title,sort_order) VALUES
('Structural Dynamics',1),('Nonlinear Vibrations',2),('Energy Harvesting',3),('Smart Structures',4),
('Vibration Control',5),('Reduced Order Modelling',6),('Nonlinear Control',7),('Distributed Parameter Systems',8);
