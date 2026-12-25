-- Ajouter 5 utilisateurs,

INSERT INTO users (name, email, phone, password) VALUES
('Ahmed Benali', 'ahmed@gmail.com', '0611111111', '123456'),
('Youssef Amrani', 'youssef@gmail.com', '0622222222', '123456'),
('Omar Idrissi', 'omar@gmail.com', '0633333333', '123456'),
('Hamza Alaoui', 'hamza@gmail.com', '0644444444', '123456'),
('Mehdi Tazi', 'mehdi@gmail.com', '0655555555', '123456');


-- ajouter 6 trajets:
INSERT INTO trips
(driver_id, depature_city, arrival_city, trip_date, trip_time, price, total_seats)
VALUES
(1, 'Safi', 'Marrakech', '2027-01-10', '08:00:00', 80, 4),
(1, 'Safi', 'Casablanca', '2027-01-12', '09:00:00', 120, 3),
(2, 'Marrakech', 'Agadir', '2027-01-15', '10:00:00', 100, 4),
(3, 'Safi', 'El Jadida', '2027-01-18', '07:30:00', 70, 3),
(4, 'Casablanca', 'Rabat', '2027-01-20', '11:00:00', 50, 4),
(2, 'Agadir', 'Marrakech', '2027-01-22', '14:00:00', 90, 3);



-- ajout 6 reservations:
INSERT INTO reservations (trip_id, passenger_id, seats, status) VALUES
(1, 2, 1, 'confirmed'),
(1, 3, 2, 'pending'),
(2, 2, 1, 'confirmed'),
(2, 4, 1, 'pending'),
(3, 1, 2, 'confirmed'),
(4, 2, 1, 'cancelled'),
(5, 3, 1, 'confirmed'),
(6, 5, 2, 'pending');


-- ajout 3 avis:
INSERT INTO reviews (trip_id, passenger_id, rating, comment) VALUES
(1, 2, 5, 'Tres bon conducteur'),
(2, 4, 4, 'Voyage agreable'),
(3, 1, 5, 'Tres bonne experience');