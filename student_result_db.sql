CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usn VARCHAR(15) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    branch VARCHAR(50),
    semester INT
);

CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(15) NOT NULL UNIQUE,
    subject_name VARCHAR(100) NOT NULL
);

CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usn VARCHAR(15),
    subject_code VARCHAR(15),
    cie1 DECIMAL(5,2),
    cie2 DECIMAL(5,2),
    avg_cie DECIMAL(5,2),
    assignment1 DECIMAL(5,2),
    assignment2 DECIMAL(5,2),
    quiz DECIMAL(5,2),
    assi_quiz_total DECIMAL(5,2),
    assi_quiz_scaled DECIMAL(5,2),
    cie_total DECIMAL(5,2),
    see DECIMAL(5,2),
    grand_total DECIMAL(5,2),
    result VARCHAR(10),
    FOREIGN KEY (usn) REFERENCES students(usn),
    FOREIGN KEY (subject_code) REFERENCES subjects(subject_code)
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL
);

INSERT INTO students VALUES
(1,'3PG24CS001','Aditya Kumar','CSE',3),
(2,'3PG24CS002','Bhavana Reddy','CSE',3),
(3,'3PG24CS003','Chetan Patil','CSE',3),
(4,'3PG24CS004','Divya Sharma','CSE',3),
(5,'3PG24CS005','Esha Nair','CSE',3);

INSERT INTO subjects VALUES
(1,'MAT301','Mathematics III'),
(2,'CS302','Data Structures'),
(3,'CS303','Digital Electronics'),
(4,'CS304','Computer Organization'),
(5,'CS305','Discrete Mathematics');

INSERT INTO marks VALUES
(1,'3PG24CS001','MAT301',23,24,24,14,15,19,48,24,48,45,93,'PASS'),
(2,'3PG24CS001','CS302',22,23,23,13,14,18,45,23,46,44,90,'PASS'),
(3,'3PG24CS002','MAT301',20,21,21,12,13,17,42,21,42,40,82,'PASS'),
(4,'3PG24CS002','CS302',18,19,19,10,11,15,36,18,37,35,72,'PASS'),
(5,'3PG24CS003','MAT301',15,16,16,8,9,12,29,15,31,28,59,'PASS'),
(6,'3PG24CS003','CS302',12,13,13,7,8,10,25,13,26,24,50,'PASS'),
(7,'3PG24CS004','MAT301',10,11,11,6,7,9,22,11,22,20,42,'FAIL'),
(8,'3PG24CS004','CS302',9,10,10,5,6,8,19,10,20,18,38,'FAIL'),
(9,'3PG24CS005','MAT301',25,25,25,15,15,20,50,25,50,50,100,'PASS'),
(10,'3PG24CS005','CS302',24,25,25,14,15,19,48,24,49,48,97,'PASS');

INSERT INTO admin VALUES
(1,'admin','admin123');