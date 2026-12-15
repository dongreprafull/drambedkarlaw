-- Dr. Ambedkar College of Law - Database Schema
-- Import this file in phpMyAdmin / MySQL before using the site.

CREATE DATABASE IF NOT EXISTS `drambedkarlaw` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `drambedkarlaw`;

-- ----------------------------------------------------------------------
-- Admin users (Admin Manage)
-- ----------------------------------------------------------------------
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `email` VARCHAR(150) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin','admin','editor') DEFAULT 'admin',
  `photo` VARCHAR(255) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- default admin -> username: admin  password: Admin@123
INSERT INTO `admins` (`name`,`username`,`email`,`password`,`role`) VALUES
('Super Admin','admin','admin@drambedkarcollegeoflaw.org','$2y$10$868fs4IQG9dK/Q61NiNcVuXbMFX3tVVgbAUCr/.Cx.GwXl2xjpysC','super_admin');

-- ----------------------------------------------------------------------
-- Site users / students (Users Manage) - register/login on frontend
-- ----------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `course_interest` VARCHAR(150) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Newsletter subscribers (Newsletter Manage)
-- ----------------------------------------------------------------------
CREATE TABLE `newsletter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `subscribed_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Dynamic content Pages (About, Mission & Vision, Chairman Desk,
-- Principal's Desk, NAAC pages, Infrastructure, Library, Student Corner...)
-- ----------------------------------------------------------------------
CREATE TABLE `pages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `menu_group` VARCHAR(100) DEFAULT NULL,   -- e.g. About, NAAC, Infrastructure, Student Corner
  `banner_image` VARCHAR(255) DEFAULT NULL,
  `pdf_file` VARCHAR(255) DEFAULT NULL,     -- optional downloadable PDF/document attached to the page
  `content` LONGTEXT,
  `meta_title` VARCHAR(200) DEFAULT NULL,
  `meta_description` VARCHAR(300) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- News / Blogs / Notices (Blogs Manage) - type differentiates News vs Notice
-- ----------------------------------------------------------------------
CREATE TABLE `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `type` ENUM('news','notice','event') DEFAULT 'news',
  `short_desc` VARCHAR(500) DEFAULT NULL,
  `content` LONGTEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `attachment` VARCHAR(255) DEFAULT NULL,
  `published_at` DATE DEFAULT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Courses
-- ----------------------------------------------------------------------
CREATE TABLE `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `duration` VARCHAR(60) DEFAULT NULL,
  `eligibility` VARCHAR(300) DEFAULT NULL,
  `seats` INT DEFAULT NULL,
  `fees` VARCHAR(60) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `syllabus_file` VARCHAR(255) DEFAULT NULL,
  `description` LONGTEXT,
  `status` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Faculty / Staff
-- ----------------------------------------------------------------------
CREATE TABLE `faculty` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `designation` VARCHAR(150) DEFAULT NULL,
  `department` VARCHAR(150) DEFAULT NULL,
  `qualification` VARCHAR(255) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `bio` TEXT,
  `category` ENUM('management','teaching','library','admin') DEFAULT 'teaching',
  `status` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Events
-- ----------------------------------------------------------------------
CREATE TABLE `events` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `event_date` DATE DEFAULT NULL,
  `location` VARCHAR(200) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` LONGTEXT,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Image Gallery
-- ----------------------------------------------------------------------
CREATE TABLE `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) DEFAULT NULL,
  `category` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Services (Library, Hostel, Computer Lab / IT Services ...)
-- ----------------------------------------------------------------------
CREATE TABLE `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `icon` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `short_desc` VARCHAR(400) DEFAULT NULL,
  `content` LONGTEXT,
  `status` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Downloads (Syllabus, Time table, RTI, forms...)
-- ----------------------------------------------------------------------
CREATE TABLE `downloads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(120) DEFAULT NULL,
  `file` VARCHAR(255) NOT NULL,
  `uploaded_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `status` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- FAQ
-- ----------------------------------------------------------------------
CREATE TABLE `faqs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(400) NOT NULL,
  `answer` TEXT NOT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Brand Logos (accreditation / affiliation logos - UGC, Bar Council, University, NAAC)
-- ----------------------------------------------------------------------
CREATE TABLE `brand_logos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) DEFAULT NULL,
  `logo` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `status` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Testimonials / Student Achievements
