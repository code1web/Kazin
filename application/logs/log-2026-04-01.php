<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-01 10:54:05 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.id AS company_details_id,
                cd.company_id,
                cd.name AS company_name,
                cd.email,
                cd.phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY cd.name
        
ERROR - 2026-04-01 10:54:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 10:54:10 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 10:54:21 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.id AS company_details_id,
                cd.company_id,
                cd.name AS company_name,
                cd.email,
                cd.phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY cd.name
        
ERROR - 2026-04-01 10:56:31 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                cd.name AS company_name,
                cd.email,
                cd.phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY cd.name
        
ERROR - 2026-04-01 11:03:56 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,      -- agent name from company_details
                c.name AS company_name,                                 -- company name from company table
                cd.email,
                cd.contact_person_number AS phone,                      -- phone from company_details
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.id = cd.company_id                      -- join company table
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:04:10 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,      -- agent name from company_details
                c.name AS company_name,                                 -- company name from company table
                cd.email,
                cd.contact_person_number AS phone,                      -- phone from company_details
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.id = cd.company_id                      -- join company table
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:04:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:04:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:04:58 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,      -- agent name from company_details
                c.name AS company_name,                                 -- company name from company table
                cd.email,
                cd.contact_person_number AS phone,                      -- phone from company_details
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.id = cd.company_id                      -- join company table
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:05:33 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,      -- agent name from company_details
                c.name AS company_name,                                 -- company name from company table
                cd.email,
                cd.contact_person_number AS phone,                      -- phone from company_details
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.id = cd.company_id                      -- join company table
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:05:59 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,      -- agent name from company_details
                c.name AS company_name,                                 -- company name from company table
                cd.email,
                cd.contact_person_number AS phone,                      -- phone from company_details
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.id = cd.company_id                      -- join company table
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.company_id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:31:50 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:32:14 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 11:32:14 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:38:40 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 11:39:25 --> Query error: Unknown column 'cd.id' in 'group statement' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.contact_person) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.company_id = cd.company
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:39:28 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:39:29 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:39:35 --> Query error: Unknown column 'cd.id' in 'group statement' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.contact_person) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.company_id = cd.company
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 11:40:42 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:40:45 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:43:04 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 11:43:06 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:43:14 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 11:43:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:43:53 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:49:32 --> Query error: Unknown column 'cd.id' in 'field list' - Invalid query: 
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
            cd.id AS company_details_id,          -- primary key of company_details
            cd.company_id,
            COALESCE(cd.contact_person, cd.name) AS agent_name,   -- fallback to company_details.name if contact_person is NULL
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country
        FROM (
            SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
        ) rs
        JOIN enquiry e ON e.is_deleted = 0 AND 1=1
        LEFT JOIN arrivals a ON a.enquiry_id = e.id
        JOIN company_details cd ON cd.company_id = e.company_details_id
        JOIN company c ON c.company_id = cd.company_id    -- corrected join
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
            AND e.is_deleted = 0
            
            
            AND LOWER(rs.region) = LOWER('maharashtra')
            AND cs.enquiry_status = CASE 
                WHEN 'green' = 'green' THEN 'queries-converted'
                WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                WHEN 'green' = 'gray' THEN 'no-query'
            END
            AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        GROUP BY cd.id        -- group by the primary key of company_details to get one row per agent
        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 11:51:59 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:51:59 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 11:52:10 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,      -- primary key of company_details
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            JOIN company_details cd ON cd.company_id = e.company_details_id
            JOIN company c ON c.company_id = cd.company_id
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            GROUP BY cd.company_id      -- group by the primary key
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 12:10:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 12:10:37 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 12:10:45 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 12:10:45 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:12:27 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 12:12:27 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:12:59 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 12:16:20 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 12:16:22 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:16:30 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:20:11 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 12:20:11 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:29:14 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 12:52:05 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 545
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:52:05 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:54:57 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 12:54:58 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:55:03 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 12:57:12 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 13:02:23 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 19
ERROR - 2026-04-01 13:03:10 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 251
ERROR - 2026-04-01 13:03:11 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 13:03:56 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 13:09:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
     ...' at line 41 - Invalid query: 
                SELECT 
                    hotels.name,
                    hotels.location,
                    hotel_room_categories.id,
                    hotel_room_categories.category_name, 
                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            rc.person_count,
                            '(',
                            IF(rc.type='adult', 'A','C'),
                            ') ',
                            rc.price_with_breakfast,
                            IF(rc.child_bed IS NOT NULL AND rc.child_bed != '', 
                               CONCAT(' ', rc.child_bed), '')
                        )
                        ORDER BY rc.type, rc.person_count SEPARATOR ','
                    ) AS details,
                    MAX(rc.child_type1) as child_type1,
                    MAX(rc.child1_age_from) as child1_age_from,
                    MAX(rc.child1_age_to) as child1_age_to,
                    MAX(rc.chid1_price) as chid1_price,
                    MAX(rc.child_type2) as child_type2,
                    MAX(rc.child2_age_from) as child2_age_from,
                    MAX(rc.child2_age_to) as child2_age_to,
                    MAX(rc.chid2_price) as chid2_price,
                    MAX(rc.child_type3) as child_type3,
                    MAX(rc.child3_age_from) as child3_age_from,
                    MAX(rc.child3_age_to) as child3_age_to,
                    MAX(rc.chid3_price) as chid3_price,
                    MAX(rc.child_type4) as child_type4,
                    MAX(rc.child4_age_from) as child4_age_from,
                    MAX(rc.child4_age_to) as child4_age_to,
                    MAX(rc.chid4_price) as chid4_price,
                    MAX(rc.freebreakfast) as freebreakfast 
                FROM hotel_room_categories 
                JOIN (
            SELECT c.*
            FROM room_category_costing c
            INNER JOIN (
                SELECT category_id, person_count,
                    MAX(CASE WHEN ? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
                FROM room_category_costing
                WHERE status = 'active'
                    AND type = 'adult'
                    AND DATE(from_date) <= DATE(?)
                    AND DATE(to_date) >= DATE(?)
                GROUP BY category_id, person_count
            ) priced ON c.category_id = priced.category_id
                    AND c.person_count = priced.person_count
                    AND (CASE WHEN ? THEN c.weekend_adult_price ELSE c.weekDays_adult_price END) = priced.max_price
            WHERE c.status = 'active'
                AND c.type = 'adult'
                AND DATE(c.from_date) <= DATE(?)
                AND DATE(c.to_date) >= DATE(?)
            GROUP BY c.category_id, c.person_count   -- in case multiple rows share the same max price, pick one (e.g., max id)
            HAVING MAX(c.id) = c.id   -- or use a window function if available
        ) rc ON rc.category_id = hotel_room_categories.id
                JOIN hotels ON hotels.id = hotel_room_categories.hotel_id 
                WHERE hotel_room_categories.hotel_id = ? 
                    AND hotel_room_categories.status = 'active'
                    AND hotels.category = ?
                GROUP BY hotel_room_categories.id, hotels.name, hotels.location, hotel_room_categories.category_name
            
ERROR - 2026-04-01 13:09:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '? THEN rc.weekend_adult_price 
                                 ELSE rc.week...' at line 12 - Invalid query: 
                SELECT 
                    hotels.name,
                    hotels.location,
                    hotel_room_categories.id,
                    hotel_room_categories.category_name, 
                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            rc.person_count,
                            '(',
                            IF(rc.type='adult', 'A','C'),
                            ') ',
                            CASE WHEN ? THEN rc.weekend_adult_price 
                                 ELSE rc.weekDays_adult_price END,
                            IF(rc.child_bed IS NOT NULL AND rc.child_bed != '', 
                               CONCAT(' ', rc.child_bed), '')
                        )
                        ORDER BY rc.type, rc.person_count SEPARATOR ','
                    ) AS details,
                    MAX(rc.weekend_adult_price) as weekend_adult_price,
                    MAX(rc.weekDays_adult_price) as weekDays_adult_price,
                    MAX(rc.child1_age_from) as child1_age_from,
                    MAX(rc.child1_age_to) as child1_age_to,
                    MAX(rc.child2_age_from) as child2_age_from,
                    MAX(rc.child2_age_to) as child2_age_to,
                    MAX(rc.child3_age_from) as child3_age_from,
                    MAX(rc.child3_age_to) as child3_age_to,
                    MAX(rc.child4_age_from) as child4_age_from,
                    MAX(rc.child4_age_to) as child4_age_to,
                    MAX(rc.child_type1) as child_type1,
                    MAX(rc.child_type2) as child_type2,
                    MAX(rc.child_type3) as child_type3,
                    MAX(rc.child_type4) as child_type4,
                    MAX(CASE WHEN ? THEN rc.child_weekend_price_1 
                             ELSE rc.child_weekdays_price_1 END) as chid1_price,
                    MAX(CASE WHEN ? THEN rc.child_weekend_price_2 
                             ELSE rc.child_weekdays_price_2 END) as chid2_price,
                    MAX(CASE WHEN ? THEN rc.child_weekend_price_3 
                             ELSE rc.child_weekdays_price_3 END) as chid3_price,
                    MAX(CASE WHEN ? THEN rc.child_weekend_price_4 
                             ELSE rc.child_weekdays_price_4 END) as chid4_price,
                    MAX(rc.freebreakfast) as freebreakfast 
                FROM hotel_room_categories 
                JOIN (
            SELECT c.*
            FROM room_category_costing c
            INNER JOIN (
                SELECT category_id, person_count,
                    MAX(CASE WHEN ? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
                FROM room_category_costing
                WHERE status = 'active'
                    AND type = 'adult'
                    AND DATE(from_date) <= DATE(?)
                    AND DATE(to_date) >= DATE(?)
                GROUP BY category_id, person_count
            ) priced ON c.category_id = priced.category_id
                    AND c.person_count = priced.person_count
                    AND (CASE WHEN ? THEN c.weekend_adult_price ELSE c.weekDays_adult_price END) = priced.max_price
            WHERE c.status = 'active'
                AND c.type = 'adult'
                AND DATE(c.from_date) <= DATE(?)
                AND DATE(c.to_date) >= DATE(?)
            GROUP BY c.category_id, c.person_count   -- in case multiple rows share the same max price, pick one (e.g., max id)
            HAVING MAX(c.id) = c.id   -- or use a window function if available
        ) rc ON rc.category_id = hotel_room_categories.id
                JOIN hotels ON hotels.id = hotel_room_categories.hotel_id 
                WHERE hotel_room_categories.hotel_id = ? 
                    AND hotel_room_categories.status = 'active'
                    AND hotels.category = ?
                GROUP BY hotel_room_categories.id, hotels.name, hotels.location, hotel_room_categories.category_name
            
ERROR - 2026-04-01 13:09:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
     ...' at line 41 - Invalid query: 
                SELECT 
                    hotels.name,
                    hotels.location,
                    hotel_room_categories.id,
                    hotel_room_categories.category_name, 
                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            rc.person_count,
                            '(',
                            IF(rc.type='adult', 'A','C'),
                            ') ',
                            rc.price_with_breakfast,
                            IF(rc.child_bed IS NOT NULL AND rc.child_bed != '', 
                               CONCAT(' ', rc.child_bed), '')
                        )
                        ORDER BY rc.type, rc.person_count SEPARATOR ','
                    ) AS details,
                    MAX(rc.child_type1) as child_type1,
                    MAX(rc.child1_age_from) as child1_age_from,
                    MAX(rc.child1_age_to) as child1_age_to,
                    MAX(rc.chid1_price) as chid1_price,
                    MAX(rc.child_type2) as child_type2,
                    MAX(rc.child2_age_from) as child2_age_from,
                    MAX(rc.child2_age_to) as child2_age_to,
                    MAX(rc.chid2_price) as chid2_price,
                    MAX(rc.child_type3) as child_type3,
                    MAX(rc.child3_age_from) as child3_age_from,
                    MAX(rc.child3_age_to) as child3_age_to,
                    MAX(rc.chid3_price) as chid3_price,
                    MAX(rc.child_type4) as child_type4,
                    MAX(rc.child4_age_from) as child4_age_from,
                    MAX(rc.child4_age_to) as child4_age_to,
                    MAX(rc.chid4_price) as chid4_price,
                    MAX(rc.freebreakfast) as freebreakfast 
                FROM hotel_room_categories 
                JOIN (
            SELECT c.*
            FROM room_category_costing c
            INNER JOIN (
                SELECT category_id, person_count,
                    MAX(CASE WHEN ? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
                FROM room_category_costing
                WHERE status = 'active'
                    AND type = 'adult'
                    AND DATE(from_date) <= DATE(?)
                    AND DATE(to_date) >= DATE(?)
                GROUP BY category_id, person_count
            ) priced ON c.category_id = priced.category_id
                    AND c.person_count = priced.person_count
                    AND (CASE WHEN ? THEN c.weekend_adult_price ELSE c.weekDays_adult_price END) = priced.max_price
            WHERE c.status = 'active'
                AND c.type = 'adult'
                AND DATE(c.from_date) <= DATE(?)
                AND DATE(c.to_date) >= DATE(?)
            GROUP BY c.category_id, c.person_count   -- in case multiple rows share the same max price, pick one (e.g., max id)
            HAVING MAX(c.id) = c.id   -- or use a window function if available
        ) rc ON rc.category_id = hotel_room_categories.id
                JOIN hotels ON hotels.id = hotel_room_categories.hotel_id 
                WHERE hotel_room_categories.hotel_id = ? 
                    AND hotel_room_categories.status = 'active'
                    AND hotels.category = ?
                GROUP BY hotel_room_categories.id, hotels.name, hotels.location, hotel_room_categories.category_name
            
ERROR - 2026-04-01 13:09:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
     ...' at line 41 - Invalid query: 
                SELECT 
                    hotels.name,
                    hotels.location,
                    hotel_room_categories.id,
                    hotel_room_categories.category_name, 
                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            rc.person_count,
                            '(',
                            IF(rc.type='adult', 'A','C'),
                            ') ',
                            rc.price_with_breakfast,
                            IF(rc.child_bed IS NOT NULL AND rc.child_bed != '', 
                               CONCAT(' ', rc.child_bed), '')
                        )
                        ORDER BY rc.type, rc.person_count SEPARATOR ','
                    ) AS details,
                    MAX(rc.child_type1) as child_type1,
                    MAX(rc.child1_age_from) as child1_age_from,
                    MAX(rc.child1_age_to) as child1_age_to,
                    MAX(rc.chid1_price) as chid1_price,
                    MAX(rc.child_type2) as child_type2,
                    MAX(rc.child2_age_from) as child2_age_from,
                    MAX(rc.child2_age_to) as child2_age_to,
                    MAX(rc.chid2_price) as chid2_price,
                    MAX(rc.child_type3) as child_type3,
                    MAX(rc.child3_age_from) as child3_age_from,
                    MAX(rc.child3_age_to) as child3_age_to,
                    MAX(rc.chid3_price) as chid3_price,
                    MAX(rc.child_type4) as child_type4,
                    MAX(rc.child4_age_from) as child4_age_from,
                    MAX(rc.child4_age_to) as child4_age_to,
                    MAX(rc.chid4_price) as chid4_price,
                    MAX(rc.freebreakfast) as freebreakfast 
                FROM hotel_room_categories 
                JOIN (
            SELECT c.*
            FROM room_category_costing c
            INNER JOIN (
                SELECT category_id, person_count,
                    MAX(CASE WHEN ? THEN weekend_adult_price ELSE weekDays_adult_price END) AS max_price
                FROM room_category_costing
                WHERE status = 'active'
                    AND type = 'adult'
                    AND DATE(from_date) <= DATE(?)
                    AND DATE(to_date) >= DATE(?)
                GROUP BY category_id, person_count
            ) priced ON c.category_id = priced.category_id
                    AND c.person_count = priced.person_count
                    AND (CASE WHEN ? THEN c.weekend_adult_price ELSE c.weekDays_adult_price END) = priced.max_price
            WHERE c.status = 'active'
                AND c.type = 'adult'
                AND DATE(c.from_date) <= DATE(?)
                AND DATE(c.to_date) >= DATE(?)
            GROUP BY c.category_id, c.person_count   -- in case multiple rows share the same max price, pick one (e.g., max id)
            HAVING MAX(c.id) = c.id   -- or use a window function if available
        ) rc ON rc.category_id = hotel_room_categories.id
                JOIN hotels ON hotels.id = hotel_room_categories.hotel_id 
                WHERE hotel_room_categories.hotel_id = ? 
                    AND hotel_room_categories.status = 'active'
                    AND hotels.category = ?
                GROUP BY hotel_room_categories.id, hotels.name, hotels.location, hotel_room_categories.category_name
            
