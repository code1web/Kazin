<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-03 10:18:00 --> Query error: Unknown column 'ec.state' in 'on clause' - Invalid query: 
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
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                cd.company AS company_id
            FROM region_data rd
            JOIN company_details cd ON 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(ec.state) = rd.region AND LOWER(ec.country) = 'india')
                ELSE 
                    (LOWER(ec.state) = rd.region OR LOWER(ec.country) = rd.region)
            END
        
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                
        ),
        company_enquiry_stats AS (
            SELECT
                ac.region,
                ac.company_id,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_enquiries,
                SUM(CASE WHEN e.status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM all_companies_in_region ac
            LEFT JOIN enquiry e ON e.company_id = ac.company_id
                AND e.is_deleted = 0
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
            GROUP BY ac.region, ac.company_id
        ),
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
    
ERROR - 2026-04-03 10:43:19 --> Severity: Warning --> Undefined property: stdClass::$total_enquiries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view1.php 233
ERROR - 2026-04-03 10:45:05 --> Query error: Unknown column 'ec.state' in 'on clause' - Invalid query: 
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
        -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
        filtered_enquiries AS (
            SELECT 
                e.id,
                e.company_details_id,
                e.status,
                e.enquiry_abbr,
                e.enquiry_no,
                e.company_id
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0
                AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
        ),
        -- Now assign each enquiry to a region using the dynamic condition
        enquiries_with_region AS (
            SELECT 
                fe.*,
                rs.region
            FROM filtered_enquiries fe
            CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
            LEFT JOIN company_details cd ON cd.company_id = fe.company_id
            WHERE 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(ec.state) = rd.region AND LOWER(ec.country) = 'india')
                ELSE 
                    (LOWER(ec.state) = rd.region OR LOWER(ec.country) = rd.region)
            END
        
                
        ),
        -- Company status based on these enquiries (per region)
        company_status_per_region AS (
            SELECT
                region,
                company_id,
                COUNT(*) AS total_enquiries_for_company,
                SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM enquiries_with_region
            GROUP BY region, company_id
        ),
        -- Now we need to include companies that have ZERO enquiries in this region
        -- To do that, we need a list of all companies that belong to each region (using the same dynamic condition)
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                cd.company AS company_id
            FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
            JOIN company_details cd ON 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(ec.state) = rd.region AND LOWER(ec.country) = 'india')
                ELSE 
                    (LOWER(ec.state) = rd.region OR LOWER(ec.country) = rd.region)
            END
        
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                 AND LOWER(cd.state) IN ('maharashtra')
        ),
        -- Merge: all companies left join with their status (if any)
        company_status_full AS (
            SELECT
                acr.region,
                acr.company_id,
                COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                COALESCE(cs.confirmed_count, 0) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
        ),
        company_classification AS (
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
            FROM company_status_full
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_classification
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-03 10:45:41 --> Query error: Unknown column 'ec.state' in 'on clause' - Invalid query: 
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
            -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
            filtered_enquiries AS (
                SELECT 
                    e.id,
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no,
                    e.company_id
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                    AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            ),
            -- Now assign each enquiry to a region using the dynamic condition
            enquiries_with_region AS (
                SELECT 
                    fe.*,
                    rs.region
                FROM filtered_enquiries fe
                CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
                LEFT JOIN company_details cd ON cd.company_id = fe.company_id
                WHERE 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(ec.state) = rd.region AND LOWER(ec.country) = 'india')
                ELSE 
                    (LOWER(ec.state) = rd.region OR LOWER(ec.country) = rd.region)
            END
        
                    
            ),
            -- Company status based on these enquiries (per region)
            company_status_per_region AS (
                SELECT
                    region,
                    company_id,
                    COUNT(*) AS total_enquiries_for_company,
                    SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
                FROM enquiries_with_region
                GROUP BY region, company_id
            ),
            -- Now we need to include companies that have ZERO enquiries in this region
            -- To do that, we need a list of all companies that belong to each region (using the same dynamic condition)
            all_companies_in_region AS (
                SELECT DISTINCT
                    rd.region,
                    cd.company AS company_id
                FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
                JOIN company_details cd ON 
            CASE 
                WHEN rd.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(ec.state) = rd.region AND LOWER(ec.country) = 'india')
                ELSE 
                    (LOWER(ec.state) = rd.region OR LOWER(ec.country) = rd.region)
            END
        
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                    AND cd.status = 'active'
                     AND LOWER(cd.state) IN ('maharashtra')
            ),
            -- Merge: all companies left join with their status (if any)
            company_status_full AS (
                SELECT
                    acr.region,
                    acr.company_id,
                    COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                    COALESCE(cs.confirmed_count, 0) AS confirmed_count
                FROM all_companies_in_region acr
                LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
            ),
            company_classification AS (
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
                FROM company_status_full
            )
            SELECT
                region,
                SUM(total_query_for_company) AS total_query,
                COUNT(*) AS total_rows,
                SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
                SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
                SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
                SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
            FROM company_classification
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-03 10:46:33 --> Query error: Unknown column 'rs.region' in 'on clause' - Invalid query: 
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
        -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
        filtered_enquiries AS (
            SELECT 
                e.id,
                e.company_details_id,
                e.status,
                e.enquiry_abbr,
                e.enquiry_no,
                e.company_id
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0
                AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
        ),
        -- Now assign each enquiry to a region using the dynamic condition
        enquiries_with_region AS (
            SELECT 
                fe.*,
                rs.region
            FROM filtered_enquiries fe
            CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
            LEFT JOIN company_details cd ON cd.company_id = fe.company_id
            WHERE 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                
        ),
        -- Company status based on these enquiries (per region)
        company_status_per_region AS (
            SELECT
                region,
                company_id,
                COUNT(*) AS total_enquiries_for_company,
                SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM enquiries_with_region
            GROUP BY region, company_id
        ),
        -- All companies that belong to each region (using the same dynamic condition)
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                cd.company AS company_id
            FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
            JOIN company_details cd ON 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                 AND LOWER(cd.state) IN ('maharashtra')
        ),
        -- Merge: all companies left join with their status (if any)
        company_status_full AS (
            SELECT
                acr.region,
                acr.company_id,
                COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                COALESCE(cs.confirmed_count, 0) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
        ),
        company_classification AS (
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
            FROM company_status_full
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_classification
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-03 10:46:35 --> Query error: Unknown column 'rs.region' in 'on clause' - Invalid query: 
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
        -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
        filtered_enquiries AS (
            SELECT 
                e.id,
                e.company_details_id,
                e.status,
                e.enquiry_abbr,
                e.enquiry_no,
                e.company_id
            FROM enquiry e
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE e.is_deleted = 0
                AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
        ),
        -- Now assign each enquiry to a region using the dynamic condition
        enquiries_with_region AS (
            SELECT 
                fe.*,
                rs.region
            FROM filtered_enquiries fe
            CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
            LEFT JOIN company_details cd ON cd.company_id = fe.company_id
            WHERE 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                
        ),
        -- Company status based on these enquiries (per region)
        company_status_per_region AS (
            SELECT
                region,
                company_id,
                COUNT(*) AS total_enquiries_for_company,
                SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
            FROM enquiries_with_region
            GROUP BY region, company_id
        ),
        -- All companies that belong to each region (using the same dynamic condition)
        all_companies_in_region AS (
            SELECT DISTINCT
                rd.region,
                cd.company AS company_id
            FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
            JOIN company_details cd ON 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
            LEFT JOIN company c ON c.company_id = cd.company
            WHERE c.is_deleted != '1'
                AND cd.status = 'active'
                 AND LOWER(cd.state) IN ('maharashtra')
        ),
        -- Merge: all companies left join with their status (if any)
        company_status_full AS (
            SELECT
                acr.region,
                acr.company_id,
                COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                COALESCE(cs.confirmed_count, 0) AS confirmed_count
            FROM all_companies_in_region acr
            LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
        ),
        company_classification AS (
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
            FROM company_status_full
        )
        SELECT
            region,
            SUM(total_query_for_company) AS total_query,
            COUNT(*) AS total_rows,
            SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
            SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
            SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
            SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
        FROM company_classification
        GROUP BY region
        ORDER BY region
    
ERROR - 2026-04-03 10:46:39 --> Query error: Unknown column 'rs.region' in 'on clause' - Invalid query: 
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
            -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
            filtered_enquiries AS (
                SELECT 
                    e.id,
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no,
                    e.company_id
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                    AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            ),
            -- Now assign each enquiry to a region using the dynamic condition
            enquiries_with_region AS (
                SELECT 
                    fe.*,
                    rs.region
                FROM filtered_enquiries fe
                CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
                LEFT JOIN company_details cd ON cd.company_id = fe.company_id
                WHERE 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                    
            ),
            -- Company status based on these enquiries (per region)
            company_status_per_region AS (
                SELECT
                    region,
                    company_id,
                    COUNT(*) AS total_enquiries_for_company,
                    SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
                FROM enquiries_with_region
                GROUP BY region, company_id
            ),
            -- All companies that belong to each region (using the same dynamic condition)
            all_companies_in_region AS (
                SELECT DISTINCT
                    rd.region,
                    cd.company AS company_id
                FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
                JOIN company_details cd ON 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                    AND cd.status = 'active'
                     AND LOWER(cd.state) IN ('maharashtra')
            ),
            -- Merge: all companies left join with their status (if any)
            company_status_full AS (
                SELECT
                    acr.region,
                    acr.company_id,
                    COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                    COALESCE(cs.confirmed_count, 0) AS confirmed_count
                FROM all_companies_in_region acr
                LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
            ),
            company_classification AS (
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
                FROM company_status_full
            )
            SELECT
                region,
                SUM(total_query_for_company) AS total_query,
                COUNT(*) AS total_rows,
                SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
                SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
                SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
                SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
            FROM company_classification
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-03 10:46:52 --> Query error: Unknown column 'rs.region' in 'on clause' - Invalid query: 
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
            -- First, get all enquiries that match all filters (exactly like get_report_agent_data)
            filtered_enquiries AS (
                SELECT 
                    e.id,
                    e.company_details_id,
                    e.status,
                    e.enquiry_abbr,
                    e.enquiry_no,
                    e.company_id
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'
                    AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            ),
            -- Now assign each enquiry to a region using the dynamic condition
            enquiries_with_region AS (
                SELECT 
                    fe.*,
                    rs.region
                FROM filtered_enquiries fe
                CROSS JOIN (SELECT DISTINCT LOWER(region) AS region FROM region_split) rs
                LEFT JOIN company_details cd ON cd.company_id = fe.company_id
                WHERE 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                    
            ),
            -- Company status based on these enquiries (per region)
            company_status_per_region AS (
                SELECT
                    region,
                    company_id,
                    COUNT(*) AS total_enquiries_for_company,
                    SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
                FROM enquiries_with_region
                GROUP BY region, company_id
            ),
            -- All companies that belong to each region (using the same dynamic condition)
            all_companies_in_region AS (
                SELECT DISTINCT
                    rd.region,
                    cd.company AS company_id
                FROM (SELECT DISTINCT LOWER(region) AS region FROM region_split) rd
                JOIN company_details cd ON 
            CASE 
                WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                    THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                ELSE 
                    (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
            END
        
                LEFT JOIN company c ON c.company_id = cd.company
                WHERE c.is_deleted != '1'
                    AND cd.status = 'active'
                     AND LOWER(cd.state) IN ('maharashtra')
            ),
            -- Merge: all companies left join with their status (if any)
            company_status_full AS (
                SELECT
                    acr.region,
                    acr.company_id,
                    COALESCE(cs.total_enquiries_for_company, 0) AS total_enquiries,
                    COALESCE(cs.confirmed_count, 0) AS confirmed_count
                FROM all_companies_in_region acr
                LEFT JOIN company_status_per_region cs ON cs.region = acr.region AND cs.company_id = acr.company_id
            ),
            company_classification AS (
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
                FROM company_status_full
            )
            SELECT
                region,
                SUM(total_query_for_company) AS total_query,
                COUNT(*) AS total_rows,
                SUM(CASE WHEN enquiry_status = 'no-query' THEN 1 ELSE 0 END) AS no_query,
                SUM(CASE WHEN enquiry_status = 'query-received-but-not-converted' THEN 1 ELSE 0 END) AS query_received_but_not_converted,
                SUM(CASE WHEN enquiry_status = 'only-one-query-converted' THEN 1 ELSE 0 END) AS only_one_query_converted,
                SUM(CASE WHEN enquiry_status = 'queries-converted' THEN 1 ELSE 0 END) AS queries_converted
            FROM company_classification
            GROUP BY region
            ORDER BY region
        
ERROR - 2026-04-03 11:06:34 --> Severity: error --> Exception: Call to undefined method Report_model::get_agent_company_status_by_date() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8743
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:39 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:14:52 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:15:00 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:15:00 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:15:00 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:15:00 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$total_agents D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:17:49 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:18:11 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 234
ERROR - 2026-04-03 11:18:11 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:18:11 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:18:11 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:18:11 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:19:51 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:19:51 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:19:51 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:19:51 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:21:37 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:22:25 --> Severity: Warning --> Undefined property: stdClass::$agents_green D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:22:25 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:22:25 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:22:25 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:12 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:26:13 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:10 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:27:41 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:29:45 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:31:42 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 235
ERROR - 2026-04-03 11:31:42 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:31:42 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 11:31:42 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:33:30 --> Severity: Warning --> Undefined variable $result_regions D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8658
ERROR - 2026-04-03 11:33:30 --> Severity: error --> Exception: in_array(): Argument #2 ($haystack) must be of type array, null given D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8659
ERROR - 2026-04-03 11:34:27 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:34:27 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:34:27 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:40:06 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:40:06 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:40:06 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:41:34 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:41:34 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:41:34 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$total_queries D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 236
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 11:56:46 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 12:00:14 --> Severity: Warning --> Undefined variable $index D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 230
ERROR - 2026-04-03 12:00:14 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 12:00:14 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 12:00:14 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 12:00:14 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 12:00:29 --> Severity: Warning --> Undefined variable $index D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 230
ERROR - 2026-04-03 12:00:29 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 12:00:29 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 12:00:29 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 12:00:29 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 12:00:57 --> Severity: Warning --> Undefined variable $index D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 230
ERROR - 2026-04-03 12:00:57 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 12:00:57 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 12:00:57 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 12:00:57 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 12:01:22 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 237
ERROR - 2026-04-03 12:01:22 --> Severity: Warning --> Undefined property: stdClass::$agents_orange D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 238
ERROR - 2026-04-03 12:01:22 --> Severity: Warning --> Undefined property: stdClass::$agents_blue D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 239
ERROR - 2026-04-03 12:01:22 --> Severity: Warning --> Undefined property: stdClass::$agents_gray D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 240
ERROR - 2026-04-03 12:01:34 --> Severity: Warning --> Undefined property: stdClass::$total_company D:\xampp\htdocs\kazin_new\application\views\admin\agent_active_status_view.php 233
ERROR - 2026-04-03 12:19:26 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-03 12:19:26 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-03 12:21:56 --> Query error: Unknown column 'cd.company' in 'on clause' - Invalid query: 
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
        ),

        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0

            GROUP BY cr.region, cr.company_id
        ),

        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            LEFT JOIN enquiry e 
            ON e.company_id = cd.company
            AND e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-02-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:34:02 --> Query error: Unknown column 'cd.state' in 'on clause' - Invalid query: 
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

        -- ✅ All companies mapped to region (NO enquiry dependency)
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

        -- ✅ Agent classification (INCLUDING no-query agents)
        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0
                AND 1=1
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-02-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                

            GROUP BY cr.region, cr.company_id
        ),

        -- ✅ Total queries per region (your existing logic)
        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-02-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        -- ✅ FINAL RESULT
        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc 
            ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:35:34 --> Query error: Unknown column 'cd.state' in 'on clause' - Invalid query: 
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

        -- ✅ All companies mapped to region (NO enquiry dependency)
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

        -- ✅ Agent classification (INCLUDING no-query agents)
        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0
                AND 1=1
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                

            GROUP BY cr.region, cr.company_id
        ),

        -- ✅ Total queries per region (your existing logic)
        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        -- ✅ FINAL RESULT
        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc 
            ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:36:00 --> Query error: Unknown column 'cd.state' in 'on clause' - Invalid query: 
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

        -- ✅ All companies mapped to region (NO enquiry dependency)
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

        -- ✅ Agent classification (INCLUDING no-query agents)
        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0
                AND 1=1
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                

            GROUP BY cr.region, cr.company_id
        ),

        -- ✅ Total queries per region (your existing logic)
        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        -- ✅ FINAL RESULT
        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc 
            ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:36:13 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026...' at line 57 - Invalid query: 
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

        -- ✅ All companies mapped to region (NO enquiry dependency)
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

        -- ✅ Agent classification (INCLUDING no-query agents)
        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0
                AND
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                

            GROUP BY cr.region, cr.company_id
        ),

        -- ✅ Total queries per region (your existing logic)
        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        -- ✅ FINAL RESULT
        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc 
            ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:36:16 --> Query error: Unknown column 'cd.state' in 'on clause' - Invalid query: 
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

        -- ✅ All companies mapped to region (NO enquiry dependency)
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

        -- ✅ Agent classification (INCLUDING no-query agents)
        company_enquiry_status AS (
            SELECT 
                cr.region,
                cr.company_id,

                CASE 
                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                        THEN 'queries-converted'

                    WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                        THEN 'only-one-query-converted'

                    WHEN COUNT(e.id) > 0 
                        THEN 'query-received-but-not-converted'

                    ELSE 'no-query'
                END AS enquiry_status

            FROM company_region cr
            LEFT JOIN enquiry e 
                ON e.company_id = cr.company_id 
                AND e.is_deleted = 0
                AND 1=1
                 AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                

            GROUP BY cr.region, cr.company_id
        ),

        -- ✅ Total queries per region (your existing logic)
        region_query_count AS (
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(*) AS total_queries
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.state) IN ('maharashtra')
                
                
            GROUP BY rs.region
        )

        -- ✅ FINAL RESULT
        SELECT 
            ces.region,

            COUNT(CASE WHEN ces.enquiry_status = 'no-query' THEN 1 END) AS no_query,
            COUNT(CASE WHEN ces.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS not_converted,
            COUNT(CASE WHEN ces.enquiry_status = 'only-one-query-converted' THEN 1 END) AS one_confirm,
            COUNT(CASE WHEN ces.enquiry_status = 'queries-converted' THEN 1 END) AS multiple_confirm,

            COUNT(*) AS total_agents,
            COALESCE(rqc.total_queries, 0) AS total_queries

        FROM company_enquiry_status ces
        LEFT JOIN region_query_count rqc 
            ON rqc.region = ces.region

        GROUP BY ces.region
        ORDER BY ces.region
        
ERROR - 2026-04-03 12:55:09 --> Severity: Warning --> Undefined variable $region_filter D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-04-03 13:26:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 13:26:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 13:27:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 13:27:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:05:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:05:51 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:06:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:06:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:10:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:10:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:11:51 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                     AND DATE(e.check_in_date) BETWEEN '2026-04-01' AND '2026-06-30'
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'maharashtra' OR country = 'maharashtra')

            HAVING confirm_count = 1
        
