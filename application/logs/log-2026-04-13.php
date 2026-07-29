<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-13 09:44:37 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-13 09:44:37 --> Unable to connect to the database
ERROR - 2026-04-13 09:45:01 --> Severity: Warning --> mysqli::real_connect(): (HY000/2002): No connection could be made because the target machine actively refused it D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-13 09:45:01 --> Unable to connect to the database
ERROR - 2026-04-13 11:06:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'e.is_deleted = 0 
                    
                     AND ((e.enquiry...' at line 49 - Invalid query: 
            WITH RECURSIVE region_split AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining,
                    admin.created AS admin_created
                FROM admin
                WHERE admin.type IN (5, 6)

                UNION ALL

                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)) AS region,
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2)) AS remaining,
                    rs.admin_created
                FROM region_split rs
                WHERE rs.remaining <> ''
            ),

            company_region AS (
                SELECT DISTINCT 
                    LOWER(rs.region) AS region,
                    cd.company AS company_id
                FROM region_split rs
                JOIN company_details cd 
                    ON LOWER(cd.state) = LOWER(rs.region)
                    OR LOWER(cd.country) = LOWER(rs.region)
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
            ),

            -- 1. Agent state BEFORE the period
            start_states AS (
                SELECT 
                    cr.region,
                    cr.company_id,
                    CASE 
                        WHEN COUNT(e.id) = 0 THEN 'no-query'
                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 0 THEN 'not-converted'
                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'single-confirm'
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                LEFT JOIN enquiry e 
                    ON e.company_id = cr.company_id 
                    AND e.is_deleted = 0
                    AND 1=1
                    AND e.query_received_date < '2026-12-31'
                    e.is_deleted = 0 
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY cr.region, cr.company_id
            ),

            -- 2. Events that happened DURING the period
            period_events AS (
                SELECT 
                    cr.region,
                    cr.company_id,
                    COUNT(e.id) AS queries_in_period,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirms_in_period,
                    MIN(CASE WHEN e.status = 'confirm' THEN e.query_received_date END) AS first_confirm_date
                FROM company_region cr
                LEFT JOIN enquiry e 
                    ON e.company_id = cr.company_id 
                    AND e.is_deleted = 0
                    AND 1=1
                    AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                    e.is_deleted = 0 
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                GROUP BY cr.region, cr.company_id
            ),

            -- 3. Combine to determine transitions
            combined AS (
                SELECT 
                    s.region,
                    s.company_id,
                    s.start_state,
                    COALESCE(p.queries_in_period, 0) AS queries_in_period,
                    COALESCE(p.confirms_in_period, 0) AS confirms_in_period,
                    p.first_confirm_date,
                    -- Flag: did this agent get his first-ever confirm during the period?
                    CASE 
                        WHEN s.start_state IN ('no-query', 'not-converted') 
                            AND p.first_confirm_date IS NOT NULL 
                        THEN 1 ELSE 0 
                    END AS got_first_confirm_in_period
                FROM start_states s
                LEFT JOIN period_events p ON s.region = p.region AND s.company_id = p.company_id
            ),

            -- 4. Assign transition type
            transitions AS (
                SELECT 
                    region,
                    company_id,
                    start_state,
                    CASE 
                        WHEN start_state = 'no-query' AND queries_in_period > 0 AND confirms_in_period = 0 
                            THEN 'noq_to_notconv'
                        WHEN start_state = 'no-query' AND confirms_in_period = 1 
                            THEN 'noq_to_single'
                        WHEN start_state = 'no-query' AND confirms_in_period >= 2 
                            THEN 'noq_to_multi'

                        WHEN start_state = 'not-converted' AND confirms_in_period = 1 
                            THEN 'notconv_to_single'
                        WHEN start_state = 'not-converted' AND confirms_in_period >= 2 
                            THEN 'notconv_to_multi'

                        WHEN start_state = 'single-confirm' AND confirms_in_period >= 1 
                            THEN 'single_to_multi'

                        ELSE 'no_change'
                    END AS transition
                FROM combined
            )

            -- 5. Final region‑wise aggregation
            SELECT 
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,

                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,

                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi

            FROM transitions
            WHERE 1=1
            
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:19:44 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_I...' at line 4 - Invalid query: 
            WITH region_data AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                UNION
                WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM (SELECT remaining FROM admin, region_split) rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) FROM region_split
            ),
            
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    COALESCE(
                        (SELECT region FROM region_data WHERE region = LOWER(cd.state)),
                        (SELECT region FROM region_data WHERE region = LOWER(cd.country))
                    ) AS region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) IN (SELECT region FROM region_data)
                    OR LOWER(cd.country) IN (SELECT region FROM region_data))
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-01-01'
                                
                                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                                
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                        
                         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-01-01'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
            
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:20:01 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_I...' at line 4 - Invalid query: 
            WITH region_data AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                UNION
                WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM (SELECT remaining FROM admin, region_split) rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) FROM region_split
            ),
            
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    COALESCE(
                        (SELECT region FROM region_data WHERE region = LOWER(cd.state)),
                        (SELECT region FROM region_data WHERE region = LOWER(cd.country))
                    ) AS region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) IN (SELECT region FROM region_data)
                    OR LOWER(cd.country) IN (SELECT region FROM region_data))
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-01-01'
                                
                                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                                
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                        
                         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-01-01'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
            
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:23:59 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'no-qu...' at line 55 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    COALESCE(
                        (SELECT region FROM region_data WHERE region = LOWER(cd.state)),
                        (SELECT region FROM region_data WHERE region = LOWER(cd.country))
                    ) AS region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) IN (SELECT region FROM region_data)
                    OR LOWER(cd.country) IN (SELECT region FROM region_data))
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                                 AND AND LOWER(cd.state) IN ('maharashtra')
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                     AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                     AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:26:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'no-qu...' at line 55 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
            company_region AS (
                SELECT DISTINCT
                    cd.company AS company_id,
                    COALESCE(
                        (SELECT region FROM region_data WHERE region = LOWER(cd.state)),
                        (SELECT region FROM region_data WHERE region = LOWER(cd.country))
                    ) AS region
                FROM company_details cd
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                AND (LOWER(cd.state) IN (SELECT region FROM region_data)
                    OR LOWER(cd.country) IN (SELECT region FROM region_data))
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 FROM enquiry e
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.state) IN ('maharashtra')
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                                 AND AND LOWER(cd.state) IN ('maharashtra')
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                     AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                     AND AND LOWER(cd.state) IN ('maharashtra')
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:30:58 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
     ...' at line 56 - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
        -- Map each company to a region based on state/country matching region_data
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
        ),
        
        -- Before period status (using 2026-02-01 as cutoff)
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                           AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                           AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        -- Changes during the period
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                       AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:31:14 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
     ...' at line 56 - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
        -- Map each company to a region based on state/country matching region_data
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
        ),
        
        -- Before period status (using 2026-02-01 as cutoff)
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                           AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                           AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        -- Changes during the period
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                       AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra')
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:31:29 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
        -- Map each company to a region based on state/country matching region_data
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
        ),
        
        -- Before period status (using 2026-02-01 as cutoff)
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                          
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                          
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                            
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        -- Changes during the period
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                      
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                   
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                   
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IS NOT NULL
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:33:51 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((...' at line 53 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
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
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:33:59 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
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
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IS NOT NULL
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:34:15 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((...' at line 53 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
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
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:34:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((...' at line 53 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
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
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:34:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.en...' at line 53 - Invalid query: 
            WITH 
                states_list AS (
                    SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
                ),
                admin_regions AS (
                    WITH RECURSIVE region_split AS (
                        SELECT 
                            TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                            TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                        FROM admin
                        WHERE admin.type IN (5, 6)
                        UNION ALL
                        SELECT 
                            TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                            TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                        FROM region_split rs
                        WHERE rs.remaining <> ''
                    )
                    SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
                ),
                region_data AS (
                    SELECT region FROM states_list
                    UNION
                    SELECT region FROM admin_regions
                )
            ,
            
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
            ),
            
            start_states AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'no-query'
                        
                        WHEN NOT EXISTS (
                            SELECT 1 
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                        ) THEN 'not-converted'
                        
                        WHEN (SELECT COUNT(*)
                            FROM enquiry e
                            JOIN company_details cd2 ON cd2.company = e.company_id
                            WHERE e.company_id = cr.company_id
                                AND e.is_deleted = 0
                                AND e.status = 'confirm'
                                AND e.query_received_date < '2026-02-01'
                                
                                 AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            ) = 1 THEN 'single-confirm'
                        
                        ELSE 'multi-confirm'
                    END AS start_state
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            period_changes AS (
                SELECT
                    cr.region,
                    cr.company_id,
                    EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                        AND e.is_deleted = 0
                        AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                        
                         AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS had_enquiry_in_period,
                    
                    (SELECT COUNT(*)
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                    
                     AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS confirms_in_period,
                    
                    (SELECT COUNT(*) = 0
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                    AND e.is_deleted = 0
                    AND e.status = 'confirm'
                    AND e.query_received_date < '2026-02-01'
                    
                     AND AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) AS no_confirm_before_period
                    
                FROM company_region cr
                WHERE cr.region IS NOT NULL
            ),
            
            transitions AS (
                SELECT
                    s.region,
                    s.company_id,
                    s.start_state,
                    p.had_enquiry_in_period,
                    p.confirms_in_period,
                    p.no_confirm_before_period,
                    CASE
                        WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                            THEN 'noq_to_notconv'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                            THEN 'noq_to_single'
                        WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                            THEN 'noq_to_multi'
                            
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_single'
                        WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                            THEN 'notconv_to_multi'
                            
                        WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                            THEN 'single_to_multi'
                            
                        ELSE 'no_change'
                    END AS transition
                FROM start_states s
                LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
            )
            
            SELECT
                region,
                COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
                COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
                
                COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
                COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
                
            FROM transitions
            WHERE 1=1
             AND ces.region IN ('maharashtra')
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-13 12:37:29 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IS NOT NULL
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:31 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:32 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:33 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:37 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:48 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:49 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:37:52 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND ces.region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:38:29 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:38:30 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:38:32 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND LOWER(cd.state) IN ('maharashtra') AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
         AND region IN ('maharashtra')
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:49:00 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                           TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                           TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-02-01'
                          
                           AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-02-01'
                            
                             AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                      
                       AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-02-01' AND '2026-04-30'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-02-01'
                   
                    AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1
         AND ces.region IS NOT NULL
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 12:49:00 --> Severity: Warning --> Undefined variable $dynamic_region_condition D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7423
ERROR - 2026-04-13 12:49:23 --> Severity: Warning --> Undefined variable $dynamic_region_condition D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 7423
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:07 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 277
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_notconv D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 278
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 279
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$noq_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 280
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 283
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_single D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 284
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$notconv_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 285
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$total_single_confirm D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 288
ERROR - 2026-04-13 13:07:08 --> Severity: Warning --> Undefined property: stdClass::$single_to_multi D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 289
ERROR - 2026-04-13 13:15:25 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
        WITH region_data AS (
            SELECT DISTINCT LOWER(TRIM(cd.state)) AS region
            FROM company_details cd
            JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1' AND cd.status = 'active'
              AND cd.state IS NOT NULL AND cd.state != ''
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
              AND LOWER(cd.state) = rd.region
        ),
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-13'
                    ) THEN 'no-query'
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                          AND e.status = 'confirm' AND e.query_received_date < '2026-01-13'
                    ) THEN 'not-converted'
                    WHEN (SELECT COUNT(*) FROM enquiry e
                          WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                            AND e.status = 'confirm' AND e.query_received_date < '2026-01-13') = 1
                    THEN 'single-confirm'
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 FROM enquiry e
                    WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-13' AND '2026-04-13'
                ) AS had_enquiry_in_period,
                (SELECT COUNT(*) FROM enquiry e
                 WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-13' AND '2026-04-13'
                ) AS confirms_in_period,
                (SELECT COUNT(*) = 0 FROM enquiry e
                 WHERE e.company_id = cr.company_id AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-13'
                ) AS no_confirm_before_period
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0 THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1 THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2 THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1 THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1 THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1 THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1  AND ces.region IS NOT NULL
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 13:30:29 --> Query error: Unknown column 'ces.region' in 'where clause' - Invalid query: 
        WITH 
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(cd.state)) AS region
                FROM company_details cd
                JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1' AND cd.status = 'active'
                  AND cd.state IS NOT NULL AND cd.state != ''
            )
        ,
        company_region AS (
            SELECT DISTINCT
                cd.company AS company_id,
                rd.region
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            CROSS JOIN region_data rd
            WHERE c.is_deleted != '1'
              AND cd.status = 'active'
              AND LOWER(cd.state) = rd.region
        ),
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'no-query'
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                    ) THEN 'not-converted'
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                         ) = 1 THEN 'single-confirm'
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS had_enquiry_in_period,
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS confirms_in_period,
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND LOWER(cd2.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' 
                            AND e.enquiry_no NOT LIKE '%CMB%'))
                ) AS no_confirm_before_period
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0 THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1 THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2 THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1 THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1 THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1 THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1  AND ces.region IS NOT NULL
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT 
                        TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                        TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT 
                        TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                        TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
        -- Map each company to a region based on state/country matching region_data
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
        ),
        
        -- Before period status (using 2026-01-01 as cutoff)
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                          
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                          
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                            
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        -- Changes during the period
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                      
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                   
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                   
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                        
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                        
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                        
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
            
        FROM transitions
        WHERE 1=1
        
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                           TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                           TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1
        
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            states_list AS (
                SELECT DISTINCT LOWER(TRIM(name)) AS region FROM states WHERE country_id = 101
            ),
            admin_regions AS (
                WITH RECURSIVE region_split AS (
                    SELECT TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                           TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                    FROM admin
                    WHERE admin.type IN (5, 6)
                    UNION ALL
                    SELECT TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)),
                           TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
                    FROM region_split rs
                    WHERE rs.remaining <> ''
                )
                SELECT DISTINCT LOWER(TRIM(region)) AS region FROM region_split
            ),
            region_data AS (
                SELECT region FROM states_list
                UNION
                SELECT region FROM admin_regions
            )
        ,
        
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
        ),
        
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 
                    FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
                
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                p.had_enquiry_in_period,
                p.confirms_in_period,
                p.no_confirm_before_period,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0
                        THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1
                        THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2
                        THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1
                        THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1
                        THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1
        
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(cd.state)) AS region
                FROM company_details cd
                JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1' AND cd.status = 'active'
                  AND cd.state IS NOT NULL AND cd.state != ''
            )
        ,
        company_region AS (
            SELECT DISTINCT
                cd.company AS company_id,
                rd.region
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            CROSS JOIN region_data rd
            WHERE c.is_deleted != '1'
              AND cd.status = 'active'
              AND LOWER(cd.state) = rd.region
        ),
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0 THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1 THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2 THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1 THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1 THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1 THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1 
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(cd.state)) AS region
                FROM company_details cd
                JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1' AND cd.status = 'active'
                  AND cd.state IS NOT NULL AND cd.state != ''
            )
        ,
        company_region AS (
            SELECT DISTINCT
                cd.company AS company_id,
                rd.region
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            CROSS JOIN region_data rd
            WHERE c.is_deleted != '1'
              AND cd.status = 'active'
              AND LOWER(cd.state) = rd.region
        ),
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0 THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1 THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2 THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1 THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1 THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1 THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1 
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 14:33:23 --> Severity: Warning --> mysqli::real_connect(): (HY000/2006): MySQL server has gone away D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-13 14:33:23 --> Severity: Warning --> mysqli::real_connect(): (HY000/2006): MySQL server has gone away D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 211
ERROR - 2026-04-13 14:33:23 --> Unable to set database connection charset: utf8mb4
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `user_activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES ('13', 'Agent Activity Status Report Search', 'Search: {\"location\":null,\"country\":\"\",\"country_id\":\"\",\"state\":\"Maharashtra, \",\"city\":\"\",\"company_id\":null,\"sales\":\"\",\"time_period\":\"\",\"quarter\":\"\",\"date_from\":\"\",\"date_to\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36')
ERROR - 2026-04-13 14:33:23 --> Unable to connect to the database
ERROR - 2026-04-13 14:33:23 --> Unable to connect to the database
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:23 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `user_activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES ('13', 'Query Board View', 'Query Board: View', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36')
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `user_activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES ('13', 'Query Board View', 'Query Board: View', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36')
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `user_activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES ('13', 'Query Board View', 'Query Board: View', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36')
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> touch(): Unable to create file D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i because Permission denied D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 257
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> session_write_close(): Failed to write session data using user defined save handler. (session.save_path: D:\xampp\tmp, handler: CI_SessionWrapper::write) Unknown 0
ERROR - 2026-04-13 14:33:24 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_session1mrqtb9tvd27f31ntbt1h8uackcr8v2i D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: INSERT INTO `user_activity_logs` (`user_id`, `action`, `details`, `ip_address`, `user_agent`) VALUES ('13', 'Query Board View', 'Query Board: View', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36')
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: 
                SELECT 
                    COUNT(a.id) AS cnt,
                    CASE 
                        WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                        ELSE e.enquiry_abbr
                    END AS enquiry_abbr
                FROM arrivals a
                LEFT JOIN enquiry e ON e.id = a.enquiry_id
                LEFT JOIN combo_enquiry ce ON ce.id = a.combo_enquiry_id
                WHERE a.status = "in-progress"
                AND DATE(a.created) = "2026-04-13"
                GROUP BY CASE 
                    WHEN a.combo_enquiry_id IS NOT NULL THEN ce.enquiry_abbr
                    ELSE e.enquiry_abbr
                END
            
ERROR - 2026-04-13 14:33:24 --> Query error: MySQL server has gone away - Invalid query: SELECT count(arrivals.id) as cnt FROM arrivals JOIN enquiry ON enquiry.id=arrivals.enquiry_id WHERE arrivals.status="in-progress" AND date(arrivals.created) = "2026-04-13"
ERROR - 2026-04-13 14:35:06 --> Query error: Table 'kazin_07_mar.region_split_recursive' doesn't exist - Invalid query: 
        WITH 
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
        )
    ,
        -- Map each company to its region (based on state or country matching region_data)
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
        ),
        -- Enquiry data aggregated per company, split by before/during period
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY e.company_id
        )
        SELECT
            cr.region,
            -- Total agents per region (all companies mapped to that region)
            COUNT(DISTINCT cr.company_id) AS total_agents,
            -- Start state counts
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
            -- Transitions from no-query
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
            -- Transitions from not-converted
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
            -- Transitions from single-confirm
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
        FROM company_region cr
        LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
        WHERE cr.region IS NOT NULL
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: 
            SELECT LOWER(enquiry.status) AS status, COUNT(*) AS status_cnt
            FROM enquiry
            LEFT JOIN arrivals ON arrivals.enquiry_id = enquiry.id
            
            WHERE enquiry.is_deleted = 0 AND YEAR(enquiry.check_in_date) = 2026
            GROUP BY LOWER(enquiry.status)
        
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: 
        WITH 
            region_data AS (
                SELECT DISTINCT LOWER(TRIM(cd.state)) AS region
                FROM company_details cd
                JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1' AND cd.status = 'active'
                  AND cd.state IS NOT NULL AND cd.state != ''
            )
        ,
        company_region AS (
            SELECT DISTINCT
                cd.company AS company_id,
                rd.region
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            CROSS JOIN region_data rd
            WHERE c.is_deleted != '1'
              AND cd.status = 'active'
              AND LOWER(cd.state) = rd.region
        ),
        start_states AS (
            SELECT
                cr.region,
                cr.company_id,
                CASE
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'no-query'
                    WHEN NOT EXISTS (
                        SELECT 1 FROM enquiry e
                        JOIN company_details cd2 ON cd2.company = e.company_id
                        WHERE e.company_id = cr.company_id
                          AND e.is_deleted = 0
                          AND e.status = 'confirm'
                          AND e.query_received_date < '2026-01-01'
                          
                           AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    ) THEN 'not-converted'
                    WHEN (SELECT COUNT(*)
                          FROM enquiry e
                          JOIN company_details cd2 ON cd2.company = e.company_id
                          WHERE e.company_id = cr.company_id
                            AND e.is_deleted = 0
                            AND e.status = 'confirm'
                            AND e.query_received_date < '2026-01-01'
                            
                             AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                         ) = 1 THEN 'single-confirm'
                    ELSE 'multi-confirm'
                END AS start_state
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        period_changes AS (
            SELECT
                cr.region,
                cr.company_id,
                EXISTS (
                    SELECT 1 FROM enquiry e
                    JOIN company_details cd2 ON cd2.company = e.company_id
                    WHERE e.company_id = cr.company_id
                      AND e.is_deleted = 0
                      AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                      
                       AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS had_enquiry_in_period,
                (SELECT COUNT(*)
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS confirms_in_period,
                (SELECT COUNT(*) = 0
                 FROM enquiry e
                 JOIN company_details cd2 ON cd2.company = e.company_id
                 WHERE e.company_id = cr.company_id
                   AND e.is_deleted = 0
                   AND e.status = 'confirm'
                   AND e.query_received_date < '2026-01-01'
                   
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                ) AS no_confirm_before_period
            FROM company_region cr
            WHERE cr.region IS NOT NULL
        ),
        transitions AS (
            SELECT
                s.region,
                s.company_id,
                s.start_state,
                CASE
                    WHEN s.start_state = 'no-query' AND p.had_enquiry_in_period = 1 AND p.confirms_in_period = 0 THEN 'noq_to_notconv'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period = 1 THEN 'noq_to_single'
                    WHEN s.start_state = 'no-query' AND p.confirms_in_period >= 2 THEN 'noq_to_multi'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period = 1 AND p.no_confirm_before_period = 1 THEN 'notconv_to_single'
                    WHEN s.start_state = 'not-converted' AND p.confirms_in_period >= 2 AND p.no_confirm_before_period = 1 THEN 'notconv_to_multi'
                    WHEN s.start_state = 'single-confirm' AND p.confirms_in_period >= 1 THEN 'single_to_multi'
                    ELSE 'no_change'
                END AS transition
            FROM start_states s
            LEFT JOIN period_changes p ON s.region = p.region AND s.company_id = p.company_id
        )
        SELECT
            region,
            COUNT(DISTINCT CASE WHEN start_state = 'no-query' THEN company_id END) AS total_no_query,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_notconv' THEN company_id END) AS noq_to_notconv,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_single' THEN company_id END) AS noq_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'noq_to_multi' THEN company_id END) AS noq_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'not-converted' THEN company_id END) AS total_not_converted,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_single' THEN company_id END) AS notconv_to_single,
            COUNT(DISTINCT CASE WHEN transition = 'notconv_to_multi' THEN company_id END) AS notconv_to_multi,
            COUNT(DISTINCT CASE WHEN start_state = 'single-confirm' THEN company_id END) AS total_single_confirm,
            COUNT(DISTINCT CASE WHEN transition = 'single_to_multi' THEN company_id END) AS single_to_multi
        FROM transitions
        WHERE 1=1 
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: SELECT admin.*,login_otp_details.otp_code FROM login_otp_details  JOIN admin ON admin.id = login_otp_details.admin_id WHERE  login_otp_details.verified = "no" AND login_otp_details.id = 36207 AND login_otp_details.admin_id = 13 AND otp_sent_time > 1776073199
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: SELECT *
FROM `states`
WHERE `country_id` = 101
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: SELECT *
FROM `states`
WHERE `country_id` = 101
ERROR - 2026-04-13 15:39:59 --> Query error: MySQL server has gone away - Invalid query: SELECT *
FROM `states`
WHERE `country_id` = 101
ERROR - 2026-04-13 15:45:02 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enqui...' at line 44 - Invalid query: 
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
            -- Map each company to its region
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
            ),
            -- Aggregate enquiry data once per company
            enquiry_agg AS (
                SELECT
                    e.company_id,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                    COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                    COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
                FROM enquiry e
                LEFT JOIN company_details cd2 ON cd2.company = e.company_id
                WHERE e.is_deleted = 0
                 AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
                GROUP BY e.company_id
            )
            SELECT
                cr.region,
                COUNT(DISTINCT cr.company_id) AS total_agents,
                -- Start state counts
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
                -- Transitions from no-query
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
                -- Transitions from not-converted
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
                SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
                -- Transitions from single-confirm
                SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
            FROM company_region cr
            LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
            WHERE cr.region IS NOT NULL
            GROUP BY cr.region
            HAVING total_agents > 0
            ORDER BY cr.region
        
