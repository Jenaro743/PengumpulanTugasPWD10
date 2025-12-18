CREATE DATABASE db_login;

USE db_login;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    level TINYINT
);

INSERT INTO users VALUES
(1, 'admin', MD5('admin123'), 0),
(2, 'user', MD5('user123'), 1);
