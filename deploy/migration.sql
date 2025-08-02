-- MySQL dump 10.13  Distrib 8.0.23, for macos10.15 (x86_64)
--
-- Host: localhost    Database: db_wms
-- ------------------------------------------------------
-- Server version	8.0.23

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

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=410 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,NULL,'master_data_lokasi','created','App\\Models\\MasterDataLokasi','created',18,NULL,NULL,'{\"attributes\": {\"id\": 18, \"kode_pos\": \"12190\", \"created_at\": \"2025-07-28T15:33:51.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:33:51.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Jakarta\", \"lokasi_nama\": \"PUSAT (HO) - JAKARTA\", \"lokasi_alamat\": \"Jl. Sudirman No. 123, Jakarta Pusat\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"HO\", \"lokasi_provinsi\": \"DKI Jakarta\"}}',NULL,'2025-07-28 15:33:51','2025-07-28 15:33:51'),(2,NULL,'master_data_lokasi','created','App\\Models\\MasterDataLokasi','created',19,NULL,NULL,'{\"attributes\": {\"id\": 19, \"kode_pos\": \"17530\", \"created_at\": \"2025-07-28T15:33:51.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:33:51.000000Z\", \"updated_by\": 1, \"lokasi_kota\": \"Cikarang\", \"lokasi_nama\": \"SITE (CABANG) - CIKARANG\", \"lokasi_alamat\": \"Jl. Industri Raya No. 45, Cikarang, Bekasi\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"CAB\", \"lokasi_provinsi\": \"Jawa Barat\"}}',NULL,'2025-07-28 15:33:51','2025-07-28 15:33:51'),(3,NULL,'master_supplier','created','App\\Models\\MasterSupplier','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"kota\": \"Jakarta Utara\", \"email\": \"info@supplierutama.com\", \"alamat\": \"Jl. Industri Raya No. 123, Jakarta Utara\", \"negara\": \"Indonesia\", \"telepon\": \"021-555-0101\", \"kode_pos\": \"14120\", \"propinsi\": \"DKI Jakarta\", \"created_at\": \"2025-07-28T15:51:29.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:29.000000Z\", \"updated_by\": null, \"kontak_person\": \"Budi Santoso\", \"nama_supplier\": \"PT. SUPPLIER UTAMA\"}}',NULL,'2025-07-28 15:51:29','2025-07-28 15:51:29'),(4,NULL,'master_supplier','created','App\\Models\\MasterSupplier','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"kota\": \"Jakarta Selatan\", \"email\": \"contact@mitrasejahtera.co.id\", \"alamat\": \"Jl. Gatot Subroto No. 456, Jakarta Selatan\", \"negara\": \"Indonesia\", \"telepon\": \"021-555-0202\", \"kode_pos\": \"12190\", \"propinsi\": \"DKI Jakarta\", \"created_at\": \"2025-07-28T15:51:29.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:29.000000Z\", \"updated_by\": null, \"kontak_person\": \"Sari Dewi\", \"nama_supplier\": \"CV. MITRA SEJAHTERA\"}}',NULL,'2025-07-28 15:51:29','2025-07-28 15:51:29'),(5,NULL,'master_supplier','created','App\\Models\\MasterSupplier','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"kota\": \"Jakarta Pusat\", \"email\": \"sales@sinarabadi.com\", \"alamat\": \"Jl. Sudirman No. 789, Jakarta Pusat\", \"negara\": \"Indonesia\", \"telepon\": \"021-555-0303\", \"kode_pos\": \"12190\", \"propinsi\": \"DKI Jakarta\", \"created_at\": \"2025-07-28T15:51:29.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:29.000000Z\", \"updated_by\": null, \"kontak_person\": \"Ahmad Wijaya\", \"nama_supplier\": \"PT. SINAR ABADI\"}}',NULL,'2025-07-28 15:51:29','2025-07-28 15:51:29'),(6,NULL,'master_supplier','created','App\\Models\\MasterSupplier','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"kota\": \"Jakarta Barat\", \"email\": \"info@berkahmakmur.com\", \"alamat\": \"Jl. Mangga Dua No. 321, Jakarta Barat\", \"negara\": \"Indonesia\", \"telepon\": \"021-555-0404\", \"kode_pos\": \"11230\", \"propinsi\": \"DKI Jakarta\", \"created_at\": \"2025-07-28T15:51:29.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:29.000000Z\", \"updated_by\": null, \"kontak_person\": \"Linda Sari\", \"nama_supplier\": \"UD. BERKAH MAKMUR\"}}',NULL,'2025-07-28 15:51:29','2025-07-28 15:51:29'),(7,NULL,'master_satuan','created','App\\Models\\MasterSatuan','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"created_at\": \"2025-07-28T15:51:37.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:37.000000Z\", \"updated_by\": null, \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\"}}',NULL,'2025-07-28 15:51:37','2025-07-28 15:51:37'),(8,NULL,'master_satuan','created','App\\Models\\MasterSatuan','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"created_at\": \"2025-07-28T15:51:37.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:37.000000Z\", \"updated_by\": null, \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\"}}',NULL,'2025-07-28 15:51:37','2025-07-28 15:51:37'),(9,NULL,'master_satuan','created','App\\Models\\MasterSatuan','created',13,NULL,NULL,'{\"attributes\": {\"id\": 13, \"created_at\": \"2025-07-28T15:51:37.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:37.000000Z\", \"updated_by\": null, \"kode_satuan\": \"KG\", \"nama_satuan\": \"KILOGRAM\"}}',NULL,'2025-07-28 15:51:37','2025-07-28 15:51:37'),(10,NULL,'master_satuan','created','App\\Models\\MasterSatuan','created',14,NULL,NULL,'{\"attributes\": {\"id\": 14, \"created_at\": \"2025-07-28T15:51:38.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:38.000000Z\", \"updated_by\": null, \"kode_satuan\": \"M\", \"nama_satuan\": \"METER\"}}',NULL,'2025-07-28 15:51:38','2025-07-28 15:51:38'),(11,NULL,'master_satuan','created','App\\Models\\MasterSatuan','created',15,NULL,NULL,'{\"attributes\": {\"id\": 15, \"created_at\": \"2025-07-28T15:51:38.000000Z\", \"created_by\": null, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T15:51:38.000000Z\", \"updated_by\": null, \"kode_satuan\": \"LTR\", \"nama_satuan\": \"LITER\"}}',NULL,'2025-07-28 15:51:38','2025-07-28 15:51:38'),(12,NULL,'default','created','App\\Models\\MasterJabatan','created',11,NULL,NULL,'{\"attributes\": {\"level\": 5, \"deskripsi\": \"Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan\", \"is_active\": true, \"kode_jabatan\": \"DIR\", \"nama_jabatan\": \"Direktur\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(13,NULL,'default','created','App\\Models\\MasterJabatan','created',12,NULL,NULL,'{\"attributes\": {\"level\": 4, \"deskripsi\": \"Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu\", \"is_active\": true, \"kode_jabatan\": \"MGR\", \"nama_jabatan\": \"Manager\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(14,NULL,'default','created','App\\Models\\MasterJabatan','created',13,NULL,NULL,'{\"attributes\": {\"level\": 3, \"deskripsi\": \"Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian\", \"is_active\": true, \"kode_jabatan\": \"SPV\", \"nama_jabatan\": \"Supervisor\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(15,NULL,'default','created','App\\Models\\MasterJabatan','created',14,NULL,NULL,'{\"attributes\": {\"level\": 2, \"deskripsi\": \"Administrator, bertanggung jawab atas administrasi dan data entry\", \"is_active\": true, \"kode_jabatan\": \"ADM\", \"nama_jabatan\": \"Admin\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(16,NULL,'default','created','App\\Models\\MasterJabatan','created',15,NULL,NULL,'{\"attributes\": {\"level\": 1, \"deskripsi\": \"Staff, bertanggung jawab atas tugas operasional sesuai bidangnya\", \"is_active\": true, \"kode_jabatan\": \"STF\", \"nama_jabatan\": \"Staff\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(17,NULL,'default','created','App\\Models\\MasterJabatan','created',16,NULL,NULL,'{\"attributes\": {\"level\": 1, \"deskripsi\": \"Operator, bertanggung jawab atas operasi mesin dan peralatan\", \"is_active\": true, \"kode_jabatan\": \"OPR\", \"nama_jabatan\": \"Operator\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(18,NULL,'default','created','App\\Models\\MasterJabatan','created',17,NULL,NULL,'{\"attributes\": {\"level\": 2, \"deskripsi\": \"Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan\", \"is_active\": true, \"kode_jabatan\": \"TKN\", \"nama_jabatan\": \"Teknisi\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(19,NULL,'default','created','App\\Models\\MasterJabatan','created',18,NULL,NULL,'{\"attributes\": {\"level\": 1, \"deskripsi\": \"Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory\", \"is_active\": true, \"kode_jabatan\": \"WHR\", \"nama_jabatan\": \"Warehouse\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(20,NULL,'default','created','App\\Models\\MasterJabatan','created',19,NULL,NULL,'{\"attributes\": {\"level\": 2, \"deskripsi\": \"Staff purchasing, bertanggung jawab atas pembelian dan procurement\", \"is_active\": true, \"kode_jabatan\": \"PUR\", \"nama_jabatan\": \"Purchasing\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(21,NULL,'default','created','App\\Models\\MasterJabatan','created',20,NULL,NULL,'{\"attributes\": {\"level\": 2, \"deskripsi\": \"Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan\", \"is_active\": true, \"kode_jabatan\": \"ACC\", \"nama_jabatan\": \"Accounting\"}}',NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35'),(22,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"created_at\": \"2025-07-28T16:01:09.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"SPAREPART\", \"updated_at\": \"2025-07-28T16:01:09.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:01:09','2025-07-28 16:01:09'),(23,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"created_at\": \"2025-07-28T16:01:09.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"OLI & PELUMAS\", \"updated_at\": \"2025-07-28T16:01:09.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:01:09','2025-07-28 16:01:09'),(24,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"created_at\": \"2025-07-28T16:01:09.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"BAN\", \"updated_at\": \"2025-07-28T16:01:09.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:01:09','2025-07-28 16:01:09'),(25,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"created_at\": \"2025-07-28T16:01:09.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"TOOLS\", \"updated_at\": \"2025-07-28T16:01:09.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:01:09','2025-07-28 16:01:09'),(26,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"created_at\": \"2025-07-28T16:01:09.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"CONSUMABLE\", \"updated_at\": \"2025-07-28T16:01:09.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:01:09','2025-07-28 16:01:09'),(27,NULL,'master_posisi_barang','created','App\\Models\\MasterPosisiBarang','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"nama\": \"GUDANG UTAMA\", \"created_at\": \"2025-07-28T16:02:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:02:56.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang utama untuk barang umum\"}}',NULL,'2025-07-28 16:02:56','2025-07-28 16:02:56'),(28,NULL,'master_posisi_barang','created','App\\Models\\MasterPosisiBarang','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"nama\": \"GUDANG SPAREPART\", \"created_at\": \"2025-07-28T16:02:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:02:56.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang sparepart untuk komponen mesin\"}}',NULL,'2025-07-28 16:02:56','2025-07-28 16:02:56'),(29,NULL,'master_posisi_barang','created','App\\Models\\MasterPosisiBarang','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"nama\": \"GUDANG OLI\", \"created_at\": \"2025-07-28T16:02:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:02:56.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang oli untuk pelumas dan oli\"}}',NULL,'2025-07-28 16:02:56','2025-07-28 16:02:56'),(30,NULL,'master_posisi_barang','created','App\\Models\\MasterPosisiBarang','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"nama\": \"GUDANG TOOLS\", \"created_at\": \"2025-07-28T16:02:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:02:56.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang tools untuk peralatan dan perkakas\"}}',NULL,'2025-07-28 16:02:56','2025-07-28 16:02:56'),(31,NULL,'master_posisi_barang','created','App\\Models\\MasterPosisiBarang','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"nama\": \"GUDANG BAN\", \"created_at\": \"2025-07-28T16:02:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:02:56.000000Z\", \"updated_by\": null, \"description\": \"Posisi di gudang ban untuk ban kendaraan dan alat berat\"}}',NULL,'2025-07-28 16:02:56','2025-07-28 16:02:56'),(32,NULL,'master_merek','created','App\\Models\\MasterMerek','created',7,NULL,NULL,'{\"attributes\": {\"id\": 7, \"created_at\": \"2025-07-28T16:07:04.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"KOM\", \"nama_merek\": \"KOMATSU\", \"updated_at\": \"2025-07-28T16:07:04.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:04','2025-07-28 16:07:04'),(33,NULL,'master_merek','created','App\\Models\\MasterMerek','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"created_at\": \"2025-07-28T16:07:04.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"updated_at\": \"2025-07-28T16:07:04.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:04','2025-07-28 16:07:04'),(34,NULL,'master_merek','created','App\\Models\\MasterMerek','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"created_at\": \"2025-07-28T16:07:04.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"HIT\", \"nama_merek\": \"HITACHI\", \"updated_at\": \"2025-07-28T16:07:04.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:04','2025-07-28 16:07:04'),(35,NULL,'master_merek','created','App\\Models\\MasterMerek','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"created_at\": \"2025-07-28T16:07:04.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"VOL\", \"nama_merek\": \"VOLVO\", \"updated_at\": \"2025-07-28T16:07:04.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:04','2025-07-28 16:07:04'),(36,NULL,'master_merek','created','App\\Models\\MasterMerek','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"created_at\": \"2025-07-28T16:07:04.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"kode_merek\": \"LIE\", \"nama_merek\": \"LIEBHERR\", \"updated_at\": \"2025-07-28T16:07:04.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:04','2025-07-28 16:07:04'),(37,NULL,'master_jenis_unit','created','App\\Models\\MasterJenisUnit','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"nama\": \"EXCAVATOR\", \"created_at\": \"2025-07-28T16:07:28.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit excavator untuk penggalian\", \"updated_at\": \"2025-07-28T16:07:28.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:28','2025-07-28 16:07:28'),(38,NULL,'master_jenis_unit','created','App\\Models\\MasterJenisUnit','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"nama\": \"BULLDOZER\", \"created_at\": \"2025-07-28T16:07:28.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit bulldozer untuk perataan tanah\", \"updated_at\": \"2025-07-28T16:07:28.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:28','2025-07-28 16:07:28'),(39,NULL,'master_jenis_unit','created','App\\Models\\MasterJenisUnit','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"nama\": \"WHEEL LOADER\", \"created_at\": \"2025-07-28T16:07:28.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit wheel loader untuk pemuatan\", \"updated_at\": \"2025-07-28T16:07:28.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:28','2025-07-28 16:07:28'),(40,NULL,'master_jenis_unit','created','App\\Models\\MasterJenisUnit','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"nama\": \"DUMP TRUCK\", \"created_at\": \"2025-07-28T16:07:28.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit dump truck untuk pengangkutan\", \"updated_at\": \"2025-07-28T16:07:28.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:28','2025-07-28 16:07:28'),(41,NULL,'master_jenis_unit','created','App\\Models\\MasterJenisUnit','created',13,NULL,NULL,'{\"attributes\": {\"id\": 13, \"nama\": \"CRANE\", \"created_at\": \"2025-07-28T16:07:28.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"keterangan\": \"Jenis unit crane untuk pengangkatan\", \"updated_at\": \"2025-07-28T16:07:28.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:07:28','2025-07-28 16:07:28'),(42,NULL,'master_unit','created','App\\Models\\MasterUnit','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"brand_id\": 7, \"kode_unit\": \"EXCA-001\", \"nama_unit\": \"EXCAVATOR KOMATSU PC200\", \"created_at\": \"2025-07-28T16:07:33.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:07:33.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 9, \"serial_number\": \"SN001-KOM-PC200\"}}',NULL,'2025-07-28 16:07:33','2025-07-28 16:07:33'),(43,NULL,'master_unit','created','App\\Models\\MasterUnit','created',13,NULL,NULL,'{\"attributes\": {\"id\": 13, \"brand_id\": 7, \"kode_unit\": \"EXCA-002\", \"nama_unit\": \"EXCAVATOR KOMATSU PC300\", \"created_at\": \"2025-07-28T16:07:33.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:07:33.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 9, \"serial_number\": \"SN002-KOM-PC300\"}}',NULL,'2025-07-28 16:07:33','2025-07-28 16:07:33'),(44,NULL,'master_unit','created','App\\Models\\MasterUnit','created',14,NULL,NULL,'{\"attributes\": {\"id\": 14, \"brand_id\": 7, \"kode_unit\": \"DOZER-001\", \"nama_unit\": \"BULLDOZER KOMATSU D85\", \"created_at\": \"2025-07-28T16:07:33.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:07:33.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 9, \"serial_number\": \"SN003-KOM-D85\"}}',NULL,'2025-07-28 16:07:33','2025-07-28 16:07:33'),(45,NULL,'master_unit','created','App\\Models\\MasterUnit','created',15,NULL,NULL,'{\"attributes\": {\"id\": 15, \"brand_id\": 7, \"kode_unit\": \"LOADER-001\", \"nama_unit\": \"WHEEL LOADER KOMATSU WA500\", \"created_at\": \"2025-07-28T16:07:33.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:07:33.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 9, \"serial_number\": \"SN004-KOM-WA500\"}}',NULL,'2025-07-28 16:07:33','2025-07-28 16:07:33'),(46,NULL,'master_unit','created','App\\Models\\MasterUnit','created',16,NULL,NULL,'{\"attributes\": {\"id\": 16, \"brand_id\": 7, \"kode_unit\": \"TRUCK-001\", \"nama_unit\": \"DUMP TRUCK KOMATSU HD785\", \"created_at\": \"2025-07-28T16:07:33.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:07:33.000000Z\", \"updated_by\": null, \"id_jenis_unit\": 9, \"serial_number\": \"SN005-KOM-HD785\"}}',NULL,'2025-07-28 16:07:33','2025-07-28 16:07:33'),(47,NULL,'master_kelompok','created','App\\Models\\MasterKelompok','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"deskripsi\": \"Kelompok sparepart untuk engine/mesin\", \"created_at\": \"2025-07-28T16:14:17.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:17.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"ENGINE\", \"nama_kelompok\": \"ENGINE PARTS\"}}',NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17'),(48,NULL,'master_kelompok','created','App\\Models\\MasterKelompok','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"deskripsi\": \"Kelompok sparepart untuk undercarriage\", \"created_at\": \"2025-07-28T16:14:17.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:17.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"UNDER\", \"nama_kelompok\": \"UNDERCARRIAGE\"}}',NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17'),(49,NULL,'master_kelompok','created','App\\Models\\MasterKelompok','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"deskripsi\": \"Kelompok sparepart untuk sistem hydraulic\", \"created_at\": \"2025-07-28T16:14:17.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:17.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"HYDRA\", \"nama_kelompok\": \"HYDRAULIC\"}}',NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17'),(50,NULL,'master_kelompok','created','App\\Models\\MasterKelompok','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"deskripsi\": \"Kelompok sparepart untuk sistem electrical\", \"created_at\": \"2025-07-28T16:14:17.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:17.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"ELECT\", \"nama_kelompok\": \"ELECTRICAL\"}}',NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17'),(51,NULL,'master_kelompok','created','App\\Models\\MasterKelompok','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"deskripsi\": \"Kelompok sparepart untuk body dan komponen eksterior\", \"created_at\": \"2025-07-28T16:14:17.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:17.000000Z\", \"updated_by\": null, \"kode_kelompok\": \"BODY\", \"nama_kelompok\": \"BODY PARTS\"}}',NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17'),(52,NULL,'item_groups','created','App\\Models\\ItemGroup','created',6,NULL,NULL,'{\"attributes\": {\"id\": 6, \"name\": \"SPAREPART MESIN\", \"created_at\": \"2025-07-28T16:14:48.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:48.000000Z\", \"updated_by\": null, \"description\": \"Kelompok barang untuk sparepart mesin dan engine\"}}',NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48'),(53,NULL,'item_groups','created','App\\Models\\ItemGroup','created',7,NULL,NULL,'{\"attributes\": {\"id\": 7, \"name\": \"OLI & PELUMAS\", \"created_at\": \"2025-07-28T16:14:48.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:48.000000Z\", \"updated_by\": null, \"description\": \"Kelompok barang untuk oli dan pelumas\"}}',NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48'),(54,NULL,'item_groups','created','App\\Models\\ItemGroup','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"name\": \"BAN & RODA\", \"created_at\": \"2025-07-28T16:14:48.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:48.000000Z\", \"updated_by\": null, \"description\": \"Kelompok barang untuk ban dan komponen roda\"}}',NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48'),(55,NULL,'item_groups','created','App\\Models\\ItemGroup','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"name\": \"TOOLS & EQUIPMENT\", \"created_at\": \"2025-07-28T16:14:48.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:48.000000Z\", \"updated_by\": null, \"description\": \"Kelompok barang untuk tools dan peralatan\"}}',NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48'),(56,NULL,'item_groups','created','App\\Models\\ItemGroup','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"name\": \"CONSUMABLE\", \"created_at\": \"2025-07-28T16:14:48.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:14:48.000000Z\", \"updated_by\": null, \"description\": \"Kelompok barang untuk barang habis pakai\"}}',NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48'),(57,NULL,'master_biaya_tambahan','created','App\\Models\\MasterBiayaTambahan','created',8,NULL,NULL,'{\"attributes\": {\"id\": 8, \"deskripsi\": \"Biaya pengiriman barang dari supplier\", \"created_at\": \"2025-07-28T16:14:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"ONGKOS KIRIM\", \"updated_at\": \"2025-07-28T16:14:56.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:14:56','2025-07-28 16:14:56'),(58,NULL,'master_biaya_tambahan','created','App\\Models\\MasterBiayaTambahan','created',9,NULL,NULL,'{\"attributes\": {\"id\": 9, \"deskripsi\": \"Biaya packing dan pengemasan barang\", \"created_at\": \"2025-07-28T16:14:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"BIAYA PACKING\", \"updated_at\": \"2025-07-28T16:14:56.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:14:56','2025-07-28 16:14:56'),(59,NULL,'master_biaya_tambahan','created','App\\Models\\MasterBiayaTambahan','created',10,NULL,NULL,'{\"attributes\": {\"id\": 10, \"deskripsi\": \"Biaya asuransi pengiriman barang\", \"created_at\": \"2025-07-28T16:14:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"ASURANSI\", \"updated_at\": \"2025-07-28T16:14:56.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:14:56','2025-07-28 16:14:56'),(60,NULL,'master_biaya_tambahan','created','App\\Models\\MasterBiayaTambahan','created',11,NULL,NULL,'{\"attributes\": {\"id\": 11, \"deskripsi\": \"Biaya bea cukai untuk barang import\", \"created_at\": \"2025-07-28T16:14:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"BEA CUKAI\", \"updated_at\": \"2025-07-28T16:14:56.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:14:56','2025-07-28 16:14:56'),(61,NULL,'master_biaya_tambahan','created','App\\Models\\MasterBiayaTambahan','created',12,NULL,NULL,'{\"attributes\": {\"id\": 12, \"deskripsi\": \"Biaya tambahan lainnya yang tidak terduga\", \"created_at\": \"2025-07-28T16:14:56.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_biaya\": \"BIAYA LAINNYA\", \"updated_at\": \"2025-07-28T16:14:56.000000Z\", \"updated_by\": null}}',NULL,'2025-07-28 16:14:56','2025-07-28 16:14:56'),(62,NULL,'master_status_order_list','created','App\\Models\\MasterStatusOrderList','created',1,NULL,NULL,'{\"attributes\": {\"id\": 1, \"created_at\": \"2025-07-28T16:15:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:15:01.000000Z\", \"updated_by\": null, \"description\": \"Status draft untuk order list yang masih dalam penyusunan\", \"status_name\": \"DRAFT\"}}',NULL,'2025-07-28 16:15:01','2025-07-28 16:15:01'),(63,NULL,'master_status_order_list','created','App\\Models\\MasterStatusOrderList','created',2,NULL,NULL,'{\"attributes\": {\"id\": 2, \"created_at\": \"2025-07-28T16:15:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:15:01.000000Z\", \"updated_by\": null, \"description\": \"Status submitted untuk order list yang sudah diajukan\", \"status_name\": \"SUBMITTED\"}}',NULL,'2025-07-28 16:15:01','2025-07-28 16:15:01'),(64,NULL,'master_status_order_list','created','App\\Models\\MasterStatusOrderList','created',3,NULL,NULL,'{\"attributes\": {\"id\": 3, \"created_at\": \"2025-07-28T16:15:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:15:01.000000Z\", \"updated_by\": null, \"description\": \"Status processed to PO untuk order list yang sudah diproses menjadi PO\", \"status_name\": \"PROCESSED TO PO\"}}',NULL,'2025-07-28 16:15:01','2025-07-28 16:15:01'),(65,NULL,'master_status_order_list','created','App\\Models\\MasterStatusOrderList','created',4,NULL,NULL,'{\"attributes\": {\"id\": 4, \"created_at\": \"2025-07-28T16:15:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:15:01.000000Z\", \"updated_by\": null, \"description\": \"Status outstanding PO untuk order list yang masih dalam proses PO\", \"status_name\": \"OUTSTANDING PO\"}}',NULL,'2025-07-28 16:15:01','2025-07-28 16:15:01'),(66,NULL,'master_status_order_list','created','App\\Models\\MasterStatusOrderList','created',5,NULL,NULL,'{\"attributes\": {\"id\": 5, \"created_at\": \"2025-07-28T16:15:01.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-07-28T16:15:01.000000Z\", \"updated_by\": null, \"description\": \"Status closed untuk order list yang sudah selesai\", \"status_name\": \"CLOSED\"}}',NULL,'2025-07-28 16:15:01','2025-07-28 16:15:01'),(67,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',43,NULL,NULL,'{\"attributes\": {\"id\": 43, \"lokasi_id\": 18, \"nama_part\": \"OIL FILTER - HEAD OFFICE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-HO\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Filter oli untuk mesin excavator\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(68,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',44,NULL,NULL,'{\"attributes\": {\"id\": 44, \"lokasi_id\": 18, \"nama_part\": \"AIR FILTER - HEAD OFFICE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-HO\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 3, \"ukuran_sparepart\": \"Large\", \"description_sparepart\": \"Filter udara untuk mesin excavator\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(69,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',45,NULL,NULL,'{\"attributes\": {\"id\": 45, \"lokasi_id\": 18, \"nama_part\": \"FUEL FILTER - HEAD OFFICE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-HO\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 4, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Filter bahan bakar untuk mesin excavator\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(70,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',46,NULL,NULL,'{\"attributes\": {\"id\": 46, \"lokasi_id\": 18, \"nama_part\": \"HYDRAULIC OIL - HEAD OFFICE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-HO\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"20L\", \"description_sparepart\": \"Oli hydraulic untuk sistem hydraulic\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(71,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',47,NULL,NULL,'{\"attributes\": {\"id\": 47, \"lokasi_id\": 18, \"nama_part\": \"ENGINE OIL - HEAD OFFICE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-HO\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"5L\", \"description_sparepart\": \"Oli mesin untuk engine excavator\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(72,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',48,NULL,NULL,'{\"attributes\": {\"id\": 48, \"lokasi_id\": 19, \"nama_part\": \"OIL FILTER - SITE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001-SITE\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Filter oli untuk mesin excavator site\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(73,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',49,NULL,NULL,'{\"attributes\": {\"id\": 49, \"lokasi_id\": 19, \"nama_part\": \"AIR FILTER - SITE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002-SITE\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 3, \"ukuran_sparepart\": \"Large\", \"description_sparepart\": \"Filter udara untuk mesin excavator site\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(74,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',50,NULL,NULL,'{\"attributes\": {\"id\": 50, \"lokasi_id\": 19, \"nama_part\": \"FUEL FILTER - SITE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003-SITE\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 4, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Filter bahan bakar untuk mesin excavator site\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(75,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',51,NULL,NULL,'{\"attributes\": {\"id\": 51, \"lokasi_id\": 19, \"nama_part\": \"HYDRAULIC OIL - SITE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004-SITE\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"20L\", \"description_sparepart\": \"Oli hydraulic untuk sistem hydraulic site\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(76,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',52,NULL,NULL,'{\"attributes\": {\"id\": 52, \"lokasi_id\": 19, \"nama_part\": \"ENGINE OIL - SITE\", \"created_at\": \"2025-07-28T16:21:52.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005-SITE\", \"updated_at\": \"2025-07-28T16:21:52.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 15, \"ukuran_sparepart\": \"5L\", \"description_sparepart\": \"Oli mesin untuk engine excavator site\"}}',NULL,'2025-07-28 16:21:52','2025-07-28 16:21:52'),(77,NULL,'default','created','App\\Models\\PermohonanBarang','created',4,'App\\Models\\User',29,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Untuk Perbaikan Mesin Produksi\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-07-28T16:56:32.000000Z\", \"requested_by\": \"Linda Sari\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-07-27T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-07-28 16:56:32','2025-07-28 16:56:32'),(78,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',8,'App\\Models\\User',29,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER - SITE\", \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001-SITE\", \"sisa_barang\": 0, \"sparepart_id\": 48, \"permohonan_id\": 4, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 16:56:32','2025-07-28 16:56:32'),(79,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',9,'App\\Models\\User',29,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER - SITE\", \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002-SITE\", \"sisa_barang\": 0, \"sparepart_id\": 49, \"permohonan_id\": 4, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 16:56:32','2025-07-28 16:56:32'),(80,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',10,'App\\Models\\User',29,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER - SITE\", \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003-SITE\", \"sisa_barang\": 0, \"sparepart_id\": 50, \"permohonan_id\": 4, \"jumlah_permintaan\": 20}}',NULL,'2025-07-28 16:56:32','2025-07-28 16:56:32'),(81,NULL,'default','created','App\\Models\\Inventory','created',168,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 43}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(82,NULL,'default','created','App\\Models\\Inventory','created',169,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 44}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(83,NULL,'default','created','App\\Models\\Inventory','created',170,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 45}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(84,NULL,'default','created','App\\Models\\Inventory','created',171,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 46}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(85,NULL,'default','created','App\\Models\\Inventory','created',172,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 15, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 47}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(86,NULL,'default','created','App\\Models\\Inventory','created',173,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 48}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(87,NULL,'default','created','App\\Models\\Inventory','created',174,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 49}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(88,NULL,'default','created','App\\Models\\Inventory','created',175,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 50}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(89,NULL,'default','created','App\\Models\\Inventory','created',176,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 51}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(90,NULL,'default','created','App\\Models\\Inventory','created',177,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 15, \"keterangan\": \"Initial inventory record\", \"sparepart_id\": 52}}',NULL,'2025-07-28 17:01:19','2025-07-28 17:01:19'),(91,NULL,'default','updated','App\\Models\\Inventory','updated',168,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 28}}',NULL,'2025-07-28 17:02:03','2025-07-28 17:02:03'),(92,NULL,'default','updated','App\\Models\\Inventory','updated',169,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 35}}',NULL,'2025-07-28 17:02:03','2025-07-28 17:02:03'),(93,NULL,'default','updated','App\\Models\\Inventory','updated',170,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 48}}',NULL,'2025-07-28 17:02:03','2025-07-28 17:02:03'),(94,NULL,'default','updated','App\\Models\\Inventory','updated',171,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 13}}',NULL,'2025-07-28 17:02:03','2025-07-28 17:02:03'),(95,NULL,'default','updated','App\\Models\\Inventory','updated',172,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 11}}',NULL,'2025-07-28 17:02:03','2025-07-28 17:02:03'),(96,NULL,'default','updated','App\\Models\\Inventory','updated',168,NULL,NULL,'{\"old\": {\"quantity\": 28}, \"attributes\": {\"quantity\": 24}}',NULL,'2025-07-28 17:10:47','2025-07-28 17:10:47'),(97,NULL,'default','updated','App\\Models\\Inventory','updated',169,NULL,NULL,'{\"old\": {\"quantity\": 35}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-07-28 17:10:47','2025-07-28 17:10:47'),(98,NULL,'default','updated','App\\Models\\Inventory','updated',170,NULL,NULL,'{\"old\": {\"quantity\": 48}, \"attributes\": {\"quantity\": 13}}',NULL,'2025-07-28 17:10:47','2025-07-28 17:10:47'),(99,NULL,'default','updated','App\\Models\\Inventory','updated',171,NULL,NULL,'{\"old\": {\"quantity\": 13}, \"attributes\": {\"quantity\": 44}}',NULL,'2025-07-28 17:10:47','2025-07-28 17:10:47'),(100,NULL,'default','updated','App\\Models\\Inventory','updated',172,NULL,NULL,'{\"old\": {\"quantity\": 11}, \"attributes\": {\"quantity\": 14}}',NULL,'2025-07-28 17:10:47','2025-07-28 17:10:47'),(101,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',4,'App\\Models\\User',28,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-07-28T17:16:29.000000Z\", \"acknowledged_by\": \"Rudi Hermawan\"}}',NULL,'2025-07-28 17:16:29','2025-07-28 17:16:29'),(102,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',4,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-07-28T17:17:05.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 17:17:05','2025-07-28 17:17:05'),(103,NULL,'default','created','App\\Models\\OrderList','created',3,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-07-28T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-07-28 17:21:49','2025-07-28 17:21:49'),(104,NULL,'default','created','App\\Models\\OrderListDetail','created',13,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER - SITE\", \"satuan_id\": 12, \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001-SITE\", \"sparepart_id\": 48, \"order_list_id\": 3, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 17:21:49','2025-07-28 17:21:49'),(105,NULL,'default','created','App\\Models\\OrderListDetail','created',14,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER - SITE\", \"satuan_id\": 12, \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002-SITE\", \"sparepart_id\": 49, \"order_list_id\": 3, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 17:21:49','2025-07-28 17:21:49'),(106,NULL,'default','created','App\\Models\\OrderListDetail','created',15,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER - SITE\", \"satuan_id\": 12, \"keterangan\": \"WO Site 1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003-SITE\", \"sparepart_id\": 50, \"order_list_id\": 3, \"jumlah_permintaan\": 20}}',NULL,'2025-07-28 17:21:49','2025-07-28 17:21:49'),(107,NULL,'default','updated','App\\Models\\OrderList','updated',3,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 17:23:22','2025-07-28 17:23:22'),(108,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,3,'App\\Models\\User',27,'[]',NULL,'2025-07-28 17:23:22','2025-07-28 17:23:22'),(109,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',53,NULL,NULL,'{\"attributes\": {\"id\": 53, \"nama_part\": \"OIL FILTER\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-001\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 5, \"ukuran_sparepart\": \"10-15W\", \"description_sparepart\": \"Oil filter untuk mesin diesel\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(110,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',54,NULL,NULL,'{\"attributes\": {\"id\": 54, \"nama_part\": \"AIR FILTER\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-002\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 3, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Air filter untuk sistem udara\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(111,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',55,NULL,NULL,'{\"attributes\": {\"id\": 55, \"nama_part\": \"FUEL FILTER\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-003\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 4, \"ukuran_sparepart\": \"10 Micron\", \"description_sparepart\": \"Fuel filter untuk sistem bahan bakar\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(112,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',56,NULL,NULL,'{\"attributes\": {\"id\": 56, \"nama_part\": \"HYDRAULIC OIL\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-004\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 10, \"ukuran_sparepart\": \"ISO VG 46\", \"description_sparepart\": \"Hydraulic oil untuk sistem hidrolik\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(113,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',57,NULL,NULL,'{\"attributes\": {\"id\": 57, \"nama_part\": \"ENGINE OIL\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-005\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 8, \"ukuran_sparepart\": \"15W-40\", \"description_sparepart\": \"Engine oil untuk mesin diesel\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(114,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',58,NULL,NULL,'{\"attributes\": {\"id\": 58, \"nama_part\": \"BRAKE PAD\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-006\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 6, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Brake pad untuk sistem rem\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(115,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',59,NULL,NULL,'{\"attributes\": {\"id\": 59, \"nama_part\": \"SPARK PLUG\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-007\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 12, \"ukuran_sparepart\": \"NGK BPR6ES\", \"description_sparepart\": \"Spark plug untuk mesin bensin\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(116,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',60,NULL,NULL,'{\"attributes\": {\"id\": 60, \"nama_part\": \"BELT TIMING\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-008\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 2, \"ukuran_sparepart\": \"6PK-2000\", \"description_sparepart\": \"Timing belt untuk mesin\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(117,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',61,NULL,NULL,'{\"attributes\": {\"id\": 61, \"nama_part\": \"WATER PUMP\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-009\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 1, \"ukuran_sparepart\": \"Standard\", \"description_sparepart\": \"Water pump untuk sistem pendingin\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(118,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',62,NULL,NULL,'{\"attributes\": {\"id\": 62, \"nama_part\": \"RADIATOR HOSE\", \"created_at\": \"2025-07-28T17:42:23.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"SPR-010\", \"updated_at\": \"2025-07-28T17:42:23.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"peringatan_stock\": 4, \"ukuran_sparepart\": \"32mm\", \"description_sparepart\": \"Radiator hose untuk sistem pendingin\"}}',NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23'),(119,NULL,'default','created','App\\Models\\Inventory','created',178,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 48}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(120,NULL,'default','created','App\\Models\\Inventory','created',179,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 49}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(121,NULL,'default','created','App\\Models\\Inventory','created',180,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 50}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(122,NULL,'default','created','App\\Models\\Inventory','created',181,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 51}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(123,NULL,'default','created','App\\Models\\Inventory','created',182,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 15, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 52}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(124,NULL,'default','created','App\\Models\\Inventory','created',183,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 53}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(125,NULL,'default','created','App\\Models\\Inventory','created',184,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 54}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(126,NULL,'default','created','App\\Models\\Inventory','created',185,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 55}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(127,NULL,'default','created','App\\Models\\Inventory','created',186,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 56}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(128,NULL,'default','created','App\\Models\\Inventory','created',187,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 8, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 57}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(129,NULL,'default','created','App\\Models\\Inventory','created',188,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 6, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 58}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(130,NULL,'default','created','App\\Models\\Inventory','created',189,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 12, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 59}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(131,NULL,'default','created','App\\Models\\Inventory','created',190,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 2, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 60}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(132,NULL,'default','created','App\\Models\\Inventory','created',191,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 1, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 61}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(133,NULL,'default','created','App\\Models\\Inventory','created',192,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 62}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(134,NULL,'default','created','App\\Models\\Inventory','created',193,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 43}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(135,NULL,'default','created','App\\Models\\Inventory','created',194,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 44}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(136,NULL,'default','created','App\\Models\\Inventory','created',195,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 45}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(137,NULL,'default','created','App\\Models\\Inventory','created',196,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 46}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(138,NULL,'default','created','App\\Models\\Inventory','created',197,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 15, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 47}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(139,NULL,'default','created','App\\Models\\Inventory','created',198,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 5, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 53}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(140,NULL,'default','created','App\\Models\\Inventory','created',199,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 3, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 54}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(141,NULL,'default','created','App\\Models\\Inventory','created',200,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 55}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(142,NULL,'default','created','App\\Models\\Inventory','created',201,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 10, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 56}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(143,NULL,'default','created','App\\Models\\Inventory','created',202,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 8, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 57}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(144,NULL,'default','created','App\\Models\\Inventory','created',203,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 6, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 58}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(145,NULL,'default','created','App\\Models\\Inventory','created',204,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 12, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 59}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(146,NULL,'default','created','App\\Models\\Inventory','created',205,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 2, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 60}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(147,NULL,'default','created','App\\Models\\Inventory','created',206,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 1, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 61}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(148,NULL,'default','created','App\\Models\\Inventory','created',207,NULL,NULL,'{\"attributes\": {\"unit\": \"PCS\", \"quantity\": 0, \"lokasi_id\": 19, \"max_stock\": null, \"min_stock\": 4, \"keterangan\": \"Initial inventory record for global sparepart\", \"sparepart_id\": 62}}',NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30'),(149,NULL,'default','updated','App\\Models\\Inventory','updated',168,NULL,NULL,'{\"old\": {\"quantity\": 24}, \"attributes\": {\"quantity\": 30}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(150,NULL,'default','updated','App\\Models\\Inventory','updated',169,NULL,NULL,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 30}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(151,NULL,'default','updated','App\\Models\\Inventory','updated',170,NULL,NULL,'{\"old\": {\"quantity\": 13}, \"attributes\": {\"quantity\": 37}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(152,NULL,'default','updated','App\\Models\\Inventory','updated',171,NULL,NULL,'{\"old\": {\"quantity\": 44}, \"attributes\": {\"quantity\": 19}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(153,NULL,'default','updated','App\\Models\\Inventory','updated',172,NULL,NULL,'{\"old\": {\"quantity\": 14}, \"attributes\": {\"quantity\": 46}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(154,NULL,'default','updated','App\\Models\\Inventory','updated',178,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 36}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(155,NULL,'default','updated','App\\Models\\Inventory','updated',179,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 42}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(156,NULL,'default','updated','App\\Models\\Inventory','updated',180,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 24}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(157,NULL,'default','updated','App\\Models\\Inventory','updated',181,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 29}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(158,NULL,'default','updated','App\\Models\\Inventory','updated',182,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 33}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(159,NULL,'default','updated','App\\Models\\Inventory','updated',183,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 32}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(160,NULL,'default','updated','App\\Models\\Inventory','updated',184,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 50}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(161,NULL,'default','updated','App\\Models\\Inventory','updated',185,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 36}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(162,NULL,'default','updated','App\\Models\\Inventory','updated',186,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 44}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(163,NULL,'default','updated','App\\Models\\Inventory','updated',187,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 36}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(164,NULL,'default','updated','App\\Models\\Inventory','updated',188,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 23}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(165,NULL,'default','updated','App\\Models\\Inventory','updated',189,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 31}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(166,NULL,'default','updated','App\\Models\\Inventory','updated',190,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 31}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(167,NULL,'default','updated','App\\Models\\Inventory','updated',191,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(168,NULL,'default','updated','App\\Models\\Inventory','updated',192,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 27}}',NULL,'2025-07-28 17:42:37','2025-07-28 17:42:37'),(169,NULL,'default','created','App\\Models\\PermohonanBarang','created',5,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Untuk pergantian sparepart mesin produksi\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-07-28T17:57:45.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-07-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45'),(170,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',11,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 5, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45'),(171,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',12,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 5, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45'),(172,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',13,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 5, \"jumlah_permintaan\": 20}}',NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45'),(173,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',5,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-07-28T17:57:59.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 17:57:59','2025-07-28 17:57:59'),(174,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',5,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-07-28T17:58:18.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 17:58:18','2025-07-28 17:58:18'),(175,NULL,'default','created','App\\Models\\OrderList','created',4,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-07-28T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28'),(176,NULL,'default','created','App\\Models\\OrderListDetail','created',16,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 4, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28'),(177,NULL,'default','created','App\\Models\\OrderListDetail','created',17,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 4, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28'),(178,NULL,'default','created','App\\Models\\OrderListDetail','created',18,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 4, \"jumlah_permintaan\": 20}}',NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28'),(179,NULL,'default','updated','App\\Models\\OrderList','updated',4,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 18:00:36','2025-07-28 18:00:36'),(180,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,4,'App\\Models\\User',27,'[]',NULL,'2025-07-28 18:00:36','2025-07-28 18:00:36'),(185,NULL,'default','created','App\\Models\\DeliveryOrder','created',33,'App\\Models\\User',1,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0001/DO-HO/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-07-28T17:00:00.000000Z\", \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"purchase_order_id\": null, \"tanggal_estimasi_tiba\": \"2025-08-04T17:00:00.000000Z\"}}',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(186,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',33,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 33}}',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(187,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',34,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 33}}',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(188,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',35,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 20, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 33}}',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(189,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',33,'App\\Models\\User',1,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"0.00\"}}',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(190,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,33,'App\\Models\\User',1,'[]',NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28'),(191,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',33,'App\\Models\\User',1,'{\"old\": {\"keterangan\": null}, \"attributes\": {\"keterangan\": \"Keterangan OL\"}}',NULL,'2025-07-28 19:45:37','2025-07-28 19:45:37'),(192,NULL,'default','Delivery Order updated','App\\Models\\DeliveryOrder',NULL,33,'App\\Models\\User',1,'[]',NULL,'2025-07-28 19:45:37','2025-07-28 19:45:37'),(193,NULL,'default','Delivery Order updated','App\\Models\\DeliveryOrder',NULL,33,'App\\Models\\User',25,'[]',NULL,'2025-07-28 19:46:52','2025-07-28 19:46:52'),(194,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',33,NULL,NULL,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"delivered\"}}',NULL,'2025-07-28 20:28:25','2025-07-28 20:28:25'),(196,NULL,'default','created','App\\Models\\GoodsReceipt','created',19,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-001\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:37:21','2025-07-28 20:37:21'),(197,NULL,'default','deleted','App\\Models\\GoodsReceipt','deleted',19,NULL,NULL,'{\"old\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-001\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:37:31','2025-07-28 20:37:31'),(199,NULL,'default','created','App\\Models\\GoodsReceipt','created',21,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-002\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:39:09','2025-07-28 20:39:09'),(200,NULL,'default','created','App\\Models\\GoodsReceipt','created',22,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-003\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44'),(201,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',27,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 22, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44'),(202,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',28,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 22, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44'),(203,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',29,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 20, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 22, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44'),(204,NULL,'default','deleted','App\\Models\\GoodsReceipt','deleted',22,NULL,NULL,'{\"old\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-003\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:39:49','2025-07-28 20:39:49'),(205,NULL,'default','deleted','App\\Models\\GoodsReceipt','deleted',21,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"TEST-GR-002\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:40:09','2025-07-28 20:40:09'),(206,NULL,'default','Goods Receipt deleted','App\\Models\\GoodsReceipt',NULL,21,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:40:09','2025-07-28 20:40:09'),(207,NULL,'default','created','App\\Models\\GoodsReceipt','created',23,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"0001/GR-CAB/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 33, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 20:40:26','2025-07-28 20:40:26'),(208,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',30,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 23, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:40:26','2025-07-28 20:40:26'),(209,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',31,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 23, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:40:26','2025-07-28 20:40:26'),(210,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',32,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 20, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 23, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 20:40:26','2025-07-28 20:40:26'),(211,NULL,'default','Goods Receipt created from Delivery Order','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:40:26','2025-07-28 20:40:26'),(212,NULL,'default','Goods Receipt updated','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:45:06','2025-07-28 20:45:06'),(213,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',23,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 20:45:13','2025-07-28 20:45:13'),(214,NULL,'default','Goods Receipt submitted','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:45:13','2025-07-28 20:45:13'),(215,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',23,'App\\Models\\User',27,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-07-28T20:45:15.000000Z\", \"acknowledged_by\": 27}}',NULL,'2025-07-28 20:45:15','2025-07-28 20:45:15'),(216,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:45:15','2025-07-28 20:45:15'),(217,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',23,'App\\Models\\User',27,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-07-28T20:45:17.000000Z\", \"approved_by\": 27}}',NULL,'2025-07-28 20:45:17','2025-07-28 20:45:17'),(218,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:45:17','2025-07-28 20:45:17'),(219,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',23,'App\\Models\\User',27,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(220,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',30,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(221,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',30,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(222,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',31,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 15, \"qty_received\": 15, \"qty_inspected\": 15}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(223,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',31,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(224,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',32,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 20, \"qty_received\": 20, \"qty_inspected\": 20}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(225,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',32,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(226,NULL,'default','Goods Receipt inspected','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:45:42','2025-07-28 20:45:42'),(227,NULL,'default','created','App\\Models\\PermohonanBarang','created',6,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-07-28T20:48:10.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-07-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10'),(228,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',14,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 6, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10'),(229,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',15,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 6, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10'),(230,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',16,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 6, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10'),(231,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',6,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-07-28T20:48:23.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 20:48:23','2025-07-28 20:48:23'),(232,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',6,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-07-28T20:48:27.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 20:48:27','2025-07-28 20:48:27'),(233,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',5,'App\\Models\\User',27,'{\"old\": {\"closed_at\": null, \"closed_by\": null}, \"attributes\": {\"closed_at\": \"2025-07-28T20:50:04.000000Z\", \"closed_by\": \"Sari Dewi\"}}',NULL,'2025-07-28 20:50:04','2025-07-28 20:50:04'),(234,NULL,'default','created','App\\Models\\OrderList','created',5,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0002/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-07-28T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-07-28 20:50:51','2025-07-28 20:50:51'),(235,NULL,'default','created','App\\Models\\OrderListDetail','created',19,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 5, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 20:50:51','2025-07-28 20:50:51'),(236,NULL,'default','created','App\\Models\\OrderListDetail','created',20,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 5, \"jumlah_permintaan\": 10}}',NULL,'2025-07-28 20:50:51','2025-07-28 20:50:51'),(237,NULL,'default','created','App\\Models\\OrderListDetail','created',21,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 5, \"jumlah_permintaan\": 15}}',NULL,'2025-07-28 20:50:51','2025-07-28 20:50:51'),(238,NULL,'default','updated','App\\Models\\OrderList','updated',4,NULL,NULL,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"processed_to_do\"}}',NULL,'2025-07-28 20:54:39','2025-07-28 20:54:39'),(239,NULL,'default','updated','App\\Models\\OrderList','updated',5,NULL,NULL,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 20:55:05','2025-07-28 20:55:05'),(240,NULL,'default','updated','App\\Models\\OrderList','updated',4,NULL,NULL,'{\"old\": {\"status\": \"processed_to_do\"}, \"attributes\": {\"status\": \"closed\"}}',NULL,'2025-07-28 20:57:10','2025-07-28 20:57:10'),(241,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',23,'App\\Models\\User',27,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-07-28 20:58:59','2025-07-28 20:58:59'),(242,NULL,'default','Goods Receipt inspected','App\\Models\\GoodsReceipt',NULL,23,'App\\Models\\User',27,'[]',NULL,'2025-07-28 20:58:59','2025-07-28 20:58:59'),(244,NULL,'default','created','App\\Models\\PurchaseOrder','created',31,'App\\Models\\User',25,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-ADG/07/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-07-28T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-04T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(245,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',35,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"1500000.00\", \"sparepart_id\": 53, \"qty_requested\": 15, \"purchase_order_id\": 31}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(246,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1500000.00\"}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(247,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',36,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 31}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(248,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"total_amount\": \"1500000.00\"}, \"attributes\": {\"total_amount\": \"3500000.00\"}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(249,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',37,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"KOMATSU\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"2250000.00\", \"sparepart_id\": 55, \"qty_requested\": 15, \"purchase_order_id\": 31}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(250,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"total_amount\": \"3500000.00\"}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(251,NULL,'default','updated','App\\Models\\OrderListDetail','updated',19,'App\\Models\\User',25,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 15}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(252,NULL,'default','updated','App\\Models\\OrderListDetail','updated',20,'App\\Models\\User',25,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(253,NULL,'default','updated','App\\Models\\OrderListDetail','updated',21,'App\\Models\\User',25,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 15}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(254,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',37,'App\\Models\\User',25,'{\"attributes\": {\"nominal\": 1000000, \"keterangan\": null, \"nama_biaya\": \"BIAYA PACKING\", \"purchase_order_id\": 31, \"master_biaya_tambahan_id\": 9}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(255,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(256,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,31,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50'),(257,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 21:18:00','2025-07-28 21:18:00'),(258,NULL,'default','Purchase Order submitted for approval','App\\Models\\PurchaseOrder',NULL,31,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:18:00','2025-07-28 21:18:00'),(259,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-07-28 21:18:09','2025-07-28 21:18:09'),(260,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,31,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:18:09','2025-07-28 21:18:09'),(261,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',31,'App\\Models\\User',25,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-07-28 21:18:20','2025-07-28 21:18:20'),(262,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,31,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:18:20','2025-07-28 21:18:20'),(264,NULL,'default','created','App\\Models\\GoodsReceipt','created',25,NULL,NULL,'{\"attributes\": {\"status\": \"draft\", \"remarks\": \"Test\", \"nomor_gr\": \"0002/GR-ADG/07/25\", \"priority\": \"normal\", \"keterangan\": \"Test\", \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 31, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28'),(265,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',34,NULL,NULL,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 25, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28'),(266,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',35,NULL,NULL,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 25, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28'),(267,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',36,NULL,NULL,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 25, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28'),(268,NULL,'default','Goods Receipt created from Purchase Order','App\\Models\\GoodsReceipt',NULL,25,NULL,NULL,'[]',NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28'),(269,NULL,'default','deleted','App\\Models\\GoodsReceipt','deleted',25,NULL,NULL,'{\"old\": {\"status\": \"draft\", \"remarks\": \"Test\", \"nomor_gr\": \"0002/GR-ADG/07/25\", \"priority\": \"normal\", \"keterangan\": \"Test\", \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 31, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:27:46','2025-07-28 21:27:46'),(270,NULL,'default','created','App\\Models\\GoodsReceipt','created',26,'App\\Models\\User',25,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"0002/GR-HO/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 31, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:28:14','2025-07-28 21:28:14'),(271,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',37,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 26, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:28:14','2025-07-28 21:28:14'),(272,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',38,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 26, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:28:14','2025-07-28 21:28:14'),(273,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',39,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 26, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:28:14','2025-07-28 21:28:14'),(274,NULL,'default','Goods Receipt created from Purchase Order','App\\Models\\GoodsReceipt',NULL,26,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:28:14','2025-07-28 21:28:14'),(275,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',26,'App\\Models\\User',25,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 21:28:20','2025-07-28 21:28:20'),(276,NULL,'default','Goods Receipt submitted','App\\Models\\GoodsReceipt',NULL,26,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:28:20','2025-07-28 21:28:20'),(277,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',26,'App\\Models\\User',25,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-07-28T21:28:22.000000Z\", \"acknowledged_by\": 25}}',NULL,'2025-07-28 21:28:22','2025-07-28 21:28:22'),(278,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,26,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:28:22','2025-07-28 21:28:22'),(279,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',26,'App\\Models\\User',25,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-07-28T21:29:05.000000Z\", \"approved_by\": 25}}',NULL,'2025-07-28 21:29:05','2025-07-28 21:29:05'),(280,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,26,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:29:05','2025-07-28 21:29:05'),(281,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',26,'App\\Models\\User',25,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(282,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',37,'App\\Models\\User',25,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 15, \"qty_received\": 15, \"qty_inspected\": 15}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(283,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',37,'App\\Models\\User',25,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(284,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',37,'App\\Models\\User',25,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"1500000.00\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(285,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',38,'App\\Models\\User',25,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(286,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',38,'App\\Models\\User',25,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(287,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',38,'App\\Models\\User',25,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"2000000.00\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(288,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',39,'App\\Models\\User',25,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 15, \"qty_received\": 15, \"qty_inspected\": 15}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(289,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',39,'App\\Models\\User',25,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(290,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',39,'App\\Models\\User',25,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"2250000.00\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(291,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',26,'App\\Models\\User',25,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(292,NULL,'default','Goods Receipt inspected','App\\Models\\GoodsReceipt',NULL,26,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:29:26','2025-07-28 21:29:26'),(293,NULL,'default','created','App\\Models\\DeliveryOrder','created',34,'App\\Models\\User',25,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0002/DO-HO/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-07-28T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"purchase_order_id\": 31, \"tanggal_estimasi_tiba\": \"2025-08-04T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(294,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',36,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"1500000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 34}}',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(295,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',37,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 34}}',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(296,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',38,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"2250000.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 34}}',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(297,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(298,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:31:19','2025-07-28 21:31:19'),(299,NULL,'default','Delivery Order updated','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:31:37','2025-07-28 21:31:37'),(300,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 21:32:12','2025-07-28 21:32:12'),(301,NULL,'default','Delivery Order submitted','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:32:12','2025-07-28 21:32:12'),(302,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-07-28 21:32:15','2025-07-28 21:32:15'),(303,NULL,'default','Delivery Order acknowledged','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:32:15','2025-07-28 21:32:15'),(304,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-07-28 21:32:18','2025-07-28 21:32:18'),(305,NULL,'default','Delivery Order approved','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:32:18','2025-07-28 21:32:18'),(306,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"in_transit\"}}',NULL,'2025-07-28 21:32:29','2025-07-28 21:32:29'),(307,NULL,'default','Delivery Order in transit','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:32:29','2025-07-28 21:32:29'),(308,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',34,'App\\Models\\User',25,'{\"old\": {\"status\": \"in_transit\"}, \"attributes\": {\"status\": \"delivered\"}}',NULL,'2025-07-28 21:32:34','2025-07-28 21:32:34'),(309,NULL,'default','Delivery Order delivered','App\\Models\\DeliveryOrder',NULL,34,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:32:34','2025-07-28 21:32:34'),(310,NULL,'default','created','App\\Models\\DeliveryOrder','created',35,'App\\Models\\User',25,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0002/DO-HO/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-07-28T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"purchase_order_id\": 31, \"tanggal_estimasi_tiba\": \"2025-08-04T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(311,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',39,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"1500000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 35}}',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(312,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',40,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 35}}',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(313,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',41,'App\\Models\\User',25,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"2250000.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 35}}',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(314,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',35,'App\\Models\\User',25,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(315,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,35,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47'),(316,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',35,'App\\Models\\User',25,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 21:36:06','2025-07-28 21:36:06'),(317,NULL,'default','Delivery Order submitted','App\\Models\\DeliveryOrder',NULL,35,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:36:06','2025-07-28 21:36:06'),(318,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',35,'App\\Models\\User',25,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-07-28 21:36:07','2025-07-28 21:36:07'),(319,NULL,'default','Delivery Order acknowledged','App\\Models\\DeliveryOrder',NULL,35,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:36:07','2025-07-28 21:36:07'),(320,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',35,'App\\Models\\User',25,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-07-28 21:36:14','2025-07-28 21:36:14'),(321,NULL,'default','Delivery Order approved','App\\Models\\DeliveryOrder',NULL,35,'App\\Models\\User',25,'[]',NULL,'2025-07-28 21:36:14','2025-07-28 21:36:14'),(322,NULL,'default','created','App\\Models\\GoodsReceipt','created',27,'App\\Models\\User',28,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"0003/GR-CAB/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_gr\": \"2025-07-28T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 35, \"purchase_order_id\": 31, \"tanggal_penerimaan\": \"2025-07-28T17:00:00.000000Z\"}}',NULL,'2025-07-28 21:41:10','2025-07-28 21:41:10'),(323,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',40,'App\\Models\\User',28,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 27, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:41:10','2025-07-28 21:41:10'),(324,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',41,'App\\Models\\User',28,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 27, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:41:10','2025-07-28 21:41:10'),(325,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',42,'App\\Models\\User',28,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"150000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 27, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-07-28 21:41:10','2025-07-28 21:41:10'),(326,NULL,'default','Goods Receipt created from Delivery Order','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:41:10','2025-07-28 21:41:10'),(327,NULL,'default','updated','App\\Models\\OrderList','updated',5,NULL,NULL,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"processed_to_po\"}}',NULL,'2025-07-28 21:44:21','2025-07-28 21:44:21'),(328,NULL,'default','updated','App\\Models\\OrderList','updated',5,NULL,NULL,'{\"old\": {\"status\": \"processed_to_po\"}, \"attributes\": {\"status\": \"outstanding_po\"}}',NULL,'2025-07-28 21:44:44','2025-07-28 21:44:44'),(329,NULL,'default','updated','App\\Models\\OrderList','updated',5,NULL,NULL,'{\"old\": {\"status\": \"outstanding_po\"}, \"attributes\": {\"status\": \"closed\"}}',NULL,'2025-07-28 21:45:07','2025-07-28 21:45:07'),(330,NULL,'default','Goods Receipt updated','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:48:01','2025-07-28 21:48:01'),(331,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',27,'App\\Models\\User',28,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-28 21:48:05','2025-07-28 21:48:05'),(332,NULL,'default','Goods Receipt submitted','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:48:05','2025-07-28 21:48:05'),(333,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',27,'App\\Models\\User',28,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-07-28T21:48:21.000000Z\", \"acknowledged_by\": 28}}',NULL,'2025-07-28 21:48:21','2025-07-28 21:48:21'),(334,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:48:21','2025-07-28 21:48:21'),(335,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',27,'App\\Models\\User',28,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-07-28T21:48:22.000000Z\", \"approved_by\": 28}}',NULL,'2025-07-28 21:48:22','2025-07-28 21:48:22'),(336,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:48:22','2025-07-28 21:48:22'),(337,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',27,'App\\Models\\User',28,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(338,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',40,'App\\Models\\User',28,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 15, \"qty_received\": 15, \"qty_inspected\": 15}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(339,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',40,'App\\Models\\User',28,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(340,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',40,'App\\Models\\User',28,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"1500000.00\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(341,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',41,'App\\Models\\User',28,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(342,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',41,'App\\Models\\User',28,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(343,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',41,'App\\Models\\User',28,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"2000000.00\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(344,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',42,'App\\Models\\User',28,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 15, \"qty_received\": 15, \"qty_inspected\": 15}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(345,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',42,'App\\Models\\User',28,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(346,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',42,'App\\Models\\User',28,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"2250000.00\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(347,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',27,'App\\Models\\User',28,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"5750000.00\"}}',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(348,NULL,'default','Goods Receipt inspected','App\\Models\\GoodsReceipt',NULL,27,'App\\Models\\User',28,'[]',NULL,'2025-07-28 21:48:41','2025-07-28 21:48:41'),(349,NULL,'default','updated','App\\Models\\Inventory','updated',198,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(350,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,198,NULL,NULL,'[]',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(351,NULL,'default','updated','App\\Models\\Inventory','updated',199,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(352,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,199,NULL,NULL,'[]',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(353,NULL,'default','updated','App\\Models\\Inventory','updated',200,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(354,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,200,NULL,NULL,'[]',NULL,'2025-07-28 21:53:20','2025-07-28 21:53:20'),(355,NULL,'default','updated','App\\Models\\Inventory','updated',183,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(356,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,183,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(357,NULL,'default','updated','App\\Models\\Inventory','updated',184,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(358,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,184,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(359,NULL,'default','updated','App\\Models\\Inventory','updated',185,NULL,NULL,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(360,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,185,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(361,NULL,'default','updated','App\\Models\\Inventory','updated',199,NULL,NULL,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 20}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(362,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,199,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(363,NULL,'default','updated','App\\Models\\Inventory','updated',199,NULL,NULL,'{\"old\": {\"quantity\": 20}, \"attributes\": {\"quantity\": 35}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(364,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,199,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(365,NULL,'default','updated','App\\Models\\Inventory','updated',200,NULL,NULL,'{\"old\": {\"quantity\": 15}, \"attributes\": {\"quantity\": 35}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(366,NULL,'default','Added 20 stock to inventory','App\\Models\\Inventory',NULL,200,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(367,NULL,'default','updated','App\\Models\\Inventory','updated',198,NULL,NULL,'{\"old\": {\"quantity\": 15}, \"attributes\": {\"quantity\": 30}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(368,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,198,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(369,NULL,'default','updated','App\\Models\\Inventory','updated',199,NULL,NULL,'{\"old\": {\"quantity\": 35}, \"attributes\": {\"quantity\": 45}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(370,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,199,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(371,NULL,'default','updated','App\\Models\\Inventory','updated',200,NULL,NULL,'{\"old\": {\"quantity\": 35}, \"attributes\": {\"quantity\": 50}}',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(372,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,200,NULL,NULL,'[]',NULL,'2025-07-28 21:53:30','2025-07-28 21:53:30'),(373,NULL,'default','created','App\\Models\\OrderList','created',6,NULL,NULL,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0003/OL-CAB/25\", \"unit_code\": \"EXC001\", \"unit_name\": \"Excavator Demo\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-07-28T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN123456\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-07-28 23:03:48','2025-07-28 23:03:48'),(374,NULL,'default','created','App\\Models\\OrderListDetail','created',22,NULL,NULL,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": null, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 6, \"jumlah_permintaan\": 12}}',NULL,'2025-07-28 23:04:01','2025-07-28 23:04:01'),(375,NULL,'default','created','App\\Models\\OrderListDetail','created',23,NULL,NULL,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": null, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 6, \"jumlah_permintaan\": 11}}',NULL,'2025-07-28 23:04:01','2025-07-28 23:04:01'),(376,NULL,'default','created','App\\Models\\OrderListDetail','created',24,NULL,NULL,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": null, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 6, \"jumlah_permintaan\": 16}}',NULL,'2025-07-28 23:04:01','2025-07-28 23:04:01'),(377,NULL,'default','updated','App\\Models\\OrderListDetail','updated',22,NULL,NULL,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 8}}',NULL,'2025-07-28 23:04:11','2025-07-28 23:04:11'),(378,NULL,'default','updated','App\\Models\\OrderListDetail','updated',23,NULL,NULL,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 11}}',NULL,'2025-07-28 23:04:11','2025-07-28 23:04:11'),(379,NULL,'default','updated','App\\Models\\OrderListDetail','updated',24,NULL,NULL,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-07-28 23:04:11','2025-07-28 23:04:11'),(380,NULL,'default','created','App\\Models\\PermohonanBarang','created',7,'App\\Models\\User',28,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"unit_code\": \"LOADER-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-07-29T12:13:10.000000Z\", \"requested_by\": \"Rudi Hermawan\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-07-28T17:00:00.000000Z\", \"nomor_permohonan\": \"0003/WO-CAB/25\"}}',NULL,'2025-07-29 12:13:10','2025-07-29 12:13:10'),(381,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',17,'App\\Models\\User',28,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"BELT TIMING\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-008\", \"sisa_barang\": 0, \"sparepart_id\": 60, \"permohonan_id\": 7, \"jumlah_permintaan\": 10}}',NULL,'2025-07-29 12:13:10','2025-07-29 12:13:10'),(382,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',7,'App\\Models\\User',28,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-07-29T12:13:24.000000Z\", \"approved_by\": \"Rudi Hermawan\"}}',NULL,'2025-07-29 12:13:24','2025-07-29 12:13:24'),(383,NULL,'default','created','App\\Models\\OrderList','created',7,'App\\Models\\User',28,'{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0004/OL-CAB/25\", \"unit_code\": \"LOADER-001\", \"unit_name\": \"WHEEL LOADER KOMATSU WA500\", \"keterangan\": null, \"masa_aktif\": \"2025-08-17T17:00:00.000000Z\", \"tanggal_ol\": \"2025-07-28T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN004-KOM-WA500\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-07-29 12:13:48','2025-07-29 12:13:48'),(384,NULL,'default','created','App\\Models\\OrderListDetail','created',25,'App\\Models\\User',28,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"BELT TIMING\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-008\", \"sparepart_id\": 60, \"order_list_id\": 7, \"jumlah_permintaan\": 10}}',NULL,'2025-07-29 12:13:48','2025-07-29 12:13:48'),(385,NULL,'default','updated','App\\Models\\OrderList','updated',7,'App\\Models\\User',28,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-29 12:14:03','2025-07-29 12:14:03'),(386,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,7,'App\\Models\\User',28,'[]',NULL,'2025-07-29 12:14:03','2025-07-29 12:14:03'),(387,NULL,'default','created','App\\Models\\DeliveryOrder','created',36,'App\\Models\\User',1,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0003/DO-HO/07/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-07-30T17:00:00.000000Z\", \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"purchase_order_id\": null, \"tanggal_estimasi_tiba\": \"2025-08-06T17:00:00.000000Z\"}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(388,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',42,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"0.00\", \"qty_ordered\": 12, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 36}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(389,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',43,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 11, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 36}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(390,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',44,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 16, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 36}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(391,NULL,'default','updated','App\\Models\\OrderList','updated',6,'App\\Models\\User',1,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"processed_to_do\"}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(392,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',1,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"0.00\"}}',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(393,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14'),(394,NULL,'default','Delivery Order updated','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:24:49','2025-07-30 23:24:49'),(395,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',25,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-07-30 23:25:24','2025-07-30 23:25:24'),(396,NULL,'default','Delivery Order submitted','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',25,'[]',NULL,'2025-07-30 23:25:24','2025-07-30 23:25:24'),(397,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',25,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-07-30 23:25:44','2025-07-30 23:25:44'),(398,NULL,'default','Delivery Order acknowledged','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',25,'[]',NULL,'2025-07-30 23:25:44','2025-07-30 23:25:44'),(399,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',25,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-07-30 23:25:47','2025-07-30 23:25:47'),(400,NULL,'default','Delivery Order approved','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',25,'[]',NULL,'2025-07-30 23:25:47','2025-07-30 23:25:47'),(401,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',1,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"in_transit\"}}',NULL,'2025-07-30 23:36:24','2025-07-30 23:36:24'),(402,NULL,'default','Delivery Order in transit','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:24','2025-07-30 23:36:24'),(403,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',1,'{\"old\": {\"status\": \"in_transit\"}, \"attributes\": {\"status\": \"delivered\"}}',NULL,'2025-07-30 23:36:31','2025-07-30 23:36:31'),(404,NULL,'default','Delivery Order delivered','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:31','2025-07-30 23:36:31'),(405,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',36,'App\\Models\\User',1,'{\"old\": {\"status\": \"delivered\"}, \"attributes\": {\"status\": \"received\"}}',NULL,'2025-07-30 23:36:50','2025-07-30 23:36:50'),(406,NULL,'default','Added 0 stock to inventory','App\\Models\\Inventory',NULL,198,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:50','2025-07-30 23:36:50'),(407,NULL,'default','Added 0 stock to inventory','App\\Models\\Inventory',NULL,199,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:50','2025-07-30 23:36:50'),(408,NULL,'default','Added 0 stock to inventory','App\\Models\\Inventory',NULL,200,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:50','2025-07-30 23:36:50'),(409,NULL,'default','Delivery Order received and inventory updated','App\\Models\\DeliveryOrder',NULL,36,'App\\Models\\User',1,'[]',NULL,'2025-07-30 23:36:50','2025-07-30 23:36:50');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_nama_brand_unique` (`nama_brand`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'KOMATSU','Brand alat berat terkemuka dari Jepang','2025-07-28 16:06:59','2025-07-28 16:06:59'),(2,'CATERPILLAR','Brand alat berat terkemuka dari Amerika','2025-07-28 16:06:59','2025-07-28 16:06:59'),(3,'HITACHI','Brand alat berat dari Jepang','2025-07-28 16:06:59','2025-07-28 16:06:59'),(4,'VOLVO','Brand alat berat dari Swedia','2025-07-28 16:06:59','2025-07-28 16:06:59'),(5,'LIEBHERR','Brand alat berat dari Jerman','2025-07-28 16:06:59','2025-07-28 16:06:59');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configs`
--

DROP TABLE IF EXISTS `configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` VALUES (1,'app_name','WMS','text','general','App Name',NULL,NULL,2,NULL,'2025-06-14 01:50:09'),(2,'app_logox','configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg','file','general','Logo',NULL,NULL,1,NULL,'2025-06-10 15:49:24'),(3,'app_description','WMS Application','text','general','App Description',NULL,NULL,3,NULL,NULL),(4,'app_keywords','WMS, Warehouse Management System','text','general','App Keyword',NULL,NULL,4,NULL,NULL),(5,'app_author','Runa','text','general','App Author',NULL,NULL,5,NULL,NULL),(6,'order_list_masa_aktif_days','20','number','order_list','Masa Aktif Order List (Hari)',NULL,'required|integer|min:1|max:365',1,'2025-07-15 22:58:38','2025-07-28 22:25:30'),(7,'order_list_masa_aktif_description','Masa aktif default untuk Order List baru (dalam hari)','textarea','order_list','Deskripsi Masa Aktif',NULL,'nullable|string|max:500',2,'2025-07-15 22:58:38','2025-07-15 22:58:38');
/*!40000 ALTER TABLE `configs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_order_details`
--

DROP TABLE IF EXISTS `delivery_order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_order_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `delivery_order_id` bigint unsigned DEFAULT NULL,
  `order_list_detail_id` bigint unsigned DEFAULT NULL,
  `purchase_order_detail_id` bigint unsigned DEFAULT NULL,
  `sparepart_id` bigint unsigned DEFAULT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan_id` bigint unsigned DEFAULT NULL,
  `qty_ordered` int DEFAULT '0',
  `qty_delivered` int DEFAULT '0',
  `qty_received` int DEFAULT '0',
  `unit_price` decimal(15,2) DEFAULT '0.00',
  `total_price` decimal(15,2) DEFAULT '0.00',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `delivery_order_details_delivery_order_id_foreign` (`delivery_order_id`),
  KEY `delivery_order_details_purchase_order_detail_id_foreign` (`purchase_order_detail_id`),
  KEY `delivery_order_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `delivery_order_details_satuan_id_foreign` (`satuan_id`),
  KEY `delivery_order_details_created_by_foreign` (`created_by`),
  KEY `delivery_order_details_updated_by_foreign` (`updated_by`),
  KEY `delivery_order_details_deleted_by_foreign` (`deleted_by`),
  KEY `delivery_order_details_order_list_detail_id_foreign` (`order_list_detail_id`),
  CONSTRAINT `delivery_order_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `delivery_order_details_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_order_details`
--

LOCK TABLES `delivery_order_details` WRITE;
/*!40000 ALTER TABLE `delivery_order_details` DISABLE KEYS */;
INSERT INTO `delivery_order_details` VALUES (33,33,16,NULL,54,'SPR-002','AIR FILTER','-',11,10,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28',NULL),(34,33,17,NULL,54,'SPR-002','AIR FILTER','-',11,15,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28',NULL),(35,33,18,NULL,55,'SPR-003','FUEL FILTER','-',11,20,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-28 19:41:28','2025-07-28 19:41:28',NULL),(39,35,NULL,35,53,'SPR-001','OIL FILTER','CATERPILLAR',11,15,0,0,100000.00,1500000.00,NULL,25,NULL,NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47',NULL),(40,35,NULL,36,54,'SPR-002','AIR FILTER','HITACHI',11,10,0,0,200000.00,2000000.00,NULL,25,NULL,NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47',NULL),(41,35,NULL,37,55,'SPR-003','FUEL FILTER','KOMATSU',11,15,0,0,150000.00,2250000.00,NULL,25,NULL,NULL,'2025-07-28 21:35:47','2025-07-28 21:35:47',NULL),(42,36,22,NULL,53,'SPR-001','OIL FILTER','-',11,12,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14',NULL),(43,36,23,NULL,54,'SPR-002','AIR FILTER','-',11,11,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14',NULL),(44,36,24,NULL,55,'SPR-003','FUEL FILTER','-',11,16,0,0,0.00,0.00,NULL,1,NULL,NULL,'2025-07-30 23:24:14','2025-07-30 23:24:14',NULL);
/*!40000 ALTER TABLE `delivery_order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_orders`
--

DROP TABLE IF EXISTS `delivery_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_do` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_list_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_do` date DEFAULT NULL,
  `tanggal_estimasi_tiba` date DEFAULT NULL,
  `tanggal_aktual_tiba` date DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','in_transit','delivered','received','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'IDR',
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `delivered_by` bigint unsigned DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `received_by` bigint unsigned DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `delivery_orders_nomor_do_unique` (`nomor_do`),
  KEY `delivery_orders_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `delivery_orders_supplier_id_foreign` (`supplier_id`),
  KEY `delivery_orders_lokasi_id_foreign` (`lokasi_id`),
  KEY `delivery_orders_created_by_foreign` (`created_by`),
  KEY `delivery_orders_updated_by_foreign` (`updated_by`),
  KEY `delivery_orders_deleted_by_foreign` (`deleted_by`),
  KEY `delivery_orders_approved_by_foreign` (`approved_by`),
  KEY `delivery_orders_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `delivery_orders_rejected_by_foreign` (`rejected_by`),
  KEY `delivery_orders_delivered_by_foreign` (`delivered_by`),
  KEY `delivery_orders_received_by_foreign` (`received_by`),
  KEY `delivery_orders_sending_lokasi_id_foreign` (`sending_lokasi_id`),
  KEY `delivery_orders_receiving_lokasi_id_foreign` (`receiving_lokasi_id`),
  KEY `delivery_orders_order_list_id_foreign` (`order_list_id`),
  CONSTRAINT `delivery_orders_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_delivered_by_foreign` FOREIGN KEY (`delivered_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_orders_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_orders`
--

LOCK TABLES `delivery_orders` WRITE;
/*!40000 ALTER TABLE `delivery_orders` DISABLE KEYS */;
INSERT INTO `delivery_orders` VALUES (33,'0001/DO-HO/07/25',4,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-29','2025-08-05',NULL,'delivered','urgent','Keterangan OL','Remarks OL',NULL,0.00,'IDR',18,18,19,1,25,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 19:41:28','2025-07-28 20:28:25',NULL),(35,'0002/DO-HO/07/25',NULL,31,11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-07-29','2025-08-05',NULL,'approved','urgent',NULL,NULL,NULL,5750000.00,'IDR',18,18,19,25,25,NULL,25,'2025-07-28 21:36:14',25,'2025-07-28 21:36:07',NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:35:47','2025-07-28 21:36:14',NULL),(36,'0003/DO-HO/07/25',6,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-31','2025-08-07',NULL,'received','urgent',NULL,NULL,NULL,0.00,'IDR',18,18,19,1,1,NULL,25,'2025-07-30 23:25:47',25,'2025-07-30 23:25:44',NULL,NULL,1,'2025-07-30 23:36:31',1,'2025-07-30 23:36:50','2025-07-30 23:24:14','2025-07-30 23:36:50',NULL);
/*!40000 ALTER TABLE `delivery_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `goods_receipt_details`
--

DROP TABLE IF EXISTS `goods_receipt_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `goods_receipt_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `goods_receipt_id` bigint unsigned NOT NULL,
  `delivery_order_detail_id` bigint unsigned DEFAULT NULL,
  `purchase_order_detail_id` bigint unsigned DEFAULT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan_id` bigint unsigned NOT NULL,
  `qty_ordered` int NOT NULL DEFAULT '0',
  `qty_delivered` int NOT NULL DEFAULT '0',
  `qty_received` int NOT NULL DEFAULT '0',
  `qty_inspected` int NOT NULL DEFAULT '0',
  `qty_accepted` int NOT NULL DEFAULT '0',
  `qty_rejected` int NOT NULL DEFAULT '0',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `inspection_status` enum('pending','passed','failed','partial') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `inspection_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `goods_receipt_details_delivery_order_detail_id_foreign` (`delivery_order_detail_id`),
  KEY `goods_receipt_details_purchase_order_detail_id_foreign` (`purchase_order_detail_id`),
  KEY `goods_receipt_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `goods_receipt_details_satuan_id_foreign` (`satuan_id`),
  KEY `goods_receipt_details_created_by_foreign` (`created_by`),
  KEY `goods_receipt_details_updated_by_foreign` (`updated_by`),
  KEY `goods_receipt_details_deleted_by_foreign` (`deleted_by`),
  KEY `goods_receipt_details_goods_receipt_id_sparepart_id_index` (`goods_receipt_id`,`sparepart_id`),
  KEY `goods_receipt_details_inspection_status_index` (`inspection_status`),
  CONSTRAINT `goods_receipt_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipt_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipt_details_delivery_order_detail_id_foreign` FOREIGN KEY (`delivery_order_detail_id`) REFERENCES `delivery_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `goods_receipt_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipt_details`
--

LOCK TABLES `goods_receipt_details` WRITE;
/*!40000 ALTER TABLE `goods_receipt_details` DISABLE KEYS */;
INSERT INTO `goods_receipt_details` VALUES (27,22,33,NULL,54,'SPR-002','AIR FILTER','-',11,10,0,0,0,0,0,0.00,0.00,'pending',NULL,NULL,27,NULL,NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44',NULL),(28,22,34,NULL,54,'SPR-002','AIR FILTER','-',11,15,0,0,0,0,0,0.00,0.00,'pending',NULL,NULL,27,NULL,NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44',NULL),(29,22,35,NULL,55,'SPR-003','FUEL FILTER','-',11,20,0,0,0,0,0,0.00,0.00,'pending',NULL,NULL,27,NULL,NULL,'2025-07-28 20:39:44','2025-07-28 20:39:44',NULL),(30,23,33,NULL,54,'SPR-002','AIR FILTER','-',11,10,0,10,10,10,0,0.00,0.00,'passed',NULL,NULL,27,27,NULL,'2025-07-28 20:40:26','2025-07-28 20:45:42',NULL),(31,23,34,NULL,54,'SPR-002','AIR FILTER','-',11,15,0,15,15,15,0,0.00,0.00,'passed',NULL,NULL,27,27,NULL,'2025-07-28 20:40:26','2025-07-28 20:45:42',NULL),(32,23,35,NULL,55,'SPR-003','FUEL FILTER','-',11,20,0,20,20,20,0,0.00,0.00,'passed',NULL,NULL,27,27,NULL,'2025-07-28 20:40:26','2025-07-28 20:45:42',NULL),(34,25,NULL,35,53,'SPR-001','OIL FILTER','CATERPILLAR',11,15,0,0,0,0,0,100000.00,0.00,'pending',NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28',NULL),(35,25,NULL,36,54,'SPR-002','AIR FILTER','HITACHI',11,10,0,0,0,0,0,200000.00,0.00,'pending',NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28',NULL),(36,25,NULL,37,55,'SPR-003','FUEL FILTER','KOMATSU',11,15,0,0,0,0,0,150000.00,0.00,'pending',NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:27:28','2025-07-28 21:27:28',NULL),(37,26,NULL,35,53,'SPR-001','OIL FILTER','CATERPILLAR',11,15,0,15,15,15,0,100000.00,1500000.00,'passed',NULL,NULL,25,25,NULL,'2025-07-28 21:28:14','2025-07-28 21:29:26',NULL),(38,26,NULL,36,54,'SPR-002','AIR FILTER','HITACHI',11,10,0,10,10,10,0,200000.00,2000000.00,'passed',NULL,NULL,25,25,NULL,'2025-07-28 21:28:14','2025-07-28 21:29:26',NULL),(39,26,NULL,37,55,'SPR-003','FUEL FILTER','KOMATSU',11,15,0,15,15,15,0,150000.00,2250000.00,'passed',NULL,NULL,25,25,NULL,'2025-07-28 21:28:14','2025-07-28 21:29:26',NULL),(40,27,39,35,53,'SPR-001','OIL FILTER','CATERPILLAR',11,15,0,15,15,15,0,100000.00,1500000.00,'passed',NULL,NULL,28,28,NULL,'2025-07-28 21:41:10','2025-07-28 21:48:41',NULL),(41,27,40,36,54,'SPR-002','AIR FILTER','HITACHI',11,10,0,10,10,10,0,200000.00,2000000.00,'passed',NULL,NULL,28,28,NULL,'2025-07-28 21:41:10','2025-07-28 21:48:41',NULL),(42,27,41,37,55,'SPR-003','FUEL FILTER','KOMATSU',11,15,0,15,15,15,0,150000.00,2250000.00,'passed',NULL,NULL,28,28,NULL,'2025-07-28 21:41:10','2025-07-28 21:48:41',NULL);
/*!40000 ALTER TABLE `goods_receipt_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `goods_receipts`
--

DROP TABLE IF EXISTS `goods_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `goods_receipts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_gr` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_order_id` bigint unsigned DEFAULT NULL,
  `purchase_order_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `supplier_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_gr` date NOT NULL,
  `tanggal_penerimaan` date NOT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','inspected','received','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `inspection_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `received_by` bigint unsigned DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `goods_receipts_nomor_gr_unique` (`nomor_gr`),
  KEY `goods_receipts_delivery_order_id_foreign` (`delivery_order_id`),
  KEY `goods_receipts_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `goods_receipts_lokasi_id_foreign` (`lokasi_id`),
  KEY `goods_receipts_created_by_foreign` (`created_by`),
  KEY `goods_receipts_updated_by_foreign` (`updated_by`),
  KEY `goods_receipts_deleted_by_foreign` (`deleted_by`),
  KEY `goods_receipts_approved_by_foreign` (`approved_by`),
  KEY `goods_receipts_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `goods_receipts_rejected_by_foreign` (`rejected_by`),
  KEY `goods_receipts_received_by_foreign` (`received_by`),
  KEY `goods_receipts_status_lokasi_id_index` (`status`,`lokasi_id`),
  KEY `goods_receipts_supplier_id_lokasi_id_index` (`supplier_id`,`lokasi_id`),
  KEY `goods_receipts_tanggal_gr_lokasi_id_index` (`tanggal_gr`,`lokasi_id`),
  KEY `goods_receipts_priority_lokasi_id_index` (`priority`,`lokasi_id`),
  KEY `goods_receipts_sending_lokasi_id_foreign` (`sending_lokasi_id`),
  KEY `goods_receipts_receiving_lokasi_id_foreign` (`receiving_lokasi_id`),
  CONSTRAINT `goods_receipts_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipts`
--

LOCK TABLES `goods_receipts` WRITE;
/*!40000 ALTER TABLE `goods_receipts` DISABLE KEYS */;
INSERT INTO `goods_receipts` VALUES (19,'TEST-GR-001',33,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-29','2025-07-29','draft','normal',NULL,NULL,NULL,NULL,0.00,'IDR',19,18,19,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 20:37:21','2025-07-28 20:37:31','2025-07-28 20:37:31'),(21,'TEST-GR-002',33,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-29','2025-07-29','draft','normal',NULL,NULL,NULL,NULL,0.00,'IDR',19,18,19,27,NULL,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 20:39:09','2025-07-28 20:40:09','2025-07-28 20:40:09'),(22,'TEST-GR-003',33,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-29','2025-07-29','draft','normal',NULL,NULL,NULL,NULL,0.00,'IDR',19,18,19,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 20:39:44','2025-07-28 20:39:49','2025-07-28 20:39:49'),(23,'0001/GR-CAB/07/25',33,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-29','2025-07-29','inspected','urgent',NULL,NULL,NULL,NULL,0.00,'IDR',19,18,19,27,27,NULL,27,'2025-07-28 20:45:17',27,'2025-07-28 20:45:15',NULL,NULL,NULL,NULL,'2025-07-28 20:40:26','2025-07-28 20:58:59',NULL),(25,'0002/GR-ADG/07/25',NULL,31,11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-07-29','2025-07-29','draft','normal','Test','Test',NULL,NULL,0.00,'IDR',NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:27:28','2025-07-28 21:27:46','2025-07-28 21:27:46'),(26,'0002/GR-HO/07/25',NULL,31,11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-07-29','2025-07-29','inspected','urgent',NULL,NULL,NULL,NULL,5750000.00,'IDR',18,18,18,25,25,NULL,25,'2025-07-28 21:29:05',25,'2025-07-28 21:28:22',NULL,NULL,NULL,NULL,'2025-07-28 21:28:14','2025-07-28 21:29:26',NULL),(27,'0003/GR-CAB/07/25',35,31,11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-07-29','2025-07-29','inspected','urgent',NULL,NULL,NULL,NULL,5750000.00,'IDR',19,18,19,28,28,NULL,28,'2025-07-28 21:48:22',28,'2025-07-28 21:48:21',NULL,NULL,NULL,NULL,'2025-07-28 21:41:10','2025-07-28 21:48:41',NULL);
/*!40000 ALTER TABLE `goods_receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_inquiry` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_inquiry` date NOT NULL,
  `category` enum('urgent','normal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `unit_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inquiries_nomor_inquiry_unique` (`nomor_inquiry`),
  KEY `inquiries_lokasi_id_foreign` (`lokasi_id`),
  KEY `inquiries_created_by_foreign` (`created_by`),
  CONSTRAINT `inquiries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiries_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
INSERT INTO `inquiries` VALUES (4,'0001/INQ-HO/07/25','2025-07-29','urgent',NULL,'EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200',18,25,'2025-07-28 21:07:30','2025-07-28 21:07:30');
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiry_details`
--

DROP TABLE IF EXISTS `inquiry_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiry_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint unsigned NOT NULL,
  `order_list_id` bigint unsigned DEFAULT NULL,
  `order_list_detail_id` bigint unsigned DEFAULT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `qty` int NOT NULL,
  `satuan_id` bigint unsigned NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lokasi_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_details_inquiry_id_foreign` (`inquiry_id`),
  KEY `inquiry_details_order_list_id_foreign` (`order_list_id`),
  KEY `inquiry_details_order_list_detail_id_foreign` (`order_list_detail_id`),
  KEY `inquiry_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `inquiry_details_satuan_id_foreign` (`satuan_id`),
  KEY `inquiry_details_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `inquiry_details_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_details_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiry_details_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiry_details_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiry_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiry_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_details`
--

LOCK TABLES `inquiry_details` WRITE;
/*!40000 ALTER TABLE `inquiry_details` DISABLE KEYS */;
INSERT INTO `inquiry_details` VALUES (8,4,5,19,53,15,12,NULL,18,'2025-07-28 21:07:30','2025-07-28 21:07:30'),(9,4,5,20,54,10,12,NULL,18,'2025-07-28 21:07:30','2025-07-28 21:07:30'),(10,4,5,21,55,15,12,NULL,18,'2025-07-28 21:07:30','2025-07-28 21:07:30');
/*!40000 ALTER TABLE `inquiry_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiry_supplier`
--

DROP TABLE IF EXISTS `inquiry_supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiry_supplier` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint unsigned NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_supplier_inquiry_id_foreign` (`inquiry_id`),
  KEY `inquiry_supplier_supplier_id_foreign` (`supplier_id`),
  KEY `inquiry_supplier_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `inquiry_supplier_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_supplier_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inquiry_supplier_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_supplier`
--

LOCK TABLES `inquiry_supplier` WRITE;
/*!40000 ALTER TABLE `inquiry_supplier` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiry_supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiry_supplier_feedbacks`
--

DROP TABLE IF EXISTS `inquiry_supplier_feedbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiry_supplier_feedbacks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint unsigned NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `inquiry_detail_id` bigint unsigned NOT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_supplier_feedbacks_inquiry_id_foreign` (`inquiry_id`),
  KEY `inquiry_supplier_feedbacks_supplier_id_foreign` (`supplier_id`),
  KEY `inquiry_supplier_feedbacks_inquiry_detail_id_foreign` (`inquiry_detail_id`),
  CONSTRAINT `inquiry_supplier_feedbacks_inquiry_detail_id_foreign` FOREIGN KEY (`inquiry_detail_id`) REFERENCES `inquiry_details` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_supplier_feedbacks_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_supplier_feedbacks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_supplier_feedbacks`
--

LOCK TABLES `inquiry_supplier_feedbacks` WRITE;
/*!40000 ALTER TABLE `inquiry_supplier_feedbacks` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiry_supplier_feedbacks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiry_suppliers`
--

DROP TABLE IF EXISTS `inquiry_suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiry_suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint unsigned NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_suppliers_inquiry_id_foreign` (`inquiry_id`),
  KEY `inquiry_suppliers_supplier_id_foreign` (`supplier_id`),
  KEY `inquiry_suppliers_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `inquiry_suppliers_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_suppliers_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inquiry_suppliers_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_suppliers`
--

LOCK TABLES `inquiry_suppliers` WRITE;
/*!40000 ALTER TABLE `inquiry_suppliers` DISABLE KEYS */;
INSERT INTO `inquiry_suppliers` VALUES (8,4,11,18,NULL,NULL,NULL,NULL,NULL,'2025-07-28 21:07:30','2025-07-28 21:07:30');
/*!40000 ALTER TABLE `inquiry_suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=208 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES (183,53,18,15,5,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 21:53:30',NULL),(184,54,18,10,3,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 21:53:30',NULL),(185,55,18,15,4,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 21:53:30',NULL),(186,56,18,0,10,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(187,57,18,0,8,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(188,58,18,0,6,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(189,59,18,0,12,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(190,60,18,0,2,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(191,61,18,0,1,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(192,62,18,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:37',NULL),(198,53,19,30,5,NULL,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-07-30 23:36:50',NULL),(199,54,19,45,3,NULL,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-07-30 23:36:50',NULL),(200,55,19,50,4,NULL,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-07-30 23:36:50',NULL),(201,56,19,0,10,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(202,57,19,0,8,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(203,58,19,0,6,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(204,59,19,0,12,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(205,60,19,0,2,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(206,61,19,0,1,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL),(207,62,19,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-07-28 17:42:30',NULL);
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item_group_items`
--

DROP TABLE IF EXISTS `item_group_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `item_group_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_group_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_group_items_item_group_id_sparepart_id_unique` (`item_group_id`,`sparepart_id`),
  KEY `item_group_items_sparepart_id_foreign` (`sparepart_id`),
  KEY `item_group_items_created_by_foreign` (`created_by`),
  KEY `item_group_items_updated_by_foreign` (`updated_by`),
  CONSTRAINT `item_group_items_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_group_items_item_group_id_foreign` FOREIGN KEY (`item_group_id`) REFERENCES `item_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_group_items_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_group_items_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_group_items`
--

LOCK TABLES `item_group_items` WRITE;
/*!40000 ALTER TABLE `item_group_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `item_group_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item_groups`
--

DROP TABLE IF EXISTS `item_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `item_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_groups_created_by_foreign` (`created_by`),
  KEY `item_groups_updated_by_foreign` (`updated_by`),
  KEY `item_groups_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `item_groups_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_groups_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `item_groups_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_groups`
--

LOCK TABLES `item_groups` WRITE;
/*!40000 ALTER TABLE `item_groups` DISABLE KEYS */;
INSERT INTO `item_groups` VALUES (6,'SPAREPART MESIN','Kelompok barang untuk sparepart mesin dan engine',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(7,'OLI & PELUMAS','Kelompok barang untuk oli dan pelumas',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(8,'BAN & RODA','Kelompok barang untuk ban dan komponen roda',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(9,'TOOLS & EQUIPMENT','Kelompok barang untuk tools dan peralatan',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(10,'CONSUMABLE','Kelompok barang untuk barang habis pakai',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL);
/*!40000 ALTER TABLE `item_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_biaya_tambahan`
--

DROP TABLE IF EXISTS `master_biaya_tambahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_biaya_tambahan`
--

LOCK TABLES `master_biaya_tambahan` WRITE;
/*!40000 ALTER TABLE `master_biaya_tambahan` DISABLE KEYS */;
INSERT INTO `master_biaya_tambahan` VALUES (8,'ONGKOS KIRIM','Biaya pengiriman barang dari supplier','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(9,'BIAYA PACKING','Biaya packing dan pengemasan barang','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(10,'ASURANSI','Biaya asuransi pengiriman barang','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(11,'BEA CUKAI','Biaya bea cukai untuk barang import','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(12,'BIAYA LAINNYA','Biaya tambahan lainnya yang tidak terduga','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `master_biaya_tambahan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_data_lokasi`
--

DROP TABLE IF EXISTS `master_data_lokasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_data_lokasi`
--

LOCK TABLES `master_data_lokasi` WRITE;
/*!40000 ALTER TABLE `master_data_lokasi` DISABLE KEYS */;
INSERT INTO `master_data_lokasi` VALUES (18,'PUSAT (HO) - JAKARTA','HO','Jakarta','DKI Jakarta','Indonesia','12190','Jl. Sudirman No. 123, Jakarta Pusat','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL),(19,'SITE (CABANG) - CIKARANG','CAB','Cikarang','Jawa Barat','Indonesia','17530','Jl. Industri Raya No. 45, Cikarang, Bekasi','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL);
/*!40000 ALTER TABLE `master_data_lokasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_jabatan`
--

DROP TABLE IF EXISTS `master_jabatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jabatan`
--

LOCK TABLES `master_jabatan` WRITE;
/*!40000 ALTER TABLE `master_jabatan` DISABLE KEYS */;
INSERT INTO `master_jabatan` VALUES (11,'DIR','Direktur','Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan',5,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(12,'MGR','Manager','Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu',4,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(13,'SPV','Supervisor','Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian',3,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(14,'ADM','Admin','Administrator, bertanggung jawab atas administrasi dan data entry',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(15,'STF','Staff','Staff, bertanggung jawab atas tugas operasional sesuai bidangnya',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(16,'OPR','Operator','Operator, bertanggung jawab atas operasi mesin dan peralatan',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(17,'TKN','Teknisi','Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(18,'WHR','Warehouse','Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(19,'PUR','Purchasing','Staff purchasing, bertanggung jawab atas pembelian dan procurement',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(20,'ACC','Accounting','Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL);
/*!40000 ALTER TABLE `master_jabatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_jenis_barang`
--

DROP TABLE IF EXISTS `master_jenis_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jenis_barang`
--

LOCK TABLES `master_jenis_barang` WRITE;
/*!40000 ALTER TABLE `master_jenis_barang` DISABLE KEYS */;
INSERT INTO `master_jenis_barang` VALUES (8,'SPAREPART','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(9,'OLI & PELUMAS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(10,'BAN','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(11,'TOOLS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(12,'CONSUMABLE','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `master_jenis_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_jenis_unit`
--

DROP TABLE IF EXISTS `master_jenis_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jenis_unit`
--

LOCK TABLES `master_jenis_unit` WRITE;
/*!40000 ALTER TABLE `master_jenis_unit` DISABLE KEYS */;
INSERT INTO `master_jenis_unit` VALUES (9,'EXCAVATOR','Jenis unit excavator untuk penggalian','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(10,'BULLDOZER','Jenis unit bulldozer untuk perataan tanah','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(11,'WHEEL LOADER','Jenis unit wheel loader untuk pemuatan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(12,'DUMP TRUCK','Jenis unit dump truck untuk pengangkutan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(13,'CRANE','Jenis unit crane untuk pengangkatan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL);
/*!40000 ALTER TABLE `master_jenis_unit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_kelompok`
--

DROP TABLE IF EXISTS `master_kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_kelompok`
--

LOCK TABLES `master_kelompok` WRITE;
/*!40000 ALTER TABLE `master_kelompok` DISABLE KEYS */;
INSERT INTO `master_kelompok` VALUES (8,'ENGINE','ENGINE PARTS','Kelompok sparepart untuk engine/mesin',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(9,'UNDER','UNDERCARRIAGE','Kelompok sparepart untuk undercarriage',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(10,'HYDRA','HYDRAULIC','Kelompok sparepart untuk sistem hydraulic',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(11,'ELECT','ELECTRICAL','Kelompok sparepart untuk sistem electrical',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(12,'BODY','BODY PARTS','Kelompok sparepart untuk body dan komponen eksterior',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL);
/*!40000 ALTER TABLE `master_kelompok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_merek`
--

DROP TABLE IF EXISTS `master_merek`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_merek`
--

LOCK TABLES `master_merek` WRITE;
/*!40000 ALTER TABLE `master_merek` DISABLE KEYS */;
INSERT INTO `master_merek` VALUES (7,'KOM','KOMATSU','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(8,'CAT','CATERPILLAR','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(9,'HIT','HITACHI','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(10,'VOL','VOLVO','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(11,'LIE','LIEBHERR','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `master_merek` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_posisi_barang`
--

DROP TABLE IF EXISTS `master_posisi_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_posisi_barang`
--

LOCK TABLES `master_posisi_barang` WRITE;
/*!40000 ALTER TABLE `master_posisi_barang` DISABLE KEYS */;
INSERT INTO `master_posisi_barang` VALUES (8,'GUDANG UTAMA','Posisi di gudang utama untuk barang umum','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(9,'GUDANG SPAREPART','Posisi di gudang sparepart untuk komponen mesin','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(10,'GUDANG OLI','Posisi di gudang oli untuk pelumas dan oli','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(11,'GUDANG TOOLS','Posisi di gudang tools untuk peralatan dan perkakas','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(12,'GUDANG BAN','Posisi di gudang ban untuk ban kendaraan dan alat berat','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL);
/*!40000 ALTER TABLE `master_posisi_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_satuan`
--

DROP TABLE IF EXISTS `master_satuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_satuan`
--

LOCK TABLES `master_satuan` WRITE;
/*!40000 ALTER TABLE `master_satuan` DISABLE KEYS */;
INSERT INTO `master_satuan` VALUES (11,'PCS','PIECES','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(12,'BOX','BOX','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(13,'KG','KILOGRAM','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(14,'M','METER','2025-07-28 15:51:38',NULL,'2025-07-28 15:51:38',NULL,NULL,NULL),(15,'LTR','LITER','2025-07-28 15:51:38',NULL,'2025-07-28 15:51:38',NULL,NULL,NULL);
/*!40000 ALTER TABLE `master_satuan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_sparepart`
--

DROP TABLE IF EXISTS `master_sparepart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_sparepart` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_sparepart` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_sparepart` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `jenis_barang_id` bigint unsigned DEFAULT NULL,
  `peringatan_stock` int NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_sparepart_nomor_part_unique` (`nomor_part`),
  KEY `master_sparepart_created_by_foreign` (`created_by`),
  KEY `master_sparepart_updated_by_foreign` (`updated_by`),
  KEY `master_sparepart_deleted_by_foreign` (`deleted_by`),
  KEY `master_sparepart_jenis_barang_id_foreign` (`jenis_barang_id`),
  CONSTRAINT `master_sparepart_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`),
  CONSTRAINT `master_sparepart_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_sparepart`
--

LOCK TABLES `master_sparepart` WRITE;
/*!40000 ALTER TABLE `master_sparepart` DISABLE KEYS */;
INSERT INTO `master_sparepart` VALUES (53,'SPR-001','OIL FILTER','10-15W','Oil filter untuk mesin diesel',8,5,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(54,'SPR-002','AIR FILTER','Standard','Air filter untuk sistem udara',8,3,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(55,'SPR-003','FUEL FILTER','10 Micron','Fuel filter untuk sistem bahan bakar',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(56,'SPR-004','HYDRAULIC OIL','ISO VG 46','Hydraulic oil untuk sistem hidrolik',8,10,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(57,'SPR-005','ENGINE OIL','15W-40','Engine oil untuk mesin diesel',8,8,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(58,'SPR-006','BRAKE PAD','Standard','Brake pad untuk sistem rem',8,6,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(59,'SPR-007','SPARK PLUG','NGK BPR6ES','Spark plug untuk mesin bensin',8,12,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(60,'SPR-008','BELT TIMING','6PK-2000','Timing belt untuk mesin',8,2,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(61,'SPR-009','WATER PUMP','Standard','Water pump untuk sistem pendingin',8,1,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL),(62,'SPR-010','RADIATOR HOSE','32mm','Radiator hose untuk sistem pendingin',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL);
/*!40000 ALTER TABLE `master_sparepart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_status_order_list`
--

DROP TABLE IF EXISTS `master_status_order_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_status_order_list`
--

LOCK TABLES `master_status_order_list` WRITE;
/*!40000 ALTER TABLE `master_status_order_list` DISABLE KEYS */;
INSERT INTO `master_status_order_list` VALUES (1,'DRAFT','Status draft untuk order list yang masih dalam penyusunan','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(2,'SUBMITTED','Status submitted untuk order list yang sudah diajukan','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(3,'PROCESSED TO PO','Status processed to PO untuk order list yang sudah diproses menjadi PO','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(4,'OUTSTANDING PO','Status outstanding PO untuk order list yang masih dalam proses PO','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(5,'CLOSED','Status closed untuk order list yang sudah selesai','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL);
/*!40000 ALTER TABLE `master_status_order_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_supplier`
--

DROP TABLE IF EXISTS `master_supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_supplier`
--

LOCK TABLES `master_supplier` WRITE;
/*!40000 ALTER TABLE `master_supplier` DISABLE KEYS */;
INSERT INTO `master_supplier` VALUES (9,'PT. SUPPLIER UTAMA','Jl. Industri Raya No. 123, Jakarta Utara','Jakarta Utara','DKI Jakarta','Indonesia','14120','021-555-0101','info@supplierutama.com','Budi Santoso','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','Jakarta Selatan','DKI Jakarta','Indonesia','12190','021-555-0202','contact@mitrasejahtera.co.id','Sari Dewi','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','Jakarta Pusat','DKI Jakarta','Indonesia','12190','021-555-0303','sales@sinarabadi.com','Ahmad Wijaya','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(12,'UD. BERKAH MAKMUR','Jl. Mangga Dua No. 321, Jakarta Barat','Jakarta Barat','DKI Jakarta','Indonesia','11230','021-555-0404','info@berkahmakmur.com','Linda Sari','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL);
/*!40000 ALTER TABLE `master_supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_unit`
--

DROP TABLE IF EXISTS `master_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `kode_unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nama_unit` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `id_jenis_unit` bigint unsigned NOT NULL,
  `serial_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_unit`
--

LOCK TABLES `master_unit` WRITE;
/*!40000 ALTER TABLE `master_unit` DISABLE KEYS */;
INSERT INTO `master_unit` VALUES (12,1,'EXCA-001','EXCAVATOR KOMATSU PC200',1,9,'SN001-KOM-PC200',NULL,'2025-07-28 16:07:33','2025-07-28 16:10:10',NULL,NULL),(13,1,'EXCA-002','EXCAVATOR KOMATSU PC300',1,9,'SN002-KOM-PC300',NULL,'2025-07-28 16:07:33','2025-07-28 16:10:10',NULL,NULL),(14,1,'DOZER-001','BULLDOZER KOMATSU D85',1,9,'SN003-KOM-D85',NULL,'2025-07-28 16:07:33','2025-07-28 16:10:10',NULL,NULL),(15,1,'LOADER-001','WHEEL LOADER KOMATSU WA500',1,9,'SN004-KOM-WA500',NULL,'2025-07-28 16:07:33','2025-07-28 16:10:10',NULL,NULL),(16,1,'TRUCK-001','DUMP TRUCK KOMATSU HD785',1,9,'SN005-KOM-HD785',NULL,'2025-07-28 16:07:33','2025-07-28 16:10:10',NULL,NULL);
/*!40000 ALTER TABLE `master_unit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2025_06_10_073203_create_permission_tables',1),(6,'2025_06_10_223825_create_configs_table',2),(7,'2025_06_11_223740_create_master_data_lokasi_table',3),(8,'2024_03_21_000001_create_master_satuan_table',4),(9,'2024_03_21_000002_create_master_unit_table',5),(11,'2025_06_11_234230_create_master_jenis_barang_table',7),(12,'2025_06_12_002923_create_master_posisi_barang_table',8),(15,'2025_06_12_003655_create_master_supplier_table',9),(16,'2025_06_12_010145_add_columns_to_master_posisi_barang_table',10),(17,'2025_06_12_010732_add_columns_to_master_supplier_table',11),(18,'2025_06_12_011434_create_master_status_order_list_table',12),(19,'2025_06_11_232356_create_master_merek_table',13),(20,'2025_06_12_230405_add_kode_merek_to_master_merek_table',14),(23,'2025_06_12_004929_update_existing_master_satuan_records',15),(24,'2025_06_12_231107_create_master_jenis_unit_table',15),(26,'2025_06_12_234024_add_deleted_at_to_master_unit_table',16),(27,'2025_06_12_233648_update_master_unit_table_add_foreign_keys',17),(28,'2025_06_12_234024_add_updated_by_to_master_jenis_unit_table',17),(29,'2025_06_13_003547_add_updated_by_to_master_unit_table',17),(30,'2025_06_13_003708_add_updated_by_to_master_unit_table',17),(31,'2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table',18),(32,'2025_06_13_004639_create_master_biaya_tambahan_table',19),(33,'2025_06_13_015049_add_biaya_tambahan_permissions',19),(34,'2025_06_13_031456_create_master_kelompok_table',20),(35,'2025_06_13_031457_add_kelompok_permissions',20),(36,'2025_06_13_032216_add_kelompok_permissions',21),(37,'2024_03_21_create_master_sparepart_table',22),(38,'2025_06_13_073433_create_activity_log_table',23),(39,'2025_06_13_073434_add_event_column_to_activity_log_table',23),(40,'2025_06_13_073435_add_batch_uuid_column_to_activity_log_table',23),(41,'2025_06_14_074302_remove_kode_supplier_from_master_supplier_table',24),(42,'2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table',25),(43,'2025_06_14_080827_update_sparepart_permission_name',26),(44,'2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table',27),(45,'2025_06_14_091609_add_user_tracking_to_master_tables',28),(46,'2025_06_14_092908_add_employee_fields_to_users_table',29),(47,'2025_06_14_095120_add_tracking_columns_to_users_table',30),(48,'2025_06_14_095318_add_deleted_at_to_users_table',31),(49,'2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table',32),(50,'2025_06_22_221129_create_permohonan_barang_table',33),(51,'221200_create_permohonan_barang_detail_table',34),(52,'2025_06_22_230627_add_signature_to_users_table',35),(53,'2025_06_23_001728_add_status_to_permohonan_barang_table',36),(54,'2025_06_23_003722_create_notifications_table',37),(55,'2025_01_15_000001_create_order_list_table',38),(56,'2025_01_15_000002_create_order_list_detail_table',38),(57,'2025_01_15_000003_create_order_list_work_order_table',38),(58,'2025_01_15_000004_create_order_list_po_table',38),(59,'2025_01_15_000005_add_unit_code_to_permohonan_barang_table',39),(60,'2025_01_15_000006_create_purchase_orders_table',40),(61,'2025_01_15_000007_create_purchase_order_details_table',40),(62,'2025_01_15_000008_create_purchase_order_order_list_table',40),(63,'2025_06_28_171048_create_permission_groups_table',41),(64,'2025_06_28_171140_add_group_id_to_permissions_table',42),(65,'2025_01_16_000001_add_lokasi_id_to_operational_tables',43),(66,'2025_06_27_111814_create_inventory_table',44),(67,'2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table',45),(68,'2025_06_28_221710_add_workflow_fields_to_order_list_table',46),(69,'2025_06_28_224136_update_permohonan_barang_status_enum',47),(70,'2025_06_29_000110_create_master_jabatan_table',48),(71,'2025_06_29_001007_update_users_table_add_jabatan_id',49),(72,'2025_06_29_010439_add_title_and_message_to_notifications_table',50),(73,'2025_06_29_010732_add_permohonan_barang_id_to_notifications_table',51),(74,'2025_06_29_011106_add_action_to_notifications_table',52),(75,'2025_06_29_011352_fix_notifications_id_autoincrement',53),(76,'2025_06_29_011700_make_data_nullable_in_notifications_table',54),(77,'2025_06_29_022424_fix_notifications_uuid_to_auto_increment',55),(78,'2025_06_29_024149_add_acknowledged_status_to_permohonan_barang',56),(79,'2025_06_29_025941_add_closed_fields_to_permohonan_barang_table',57),(80,'2025_06_29_030059_add_closed_status_to_permohonan_barang_enum',58),(81,'2025_06_29_102436_add_avatar_to_users_table',59),(82,'2025_06_29_103638_add_phone_and_alamat_to_users_table',60),(83,'2025_07_03_083523_remove_periode_bulan_from_permohonan_barang_table',61),(84,'2025_07_06_073042_remove_merek_jenis_satuan_from_sparepart_table',62),(85,'2025_07_06_075348_create_brands_table',63),(86,'2025_07_06_151550_update_master_unit_collation',64),(87,'2025_07_06_164540_create_item_groups_table',65),(88,'2025_07_06_164548_create_item_group_items_table',66),(89,'2025_07_06_165736_add_soft_deletes_and_user_tracking_to_item_groups_table',67),(90,'2025_07_06_170636_add_user_tracking_to_item_group_items_table',68),(91,'2025_07_06_184607_create_sparepart_interchanges_table',69),(92,'2025_07_06_185627_create_stock_outs_table',70),(93,'2025_07_06_185631_create_stock_out_items_table',71),(94,'2025_07_06_224846_add_satuan_id_to_permohonan_barang_detail_table',72),(95,'2025_07_06_234127_add_satuan_id_to_order_list_detail_table',73),(96,'2025_07_07_002930_create_inquiries_table',74),(97,'2025_07_07_002936_create_inquiry_details_table',75),(98,'2025_07_07_002945_create_inquiry_supplier_table',76),(99,'2025_07_08_173512_modify_master_sparepart_table_add_jenis_barang_remove_supplier_kelompok',77),(100,'2025_07_09_044241_remove_kode_merek_from_master_unit_table',78),(101,'2025_07_09_105424_add_feedback_fields_to_inquiry_supplier_table',79),(102,'2025_07_10_054633_add_feedback_fields_to_inquiry_suppliers_table',80),(103,'2025_07_12_030523_add_nama_satuan_to_purchase_order_details_table',81),(104,'2025_07_12_040440_add_acknowledged_fields_to_purchase_orders_table',82),(105,'2025_07_16_031734_make_order_list_fields_nullable_in_inquiry_details_table',83),(107,'2025_07_16_041955_create_inquiry_supplier_feedbacks_table',84),(108,'2025_07_16_035901_add_unit_fields_to_inquiries_table',85),(109,'2025_07_16_062053_add_financial_fields_to_purchase_orders_table',86),(110,'2025_07_16_063221_add_calculated_financial_fields_to_purchase_orders_table',87),(111,'2025_07_20_214420_create_purchase_order_biaya_tambahan_table',88),(112,'2025_07_20_222124_add_jenis_barang_to_purchase_orders_table',89),(113,'2025_07_21_004026_modify_sparepart_id_nullable_in_purchase_order_details',90),(114,'2025_07_21_083536_create_delivery_orders_table',91),(115,'2025_07_21_083720_create_delivery_order_details_table',92),(116,'2025_07_21_090801_create_goods_receipts_table',93),(117,'2025_07_21_090846_create_goods_receipt_details_table',94),(118,'2025_07_22_074406_add_cross_location_fields_to_delivery_orders_and_goods_receipts',95),(119,'2025_07_22_085408_create_purchase_invoices_table',96),(120,'2025_07_22_085449_create_purchase_invoice_details_table',97),(121,'2025_07_24_054043_add_attendance_to_purchase_orders_table',98),(122,'2025_07_24_082503_add_priority_to_permohonan_barang_table',99),(123,'2025_07_25_000003_add_delivery_location_to_purchase_orders',100),(124,'2025_07_25_000007_add_submitted_status_to_order_list',101),(125,'2025_07_25_000009_remove_lokasi_id_from_master_sparepart',102),(126,'2025_07_29_023309_add_order_list_id_to_delivery_orders_table',103),(127,'2025_07_29_023334_add_order_list_detail_id_to_delivery_order_details_table',104),(128,'2025_07_29_033555_update_goods_receipts_nullable_fields',105),(129,'2025_07_29_033831_update_goods_receipt_details_nullable_fields',106),(130,'2025_07_29_035408_add_processed_to_do_to_order_list_status_enum',107),(131,'2025_07_31_083816_update_pph23_to_percentage_in_purchase_orders_table',108);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(12,'App\\Models\\User',24),(12,'App\\Models\\User',25),(12,'App\\Models\\User',26),(13,'App\\Models\\User',27),(13,'App\\Models\\User',28),(13,'App\\Models\\User',29);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `permohonan_barang_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (3,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',5,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/5\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk pergantian sparepart mesin produksi\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 5, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-07-28 17:57:54','2025-07-28 17:57:54'),(4,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',5,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/5\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk pergantian sparepart mesin produksi\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 5, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-07-28 17:57:54','2025-07-28 17:57:54'),(5,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',6,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/6\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 6, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-07-28 20:48:18','2025-07-28 20:48:18'),(6,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',6,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/6\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 6, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-07-28 20:48:18','2025-07-28 20:48:18'),(7,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.',19,'work_order',7,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/7\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"requested_by\": \"Rudi Hermawan\", \"work_order_id\": 7, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-07-29 12:13:18','2025-07-29 12:13:18'),(8,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.',19,'work_order',7,'submitted','App\\Models\\User',27,'{\"url\": \"https://wms.test/work-order/7\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"requested_by\": \"Rudi Hermawan\", \"work_order_id\": 7, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-07-29 12:13:18','2025-07-29 12:13:18');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_list`
--

DROP TABLE IF EXISTS `order_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `nomor_ol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('urgent','normal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` enum('draft','submitted','processed_to_po','processed_to_do','outstanding_po','closed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list`
--

LOCK TABLES `order_list` WRITE;
/*!40000 ALTER TABLE `order_list` DISABLE KEYS */;
INSERT INTO `order_list` VALUES (4,19,'0001/OL-CAB/25','EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200','urgent','submitted','2025-07-29','2025-08-28',NULL,NULL,27,1,NULL,'2025-07-28 18:00:28','2025-07-28 20:57:10',NULL),(5,19,'0002/OL-CAB/25','EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200','normal','submitted','2025-07-29','2025-08-28',NULL,NULL,27,1,NULL,'2025-07-28 20:50:51','2025-07-28 21:45:07',NULL),(6,19,'0003/OL-CAB/25','EXC001','Excavator Demo','SN123456','normal','processed_to_do','2025-07-29','2025-08-28',NULL,NULL,1,1,NULL,'2025-07-28 23:03:48','2025-07-30 23:24:14',NULL),(7,19,'0004/OL-CAB/25','LOADER-001','WHEEL LOADER KOMATSU WA500','SN004-KOM-WA500','normal','draft','2025-07-29','2025-08-18',NULL,NULL,28,NULL,NULL,'2025-07-29 12:13:48','2025-07-29 12:14:03',NULL);
/*!40000 ALTER TABLE `order_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_list_detail`
--

DROP TABLE IF EXISTS `order_list_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_list_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan_id` bigint unsigned DEFAULT NULL,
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
  KEY `order_list_detail_satuan_id_foreign` (`satuan_id`),
  CONSTRAINT `order_list_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_detail`
--

LOCK TABLES `order_list_detail` WRITE;
/*!40000 ALTER TABLE `order_list_detail` DISABLE KEYS */;
INSERT INTO `order_list_detail` VALUES (16,4,54,'SPR-002','AIR FILTER','-',12,10,0,NULL,27,NULL,NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28',NULL),(17,4,54,'SPR-002','AIR FILTER','-',12,15,0,NULL,27,NULL,NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28',NULL),(18,4,55,'SPR-003','FUEL FILTER','-',12,20,0,NULL,27,NULL,NULL,'2025-07-28 18:00:28','2025-07-28 18:00:28',NULL),(19,5,53,'SPR-001','OIL FILTER','-',12,15,15,NULL,27,NULL,NULL,'2025-07-28 20:50:51','2025-07-28 21:17:50',NULL),(20,5,54,'SPR-002','AIR FILTER','-',12,10,10,NULL,27,NULL,NULL,'2025-07-28 20:50:51','2025-07-28 21:17:50',NULL),(21,5,55,'SPR-003','FUEL FILTER','-',12,15,15,NULL,27,NULL,NULL,'2025-07-28 20:50:51','2025-07-28 21:17:50',NULL),(22,6,53,'SPR-001','OIL FILTER','-',NULL,12,8,NULL,1,NULL,NULL,'2025-07-28 23:04:01','2025-07-28 23:04:11',NULL),(23,6,54,'SPR-002','AIR FILTER','-',NULL,11,11,NULL,1,NULL,NULL,'2025-07-28 23:04:01','2025-07-28 23:04:11',NULL),(24,6,55,'SPR-003','FUEL FILTER','-',NULL,16,10,NULL,1,NULL,NULL,'2025-07-28 23:04:01','2025-07-28 23:04:11',NULL),(25,7,60,'SPR-008','BELT TIMING','-',12,10,0,NULL,28,NULL,NULL,'2025-07-29 12:13:48','2025-07-29 12:13:48',NULL);
/*!40000 ALTER TABLE `order_list_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_list_po`
--

DROP TABLE IF EXISTS `order_list_po`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_po`
--

LOCK TABLES `order_list_po` WRITE;
/*!40000 ALTER TABLE `order_list_po` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_list_po` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_list_work_order`
--

DROP TABLE IF EXISTS `order_list_work_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_work_order`
--

LOCK TABLES `order_list_work_order` WRITE;
/*!40000 ALTER TABLE `order_list_work_order` DISABLE KEYS */;
INSERT INTO `order_list_work_order` VALUES (4,4,5,NULL,NULL),(5,5,6,NULL,NULL),(6,7,7,NULL,NULL);
/*!40000 ALTER TABLE `order_list_work_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_groups`
--

DROP TABLE IF EXISTS `permission_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_groups`
--

LOCK TABLES `permission_groups` WRITE;
/*!40000 ALTER TABLE `permission_groups` DISABLE KEYS */;
INSERT INTO `permission_groups` VALUES (1,'dashboard','Dashboard','Dashboard dan laporan utama sistem','home',1,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(2,'user_management','Manajemen User','Pengelolaan user, role, dan permission','users',2,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(3,'operations','Operasi','Work Order, Order List, dan Purchase Order','clipboard',3,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(4,'inventory','Inventory','Pengelolaan inventory dan sparepart','package',4,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(5,'master_data','Master Data','Data master sistem (lokasi, unit, supplier, dll)','database',5,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(6,'system','Sistem','Pengaturan sistem dan aktivitas','settings',6,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(7,'legacy','Legacy','Permission lama yang belum dikelompokkan','archive',99,'2025-06-28 16:17:11','2025-06-28 16:17:11');
/*!40000 ALTER TABLE `permission_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=186 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(2,'create_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(3,'edit_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(4,'delete_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(5,'view_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(6,'create_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(7,'edit_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(8,'delete_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(9,'view_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(10,'create_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(11,'edit_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(12,'delete_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(13,'view_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(14,'create_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(15,'edit_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(16,'delete_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(17,'view_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(18,'create_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(19,'edit_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(20,'delete_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(22,'manage_configs','web',6,'2025-06-10 15:41:02','2025-07-06 12:12:05'),(23,'view_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(24,'create_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(25,'edit_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(26,'delete_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(27,'view_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(28,'create_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(29,'edit_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(30,'delete_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(31,'view_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(32,'create_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(33,'edit_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(34,'delete_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(35,'view_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(36,'create_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(37,'edit_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(38,'delete_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(39,'view_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(40,'create_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(41,'edit_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(42,'delete_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(43,'view_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(44,'create_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(45,'edit_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(46,'delete_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(47,'view_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(48,'create_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(49,'edit_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(50,'delete_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(51,'view_dashboard','web',1,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(52,'view_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(53,'edit_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(54,'view_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(55,'create_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(56,'edit_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(57,'delete_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(58,'view_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(59,'create_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(60,'edit_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(61,'delete_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(66,'view_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(67,'create_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(68,'edit_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(69,'delete_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(74,'view_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(75,'create_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(76,'edit_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(77,'delete_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(78,'view_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(79,'create_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(80,'edit_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(81,'delete_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(82,'view_activities','web',6,'2025-06-13 01:05:47','2025-07-06 12:12:05'),(83,'view_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(84,'create_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(85,'edit_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(86,'delete_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(87,'view_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(88,'create_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(89,'edit_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(90,'delete_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(91,'acknowledge_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(92,'approve_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(93,'view_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(94,'create_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(95,'edit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(96,'delete_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(97,'submit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(98,'cancel_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(99,'close_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(100,'add_po_info_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(101,'purchase-order-list','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(102,'purchase-order-create','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(103,'purchase-order-edit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(104,'purchase-order-delete','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(105,'purchase-order-approve','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(106,'purchase-order-submit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(107,'purchase-order-process','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(108,'purchase-order-close','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(109,'purchase-order-cancel','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(111,'submit_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(112,'close_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(113,'cancel_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(114,'reject_work_order','web',3,'2025-06-28 16:27:59','2025-06-28 16:27:59'),(115,'view_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(116,'create_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(117,'edit_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(118,'delete_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(119,'create_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(120,'view_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(121,'edit_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(122,'acknowledge_order_list','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(123,'acknowledge_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(124,'approve_order_list','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(125,'approve_purchase_order','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(126,'view_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(127,'create_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(128,'edit_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(129,'delete_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(130,'view_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(131,'create_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(132,'edit_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(133,'delete_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(134,'view_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(135,'create_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(136,'edit_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(137,'delete_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(138,'view_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(139,'create_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(140,'edit_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(141,'delete_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(142,'view_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(143,'create_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(144,'edit_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(145,'delete_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(146,'purchase-order-acknowledge','web',3,'2025-07-11 21:05:54','2025-07-11 21:05:54'),(147,'delivery-order-list','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(148,'delivery-order-create','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(149,'delivery-order-edit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(150,'delivery-order-delete','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(151,'delivery-order-submit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(152,'delivery-order-acknowledge','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(153,'delivery-order-approve','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(154,'delivery-order-process','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(155,'goods-receipt-list','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(156,'goods-receipt-create','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(157,'goods-receipt-edit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(158,'goods-receipt-delete','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(159,'goods-receipt-submit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(160,'goods-receipt-acknowledge','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(161,'goods-receipt-approve','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(162,'goods-receipt-process','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(171,'purchase-invoice-list','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(172,'purchase-invoice-create','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(173,'purchase-invoice-edit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(174,'purchase-invoice-delete','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(175,'purchase-invoice-submit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(176,'purchase-invoice-acknowledge','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(177,'purchase-invoice-approve','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(178,'purchase-invoice-pay','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(179,'view_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(180,'create_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(181,'edit_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(182,'delete_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(183,'approve_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(184,'submit_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(185,'process_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permohonan_barang`
--

DROP TABLE IF EXISTS `permohonan_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan_barang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `tanggal_periode` date NOT NULL,
  `keperluan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'normal',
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
  `closed_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','cancelled','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang`
--

LOCK TABLES `permohonan_barang` WRITE;
/*!40000 ALTER TABLE `permohonan_barang` DISABLE KEYS */;
INSERT INTO `permohonan_barang` VALUES (5,19,'2025-07-29','Untuk pergantian sparepart mesin produksi','urgent','0001/WO-CAB/25','Sari Dewi',27,'2025-07-28 17:57:45','Sari Dewi',27,'2025-07-28 17:57:59','Sari Dewi',27,'2025-07-28 17:58:18','Sari Dewi','2025-07-28 20:50:04','approved','EXCA-001',NULL,27,27,NULL,'2025-07-28 17:57:45','2025-07-28 20:50:04',NULL),(6,19,'2025-07-29','Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)','normal','0002/WO-CAB/25','Sari Dewi',27,'2025-07-28 20:48:10','Sari Dewi',27,'2025-07-28 20:48:23','Sari Dewi',27,'2025-07-28 20:48:27',NULL,NULL,'approved','EXCA-001',NULL,27,27,NULL,'2025-07-28 20:48:10','2025-07-28 20:48:27',NULL),(7,19,'2025-07-29','Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)','normal','0003/WO-CAB/25','Rudi Hermawan',28,'2025-07-29 12:13:10',NULL,NULL,NULL,'Rudi Hermawan',28,'2025-07-29 12:13:24',NULL,NULL,'approved','LOADER-001',NULL,28,28,NULL,'2025-07-29 12:13:10','2025-07-29 12:13:24',NULL);
/*!40000 ALTER TABLE `permohonan_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permohonan_barang_detail`
--

DROP TABLE IF EXISTS `permohonan_barang_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permohonan_barang_detail` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint unsigned NOT NULL,
  `no_item` int NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `satuan_id` bigint unsigned DEFAULT NULL,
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
  KEY `permohonan_barang_detail_satuan_id_foreign` (`satuan_id`),
  CONSTRAINT `permohonan_barang_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang_detail`
--

LOCK TABLES `permohonan_barang_detail` WRITE;
/*!40000 ALTER TABLE `permohonan_barang_detail` DISABLE KEYS */;
INSERT INTO `permohonan_barang_detail` VALUES (11,5,2,54,12,'SPR-002','AIR FILTER','-',0,10,NULL,27,NULL,NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45',NULL),(12,5,3,54,12,'SPR-002','AIR FILTER','-',0,15,NULL,27,NULL,NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45',NULL),(13,5,4,55,12,'SPR-003','FUEL FILTER','-',0,20,NULL,27,NULL,NULL,'2025-07-28 17:57:45','2025-07-28 17:57:45',NULL),(14,6,2,53,12,'SPR-001','OIL FILTER','-',0,15,NULL,27,NULL,NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10',NULL),(15,6,3,54,12,'SPR-002','AIR FILTER','-',0,10,NULL,27,NULL,NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10',NULL),(16,6,4,55,12,'SPR-003','FUEL FILTER','-',0,15,NULL,27,NULL,NULL,'2025-07-28 20:48:10','2025-07-28 20:48:10',NULL),(17,7,2,60,12,'SPR-008','BELT TIMING','-',0,10,NULL,28,NULL,NULL,'2025-07-29 12:13:10','2025-07-29 12:13:10',NULL);
/*!40000 ALTER TABLE `permohonan_barang_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_invoice_details`
--

DROP TABLE IF EXISTS `purchase_invoice_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_invoice_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_invoice_id` bigint unsigned NOT NULL,
  `purchase_order_detail_id` bigint unsigned DEFAULT NULL,
  `delivery_order_detail_id` bigint unsigned DEFAULT NULL,
  `goods_receipt_detail_id` bigint unsigned DEFAULT NULL,
  `sparepart_id` bigint unsigned DEFAULT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satuan_id` bigint unsigned DEFAULT NULL,
  `qty_invoiced` int NOT NULL DEFAULT '0',
  `qty_received` int NOT NULL DEFAULT '0',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_invoice_details_purchase_invoice_id_foreign` (`purchase_invoice_id`),
  KEY `purchase_invoice_details_purchase_order_detail_id_foreign` (`purchase_order_detail_id`),
  KEY `purchase_invoice_details_delivery_order_detail_id_foreign` (`delivery_order_detail_id`),
  KEY `purchase_invoice_details_goods_receipt_detail_id_foreign` (`goods_receipt_detail_id`),
  KEY `purchase_invoice_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `purchase_invoice_details_satuan_id_foreign` (`satuan_id`),
  KEY `purchase_invoice_details_created_by_foreign` (`created_by`),
  KEY `purchase_invoice_details_updated_by_foreign` (`updated_by`),
  CONSTRAINT `purchase_invoice_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_delivery_order_detail_id_foreign` FOREIGN KEY (`delivery_order_detail_id`) REFERENCES `delivery_order_details` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_goods_receipt_detail_id_foreign` FOREIGN KEY (`goods_receipt_detail_id`) REFERENCES `goods_receipt_details` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_purchase_invoice_id_foreign` FOREIGN KEY (`purchase_invoice_id`) REFERENCES `purchase_invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_invoice_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoice_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_invoice_details`
--

LOCK TABLES `purchase_invoice_details` WRITE;
/*!40000 ALTER TABLE `purchase_invoice_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_invoice_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_invoices`
--

DROP TABLE IF EXISTS `purchase_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_invoice` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_order_id` bigint unsigned NOT NULL,
  `delivery_order_id` bigint unsigned DEFAULT NULL,
  `goods_receipt_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_invoice` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','paid','overdue','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `remaining_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint unsigned DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_invoices_nomor_invoice_unique` (`nomor_invoice`),
  KEY `purchase_invoices_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_invoices_delivery_order_id_foreign` (`delivery_order_id`),
  KEY `purchase_invoices_goods_receipt_id_foreign` (`goods_receipt_id`),
  KEY `purchase_invoices_supplier_id_foreign` (`supplier_id`),
  KEY `purchase_invoices_lokasi_id_foreign` (`lokasi_id`),
  KEY `purchase_invoices_sending_lokasi_id_foreign` (`sending_lokasi_id`),
  KEY `purchase_invoices_receiving_lokasi_id_foreign` (`receiving_lokasi_id`),
  KEY `purchase_invoices_created_by_foreign` (`created_by`),
  KEY `purchase_invoices_updated_by_foreign` (`updated_by`),
  KEY `purchase_invoices_deleted_by_foreign` (`deleted_by`),
  KEY `purchase_invoices_approved_by_foreign` (`approved_by`),
  KEY `purchase_invoices_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `purchase_invoices_rejected_by_foreign` (`rejected_by`),
  KEY `purchase_invoices_paid_by_foreign` (`paid_by`),
  CONSTRAINT `purchase_invoices_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_invoices_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_invoices_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_invoices`
--

LOCK TABLES `purchase_invoices` WRITE;
/*!40000 ALTER TABLE `purchase_invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_order_biaya_tambahan`
--

DROP TABLE IF EXISTS `purchase_order_biaya_tambahan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order_biaya_tambahan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint unsigned NOT NULL,
  `master_biaya_tambahan_id` bigint unsigned NOT NULL,
  `nama_biaya` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_biaya_tambahan_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_biaya_tambahan_master_biaya_tambahan_id_foreign` (`master_biaya_tambahan_id`),
  KEY `purchase_order_biaya_tambahan_created_by_foreign` (`created_by`),
  KEY `purchase_order_biaya_tambahan_updated_by_foreign` (`updated_by`),
  CONSTRAINT `purchase_order_biaya_tambahan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_biaya_tambahan_master_biaya_tambahan_id_foreign` FOREIGN KEY (`master_biaya_tambahan_id`) REFERENCES `master_biaya_tambahan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_order_biaya_tambahan_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_biaya_tambahan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_biaya_tambahan`
--

LOCK TABLES `purchase_order_biaya_tambahan` WRITE;
/*!40000 ALTER TABLE `purchase_order_biaya_tambahan` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_order_biaya_tambahan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_order_details`
--

DROP TABLE IF EXISTS `purchase_order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned DEFAULT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_satuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_details`
--

LOCK TABLES `purchase_order_details` WRITE;
/*!40000 ALTER TABLE `purchase_order_details` DISABLE KEYS */;
INSERT INTO `purchase_order_details` VALUES (35,31,53,'SPR-001','OIL FILTER','CATERPILLAR','BOX',15,15,100000.00,1500000.00,NULL,25,NULL,NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50',NULL),(36,31,54,'SPR-002','AIR FILTER','HITACHI','BOX',10,10,200000.00,2000000.00,NULL,25,NULL,NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50',NULL),(37,31,55,'SPR-003','FUEL FILTER','KOMATSU','BOX',15,15,150000.00,2250000.00,NULL,25,NULL,NULL,'2025-07-28 21:17:50','2025-07-28 21:17:50',NULL);
/*!40000 ALTER TABLE `purchase_order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_order_order_list`
--

DROP TABLE IF EXISTS `purchase_order_order_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_order_list`
--

LOCK TABLES `purchase_order_order_list` WRITE;
/*!40000 ALTER TABLE `purchase_order_order_list` DISABLE KEYS */;
INSERT INTO `purchase_order_order_list` VALUES (2,31,5,NULL,NULL);
/*!40000 ALTER TABLE `purchase_order_order_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_orders`
--

DROP TABLE IF EXISTS `purchase_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `delivery_location_id` bigint unsigned DEFAULT NULL,
  `nomor_po` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `jenis_barang_id` bigint unsigned DEFAULT NULL,
  `is_manual_input` tinyint(1) NOT NULL DEFAULT '0',
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_po` date NOT NULL,
  `tanggal_dibutuhkan` date NOT NULL,
  `status` enum('draft','submitted','pending_approval','approved','rejected','processed','closed','cancelled','acknowledged') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payment_remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `attendance` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ppn_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `pph23_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `calculated_subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `calculated_discount_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `calculated_subtotal_after_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `calculated_ppn_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `calculated_grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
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
  KEY `purchase_orders_acknowledged_by_foreign` (`acknowledged_by`),
  KEY `purchase_orders_jenis_barang_id_foreign` (`jenis_barang_id`),
  KEY `purchase_orders_delivery_location_id_foreign` (`delivery_location_id`),
  CONSTRAINT `purchase_orders_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_delivery_location_id_foreign` FOREIGN KEY (`delivery_location_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_orders`
--

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
INSERT INTO `purchase_orders` VALUES (31,18,18,'0001/PO-ADG/07/25',11,12,0,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-07-29','2025-08-05','draft','normal',NULL,'OK remarks','20 Days','Joko Satrio',12.00,0.00,0.00,0.00,5750000.00,0.00,5750000.00,690000.00,7440000.00,NULL,5750000.00,'IDR',25,25,NULL,25,'2025-07-28 21:18:09',NULL,NULL,NULL,NULL,'2025-07-28 21:17:50','2025-07-28 21:18:20',NULL);
/*!40000 ALTER TABLE `purchase_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(66,1),(67,1),(68,1),(69,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(98,1),(99,1),(100,1),(101,1),(102,1),(103,1),(104,1),(105,1),(106,1),(107,1),(108,1),(109,1),(115,1),(116,1),(117,1),(118,1),(126,1),(127,1),(128,1),(129,1),(130,1),(131,1),(132,1),(133,1),(134,1),(135,1),(136,1),(137,1),(138,1),(139,1),(140,1),(141,1),(142,1),(143,1),(144,1),(145,1),(147,1),(148,1),(149,1),(150,1),(151,1),(152,1),(153,1),(154,1),(155,1),(156,1),(157,1),(158,1),(159,1),(160,1),(161,1),(162,1),(171,1),(172,1),(173,1),(174,1),(175,1),(176,1),(177,1),(178,1),(22,12),(23,12),(24,12),(25,12),(26,12),(27,12),(28,12),(29,12),(30,12),(31,12),(32,12),(33,12),(34,12),(35,12),(36,12),(37,12),(38,12),(39,12),(40,12),(41,12),(42,12),(43,12),(44,12),(45,12),(46,12),(47,12),(48,12),(49,12),(50,12),(51,12),(58,12),(59,12),(60,12),(61,12),(66,12),(67,12),(68,12),(69,12),(74,12),(75,12),(76,12),(77,12),(78,12),(79,12),(80,12),(81,12),(82,12),(83,12),(84,12),(85,12),(86,12),(97,12),(101,12),(102,12),(103,12),(104,12),(105,12),(106,12),(107,12),(108,12),(109,12),(126,12),(127,12),(128,12),(129,12),(142,12),(143,12),(144,12),(145,12),(147,12),(148,12),(149,12),(150,12),(151,12),(152,12),(153,12),(154,12),(155,12),(156,12),(157,12),(158,12),(159,12),(160,12),(161,12),(162,12),(179,12),(180,12),(181,12),(182,12),(183,12),(184,12),(185,12),(23,13),(27,13),(31,13),(35,13),(39,13),(43,13),(47,13),(51,13),(58,13),(74,13),(78,13),(82,13),(87,13),(88,13),(89,13),(90,13),(91,13),(92,13),(93,13),(94,13),(95,13),(96,13),(97,13),(98,13),(99,13),(100,13),(111,13),(112,13),(113,13),(147,13),(148,13),(149,13),(150,13),(151,13),(152,13),(153,13),(154,13),(155,13),(156,13),(157,13),(158,13),(159,13),(160,13),(161,13),(162,13);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super-admin','web','2025-06-10 08:16:26','2025-06-10 08:16:26'),(12,'ho','web','2025-07-28 15:40:51','2025-07-28 15:40:51'),(13,'site','web','2025-07-28 15:41:31','2025-07-28 15:41:31');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sparepart_interchanges`
--

DROP TABLE IF EXISTS `sparepart_interchanges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sparepart_interchanges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sparepart_id` bigint unsigned NOT NULL,
  `interchange_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sparepart_interchanges_sparepart_id_interchange_id_unique` (`sparepart_id`,`interchange_id`),
  KEY `sparepart_interchanges_interchange_id_foreign` (`interchange_id`),
  CONSTRAINT `sparepart_interchanges_interchange_id_foreign` FOREIGN KEY (`interchange_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sparepart_interchanges_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sparepart_interchanges`
--

LOCK TABLES `sparepart_interchanges` WRITE;
/*!40000 ALTER TABLE `sparepart_interchanges` DISABLE KEYS */;
/*!40000 ALTER TABLE `sparepart_interchanges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_out_items`
--

DROP TABLE IF EXISTS `stock_out_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_out_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_out_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `qty` int NOT NULL,
  `is_interchange` tinyint(1) NOT NULL DEFAULT '0',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_out_items_stock_out_id_foreign` (`stock_out_id`),
  KEY `stock_out_items_sparepart_id_foreign` (`sparepart_id`),
  CONSTRAINT `stock_out_items_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_out_items_stock_out_id_foreign` FOREIGN KEY (`stock_out_id`) REFERENCES `stock_outs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_out_items`
--

LOCK TABLES `stock_out_items` WRITE;
/*!40000 ALTER TABLE `stock_out_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_out_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_outs`
--

DROP TABLE IF EXISTS `stock_outs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_outs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_transaksi` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kelompok_id` bigint unsigned NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_outs_nomor_transaksi_unique` (`nomor_transaksi`),
  KEY `stock_outs_kelompok_id_foreign` (`kelompok_id`),
  KEY `stock_outs_created_by_foreign` (`created_by`),
  CONSTRAINT `stock_outs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_outs_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `item_groups` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_outs`
--

LOCK TABLES `stock_outs` WRITE;
/*!40000 ALTER TABLE `stock_outs` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_outs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','admin@admin.com',NULL,NULL,'2025-06-10 08:16:26','$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy','TWhbNnIn3WcUqdjpuHgTW0UXDXAAeIg0PsXrshVPci6GpP6UAZu1XBc9wSas',NULL,NULL,NULL,'2025-06-10 08:16:26','2025-07-28 15:55:22','SPV',17,18,1,'signatures/mOjrf8B4pwpUGd72yg0N8Z6PqxgNuAbWAYkVTjda.png','avatars/brvOm9jMIA3BXxrsAR5BmLcQKpn98PTbTNoS6vml.png',NULL),(24,'Budi Santoso','budi.santoso@company.com',NULL,NULL,NULL,'$2y$10$BTmmpi4WCe.ElX6XRGK15eqoESbGwDb2sWoE48.jdgxGlfWEbd6Cy',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Manager HO',12,18,1,NULL,NULL,NULL),(25,'Ahmad Wijaya','ahmad.wijaya@company.com',NULL,NULL,NULL,'$2y$10$xv0lIYibWmVGZQ.JxSXi8uEh9hRrIauoDplifImCW9NwDXlwjkxYK',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff PO',19,18,0,NULL,NULL,NULL),(26,'Dewi Kartika','dewi.kartika@company.com',NULL,NULL,NULL,'$2y$10$0zFhyYoySt3qToYz0ofQTOFARhCO4hsSzOSHoKOO.Temh818rRmv6',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff Inquiry',15,18,0,NULL,NULL,NULL),(27,'Sari Dewi','sari.dewi@company.com',NULL,NULL,NULL,'$2y$10$BGoJaW8SxKTxw6TfmqEp4eZEJ2LwGZeFFtUfxml6Qek41.Rh462My',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Supervisor Site',13,19,1,NULL,NULL,NULL),(28,'Rudi Hermawan','rudi.hermawan@company.com',NULL,NULL,NULL,'$2y$10$wl3N/3GMOTdUQLpIquy9Du2tRYaHLbC6wVXUXPCej3hij1dTbs0V.',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff WO',15,19,0,NULL,NULL,NULL),(29,'Linda Sari','linda.sari@company.com',NULL,NULL,NULL,'$2y$10$cWss3wLooY7qO5RWMGPh9.wUhTeNsf28XjWicmMllz1jVYt/JbrsC',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff OL',15,19,0,NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_wms'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-31  9:29:32
