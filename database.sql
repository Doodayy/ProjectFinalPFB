CREATE DATABASE IF NOT EXISTS dochelp;
USE dochelp;

DROP TABLE IF EXISTS payments, appointments, schedules, doctors, specialties, users;

CREATE TABLE users (
  user_id INT(10) PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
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
