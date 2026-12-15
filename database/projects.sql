USE faruque_lab;

-- Projects & Funding page: one table per category (Figma frame "Projects", 113:229)
CREATE TABLE IF NOT EXISTS project_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  title_label VARCHAR(100) NOT NULL DEFAULT 'Project Title',  -- heading of the first column
  show_role TINYINT(1) NOT NULL DEFAULT 1,                  -- International Funding has no Role column
  sort_order INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  duration VARCHAR(60) DEFAULT NULL,
  sponsor VARCHAR(255) DEFAULT NULL,
  role VARCHAR(150) DEFAULT NULL,
  amount VARCHAR(60) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  KEY (category_id),
  CONSTRAINT fk_projects_category FOREIGN KEY (category_id) REFERENCES project_categories(id) ON DELETE CASCADE
);

SET FOREIGN_KEY_CHECKS=0;
TRUNCATE projects; TRUNCATE project_categories;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO project_categories (id,title,title_label,show_role,sort_order) VALUES
(1,'Sponsored Research Projects','Project Title',1,1),
(2,'Industrial Consultancy','Project Title',1,2),
(3,'International Funding','Project / Research Title',0,3);

INSERT INTO projects (category_id,title,duration,sponsor,role,amount,sort_order) VALUES
(1,'Integrated multisource flexible piezoelectric energy harvester for aerospace applications (under review)','2022–2025','Materials Panel, ARDB-DRDO','PI','₹49.91 lakh',1),
(1,'Design, Optimization and Development of Composite Anti-Vibration Mount 1200 (CAVM1200) (under review)','2022–2024','NPOL-DRDO','PI (with Prof. AAR)','₹32.5 lakh',2),
(1,'Support for Sustaining Research','2020–2021','IIT Madras','PI (with Prof. AAR)','₹8.0 lakh',3),
(1,'Analytical and experimental studies on PDE control of structures','2016–2019','ARDB, DRDO','PI','₹34.14 lakh',4),
(1,'Studies on multi-frequency energy harvesting','2016–2019','DST','PI','₹30.90 lakh',5),
(1,'Hybrid energy harvesting','2013–2016','NSFG, IITM','PI','₹22.5 lakh',6),
(1,'Modelling and analysis of mistuned rotor blades (CoPT project)','2017–2021','GTRE, DRDO','PI (with Prof. AAR and Prof. SG)','₹86.2990 lakh',7),
(1,'Morphing wing design using smart composites (CoPT project)','2017–2022','ADE, DRDO','Co-PI (with Prof. AAR (PI) and Prof. SK)','₹220.00 lakh',8),
(1,'Design and development of magnetostrictive based magnetoelectric (ME) sensors for landmine detection','2018–2021','DRDO','Co-PI (with Prof. AAR as PI)','₹48.50 lakh',9),
(1,'Bladeless smart wind energy harvesters','2018–2021','DST','Co-PI (with Prof. SS and Prof. SG (PI))','₹30.96 lakh',10),

(2,'Dynamic Modelling and Modal Analysis of Electronic Power Steering System','2022–2023','NSK-RANE','Co-PI (with Prof. AAR (PI))','Proposed',1),
(2,'FEA TECHNICAL SUPPORT FOR CFRP','2019–2021','Bharat Electronics Limited','Co-PI (with Prof. PR (PI) and Prof. AAR)','₹32.5 lakh',2),
(2,'Numerical studies on automotive steering system','2017–2022','NSK-RANE','Co-PI (with Prof. AAR (PI))','₹43.36 lakh',3),
(2,'Optimization of AUSC safety valve through flow dynamics and combined structural and thermal analysis','2016–2017','BHEL','Co-PI (with Prof. DC (ME), Prof. SG and Prof. AAR)','₹6.21 lakh',4),
(2,'Stress Analysis of lower weight optimized flap design for quick closing non return valve','Completed (2016)','BHEL','Co-PI (with Prof. SG and Prof. AAR)','₹2.20 lakh',5),
(2,'Energy Generations from Moving Vehicles on Road','–','SS Industries, Bangalore','PI (with Prof. AAR)','₹5.106 lakh',6),

(3,'Aircraft wing morphing using bi-stable design of smart materials','2018–2019','Funding Mr. Agha Mukerjee for a visit to UK during February–March 2019',NULL,'GBP 5000.00',1),
(3,'Harvesting energy controlling high energy orbits in mechanical systems','2016–2017','Funding Mr. Aravind K for a visit to UK during April 2017',NULL,'GBP 6000.00',2),
(3,'DAAD Research Stay Award','2015–2016','Visited TU-Dortmund, Germany',NULL,'EUR 4500.00',3),
(3,'Multiple frequency energy generation','2014–2015','Funded Mr. P V Malaji to Swansea University-UK',NULL,'GBP 6000.00',4),
(3,'Low frequency energy generation','2013–2014','Visited UK with the fund',NULL,'GBP 6000.00',5),
(3,'Low frequency hybrid energy harvesting','2012–2013','Funded Mr. K Sai Karthik for his visit to UK',NULL,'GBP 6000.00',6);

DELETE FROM settings WHERE `key` LIKE 'projectspage_%';
INSERT INTO settings (`key`,`value`) VALUES
('projectspage_heading','Turning Research Into Engineering Solutions'),
('projectspage_intro','Our research projects explore challenging problems in structural dynamics, nonlinear systems, energy harvesting, smart structures and control. Through theoretical modelling, numerical simulation and experimental investigation, we develop solutions that connect fundamental research with real-world engineering applications.');
