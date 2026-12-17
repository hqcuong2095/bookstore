CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(100) NOT NULL,
  price INT NOT NULL
);
INSERT INTO books (title, author, price) VALUES
('Lap trinh PHP', 'Nguyen Van A', 90000),
('Docker co ban', 'Tran Van B', 120000),
('Git va GitHub', 'Le Thi C', 75000);
