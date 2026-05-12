-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: hospital_management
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
-- Table structure for table `ambulance`
--

DROP TABLE IF EXISTS `ambulance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ambulance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ambulance_number` varchar(50) NOT NULL,
  `registration_number` varchar(50) NOT NULL,
  `status` enum('Available','Busy','Maintenance') DEFAULT 'Available',
  `equipment` text DEFAULT NULL,
  `capacity` int(11) DEFAULT 2,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `ambulance_number` (`ambulance_number`),
  UNIQUE KEY `registration_number` (`registration_number`),
  KEY `idx_status` (`status`),
  KEY `idx_number` (`ambulance_number`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ambulance`
--

LOCK TABLES `ambulance` WRITE;
/*!40000 ALTER TABLE `ambulance` DISABLE KEYS */;
INSERT INTO `ambulance` VALUES (1,'AMB-001','DH-01-AB-0001','Busy','Oxygen, Stretcher, First Aid Kit, Defibrillator, Monitor',2,NULL,'2026-05-04 11:15:47'),(2,'AMB-002','DH-01-AB-0002','Available','Oxygen, Stretcher, First Aid Kit, Suction Device',2,NULL,'2026-05-04 11:15:47'),(3,'AMB-003','DH-01-AB-0003','Available','Oxygen, Stretcher, First Aid Kit, Defibrillator',2,NULL,'2026-05-04 11:15:47'),(5,'234','DH-2e3','Available','Oxygen',2,NULL,'2026-05-04 11:30:53');
/*!40000 ALTER TABLE `ambulance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ambulance_driver`
--

DROP TABLE IF EXISTS `ambulance_driver`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ambulance_driver` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `ambulance_id` int(11) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `license_number` (`license_number`),
  KEY `idx_available` (`is_available`),
  KEY `idx_ambulance` (`ambulance_id`),
  CONSTRAINT `ambulance_driver_ibfk_1` FOREIGN KEY (`ambulance_id`) REFERENCES `ambulance` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ambulance_driver`
--

LOCK TABLES `ambulance_driver` WRITE;
/*!40000 ALTER TABLE `ambulance_driver` DISABLE KEYS */;
INSERT INTO `ambulance_driver` VALUES (1,'Ahmed Khan','01712345678','DL0012345',1,1,'2026-05-04 11:15:47'),(2,'Karim Hassan','01812345678','DL0012346',2,1,'2026-05-04 11:15:47'),(3,'Fatima Ali','01912345678','DL0012347',3,1,'2026-05-04 11:15:47'),(4,'Rashed Ahmad','01612345678','DL0012348',NULL,1,'2026-05-04 11:15:47'),(5,'Test Driver 9002','01700009002','DLTEST9002',NULL,1,'2026-05-04 11:28:38'),(6,'Halim','01343564872','Dhesh',2,0,'2026-05-04 11:31:56');
/*!40000 ALTER TABLE `ambulance_driver` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ambulance_request`
--

DROP TABLE IF EXISTS `ambulance_request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ambulance_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `ambulance_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup_location` varchar(500) NOT NULL,
  `destination_location` varchar(500) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Requested','Assigned','Dispatched','In_Transit','Arrived','Completed','Cancelled') DEFAULT 'Requested',
  `priority` enum('Normal','Urgent','Emergency') DEFAULT 'Normal',
  `pickup_time` datetime DEFAULT NULL,
  `completion_time` datetime DEFAULT NULL,
  `estimated_arrival_time` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`patient_id`),
  KEY `idx_status` (`status`),
  KEY `idx_ambulance` (`ambulance_id`),
  KEY `idx_driver` (`driver_id`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `ambulance_request_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `ambulance_request_ibfk_2` FOREIGN KEY (`ambulance_id`) REFERENCES `ambulance` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ambulance_request_ibfk_3` FOREIGN KEY (`driver_id`) REFERENCES `ambulance_driver` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ambulance_request`
--

LOCK TABLES `ambulance_request` WRITE;
/*!40000 ALTER TABLE `ambulance_request` DISABLE KEYS */;
INSERT INTO `ambulance_request` VALUES (1,3,1,6,'Chittagong Medical College','Parkview Hospital','leg broken','Assigned','Normal',NULL,NULL,'2026-05-04 17:46:37',NULL,'2026-05-04 11:34:07','2026-05-04 11:36:37'),(2,4,NULL,NULL,'Chittagong Medical College','Parkview Hospital','Leg broken','Requested','Urgent',NULL,NULL,NULL,NULL,'2026-05-04 12:21:23','2026-05-04 12:21:23');
/*!40000 ALTER TABLE `ambulance_request` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointment`
--

DROP TABLE IF EXISTS `appointment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `requested_datetime` datetime NOT NULL,
  `scheduled_datetime` datetime DEFAULT NULL,
  `status` enum('Pending','Accepted','Rejected','Completed') DEFAULT 'Pending',
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`patient_id`),
  KEY `idx_doctor` (`doctor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_scheduled` (`scheduled_datetime`),
  CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment`
--

LOCK TABLES `appointment` WRITE;
/*!40000 ALTER TABLE `appointment` DISABLE KEYS */;
INSERT INTO `appointment` VALUES (1,3,2,'2026-05-04 19:38:00','2026-05-04 19:38:00','Completed','Fever and Headache','2026-05-04 11:38:56'),(2,4,2,'2026-05-06 18:20:00','2026-05-06 18:20:00','Accepted','cough','2026-05-04 12:20:53'),(3,5,2,'2026-05-07 01:19:00',NULL,'Pending','SASAS','2026-05-05 19:19:05');
/*!40000 ALTER TABLE `appointment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor`
--

DROP TABLE IF EXISTS `doctor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctor` (
  `user_id` int(11) NOT NULL,
  `doctor_ref` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `specialization` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `verified_by_admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `doctor_ref` (`doctor_ref`),
  KEY `idx_verified` (`verified_by_admin`),
  KEY `idx_specialization` (`specialization`),
  CONSTRAINT `doctor_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor`
--

LOCK TABLES `doctor` WRITE;
/*!40000 ALTER TABLE `doctor` DISABLE KEYS */;
INSERT INTO `doctor` VALUES (2,'DR1777893429713','Dr mawa','mawa321@gmail.com','Pulmonologist','01313272712',1),(6,'DR1778009227358','turza','turza45@gmail.com','Gastroenterologist','+8801854603003',1);
/*!40000 ALTER TABLE `doctor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_report`
--

DROP TABLE IF EXISTS `lab_report`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lab_report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `uploaded_by_admin_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `report_type` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `uploaded_by_admin_id` (`uploaded_by_admin_id`),
  KEY `idx_patient` (`patient_id`),
  CONSTRAINT `lab_report_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `lab_report_ibfk_2` FOREIGN KEY (`uploaded_by_admin_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_report`
--

LOCK TABLES `lab_report` WRITE;
/*!40000 ALTER TABLE `lab_report` DISABLE KEYS */;
INSERT INTO `lab_report` VALUES (1,3,1,'lab_reports/69f8882b4a886_1777895467.jpg','blood test','shhhdj','2026-05-04 11:51:07');
/*!40000 ALTER TABLE `lab_report` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medicine`
--

DROP TABLE IF EXISTS `medicine`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `medicine` (
  `medicine_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `generic_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`medicine_id`),
  KEY `idx_name` (`name`),
  KEY `idx_generic` (`generic_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medicine`
--

LOCK TABLES `medicine` WRITE;
/*!40000 ALTER TABLE `medicine` DISABLE KEYS */;
INSERT INTO `medicine` VALUES (1,'Paracetamol 500mg','Paracetamol','Pain reliever and fever reducer'),(2,'Amoxicillin 250mg','Amoxicillin','Antibiotic for bacterial infections'),(3,'Ibuprofen 400mg','Ibuprofen','Anti-inflammatory and pain reliever'),(4,'Omeprazole 20mg','Omeprazole','Reduces stomach acid production'),(5,'Cetirizine 10mg','Cetirizine','Antihistamine for allergies'),(6,'Metformin 500mg','Metformin','Diabetes medication'),(7,'Aspirin 75mg','Acetylsalicylic Acid','Blood thinner and pain reliever'),(8,'Azithromycin 500mg','Azithromycin','Antibiotic for various infections'),(9,'Pantoprazole 40mg','Pantoprazole','Proton pump inhibitor'),(10,'Losartan 50mg','Losartan','Blood pressure medication');
/*!40000 ALTER TABLE `medicine` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification`
--

DROP TABLE IF EXISTS `notification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `related_type` varchar(50) DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_read` (`is_read`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `notification_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification`
--

LOCK TABLES `notification` WRITE;
/*!40000 ALTER TABLE `notification` DISABLE KEYS */;
INSERT INTO `notification` VALUES (1,1,'ambulance_request','New ambulance request - Priority: Normal','ambulance_request',1,0,'2026-05-04 11:34:07'),(2,2,'verification_update','Your account has been verified. You can now accept appointments.',NULL,NULL,1,'2026-05-04 11:35:34'),(3,3,'ambulance_assigned','Ambulance assigned to your request','ambulance_request',1,0,'2026-05-04 11:36:37'),(4,2,'appointment_request','New appointment request from patient','appointment',1,1,'2026-05-04 11:38:56'),(5,3,'appointment_accepted','Your appointment has been accepted for 2026-05-04 19:38:00','appointment',1,0,'2026-05-04 11:46:24'),(6,2,'appointment_accepted','You accepted an appointment scheduled for 2026-05-04 19:38:00','appointment',1,1,'2026-05-04 11:46:24'),(7,3,'lab_report_uploaded','A new blood test report has been uploaded','lab_report',1,0,'2026-05-04 11:51:07'),(8,3,'prescription_created','A new prescription has been created for you','prescription',1,0,'2026-05-04 11:54:07'),(9,3,'order_created','Your order #1 has been placed successfully','order',1,0,'2026-05-04 11:56:30'),(10,3,'order_created','Your order #2 has been placed successfully','order',2,0,'2026-05-04 12:14:33'),(11,2,'appointment_request','New appointment request from patient','appointment',2,0,'2026-05-04 12:20:53'),(12,1,'ambulance_request','New ambulance request - Priority: Urgent','ambulance_request',2,0,'2026-05-04 12:21:23'),(13,4,'appointment_accepted','Your appointment has been accepted for 2026-05-06 18:20:00','appointment',2,0,'2026-05-04 12:22:09'),(14,2,'appointment_accepted','You accepted an appointment scheduled for 2026-05-06 18:20:00','appointment',2,0,'2026-05-04 12:22:09'),(15,4,'prescription_created','A new prescription has been created for you','prescription',2,0,'2026-05-04 12:23:30'),(16,2,'appointment_request','New appointment request from patient','appointment',3,0,'2026-05-05 19:19:05'),(17,6,'verification_update','Your account has been verified. You can now accept appointments.',NULL,NULL,0,'2026-05-05 19:27:51');
/*!40000 ALTER TABLE `notification` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `status` enum('Pending','Confirmed','Dispatched','Delivered','Cancelled') DEFAULT 'Pending',
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`order_id`),
  KEY `idx_patient` (`patient_id`),
  KEY `idx_shop` (`shop_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `order_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `order_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order`
--

LOCK TABLES `order` WRITE;
/*!40000 ALTER TABLE `order` DISABLE KEYS */;
INSERT INTO `order` VALUES (1,3,1,'Pending',70.00,'2026-05-04 11:56:30'),(2,3,1,'Pending',70.00,'2026-05-04 12:14:33');
/*!40000 ALTER TABLE `order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_item`
--

DROP TABLE IF EXISTS `order_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `medicine_id` (`medicine_id`),
  KEY `idx_order` (`order_id`),
  CONSTRAINT `order_item_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_item_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicine` (`medicine_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_item`
--

LOCK TABLES `order_item` WRITE;
/*!40000 ALTER TABLE `order_item` DISABLE KEYS */;
INSERT INTO `order_item` VALUES (1,1,3,7,10.00),(2,2,3,7,10.00);
/*!40000 ALTER TABLE `order_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patient`
--

DROP TABLE IF EXISTS `patient`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `patient` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `patient_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patient`
--

LOCK TABLES `patient` WRITE;
/*!40000 ALTER TABLE `patient` DISABLE KEYS */;
INSERT INTO `patient` VALUES (3,'Nafisa','Female','2026-05-06','01452673882','chittagong'),(4,'Anan','Female','2026-05-06','01452673883','Chittagong'),(5,'tanvir','Male','2026-05-13','+8801854603003','Dhaka'),(7,'Jannatul Mawa','Female','2026-05-07','01824990256','Bahaddarhat,Chittagong');
/*!40000 ALTER TABLE `patient` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription`
--

DROP TABLE IF EXISTS `prescription`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` int(11) DEFAULT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `type` enum('online','offline') NOT NULL,
  `notes` text DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_patient` (`patient_id`),
  KEY `idx_doctor` (`doctor_id`),
  KEY `idx_appointment` (`appointment_id`),
  CONSTRAINT `prescription_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`id`) ON DELETE SET NULL,
  CONSTRAINT `prescription_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription`
--

LOCK TABLES `prescription` WRITE;
/*!40000 ALTER TABLE `prescription` DISABLE KEYS */;
INSERT INTO `prescription` VALUES (1,NULL,3,2,'online','You should take medicine as per written.',NULL,'2026-05-04 11:54:07'),(2,NULL,4,2,'online','Take medicine in time',NULL,'2026-05-04 12:23:30');
/*!40000 ALTER TABLE `prescription` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_item`
--

DROP TABLE IF EXISTS `prescription_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prescription_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `dosage` varchar(100) NOT NULL,
  `frequency` varchar(100) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medicine_id` (`medicine_id`),
  KEY `idx_prescription` (`prescription_id`),
  CONSTRAINT `prescription_item_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescription` (`id`) ON DELETE CASCADE,
  CONSTRAINT `prescription_item_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicine` (`medicine_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_item`
--

LOCK TABLES `prescription_item` WRITE;
/*!40000 ALTER TABLE `prescription_item` DISABLE KEYS */;
INSERT INTO `prescription_item` VALUES (1,1,3,'500mg','twice daily',7,''),(2,2,3,'600 mg','Once daily',7,'');
/*!40000 ALTER TABLE `prescription_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shop`
--

DROP TABLE IF EXISTS `shop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shop` (
  `shop_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`shop_id`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shop`
--

LOCK TABLES `shop` WRITE;
/*!40000 ALTER TABLE `shop` DISABLE KEYS */;
INSERT INTO `shop` VALUES (1,'Medicine Shop','01543564324','Chittagong',1,'2026-05-04 11:49:25');
/*!40000 ALTER TABLE `shop` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shop_inventory`
--

DROP TABLE IF EXISTS `shop_inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shop_inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `shop_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_shop_medicine` (`shop_id`,`medicine_id`),
  KEY `idx_shop` (`shop_id`),
  KEY `idx_medicine` (`medicine_id`),
  CONSTRAINT `shop_inventory_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shop` (`shop_id`) ON DELETE CASCADE,
  CONSTRAINT `shop_inventory_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicine` (`medicine_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shop_inventory`
--

LOCK TABLES `shop_inventory` WRITE;
/*!40000 ALTER TABLE `shop_inventory` DISABLE KEYS */;
INSERT INTO `shop_inventory` VALUES (1,1,3,76,10.00),(2,1,9,60,70.00);
/*!40000 ALTER TABLE `shop_inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` enum('admin','doctor','patient') NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','admin@hospital.com','$2y$10$lFkLZFh4jv0lvTr/Eb7hLeFrzm69E3ql2WEUbRlRLKKNuNhM3h2gy','2026-05-04 11:15:47',1),(2,'doctor','mawa321@gmail.com','$2y$10$8yOqfWVtjLtex2LPDWaPJO8cqmXn0jeLoB4SFIfl5dbFbQmKbBxZS','2026-05-04 11:17:09',1),(3,'patient','nafisa321@gmail.com','$2y$10$etRPBSypu/ee1uSnpdQFP.H8jWsoTZAmyQlQO8N/U3ZUL1Lt05ChO','2026-05-04 11:18:23',1),(4,'patient','anan321@gmail.com','$2y$10$sRCyU1keUT6RYQbMM/cXqObWhogHkzttEQYW6U1TZAfIJ5jSL/VOq','2026-05-04 12:19:50',1),(5,'patient','mdtanvirulislam45@gmail.com','$2y$10$0VPxXJbAvO7PXQlb.Am5Rezms/uXzEUYcsiRyYLv7GZLyrZhTkHjC','2026-05-05 19:18:28',1),(6,'doctor','turza45@gmail.com','$2y$10$VJ3ykn3kRCXR4/A3MMscZOclxgdI87B4m1X7fyJj4aK.ejwQUC/vq','2026-05-05 19:27:07',1),(7,'patient','mawaj725@gmail.com','$2y$10$AEhu63PDuZzNUXS8lCdgoOS3w822CMfQlUdMxwx2oi9dY29TpCA1S','2026-05-05 19:36:22',1);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-06  2:13:27
