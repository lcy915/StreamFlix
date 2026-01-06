CREATE DATABASE StreamFlix CHARACTER SET utf8 COLLATE utf8_general_ci;
USE StreamFlix;

-- Create user table
CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(128) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE KEY,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
);

-- Create ticket table with user_id as a foreign key
CREATE TABLE IF NOT EXISTS ticket (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phonenumber VARCHAR(50) NOT NULL,
  category CHAR(2),
  occurDate DATE,
  subject VARCHAR(255),
  description TEXT,
  posted DATETIME,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL,
  product_name VARCHAR(60) NOT NULL,
  product_img_name VARCHAR(60) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  purchased INT(1) DEFAULT 0, 
  PRIMARY KEY(id),
  FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);