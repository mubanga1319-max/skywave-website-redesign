/* copy and paste this query in your db so that the booking table is created */
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(50),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* Quote requests from /quote. The site also creates this table itself on the first request. */
CREATE TABLE IF NOT EXISTS quote_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(20) NOT NULL UNIQUE,
  mode VARCHAR(10) NOT NULL,
  name VARCHAR(100) NOT NULL,
  company VARCHAR(150),
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  town VARCHAR(80),
  answers JSON,
  items JSON,
  message TEXT,
  source VARCHAR(190),
  ip VARCHAR(45),
  emailed TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (ip, created_at)
) CHARACTER SET utf8mb4;

