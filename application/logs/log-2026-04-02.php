<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-02 12:58:23 --> Query error: Unknown column 'rs.region' in 'where clause' - Invalid query: 
            WITH RECURSIVE
            -- Step 1: Split regions from admin(s) that match admin.type IN (5, 6)
            region_split AS (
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
            -- Distinct regions
            distinct_regions AS (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ),
            -- Base companies that match the region condition and other non‑date filters
            base_companies AS (
                SELECT DISTINCT e.company_details_id AS company_id
                FROM enquiry e
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    -- Apply dynamic region condition via EXISTS
                    AND EXISTS (
                        SELECT 1
                        FROM distinct_regions dr
                        WHERE 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                    )
            ),
            -- Previous period: all enquiries before '2026-03-01'
            prev_enquiries AS (
                SELECT
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no,
                    -- Determine if this enquiry counts as 'confirmed' using (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ) condition
                    CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END AS is_confirmed
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND e.query_received_date < '2026-03-01'
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND EXISTS (
                        SELECT 1
                        FROM distinct_regions dr
                        WHERE 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                    )
            ),
            -- Current period: enquiries within the date range
            curr_enquiries AS (
                SELECT
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no,
                    CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END AS is_confirmed
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND e.query_received_date BETWEEN '2026-03-01' AND '2026-03-31'
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND EXISTS (
                        SELECT 1
                        FROM distinct_regions dr
                        WHERE 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                    )
            ),
            -- Compute status for each company in previous period
            prev_status AS (
                SELECT
                    company_details_id,
                    CASE
                        WHEN SUM(is_confirmed) > 1 THEN 'queries-converted'
                        WHEN SUM(is_confirmed) = 1 THEN 'only-one-query-converted'
                        WHEN COUNT(*) > 0 THEN 'query-received-but-not-converted'
                        ELSE 'no-query'
                    END AS status
                FROM prev_enquiries
                GROUP BY company_details_id
            ),
            -- Compute status for each company in current period
            curr_status AS (
                SELECT
                    company_details_id,
                    CASE
                        WHEN SUM(is_confirmed) > 1 THEN 'queries-converted'
                        WHEN SUM(is_confirmed) = 1 THEN 'only-one-query-converted'
                        WHEN COUNT(*) > 0 THEN 'query-received-but-not-converted'
                        ELSE 'no-query'
                    END AS status
                FROM curr_enquiries
                GROUP BY company_details_id
            ),
            -- Combine base companies with their statuses (coalesce to 'no-query' if missing)
            combined AS (
                SELECT
                    bc.company_id,
                    COALESCE(prev.status, 'no-query') AS prev_status,
                    COALESCE(curr.status, 'no-query') AS curr_status
                FROM base_companies bc
                LEFT JOIN prev_status prev ON bc.company_id = prev.company_details_id
                LEFT JOIN curr_status curr ON bc.company_id = curr.company_details_id
            )
            -- Count transitions
            SELECT
                CONCAT(prev_status, ' -> ', curr_status) AS transition,
                COUNT(*) AS agent_count
            FROM combined
            GROUP BY prev_status, curr_status
            ORDER BY transition
        
ERROR - 2026-04-02 15:08:41 --> Query error: Unknown column 'cd.is_deleted' in 'where clause' - Invalid query: 
        WITH RECURSIVE
        -- 1. Get all enquiries without any premature filtering on (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )
        all_enquiries AS (
            SELECT
                e.id,
                e.company_details_id,
                e.status,
                e.enquiry_abbr,
                e.enquiry_no
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0
                AND 1=1
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                
        ),
        -- 2. For each company, determine its status using your CASE logic
        company_status AS (
            SELECT 
                c.company_details_id,
                CASE 
                    WHEN (
                        SELECT COUNT(*) 
                        FROM all_enquiries eq
                        WHERE eq.company_details_id = c.company_details_id
                        AND eq.status = 'confirm'
                    ) > 1 THEN 'queries-converted'

                    WHEN (
                        SELECT COUNT(*) 
                        FROM all_enquiries eq
                        WHERE eq.company_details_id = c.company_details_id
                        AND eq.status = 'confirm'
                    ) = 1 THEN 'only-one-query-converted'

                    WHEN EXISTS (
                        SELECT 1 
                        FROM all_enquiries eq
                        WHERE eq.company_details_id = c.company_details_id
                        AND eq.status != 'confirm'
                    ) THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status
            FROM (SELECT DISTINCT company_details_id FROM all_enquiries) c
            -- Also include companies that have no enquiries at all? 
            -- We'll handle that via LEFT JOIN later with company_details master list
        ),
        -- 3. Include all companies (even those with zero enquiries) by joining with company_details
        all_companies AS (
            SELECT DISTINCT cd.company_id AS company_details_id
            FROM company_details cd
            WHERE cd.is_deleted = 0
        ),
        company_status_with_none AS (
            SELECT 
                ac.company_details_id,
                COALESCE(cs.enquiry_status, 'no-query') AS enquiry_status
            FROM all_companies ac
            LEFT JOIN company_status cs ON cs.company_details_id = ac.company_details_id
        ),
        -- 4. Region splitting (unchanged)
        region_split AS (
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
        distinct_regions AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
        )
        -- 5. Final aggregation: count companies per region by status
        SELECT 
            dr.region,
            COUNT(CASE WHEN cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_agents,
            COUNT(CASE WHEN cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_agents,
            COUNT(CASE WHEN cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_agents,
            COUNT(CASE WHEN cs.enquiry_status = 'no-query' THEN 1 END) AS gray_agents,
            -- Optional: total queries (only those matching (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ) if you need)
            COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 END) AS total_queries,
            -- Other metrics can be added similarly
            SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_queries,
            SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS cancel_at_arrival,
            SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS fit_count,
            SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS git_count,
            SUM(CASE 
                    WHEN a.status IN ('complete','file-closed','in-progress') 
                    AND a.currency = 'dollar' 
                    THEN a.client_billing 
                    ELSE 0 
                END) AS total_revenue,
            SUM(CASE 
                    WHEN a.status IN ('complete','file-closed','in-progress') AND a.split_number != 0 
                        THEN COALESCE(a.num_adults, 0) + COALESCE(a.num_child, 0)
                    WHEN a.status IN ('complete','file-closed','in-progress') AND a.split_number = 0 
                        THEN COALESCE(e.number_persons, 0) + COALESCE(e.number_child, 0)
                    ELSE 0 
                END) AS total_pax
        FROM distinct_regions dr
        LEFT JOIN company_details cd ON 1=1  -- cross join with region? Actually we need to link region to company via dynamic_region_condition
        LEFT JOIN all_enquiries e ON e.company_details_id = cd.company_id
        LEFT JOIN arrivals a ON a.enquiry_id = e.id
        LEFT JOIN company_status_with_none cs ON cs.company_details_id = cd.company_id
        WHERE 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
          AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
          
        GROUP BY dr.region
    
ERROR - 2026-04-02 16:46:55 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_create...' at line 66 - Invalid query: 
            WITH RECURSIVE
            filtered_enquiries AS (
                SELECT
                    e.id,
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%'))
                    
            ),
            company_status AS (
                SELECT
                    company_details_id,
                    CASE
                        WHEN confirmed_count > 1 THEN 'queries-converted'
                        WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                        WHEN total_count > 0 THEN 'query-received-but-not-converted'
                        ELSE 'no-query'
                    END AS enquiry_status
                FROM (
                    SELECT
                        company_details_id,
                        COUNT(*) AS total_count,
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            region_split AS (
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
            )
            SELECT 
                LOWER(rs.region) AS region,

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) THEN 1 END) AS total_queries,

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'queries-converted' THEN e.company_details_id END) AS agents_green,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'only-one-query-converted' THEN e.company_details_id END) AS agents_orange,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'query-received-but-not-converted' THEN e.company_details_id END) AS agents_blue,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'no-query' THEN e.company_details_id END) AS agents_gray,

            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                
                

            GROUP BY rs.region
        