ERROR - 2026-04-13 15:53:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enqui...' at line 44 - Invalid query: 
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
        -- Map each company to its region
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
        ),
        -- Aggregate enquiry data once per company
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
            GROUP BY e.company_id
        )
        SELECT
            cr.region,
            COUNT(DISTINCT cr.company_id) AS total_agents,
            -- Start state counts
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
            -- Transitions from no-query
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
            -- Transitions from not-converted
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
            -- Transitions from single-confirm
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
        FROM company_region cr
        LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
        WHERE cr.region IS NOT NULL
           AND region IN ('maharashtra')   -- ✅ THIS LINE ADDED – applies state/country filter
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 15:56:05 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enqui...' at line 45 - Invalid query: 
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
        -- Map each company to its region, and apply city/country filters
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
                 -- ✅ Applies city, country, etc. to the company list
        ),
        -- Aggregate enquiry data once per company (with all filters)
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
            GROUP BY e.company_id
        )
        SELECT
            cr.region,
            COUNT(DISTINCT cr.company_id) AS total_agents,
            -- Start state counts
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 THEN 1 ELSE 0 END) AS total_no_query,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 THEN 1 ELSE 0 END) AS total_not_converted,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 THEN 1 ELSE 0 END) AS total_single_confirm,
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) >= 2 THEN 1 ELSE 0 END) AS total_multi_confirm,
            -- Transitions from no-query
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.total_during, 0) > 0 AND COALESCE(ea.confirm_during, 0) = 0 THEN 1 ELSE 0 END) AS noq_to_notconv,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS noq_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS noq_to_multi,
            -- Transitions from not-converted
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) = 1 THEN 1 ELSE 0 END) AS notconv_to_single,
            SUM(CASE WHEN COALESCE(ea.total_before, 0) > 0 AND COALESCE(ea.confirm_before, 0) = 0 AND COALESCE(ea.confirm_during, 0) >= 2 THEN 1 ELSE 0 END) AS notconv_to_multi,
            -- Transitions from single-confirm
            SUM(CASE WHEN COALESCE(ea.confirm_before, 0) = 1 AND COALESCE(ea.confirm_during, 0) >= 1 THEN 1 ELSE 0 END) AS single_to_multi
        FROM company_region cr
        LEFT JOIN enquiry_agg ea ON ea.company_id = cr.company_id
        WHERE cr.region IS NOT NULL
           AND region IN ('maharashtra')   -- ✅ State/region filter
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 15:58:57 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
     ...' at line 31 - Invalid query: 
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
               AND AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 15:58:58 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
     ...' at line 31 - Invalid query: 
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
               AND AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:01:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
     ...' at line 31 - Invalid query: 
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
               AND AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:01:30 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
     ...' at line 31 - Invalid query: 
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
               AND AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:01:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
     ...' at line 31 - Invalid query: 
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
               AND AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:03:50 --> Query error: Unknown column 'cd.city' in 'where clause' - Invalid query: 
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
               AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:03:51 --> Query error: Unknown column 'cd.city' in 'where clause' - Invalid query: 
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
               AND LOWER(cd.city) IN ('mumbai')
        ),
        enquiry_agg AS (
            SELECT
                e.company_id,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' THEN 1 END) AS total_before,
                COUNT(CASE WHEN e.query_received_date < '2026-01-01' AND e.status = 'confirm' THEN 1 END) AS confirm_before,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' THEN 1 END) AS total_during,
                COUNT(CASE WHEN e.query_received_date BETWEEN '2026-01-01' AND '2026-12-31' AND e.status = 'confirm' THEN 1 END) AS confirm_during
            FROM enquiry e
            LEFT JOIN company_details cd2 ON cd2.company = e.company_id
            WHERE e.is_deleted = 0
               AND LOWER(cd.city) IN ('mumbai') AND ((e.enquiry_abbr LIKE 'FGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GGE%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IGE%' AND e.enquiry_no NOT LIKE '%CMB%'))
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
           AND region IN ('maharashtra')
        GROUP BY cr.region
        HAVING total_agents > 0
        ORDER BY cr.region
    
ERROR - 2026-04-13 16:54:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 16:54:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 16:58:26 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 16:58:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 16:59:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 16:59:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:05:26 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:05:26 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:05:48 --> Severity: Warning --> Undefined property: stdClass::$companyName D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8269
ERROR - 2026-04-13 17:09:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:09:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Undefined variable $showRevenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8369
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8377
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8378
ERROR - 2026-04-13 17:12:52 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8379
ERROR - 2026-04-13 17:34:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:34:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:35:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:35:31 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:36:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:36:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:37:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:37:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:38:58 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:38:58 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:39:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:39:18 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:40:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:40:27 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:41:45 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:41:46 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:42:14 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:42:14 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:44:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:44:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:44:22 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:44:22 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:49:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:49:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:49:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:49:23 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:56:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:56:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:57:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:57:43 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:58:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-13 17:58:34 --> 404 Page Not Found: Assets/admin
