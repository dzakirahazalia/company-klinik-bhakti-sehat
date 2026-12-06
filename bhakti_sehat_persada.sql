/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 8.0.30 : Database - bhakti_sehat_persada
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bhakti_sehat_persada` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `bhakti_sehat_persada`;

/*Table structure for table `admins` */

DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `admins` */

insert  into `admins`(`id`,`username`,`password`,`created_at`,`updated_at`) values 
(1,'admin','$2y$12$/9F2GWknuNigTdZXL3JyJe2ekOfFY7On2waxJ/lY.aeaejWW.TB4m','2026-12-05 15:35:23','2026-12-05 15:35:23');

/*Table structure for table `artikels` */

DROP TABLE IF EXISTS `artikels`;

CREATE TABLE `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `artikels` */

insert  into `artikels`(`id`,`judul`,`gambar`,`isi`,`created_at`,`updated_at`) values 
(1,'Pentingnya Menjaga Pola Makan Sehat untuk Tubuh yang Lebih Sehat','artikel/jksL3WT7aDGdZCBD3N8Y0Z6Y5bW0DI0DfxOPIUBK.jpg','Pola makan sehat merupakan salah satu faktor penting dalam menjaga kesehatan tubuh. Dengan mengonsumsi makanan bergizi seimbang, tubuh akan memperoleh energi dan nutrisi yang dibutuhkan untuk menjalankan aktivitas sehari-hari.\r\nMakanan sehat sebaiknya terdiri dari berbagai jenis bahan pangan, seperti sayuran, buah-buahan, sumber protein, serta makanan yang mengandung karbohidrat. Selain itu, penting juga untuk membatasi konsumsi makanan tinggi gula, garam, dan lemak berlebih.\r\nTidak hanya memperhatikan jenis makanan, menjaga pola makan juga dapat dilakukan dengan membiasakan sarapan, makan secara teratur, serta mencukupi kebutuhan air putih setiap hari.\r\nMenerapkan pola makan sehat tidak harus dilakukan secara langsung dalam perubahan besar. Kebiasaan sederhana yang dilakukan secara konsisten dapat menjadi langkah awal untuk menjaga kesehatan tubuh.\r\n\r\nKlinik Bhakti Sehat Persada mengajak masyarakat untuk mulai menerapkan pola hidup sehat demi menjaga kesehatan diri dan keluarga.','2026-12-05 18:06:35','2026-12-05 18:06:35'),
(2,'Manfaat Olahraga Rutin bagi Kesehatan Tubuh dan Keluarga','artikel/EfDywaaKBGdxpSwVmFR6YCSLWHa2osi4S5VNJAMm.jpg','Olahraga merupakan salah satu aktivitas penting yang dapat membantu menjaga kesehatan dan kebugaran tubuh. Melakukan aktivitas fisik secara rutin dapat memberikan berbagai manfaat, baik bagi kesehatan fisik maupun kesejahteraan mental.\r\n\r\nBeberapa aktivitas sederhana yang dapat dilakukan antara lain berjalan kaki, bersepeda, jogging, senam, dan aktivitas fisik lainnya. Kegiatan tersebut dapat disesuaikan dengan usia, kondisi kesehatan, serta kemampuan masing-masing individu.\r\n\r\nOlahraga secara rutin juga dapat membantu menjaga kesehatan jantung, meningkatkan kekuatan otot, menjaga berat badan, serta meningkatkan kualitas tidur.\r\n\r\nSelain bermanfaat bagi kesehatan, olahraga bersama keluarga juga dapat menjadi kegiatan positif untuk mempererat hubungan antaranggota keluarga. Menghabiskan waktu bersama dengan melakukan aktivitas fisik dapat membangun kebiasaan hidup sehat sejak dini.\r\n\r\nMulailah berolahraga secara bertahap dan lakukan secara konsisten. Jangan lupa memperhatikan kondisi tubuh, mencukupi kebutuhan cairan, dan beristirahat apabila diperlukan.','2026-12-05 18:08:01','2026-12-05 18:08:01'),
(3,'Pentingnya Pemeriksaan Kesehatan Secara Berkala untuk Mencegah Penyakit','artikel/yB3aw7D1RzfaBI7zqLRdOx7uTMdL5O7Rtvqop475.jpg','Pemeriksaan kesehatan secara berkala merupakan langkah penting untuk mengetahui kondisi tubuh dan mendeteksi kemungkinan adanya gangguan kesehatan sejak dini.','2026-12-05 18:10:15','2026-12-05 18:10:15'),
(4,'Menjaga Kebersihan Diri dan Lingkungan','artikel/hL03rtddxDiXIa9D4ae31oMh3jzJ0IX2Qv3ySNfP.jpg','Menjaga kebersihan diri dan lingkungan merupakan kebiasaan sederhana yang memiliki peran penting dalam menjaga kesehatan. Lingkungan yang bersih dapat membantu mengurangi risiko penyebaran kuman dan berbagai penyakit.','2026-12-05 18:10:42','2026-12-05 18:10:42');

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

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

