-- Script SQL para crear la base de datos y tablas del sistema contable
CREATE DATABASE IF NOT EXISTS sistema_contable;
USE sistema_contable;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('gerente general','contador','asistente_contable') NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuario gerente inicial (cambiar clave después por seguridad)
INSERT INTO usuarios (nombre, usuario, clave, rol) 
VALUES ('Brayan Vivas', 'Brayan01', '1234', 'gerente general');

CREATE TABLE transacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(200) NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    tipo ENUM('ingreso','egreso') NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE inventarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto VARCHAR(100) NOT NULL,
    cantidad INT NOT NULL,
    movimiento ENUM('entrada','salida') NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

┌─────────────────────────────────────────────────────────┐
│               CREDENCIALES DEL SISTEMA                  │
├─────────────────────────────────────────────────────────┤
│                                                         │
│     GERENTE GENERAL                                     │
│     Usuario: Brayan01                                   │
│     Contraseña: 1234                                  │
│     Permisos: Acceso completo                           │
│                                                         │
│     CONTADOR                                            │
│     Usuario: ronald01                                   │
│     Contraseña: contador2025                            │
│     Permisos: Dashboard, Transacciones, Inventarios,    │
│               Reportes                                  │
│                                                         │
│     ASISTENTE CONTABLE                                  │
│     Usuario: erika01                                    │
│     Contraseña: asistente2025                           │
│     Permisos: Dashboard, Transacciones, Inventarios,    │
│               Reportes                                  │
│                                                         │
└─────────────────────────────────────────────────────────┘