CREATE DATABASE gestion_usuarios;

USE gestion_usuarios;

CREATE TABLE usuarios (
  id INT IDENTITY(1,1) PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (nombre, email) VALUES
('Carlos', 'carlos@gmail.com'),
('Javier', 'javier.hudag@hotmail.com'),
('Maria', 'maria@yahoo.com'),
('Juan', 'juan@gmail.com'),
('Ana', 'ana@hotmail.com'),
('Pedro', 'pedro@yahoo.com'),
('Sofia', 'sofia@gmail.com'),
('Diego', 'diego@hotmail.com'),
('Laura', 'laura@yahoo.com'),
('Miguel', 'miguel@gmail.com'),
('Elena', 'elena@hotmail.com'),
('Pablo', 'pablo@yahoo.com'),
('Isabel', 'isabel@gmail.com'),
('Antonio', 'antonio@hotmail.com'),
('Carmen', 'carmen@yahoo.com'),
('Francisco', 'francisco@gmail.com'),
('Pilar', 'pilar@hotmail.com'),
('Jose', 'jose@yahoo.com'),
('Marta', 'marta@gmail.com'),
('Luis', 'luis@hotmail.com');