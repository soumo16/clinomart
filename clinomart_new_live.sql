-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2026 at 12:35 PM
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
-- Database: `clinomart_new_live`
--

-- --------------------------------------------------------

--
-- Table structure for table `advertisements`
--

CREATE TABLE `advertisements` (
  `id` int(11) NOT NULL,
  `ad_type` enum('banner','ad') NOT NULL,
  `ad_format` enum('image','video') DEFAULT 'image',
  `pages` varchar(200) DEFAULT NULL,
  `file_path` longtext NOT NULL,
  `file_name` longtext NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `ad_link` longtext DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advertisements`
--

INSERT INTO `advertisements` (`id`, `ad_type`, `ad_format`, `pages`, `file_path`, `file_name`, `file_type`, `file_size`, `ad_link`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(17, 'banner', 'image', 'home,doctor_list', 'uploads/ads/ad_6981ce9343a05.jpg', 'ad_6981ce9343a05.jpg', 'image/jpeg', 327758, 'https://www.google.com/', 'active', 0, '2026-02-03 10:31:47', '2026-02-04 07:22:44'),
(18, 'banner', 'image', 'home,clinic_list', 'uploads/ads/ad_6985977226756_clinic2.png', 'ad_6981ce9343ea2.jpg', 'image/jpeg', 7832, 'https://www.google.com/', 'active', 1, '2026-02-03 10:31:47', '2026-02-06 07:33:49'),
(19, 'banner', 'image', 'home,doctor_list', 'uploads/ads/ad_6985977229739_clinic1.jpg', 'ad_6981ce9344338.jpeg', 'image/jpeg', 24837, 'https://www.google.com/', 'active', 2, '2026-02-03 10:31:47', '2026-02-06 07:33:55');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `firstName` varchar(255) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `doctorId` varchar(255) DEFAULT NULL,
  `bookingId` varchar(255) DEFAULT NULL,
  `bookingDate` varchar(255) DEFAULT NULL,
  `bookingTime` varchar(255) DEFAULT NULL,
  `bookingFee` varchar(255) DEFAULT NULL,
  `consultFee` varchar(255) DEFAULT NULL,
  `total` int(11) NOT NULL,
  `paymentMethod` varchar(25) NOT NULL,
  `issue` varchar(200) NOT NULL,
  `mailSent` tinyint(1) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `date`, `firstName`, `lastName`, `email`, `phone`, `doctorId`, `bookingId`, `bookingDate`, `bookingTime`, `bookingFee`, `consultFee`, `total`, `paymentMethod`, `issue`, `mailSent`, `status`) VALUES
(1, '2025-11-27', '', NULL, NULL, '', '', 'CM81989', '27 Nov 2025', '', NULL, NULL, 0, '', '', 0, 'emergency');

-- --------------------------------------------------------

--
-- Table structure for table `booking_remarks_clinic`
--

CREATE TABLE `booking_remarks_clinic` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_table`
--

CREATE TABLE `booking_table` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `clinic_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `booking_no` varchar(50) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `reminded` tinyint(1) DEFAULT 0,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `image_url` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clinics`
--

CREATE TABLE `clinics` (
  `id` int(11) NOT NULL,
  `clinic_order` int(11) DEFAULT 999,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `clinic_name` varchar(255) NOT NULL,
  `altphoneNumber` varchar(20) DEFAULT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `bio` text DEFAULT NULL,
  `addressLine1` varchar(255) NOT NULL,
  `addressLine2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `longitude` varchar(50) NOT NULL,
  `latitude` varchar(50) NOT NULL,
  `postalCode` varchar(20) NOT NULL,
  `services` text NOT NULL,
  `specialist` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `clinicCode` varchar(50) NOT NULL,
  `clinicImg` longtext DEFAULT NULL,
  `additional_images` longtext DEFAULT NULL,
  `qr_code` longtext NOT NULL,
  `liveConsult` varchar(10) DEFAULT 'off',
  `location` varchar(50) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `date_created` date DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `clinic_status` varchar(20) DEFAULT 'inactive',
  `login_times` int(11) DEFAULT 0,
  `verified` varchar(10) DEFAULT NULL,
  `executive_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinics`
--

INSERT INTO `clinics` (`id`, `clinic_order`, `username`, `email`, `clinic_name`, `altphoneNumber`, `phoneNumber`, `bio`, `addressLine1`, `addressLine2`, `city`, `state`, `country`, `longitude`, `latitude`, `postalCode`, `services`, `specialist`, `category`, `clinicCode`, `clinicImg`, `additional_images`, `qr_code`, `liveConsult`, `location`, `status`, `date_created`, `joining_date`, `reason`, `password`, `clinic_status`, `login_times`, `verified`, `executive_id`) VALUES
(2, 3, 'joydebmedicos', 'soumyadeepdasmodak@gmail.com', 'JOYDEB MEDICOS', '9038418540', '9038418544', '<p><strong>Joydeb Medicos</strong> - Your Trusted Multi-Speciality Healthcare Point in Indaragora, Bankura, West Bengal.&nbsp;</p>\r\n<p><strong>Joydeb Medicos</strong> is a well-equipped multi-speaciality clinic located in Indaragora, Bankura, West Bengal dedicated to providing comprehensive healthcare under one roof. The Clinic features experienced doctors\' chambers and a fully stocked pharmacy for convenient access to essential medicines and healthcare products.</p>\r\n<p><strong>Specialized Medical Services Available:</strong></p>\r\n<ul>\r\n<li>General Medicine &amp; Critical Care</li>\r\n<li>Neurology &amp; Spine Care</li>\r\n<li>Orthopedics</li>\r\n<li>Paediatrics (Child Specialist)</li>\r\n<li>Dermatology (Skin)</li>\r\n<li>ENT (Ear, Nose &amp; Throat)</li>\r\n<li>Psychiatry &amp; Mental Health</li>\r\n<li>Ophthalmology (Eye)</li>\r\n</ul>\r\n<p><strong>Key Highlights:</strong></p>\r\n<ul>\r\n<li>Experienced Specialist doctors</li>\r\n<li>In-house pharmacy for instant medicine availability</li>\r\n<li>Patient-friendly environment</li>\r\n<li>Dedicated care for both adults and children</li>\r\n</ul>\r\n<p><strong>Joydeb Medicos&nbsp;</strong>aims to deliver reliable, accessible and affordable medical care to the people of Bankura (West Bengal) and surrounding areas - ensuring your health is always in safe hands.</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;</p>', '#116, Ward No - 2', 'Indaragora', 'Bankura', 'West Bengal', 'India', '87.07374', '23.23274', '722101', 'POLYCLINIC,DOCTORS CHAMBER,PHARMACY', 'MEDICINE,GENERAL MEDICINE,CRITICAL CARE,NEUROLOGY,NEURO SURGERY,SPINE CARE,ORTHOPAEDICS,UROLOGY,PAEDIATRICS,CHILD SPECIALIST,DERMATOLOGY,SKIN CARE,ENT,EAR NOSE & THROAT,PSYCHIATRY,MENTAL HEALTH,OPHTHAMOLOGY,EYE CARE', 'Allopathy', 'CM/C/JM739', 'images/clinic_68ff791e9f850/profile/main_1768293838_696605cea4583.jpeg', '[\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be652b2.jpeg\",\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be6567a.png\"]', '', 'off', 'urban', 'approved', '2025-10-27', '2025-10-27', NULL, 'e4b2a4df22c103fd', 'active', 32, NULL, 49),
(3, 2, 'sanvika', 'bhandarisudipta8@gmail.com', 'Astha Medicare', '8617015756', '7810841397', '<p>Located in Puabagan, Bankura, West Bengal, <strong>Astha Medicare</strong> is a trusted and moder</p>', '318, Puabagan, Rajgram', 'PO - Bhagabandh, PS - Bankura', 'Bankura', 'West Bengal', 'India', '87.02481', '23.2089', '722146', 'Polyclinic,Doctor Chamber,Medicine Shop,ECG,PFT,Endoscopy,Colonoscopy,Bronchoscopy,Skin Prick Allerg', 'General Medicine,Gastroenterology,Allergy Specialization,Paediatric,Child Specialist,Pulmonology,Che', 'Homeopathy', 'CM/C/AM374', 'images/clinic_690360c8d8791/profile/main_1761829064.jpg', '', '', 'off', 'rural', 'approved', '2025-10-30', '2025-10-30', NULL, '40bc0bed16704977', 'active', 0, NULL, 49),
(7, 999, 'drert', 'g@mail.com', 'dfree', '', '9038418540', '<p>rerty</p>', '', NULL, '', '', '', '', '', '', 'Tooth cleaning ', 'Children Care,Dental Care', 'Homeopathy', 'CM/C/D797', 'images/CM/C/D797/profile/main_694a9ac1d60e15.95764658.png', 'images/CM/C/D797/profile/img_694a9ac1d633f7.43288135.png', '', 'off', 'urban', 'approved', '2025-12-23', NULL, NULL, NULL, 'active', 0, NULL, 49),
(8, 1, 'sanvika2', 'bhandarisudipta8@gmail.com', 'Md enterprise', '8617015756', '7810841397', '<p>Located in Puabagan, Bankura, West Bengal, <strong>Astha Medicare</strong> is a trusted and moder</p>', '318, Puabagan, Rajgram', 'PO - Bhagabandh, PS - Bankura', 'Bankura', 'West Bengal', 'India', '87.02481', '23.2089', '722146', 'Polyclinic,Doctor Chamber,Medicine Shop,ECG,PFT,Endoscopy,Colonoscopy,Bronchoscopy,Skin Prick Allerg', 'General Medicine,Gastroenterology,Allergy Specialization,Paediatric,Child Specialist,Pulmonology,Che', 'Homeopathy', 'CM/C/AM374', 'images/clinic_690360c8d8791/profile/main_1768224909_6964f88db82aa.jpeg', '[]', '', 'off', 'rural', 'approved', '2025-10-30', '2025-10-30', NULL, '40bc0bed16704977', 'active', 1, NULL, 49),
(11, 999, 'frester', 'r@mail.com', 'frester', '', '9883797547', '<p>fresdd</p>', 'liluah', '', 'liluah', 'wb', 'India', '45.56', '67.43', '712267', 'Tooth cleaning', 'Children Care,Dental Care', 'Ayurveda', 'CM/C/F681', 'images/clinic_694bf5be624dd6.66521098/profile/main_694bf5be63d42.png', '[\"images/clinic_694bf5be624dd6.66521098/profile/additional_694bf5be64fdd.jpeg\",\"images/clinic_694bf5be624dd6.66521098/profile/additional_694bf5be652b2.jpeg\",\"images/clinic_694bf5be624dd6.66521098/profile/additional_694bf5be6567a.png\"]', 'images/clinic_694bf5be624dd6.66521098/profile/clinic_qr_11.png', 'off', 'urban', 'pending', '2025-12-24', '2026-01-29', NULL, '85b3d6b7c29338a8', 'active', 0, NULL, 49);

-- --------------------------------------------------------

--
-- Table structure for table `clinicusers`
--

CREATE TABLE `clinicusers` (
  `sl_no` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(25) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `usertype` varchar(255) DEFAULT NULL,
  `userId` varchar(200) NOT NULL,
  `useraccess` varchar(20) NOT NULL,
  `subId` varchar(20) DEFAULT NULL,
  `subCount` varchar(20) DEFAULT NULL,
  `subTime` datetime DEFAULT NULL,
  `slotTime` datetime NOT NULL,
  `slot` int(11) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clinic_documents`
--

CREATE TABLE `clinic_documents` (
  `id` int(11) NOT NULL,
  `clinic_id` varchar(255) DEFAULT NULL,
  `doc_type` varchar(100) NOT NULL,
  `doc_no` varchar(50) NOT NULL,
  `doc_file` varchar(255) NOT NULL,
  `other_doc` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinic_documents`
--

INSERT INTO `clinic_documents` (`id`, `clinic_id`, `doc_type`, `doc_no`, `doc_file`, `other_doc`) VALUES
(1, 'CM/C/JM942', 'trade_license', '0917P781229441', 'images/clinic_68fe2ac9e32f3/documents/doc_1761487561_0.jpg', ''),
(2, 'CM/C/JM942', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68fe2ac9e32f3/documents/doc_1761487561_1.jpg', ''),
(3, 'CM/C/JM942', 'trade_license', '0917P781229441', 'images/clinic_68fe2b0b67025/documents/doc_1761487627_0.jpg', ''),
(4, 'CM/C/JM942', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68fe2b0b67025/documents/doc_1761487627_1.jpg', ''),
(5, 'CM/C/JM942', 'trade_license', '0917P781229441', 'images/clinic_68fe2c962b12e/documents/doc_1761488022_0.jpg', ''),
(6, 'CM/C/JM942', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68fe2c962b12e/documents/doc_1761488022_1.jpg', ''),
(7, 'CM/C/JM942', 'trade_license', '0917P781229441', 'images/clinic_68fe43317fe5f/documents/doc_1761493809_0.jpg', ''),
(8, 'CM/C/JM942', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68fe43317fe5f/documents/doc_1761493809_1.jpg', ''),
(9, 'CM/C/JM942', 'trade_license', '0917P781229441', 'images/clinic_68fe433eaa50c/documents/doc_1761493822_0.jpg', ''),
(10, 'CM/C/JM942', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68fe433eaa50c/documents/doc_1761493822_1.jpg', ''),
(11, 'CM/C/TC900', 'trade_license', '24214', 'images/clinic_68ff2c5ed5995/documents/doc_1761553502_0.jpg', ''),
(12, 'CM/C/TC900', 'registration_certificate', '242143', 'images/clinic_68ff2c5ed5995/documents/doc_1761553502_1.jpg', ''),
(13, 'CM/C/JM739', 'trade_license', '0917P781229441', 'images/clinic_68ff791e9f850/documents/doc_1761573150_0.jpeg', ''),
(14, 'CM/C/JM739', 'registration_certificate', '19EQGPM3571Q1ZY', 'images/clinic_68ff791e9f850/documents/doc_1761573150_1.jpeg', ''),
(15, 'CM/C/AM374', 'trade_license', '1059', 'images/clinic_690360c8d8791/documents/doc_1761829064_0.jpg', ''),
(16, 'CM/C/AM374', 'registration_certificate', '33948424', 'images/clinic_690360c8d8791/documents/doc_1761829064_1.jpg', ''),
(17, 'CM/C/TC233', 'trade_license', '34567', 'images/clinic_694a88053c28a/documents/doc_1766492165_0.pdf', ''),
(18, 'CM/C/TC233', 'registration_certificate', '56789', 'images/clinic_694a88053c28a/documents/doc_1766492165_1.pdf', ''),
(19, 'CM/C/T761', 'trade_license', '456', 'images/clinic_694a8cc93726c/documents/doc_1766493385_0.pdf', ''),
(20, 'CM/C/T761', 'registration_certificate', 'rety', 'images/clinic_694a8cc93726c/documents/doc_1766493385_1.pdf', ''),
(21, 'CM/C/D542', 'trade_license', '567', 'images/CM/C/D542/documents/doc_694a96b6701dc6.19692619.pdf', ''),
(22, 'CM/C/D542', 'registration_certificate', '568', 'images/CM/C/D542/documents/doc_694a96b670e212.29594959.pdf', ''),
(23, 'CM/C/D797', 'trade_license', '45t', 'images/CM/C/D797/documents/doc_694a9ac1d65257.49145207.pdf', ''),
(24, 'CM/C/D797', 'registration_certificate', '56y', 'images/CM/C/D797/documents/doc_694a9ac1d92c50.23367491.pdf', ''),
(25, 'CM/C/T611', 'trade_license', '4', 'images/clinic_694bf285ba4ca1.37773306/documents/doc_694bf285bc7c1.pdf', ''),
(26, 'CM/C/T611', 'registration_certificate', '5', 'images/clinic_694bf285ba4ca1.37773306/documents/doc_694bf285bd6ce.pdf', ''),
(27, 'CM/C/CC231', 'trade_license', '456', 'images/clinic_694bf43f53ec49.53754230/documents/doc_694bf43f5733f.jpeg', ''),
(28, 'CM/C/CC231', 'registration_certificate', '345', 'images/clinic_694bf43f53ec49.53754230/documents/doc_694bf43f5817f.jpeg', ''),
(29, 'CM/C/F681', 'trade_license', '4', 'images/clinic_694bf5be624dd6.66521098/documents/doc_694bf5be659e1.pdf', ''),
(30, 'CM/C/F681', 'registration_certificate', '5', 'images/clinic_694bf5be624dd6.66521098/documents/doc_694bf5be6667d.pdf', '');

-- --------------------------------------------------------

--
-- Table structure for table `clinic_mapping`
--

CREATE TABLE `clinic_mapping` (
  `id` int(11) NOT NULL,
  `clinic_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `date_created` datetime NOT NULL,
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `fees` float(10,2) DEFAULT NULL,
  `discontinuestatus` enum('Y','N') NOT NULL DEFAULT 'N',
  `discontinuetype` varchar(255) DEFAULT NULL,
  `discontinueremarks` longtext DEFAULT NULL,
  `disconby` varchar(255) DEFAULT NULL,
  `userType` varchar(10) DEFAULT NULL,
  `disconddate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinic_mapping`
--

INSERT INTO `clinic_mapping` (`id`, `clinic_id`, `doctor_id`, `date_created`, `status`, `fees`, `discontinuestatus`, `discontinuetype`, `discontinueremarks`, `disconby`, `userType`, `disconddate`) VALUES
(10, 2, 1, '2026-02-10 00:00:00', 'pending', 200.00, 'N', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clinic_reports`
--

CREATE TABLE `clinic_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `report_date` date NOT NULL,
  `clinic_id` int(10) UNSIGNED NOT NULL,
  `doctor_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','reviewed','resolved') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinic_reports`
--

INSERT INTO `clinic_reports` (`id`, `report_date`, `clinic_id`, `doctor_id`, `title`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, '2026-01-29', 2, 1, 'test title', 'test report', 'new', '2026-01-29 10:20:53', '2026-01-29 11:27:46'),
(2, '2026-01-29', 2, 1, 'test report', 'report.', 'new', '2026-01-29 13:31:55', '2026-01-29 13:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `sl_no` int(11) NOT NULL,
  `companyName` varchar(255) DEFAULT NULL,
  `companyEmail` varchar(255) DEFAULT NULL,
  `companyMobileNo` varchar(255) DEFAULT NULL,
  `companyGst` varchar(255) DEFAULT NULL,
  `companyLink` varchar(255) DEFAULT NULL,
  `companyInvoiceNo` varchar(255) DEFAULT NULL,
  `companyVoucherNo` varchar(255) NOT NULL,
  `companyInvoicePostfix` varchar(255) DEFAULT NULL,
  `companyAddress` varchar(255) DEFAULT NULL,
  `currentYear` varchar(255) DEFAULT NULL,
  `companyLogo` varchar(255) DEFAULT NULL,
  `bankName` varchar(200) NOT NULL,
  `ifsc` varchar(200) NOT NULL,
  `accountNumber` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`sl_no`, `companyName`, `companyEmail`, `companyMobileNo`, `companyGst`, `companyLink`, `companyInvoiceNo`, `companyVoucherNo`, `companyInvoicePostfix`, `companyAddress`, `currentYear`, `companyLogo`, `bankName`, `ifsc`, `accountNumber`) VALUES
(1, 'Clinomart', 'contact.clinomart@gmail.com', '7384958496', '', '', 'CM', 'CM', '1', '224/2/A, Cinema Road, Bankura-722101, W.B\n', '2025', 'uploads/logo.png', 'CANARA', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `doctor_order` int(11) DEFAULT 0,
  `doctorImg` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `phoneNumber` varchar(15) DEFAULT NULL,
  `whatsappNumber` varchar(20) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` varchar(50) DEFAULT NULL,
  `regNumber` varchar(255) DEFAULT NULL,
  `doctorCode` varchar(50) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `addressLine1` varchar(255) DEFAULT NULL,
  `addressLine2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `postalCode` varchar(15) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `specialist` text DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `education` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `clinicId` varchar(10) DEFAULT NULL,
  `executiveId` int(11) DEFAULT NULL,
  `blockTime` varchar(50) DEFAULT NULL,
  `joiningDate` date DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `doctorStatus` varchar(50) DEFAULT NULL,
  `loginTimes` varchar(255) DEFAULT NULL,
  `verified` varchar(10) DEFAULT NULL,
  `discontinueremarks` longtext DEFAULT NULL,
  `disconby` varchar(255) DEFAULT NULL,
  `disconddate` varchar(255) DEFAULT NULL,
  `discontinuestatus` enum('Y','N') NOT NULL DEFAULT 'N',
  `liveConsult` varchar(10) DEFAULT NULL,
  `qr_code` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `doctor_order`, `doctorImg`, `username`, `email`, `firstName`, `lastName`, `phoneNumber`, `whatsappNumber`, `gender`, `dob`, `regNumber`, `doctorCode`, `bio`, `addressLine1`, `addressLine2`, `city`, `state`, `country`, `postalCode`, `services`, `specialist`, `category`, `education`, `experience`, `status`, `date_created`, `clinicId`, `executiveId`, `blockTime`, `joiningDate`, `reason`, `password`, `doctorStatus`, `loginTimes`, `verified`, `discontinueremarks`, `disconby`, `disconddate`, `discontinuestatus`, `liveConsult`, `qr_code`) VALUES
(1, 999, 'images/690605aa3604f/main_1768294138_696606fa5bbc5.jpg', 'mothersdentalcare', 'soumoghsh78@gmail.com', 'Abhidiptaa', 'Dutta', '7384958496', '8101422770', 'Male', '', '6200A', 'CM/AD/7175', '<p>I am a dentist by profession but i love to play with vitamin and minerals as i love to have healthy gums for my patients.</p>', 'C/O - M S Dutta, Abhinash Sarani', 'Behind Nilkantha Bhavan, Chandmaridanga', 'Bankura', 'West Bengal', 'India', '722101', 'Routine Dental Check-Ups,Teeth Cleaning & Polishing,Dental Fillings (For Cavities),Tooth Extraction,Teeth Whitening,Tooth Bonding,Dental Crowns & Bridges,Dentures,Dental Implants,Orthodontic Treatment,Pediatric Dentistry,Gum Disease Treatment,Scaling & Root Planing,Root Canal Therapy,Retreatment of Failed Root Canals,Emergency Dental Care,Tooth Removal,Minor Oral Surgical Procedures,Gum Surgery', 'Bachelor of Dental Surgery (BDS)', 'Allopathy', '[{\"degree\":\"BDS\",\"college\":\"HMS\",\"year\":\"2014\"}]', '[{\"hospital\":\"Shamayita Jeevan Shourya Hospital, Amarkanan, Bankura\",\"from\":\"May 2023\",\"to\":\"Present\",\"designation\":\"HOD\"}]', 'approved', '2025-11-01', '', 49, '', '2025-11-19', NULL, 'acab6b8d3c685b8f', 'active', '5', NULL, NULL, NULL, NULL, 'N', 'on', ''),
(5, 1, 'images/691e0bf01dcaf/1763576816.jpeg', 'ronniejr', 'soumog.dspl@gmail.com', 'ronnie', 'junior', '9038418540', '9038418540', 'Male', '2025-11-04', '6500RJRR', 'CM/RJ/3903', '<p>king</p>', 'kolkata', 'kolkataa', 'kolkata', 'kolkata', 'India', '715548', 'Tooth cleaning', 'Children Care,Dental Care', 'Homeopathy', '[{\"degree\":\"md\",\"college\":\"amoe\",\"year\":\"2017\"}]', '[]', 'approved', '2025-11-19', '', 49, '', '2026-02-03', 'Misinformation', NULL, 'active', '2', NULL, NULL, NULL, NULL, 'N', 'on', 'images/691e0bf01dcaf/doctor_qr_5.png'),
(6, 4, 'images/692039ad14811/1763719597.png', 'testdocc', 'soumog.dspl@gmail.com', 'king', 'kuta', '7384958496', '918101146602', 'Male', '1994-03-23', '6200A', 'CM/KK/8363', '<p>docotor</p>', 'BANKURA', 'BANKURA', 'BANKURA', 'WEST BENGAL', 'India', '712258', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"tioip\",\"year\":\"2011\"}]', '[]', 'approved', '2025-11-21', '', 49, '', '2025-11-27', NULL, '61015e994a5ae227', 'active', NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(7, 999, 'images/6969d8fd50636/1768544509.png', 'johnsonthomas', 'srikantakundu13@gmail.com', 'Johnson', 'Thomas', '7384958496', '918101422770', 'Male', '1996-05-06', '6200A', 'CM/JT/1524', '<p>A <strong>gynecologist</strong> is a medical specialist dedicated to the health and well-being of women. They are trained to diagnose and treat conditions related to the female reproductive system, including menstrual disorders, pregnancy, childbirth, and menopause. Gynecologists also provide preventive care such as regular check-ups, screenings, and health guidance. With compassion and expertise, they support women&rsquo;s health at every stage of life, from adolescence to motherhood and beyond.</p>', '335/A', 'Kamrarmath', 'Bankura', 'West Bengal', 'India', '722101', 'Routine Gyneocological Check Up,Menstrual disorder diagnosis and treatment,Pregnancy care and antenatal check-ups,Childbirth and postnatal care,Family planning and contraception guidance,Infertility evaluation and treatment', 'Gyneocologist & Obstetrics', 'Allopathy', '[{\"degree\":\"MBBS., MD (G&O)\",\"college\":\"Viswa Bharati\",\"year\":\"2002\"}]', '[{\"hospital\":\"Bankura Sammilani Medical College & Hospital\",\"from\":\"2005\",\"to\":\"2010\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-16', '', 49, '', '2026-01-16', NULL, '3077d47de33161cd', 'active', NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(8, 999, 'images/697853b361be6/1769493427.png', 'rahulgoyel', 'curatiopharmacy@gmail.com', 'Rahul', 'Goyel', '7384653965', '7384653965', 'Male', '1989-06-06', 'WE35A', 'CM/RG/4073', '<p><strong data-start=\"137\" data-end=\"155\">Dr. Rahul Goyel</strong>&nbsp;is a highly skilled <strong data-start=\"176\" data-end=\"198\">Gastroenterologist</strong>, specializing in the diagnosis and treatment of disorders related to the digestive system. With extensive experience in managing conditions of the <strong data-start=\"346\" data-end=\"414\">esophagus, stomach, intestines, liver, pancreas, and gallbladder</strong>, the doctor is committed to providing accurate diagnosis and compassionate care.</p>', 'TEST', 'RESIDENCE', 'BANKURA', 'WEST BENGAL', 'India', '722101', 'Acidity Gas and Reflux,Stomach pain,ulcers & indigestion,Constipation,diarrhea & IBS,Liver diseases (fatty liver,hepatitis,jaundice)', 'Gastroenterologist', 'Allopathy', '[{\"degree\":\"MBBS, MD (G&O)\",\"college\":\"BANKURA SAMMILANI MEDICAL COLLEGE \",\"year\":\"2005\"}]', '[{\"hospital\":\"BANKURA SAMMILANI MEDICAL COLLEGE & HOSPITAL\",\"from\":\"2006\",\"to\":\"2010\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(9, 999, 'images/69785ac82f9af/1769495240.png', 'rupachowdhury', 'srikantakundu13@gmail.com', 'RUPA', 'CHOWDHURY', '8101422770', '8101422770', 'Female', '1966-02-15', 'DF225A', 'CM/RC/2496', '<p><strong data-start=\"146\" data-end=\"212\">Dr. Rupa Chowdhury is a skilled and experienced Gastroenterologist</strong>, specializing in the diagnosis and treatment of diseases related to the digestive system. With years of clinical experience, the doctor provides expert care for conditions affecting the stomach, liver, intestines, pancreas, gallbladder, and esophagus.</p>', 'Pratap Bagan', 'Lane No - 5', 'Bankura', 'West Bengal', 'India', '722101', 'Gastrointestinal infections,Endoscopy & Colonoscopy,Preventive digestive health & screening,Digestive system disorders,intestine & colon diseases', 'Gastroenterologist', 'Allopathy', '[{\"degree\":\"MBBS., MD (G&O)\",\"college\":\"BHU\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"-\"}]', 'approved', '2026-01-27', '', 49, '', '2026-01-27', NULL, 'a93c03e6c886132e', 'active', NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(10, 999, 'images/69785c5708764/1769495639.png', 'test', 'curatiopharmacy@gmail.com', 'tester', 'know', '7557069793', '7557069793', 'Male', '1988-05-02', 'jsh58', 'CM/TK/7480', '<p>asjfhkjashd;fklnas;oighaos;gfn.aksfnbkjhsviu;has/ldfngasklgnlkhbfv</p>', 'test address', 'test address1', 'bankura', 'west bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"bds\",\"college\":\"asrhguiahsg\",\"year\":\"2000\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"-\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(11, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(12, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(13, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(14, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(15, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(16, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(17, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(18, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(19, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(20, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(21, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(22, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(23, 999, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Srikanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'BANKURA', 'Bankura', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(24, 3, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Rupam', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'Kolkata', 'Kolkata', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, ''),
(25, 2, 'images/697877c707e19/1769502663.png', 'TEST', 'srikantakundu13@gmail.com', 'Ramakanta', 'Kundu', '9434628940', '9434628940', 'Male', '1985-01-01', '8500a', 'CM/SK/2615', '<p>test</p>', '224/2/A, CINEMA ROAD', 'Kolkata', 'Kolkata', 'West Bengal', 'India', '722101', 'Tooth cleaning', 'Children Care,Dental Care', 'Allopathy', '[{\"degree\":\"MBBS\",\"college\":\"Hitech Dental College, Bhubaneswar, Utkal University\",\"year\":\"2011\"}]', '[{\"hospital\":\"-\",\"from\":\"-\",\"to\":\"-\",\"designation\":\"Assistant Professor\"}]', 'approved', '2026-01-27', '', 49, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'N', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_enquiry`
--

CREATE TABLE `doctor_enquiry` (
  `id` int(10) UNSIGNED NOT NULL,
  `doctor_id` int(10) UNSIGNED NOT NULL,
  `enquiry_date` date NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','closed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_enquiry`
--

INSERT INTO `doctor_enquiry` (`id`, `doctor_id`, `enquiry_date`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, '2026-01-30', 'test concern', 'read', '2026-01-29 07:53:30', '2026-01-29 08:47:11');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedule`
--

CREATE TABLE `doctor_schedule` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `Jan` varchar(555) DEFAULT NULL,
  `Feb` varchar(555) DEFAULT NULL,
  `Mar` varchar(555) DEFAULT NULL,
  `Apr` varchar(555) DEFAULT NULL,
  `May` varchar(555) DEFAULT NULL,
  `Jun` varchar(555) DEFAULT NULL,
  `Jul` varchar(555) DEFAULT NULL,
  `Aug` varchar(555) DEFAULT NULL,
  `Sep` varchar(555) DEFAULT NULL,
  `Oct` longtext DEFAULT NULL,
  `Nov` longtext DEFAULT NULL,
  `Dec` varchar(555) DEFAULT NULL,
  `year` int(11) NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor_scheduling`
--

CREATE TABLE `doctor_scheduling` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `clinic_id` int(11) DEFAULT NULL,
  `schedule_date` date NOT NULL,
  `time_slots` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `date_created` date DEFAULT NULL,
  `slots` int(11) DEFAULT 5,
  `vip_slots` int(11) DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_scheduling`
--

INSERT INTO `doctor_scheduling` (`id`, `doctor_id`, `clinic_id`, `schedule_date`, `time_slots`, `date_created`, `slots`, `vip_slots`) VALUES
(1, 1, 2, '2026-02-05', '[\"14:00\",\"07:03\",\"21:02\"]', '2025-11-27', 5, 2),
(2, 1, 2, '2026-02-07', '[\"05:00\",\"07:03\",\"21:02\"]', '2025-11-27', 5, 2),
(3, 1, 2, '2026-02-08', '[\"05:00\",\"07:03\",\"21:02\"]', '2025-11-27', 5, 2),
(4, 1, 2, '2026-02-09', '[\"10:30\",\"16:30\",\"20:30\"]', '2025-11-27', 5, 2),
(6, 1, 2, '2026-02-14', '[\"10:30\",\"16:30\",\"20:30\"]', '2025-11-27', 5, 2),
(7, 1, 3, '2026-02-19', '[\"10:30\",\"16:30\",\"20:30\"]', '2025-11-27', 5, 2);

-- --------------------------------------------------------

--
-- Table structure for table `emergency_booking_table`
--

CREATE TABLE `emergency_booking_table` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `clinic_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `booking_no` varchar(50) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `reminded` tinyint(1) DEFAULT 0,
  `date_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emergency_request`
--

CREATE TABLE `emergency_request` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `patientId` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `issue` longtext DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_request`
--

INSERT INTO `emergency_request` (`id`, `date`, `patientId`, `name`, `phone`, `issue`, `createdAt`, `updatedAt`, `status`) VALUES
(2, '2025-11-28', 'CM2720882', 'test name', '9883797547', 'test issue', '2025-11-28 09:23:54', NULL, 'checked'),
(3, '2025-12-01', 'CM2720882', 'test issue', '9883797547', 'test medicine', '2025-12-01 09:39:11', NULL, 'checked');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `date`, `name`, `email`, `message`, `createdAt`, `updatedAt`, `status`) VALUES
(3, '2025-11-29', 'test name', 'soumog.dspl@gmail.com', 'test enquiry', '2025-11-29 22:53:22', NULL, 'checked'),
(4, '2025-12-01', 'test name', 'soumoghsh78@gmail.com', 'test mail', '2025-12-01 09:41:38', NULL, 'checked');

-- --------------------------------------------------------

--
-- Table structure for table `executive_table`
--

CREATE TABLE `executive_table` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `executiveId` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `address_line1` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `aadhar` varchar(15) DEFAULT NULL,
  `creationDate` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `joiningDate` date DEFAULT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `executive_table`
--

INSERT INTO `executive_table` (`id`, `name`, `executiveId`, `address`, `address_line1`, `city`, `state`, `pincode`, `mobile`, `email`, `aadhar`, `creationDate`, `status`, `joiningDate`, `username`, `password`) VALUES
(1, 'Srikanta Kundu', 'SK182', 'Cinema Road', 'Cinema Road', 'Bankura', 'West Bengal ', '722101', '8101422770', 'srikantakundu13@gmail.com', '751771029138', '2025-10-26', 'Active', '2025-10-26', 'k_srikanthin', '8101422770');

-- --------------------------------------------------------

--
-- Table structure for table `loginout`
--

CREATE TABLE `loginout` (
  `sl_no` int(11) NOT NULL,
  `userid` varchar(255) DEFAULT NULL,
  `userType` varchar(20) NOT NULL,
  `logintime` timestamp NULL DEFAULT NULL,
  `logoutTime` timestamp NULL DEFAULT NULL,
  `ipaddress` varchar(255) DEFAULT NULL,
  `status` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loginout`
--

INSERT INTO `loginout` (`sl_no`, `userid`, `userType`, `logintime`, `logoutTime`, `ipaddress`, `status`) VALUES
(1, '1', '', '2025-10-25 18:21:58', NULL, '49.47.153.237', NULL),
(2, '1', '', '2025-10-26 04:12:23', NULL, '49.47.154.205', NULL),
(3, '49', '', '2025-10-26 04:15:55', NULL, '49.47.154.205', NULL),
(4, '49', '', '2025-10-26 12:29:17', NULL, '223.184.143.224', NULL),
(5, '1', '', '2025-10-26 14:05:37', NULL, '223.184.143.224', NULL),
(6, '1', '', '2025-10-26 14:18:55', NULL, '223.184.143.224', NULL),
(7, '49', '', '2025-10-27 08:23:21', NULL, '49.37.42.70', NULL),
(8, '1', '', '2025-10-27 08:53:40', NULL, '49.47.154.157', NULL),
(9, '49', '', '2025-10-27 08:54:02', NULL, '49.47.154.157', NULL),
(10, '1', '', '2025-10-27 12:43:29', NULL, '49.37.42.70', NULL),
(11, '49', '', '2025-10-27 12:43:54', NULL, '49.37.42.70', NULL),
(12, '1', '', '2025-10-27 13:22:27', NULL, '49.37.53.150', NULL),
(13, '49', '', '2025-10-27 13:23:25', NULL, '49.37.53.150', NULL),
(14, '49', '', '2025-10-27 13:23:32', NULL, '49.37.53.150', NULL),
(15, '1', '', '2025-10-27 13:53:03', NULL, '49.37.53.150', NULL),
(16, '1', '', '2025-10-27 15:19:02', NULL, '49.37.53.150', NULL),
(17, '1', '', '2025-10-28 02:12:09', NULL, '49.47.154.206', NULL),
(18, '1', '', '2025-10-28 12:28:28', NULL, '49.37.55.28', NULL),
(19, '1', '', '2025-10-28 13:34:08', NULL, '223.184.138.79', NULL),
(20, '49', '', '2025-10-28 13:34:28', NULL, '223.184.138.79', NULL),
(21, '49', '', '2025-10-30 06:16:02', NULL, '223.184.136.54', NULL),
(22, '49', '', '2025-10-30 12:13:58', NULL, '110.224.24.70', NULL),
(23, '1', '', '2025-10-30 14:32:25', NULL, '49.37.55.28', NULL),
(24, '49', '', '2025-10-30 14:52:38', NULL, '49.37.55.28', NULL),
(25, '49', '', '2025-10-31 05:52:11', NULL, '223.187.252.99', NULL),
(26, '49', '', '2025-10-31 12:14:12', NULL, '49.37.52.186', NULL),
(27, '49', '', '2025-11-01 07:21:22', NULL, '49.37.52.26', NULL),
(28, '1', '', '2025-11-01 07:23:23', NULL, '49.37.52.26', NULL),
(29, '1', '', '2025-11-01 08:21:21', NULL, '49.37.42.182', NULL),
(30, '1', '', '2025-11-01 09:44:40', NULL, '49.47.155.56', NULL),
(31, '49', '', '2025-11-01 09:57:04', NULL, '49.47.155.56', NULL),
(32, '1', '', '2025-11-01 11:56:30', NULL, '49.37.52.26', NULL),
(33, '1', '', '2025-11-01 12:43:31', NULL, '49.37.52.26', NULL),
(34, '49', '', '2025-11-01 12:45:40', NULL, '49.37.52.26', NULL),
(35, '49', '', '2025-11-01 13:57:34', NULL, '49.37.52.26', NULL),
(36, '1', '', '2025-11-01 13:58:18', NULL, '49.37.52.26', NULL),
(37, '49', '', '2025-11-01 14:15:59', NULL, '49.37.52.26', NULL),
(38, '1', '', '2025-11-01 14:22:15', NULL, '49.37.52.26', NULL),
(39, '49', '', '2025-11-01 14:47:19', NULL, '49.37.52.26', NULL),
(40, '49', '', '2025-11-01 15:10:36', NULL, '49.37.52.26', NULL),
(41, '1', '', '2025-11-01 15:11:26', NULL, '49.37.52.26', NULL),
(42, '1', '', '2025-11-02 03:39:46', NULL, '49.47.154.177', NULL),
(43, '1', '', '2025-11-03 08:49:33', NULL, '49.37.42.182', NULL),
(44, '49', '', '2025-11-03 11:54:03', NULL, '49.37.54.132', NULL),
(45, '1', '', '2025-11-03 12:00:21', NULL, '49.37.54.132', NULL),
(46, '49', '', '2025-11-07 19:01:24', NULL, '49.37.42.46', NULL),
(47, '1', '', '2025-11-13 14:01:58', NULL, '49.37.54.254', NULL),
(48, '49', '', '2025-11-13 14:19:45', NULL, '49.37.54.254', NULL),
(49, '1', '', '2025-11-13 14:21:09', NULL, '49.37.54.254', NULL),
(50, '49', '', '2025-11-14 06:15:38', NULL, '49.37.55.152', NULL),
(51, '1', '', '2025-11-14 06:23:31', NULL, '49.37.55.152', NULL),
(52, '1', '', '2025-11-14 06:24:49', NULL, '49.37.42.230', NULL),
(53, '1', '', '2025-11-14 18:38:04', NULL, '::1', NULL),
(54, '49', '', '2025-11-18 10:43:28', NULL, '127.0.0.1', NULL),
(55, '49', '', '2025-11-19 06:18:40', NULL, '127.0.0.1', NULL),
(56, '1', '', '2025-11-19 06:25:43', NULL, '127.0.0.1', NULL),
(57, '49', '', '2025-11-19 06:36:11', NULL, '127.0.0.1', NULL),
(58, '1', '', '2025-11-19 07:30:48', NULL, '127.0.0.1', NULL),
(59, '49', '', '2025-11-19 07:32:07', NULL, '127.0.0.1', NULL),
(60, '1', '', '2025-11-19 07:32:52', NULL, '127.0.0.1', NULL),
(61, '49', '', '2025-11-19 08:08:41', NULL, '127.0.0.1', NULL),
(62, '1', '', '2025-11-19 08:18:01', NULL, '127.0.0.1', NULL),
(63, '49', '', '2025-11-19 08:19:21', NULL, '127.0.0.1', NULL),
(64, '1', '', '2025-11-19 10:58:30', NULL, '127.0.0.1', NULL),
(65, '49', '', '2025-11-19 17:10:13', NULL, '127.0.0.1', NULL),
(66, '1', '', '2025-11-19 17:56:29', NULL, '127.0.0.1', NULL),
(67, '1', '', '2025-11-19 18:27:56', NULL, '127.0.0.1', NULL),
(68, '49', '', '2025-11-19 20:52:27', NULL, '127.0.0.1', NULL),
(69, '1', '', '2025-11-19 20:58:26', NULL, '127.0.0.1', NULL),
(70, '49', '', '2025-11-20 06:24:20', NULL, '127.0.0.1', NULL),
(71, '1', '', '2025-11-20 06:26:04', NULL, '127.0.0.1', NULL),
(72, '1', '', '2025-11-20 06:56:51', NULL, '127.0.0.1', NULL),
(73, '49', '', '2025-11-21 10:02:51', NULL, '127.0.0.1', NULL),
(74, '1', '', '2025-11-27 15:24:46', NULL, '127.0.0.1', NULL),
(75, '1', '', '2025-11-27 17:06:45', NULL, '127.0.0.1', NULL),
(76, '1', '', '2025-11-28 08:24:28', NULL, '127.0.0.1', NULL),
(77, '1', '', '2025-11-28 10:54:37', NULL, '127.0.0.1', NULL),
(78, '1', '', '2025-11-29 16:08:02', NULL, '127.0.0.1', NULL),
(79, '1', '', '2025-11-29 22:11:12', NULL, '127.0.0.1', NULL),
(80, '1', '', '2025-12-01 08:36:18', NULL, '127.0.0.1', NULL),
(81, '1', '', '2025-12-01 08:40:02', NULL, '127.0.0.1', NULL),
(82, '49', '', '2025-12-23 11:25:29', NULL, '127.0.0.1', NULL),
(83, '1', '', '2025-12-24 12:48:34', NULL, '127.0.0.1', NULL),
(84, '49', '', '2025-12-24 13:26:09', NULL, '127.0.0.1', NULL),
(85, '1', '', '2025-12-26 20:38:44', NULL, '127.0.0.1', NULL),
(86, '1', '', '2025-12-27 06:03:01', NULL, '127.0.0.1', NULL),
(87, '1', '', '2025-12-29 07:53:55', NULL, '127.0.0.1', NULL),
(88, '1', '', '2026-01-12 11:24:07', NULL, '127.0.0.1', NULL),
(89, '1', '', '2026-01-12 13:04:30', NULL, '127.0.0.1', NULL),
(90, '1', '', '2026-01-12 13:29:40', NULL, '127.0.0.1', NULL),
(91, '1', '', '2026-01-12 13:35:39', NULL, '127.0.0.1', NULL),
(92, '1', '', '2026-01-13 06:51:09', NULL, '127.0.0.1', NULL),
(93, '1', '', '2026-01-13 09:21:22', NULL, '127.0.0.1', NULL),
(94, '1', '', '2026-01-13 10:52:14', NULL, '127.0.0.1', NULL),
(95, '1', '', '2026-01-19 10:45:12', NULL, '127.0.0.1', NULL),
(102, '1', 'doctor', '2026-01-19 12:11:55', '2026-01-19 07:42:06', '127.0.0.1', 'loggedOut'),
(103, '2', 'clinic', '2026-01-19 12:12:38', '2026-01-19 07:42:48', '127.0.0.1', 'loggedOut'),
(104, '1', '', '2026-01-19 12:16:51', NULL, '127.0.0.1', NULL),
(105, '2', 'clinic', '2026-01-20 09:00:27', '2026-01-20 09:54:17', '127.0.0.1', 'loggedOut'),
(106, '1', '', '2026-01-20 10:40:49', NULL, '127.0.0.1', NULL),
(107, '49', '', '2026-01-20 12:56:26', NULL, '127.0.0.1', NULL),
(108, '1', '', '2026-01-20 13:03:56', NULL, '127.0.0.1', NULL),
(109, '2', 'clinic', '2026-01-22 07:18:05', '2026-01-22 07:18:13', '127.0.0.1', 'loggedOut'),
(110, '1', '', '2026-01-22 07:18:32', NULL, '127.0.0.1', NULL),
(111, '49', '', '2026-01-22 07:19:06', NULL, '127.0.0.1', NULL),
(112, '1', '', '2026-01-22 09:07:47', NULL, '127.0.0.1', NULL),
(113, '1', 'doctor', '2026-01-22 10:45:42', NULL, '127.0.0.1', 'loggedIn'),
(114, '1', '', '2026-01-27 07:44:15', NULL, '127.0.0.1', NULL),
(115, '1', 'doctor', '2026-01-27 10:42:52', NULL, '127.0.0.1', 'loggedIn'),
(116, '1', '', '2026-01-27 10:47:14', NULL, '127.0.0.1', NULL),
(117, '2', 'clinic', '2026-01-27 13:15:27', NULL, '127.0.0.1', 'loggedIn'),
(118, '2', 'clinic', '2026-01-28 06:45:21', '2026-01-28 11:21:42', '127.0.0.1', 'loggedOut'),
(119, '1', '', '2026-01-28 06:59:55', NULL, '127.0.0.1', NULL),
(120, '1', '', '2026-01-28 11:22:26', NULL, '127.0.0.1', NULL),
(121, '1', '', '2026-01-29 06:42:24', NULL, '127.0.0.1', NULL),
(122, '1', '', '2026-01-29 07:53:59', NULL, '127.0.0.1', NULL),
(123, '1', 'doctor', '2026-01-29 08:59:47', '2026-01-29 11:29:53', '127.0.0.1', 'loggedOut'),
(124, '1', '', '2026-01-29 09:18:02', NULL, '127.0.0.1', NULL),
(125, '1', '', '2026-01-29 10:47:12', NULL, '127.0.0.1', NULL),
(126, '1', '', '2026-01-29 11:30:15', NULL, '127.0.0.1', NULL),
(127, '1', 'doctor', '2026-01-29 13:30:19', '2026-01-29 14:17:48', '127.0.0.1', 'loggedOut'),
(128, '1', '', '2026-01-29 14:18:05', NULL, '127.0.0.1', NULL),
(129, '1', '', '2026-01-30 06:17:30', NULL, '127.0.0.1', NULL),
(130, '1', '', '2026-01-30 09:36:25', NULL, '127.0.0.1', NULL),
(131, '1', '', '2026-02-03 06:49:31', NULL, '127.0.0.1', NULL),
(132, '1', '', '2026-02-03 13:18:55', NULL, '127.0.0.1', NULL),
(133, '1', '', '2026-02-04 06:22:35', NULL, '127.0.0.1', NULL),
(134, '1', '', '2026-02-04 10:28:31', NULL, '127.0.0.1', NULL),
(135, '2', 'clinic', '2026-02-04 10:48:42', '2026-02-04 11:02:46', '127.0.0.1', 'loggedOut'),
(136, '1', '', '2026-02-04 10:57:00', NULL, '127.0.0.1', NULL),
(137, '1', '', '2026-02-04 13:05:04', NULL, '127.0.0.1', NULL),
(138, '1', '', '2026-02-05 07:32:09', NULL, '127.0.0.1', NULL),
(139, '1', '', '2026-02-05 12:56:06', NULL, '127.0.0.1', NULL),
(140, '1', '', '2026-02-05 13:41:36', NULL, '127.0.0.1', NULL),
(141, '1', '', '2026-02-06 06:36:14', NULL, '127.0.0.1', NULL),
(142, '1', '', '2026-02-06 07:39:54', NULL, '127.0.0.1', NULL),
(143, '1', 'doctor', '2026-02-06 07:41:36', '2026-02-06 07:43:20', '127.0.0.1', 'loggedOut'),
(144, '2', 'clinic', '2026-02-06 07:43:47', '2026-02-06 08:00:16', '127.0.0.1', 'loggedOut'),
(145, '2', 'clinic', '2026-02-06 08:47:47', '2026-02-06 11:15:11', '127.0.0.1', 'loggedOut'),
(146, '1', '', '2026-02-06 08:48:22', NULL, '127.0.0.1', NULL),
(147, '1', '', '2026-02-09 06:19:27', NULL, '127.0.0.1', NULL),
(148, '49', '', '2026-02-09 06:26:25', NULL, '127.0.0.1', NULL),
(149, '49', '', '2026-02-09 06:43:54', NULL, '127.0.0.1', NULL),
(150, '1', '', '2026-02-09 08:20:20', NULL, '127.0.0.1', NULL),
(151, '1', '', '2026-02-10 08:34:07', NULL, '127.0.0.1', NULL),
(152, '2', 'clinic', '2026-02-10 12:43:44', NULL, '127.0.0.1', 'loggedIn'),
(153, '1', '', '2026-02-10 12:45:33', NULL, '::1', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `onboardings`
--

CREATE TABLE `onboardings` (
  `id` int(11) NOT NULL,
  `date` varchar(255) DEFAULT NULL,
  `boardType` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `registrationId` varchar(255) DEFAULT NULL,
  `liveConsult` varchar(100) NOT NULL,
  `location` varchar(20) NOT NULL,
  `category` varchar(100) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `altNo` varchar(200) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `area` varchar(50) DEFAULT NULL,
  `pincode` int(11) DEFAULT NULL,
  `documents` longtext DEFAULT NULL,
  `images` longtext NOT NULL,
  `executive` varchar(255) DEFAULT NULL,
  `username` varchar(200) NOT NULL,
  `doctorCount` int(11) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `subId` int(11) NOT NULL,
  `subCount` int(11) NOT NULL,
  `subTime` date NOT NULL,
  `slots` int(11) NOT NULL,
  `status` varchar(200) NOT NULL,
  `verified` varchar(20) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `creationDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_requests`
--

CREATE TABLE `password_requests` (
  `id` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `userType` varchar(10) NOT NULL,
  `oldPassword` varchar(255) NOT NULL,
  `newPassword` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT NULL,
  `createdAt` datetime DEFAULT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_requests`
--

INSERT INTO `password_requests` (`id`, `userId`, `userType`, `oldPassword`, `newPassword`, `status`, `createdAt`, `updatedAt`) VALUES
(1, 1, 'doctor', '3fad72c698d0df05', '456789', 'approved', '2026-01-27 17:13:16', '2026-01-27 17:41:58');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_id` varchar(50) DEFAULT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT 'NA',
  `phone` varchar(15) NOT NULL,
  `dob` date DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zipcode` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'active',
  `date_created` date DEFAULT NULL,
  `profile_score` varchar(50) NOT NULL DEFAULT '100',
  `profile_updated` varchar(15) DEFAULT NULL,
  `wallet` float(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_id`, `fname`, `lname`, `email`, `phone`, `dob`, `blood_group`, `address`, `city`, `state`, `zipcode`, `status`, `date_created`, `profile_score`, `profile_updated`, `wallet`) VALUES
(1, 'CM0872658', 'SRIKANTA', 'KUNDU', 'srikantakundu13@gmail.com', '8101422770', '1983-09-27', 'B+', 'CINEMA ROAD', 'BANKURA', 'West Bengal', '722101', 'active', '2025-10-27', '100', '0', 0.00),
(2, 'CM0090948', 'Subhro', 'Ghosh', 'soumog.dspl@gmail.com', '9038418540', '2025-10-27', 'A-', '160 Jay Krishna Street', 'Bankura', 'West Bengal', '712258', 'active', '2025-10-27', '100', '0', 0.00),
(5, 'CM2720882', 'soumo', 'ghosh', 'soumoghsh78@gmail.com', '9883797547', '2025-07-01', 'A-', 'kolkata', 'kolkata', 'wb', '712254', 'active', '2025-11-20', '100', '1', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `patient_login`
--

CREATE TABLE `patient_login` (
  `id` int(10) UNSIGNED NOT NULL,
  `patient_id` int(11) NOT NULL,
  `login_date` date NOT NULL,
  `login_time` time NOT NULL,
  `logout_date` date DEFAULT NULL,
  `logout_time` time DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_login`
--

INSERT INTO `patient_login` (`id`, `patient_id`, `login_date`, `login_time`, `logout_date`, `logout_time`, `status`, `created_at`) VALUES
(4, 5, '2026-01-30', '15:05:07', '2026-01-30', '15:05:27', 'inactive', '2026-01-30 09:35:07'),
(5, 2, '2026-01-30', '15:15:22', '2026-01-30', '15:15:45', 'inactive', '2026-01-30 09:45:22'),
(6, 5, '2026-02-03', '14:24:02', '2026-02-03', '18:48:34', 'inactive', '2026-02-03 08:54:02'),
(7, 5, '2026-02-04', '12:06:22', NULL, NULL, 'active', '2026-02-04 06:36:22'),
(8, 5, '2026-02-04', '12:54:36', NULL, NULL, 'active', '2026-02-04 07:24:36'),
(9, 5, '2026-02-04', '14:57:42', NULL, NULL, 'active', '2026-02-04 09:27:42'),
(10, 5, '2026-02-04', '16:34:18', '2026-02-04', '18:34:42', 'inactive', '2026-02-04 11:04:18'),
(11, 5, '2026-02-05', '11:09:56', '2026-02-05', '14:23:21', 'inactive', '2026-02-05 05:39:56'),
(12, 5, '2026-02-05', '19:13:15', NULL, NULL, 'active', '2026-02-05 13:43:15'),
(13, 5, '2026-02-15', '13:11:14', NULL, NULL, 'active', '2026-02-15 07:41:14'),
(14, 5, '2026-02-16', '15:41:23', NULL, NULL, 'active', '2026-02-16 10:11:23');

-- --------------------------------------------------------

--
-- Table structure for table `payment_table`
--

CREATE TABLE `payment_table` (
  `id` int(11) NOT NULL,
  `booking_no` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `total_amount` float(10,2) DEFAULT NULL,
  `payment_status` varchar(50) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `response_data` longtext DEFAULT NULL,
  `date_created` date NOT NULL,
  `time_created` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profile_requests`
--

CREATE TABLE `profile_requests` (
  `id` int(11) NOT NULL,
  `clinic_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `clinic_name` varchar(100) DEFAULT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `altphoneNumber` varchar(100) DEFAULT NULL,
  `phoneNumber` varchar(100) DEFAULT NULL,
  `whatsappNumber` varchar(100) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `dob` varchar(100) DEFAULT NULL,
  `regNumber` varchar(100) DEFAULT NULL,
  `doctorCode` varchar(100) DEFAULT NULL,
  `bio` longtext DEFAULT NULL,
  `addressLine1` varchar(100) DEFAULT NULL,
  `addressLine2` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `latitude` varchar(100) DEFAULT NULL,
  `postalCode` varchar(100) DEFAULT NULL,
  `services` longtext DEFAULT NULL,
  `specialist` longtext DEFAULT NULL,
  `category` longtext DEFAULT NULL,
  `education` longtext DEFAULT NULL,
  `experience` longtext DEFAULT NULL,
  `clinicCode` varchar(100) DEFAULT NULL,
  `clinicImg` longtext DEFAULT NULL,
  `doctorImg` longtext DEFAULT NULL,
  `additional_images` longtext DEFAULT NULL,
  `liveConsult` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `profileType` varchar(100) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `status` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile_requests`
--

INSERT INTO `profile_requests` (`id`, `clinic_id`, `doctor_id`, `username`, `email`, `clinic_name`, `firstName`, `lastName`, `altphoneNumber`, `phoneNumber`, `whatsappNumber`, `gender`, `dob`, `regNumber`, `doctorCode`, `bio`, `addressLine1`, `addressLine2`, `city`, `state`, `country`, `longitude`, `latitude`, `postalCode`, `services`, `specialist`, `category`, `education`, `experience`, `clinicCode`, `clinicImg`, `doctorImg`, `additional_images`, `liveConsult`, `location`, `profileType`, `date_created`, `status`) VALUES
(46, 2, NULL, NULL, 'soumyadeepdasmodak@gmail.com', 'JOYDEB MEDICOS', NULL, NULL, '9038418540', '9038418544', NULL, NULL, NULL, NULL, NULL, '<p><strong>Joydeb Medicos</strong> - Your Trusted Multi-Speciality Healthcare Point in Indaragora, Bankura, West Bengal.&nbsp;</p>\r\n<p><strong>Joydeb Medicos</strong> is a well-equipped multi-speaciality clinic located in Indaragora, Bankura, West Bengal dedicated to providing comprehensive healthcare under one roof. The Clinic features experienced doctors\' chambers and a fully stocked pharmacy for convenient access to essential medicines and healthcare products.</p>\r\n<p><strong>Specialized Medical Services Available:</strong></p>\r\n<ul>\r\n<li>General Medicine &amp; Critical Care</li>\r\n<li>Neurology &amp; Spine Care</li>\r\n<li>Orthopedics</li>\r\n<li>Paediatrics (Child Specialist)</li>\r\n<li>Dermatology (Skin)</li>\r\n<li>ENT (Ear, Nose &amp; Throat)</li>\r\n<li>Psychiatry &amp; Mental Health</li>\r\n<li>Ophthalmology (Eye)</li>\r\n</ul>\r\n<p><strong>Key Highlights:</strong></p>\r\n<ul>\r\n<li>Experienced Specialist doctors</li>\r\n<li>In-house pharmacy for instant medicine availability</li>\r\n<li>Patient-friendly environment</li>\r\n<li>Dedicated care for both adults and children</li>\r\n</ul>\r\n<p><strong>Joydeb Medicos&nbsp;</strong>aims to deliver reliable, accessible and affordable medical care to the people of Bankura (West Bengal) and surrounding areas - ensuring your health is always in safe hands.</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;</p>', '#116, Ward No - 2', 'Indaragora', 'Bankura', 'West Bengal', 'India', '87.07374', '23.23274', '722101', 'POLYCLINIC,DOCTORS CHAMBER,PHARMACY', 'MEDICINE,GENERAL MEDICINE,CRITICAL CARE,NEUROLOGY,NEURO SURGERY,SPINE CARE,ORTHOPAEDICS,UROLOGY,PAEDIATRICS,CHILD SPECIALIST,DERMATOLOGY,SKIN CARE,ENT,EAR NOSE & THROAT,PSYCHIATRY,MENTAL HEALTH,OPHTHAMOLOGY,EYE CARE', NULL, NULL, NULL, 'CM/C/JM739', 'images/clinic_68ff791e9f850/profile/main_1768293838_696605cea4583.jpeg', NULL, '[\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be652b2.jpeg\",\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be6567a.png\"]', 'on', 'urban', 'clinic', NULL, 'approved'),
(47, 2, NULL, NULL, 'soumyadeepdasmodak@gmail.com', 'JOYDEB MEDICOS', NULL, NULL, '9038418540', '9038418544', NULL, NULL, NULL, NULL, NULL, '<p><strong>Joydeb Medicos</strong> - Your Trusted Multi-Speciality Healthcare Point in Indaragora, Bankura, West Bengal.&nbsp;</p>\r\n<p><strong>Joydeb Medicos</strong> is a well-equipped multi-speaciality clinic located in Indaragora, Bankura, West Bengal dedicated to providing comprehensive healthcare under one roof. The Clinic features experienced doctors\' chambers and a fully stocked pharmacy for convenient access to essential medicines and healthcare products.</p>\r\n<p><strong>Specialized Medical Services Available:</strong></p>\r\n<ul>\r\n<li>General Medicine &amp; Critical Care</li>\r\n<li>Neurology &amp; Spine Care</li>\r\n<li>Orthopedics</li>\r\n<li>Paediatrics (Child Specialist)</li>\r\n<li>Dermatology (Skin)</li>\r\n<li>ENT (Ear, Nose &amp; Throat)</li>\r\n<li>Psychiatry &amp; Mental Health</li>\r\n<li>Ophthalmology (Eye)</li>\r\n</ul>\r\n<p><strong>Key Highlights:</strong></p>\r\n<ul>\r\n<li>Experienced Specialist doctors</li>\r\n<li>In-house pharmacy for instant medicine availability</li>\r\n<li>Patient-friendly environment</li>\r\n<li>Dedicated care for both adults and children</li>\r\n</ul>\r\n<p><strong>Joydeb Medicos&nbsp;</strong>aims to deliver reliable, accessible and affordable medical care to the people of Bankura (West Bengal) and surrounding areas - ensuring your health is always in safe hands.</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;</p>', '#116, Ward No - 2', 'Indaragora', 'Bankura', 'West Bengal', 'India', '87.07374', '23.23274', '722101', 'POLYCLINIC,DOCTORS CHAMBER,PHARMACY', 'MEDICINE,GENERAL MEDICINE,CRITICAL CARE,NEUROLOGY,NEURO SURGERY,SPINE CARE,ORTHOPAEDICS,UROLOGY,PAEDIATRICS,CHILD SPECIALIST,DERMATOLOGY,SKIN CARE,ENT,EAR NOSE & THROAT,PSYCHIATRY,MENTAL HEALTH,OPHTHAMOLOGY,EYE CARE', NULL, NULL, NULL, NULL, 'images/clinic_68ff791e9f850/profile/main_1768293838_696605cea4583.jpeg', NULL, '[\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be652b2.jpeg\",\"images\\/clinic_694bf5be624dd6.66521098\\/profile\\/additional_694bf5be6567a.png\"]', 'off', 'urban', 'clinic', NULL, 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `slot`
--

CREATE TABLE `slot` (
  `id` int(11) NOT NULL,
  `date` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `specialist`
--

CREATE TABLE `specialist` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `image_url` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `speciality`
--

CREATE TABLE `speciality` (
  `id` int(11) NOT NULL,
  `created_date` date NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `speciality`
--

INSERT INTO `speciality` (`id`, `created_date`, `name`, `status`, `created_at`) VALUES
(5, '2026-01-20', 'tesst', 'active', '2026-01-20 11:56:22'),
(6, '2026-01-20', 'Ortho', 'active', '2026-01-20 12:28:26'),
(7, '2026-01-20', 'Cardio', 'active', '2026-01-20 12:28:45'),
(8, '2026-01-20', 'Dermatology', 'active', '2026-01-20 12:42:42'),
(9, '2026-01-20', 'Pediatrics', 'active', '2026-01-20 12:43:00'),
(10, '2026-01-20', 'ENT', 'active', '2026-01-20 12:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `subscription`
--

CREATE TABLE `subscription` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `custom` tinyint(1) NOT NULL,
  `clinicId` varchar(20) NOT NULL,
  `trialPeriod` int(11) NOT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_table`
--

CREATE TABLE `subscription_table` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `subId` int(11) DEFAULT NULL,
  `clinicId` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `startDate` date DEFAULT NULL,
  `endDate` date DEFAULT NULL,
  `receiptNo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `sl_no` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `usertype` varchar(255) DEFAULT NULL,
  `userId` varchar(200) NOT NULL,
  `useraccess` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`sl_no`, `name`, `email`, `mobile`, `address`, `username`, `password`, `usertype`, `userId`, `useraccess`, `status`) VALUES
(1, 'Clinomart', 'contact.clinomart@gmail.com', '7384958496', 'Madhyamgram2', 'clinomart', '$2y$10$0CCdhGrmQT1HcLwK1G7RSeRu03cudmwrNLhD92QI8yRBaq9k4leWK', 'admin', '1', 'yes', 'active'),
(49, 'Srikanta Kundu', 'srikantakundu13@gmail.com', '8101422770', 'Cinema Road', 'k_srikanthin', '$2y$10$ZymUZxOL/VBdHpcJpEsLIuQ8j0D530A.nYtJ8Bh0U2Kl/RLr.VtOe', 'executive', '1', 'yes', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advertisements`
--
ALTER TABLE `advertisements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_remarks_clinic`
--
ALTER TABLE `booking_remarks_clinic`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `booking_table`
--
ALTER TABLE `booking_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinics`
--
ALTER TABLE `clinics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinicusers`
--
ALTER TABLE `clinicusers`
  ADD PRIMARY KEY (`sl_no`);

--
-- Indexes for table `clinic_documents`
--
ALTER TABLE `clinic_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinic_mapping`
--
ALTER TABLE `clinic_mapping`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinic_reports`
--
ALTER TABLE `clinic_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`sl_no`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_enquiry`
--
ALTER TABLE `doctor_enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_schedule`
--
ALTER TABLE `doctor_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctor_scheduling`
--
ALTER TABLE `doctor_scheduling`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_booking_table`
--
ALTER TABLE `emergency_booking_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_request`
--
ALTER TABLE `emergency_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `executive_table`
--
ALTER TABLE `executive_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loginout`
--
ALTER TABLE `loginout`
  ADD PRIMARY KEY (`sl_no`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `onboardings`
--
ALTER TABLE `onboardings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_requests`
--
ALTER TABLE `password_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient_login`
--
ALTER TABLE `patient_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_table`
--
ALTER TABLE `payment_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile_requests`
--
ALTER TABLE `profile_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slot`
--
ALTER TABLE `slot`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `specialist`
--
ALTER TABLE `specialist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `speciality`
--
ALTER TABLE `speciality`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription`
--
ALTER TABLE `subscription`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_table`
--
ALTER TABLE `subscription_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`sl_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advertisements`
--
ALTER TABLE `advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_remarks_clinic`
--
ALTER TABLE `booking_remarks_clinic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_table`
--
ALTER TABLE `booking_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clinics`
--
ALTER TABLE `clinics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `clinicusers`
--
ALTER TABLE `clinicusers`
  MODIFY `sl_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clinic_documents`
--
ALTER TABLE `clinic_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `clinic_mapping`
--
ALTER TABLE `clinic_mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `clinic_reports`
--
ALTER TABLE `clinic_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `sl_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `doctor_enquiry`
--
ALTER TABLE `doctor_enquiry`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctor_schedule`
--
ALTER TABLE `doctor_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctor_scheduling`
--
ALTER TABLE `doctor_scheduling`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `emergency_booking_table`
--
ALTER TABLE `emergency_booking_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `emergency_request`
--
ALTER TABLE `emergency_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `executive_table`
--
ALTER TABLE `executive_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loginout`
--
ALTER TABLE `loginout`
  MODIFY `sl_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `onboardings`
--
ALTER TABLE `onboardings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_requests`
--
ALTER TABLE `password_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `patient_login`
--
ALTER TABLE `patient_login`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payment_table`
--
ALTER TABLE `payment_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profile_requests`
--
ALTER TABLE `profile_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `slot`
--
ALTER TABLE `slot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `specialist`
--
ALTER TABLE `specialist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `speciality`
--
ALTER TABLE `speciality`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subscription`
--
ALTER TABLE `subscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscription_table`
--
ALTER TABLE `subscription_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `sl_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_remarks_clinic`
--
ALTER TABLE `booking_remarks_clinic`
  ADD CONSTRAINT `booking_remarks_clinic_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `booking_table` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
