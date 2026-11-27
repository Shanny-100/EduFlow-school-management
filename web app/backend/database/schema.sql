-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2026 at 11:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_finance db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `log_id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(30) NOT NULL,
  `table_affected` varchar(60) NOT NULL,
  `record_id` varchar(40) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `action_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`log_id`, `user_id`, `action`, `table_affected`, `record_id`, `details`, `action_time`) VALUES
(1, 1, 'CREATE', 'students', '1', 'Created student record for Aisha Mugisha', '2024-09-05 08:30:00'),
(2, 2, 'UPDATE', 'invoices', 'INV-2024-002', 'Updated payment plan and due date', '2024-09-06 10:20:00'),
(3, 3, 'INSERT', 'payments', 'RCPT-1002', 'Recorded Mobile Money payment', '2024-09-20 11:15:00'),
(4, 4, 'APPROVE', 'discounts', '1', 'Approved sibling discount', '2024-09-07 09:00:00'),
(5, 5, 'REVIEW', 'expenses', 'EXP-2024-003', 'Reviewed academic resource spending', '2024-09-18 14:45:00'),
(6, 1, 'CREATE', 'sponsors', '1', 'Added new sponsor agreement', '2024-09-10 17:10:00'),
(7, 2, 'UPDATE', 'fee_structures', '5', 'Adjusted boarding fee structure', '2024-09-15 13:30:00'),
(8, 3, 'INSERT', 'invoice_lines', '3', 'Added computer fee to invoice', '2024-09-06 12:00:00'),
(9, 4, 'APPROVE', 'expenses', 'EXP-2024-007', 'Approved ICT infrastructure purchase', '2025-01-15 16:00:00'),
(10, 5, 'AUDIT', 'bank_accounts', '2', 'Reviewed operations account reconciliation', '2025-01-20 09:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `account_id` int(11) NOT NULL,
  `bank_name` varchar(80) NOT NULL,
  `account_name` varchar(100) NOT NULL,
  `account_number` varchar(40) NOT NULL,
  `purpose` varchar(80) DEFAULT NULL,
  `current_balance` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_accounts`
--

INSERT INTO `bank_accounts` (`account_id`, `bank_name`, `account_name`, `account_number`, `purpose`, `current_balance`, `created_at`, `updated_at`) VALUES
(1, 'Stanbic Bank', 'School Main Account', '9030001123', 'Fees collection', 2450000.00, '2026-10-08 16:07:17', NULL),
(2, 'DFCU Bank', 'Operations Account', '4500017788', 'School operations', 880000.00, '2026-10-08 16:07:17', NULL),
(3, 'Centenary Bank', 'Boarding Support', '7630049912', 'Boarding fees', 1350000.00, '2026-10-08 16:07:17', NULL),
(4, 'Bank of Uganda', 'Bursary Fund', '0107179001', 'Scholarship fund', 560000.00, '2026-10-08 16:07:17', NULL),
(5, 'ABSA Bank', 'Capital Project Fund', '2200456772', 'Infrastructure projects', 980000.00, '2026-10-08 16:07:17', NULL),
(6, 'Bank of Baroda', 'Examination Fund', '9980012345', 'Exam fees processing', 420000.00, '2026-10-08 16:07:17', NULL),
(7, 'Equity Bank', 'Sports Development', '3209087651', 'Sports activities', 275000.00, '2026-10-08 16:07:17', NULL),
(8, 'KCB Bank', 'Medical Fund', '1023478009', 'Student health services', 310000.00, '2026-10-08 16:07:17', NULL),
(9, 'Standard Chartered', 'Library Fund', '8811002219', 'Reading materials', 600000.00, '2026-10-08 16:07:17', NULL),
(10, 'Finance Trust', 'Transport Fund', '9906001138', 'School transport', 190000.00, '2026-10-08 16:07:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `class_id` int(11) NOT NULL,
  `class_name` varchar(30) NOT NULL,
  `stream` varchar(20) DEFAULT NULL,
  `school_level` enum('Nursery','Primary','Secondary') NOT NULL,
  `class_teacher` varchar(100) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`class_id`, `class_name`, `stream`, `school_level`, `class_teacher`, `capacity`, `created_at`, `updated_at`) VALUES
(1, 'Nursery 1', 'Sunrise', 'Nursery', 'Mrs. Nalubega', 35, '2026-10-08 15:20:09', NULL),
(2, 'Nursery 2', 'Rainbow', 'Nursery', 'Mrs. Kintu', 38, '2026-10-08 15:20:09', NULL),
(3, 'Primary 1', 'Red', 'Primary', 'Mr. Mukiibi', 40, '2026-10-08 15:20:09', NULL),
(4, 'Primary 4', 'Blue', 'Primary', 'Mrs. Nansubuga', 42, '2026-10-08 15:20:09', NULL),
(5, 'Primary 6', 'Green', 'Primary', 'Mr. Otim', 45, '2026-10-08 15:20:09', NULL),
(6, 'Junior Secondary 1', 'Science', 'Secondary', 'Mrs. Achieng', 38, '2026-10-08 15:20:09', NULL),
(7, 'Junior Secondary 2', 'Arts', 'Secondary', 'Mr. Kasozi', 36, '2026-10-08 15:20:09', NULL),
(8, 'Senior Secondary 1', 'Commercial', 'Secondary', 'Mrs. Ssembuusi', 40, '2026-10-08 15:20:09', NULL),
(9, 'Senior Secondary 2', 'Science', 'Secondary', 'Mr. Mukama', 34, '2026-10-08 15:20:09', NULL),
(10, 'Senior Secondary 3', 'Humanities', 'Secondary', 'Mrs. Wamala', 32, '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `discount_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `discount_type` enum('Sibling','Staff Child','Bursary','Scholarship','Management') NOT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`discount_id`, `student_id`, `term_id`, `discount_type`, `amount`, `percentage`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Sibling', 25000.00, NULL, 2, '2026-10-08 16:14:51', NULL),
(2, 4, 1, 'Staff Child', 120000.00, NULL, 2, '2026-10-08 16:14:51', NULL),
(3, 5, 1, 'Management', NULL, 15.00, 3, '2026-10-08 16:14:51', NULL),
(4, 7, 2, 'Scholarship', NULL, 25.00, 2, '2026-10-08 16:14:51', NULL),
(5, 9, 1, 'Bursary', 30000.00, NULL, 2, '2026-10-08 16:14:51', NULL),
(6, 2, 1, 'Sibling', 20000.00, NULL, 2, '2026-10-08 16:14:51', NULL),
(7, 3, 1, 'Scholarship', NULL, 10.00, 3, '2026-10-08 16:14:51', NULL),
(8, 6, 2, 'Bursary', 15000.00, NULL, 3, '2026-10-08 16:14:51', NULL),
(9, 8, 3, 'Management', NULL, 20.00, 3, '2026-10-08 16:14:51', NULL),
(10, 10, 1, 'Staff Child', 18000.00, NULL, 2, '2026-10-08 16:14:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `voucher_no` varchar(25) NOT NULL,
  `category_id` int(11) NOT NULL,
  `term_id` int(11) DEFAULT NULL,
  `payee` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`expense_id`, `voucher_no`, `category_id`, `term_id`, `payee`, `description`, `amount`, `expense_date`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 'EXP-2024-001', 1, 1, 'Bright Future Staff', 'January payroll for teaching staff', 420000.00, '2024-09-10', 1, '2026-10-08 16:17:43', NULL),
(2, 'EXP-2024-002', 2, 1, 'UMEME Uganda', 'School electricity bills', 60000.00, '2024-09-12', 4, '2026-10-08 16:17:43', NULL),
(3, 'EXP-2024-003', 3, 1, 'Book World Ltd', 'Textbooks and revision books', 180000.00, '2024-09-18', 1, '2026-10-08 16:17:43', NULL),
(4, 'EXP-2024-004', 4, 1, 'Campus Repairs Co.', 'Water tank and roof repair', 95000.00, '2024-09-22', 4, '2026-10-08 16:17:43', NULL),
(5, 'EXP-2024-005', 5, 2, 'Readers Hub', 'Library books and magazines', 120000.00, '2025-01-06', 1, '2026-10-08 16:17:43', NULL),
(6, 'EXP-2024-006', 6, 2, 'City Shuttle', 'School transport fuel', 110000.00, '2025-01-09', 2, '2026-10-08 16:17:43', NULL),
(7, 'EXP-2024-007', 7, 2, 'BytesTech', 'Computer lab upgrades', 210000.00, '2025-01-15', 5, '2026-10-08 16:17:43', NULL),
(8, 'EXP-2024-008', 8, 1, 'Green Table Foods', 'Lunch program supplies', 255000.00, '2024-09-25', 2, '2026-10-08 16:17:43', NULL),
(9, 'EXP-2024-009', 9, 3, 'Athletics Gear', 'Sports equipment and uniforms', 135000.00, '2025-04-05', 4, '2026-10-08 16:17:43', NULL),
(10, 'EXP-2024-010', 10, 3, 'MedCare Supply', 'First aid and medical supplies', 87000.00, '2025-04-11', 5, '2026-10-08 16:17:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(60) NOT NULL,
  `budget_amount` decimal(14,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`category_id`, `category_name`, `budget_amount`, `created_at`, `updated_at`) VALUES
(1, 'Staff Salaries', 900000.00, '2026-10-08 16:17:10', NULL),
(2, 'Utilities', 240000.00, '2026-10-08 16:17:10', NULL),
(3, 'Academic Resources', 320000.00, '2026-10-08 16:17:10', NULL),
(4, 'Maintenance', 180000.00, '2026-10-08 16:17:10', NULL),
(5, 'Library Materials', 150000.00, '2026-10-08 16:17:10', NULL),
(6, 'Transport', 120000.00, '2026-10-08 16:17:10', NULL),
(7, 'ICT Infrastructure', 260000.00, '2026-10-08 16:17:10', NULL),
(8, 'School Feeding', 400000.00, '2026-10-08 16:17:10', NULL),
(9, 'Sports and Games', 140000.00, '2026-10-08 16:17:10', NULL),
(10, 'Medical Supplies', 98000.00, '2026-10-08 16:17:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `fee_items`
--

CREATE TABLE `fee_items` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(60) NOT NULL,
  `item_type` enum('Mandatory','Optional') NOT NULL DEFAULT 'Mandatory',
  `is_recurring` tinyint(1) NOT NULL DEFAULT 1,
  `description` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_items`
--

INSERT INTO `fee_items` (`item_id`, `item_name`, `item_type`, `is_recurring`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Tuition Fee', 'Mandatory', 1, 'Core academic learning fee', '2026-10-08 15:20:09', NULL),
(2, 'Examination Fee', 'Mandatory', 0, 'Assessment registration charge', '2026-10-08 15:20:09', NULL),
(3, 'Boarding Fee', 'Mandatory', 1, 'Accommodation and meals', '2026-10-08 15:20:09', NULL),
(4, 'Lunch Fee', 'Mandatory', 1, 'Daily school lunch service', '2026-10-08 15:20:09', NULL),
(5, 'Sports Fee', 'Optional', 0, 'Training, kits and activities', '2026-10-08 15:20:09', NULL),
(6, 'Library Fee', 'Mandatory', 1, 'Reading resources access', '2026-10-08 15:20:09', NULL),
(7, 'Science Lab Fee', 'Mandatory', 0, 'Laboratory use and materials', '2026-10-08 15:20:09', NULL),
(8, 'Computer Fee', 'Mandatory', 1, 'ICT access and internet usage', '2026-10-08 15:20:09', NULL),
(9, 'Uniform Fee', 'Mandatory', 0, 'School uniform supply', '2026-10-08 15:20:09', NULL),
(10, 'Activity Fee', 'Optional', 0, 'Club and co-curricular support', '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `fee_structures`
--

CREATE TABLE `fee_structures` (
  `structure_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `boarding_status` enum('Day','Boarding','All') NOT NULL DEFAULT 'All',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_structures`
--

INSERT INTO `fee_structures` (`structure_id`, `class_id`, `term_id`, `item_id`, `amount`, `boarding_status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 150000.00, 'Day', '2026-10-08 15:20:09', NULL),
(2, 2, 1, 1, 170000.00, 'Day', '2026-10-08 15:20:09', NULL),
(3, 3, 1, 1, 180000.00, 'Day', '2026-10-08 15:20:09', NULL),
(4, 4, 1, 1, 220000.00, 'Day', '2026-10-08 15:20:09', NULL),
(5, 5, 1, 1, 260000.00, 'Day', '2026-10-08 15:20:09', NULL),
(6, 6, 1, 2, 50000.00, 'All', '2026-10-08 15:20:09', NULL),
(7, 7, 1, 6, 90000.00, 'Day', '2026-10-08 15:20:09', NULL),
(8, 8, 1, 3, 650000.00, 'Boarding', '2026-10-08 15:20:09', NULL),
(9, 9, 1, 7, 480000.00, 'All', '2026-10-08 15:20:09', NULL),
(10, 10, 1, 8, 520000.00, 'All', '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `invoice_no` varchar(25) NOT NULL,
  `student_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date NOT NULL,
  `brought_forward` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('Unpaid','Part Paid','Paid','Cancelled') NOT NULL DEFAULT 'Unpaid',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`invoice_id`, `invoice_no`, `student_id`, `term_id`, `invoice_date`, `due_date`, `brought_forward`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INV-2024-001', 1, 1, '2024-09-05', '2024-09-25', 0.00, 220000.00, 'Paid', '2026-10-08 15:20:09', NULL),
(2, 'INV-2024-002', 2, 1, '2024-09-06', '2024-09-26', 0.00, 260000.00, 'Part Paid', '2026-10-08 15:20:09', NULL),
(3, 'INV-2024-003', 3, 1, '2024-09-04', '2024-09-24', 0.00, 420000.00, 'Unpaid', '2026-10-08 15:20:09', NULL),
(4, 'INV-2024-004', 4, 1, '2024-09-03', '2024-09-23', 0.00, 650000.00, 'Paid', '2026-10-08 15:20:09', NULL),
(5, 'INV-2024-005', 5, 1, '2024-09-08', '2024-09-28', 0.00, 150000.00, 'Paid', '2026-10-08 15:20:09', NULL),
(6, 'INV-2024-006', 6, 2, '2025-01-10', '2025-01-30', 0.00, 180000.00, 'Unpaid', '2026-10-08 15:20:09', NULL),
(7, 'INV-2024-007', 7, 2, '2025-01-12', '2025-02-01', 0.00, 245000.00, 'Part Paid', '2026-10-08 15:20:09', NULL),
(8, 'INV-2024-008', 8, 3, '2025-04-14', '2025-05-04', 0.00, 520000.00, 'Cancelled', '2026-10-08 15:20:09', NULL),
(9, 'INV-2024-009', 9, 1, '2024-09-07', '2024-09-27', 0.00, 170000.00, 'Paid', '2026-10-08 15:20:09', NULL),
(10, 'INV-2024-010', 10, 1, '2024-09-09', '2024-09-29', 0.00, 220000.00, 'Unpaid', '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_lines`
--

CREATE TABLE `invoice_lines` (
  `line_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `remarks` varchar(150) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_lines`
--

INSERT INTO `invoice_lines` (`line_id`, `invoice_id`, `item_id`, `amount`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 220000.00, 'Tuition fee for Term 1', '2026-10-08 15:20:09', NULL),
(2, 2, 1, 200000.00, 'Tuition installment', '2026-10-08 15:20:09', NULL),
(3, 2, 8, 60000.00, 'Computer fee', '2026-10-08 15:20:09', NULL),
(4, 3, 1, 420000.00, 'Full term tuition', '2026-10-08 15:20:09', NULL),
(5, 4, 3, 650000.00, 'Boarding and meals', '2026-10-08 15:20:09', NULL),
(6, 5, 1, 150000.00, 'Nursery tuition', '2026-10-08 15:20:09', NULL),
(7, 6, 4, 180000.00, 'Lunch and feeding', '2026-10-08 15:20:09', NULL),
(8, 7, 6, 245000.00, 'Library annual access', '2026-10-08 15:20:09', NULL),
(9, 8, 8, 520000.00, 'ICT package', '2026-10-08 15:20:09', NULL),
(10, 9, 1, 170000.00, 'Primary tuition', '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `receipt_no` varchar(25) NOT NULL,
  `student_id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `method` enum('Cash','Bank Deposit','Cheque','Mobile Money','Bursary') NOT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `payer_name` varchar(100) DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `receipt_no`, `student_id`, `invoice_id`, `amount`, `payment_date`, `method`, `reference_no`, `payer_name`, `received_by`, `created_at`, `updated_at`) VALUES
(1, 'RCPT-1001', 1, 1, 220000.00, '2024-09-15', 'Bank Deposit', 'BTR-90011', 'Aisha Mugisha', 2, '2026-10-08 16:18:56', NULL),
(2, 'RCPT-1002', 2, 2, 150000.00, '2024-09-20', 'Mobile Money', 'MM-4452', 'Daniel Kato', 3, '2026-10-08 16:18:56', NULL),
(3, 'RCPT-1003', 4, 4, 650000.00, '2024-09-18', 'Cash', 'CASH-887', 'Joel Nabeta', 2, '2026-10-08 16:18:56', NULL),
(4, 'RCPT-1004', 5, 5, 150000.00, '2024-09-19', 'Cash', 'CASH-214', 'Faith Kansiime', 1, '2026-10-08 16:18:56', NULL),
(5, 'RCPT-1005', 7, 7, 120000.00, '2025-01-15', 'Bank Deposit', 'BTR-91012', 'Mercy Atukunda', 3, '2026-10-08 16:18:56', NULL),
(6, 'RCPT-1006', 3, 3, 180000.00, '2024-09-21', 'Mobile Money', 'MM-1188', 'Sarah Nabwire', 2, '2026-10-08 16:18:56', NULL),
(7, 'RCPT-1007', 9, 9, 170000.00, '2024-09-22', 'Cash', 'CASH-902', 'Ruth Namukasa', 1, '2026-10-08 16:18:56', NULL),
(8, 'RCPT-1008', 6, 6, 90000.00, '2025-01-18', 'Bank Deposit', 'BTR-91977', 'Brian Okello', 4, '2026-10-08 16:18:56', NULL),
(9, 'RCPT-1009', 10, 10, 80000.00, '2024-09-24', 'Mobile Money', 'MM-7716', 'Isaac Wabwire', 5, '2026-10-08 16:18:56', NULL),
(10, 'RCPT-1010', 1, 1, 50000.00, '2024-09-25', 'Cash', 'CASH-1002', 'Aisha Mugisha', 2, '2026-10-08 16:18:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sponsors`
--

CREATE TABLE `sponsors` (
  `sponsor_id` int(11) NOT NULL,
  `sponsor_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `agreement_details` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sponsors`
--

INSERT INTO `sponsors` (`sponsor_id`, `sponsor_name`, `contact_person`, `phone`, `email`, `agreement_details`, `created_at`, `updated_at`) VALUES
(1, 'Gulu Community Foundation', 'Alice Ojara', '+256700100111', 'alice@gcf.org', 'Covers 40% of tuition for selected students', '2026-10-08 16:03:41', NULL),
(2, 'Airtel Uganda', 'Martin Kiggundu', '+256750222333', 'support@airtel.ug', 'ICT support sponsorship', '2026-10-08 16:03:41', NULL),
(3, 'NSSF Education Trust', 'Josephine Muwanga', '+256781444555', 'trust@nssf.ug', 'Academic bursary for term fees', '2026-10-08 16:03:41', NULL),
(4, 'Kampala Business Group', 'Peter Kalyango', '+256702333444', 'info@kbg.ug', 'School improvement and athletics sponsorship', '2026-10-08 16:03:41', NULL),
(5, 'Mbarara Women Initiative', 'Diana Nakaweesi', '+256700555666', 'office@mwi.ug', 'Student welfare support', '2026-10-08 16:03:41', NULL),
(6, 'Bank of Africa CSR', 'Moses Bukenya', '+256782111222', 'csr@boau.ug', 'Education support program', '2026-10-08 16:03:41', NULL),
(7, 'Uganda Telecom', 'Hellen Kyomugisha', '+256773444555', 'csr@utl.ug', 'Internet and digital learning support', '2026-10-08 16:03:41', NULL),
(8, 'Kawempe Traders Association', 'Henry Basajja', '+256704777888', 'info@kawempe.ug', 'Uniform and feeding assistance', '2026-10-08 16:03:41', NULL),
(9, 'Rural Schools Fund', 'Esther Mutesasira', '+256756123456', 'support@rsf.ug', 'Scholarship and school materials', '2026-10-08 16:03:41', NULL),
(10, 'New Vision Foundation', 'Chris Tusiime', '+256771987654', 'office@newvisionfoundation.ug', 'General school development funding', '2026-10-08 16:03:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `admission_no` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `school_level` enum('Nursery','Primary','Secondary') NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `status` enum('Active','Transferred','Graduated','Withdrawn') NOT NULL DEFAULT 'Active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `admission_no`, `first_name`, `last_name`, `date_of_birth`, `gender`, `school_level`, `class_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ADM-2024-001', 'Aisha', 'Mugisha', '2013-05-12', 'Female', 'Primary', 4, 'Active', '2026-10-08 15:20:09', NULL),
(2, 'ADM-2024-002', 'Daniel', 'Kato', '2012-11-08', 'Male', 'Primary', 5, 'Active', '2026-10-08 15:20:09', NULL),
(3, 'ADM-2024-003', 'Sarah', 'Nabwire', '2010-02-18', 'Female', 'Secondary', 7, 'Active', '2026-10-08 15:20:09', NULL),
(4, 'ADM-2024-004', 'Joel', 'Nabeta', '2009-09-15', 'Male', 'Secondary', 8, 'Transferred', '2026-10-08 15:20:09', NULL),
(5, 'ADM-2024-005', 'Faith', 'Kansiime', '2015-07-10', 'Female', 'Nursery', 1, 'Active', '2026-10-08 15:20:09', NULL),
(6, 'ADM-2024-006', 'Brian', 'Okello', '2011-03-21', 'Male', 'Primary', 3, 'Active', '2026-10-08 15:20:09', NULL),
(7, 'ADM-2024-007', 'Mercy', 'Atukunda', '2010-12-27', 'Female', 'Secondary', 9, 'Active', '2026-10-08 15:20:09', NULL),
(8, 'ADM-2024-008', 'Joseph', 'Ssemakula', '2008-06-05', 'Male', 'Secondary', 10, 'Graduated', '2026-10-08 15:20:09', NULL),
(9, 'ADM-2024-009', 'Ruth', 'Namukasa', '2014-01-30', 'Female', 'Nursery', 2, 'Active', '2026-10-08 15:20:09', NULL),
(10, 'ADM-2024-010', 'Isaac', 'Wabwire', '2011-08-14', 'Male', 'Primary', 4, 'Withdrawn', '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_sponsorships`
--

CREATE TABLE `student_sponsorships` (
  `sponsorship_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `sponsor_id` int(11) NOT NULL,
  `percentage_covered` decimal(5,2) NOT NULL,
  `start_term_id` int(11) DEFAULT NULL,
  `end_term_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_sponsorships`
--

INSERT INTO `student_sponsorships` (`sponsorship_id`, `student_id`, `sponsor_id`, `percentage_covered`, `start_term_id`, `end_term_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 30.00, 1, 3, '2026-10-08 16:04:49', NULL),
(2, 4, 3, 50.00, 1, 2, '2026-10-08 16:04:49', NULL),
(3, 5, 5, 20.00, 1, 1, '2026-10-08 16:04:49', NULL),
(4, 7, 2, 40.00, 1, 3, '2026-10-08 16:04:49', NULL),
(5, 9, 4, 35.00, 1, 2, '2026-10-08 16:04:49', NULL),
(6, 2, 6, 25.00, 1, 2, '2026-10-08 16:04:49', NULL),
(7, 3, 7, 45.00, 1, 3, '2026-10-08 16:04:49', NULL),
(8, 6, 8, 15.00, 2, 3, '2026-10-08 16:04:49', NULL),
(9, 8, 9, 60.00, 1, 1, '2026-10-08 16:04:49', NULL),
(10, 10, 10, 30.00, 1, 2, '2026-10-08 16:04:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `term_id` int(11) NOT NULL,
  `academic_year` varchar(9) NOT NULL,
  `term_name` enum('Term 1','Term 2','Term 3') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`term_id`, `academic_year`, `term_name`, `start_date`, `end_date`, `is_current`, `created_at`, `updated_at`) VALUES
(1, '2024/2025', 'Term 1', '2024-09-02', '2024-12-20', 1, '2026-10-08 15:20:09', NULL),
(2, '2024/2025', 'Term 2', '2025-01-06', '2025-03-28', 0, '2026-10-08 15:20:09', NULL),
(3, '2024/2025', 'Term 3', '2025-04-07', '2025-07-30', 0, '2026-10-08 15:20:09', NULL),
(4, '2025/2026', 'Term 1', '2025-09-01', '2025-12-18', 1, '2026-10-08 15:20:09', NULL),
(5, '2025/2026', 'Term 2', '2026-01-05', '2026-03-31', 0, '2026-10-08 15:20:09', NULL),
(6, '2025/2026', 'Term 3', '2026-04-06', '2026-07-29', 0, '2026-10-08 15:20:09', NULL),
(7, '2023/2024', 'Term 1', '2023-09-04', '2023-12-21', 0, '2026-10-08 15:20:09', NULL),
(8, '2023/2024', 'Term 2', '2024-01-08', '2024-03-29', 0, '2026-10-08 15:20:09', NULL),
(9, '2023/2024', 'Term 3', '2024-04-08', '2024-07-31', 0, '2026-10-08 15:20:09', NULL),
(10, '2022/2023', 'Term 1', '2022-09-05', '2022-12-22', 0, '2026-10-08 15:20:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('Administrator','Bursar','Cashier','Head Teacher','Auditor') NOT NULL,
  `linked_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `email` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `full_name`, `role`, `linked_id`, `is_active`, `last_login`, `created_at`, `updated_at`, `email`) VALUES
(1, 'admin', '$2y$12$HQssfWqS/XMnMxzEcaLV1.rxnEvXxAM8VIBcZx.CA/yd0h042w0Nu', 'Namanya Shanitah', 'Administrator', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'admin@eduflow.edu'),
(2, 'bursar', '$2y$12$LlJWu79MygmEV8u6Sooi/Op5igm3rNdYuJI2Jejxl3FvB7kq6dtd2', 'Miriam Kyalimpa', 'Bursar', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'bursar@eduflow.edu'),
(3, 'cashier', ' $2y$12$NrdZkE.zJjmhhfl2Cbpp9e1zwFysoGdi5us9LC3kucfs/KXoWp.82', 'John Ssenyonga', 'Cashier', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'cashier@eduflow.edu'),
(4, 'headteacher', '$2y$12$/soKmdB.7JEZE64/E7xCAuS86DeGvSUOHKCaEuZ9QV6JCtibiLWvO', 'Grace Tendo', 'Head Teacher', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'headteacher@eduflow.edu'),
(5, 'auditor', '$2y$12$7k/qYXLtFFaYNPSHoUepJeZISKNZAS9WIqHsFA6uwllqCu6auT792', 'Peter Masaba', 'Auditor', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'auditor@eduflow.edu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_audit_log_user_id` (`user_id`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD UNIQUE KEY `account_number` (`account_number`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`discount_id`),
  ADD KEY `fk_discounts_student_id` (`student_id`),
  ADD KEY `fk_discounts_term_id` (`term_id`),
  ADD KEY `fk_discounts_approved_by` (`approved_by`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD UNIQUE KEY `voucher_no` (`voucher_no`),
  ADD KEY `fk_expenses_category_id` (`category_id`),
  ADD KEY `fk_expenses_term_id` (`term_id`),
  ADD KEY `fk_expenses_approved_by` (`approved_by`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `fee_items`
--
ALTER TABLE `fee_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD PRIMARY KEY (`structure_id`),
  ADD KEY `fk_fee_structures_class_id` (`class_id`),
  ADD KEY `fk_fee_structures_term_id` (`term_id`),
  ADD KEY `fk_fee_structures_item_id` (`item_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `fk_invoices_student_id` (`student_id`),
  ADD KEY `fk_invoices_term_id` (`term_id`);

--
-- Indexes for table `invoice_lines`
--
ALTER TABLE `invoice_lines`
  ADD PRIMARY KEY (`line_id`),
  ADD KEY `fk_invoice_lines_invoice_id` (`invoice_id`),
  ADD KEY `fk_invoice_lines_item_id` (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `receipt_no` (`receipt_no`),
  ADD KEY `fk_payments_student_id` (`student_id`),
  ADD KEY `fk_payments_invoice_id` (`invoice_id`),
  ADD KEY `fk_payments_received_by` (`received_by`);

--
-- Indexes for table `sponsors`
--
ALTER TABLE `sponsors`
  ADD PRIMARY KEY (`sponsor_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `admission_no` (`admission_no`),
  ADD KEY `fk_students_class_id` (`class_id`);

--
-- Indexes for table `student_sponsorships`
--
ALTER TABLE `student_sponsorships`
  ADD PRIMARY KEY (`sponsorship_id`),
  ADD KEY `fk_student_sponsorships_student_id` (`student_id`),
  ADD KEY `fk_student_sponsorships_sponsor_id` (`sponsor_id`),
  ADD KEY `fk_student_sponsorships_start_term_id` (`start_term_id`),
  ADD KEY `fk_student_sponsorships_end_term_id` (`end_term_id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`term_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `log_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `discount_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `fee_items`
--
ALTER TABLE `fee_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `fee_structures`
--
ALTER TABLE `fee_structures`
  MODIFY `structure_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `invoice_lines`
--
ALTER TABLE `invoice_lines`
  MODIFY `line_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sponsors`
--
ALTER TABLE `sponsors`
  MODIFY `sponsor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `student_sponsorships`
--
ALTER TABLE `student_sponsorships`
  MODIFY `sponsorship_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `term_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `fk_audit_log_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `discounts`
--
ALTER TABLE `discounts`
  ADD CONSTRAINT `fk_discounts_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_discounts_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `fk_discounts_term_id` FOREIGN KEY (`term_id`) REFERENCES `terms` (`term_id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `fk_expenses_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_expenses_category_id` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`category_id`),
  ADD CONSTRAINT `fk_expenses_term_id` FOREIGN KEY (`term_id`) REFERENCES `terms` (`term_id`);

--
-- Constraints for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD CONSTRAINT `fk_fee_structures_class_id` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`),
  ADD CONSTRAINT `fk_fee_structures_item_id` FOREIGN KEY (`item_id`) REFERENCES `fee_items` (`item_id`),
  ADD CONSTRAINT `fk_fee_structures_term_id` FOREIGN KEY (`term_id`) REFERENCES `terms` (`term_id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_invoices_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `fk_invoices_term_id` FOREIGN KEY (`term_id`) REFERENCES `terms` (`term_id`);

--
-- Constraints for table `invoice_lines`
--
ALTER TABLE `invoice_lines`
  ADD CONSTRAINT `fk_invoice_lines_invoice_id` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`),
  ADD CONSTRAINT `fk_invoice_lines_item_id` FOREIGN KEY (`item_id`) REFERENCES `fee_items` (`item_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_invoice_id` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`),
  ADD CONSTRAINT `fk_payments_received_by` FOREIGN KEY (`received_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_payments_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_class_id` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`);

--
-- Constraints for table `student_sponsorships`
--
ALTER TABLE `student_sponsorships`
  ADD CONSTRAINT `fk_student_sponsorships_end_term_id` FOREIGN KEY (`end_term_id`) REFERENCES `terms` (`term_id`),
  ADD CONSTRAINT `fk_student_sponsorships_sponsor_id` FOREIGN KEY (`sponsor_id`) REFERENCES `sponsors` (`sponsor_id`),
  ADD CONSTRAINT `fk_student_sponsorships_start_term_id` FOREIGN KEY (`start_term_id`) REFERENCES `terms` (`term_id`),
  ADD CONSTRAINT `fk_student_sponsorships_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
