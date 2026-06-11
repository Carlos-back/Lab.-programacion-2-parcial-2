-- ============================================================
-- consultora_base.sql
-- Crea la base y las tablas base (roles, paises, estados)
-- Reconstruido a partir del proyecto.
-- Ejecutar ANTES de consultora_tablas.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `lab-prog2_consultora`
  DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish_ci;

USE `lab-prog2_consultora`;

-- --------------------------------------------------------
-- Tabla: roles
-- --------------------------------------------------------
CREATE TABLE `roles` (
  `Id`           int(11)     NOT NULL AUTO_INCREMENT,
  `Denominacion` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `roles` (`Id`, `Denominacion`) VALUES
(1, 'Administrador'),
(2, 'Lider'),
(3, 'Analista Funcional'),
(4, 'Desarrollador');

-- --------------------------------------------------------
-- Tabla: paises  (Brasil lo agrega consultora_tablas.sql)
-- --------------------------------------------------------
CREATE TABLE `paises` (
  `Id`           int(11)     NOT NULL AUTO_INCREMENT,
  `Denominacion` varchar(50) NOT NULL,
  `Activo`       tinyint(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `paises` (`Id`, `Denominacion`, `Activo`) VALUES
(1, 'Argentina', 1),
(2, 'Uruguay', 1),
(3, 'Chile', 1);

-- --------------------------------------------------------
-- Tabla: estados
-- --------------------------------------------------------
CREATE TABLE `estados` (
  `Id`           int(11)     NOT NULL AUTO_INCREMENT,
  `Denominacion` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

INSERT INTO `estados` (`Id`, `Denominacion`) VALUES
(1, 'Analisis Iniciado'),
(2, 'En Desarrollo'),
(3, 'Terminado'),
(4, 'Cancelado');
