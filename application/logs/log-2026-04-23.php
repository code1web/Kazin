<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-23 10:17:37 --> Query error: Table 'kazin_07_mar.conversion' doesn't exist - Invalid query: 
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
        -- BEFORE counts from conversion table (c.date < start_date)
        conversion_before AS (
            SELECT
                c.company_id,
                COUNT(*) AS total_before,
                SUM(CASE WHEN c.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_before
            FROM conversion c
            LEFT JOIN company_details cd3 ON cd3.company = c.company_id
            WHERE c.date < '2026-01-01'
            AND cd3.status = 'active'
             AND LOWER(cd3.country) = 'india'
            GROUP BY c.company_id
        ),
        -- DURING counts from enquiry table (query_received_date BETWEEN start_date AND end_date)
        enquiry_during AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
             AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY e.company_id
        ),
        -- Combine both (ensuring all companies that appear in either CTE are included)
        enquiry_agg AS (
            SELECT
                COALESCE(cb.company_id, ed.company_id) AS company_id,
                COALESCE(cb.total_before, 0) AS total_before,
                COALESCE(cb.confirm_before, 0) AS confirm_before,
                COALESCE(ed.total_during, 0) AS total_during,
                COALESCE(ed.confirm_during, 0) AS confirm_during
            FROM conversion_before cb
            LEFT JOIN enquiry_during ed ON cb.company_id = ed.company_id
            
            UNION
            
            SELECT
                ed.company_id,
                0 AS total_before,
                0 AS confirm_before,
                ed.total_during,
                ed.confirm_during
            FROM enquiry_during ed
            WHERE ed.company_id NOT IN (SELECT company_id FROM conversion_before)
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
         AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-23 10:19:05 --> Query error: Table 'kazin_07_mar.conversion' doesn't exist - Invalid query: 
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
        -- BEFORE counts from conversion table (c.date < start_date)
        conversion_before AS (
            SELECT
                c.company_id,
                COUNT(*) AS total_before,
                SUM(CASE WHEN c.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_before
            FROM conversion c
            LEFT JOIN company_details cd3 ON cd3.company = c.company_id
            WHERE c.date < '2026-01-01'
            AND cd3.status = 'active'
             AND LOWER(cd3.country) = 'india'
            GROUP BY c.company_id
        ),
        -- DURING counts from enquiry table (query_received_date BETWEEN start_date AND end_date)
        enquiry_during AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
             AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY e.company_id
        ),
        -- Combine both (ensuring all companies that appear in either CTE are included)
        enquiry_agg AS (
            SELECT
                COALESCE(cb.company_id, ed.company_id) AS company_id,
                COALESCE(cb.total_before, 0) AS total_before,
                COALESCE(cb.confirm_before, 0) AS confirm_before,
                COALESCE(ed.total_during, 0) AS total_during,
                COALESCE(ed.confirm_during, 0) AS confirm_during
            FROM conversion_before cb
            LEFT JOIN enquiry_during ed ON cb.company_id = ed.company_id
            
            UNION
            
            SELECT
                ed.company_id,
                0 AS total_before,
                0 AS confirm_before,
                ed.total_during,
                ed.confirm_during
            FROM enquiry_during ed
            WHERE ed.company_id NOT IN (SELECT company_id FROM conversion_before)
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
         AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-23 10:26:03 --> Severity: error --> Exception: syntax error, unexpected identifier "before" D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 1775
ERROR - 2026-04-23 10:30:51 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:30:52 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:31:12 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:31:12 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:31:13 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:31:13 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:37:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'BETWEEN '2026-01-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
),
al...' at line 31 - Invalid query: WITH RECURSIVE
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
     AND DATE( BETWEEN '2026-01-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
),
all_enquiries AS (
    SELECT
        e.company_id,
        COUNT(*) AS total_before,
        SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirm_before
    FROM enquiry e
    LEFT JOIN company_details cd2 ON cd2.company = e.company_id
    WHERE e.is_deleted = 0
     AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-03-31' AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    GROUP BY e.company_id
),
enquiry_during AS (
    SELECT
        e.company_id,
        COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-03-31' THEN 1 END) AS total_during,
        COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-03-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
    FROM enquiry e
    LEFT JOIN company_details cd2 ON cd2.company = e.company_id
    WHERE e.is_deleted = 0
    AND e.query_received_date BETWEEN '2026-01-01' AND '2026-03-31'
     AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-03-31' AND LOWER(cd2.country) = 'india' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    GROUP BY e.company_id
),
enquiry_agg AS (
    SELECT
        COALESCE(ae.company_id, ed.company_id) AS company_id,
        COALESCE(ae.total_before, 0) AS total_before,
        COALESCE(ae.confirm_before, 0) AS confirm_before,
        COALESCE(ed.total_during, 0) AS total_during,
        COALESCE(ed.confirm_during, 0) AS confirm_during
    FROM all_enquiries ae
    LEFT JOIN enquiry_during ed ON ae.company_id = ed.company_id
    
    UNION
    
    SELECT
        ed.company_id,
        0 AS total_before,
        0 AS confirm_before,
        ed.total_during,
        ed.confirm_during
    FROM enquiry_during ed
    WHERE ed.company_id NOT IN (SELECT company_id FROM all_enquiries)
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
 AND region IN ('maharashtra')
GROUP BY cr.region
HAVING total_agents > 0
ORDER BY cr.region
ERROR - 2026-04-23 10:37:19 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:37:19 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:37:20 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:37:20 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:54:02 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 10:54:03 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:43 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:43 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:43 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:13:45 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:20 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:20 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:38 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:39 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:57 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:57 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:57 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:57 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:58 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:58 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:58 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:22:58 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:51:44 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 11:51:45 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-23 12:15:30 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:30 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:43 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:43 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:43 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:44 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:15:44 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:16:17 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:16:17 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:16:17 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:48:04 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:48:05 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:48:05 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:48:05 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:54:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:54:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:54:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 12:54:31 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 13:00:47 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 13:00:47 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 13:00:48 --> 404 Page Not Found: Assets/a
ERROR - 2026-04-23 15:17:39 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND 'null' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND 'null' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'GE'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'GE'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'KZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'KZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AR'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AR'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'UZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'UZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:53 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'BZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'BZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:17:59 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND 'null' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:26 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND 'null' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND 'null' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'KZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'KZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'BZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'BZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'GE'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'GE'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'UZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'UZ'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:30 --> Query error: Unknown column 'combo_enquiry.company_id' in 'on clause' - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON (
                company.company_id = enquiry.company_id 
                OR company.company_id = combo_enquiry.company_id
            )
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                (enquiry.status != 'cancel-at-arrival')
                OR arrivals.combo_enquiry_id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AR'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AR'
                        AND '2026-04-23' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 15:18:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:18:34 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:18:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:18:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:34:20 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:34:20 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:43:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 15:43:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:00:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:00:38 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:08:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:08:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:30:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:30:09 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:37:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:37:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:37:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'null'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'null'
                        AND ''null'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AR'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AR'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'GE'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'GE'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'AZ'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'BZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'BZ'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'KZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'KZ'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry...' at line 98 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'UZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        AND SUBSTRING(combo_enquiry.enquiry_abbr, 2) = 'UZ'
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:37:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:37:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:38:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:38:30 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:38:30 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'null', '%')
     ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'null'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND 'null' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = 'null'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND 'null' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'null', '%')
                        AND ''null'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'AZ', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'AZ', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'AR', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'AR'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'AR', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'BZ', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'BZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'BZ', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'GE', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'GE'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'GE', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'UZ', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'UZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'UZ', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:38:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'KZ', '%')
       ...' at line 97 - Invalid query: 
            SELECT 
                arrivals.*, 
                arrivals.guide_id AS g_id, 
                enquiry.enquiry_no, 
                /* Common fields (Normal or CMB chosen dynamically) */
                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.enquiry_abbr
                    ELSE enquiry.enquiry_abbr
                END AS enquiry_abbr_final,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_person
                    ELSE enquiry.number_persons
                END AS num_adults,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.no_of_child
                    ELSE enquiry.number_child
                END AS num_child,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_in_date
                    ELSE enquiry.check_in_date
                END AS check_in_date,

                CASE 
                    WHEN arrivals.combo_enquiry_id IS NOT NULL THEN combo_enquiry.check_out_date
                    ELSE enquiry.check_out_date
                END AS n,

                
                arrival_hotel_details.hotel_name, 
                company.name AS filename, 
                driver_name AS Driver, 
                drivers.driver_phone_number,

                GROUP_CONCAT(DISTINCT transportation.vehicle_type SEPARATOR ', ') AS transport_vehicle_types,
                GROUP_CONCAT(DISTINCT transportation.vehicle_name SEPARATOR ', ') AS transport_vehicle_names,
                GROUP_CONCAT(DISTINCT transportation.capacity SEPARATOR ', ') AS transport_capacities,
                GROUP_CONCAT(DISTINCT transportation.luggage SEPARATOR ', ') AS transport_luggage,
                GROUP_CONCAT(DISTINCT transportation.remarks SEPARATOR ', ') AS transport_remarks,
                GROUP_CONCAT(DISTINCT enquiry_transport.quantity SEPARATOR ', ') AS transport_quantities,

                GROUP_CONCAT(DISTINCT enquiry_guide.guide_id) AS enquiry_guide_ids,
                GROUP_CONCAT(DISTINCT eg_guides.name SEPARATOR ', ') AS enquiry_guide_names,
                GROUP_CONCAT(DISTINCT eg_guides.contact_number SEPARATOR ', ') AS enquiry_guide_contacts,
                GROUP_CONCAT(DISTINCT eg_guides.isd_codes SEPARATOR ', ') AS enquiry_guide_isdcodes

            FROM arrivals
            LEFT JOIN enquiry ON enquiry.id = arrivals.enquiry_id
            LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id
            LEFT JOIN enquiry_guide ON enquiry_guide.arrival_id = arrivals.id
            LEFT JOIN guides AS eg_guides ON eg_guides.id = enquiry_guide.guide_id
            LEFT JOIN guides ON guides.id = arrivals.guide_id
            LEFT JOIN company ON enquiry.company_id = company.company_id
            LEFT JOIN drivers ON drivers.id = arrivals.driver_id
            LEFT JOIN enquiry_transport ON enquiry_transport.arrival_id = arrivals.id
            LEFT JOIN transportation ON transportation.id = enquiry_transport.transportation_id
            LEFT JOIN itinerary ON itinerary.arrival_id = arrivals.id
            LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id 
                                        AND arrival_hotel_details.arrival_id = arrivals.id 

            WHERE (
                enquiry.status != 'cancel-at-arrival'
                OR combo_enquiry.id IS NOT NULL
            )
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                    /* NORMAL ENQUIRY FILES */
                    (
                        SUBSTRING(enquiry.enquiry_abbr, 2) = 'KZ'
                        AND (
                                (
                                    enquiry.split_count > 0
                                    AND '2026-04-23' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                                    AND EXISTS (
                                        SELECT 1 
                                        FROM itinerary i 
                                        WHERE i.arrival_id = arrivals.id 
                                        AND i.date = '2026-04-23'
                                        AND i.status != 'deleted'
                                    )
                                )
                                OR
                                (
                                    enquiry.split_count = 0
                                    AND '2026-04-23' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                                )
                            )
                    )
                    
                    OR
                    
                    /* CMB FILE LOGIC */
                    (
                        arrivals.combo_enquiry_id IS NOT NULL
                        SUBSTRING(combo_enquiry.enquiry_abbr, 2) LIKE CONCAT('%', 'KZ', '%')
                        AND ''2026-04-23'' BETWEEN DATE(combo_enquiry.check_in_date) AND DATE(combo_enquiry.check_out_date)
                    )
                )

            GROUP BY arrivals.id
        
ERROR - 2026-04-23 16:39:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:39:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:42:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:42:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:46:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:46:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:46:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:46:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:48:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:48:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:50:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:50:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:16 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:53:55 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:57:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:57:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:58:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:58:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:58:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 16:58:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-23 17:53:15 --> Query error: Unknown column 'ce.min_check_in_date' in 'where clause' - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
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
AND `ce`.`min_check_in_date` >= '2026-04-23'
AND `ce`.`min_check_in_date` <= '2026-05-23'
GROUP BY CASE 
			WHEN enquiry.enquiry_no LIKE 'CMB%' THEN enquiry.id
			ELSE CONCAT(enquiry.id, '-', COALESCE(arrivals.id, 0))
		END
ORDER BY `enquiry`.`id` DESC
