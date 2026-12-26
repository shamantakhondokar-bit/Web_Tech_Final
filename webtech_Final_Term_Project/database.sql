CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientEmail VARCHAR(100) NOT NULL,
    patientMobile VARCHAR(11) NOT NULL,
    patientAge INT NOT NULL
);
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patientName VARCHAR(100) NOT NULL,
    patientEmail VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointmentDate DATE NOT NULL,
    appointmentTime TIME NOT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Booked'
);