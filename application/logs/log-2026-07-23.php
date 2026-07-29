<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-07-23 10:41:10 --> Severity: Warning --> Attempt to read property "date" on string D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 8648
ERROR - 2026-07-23 10:41:10 --> Severity: Warning --> Attempt to read property "date" on string D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 8658
ERROR - 2026-07-23 11:25:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM(
                    SELECT
                        q.enquiry_id,
   ...' at line 6 - Invalid query: 
                SELECT
                    qf.enquiry_id,
                    qf.quote_id,
                    e.enquiry_no,
                    e.file_handle_by,
                FROM(
                    SELECT
                        q.enquiry_id,
                        MAX(q.id) AS quote_id
                    FROM quotations q
                    INNER JOIN enquiry e ON e.id=q.enquiry_id
                    WHERE q.quot_final='yes'
                    GROUP BY q.enquiry_id
                ) qf
                INNER JOIN enquiry e ON e.id=qf.enquiry_id
                
                ORDER BY qf.enquiry_id DESC
            
ERROR - 2026-07-23 11:26:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:26:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:26:05 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM(
                    SELECT
                        q.enquiry_id,
   ...' at line 6 - Invalid query: 
                SELECT
                    qf.enquiry_id,
                    qf.quote_id,
                    e.enquiry_no,
                    e.file_handle_by,
                FROM(
                    SELECT
                        q.enquiry_id,
                        MAX(q.id) AS quote_id
                    FROM quotations q
                    INNER JOIN enquiry e ON e.id=q.enquiry_id
                    WHERE q.quot_final='yes'
                    GROUP BY q.enquiry_id
                ) qf
                INNER JOIN enquiry e ON e.id=qf.enquiry_id
                
                ORDER BY qf.enquiry_id DESC
            
ERROR - 2026-07-23 11:36:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:36:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:45:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:45:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:47:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:47:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:48:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:48:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:57:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 11:57:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-07-23 15:11:47 --> Severity: Warning --> Undefined variable $rows D:\xampp\htdocs\kazin_new\application\controllers\admin\BudgetReport.php 2502
ERROR - 2026-07-23 15:11:48 --> Budget tracking AJAX error: count(): Argument #1 ($value) must be of type Countable|array, null given
