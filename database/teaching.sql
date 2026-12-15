USE faruque_lab;

-- Teaching page (Figma frame "Teaching", 375:2155): course cards grouped by level
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  level ENUM('graduate','undergraduate') NOT NULL,
  code VARCHAR(30) NOT NULL,
  title VARCHAR(255) NOT NULL,
  syllabus_url VARCHAR(500) DEFAULT NULL,  -- "Syllabus" button; left inactive until filled in
  notes_url VARCHAR(500) DEFAULT NULL,     -- "Course Notes" link; left inactive until filled in
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
TRUNCATE courses;

-- Order = Figma reading order (left to right, top to bottom)
INSERT INTO courses (level,code,title,sort_order) VALUES
('graduate','AM5116','Structural Control',1),
('graduate','AM5030','Linear Dynamical Systems',2),
('graduate','AM5290','Dynamics of Structures',3),
('graduate','AM6291','Computational Structural Dynamics',4),
('graduate','AM5620','Theory of Plates and Shells',5),
('graduate','AM5400','Experimental Stress Analysis Lab',6),
('undergraduate','AM2200','Strength of Materials @ IIT-Palakkad',1),
('undergraduate','AM2200','Strength of Materials',2),
('undergraduate','AM1100','Engineering Mechanics',3),
('undergraduate','AM2540','Strength of Materials Laboratory',4);
