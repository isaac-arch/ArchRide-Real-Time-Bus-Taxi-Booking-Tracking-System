CREATE DATABASE archride;
USE archride;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE drivers(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    bus_name VARCHAR(100),
    plate_number VARCHAR(50),
    total_seats INT,
    available_seats INT,
    route VARCHAR(150),
    status VARCHAR(50),
    last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    driver_id INT,
    route VARCHAR(150),
    seats INT,
    booking_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100)
);

INSERT INTO admin(username, password) VALUES ('admin', 'admin123');