CREATE TABLE IF NOT EXISTS `accounts` (
	`id` int(11) NOT NULL AUTO_INCREMENT,
  	`username` varchar(50) NOT NULL,
  	`password` varchar(255) NOT NULL,
  	`email` varchar(100) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

INSERT INTO `accounts` (`id`, `username`, `password`, `email`) VALUES (1, 'Magpie', '$2y$10$gIFyhQw2i0KEBgx7ji42HuhyjsnayCWhX8GqNQAM/v9ULhuXcKEQu', 'Magpie@hotmail.com');
-- INSERT INTO `accounts` (`id`, `username`, `password`, `email`) VALUES(1, 'Yvonne', '$2y$10$5zZyYNWIJu6xVNDY774Xz./bw000b7yofBlLy7W5A08PoKpiqGMjK', 'admin.yvonne@hotmail.com')
-- q1w2e3r4
-- FQRG7CS493
