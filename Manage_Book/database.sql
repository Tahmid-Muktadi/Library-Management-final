CREATE DATABASE IF NOT EXISTS manage_book_db CHARACTER SET utf8mb4;
USE manage_book_db;
CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  category VARCHAR(30) NOT NULL,
  isbn VARCHAR(20) NOT NULL DEFAULT '',
  status VARCHAR(10) NOT NULL DEFAULT 'Available'
);
INSERT IGNORE INTO books VALUES
(1,'Padma Nadir Majhi','Manik Bandopadhyay','Novel','978-1','Available'),
(2,'Pother Panchali','Bibhutibhushan Bandyopadhyay','Novel','978-2','Issued'),
(3,'Clean Code','Robert C. Martin','Technology','978-3','Available');
