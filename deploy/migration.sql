/*
 Navicat Premium Dump SQL

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 110803 (11.8.3-MariaDB)
 Source Host           : localhost:3307
 Source Schema         : db_wms

 Target Server Type    : MySQL
 Target Server Version : 110803 (11.8.3-MariaDB)
 File Encoding         : 65001

 Date: 22/09/2025 17:10:13
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for activity_log
-- ----------------------------
DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) unsigned DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`),
  KEY `activity_log_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `activity_log_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of activity_log
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for brands
-- ----------------------------
DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_brand` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_nama_brand_unique` (`nama_brand`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of brands
-- ----------------------------
BEGIN;
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (1, 'KOMATSU', 'Brand alat berat terkemuka dari Jepang', '2025-07-28 23:06:59', '2025-07-28 23:06:59');
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (2, 'CATERPILLAR', 'Brand alat berat terkemuka dari Amerika', '2025-07-28 23:06:59', '2025-07-28 23:06:59');
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (3, 'HITACHI', 'Brand alat berat dari Jepang', '2025-07-28 23:06:59', '2025-07-28 23:06:59');
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (4, 'VOLVO', 'Brand alat berat dari Swedia', '2025-07-28 23:06:59', '2025-07-28 23:06:59');
INSERT INTO `brands` (`id`, `nama_brand`, `keterangan`, `created_at`, `updated_at`) VALUES (5, 'LIEBHERR', 'Brand alat berat dari Jerman', '2025-07-28 23:06:59', '2025-07-28 23:06:59');
COMMIT;

-- ----------------------------
-- Table structure for configs
-- ----------------------------
DROP TABLE IF EXISTS `configs`;
CREATE TABLE `configs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) NOT NULL,
  `options` text DEFAULT NULL,
  `validation` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `configs_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of configs
-- ----------------------------
BEGIN;
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (1, 'app_name', 'WMS', 'text', 'general', 'App Name', NULL, NULL, 2, NULL, '2025-06-14 08:50:09');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (2, 'app_logox', 'configs/zQOYEA38wLltXA6yAqf8MZOtqbdCv0leyPIv42fQ.svg', 'file', 'general', 'Logo', NULL, NULL, 1, NULL, '2025-06-10 22:49:24');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (3, 'app_description', 'WMS Application', 'text', 'general', 'App Description', NULL, NULL, 3, NULL, NULL);
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (4, 'app_keywords', 'WMS, Warehouse Management System', 'text', 'general', 'App Keyword', NULL, NULL, 4, NULL, NULL);
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (5, 'app_author', 'Runa', 'text', 'general', 'App Author', NULL, NULL, 5, NULL, NULL);
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (6, 'order_list_masa_aktif_days', '20', 'number', 'order_list', 'Masa Aktif Order List (Hari)', NULL, 'required|integer|min:1|max:365', 1, '2025-07-16 05:58:38', '2025-07-29 05:25:30');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (7, 'order_list_masa_aktif_description', 'Masa aktif default untuk Order List baru (dalam hari)', 'textarea', 'order_list', 'Deskripsi Masa Aktif', NULL, 'nullable|string|max:500', 2, '2025-07-16 05:58:38', '2025-07-16 05:58:38');
INSERT INTO `configs` (`id`, `key`, `value`, `type`, `group`, `label`, `options`, `validation`, `order`, `created_at`, `updated_at`) VALUES (8, 'app_version', '1.0.0', 'text', 'general', 'App Version', NULL, NULL, 6, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for delivery_order_details
-- ----------------------------
DROP TABLE IF EXISTS `delivery_order_details`;
CREATE TABLE `delivery_order_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `delivery_order_id` bigint(20) unsigned DEFAULT NULL,
  `order_list_detail_id` bigint(20) unsigned DEFAULT NULL,
  `purchase_order_detail_id` bigint(20) unsigned DEFAULT NULL,
  `sparepart_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_part` varchar(50) DEFAULT NULL,
  `nama_part` varchar(255) DEFAULT NULL,
  `nama_merek` varchar(100) DEFAULT NULL,
  `satuan_id` bigint(20) unsigned DEFAULT NULL,
  `qty_ordered` int(11) DEFAULT 0,
  `qty_delivered` int(11) DEFAULT 0,
  `qty_received` int(11) DEFAULT 0,
  `unit_price` decimal(15,2) DEFAULT 0.00,
  `total_price` decimal(15,2) DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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
  CONSTRAINT `delivery_order_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`),
  CONSTRAINT `delivery_order_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`),
  CONSTRAINT `delivery_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`),
  CONSTRAINT `delivery_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of delivery_order_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for delivery_orders
-- ----------------------------
DROP TABLE IF EXISTS `delivery_orders`;
CREATE TABLE `delivery_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_do` varchar(50) DEFAULT NULL,
  `order_list_id` bigint(20) unsigned DEFAULT NULL,
  `purchase_order_id` bigint(20) unsigned DEFAULT NULL,
  `supplier_id` bigint(20) unsigned DEFAULT NULL,
  `supplier_name` varchar(100) DEFAULT NULL,
  `supplier_address` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_email` varchar(100) DEFAULT NULL,
  `tanggal_do` date DEFAULT NULL,
  `tanggal_estimasi_tiba` date DEFAULT NULL,
  `tanggal_aktual_tiba` date DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','in_transit','delivered','received','closed','cancelled') DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') DEFAULT 'normal',
  `keterangan` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `jalur_pengiriman` enum('darat','laut','udara') DEFAULT NULL,
  `jasa_pengiriman` varchar(255) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT 0.00,
  `currency` varchar(10) DEFAULT 'IDR',
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint(20) unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint(20) unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `delivered_by` bigint(20) unsigned DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `received_by` bigint(20) unsigned DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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
  CONSTRAINT `delivery_orders_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  CONSTRAINT `delivery_orders_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `delivery_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of delivery_orders
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for goods_receipt_details
-- ----------------------------
DROP TABLE IF EXISTS `goods_receipt_details`;
CREATE TABLE `goods_receipt_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `goods_receipt_id` bigint(20) unsigned NOT NULL,
  `delivery_order_detail_id` bigint(20) unsigned DEFAULT NULL,
  `purchase_order_detail_id` bigint(20) unsigned DEFAULT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `nomor_part` varchar(100) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) DEFAULT NULL,
  `satuan_id` bigint(20) unsigned NOT NULL,
  `qty_ordered` int(11) NOT NULL DEFAULT 0,
  `qty_delivered` int(11) NOT NULL DEFAULT 0,
  `qty_received` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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
  CONSTRAINT `goods_receipt_details_delivery_order_detail_id_foreign` FOREIGN KEY (`delivery_order_detail_id`) REFERENCES `delivery_order_details` (`id`),
  CONSTRAINT `goods_receipt_details_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `goods_receipt_details_purchase_order_detail_id_foreign` FOREIGN KEY (`purchase_order_detail_id`) REFERENCES `purchase_order_details` (`id`),
  CONSTRAINT `goods_receipt_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`),
  CONSTRAINT `goods_receipt_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`),
  CONSTRAINT `goods_receipt_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of goods_receipt_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for goods_receipts
-- ----------------------------
DROP TABLE IF EXISTS `goods_receipts`;
CREATE TABLE `goods_receipts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_gr` varchar(50) NOT NULL,
  `delivery_order_id` bigint(20) unsigned DEFAULT NULL,
  `purchase_order_id` bigint(20) unsigned DEFAULT NULL,
  `supplier_id` bigint(20) unsigned DEFAULT NULL,
  `supplier_name` varchar(100) DEFAULT NULL,
  `supplier_address` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_email` varchar(100) DEFAULT NULL,
  `tanggal_gr` date NOT NULL,
  `tanggal_penerimaan` date NOT NULL,
  `status` enum('draft','submitted') DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `keterangan` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'IDR',
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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
  CONSTRAINT `goods_receipts_delivery_order_id_foreign` FOREIGN KEY (`delivery_order_id`) REFERENCES `delivery_orders` (`id`),
  CONSTRAINT `goods_receipts_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  CONSTRAINT `goods_receipts_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `goods_receipts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `goods_receipts_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of goods_receipts
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inquiries
-- ----------------------------
DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_inquiry` varchar(255) NOT NULL,
  `tanggal_inquiry` date NOT NULL,
  `category` enum('urgent','normal') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `unit_code` varchar(255) DEFAULT NULL,
  `unit_name` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inquiries_nomor_inquiry_unique` (`nomor_inquiry`),
  KEY `inquiries_lokasi_id_foreign` (`lokasi_id`),
  KEY `inquiries_created_by_foreign` (`created_by`),
  CONSTRAINT `inquiries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `inquiries_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of inquiries
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inquiry_details
-- ----------------------------
DROP TABLE IF EXISTS `inquiry_details`;
CREATE TABLE `inquiry_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint(20) unsigned NOT NULL,
  `order_list_id` bigint(20) unsigned DEFAULT NULL,
  `order_list_detail_id` bigint(20) unsigned DEFAULT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `qty` int(11) NOT NULL,
  `satuan_id` bigint(20) unsigned NOT NULL,
  `keterangan` text DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned NOT NULL,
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
  CONSTRAINT `inquiry_details_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`),
  CONSTRAINT `inquiry_details_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`),
  CONSTRAINT `inquiry_details_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`),
  CONSTRAINT `inquiry_details_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`),
  CONSTRAINT `inquiry_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of inquiry_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inquiry_supplier
-- ----------------------------
DROP TABLE IF EXISTS `inquiry_supplier`;
CREATE TABLE `inquiry_supplier` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint(20) unsigned NOT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `lokasi_id` bigint(20) unsigned NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_supplier_inquiry_id_foreign` (`inquiry_id`),
  KEY `inquiry_supplier_supplier_id_foreign` (`supplier_id`),
  KEY `inquiry_supplier_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `inquiry_supplier_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_supplier_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`),
  CONSTRAINT `inquiry_supplier_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of inquiry_supplier
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inquiry_supplier_feedbacks
-- ----------------------------
DROP TABLE IF EXISTS `inquiry_supplier_feedbacks`;
CREATE TABLE `inquiry_supplier_feedbacks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint(20) unsigned NOT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `inquiry_detail_id` bigint(20) unsigned NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `satuan` varchar(50) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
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

-- ----------------------------
-- Records of inquiry_supplier_feedbacks
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inquiry_suppliers
-- ----------------------------
DROP TABLE IF EXISTS `inquiry_suppliers`;
CREATE TABLE `inquiry_suppliers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint(20) unsigned NOT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `weight` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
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

-- ----------------------------
-- Records of inquiry_suppliers
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for inventory
-- ----------------------------
DROP TABLE IF EXISTS `inventory`;
CREATE TABLE `inventory` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `lokasi_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 0,
  `max_stock` int(11) DEFAULT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'PCS',
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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

-- ----------------------------
-- Records of inventory
-- ----------------------------
BEGIN;
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (183, 53, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 24, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (184, 54, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (185, 55, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 24, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (186, 56, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (187, 57, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 1, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (188, 58, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, NULL, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (189, 59, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 24, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (190, 60, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (191, 61, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, NULL, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (192, 62, 18, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, NULL, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (198, 53, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (199, 54, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (200, 55, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (201, 56, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, NULL, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (202, 57, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (203, 58, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, NULL, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (204, 59, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (205, 60, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (206, 61, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (207, 62, 19, 0, 5, 20, 'PCS', 'Initial inventory record for global sparepart', 1, 27, NULL, '2025-07-29 00:42:30', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (208, 75, 18, 0, 5, 20, 'PIECES', 'Auto created from GR: 0002/GR-HO/08/25', 24, NULL, NULL, '2025-08-18 19:42:04', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (209, 76, 18, 0, 5, 20, 'PIECES', 'Auto created from GR: 0002/GR-HO/08/25', 24, NULL, NULL, '2025-08-18 19:42:04', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (210, 53, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 30, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (211, 54, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 30, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (212, 55, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (213, 56, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (214, 57, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (215, 58, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (216, 59, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (217, 60, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (218, 61, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (219, 62, 20, 0, 5, 20, 'PCS', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (220, 75, 20, 0, 5, 20, 'PIECES', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `inventory` (`id`, `sparepart_id`, `lokasi_id`, `quantity`, `min_stock`, `max_stock`, `unit`, `keterangan`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (221, 76, 20, 0, 5, 20, 'PIECES', 'Auto-generated for existing location', 1, 1, NULL, '2025-09-05 07:05:49', '2025-09-20 00:43:46', NULL, NULL, NULL, 'synced', NULL, 0);
COMMIT;

-- ----------------------------
-- Table structure for item_group_items
-- ----------------------------
DROP TABLE IF EXISTS `item_group_items`;
CREATE TABLE `item_group_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_group_id` bigint(20) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of item_group_items
-- ----------------------------
BEGIN;
INSERT INTO `item_group_items` (`id`, `item_group_id`, `sparepart_id`, `is_default`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES (30, 6, 53, 1, 1, NULL, '2025-09-03 07:21:46', '2025-09-03 07:21:46');
COMMIT;

-- ----------------------------
-- Table structure for item_groups
-- ----------------------------
DROP TABLE IF EXISTS `item_groups`;
CREATE TABLE `item_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of item_groups
-- ----------------------------
BEGIN;
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (6, 'SPAREPART MESIN', 'Kelompok barang untuk sparepart mesin dan engine', 1, NULL, NULL, '2025-07-28 23:14:48', '2025-07-28 23:14:48', NULL);
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (7, 'OLI & PELUMAS', 'Kelompok barang untuk oli dan pelumas', 1, NULL, NULL, '2025-07-28 23:14:48', '2025-07-28 23:14:48', NULL);
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (8, 'BAN & RODA', 'Kelompok barang untuk ban dan komponen roda', 1, NULL, NULL, '2025-07-28 23:14:48', '2025-07-28 23:14:48', NULL);
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (9, 'TOOLS & EQUIPMENT', 'Kelompok barang untuk tools dan peralatan', 1, NULL, NULL, '2025-07-28 23:14:48', '2025-07-28 23:14:48', NULL);
INSERT INTO `item_groups` (`id`, `name`, `description`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (10, 'CONSUMABLE', 'Kelompok barang untuk barang habis pakai', 1, NULL, NULL, '2025-07-28 23:14:48', '2025-07-28 23:14:48', NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_biaya_tambahan
-- ----------------------------
DROP TABLE IF EXISTS `master_biaya_tambahan`;
CREATE TABLE `master_biaya_tambahan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_biaya` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_biaya_tambahan
-- ----------------------------
BEGIN;
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8, 'ONGKOS KIRIM', 'Biaya pengiriman barang dari supplier', '2025-07-28 23:14:56', '2025-07-28 23:14:56', NULL, 1, NULL, NULL);
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (9, 'BIAYA PACKING', 'Biaya packing dan pengemasan barang', '2025-07-28 23:14:56', '2025-07-28 23:14:56', NULL, 1, NULL, NULL);
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (10, 'ASURANSI', 'Biaya asuransi pengiriman barang', '2025-07-28 23:14:56', '2025-07-28 23:14:56', NULL, 1, NULL, NULL);
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (11, 'BEA CUKAI', 'Biaya bea cukai untuk barang import', '2025-07-28 23:14:56', '2025-07-28 23:14:56', NULL, 1, NULL, NULL);
INSERT INTO `master_biaya_tambahan` (`id`, `nama_biaya`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (12, 'BIAYA LAINNYA', 'Biaya tambahan lainnya yang tidak terduga', '2025-07-28 23:14:56', '2025-07-28 23:14:56', NULL, 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_data_lokasi
-- ----------------------------
DROP TABLE IF EXISTS `master_data_lokasi`;
CREATE TABLE `master_data_lokasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_nama` varchar(50) NOT NULL,
  `lokasi_initial` varchar(50) NOT NULL,
  `lokasi_kota` varchar(50) NOT NULL,
  `lokasi_provinsi` varchar(255) DEFAULT NULL,
  `lokasi_negara` varchar(255) DEFAULT NULL,
  `kode_pos` varchar(50) NOT NULL,
  `lokasi_alamat` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `master_data_lokasi_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `master_data_lokasi_is_offline_created_index` (`is_offline_created`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_data_lokasi
-- ----------------------------
BEGIN;
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (18, 'PUSAT (HO) - JAKARTA', 'HO', 'Jakarta', 'DKI Jakarta', 'Indonesia', '12190', 'Jl. Sudirman No. 123, Jakarta Pusat', '2025-07-28 22:33:51', '2025-07-28 22:33:51', NULL, 1, 1, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (19, 'SITE (CABANG) - CIKARANG', 'CAB', 'Cikarang', 'Jawa Barat', 'Indonesia', '17530', 'Jl. Industri Raya No. 45, Cikarang, Bekasi', '2025-07-28 22:33:51', '2025-07-28 22:33:51', NULL, 1, 1, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_data_lokasi` (`id`, `lokasi_nama`, `lokasi_initial`, `lokasi_kota`, `lokasi_provinsi`, `lokasi_negara`, `kode_pos`, `lokasi_alamat`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (20, 'SOLO (CABANG) - JATENG', 'SOC', 'Solo', 'Jawa Tengah', 'Indonesia', '11530', 'Jl. Raya Pejuangan No. 1', '2025-09-04 02:05:31', '2025-09-04 02:05:53', NULL, 1, 1, NULL, NULL, NULL, 'synced', NULL, 0);
COMMIT;

-- ----------------------------
-- Table structure for master_jabatan
-- ----------------------------
DROP TABLE IF EXISTS `master_jabatan`;
CREATE TABLE `master_jabatan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_jabatan` varchar(20) NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `level` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of master_jabatan
-- ----------------------------
BEGIN;
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (11, 'DIR', 'Direktur', 'Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan', 5, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (12, 'MGR', 'Manager', 'Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu', 4, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (13, 'SPV', 'Supervisor', 'Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian', 3, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (14, 'ADM', 'Admin', 'Administrator, bertanggung jawab atas administrasi dan data entry', 2, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (15, 'STF', 'Staff', 'Staff, bertanggung jawab atas tugas operasional sesuai bidangnya', 1, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (16, 'OPR', 'Operator', 'Operator, bertanggung jawab atas operasi mesin dan peralatan', 1, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (17, 'TKN', 'Teknisi', 'Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan', 2, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (18, 'WHR', 'Warehouse', 'Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory', 1, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (19, 'PUR', 'Purchasing', 'Staff purchasing, bertanggung jawab atas pembelian dan procurement', 2, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
INSERT INTO `master_jabatan` (`id`, `kode_jabatan`, `nama_jabatan`, `deskripsi`, `level`, `is_active`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (20, 'ACC', 'Accounting', 'Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan', 2, 1, 1, NULL, NULL, '2025-07-28 22:53:35', '2025-07-28 22:53:35', NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_jenis_barang
-- ----------------------------
DROP TABLE IF EXISTS `master_jenis_barang`;
CREATE TABLE `master_jenis_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_jenis_barang
-- ----------------------------
BEGIN;
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8, 'SPAREPART', '2025-07-28 23:01:09', '2025-07-28 23:01:09', NULL, 1, NULL, NULL);
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (9, 'OLI & PELUMAS', '2025-07-28 23:01:09', '2025-07-28 23:01:09', NULL, 1, NULL, NULL);
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (10, 'BAN', '2025-07-28 23:01:09', '2025-07-28 23:01:09', NULL, 1, NULL, NULL);
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (11, 'TOOLS', '2025-07-28 23:01:09', '2025-07-28 23:01:09', NULL, 1, NULL, NULL);
INSERT INTO `master_jenis_barang` (`id`, `nama_jenis`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (12, 'CONSUMABLE', '2025-07-28 23:01:09', '2025-07-28 23:01:09', NULL, 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_jenis_unit
-- ----------------------------
DROP TABLE IF EXISTS `master_jenis_unit`;
CREATE TABLE `master_jenis_unit` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_jenis_unit
-- ----------------------------
BEGIN;
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (9, 'EXCAVATOR', 'Jenis unit excavator untuk penggalian', '2025-07-28 23:07:28', '2025-07-28 23:07:28', NULL, NULL, NULL);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (10, 'BULLDOZER', 'Jenis unit bulldozer untuk perataan tanah', '2025-07-28 23:07:28', '2025-07-28 23:07:28', NULL, NULL, NULL);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (11, 'WHEEL LOADER', 'Jenis unit wheel loader untuk pemuatan', '2025-07-28 23:07:28', '2025-07-28 23:07:28', NULL, NULL, NULL);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (12, 'DUMP TRUCK', 'Jenis unit dump truck untuk pengangkutan', '2025-07-28 23:07:28', '2025-07-28 23:07:28', NULL, NULL, NULL);
INSERT INTO `master_jenis_unit` (`id`, `nama`, `keterangan`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES (13, 'CRANE', 'Jenis unit crane untuk pengangkatan', '2025-07-28 23:07:28', '2025-07-28 23:07:28', NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_kelompok
-- ----------------------------
DROP TABLE IF EXISTS `master_kelompok`;
CREATE TABLE `master_kelompok` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_kelompok` varchar(50) NOT NULL,
  `nama_kelompok` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_kelompok_kode_kelompok_unique` (`kode_kelompok`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_kelompok
-- ----------------------------
BEGIN;
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (8, 'ENGINE', 'ENGINE PARTS', 'Kelompok sparepart untuk engine/mesin', 1, NULL, NULL, '2025-07-28 23:14:17', '2025-07-28 23:14:17', NULL);
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (9, 'UNDER', 'UNDERCARRIAGE', 'Kelompok sparepart untuk undercarriage', 1, NULL, NULL, '2025-07-28 23:14:17', '2025-07-28 23:14:17', NULL);
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (10, 'HYDRA', 'HYDRAULIC', 'Kelompok sparepart untuk sistem hydraulic', 1, NULL, NULL, '2025-07-28 23:14:17', '2025-07-28 23:14:17', NULL);
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (11, 'ELECT', 'ELECTRICAL', 'Kelompok sparepart untuk sistem electrical', 1, NULL, NULL, '2025-07-28 23:14:17', '2025-07-28 23:14:17', NULL);
INSERT INTO `master_kelompok` (`id`, `kode_kelompok`, `nama_kelompok`, `deskripsi`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES (12, 'BODY', 'BODY PARTS', 'Kelompok sparepart untuk body dan komponen eksterior', 1, NULL, NULL, '2025-07-28 23:14:17', '2025-07-28 23:14:17', NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_merek
-- ----------------------------
DROP TABLE IF EXISTS `master_merek`;
CREATE TABLE `master_merek` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_merek` varchar(50) NOT NULL,
  `nama_merek` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_merek_kode_merek_unique` (`kode_merek`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_merek
-- ----------------------------
BEGIN;
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (7, 'KOM', 'KOMATSU', '2025-07-28 23:07:04', '2025-07-28 23:07:04', NULL, 1, NULL, NULL);
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (8, 'CAT', 'CATERPILLAR', '2025-07-28 23:07:04', '2025-07-28 23:07:04', NULL, 1, NULL, NULL);
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (9, 'HIT', 'HITACHI', '2025-07-28 23:07:04', '2025-07-28 23:07:04', NULL, 1, NULL, NULL);
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (10, 'VOL', 'VOLVO', '2025-07-28 23:07:04', '2025-07-28 23:07:04', NULL, 1, NULL, NULL);
INSERT INTO `master_merek` (`id`, `kode_merek`, `nama_merek`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (11, 'LIE', 'LIEBHERR', '2025-07-28 23:07:04', '2025-07-28 23:07:04', NULL, 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_posisi_barang
-- ----------------------------
DROP TABLE IF EXISTS `master_posisi_barang`;
CREATE TABLE `master_posisi_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_posisi_barang_created_by_foreign` (`created_by`),
  KEY `master_posisi_barang_updated_by_foreign` (`updated_by`),
  KEY `master_posisi_barang_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_posisi_barang_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_posisi_barang_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_posisi_barang_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_posisi_barang
-- ----------------------------
BEGIN;
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (8, 'GUDANG UTAMA', 'Posisi di gudang utama untuk barang umum', '2025-07-28 23:02:56', 1, '2025-07-28 23:02:56', NULL, NULL, NULL);
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (9, 'GUDANG SPAREPART', 'Posisi di gudang sparepart untuk komponen mesin', '2025-07-28 23:02:56', 1, '2025-07-28 23:02:56', NULL, NULL, NULL);
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (10, 'GUDANG OLI', 'Posisi di gudang oli untuk pelumas dan oli', '2025-07-28 23:02:56', 1, '2025-07-28 23:02:56', NULL, NULL, NULL);
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (11, 'GUDANG TOOLS', 'Posisi di gudang tools untuk peralatan dan perkakas', '2025-07-28 23:02:56', 1, '2025-07-28 23:02:56', NULL, NULL, NULL);
INSERT INTO `master_posisi_barang` (`id`, `nama`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (12, 'GUDANG BAN', 'Posisi di gudang ban untuk ban kendaraan dan alat berat', '2025-07-28 23:02:56', 1, '2025-07-28 23:02:56', NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_satuan
-- ----------------------------
DROP TABLE IF EXISTS `master_satuan`;
CREATE TABLE `master_satuan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_satuan` varchar(20) NOT NULL,
  `nama_satuan` varchar(50) NOT NULL,
  `deskripsi` varchar(100) DEFAULT NULL COMMENT 'deskripsi satuan',
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_satuan_created_by_foreign` (`created_by`),
  KEY `master_satuan_updated_by_foreign` (`updated_by`),
  KEY `master_satuan_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_satuan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_satuan_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_satuan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_satuan
-- ----------------------------
BEGIN;
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (11, 'PCS', 'PCS', 'PIECES', '2025-07-28 22:51:37', NULL, '2025-07-28 22:51:37', NULL, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (12, 'BOX', 'BOX', 'BOX', '2025-07-28 22:51:37', NULL, '2025-07-28 22:51:37', NULL, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (13, 'KG', 'KG', 'KILOGRAM', '2025-07-28 22:51:37', NULL, '2025-07-28 22:51:37', NULL, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (14, 'M', 'M', 'METER', '2025-07-28 22:51:38', NULL, '2025-09-14 06:59:53', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (15, 'LTR', 'LTR', 'LITER', '2025-07-28 22:51:38', NULL, '2025-09-14 06:59:58', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (16, 'TON', 'TON', 'TON', '2025-09-14 07:02:38', 1, '2025-09-14 07:05:24', 1, NULL, NULL);
INSERT INTO `master_satuan` (`id`, `kode_satuan`, `nama_satuan`, `deskripsi`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (17, 'G', 'G', 'GRAM', '2025-09-14 07:05:36', 1, '2025-09-14 21:07:58', 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_sparepart
-- ----------------------------
DROP TABLE IF EXISTS `master_sparepart`;
CREATE TABLE `master_sparepart` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(50) NOT NULL,
  `ukuran_sparepart` varchar(50) DEFAULT NULL,
  `description_sparepart` text DEFAULT NULL,
  `unit_price` decimal(15,2) DEFAULT NULL,
  `jenis_barang_id` bigint(20) unsigned DEFAULT NULL,
  `peringatan_stock` int(11) NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT 0,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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

-- ----------------------------
-- Records of master_sparepart
-- ----------------------------
BEGIN;
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (53, 'SPR-001', 'OIL FILTER', '10-15W', 'Oil filter untuk mesin diesel', 150000.00, 8, 5, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-09-16 09:00:11', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (54, 'SPR-002', 'AIR FILTER', 'Standard', 'Air filter untuk sistem udara', NULL, 8, 3, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (55, 'SPR-003', 'FUEL FILTER', '10 Micron', 'Fuel filter untuk sistem bahan bakar', 150000.00, 8, 4, 1, 1, NULL, '2025-07-29 00:42:23', '2025-09-16 09:04:25', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (56, 'SPR-004', 'HYDRAULIC OIL', 'ISO VG 46', 'Hydraulic oil untuk sistem hidrolik', NULL, 8, 10, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (57, 'SPR-005', 'ENGINE OIL', '15W-40', 'Engine oil untuk mesin diesel', NULL, 8, 8, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (58, 'SPR-006', 'BRAKE PAD', 'Standard', 'Brake pad untuk sistem rem', NULL, 8, 6, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (59, 'SPR-007', 'SPARK PLUG', 'NGK BPR6ES', 'Spark plug untuk mesin bensin', NULL, 8, 12, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (60, 'SPR-008', 'BELT TIMING', '6PK-2000', 'Timing belt untuk mesin', NULL, 8, 2, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (61, 'SPR-009', 'WATER PUMP', 'Standard', 'Water pump untuk sistem pendingin', NULL, 8, 1, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (62, 'SPR-010', 'RADIATOR HOSE', '32mm', 'Radiator hose untuk sistem pendingin', NULL, 8, 4, 1, NULL, NULL, '2025-07-29 00:42:23', '2025-07-29 00:42:23', NULL, 0, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (64, '12345', 'NI PART 1', '', '', NULL, 8, 0, 27, NULL, NULL, '2025-08-14 09:13:21', '2025-08-14 09:13:21', NULL, 1, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (74, 'XXXX', 'YYYYY', '', '', NULL, 8, 0, 24, NULL, NULL, '2025-08-14 10:20:22', '2025-08-14 10:20:22', NULL, 1, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (75, '12345678', 'KOMPAS DIGITAL', '', '', NULL, 8, 0, 24, NULL, NULL, '2025-08-18 13:39:32', '2025-08-18 13:39:32', NULL, 1, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (76, '12345679', 'METERAN DIGITAL', '', '', NULL, 8, 0, 24, NULL, NULL, '2025-08-18 13:39:32', '2025-08-18 13:39:32', NULL, 1, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (77, '1767123', 'SEPATU SAFETY', '', '', NULL, 8, 0, 27, NULL, NULL, '2025-08-18 13:53:15', '2025-08-18 13:53:15', NULL, 1, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `master_sparepart` (`id`, `nomor_part`, `nama_part`, `ukuran_sparepart`, `description_sparepart`, `unit_price`, `jenis_barang_id`, `peringatan_stock`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`, `is_non_inventory`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (78, '7887123', 'SENDAL SAFETY', '', '', NULL, 8, 0, 27, NULL, NULL, '2025-08-18 13:53:15', '2025-08-18 13:53:15', NULL, 1, NULL, NULL, 'synced', NULL, 0);
COMMIT;

-- ----------------------------
-- Table structure for master_status_order_list
-- ----------------------------
DROP TABLE IF EXISTS `master_status_order_list`;
CREATE TABLE `master_status_order_list` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `status_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_status_order_list_created_by_foreign` (`created_by`),
  KEY `master_status_order_list_updated_by_foreign` (`updated_by`),
  KEY `master_status_order_list_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_status_order_list_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_status_order_list_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_status_order_list_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_status_order_list
-- ----------------------------
BEGIN;
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (1, 'DRAFT', 'Status draft untuk order list yang masih dalam penyusunan', '2025-07-28 23:15:01', '2025-07-28 23:15:01', NULL, 1, NULL, NULL);
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (2, 'SUBMITTED', 'Status submitted untuk order list yang sudah diajukan', '2025-07-28 23:15:01', '2025-07-28 23:15:01', NULL, 1, NULL, NULL);
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (3, 'PROCESSED TO PO', 'Status processed to PO untuk order list yang sudah diproses menjadi PO', '2025-07-28 23:15:01', '2025-07-28 23:15:01', NULL, 1, NULL, NULL);
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (4, 'OUTSTANDING PO', 'Status outstanding PO untuk order list yang masih dalam proses PO', '2025-07-28 23:15:01', '2025-07-28 23:15:01', NULL, 1, NULL, NULL);
INSERT INTO `master_status_order_list` (`id`, `status_name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES (5, 'CLOSED', 'Status closed untuk order list yang sudah selesai', '2025-07-28 23:15:01', '2025-07-28 23:15:01', NULL, 1, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_supplier
-- ----------------------------
DROP TABLE IF EXISTS `master_supplier`;
CREATE TABLE `master_supplier` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `propinsi` varchar(100) DEFAULT NULL,
  `negara` varchar(100) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kontak_person` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_supplier_created_by_foreign` (`created_by`),
  KEY `master_supplier_updated_by_foreign` (`updated_by`),
  KEY `master_supplier_deleted_by_foreign` (`deleted_by`),
  CONSTRAINT `master_supplier_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_deleted_by_foreign` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `master_supplier_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_supplier
-- ----------------------------
BEGIN;
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (9, 'PT. SUPPLIER UTAMA', 'Jl. Industri Raya No. 123, Jakarta Utara', 'Jakarta Utara', 'DKI Jakarta', 'Indonesia', '14120', '021-555-0101', 'info@supplierutama.com', 'Budi Santoso', '2025-07-28 22:51:29', NULL, '2025-07-28 22:51:29', NULL, NULL, NULL);
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (10, 'CV. MITRA SEJAHTERA', 'Jl. Gatot Subroto No. 456, Jakarta Selatan', 'Jakarta Selatan', 'DKI Jakarta', 'Indonesia', '12190', '021-555-0202', 'contact@mitrasejahtera.co.id', 'Sari Dewi', '2025-07-28 22:51:29', NULL, '2025-07-28 22:51:29', NULL, NULL, NULL);
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (11, 'PT. SINAR ABADI', 'Jl. Sudirman No. 789, Jakarta Pusat', 'Jakarta Pusat', 'DKI Jakarta', 'Indonesia', '12190', '021-555-0303', 'sales@sinarabadi.com', 'Ahmad Wijaya', '2025-07-28 22:51:29', NULL, '2025-07-28 22:51:29', NULL, NULL, NULL);
INSERT INTO `master_supplier` (`id`, `nama_supplier`, `alamat`, `kota`, `propinsi`, `negara`, `kode_pos`, `telepon`, `email`, `kontak_person`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES (12, 'UD. BERKAH MAKMUR', 'Jl. Mangga Dua No. 321, Jakarta Barat', 'Jakarta Barat', 'DKI Jakarta', 'Indonesia', '11230', '021-555-0404', 'info@berkahmakmur.com', 'Linda Sari', '2025-07-28 22:51:29', NULL, '2025-07-28 22:51:29', NULL, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for master_unit
-- ----------------------------
DROP TABLE IF EXISTS `master_unit`;
CREATE TABLE `master_unit` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `kode_unit` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nama_unit` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand_id` bigint(20) unsigned DEFAULT NULL,
  `id_jenis_unit` bigint(20) unsigned NOT NULL,
  `serial_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_unit_lokasi_id_foreign` (`lokasi_id`),
  CONSTRAINT `master_unit_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of master_unit
-- ----------------------------
BEGIN;
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (12, 1, 'EXCA-001', 'EXCAVATOR KOMATSU PC200', 1, 9, 'SN001-KOM-PC200', 18, NULL, '2025-07-28 23:07:33', '2025-08-13 10:11:53', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (13, 1, 'EXCA-002', 'EXCAVATOR KOMATSU PC300', 1, 9, 'SN002-KOM-PC300', 18, NULL, '2025-07-28 23:07:33', '2025-08-13 10:11:53', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (14, 1, 'DOZER-001', 'BULLDOZER KOMATSU D85', 1, 9, 'SN003-KOM-D85', 18, NULL, '2025-07-28 23:07:33', '2025-08-13 10:11:53', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (15, 1, 'LOADER-001', 'WHEEL LOADER KOMATSU WA500', 1, 9, 'SN004-KOM-WA500', 18, NULL, '2025-07-28 23:07:33', '2025-08-13 10:11:53', NULL, NULL);
INSERT INTO `master_unit` (`id`, `created_by`, `kode_unit`, `nama_unit`, `brand_id`, `id_jenis_unit`, `serial_number`, `lokasi_id`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES (16, 1, 'TRUCK-001', 'DUMP TRUCK KOMATSU HD785', 1, 9, 'SN005-KOM-HD785', 18, NULL, '2025-07-28 23:07:33', '2025-08-13 10:11:53', NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=173 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50, '2025_06_22_221129_create_permohonan_barang_table', 33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51, '221200_create_permohonan_barang_detail_table', 34);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52, '2025_06_22_230627_add_signature_to_users_table', 35);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53, '2025_06_23_001728_add_status_to_permohonan_barang_table', 36);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54, '2025_06_23_003722_create_notifications_table', 37);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55, '2025_01_15_000001_create_order_list_table', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56, '2025_01_15_000002_create_order_list_detail_table', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57, '2025_01_15_000003_create_order_list_work_order_table', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (58, '2025_01_15_000004_create_order_list_po_table', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (59, '2025_01_15_000005_add_unit_code_to_permohonan_barang_table', 39);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (60, '2025_01_15_000006_create_purchase_orders_table', 40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (61, '2025_01_15_000007_create_purchase_order_details_table', 40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (62, '2025_01_15_000008_create_purchase_order_order_list_table', 40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (63, '2025_06_28_171048_create_permission_groups_table', 41);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (64, '2025_06_28_171140_add_group_id_to_permissions_table', 42);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (65, '2025_01_16_000001_add_lokasi_id_to_operational_tables', 43);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (66, '2025_06_27_111814_create_inventory_table', 44);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (67, '2025_06_28_212634_add_workflow_user_ids_to_permohonan_barang_table', 45);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (68, '2025_06_28_221710_add_workflow_fields_to_order_list_table', 46);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (69, '2025_06_28_224136_update_permohonan_barang_status_enum', 47);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (70, '2025_06_29_000110_create_master_jabatan_table', 48);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (71, '2025_06_29_001007_update_users_table_add_jabatan_id', 49);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (72, '2025_06_29_010439_add_title_and_message_to_notifications_table', 50);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (73, '2025_06_29_010732_add_permohonan_barang_id_to_notifications_table', 51);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (74, '2025_06_29_011106_add_action_to_notifications_table', 52);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (75, '2025_06_29_011352_fix_notifications_id_autoincrement', 53);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (76, '2025_06_29_011700_make_data_nullable_in_notifications_table', 54);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (77, '2025_06_29_022424_fix_notifications_uuid_to_auto_increment', 55);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (78, '2025_06_29_024149_add_acknowledged_status_to_permohonan_barang', 56);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (79, '2025_06_29_025941_add_closed_fields_to_permohonan_barang_table', 57);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (80, '2025_06_29_030059_add_closed_status_to_permohonan_barang_enum', 58);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (81, '2025_06_29_102436_add_avatar_to_users_table', 59);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (82, '2025_06_29_103638_add_phone_and_alamat_to_users_table', 60);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (83, '2025_07_03_083523_remove_periode_bulan_from_permohonan_barang_table', 61);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (84, '2025_07_06_073042_remove_merek_jenis_satuan_from_sparepart_table', 62);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (85, '2025_07_06_075348_create_brands_table', 63);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (86, '2025_07_06_151550_update_master_unit_collation', 64);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (87, '2025_07_06_164540_create_item_groups_table', 65);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (88, '2025_07_06_164548_create_item_group_items_table', 66);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (89, '2025_07_06_165736_add_soft_deletes_and_user_tracking_to_item_groups_table', 67);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (90, '2025_07_06_170636_add_user_tracking_to_item_group_items_table', 68);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (91, '2025_07_06_184607_create_sparepart_interchanges_table', 69);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (92, '2025_07_06_185627_create_stock_outs_table', 70);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (93, '2025_07_06_185631_create_stock_out_items_table', 71);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (94, '2025_07_06_224846_add_satuan_id_to_permohonan_barang_detail_table', 72);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (95, '2025_07_06_234127_add_satuan_id_to_order_list_detail_table', 73);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (96, '2025_07_07_002930_create_inquiries_table', 74);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (97, '2025_07_07_002936_create_inquiry_details_table', 75);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (98, '2025_07_07_002945_create_inquiry_supplier_table', 76);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (99, '2025_07_08_173512_modify_master_sparepart_table_add_jenis_barang_remove_supplier_kelompok', 77);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (100, '2025_07_09_044241_remove_kode_merek_from_master_unit_table', 78);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (101, '2025_07_09_105424_add_feedback_fields_to_inquiry_supplier_table', 79);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (102, '2025_07_10_054633_add_feedback_fields_to_inquiry_suppliers_table', 80);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (103, '2025_07_12_030523_add_nama_satuan_to_purchase_order_details_table', 81);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (104, '2025_07_12_040440_add_acknowledged_fields_to_purchase_orders_table', 82);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (105, '2025_07_16_031734_make_order_list_fields_nullable_in_inquiry_details_table', 83);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (107, '2025_07_16_041955_create_inquiry_supplier_feedbacks_table', 84);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (108, '2025_07_16_035901_add_unit_fields_to_inquiries_table', 85);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (109, '2025_07_16_062053_add_financial_fields_to_purchase_orders_table', 86);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (110, '2025_07_16_063221_add_calculated_financial_fields_to_purchase_orders_table', 87);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (111, '2025_07_20_214420_create_purchase_order_biaya_tambahan_table', 88);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (112, '2025_07_20_222124_add_jenis_barang_to_purchase_orders_table', 89);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (113, '2025_07_21_004026_modify_sparepart_id_nullable_in_purchase_order_details', 90);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (114, '2025_07_21_083536_create_delivery_orders_table', 91);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (115, '2025_07_21_083720_create_delivery_order_details_table', 92);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (116, '2025_07_21_090801_create_goods_receipts_table', 93);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (117, '2025_07_21_090846_create_goods_receipt_details_table', 94);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (118, '2025_07_22_074406_add_cross_location_fields_to_delivery_orders_and_goods_receipts', 95);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (119, '2025_07_22_085408_create_purchase_invoices_table', 96);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (120, '2025_07_22_085449_create_purchase_invoice_details_table', 97);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (121, '2025_07_24_054043_add_attendance_to_purchase_orders_table', 98);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (122, '2025_07_24_082503_add_priority_to_permohonan_barang_table', 99);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (123, '2025_07_25_000003_add_delivery_location_to_purchase_orders', 100);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (124, '2025_07_25_000007_add_submitted_status_to_order_list', 101);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (125, '2025_07_25_000009_remove_lokasi_id_from_master_sparepart', 102);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (126, '2025_07_29_023309_add_order_list_id_to_delivery_orders_table', 103);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (127, '2025_07_29_023334_add_order_list_detail_id_to_delivery_order_details_table', 104);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (128, '2025_07_29_033555_update_goods_receipts_nullable_fields', 105);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (129, '2025_07_29_033831_update_goods_receipt_details_nullable_fields', 106);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (130, '2025_07_29_035408_add_processed_to_do_to_order_list_status_enum', 107);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (131, '2025_07_31_083816_update_pph23_to_percentage_in_purchase_orders_table', 108);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (132, '2025_08_04_033031_add_calculated_pph23_amount_to_purchase_orders_table', 109);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (133, '2025_08_10_100302_create_role_locations_table', 110);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (134, '2025_08_10_100816_add_display_name_and_description_to_roles_table', 111);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (135, '2025_08_10_200000_add_status_and_fields_to_stock_outs_table', 112);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (136, '2025_08_10_224811_make_kelompok_id_nullable_in_stock_outs_table', 113);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (137, '2025_08_10_225433_add_satuan_id_to_stock_out_items_table', 114);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (138, '2025_08_13_100740_add_unit_id_to_stock_outs_table', 115);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (139, '2025_08_13_101054_add_lokasi_id_to_master_unit_table', 116);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (140, '2025_08_14_063539_add_is_non_inventory_to_master_sparepart_table', 117);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (141, '2025_08_14_063559_add_non_inventory_fields_to_order_list_detail_table', 118);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (142, '2025_08_14_094705_add_non_inventory_fields_to_purchase_order_details_table', 119);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (143, '2025_08_18_142032_add_revision_fields_to_purchase_orders_table', 120);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (144, '2025_08_18_143234_add_is_revision_to_purchase_order_details_table', 121);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (145, '2025_08_18_144338_add_revisi_no_to_purchase_orders_table', 122);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (146, '2025_08_18_144406_create_purchase_order_revision_history_table', 123);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (147, '2025_08_18_183402_simplify_goods_receipt_tables', 124);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (148, '2025_08_18_185646_add_revisi_form_to_purchase_orders_table', 125);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (149, '2025_08_18_233626_create_stock_opnames_table', 126);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (150, '2025_08_18_233653_create_stock_opname_details_table', 127);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (151, '2025_08_25_053816_add_shipping_fields_to_delivery_orders_table', 128);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (152, '2025_08_25_061054_add_jenis_barang_id_to_stock_opnames_table', 129);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (153, '2025_08_27_035054_add_satuan_to_inquiry_supplier_feedbacks_table', 130);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (154, '2025_08_27_065149_add_nomor_invoice_supplier_to_purchase_invoices_table', 131);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (155, '2025_09_04_023856_add_jenis_barang_to_order_list_table', 132);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (156, '2025_09_04_025104_make_jenis_barang_mandatory_in_order_list', 133);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (157, '2025_09_05_041128_make_unit_code_nullable_in_order_list_table', 134);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (158, '2025_09_05_051527_make_unit_name_and_serial_number_nullable_in_order_list_table', 135);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (159, '2025_09_05_055712_add_kode_merek_and_kode_satuan_to_purchase_order_details_table', 136);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (160, '2025_01_20_000001_add_revision_fields_to_order_list_table', 137);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (161, '2025_09_09_053240_add_tanggal_po_to_order_list_po_table', 138);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (162, '2025_09_12_054707_add_rejection_reason_to_permohonan_barang_table', 139);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (163, '2025_09_13_051337_add_missing_financial_fields_to_purchase_invoices_table', 140);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (164, '2025_09_16_052042_add_revision_fields_to_order_list_table', 141);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (165, '2025_09_16_052054_create_order_list_revision_history_table', 142);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (166, '2025_09_16_085841_add_unit_price_to_master_sparepart_table', 143);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (167, '2025_09_19_225414_change_keterangan_to_longtext_in_purchase_orders_table', 144);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (168, '2025_09_19_225436_change_keterangan_to_longtext_in_purchase_order_details_table', 145);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (169, '2025_09_19_235619_change_avatar_signature_to_blob_in_users_table', 146);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (170, '2024_01_01_000000_create_sync_logs_table', 147);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (171, '2024_01_01_000001_add_sync_fields_to_models', 147);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (172, '2025_09_22_084508_create_sync_configurations_table', 148);
COMMIT;

-- ----------------------------
-- Table structure for model_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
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
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of model_has_roles
-- ----------------------------
BEGIN;
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (1, 'App\\Models\\User', 1);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (12, 'App\\Models\\User', 24);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (12, 'App\\Models\\User', 25);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (12, 'App\\Models\\User', 26);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (13, 'App\\Models\\User', 27);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (13, 'App\\Models\\User', 28);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (13, 'App\\Models\\User', 29);
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (13, 'App\\Models\\User', 30);
COMMIT;

-- ----------------------------
-- Table structure for notifications
-- ----------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `permohonan_barang_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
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

-- ----------------------------
-- Records of notifications
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for order_list
-- ----------------------------
DROP TABLE IF EXISTS `order_list`;
CREATE TABLE `order_list` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_ol` varchar(50) NOT NULL,
  `unit_code` varchar(50) DEFAULT NULL,
  `unit_name` varchar(100) DEFAULT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `category` enum('urgent','normal') NOT NULL DEFAULT 'normal',
  `jenis_barang` varchar(100) NOT NULL,
  `status` enum('draft','submitted','revision','processed_to_po','processed_to_do','outstanding_po','completed','closed','cancelled') NOT NULL DEFAULT 'draft',
  `revision_number` int(10) unsigned NOT NULL DEFAULT 0,
  `original_ol_id` bigint(20) unsigned DEFAULT NULL,
  `revised_by` bigint(20) unsigned DEFAULT NULL,
  `revised_at` timestamp NULL DEFAULT NULL,
  `tanggal_ol` date NOT NULL,
  `masa_aktif` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `cancelled_reason` text DEFAULT NULL,
  `revision_reason` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of order_list
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for order_list_detail
-- ----------------------------
DROP TABLE IF EXISTS `order_list_detail`;
CREATE TABLE `order_list_detail` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint(20) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) NOT NULL,
  `satuan_id` bigint(20) unsigned DEFAULT NULL,
  `jumlah_permintaan` int(11) NOT NULL,
  `qty_po` int(11) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT 0,
  `manual_nomor_part` varchar(50) DEFAULT NULL,
  `manual_nama_part` varchar(255) DEFAULT NULL,
  `manual_nama_merek` varchar(100) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of order_list_detail
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for order_list_po
-- ----------------------------
DROP TABLE IF EXISTS `order_list_po`;
CREATE TABLE `order_list_po` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint(20) unsigned NOT NULL,
  `order_list_detail_id` bigint(20) unsigned NOT NULL,
  `nomor_po` varchar(50) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `qty_po` int(11) NOT NULL,
  `tanggal_po` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_po_order_list_id_foreign` (`order_list_id`),
  KEY `order_list_po_order_list_detail_id_foreign` (`order_list_detail_id`),
  CONSTRAINT `order_list_po_order_list_detail_id_foreign` FOREIGN KEY (`order_list_detail_id`) REFERENCES `order_list_detail` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_po_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of order_list_po
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for order_list_revision_history
-- ----------------------------
DROP TABLE IF EXISTS `order_list_revision_history`;
CREATE TABLE `order_list_revision_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint(20) unsigned NOT NULL,
  `revision_number` int(10) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) DEFAULT NULL,
  `qty_requested_before` int(11) NOT NULL,
  `qty_requested_after` int(11) NOT NULL,
  `revision_reason` text DEFAULT NULL,
  `revised_by` bigint(20) unsigned NOT NULL,
  `revised_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_list_revision_history_sparepart_id_foreign` (`sparepart_id`),
  KEY `order_list_revision_history_revised_by_foreign` (`revised_by`),
  KEY `ol_revision_history_idx` (`order_list_id`,`revision_number`),
  CONSTRAINT `order_list_revision_history_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_revision_history_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`),
  CONSTRAINT `order_list_revision_history_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of order_list_revision_history
-- ----------------------------
BEGIN;
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (1, 1, 1, 53, 'SPR-001', 'OIL FILTER', NULL, 5, 5, 'Manual test revision 1', 1, '2025-09-14 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (2, 1, 2, 53, 'SPR-001', 'OIL FILTER', NULL, 5, 5, 'Manual test revision 2', 1, '2025-09-15 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (3, 1, 3, 53, 'SPR-001', 'OIL FILTER', NULL, 5, 5, 'Manual test revision 3', 1, '2025-09-16 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (4, 1, 1, 54, 'SPR-002', 'AIR FILTER', NULL, 4, 4, 'Manual test revision 1', 1, '2025-09-14 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (5, 1, 2, 54, 'SPR-002', 'AIR FILTER', NULL, 4, 4, 'Manual test revision 2', 1, '2025-09-15 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (6, 1, 3, 54, 'SPR-002', 'AIR FILTER', NULL, 4, 4, 'Manual test revision 3', 1, '2025-09-16 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (7, 1, 1, 55, 'SPR-003', 'FUEL FILTER', NULL, 3, 3, 'Manual test revision 1', 1, '2025-09-14 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (8, 1, 2, 55, 'SPR-003', 'FUEL FILTER', NULL, 3, 3, 'Manual test revision 2', 1, '2025-09-15 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (9, 1, 3, 55, 'SPR-003', 'FUEL FILTER', NULL, 3, 3, 'Manual test revision 3', 1, '2025-09-16 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (10, 1, 1, 56, 'SPR-004', 'HYDRAULIC OIL', NULL, 2, 2, 'Manual test revision 1', 1, '2025-09-14 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (11, 1, 2, 56, 'SPR-004', 'HYDRAULIC OIL', NULL, 2, 2, 'Manual test revision 2', 1, '2025-09-15 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (12, 1, 3, 56, 'SPR-004', 'HYDRAULIC OIL', NULL, 2, 2, 'Manual test revision 3', 1, '2025-09-16 05:50:38', '2025-09-16 05:50:38', '2025-09-16 05:50:38');
INSERT INTO `order_list_revision_history` (`id`, `order_list_id`, `revision_number`, `sparepart_id`, `nomor_part`, `nama_part`, `nama_merek`, `qty_requested_before`, `qty_requested_after`, `revision_reason`, `revised_by`, `revised_at`, `created_at`, `updated_at`) VALUES (13, 6, 1, 60, 'SPR-008', 'BELT TIMING', NULL, 21, 21, 'sala qty', 27, '2025-09-19 06:48:28', '2025-09-19 06:48:28', '2025-09-19 06:48:28');
COMMIT;

-- ----------------------------
-- Table structure for order_list_work_order
-- ----------------------------
DROP TABLE IF EXISTS `order_list_work_order`;
CREATE TABLE `order_list_work_order` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_list_id` bigint(20) unsigned NOT NULL,
  `permohonan_barang_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_list_work_order_order_list_id_permohonan_barang_id_unique` (`order_list_id`,`permohonan_barang_id`),
  KEY `order_list_work_order_permohonan_barang_id_foreign` (`permohonan_barang_id`),
  CONSTRAINT `order_list_work_order_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_list_work_order_permohonan_barang_id_foreign` FOREIGN KEY (`permohonan_barang_id`) REFERENCES `permohonan_barang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of order_list_work_order
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for password_resets
-- ----------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of password_resets
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for permission_groups
-- ----------------------------
DROP TABLE IF EXISTS `permission_groups`;
CREATE TABLE `permission_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_groups_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of permission_groups
-- ----------------------------
BEGIN;
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'dashboard', 'Dashboard', 'Dashboard dan laporan utama sistem', 'home', 1, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'user_management', 'Manajemen User', 'Pengelolaan user, role, dan permission', 'users', 2, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'operations', 'Operasi', 'Work Order, Order List, dan Purchase Order', 'clipboard', 3, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 'inventory', 'Inventory', 'Pengelolaan inventory dan sparepart', 'package', 4, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 'master_data', 'Master Data', 'Data master sistem (lokasi, unit, supplier, dll)', 'database', 5, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 'system', 'Sistem', 'Pengaturan sistem dan aktivitas', 'settings', 6, '2025-06-28 23:16:55', '2025-06-28 23:16:55');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 'legacy', 'Legacy', 'Permission lama yang belum dikelompokkan', 'archive', 99, '2025-06-28 23:17:11', '2025-06-28 23:17:11');
INSERT INTO `permission_groups` (`id`, `name`, `display_name`, `description`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 'report', 'Report', 'Pengaturan report sistem', 'book', 7, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for permissions
-- ----------------------------
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `group_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`),
  KEY `permissions_group_id_foreign` (`group_id`),
  CONSTRAINT `permissions_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `permission_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=197 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of permissions
-- ----------------------------
BEGIN;
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (1, 'view_users', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (2, 'create_users', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (3, 'edit_users', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (4, 'delete_users', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (5, 'view_roles', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (6, 'create_roles', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (7, 'edit_roles', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (8, 'delete_roles', 'web', 2, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (9, 'view_products', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (10, 'create_products', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (11, 'edit_products', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (12, 'delete_products', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (13, 'view_categories', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (14, 'create_categories', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (15, 'edit_categories', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (16, 'delete_categories', 'web', 7, '2025-06-10 15:16:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (17, 'view_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (18, 'create_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (19, 'edit_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (20, 'delete_permissions', 'web', 2, '2025-06-10 22:17:40', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (22, 'manage_configs', 'web', 6, '2025-06-10 22:41:02', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (23, 'view_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (24, 'create_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (25, 'edit_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (26, 'delete_lokasi', 'web', 5, '2025-06-11 22:51:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (27, 'view_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (28, 'create_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (29, 'edit_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (30, 'delete_satuan', 'web', 5, '2025-06-11 23:11:07', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (31, 'view_unit', 'web', 5, '2025-06-11 23:17:23', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (32, 'create_unit', 'web', 5, '2025-06-11 23:17:23', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (33, 'edit_unit', 'web', 5, '2025-06-11 23:17:23', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (34, 'delete_unit', 'web', 5, '2025-06-11 23:17:23', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (35, 'view_merek', 'web', 5, '2025-06-11 23:26:45', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (36, 'create_merek', 'web', 5, '2025-06-11 23:26:45', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (37, 'edit_merek', 'web', 5, '2025-06-11 23:26:45', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (38, 'delete_merek', 'web', 5, '2025-06-11 23:26:45', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (39, 'view_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (40, 'create_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (41, 'edit_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (42, 'delete_jenis_barang', 'web', 5, '2025-06-11 23:45:46', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (43, 'view_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (44, 'create_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (45, 'edit_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (46, 'delete_posisi_barang', 'web', 5, '2025-06-12 00:32:34', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (47, 'view_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (48, 'create_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (49, 'edit_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (50, 'delete_supplier', 'web', 5, '2025-06-12 00:41:13', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (51, 'view_dashboard', 'web', 1, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (52, 'view_settings', 'web', 6, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (53, 'edit_settings', 'web', 6, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (54, 'view_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (55, 'create_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (56, 'edit_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (57, 'delete_status_order', 'web', 5, '2025-06-12 01:18:41', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (58, 'view_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (59, 'create_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (60, 'edit_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (61, 'delete_jenis_unit', 'web', 5, '2025-06-12 23:13:33', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (66, 'view_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (67, 'create_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (68, 'edit_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (69, 'delete_biaya_tambahan', 'web', 5, '2025-06-13 01:51:11', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (74, 'view_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (75, 'create_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (76, 'edit_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (77, 'delete_kelompok', 'web', 5, '2025-06-13 03:22:35', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (78, 'view_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (79, 'create_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (80, 'edit_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (81, 'delete_sparepart', 'web', 4, '2025-06-13 03:48:50', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (82, 'view_activities', 'web', 6, '2025-06-13 08:05:47', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (83, 'view_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (84, 'create_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (85, 'edit_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (86, 'delete_karyawan', 'web', 2, '2025-06-14 09:34:20', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (87, 'view_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (88, 'create_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (89, 'edit_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (90, 'delete_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (91, 'acknowledge_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (92, 'approve_work_order', 'web', 3, '2025-06-22 22:25:31', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (93, 'view_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (94, 'create_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (95, 'edit_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (96, 'delete_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (97, 'submit_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (98, 'cancel_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (99, 'close_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (100, 'add_po_info_order_list', 'web', 3, '2025-06-25 04:21:36', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (101, 'purchase-order-list', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (102, 'purchase-order-create', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (103, 'purchase-order-edit', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (104, 'purchase-order-delete', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (105, 'purchase-order-approve', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (106, 'purchase-order-submit', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (107, 'purchase-order-process', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (108, 'purchase-order-close', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (109, 'purchase-order-cancel', 'web', 3, '2025-06-25 04:45:29', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (111, 'submit_work_order', 'web', 3, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (112, 'close_work_order', 'web', 3, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (113, 'cancel_work_order', 'web', 3, '2025-06-28 23:27:52', '2025-06-28 23:27:52');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (114, 'reject_work_order', 'web', 3, '2025-06-28 23:27:59', '2025-06-28 23:27:59');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (115, 'view_inventory', 'web', 4, '2025-06-28 23:30:43', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (116, 'create_inventory', 'web', 4, '2025-06-28 23:30:43', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (117, 'edit_inventory', 'web', 4, '2025-06-28 23:30:43', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (118, 'delete_inventory', 'web', 4, '2025-06-28 23:30:43', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (119, 'create_purchase_order', 'web', 3, '2025-06-28 23:36:25', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (120, 'view_purchase_order', 'web', 3, '2025-06-28 23:36:25', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (121, 'edit_purchase_order', 'web', 3, '2025-06-28 23:36:25', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (122, 'acknowledge_order_list', 'web', 3, '2025-06-28 23:36:25', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (123, 'acknowledge_purchase_order', 'web', 3, '2025-06-28 23:36:25', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (124, 'approve_order_list', 'web', 3, '2025-06-28 23:36:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (125, 'approve_purchase_order', 'web', 3, '2025-06-28 23:36:26', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (126, 'view_jabatan', 'web', 2, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (127, 'create_jabatan', 'web', 2, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (128, 'edit_jabatan', 'web', 2, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (129, 'delete_jabatan', 'web', 2, '2025-06-29 00:09:38', '2025-06-29 00:09:38');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (130, 'view_brand', 'web', 5, '2025-07-06 07:57:17', '2025-07-06 07:59:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (131, 'create_brand', 'web', 5, '2025-07-06 07:57:17', '2025-07-06 07:59:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (132, 'edit_brand', 'web', 5, '2025-07-06 07:57:17', '2025-07-06 07:59:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (133, 'delete_brand', 'web', 5, '2025-07-06 07:57:17', '2025-07-06 07:59:04');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (134, 'view_item_groups', 'web', 5, '2025-07-06 17:10:31', '2025-07-06 17:22:47');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (135, 'create_item_groups', 'web', 5, '2025-07-06 17:10:31', '2025-07-06 17:22:47');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (136, 'edit_item_groups', 'web', 5, '2025-07-06 17:10:31', '2025-07-06 17:22:47');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (137, 'delete_item_groups', 'web', 5, '2025-07-06 17:10:31', '2025-07-06 17:22:47');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (138, 'view_stock_outs', 'web', 4, '2025-07-06 19:08:56', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (139, 'create_stock_outs', 'web', 4, '2025-07-06 19:08:56', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (140, 'edit_stock_outs', 'web', 4, '2025-07-06 19:08:56', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (141, 'delete_stock_outs', 'web', 4, '2025-07-06 19:08:56', '2025-07-06 19:12:05');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (142, 'view_inquiry', 'web', 3, '2025-07-07 01:05:34', '2025-07-07 01:05:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (143, 'create_inquiry', 'web', 3, '2025-07-07 01:05:34', '2025-07-07 01:05:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (144, 'edit_inquiry', 'web', 3, '2025-07-07 01:05:34', '2025-07-07 01:05:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (145, 'delete_inquiry', 'web', 3, '2025-07-07 01:05:34', '2025-07-07 01:05:34');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (146, 'purchase-order-acknowledge', 'web', 3, '2025-07-12 04:05:54', '2025-07-12 04:05:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (147, 'delivery-order-list', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (148, 'delivery-order-create', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (149, 'delivery-order-edit', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (150, 'delivery-order-delete', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (151, 'delivery-order-submit', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (152, 'delivery-order-acknowledge', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (153, 'delivery-order-approve', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (154, 'delivery-order-process', 'web', 3, '2025-07-21 08:47:54', '2025-07-21 08:47:54');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (155, 'goods-receipt-list', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (156, 'goods-receipt-create', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (157, 'goods-receipt-edit', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (158, 'goods-receipt-delete', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (159, 'goods-receipt-submit', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (160, 'goods-receipt-acknowledge', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (161, 'goods-receipt-approve', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (162, 'goods-receipt-process', 'web', 4, '2025-07-21 09:14:26', '2025-07-21 09:14:26');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (171, 'purchase-invoice-list', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (172, 'purchase-invoice-create', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (173, 'purchase-invoice-edit', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (174, 'purchase-invoice-delete', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (175, 'purchase-invoice-submit', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (176, 'purchase-invoice-acknowledge', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (177, 'purchase-invoice-approve', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (178, 'purchase-invoice-pay', 'web', 4, '2025-07-22 09:07:16', '2025-07-22 09:07:16');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (179, 'view_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (180, 'create_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (181, 'edit_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (182, 'delete_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (183, 'approve_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (184, 'submit_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (185, 'process_purchase_invoice', 'web', 3, '2025-07-28 22:40:51', '2025-07-28 22:40:51');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (186, 'view_stock_opname', 'web', 4, '2025-08-19 00:09:37', '2025-08-19 00:09:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (187, 'create_stock_opname', 'web', 4, '2025-08-19 00:09:37', '2025-08-19 00:09:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (188, 'edit_stock_opname', 'web', 4, '2025-08-19 00:09:37', '2025-08-19 00:09:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (189, 'delete_stock_opname', 'web', 4, '2025-08-19 00:09:37', '2025-08-19 00:09:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (190, 'approve_stock_opname', 'web', 4, '2025-08-19 00:09:37', '2025-08-19 00:09:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (191, 'view_reports', 'web', 8, '2025-08-19 01:30:09', '2025-08-19 01:30:09');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (192, 'export_reports', 'web', 8, '2025-08-19 01:30:09', '2025-08-19 01:30:09');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (193, 'view_mutasi_pembelian', 'web', 8, '2025-08-22 03:04:55', '2025-08-22 03:04:55');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (194, 'export_mutasi_pembelian', 'web', 8, '2025-08-22 03:04:55', '2025-08-22 03:04:55');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (195, 'view_rekap_supplier', 'web', 8, '2025-08-22 04:33:30', '2025-08-22 04:33:30');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_id`, `created_at`, `updated_at`) VALUES (196, 'view_detail_supplier', 'web', 8, '2025-08-22 04:33:30', '2025-08-22 04:33:30');
COMMIT;

-- ----------------------------
-- Table structure for permohonan_barang
-- ----------------------------
DROP TABLE IF EXISTS `permohonan_barang`;
CREATE TABLE `permohonan_barang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal_periode` date NOT NULL,
  `keperluan` varchar(255) DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `nomor_permohonan` varchar(50) DEFAULT NULL,
  `requested_by` varchar(100) DEFAULT NULL,
  `requested_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `requested_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` varchar(100) DEFAULT NULL,
  `acknowledged_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `approved_by` varchar(100) DEFAULT NULL,
  `approved_by_user_id` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `closed_by` varchar(255) DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','cancelled','closed') DEFAULT NULL,
  `unit_code` varchar(50) DEFAULT NULL,
  `cancelled_reason` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------
-- Records of permohonan_barang
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for permohonan_barang_detail
-- ----------------------------
DROP TABLE IF EXISTS `permohonan_barang_detail`;
CREATE TABLE `permohonan_barang_detail` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `no_item` int(11) NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `satuan_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) NOT NULL,
  `sisa_barang` int(11) NOT NULL DEFAULT 0,
  `jumlah_permintaan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of permohonan_barang_detail
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for personal_access_tokens
-- ----------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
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
-- Table structure for purchase_invoice_details
-- ----------------------------
DROP TABLE IF EXISTS `purchase_invoice_details`;
CREATE TABLE `purchase_invoice_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_invoice_id` bigint(20) unsigned NOT NULL,
  `purchase_order_detail_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_order_detail_id` bigint(20) unsigned DEFAULT NULL,
  `goods_receipt_detail_id` bigint(20) unsigned DEFAULT NULL,
  `sparepart_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_part` varchar(50) DEFAULT NULL,
  `nama_part` varchar(255) DEFAULT NULL,
  `nama_merek` varchar(100) DEFAULT NULL,
  `satuan_id` bigint(20) unsigned DEFAULT NULL,
  `qty_invoiced` int(11) NOT NULL DEFAULT 0,
  `qty_received` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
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

-- ----------------------------
-- Records of purchase_invoice_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_invoices
-- ----------------------------
DROP TABLE IF EXISTS `purchase_invoices`;
CREATE TABLE `purchase_invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_invoice` varchar(50) NOT NULL,
  `nomor_invoice_supplier` varchar(100) DEFAULT NULL,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `delivery_order_id` bigint(20) unsigned DEFAULT NULL,
  `goods_receipt_id` bigint(20) unsigned DEFAULT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `supplier_address` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_email` varchar(100) DEFAULT NULL,
  `tanggal_invoice` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `status` enum('draft','submitted','acknowledged','approved','rejected','paid','overdue','cancelled') NOT NULL DEFAULT 'draft',
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `keterangan` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `ppn_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `ppn_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `pph23_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `pph23_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `subtotal_after_discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `biaya_tambahan_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'IDR',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_reference` varchar(100) DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `sending_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `receiving_lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint(20) unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint(20) unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint(20) unsigned DEFAULT NULL,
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
  CONSTRAINT `purchase_invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  CONSTRAINT `purchase_invoices_receiving_lokasi_id_foreign` FOREIGN KEY (`receiving_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_sending_lokasi_id_foreign` FOREIGN KEY (`sending_lokasi_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_invoices_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `purchase_invoices_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_invoices
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_order_biaya_tambahan
-- ----------------------------
DROP TABLE IF EXISTS `purchase_order_biaya_tambahan`;
CREATE TABLE `purchase_order_biaya_tambahan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `master_biaya_tambahan_id` bigint(20) unsigned NOT NULL,
  `nama_biaya` varchar(150) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_biaya_tambahan_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_biaya_tambahan_master_biaya_tambahan_id_foreign` (`master_biaya_tambahan_id`),
  KEY `purchase_order_biaya_tambahan_created_by_foreign` (`created_by`),
  KEY `purchase_order_biaya_tambahan_updated_by_foreign` (`updated_by`),
  CONSTRAINT `purchase_order_biaya_tambahan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_biaya_tambahan_master_biaya_tambahan_id_foreign` FOREIGN KEY (`master_biaya_tambahan_id`) REFERENCES `master_biaya_tambahan` (`id`),
  CONSTRAINT `purchase_order_biaya_tambahan_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_biaya_tambahan_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_order_biaya_tambahan
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_order_details
-- ----------------------------
DROP TABLE IF EXISTS `purchase_order_details`;
CREATE TABLE `purchase_order_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) NOT NULL,
  `kode_merek` varchar(50) DEFAULT NULL,
  `nama_satuan` varchar(50) DEFAULT NULL,
  `kode_satuan` varchar(20) DEFAULT NULL,
  `qty_requested` int(11) NOT NULL,
  `qty_ordered` int(11) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `keterangan` longtext DEFAULT NULL,
  `is_revision` tinyint(1) NOT NULL DEFAULT 0,
  `is_non_inventory` tinyint(1) NOT NULL DEFAULT 0,
  `manual_nomor_part` varchar(50) DEFAULT NULL,
  `manual_nama_part` varchar(255) DEFAULT NULL,
  `manual_nama_merek` varchar(100) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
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
  CONSTRAINT `purchase_order_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`),
  CONSTRAINT `purchase_order_details_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_order_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_order_order_list
-- ----------------------------
DROP TABLE IF EXISTS `purchase_order_order_list`;
CREATE TABLE `purchase_order_order_list` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `order_list_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_order_order_list_purchase_order_id_order_list_id_unique` (`purchase_order_id`,`order_list_id`),
  KEY `purchase_order_order_list_order_list_id_foreign` (`order_list_id`),
  CONSTRAINT `purchase_order_order_list_order_list_id_foreign` FOREIGN KEY (`order_list_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_order_list_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_order_order_list
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_order_revision_history
-- ----------------------------
DROP TABLE IF EXISTS `purchase_order_revision_history`;
CREATE TABLE `purchase_order_revision_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `revisi_no` int(10) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `nomor_part` varchar(50) NOT NULL,
  `nama_part` varchar(255) NOT NULL,
  `nama_merek` varchar(100) NOT NULL,
  `qty_requested` int(11) NOT NULL,
  `qty_ordered_before` int(11) NOT NULL,
  `qty_ordered_after` int(11) NOT NULL,
  `unit_price_before` decimal(15,2) NOT NULL,
  `unit_price_after` decimal(15,2) NOT NULL,
  `total_price_before` decimal(15,2) NOT NULL,
  `total_price_after` decimal(15,2) NOT NULL,
  `revision_reason` text DEFAULT NULL,
  `revised_by` bigint(20) unsigned NOT NULL,
  `revised_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_revision_history_sparepart_id_foreign` (`sparepart_id`),
  KEY `purchase_order_revision_history_revised_by_foreign` (`revised_by`),
  KEY `po_revision_history_idx` (`purchase_order_id`,`revisi_no`),
  CONSTRAINT `purchase_order_revision_history_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_revision_history_revised_by_foreign` FOREIGN KEY (`revised_by`) REFERENCES `users` (`id`),
  CONSTRAINT `purchase_order_revision_history_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_order_revision_history
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for purchase_orders
-- ----------------------------
DROP TABLE IF EXISTS `purchase_orders`;
CREATE TABLE `purchase_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lokasi_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_location_id` bigint(20) unsigned DEFAULT NULL,
  `nomor_po` varchar(50) NOT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `jenis_barang_id` bigint(20) unsigned DEFAULT NULL,
  `is_manual_input` tinyint(1) NOT NULL DEFAULT 0,
  `supplier_name` varchar(100) NOT NULL,
  `supplier_address` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_email` varchar(100) DEFAULT NULL,
  `tanggal_po` date NOT NULL,
  `tanggal_dibutuhkan` date NOT NULL,
  `status` enum('draft','submitted','pending_approval','approved','rejected','processed','closed','cancelled','acknowledged') NOT NULL DEFAULT 'draft',
  `revisi_no` int(10) unsigned NOT NULL DEFAULT 0,
  `revisi_form` int(11) NOT NULL DEFAULT 1,
  `revision_number` int(10) unsigned NOT NULL DEFAULT 0,
  `original_po_id` bigint(20) unsigned DEFAULT NULL,
  `revised_by` bigint(20) unsigned DEFAULT NULL,
  `revised_at` timestamp NULL DEFAULT NULL,
  `revision_reason` text DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `keterangan` longtext DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `payment_remarks` text DEFAULT NULL,
  `attendance` text DEFAULT NULL,
  `ppn_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `pph23_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_discount_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_subtotal_after_discount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_ppn_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_pph23_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `calculated_grand_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `rejection_reason` text DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'IDR',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `acknowledged_by` bigint(20) unsigned DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint(20) unsigned DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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
  CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `master_supplier` (`id`),
  CONSTRAINT `purchase_orders_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of purchase_orders
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for role_has_permissions
-- ----------------------------
DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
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
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (87, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (88, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (89, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (90, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (91, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (92, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (93, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (94, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (95, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (96, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (97, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (98, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (99, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (100, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (101, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (102, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (103, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (104, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (105, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (106, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (107, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (108, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (109, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (115, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (116, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (117, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (118, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (126, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (127, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (128, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (129, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (130, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (131, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (132, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (133, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (134, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (135, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (136, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (137, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (138, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (139, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (140, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (141, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (142, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (143, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (144, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (145, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (147, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (148, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (149, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (150, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (151, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (152, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (153, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (154, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (155, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (156, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (157, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (158, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (159, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (160, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (161, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (162, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (171, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (172, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (173, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (174, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (175, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (176, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (177, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (178, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (186, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (187, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (188, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (189, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (190, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (191, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (192, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (193, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (194, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (195, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (196, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (22, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (23, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (24, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (25, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (26, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (27, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (28, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (29, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (30, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (31, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (32, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (33, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (34, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (35, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (36, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (37, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (38, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (39, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (40, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (41, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (42, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (43, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (44, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (45, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (46, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (47, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (48, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (49, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (50, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (51, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (58, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (59, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (60, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (61, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (66, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (67, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (68, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (69, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (74, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (75, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (76, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (77, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (78, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (79, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (80, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (81, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (82, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (83, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (84, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (85, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (86, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (101, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (102, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (103, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (104, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (105, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (106, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (107, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (108, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (109, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (119, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (120, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (121, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (123, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (125, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (126, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (127, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (128, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (129, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (142, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (143, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (144, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (145, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (146, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (147, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (148, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (149, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (150, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (151, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (152, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (153, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (154, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (155, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (156, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (157, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (158, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (159, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (160, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (161, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (162, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (171, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (172, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (173, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (174, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (175, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (176, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (177, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (178, 12);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (23, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (27, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (31, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (35, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (39, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (43, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (47, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (51, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (58, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (74, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (78, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (82, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (87, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (88, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (89, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (90, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (91, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (92, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (93, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (94, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (95, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (96, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (98, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (99, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (100, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (111, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (112, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (113, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (115, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (116, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (117, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (118, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (138, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (139, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (140, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (141, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (147, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (148, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (149, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (150, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (151, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (152, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (153, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (154, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (155, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (156, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (157, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (158, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (159, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (160, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (161, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (162, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (186, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (187, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (188, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (191, 13);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (193, 13);
COMMIT;

-- ----------------------------
-- Table structure for role_locations
-- ----------------------------
DROP TABLE IF EXISTS `role_locations`;
CREATE TABLE `role_locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `location_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_locations_role_id_location_id_unique` (`role_id`,`location_id`),
  KEY `role_locations_location_id_foreign` (`location_id`),
  CONSTRAINT `role_locations_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `master_data_lokasi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_locations_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of role_locations
-- ----------------------------
BEGIN;
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (7, 1, 18, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (8, 1, 19, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (11, 12, 18, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (12, 12, 19, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (13, 12, 20, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (14, 13, 20, NULL, NULL);
INSERT INTO `role_locations` (`id`, `role_id`, `location_id`, `created_at`, `updated_at`) VALUES (15, 13, 19, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `display_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of roles
-- ----------------------------
BEGIN;
INSERT INTO `roles` (`id`, `name`, `guard_name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (1, 'super-admin', 'web', 'Super Administrator', 'Full access to all features and locations', '2025-06-10 15:16:26', '2025-08-10 10:12:32');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (12, 'ho', 'web', 'Head Office', 'Access to Head Office location only', '2025-07-28 22:40:51', '2025-08-10 10:13:13');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (13, 'site', 'web', 'Site', 'Access to Site location only', '2025-07-28 22:41:31', '2025-08-10 10:13:13');
COMMIT;

-- ----------------------------
-- Table structure for sparepart_interchanges
-- ----------------------------
DROP TABLE IF EXISTS `sparepart_interchanges`;
CREATE TABLE `sparepart_interchanges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `interchange_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sparepart_interchanges_sparepart_id_interchange_id_unique` (`sparepart_id`,`interchange_id`),
  KEY `sparepart_interchanges_interchange_id_foreign` (`interchange_id`),
  CONSTRAINT `sparepart_interchanges_interchange_id_foreign` FOREIGN KEY (`interchange_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sparepart_interchanges_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of sparepart_interchanges
-- ----------------------------
BEGIN;
INSERT INTO `sparepart_interchanges` (`id`, `sparepart_id`, `interchange_id`, `created_at`, `updated_at`) VALUES (1, 53, 54, NULL, NULL);
INSERT INTO `sparepart_interchanges` (`id`, `sparepart_id`, `interchange_id`, `created_at`, `updated_at`) VALUES (2, 53, 55, NULL, NULL);
COMMIT;

-- ----------------------------
-- Table structure for stock_opname_details
-- ----------------------------
DROP TABLE IF EXISTS `stock_opname_details`;
CREATE TABLE `stock_opname_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stock_opname_id` bigint(20) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `inventory_id` bigint(20) unsigned NOT NULL,
  `system_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `physical_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `variance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `adjusted_quantity` decimal(10,2) DEFAULT NULL,
  `unit` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','counted','adjusted','verified') NOT NULL DEFAULT 'pending',
  `counted_by` bigint(20) unsigned DEFAULT NULL,
  `counted_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_opname_details_stock_opname_id_foreign` (`stock_opname_id`),
  KEY `stock_opname_details_sparepart_id_foreign` (`sparepart_id`),
  KEY `stock_opname_details_inventory_id_foreign` (`inventory_id`),
  KEY `stock_opname_details_counted_by_foreign` (`counted_by`),
  KEY `stock_opname_details_verified_by_foreign` (`verified_by`),
  CONSTRAINT `stock_opname_details_counted_by_foreign` FOREIGN KEY (`counted_by`) REFERENCES `users` (`id`),
  CONSTRAINT `stock_opname_details_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`),
  CONSTRAINT `stock_opname_details_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`),
  CONSTRAINT `stock_opname_details_stock_opname_id_foreign` FOREIGN KEY (`stock_opname_id`) REFERENCES `stock_opnames` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_opname_details_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of stock_opname_details
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for stock_opnames
-- ----------------------------
DROP TABLE IF EXISTS `stock_opnames`;
CREATE TABLE `stock_opnames` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_opname` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `tanggal_opname` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('draft','in_progress','completed','cancelled') NOT NULL DEFAULT 'draft',
  `type` enum('monthly','quarterly','yearly','special') NOT NULL DEFAULT 'monthly',
  `lokasi_id` bigint(20) unsigned NOT NULL,
  `jenis_barang_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_opnames_nomor_opname_unique` (`nomor_opname`),
  KEY `stock_opnames_lokasi_id_foreign` (`lokasi_id`),
  KEY `stock_opnames_created_by_foreign` (`created_by`),
  KEY `stock_opnames_approved_by_foreign` (`approved_by`),
  KEY `stock_opnames_jenis_barang_id_foreign` (`jenis_barang_id`),
  KEY `stock_opnames_sync_status_updated_at_sync_index` (`sync_status`,`updated_at_sync`),
  KEY `stock_opnames_is_offline_created_index` (`is_offline_created`),
  CONSTRAINT `stock_opnames_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `stock_opnames_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `stock_opnames_jenis_barang_id_foreign` FOREIGN KEY (`jenis_barang_id`) REFERENCES `master_jenis_barang` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_opnames_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of stock_opnames
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for stock_out_items
-- ----------------------------
DROP TABLE IF EXISTS `stock_out_items`;
CREATE TABLE `stock_out_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stock_out_id` bigint(20) unsigned NOT NULL,
  `sparepart_id` bigint(20) unsigned NOT NULL,
  `satuan_id` bigint(20) unsigned DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `is_interchange` tinyint(1) NOT NULL DEFAULT 0,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_out_items_stock_out_id_foreign` (`stock_out_id`),
  KEY `stock_out_items_sparepart_id_foreign` (`sparepart_id`),
  KEY `stock_out_items_satuan_id_foreign` (`satuan_id`),
  CONSTRAINT `stock_out_items_satuan_id_foreign` FOREIGN KEY (`satuan_id`) REFERENCES `master_satuan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_out_items_sparepart_id_foreign` FOREIGN KEY (`sparepart_id`) REFERENCES `master_sparepart` (`id`),
  CONSTRAINT `stock_out_items_stock_out_id_foreign` FOREIGN KEY (`stock_out_id`) REFERENCES `stock_outs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of stock_out_items
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for stock_outs
-- ----------------------------
DROP TABLE IF EXISTS `stock_outs`;
CREATE TABLE `stock_outs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_transaksi` varchar(50) NOT NULL,
  `nomor_barang_keluar` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `kelompok_id` bigint(20) unsigned DEFAULT NULL,
  `unit_id` bigint(20) unsigned DEFAULT NULL,
  `lokasi_id` bigint(20) unsigned NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_outs_nomor_transaksi_unique` (`nomor_transaksi`),
  UNIQUE KEY `stock_outs_nomor_barang_keluar_unique` (`nomor_barang_keluar`),
  KEY `stock_outs_kelompok_id_foreign` (`kelompok_id`),
  KEY `stock_outs_created_by_foreign` (`created_by`),
  KEY `stock_outs_lokasi_id_foreign` (`lokasi_id`),
  KEY `stock_outs_unit_id_foreign` (`unit_id`),
  CONSTRAINT `stock_outs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `stock_outs_kelompok_id_foreign` FOREIGN KEY (`kelompok_id`) REFERENCES `item_groups` (`id`),
  CONSTRAINT `stock_outs_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `master_data_lokasi` (`id`),
  CONSTRAINT `stock_outs_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `master_unit` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of stock_outs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for sync_configurations
-- ----------------------------
DROP TABLE IF EXISTS `sync_configurations`;
CREATE TABLE `sync_configurations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `site_id` varchar(255) NOT NULL,
  `sync_start_hour` int(11) NOT NULL DEFAULT 0,
  `sync_start_minute` int(11) NOT NULL DEFAULT 0,
  `sync_duration_minutes` int(11) NOT NULL DEFAULT 30,
  `sync_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sync_schedule` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sync_schedule`)),
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sync_configurations_site_id_unique` (`site_id`),
  KEY `sync_configurations_site_id_index` (`site_id`),
  KEY `sync_configurations_sync_enabled_index` (`sync_enabled`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of sync_configurations
-- ----------------------------
BEGIN;
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (1, 'site-001', 0, 0, 30, 1, NULL, 'Site Jakarta - Sync at midnight', '2025-09-22 08:48:36', '2025-09-22 08:48:36');
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (2, 'site-002', 0, 15, 30, 1, NULL, 'Site Surabaya - Sync at 00:15', '2025-09-22 08:48:36', '2025-09-22 08:48:36');
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (3, 'site-003', 0, 30, 30, 1, NULL, 'Site Bandung - Sync at 00:30', '2025-09-22 08:48:36', '2025-09-22 08:48:36');
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (4, 'site-004', 0, 45, 30, 1, NULL, 'Site Medan - Sync at 00:45', '2025-09-22 08:48:36', '2025-09-22 08:48:36');
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (5, 'site-005', 1, 0, 30, 1, NULL, 'Site Makassar - Sync at 01:00', '2025-09-22 08:48:36', '2025-09-22 08:48:36');
INSERT INTO `sync_configurations` (`id`, `site_id`, `sync_start_hour`, `sync_start_minute`, `sync_duration_minutes`, `sync_enabled`, `sync_schedule`, `description`, `created_at`, `updated_at`) VALUES (6, 'site-006', 1, 30, 30, 1, NULL, 'Site Bali - Sync at 01:30', '2025-09-22 08:49:05', '2025-09-22 08:49:05');
COMMIT;

-- ----------------------------
-- Table structure for sync_logs
-- ----------------------------
DROP TABLE IF EXISTS `sync_logs`;
CREATE TABLE `sync_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sync_type` enum('master_data','transaction','inventory') NOT NULL,
  `entity_type` varchar(255) NOT NULL,
  `entity_id` bigint(20) unsigned NOT NULL,
  `action` enum('create','update','delete','sync') NOT NULL,
  `status` enum('pending','success','failed','conflict') NOT NULL DEFAULT 'pending',
  `sync_direction` enum('ho_to_site','site_to_ho','bidirectional') NOT NULL,
  `data_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data_payload`)),
  `error_message` text DEFAULT NULL,
  `sync_timestamp` timestamp NULL DEFAULT NULL,
  `site_id` bigint(20) unsigned DEFAULT NULL,
  `ho_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sync_logs_sync_type_status_index` (`sync_type`,`status`),
  KEY `sync_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `sync_logs_sync_direction_status_index` (`sync_direction`,`status`),
  KEY `sync_logs_sync_timestamp_index` (`sync_timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Records of sync_logs
-- ----------------------------
BEGIN;
COMMIT;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `deleted_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `jabatan_id` bigint(20) unsigned DEFAULT NULL,
  `id_lokasi` bigint(20) unsigned DEFAULT NULL,
  `is_attn` tinyint(1) NOT NULL DEFAULT 0,
  `signature` longtext DEFAULT NULL,
  `avatar` longtext DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at_sync` timestamp NULL DEFAULT NULL,
  `updated_at_sync` timestamp NULL DEFAULT NULL,
  `sync_status` enum('pending','synced','conflict') NOT NULL DEFAULT 'synced',
  `sync_hash` varchar(255) DEFAULT NULL,
  `is_offline_created` tinyint(1) NOT NULL DEFAULT 0,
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

-- ----------------------------
-- Records of users
-- ----------------------------
BEGIN;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (1, 'Super Admin', 'admin@admin.com', NULL, NULL, '2025-06-10 15:16:26', '$2y$10$upt6XiT97BZa6zjfRR6VWeDF2CVrpM0p23t.7YRK2GCdZzM2cAUIy', 'CEMKBQgfnrN6wnClQvHHJeWWw1vZTX3ae69g9a1SSsnKy6jsw6TAWAZQfTsr', NULL, NULL, NULL, '2025-06-10 15:16:26', '2025-09-20 00:33:47', 'SPV', 17, 18, 1, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (24, 'Budi Santoso', 'budi.santoso@company.com', NULL, NULL, NULL, '$2y$10$BTmmpi4WCe.ElX6XRGK15eqoESbGwDb2sWoE48.jdgxGlfWEbd6Cy', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:36:41', 'Manager HO', 12, 18, 1, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (25, 'Ahmad Wijaya', 'ahmad.wijaya@company.com', NULL, NULL, NULL, '$2y$10$xv0lIYibWmVGZQ.JxSXi8uEh9hRrIauoDplifImCW9NwDXlwjkxYK', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:36:26', 'Staff PO', 19, 18, 0, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (26, 'Dewi Kartika', 'dewi.kartika@company.com', NULL, NULL, NULL, '$2y$10$0zFhyYoySt3qToYz0ofQTOFARhCO4hsSzOSHoKOO.Temh818rRmv6', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:35:39', 'Staff Inquiry', 15, 18, 0, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (27, 'Sari Dewi', 'sari.dewi@company.com', NULL, NULL, NULL, '$2y$10$BGoJaW8SxKTxw6TfmqEp4eZEJ2LwGZeFFtUfxml6Qek41.Rh462My', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:34:53', 'Supervisor Site', 13, 19, 1, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (28, 'Rudi Hermawan', 'rudi.hermawan@company.com', NULL, NULL, NULL, '$2y$10$wl3N/3GMOTdUQLpIquy9Du2tRYaHLbC6wVXUXPCej3hij1dTbs0V.', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:34:10', 'Staff WO', 15, 19, 0, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (29, 'Linda Sari', 'linda.sari@company.com', NULL, NULL, NULL, '$2y$10$cWss3wLooY7qO5RWMGPh9.wUhTeNsf28XjWicmMllz1jVYt/JbrsC', NULL, NULL, NULL, NULL, '2025-07-28 22:51:29', '2025-09-20 00:33:58', 'Staff OL', 15, 19, 0, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alamat`, `email_verified_at`, `password`, `remember_token`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `jabatan`, `jabatan_id`, `id_lokasi`, `is_attn`, `signature`, `avatar`, `deleted_at`, `created_at_sync`, `updated_at_sync`, `sync_status`, `sync_hash`, `is_offline_created`) VALUES (30, 'Indra', 'indra@wms.com', NULL, NULL, NULL, '$2y$10$lIDEqy.7cIucOEIkXLYSAul4BdhHlRDYS4hLI7M1qGspagYdz61r6', NULL, NULL, NULL, NULL, '2025-09-04 02:07:06', '2025-09-20 00:36:56', NULL, 13, 20, 1, NULL, NULL, NULL, NULL, NULL, 'synced', NULL, 0);
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
