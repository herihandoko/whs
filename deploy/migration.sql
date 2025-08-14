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
) ENGINE=InnoDB AUTO_INCREMENT=890 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` (`id`, `lokasi_id`, `log_name`, `description`, `subject_type`, `event`, `subject_id`, `causer_type`, `causer_id`, `properties`, `batch_uuid`, `created_at`, `updated_at`) VALUES (410,NULL,'default','created','App\\Models\\PermohonanBarang','created',8,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Keperluan Perbaikan Excavator di Cikarang\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-03T16:20:16.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-02T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-08-03 16:20:16','2025-08-03 16:20:16'),(411,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',18,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 16:20:16','2025-08-03 16:20:16'),(412,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',19,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 16:20:16','2025-08-03 16:20:16'),(413,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',20,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 8, \"jumlah_permintaan\": 8}}',NULL,'2025-08-03 16:20:16','2025-08-03 16:20:16'),(414,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',8,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-03T16:38:53.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-03 16:38:53','2025-08-03 16:38:53'),(415,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',8,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-03T16:39:06.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-03 16:39:06','2025-08-03 16:39:06'),(416,NULL,'default','created','App\\Models\\PermohonanBarang','created',9,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Untuk Perbaikan Jalan\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-03T16:43:18.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-02T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-08-03 16:43:18','2025-08-03 16:43:18'),(417,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',21,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": \"SAE 50\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sisa_barang\": 0, \"sparepart_id\": 56, \"permohonan_id\": 9, \"jumlah_permintaan\": 20}}',NULL,'2025-08-03 16:43:18','2025-08-03 16:43:18'),(418,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',9,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-03T17:07:29.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-03 17:07:29','2025-08-03 17:07:29'),(419,NULL,'default','created','App\\Models\\PermohonanBarang','created',10,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Order buat project cikarang\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-03T17:08:51.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-03T17:00:00.000000Z\", \"nomor_permohonan\": \"0003/WO-CAB/25\"}}',NULL,'2025-08-03 17:08:51','2025-08-03 17:08:51'),(420,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',22,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"WATER PUMP\", \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sisa_barang\": 0, \"sparepart_id\": 61, \"permohonan_id\": 10, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:08:51','2025-08-03 17:08:51'),(421,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',10,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-03T17:09:03.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-03 17:09:03','2025-08-03 17:09:03'),(422,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',10,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-03T17:09:07.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-03 17:09:07','2025-08-03 17:09:07'),(423,NULL,'default','created','App\\Models\\OrderList','created',8,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-23T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-03T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-03 17:11:20','2025-08-03 17:11:20'),(424,NULL,'default','created','App\\Models\\OrderListDetail','created',26,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:11:20','2025-08-03 17:11:20'),(425,NULL,'default','created','App\\Models\\OrderListDetail','created',27,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:11:20','2025-08-03 17:11:20'),(426,NULL,'default','created','App\\Models\\OrderListDetail','created',28,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 8, \"jumlah_permintaan\": 8}}',NULL,'2025-08-03 17:11:20','2025-08-03 17:11:20'),(427,NULL,'default','updated','App\\Models\\OrderList','updated',8,'App\\Models\\User',27,'{\"old\": {\"keterangan\": null}, \"attributes\": {\"keterangan\": \"Order ini buat project tangerang\"}}',NULL,'2025-08-03 17:13:38','2025-08-03 17:13:38'),(428,NULL,'default','created','App\\Models\\OrderListDetail','created',29,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:13:38','2025-08-03 17:13:38'),(429,NULL,'default','created','App\\Models\\OrderListDetail','created',30,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:13:38','2025-08-03 17:13:38'),(430,NULL,'default','created','App\\Models\\OrderListDetail','created',31,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 8, \"jumlah_permintaan\": 8}}',NULL,'2025-08-03 17:13:38','2025-08-03 17:13:38'),(431,NULL,'default','created','App\\Models\\OrderListDetail','created',32,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:23:04','2025-08-03 17:23:04'),(432,NULL,'default','created','App\\Models\\OrderListDetail','created',33,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 8, \"jumlah_permintaan\": 5}}',NULL,'2025-08-03 17:23:04','2025-08-03 17:23:04'),(433,NULL,'default','created','App\\Models\\OrderListDetail','created',34,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 8, \"jumlah_permintaan\": 8}}',NULL,'2025-08-03 17:23:04','2025-08-03 17:23:04'),(434,NULL,'default','updated','App\\Models\\OrderList','updated',8,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 17:24:25','2025-08-03 17:24:25'),(435,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,8,'App\\Models\\User',27,'[]',NULL,'2025-08-03 17:24:25','2025-08-03 17:24:25'),(436,NULL,'default','updated','App\\Models\\OrderList','updated',8,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 17:25:00','2025-08-03 17:25:00'),(437,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,8,'App\\Models\\User',27,'[]',NULL,'2025-08-03 17:25:00','2025-08-03 17:25:00'),(440,NULL,'default','created','App\\Models\\PurchaseOrder','created',34,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-ADG/08/25\", \"priority\": \"urgent\", \"keterangan\": \"Kirim tepat waktu\", \"tanggal_po\": \"2025-08-03T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-10T17:00:00.000000Z\"}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(441,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',38,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(442,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(443,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',39,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(444,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(445,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',40,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(446,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(447,NULL,'default','updated','App\\Models\\OrderListDetail','updated',32,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(448,NULL,'default','updated','App\\Models\\OrderListDetail','updated',33,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(449,NULL,'default','updated','App\\Models\\OrderListDetail','updated',34,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 8}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(450,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',38,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(451,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(452,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 18:49:57','2025-08-03 18:49:57'),(453,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',41,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(454,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(455,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',42,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(456,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(457,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',43,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(458,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 19:24:28','2025-08-03 19:24:28'),(459,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',39,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 19:24:29','2025-08-03 19:24:29'),(460,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 19:24:29','2025-08-03 19:24:29'),(461,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',44,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(462,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(463,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',45,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(464,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(465,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',46,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(466,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(467,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',40,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(468,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 19:35:26','2025-08-03 19:35:26'),(469,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',47,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(470,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(471,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',48,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(472,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(473,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',49,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(474,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(475,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',41,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(476,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 19:59:42','2025-08-03 19:59:42'),(477,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',50,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(478,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(479,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',51,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(480,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(481,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',52,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(482,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(483,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',42,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(484,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:03:30','2025-08-03 20:03:30'),(485,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',53,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(486,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(487,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',54,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(488,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(489,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',55,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(490,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(491,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',43,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(492,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:05:21','2025-08-03 20:05:21'),(493,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',56,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(494,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(495,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',57,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(496,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(497,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',58,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 34}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(498,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(499,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',44,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 34, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(500,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:12:28','2025-08-03 20:12:28'),(501,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',34,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 20:12:44','2025-08-03 20:12:44'),(502,NULL,'default','Purchase Order submitted for approval','App\\Models\\PurchaseOrder',NULL,34,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:12:44','2025-08-03 20:12:44'),(503,NULL,'default','created','App\\Models\\PurchaseOrder','created',35,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-ADG/08/25\", \"priority\": \"urgent\", \"keterangan\": \"Nggak boleh ngutang\", \"tanggal_po\": \"2025-08-03T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-10T17:00:00.000000Z\"}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(504,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',59,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(505,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(506,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',60,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(507,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(508,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',61,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(509,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(510,NULL,'default','updated','App\\Models\\OrderListDetail','updated',32,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(511,NULL,'default','updated','App\\Models\\OrderListDetail','updated',33,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(512,NULL,'default','updated','App\\Models\\OrderListDetail','updated',34,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 8}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(513,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',45,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 35, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(514,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(515,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,35,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:27:28','2025-08-03 20:27:28'),(516,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',62,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(517,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(518,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',63,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(519,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(520,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',64,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(521,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(522,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',46,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 35, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(523,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,35,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:27:43','2025-08-03 20:27:43'),(524,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',65,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 53, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(525,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1400000.00\"}, \"attributes\": {\"total_amount\": \"500000.00\"}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(526,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',66,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(527,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"500000.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(528,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',67,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 35}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(529,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"1000000.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(530,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',47,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 40000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 35, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(531,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,35,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:31:42','2025-08-03 20:31:42'),(532,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 20:33:33','2025-08-03 20:33:33'),(533,NULL,'default','Purchase Order submitted for approval','App\\Models\\PurchaseOrder',NULL,35,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:33:33','2025-08-03 20:33:33'),(534,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',35,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-03 20:33:40','2025-08-03 20:33:40'),(535,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,35,'App\\Models\\User',24,'[]',NULL,'2025-08-03 20:33:40','2025-08-03 20:33:40'),(536,NULL,'default','created','App\\Models\\GoodsReceipt','created',28,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"remarks\": \"test\", \"nomor_gr\": \"0001/GR-HO/08/25\", \"priority\": \"urgent\", \"keterangan\": \"test\", \"tanggal_gr\": \"2025-08-03T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 35, \"tanggal_penerimaan\": \"2025-08-03T17:00:00.000000Z\"}}',NULL,'2025-08-03 21:14:56','2025-08-03 21:14:56'),(537,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',43,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 28, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:14:56','2025-08-03 21:14:56'),(538,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',44,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 28, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:14:56','2025-08-03 21:14:56'),(539,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',45,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 28, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:14:56','2025-08-03 21:14:56'),(540,NULL,'default','Goods Receipt created from Purchase Order','App\\Models\\GoodsReceipt',NULL,28,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:14:56','2025-08-03 21:14:56'),(541,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',28,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 21:15:15','2025-08-03 21:15:15'),(542,NULL,'default','Goods Receipt submitted','App\\Models\\GoodsReceipt',NULL,28,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:15:15','2025-08-03 21:15:15'),(543,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',28,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-08-03T21:15:29.000000Z\", \"acknowledged_by\": 24}}',NULL,'2025-08-03 21:15:29','2025-08-03 21:15:29'),(544,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,28,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:15:29','2025-08-03 21:15:29'),(545,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',28,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-08-03T21:15:34.000000Z\", \"approved_by\": 24}}',NULL,'2025-08-03 21:15:34','2025-08-03 21:15:34'),(546,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,28,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:15:34','2025-08-03 21:15:34'),(547,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',28,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(548,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',43,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 5, \"qty_received\": 5, \"qty_inspected\": 5}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(549,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',43,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(550,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',43,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"500000.00\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(551,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',44,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 5, \"qty_received\": 5, \"qty_inspected\": 5}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(552,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',44,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(553,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',44,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"500000.00\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(554,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',45,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 4, \"qty_received\": 4, \"qty_rejected\": 4, \"qty_inspected\": 8}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(555,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',45,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"partial\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(556,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',45,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"200000.00\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(557,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',28,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1200000.00\"}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(558,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(559,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(560,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(561,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,184,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(562,NULL,'default','updated','App\\Models\\Inventory','updated',185,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 4}}',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(563,NULL,'default','Added 4 stock to inventory','App\\Models\\Inventory',NULL,185,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(564,NULL,'default','Goods Receipt inspected and inventory updated','App\\Models\\GoodsReceipt',NULL,28,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:20:17','2025-08-03 21:20:17'),(565,NULL,'default','created','App\\Models\\DeliveryOrder','created',37,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0001/DO-HO/08/25\", \"priority\": \"urgent\", \"keterangan\": \"test DO\", \"tanggal_do\": \"2025-08-03T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"purchase_order_id\": 35, \"tanggal_estimasi_tiba\": \"2025-08-10T17:00:00.000000Z\"}}',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(566,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',45,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 37}}',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(567,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',46,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 37}}',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(568,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',47,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"400000.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 37}}',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(569,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',37,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(570,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,37,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:27:41','2025-08-03 21:27:41'),(571,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',37,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 21:28:18','2025-08-03 21:28:18'),(572,NULL,'default','Delivery Order submitted','App\\Models\\DeliveryOrder',NULL,37,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:28:18','2025-08-03 21:28:18'),(573,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',37,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-08-03 21:28:26','2025-08-03 21:28:26'),(574,NULL,'default','Delivery Order acknowledged','App\\Models\\DeliveryOrder',NULL,37,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:28:26','2025-08-03 21:28:26'),(575,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',37,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-03 21:28:28','2025-08-03 21:28:28'),(576,NULL,'default','Delivery Order approved','App\\Models\\DeliveryOrder',NULL,37,'App\\Models\\User',24,'[]',NULL,'2025-08-03 21:28:28','2025-08-03 21:28:28'),(577,NULL,'default','created','App\\Models\\GoodsReceipt','created',29,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"remarks\": \"Test Ya\", \"nomor_gr\": \"0002/GR-CAB/08/25\", \"priority\": \"urgent\", \"keterangan\": \"Test Ya\", \"tanggal_gr\": \"2025-08-03T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 37, \"purchase_order_id\": 35, \"tanggal_penerimaan\": \"2025-08-03T17:00:00.000000Z\"}}',NULL,'2025-08-03 21:31:42','2025-08-03 21:31:42'),(578,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',46,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 29, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:31:42','2025-08-03 21:31:42'),(579,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',47,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 29, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:31:42','2025-08-03 21:31:42'),(580,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',48,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"50000.00\", \"qty_ordered\": 8, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 29, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-03 21:31:42','2025-08-03 21:31:42'),(581,NULL,'default','Goods Receipt created from Delivery Order','App\\Models\\GoodsReceipt',NULL,29,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:31:42','2025-08-03 21:31:42'),(582,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',29,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-03 21:31:46','2025-08-03 21:31:46'),(583,NULL,'default','Goods Receipt submitted','App\\Models\\GoodsReceipt',NULL,29,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:31:46','2025-08-03 21:31:46'),(584,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',29,'App\\Models\\User',27,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-08-03T21:31:48.000000Z\", \"acknowledged_by\": 27}}',NULL,'2025-08-03 21:31:48','2025-08-03 21:31:48'),(585,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,29,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:31:48','2025-08-03 21:31:48'),(586,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',29,'App\\Models\\User',27,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-08-03T21:31:53.000000Z\", \"approved_by\": 27}}',NULL,'2025-08-03 21:31:53','2025-08-03 21:31:53'),(587,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,29,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:31:53','2025-08-03 21:31:53'),(588,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',29,'App\\Models\\User',27,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(589,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',46,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 5, \"qty_received\": 5, \"qty_inspected\": 5}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(590,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',46,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(591,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',46,'App\\Models\\User',27,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"500000.00\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(592,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',47,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 5, \"qty_received\": 5, \"qty_inspected\": 5}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(593,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',47,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(594,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',47,'App\\Models\\User',27,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"500000.00\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(595,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',48,'App\\Models\\User',27,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 8, \"qty_received\": 8, \"qty_inspected\": 8}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(596,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',48,'App\\Models\\User',27,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(597,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',48,'App\\Models\\User',27,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"400000.00\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(598,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',29,'App\\Models\\User',27,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1400000.00\"}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(599,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(600,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(601,NULL,'default','updated','App\\Models\\Inventory','updated',199,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(602,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,199,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(603,NULL,'default','updated','App\\Models\\Inventory','updated',200,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 8}}',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(604,NULL,'default','Added 8 stock to inventory','App\\Models\\Inventory',NULL,200,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(605,NULL,'default','Goods Receipt inspected and inventory updated','App\\Models\\GoodsReceipt',NULL,29,'App\\Models\\User',27,'[]',NULL,'2025-08-03 21:32:02','2025-08-03 21:32:02'),(606,NULL,'default','created','App\\Models\\OrderList','created',9,'App\\Models\\User',1,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0001/OL-HO/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-07T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-08 01:46:55','2025-08-08 01:46:55'),(607,NULL,'default','created','App\\Models\\OrderListDetail','created',35,'App\\Models\\User',1,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 9, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 01:46:55','2025-08-08 01:46:55'),(608,NULL,'default','created','App\\Models\\OrderListDetail','created',36,'App\\Models\\User',1,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 9, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 01:46:55','2025-08-08 01:46:55'),(609,NULL,'default','created','App\\Models\\OrderListDetail','created',37,'App\\Models\\User',1,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 9, \"jumlah_permintaan\": 8}}',NULL,'2025-08-08 01:46:55','2025-08-08 01:46:55'),(610,NULL,'default','deleted','App\\Models\\OrderList','deleted',9,'App\\Models\\User',1,'{\"old\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0001/OL-HO/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-07T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-08 01:47:06','2025-08-08 01:47:06'),(611,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',37,'App\\Models\\User',1,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-08-08 01:51:30','2025-08-08 01:51:30'),(612,NULL,'default','Delivery Order acknowledged','App\\Models\\DeliveryOrder',NULL,37,'App\\Models\\User',1,'[]',NULL,'2025-08-08 01:51:30','2025-08-08 01:51:30'),(613,NULL,'default','created','App\\Models\\OrderList','created',10,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0002/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-07T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-08 01:53:59','2025-08-08 01:53:59'),(614,NULL,'default','created','App\\Models\\OrderListDetail','created',38,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 10, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 01:53:59','2025-08-08 01:53:59'),(615,NULL,'default','created','App\\Models\\OrderListDetail','created',39,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 10, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 01:53:59','2025-08-08 01:53:59'),(616,NULL,'default','created','App\\Models\\OrderListDetail','created',40,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 10, \"jumlah_permintaan\": 8}}',NULL,'2025-08-08 01:53:59','2025-08-08 01:53:59'),(617,NULL,'default','updated','App\\Models\\OrderList','updated',10,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-08 01:54:08','2025-08-08 01:54:08'),(618,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,10,'App\\Models\\User',27,'[]',NULL,'2025-08-08 01:54:08','2025-08-08 01:54:08'),(619,NULL,'default','created','App\\Models\\DeliveryOrder','created',38,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_do\": \"0002/DO-HO/08/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-08-07T17:00:00.000000Z\", \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"purchase_order_id\": null, \"tanggal_estimasi_tiba\": \"2025-08-14T17:00:00.000000Z\"}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(620,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',48,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": \"SAE 40\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 38}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(621,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',49,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": \"SNI\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 38}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(622,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',50,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": \"ISO 2000\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 8, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 38}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(623,NULL,'default','updated','App\\Models\\OrderList','updated',10,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"processed_to_do\"}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(624,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"0.00\"}}',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(625,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-08 01:55:06','2025-08-08 01:55:06'),(626,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-08 01:55:19','2025-08-08 01:55:19'),(627,NULL,'default','Delivery Order submitted','App\\Models\\DeliveryOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-08 01:55:19','2025-08-08 01:55:19'),(628,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-08 01:55:22','2025-08-08 01:55:22'),(629,NULL,'default','Delivery Order approved','App\\Models\\DeliveryOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-08 01:55:22','2025-08-08 01:55:22'),(630,NULL,'default','created','App\\Models\\OrderList','created',11,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0003/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-27T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-07T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-08 02:02:13','2025-08-08 02:02:13'),(631,NULL,'default','created','App\\Models\\OrderListDetail','created',41,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 15, \"keterangan\": \"SAE 40\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 11, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 02:02:13','2025-08-08 02:02:13'),(632,NULL,'default','created','App\\Models\\OrderListDetail','created',42,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": \"SNI\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 11, \"jumlah_permintaan\": 5}}',NULL,'2025-08-08 02:02:13','2025-08-08 02:02:13'),(633,NULL,'default','created','App\\Models\\OrderListDetail','created',43,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": \"ISO 2000\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 11, \"jumlah_permintaan\": 8}}',NULL,'2025-08-08 02:02:13','2025-08-08 02:02:13'),(634,NULL,'default','updated','App\\Models\\OrderList','updated',11,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-08 02:02:19','2025-08-08 02:02:19'),(635,NULL,'default','Order List submitted to HO','App\\Models\\OrderList',NULL,11,'App\\Models\\User',27,'[]',NULL,'2025-08-08 02:02:19','2025-08-08 02:02:19'),(636,NULL,'default','created','App\\Models\\DeliveryOrder','created',39,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"delivered\", \"currency\": \"IDR\", \"nomor_do\": \"0003/DO-HO/08/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_do\": \"2025-08-07T17:00:00.000000Z\", \"supplier_id\": null, \"total_amount\": \"0.00\", \"supplier_name\": null, \"purchase_order_id\": null, \"tanggal_estimasi_tiba\": \"2025-08-14T17:00:00.000000Z\"}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(637,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',51,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": \"SAE 40\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 39}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(638,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',52,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": \"SNI\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 39}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(639,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',53,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": \"ISO 2000\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"0.00\", \"qty_ordered\": 8, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 55, \"qty_delivered\": 0, \"delivery_order_id\": 39}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(640,NULL,'default','updated','App\\Models\\OrderList','updated',11,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"processed_to_do\"}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(641,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"0.00\"}}',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(642,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-08 02:03:14','2025-08-08 02:03:14'),(643,NULL,'default','created','App\\Models\\PermohonanBarang','created',11,NULL,NULL,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": null, \"unit_code\": \"TEST-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"Test User\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"WO-TEST-001\"}}',NULL,'2025-08-10 06:44:22','2025-08-10 06:44:22'),(644,NULL,'default','created','App\\Models\\PermohonanBarang','created',12,NULL,NULL,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": null, \"unit_code\": \"TEST-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": null, \"requested_by\": \"Test User 2\", \"acknowledged_at\": \"2025-08-10T06:44:33.000000Z\", \"acknowledged_by\": \"Admin\", \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"WO-TEST-002\"}}',NULL,'2025-08-10 06:44:33','2025-08-10 06:44:33'),(645,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',12,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-10T06:53:44.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 06:53:44','2025-08-10 06:53:44'),(646,NULL,'default','created','App\\Models\\PermohonanBarang','created',19,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"test\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-10T07:05:35.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-08-10 07:05:35','2025-08-10 07:05:35'),(647,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',23,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 19, \"jumlah_permintaan\": 1}}',NULL,'2025-08-10 07:05:35','2025-08-10 07:05:35'),(648,NULL,'default','created','App\\Models\\PermohonanBarang','created',20,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"New Project\", \"unit_code\": \"TRUCK-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-10T07:06:09.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-08-10 07:06:09','2025-08-10 07:06:09'),(649,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',24,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": \"New\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 20, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 07:06:09','2025-08-10 07:06:09'),(650,NULL,'default','created','App\\Models\\PermohonanBarang','created',21,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"test submit\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-10T07:08:34.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-08-10 07:08:34','2025-08-10 07:08:34'),(651,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',25,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 21, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 07:08:34','2025-08-10 07:08:34'),(652,NULL,'default','created','App\\Models\\PermohonanBarang','created',22,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"test draft\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-10T07:08:51.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-08-10 07:08:51','2025-08-10 07:08:51'),(653,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',26,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 22, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 07:08:51','2025-08-10 07:08:51'),(654,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',27,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 22, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 07:09:42','2025-08-10 07:09:42'),(655,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',22,'App\\Models\\User',27,'{\"old\": {\"requested_at\": \"2025-08-10T07:08:51.000000Z\"}, \"attributes\": {\"requested_at\": \"2025-08-10T07:13:19.000000Z\"}}',NULL,'2025-08-10 07:13:19','2025-08-10 07:13:19'),(656,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',28,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 22, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 07:13:19','2025-08-10 07:13:19'),(657,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',21,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-10T07:35:38.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 07:35:38','2025-08-10 07:35:38'),(658,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',22,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-10T07:41:43.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 07:41:43','2025-08-10 07:41:43'),(659,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',22,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-10T07:44:45.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 07:44:45','2025-08-10 07:44:45'),(660,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',21,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-10T07:44:56.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 07:44:56','2025-08-10 07:44:56'),(661,NULL,'default','created','App\\Models\\PermohonanBarang','created',23,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"test\", \"unit_code\": \"LOADER-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-10T08:01:39.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-09T17:00:00.000000Z\", \"nomor_permohonan\": \"0003/WO-CAB/25\"}}',NULL,'2025-08-10 08:01:39','2025-08-10 08:01:39'),(662,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',29,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"BELT TIMING\", \"keterangan\": \"5\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-008\", \"sisa_barang\": 0, \"sparepart_id\": 60, \"permohonan_id\": 23, \"jumlah_permintaan\": 1}}',NULL,'2025-08-10 08:01:39','2025-08-10 08:01:39'),(663,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',23,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-10T08:01:49.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 08:01:49','2025-08-10 08:01:49'),(664,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',23,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-10T08:01:54.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-10 08:01:54','2025-08-10 08:01:54'),(665,NULL,'default','created','App\\Models\\OrderList','created',15,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-29T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-09T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-10 08:03:05','2025-08-10 08:03:05'),(666,NULL,'default','created','App\\Models\\OrderListDetail','created',44,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 15, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 08:03:05','2025-08-10 08:03:05'),(667,NULL,'default','created','App\\Models\\OrderList','created',16,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-29T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-09T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-10 08:21:03','2025-08-10 08:21:03'),(668,NULL,'default','created','App\\Models\\OrderListDetail','created',45,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 16, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 08:21:03','2025-08-10 08:21:03'),(669,NULL,'default','created','App\\Models\\OrderList','created',17,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0002/OL-CAB/25\", \"unit_code\": \"EXCA-002\", \"unit_name\": \"EXCAVATOR KOMATSU PC300\", \"keterangan\": null, \"masa_aktif\": \"2025-08-29T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-09T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN002-KOM-PC300\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-10 08:26:32','2025-08-10 08:26:32'),(670,NULL,'default','created','App\\Models\\OrderListDetail','created',46,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 17, \"jumlah_permintaan\": 10}}',NULL,'2025-08-10 08:26:32','2025-08-10 08:26:32'),(673,NULL,'default','created','App\\Models\\PurchaseOrder','created',38,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-ADG/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-08-09T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-16T17:00:00.000000Z\"}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(674,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',68,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 38}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(675,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(676,NULL,'default','updated','App\\Models\\OrderListDetail','updated',45,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(677,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',48,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 38, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(678,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(679,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 09:32:00','2025-08-10 09:32:00'),(680,NULL,'default','created','App\\Models\\PurchaseOrder','created',39,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"currency\": \"IDR\", \"nomor_po\": \"0002/PO-ADG/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-08-09T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-16T17:00:00.000000Z\"}}',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(681,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',69,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 39}}',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(682,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(683,NULL,'default','updated','App\\Models\\OrderListDetail','updated',46,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(684,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(685,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 09:33:00','2025-08-10 09:33:00'),(686,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-10 09:46:56','2025-08-10 09:46:56'),(687,NULL,'default','Purchase Order submitted for approval','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 09:46:56','2025-08-10 09:46:56'),(688,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',70,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 39}}',NULL,'2025-08-10 10:19:24','2025-08-10 10:19:24'),(689,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:19:24','2025-08-10 10:19:24'),(690,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',71,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 39}}',NULL,'2025-08-10 10:28:55','2025-08-10 10:28:55'),(691,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:28:55','2025-08-10 10:28:55'),(692,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',72,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 38}}',NULL,'2025-08-10 10:30:00','2025-08-10 10:30:00'),(693,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',49,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 38, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-10 10:30:00','2025-08-10 10:30:00'),(694,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:30:00','2025-08-10 10:30:00'),(695,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',73,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 39}}',NULL,'2025-08-10 10:30:58','2025-08-10 10:30:58'),(696,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',50,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 39, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-10 10:30:58','2025-08-10 10:30:58'),(697,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:30:58','2025-08-10 10:30:58'),(698,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',74,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 38}}',NULL,'2025-08-10 10:31:32','2025-08-10 10:31:32'),(699,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',51,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 38, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-10 10:31:32','2025-08-10 10:31:32'),(700,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:31:32','2025-08-10 10:31:32'),(701,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-10 10:32:12','2025-08-10 10:32:12'),(702,NULL,'default','Purchase Order submitted for approval','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:32:12','2025-08-10 10:32:12'),(703,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-10 10:32:24','2025-08-10 10:32:24'),(704,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',75,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 38}}',NULL,'2025-08-10 10:32:24','2025-08-10 10:32:24'),(705,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',52,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 38, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-10 10:32:24','2025-08-10 10:32:24'),(706,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:32:24','2025-08-10 10:32:24'),(707,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-10 10:32:37','2025-08-10 10:32:37'),(708,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:32:37','2025-08-10 10:32:37'),(709,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-10 10:32:44','2025-08-10 10:32:44'),(710,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-10 10:32:44','2025-08-10 10:32:44'),(711,NULL,'default','created','App\\Models\\GoodsReceipt','created',30,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"remarks\": null, \"nomor_gr\": \"0001/GR-HO/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-08-09T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 38, \"tanggal_penerimaan\": \"2025-08-09T17:00:00.000000Z\"}}',NULL,'2025-08-10 14:08:00','2025-08-10 14:08:00'),(712,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',49,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 30, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-10 14:08:00','2025-08-10 14:08:00'),(713,NULL,'default','Goods Receipt created from Purchase Order','App\\Models\\GoodsReceipt',NULL,30,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:08:00','2025-08-10 14:08:00'),(714,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',30,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-10 14:18:13','2025-08-10 14:18:13'),(715,NULL,'default','Goods Receipt updated','App\\Models\\GoodsReceipt',NULL,30,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:18:13','2025-08-10 14:18:13'),(716,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',30,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-08-10T14:18:19.000000Z\", \"acknowledged_by\": 24}}',NULL,'2025-08-10 14:18:19','2025-08-10 14:18:19'),(717,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,30,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:18:19','2025-08-10 14:18:19'),(718,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',30,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-08-10T14:18:29.000000Z\", \"approved_by\": 24}}',NULL,'2025-08-10 14:18:29','2025-08-10 14:18:29'),(719,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,30,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:18:29','2025-08-10 14:18:29'),(720,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',30,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(721,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',49,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(722,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',49,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(723,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',49,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"1000000.00\"}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(724,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',30,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(725,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(726,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(727,NULL,'default','Goods Receipt inspected and inventory updated','App\\Models\\GoodsReceipt',NULL,30,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:18:37','2025-08-10 14:18:37'),(728,NULL,'default','created','App\\Models\\GoodsReceipt','created',31,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"remarks\": null, \"nomor_gr\": \"0002/GR-HO/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-08-09T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": null, \"purchase_order_id\": 39, \"tanggal_penerimaan\": \"2025-08-09T17:00:00.000000Z\"}}',NULL,'2025-08-10 14:26:27','2025-08-10 14:26:27'),(729,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',50,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 31, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-10 14:26:27','2025-08-10 14:26:27'),(730,NULL,'default','Goods Receipt created from Purchase Order','App\\Models\\GoodsReceipt',NULL,31,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:26:27','2025-08-10 14:26:27'),(731,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',31,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-08-10T14:30:43.000000Z\", \"acknowledged_by\": 24}}',NULL,'2025-08-10 14:30:43','2025-08-10 14:30:43'),(732,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,31,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:30:43','2025-08-10 14:30:43'),(733,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',31,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-08-10T14:30:50.000000Z\", \"approved_by\": 24}}',NULL,'2025-08-10 14:30:50','2025-08-10 14:30:50'),(734,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,31,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:30:50','2025-08-10 14:30:50'),(735,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',31,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"inspected\"}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(736,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',50,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(737,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',50,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(738,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',50,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"1000000.00\"}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(739,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',31,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(740,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(741,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,184,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(742,NULL,'default','Goods Receipt inspected and inventory updated','App\\Models\\GoodsReceipt',NULL,31,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:33:06','2025-08-10 14:33:06'),(743,NULL,'default','created','App\\Models\\DeliveryOrder','created',40,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"delivered\", \"currency\": \"IDR\", \"nomor_do\": \"0001/DO-HO/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_do\": \"2025-08-09T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"purchase_order_id\": 38, \"tanggal_estimasi_tiba\": \"2025-08-16T17:00:00.000000Z\"}}',NULL,'2025-08-10 14:34:14','2025-08-10 14:34:14'),(744,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',54,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 40}}',NULL,'2025-08-10 14:34:14','2025-08-10 14:34:14'),(745,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',40,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 14:34:14','2025-08-10 14:34:14'),(746,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,40,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:34:14','2025-08-10 14:34:14'),(747,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',40,'App\\Models\\User',24,'{\"old\": {\"status\": \"delivered\"}, \"attributes\": {\"status\": \"received\"}}',NULL,'2025-08-10 14:34:55','2025-08-10 14:34:55'),(748,NULL,'default','Added 0 stock to inventory','App\\Models\\Inventory',NULL,198,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:34:55','2025-08-10 14:34:55'),(749,NULL,'default','Delivery Order received and inventory updated','App\\Models\\DeliveryOrder',NULL,40,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:34:55','2025-08-10 14:34:55'),(750,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',40,'App\\Models\\User',27,'{\"old\": {\"status\": \"received\"}, \"attributes\": {\"status\": \"closed\"}}',NULL,'2025-08-10 14:37:00','2025-08-10 14:37:00'),(751,NULL,'default','Delivery Order closed','App\\Models\\DeliveryOrder',NULL,40,'App\\Models\\User',27,'[]',NULL,'2025-08-10 14:37:00','2025-08-10 14:37:00'),(752,NULL,'default','created','App\\Models\\DeliveryOrder','created',41,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"delivered\", \"currency\": \"IDR\", \"nomor_do\": \"0002/DO-HO/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_do\": \"2025-08-09T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"purchase_order_id\": 39, \"tanggal_estimasi_tiba\": \"2025-08-16T17:00:00.000000Z\"}}',NULL,'2025-08-10 14:39:32','2025-08-10 14:39:32'),(753,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',55,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 41}}',NULL,'2025-08-10 14:39:32','2025-08-10 14:39:32'),(754,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-10 14:39:32','2025-08-10 14:39:32'),(755,NULL,'default','Delivery Order created','App\\Models\\DeliveryOrder',NULL,41,'App\\Models\\User',24,'[]',NULL,'2025-08-10 14:39:32','2025-08-10 14:39:32'),(756,NULL,'default','created','App\\Models\\GoodsReceipt','created',32,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"remarks\": null, \"nomor_gr\": \"0003/GR-CAB/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_gr\": \"2025-08-09T17:00:00.000000Z\", \"approved_at\": null, \"approved_by\": null, \"received_at\": null, \"received_by\": null, \"rejected_at\": null, \"rejected_by\": null, \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"inspection_notes\": null, \"rejection_reason\": null, \"delivery_order_id\": 41, \"purchase_order_id\": 39, \"tanggal_penerimaan\": \"2025-08-09T17:00:00.000000Z\"}}',NULL,'2025-08-10 14:40:23','2025-08-10 14:40:23'),(757,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',51,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 32, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-10 14:40:23','2025-08-10 14:40:23'),(758,NULL,'default','Goods Receipt created from Delivery Order','App\\Models\\GoodsReceipt',NULL,32,'App\\Models\\User',27,'[]',NULL,'2025-08-10 14:40:23','2025-08-10 14:40:23'),(759,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',32,'App\\Models\\User',27,'{\"old\": {\"status\": \"submitted\", \"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"status\": \"acknowledged\", \"acknowledged_at\": \"2025-08-10T14:40:31.000000Z\", \"acknowledged_by\": 27}}',NULL,'2025-08-10 14:40:31','2025-08-10 14:40:31'),(760,NULL,'default','Goods Receipt acknowledged','App\\Models\\GoodsReceipt',NULL,32,'App\\Models\\User',27,'[]',NULL,'2025-08-10 14:40:31','2025-08-10 14:40:31'),(761,NULL,'default','updated','App\\Models\\GoodsReceipt','updated',32,'App\\Models\\User',27,'{\"old\": {\"status\": \"acknowledged\", \"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"status\": \"approved\", \"approved_at\": \"2025-08-10T14:40:34.000000Z\", \"approved_by\": 27}}',NULL,'2025-08-10 14:40:34','2025-08-10 14:40:34'),(762,NULL,'default','Goods Receipt approved','App\\Models\\GoodsReceipt',NULL,32,'App\\Models\\User',27,'[]',NULL,'2025-08-10 14:40:34','2025-08-10 14:40:34'),(763,NULL,'default','updated','App\\Models\\DeliveryOrder','updated',41,'App\\Models\\User',1,'{\"old\": {\"status\": \"delivered\"}, \"attributes\": {\"status\": \"received\"}}',NULL,'2025-08-10 14:41:02','2025-08-10 14:41:02'),(764,NULL,'default','Added 0 stock to inventory','App\\Models\\Inventory',NULL,199,'App\\Models\\User',1,'[]',NULL,'2025-08-10 14:41:02','2025-08-10 14:41:02'),(765,NULL,'default','Delivery Order received and inventory updated','App\\Models\\DeliveryOrder',NULL,41,'App\\Models\\User',1,'[]',NULL,'2025-08-10 14:41:02','2025-08-10 14:41:02'),(766,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',1,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 7}}',NULL,'2025-08-10 16:14:44','2025-08-10 16:14:44'),(767,NULL,'default','Reduced 3 stock from inventory','App\\Models\\Inventory',NULL,184,'App\\Models\\User',1,'[]',NULL,'2025-08-10 16:14:44','2025-08-10 16:14:44'),(768,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',1,'{\"old\": {\"quantity\": 7}, \"attributes\": {\"quantity\": 2}}',NULL,'2025-08-10 16:16:39','2025-08-10 16:16:39'),(769,NULL,'default','Reduced 5 stock from inventory','App\\Models\\Inventory',NULL,184,'App\\Models\\User',1,'[]',NULL,'2025-08-10 16:16:39','2025-08-10 16:16:39'),(770,NULL,'default','created','App\\Models\\PermohonanBarang','created',24,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"unit_code\": \"LOADER-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-11T01:24:14.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-10T17:00:00.000000Z\", \"nomor_permohonan\": \"0004/WO-CAB/25\"}}',NULL,'2025-08-11 01:24:14','2025-08-11 01:24:14'),(771,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',30,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"WATER PUMP\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sisa_barang\": 0, \"sparepart_id\": 61, \"permohonan_id\": 24, \"jumlah_permintaan\": 1}}',NULL,'2025-08-11 01:24:14','2025-08-11 01:24:14'),(772,NULL,'default','created','App\\Models\\PermohonanBarang','created',25,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit BULLDOZER KOMATSU D85 (DOZER-001)\", \"unit_code\": \"DOZER-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-11T01:24:42.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-10T17:00:00.000000Z\", \"nomor_permohonan\": \"0005/WO-CAB/25\"}}',NULL,'2025-08-11 01:24:42','2025-08-11 01:24:42'),(773,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',31,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sisa_barang\": 0, \"sparepart_id\": 59, \"permohonan_id\": 25, \"jumlah_permintaan\": 5}}',NULL,'2025-08-11 01:24:42','2025-08-11 01:24:42'),(774,NULL,'default','created','App\\Models\\OrderList','created',18,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"urgent\", \"nomor_ol\": \"0003/OL-CAB/25\", \"unit_code\": \"LOADER-001\", \"unit_name\": \"WHEEL LOADER KOMATSU WA500\", \"keterangan\": null, \"masa_aktif\": \"2025-08-30T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-10T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN004-KOM-WA500\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-11 01:25:40','2025-08-11 01:25:40'),(775,NULL,'default','created','App\\Models\\OrderListDetail','created',47,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"BELT TIMING\", \"satuan_id\": 12, \"keterangan\": \"5\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-008\", \"sparepart_id\": 60, \"order_list_id\": 18, \"jumlah_permintaan\": 1}}',NULL,'2025-08-11 01:25:40','2025-08-11 01:25:40'),(776,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',25,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-11T01:27:59.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-11 01:27:59','2025-08-11 01:27:59'),(777,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',25,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-11T01:28:03.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-11 01:28:03','2025-08-11 01:28:03'),(778,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',24,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-11T01:28:11.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-11 01:28:11','2025-08-11 01:28:11'),(779,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',24,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-11T01:28:14.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-11 01:28:14','2025-08-11 01:28:14'),(780,NULL,'default','created','App\\Models\\OrderList','created',19,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0004/OL-CAB/25\", \"unit_code\": \"DOZER-001\", \"unit_name\": \"BULLDOZER KOMATSU D85\", \"keterangan\": null, \"masa_aktif\": \"2025-08-30T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-10T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN003-KOM-D85\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-11 01:28:36','2025-08-11 01:28:36'),(781,NULL,'default','created','App\\Models\\OrderListDetail','created',48,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"SPARK PLUG\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sparepart_id\": 59, \"order_list_id\": 19, \"jumlah_permintaan\": 5}}',NULL,'2025-08-11 01:28:36','2025-08-11 01:28:36'),(782,NULL,'default','created','App\\Models\\OrderList','created',20,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"urgent\", \"nomor_ol\": \"0005/OL-CAB/25\", \"unit_code\": \"LOADER-001\", \"unit_name\": \"WHEEL LOADER KOMATSU WA500\", \"keterangan\": null, \"masa_aktif\": \"2025-08-30T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-10T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN004-KOM-WA500\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-11 01:28:47','2025-08-11 01:28:47'),(783,NULL,'default','created','App\\Models\\OrderListDetail','created',49,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"WATER PUMP\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sparepart_id\": 61, \"order_list_id\": 20, \"jumlah_permintaan\": 1}}',NULL,'2025-08-11 01:28:47','2025-08-11 01:28:47'),(784,NULL,'default','created','App\\Models\\PermohonanBarang','created',26,'App\\Models\\User',1,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-11T01:39:04.000000Z\", \"requested_by\": \"Super Admin\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-10T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-HO/25\"}}',NULL,'2025-08-11 01:39:04','2025-08-11 01:39:04'),(785,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',32,'App\\Models\\User',1,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 10, \"sparepart_id\": 53, \"permohonan_id\": 26, \"jumlah_permintaan\": 2}}',NULL,'2025-08-11 01:39:04','2025-08-11 01:39:04'),(786,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',26,'App\\Models\\User',1,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-11T01:39:12.000000Z\", \"acknowledged_by\": \"Super Admin\"}}',NULL,'2025-08-11 01:39:12','2025-08-11 01:39:12'),(787,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',26,'App\\Models\\User',1,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-11T01:39:17.000000Z\", \"approved_by\": \"Super Admin\"}}',NULL,'2025-08-11 01:39:17','2025-08-11 01:39:17'),(788,NULL,'default','created','App\\Models\\OrderList','created',21,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0006/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-08-30T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-10T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-11 01:41:30','2025-08-11 01:41:30'),(789,NULL,'default','created','App\\Models\\OrderListDetail','created',50,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 21, \"jumlah_permintaan\": 2}}',NULL,'2025-08-11 01:41:30','2025-08-11 01:41:30'),(790,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',39,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-08-11 02:28:03','2025-08-11 02:28:03'),(791,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,39,'App\\Models\\User',24,'[]',NULL,'2025-08-11 02:28:03','2025-08-11 02:28:03'),(792,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',38,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-08-11 02:28:53','2025-08-11 02:28:53'),(793,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,38,'App\\Models\\User',24,'[]',NULL,'2025-08-11 02:28:53','2025-08-11 02:28:53'),(794,NULL,'default','created','App\\Models\\PermohonanBarang','created',27,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"test\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-12T02:41:28.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-11T17:00:00.000000Z\", \"nomor_permohonan\": \"0006/WO-CAB/25\"}}',NULL,'2025-08-12 02:41:28','2025-08-12 02:41:28'),(795,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',33,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 27, \"jumlah_permintaan\": 20}}',NULL,'2025-08-12 02:41:28','2025-08-12 02:41:28'),(796,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',27,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-12T02:41:54.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-12 02:41:54','2025-08-12 02:41:54'),(797,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',27,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-12T02:41:58.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-12 02:41:58','2025-08-12 02:41:58'),(798,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 20}}',NULL,'2025-08-12 02:45:35','2025-08-12 02:45:35'),(799,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 20}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-08-12 02:55:42','2025-08-12 02:55:42'),(800,NULL,'default','Reduced 20 stock from inventory','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-08-12 02:55:42','2025-08-12 02:55:42'),(801,NULL,'default','created','App\\Models\\PermohonanBarang','created',28,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Test Tgl 23 Agustus 2025\", \"unit_code\": \"TRUCK-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-13T02:25:04.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-12T17:00:00.000000Z\", \"nomor_permohonan\": \"0007/WO-CAB/25\"}}',NULL,'2025-08-13 02:25:05','2025-08-13 02:25:05'),(802,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',34,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": \"20250825\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 28, \"jumlah_permintaan\": 1}}',NULL,'2025-08-13 02:25:05','2025-08-13 02:25:05'),(803,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',28,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-13T02:25:15.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-13 02:25:15','2025-08-13 02:25:15'),(804,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',28,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-13T02:25:20.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-13 02:25:20','2025-08-13 02:25:20'),(805,NULL,'default','created','App\\Models\\OrderList','created',22,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"urgent\", \"nomor_ol\": \"0007/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-09-01T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-12T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-13 02:25:44','2025-08-13 02:25:44'),(806,NULL,'default','created','App\\Models\\OrderListDetail','created',51,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 22, \"jumlah_permintaan\": 20}}',NULL,'2025-08-13 02:25:44','2025-08-13 02:25:44'),(807,NULL,'default','created','App\\Models\\OrderList','created',23,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"urgent\", \"nomor_ol\": \"0008/OL-CAB/25\", \"unit_code\": \"TRUCK-001\", \"unit_name\": \"DUMP TRUCK KOMATSU HD785\", \"keterangan\": null, \"masa_aktif\": \"2025-09-01T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-12T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN005-KOM-HD785\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-13 02:27:54','2025-08-13 02:27:54'),(808,NULL,'default','created','App\\Models\\OrderListDetail','created',52,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": \"20250825\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 23, \"jumlah_permintaan\": 1}}',NULL,'2025-08-13 02:27:54','2025-08-13 02:27:54'),(809,NULL,'default','created','App\\Models\\PurchaseOrder','created',40,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"submitted\", \"currency\": \"IDR\", \"nomor_po\": \"0003/PO-ADG/08/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_po\": \"2025-08-12T17:00:00.000000Z\", \"supplier_id\": 10, \"total_amount\": \"0.00\", \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"tanggal_dibutuhkan\": \"2025-08-19T17:00:00.000000Z\"}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(810,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',76,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"50000.00\", \"qty_ordered\": 20, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 20, \"purchase_order_id\": 40}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(811,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',40,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(812,NULL,'default','updated','App\\Models\\OrderListDetail','updated',51,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 20}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(813,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',53,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 100000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 40, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(814,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',54,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 10000, \"keterangan\": null, \"nama_biaya\": \"BEA CUKAI\", \"purchase_order_id\": 40, \"master_biaya_tambahan_id\": 11}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(815,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',40,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(816,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,40,'App\\Models\\User',24,'[]',NULL,'2025-08-13 02:29:37','2025-08-13 02:29:37'),(817,NULL,'default','created','App\\Models\\PurchaseOrder','created',41,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0004/PO-ADG/08/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_po\": \"2025-08-12T17:00:00.000000Z\", \"supplier_id\": 10, \"total_amount\": \"0.00\", \"supplier_name\": \"CV. MITRA SEJAHTERA\", \"tanggal_dibutuhkan\": \"2025-08-19T17:00:00.000000Z\"}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(818,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',77,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 1, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 1, \"purchase_order_id\": 41}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(819,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(820,NULL,'default','updated','App\\Models\\OrderListDetail','updated',52,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 1}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(821,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',55,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 20000, \"keterangan\": null, \"nama_biaya\": \"BIAYA LAINNYA\", \"purchase_order_id\": 41, \"master_biaya_tambahan_id\": 12}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(822,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(823,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,41,'App\\Models\\User',24,'[]',NULL,'2025-08-13 02:30:47','2025-08-13 02:30:47'),(824,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',1,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-13 22:49:41','2025-08-13 22:49:41'),(825,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',78,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 1, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 1, \"purchase_order_id\": 41}}',NULL,'2025-08-13 22:49:41','2025-08-13 22:49:41'),(826,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',56,'App\\Models\\User',1,'{\"attributes\": {\"nominal\": 20000, \"keterangan\": null, \"nama_biaya\": \"BIAYA LAINNYA\", \"purchase_order_id\": 41, \"master_biaya_tambahan_id\": 12}}',NULL,'2025-08-13 22:49:41','2025-08-13 22:49:41'),(827,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,41,'App\\Models\\User',1,'[]',NULL,'2025-08-13 22:49:41','2025-08-13 22:49:41'),(828,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-08-13 22:51:45','2025-08-13 22:51:45'),(829,NULL,'default','Purchase Order acknowledged','App\\Models\\PurchaseOrder',NULL,41,'App\\Models\\User',24,'[]',NULL,'2025-08-13 22:51:45','2025-08-13 22:51:45'),(830,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-13 22:52:26','2025-08-13 22:52:26'),(831,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,41,'App\\Models\\User',24,'[]',NULL,'2025-08-13 22:52:26','2025-08-13 22:52:26'),(832,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',41,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-08-13 22:52:44','2025-08-13 22:52:44'),(833,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,41,'App\\Models\\User',24,'[]',NULL,'2025-08-13 22:52:44','2025-08-13 22:52:44'),(834,NULL,'default','created','App\\Models\\PermohonanBarang','created',29,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Keperluan WO 20250814.01\", \"unit_code\": \"EXCA-001\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-13T22:57:47.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-13T17:00:00.000000Z\", \"nomor_permohonan\": \"0001/WO-CAB/25\"}}',NULL,'2025-08-13 22:57:47','2025-08-13 22:57:47'),(835,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',35,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": \"Ket Item WO 20250814.01\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 29, \"jumlah_permintaan\": 10}}',NULL,'2025-08-13 22:57:47','2025-08-13 22:57:47'),(836,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',29,'App\\Models\\User',27,'{\"old\": {\"requested_at\": \"2025-08-13T22:57:47.000000Z\"}, \"attributes\": {\"requested_at\": \"2025-08-13T22:57:59.000000Z\"}}',NULL,'2025-08-13 22:57:59','2025-08-13 22:57:59'),(837,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',36,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": \"Ket Item WO 20250814.01\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 29, \"jumlah_permintaan\": 10}}',NULL,'2025-08-13 22:57:59','2025-08-13 22:57:59'),(838,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',29,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-13T22:58:06.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-13 22:58:06','2025-08-13 22:58:06'),(839,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',29,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-13T22:58:13.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-13 22:58:13','2025-08-13 22:58:13'),(840,NULL,'default','created','App\\Models\\OrderList','created',24,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"submitted\", \"category\": \"normal\", \"nomor_ol\": \"0001/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-09-02T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-13T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-13 22:58:44','2025-08-13 22:58:44'),(841,NULL,'default','created','App\\Models\\OrderListDetail','created',53,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": \"Ket Item WO 20250814.01\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 24, \"jumlah_permintaan\": 10}}',NULL,'2025-08-13 22:58:44','2025-08-13 22:58:44'),(842,NULL,'default','created','App\\Models\\PurchaseOrder','created',42,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0001/PO-ADG/08/25\", \"priority\": \"normal\", \"keterangan\": \"Keterangan PO 20250814.01\", \"tanggal_po\": \"2025-08-13T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-20T17:00:00.000000Z\"}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(843,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',79,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": \"Ket PO 20250814.01\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 42}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(844,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"10000000.00\"}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(845,NULL,'default','updated','App\\Models\\OrderListDetail','updated',53,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(846,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',57,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 1000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 42, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(847,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"10000000.00\"}}',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(848,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,42,'App\\Models\\User',24,'[]',NULL,'2025-08-13 23:01:19','2025-08-13 23:01:19'),(849,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,NULL,NULL,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-08-13 23:09:45','2025-08-13 23:09:45'),(850,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,NULL,NULL,'{\"old\": {\"status\": \"processed\"}, \"attributes\": {\"status\": \"draft\"}}',NULL,'2025-08-13 23:09:50','2025-08-13 23:09:50'),(851,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10'),(852,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',80,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": \"Ket PO 20250814.01\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 42}}',NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10'),(853,NULL,'default','created','App\\Models\\PurchaseOrderBiayaTambahan','created',58,'App\\Models\\User',24,'{\"attributes\": {\"nominal\": 1000, \"keterangan\": null, \"nama_biaya\": \"ASURANSI\", \"purchase_order_id\": 42, \"master_biaya_tambahan_id\": 10}}',NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10'),(854,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,42,'App\\Models\\User',24,'[]',NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10'),(855,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"status\": \"submitted\"}, \"attributes\": {\"status\": \"acknowledged\"}}',NULL,'2025-08-13 23:11:40','2025-08-13 23:11:40'),(856,NULL,'default','Purchase Order acknowledged','App\\Models\\PurchaseOrder',NULL,42,'App\\Models\\User',24,'[]',NULL,'2025-08-13 23:11:40','2025-08-13 23:11:40'),(857,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"status\": \"acknowledged\"}, \"attributes\": {\"status\": \"approved\"}}',NULL,'2025-08-13 23:13:30','2025-08-13 23:13:30'),(858,NULL,'default','Purchase Order approved','App\\Models\\PurchaseOrder',NULL,42,'App\\Models\\User',24,'[]',NULL,'2025-08-13 23:13:30','2025-08-13 23:13:30'),(859,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',42,'App\\Models\\User',24,'{\"old\": {\"status\": \"approved\"}, \"attributes\": {\"status\": \"processed\"}}',NULL,'2025-08-13 23:14:30','2025-08-13 23:14:30'),(860,NULL,'default','Purchase Order processed','App\\Models\\PurchaseOrder',NULL,42,'App\\Models\\User',24,'[]',NULL,'2025-08-13 23:14:30','2025-08-13 23:14:30'),(861,NULL,'default','created','App\\Models\\PermohonanBarang','created',30,'App\\Models\\User',27,'{\"attributes\": {\"closed_at\": null, \"closed_by\": null, \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC300 (EXCA-002)\", \"unit_code\": \"EXCA-002\", \"approved_at\": null, \"approved_by\": null, \"requested_at\": \"2025-08-14T01:54:13.000000Z\", \"requested_by\": \"Sari Dewi\", \"acknowledged_at\": null, \"acknowledged_by\": null, \"tanggal_periode\": \"2025-08-13T17:00:00.000000Z\", \"nomor_permohonan\": \"0002/WO-CAB/25\"}}',NULL,'2025-08-14 01:54:14','2025-08-14 01:54:14'),(862,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',37,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 30, \"jumlah_permintaan\": 5}}',NULL,'2025-08-14 01:54:14','2025-08-14 01:54:14'),(863,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',30,'App\\Models\\User',27,'{\"old\": {\"acknowledged_at\": null, \"acknowledged_by\": null}, \"attributes\": {\"acknowledged_at\": \"2025-08-14T01:54:21.000000Z\", \"acknowledged_by\": \"Sari Dewi\"}}',NULL,'2025-08-14 01:54:21','2025-08-14 01:54:21'),(864,NULL,'default','updated','App\\Models\\PermohonanBarang','updated',30,'App\\Models\\User',27,'{\"old\": {\"approved_at\": null, \"approved_by\": null}, \"attributes\": {\"approved_at\": \"2025-08-14T01:54:27.000000Z\", \"approved_by\": \"Sari Dewi\"}}',NULL,'2025-08-14 01:54:27','2025-08-14 01:54:27'),(865,NULL,'default','created','App\\Models\\OrderList','created',25,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0002/OL-CAB/25\", \"unit_code\": \"EXCA-002\", \"unit_name\": \"EXCAVATOR KOMATSU PC300\", \"keterangan\": null, \"masa_aktif\": \"2025-09-02T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-13T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN002-KOM-PC300\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-14 01:56:13','2025-08-14 01:56:13'),(866,NULL,'default','created','App\\Models\\OrderListDetail','created',54,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 25, \"jumlah_permintaan\": 5}}',NULL,'2025-08-14 01:56:13','2025-08-14 01:56:13'),(869,NULL,'default','created','App\\Models\\OrderList','created',28,'App\\Models\\User',27,'{\"attributes\": {\"status\": \"draft\", \"category\": \"urgent\", \"nomor_ol\": \"0003/OL-CAB/25\", \"unit_code\": \"EXCA-001\", \"unit_name\": \"EXCAVATOR KOMATSU PC200\", \"keterangan\": null, \"masa_aktif\": \"2025-09-02T17:00:00.000000Z\", \"tanggal_ol\": \"2025-08-13T17:00:00.000000Z\", \"requested_by\": null, \"serial_number\": \"SN001-KOM-PC200\", \"acknowledged_by\": null, \"cancelled_reason\": null}}',NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21'),(870,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',64,'App\\Models\\User',27,'{\"attributes\": {\"id\": 64, \"nama_part\": \"NI PART 1\", \"created_at\": \"2025-08-14T02:13:21.000000Z\", \"created_by\": 27, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"12345\", \"updated_at\": \"2025-08-14T02:13:21.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21'),(871,NULL,'default','created','App\\Models\\OrderListDetail','created',55,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"NI PART 1\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"12345\", \"sparepart_id\": 64, \"order_list_id\": 28, \"jumlah_permintaan\": 10}}',NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21'),(873,NULL,'default','created','App\\Models\\OrderListDetail','created',56,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"NI PART 1\", \"satuan_id\": 12, \"keterangan\": \"ok\", \"nama_merek\": \"-\", \"nomor_part\": \"12345\", \"sparepart_id\": 64, \"order_list_id\": 28, \"jumlah_permintaan\": 10}}',NULL,'2025-08-14 02:42:35','2025-08-14 02:42:35'),(874,NULL,'default','updated','App\\Models\\OrderList','updated',28,'App\\Models\\User',27,'{\"old\": {\"status\": \"draft\"}, \"attributes\": {\"status\": \"submitted\"}}',NULL,'2025-08-14 02:42:42','2025-08-14 02:42:42'),(875,NULL,'default','created','App\\Models\\OrderListDetail','created',57,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"NI PART 1\", \"satuan_id\": 12, \"keterangan\": \"ok\", \"nama_merek\": \"-\", \"nomor_part\": \"12345\", \"sparepart_id\": 64, \"order_list_id\": 28, \"jumlah_permintaan\": 10}}',NULL,'2025-08-14 02:42:42','2025-08-14 02:42:42'),(876,NULL,'default','created','App\\Models\\PurchaseOrder','created',43,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0002/PO-ADG/08/25\", \"priority\": \"urgent\", \"keterangan\": null, \"tanggal_po\": \"2025-08-13T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-20T17:00:00.000000Z\"}}',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(877,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',81,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"NI PART 1\", \"keterangan\": null, \"nama_merek\": \"HITACHI\", \"nomor_part\": \"12345\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 64, \"qty_requested\": 10, \"purchase_order_id\": 43}}',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(878,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',43,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(879,NULL,'default','updated','App\\Models\\OrderListDetail','updated',57,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(880,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',43,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(881,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,43,'App\\Models\\User',24,'[]',NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23'),(882,NULL,'default','created','App\\Models\\PurchaseOrder','created',44,'App\\Models\\User',24,'{\"attributes\": {\"status\": \"draft\", \"currency\": \"IDR\", \"nomor_po\": \"0003/PO-ADG/08/25\", \"priority\": \"normal\", \"keterangan\": null, \"tanggal_po\": \"2025-08-13T17:00:00.000000Z\", \"supplier_id\": 11, \"total_amount\": \"0.00\", \"supplier_name\": \"PT. SINAR ABADI\", \"tanggal_dibutuhkan\": \"2025-08-20T17:00:00.000000Z\"}}',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(883,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',74,'App\\Models\\User',24,'{\"attributes\": {\"id\": 74, \"nama_part\": \"YYYYY\", \"created_at\": \"2025-08-14T03:20:22.000000Z\", \"created_by\": 24, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"XXXX\", \"updated_at\": \"2025-08-14T03:20:22.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(884,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',82,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"YYYYY\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"XXXX\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 74, \"qty_requested\": 10, \"purchase_order_id\": 44}}',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(885,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',44,'App\\Models\\User',24,'{\"old\": {\"total_amount\": \"0.00\"}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(886,NULL,'default','updated','App\\Models\\PurchaseOrder','updated',44,'App\\Models\\User',24,'{\"old\": {\"total_amount\": null}, \"attributes\": {\"total_amount\": \"1000000.00\"}}',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(887,NULL,'default','Purchase Order created','App\\Models\\PurchaseOrder',NULL,44,'App\\Models\\User',24,'[]',NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22'),(888,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',83,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"YYYYY\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"XXXX\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 74, \"qty_requested\": 10, \"purchase_order_id\": 44}}',NULL,'2025-08-14 03:46:22','2025-08-14 03:46:22'),(889,NULL,'default','Purchase Order updated','App\\Models\\PurchaseOrder',NULL,44,'App\\Models\\User',24,'[]',NULL,'2025-08-14 03:46:22','2025-08-14 03:46:22');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (1,'app_name','WMS','text','general','App Name',NULL,NULL,2,NULL,'2025-06-14 01:50:09'),(2,'app_logox','configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg','file','general','Logo',NULL,NULL,1,NULL,'2025-06-10 15:49:24'),(3,'app_description','WMS Application','text','general','App Description',NULL,NULL,3,NULL,NULL),(4,'app_keywords','WMS, Warehouse Management System','text','general','App Keyword',NULL,NULL,4,NULL,NULL),(5,'app_author','Runa','text','general','App Author',NULL,NULL,5,NULL,NULL),(6,'order_list_masa_aktif_days','20','number','order_list','Masa Aktif Order List (Hari)',NULL,'required|integer|min:1|max:365',1,'2025-07-15 22:58:38','2025-07-28 22:25:30'),(7,'order_list_masa_aktif_description','Masa aktif default untuk Order List baru (dalam hari)','textarea','order_list','Deskripsi Masa Aktif',NULL,'nullable|string|max:500',2,'2025-07-15 22:58:38','2025-07-15 22:58:38');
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
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_order_details`
--

