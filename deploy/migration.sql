-- MySQL dump 10.13  Distrib 9.4.0, for macos26.0 (arm64)
--
-- Host: 127.0.0.1    Database: db_wms
-- ------------------------------------------------------
-- Server version	9.4.0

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
-- Current Database: `db_wms`
--

/*!40000 DROP DATABASE IF EXISTS `db_wms`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_wms` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_wms`;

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
) ENGINE=InnoDB AUTO_INCREMENT=135 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` (`id`, `lokasi_id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (2,NULL,'default','created','App\\Models\\MasterJabatan','created',21,NULL,NULL,'{\"attributes\": {\"level\": 1, \"deskripsi\": \"Test Description\", \"is_active\": true, \"kode_jabatan\": \"TEST\", \"nama_jabatan\": \"Test Jabatan\"}}',NULL,'2025-09-25 23:20:50','2025-09-25 23:20:50'),(3,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',13,NULL,NULL,'{\"attributes\": {\"id\": 13, \"sync_hash\": \"$2y$10$eO6hUCv8WUEi6htFPoQg.uYf/.Q0ovGA4N18q5bHkDfkZH08TNdXa\", \"created_at\": \"2025-09-25T23:20:55.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"TEST JENIS BARANG\", \"updated_at\": \"2025-09-25T23:20:55.000000Z\", \"updated_by\": null, \"sync_status\": \"synced\", \"created_at_sync\": \"2025-09-26 06:20:55\", \"updated_at_sync\": \"2025-09-26 06:20:55\", \"is_offline_created\": 0}}',NULL,'2025-09-25 23:20:55','2025-09-25 23:20:55'),(4,NULL,'master_supplier','created','App\\Models\\MasterSupplier','created',13,NULL,NULL,'{\"attributes\": {\"id\": 13, \"kota\": \"Test City\", \"email\": null, \"alamat\": \"Test Address\", \"negara\": null, \"telepon\": null, \"kode_pos\": null, \"propinsi\": null, \"sync_hash\": \"$2y$10$Ve6pmu0TO..yWJzDuzcN9.LYHA46VB/Ww.t2SjLJJfemGGI/y.k6C\", \"created_at\": \"2025-09-25T23:22:28.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-09-25T23:22:28.000000Z\", \"updated_by\": null, \"sync_status\": \"synced\", \"kontak_person\": null, \"nama_supplier\": \"TEST SUPPLIER\", \"created_at_sync\": \"2025-09-26 06:22:27\", \"updated_at_sync\": \"2025-09-26 06:22:27\", \"is_offline_created\": 0}}',NULL,'2025-09-25 23:22:28','2025-09-25 23:22:28'),(5,NULL,'default','created','App\\Models\\PermohonanBarang','created',2,NULL,NULL,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Test\", \"unit_code\": \"TEST\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": null, \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-09-25T17:00:00.000000Z\", \"nomor_permohonan\": \"TEST-001\"}}',NULL,'2025-09-25 23:22:52','2025-09-25 23:22:52'),(6,NULL,'default','created','App\\Models\\MasterJabatan','created',22,NULL,NULL,'{\"attributes\": {\"level\": 1, \"deskripsi\": \"Test Description\", \"is_active\": true, \"kode_jabatan\": \"TEST2\", \"nama_jabatan\": \"Test Jabatan 2\"}}',NULL,'2025-09-25 23:23:06','2025-09-25 23:23:06'),(7,NULL,'master_jenis_barang','created','App\\Models\\MasterJenisBarang','created',14,NULL,NULL,'{\"attributes\": {\"id\": 14, \"sync_hash\": \"$2y$10$Oi15viz0Gi1faaaDrJL0Ce0O2BFuN8ycBXh5xxyLTc6TrdF2NOZVa\", \"created_at\": \"2025-09-25T23:23:06.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"nama_jenis\": \"TEST JENIS BARANG 2\", \"updated_at\": \"2025-09-25T23:23:06.000000Z\", \"updated_by\": null, \"sync_status\": \"synced\", \"created_at_sync\": \"2025-09-26 06:23:06\", \"updated_at_sync\": \"2025-09-26 06:23:06\", \"is_offline_created\": 0}}',NULL,'2025-09-25 23:23:06','2025-09-25 23:23:06'),(8,NULL,'default','created','App\\Models\\PermohonanBarang','created',3,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-09-25T23:24:02.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-09-25T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02'),(9,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 3, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02'),(10,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',5,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 3, \"jumlah_permintaan\": 15}}',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02'),(11,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',6,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 3, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02'),(12,NULL,'default','created','App\\Models\\PermohonanBarang','created',4,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC300 (EXCA-002)\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-09-25T23:24:23.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-09-25T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-09-25 23:24:24','2025-09-25 23:24:24'),(13,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',7,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sisa_barang\": 0, \"sparepart_id\": 56, \"permohonan_id\": 4, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:24:24','2025-09-25 23:24:24'),(14,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',4,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-09-25T23:24:32.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-09-25 23:24:32','2025-09-25 23:24:32'),(15,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',4,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-09-25T23:24:36.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-09-25 23:24:36','2025-09-25 23:24:36'),(16,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',3,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-09-25T23:24:47.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-09-25 23:24:47','2025-09-25 23:24:47'),(17,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',3,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-09-25T23:24:51.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-09-25 23:24:51','2025-09-25 23:24:51'),(18,NULL,'default','created','App\\Models\\OrderList','created',1,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-10-15T17:00:00.000000Z\", \"tanggal_ol\": \"2025-09-25T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31'),(19,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31'),(20,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 15}}',NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31'),(21,NULL,'default','created','App\\Models\\OrderListDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31'),(22,NULL,'default','created','App\\Models\\OrderList','created',2,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0002/OL-CAB/25\", \"unit_code\": \"EXCA-002\", \"unit_name\": \"EXCAVATOR KOMATSU PC300\", \"keterangan\": null, \"masa_aktif\": \"2025-10-15T17:00:00.000000Z\", \"tanggal_ol\": \"2025-09-25T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN002-KOM-PC300\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-09-25 23:25:45','2025-09-25 23:25:45'),(23,NULL,'default','created','App\\Models\\OrderListDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"HYDRAULIC OIL\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sparepart_id\": 56, \"order_list_id\": 2, \"jumlah_permintaan\": 10}}',NULL,'2025-09-25 23:25:45','2025-09-25 23:25:45'),(24,NULL,'default','created','App\\Models\\PurchaseOrder','created',1,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-HO/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": 10, \"total_amount\": \"0.00\", \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"tanggal_dibutuhkan\": \"2025-10-02T17:00:00.000000Z\"}}',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03'),(25,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03'),(26,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"31875000.00\"}}',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03'),(27,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 15, \"total_price\": \"15000000.00\", \"sparepart_id\": 54, \"qty_requested\": 15, \"purchase_order_id\": 1}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(28,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 10, \"total_price\": \"2500000.00\", \"sparepart_id\": 55, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(29,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(30,NULL,'default','created','App\\Models\\OrderListPo','created',1,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 10, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"order_list_detail_id\": 1}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(31,NULL,'default','updated','App\\Models\\OrderListDetail','updated',2,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 15}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(32,NULL,'default','created','App\\Models\\OrderListPo','created',2,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 15, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"order_list_detail_id\": 2}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(33,NULL,'default','updated','App\\Models\\OrderListDetail','updated',3,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(34,NULL,'default','created','App\\Models\\OrderListPo','created',3,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 10, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"order_list_detail_id\": 3}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(35,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 250000, \"keterangan\": null, \"nama_biaya\": \"ONGKOS KIRIM\", \"purchase_order_id\": 1, \"master_biaya_tambahan_id\": 8}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(36,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"30250000.00\"}}',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(37,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04'),(38,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-09-25 23:28:13','2025-09-25 23:28:13'),(39,NULL,'default','Purchase Order acknowledged','App\\Models\\PurchaseOrder',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:28:13','2025-09-25 23:28:13'),(40,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-09-25 23:28:20','2025-09-25 23:28:20'),(41,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:28:20','2025-09-25 23:28:20'),(42,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-09-25 23:28:29','2025-09-25 23:28:29'),(43,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:28:29','2025-09-25 23:28:29'),(44,NULL,'default','created','App\\Models\\PurchaseInvoice','created',1,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"priority\": \"normal\", \"paid_amount\": \"0.00\", \"total_amount\": \"0.00\", \"nomor_invoice\": \"0001/INV-HO/IX/25\", \"remaining_amount\": \"0.00\", \"tanggal_pembayaran\": null}}',NULL,'2025-09-25 23:44:59','2025-09-25 23:44:59'),(45,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',1,'App\\Models\\User',24,'{\"old\": {\"paid_amount\": null, \"total_amount\": null, \"remaining_amount\": null}, \"attributes\": {\"paid_amount\": \"0.00\", \"total_amount\": \"29000000.00\", \"remaining_amount\": \"29000000.00\"}}',NULL,'2025-09-25 23:44:59','2025-09-25 23:44:59'),(46,NULL,'default','Purchase Invoice created','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:44:59','2025-09-25 23:44:59'),(47,NULL,'default','Purchase Invoice updated','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:47:21','2025-09-25 23:47:21'),(48,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',1,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-09-25 23:47:32','2025-09-25 23:47:32'),(49,NULL,'default','Purchase Invoice submitted','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:47:32','2025-09-25 23:47:32'),(50,NULL,'default','created','App\\Models\\PurchaseInvoice','created',2,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"priority\": \"normal\", \"paid_amount\": \"0.00\", \"total_amount\": \"0.00\", \"nomor_invoice\": \"0002/INV-HO/IX/25\", \"remaining_amount\": \"0.00\", \"tanggal_pembayaran\": null}}',NULL,'2025-09-25 23:48:05','2025-09-25 23:48:05'),(51,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',2,'App\\Models\\User',24,'{\"old\": {\"paid_amount\": null, \"total_amount\": null, \"remaining_amount\": null}, \"attributes\": {\"paid_amount\": \"0.00\", \"total_amount\": \"3125000.00\", \"remaining_amount\": \"3125000.00\"}}',NULL,'2025-09-25 23:48:05','2025-09-25 23:48:05'),(52,NULL,'default','Purchase Invoice created','App\\Models\\PurchaseInvoice',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:48:05','2025-09-25 23:48:05'),(53,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-09-25 23:49:42','2025-09-25 23:49:42'),(54,NULL,'default','Purchase Invoice submitted','App\\Models\\PurchaseInvoice',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:49:42','2025-09-25 23:49:42'),(55,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-09-25 23:49:54','2025-09-25 23:49:54'),(56,NULL,'default','Purchase Invoice acknowledged','App\\Models\\PurchaseInvoice',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:49:54','2025-09-25 23:49:54'),(57,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-09-25 23:50:00','2025-09-25 23:50:00'),(58,NULL,'default','Purchase Invoice approved','App\\Models\\PurchaseInvoice',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-25 23:50:00','2025-09-25 23:50:00'),(59,NULL,'default','Purchase Invoice updated','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 00:03:27','2025-09-26 00:03:27'),(60,NULL,'default','Purchase Invoice updated','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 00:03:47','2025-09-26 00:03:47'),(61,NULL,'default','Purchase Invoice updated','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 00:04:21','2025-09-26 00:04:21'),(62,NULL,'default','updated','App\\Models\\PurchaseInvoice','updated',1,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"29000000.00\", \"remaining_amount\": \"29000000.00\"}, \"attributes\": {\"total_amount\": \"17500000.00\", \"remaining_amount\": \"17500000.00\"}}',NULL,'2025-09-26 00:07:29','2025-09-26 00:07:29'),(63,NULL,'default','Purchase Invoice updated','App\\Models\\PurchaseInvoice',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 00:07:29','2025-09-26 00:07:29'),(64,NULL,'default','created','App\\Models\\PurchaseOrder','created',2,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"currency\": \"IDR\", \"nomor_po\": \"0002/PO-HO/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-10-02T17:00:00.000000Z\"}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(65,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-004\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"sparepart_id\": 56, \"qty_requested\": 10, \"purchase_order_id\": 2}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(66,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',2,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"10510000.00\"}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(67,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',5,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-004\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"sparepart_id\": 56, \"qty_requested\": 5, \"purchase_order_id\": 2}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(68,NULL,'default','updated','App\\Models\\OrderListDetail','updated',4,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(69,NULL,'default','created','App\\Models\\OrderListPo','created',4,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 5, \"nomor_po\": \"0002/PO-HO/25\", \"order_list_id\": 2, \"supplier_name\": \"PT. SINAR ABADI\", \"order_list_detail_id\": 4}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(70,NULL,'default','updated','App\\Models\\OrderListDetail','updated',4,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 5}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(71,NULL,'default','created','App\\Models\\OrderListPo','created',5,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 5, \"nomor_po\": \"0002/PO-HO/25\", \"order_list_id\": 2, \"supplier_name\": \"PT. SINAR ABADI\", \"order_list_detail_id\": 4}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(72,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 2, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(73,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',2,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"10500000.00\"}}',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(74,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16'),(75,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-09-26 02:10:12','2025-09-26 02:10:12'),(76,NULL,'default','Purchase Order acknowledged','App\\Models\\PurchaseOrder',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:12','2025-09-26 02:10:12'),(77,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-09-26 02:10:18','2025-09-26 02:10:18'),(78,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:18','2025-09-26 02:10:18'),(79,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',2,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-09-26 02:10:23','2025-09-26 02:10:23'),(80,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:23','2025-09-26 02:10:23'),(81,NULL,'default','created','App\\Models\\GoodsReceipt','created',1,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"remarks\": null, \"nomor_gr\": \"0001/GR-HO/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": 10, \"total_amount\": \"0.00\", \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"delivery_order_id\": null, \"purchase_order_id\": 1, \"tanggal_penerimaan\": \"2025-09-25T17:00:00.000000Z\"}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(82,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(83,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 15, \"total_price\": \"15000000.00\", \"qty_received\": 15, \"sparepart_id\": 54, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(84,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"qty_ordered\": 10, \"total_price\": \"2500000.00\", \"qty_received\": 10, \"sparepart_id\": 55, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(85,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',1,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"27500000.00\"}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(86,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(87,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(88,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(89,NULL,'default','Added 15 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,184,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(90,NULL,'default','updated','App\\Models\\Inventory','updated',185,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(91,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,185,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(92,NULL,'default','Goods Receipt submitted and inventory updated','App\\Models\\GoodsReceipt',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(93,NULL,'default','Goods Receipt created','App\\Models\\GoodsReceipt',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44'),(94,NULL,'default','created','App\\Models\\GoodsReceipt','created',2,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"remarks\": null, \"nomor_gr\": \"0002/GR-HO/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"delivery_order_id\": null, \"purchase_order_id\": 2, \"tanggal_penerimaan\": \"2025-09-25T17:00:00.000000Z\"}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(95,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-004\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"qty_received\": 5, \"sparepart_id\": 56, \"qty_delivered\": 0, \"goods_receipt_id\": 2}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(96,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',5,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-004\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"qty_received\": 5, \"sparepart_id\": 56, \"qty_delivered\": 0, \"goods_receipt_id\": 2}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(97,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',2,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"10000000.00\"}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(98,NULL,'default','updated','App\\Models\\Inventory','updated',186,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(99,NULL,'default','Added 5 stock to inventory: Barang masuk dari GR: 0002/GR-HO/25','App\\Models\\Inventory',NULL,186,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(100,NULL,'default','updated','App\\Models\\Inventory','updated',186,'App\\Models\\User',24,'{\"old\": {\"quantity\": 5}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(101,NULL,'default','Added 5 stock to inventory: Barang masuk dari GR: 0002/GR-HO/25','App\\Models\\Inventory',NULL,186,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(102,NULL,'default','Goods Receipt submitted and inventory updated','App\\Models\\GoodsReceipt',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(103,NULL,'default','Goods Receipt created','App\\Models\\GoodsReceipt',NULL,2,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57'),(104,NULL,'default','created','App\\Models\\DeliveryOrder','created',1,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"delivered\", \"currency\": \"IDR\", \"nomor_do\": \"0001/DO-HO/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_do\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": 10, \"total_amount\": \"0.00\", \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"purchase_order_id\": 1, \"tanggal_estimasi_tiba\": null}}',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(105,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 10, \"delivery_order_id\": 1}}',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(106,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 15, \"total_price\": \"15000000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 15, \"delivery_order_id\": 1}}',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(107,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"qty_ordered\": 10, \"total_price\": \"2500000.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 10, \"delivery_order_id\": 1}}',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(108,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',1,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"27500000.00\"}}',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(109,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,1,'App\\Models\\User',24,'[]',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32'),(110,NULL,'default','created','App\\Models\\GoodsReceipt','created',3,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"remarks\": null, \"nomor_gr\": \"0001/GR-CAB/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-09-25T17:00:00.000000Z\", \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"delivery_order_id\": 1, \"purchase_order_id\": null, \"tanggal_penerimaan\": \"2025-09-25T17:00:00.000000Z\"}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(111,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',6,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 10, \"goods_receipt_id\": 3}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(112,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',7,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 15, \"total_price\": \"15000000.00\", \"qty_received\": 15, \"sparepart_id\": 54, \"qty_delivered\": 15, \"goods_receipt_id\": 3}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(113,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',8,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"qty_ordered\": 10, \"total_price\": \"2500000.00\", \"qty_received\": 10, \"sparepart_id\": 55, \"qty_delivered\": 10, \"goods_receipt_id\": 3}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(114,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',3,'App\\Models\\User',27,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"27500000.00\"}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(115,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(116,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(117,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(118,NULL,'default','Reduced 10 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(119,NULL,'default','updated','App\\Models\\Inventory','updated',199,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(120,NULL,'default','Added 15 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,199,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(121,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',27,'{\"old\": {\"quantity\": 15}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(122,NULL,'default','Reduced 15 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,184,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(123,NULL,'default','updated','App\\Models\\Inventory','updated',200,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(124,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,200,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32'),(125,NULL,'default','updated','App\\Models\\Inventory','updated',185,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-09-26 02:12:33','2025-09-26 02:12:33'),(126,NULL,'default','Reduced 10 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,185,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:33','2025-09-26 02:12:33'),(127,NULL,'default','Goods Receipt submitted and inventory updated','App\\Models\\GoodsReceipt',NULL,3,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:33','2025-09-26 02:12:33'),(128,NULL,'default','Goods Receipt created','App\\Models\\GoodsReceipt',NULL,3,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:12:33','2025-09-26 02:12:33'),(129,NULL,'default','updated','App\\Models\\Inventory','updated',199,'App\\Models\\User',27,'{\"old\": {\"quantity\": 15}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(130,NULL,'default','Reduced 5 stock from inventory: Barang keluar: 0001/GI-CAB/25','App\\Models\\Inventory',NULL,199,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(131,NULL,'default','updated','App\\Models\\Inventory','updated',200,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(132,NULL,'default','Reduced 5 stock from inventory: Barang keluar: 0001/GI-CAB/25','App\\Models\\Inventory',NULL,200,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(133,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(134,NULL,'default','Reduced 5 stock from inventory: Barang keluar: 0001/GI-CAB/25','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17');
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
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (1,'KOMATSU','Brand alat berat terkemuka dari Jepang','2025-07-28 16:06:59','2025-07-28 16:06:59'),(2,'CATERPILLAR','Brand alat berat terkemuka dari Amerika','2025-07-28 16:06:59','2025-07-28 16:06:59'),(3,'HITACHI','Brand alat berat dari Jepang','2025-07-28 16:06:59','2025-07-28 16:06:59'),(4,'VOLVO','Brand alat berat dari Swedia','2025-07-28 16:06:59','2025-07-28 16:06:59'),(5,'LIEBHERR','Brand alat berat dari Jerman','2025-07-28 16:06:59','2025-07-28 16:06:59');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (1,'app_name','WMS','text','general','App Name',NULL,NULL,2,NULL,'2025-06-14 01:50:09'),(2,'app_logox','configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg','file','general','Logo',NULL,NULL,1,NULL,'2025-06-10 15:49:24'),(3,'app_description','WMS Application','text','general','App Description',NULL,NULL,3,NULL,NULL),(4,'app_keywords','WMS, Warehouse Management System','text','general','App Keyword',NULL,NULL,4,NULL,NULL),(5,'app_author','Runa','text','general','App Author',NULL,NULL,5,NULL,NULL),(6,'order_list_masa_aktif_days','20','number','order_list','Masa Aktif Order List (Hari)',NULL,'required|integer|min:1|max:365',1,'2025-07-15 22:58:38','2025-07-28 22:25:30'),(7,'order_list_masa_aktif_description','Masa aktif default untuk Order List baru (dalam hari)','textarea','order_list','Deskripsi Masa Aktif',NULL,'nullable|string|max:500',2,'2025-07-15 22:58:38','2025-07-15 22:58:38'),(8,'app_version','1.0.0','text','general','App Version',NULL,NULL,6,NULL,NULL);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `delivery_order_details_delivery_order_id_foreign` (`delivery_order_id`),
  KEY `delivery_order_details_purchase_order_detail_id_foreign` (`purchase_order_detail_id`),
  KEY `delivery_order_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `delivery_order_details_satuan_id_foreign` (`satuan_id`),
  KEY `delivery_order_details_created_by_foreign` (`created_by`),
  KEY `delivery_order_details_updated_by_foreign` (`updated_by`),
  KEY `delivery_order_details_deleted_by_foreign` (`deleted_by`),
  KEY `delivery_order_details_order_list_detail_id_foreign` (`order_list_detail_id`),
  KEY `delivery_order_details_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `delivery_order_details_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `delivery_order_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `delivery_order_details_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_order_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `delivery_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_order_details`
--

LOCK TABLES `delivery_order_details` WRITE;
/*!40000 ALTER TABLE `delivery_order_details` DISABLE KEYS */;
INSERT INTO `delivery_order_details` (`id`, `delivery_order_id`, `order_list_detail_id`, `purchase_order_detail_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `satuan_id`, `qty_ordered`, `qty_delivered`, `qty_received`, `unit_price`, `total_price`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,1,NULL,1,53,'SPR-001','OIL FILTER','CATERPILLAR',11,10,10,0,1000000.00,10000000.00,NULL,24,NULL,NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32','synced','$2y$10$NKZJGXJe6LUlcbbvZUk2seLxCajbR9Z6DFhJzIY3kzhEbvVTyiFN.',0),(2,1,NULL,2,54,'SPR-002','AIR FILTER','CATERPILLAR',11,15,15,0,1000000.00,15000000.00,NULL,24,NULL,NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32','synced','$2y$10$EBTQykSPv/InhzU3cvIKmuc9uZtv8Ge6xgPN3LSa4E1Tp/3rQnzpC',0),(3,1,NULL,3,55,'SPR-003','FUEL FILTER','CATERPILLAR',11,10,10,0,250000.00,2500000.00,NULL,24,NULL,NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32','synced','$2y$10$lITNkHnx3jphiWWUqloHM./2oql.xJwmDLgPDeVB2AGB8JT98Bzzq',0);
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
  `jalur_pengiriman` enum('darat','laut','udara') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jasa_pengiriman` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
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
  KEY `delivery_orders_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `delivery_orders_is_offline_created_index` (`is_offline_created`),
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_orders`
--

LOCK TABLES `delivery_orders` WRITE;
/*!40000 ALTER TABLE `delivery_orders` DISABLE KEYS */;
INSERT INTO `delivery_orders` (`id`, `nomor_do`, `order_list_id`, `purchase_order_id`, `supplier_id`, `supplier_name`, `supplier_address`, `supplier_phone`, `supplier_email`, `tanggal_do`, `tanggal_estimasi_tiba`, `tanggal_aktual_tiba`, `status`, `priority`, `keterangan`, `remarks`, `jalur_pengiriman`, `jasa_pengiriman`, `rejection_reason`, `total_amount`, `currency`, `lokasi_id`, `sending_lokasi_id`, `receiving_lokasi_id`, `created_by`, `updated_by`, `deleted_by`, `approved_by`, `approved_at`, `acknowledged_by`, `acknowledged_at`, `rejected_by`, `rejected_at`, `delivered_by`, `delivered_at`, `received_by`, `received_at`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,'0001/DO-HO/25',1,1,10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','021-555-0202','contact@mitrasejahtera.co.id','2025-09-26',NULL,NULL,'delivered','normal',NULL,NULL,'darat','TIKI',NULL,27500000.00,'IDR',18,18,19,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,24,'2025-09-26 02:11:32',NULL,NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32',NULL,'2025-09-26 02:11:32','2025-09-26 02:11:32','pending','$2y$10$TrO4Oozndv..vZgmur2R/OaLWWL0aTl4o0nvb58EuV5oYCVf8EqDO',0);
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
  KEY `goods_receipt_details_delivery_order_detail_id_foreign` (`delivery_order_detail_id`),
  KEY `goods_receipt_details_purchase_order_detail_id_foreign` (`purchase_order_detail_id`),
  KEY `goods_receipt_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `goods_receipt_details_satuan_id_foreign` (`satuan_id`),
  KEY `goods_receipt_details_created_by_foreign` (`created_by`),
  KEY `goods_receipt_details_updated_by_foreign` (`updated_by`),
  KEY `goods_receipt_details_deleted_by_foreign` (`deleted_by`),
  KEY `goods_receipt_details_goods_receipt_id_sparepart_id_index` (`goods_receipt_id`,`sparepart_id`),
  CONSTRAINT `goods_receipt_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipt_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipt_details_delivery_order_detail_id_foreign` FOREIGN KEY (`delivery_order_detail_id`) REFERENCES `delivery_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `goods_receipt_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipt_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipt_details`
--

LOCK TABLES `goods_receipt_details` WRITE;
/*!40000 ALTER TABLE `goods_receipt_details` DISABLE KEYS */;
INSERT INTO `goods_receipt_details` (`id`, `goods_receipt_id`, `delivery_order_detail_id`, `purchase_order_detail_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `satuan_id`, `qty_ordered`, `qty_delivered`, `qty_received`, `unit_price`, `total_price`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,NULL,1,53,'SPR-001','OIL FILTER','CATERPILLAR',11,10,0,10,1000000.00,10000000.00,NULL,24,NULL,NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44',NULL),(2,1,NULL,2,54,'SPR-002','AIR FILTER','CATERPILLAR',11,15,0,15,1000000.00,15000000.00,NULL,24,NULL,NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44',NULL),(3,1,NULL,3,55,'SPR-003','FUEL FILTER','CATERPILLAR',11,10,0,10,250000.00,2500000.00,NULL,24,NULL,NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44',NULL),(4,2,NULL,4,56,'SPR-004','HYDRAULIC OIL','CATERPILLAR',11,5,0,5,1000000.00,5000000.00,NULL,24,NULL,NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57',NULL),(5,2,NULL,5,56,'SPR-004','HYDRAULIC OIL','CATERPILLAR',11,5,0,5,1000000.00,5000000.00,NULL,24,NULL,NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57',NULL),(6,3,1,NULL,53,'SPR-001','OIL FILTER','CATERPILLAR',11,10,10,10,1000000.00,10000000.00,NULL,27,NULL,NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32',NULL),(7,3,2,NULL,54,'SPR-002','AIR FILTER','CATERPILLAR',11,15,15,15,1000000.00,15000000.00,NULL,27,NULL,NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32',NULL),(8,3,3,NULL,55,'SPR-003','FUEL FILTER','CATERPILLAR',11,10,10,10,250000.00,2500000.00,NULL,27,NULL,NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32',NULL);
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
  `supplier_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_gr` date NOT NULL,
  `tanggal_penerimaan` date NOT NULL,
  `status` enum('draft','submitted') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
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
  KEY `goods_receipts_status_lokasi_id_index` (`status`,`lokasi_id`),
  KEY `goods_receipts_supplier_id_lokasi_id_index` (`supplier_id`,`lokasi_id`),
  KEY `goods_receipts_tanggal_gr_lokasi_id_index` (`tanggal_gr`,`lokasi_id`),
  KEY `goods_receipts_priority_lokasi_id_index` (`priority`,`lokasi_id`),
  KEY `goods_receipts_sending_lokasi_id_foreign` (`sending_lokasi_id`),
  KEY `goods_receipts_receiving_lokasi_id_foreign` (`receiving_lokasi_id`),
  CONSTRAINT `goods_receipts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `goods_receipts_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipts`
--

LOCK TABLES `goods_receipts` WRITE;
/*!40000 ALTER TABLE `goods_receipts` DISABLE KEYS */;
INSERT INTO `goods_receipts` (`id`, `nomor_gr`, `delivery_order_id`, `purchase_order_id`, `supplier_id`, `supplier_name`, `supplier_address`, `supplier_phone`, `supplier_email`, `tanggal_gr`, `tanggal_penerimaan`, `status`, `priority`, `keterangan`, `remarks`, `total_amount`, `currency`, `lokasi_id`, `sending_lokasi_id`, `receiving_lokasi_id`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'0001/GR-HO/25',NULL,1,10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','021-555-0202','contact@mitrasejahtera.co.id','2025-09-26','2025-09-26','submitted','normal',NULL,NULL,27500000.00,'IDR',18,NULL,NULL,24,NULL,NULL,'2025-09-26 02:10:44','2025-09-26 02:10:44',NULL),(2,'0002/GR-HO/25',NULL,2,11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-09-26','2025-09-26','submitted','normal',NULL,NULL,10000000.00,'IDR',18,NULL,NULL,24,NULL,NULL,'2025-09-26 02:10:57','2025-09-26 02:10:57',NULL),(3,'0001/GR-CAB/25',1,NULL,NULL,NULL,NULL,NULL,NULL,'2025-09-26','2025-09-26','submitted','normal',NULL,NULL,27500000.00,'IDR',19,18,19,27,NULL,NULL,'2025-09-26 02:12:32','2025-09-26 02:12:32',NULL);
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_details`
--

LOCK TABLES `inquiry_details` WRITE;
/*!40000 ALTER TABLE `inquiry_details` DISABLE KEYS */;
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
  `satuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_suppliers`
--

LOCK TABLES `inquiry_suppliers` WRITE;
/*!40000 ALTER TABLE `inquiry_suppliers` DISABLE KEYS */;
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_sparepart_id_lokasi_id_unique` (`sparepart_id`,`lokasi_id`),
  KEY `inventory_lokasi_id_foreign` (`lokasi_id`),
  KEY `inventory_created_by_foreign` (`created_by`),
  KEY `inventory_updated_by_foreign` (`updated_by`),
  KEY `inventory_deleted_by_foreign` (`deleted_by`),
  KEY `inventory_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `inventory_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `inventory_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (183,53,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:12:32',NULL,NULL,'2025-09-26 02:12:32','pending','$2y$10$l/puacA2MV/WDCkqjW2DFejWiPiR6xkS95gU1Ep441fmHmB7IC3XO',0),(184,54,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:12:32',NULL,NULL,'2025-09-26 02:12:32','pending','$2y$10$A.eT7.WuiJo.9MW8RtO0ouggfEeSwTt6BXWGUgOdKsdHsAB3N3Fny',0),(185,55,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:12:33',NULL,NULL,'2025-09-26 02:12:32','pending','$2y$10$wvn5.c9EYh.YcJfAoyuB7e3fZz8S5bMO9ZkYPRiDsgywpInPkt892',0),(186,56,18,10,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-26 02:10:57',NULL,NULL,'2025-09-26 02:10:57','pending','$2y$10$TSe1WGbGEwRzFtVlSRO64eAD9sApuaWbI1QTBWvEkFtFNIwCJY1tG',0),(187,57,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(188,58,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(189,59,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(190,60,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(191,61,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(192,62,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(198,53,19,5,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:13:17',NULL,NULL,'2025-09-26 02:13:17','pending','$2y$10$88pkPsAiSGfetIdi5bbK0.j54V9N7HHaK5NKPuIUk.z12S2/fLqly',0),(199,54,19,10,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:13:17',NULL,NULL,'2025-09-26 02:13:17','pending','$2y$10$ADmG2e7el11o8mr7h.a3r.ka4GrdKRoIocrGKkJitlnM1ugGBdwni',0),(200,55,19,5,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-26 02:13:17',NULL,NULL,'2025-09-26 02:13:17','pending','$2y$10$Uu.Y7rLhrPAD9W.mMh5cxe4i74TR6wMXYkaxjIK4dTCO.rFNF3SqC',0),(201,56,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(202,57,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(203,58,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(204,59,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(205,60,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(206,61,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(207,62,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(208,75,18,0,5,20,'PIECES','Auto created from GR: 0002/GR-HO/08/25',24,NULL,NULL,'2025-08-18 12:42:04','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(209,76,18,0,5,20,'PIECES','Auto created from GR: 0002/GR-HO/08/25',24,NULL,NULL,'2025-08-18 12:42:04','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(210,53,20,0,5,20,'PCS','Auto-generated for existing location',1,30,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(211,54,20,0,5,20,'PCS','Auto-generated for existing location',1,30,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(212,55,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(213,56,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(214,57,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(215,58,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(216,59,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(217,60,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(218,61,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(219,62,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(220,75,20,0,5,20,'PIECES','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0),(221,76,20,0,5,20,'PIECES','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-19 17:43:46',NULL,NULL,NULL,'synced',NULL,0);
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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_group_items`
--

LOCK TABLES `item_group_items` WRITE;
/*!40000 ALTER TABLE `item_group_items` DISABLE KEYS */;
INSERT INTO `item_group_items` (`id`, `item_group_id`, `sparepart_id`, `is_default`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (30,6,53,1,1,NULL,'2025-09-03 00:21:46','2025-09-03 00:21:46');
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
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (6,'SPAREPART MESIN','Kelompok barang untuk sparepart mesin dan engine',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(7,'OLI & PELUMAS','Kelompok barang untuk oli dan pelumas',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(8,'BAN & RODA','Kelompok barang untuk ban dan komponen roda',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(9,'TOOLS & EQUIPMENT','Kelompok barang untuk tools dan peralatan',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL),(10,'CONSUMABLE','Kelompok barang untuk barang habis pakai',1,NULL,NULL,'2025-07-28 16:14:48','2025-07-28 16:14:48',NULL);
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
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8,'ONGKOS KIRIM','Biaya pengiriman barang dari supplier','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(9,'BIAYA PACKING','Biaya packing dan pengemasan barang','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(10,'ASURANSI','Biaya asuransi pengiriman barang','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(11,'BEA CUKAI','Biaya bea cukai untuk barang import','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL),(12,'BIAYA LAINNYA','Biaya tambahan lainnya yang tidak terduga','2025-07-28 16:14:56','2025-07-28 16:14:56',NULL,1,NULL,NULL);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `master_data_lokasi_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_data_lokasi_is_offline_created_index` (`is_offline_created`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_data_lokasi`
--

LOCK TABLES `master_data_lokasi` WRITE;
/*!40000 ALTER TABLE `master_data_lokasi` DISABLE KEYS */;
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (18,'PUSAT (HO) - JAKARTA','HO','Jakarta','DKI Jakarta','Indonesia','12190','Jl. Sudirman No. 123, Jakarta Pusat','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL,NULL,NULL,'synced',NULL,0),(19,'SITE (CABANG) - CIKARANG','CAB','Cikarang','Jawa Barat','Indonesia','17530','Jl. Industri Raya No. 45, Cikarang, Bekasi','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL,NULL,NULL,'synced',NULL,0),(20,'SOLO (CABANG) - JATENG','SOC','Solo','Jawa Tengah','Indonesia','11530','Jl. Raya Pejuangan No. 1','2025-09-03 19:05:31','2025-09-03 19:05:53',NULL,1,1,NULL,NULL,NULL,'synced',NULL,0);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_jabatan_kode_jabatan_unique` (`kode_jabatan`),
  KEY `master_jabatan_created_by_foreign` (`created_by`),
  KEY `master_jabatan_updated_by_foreign` (`updated_by`),
  KEY `master_jabatan_deleted_by_foreign` (`deleted_by`),
  KEY `master_jabatan_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_jabatan_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `master_jabatan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_jabatan_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_jabatan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jabatan`
--

LOCK TABLES `master_jabatan` WRITE;
/*!40000 ALTER TABLE `master_jabatan` DISABLE KEYS */;
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (11,'DIR','Direktur','Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan',5,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(12,'MGR','Manager','Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu',4,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(13,'SPV','Supervisor','Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian',3,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(14,'ADM','Admin','Administrator, bertanggung jawab atas administrasi dan data entry',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(15,'STF','Staff','Staff, bertanggung jawab atas tugas operasional sesuai bidangnya',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(16,'OPR','Operator','Operator, bertanggung jawab atas operasi mesin dan peralatan',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(17,'TKN','Teknisi','Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(18,'WHR','Warehouse','Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(19,'PUR','Purchasing','Staff purchasing, bertanggung jawab atas pembelian dan procurement',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(20,'ACC','Accounting','Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL,NULL,NULL,'synced',NULL,0),(21,'TEST','Test Jabatan','Test Description',1,1,1,NULL,NULL,'2025-09-25 23:20:50','2025-09-25 23:20:50',NULL,'2025-09-25 23:20:50','2025-09-25 23:20:50','synced','$2y$10$9oz8K2/oybWiHgAGtTW.Ce.6Sax.g5xmDxH1EmwtqpAcC7wtSUqPC',0),(22,'TEST2','Test Jabatan 2','Test Description',1,1,1,NULL,NULL,'2025-09-25 23:23:06','2025-09-25 23:23:06',NULL,'2025-09-25 23:23:06','2025-09-25 23:23:06','synced','$2y$10$nP0fZz9JeIN72PclJK2ZTe7/C0sMX2mwXcv6Yb9PAAUHSsrX3FioW',0);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `master_jenis_barang_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_jenis_barang_is_offline_created_index` (`is_offline_created`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jenis_barang`
--

LOCK TABLES `master_jenis_barang` WRITE;
/*!40000 ALTER TABLE `master_jenis_barang` DISABLE KEYS */;
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (8,'SPAREPART','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL,NULL,NULL,'synced',NULL,0),(9,'OLI & PELUMAS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL,NULL,NULL,'synced',NULL,0),(10,'BAN','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL,NULL,NULL,'synced',NULL,0),(11,'TOOLS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL,NULL,NULL,'synced',NULL,0),(12,'CONSUMABLE','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL,NULL,NULL,'synced',NULL,0),(13,'TEST JENIS BARANG','2025-09-25 23:20:55','2025-09-25 23:20:55',NULL,1,NULL,NULL,'2025-09-25 23:20:55','2025-09-25 23:20:55','synced','$2y$10$eO6hUCv8WUEi6htFPoQg.uYf/.Q0ovGA4N18q5bHkDfkZH08TNdXa',0),(14,'TEST JENIS BARANG 2','2025-09-25 23:23:06','2025-09-25 23:23:06',NULL,1,NULL,NULL,'2025-09-25 23:23:06','2025-09-25 23:23:06','synced','$2y$10$Oi15viz0Gi1faaaDrJL0Ce0O2BFuN8ycBXh5xxyLTc6TrdF2NOZVa',0);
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
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (9,'EXCAVATOR','Jenis unit excavator untuk penggalian','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(10,'BULLDOZER','Jenis unit bulldozer untuk perataan tanah','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(11,'WHEEL LOADER','Jenis unit wheel loader untuk pemuatan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(12,'DUMP TRUCK','Jenis unit dump truck untuk pengangkutan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL),(13,'CRANE','Jenis unit crane untuk pengangkatan','2025-07-28 16:07:28','2025-07-28 16:07:28',NULL,NULL,NULL);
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
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (8,'ENGINE','ENGINE PARTS','Kelompok sparepart untuk engine/mesin',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(9,'UNDER','UNDERCARRIAGE','Kelompok sparepart untuk undercarriage',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(10,'HYDRA','HYDRAULIC','Kelompok sparepart untuk sistem hydraulic',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(11,'ELECT','ELECTRICAL','Kelompok sparepart untuk sistem electrical',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL),(12,'BODY','BODY PARTS','Kelompok sparepart untuk body dan komponen eksterior',1,NULL,NULL,'2025-07-28 16:14:17','2025-07-28 16:14:17',NULL);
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
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (7,'KOM','KOMATSU','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(8,'CAT','CATERPILLAR','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(9,'HIT','HITACHI','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(10,'VOL','VOLVO','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL),(11,'LIE','LIEBHERR','2025-07-28 16:07:04','2025-07-28 16:07:04',NULL,1,NULL,NULL);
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
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (8,'GUDANG UTAMA','Posisi di gudang utama untuk barang umum','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(9,'GUDANG SPAREPART','Posisi di gudang sparepart untuk komponen mesin','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(10,'GUDANG OLI','Posisi di gudang oli untuk pelumas dan oli','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(11,'GUDANG TOOLS','Posisi di gudang tools untuk peralatan dan perkakas','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL),(12,'GUDANG BAN','Posisi di gudang ban untuk ban kendaraan dan alat berat','2025-07-28 16:02:56',1,'2025-07-28 16:02:56',NULL,NULL,NULL);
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
  `deskripsi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'deskripsi satuan',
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_satuan`
--

LOCK TABLES `master_satuan` WRITE;
/*!40000 ALTER TABLE `master_satuan` DISABLE KEYS */;
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (11,'PCS','PCS','PIECES','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(12,'BOX','BOX','BOX','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(13,'KG','KG','KILOGRAM','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(14,'M','M','METER','2025-07-28 15:51:38',NULL,'2025-09-13 23:59:53',1,NULL,NULL),(15,'LTR','LTR','LITER','2025-07-28 15:51:38',NULL,'2025-09-13 23:59:58',1,NULL,NULL),(16,'TON','TON','TON','2025-09-14 00:02:38',1,'2025-09-14 00:05:24',1,NULL,NULL),(17,'G','G','GRAM','2025-09-14 00:05:36',1,'2025-09-14 14:07:58',1,NULL,NULL);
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
  `unit_price` decimal(15,2) DEFAULT NULL,
  `jenis_barang_id` bigint unsigned DEFAULT NULL,
  `peringatan_stock` int NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT '0',
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_sparepart_nomor_part_unique` (`nomor_part`),
  KEY `master_sparepart_created_by_foreign` (`created_by`),
  KEY `master_sparepart_updated_by_foreign` (`updated_by`),
  KEY `master_sparepart_deleted_by_foreign` (`deleted_by`),
  KEY `master_sparepart_jenis_barang_id_foreign` (`jenis_barang_id`),
  KEY `master_sparepart_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_sparepart_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `master_sparepart_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`),
  CONSTRAINT `master_sparepart_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`),
  CONSTRAINT `master_sparepart_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_sparepart`
--

LOCK TABLES `master_sparepart` WRITE;
/*!40000 ALTER TABLE `master_sparepart` DISABLE KEYS */;
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (53,'SPR-001','OIL FILTER','10-15W','Oil filter untuk mesin diesel',150000.00,8,5,1,NULL,NULL,'2025-07-28 17:42:23','2025-09-16 02:00:11',NULL,0,NULL,NULL,'synced',NULL,0),(54,'SPR-002','AIR FILTER','Standard','Air filter untuk sistem udara',NULL,8,3,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(55,'SPR-003','FUEL FILTER','10 Micron','Fuel filter untuk sistem bahan bakar',150000.00,8,4,1,1,NULL,'2025-07-28 17:42:23','2025-09-16 02:04:25',NULL,0,NULL,NULL,'synced',NULL,0),(56,'SPR-004','HYDRAULIC OIL','ISO VG 46','Hydraulic oil untuk sistem hidrolik',NULL,8,10,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(57,'SPR-005','ENGINE OIL','15W-40','Engine oil untuk mesin diesel',NULL,8,8,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(58,'SPR-006','BRAKE PAD','Standard','Brake pad untuk sistem rem',NULL,8,6,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(59,'SPR-007','SPARK PLUG','NGK BPR6ES','Spark plug untuk mesin bensin',NULL,8,12,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(60,'SPR-008','BELT TIMING','6PK-2000','Timing belt untuk mesin',NULL,8,2,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(61,'SPR-009','WATER PUMP','Standard','Water pump untuk sistem pendingin',NULL,8,1,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(62,'SPR-010','RADIATOR HOSE','32mm','Radiator hose untuk sistem pendingin',NULL,8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0,NULL,NULL,'synced',NULL,0),(64,'12345','NI PART 1','','',NULL,8,0,27,NULL,NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21',NULL,1,NULL,NULL,'synced',NULL,0),(74,'XXXX','YYYYY','','',NULL,8,0,24,NULL,NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22',NULL,1,NULL,NULL,'synced',NULL,0),(75,'12345678','KOMPAS DIGITAL','','',NULL,8,0,24,NULL,NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32',NULL,1,NULL,NULL,'synced',NULL,0),(76,'12345679','METERAN DIGITAL','','',NULL,8,0,24,NULL,NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32',NULL,1,NULL,NULL,'synced',NULL,0),(77,'1767123','SEPATU SAFETY','','',NULL,8,0,27,NULL,NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15',NULL,1,NULL,NULL,'synced',NULL,0),(78,'7887123','SENDAL SAFETY','','',NULL,8,0,27,NULL,NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15',NULL,1,NULL,NULL,'synced',NULL,0);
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
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1,'DRAFT','Status draft untuk order list yang masih dalam penyusunan','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(2,'SUBMITTED','Status submitted untuk order list yang sudah diajukan','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(3,'PROCESSED TO PO','Status processed to PO untuk order list yang sudah diproses menjadi PO','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(4,'OUTSTANDING PO','Status outstanding PO untuk order list yang masih dalam proses PO','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL),(5,'CLOSED','Status closed untuk order list yang sudah selesai','2025-07-28 16:15:01','2025-07-28 16:15:01',NULL,1,NULL,NULL);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `master_supplier_created_by_foreign` (`created_by`),
  KEY `master_supplier_updated_by_foreign` (`updated_by`),
  KEY `master_supplier_deleted_by_foreign` (`deleted_by`),
  KEY `master_supplier_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_supplier_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `master_supplier_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_supplier`
--

LOCK TABLES `master_supplier` WRITE;
/*!40000 ALTER TABLE `master_supplier` DISABLE KEYS */;
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (9,'PT. SUPPLIER UTAMA','Jl. Industri Raya No. 123, Jakarta Utara','Jakarta Utara','DKI Jakarta','Indonesia','14120','021-555-0101','info@supplierutama.com','Budi Santoso','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','Jakarta Selatan','DKI Jakarta','Indonesia','12190','021-555-0202','contact@mitrasejahtera.co.id','Sari Dewi','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','Jakarta Pusat','DKI Jakarta','Indonesia','12190','021-555-0303','sales@sinarabadi.com','Ahmad Wijaya','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(12,'UD. BERKAH MAKMUR','Jl. Mangga Dua No. 321, Jakarta Barat','Jakarta Barat','DKI Jakarta','Indonesia','11230','021-555-0404','info@berkahmakmur.com','Linda Sari','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(13,'TEST SUPPLIER','Test Address','Test City',NULL,NULL,NULL,NULL,NULL,NULL,'2025-09-25 23:22:28',1,'2025-09-25 23:22:28',NULL,NULL,NULL,'2025-09-25 23:22:27','2025-09-25 23:22:27','synced','$2y$10$Ve6pmu0TO..yWJzDuzcN9.LYHA46VB/Ww.t2SjLJJfemGGI/y.k6C',0);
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
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_unit_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `master_unit_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_unit`
--

LOCK TABLES `master_unit` WRITE;
/*!40000 ALTER TABLE `master_unit` DISABLE KEYS */;
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (12,1,'EXCA-001','EXCAVATOR KOMATSU PC200',1,9,'SN001-KOM-PC200',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(13,1,'EXCA-002','EXCAVATOR KOMATSU PC300',1,9,'SN002-KOM-PC300',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(14,1,'DOZER-001','BULLDOZER KOMATSU D85',1,9,'SN003-KOM-D85',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(15,1,'LOADER-001','WHEEL LOADER KOMATSU WA500',1,9,'SN004-KOM-WA500',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(16,1,'TRUCK-001','DUMP TRUCK KOMATSU HD785',1,9,'SN005-KOM-HD785',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=180 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2025_06_10_073203_create_permission_tables',1),(6,'2025_06_10_223825_create_configs_table',2),(7,'2025_06_11_223740_create_master_data_lokasi_table',3),(8,'2024_03_21_000001_create_master_satuan_table',4),(9,'2024_03_21_000002_create_master_unit_table',5),(11,'2025_06_11_234230_create_master_jenis_barang_table',7),(12,'2025_06_12_002923_create_master_posisi_barang_table',8),(15,'2025_06_12_003655_create_master_supplier_table',9),(16,'2025_06_12_010145_add_columns_to_master_posisi_barang_table',10),(17,'2025_06_12_010732_add_columns_to_master_supplier_table',11),(18,'2025_06_12_011434_create_master_status_order_list_table',12),(19,'2025_06_11_232356_create_master_merek_table',13),(20,'2025_06_12_230405_add_kode_merek_to_master_merek_table',14),(23,'2025_06_12_004929_update_existing_master_satuan_records',15),(24,'2025_06_12_231107_create_master_jenis_unit_table',15),(26,'2025_06_12_234024_add_deleted_at_to_master_unit_table',16),(27,'2025_06_12_233648_update_master_unit_table_add_foreign_keys',17),(28,'2025_06_12_234024_add_updated_by_to_master_jenis_unit_table',17),(29,'2025_06_13_003547_add_updated_by_to_master_unit_table',17),(30,'2025_06_13_003708_add_updated_by_to_master_unit_table',17),(31,'2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table',18),(32,'2025_06_13_004639_create_master_biaya_tambahan_table',19),(33,'2025_06_13_015049_add_biaya_tambahan_permissions',19),(34,'2025_06_13_031456_create_master_kelompok_table',20),(35,'2025_06_13_031457_add_kelompok_permissions',20),(36,'2025_06_13_032216_add_kelompok_permissions',21),(37,'2024_03_21_create_master_sparepart_table',22),(38,'2025_06_13_073433_create_activity_log_table',23),(39,'2025_06_13_073434_add_event_column_to_activity_log_table',23),(40,'2025_06_13_073435_add_batch_uuid_column_to_activity_log_table',23),(41,'2025_06_14_074302_remove_kode_supplier_from_master_supplier_table',24),(42,'2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table',25),(43,'2025_06_14_080827_update_sparepart_permission_name',26),(44,'2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table',27),(45,'2025_06_14_091609_add_user_tracking_to_master_tables',28),(46,'2025_06_14_092908_add_employee_fields_to_users_table',29),(47,'2025_06_14_095120_add_tracking_columns_to_users_table',30),(48,'2025_06_14_095318_add_deleted_at_to_users_table',31),(49,'2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table',32),(50,'2025_06_22_221129_create_permohonan_barang_table',33),(51,'221200_create_permohonan_barang_detail_table',34),(52,'2025_06_22_230627_add_signature_to_users_table',35),(53,'2025_06_23_001728_add_status_to_permohonan_barang_table',36),(54,'2025_06_23_003722_create_notifications_table',37),(55,'2025_01_15_000001_create_order_list_table',38),(56,'2025_01_15_000002_create_order_list_detail_table',38),(57,'2025_01_15_000003_create_order_list_work_order_table',38),(58,'2025_01_15_000004_create_order_list_po_table',38),(59,'2025_01_15_000005_add_unit_code_to_permohonan_barang_table',39),(60,'2025_01_15_000006_create_purchase_orders_table',40),(61,'2025_01_15_000007_create_purchase_order_details_table',40),(62,'2025_01_15_000008_create_purchase_order_order_list_table',40),(63,'2025_06_28_171048_create_permission_groups_table',41),(64,'2025_06_28_171140_add_group_id_to_permissions_table',42),(65,'2025_01_16_000001_add_lokasi_id_to_operational_tables',43),(66,'2025_06_27_111814_create_inventory_table',44),(67,'2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table',45),(68,'2025_06_28_221710_add_workflow_fields_to_order_list_table',46),(69,'2025_06_28_224136_update_permohonan_barang_status_enum',47),(70,'2025_06_29_000110_create_master_jabatan_table',48),(71,'2025_06_29_001007_update_users_table_add_jabatan_id',49),(72,'2025_06_29_010439_add_title_and_message_to_notifications_table',50),(73,'2025_06_29_010732_add_permohonan_barang_id_to_notifications_table',51),(74,'2025_06_29_011106_add_action_to_notifications_table',52),(75,'2025_06_29_011352_fix_notifications_id_autoincrement',53),(76,'2025_06_29_011700_make_data_nullable_in_notifications_table',54),(77,'2025_06_29_022424_fix_notifications_uuid_to_auto_increment',55),(78,'2025_06_29_024149_add_acknowledged_status_to_permohonan_barang',56),(79,'2025_06_29_025941_add_closed_fields_to_permohonan_barang_table',57),(80,'2025_06_29_030059_add_closed_status_to_permohonan_barang_enum',58),(81,'2025_06_29_102436_add_avatar_to_users_table',59),(82,'2025_06_29_103638_add_phone_and_alamat_to_users_table',60),(83,'2025_07_03_083523_remove_periode_bulan_from_permohonan_barang_table',61),(84,'2025_07_06_073042_remove_merek_jenis_satuan_from_sparepart_table',62),(85,'2025_07_06_075348_create_brands_table',63),(86,'2025_07_06_151550_update_master_unit_collation',64),(87,'2025_07_06_164540_create_item_groups_table',65),(88,'2025_07_06_164548_create_item_group_items_table',66),(89,'2025_07_06_165736_add_soft_deletes_and_user_tracking_to_item_groups_table',67),(90,'2025_07_06_170636_add_user_tracking_to_item_group_items_table',68),(91,'2025_07_06_184607_create_sparepart_interchanges_table',69),(92,'2025_07_06_185627_create_stock_outs_table',70),(93,'2025_07_06_185631_create_stock_out_items_table',71),(94,'2025_07_06_224846_add_satuan_id_to_permohonan_barang_detail_table',72),(95,'2025_07_06_234127_add_satuan_id_to_order_list_detail_table',73),(96,'2025_07_07_002930_create_inquiries_table',74),(97,'2025_07_07_002936_create_inquiry_details_table',75),(98,'2025_07_07_002945_create_inquiry_supplier_table',76),(99,'2025_07_08_173512_modify_master_sparepart_table_add_jenis_barang_remove_supplier_kelompok',77),(100,'2025_07_09_044241_remove_kode_merek_from_master_unit_table',78),(101,'2025_07_09_105424_add_feedback_fields_to_inquiry_supplier_table',79),(102,'2025_07_10_054633_add_feedback_fields_to_inquiry_suppliers_table',80),(103,'2025_07_12_030523_add_nama_satuan_to_purchase_order_details_table',81),(104,'2025_07_12_040440_add_acknowledged_fields_to_purchase_orders_table',82),(105,'2025_07_16_031734_make_order_list_fields_nullable_in_inquiry_details_table',83),(107,'2025_07_16_041955_create_inquiry_supplier_feedbacks_table',84),(108,'2025_07_16_035901_add_unit_fields_to_inquiries_table',85),(109,'2025_07_16_062053_add_financial_fields_to_purchase_orders_table',86),(110,'2025_07_16_063221_add_calculated_financial_fields_to_purchase_orders_table',87),(111,'2025_07_20_214420_create_purchase_order_biaya_tambahan_table',88),(112,'2025_07_20_222124_add_jenis_barang_to_purchase_orders_table',89),(113,'2025_07_21_004026_modify_sparepart_id_nullable_in_purchase_order_details',90),(114,'2025_07_21_083536_create_delivery_orders_table',91),(115,'2025_07_21_083720_create_delivery_order_details_table',92),(116,'2025_07_21_090801_create_goods_receipts_table',93),(117,'2025_07_21_090846_create_goods_receipt_details_table',94),(118,'2025_07_22_074406_add_cross_location_fields_to_delivery_orders_and_goods_receipts',95),(119,'2025_07_22_085408_create_purchase_invoices_table',96),(120,'2025_07_22_085449_create_purchase_invoice_details_table',97),(121,'2025_07_24_054043_add_attendance_to_purchase_orders_table',98),(122,'2025_07_24_082503_add_priority_to_permohonan_barang_table',99),(123,'2025_07_25_000003_add_delivery_location_to_purchase_orders',100),(124,'2025_07_25_000007_add_submitted_status_to_order_list',101),(125,'2025_07_25_000009_remove_lokasi_id_from_master_sparepart',102),(126,'2025_07_29_023309_add_order_list_id_to_delivery_orders_table',103),(127,'2025_07_29_023334_add_order_list_detail_id_to_delivery_order_details_table',104),(128,'2025_07_29_033555_update_goods_receipts_nullable_fields',105),(129,'2025_07_29_033831_update_goods_receipt_details_nullable_fields',106),(130,'2025_07_29_035408_add_processed_to_do_to_order_list_status_enum',107),(131,'2025_07_31_083816_update_pph23_to_percentage_in_purchase_orders_table',108),(132,'2025_08_04_033031_add_calculated_pph23_amount_to_purchase_orders_table',109),(133,'2025_08_10_100302_create_role_locations_table',110),(134,'2025_08_10_100816_add_display_name_and_description_to_roles_table',111),(135,'2025_08_10_200000_add_status_and_fields_to_stock_outs_table',112),(136,'2025_08_10_224811_make_kelompok_id_nullable_in_stock_outs_table',113),(137,'2025_08_10_225433_add_satuan_id_to_stock_out_items_table',114),(138,'2025_08_13_100740_add_unit_id_to_stock_outs_table',115),(139,'2025_08_13_101054_add_lokasi_id_to_master_unit_table',116),(140,'2025_08_14_063539_add_is_non_inventory_to_master_sparepart_table',117),(141,'2025_08_14_063559_add_non_inventory_fields_to_order_list_detail_table',118),(142,'2025_08_14_094705_add_non_inventory_fields_to_purchase_order_details_table',119),(143,'2025_08_18_142032_add_revision_fields_to_purchase_orders_table',120),(144,'2025_08_18_143234_add_is_revision_to_purchase_order_details_table',121),(145,'2025_08_18_144338_add_revisi_no_to_purchase_orders_table',122),(146,'2025_08_18_144406_create_purchase_order_revision_history_table',123),(147,'2025_08_18_183402_simplify_goods_receipt_tables',124),(148,'2025_08_18_185646_add_revisi_form_to_purchase_orders_table',125),(149,'2025_08_18_233626_create_stock_opnames_table',126),(150,'2025_08_18_233653_create_stock_opname_details_table',127),(151,'2025_08_25_053816_add_shipping_fields_to_delivery_orders_table',128),(152,'2025_08_25_061054_add_jenis_barang_id_to_stock_opnames_table',129),(153,'2025_08_27_035054_add_satuan_to_inquiry_supplier_feedbacks_table',130),(154,'2025_08_27_065149_add_nomor_invoice_supplier_to_purchase_invoices_table',131),(155,'2025_09_04_023856_add_jenis_barang_to_order_list_table',132),(156,'2025_09_04_025104_make_jenis_barang_mandatory_in_order_list',133),(157,'2025_09_05_041128_make_unit_code_nullable_in_order_list_table',134),(158,'2025_09_05_051527_make_unit_name_and_serial_number_nullable_in_order_list_table',135),(159,'2025_09_05_055712_add_kode_merek_and_kode_satuan_to_purchase_order_details_table',136),(160,'2025_01_20_000001_add_revision_fields_to_order_list_table',137),(161,'2025_09_09_053240_add_tanggal_po_to_order_list_po_table',138),(162,'2025_09_12_054707_add_rejection_reason_to_permohonan_barang_table',139),(163,'2025_09_13_051337_add_missing_financial_fields_to_purchase_invoices_table',140),(164,'2025_09_16_052042_add_revision_fields_to_order_list_table',141),(165,'2025_09_16_052054_create_order_list_revision_history_table',142),(166,'2025_09_16_085841_add_unit_price_to_master_sparepart_table',143),(167,'2025_09_19_225414_change_keterangan_to_longtext_in_purchase_orders_table',144),(168,'2025_09_19_225436_change_keterangan_to_longtext_in_purchase_order_details_table',145),(169,'2025_09_19_235619_change_avatar_signature_to_blob_in_users_table',146),(170,'2024_01_01_000000_create_sync_logs_table',147),(171,'2024_01_01_000001_add_sync_fields_to_models',148),(172,'2025_09_22_081855_create_offline_queue_table',149),(173,'2025_09_22_081858_create_sync_configurations_table',150),(174,'2025_09_22_081901_create_sync_statistics_table',151),(175,'2025_09_26_061631_add_sync_fields_to_permohonan_barang_detail_table',152),(176,'2025_09_26_061651_add_sync_fields_to_detail_tables',153),(177,'2025_09_26_061712_add_sync_fields_to_master_tables',154),(178,'2025_09_26_062159_add_sync_fields_to_master_supplier_table',155),(179,'2025_09_26_070216_add_revision_fields_to_purchase_invoices_table',156);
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
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (1,'App\\Models\\User',1),(12,'App\\Models\\User',24),(12,'App\\Models\\User',25),(12,'App\\Models\\User',26),(13,'App\\Models\\User',27),(13,'App\\Models\\User',28),(13,'App\\Models\\User',29),(13,'App\\Models\\User',30);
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offline_queue`
--

DROP TABLE IF EXISTS `offline_queue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offline_queue` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `action` enum('create','update','delete') COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` json NOT NULL,
  `priority` enum('low','normal','high','critical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` enum('pending','processing','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `retry_count` int NOT NULL DEFAULT '0',
  `next_retry_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `offline_queue_status_priority_index` (`status`,`priority`),
  KEY `offline_queue_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `offline_queue_next_retry_at_index` (`next_retry_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offline_queue`
--

LOCK TABLES `offline_queue` WRITE;
/*!40000 ALTER TABLE `offline_queue` DISABLE KEYS */;
/*!40000 ALTER TABLE `offline_queue` ENABLE KEYS */;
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
  `unit_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` enum('urgent','normal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `jenis_barang` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','revision','processed_to_po','processed_to_do','outstanding_po','completed','closed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `revision_number` int unsigned NOT NULL DEFAULT '0',
  `original_ol_id` bigint unsigned DEFAULT NULL,
  `revised_by` bigint unsigned DEFAULT NULL,
  `revised_at` timestamp NULL DEFAULT NULL,
  `tanggal_ol` date NOT NULL,
  `masa_aktif` date NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revision_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_list_nomor_ol_unique` (`nomor_ol`),
  KEY `order_list_created_by_foreign` (`created_by`),
  KEY `order_list_updated_by_foreign` (`updated_by`),
  KEY `order_list_deleted_by_foreign` (`deleted_by`),
  KEY `order_list_lokasi_id_foreign` (`lokasi_id`),
  KEY `order_list_original_ol_id_foreign` (`original_ol_id`),
  KEY `order_list_revised_by_foreign` (`revised_by`),
  KEY `order_list_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `order_list_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `order_list_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_original_ol_id_foreign` FOREIGN KEY (`original_ol_id`) REFERENCES `order_list` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list`
--

LOCK TABLES `order_list` WRITE;
/*!40000 ALTER TABLE `order_list` DISABLE KEYS */;
INSERT INTO `order_list` (`id`, `lokasi_id`, `nomor_ol`, `unit_code`, `unit_name`, `serial_number`, `category`, `jenis_barang`, `status`, `revision_number`, `original_ol_id`, `revised_by`, `revised_at`, `tanggal_ol`, `masa_aktif`, `keterangan`, `cancelled_reason`, `revision_reason`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,19,'0001/OL-CAB/25','EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200','normal','CONSUMABLE','submitted',0,NULL,NULL,NULL,'2025-09-26','2025-10-16',NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31',NULL,'2025-09-25 23:25:31','2025-09-25 23:25:31','synced','$2y$10$KMp7Z3Hn8cSHplXdnlmpA.R6uT.K5yjy2KCqR4fu4MfPBw8W0EU2i',0),(2,19,'0002/OL-CAB/25','EXCA-002','EXCAVATOR KOMATSU PC300','SN002-KOM-PC300','normal','CONSUMABLE','submitted',0,NULL,NULL,NULL,'2025-09-26','2025-10-16',NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:45','2025-09-25 23:25:45',NULL,'2025-09-25 23:25:45','2025-09-25 23:25:45','synced','$2y$10$n9ErQyVelxM.5uD.oeeja.a/fQCfbDHQpU3k9xhp9Rr58BUcdqZ46',0);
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
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT '0',
  `manual_nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `order_list_detail_order_list_id_foreign` (`order_list_id`),
  KEY `order_list_detail_sparepart_id_foreign` (`sparepart_id`),
  KEY `order_list_detail_created_by_foreign` (`created_by`),
  KEY `order_list_detail_updated_by_foreign` (`updated_by`),
  KEY `order_list_detail_deleted_by_foreign` (`deleted_by`),
  KEY `order_list_detail_satuan_id_foreign` (`satuan_id`),
  KEY `order_list_detail_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `order_list_detail_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `order_list_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_list_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_detail`
--

LOCK TABLES `order_list_detail` WRITE;
/*!40000 ALTER TABLE `order_list_detail` DISABLE KEYS */;
INSERT INTO `order_list_detail` (`id`, `order_list_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `satuan_id`, `jumlah_permintaan`, `qty_po`, `keterangan`, `is_non_inventory`, `manual_nomor_part`, `manual_nama_part`, `manual_nama_merek`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,1,53,'SPR-001','OIL FILTER','-',12,10,10,NULL,0,NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04',NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04','pending','$2y$10$FUivlUgoJuZnWDTZOXE.I.zqmD4udcFCWHUwg.XuwJ.eVvBTzkewO',0),(2,1,54,'SPR-002','AIR FILTER','-',12,15,15,NULL,0,NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04',NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04','pending','$2y$10$VXVDqrfXO4ojSQpFoTSdu.wuDc950kO1dM8bGNEjc2hVt2Owad3EK',0),(3,1,55,'SPR-003','FUEL FILTER','-',12,10,10,NULL,0,NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04',NULL,'2025-09-25 23:25:31','2025-09-25 23:28:04','pending','$2y$10$F5vRip3LaYJDUywGzhaI7ONj8ZnfKZ4wzana.wHAN1pYtp6FAcpj6',0),(4,2,56,'SPR-004','HYDRAULIC OIL','-',12,10,10,NULL,0,NULL,NULL,NULL,27,NULL,NULL,'2025-09-25 23:25:45','2025-09-26 02:03:16',NULL,'2025-09-25 23:25:45','2025-09-26 02:03:16','pending','$2y$10$TKsqQhRsSwRcPgE9YQ5yDu1Q07J9To3Cj8ohohA7AGUN.7uRlThIe',0);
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
  `tanggal_po` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_po_order_list_id_foreign` (`order_list_id`),
  KEY `order_list_po_order_list_detail_id_foreign` (`order_list_detail_id`),
  CONSTRAINT `order_list_po_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_po_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_po`
--

LOCK TABLES `order_list_po` WRITE;
/*!40000 ALTER TABLE `order_list_po` DISABLE KEYS */;
INSERT INTO `order_list_po` (`id`, `order_list_id`, `order_list_detail_id`, `nomor_po`, `supplier_name`, `qty_po`, `tanggal_po`, `created_at`, `updated_at`) VALUES (1,1,1,'0001/PO-HO/25','CV. MITRA SEJAHTERA',10,'2025-09-26','2025-09-25 23:28:04','2025-09-25 23:28:04'),(2,1,2,'0001/PO-HO/25','CV. MITRA SEJAHTERA',15,'2025-09-26','2025-09-25 23:28:04','2025-09-25 23:28:04'),(3,1,3,'0001/PO-HO/25','CV. MITRA SEJAHTERA',10,'2025-09-26','2025-09-25 23:28:04','2025-09-25 23:28:04'),(4,2,4,'0002/PO-HO/25','PT. SINAR ABADI',5,'2025-09-26','2025-09-26 02:03:16','2025-09-26 02:03:16'),(5,2,4,'0002/PO-HO/25','PT. SINAR ABADI',5,'2025-09-26','2025-09-26 02:03:16','2025-09-26 02:03:16');
/*!40000 ALTER TABLE `order_list_po` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_list_revision_history`
--

DROP TABLE IF EXISTS `order_list_revision_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_list_revision_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint unsigned NOT NULL,
  `revision_number` int unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty_requested_before` int NOT NULL,
  `qty_requested_after` int NOT NULL,
  `revision_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revised_by` bigint unsigned NOT NULL,
  `revised_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_revision_history_sparepart_id_foreign` (`sparepart_id`),
  KEY `order_list_revision_history_revised_by_foreign` (`revised_by`),
  KEY `ol_revision_history_idx` (`order_list_id`,`revision_number`),
  CONSTRAINT `order_list_revision_history_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_revision_history_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `order_list_revision_history_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_revision_history`
--

LOCK TABLES `order_list_revision_history` WRITE;
/*!40000 ALTER TABLE `order_list_revision_history` DISABLE KEYS */;
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (1,1,1,53,'SPR-001','OIL FILTER',NULL,5,5,'Manual test revision 1',1,'2025-09-13 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(2,1,2,53,'SPR-001','OIL FILTER',NULL,5,5,'Manual test revision 2',1,'2025-09-14 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(3,1,3,53,'SPR-001','OIL FILTER',NULL,5,5,'Manual test revision 3',1,'2025-09-15 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(4,1,1,54,'SPR-002','AIR FILTER',NULL,4,4,'Manual test revision 1',1,'2025-09-13 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(5,1,2,54,'SPR-002','AIR FILTER',NULL,4,4,'Manual test revision 2',1,'2025-09-14 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(6,1,3,54,'SPR-002','AIR FILTER',NULL,4,4,'Manual test revision 3',1,'2025-09-15 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(7,1,1,55,'SPR-003','FUEL FILTER',NULL,3,3,'Manual test revision 1',1,'2025-09-13 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(8,1,2,55,'SPR-003','FUEL FILTER',NULL,3,3,'Manual test revision 2',1,'2025-09-14 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(9,1,3,55,'SPR-003','FUEL FILTER',NULL,3,3,'Manual test revision 3',1,'2025-09-15 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(10,1,1,56,'SPR-004','HYDRAULIC OIL',NULL,2,2,'Manual test revision 1',1,'2025-09-13 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(11,1,2,56,'SPR-004','HYDRAULIC OIL',NULL,2,2,'Manual test revision 2',1,'2025-09-14 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(12,1,3,56,'SPR-004','HYDRAULIC OIL',NULL,2,2,'Manual test revision 3',1,'2025-09-15 22:50:38','2025-09-15 22:50:38','2025-09-15 22:50:38'),(13,6,1,60,'SPR-008','BELT TIMING',NULL,21,21,'sala qty',27,'2025-09-18 23:48:28','2025-09-18 23:48:28','2025-09-18 23:48:28');
/*!40000 ALTER TABLE `order_list_revision_history` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_work_order`
--

LOCK TABLES `order_list_work_order` WRITE;
/*!40000 ALTER TABLE `order_list_work_order` DISABLE KEYS */;
INSERT INTO `order_list_work_order` (`id`, `order_list_id`, `permohonan_barang_id`, `created_at`, `updated_at`) VALUES (1,1,3,NULL,NULL),(2,2,4,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_groups`
--

LOCK TABLES `permission_groups` WRITE;
/*!40000 ALTER TABLE `permission_groups` DISABLE KEYS */;
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (1,'dashboard','Dashboard','Dashboard dan laporan utama sistem','home',1,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(2,'user_management','Manajemen User','Pengelolaan user, role, dan permission','users',2,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(3,'operations','Operasi','Work Order, Order List, dan Purchase Order','clipboard',3,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(4,'inventory','Inventory','Pengelolaan inventory dan sparepart','package',4,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(5,'master_data','Master Data','Data master sistem (lokasi, unit, supplier, dll)','database',5,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(6,'system','Sistem','Pengaturan sistem dan aktivitas','settings',6,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(7,'legacy','Legacy','Permission lama yang belum dikelompokkan','archive',99,'2025-06-28 16:17:11','2025-06-28 16:17:11'),(8,'report','Report','Pengaturan report sistem','book',7,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=197 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (1,'view_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(2,'create_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(3,'edit_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(4,'delete_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(5,'view_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(6,'create_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(7,'edit_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(8,'delete_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(9,'view_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(10,'create_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(11,'edit_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(12,'delete_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(13,'view_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(14,'create_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(15,'edit_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(16,'delete_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(17,'view_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(18,'create_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(19,'edit_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(20,'delete_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(22,'manage_configs','web',6,'2025-06-10 15:41:02','2025-07-06 12:12:05'),(23,'view_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(24,'create_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(25,'edit_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(26,'delete_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(27,'view_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(28,'create_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(29,'edit_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(30,'delete_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(31,'view_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(32,'create_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(33,'edit_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(34,'delete_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(35,'view_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(36,'create_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(37,'edit_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(38,'delete_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(39,'view_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(40,'create_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(41,'edit_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(42,'delete_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(43,'view_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(44,'create_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(45,'edit_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(46,'delete_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(47,'view_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(48,'create_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(49,'edit_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(50,'delete_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(51,'view_dashboard','web',1,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(52,'view_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(53,'edit_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(54,'view_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(55,'create_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(56,'edit_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(57,'delete_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(58,'view_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(59,'create_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(60,'edit_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(61,'delete_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(66,'view_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(67,'create_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(68,'edit_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(69,'delete_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(74,'view_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(75,'create_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(76,'edit_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(77,'delete_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(78,'view_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(79,'create_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(80,'edit_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(81,'delete_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(82,'view_activities','web',6,'2025-06-13 01:05:47','2025-07-06 12:12:05'),(83,'view_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(84,'create_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(85,'edit_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(86,'delete_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(87,'view_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(88,'create_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(89,'edit_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(90,'delete_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(91,'acknowledge_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(92,'approve_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(93,'view_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(94,'create_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(95,'edit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(96,'delete_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(97,'submit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(98,'cancel_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(99,'close_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(100,'add_po_info_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(101,'purchase-order-list','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(102,'purchase-order-create','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(103,'purchase-order-edit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(104,'purchase-order-delete','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(105,'purchase-order-approve','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(106,'purchase-order-submit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(107,'purchase-order-process','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(108,'purchase-order-close','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(109,'purchase-order-cancel','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(111,'submit_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(112,'close_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(113,'cancel_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(114,'reject_work_order','web',3,'2025-06-28 16:27:59','2025-06-28 16:27:59'),(115,'view_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(116,'create_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(117,'edit_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(118,'delete_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(119,'create_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(120,'view_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(121,'edit_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(122,'acknowledge_order_list','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(123,'acknowledge_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(124,'approve_order_list','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(125,'approve_purchase_order','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(126,'view_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(127,'create_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(128,'edit_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(129,'delete_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(130,'view_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(131,'create_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(132,'edit_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(133,'delete_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(134,'view_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(135,'create_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(136,'edit_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(137,'delete_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(138,'view_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(139,'create_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(140,'edit_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(141,'delete_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(142,'view_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(143,'create_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(144,'edit_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(145,'delete_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(146,'purchase-order-acknowledge','web',3,'2025-07-11 21:05:54','2025-07-11 21:05:54'),(147,'delivery-order-list','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(148,'delivery-order-create','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(149,'delivery-order-edit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(150,'delivery-order-delete','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(151,'delivery-order-submit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(152,'delivery-order-acknowledge','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(153,'delivery-order-approve','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(154,'delivery-order-process','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(155,'goods-receipt-list','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(156,'goods-receipt-create','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(157,'goods-receipt-edit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(158,'goods-receipt-delete','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(159,'goods-receipt-submit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(160,'goods-receipt-acknowledge','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(161,'goods-receipt-approve','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(162,'goods-receipt-process','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(171,'purchase-invoice-list','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(172,'purchase-invoice-create','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(173,'purchase-invoice-edit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(174,'purchase-invoice-delete','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(175,'purchase-invoice-submit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(176,'purchase-invoice-acknowledge','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(177,'purchase-invoice-approve','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(178,'purchase-invoice-pay','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(179,'view_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(180,'create_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(181,'edit_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(182,'delete_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(183,'approve_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(184,'submit_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(185,'process_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(186,'view_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(187,'create_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(188,'edit_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(189,'delete_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(190,'approve_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(191,'view_reports','web',8,'2025-08-18 18:30:09','2025-08-18 18:30:09'),(192,'export_reports','web',8,'2025-08-18 18:30:09','2025-08-18 18:30:09'),(193,'view_mutasi_pembelian','web',8,'2025-08-21 20:04:55','2025-08-21 20:04:55'),(194,'export_mutasi_pembelian','web',8,'2025-08-21 20:04:55','2025-08-21 20:04:55'),(195,'view_rekap_supplier','web',8,'2025-08-21 21:33:30','2025-08-21 21:33:30'),(196,'view_detail_supplier','web',8,'2025-08-21 21:33:30','2025-08-21 21:33:30');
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
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_permohonan` (`nomor_permohonan`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  KEY `permohonan_barang_lokasi_id_foreign` (`lokasi_id`),
  KEY `permohonan_barang_requested_by_user_id_foreign` (`requested_by_user_id`),
  KEY `permohonan_barang_acknowledged_by_user_id_foreign` (`acknowledged_by_user_id`),
  KEY `permohonan_barang_approved_by_user_id_foreign` (`approved_by_user_id`),
  KEY `permohonan_barang_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `permohonan_barang_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `permohonan_barang_acknowledged_by_user_id_foreign` FOREIGN KEY (`acknowledged_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_approved_by_user_id_foreign` FOREIGN KEY (`approved_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_ibfk_3` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_requested_by_user_id_foreign` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang`
--

LOCK TABLES `permohonan_barang` WRITE;
/*!40000 ALTER TABLE `permohonan_barang` DISABLE KEYS */;
INSERT INTO `permohonan_barang` (`id`, `lokasi_id`, `tanggal_periode`, `keperluan`, `priority`, `nomor_permohonan`, `requested_by`, `requested_by_user_id`, `requested_at`, `acknowledged_by`, `acknowledged_by_user_id`, `acknowledged_at`, `approved_by`, `approved_by_user_id`, `approved_at`, `closed_by`, `closed_at`, `status`, `unit_code`, `cancelled_reason`, `rejection_reason`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (2,NULL,'2025-09-26','Test','normal','TEST-001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'draft','TEST',NULL,NULL,1,NULL,NULL,'2025-09-25 23:22:52','2025-09-25 23:22:52',NULL,'2025-09-25 23:22:52','2025-09-25 23:22:52','synced','$2y$10$EJVpvRZlU9sG/gmmUSIJa.jNRv4DB4wR9ZfuJxbsED0ukmcvAh54m',0),(3,19,'2025-09-26','Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)','normal','0001/WO-CAB/25','Sari Dewi',27,'2025-09-25 23:24:02','Sari Dewi',27,'2025-09-25 23:24:47','Sari Dewi',27,'2025-09-25 23:24:51',NULL,NULL,'approved','EXCA-001',NULL,NULL,27,27,NULL,'2025-09-25 23:24:02','2025-09-25 23:24:51',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:51','pending','$2y$10$R21mcVj48.yXJWLciyU8o.bpjGY6XLI8lZ85HWICZNGYzAmhKPNyK',0),(4,19,'2025-09-26','Permintaan barang untuk unit EXCAVATOR KOMATSU PC300 (EXCA-002)','normal','0002/WO-CAB/25','Sari Dewi',27,'2025-09-25 23:24:23','Sari Dewi',27,'2025-09-25 23:24:32','Sari Dewi',27,'2025-09-25 23:24:36',NULL,NULL,'approved','EXCA-002',NULL,NULL,27,27,NULL,'2025-09-25 23:24:24','2025-09-25 23:24:36',NULL,'2025-09-25 23:24:23','2025-09-25 23:24:36','pending','$2y$10$rUy05kNJ6Ruo4b7dNXgqKeWZVSDlF2bJnlROacTgX5HSmuq3mNNwu',0);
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `permohonan_barang_detail_permohonan_id_foreign` (`permohonan_id`),
  KEY `permohonan_barang_detail_sparepart_id_foreign` (`sparepart_id`),
  KEY `permohonan_barang_detail_created_by_foreign` (`created_by`),
  KEY `permohonan_barang_detail_updated_by_foreign` (`updated_by`),
  KEY `permohonan_barang_detail_deleted_by_foreign` (`deleted_by`),
  KEY `permohonan_barang_detail_satuan_id_foreign` (`satuan_id`),
  KEY `permohonan_barang_detail_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `permohonan_barang_detail_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `permohonan_barang_detail_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `permohonan_barang_detail_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permohonan_barang_detail_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang_detail`
--

LOCK TABLES `permohonan_barang_detail` WRITE;
/*!40000 ALTER TABLE `permohonan_barang_detail` DISABLE KEYS */;
INSERT INTO `permohonan_barang_detail` (`id`, `permohonan_id`, `no_item`, `sparepart_id`, `satuan_id`, `nomor_part`, `nama_part`, `nama_merek`, `sisa_barang`, `jumlah_permintaan`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (4,3,2,53,12,'SPR-001','OIL FILTER','-',0,10,NULL,27,NULL,NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02','synced','$2y$10$Wr2yhDOKEJ.afyRw6ihFoOMCbZO6cz9XD0flaX/Haowkp/CXaohZK',0),(5,3,3,54,12,'SPR-002','AIR FILTER','-',0,15,NULL,27,NULL,NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02','synced','$2y$10$uKnkF56SErtcf/pSAf7MBuoXKo.QSUt3vjkkIfgXbHMDdHOOILZxa',0),(6,3,4,55,12,'SPR-003','FUEL FILTER','-',0,10,NULL,27,NULL,NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02',NULL,'2025-09-25 23:24:02','2025-09-25 23:24:02','synced','$2y$10$lgmFS1Df9HXoWh0p/paefONQ.dppcWJUmy67xyKUrxE5F70BG5wn2',0),(7,4,2,56,12,'SPR-004','HYDRAULIC OIL','-',0,10,NULL,27,NULL,NULL,'2025-09-25 23:24:24','2025-09-25 23:24:24',NULL,'2025-09-25 23:24:24','2025-09-25 23:24:24','synced','$2y$10$NBuJux04t90kILpdkdpG/O2BlBfICUN8jcBEVGuyxw9bYpb0PNdie',0);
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_invoice_details`
--

LOCK TABLES `purchase_invoice_details` WRITE;
/*!40000 ALTER TABLE `purchase_invoice_details` DISABLE KEYS */;
INSERT INTO `purchase_invoice_details` (`id`, `purchase_invoice_id`, `purchase_order_detail_id`, `delivery_order_detail_id`, `goods_receipt_detail_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `satuan_id`, `qty_invoiced`, `qty_received`, `unit_price`, `discount_amount`, `discount_percentage`, `tax_amount`, `tax_percentage`, `subtotal`, `total_price`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (4,2,3,NULL,NULL,55,'SPR-003','FUEL FILTER','CATERPILLAR',11,10,10,250000.00,0.00,0.00,0.00,0.00,2500000.00,2500000.00,NULL,24,NULL,'2025-09-25 23:48:05','2025-09-25 23:48:05'),(5,1,1,NULL,NULL,53,'SPR-001','OIL FILTER','CATERPILLAR',11,10,10,1000000.00,0.00,0.00,0.00,0.00,10000000.00,10000000.00,NULL,24,NULL,'2025-09-26 00:07:29','2025-09-26 00:07:29'),(6,1,2,NULL,NULL,54,'SPR-002','AIR FILTER','CATERPILLAR',11,5,5,1000000.00,0.00,0.00,0.00,0.00,5000000.00,5000000.00,NULL,24,NULL,'2025-09-26 00:07:29','2025-09-26 00:07:29');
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
  `nomor_invoice_supplier` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `revisi_no` int unsigned NOT NULL DEFAULT '0',
  `original_pi_id` bigint unsigned DEFAULT NULL,
  `revised_by` bigint unsigned DEFAULT NULL,
  `revised_at` timestamp NULL DEFAULT NULL,
  `revision_reason` text COLLATE utf8mb4_unicode_ci,
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `ppn_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `ppn_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `pph23_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `pph23_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal_after_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `biaya_tambahan_total` decimal(15,2) NOT NULL DEFAULT '0.00',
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
  KEY `purchase_invoices_original_pi_id_foreign` (`original_pi_id`),
  KEY `purchase_invoices_revised_by_foreign` (`revised_by`),
  CONSTRAINT `purchase_invoices_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_original_pi_id_foreign` FOREIGN KEY (`original_pi_id`) REFERENCES `purchase_invoices` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_invoices_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_invoices_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_invoices`
--

LOCK TABLES `purchase_invoices` WRITE;
/*!40000 ALTER TABLE `purchase_invoices` DISABLE KEYS */;
INSERT INTO `purchase_invoices` (`id`, `nomor_invoice`, `nomor_invoice_supplier`, `purchase_order_id`, `delivery_order_id`, `goods_receipt_id`, `supplier_id`, `supplier_name`, `supplier_address`, `supplier_phone`, `supplier_email`, `tanggal_invoice`, `tanggal_jatuh_tempo`, `tanggal_pembayaran`, `status`, `revisi_no`, `original_pi_id`, `revised_by`, `revised_at`, `revision_reason`, `priority`, `keterangan`, `remarks`, `rejection_reason`, `subtotal`, `discount_amount`, `discount_percentage`, `tax_amount`, `tax_percentage`, `ppn_percentage`, `ppn_amount`, `pph23_percentage`, `pph23_amount`, `subtotal_after_discount`, `biaya_tambahan_total`, `total_amount`, `paid_amount`, `remaining_amount`, `currency`, `payment_method`, `payment_reference`, `lokasi_id`, `sending_lokasi_id`, `receiving_lokasi_id`, `created_by`, `updated_by`, `deleted_by`, `approved_by`, `approved_at`, `acknowledged_by`, `acknowledged_at`, `rejected_by`, `rejected_at`, `paid_by`, `paid_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,'0001/INV-HO/IX/25',NULL,1,NULL,NULL,10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','021-555-0202','contact@mitrasejahtera.co.id','2025-09-26','2025-09-26',NULL,'submitted',4,1,24,'2025-09-26 00:07:29','PI updated via edit form','normal',NULL,NULL,NULL,15000000.00,0.00,0.00,0.00,0.00,10.00,1500000.00,5.00,750000.00,15000000.00,250000.00,17500000.00,0.00,17500000.00,'IDR',NULL,NULL,18,18,18,24,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-09-25 23:44:59','2025-09-26 00:07:29',NULL),(2,'0002/INV-HO/IX/25',NULL,1,NULL,NULL,10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','021-555-0202','contact@mitrasejahtera.co.id','2025-09-26','2025-09-26',NULL,'approved',0,NULL,NULL,NULL,NULL,'normal',NULL,NULL,NULL,2500000.00,0.00,0.00,0.00,0.00,10.00,250000.00,5.00,125000.00,2500000.00,250000.00,3125000.00,0.00,3125000.00,'IDR',NULL,NULL,18,18,18,24,24,NULL,24,'2025-09-25 23:50:00',24,'2025-09-25 23:49:54',NULL,NULL,NULL,NULL,'2025-09-25 23:48:05','2025-09-25 23:50:00',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_biaya_tambahan`
--

LOCK TABLES `purchase_order_biaya_tambahan` WRITE;
/*!40000 ALTER TABLE `purchase_order_biaya_tambahan` DISABLE KEYS */;
INSERT INTO `purchase_order_biaya_tambahan` (`id`, `purchase_order_id`, `master_biaya_tambahan_id`, `nama_biaya`, `nominal`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (1,1,8,'ONGKOS KIRIM',250000.00,NULL,24,NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04',NULL),(2,2,10,'ASURANSI',10000.00,NULL,24,NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16',NULL);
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
  `kode_merek` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_satuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_satuan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty_requested` int NOT NULL,
  `qty_ordered` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_revision` tinyint(1) NOT NULL DEFAULT '0',
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT '0',
  `manual_nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `deleted_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `purchase_order_details_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `purchase_order_details_created_by_foreign` (`created_by`),
  KEY `purchase_order_details_updated_by_foreign` (`updated_by`),
  KEY `purchase_order_details_deleted_by_foreign` (`deleted_by`),
  KEY `purchase_order_details_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `purchase_order_details_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `purchase_order_details_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_details_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_details_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_details`
--

LOCK TABLES `purchase_order_details` WRITE;
/*!40000 ALTER TABLE `purchase_order_details` DISABLE KEYS */;
INSERT INTO `purchase_order_details` (`id`, `purchase_order_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `kode_merek`, `nama_satuan`, `kode_satuan`, `qty_requested`, `qty_ordered`, `unit_price`, `total_price`, `keterangan`, `is_revision`, `is_non_inventory`, `manual_nomor_part`, `manual_nama_part`, `manual_nama_merek`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,1,53,'SPR-001','OIL FILTER','CATERPILLAR','CAT','BOX','BOX',10,10,1000000.00,10000000.00,NULL,0,0,NULL,NULL,NULL,24,NULL,NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03','synced','$2y$10$ONaKXtsSq/8jgQB0Nc9sRuIjT045Vtgf5ujLfgr0iYUmzPKHiHX0q',0),(2,1,54,'SPR-002','AIR FILTER','CATERPILLAR','CAT','BOX','BOX',15,15,1000000.00,15000000.00,NULL,0,0,NULL,NULL,NULL,24,NULL,NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:03','synced','$2y$10$IBsO/zuY9kiwk0NJHS8Y..DE2CCYw/sHsKxysssJQRcrOD2AjBsfa',0),(3,1,55,'SPR-003','FUEL FILTER','CATERPILLAR','CAT','BOX','BOX',10,10,250000.00,2500000.00,NULL,0,0,NULL,NULL,NULL,24,NULL,NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04',NULL,'2025-09-25 23:28:04','2025-09-25 23:28:04','synced','$2y$10$0CWMHHOt11aa3WRcBKUfTeql5n8Oj9GYHXwsPt2n31khz0fBvlZOm',0),(4,2,56,'SPR-004','HYDRAULIC OIL','CATERPILLAR','CAT','BOX','BOX',10,5,1000000.00,5000000.00,NULL,0,0,NULL,NULL,NULL,24,NULL,NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16','synced','$2y$10$4rc7lirjPFNunJNAroKSW.McsCNdgiDDmlktqSTOxQmkylZHfBAtG',0),(5,2,56,'SPR-004','HYDRAULIC OIL','CATERPILLAR','CAT','BOX','BOX',5,5,1000000.00,5000000.00,NULL,0,0,NULL,NULL,NULL,24,NULL,NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16',NULL,'2025-09-26 02:03:16','2025-09-26 02:03:16','synced','$2y$10$yZuo3uANZel3KAVIZaXFM.iev9YtkxgUC0rl6YIdO7HTJ6NKxjgja',0);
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
INSERT INTO `purchase_order_order_list` (`id`, `purchase_order_id`, `order_list_id`, `created_at`, `updated_at`) VALUES (1,1,1,NULL,NULL),(2,2,2,NULL,NULL);
/*!40000 ALTER TABLE `purchase_order_order_list` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_order_revision_history`
--

DROP TABLE IF EXISTS `purchase_order_revision_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_order_revision_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint unsigned NOT NULL,
  `revisi_no` int unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `nomor_part` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty_requested` int NOT NULL,
  `qty_ordered_before` int NOT NULL,
  `qty_ordered_after` int NOT NULL,
  `unit_price_before` decimal(15,2) NOT NULL,
  `unit_price_after` decimal(15,2) NOT NULL,
  `total_price_before` decimal(15,2) NOT NULL,
  `total_price_after` decimal(15,2) NOT NULL,
  `revision_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revised_by` bigint unsigned NOT NULL,
  `revised_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_revision_history_sparepart_id_foreign` (`sparepart_id`),
  KEY `purchase_order_revision_history_revised_by_foreign` (`revised_by`),
  KEY `po_revision_history_idx` (`purchase_order_id`,`revisi_no`),
  CONSTRAINT `purchase_order_revision_history_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_revision_history_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_order_revision_history_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_revision_history`
--

LOCK TABLES `purchase_order_revision_history` WRITE;
/*!40000 ALTER TABLE `purchase_order_revision_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_order_revision_history` ENABLE KEYS */;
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
  `revisi_no` int unsigned NOT NULL DEFAULT '0',
  `revisi_form` int NOT NULL DEFAULT '1',
  `revision_number` int unsigned NOT NULL DEFAULT '0',
  `original_po_id` bigint unsigned DEFAULT NULL,
  `revised_by` bigint unsigned DEFAULT NULL,
  `revised_at` timestamp NULL DEFAULT NULL,
  `revision_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `priority` enum('low','normal','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `keterangan` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
  `calculated_pph23_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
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
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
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
  KEY `purchase_orders_original_po_id_foreign` (`original_po_id`),
  KEY `purchase_orders_revised_by_foreign` (`revised_by`),
  KEY `purchase_orders_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `purchase_orders_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `purchase_orders_acknowledged_by_foreign` FOREIGN KEY (`acknowledged_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_delivery_location_id_foreign` FOREIGN KEY (`delivery_location_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_original_po_id_foreign` FOREIGN KEY (`original_po_id`) REFERENCES `purchase_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `purchase_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_orders`
--

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
INSERT INTO `purchase_orders` (`id`, `lokasi_id`, `delivery_location_id`, `nomor_po`, `supplier_id`, `jenis_barang_id`, `is_manual_input`, `supplier_name`, `supplier_address`, `supplier_phone`, `supplier_email`, `tanggal_po`, `tanggal_dibutuhkan`, `status`, `revisi_no`, `revisi_form`, `revision_number`, `original_po_id`, `revised_by`, `revised_at`, `revision_reason`, `priority`, `keterangan`, `remarks`, `payment_remarks`, `attendance`, `ppn_percentage`, `pph23_percentage`, `discount_percentage`, `discount_amount`, `calculated_subtotal`, `calculated_discount_total`, `calculated_subtotal_after_discount`, `calculated_ppn_amount`, `calculated_pph23_amount`, `calculated_grand_total`, `rejection_reason`, `total_amount`, `currency`, `created_by`, `updated_by`, `deleted_by`, `approved_by`, `approved_at`, `acknowledged_by`, `acknowledged_at`, `rejected_by`, `rejected_at`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,18,18,'0001/PO-HO/25',10,12,0,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','021-555-0202','contact@mitrasejahtera.co.id','2025-09-26','2025-10-03','processed',0,1,0,NULL,NULL,NULL,NULL,'normal',NULL,NULL,NULL,'Johan',10.00,5.00,0.00,0.00,27500000.00,0.00,27500000.00,2750000.00,1375000.00,30250000.00,NULL,30250000.00,'IDR',24,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-09-25 23:28:03','2025-09-25 23:28:29',NULL,'2025-09-25 23:28:03','2025-09-25 23:28:28','pending','$2y$10$gkNqgl98YzE.86eyKjxZcedE0xvgokztRl93KYrOoJYUGN4nYqdCq',0),(2,18,18,'0002/PO-HO/25',11,12,0,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-09-26','2025-10-03','processed',0,1,0,NULL,NULL,NULL,NULL,'normal',NULL,NULL,NULL,'Johan',5.00,0.00,0.00,0.00,10000000.00,0.00,10000000.00,500000.00,0.00,10500000.00,NULL,10500000.00,'IDR',24,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-09-26 02:03:16','2025-09-26 02:10:23',NULL,'2025-09-26 02:03:16','2025-09-26 02:10:23','pending','$2y$10$TM.B2Xrl1bbOlGrB0Vhw6OAFgFVaTisHNQFCEQM8DhBVoo7K6ve26',0);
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
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(66,1),(67,1),(68,1),(69,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(98,1),(99,1),(100,1),(101,1),(102,1),(103,1),(104,1),(105,1),(106,1),(107,1),(108,1),(109,1),(115,1),(116,1),(117,1),(118,1),(126,1),(127,1),(128,1),(129,1),(130,1),(131,1),(132,1),(133,1),(134,1),(135,1),(136,1),(137,1),(138,1),(139,1),(140,1),(141,1),(142,1),(143,1),(144,1),(145,1),(147,1),(148,1),(149,1),(150,1),(151,1),(152,1),(153,1),(154,1),(155,1),(156,1),(157,1),(158,1),(159,1),(160,1),(161,1),(162,1),(171,1),(172,1),(173,1),(174,1),(175,1),(176,1),(177,1),(178,1),(186,1),(187,1),(188,1),(189,1),(190,1),(191,1),(192,1),(193,1),(194,1),(195,1),(196,1),(22,12),(23,12),(24,12),(25,12),(26,12),(27,12),(28,12),(29,12),(30,12),(31,12),(32,12),(33,12),(34,12),(35,12),(36,12),(37,12),(38,12),(39,12),(40,12),(41,12),(42,12),(43,12),(44,12),(45,12),(46,12),(47,12),(48,12),(49,12),(50,12),(51,12),(58,12),(59,12),(60,12),(61,12),(66,12),(67,12),(68,12),(69,12),(74,12),(75,12),(76,12),(77,12),(78,12),(79,12),(80,12),(81,12),(82,12),(83,12),(84,12),(85,12),(86,12),(101,12),(102,12),(103,12),(104,12),(105,12),(106,12),(107,12),(108,12),(109,12),(119,12),(120,12),(121,12),(123,12),(125,12),(126,12),(127,12),(128,12),(129,12),(142,12),(143,12),(144,12),(145,12),(146,12),(147,12),(148,12),(149,12),(150,12),(151,12),(152,12),(153,12),(154,12),(155,12),(156,12),(157,12),(158,12),(159,12),(160,12),(161,12),(162,12),(171,12),(172,12),(173,12),(174,12),(175,12),(176,12),(177,12),(178,12),(23,13),(27,13),(31,13),(35,13),(39,13),(43,13),(47,13),(51,13),(58,13),(74,13),(78,13),(82,13),(87,13),(88,13),(89,13),(90,13),(91,13),(92,13),(93,13),(94,13),(95,13),(96,13),(98,13),(99,13),(100,13),(111,13),(112,13),(113,13),(115,13),(116,13),(117,13),(118,13),(138,13),(139,13),(140,13),(141,13),(147,13),(148,13),(149,13),(150,13),(151,13),(152,13),(153,13),(154,13),(155,13),(156,13),(157,13),(158,13),(159,13),(160,13),(161,13),(162,13),(186,13),(187,13),(188,13),(191,13),(193,13);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_locations`
--

DROP TABLE IF EXISTS `role_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `location_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_locations_role_id_location_id_unique` (`role_id`,`location_id`),
  KEY `role_locations_location_id_foreign` (`location_id`),
  CONSTRAINT `role_locations_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_locations_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_locations`
--

LOCK TABLES `role_locations` WRITE;
/*!40000 ALTER TABLE `role_locations` DISABLE KEYS */;
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (7,1,18,NULL,NULL),(8,1,19,NULL,NULL),(11,12,18,NULL,NULL),(12,12,19,NULL,NULL),(13,12,20,NULL,NULL),(14,13,20,NULL,NULL),(15,13,19,NULL,NULL);
/*!40000 ALTER TABLE `role_locations` ENABLE KEYS */;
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
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
INSERT INTO `roles` (`id`, `name`, `guard_name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (1,'super-admin','web','Super Administrator','Full access to all features and locations','2025-06-10 08:16:26','2025-08-10 03:12:32'),(12,'ho','web','Head Office','Access to Head Office location only','2025-07-28 15:40:51','2025-08-10 03:13:13'),(13,'site','web','Site','Access to Site location only','2025-07-28 15:41:31','2025-08-10 03:13:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sparepart_interchanges`
--

LOCK TABLES `sparepart_interchanges` WRITE;
/*!40000 ALTER TABLE `sparepart_interchanges` DISABLE KEYS */;
INSERT INTO `sparepart_interchanges` (`id`, `sparepart_id`, `interchange_id`, `created_at`, `updated_at`) VALUES (1,53,54,NULL,NULL),(2,53,55,NULL,NULL);
/*!40000 ALTER TABLE `sparepart_interchanges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_opname_details`
--

DROP TABLE IF EXISTS `stock_opname_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_opname_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_opname_id` bigint unsigned NOT NULL,
  `sparepart_id` bigint unsigned NOT NULL,
  `inventory_id` bigint unsigned NOT NULL,
  `system_quantity` decimal(10,2) NOT NULL DEFAULT '0.00',
  `physical_quantity` decimal(10,2) NOT NULL DEFAULT '0.00',
  `variance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `adjusted_quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','counted','adjusted','verified') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `counted_by` bigint unsigned DEFAULT NULL,
  `counted_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `stock_opname_details_stock_opname_id_foreign` (`stock_opname_id`),
  KEY `stock_opname_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `stock_opname_details_inventory_id_foreign` (`inventory_id`),
  KEY `stock_opname_details_counted_by_foreign` (`counted_by`),
  KEY `stock_opname_details_verified_by_foreign` (`verified_by`),
  KEY `stock_opname_details_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `stock_opname_details_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `stock_opname_details_counted_by_foreign` FOREIGN KEY (`counted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_opname_details_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_opname_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_opname_details_stock_opname_id_foreign` FOREIGN KEY (`stock_opname_id`) REFERENCES `stock_opnames` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_opname_details_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_opname_details`
--

LOCK TABLES `stock_opname_details` WRITE;
/*!40000 ALTER TABLE `stock_opname_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_opname_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_opnames`
--

DROP TABLE IF EXISTS `stock_opnames`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_opnames` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_opname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tanggal_opname` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('draft','in_progress','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `type` enum('monthly','quarterly','yearly','special') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `lokasi_id` bigint unsigned NOT NULL,
  `jenis_barang_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_opnames_nomor_opname_unique` (`nomor_opname`),
  KEY `stock_opnames_lokasi_id_foreign` (`lokasi_id`),
  KEY `stock_opnames_created_by_foreign` (`created_by`),
  KEY `stock_opnames_approved_by_foreign` (`approved_by`),
  KEY `stock_opnames_jenis_barang_id_foreign` (`jenis_barang_id`),
  KEY `stock_opnames_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `stock_opnames_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `stock_opnames_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_opnames_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_opnames_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_opnames_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_opnames`
--

LOCK TABLES `stock_opnames` WRITE;
/*!40000 ALTER TABLE `stock_opnames` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_opnames` ENABLE KEYS */;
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
  `satuan_id` bigint unsigned DEFAULT NULL,
  `qty` int NOT NULL,
  `is_interchange` tinyint(1) NOT NULL DEFAULT '0',
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_out_items_stock_out_id_foreign` (`stock_out_id`),
  KEY `stock_out_items_sparepart_id_foreign` (`sparepart_id`),
  KEY `stock_out_items_satuan_id_foreign` (`satuan_id`),
  CONSTRAINT `stock_out_items_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_out_items_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_out_items_stock_out_id_foreign` FOREIGN KEY (`stock_out_id`) REFERENCES `stock_outs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_out_items`
--

LOCK TABLES `stock_out_items` WRITE;
/*!40000 ALTER TABLE `stock_out_items` DISABLE KEYS */;
INSERT INTO `stock_out_items` (`id`, `stock_out_id`, `sparepart_id`, `satuan_id`, `qty`, `is_interchange`, `keterangan`, `created_at`, `updated_at`) VALUES (1,1,54,12,5,0,NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(2,1,55,12,5,0,NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17'),(3,1,53,12,5,0,NULL,'2025-09-26 02:13:17','2025-09-26 02:13:17');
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
  `nomor_barang_keluar` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kelompok_id` bigint unsigned DEFAULT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_outs_nomor_transaksi_unique` (`nomor_transaksi`),
  UNIQUE KEY `stock_outs_nomor_barang_keluar_unique` (`nomor_barang_keluar`),
  KEY `stock_outs_kelompok_id_foreign` (`kelompok_id`),
  KEY `stock_outs_created_by_foreign` (`created_by`),
  KEY `stock_outs_lokasi_id_foreign` (`lokasi_id`),
  KEY `stock_outs_unit_id_foreign` (`unit_id`),
  CONSTRAINT `stock_outs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_outs_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `item_groups` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_outs_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stock_outs_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `master_unit` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_outs`
--

LOCK TABLES `stock_outs` WRITE;
/*!40000 ALTER TABLE `stock_outs` DISABLE KEYS */;
INSERT INTO `stock_outs` (`id`, `nomor_transaksi`, `nomor_barang_keluar`, `tanggal`, `kelompok_id`, `unit_id`, `lokasi_id`, `keterangan`, `status`, `created_by`, `created_at`, `updated_at`) VALUES (1,'SO-20250926091317','0001/GI-CAB/25','2025-09-26',NULL,14,19,NULL,'approved',27,'2025-09-26 02:13:17','2025-09-26 02:13:17');
/*!40000 ALTER TABLE `stock_outs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sync_configurations`
--

DROP TABLE IF EXISTS `sync_configurations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sync_configurations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` enum('string','integer','boolean','json') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `is_encrypted` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sync_configurations_key_unique` (`key`),
  KEY `sync_configurations_key_index` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sync_configurations`
--

LOCK TABLES `sync_configurations` WRITE;
/*!40000 ALTER TABLE `sync_configurations` DISABLE KEYS */;
/*!40000 ALTER TABLE `sync_configurations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sync_logs`
--

DROP TABLE IF EXISTS `sync_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sync_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sync_type` enum('master_data','transaction','inventory') COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `action` enum('create','update','delete','sync') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','success','failed','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sync_direction` enum('ho_to_site','site_to_ho','bidirectional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_payload` json NOT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `sync_timestamp` timestamp NULL DEFAULT NULL,
  `site_id` bigint unsigned DEFAULT NULL,
  `ho_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sync_logs_sync_type_status_index` (`sync_type`,`status`),
  KEY `sync_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `sync_logs_sync_direction_status_index` (`sync_direction`,`status`),
  KEY `sync_logs_sync_timestamp_index` (`sync_timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sync_logs`
--

LOCK TABLES `sync_logs` WRITE;
/*!40000 ALTER TABLE `sync_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `sync_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sync_statistics`
--

DROP TABLE IF EXISTS `sync_statistics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sync_statistics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sync_type` enum('master_data','transaction','inventory') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sync_direction` enum('ho_to_site','site_to_ho','bidirectional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `site_id` bigint unsigned DEFAULT NULL,
  `sync_date` date NOT NULL,
  `total_records` int NOT NULL DEFAULT '0',
  `successful_records` int NOT NULL DEFAULT '0',
  `failed_records` int NOT NULL DEFAULT '0',
  `conflict_records` int NOT NULL DEFAULT '0',
  `success_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `avg_duration_seconds` int NOT NULL DEFAULT '0',
  `max_duration_seconds` int NOT NULL DEFAULT '0',
  `min_duration_seconds` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sync_statistics_sync_type_sync_direction_index` (`sync_type`,`sync_direction`),
  KEY `sync_statistics_site_id_sync_date_index` (`site_id`,`sync_date`),
  KEY `sync_statistics_sync_date_index` (`sync_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sync_statistics`
--

LOCK TABLES `sync_statistics` WRITE;
/*!40000 ALTER TABLE `sync_statistics` DISABLE KEYS */;
/*!40000 ALTER TABLE `sync_statistics` ENABLE KEYS */;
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
  `signature` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `avatar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_id_lokasi_foreign` (`id_lokasi`),
  KEY `users_created_by_foreign` (`created_by`),
  KEY `users_updated_by_foreign` (`updated_by`),
  KEY `users_deleted_by_foreign` (`deleted_by`),
  KEY `users_jabatan_id_foreign` (`jabatan_id`),
  KEY `users_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `users_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_id_lokasi_foreign` FOREIGN KEY (`id_lokasi`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_jabatan_id_foreign` FOREIGN KEY (`jabatan_id`) REFERENCES `master_jabatan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1,'Super Admin','admin@admin.com',NULL,NULL,'2025-06-10 08:16:26','$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy','CEMKBQgfnrN6wnClQvHHJeWWw1vZTX3ae69g9a1SSsnKy6jsw6TAWAZQfTsr',NULL,NULL,NULL,'2025-06-10 08:16:26','2025-09-19 17:33:47','SPV',17,18,1,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(24,'Budi Santoso','budi.santoso@company.com',NULL,NULL,NULL,'$2y$10$BTmmpi4WCe.ElX6XRGK15eqoESbGwDb2sWoE48.jdgxGlfWEbd6Cy',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:36:41','Manager HO',12,18,1,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(25,'Ahmad Wijaya','ahmad.wijaya@company.com',NULL,NULL,NULL,'$2y$10$xv0lIYibWmVGZQ.JxSXi8uEh9hRrIauoDplifImCW9NwDXlwjkxYK',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:36:26','Staff PO',19,18,0,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(26,'Dewi Kartika','dewi.kartika@company.com',NULL,NULL,NULL,'$2y$10$0zFhyYoySt3qToYz0ofQTOFARhCO4hsSzOSHoKOO.Temh818rRmv6',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:35:39','Staff Inquiry',15,18,0,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(27,'Sari Dewi','sari.dewi@company.com',NULL,NULL,NULL,'$2y$10$BGoJaW8SxKTxw6TfmqEp4eZEJ2LwGZeFFtUfxml6Qek41.Rh462My',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:34:53','Supervisor Site',13,19,1,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(28,'Rudi Hermawan','rudi.hermawan@company.com',NULL,NULL,NULL,'$2y$10$wl3N/3GMOTdUQLpIquy9Du2tRYaHLbC6wVXUXPCej3hij1dTbs0V.',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:34:10','Staff WO',15,19,0,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(29,'Linda Sari','linda.sari@company.com',NULL,NULL,NULL,'$2y$10$cWss3wLooY7qO5RWMGPh9.wUhTeNsf28XjWicmMllz1jVYt/JbrsC',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-09-19 17:33:58','Staff OL',15,19,0,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0),(30,'Indra','indra@wms.com',NULL,NULL,NULL,'$2y$10$lIDEqy.7cIucOEIkXLYSAul4BdhHlRDYS4hLI7M1qGspagYdz61r6',NULL,NULL,NULL,NULL,'2025-09-03 19:07:06','2025-09-19 17:36:56',NULL,13,20,1,NULL,NULL,NULL,NULL,NULL,'synced',NULL,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'db_wms'
--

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

-- Dump completed on 2025-09-26  9:37:55