ERROR - 2026-04-03 14:11:51 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                     AND DATE(e.check_in_date) BETWEEN '2026-04-01' AND '2026-06-30'
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'maharashtra' OR country = 'maharashtra')

            HAVING confirm_count = 1
        
ERROR - 2026-04-03 14:11:51 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                     AND DATE(e.check_in_date) BETWEEN '2026-04-01' AND '2026-06-30'
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'maharashtra' OR country = 'maharashtra')

            HAVING confirm_count > 1
        
ERROR - 2026-04-03 14:11:57 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                    
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'bahrain' OR country = 'bahrain')

            HAVING confirm_count = 1
        
ERROR - 2026-04-03 14:11:58 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                    
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'bahrain' OR country = 'bahrain')

            HAVING confirm_count = 1
        
ERROR - 2026-04-03 14:12:01 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                    
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'bahrain' OR country = 'bahrain')

            HAVING confirm_count > 1
        
ERROR - 2026-04-03 14:12:02 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                    
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'azerbaijan' OR country = 'azerbaijan')

            HAVING confirm_count > 1
        
ERROR - 2026-04-03 14:12:03 --> Query error: Unknown column 'confirm_count' in 'having clause' - Invalid query: 
            WITH company_data AS (
                SELECT 
                    cd.company,
                    cd.contact_person,
                    cd.email,
                    LOWER(cd.state) AS state,
                    LOWER(cd.country) AS country,

                    COUNT(e.id) AS total_count,
                    COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) AS confirm_count

                FROM company_details cd

                LEFT JOIN enquiry e 
                    ON e.company_id = cd.company
                    AND e.is_deleted = 0
                    
                    

                GROUP BY cd.company
            )

            SELECT 
                contact_person AS agent_name,
                email
            FROM company_data

            WHERE 
                (state = 'azerbaijan' OR country = 'azerbaijan')

            HAVING confirm_count = 0 AND total_count > 0
        
