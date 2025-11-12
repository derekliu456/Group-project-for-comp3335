-- MySQL dump 10.13  Distrib 8.0.23, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: MY_DATABASE
-- ------------------------------------------------------
-- Server version	8.0.32

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `Appointments`
--

DROP TABLE IF EXISTS `Appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Appointments` (
  `appointment_id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `appointment_date` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`appointment_id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `Appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Appointments`
--

LOCK TABLES `Appointments` WRITE;
/*!40000 ALTER TABLE `Appointments` DISABLE KEYS */;
INSERT INTO `Appointments` VALUES (1,1,'2023-11-15 10:00:00','Scheduled'),(2,2,'2023-11-16 10:30:00','Scheduled'),(3,3,'2023-11-17 14:00:00','Scheduled'),(4,4,'2023-11-18 11:15:00','Scheduled'),(5,1,'2023-11-20 08:30:00','Scheduled'),(6,2,'2023-11-21 15:30:00','Scheduled'),(7,3,'2023-11-22 10:00:00','Scheduled'),(8,4,'2023-11-23 12:45:00','Scheduled'),(9,1,'2023-11-25 09:30:00','Scheduled'),(10,2,'2023-11-26 14:45:00','Scheduled'),(11,3,'2023-11-27 11:00:00','Scheduled'),(12,4,'2023-11-28 12:30:00','Scheduled'),(13,1,'2023-11-30 10:45:00','Scheduled'),(14,2,'2023-12-01 13:00:00','Scheduled'),(15,3,'2023-12-02 16:30:00','Scheduled'),(16,4,'2023-12-03 09:15:00','Scheduled'),(17,3,'2024-01-03 09:19:00','Scheduled'),(18,2,'2024-01-09 09:19:00','Scheduled'),(19,1,'2023-11-01 13:53:00','Scheduled'),(20,2,'2023-11-30 13:54:00','Scheduled'),(21,2,'2023-11-30 13:54:00','Scheduled');
/*!40000 ALTER TABLE `Appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Billing`
--

DROP TABLE IF EXISTS `Billing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Billing` (
  `billing_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `billed_amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'Pending',
  `insurance_claim_status` varchar(255) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`billing_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `Billing_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `Orders` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Billing`
--

LOCK TABLES `Billing` WRITE;
/*!40000 ALTER TABLE `Billing` DISABLE KEYS */;
INSERT INTO `Billing` VALUES (2,6,50.00,'Paid','Approved'),(3,5,30.00,'Pending','Pending'),(4,3,80.00,'Paid','Denied'),(5,4,150.00,'Pending','Pending');
/*!40000 ALTER TABLE `Billing` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `InsuranceCompany`
--

DROP TABLE IF EXISTS `InsuranceCompany`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `InsuranceCompany` (
  `insurance_company_id` int NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  PRIMARY KEY (`insurance_company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `InsuranceCompany`
--

LOCK TABLES `InsuranceCompany` WRITE;
/*!40000 ALTER TABLE `InsuranceCompany` DISABLE KEYS */;
INSERT INTO `InsuranceCompany` VALUES (1,'Insurance Company A','info@insurancecompanya.com','123-456-7890'),(2,'Insurance Company B','info@insurancecompanyb.com','987-654-3210');
/*!40000 ALTER TABLE `InsuranceCompany` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `InsurancePlan`
--

DROP TABLE IF EXISTS `InsurancePlan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `InsurancePlan` (
  `insurance_plan_id` int NOT NULL AUTO_INCREMENT,
  `insurance_number` varchar(255) NOT NULL,
  `insurance_company_id` int NOT NULL,
  `patient_id` int NOT NULL,
  PRIMARY KEY (`insurance_plan_id`),
  KEY `insurance_company_id` (`insurance_company_id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `InsurancePlan_ibfk_1` FOREIGN KEY (`insurance_company_id`) REFERENCES `InsuranceCompany` (`insurance_company_id`),
  CONSTRAINT `InsurancePlan_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `InsurancePlan`
--

LOCK TABLES `InsurancePlan` WRITE;
/*!40000 ALTER TABLE `InsurancePlan` DISABLE KEYS */;
INSERT INTO `InsurancePlan` VALUES (1,'Ins-123',1,1),(2,'Ins-456',2,2),(3,'Ins-789',1,3),(4,'Ins-012',2,4);
/*!40000 ALTER TABLE `InsurancePlan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `LoginCredential`
--

DROP TABLE IF EXISTS `LoginCredential`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `LoginCredential` (
  `login_credentials` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `encryption_key` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `create_user_time` datetime NOT NULL,
  `last_login_time` datetime DEFAULT NULL,
  `role` varchar(255) NOT NULL,
  PRIMARY KEY (`login_credentials`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `LoginCredential`
--

LOCK TABLES `LoginCredential` WRITE;
/*!40000 ALTER TABLE `LoginCredential` DISABLE KEYS */;
INSERT INTO `LoginCredential` VALUES (1,'bob','$2y$10$TmOQgPy/ctapxd7xNVpWGemwGdJ3YPp71UoDXykq6xW2T3lMlEutO','z8TSEoIKqH82vleGbMgAYQ0y5TWmArc0QXM9aQeqE9T3CofBWnkZT1B3Q2qZ3tWz5VL+eCZROcpg09qrxlqL+OI+9+HRQpmk/lAhuqves23vQl5f2CTLBShQLQwHguNZjxLBcWV7nLOdAeQhSxG34h8c0ZVynHGoYCP9xVSJ0IKCeWftVFkUzHvzwoQRugWf','2023-11-13 12:00:00',NULL,'patient'),(2,'john_li','$2y$10$T0bMq61hhBqyENy3klXSgeXoyJ7Co6Na3ONmpGnOh8XCakKMsvmM6','Ze6sghqaMmDWcWHNjaIRovvM296rjlQUC6LxDh6e/R4HDLhSAs76W33mGeyb93eGiaCQZGkD7IE409uAgSk2czJK/YePgHGszVT0hsLky3hvCqy8a8xYeIbfVm43GzUqv2/0KlRSHfaD3V/BaEh7amXS0WTF2ZfOPYcJVFczKTQ5UarTEOuZR/Rf9TA7J1PX','2023-11-13 12:15:00',NULL,'patient'),(3,'staff1_username','$2y$10$vDMmzIcEauNjN.f.JzThtumqbv4pHs579KB1M/wlwYwWMvUDuqKA2','pdD/CBYDNS6qn7YJxxAk7SbOwqfr/ifxujIGGuOMOTDAup5XjuaUPyMxq2P36MwzkkO7FEeVvVHUP/DJWweROr1lea2mlHv5DyAD2MNhUtnIg6VhEK+gRrRa5ztO0bIap+1+1EALOXGv/K0ZIDtIfsBaAMJ6bviom/P0vku+VQdhqLvMoivFbyOw2m/isADQ','2023-11-13 12:30:00',NULL,'secretary'),(4,'ivan','$2y$10$cd9ehXWbAfHk5obf7z3UhOcpa6E48DVpGDU/LYaDjMPtP6oIz74gy','cDX8aOvh4hljyZo2Qis4EESp6cYSQ4x6h+1UFQSU4H5JLqxrdLZRA5SSBp67F7SBVOzUbrwI+yfsDic+UwRYKDwANpCx+zVTKDugwpG4EbgWxO59XAXlkRm/oVuJxv3UV/O3FTwh8TZDHLqPaIp2ITGCaca+otji0Rc2HNP1i7sxdQDomJnLEqBnSrP1lWtY','2023-11-13 12:45:00',NULL,'lab_staff'),(5,'john_doe','$2y$10$59Q3.QFQGtocJTFr7nYKFelnel4yI6AevOIutCdXbx6MZ52XC6H9u','BhKVOyArMnor5JZ8NLTZnlu7XRj0ydI9gbjObGxLjWyzkABIoNnY02+5MkGX7aACvRdXduuq1Lfdc/7FReuwqN02ZbefVOTDWMJ4LZ78EoVZi01WGqAyGqVKpKJSzCsc9SGD0c3Ew7cj8YZnvu5+avsyPKhoIQ7A6zfRonK9tfpbJBqaGaHBgixb/pUuhTl3','2023-11-15 12:00:00',NULL,'patient'),(6,'jane_smith','$2y$10$7YATPrn4pvElQ9w4/89y.OQKosjAVmw2h3rHz4/XAtDWLzU4IC3Zi','e5T3wyWZWvWAuykY+V9Bn/2JkbOsZGeUQfAeWAS39fZ/sslIcOFrKv1NIBqyC8yes3vwvgxHvp8bv6uAqgN4YVrQ00ZEI6PGYAQBnCamUxrGv7w5tmIdwPsTYCTnwKLBCXGEQ8RjQzyxvNE/dc9jvE5KMlBVY7NwUlPoXvOZ7cZeQEOi4v4QC/7Gb0mkigp5','2023-11-15 12:15:00',NULL,'patient');
/*!40000 ALTER TABLE `LoginCredential` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Orders`
--

DROP TABLE IF EXISTS `Orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int NOT NULL,
  `test_code` int NOT NULL,
  `ordering_physician` varchar(255) NOT NULL,
  `order_date` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`order_id`),
  KEY `patient_id` (`patient_id`),
  KEY `test_code` (`test_code`),
  CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `Patients` (`patient_id`),
  CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`test_code`) REFERENCES `TestsCatalog` (`test_code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Orders`
--

LOCK TABLES `Orders` WRITE;
/*!40000 ALTER TABLE `Orders` DISABLE KEYS */;
INSERT INTO `Orders` VALUES (3,1,1,'Dr. Smith','2023-11-18','Pending'),(4,2,2,'Dr. Johnson','2023-11-19','Pending'),(5,3,3,'Dr. Davis','2023-11-20','Completed'),(6,4,4,'Dr. Wilson','2023-11-21','Pending'),(7,1,2,'Dr. Wilson','2023-11-21','Pending');
/*!40000 ALTER TABLE `Orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Patients`
--

DROP TABLE IF EXISTS `Patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Patients` (
  `patient_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `date_of_birth` date NOT NULL,
  `phone` varbinary(255) NOT NULL,
  `HKID` varbinary(256) NOT NULL,
  `login_credentials_id` int NOT NULL,
  PRIMARY KEY (`patient_id`),
  KEY `login_credentials_id` (`login_credentials_id`),
  CONSTRAINT `Patients_ibfk_1` FOREIGN KEY (`login_credentials_id`) REFERENCES `LoginCredential` (`login_credentials`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Patients`
--

LOCK TABLES `Patients` WRITE;
/*!40000 ALTER TABLE `Patients` DISABLE KEYS */;
INSERT INTO `Patients` VALUES (1,'bob','2000-01-01',_binary 'ØÍ†ææ-£wîÉt\÷\\@=',_binary 'õ⁄ó#\»Ù˜öºãΩ-[\≈\Ô',1),(2,'Patient 2','1995-05-15',_binary '\œ˙\Õ¯\“¯zµzKr\Œ_Æ\“',_binary 'u0o\'è8(©&éj∞≠î',2),(3,'John Doe','1990-05-20',_binary '\–{ê!{ò˘Ãæ¸\œ	-ß',_binary 'ªÖ/.Cˆ\Ì\‰®¨\Î\€',5),(4,'Jane Smith','1985-08-15',_binary 'ï\¬)Ä∂}¢ˆ5¯\—˘S\Õ|',_binary 'hõÕü´\ÔnÛ*\Ó¶\Ã @',6);
/*!40000 ALTER TABLE `Patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `ResultView`
--

DROP TABLE IF EXISTS `ResultView`;
/*!50001 DROP VIEW IF EXISTS `ResultView`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `ResultView` AS SELECT 
 1 AS `order_id`,
 1 AS `test_code`,
 1 AS `patient_name`,
 1 AS `ordering_physician`,
 1 AS `order_date`,
 1 AS `status`,
 1 AS `test_name`,
 1 AS `result_id`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `Results`
--

DROP TABLE IF EXISTS `Results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Results` (
  `result_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `report_url` varchar(255) NOT NULL,
  `interpretation` text,
  `reporting_pathologist` varchar(255) NOT NULL,
  PRIMARY KEY (`result_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `Results_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `Orders` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Results`
--

LOCK TABLES `Results` WRITE;
/*!40000 ALTER TABLE `Results` DISABLE KEYS */;
INSERT INTO `Results` VALUES (2,3,'http://example.com/report1.pdf','Normal','Dr. Smith1'),(3,4,'http://example.com/report2.pdf','High blood sugar levels','Dr. Johnson'),(4,6,'http://example.com/report3.pdf','Abnormal','Dr. Brown'),(5,5,'http://example.com/report4.pdf','Normal','Dr. Davis'),(9,7,'https://localhost/index.php/LabStaffController/create_result/7','test','test');
/*!40000 ALTER TABLE `Results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Staff`
--

DROP TABLE IF EXISTS `Staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Staff` (
  `staff_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `login_credentials_id` int NOT NULL,
  PRIMARY KEY (`staff_id`),
  KEY `login_credentials_id` (`login_credentials_id`),
  CONSTRAINT `Staff_ibfk_1` FOREIGN KEY (`login_credentials_id`) REFERENCES `LoginCredential` (`login_credentials`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Staff`
--

LOCK TABLES `Staff` WRITE;
/*!40000 ALTER TABLE `Staff` DISABLE KEYS */;
INSERT INTO `Staff` VALUES (1,'Staff Member 1','456-789-0123',3),(2,'Staff Member 2','789-012-3456',4);
/*!40000 ALTER TABLE `Staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `StaffDashboard`
--

DROP TABLE IF EXISTS `StaffDashboard`;
/*!50001 DROP VIEW IF EXISTS `StaffDashboard`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `StaffDashboard` AS SELECT 
 1 AS `appointment_id`,
 1 AS `patient_id`,
 1 AS `patient_name`,
 1 AS `appointment_date`,
 1 AS `appointment_time`,
 1 AS `appointment_status`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `TestsCatalog`
--

DROP TABLE IF EXISTS `TestsCatalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `TestsCatalog` (
  `test_code` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `cost` decimal(10,2) NOT NULL,
  PRIMARY KEY (`test_code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TestsCatalog`
--

LOCK TABLES `TestsCatalog` WRITE;
/*!40000 ALTER TABLE `TestsCatalog` DISABLE KEYS */;
INSERT INTO `TestsCatalog` VALUES (1,'Blood Test','Complete blood count',50.00),(2,'Urinalysis','Analysis of urine sample',30.00),(3,'X-Ray','Radiographic imaging',80.00),(4,'MRI Scan','Magnetic Resonance Imaging',150.00),(5,' C-Peptide, Serum',' C-Peptide, Serum',100.00),(6,'C-Reactive Protein, High Sensitivity, Serum','C-Reactive Protein, High Sensitivity, Serum',1000.00),(7,'hampter3','hampter3',120.00);
/*!40000 ALTER TABLE `TestsCatalog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `ResultView`
--

/*!50001 DROP VIEW IF EXISTS `ResultView`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`MYSQL_USER`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `ResultView` AS select `Orders`.`order_id` AS `order_id`,`Orders`.`test_code` AS `test_code`,`Patients`.`name` AS `patient_name`,`Orders`.`ordering_physician` AS `ordering_physician`,`Orders`.`order_date` AS `order_date`,`Orders`.`status` AS `status`,`TestsCatalog`.`name` AS `test_name`,`Results`.`result_id` AS `result_id` from (((`Orders` left join `TestsCatalog` on((`TestsCatalog`.`test_code` = `Orders`.`test_code`))) left join `Patients` on((`Patients`.`patient_id` = `Orders`.`patient_id`))) left join `Results` on((`Results`.`order_id` = `Orders`.`order_id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `StaffDashboard`
--

/*!50001 DROP VIEW IF EXISTS `StaffDashboard`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb3 */;
/*!50001 SET character_set_results     = utf8mb3 */;
/*!50001 SET collation_connection      = utf8mb3_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`MYSQL_USER`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `StaffDashboard` AS select `A`.`appointment_id` AS `appointment_id`,`P`.`patient_id` AS `patient_id`,`P`.`name` AS `patient_name`,cast(`A`.`appointment_date` as date) AS `appointment_date`,cast(`A`.`appointment_date` as time) AS `appointment_time`,`A`.`status` AS `appointment_status` from (`Appointments` `A` join `Patients` `P` on((`A`.`patient_id` = `P`.`patient_id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-11-27 20:40:27
