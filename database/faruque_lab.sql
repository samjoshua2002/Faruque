-- Faruque lab website: complete database (all tables + data).
-- Import this one file (phpMyAdmin > Import, or: mysql -u root < database/faruque_lab.sql).
-- It creates the `faruque_lab` database if missing and replaces its tables.
-- admins: one account "admin" with a temporary password that must be changed at first sign-in.
--   Forgot it? On the server run: php tools/admin-user.php admin  (prints a new temporary password).
-- Empty on purpose: contact_enquiries (contact form), admin_activity and login_attempts (filled by the admin panel).


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `faruque_lab` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `faruque_lab`;
DROP TABLE IF EXISTS `about_awards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `about_awards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year_label` varchar(40) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `about_awards` WRITE;
/*!40000 ALTER TABLE `about_awards` DISABLE KEYS */;
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (1,'2018','Young Scientist Award, Institute of Smart Structures and Systems—IISc Bangalore',1);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (2,'2018','Institute Research and Development Award – IIT Madras',2);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (3,'2017','Young Faculty Recognition Award – IIT Madras',3);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (4,'2015 – 2016','DAAD Research exchange Award',4);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (5,'2014 – 2024','Associate Fellow, Indian National Academy of Engineering, India',5);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (6,'2014','Young Engineer Award, Indian National Academy of Engineering, India',6);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (7,'2009','Newton International Fellowship, Royal Society, UK',7);
INSERT INTO `about_awards` (`id`, `year_label`, `title`, `sort_order`) VALUES (8,'2008','Centenary Fellowship, Indian Institute of Science – Bangalore',8);
/*!40000 ALTER TABLE `about_awards` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `about_specializations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `about_specializations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `about_specializations` WRITE;
/*!40000 ALTER TABLE `about_specializations` DISABLE KEYS */;
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (1,'Structural Dynamics',1);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (2,'Nonlinear Vibrations',2);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (3,'Energy Harvesting',3);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (4,'Smart Structures',4);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (5,'Vibration Control',5);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (6,'Reduced Order Modelling',6);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (7,'Nonlinear Control',7);
INSERT INTO `about_specializations` (`id`, `title`, `sort_order`) VALUES (8,'Distributed Parameter Systems',8);
/*!40000 ALTER TABLE `about_specializations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `about_timeline`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `about_timeline` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year_label` varchar(40) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `about_timeline` WRITE;
/*!40000 ALTER TABLE `about_timeline` DISABLE KEYS */;
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (1,'Present','Dr. V. Ramamurthi Faculty Fellow; Vice President, ACDOS, India',NULL,1);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (2,'2022','Promoted to Professor (November)',NULL,2);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (3,'2018','IIT Madras Young Faculty Recognition Award',NULL,3);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (4,'2017','Promoted to Associate Professor',NULL,4);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (5,'2014','INAE Young Engineer Award',NULL,5);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (6,'2012','Founded the Vibration Energy Harvesting and Control Lab',NULL,6);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (7,'2011–Present','Joined IIT Madras as Assistant Professor (December)',NULL,7);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (8,'2010 – 2011','Newton International Fellow, Swansea University, UK',NULL,8);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (9,'2009 – 2010','Postdoctoral Research Fellow, CRAN-CNRS, Nancy, France',NULL,9);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (10,'2008 - 2009','Centenary Research Associate, IISc Bangalore',NULL,10);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (11,'2003 - 2008','Ph.D. — Indian Institute of Science Bangalore','semi-active control of earthquake-induced vibrations using MR dampers',11);
INSERT INTO `about_timeline` (`id`, `year_label`, `title`, `subtitle`, `sort_order`) VALUES (12,'2003','B.E. in Civil Engineering, Jadavpur University, Kolkata',NULL,12);
/*!40000 ALTER TABLE `about_timeline` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `admin_activity`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_activity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `details` varchar(255) NOT NULL DEFAULT '',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `admin_activity` WRITE;
/*!40000 ALTER TABLE `admin_activity` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_activity` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `display_name` varchar(100) NOT NULL DEFAULT '',
  `password_hash` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` (`id`, `username`, `display_name`, `password_hash`, `must_change_password`, `is_active`, `last_login_at`, `last_login_ip`, `password_changed_at`, `created_at`) VALUES (1,'admin','','y$Y5XJSDld5R3W0edXSA8hKeXGl3gKnzwVyajp4UU0QcwOEsxhNMI62',1,1,'2026-12-15 23:43:49','::1','2026-12-15 23:38:08','2026-12-15 23:37:44');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `alumni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `alumni` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` enum('postdoc','phd','ms','mtech','dual') NOT NULL,
  `details` varchar(500) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `alumni` WRITE;
/*!40000 ALTER TABLE `alumni` DISABLE KEYS */;
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (1,'postdoc','Dr. Reshma Liyakath',1);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (2,'postdoc','Dr. Soumi Battacharyya, Assistant Professor, Department of Civil Engineering, GKCIET Malda, West Bengal',2);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (3,'phd','Dr. Paulomi Mukherjee, Senior Engineer, Micron Technology, Inc., Hyderabad, India.',1);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (4,'phd','Dr. Srimanta Lal De, Research Associate, IISc Bangalore, Bengaluru, India.',2);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (5,'phd','Dr. Aravindan M, Scientist, CSIR-SERC, Chennai, India.',3);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (6,'phd','Dr. Abhijeet Giri, Post-doctoral Fellow, Lublin University of Technology, Lublin, Poland.',4);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (7,'phd','Dr. Deepak Kumar, Assistant Professor, Department of Mechanical Engineering, NIT Surathkal',5);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (8,'phd','Dr. Rahul Kumar, Assistant Professor, School of Mechanical Sciences, IIT Bhubaneswar, India.',6);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (9,'phd','Dr. Aghna Mukherjee, Assistant Professor, Department of Mechanical Engineering, IIT Kharagpur, India.',7);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (10,'phd','Dr. Aravind Kumar, Research Fellow, Centre for Systems Modelling and Quantitative Biomedicine, University of Birmingham, UK.',8);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (11,'phd','Dr. Rajarathinam M, Post-Doctoral Fellow, Lodz University of Technology , Poland.',9);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (12,'phd','Dr. Pradeep V. Malaji, Associate Professor, B.L.D.E.A\'s Dr P.G.H. College of Engineering and Technology, Bijapur, India.',10);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (13,'ms','Rajasekar S, Assistant Engineer, Engineering Unit, IIT Madras.',1);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (14,'ms','Uma Maheswaran, Project Associate, IIT Madras.',2);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (15,'ms','Mohammad Reyaz Ahmad Vali, Caterpillar, Bengaluru, India.',3);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (16,'ms','S. Hirenkumar Patel , Associate Engineer, Caterpillar, Bangalore, India.',4);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (17,'ms','Mohammed Arshad Siddiqui, Research and Development, Mercedez Benz, Bengaluru, India.',5);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (18,'ms','Jayachandran Warrier , Hindusthan Aeronautics Limited, Bengaluru, India.',6);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (19,'ms','Deen Mohammad, Mercedes Benz, Bengaluru, India.',7);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (20,'ms','Rohit Gurav, Lincoln Electric, Chennai, India',8);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (21,'mtech','Sai Krishna Kubireddi, Engineer, Daikin',1);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (22,'mtech','Basal Thomas, Assistant manager, R&D - NVH, TVS Motors',2);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (23,'mtech','Rushikesh Pravin Shinde , Engineer, John Deere, Pune, Maharashtra, India.',3);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (24,'mtech','Vinothkrishnan V, Scientist D, Naval Physical and Oceanographic Lab, DRDO, Kochi.',4);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (25,'mtech','Dipak Sagar, Inertial Systems, Indian Space Research Organization, Thiruvananthapuram, India.',5);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (26,'mtech','Vyshak.',6);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (27,'mtech','Shankul Chauhan, C0-Founder, Wheeley.',7);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (28,'mtech','Mohamed Salman Pettiwala, General Electric, Bengaluru, India.',8);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (29,'mtech','Divya Prakash, Lincoln Electric, Chennai, India.',9);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (30,'mtech','Nishant Markad, Digital Design Engineer, Eaton, Pune, Maharashtra, India',10);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (31,'dual','Sachin Sagar, Bajaj Auto Ltd., Pune.',1);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (32,'dual','C. Afeef, Overdick, Malaysia.',2);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (33,'dual','Kadali Praveen Kumar.',3);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (34,'dual','Ch. Madhav , Amadasoft, Chennai, India.',4);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (35,'dual','Suraj Gupta.',5);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (36,'dual','Anwaya Anil, Jaguar Land Rover, Bengaluru, India.',6);
INSERT INTO `alumni` (`id`, `category`, `details`, `sort_order`) VALUES (37,'dual','Harsh',7);
/*!40000 ALTER TABLE `alumni` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `contact_enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_enquiries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `referrer` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_starred` tinyint(1) NOT NULL DEFAULT 0,
  `admin_note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`),
  KEY `is_read` (`is_read`),
  KEY `ip_address` (`ip_address`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `contact_enquiries` WRITE;
/*!40000 ALTER TABLE `contact_enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_enquiries` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `level` enum('graduate','undergraduate') NOT NULL,
  `code` varchar(30) NOT NULL,
  `title` varchar(255) NOT NULL,
  `syllabus_url` varchar(500) DEFAULT NULL,
  `notes_url` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (1,'graduate','AM5116','Structural Control',NULL,NULL,1,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (2,'graduate','AM5030','Linear Dynamical Systems',NULL,NULL,2,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (3,'graduate','AM5290','Dynamics of Structures',NULL,NULL,3,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (4,'graduate','AM6291','Computational Structural Dynamics',NULL,NULL,4,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (5,'graduate','AM5620','Theory of Plates and Shells',NULL,NULL,5,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (6,'graduate','AM5400','Experimental Stress Analysis Lab',NULL,NULL,6,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (7,'undergraduate','AM2200','Strength of Materials @ IIT-Palakkad',NULL,NULL,1,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (8,'undergraduate','AM2200','Strength of Materials',NULL,NULL,2,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (9,'undergraduate','AM1100','Engineering Mechanics',NULL,NULL,3,1);
INSERT INTO `courses` (`id`, `level`, `code`, `title`, `syllabus_url`, `notes_url`, `sort_order`, `is_active`) VALUES (10,'undergraduate','AM2540','Strength of Materials Laboratory',NULL,NULL,4,1);
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `username` varchar(60) NOT NULL DEFAULT '',
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `ip_time` (`ip_address`,`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `login_attempts` WRITE;
/*!40000 ALTER TABLE `login_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_attempts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `nav_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nav_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(80) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `in_header` tinyint(1) NOT NULL DEFAULT 1,
  `in_footer` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `nav_links` WRITE;
/*!40000 ALTER TABLE `nav_links` DISABLE KEYS */;
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (1,'About','pages/about.php',1,1,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (2,'Research','pages/research.php',2,1,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (3,'Project and Funding','pages/projects.php',3,1,0);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (4,'Projects','pages/projects.php',4,0,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (5,'Publications','pages/publications.php',5,1,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (6,'Facilities','pages/facilities.php',6,1,0);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (7,'Research Team','pages/team.php',7,1,0);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (8,'Research Group','pages/team.php',8,0,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (9,'Teaching','pages/teaching.php',9,1,1);
INSERT INTO `nav_links` (`id`, `label`, `url`, `sort_order`, `in_header`, `in_footer`) VALUES (10,'Contact','pages/contact.php',10,1,1);
/*!40000 ALTER TABLE `nav_links` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `project_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `title_label` varchar(100) NOT NULL DEFAULT 'Project Title',
  `show_role` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `project_categories` WRITE;
/*!40000 ALTER TABLE `project_categories` DISABLE KEYS */;
INSERT INTO `project_categories` (`id`, `title`, `title_label`, `show_role`, `sort_order`) VALUES (1,'Sponsored Research Projects','Project Title',1,2);
INSERT INTO `project_categories` (`id`, `title`, `title_label`, `show_role`, `sort_order`) VALUES (2,'Industrial Consultancy','Project Title',1,3);
INSERT INTO `project_categories` (`id`, `title`, `title_label`, `show_role`, `sort_order`) VALUES (3,'International Funding','Project / Research Title',0,4);
/*!40000 ALTER TABLE `project_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `duration` varchar(60) DEFAULT NULL,
  `sponsor` varchar(255) DEFAULT NULL,
  `role` varchar(150) DEFAULT NULL,
  `amount` varchar(60) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `fk_projects_category` FOREIGN KEY (`category_id`) REFERENCES `project_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (1,1,'Integrated multisource flexible piezoelectric energy harvester for aerospace applications (under review)','2022–2025','Materials Panel, ARDB-DRDO','PI','₹49.91 lakh',1,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (2,1,'Design, Optimization and Development of Composite Anti-Vibration Mount 1200 (CAVM1200) (under review)','2022–2024','NPOL-DRDO','PI (with Prof. AAR)','₹32.5 lakh',2,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (3,1,'Support for Sustaining Research','2020–2021','IIT Madras','PI (with Prof. AAR)','₹8.0 lakh',3,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (4,1,'Analytical and experimental studies on PDE control of structures','2016–2019','ARDB, DRDO','PI','₹34.14 lakh',4,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (5,1,'Studies on multi-frequency energy harvesting','2016–2019','DST','PI','₹30.90 lakh',5,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (6,1,'Hybrid energy harvesting','2013–2016','NSFG, IITM','PI','₹22.5 lakh',6,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (7,1,'Modelling and analysis of mistuned rotor blades (CoPT project)','2017–2021','GTRE, DRDO','PI (with Prof. AAR and Prof. SG)','₹86.2990 lakh',7,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (8,1,'Morphing wing design using smart composites (CoPT project)','2017–2022','ADE, DRDO','Co-PI (with Prof. AAR (PI) and Prof. SK)','₹220.00 lakh',8,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (9,1,'Design and development of magnetostrictive based magnetoelectric (ME) sensors for landmine detection','2018–2021','DRDO','Co-PI (with Prof. AAR as PI)','₹48.50 lakh',9,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (10,1,'Bladeless smart wind energy harvesters','2018–2021','DST','Co-PI (with Prof. SS and Prof. SG (PI))','₹30.96 lakh',10,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (11,2,'Dynamic Modelling and Modal Analysis of Electronic Power Steering System','2022–2023','NSK-RANE','Co-PI (with Prof. AAR (PI))','Proposed',1,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (12,2,'FEA TECHNICAL SUPPORT FOR CFRP','2019–2021','Bharat Electronics Limited','Co-PI (with Prof. PR (PI) and Prof. AAR)','₹32.5 lakh',2,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (13,2,'Numerical studies on automotive steering system','2017–2022','NSK-RANE','Co-PI (with Prof. AAR (PI))','₹43.36 lakh',3,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (14,2,'Optimization of AUSC safety valve through flow dynamics and combined structural and thermal analysis','2016–2017','BHEL','Co-PI (with Prof. DC (ME), Prof. SG and Prof. AAR)','₹6.21 lakh',4,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (15,2,'Stress Analysis of lower weight optimized flap design for quick closing non return valve','Completed (2016)','BHEL','Co-PI (with Prof. SG and Prof. AAR)','₹2.20 lakh',5,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (16,2,'Energy Generations from Moving Vehicles on Road','–','SS Industries, Bangalore','PI (with Prof. AAR)','₹5.106 lakh',6,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (17,3,'Aircraft wing morphing using bi-stable design of smart materials','2018–2019','Funding Mr. Agha Mukerjee for a visit to UK during February–March 2019',NULL,'GBP 5000.00',1,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (18,3,'Harvesting energy controlling high energy orbits in mechanical systems','2016–2017','Funding Mr. Aravind K for a visit to UK during April 2017',NULL,'GBP 6000.00',2,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (19,3,'DAAD Research Stay Award','2015–2016','Visited TU-Dortmund, Germany',NULL,'EUR 4500.00',3,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (20,3,'Multiple frequency energy generation','2014–2015','Funded Mr. P V Malaji to Swansea University-UK',NULL,'GBP 6000.00',4,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (21,3,'Low frequency energy generation','2013–2014','Visited UK with the fund',NULL,'GBP 6000.00',5,1);
INSERT INTO `projects` (`id`, `category_id`, `title`, `duration`, `sponsor`, `role`, `amount`, `sort_order`, `is_active`) VALUES (22,3,'Low frequency hybrid energy harvesting','2012–2013','Funded Mr. K Sai Karthik for his visit to UK',NULL,'GBP 6000.00',6,1);
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `publications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `publications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `authors` varchar(500) DEFAULT NULL,
  `venue` varchar(500) DEFAULT NULL,
  `year` smallint(6) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `publications` WRITE;
/*!40000 ALTER TABLE `publications` DISABLE KEYS */;
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (1,'Design optimization of hybrid bistable symmetric laminate using machine learning','P Mukherjee, B Sahu, A Arockiarajan, SF Ali','Mechanics of Advanced Materials and Structures 33 (1), 2488512',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:bnK-pcrLprsC',1,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (2,'A Review on Multi-source Micro Energy Generators','S Maheshwari, S Maity, SF Ali','Journal of the Indian Institute of Science, 1-41',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:-_dYPAW6P2MC',2,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (3,'Experimental characterisation of nonsmooth dynamics in a vibro-impact energy harvesting system','S Maheshwari, S Faruque Ali','Smart Materials and Structures 35 (10), 105036',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:35r97b3x0nAC',3,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (4,'A thermodynamically consistent electro-viscoelastic model for dielectric elastomers with application to thin-walled balloon dynamics','NH Shah, SF Ali','International Journal of Solids and Structures, 114347',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:evX43VCCuoAC',4,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (5,'Characterizing Bistable Laminate Using Fatigue Analysis and Acoustic Emission','P Mukherjee, B Sahu, A Arockiarajan, SF Ali','Advances in Nonlinear Dynamics: Proceedings of the Fourth International …',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ZfRJV9d4-WMC',5,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (6,'Multiple-viscoelastic layers for tailored damping in hybrid composite plates','D Pachipala, SF Ali, A Arockiarajan','Acta Mechanica, 1-28',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:2KloaMYe4IUC',6,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (7,'Nonlinear Dynamics and Chaos Prediction in a Coupled Two-Cylinder Bistable VIV Harvester','S Maity, SF Ali, G Litak','International Mechanical Engineering Congress and Exposition-India 90103 …',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:fEOibwPWpKIC',7,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (8,'Energy transfer, multistability, and chaos in coupled vortex-induced vibration harvesters: a semi-analytical approach','S Maity, G Litak, SF Ali','Nonlinear Dynamics 114 (17), 1098',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:tzM49s52ZIMC',8,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (9,'Hybrid nanogenerator–hydrogel system for in vivo electrically stimulated angiogenesis and wound healing in a CAM model','SA Basith, RS Babu, S Sudhakar, SF Ali, A Arockiarajan','Chemical Engineering Journal, 180227',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:tKAzc9rXhukC',9,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (10,'Superiority of frequency-domain stability analysis for low-order harmonic balance solutions','SL De, SF Ali','European Journal of Mechanics-A/Solids, 106310',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:NJ774b8OgUMC',10,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (11,'Performance enhancement of a coupled magneto-mechanical harvester through impact','S Maity, SF Ali, G Litak','Chaos: An Interdisciplinary Journal of Nonlinear Science 36 (7)',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:kzcrU_BdoSEC',11,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (12,'Visco-hyperelastic Model for Soft Elastomers Based on Power-Law Micro–Macro Transition','NH Shah, SF Ali','Macromolecules 59 (10), 5891-5906',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:hkOj_22Ku90C',12,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (13,'Poynting effect in soft elastic and dielectric solids','NH Shah, SF Ali','AIP Conference Proceedings 3467 (1), 020011',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:PR6Y55bgFSsC',13,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (14,'Multistable energy harvesting from hybrid bistable symmetric laminates','P Mukherjee, A Arockiarajan, SF Ali','Composite Structures, 120294',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:5awf1xo2G04C',14,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (15,'Nonlinear dynamics of a vertical cantilever beam under biaxial base excitation','S Maheshwari, S Banerjee, SF Ali','Journal of Computational and Nonlinear Dynamics 21 (3), 034501',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_B80troHkn4C',15,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (16,'A flexible sandwich structure skin for camber morphing wing','PN Gautham Vigneswar, SF Ali, A Arockiarajan','Journal of Sandwich Structures & Materials 28 (3), 439-462',2026,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Mojj43d5GZwC',16,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (17,'Lead‐Free Perovskites for Piezoelectric–Triboelectric Energy Harvesting and Sensing Applications: A Comprehensive Review','SA Basith, A Chandrasekhar, SF Ali, A Arockiarajan','Advanced Sustainable Systems 9 (12), e01128',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:eMMeJKvmdy0C',17,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (18,'A nonlinear energy sink with variable magnetic coupling: MH Dalroti, SF Ali','MH Dalroti, SF Ali','Nonlinear Dynamics 113 (20), 27247-27274',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:HE397vMXCloC',18,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (19,'Studies on damping characteristics of hybrid composites','P Dharmateja, SF Ali, A Arockiarajan','Polymer Composites 46, S695-S724',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:5ugPr518TE4C',19,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (20,'Design Study of Camber Morphing Wing With Aerodynamic Sliding Skin','PN Gautham Vigneswar, SF Ali, A Arockiarajan','International Mechanical Engineering Congress and Exposition-India 89176 …',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:tkaPQYYpVKoC',20,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (21,'Dynamics of cantilever hybrid bistable laminate: Experimental and theoretical studies','P Mukherjee, SL De, A Arunachalakasi, SF Ali','Journal of Intelligent Material Systems and Structures 36 (14), 979-995',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:WA5NYHcadZ8C',21,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (22,'Characterizing Bistable Laminate Using Fatigue Analysis and Acoustic Emission Data','P Mukherjee, B Sahu, A Arockiarajan, SF Ali','International Nonlinear Dynamics Conference, 59-67',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_Re3VWB3Y0AC',22,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (23,'Comparative Analysis of Energy Harvesting from Hybrid Bistable Symmetric Laminates Using Piezoelectric Patches','P Mukherjee, A Arockiarajan, SF Ali','International Nonlinear Dynamics Conference, 49-59',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:uLbwQdceFCQC',23,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (24,'Double pendulum response with energy transfer','G Litak, M Borowiec, M Fronc, M Przybylska-Fronc, J Margielewicz, ...','The European Physical Journal Special Topics, 1-9',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:XiVPGOgt02cC',24,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (25,'A constitutive framework for modelling elastomers, soft tissues and liquid crystal elastomers','N Hassan Shah, S Faruque Ali','Proceedings of the Royal Society A 481 (2312), 20250017',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:olpn-zPbct0C',25,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (26,'Study of the complete fusion dynamics in the interaction of 14N+ 165Ho: Measurement of some excitation functions','H Vardhan, A Agarwal, AK Jashwal, S Gangwar, MF Khan, M Kumar, ...','Proceedings of the DAE Symp. on Nucl. Phys 69, 641',2025,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Y5dfb0dijaUC',26,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (27,'Role of inertial nonlinearity and coupling stiffness on a series of coupled harvesters','SL De, A Muralidharan, SF Ali','Applied Mathematical Modelling 136, 115631',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:eflP2zaiRacC',27,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (28,'54 Modeling and simulation of piezoelectric and pyroelectric hybrid energy harvesting through the bi-metallic beam','T Umamaheshwaran, R Liyakath, SF Alia','Intelligent Computation and Analytics on Sustainable Energy and Environment …',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:kRWSkSYxWN8C',28,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (29,'40 A study on tuning criterion, design parameters and performance of a nonlinear energy harvesting dynamic vibration absorber attached to SDOF system','S Bhattacharyya, SF Ali','Intelligent Computation and Analytics on Sustainable Energy and Environment …',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:q3oQSFYPqjQC',29,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (30,'A hyperelastic strain energy function for isotropic rubberlike materials','NH Shah, SF Ali','International Journal of Mechanical Sciences 279, 109472',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:eJXPG6dFmWUC',30,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (31,'Dynamics of bistable composite plates','P Mukherjee, A Mukherjee, A Arockiarajan, SF Ali','International Journal of Non-Linear Mechanics 165, 104767',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:VOx2b1Wkg3QC',31,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (32,'Potential of coupled array harvester in enhanced energy harvesting','SL De, SF Ali','Philosophical Transactions A 382 (2281), 20230318',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:BrmTIyaxlBUC',32,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (33,'Energy generation through a hybrid energy harvester under random excitation','M Rajarathinam, J Awrejcewicz, SF Ali','International Journal of Mechanical Sciences 273, 109187',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:LPZeul_q3PIC',33,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (34,'A Vibro-Impact Oscillator-Based Energy','S Maheshwari, A Muralidharan, SF Ali, G Litak','Perspectives in Dynamical Systems I—Applications: DSTA, Łódź, Poland …',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:SdhP9T11ey4C',34,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (35,'Reduced-Order Dynamics','P Mukherjee, A Mukherjee, A Arockiarajan, SF Ali','Advances in Theoretical and Applied Mechanics: Proceedings of ISTAM 2022, 165',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:9vf0nzSNQJEC',35,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (36,'A novel design of an array of pendulum-based electromagnetic broadband vibration energy harvester','M Rajarathinam, J Awrejcewicz, SF Ali','Mechanical Systems and Signal Processing 208, 110955',2024,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:5Ul4iDaHHb8C',36,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (37,'Coupled piezo-multiple electromagnetic energy harvesting','M Rajarathinam, M Aravindan, V Vinothkrishnan, SF Ali','Mechanics of Advanced Materials and Structures 30 (23), 4882-4901',2023,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:08ZZubdj9fEC',37,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (38,'Perovskites capped with carbon nanotube and graphene to generate efficient charge extraction and slow recombination for a highly stable device','R Liyakath, SF Ali','Electrochimica Acta 463, 142812',2023,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:geHnlv5EZngC',38,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (39,'Characterizing harmonic and subharmonic solutions of the bi-stable piezoelectric harvester with a modified Harmonic Balance approach','AM Giri, SF Ali, A Arockiarajan','Mechanical Systems and Signal Processing 198, 110437',2023,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:B3FOqHPlNUQC',39,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (40,'Multifunctional flexible perovskites with carbon nanotube/PC71BM stack for effective charge extraction and slow recombination phenomena','R Liyakath, SF Ali','Journal of Materials Science: Materials in Electronics 34 (24), 1720',2023,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:8AbLer7MMksC',40,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (41,'Evaluating access to key emergency surgery procedures in the UK: a protocol: 205','A Chandiramani, J Cairney-Hill, A Easwaran, SK Sagoo, J Convill, ...','Annals of the Royal College of Surgeons of England 105, S26',2023,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:wbdj-CoPYUoC',41,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (42,'Reduced-Order Dynamics of MFC-Actuated Plate','P Mukherjee, A Mukherjee, A Arockiarajan, S Faruque Ali','International conference Congress of the Indian Society of Theoretical and …',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:JoZmwDi-zQgC',42,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (43,'Nonlinear Dynamics of Bistable Piezoelectric Harvester with Symmetric Elastic Constraints','S Maheshwari, A Muralidharan, SF Ali','International conference Congress of the Indian Society of Theoretical and …',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:fQNAKQ3IYiAC',43,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (44,'Workspace Evolution of Hard Magnetic Soft Elastica','J Swetha, G Tamadapu, SF Ali','Smart Materials, Adaptive Structures and Intelligent Systems 86274, V001T06A003',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:vRqMK49ujn8C',44,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (45,'Array enhanced stochastic resonance for augmented energy harvesting','M Aravindan, SF Ali','Communications in Nonlinear Science and Numerical Simulation 111, 106476',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:dshw04ExmUIC',45,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (46,'Energy harvesting: materials, structures and methods','PV Malaji, SF Ali, G Litak','The European Physical Journal Special Topics 231 (8), 1355-1358',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:u9iWguZQMMsC',46,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (47,'Influence of asymmetric potential on multiple solutions of the bi-stable piezoelectric harvester','AM Giri, SF Ali, A Arockiarajan','The European Physical Journal Special Topics 231 (8), 1443-1464',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:uWQEDVKXjbEC',47,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (48,'Broadband power generation using an array of bistable harvesters','A Muralidharan, SF Ali','The European Physical Journal Special Topics 231 (8), 1491-1503',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:SP6oXDckpogC',48,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (49,'Nonlinear dynamics and control of helicopter ground resonance','J Warrier, SF Ali','Journal of Vibration and Control 28 (11-12), 1486-1501',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:b0M2c_1WBrUC',49,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (50,'Stochastic reduced order modelling and analysis of rotating bladed discs','R Kumar, SF Ali, S Gupta','Proceedings: Mathematical, Physical and Engineering Sciences 478 (2260), 1-27',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:p2g8aNsByqUC',50,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (51,'Piezoelectric unimorph and bimorph cantilever configurations: Design guidelines and strain assessment','AM Giri, SF Ali, A Arockiarajan','Smart Materials and Structures 31 (3), 035003',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:KxtntwgDAa4C',51,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (52,'Aerodynamic study of single corrugated variable-camber morphing aerofoil concept','K Dhileep, D Kumar, PNG Vigneswar, P Soni, S Ghosh, SF Ali, ...','The Aeronautical Journal 126 (1296), 316-344',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:P5F9QuxV20EC',52,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (53,'Energy Harvesting: Materials, Structures and Methods','G Litak, SF Ali','Springer',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:4fKUyHm3Qg0C',53,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (54,'Optimal distributed actuator design for control of beams','D Mohommad, SF Ali','IFAC-PapersOnLine 55 (1), 673-678',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Tiz5es2fbqcC',54,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (55,'Dynamics of Bi-stable energy harvesters with delayed feedback control','SL De, SF Ali','IFAC-PapersOnLine 55 (1), 411-416',2022,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:XiSMed-E-HIC',55,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (56,'A Vibro-Impact Oscillator-Based Energy Harvester','S Maheshwari, A Muralidharan, SF Ali, G Litak','Dynamical Systems Theory and Applications, 369-386',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:D_sINldO8mEC',56,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (57,'Static condensation based reduced order modelling of stochastically parametered large ordered systems','R Kumar, SF Ali, S Gupta','Probabilistic Engineering Mechanics 66, 103166',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:nb7KW1ujOQ8C',57,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (58,'Theoretical and experimental studies on large deflection analysis of double corrugated cantilever structures','D Kumar, SF Ali, A Arockiarajan','International Journal of Solids and Structures 228, 111126',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:xtRiw3GOFMkC',58,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (59,'Dynamics of symmetric and asymmetric potential well-based piezoelectric harvesters: A comprehensive review','AM Giri, SF Ali, A Arockiarajan','Journal of Intelligent Material Systems and Structures 32 (17), 1881-1947',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:zA6iFVUQeVQC',59,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (60,'Theoretical Investigations on an Internally Resonant Piezoelectric Energy Harvester','A Muralidharan, SF Ali','Advances in Nonlinear Dynamics: Proceedings of the Second International …',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:OU6Ihb5iCvQC',60,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (61,'Magnetic actuation of switchable bistable structures: a numerical study','A Mukherjee, S Sudersan, SF Ali, A A','Smart Materials and Structures 30 (7), 075025',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:NhqRSupF_l8C',61,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (62,'Study on Control of Chaotic Systems','SL De, SF Ali','Advances in Nonlinear Dynamics: Proceedings of the Second International …',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:UxriW0iASnsC',62,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (63,'Exploring 1: 3 internal resonance for broadband piezoelectric energy harvesting','M Aravindan, SF Ali','Mechanical Systems and Signal Processing 153, 107493',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ZHo1McVdvXMC',63,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (64,'Modeling of the snap-through of a hybrid bistable laminate by a magnetic force field','A Mukherjee, S Sridhar, SF Ali, A Arockiarajan','Active and Passive Smart Structures and Integrated Systems XV 11588, 119-125',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:abG-DnoFyZgC',64,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (65,'Hybrid bistable composite laminates for structural assemblies: A numerical and experimental study','A Mukherjee, SF Ali, A Arockiarajan','Composite Structures 260, 113467',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:D03iK_w7-QYC',65,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (66,'Parametric uncertainty and random excitation in energy harvesting dynamic vibration absorber','M Rajarathinam, SF Ali','ASCE-ASME Journal of Risk and Uncertainty in Engineering Systems, Part B …',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:EUQCXRtRnyEC',66,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (67,'Studies on large deflection of geometrically nonlinear corrugated structures','D Kumar, SF Ali, A Arockiarajan','Acta Mechanica 232 (2), 461-482',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:fPk4N6BV_jEC',67,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (68,'Uncertainty quantification of bladed disc systems using data driven stochastic reduced order models','R Kumar, SF Ali, S Jeyaraman, S Gupta','International Journal of Mechanical Sciences 190, 106011',2021,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:HoB7MX3m0LUC',68,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (69,'Design of a flow control device using a special class of hybrid symmetric bistable laminates in clamped boundary condition','A Mukherjee, A Mundwaik, SF Ali, A Arockiarajan','Recent Advances in Computational Mechanics and Simulations: Volume-II: Nano …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:a0OBvERweLwC',69,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (70,'Design of a Nonlinear Energy Harvesting Dynamic Vibration Absorber','S Bhattacharyya, SF Ali','Recent Advances in Computational Mechanics and Simulations: Volume-II: Nano …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:cFHS6HbyZ2cC',70,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (71,'Harvesting energy from a series of harvesters','M Reyaz Ahmad Vali, S Faruque Ali','Recent Advances in Computational Mechanics and Simulations: Volume-II: Nano …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:dfsIfKJdRG4C',71,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (72,'Analysis of Stepped Beam Using Reduced Order Models','R Kumar, S Gupta, SF Ali','Advances in Structural Vibration: Select Proceedings of ICOVP 2017, 21-33',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:rO6llkc54NcC',72,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (73,'ROM integrated vibration control of stochastically parametered flexible structures','H Patel, R Kumar, SF Ali','2020 59th Annual Conference of the Society of Instrument and Control …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:pqnbT2bcN3wC',73,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (74,'Stochastic modelling and analysis of rotating bladed discs','R Kumar, S Gupta, SF Ali','Turbo Expo: Power for Land, Sea, and Air 84225, V10BT28A009',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:yD5IFk8b50cC',74,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (75,'Factors associated with recurrent diabetic ketoacidosis (DKA)','H Barseem, S Ali, R Hardman, P Momoh, J Reid, S Ghosh','DIABETIC MEDICINE 37, 69-69',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:sSrBHYA8nusC',75,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (76,'Broadband Piezoelectric Energy Harvesting Using an Array of Mistuned Inverted Cantilever Beams','M Aravindan, SF Ali','Advances in Rotor Dynamics, Control, and Structural Health Monitoring …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:4OULZ7Gr8RgC',76,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (77,'Analysis of tristable energy harvesters under random excitations','A Kumar, SF Ali, A Arockiarajan','Advances in Rotor Dynamics, Control, and Structural Health Monitoring …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:u_35RYKgDlwC',77,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (78,'A nonlinear hybrid energy harvester','M Rajarathinam, PV Malaji, SF Ali','Advances in Rotor Dynamics, Control, and Structural Health Monitoring …',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:SeFeTyx0c_EC',78,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (79,'Modeling of integrated shape memory alloy and Macro-Fiber Composite actuated trailing edge','A Mukherjee, S Faruque Ali, A Arockiarajan','Smart materials and structures 29 (8), 085005',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:M05iB0D1s5AC',79,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (80,'Design and conception of a trailing edge morphing wing concept with bistable composite skin','A Mukherjee, D Kumar, SF Ali, A Arockiarajan','Active and Passive Smart Structures and Integrated Systems XIV 11376, 497-506',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:g5m5HwL7SMYC',80,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (81,'Modeling and design of a class of hybrid bistable symmetric laminates with cantilever boundary configuration','A Mukherjee, MI Friswell, SF Ali, A Arockiarajan','Composite Structures 239, 112019',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:2P1L_qKh6hAC',81,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (82,'Numerical study of camber morphing in NACA0012 airfoil','K Dhileep, D Kumar, S Ghosh, S Faruque Ali, A A','AIAA Aviation 2020 Forum, 2781',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:PELIpwtuRlgC',82,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (83,'Magnetic actuation of switchable bistable structures: A numerical study','SS Aghna Mukherjee, SF Ali, A Arockiarajan','',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:CHSYGLWDkRkC',83,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (84,'Serep integrated control of flexible structures','H Patel, R Kumar, SF Ali','IFAC-PapersOnLine 53 (1), 51-56',2020,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:3s1wT3WcHBgC',84,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (85,'Random field modeling and analysis of rotor bladed disc sector using a data driven PCE based approach','R Kumar, S Gupta, SF Ali','Gas Turbine India Conference 83525, V001T05A007',2019,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:70eg2SAEIzsC',85,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (86,'Energy harvesting from chaos in base excited double pendulum','R Kumar, S Gupta, SF Ali','Mechanical Systems and Signal Processing 124, 49-64',2019,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:J_g5lzvAfSwC',86,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (87,'Compliant structure under follower forces and any combined loading: Theoretical and experimental studies','A Mukherjee, SF Ali, A Arockiarajan','International Journal of Mechanical Sciences 153, 75-82',2019,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:lSLTfruPkqcC',87,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (88,'Shape prediction of a composite wing panel under the action of an SMA wire and an MFC bimorph','A Mukherjee, SF Ali, A Arockiarajan','Active and Passive Smart Structures and Integrated Systems XIII 10967, 476-484',2019,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:vV6vV6tmYwMC',88,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (89,'Influence of Piezoelectric Energy Transfer on the Interwell Oscillations of Multistable Vibration Energy Harvesters','A Kumar, SF Ali, A Arockiarajan','Journal of Computational and Nonlinear Dynamics 14 (3), 031001',2019,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:NaGl4SEjCO4C',89,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (90,'Semi-Active Control of Stay Cable Vibrations Using Magnetorheological Damper','RT Gurav, SF Ali','2018 7th International Conference on Systems and Control (ICSC), 354-359',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:RYcK_YlVTxYC',90,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (91,'Investigation of a hybrid piezo-electromagnetic energy harvester','M Rajarathinam, SF Ali','tm-Technisches Messen 85 (9), 541-552',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:RGFaLdJalmkC',91,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (92,'Energy harvesting from dynamic vibration pendulum absorber','PV Malaji, M Rajarathinam, V Jaiswal, SF Ali, IM Howard','Recent Advances in Structural Engineering, Volume 2: Select Proceedings of …',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:r0BpntZqJG4C',92,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (93,'Analysis and experiment of magneto-mechanically coupled harvesters','PV Malaji, SF Ali','Mechanical Systems and Signal Processing 108, 304-316',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:isC4tDSrTZIC',93,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (94,'Fluorinated nanocellulose-reinforced all-organic flexible ferroelectric nanocomposites for energy generation','F Ram, T Ambone, A Sharma, R Murugesan, D Kajale, V Borkar, SF Ali, ...','The Journal of Physical Chemistry C 122 (29), 16540-16549',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:O3NaXMp0MMsC',94,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (95,'Exploring the benefits of an asymmetric monostable potential function in broadband vibration energy harvesting','A Kumar, SF Ali, A Arockiarajan','Applied Physics Letters 112 (23)',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:k_IJM867U9cC',95,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (96,'Theoretical modeling of a 2D nano-energy harvester','D Somayajulu, A Arockiarajan, SF Ali','Active and Passive Smart Structures and Integrated Systems XII 10595, 830-841',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:JV2RwH3_ST0C',96,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (97,'Stabilization of limit cycles in the Lorenz attractor through the orbit closure method','A Kumar, SF Ali, MI Friswell, A Arockiarajan','2018 Indian Control Conference (ICC), 235-239',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:NMxIlDl6LWMC',97,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (98,'Serum Creatine Kinase: A predictive biomarker for diag-nosis of acute compartment syndrome in the paediatric population','A Singh, S Ali, AA Mahdi, RN Srivastava','J Orthop Bone Res 1: 103 Abstract Keywords: Serum Creatinine Kinase',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:VL0QpB8kHFEC',98,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (99,'Optimal Placement and Shape Morphing Of Thin Plates Using Dynamic Inversion Design','LV Pradeesh, SF Ali','IFAC-PapersOnLine 51 (1), 72-77',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:GnPB-g6toBAC',99,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (100,'Structural and aerodynamics studies on various wing configurations for morphing','D Kumar, SF Ali, A Arockiarajan','IFAC-PapersOnLine 51 (1), 498-503',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:BqipwSGYUEgC',100,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (101,'Energy generation in a hybrid harvester under harmonic excitation','M Rajarathinam, SF Ali','Energy conversion and management 155, 10-19',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:hMod-77fHWUC',101,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (102,'Vibration Energy Harvesting for Monitoring Dynamical Systems.','V Pakrashi, G Marano, P Cahill, SF Ali, M Magno','Shock and Vibration 2018, NA-NA',2018,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:TFP_iSt0sucC',102,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (103,'Creation and stabilization of limit cycles in chaotic attractors through closure of orbits','A Kumar, SF Ali, MI Friswell, A Arockiarajan','2017 11th Asian Control Conference (ASCC), 653-658',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:blknAaTinKkC',103,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (104,'Active vibration control and shape morphing of thin plates using dynamic inversion technique','V Pradeesh, SF Ali','2017 11th Asian Control Conference (ASCC), 2423-2428',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:maZDTaKrznsC',104,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (105,'Investigations on a vortex induced vibration based energy harvester','SK Kumar, C Bose, SF Ali, S Sarkar, S Gupta','Applied Physics Letters 111 (24)',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:M3NEmzRMIkIC',105,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (106,'Magneto-mechanically coupled electromagnetic harvesters for broadband energy harvesting','PV Malaji, SF Ali','Applied Physics Letters 111 (8)',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:bEWYMUwI8FkC',106,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (107,'Magneto-elastic oscillator: Modeling and analysis with nonlinear magnetic interaction','KA Kumar, SF Ali, A Arockiarajan','Journal of Sound and Vibration 393, 265-284',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:R3hNpaxXUhUC',107,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (108,'Energy harvesting from crystalline and conductive polymer composites','A Kumar, SF Ali, A Arockiarajan','Smart Polymer Nanocomposites: Energy Harvesting, Self-Healing and Shape …',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:e5wmG9Sq2KIC',108,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (109,'Broadband energy harvesting with mechanically coupled harvesters','PV Malaji, SF Ali','Sensors and Actuators A: Physical 255, 1-9',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_Qo2XoVZTnwC',109,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (110,'Control of ground resonance in helicopters using semi active damping','J Warrier, SF Ali','2017 Indian Control Conference (ICC), 111-116',2017,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:4JMBOYKVnBMC',110,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (111,'Analysis of Harvesting Energy from Mistuned Multiple Harvesters with and without Coupling','PV Malaji, SF Ali, S Adhikari, MI Friswell','Procedia Engineering 144, 621-628',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:qUcmZB5y_30C',111,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (112,'The Duffing-Holmes Oscillator: A Theoretical Analysis of the Magneto-elastic Interactions','A Kumar, SF Ali, A Arockiarajan','Conference on Nonlinear Systems & Dynamics IISER Kolkata 16, 18',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:RHpTSmoSYBkC',112,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (113,'Harvesting Energy through the Chaotic Motion of Double Pendulum','R Kumar, SF Ali','Conference on Nonlinear Systems & Dynamics IISER Kolkata 16, 18',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:TQgYirikUcIC',113,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (114,'Effect of road surface, vehicle, and device characteristics on energy harvesting from bridge–vehicle interactions','P Cahill, V Jaksic, J Keane, A O\'Sullivan, A Mathewson, SF Ali, V Pakrashi','Computer-Aided Civil and Infrastructure Engineering 31 (12), 921-935',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:HDshCWvjkbEC',114,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (115,'Magneto-mechanically coupled energy harvesters','PV Malaji, SF Ali','2016 IEEE 1st International Conference on Power Electronics, Intelligent …',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:mB3voiENLucC',115,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (116,'Harvesting energy from vibration absorber under random excitations','C Madhav, SF Ali','IFAC-PapersOnLine 49 (1), 807-812',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:IWHjjKOFINEC',116,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (117,'Enhanced energy harvesting from nonlinear oscillators via chaos control','A Kumar, SF Ali, A Arockiarajan','IFAC-PapersOnLine 49 (1), 35-40',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:L8Ckcad2t8MC',117,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (118,'Active vibration control of thin plate using optimal dynamic inversion technique','LV Pradeesh, SF Ali','IFAC-PapersOnLine 49 (1), 326-331',2016,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:dhFuZR0502QC',118,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (119,'Analysis of energy harvesting from multiple pendulums with and without mechanical coupling','PV Malaji, SF Ali','The European Physical Journal Special Topics 224 (14), 2823-2838',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:9ZlFYXVOiuMC',119,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (120,'Piezomagnetoelastic broadband energy harvester: Nonlinear modeling and characterization','K Aravind Kumar, SF Ali, A Arockiarajan','The European Physical Journal Special Topics 224 (14), 2803-2822',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:mVmsd5A6BfQC',120,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (121,'Performance of a single liquid column damper for the control of dynamic responses of a tension leg platform','V Jaksic, C Wright, A Chanayil, SF Ali, J Murphy, V Pakrashi','Journal of Physics: Conference Series 628 (1), 012058',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:QIV2ME_5wuYC',121,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (122,'The effect of noise on the response of a vertical cantilever beam energy harvester','MI Friswell, O Bilgen, SF Ali, G Litak, S Adhikari','ZAMM‐Journal of Applied Mathematics and Mechanics/Zeitschrift für Angewandte …',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:M3ejUd6NZC8C',122,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (123,'Broadband vibration energy harvesting from a vertical cantilever piezocomposite beam with tip mass','O Bilgen, MI Friswell, SF Ali, G Litak','International Journal of Structural Stability and Dynamics 15 (02), 1450038',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:qxL8FJ1GzNcC',123,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (124,'Dynamic response mitigation of floating wind turbine platforms using tuned liquid column dampers','V Jaksic, CS Wright, J Murphy, C Afeef, SF Ali, DP Mandic, V Pakrashi','Philosophical Transactions of the Royal Society of London A: Mathematical …',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:7PzlFSSx8tAC',124,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (125,'Dynamic response mitigation of floating wind turbine platforms using tuned liquid column dampers','V Jaksic, CS Wright, J Murphy, C Afeef, SF Ali, DP Mandic, V Pakrashi','Philosophical Transactions of the Royal Society A: Mathematical, Physical …',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Wp0gIr-vW9MC',125,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (126,'The effect of noise on the response of a vertical cantilever beam energy harvester','SF Ali, S Adhikari, G Litak, O Bilgen, MI Friswell','Wiley-VCH Verlag',2015,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ZeXyd9-uunAC',126,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (127,'Energy harvesting from near periodic structures','PV Malaji, SF Ali','Vibration Engineering and Technology of Machinery: Proceedings of VETOMAC X …',2014,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:aqlVkmm33-oC',127,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (128,'The effect of some foliar spray and pruning application on yield and fruit quality of some mango cultivars under the reclaimed soil conditions','SF Ali','Middle East J. Agric. Res 3 (1), 1-12',2014,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:bFI3QPDXJZMC',128,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (129,'Energy harvesting in piezoelastic systems driven by random excitations','M Borowiec, G Litak, MI Friswell, SF Ali, S Adhikari, AW Lees, O Bilgen','International Journal of Structural Stability and Dynamics 13 (07), 1340006',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:9yKSN-GCB0IC',129,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (130,'Non-linear piezoelectric vibration energy harvesting from a vertical cantilever beam with tip mass','O Bilgen, S Faruque Ali, MI Friswell, G Litak, M De Angelis','Smart Materials, Adaptive Structures and Intelligent Systems 56031, V001T04A008',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:4TOpqqG69KYC',130,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (131,'Energy harvesting dynamic vibration absorber under random vibration','S Dipak, M Rajarathinam, SF Ali','2013 IEEE International Conference on Control Applications (CCA), 1241-1246',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:YOwf2qJgpHMC',131,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (132,'Base excited hybrid energy harvesting','KS Karthik, SF Ali, S Adhikari, MI Friswell','2013 IEEE international conference on control applications (CCA), 978-982',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ULOm3_A8WrAC',132,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (133,'Energy harvesting dynamic vibration absorbers','SF Ali, S Adhikari','Journal of Applied Mechanics 80 (4), 041004',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_kc_bZDykSQC',133,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (134,'Nonlinear Structural Control Using Magnetorheological Damper','SF Ali, A Ramaswamy','Design Optimization of Active and Passive Structural Control Systems, 300-332',2013,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:hFOr9nPyWt4C',134,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (135,'Non-linear piezoelectric vibration energy harvesting from a vertical cantilever beam with tip mass','MI Friswell, SF Ali, O Bilgen, S Adhikari, AW Lees, G Litak','Journal of Intelligent Material Systems and Structures 23 (13), 1505-1521',2012,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:d1gkVwhDpl0C',135,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (136,'Nonlinear oscillations of an elastic inverted pendulum','G Litak, M Coccolo, MI Friswell, SF Ali, S Adhikari, AW Lees, O Bilgen','Nonlinear Science and Complexity (NSC), 2012 IEEE 4th International …',2012,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:qjMakFHDy7sC',136,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (137,'Energy harvesting from beam-moving oscillator interaction','J Keane, A O’Sullivan, V Jaksic, V Pakrashi, SF Ali','7th International Workshop on Advanced Smart Materials and Smart Structures …',2012,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:4DMP91E08xMC',137,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (138,'Analysis of energy harvesters for highway bridges','SF Ali, MI Friswell, S Adhikari','Journal of Intelligent Material Systems and Structures 22 (16), 1929-1938',2011,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:UeHWp8X0CEIC',138,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (139,'Analysis of magnetopiezoelastic energy harvesters under random excitations: an equivalent linearization approach','SF Ali, S Adhikari, MI Friswell','Active and Passive Smart Structures and Integrated Systems 2011 7977, 231-241',2011,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:8k81kl-MbHgC',139,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (140,'The analysis of piezomagnetoelastic energy harvesters under broadband random excitations','SF Ali, S Adhikari, MI Friswell, S Narayanan','Journal of Applied Physics 109 (7), 074904-074904-8',2011,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Tyk-4Ss8FVUC',140,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (141,'Optimal blood glucose regulation of diabetic patients using single network adaptive critics','SF Ali, R Padhi','Optimal Control Applications and Methods 32 (2), 196-214',2011,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ufrVoPGSRksC',141,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (142,'Piezoelectric energy harvesting with parametric uncertainty','SF Ali, MI Friswell, S Adhikari','Smart Materials and Structures 19 (10), 105010',2010,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Y0pCki6q_DkC',142,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (143,'An approximate modeling of 1D transient heat transfer in a gray participating medium','SF Ali, C Delattre, M Boutayeb, C Fonte, F Asllanaj','Proceedings of the 2010 American Control Conference, 5338-5343',2010,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:u5HHmVD_uO8C',143,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (144,'Semi-active structural control using MR dampers: nonlinear control algorithms and benchmark applications','A Ramaswamy, SF ALI','VDM Publishing',2010,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:f2IySw72cVMC',144,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (145,'Control of Transient Coupled Radiative-conductive Heat Transfer Equation','SF Ali, C Delattre, H Rafaralahy, G Didier, G Jeandel, M Boutayeb','IFAC Proceedings Volumes 43 (8), 424-429',2010,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:u-x6o8ySG0sC',145,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (146,'Active vibration suppression of non-linear beams using optimal dynamic inversion','SF Ali, R Padhi','Proceedings of the Institution of Mechanical Engineers, Part I: Journal of …',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:LkGwnXOMwfcC',146,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (147,'Optimal dynamic inversion‐based semi‐active control of benchmark bridge using MR dampers','SF Ali, A Ramaswamy','Structural Control and Health Monitoring: The Official Journal of the …',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:W7OEmFMy1HYC',147,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (148,'Optimal blood glucose regulation using single network adaptive critics','SF Ali, R Padhi','2009 IEEE Control Applications,(CCA) & Intelligent Control,(ISIC), 89-94',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:hqOjcs7Dif8C',148,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (149,'Hybrid structural control using magnetorheological dampers for base isolated structures','SF Ali, A Ramaswamy','Smart Materials and Structures 18 (5), 055011',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:WF5omc3nYNoC',149,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (150,'Optimal fuzzy logic control for MDOF structural systems using evolutionary algorithms','SF Ali, A Ramaswamy','Engineering Applications of Artificial Intelligence 22 (3), 407-419',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:zYLM7Y9cAGgC',150,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (151,'An account of chronological developments in control of distributed parameter systems','R Padhi, SF Ali','Annual Reviews in Control 33, 59-68',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:35N4QoGY0k4C',151,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (152,'This work deals with relaxed conditions for stability and stabilization of discrete-time Takagi–Sugeno (TS) models. It recalls classical results found in the literature which …','L Guzzella, R Neck, R Padhi, SF Ali','Annual Reviews in Control 33 (1), 94-111',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ns9cj8rnVeAC',152,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (153,'Testing and modeling of MR damper and its application to SDOF systems using integral backstepping technique','S FARUQUE ALL, A Ramaswamy','Journal of dynamic systems, measurement, and control 131 (2)',2009,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:3fE2CSJIrl8C',153,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (154,'GA‐optimized FLC‐driven semi‐active control for phase‐II smart nonlinear base‐isolated benchmark building','SF Ali, A Ramaswamy','Structural Control and Health Monitoring: The Official Journal of the …',2008,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:eQOLeE2rZwMC',154,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (155,'Semi-active control of earthquake induced vibrations in structures using MR dampers: algorithm development, experimental verification and benchmark applications','SF Ali','Indian Institute of Science BANGALORE',2008,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:hC7cP41nSMkC',155,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (156,'Semi-active base isolation system for buildings using MR dampers','SF Ali, A Ramaswamy, AK Agarwal','World Forum on Smart Materials and Smart Structures Technology, 110-110',2008,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:MXK_kJrjxJIC',156,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (157,'Active vibration suppression of one-dimensional nonlinear structures using optimal dynamic inversion','SF Ali, R Padhi','2007 IEEE 22nd International Symposium on Intelligent Control, 573-577',2007,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:roLk4NBRz8UC',157,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (158,'Developments in structural optimization and applications to intelligent structural vibration control','SF Ali, A Ramaswamy','Intelligent Computational Paradigms in Earthquake Engineering. Idea Group …',2007,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Zph67rFs4hoC',158,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (159,'Active vibration suppression of beams with discrete actuators using optimal dynamic inversion','SF Ali, R Padhi','2006 9th International Conference on Control, Automation, Robotics and …',2006,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:0EnyYjriUFMC',159,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (160,'Benchmark control problem for highway bridge based on FLC','SF Ali, A Ramaswamy','Proceedings of ASCE Structures Congress 2006, 18-21',2006,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:YsMSGLbcyi4C',160,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (161,'FLC based semi-active control of buildings using magneto-rheological dampers','SF Ali, A Ramaswamy','Proceedings of the 2nd International Congress on Computational Mechanics and …',2006,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_FxGoFyzp5QC',161,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (162,'Characterization of xylanase activity of Streptomyces wedmorensis','CKM Tripathi, S Ali, R Srivastava','Indian journal of experimental biology. New Delhi 30 (8), 741-742',1992,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:1yQoGdGgb4wC',162,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (163,'Changes in the measure of the applied nitrogen and seeding rate on the response of barley (Hordeum vulgare Linn.) under rainfed conditions.','SS Sharma, VC Srivastava, S Ali','',1979,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:Fu2w8maKXqMC',163,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (164,'Changes in the measure of the applied nitrogen and seeding rate on the response of barley under rainfed conditions [Hordeum vulgare Linn., India]. Note.','SS Sharma, VC Srivastava, S Ali','Indian Journal of Agricultural Chemistry 12',1979,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:W5xh706n7nkC',164,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (165,'DETERMINATIONS OF SOME PHYSICOCHEMICAL PROPERTIES OF SOILS BY IR SPECTROPHOTOMETRIC METHOD','S ALI, SK SRIVASTAVA, SK DE','JOURNAL OF THE INDIAN CHEMICAL SOCIETY 53 (11), 1150-1153',1976,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:dQ2og3OwTAUC',165,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (166,'H2 O2-extinction coefficients of some UP soils in aqueous media at different temperatures [India]','SK De, RV Pandey, RC Vaish, S Ali','Indian Journal of Agricultural Chemistry (India) 9 (1and2)',1976,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ZuybSZzF8UAC',166,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (167,'H2 O2-Extinction coefficients of UP soils in presence of EDTA at 30 deg C [India].','SK De, RV Pandey, S Ali','Indian Journal of Agricultural Chemistry 9',1976,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ye4kPcJQO24C',167,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (168,'Newton\'s cooling coefficients of some UP soil clay in presence of different chlorides in aqueous media [India].','SK De, CM Tripathi, RV Pandey, S Ali','Indian Journal of Agricultural Chemistry 9',1976,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:LjlpjdlvIbIC',168,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (169,'KINETICS OF CALCIUM EXCHANGE FROM CA-SOILS BY AMMONIUM AND POTASSIUM-CHLORIDES IN AQUEOUS-MEDIA','S ALI, SK DE','JOURNAL OF THE INDIAN CHEMICAL SOCIETY 53 (9), 934-937',1976,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:WbkHhVStYXYC',169,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (170,'DETERMINATION OF TOTAL SOIL NITROGEN AND ORGANIC CARBON FROM CERTAIN INFRA-RED PEAKS OF IR-CURVES OF SOILS','S ALI, DE SK','',1975,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:_Ybze24A_UAC',170,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (171,'Nitrogen fixation in soils in presence of calcium salts.','S Ali, SK De','',1975,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:eq2jaN3J8jMC',171,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (172,'Availability of P2O5 in highly alkaline soil in the presence of different calcium salts.','SK De, S Ali, D Palit','',1974,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:JQOojiI6XY0C',172,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (173,'NITROGEN-FIXATION IN SLIGHTLY ALKALINE SOIL IN PRESENCE OF CALCIUM SALTS','SK DE, S ALI','JOURNAL OF THE INDIAN CHEMICAL SOCIETY 50 (2), 91-94',1973,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:738O_yMBCRsC',173,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (174,'A note on availability of soil nitrogen and phosphorus in the presence of calcium salts.','KK Srivastava, S Ali, SK De','',1972,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:N5tVd3kTz84C',174,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (175,'Changes in the measure of available nitrogen and phosphorus in acid soils in presence of calcium salts.','KK Srtvastava, S Ali, SK De','',1971,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:dTyEYWd-f8wC',175,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (176,'A thermodynamically consistent electro-visco-elastic modeling framework for dielectric elastomer balloon actuators','NH Shah, SF Ali','Available at SSRN 7162502, 0',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:7T2F9Uy0os0C',176,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (177,'A Three-Parameter Affine Stretch Constitutive Model for Soft Elastomers','NH Shah, SF Ali','Available at SSRN 4885022, 0',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:t6usbXjVLHcC',177,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (178,'Dynamics of MFC actuated composite plate using reduced models','P Mukherjee, A Mukherjee, A Arockiarajan, SF Ali','Dimension 550 (14x14), 5x5, 0',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:tS2w5q8j5-wC',178,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (179,'NONLINEAR CONTROL OF VEHICULAR VIBRATIONS','AM Siddiqui, SF Ali','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:ldfaerwXgEUC',179,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (180,'MAGNETICALLY COUPLED BROAD BAND PIEZOELECTRIC ENERGY HARVESTING','M PV, SF ALI','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:YFjsv_pBGBYC',180,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (181,'COMPARATIVE STUDY OF MISTUNED CYCLIC AND CHAINED STRUCTURES','P MALAJI, SF ALI','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:-f6ydRqryjwC',181,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (182,'FLC-MR DAMPER CONTROL OF STAY CABLE NONLINEAR VIBRATION','SF Ali, A Ramaswamy','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:KlAtU1dfN6UC',182,1);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (183,'Energy Harvesting from Ambient Excitation Michael I. Friswell*, Sondipon Adhikari and S. Faruque Ali','MI Friswell','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:kNdYIx-mwKoC',183,0);
INSERT INTO `publications` (`id`, `title`, `authors`, `venue`, `year`, `url`, `sort_order`, `is_active`) VALUES (184,'Vibration Control of Nonlinear Beams using Optimal Dynamic Inversion with Discrete Actuators','SF Ali, R Padhi','',NULL,'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pArQVAMAAAAJ&cstart=100&pagesize=100&sortby=pubdate&citation_for_view=pArQVAMAAAAJ:5nxA0vEk-isC',184,1);
/*!40000 ALTER TABLE `publications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `research_areas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_areas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `page_description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `page_image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `research_areas` WRITE;
/*!40000 ALTER TABLE `research_areas` DISABLE KEYS */;
INSERT INTO `research_areas` (`id`, `title`, `description`, `page_description`, `image`, `page_image`, `sort_order`, `is_active`) VALUES (1,'Structural Dynamics & Control','Understanding and controlling vibrations in structures and mechanical systems.','Structural control reduces unwanted vibrations caused by external loads: seismic or wind loads on buildings and bridges, wave loads on naval structures, and flow-induced vibrations on aircraft. Our group develops passive, active, and semi-active control methods and algorithms for buildings, bridges, vehicles, and helicopters. We also extend systems and control theory to biological systems, autonomous vehicles, and morphing structures.','assets/images/research-1.jpg','assets/images/research-1.jpg',1,1);
INSERT INTO `research_areas` (`id`, `title`, `description`, `page_description`, `image`, `page_image`, `sort_order`, `is_active`) VALUES (2,'Energy Harvesting','Developing vibration-based systems for harvesting usable energy from mechanical motion.','Energy harvesting scavenges electrical energy from ambient sources such as fluid flow and the vibrations of vehicles and structures. Our group designs harvesters that exploit linear and nonlinear dynamics. For linear harvesters, we study the dynamics of harvester arrays and their interaction in electro-magneto-mechanical fields. For nonlinear harvesters, we study and exploit large-orbit periodic motion and chaotic dynamics in multiphysics environments. Harvesters are designed on piezoelectric, electromagnetic, and hybrid transduction principles.','assets/images/research-2.jpg','assets/images/research/energy-harvesting.jpg',2,1);
INSERT INTO `research_areas` (`id`, `title`, `description`, `page_description`, `image`, `page_image`, `sort_order`, `is_active`) VALUES (3,'Smart Structures','Designing structures that sense, respond and adapt to changing environments.','\"Smart structures\" are structures that can adapt to environmental conditions according to design requirements, with adjustments made to improve efficiency or safety. Combining them with the sophistication of materials science, information technology, measurement science, sensors, actuators, signal processing, nanotechnology, cybernetics, artificial intelligence, and biomimetics gives Smart Intelligent Structures. These structures sense their environment, self-diagnose their condition, and adapt in ways that make the design more useful and efficient. Our group works on the modelling and control of such systems, including soft and composite materials.','assets/images/research-3.jpg','assets/images/research-3.jpg',3,1);
INSERT INTO `research_areas` (`id`, `title`, `description`, `page_description`, `image`, `page_image`, `sort_order`, `is_active`) VALUES (4,'Reduced Order Modelling','Developing computationally efficient models for large-scale dynamical systems.','Mathematical models are used to simulate, and sometimes control, large-scale dynamical systems such as long-span flexible bridges and turbine blades. The growing need for accuracy has produced highly complex models, so model reduction (system approximation) is often necessary given limits on computation and storage. Approximating large-scale dynamical systems combines system theory with numerical linear algebra and addresses the trade-off between accuracy and complexity. Particular attention is given to numerical aspects, simulation, and practical applications. The team is currently developing reduced-order models for turbine blades and blisks using advanced analytical techniques.','assets/images/research-4.jpg','assets/images/research-4.jpg',4,1);
INSERT INTO `research_areas` (`id`, `title`, `description`, `page_description`, `image`, `page_image`, `sort_order`, `is_active`) VALUES (5,'Nonlinear & PDE Control','Control strategies for complex nonlinear and distributed-parameter systems.','Nonlinear systems can show rich behaviour such as multiple equilibria, limit cycles, and chaos, which linear control theory cannot handle directly. Our group develops control and estimation methods for nonlinear systems and for distributed-parameter systems governed by partial differential equations, such as beams, plates, and flexible structures. The aim is to stabilise, regulate, or exploit complex dynamics in applications including energy harvesters, flexible structures, and autonomous vehicles.\n\nOur work includes nonlinear control and observer design, control of distributed-parameter systems, and the control of chaos, where small, well-timed perturbations steer a chaotic system onto a desired stable orbit. All algorithms are verified numerically.','assets/images/research-5.jpg','assets/images/research-5.jpg',5,1);
/*!40000 ALTER TABLE `research_areas` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `research_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `research_facilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `research_facilities` WRITE;
/*!40000 ALTER TABLE `research_facilities` DISABLE KEYS */;
INSERT INTO `research_facilities` (`id`, `image`, `caption`, `sort_order`) VALUES (1,'assets/images/research/facility-1.jpg','Research facility',1);
INSERT INTO `research_facilities` (`id`, `image`, `caption`, `sort_order`) VALUES (2,'assets/images/research/facility-2.jpg','Research facility',2);
INSERT INTO `research_facilities` (`id`, `image`, `caption`, `sort_order`) VALUES (3,'assets/images/research/facility-3.jpg','Research facility',3);
/*!40000 ALTER TABLE `research_facilities` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `key` varchar(64) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`key`, `value`) VALUES ('about_image','assets/images/professor.png');
INSERT INTO `settings` (`key`, `value`) VALUES ('about_name','Dr. Shaikh Faruque Ali');
INSERT INTO `settings` (`key`, `value`) VALUES ('about_text','Ali: Dr. Shaikh Faruque Ali is a Professor in the Department of Applied Mechanics and Biomedical Engineering at IIT Madras and a Dr. V. Ramamurthi Faculty Fellow. His research covers modelling, dynamics, and control of linear and nonlinear continuous systems, with applications in energy harvesting, smart systems, and soft and composite materials. He leads the Vibration Energy Harvesting and Control Lab, and his work has received over 3,700 citations and several honours, including the INAE Young Engineer Award and the IIT Madras Young Faculty Recognition Award. He is also Vice President of ACDOS, India.');
INSERT INTO `settings` (`key`, `value`) VALUES ('aboutpage_bio','Dr. Ali is a Dr. V Ramamurthi faculty fellow and a Professor in the Department of Applied Mechanics and Biomedical Engineering at IIT Madras. His research encompasses continuous system modelling, dynamics of such systems, reduced order and data based modelling, linear and nonlinear systems modelling, analysis and control. Applications to smart systems, energy harvesting, soft and composite materials.\n\nHe received his B.E. in Civil Engineering from Jadavpur University (2003) and his Ph.D. from IISc Bangalore (2008), where he studied semi-active control of earthquake-induced vibrations using magnetorheological dampers. After postdoctoral positions at CRAN-CNRS, France, and Swansea University, UK (Newton International Fellow), he joined IIT Madras in 2011 and became Professor in 2022.\n\nHe founded and leads the [Vibration Energy Harvesting and Control Lab](https://sites.google.com/view/vcehl-iitm/home?authuser=0), whose research covers nonlinear and hybrid piezoelectric-electromagnetic harvesters, bistable and chaotic dynamics for broadband power generation, mistuned rotor blades, camber-morphing airfoils, and nonlinear control. His work, supported by DRDO, DST, the Royal Society, and DAAD, has appeared in leading journals such as Mechanical Systems and Signal Processing and the Journal of Sound and Vibration, with over 3,700 citations. He is a recipient of the INAE Young Engineer Award (2014), ISSS Young Scientist Award, IITM Young Researcher Award and IIT Madras Young Faculty Recognition Award (2018). He currently hold Dr. V. Ramamurthi faculty fellow position and Vice President of ACDOS, India.');
INSERT INTO `settings` (`key`, `value`) VALUES ('aboutpage_heading','ABOUT DR. SHAIKH FARUQUE ALI');
INSERT INTO `settings` (`key`, `value`) VALUES ('aboutpage_tagline','Curiosity drives discovery. Engineering turns it into impact.');
INSERT INTO `settings` (`key`, `value`) VALUES ('contact_address','MSB 231, Mechanical Sciences Block, Alumni Avenue, IIT Madras');
INSERT INTO `settings` (`key`, `value`) VALUES ('contact_email','sfali [at] iitm [dot] ac [dot]');
INSERT INTO `settings` (`key`, `value`) VALUES ('contact_office','4054');
INSERT INTO `settings` (`key`, `value`) VALUES ('contactpage_form_heading','Send Us an Enquiry');
INSERT INTO `settings` (`key`, `value`) VALUES ('contactpage_form_intro','Fill out the form below and an engineer will review your project requirements.');
INSERT INTO `settings` (`key`, `value`) VALUES ('contactpage_map_query','Mechanical Sciences Block, IIT Madras, Chennai 600036');
INSERT INTO `settings` (`key`, `value`) VALUES ('contactpage_success','Thank you — your enquiry has been sent. We will get back to you soon.');
INSERT INTO `settings` (`key`, `value`) VALUES ('hero_heading','Engineering Smarter Structures Through Dynamics, Control & Energy Harvesting');
INSERT INTO `settings` (`key`, `value`) VALUES ('hero_image','assets/images/hero.png');
INSERT INTO `settings` (`key`, `value`) VALUES ('hero_tags','IIT Madras|Structural Dynamics|Energy Harvesting|Smart Structures');
INSERT INTO `settings` (`key`, `value`) VALUES ('hero_text','Researching smart materials and structures, vibration-based energy harvesting, nonlinear control, structural dynamics and reduced-order modelling.');
INSERT INTO `settings` (`key`, `value`) VALUES ('lab_url','https://sites.google.com/view/vcehl-iitm/home?authuser=0');
INSERT INTO `settings` (`key`, `value`) VALUES ('linkedin_url','https://www.linkedin.com/');
INSERT INTO `settings` (`key`, `value`) VALUES ('projectspage_heading','Turning Research Into Engineering Solutions');
INSERT INTO `settings` (`key`, `value`) VALUES ('projectspage_intro','Our research projects explore challenging problems in structural dynamics, nonlinear systems, energy harvesting, smart structures and control. Through theoretical modelling, numerical simulation and experimental investigation, we develop solutions that connect fundamental research with real-world engineering applications.');
INSERT INTO `settings` (`key`, `value`) VALUES ('publications_per_page','7');
INSERT INTO `settings` (`key`, `value`) VALUES ('publications_scholar_url','https://scholar.google.com/citations?user=pArQVAMAAAAJ&hl=en&sortby=pubdate');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_facilities_heading','From Simulation to Experiment');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_facilities_text','Research moves beyond theoretical models. Experimental investigations allow us to test hypotheses, validate computational models and understand how systems behave under real-world conditions.');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_heading','Engineering the Dynamics of Smarter Systems');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_intro','Our research explores how complex engineering systems behave, how their dynamics can be controlled, and how those dynamics can be transformed into useful functionality.');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_overview_heading','Understanding. Modelling. Controlling.');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_overview_image','assets/images/research/overview.jpg');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_overview_text','Every engineered system, from a building under dynamic loading to a wing in flight or a vibrating beam harvesting energy, is ultimately governed by how it moves and responds over time. Our group studies engineering systems through this lens, building mathematical models that capture their dynamics, analysing how they behave, and designing controls and devices that exploit or suppress that behaviour.\n\nOur work spans continuous system modelling, reduced-order and data-driven methods, and the analysis and control of both linear and nonlinear systems. We apply these ideas to smart systems, vibration energy harvesting, and soft and composite materials, where nonlinearities such as bistability, impacts, and chaos are not obstacles but opportunities for broadband performance. By combining theory, computation, and experiments, we aim to turn the dynamics of a system into better design, sensing, and control.');
INSERT INTO `settings` (`key`, `value`) VALUES ('researchpage_tags','Structural Dynamics|Nonlinear Systems|Smart Structures|Energy Harvesting');
INSERT INTO `settings` (`key`, `value`) VALUES ('site_name','Vibration Control and Energy Harvesting Lab');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` enum('postdoc','phd','ms') NOT NULL,
  `name` varchar(150) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `photo_position` varchar(20) NOT NULL DEFAULT '50%',
  `research_area` varchar(255) DEFAULT NULL,
  `research_problem` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (1,'postdoc','Dr. Sayyid Abdul Basith V','assets/images/team/sayyid-abdul-basith.jpg','20%','Piezoelectric and triboelectric nanogenerators, smart functional materials, self-powered biomedical systems, and magnetoelectric materials','Development of multifunctional energy-harvesting materials and self-powered systems for biomedical applications, with emphasis on electrical stimulation-assisted wound healing, controlled drug delivery, biosensing, and tissue regeneration.',1,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (2,'phd','Gautham Vigneswar P.N.','assets/images/team/gautham-vigneswar.jpg','20%','Design of morphing wing structures','Morphing wing structures adapt for optimal performance in different flight conditions and phases. Although enhancement of aerodynamic performance is the primary objective of this technology, designing them requires an inter-disciplinary effort ranging from aerodynamics, structures, state estimation and control. My research problem focuses on the wing-level design, analysis and testing of a variable camber wing with a morphing trailing edge that can be incorporated in fixed-wing UAV to enable short take-off and landing.',1,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (3,'phd','Mohammad Dalroti','assets/images/team/mohammad-dalroti.jpg','50%','Vibration Mitigation and Energy Harvesting','Uncontrolled structural vibrations pose severe threats to the safety and lifespan of mechanical, aerospace, and civil engineering infrastructure. At the same time, deploying remote sensors to continuously monitor the health of these structures is hindered by chemical batteries that have limited operational lives and are difficult to replace in harsh environments. Traditional vibration absorbers solve part of the problem by dissipating excess energy purely as wasted heat, whereas standalone energy harvesters merely add deadweight. To address both challenges at once, a requirement to develop a single, dual-functional device arises. Integrating Energy Harvesting to a Nonlinear Energy Sink (NES) is the way forward. By capturing destructive vibrations and converting that mechanical motion into usable electrical power, the system simultaneously protects critical structures and autonomously powers the sensors needed for long-term health monitoring.',2,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (4,'phd','Shubhanshu Maheshwari','assets/images/team/shubhanshu-maheshwari.jpg','50%','Vibro-Impacts Systems: Nonlinear Analysis and Energy Harvesting Capabilities','Real-world vibrations are complex, changing, and often difficult to predict, while conventional vibration systems typically work well only under limited conditions. My research investigates the nonlinear behaviour of vibration-based piezoelectric systems, where phenomena such as instability, impacts, and changing excitation can lead to very different responses. By bringing together experiments, data-driven modelling, analytical approaches, and numerical simulations, the work seeks to better understand these complex dynamics and how they influence energy harvesting. The aim is to develop reliable ways of analysing and designing such systems, while providing a broader understanding of how nonlinear behaviour can be used rather than simply avoided.',3,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (5,'phd','Nurul Hassan Shah','assets/images/team/nurul-hassan-shah.jpg','50%','Soft matter mechanics, constitutive modelling, electro-active materials, damage and fracture mechanics','Soft materials might be pleasant to hold, but their multiphysical behavior is far from easy to handle. To accurately predict how they respond under real-world conditions, we need meaningful constitutive models—and that is exactly the focus of my research. Essentially, I build the mathematical bridge that explains how a soft material stretches, bends, and degrades when exposed to different physical forces simultaneously.',4,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (6,'phd','Pachipala Dharmateja','assets/images/team/pachipala-dharmateja.jpg','50%','Damping of composites','Composite materials have gained widespread adoption in modern engineering applications such as aerospace, marine, and automotive structures due to their high specific strength and stiffness. However, these lightweight structures are often susceptible to unwanted vibrations, which can result in noise, reduced fatigue life, and, in severe cases, structural failure. Therefore, effective vibration damping is essential to ensure the durability, reliability, and performance of composite structures. Unlike conventional metallic structures, where bolted and riveted joints can provide significant energy dissipation through friction and microslip, composite structures predominantly employ bonded joints. While bonded joints offer several advantages, their limited energy dissipation can result in lower overall structural damping. Furthermore, composite structures operating in hygrothermal environments, characterized by variations in temperature and moisture, may experience changes in material properties, interfacial behavior, and damping characteristics, thereby influencing their vibration and fatigue performance. This research focuses on developing effective strategies to enhance the damping performance of composite structures and to understand their dynamic behavior under different environmental conditions, with particular emphasis on material- and interface-level mechanisms to improve vibration attenuation and structural durability.',5,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (7,'phd','Syed Shabbir Ahamed','assets/images/team/syed-shabbir-ahamed.jpg','0%','Real-time identification and virtual sensing of changing dynamical systems','Reliable real-time identification of changing dynamical systems is challenging under limited measurements, measurement noise, model uncertainties, and computational constraints. My research problem focuses on developing computationally efficient Bayesian state and parameter estimation methods for real-time identification of changing structural systems. The work aims to estimate unmeasured structural responses and evolving physical parameters using reduced-order models and limited sensor measurements, with applications toward reliable real-time structural health monitoring and digital twins.',6,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (8,'phd','Sudipta Maity','assets/images/team/sudipta-maity.jpg','50%','Coupled Nonlinear Energy Harvesting Systems','Existing vibration energy harvesters suffer from narrow operational bandwidths due to an incomplete understanding of inter-oscillator coupling, energy exchange, and synchronization dynamics. Consequently, there is a lack of optimized and experimentally validated coupled nonlinear configurations capable of achieving efficient broadband energy harvesting.',7,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (9,'phd','Racherla Bhagya Lakshmi','assets/images/team/racherla-bhagya-lakshmi.jpg','50%','Piezo-phototronic energy harvesting, smart functional materials, flexible devices, and self-powered sensing systems','Improving the performance of energy-harvesting devices for self-powered sensing by utilizing mechanical and optical stimuli.',8,1);
INSERT INTO `team_members` (`id`, `category`, `name`, `photo`, `photo_position`, `research_area`, `research_problem`, `sort_order`, `is_active`) VALUES (10,'ms','IDHAYA ROSHAN P','assets/images/team/idhaya-roshan.jpg','50%','Data driven dynamics and Control',NULL,1,1);
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `useful_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `useful_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(160) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `useful_links` WRITE;
/*!40000 ALTER TABLE `useful_links` DISABLE KEYS */;
INSERT INTO `useful_links` (`id`, `label`, `url`, `sort_order`) VALUES (1,'VEHC Lab Home page','https://sites.google.com/view/vcehl-iitm/home?authuser=0',1);
INSERT INTO `useful_links` (`id`, `label`, `url`, `sort_order`) VALUES (2,'Department of Applied Mechanics (IIT-M) Home page','https://apm.iitm.ac.in/',2);
INSERT INTO `useful_links` (`id`, `label`, `url`, `sort_order`) VALUES (3,'IIT Madras Home page','https://www.iitm.ac.in/',3);
/*!40000 ALTER TABLE `useful_links` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