ERROR - 2026-04-02 16:47:14 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_create...' at line 67 - Invalid query: 
            WITH RECURSIVE
            filtered_enquiries AS (
                SELECT
                    e.id,
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND YEAR(e.check_in_date) = '2026'
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%'))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%'))
            ),
            company_status AS (
                SELECT
                    company_details_id,
                    CASE
                        WHEN confirmed_count > 1 THEN 'queries-converted'
                        WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                        WHEN total_count > 0 THEN 'query-received-but-not-converted'
                        ELSE 'no-query'
                    END AS enquiry_status
                FROM (
                    SELECT
                        company_details_id,
                        COUNT(*) AS total_count,
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            region_split AS (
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
            )
            SELECT 
                LOWER(rs.region) AS region,

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) THEN 1 END) AS total_queries,

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'queries-converted' THEN e.company_details_id END) AS agents_green,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'only-one-query-converted' THEN e.company_details_id END) AS agents_orange,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'query-received-but-not-converted' THEN e.company_details_id END) AS agents_blue,
                COUNT(DISTINCT CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')) AND cs.enquiry_status = 'no-query' THEN e.company_details_id END) AS agents_gray,

            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND YEAR(e.check_in_date) = '2026'
                
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%'))

            GROUP BY rs.region
        
ERROR - 2026-04-02 17:14:08 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8477
ERROR - 2026-04-02 17:14:19 --> Severity: Warning --> Undefined variable $additional_where D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8505
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8531
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8532
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8533
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8534
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8535
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-02 17:14:21 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-02 17:15:09 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8475
ERROR - 2026-04-02 17:32:31 --> Severity: Warning --> Undefined variable $locations D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 45
ERROR - 2026-04-02 17:32:31 --> Severity: error --> Exception: asort(): Argument #1 ($array) must be of type array, null given D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 73
ERROR - 2026-04-02 17:34:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 17:34:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 17:35:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 17:35:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 17:40:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 17:40:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:00:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:00:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:11:43 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8475
ERROR - 2026-04-02 18:15:11 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8475
ERROR - 2026-04-02 18:15:12 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_agent_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8475
ERROR - 2026-04-02 18:20:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:20:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:20:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 18:20:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-02 20:39:11 --> Severity: Warning --> Undefined variable $locations D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 45
ERROR - 2026-04-02 20:39:11 --> Severity: error --> Exception: asort(): Argument #1 ($array) must be of type array, null given D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 73
ERROR - 2026-04-02 20:40:39 --> Severity: Warning --> Undefined variable $locations D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 45
ERROR - 2026-04-02 20:40:39 --> Severity: error --> Exception: asort(): Argument #1 ($array) must be of type array, null given D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 73
ERROR - 2026-04-02 20:43:46 --> Severity: Warning --> Undefined variable $locations D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 45
ERROR - 2026-04-02 20:43:46 --> Severity: error --> Exception: asort(): Argument #1 ($array) must be of type array, null given D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 73
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 230
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$total_rows D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 231
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$no_query D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 232
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$query_received_but_not_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$only_one_query_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 234
ERROR - 2026-04-02 20:49:24 --> Severity: Warning --> Undefined property: stdClass::$queries_converted D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 235
ERROR - 2026-04-02 21:41:59 --> Severity: error --> Exception: Call to undefined method Report_model::get_agent_status_with_company_breakdown() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8791
ERROR - 2026-04-02 21:42:27 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- All companies that belong to each region (using dynamic condition)
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                rd.admin_created,
                cd.company AS company_id,
                cd.id AS company_details_id
            FROM region_data rd
            JOIN company_details cd 
                ON 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
            END
        
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        -- Enquiry statistics per company, left‑joined so companies with 0 enquiries appear
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:49:33 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- First, get all eligible companies (active, not deleted, with optional country/state/city filters)
        eligible_companies AS (
            SELECT 
                cd.id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        -- Match each company to all possible regions using the dynamic condition
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                -- Priority: 1 = state match, 2 = country match (lower number = higher priority)
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        -- Assign each company to its best (lowest priority) region
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        -- Final list of companies with exactly one region (no duplicates)
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        -- Enquiry statistics (left join so companies with 0 enquiries are included)
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:49:57 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- First, get all eligible companies (active, not deleted, with optional country/state/city filters)
        eligible_companies AS (
            SELECT 
                cd.company_id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        -- Match each company to all possible regions using the dynamic condition
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                -- Priority: 1 = state match, 2 = country match (lower number = higher priority)
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        -- Assign each company to its best (lowest priority) region
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        -- Final list of companies with exactly one region (no duplicates)
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        -- Enquiry statistics (left join so companies with 0 enquiries are included)
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:51:08 --> Query error: Duplicate query name `company_region_matches` in WITH clause - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- Match companies to regions with dynamic condition, then assign priority
        company_region_matches AS (
            SELECT 
                cd.id AS company_details_id,
                cd.company AS company_id,
                rd.region,
                rd.admin_created,
                -- Priority: 1 for state match (if dynamic condition includes state), 2 for country-only match
                CASE 
                    WHEN LOWER(cd.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM company_details cd
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
                AND c.is_deleted != '1'  -- Need to join company
                AND cd.status = 'active'
                
        ),
        -- Ensure we join company table for is_deleted
        -- Actually we need to include company table in the cross join condition
        -- Let's restructure: first filter company_details with active and company not deleted
        eligible_companies AS (
            SELECT cd.id AS company_details_id, cd.company AS company_id, cd.state, cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        company_region_matches AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        -- Assign each company to the highest priority region (lowest number)
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_matches
        ),
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        -- Enquiry stats
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:51:23 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- First, get all eligible companies (active, not deleted, with optional country/state/city filters)
        eligible_companies AS (
            SELECT 
                cd.company_id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        -- Match each company to all possible regions using the dynamic condition
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                -- Priority: 1 = state match, 2 = country match (lower number = higher priority)
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        -- Assign each company to its best (lowest priority) region
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        -- Final list of companies with exactly one region (no duplicates)
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        -- Enquiry statistics (left join so companies with 0 enquiries are included)
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:52:06 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- First, get all eligible companies (active, not deleted, with optional country/state/city filters)
        eligible_companies AS (
            SELECT 
                cd.company_id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        -- Match each company to all possible regions using the dynamic condition
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                -- Priority: 1 = state match, 2 = country match (lower number = higher priority)
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        -- Assign each company to its best (lowest priority) region
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        -- Final list of companies with exactly one region (no duplicates)
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        -- Enquiry statistics (left join so companies with 0 enquiries are included)
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:53:00 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        eligible_companies AS (
            SELECT 
                cd.id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 21:53:26 --> Query error: Unknown column 'cd.state' in 'where clause' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        eligible_companies AS (
            SELECT 
                cd.company_id AS company_details_id,
                cd.company AS company_id,
                cd.state,
                cd.country
            FROM company_details cd
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        company_region_candidates AS (
            SELECT 
                ec.company_details_id,
                ec.company_id,
                rd.region,
                rd.admin_created,
                CASE 
                    WHEN LOWER(ec.state) = rd.region THEN 1
                    ELSE 2
                END AS match_priority
            FROM eligible_companies ec
            CROSS JOIN region_data rd
            WHERE 
        CASE 
            WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                THEN (LOWER(cd.state) = rd.region AND LOWER(cd.country) = 'india')
            ELSE 
                (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
        END
    
        ),
        best_region_per_company AS (
            SELECT 
                company_details_id,
                company_id,
                region,
                admin_created,
                ROW_NUMBER() OVER (PARTITION BY company_details_id ORDER BY match_priority) AS rn
            FROM company_region_candidates
        ),
        all_companies_in_region AS (
            SELECT 
                region,
                admin_created,
                company_id,
                company_details_id
            FROM best_region_per_company
            WHERE rn = 1
        ),
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY acr.region, acr.company_details_id
        ),
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 22:12:44 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region
            FROM region_split
        ),
        -- Original logic: all company_details rows that match the region (state OR country)
        all_company_details_in_region AS (
            SELECT DISTINCT
                rd.region,
                cd.company AS company_id,
                cd.id AS company_details_id,
                cd.state,
                cd.country
            FROM region_data rd
            JOIN company_details cd 
                ON LOWER(cd.state) = rd.region 
                OR LOWER(cd.country) = rd.region
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                 AND LOWER(cd.state) IN ('maharashtra')
        ),
        -- Deduplicate companies per region (each company counted once per region)
        companies_per_region AS (
            SELECT 
                region,
                company_id,
                MIN(company_details_id) AS company_details_id  -- arbitrary, just for joining
            FROM all_company_details_in_region
            GROUP BY region, company_id
        ),
        -- Enquiry statistics per company (left join so zero‑enquiry companies are included)
        company_enquiry_stats AS (
            SELECT
                cpr.region,
                cpr.company_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM companies_per_region cpr
            LEFT JOIN enquiry e ON e.company_id = cpr.company_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%')
                
            GROUP BY cpr.region, cpr.company_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Final aggregation by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 22:21:28 --> Severity: error --> Exception: Call to undefined method Report_model::get_agent_company_status_by_date() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8773
ERROR - 2026-04-02 22:21:36 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
        region_data AS (
            SELECT DISTINCT LOWER(region) AS region, admin_created
            FROM region_split
        ),
        -- All companies that belong to each region (using dynamic condition)
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                rd.admin_created,
                cd.company AS company_id,
                cd.id AS company_details_id
            FROM region_data rd
            JOIN company_details cd 
                ON (LOWER(cd.state) = rd.region OR LOWER(cd.country) = rd.region)
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                 AND LOWER(cd.state) IN ('maharashtra')
        ),
        -- Enquiry statistics per company, left‑joined so companies with 0 enquiries appear
        company_enquiry_stats AS (
            SELECT
                acr.region,
                acr.company_details_id,
                COUNT(e.id) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN enquiry e ON e.company_details_id = acr.company_details_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                
            GROUP BY acr.region, acr.company_details_id
        ),
        -- Classify each company's status
        company_status AS (
            SELECT
                region,
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_enquiries > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_enquiries AS total_query_for_company
            FROM company_enquiry_stats
        )
        -- Aggregate by region
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_status
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-02 22:24:33 --> Severity: Warning --> Undefined variable $locations D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 45
ERROR - 2026-04-02 22:24:33 --> Severity: error --> Exception: asort(): Argument #1 ($array) must be of type array, null given D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 73
ERROR - 2026-04-02 22:28:07 --> Severity: error --> Exception: Too few arguments to function Report_model::get_agent_company_status_by_date(), 7 passed in D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php on line 8859 and exactly 8 expected D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 2240