ERROR - 2026-04-03 14:20:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:20:03 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:21:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:21:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:28:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:28:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:29:09 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:29:09 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:31:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:31:17 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:37:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:37:08 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:37:34 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM company_enquiry_status ces
            JOIN company_details cd 
      ...' at line 72 - Invalid query: 
            WITH RECURSIVE region_split AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)

                UNION ALL

                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)) AS region,
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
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

            company_enquiry_status AS (
                SELECT 
                    cr.region,
                    cr.company_id,

                    CASE 
                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                            THEN 'queries-converted'

                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                            THEN 'only-one-query-converted'

                        WHEN COUNT(e.id) > 0 
                            THEN 'query-received-but-not-converted'

                        ELSE 'no-query'
                    END AS enquiry_status

                FROM company_region cr

                LEFT JOIN company_details cd 
                    ON cd.company = cr.company_id

                LEFT JOIN enquiry e 
                    ON e.company_id = cr.company_id 
                    AND e.is_deleted = 0
                    AND 1=1
                     AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-04-01' AND '2026-06-30' AND LOWER(cd.country) = 'india' AND LOWER(cd.state) IN ('maharashtra','haryana')
                    
                    

                GROUP BY cr.region, cr.company_id
            )

            SELECT 
                cd.contact_person AS agent_name,
                cd.email,
                cd.contact_person_number AS agent_number,
                cd.state,
                cd.country,
                cd.creation_date,

            FROM company_enquiry_status ces
            JOIN company_details cd 
                ON cd.company = ces.company_id

            WHERE 
                ces.region = 'haryana'
                AND ces.enquiry_status = 'queries-converted'
                 AND ces.region IN ('maharashtra','haryana')
                GROUP BY cd.company
        
