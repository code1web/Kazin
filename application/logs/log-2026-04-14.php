<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-14 10:25:24 --> 404 Page Not Found: Assets/admin
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-14 10:25:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:32:21 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:32:21 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:36:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:36:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:51:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:51:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:52:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:52:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:57:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 10:57:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:02:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:02:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:07:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:07:52 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:10:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:10:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:18:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:18:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:29:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:29:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:29:44 --> Query error: Unknown column 'c.company_name' in 'field list' - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-03-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-03-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-03-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-03-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cd.contact_person AS agent_name,
                c.company_name,
                cd.email,
                cd.phone AS agent_number,
                cd.state,
                cd.country,
                c.creation_date
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cd.company
            WHERE c.is_deleted != '1'
            AND cd.status = 'active'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0
            ORDER BY c.company_name
        
ERROR - 2026-04-14 11:35:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:35:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:35:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:35:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:36:55 --> Query error: Unknown column 'cd.phone' in 'field list' - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cd.contact_person AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.phone AS agent_number,
                cd.state,
                cd.country,
                c.creation_date
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cd.company
            WHERE c.is_deleted != '1'
            AND cd.status = 'active'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2
            ORDER BY c.company_name
        
ERROR - 2026-04-14 11:38:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:38:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:38:58 --> Query error: Unknown column 'c.creation_date' in 'field list' - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cd.contact_person AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS agent_number,
                cd.state,
                cd.country,
                c.creation_date
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cd.company
            WHERE c.is_deleted != '1'
            AND cd.status = 'active'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1
            ORDER BY c.company_name
        
ERROR - 2026-04-14 11:40:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:40:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:40:55 --> Query error: Unknown column 'c.creation_date' in 'field list' - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cd.contact_person AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS agent_number,
                cd.state,
                cd.country,
                c.creation_date
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cd.company
            WHERE c.is_deleted != '1'
            AND cd.status = 'active'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1
            ORDER BY c.company_name
        
ERROR - 2026-04-14 11:43:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:43:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:43:23 --> Query error: Unknown column 'c.company_name' in 'order clause' - Invalid query: 
            WITH enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cd.contact_person AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS agent_number,
                cd.state,
                cd.country,
                cd.creation_date
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cd.company
            WHERE c.is_deleted != '1'
            AND cd.status = 'active'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1
            ORDER BY c.company_name
        
