<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-22 11:08:59 --> Query error: Not unique table/alias: 'ce' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
FROM `enquiry`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
				FROM followups 
				GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND   (
LOWER(company_details.state) IN('maharashtra')
OR LOWER(company_details.country) IN('maharashtra')
 )
AND `enquiry`.`status` = 'pending'
AND `enquiry`.`query_received_date` >= 'to='
AND `enquiry`.`check_in_date` >= '2026-01-01'
AND `enquiry`.`check_in_date` <= '2026-12-31'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
ERROR - 2026-04-22 11:09:17 --> Query error: Not unique table/alias: 'ce' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
FROM `enquiry`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
				FROM followups 
				GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND   (
LOWER(company_details.state) IN('maharashtra')
OR LOWER(company_details.country) IN('maharashtra')
 )
AND `enquiry`.`status` = 'pending'
AND `enquiry`.`query_received_date` >= 'to='
AND `enquiry`.`check_in_date` >= '2026-01-01'
AND `enquiry`.`check_in_date` <= '2026-12-31'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
ERROR - 2026-04-22 11:11:04 --> Query error: Not unique table/alias: 'ce' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
FROM `enquiry`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
				FROM followups 
				GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
					FROM combo_enquiry 
					GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, MIN(check_in_date) as min_check_in_date 
							FROM combo_enquiry 
							GROUP BY enquiry_id) ce ON `ce`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`is_deleted` = '0'
AND   (
LOWER(company_details.state) IN('maharashtra')
OR LOWER(company_details.country) IN('maharashtra')
 )
AND `enquiry`.`status` = 'pending'
AND `enquiry`.`query_received_date` >= 'to='
AND `enquiry`.`check_in_date` >= '2026-01-01'
AND `enquiry`.`check_in_date` <= '2026-12-31'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
ERROR - 2026-04-22 11:22:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-22 11:22:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-22 11:25:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-22 11:25:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-22 12:36:02 --> Query error: Unknown column 'ce.min_check_in_date' in 'where clause' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
FROM `enquiry`
LEFT JOIN `company_details` ON `company_details`.`company_id` = `enquiry`.`company_details_id`
LEFT JOIN `company` ON `company`.`company_id` = `enquiry`.`company_id`
LEFT JOIN `admin` ON `admin`.`id` = `enquiry`.`file_handle_by`
LEFT JOIN `arrivals` ON `arrivals`.`enquiry_id` = `enquiry`.`id`
LEFT JOIN (SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange 
				FROM followups 
				GROUP BY enquiry_id) f_sum ON `f_sum`.`enquiry_id` = `enquiry`.`id`
WHERE `enquiry`.`status` = 'in-progress'
AND `f_sum`.`total_email_exchange` >= 3
AND `f_sum`.`total_email_exchange` <= 6
AND `enquiry`.`is_deleted` = '0'
AND COALESCE(ce.min_check_in_date, enquiry.check_in_date) >= '2026-04-22'
AND COALESCE(ce.min_check_in_date, enquiry.check_in_date) <= '2026-05-22'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
ERROR - 2026-04-22 12:55:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:55:56 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:21 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:22 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:36 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:56:37 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:32 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:33 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:54 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 12:59:55 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:00:06 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:00:06 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:03:02 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:03:02 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:25:13 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 13:25:13 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:40:29 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:40:29 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:42:42 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:42:42 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:42:53 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:42:53 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:17 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 14:43:18 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-22 15:02:51 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:05:37 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:05:39 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:05:40 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:05:41 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:05:43 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:06:18 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7080
ERROR - 2026-04-22 15:06:51 --> Query error: Table 'kazin_07_mar.confirmations' doesn't exist - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,

                    -- enquiries (still based on query_received_date)
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,

                    -- conversions (NOW based on c.date)
                    COUNT(CASE WHEN c.date < '2026-01-01' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS confirm_during

                FROM enquiry e
                LEFT JOIN confirmations c ON c.enquiry_id = e.id
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id

                WHERE e.is_deleted = 0
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-12-31' AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

                GROUP BY e.company_id
            )

            SELECT
                ea.company_id,

                -- same buckets but now using c.date driven confirms
                SUM(CASE WHEN total_before = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN total_before > 0 AND confirm_before = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN confirm_before = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN confirm_before >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,

                SUM(CASE WHEN total_before = 0 AND confirm_during = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN total_before = 0 AND confirm_during = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN total_before = 0 AND confirm_during >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,

                SUM(CASE WHEN total_before > 0 AND confirm_before = 0 AND confirm_during = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN total_before > 0 AND confirm_before = 0 AND confirm_during >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,

                SUM(CASE WHEN confirm_before = 1 AND confirm_during >= 1 THEN 1 ELSE 0 END) AS single_to_multi

            FROM enquiry_agg ea
            GROUP BY ea.company_id
        
ERROR - 2026-04-22 15:13:26 --> Query error: Unknown column 'c.date' in 'field list' - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN c.date < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:15:58 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS c...' at line 39 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN c.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN c.date < '2026-01-01' THEN 1 END) AS companies_before
                    COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS companies_during
            FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:16:07 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS c...' at line 39 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN c.date < '2026-01-01' THEN 1 END) AS companies_before
                    COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS companies_during
            FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:16:09 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS c...' at line 39 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN c.date < '2026-01-01' THEN 1 END) AS companies_before
                    COUNT(CASE WHEN c.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS companies_during
            FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:16:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'COUNT(CASE WHEN e.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS c...' at line 39 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.date < '2026-01-01' THEN 1 END) AS companies_before
                    COUNT(CASE WHEN e.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS companies_during
            FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:16:19 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'COUNT(CASE WHEN e.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS c...' at line 39 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.date < '2026-01-01' THEN 1 END) AS companies_before
                    COUNT(CASE WHEN e.date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS companies_during
            FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:16:29 --> Query error: Unknown column 'c.query_received_date' in 'field list' - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    rd.region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                CROSS JOIN region_data rd
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
                 AND LOWER(cd.country) = 'india'
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN c.query_received_date  < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-22 15:20:39 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-12-...' at line 66 - Invalid query: 
            WITH RECURSIVE
            region_split_base AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)
            ),
            region_split_recursive AS (
                SELECT region, remaining FROM region_split_base
                UNION ALL
                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                FROM region_split_recursive rs
                WHERE rs.remaining <> ''
            ),
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split_recursive
            ),

            company_region AS (
                SELECT DISTINCT
                    c.company_id,
                    LOWER(TRIM(
                        CASE 
                            WHEN cd.state IS NOT NULL THEN cd.state
                            ELSE cd.country
                        END
                    )) AS region,
                    c.date AS company_date
                FROM company c
                LEFT JOIN company_details cd ON cd.company = c.company_id
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
            ),

            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(*) AS total_enquiries,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS total_confirm
                FROM enquiry e
                WHERE e.is_deleted = 0
                GROUP BY e.company_id
            )

            SELECT
                cr.region,

                COUNT(DISTINCT cr.company_id) AS total_agents,

                -- Company-based classification
                SUM(CASE WHEN cr.company_date < '2026-01-01' THEN 1 ELSE 0 END) AS total_before,
                SUM(CASE WHEN cr.company_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 ELSE 0 END) AS total_during,

                -- Behaviour after creation
                SUM(CASE WHEN COALESCE(ea.total_enquiries,0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_enquiries,0) > 0 AND COALESCE(ea.total_confirm,0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.total_confirm,0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.total_confirm,0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm

            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-12-31' AND LOWER(cd.country) = 'india'
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
