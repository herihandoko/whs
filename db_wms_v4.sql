/*
 Navicat Premium Dump SQL

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 80023 (8.0.23)
 Source Host           : localhost:3306
 Source Schema         : db_wms

 Target Server Type    : MySQL
 Target Server Version : 80023 (8.0.23)
 File Encoding         : 65001

 Date: 16/06/2025 08:35:18
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for activity_log
-- ----------------------------
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of activity_log
-- ----------------------------
BEGIN;
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (1, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"created_at\": \"2025-06-13T08:00:00.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-13T08:00:00.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"Test\"}}', NULL, '2025-06-13 08:00:01', '2025-06-13 08:00:01');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (2, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 3, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 3, \"kode_unit\": \"testx\", \"nama_unit\": \"test\", \"created_at\": \"2025-06-13T08:01:19.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-13T08:01:19.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"123123\"}}', NULL, '2025-06-13 08:01:19', '2025-06-13 08:01:19');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (3, 'master_unit', 'updated', 'App\\Models\\MasterUnit', 'updated', 3, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-13T08:01:19.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-13T08:01:36.000000Z\"}}', NULL, '2025-06-13 08:01:36', '2025-06-13 08:01:36');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (4, 'master_unit', 'deleted', 'App\\Models\\MasterUnit', 'deleted', 3, 'App\\Models\\User', 1, '{\"old\": {\"id\": 3, \"kode_unit\": \"testx\", \"nama_unit\": \"test\", \"created_at\": \"2025-06-13T08:01:19.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-13T08:01:36.000000Z\", \"deleted_by\": 1, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-13T08:01:36.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"123123\"}}', NULL, '2025-06-13 08:01:36', '2025-06-13 08:01:36');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (5, 'master_supplier', 'updated', 'App\\Models\\MasterSupplier', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-12T01:11:44.000000Z\", \"updated_by\": null, \"kontak_person\": \"Agus\"}, \"attributes\": {\"updated_at\": \"2025-06-13T08:01:56.000000Z\", \"updated_by\": 1, \"kontak_person\": \"Agus Indra\"}}', NULL, '2025-06-13 08:01:56', '2025-06-13 08:01:56');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (6, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 1, \"deskripsi\": \"Kelompok 1\", \"created_at\": \"2025-06-13T09:22:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-13T09:22:01.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"KEL1\", \"nama_kelompok\": \"Kel-1\"}}', NULL, '2025-06-13 09:22:01', '2025-06-13 09:22:01');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (7, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 1, \"jenis_id\": 1, \"merek_id\": 1, \"nama_part\": \"Spr1\", \"satuan_id\": 1, \"created_at\": \"2025-06-13T09:22:32.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"1234567\", \"updated_at\": \"2025-06-13T09:22:32.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 12, \"ukuran_sparepart\": \"12\", \"description_sparepart\": \"12\"}}', NULL, '2025-06-13 09:22:32', '2025-06-13 09:22:32');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (8, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"kota\": \"testx\", \"email\": \"testx@gmail.com\", \"alamat\": \"testx\", \"negara\": \"testx\", \"telepon\": \"testx\", \"kode_pos\": \"11240\", \"propinsi\": \"testx\", \"created_at\": \"2025-06-14T07:43:25.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-14T07:43:25.000000Z\", \"updated_by\": null, \"kontak_person\": \"testx\", \"nama_supplier\": \"testx\"}}', NULL, '2025-06-14 07:43:25', '2025-06-14 07:43:25');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (9, 'master_supplier', 'updated', 'App\\Models\\MasterSupplier', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-14T07:43:25.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T07:43:34.000000Z\"}}', NULL, '2025-06-14 07:43:34', '2025-06-14 07:43:34');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (10, 'master_supplier', 'deleted', 'App\\Models\\MasterSupplier', 'deleted', 2, 'App\\Models\\User', 1, '{\"old\": {\"id\": 2, \"kota\": \"testx\", \"email\": \"testx@gmail.com\", \"alamat\": \"testx\", \"negara\": \"testx\", \"telepon\": \"testx\", \"kode_pos\": \"11240\", \"propinsi\": \"testx\", \"created_at\": \"2025-06-14T07:43:25.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T07:43:34.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T07:43:34.000000Z\", \"updated_by\": null, \"kontak_person\": \"testx\", \"nama_supplier\": \"testx\"}}', NULL, '2025-06-14 07:43:34', '2025-06-14 07:43:34');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (11, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 6, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 6, \"created_at\": \"2025-06-14T08:46:08.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-14T08:46:08.000000Z\", \"updated_by\": null, \"kode_satuan\": \"xxx\", \"nama_satuan\": \"xxxx\"}}', NULL, '2025-06-14 08:46:08', '2025-06-14 08:46:08');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (12, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 6, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-14T08:46:08.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-14T08:46:13.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-14 08:46:13', '2025-06-14 08:46:13');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (13, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 6, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-14T08:46:13.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:17.000000Z\"}}', NULL, '2025-06-14 08:46:17', '2025-06-14 08:46:17');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (14, 'master_satuan', 'deleted', 'App\\Models\\MasterSatuan', 'deleted', 6, 'App\\Models\\User', 1, '{\"old\": {\"id\": 6, \"created_at\": \"2025-06-14T08:46:08.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T08:46:17.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:17.000000Z\", \"updated_by\": 1, \"kode_satuan\": \"xxx\", \"nama_satuan\": \"xxxx\"}}', NULL, '2025-06-14 08:46:17', '2025-06-14 08:46:17');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (15, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 5, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-13T08:00:00.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:23.000000Z\"}}', NULL, '2025-06-14 08:46:23', '2025-06-14 08:46:23');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (16, 'master_satuan', 'deleted', 'App\\Models\\MasterSatuan', 'deleted', 5, 'App\\Models\\User', 1, '{\"old\": {\"id\": 5, \"created_at\": \"2025-06-13T08:00:00.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T08:46:23.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:23.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"Test\"}}', NULL, '2025-06-14 08:46:23', '2025-06-14 08:46:23');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (17, 'master_biaya_tambahan', 'updated', 'App\\Models\\MasterBiayaTambahan', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"deskripsi\": null, \"updated_at\": \"2025-06-13T01:54:36.000000Z\"}, \"attributes\": {\"deskripsi\": \"test\", \"updated_at\": \"2025-06-14T09:07:34.000000Z\"}}', NULL, '2025-06-14 09:07:34', '2025-06-14 09:07:34');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (18, 'master_sparepart', 'updated', 'App\\Models\\Sparepart', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-13T09:22:32.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-14T09:22:56.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-14 09:22:56', '2025-06-14 09:22:56');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (19, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-11T22:47:07.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-15T22:59:27.000000Z\"}}', NULL, '2025-06-15 22:59:27', '2025-06-15 22:59:27');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (20, 'master_data_lokasi', 'deleted', 'App\\Models\\MasterDataLokasi', 'deleted', 1, 'App\\Models\\User', 1, '{\"old\": {\"id\": 1, \"kode_pos\": \"11470\", \"created_at\": \"2025-06-11T22:47:07.000000Z\", \"created_by\": null, \"deleted_at\": \"2025-06-15T22:59:27.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_kota\": \"Jakarta Barat\", \"lokasi_nama\": \"Head Office Jakarta\", \"lokasi_alamat\": \"Jl Perjuangan\", \"lokasi_initial\": \"HO\"}}', NULL, '2025-06-15 22:59:27', '2025-06-15 22:59:27');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (21, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:41:18.000000Z\", \"updated_by\": 1, \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jakarta\"}}', NULL, '2025-06-16 00:41:18', '2025-06-16 00:41:18');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (22, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:41:28.000000Z\", \"updated_by\": 1, \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jakarta\"}}', NULL, '2025-06-16 00:41:28', '2025-06-16 00:41:28');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (23, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 4, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_kota\": \"Jakarta Timur\", \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:43:02.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Semarang\", \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jawa Tengah\"}}', NULL, '2025-06-16 00:43:02', '2025-06-16 00:43:02');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (24, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 7, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 7, \"created_at\": \"2025-06-16T00:52:12.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T00:52:12.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"X\"}}', NULL, '2025-06-16 00:52:12', '2025-06-16 00:52:12');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (25, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:54:18.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": null, \"updated_at\": \"2025-06-16T00:54:18.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:54:18', '2025-06-16 00:54:18');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (26, 'master_jenis_unit', 'updated', 'App\\Models\\MasterJenisUnit', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-16T00:54:18.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-16T00:54:23.000000Z\"}}', NULL, '2025-06-16 00:54:23', '2025-06-16 00:54:23');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (27, 'master_jenis_unit', 'deleted', 'App\\Models\\MasterJenisUnit', 'deleted', 2, 'App\\Models\\User', 1, '{\"old\": {\"id\": 2, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:54:18.000000Z\", \"deleted_at\": \"2025-06-16T00:54:23.000000Z\", \"deleted_by\": 1, \"keterangan\": null, \"updated_at\": \"2025-06-16T00:54:23.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:54:23', '2025-06-16 00:54:23');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (28, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 3, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 3, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:55:38.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"X\", \"updated_at\": \"2025-06-16T00:55:38.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:55:38', '2025-06-16 00:55:38');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (29, 'master_jenis_unit', 'updated', 'App\\Models\\MasterJenisUnit', 'updated', 3, 'App\\Models\\User', 1, '{\"old\": {\"nama\": \"X\", \"keterangan\": \"X\", \"updated_at\": \"2025-06-16T00:55:38.000000Z\"}, \"attributes\": {\"nama\": \"SCNX\", \"keterangan\": \"SCNX\", \"updated_at\": \"2025-06-16T00:55:52.000000Z\"}}', NULL, '2025-06-16 00:55:52', '2025-06-16 00:55:52');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (30, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 4, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 4, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO\", \"created_at\": \"2025-06-16T01:00:53.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:00:53.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 3, \"serial_number\": \"123123\"}}', NULL, '2025-06-16 01:00:53', '2025-06-16 01:00:53');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (31, 'master_unit', 'updated', 'App\\Models\\MasterUnit', 'updated', 4, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-16T01:00:53.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-16T01:01:00.000000Z\"}}', NULL, '2025-06-16 01:01:00', '2025-06-16 01:01:00');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (32, 'master_unit', 'deleted', 'App\\Models\\MasterUnit', 'deleted', 4, 'App\\Models\\User', 1, '{\"old\": {\"id\": 4, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO\", \"created_at\": \"2025-06-16T01:00:53.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-16T01:01:00.000000Z\", \"deleted_by\": 1, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:01:00.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 3, \"serial_number\": \"123123\"}}', NULL, '2025-06-16 01:01:00', '2025-06-16 01:01:00');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (33, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 5, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 5, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO1\", \"created_at\": \"2025-06-16T01:03:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:03:56.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"weqewqe\"}}', NULL, '2025-06-16 01:03:56', '2025-06-16 01:03:56');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (34, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"deskripsi\": \"qweqwewe\", \"created_at\": \"2025-06-16T01:05:26.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"XXX\", \"updated_at\": \"2025-06-16T01:05:26.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 01:05:26', '2025-06-16 01:05:26');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (35, 'master_merek', 'updated', 'App\\Models\\MasterMerek', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-12T23:08:04.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:22:34.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:22:34', '2025-06-16 01:22:34');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (36, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 7, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T00:52:12.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:22:48.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:22:48', '2025-06-16 01:22:48');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (37, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"nama\": \"A10\", \"created_at\": \"2025-06-16T01:25:26.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T01:25:26.000000Z\", \"updated_by\": null, \"description\": null}}', NULL, '2025-06-16 01:25:26', '2025-06-16 01:25:26');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (38, 'master_biaya_tambahan', 'updated', 'App\\Models\\MasterBiayaTambahan', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T01:05:26.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:29:20.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:29:20', '2025-06-16 01:29:20');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (39, 'master_kelompok', 'updated', 'App\\Models\\MasterKelompok', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-13T09:22:01.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:30:58.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:30:58', '2025-06-16 01:30:58');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (40, 'master_kelompok', 'updated', 'App\\Models\\MasterKelompok', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T01:30:58.000000Z\", \"kode_kelompok\": \"KEL1\"}, \"attributes\": {\"updated_at\": \"2025-06-16T01:31:17.000000Z\", \"kode_kelompok\": \"KEL2\"}}', NULL, '2025-06-16 01:31:17', '2025-06-16 01:31:17');
INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (41, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"deskripsi\": \"KEL1\", \"created_at\": \"2025-06-16T01:31:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T01:31:22.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"KEL1\", \"nama_kelompok\": \"KEL1\"}}', NULL, '2025-06-16 01:31:22', '2025-06-16 01:31:22');
COMMIT;

-- ----------------------------
-- Table structure for configs
-- ----------------------------
DROP TABLE IF EXISTS `configs`;
CREATE TABLE `configs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` text COLLATE utf8mb4_unicode_ci,
  `validation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configs_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of configs
-- ----------------------------
BEGIN;
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (1, 'app_name', 'WMS', 'text', 'general', 'App Name', NULL, NULL, 2, NULL, '2025-06-14 08:50:09');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (2, 'app_logo', 'configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg', 'file', 'general', 'Logo', NULL, NULL, 1, NULL, '2025-06-10 22:49:24');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (3, 'app_description', 'WMS Application', 'text', 'general', 'App Description', NULL, NULL, 3, NULL, NULL);
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (4, 'app_keywords', 'WMS, Warehouse Management System', 'text', 'general', 'App Keyword', NULL, NULL, 4, NULL, NULL);
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (5, 'app_author', 'Runa', 'text', 'general', 'App Author', NULL, NULL, 5, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for master_biaya_tambahan
-- ----------------------------
DROP TABLE IF EXISTS `master_biaya_tambahan`;
CREATE TABLE `master_biaya_tambahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_biaya` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_biaya_tambahan
-- ----------------------------
BEGIN;
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'Biaya Asuransi', 'test', '2025-06-13 01:54:36', '2025-06-14 09:07:34', NULL, NULL, NULL, NULL);
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (2, 'XXX', 'qweqwewe', '2025-06-16 01:05:26', '2025-06-16 01:29:20', NULL, 1, 1, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_data_lokasi
-- ----------------------------
DROP TABLE IF EXISTS `master_data_lokasi`;
CREATE TABLE `master_data_lokasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_initial` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_kota` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_negara` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_data_lokasi
-- ----------------------------
BEGIN;
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'Head Office Medan', 'HO', 'Jakarta Barat', 'Jakarta', 'Indonesia', '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-16 00:41:18', NULL, NULL, 1, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (2, 'Head Office Jakarta', 'HO', 'Jakarta Barat', 'Jakarta', 'Indonesia', '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-16 00:41:28', NULL, NULL, 1, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (3, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (4, 'Head Office Jakarta', 'HO', 'Semarang', 'Jawa Tengah', 'Indonesia', '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-16 00:43:02', NULL, NULL, 1, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (5, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (6, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, NULL);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (7, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (9, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (10, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (11, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (12, 'Head Office Jakarta', 'HO', 'Jakarta Barat', NULL, NULL, '11470', 'Jl Perjuangan', '2025-06-11 22:47:07', '2025-06-15 22:59:27', NULL, NULL, NULL, 1);
COMMIT;

-- ----------------------------
-- Table structure for master_jenis_barang
-- ----------------------------
DROP TABLE IF EXISTS `master_jenis_barang`;
CREATE TABLE `master_jenis_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_jenis_barang
-- ----------------------------
BEGIN;
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'Oil', '2025-06-11 23:48:34', '2025-06-11 23:48:34', NULL, NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_jenis_unit
-- ----------------------------
DROP TABLE IF EXISTS `master_jenis_unit`;
CREATE TABLE `master_jenis_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_jenis_unit
-- ----------------------------
BEGIN;
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (1, 'SCN', 'Scania', '2025-06-13 00:32:46', '2025-06-13 00:32:46', NULL, NULL, NULL);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (2, 'X', NULL, '2025-06-16 00:54:18', '2025-06-16 00:54:23', '2025-06-16 00:54:23', NULL, 1);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (3, 'SCNX', 'SCNX', '2025-06-16 00:55:38', '2025-06-16 00:55:52', NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_kelompok
-- ----------------------------
DROP TABLE IF EXISTS `master_kelompok`;
CREATE TABLE `master_kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_kelompok` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelompok` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_kelompok_kode_kelompok_unique` (`kode_kelompok`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_kelompok
-- ----------------------------
BEGIN;
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1, 'KEL2', 'Kel-1', 'Kelompok 1', 1, 1, NULL, '2025-06-13 09:22:01', '2025-06-16 01:31:17', NULL);
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (2, 'KEL1', 'KEL1', 'KEL1', 1, NULL, NULL, '2025-06-16 01:31:22', '2025-06-16 01:31:22', NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_merek
-- ----------------------------
DROP TABLE IF EXISTS `master_merek`;
CREATE TABLE `master_merek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_merek` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_merek_kode_merek_unique` (`kode_merek`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_merek
-- ----------------------------
BEGIN;
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'BLD', 'Bolde', '2025-06-12 23:08:04', '2025-06-16 01:22:34', NULL, NULL, 1, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_posisi_barang
-- ----------------------------
DROP TABLE IF EXISTS `master_posisi_barang`;
CREATE TABLE `master_posisi_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_posisi_barang_created_by_foreign` (`created_by`),
  KEY `master_posisi_barang_updated_by_foreign` (`updated_by`),
  KEY `master_posisi_barang_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_posisi_barang_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_posisi_barang_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_posisi_barang_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_posisi_barang
-- ----------------------------
BEGIN;
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (1, 'A10', 'Rak Nomor A10', '2025-06-12 00:33:07', NULL, '2025-06-12 01:05:26', 1, NULL, NULL);
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (2, 'A10', NULL, '2025-06-16 01:25:26', 1, '2025-06-16 01:25:26', NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_satuan
-- ----------------------------
DROP TABLE IF EXISTS `master_satuan`;
CREATE TABLE `master_satuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_satuan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_satuan_created_by_foreign` (`created_by`),
  KEY `master_satuan_updated_by_foreign` (`updated_by`),
  KEY `master_satuan_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_satuan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_satuan_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_satuan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_satuan
-- ----------------------------
BEGIN;
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (1, 'KG', 'Kilogram', '2025-06-11 23:11:30', NULL, '2025-06-12 00:53:10', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (2, 'PCS', 'Pieces', '2025-06-11 23:11:43', NULL, '2025-06-12 00:53:35', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (3, 'GRM', 'Gram', '2025-06-11 23:11:58', NULL, '2025-06-12 00:53:44', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (4, 'ROL', 'Roll', '2025-06-11 23:12:18', NULL, '2025-06-12 00:53:58', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (5, 'X', 'Test', '2025-06-13 08:00:00', 1, '2025-06-14 08:46:23', NULL, '2025-06-14 08:46:23', 1);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (6, 'xxx', 'xxxx', '2025-06-14 08:46:08', 1, '2025-06-14 08:46:17', 1, '2025-06-14 08:46:17', 1);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (7, 'X', 'X', '2025-06-16 00:52:12', 1, '2025-06-16 01:22:48', 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_sparepart
-- ----------------------------
DROP TABLE IF EXISTS `master_sparepart`;
CREATE TABLE `master_sparepart` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_part` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_sparepart` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_sparepart` text COLLATE utf8mb4_unicode_ci,
  `merek_id` bigint unsigned NOT NULL,
  `jenis_id` bigint unsigned NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `peringatan_stock` int NOT NULL,
  `satuan_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_sparepart_nomor_part_unique` (`nomor_part`),
  KEY `master_sparepart_merek_id_foreign` (`merek_id`),
  KEY `master_sparepart_jenis_id_foreign` (`jenis_id`),
  KEY `master_sparepart_kelompok_id_foreign` (`kelompok_id`),
  KEY `master_sparepart_supplier_id_foreign` (`supplier_id`),
  KEY `master_sparepart_satuan_id_foreign` (`satuan_id`),
  KEY `master_sparepart_created_by_foreign` (`created_by`),
  KEY `master_sparepart_updated_by_foreign` (`updated_by`),
  KEY `master_sparepart_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_sparepart_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `master_jenis_barang` (`id`),
  CONSTRAINT `master_sparepart_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `master_kelompok` (`id`),
  CONSTRAINT `master_sparepart_merek_id_foreign` FOREIGN KEY (`merek_id`) REFERENCES `master_merek` (`id`),
  CONSTRAINT `master_sparepart_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`),
  CONSTRAINT `master_sparepart_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `master_sparepart_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_sparepart
-- ----------------------------
BEGIN;
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `merek_id`, `jenis_id`, `kelompok_id`, `supplier_id`, `peringatan_stock`, `satuan_id`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1, '1234567', 'Spr1', '12', '12', 1, 1, 1, 1, 12, 1, 1, 1, NULL, '2025-06-13 09:22:32', '2025-06-14 09:22:56', NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_status_order_list
-- ----------------------------
DROP TABLE IF EXISTS `master_status_order_list`;
CREATE TABLE `master_status_order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_status_order_list_created_by_foreign` (`created_by`),
  KEY `master_status_order_list_updated_by_foreign` (`updated_by`),
  KEY `master_status_order_list_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_status_order_list_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_status_order_list_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_status_order_list_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_status_order_list
-- ----------------------------
BEGIN;
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'Urgent', 'Sangat Penting', '2025-06-12 01:26:29', '2025-06-12 01:26:33', NULL, 1, 1, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_supplier
-- ----------------------------
DROP TABLE IF EXISTS `master_supplier`;
CREATE TABLE `master_supplier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `kota` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `propinsi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `negara` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_person` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_supplier_created_by_foreign` (`created_by`),
  KEY `master_supplier_updated_by_foreign` (`updated_by`),
  KEY `master_supplier_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_supplier_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_supplier
-- ----------------------------
BEGIN;
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (1, 'PT Jaya Mandiri', 'Jl. Perjuangan No.1', 'Kbn Jeruk', 'Jakarta Barat', 'Indonesia', '110270', '02109012', 'agu@mail.com', 'Agus Indra', '2025-06-12 01:11:44', 1, '2025-06-13 08:01:56', 1, NULL, NULL);
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (2, 'testx', 'testx', 'testx', 'testx', 'testx', '11240', 'testx', 'testx@gmail.com', 'testx', '2025-06-14 07:43:25', 1, '2025-06-14 07:43:34', NULL, '2025-06-14 07:43:34', 1);
COMMIT;

-- ----------------------------
-- Table structure for master_unit
-- ----------------------------
DROP TABLE IF EXISTS `master_unit`;
CREATE TABLE `master_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `kode_unit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_unit` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_merek` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_jenis_unit` bigint unsigned NOT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_unit
-- ----------------------------
BEGIN;
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `kode_merek`, `id_jenis_unit`, `serial_number`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (1, NULL, 'WHO', 'WORKSHOP HO', 'BLD', 1, '213123', 1, '2025-06-11 23:21:20', '2025-06-13 00:43:17', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `kode_merek`, `id_jenis_unit`, `serial_number`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (2, 1, 'test', 'test', 'BLD', 1, '1234567', NULL, '2025-06-13 00:43:07', '2025-06-13 00:43:07', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `kode_merek`, `id_jenis_unit`, `serial_number`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (3, 1, 'testx', 'test', 'BLD', 1, '123123', NULL, '2025-06-13 08:01:19', '2025-06-13 08:01:36', '2025-06-13 08:01:36', 1);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `kode_merek`, `id_jenis_unit`, `serial_number`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (4, 1, 'WHO1', 'WHO', 'BLD', 3, '123123', NULL, '2025-06-16 01:00:53', '2025-06-16 01:01:00', '2025-06-16 01:01:00', 1);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `kode_merek`, `id_jenis_unit`, `serial_number`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (5, 1, 'WHO1', 'WHO1', 'BLD', 1, 'weqewqe', NULL, '2025-06-16 01:03:56', '2025-06-16 01:03:56', NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of migrations
-- ----------------------------
BEGIN;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '2014_10_12_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '2014_10_12_100000_create_password_resets_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2025_06_10_073203_create_permission_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2025_06_10_223825_create_configs_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2025_06_11_223740_create_master_data_lokasi_table', 3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2024_03_21_000001_create_master_satuan_table', 4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9, '2024_03_21_000002_create_master_unit_table', 5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2025_06_11_234230_create_master_jenis_barang_table', 7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2025_06_12_002923_create_master_posisi_barang_table', 8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15, '2025_06_12_003655_create_master_supplier_table', 9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16, '2025_06_12_010145_add_columns_to_master_posisi_barang_table', 10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17, '2025_06_12_010732_add_columns_to_master_supplier_table', 11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18, '2025_06_12_011434_create_master_status_order_list_table', 12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19, '2025_06_11_232356_create_master_merek_table', 13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20, '2025_06_12_230405_add_kode_merek_to_master_merek_table', 14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23, '2025_06_12_004929_update_existing_master_satuan_records', 15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24, '2025_06_12_231107_create_master_jenis_unit_table', 15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26, '2025_06_12_234024_add_deleted_at_to_master_unit_table', 16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27, '2025_06_12_233648_update_master_unit_table_add_foreign_keys', 17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28, '2025_06_12_234024_add_updated_by_to_master_jenis_unit_table', 17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29, '2025_06_13_003547_add_updated_by_to_master_unit_table', 17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30, '2025_06_13_003708_add_updated_by_to_master_unit_table', 17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31, '2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table', 18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32, '2025_06_13_004639_create_master_biaya_tambahan_table', 19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33, '2025_06_13_015049_add_biaya_tambahan_permissions', 19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34, '2025_06_13_031456_create_master_kelompok_table', 20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35, '2025_06_13_031457_add_kelompok_permissions', 20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36, '2025_06_13_032216_add_kelompok_permissions', 21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37, '2024_03_21_create_master_sparepart_table', 22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38, '2025_06_13_073433_create_activity_log_table', 23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39, '2025_06_13_073434_add_event_column_to_activity_log_table', 23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40, '2025_06_13_073435_add_batch_uuid_column_to_activity_log_table', 23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41, '2025_06_14_074302_remove_kode_supplier_from_master_supplier_table', 24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42, '2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table', 25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43, '2025_06_14_080827_update_sparepart_permission_name', 26);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44, '2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table', 27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45, '2025_06_14_091609_add_user_tracking_to_master_tables', 28);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46, '2025_06_14_092908_add_employee_fields_to_users_table', 29);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47, '2025_06_14_095120_add_tracking_columns_to_users_table', 30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48, '2025_06_14_095318_add_deleted_at_to_users_table', 31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49, '2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table', 32);
COMMIT;

-- ----------------------------
-- Table structure for model_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of model_has_permissions
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for model_has_roles
-- ----------------------------
DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of model_has_roles
-- ----------------------------
BEGIN;
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (1, 'App\\Models\\User', 1);
COMMIT;

-- ----------------------------
-- Table structure for password_resets
-- ----------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of password_resets
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of permissions
-- ----------------------------
BEGIN;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (1, 'view_users', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (2, 'create_users', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (3, 'edit_users', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (4, 'delete_users', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (5, 'view_roles', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (6, 'create_roles', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (7, 'edit_roles', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (8, 'delete_roles', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (9, 'view_products', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (10, 'create_products', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (11, 'edit_products', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (12, 'delete_products', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (13, 'view_categories', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (14, 'create_categories', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (15, 'edit_categories', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (16, 'delete_categories', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (17, 'view_permissions', 'web', '2025-06-10 22:17:40', '2025-06-10 22:17:40');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (18, 'create_permissions', 'web', '2025-06-10 22:17:40', '2025-06-10 22:17:40');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (19, 'edit_permissions', 'web', '2025-06-10 22:17:40', '2025-06-10 22:17:40');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (20, 'delete_permissions', 'web', '2025-06-10 22:17:40', '2025-06-10 22:17:40');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (22, 'manage_configs', 'web', '2025-06-10 22:41:02', '2025-06-10 22:41:02');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (23, 'view_lokasi', 'web', '2025-06-11 22:51:46', '2025-06-11 22:51:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (24, 'create_lokasi', 'web', '2025-06-11 22:51:46', '2025-06-11 22:51:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (25, 'edit_lokasi', 'web', '2025-06-11 22:51:46', '2025-06-11 22:51:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (26, 'delete_lokasi', 'web', '2025-06-11 22:51:46', '2025-06-11 22:51:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (27, 'view_satuan', 'web', '2025-06-11 23:11:07', '2025-06-11 23:11:07');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (28, 'create_satuan', 'web', '2025-06-11 23:11:07', '2025-06-11 23:11:07');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (29, 'edit_satuan', 'web', '2025-06-11 23:11:07', '2025-06-11 23:11:07');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (30, 'delete_satuan', 'web', '2025-06-11 23:11:07', '2025-06-11 23:11:07');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (31, 'view_unit', 'web', '2025-06-11 23:17:23', '2025-06-11 23:17:23');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (32, 'create_unit', 'web', '2025-06-11 23:17:23', '2025-06-11 23:17:23');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (33, 'edit_unit', 'web', '2025-06-11 23:17:23', '2025-06-11 23:17:23');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (34, 'delete_unit', 'web', '2025-06-11 23:17:23', '2025-06-11 23:17:23');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (35, 'view_merek', 'web', '2025-06-11 23:26:45', '2025-06-11 23:26:45');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (36, 'create_merek', 'web', '2025-06-11 23:26:45', '2025-06-11 23:26:45');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (37, 'edit_merek', 'web', '2025-06-11 23:26:45', '2025-06-11 23:26:45');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (38, 'delete_merek', 'web', '2025-06-11 23:26:45', '2025-06-11 23:26:45');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (39, 'view_jenis_barang', 'web', '2025-06-11 23:45:46', '2025-06-11 23:45:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (40, 'create_jenis_barang', 'web', '2025-06-11 23:45:46', '2025-06-11 23:45:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (41, 'edit_jenis_barang', 'web', '2025-06-11 23:45:46', '2025-06-11 23:45:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (42, 'delete_jenis_barang', 'web', '2025-06-11 23:45:46', '2025-06-11 23:45:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (43, 'view_posisi_barang', 'web', '2025-06-12 00:32:34', '2025-06-12 00:32:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (44, 'create_posisi_barang', 'web', '2025-06-12 00:32:34', '2025-06-12 00:32:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (45, 'edit_posisi_barang', 'web', '2025-06-12 00:32:34', '2025-06-12 00:32:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (46, 'delete_posisi_barang', 'web', '2025-06-12 00:32:34', '2025-06-12 00:32:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (47, 'view_supplier', 'web', '2025-06-12 00:41:13', '2025-06-12 00:41:13');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (48, 'create_supplier', 'web', '2025-06-12 00:41:13', '2025-06-12 00:41:13');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (49, 'edit_supplier', 'web', '2025-06-12 00:41:13', '2025-06-12 00:41:13');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (50, 'delete_supplier', 'web', '2025-06-12 00:41:13', '2025-06-12 00:41:13');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (51, 'view_dashboard', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (52, 'view_settings', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (53, 'edit_settings', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (54, 'view_status_order', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (55, 'create_status_order', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (56, 'edit_status_order', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (57, 'delete_status_order', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (58, 'view_jenis_unit', 'web', '2025-06-12 23:13:33', '2025-06-12 23:13:33');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (59, 'create_jenis_unit', 'web', '2025-06-12 23:13:33', '2025-06-12 23:13:33');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (60, 'edit_jenis_unit', 'web', '2025-06-12 23:13:33', '2025-06-12 23:13:33');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (61, 'delete_jenis_unit', 'web', '2025-06-12 23:13:33', '2025-06-12 23:13:33');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (66, 'view_biaya_tambahan', 'web', '2025-06-13 01:51:11', '2025-06-13 01:51:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (67, 'create_biaya_tambahan', 'web', '2025-06-13 01:51:11', '2025-06-13 01:51:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (68, 'edit_biaya_tambahan', 'web', '2025-06-13 01:51:11', '2025-06-13 01:51:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (69, 'delete_biaya_tambahan', 'web', '2025-06-13 01:51:11', '2025-06-13 01:51:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (74, 'view_kelompok', 'web', '2025-06-13 03:22:35', '2025-06-13 03:22:35');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (75, 'create_kelompok', 'web', '2025-06-13 03:22:35', '2025-06-13 03:22:35');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (76, 'edit_kelompok', 'web', '2025-06-13 03:22:35', '2025-06-13 03:22:35');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (77, 'delete_kelompok', 'web', '2025-06-13 03:22:35', '2025-06-13 03:22:35');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (78, 'view_sparepart', 'web', '2025-06-13 03:48:50', '2025-06-13 03:48:50');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (79, 'create_sparepart', 'web', '2025-06-13 03:48:50', '2025-06-13 03:48:50');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (80, 'edit_sparepart', 'web', '2025-06-13 03:48:50', '2025-06-13 03:48:50');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (81, 'delete_sparepart', 'web', '2025-06-13 03:48:50', '2025-06-13 03:48:50');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (82, 'view_activities', 'web', '2025-06-13 08:05:47', '2025-06-13 08:05:47');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (83, 'view_karyawan', 'web', '2025-06-14 09:34:20', '2025-06-14 09:34:20');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (84, 'create_karyawan', 'web', '2025-06-14 09:34:20', '2025-06-14 09:34:20');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (85, 'edit_karyawan', 'web', '2025-06-14 09:34:20', '2025-06-14 09:34:20');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (86, 'delete_karyawan', 'web', '2025-06-14 09:34:20', '2025-06-14 09:34:20');
COMMIT;

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of personal_access_tokens
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for role_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of role_has_permissions
-- ----------------------------
BEGIN;
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (1, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (2, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (3, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (4, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (5, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (6, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (7, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (8, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (9, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (10, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (11, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (12, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (13, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (14, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (15, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (16, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (17, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (18, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (19, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (20, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (22, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (23, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (24, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (25, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (26, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (27, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (28, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (29, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (30, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (31, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (32, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (33, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (34, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (35, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (36, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (37, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (38, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (39, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (40, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (41, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (42, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (43, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (44, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (45, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (46, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (47, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (48, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (49, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (50, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (51, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (52, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (53, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (54, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (55, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (56, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (57, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (58, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (59, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (60, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (61, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (66, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (67, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (68, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (69, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (74, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (75, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (76, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (77, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (78, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (79, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (80, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (81, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (82, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (83, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (84, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (85, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (86, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (1, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (2, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (3, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (4, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (5, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (6, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (7, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (8, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (17, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (27, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (28, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (29, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (30, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (43, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (44, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (45, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (46, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (47, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (48, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (49, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (50, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (51, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (52, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (53, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (54, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (55, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (56, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (57, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (83, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (84, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (85, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (86, 2);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (9, 3);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (13, 3);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (27, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (43, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (47, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (51, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (54, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (58, 5);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (59, 5);
COMMIT;

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of roles
-- ----------------------------
BEGIN;
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (1, 'super-admin', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (2, 'admin', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (3, 'staff', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES (5, 'user', 'web', '2025-06-12 01:18:41', '2025-06-12 01:18:41');
COMMIT;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_lokasi` bigint unsigned DEFAULT NULL,
  `is_attn` tinyint(1) NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_id_lokasi_foreign` (`id_lokasi`),
  KEY `users_created_by_foreign` (`created_by`),
  KEY `users_updated_by_foreign` (`updated_by`),
  KEY `users_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_id_lokasi_foreign` FOREIGN KEY (`id_lokasi`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of users
-- ----------------------------
BEGIN;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `id_lokasi`, `is_attn`, `deleted_at`) VALUES (1, 'Super Admin', 'admin@admin.com', '2025-06-10 15:16:26', '$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy', 'Bkpr3qE1aMeww5rWsSn0XUovSRbKRJEPZGfOqj4nBHTK5WLKwWz7ysxdrXil', NULL, NULL, NULL, '2025-06-10 15:16:26', '2025-06-14 09:46:01', 'SPV', 1, 1, NULL);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `id_lokasi`, `is_attn`, `deleted_at`) VALUES (3, 'Admin', 'adminx@admin.com', '2025-06-10 15:16:26', '$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy', 'Bkpr3qE1aMeww5rWsSn0XUovSRbKRJEPZGfOqj4nBHTK5WLKwWz7ysxdrXil', NULL, NULL, NULL, '2025-06-10 15:16:26', '2025-06-14 09:46:01', 'SPV', 1, 1, NULL);
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
