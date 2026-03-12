-- Database: student
CREATE DATABASE IF NOT EXISTS `student`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `student`;

-- Table: student_list
CREATE TABLE IF NOT EXISTS `student_list` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `firstname`   VARCHAR(100) NOT NULL,
  `lastname`    VARCHAR(100) NOT NULL,
  `ratings`     INT          NOT NULL,
  `last_update` DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO `student_list` (`id`, `firstname`, `lastname`, `ratings`, `last_update`) VALUES
(1,  'Brad',      'Pitt',        9211,  '2020-12-12 10:00:00'),
(2,  'Chris',     'Hemsworth',   9342,  '2020-12-12 10:00:00'),
(3,  'Chris',     'Evans',       10987, '2020-12-12 10:00:00'),
(4,  'Tom',       'Holland',     8796,  '2020-12-12 10:00:00'),
(5,  'Robert',    'Jr. Downey',  8990,  '2020-12-12 10:00:00'),
(6,  'Robert',    'Pattinson',   9006,  '2020-12-12 10:00:00'),
(7,  'Elizabeth', 'Olsen',       10056, '2020-12-12 10:00:00'),
(8,  'Emma',      'Stone',       11908, '2020-12-12 10:00:00'),
(9,  'Emma',      'Watson',      10345, '2020-12-12 10:00:00'),
(10, 'Scarlett',  'Johansson',   11098, '2020-12-12 10:00:00');
