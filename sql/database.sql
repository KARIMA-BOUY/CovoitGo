-- creation DATABASE:

CREATE DATABASE CovoitGo;
USE CovoitGo;

-- creation table User
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
);

-- creation table trips
CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT,
    departure_city VARCHAR(100),
    arrival_city VARCHAR(100),
    trip_date DATE,
    trip_time TIME,
    price DECIMAL(10,2),
    total_seats INT,
    FOREIGN KEY (driver_id) REFERENCES users(id)
);


-- creation table resevation
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    seats INT NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES user(id),
    UNIQUE (trip_id, passenger_id)
);


-- creation TABLE reviwes
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    passenger_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
);