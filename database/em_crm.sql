-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 02, 2026 at 07:27 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `em_crm`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campaign_recipients`
--

DROP TABLE IF EXISTS `campaign_recipients`;
CREATE TABLE IF NOT EXISTS `campaign_recipients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `campaign_id` bigint UNSIGNED NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `source_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `exclusion_reason` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `provider_message_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `campaign_recipients_campaign_id_email_unique` (`campaign_id`,`email`),
  KEY `campaign_recipients_campaign_id_status_index` (`campaign_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaign_recipients`
--

INSERT INTO `campaign_recipients` (`id`, `campaign_id`, `email`, `name`, `company_name`, `source_type`, `source_id`, `status`, `exclusion_reason`, `error_message`, `attempts`, `provider_message_id`, `sent_at`, `delivered_at`, `failed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'arun@gmail.com', 'Arun Kumar', 'ABC Technologies', 'contact', 1, 'cancelled', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:00:23', '2026-12-02 00:02:03'),
(2, 1, 'priya@gmail.com', 'Priya Sharma', 'XYZ Solutions', 'contact', 2, 'cancelled', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:00:23', '2026-12-02 00:02:03'),
(3, 1, 'suresh@gmail.com', 'Suresh', 'SmartTech', 'contact', 3, 'cancelled', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:00:23', '2026-12-02 00:02:03'),
(4, 1, 'karthik@gmail.com', 'Karthik', 'Future Tech', 'lead', 1, 'cancelled', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:00:23', '2026-12-02 00:02:03'),
(5, 2, 'arun@gmail.com', 'Arun Kumar', 'ABC Technologies', 'contact', 1, 'delivered', NULL, NULL, 1, 'c8a767555e3c6bc5cc6f9a30d7a7f83d@gmail.com', '2026-12-02 01:00:04', '2026-12-02 01:00:04', NULL, '2026-12-02 00:03:31', '2026-12-02 01:00:04'),
(6, 2, 'karthik@gmail.com', 'Karthik', 'Future Tech', 'lead', 1, 'delivered', NULL, NULL, 1, 'cebc1bd7192baa73effac17c0a9ec356@gmail.com', '2026-12-02 01:00:04', '2026-12-02 01:00:04', NULL, '2026-12-02 00:03:31', '2026-12-02 01:00:04'),
(7, 3, 'suresh@gmail.com', 'Suresh', 'SmartTech', 'contact', 3, 'pending', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:20:42', '2026-12-02 00:56:26'),
(8, 4, 'swetha@gmail.com', 'Swetha', 'Swetha Foot ware', 'contact', 4, 'delivered', NULL, NULL, 1, 'e82d44356c70db6e03b90facdddd1de6@gmail.com', '2026-12-02 00:56:27', '2026-12-02 00:56:27', NULL, '2026-12-02 00:22:55', '2026-12-02 00:56:27'),
(9, 5, 'vignesh@gmail.com', 'Vignesh', 'Vignesh Pvt Ltd', 'contact', 5, 'pending', NULL, NULL, 0, NULL, NULL, NULL, NULL, '2026-12-02 00:32:02', '2026-12-02 00:32:02'),
(10, 6, 'shoaibb@gmail.com', 'Shoaib', 'Shoaib & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, 'b7b8c37d4d89b69ebbc4195b57107bd7@gmail.com', '2026-12-02 01:16:59', '2026-12-02 01:16:59', NULL, '2026-12-02 01:16:10', '2026-12-02 01:16:59'),
(11, 6, 'yoga@gmail.com', 'Yoga', 'Yoga & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, '813b1c141176a199c2f4190a7b4e8660@gmail.com', '2026-12-02 01:16:59', '2026-12-02 01:16:59', NULL, '2026-12-02 01:16:10', '2026-12-02 01:16:59'),
(12, 6, 'kalai@gmail.com', 'Kalai', 'Kalai & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, 'fecad1009091309d697c74b377e57c6f@gmail.com', '2026-12-02 01:16:59', '2026-12-02 01:16:59', NULL, '2026-12-02 01:16:10', '2026-12-02 01:16:59'),
(13, 7, 'shoaibc@gmail.com', NULL, 'Shoaib Pvt Ltd', 'manual', NULL, 'delivered', NULL, NULL, 1, '49ddec3ab72b2b7b14fc109b94a39d35@gmail.com', '2026-12-02 01:18:26', '2026-12-02 01:18:26', NULL, '2026-12-02 01:18:14', '2026-12-02 01:18:26'),
(14, 8, 'shoaibb@gmail.com', 'Shoaib', 'Shoaib & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, '55b0c79f09facca617d154e0f689a1d5@gmail.com', '2026-12-02 01:23:19', '2026-12-02 01:23:19', NULL, '2026-12-02 01:23:11', '2026-12-02 01:23:19'),
(15, 8, 'yoga@gmail.com', 'Yoga', 'Yoga & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, '2d290d94b84fbddf7dec54ba4d5d1cd5@gmail.com', '2026-12-02 01:23:19', '2026-12-02 01:23:19', NULL, '2026-12-02 01:23:11', '2026-12-02 01:23:19'),
(16, 8, 'kalai@gmail.com', 'Kalai', 'Kalai & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, '4f5d99215451b92a6ad80ccdb349f970@gmail.com', '2026-12-02 01:23:19', '2026-12-02 01:23:19', NULL, '2026-12-02 01:23:11', '2026-12-02 01:23:19'),
(17, 8, 'madhan@gmail.com', 'Madhan', 'Madhan & Co', 'csv', NULL, 'delivered', NULL, NULL, 1, '8dda8e793c6451ae7a6d2089d5e8ba9e@gmail.com', '2026-12-02 01:23:19', '2026-12-02 01:23:19', NULL, '2026-12-02 01:23:11', '2026-12-02 01:23:19'),
(18, 9, 'viratvignesh10@gmail.com', 'Vignesh', 'Vignesh & Co', 'contact', 6, 'cancelled', NULL, 'The \"tls\" scheme is not supported; supported schemes for mailer \"smtp\" are: \"smtp\", \"smtps\".', 5, NULL, NULL, NULL, NULL, '2026-12-02 01:40:56', '2026-12-02 01:45:01'),
(19, 10, 'viratvignesh10@gmail.com', 'Vignesh', 'Vignesh & Co', 'contact', 6, 'delivered', NULL, NULL, 6, '0c700fee2cc213fde9dc321e2b113383@gmail.com', '2026-12-02 01:52:22', '2026-12-02 01:52:22', NULL, '2026-12-02 01:45:30', '2026-12-02 01:52:22');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `domain` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_sender_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_sender_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `domain`, `default_sender_name`, `default_sender_email`, `created_at`, `updated_at`) VALUES
(1, 'Shoaib Pvt Ltd', NULL, 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '2026-12-01 23:31:01', '2026-12-01 23:31:01'),
(2, 'Manikandan & Co', NULL, 'Manikandan & Co', 'Manikandan@gmail.com', '2026-12-02 00:15:04', '2026-12-02 00:15:04'),
(3, 'Swetha Foot ware', NULL, 'Swetha Foot ware', 'Swetha@gmail.com', '2026-12-02 00:16:29', '2026-12-02 00:16:29');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_unsubscribed` tinyint(1) NOT NULL DEFAULT '0',
  `is_suppressed` tinyint(1) NOT NULL DEFAULT '0',
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contacts_company_id_email_unique` (`company_id`,`email`),
  KEY `contacts_created_by_foreign` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `company_id`, `name`, `email`, `phone`, `company_name`, `job_title`, `is_unsubscribed`, `is_suppressed`, `unsubscribed_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Arun Kumar', 'arun@gmail.com', NULL, 'ABC Technologies', NULL, 0, 0, NULL, 1, '2026-12-01 23:41:53', '2026-12-01 23:41:53'),
(2, 1, 'Priya Sharma', 'priya@gmail.com', NULL, 'XYZ Solutions', NULL, 0, 0, NULL, 1, '2026-12-01 23:42:16', '2026-12-01 23:42:16'),
(3, 1, 'Suresh', 'suresh@gmail.com', NULL, 'SmartTech', NULL, 0, 0, NULL, 1, '2026-12-01 23:42:40', '2026-12-02 00:07:44'),
(4, 1, 'Swetha', 'swetha@gmail.com', NULL, 'Swetha Foot ware', NULL, 0, 0, NULL, 1, '2026-12-02 00:21:54', '2026-12-02 00:21:54'),
(5, 2, 'Vignesh', 'vignesh@gmail.com', NULL, 'Vignesh Pvt Ltd', NULL, 0, 0, NULL, 2, '2026-12-02 00:31:44', '2026-12-02 00:31:44'),
(6, 1, 'Vignesh', 'viratvignesh10@gmail.com', NULL, 'Vignesh & Co', NULL, 0, 0, NULL, 1, '2026-12-02 01:40:28', '2026-12-02 01:40:28');

-- --------------------------------------------------------

--
-- Table structure for table `email_campaigns`
--

DROP TABLE IF EXISTS `email_campaigns`;
CREATE TABLE IF NOT EXISTS `email_campaigns` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED NOT NULL,
  `email_template_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `html_content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `timezone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sending_started_at` timestamp NULL DEFAULT NULL,
  `sending_completed_at` timestamp NULL DEFAULT NULL,
  `total_recipients` int UNSIGNED NOT NULL DEFAULT '0',
  `excluded_recipients` int UNSIGNED NOT NULL DEFAULT '0',
  `processed_count` int UNSIGNED NOT NULL DEFAULT '0',
  `sent_count` int UNSIGNED NOT NULL DEFAULT '0',
  `delivered_count` int UNSIGNED NOT NULL DEFAULT '0',
  `failed_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_campaigns_email_template_id_foreign` (`email_template_id`),
  KEY `email_campaigns_created_by_foreign` (`created_by`),
  KEY `email_campaigns_company_id_status_index` (`company_id`,`status`),
  KEY `email_campaigns_status_scheduled_at_index` (`status`,`scheduled_at`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_campaigns`
--

INSERT INTO `email_campaigns` (`id`, `company_id`, `email_template_id`, `name`, `subject`, `sender_name`, `sender_email`, `html_content`, `status`, `scheduled_at`, `timezone`, `sending_started_at`, `sending_completed_at`, `total_recipients`, `excluded_recipients`, `processed_count`, `sent_count`, `delivered_count`, `failed_count`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'December Product Launch', 'Discover Our New Product!', 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 'cancelled', NULL, NULL, '2026-12-02 00:01:15', NULL, 4, 0, 0, 0, 0, 0, 1, '2026-12-02 00:00:23', '2026-12-02 00:02:03'),
(2, 1, 3, 'Product Promotion 2', 'Welcome to TechNova!', 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '<p>Hello {{contact_name}} ,</p><p>Welcome to TechNova Solutions!</p><p>We are happy to have you as our customer.</p>', 'completed', '2026-12-02 01:00:00', 'Asia/Kolkata', '2026-12-02 01:00:02', '2026-12-02 01:00:04', 2, 0, 2, 2, 2, 0, 1, '2026-12-02 00:03:31', '2026-12-02 01:00:04'),
(3, 1, 1, 'Product Promotion 3', 'Discover Our New Product!', 'Swetha Foot ware', 'Swetha@gmail.com', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 'paused', NULL, NULL, '2026-12-02 00:20:42', NULL, 1, 0, 0, 0, 0, 0, 1, '2026-12-02 00:20:42', '2026-12-02 00:22:18'),
(4, 1, 1, 'Product Promotion 4', 'Discover Our New Product!', 'Swetha Foot ware', 'Swetha@gmail.com', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 'completed', NULL, NULL, '2026-12-02 00:55:27', '2026-12-02 00:56:27', 1, 0, 1, 1, 1, 0, 1, '2026-12-02 00:22:55', '2026-12-02 00:56:27'),
(5, 2, 4, 'Product Promotion', 'Welcome to TechNova!', 'Manikandan & Co', 'Manikandan@gmail.com', '<p>Hi {{contact_name}}<?php echo e(contact_name); ?>,</p><p>Welcome !</p>', 'draft', NULL, NULL, NULL, NULL, 1, 0, 0, 0, 0, 0, 2, '2026-12-02 00:32:02', '2026-12-02 00:32:02'),
(6, 1, 5, 'New Announcement', 'New Update', 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '<p>Hi {{contact_name}}<?php echo e(contact_name); ?>,</p><p>Welcome to <strong><?php echo e(company_name); ?></strong>!</p>', 'completed', NULL, NULL, '2026-12-02 01:16:55', '2026-12-02 01:16:59', 3, 0, 3, 3, 3, 0, 1, '2026-12-02 01:16:09', '2026-12-02 01:16:59'),
(7, 1, 5, 'New Announcement 2', 'New Update', 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '<p>Hi <?php echo e(contact_name); ?>,</p><p>Welcome to <strong><?php echo e(company_name); ?></strong>!</p>', 'completed', NULL, NULL, '2026-12-02 01:18:24', '2026-12-02 01:18:26', 1, 0, 1, 1, 1, 0, 1, '2026-12-02 01:18:14', '2026-12-02 01:18:26'),
(8, 1, 5, 'New Announcement 3', 'New Update', 'Shoaib Pvt Ltd', 'Shoaib@gmail.com', '<p>Hi <?php echo e(contact_name); ?>,</p><p>Welcome to <strong><?php echo e(company_name); ?></strong>!</p>', 'completed', NULL, NULL, '2026-12-02 01:23:17', '2026-12-02 01:23:19', 4, 0, 4, 4, 4, 0, 1, '2026-12-02 01:23:11', '2026-12-02 01:23:19'),
(9, 1, 1, 'Product Promotion', 'Discover Our New Product!', 'Shoaib Pvt Ltd', 'mohammedshoaibc2@gmail.com', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 'cancelled', NULL, NULL, '2026-12-02 01:41:33', NULL, 1, 0, 0, 0, 0, 0, 1, '2026-12-02 01:40:56', '2026-12-02 01:45:01'),
(10, 1, 1, 'Product Promotion inbox 2', 'Discover Our New Product!', 'Shoaib Pvt Ltd', 'mohammedshoaibc2@gmail.com', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 'completed', NULL, NULL, '2026-12-02 01:45:36', '2026-12-02 01:52:22', 1, 0, 1, 1, 1, 0, 1, '2026-12-02 01:45:30', '2026-12-02 01:52:22');

-- --------------------------------------------------------

--
-- Table structure for table `email_suppressions`
--

DROP TABLE IF EXISTS `email_suppressions`;
CREATE TABLE IF NOT EXISTS `email_suppressions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unsubscribed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_suppressions_company_id_email_unique` (`company_id`,`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

DROP TABLE IF EXISTS `email_templates`;
CREATE TABLE IF NOT EXISTS `email_templates` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General',
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `html_content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_templates_company_id_foreign` (`company_id`),
  KEY `email_templates_created_by_foreign` (`created_by`),
  KEY `email_templates_updated_by_foreign` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `company_id`, `name`, `category`, `subject`, `html_content`, `is_archived`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Product Promotion', 'Promotion', 'Discover Our New Product!', '<h1><strong>Introducing Our New Product!</strong></h1><p>Hello&nbsp;<span style=\"font-size: 0.875rem;\">{{contact_name}}</span><span style=\"font-size: 0.875rem;\">,</span></p><p>We are excited to introduce our latest product from .</p><p>Explore our new features and services today!</p><p>Regards,</p><p>TechNova Solutions Team<br></p>', 0, 1, 1, '2026-12-01 23:46:38', '2026-12-01 23:52:57', NULL),
(2, 1, 'Monthly Newsletter', 'Newsletter', 'TechNova Monthly Updates', '<p>Hello {{contact_name}} ,</p><p>Here are the latest updates, technology news and announcements from TechNova Solutions.</p><p>Thank you for staying connected!</p>', 0, 1, 1, '2026-12-01 23:54:30', '2026-12-01 23:54:30', NULL),
(3, 1, 'Welcome Email', 'Onboarding', 'Welcome to TechNova!', '<p>Hello {{contact_name}} ,</p><p>Welcome to TechNova Solutions!</p><p>We are happy to have you as our customer.</p>', 0, 1, 1, '2026-12-01 23:55:33', '2026-12-01 23:55:33', NULL),
(4, 2, 'Welcome Email', 'Onboarding', 'Welcome to TechNova!', '<p>Hi {{contact_name}}<?php echo e(contact_name); ?>,</p><p>Welcome !</p>', 0, 2, 2, '2026-12-02 00:30:52', '2026-12-02 00:30:52', NULL),
(5, 1, 'New Update', 'Announcement', 'New Update', '<p>Hi <?php echo e(contact_name); ?>,</p><p>Welcome to <strong><?php echo e(company_name); ?></strong>!</p>', 0, 1, 1, '2026-12-02 01:09:49', '2026-12-02 01:09:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
CREATE TABLE IF NOT EXISTS `leads` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `source` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_unsubscribed` tinyint(1) NOT NULL DEFAULT '0',
  `is_suppressed` tinyint(1) NOT NULL DEFAULT '0',
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leads_company_id_email_unique` (`company_id`,`email`),
  KEY `leads_created_by_foreign` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `company_id`, `name`, `email`, `phone`, `company_name`, `status`, `source`, `is_unsubscribed`, `is_suppressed`, `unsubscribed_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Karthik', 'karthik@gmail.com', NULL, 'Future Tech', 'new', NULL, 0, 0, NULL, 1, '2026-12-01 23:43:21', '2026-12-01 23:43:21');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_create_companies_and_crm_users_tables', 1),
(5, '2026_01_01_000002_create_contacts_and_leads_tables', 1),
(6, '2026_01_01_000003_create_email_templates_table', 1),
(7, '2026_01_01_000004_create_email_campaigns_table', 1),
(8, '2026_01_01_000005_create_campaign_recipients_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eWefFfOBx39v3iFMPmXo0kVVq6saCSFYYIhEnlX0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJ5YllYVjVnT2o0TXdFN3U2RkZjaGlKdVBVdFhaRFBhajRoUmo2SUJUIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL3RlbXBsYXRlcyIsInJvdXRlIjoidGVtcGxhdGVzLmluZGV4In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjYwMDk1ZGM0ZTA3YmY4Njk1NzhkMmI2MDA5NGQxMGFhMmQzMTFhZmRhYTgyOTczNDlkNjY3OGVmNmYzZDM0YWQifQ==', 1796196279),
('QKdFCteE8TpXW5GlkLc6PIb9mm6a4MimIXX3NidD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0Y0dPNnhUM0tvR2tvTHdRQzFnSGFMV3lPRU5iWWZJWjB5MnlJdTJLIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796192182);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'marketer',
  `permissions` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_company_id_foreign` (`company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_id`, `name`, `email`, `role`, `permissions`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 'Shoaib', 'mohammedshoaibc2@gmail.com', 'admin', '[\"templates.manage\", \"campaigns.manage\", \"campaigns.send\", \"campaigns.schedule\", \"reports.view\", \"contacts.manage\"]', 1, NULL, '$2y$12$PgKEOWMCumKqRnnxsSPpoOsJjOL8L9/oKLao30z8yRKDw77hDBLIG', NULL, '2026-12-01 23:31:02', '2026-12-01 23:31:02'),
(2, 2, 'Manikandan', 'Manikandan@gmail.com', 'marketer', '[\"templates.manage\", \"campaigns.manage\", \"campaigns.send\", \"campaigns.schedule\", \"reports.view\", \"contacts.manage\"]', 1, NULL, '$2y$12$e5FSOCqDSMUXCd5IHFisCe3pK0eOpUVKS6ii2/GXfUjZJOJNFoIqq', NULL, '2026-12-02 00:15:04', '2026-12-02 00:15:04'),
(3, 3, 'Swetha', 'Swetha@gmail.com', 'viewer', '[\"reports.view\"]', 1, NULL, '$2y$12$O5Vfzj96kKNJr789CXdNOO5zi6xiyzIP4ntVkd3T8Q8.rJhmS80RK', NULL, '2026-12-02 00:16:29', '2026-12-02 00:16:29'),
(4, 1, 'Mohan', 'Mohan@gmail.com', 'viewer', '[\"reports.view\"]', 1, NULL, '$2y$12$mjCoUY9zEE6lCdw5RESLeOQBg8HjZukvGimZxVrwRYq.xTHQtB9zG', NULL, '2026-12-02 00:43:49', '2026-12-02 00:43:49');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaign_recipients`
--
ALTER TABLE `campaign_recipients`
  ADD CONSTRAINT `campaign_recipients_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `email_campaigns` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contacts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_campaigns`
--
ALTER TABLE `email_campaigns`
  ADD CONSTRAINT `email_campaigns_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `email_campaigns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `email_campaigns_email_template_id_foreign` FOREIGN KEY (`email_template_id`) REFERENCES `email_templates` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `email_suppressions`
--
ALTER TABLE `email_suppressions`
  ADD CONSTRAINT `email_suppressions_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD CONSTRAINT `email_templates_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `email_templates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `email_templates_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leads_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
