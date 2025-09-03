CREATE TABLE IF NOT EXISTS items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  matric_no VARCHAR(60) NULL,
  department VARCHAR(60) NULL
);
INSERT INTO items (name,email,matric_no,department) 
VALUES ('Alice','alice@example.com','25/csc/890', 'computer science'),
('Bob','bob@example.com','24/csc/90', 'computer science');
