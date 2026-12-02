-- Base de datos de TutoriaLink (Fase 4)
-- Se importa desde phpMyAdmin: pestana Importar, elegir este archivo y pulsar Continuar.
-- Todos los usuarios de prueba tienen la clave 1234

DROP DATABASE IF EXISTS tutorialink;
CREATE DATABASE tutorialink CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE tutorialink;

-- Personas que usan el sistema. El rol dice que puede hacer cada una.
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Catalogo de materias que administra el administrador.
CREATE TABLE materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    activa TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Que materias da cada tutor. Un tutor da varias materias y una materia la dan varios tutores.
CREATE TABLE tutor_materia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT NOT NULL,
    materia_id INT NOT NULL,
    FOREIGN KEY (tutor_id) REFERENCES usuarios(id),
    FOREIGN KEY (materia_id) REFERENCES materias(id)
) ENGINE=InnoDB;

-- Dias y horas en que el tutor puede dar tutorias. dia: 1 lunes, 2 martes ... 7 domingo.
CREATE TABLE disponibilidad (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT NOT NULL,
    dia TINYINT NOT NULL,
    hora TIME NOT NULL,
    FOREIGN KEY (tutor_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- Cada tutoria que pide un estudiante.
-- estado: Pendiente, Aceptada, Rechazada, Cancelada o Realizada.
CREATE TABLE solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    tutor_id INT NOT NULL,
    materia_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    modalidad VARCHAR(20) NOT NULL,
    motivo TEXT NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
    resumen TEXT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id),
    FOREIGN KEY (tutor_id) REFERENCES usuarios(id),
    FOREIGN KEY (materia_id) REFERENCES materias(id)
) ENGINE=InnoDB;

-- Bitacora de lo que pasa en el sistema. La ve el administrador.
CREATE TABLE registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    accion VARCHAR(255) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ===== Datos de prueba =====

INSERT INTO usuarios (id, nombre, correo, clave, rol, descripcion) VALUES
(1, 'Administrador', 'admin@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'admin', ''),
(2, 'Laura Méndez', 'laura@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'estudiante', 'Estudiante de 2do año de Ingeniería de Software'),
(3, 'Ana Rodríguez', 'ana@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'tutor', 'Estudiante de 5to año de Ingeniería Civil'),
(4, 'Carlos Pérez', 'carlos@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'tutor', 'Docente auxiliar de Matemática'),
(5, 'Sofía Gómez', 'sofia@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'tutor', 'Estudiante de 4to año de Ingeniería de Software'),
(6, 'José Castillo', 'jose@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'estudiante', ''),
(7, 'María Ortega', 'maria@utp.ac.pa', '$2y$10$Ve8KOqgJRoxoSrM6Hs/obuv8CMnN41adrKSumWB.bGzy.p4XezIUu', 'estudiante', '');

INSERT INTO materias (id, nombre) VALUES
(1, 'Cálculo I'),
(2, 'Cálculo II'),
(3, 'Física I'),
(4, 'Álgebra lineal'),
(5, 'Programación');

INSERT INTO tutor_materia (tutor_id, materia_id) VALUES
(3, 1), (3, 2), (3, 3),
(4, 1), (4, 4),
(5, 1), (5, 5);

-- Ana: lunes a viernes a las 2 y 3 de la tarde
INSERT INTO disponibilidad (tutor_id, dia, hora) VALUES
(3, 1, '14:00'), (3, 1, '15:00'),
(3, 2, '14:00'), (3, 2, '15:00'),
(3, 3, '14:00'), (3, 3, '15:00'),
(3, 4, '14:00'), (3, 4, '15:00'),
(3, 5, '14:00'), (3, 5, '15:00');

-- Carlos: lunes, miercoles y viernes a las 4 y 5
INSERT INTO disponibilidad (tutor_id, dia, hora) VALUES
(4, 1, '16:00'), (4, 1, '17:00'),
(4, 3, '16:00'), (4, 3, '17:00'),
(4, 5, '16:00'), (4, 5, '17:00');

-- Sofia: martes y jueves a las 5 y 6
INSERT INTO disponibilidad (tutor_id, dia, hora) VALUES
(5, 2, '17:00'), (5, 2, '18:00'),
(5, 4, '17:00'), (5, 4, '18:00');

-- Cada fecha cae en un dia en que el tutor atiende. Hoy en la demo es miercoles 2 de diciembre.
INSERT INTO solicitudes (estudiante_id, tutor_id, materia_id, fecha, hora, modalidad, motivo, estado, resumen) VALUES
(2, 3, 1, '2026-12-04', '14:00', 'Presencial', 'Repasar límites y continuidad para el parcial.', 'Pendiente', NULL),
(6, 3, 3, '2026-12-08', '15:00', 'Virtual', 'Dudas con los ejercicios de cinemática del taller 2.', 'Pendiente', NULL),
(2, 3, 2, '2026-12-03', '15:00', 'Virtual', 'Practicar integrales por partes y sustitución.', 'Aceptada', NULL),
(2, 4, 4, '2026-12-04', '16:00', 'Presencial', 'Entender cómo se calculan determinantes de 3x3.', 'Aceptada', NULL),
(7, 3, 1, '2026-12-01', '14:00', 'Virtual', 'Ejercicios de la regla de L Hopital.', 'Aceptada', NULL),
(2, 3, 1, '2026-11-25', '14:00', 'Presencial', 'Repaso de derivadas antes de la prueba corta.', 'Realizada', 'Se repasaron la regla de la cadena y las derivadas implícitas. Recomendación: practicar los ejercicios 5 al 12 de la guía.'),
(2, 5, 5, '2026-11-26', '17:00', 'Virtual', 'Revisar ciclos y arreglos en JavaScript.', 'Rechazada', NULL);

INSERT INTO registros (usuario_id, accion) VALUES
(1, 'Se cargaron los datos de prueba');
