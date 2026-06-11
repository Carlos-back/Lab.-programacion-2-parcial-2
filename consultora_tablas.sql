-- ============================================================
-- consultora_tablas.sql
-- Ejecutar DESPUÉS de importar consultora.sql (o consultora_base.sql)
-- Agrega: Brasil a paises, y crea las tablas
-- usuarios, empresas y proyectos con sus datos
-- ============================================================

-- Agregar Brasil a la tabla paises (que ya existe)
INSERT INTO `paises` (`Id`, `Denominacion`, `Activo`) VALUES (4, 'Brasil', 1);

-- --------------------------------------------------------
-- Tabla: usuarios
-- --------------------------------------------------------
CREATE TABLE `usuarios` (
  `Id`        int(11)      NOT NULL AUTO_INCREMENT,
  `Nombre`    varchar(50)  NOT NULL,
  `Apellido`  varchar(50)  NOT NULL,
  `Usuario`   varchar(50)  NOT NULL,
  `Email`     varchar(100) NOT NULL,
  `Password`  varchar(100) NOT NULL,
  `IdRol`     int(11)      NOT NULL,
  `Foto`      varchar(100) NOT NULL,
  PRIMARY KEY (`Id`),
  UNIQUE KEY `Usuario` (`Usuario`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `usuarios` (`Nombre`, `Apellido`, `Usuario`, `Email`, `Password`, `IdRol`, `Foto`) VALUES
('Mara',    'Ferrero',    'mferrero',    'mferrero@consultora.com',    '123456', 4, 'mferrero.jpg'),
('Marcos',  'Gutierrez',  'mgutierrez',  'mgutierrez@consultora.com',  '123456', 2, 'mgutierrez.jpg'),
('William', 'Jhonson',    'wjhonson',    'wjhonson@consultora.com',    '123456', 2, 'wjhonson.jpg'),
('Sue',     'Palacios',   'spalacios',   'spalacios@consultora.com',   '123456', 1, 'spalacios.png'),
('Anna',    'Rodriguez',  'arodriguez',  'arodriguez@consultora.com',  '123456', 2, 'arodriguez.jpg'),
('Carla',   'Sanabria',   'csanabria',   'csanabria@consultora.com',   '123456', 3, 'csanabria.jpg');

-- --------------------------------------------------------
-- Tabla: empresas
-- --------------------------------------------------------
CREATE TABLE `empresas` (
  `Id`              int(11)      NOT NULL AUTO_INCREMENT,
  `Denominacion`    varchar(100) NOT NULL,
  `IdPais`          int(11)      NOT NULL,
  `Observaciones`   text,
  `FechaCarga`      date         NOT NULL,
  `IdUsuarioCarga`  int(11)      NOT NULL,
  `Activo`          tinyint(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `empresas` (`Denominacion`, `IdPais`, `Observaciones`, `FechaCarga`, `IdUsuarioCarga`) VALUES
('AVEC Automotores',      2, '', '2026-05-11', 6),
('Mercado Libre Brasil',  4, '', '2026-05-12', 1),
('Pinturerias Tersuave',  1, '', '2026-05-13', 2),
('La Serena Automotores', 3, '', '2026-05-14', 1);

-- --------------------------------------------------------
-- Tabla: proyectos
-- --------------------------------------------------------
CREATE TABLE `proyectos` (
  `Id`              int(11)      NOT NULL AUTO_INCREMENT,
  `Denominacion`    varchar(200) NOT NULL,
  `IdEmpresa`       int(11)      NOT NULL,
  `IdLider`         int(11)      NOT NULL,
  `Observaciones`   text,
  `Prioridad`       tinyint(1)   NOT NULL DEFAULT 0,
  `IdEstado`        int(11)      NOT NULL DEFAULT 1,
  `FechaCarga`      date         NOT NULL,
  `IdUsuarioCarga`  int(11)      NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `proyectos` (`Denominacion`, `IdEmpresa`, `IdLider`, `Observaciones`, `Prioridad`, `IdEstado`, `FechaCarga`, `IdUsuarioCarga`) VALUES
('ECommerce Renovación',                    1, 5, '', 0, 3, '2026-05-01', 4),
('Generación APIs + Documentación',         2, 2, '', 0, 2, '2026-05-10', 4),
('Adecuaciones en estructuras de Productos',3, 3, '', 0, 1, '2026-05-15', 4),
('Cambios en seguridad al ingreso',         2, 2, '', 0, 1, '2026-05-18', 4),
('Gestión de Facturación Web',              4, 3, '', 0, 4, '2026-05-25', 4);
