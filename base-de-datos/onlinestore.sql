-- OnlineStore - esquema limpio de base de datos
-- Motor: MySQL / MariaDB
-- Este archivo no contiene datos reales de usuarios, productos ni ventas.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `onlinestore`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `onlinestore`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detalle_ventas`;
DROP TABLE IF EXISTS `ventas`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `usuarios`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(100) NULL,
    `email` VARCHAR(150) NOT NULL,
    `password` VARCHAR(255) NULL,
    `rol` ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
    `google_id` VARCHAR(255) NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_email` (`email`),
    UNIQUE KEY `uk_usuarios_google_id` (`google_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `productos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(150) NOT NULL,
    `categoria` ENUM('Bebidas', 'Lácteos', 'Almacén', 'Frutas y Verduras', 'Carnes', 'Limpieza', 'Otros') NOT NULL,
    `descripcion` TEXT NULL,
    `precio` DECIMAL(10,2) NOT NULL,
    `imagen` VARCHAR(255) NOT NULL DEFAULT 'default.jpg',
    `stock` INT NOT NULL DEFAULT 0,
    `creado_en` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_productos_categoria` (`categoria`),
    KEY `idx_productos_stock` (`stock`),
    CONSTRAINT `chk_productos_precio` CHECK (`precio` >= 0),
    CONSTRAINT `chk_productos_stock` CHECK (`stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ventas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` INT UNSIGNED NOT NULL,
    `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `direccion` VARCHAR(255) NULL,
    `telefono` VARCHAR(50) NULL,
    `metodo_pago` VARCHAR(100) NULL,
    `notas` TEXT NULL,
    `estado` VARCHAR(20) NOT NULL DEFAULT 'pendiente',
    PRIMARY KEY (`id`),
    KEY `idx_ventas_usuario` (`usuario_id`),
    KEY `idx_ventas_fecha` (`fecha`),
    KEY `idx_ventas_estado` (`estado`),
    CONSTRAINT `fk_ventas_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `chk_ventas_total` CHECK (`total` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_ventas` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `venta_id` INT UNSIGNED NOT NULL,
    `producto_id` INT UNSIGNED NOT NULL,
    `cantidad` INT NOT NULL,
    `precio_unitario` DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_detalle_venta` (`venta_id`),
    KEY `idx_detalle_producto` (`producto_id`),
    CONSTRAINT `fk_detalle_venta`
        FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_detalle_producto`
        FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `chk_detalle_cantidad` CHECK (`cantidad` > 0),
    CONSTRAINT `chk_detalle_precio` CHECK (`precio_unitario` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
