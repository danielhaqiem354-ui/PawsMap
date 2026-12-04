CREATE DATABASE pawsmap;
USE pawsmap;
CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  category ENUM('Needs Help','Feeding Spot','Up for Adoption') NOT NULL,
  description TEXT NOT NULL,
  latitude DOUBLE NOT NULL,
  longitude DOUBLE NOT NULL,
  device_info VARCHAR(150),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO reports (username, category, description, latitude, longitude, device_info) VALUES
('Aina','Needs Help','Injured orange kitten near Block A',3.1390,101.6869,'Samsung SM-A515F'),
('Hafiz','Feeding Spot','Cats are fed here every evening',3.1400,101.6880,'Xiaomi Redmi Note 10'),
('Siti','Up for Adoption','Friendly white puppy, healthy',3.1380,101.6860,'Oppo A54');