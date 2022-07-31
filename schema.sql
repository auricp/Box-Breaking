CREATE TABLE users (
       id INT PRIMARY KEY AUTO_INCREMENT,
       username VARCHAR(255) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('admin', 'This is a good password :)');
