-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ct206h_nganhang
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `giaodich`
--

DROP TABLE IF EXISTS `giaodich`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `giaodich` (
  `MaGD` int(11) NOT NULL AUTO_INCREMENT,
  `SoTKGui` varchar(20) DEFAULT NULL,
  `SoTKNhan` varchar(20) DEFAULT NULL,
  `LoaiGD` enum('NapTien','RutTien','ChuyenTien') NOT NULL,
  `SoTien` decimal(15,2) NOT NULL,
  `PhiGD` decimal(15,2) DEFAULT 0.00,
  `NgayGD` datetime DEFAULT current_timestamp(),
  `NoiDung` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`MaGD`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `giaodich`
--

LOCK TABLES `giaodich` WRITE;
/*!40000 ALTER TABLE `giaodich` DISABLE KEYS */;
INSERT INTO `giaodich` VALUES (1,NULL,'1001','NapTien',10000000.00,0.00,'2026-12-02 16:44:49','Nap tien khoi tao tai khoan'),(2,'1001','1002','ChuyenTien',500000.00,0.00,'2026-12-02 16:44:49','Chuyen tien hoc phi'),(3,NULL,'1004','NapTien',500000.00,0.00,'2026-12-02 16:48:11','Nap tien tai quay/ATM'),(4,'1002','1001','ChuyenTien',100000.00,5000.00,'2026-12-02 16:50:57','Chuyen tien ATM');
/*!40000 ALTER TABLE `giaodich` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `khachhang`
--

DROP TABLE IF EXISTS `khachhang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `khachhang` (
  `MaKH` int(11) NOT NULL AUTO_INCREMENT,
  `HoTen` varchar(100) NOT NULL,
  `CCCD` varchar(20) NOT NULL,
  `SoDienThoai` varchar(15) NOT NULL,
  PRIMARY KEY (`MaKH`),
  UNIQUE KEY `CCCD` (`CCCD`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `khachhang`
--

LOCK TABLES `khachhang` WRITE;
/*!40000 ALTER TABLE `khachhang` DISABLE KEYS */;
INSERT INTO `khachhang` VALUES (1,'Nguyen Van An','092206001111','0901234567'),(2,'Tran Thi Bich','092206002222','0912345678'),(3,'Le Hoang Nam','092206003333','0987654321'),(4,'PHAM HUU DANH','2408987','0939484970');
/*!40000 ALTER TABLE `khachhang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `taikhoan`
--

DROP TABLE IF EXISTS `taikhoan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `taikhoan` (
  `SoTK` varchar(20) NOT NULL,
  `MaKH` int(11) NOT NULL,
  `LoaiTK` enum('Thuong','VIP') DEFAULT 'Thuong',
  `SoDu` decimal(15,2) NOT NULL DEFAULT 0.00,
  `TrangThai` enum('HoatDong','BiKhoa') DEFAULT 'HoatDong',
  PRIMARY KEY (`SoTK`),
  KEY `MaKH` (`MaKH`),
  CONSTRAINT `taikhoan_ibfk_1` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `taikhoan`
--

LOCK TABLES `taikhoan` WRITE;
/*!40000 ALTER TABLE `taikhoan` DISABLE KEYS */;
INSERT INTO `taikhoan` VALUES ('1001',1,'VIP',10100000.00,'HoatDong'),('1002',2,'Thuong',2895000.00,'HoatDong'),('1003',3,'Thuong',500000.00,'HoatDong'),('1004',4,'Thuong',1500000.00,'HoatDong');
/*!40000 ALTER TABLE `taikhoan` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_KiemTraSoDu_BeforeUpdate
        BEFORE UPDATE ON TaiKhoan
        FOR EACH ROW
        BEGIN
            IF NEW.SoDu < 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So du tai khoan khong duoc phep am!';
            END IF;
        END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Dumping routines for database 'ct206h_nganhang'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_TinhPhiGiaoDich` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_TinhPhiGiaoDich`(p_LoaiTK VARCHAR(10), p_SoTien DECIMAL(15,2)) RETURNS decimal(15,2)
    DETERMINISTIC
BEGIN
            IF p_LoaiTK = 'VIP' THEN
                RETURN 0;
            ELSE
                RETURN 5000;
            END IF;
        END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_ChuyenTien` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_ChuyenTien`(
        IN p_SoTKGui VARCHAR(20),
        IN p_SoTKNhan VARCHAR(20),
        IN p_SoTien DECIMAL(15,2),
        IN p_NoiDung VARCHAR(255)
    )
BEGIN
            DECLARE v_TrangThaiGui VARCHAR(20);
            DECLARE v_TrangThaiNhan VARCHAR(20);
            DECLARE v_LoaiTKGui VARCHAR(10);
            DECLARE v_Phi DECIMAL(15,2);
            DECLARE EXIT HANDLER FOR SQLEXCEPTION
            BEGIN
                ROLLBACK;
                RESIGNAL;
            END;

            IF p_SoTKGui = p_SoTKNhan THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Khong the chuyen tien cho chinh minh!';
            END IF;

            SELECT TrangThai, LoaiTK INTO v_TrangThaiGui, v_LoaiTKGui FROM TaiKhoan WHERE SoTK = p_SoTKGui;
            SELECT TrangThai INTO v_TrangThaiNhan FROM TaiKhoan WHERE SoTK = p_SoTKNhan;

            IF v_TrangThaiGui IS NULL OR v_TrangThaiNhan IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan gui hoac nhan khong ton tai!';
            ELSEIF v_TrangThaiGui = 'BiKhoa' OR v_TrangThaiNhan = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mot trong hai tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien chuyen phai lon hon 0!';
            END IF;

            SET v_Phi = fn_TinhPhiGiaoDich(v_LoaiTKGui, p_SoTien);

            START TRANSACTION;
                UPDATE TaiKhoan SET SoDu = SoDu - (p_SoTien + v_Phi) WHERE SoTK = p_SoTKGui;
                UPDATE TaiKhoan SET SoDu = SoDu + p_SoTien WHERE SoTK = p_SoTKNhan;
                INSERT INTO GiaoDich(SoTKGui, SoTKNhan, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTKGui, p_SoTKNhan, 'ChuyenTien', p_SoTien, v_Phi, p_NoiDung);
            COMMIT;
        END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_NapTien` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_NapTien`(IN p_SoTK VARCHAR(20), IN p_SoTien DECIMAL(15,2))
BEGIN
            DECLARE v_TrangThai VARCHAR(20);
            SELECT TrangThai INTO v_TrangThai FROM TaiKhoan WHERE SoTK = p_SoTK;
            IF v_TrangThai IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tai khoan khong ton tai!';
            ELSEIF v_TrangThai = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien nap phai lon hon 0!';
            ELSE
                UPDATE TaiKhoan SET SoDu = SoDu + p_SoTien WHERE SoTK = p_SoTK;
                INSERT INTO GiaoDich(SoTKNhan, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTK, 'NapTien', p_SoTien, 0, 'Nap tien tai quay/ATM');
            END IF;
        END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_RutTien` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_RutTien`(IN p_SoTK VARCHAR(20), IN p_SoTien DECIMAL(15,2))
BEGIN
            DECLARE v_TrangThai VARCHAR(20);
            DECLARE v_LoaiTK VARCHAR(10);
            DECLARE v_Phi DECIMAL(15,2);
            SELECT TrangThai, LoaiTK INTO v_TrangThai, v_LoaiTK FROM TaiKhoan WHERE SoTK = p_SoTK;
            IF v_TrangThai IS NULL THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tai khoan khong ton tai!';
            ELSEIF v_TrangThai = 'BiKhoa' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tai khoan dang bi khoa!';
            ELSEIF p_SoTien <= 0 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'So tien rut phai lon hon 0!';
            ELSE
                SET v_Phi = fn_TinhPhiGiaoDich(v_LoaiTK, p_SoTien);
                UPDATE TaiKhoan SET SoDu = SoDu - (p_SoTien + v_Phi) WHERE SoTK = p_SoTK;
                INSERT INTO GiaoDich(SoTKGui, LoaiGD, SoTien, PhiGD, NoiDung)
                VALUES(p_SoTK, 'RutTien', p_SoTien, v_Phi, 'Rut tien ATM');
            END IF;
        END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-02 19:16:10