ERROR - 2026-04-01 14:20:45 --> Severity: error --> Exception: syntax error, unexpected token "if", expecting "(" D:\xampp\htdocs\kazin_new\application\models\admin\Enquiry_model.php 364
ERROR - 2026-04-01 14:21:08 --> Severity: Warning --> foreach() argument must be of type array|object, string given D:\xampp\htdocs\kazin_new\application\models\admin\Enquiry_model.php 367
ERROR - 2026-04-01 14:21:08 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
ORDER BY `enquiry`.`id` DESC' at line 18 - Invalid query: SELECT `company`.`name`, `company_details`.*, `enquiry`.*, `enquiry`.`status` as `follow_status`, `admin`.`name` AS `staff_name`, `arrivals`.`id` AS `arrival_id`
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
WHERE `enquiry`.`is_deleted` = '0'
AND  `enquiry`.`enquiry_no` LIKE '%CMB%' ESCAPE '!'
AND  `enquiry`.`enquiry_no` LIKE '%CMB%' ESCAPE '!'
AND `enquiry`.`query_received_date` >= '2026-03-01'
AND `enquiry`.`query_received_date` <= '2026-03-31'
AND `enquiry`.`enquiry_abbr` IN()
ORDER BY `enquiry`.`id` DESC
ERROR - 2026-04-01 14:23:02 --> Severity: error --> Exception: in_array(): Argument #2 ($haystack) must be of type array, string given D:\xampp\htdocs\kazin_new\application\models\admin\Enquiry_model.php 366
ERROR - 2026-04-01 14:44:40 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 251
ERROR - 2026-04-01 15:32:02 --> Query error: Unknown column 'e.enquiry_abbr' in 'field list' - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs

            JOIN enquiry e 
                ON e.is_deleted = 0 
                AND 1=1

            LEFT JOIN arrivals a ON a.enquiry_id = e.id

            JOIN company_details cd 
                ON cd.company_id = e.company_details_id

            /* IMPORTANT: INNER JOIN (not LEFT) */
            JOIN company_status cs 
                ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0
                
                

                /* REGION FILTER */
                AND LOWER(rs.region) = LOWER('maharashtra')

                /* STATUS FILTER */
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:32:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 15:32:05 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 15:32:09 --> Query error: Unknown column 'e.enquiry_abbr' in 'field list' - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs

            JOIN enquiry e 
                ON e.is_deleted = 0 
                AND 1=1

            LEFT JOIN arrivals a ON a.enquiry_id = e.id

            JOIN company_details cd 
                ON cd.company_id = e.company_details_id

            /* IMPORTANT: INNER JOIN (not LEFT) */
            JOIN company_status cs 
                ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0
                
                

                /* REGION FILTER */
                AND LOWER(rs.region) = LOWER('maharashtra')

                /* STATUS FILTER */
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:34:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e....' at line 41 - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE 
                        WHEN (
                            REPLACE(REPLACE('(e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )','e.',''),'E.','')
                        ) 
                        THEN 1 ELSE 0 
                    END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs

            JOIN enquiry e 
                ON e.is_deleted = 0 
                AND 1=1

            LEFT JOIN arrivals a ON a.enquiry_id = e.id

            JOIN company_details cd 
                ON cd.company_id = e.company_details_id

            /* IMPORTANT: INNER JOIN (not LEFT) */
            JOIN company_status cs 
                ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0
                
                

                /* REGION FILTER */
                AND LOWER(rs.region) = LOWER('maharashtra')

                /* STATUS FILTER */
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:36:28 --> Severity: Warning --> Undefined variable $confirm_cte D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 1771
ERROR - 2026-04-01 15:36:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ') THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquir...' at line 39 - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN () THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs

            JOIN enquiry e 
                ON e.is_deleted = 0 
                AND 1=1

            LEFT JOIN arrivals a ON a.enquiry_id = e.id

            JOIN company_details cd 
                ON cd.company_id = e.company_details_id

            /* IMPORTANT: INNER JOIN (not LEFT) */
            JOIN company_status cs 
                ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0
                
                

                /* REGION FILTER */
                AND LOWER(rs.region) = LOWER('maharashtra')

                /* STATUS FILTER */
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:36:44 --> Query error: Unknown column 'e.enquiry_abbr' in 'field list' - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs

            JOIN enquiry e 
                ON e.is_deleted = 0 
                AND 1=1

            LEFT JOIN arrivals a ON a.enquiry_id = e.id

            JOIN company_details cd 
                ON cd.company_id = e.company_details_id

            /* IMPORTANT: INNER JOIN (not LEFT) */
            JOIN company_status cs 
                ON cs.company_details_id = e.company_details_id

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0
                
                

                /* REGION FILTER */
                AND LOWER(rs.region) = LOWER('maharashtra')

                /* STATUS FILTER */
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:42:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
        )

        /* ----------------------------------
           FIN...' at line 98 - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN ((enquiry_abbr LIKE 'FKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'GKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'IKZ%' AND enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT cs.company_details_id
            FROM company_status cs

            JOIN company_details cd 
                ON cd.company_id = cs.company_details_id

            JOIN (
                SELECT DISTINCT LOWER(region) AS region, admin_created 
                FROM region_split
            ) rs

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND LOWER(rs.region) = LOWER('maharashtra')

                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                )
        )

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:42:33 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
        ),

        /* ----------------------------------
           FI...' at line 98 - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS
        ---------------------------------- */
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
                    SUM(CASE WHEN ((enquiry_abbr LIKE 'FKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'GKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'IKZ%' AND enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: QUALIFIED COMPANIES
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT cs.company_details_id
            FROM company_status cs

            JOIN company_details cd 
                ON cd.company_id = cs.company_details_id

            JOIN (
                SELECT DISTINCT LOWER(region) AS region, admin_created 
                FROM region_split
            ) rs

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND LOWER(rs.region) = LOWER('maharashtra')

                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                )
        ),

        /* ----------------------------------
           FINAL OUTPUT
        ---------------------------------- */
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 15:44:53 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'GKZ%' AND enquiry_n...' at line 92 - Invalid query: 
        WITH RECURSIVE

        /* ----------------------------------
           STEP 1: FILTERED ENQUIRIES
        ---------------------------------- */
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
        ),

        /* ----------------------------------
           STEP 2: COMPANY STATUS (NO e. HERE)
        ---------------------------------- */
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
                    SUM(CASE WHEN (green) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries
                GROUP BY company_details_id
            ) company_stats
        ),

        /* ----------------------------------
           STEP 3: REGION SPLIT
        ---------------------------------- */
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

        /* ----------------------------------
           STEP 4: UNIQUE QUALIFIED COMPANIES
           (NO enquiry JOIN → NO DUPLICATES)
        ---------------------------------- */
        qualified_companies AS (
            SELECT DISTINCT cs.company_details_id
            FROM company_status cs

            JOIN company_details cd 
                ON cd.company_id = cs.company_details_id

            JOIN (
                SELECT DISTINCT LOWER(region) AS region, admin_created 
                FROM region_split
            ) rs

            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND LOWER(rs.region) = LOWER('(enquiry_abbr LIKE 'FKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'GKZ%' AND enquiry_no NOT LIKE '%CMB%'  OR enquiry_abbr LIKE 'IKZ%' AND enquiry_no NOT LIKE '%CMB%' )')

                AND cs.enquiry_status = CASE 
                    WHEN 'maharashtra' = 'green' THEN 'queries-converted'
                    WHEN 'maharashtra' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'maharashtra' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'maharashtra' = 'gray' THEN 'no-query'
                )
        )

        /* ----------------------------------
           FINAL OUTPUT (UNIQUE AGENTS)
        ---------------------------------- */
        SELECT DISTINCT
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, '') AS agent_name,
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country

        FROM qualified_companies qc

        JOIN company_details cd 
            ON cd.company_id = qc.company_details_id

        JOIN company c 
            ON c.company_id = cd.company_id

        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8839
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8840
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8841
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 334
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 342
ERROR - 2026-04-01 16:32:48 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 350
ERROR - 2026-04-01 16:44:50 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
            ),
            qualified_companies AS (
                SELECT DISTINCT e.company_details_id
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
                    AND e.is_deleted = 0
                    
                    
                    AND LOWER(rs.region) = LOWER('maharashtra')
                    AND cs.enquiry_status = CASE 
                        WHEN 'green' = 'green' THEN 'queries-converted'
                        WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                        WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                        WHEN 'green' = 'gray' THEN 'no-query'
                    END
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT 
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM qualified_companies qc
            JOIN company_details cd ON cd.company_id = qc.company_details_id
            JOIN company c ON c.company_id = cd.company_id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 16:45:10 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
            ),
            qualified_companies AS (
                SELECT DISTINCT e.company_details_id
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
                    AND e.is_deleted = 0
                    
                    
                    AND LOWER(rs.region) = LOWER('maharashtra')
                    AND cs.enquiry_status = CASE 
                        WHEN 'green' = 'green' THEN 'queries-converted'
                        WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                        WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                        WHEN 'green' = 'gray' THEN 'no-query'
                    END
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT 
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM qualified_companies qc
            JOIN company_details cd ON cd.company_id = qc.company_details_id
            JOIN company c ON c.company_id = cd.company_id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 16:45:12 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 16:45:12 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 16:45:39 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
            ),
            qualified_companies AS (
                SELECT DISTINCT e.company_details_id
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
                    AND e.is_deleted = 0
                    
                    
                    AND LOWER(rs.region) = LOWER('maharashtra')
                    AND cs.enquiry_status = CASE 
                        WHEN 'green' = 'green' THEN 'queries-converted'
                        WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                        WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                        WHEN 'green' = 'gray' THEN 'no-query'
                    END
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT 
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM qualified_companies qc
            JOIN company_details cd ON cd.company_id = qc.company_details_id
            JOIN company c ON c.company_id = cd.company_id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 16:48:22 --> Query error: Unknown column 'c.company' in 'group statement' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
            ),
            qualified_companies AS (
                SELECT DISTINCT e.company_details_id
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
                    AND e.is_deleted = 0
                    
                    
                    AND LOWER(rs.region) = LOWER('maharashtra')
                    AND cs.enquiry_status = CASE 
                        WHEN 'green' = 'green' THEN 'queries-converted'
                        WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                        WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                        WHEN 'green' = 'gray' THEN 'no-query'
                    END
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT 
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.contact_person) AS agent_name,
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM qualified_companies qc
            JOIN company_details cd ON cd.company_id = qc.company_details_id
            JOIN company c ON c.company_id = cd.company_id
            group by c.company
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 16:54:33 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        ),
        qualified_companies AS (
            SELECT DISTINCT e.company_details_id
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
                AND e.is_deleted = 0
                
                
                AND LOWER(rs.region) = LOWER('maharashtra')
                AND cs.enquiry_status = CASE 
                    WHEN 'green' = 'green' THEN 'queries-converted'
                    WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                    WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                    WHEN 'green' = 'gray' THEN 'no-query'
                END
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        )
        SELECT 
            cd.company_id AS company_details_id,
            cd.company_id,
            COALESCE(cd.contact_person, cd.name) AS agent_name,   -- fallback to company_details.name
            c.name AS company_name,
            cd.email,
            cd.contact_person_number AS phone,
            cd.city,
            cd.state,
            cd.country
        FROM qualified_companies qc
        JOIN company_details cd ON cd.company_id = qc.company_details_id
        JOIN company c ON c.company_id = cd.company_id
        ORDER BY c.name, agent_name
    
