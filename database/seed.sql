-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: sanalcarsi
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Elektronik'),(2,'Giyim'),(3,'Kozmetik'),(4,'Spor');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'HOSGELDIN10','percent',10.00),(2,'INDIRIM50','fixed',50.00);
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,2,'Uzun Kollu Siyah Ti┼ş├Ârt',420.00,2,'M'),(2,2,5,'Kablosuz Kulak ─░├ği Kulakl─▒k',1850.00,1,'Beyaz');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'Sfa52b698509e',4,2,840.00,84.00,756.00,'Haz─▒rlan─▒yor','HOSGELDIN10','2026-12-14 17:20:16'),(2,'Sfa52b698509e',4,3,1850.00,185.00,1665.00,'Haz─▒rlan─▒yor','HOSGELDIN10','2026-12-14 17:20:16');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,'Adidas Handball Spezial Bordo Ayakkab─▒','Spor',3499.99,10,'Klasik tasar─▒m, bordo s├╝et ve mavi ┼şerit detayl─▒ ikonik spor ayakkab─▒. Renk: Bordo - Mavi.','/uploads/products/ayakkabi.jpg','[\"38\", \"39\", \"40\", \"41\", \"42\", \"43\", \"44\"]','Numara','[]','[]','2026-12-14 17:20:16'),(2,2,'Uzun Kollu Siyah Ti┼ş├Ârt','Giyim',420.00,23,'┼Ş─▒k ve rahat kesim g├╝nl├╝k siyah kad─▒n ti┼ş├Ârt. %100 pamuklu kuma┼ş. Renk: Siyah.','/uploads/products/tisort.jpg','[\"XS\", \"S\", \"M\", \"L\", \"XL\"]','Beden','[]','[]','2026-12-14 17:20:16'),(3,2,'Kayd─▒rmaz Profesyonel Yoga Mat─▒','Spor',350.00,40,'Evde ve spor salonunda pilates, yoga ve fitness i├ğin uygun kayd─▒rmaz mavi mat.','/uploads/products/yoga-mati.webp','[\"Mavi\", \"Mor\", \"Siyah\"]','Renk','[]','[]','2026-12-14 17:20:16'),(4,2,'Nemlendirici Krem','Kozmetik',1220.00,15,'Cildi derinlemesine nemlendiren ve besleyen g├╝nl├╝k bak─▒m kremi.','/uploads/products/45ce513a3f49e300c15c554b.jpg','[]','','[]','[]','2026-12-14 17:20:16'),(5,3,'Kablosuz Kulak ─░├ği Kulakl─▒k','Elektronik',1850.00,19,'Y├╝ksek ses kalitesi ve aktif g├╝r├╝lt├╝ engelleme ├Âzellikli beyaz kablosuz kulakl─▒k.','/uploads/products/kulaklik.jpg','[\"Beyaz\", \"Siyah\"]','Renk','[]','[]','2026-12-14 17:20:16'),(6,3,'Ak─▒ll─▒ Saat','Elektronik',27000.00,5,'Geli┼şmi┼ş sa─şl─▒k ve spor takibi ├Âzellikli ak─▒ll─▒ saat.','/uploads/products/263ba1335703bc2d0925155e.jpg','[\"Siyah\", \"G├╝m├╝┼ş\"]','Renk','[]','[]','2026-12-14 17:20:16'),(7,3,'Kablolu Dijital G├Âstergeli Powerbank','Elektronik',890.00,35,'H─▒zl─▒ ┼şarj destekli, dahili kablolu ve LED dijital g├Âstergeli ta┼ş─▒nabilir ┼şarj cihaz─▒.','/uploads/products/powerbank.jpg','[\"A├ğ─▒k Mavi\", \"Siyah\", \"Beyaz\"]','Renk','[]','[]','2026-12-14 17:20:16'),(8,3,'RGB I┼ş─▒kl─▒ Mekanik Oyuncu Klavyesi (SON 1 ADET)','Elektronik',950.00,1,'Bilek destekli, ├ğok renkli ayd─▒nlatmal─▒ mekanik hisli oyuncu klavyesi.','/uploads/products/klavye.jpg','[\"Siyah (RGB)\", \"Beyaz (RGB)\"]','Renk','[\"Beyaz (RGB)\"]','[]','2026-12-14 17:20:16'),(9,3,'G├╝r├╝lt├╝ ├ûnleyici Bluetooth Kulak ├£st├╝ Kulakl─▒k (T├£KEND─░)','Elektronik',2499.00,0,'Y├╝ksek ├ğ├Âz├╝n├╝rl├╝kl├╝ Hi-Res ses kalitesi, hibrit aktif g├╝r├╝lt├╝ engelleme (ANC) ve 40 saate varan pil ├Âmr├╝ sunan kablosuz kulak ├╝st├╝ kulakl─▒k.','/uploads/products/kulaklik.jpg','[\"Siyah\", \"G├╝m├╝┼ş Gri\", \"Gece Mavisi\"]','Renk','[\"Siyah\", \"G├╝m├╝┼ş Gri\", \"Gece Mavisi\"]','[]','2026-12-14 17:20:16');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Y├Ânetici','admin@demo.com','$2y$10$hgH9bRRP.NOvSE5LQ4/tV.ZymLifFr0hZB8PnXr.B7kEzd7KWMX6i','admin','2026-12-14 17:20:16'),(2,'Ahmet\'in Ma─şazas─▒','satici1@demo.com','$2y$10$hgH9bRRP.NOvSE5LQ4/tV.ZymLifFr0hZB8PnXr.B7kEzd7KWMX6i','seller','2026-12-14 17:20:16'),(3,'Teknolojik Ev','satici2@demo.com','$2y$10$hgH9bRRP.NOvSE5LQ4/tV.ZymLifFr0hZB8PnXr.B7kEzd7KWMX6i','seller','2026-12-14 17:20:16'),(4,'Demo Al─▒c─▒','alici@demo.com','$2y$10$hgH9bRRP.NOvSE5LQ4/tV.ZymLifFr0hZB8PnXr.B7kEzd7KWMX6i','buyer','2026-12-14 17:20:16'),(5,'─░kinci Al─▒c─▒','alici2@demo.com','$2y$10$hgH9bRRP.NOvSE5LQ4/tV.ZymLifFr0hZB8PnXr.B7kEzd7KWMX6i','buyer','2026-12-14 17:20:16');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-14 20:20:16