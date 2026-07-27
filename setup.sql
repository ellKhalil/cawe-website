-- Create users table for admin authentication
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert a default admin user (Username: admin, Password: adminpassword)
-- NOTE: Please change this password immediately after logging in for the first time, or change the hash below.
-- The hash below is generated using PHP's password_hash('adminpassword', PASSWORD_DEFAULT);
INSERT IGNORE INTO `users` (`username`, `password_hash`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Create events table
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert the 3 initial events so you don't lose the original content
INSERT INTO `events` (`title`, `description`, `image_url`, `event_date`) VALUES
('World Bee Day Radio Programme', 'Recently held a radio programme to commemorate and create awareness on the importance of Bees on 2026 World Bee Day.', 'images/gallery-beeday-radio.jpg', '2026-05-20'),
('TIME2GRAZE Project Workshop', 'Participated in a high-level stakeholders’ workshop on the TIME2GRAZE Project, organized by the Nigerian Conservation Foundation in Abuja on 17 March 2026.', 'images/gallery-presentation.png', '2026-03-17'),
('World Wetlands Day Public Lecture', 'Organized a public lecture to commemorate the 2026 World Wetlands Day.', 'images/gallery-window.png', '2026-02-02');
