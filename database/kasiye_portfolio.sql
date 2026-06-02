-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 04:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasiye_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `views` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certifications`
--

CREATE TABLE `certifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `credential_id` varchar(255) DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `verification_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certifications`
--

INSERT INTO `certifications` (`id`, `title`, `institution`, `description`, `issue_date`, `expiry_date`, `credential_id`, `certificate_file`, `verification_url`, `created_at`, `updated_at`) VALUES
(1, 'MVC With ASP.NET', 'Professional Training', NULL, '2023-06-01', NULL, NULL, 'certificates/jRekHzgxeN0LMIsSQO4rxfAyMb0tjueNkpwRieqX.jpg', NULL, '2026-06-02 07:14:07', '2026-06-02 08:02:06'),
(2, 'Oracle Database 12C Administrator', 'Oracle', NULL, '2023-03-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(3, 'Graphics Design', 'Adobe Certified', 'Adobe Photoshop, InDesign, Illustrator', '2023-01-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(4, 'ISO 9001:2015 - Quality Management System (QMS)', 'ISO', NULL, '2024-01-15', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(5, 'ISO 14001:2015 - Environmental Management System (EMS)', 'ISO', NULL, '2024-01-15', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(6, 'ISO 45001:2018 - Occupational Health and Safety', 'ISO', NULL, '2024-01-15', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(7, 'ISO/IEC 27001:2013 - Information Security Management', 'ISO', NULL, '2024-01-15', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(8, 'Internal Audit and Compliance Support', 'Professional Training', NULL, '2024-02-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(9, 'Managing System Audit', 'Professional Training', NULL, '2023-10-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(10, 'Quality Management System Development', 'Professional Training', NULL, '2023-11-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(11, 'Office Machine Maintenance', 'Technical Training', 'Copier, Printer, Scanner Maintenance', '2023-05-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(12, 'HTML5, CSS, JavaScript, Bootstrap, SQL', 'Web Development', NULL, '2022-12-01', NULL, NULL, NULL, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text NOT NULL,
  `company_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `company_name`, `position`, `start_date`, `end_date`, `is_current`, `description`, `company_logo`, `created_at`, `updated_at`) VALUES
(1, 'Alemayehu Ketema General Contractor', 'System Administrator (Head Office)', '2025-11-01', NULL, 1, 'Managing complex IT systems, ensuring high network availability, safeguarding data integrity, and overseeing critical infrastructure development. Responsible for full-stack troubleshooting capabilities, systems optimization, and technical leadership.', NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(2, 'TNT Construction And Trading', 'IT Support Specialist', '2024-01-01', NULL, 1, 'Providing technical assistance and support to users, ensuring all IT systems function effectively. Strong problem-solving skills, communication abilities, and passion for helping others.', NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(3, 'Alemayehu Ketema General Contractor', 'Website Administrator', '2022-02-01', '2024-02-01', 0, 'Managing and optimizing company website, ensuring seamless user experience, maintaining site performance, and implementing updates aligned with business objectives.', NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(4, 'Alemayehu Ketema General Contractor', 'Content Manager', '2020-03-01', '2022-02-01', 0, 'Leading development and management of content related to ICT initiatives. Creating informative and engaging content showcasing products, services, and industry insights.', NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_02_074603_create_projects_table', 1),
(5, '2026_06_02_074603_create_services_table', 1),
(6, '2026_06_02_074603_create_skills_table', 1),
(7, '2026_06_02_074604_create_certifications_table', 1),
(8, '2026_06_02_074604_create_experiences_table', 1),
(9, '2026_06_02_074604_create_messages_table', 1),
(10, '2026_06_02_074605_create_galleries_table', 1),
(11, '2026_06_02_074607_create_blogs_table', 1),
(12, '2026_06_02_075705_add_is_admin_to_users_table', 1),
(13, '2026_06_02_114532_add_profile_fields_to_users_table', 2),
(14, '2026_06_02_123232_add_cv_path_to_users_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `technologies` varchar(255) NOT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `completion_date` date NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `category`, `description`, `image`, `technologies`, `project_url`, `github_url`, `completion_date`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'Enterprise Content Management System', 'Web Application', 'A comprehensive content management system developed for Alemayehu Ketema General Contractor to manage digital content, websites, and online presence effectively.', NULL, 'Laravel, PHP, MySQL, Bootstrap, JavaScript', NULL, NULL, '2023-12-15', 1, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(2, 'Network Security Implementation', 'Network Engineering', 'Enterprise network security implementation including firewall configuration, intrusion detection systems, and security policies aligned with ISO 27001 standards.', NULL, 'Cisco, Firewall, IDS/IPS, ISO 27001', NULL, NULL, '2024-02-28', 1, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(3, 'Quality Management Dashboard', 'Enterprise System', 'Dashboard system for tracking and managing ISO 9001, 14001, 45001 compliance, audit findings, and quality management processes.', NULL, 'ASP.NET MVC, SQL Server, Bootstrap, Chart.js', NULL, NULL, '2024-01-20', 1, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(4, 'CCTV Surveillance Network', 'Security Systems', 'Professional CCTV installation project for commercial building with 32 IP cameras, NVR setup, and remote monitoring capabilities.', 'projects/1780397981_cctv-surveillance-network.jpg', 'IP Cameras, NVR, Network Configuration, Remote Access', NULL, NULL, '2023-11-10', 0, '2026-06-02 07:14:07', '2026-06-02 07:59:41'),
(5, 'Corporate Website Development', 'Web Development', 'Modern responsive website development for TNT Construction And Trading with company portfolio, project showcase, and contact management.', NULL, 'Laravel, Bootstrap, JavaScript, MySQL', NULL, NULL, '2024-03-01', 1, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(6, 'System Audit Management Tool', 'Enterprise Software', 'Tool for managing and tracking system audits, compliance checks, and internal audit processes for ISO certification maintenance.', NULL, 'Python, Django, PostgreSQL, Bootstrap', NULL, NULL, '2024-02-15', 0, '2026-06-02 07:14:07', '2026-06-02 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `image`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Software Development', 'Custom web applications, ERP systems, and database management solutions using Laravel, ASP.NET, and modern frameworks.', 'fas fa-code', NULL, 1, 1, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(2, 'Graphics Design', 'Professional branding, posters, banners, and social media designs using Adobe Photoshop, Illustrator, and InDesign.', 'fas fa-paint-brush', NULL, 1, 2, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(3, 'Network Installation & Security', 'Enterprise network design, configuration, cybersecurity implementation, and cloud computing solutions.', 'fas fa-network-wired', NULL, 1, 3, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(4, 'CCTV & Security Systems', 'Professional security surveillance systems, IP camera configuration, NVR/DVR setup, and access control systems.', 'fas fa-video', NULL, 1, 4, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(5, 'System Administration', 'Server management, system audit, quality management systems, and IT infrastructure maintenance.', 'fas fa-server', NULL, 1, 5, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(6, 'IT Support & Maintenance', 'Hardware and software maintenance, office machine maintenance (Copier, Printer, Scanner), and technical support.', 'fas fa-laptop-code', NULL, 1, 6, '2026-06-02 07:14:07', '2026-06-02 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('JhMRWqZ8FsKObJOE9fjgxIcQ8FI11U59hCVTWPZb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia1RlVDU1bUNwYndtcEZObU40RVJYU2dMeFMyd1UxQkJ3ZkI0U2hZeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780407555),
('P9FnVF07C5OAQHqlD8j8PAATQMEmDK0I1KyiWewB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRVVKeXNDazA0N2c2eFZqRUlvV2xXTGk4MFpHeVNxNHZtUUVhMTBXaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9qZWN0cyI7czo1OiJyb3V0ZSI7czoxNDoicHJvamVjdHMuaW5kZXgiO319', 1780408113);

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `percentage` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `skill_name`, `category`, `percentage`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Laravel / PHP', 'development', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(2, 'ASP.NET MVC', 'development', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(3, 'JavaScript / jQuery', 'development', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(4, 'HTML5 / CSS3 / Bootstrap', 'development', 90, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(5, 'SQL / Database Management', 'development', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(6, 'Oracle Database 12C', 'development', 75, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(7, 'Adobe Photoshop', 'design', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(8, 'Adobe Illustrator', 'design', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(9, 'Adobe InDesign', 'design', 75, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(10, 'Network Design & Configuration', 'networking', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(11, 'Cybersecurity', 'networking', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(12, 'Cloud Computing', 'networking', 75, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(13, 'Information Security (ISO 27001)', 'networking', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(14, 'System Audit', 'sysadmin', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(15, 'Quality Management Systems', 'sysadmin', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(16, 'ISO Standards Implementation', 'sysadmin', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(17, 'Office Machine Maintenance', 'sysadmin', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(18, 'Server Management', 'sysadmin', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(19, 'CCTV Installation', 'cctv', 85, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(20, 'IP Camera Configuration', 'cctv', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(21, 'NVR/DVR Setup', 'cctv', 80, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07'),
(22, 'Access Control Systems', 'cctv', 75, NULL, '2026-06-02 07:14:07', '2026-06-02 07:14:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`, `phone`, `address`, `bio`, `profile_image`, `cv_path`) VALUES
(1, 'Kasiye Taye', 'kasiye620@gmail.com', NULL, '$2y$12$AhaV6H20QxLgM2lD4XZ.YeUjDBPLZcFkeLH5udxsFvbXa5bD7Ag0e', NULL, '2026-06-02 07:14:07', '2026-06-02 09:59:38', 1, NULL, NULL, NULL, 'profiles/1780405178_Kasiye_Taye.jpg', 'cvs/cv_1780403992_Kasiye_Taye.pdf');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `certifications`
--
ALTER TABLE `certifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certifications`
--
ALTER TABLE `certifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