LOCK TABLES `delivery_order_details` WRITE;
/*!40000 ALTER TABLE `delivery_order_details` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_orders`
--

LOCK TABLES `delivery_orders` WRITE;
/*!40000 ALTER TABLE `delivery_orders` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipt_details`
--

LOCK TABLES `goods_receipt_details` WRITE;
/*!40000 ALTER TABLE `goods_receipt_details` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goods_receipts`
--

LOCK TABLES `goods_receipts` WRITE;
/*!40000 ALTER TABLE `goods_receipts` DISABLE KEYS */;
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
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (183,53,18,0,5,NULL,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-08-10 14:18:37',NULL),(184,54,18,0,3,NULL,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-08-10 16:16:39',NULL),(185,55,18,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(186,56,18,0,10,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(187,57,18,0,8,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(188,58,18,0,6,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(189,59,18,0,12,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(190,60,18,0,2,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(191,61,18,0,1,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(192,62,18,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(198,53,19,0,5,NULL,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-08-12 02:55:42',NULL),(199,54,19,0,3,NULL,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-08-10 14:41:02',NULL),(200,55,19,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(201,56,19,0,10,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(202,57,19,0,8,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(203,58,19,0,6,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(204,59,19,0,12,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(205,60,19,0,2,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(206,61,19,0,1,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL),(207,62,19,0,4,NULL,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-08-10 06:37:04',NULL);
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_data_lokasi`
--

LOCK TABLES `master_data_lokasi` WRITE;
/*!40000 ALTER TABLE `master_data_lokasi` DISABLE KEYS */;
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (18,'PUSAT (HO) - JAKARTA','HO','Jakarta','DKI Jakarta','Indonesia','12190','Jl. Sudirman No. 123, Jakarta Pusat','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL),(19,'SITE (CABANG) - CIKARANG','CAB','Cikarang','Jawa Barat','Indonesia','17530','Jl. Industri Raya No. 45, Cikarang, Bekasi','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL);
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
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (11,'DIR','Direktur','Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan',5,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(12,'MGR','Manager','Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu',4,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(13,'SPV','Supervisor','Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian',3,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(14,'ADM','Admin','Administrator, bertanggung jawab atas administrasi dan data entry',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(15,'STF','Staff','Staff, bertanggung jawab atas tugas operasional sesuai bidangnya',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(16,'OPR','Operator','Operator, bertanggung jawab atas operasi mesin dan peralatan',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(17,'TKN','Teknisi','Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(18,'WHR','Warehouse','Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory',1,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(19,'PUR','Purchasing','Staff purchasing, bertanggung jawab atas pembelian dan procurement',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL),(20,'ACC','Accounting','Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan',2,1,1,NULL,NULL,'2025-07-28 15:53:35','2025-07-28 15:53:35',NULL);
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
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8,'SPAREPART','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(9,'OLI & PELUMAS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(10,'BAN','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(11,'TOOLS','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL),(12,'CONSUMABLE','2025-07-28 16:01:09','2025-07-28 16:01:09',NULL,1,NULL,NULL);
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
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (11,'PCS','PIECES','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(12,'BOX','BOX','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(13,'KG','KILOGRAM','2025-07-28 15:51:37',NULL,'2025-07-28 15:51:37',NULL,NULL,NULL),(14,'M','METER','2025-07-28 15:51:38',NULL,'2025-07-28 15:51:38',NULL,NULL,NULL),(15,'LTR','LITER','2025-07-28 15:51:38',NULL,'2025-07-28 15:51:38',NULL,NULL,NULL);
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
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT '0',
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
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_sparepart`
--

LOCK TABLES `master_sparepart` WRITE;
/*!40000 ALTER TABLE `master_sparepart` DISABLE KEYS */;
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`) VALUES (53,'SPR-001','OIL FILTER','10-15W','Oil filter untuk mesin diesel',8,5,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(54,'SPR-002','AIR FILTER','Standard','Air filter untuk sistem udara',8,3,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(55,'SPR-003','FUEL FILTER','10 Micron','Fuel filter untuk sistem bahan bakar',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(56,'SPR-004','HYDRAULIC OIL','ISO VG 46','Hydraulic oil untuk sistem hidrolik',8,10,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(57,'SPR-005','ENGINE OIL','15W-40','Engine oil untuk mesin diesel',8,8,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(58,'SPR-006','BRAKE PAD','Standard','Brake pad untuk sistem rem',8,6,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(59,'SPR-007','SPARK PLUG','NGK BPR6ES','Spark plug untuk mesin bensin',8,12,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(60,'SPR-008','BELT TIMING','6PK-2000','Timing belt untuk mesin',8,2,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(61,'SPR-009','WATER PUMP','Standard','Water pump untuk sistem pendingin',8,1,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(62,'SPR-010','RADIATOR HOSE','32mm','Radiator hose untuk sistem pendingin',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(64,'12345','NI PART 1','','',8,0,27,NULL,NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21',NULL,1),(74,'XXXX','YYYYY','','',8,0,24,NULL,NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22',NULL,1);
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
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (9,'PT. SUPPLIER UTAMA','Jl. Industri Raya No. 123, Jakarta Utara','Jakarta Utara','DKI Jakarta','Indonesia','14120','021-555-0101','info@supplierutama.com','Budi Santoso','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(10,'CV. MITRA SEJAHTERA','Jl. Gatot Subroto No. 456, Jakarta Selatan','Jakarta Selatan','DKI Jakarta','Indonesia','12190','021-555-0202','contact@mitrasejahtera.co.id','Sari Dewi','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(11,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','Jakarta Pusat','DKI Jakarta','Indonesia','12190','021-555-0303','sales@sinarabadi.com','Ahmad Wijaya','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL),(12,'UD. BERKAH MAKMUR','Jl. Mangga Dua No. 321, Jakarta Barat','Jakarta Barat','DKI Jakarta','Indonesia','11230','021-555-0404','info@berkahmakmur.com','Linda Sari','2025-07-28 15:51:29',NULL,'2025-07-28 15:51:29',NULL,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=143 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2025_06_10_073203_create_permission_tables',1),(6,'2025_06_10_223825_create_configs_table',2),(7,'2025_06_11_223740_create_master_data_lokasi_table',3),(8,'2024_03_21_000001_create_master_satuan_table',4),(9,'2024_03_21_000002_create_master_unit_table',5),(11,'2025_06_11_234230_create_master_jenis_barang_table',7),(12,'2025_06_12_002923_create_master_posisi_barang_table',8),(15,'2025_06_12_003655_create_master_supplier_table',9),(16,'2025_06_12_010145_add_columns_to_master_posisi_barang_table',10),(17,'2025_06_12_010732_add_columns_to_master_supplier_table',11),(18,'2025_06_12_011434_create_master_status_order_list_table',12),(19,'2025_06_11_232356_create_master_merek_table',13),(20,'2025_06_12_230405_add_kode_merek_to_master_merek_table',14),(23,'2025_06_12_004929_update_existing_master_satuan_records',15),(24,'2025_06_12_231107_create_master_jenis_unit_table',15),(26,'2025_06_12_234024_add_deleted_at_to_master_unit_table',16),(27,'2025_06_12_233648_update_master_unit_table_add_foreign_keys',17),(28,'2025_06_12_234024_add_updated_by_to_master_jenis_unit_table',17),(29,'2025_06_13_003547_add_updated_by_to_master_unit_table',17),(30,'2025_06_13_003708_add_updated_by_to_master_unit_table',17),(31,'2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table',18),(32,'2025_06_13_004639_create_master_biaya_tambahan_table',19),(33,'2025_06_13_015049_add_biaya_tambahan_permissions',19),(34,'2025_06_13_031456_create_master_kelompok_table',20),(35,'2025_06_13_031457_add_kelompok_permissions',20),(36,'2025_06_13_032216_add_kelompok_permissions',21),(37,'2024_03_21_create_master_sparepart_table',22),(38,'2025_06_13_073433_create_activity_log_table',23),(39,'2025_06_13_073434_add_event_column_to_activity_log_table',23),(40,'2025_06_13_073435_add_batch_uuid_column_to_activity_log_table',23),(41,'2025_06_14_074302_remove_kode_supplier_from_master_supplier_table',24),(42,'2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table',25),(43,'2025_06_14_080827_update_sparepart_permission_name',26),(44,'2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table',27),(45,'2025_06_14_091609_add_user_tracking_to_master_tables',28),(46,'2025_06_14_092908_add_employee_fields_to_users_table',29),(47,'2025_06_14_095120_add_tracking_columns_to_users_table',30),(48,'2025_06_14_095318_add_deleted_at_to_users_table',31),(49,'2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table',32),(50,'2025_06_22_221129_create_permohonan_barang_table',33),(51,'221200_create_permohonan_barang_detail_table',34),(52,'2025_06_22_230627_add_signature_to_users_table',35),(53,'2025_06_23_001728_add_status_to_permohonan_barang_table',36),(54,'2025_06_23_003722_create_notifications_table',37),(55,'2025_01_15_000001_create_order_list_table',38),(56,'2025_01_15_000002_create_order_list_detail_table',38),(57,'2025_01_15_000003_create_order_list_work_order_table',38),(58,'2025_01_15_000004_create_order_list_po_table',38),(59,'2025_01_15_000005_add_unit_code_to_permohonan_barang_table',39),(60,'2025_01_15_000006_create_purchase_orders_table',40),(61,'2025_01_15_000007_create_purchase_order_details_table',40),(62,'2025_01_15_000008_create_purchase_order_order_list_table',40),(63,'2025_06_28_171048_create_permission_groups_table',41),(64,'2025_06_28_171140_add_group_id_to_permissions_table',42),(65,'2025_01_16_000001_add_lokasi_id_to_operational_tables',43),(66,'2025_06_27_111814_create_inventory_table',44),(67,'2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table',45),(68,'2025_06_28_221710_add_workflow_fields_to_order_list_table',46),(69,'2025_06_28_224136_update_permohonan_barang_status_enum',47),(70,'2025_06_29_000110_create_master_jabatan_table',48),(71,'2025_06_29_001007_update_users_table_add_jabatan_id',49),(72,'2025_06_29_010439_add_title_and_message_to_notifications_table',50),(73,'2025_06_29_010732_add_permohonan_barang_id_to_notifications_table',51),(74,'2025_06_29_011106_add_action_to_notifications_table',52),(75,'2025_06_29_011352_fix_notifications_id_autoincrement',53),(76,'2025_06_29_011700_make_data_nullable_in_notifications_table',54),(77,'2025_06_29_022424_fix_notifications_uuid_to_auto_increment',55),(78,'2025_06_29_024149_add_acknowledged_status_to_permohonan_barang',56),(79,'2025_06_29_025941_add_closed_fields_to_permohonan_barang_table',57),(80,'2025_06_29_030059_add_closed_status_to_permohonan_barang_enum',58),(81,'2025_06_29_102436_add_avatar_to_users_table',59),(82,'2025_06_29_103638_add_phone_and_alamat_to_users_table',60),(83,'2025_07_03_083523_remove_periode_bulan_from_permohonan_barang_table',61),(84,'2025_07_06_073042_remove_merek_jenis_satuan_from_sparepart_table',62),(85,'2025_07_06_075348_create_brands_table',63),(86,'2025_07_06_151550_update_master_unit_collation',64),(87,'2025_07_06_164540_create_item_groups_table',65),(88,'2025_07_06_164548_create_item_group_items_table',66),(89,'2025_07_06_165736_add_soft_deletes_and_user_tracking_to_item_groups_table',67),(90,'2025_07_06_170636_add_user_tracking_to_item_group_items_table',68),(91,'2025_07_06_184607_create_sparepart_interchanges_table',69),(92,'2025_07_06_185627_create_stock_outs_table',70),(93,'2025_07_06_185631_create_stock_out_items_table',71),(94,'2025_07_06_224846_add_satuan_id_to_permohonan_barang_detail_table',72),(95,'2025_07_06_234127_add_satuan_id_to_order_list_detail_table',73),(96,'2025_07_07_002930_create_inquiries_table',74),(97,'2025_07_07_002936_create_inquiry_details_table',75),(98,'2025_07_07_002945_create_inquiry_supplier_table',76),(99,'2025_07_08_173512_modify_master_sparepart_table_add_jenis_barang_remove_supplier_kelompok',77),(100,'2025_07_09_044241_remove_kode_merek_from_master_unit_table',78),(101,'2025_07_09_105424_add_feedback_fields_to_inquiry_supplier_table',79),(102,'2025_07_10_054633_add_feedback_fields_to_inquiry_suppliers_table',80),(103,'2025_07_12_030523_add_nama_satuan_to_purchase_order_details_table',81),(104,'2025_07_12_040440_add_acknowledged_fields_to_purchase_orders_table',82),(105,'2025_07_16_031734_make_order_list_fields_nullable_in_inquiry_details_table',83),(107,'2025_07_16_041955_create_inquiry_supplier_feedbacks_table',84),(108,'2025_07_16_035901_add_unit_fields_to_inquiries_table',85),(109,'2025_07_16_062053_add_financial_fields_to_purchase_orders_table',86),(110,'2025_07_16_063221_add_calculated_financial_fields_to_purchase_orders_table',87),(111,'2025_07_20_214420_create_purchase_order_biaya_tambahan_table',88),(112,'2025_07_20_222124_add_jenis_barang_to_purchase_orders_table',89),(113,'2025_07_21_004026_modify_sparepart_id_nullable_in_purchase_order_details',90),(114,'2025_07_21_083536_create_delivery_orders_table',91),(115,'2025_07_21_083720_create_delivery_order_details_table',92),(116,'2025_07_21_090801_create_goods_receipts_table',93),(117,'2025_07_21_090846_create_goods_receipt_details_table',94),(118,'2025_07_22_074406_add_cross_location_fields_to_delivery_orders_and_goods_receipts',95),(119,'2025_07_22_085408_create_purchase_invoices_table',96),(120,'2025_07_22_085449_create_purchase_invoice_details_table',97),(121,'2025_07_24_054043_add_attendance_to_purchase_orders_table',98),(122,'2025_07_24_082503_add_priority_to_permohonan_barang_table',99),(123,'2025_07_25_000003_add_delivery_location_to_purchase_orders',100),(124,'2025_07_25_000007_add_submitted_status_to_order_list',101),(125,'2025_07_25_000009_remove_lokasi_id_from_master_sparepart',102),(126,'2025_07_29_023309_add_order_list_id_to_delivery_orders_table',103),(127,'2025_07_29_023334_add_order_list_detail_id_to_delivery_order_details_table',104),(128,'2025_07_29_033555_update_goods_receipts_nullable_fields',105),(129,'2025_07_29_033831_update_goods_receipt_details_nullable_fields',106),(130,'2025_07_29_035408_add_processed_to_do_to_order_list_status_enum',107),(131,'2025_07_31_083816_update_pph23_to_percentage_in_purchase_orders_table',108),(132,'2025_08_04_033031_add_calculated_pph23_amount_to_purchase_orders_table',109),(133,'2025_08_10_100302_create_role_locations_table',110),(134,'2025_08_10_100816_add_display_name_and_description_to_roles_table',111),(135,'2025_08_10_200000_add_status_and_fields_to_stock_outs_table',112),(136,'2025_08_10_224811_make_kelompok_id_nullable_in_stock_outs_table',113),(137,'2025_08_10_225433_add_satuan_id_to_stock_out_items_table',114),(138,'2025_08_13_100740_add_unit_id_to_stock_outs_table',115),(139,'2025_08_13_101054_add_lokasi_id_to_master_unit_table',116),(140,'2025_08_14_063539_add_is_non_inventory_to_master_sparepart_table',117),(141,'2025_08_14_063559_add_non_inventory_fields_to_order_list_detail_table',118),(142,'2025_08_14_094705_add_non_inventory_fields_to_purchase_order_details_table',119);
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
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (1,'App\\Models\\User',1),(12,'App\\Models\\User',24),(12,'App\\Models\\User',25),(12,'App\\Models\\User',26),(13,'App\\Models\\User',27),(13,'App\\Models\\User',28),(13,'App\\Models\\User',29);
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` (`id`, `title`, `message`, `lokasi_id`, `type`, `permohonan_barang_id`, `action`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES (3,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/5\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk pergantian sparepart mesin produksi\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 5, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-07-28 17:57:54','2025-07-28 17:57:54'),(4,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/5\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk pergantian sparepart mesin produksi\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 5, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-07-28 17:57:54','2025-07-28 17:57:54'),(5,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/6\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 6, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-07-28 20:48:18','2025-07-28 20:48:18'),(6,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/6\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit EXCAVATOR KOMATSU PC200 (EXCA-001)\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 6, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-07-28 20:48:18','2025-07-28 20:48:18'),(7,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/7\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"requested_by\": \"Rudi Hermawan\", \"work_order_id\": 7, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-07-29 12:13:18','2025-07-29 12:13:18'),(8,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',27,'{\"url\": \"https://wms.test/work-order/7\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Rudi Hermawan dan menunggu approval Anda.\", \"keperluan\": \"Permintaan barang untuk unit WHEEL LOADER KOMATSU WA500 (LOADER-001)\", \"requested_by\": \"Rudi Hermawan\", \"work_order_id\": 7, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-07-29 12:13:18','2025-07-29 12:13:18'),(9,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/8\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Keperluan Perbaikan Excavator di Cikarang\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 8, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-08-03 16:20:50','2025-08-03 16:20:50'),(10,'Work Order Baru Menunggu Approval','Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/8\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0001/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Keperluan Perbaikan Excavator di Cikarang\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 8, \"work_order_number\": \"0001/WO-CAB/25\"}',NULL,'2025-08-03 16:20:50','2025-08-03 16:20:50'),(11,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/9\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk Perbaikan Jalan\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 9, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-08-03 17:06:48','2025-08-03 17:06:48'),(12,'Work Order Baru Menunggu Approval','Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/9\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0002/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Untuk Perbaikan Jalan\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 9, \"work_order_number\": \"0002/WO-CAB/25\"}',NULL,'2025-08-03 17:06:48','2025-08-03 17:06:48'),(13,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',29,'{\"url\": \"https://wms.test/work-order/10\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Order buat project cikarang\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 10, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-08-03 17:08:58','2025-08-03 17:08:58'),(14,'Work Order Baru Menunggu Approval','Work Order 0003/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.',19,'work_order',NULL,'submitted','App\\Models\\User',28,'{\"url\": \"https://wms.test/work-order/10\", \"type\": \"submitted\", \"status\": \"submitted\", \"message\": \"Work Order 0003/WO-CAB/25 telah di-submit oleh Sari Dewi dan menunggu approval Anda.\", \"keperluan\": \"Order buat project cikarang\", \"requested_by\": \"Sari Dewi\", \"work_order_id\": 10, \"work_order_number\": \"0003/WO-CAB/25\"}',NULL,'2025-08-03 17:08:58','2025-08-03 17:08:58');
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list`
--

LOCK TABLES `order_list` WRITE;
/*!40000 ALTER TABLE `order_list` DISABLE KEYS */;
INSERT INTO `order_list` (`id`, `lokasi_id`, `nomor_ol`, `unit_code`, `unit_name`, `serial_number`, `category`, `status`, `tanggal_ol`, `masa_aktif`, `keterangan`, `cancelled_reason`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (24,19,'0001/OL-CAB/25','EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200','normal','submitted','2025-08-14','2025-09-03',NULL,NULL,27,NULL,NULL,'2025-08-13 22:58:44','2025-08-13 22:58:44',NULL),(25,19,'0002/OL-CAB/25','EXCA-002','EXCAVATOR KOMATSU PC300','SN002-KOM-PC300','urgent','draft','2025-08-14','2025-09-03',NULL,NULL,27,NULL,NULL,'2025-08-14 01:56:13','2025-08-14 01:56:13',NULL),(28,19,'0003/OL-CAB/25','EXCA-001','EXCAVATOR KOMATSU PC200','SN001-KOM-PC200','urgent','submitted','2025-08-14','2025-09-03',NULL,NULL,27,27,NULL,'2025-08-14 02:13:21','2025-08-14 02:42:42',NULL);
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
  `manual_nomor_part` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_part` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_merek` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_detail`
--

LOCK TABLES `order_list_detail` WRITE;
/*!40000 ALTER TABLE `order_list_detail` DISABLE KEYS */;
INSERT INTO `order_list_detail` (`id`, `order_list_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `satuan_id`, `jumlah_permintaan`, `qty_po`, `keterangan`, `is_non_inventory`, `manual_nomor_part`, `manual_nama_part`, `manual_nama_merek`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (53,24,53,'SPR-001','OIL FILTER','-',12,10,10,'Ket Item WO 20250814.01',0,NULL,NULL,NULL,27,NULL,NULL,'2025-08-13 22:58:44','2025-08-13 23:01:19',NULL),(54,25,54,'SPR-002','AIR FILTER','-',12,5,0,NULL,0,NULL,NULL,NULL,27,NULL,NULL,'2025-08-14 01:56:13','2025-08-14 01:56:13',NULL),(55,28,64,'12345','NI PART 1','-',12,10,0,NULL,1,NULL,NULL,NULL,27,NULL,NULL,'2025-08-14 02:13:21','2025-08-14 02:42:35','2025-08-14 02:42:35'),(56,28,64,'12345','NI PART 1','-',12,10,0,'ok',1,NULL,NULL,NULL,27,NULL,NULL,'2025-08-14 02:42:35','2025-08-14 02:42:42','2025-08-14 02:42:42'),(57,28,64,'12345','NI PART 1','-',12,10,10,'ok',1,NULL,NULL,NULL,27,NULL,NULL,'2025-08-14 02:42:42','2025-08-14 03:14:23',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_work_order`
--

LOCK TABLES `order_list_work_order` WRITE;
/*!40000 ALTER TABLE `order_list_work_order` DISABLE KEYS */;
INSERT INTO `order_list_work_order` (`id`, `order_list_id`, `permohonan_barang_id`, `created_at`, `updated_at`) VALUES (20,24,29,NULL,NULL),(21,25,30,NULL,NULL);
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
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (1,'dashboard','Dashboard','Dashboard dan laporan utama sistem','home',1,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(2,'user_management','Manajemen User','Pengelolaan user, role, dan permission','users',2,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(3,'operations','Operasi','Work Order, Order List, dan Purchase Order','clipboard',3,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(4,'inventory','Inventory','Pengelolaan inventory dan sparepart','package',4,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(5,'master_data','Master Data','Data master sistem (lokasi, unit, supplier, dll)','database',5,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(6,'system','Sistem','Pengaturan sistem dan aktivitas','settings',6,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(7,'legacy','Legacy','Permission lama yang belum dikelompokkan','archive',99,'2025-06-28 16:17:11','2025-06-28 16:17:11');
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
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (1,'view_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(2,'create_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(3,'edit_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(4,'delete_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(5,'view_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(6,'create_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(7,'edit_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(8,'delete_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(9,'view_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(10,'create_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(11,'edit_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(12,'delete_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(13,'view_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(14,'create_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(15,'edit_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(16,'delete_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(17,'view_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(18,'create_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(19,'edit_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(20,'delete_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(22,'manage_configs','web',6,'2025-06-10 15:41:02','2025-07-06 12:12:05'),(23,'view_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(24,'create_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(25,'edit_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(26,'delete_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(27,'view_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(28,'create_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(29,'edit_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(30,'delete_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(31,'view_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(32,'create_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(33,'edit_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(34,'delete_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(35,'view_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(36,'create_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(37,'edit_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(38,'delete_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(39,'view_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(40,'create_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(41,'edit_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(42,'delete_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(43,'view_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(44,'create_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(45,'edit_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(46,'delete_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(47,'view_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(48,'create_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(49,'edit_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(50,'delete_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(51,'view_dashboard','web',1,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(52,'view_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(53,'edit_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(54,'view_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(55,'create_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(56,'edit_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(57,'delete_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(58,'view_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(59,'create_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(60,'edit_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(61,'delete_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(66,'view_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(67,'create_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(68,'edit_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(69,'delete_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(74,'view_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(75,'create_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(76,'edit_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(77,'delete_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(78,'view_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(79,'create_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(80,'edit_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(81,'delete_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(82,'view_activities','web',6,'2025-06-13 01:05:47','2025-07-06 12:12:05'),(83,'view_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(84,'create_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(85,'edit_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(86,'delete_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(87,'view_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(88,'create_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(89,'edit_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(90,'delete_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(91,'acknowledge_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(92,'approve_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(93,'view_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(94,'create_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(95,'edit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(96,'delete_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(97,'submit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(98,'cancel_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(99,'close_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(100,'add_po_info_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(101,'purchase-order-list','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(102,'purchase-order-create','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(103,'purchase-order-edit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(104,'purchase-order-delete','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(105,'purchase-order-approve','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(106,'purchase-order-submit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(107,'purchase-order-process','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(108,'purchase-order-close','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(109,'purchase-order-cancel','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(111,'submit_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(112,'close_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(113,'cancel_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(114,'reject_work_order','web',3,'2025-06-28 16:27:59','2025-06-28 16:27:59'),(115,'view_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(116,'create_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(117,'edit_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(118,'delete_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(119,'create_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(120,'view_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(121,'edit_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(122,'acknowledge_order_list','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(123,'acknowledge_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(124,'approve_order_list','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(125,'approve_purchase_order','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(126,'view_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(127,'create_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(128,'edit_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(129,'delete_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(130,'view_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(131,'create_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(132,'edit_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(133,'delete_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(134,'view_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(135,'create_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(136,'edit_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(137,'delete_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(138,'view_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(139,'create_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(140,'edit_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(141,'delete_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(142,'view_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(143,'create_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(144,'edit_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(145,'delete_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(146,'purchase-order-acknowledge','web',3,'2025-07-11 21:05:54','2025-07-11 21:05:54'),(147,'delivery-order-list','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(148,'delivery-order-create','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(149,'delivery-order-edit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(150,'delivery-order-delete','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(151,'delivery-order-submit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(152,'delivery-order-acknowledge','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(153,'delivery-order-approve','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(154,'delivery-order-process','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(155,'goods-receipt-list','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(156,'goods-receipt-create','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(157,'goods-receipt-edit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(158,'goods-receipt-delete','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(159,'goods-receipt-submit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(160,'goods-receipt-acknowledge','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(161,'goods-receipt-approve','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(162,'goods-receipt-process','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(171,'purchase-invoice-list','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(172,'purchase-invoice-create','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(173,'purchase-invoice-edit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(174,'purchase-invoice-delete','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(175,'purchase-invoice-submit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(176,'purchase-invoice-acknowledge','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(177,'purchase-invoice-approve','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(178,'purchase-invoice-pay','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(179,'view_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(180,'create_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(181,'edit_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(182,'delete_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(183,'approve_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(184,'submit_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(185,'process_purchase_invoice','web',NULL,'2025-07-28 15:40:51','2025-07-28 15:40:51');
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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang`
--

LOCK TABLES `permohonan_barang` WRITE;
/*!40000 ALTER TABLE `permohonan_barang` DISABLE KEYS */;
INSERT INTO `permohonan_barang` (`id`, `lokasi_id`, `tanggal_periode`, `keperluan`, `priority`, `nomor_permohonan`, `requested_by`, `requested_by_user_id`, `requested_at`, `acknowledged_by`, `acknowledged_by_user_id`, `acknowledged_at`, `approved_by`, `approved_by_user_id`, `approved_at`, `closed_by`, `closed_at`, `status`, `unit_code`, `cancelled_reason`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (29,19,'2025-08-14','Keperluan WO 20250814.01','normal','0001/WO-CAB/25','Sari Dewi',27,'2025-08-13 22:57:59','Sari Dewi',27,'2025-08-13 22:58:06','Sari Dewi',27,'2025-08-13 22:58:13',NULL,NULL,'approved','EXCA-001',NULL,27,27,NULL,'2025-08-13 22:57:47','2025-08-13 22:58:13',NULL),(30,19,'2025-08-14','Permintaan barang untuk unit EXCAVATOR KOMATSU PC300 (EXCA-002)','urgent','0002/WO-CAB/25','Sari Dewi',27,'2025-08-14 01:54:13','Sari Dewi',27,'2025-08-14 01:54:21','Sari Dewi',27,'2025-08-14 01:54:27',NULL,NULL,'approved','EXCA-002',NULL,27,27,NULL,'2025-08-14 01:54:13','2025-08-14 01:54:27',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang_detail`
--

LOCK TABLES `permohonan_barang_detail` WRITE;
/*!40000 ALTER TABLE `permohonan_barang_detail` DISABLE KEYS */;
INSERT INTO `permohonan_barang_detail` (`id`, `permohonan_id`, `no_item`, `sparepart_id`, `satuan_id`, `nomor_part`, `nama_part`, `nama_merek`, `sisa_barang`, `jumlah_permintaan`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (35,29,2,53,12,'SPR-001','OIL FILTER','-',0,10,'Ket Item WO 20250814.01',27,NULL,NULL,'2025-08-13 22:57:47','2025-08-13 22:57:59','2025-08-13 22:57:59'),(36,29,2,53,12,'SPR-001','OIL FILTER','-',0,10,'Ket Item WO 20250814.01',27,NULL,NULL,'2025-08-13 22:57:59','2025-08-13 22:57:59',NULL),(37,30,2,54,12,'SPR-002','AIR FILTER','-',0,5,NULL,27,NULL,NULL,'2025-08-14 01:54:14','2025-08-14 01:54:14',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_biaya_tambahan`
--

LOCK TABLES `purchase_order_biaya_tambahan` WRITE;
/*!40000 ALTER TABLE `purchase_order_biaya_tambahan` DISABLE KEYS */;
INSERT INTO `purchase_order_biaya_tambahan` (`id`, `purchase_order_id`, `master_biaya_tambahan_id`, `nama_biaya`, `nominal`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (57,42,10,'ASURANSI',1000.00,NULL,24,NULL,'2025-08-13 23:01:19','2025-08-13 23:11:10','2025-08-13 23:11:10'),(58,42,10,'ASURANSI',1000.00,NULL,24,NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10',NULL);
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
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT '0',
  `manual_nomor_part` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_part` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manual_nama_merek` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_details`
--

LOCK TABLES `purchase_order_details` WRITE;
/*!40000 ALTER TABLE `purchase_order_details` DISABLE KEYS */;
INSERT INTO `purchase_order_details` (`id`, `purchase_order_id`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `nama_satuan`, `qty_requested`, `qty_ordered`, `unit_price`, `total_price`, `keterangan`, `is_non_inventory`, `manual_nomor_part`, `manual_nama_part`, `manual_nama_merek`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (79,42,53,'SPR-001','OIL FILTER','CATERPILLAR','BOX',10,10,1000000.00,10000000.00,'Ket PO 20250814.01',0,NULL,NULL,NULL,24,NULL,NULL,'2025-08-13 23:01:19','2025-08-13 23:11:10','2025-08-13 23:11:10'),(80,42,53,'SPR-001','OIL FILTER','CATERPILLAR','BOX',10,10,1000000.00,10000000.00,'Ket PO 20250814.01',0,NULL,NULL,NULL,24,NULL,NULL,'2025-08-13 23:11:10','2025-08-13 23:11:10',NULL),(81,43,64,'12345','NI PART 1','HITACHI','BOX',10,10,100000.00,1000000.00,NULL,0,NULL,NULL,NULL,24,NULL,NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23',NULL),(82,44,74,'XXXX','YYYYY','CATERPILLAR','BOX',10,10,100000.00,1000000.00,NULL,1,NULL,NULL,NULL,24,NULL,NULL,'2025-08-14 03:20:22','2025-08-14 03:46:22','2025-08-14 03:46:22'),(83,44,74,'XXXX','YYYYY','CATERPILLAR','BOX',10,10,100000.00,1000000.00,NULL,1,NULL,NULL,NULL,24,NULL,NULL,'2025-08-14 03:46:22','2025-08-14 03:46:22',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_order_list`
--

LOCK TABLES `purchase_order_order_list` WRITE;
/*!40000 ALTER TABLE `purchase_order_order_list` DISABLE KEYS */;
INSERT INTO `purchase_order_order_list` (`id`, `purchase_order_id`, `order_list_id`, `created_at`, `updated_at`) VALUES (10,42,24,NULL,NULL),(11,43,28,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_orders`
--

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
INSERT INTO `purchase_orders` (`id`, `lokasi_id`, `delivery_location_id`, `nomor_po`, `supplier_id`, `jenis_barang_id`, `is_manual_input`, `supplier_name`, `supplier_address`, `supplier_phone`, `supplier_email`, `tanggal_po`, `tanggal_dibutuhkan`, `status`, `priority`, `keterangan`, `remarks`, `payment_remarks`, `attendance`, `ppn_percentage`, `pph23_percentage`, `discount_percentage`, `discount_amount`, `calculated_subtotal`, `calculated_discount_total`, `calculated_subtotal_after_discount`, `calculated_ppn_amount`, `calculated_pph23_amount`, `calculated_grand_total`, `rejection_reason`, `total_amount`, `currency`, `created_by`, `updated_by`, `deleted_by`, `approved_by`, `approved_at`, `acknowledged_by`, `acknowledged_at`, `rejected_by`, `rejected_at`, `created_at`, `updated_at`, `deleted_at`) VALUES (42,18,18,'0001/PO-ADG/08/25',11,12,0,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-08-14','2025-08-21','draft','normal','Keterangan PO 20250814.01','Remark PO 20250814.01','Remark PO 20250814.01',NULL,12.00,1.00,1.00,1000.00,10000000.00,101000.00,9899000.00,1088890.00,98990.00,11087880.00,NULL,10000000.00,'IDR',24,24,NULL,24,'2025-08-13 23:13:30',24,'2025-08-13 23:11:40',NULL,NULL,'2025-08-13 23:01:19','2025-08-13 23:14:30',NULL),(43,18,18,'0002/PO-ADG/08/25',11,12,0,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-08-14','2025-08-21','draft','urgent',NULL,NULL,NULL,NULL,0.00,0.00,0.00,0.00,1000000.00,0.00,1000000.00,0.00,0.00,1000000.00,NULL,1000000.00,'IDR',24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-08-14 03:14:23','2025-08-14 03:14:23',NULL),(44,18,18,'0003/PO-ADG/08/25',11,12,0,'PT. SINAR ABADI','Jl. Sudirman No. 789, Jakarta Pusat','021-555-0303','sales@sinarabadi.com','2025-08-14','2025-08-21','draft','normal',NULL,NULL,NULL,NULL,12.00,0.00,0.00,0.00,1000000.00,0.00,1000000.00,110000.00,0.00,1110000.00,NULL,1000000.00,'IDR',24,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-08-14 03:20:22','2025-08-14 03:46:22',NULL);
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
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(66,1),(67,1),(68,1),(69,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(98,1),(99,1),(100,1),(101,1),(102,1),(103,1),(104,1),(105,1),(106,1),(107,1),(108,1),(109,1),(115,1),(116,1),(117,1),(118,1),(126,1),(127,1),(128,1),(129,1),(130,1),(131,1),(132,1),(133,1),(134,1),(135,1),(136,1),(137,1),(138,1),(139,1),(140,1),(141,1),(142,1),(143,1),(144,1),(145,1),(147,1),(148,1),(149,1),(150,1),(151,1),(152,1),(153,1),(154,1),(155,1),(156,1),(157,1),(158,1),(159,1),(160,1),(161,1),(162,1),(171,1),(172,1),(173,1),(174,1),(175,1),(176,1),(177,1),(178,1),(22,12),(23,12),(24,12),(25,12),(26,12),(27,12),(28,12),(29,12),(30,12),(31,12),(32,12),(33,12),(34,12),(35,12),(36,12),(37,12),(38,12),(39,12),(40,12),(41,12),(42,12),(43,12),(44,12),(45,12),(46,12),(47,12),(48,12),(49,12),(50,12),(51,12),(58,12),(59,12),(60,12),(61,12),(66,12),(67,12),(68,12),(69,12),(74,12),(75,12),(76,12),(77,12),(78,12),(79,12),(80,12),(81,12),(82,12),(83,12),(84,12),(85,12),(86,12),(101,12),(102,12),(103,12),(104,12),(105,12),(106,12),(107,12),(108,12),(109,12),(119,12),(120,12),(121,12),(123,12),(125,12),(126,12),(127,12),(128,12),(129,12),(142,12),(143,12),(144,12),(145,12),(146,12),(147,12),(148,12),(149,12),(150,12),(151,12),(152,12),(153,12),(154,12),(155,12),(156,12),(157,12),(158,12),(159,12),(160,12),(161,12),(162,12),(23,13),(27,13),(31,13),(35,13),(39,13),(43,13),(47,13),(51,13),(58,13),(74,13),(78,13),(82,13),(87,13),(88,13),(89,13),(90,13),(91,13),(92,13),(93,13),(94,13),(95,13),(96,13),(98,13),(99,13),(100,13),(111,13),(112,13),(113,13),(115,13),(116,13),(117,13),(118,13),(138,13),(139,13),(140,13),(141,13),(147,13),(148,13),(149,13),(150,13),(151,13),(152,13),(153,13),(154,13),(155,13),(156,13),(157,13),(158,13),(159,13),(160,13),(161,13),(162,13);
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_locations`
--

LOCK TABLES `role_locations` WRITE;
/*!40000 ALTER TABLE `role_locations` DISABLE KEYS */;
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (3,13,19,NULL,NULL),(7,1,18,NULL,NULL),(8,1,19,NULL,NULL),(11,12,18,NULL,NULL),(12,12,19,NULL,NULL);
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
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `nomor_barang_keluar` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `kelompok_id` bigint unsigned DEFAULT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `lokasi_id` bigint unsigned NOT NULL,
  `keterangan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`) VALUES (1,'Super Admin','admin@admin.com',NULL,NULL,'2025-06-10 08:16:26','$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy','TWhbNnIn3WcUqdjpuHgTW0UXDXAAeIg0PsXrshVPci6GpP6UAZu1XBc9wSas',NULL,NULL,NULL,'2025-06-10 08:16:26','2025-07-28 15:55:22','SPV',17,18,1,'signatures/mOjrf8B4pwpUGd72yg0N8Z6PqxgNuAbWAYkVTjda.png','avatars/brvOm9jMIA3BXxrsAR5BmLcQKpn98PTbTNoS6vml.png',NULL),(24,'Budi Santoso','budi.santoso@company.com',NULL,NULL,NULL,'$2y$10$BTmmpi4WCe.ElX6XRGK15eqoESbGwDb2sWoE48.jdgxGlfWEbd6Cy',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Manager HO',12,18,1,NULL,NULL,NULL),(25,'Ahmad Wijaya','ahmad.wijaya@company.com',NULL,NULL,NULL,'$2y$10$xv0lIYibWmVGZQ.JxSXi8uEh9hRrIauoDplifImCW9NwDXlwjkxYK',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff PO',19,18,0,NULL,NULL,NULL),(26,'Dewi Kartika','dewi.kartika@company.com',NULL,NULL,NULL,'$2y$10$0zFhyYoySt3qToYz0ofQTOFARhCO4hsSzOSHoKOO.Temh818rRmv6',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff Inquiry',15,18,0,NULL,NULL,NULL),(27,'Sari Dewi','sari.dewi@company.com',NULL,NULL,NULL,'$2y$10$BGoJaW8SxKTxw6TfmqEp4eZEJ2LwGZeFFtUfxml6Qek41.Rh462My',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Supervisor Site',13,19,1,NULL,NULL,NULL),(28,'Rudi Hermawan','rudi.hermawan@company.com',NULL,NULL,NULL,'$2y$10$wl3N/3GMOTdUQLpIquy9Du2tRYaHLbC6wVXUXPCej3hij1dTbs0V.',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff WO',15,19,0,NULL,NULL,NULL),(29,'Linda Sari','linda.sari@company.com',NULL,NULL,NULL,'$2y$10$cWss3wLooY7qO5RWMGPh9.wUhTeNsf28XjWicmMllz1jVYt/JbrsC',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff OL',15,19,0,NULL,NULL,NULL);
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

-- Dump completed on 2025-08-14 10:47:46