ERROR - 2026-04-01 16:59:42 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: 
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
                    AND e.is_deleted = 0
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
                cd.company_id AS company_details_id,
                cd.company_id,
                COALESCE(cd.contact_person, cd.name) AS agent_name,   -- fallback to company_details.name
                c.name AS company_name,
                cd.email,
                cd.contact_person_number AS phone,
                cd.city,
                cd.state,
                cd.country
            FROM (
                SELECT DISTINCT e.company_details_id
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
                    AND e.is_deleted = 0
                    
                    
                    AND LOWER(rs.region) = LOWER('maharashtra')
                    AND cs.enquiry_status = CASE 
                        WHEN 'green' = 'green' THEN 'queries-converted'
                        WHEN 'green' = 'orange' THEN 'only-one-query-converted'
                        WHEN 'green' = 'blue' THEN 'query-received-but-not-converted'
                        WHEN 'green' = 'gray' THEN 'no-query'
                    END
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            ) qc
            JOIN company_details cd ON cd.company_id = qc.company_details_id
            JOIN company c ON c.company_id = cd.company_id
            ORDER BY c.name, agent_name
        
ERROR - 2026-04-01 17:12:02 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: SELECT `cd`.`company_id` AS `company_details_id`, `cd`.`company_id`, COALESCE(cd.contact_person, cd.name) AS agent_name, `c`.`name` AS `company_name`, `cd`.`email`, `cd`.`contact_person_number` AS `phone`, `cd`.`city`, `cd`.`state`, `cd`.`country`
FROM `company_details` `cd`
INNER JOIN `company` `c` ON `c`.`company_id` = `cd`.`company_id`
WHERE `cd`.`company_id` IN('43', '322', '376', '380', '396', '191', '404', '410', '420', '427', '5301', '454', '468', '473', '485', '564', '569', '571', '577', '602', '448', '167', '14059', '4194', '779', '60', '839', '848', '850', '878', '884', '889', '7635', '899', '391', '929', '931', '932', '1001', '7044', '409', '1249', '1635', '1966', '2151', '908', '2670', '4033', '2728', '1673', '2992', '3435', '3454', '3488', '3494', '1271', '261', '3511', '3514', '3038', '3524', '3529', '3533', '3541', '2449', '7712', '3563', '3416', '3574', '3578', '129', '3583', '3598', '3600', '3601', '389', '3621', '3626', '1264', '3638', '3647', '3662', '2887', '824', '1091', '3701', '3725', '3730', '3729', '2588', '3779', '3785', '148', '664', '1133', '323', '3819', '3820', '3531', '3839', '1947', '3484', '3901', '12529', '4353', '1812', '1940', '3933', '319', '2456', '5225', '3977', '3936', '3985', '1228', '3996', '42', '1925', '2899', '4040', '4068', '4077', '9910', '4099', '875', '4119', '4129', '374', '4177', '4184', '416', '131', '3546', '4199', '4204', '1971', '4223', '1417', '4235', '4240', '4243', '1163', '10420', '4274', '4290', '3530', '1235', '4303', '4318', '934', '9252', '4344', '4361', '2742', '4381', '4392', '4395', '2316', '1508', '13309', '4523', '4036', '130', '4548', '4552', '3804', '4562', '4566', '3677', '6947', '4582', '4583', '146', '4590', '4603', '7040', '4652', '4560', '4795', '4799', '4808', '4825', '4918', '4239', '3799', '4996', '5040', '5065', '4279', '5071', '5073', '5075', '5088', '514', '1493', '11002', '2539', '5110', '6602', '5172', '5180', '5206', '5199', '5228', '442', '671', '5271', '1534', '5309', '5311', '5316', '5336', '251', '5347', '4991', '4191', '5354', '754', '4533', '5404', '11941', '5461', '5557', '705', '15718', '5646', '5659', '5679', '2889', '5707', '5719', '11706', '5849', '1078', '1566', '5872', '5867', '5012', '2406', '4999', '5944', '5963', '4051', '5995', '5996', '246', '6083', '6085', '4762', '5946', '11421', '6146', '6154', '2916', '3690', '6204', '6206', '6210', '7931', '6267', '6268', '6273', '12501', '6327', '6304', '6325', '6331', '2169', '5869', '9233', '6345', '2436', '6356', '6357', '11885', '6388', '6336', '6416', '6417', '849', '6505', '6531', '6549', '5699', '6555', '6556', '6562', '6577', '6592', '6601', '5432', '6619', '6626', '6618', '6638', '1900', '6656', '6660', '6663', '6666', '5314', '6758', '6668', '6373', '6797', '6857', '2378', '5231', '3518', '6908', '721', '7873', '9468', '6950', '4275', '6953', '177', '6965', '2451', '6608', '6975', '3034', '1982', '7074', '6993', '7012', '7016', '7042', '4267', '7232', '7123', '7144', '7143', '7160', '135', '7200', '7201', '7212', '7247', '7307', '12287', '7327', '7312', '3671', '7396', '7407', '7552', '7563', '7597', '7728', '7703', '3847', '2977', '7754', '5292', '7780', '7795', '6423', '4926', '7886', '7045', '7946', '7986', '8035', '4063', '8064', '8087', '8088', '12866', '1567', '8103', '1494', '2660', '8006', '41', '7228', '8192', '188', '8259', '8291', '8317', '3515', '8345', '6315', '8398', '8412', '1937', '7295', '8497', '8499', '8509', '8587', '8467', '8630', '8634', '8652', '8785', '7408', '8792', '8307', '5831', '1516', '8846', '8870', '12119', '8881', '294', '8894', '9154', '9165', '9124', '9177', '4737', '7857', '5022', '9223', '9228', '9249', '9314', '9370', '2794', '1707', '9490', '9522', '2876', '330', '6195', '6183', '12935', '9637', '6026', '7277', '9797', '7827', '9160', '9983', '10056', '9807', '10274', '10281', '10292', '14027', '10345', '10367', '10368', '10404', '10549', '5822', '11043', '11082', '11480', '11170', '8082', '11495', '11499', '11520', '11328', '9957', '11601', '11188', '9570', '11197', '11782', '11852', '10234', '12409', '11888', '6486', '2465', '11903', '11930', '11966', '11979', '12024', '231', '9984', '12778', '12104', '12107', '9172', '12132', '12138', '12154', '12155', '12156', '13468', '12112', '1678', '7254', '12263', '8108', '4676', '12328', '12331', '12436', '1476', '12467', '12294', '7820', '2360', '12630', '12081', '12651', '11424', '7459', '12859', '12884', '7858', '1726', '13060', '13081', '13170', '10084', '13109', '13244', '12949', '10221', '1965', '5832', '13234', '13787', '15221', '4592', '13925', '13987', '13365', '14014', '12458', '1371', '2059', '13587', '14157', '11859', '14335', '4814', '14493', '11848', '14556', '6673', '14787', '7882', '10156', '13387', '14920', '15009', '557', '1944', '15098', '15105', '6883', '15109', '15356', '14399', '15146', '12876', '12049', '15284', '5932', '4272', '15585', '14857', '15623', '4876', '9504', '6492', '15038', '15968', '16039', '12035', '12975', '12845', '16586', '16604', '16554', '16676', '8962', '16345', '10255', '13951', '16079', '393', '16697', '17367', '17370', '7290', '16157', '2382', '16950', '16008', '17606', '13481', '7272', '4546', '5223', '16341', '17801', '7287', '16953', '17987', '13439', '18071', '18149', '10141', '4946', '15467', '18257', '18287', '18591')
ORDER BY `c`.`name` ASC, `agent_name` ASC
ERROR - 2026-04-01 17:12:38 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: SELECT `cd`.`company_id` AS `company_details_id`, `cd`.`company_id`, COALESCE(cd.contact_person, cd.name) AS agent_name, `c`.`contact_person` AS `company_name`, `cd`.`email`, `cd`.`contact_person_number` AS `phone`, `cd`.`city`, `cd`.`state`, `cd`.`country`
FROM `company_details` `cd`
INNER JOIN `company` `c` ON `c`.`company_id` = `cd`.`company_id`
WHERE `cd`.`company_id` IN('43', '322', '376', '380', '396', '191', '404', '410', '420', '427', '5301', '454', '468', '473', '485', '564', '569', '571', '577', '602', '448', '167', '14059', '4194', '779', '60', '839', '848', '850', '878', '884', '889', '7635', '899', '391', '929', '931', '932', '1001', '7044', '409', '1249', '1635', '1966', '2151', '908', '2670', '4033', '2728', '1673', '2992', '3435', '3454', '3488', '3494', '1271', '261', '3511', '3514', '3038', '3524', '3529', '3533', '3541', '2449', '7712', '3563', '3416', '3574', '3578', '129', '3583', '3598', '3600', '3601', '389', '3621', '3626', '1264', '3638', '3647', '3662', '2887', '824', '1091', '3701', '3725', '3730', '3729', '2588', '3779', '3785', '148', '664', '1133', '323', '3819', '3820', '3531', '3839', '1947', '3484', '3901', '12529', '4353', '1812', '1940', '3933', '319', '2456', '5225', '3977', '3936', '3985', '1228', '3996', '42', '1925', '2899', '4040', '4068', '4077', '9910', '4099', '875', '4119', '4129', '374', '4177', '4184', '416', '131', '3546', '4199', '4204', '1971', '4223', '1417', '4235', '4240', '4243', '1163', '10420', '4274', '4290', '3530', '1235', '4303', '4318', '934', '9252', '4344', '4361', '2742', '4381', '4392', '4395', '2316', '1508', '13309', '4523', '4036', '130', '4548', '4552', '3804', '4562', '4566', '3677', '6947', '4582', '4583', '146', '4590', '4603', '7040', '4652', '4560', '4795', '4799', '4808', '4825', '4918', '4239', '3799', '4996', '5040', '5065', '4279', '5071', '5073', '5075', '5088', '514', '1493', '11002', '2539', '5110', '6602', '5172', '5180', '5206', '5199', '5228', '442', '671', '5271', '1534', '5309', '5311', '5316', '5336', '251', '5347', '4991', '4191', '5354', '754', '4533', '5404', '11941', '5461', '5557', '705', '15718', '5646', '5659', '5679', '2889', '5707', '5719', '11706', '5849', '1078', '1566', '5872', '5867', '5012', '2406', '4999', '5944', '5963', '4051', '5995', '5996', '246', '6083', '6085', '4762', '5946', '11421', '6146', '6154', '2916', '3690', '6204', '6206', '6210', '7931', '6267', '6268', '6273', '12501', '6327', '6304', '6325', '6331', '2169', '5869', '9233', '6345', '2436', '6356', '6357', '11885', '6388', '6336', '6416', '6417', '849', '6505', '6531', '6549', '5699', '6555', '6556', '6562', '6577', '6592', '6601', '5432', '6619', '6626', '6618', '6638', '1900', '6656', '6660', '6663', '6666', '5314', '6758', '6668', '6373', '6797', '6857', '2378', '5231', '3518', '6908', '721', '7873', '9468', '6950', '4275', '6953', '177', '6965', '2451', '6608', '6975', '3034', '1982', '7074', '6993', '7012', '7016', '7042', '4267', '7232', '7123', '7144', '7143', '7160', '135', '7200', '7201', '7212', '7247', '7307', '12287', '7327', '7312', '3671', '7396', '7407', '7552', '7563', '7597', '7728', '7703', '3847', '2977', '7754', '5292', '7780', '7795', '6423', '4926', '7886', '7045', '7946', '7986', '8035', '4063', '8064', '8087', '8088', '12866', '1567', '8103', '1494', '2660', '8006', '41', '7228', '8192', '188', '8259', '8291', '8317', '3515', '8345', '6315', '8398', '8412', '1937', '7295', '8497', '8499', '8509', '8587', '8467', '8630', '8634', '8652', '8785', '7408', '8792', '8307', '5831', '1516', '8846', '8870', '12119', '8881', '294', '8894', '9154', '9165', '9124', '9177', '4737', '7857', '5022', '9223', '9228', '9249', '9314', '9370', '2794', '1707', '9490', '9522', '2876', '330', '6195', '6183', '12935', '9637', '6026', '7277', '9797', '7827', '9160', '9983', '10056', '9807', '10274', '10281', '10292', '14027', '10345', '10367', '10368', '10404', '10549', '5822', '11043', '11082', '11480', '11170', '8082', '11495', '11499', '11520', '11328', '9957', '11601', '11188', '9570', '11197', '11782', '11852', '10234', '12409', '11888', '6486', '2465', '11903', '11930', '11966', '11979', '12024', '231', '9984', '12778', '12104', '12107', '9172', '12132', '12138', '12154', '12155', '12156', '13468', '12112', '1678', '7254', '12263', '8108', '4676', '12328', '12331', '12436', '1476', '12467', '12294', '7820', '2360', '12630', '12081', '12651', '11424', '7459', '12859', '12884', '7858', '1726', '13060', '13081', '13170', '10084', '13109', '13244', '12949', '10221', '1965', '5832', '13234', '13787', '15221', '4592', '13925', '13987', '13365', '14014', '12458', '1371', '2059', '13587', '14157', '11859', '14335', '4814', '14493', '11848', '14556', '6673', '14787', '7882', '10156', '13387', '14920', '15009', '557', '1944', '15098', '15105', '6883', '15109', '15356', '14399', '15146', '12876', '12049', '15284', '5932', '4272', '15585', '14857', '15623', '4876', '9504', '6492', '15038', '15968', '16039', '12035', '12975', '12845', '16586', '16604', '16554', '16676', '8962', '16345', '10255', '13951', '16079', '393', '16697', '17367', '17370', '7290', '16157', '2382', '16950', '16008', '17606', '13481', '7272', '4546', '5223', '16341', '17801', '7287', '16953', '17987', '13439', '18071', '18149', '10141', '4946', '15467', '18257', '18287', '18591')
ORDER BY `c`.`name` ASC, `agent_name` ASC
ERROR - 2026-04-01 17:12:42 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: SELECT `cd`.`company_id` AS `company_details_id`, `cd`.`company_id`, COALESCE(cd.contact_person, cd.name) AS agent_name, `c`.`contact_person` AS `company_name`, `cd`.`email`, `cd`.`contact_person_number` AS `phone`, `cd`.`city`, `cd`.`state`, `cd`.`country`
FROM `company_details` `cd`
INNER JOIN `company` `c` ON `c`.`company_id` = `cd`.`company_id`
WHERE `cd`.`company_id` IN('43', '322', '376', '380', '396', '191', '404', '410', '420', '427', '5301', '454', '468', '473', '485', '564', '569', '571', '577', '602', '448', '167', '14059', '4194', '779', '60', '839', '848', '850', '878', '884', '889', '7635', '899', '391', '929', '931', '932', '1001', '7044', '409', '1249', '1635', '1966', '2151', '908', '2670', '4033', '2728', '1673', '2992', '3435', '3454', '3488', '3494', '1271', '261', '3511', '3514', '3038', '3524', '3529', '3533', '3541', '2449', '7712', '3563', '3416', '3574', '3578', '129', '3583', '3598', '3600', '3601', '389', '3621', '3626', '1264', '3638', '3647', '3662', '2887', '824', '1091', '3701', '3725', '3730', '3729', '2588', '3779', '3785', '148', '664', '1133', '323', '3819', '3820', '3531', '3839', '1947', '3484', '3901', '12529', '4353', '1812', '1940', '3933', '319', '2456', '5225', '3977', '3936', '3985', '1228', '3996', '42', '1925', '2899', '4040', '4068', '4077', '9910', '4099', '875', '4119', '4129', '374', '4177', '4184', '416', '131', '3546', '4199', '4204', '1971', '4223', '1417', '4235', '4240', '4243', '1163', '10420', '4274', '4290', '3530', '1235', '4303', '4318', '934', '9252', '4344', '4361', '2742', '4381', '4392', '4395', '2316', '1508', '13309', '4523', '4036', '130', '4548', '4552', '3804', '4562', '4566', '3677', '6947', '4582', '4583', '146', '4590', '4603', '7040', '4652', '4560', '4795', '4799', '4808', '4825', '4918', '4239', '3799', '4996', '5040', '5065', '4279', '5071', '5073', '5075', '5088', '514', '1493', '11002', '2539', '5110', '6602', '5172', '5180', '5206', '5199', '5228', '442', '671', '5271', '1534', '5309', '5311', '5316', '5336', '251', '5347', '4991', '4191', '5354', '754', '4533', '5404', '11941', '5461', '5557', '705', '15718', '5646', '5659', '5679', '2889', '5707', '5719', '11706', '5849', '1078', '1566', '5872', '5867', '5012', '2406', '4999', '5944', '5963', '4051', '5995', '5996', '246', '6083', '6085', '4762', '5946', '11421', '6146', '6154', '2916', '3690', '6204', '6206', '6210', '7931', '6267', '6268', '6273', '12501', '6327', '6304', '6325', '6331', '2169', '5869', '9233', '6345', '2436', '6356', '6357', '11885', '6388', '6336', '6416', '6417', '849', '6505', '6531', '6549', '5699', '6555', '6556', '6562', '6577', '6592', '6601', '5432', '6619', '6626', '6618', '6638', '1900', '6656', '6660', '6663', '6666', '5314', '6758', '6668', '6373', '6797', '6857', '2378', '5231', '3518', '6908', '721', '7873', '9468', '6950', '4275', '6953', '177', '6965', '2451', '6608', '6975', '3034', '1982', '7074', '6993', '7012', '7016', '7042', '4267', '7232', '7123', '7144', '7143', '7160', '135', '7200', '7201', '7212', '7247', '7307', '12287', '7327', '7312', '3671', '7396', '7407', '7552', '7563', '7597', '7728', '7703', '3847', '2977', '7754', '5292', '7780', '7795', '6423', '4926', '7886', '7045', '7946', '7986', '8035', '4063', '8064', '8087', '8088', '12866', '1567', '8103', '1494', '2660', '8006', '41', '7228', '8192', '188', '8259', '8291', '8317', '3515', '8345', '6315', '8398', '8412', '1937', '7295', '8497', '8499', '8509', '8587', '8467', '8630', '8634', '8652', '8785', '7408', '8792', '8307', '5831', '1516', '8846', '8870', '12119', '8881', '294', '8894', '9154', '9165', '9124', '9177', '4737', '7857', '5022', '9223', '9228', '9249', '9314', '9370', '2794', '1707', '9490', '9522', '2876', '330', '6195', '6183', '12935', '9637', '6026', '7277', '9797', '7827', '9160', '9983', '10056', '9807', '10274', '10281', '10292', '14027', '10345', '10367', '10368', '10404', '10549', '5822', '11043', '11082', '11480', '11170', '8082', '11495', '11499', '11520', '11328', '9957', '11601', '11188', '9570', '11197', '11782', '11852', '10234', '12409', '11888', '6486', '2465', '11903', '11930', '11966', '11979', '12024', '231', '9984', '12778', '12104', '12107', '9172', '12132', '12138', '12154', '12155', '12156', '13468', '12112', '1678', '7254', '12263', '8108', '4676', '12328', '12331', '12436', '1476', '12467', '12294', '7820', '2360', '12630', '12081', '12651', '11424', '7459', '12859', '12884', '7858', '1726', '13060', '13081', '13170', '10084', '13109', '13244', '12949', '10221', '1965', '5832', '13234', '13787', '15221', '4592', '13925', '13987', '13365', '14014', '12458', '1371', '2059', '13587', '14157', '11859', '14335', '4814', '14493', '11848', '14556', '6673', '14787', '7882', '10156', '13387', '14920', '15009', '557', '1944', '15098', '15105', '6883', '15109', '15356', '14399', '15146', '12876', '12049', '15284', '5932', '4272', '15585', '14857', '15623', '4876', '9504', '6492', '15038', '15968', '16039', '12035', '12975', '12845', '16586', '16604', '16554', '16676', '8962', '16345', '10255', '13951', '16079', '393', '16697', '17367', '17370', '7290', '16157', '2382', '16950', '16008', '17606', '13481', '7272', '4546', '5223', '16341', '17801', '7287', '16953', '17987', '13439', '18071', '18149', '10141', '4946', '15467', '18257', '18287', '18591')
ORDER BY `c`.`name` ASC, `agent_name` ASC
ERROR - 2026-04-01 17:13:12 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:13:12 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:13:19 --> Query error: Unknown column 'cd.name' in 'field list' - Invalid query: SELECT `cd`.`company_id` AS `company_details_id`, `cd`.`company_id`, COALESCE(cd.contact_person, cd.name) AS agent_name, `c`.`contact_person` AS `company_name`, `cd`.`email`, `cd`.`contact_person_number` AS `phone`, `cd`.`city`, `cd`.`state`, `cd`.`country`
FROM `company_details` `cd`
INNER JOIN `company` `c` ON `c`.`company_id` = `cd`.`company_id`
WHERE `cd`.`company_id` IN('43', '322', '376', '380', '396', '191', '404', '410', '420', '427', '5301', '454', '468', '473', '485', '564', '569', '571', '577', '602', '448', '167', '14059', '4194', '779', '60', '839', '848', '850', '878', '884', '889', '7635', '899', '391', '929', '931', '932', '1001', '7044', '409', '1249', '1635', '1966', '2151', '908', '2670', '4033', '2728', '1673', '2992', '3435', '3454', '3488', '3494', '1271', '261', '3511', '3514', '3038', '3524', '3529', '3533', '3541', '2449', '7712', '3563', '3416', '3574', '3578', '129', '3583', '3598', '3600', '3601', '389', '3621', '3626', '1264', '3638', '3647', '3662', '2887', '824', '1091', '3701', '3725', '3730', '3729', '2588', '3779', '3785', '148', '664', '1133', '323', '3819', '3820', '3531', '3839', '1947', '3484', '3901', '12529', '4353', '1812', '1940', '3933', '319', '2456', '5225', '3977', '3936', '3985', '1228', '3996', '42', '1925', '2899', '4040', '4068', '4077', '9910', '4099', '875', '4119', '4129', '374', '4177', '4184', '416', '131', '3546', '4199', '4204', '1971', '4223', '1417', '4235', '4240', '4243', '1163', '10420', '4274', '4290', '3530', '1235', '4303', '4318', '934', '9252', '4344', '4361', '2742', '4381', '4392', '4395', '2316', '1508', '13309', '4523', '4036', '130', '4548', '4552', '3804', '4562', '4566', '3677', '6947', '4582', '4583', '146', '4590', '4603', '7040', '4652', '4560', '4795', '4799', '4808', '4825', '4918', '4239', '3799', '4996', '5040', '5065', '4279', '5071', '5073', '5075', '5088', '514', '1493', '11002', '2539', '5110', '6602', '5172', '5180', '5206', '5199', '5228', '442', '671', '5271', '1534', '5309', '5311', '5316', '5336', '251', '5347', '4991', '4191', '5354', '754', '4533', '5404', '11941', '5461', '5557', '705', '15718', '5646', '5659', '5679', '2889', '5707', '5719', '11706', '5849', '1078', '1566', '5872', '5867', '5012', '2406', '4999', '5944', '5963', '4051', '5995', '5996', '246', '6083', '6085', '4762', '5946', '11421', '6146', '6154', '2916', '3690', '6204', '6206', '6210', '7931', '6267', '6268', '6273', '12501', '6327', '6304', '6325', '6331', '2169', '5869', '9233', '6345', '2436', '6356', '6357', '11885', '6388', '6336', '6416', '6417', '849', '6505', '6531', '6549', '5699', '6555', '6556', '6562', '6577', '6592', '6601', '5432', '6619', '6626', '6618', '6638', '1900', '6656', '6660', '6663', '6666', '5314', '6758', '6668', '6373', '6797', '6857', '2378', '5231', '3518', '6908', '721', '7873', '9468', '6950', '4275', '6953', '177', '6965', '2451', '6608', '6975', '3034', '1982', '7074', '6993', '7012', '7016', '7042', '4267', '7232', '7123', '7144', '7143', '7160', '135', '7200', '7201', '7212', '7247', '7307', '12287', '7327', '7312', '3671', '7396', '7407', '7552', '7563', '7597', '7728', '7703', '3847', '2977', '7754', '5292', '7780', '7795', '6423', '4926', '7886', '7045', '7946', '7986', '8035', '4063', '8064', '8087', '8088', '12866', '1567', '8103', '1494', '2660', '8006', '41', '7228', '8192', '188', '8259', '8291', '8317', '3515', '8345', '6315', '8398', '8412', '1937', '7295', '8497', '8499', '8509', '8587', '8467', '8630', '8634', '8652', '8785', '7408', '8792', '8307', '5831', '1516', '8846', '8870', '12119', '8881', '294', '8894', '9154', '9165', '9124', '9177', '4737', '7857', '5022', '9223', '9228', '9249', '9314', '9370', '2794', '1707', '9490', '9522', '2876', '330', '6195', '6183', '12935', '9637', '6026', '7277', '9797', '7827', '9160', '9983', '10056', '9807', '10274', '10281', '10292', '14027', '10345', '10367', '10368', '10404', '10549', '5822', '11043', '11082', '11480', '11170', '8082', '11495', '11499', '11520', '11328', '9957', '11601', '11188', '9570', '11197', '11782', '11852', '10234', '12409', '11888', '6486', '2465', '11903', '11930', '11966', '11979', '12024', '231', '9984', '12778', '12104', '12107', '9172', '12132', '12138', '12154', '12155', '12156', '13468', '12112', '1678', '7254', '12263', '8108', '4676', '12328', '12331', '12436', '1476', '12467', '12294', '7820', '2360', '12630', '12081', '12651', '11424', '7459', '12859', '12884', '7858', '1726', '13060', '13081', '13170', '10084', '13109', '13244', '12949', '10221', '1965', '5832', '13234', '13787', '15221', '4592', '13925', '13987', '13365', '14014', '12458', '1371', '2059', '13587', '14157', '11859', '14335', '4814', '14493', '11848', '14556', '6673', '14787', '7882', '10156', '13387', '14920', '15009', '557', '1944', '15098', '15105', '6883', '15109', '15356', '14399', '15146', '12876', '12049', '15284', '5932', '4272', '15585', '14857', '15623', '4876', '9504', '6492', '15038', '15968', '16039', '12035', '12975', '12845', '16586', '16604', '16554', '16676', '8962', '16345', '10255', '13951', '16079', '393', '16697', '17367', '17370', '7290', '16157', '2382', '16950', '16008', '17606', '13481', '7272', '4546', '5223', '16341', '17801', '7287', '16953', '17987', '13439', '18071', '18149', '10141', '4946', '15467', '18257', '18287', '18591')
ORDER BY `c`.`name` ASC, `agent_name` ASC
ERROR - 2026-04-01 17:47:47 --> 404 Page Not Found: admin/Report/get_agents_by_category
ERROR - 2026-04-01 17:48:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:48:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:49:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:49:01 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:54:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 17:54:42 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 18:01:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 18:01:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 18:02:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 18:02:14 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 18:02:21 --> Query error: Unknown column 'cd.company_name' in 'field list' - Invalid query: 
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        ),
        company_status AS (
            SELECT
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_count > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_count,
                confirmed_count
            FROM (
                SELECT
                    company_details_id,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        SELECT DISTINCT
            cd.company_id,
            cd.company_name,
            cd.contact_person,
            cd.phone,
            cd.email,
            cd.city,
            cd.state,
            cd.country,
            cs.enquiry_status,
            cs.total_count,
            cs.confirmed_count
        FROM region_split rs
        CROSS JOIN filtered_enquiries e
        LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
        LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id
        WHERE rs.region = 'andaman and nicobar islands'
            AND LOWER(cd.state) = 'andaman and nicobar islands' AND LOWER(cd.country) = 'india'
            AND e.is_deleted = 0
            
             AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            AND cs.enquiry_status = 'only-one-query-converted'
        GROUP BY cd.company_id
        ORDER BY cd.company_name
    
ERROR - 2026-04-01 18:02:59 --> Query error: Unknown column 'cd.phone' in 'field list' - Invalid query: 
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        ),
        company_status AS (
            SELECT
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_count > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_count,
                confirmed_count
            FROM (
                SELECT
                    company_details_id,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        SELECT DISTINCT
            cd.company_id,
            cd.company,
            cd.contact_person,
            cd.phone,
            cd.email,
            cd.city,
            cd.state,
            cd.country,
            cs.enquiry_status,
            cs.total_count,
            cs.confirmed_count
        FROM region_split rs
        CROSS JOIN filtered_enquiries e
        LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
        LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id
        WHERE rs.region = 'maharashtra'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            AND e.is_deleted = 0
            
             AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            AND cs.enquiry_status = 'queries-converted'
        GROUP BY cd.company_id
        ORDER BY cd.company_name
    
ERROR - 2026-04-01 18:04:11 --> Query error: Unknown column 'e.is_deleted' in 'where clause' - Invalid query: 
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
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        ),
        company_status AS (
            SELECT
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_count > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_count,
                confirmed_count
            FROM (
                SELECT
                    company_details_id,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        SELECT DISTINCT
            cd.company_id,
            cd.company,
            cd.contact_person,
            cd.contact_person_number,
            cd.email,
            cd.city,
            cd.state,
            cd.country,
            cs.enquiry_status,
            cs.total_count,
            cs.confirmed_count
        FROM region_split rs
        CROSS JOIN filtered_enquiries e
        LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
        LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id
        WHERE rs.region = 'maharashtra'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            AND e.is_deleted = 0
            
             AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            AND cs.enquiry_status = 'queries-converted'
        GROUP BY cd.company_id
        ORDER BY cd.company_name
    
ERROR - 2026-04-01 18:04:59 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'AND 1=1
                AND e.is_deleted = 0
                AND ((e.enquir...' at line 13 - Invalid query: 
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
            WHERE 
                AND 1=1
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        ),
        company_status AS (
            SELECT
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_count > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_count,
                confirmed_count
            FROM (
                SELECT
                    company_details_id,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        SELECT DISTINCT
            cd.company_id,
            cd.company,
            cd.contact_person,
            cd.contact_person_number,
            cd.email,
            cd.city,
            cd.state,
            cd.country,
            cs.enquiry_status,
            cs.total_count,
            cs.confirmed_count
        FROM region_split rs
        CROSS JOIN filtered_enquiries e
        LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
        LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id
        WHERE rs.region = 'maharashtra'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            AND e.is_deleted = 0
            
             AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            AND cs.enquiry_status = 'queries-converted'
        GROUP BY cd.company_id
        ORDER BY cd.company_name
    
ERROR - 2026-04-01 18:08:00 --> Query error: Unknown column 'e.is_deleted' in 'where clause' - Invalid query: 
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
            WHERE 1=1
                AND e.is_deleted = 0
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
        ),
        company_status AS (
            SELECT
                company_details_id,
                CASE
                    WHEN confirmed_count > 1 THEN 'queries-converted'
                    WHEN confirmed_count = 1 THEN 'only-one-query-converted'
                    WHEN total_count > 0 THEN 'query-received-but-not-converted'
                    ELSE 'no-query'
                END AS enquiry_status,
                total_count,
                confirmed_count
            FROM (
                SELECT
                    company_details_id,
                    COUNT(*) AS total_count,
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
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
        SELECT DISTINCT
            cd.company_id,
            cd.company,
            cd.contact_person,
            cd.contact_person_number,
            cd.email,
            cd.city,
            cd.state,
            cd.country,
            cs.enquiry_status,
            cs.total_count,
            cs.confirmed_count
        FROM region_split rs
        CROSS JOIN filtered_enquiries e
        LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
        LEFT JOIN company_status cs ON cs.company_details_id = e.company_details_id
        WHERE rs.region = 'maharashtra'
            AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
            AND e.is_deleted = 0
            
             AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            AND cs.enquiry_status = 'queries-converted'
        GROUP BY cd.company_id
        ORDER BY cd.company_name
    
ERROR - 2026-04-01 21:47:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:47:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:47:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:47:40 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:48:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:48:41 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:50:12 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:50:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:52:15 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:52:15 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:58:25 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 21:58:25 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:00:03 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'FROM company_details cd
        WHERE cd.company_id IN (
            SELECT...' at line 44 - Invalid query: 
        WITH filtered_enquiries AS (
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
                AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                AND LOWER(cd.state) = 'andhra pradesh' AND LOWER(cd.country) = 'india'
                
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
                    SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                FROM filtered_enquiries e
                GROUP BY company_details_id
            ) company_stats
        )
        SELECT DISTINCT
            cd.contact_person AS agent_name,
            cd.contact_person_number AS agent_number,
            cd.email,
            cd.state,
            cd.country,
            cd.creation_date,
        FROM company_details cd
        WHERE cd.company_id IN (
            SELECT company_details_id
            FROM filtered_enquiries
            WHERE company_details_id IS NOT NULL
        )
        AND cd.company_id IN (
            SELECT company_details_id
            FROM company_status
            WHERE enquiry_status = 'only-one-query-converted'
        )
        ORDER BY cd.contact_person
        
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:02:51 --> Severity: Warning --> Undefined variable $selected D:\xampp\htdocs\kazin_new\application\views\admin\edit_enquiry.php 112
ERROR - 2026-04-01 22:03:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:03:07 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:04:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:04:47 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:10:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:10:32 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:11:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:11:48 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:13:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:13:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:22:50 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id AS enquiry_id,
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
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND LOWER(cd.state) = 'west bengal' AND LOWER(cd.country) = 'india'
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            confirmed_enquiries AS (
                SELECT DISTINCT
                    fe.enquiry_id,
                    fe.company_details_id,
                    f.date AS confirmation_date
                FROM filtered_enquiries fe
                INNER JOIN followups f ON f.enquiry_id = fe.enquiry_id AND f.followups_status = 'confirm'
                WHERE fe.status = 'confirm' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT DISTINCT
                cd.contact_person AS agent_name,
                cd.contact_person_number AS agent_number,
                cd.email,
                ce.confirmation_date
            FROM company_details cd
            INNER JOIN confirmed_enquiries ce ON ce.company_details_id = cd.company_id
            INNER JOIN company_status cs ON cs.company_details_id = cd.company_id
            WHERE cs.enquiry_status = 'queries-converted'
            ORDER BY cd.contact_person, ce.confirmation_date
            
ERROR - 2026-04-01 22:23:39 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id AS enquiry_id,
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
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND LOWER(cd.state) = 'uttar pradesh' AND LOWER(cd.country) = 'india'
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            confirmed_enquiries AS (
                SELECT DISTINCT
                    fe.enquiry_id,
                    fe.company_details_id,
                    f.date AS confirmation_date
                FROM filtered_enquiries fe
                INNER JOIN followups f ON f.enquiry_id = fe.enquiry_id AND f.followups_status = 'confirm'
                WHERE fe.status = 'confirm' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT DISTINCT
                cd.contact_person AS agent_name,
                cd.contact_person_number AS agent_number,
                cd.email,
                ce.confirmation_date
            FROM company_details cd
            INNER JOIN confirmed_enquiries ce ON ce.company_details_id = cd.company_id
            INNER JOIN company_status cs ON cs.company_details_id = cd.company_id
            WHERE cs.enquiry_status = 'only-one-query-converted'
            ORDER BY cd.contact_person, ce.confirmation_date
            
ERROR - 2026-04-01 22:24:36 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id AS enquiry_id,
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
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            confirmed_enquiries AS (
                SELECT DISTINCT
                    fe.enquiry_id,
                    fe.company_details_id,
                    f.date AS confirmation_date
                FROM filtered_enquiries fe
                INNER JOIN followups f ON f.enquiry_id = fe.enquiry_id AND f.followups_status = 'confirm'
                WHERE fe.status = 'confirm' AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
            )
            SELECT DISTINCT
                cd.contact_person AS agent_name,
                cd.contact_person_number AS agent_number,
                cd.email,
                ce.confirmation_date
            FROM company_details cd
            INNER JOIN confirmed_enquiries ce ON ce.company_details_id = cd.company_id
            INNER JOIN company_status cs ON cs.company_details_id = cd.company_id
            WHERE cs.enquiry_status = 'queries-converted'
            ORDER BY cd.contact_person, ce.confirmation_date
            
ERROR - 2026-04-01 22:27:35 --> Query error: Unknown column 'f.followups_status' in 'on clause' - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id AS enquiry_id,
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
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND LOWER(cd.state) = 'maharashtra' AND LOWER(cd.country) = 'india'
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            confirmed_enquiries AS (
                SELECT DISTINCT
                    fe.enquiry_id,
                    fe.company_details_id,
                    f.date AS confirmation_date
                FROM filtered_enquiries fe
                INNER JOIN followups f ON f.enquiry_id = fe.enquiry_id AND f.followups_status = 'confirm'
                WHERE fe.status = 'confirm'
            )
            SELECT DISTINCT
                cd.contact_person AS agent_name,
                cd.contact_person_number AS agent_number,
                cd.email,
                ce.confirmation_date
            FROM company_details cd
            INNER JOIN confirmed_enquiries ce ON ce.company_details_id = cd.company_id
            INNER JOIN company_status cs ON cs.company_details_id = cd.company_id
            WHERE cs.enquiry_status = 'queries-converted'
            ORDER BY cd.contact_person, ce.confirmation_date
            
ERROR - 2026-04-01 22:30:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:30:35 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:34:46 --> Query error: Unknown column 'f.followups_status' in 'on clause' - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id AS enquiry_id,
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
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                     AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))
                    AND (LOWER(cd.state) = 'bahrain' OR LOWER(cd.country) = 'bahrain')
                    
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
                        SUM(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries e
                    GROUP BY company_details_id
                ) company_stats
            ),
            confirmed_enquiries AS (
                SELECT DISTINCT
                    fe.enquiry_id,
                    fe.company_details_id,
                    f.date AS confirmation_date
                FROM filtered_enquiries fe
                INNER JOIN followups f ON f.enquiry_id = fe.enquiry_id AND f.followups_status = 'confirm'
                WHERE fe.status = 'confirm'
            )
            SELECT DISTINCT
                cd.contact_person AS agent_name,
                cd.contact_person_number AS agent_number,
                cd.email,
                cd.state,
                cd.country,
                cd.creation_date,
                ce.confirmation_date
            FROM company_details cd
            INNER JOIN confirmed_enquiries ce ON ce.company_details_id = cd.company_id
            INNER JOIN company_status cs ON cs.company_details_id = cd.company_id
            WHERE cs.enquiry_status = 'queries-converted'
            ORDER BY cd.contact_person, ce.confirmation_date
            
ERROR - 2026-04-01 22:45:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:45:13 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:45:22 --> 404 Page Not Found: admin/Sales_productivity/get_agents
ERROR - 2026-04-01 22:46:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:46:24 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:47:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:47:56 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:53:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:53:33 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:56:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:56:00 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:57:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 22:57:49 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 23:00:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 23:00:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-01 23:01:15 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 23:01:19 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 23:02:50 --> 404 Page Not Found: admin/Quotation/checkCityNights
ERROR - 2026-04-01 23:04:38 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 23:04:38 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 23:07:51 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 23:07:51 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 23:08:48 --> SQL Query: SELECT *
FROM `hotels`
WHERE `id` = 696
ERROR - 2026-04-01 23:08:48 --> 404 Page Not Found: Uploads/hotels
ERROR - 2026-04-01 23:19:55 --> Severity: Warning --> Undefined array key "WARNING" D:\xampp\htdocs\kazin_new\system\core\Log.php 181
