-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: machtin_qa_demo_utf8_1217
-- ------------------------------------------------------
-- Server version	8.4.7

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
-- Table structure for table `article_videos`
--

DROP TABLE IF EXISTS `article_videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `article_videos` (
  `post_id` int unsigned NOT NULL,
  `video_id` int unsigned NOT NULL,
  PRIMARY KEY (`post_id`,`video_id`),
  KEY `video_id` (`video_id`),
  CONSTRAINT `article_videos_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `article_videos_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article_videos`
--

LOCK TABLES `article_videos` WRITE;
/*!40000 ALTER TABLE `article_videos` DISABLE KEYS */;
/*!40000 ALTER TABLE `article_videos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit`
--

DROP TABLE IF EXISTS `audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `message` varchar(250) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `audit_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit`
--

LOCK TABLES `audit` WRITE;
/*!40000 ALTER TABLE `audit` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(130) NOT NULL,
  `image_id` int unsigned NOT NULL,
  `url` varchar(600) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `image_id` (`image_id`),
  CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`image_id`) REFERENCES `media` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(90) NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `show_in_menu` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Công nghệ',NULL,1),(2,'Đời sống',NULL,1),(3,'Học tập',NULL,1),(4,'Kỹ năng số',1,1),(5,'Sống xanh',2,1),(6,'Phương pháp học',3,1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `body` varchar(1500) NOT NULL,
  `status` enum('pending','visible','hidden') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`),
  CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES (1,15,7,NULL,'Bài viết rất thiết thực. Mình vừa bật xác thực hai lớp cho tất cả tài khoản sau khi đọc xong.','visible','2026-12-17 15:34:05'),(2,15,8,1,'Bạn dùng ứng dụng tạo mã hay nhận mã qua tin nhắn vậy?','visible','2026-12-17 15:51:05'),(3,15,7,2,'Mình dùng ứng dụng tạo mã, không cần sóng điện thoại nên tiện khi đi xa.','visible','2026-12-17 16:08:05'),(4,15,5,3,'Cảm ơn hai bạn. Nhớ lưu mã khôi phục ra giấy hoặc trình quản lý mật khẩu nhé, phòng khi đổi điện thoại.','visible','2026-12-17 16:25:05'),(5,15,4,1,'Phần “dừng lại trước mỗi đường link” rất đúng. Nhóm lớp mình từng bị một tài khoản lạ gửi link giả.','visible','2026-12-17 16:42:05'),(6,25,8,NULL,'Năm ngoái trường mình có buổi giao lưu với sinh viên quốc tế, đến giờ mình vẫn nhớ cảm giác lần đầu nói tiếng Anh trước đông người.','visible','2026-12-15 21:35:05'),(7,25,7,6,'Đồng ý! Phần phản tư sau hoạt động là thứ nhiều trường hay bỏ qua.','visible','2026-12-15 21:52:05'),(8,25,3,7,'Đúng vậy, chỉ cần 10 phút viết lại điều học được là học sinh nhớ lâu hơn nhiều.','visible','2026-12-15 22:09:05'),(9,20,4,NULL,'Đi làm bằng xe đạp mùa mưa đúng là cần phanh sớm. Mình từng trượt bánh trên vạch sơn rồi.','visible','2026-12-17 05:26:05'),(10,20,8,9,'Áo mưa bộ đúng là gọn hơn hẳn áo choàng, không bị cuốn vào nan xe.','visible','2026-12-17 05:43:05'),(11,28,7,NULL,'Mình áp dụng Pomodoro khi ôn thi cuối kỳ, hiệu quả hơn hẳn so với ngồi lì cả buổi.','visible','2026-12-14 13:00:05'),(12,28,4,11,'Bạn để điện thoại ở đâu trong lúc học? Mình vẫn hay bị phân tâm.','visible','2026-12-14 13:17:05'),(13,28,7,12,'Mình để ở phòng khác, chỉ cầm lên trong 5 phút nghỉ thôi.','visible','2026-12-14 13:34:05'),(14,13,8,NULL,'Trường mình mới có vài bộ kính VR, mong thầy cô đọc được bài này để tổ chức buổi thử.','visible','2026-12-17 18:00:05');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` varchar(2000) NOT NULL,
  `reply` varchar(2000) DEFAULT NULL,
  `receipt` char(64) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt` (`receipt`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `daily_views`
--

DROP TABLE IF EXISTS `daily_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daily_views` (
  `day` date NOT NULL,
  `post_id` int unsigned NOT NULL,
  `total` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`day`,`post_id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `daily_views_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `daily_views`
--

LOCK TABLES `daily_views` WRITE;
/*!40000 ALTER TABLE `daily_views` DISABLE KEYS */;
INSERT INTO `daily_views` VALUES ('2026-12-12',30,473),('2026-12-13',29,527),('2026-12-13',30,260),('2026-12-14',28,1071),('2026-12-14',29,289),('2026-12-14',30,143),('2026-12-15',25,1418),('2026-12-15',26,446),('2026-12-15',27,644),('2026-12-15',28,589),('2026-12-15',29,159),('2026-12-15',30,78),('2026-12-16',21,873),('2026-12-16',22,567),('2026-12-16',23,774),('2026-12-16',24,396),('2026-12-16',25,779),('2026-12-16',26,245),('2026-12-16',27,354),('2026-12-16',28,324),('2026-12-16',29,88),('2026-12-16',30,43),('2026-12-17',13,640),('2026-12-17',14,1380),('2026-12-17',15,4210),('2026-12-17',16,920),('2026-12-17',17,760),('2026-12-17',18,1110),('2026-12-17',19,530),('2026-12-17',20,2870),('2026-12-17',21,1067),('2026-12-17',22,693),('2026-12-17',23,946),('2026-12-17',24,484),('2026-12-17',25,953),('2026-12-17',26,299),('2026-12-17',27,432),('2026-12-17',28,396),('2026-12-17',29,107),('2026-12-17',30,53);
/*!40000 ALTER TABLE `daily_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hidden_media`
--

DROP TABLE IF EXISTS `hidden_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hidden_media` (
  `media_id` int unsigned NOT NULL,
  PRIMARY KEY (`media_id`),
  CONSTRAINT `hidden_media_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hidden_media`
--

LOCK TABLES `hidden_media` WRITE;
/*!40000 ALTER TABLE `hidden_media` DISABLE KEYS */;
/*!40000 ALTER TABLE `hidden_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) NOT NULL,
  `title` varchar(160) NOT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `credit` varchar(250) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `path` (`path`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `media_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'assets/photos/cong-nghe/31288874.webp','Tín hiệu đường sắt giúp điều phối chuyến tàu ra sao?',1,'Pexels · pexels-9-1-2150717302-31288874.jpg','2026-12-17 18:00:04'),(2,'assets/photos/cong-nghe/34054468.webp','Ảnh minh họa 34054468',1,'Pexels · pexels-bulat843-1243575272-34054468.jpg','2026-12-17 18:00:04'),(3,'assets/photos/cong-nghe/40645002.webp','Ảnh minh họa 40645002',1,'Pexels · pexels-bulat843-1243575272-40645002.jpg','2026-12-17 18:00:04'),(4,'assets/photos/cong-nghe/39994679.webp','Ảnh minh họa 39994679',1,'Pexels · pexels-caleboquendo-39994679.jpg','2026-12-17 18:00:04'),(5,'assets/photos/cong-nghe/4389462.webp','Thiết kế buổi trải nghiệm thực tế ảo đầu tiên',1,'Pexels · pexels-darlene-alderson-4389462.jpg','2026-12-17 18:00:04'),(6,'assets/photos/cong-nghe/1181320.webp','Lập bảng theo dõi khi xử lý sự cố hệ thống',1,'Pexels · pexels-divinetechygirl-1181320.jpg','2026-12-17 18:00:04'),(7,'assets/photos/cong-nghe/5530437.webp','Ảnh minh họa 5530437',1,'Pexels · pexels-dothanhyb-5530437.jpg','2026-12-17 18:00:04'),(8,'assets/photos/cong-nghe/5530484.webp','Ảnh minh họa 5530484',1,'Pexels · pexels-dothanhyb-5530484.jpg','2026-12-17 18:00:04'),(9,'assets/photos/cong-nghe/17204905.webp','Ảnh minh họa 17204905',1,'Pexels · pexels-ebrubodyy-17204905.jpg','2026-12-17 18:00:04'),(10,'assets/photos/cong-nghe/7241421.webp','Ảnh minh họa 7241421',1,'Pexels · pexels-eren-li-7241421.jpg','2026-12-17 18:00:04'),(11,'assets/photos/cong-nghe/26804169.webp','Ảnh minh họa 26804169',1,'Pexels · pexels-gezerasph-26804169.jpg','2026-12-17 18:00:04'),(12,'assets/photos/cong-nghe/41070990.webp','Ảnh minh họa 41070990',1,'Pexels · pexels-hert-41070990.jpg','2026-12-17 18:00:04'),(13,'assets/photos/cong-nghe/35579528.webp','Ảnh minh họa 35579528',1,'Pexels · pexels-kenny-foo-211952810-35579528.jpg','2026-12-17 18:00:04'),(14,'assets/photos/cong-nghe/16385067.webp','Ảnh minh họa 16385067',1,'Pexels · pexels-mediahooch-16385067.jpg','2026-12-17 18:00:04'),(15,'assets/photos/cong-nghe/17217568.webp','Ảnh minh họa 17217568',1,'Pexels · pexels-mladenscekic-17217568.jpg','2026-12-17 18:00:04'),(16,'assets/photos/cong-nghe/18444674.webp','Ảnh minh họa 18444674',1,'Pexels · pexels-mutecevvil-18444674.jpg','2026-12-17 18:00:04'),(17,'assets/photos/cong-nghe/6424583.webp','Đọc mã nguồn theo luồng yêu cầu thay vì từng tệp',1,'Pexels · pexels-nemuel-6424583.jpg','2026-12-17 18:00:04'),(18,'assets/photos/cong-nghe/8439002.webp','Ảnh minh họa 8439002',1,'Pexels · pexels-pavel-danilyuk-8439002.jpg','2026-12-17 18:00:04'),(19,'assets/photos/cong-nghe/9783813.webp','Ảnh minh họa 9783813',1,'Pexels · pexels-ron-lach-9783813.jpg','2026-12-17 18:00:04'),(20,'assets/photos/cong-nghe/7562429.webp','Ảnh minh họa 7562429',1,'Pexels · pexels-shvets-production-7562429.jpg','2026-12-17 18:00:04'),(21,'assets/photos/cong-nghe/14614016.webp','Ảnh minh họa 14614016',1,'Pexels · pexels-trinh-tr-n-191284110-14614016.jpg','2026-12-17 18:00:04'),(22,'assets/photos/cong-nghe/17436323.webp','Ảnh minh họa 17436323',1,'Pexels · pexels-umudicreative-17436323.jpg','2026-12-17 18:00:04'),(23,'assets/photos/cong-nghe/40137556.webp','Ảnh minh họa 40137556',1,'Pexels · pexels-vikeshzen-40137556.jpg','2026-12-17 18:00:04'),(24,'assets/photos/cong-nghe/18977344.webp','Ảnh minh họa 18977344',1,'Pexels · pexels-vladimirsrajber-18977344.jpg','2026-12-17 18:00:04'),(25,'assets/photos/doi-song/21050390.webp','Ảnh minh họa 21050390',2,'Pexels · pexels-anastasia-nagibina-1116204043-21050390.jpg','2026-12-17 18:00:04'),(26,'assets/photos/doi-song/17881677.webp','Ảnh minh họa 17881677',2,'Pexels · pexels-bamboo-ave-677926128-17881677.jpg','2026-12-17 18:00:04'),(27,'assets/photos/doi-song/23956964.webp','Ảnh minh họa 23956964',2,'Pexels · pexels-capricorn-sound-1009851955-23956964.jpg','2026-12-17 18:00:04'),(28,'assets/photos/doi-song/37047563.webp','Ảnh minh họa 37047563',2,'Pexels · pexels-chipi1189-37047563.jpg','2026-12-17 18:00:04'),(29,'assets/photos/doi-song/11387331.webp','Ảnh minh họa 11387331',2,'Pexels · pexels-d-ng-thanh-tu-2922122-11387331.jpg','2026-12-17 18:00:04'),(30,'assets/photos/doi-song/16356096.webp','Ảnh minh họa 16356096',2,'Pexels · pexels-deniss-bojanini-174298580-16356096.jpg','2026-12-17 18:00:04'),(31,'assets/photos/doi-song/23947613.webp','Chuẩn bị một buổi ăn ngoài trời ít đồ dùng một lần',2,'Pexels · pexels-esma-atak-46104031-23947613.jpg','2026-12-17 18:00:04'),(32,'assets/photos/doi-song/34904933.webp','Ảnh minh họa 34904933',2,'Pexels · pexels-esra-betul-yatkaya-2155166568-34904933.jpg','2026-12-17 18:00:04'),(33,'assets/photos/doi-song/14139547.webp','Ảnh minh họa 14139547',2,'Pexels · pexels-george-zografidis-1705219-14139547.jpg','2026-12-17 18:00:04'),(34,'assets/photos/doi-song/7669135.webp','Lên kế hoạch cho một buổi đi bộ cùng gia đình',2,'Pexels · pexels-kampus-7669135.jpg','2026-12-17 18:00:04'),(35,'assets/photos/doi-song/8107203.webp','Ảnh minh họa 8107203',2,'Pexels · pexels-mart-production-8107203.jpg','2026-12-17 18:00:04'),(36,'assets/photos/doi-song/19416901.webp','Ảnh minh họa 19416901',2,'Pexels · pexels-masoodaslami-19416901.jpg','2026-12-17 18:00:04'),(37,'assets/photos/doi-song/39339525.webp','Ảnh minh họa 39339525',2,'Pexels · pexels-matthewjackson-39339525.jpg','2026-12-17 18:00:04'),(38,'assets/photos/doi-song/8455748.webp','Ảnh minh họa 8455748',2,'Pexels · pexels-mikhail-nilov-8455748.jpg','2026-12-17 18:00:04'),(39,'assets/photos/doi-song/15950018.webp','Ảnh minh họa 15950018',2,'Pexels · pexels-sami-aksu-48867324-15950018.jpg','2026-12-17 18:00:04'),(40,'assets/photos/doi-song/7262479.webp','Ảnh minh họa 7262479',2,'Pexels · pexels-sarah-chai-7262479.jpg','2026-12-17 18:00:04'),(41,'assets/photos/doi-song/13923179.webp','Ảnh minh họa 13923179',2,'Pexels · pexels-sergk1-13923179.jpg','2026-12-17 18:00:04'),(42,'assets/photos/doi-song/8972513.webp','Chuẩn bị bữa trưa mang theo trong ngày bận',2,'Pexels · pexels-shvets-production-8972513.jpg','2026-12-17 18:00:04'),(43,'assets/photos/doi-song/18558669.webp','Ảnh minh họa 18558669',2,'Pexels · pexels-stephen-leonardi-587681991-18558669.jpg','2026-12-17 18:00:04'),(44,'assets/photos/doi-song/15206180.webp','Ảnh minh họa 15206180',2,'Pexels · pexels-svitch-bike-423973945-15206180.jpg','2026-12-17 18:00:04'),(45,'assets/photos/doi-song/6599687.webp','Ảnh minh họa 6599687',2,'Pexels · pexels-thirdman-6599687.jpg','2026-12-17 18:00:04'),(46,'assets/photos/doi-song/19411382.webp','Đạp xe đi làm: bắt đầu từ một tuyến đường quen',2,'Pexels · pexels-truckrun-19411382.jpg','2026-12-17 18:00:04'),(47,'assets/photos/doi-song/16196781.webp','Ảnh minh họa 16196781',2,'Pexels · pexels-turk-longboard-498246435-16196781.jpg','2026-12-17 18:00:04'),(48,'assets/photos/doi-song/19560830.webp','Ảnh minh họa 19560830',2,'Pexels · pexels-vikaemerson-19560830.jpg','2026-12-17 18:00:04'),(49,'assets/photos/doi-song/5367451.webp','Ảnh minh họa 5367451',2,'Pexels · pexels-vlad-fonsark-2175898-5367451.jpg','2026-12-17 18:00:04'),(50,'assets/photos/doi-song/19419006.webp','Ảnh minh họa 19419006',2,'Pexels · pexels-zeynep-yilmaz-327514331-19419006.jpg','2026-12-17 18:00:04'),(51,'assets/photos/hoc-tap/5553065.webp','Ảnh minh họa 5553065',3,'Pexels · pexels-armin-rimoldi-5553065.jpg','2026-12-17 18:00:04'),(52,'assets/photos/hoc-tap/34623880.webp','Ảnh minh họa 34623880',3,'Pexels · pexels-caleboquendo-34623880.jpg','2026-12-17 18:00:04'),(53,'assets/photos/hoc-tap/31039028.webp','Ảnh minh họa 31039028',3,'Pexels · pexels-davegarcia-31039028.jpg','2026-12-17 18:00:04'),(54,'assets/photos/hoc-tap/16420457.webp','Chia vai để một buổi học nhóm có kết quả',3,'Pexels · pexels-delot-16420457.jpg','2026-12-17 18:00:04'),(55,'assets/photos/hoc-tap/37456293.webp','Ảnh minh họa 37456293',3,'Pexels · pexels-gabriel-joe-amuzu-842963358-37456293.jpg','2026-12-17 18:00:04'),(56,'assets/photos/hoc-tap/7972541.webp','Ảnh minh họa 7972541',3,'Pexels · pexels-george-pak-7972541.jpg','2026-12-17 18:00:04'),(57,'assets/photos/hoc-tap/37368295.webp','Ảnh minh họa 37368295',3,'Pexels · pexels-himanuuu-37368295.jpg','2026-12-17 18:00:04'),(58,'assets/photos/hoc-tap/33852210.webp','Ảnh minh họa 33852210',3,'Pexels · pexels-hson-33852210.jpg','2026-12-17 18:00:04'),(59,'assets/photos/hoc-tap/37444749.webp','Ảnh minh họa 37444749',3,'Pexels · pexels-joaquinrr-37444749.jpg','2026-12-17 18:00:04'),(60,'assets/photos/hoc-tap/37827709.webp','Ảnh minh họa 37827709',3,'Pexels · pexels-mica-bassa-2157036390-37827709.jpg','2026-12-17 18:00:04'),(61,'assets/photos/hoc-tap/34526421.webp','Ảnh minh họa 34526421',3,'Pexels · pexels-mickael-ange-konan-2156070331-34526421.jpg','2026-12-17 18:00:04'),(62,'assets/photos/hoc-tap/34526425.webp','Ảnh minh họa 34526425',3,'Pexels · pexels-mickael-ange-konan-2156070331-34526425.jpg','2026-12-17 18:00:04'),(63,'assets/photos/hoc-tap/159775.webp','Ảnh minh họa 159775',3,'Pexels · pexels-pixabay-159775.jpg','2026-12-17 18:00:04'),(64,'assets/photos/hoc-tap/7092455.webp','Ảnh minh họa 7092455',3,'Pexels · pexels-rdne-7092455.jpg','2026-12-17 18:00:04'),(65,'assets/photos/hoc-tap/7092515.webp','Ảnh minh họa 7092515',3,'Pexels · pexels-rdne-7092515.jpg','2026-12-17 18:00:04'),(66,'assets/photos/hoc-tap/7092531.webp','Ảnh minh họa 7092531',3,'Pexels · pexels-rdne-7092531.jpg','2026-12-17 18:00:04'),(67,'assets/photos/hoc-tap/7683827.webp','Ảnh minh họa 7683827',3,'Pexels · pexels-rdne-7683827.jpg','2026-12-17 18:00:04'),(68,'assets/photos/hoc-tap/18650478.webp','Giúp trẻ đọc hiểu bằng những câu hỏi ngắn',3,'Pexels · pexels-school-projects-749994697-18650478.jpg','2026-12-17 18:00:04'),(69,'assets/photos/hoc-tap/20746514.webp','Ảnh minh họa 20746514',3,'Pexels · pexels-skylake-20746514.jpg','2026-12-17 18:00:04'),(70,'assets/photos/hoc-tap/29242203.webp','Ảnh minh họa 29242203',3,'Pexels · pexels-this-and-no-internet-25-288559-29242203.jpg','2026-12-17 18:00:04'),(71,'assets/photos/hoc-tap/6549344.webp','Ghi chú theo câu hỏi để dễ ôn lại',3,'Pexels · pexels-tima-miroshnichenko-6549344.jpg','2026-12-17 18:00:04'),(72,'assets/photos/hoc-tap/9572477.webp','Một buổi học ở thư viện nên bắt đầu từ đâu?',3,'Pexels · pexels-tima-miroshnichenko-9572477.jpg','2026-12-17 18:00:04'),(73,'assets/photos/hoc-tap/29555738.webp','Ảnh minh họa 29555738',3,'Pexels · pexels-tuankiettd-29555738.jpg','2026-12-17 18:00:04'),(74,'assets/photos/hoc-tap/31367499.webp','Ảnh minh họa 31367499',3,'Pexels · pexels-zandatsu-31367499.jpg','2026-12-17 18:00:04'),(75,'assets/photos/hoc-tap/31367502.webp','Ảnh minh họa 31367502',3,'Pexels · pexels-zandatsu-31367502.jpg','2026-12-17 18:00:04'),(76,'assets/photos/hoc-tap/35545648.webp','Ảnh minh họa 35545648',3,'Pexels · pexels-zandatsu-35545648.jpg','2026-12-17 18:00:04');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_readers`
--

DROP TABLE IF EXISTS `post_readers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_readers` (
  `post_id` int unsigned NOT NULL,
  `viewer` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `seen_at` datetime NOT NULL,
  PRIMARY KEY (`post_id`,`viewer`),
  KEY `ix_post_reader_seen` (`seen_at`),
  CONSTRAINT `post_readers_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_readers`
--

LOCK TABLES `post_readers` WRITE;
/*!40000 ALTER TABLE `post_readers` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_readers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_tags`
--

DROP TABLE IF EXISTS `post_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_tags` (
  `post_id` int unsigned NOT NULL,
  `tag_id` int unsigned NOT NULL,
  PRIMARY KEY (`post_id`,`tag_id`),
  KEY `tag_id` (`tag_id`),
  CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`),
  CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_tags`
--

LOCK TABLES `post_tags` WRITE;
/*!40000 ALTER TABLE `post_tags` DISABLE KEYS */;
INSERT INTO `post_tags` VALUES (16,1),(19,1),(24,1),(2,2),(5,2),(7,2),(10,2),(15,2),(18,2),(23,2),(24,2),(25,2),(26,2),(28,2),(29,2),(1,3),(4,3),(8,3),(11,3),(21,3),(22,3),(3,4),(6,4),(9,4),(12,4),(13,4),(17,4),(27,4),(30,4),(13,5),(14,6),(20,6),(22,6),(14,7),(16,7),(17,7),(15,8),(19,8),(18,9),(25,9),(26,9),(27,9),(29,9),(30,9),(20,10),(21,10),(23,10);
/*!40000 ALTER TABLE `post_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_id` int unsigned NOT NULL,
  `category_id` int unsigned NOT NULL,
  `cover_id` int unsigned DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `summary` varchar(400) NOT NULL,
  `body` mediumtext NOT NULL,
  `status` enum('draft','pending','published','scheduled','trash') NOT NULL DEFAULT 'draft',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `sample` tinyint(1) NOT NULL DEFAULT '0',
  `publish_at` datetime DEFAULT NULL,
  `views` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `status` (`status`,`publish_at`),
  KEY `category_id` (`category_id`),
  KEY `cover_id` (`cover_id`),
  KEY `ix_post_popular` (`status`,`views` DESC,`publish_at` DESC,`id` DESC),
  KEY `ix_author_published` (`author_id`,`status`,`publish_at` DESC,`id` DESC),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`),
  CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `posts_ibfk_3` FOREIGN KEY (`cover_id`) REFERENCES `media` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,3,2,46,'Đạp xe đi làm: bắt đầu từ một tuyến đường quen','dp-xe-di-l-am-bt-du-t-mt-tuyn-dng-quen-bd2f1c9d','Từ việc chọn tuyến đến chuẩn bị xe, vài bước nhỏ giúp chuyến đi đầu tiên gọn gàng và dễ duy trì.','<p>Chọn một tuyến ngắn mà bạn đã quen, ưu tiên đường có làn xe đạp hoặc nút giao đơn giản. Thử tuyến ngoài giờ cao điểm để biết những đoạn phải giảm tốc hoặc xuống dắt xe.</p><h2>Điểm cần chuẩn bị</h2><p>Trước khi đi, kiểm tra lốp, phanh và đèn. Chuẩn bị sẵn một nơi khóa xe ở điểm đến. Nếu chưa thể đi cả tuần, hãy thử một hoặc hai buổi trước rồi điều chỉnh theo lịch làm việc.</p><p><img src=\"assets/photos/doi-song/14139547.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',1,1,'2026-12-17 15:40:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(2,3,1,1,'Tín hiệu đường sắt giúp điều phối chuyến tàu ra sao?','t-in-hiu-dng-st-gi-up-diu-phi-chuyn-t-au-ra-sao-8309677b','Nhìn vào hệ thống tín hiệu để hiểu cách nhân viên vận hành theo dõi khoảng cách và luồng di chuyển.','<p>Một tuyến đường sắt cần biết đoạn nào đang có phương tiện và đoạn nào có thể dành cho chuyến tiếp theo. Tín hiệu là một phần của quy trình chia sẻ thông tin đó giữa hạ tầng và buồng lái.</p><h2>Điểm cần chuẩn bị</h2><p>Thiết bị trên ảnh chỉ minh họa cho môi trường đường sắt. Mỗi mạng lưới có cách tổ chức khác nhau; tài liệu vận hành của đơn vị quản lý mới là căn cứ để xác định loại tín hiệu cụ thể.</p><p><img src=\"assets/photos/cong-nghe/35579528.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',1,1,'2026-12-17 13:20:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(3,3,3,72,'Một buổi học ở thư viện nên bắt đầu từ đâu?','mt-bui-hc-th-vin-n-en-bt-du-t-d-au-885b6a5c','Đặt mục tiêu cụ thể, tìm đúng tài liệu và dành vài phút cuối để ghi lại điều đã hiểu.','<p>Trước khi đến thư viện, viết ra một câu hỏi hoặc phần bài bạn muốn hoàn thành. Chuẩn bị từ khóa và ghi lại nơi tìm tài liệu, nhất là khi phải quay lại kiểm tra một trích dẫn.</p><h2>Điểm cần chuẩn bị</h2><p>Chia buổi học thành một khoảng đọc và một khoảng ghi chú. Kết thúc bằng việc tự giải thích một ý chính bằng lời của mình, sau đó đánh dấu phần còn chưa rõ.</p><p><img src=\"assets/photos/hoc-tap/6549344.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',1,1,'2026-12-17 11:00:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(4,3,2,42,'Chuẩn bị bữa trưa mang theo trong ngày bận','chun-b-ba-tra-mang-theo-trong-ng-ay-bn-b038c485','Một danh sách nguyên liệu ngắn giúp việc chuẩn bị và đóng gói bữa trưa nhẹ nhàng hơn.','<p>Bắt đầu với các món có thể tận dụng chung nguyên liệu, chẳng hạn một loại rau cho hai bữa. Rửa và sơ chế từng nhóm riêng, sắp hộp theo thứ tự sử dụng.</p><h2>Điểm cần chuẩn bị</h2><p>Chọn hộp dễ vệ sinh và đóng kín. Lên kế hoạch giữ mát nếu chưa dùng ngay, và ghi ngày chuẩn bị để dễ kiểm tra đồ còn trong tủ.</p><p><img src=\"assets/photos/doi-song/7262479.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-17 08:40:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(5,3,1,17,'Đọc mã nguồn theo luồng yêu cầu thay vì từng tệp','dc-m-a-ngun-theo-lung-y-eu-cu-thay-v-i-tng-tp-3732ca4a','Lần từ thao tác trên giao diện đến nơi ghi dữ liệu để hiểu cấu trúc của một ứng dụng nhỏ.','<p>Chọn một thao tác cụ thể như lưu bài viết. Tìm biểu mẫu gửi đi, bộ xử lý nhận dữ liệu, câu truy vấn thay đổi bản ghi và địa chỉ trang được mở sau đó.</p><h2>Điểm cần chuẩn bị</h2><p>Ghi lại kiểu dữ liệu và quy tắc kiểm tra ở mỗi bước. Sau khi hiểu luồng thành công, thử một trường hợp nhập sai để quan sát hệ thống báo lỗi ở đâu.</p><p><img src=\"assets/photos/cong-nghe/5530437.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-17 06:20:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(6,3,3,54,'Chia vai để một buổi học nhóm có kết quả','chia-vai-d-mt-bui-hc-nh-om-c-o-kt-qu-49fb37b3','Thống nhất câu hỏi, cách chia việc và sản phẩm nhỏ cần hoàn thành trước khi ra về.','<p>Bắt đầu bằng một mục tiêu mà cả nhóm có thể kiểm tra, như giải thích một chương hoặc hoàn thành bản nháp sơ đồ. Chọn một người ghi câu hỏi còn vướng.</p><h2>Điểm cần chuẩn bị</h2><p>Thay phiên trình bày và phản biện, tránh để một người làm toàn bộ. Hẹn thời điểm cập nhật sau buổi họp và chia sẻ bản ghi trong một nơi mọi thành viên đều truy cập được.</p><p><img src=\"assets/photos/hoc-tap/7972541.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-17 04:00:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(7,3,1,5,'Thiết kế buổi trải nghiệm thực tế ảo đầu tiên','thit-k-bui-tri-nghim-thc-t-o-du-ti-en-77146f63','Chuẩn bị khu vực trải nghiệm, thời lượng và hướng dẫn trước khi đưa thiết bị cho người mới.','<p>Kiểm tra dây kết nối và dọn vùng di chuyển trước khi đeo kính. Giới thiệu cách thoát khỏi ứng dụng và thống nhất tín hiệu yêu cầu dừng.</p><h2>Điểm cần chuẩn bị</h2><p>Để buổi đầu ngắn và chọn nội dung chuyển động chậm. Dành thời gian sau khi tháo kính để người dùng góp ý về thao tác hoặc mức dễ chịu.</p><p><img src=\"assets/photos/cong-nghe/7562429.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-17 01:40:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(8,3,2,34,'Lên kế hoạch cho một buổi đi bộ cùng gia đình','l-en-k-hoch-cho-mt-bui-di-b-c-ung-gia-d-inh-07c8a4b7','Một tuyến ngắn và vài điểm nghỉ giúp mọi thành viên có thể cùng tham gia.','<p>Chọn đường bằng phẳng, có chỗ nghỉ và phù hợp với người đi chậm nhất. Kiểm tra đường về và mang đủ nước cho khoảng thời gian dự kiến.</p><h2>Điểm cần chuẩn bị</h2><p>Để chuyến đi có nhịp riêng, có thể chọn vài điểm quan sát thay vì đặt mục tiêu quãng đường. Điều chỉnh kế hoạch nếu thời tiết hoặc sức khỏe thay đổi.</p><p><img src=\"assets/photos/doi-song/23947613.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-16 23:20:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(9,3,3,71,'Ghi chú theo câu hỏi để dễ ôn lại','ghi-ch-u-theo-c-au-hi-d-d-on-li-ffb2b247','Biến phần lề của trang ghi chép thành danh sách câu hỏi tự kiểm.','<p>Trong lúc học, ghi ngắn các ví dụ và định nghĩa ở phần chính. Khi kết thúc, viết ở lề một câu hỏi có thể trả lời bằng phần nội dung tương ứng.</p><h2>Điểm cần chuẩn bị</h2><p>Khi ôn, che phần ghi chú và thử trả lời câu hỏi. Đánh dấu câu chưa trả lời được để ưu tiên trong lần học sau, thay vì đọc lại toàn bộ trang theo cùng một cách.</p><p><img src=\"assets/photos/hoc-tap/7092455.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-16 21:00:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(10,3,1,6,'Lập bảng theo dõi khi xử lý sự cố hệ thống','lp-bng-theo-d-oi-khi-x-l-y-s-c-h-thng-6a518083','Phân biệt điều đã quan sát, giả thuyết và bước xác nhận trong nhật ký kỹ thuật.','<p>Ghi thời điểm, màn hình liên quan và biểu hiện nhìn thấy. Tách dữ kiện như một thông báo lỗi khỏi suy đoán về nguyên nhân.</p><h2>Điểm cần chuẩn bị</h2><p>Chỉ thử một thay đổi tại một thời điểm và ghi lại kết quả. Nếu phải bàn giao, để người tiếp theo thấy rõ trạng thái hiện tại và bước cần kiểm tra.</p><p><img src=\"assets/photos/cong-nghe/9783813.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-16 18:40:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(11,3,2,31,'Chuẩn bị một buổi ăn ngoài trời ít đồ dùng một lần','chun-b-mt-bui-an-ngo-ai-tri-it-d-d-ung-mt-ln-687b6508','Lập danh sách đồ mang theo và phân công người chuẩn bị giúp cả nhóm dễ thu dọn sau buổi gặp.','<p>Mang hộp, cốc và khăn có thể dùng lại nếu phù hợp với chỗ tổ chức. Bố trí riêng thức ăn và đồ dùng vệ sinh để khi dọn không phải phân loại lại từ đầu.</p><h2>Điểm cần chuẩn bị</h2><p>Thống nhất nơi bỏ rác và cách mang đồ thừa về. Nếu địa điểm có nội quy riêng, hãy kiểm tra trước khi quyết định dùng bếp hoặc trải đồ trên cỏ.</p><p><img src=\"assets/photos/doi-song/7669135.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-16 16:20:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(12,3,3,68,'Giúp trẻ đọc hiểu bằng những câu hỏi ngắn','gi-up-tr-dc-hiu-bng-nhng-c-au-hi-ngn-e9d6b551','Trò chuyện về một chi tiết trong truyện giúp trẻ diễn đạt suy nghĩ bằng lời của mình.','<p>Sau một đoạn ngắn, hỏi trẻ nhân vật vừa làm gì hoặc xem trẻ đoán điều gì sẽ xảy ra. Dừng ở những câu hỏi gắn với nội dung đang đọc.</p><h2>Điểm cần chuẩn bị</h2><p>Cho trẻ thời gian suy nghĩ trước khi gợi ý. Nếu câu trả lời khác dự đoán, có thể mở lại đoạn văn để cùng tìm chi tiết làm căn cứ.</p><p><img src=\"assets/photos/hoc-tap/34526421.webp\" alt=\"Ảnh minh họa chủ đề\"></p>','published',0,1,'2026-12-16 14:00:04',0,'2026-12-17 18:00:04','2026-12-17 18:00:04'),(13,5,1,20,'Kính thực tế ảo vào lớp học: năm điều cần biết trước buổi thử đầu tiên','k-inh-thc-t-o-v-ao-lp-hc-nam-diu-cn-bit-trc-bui-th-du-ti-en-500f25eb','Thiết bị thực tế ảo mở ra những bài học khó dựng bằng sách vở, nhưng cần kế hoạch về thời lượng, vệ sinh và nội dung trước khi đưa vào lớp.','<p>Những chiếc kính thực tế ảo (VR) ngày càng nhẹ và dễ thiết lập hơn, nên nhiều trường học, trung tâm ngoại ngữ và câu lạc bộ khoa học bắt đầu tính đến chuyện đưa chúng vào giờ học. Một bài học về hệ Mặt Trời, cấu tạo tế bào hay tham quan bảo tàng có thể trở nên sinh động hơn khi người học “bước vào” không gian ba chiều thay vì chỉ nhìn hình phẳng.</p><p>Tuy vậy, kinh nghiệm từ các buổi thử nghiệm cho thấy thiết bị chỉ phát huy tác dụng khi giáo viên chuẩn bị kỹ phần nội dung lẫn phần tổ chức. Dưới đây là năm điểm nên cân nhắc.</p><h2>1. Xác định mục tiêu trước khi chọn ứng dụng</h2><p>Hãy bắt đầu từ câu hỏi: học sinh cần hiểu điều gì sau buổi học? Nếu mục tiêu là quan sát tỷ lệ, không gian hoặc chuyển động, VR là lựa chọn phù hợp. Nếu mục tiêu là ghi nhớ định nghĩa, một sơ đồ tốt có thể hiệu quả hơn.</p><h2>2. Giới hạn thời lượng đeo kính</h2><p>Mỗi lượt trải nghiệm nên ngắn, xen kẽ với thời gian tháo kính để trao đổi và ghi chép. Người mới dùng có thể thấy chóng mặt nhẹ; giáo viên nên cho phép dừng bất cứ lúc nào mà không cần giải thích.</p><p><img src=\"assets/photos/cong-nghe/14614016.webp\" alt=\"Người dùng thử kính thực tế ảo trong phòng\" loading=\"lazy\"></p><h2>3. Lên kế hoạch vệ sinh và luân phiên</h2><p>Khi nhiều người dùng chung một thiết bị, cần có miếng lót mặt thay thế được và quy trình lau sau mỗi lượt. Chia lớp thành nhóm nhỏ: một nhóm trải nghiệm, các nhóm còn lại làm phiếu quan sát hoặc thảo luận.</p><h2>4. Kiểm tra không gian an toàn</h2><ul><li>Dọn trống khu vực di chuyển, tránh góc bàn và dây điện.</li><li>Đánh dấu ranh giới trên sàn để học sinh dễ nhận biết.</li><li>Luôn có một người quan sát đứng cạnh người đang đeo kính.</li></ul><h2>5. Đánh giá sau buổi học</h2><blockquote>Công nghệ chỉ là phương tiện; điều cần đo là học sinh hiểu bài sâu hơn hay chưa.</blockquote><p>Một phiếu khảo sát ngắn về mức độ dễ hiểu, cảm giác khi sử dụng và đề xuất cải tiến sẽ giúp giáo viên quyết định có nên mở rộng hoạt động sang các lớp khác hay không.</p>','published',1,1,'2026-12-17 17:36:05',640,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(14,3,1,15,'Bản đồ dẫn đường trên ô tô tính toán lộ trình như thế nào?','bn-d-dn-dng-tr-en-o-t-o-t-inh-to-an-l-tr-inh-nh-th-n-ao-fde0c089','Từ tín hiệu định vị, dữ liệu bản đồ đến thông tin giao thông, hệ thống dẫn đường kết hợp nhiều nguồn để đề xuất tuyến đi phù hợp.','<p>Chỉ cần nhập điểm đến, màn hình trên xe đã vẽ sẵn tuyến đường cùng thời gian dự kiến. Phía sau thao tác quen thuộc ấy là sự phối hợp của nhiều thành phần: bộ thu định vị, cơ sở dữ liệu bản đồ, thuật toán tìm đường và, ở nhiều hệ thống, dữ liệu giao thông cập nhật.</p><h2>Xác định vị trí của xe</h2><p>Bộ thu nhận tín hiệu từ các vệ tinh định vị để ước tính tọa độ. Ở khu vực nhiều nhà cao tầng hoặc trong hầm, tín hiệu có thể yếu; khi đó hệ thống thường kết hợp thêm cảm biến tốc độ, con quay hồi chuyển và việc “khớp” vị trí vào làn đường gần nhất trên bản đồ.</p><h2>Bản đồ là một mạng lưới</h2><p>Với máy tính, bản đồ không chỉ là hình ảnh. Mỗi con đường được mô tả thành các đoạn nối với nhau, kèm thông tin như chiều đi, tốc độ cho phép, loại đường và các điểm cấm rẽ. Nhờ vậy, bài toán dẫn đường trở thành bài toán tìm đường đi trên đồ thị.</p><p><img src=\"assets/photos/cong-nghe/18977344.webp\" alt=\"Màn hình bản đồ trên bảng điều khiển ô tô\" loading=\"lazy\"></p><h2>Chọn tuyến “tốt nhất”</h2><p>Tuyến tốt nhất không phải lúc nào cũng ngắn nhất. Thuật toán gán “chi phí” cho từng đoạn đường dựa trên quãng đường, thời gian dự kiến và tùy chọn của người lái như tránh đường cao tốc hay tránh trạm thu phí. Các phương pháp tìm đường như Dijkstra hoặc A* giúp tìm tổ hợp có tổng chi phí nhỏ nhất trong thời gian ngắn.</p><h2>Khi giao thông thay đổi</h2><ul><li>Dữ liệu tốc độ di chuyển thực tế giúp cập nhật thời gian đến.</li><li>Khi phát hiện ùn tắc, hệ thống có thể đề xuất tuyến thay thế.</li><li>Biển báo và tình hình thực tế trên đường vẫn luôn được ưu tiên hơn chỉ dẫn trên màn hình.</li></ul><blockquote>Bản đồ số là trợ lý, không thay thế sự quan sát của người lái.</blockquote><p>Hiểu cách hệ thống hoạt động giúp người dùng biết khi nào nên tin vào gợi ý và khi nào cần tự kiểm tra lại, chẳng hạn ở những tuyến đường mới mở hoặc đang thi công.</p>','published',0,1,'2026-12-17 16:42:05',1380,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(15,5,4,19,'Sáu thói quen giúp giữ an toàn tài khoản mạng xã hội','s-au-th-oi-quen-gi-up-gi-an-to-an-t-ai-khon-mng-x-a-hi-84826978','Mật khẩu riêng cho từng dịch vụ, xác thực hai lớp và cảnh giác với đường link lạ là những bước đơn giản nhưng hiệu quả để bảo vệ tài khoản.','<p>Tài khoản mạng xã hội không chỉ chứa ảnh và tin nhắn mà còn liên kết với danh bạ, nhóm học tập, công việc và đôi khi cả phương thức thanh toán. Khi bị chiếm quyền, thiệt hại có thể lan sang bạn bè và người thân. Tin tốt là phần lớn rủi ro có thể giảm đáng kể bằng vài thói quen.</p><h2>1. Mỗi dịch vụ một mật khẩu</h2><p>Dùng lại mật khẩu là nguyên nhân phổ biến khiến nhiều tài khoản bị lộ cùng lúc. Trình quản lý mật khẩu giúp tạo và ghi nhớ các mật khẩu dài, khác nhau cho từng nơi.</p><h2>2. Bật xác thực hai lớp</h2><p>Ngay cả khi mật khẩu bị lộ, lớp xác thực thứ hai (ứng dụng tạo mã, khóa bảo mật hoặc tin nhắn) khiến kẻ xấu khó đăng nhập hơn rất nhiều. Hãy lưu mã khôi phục ở nơi an toàn.</p><h2>3. Dừng lại trước mỗi đường link</h2><p>Tin nhắn báo “tài khoản sắp bị khóa”, “bạn trúng thưởng” hay “xem ngay video này” thường tạo cảm giác gấp gáp. Kiểm tra kỹ địa chỉ trang trước khi nhập thông tin; khi nghi ngờ, hãy tự mở ứng dụng chính thức thay vì bấm vào link.</p><blockquote>Không một dịch vụ uy tín nào yêu cầu bạn gửi mật khẩu hay mã xác thực qua tin nhắn.</blockquote><h2>4. Xem lại thiết bị đang đăng nhập</h2><p>Phần cài đặt bảo mật của hầu hết mạng xã hội liệt kê các phiên đăng nhập. Đăng xuất những thiết bị không còn dùng, nhất là máy tính công cộng.</p><h2>5. Thu hẹp thông tin công khai</h2><ul><li>Ẩn số điện thoại, ngày sinh đầy đủ và địa chỉ nhà.</li><li>Giới hạn ai có thể xem danh sách bạn bè.</li><li>Cân nhắc trước khi đăng ảnh có thông tin vị trí.</li></ul><h2>6. Cập nhật ứng dụng thường xuyên</h2><p>Bản cập nhật thường vá các lỗ hổng bảo mật. Bật cập nhật tự động cho hệ điều hành và ứng dụng là cách đơn giản để luôn được bảo vệ.</p>','published',1,1,'2026-12-17 15:24:05',4210,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(16,3,1,16,'Thiết bị bay không người lái: chuẩn bị gì trước chuyến bay đầu tiên?','thit-b-bay-kh-ong-ngi-l-ai-chun-b-g-i-trc-chuyn-bay-du-ti-en-9aa7210c','Kiểm tra pin, cánh quạt, thời tiết và tìm hiểu quy định nơi bay giúp người mới làm quen với flycam an toàn hơn.','<p>Flycam, hay thiết bị bay không người lái cỡ nhỏ, đã trở thành công cụ quen thuộc để ghi lại những khung hình từ trên cao. Với người mới, chuyến bay đầu tiên thường đi kèm hồi hộp. Một danh sách kiểm tra rõ ràng sẽ giúp mọi thứ suôn sẻ hơn.</p><h2>Tìm hiểu quy định trước tiên</h2><p>Mỗi quốc gia và địa phương có quy định riêng về khu vực được phép bay, độ cao tối đa và thủ tục cấp phép. Gần sân bay, khu quân sự, khu đông người là những nơi thường bị hạn chế. Hãy tìm hiểu từ cơ quan có thẩm quyền trước khi cất cánh.</p><h2>Danh sách kiểm tra trước khi bay</h2><ul><li>Pin của thiết bị và bộ điều khiển đã sạc đầy.</li><li>Cánh quạt không nứt, được lắp chặt đúng chiều.</li><li>Thẻ nhớ còn đủ dung lượng.</li><li>Tín hiệu định vị ổn định trước khi cất cánh.</li><li>Điểm “quay về” được đặt đúng vị trí.</li></ul><h2>Quan sát thời tiết</h2><p>Gió mạnh là thử thách lớn với thiết bị nhỏ. Nên tránh bay khi trời mưa, sương mù dày hoặc gió giật. Nhiệt độ thấp cũng khiến pin giảm thời gian hoạt động nhanh hơn.</p><blockquote>Luôn giữ thiết bị trong tầm mắt: màn hình chỉ cho thấy những gì camera nhìn thấy, không phải mọi chướng ngại xung quanh.</blockquote><h2>Tôn trọng quyền riêng tư</h2><p>Khung hình từ trên cao dễ vô tình ghi lại sân nhà, cửa sổ hay hoạt động riêng của người khác. Hãy tránh bay sát nhà dân và cân nhắc kỹ trước khi đăng tải những hình ảnh có thể nhận diện người khác.</p><p>Bắt đầu bằng những bài bay đơn giản ở bãi trống: cất cánh, giữ độ cao, xoay hướng và hạ cánh. Khi đã quen tay, việc ghi hình sáng tạo sẽ trở nên dễ dàng và an toàn hơn.</p>','published',0,1,'2026-12-17 13:54:06',920,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(17,5,1,13,'Đèn chiếu sáng thông minh giúp thành phố tiết kiệm điện ra sao?','d-en-chiu-s-ang-th-ong-minh-gi-up-th-anh-ph-tit-kim-din-ra-sao-efe43040','Đèn LED kết hợp cảm biến và hệ thống điều khiển từ xa cho phép điều chỉnh độ sáng theo giờ và mật độ người qua lại.','<p>Khi thành phố lên đèn, hàng nghìn cột đèn cùng hoạt động trong nhiều giờ liên tục. Chiếu sáng công cộng vì thế là một khoản chi phí năng lượng đáng kể. Các hệ thống chiếu sáng thông minh ra đời để giải bài toán: đủ sáng khi cần, tiết kiệm khi có thể.</p><h2>Từ đèn LED đến mạng điều khiển</h2><p>Đèn LED tiêu thụ ít điện hơn nhiều loại đèn truyền thống và có thể điều chỉnh độ sáng linh hoạt. Khi mỗi cột đèn được gắn bộ điều khiển có khả năng kết nối, trung tâm vận hành có thể theo dõi trạng thái và thay đổi kịch bản chiếu sáng từ xa.</p><h2>Những kịch bản phổ biến</h2><ul><li><strong>Theo thời gian:</strong> giảm độ sáng vào khung giờ khuya, khi lưu lượng người qua lại thấp.</li><li><strong>Theo cảm biến:</strong> tăng sáng khi phát hiện người hoặc phương tiện đến gần.</li><li><strong>Theo sự kiện:</strong> chế độ riêng cho lễ hội, khu phố đi bộ.</li></ul><h2>Bảo trì chủ động</h2><p>Lợi ích ít được nhắc tới là khả năng phát hiện đèn hỏng ngay lập tức. Thay vì chờ người dân phản ánh, hệ thống tự báo lỗi kèm vị trí, giúp đội kỹ thuật lên lịch sửa chữa nhanh hơn.</p><blockquote>Chiếu sáng thông minh không chỉ là câu chuyện tiết kiệm điện mà còn là an toàn và chất lượng sống đô thị.</blockquote><h2>Thách thức cần tính đến</h2><p>Chi phí đầu tư ban đầu, bảo mật cho hệ thống điều khiển và tiêu chuẩn kết nối giữa các nhà cung cấp là những vấn đề mà các đô thị cần cân nhắc khi triển khai trên diện rộng.</p>','published',0,1,'2026-12-17 12:00:05',760,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(18,3,4,7,'Bố trí phòng máy tính trường học để học sinh tập trung hơn','b-tr-i-ph-ong-m-ay-t-inh-trng-hc-d-hc-sinh-tp-trung-hn-d65e624b','Cách xếp bàn, hướng màn hình và quy tắc sử dụng chung ảnh hưởng trực tiếp đến hiệu quả một tiết tin học.','<p>Một phòng máy tính có thiết bị tốt chưa chắc đã là phòng học tốt. Giáo viên tin học thường chia sẻ rằng việc bố trí không gian quyết định khá nhiều đến khả năng quan sát, hỗ trợ học sinh và giữ nhịp tiết học.</p><h2>Ba kiểu bố trí thường gặp</h2><ul><li><strong>Hàng ngang:</strong> tiết kiệm diện tích, nhưng giáo viên khó nhìn thấy màn hình của học sinh.</li><li><strong>Chữ U quay ra ngoài:</strong> giáo viên đứng giữa phòng có thể quan sát mọi màn hình.</li><li><strong>Cụm bàn nhóm:</strong> phù hợp với dự án và học hợp tác.</li></ul><p><img src=\"assets/photos/cong-nghe/14614016.webp\" alt=\"Giáo viên hướng dẫn học sinh sử dụng máy tính\" loading=\"lazy\"></p><h2>Quy tắc chung cho phòng máy</h2><p>Một bảng quy tắc ngắn đặt ở cửa phòng giúp học sinh hình thành thói quen: đăng nhập bằng tài khoản riêng, lưu bài vào thư mục quy định, không ăn uống gần bàn phím và tắt máy đúng cách khi kết thúc.</p><h2>Ánh sáng và tư thế</h2><p>Màn hình nên đặt vuông góc với cửa sổ để giảm chói. Khoảng cách mắt tới màn hình vừa một cánh tay, mép trên màn hình ngang tầm mắt. Sau mỗi khoảng thời gian, cho học sinh rời mắt khỏi màn hình và nhìn ra xa.</p><blockquote>Một tiết tin học hiệu quả bắt đầu từ việc học sinh biết rõ mình cần làm gì trong năm phút đầu tiên.</blockquote><p>Cuối cùng, hãy ghi nhận phản hồi từ chính học sinh: chỗ ngồi nào khó nhìn bảng, máy nào hay gặp lỗi. Những ghi chép nhỏ này giúp phòng máy ngày càng dễ dùng hơn.</p>','published',0,1,'2026-12-17 09:30:05',1110,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(19,2,1,21,'Quy trình an toàn khi kiểm tra tủ điện: vì sao không được làm tắt?','quy-tr-inh-an-to-an-khi-kim-tra-t-din-v-i-sao-kh-ong-dc-l-am-tt-2d403fcf','Ngắt nguồn, khóa và treo biển, kiểm tra không còn điện áp: các bước tưởng chậm nhưng bảo vệ tính mạng người kỹ thuật.','<p>Trong các công trình, nhà xưởng hay tòa nhà văn phòng, tủ điện là nơi tập trung nguồn cấp cho cả hệ thống. Công việc kiểm tra, bảo trì tại đây luôn đi kèm những quy trình an toàn nghiêm ngặt. Bài viết này giải thích ý nghĩa của các bước cơ bản để người đọc hiểu vì sao kỹ thuật viên không bao giờ “làm tắt”.</p><h2>Ngắt nguồn và khóa</h2><p>Trước khi thao tác, nguồn điện cấp cho thiết bị phải được ngắt tại điểm phù hợp. Thiết bị đóng cắt sau đó được khóa và treo biển cảnh báo, để không ai vô tình đóng điện trở lại trong lúc đang làm việc.</p><h2>Kiểm tra không còn điện áp</h2><p>Ngắt nguồn chưa đủ. Kỹ thuật viên dùng dụng cụ đo phù hợp để xác nhận không còn điện áp, đồng thời kiểm tra lại chính dụng cụ đo trên một nguồn đã biết trước và sau khi đo.</p><p><img src=\"assets/photos/cong-nghe/17436323.webp\" alt=\"Kỹ thuật viên làm việc với thiết bị điện\" loading=\"lazy\"></p><h2>Trang bị bảo hộ</h2><ul><li>Mũ, kính, găng tay cách điện đạt chuẩn.</li><li>Quần áo và giày phù hợp với môi trường làm việc.</li><li>Dụng cụ có cán cách điện, còn nguyên vẹn.</li></ul><blockquote>Lưu ý: bài viết mang tính giới thiệu. Mọi thao tác với hệ thống điện phải do người được đào tạo và có thẩm quyền thực hiện.</blockquote><h2>Làm việc theo cặp</h2><p>Nhiều đơn vị quy định luôn có ít nhất hai người khi làm việc với thiết bị điện: một người thao tác, một người giám sát và sẵn sàng xử lý tình huống. Sự lặp lại đều đặn của quy trình chính là điều giúp mỗi ca làm việc kết thúc an toàn.</p>','published',0,1,'2026-12-17 07:00:05',530,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(20,6,2,36,'Đạp xe trong mùa mưa: chuẩn bị gì để đi lại an toàn?','dp-xe-trong-m-ua-ma-chun-b-g-i-d-di-li-an-to-an-31fbf2e5','Đèn chiếu sáng, áo mưa gọn, khoảng cách phanh dài hơn và lốp đủ hơi là những điều người đi xe đạp nên lưu ý khi trời chuyển mưa.','<p>Mưa không nhất thiết khiến người đi xe đạp phải bỏ thói quen. Với một chút chuẩn bị, những chuyến đi trong ngày ẩm ướt vẫn có thể an toàn và dễ chịu. Điều quan trọng là hiểu mặt đường, tầm nhìn và chiếc xe thay đổi thế nào khi trời mưa.</p><h2>Để người khác nhìn thấy mình</h2><p>Trời mưa làm tầm nhìn của tất cả người tham gia giao thông giảm xuống. Đèn trước, đèn sau và các chi tiết phản quang trên áo, mũ hoặc ba lô giúp người lái xe khác nhận ra bạn từ xa hơn.</p><h2>Phanh sớm, phanh nhẹ</h2><p>Má phanh và vành xe ướt cần quãng đường dài hơn để dừng lại. Hãy giữ khoảng cách xa hơn với xe phía trước, bóp phanh sớm và đều tay, tránh phanh gấp khi đang vào cua.</p><h2>Cẩn thận với các bề mặt trơn</h2><ul><li>Vạch sơn kẻ đường, nắp cống kim loại và lá cây ướt rất trơn.</li><li>Vũng nước có thể che ổ gà; nếu không chắc, hãy đi vòng.</li><li>Đường ray, khe hở trên cầu nên được vượt qua theo góc gần vuông.</li></ul><blockquote>Đi chậm hơn một chút trong ngày mưa là cách đơn giản nhất để về nhà an toàn.</blockquote><h2>Trang phục và đồ dùng</h2><p>Áo mưa dạng bộ gọn hơn áo choàng, ít bị gió cuốn vào bánh xe. Túi chống nước giữ cho giấy tờ, điện thoại và máy tính khô ráo. Sau chuyến đi, lau khô xích và tra dầu giúp xe bền hơn.</p><p>Nếu trời có sấm sét, gió giật mạnh hoặc ngập sâu, cách an toàn nhất là dừng lại ở nơi trú phù hợp và chờ thời tiết dịu đi.</p>','published',1,1,'2026-12-17 03:00:05',2870,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(21,6,2,30,'Leo núi cuối tuần cho người mới: danh sách đồ dùng gọn nhẹ','leo-n-ui-cui-tun-cho-ngi-mi-danh-s-ach-d-d-ung-gn-nh-83a389e7','Một chiếc ba lô vừa đủ, giày bám tốt, nước uống và kế hoạch rõ ràng giúp chuyến đi bộ đường dài đầu tiên trọn vẹn hơn.','<p>Leo núi, đi bộ đường dài (trekking) đang được nhiều người trẻ chọn làm hoạt động cuối tuần để rời xa màn hình và vận động ngoài trời. Với người mới, chuẩn bị đúng giúp chuyến đi an toàn mà không phải mang vác quá nặng.</p><h2>Chọn cung đường phù hợp</h2><p>Hãy bắt đầu với những tuyến ngắn, có đường mòn rõ ràng và nhiều người đi. Tìm hiểu độ dài, độ dốc, nguồn nước và thời gian dự kiến. Báo lịch trình cho người thân trước khi xuất phát.</p><h2>Danh sách đồ dùng cơ bản</h2><ul><li>Giày có đế bám tốt, đã đi quen trước đó.</li><li>Nước uống và đồ ăn nhẹ giàu năng lượng.</li><li>Áo khoác mỏng chống gió, mũ và kem chống nắng.</li><li>Bộ sơ cứu nhỏ, đèn pin và sạc dự phòng.</li><li>Túi đựng rác để mang rác xuống núi.</li></ul><p><img src=\"assets/photos/doi-song/15950018.webp\" alt=\"Nhóm bạn đi bộ ngắm cảnh\" loading=\"lazy\"></p><h2>Giữ nhịp đi đều</h2><p>Người mới thường đi nhanh ở đoạn đầu rồi đuối sức. Một nhịp đi vừa phải, vẫn có thể nói chuyện được, sẽ giúp bạn duy trì lâu hơn. Nghỉ ngắn và uống nước thường xuyên thay vì đợi đến khi khát.</p><blockquote>Đỉnh núi vẫn ở đó vào tuần sau. Biết quay đầu khi thời tiết xấu là một kỹ năng, không phải thất bại.</blockquote><h2>Không để lại dấu vết</h2><p>Đi trên đường mòn có sẵn, không bẻ cây, không khắc tên lên đá và mang toàn bộ rác về. Những thói quen nhỏ này giúp cảnh quan còn nguyên vẹn cho những người đến sau.</p>','published',0,1,'2026-12-16 22:00:05',1940,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(22,5,5,44,'Xe đạp điện gấp gọn: lựa chọn cho quãng đường ngắn trong đô thị','xe-dp-din-gp-gn-la-chn-cho-qu-ang-dng-ngn-trong-d-o-th-062f7a39','Nhỏ gọn, dễ mang lên phương tiện công cộng và tiết kiệm chi phí, xe đạp điện gấp phù hợp với những chặng đi làm, đi học vài cây số.','<p>Với nhiều người sống ở đô thị, quãng đường từ nhà tới trạm xe buýt, nhà ga hay văn phòng chỉ vài cây số nhưng lại tốn khá nhiều thời gian. Xe đạp điện gấp gọn là một gợi ý cho “chặng cuối” này.</p><h2>Ưu điểm nổi bật</h2><ul><li>Gấp gọn để mang vào thang máy, cất dưới bàn làm việc.</li><li>Trợ lực điện giúp bớt mệt khi lên dốc hoặc trời nóng.</li><li>Chi phí sạc thấp, không phát thải trực tiếp khi di chuyển.</li></ul><p><img src=\"assets/photos/doi-song/11387331.webp\" alt=\"Người đàn ông mang xe đạp xuống bậc thang\" loading=\"lazy\"></p><h2>Điều cần cân nhắc khi chọn mua</h2><p>Hãy để ý trọng lượng xe khi gấp, vì bạn sẽ phải nhấc nó lên xuống thường xuyên. Quãng đường mỗi lần sạc, thời gian sạc, kích thước bánh và hệ thống phanh cũng là những tiêu chí quan trọng. Nên đi thử trước khi quyết định.</p><h2>Sạc và bảo quản pin an toàn</h2><p>Sử dụng bộ sạc đi kèm hoặc loại được nhà sản xuất khuyến nghị. Không sạc qua đêm ở lối thoát hiểm hay gần vật dễ cháy, và ngừng sử dụng pin khi thấy dấu hiệu phồng, nóng bất thường.</p><blockquote>Một phương tiện nhỏ có thể thay đổi cả thói quen đi lại hằng ngày.</blockquote><p>Kết hợp xe đạp gấp với tàu điện, xe buýt là cách nhiều người giảm thời gian kẹt xe mà vẫn chủ động lịch trình.</p>','published',0,1,'2026-12-16 16:00:05',1260,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(23,6,2,38,'Tập luyện tại nhà với tạ đơn: bắt đầu nhẹ, tiến bộ đều','tp-luyn-ti-nh-a-vi-t-dn-bt-du-nh-tin-b-du-3126e2b5','Một đôi tạ đơn và khoảng trống vài mét vuông đủ để xây dựng thói quen vận động, nếu chú trọng kỹ thuật và tăng tải từ từ.','<p>Không có thời gian đến phòng tập không có nghĩa là phải bỏ qua vận động. Một đôi tạ đơn có thể giúp bạn luyện tập nhiều nhóm cơ ngay tại nhà. Chìa khóa nằm ở kỹ thuật đúng và sự đều đặn.</p><h2>Chọn mức tạ phù hợp</h2><p>Mức tạ phù hợp là mức bạn có thể thực hiện đúng kỹ thuật trong khoảng 10–12 lần, với vài lần cuối hơi nặng nhưng không phải gồng người hay giật mạnh. Tạ điều chỉnh được giúp tiết kiệm diện tích khi cần tăng tải.</p><h2>Một buổi tập mẫu</h2><ul><li>Khởi động 5–7 phút: xoay khớp, đi bộ tại chỗ.</li><li>Squat cầm tạ trước ngực.</li><li>Đẩy tạ qua đầu ở tư thế đứng.</li><li>Kéo tạ một tay, tì gối lên ghế.</li><li>Gập hông với tạ (deadlift) biên độ vừa phải.</li><li>Giãn cơ nhẹ nhàng khi kết thúc.</li></ul><h2>Lắng nghe cơ thể</h2><p>Đau mỏi cơ nhẹ sau buổi tập đầu tiên là bình thường. Nhưng đau nhói ở khớp, chóng mặt hay khó thở là tín hiệu cần dừng lại. Người có bệnh lý tim mạch, xương khớp nên hỏi ý kiến bác sĩ trước khi bắt đầu.</p><blockquote>Ba buổi tập vừa sức mỗi tuần hiệu quả hơn một buổi quá sức rồi bỏ cuộc.</blockquote><h2>Ghi lại tiến trình</h2><p>Một cuốn sổ hoặc ứng dụng ghi chép đơn giản về bài tập, mức tạ và số lần giúp bạn thấy mình tiến bộ, từ đó có thêm động lực duy trì.</p>','published',0,1,'2026-12-16 11:00:05',1720,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(24,6,2,35,'Học đàn guitar khi đã đi làm: lộ trình 30 ngày cho người bận rộn','hc-d-an-guitar-khi-d-a-di-l-am-l-tr-inh-30-ng-ay-cho-ngi-bn-rn-68be8901','Mười lăm phút mỗi ngày, tập trung vào vài hợp âm cơ bản và một bài hát yêu thích là đủ để vượt qua giai đoạn đầu dễ nản.','<p>Nhiều người từng ao ước chơi được một bản nhạc nhưng nghĩ rằng mình đã “quá tuổi” hoặc không có thời gian. Thực tế, người trưởng thành có lợi thế về sự kiên nhẫn và khả năng tự lên kế hoạch. Một lộ trình ngắn, rõ ràng sẽ giúp bạn bắt đầu.</p><h2>Tuần 1: Làm quen với cây đàn</h2><p>Học cách cầm đàn, lên dây bằng ứng dụng chỉnh dây và tập bấm từng nốt cho tiếng kêu rõ. Đầu ngón tay sẽ hơi đau trong vài ngày đầu; hãy tập ngắn nhưng đều.</p><h2>Tuần 2: Bốn hợp âm đầu tiên</h2><p>Chọn bốn hợp âm phổ biến và tập chuyển qua lại giữa từng cặp. Đừng vội tăng tốc: chuyển chậm mà chính xác quan trọng hơn chuyển nhanh mà rè tiếng.</p><h2>Tuần 3: Nhịp điệu</h2><ul><li>Tập quạt chả theo nhịp đếm 1–2–3–4.</li><li>Dùng máy đếm nhịp (metronome) ở tốc độ chậm.</li><li>Ghép nhịp với chuỗi bốn hợp âm đã học.</li></ul><h2>Tuần 4: Bài hát trọn vẹn</h2><p>Chọn một bài hát yêu thích chỉ dùng những hợp âm bạn đã biết. Chơi được trọn vẹn một bài là cột mốc tạo động lực rất lớn.</p><blockquote>Mười lăm phút mỗi ngày tốt hơn hai tiếng vào cuối tuần.</blockquote><p>Ghi âm lại phần chơi của mình mỗi tuần để nghe lại sự tiến bộ. Khi đã vượt qua 30 ngày đầu, bạn có thể tìm thêm khóa học hoặc câu lạc bộ để học cùng người khác.</p>','published',0,1,'2026-12-16 04:00:05',880,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(25,3,3,73,'Hoạt động trải nghiệm ngoài lớp giúp học sinh tự tin hơn như thế nào?','hot-dng-tri-nghim-ngo-ai-lp-gi-up-hc-sinh-t-tin-hn-nh-th-n-ao-6342660a','Những buổi giao lưu, tham quan và dự án cộng đồng tạo cơ hội để học sinh luyện kỹ năng giao tiếp, làm việc nhóm và giải quyết vấn đề.','<p>Bên cạnh giờ học trên lớp, các hoạt động trải nghiệm ngày càng được nhiều trường chú trọng. Từ buổi giao lưu với khách quốc tế, chuyến tham quan bảo tàng đến dự án nhỏ phục vụ cộng đồng, học sinh có dịp vận dụng kiến thức vào tình huống thật.</p><h2>Học từ những tình huống thật</h2><p>Khi phải tự giới thiệu bản thân bằng ngoại ngữ, hỏi đường hay thuyết trình về một chủ đề trước người lạ, học sinh rèn được sự tự tin mà khó bài tập nào trên giấy thay thế được.</p><p><img src=\"assets/photos/hoc-tap/33852210.webp\" alt=\"Học sinh trong một buổi sinh hoạt tập thể\" loading=\"lazy\"></p><h2>Ba yếu tố để buổi trải nghiệm hiệu quả</h2><ul><li><strong>Mục tiêu rõ ràng:</strong> học sinh biết mình cần quan sát, hỏi hoặc tạo ra sản phẩm gì.</li><li><strong>Phân vai cụ thể:</strong> mỗi thành viên trong nhóm có nhiệm vụ riêng.</li><li><strong>Phản tư sau hoạt động:</strong> viết hoặc chia sẻ điều đã học được, điều muốn làm tốt hơn.</li></ul><blockquote>Điều học sinh nhớ lâu thường không phải là nơi đã đến, mà là việc mình đã làm được ở đó.</blockquote><h2>Vai trò của giáo viên và phụ huynh</h2><p>Giáo viên đóng vai trò người thiết kế và hỗ trợ, còn phụ huynh có thể đồng hành bằng cách lắng nghe con kể lại trải nghiệm. Đảm bảo an toàn, chuẩn bị kỹ lịch trình và có phương án dự phòng khi thời tiết thay đổi là điều không thể thiếu.</p>','published',1,1,'2026-12-15 20:00:05',3150,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(26,5,6,51,'Học nhóm ngoài trời: khi nào hiệu quả và cách tổ chức','hc-nh-om-ngo-ai-tri-khi-n-ao-hiu-qu-v-a-c-ach-t-chc-a3d86fbc','Không gian thoáng giúp thư giãn và gợi ý tưởng, nhưng cần chọn đúng loại nhiệm vụ và chuẩn bị đồ dùng phù hợp.','<p>Một bãi cỏ trong khuôn viên trường, một góc công viên có bóng mát có thể trở thành “phòng học” dễ chịu cho buổi học nhóm. Tuy vậy, không phải nội dung nào cũng phù hợp để mang ra ngoài trời.</p><h2>Nhiệm vụ phù hợp với không gian mở</h2><ul><li>Động não ý tưởng cho dự án, thuyết trình.</li><li>Ôn tập bằng câu hỏi nhanh, thẻ ghi nhớ.</li><li>Đọc và thảo luận một bài đọc ngắn.</li></ul><p>Ngược lại, những việc cần tập trung cao như giải đề dài, lập trình hay viết báo cáo chi tiết thường hiệu quả hơn ở nơi yên tĩnh, có bàn ghế và nguồn điện.</p><p><img src=\"assets/photos/hoc-tap/34526421.webp\" alt=\"Nhóm học sinh cùng đọc tài liệu ngoài trời\" loading=\"lazy\"></p><h2>Chuẩn bị trước buổi học</h2><p>Thống nhất mục tiêu, phân công người ghi chép, người bấm giờ. Mang theo tấm lót ngồi, nước uống, sạc dự phòng và kiểm tra dự báo thời tiết. In sẵn tài liệu cần dùng để không phụ thuộc vào màn hình dưới nắng.</p><blockquote>Thay đổi không gian có thể làm mới tinh thần, nhưng mục tiêu buổi học mới là thứ giữ nhóm tập trung.</blockquote><h2>Kết thúc với một sản phẩm</h2><p>Dù là sơ đồ tư duy, danh sách câu hỏi hay bản phân công cho buổi sau, một sản phẩm cụ thể giúp cả nhóm thấy thời gian đã được sử dụng hiệu quả.</p>','published',0,1,'2026-12-15 11:00:05',990,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(27,3,3,76,'Thư viện số: tìm đúng tài liệu nhanh hơn với vài thao tác','th-vin-s-t-im-d-ung-t-ai-liu-nhanh-hn-vi-v-ai-thao-t-ac-b4b46a67','Biết cách dùng bộ lọc, toán tử tìm kiếm và trích dẫn giúp sinh viên tiết kiệm nhiều giờ khi làm tiểu luận, đồ án.','<p>Hầu hết thư viện đại học hiện nay đều có hệ thống tra cứu trực tuyến, kết nối với kho sách in, luận văn và cơ sở dữ liệu bài báo khoa học. Tuy nhiên, nhiều sinh viên mới chỉ dùng ô tìm kiếm như một công cụ tìm kiếm thông thường và nhanh chóng “ngợp” trước hàng nghìn kết quả.</p><h2>Bắt đầu từ từ khóa tốt</h2><p>Tách đề tài thành các khái niệm chính, liệt kê từ đồng nghĩa và thuật ngữ tiếng Anh tương ứng. Một đề tài về “học trực tuyến” có thể dùng thêm các từ như e-learning, online learning, blended learning.</p><h2>Dùng toán tử và bộ lọc</h2><ul><li><strong>Dấu ngoặc kép</strong> để tìm chính xác cụm từ.</li><li><strong>AND, OR, NOT</strong> để kết hợp hoặc loại trừ khái niệm.</li><li><strong>Bộ lọc</strong> theo năm xuất bản, loại tài liệu, ngôn ngữ.</li></ul><p><img src=\"assets/photos/hoc-tap/20746514.webp\" alt=\"Sinh viên làm việc trong thư viện\" loading=\"lazy\"></p><h2>Đánh giá nguồn tài liệu</h2><p>Kiểm tra tác giả, nơi xuất bản, năm xuất bản và tài liệu đó có được trích dẫn bởi nghiên cứu khác hay không. Với chủ đề công nghệ thay đổi nhanh, ưu tiên nguồn gần đây.</p><blockquote>Ghi lại thông tin trích dẫn ngay khi tìm thấy tài liệu sẽ tiết kiệm rất nhiều thời gian lúc hoàn thiện danh mục tham khảo.</blockquote><h2>Đừng ngại hỏi thủ thư</h2><p>Thủ thư là người hiểu rõ nhất hệ thống của thư viện. Một buổi hướng dẫn ngắn có thể giúp bạn khám phá những cơ sở dữ liệu chuyên ngành mà trước đó chưa từng biết đến.</p>','published',0,1,'2026-12-15 00:00:05',1430,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(28,5,6,60,'Kỹ thuật Pomodoro: chia nhỏ thời gian để học sâu hơn','k-thut-pomodoro-chia-nh-thi-gian-d-hc-s-au-hn-cc2a1087','Làm việc tập trung 25 phút, nghỉ 5 phút: phương pháp đơn giản giúp giảm trì hoãn và theo dõi được thời gian học thực sự.','<p>Ngồi vào bàn học hai tiếng nhưng phần lớn thời gian lại dành cho điện thoại là trải nghiệm quen thuộc với nhiều người. Kỹ thuật Pomodoro, đặt theo tên chiếc đồng hồ hẹn giờ hình quả cà chua, đề xuất một cách tiếp cận đơn giản: chia thời gian thành những phiên ngắn, tập trung trọn vẹn.</p><h2>Cách thực hiện</h2><ul><li>Chọn một nhiệm vụ cụ thể.</li><li>Hẹn giờ 25 phút và chỉ làm nhiệm vụ đó.</li><li>Nghỉ ngắn 5 phút khi hết giờ.</li><li>Sau bốn phiên, nghỉ dài hơn khoảng 15–30 phút.</li></ul><p><img src=\"assets/photos/hoc-tap/7092531.webp\" alt=\"Sinh viên tập trung làm bài trong lớp\" loading=\"lazy\"></p><h2>Vì sao phương pháp này hiệu quả?</h2><p>Một khoảng thời gian ngắn, có điểm kết thúc rõ ràng khiến việc bắt đầu bớt nặng nề. Khoảng nghỉ đều đặn giúp duy trì sự tỉnh táo. Ngoài ra, đếm số phiên Pomodoro cho bạn biết chính xác mình đã thực sự học bao lâu.</p><h2>Điều chỉnh cho phù hợp</h2><p>25 phút không phải con số bắt buộc. Với bài cần tư duy sâu như lập trình, giải toán, nhiều người thích phiên 45–50 phút. Điều quan trọng là giữ nguyên tắc: trong phiên làm việc, không kiểm tra tin nhắn hay mạng xã hội.</p><blockquote>Mục tiêu không phải là làm nhiều phiên nhất, mà là mỗi phiên đều thực sự tập trung.</blockquote><p>Hãy thử trong một tuần và ghi lại số phiên mỗi ngày. Bạn có thể sẽ bất ngờ về lượng công việc hoàn thành được khi thời gian được chia nhỏ hợp lý.</p>','published',0,1,'2026-12-14 10:00:05',2380,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(29,2,3,74,'Thuyết trình trước giảng đường: chuẩn bị thế nào để bớt run?','thuyt-tr-inh-trc-ging-dng-chun-b-th-n-ao-d-bt-run-0b3da687','Nắm chắc thông điệp chính, luyện tập thành tiếng và chuẩn bị cho phần hỏi đáp giúp sinh viên tự tin hơn khi đứng trước đám đông.','<p>Đứng trước cả giảng đường để trình bày đồ án là thử thách với không ít sinh viên. Cảm giác hồi hộp là bình thường; điều quan trọng là biến nó thành sự tập trung thay vì để nó lấn át phần trình bày.</p><h2>Một thông điệp chính</h2><p>Hãy trả lời được câu hỏi: nếu người nghe chỉ nhớ một điều, đó là điều gì? Mọi slide, ví dụ và số liệu đều nên phục vụ thông điệp đó. Phần còn lại có thể đưa vào tài liệu phát kèm.</p><h2>Slide là trợ thủ, không phải kịch bản</h2><ul><li>Mỗi slide một ý, chữ đủ lớn để hàng cuối đọc được.</li><li>Ưu tiên hình ảnh, sơ đồ thay cho đoạn văn dài.</li><li>Đánh số slide để dễ quay lại khi được hỏi.</li></ul><p><img src=\"assets/photos/hoc-tap/31367502.webp\" alt=\"Sinh viên ngồi nghe trong giảng đường\" loading=\"lazy\"></p><h2>Luyện tập thành tiếng</h2><p>Đọc thầm khác rất nhiều so với nói thành tiếng. Hãy tập trình bày trọn vẹn ít nhất hai đến ba lần, bấm giờ và nhờ bạn bè góp ý. Ghi hình lại để nhận ra những thói quen như nói quá nhanh hay nhìn màn hình quá nhiều.</p><blockquote>Người nghe không biết bạn đã định nói gì; họ chỉ nghe những gì bạn nói. Quên một ý nhỏ không phải là thảm họa.</blockquote><h2>Chuẩn bị cho phần hỏi đáp</h2><p>Liệt kê trước những câu hỏi có thể gặp và cách trả lời ngắn gọn. Khi chưa có câu trả lời, hãy thẳng thắn ghi nhận câu hỏi và hẹn bổ sung sau, thay vì trả lời vòng vo.</p>','published',0,1,'2026-12-13 18:00:05',1170,'2026-12-17 18:00:05','2026-12-17 18:00:05'),(30,3,3,59,'Màn hình tương tác trong lớp học: giáo viên khai thác ra sao?','m-an-h-inh-tng-t-ac-trong-lp-hc-gi-ao-vi-en-khai-th-ac-ra-sao-410b6455','Thay vì chỉ chiếu bài giảng, màn hình tương tác cho phép học sinh lên bảng kéo thả, ghi chú và trả lời câu hỏi trực tiếp.','<p>Nhiều lớp học đã thay bảng phấn hoặc máy chiếu bằng màn hình tương tác cỡ lớn. Thiết bị này có thể chạm, viết và kết nối với máy tính, mở ra nhiều cách tổ chức tiết học sinh động hơn.</p><h2>Không chỉ là màn hình chiếu</h2><p>Giá trị lớn nhất của màn hình tương tác nằm ở chữ “tương tác”. Học sinh có thể lên bảng sắp xếp các bước của một quy trình, nối khái niệm với ví dụ, khoanh vùng trên bản đồ hay giải bài toán và lưu lại để cả lớp cùng xem.</p><h2>Gợi ý hoạt động</h2><ul><li><strong>Khởi động:</strong> câu hỏi nhanh, học sinh bình chọn bằng cách chạm.</li><li><strong>Khám phá:</strong> phóng to hình ảnh, video ngắn để cả lớp quan sát chi tiết.</li><li><strong>Luyện tập:</strong> bài kéo thả, điền khuyết theo nhóm.</li><li><strong>Tổng kết:</strong> lưu bảng ghi chú thành tệp gửi cho học sinh.</li></ul><p><img src=\"assets/photos/hoc-tap/7683827.webp\" alt=\"Lớp học đông học sinh\" loading=\"lazy\"></p><h2>Lưu ý khi sử dụng</h2><p>Chuẩn bị nội dung trước, kiểm tra kết nối và có phương án dự phòng khi thiết bị gặp sự cố. Không nên để màn hình thay thế hoàn toàn tương tác trực tiếp giữa giáo viên và học sinh.</p><blockquote>Thiết bị hiện đại phát huy tác dụng khi được đặt vào một kế hoạch bài dạy rõ ràng.</blockquote><p>Bắt đầu với một hoặc hai hoạt động mỗi tiết, sau đó mở rộng dần khi cả giáo viên và học sinh đã quen thao tác.</p>','published',0,1,'2026-12-12 20:00:05',1050,'2026-12-17 18:00:05','2026-12-17 18:00:05');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_autosaves`
--

DROP TABLE IF EXISTS `pro_autosaves`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_autosaves` (
  `user_id` int unsigned NOT NULL,
  `post_key` int unsigned NOT NULL,
  `snapshot` json NOT NULL,
  `saved_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`post_key`),
  CONSTRAINT `pro_autosaves_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_autosaves`
--

LOCK TABLES `pro_autosaves` WRITE;
/*!40000 ALTER TABLE `pro_autosaves` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_autosaves` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_banner_slots`
--

DROP TABLE IF EXISTS `pro_banner_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_banner_slots` (
  `banner_id` int unsigned NOT NULL,
  `slot` enum('home','article','browse') NOT NULL DEFAULT 'home',
  PRIMARY KEY (`banner_id`),
  KEY `ix_banner_slot` (`slot`,`banner_id`),
  CONSTRAINT `pro_banner_slots_ibfk_1` FOREIGN KEY (`banner_id`) REFERENCES `banners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_banner_slots`
--

LOCK TABLES `pro_banner_slots` WRITE;
/*!40000 ALTER TABLE `pro_banner_slots` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_banner_slots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_event_reads`
--

DROP TABLE IF EXISTS `pro_event_reads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_event_reads` (
  `user_id` int unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`user_id`,`event_id`),
  KEY `event_id` (`event_id`),
  CONSTRAINT `pro_event_reads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pro_event_reads_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `pro_events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_event_reads`
--

LOCK TABLES `pro_event_reads` WRITE;
/*!40000 ALTER TABLE `pro_event_reads` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_event_reads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_events`
--

DROP TABLE IF EXISTS `pro_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `channel` enum('reader','cms') NOT NULL,
  `post_id` int unsigned DEFAULT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `title` varchar(230) NOT NULL,
  `destination` varchar(32) NOT NULL,
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `video_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_event_channel` (`channel`,`id`),
  KEY `ix_event_category` (`category_id`,`created_at`),
  KEY `post_id` (`post_id`),
  KEY `fk_event_video` (`video_id`),
  CONSTRAINT `fk_event_video` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pro_events_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pro_events_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_events`
--

LOCK TABLES `pro_events` WRITE;
/*!40000 ALTER TABLE `pro_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_flags`
--

DROP TABLE IF EXISTS `pro_flags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_flags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `kind` enum('article','comment') NOT NULL,
  `target_id` int unsigned NOT NULL,
  `reason` varchar(500) NOT NULL,
  `state` enum('open','closed') NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_flag` (`user_id`,`kind`,`target_id`),
  KEY `ix_flags` (`state`,`id`),
  CONSTRAINT `pro_flags_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_flags`
--

LOCK TABLES `pro_flags` WRITE;
/*!40000 ALTER TABLE `pro_flags` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_flags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_follows`
--

DROP TABLE IF EXISTS `pro_follows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_follows` (
  `user_id` int unsigned NOT NULL,
  `category_id` int unsigned NOT NULL,
  `followed_at` datetime(6) DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`user_id`,`category_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `pro_follows_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pro_follows_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_follows`
--

LOCK TABLES `pro_follows` WRITE;
/*!40000 ALTER TABLE `pro_follows` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_follows` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_login_limits`
--

DROP TABLE IF EXISTS `pro_login_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_login_limits` (
  `bucket` char(64) NOT NULL,
  `failures` int unsigned NOT NULL DEFAULT '0',
  `since` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`bucket`),
  KEY `ix_login_since` (`since`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_login_limits`
--

LOCK TABLES `pro_login_limits` WRITE;
/*!40000 ALTER TABLE `pro_login_limits` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_login_limits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_newsletter`
--

DROP TABLE IF EXISTS `pro_newsletter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_newsletter` (
  `user_id` int unsigned NOT NULL,
  `subscribed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `pro_newsletter_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_newsletter`
--

LOCK TABLES `pro_newsletter` WRITE;
/*!40000 ALTER TABLE `pro_newsletter` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_newsletter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_reading`
--

DROP TABLE IF EXISTS `pro_reading`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_reading` (
  `user_id` int unsigned NOT NULL,
  `post_id` int unsigned NOT NULL,
  `read_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`post_id`),
  KEY `ix_reading` (`user_id`,`read_at`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `pro_reading_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pro_reading_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_reading`
--

LOCK TABLES `pro_reading` WRITE;
/*!40000 ALTER TABLE `pro_reading` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_reading` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pro_versions`
--

DROP TABLE IF EXISTS `pro_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pro_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `snapshot` json NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_versions_post` (`post_id`,`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `pro_versions_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pro_versions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pro_versions`
--

LOCK TABLES `pro_versions` WRITE;
/*!40000 ALTER TABLE `pro_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `pro_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reactions`
--

DROP TABLE IF EXISTS `reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reactions` (
  `user_id` int unsigned NOT NULL,
  `post_id` int unsigned NOT NULL,
  `kind` enum('like','save') NOT NULL,
  PRIMARY KEY (`user_id`,`post_id`,`kind`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `reactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reactions_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reactions`
--

LOCK TABLES `reactions` WRITE;
/*!40000 ALTER TABLE `reactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `reactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resets`
--

DROP TABLE IF EXISTS `resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resets` (
  `token_hash` char(64) NOT NULL,
  `user_id` int unsigned NOT NULL,
  `expires` datetime NOT NULL,
  PRIMARY KEY (`token_hash`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resets`
--

LOCK TABLES `resets` WRITE;
/*!40000 ALTER TABLE `resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `name` varchar(40) NOT NULL,
  `value` varchar(600) NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('announcement',''),('brand','Mạch Tin'),('description','Công nghệ, đời sống và học tập');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(70) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (8,'An toàn số'),(4,'Chuyển đổi số'),(6,'Giao thông'),(1,'Góc thực hành'),(2,'Kỹ năng'),(3,'Sống xanh'),(10,'Sức khỏe'),(7,'Thiết bị thông minh'),(5,'Thực tế ảo'),(9,'Trường học');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_avatars`
--

DROP TABLE IF EXISTS `user_avatars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_avatars` (
  `user_id` int unsigned NOT NULL,
  `path` varchar(120) NOT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `user_avatars_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_avatars`
--

LOCK TABLES `user_avatars` WRITE;
/*!40000 ALTER TABLE `user_avatars` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_avatars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('reader','author','editor','admin') NOT NULL DEFAULT 'reader',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `revision` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị Mạch Tin','admin@machtin.test','$2y$10$E8.OctHUWXEpVZJrb9y9yOAcWXXsrsivVYIHhcFhcYNeNqMqg06.e','admin',1,0,'2026-12-17 18:00:04'),(2,'Biên tập Mạch Tin','editor@machtin.test','$2y$10$mDi8ocQbmYioy11B3GLiJedsIWJrWFE45Dlb8KoYO2FS1SPjvFUCi','editor',1,0,'2026-12-17 18:00:04'),(3,'Tác giả Mạch Tin','author@machtin.test','$2y$10$59d10.5kWkr4rE/V1G51FeJs123PQqt8g1zSAtgr7ghraGow4dpi6','author',1,0,'2026-12-17 18:00:04'),(4,'Độc giả Mạch Tin','reader@machtin.test','$2y$10$ADR5Kj4gavFikrmP5cZ2xuAfHK4ExKgZjgYo0QYy2JML0ap5OR.1u','reader',1,0,'2026-12-17 18:00:04'),(5,'Lê Minh Anh','author2@machtin.test','$2y$10$gGQQpsFGNtqVybAmYUQAUut9RlRlJBUr9wxRsHsrOTDRYaaHWg4ZW','author',1,0,'2026-12-17 18:00:05'),(6,'Trần Thu Hà','author3@machtin.test','$2y$10$OnEs0GycwoGQnwuC333ZP.5Fqhqo9TIXi9isGq72Jmmz0tUOz7Aya','author',1,0,'2026-12-17 18:00:05'),(7,'Phạm Gia Bảo','reader2@machtin.test','$2y$10$vp9JiI/.Vet/3CFyvtv85uYaoKoKy5wL4syB0mAQ6v.utfsem2nyi','reader',1,0,'2026-12-17 18:00:05'),(8,'Ngô Thanh Vy','reader3@machtin.test','$2y$10$9Z6O2o7Eki88A6MP/TFNZ.TLSjEE6i2uJMkafiqzGMheg0cxSz2FW','reader',1,0,'2026-12-17 18:00:05');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `video_categories`
--

DROP TABLE IF EXISTS `video_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(75) NOT NULL,
  `linked_category_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `linked_category_id` (`linked_category_id`),
  CONSTRAINT `video_categories_ibfk_1` FOREIGN KEY (`linked_category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `video_categories`
--

LOCK TABLES `video_categories` WRITE;
/*!40000 ALTER TABLE `video_categories` DISABLE KEYS */;
INSERT INTO `video_categories` VALUES (1,'Thời sự',NULL),(2,'Công nghệ',1),(3,'Thể thao',NULL),(4,'Giải trí',NULL),(5,'Đời sống',2),(6,'Giáo dục',3);
/*!40000 ALTER TABLE `video_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `video_comments`
--

DROP TABLE IF EXISTS `video_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `video_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `body` varchar(1500) NOT NULL,
  `status` enum('pending','visible','hidden') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_video_comment` (`video_id`,`status`,`id`),
  KEY `ix_video_moderate` (`status`,`id`),
  KEY `user_id` (`user_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `video_comments_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`),
  CONSTRAINT `video_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `video_comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `video_comments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `video_comments`
--

LOCK TABLES `video_comments` WRITE;
/*!40000 ALTER TABLE `video_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `video_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `video_daily_views`
--

DROP TABLE IF EXISTS `video_daily_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_daily_views` (
  `day` date NOT NULL,
  `video_id` int unsigned NOT NULL,
  `total` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`day`,`video_id`),
  KEY `ix_video_daily` (`video_id`,`day`),
  CONSTRAINT `video_daily_views_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `video_daily_views`
--

LOCK TABLES `video_daily_views` WRITE;
/*!40000 ALTER TABLE `video_daily_views` DISABLE KEYS */;
/*!40000 ALTER TABLE `video_daily_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `video_reactions`
--

DROP TABLE IF EXISTS `video_reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_reactions` (
  `user_id` int unsigned NOT NULL,
  `video_id` int unsigned NOT NULL,
  `kind` enum('like','save') NOT NULL,
  PRIMARY KEY (`user_id`,`video_id`,`kind`),
  KEY `ix_video_reaction` (`video_id`,`kind`),
  CONSTRAINT `video_reactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `video_reactions_ibfk_2` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `video_reactions`
--

LOCK TABLES `video_reactions` WRITE;
/*!40000 ALTER TABLE `video_reactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `video_reactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `video_readers`
--

DROP TABLE IF EXISTS `video_readers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `video_readers` (
  `video_id` int unsigned NOT NULL,
  `viewer` char(64) NOT NULL,
  `seen_at` datetime NOT NULL,
  PRIMARY KEY (`video_id`,`viewer`),
  KEY `ix_video_seen` (`seen_at`),
  CONSTRAINT `video_readers_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `video_readers`
--

LOCK TABLES `video_readers` WRITE;
/*!40000 ALTER TABLE `video_readers` DISABLE KEYS */;
/*!40000 ALTER TABLE `video_readers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `videos` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_id` int unsigned NOT NULL,
  `category_id` int unsigned NOT NULL,
  `thumbnail_id` int unsigned DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `source` enum('upload','youtube') NOT NULL,
  `asset` varchar(40) NOT NULL,
  `duration` int unsigned DEFAULT NULL,
  `status` enum('draft','pending','published','scheduled','trash') NOT NULL DEFAULT 'draft',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `views` bigint unsigned NOT NULL DEFAULT '0',
  `publish_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_video_latest` (`status`,`publish_at` DESC,`id` DESC),
  KEY `ix_video_popular` (`status`,`views` DESC,`publish_at` DESC,`id` DESC),
  KEY `author_id` (`author_id`),
  KEY `category_id` (`category_id`),
  KEY `thumbnail_id` (`thumbnail_id`),
  CONSTRAINT `videos_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`),
  CONSTRAINT `videos_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `video_categories` (`id`),
  CONSTRAINT `videos_ibfk_3` FOREIGN KEY (`thumbnail_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
INSERT INTO `videos` VALUES (1,1,2,NULL,'Video minh hoa Mach Tin','Mau chuyen dong ky thuat de thu trinh phat.','upload','21712172171217217121721721712172.mp4',4,'published',1,0,'2026-12-17 18:00:05','2026-12-17 18:00:05','2026-12-17 18:00:05');
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 18:00:05

-- Trigger thông báo cho bản cài V2
-- Chạy riêng trong schema Mạch Tin đã được chọn. Bản phục hồi không tự bật lịch.
SET time_zone = '+07:00';
DELIMITER $$
CREATE TRIGGER IF NOT EXISTS machtin_scheduled_notice
AFTER UPDATE ON posts FOR EACH ROW
BEGIN
    IF OLD.status = 'scheduled' AND NEW.status = 'published' THEN
        INSERT INTO pro_events(channel,post_id,category_id,title,destination)
        VALUES ('reader',NEW.id,NEW.category_id,NEW.title,'article');
    END IF;
END$$
DELIMITER ;

SET time_zone='+07:00';
DELIMITER $$
CREATE TRIGGER IF NOT EXISTS machtin_scheduled_video_notice
AFTER UPDATE ON videos FOR EACH ROW
BEGIN
    IF OLD.status='scheduled' AND NEW.status='published' THEN
        INSERT INTO pro_events(channel,video_id,category_id,title,destination)
        SELECT 'reader',NEW.id,linked_category_id,CONCAT('Video: ',NEW.title),'watch'
        FROM video_categories WHERE id=NEW.category_id;
        INSERT INTO pro_events(channel,video_id,title,destination)
        VALUES ('cms',NEW.id,CONCAT('Video đã xuất bản: ',NEW.title),'video_edit');
    END IF;
END$$
DELIMITER ;
