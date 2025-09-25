CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  cost DECIMAL(10,2) NOT NULL,
  user_id INT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (name) VALUES ('Alice'), ('Bob'), ('Charlie'), ('David'), ('Eve');

INSERT INTO orders (title, cost, user_id) VALUES 
('Order1', 100.00, 1),
('Order2', 200.00, 2),
('Order3', 150.00, 1),
('Order4', 300.00, 3),
('Order5', 250.00, 4),
('Order6', 120.00, 5),
('Order7', 180.00, 1);