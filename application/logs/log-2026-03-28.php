<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-03-28 10:39:40 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status...' at line 4 - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(e.id) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' AND e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%') THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' AND e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%') THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 10:43:38 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUM(CASE 
                        WHEN a.status IN ('complete','file-closed'...' at line 26 - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(e.id) AS total_query,
                SUM(
                CASE 
                    WHEN e.status = 'confirm' 
                    AND (
                        e.enquiry_abbr LIKE 'FKZ%' 
                        OR e.enquiry_abbr LIKE 'IKZ%' 
                        OR e.enquiry_abbr LIKE 'GKZ%'
                    )
                THEN 1 ELSE 0 
                END) AS confirmed_queries,

                SUM(
                CASE 
                    WHEN e.status = 'cancel-at-arrival' 
                    AND (
                        e.enquiry_abbr LIKE 'FKZ%' 
                        OR e.enquiry_abbr LIKE 'IKZ%' 
                        OR e.enquiry_abbr LIKE 'GKZ%'
                    )
                THEN 1 ELSE 0 
                END) AS cancel_at_arrival_file

                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 10:44:26 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 37
ERROR - 2026-03-28 10:44:26 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 40
ERROR - 2026-03-28 10:44:26 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 40
ERROR - 2026-03-28 10:45:52 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 40
ERROR - 2026-03-28 10:45:52 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 40
ERROR - 2026-03-28 10:46:16 --> Severity: Warning --> Undefined property: stdClass::$confirm_file D:\xampp\htdocs\kazin_new\application\views\admin\sales_report_pdf1.php 40
ERROR - 2026-03-28 11:16:14 --> Severity: Warning --> Undefined variable $confirm D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 1274
ERROR - 2026-03-28 11:16:14 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') THEN 1 END) AS total_query
                SUM(CASE WHEN e.status = 'confi...' at line 3 - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(CASE WHEN () THEN 1 END) AS total_query
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:34:16 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
     ...' at line 4 - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT((e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%') AND e.enquiry_no NOT LIKE '%CMB%') AS total_query
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:35:10 --> Query error: Not unique table/alias: 'e' - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(CASE 
                    WHEN (e.enquiry_abbr LIKE '%FKZ%' 
                        OR e.enquiry_abbr LIKE '%IKZ%' 
                        OR e.enquiry_abbr LIKE '%GKZ%')
                        AND e.enquiry_no NOT LIKE '%CMB%'
                    THEN 1 
                END) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:36:10 --> Query error: Not unique table/alias: 'e' - Invalid query: 
            SELECT 
                'haryana' AS region,
                SUM(CASE 
                    WHEN (e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%')
                        AND e.enquiry_no NOT LIKE '%CMB%'
                    THEN 1 
                    ELSE 0 
                END) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:36:29 --> Query error: Not unique table/alias: 'e' - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(CASE 
    WHEN (e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%')
         AND e.enquiry_no NOT LIKE '%CMB%'
    THEN 1 
END) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:36:52 --> Query error: Not unique table/alias: 'e' - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(CASE 
                WHEN (e.id AND e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%')
                    AND e.enquiry_no NOT LIKE '%CMB%'
                THEN 1 
                END) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:37:26 --> Query error: Not unique table/alias: 'e' - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(CASE 
    WHEN (e.enquiry_abbr LIKE 'FKZ%' OR e.enquiry_abbr LIKE 'IKZ%' OR e.enquiry_abbr LIKE 'GKZ%')
         AND e.enquiry_no NOT LIKE '%CMB%'
    THEN 1 
END) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            JOIN enquiry e ON e.is_deleted = 0
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')
        
ERROR - 2026-03-28 11:42:29 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'e.is_deleted = 0' at line 24 - Invalid query: 
            SELECT 
                'haryana' AS region,
                COUNT(e.id) AS total_query,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_file,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' THEN 1 ELSE 0 END) AS cancel_at_arrival_file,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.currency = 'dollar' 
                        THEN a.client_billing 
                        ELSE 0 
                    END) AS total_billing_dollar,
                SUM(CASE 
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number != 0 
                            THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                        WHEN a.status IN ('complete','file-closed','in-progress') 
                            AND a.split_number = 0 
                            THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                        ELSE 0 
                    END) AS total_num_persons
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0 AND (LOWER(cd.state) = 'haryana' OR LOWER(cd.country) = 'haryana') AND e.enquiry_abbr IN ('FKZ','GKZ','IKZ')e.is_deleted = 0
        
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:07:00 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:16:31 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-03-28 13:18:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:38 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\enquiry.php 94
ERROR - 2026-03-28 13:18:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-03-28 13:18:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-03-28 13:22:04 --> 404 Page Not Found: Assets/admin
ERROR - 2026-03-28 13:22:04 --> 404 Page Not Found: Assets/admin
