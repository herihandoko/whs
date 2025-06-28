-- WMS Database Backup - Structure and Data
-- Generated: 2025-06-29 03:13:19
-- Database: db_wms
-- --------------------------------------------------

-- Table structure for activity_log
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `log_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`),
  KEY `activity_log_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `activity_log_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=378 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table activity_log (377 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"created_at\": \"2025-06-13T08:00:00.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-13T08:00:00.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"Test\"}}', NULL, '2025-06-13 08:00:01', '2025-06-13 08:00:01');
INSERT INTO  (, ) VALUES (2, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 3, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 3, \"kode_unit\": \"testx\", \"nama_unit\": \"test\", \"created_at\": \"2025-06-13T08:01:19.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-13T08:01:19.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"123123\"}}', NULL, '2025-06-13 08:01:19', '2025-06-13 08:01:19');
INSERT INTO  (, ) VALUES (3, NULL, 'master_unit', 'updated', 'App\\Models\\MasterUnit', 'updated', 3, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-13T08:01:19.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-13T08:01:36.000000Z\"}}', NULL, '2025-06-13 08:01:36', '2025-06-13 08:01:36');
INSERT INTO  (, ) VALUES (4, NULL, 'master_unit', 'deleted', 'App\\Models\\MasterUnit', 'deleted', 3, 'App\\Models\\User', 1, '{\"old\": {\"id\": 3, \"kode_unit\": \"testx\", \"nama_unit\": \"test\", \"created_at\": \"2025-06-13T08:01:19.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-13T08:01:36.000000Z\", \"deleted_by\": 1, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-13T08:01:36.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"123123\"}}', NULL, '2025-06-13 08:01:36', '2025-06-13 08:01:36');
INSERT INTO  (, ) VALUES (5, NULL, 'master_supplier', 'updated', 'App\\Models\\MasterSupplier', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-12T01:11:44.000000Z\", \"updated_by\": null, \"kontak_person\": \"Agus\"}, \"attributes\": {\"updated_at\": \"2025-06-13T08:01:56.000000Z\", \"updated_by\": 1, \"kontak_person\": \"Agus Indra\"}}', NULL, '2025-06-13 08:01:56', '2025-06-13 08:01:56');
INSERT INTO  (, ) VALUES (6, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 1, \"deskripsi\": \"Kelompok 1\", \"created_at\": \"2025-06-13T09:22:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-13T09:22:01.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"KEL1\", \"nama_kelompok\": \"Kel-1\"}}', NULL, '2025-06-13 09:22:01', '2025-06-13 09:22:01');
INSERT INTO  (, ) VALUES (7, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 1, \"jenis_id\": 1, \"merek_id\": 1, \"nama_part\": \"Spr1\", \"satuan_id\": 1, \"created_at\": \"2025-06-13T09:22:32.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"1234567\", \"updated_at\": \"2025-06-13T09:22:32.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 12, \"ukuran_sparepart\": \"12\", \"description_sparepart\": \"12\"}}', NULL, '2025-06-13 09:22:32', '2025-06-13 09:22:32');
INSERT INTO  (, ) VALUES (8, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"kota\": \"testx\", \"email\": \"testx@gmail.com\", \"alamat\": \"testx\", \"negara\": \"testx\", \"telepon\": \"testx\", \"kode_pos\": \"11240\", \"propinsi\": \"testx\", \"created_at\": \"2025-06-14T07:43:25.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-14T07:43:25.000000Z\", \"updated_by\": null, \"kontak_person\": \"testx\", \"nama_supplier\": \"testx\"}}', NULL, '2025-06-14 07:43:25', '2025-06-14 07:43:25');
INSERT INTO  (, ) VALUES (9, NULL, 'master_supplier', 'updated', 'App\\Models\\MasterSupplier', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-14T07:43:25.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T07:43:34.000000Z\"}}', NULL, '2025-06-14 07:43:34', '2025-06-14 07:43:34');
INSERT INTO  (, ) VALUES (10, NULL, 'master_supplier', 'deleted', 'App\\Models\\MasterSupplier', 'deleted', 2, 'App\\Models\\User', 1, '{\"old\": {\"id\": 2, \"kota\": \"testx\", \"email\": \"testx@gmail.com\", \"alamat\": \"testx\", \"negara\": \"testx\", \"telepon\": \"testx\", \"kode_pos\": \"11240\", \"propinsi\": \"testx\", \"created_at\": \"2025-06-14T07:43:25.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T07:43:34.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T07:43:34.000000Z\", \"updated_by\": null, \"kontak_person\": \"testx\", \"nama_supplier\": \"testx\"}}', NULL, '2025-06-14 07:43:34', '2025-06-14 07:43:34');
INSERT INTO  (, ) VALUES (11, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 6, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 6, \"created_at\": \"2025-06-14T08:46:08.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-14T08:46:08.000000Z\", \"updated_by\": null, \"kode_satuan\": \"xxx\", \"nama_satuan\": \"xxxx\"}}', NULL, '2025-06-14 08:46:08', '2025-06-14 08:46:08');
INSERT INTO  (, ) VALUES (12, NULL, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 6, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-14T08:46:08.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-14T08:46:13.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-14 08:46:13', '2025-06-14 08:46:13');
INSERT INTO  (, ) VALUES (13, NULL, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 6, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-14T08:46:13.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:17.000000Z\"}}', NULL, '2025-06-14 08:46:17', '2025-06-14 08:46:17');
INSERT INTO  (, ) VALUES (14, NULL, 'master_satuan', 'deleted', 'App\\Models\\MasterSatuan', 'deleted', 6, 'App\\Models\\User', 1, '{\"old\": {\"id\": 6, \"created_at\": \"2025-06-14T08:46:08.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T08:46:17.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:17.000000Z\", \"updated_by\": 1, \"kode_satuan\": \"xxx\", \"nama_satuan\": \"xxxx\"}}', NULL, '2025-06-14 08:46:17', '2025-06-14 08:46:17');
INSERT INTO  (, ) VALUES (15, NULL, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 5, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-13T08:00:00.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:23.000000Z\"}}', NULL, '2025-06-14 08:46:23', '2025-06-14 08:46:23');
INSERT INTO  (, ) VALUES (16, NULL, 'master_satuan', 'deleted', 'App\\Models\\MasterSatuan', 'deleted', 5, 'App\\Models\\User', 1, '{\"old\": {\"id\": 5, \"created_at\": \"2025-06-13T08:00:00.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-14T08:46:23.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-14T08:46:23.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"Test\"}}', NULL, '2025-06-14 08:46:23', '2025-06-14 08:46:23');
INSERT INTO  (, ) VALUES (17, NULL, 'master_biaya_tambahan', 'updated', 'App\\Models\\MasterBiayaTambahan', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"deskripsi\": null, \"updated_at\": \"2025-06-13T01:54:36.000000Z\"}, \"attributes\": {\"deskripsi\": \"test\", \"updated_at\": \"2025-06-14T09:07:34.000000Z\"}}', NULL, '2025-06-14 09:07:34', '2025-06-14 09:07:34');
INSERT INTO  (, ) VALUES (18, NULL, 'master_sparepart', 'updated', 'App\\Models\\Sparepart', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-13T09:22:32.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-14T09:22:56.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-14 09:22:56', '2025-06-14 09:22:56');
INSERT INTO  (, ) VALUES (19, NULL, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-11T22:47:07.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-15T22:59:27.000000Z\"}}', NULL, '2025-06-15 22:59:27', '2025-06-15 22:59:27');
INSERT INTO  (, ) VALUES (20, NULL, 'master_data_lokasi', 'deleted', 'App\\Models\\MasterDataLokasi', 'deleted', 1, 'App\\Models\\User', 1, '{\"old\": {\"id\": 1, \"kode_pos\": \"11470\", \"created_at\": \"2025-06-11T22:47:07.000000Z\", \"created_by\": null, \"deleted_at\": \"2025-06-15T22:59:27.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_kota\": \"Jakarta Barat\", \"lokasi_nama\": \"Head Office Jakarta\", \"lokasi_alamat\": \"Jl Perjuangan\", \"lokasi_initial\": \"HO\"}}', NULL, '2025-06-15 22:59:27', '2025-06-15 22:59:27');
INSERT INTO  (, ) VALUES (21, NULL, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:41:18.000000Z\", \"updated_by\": 1, \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jakarta\"}}', NULL, '2025-06-16 00:41:18', '2025-06-16 00:41:18');
INSERT INTO  (, ) VALUES (22, NULL, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:41:28.000000Z\", \"updated_by\": 1, \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jakarta\"}}', NULL, '2025-06-16 00:41:28', '2025-06-16 00:41:28');
INSERT INTO  (, ) VALUES (23, NULL, 'master_data_lokasi', 'updated', 'App\\Models\\MasterDataLokasi', 'updated', 4, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-15T22:59:27.000000Z\", \"updated_by\": null, \"lokasi_kota\": \"Jakarta Timur\", \"lokasi_negara\": null, \"lokasi_provinsi\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T00:43:02.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Semarang\", \"lokasi_negara\": \"Indonesia\", \"lokasi_provinsi\": \"Jawa Tengah\"}}', NULL, '2025-06-16 00:43:02', '2025-06-16 00:43:02');
INSERT INTO  (, ) VALUES (24, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 7, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 7, \"created_at\": \"2025-06-16T00:52:12.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T00:52:12.000000Z\", \"updated_by\": null, \"kode_satuan\": \"X\", \"nama_satuan\": \"X\"}}', NULL, '2025-06-16 00:52:12', '2025-06-16 00:52:12');
INSERT INTO  (, ) VALUES (25, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:54:18.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": null, \"updated_at\": \"2025-06-16T00:54:18.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:54:18', '2025-06-16 00:54:18');
INSERT INTO  (, ) VALUES (26, NULL, 'master_jenis_unit', 'updated', 'App\\Models\\MasterJenisUnit', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-16T00:54:18.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-16T00:54:23.000000Z\"}}', NULL, '2025-06-16 00:54:23', '2025-06-16 00:54:23');
INSERT INTO  (, ) VALUES (27, NULL, 'master_jenis_unit', 'deleted', 'App\\Models\\MasterJenisUnit', 'deleted', 2, 'App\\Models\\User', 1, '{\"old\": {\"id\": 2, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:54:18.000000Z\", \"deleted_at\": \"2025-06-16T00:54:23.000000Z\", \"deleted_by\": 1, \"keterangan\": null, \"updated_at\": \"2025-06-16T00:54:23.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:54:23', '2025-06-16 00:54:23');
INSERT INTO  (, ) VALUES (28, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 3, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 3, \"nama\": \"X\", \"created_at\": \"2025-06-16T00:55:38.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"X\", \"updated_at\": \"2025-06-16T00:55:38.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 00:55:38', '2025-06-16 00:55:38');
INSERT INTO  (, ) VALUES (29, NULL, 'master_jenis_unit', 'updated', 'App\\Models\\MasterJenisUnit', 'updated', 3, 'App\\Models\\User', 1, '{\"old\": {\"nama\": \"X\", \"keterangan\": \"X\", \"updated_at\": \"2025-06-16T00:55:38.000000Z\"}, \"attributes\": {\"nama\": \"SCNX\", \"keterangan\": \"SCNX\", \"updated_at\": \"2025-06-16T00:55:52.000000Z\"}}', NULL, '2025-06-16 00:55:52', '2025-06-16 00:55:52');
INSERT INTO  (, ) VALUES (30, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 4, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 4, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO\", \"created_at\": \"2025-06-16T01:00:53.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:00:53.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 3, \"serial_number\": \"123123\"}}', NULL, '2025-06-16 01:00:53', '2025-06-16 01:00:53');
INSERT INTO  (, ) VALUES (31, NULL, 'master_unit', 'updated', 'App\\Models\\MasterUnit', 'updated', 4, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-16T01:00:53.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-16T01:01:00.000000Z\"}}', NULL, '2025-06-16 01:01:00', '2025-06-16 01:01:00');
INSERT INTO  (, ) VALUES (32, NULL, 'master_unit', 'deleted', 'App\\Models\\MasterUnit', 'deleted', 4, 'App\\Models\\User', 1, '{\"old\": {\"id\": 4, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO\", \"created_at\": \"2025-06-16T01:00:53.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-16T01:01:00.000000Z\", \"deleted_by\": 1, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:01:00.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 3, \"serial_number\": \"123123\"}}', NULL, '2025-06-16 01:01:00', '2025-06-16 01:01:00');
INSERT INTO  (, ) VALUES (33, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 5, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 5, \"kode_unit\": \"WHO1\", \"nama_unit\": \"WHO1\", \"created_at\": \"2025-06-16T01:03:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"BLD\", \"updated_at\": \"2025-06-16T01:03:56.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"weqewqe\"}}', NULL, '2025-06-16 01:03:56', '2025-06-16 01:03:56');
INSERT INTO  (, ) VALUES (34, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"deskripsi\": \"qweqwewe\", \"created_at\": \"2025-06-16T01:05:26.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"XXX\", \"updated_at\": \"2025-06-16T01:05:26.000000Z\", \"updated_by\": null}}', NULL, '2025-06-16 01:05:26', '2025-06-16 01:05:26');
INSERT INTO  (, ) VALUES (35, NULL, 'master_merek', 'updated', 'App\\Models\\MasterMerek', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-12T23:08:04.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:22:34.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:22:34', '2025-06-16 01:22:34');
INSERT INTO  (, ) VALUES (36, NULL, 'master_satuan', 'updated', 'App\\Models\\MasterSatuan', 'updated', 7, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T00:52:12.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:22:48.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:22:48', '2025-06-16 01:22:48');
INSERT INTO  (, ) VALUES (37, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"nama\": \"A10\", \"created_at\": \"2025-06-16T01:25:26.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T01:25:26.000000Z\", \"updated_by\": null, \"description\": null}}', NULL, '2025-06-16 01:25:26', '2025-06-16 01:25:26');
INSERT INTO  (, ) VALUES (38, NULL, 'master_biaya_tambahan', 'updated', 'App\\Models\\MasterBiayaTambahan', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T01:05:26.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:29:20.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:29:20', '2025-06-16 01:29:20');
INSERT INTO  (, ) VALUES (39, NULL, 'master_kelompok', 'updated', 'App\\Models\\MasterKelompok', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-13T09:22:01.000000Z\", \"updated_by\": null}, \"attributes\": {\"updated_at\": \"2025-06-16T01:30:58.000000Z\", \"updated_by\": 1}}', NULL, '2025-06-16 01:30:58', '2025-06-16 01:30:58');
INSERT INTO  (, ) VALUES (40, NULL, 'master_kelompok', 'updated', 'App\\Models\\MasterKelompok', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"updated_at\": \"2025-06-16T01:30:58.000000Z\", \"kode_kelompok\": \"KEL1\"}, \"attributes\": {\"updated_at\": \"2025-06-16T01:31:17.000000Z\", \"kode_kelompok\": \"KEL2\"}}', NULL, '2025-06-16 01:31:17', '2025-06-16 01:31:17');
INSERT INTO  (, ) VALUES (41, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"id\": 2, \"deskripsi\": \"KEL1\", \"created_at\": \"2025-06-16T01:31:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-16T01:31:22.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"KEL1\", \"nama_kelompok\": \"KEL1\"}}', NULL, '2025-06-16 01:31:22', '2025-06-16 01:31:22');
INSERT INTO  (, ) VALUES (42, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"keperluan\": \"Testing\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-06-22T23:02:36.000000Z\", \"requested_by\": \"Super Admin\", \"periode_bulan\": \"Jan 2025\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-22T00:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-22 23:02:36', '2025-06-22 23:02:36');
INSERT INTO  (, ) VALUES (43, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 1, \"jumlah_permintaan\": 1}}', NULL, '2025-06-22 23:02:36', '2025-06-22 23:02:36');
INSERT INTO  (, ) VALUES (44, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 1, \"jumlah_permintaan\": 1}}', NULL, '2025-06-23 00:05:45', '2025-06-23 00:05:45');
INSERT INTO  (, ) VALUES (45, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 3, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 1, \"jumlah_permintaan\": 1}}', NULL, '2025-06-23 00:14:55', '2025-06-23 00:14:55');
INSERT INTO  (, ) VALUES (46, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"approved_at\": null, \"approved_by\": null, \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"approved_at\": \"2025-06-23T00:31:35.000000Z\", \"approved_by\": \"Admin\", \"acknowledged_at\": \"2025-06-23T00:31:35.000000Z\", \"acknowledged_by\": \"Admin\"}}', NULL, '2025-06-23 00:31:35', '2025-06-23 00:31:35');
INSERT INTO  (, ) VALUES (47, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 4, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 1, \"jumlah_permintaan\": 1}}', NULL, '2025-06-23 00:31:35', '2025-06-23 00:31:35');
INSERT INTO  (, ) VALUES (48, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 2, 'App\\Models\\User', 1, '{\"attributes\": {\"keperluan\": \"test\", \"approved_at\": \"2025-06-23T00:53:57.000000Z\", \"approved_by\": \"Admin\", \"requested_at\": \"2025-06-23T00:53:57.000000Z\", \"requested_by\": \"Super Admin\", \"periode_bulan\": \"Jan 2025\", \"acknowledged_at\": \"2025-06-23T00:53:57.000000Z\", \"acknowledged_by\": \"Admin\", \"tanggal_periode\": \"2025-06-23T00:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-ADG/25\"}}', NULL, '2025-06-23 00:53:57', '2025-06-23 00:53:57');
INSERT INTO  (, ) VALUES (49, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 5, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 2, \"jumlah_permintaan\": 1}}', NULL, '2025-06-23 00:53:57', '2025-06-23 00:53:57');
INSERT INTO  (, ) VALUES (50, NULL, 'default', 'created', 'App\\Models\\OrderList', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-ADG/25\", \"unit_code\": \"WHO\", \"unit_name\": \"WORKSHOP HO\", \"keterangan\": \"Test Order List\", \"masa_aktif\": \"2025-07-25T00:00:00.000000Z\", \"tanggal_ol\": \"2025-06-25T00:00:00.000000Z\", \"serial_number\": \"213123\", \"cancelled_reason\": null}}', NULL, '2025-06-25 04:29:48', '2025-06-25 04:29:48');
INSERT INTO  (, ) VALUES (51, NULL, 'default', 'created', 'App\\Models\\OrderListDetail', 'created', 1, 'App\\Models\\User', 1, '{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"Spr1\", \"keterangan\": \"Test Order\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sparepart_id\": 1, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}', NULL, '2025-06-25 04:29:48', '2025-06-25 04:29:48');
INSERT INTO  (, ) VALUES (52, NULL, 'default', 'created', 'App\\Models\\OrderList', 'created', 2, NULL, NULL, '{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-ADG/24\", \"unit_code\": \"TEST001\", \"unit_name\": \"Test Unit\", \"keterangan\": null, \"masa_aktif\": \"2025-07-25T00:00:00.000000Z\", \"tanggal_ol\": \"2025-06-25T00:00:00.000000Z\", \"serial_number\": \"SN001\", \"cancelled_reason\": null}}', NULL, '2025-06-25 04:31:41', '2025-06-25 04:31:41');
INSERT INTO  (, ) VALUES (53, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"keperluan\": \"test\", \"unit_code\": null}, \"attributes\": {\"keperluan\": \"Permintaan barang untuk unit WORKSHOP HO (WHO)\", \"unit_code\": \"WHO\"}}', NULL, '2025-06-26 08:34:44', '2025-06-26 08:34:44');
INSERT INTO  (, ) VALUES (54, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 6, 'App\\Models\\User', 1, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Spr1\", \"keterangan\": \"test\", \"nama_merek\": \"Bolde\", \"nomor_part\": \"1234567\", \"sisa_barang\": 0, \"sparepart_id\": 1, \"permohonan_id\": 2, \"jumlah_permintaan\": 1}}', NULL, '2025-06-26 08:34:44', '2025-06-26 08:34:44');
INSERT INTO  (, ) VALUES (55, NULL, 'master_data_lokasi', 'created', 'App\\Models\\MasterDataLokasi', 'created', 13, NULL, NULL, '{\"attributes\": {\"id\": 13, \"kode_pos\": \"12190\", \"created_at\": \"2025-06-28T16:28:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:28:22.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Jakarta\", \"lokasi_nama\": \"Gudang Utama Jakarta\", \"lokasi_alamat\": \"Jl. Sudirman No. 123, Jakarta Pusat\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"GUJ\", \"lokasi_provinsi\": \"DKI Jakarta\"}}', NULL, '2025-06-28 23:28:22', '2025-06-28 23:28:22');
INSERT INTO  (, ) VALUES (56, NULL, 'master_data_lokasi', 'created', 'App\\Models\\MasterDataLokasi', 'created', 14, NULL, NULL, '{\"attributes\": {\"id\": 14, \"kode_pos\": \"60111\", \"created_at\": \"2025-06-28T16:28:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:28:22.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Surabaya\", \"lokasi_nama\": \"Gudang Surabaya\", \"lokasi_alamat\": \"Jl. Ahmad Yani No. 45, Surabaya\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"GSB\", \"lokasi_provinsi\": \"Jawa Timur\"}}', NULL, '2025-06-28 23:28:22', '2025-06-28 23:28:22');
INSERT INTO  (, ) VALUES (57, NULL, 'master_data_lokasi', 'created', 'App\\Models\\MasterDataLokasi', 'created', 15, NULL, NULL, '{\"attributes\": {\"id\": 15, \"kode_pos\": \"40111\", \"created_at\": \"2025-06-28T16:28:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:28:22.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Bandung\", \"lokasi_nama\": \"Gudang Bandung\", \"lokasi_alamat\": \"Jl. Asia Afrika No. 67, Bandung\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"GBD\", \"lokasi_provinsi\": \"Jawa Barat\"}}', NULL, '2025-06-28 23:28:22', '2025-06-28 23:28:22');
INSERT INTO  (, ) VALUES (58, NULL, 'master_data_lokasi', 'created', 'App\\Models\\MasterDataLokasi', 'created', 16, NULL, NULL, '{\"attributes\": {\"id\": 16, \"kode_pos\": \"20111\", \"created_at\": \"2025-06-28T16:28:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:28:22.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Medan\", \"lokasi_nama\": \"Gudang Medan\", \"lokasi_alamat\": \"Jl. Gatot Subroto No. 89, Medan\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"GMD\", \"lokasi_provinsi\": \"Sumatera Utara\"}}', NULL, '2025-06-28 23:28:22', '2025-06-28 23:28:22');
INSERT INTO  (, ) VALUES (59, NULL, 'master_data_lokasi', 'created', 'App\\Models\\MasterDataLokasi', 'created', 17, NULL, NULL, '{\"attributes\": {\"id\": 17, \"kode_pos\": \"90111\", \"created_at\": \"2025-06-28T16:28:22.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:28:22.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Makassar\", \"lokasi_nama\": \"Gudang Makassar\", \"lokasi_alamat\": \"Jl. Pengayoman No. 12, Makassar\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"GMK\", \"lokasi_provinsi\": \"Sulawesi Selatan\"}}', NULL, '2025-06-28 23:28:22', '2025-06-28 23:28:22');
INSERT INTO  (, ) VALUES (60, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 1, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 11, \"lokasi_id\": 1, \"max_stock\": 55, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (61, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 2, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 6, \"lokasi_id\": 2, \"max_stock\": 134, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (62, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 3, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 14, \"lokasi_id\": 3, \"max_stock\": 199, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (63, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 4, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 18, \"lokasi_id\": 4, \"max_stock\": 53, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (64, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 5, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 98, \"lokasi_id\": 5, \"max_stock\": 114, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (65, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 6, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 20, \"lokasi_id\": 6, \"max_stock\": 99, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (66, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 7, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 19, \"lokasi_id\": 7, \"max_stock\": 198, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (67, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 8, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 77, \"lokasi_id\": 8, \"max_stock\": 127, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (68, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 9, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 71, \"lokasi_id\": 9, \"max_stock\": 80, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (69, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 10, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 43, \"lokasi_id\": 10, \"max_stock\": 98, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (70, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 11, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 85, \"lokasi_id\": 11, \"max_stock\": 198, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (71, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 12, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 32, \"lokasi_id\": 12, \"max_stock\": 199, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (72, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 13, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 96, \"lokasi_id\": 13, \"max_stock\": 89, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (73, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 14, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 69, \"lokasi_id\": 14, \"max_stock\": 180, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (74, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 15, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 33, \"lokasi_id\": 15, \"max_stock\": 181, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (75, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 16, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 19, \"lokasi_id\": 16, \"max_stock\": 159, \"min_stock\": 20, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (76, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 17, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 53, \"lokasi_id\": 17, \"max_stock\": 101, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Spr1 at \", \"sparepart_id\": 1}}', NULL, '2025-06-28 23:36:37', '2025-06-28 23:36:37');
INSERT INTO  (, ) VALUES (77, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 8, NULL, NULL, '{\"attributes\": {\"id\": 8, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_satuan\": \"BOX\", \"nama_satuan\": \"Box\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (78, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 9, NULL, NULL, '{\"attributes\": {\"id\": 9, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_satuan\": \"M\", \"nama_satuan\": \"Meter\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (79, NULL, 'master_satuan', 'created', 'App\\Models\\MasterSatuan', 'created', 10, NULL, NULL, '{\"attributes\": {\"id\": 10, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_satuan\": \"LTR\", \"nama_satuan\": \"Liter\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (80, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"kode_unit\": \"EXCA-001\", \"nama_unit\": \"Excavator Komatsu PC200\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"SN001\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (81, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"kode_unit\": \"EXCA-002\", \"nama_unit\": \"Excavator Komatsu PC300\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 1, \"serial_number\": \"SN002\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (82, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 8, NULL, NULL, '{\"attributes\": {\"id\": 8, \"kode_unit\": \"DOZER-001\", \"nama_unit\": \"Bulldozer D85\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"CAT\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 2, \"serial_number\": \"SN003\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (83, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 9, NULL, NULL, '{\"attributes\": {\"id\": 9, \"kode_unit\": \"LOADER-001\", \"nama_unit\": \"Wheel Loader WA500\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 3, \"serial_number\": \"SN004\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (84, NULL, 'master_unit', 'created', 'App\\Models\\MasterUnit', 'created', 10, NULL, NULL, '{\"attributes\": {\"id\": 10, \"kode_unit\": \"TRUCK-001\", \"nama_unit\": \"Dump Truck HD785\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 4, \"serial_number\": \"SN005\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (85, NULL, 'master_merek', 'created', 'App\\Models\\MasterMerek', 'created', 2, NULL, NULL, '{\"attributes\": {\"id\": 2, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"nama_merek\": \"Komatsu\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (86, NULL, 'master_merek', 'created', 'App\\Models\\MasterMerek', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"Caterpillar\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (87, NULL, 'master_merek', 'created', 'App\\Models\\MasterMerek', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"HIT\", \"nama_merek\": \"Hitachi\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (88, NULL, 'master_merek', 'created', 'App\\Models\\MasterMerek', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"VOL\", \"nama_merek\": \"Volvo\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (89, NULL, 'master_merek', 'created', 'App\\Models\\MasterMerek', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"LIE\", \"nama_merek\": \"Liebherr\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (90, NULL, 'master_jenis_barang', 'created', 'App\\Models\\MasterJenisBarang', 'created', 2, NULL, NULL, '{\"attributes\": {\"id\": 2, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"Sparepart\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (91, NULL, 'master_jenis_barang', 'created', 'App\\Models\\MasterJenisBarang', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"Oli & Pelumas\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (92, NULL, 'master_jenis_barang', 'created', 'App\\Models\\MasterJenisBarang', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"Ban\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (93, NULL, 'master_jenis_barang', 'created', 'App\\Models\\MasterJenisBarang', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"Tools\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (94, NULL, 'master_jenis_barang', 'created', 'App\\Models\\MasterJenisBarang', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"Consumable\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (95, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"nama\": \"Gudang Utama\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang utama\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (96, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"nama\": \"Gudang Sparepart\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang sparepart\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (97, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"nama\": \"Gudang Oli\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang oli\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (98, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"nama\": \"Gudang Tools\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang tools\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (99, NULL, 'master_posisi_barang', 'created', 'App\\Models\\MasterPosisiBarang', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"nama\": \"Gudang Ban\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang ban\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (100, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"kota\": null, \"email\": \"info@komatsu.co.id\", \"alamat\": \"Jl. Raya Bekasi Km. 25, Bekasi\", \"negara\": null, \"telepon\": \"021-1234567\", \"kode_pos\": null, \"propinsi\": null, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kontak_person\": \"Budi Santoso\", \"nama_supplier\": \"PT Komatsu Indonesia\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (101, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"kota\": null, \"email\": \"info@cat.com\", \"alamat\": \"Jl. Gatot Subroto Kav. 18, Jakarta\", \"negara\": null, \"telepon\": \"021-2345678\", \"kode_pos\": null, \"propinsi\": null, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kontak_person\": \"Siti Rahma\", \"nama_supplier\": \"PT Caterpillar Indonesia\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (102, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"kota\": null, \"email\": \"info@hitachi.com\", \"alamat\": \"Jl. Sudirman Kav. 52, Jakarta\", \"negara\": null, \"telepon\": \"021-3456789\", \"kode_pos\": null, \"propinsi\": null, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kontak_person\": \"Ahmad Rizki\", \"nama_supplier\": \"PT Hitachi Construction Machinery\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (103, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"kota\": null, \"email\": \"info@volvo.com\", \"alamat\": \"Jl. Thamrin No. 10, Jakarta\", \"negara\": null, \"telepon\": \"021-4567890\", \"kode_pos\": null, \"propinsi\": null, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kontak_person\": \"Dewi Sartika\", \"nama_supplier\": \"PT Volvo Indonesia\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (104, NULL, 'master_supplier', 'created', 'App\\Models\\MasterSupplier', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"kota\": null, \"email\": \"info@liebherr.com\", \"alamat\": \"Jl. Asia Afrika No. 100, Bandung\", \"negara\": null, \"telepon\": \"022-5678901\", \"kode_pos\": null, \"propinsi\": null, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kontak_person\": \"Rudi Hermawan\", \"nama_supplier\": \"PT Liebherr Indonesia\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (105, NULL, 'master_status_order_list', 'created', 'App\\Models\\MasterStatusOrderList', 'created', 2, NULL, NULL, '{\"attributes\": {\"id\": 2, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Status draft\", \"status_name\": \"Draft\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (106, NULL, 'master_status_order_list', 'created', 'App\\Models\\MasterStatusOrderList', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Status submitted\", \"status_name\": \"Submitted\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (107, NULL, 'master_status_order_list', 'created', 'App\\Models\\MasterStatusOrderList', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Status processed to PO\", \"status_name\": \"Processed to PO\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (108, NULL, 'master_status_order_list', 'created', 'App\\Models\\MasterStatusOrderList', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Status outstanding PO\", \"status_name\": \"Outstanding PO\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (109, NULL, 'master_status_order_list', 'created', 'App\\Models\\MasterStatusOrderList', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"description\": \"Status closed\", \"status_name\": \"Closed\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (110, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"nama\": \"Excavator\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit excavator\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (111, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"nama\": \"Bulldozer\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit bulldozer\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (112, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"nama\": \"Wheel Loader\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit wheel loader\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (113, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"nama\": \"Dump Truck\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit dump truck\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (114, NULL, 'master_jenis_unit', 'created', 'App\\Models\\MasterJenisUnit', 'created', 8, NULL, NULL, '{\"attributes\": {\"id\": 8, \"nama\": \"Crane\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit crane\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (115, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"deskripsi\": \"Biaya pengiriman\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"Ongkos Kirim\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (116, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"deskripsi\": \"Biaya packing\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"Biaya Packing\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (117, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"deskripsi\": \"Biaya asuransi\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"Asuransi\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (118, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"deskripsi\": \"Biaya bea cukai\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"Bea Cukai\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (119, NULL, 'master_biaya_tambahan', 'created', 'App\\Models\\MasterBiayaTambahan', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"deskripsi\": \"Biaya lainnya\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"Biaya Lainnya\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (120, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"deskripsi\": \"Kelompok engine parts\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"ENGINE\", \"nama_kelompok\": \"Engine Parts\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (121, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"deskripsi\": \"Kelompok undercarriage\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"UNDER\", \"nama_kelompok\": \"Undercarriage\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (122, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"deskripsi\": \"Kelompok hydraulic\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"HYDRA\", \"nama_kelompok\": \"Hydraulic\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (123, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"deskripsi\": \"Kelompok electrical\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"ELECT\", \"nama_kelompok\": \"Electrical\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (124, NULL, 'master_kelompok', 'created', 'App\\Models\\MasterKelompok', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"deskripsi\": \"Kelompok body parts\", \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"BODY\", \"nama_kelompok\": \"Body Parts\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (125, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 2, NULL, NULL, '{\"attributes\": {\"id\": 2, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 1, \"nama_part\": \"Oil Filter - Head Office Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-HO\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Head Office Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (126, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 3, NULL, NULL, '{\"attributes\": {\"id\": 3, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 1, \"nama_part\": \"Air Filter - Head Office Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-HO\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Head Office Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (127, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 4, NULL, NULL, '{\"attributes\": {\"id\": 4, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 1, \"nama_part\": \"Hydraulic Hose - Head Office Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-HO\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Head Office Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (128, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 5, NULL, NULL, '{\"attributes\": {\"id\": 5, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 1, \"nama_part\": \"Track Pad - Head Office Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-HO\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Head Office Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (129, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 6, NULL, NULL, '{\"attributes\": {\"id\": 6, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 1, \"nama_part\": \"Battery - Head Office Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-HO\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Head Office Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (130, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 7, NULL, NULL, '{\"attributes\": {\"id\": 7, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 13, \"nama_part\": \"Oil Filter - Gudang Utama Jakarta\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-GUJ\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Gudang Utama Jakarta\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (131, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 8, NULL, NULL, '{\"attributes\": {\"id\": 8, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 13, \"nama_part\": \"Air Filter - Gudang Utama Jakarta\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-GUJ\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Gudang Utama Jakarta\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (132, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 9, NULL, NULL, '{\"attributes\": {\"id\": 9, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 13, \"nama_part\": \"Hydraulic Hose - Gudang Utama Jakarta\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-GUJ\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Utama Jakarta\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (133, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 10, NULL, NULL, '{\"attributes\": {\"id\": 10, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 13, \"nama_part\": \"Track Pad - Gudang Utama Jakarta\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-GUJ\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Gudang Utama Jakarta\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (134, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 11, NULL, NULL, '{\"attributes\": {\"id\": 11, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 13, \"nama_part\": \"Battery - Gudang Utama Jakarta\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-GUJ\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Gudang Utama Jakarta\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (135, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 12, NULL, NULL, '{\"attributes\": {\"id\": 12, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 14, \"nama_part\": \"Oil Filter - Gudang Surabaya\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-GSB\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Gudang Surabaya\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (136, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 13, NULL, NULL, '{\"attributes\": {\"id\": 13, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 14, \"nama_part\": \"Air Filter - Gudang Surabaya\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-GSB\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Gudang Surabaya\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (137, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 14, NULL, NULL, '{\"attributes\": {\"id\": 14, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 14, \"nama_part\": \"Hydraulic Hose - Gudang Surabaya\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-GSB\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Surabaya\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (138, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 15, NULL, NULL, '{\"attributes\": {\"id\": 15, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 14, \"nama_part\": \"Track Pad - Gudang Surabaya\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-GSB\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Gudang Surabaya\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (139, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 16, NULL, NULL, '{\"attributes\": {\"id\": 16, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 14, \"nama_part\": \"Battery - Gudang Surabaya\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-GSB\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Gudang Surabaya\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (140, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 17, NULL, NULL, '{\"attributes\": {\"id\": 17, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 15, \"nama_part\": \"Oil Filter - Gudang Bandung\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-GBD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Gudang Bandung\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (141, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 18, NULL, NULL, '{\"attributes\": {\"id\": 18, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 15, \"nama_part\": \"Air Filter - Gudang Bandung\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-GBD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Gudang Bandung\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (142, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 19, NULL, NULL, '{\"attributes\": {\"id\": 19, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 15, \"nama_part\": \"Hydraulic Hose - Gudang Bandung\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-GBD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Bandung\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (143, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 20, NULL, NULL, '{\"attributes\": {\"id\": 20, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 15, \"nama_part\": \"Track Pad - Gudang Bandung\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-GBD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Gudang Bandung\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (144, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 21, NULL, NULL, '{\"attributes\": {\"id\": 21, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 15, \"nama_part\": \"Battery - Gudang Bandung\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-GBD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Gudang Bandung\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (145, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 22, NULL, NULL, '{\"attributes\": {\"id\": 22, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 16, \"nama_part\": \"Oil Filter - Gudang Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-GMD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Gudang Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (146, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 23, NULL, NULL, '{\"attributes\": {\"id\": 23, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 16, \"nama_part\": \"Air Filter - Gudang Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-GMD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Gudang Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (147, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 24, NULL, NULL, '{\"attributes\": {\"id\": 24, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 16, \"nama_part\": \"Hydraulic Hose - Gudang Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-GMD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (148, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 25, NULL, NULL, '{\"attributes\": {\"id\": 25, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 16, \"nama_part\": \"Track Pad - Gudang Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-GMD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Gudang Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (149, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 26, NULL, NULL, '{\"attributes\": {\"id\": 26, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 16, \"nama_part\": \"Battery - Gudang Medan\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-GMD\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Gudang Medan\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (150, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 27, NULL, NULL, '{\"attributes\": {\"id\": 27, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 17, \"nama_part\": \"Oil Filter - Gudang Makassar\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-GMK\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Oil filter untuk engine untuk lokasi Gudang Makassar\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (151, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 28, NULL, NULL, '{\"attributes\": {\"id\": 28, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 17, \"nama_part\": \"Air Filter - Gudang Makassar\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-GMK\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk engine untuk lokasi Gudang Makassar\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (152, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 29, NULL, NULL, '{\"attributes\": {\"id\": 29, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 17, \"nama_part\": \"Hydraulic Hose - Gudang Makassar\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-GMK\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 20, \"ukuran_sparepart\": \"3/8 inch\", \"description_sparepart\": \"Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Makassar\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (153, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 30, NULL, NULL, '{\"attributes\": {\"id\": 30, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 17, \"nama_part\": \"Track Pad - Gudang Makassar\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-GMK\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Track pad untuk undercarriage untuk lokasi Gudang Makassar\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (154, NULL, 'master_sparepart', 'created', 'App\\Models\\Sparepart', 'created', 31, NULL, NULL, '{\"attributes\": {\"id\": 31, \"jenis_id\": 1, \"merek_id\": 1, \"lokasi_id\": 17, \"nama_part\": \"Battery - Gudang Makassar\", \"satuan_id\": 1, \"created_at\": \"2025-06-28T16:36:43.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-GMK\", \"updated_at\": \"2025-06-28T16:36:43.000000Z\", \"updated_by\": null, \"kelompok_id\": 1, \"supplier_id\": 1, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"12V 100Ah\", \"description_sparepart\": \"Battery untuk sistem elektrikal untuk lokasi Gudang Makassar\"}}', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43');
INSERT INTO  (, ) VALUES (155, NULL, 'master_posisi_barang', 'updated', 'App\\Models\\MasterPosisiBarang', 'updated', 2, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-15T18:25:26.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-28T16:39:59.000000Z\"}}', NULL, '2025-06-28 23:39:59', '2025-06-28 23:39:59');
INSERT INTO  (, ) VALUES (156, NULL, 'master_posisi_barang', 'deleted', 'App\\Models\\MasterPosisiBarang', 'deleted', 2, 'App\\Models\\User', 1, '{\"old\": {\"id\": 2, \"nama\": \"A10\", \"created_at\": \"2025-06-15T18:25:26.000000Z\", \"created_by\": 1, \"deleted_at\": \"2025-06-28T16:39:59.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-28T16:39:59.000000Z\", \"updated_by\": null, \"description\": null}}', NULL, '2025-06-28 23:39:59', '2025-06-28 23:39:59');
INSERT INTO  (, ) VALUES (157, NULL, 'master_posisi_barang', 'updated', 'App\\Models\\MasterPosisiBarang', 'updated', 1, 'App\\Models\\User', 1, '{\"old\": {\"deleted_by\": null, \"updated_at\": \"2025-06-11T18:05:26.000000Z\"}, \"attributes\": {\"deleted_by\": 1, \"updated_at\": \"2025-06-28T16:40:06.000000Z\"}}', NULL, '2025-06-28 23:40:06', '2025-06-28 23:40:06');
INSERT INTO  (, ) VALUES (158, NULL, 'master_posisi_barang', 'deleted', 'App\\Models\\MasterPosisiBarang', 'deleted', 1, 'App\\Models\\User', 1, '{\"old\": {\"id\": 1, \"nama\": \"A10\", \"created_at\": \"2025-06-11T17:33:07.000000Z\", \"created_by\": null, \"deleted_at\": \"2025-06-28T16:40:06.000000Z\", \"deleted_by\": 1, \"updated_at\": \"2025-06-28T16:40:06.000000Z\", \"updated_by\": 1, \"description\": \"Rak Nomor A10\"}}', NULL, '2025-06-28 23:40:06', '2025-06-28 23:40:06');
INSERT INTO  (, ) VALUES (159, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 1, NULL, NULL, '{\"attributes\": {\"level\": 5, \"deskripsi\": \"Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan\", \"is_active\": true, \"kode_jabatan\": \"DIR\", \"nama_jabatan\": \"Direktur\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (160, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 2, NULL, NULL, '{\"attributes\": {\"level\": 4, \"deskripsi\": \"Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu\", \"is_active\": true, \"kode_jabatan\": \"MGR\", \"nama_jabatan\": \"Manager\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (161, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 3, NULL, NULL, '{\"attributes\": {\"level\": 3, \"deskripsi\": \"Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian\", \"is_active\": true, \"kode_jabatan\": \"SPV\", \"nama_jabatan\": \"Supervisor\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (162, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 4, NULL, NULL, '{\"attributes\": {\"level\": 2, \"deskripsi\": \"Administrator, bertanggung jawab atas administrasi dan data entry\", \"is_active\": true, \"kode_jabatan\": \"ADM\", \"nama_jabatan\": \"Admin\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (163, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 5, NULL, NULL, '{\"attributes\": {\"level\": 1, \"deskripsi\": \"Staff, bertanggung jawab atas tugas operasional sesuai bidangnya\", \"is_active\": true, \"kode_jabatan\": \"STF\", \"nama_jabatan\": \"Staff\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (164, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 6, NULL, NULL, '{\"attributes\": {\"level\": 1, \"deskripsi\": \"Operator, bertanggung jawab atas operasi mesin dan peralatan\", \"is_active\": true, \"kode_jabatan\": \"OPR\", \"nama_jabatan\": \"Operator\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (165, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 7, NULL, NULL, '{\"attributes\": {\"level\": 2, \"deskripsi\": \"Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan\", \"is_active\": true, \"kode_jabatan\": \"TKN\", \"nama_jabatan\": \"Teknisi\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (166, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 8, NULL, NULL, '{\"attributes\": {\"level\": 1, \"deskripsi\": \"Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory\", \"is_active\": true, \"kode_jabatan\": \"WHR\", \"nama_jabatan\": \"Warehouse\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (167, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 9, NULL, NULL, '{\"attributes\": {\"level\": 2, \"deskripsi\": \"Staff purchasing, bertanggung jawab atas pembelian dan procurement\", \"is_active\": true, \"kode_jabatan\": \"PUR\", \"nama_jabatan\": \"Purchasing\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (168, NULL, 'default', 'created', 'App\\Models\\MasterJabatan', 'created', 10, NULL, NULL, '{\"attributes\": {\"level\": 2, \"deskripsi\": \"Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan\", \"is_active\": true, \"kode_jabatan\": \"ACC\", \"nama_jabatan\": \"Accounting\"}}', NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48');
INSERT INTO  (, ) VALUES (169, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 18, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 25, \"lokasi_id\": 13, \"max_stock\": 141, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Oil Filter - Head Office Medan at \", \"sparepart_id\": 2}}', NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12');
INSERT INTO  (, ) VALUES (170, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 19, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 66, \"lokasi_id\": 14, \"max_stock\": 50, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Oil Filter - Head Office Medan at \", \"sparepart_id\": 2}}', NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12');
INSERT INTO  (, ) VALUES (171, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 20, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 89, \"lokasi_id\": 15, \"max_stock\": 70, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Oil Filter - Head Office Medan at \", \"sparepart_id\": 2}}', NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12');
INSERT INTO  (, ) VALUES (172, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 21, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 40, \"lokasi_id\": 16, \"max_stock\": 146, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Oil Filter - Head Office Medan at \", \"sparepart_id\": 2}}', NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12');
INSERT INTO  (, ) VALUES (173, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 22, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 10, \"lokasi_id\": 17, \"max_stock\": 109, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Oil Filter - Head Office Medan at \", \"sparepart_id\": 2}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (174, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 23, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 48, \"lokasi_id\": 13, \"max_stock\": 150, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Air Filter - Head Office Medan at \", \"sparepart_id\": 3}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (175, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 24, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 14, \"max_stock\": 183, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Air Filter - Head Office Medan at \", \"sparepart_id\": 3}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (176, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 25, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 92, \"lokasi_id\": 15, \"max_stock\": 71, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Air Filter - Head Office Medan at \", \"sparepart_id\": 3}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (177, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 26, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 47, \"lokasi_id\": 16, \"max_stock\": 198, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Air Filter - Head Office Medan at \", \"sparepart_id\": 3}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (178, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 27, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 73, \"lokasi_id\": 17, \"max_stock\": 190, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Air Filter - Head Office Medan at \", \"sparepart_id\": 3}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (179, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 28, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 67, \"lokasi_id\": 13, \"max_stock\": 130, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Hydraulic Hose - Head Office Medan at \", \"sparepart_id\": 4}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (180, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 29, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 44, \"lokasi_id\": 14, \"max_stock\": 141, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Hydraulic Hose - Head Office Medan at \", \"sparepart_id\": 4}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (181, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 30, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 31, \"lokasi_id\": 15, \"max_stock\": 89, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Hydraulic Hose - Head Office Medan at \", \"sparepart_id\": 4}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (182, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 31, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 71, \"lokasi_id\": 16, \"max_stock\": 120, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Hydraulic Hose - Head Office Medan at \", \"sparepart_id\": 4}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (183, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 32, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 71, \"lokasi_id\": 17, \"max_stock\": 149, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Hydraulic Hose - Head Office Medan at \", \"sparepart_id\": 4}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (184, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 33, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 15, \"lokasi_id\": 13, \"max_stock\": 139, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Track Pad - Head Office Medan at \", \"sparepart_id\": 5}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (185, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 34, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 18, \"lokasi_id\": 14, \"max_stock\": 145, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Track Pad - Head Office Medan at \", \"sparepart_id\": 5}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (186, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 35, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 84, \"lokasi_id\": 15, \"max_stock\": 173, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Track Pad - Head Office Medan at \", \"sparepart_id\": 5}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (187, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 36, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 100, \"lokasi_id\": 16, \"max_stock\": 62, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Track Pad - Head Office Medan at \", \"sparepart_id\": 5}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (188, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 37, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 64, \"lokasi_id\": 17, \"max_stock\": 185, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Track Pad - Head Office Medan at \", \"sparepart_id\": 5}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (189, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 38, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 47, \"lokasi_id\": 13, \"max_stock\": 152, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Battery - Head Office Medan at \", \"sparepart_id\": 6}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (190, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 39, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 86, \"lokasi_id\": 14, \"max_stock\": 161, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Battery - Head Office Medan at \", \"sparepart_id\": 6}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (191, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 40, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 49, \"lokasi_id\": 15, \"max_stock\": 195, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Battery - Head Office Medan at \", \"sparepart_id\": 6}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (192, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 41, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 85, \"lokasi_id\": 16, \"max_stock\": 125, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Battery - Head Office Medan at \", \"sparepart_id\": 6}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (193, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 42, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 10, \"lokasi_id\": 17, \"max_stock\": 54, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Battery - Head Office Medan at \", \"sparepart_id\": 6}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (194, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 43, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 15, \"lokasi_id\": 13, \"max_stock\": 75, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 7}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (195, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 44, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 9, \"lokasi_id\": 14, \"max_stock\": 109, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 7}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (196, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 45, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 16, \"lokasi_id\": 15, \"max_stock\": 56, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 7}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (197, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 46, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 75, \"lokasi_id\": 16, \"max_stock\": 200, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 7}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (198, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 47, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 65, \"lokasi_id\": 17, \"max_stock\": 174, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 7}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (199, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 48, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 16, \"lokasi_id\": 13, \"max_stock\": 187, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Air Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 8}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (200, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 49, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 44, \"lokasi_id\": 14, \"max_stock\": 142, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Air Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 8}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (201, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 50, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 68, \"lokasi_id\": 15, \"max_stock\": 138, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Air Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 8}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (202, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 51, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 11, \"lokasi_id\": 16, \"max_stock\": 171, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Air Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 8}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (203, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 52, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 61, \"lokasi_id\": 17, \"max_stock\": 166, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Air Filter - Gudang Utama Jakarta at \", \"sparepart_id\": 8}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (204, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 53, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 12, \"lokasi_id\": 13, \"max_stock\": 139, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at \", \"sparepart_id\": 9}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (205, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 54, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 84, \"lokasi_id\": 14, \"max_stock\": 153, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at \", \"sparepart_id\": 9}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (206, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 55, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 8, \"lokasi_id\": 15, \"max_stock\": 59, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at \", \"sparepart_id\": 9}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (207, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 56, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 68, \"lokasi_id\": 16, \"max_stock\": 149, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at \", \"sparepart_id\": 9}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (208, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 57, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 37, \"lokasi_id\": 17, \"max_stock\": 106, \"min_stock\": 12, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at \", \"sparepart_id\": 9}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (209, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 58, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 7, \"lokasi_id\": 13, \"max_stock\": 127, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Track Pad - Gudang Utama Jakarta at \", \"sparepart_id\": 10}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (210, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 59, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 37, \"lokasi_id\": 14, \"max_stock\": 192, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Track Pad - Gudang Utama Jakarta at \", \"sparepart_id\": 10}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (211, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 60, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 31, \"lokasi_id\": 15, \"max_stock\": 139, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Track Pad - Gudang Utama Jakarta at \", \"sparepart_id\": 10}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (212, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 61, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 34, \"lokasi_id\": 16, \"max_stock\": 173, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Track Pad - Gudang Utama Jakarta at \", \"sparepart_id\": 10}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (213, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 62, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 81, \"lokasi_id\": 17, \"max_stock\": 63, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Track Pad - Gudang Utama Jakarta at \", \"sparepart_id\": 10}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (214, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 63, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 95, \"lokasi_id\": 13, \"max_stock\": 89, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Battery - Gudang Utama Jakarta at \", \"sparepart_id\": 11}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (215, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 64, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 48, \"lokasi_id\": 14, \"max_stock\": 111, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Battery - Gudang Utama Jakarta at \", \"sparepart_id\": 11}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (216, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 65, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 90, \"lokasi_id\": 15, \"max_stock\": 57, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Battery - Gudang Utama Jakarta at \", \"sparepart_id\": 11}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (217, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 66, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 84, \"lokasi_id\": 16, \"max_stock\": 118, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Battery - Gudang Utama Jakarta at \", \"sparepart_id\": 11}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (218, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 67, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 35, \"lokasi_id\": 17, \"max_stock\": 184, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Battery - Gudang Utama Jakarta at \", \"sparepart_id\": 11}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (219, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 68, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 72, \"lokasi_id\": 13, \"max_stock\": 67, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Surabaya at \", \"sparepart_id\": 12}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (220, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 69, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 8, \"lokasi_id\": 14, \"max_stock\": 147, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Surabaya at \", \"sparepart_id\": 12}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (221, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 70, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 86, \"lokasi_id\": 15, \"max_stock\": 88, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Surabaya at \", \"sparepart_id\": 12}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (222, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 71, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 60, \"lokasi_id\": 16, \"max_stock\": 155, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Surabaya at \", \"sparepart_id\": 12}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (223, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 72, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 43, \"lokasi_id\": 17, \"max_stock\": 98, \"min_stock\": 12, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Surabaya at \", \"sparepart_id\": 12}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (224, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 73, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 98, \"lokasi_id\": 13, \"max_stock\": 184, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Air Filter - Gudang Surabaya at \", \"sparepart_id\": 13}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (225, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 74, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 61, \"lokasi_id\": 14, \"max_stock\": 112, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Air Filter - Gudang Surabaya at \", \"sparepart_id\": 13}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (226, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 75, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 83, \"lokasi_id\": 15, \"max_stock\": 63, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Air Filter - Gudang Surabaya at \", \"sparepart_id\": 13}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (227, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 76, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 54, \"lokasi_id\": 16, \"max_stock\": 151, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Air Filter - Gudang Surabaya at \", \"sparepart_id\": 13}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (228, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 77, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 2, \"lokasi_id\": 17, \"max_stock\": 84, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Air Filter - Gudang Surabaya at \", \"sparepart_id\": 13}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (229, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 78, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 88, \"lokasi_id\": 13, \"max_stock\": 180, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Surabaya at \", \"sparepart_id\": 14}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (230, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 79, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 29, \"lokasi_id\": 14, \"max_stock\": 86, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Surabaya at \", \"sparepart_id\": 14}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (231, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 80, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 89, \"lokasi_id\": 15, \"max_stock\": 52, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Surabaya at \", \"sparepart_id\": 14}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (232, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 81, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 84, \"lokasi_id\": 16, \"max_stock\": 86, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Surabaya at \", \"sparepart_id\": 14}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (233, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 82, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 97, \"lokasi_id\": 17, \"max_stock\": 57, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Surabaya at \", \"sparepart_id\": 14}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (234, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 83, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 85, \"lokasi_id\": 13, \"max_stock\": 50, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Track Pad - Gudang Surabaya at \", \"sparepart_id\": 15}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (235, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 84, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 12, \"lokasi_id\": 14, \"max_stock\": 54, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Track Pad - Gudang Surabaya at \", \"sparepart_id\": 15}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (236, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 85, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 96, \"lokasi_id\": 15, \"max_stock\": 166, \"min_stock\": 12, \"keterangan\": \"Sample inventory for Track Pad - Gudang Surabaya at \", \"sparepart_id\": 15}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (237, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 86, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 34, \"lokasi_id\": 16, \"max_stock\": 114, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Track Pad - Gudang Surabaya at \", \"sparepart_id\": 15}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (238, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 87, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 74, \"lokasi_id\": 17, \"max_stock\": 139, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Track Pad - Gudang Surabaya at \", \"sparepart_id\": 15}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (239, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 88, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 33, \"lokasi_id\": 13, \"max_stock\": 102, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Battery - Gudang Surabaya at \", \"sparepart_id\": 16}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (240, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 89, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 71, \"lokasi_id\": 14, \"max_stock\": 98, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Battery - Gudang Surabaya at \", \"sparepart_id\": 16}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (241, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 90, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 86, \"lokasi_id\": 15, \"max_stock\": 124, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Battery - Gudang Surabaya at \", \"sparepart_id\": 16}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (242, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 91, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 85, \"lokasi_id\": 16, \"max_stock\": 130, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Battery - Gudang Surabaya at \", \"sparepart_id\": 16}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (243, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 92, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 87, \"lokasi_id\": 17, \"max_stock\": 73, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Battery - Gudang Surabaya at \", \"sparepart_id\": 16}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (244, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 93, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 14, \"lokasi_id\": 13, \"max_stock\": 170, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Bandung at \", \"sparepart_id\": 17}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (245, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 94, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 56, \"lokasi_id\": 14, \"max_stock\": 140, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Bandung at \", \"sparepart_id\": 17}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (246, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 95, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 81, \"lokasi_id\": 15, \"max_stock\": 183, \"min_stock\": 12, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Bandung at \", \"sparepart_id\": 17}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (247, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 96, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 88, \"lokasi_id\": 16, \"max_stock\": 105, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Bandung at \", \"sparepart_id\": 17}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (248, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 97, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 81, \"lokasi_id\": 17, \"max_stock\": 118, \"min_stock\": 16, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Bandung at \", \"sparepart_id\": 17}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (249, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 98, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 80, \"lokasi_id\": 13, \"max_stock\": 139, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Air Filter - Gudang Bandung at \", \"sparepart_id\": 18}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (250, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 99, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 48, \"lokasi_id\": 14, \"max_stock\": 106, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Air Filter - Gudang Bandung at \", \"sparepart_id\": 18}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (251, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 100, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 80, \"lokasi_id\": 15, \"max_stock\": 163, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Air Filter - Gudang Bandung at \", \"sparepart_id\": 18}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (252, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 101, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 10, \"lokasi_id\": 16, \"max_stock\": 181, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Air Filter - Gudang Bandung at \", \"sparepart_id\": 18}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (253, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 102, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 70, \"lokasi_id\": 17, \"max_stock\": 107, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Air Filter - Gudang Bandung at \", \"sparepart_id\": 18}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (254, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 103, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 91, \"lokasi_id\": 13, \"max_stock\": 159, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Bandung at \", \"sparepart_id\": 19}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (255, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 104, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 25, \"lokasi_id\": 14, \"max_stock\": 181, \"min_stock\": 20, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Bandung at \", \"sparepart_id\": 19}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (256, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 105, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 49, \"lokasi_id\": 15, \"max_stock\": 168, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Bandung at \", \"sparepart_id\": 19}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (257, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 106, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 90, \"lokasi_id\": 16, \"max_stock\": 58, \"min_stock\": 12, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Bandung at \", \"sparepart_id\": 19}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (258, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 107, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 61, \"lokasi_id\": 17, \"max_stock\": 189, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Bandung at \", \"sparepart_id\": 19}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (259, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 108, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 39, \"lokasi_id\": 13, \"max_stock\": 97, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Track Pad - Gudang Bandung at \", \"sparepart_id\": 20}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (260, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 109, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 88, \"lokasi_id\": 14, \"max_stock\": 169, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Track Pad - Gudang Bandung at \", \"sparepart_id\": 20}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (261, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 110, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 56, \"lokasi_id\": 15, \"max_stock\": 71, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Track Pad - Gudang Bandung at \", \"sparepart_id\": 20}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (262, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 111, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 26, \"lokasi_id\": 16, \"max_stock\": 129, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Track Pad - Gudang Bandung at \", \"sparepart_id\": 20}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (263, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 112, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 41, \"lokasi_id\": 17, \"max_stock\": 112, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Track Pad - Gudang Bandung at \", \"sparepart_id\": 20}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (264, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 113, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 14, \"lokasi_id\": 13, \"max_stock\": 124, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Battery - Gudang Bandung at \", \"sparepart_id\": 21}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (265, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 114, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 45, \"lokasi_id\": 14, \"max_stock\": 144, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Battery - Gudang Bandung at \", \"sparepart_id\": 21}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (266, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 115, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 100, \"lokasi_id\": 15, \"max_stock\": 118, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Battery - Gudang Bandung at \", \"sparepart_id\": 21}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (267, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 116, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 92, \"lokasi_id\": 16, \"max_stock\": 139, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Battery - Gudang Bandung at \", \"sparepart_id\": 21}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (268, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 117, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 1, \"lokasi_id\": 17, \"max_stock\": 58, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Battery - Gudang Bandung at \", \"sparepart_id\": 21}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (269, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 118, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 24, \"lokasi_id\": 13, \"max_stock\": 187, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Medan at \", \"sparepart_id\": 22}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (270, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 119, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 84, \"lokasi_id\": 14, \"max_stock\": 73, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Medan at \", \"sparepart_id\": 22}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (271, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 120, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 33, \"lokasi_id\": 15, \"max_stock\": 69, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Medan at \", \"sparepart_id\": 22}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (272, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 121, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 21, \"lokasi_id\": 16, \"max_stock\": 178, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Medan at \", \"sparepart_id\": 22}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (273, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 122, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 26, \"lokasi_id\": 17, \"max_stock\": 131, \"min_stock\": 20, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Medan at \", \"sparepart_id\": 22}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (274, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 123, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 15, \"lokasi_id\": 13, \"max_stock\": 96, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Air Filter - Gudang Medan at \", \"sparepart_id\": 23}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (275, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 124, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 31, \"lokasi_id\": 14, \"max_stock\": 123, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Air Filter - Gudang Medan at \", \"sparepart_id\": 23}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (276, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 125, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 58, \"lokasi_id\": 15, \"max_stock\": 98, \"min_stock\": 20, \"keterangan\": \"Sample inventory for Air Filter - Gudang Medan at \", \"sparepart_id\": 23}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (277, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 126, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 82, \"lokasi_id\": 16, \"max_stock\": 69, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Air Filter - Gudang Medan at \", \"sparepart_id\": 23}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (278, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 127, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 78, \"lokasi_id\": 17, \"max_stock\": 64, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Air Filter - Gudang Medan at \", \"sparepart_id\": 23}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (279, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 128, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 77, \"lokasi_id\": 13, \"max_stock\": 109, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Medan at \", \"sparepart_id\": 24}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (280, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 129, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 64, \"lokasi_id\": 14, \"max_stock\": 119, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Medan at \", \"sparepart_id\": 24}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (281, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 130, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 91, \"lokasi_id\": 15, \"max_stock\": 119, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Medan at \", \"sparepart_id\": 24}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (282, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 131, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 51, \"lokasi_id\": 16, \"max_stock\": 73, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Medan at \", \"sparepart_id\": 24}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (283, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 132, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 73, \"lokasi_id\": 17, \"max_stock\": 133, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Medan at \", \"sparepart_id\": 24}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (284, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 133, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 16, \"lokasi_id\": 13, \"max_stock\": 73, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Track Pad - Gudang Medan at \", \"sparepart_id\": 25}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (285, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 134, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 9, \"lokasi_id\": 14, \"max_stock\": 140, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Track Pad - Gudang Medan at \", \"sparepart_id\": 25}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (286, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 135, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 50, \"lokasi_id\": 15, \"max_stock\": 97, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Track Pad - Gudang Medan at \", \"sparepart_id\": 25}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (287, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 136, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 88, \"lokasi_id\": 16, \"max_stock\": 60, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Track Pad - Gudang Medan at \", \"sparepart_id\": 25}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (288, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 137, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 28, \"lokasi_id\": 17, \"max_stock\": 86, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Track Pad - Gudang Medan at \", \"sparepart_id\": 25}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (289, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 138, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 64, \"lokasi_id\": 13, \"max_stock\": 109, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Battery - Gudang Medan at \", \"sparepart_id\": 26}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (290, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 139, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 14, \"max_stock\": 73, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Battery - Gudang Medan at \", \"sparepart_id\": 26}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (291, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 140, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 16, \"lokasi_id\": 15, \"max_stock\": 92, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Battery - Gudang Medan at \", \"sparepart_id\": 26}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (292, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 141, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 19, \"lokasi_id\": 16, \"max_stock\": 127, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Battery - Gudang Medan at \", \"sparepart_id\": 26}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (293, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 142, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 57, \"lokasi_id\": 17, \"max_stock\": 122, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Battery - Gudang Medan at \", \"sparepart_id\": 26}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (294, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 143, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 5, \"lokasi_id\": 13, \"max_stock\": 193, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Makassar at \", \"sparepart_id\": 27}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (295, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 144, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 55, \"lokasi_id\": 14, \"max_stock\": 61, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Makassar at \", \"sparepart_id\": 27}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (296, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 145, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 95, \"lokasi_id\": 15, \"max_stock\": 67, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Makassar at \", \"sparepart_id\": 27}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (297, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 146, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 85, \"lokasi_id\": 16, \"max_stock\": 149, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Makassar at \", \"sparepart_id\": 27}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (298, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 147, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 3, \"lokasi_id\": 17, \"max_stock\": 78, \"min_stock\": 20, \"keterangan\": \"Sample inventory for Oil Filter - Gudang Makassar at \", \"sparepart_id\": 27}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (299, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 148, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 78, \"lokasi_id\": 13, \"max_stock\": 142, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Air Filter - Gudang Makassar at \", \"sparepart_id\": 28}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (300, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 149, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 91, \"lokasi_id\": 14, \"max_stock\": 166, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Air Filter - Gudang Makassar at \", \"sparepart_id\": 28}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (301, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 150, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 4, \"lokasi_id\": 15, \"max_stock\": 57, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Air Filter - Gudang Makassar at \", \"sparepart_id\": 28}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (302, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 151, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 6, \"lokasi_id\": 16, \"max_stock\": 72, \"min_stock\": 15, \"keterangan\": \"Sample inventory for Air Filter - Gudang Makassar at \", \"sparepart_id\": 28}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (303, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 152, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 55, \"lokasi_id\": 17, \"max_stock\": 186, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Air Filter - Gudang Makassar at \", \"sparepart_id\": 28}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (304, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 153, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 29, \"lokasi_id\": 13, \"max_stock\": 185, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Makassar at \", \"sparepart_id\": 29}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (305, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 154, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 77, \"lokasi_id\": 14, \"max_stock\": 59, \"min_stock\": 10, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Makassar at \", \"sparepart_id\": 29}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (306, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 155, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 54, \"lokasi_id\": 15, \"max_stock\": 134, \"min_stock\": 8, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Makassar at \", \"sparepart_id\": 29}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (307, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 156, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 24, \"lokasi_id\": 16, \"max_stock\": 147, \"min_stock\": 6, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Makassar at \", \"sparepart_id\": 29}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (308, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 157, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 61, \"lokasi_id\": 17, \"max_stock\": 174, \"min_stock\": 19, \"keterangan\": \"Sample inventory for Hydraulic Hose - Gudang Makassar at \", \"sparepart_id\": 29}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (309, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 158, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 34, \"lokasi_id\": 13, \"max_stock\": 121, \"min_stock\": 9, \"keterangan\": \"Sample inventory for Track Pad - Gudang Makassar at \", \"sparepart_id\": 30}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (310, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 159, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 34, \"lokasi_id\": 14, \"max_stock\": 147, \"min_stock\": 18, \"keterangan\": \"Sample inventory for Track Pad - Gudang Makassar at \", \"sparepart_id\": 30}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (311, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 160, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 48, \"lokasi_id\": 15, \"max_stock\": 88, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Track Pad - Gudang Makassar at \", \"sparepart_id\": 30}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (312, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 161, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 39, \"lokasi_id\": 16, \"max_stock\": 61, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Track Pad - Gudang Makassar at \", \"sparepart_id\": 30}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (313, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 162, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 7, \"lokasi_id\": 17, \"max_stock\": 184, \"min_stock\": 11, \"keterangan\": \"Sample inventory for Track Pad - Gudang Makassar at \", \"sparepart_id\": 30}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (314, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 163, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 40, \"lokasi_id\": 13, \"max_stock\": 78, \"min_stock\": 13, \"keterangan\": \"Sample inventory for Battery - Gudang Makassar at \", \"sparepart_id\": 31}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (315, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 164, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 14, \"max_stock\": 72, \"min_stock\": 7, \"keterangan\": \"Sample inventory for Battery - Gudang Makassar at \", \"sparepart_id\": 31}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (316, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 165, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 6, \"lokasi_id\": 15, \"max_stock\": 173, \"min_stock\": 5, \"keterangan\": \"Sample inventory for Battery - Gudang Makassar at \", \"sparepart_id\": 31}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (317, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 166, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 64, \"lokasi_id\": 16, \"max_stock\": 138, \"min_stock\": 14, \"keterangan\": \"Sample inventory for Battery - Gudang Makassar at \", \"sparepart_id\": 31}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (318, NULL, 'default', 'created', 'App\\Models\\Inventory', 'created', 167, NULL, NULL, '{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 50, \"lokasi_id\": 17, \"max_stock\": 57, \"min_stock\": 17, \"keterangan\": \"Sample inventory for Battery - Gudang Makassar at \", \"sparepart_id\": 31}}', NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13');
INSERT INTO  (, ) VALUES (319, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 3, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:03:02', '2025-06-29 01:03:02');
INSERT INTO  (, ) VALUES (320, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 7, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"Item 1\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 3, \"jumlah_permintaan\": 5}}', NULL, '2025-06-29 01:03:02', '2025-06-29 01:03:02');
INSERT INTO  (, ) VALUES (321, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 8, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 3, \"nama_part\": \"Air Filter - Head Office Medan\", \"keterangan\": \"Item 2\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-002-HO\", \"sisa_barang\": 48, \"sparepart_id\": 3, \"permohonan_id\": 3, \"jumlah_permintaan\": 3}}', NULL, '2025-06-29 01:03:02', '2025-06-29 01:03:02');
INSERT INTO  (, ) VALUES (322, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 9, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 4, \"nama_part\": \"Hydraulic Hose - Head Office Medan\", \"keterangan\": \"Item 3\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-003-HO\", \"sisa_barang\": 67, \"sparepart_id\": 4, \"permohonan_id\": 3, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:03:02', '2025-06-29 01:03:02');
INSERT INTO  (, ) VALUES (323, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 3, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:03:10', '2025-06-29 01:03:10');
INSERT INTO  (, ) VALUES (324, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 4, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC300 (EXCA-002)\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-ADG/25\"}}', NULL, '2025-06-29 01:06:27', '2025-06-29 01:06:27');
INSERT INTO  (, ) VALUES (325, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 10, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Track Pad - Head Office Medan\", \"keterangan\": \"Item 21\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-004-HO\", \"sisa_barang\": 15, \"sparepart_id\": 5, \"permohonan_id\": 4, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:06:27', '2025-06-29 01:06:27');
INSERT INTO  (, ) VALUES (326, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 4, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:06:38', '2025-06-29 01:06:38');
INSERT INTO  (, ) VALUES (327, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 5, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:09:42', '2025-06-29 01:09:42');
INSERT INTO  (, ) VALUES (328, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 11, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"Item 1\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 5, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:09:42', '2025-06-29 01:09:42');
INSERT INTO  (, ) VALUES (329, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 5, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:09:54', '2025-06-29 01:09:54');
INSERT INTO  (, ) VALUES (330, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 6, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:12:56', '2025-06-29 01:12:56');
INSERT INTO  (, ) VALUES (331, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 12, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"Test\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 6, \"jumlah_permintaan\": 1}}', NULL, '2025-06-29 01:12:56', '2025-06-29 01:12:56');
INSERT INTO  (, ) VALUES (332, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 6, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:13:02', '2025-06-29 01:13:02');
INSERT INTO  (, ) VALUES (333, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 7, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:15:42', '2025-06-29 01:15:42');
INSERT INTO  (, ) VALUES (334, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 13, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"Test\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 7, \"jumlah_permintaan\": 5}}', NULL, '2025-06-29 01:15:42', '2025-06-29 01:15:42');
INSERT INTO  (, ) VALUES (335, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 7, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:15:47', '2025-06-29 01:15:47');
INSERT INTO  (, ) VALUES (336, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 8, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:18:54', '2025-06-29 01:18:54');
INSERT INTO  (, ) VALUES (337, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 14, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": null, \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 8, \"jumlah_permintaan\": 1}}', NULL, '2025-06-29 01:18:54', '2025-06-29 01:18:54');
INSERT INTO  (, ) VALUES (338, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 8, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:18:59', '2025-06-29 01:18:59');
INSERT INTO  (, ) VALUES (339, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 9, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC300 (EXCA-002)\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-ADG/25\"}}', NULL, '2025-06-29 01:21:17', '2025-06-29 01:21:17');
INSERT INTO  (, ) VALUES (340, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 15, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Hydraulic Hose - Head Office Medan\", \"keterangan\": null, \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-003-HO\", \"sisa_barang\": 67, \"sparepart_id\": 4, \"permohonan_id\": 9, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:21:17', '2025-06-29 01:21:17');
INSERT INTO  (, ) VALUES (341, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 9, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": \"John Requester\"}, \"attributes\": {\"requested_by\": \"5\"}}', NULL, '2025-06-29 01:21:24', '2025-06-29 01:21:24');
INSERT INTO  (, ) VALUES (342, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 10, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:27:22', '2025-06-29 01:27:22');
INSERT INTO  (, ) VALUES (343, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 16, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"Tst 1\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 10, \"jumlah_permintaan\": 5}}', NULL, '2025-06-29 01:27:22', '2025-06-29 01:27:22');
INSERT INTO  (, ) VALUES (344, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 17, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 3, \"nama_part\": \"Air Filter - Head Office Medan\", \"keterangan\": \"Tst 2\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-002-HO\", \"sisa_barang\": 48, \"sparepart_id\": 3, \"permohonan_id\": 10, \"jumlah_permintaan\": 3}}', NULL, '2025-06-29 01:27:22', '2025-06-29 01:27:22');
INSERT INTO  (, ) VALUES (345, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 11, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC300 (EXCA-002)\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-ADG/25\"}}', NULL, '2025-06-29 01:32:19', '2025-06-29 01:32:19');
INSERT INTO  (, ) VALUES (346, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 18, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Air Filter - Head Office Medan\", \"keterangan\": null, \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-002-HO\", \"sisa_barang\": 48, \"sparepart_id\": 3, \"permohonan_id\": 11, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:32:19', '2025-06-29 01:32:19');
INSERT INTO  (, ) VALUES (347, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 12, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Bulldozer D85 (DOZER-001)\", \"unit_code\": \"DOZER-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": \"Jun 2025\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0003/WO-ADG/25\"}}', NULL, '2025-06-29 01:34:10', '2025-06-29 01:34:10');
INSERT INTO  (, ) VALUES (348, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 19, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Hydraulic Hose - Head Office Medan\", \"keterangan\": \"7777 yak\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-003-HO\", \"sisa_barang\": 67, \"sparepart_id\": 4, \"permohonan_id\": 12, \"jumlah_permintaan\": 7}}', NULL, '2025-06-29 01:34:10', '2025-06-29 01:34:10');
INSERT INTO  (, ) VALUES (349, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 13, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-06-28T18:48:32.000000Z\", \"requested_by\": \"John Requester\", \"periode_bulan\": \"Jun 2025\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 01:48:32', '2025-06-29 01:48:32');
INSERT INTO  (, ) VALUES (350, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 20, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Oil Filter - Head Office Medan\", \"keterangan\": \"ya\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-001-HO\", \"sisa_barang\": 25, \"sparepart_id\": 2, \"permohonan_id\": 13, \"jumlah_permintaan\": 5}}', NULL, '2025-06-29 01:48:32', '2025-06-29 01:48:32');
INSERT INTO  (, ) VALUES (351, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 21, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 3, \"nama_part\": \"Air Filter - Head Office Medan\", \"keterangan\": \"yes\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-002-HO\", \"sisa_barang\": 48, \"sparepart_id\": 3, \"permohonan_id\": 13, \"jumlah_permintaan\": 2}}', NULL, '2025-06-29 01:48:32', '2025-06-29 01:48:32');
INSERT INTO  (, ) VALUES (352, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 16, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Testing notification\", \"unit_code\": \"TEST002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-ADG/25\"}}', NULL, '2025-06-29 02:22:45', '2025-06-29 02:22:45');
INSERT INTO  (, ) VALUES (353, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 16, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": null}, \"attributes\": {\"requested_by\": \"John Requester\"}}', NULL, '2025-06-29 02:22:45', '2025-06-29 02:22:45');
INSERT INTO  (, ) VALUES (354, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 17, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Testing new notification system\", \"unit_code\": \"TEST003\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0003/WO-ADG/25\"}}', NULL, '2025-06-29 02:32:35', '2025-06-29 02:32:35');
INSERT INTO  (, ) VALUES (355, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 17, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": null}, \"attributes\": {\"requested_by\": \"John Requester\"}}', NULL, '2025-06-29 02:32:35', '2025-06-29 02:32:35');
INSERT INTO  (, ) VALUES (356, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 18, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Testing acknowledge button\", \"unit_code\": \"TEST004\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0004/WO-ADG/25\"}}', NULL, '2025-06-29 02:40:48', '2025-06-29 02:40:48');
INSERT INTO  (, ) VALUES (357, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 18, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": null}, \"attributes\": {\"requested_by\": \"John Requester\"}}', NULL, '2025-06-29 02:40:48', '2025-06-29 02:40:48');
INSERT INTO  (, ) VALUES (358, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 18, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_by\": null}, \"attributes\": {\"acknowledged_by\": \"Sarah Acknowledger\"}}', NULL, '2025-06-29 02:42:24', '2025-06-29 02:42:24');
INSERT INTO  (, ) VALUES (359, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 19, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-06-28T19:44:42.000000Z\", \"requested_by\": \"John Requester\", \"periode_bulan\": \"Juni 2025\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-ADG/25\"}}', NULL, '2025-06-29 02:44:42', '2025-06-29 02:44:42');
INSERT INTO  (, ) VALUES (360, NULL, 'default', 'created', 'App\\Models\\PermohonanBarangDetail', 'created', 22, 'App\\Models\\User', 5, '{\"attributes\": {\"no_item\": 2, \"nama_part\": \"Air Filter - Head Office Medan\", \"keterangan\": \"Test\", \"nama_merek\": \"Liebherr\", \"nomor_part\": \"SPR-002-HO\", \"sisa_barang\": 48, \"sparepart_id\": 3, \"permohonan_id\": 19, \"jumlah_permintaan\": 3}}', NULL, '2025-06-29 02:44:42', '2025-06-29 02:44:42');
INSERT INTO  (, ) VALUES (361, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 19, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_by\": null}, \"attributes\": {\"acknowledged_by\": \"Sarah Acknowledger\"}}', NULL, '2025-06-29 02:45:20', '2025-06-29 02:45:20');
INSERT INTO  (, ) VALUES (362, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 20, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Testing acknowledged_at field\", \"unit_code\": \"TEST005\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0005/WO-ADG/25\"}}', NULL, '2025-06-29 02:47:16', '2025-06-29 02:47:16');
INSERT INTO  (, ) VALUES (363, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 20, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": null}, \"attributes\": {\"requested_by\": \"John Requester\"}}', NULL, '2025-06-29 02:47:16', '2025-06-29 02:47:16');
INSERT INTO  (, ) VALUES (364, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 20, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_by\": null}, \"attributes\": {\"acknowledged_by\": \"Sarah Acknowledger\"}}', NULL, '2025-06-29 02:47:27', '2025-06-29 02:47:27');
INSERT INTO  (, ) VALUES (365, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 21, 'App\\Models\\User', 5, '{\"attributes\": {\"keperluan\": \"Testing acknowledged_at field fix\", \"unit_code\": \"TEST006\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0006/WO-ADG/25\"}}', NULL, '2025-06-29 02:48:14', '2025-06-29 02:48:14');
INSERT INTO  (, ) VALUES (366, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 21, 'App\\Models\\User', 5, '{\"old\": {\"requested_by\": null}, \"attributes\": {\"requested_by\": \"John Requester\"}}', NULL, '2025-06-29 02:48:14', '2025-06-29 02:48:14');
INSERT INTO  (, ) VALUES (367, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 21, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-06-28T19:48:25.000000Z\", \"acknowledged_by\": \"Sarah Acknowledger\"}}', NULL, '2025-06-29 02:48:25', '2025-06-29 02:48:25');
INSERT INTO  (, ) VALUES (368, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 19, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_at\": null}, \"attributes\": {\"acknowledged_at\": \"2025-06-28T19:50:42.000000Z\"}}', NULL, '2025-06-29 02:50:42', '2025-06-29 02:50:42');
INSERT INTO  (, ) VALUES (369, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 19, 'App\\Models\\User', 6, '{\"old\": {\"acknowledged_at\": \"2025-06-28T19:50:42.000000Z\"}, \"attributes\": {\"acknowledged_at\": \"2025-06-28T19:53:01.000000Z\"}}', NULL, '2025-06-29 02:53:01', '2025-06-29 02:53:01');
INSERT INTO  (, ) VALUES (370, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 23, NULL, NULL, '{\"attributes\": {\"keperluan\": \"Test WO for approve\", \"unit_code\": null, \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"Test User\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"9999/WO-ADG/25\"}}', NULL, '2025-06-29 02:55:54', '2025-06-29 02:55:54');
INSERT INTO  (, ) VALUES (371, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 24, NULL, NULL, '{\"attributes\": {\"keperluan\": \"Test WO for Mike approve\", \"unit_code\": null, \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"9998/WO-ADG/25\"}}', NULL, '2025-06-29 02:56:05', '2025-06-29 02:56:05');
INSERT INTO  (, ) VALUES (372, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 24, 'App\\Models\\User', 7, '{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-06-28T19:56:25.000000Z\", \"approved_by\": \"Mike Approver\"}}', NULL, '2025-06-29 02:56:25', '2025-06-29 02:56:25');
INSERT INTO  (, ) VALUES (373, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 24, 'App\\Models\\User', 7, '{\"old\": {\"closed_at\": null, \"closed_by\": null}, \"attributes\": {\"closed_at\": \"2025-06-28T20:01:50.000000Z\", \"closed_by\": \"Mike Approver\"}}', NULL, '2025-06-29 03:01:50', '2025-06-29 03:01:50');
INSERT INTO  (, ) VALUES (374, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 25, NULL, NULL, '{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Test WO for close\", \"unit_code\": null, \"approved_at\": \"2025-06-28T20:02:08.000000Z\", \"approved_by\": \"Mike Approver\", \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"9997/WO-ADG/25\"}}', NULL, '2025-06-29 03:02:08', '2025-06-29 03:02:08');
INSERT INTO  (, ) VALUES (375, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 19, 'App\\Models\\User', 7, '{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-06-28T20:02:31.000000Z\", \"approved_by\": \"Mike Approver\"}}', NULL, '2025-06-29 03:02:31', '2025-06-29 03:02:31');
INSERT INTO  (, ) VALUES (376, NULL, 'default', 'created', 'App\\Models\\PermohonanBarang', 'created', 26, NULL, NULL, '{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Test WO for approve from show view\", \"unit_code\": null, \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"John Requester\", \"periode_bulan\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-06-28T17:00:00.000000Z\", \"nomor_permohonan\": \"9996/WO-ADG/25\"}}', NULL, '2025-06-29 03:05:40', '2025-06-29 03:05:40');
INSERT INTO  (, ) VALUES (377, NULL, 'default', 'updated', 'App\\Models\\PermohonanBarang', 'updated', 19, 'App\\Models\\User', 7, '{\"old\": {\"approved_at\": \"2025-06-28T20:02:31.000000Z\"}, \"attributes\": {\"approved_at\": \"2025-06-28T20:06:04.000000Z\"}}', NULL, '2025-06-29 03:06:04', '2025-06-29 03:06:04');

-- Table structure for configs
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `configs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `validation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configs_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table configs (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'app_name', 'WMS', 'text', 'general', 'App Name', NULL, NULL, 2, NULL, '2025-06-14 08:50:09');
INSERT INTO  (, ) VALUES (2, 'app_logo', 'configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg', 'file', 'general', 'Logo', NULL, NULL, 1, NULL, '2025-06-10 22:49:24');
INSERT INTO  (, ) VALUES (3, 'app_description', 'WMS Application', 'text', 'general', 'App Description', NULL, NULL, 3, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'app_keywords', 'WMS, Warehouse Management System', 'text', 'general', 'App Keyword', NULL, NULL, 4, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'app_author', 'Runa', 'text', 'general', 'App Author', NULL, NULL, 5, NULL, NULL);

-- Table structure for failed_jobs
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table failed_jobs (0 records)
-- --------------------------------------------------

-- Table structure for inventory
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `inventory` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sparepart_id` bigint unsigned NOT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `min_stock` int NOT NULL DEFAULT '0',
  `max_stock` int DEFAULT NULL,
  `unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PCS',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_sparepart_id_lokasi_id_unique` (`sparepart_id`,`lokasi_id`),
  KEY `inventory_lokasi_id_foreign` (`lokasi_id`),
  KEY `inventory_created_by_foreign` (`created_by`),
  KEY `inventory_updated_by_foreign` (`updated_by`),
  KEY `inventory_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `inventory_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=168 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table inventory (150 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (18, 2, 13, 25, 9, 141, 'PCS', 'Sample inventory for Oil Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12', NULL);
INSERT INTO  (, ) VALUES (19, 2, 14, 66, 13, 50, 'PCS', 'Sample inventory for Oil Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12', NULL);
INSERT INTO  (, ) VALUES (20, 2, 15, 89, 13, 70, 'PCS', 'Sample inventory for Oil Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12', NULL);
INSERT INTO  (, ) VALUES (21, 2, 16, 40, 17, 146, 'PCS', 'Sample inventory for Oil Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:12', '2025-06-29 00:53:12', NULL);
INSERT INTO  (, ) VALUES (22, 2, 17, 10, 9, 109, 'PCS', 'Sample inventory for Oil Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (23, 3, 13, 48, 9, 150, 'PCS', 'Sample inventory for Air Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (24, 3, 14, 0, 13, 183, 'PCS', 'Sample inventory for Air Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (25, 3, 15, 92, 10, 71, 'PCS', 'Sample inventory for Air Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (26, 3, 16, 47, 5, 198, 'PCS', 'Sample inventory for Air Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (27, 3, 17, 73, 7, 190, 'PCS', 'Sample inventory for Air Filter - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (28, 4, 13, 67, 13, 130, 'PCS', 'Sample inventory for Hydraulic Hose - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (29, 4, 14, 44, 16, 141, 'PCS', 'Sample inventory for Hydraulic Hose - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (30, 4, 15, 31, 11, 89, 'PCS', 'Sample inventory for Hydraulic Hose - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (31, 4, 16, 71, 17, 120, 'PCS', 'Sample inventory for Hydraulic Hose - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (32, 4, 17, 71, 13, 149, 'PCS', 'Sample inventory for Hydraulic Hose - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (33, 5, 13, 15, 13, 139, 'PCS', 'Sample inventory for Track Pad - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (34, 5, 14, 18, 16, 145, 'PCS', 'Sample inventory for Track Pad - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (35, 5, 15, 84, 15, 173, 'PCS', 'Sample inventory for Track Pad - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (36, 5, 16, 100, 15, 62, 'PCS', 'Sample inventory for Track Pad - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (37, 5, 17, 64, 17, 185, 'PCS', 'Sample inventory for Track Pad - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (38, 6, 13, 47, 8, 152, 'PCS', 'Sample inventory for Battery - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (39, 6, 14, 86, 6, 161, 'PCS', 'Sample inventory for Battery - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (40, 6, 15, 49, 10, 195, 'PCS', 'Sample inventory for Battery - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (41, 6, 16, 85, 7, 125, 'PCS', 'Sample inventory for Battery - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (42, 6, 17, 10, 18, 54, 'PCS', 'Sample inventory for Battery - Head Office Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (43, 7, 13, 15, 15, 75, 'PCS', 'Sample inventory for Oil Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (44, 7, 14, 9, 6, 109, 'PCS', 'Sample inventory for Oil Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (45, 7, 15, 16, 17, 56, 'PCS', 'Sample inventory for Oil Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (46, 7, 16, 75, 8, 200, 'PCS', 'Sample inventory for Oil Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (47, 7, 17, 65, 11, 174, 'PCS', 'Sample inventory for Oil Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (48, 8, 13, 16, 17, 187, 'PCS', 'Sample inventory for Air Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (49, 8, 14, 44, 9, 142, 'PCS', 'Sample inventory for Air Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (50, 8, 15, 68, 19, 138, 'PCS', 'Sample inventory for Air Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (51, 8, 16, 11, 18, 171, 'PCS', 'Sample inventory for Air Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (52, 8, 17, 61, 6, 166, 'PCS', 'Sample inventory for Air Filter - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (53, 9, 13, 12, 13, 139, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (54, 9, 14, 84, 15, 153, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (55, 9, 15, 8, 18, 59, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (56, 9, 16, 68, 5, 149, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (57, 9, 17, 37, 12, 106, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (58, 10, 13, 7, 11, 127, 'PCS', 'Sample inventory for Track Pad - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (59, 10, 14, 37, 13, 192, 'PCS', 'Sample inventory for Track Pad - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (60, 10, 15, 31, 7, 139, 'PCS', 'Sample inventory for Track Pad - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (61, 10, 16, 34, 14, 173, 'PCS', 'Sample inventory for Track Pad - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (62, 10, 17, 81, 5, 63, 'PCS', 'Sample inventory for Track Pad - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (63, 11, 13, 95, 14, 89, 'PCS', 'Sample inventory for Battery - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (64, 11, 14, 48, 7, 111, 'PCS', 'Sample inventory for Battery - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (65, 11, 15, 90, 7, 57, 'PCS', 'Sample inventory for Battery - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (66, 11, 16, 84, 15, 118, 'PCS', 'Sample inventory for Battery - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (67, 11, 17, 35, 5, 184, 'PCS', 'Sample inventory for Battery - Gudang Utama Jakarta at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (68, 12, 13, 72, 5, 67, 'PCS', 'Sample inventory for Oil Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (69, 12, 14, 8, 14, 147, 'PCS', 'Sample inventory for Oil Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (70, 12, 15, 86, 19, 88, 'PCS', 'Sample inventory for Oil Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (71, 12, 16, 60, 7, 155, 'PCS', 'Sample inventory for Oil Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (72, 12, 17, 43, 12, 98, 'PCS', 'Sample inventory for Oil Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (73, 13, 13, 98, 7, 184, 'PCS', 'Sample inventory for Air Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (74, 13, 14, 61, 18, 112, 'PCS', 'Sample inventory for Air Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (75, 13, 15, 83, 18, 63, 'PCS', 'Sample inventory for Air Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (76, 13, 16, 54, 19, 151, 'PCS', 'Sample inventory for Air Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (77, 13, 17, 2, 19, 84, 'PCS', 'Sample inventory for Air Filter - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (78, 14, 13, 88, 9, 180, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (79, 14, 14, 29, 11, 86, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (80, 14, 15, 89, 16, 52, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (81, 14, 16, 84, 11, 86, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (82, 14, 17, 97, 7, 57, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (83, 15, 13, 85, 13, 50, 'PCS', 'Sample inventory for Track Pad - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (84, 15, 14, 12, 17, 54, 'PCS', 'Sample inventory for Track Pad - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (85, 15, 15, 96, 12, 166, 'PCS', 'Sample inventory for Track Pad - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (86, 15, 16, 34, 16, 114, 'PCS', 'Sample inventory for Track Pad - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (87, 15, 17, 74, 5, 139, 'PCS', 'Sample inventory for Track Pad - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (88, 16, 13, 33, 9, 102, 'PCS', 'Sample inventory for Battery - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (89, 16, 14, 71, 16, 98, 'PCS', 'Sample inventory for Battery - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (90, 16, 15, 86, 13, 124, 'PCS', 'Sample inventory for Battery - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (91, 16, 16, 85, 10, 130, 'PCS', 'Sample inventory for Battery - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (92, 16, 17, 87, 11, 73, 'PCS', 'Sample inventory for Battery - Gudang Surabaya at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (93, 17, 13, 14, 17, 170, 'PCS', 'Sample inventory for Oil Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (94, 17, 14, 56, 15, 140, 'PCS', 'Sample inventory for Oil Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (95, 17, 15, 81, 12, 183, 'PCS', 'Sample inventory for Oil Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (96, 17, 16, 88, 11, 105, 'PCS', 'Sample inventory for Oil Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (97, 17, 17, 81, 16, 118, 'PCS', 'Sample inventory for Oil Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (98, 18, 13, 80, 17, 139, 'PCS', 'Sample inventory for Air Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (99, 18, 14, 48, 6, 106, 'PCS', 'Sample inventory for Air Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (100, 18, 15, 80, 9, 163, 'PCS', 'Sample inventory for Air Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (101, 18, 16, 10, 11, 181, 'PCS', 'Sample inventory for Air Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (102, 18, 17, 70, 19, 107, 'PCS', 'Sample inventory for Air Filter - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (103, 19, 13, 91, 5, 159, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (104, 19, 14, 25, 20, 181, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (105, 19, 15, 49, 5, 168, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (106, 19, 16, 90, 12, 58, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (107, 19, 17, 61, 9, 189, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (108, 20, 13, 39, 9, 97, 'PCS', 'Sample inventory for Track Pad - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (109, 20, 14, 88, 19, 169, 'PCS', 'Sample inventory for Track Pad - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (110, 20, 15, 56, 11, 71, 'PCS', 'Sample inventory for Track Pad - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (111, 20, 16, 26, 19, 129, 'PCS', 'Sample inventory for Track Pad - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (112, 20, 17, 41, 17, 112, 'PCS', 'Sample inventory for Track Pad - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (113, 21, 13, 14, 18, 124, 'PCS', 'Sample inventory for Battery - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (114, 21, 14, 45, 6, 144, 'PCS', 'Sample inventory for Battery - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (115, 21, 15, 100, 8, 118, 'PCS', 'Sample inventory for Battery - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (116, 21, 16, 92, 18, 139, 'PCS', 'Sample inventory for Battery - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (117, 21, 17, 1, 9, 58, 'PCS', 'Sample inventory for Battery - Gudang Bandung at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (118, 22, 13, 24, 17, 187, 'PCS', 'Sample inventory for Oil Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (119, 22, 14, 84, 8, 73, 'PCS', 'Sample inventory for Oil Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (120, 22, 15, 33, 13, 69, 'PCS', 'Sample inventory for Oil Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (121, 22, 16, 21, 6, 178, 'PCS', 'Sample inventory for Oil Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (122, 22, 17, 26, 20, 131, 'PCS', 'Sample inventory for Oil Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (123, 23, 13, 15, 19, 96, 'PCS', 'Sample inventory for Air Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (124, 23, 14, 31, 7, 123, 'PCS', 'Sample inventory for Air Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (125, 23, 15, 58, 20, 98, 'PCS', 'Sample inventory for Air Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (126, 23, 16, 82, 14, 69, 'PCS', 'Sample inventory for Air Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (127, 23, 17, 78, 9, 64, 'PCS', 'Sample inventory for Air Filter - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (128, 24, 13, 77, 17, 109, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (129, 24, 14, 64, 8, 119, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (130, 24, 15, 91, 6, 119, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (131, 24, 16, 51, 10, 73, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (132, 24, 17, 73, 9, 133, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (133, 25, 13, 16, 17, 73, 'PCS', 'Sample inventory for Track Pad - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (134, 25, 14, 9, 5, 140, 'PCS', 'Sample inventory for Track Pad - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (135, 25, 15, 50, 19, 97, 'PCS', 'Sample inventory for Track Pad - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (136, 25, 16, 88, 8, 60, 'PCS', 'Sample inventory for Track Pad - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (137, 25, 17, 28, 17, 86, 'PCS', 'Sample inventory for Track Pad - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (138, 26, 13, 64, 18, 109, 'PCS', 'Sample inventory for Battery - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (139, 26, 14, 0, 6, 73, 'PCS', 'Sample inventory for Battery - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (140, 26, 15, 16, 9, 92, 'PCS', 'Sample inventory for Battery - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (141, 26, 16, 19, 7, 127, 'PCS', 'Sample inventory for Battery - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (142, 26, 17, 57, 6, 122, 'PCS', 'Sample inventory for Battery - Gudang Medan at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (143, 27, 13, 5, 10, 193, 'PCS', 'Sample inventory for Oil Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (144, 27, 14, 55, 7, 61, 'PCS', 'Sample inventory for Oil Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (145, 27, 15, 95, 17, 67, 'PCS', 'Sample inventory for Oil Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (146, 27, 16, 85, 7, 149, 'PCS', 'Sample inventory for Oil Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (147, 27, 17, 3, 20, 78, 'PCS', 'Sample inventory for Oil Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (148, 28, 13, 78, 17, 142, 'PCS', 'Sample inventory for Air Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (149, 28, 14, 91, 8, 166, 'PCS', 'Sample inventory for Air Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (150, 28, 15, 4, 18, 57, 'PCS', 'Sample inventory for Air Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (151, 28, 16, 6, 15, 72, 'PCS', 'Sample inventory for Air Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (152, 28, 17, 55, 5, 186, 'PCS', 'Sample inventory for Air Filter - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (153, 29, 13, 29, 18, 185, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (154, 29, 14, 77, 10, 59, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (155, 29, 15, 54, 8, 134, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (156, 29, 16, 24, 6, 147, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (157, 29, 17, 61, 19, 174, 'PCS', 'Sample inventory for Hydraulic Hose - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (158, 30, 13, 34, 9, 121, 'PCS', 'Sample inventory for Track Pad - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (159, 30, 14, 34, 18, 147, 'PCS', 'Sample inventory for Track Pad - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (160, 30, 15, 48, 7, 88, 'PCS', 'Sample inventory for Track Pad - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (161, 30, 16, 39, 14, 61, 'PCS', 'Sample inventory for Track Pad - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (162, 30, 17, 7, 11, 184, 'PCS', 'Sample inventory for Track Pad - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (163, 31, 13, 40, 13, 78, 'PCS', 'Sample inventory for Battery - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (164, 31, 14, 0, 7, 72, 'PCS', 'Sample inventory for Battery - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (165, 31, 15, 6, 5, 173, 'PCS', 'Sample inventory for Battery - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (166, 31, 16, 64, 14, 138, 'PCS', 'Sample inventory for Battery - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);
INSERT INTO  (, ) VALUES (167, 31, 17, 50, 17, 57, 'PCS', 'Sample inventory for Battery - Gudang Makassar at ', 1, NULL, NULL, '2025-06-29 00:53:13', '2025-06-29 00:53:13', NULL);

-- Table structure for master_biaya_tambahan
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_biaya_tambahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_biaya` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_biaya_tambahan (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (3, 'Ongkos Kirim', 'Biaya pengiriman', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'Biaya Packing', 'Biaya packing', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'Asuransi', 'Biaya asuransi', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (6, 'Bea Cukai', 'Biaya bea cukai', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (7, 'Biaya Lainnya', 'Biaya lainnya', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);

-- Table structure for master_data_lokasi
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_data_lokasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_nama` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_initial` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_kota` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_provinsi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_negara` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_data_lokasi (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (13, 'Gudang Utama Jakarta', 'GUJ', 'Jakarta', 'DKI Jakarta', 'Indonesia', 12190, 'Jl. Sudirman No. 123, Jakarta Pusat', '2025-06-28 23:28:22', '2025-06-28 23:28:22', NULL, 1, 1, NULL);
INSERT INTO  (, ) VALUES (14, 'Gudang Surabaya', 'GSB', 'Surabaya', 'Jawa Timur', 'Indonesia', 60111, 'Jl. Ahmad Yani No. 45, Surabaya', '2025-06-28 23:28:22', '2025-06-28 23:28:22', NULL, 1, 1, NULL);
INSERT INTO  (, ) VALUES (15, 'Gudang Bandung', 'GBD', 'Bandung', 'Jawa Barat', 'Indonesia', 40111, 'Jl. Asia Afrika No. 67, Bandung', '2025-06-28 23:28:22', '2025-06-28 23:28:22', NULL, 1, 1, NULL);
INSERT INTO  (, ) VALUES (16, 'Gudang Medan', 'GMD', 'Medan', 'Sumatera Utara', 'Indonesia', 20111, 'Jl. Gatot Subroto No. 89, Medan', '2025-06-28 23:28:22', '2025-06-28 23:28:22', NULL, 1, 1, NULL);
INSERT INTO  (, ) VALUES (17, 'Gudang Makassar', 'GMK', 'Makassar', 'Sulawesi Selatan', 'Indonesia', 90111, 'Jl. Pengayoman No. 12, Makassar', '2025-06-28 23:28:22', '2025-06-28 23:28:22', NULL, 1, 1, NULL);

-- Table structure for master_jabatan
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_jabatan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_jabatan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_jabatan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `level` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_jabatan_kode_jabatan_unique` (`kode_jabatan`),
  KEY `master_jabatan_created_by_foreign` (`created_by`),
  KEY `master_jabatan_updated_by_foreign` (`updated_by`),
  KEY `master_jabatan_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_jabatan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_jabatan_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_jabatan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_jabatan (10 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'DIR', 'Direktur', 'Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan', 5, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (2, 'MGR', 'Manager', 'Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu', 4, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (3, 'SPV', 'Supervisor', 'Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian', 3, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (4, 'ADM', 'Admin', 'Administrator, bertanggung jawab atas administrasi dan data entry', 2, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (5, 'STF', 'Staff', 'Staff, bertanggung jawab atas tugas operasional sesuai bidangnya', 1, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (6, 'OPR', 'Operator', 'Operator, bertanggung jawab atas operasi mesin dan peralatan', 1, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (7, 'TKN', 'Teknisi', 'Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan', 2, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (8, 'WHR', 'Warehouse', 'Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory', 1, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (9, 'PUR', 'Purchasing', 'Staff purchasing, bertanggung jawab atas pembelian dan procurement', 2, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);
INSERT INTO  (, ) VALUES (10, 'ACC', 'Accounting', 'Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan', 2, 1, 1, NULL, NULL, '2025-06-29 00:09:48', '2025-06-29 00:09:48', NULL);

-- Table structure for master_jenis_barang
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_jenis_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_jenis_barang (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'Consumable', '2025-06-11 23:48:34', '2025-06-11 23:48:34', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (2, 'Sparepart', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'Oli & Pelumas', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'Ban', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'Tools', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);

-- Table structure for master_jenis_unit
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_jenis_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_jenis_unit (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'Excavator', 'Jenis unit excavator', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (2, 'Bulldozer', 'Jenis unit bulldozer', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'Wheel Loader', 'Jenis unit wheel loader', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'Dump Truck', 'Jenis unit dump truck', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'Crane', 'Jenis unit crane', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL);

-- Table structure for master_kelompok
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_kelompok` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_kelompok` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelompok` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_kelompok_kode_kelompok_unique` (`kode_kelompok`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_kelompok (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'BODY', 'Body Parts', 'Kelompok body parts', NULL, NULL, NULL, '2025-06-28 23:36:43', '2025-06-28 23:46:20', NULL);
INSERT INTO  (, ) VALUES (2, 'ENGINE', 'Engine Parts', 'Kelompok engine parts', NULL, NULL, NULL, '2025-06-28 23:36:43', '2025-06-28 23:46:24', NULL);
INSERT INTO  (, ) VALUES (3, 'UNDER', 'Undercarriage', 'Kelompok undercarriage', NULL, NULL, NULL, '2025-06-28 23:36:43', '2025-06-28 23:46:26', NULL);
INSERT INTO  (, ) VALUES (4, 'HYDRA', 'Hydraulic', 'Kelompok hydraulic', NULL, NULL, NULL, '2025-06-28 23:36:43', '2025-06-28 23:46:27', NULL);
INSERT INTO  (, ) VALUES (5, 'ELECT', 'Electrical', 'Kelompok electrical', NULL, NULL, NULL, '2025-06-28 23:36:43', '2025-06-28 23:46:28', NULL);

-- Table structure for master_merek
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_merek` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_merek` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_merek_kode_merek_unique` (`kode_merek`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_merek (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'LIE', 'Liebherr', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (2, 'KOM', 'Komatsu', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'CAT', 'Caterpillar', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'HIT', 'Hitachi', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'VOL', 'Volvo', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);

-- Table structure for master_posisi_barang
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_posisi_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_posisi_barang (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (3, 'Gudang Utama', 'Posisi di gudang utama', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'Gudang Sparepart', 'Posisi di gudang sparepart', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'Gudang Oli', 'Posisi di gudang oli', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (6, 'Gudang Tools', 'Posisi di gudang tools', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (7, 'Gudang Ban', 'Posisi di gudang ban', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);

-- Table structure for master_satuan
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_satuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_satuan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_satuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_satuan (4 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'KG', 'Kilogram', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', 1, NULL, NULL);
INSERT INTO  (, ) VALUES (2, 'BOX', 'Box', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'M', 'Meter', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'LTR', 'Liter', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);

-- Table structure for master_sparepart
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_sparepart` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_sparepart` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_sparepart` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
  KEY `master_sparepart_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `master_sparepart_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_jenis_id_foreign` FOREIGN KEY (`jenis_id`) REFERENCES `master_jenis_barang` (`id`),
  CONSTRAINT `master_sparepart_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `master_kelompok` (`id`),
  CONSTRAINT `master_sparepart_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_sparepart_merek_id_foreign` FOREIGN KEY (`merek_id`) REFERENCES `master_merek` (`id`),
  CONSTRAINT `master_sparepart_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`),
  CONSTRAINT `master_sparepart_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `master_sparepart_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_sparepart (30 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (2, 13, 'SPR-001-HO', 'Oil Filter - Head Office Medan', 'Standard', 'Oil filter untuk engine untuk lokasi Head Office Medan', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (3, 13, 'SPR-002-HO', 'Air Filter - Head Office Medan', 'Standard', 'Air filter untuk engine untuk lokasi Head Office Medan', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (4, 13, 'SPR-003-HO', 'Hydraulic Hose - Head Office Medan', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Head Office Medan', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (5, 13, 'SPR-004-HO', 'Track Pad - Head Office Medan', 'Standard', 'Track pad untuk undercarriage untuk lokasi Head Office Medan', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (6, 13, 'SPR-005-HO', 'Battery - Head Office Medan', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Head Office Medan', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (7, 13, 'SPR-001-GUJ', 'Oil Filter - Gudang Utama Jakarta', 'Standard', 'Oil filter untuk engine untuk lokasi Gudang Utama Jakarta', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (8, 13, 'SPR-002-GUJ', 'Air Filter - Gudang Utama Jakarta', 'Standard', 'Air filter untuk engine untuk lokasi Gudang Utama Jakarta', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (9, 13, 'SPR-003-GUJ', 'Hydraulic Hose - Gudang Utama Jakarta', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Utama Jakarta', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (10, 13, 'SPR-004-GUJ', 'Track Pad - Gudang Utama Jakarta', 'Standard', 'Track pad untuk undercarriage untuk lokasi Gudang Utama Jakarta', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (11, 13, 'SPR-005-GUJ', 'Battery - Gudang Utama Jakarta', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Gudang Utama Jakarta', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (12, 14, 'SPR-001-GSB', 'Oil Filter - Gudang Surabaya', 'Standard', 'Oil filter untuk engine untuk lokasi Gudang Surabaya', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (13, 14, 'SPR-002-GSB', 'Air Filter - Gudang Surabaya', 'Standard', 'Air filter untuk engine untuk lokasi Gudang Surabaya', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (14, 14, 'SPR-003-GSB', 'Hydraulic Hose - Gudang Surabaya', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Surabaya', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (15, 14, 'SPR-004-GSB', 'Track Pad - Gudang Surabaya', 'Standard', 'Track pad untuk undercarriage untuk lokasi Gudang Surabaya', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (16, 14, 'SPR-005-GSB', 'Battery - Gudang Surabaya', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Gudang Surabaya', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (17, 15, 'SPR-001-GBD', 'Oil Filter - Gudang Bandung', 'Standard', 'Oil filter untuk engine untuk lokasi Gudang Bandung', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (18, 15, 'SPR-002-GBD', 'Air Filter - Gudang Bandung', 'Standard', 'Air filter untuk engine untuk lokasi Gudang Bandung', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (19, 15, 'SPR-003-GBD', 'Hydraulic Hose - Gudang Bandung', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Bandung', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (20, 15, 'SPR-004-GBD', 'Track Pad - Gudang Bandung', 'Standard', 'Track pad untuk undercarriage untuk lokasi Gudang Bandung', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (21, 15, 'SPR-005-GBD', 'Battery - Gudang Bandung', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Gudang Bandung', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (22, 16, 'SPR-001-GMD', 'Oil Filter - Gudang Medan', 'Standard', 'Oil filter untuk engine untuk lokasi Gudang Medan', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (23, 16, 'SPR-002-GMD', 'Air Filter - Gudang Medan', 'Standard', 'Air filter untuk engine untuk lokasi Gudang Medan', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (24, 16, 'SPR-003-GMD', 'Hydraulic Hose - Gudang Medan', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Medan', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (25, 16, 'SPR-004-GMD', 'Track Pad - Gudang Medan', 'Standard', 'Track pad untuk undercarriage untuk lokasi Gudang Medan', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (26, 16, 'SPR-005-GMD', 'Battery - Gudang Medan', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Gudang Medan', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (27, 17, 'SPR-001-GMK', 'Oil Filter - Gudang Makassar', 'Standard', 'Oil filter untuk engine untuk lokasi Gudang Makassar', 1, 1, 1, 1, 10, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (28, 17, 'SPR-002-GMK', 'Air Filter - Gudang Makassar', 'Standard', 'Air filter untuk engine untuk lokasi Gudang Makassar', 1, 1, 1, 1, 15, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (29, 17, 'SPR-003-GMK', 'Hydraulic Hose - Gudang Makassar', '3/8 inch', 'Hydraulic hose untuk sistem hidrolik untuk lokasi Gudang Makassar', 1, 1, 1, 1, 20, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (30, 17, 'SPR-004-GMK', 'Track Pad - Gudang Makassar', 'Standard', 'Track pad untuk undercarriage untuk lokasi Gudang Makassar', 1, 1, 1, 1, 8, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);
INSERT INTO  (, ) VALUES (31, 17, 'SPR-005-GMK', 'Battery - Gudang Makassar', '12V 100Ah', 'Battery untuk sistem elektrikal untuk lokasi Gudang Makassar', 1, 1, 1, 1, 5, 1, 1, NULL, NULL, '2025-06-28 23:36:43', '2025-06-29 00:52:07', NULL);

-- Table structure for master_status_order_list
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_status_order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_status_order_list (6 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'Urgent', 'Sangat Penting', '2025-06-12 01:26:29', '2025-06-12 01:26:33', NULL, 1, 1, NULL);
INSERT INTO  (, ) VALUES (2, 'Draft', 'Status draft', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'Submitted', 'Status submitted', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'Processed to PO', 'Status processed to PO', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'Outstanding PO', 'Status outstanding PO', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (6, 'Closed', 'Status closed', '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL, NULL, NULL);

-- Table structure for master_supplier
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_supplier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `propinsi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `negara` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak_person` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_supplier (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'PT Liebherr Indonesia', 'Jl. Asia Afrika No. 100, Bandung', NULL, NULL, NULL, NULL, '022-5678901', 'info@liebherr.com', 'Rudi Hermawan', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (3, 'PT Komatsu Indonesia', 'Jl. Raya Bekasi Km. 25, Bekasi', NULL, NULL, NULL, NULL, '021-1234567', 'info@komatsu.co.id', 'Budi Santoso', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (4, 'PT Caterpillar Indonesia', 'Jl. Gatot Subroto Kav. 18, Jakarta', NULL, NULL, NULL, NULL, '021-2345678', 'info@cat.com', 'Siti Rahma', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (5, 'PT Hitachi Construction Machinery', 'Jl. Sudirman Kav. 52, Jakarta', NULL, NULL, NULL, NULL, '021-3456789', 'info@hitachi.com', 'Ahmad Rizki', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);
INSERT INTO  (, ) VALUES (6, 'PT Volvo Indonesia', 'Jl. Thamrin No. 10, Jakarta', NULL, NULL, NULL, NULL, '021-4567890', 'info@volvo.com', 'Dewi Sartika', '2025-06-28 23:36:43', NULL, '2025-06-28 23:36:43', NULL, NULL, NULL);

-- Table structure for master_unit
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `master_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `kode_unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_unit` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_merek` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_jenis_unit` bigint unsigned NOT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table master_unit (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (6, NULL, 'EXCA-001', 'Excavator Komatsu PC200', 'KOM', 1, 'SN001', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL);
INSERT INTO  (, ) VALUES (7, NULL, 'EXCA-002', 'Excavator Komatsu PC300', 'KOM', 1, 'SN002', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL);
INSERT INTO  (, ) VALUES (8, NULL, 'DOZER-001', 'Bulldozer D85', 'CAT', 2, 'SN003', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL);
INSERT INTO  (, ) VALUES (9, NULL, 'LOADER-001', 'Wheel Loader WA500', 'KOM', 3, 'SN004', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL);
INSERT INTO  (, ) VALUES (10, NULL, 'TRUCK-001', 'Dump Truck HD785', 'KOM', 4, 'SN005', NULL, '2025-06-28 23:36:43', '2025-06-28 23:36:43', NULL, NULL);

-- Table structure for migrations
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table migrations (74 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, '2014_10_12_000000_create_users_table', 1);
INSERT INTO  (, ) VALUES (2, '2014_10_12_100000_create_password_resets_table', 1);
INSERT INTO  (, ) VALUES (3, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO  (, ) VALUES (4, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO  (, ) VALUES (5, '2025_06_10_073203_create_permission_tables', 1);
INSERT INTO  (, ) VALUES (6, '2025_06_10_223825_create_configs_table', 2);
INSERT INTO  (, ) VALUES (7, '2025_06_11_223740_create_master_data_lokasi_table', 3);
INSERT INTO  (, ) VALUES (8, '2024_03_21_000001_create_master_satuan_table', 4);
INSERT INTO  (, ) VALUES (9, '2024_03_21_000002_create_master_unit_table', 5);
INSERT INTO  (, ) VALUES (11, '2025_06_11_234230_create_master_jenis_barang_table', 7);
INSERT INTO  (, ) VALUES (12, '2025_06_12_002923_create_master_posisi_barang_table', 8);
INSERT INTO  (, ) VALUES (15, '2025_06_12_003655_create_master_supplier_table', 9);
INSERT INTO  (, ) VALUES (16, '2025_06_12_010145_add_columns_to_master_posisi_barang_table', 10);
INSERT INTO  (, ) VALUES (17, '2025_06_12_010732_add_columns_to_master_supplier_table', 11);
INSERT INTO  (, ) VALUES (18, '2025_06_12_011434_create_master_status_order_list_table', 12);
INSERT INTO  (, ) VALUES (19, '2025_06_11_232356_create_master_merek_table', 13);
INSERT INTO  (, ) VALUES (20, '2025_06_12_230405_add_kode_merek_to_master_merek_table', 14);
INSERT INTO  (, ) VALUES (23, '2025_06_12_004929_update_existing_master_satuan_records', 15);
INSERT INTO  (, ) VALUES (24, '2025_06_12_231107_create_master_jenis_unit_table', 15);
INSERT INTO  (, ) VALUES (26, '2025_06_12_234024_add_deleted_at_to_master_unit_table', 16);
INSERT INTO  (, ) VALUES (27, '2025_06_12_233648_update_master_unit_table_add_foreign_keys', 17);
INSERT INTO  (, ) VALUES (28, '2025_06_12_234024_add_updated_by_to_master_jenis_unit_table', 17);
INSERT INTO  (, ) VALUES (29, '2025_06_13_003547_add_updated_by_to_master_unit_table', 17);
INSERT INTO  (, ) VALUES (30, '2025_06_13_003708_add_updated_by_to_master_unit_table', 17);
INSERT INTO  (, ) VALUES (31, '2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table', 18);
INSERT INTO  (, ) VALUES (32, '2025_06_13_004639_create_master_biaya_tambahan_table', 19);
INSERT INTO  (, ) VALUES (33, '2025_06_13_015049_add_biaya_tambahan_permissions', 19);
INSERT INTO  (, ) VALUES (34, '2025_06_13_031456_create_master_kelompok_table', 20);
INSERT INTO  (, ) VALUES (35, '2025_06_13_031457_add_kelompok_permissions', 20);
INSERT INTO  (, ) VALUES (36, '2025_06_13_032216_add_kelompok_permissions', 21);
INSERT INTO  (, ) VALUES (37, '2024_03_21_create_master_sparepart_table', 22);
INSERT INTO  (, ) VALUES (38, '2025_06_13_073433_create_activity_log_table', 23);
INSERT INTO  (, ) VALUES (39, '2025_06_13_073434_add_event_column_to_activity_log_table', 23);
INSERT INTO  (, ) VALUES (40, '2025_06_13_073435_add_batch_uuid_column_to_activity_log_table', 23);
INSERT INTO  (, ) VALUES (41, '2025_06_14_074302_remove_kode_supplier_from_master_supplier_table', 24);
INSERT INTO  (, ) VALUES (42, '2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table', 25);
INSERT INTO  (, ) VALUES (43, '2025_06_14_080827_update_sparepart_permission_name', 26);
INSERT INTO  (, ) VALUES (44, '2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table', 27);
INSERT INTO  (, ) VALUES (45, '2025_06_14_091609_add_user_tracking_to_master_tables', 28);
INSERT INTO  (, ) VALUES (46, '2025_06_14_092908_add_employee_fields_to_users_table', 29);
INSERT INTO  (, ) VALUES (47, '2025_06_14_095120_add_tracking_columns_to_users_table', 30);
INSERT INTO  (, ) VALUES (48, '2025_06_14_095318_add_deleted_at_to_users_table', 31);
INSERT INTO  (, ) VALUES (49, '2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table', 32);
INSERT INTO  (, ) VALUES (50, '2025_06_22_221129_create_permohonan_barang_table', 33);
INSERT INTO  (, ) VALUES (51, '221200_create_permohonan_barang_detail_table', 34);
INSERT INTO  (, ) VALUES (52, '2025_06_22_230627_add_signature_to_users_table', 35);
INSERT INTO  (, ) VALUES (53, '2025_06_23_001728_add_status_to_permohonan_barang_table', 36);
INSERT INTO  (, ) VALUES (54, '2025_06_23_003722_create_notifications_table', 37);
INSERT INTO  (, ) VALUES (55, '2025_01_15_000001_create_order_list_table', 38);
INSERT INTO  (, ) VALUES (56, '2025_01_15_000002_create_order_list_detail_table', 38);
INSERT INTO  (, ) VALUES (57, '2025_01_15_000003_create_order_list_work_order_table', 38);
INSERT INTO  (, ) VALUES (58, '2025_01_15_000004_create_order_list_po_table', 38);
INSERT INTO  (, ) VALUES (59, '2025_01_15_000005_add_unit_code_to_permohonan_barang_table', 39);
INSERT INTO  (, ) VALUES (60, '2025_01_15_000006_create_purchase_orders_table', 40);
INSERT INTO  (, ) VALUES (61, '2025_01_15_000007_create_purchase_order_details_table', 40);
INSERT INTO  (, ) VALUES (62, '2025_01_15_000008_create_purchase_order_order_list_table', 40);
INSERT INTO  (, ) VALUES (63, '2025_06_28_171048_create_permission_groups_table', 41);
INSERT INTO  (, ) VALUES (64, '2025_06_28_171140_add_group_id_to_permissions_table', 42);
INSERT INTO  (, ) VALUES (65, '2025_01_16_000001_add_lokasi_id_to_operational_tables', 43);
INSERT INTO  (, ) VALUES (66, '2025_06_27_111814_create_inventory_table', 44);
INSERT INTO  (, ) VALUES (67, '2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table', 45);
INSERT INTO  (, ) VALUES (68, '2025_06_28_221710_add_workflow_fields_to_order_list_table', 46);
INSERT INTO  (, ) VALUES (69, '2025_06_28_224136_update_permohonan_barang_status_enum', 47);
INSERT INTO  (, ) VALUES (70, '2025_06_29_000110_create_master_jabatan_table', 48);
INSERT INTO  (, ) VALUES (71, '2025_06_29_001007_update_users_table_add_jabatan_id', 49);
INSERT INTO  (, ) VALUES (72, '2025_06_29_010439_add_title_and_message_to_notifications_table', 50);
INSERT INTO  (, ) VALUES (73, '2025_06_29_010732_add_permohonan_barang_id_to_notifications_table', 51);
INSERT INTO  (, ) VALUES (74, '2025_06_29_011106_add_action_to_notifications_table', 52);
INSERT INTO  (, ) VALUES (75, '2025_06_29_011352_fix_notifications_id_autoincrement', 53);
INSERT INTO  (, ) VALUES (76, '2025_06_29_011700_make_data_nullable_in_notifications_table', 54);
INSERT INTO  (, ) VALUES (77, '2025_06_29_022424_fix_notifications_uuid_to_auto_increment', 55);
INSERT INTO  (, ) VALUES (78, '2025_06_29_024149_add_acknowledged_status_to_permohonan_barang', 56);
INSERT INTO  (, ) VALUES (79, '2025_06_29_025941_add_closed_fields_to_permohonan_barang_table', 57);
INSERT INTO  (, ) VALUES (80, '2025_06_29_030059_add_closed_status_to_permohonan_barang_enum', 58);

-- Table structure for model_has_permissions
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table model_has_permissions (0 records)
-- --------------------------------------------------

-- Table structure for model_has_roles
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table model_has_roles (9 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'App\\Models\\User', 1);
INSERT INTO  (, ) VALUES (2, 'App\\Models\\User', 3);
INSERT INTO  (, ) VALUES (8, 'App\\Models\\User', 5);
INSERT INTO  (, ) VALUES (6, 'App\\Models\\User', 6);
INSERT INTO  (, ) VALUES (7, 'App\\Models\\User', 7);
INSERT INTO  (, ) VALUES (2, 'App\\Models\\User', 8);
INSERT INTO  (, ) VALUES (8, 'App\\Models\\User', 9);
INSERT INTO  (, ) VALUES (6, 'App\\Models\\User', 10);
INSERT INTO  (, ) VALUES (7, 'App\\Models\\User', 11);

-- Table structure for notifications
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permohonan_barang_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` json DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  KEY `notifications_lokasi_id_foreign` (`lokasi_id`),
  KEY `notifications_permohonan_barang_id_foreign` (`permohonan_barang_id`),
  CONSTRAINT `notifications_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notifications_permohonan_barang_id_foreign` FOREIGN KEY (`permohonan_barang_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table notifications (17 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (10, 'Work Order Baru Menunggu Approval', 'Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.', 13, 'work_order', 19, 'submitted', 'App\\Models\\User', 7, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:44:53', '2025-06-29 02:44:53');
INSERT INTO  (, ) VALUES (11, 'Work Order Baru Menunggu Approval', 'Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.', 13, 'work_order', 19, 'submitted', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:44:53', '2025-06-29 02:44:53');
INSERT INTO  (, ) VALUES (12, 'Work Order Baru Menunggu Approval', 'Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.', 13, 'work_order', 19, 'submitted', 'App\\Models\\User', 6, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-ADG/25 telah di-submit oleh John Requester dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', '2025-06-29 02:45:14', '2025-06-29 02:44:53', '2025-06-29 02:45:14');
INSERT INTO  (, ) VALUES (13, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 7, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:45:20', '2025-06-29 02:45:20');
INSERT INTO  (, ) VALUES (14, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:45:20', '2025-06-29 02:45:20');
INSERT INTO  (, ) VALUES (15, 'Work Order Telah Diakui', 'Work Order 0005/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', NULL, 'acknowledged', 'App\\Models\\User', 7, '{\"url\": \"http://wms.test/work-order/20\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0005/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Testing acknowledged_at field\", \"requested_by\": \"John Requester\", \"work_order_id\": 20, \"work_order_number\": \"0005/WO-ADG/25\"}', NULL, '2025-06-29 02:47:27', '2025-06-29 02:47:27');
INSERT INTO  (, ) VALUES (16, 'Work Order Telah Diakui', 'Work Order 0005/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', NULL, 'acknowledged', 'App\\Models\\User', 8, '{\"url\": \"http://wms.test/work-order/20\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0005/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Testing acknowledged_at field\", \"requested_by\": \"John Requester\", \"work_order_id\": 20, \"work_order_number\": \"0005/WO-ADG/25\"}', NULL, '2025-06-29 02:47:27', '2025-06-29 02:47:27');
INSERT INTO  (, ) VALUES (17, 'Work Order Telah Diakui', 'Work Order 0006/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', NULL, 'acknowledged', 'App\\Models\\User', 7, '{\"url\": \"http://wms.test/work-order/21\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0006/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Testing acknowledged_at field fix\", \"requested_by\": \"John Requester\", \"work_order_id\": 21, \"work_order_number\": \"0006/WO-ADG/25\"}', NULL, '2025-06-29 02:48:25', '2025-06-29 02:48:25');
INSERT INTO  (, ) VALUES (18, 'Work Order Telah Diakui', 'Work Order 0006/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', NULL, 'acknowledged', 'App\\Models\\User', 8, '{\"url\": \"http://wms.test/work-order/21\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0006/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Testing acknowledged_at field fix\", \"requested_by\": \"John Requester\", \"work_order_id\": 21, \"work_order_number\": \"0006/WO-ADG/25\"}', NULL, '2025-06-29 02:48:25', '2025-06-29 02:48:25');
INSERT INTO  (, ) VALUES (19, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 7, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', '2025-06-29 02:51:11', '2025-06-29 02:50:42', '2025-06-29 02:51:11');
INSERT INTO  (, ) VALUES (20, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:50:42', '2025-06-29 02:50:42');
INSERT INTO  (, ) VALUES (21, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 7, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:53:01', '2025-06-29 02:53:01');
INSERT INTO  (, ) VALUES (22, 'Work Order Telah Diakui', 'Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.', 13, 'work_order', 19, 'acknowledged', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"acknowledged\", \"status\": \"acknowledged\", \"message\": \"Work Order 0001/WO-ADG/25 telah diakui oleh Sarah Acknowledger dan siap untuk approval.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 02:53:01', '2025-06-29 02:53:01');
INSERT INTO  (, ) VALUES (23, 'Work Order Telah Disetujui', 'Work Order 9998/WO-ADG/25 telah disetujui.', 13, 'work_order', 24, 'approved', 'App\\Models\\User', 8, '{\"url\": \"http://wms.test/work-order/24\", \"type\": \"approved\", \"status\": \"approved\", \"message\": \"Work Order 9998/WO-ADG/25 telah disetujui.\", \"keperluan\": \"Test WO for Mike approve\", \"requested_by\": \"John Requester\", \"work_order_id\": 24, \"work_order_number\": \"9998/WO-ADG/25\"}', NULL, '2025-06-29 02:56:25', '2025-06-29 02:56:25');
INSERT INTO  (, ) VALUES (24, 'Work Order Telah Ditutup', 'Work Order 9998/WO-ADG/25 telah ditutup.', 13, 'work_order', 24, 'closed', 'App\\Models\\User', 5, '{\"url\": \"http://wms.test/work-order/24\", \"type\": \"closed\", \"status\": \"closed\", \"message\": \"Work Order 9998/WO-ADG/25 telah ditutup.\", \"keperluan\": \"Test WO for Mike approve\", \"requested_by\": \"John Requester\", \"work_order_id\": 24, \"work_order_number\": \"9998/WO-ADG/25\"}', NULL, '2025-06-29 03:01:50', '2025-06-29 03:01:50');
INSERT INTO  (, ) VALUES (25, 'Work Order Telah Disetujui', 'Work Order 0001/WO-ADG/25 telah disetujui.', 13, 'work_order', 19, 'approved', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"approved\", \"status\": \"approved\", \"message\": \"Work Order 0001/WO-ADG/25 telah disetujui.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 03:02:31', '2025-06-29 03:02:31');
INSERT INTO  (, ) VALUES (26, 'Work Order Telah Disetujui', 'Work Order 0001/WO-ADG/25 telah disetujui.', 13, 'work_order', 19, 'approved', 'App\\Models\\User', 8, '{\"url\": \"https://wms.test/work-order/19\", \"type\": \"approved\", \"status\": \"approved\", \"message\": \"Work Order 0001/WO-ADG/25 telah disetujui.\", \"keperluan\": \"Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)\", \"requested_by\": \"John Requester\", \"work_order_id\": 19, \"work_order_number\": \"0001/WO-ADG/25\"}', NULL, '2025-06-29 03:06:04', '2025-06-29 03:06:04');

-- Table structure for order_list
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `nomor_ol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('urgent','normal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` enum('draft','processed_to_po','outstanding_po','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `tanggal_ol` date NOT NULL,
  `masa_aktif` date NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_list_nomor_ol_unique` (`nomor_ol`),
  KEY `order_list_created_by_foreign` (`created_by`),
  KEY `order_list_updated_by_foreign` (`updated_by`),
  KEY `order_list_deleted_by_foreign` (`deleted_by`),
  KEY `order_list_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `order_list_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table order_list (0 records)
-- --------------------------------------------------

-- Table structure for order_list_detail
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `order_list_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_permintaan` int NOT NULL,
  `qty_po` int NOT NULL DEFAULT '0',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_detail_order_list_id_foreign` (`order_list_id`),
  KEY `order_list_detail_sparepart_id_foreign` (`sparepart_id`),
  KEY `order_list_detail_created_by_foreign` (`created_by`),
  KEY `order_list_detail_updated_by_foreign` (`updated_by`),
  KEY `order_list_detail_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `order_list_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table order_list_detail (0 records)
-- --------------------------------------------------

-- Table structure for order_list_po
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `order_list_po` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint unsigned NOT NULL,
  `order_list_detail_id` bigint unsigned NOT NULL,
  `nomor_po` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty_po` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_po_order_list_id_foreign` (`order_list_id`),
  KEY `order_list_po_order_list_detail_id_foreign` (`order_list_detail_id`),
  CONSTRAINT `order_list_po_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_po_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table order_list_po (0 records)
-- --------------------------------------------------

-- Table structure for order_list_work_order
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `order_list_work_order` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint unsigned NOT NULL,
  `permohonan_barang_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_list_work_order_order_list_id_permohonan_barang_id_unique` (`order_list_id`,`permohonan_barang_id`),
  KEY `order_list_work_order_permohonan_barang_id_foreign` (`permohonan_barang_id`),
  CONSTRAINT `order_list_work_order_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_work_order_permohonan_barang_id_foreign` FOREIGN KEY (`permohonan_barang_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table order_list_work_order (0 records)
-- --------------------------------------------------

-- Table structure for password_resets
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table password_resets (0 records)
-- --------------------------------------------------

-- Table structure for permission_groups
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `permission_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_groups_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table permission_groups (7 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'dashboard', 'Dashboard', 'Dashboard dan laporan utama sistem', 'home', 1, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (2, 'user_management', 'Manajemen User', 'Pengelolaan user, role, dan permission', 'users', 2, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (3, 'operations', 'Operasi', 'Work Order, Order List, dan Purchase Order', 'clipboard', 3, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (4, 'inventory', 'Inventory', 'Pengelolaan inventory dan sparepart', 'package', 4, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (5, 'master_data', 'Master Data', 'Data master sistem (lokasi, unit, supplier, dll)', 'database', 5, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (6, 'system', 'Sistem', 'Pengaturan sistem dan aktivitas', 'settings', 6, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO  (, ) VALUES (7, 'legacy', 'Legacy', 'Permission lama yang belum dikelompokkan', 'archive', 99, '2025-06-28 23:17:11', '2025-06-28 23:17:11');

-- Table structure for permissions
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `group_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`),
  KEY `permissions_group_id_foreign` (`group_id`),
  CONSTRAINT `permissions_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `permission_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table permissions (119 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'view_users', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (2, 'create_users', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (3, 'edit_users', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (4, 'delete_users', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (5, 'view_roles', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (6, 'create_roles', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (7, 'edit_roles', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (8, 'delete_roles', 'web', 2, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (9, 'view_products', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (10, 'create_products', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (11, 'edit_products', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (12, 'delete_products', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (13, 'view_categories', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (14, 'create_categories', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (15, 'edit_categories', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (16, 'delete_categories', 'web', 7, '2025-06-10 15:16:26', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (17, 'view_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (18, 'create_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (19, 'edit_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (20, 'delete_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (22, 'manage_configs', 'web', 6, '2025-06-10 22:41:02', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (23, 'view_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (24, 'create_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (25, 'edit_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (26, 'delete_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (27, 'view_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (28, 'create_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (29, 'edit_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (30, 'delete_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (31, 'view_unit', 'web', 5, '2025-06-11 23:17:23', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (32, 'create_unit', 'web', 5, '2025-06-11 23:17:23', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (33, 'edit_unit', 'web', 5, '2025-06-11 23:17:23', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (34, 'delete_unit', 'web', 5, '2025-06-11 23:17:23', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (35, 'view_merek', 'web', 5, '2025-06-11 23:26:45', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (36, 'create_merek', 'web', 5, '2025-06-11 23:26:45', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (37, 'edit_merek', 'web', 5, '2025-06-11 23:26:45', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (38, 'delete_merek', 'web', 5, '2025-06-11 23:26:45', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (39, 'view_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (40, 'create_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (41, 'edit_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (42, 'delete_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (43, 'view_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (44, 'create_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (45, 'edit_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (46, 'delete_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (47, 'view_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (48, 'create_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (49, 'edit_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (50, 'delete_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (51, 'view_dashboard', 'web', 1, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (52, 'view_settings', 'web', 6, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (53, 'edit_settings', 'web', 6, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (54, 'view_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (55, 'create_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (56, 'edit_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (57, 'delete_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (58, 'view_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (59, 'create_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (60, 'edit_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (61, 'delete_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (66, 'view_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (67, 'create_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (68, 'edit_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (69, 'delete_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (74, 'view_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (75, 'create_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (76, 'edit_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (77, 'delete_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (78, 'view_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (79, 'create_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (80, 'edit_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (81, 'delete_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (82, 'view_activities', 'web', 6, '2025-06-13 08:05:47', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (83, 'view_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (84, 'create_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (85, 'edit_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (86, 'delete_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (87, 'view_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (88, 'create_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (89, 'edit_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (90, 'delete_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (91, 'acknowledge_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (92, 'approve_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (93, 'view_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (94, 'create_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (95, 'edit_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (96, 'delete_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (97, 'submit_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (98, 'cancel_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (99, 'close_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (100, 'add_po_info_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (101, 'purchase-order-list', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (102, 'purchase-order-create', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (103, 'purchase-order-edit', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (104, 'purchase-order-delete', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (105, 'purchase-order-approve', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (106, 'purchase-order-submit', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (107, 'purchase-order-process', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (108, 'purchase-order-close', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (109, 'purchase-order-cancel', 'web', 3, '2025-06-25 04:45:29', '2025-06-28 23:17:11');
INSERT INTO  (, ) VALUES (111, 'submit_work_order', 'web', NULL, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO  (, ) VALUES (112, 'close_work_order', 'web', NULL, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO  (, ) VALUES (113, 'cancel_work_order', 'web', NULL, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO  (, ) VALUES (114, 'reject_work_order', 'web', NULL, '2025-06-28 23:27:59', '2025-06-28 23:27:59');
INSERT INTO  (, ) VALUES (115, 'view_inventory', 'web', NULL, '2025-06-28 23:30:43', '2025-06-28 23:30:43');
INSERT INTO  (, ) VALUES (116, 'create_inventory', 'web', NULL, '2025-06-28 23:30:43', '2025-06-28 23:30:43');
INSERT INTO  (, ) VALUES (117, 'edit_inventory', 'web', NULL, '2025-06-28 23:30:43', '2025-06-28 23:30:43');
INSERT INTO  (, ) VALUES (118, 'delete_inventory', 'web', NULL, '2025-06-28 23:30:43', '2025-06-28 23:30:43');
INSERT INTO  (, ) VALUES (119, 'create_purchase_order', 'web', NULL, '2025-06-28 23:36:25', '2025-06-28 23:36:25');
INSERT INTO  (, ) VALUES (120, 'view_purchase_order', 'web', NULL, '2025-06-28 23:36:25', '2025-06-28 23:36:25');
INSERT INTO  (, ) VALUES (121, 'edit_purchase_order', 'web', NULL, '2025-06-28 23:36:25', '2025-06-28 23:36:25');
INSERT INTO  (, ) VALUES (122, 'acknowledge_order_list', 'web', NULL, '2025-06-28 23:36:25', '2025-06-28 23:36:25');
INSERT INTO  (, ) VALUES (123, 'acknowledge_purchase_order', 'web', NULL, '2025-06-28 23:36:25', '2025-06-28 23:36:25');
INSERT INTO  (, ) VALUES (124, 'approve_order_list', 'web', NULL, '2025-06-28 23:36:26', '2025-06-28 23:36:26');
INSERT INTO  (, ) VALUES (125, 'approve_purchase_order', 'web', NULL, '2025-06-28 23:36:26', '2025-06-28 23:36:26');
INSERT INTO  (, ) VALUES (126, 'view_jabatan', 'web', NULL, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO  (, ) VALUES (127, 'create_jabatan', 'web', NULL, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO  (, ) VALUES (128, 'edit_jabatan', 'web', NULL, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO  (, ) VALUES (129, 'delete_jabatan', 'web', NULL, '2025-06-29 00:09:38', '2025-06-29 00:09:38');

-- Table structure for permohonan_barang
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `permohonan_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `tanggal_periode` date NOT NULL,
  `keperluan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `periode_bulan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nomor_permohonan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `requested_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `requested_by_user_id` bigint unsigned DEFAULT NULL,
  `requested_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `acknowledged_by_user_id` bigint unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `approved_by` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `approved_by_user_id` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `closed_by` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','cancelled','closed') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `unit_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cancelled_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_permohonan` (`nomor_permohonan`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  KEY `permohonan_barang_lokasi_id_foreign` (`lokasi_id`),
  KEY `permohonan_barang_requested_by_user_id_foreign` (`requested_by_user_id`),
  KEY `permohonan_barang_acknowledged_by_user_id_foreign` (`acknowledged_by_user_id`),
  KEY `permohonan_barang_approved_by_user_id_foreign` (`approved_by_user_id`),
  CONSTRAINT `permohonan_barang_acknowledged_by_user_id_foreign` FOREIGN KEY (`acknowledged_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_approved_by_user_id_foreign` FOREIGN KEY (`approved_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_3` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_requested_by_user_id_foreign` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Data for table permohonan_barang (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (19, 13, '2025-06-29', 'Permintaan barang untuk unit Excavator Komatsu PC200 (EXCA-001)', 'Juni 2025', '0001/WO-ADG/25', 'John Requester', 5, '2025-06-29 02:44:42', 'Sarah Acknowledger', 6, '2025-06-29 02:53:01', 'Mike Approver', 7, '2025-06-29 03:06:04', NULL, NULL, 'approved', 'EXCA-001', NULL, 5, 7, NULL, '2025-06-29 02:44:42', '2025-06-29 03:06:04', NULL);
INSERT INTO  (, ) VALUES (23, 13, '2025-06-29', 'Test WO for approve', NULL, '9999/WO-ADG/25', 'Test User', 1, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'acknowledged', NULL, NULL, 1, NULL, NULL, '2025-06-29 02:55:54', '2025-06-29 02:55:54', NULL);
INSERT INTO  (, ) VALUES (24, 13, '2025-06-29', 'Test WO for Mike approve', NULL, '9998/WO-ADG/25', 'John Requester', 5, NULL, NULL, NULL, NULL, 'Mike Approver', 7, '2025-06-29 02:56:25', 'Mike Approver', '2025-06-29 03:01:50', 'closed', NULL, NULL, 5, 7, NULL, '2025-06-29 02:56:05', '2025-06-29 03:01:50', NULL);
INSERT INTO  (, ) VALUES (25, 13, '2025-06-29', 'Test WO for close', NULL, '9997/WO-ADG/25', 'John Requester', 5, NULL, NULL, NULL, NULL, 'Mike Approver', 7, '2025-06-29 03:02:08', NULL, NULL, 'approved', NULL, NULL, 5, NULL, NULL, '2025-06-29 03:02:08', '2025-06-29 03:02:08', NULL);
INSERT INTO  (, ) VALUES (26, 13, '2025-06-29', 'Test WO for approve from show view', NULL, '9996/WO-ADG/25', 'John Requester', 5, NULL, NULL, NULL, NULL, NULL, 7, NULL, NULL, NULL, 'submitted', NULL, NULL, 5, NULL, NULL, '2025-06-29 03:05:40', '2025-06-29 03:05:40', NULL);

-- Table structure for permohonan_barang_detail
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `permohonan_barang_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint unsigned NOT NULL,
  `no_item` int NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sisa_barang` int NOT NULL DEFAULT '0',
  `jumlah_permintaan` int NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permohonan_barang_detail_permohonan_id_foreign` (`permohonan_id`),
  KEY `permohonan_barang_detail_sparepart_id_foreign` (`sparepart_id`),
  KEY `permohonan_barang_detail_created_by_foreign` (`created_by`),
  KEY `permohonan_barang_detail_updated_by_foreign` (`updated_by`),
  KEY `permohonan_barang_detail_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `permohonan_barang_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table permohonan_barang_detail (1 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (22, 19, 2, 3, 'SPR-002-HO', 'Air Filter - Head Office Medan', 'Liebherr', 48, 3, 'Test', 5, NULL, NULL, '2025-06-29 02:44:42', '2025-06-29 02:44:42', NULL);

-- Table structure for personal_access_tokens
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table personal_access_tokens (0 records)
-- --------------------------------------------------

-- Table structure for purchase_order_details
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `purchase_order_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty_requested` int NOT NULL,
  `qty_ordered` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_details_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `purchase_order_details_created_by_foreign` (`created_by`),
  KEY `purchase_order_details_updated_by_foreign` (`updated_by`),
  KEY `purchase_order_details_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `purchase_order_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_details_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table purchase_order_details (0 records)
-- --------------------------------------------------

-- Table structure for purchase_order_order_list
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `purchase_order_order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint unsigned NOT NULL,
  `order_list_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_order_order_list_purchase_order_id_order_list_id_unique` (`purchase_order_id`,`order_list_id`),
  KEY `purchase_order_order_list_order_list_id_foreign` (`order_list_id`),
  CONSTRAINT `purchase_order_order_list_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_order_list_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table purchase_order_order_list (0 records)
-- --------------------------------------------------

-- Table structure for purchase_orders
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `purchase_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `nomor_po` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_po` date NOT NULL,
  `tanggal_dibutuhkan` date NOT NULL,
  `status` enum('draft','submitted','pending_approval','approved','rejected','processed','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_orders_nomor_po_unique` (`nomor_po`),
  KEY `purchase_orders_supplier_id_foreign` (`supplier_id`),
  KEY `purchase_orders_created_by_foreign` (`created_by`),
  KEY `purchase_orders_updated_by_foreign` (`updated_by`),
  KEY `purchase_orders_deleted_by_foreign` (`deleted_by`),
  KEY `purchase_orders_approved_by_foreign` (`approved_by`),
  KEY `purchase_orders_rejected_by_foreign` (`rejected_by`),
  KEY `purchase_orders_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `purchase_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table purchase_orders (0 records)
-- --------------------------------------------------

-- Table structure for role_has_permissions
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table role_has_permissions (261 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 1);
INSERT INTO  (, ) VALUES (2, 1);
INSERT INTO  (, ) VALUES (3, 1);
INSERT INTO  (, ) VALUES (4, 1);
INSERT INTO  (, ) VALUES (5, 1);
INSERT INTO  (, ) VALUES (6, 1);
INSERT INTO  (, ) VALUES (7, 1);
INSERT INTO  (, ) VALUES (8, 1);
INSERT INTO  (, ) VALUES (9, 1);
INSERT INTO  (, ) VALUES (10, 1);
INSERT INTO  (, ) VALUES (11, 1);
INSERT INTO  (, ) VALUES (12, 1);
INSERT INTO  (, ) VALUES (13, 1);
INSERT INTO  (, ) VALUES (14, 1);
INSERT INTO  (, ) VALUES (15, 1);
INSERT INTO  (, ) VALUES (16, 1);
INSERT INTO  (, ) VALUES (17, 1);
INSERT INTO  (, ) VALUES (18, 1);
INSERT INTO  (, ) VALUES (19, 1);
INSERT INTO  (, ) VALUES (20, 1);
INSERT INTO  (, ) VALUES (22, 1);
INSERT INTO  (, ) VALUES (23, 1);
INSERT INTO  (, ) VALUES (24, 1);
INSERT INTO  (, ) VALUES (25, 1);
INSERT INTO  (, ) VALUES (26, 1);
INSERT INTO  (, ) VALUES (27, 1);
INSERT INTO  (, ) VALUES (28, 1);
INSERT INTO  (, ) VALUES (29, 1);
INSERT INTO  (, ) VALUES (30, 1);
INSERT INTO  (, ) VALUES (31, 1);
INSERT INTO  (, ) VALUES (32, 1);
INSERT INTO  (, ) VALUES (33, 1);
INSERT INTO  (, ) VALUES (34, 1);
INSERT INTO  (, ) VALUES (35, 1);
INSERT INTO  (, ) VALUES (36, 1);
INSERT INTO  (, ) VALUES (37, 1);
INSERT INTO  (, ) VALUES (38, 1);
INSERT INTO  (, ) VALUES (39, 1);
INSERT INTO  (, ) VALUES (40, 1);
INSERT INTO  (, ) VALUES (41, 1);
INSERT INTO  (, ) VALUES (42, 1);
INSERT INTO  (, ) VALUES (43, 1);
INSERT INTO  (, ) VALUES (44, 1);
INSERT INTO  (, ) VALUES (45, 1);
INSERT INTO  (, ) VALUES (46, 1);
INSERT INTO  (, ) VALUES (47, 1);
INSERT INTO  (, ) VALUES (48, 1);
INSERT INTO  (, ) VALUES (49, 1);
INSERT INTO  (, ) VALUES (50, 1);
INSERT INTO  (, ) VALUES (51, 1);
INSERT INTO  (, ) VALUES (52, 1);
INSERT INTO  (, ) VALUES (53, 1);
INSERT INTO  (, ) VALUES (54, 1);
INSERT INTO  (, ) VALUES (55, 1);
INSERT INTO  (, ) VALUES (56, 1);
INSERT INTO  (, ) VALUES (57, 1);
INSERT INTO  (, ) VALUES (58, 1);
INSERT INTO  (, ) VALUES (59, 1);
INSERT INTO  (, ) VALUES (60, 1);
INSERT INTO  (, ) VALUES (61, 1);
INSERT INTO  (, ) VALUES (66, 1);
INSERT INTO  (, ) VALUES (67, 1);
INSERT INTO  (, ) VALUES (68, 1);
INSERT INTO  (, ) VALUES (69, 1);
INSERT INTO  (, ) VALUES (74, 1);
INSERT INTO  (, ) VALUES (75, 1);
INSERT INTO  (, ) VALUES (76, 1);
INSERT INTO  (, ) VALUES (77, 1);
INSERT INTO  (, ) VALUES (78, 1);
INSERT INTO  (, ) VALUES (79, 1);
INSERT INTO  (, ) VALUES (80, 1);
INSERT INTO  (, ) VALUES (81, 1);
INSERT INTO  (, ) VALUES (82, 1);
INSERT INTO  (, ) VALUES (83, 1);
INSERT INTO  (, ) VALUES (84, 1);
INSERT INTO  (, ) VALUES (85, 1);
INSERT INTO  (, ) VALUES (86, 1);
INSERT INTO  (, ) VALUES (87, 1);
INSERT INTO  (, ) VALUES (88, 1);
INSERT INTO  (, ) VALUES (89, 1);
INSERT INTO  (, ) VALUES (90, 1);
INSERT INTO  (, ) VALUES (91, 1);
INSERT INTO  (, ) VALUES (92, 1);
INSERT INTO  (, ) VALUES (93, 1);
INSERT INTO  (, ) VALUES (94, 1);
INSERT INTO  (, ) VALUES (95, 1);
INSERT INTO  (, ) VALUES (96, 1);
INSERT INTO  (, ) VALUES (97, 1);
INSERT INTO  (, ) VALUES (98, 1);
INSERT INTO  (, ) VALUES (99, 1);
INSERT INTO  (, ) VALUES (100, 1);
INSERT INTO  (, ) VALUES (101, 1);
INSERT INTO  (, ) VALUES (102, 1);
INSERT INTO  (, ) VALUES (103, 1);
INSERT INTO  (, ) VALUES (104, 1);
INSERT INTO  (, ) VALUES (105, 1);
INSERT INTO  (, ) VALUES (106, 1);
INSERT INTO  (, ) VALUES (107, 1);
INSERT INTO  (, ) VALUES (108, 1);
INSERT INTO  (, ) VALUES (109, 1);
INSERT INTO  (, ) VALUES (115, 1);
INSERT INTO  (, ) VALUES (116, 1);
INSERT INTO  (, ) VALUES (117, 1);
INSERT INTO  (, ) VALUES (118, 1);
INSERT INTO  (, ) VALUES (126, 1);
INSERT INTO  (, ) VALUES (127, 1);
INSERT INTO  (, ) VALUES (128, 1);
INSERT INTO  (, ) VALUES (129, 1);
INSERT INTO  (, ) VALUES (1, 2);
INSERT INTO  (, ) VALUES (2, 2);
INSERT INTO  (, ) VALUES (3, 2);
INSERT INTO  (, ) VALUES (4, 2);
INSERT INTO  (, ) VALUES (5, 2);
INSERT INTO  (, ) VALUES (6, 2);
INSERT INTO  (, ) VALUES (7, 2);
INSERT INTO  (, ) VALUES (8, 2);
INSERT INTO  (, ) VALUES (17, 2);
INSERT INTO  (, ) VALUES (27, 2);
INSERT INTO  (, ) VALUES (28, 2);
INSERT INTO  (, ) VALUES (29, 2);
INSERT INTO  (, ) VALUES (30, 2);
INSERT INTO  (, ) VALUES (43, 2);
INSERT INTO  (, ) VALUES (44, 2);
INSERT INTO  (, ) VALUES (45, 2);
INSERT INTO  (, ) VALUES (46, 2);
INSERT INTO  (, ) VALUES (47, 2);
INSERT INTO  (, ) VALUES (48, 2);
INSERT INTO  (, ) VALUES (49, 2);
INSERT INTO  (, ) VALUES (50, 2);
INSERT INTO  (, ) VALUES (51, 2);
INSERT INTO  (, ) VALUES (52, 2);
INSERT INTO  (, ) VALUES (53, 2);
INSERT INTO  (, ) VALUES (54, 2);
INSERT INTO  (, ) VALUES (55, 2);
INSERT INTO  (, ) VALUES (56, 2);
INSERT INTO  (, ) VALUES (57, 2);
INSERT INTO  (, ) VALUES (87, 2);
INSERT INTO  (, ) VALUES (88, 2);
INSERT INTO  (, ) VALUES (89, 2);
INSERT INTO  (, ) VALUES (90, 2);
INSERT INTO  (, ) VALUES (91, 2);
INSERT INTO  (, ) VALUES (92, 2);
INSERT INTO  (, ) VALUES (93, 2);
INSERT INTO  (, ) VALUES (94, 2);
INSERT INTO  (, ) VALUES (95, 2);
INSERT INTO  (, ) VALUES (96, 2);
INSERT INTO  (, ) VALUES (98, 2);
INSERT INTO  (, ) VALUES (99, 2);
INSERT INTO  (, ) VALUES (100, 2);
INSERT INTO  (, ) VALUES (101, 2);
INSERT INTO  (, ) VALUES (102, 2);
INSERT INTO  (, ) VALUES (103, 2);
INSERT INTO  (, ) VALUES (104, 2);
INSERT INTO  (, ) VALUES (105, 2);
INSERT INTO  (, ) VALUES (106, 2);
INSERT INTO  (, ) VALUES (107, 2);
INSERT INTO  (, ) VALUES (108, 2);
INSERT INTO  (, ) VALUES (109, 2);
INSERT INTO  (, ) VALUES (111, 2);
INSERT INTO  (, ) VALUES (112, 2);
INSERT INTO  (, ) VALUES (113, 2);
INSERT INTO  (, ) VALUES (114, 2);
INSERT INTO  (, ) VALUES (115, 2);
INSERT INTO  (, ) VALUES (116, 2);
INSERT INTO  (, ) VALUES (117, 2);
INSERT INTO  (, ) VALUES (118, 2);
INSERT INTO  (, ) VALUES (126, 2);
INSERT INTO  (, ) VALUES (127, 2);
INSERT INTO  (, ) VALUES (128, 2);
INSERT INTO  (, ) VALUES (129, 2);
INSERT INTO  (, ) VALUES (23, 6);
INSERT INTO  (, ) VALUES (27, 6);
INSERT INTO  (, ) VALUES (31, 6);
INSERT INTO  (, ) VALUES (35, 6);
INSERT INTO  (, ) VALUES (39, 6);
INSERT INTO  (, ) VALUES (43, 6);
INSERT INTO  (, ) VALUES (47, 6);
INSERT INTO  (, ) VALUES (54, 6);
INSERT INTO  (, ) VALUES (58, 6);
INSERT INTO  (, ) VALUES (66, 6);
INSERT INTO  (, ) VALUES (74, 6);
INSERT INTO  (, ) VALUES (78, 6);
INSERT INTO  (, ) VALUES (82, 6);
INSERT INTO  (, ) VALUES (87, 6);
INSERT INTO  (, ) VALUES (88, 6);
INSERT INTO  (, ) VALUES (89, 6);
INSERT INTO  (, ) VALUES (91, 6);
INSERT INTO  (, ) VALUES (93, 6);
INSERT INTO  (, ) VALUES (94, 6);
INSERT INTO  (, ) VALUES (95, 6);
INSERT INTO  (, ) VALUES (98, 6);
INSERT INTO  (, ) VALUES (111, 6);
INSERT INTO  (, ) VALUES (115, 6);
INSERT INTO  (, ) VALUES (116, 6);
INSERT INTO  (, ) VALUES (117, 6);
INSERT INTO  (, ) VALUES (118, 6);
INSERT INTO  (, ) VALUES (120, 6);
INSERT INTO  (, ) VALUES (122, 6);
INSERT INTO  (, ) VALUES (123, 6);
INSERT INTO  (, ) VALUES (23, 7);
INSERT INTO  (, ) VALUES (27, 7);
INSERT INTO  (, ) VALUES (31, 7);
INSERT INTO  (, ) VALUES (35, 7);
INSERT INTO  (, ) VALUES (39, 7);
INSERT INTO  (, ) VALUES (43, 7);
INSERT INTO  (, ) VALUES (47, 7);
INSERT INTO  (, ) VALUES (54, 7);
INSERT INTO  (, ) VALUES (58, 7);
INSERT INTO  (, ) VALUES (66, 7);
INSERT INTO  (, ) VALUES (74, 7);
INSERT INTO  (, ) VALUES (78, 7);
INSERT INTO  (, ) VALUES (82, 7);
INSERT INTO  (, ) VALUES (87, 7);
INSERT INTO  (, ) VALUES (88, 7);
INSERT INTO  (, ) VALUES (89, 7);
INSERT INTO  (, ) VALUES (91, 7);
INSERT INTO  (, ) VALUES (92, 7);
INSERT INTO  (, ) VALUES (93, 7);
INSERT INTO  (, ) VALUES (94, 7);
INSERT INTO  (, ) VALUES (95, 7);
INSERT INTO  (, ) VALUES (98, 7);
INSERT INTO  (, ) VALUES (99, 7);
INSERT INTO  (, ) VALUES (101, 7);
INSERT INTO  (, ) VALUES (102, 7);
INSERT INTO  (, ) VALUES (103, 7);
INSERT INTO  (, ) VALUES (105, 7);
INSERT INTO  (, ) VALUES (106, 7);
INSERT INTO  (, ) VALUES (107, 7);
INSERT INTO  (, ) VALUES (108, 7);
INSERT INTO  (, ) VALUES (109, 7);
INSERT INTO  (, ) VALUES (111, 7);
INSERT INTO  (, ) VALUES (112, 7);
INSERT INTO  (, ) VALUES (113, 7);
INSERT INTO  (, ) VALUES (115, 7);
INSERT INTO  (, ) VALUES (116, 7);
INSERT INTO  (, ) VALUES (117, 7);
INSERT INTO  (, ) VALUES (118, 7);
INSERT INTO  (, ) VALUES (120, 7);
INSERT INTO  (, ) VALUES (124, 7);
INSERT INTO  (, ) VALUES (125, 7);
INSERT INTO  (, ) VALUES (23, 8);
INSERT INTO  (, ) VALUES (27, 8);
INSERT INTO  (, ) VALUES (31, 8);
INSERT INTO  (, ) VALUES (35, 8);
INSERT INTO  (, ) VALUES (39, 8);
INSERT INTO  (, ) VALUES (43, 8);
INSERT INTO  (, ) VALUES (47, 8);
INSERT INTO  (, ) VALUES (54, 8);
INSERT INTO  (, ) VALUES (58, 8);
INSERT INTO  (, ) VALUES (66, 8);
INSERT INTO  (, ) VALUES (74, 8);
INSERT INTO  (, ) VALUES (78, 8);
INSERT INTO  (, ) VALUES (87, 8);
INSERT INTO  (, ) VALUES (88, 8);
INSERT INTO  (, ) VALUES (89, 8);
INSERT INTO  (, ) VALUES (93, 8);
INSERT INTO  (, ) VALUES (94, 8);
INSERT INTO  (, ) VALUES (95, 8);
INSERT INTO  (, ) VALUES (119, 8);
INSERT INTO  (, ) VALUES (120, 8);
INSERT INTO  (, ) VALUES (121, 8);

-- Table structure for roles
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table roles (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'super-admin', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO  (, ) VALUES (2, 'admin', 'web', '2025-06-10 15:16:26', '2025-06-10 15:16:26');
INSERT INTO  (, ) VALUES (6, 'supervisor', 'web', '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO  (, ) VALUES (7, 'manager', 'web', '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO  (, ) VALUES (8, 'staff-request', 'web', '2025-06-28 23:36:25', '2025-06-28 23:36:25');

-- Table structure for users
-- --------------------------------------------------
DROP TABLE IF EXISTS ;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jabatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan_id` bigint unsigned DEFAULT NULL,
  `id_lokasi` bigint unsigned DEFAULT NULL,
  `is_attn` tinyint(1) NOT NULL DEFAULT '0',
  `signature` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_id_lokasi_foreign` (`id_lokasi`),
  KEY `users_created_by_foreign` (`created_by`),
  KEY `users_updated_by_foreign` (`updated_by`),
  KEY `users_deleted_by_foreign` (`deleted_by`),
  KEY `users_jabatan_id_foreign` (`jabatan_id`),
  CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_id_lokasi_foreign` FOREIGN KEY (`id_lokasi`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `master_jabatan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data for table users (5 records)
-- --------------------------------------------------
INSERT INTO  (, ) VALUES (1, 'Super Admin', 'admin@admin.com', '2025-06-10 15:16:26', '$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy', 'FoH9CDbli4UIcLOG9rEvpD47AecPELxXXS65oNCCgDSANa9hH4MSoACWERlH', NULL, NULL, NULL, '2025-06-10 15:16:26', '2025-06-29 00:12:03', 'SPV', 3, NULL, 1, 'signatures/1750633824_Super Admin.png', NULL);
INSERT INTO  (, ) VALUES (5, 'John Requester', 'requester@test.com', NULL, '$2y$10$kOIB9byAUKx0MJvLyPPgB.54tDIgKFWFZqez6eVmNj0aZNoeqAT5y', NULL, NULL, NULL, NULL, '2025-06-28 23:28:27', '2025-06-29 00:29:32', NULL, 4, 13, 0, NULL, NULL);
INSERT INTO  (, ) VALUES (6, 'Sarah Acknowledger', 'acknowledger@test.com', NULL, '$2y$10$3VWsNQiPCD5wl/BRgLfdT.xpkm83YRIHLHoqoyC5drX4Dx2bOG.Jq', NULL, NULL, NULL, NULL, '2025-06-28 23:28:27', '2025-06-29 00:29:45', NULL, 3, 13, 0, NULL, NULL);
INSERT INTO  (, ) VALUES (7, 'Mike Approver', 'approver@test.com', NULL, '$2y$10$v7s5f1waG2UNXAt0BzSuZeAOH2i9UQcR44Mk4.p4o8SJdpii2G36i', NULL, NULL, NULL, NULL, '2025-06-28 23:28:27', '2025-06-29 00:29:55', NULL, 2, 13, 0, NULL, NULL);
INSERT INTO  (, ) VALUES (8, 'Admin User', 'admin@test.com', NULL, '$2y$10$KJK2EO72FP6FfkzcSl3NdO9j2SZDDvxY5d6JZoXtyXkFSuA5GCaR2', NULL, NULL, NULL, NULL, '2025-06-28 23:28:27', '2025-06-29 00:30:04', NULL, 4, 13, 0, NULL, NULL);