/*Data for the table `failed_jobs` */

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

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

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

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

/*Data for the table `jobs` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_10_08_063223_create_pelayanans_table',1),
(5,'2026_12_05_152840_create_admins_table',2),
(6,'2026_12_05_171410_create_artikels_table',3),
(7,'2026_12_06_064535_create_profile_kliniks_table',4);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `pelayanans` */

DROP TABLE IF EXISTS `pelayanans`;

CREATE TABLE `pelayanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_pelayanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `pelayanans` */

insert  into `pelayanans`(`id`,`nama`,`kategori`,`deskripsi`,`harga`,`jam_pelayanan`,`gambar`,`status`,`created_at`,`updated_at`) values 
(1,'Pemeriksaan Umum','Pasien Umum','Pelayanan pemeriksaan kesehatan umum bagi pasien.','Rp50.000','08.00 - 21.00','pemeriksaan-umum.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(2,'Konsultasi Dokter Umum','Pasien Umum','Konsultasi mengenai kondisi dan keluhan kesehatan pasien.','Rp50.000','08.00 - 21.00','konsultasi-umum.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(3,'Pemeriksaan Tekanan Darah','Pasien Umum','Pemeriksaan tekanan darah untuk mengetahui kondisi pasien.','Rp20.000','08.00 - 21.00','tekanan-darah.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(4,'Pemeriksaan Kesehatan Dasar','Pasien Umum','Pemeriksaan dasar untuk mengetahui kondisi kesehatan pasien.','Rp40.000','08.00 - 21.00','kesehatan-dasar.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(5,'Pemeriksaan Gula Darah','Laboratorium','Pemeriksaan kadar gula darah melalui layanan laboratorium.','Rp25.000','08.00 - 21.00','gula-darah.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(6,'Pemeriksaan Kolesterol','Laboratorium','Pemeriksaan kadar kolesterol dalam darah.','Rp35.000','08.00 - 21.00','kolesterol.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(7,'Pemeriksaan Asam Urat','Laboratorium','Pemeriksaan kadar asam urat dalam darah.','Rp30.000','08.00 - 21.00','asam-urat.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(8,'Pemeriksaan Gigi','Poli Gigi','Pemeriksaan kondisi kesehatan gigi dan mulut pasien.','Rp50.000','08.00 - 12.00','pemeriksaan-gigi.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(9,'Konsultasi Gigi','Poli Gigi','Konsultasi mengenai keluhan dan perawatan kesehatan gigi.','Rp50.000','08.00 - 12.00','konsultasi-gigi.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(10,'Perawatan Gigi','Poli Gigi','Pelayanan perawatan gigi sesuai kebutuhan pasien.','Rp75.000','08.00 - 12.00','perawatan-gigi.jpg','Aktif','2026-10-08 09:15:58','2026-10-08 09:15:58'),
(11,'Pemeriksaan Umum','Pasien Umum','Pelayanan pemeriksaan kesehatan umum bagi pasien.','Rp50.000','08.00 - 21.00','pemeriksaan-umum.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(12,'Konsultasi Dokter Umum','Pasien Umum','Konsultasi mengenai kondisi dan keluhan kesehatan pasien.','Rp50.000','08.00 - 21.00','konsultasi-umum.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(13,'Pemeriksaan Tekanan Darah','Pasien Umum','Pemeriksaan tekanan darah untuk mengetahui kondisi pasien.','Rp20.000','08.00 - 21.00','tekanan-darah.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(14,'Pemeriksaan Kesehatan Dasar','Pasien Umum','Pemeriksaan dasar untuk mengetahui kondisi kesehatan pasien.','Rp40.000','08.00 - 21.00','kesehatan-dasar.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(15,'Pemeriksaan Gula Darah','Laboratorium','Pemeriksaan kadar gula darah melalui layanan laboratorium.','Rp25.000','08.00 - 21.00','gula-darah.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(16,'Pemeriksaan Kolesterol','Laboratorium','Pemeriksaan kadar kolesterol dalam darah.','Rp35.000','08.00 - 21.00','kolesterol.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(17,'Pemeriksaan Asam Urat','Laboratorium','Pemeriksaan kadar asam urat dalam darah.','Rp30.000','08.00 - 21.00','asam-urat.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(18,'Pemeriksaan Gigi','Poli Gigi','Pemeriksaan kondisi kesehatan gigi dan mulut pasien.','Rp50.000','08.00 - 12.00','pemeriksaan-gigi.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(19,'Konsultasi Gigi','Poli Gigi','Konsultasi mengenai keluhan dan perawatan kesehatan gigi.','Rp50.000','08.00 - 12.00','konsultasi-gigi.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08'),
(20,'Perawatan Gigi','Poli Gigi','Pelayanan perawatan gigi sesuai kebutuhan pasien.','Rp75.000','08.00 - 12.00','perawatan-gigi.jpg','Aktif','2026-10-12 10:45:08','2026-10-12 10:45:08');

/*Table structure for table `profile_kliniks` */

DROP TABLE IF EXISTS `profile_kliniks`;

CREATE TABLE `profile_kliniks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul_profil` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_profil` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_tentang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_tentang` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_visi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_misi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_umum` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_umum` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_laboratorium` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_laboratorium` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul_gigi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_gigi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `profile_kliniks` */

insert  into `profile_kliniks`(`id`,`judul_profil`,`deskripsi_profil`,`judul_tentang`,`deskripsi_tentang`,`judul_visi`,`isi_visi`,`judul_misi`,`isi_misi`,`judul_layanan`,`judul_umum`,`deskripsi_umum`,`judul_laboratorium`,`deskripsi_laboratorium`,`judul_gigi`,`deskripsi_gigi`,`created_at`,`updated_at`) values 
(1,'Profil Klinik','Mengenal lebih dekat Klinik Bhakti Sehat Persada','Tentang Klinik Kami','Mengenal layanan dan komitmen kami dalam memberikan informasi kesehatan.','Visi','Menjadi penyedia informasi pelayanan kesehatan yang mudah diakses, informatif, dan membantu masyarakat mengenal berbagai layanan kesehatan yang tersedia.','Misi','Menyediakan informasi pelayanan kesehatan secara jelas, menyajikan informasi harga dan jam pelayanan, serta memudahkan pengunjung menemukan layanan yang sesuai dengan kebutuhannya.','Layanan Kami','Pasien Umum','Informasi pemeriksaan kesehatan umum dan konsultasi untuk membantu mengetahui kondisi kesehatan.','Laboratorium','Informasi layanan pemeriksaan laboratorium untuk mendukung pemeriksaan kesehatan.','Poli Gigi','Informasi pemeriksaan dan perawatan kesehatan gigi serta mulut.','2026-12-06 09:28:12','2026-12-06 09:28:12');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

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

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('aaK1DFifghEGxIrzGOIcaq0odjXeuWLvz4Kv3Lvw',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJTZGh5OFZiOFBpcTY4V0JxY29yVHlnMlR6YmJ0ZDBKYVhKQ1RSZk9KIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvcGVsYXlhbmFuIiwicm91dGUiOiJhZG1pbi5wZWxheWFuYW4uaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJhZG1pbl9pZCI6MSwiYWRtaW5fdXNlcm5hbWUiOiJhZG1pbiJ9',1796549706),
('abHvR2mZDSMjU5gFtX6kZMwbB0781Td8DcSm1ok0',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWMUlkemI1d3ltVjJmeEJOY0c5NVlCeVFKblk3Rk5CZmZjZHNuT0ZCIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluXC9wZWxheWFuYW4iLCJyb3V0ZSI6ImFkbWluLnBlbGF5YW5hbi5pbmRleCJ9LCJhZG1pbl9pZCI6MSwiYWRtaW5fdXNlcm5hbWUiOiJhZG1pbiJ9',1796562758),
('CNCxh93kCJWfjSUH6MJLPYCFHaBj2GevDvmwthWE',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIzVVpXYWNJSHN0b3BnZUdNTVlMeWR3NFdqaWhYUU5hSXBFcGRqb1FpIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796564506),
('FkJ4DhuPZDVxxN5s2F8c2EDKhcpC13tzpAvEpcKG',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJoWjJBaFdOcElaZkhQU1JKNHBFVkVmU0NwTlRJcDJpa1JWdnZJckRYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9wZWxheWFuYW4iLCJyb3V0ZSI6InBlbGF5YW5hbi5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1796561280),
('h1ylqg2wLe9KvD6sPrFWagx0HpgVHpC5D26gxWmM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIzVGY1MjQ0VmQ2aE5xbkZldDROeEpiQ2JxaEtjcm9JZVRHYzZzbDZ6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvcGVsYXlhbmFuXC8yMVwvZWRpdCIsInJvdXRlIjoiYWRtaW4ucGVsYXlhbmFuLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJhZG1pbl9pZCI6MSwiYWRtaW5fdXNlcm5hbWUiOiJhZG1pbiJ9',1796562370),
('JU4Y1EojLqunx5vW794VKkjj5iTaGJGgn02oli9Y',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ2UVFrZVpudllVeWYzeGVsWlNPaHkwWGpjMndkRGtDQmZqZFF2a3hiIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796550795),
('jw4tipzNbPzF2G2DBM0xktlomukdQqMZDFaJJMKg',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1S21NSFdEY0lJTjlvcjFTMFlXdXV1dFVibjNuUFc2bTRDdzIwdkcxIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796563300),
('mCmVSKM6G5aLmPSxTsSOkxwDFR78cT56RQSpSL6k',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ1MEVtVG5aY2tiQk9KUW9WQ3NObnFsVTFMV2tQZDhkQWZGTVcyVG0xIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hYm91dCIsInJvdXRlIjoiYWJvdXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796555098),
('Mx46dAdka9NERGOKKioT401wKA8TSa7PHtYqdwcV',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJHeHhWclRhMWxvQ0xGZEQ1dk0zbXVDVVN6UjQ1eWFWOEdGTzROTXFjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796538895),
('Nc9yB829kbf7Wk59mX4ALjoR2r9jK01p0rMuuFC5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJpZWVWUlNyaXk3dmZjVHFjQWFZZjRaYmpNUmpYdk1FOHRGV1ZOa1JhIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluXC9wZWxheWFuYW5cLzIxXC9lZGl0Iiwicm91dGUiOiJhZG1pbi5wZWxheWFuYW4uZWRpdCJ9LCJhZG1pbl9pZCI6MSwiYWRtaW5fdXNlcm5hbWUiOiJhZG1pbiJ9',1796562466),
('O3b7aq9T3VCgeX3ARIGutIgbuEip9cH2CUnwlLqn',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI3bGJPdENZNjJIVEs3WWJuY2p3UEhjb2RXaFEwQWRvTWFSR2hMSVgwIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796564423),
('ouWW9XHg8rJUTlE8TCs9T0rixomMGm3lp2ysI3N0',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJieUo3T05uY2JOckZwUThJR2xuUUdSbzcwSDVQS1NlNzZuVnJ3OVdrIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluXC9wZWxheWFuYW5cL2NldGFrXC9wZGYiLCJyb3V0ZSI6ImFkbWluLnBlbGF5YW5hbi5wZGYifSwiYWRtaW5faWQiOjEsImFkbWluX3VzZXJuYW1lIjoiYWRtaW4ifQ==',1796554103),
('Pr8drCe3rRhSGgGAHOBcfQcEfSrURDhMQv9P20S8',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ4Z0t0UDJUR1dEQ3JWRGxkMDIwTEZaaTNPbmV1cXJNaHRiZExrZnVFIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796553405),
('RBWXMbwRM9kIugsahg20L7O6w6CRFjduSfLx6Y5N',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJHb0RWTDgwalJBVHd4WllLcVF1VHBqVzV2dVhJZ3c3QXVZUzV2S3JkIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluXC9wZWxheWFuYW5cL2NldGFrXC9wZGYiLCJyb3V0ZSI6ImFkbWluLnBlbGF5YW5hbi5wZGYifSwiYWRtaW5faWQiOjEsImFkbWluX3VzZXJuYW1lIjoiYWRtaW4ifQ==',1796553113),
('rTTreStaZMRmjbbRXPvLAzqYwB59xbWsc2CFIGmZ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5V0h3SXVqSlFMREZZaG9wMkRGQzhSOHpkMHhuNWtsRmJOeHBFRFVRIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796554501),
('T6lWz7gmkr5qFtKqyfMpo32ubNYV0J2XR0kRFCSh',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ0S1JheUZHT0Npa1JPaFpTZ2pQekxhdkxzcVI0UENkRjBDV083YkNLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9wZWxheWFuYW4iLCJyb3V0ZSI6InBlbGF5YW5hbi5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1796555104),
('TSvjRd5kablFRqcRMduxxvskICJRO0IwUfmjbEoT',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJvaEczUGR1aVZmRExoZGJ1NVVjNHlaaDZ6Y1Z4enpYdUNsVm5nc1BwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9wZWxheWFuYW4iLCJyb3V0ZSI6InBlbGF5YW5hbi5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1796555097),
('V9Qu0TiirVgymsLGm1k7vCtHoEu1OMFFQkPWu62b',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJiNmlMR3FNMUpEbGhsczl1M3hPQ1A5bXBWaUZzQTg4dmVPcWE0QzU0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796561838),
('xHE3eXhgymUudo1dbDgX86nRqU46JY0sS2opdWgv',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5emRWaFNkd0tRM2JPT0FkQ3BiOFlUNGdJRGFkWnFIcnRsbDJweDF2IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL3BlbGF5YW5hbiIsInJvdXRlIjoicGVsYXlhbmFuLmluZGV4In0sImFkbWluX2lkIjoxLCJhZG1pbl91c2VybmFtZSI6ImFkbWluIn0=',1796554835),
('YxFzbDPMxof4jliwFVGAnGMY8GUS85P6gICTKtn4',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ0UkxmWU96QnRmejRkdFRkaXcwRmlXVVBLbnRsMGJsM2M1OUVXSFlyIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796562442),
('yziiD0rmNVTG3DncaiWXOGfdZcZjYAfajSHBqegb',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJraVQxNXNIczdOUU5MR0lUTjlqem5TVDU0SktTRFVzWFExMzFiaUhyIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796562488);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
