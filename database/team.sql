USE faruque_lab;

-- Current members shown as photo cards (post-docs, Ph.D., M.S.)
CREATE TABLE IF NOT EXISTS team_members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category ENUM('postdoc','phd','ms') NOT NULL,
  name VARCHAR(150) NOT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  photo_position VARCHAR(20) NOT NULL DEFAULT '50%', -- vertical crop of the photo
  research_area VARCHAR(255) DEFAULT NULL,
  research_problem TEXT DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

-- Alumni shown as numbered lists, grouped by programme
CREATE TABLE IF NOT EXISTS alumni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category ENUM('postdoc','phd','ms','mtech','dual') NOT NULL,
  details VARCHAR(500) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0
);

TRUNCATE team_members; TRUNCATE alumni;

INSERT INTO team_members (category,name,photo,research_area,research_problem,sort_order) VALUES
('postdoc','Dr. Sayyid Abdul Basith V','assets/images/team/sayyid-abdul-basith.jpg',NULL,NULL,1),
('phd','Gautham Vigneswar P.N.','assets/images/team/gautham-vigneswar.jpg','Design of morphing wing structures','Morphing wing structures adapt for optimal performance in different flight conditions and phases. Although enhancement of aerodynamic performance is the primary objective of this technology, designing them requires an inter-disciplinary effort ranging from aerodynamics, structures, state estimation and control. My research problem focuses on the wing-level design, analysis and testing of a variable camber wing with a morphing trailing edge that can be incorporated in fixed-wing UAV to enable short take-off and landing.',1),
('phd','Mohammad Dalroti','assets/images/team/mohammad-dalroti.jpg',NULL,NULL,2),
('phd','Shubhanshu Maheshwari','assets/images/team/shubhanshu-maheshwari.jpg',NULL,NULL,3),
('phd','Nurul Hassan Shah','assets/images/team/nurul-hassan-shah.jpg',NULL,NULL,4),
('phd','Pachipala Dharmateja','assets/images/team/pachipala-dharmateja.jpg',NULL,NULL,5),
('phd','Syed Shabbir Ahamed','assets/images/team/syed-shabbir-ahamed.jpg',NULL,NULL,6),
('phd','Sudipta Maity','assets/images/team/sudipta-maity.jpg',NULL,NULL,7),
('phd','Racherla Bhagya Lakshmi','assets/images/team/racherla-bhagya-lakshmi.jpg',NULL,NULL,8),
('ms','IDHAYA ROSHAN P','assets/images/team/idhaya-roshan.jpg','Data driven dynamics and Control',NULL,1);

INSERT INTO alumni (category,details,sort_order) VALUES
('postdoc','Dr. Reshma Liyakath',1),
('postdoc','Dr. Soumi Battacharyya, Assistant Professor, Department of Civil Engineering, GKCIET Malda, West Bengal',2),
('phd','Dr. Paulomi Mukherjee, Senior Engineer, Micron Technology, Inc., Hyderabad, India.',1),
('phd','Dr. Srimanta Lal De, Research Associate, IISc Bangalore, Bengaluru, India.',2),
('phd','Dr. Aravindan M, Scientist, CSIR-SERC, Chennai, India.',3),
('phd','Dr. Abhijeet Giri, Post-doctoral Fellow, Lublin University of Technology, Lublin, Poland.',4),
('phd','Dr. Deepak Kumar, Assistant Professor, Department of Mechanical Engineering, NIT Surathkal',5),
('phd','Dr. Rahul Kumar, Assistant Professor, School of Mechanical Sciences, IIT Bhubaneswar, India.',6),
('phd','Dr. Aghna Mukherjee, Assistant Professor, Department of Mechanical Engineering, IIT Kharagpur, India.',7),
('phd','Dr. Aravind Kumar, Research Fellow, Centre for Systems Modelling and Quantitative Biomedicine, University of Birmingham, UK.',8),
('phd','Dr. Rajarathinam M, Post-Doctoral Fellow, Lodz University of Technology , Poland.',9),
('phd','Dr. Pradeep V. Malaji, Associate Professor, B.L.D.E.A''s Dr P.G.H. College of Engineering and Technology, Bijapur, India.',10),
('ms','Rajasekar S, Assistant Engineer, Engineering Unit, IIT Madras.',1),
('ms','Uma Maheswaran, Project Associate, IIT Madras.',2),
('ms','Mohammad Reyaz Ahmad Vali, Caterpillar, Bengaluru, India.',3),
('ms','S. Hirenkumar Patel , Associate Engineer, Caterpillar, Bangalore, India.',4),
('ms','Mohammed Arshad Siddiqui, Research and Development, Mercedez Benz, Bengaluru, India.',5),
('ms','Jayachandran Warrier , Hindusthan Aeronautics Limited, Bengaluru, India.',6),
('ms','Deen Mohammad, Mercedes Benz, Bengaluru, India.',7),
('ms','Rohit Gurav, Lincoln Electric, Chennai, India',8),
('mtech','Sai Krishna Kubireddi, Engineer, Daikin',1),
('mtech','Basal Thomas, Assistant manager, R&D - NVH, TVS Motors',2),
('mtech','Rushikesh Pravin Shinde , Engineer, John Deere, Pune, Maharashtra, India.',3),
('mtech','Vinothkrishnan V, Scientist D, Naval Physical and Oceanographic Lab, DRDO, Kochi.',4),
('mtech','Dipak Sagar, Inertial Systems, Indian Space Research Organization, Thiruvananthapuram, India.',5),
('mtech','Vyshak.',6),
('mtech','Shankul Chauhan, C0-Founder, Wheeley.',7),
('mtech','Mohamed Salman Pettiwala, General Electric, Bengaluru, India.',8),
('mtech','Divya Prakash, Lincoln Electric, Chennai, India.',9),
('mtech','Nishant Markad, Digital Design Engineer, Eaton, Pune, Maharashtra, India',10),
('dual','Sachin Sagar, Bajaj Auto Ltd., Pune.',1),
('dual','C. Afeef, Overdick, Malaysia.',2),
('dual','Kadali Praveen Kumar.',3),
('dual','Ch. Madhav , Amadasoft, Chennai, India.',4),
('dual','Suraj Gupta.',5),
('dual','Anwaya Anil, Jaguar Land Rover, Bengaluru, India.',6),
('dual','Harsh',7);

UPDATE team_members SET photo_position='22%' WHERE name LIKE 'Gautham%';
UPDATE team_members SET photo_position='20%' WHERE name LIKE '%Basith%';
UPDATE team_members SET photo_position='0%'  WHERE name LIKE 'Syed%';
