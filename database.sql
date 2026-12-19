CREATE DATABASE IF NOT EXISTS dochelp;
USE dochelp;

DROP TABLE IF EXISTS payments, appointments, schedules, doctors, specialties, users;

CREATE TABLE users (
  user_id INT(10) PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone_number VARCHAR(13) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'member', 'guest') NOT NULL DEFAULT 'guest'
);

CREATE TABLE specialties (
  specialty_id INT(10) PRIMARY KEY,
  specialty_name VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE doctors (
  doctor_id INT(10) PRIMARY KEY,
  doctor_name VARCHAR(100) NOT NULL UNIQUE,
  specialty_id INT(10) NOT NULL,
  bio VARCHAR(200),
  price_rate FLOAT(10) NOT NULL,
  rating FLOAT(10) NOT NULL,
  clinic_location VARCHAR(150) NOT NULL,
  FOREIGN KEY (specialty_id) REFERENCES specialties(specialty_id)
);

CREATE TABLE schedules (
  schedule_id INT(10) PRIMARY KEY,
  doctor_id INT(10) NOT NULL,
  day_of_week VARCHAR(10) NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

CREATE TABLE appointments (
  appointment_id INT(10) PRIMARY KEY,
  user_id INT(10) NOT NULL,
  doctor_id INT(10) NOT NULL,
  time_slot TIME NOT NULL,
  appointment_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

CREATE TABLE payments (
  payment_id INT(10) PRIMARY KEY,
  appointment_id INT(10) NOT NULL UNIQUE,
  amount INT(10) NOT NULL,
  proof_image VARCHAR(255) NOT NULL,
  status VARCHAR(20) NOT NULL,
  FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE CASCADE
);

-- Data Insert DocHelp

INSERT INTO specialties (specialty_id, specialty_name) VALUES
(1, 'Dental'),
(2, 'Cardiology'),
(3, 'Pediatrics'),
(4, 'Dermatology'),
(5, 'General Practitioner');

INSERT INTO doctors (doctor_id, doctor_name, specialty_id, bio, price_rate, rating, clinic_location) VALUES
(1, 'Theola',  1, 'I can fix teeth',                          100000, 4.5, 'Sunib'),
(2, 'Howard',  2, 'Heart specialist with 10 years experience', 250000, 4.8, 'Kemanggisan'),
(3, 'Clara',   3, 'Friendly doctor for kids',                 150000, 4.7, 'Alam Sutera'),
(4, 'Bima',    4, 'Skin and acne treatment',                  200000, 4.3, 'Senayan'),
(5, 'Rina',    5, 'General check-up and consultation',         80000, 4.6, 'Sunib'),
(6, 'Steven',  1, 'Braces and dental cleaning',               120000, 4.4, 'Kemanggisan');

INSERT INTO schedules (schedule_id, doctor_id, day_of_week, start_time, end_time) VALUES
(1, 1, 'Monday',    '09:00', '12:00'),
(2, 1, 'Wednesday', '13:00', '16:00'),
(3, 2, 'Tuesday',   '10:00', '14:00'),
(4, 3, 'Thursday',  '08:00', '11:00'),
(5, 4, 'Friday',    '13:00', '17:00'),
(6, 5, 'Monday',    '08:00', '12:00'),
(7, 6, 'Saturday',  '09:00', '13:00');