ERROR - 2026-04-03 14:38:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:38:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:39:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:39:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:49:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 14:49:06 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 15:15:13 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-03 15:15:14 --> 404 Page Not Found: Assets/company
ERROR - 2026-04-03 15:19:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 15:19:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-03 15:52:41 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-03 15:52:44 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-03 15:52:48 --> Severity: Warning --> Undefined array key 0 D:\xampp\htdocs\kazin_new\application\controllers\admin\Hotel.php 1815
ERROR - 2026-04-03 17:37:13 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'GROUP BY cd.company' at line 80 - Invalid query: 
            WITH RECURSIVE region_split AS (
                SELECT 
                    TRIM(SUBSTRING_INDEX(admin.region, ',', 1)) AS region,
                    TRIM(SUBSTRING(admin.region, LENGTH(SUBSTRING_INDEX(admin.region, ',', 1)) + 2)) AS remaining
                FROM admin
                WHERE admin.type IN (5, 6)

                UNION ALL

                SELECT 
                    TRIM(SUBSTRING_INDEX(rs.remaining, ',', 1)) AS region,
                    TRIM(SUBSTRING(rs.remaining, LENGTH(SUBSTRING_INDEX(rs.remaining, ',', 1)) + 2))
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

            company_enquiry_status AS (
                SELECT 
                    cr.region,
                    cr.company_id,

                    CASE 
                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 
                            THEN 'queries-converted'

                        WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 
                            THEN 'only-one-query-converted'

                        WHEN COUNT(e.id) > 0 
                            THEN 'query-received-but-not-converted'

                        ELSE 'no-query'
                    END AS enquiry_status

                FROM company_region cr

                LEFT JOIN company_details cd 
                    ON cd.company = cr.company_id

                LEFT JOIN enquiry e 
                    ON e.company_id = cr.company_id 
                    AND e.is_deleted = 0
                    AND 1=1
                     AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-01-01' AND '2026-03-31'
                    
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%' OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%'))

                GROUP BY cr.region, cr.company_id
            )

            SELECT 
                cd.contact_person AS agent_name,
                cd.email,
                cd.contact_person_number AS agent_number,
                cd.state,
                cd.country,
                cd.creation_date

            FROM company_enquiry_status ces
            JOIN company_details cd 
                ON cd.company = ces.company_id

            WHERE 
                ces.region = ''
                AND 
                
                GROUP BY cd.company
        
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$agent_email D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8734
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Undefined property: stdClass::$created_date D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8738
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8744
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8745
ERROR - 2026-04-03 17:40:49 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at D:\xampp\htdocs\kazin_new\system\core\Exceptions.php:272) D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8746
