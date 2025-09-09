mysqldump: [Warning] Using a password on the command line interface can be insecure.
-- MySQL dump 10.13  Distrib 8.0.23, for macos10.15 (x86_64)
--
-- Host: 127.0.0.1    Database: db_wms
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
) ENGINE=InnoDB AUTO_INCREMENT=1749 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (891,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',38,'App\\Models\\User',1,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 31, \"jumlah_permintaan\": 5}}',NULL,'2025-08-18 06:13:32','2025-08-18 06:13:32'),(893,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',39,'App\\Models\\User',1,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"AIR FILTER\", \"keterangan\": \"Partial\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 32, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:14:00','2025-08-18 06:14:00'),(895,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',40,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": \"Full\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 33, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:19:04','2025-08-18 06:19:04'),(897,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',41,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"SPARK PLUG\", \"keterangan\": \"Partial\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sisa_barang\": 0, \"sparepart_id\": 59, \"permohonan_id\": 34, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:19:39','2025-08-18 06:19:39'),(899,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',42,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"SPARK PLUG\", \"keterangan\": \"Partial\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sisa_barang\": 0, \"sparepart_id\": 59, \"permohonan_id\": 34, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:19:50','2025-08-18 06:19:50'),(903,NULL,'default','created','App\\Models\\OrderListDetail','created',58,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"SPARK PLUG\", \"satuan_id\": 12, \"keterangan\": \"Partial\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sparepart_id\": 59, \"order_list_id\": 29, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:21:54','2025-08-18 06:21:54'),(905,NULL,'default','created','App\\Models\\OrderListDetail','created',59,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"SPARK PLUG\", \"satuan_id\": 12, \"keterangan\": \"Partial\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-007\", \"sparepart_id\": 59, \"order_list_id\": 29, \"jumlah_permintaan\": 10}}',NULL,'2025-08-18 06:22:56','2025-08-18 06:22:56'),(907,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',84,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-007\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 59, \"qty_requested\": 10, \"purchase_order_id\": 45}}',NULL,'2025-08-18 06:26:39','2025-08-18 06:26:39'),(909,NULL,'default','updated','App\\Models\\OrderListDetail','updated',59,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-08-18 06:26:39','2025-08-18 06:26:39'),(923,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',75,'App\\Models\\User',24,'{\"attributes\": {\"id\": 75, \"nama_part\": \"KOMPAS DIGITAL\", \"created_at\": \"2025-08-18T06:39:32.000000Z\", \"created_by\": 24, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"12345678\", \"updated_at\": \"2025-08-18T06:39:32.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32'),(924,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',85,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"KOMPAS DIGITAL\", \"keterangan\": null, \"nama_merek\": \"VOLVO\", \"nomor_part\": \"12345678\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 2, \"total_price\": \"2000000.00\", \"sparepart_id\": 75, \"qty_requested\": 2, \"purchase_order_id\": 46}}',NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32'),(926,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',76,'App\\Models\\User',24,'{\"attributes\": {\"id\": 76, \"nama_part\": \"METERAN DIGITAL\", \"created_at\": \"2025-08-18T06:39:32.000000Z\", \"created_by\": 24, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"12345679\", \"updated_at\": \"2025-08-18T06:39:32.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32'),(927,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',86,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"METERAN DIGITAL\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"12345679\", \"unit_price\": \"200000.00\", \"qty_ordered\": 6, \"total_price\": \"1200000.00\", \"sparepart_id\": 76, \"qty_requested\": 6, \"purchase_order_id\": 46}}',NULL,'2025-08-18 06:39:33','2025-08-18 06:39:33'),(932,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',87,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"KOMPAS DIGITAL\", \"keterangan\": null, \"nama_merek\": \"VOLVO\", \"nomor_part\": \"12345678\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 2, \"total_price\": \"2000000.00\", \"sparepart_id\": 75, \"qty_requested\": 2, \"purchase_order_id\": 46}}',NULL,'2025-08-18 06:39:50','2025-08-18 06:39:50'),(934,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',88,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"METERAN DIGITAL\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"12345679\", \"unit_price\": \"200000.00\", \"qty_ordered\": 6, \"total_price\": \"1200000.00\", \"sparepart_id\": 76, \"qty_requested\": 6, \"purchase_order_id\": 46}}',NULL,'2025-08-18 06:39:50','2025-08-18 06:39:50'),(947,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',77,'App\\Models\\User',27,'{\"attributes\": {\"id\": 77, \"nama_part\": \"SEPATU SAFETY\", \"created_at\": \"2025-08-18T06:53:15.000000Z\", \"created_by\": 27, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"1767123\", \"updated_at\": \"2025-08-18T06:53:15.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15'),(948,NULL,'default','created','App\\Models\\OrderListDetail','created',60,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"SEPATU SAFETY\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"1767123\", \"sparepart_id\": 77, \"order_list_id\": 30, \"jumlah_permintaan\": 5}}',NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15'),(949,NULL,'master_sparepart','created','App\\Models\\Sparepart','created',78,'App\\Models\\User',27,'{\"attributes\": {\"id\": 78, \"nama_part\": \"SENDAL SAFETY\", \"created_at\": \"2025-08-18T06:53:15.000000Z\", \"created_by\": 27, \"deleted_at\": null, \"deleted_by\": null, \"nomor_part\": \"7887123\", \"updated_at\": \"2025-08-18T06:53:15.000000Z\", \"updated_by\": null, \"jenis_barang_id\": 8, \"is_non_inventory\": true, \"peringatan_stock\": 0, \"ukuran_sparepart\": \"\", \"description_sparepart\": \"\"}}',NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15'),(950,NULL,'default','created','App\\Models\\OrderListDetail','created',61,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"SENDAL SAFETY\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"7887123\", \"sparepart_id\": 78, \"order_list_id\": 30, \"jumlah_permintaan\": 5}}',NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15'),(952,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',52,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nomor_part\": \"SPR-007\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 59, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 33, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-18 07:16:39','2025-08-18 07:16:39'),(955,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',89,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-007\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 59, \"qty_requested\": 10, \"purchase_order_id\": 47}}',NULL,'2025-08-18 07:30:06','2025-08-18 07:30:06'),(958,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',84,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\"}, \"attributes\": {\"unit_price\": \"120000.00\", \"qty_ordered\": 15, \"total_price\": \"1800000.00\"}}',NULL,'2025-08-18 07:54:32','2025-08-18 07:54:32'),(966,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',52,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 10, \"qty_received\": 10, \"qty_inspected\": 10}}',NULL,'2025-08-18 08:02:11','2025-08-18 08:02:11'),(967,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',52,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-18 08:02:11','2025-08-18 08:02:11'),(968,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',52,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"1000000.00\"}}',NULL,'2025-08-18 08:02:11','2025-08-18 08:02:11'),(970,NULL,'default','updated','App\\Models\\Inventory','updated',189,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-08-18 08:02:11','2025-08-18 08:02:11'),(971,NULL,'default','Added 10 stock to inventory','App\\Models\\Inventory',NULL,189,'App\\Models\\User',24,'[]',NULL,'2025-08-18 08:02:11','2025-08-18 08:02:11'),(974,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',53,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nomor_part\": \"SPR-007\", \"unit_price\": \"120000.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 59, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 34, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-18 08:12:49','2025-08-18 08:12:49'),(981,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',53,'App\\Models\\User',24,'{\"old\": {\"qty_accepted\": 0, \"qty_received\": 0, \"qty_inspected\": 0}, \"attributes\": {\"qty_accepted\": 5, \"qty_received\": 5, \"qty_inspected\": 5}}',NULL,'2025-08-18 08:13:05','2025-08-18 08:13:05'),(982,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',53,'App\\Models\\User',24,'{\"old\": {\"inspection_status\": \"pending\"}, \"attributes\": {\"inspection_status\": \"passed\"}}',NULL,'2025-08-18 08:13:05','2025-08-18 08:13:05'),(983,NULL,'default','updated','App\\Models\\GoodsReceiptDetail','updated',53,'App\\Models\\User',24,'{\"old\": {\"total_price\": \"0.00\"}, \"attributes\": {\"total_price\": \"600000.00\"}}',NULL,'2025-08-18 08:13:05','2025-08-18 08:13:05'),(985,NULL,'default','updated','App\\Models\\Inventory','updated',189,'App\\Models\\User',24,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-08-18 08:13:05','2025-08-18 08:13:05'),(986,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,189,'App\\Models\\User',24,'[]',NULL,'2025-08-18 08:13:05','2025-08-18 08:13:05'),(989,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',90,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"BELT TIMING\", \"keterangan\": null, \"nama_merek\": \"VOLVO\", \"nomor_part\": \"SPR-008\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 60, \"qty_requested\": 0, \"purchase_order_id\": 48}}',NULL,'2025-08-18 08:22:52','2025-08-18 08:22:52'),(991,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',91,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"NI PART 1\", \"keterangan\": null, \"nama_merek\": \"KOMATSU\", \"nomor_part\": \"12345\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"sparepart_id\": 64, \"qty_requested\": 0, \"purchase_order_id\": 48}}',NULL,'2025-08-18 08:22:52','2025-08-18 08:22:52'),(1004,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',54,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"KOMPAS DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345678\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 2, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 75, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 35, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-18 11:29:02','2025-08-18 11:29:02'),(1005,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',55,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"METERAN DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345679\", \"unit_price\": \"200000.00\", \"qty_ordered\": 6, \"total_price\": \"0.00\", \"qty_accepted\": 0, \"qty_received\": 0, \"qty_rejected\": 0, \"sparepart_id\": 76, \"qty_delivered\": 0, \"qty_inspected\": 0, \"goods_receipt_id\": 35, \"inspection_notes\": null, \"inspection_status\": \"pending\"}}',NULL,'2025-08-18 11:29:02','2025-08-18 11:29:02'),(1009,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',56,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nomor_part\": \"SPR-007\", \"unit_price\": \"120000.00\", \"qty_ordered\": 15, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 59, \"qty_delivered\": 0, \"goods_receipt_id\": 37}}',NULL,'2025-08-18 11:58:50','2025-08-18 11:58:50'),(1018,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',59,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"KOMPAS DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345678\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 2, \"total_price\": \"2000000.00\", \"qty_received\": 2, \"sparepart_id\": 75, \"qty_delivered\": 0, \"goods_receipt_id\": 40}}',NULL,'2025-08-18 12:11:12','2025-08-18 12:11:12'),(1019,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',60,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"METERAN DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345679\", \"unit_price\": \"200000.00\", \"qty_ordered\": 6, \"total_price\": \"1200000.00\", \"qty_received\": 6, \"sparepart_id\": 76, \"qty_delivered\": 0, \"goods_receipt_id\": 40}}',NULL,'2025-08-18 12:11:12','2025-08-18 12:11:12'),(1024,NULL,'default','created','App\\Models\\Inventory','created',208,'App\\Models\\User',24,'{\"attributes\": {\"unit\": \"PIECES\", \"quantity\": 2, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 0, \"keterangan\": \"Auto created from GR: 0002/GR-HO/08/25\", \"sparepart_id\": 75}}',NULL,'2025-08-18 12:42:04','2025-08-18 12:42:04'),(1025,NULL,'default','created','App\\Models\\Inventory','created',209,'App\\Models\\User',24,'{\"attributes\": {\"unit\": \"PIECES\", \"quantity\": 6, \"lokasi_id\": 18, \"max_stock\": null, \"min_stock\": 0, \"keterangan\": \"Auto created from GR: 0002/GR-HO/08/25\", \"sparepart_id\": 76}}',NULL,'2025-08-18 12:42:04','2025-08-18 12:42:04'),(1030,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',61,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"BELT TIMING\", \"keterangan\": null, \"nomor_part\": \"SPR-008\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 60, \"qty_delivered\": 0, \"goods_receipt_id\": 41}}',NULL,'2025-08-18 12:46:13','2025-08-18 12:46:13'),(1031,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',62,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"NI PART 1\", \"keterangan\": null, \"nomor_part\": \"12345\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"qty_received\": 5, \"sparepart_id\": 64, \"qty_delivered\": 0, \"goods_receipt_id\": 41}}',NULL,'2025-08-18 12:46:13','2025-08-18 12:46:13'),(1035,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',56,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nomor_part\": \"SPR-007\", \"unit_price\": \"120000.00\", \"qty_ordered\": 15, \"total_price\": \"1800000.00\", \"qty_received\": 0, \"sparepart_id\": 59, \"qty_delivered\": 0, \"delivery_order_id\": 42}}',NULL,'2025-08-18 13:04:36','2025-08-18 13:04:36'),(1039,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',63,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": null, \"nomor_part\": \"SPR-007\", \"unit_price\": \"120000.00\", \"qty_ordered\": 15, \"total_price\": \"1800000.00\", \"qty_received\": 15, \"sparepart_id\": 59, \"qty_delivered\": 15, \"goods_receipt_id\": 42}}',NULL,'2025-08-18 13:17:14','2025-08-18 13:17:14'),(1044,NULL,'default','updated','App\\Models\\Inventory','updated',204,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 15}}',NULL,'2025-08-18 14:26:38','2025-08-18 14:26:38'),(1045,NULL,'default','Added 15 stock to inventory','App\\Models\\Inventory',NULL,204,'App\\Models\\User',27,'[]',NULL,'2025-08-18 14:26:38','2025-08-18 14:26:38'),(1047,NULL,'default','updated','App\\Models\\Inventory','updated',204,'App\\Models\\User',27,'{\"old\": {\"quantity\": 15}, \"attributes\": {\"quantity\": 13}}',NULL,'2025-08-18 14:35:15','2025-08-18 14:35:15'),(1048,NULL,'default','Reduced 2 stock from inventory','App\\Models\\Inventory',NULL,204,'App\\Models\\User',27,'[]',NULL,'2025-08-18 14:35:15','2025-08-18 14:35:15'),(1087,NULL,'default','created','App\\Models\\StockOpnameDetail','created',1,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"verified\", \"variance\": \"1.00\", \"adjusted_quantity\": \"1.00\", \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1088,NULL,'default','created','App\\Models\\StockOpnameDetail','created',2,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"-1.00\", \"adjusted_quantity\": \"-1.00\", \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1089,NULL,'default','created','App\\Models\\StockOpnameDetail','created',3,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1090,NULL,'default','created','App\\Models\\StockOpnameDetail','created',4,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"verified\", \"variance\": \"-1.00\", \"adjusted_quantity\": \"-1.00\", \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1091,NULL,'default','created','App\\Models\\StockOpnameDetail','created',5,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"2.00\", \"adjusted_quantity\": \"2.00\", \"physical_quantity\": \"2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1092,NULL,'default','created','App\\Models\\StockOpnameDetail','created',6,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1093,NULL,'default','created','App\\Models\\StockOpnameDetail','created',7,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"verified\", \"variance\": \"0.00\", \"adjusted_quantity\": \"15.00\", \"physical_quantity\": \"15.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1094,NULL,'default','created','App\\Models\\StockOpnameDetail','created',8,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"-2.00\", \"adjusted_quantity\": \"-2.00\", \"physical_quantity\": \"-2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1095,NULL,'default','created','App\\Models\\StockOpnameDetail','created',9,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"verified\", \"variance\": \"-1.00\", \"adjusted_quantity\": \"-1.00\", \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1096,NULL,'default','created','App\\Models\\StockOpnameDetail','created',10,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"verified\", \"variance\": \"-1.00\", \"adjusted_quantity\": \"-1.00\", \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1098,NULL,'default','created','App\\Models\\StockOpnameDetail','created',11,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"counted\", \"variance\": \"-1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1099,NULL,'default','created','App\\Models\\StockOpnameDetail','created',12,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"-1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1100,NULL,'default','created','App\\Models\\StockOpnameDetail','created',13,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1101,NULL,'default','created','App\\Models\\StockOpnameDetail','created',14,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"counted\", \"variance\": \"1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1102,NULL,'default','created','App\\Models\\StockOpnameDetail','created',15,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"-1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1103,NULL,'default','created','App\\Models\\StockOpnameDetail','created',16,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"-1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1104,NULL,'default','created','App\\Models\\StockOpnameDetail','created',17,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"counted\", \"variance\": \"1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"16.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1105,NULL,'default','created','App\\Models\\StockOpnameDetail','created',18,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1106,NULL,'default','created','App\\Models\\StockOpnameDetail','created',19,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"counted\", \"variance\": \"0.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1107,NULL,'default','created','App\\Models\\StockOpnameDetail','created',20,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"counted\", \"variance\": \"1.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1109,NULL,'default','created','App\\Models\\StockOpnameDetail','created',21,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1110,NULL,'default','created','App\\Models\\StockOpnameDetail','created',22,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1111,NULL,'default','created','App\\Models\\StockOpnameDetail','created',23,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"-2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1112,NULL,'default','created','App\\Models\\StockOpnameDetail','created',24,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1113,NULL,'default','created','App\\Models\\StockOpnameDetail','created',25,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1114,NULL,'default','created','App\\Models\\StockOpnameDetail','created',26,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"-2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1115,NULL,'default','created','App\\Models\\StockOpnameDetail','created',27,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"pending\", \"variance\": \"2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"17.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1116,NULL,'default','created','App\\Models\\StockOpnameDetail','created',28,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"-2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"-2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1117,NULL,'default','created','App\\Models\\StockOpnameDetail','created',29,NULL,NULL,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"2.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1118,NULL,'default','created','App\\Models\\StockOpnameDetail','created',30,NULL,NULL,'{\"attributes\": {\"notes\": \"Item dalam kondisi baik\", \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 17:36:33','2025-08-18 17:36:33'),(1123,NULL,'default','created','App\\Models\\StockOpnameDetail','created',31,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1124,NULL,'default','created','App\\Models\\StockOpnameDetail','created',32,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1125,NULL,'default','created','App\\Models\\StockOpnameDetail','created',33,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1126,NULL,'default','created','App\\Models\\StockOpnameDetail','created',34,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1127,NULL,'default','created','App\\Models\\StockOpnameDetail','created',35,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1128,NULL,'default','created','App\\Models\\StockOpnameDetail','created',36,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1129,NULL,'default','created','App\\Models\\StockOpnameDetail','created',37,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"13.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1130,NULL,'default','created','App\\Models\\StockOpnameDetail','created',38,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1131,NULL,'default','created','App\\Models\\StockOpnameDetail','created',39,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1132,NULL,'default','created','App\\Models\\StockOpnameDetail','created',40,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:16:05','2025-08-18 18:16:05'),(1133,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',37,'App\\Models\\User',1,'{\"old\": {\"physical_quantity\": \"0.00\"}, \"attributes\": {\"physical_quantity\": \"13.00\"}}',NULL,'2025-08-18 18:16:40','2025-08-18 18:16:40'),(1134,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',31,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-18 18:19:43','2025-08-18 18:19:43'),(1135,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',37,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"13.00\", \"physical_quantity\": \"13.00\"}, \"attributes\": {\"status\": \"counted\", \"variance\": \"-13.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-18 18:19:54','2025-08-18 18:19:54'),(1136,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',37,'App\\Models\\User',1,'{\"old\": {\"status\": \"counted\", \"variance\": \"-13.00\", \"adjusted_quantity\": \"0.00\"}, \"attributes\": {\"status\": \"adjusted\", \"variance\": \"0.00\", \"adjusted_quantity\": \"13.00\"}}',NULL,'2025-08-18 18:20:04','2025-08-18 18:20:04'),(1137,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',32,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-18 18:20:12','2025-08-18 18:20:12'),(1138,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',33,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 01:34:57','2025-08-21 01:34:57'),(1139,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',34,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 01:35:03','2025-08-21 01:35:03'),(1140,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',35,'App\\Models\\User',1,'{\"old\": {\"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}, \"attributes\": {\"variance\": \"1.00\", \"adjusted_quantity\": \"1.00\", \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-21 01:35:33','2025-08-21 01:35:33'),(1141,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',35,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\", \"variance\": \"1.00\", \"adjusted_quantity\": \"1.00\", \"physical_quantity\": \"1.00\"}, \"attributes\": {\"status\": \"counted\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 01:35:50','2025-08-21 01:35:50'),(1142,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',36,'App\\Models\\User',1,'{\"old\": {\"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}, \"attributes\": {\"variance\": \"1.00\", \"adjusted_quantity\": \"1.00\", \"physical_quantity\": \"1.00\"}}',NULL,'2025-08-21 01:35:54','2025-08-21 01:35:54'),(1143,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',36,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\", \"variance\": \"1.00\", \"adjusted_quantity\": \"1.00\", \"physical_quantity\": \"1.00\"}, \"attributes\": {\"status\": \"counted\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 01:35:59','2025-08-21 01:35:59'),(1144,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',37,'App\\Models\\User',1,'{\"old\": {\"status\": \"adjusted\"}, \"attributes\": {\"status\": \"verified\"}}',NULL,'2025-08-21 01:36:07','2025-08-21 01:36:07'),(1145,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',38,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 01:36:12','2025-08-21 01:36:12'),(1146,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',39,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 01:36:16','2025-08-21 01:36:16'),(1147,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',40,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 01:36:20','2025-08-21 01:36:20'),(1149,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',43,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"ENGINE OIL\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-005\", \"sisa_barang\": 0, \"sparepart_id\": 57, \"permohonan_id\": 35, \"jumlah_permintaan\": 5}}',NULL,'2025-08-21 01:41:19','2025-08-21 01:41:19'),(1152,NULL,'default','created','App\\Models\\OrderListDetail','created',62,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"ENGINE OIL\", \"satuan_id\": 15, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-005\", \"sparepart_id\": 57, \"order_list_id\": 31, \"jumlah_permintaan\": 5}}',NULL,'2025-08-21 01:41:56','2025-08-21 01:41:56'),(1154,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',92,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"ENGINE OIL\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-005\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"sparepart_id\": 57, \"qty_requested\": 5, \"purchase_order_id\": 49}}',NULL,'2025-08-21 01:51:17','2025-08-21 01:51:17'),(1156,NULL,'default','updated','App\\Models\\OrderListDetail','updated',62,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-08-21 01:51:17','2025-08-21 01:51:17'),(1164,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',64,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"ENGINE OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-005\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"qty_received\": 5, \"sparepart_id\": 57, \"qty_delivered\": 0, \"goods_receipt_id\": 43}}',NULL,'2025-08-21 01:54:38','2025-08-21 01:54:38'),(1166,NULL,'default','updated','App\\Models\\Inventory','updated',187,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-21 01:54:38','2025-08-21 01:54:38'),(1167,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,187,'App\\Models\\User',24,'[]',NULL,'2025-08-21 01:54:38','2025-08-21 01:54:38'),(1173,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',57,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"ENGINE OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-005\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 57, \"qty_delivered\": 0, \"delivery_order_id\": 43}}',NULL,'2025-08-21 01:56:11','2025-08-21 01:56:11'),(1177,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',65,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"ENGINE OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-005\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"qty_received\": 5, \"sparepart_id\": 57, \"qty_delivered\": 5, \"goods_receipt_id\": 44}}',NULL,'2025-08-21 02:00:40','2025-08-21 02:00:40'),(1179,NULL,'default','updated','App\\Models\\Inventory','updated',202,'App\\Models\\User',1,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-08-21 02:00:40','2025-08-21 02:00:40'),(1180,NULL,'default','Added 5 stock to inventory','App\\Models\\Inventory',NULL,202,'App\\Models\\User',1,'[]',NULL,'2025-08-21 02:00:40','2025-08-21 02:00:40'),(1181,NULL,'default','updated','App\\Models\\Inventory','updated',187,'App\\Models\\User',1,'{\"old\": {\"quantity\": 5}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-08-21 02:00:40','2025-08-21 02:00:40'),(1182,NULL,'default','Reduced 5 stock from inventory','App\\Models\\Inventory',NULL,187,'App\\Models\\User',1,'[]',NULL,'2025-08-21 02:00:40','2025-08-21 02:00:40'),(1187,NULL,'default','created','App\\Models\\StockOpnameDetail','created',41,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1188,NULL,'default','created','App\\Models\\StockOpnameDetail','created',42,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1189,NULL,'default','created','App\\Models\\StockOpnameDetail','created',43,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1190,NULL,'default','created','App\\Models\\StockOpnameDetail','created',44,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1191,NULL,'default','created','App\\Models\\StockOpnameDetail','created',45,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1192,NULL,'default','created','App\\Models\\StockOpnameDetail','created',46,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1193,NULL,'default','created','App\\Models\\StockOpnameDetail','created',47,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"15.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1194,NULL,'default','created','App\\Models\\StockOpnameDetail','created',48,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1195,NULL,'default','created','App\\Models\\StockOpnameDetail','created',49,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1196,NULL,'default','created','App\\Models\\StockOpnameDetail','created',50,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1197,NULL,'default','created','App\\Models\\StockOpnameDetail','created',51,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"2.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1198,NULL,'default','created','App\\Models\\StockOpnameDetail','created',52,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"6.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:35','2025-08-21 02:03:35'),(1199,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',21,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\", \"adjusted_quantity\": null}, \"attributes\": {\"status\": \"counted\", \"adjusted_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:03:44','2025-08-21 02:03:44'),(1200,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',22,'App\\Models\\User',1,'{\"old\": {\"variance\": \"2.00\", \"adjusted_quantity\": null, \"physical_quantity\": \"2.00\"}, \"attributes\": {\"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-21 02:04:40','2025-08-21 02:04:40'),(1201,NULL,'default','updated','App\\Models\\StockOpnameDetail','updated',22,'App\\Models\\User',1,'{\"old\": {\"status\": \"pending\"}, \"attributes\": {\"status\": \"counted\"}}',NULL,'2025-08-21 02:04:44','2025-08-21 02:04:44'),(1202,NULL,'default','updated','App\\Models\\Inventory','updated',202,NULL,NULL,'{\"old\": {\"quantity\": 5}, \"attributes\": {\"quantity\": 4}}',NULL,'2025-08-21 20:24:20','2025-08-21 20:24:20'),(1203,NULL,'default','Reduced 1 stock from inventory: Test reduction','App\\Models\\Inventory',NULL,202,NULL,NULL,'[]',NULL,'2025-08-21 20:24:20','2025-08-21 20:24:20'),(1204,NULL,'default','updated','App\\Models\\Inventory','updated',202,'App\\Models\\User',27,'{\"old\": {\"quantity\": 4}, \"attributes\": {\"quantity\": 3}}',NULL,'2025-08-21 20:27:56','2025-08-21 20:27:56'),(1205,NULL,'default','Reduced 1 stock from inventory: Barang keluar: 0003/GI-CAB/VIII/25','App\\Models\\Inventory',NULL,202,'App\\Models\\User',27,'[]',NULL,'2025-08-21 20:27:56','2025-08-21 20:27:56'),(1206,NULL,'default','updated','App\\Models\\Inventory','updated',202,'App\\Models\\User',27,'{\"old\": {\"quantity\": 3}, \"attributes\": {\"quantity\": 2}}',NULL,'2025-08-21 20:28:53','2025-08-21 20:28:53'),(1207,NULL,'default','Reduced 1 stock from inventory: Barang keluar: 0004/GI-CAB/VIII/25','App\\Models\\Inventory',NULL,202,'App\\Models\\User',27,'[]',NULL,'2025-08-21 20:28:53','2025-08-21 20:28:53'),(1209,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',58,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"SPARK PLUG\", \"keterangan\": \"Partial\", \"nomor_part\": \"SPR-007\", \"unit_price\": \"0.00\", \"qty_ordered\": 7, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 59, \"qty_delivered\": 0, \"delivery_order_id\": 44}}',NULL,'2025-08-24 22:28:07','2025-08-24 22:28:07'),(1214,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',59,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"KOMPAS DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345678\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 2, \"total_price\": \"2000000.00\", \"qty_received\": 0, \"sparepart_id\": 75, \"qty_delivered\": 0, \"delivery_order_id\": 45}}',NULL,'2025-08-24 22:28:30','2025-08-24 22:28:30'),(1215,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',60,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"METERAN DIGITAL\", \"keterangan\": null, \"nomor_part\": \"12345679\", \"unit_price\": \"200000.00\", \"qty_ordered\": 6, \"total_price\": \"1200000.00\", \"qty_received\": 0, \"sparepart_id\": 76, \"qty_delivered\": 0, \"delivery_order_id\": 45}}',NULL,'2025-08-24 22:28:30','2025-08-24 22:28:30'),(1219,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',61,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"BRAKE PAD\", \"keterangan\": null, \"nomor_part\": \"SPR-006\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 58, \"qty_delivered\": 0, \"delivery_order_id\": 46}}',NULL,'2025-08-24 22:30:19','2025-08-24 22:30:19'),(1220,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',62,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"BELT TIMING\", \"keterangan\": null, \"nomor_part\": \"SPR-008\", \"unit_price\": \"0.00\", \"qty_ordered\": 2, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 60, \"qty_delivered\": 0, \"delivery_order_id\": 46}}',NULL,'2025-08-24 22:30:19','2025-08-24 22:30:19'),(1224,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',63,'App\\Models\\User',1,'{\"attributes\": {\"nama_part\": \"BRAKE PAD\", \"keterangan\": null, \"nomor_part\": \"SPR-006\", \"unit_price\": \"0.00\", \"qty_ordered\": 5, \"total_price\": \"0.00\", \"qty_received\": 0, \"sparepart_id\": 58, \"qty_delivered\": 0, \"delivery_order_id\": 47}}',NULL,'2025-08-24 23:06:10','2025-08-24 23:06:10'),(1229,NULL,'default','created','App\\Models\\StockOpnameDetail','created',53,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1230,NULL,'default','created','App\\Models\\StockOpnameDetail','created',54,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1231,NULL,'default','created','App\\Models\\StockOpnameDetail','created',55,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1232,NULL,'default','created','App\\Models\\StockOpnameDetail','created',56,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1233,NULL,'default','created','App\\Models\\StockOpnameDetail','created',57,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"2.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1234,NULL,'default','created','App\\Models\\StockOpnameDetail','created',58,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1235,NULL,'default','created','App\\Models\\StockOpnameDetail','created',59,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"13.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1236,NULL,'default','created','App\\Models\\StockOpnameDetail','created',60,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1237,NULL,'default','created','App\\Models\\StockOpnameDetail','created',61,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1238,NULL,'default','created','App\\Models\\StockOpnameDetail','created',62,'App\\Models\\User',1,'{\"attributes\": {\"notes\": null, \"status\": \"pending\", \"variance\": \"0.00\", \"adjusted_quantity\": \"0.00\", \"physical_quantity\": \"0.00\"}}',NULL,'2025-08-24 23:20:05','2025-08-24 23:20:05'),(1249,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',44,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": \"1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sisa_barang\": 0, \"sparepart_id\": 56, \"permohonan_id\": 36, \"jumlah_permintaan\": 1}}',NULL,'2025-09-02 22:02:39','2025-09-02 22:02:39'),(1253,NULL,'default','created','App\\Models\\OrderListDetail','created',63,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"HYDRAULIC OIL\", \"satuan_id\": 13, \"keterangan\": \"1\", \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sparepart_id\": 56, \"order_list_id\": 32, \"jumlah_permintaan\": 1}}',NULL,'2025-09-02 22:11:57','2025-09-02 22:11:57'),(1255,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',93,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-004\", \"unit_price\": \"5000000.00\", \"qty_ordered\": 1, \"total_price\": \"5000000.00\", \"sparepart_id\": 56, \"qty_requested\": 1, \"purchase_order_id\": 50}}',NULL,'2025-09-02 22:15:06','2025-09-02 22:15:06'),(1257,NULL,'default','updated','App\\Models\\OrderListDetail','updated',63,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 1}}',NULL,'2025-09-02 22:15:06','2025-09-02 22:15:06'),(1262,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',94,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-004\", \"unit_price\": \"5000000.00\", \"qty_ordered\": 1, \"total_price\": \"5000000.00\", \"sparepart_id\": 56, \"qty_requested\": 1, \"purchase_order_id\": 50}}',NULL,'2025-09-02 22:22:13','2025-09-02 22:22:13'),(1273,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',64,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"BELT TIMING\", \"keterangan\": null, \"nomor_part\": \"SPR-008\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 60, \"qty_delivered\": 0, \"delivery_order_id\": 48}}',NULL,'2025-09-02 23:25:16','2025-09-02 23:25:16'),(1274,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',65,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"NI PART 1\", \"keterangan\": null, \"nomor_part\": \"12345\", \"unit_price\": \"200000.00\", \"qty_ordered\": 5, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 64, \"qty_delivered\": 0, \"delivery_order_id\": 48}}',NULL,'2025-09-02 23:25:16','2025-09-02 23:25:16'),(1280,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',95,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SEPATU SAFETY\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"1767123\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 77, \"qty_requested\": 5, \"purchase_order_id\": 51}}',NULL,'2025-09-02 23:42:53','2025-09-02 23:42:53'),(1282,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',96,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SENDAL SAFETY\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"7887123\", \"unit_price\": \"100000.00\", \"qty_ordered\": 5, \"total_price\": \"500000.00\", \"sparepart_id\": 78, \"qty_requested\": 5, \"purchase_order_id\": 51}}',NULL,'2025-09-02 23:42:53','2025-09-02 23:42:53'),(1284,NULL,'default','updated','App\\Models\\OrderListDetail','updated',60,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-02 23:42:53','2025-09-02 23:42:53'),(1285,NULL,'default','updated','App\\Models\\OrderListDetail','updated',61,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-02 23:42:53','2025-09-02 23:42:53'),(1293,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',66,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-004\", \"unit_price\": \"5000000.00\", \"qty_ordered\": 1, \"total_price\": \"5000000.00\", \"qty_received\": 1, \"sparepart_id\": 56, \"qty_delivered\": 0, \"goods_receipt_id\": 45}}',NULL,'2025-09-02 23:44:17','2025-09-02 23:44:17'),(1295,NULL,'default','updated','App\\Models\\Inventory','updated',186,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 1}}',NULL,'2025-09-02 23:44:17','2025-09-02 23:44:17'),(1296,NULL,'default','Added 1 stock to inventory: Barang masuk dari GR: 0001/GR-HO/09/25','App\\Models\\Inventory',NULL,186,'App\\Models\\User',24,'[]',NULL,'2025-09-02 23:44:17','2025-09-02 23:44:17'),(1300,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',66,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-004\", \"unit_price\": \"5000000.00\", \"qty_ordered\": 1, \"total_price\": \"5000000.00\", \"qty_received\": 0, \"sparepart_id\": 56, \"qty_delivered\": 0, \"delivery_order_id\": 49}}',NULL,'2025-09-02 23:44:59','2025-09-02 23:44:59'),(1305,NULL,'item_group_items','created','App\\Models\\ItemGroupItem','created',30,'App\\Models\\User',1,'{\"attributes\": {\"id\": 30, \"created_at\": \"2025-09-03T00:21:46.000000Z\", \"created_by\": 1, \"is_default\": true, \"updated_at\": \"2025-09-03T00:21:46.000000Z\", \"updated_by\": null, \"sparepart_id\": 53, \"item_group_id\": 6}}',NULL,'2025-09-03 00:21:46','2025-09-03 00:21:46'),(1306,NULL,'master_data_lokasi','created','App\\Models\\MasterDataLokasi','created',20,'App\\Models\\User',1,'{\"attributes\": {\"id\": 20, \"kode_pos\": \"11530\", \"created_at\": \"2025-09-03T19:05:31.000000Z\", \"created_by\": 1, \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2025-09-03T19:05:31.000000Z\", \"updated_by\": null, \"lokasi_kota\": \"Solo\", \"lokasi_nama\": \"SOLO (SITE)\", \"lokasi_alamat\": \"Jl. Raya Pejuangan No. 1\", \"lokasi_negara\": \"Indonesia\", \"lokasi_initial\": \"SOC\", \"lokasi_provinsi\": \"Jawa Tengah\"}}',NULL,'2025-09-03 19:05:32','2025-09-03 19:05:32'),(1307,NULL,'master_data_lokasi','updated','App\\Models\\MasterDataLokasi','updated',20,'App\\Models\\User',1,'{\"old\": {\"updated_at\": \"2025-09-03T19:05:31.000000Z\", \"updated_by\": null, \"lokasi_nama\": \"SOLO (SITE)\"}, \"attributes\": {\"updated_at\": \"2025-09-03T19:05:53.000000Z\", \"updated_by\": 1, \"lokasi_nama\": \"SOLO (CABANG) - JATENG\"}}',NULL,'2025-09-03 19:05:53','2025-09-03 19:05:53'),(1309,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',45,'App\\Models\\User',30,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 37, \"jumlah_permintaan\": 1}}',NULL,'2025-09-03 19:48:47','2025-09-03 19:48:47'),(1313,NULL,'default','created','App\\Models\\OrderListDetail','created',64,'App\\Models\\User',30,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 12, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 33, \"jumlah_permintaan\": 1}}',NULL,'2025-09-03 19:49:45','2025-09-03 19:49:45'),(1315,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-03 20:51:51','2025-09-03 20:51:51'),(1316,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-03 20:51:51','2025-09-03 20:51:51'),(1320,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-03 20:52:52','2025-09-03 20:52:52'),(1321,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-03 20:52:52','2025-09-03 20:52:52'),(1323,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-03 21:17:11','2025-09-03 21:17:11'),(1325,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"2500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 1}}',NULL,'2025-09-03 21:17:11','2025-09-03 21:17:11'),(1327,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-03 21:17:11','2025-09-03 21:17:11'),(1328,NULL,'default','updated','App\\Models\\OrderListDetail','updated',2,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-03 21:17:11','2025-09-03 21:17:11'),(1333,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-03 21:17:32','2025-09-03 21:17:32'),(1335,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"2500000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 1}}',NULL,'2025-09-03 21:17:32','2025-09-03 21:17:32'),(1346,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 10, \"total_price\": \"10000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1347,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"2500000.00\", \"qty_received\": 5, \"sparepart_id\": 54, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1349,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1350,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1351,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 5}}',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1352,NULL,'default','Added 5 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,184,'App\\Models\\User',24,'[]',NULL,'2025-09-03 21:19:31','2025-09-03 21:19:31'),(1356,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 1}}',NULL,'2025-09-03 22:14:15','2025-09-03 22:14:15'),(1357,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"2500000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 1}}',NULL,'2025-09-03 22:14:15','2025-09-03 22:14:15'),(1363,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 5, \"delivery_order_id\": 2}}',NULL,'2025-09-03 22:36:11','2025-09-03 22:36:11'),(1364,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"2500000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 5, \"delivery_order_id\": 2}}',NULL,'2025-09-03 22:36:11','2025-09-03 22:36:11'),(1368,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"3000000.00\", \"qty_received\": 3, \"sparepart_id\": 53, \"qty_delivered\": 5, \"goods_receipt_id\": 2}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1369,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"500000.00\", \"qty_ordered\": 5, \"total_price\": \"1500000.00\", \"qty_received\": 3, \"sparepart_id\": 54, \"qty_delivered\": 5, \"goods_receipt_id\": 2}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1371,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 3}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1372,NULL,'default','Added 3 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1373,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 7}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1374,NULL,'default','Reduced 3 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',27,'[]',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1375,NULL,'default','updated','App\\Models\\Inventory','updated',199,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 3}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1376,NULL,'default','Added 3 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,199,'App\\Models\\User',27,'[]',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1377,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',27,'{\"old\": {\"quantity\": 5}, \"attributes\": {\"quantity\": 2}}',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1378,NULL,'default','Reduced 3 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,184,'App\\Models\\User',27,'[]',NULL,'2025-09-03 23:38:56','2025-09-03 23:38:56'),(1382,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-04 20:44:30','2025-09-04 20:44:30'),(1383,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 20:44:30','2025-09-04 20:44:30'),(1389,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"WATER PUMP\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sisa_barang\": 0, \"sparepart_id\": 61, \"permohonan_id\": 2, \"jumlah_permintaan\": 20}}',NULL,'2025-09-04 21:04:56','2025-09-04 21:04:56'),(1393,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-04 21:14:59','2025-09-04 21:14:59'),(1394,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 21:14:59','2025-09-04 21:14:59'),(1396,NULL,'default','created','App\\Models\\OrderListDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-04 21:20:23','2025-09-04 21:20:23'),(1397,NULL,'default','created','App\\Models\\OrderListDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 21:20:23','2025-09-04 21:20:23'),(1399,NULL,'default','created','App\\Models\\OrderListDetail','created',5,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"WATER PUMP\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sparepart_id\": 61, \"order_list_id\": 2, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 22:16:17','2025-09-04 22:16:17'),(1401,NULL,'default','created','App\\Models\\OrderListDetail','created',6,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"WATER PUMP\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-009\", \"sparepart_id\": 61, \"order_list_id\": 2, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 22:17:01','2025-09-04 22:17:01'),(1403,NULL,'default','created','App\\Models\\OrderListDetail','created',7,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-04 22:17:13','2025-09-04 22:17:13'),(1404,NULL,'default','created','App\\Models\\OrderListDetail','created',8,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-04 22:17:13','2025-09-04 22:17:13'),(1406,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-04 22:48:06','2025-09-04 22:48:06'),(1408,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 1}}',NULL,'2025-09-04 22:48:06','2025-09-04 22:48:06'),(1410,NULL,'default','updated','App\\Models\\OrderListDetail','updated',7,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-04 22:48:06','2025-09-04 22:48:06'),(1411,NULL,'default','updated','App\\Models\\OrderListDetail','updated',8,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-04 22:48:06','2025-09-04 22:48:06'),(1415,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-04 23:00:22','2025-09-04 23:00:22'),(1417,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 1}}',NULL,'2025-09-04 23:00:22','2025-09-04 23:00:22'),(1423,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',5,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"SENDAL SAFETY\", \"keterangan\": null, \"kode_merek\": \"HIT\", \"nama_merek\": \"HITACHI\", \"nomor_part\": \"7887123\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"BOX\", \"nama_satuan\": \"BOX\", \"qty_ordered\": 1, \"total_price\": \"100000.00\", \"sparepart_id\": 78, \"qty_requested\": 1, \"purchase_order_id\": 2}}',NULL,'2025-09-04 23:01:19','2025-09-04 23:01:19'),(1436,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-04 23:50:55','2025-09-04 23:50:55'),(1437,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"1000000.00\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"qty_received\": 5, \"sparepart_id\": 54, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-04 23:50:55','2025-09-04 23:50:55'),(1441,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',1,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:25:04','2025-09-08 16:25:04'),(1442,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',1,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-08 16:25:04','2025-09-08 16:25:04'),(1445,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 2, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:26:13','2025-09-08 16:26:13'),(1446,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 2, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:26:13','2025-09-08 16:26:13'),(1450,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:33:46','2025-09-08 16:33:46'),(1451,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:33:46','2025-09-08 16:33:46'),(1453,NULL,'default','created','App\\Models\\OrderListDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:35:39','2025-09-08 16:35:39'),(1454,NULL,'default','created','App\\Models\\OrderListDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:35:39','2025-09-08 16:35:39'),(1460,NULL,'default','created','App\\Models\\OrderListDetail','created',5,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:45:16','2025-09-08 16:45:16'),(1461,NULL,'default','created','App\\Models\\OrderListDetail','created',6,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 16:45:16','2025-09-08 16:45:16'),(1467,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"200000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 16:52:05','2025-09-08 16:52:05'),(1469,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"300000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"3000000.00\", \"sparepart_id\": 54, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 16:52:05','2025-09-08 16:52:05'),(1471,NULL,'default','updated','App\\Models\\OrderListDetail','updated',5,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 16:52:05','2025-09-08 16:52:05'),(1472,NULL,'default','updated','App\\Models\\OrderListDetail','updated',6,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 16:52:05','2025-09-08 16:52:05'),(1489,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-08 17:09:04','2025-09-08 17:09:04'),(1490,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"300000.00\", \"qty_ordered\": 10, \"total_price\": \"3000000.00\", \"qty_received\": 10, \"sparepart_id\": 54, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-08 17:09:04','2025-09-08 17:09:04'),(1496,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"200000.00\", \"qty_ordered\": 10, \"total_price\": \"2000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 0, \"delivery_order_id\": 1}}',NULL,'2025-09-08 17:17:07','2025-09-08 17:17:07'),(1497,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"300000.00\", \"qty_ordered\": 10, \"total_price\": \"3000000.00\", \"qty_received\": 0, \"sparepart_id\": 54, \"qty_delivered\": 0, \"delivery_order_id\": 1}}',NULL,'2025-09-08 17:17:07','2025-09-08 17:17:07'),(1503,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 17:41:47','2025-09-08 17:41:47'),(1507,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 17:42:24','2025-09-08 17:42:24'),(1509,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 17:43:12','2025-09-08 17:43:12'),(1511,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 17:43:12','2025-09-08 17:43:12'),(1521,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-08 17:44:17','2025-09-08 17:44:17'),(1523,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-08 17:44:17','2025-09-08 17:44:17'),(1524,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-09-08 17:44:17','2025-09-08 17:44:17'),(1528,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 10, \"delivery_order_id\": 1}}',NULL,'2025-09-08 17:50:59','2025-09-08 17:50:59'),(1532,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 10, \"goods_receipt_id\": 2}}',NULL,'2025-09-08 17:51:40','2025-09-08 17:51:40'),(1534,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-08 17:51:40','2025-09-08 17:51:40'),(1535,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-09-08 17:51:40','2025-09-08 17:51:40'),(1536,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-09-08 17:51:40','2025-09-08 17:51:40'),(1537,NULL,'default','Reduced 10 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',27,'[]',NULL,'2025-09-08 17:51:40','2025-09-08 17:51:40'),(1541,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"RADIATOR HOSE\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-010\", \"sisa_barang\": 0, \"sparepart_id\": 62, \"permohonan_id\": 2, \"jumlah_permintaan\": 5}}',NULL,'2025-09-08 18:01:31','2025-09-08 18:01:31'),(1545,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"RADIATOR HOSE\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-010\", \"sparepart_id\": 62, \"order_list_id\": 2, \"jumlah_permintaan\": 5}}',NULL,'2025-09-08 18:03:11','2025-09-08 18:03:11'),(1547,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"RADIATOR HOSE\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-010\", \"unit_price\": \"1000000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 5, \"total_price\": \"5000000.00\", \"sparepart_id\": 62, \"qty_requested\": 5, \"purchase_order_id\": 2}}',NULL,'2025-09-08 18:04:22','2025-09-08 18:04:22'),(1549,NULL,'default','updated','App\\Models\\OrderListDetail','updated',2,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-08 18:04:22','2025-09-08 18:04:22'),(1558,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:14:26','2025-09-08 22:14:26'),(1562,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:15:07','2025-09-08 22:15:07'),(1564,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:16:52','2025-09-08 22:16:52'),(1566,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 22:16:52','2025-09-08 22:16:52'),(1577,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-08 22:17:40','2025-09-08 22:17:40'),(1579,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-08 22:17:40','2025-09-08 22:17:40'),(1580,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-09-08 22:17:40','2025-09-08 22:17:40'),(1584,NULL,'default','created','App\\Models\\DeliveryOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 0, \"sparepart_id\": 53, \"qty_delivered\": 10, \"delivery_order_id\": 1}}',NULL,'2025-09-08 22:18:47','2025-09-08 22:18:47'),(1588,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 10, \"goods_receipt_id\": 2}}',NULL,'2025-09-08 22:21:58','2025-09-08 22:21:58'),(1590,NULL,'default','updated','App\\Models\\Inventory','updated',198,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-08 22:21:58','2025-09-08 22:21:58'),(1591,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,198,'App\\Models\\User',27,'[]',NULL,'2025-09-08 22:21:58','2025-09-08 22:21:58'),(1592,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',27,'{\"old\": {\"quantity\": 10}, \"attributes\": {\"quantity\": 0}}',NULL,'2025-09-08 22:21:58','2025-09-08 22:21:58'),(1593,NULL,'default','Reduced 10 stock from inventory: Barang keluar untuk GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',27,'[]',NULL,'2025-09-08 22:21:58','2025-09-08 22:21:58'),(1597,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:24:45','2025-09-08 22:24:45'),(1598,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-08 22:24:45','2025-09-08 22:24:45'),(1599,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 1, \"jumlah_permintaan\": 7}}',NULL,'2025-09-08 22:24:45','2025-09-08 22:24:45'),(1603,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:25:15','2025-09-08 22:25:15'),(1604,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 5}}',NULL,'2025-09-08 22:25:15','2025-09-08 22:25:15'),(1605,NULL,'default','created','App\\Models\\OrderListDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 14, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 1, \"jumlah_permintaan\": 7}}',NULL,'2025-09-08 22:25:15','2025-09-08 22:25:15'),(1607,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1609,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"250000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 5, \"total_price\": \"1250000.00\", \"sparepart_id\": 54, \"qty_requested\": 5, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1611,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"300000.00\", \"kode_satuan\": \"M\", \"nama_satuan\": \"METER\", \"qty_ordered\": 7, \"total_price\": \"2100000.00\", \"sparepart_id\": 55, \"qty_requested\": 7, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1613,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1614,NULL,'default','updated','App\\Models\\OrderListDetail','updated',2,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 5}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1615,NULL,'default','updated','App\\Models\\OrderListDetail','updated',3,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 7}}',NULL,'2025-09-08 22:27:01','2025-09-08 22:27:01'),(1619,NULL,'default','created','App\\Models\\OrderListPo','created',1,NULL,NULL,'{\"attributes\": {\"qty_po\": 10, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 1}}',NULL,'2025-09-08 22:34:20','2025-09-08 22:34:20'),(1620,NULL,'default','created','App\\Models\\OrderListPo','created',2,NULL,NULL,'{\"attributes\": {\"qty_po\": 5, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 2}}',NULL,'2025-09-08 22:34:20','2025-09-08 22:34:20'),(1621,NULL,'default','created','App\\Models\\OrderListPo','created',3,NULL,NULL,'{\"attributes\": {\"qty_po\": 7, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 3}}',NULL,'2025-09-08 22:34:20','2025-09-08 22:34:20'),(1623,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sisa_barang\": 0, \"sparepart_id\": 53, \"permohonan_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:36:14','2025-09-08 22:36:14'),(1624,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 3, \"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sisa_barang\": 0, \"sparepart_id\": 54, \"permohonan_id\": 1, \"jumlah_permintaan\": 7}}',NULL,'2025-09-08 22:36:15','2025-09-08 22:36:15'),(1625,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 4, \"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sisa_barang\": 0, \"sparepart_id\": 55, \"permohonan_id\": 1, \"jumlah_permintaan\": 8}}',NULL,'2025-09-08 22:36:15','2025-09-08 22:36:15'),(1629,NULL,'default','created','App\\Models\\OrderListDetail','created',1,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"OIL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-001\", \"sparepart_id\": 53, \"order_list_id\": 1, \"jumlah_permintaan\": 10}}',NULL,'2025-09-08 22:36:45','2025-09-08 22:36:45'),(1630,NULL,'default','created','App\\Models\\OrderListDetail','created',2,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"AIR FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-002\", \"sparepart_id\": 54, \"order_list_id\": 1, \"jumlah_permintaan\": 7}}',NULL,'2025-09-08 22:36:45','2025-09-08 22:36:45'),(1631,NULL,'default','created','App\\Models\\OrderListDetail','created',3,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"FUEL FILTER\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-003\", \"sparepart_id\": 55, \"order_list_id\": 1, \"jumlah_permintaan\": 8}}',NULL,'2025-09-08 22:36:45','2025-09-08 22:36:45'),(1633,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1635,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 7, \"total_price\": \"1400000.00\", \"sparepart_id\": 54, \"qty_requested\": 7, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1637,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 8, \"total_price\": \"2000000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 1}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1639,NULL,'default','updated','App\\Models\\OrderListDetail','updated',1,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1640,NULL,'default','created','App\\Models\\OrderListPo','created',1,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 10, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 1}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1641,NULL,'default','updated','App\\Models\\OrderListDetail','updated',2,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 7}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1642,NULL,'default','created','App\\Models\\OrderListPo','created',2,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 7, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 2}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1643,NULL,'default','updated','App\\Models\\OrderListDetail','updated',3,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 8}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1644,NULL,'default','created','App\\Models\\OrderListPo','created',3,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 8, \"nomor_po\": \"0001/PO-HO/25\", \"order_list_id\": 1, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 3}}',NULL,'2025-09-08 22:38:29','2025-09-08 22:38:29'),(1656,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',5,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 53, \"qty_requested\": 10, \"purchase_order_id\": 1}}',NULL,'2025-09-09 00:59:29','2025-09-09 00:59:29'),(1658,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',6,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 7, \"total_price\": \"1400000.00\", \"sparepart_id\": 54, \"qty_requested\": 7, \"purchase_order_id\": 1}}',NULL,'2025-09-09 00:59:29','2025-09-09 00:59:29'),(1660,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',7,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 8, \"total_price\": \"2000000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 1}}',NULL,'2025-09-09 00:59:29','2025-09-09 00:59:29'),(1662,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',8,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 8, \"total_price\": \"2000000.00\", \"sparepart_id\": 55, \"qty_requested\": 8, \"purchase_order_id\": 1}}',NULL,'2025-09-09 00:59:29','2025-09-09 00:59:29'),(1672,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',1,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"OIL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-001\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 53, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1673,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',2,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"AIR FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-002\", \"unit_price\": \"200000.00\", \"qty_ordered\": 7, \"total_price\": \"1400000.00\", \"qty_received\": 7, \"sparepart_id\": 54, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1674,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',3,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"qty_ordered\": 8, \"total_price\": \"2000000.00\", \"qty_received\": 8, \"sparepart_id\": 55, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1675,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',4,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"FUEL FILTER\", \"keterangan\": null, \"nomor_part\": \"SPR-003\", \"unit_price\": \"250000.00\", \"qty_ordered\": 8, \"total_price\": \"2000000.00\", \"qty_received\": 8, \"sparepart_id\": 55, \"qty_delivered\": 0, \"goods_receipt_id\": 1}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1677,NULL,'default','updated','App\\Models\\Inventory','updated',183,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1678,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,183,'App\\Models\\User',24,'[]',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1679,NULL,'default','updated','App\\Models\\Inventory','updated',184,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 7}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1680,NULL,'default','Added 7 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,184,'App\\Models\\User',24,'[]',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1681,NULL,'default','updated','App\\Models\\Inventory','updated',185,'App\\Models\\User',24,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 8}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1682,NULL,'default','Added 8 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,185,'App\\Models\\User',24,'[]',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1683,NULL,'default','updated','App\\Models\\Inventory','updated',185,'App\\Models\\User',24,'{\"old\": {\"quantity\": 8}, \"attributes\": {\"quantity\": 16}}',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1684,NULL,'default','Added 8 stock to inventory: Barang masuk dari GR: 0001/GR-HO/25','App\\Models\\Inventory',NULL,185,'App\\Models\\User',24,'[]',NULL,'2025-09-09 01:00:34','2025-09-09 01:00:34'),(1687,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',5,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"100000.00\", \"total_price\": \"1000000.00\"}, \"attributes\": {\"unit_price\": \"3.00\", \"total_price\": \"30.00\"}}',NULL,'2025-09-09 01:14:44','2025-09-09 01:14:44'),(1689,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',6,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"200000.00\", \"total_price\": \"1400000.00\"}, \"attributes\": {\"unit_price\": \"200.00\", \"total_price\": \"1400.00\"}}',NULL,'2025-09-09 01:14:44','2025-09-09 01:14:44'),(1691,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',7,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"250000.00\", \"total_price\": \"2000000.00\"}, \"attributes\": {\"unit_price\": \"250.00\", \"total_price\": \"2000.00\"}}',NULL,'2025-09-09 01:14:44','2025-09-09 01:14:44'),(1693,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',8,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"250000.00\", \"total_price\": \"2000000.00\"}, \"attributes\": {\"unit_price\": \"250.00\", \"total_price\": \"2000.00\"}}',NULL,'2025-09-09 01:14:44','2025-09-09 01:14:44'),(1696,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',5,'App\\Models\\User',24,'{\"old\": {\"qty_ordered\": 10, \"total_price\": \"30.00\"}, \"attributes\": {\"qty_ordered\": 1, \"total_price\": \"3.00\"}}',NULL,'2025-09-09 01:16:44','2025-09-09 01:16:44'),(1698,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',6,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"200.00\", \"total_price\": \"1400.00\"}, \"attributes\": {\"unit_price\": \"2.00\", \"total_price\": \"14.00\"}}',NULL,'2025-09-09 01:16:45','2025-09-09 01:16:45'),(1700,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',7,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"250.00\", \"total_price\": \"2000.00\"}, \"attributes\": {\"unit_price\": \"2.50\", \"total_price\": \"20.00\"}}',NULL,'2025-09-09 01:16:45','2025-09-09 01:16:45'),(1702,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',8,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"250.00\", \"total_price\": \"2000.00\"}, \"attributes\": {\"unit_price\": \"2.50\", \"total_price\": \"20.00\"}}',NULL,'2025-09-09 01:16:45','2025-09-09 01:16:45'),(1705,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',5,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"3.00\", \"qty_ordered\": 1, \"total_price\": \"3.00\"}, \"attributes\": {\"unit_price\": \"300000.00\", \"qty_ordered\": 10000, \"total_price\": \"3000000000.00\"}}',NULL,'2025-09-09 01:32:19','2025-09-09 01:32:19'),(1707,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',6,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"2.00\", \"total_price\": \"14.00\"}, \"attributes\": {\"unit_price\": \"20000.00\", \"total_price\": \"140000.00\"}}',NULL,'2025-09-09 01:32:19','2025-09-09 01:32:19'),(1709,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',7,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"2.50\", \"total_price\": \"20.00\"}, \"attributes\": {\"unit_price\": \"300.00\", \"total_price\": \"2400.00\"}}',NULL,'2025-09-09 01:32:19','2025-09-09 01:32:19'),(1711,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',8,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"2.50\", \"total_price\": \"20.00\"}, \"attributes\": {\"unit_price\": \"3.00\", \"total_price\": \"24.00\"}}',NULL,'2025-09-09 01:32:19','2025-09-09 01:32:19'),(1714,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',5,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"300000.00\", \"total_price\": \"3000000000.00\"}, \"attributes\": {\"unit_price\": \"200000.00\", \"total_price\": \"2000000000.00\"}}',NULL,'2025-09-09 01:38:04','2025-09-09 01:38:04'),(1716,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',6,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"20000.00\", \"qty_ordered\": 7, \"total_price\": \"140000.00\"}, \"attributes\": {\"unit_price\": \"2000000.00\", \"qty_ordered\": 7000, \"total_price\": \"14000000000.00\"}}',NULL,'2025-09-09 01:38:04','2025-09-09 01:38:04'),(1718,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',7,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"300.00\", \"total_price\": \"2400.00\"}, \"attributes\": {\"unit_price\": \"30000.00\", \"total_price\": \"240000.00\"}}',NULL,'2025-09-09 01:38:04','2025-09-09 01:38:04'),(1720,NULL,'default','updated','App\\Models\\PurchaseOrderDetail','updated',8,'App\\Models\\User',24,'{\"old\": {\"unit_price\": \"3.00\", \"total_price\": \"24.00\"}, \"attributes\": {\"unit_price\": \"300.00\", \"total_price\": \"2400.00\"}}',NULL,'2025-09-09 01:38:04','2025-09-09 01:38:04'),(1724,NULL,'default','created','App\\Models\\PermohonanBarangDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"no_item\": 2, \"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sisa_barang\": 0, \"sparepart_id\": 56, \"permohonan_id\": 2, \"jumlah_permintaan\": 10}}',NULL,'2025-09-09 01:42:07','2025-09-09 01:42:07'),(1728,NULL,'default','created','App\\Models\\OrderListDetail','created',4,'App\\Models\\User',27,'{\"attributes\": {\"qty_po\": 0, \"nama_part\": \"HYDRAULIC OIL\", \"satuan_id\": 11, \"keterangan\": null, \"nama_merek\": \"-\", \"nomor_part\": \"SPR-004\", \"sparepart_id\": 56, \"order_list_id\": 2, \"jumlah_permintaan\": 10}}',NULL,'2025-09-09 01:42:36','2025-09-09 01:42:36'),(1730,NULL,'default','created','App\\Models\\PurchaseOrderDetail','created',9,'App\\Models\\User',24,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"kode_merek\": \"CAT\", \"nama_merek\": \"CATERPILLAR\", \"nomor_part\": \"SPR-004\", \"unit_price\": \"100000.00\", \"kode_satuan\": \"PCS\", \"nama_satuan\": \"PIECES\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"sparepart_id\": 56, \"qty_requested\": 10, \"purchase_order_id\": 2}}',NULL,'2025-09-09 01:43:28','2025-09-09 01:43:28'),(1732,NULL,'default','updated','App\\Models\\OrderListDetail','updated',4,'App\\Models\\User',24,'{\"old\": {\"qty_po\": 0}, \"attributes\": {\"qty_po\": 10}}',NULL,'2025-09-09 01:43:29','2025-09-09 01:43:29'),(1733,NULL,'default','created','App\\Models\\OrderListPo','created',4,'App\\Models\\User',24,'{\"attributes\": {\"qty_po\": 10, \"nomor_po\": \"0002/PO-HO/25\", \"order_list_id\": 2, \"supplier_name\": \"PT. SUPPLIER UTAMA\", \"order_list_detail_id\": 4}}',NULL,'2025-09-09 01:43:29','2025-09-09 01:43:29'),(1743,NULL,'default','created','App\\Models\\GoodsReceiptDetail','created',5,'App\\Models\\User',27,'{\"attributes\": {\"nama_part\": \"HYDRAULIC OIL\", \"keterangan\": null, \"nomor_part\": \"SPR-004\", \"unit_price\": \"100000.00\", \"qty_ordered\": 10, \"total_price\": \"1000000.00\", \"qty_received\": 10, \"sparepart_id\": 56, \"qty_delivered\": 0, \"goods_receipt_id\": 2}}',NULL,'2025-09-09 01:44:27','2025-09-09 01:44:27'),(1745,NULL,'default','updated','App\\Models\\Inventory','updated',186,'App\\Models\\User',27,'{\"old\": {\"quantity\": 0}, \"attributes\": {\"quantity\": 10}}',NULL,'2025-09-09 01:44:27','2025-09-09 01:44:27'),(1746,NULL,'default','Added 10 stock to inventory: Barang masuk dari GR: 0001/GR-CAB/25','App\\Models\\Inventory',NULL,186,'App\\Models\\User',27,'[]',NULL,'2025-09-09 01:44:27','2025-09-09 01:44:27');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configs`
--

LOCK TABLES `configs` WRITE;
/*!40000 ALTER TABLE `configs` DISABLE KEYS */;
INSERT INTO `configs` VALUES (1,'app_name','WMS','text','general','App Name',NULL,NULL,2,NULL,'2025-06-14 01:50:09'),(2,'app_logox','configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg','file','general','Logo',NULL,NULL,1,NULL,'2025-06-10 15:49:24'),(3,'app_description','WMS Application','text','general','App Description',NULL,NULL,3,NULL,NULL),(4,'app_keywords','WMS, Warehouse Management System','text','general','App Keyword',NULL,NULL,4,NULL,NULL),(5,'app_author','Runa','text','general','App Author',NULL,NULL,5,NULL,NULL),(6,'order_list_masa_aktif_days','20','number','order_list','Masa Aktif Order List (Hari)',NULL,'required|integer|min:1|max:365',1,'2025-07-15 22:58:38','2025-07-28 22:25:30'),(7,'order_list_masa_aktif_description','Masa aktif default untuk Order List baru (dalam hari)','textarea','order_list','Deskripsi Masa Aktif',NULL,'nullable|string|max:500',2,'2025-07-15 22:58:38','2025-07-15 22:58:38'),(8,'app_version','1.0.0','text','general','App Version',NULL,NULL,6,NULL,NULL);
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `jalur_pengiriman` enum('darat','laut','udara') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jasa_pengiriman` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `status` enum('draft','submitted') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `satuan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES (183,53,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(184,54,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(185,55,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(186,56,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(187,57,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,1,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(188,58,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(189,59,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,24,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(190,60,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(191,61,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(192,62,18,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(198,53,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(199,54,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(200,55,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(201,56,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(202,57,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(203,58,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(204,59,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,27,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(205,60,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(206,61,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(207,62,19,0,5,20,'PCS','Initial inventory record for global sparepart',1,NULL,NULL,'2025-07-28 17:42:30','2025-09-09 01:47:15',NULL),(208,75,18,0,5,20,'PIECES','Auto created from GR: 0002/GR-HO/08/25',24,NULL,NULL,'2025-08-18 12:42:04','2025-09-09 01:47:15',NULL),(209,76,18,0,5,20,'PIECES','Auto created from GR: 0002/GR-HO/08/25',24,NULL,NULL,'2025-08-18 12:42:04','2025-09-09 01:47:15',NULL),(210,53,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(211,54,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(212,55,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(213,56,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(214,57,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(215,58,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(216,59,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(217,60,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(218,61,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(219,62,20,0,5,20,'PCS','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(220,75,20,0,5,20,'PIECES','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL),(221,76,20,0,5,20,'PIECES','Auto-generated for existing location',1,1,NULL,'2025-09-05 00:05:49','2025-09-09 01:47:15',NULL);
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
INSERT INTO `item_group_items` VALUES (30,6,53,1,1,NULL,'2025-09-03 00:21:46','2025-09-03 00:21:46');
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_data_lokasi`
--

LOCK TABLES `master_data_lokasi` WRITE;
/*!40000 ALTER TABLE `master_data_lokasi` DISABLE KEYS */;
INSERT INTO `master_data_lokasi` VALUES (18,'PUSAT (HO) - JAKARTA','HO','Jakarta','DKI Jakarta','Indonesia','12190','Jl. Sudirman No. 123, Jakarta Pusat','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL),(19,'SITE (CABANG) - CIKARANG','CAB','Cikarang','Jawa Barat','Indonesia','17530','Jl. Industri Raya No. 45, Cikarang, Bekasi','2025-07-28 15:33:51','2025-07-28 15:33:51',NULL,1,1,NULL),(20,'SOLO (CABANG) - JATENG','SOC','Solo','Jawa Tengah','Indonesia','11530','Jl. Raya Pejuangan No. 1','2025-09-03 19:05:31','2025-09-03 19:05:53',NULL,1,1,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_sparepart`
--

LOCK TABLES `master_sparepart` WRITE;
/*!40000 ALTER TABLE `master_sparepart` DISABLE KEYS */;
INSERT INTO `master_sparepart` VALUES (53,'SPR-001','OIL FILTER','10-15W','Oil filter untuk mesin diesel',8,5,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(54,'SPR-002','AIR FILTER','Standard','Air filter untuk sistem udara',8,3,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(55,'SPR-003','FUEL FILTER','10 Micron','Fuel filter untuk sistem bahan bakar',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(56,'SPR-004','HYDRAULIC OIL','ISO VG 46','Hydraulic oil untuk sistem hidrolik',8,10,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(57,'SPR-005','ENGINE OIL','15W-40','Engine oil untuk mesin diesel',8,8,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(58,'SPR-006','BRAKE PAD','Standard','Brake pad untuk sistem rem',8,6,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(59,'SPR-007','SPARK PLUG','NGK BPR6ES','Spark plug untuk mesin bensin',8,12,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(60,'SPR-008','BELT TIMING','6PK-2000','Timing belt untuk mesin',8,2,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(61,'SPR-009','WATER PUMP','Standard','Water pump untuk sistem pendingin',8,1,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(62,'SPR-010','RADIATOR HOSE','32mm','Radiator hose untuk sistem pendingin',8,4,1,NULL,NULL,'2025-07-28 17:42:23','2025-07-28 17:42:23',NULL,0),(64,'12345','NI PART 1','','',8,0,27,NULL,NULL,'2025-08-14 02:13:21','2025-08-14 02:13:21',NULL,1),(74,'XXXX','YYYYY','','',8,0,24,NULL,NULL,'2025-08-14 03:20:22','2025-08-14 03:20:22',NULL,1),(75,'12345678','KOMPAS DIGITAL','','',8,0,24,NULL,NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32',NULL,1),(76,'12345679','METERAN DIGITAL','','',8,0,24,NULL,NULL,'2025-08-18 06:39:32','2025-08-18 06:39:32',NULL,1),(77,'1767123','SEPATU SAFETY','','',8,0,27,NULL,NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15',NULL,1),(78,'7887123','SENDAL SAFETY','','',8,0,27,NULL,NULL,'2025-08-18 06:53:15','2025-08-18 06:53:15',NULL,1);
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
INSERT INTO `master_unit` VALUES (12,1,'EXCA-001','EXCAVATOR KOMATSU PC200',1,9,'SN001-KOM-PC200',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(13,1,'EXCA-002','EXCAVATOR KOMATSU PC300',1,9,'SN002-KOM-PC300',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(14,1,'DOZER-001','BULLDOZER KOMATSU D85',1,9,'SN003-KOM-D85',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(15,1,'LOADER-001','WHEEL LOADER KOMATSU WA500',1,9,'SN004-KOM-WA500',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL),(16,1,'TRUCK-001','DUMP TRUCK KOMATSU HD785',1,9,'SN005-KOM-HD785',18,NULL,'2025-07-28 16:07:33','2025-08-13 03:11:53',NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=162 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2025_06_10_073203_create_permission_tables',1),(6,'2025_06_10_223825_create_configs_table',2),(7,'2025_06_11_223740_create_master_data_lokasi_table',3),(8,'2024_03_21_000001_create_master_satuan_table',4),(9,'2024_03_21_000002_create_master_unit_table',5),(11,'2025_06_11_234230_create_master_jenis_barang_table',7),(12,'2025_06_12_002923_create_master_posisi_barang_table',8),(15,'2025_06_12_003655_create_master_supplier_table',9),(16,'2025_06_12_010145_add_columns_to_master_posisi_barang_table',10),(17,'2025_06_12_010732_add_columns_to_master_supplier_table',11),(18,'2025_06_12_011434_create_master_status_order_list_table',12),(19,'2025_06_11_232356_create_master_merek_table',13),(20,'2025_06_12_230405_add_kode_merek_to_master_merek_table',14),(23,'2025_06_12_004929_update_existing_master_satuan_records',15),(24,'2025_06_12_231107_create_master_jenis_unit_table',15),(26,'2025_06_12_234024_add_deleted_at_to_master_unit_table',16),(27,'2025_06_12_233648_update_master_unit_table_add_foreign_keys',17),(28,'2025_06_12_234024_add_updated_by_to_master_jenis_unit_table',17),(29,'2025_06_13_003547_add_updated_by_to_master_unit_table',17),(30,'2025_06_13_003708_add_updated_by_to_master_unit_table',17),(31,'2025_06_13_003830_add_created_by_and_updated_by_to_master_unit_table',18),(32,'2025_06_13_004639_create_master_biaya_tambahan_table',19),(33,'2025_06_13_015049_add_biaya_tambahan_permissions',19),(34,'2025_06_13_031456_create_master_kelompok_table',20),(35,'2025_06_13_031457_add_kelompok_permissions',20),(36,'2025_06_13_032216_add_kelompok_permissions',21),(37,'2024_03_21_create_master_sparepart_table',22),(38,'2025_06_13_073433_create_activity_log_table',23),(39,'2025_06_13_073434_add_event_column_to_activity_log_table',23),(40,'2025_06_13_073435_add_batch_uuid_column_to_activity_log_table',23),(41,'2025_06_14_074302_remove_kode_supplier_from_master_supplier_table',24),(42,'2025_06_14_074839_remove_supplier_fields_from_master_data_lokasi_table',25),(43,'2025_06_14_080827_update_sparepart_permission_name',26),(44,'2025_06_14_090509_remove_fields_from_master_biaya_tambahan_table',27),(45,'2025_06_14_091609_add_user_tracking_to_master_tables',28),(46,'2025_06_14_092908_add_employee_fields_to_users_table',29),(47,'2025_06_14_095120_add_tracking_columns_to_users_table',30),(48,'2025_06_14_095318_add_deleted_at_to_users_table',31),(49,'2025_06_16_003311_add_province_and_country_to_master_data_lokasi_table',32),(50,'2025_06_22_221129_create_permohonan_barang_table',33),(51,'221200_create_permohonan_barang_detail_table',34),(52,'2025_06_22_230627_add_signature_to_users_table',35),(53,'2025_06_23_001728_add_status_to_permohonan_barang_table',36),(54,'2025_06_23_003722_create_notifications_table',37),(55,'2025_01_15_000001_create_order_list_table',38),(56,'2025_01_15_000002_create_order_list_detail_table',38),(57,'2025_01_15_000003_create_order_list_work_order_table',38),(58,'2025_01_15_000004_create_order_list_po_table',38),(59,'2025_01_15_000005_add_unit_code_to_permohonan_barang_table',39),(60,'2025_01_15_000006_create_purchase_orders_table',40),(61,'2025_01_15_000007_create_purchase_order_details_table',40),(62,'2025_01_15_000008_create_purchase_order_order_list_table',40),(63,'2025_06_28_171048_create_permission_groups_table',41),(64,'2025_06_28_171140_add_group_id_to_permissions_table',42),(65,'2025_01_16_000001_add_lokasi_id_to_operational_tables',43),(66,'2025_06_27_111814_create_inventory_table',44),(67,'2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table',45),(68,'2025_06_28_221710_add_workflow_fields_to_order_list_table',46),(69,'2025_06_28_224136_update_permohonan_barang_status_enum',47),(70,'2025_06_29_000110_create_master_jabatan_table',48),(71,'2025_06_29_001007_update_users_table_add_jabatan_id',49),(72,'2025_06_29_010439_add_title_and_message_to_notifications_table',50),(73,'2025_06_29_010732_add_permohonan_barang_id_to_notifications_table',51),(74,'2025_06_29_011106_add_action_to_notifications_table',52),(75,'2025_06_29_011352_fix_notifications_id_autoincrement',53),(76,'2025_06_29_011700_make_data_nullable_in_notifications_table',54),(77,'2025_06_29_022424_fix_notifications_uuid_to_auto_increment',55),(78,'2025_06_29_024149_add_acknowledged_status_to_permohonan_barang',56),(79,'2025_06_29_025941_add_closed_fields_to_permohonan_barang_table',57),(80,'2025_06_29_030059_add_closed_status_to_permohonan_barang_enum',58),(81,'2025_06_29_102436_add_avatar_to_users_table',59),(82,'2025_06_29_103638_add_phone_and_alamat_to_users_table',60),(83,'2025_07_03_083523_remove_periode_bulan_from_permohonan_barang_table',61),(84,'2025_07_06_073042_remove_merek_jenis_satuan_from_sparepart_table',62),(85,'2025_07_06_075348_create_brands_table',63),(86,'2025_07_06_151550_update_master_unit_collation',64),(87,'2025_07_06_164540_create_item_groups_table',65),(88,'2025_07_06_164548_create_item_group_items_table',66),(89,'2025_07_06_165736_add_soft_deletes_and_user_tracking_to_item_groups_table',67),(90,'2025_07_06_170636_add_user_tracking_to_item_group_items_table',68),(91,'2025_07_06_184607_create_sparepart_interchanges_table',69),(92,'2025_07_06_185627_create_stock_outs_table',70),(93,'2025_07_06_185631_create_stock_out_items_table',71),(94,'2025_07_06_224846_add_satuan_id_to_permohonan_barang_detail_table',72),(95,'2025_07_06_234127_add_satuan_id_to_order_list_detail_table',73),(96,'2025_07_07_002930_create_inquiries_table',74),(97,'2025_07_07_002936_create_inquiry_details_table',75),(98,'2025_07_07_002945_create_inquiry_supplier_table',76),(99,'2025_07_08_173512_modify_master_sparepart_table_add_jenis_barang_remove_supplier_kelompok',77),(100,'2025_07_09_044241_remove_kode_merek_from_master_unit_table',78),(101,'2025_07_09_105424_add_feedback_fields_to_inquiry_supplier_table',79),(102,'2025_07_10_054633_add_feedback_fields_to_inquiry_suppliers_table',80),(103,'2025_07_12_030523_add_nama_satuan_to_purchase_order_details_table',81),(104,'2025_07_12_040440_add_acknowledged_fields_to_purchase_orders_table',82),(105,'2025_07_16_031734_make_order_list_fields_nullable_in_inquiry_details_table',83),(107,'2025_07_16_041955_create_inquiry_supplier_feedbacks_table',84),(108,'2025_07_16_035901_add_unit_fields_to_inquiries_table',85),(109,'2025_07_16_062053_add_financial_fields_to_purchase_orders_table',86),(110,'2025_07_16_063221_add_calculated_financial_fields_to_purchase_orders_table',87),(111,'2025_07_20_214420_create_purchase_order_biaya_tambahan_table',88),(112,'2025_07_20_222124_add_jenis_barang_to_purchase_orders_table',89),(113,'2025_07_21_004026_modify_sparepart_id_nullable_in_purchase_order_details',90),(114,'2025_07_21_083536_create_delivery_orders_table',91),(115,'2025_07_21_083720_create_delivery_order_details_table',92),(116,'2025_07_21_090801_create_goods_receipts_table',93),(117,'2025_07_21_090846_create_goods_receipt_details_table',94),(118,'2025_07_22_074406_add_cross_location_fields_to_delivery_orders_and_goods_receipts',95),(119,'2025_07_22_085408_create_purchase_invoices_table',96),(120,'2025_07_22_085449_create_purchase_invoice_details_table',97),(121,'2025_07_24_054043_add_attendance_to_purchase_orders_table',98),(122,'2025_07_24_082503_add_priority_to_permohonan_barang_table',99),(123,'2025_07_25_000003_add_delivery_location_to_purchase_orders',100),(124,'2025_07_25_000007_add_submitted_status_to_order_list',101),(125,'2025_07_25_000009_remove_lokasi_id_from_master_sparepart',102),(126,'2025_07_29_023309_add_order_list_id_to_delivery_orders_table',103),(127,'2025_07_29_023334_add_order_list_detail_id_to_delivery_order_details_table',104),(128,'2025_07_29_033555_update_goods_receipts_nullable_fields',105),(129,'2025_07_29_033831_update_goods_receipt_details_nullable_fields',106),(130,'2025_07_29_035408_add_processed_to_do_to_order_list_status_enum',107),(131,'2025_07_31_083816_update_pph23_to_percentage_in_purchase_orders_table',108),(132,'2025_08_04_033031_add_calculated_pph23_amount_to_purchase_orders_table',109),(133,'2025_08_10_100302_create_role_locations_table',110),(134,'2025_08_10_100816_add_display_name_and_description_to_roles_table',111),(135,'2025_08_10_200000_add_status_and_fields_to_stock_outs_table',112),(136,'2025_08_10_224811_make_kelompok_id_nullable_in_stock_outs_table',113),(137,'2025_08_10_225433_add_satuan_id_to_stock_out_items_table',114),(138,'2025_08_13_100740_add_unit_id_to_stock_outs_table',115),(139,'2025_08_13_101054_add_lokasi_id_to_master_unit_table',116),(140,'2025_08_14_063539_add_is_non_inventory_to_master_sparepart_table',117),(141,'2025_08_14_063559_add_non_inventory_fields_to_order_list_detail_table',118),(142,'2025_08_14_094705_add_non_inventory_fields_to_purchase_order_details_table',119),(143,'2025_08_18_142032_add_revision_fields_to_purchase_orders_table',120),(144,'2025_08_18_143234_add_is_revision_to_purchase_order_details_table',121),(145,'2025_08_18_144338_add_revisi_no_to_purchase_orders_table',122),(146,'2025_08_18_144406_create_purchase_order_revision_history_table',123),(147,'2025_08_18_183402_simplify_goods_receipt_tables',124),(148,'2025_08_18_185646_add_revisi_form_to_purchase_orders_table',125),(149,'2025_08_18_233626_create_stock_opnames_table',126),(150,'2025_08_18_233653_create_stock_opname_details_table',127),(151,'2025_08_25_053816_add_shipping_fields_to_delivery_orders_table',128),(152,'2025_08_25_061054_add_jenis_barang_id_to_stock_opnames_table',129),(153,'2025_08_27_035054_add_satuan_to_inquiry_supplier_feedbacks_table',130),(154,'2025_08_27_065149_add_nomor_invoice_supplier_to_purchase_invoices_table',131),(155,'2025_09_04_023856_add_jenis_barang_to_order_list_table',132),(156,'2025_09_04_025104_make_jenis_barang_mandatory_in_order_list',133),(157,'2025_09_05_041128_make_unit_code_nullable_in_order_list_table',134),(158,'2025_09_05_051527_make_unit_name_and_serial_number_nullable_in_order_list_table',135),(159,'2025_09_05_055712_add_kode_merek_and_kode_satuan_to_purchase_order_details_table',136),(160,'2025_01_20_000001_add_revision_fields_to_order_list_table',137),(161,'2025_09_09_053240_add_tanggal_po_to_order_list_po_table',138);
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
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(12,'App\\Models\\User',24),(12,'App\\Models\\User',25),(12,'App\\Models\\User',26),(13,'App\\Models\\User',27),(13,'App\\Models\\User',28),(13,'App\\Models\\User',29),(13,'App\\Models\\User',30);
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
-- Table structure for table `order_list`
--

DROP TABLE IF EXISTS `order_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint unsigned DEFAULT NULL,
  `nomor_ol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` enum('urgent','normal') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `jenis_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','revision','processed_to_po','processed_to_do','outstanding_po','completed','closed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `tanggal_ol` date NOT NULL,
  `masa_aktif` date NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revision_reason` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list`
--

LOCK TABLES `order_list` WRITE;
/*!40000 ALTER TABLE `order_list` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_detail`
--

LOCK TABLES `order_list_detail` WRITE;
/*!40000 ALTER TABLE `order_list_detail` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_list_work_order`
--

LOCK TABLES `order_list_work_order` WRITE;
/*!40000 ALTER TABLE `order_list_work_order` DISABLE KEYS */;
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
INSERT INTO `permission_groups` VALUES (1,'dashboard','Dashboard','Dashboard dan laporan utama sistem','home',1,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(2,'user_management','Manajemen User','Pengelolaan user, role, dan permission','users',2,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(3,'operations','Operasi','Work Order, Order List, dan Purchase Order','clipboard',3,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(4,'inventory','Inventory','Pengelolaan inventory dan sparepart','package',4,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(5,'master_data','Master Data','Data master sistem (lokasi, unit, supplier, dll)','database',5,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(6,'system','Sistem','Pengaturan sistem dan aktivitas','settings',6,'2025-06-28 16:16:55','2025-06-28 16:16:55'),(7,'legacy','Legacy','Permission lama yang belum dikelompokkan','archive',99,'2025-06-28 16:17:11','2025-06-28 16:17:11'),(8,'report','Report','Pengaturan report sistem','book',7,NULL,NULL);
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
INSERT INTO `permissions` VALUES (1,'view_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(2,'create_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(3,'edit_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(4,'delete_users','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(5,'view_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(6,'create_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(7,'edit_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(8,'delete_roles','web',2,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(9,'view_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(10,'create_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(11,'edit_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(12,'delete_products','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(13,'view_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(14,'create_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(15,'edit_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(16,'delete_categories','web',7,'2025-06-10 08:16:26','2025-07-06 12:12:05'),(17,'view_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(18,'create_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(19,'edit_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(20,'delete_permissions','web',2,'2025-06-10 15:17:40','2025-07-06 12:12:05'),(22,'manage_configs','web',6,'2025-06-10 15:41:02','2025-07-06 12:12:05'),(23,'view_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(24,'create_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(25,'edit_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(26,'delete_lokasi','web',5,'2025-06-11 15:51:46','2025-07-06 12:12:05'),(27,'view_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(28,'create_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(29,'edit_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(30,'delete_satuan','web',5,'2025-06-11 16:11:07','2025-07-06 12:12:05'),(31,'view_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(32,'create_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(33,'edit_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(34,'delete_unit','web',5,'2025-06-11 16:17:23','2025-07-06 12:12:05'),(35,'view_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(36,'create_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(37,'edit_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(38,'delete_merek','web',5,'2025-06-11 16:26:45','2025-07-06 12:12:05'),(39,'view_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(40,'create_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(41,'edit_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(42,'delete_jenis_barang','web',5,'2025-06-11 16:45:46','2025-07-06 12:12:05'),(43,'view_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(44,'create_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(45,'edit_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(46,'delete_posisi_barang','web',5,'2025-06-11 17:32:34','2025-07-06 12:12:05'),(47,'view_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(48,'create_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(49,'edit_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(50,'delete_supplier','web',5,'2025-06-11 17:41:13','2025-07-06 12:12:05'),(51,'view_dashboard','web',1,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(52,'view_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(53,'edit_settings','web',6,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(54,'view_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(55,'create_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(56,'edit_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(57,'delete_status_order','web',5,'2025-06-11 18:18:41','2025-07-06 12:12:05'),(58,'view_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(59,'create_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(60,'edit_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(61,'delete_jenis_unit','web',5,'2025-06-12 16:13:33','2025-07-06 12:12:05'),(66,'view_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(67,'create_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(68,'edit_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(69,'delete_biaya_tambahan','web',5,'2025-06-12 18:51:11','2025-07-06 12:12:05'),(74,'view_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(75,'create_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(76,'edit_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(77,'delete_kelompok','web',5,'2025-06-12 20:22:35','2025-07-06 12:12:05'),(78,'view_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(79,'create_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(80,'edit_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(81,'delete_sparepart','web',4,'2025-06-12 20:48:50','2025-07-06 12:12:05'),(82,'view_activities','web',6,'2025-06-13 01:05:47','2025-07-06 12:12:05'),(83,'view_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(84,'create_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(85,'edit_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(86,'delete_karyawan','web',2,'2025-06-14 02:34:20','2025-07-06 12:12:05'),(87,'view_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(88,'create_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(89,'edit_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(90,'delete_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(91,'acknowledge_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(92,'approve_work_order','web',3,'2025-06-22 15:25:31','2025-07-06 12:12:05'),(93,'view_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(94,'create_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(95,'edit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(96,'delete_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(97,'submit_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(98,'cancel_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(99,'close_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(100,'add_po_info_order_list','web',3,'2025-06-24 21:21:36','2025-07-06 12:12:05'),(101,'purchase-order-list','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(102,'purchase-order-create','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(103,'purchase-order-edit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(104,'purchase-order-delete','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(105,'purchase-order-approve','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(106,'purchase-order-submit','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(107,'purchase-order-process','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(108,'purchase-order-close','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(109,'purchase-order-cancel','web',3,'2025-06-24 21:45:29','2025-07-06 12:12:05'),(111,'submit_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(112,'close_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(113,'cancel_work_order','web',3,'2025-06-28 16:27:52','2025-06-28 16:27:52'),(114,'reject_work_order','web',3,'2025-06-28 16:27:59','2025-06-28 16:27:59'),(115,'view_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(116,'create_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(117,'edit_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(118,'delete_inventory','web',4,'2025-06-28 16:30:43','2025-07-06 12:12:05'),(119,'create_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(120,'view_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(121,'edit_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(122,'acknowledge_order_list','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(123,'acknowledge_purchase_order','web',3,'2025-06-28 16:36:25','2025-07-06 12:12:05'),(124,'approve_order_list','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(125,'approve_purchase_order','web',3,'2025-06-28 16:36:26','2025-07-06 12:12:05'),(126,'view_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(127,'create_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(128,'edit_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(129,'delete_jabatan','web',2,'2025-06-28 17:09:38','2025-06-28 17:09:38'),(130,'view_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(131,'create_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(132,'edit_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(133,'delete_brand','web',5,'2025-07-06 00:57:17','2025-07-06 00:59:04'),(134,'view_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(135,'create_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(136,'edit_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(137,'delete_item_groups','web',5,'2025-07-06 10:10:31','2025-07-06 10:22:47'),(138,'view_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(139,'create_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(140,'edit_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(141,'delete_stock_outs','web',4,'2025-07-06 12:08:56','2025-07-06 12:12:05'),(142,'view_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(143,'create_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(144,'edit_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(145,'delete_inquiry','web',3,'2025-07-06 18:05:34','2025-07-06 18:05:34'),(146,'purchase-order-acknowledge','web',3,'2025-07-11 21:05:54','2025-07-11 21:05:54'),(147,'delivery-order-list','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(148,'delivery-order-create','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(149,'delivery-order-edit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(150,'delivery-order-delete','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(151,'delivery-order-submit','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(152,'delivery-order-acknowledge','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(153,'delivery-order-approve','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(154,'delivery-order-process','web',3,'2025-07-21 01:47:54','2025-07-21 01:47:54'),(155,'goods-receipt-list','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(156,'goods-receipt-create','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(157,'goods-receipt-edit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(158,'goods-receipt-delete','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(159,'goods-receipt-submit','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(160,'goods-receipt-acknowledge','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(161,'goods-receipt-approve','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(162,'goods-receipt-process','web',4,'2025-07-21 02:14:26','2025-07-21 02:14:26'),(171,'purchase-invoice-list','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(172,'purchase-invoice-create','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(173,'purchase-invoice-edit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(174,'purchase-invoice-delete','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(175,'purchase-invoice-submit','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(176,'purchase-invoice-acknowledge','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(177,'purchase-invoice-approve','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(178,'purchase-invoice-pay','web',4,'2025-07-22 02:07:16','2025-07-22 02:07:16'),(179,'view_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(180,'create_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(181,'edit_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(182,'delete_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(183,'approve_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(184,'submit_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(185,'process_purchase_invoice','web',3,'2025-07-28 15:40:51','2025-07-28 15:40:51'),(186,'view_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(187,'create_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(188,'edit_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(189,'delete_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(190,'approve_stock_opname','web',4,'2025-08-18 17:09:37','2025-08-18 17:09:37'),(191,'view_reports','web',8,'2025-08-18 18:30:09','2025-08-18 18:30:09'),(192,'export_reports','web',8,'2025-08-18 18:30:09','2025-08-18 18:30:09'),(193,'view_mutasi_pembelian','web',8,'2025-08-21 20:04:55','2025-08-21 20:04:55'),(194,'export_mutasi_pembelian','web',8,'2025-08-21 20:04:55','2025-08-21 20:04:55'),(195,'view_rekap_supplier','web',8,'2025-08-21 21:33:30','2025-08-21 21:33:30'),(196,'view_detail_supplier','web',8,'2025-08-21 21:33:30','2025-08-21 21:33:30');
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang`
--

LOCK TABLES `permohonan_barang` WRITE;
/*!40000 ALTER TABLE `permohonan_barang` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permohonan_barang_detail`
--

LOCK TABLES `permohonan_barang_detail` WRITE;
/*!40000 ALTER TABLE `permohonan_barang_detail` DISABLE KEYS */;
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
  `nomor_invoice_supplier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `kode_merek` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_satuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_satuan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty_requested` int NOT NULL,
  `qty_ordered` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_revision` tinyint(1) NOT NULL DEFAULT '0',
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_details`
--

LOCK TABLES `purchase_order_details` WRITE;
/*!40000 ALTER TABLE `purchase_order_details` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_order_list`
--

LOCK TABLES `purchase_order_order_list` WRITE;
/*!40000 ALTER TABLE `purchase_order_order_list` DISABLE KEYS */;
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
  `nomor_part` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_part` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_merek` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty_requested` int NOT NULL,
  `qty_ordered_before` int NOT NULL,
  `qty_ordered_after` int NOT NULL,
  `unit_price_before` decimal(15,2) NOT NULL,
  `unit_price_after` decimal(15,2) NOT NULL,
  `total_price_before` decimal(15,2) NOT NULL,
  `total_price_after` decimal(15,2) NOT NULL,
  `revision_reason` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_revision_history`
--

LOCK TABLES `purchase_order_revision_history` WRITE;
/*!40000 ALTER TABLE `purchase_order_revision_history` DISABLE KEYS */;
INSERT INTO `purchase_order_revision_history` VALUES (1,45,1,59,'SPR-007','SPARK PLUG','CATERPILLAR',10,10,15,100000.00,120000.00,1000000.00,1800000.00,'Order Kurang ya',24,'2025-08-18 07:54:32','2025-08-18 07:54:32','2025-08-18 07:54:32'),(2,1,2,53,'SPR-001','OIL FILTER','CATERPILLAR',10,10,10,100000.00,3.00,1000000.00,30.00,'salah harga',24,'2025-09-09 01:14:44','2025-09-09 01:14:44','2025-09-09 01:14:44'),(3,1,2,54,'SPR-002','AIR FILTER','CATERPILLAR',7,7,7,200000.00,200.00,1400000.00,1400.00,'salah harga',24,'2025-09-09 01:14:44','2025-09-09 01:14:44','2025-09-09 01:14:44'),(4,1,2,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,250000.00,250.00,2000000.00,2000.00,'salah harga',24,'2025-09-09 01:14:44','2025-09-09 01:14:44','2025-09-09 01:14:44'),(5,1,2,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,250000.00,250.00,2000000.00,2000.00,'salah harga',24,'2025-09-09 01:14:44','2025-09-09 01:14:44','2025-09-09 01:14:44'),(6,1,3,53,'SPR-001','OIL FILTER','CATERPILLAR',10,10,1,3.00,3.00,30.00,3.00,'salah harga',24,'2025-09-09 01:16:44','2025-09-09 01:16:44','2025-09-09 01:16:44'),(7,1,3,54,'SPR-002','AIR FILTER','CATERPILLAR',7,7,7,200.00,2.00,1400.00,14.00,'salah harga',24,'2025-09-09 01:16:45','2025-09-09 01:16:45','2025-09-09 01:16:45'),(8,1,3,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,250.00,2.50,2000.00,20.00,'salah harga',24,'2025-09-09 01:16:45','2025-09-09 01:16:45','2025-09-09 01:16:45'),(9,1,3,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,250.00,2.50,2000.00,20.00,'salah harga',24,'2025-09-09 01:16:45','2025-09-09 01:16:45','2025-09-09 01:16:45'),(10,1,4,53,'SPR-001','OIL FILTER','CATERPILLAR',10,1,10000,3.00,300000.00,3.00,3000000000.00,'test',24,'2025-09-09 01:32:19','2025-09-09 01:32:19','2025-09-09 01:32:19'),(11,1,4,54,'SPR-002','AIR FILTER','CATERPILLAR',7,7,7,2.00,20000.00,14.00,140000.00,'test',24,'2025-09-09 01:32:19','2025-09-09 01:32:19','2025-09-09 01:32:19'),(12,1,4,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,2.50,300.00,20.00,2400.00,'test',24,'2025-09-09 01:32:19','2025-09-09 01:32:19','2025-09-09 01:32:19'),(13,1,4,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,2.50,3.00,20.00,24.00,'test',24,'2025-09-09 01:32:19','2025-09-09 01:32:19','2025-09-09 01:32:19'),(14,1,5,53,'SPR-001','OIL FILTER','CATERPILLAR',10,10000,10000,300000.00,200000.00,3000000000.00,2000000000.00,'salah harga',24,'2025-09-09 01:38:04','2025-09-09 01:38:04','2025-09-09 01:38:04'),(15,1,5,54,'SPR-002','AIR FILTER','CATERPILLAR',7,7,7000,20000.00,2000000.00,140000.00,14000000000.00,'salah harga',24,'2025-09-09 01:38:04','2025-09-09 01:38:04','2025-09-09 01:38:04'),(16,1,5,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,300.00,30000.00,2400.00,240000.00,'salah harga',24,'2025-09-09 01:38:04','2025-09-09 01:38:04','2025-09-09 01:38:04'),(17,1,5,55,'SPR-003','FUEL FILTER','CATERPILLAR',8,8,8,3.00,300.00,24.00,2400.00,'salah harga',24,'2025-09-09 01:38:04','2025-09-09 01:38:04','2025-09-09 01:38:04');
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
  `revision_reason` text COLLATE utf8mb4_unicode_ci,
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
  KEY `purchase_orders_original_po_id_foreign` (`original_po_id`),
  KEY `purchase_orders_revised_by_foreign` (`revised_by`),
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_orders`
--

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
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
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(66,1),(67,1),(68,1),(69,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(98,1),(99,1),(100,1),(101,1),(102,1),(103,1),(104,1),(105,1),(106,1),(107,1),(108,1),(109,1),(115,1),(116,1),(117,1),(118,1),(126,1),(127,1),(128,1),(129,1),(130,1),(131,1),(132,1),(133,1),(134,1),(135,1),(136,1),(137,1),(138,1),(139,1),(140,1),(141,1),(142,1),(143,1),(144,1),(145,1),(147,1),(148,1),(149,1),(150,1),(151,1),(152,1),(153,1),(154,1),(155,1),(156,1),(157,1),(158,1),(159,1),(160,1),(161,1),(162,1),(171,1),(172,1),(173,1),(174,1),(175,1),(176,1),(177,1),(178,1),(186,1),(187,1),(188,1),(189,1),(190,1),(191,1),(192,1),(193,1),(194,1),(195,1),(196,1),(22,12),(23,12),(24,12),(25,12),(26,12),(27,12),(28,12),(29,12),(30,12),(31,12),(32,12),(33,12),(34,12),(35,12),(36,12),(37,12),(38,12),(39,12),(40,12),(41,12),(42,12),(43,12),(44,12),(45,12),(46,12),(47,12),(48,12),(49,12),(50,12),(51,12),(58,12),(59,12),(60,12),(61,12),(66,12),(67,12),(68,12),(69,12),(74,12),(75,12),(76,12),(77,12),(78,12),(79,12),(80,12),(81,12),(82,12),(83,12),(84,12),(85,12),(86,12),(101,12),(102,12),(103,12),(104,12),(105,12),(106,12),(107,12),(108,12),(109,12),(119,12),(120,12),(121,12),(123,12),(125,12),(126,12),(127,12),(128,12),(129,12),(142,12),(143,12),(144,12),(145,12),(146,12),(147,12),(148,12),(149,12),(150,12),(151,12),(152,12),(153,12),(154,12),(155,12),(156,12),(157,12),(158,12),(159,12),(160,12),(161,12),(162,12),(171,12),(172,12),(173,12),(174,12),(175,12),(176,12),(177,12),(178,12),(23,13),(27,13),(31,13),(35,13),(39,13),(43,13),(47,13),(51,13),(58,13),(74,13),(78,13),(82,13),(87,13),(88,13),(89,13),(90,13),(91,13),(92,13),(93,13),(94,13),(95,13),(96,13),(98,13),(99,13),(100,13),(111,13),(112,13),(113,13),(115,13),(116,13),(117,13),(118,13),(138,13),(139,13),(140,13),(141,13),(147,13),(148,13),(149,13),(150,13),(151,13),(152,13),(153,13),(154,13),(155,13),(156,13),(157,13),(158,13),(159,13),(160,13),(161,13),(162,13),(186,13),(187,13),(188,13),(191,13),(193,13);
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
INSERT INTO `role_locations` VALUES (3,13,19,NULL,NULL),(7,1,18,NULL,NULL),(8,1,19,NULL,NULL),(11,12,18,NULL,NULL),(12,12,19,NULL,NULL);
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
INSERT INTO `roles` VALUES (1,'super-admin','web','Super Administrator','Full access to all features and locations','2025-06-10 08:16:26','2025-08-10 03:12:32'),(12,'ho','web','Head Office','Access to Head Office location only','2025-07-28 15:40:51','2025-08-10 03:13:13'),(13,'site','web','Site','Access to Site location only','2025-07-28 15:41:31','2025-08-10 03:13:13');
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
INSERT INTO `sparepart_interchanges` VALUES (1,53,54,NULL,NULL),(2,53,55,NULL,NULL);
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
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','counted','adjusted','verified') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `counted_by` bigint unsigned DEFAULT NULL,
  `counted_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_opname_details_stock_opname_id_foreign` (`stock_opname_id`),
  KEY `stock_opname_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `stock_opname_details_inventory_id_foreign` (`inventory_id`),
  KEY `stock_opname_details_counted_by_foreign` (`counted_by`),
  KEY `stock_opname_details_verified_by_foreign` (`verified_by`),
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
  `nomor_opname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `tanggal_opname` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('draft','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `type` enum('monthly','quarterly','yearly','special') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'monthly',
  `lokasi_id` bigint unsigned NOT NULL,
  `jenis_barang_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_opnames_nomor_opname_unique` (`nomor_opname`),
  KEY `stock_opnames_lokasi_id_foreign` (`lokasi_id`),
  KEY `stock_opnames_created_by_foreign` (`created_by`),
  KEY `stock_opnames_approved_by_foreign` (`approved_by`),
  KEY `stock_opnames_jenis_barang_id_foreign` (`jenis_barang_id`),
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','admin@admin.com',NULL,NULL,'2025-06-10 08:16:26','$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy','TWhbNnIn3WcUqdjpuHgTW0UXDXAAeIg0PsXrshVPci6GpP6UAZu1XBc9wSas',NULL,NULL,NULL,'2025-06-10 08:16:26','2025-07-28 15:55:22','SPV',17,18,1,'signatures/mOjrf8B4pwpUGd72yg0N8Z6PqxgNuAbWAYkVTjda.png','avatars/brvOm9jMIA3BXxrsAR5BmLcQKpn98PTbTNoS6vml.png',NULL),(24,'Budi Santoso','budi.santoso@company.com',NULL,NULL,NULL,'$2y$10$BTmmpi4WCe.ElX6XRGK15eqoESbGwDb2sWoE48.jdgxGlfWEbd6Cy',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Manager HO',12,18,1,NULL,NULL,NULL),(25,'Ahmad Wijaya','ahmad.wijaya@company.com',NULL,NULL,NULL,'$2y$10$xv0lIYibWmVGZQ.JxSXi8uEh9hRrIauoDplifImCW9NwDXlwjkxYK',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff PO',19,18,0,NULL,NULL,NULL),(26,'Dewi Kartika','dewi.kartika@company.com',NULL,NULL,NULL,'$2y$10$0zFhyYoySt3qToYz0ofQTOFARhCO4hsSzOSHoKOO.Temh818rRmv6',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff Inquiry',15,18,0,NULL,NULL,NULL),(27,'Sari Dewi','sari.dewi@company.com',NULL,NULL,NULL,'$2y$10$BGoJaW8SxKTxw6TfmqEp4eZEJ2LwGZeFFtUfxml6Qek41.Rh462My',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Supervisor Site',13,19,1,NULL,NULL,NULL),(28,'Rudi Hermawan','rudi.hermawan@company.com',NULL,NULL,NULL,'$2y$10$wl3N/3GMOTdUQLpIquy9Du2tRYaHLbC6wVXUXPCej3hij1dTbs0V.',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff WO',15,19,0,NULL,NULL,NULL),(29,'Linda Sari','linda.sari@company.com',NULL,NULL,NULL,'$2y$10$cWss3wLooY7qO5RWMGPh9.wUhTeNsf28XjWicmMllz1jVYt/JbrsC',NULL,NULL,NULL,NULL,'2025-07-28 15:51:29','2025-07-28 15:54:07','Staff OL',15,19,0,NULL,NULL,NULL),(30,'Indra','indra@wms.com',NULL,NULL,NULL,'$2y$10$lIDEqy.7cIucOEIkXLYSAul4BdhHlRDYS4hLI7M1qGspagYdz61r6',NULL,NULL,NULL,NULL,'2025-09-03 19:07:06','2025-09-03 19:07:06',NULL,13,20,1,NULL,NULL,NULL);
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

-- Dump completed on 2025-09-09  8:54:54
