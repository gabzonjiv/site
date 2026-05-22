CREATE DATABASE IF NOT EXISTS city_services;
USE city_services;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  fio VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  role VARCHAR(10) DEFAULT 'user'
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

INSERT INTO services (name) VALUES
  ('Замена паспорта'),
  ('Справка о несудимости'),
  ('Выписка из ЕГРН');

CREATE TABLE requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  date DATE NOT NULL,
  payment VARCHAR(20) NOT NULL,
  status VARCHAR(20) DEFAULT 'Новая',
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (service_id) REFERENCES services(id)
);
