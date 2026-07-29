<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-28 11:55:45 --> Severity: error --> Exception: Class "SESSION" not found D:\xampp\htdocs\kazin_new\application\models\admin\Enquiry_model.php 580
ERROR - 2026-04-28 11:56:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 11:56:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 11:58:23 --> Query error: Not unique table/alias: 'admin' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`, `arrivals`.`split_number`, `arrivals`.`num_adults`, `arrivals`.`num_child`, `booking_type`
FROM `admin`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
					FROM followups 
					GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND `id` = '55'
ERROR - 2026-04-28 11:58:31 --> Query error: Not unique table/alias: 'admin' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`, `arrivals`.`split_number`, `arrivals`.`num_adults`, `arrivals`.`num_child`, `booking_type`
FROM `admin`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
					FROM followups 
					GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND `id` = '55'
ERROR - 2026-04-28 11:58:54 --> Query error: Not unique table/alias: 'admin' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`, `arrivals`.`split_number`, `arrivals`.`num_adults`, `arrivals`.`num_child`, `booking_type`
FROM `admin`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
					FROM followups 
					GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND `id` = '55'
ERROR - 2026-04-28 11:59:23 --> Query error: Not unique table/alias: 'admin' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`, `arrivals`.`split_number`, `arrivals`.`num_adults`, `arrivals`.`num_child`, `booking_type`
FROM `admin`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
					FROM followups 
					GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND `id` = '55'
ERROR - 2026-04-28 12:01:01 --> Severity: error --> Exception: syntax error, unexpected token "echo" D:\xampp\htdocs\kazin_new\application\models\admin\Enquiry_model.php 578
ERROR - 2026-04-28 12:01:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:01:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:01:59 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:01:59 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:02:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:02:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:05:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:05:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:07:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:07:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:07:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:07:44 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:09:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:10:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:10:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:11:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:11:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:12:20 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:12:21 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:12:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:12:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:30:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:30:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:37:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:37:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:43:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:43:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:45:21 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:45:21 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:45:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:45:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:50:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:50:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:51:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:51:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:54:59 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:55:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:58:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:58:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:58:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 12:58:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Attempt to read property "date" on string D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7120
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Attempt to read property "date" on string D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7130
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7162
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7162
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7162
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7162
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7163
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7163
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7197
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7197
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7198
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7205
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7318
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7707
ERROR - 2026-04-28 13:17:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7884
ERROR - 2026-04-28 13:18:38 --> Severity: Warning --> Attempt to read property "currency_abbr" on float D:\xampp\htdocs\kazin_new\application\views\admin\email_body.php 633
ERROR - 2026-04-28 13:18:54 --> Severity: Warning --> Attempt to read property "currency_abbr" on float D:\xampp\htdocs\kazin_new\application\views\admin\email_body.php 633
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 15:56:09 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-28 16:11:39 --> Severity: Warning --> Undefined variable $region D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 326
ERROR - 2026-04-28 16:11:39 --> Severity: Warning --> Undefined variable $region D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 331
ERROR - 2026-04-28 16:15:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:15:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:17:57 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:17:58 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:20:15 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:20:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:22:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:22:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:25:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:25:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:25:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:25:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:26:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:26:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:26:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:26:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:27:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-28 16:27:24 --> 404 Page Not Found: Assets/admin
