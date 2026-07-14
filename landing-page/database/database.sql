CREATE DATABASE IF NOT EXISTS easyfund CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE easyfund;

CREATE TABLE IF NOT EXISTS leads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(160) NOT NULL,
    cedula VARCHAR(40) NOT NULL,
    celular VARCHAR(40) NOT NULL,
    correo VARCHAR(160) NOT NULL,
    monto INT UNSIGNED NOT NULL,
    cuotas TINYINT UNSIGNED NOT NULL,
    actividad VARCHAR(160) NULL,
    estado ENUM('nuevo', 'en_revision', 'aprobado', 'rechazado') NOT NULL DEFAULT 'nuevo',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