-- ----------------------------------------------------------------------
CREATE TABLE `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `batch` VARCHAR(100) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `message` TEXT,
  `status` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Contact form submissions
-- ----------------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(220) DEFAULT NULL,
  `message` TEXT,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Admission enquiries (from Admission page form)
-- ----------------------------------------------------------------------
CREATE TABLE `admission_enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `course_id` INT DEFAULT NULL,
  `message` TEXT,
  `status` ENUM('new','contacted','admitted','rejected') DEFAULT 'new',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------------------
-- Site settings (single row) - college name, address, phone, social links,
-- hero text, counters, etc. Used across frontend + admin.
-- ----------------------------------------------------------------------
CREATE TABLE `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `site_name` VARCHAR(200) DEFAULT 'Dr. Ambedkar College of Law',
  `tagline` VARCHAR(255) DEFAULT 'Empowering Through Legal Education Since 1968',
  `logo` VARCHAR(255) DEFAULT NULL,
  `favicon` VARCHAR(255) DEFAULT NULL,
  `address` VARCHAR(400) DEFAULT NULL,
  `phone` VARCHAR(60) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `facebook` VARCHAR(255) DEFAULT NULL,
  `twitter` VARCHAR(255) DEFAULT NULL,
  `youtube` VARCHAR(255) DEFAULT NULL,
  `instagram` VARCHAR(255) DEFAULT NULL,
  `linkedin` VARCHAR(255) DEFAULT NULL,
  `map_embed` TEXT,
  `stat_students` INT DEFAULT 0,
  `stat_faculty` INT DEFAULT 0,
  `stat_years` INT DEFAULT 0,
  `stat_courses` INT DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO `settings` (`site_name`,`tagline`,`address`,`phone`,`email`,`stat_students`,`stat_faculty`,`stat_years`,`stat_courses`)
VALUES ('Dr. Ambedkar College of Law','Empowering Through Legal Education Since 1968','Nagsenvan, Aurangabad, Maharashtra','+91-XXXXXXXXXX','info@drambedkarcollegeoflaw.org',1200,40,58,5);

-- Seed a few courses matching the reference site
INSERT INTO `courses` (`name`,`slug`,`duration`,`eligibility`,`fees`,`description`,`sort_order`) VALUES
('BA LLB','ba-llb','5 Years','10+2 from a recognized board','As per norms','Integrated 5 year law degree combining Arts and Law.',1),
('LLB','llb','3 Years','Graduate in any discipline','As per norms','3 year professional law degree for graduates.',2),
('LLM','llm','2 Years','LLB graduate','As per norms','Master of Laws with specialization options.',3),
('Diploma in Intellectual Property Law','diploma-ipr','1 Year','Graduate in any discipline','As per norms','Specialized diploma covering patents, trademarks & copyright law.',4),
('Diploma in Medical Jurisprudence','diploma-medical-jurisprudence','1 Year','Graduate in any discipline','As per norms','Diploma covering medico-legal principles and practice.',5);

-- Seed default pages matching the reference site's menu
INSERT INTO `pages` (`title`,`slug`,`menu_group`,`content`) VALUES
('Mission & Vision','mission-vision','About','<p>Our mission is to provide accessible, high quality legal education inspired by the vision of Dr. B. R. Ambedkar, empowering students from all sections of society.</p>'),
('Chairman''s Desk','chairman-desk','About','<p>Message from the Chairman of the People''s Education Society.</p>'),
('Principal''s Desk','principals-desk','About','<p>Message from the Principal.</p>'),
('Downloads','downloads','About','<p>Important downloadable documents and forms.</p>'),
('Admission','admission','Academic','<p>Admission process and eligibility information.</p>'),
('Academic Calendar','academic-calendar','Academic','<p>Academic calendar for the current session.</p>'),
('Academic Outcomes','academic-outcomes','Academic','<p>Programme outcomes and course outcomes.</p>'),
('IQAC','iqac','NAAC','<p>Internal Quality Assurance Cell details.</p>'),
('Certificates','certificates','NAAC','<p>College certificates and approvals.</p>'),
('AQAR Reports','aqar-reports','NAAC','<p>Annual Quality Assurance Reports.</p>'),
('DVV Clarifications','dvv-clarifications','NAAC','<p>DVV clarification documents.</p>'),
('Building','building','Infrastructure','<p>Details about the college building and campus.</p>'),
('Syllabus','syllabus','Student Corner','<p>Course-wise syllabus documents.</p>'),
('Time Table','time-table','Student Corner','<p>Class and exam time tables.</p>'),
('GOI Scholarship','goi-scholarship','Student Corner','<p>Government of India scholarship scheme information.</p>'),
('Vishaka Committee','vishaka-committee','Student Corner','<p>Vishaka Committee (Internal Complaints Committee) details.</p>'),
('Anti Ragging','anti-ragging','Student Corner','<p>Anti-ragging policy and committee.</p>'),
('R.T.I.','rti','Student Corner','<p>Right to Information details.</p>'),
('Student Achievement','student-achievement','Student Corner','<p>Achievements of our students.</p>'),
('Alumni','alumni','Student Corner','<p>Alumni network and association.</p>'),
('Student Feedback','student-feedback','Student Corner','<p>Student feedback form and analysis.</p>'),
('Magazine','magazine','Student Corner','<p>College magazine archive.</p>'),
('Documents For NAAC','documents-for-naac','NAAC','<p>SSR and supporting documents submitted for NAAC assessment.</p>'),
('AQAR 2016-17','aqar-2016-17','NAAC','<p>Annual Quality Assurance Report for the year 2016-17.</p>'),
('AQAR 2017-18','aqar-2017-18','NAAC','<p>Annual Quality Assurance Report for the year 2017-18.</p>'),
('AQAR 2018-19','aqar-2018-19','NAAC','<p>Annual Quality Assurance Report for the year 2018-19.</p>'),
('AQAR 2019-20','aqar-2019-20','NAAC','<p>Annual Quality Assurance Report for the year 2019-20.</p>'),
('AQAR 2020-21','aqar-2020-21','NAAC','<p>Annual Quality Assurance Report for the year 2020-21.</p>'),
('AQAR 2021-22','aqar-2021-22','NAAC','<p>Annual Quality Assurance Report for the year 2021-22.</p>'),
('College Profile','college-profile','NAAC','<p>Institutional profile submitted for NAAC assessment.</p>'),
('Extended Profile','extended-profile','NAAC','<p>Extended profile data submitted for NAAC assessment.</p>'),
('Criteria 1','criteria-1','NAAC','<p>Criteria 1: Curricular Aspects.</p>'),
('Criteria 2','criteria-2','NAAC','<p>Criteria 2: Teaching-Learning and Evaluation.</p>'),
('Criteria 3','criteria-3','NAAC','<p>Criteria 3: Research, Innovations and Extension.</p>'),
('Criteria 4','criteria-4','NAAC','<p>Criteria 4: Infrastructure and Learning Resources.</p>'),
('Criteria 5','criteria-5','NAAC','<p>Criteria 5: Student Support and Progression.</p>'),
('Criteria 6','criteria-6','NAAC','<p>Criteria 6: Governance, Leadership and Management.</p>'),
('Criteria 7','criteria-7','NAAC','<p>Criteria 7: Institutional Values and Best Practices.</p>');

-- Seed services
INSERT INTO `services` (`title`,`slug`,`icon`,`short_desc`,`sort_order`) VALUES
('Central Library','central-library','fa-book','Rich collection of law journals, books and digital resources.',1),
('Hostel','hostel','fa-building','Safe and comfortable hostel facility for outstation students.',2),
('Computer Lab / IT Services','computer-lab','fa-laptop','Modern computer lab with internet access for research and learning.',3);

-- Seed FAQ
INSERT INTO `faqs` (`question`,`answer`,`sort_order`) VALUES
('What courses does the college offer?','We offer BA LLB (5 Years), LLB (3 Years), LLM (2 Years), and diploma programs in IPR and Medical Jurisprudence.',1),
('What is the admission process?','Admission is based on eligibility criteria and merit list. Visit the Admission page for detailed steps.',2),
('Is hostel facility available?','Yes, hostel facility is available for outstation students, subject to availability.',3);
