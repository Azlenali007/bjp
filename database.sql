-- Political Card Maker Database Schema

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default Admin (Password: admin123 hashed with password_hash)
--
INSERT INTO `admins` (`id`, `name`, `email`, `password`) VALUES
(1, 'Admin', 'admin@politicalcards.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_hi` varchar(100) NOT NULL,
  `name_en` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description_hi` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default Categories
--
INSERT INTO `categories` (`id`, `name_hi`, `name_en`, `slug`, `description_hi`, `description_en`, `image`, `display_order`, `status`) VALUES
(1, 'भारतीय जनता पार्टी', 'BJP', 'bjp', 'कमल के साथ, देश के साथ', 'With Lotus, With Nation', '', 1, 1),
(2, 'भारतीय राष्ट्रीय कांग्रेस', 'Congress', 'congress', 'हाथ बदलेगा हालात', 'Hand will change conditions', '', 2, 1),
(3, 'अन्य दल', 'Other Parties', 'other', 'अपनी पसंद की पार्टी चुनें', 'Choose your preferred party', '', 3, 1)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `card_designs`
--

CREATE TABLE IF NOT EXISTS `card_designs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title_hi` varchar(150) NOT NULL,
  `title_en` varchar(150) NOT NULL,
  `background_image` varchar(255) NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 99.00,
  `is_popular` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `fk_card_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default Card Designs
--
INSERT INTO `card_designs` (`id`, `category_id`, `title_hi`, `title_en`, `background_image`, `thumbnail`, `price`, `is_popular`, `is_new`, `display_order`, `status`) VALUES
(1, 1, 'भारतीय जनता पार्टी का समर्थक', 'BJP Supporter Card', 'assets/images/cards/bjp_default.png', 'assets/images/cards/bjp_default_thumb.png', 99.00, 1, 1, 1, 1),
(2, 2, 'भारतीय राष्ट्रीय कांग्रेस समर्थक', 'Congress Supporter Card', 'assets/images/cards/congress_default.png', 'assets/images/cards/congress_default_thumb.png', 99.00, 1, 1, 1, 1),
(3, 3, 'देश पहले हमेशा पहले', 'Nation First Card', 'assets/images/cards/nation_first.png', 'assets/images/cards/nation_first_thumb.png', 99.00, 1, 0, 1, 1),
(4, 1, 'फिर एक बार मोदी सरकार', 'Modi Sarkar Again', 'assets/images/cards/modi_sarkar.png', 'assets/images/cards/modi_sarkar_thumb.png', 149.00, 1, 1, 2, 1)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `card_editor_settings`
--

CREATE TABLE IF NOT EXISTS `card_editor_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `card_design_id` int(11) NOT NULL,
  `photo_x` int(11) DEFAULT 350,
  `photo_y` int(11) DEFAULT 300,
  `photo_width` int(11) DEFAULT 300,
  `photo_height` int(11) DEFAULT 350,
  `photo_shape` varchar(50) DEFAULT 'circle',
  `border_radius` int(11) DEFAULT 150,
  `name_x` int(11) DEFAULT 500,
  `name_y` int(11) DEFAULT 720,
  `font_size` int(11) DEFAULT 36,
  `font_color` varchar(20) DEFAULT '#FFFFFF',
  `text_align` varchar(20) DEFAULT 'center',
  `additional_text` varchar(255) DEFAULT 'समर्थक',
  `add_text_x` int(11) DEFAULT 500,
  `add_text_y` int(11) DEFAULT 670,
  `add_text_size` int(11) DEFAULT 24,
  `add_text_color` varchar(20) DEFAULT '#FFD700',
  `elements_json` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `card_design_id` (`card_design_id`),
  CONSTRAINT `fk_editor_card` FOREIGN KEY (`card_design_id`) REFERENCES `card_designs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Default Editor Settings
--
INSERT INTO `card_editor_settings` (`id`, `card_design_id`, `photo_x`, `photo_y`, `photo_width`, `photo_height`, `photo_shape`, `border_radius`, `name_x`, `name_y`, `font_size`, `font_color`, `text_align`, `additional_text`, `add_text_x`, `add_text_y`, `add_text_size`, `add_text_color`) VALUES
(1, 1, 350, 280, 300, 350, 'circle', 150, 500, 720, 36, '#FFFFFF', 'center', 'भारतीय जनता पार्टी का समर्थक', 500, 670, 24, '#FFD700'),
(2, 2, 350, 280, 300, 350, 'circle', 150, 500, 720, 36, '#FFFFFF', 'center', 'भारतीय राष्ट्रीय कांग्रेस समर्थक', 500, 670, 24, '#00BFFF'),
(3, 3, 350, 280, 300, 350, 'circle', 150, 500, 720, 36, '#FFFFFF', 'center', 'भारत का नागरिक', 500, 670, 24, '#00FF00'),
(4, 4, 350, 280, 300, 350, 'circle', 150, 500, 720, 36, '#FFFFFF', 'center', 'फिर एक बार मोदी सरकार', 500, 670, 24, '#FF4500')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `total_orders` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobile` (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_uuid` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `card_design_id` int(11) NOT NULL,
  `photo_path` varchar(255) NOT NULL,
  `generated_card_path` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `download_token` varchar(100) DEFAULT NULL,
  `download_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_uuid` (`order_uuid`),
  KEY `card_design_id` (`card_design_id`),
  CONSTRAINT `fk_order_card` FOREIGN KEY (`card_design_id`) REFERENCES `card_designs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `razorpay_payment_id` varchar(100) NOT NULL,
  `razorpay_order_id` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT 'INR',
  `status` varchar(50) NOT NULL,
  `method` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE IF NOT EXISTS `website_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `website_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Political Card Maker'),
('site_tagline', 'अपनी पसंद की पार्टी का कार्ड बनाएं'),
('whatsapp_number', '+919876543210'),
('contact_email', 'support@politicalcards.local'),
('contact_phone', '+91 98765 43210'),
('razorpay_key_id', 'rzp_test_mockkeyid'),
('razorpay_key_secret', 'mocksecretkey'),
('razorpay_webhook_secret', ''),
('razorpay_enabled', '1'),
('test_mode', '1'),
('default_language', 'hi'),
('hindi_enabled', '1'),
('english_enabled', '1'),
('photo_retention_days', '30')
ON DUPLICATE KEY UPDATE `setting_key`=`setting_key`;

-- --------------------------------------------------------

--
-- Table structure for table `download_tokens`
--

CREATE TABLE IF NOT EXISTS `download_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payment_webhooks`
--

CREATE TABLE IF NOT EXISTS `payment_webhooks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` varchar(100) DEFAULT NULL,
  `payload` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE IF NOT EXISTS `admin_activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
