<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-08 09:37:06 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-08 09:37:06 --> Unable to connect to the database
ERROR - 2026-04-08 09:37:09 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-08 09:37:09 --> Unable to connect to the database
ERROR - 2026-04-08 09:37:16 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-08 09:37:16 --> Unable to connect to the database
ERROR - 2026-04-08 12:20:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') AS pending_count,

                        SUM(
                        ...' at line 2 - Invalid query: 
                    SELECT 
                        SUM(CASE WHEN enquiry.status = 'pending') AS pending_count,

                        SUM(
                            CASE 
                                WHEN enquiry.status = 'in-progress'
                                    AND enquiry.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0 
                            END
                        ) AS inprogress_count

                    FROM enquiry

                    LEFT JOIN company_details cd 
                        ON cd.company_id = enquiry.company_details_id

                    WHERE enquiry.is_deleted = 0
                
ERROR - 2026-04-08 13:09:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND enquiry.enquiry_no LIKE 'CMB%'
                        THEN enquiry.id ...' at line 12 - Invalid query: SELECT 
                    COUNT(DISTINCT CASE 
                        WHEN enquiry.status = 'pending' 
                        AND enquiry.enquiry_no LIKE 'CMB%'
                        THEN enquiry.id 
                    END) AS pending_count,
                    
                    COUNT(DISTINCT CASE 
                        WHEN enquiry.status = 'in-progress' 
                        AND enquiry.check_in_date BETWEEN CURDATE() 
                        AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH
                        AND enquiry.enquiry_no LIKE 'CMB%'
                        THEN enquiry.id 
                    END) AS inprogress_count

                FROM enquiry

                WHERE enquiry.is_deleted = 0
                AND enquiry.file_handle_by = 71
ERROR - 2026-04-08 13:13:01 --> Severity: error --> Exception: Unmatched ')' D:\xampp\htdocs\kazin_new\application\views\admin\dashboard.php 176
ERROR - 2026-04-08 13:26:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 13:26:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:13:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:13:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:13:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:13:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:14:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:14:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:16:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:16:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:16:57 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:16:57 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:18:15 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:18:15 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:18:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:18:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:26:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:26:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:34:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:34:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:47:58 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:47:58 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:56:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 14:56:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:06:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:06:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:13:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:13:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:15:14 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:15:14 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:15:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:15:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:17:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:17:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:18:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:19:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:19:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:19:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:19:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:20:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:20:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:21:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:21:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:22:26 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:22:26 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:23:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:23:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:24:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:24:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:24:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:24:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:25:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:25:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:25:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:25:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:27:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:27:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:30:22 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:30:22 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:55:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 15:55:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-08 16:36:54 --> Query error: Unknown column 'enquiry.enquiry_abbr' in 'where clause' - Invalid query: 
                    SELECT 
                        SUM(
                            CASE 
                                WHEN e.status = 'in-progress'
                                    AND f_sum.total_email_exchange BETWEEN 3 AND 6
                                    AND e.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0
                            END
                        ) AS hot_count,

                        SUM(
                            CASE 
                                WHEN e.status = 'in-progress'
                                    AND f_sum.total_email_exchange >= 7
                                    AND e.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0
                            END
                        ) AS superhot_count

                    FROM enquiry e

                    LEFT JOIN company_details cd 
                        ON cd.company_id = e.company_details_id

                    LEFT JOIN (
                        SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange
                        FROM followups
                        GROUP BY enquiry_id
                    ) f_sum 
                        ON f_sum.enquiry_id = e.id

                    WHERE e.is_deleted = 0
                            AND (
                                LOWER(cd.state) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                                OR LOWER(cd.country) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                            )
                         AND enquiry.enquiry_abbr LIKE 'I%'
                
ERROR - 2026-04-08 16:37:11 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
                    SELECT 
                        SUM(CASE WHEN enquiry.status = 'pending' AND YEAR(enquiry.check_in_date) = 2026 THEN 1 ELSE 0 END) AS pending_count,

                        SUM(
                            CASE 
                                WHEN enquiry.status = 'in-progress'
                                    AND enquiry.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0 
                            END
                        ) AS inprogress_count

                    FROM enquiry

                    LEFT JOIN company_details cd 
                        ON cd.company_id = enquiry.company_details_id

                    WHERE enquiry.is_deleted = 0
                            AND (
                                LOWER(cd.state) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                                OR LOWER(cd.country) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                            )
                         AND e.enquiry_abbr LIKE 'I%'
                
ERROR - 2026-04-08 16:38:21 --> Query error: Unknown column 'enquiry.enquiry_abbr' in 'where clause' - Invalid query: 
                    SELECT 
                        SUM(
                            CASE 
                                WHEN e.status = 'in-progress'
                                    AND f_sum.total_email_exchange BETWEEN 3 AND 6
                                    AND e.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0
                            END
                        ) AS hot_count,

                        SUM(
                            CASE 
                                WHEN e.status = 'in-progress'
                                    AND f_sum.total_email_exchange >= 7
                                    AND e.check_in_date BETWEEN CURDATE() 
                                    AND DATE_ADD(CURDATE(), INTERVAL 1 MONTH)
                                THEN 1 ELSE 0
                            END
                        ) AS superhot_count

                    FROM enquiry e

                    LEFT JOIN company_details cd 
                        ON cd.company_id = e.company_details_id

                    LEFT JOIN (
                        SELECT enquiry_id, SUM(email_exchange) AS total_email_exchange
                        FROM followups
                        GROUP BY enquiry_id
                    ) f_sum 
                        ON f_sum.enquiry_id = e.id

                    WHERE e.is_deleted = 0
                            AND (
                                LOWER(cd.state) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                                OR LOWER(cd.country) IN ('albania','armenia','australia','azerbaijan','bangladesh','cambodia','canada','china','egypt','georgia','italy','kenya','korea north','korea south','malaysia','maldives','mauritania','mauritius','nepal','new zealand','pakistan','philippines','russia','sri lanka','sweden','thailand','turkey','united kingdom','united states','uzbekistan','vietnam')
                            )
                         AND enquiry.enquiry_abbr LIKE 'I%'
                