ERROR - 2026-04-14 11:44:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 11:44:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:06:58 --> Query error: Unknown column 'id' in 'field list' - Invalid query: 
            WITH 
            company_primary_contact AS (
                SELECT 
                    cd1.company, 
                    cd1.contact_person, 
                    cd1.email, 
                    cd1.phone, 
                    cd1.state, 
                    cd1.country
                FROM company_details cd1
                INNER JOIN (
                    SELECT company, MIN(id) AS min_id
                    FROM company_details
                    WHERE status = 'active'
                    GROUP BY company
                ) cd2 ON cd1.company = cd2.company AND cd1.id = cd2.min_id
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cpc.contact_person AS agent_name,
                c.name AS company_name,
                cpc.email,
                cpc.contact_person_number AS agent_number,
                cpc.state,
                cpc.country,
                cd.creation_date
            FROM company_primary_contact cpc
            LEFT JOIN company c ON c.company_id = cpc.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cpc.company
            WHERE c.is_deleted != '1'
            AND LOWER(cpc.state) = 'maharashtra' AND LOWER(cpc.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2
            ORDER BY name
        
ERROR - 2026-04-14 12:08:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:08:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:08:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:08:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:10:53 --> Query error: Unknown column 'id' in 'field list' - Invalid query: 
            WITH 
            company_primary_contact AS (
                SELECT 
                    cd1.company, 
                    cd1.contact_person, 
                    cd1.email, 
                    cd1.phone, 
                    cd1.state, 
                    cd1.country
                FROM company_details cd1
                INNER JOIN (
                    SELECT company, MIN(id) AS min_id
                    FROM company_details
                    WHERE status = 'active'
                    GROUP BY company
                ) cd2 ON cd1.company = cd2.company AND cd1.id = cd2.min_id
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cpc.contact_person AS agent_name,
                c.name AS company_name,
                cpc.email,
                cpc.contact_person_number AS agent_number,
                cpc.state,
                cpc.country,
                cd.creation_date
            FROM company_primary_contact cpc
            LEFT JOIN company c ON c.company_id = cpc.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cpc.company
            WHERE c.is_deleted != '1'
            AND LOWER(cpc.state) = 'andhra pradesh' AND LOWER(cpc.country) = 'india'
            
            AND COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0
            ORDER BY name
        
ERROR - 2026-04-14 12:22:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:22:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:30:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:30:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:45:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:45:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:45:24 --> Query error: Unknown column 'cpc.contact_person_number' in 'field list' - Invalid query: 
        WITH 
        company_primary_contact AS (
            SELECT 
                cd.company,
                cd.contact_person,
                cd.email,
                cd.contact_person_number AS phone,
                cd.state,
                cd.country
            FROM company_details cd
            INNER JOIN (
                SELECT company, MIN(company_id) AS min_cd_id
                FROM company_details
                WHERE status = 'active'
                GROUP BY company
            ) t ON cd.company = t.company AND cd.company_id = t.min_cd_id
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY e.company_id
        )
        SELECT
            cpc.contact_person AS agent_name,
            c.name AS company_name,
            cpc.email,
            cpc.contact_person_number AS agent_number,
            cpc.state,
            cpc.country,
            c.date AS creation_date
        FROM company_primary_contact cpc
        LEFT JOIN company c ON c.id = cpc.company
        LEFT JOIN enquiry_agg ea ON ea.company_id = cpc.company
        WHERE c.is_deleted != '1'
          AND LOWER(cpc.state) = 'maharashtra' AND LOWER(cpc.country) = 'india'
          
          AND COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1
        ORDER BY company_name
    
ERROR - 2026-04-14 12:47:19 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:47:20 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:47:36 --> Query error: Unknown column 'cpc.contact_person_number' in 'field list' - Invalid query: 
            WITH 
            company_primary_contact AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    cd.contact_person_number AS phone,
                    cd.state,
                    cd.country
                FROM company_details cd
                INNER JOIN (
                    SELECT company, MIN(company_id) AS min_cd_id
                    FROM company_details
                    WHERE status = 'active'
                    GROUP BY company
                ) t ON cd.company = t.company AND cd.company_id = t.min_cd_id
            ),
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-02-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY e.company_id
            )
            SELECT
                cpc.contact_person AS agent_name,
                c.name AS company_name,
                cpc.email,
                cpc.contact_person_number AS agent_number,
                cpc.state,
                cpc.country,
                c.date AS creation_date
            FROM company_primary_contact cpc
            LEFT JOIN company c ON c.id = cpc.company
            LEFT JOIN enquiry_agg ea ON ea.company_id = cpc.company
            WHERE c.is_deleted != '1'
            AND LOWER(cpc.state) = 'maharashtra' AND LOWER(cpc.country) = 'india'
            
            AND COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1
            ORDER BY company_name
        
ERROR - 2026-04-14 12:51:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 12:51:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 13:02:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 13:02:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-14 22:56:26 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-14 22:56:26 --> Unable to connect to the database
ERROR - 2026-04-14 22:56:34 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-14 22:56:34 --> Unable to connect to the database
ERROR - 2026-04-14 22:56:51 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-14 22:56:51 --> Unable to connect to the database
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 1037
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $transportation_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6837
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 22:58:44 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 22:58:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 22:59:47 --> Severity: Warning --> Attempt to read property "currency_abbr" on float D:\xampp\htdocs\kazin_new\application\views\admin\email_body.php 633
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:00:31 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:02 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> SQL Query: SELECT *
FROM `enquiry`
WHERE `id` = 36964
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:14 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:03:20 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:04:09 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:05:49 --> Severity: Warning --> Attempt to read property "currency_abbr" on float D:\xampp\htdocs\kazin_new\application\views\admin\email_body.php 633
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:07:18 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:09:07 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:34 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:47 --> SQL Query: SELECT *
FROM `enquiry`
WHERE `id` = 36964
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:09:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:12:45 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:13:42 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:13:43 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:14:50 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:30:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:31:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6558
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6639
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6649
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6717
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6724
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6825
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6837
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6849
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7224
ERROR - 2026-04-14 23:42:04 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7401
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6558
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6639
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6649
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6717
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6724
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6825
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6837
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6849
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7224
ERROR - 2026-04-14 23:42:13 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7401
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6558
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6639
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6649
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6717
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6724
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6825
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6837
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6849
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7224
ERROR - 2026-04-14 23:42:20 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7401
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 3690
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4022
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4367
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4368
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4369
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined array key "0-6" D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4370
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 4390
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6558
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6639
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> A non-numeric value encountered D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6649
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6681
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6682
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6716
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6717
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6724
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6825
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6837
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6849
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7224
ERROR - 2026-04-14 23:42:28 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7401
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:46:55 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:40 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:47 --> SQL Query: SELECT *
FROM `enquiry`
WHERE `id` = 36964
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:47:48 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:53:42 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:54:50 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6553
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $arr_map D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6676
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6677
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $g D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Trying to access array offset on value of type null D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6711
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $total_cost D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6712
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $day_total D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6719
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $quotation_hotel_details D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6820
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6832
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $hotel_costing_category_wise D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 6844
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7219
ERROR - 2026-04-14 23:55:06 --> Severity: Warning --> Undefined variable $all_day_entertainment D:\xampp\htdocs\kazin_new\application\views\admin\quotation_create.php 7396
