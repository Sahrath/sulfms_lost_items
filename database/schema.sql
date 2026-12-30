-- SULFMS — Lost Item Reporting & Management (Member 01)

CREATE DATABASE IF NOT EXISTS `sulfms_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sulfms_db`;

CREATE TABLE IF NOT EXISTS `lost_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 1,
  `item_name` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `color` VARCHAR(60) NOT NULL,
  `description` TEXT,
  `lost_location` VARCHAR(150) NOT NULL,
  `lost_date` DATE NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Pending','Searching','Matched','Recovered','Closed') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`user_id`), INDEX (`category`), INDEX (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lost_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lost_item_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `uploaded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`lost_item_id`) REFERENCES `lost_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample records (existing rows are kept)
INSERT IGNORE INTO `lost_items`
  (`id`, `item_name`, `category`, `color`, `lost_location`, `lost_date`, `description`, `image`, `status`)
VALUES
  (1, 'Brown Leather Bifold Wallet', 'Wallets & Bags', 'Brown', 'Main Library Reading Hall', '2026-12-20', 'Dark brown stitched leather bifold wallet containing university student ID, bus pass, and two bank cards. Small scratch on the lower corner.', 'assets/images/leather_wallet.jpg', 'Pending'),
  (2, 'Black Matte Smartphone', 'Electronics', 'Black', 'Engineering Block Auditorium', '2026-12-21', 'Modern matte black smartphone inside a dark blue silicone protective case. Lock screen shows a mountain sunrise photo.', 'assets/images/black_smartphone.jpg', 'Pending'),
  (3, 'Navy Canvas Laptop Backpack', 'Wallets & Bags', 'Navy Blue', 'Central Cafeteria', '2026-12-19', 'Navy blue commuter backpack with padded 15-inch laptop sleeve, spiral notebooks, and a silver USB-C hub inside the front pocket.', 'assets/images/navy_backpack.jpg', 'Pending'),
  (4, 'White Wireless Earbuds Case', 'Electronics', 'White', 'Sports Complex Gym', '2026-12-22', 'White charging case with both wireless earbuds inside. Slight scuff mark on the hinge side near the pairing button.', 'assets/images/wireless_earbuds.jpg', 'Pending'),
  (5, 'Silver Car Key Fob Set', 'Keys', 'Silver', 'North Parking Lot', '2026-12-23', 'Silver car remote key fob attached to two brass house keys on a dark brown leather strap keyring.', 'assets/images/car_keys.jpg', 'Pending'),
  (6, 'Silver Stainless Wristwatch', 'Accessories', 'Silver', 'Science Building Lab 204', '2026-12-18', 'Classic silver analog wristwatch with a minimalist white dial and brown leather strap. Left on the lab desk after practical session.', 'assets/images/silver_watch.jpg', 'Pending'),
  (7, 'Student ID Card Holder', 'Documents', 'Blue', 'Admin Block Reception', '2026-12-22', 'Clear plastic vertical ID sleeve with a royal blue lanyard carrying a final-year faculty library card.', NULL, 'Pending'),
  (8, 'Black Leather Laptop Sleeve', 'Wallets & Bags', 'Black', 'Computer Lab 3', '2026-12-24', 'Slim zippered black sleeve for a 14-inch ultrabook with a charging cable inside the side pouch.', NULL, 'Pending'),
  (9, 'Blue Hydro Water Bottle', 'Personal Items', 'Blue', 'Outdoor Basketball Court', '2026-12-23', 'Insulated 750ml matte blue stainless steel water bottle with a matte black screw cap and small sticker near the base.', NULL, 'Pending'),
  (10, 'Vintage Polaroid Camera', 'Cameras & Optics', 'Turquoise', 'Botanical Conservatory Wing', '2026-12-01', 'Retro instant film camera with a rainbow front stripe and woven cloth strap. Misplaced near the greenhouse bench.', NULL, 'Pending');
