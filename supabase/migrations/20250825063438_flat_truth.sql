-- Municipality Councillor Website Database Schema
-- This file contains the complete database structure for cPanel/shared hosting

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `subtitle_en` text,
  `subtitle_hi` text,
  `subtitle_mr` text,
  `image` varchar(500) NOT NULL,
  `cta_text_en` varchar(100) DEFAULT NULL,
  `cta_text_hi` varchar(100) DEFAULT NULL,
  `cta_text_mr` varchar(100) DEFAULT NULL,
  `cta_link` varchar(255) DEFAULT NULL,
  `order_index` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) NOT NULL,
  `name_hi` varchar(255) DEFAULT NULL,
  `name_mr` varchar(255) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `dob` date NOT NULL,
  `address_en` text,
  `address_hi` text,
  `address_mr` text,
  `education_en` text,
  `education_hi` text,
  `education_mr` text,
  `occupation_en` varchar(255) DEFAULT NULL,
  `occupation_hi` varchar(255) DEFAULT NULL,
  `occupation_mr` varchar(255) DEFAULT NULL,
  `family_en` text,
  `family_hi` text,
  `family_mr` text,
  `political_idol_en` varchar(255) DEFAULT NULL,
  `political_idol_hi` varchar(255) DEFAULT NULL,
  `political_idol_mr` varchar(255) DEFAULT NULL,
  `experience_en` text,
  `experience_hi` text,
  `experience_mr` text,
  `plans_en` text,
  `plans_hi` text,
  `plans_mr` text,
  `interests_en` text,
  `interests_hi` text,
  `interests_mr` text,
  `vision_en` text,
  `vision_hi` text,
  `vision_mr` text,
  `expertise_en` text,
  `expertise_hi` text,
  `expertise_mr` text,
  `expectations_en` text,
  `expectations_hi` text,
  `expectations_mr` text,
  `mentor_en` text,
  `mentor_hi` text,
  `mentor_mr` text,
  `party_name_en` varchar(255) DEFAULT NULL,
  `party_name_hi` varchar(255) DEFAULT NULL,
  `party_name_mr` varchar(255) DEFAULT NULL,
  `party_logo` varchar(500) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `problems`
--

CREATE TABLE `problems` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `preferred_time` enum('morning','afternoon','evening') DEFAULT NULL,
  `status` enum('pending','in_progress','resolved') DEFAULT 'pending',
  `admin_notes` text,
  `resolved_date` timestamp NULL DEFAULT NULL,
  `whatsapp_sent` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_work`
--

CREATE TABLE `social_work` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `description_en` text,
  `description_hi` text,
  `description_mr` text,
  `date` date NOT NULL,
  `photos` text,
  `location` varchar(255) DEFAULT NULL,
  `beneficiaries` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `is_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `development_work`
--

CREATE TABLE `development_work` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `description_en` text,
  `description_hi` text,
  `description_mr` text,
  `status` enum('planning','ongoing','completed') DEFAULT 'planning',
  `start_date` date DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `budget` decimal(15,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `photos` text,
  `progress_percentage` int(11) DEFAULT 0,
  `contractor` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `is_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `description_en` text,
  `description_hi` text,
  `description_mr` text,
  `type` enum('image','video','press','youtube') NOT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `date` date NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tags` text,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `date` (`date`),
  KEY `category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `description_en` text,
  `description_hi` text,
  `description_mr` text,
  `type` enum('photo','video') NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `date` date NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `album` varchar(100) DEFAULT NULL,
  `keywords` text,
  `order_index` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `category` (`category`),
  KEY `album` (`album`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news_events`
--

CREATE TABLE `news_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_hi` varchar(255) DEFAULT NULL,
  `title_mr` varchar(255) DEFAULT NULL,
  `content_en` text,
  `content_hi` text,
  `content_mr` text,
  `excerpt_en` text,
  `excerpt_hi` text,
  `excerpt_mr` text,
  `featured_image` varchar(500) DEFAULT NULL,
  `date` date NOT NULL,
  `type` enum('news','event') DEFAULT 'news',
  `is_featured` tinyint(1) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `event_date` datetime DEFAULT NULL,
  `event_location` varchar(255) DEFAULT NULL,
  `tags` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `type` (`type`),
  KEY `is_featured` (`is_featured`),
  KEY `is_published` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `content_en` text NOT NULL,
  `content_hi` text,
  `content_mr` text,
  `rating` int(11) DEFAULT 5,
  `location` varchar(255) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_approved` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_featured` (`is_featured`),
  KEY `is_approved` (`is_approved`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `voter_id` varchar(50) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `availability` text,
  `skills` text,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `is_active` tinyint(1) DEFAULT 1,
  `joined_date` date DEFAULT NULL,
  `admin_notes` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobile` (`mobile`),
  UNIQUE KEY `voter_id` (`voter_id`),
  KEY `status` (`status`),
  KEY `ward` (`ward`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_tasks`
--

CREATE TABLE `volunteer_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `volunteer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `assigned_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('assigned','in_progress','completed','cancelled') DEFAULT 'assigned',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `location` varchar(255) DEFAULT NULL,
  `notes` text,
  `completion_notes` text,
  `completion_date` date DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `volunteer_id` (`volunteer_id`),
  KEY `status` (`status`),
  KEY `assigned_date` (`assigned_date`),
  CONSTRAINT `volunteer_tasks_ibfk_1` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `citizen_name` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text,
  `job_title` varchar(255) DEFAULT NULL,
  `job_description` text,
  `experience` int(11) DEFAULT 0,
  `skills` text,
  `education` varchar(255) DEFAULT NULL,
  `resume` varchar(500) DEFAULT NULL,
  `salary_expectation` varchar(100) DEFAULT NULL,
  `availability` varchar(100) DEFAULT NULL,
  `job_type` enum('full_time','part_time','contract','freelance') DEFAULT 'full_time',
  `status` enum('active','contacted','hired','closed') DEFAULT 'active',
  `admin_notes` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `job_type` (`job_type`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','closed') DEFAULT 'new',
  `admin_reply` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `festival_wishes`
--

CREATE TABLE `festival_wishes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `festival_name` varchar(255) NOT NULL,
  `message_en` text,
  `message_hi` text,
  `message_mr` text,
  `image` varchar(500) DEFAULT NULL,
  `date` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) UNIQUE NOT NULL,
  `email` varchar(255) UNIQUE NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','editor','viewer') DEFAULT 'editor',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) UNIQUE NOT NULL,
  `setting_value` text,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `description` text,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Insert sample data
--

INSERT INTO `admin_users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@nagarsevak.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Site Administrator', 'admin');

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `description`) VALUES
('site_title', 'Municipal Councillor', 'text', 'Website title'),
('contact_phone', '+91 98765 43210', 'text', 'Contact phone number'),
('contact_email', 'councillor@nagarsevak.com', 'text', 'Contact email'),
('whatsapp_number', '919876543210', 'text', 'WhatsApp number for notifications'),
('office_address', 'Ward Office, Municipal Corporation, City, State - 123456', 'text', 'Office address'),
('google_maps_embed', '', 'text', 'Google Maps embed URL'),
('facebook_url', '', 'text', 'Facebook page URL'),
('instagram_url', '', 'text', 'Instagram profile URL'),
('linkedin_url', '', 'text', 'LinkedIn profile URL'),
('youtube_url', '', 'text', 'YouTube channel URL'),
('twitter_url', '', 'text', 'Twitter profile URL');

COMMIT;