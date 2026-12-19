CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientEmail VARCHAR(100) NOT NULL,
    patientMobile VARCHAR(11) NOT NULL,
    patientAge INT NOT NULL
);