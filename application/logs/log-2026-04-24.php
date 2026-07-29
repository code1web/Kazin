<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-24 09:23:17 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-24 09:23:17 --> Unable to connect to the database
ERROR - 2026-04-24 09:23:30 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-24 09:23:30 --> Unable to connect to the database
ERROR - 2026-04-24 09:23:38 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-24 09:23:38 --> Unable to connect to the database
ERROR - 2026-04-24 09:23:45 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-24 09:23:45 --> Unable to connect to the database
ERROR - 2026-04-24 09:24:02 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-24 09:24:02 --> Unable to connect to the database
ERROR - 2026-04-24 11:16:37 --> Query error: Unknown column 'ce.min_check_in_date' in 'where clause' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`, `arrivals`.`split_number`, `arrivals`.`num_adults`, `arrivals`.`num_child`
FROM `enquiry`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
					FROM followups 
					GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND `enquiry`.`status` = 'in-progress'
AND COALESCE(ce.min_check_in_date, enquiry.check_in_date) >= '2026-04-24'
AND COALESCE(ce.min_check_in_date, enquiry.check_in_date) <= '2026-05-24'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
 LIMIT 10
ERROR - 2026-04-24 11:53:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 11:53:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 11:53:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 11:53:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 11:53:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 11:53:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:00:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:00:39 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:03:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:03:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:04:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:04:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:05:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:05:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:05:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:05:57 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:06:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:06:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:21:27 --> Severity: Warning --> Undefined property: stdClass::$mobile D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 151
ERROR - 2026-04-24 12:21:27 --> Severity: Warning --> Undefined property: stdClass::$region_international D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 153
ERROR - 2026-04-24 12:21:27 --> Severity: Warning --> Undefined property: stdClass::$accounts_usertype D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 154
ERROR - 2026-04-24 12:21:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:21:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:22:30 --> Severity: Warning --> Undefined property: stdClass::$mobile D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 151
ERROR - 2026-04-24 12:22:30 --> Severity: Warning --> Undefined property: stdClass::$region_international D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 153
ERROR - 2026-04-24 12:22:30 --> Severity: Warning --> Undefined property: stdClass::$accounts_usertype D:\xampp\htdocs\kazin_new\application\models\admin\User_model.php 154
ERROR - 2026-04-24 12:22:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 12:22:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 13:25:20 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:21 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:21 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:21 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:23 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:24 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:25 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:26 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:26 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 13:25:51 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 554
ERROR - 2026-04-24 13:25:52 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-24 14:28:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:28:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:29:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:29:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:30:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:30:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:39:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:39:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:40:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:40:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:44:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:44:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:45:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:45:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:45:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:45:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:46:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:46:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:46:07 --> Severity: Warning --> Undefined variable $entry D:\xampp\htdocs\kazin_new\application\controllers\admin\Hotel.php 1655
ERROR - 2026-04-24 14:46:07 --> Severity: Warning --> Undefined variable $existing_record D:\xampp\htdocs\kazin_new\application\controllers\admin\Hotel.php 1657
ERROR - 2026-04-24 14:46:07 --> Severity: error --> Exception: Call to a member function result() on null D:\xampp\htdocs\kazin_new\application\controllers\admin\Hotel.php 1657
ERROR - 2026-04-24 14:47:30 --> Severity: Warning --> Undefined variable $person_array D:\xampp\htdocs\kazin_new\application\controllers\admin\Hotel.php 1655
ERROR - 2026-04-24 14:52:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:52:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:59:07 --> Query error: Unknown column 'update_id' in 'field list' - Invalid query: INSERT INTO `room_category_costing` (`person_count`, `from_date`, `to_date`, `price_with_breakfast`, `freebreakfast`, `type`, `child_bed`, `hotel_id`, `category_id`, `status`, `admin_id`, `created_at`, `update_id`, `weekend_adult_price`, `weekDays_adult_price`, `child_weekend_price_1`, `child_weekdays_price_1`, `child_weekend_price_2`, `child_weekdays_price_2`, `child_weekend_price_3`, `child_weekdays_price_3`, `child_weekend_price_4`, `child_weekdays_price_4`, `child_type1`, `child1_age_from`, `child1_age_to`, `chid1_price`, `child_type2`, `child2_age_from`, `child2_age_to`, `chid2_price`, `child_type3`, `child3_age_from`, `child3_age_to`, `chid3_price`, `child_type4`, `child4_age_from`, `child4_age_to`, `chid4_price`) VALUES (1, '2026-01-01', '2026-12-31', '', '5', 'adult', 'CNB', '554', '1777', 'active', '13', '2026-04-24 14:59:07', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'CNB', '0', '5', '50', '', '', '', '', '', '', '', '', '', '', '', '')
ERROR - 2026-04-24 14:59:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 14:59:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:02:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:02:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:03:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:03:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:50:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:50:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:51:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 15:51:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:02:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:02:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:03:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:03:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:04:19 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:04:19 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:06:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:06:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:06:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:06:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:33:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:33:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:39:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:39:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:41:25 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:41:25 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:41:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:41:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:18 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:18 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:43:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:18 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:18 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-24 16:45:28 --> 404 Page Not Found: Assets/admin
