-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: fuente_bendicion
-- ------------------------------------------------------
-- Server version	26.7.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '9b871c4d-b7bd-11f1-868a-f4289d3cc6b8:1-791';

--
-- Current Database: `fuente_bendicion`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `fuente_bendicion` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `fuente_bendicion`;

--
-- Table structure for table `bitacoras`
--

DROP TABLE IF EXISTS `bitacoras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bitacoras` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint unsigned DEFAULT NULL,
  `accion` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entidad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registro_id` bigint unsigned DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `valores_anteriores` json DEFAULT NULL,
  `valores_nuevos` json DEFAULT NULL,
  `direccion_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bitacoras_usuario_id_foreign` (`usuario_id`),
  KEY `bitacoras_modulo_created_at_index` (`modulo`,`created_at`),
  KEY `bitacoras_entidad_registro_id_index` (`entidad`,`registro_id`),
  CONSTRAINT `bitacoras_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bitacoras`
--

LOCK TABLES `bitacoras` WRITE;
/*!40000 ALTER TABLE `bitacoras` DISABLE KEYS */;
/*!40000 ALTER TABLE `bitacoras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1796664573),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1796664573;',1796664573);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_egreso`
--

DROP TABLE IF EXISTS `categorias_egreso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_egreso` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_egreso_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_egreso`
--

LOCK TABLES `categorias_egreso` WRITE;
/*!40000 ALTER TABLE `categorias_egreso` DISABLE KEYS */;
/*!40000 ALTER TABLE `categorias_egreso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cierres_mensuales`
--

DROP TABLE IF EXISTS `cierres_mensuales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cierres_mensuales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `periodo_financiero_id` bigint unsigned NOT NULL,
  `saldo_inicial` decimal(15,2) NOT NULL,
  `total_ingresos` decimal(15,2) NOT NULL,
  `total_egresos` decimal(15,2) NOT NULL,
  `saldo_final` decimal(15,2) NOT NULL,
  `fecha_cierre` timestamp NOT NULL,
  `usuario_id` bigint unsigned NOT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cerrado',
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `fecha_reapertura` timestamp NULL DEFAULT NULL,
  `reabierto_por` bigint unsigned DEFAULT NULL,
  `motivo_reapertura` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cierres_mensuales_usuario_id_foreign` (`usuario_id`),
  KEY `cierres_mensuales_reabierto_por_foreign` (`reabierto_por`),
  KEY `cierres_mensuales_periodo_financiero_id_fecha_cierre_index` (`periodo_financiero_id`,`fecha_cierre`),
  CONSTRAINT `cierres_mensuales_periodo_financiero_id_foreign` FOREIGN KEY (`periodo_financiero_id`) REFERENCES `periodos_financieros` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cierres_mensuales_reabierto_por_foreign` FOREIGN KEY (`reabierto_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `cierres_mensuales_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cierres_mensuales`
--

LOCK TABLES `cierres_mensuales` WRITE;
/*!40000 ALTER TABLE `cierres_mensuales` DISABLE KEYS */;
/*!40000 ALTER TABLE `cierres_mensuales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comprobantes`
--

DROP TABLE IF EXISTS `comprobantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comprobantes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ingreso_id` bigint unsigned NOT NULL,
  `numero_comprobante` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_emision` date NOT NULL,
  `usuario_id` bigint unsigned NOT NULL,
  `ruta_archivo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'emitido',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `comprobantes_numero_comprobante_unique` (`numero_comprobante`),
  KEY `comprobantes_ingreso_id_foreign` (`ingreso_id`),
  KEY `comprobantes_usuario_id_foreign` (`usuario_id`),
  KEY `comprobantes_fecha_emision_estado_index` (`fecha_emision`,`estado`),
  CONSTRAINT `comprobantes_ingreso_id_foreign` FOREIGN KEY (`ingreso_id`) REFERENCES `ingresos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `comprobantes_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comprobantes`
--

LOCK TABLES `comprobantes` WRITE;
/*!40000 ALTER TABLE `comprobantes` DISABLE KEYS */;
/*!40000 ALTER TABLE `comprobantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuraciones`
--

DROP TABLE IF EXISTS `configuraciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `configuraciones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `clave` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor` text COLLATE utf8mb4_unicode_ci,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configuraciones_clave_unique` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuraciones`
--

LOCK TABLES `configuraciones` WRITE;
/*!40000 ALTER TABLE `configuraciones` DISABLE KEYS */;
/*!40000 ALTER TABLE `configuraciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `confirmaciones_ofrendas`
--

DROP TABLE IF EXISTS `confirmaciones_ofrendas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `confirmaciones_ofrendas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ingreso_id` bigint unsigned NOT NULL,
  `usuario_contador_id` bigint unsigned NOT NULL,
  `usuario_confirmador_id` bigint unsigned NOT NULL,
  `monto_contado` decimal(15,2) NOT NULL,
  `monto_confirmado` decimal(15,2) NOT NULL,
  `diferencia` decimal(15,2) NOT NULL,
  `fecha_confirmacion` timestamp NOT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmada',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `confirmaciones_ofrendas_ingreso_id_foreign` (`ingreso_id`),
  KEY `confirmaciones_ofrendas_usuario_contador_id_foreign` (`usuario_contador_id`),
  KEY `confirmaciones_ofrendas_usuario_confirmador_id_foreign` (`usuario_confirmador_id`),
  KEY `confirmaciones_ofrendas_fecha_confirmacion_estado_index` (`fecha_confirmacion`,`estado`),
  CONSTRAINT `confirmaciones_ofrendas_ingreso_id_foreign` FOREIGN KEY (`ingreso_id`) REFERENCES `ingresos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `confirmaciones_ofrendas_usuario_confirmador_id_foreign` FOREIGN KEY (`usuario_confirmador_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `confirmaciones_ofrendas_usuario_contador_id_foreign` FOREIGN KEY (`usuario_contador_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `confirmaciones_ofrendas`
--

LOCK TABLES `confirmaciones_ofrendas` WRITE;
/*!40000 ALTER TABLE `confirmaciones_ofrendas` DISABLE KEYS */;
/*!40000 ALTER TABLE `confirmaciones_ofrendas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuentas_financieras`
--

DROP TABLE IF EXISTS `cuentas_financieras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cuentas_financieras` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_cuenta` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entidad_bancaria` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_cuenta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saldo_inicial` decimal(15,2) NOT NULL DEFAULT '0.00',
  `fecha_saldo_inicial` date DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cuentas_financieras_tipo_cuenta_activo_index` (`tipo_cuenta`,`activo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuentas_financieras`
--

LOCK TABLES `cuentas_financieras` WRITE;
/*!40000 ALTER TABLE `cuentas_financieras` DISABLE KEYS */;
/*!40000 ALTER TABLE `cuentas_financieras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cultos`
--

DROP TABLE IF EXISTS `cultos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cultos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `tipo_culto` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `es_especial` tinyint(1) NOT NULL DEFAULT '0',
  `motivo_especial` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `usuario_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cultos_usuario_id_foreign` (`usuario_id`),
  KEY `cultos_fecha_tipo_culto_index` (`fecha`,`tipo_culto`),
  CONSTRAINT `cultos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cultos`
--

LOCK TABLES `cultos` WRITE;
/*!40000 ALTER TABLE `cultos` DISABLE KEYS */;
/*!40000 ALTER TABLE `cultos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_presupuestos`
--

DROP TABLE IF EXISTS `detalle_presupuestos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalle_presupuestos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `presupuesto_id` bigint unsigned NOT NULL,
  `categoria_egreso_id` bigint unsigned NOT NULL,
  `monto_asignado` decimal(15,2) NOT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `detalle_presupuestos_presupuesto_id_categoria_egreso_id_unique` (`presupuesto_id`,`categoria_egreso_id`),
  KEY `detalle_presupuestos_categoria_egreso_id_foreign` (`categoria_egreso_id`),
  CONSTRAINT `detalle_presupuestos_categoria_egreso_id_foreign` FOREIGN KEY (`categoria_egreso_id`) REFERENCES `categorias_egreso` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `detalle_presupuestos_presupuesto_id_foreign` FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_presupuestos`
--

LOCK TABLES `detalle_presupuestos` WRITE;
/*!40000 ALTER TABLE `detalle_presupuestos` DISABLE KEYS */;
/*!40000 ALTER TABLE `detalle_presupuestos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `egresos`
--

DROP TABLE IF EXISTS `egresos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `egresos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `fecha` date NOT NULL,
  `categoria` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria_egreso_id` bigint unsigned DEFAULT NULL,
  `monto` decimal(12,2) NOT NULL,
  `descripcion` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `beneficiario` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metodo_pago` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metodo_pago_id` bigint unsigned DEFAULT NULL,
  `cuenta_financiera_id` bigint unsigned DEFAULT NULL,
  `periodo_financiero_id` bigint unsigned DEFAULT NULL,
  `referencia` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comprobante` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registrado',
  `anulado_at` timestamp NULL DEFAULT NULL,
  `fecha_anulacion` timestamp NULL DEFAULT NULL,
  `anulado_por` bigint unsigned DEFAULT NULL,
  `motivo_anulacion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_anulacion_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `egresos_user_id_foreign` (`user_id`),
  KEY `egresos_fecha_estado_index` (`fecha`,`estado`),
  KEY `egresos_categoria_fecha_index` (`categoria`,`fecha`),
  KEY `egresos_motivo_anulacion_id_foreign` (`motivo_anulacion_id`),
  KEY `egresos_anulado_por_foreign` (`anulado_por`),
  KEY `egresos_categoria_egreso_id_fecha_index` (`categoria_egreso_id`,`fecha`),
  KEY `egresos_metodo_pago_id_fecha_index` (`metodo_pago_id`,`fecha`),
  KEY `egresos_cuenta_financiera_id_fecha_index` (`cuenta_financiera_id`,`fecha`),
  KEY `egresos_periodo_financiero_id_estado_index` (`periodo_financiero_id`,`estado`),
  CONSTRAINT `egresos_anulado_por_foreign` FOREIGN KEY (`anulado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_categoria_egreso_id_foreign` FOREIGN KEY (`categoria_egreso_id`) REFERENCES `categorias_egreso` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_cuenta_financiera_id_foreign` FOREIGN KEY (`cuenta_financiera_id`) REFERENCES `cuentas_financieras` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_metodo_pago_id_foreign` FOREIGN KEY (`metodo_pago_id`) REFERENCES `metodos_pago` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_motivo_anulacion_id_foreign` FOREIGN KEY (`motivo_anulacion_id`) REFERENCES `motivos_anulacion` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_periodo_financiero_id_foreign` FOREIGN KEY (`periodo_financiero_id`) REFERENCES `periodos_financieros` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `egresos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `egresos`
--

LOCK TABLES `egresos` WRITE;
/*!40000 ALTER TABLE `egresos` DISABLE KEYS */;
INSERT INTO `egresos` VALUES (1,1,'2026-11-10','Servicios',NULL,10000.00,'Reparacion bancas','Carlos Hernandez','efectivo',NULL,NULL,NULL,'0101',NULL,'registrado',NULL,NULL,NULL,NULL,NULL,'2026-11-11 05:34:36','2026-11-11 05:34:36');
/*!40000 ALTER TABLE `egresos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ingresos`
--

DROP TABLE IF EXISTS `ingresos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ingresos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `miembro_id` bigint unsigned DEFAULT NULL,
  `tipo_ingreso_id` bigint unsigned DEFAULT NULL,
  `metodo_pago_id` bigint unsigned DEFAULT NULL,
  `cuenta_financiera_id` bigint unsigned DEFAULT NULL,
  `culto_id` bigint unsigned DEFAULT NULL,
  `pacto_meta_id` bigint unsigned DEFAULT NULL,
  `periodo_financiero_id` bigint unsigned DEFAULT NULL,
  `usuario_id` bigint unsigned DEFAULT NULL,
  `motivo_anulacion_id` bigint unsigned DEFAULT NULL,
  `tipo` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `metodo_pago` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `culto` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo_culto` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registrado',
  `anulado_at` timestamp NULL DEFAULT NULL,
  `fecha_anulacion` timestamp NULL DEFAULT NULL,
  `anulado_por` bigint unsigned DEFAULT NULL,
  `reemplazado_por_ingreso_id` bigint unsigned DEFAULT NULL,
  `motivo_anulacion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ingresos_fecha_estado_index` (`fecha`,`estado`),
  KEY `ingresos_tipo_fecha_index` (`tipo`,`fecha`),
  KEY `ingresos_miembro_id_tipo_fecha_index` (`miembro_id`,`tipo`,`fecha`),
  KEY `ingresos_pacto_meta_id_foreign` (`pacto_meta_id`),
  KEY `ingresos_usuario_id_foreign` (`usuario_id`),
  KEY `ingresos_motivo_anulacion_id_foreign` (`motivo_anulacion_id`),
  KEY `ingresos_anulado_por_foreign` (`anulado_por`),
  KEY `ingresos_reemplazado_por_ingreso_id_foreign` (`reemplazado_por_ingreso_id`),
  KEY `ingresos_tipo_ingreso_id_fecha_index` (`tipo_ingreso_id`,`fecha`),
  KEY `ingresos_metodo_pago_id_fecha_index` (`metodo_pago_id`,`fecha`),
  KEY `ingresos_cuenta_financiera_id_fecha_index` (`cuenta_financiera_id`,`fecha`),
  KEY `ingresos_periodo_financiero_id_estado_index` (`periodo_financiero_id`,`estado`),
  KEY `ingresos_culto_id_fecha_index` (`culto_id`,`fecha`),
  CONSTRAINT `ingresos_anulado_por_foreign` FOREIGN KEY (`anulado_por`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_cuenta_financiera_id_foreign` FOREIGN KEY (`cuenta_financiera_id`) REFERENCES `cuentas_financieras` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_culto_id_foreign` FOREIGN KEY (`culto_id`) REFERENCES `cultos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_metodo_pago_id_foreign` FOREIGN KEY (`metodo_pago_id`) REFERENCES `metodos_pago` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_miembro_id_foreign` FOREIGN KEY (`miembro_id`) REFERENCES `miembros` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ingresos_motivo_anulacion_id_foreign` FOREIGN KEY (`motivo_anulacion_id`) REFERENCES `motivos_anulacion` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_pacto_meta_id_foreign` FOREIGN KEY (`pacto_meta_id`) REFERENCES `pactos_metas` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_periodo_financiero_id_foreign` FOREIGN KEY (`periodo_financiero_id`) REFERENCES `periodos_financieros` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_reemplazado_por_ingreso_id_foreign` FOREIGN KEY (`reemplazado_por_ingreso_id`) REFERENCES `ingresos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_tipo_ingreso_id_foreign` FOREIGN KEY (`tipo_ingreso_id`) REFERENCES `tipos_ingreso` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ingresos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ingresos`
--

LOCK TABLES `ingresos` WRITE;
/*!40000 ALTER TABLE `ingresos` DISABLE KEYS */;
INSERT INTO `ingresos` VALUES (1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'diezmo_mensual','2026-11-20',3000.00,'efectivo',NULL,NULL,'0107200602189',NULL,'registrado',NULL,NULL,NULL,NULL,NULL,'2026-11-20 08:22:54','2026-11-20 08:22:54'),(52,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ofrenda_general','2026-12-03',2000.00,'transferencia','dominical',NULL,'0107200602189',NULL,'registrado',NULL,NULL,NULL,NULL,NULL,'2026-12-04 02:23:51','2026-12-04 02:23:51');
/*!40000 ALTER TABLE `ingresos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodos_pago`
--

DROP TABLE IF EXISTS `metodos_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodos_pago` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `metodos_pago_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodos_pago`
--

LOCK TABLES `metodos_pago` WRITE;
/*!40000 ALTER TABLE `metodos_pago` DISABLE KEYS */;
/*!40000 ALTER TABLE `metodos_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `miembros`
--

DROP TABLE IF EXISTS `miembros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `miembros` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `tiene_ingreso_mensual` tinyint(1) NOT NULL DEFAULT '0',
  `tiene_negocio` tinyint(1) NOT NULL DEFAULT '0',
  `tiene_pacto` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `miembros`
--

LOCK TABLES `miembros` WRITE;
/*!40000 ALTER TABLE `miembros` DISABLE KEYS */;
INSERT INTO `miembros` VALUES (1,'Carlos','Hernandez','8881-1052','2026-11-20',1,1,0,1,'2026-11-20 08:21:49','2026-11-20 08:22:04'),(52,'Emerson','Castillo','10201031','2026-11-27',0,1,1,1,'2026-11-27 08:15:58','2026-11-27 08:15:58');
/*!40000 ALTER TABLE `miembros` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_29_055709_create_miembros_table',1),(5,'2026_11_04_000000_create_ingresos_table',1),(6,'2026_11_10_053847_create_egresos_table',2),(7,'2026_11_10_233311_add_fields_to_egresos_table',3),(8,'2026_11_30_000001_create_finance_support_tables',4),(9,'2026_11_30_000002_extend_existing_financial_tables',4),(59,'2026_12_07_000001_add_code_to_roles_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `motivos_anulacion`
--

DROP TABLE IF EXISTS `motivos_anulacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `motivos_anulacion` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `motivos_anulacion_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `motivos_anulacion`
--

LOCK TABLES `motivos_anulacion` WRITE;
/*!40000 ALTER TABLE `motivos_anulacion` DISABLE KEYS */;
/*!40000 ALTER TABLE `motivos_anulacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pactos_metas`
--

DROP TABLE IF EXISTS `pactos_metas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pactos_metas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `miembro_id` bigint unsigned NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto_meta` decimal(15,2) DEFAULT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pactos_metas_miembro_id_estado_index` (`miembro_id`,`estado`),
  KEY `pactos_metas_fecha_inicio_fecha_fin_index` (`fecha_inicio`,`fecha_fin`),
  CONSTRAINT `pactos_metas_miembro_id_foreign` FOREIGN KEY (`miembro_id`) REFERENCES `miembros` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pactos_metas`
--

LOCK TABLES `pactos_metas` WRITE;
/*!40000 ALTER TABLE `pactos_metas` DISABLE KEYS */;
/*!40000 ALTER TABLE `pactos_metas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `periodos_financieros`
--

DROP TABLE IF EXISTS `periodos_financieros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `periodos_financieros` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anio` smallint unsigned NOT NULL,
  `mes` tinyint unsigned NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'abierto',
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `periodos_financieros_anio_mes_unique` (`anio`,`mes`),
  KEY `periodos_financieros_estado_fecha_inicio_index` (`estado`,`fecha_inicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periodos_financieros`
--

LOCK TABLES `periodos_financieros` WRITE;
/*!40000 ALTER TABLE `periodos_financieros` DISABLE KEYS */;
/*!40000 ALTER TABLE `periodos_financieros` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permisos`
--

DROP TABLE IF EXISTS `permisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permisos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permisos_codigo_unique` (`codigo`),
  KEY `permisos_modulo_index` (`modulo`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permisos`
--

LOCK TABLES `permisos` WRITE;
/*!40000 ALTER TABLE `permisos` DISABLE KEYS */;
INSERT INTO `permisos` VALUES (1,'Ver resumen financiero','dashboard.view','Finanzas',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(2,'Ver informe de transparencia','transparency.view','Transparencia',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(3,'Ver módulos del sistema','modules.view','Sistema',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(4,'Ver miembros','members.view','Miembros',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(5,'Administrar miembros','members.manage','Miembros',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(6,'Ver ingresos','income.view','Ingresos',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(7,'Registrar y anular ingresos','income.manage','Ingresos',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(8,'Ver egresos','expense.view','Egresos',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(9,'Registrar y anular egresos','expense.manage','Egresos',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(10,'Ver cuentas financieras','accounts.view','Cuentas',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(11,'Administrar cuentas financieras','accounts.manage','Cuentas',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(12,'Administrar usuarios','users.manage','Accesos',NULL,'2026-12-07 16:58:34','2026-12-07 16:58:34');
/*!40000 ALTER TABLE `permisos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `presupuestos`
--

DROP TABLE IF EXISTS `presupuestos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `presupuestos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `periodo_financiero_id` bigint unsigned NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto_total` decimal(15,2) NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `usuario_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `presupuestos_usuario_id_foreign` (`usuario_id`),
  KEY `presupuestos_periodo_financiero_id_estado_index` (`periodo_financiero_id`,`estado`),
  CONSTRAINT `presupuestos_periodo_financiero_id_foreign` FOREIGN KEY (`periodo_financiero_id`) REFERENCES `periodos_financieros` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `presupuestos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presupuestos`
--

LOCK TABLES `presupuestos` WRITE;
/*!40000 ALTER TABLE `presupuestos` DISABLE KEYS */;
/*!40000 ALTER TABLE `presupuestos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_permiso`
--

DROP TABLE IF EXISTS `rol_permiso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol_permiso` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rol_id` bigint unsigned NOT NULL,
  `permiso_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rol_permiso_rol_id_permiso_id_unique` (`rol_id`,`permiso_id`),
  KEY `rol_permiso_permiso_id_foreign` (`permiso_id`),
  CONSTRAINT `rol_permiso_permiso_id_foreign` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rol_permiso_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_permiso`
--

LOCK TABLES `rol_permiso` WRITE;
/*!40000 ALTER TABLE `rol_permiso` DISABLE KEYS */;
INSERT INTO `rol_permiso` VALUES (1,1,1,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(2,1,2,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(3,1,3,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(4,1,4,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(5,1,5,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(6,1,6,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(7,1,7,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(8,1,8,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(9,1,9,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(10,1,10,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(11,1,11,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(12,1,12,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(13,2,1,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(14,2,3,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(15,2,4,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(16,2,5,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(17,2,6,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(18,2,7,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(19,2,8,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(20,2,9,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(21,2,10,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(22,2,11,'2026-12-07 16:58:35','2026-12-07 16:58:35'),(23,3,2,'2026-12-07 16:58:35','2026-12-07 16:58:35');
/*!40000 ALTER TABLE `rol_permiso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_nombre_unique` (`nombre`),
  UNIQUE KEY `roles_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'encargado_iglesia','Encargado de la Iglesia','Acceso total a la administración, los datos y la configuración del programa.',1,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(2,'administrador_finanzas_miembros','Administrador de Finanzas y Miembros','Gestiona los miembros, ingresos, egresos y cuentas financieras.',1,'2026-12-07 16:58:34','2026-12-07 16:58:34'),(3,'miembro_iglesia','Miembro de la Iglesia','Consulta el resumen agregado para transparencia, sin acceso a datos personales ni edición.',1,'2026-12-07 16:58:35','2026-12-07 16:58:35');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('dIkVUahIaSQCUaVID2b4HbLGdtVPERhCgXS51aKa',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ1OUs2VkJubnFKWDMxeVFTTGU1b2REMjFqdHdmRGpMUkRyR3J2YlpHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDg4XC9kYXNoYm9hcmQ/ZGVzZGU9MjAyNi0wMS0wMSZoYXN0YT0yMDI2LTEyLTAxIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796183129),('H3VtHirzMnU22gSRLgu1Cutz7RD6PTu8YyYxQWr1',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJyOTE3ZU5jaUZHT0NZN3BrTlNlN2Y0UFEwYzNBZDVjSFpVMllLMkRGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjQ3YjgxNzExYzJjNTU1MzFhYmMxN2M3NmUyNzQwYjRlYTJkZjg0NjY3N2YxYTIwODdhOGI5MDAwNTZjZTI5Y2IifQ==',1796351363),('K9VuLjTm7KOjYwVabY8W1H4nbxt5uegFKsGs1hwU',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIyYms3NjB4c2p6QmZTTUFWM2haenB2NkQ5RDgwbkdjRTNFbVA4NTgxIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3RyYW5zcGFyZW5jaWEiLCJyb3V0ZSI6InRyYW5zcGFyZW5jaWEifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjQsInBhc3N3b3JkX2hhc2hfd2ViIjoiZDkyODBkMmEzZjY0ZDZhMWY2MzA3OWFmM2Y3ODQ5M2U4ODIyNzFmNGNiZjFjYjE1M2JkNjg3NzJmM2RhOGY1MiJ9',1796664522);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_ingreso`
--

DROP TABLE IF EXISTS `tipos_ingreso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_ingreso` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `requiere_miembro` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipos_ingreso_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_ingreso`
--

LOCK TABLES `tipos_ingreso` WRITE;
/*!40000 ALTER TABLE `tipos_ingreso` DISABLE KEYS */;
/*!40000 ALTER TABLE `tipos_ingreso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transferencias_internas`
--

DROP TABLE IF EXISTS `transferencias_internas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transferencias_internas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cuenta_origen_id` bigint unsigned NOT NULL,
  `cuenta_destino_id` bigint unsigned NOT NULL,
  `usuario_id` bigint unsigned NOT NULL,
  `fecha` date NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registrada',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transferencias_internas_usuario_id_foreign` (`usuario_id`),
  KEY `transferencias_internas_fecha_estado_index` (`fecha`,`estado`),
  KEY `transferencias_internas_cuenta_origen_id_fecha_index` (`cuenta_origen_id`,`fecha`),
  KEY `transferencias_internas_cuenta_destino_id_fecha_index` (`cuenta_destino_id`,`fecha`),
  CONSTRAINT `transferencias_internas_cuenta_destino_id_foreign` FOREIGN KEY (`cuenta_destino_id`) REFERENCES `cuentas_financieras` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transferencias_internas_cuenta_origen_id_foreign` FOREIGN KEY (`cuenta_origen_id`) REFERENCES `cuentas_financieras` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `transferencias_internas_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transferencias_internas`
--

LOCK TABLES `transferencias_internas` WRITE;
/*!40000 ALTER TABLE `transferencias_internas` DISABLE KEYS */;
/*!40000 ALTER TABLE `transferencias_internas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rol_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_rol_id_activo_index` (`rol_id`,`activo`),
  CONSTRAINT `users_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Carlos','carlosdez1812@gmail.com',NULL,'$2y$12$jkhEGCgL75UVXjikm0IQCeEDLU.FlU2zKw3gjVM5uebv5w03lQ7tG',1,NULL,NULL,'2026-11-10 10:50:28','2026-11-10 10:50:28'),(2,1,'Encargado de la Iglesia','encargado2026@fuentebendicion.local',NULL,'$2y$12$/9UsDQ8halr8684bGEpLwe5wAPdrzbVuQdwx9V1GGwfl5ODGQoZci',1,'2026-12-07 17:24:31',NULL,'2026-12-07 17:16:55','2026-12-07 17:16:55'),(3,2,'Administrador de Finanzas','administrador2026@fuentebendicion.local',NULL,'$2y$12$nuernyI8uRtzsGGo8d9xkOQlVF4qPyWPy2h4aZfhJoli5VBYKD8OO',1,NULL,NULL,'2026-12-07 17:18:59','2026-12-07 17:18:59'),(4,3,'Miembro de la Iglesia','miembro2026@fuentebendicion.local',NULL,'$2y$12$s4WjvDdDMku5FW50ytPrGuAFQ9.WBw/hn47DegSiK8b9ya7DYsddS',1,'2026-12-07 17:28:34',NULL,'2026-12-07 17:21:55','2026-12-07 17:21:55');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 12:05:36
