-- Fresh DengueCare installation (three user roles).
CREATE DATABASE IF NOT EXISTS denguecare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE denguecare;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(150) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    email VARCHAR(254) UNIQUE,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('patient','doctor','healthworker') NOT NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patient (
    id INT PRIMARY KEY,
    gender VARCHAR(10) NOT NULL,
    dob DATE NOT NULL,
    address TEXT NOT NULL,
    allergy VARCHAR(3) NOT NULL,
    allergy_details TEXT NOT NULL,
    medical_history TEXT NOT NULL,
    previous_medication TEXT NOT NULL,
    current_medication TEXT NOT NULL,
    FOREIGN KEY (id) REFERENCES account(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctor (
    id INT PRIMARY KEY,
    gender VARCHAR(10) NOT NULL,
    dob DATE NOT NULL,
    address TEXT NOT NULL,
    degree VARCHAR(20) NOT NULL,
    specialization VARCHAR(150) NOT NULL,
    bmdc VARCHAR(20) UNIQUE NOT NULL,
    experience INT NOT NULL,
    institution VARCHAR(150) NOT NULL,
    workplace VARCHAR(150) NOT NULL,
    chamber TEXT NOT NULL,
    consultation VARCHAR(20) NOT NULL,
    FOREIGN KEY (id) REFERENCES account(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS healthworker (
    id INT PRIMARY KEY,
    gender VARCHAR(10) NOT NULL,
    address TEXT NOT NULL,
    designation VARCHAR(60) NOT NULL,
    organization VARCHAR(150) NOT NULL,
    workerid VARCHAR(100) NOT NULL UNIQUE,
    education VARCHAR(150) NOT NULL,
    experience INT NOT NULL,
    division VARCHAR(60) NOT NULL,
    district VARCHAR(100) NOT NULL,
    area VARCHAR(150) NOT NULL,
    question VARCHAR(20) NOT NULL,
    answer VARCHAR(255) NOT NULL,
    FOREIGN KEY (id) REFERENCES account(id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS doctor_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctorid INT NOT NULL,
    days VARCHAR(100) NOT NULL,
    hours VARCHAR(40) NOT NULL,
    UNIQUE (doctorid,days,hours),
    FOREIGN KEY (doctorid) REFERENCES doctor(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientid INT NOT NULL,
    doctorid INT NOT NULL,
    availabilityid INT,
    visitdate DATE NOT NULL,
    hours VARCHAR(40) NOT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('Pending','Accepted','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (patientid) REFERENCES patient(id),
    FOREIGN KEY (doctorid) REFERENCES doctor(id),
    FOREIGN KEY (availabilityid) REFERENCES doctor_availability(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS risk_assessment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientid INT NOT NULL,
    indication VARCHAR(100) NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patientid) REFERENCES patient(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dengue_report (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workerid INT NOT NULL,
    division VARCHAR(60) NOT NULL,
    district VARCHAR(100) NOT NULL,
    area VARCHAR(150) NOT NULL,
    reportdate DATE NOT NULL,
    cases INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    UNIQUE(workerid,reportdate,area),
    FOREIGN KEY (workerid) REFERENCES healthworker(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dengue_information (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO dengue_information (title,content) SELECT 'What causes dengue?', 'Dengue is an infection caused by a virus. A mosquito can pick up the virus from an infected person and pass it on when it bites someone else.' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM dengue_information WHERE title='What causes dengue?');
INSERT INTO dengue_information (title,content) SELECT 'Where mosquitoes breed', 'Aedes mosquitoes can breed in small amounts of standing water. Check plant saucers, tyres, buckets and roof gutters every week.' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM dengue_information WHERE title='Where mosquitoes breed');
INSERT INTO dengue_information (title,content) SELECT 'Common symptoms', 'Fever may occur with headache, pain behind the eyes, aching muscles or joints, nausea or a rash. These symptoms can have other causes. Contact a healthcare professional if you feel unwell.' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM dengue_information WHERE title='Common symptoms');
INSERT INTO dengue_information (title,content) SELECT 'Prevent mosquito bites', 'Use repellent according to its label, cover exposed skin and fit screens to windows. Protect yourself during daylight too. Empty and scrub water containers weekly and keep storage tanks covered.' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM dengue_information WHERE title='Prevent mosquito bites');


