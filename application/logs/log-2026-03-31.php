ERROR - 2026-03-31 14:46:11 --> Severity: Warning --> Undefined variable $total_sales D:\xampp\htdocs\kazin_new\application\views\admin\revenue_report.php 296
ERROR - 2026-03-31 14:46:11 --> Severity: Warning --> Attempt to read property "final_total_dollar" on null D:\xampp\htdocs\kazin_new\application\views\admin\revenue_report.php 296
ERROR - 2026-03-31 15:11:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

    WHERE 
        
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
        AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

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
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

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
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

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
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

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
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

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
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:15:23 --> Severity: Warning --> Undefined variable $total_sales D:\xampp\htdocs\kazin_new\application\views\admin\revenue_report.php 296
ERROR - 2026-03-31 15:15:23 --> Severity: Warning --> Attempt to read property "final_total_dollar" on null D:\xampp\htdocs\kazin_new\application\views\admin\revenue_report.php 296
ERROR - 2026-03-31 15:15:23 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_sessionbmiuoa9m1m53vpo5jp2u0hs0luc1mses D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-03-31 15:15:23 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_sessionbmiuoa9m1m53vpo5jp2u0hs0luc1mses D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-03-31 15:15:23 --> Severity: Warning --> filesize(): stat failed for D:\xampp\tmp\ci_sessionbmiuoa9m1m53vpo5jp2u0hs0luc1mses D:\xampp\htdocs\kazin_new\system\libraries\Session\drivers\Session_files_driver.php 217
ERROR - 2026-03-31 15:19:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

    WHERE 
        
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
        AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:19:37 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

    WHERE 
        
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
        AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
        
        

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:21:14 --> Severity: Warning --> Undefined variable $year D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 1132
ERROR - 2026-03-31 15:21:14 --> Severity: Warning --> Undefined variable $year D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 1163
ERROR - 2026-03-31 15:25:07 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'...' at line 43 - Invalid query: 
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

    -- ================= CURRENT STATUS =================
    company_status_current AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= PREVIOUS STATUS =================
    company_status_previous AS (
        SELECT 
            cd.company AS company_id,

            CASE 
                WHEN LOWER(cd.state) IN (SELECT region FROM region_split) THEN LOWER(cd.state)
                WHEN LOWER(cd.country) IN (SELECT region FROM region_split) THEN LOWER(cd.country)
                ELSE NULL
            END AS region,

            CASE 
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) > 1 THEN 'queries-converted'
                WHEN COUNT(CASE WHEN e.status = 'confirm' THEN 1 END) = 1 THEN 'only-one-query-converted'
                WHEN COUNT(e.id) > 0 THEN 'query-received-but-not-converted'
                ELSE 'no-query'
            END AS enquiry_status

        FROM company_details cd
        LEFT JOIN company c ON c.company_id = cd.company
        LEFT JOIN enquiry e 
            ON e.company_id = c.company_id
            AND 

        WHERE 
            c.is_deleted != '1'
            AND cd.status = 'active'

        GROUP BY cd.company
    ),

    -- ================= TRANSITIONS =================
    status_transition AS (
        SELECT 
            curr.company_id,
            curr.region,
            prev.enquiry_status AS prev_status,
            curr.enquiry_status AS curr_status
        FROM company_status_current curr
        LEFT JOIN company_status_previous prev 
            ON curr.company_id = prev.company_id
    )

    SELECT 
        LOWER(rs.region) AS region,

        COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

        SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,

        SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,

        SUM(CASE 
            WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS fit_count,

        SUM(CASE 
            WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' )
            THEN 1 ELSE 0 
        END) AS git_count,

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
        END) AS total_pax,

        -- ✅ GRAY → BLUE
        SUM(CASE 
            WHEN st.prev_status = 'no-query'
             AND st.curr_status = 'query-received-but-not-converted'
            THEN 1 ELSE 0 
        END) AS gray_to_blue,

        -- ✅ ORANGE → GREEN
        SUM(CASE 
            WHEN st.prev_status = 'only-one-query-converted'
             AND st.curr_status = 'queries-converted'
            THEN 1 ELSE 0 
        END) AS orange_to_green

    FROM (
        SELECT DISTINCT LOWER(region) AS region FROM region_split
    ) rs

    JOIN enquiry e ON e.is_deleted = 0 AND 1=1
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

    LEFT JOIN status_transition st 
        ON st.company_id = cd.company_id
        AND LOWER(st.region) = LOWER(rs.region)

    WHERE 
        
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
        AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
        
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

    GROUP BY rs.region
    
ERROR - 2026-03-31 15:46:14 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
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
            )
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
                SUM(
                    CASE 
                        WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 
                        ELSE 0 
                    END
                ) AS fit_count,
                SUM(
                    CASE 
                        WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 
                        ELSE 0 
                    END
                ) AS git_count,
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
                    END) AS total_pax,
                -- NEW: First-time confirmed (orange) and repeat confirmed (green)
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cr.confirmed_rank = 1 THEN 1 ELSE 0 END) AS first_time_confirmed,
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cr.confirmed_rank > 1 THEN 1 ELSE 0 END) AS repeat_confirmed
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            LEFT JOIN (
                SELECT 
                    id,
                    ROW_NUMBER() OVER (PARTITION BY company_id ORDER BY id) AS confirmed_rank
                FROM enquiry
                WHERE is_deleted = 0
                    AND status = 'confirm'
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND 1=1
            ) cr ON cr.id = e.id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
                
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY rs.region
        
ERROR - 2026-03-31 15:52:11 --> Query error: Unknown column 'e.enquiry_abbr' in 'where clause' - Invalid query: 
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
            )
            SELECT 
                LOWER(rs.region) AS region,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
                SUM(
                    CASE 
                        WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 
                        ELSE 0 
                    END
                ) AS fit_count,
                SUM(
                    CASE 
                        WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 
                        ELSE 0 
                    END
                ) AS git_count,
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
                    END) AS total_pax,
                -- NEW: First-time confirmed (orange) and repeat confirmed (green)
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cr.confirmed_rank = 1 THEN 1 ELSE 0 END) AS first_time_confirmed,
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cr.confirmed_rank > 1 THEN 1 ELSE 0 END) AS repeat_confirmed
            FROM (
                SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
            ) rs
            JOIN enquiry e ON e.is_deleted = 0 AND 1=1
            LEFT JOIN arrivals a ON a.enquiry_id = e.id
            LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
            LEFT JOIN (
                SELECT 
                    id,
                    ROW_NUMBER() OVER (PARTITION BY company_id ORDER BY id) AS confirmed_rank
                FROM enquiry
                WHERE is_deleted = 0
                    AND status = 'confirm'
                    AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
                    AND 1=1
            ) cr ON cr.id = e.id
            WHERE 
                
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )
                AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31' AND LOWER(cd.country) = 'india'
                
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
            GROUP BY rs.region
        
ERROR - 2026-03-31 16:08:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 20 - Invalid query: -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                           -- includes any conditions on arrivals/company_details
        AND YEAR(e.check_in_date) = '2026'
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    AND YEAR(e.check_in_date) = '2026'
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:10:30 --> Severity: error --> Exception: Call to undefined method Report_model::get_report_data() D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8492
ERROR - 2026-03-31 16:10:42 --> Severity: Warning --> Undefined variable $sql D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 802
ERROR - 2026-03-31 16:10:42 --> Severity: error --> Exception: mysqli::query(): Argument #1 ($query) cannot be empty D:\xampp\htdocs\kazin_new\system\database\drivers\mysqli\mysqli_driver.php 315
ERROR - 2026-03-31 16:10:50 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 20 - Invalid query: -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                           -- includes any conditions on arrivals/company_details
        AND YEAR(e.check_in_date) = '2026'
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    AND YEAR(e.check_in_date) = '2026'
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:14:20 --> Severity: Warning --> Undefined variable $year D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 819
ERROR - 2026-03-31 16:14:20 --> Severity: Warning --> Undefined variable $year D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 920
ERROR - 2026-03-31 16:14:20 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 20 - Invalid query: 
        -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                           -- includes any conditions on arrivals/company_details
        AND YEAR(e.check_in_date) = ''
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    AND YEAR(e.check_in_date) = ''
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:14:31 --> Severity: Warning --> Undefined variable $year D:\xampp\htdocs\kazin_new\application\models\admin\Report_model.php 819
ERROR - 2026-03-31 16:14:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 20 - Invalid query: 
        -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                           -- includes any conditions on arrivals/company_details
        AND YEAR(e.check_in_date) = ''
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:14:42 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 19 - Invalid query: 
        -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                         
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:16:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 19 - Invalid query: 
        -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region-specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                         
        
        -- do NOT include 
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            ) (region-specific)
        -- include (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%'  if it is a global filter (not region-specific)
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

LEFT JOIN arrivals a ON a.enquiry_id = e.id
LEFT JOIN company_details cd ON cd.company_id = e.company_details_id

-- Join the pre‑computed company status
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
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:16:56 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '(
                CASE 
                    WHEN rs.region IN ('andaman and...' at line 19 - Invalid query: -- ---------------------------------------------------------------------
-- 1. Base set of enquiries that satisfy all global filters
--    (excluding region‑specific conditions). Used to determine
--    the company status.
-- ---------------------------------------------------------------------
WITH filtered_enquiries AS (
    SELECT
        e.id,
        e.company_details_id,
        e.status
    FROM enquiry e
    LEFT JOIN arrivals a ON a.enquiry_id = e.id
    LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
    WHERE e.is_deleted = 0
        AND 1=1
        AND e.is_deleted = 0                       
        
        -- Region condition (
            (
                CASE 
                    WHEN rs.region IN ('andaman and nicobar islands','andhra pradesh','arunachal pradesh','assam','bihar','chandigarh','chhattisgarh','dadra and nagar haveli','daman and diu','delhi','goa','gujarat','haryana','himachal pradesh','jammu and kashmir','jharkhand','karnataka','kenmore','kerala','lakshadweep','madhya pradesh','maharashtra','manipur','meghalaya','mizoram','nagaland','narora','natwar','odisha','paschim medinipur','pondicherry','punjab','rajasthan','sikkim','tamil nadu','telangana','tripura','uttar pradesh','uttarakhand','vaishali','west bengal')
                        THEN (LOWER(cd.state) = rs.region AND LOWER(cd.country) = 'india')
                    ELSE 
                        (LOWER(cd.state) = rs.region OR LOWER(cd.country) = rs.region)
                END
            )) is omitted here intentionally
         AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
),

-- ---------------------------------------------------------------------
-- 2. Company conversion status based on all enquiries in filtered_enquiries
-- ---------------------------------------------------------------------
company_status AS (
    SELECT
        company_details_id,
        CASE
            WHEN confirmed_count > 1 THEN 'queries-converted'               -- green
            WHEN confirmed_count = 1 THEN 'only-one-query-converted'        -- orange
            WHEN total_count > 0 THEN 'query-received-but-not-converted'    -- blue
            ELSE 'no-query'                                                 -- gray
        END AS enquiry_status
    FROM (
        SELECT
            company_details_id,
            COUNT(*) AS total_count,
            SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
        FROM filtered_enquiries
        GROUP BY company_details_id
    ) company_stats
),

-- ---------------------------------------------------------------------
-- 3. Original recursive region split (unchanged)
-- ---------------------------------------------------------------------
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

-- ---------------------------------------------------------------------
-- 4. Final aggregation with breakdown by company status
-- ---------------------------------------------------------------------
SELECT
    LOWER(rs.region) AS region,

    -- Original total (all enquiries that satisfy (e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

    -- New breakdown columns: how many of total_queries come from each company status
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
    COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

    -- Original metrics (unchanged)
    SUM(CASE WHEN e.status = 'confirm'  AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
    SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
    SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
    SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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

FROM (
    SELECT DISTINCT LOWER(region) AS region, admin_created FROM region_split
) rs

JOIN enquiry e 
    ON e.is_deleted = 0 
    AND 1=1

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
    
     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

GROUP BY rs.region
ERROR - 2026-03-31 16:22:00 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'RECURSIVE region_split AS (
                SELECT 
                    TRI...' at line 33 - Invalid query: 
            WITH filtered_enquiries AS (
                SELECT
                    e.id,
                    e.company_details_id,
                    e.status
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0
                    
                     AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )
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
                        SUM(CASE WHEN status = 'confirm' THEN 1 ELSE 0 END) AS confirmed_count
                    FROM filtered_enquiries
                    GROUP BY company_details_id
                ) company_stats
            ),
            RECURSIVE region_split AS (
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

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 END) AS total_queries,

                -- Breakdown by company status
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS confirmed_queries,
                SUM(CASE WHEN e.status = 'cancel-at-arrival' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS cancel_at_arrival,
                SUM(CASE WHEN e.status = 'confirm' AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%') AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS fit_count,
                SUM(CASE WHEN e.status = 'confirm' AND (e.enquiry_abbr LIKE 'G%' AND e.enquiry_no NOT LIKE '%CMB%' ) THEN 1 ELSE 0 END) AS git_count,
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
                
                 AND ((e.enquiry_abbr LIKE 'F%' OR e.enquiry_abbr LIKE 'I%' OR e.enquiry_abbr LIKE 'G%') AND e.enquiry_no NOT LIKE '%CMB%' )

            GROUP BY rs.region
        
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$confirmed_queries D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8594
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8595
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_revenue D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8596
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$total_pax D:\xampp\htdocs\kazin_new\application\controllers\admin\Report.php 8597
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$fit_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 316
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$git_count D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 324
ERROR - 2026-03-31 16:47:38 --> Severity: Warning --> Undefined property: stdClass::$cancel_at_arrival D:\xampp\htdocs\kazin_new\application\views\admin\sales_productivity_report.php 332
ERROR - 2026-03-31 16:54:07 --> Query error: Unknown column 'e.enquiry_abbr' in 'field list' - Invalid query: 
            WITH RECURSIVE
            filtered_enquiries AS (
                SELECT
                    e.id,
                    e.company_details_id,
                    e.status
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))   -- apply same row filter as in main query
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
                    FROM filtered_enquiries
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

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 END) AS total_queries,

                -- New breakdown columns
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

                -- Original metrics (unchanged)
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
                
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))

            GROUP BY rs.region
        
ERROR - 2026-03-31 17:00:29 --> Query error: Unknown column 'e.enquiry_abbr' in 'field list' - Invalid query: 
            WITH RECURSIVE
            filtered_enquiries AS (
                SELECT
                    e.*
                FROM enquiry e
                LEFT JOIN arrivals a ON a.enquiry_id = e.id
                LEFT JOIN company_details cd ON cd.company_id = e.company_details_id
                WHERE e.is_deleted = 0
                    AND 1=1
                    AND e.is_deleted = 0 AND DATE(e.check_in_date) BETWEEN '2026-03-01' AND '2026-03-31'
                    
                    AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))   -- apply same row filter as in main query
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
                    FROM filtered_enquiries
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

                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) THEN 1 END) AS total_queries,

                -- New breakdown columns
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'queries-converted' THEN 1 END) AS green_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'only-one-query-converted' THEN 1 END) AS orange_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'query-received-but-not-converted' THEN 1 END) AS blue_queries,
                COUNT(CASE WHEN ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' )) AND cs.enquiry_status = 'no-query' THEN 1 END) AS gray_queries,

                -- Original metrics (unchanged)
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
                
                 AND ((e.enquiry_abbr LIKE 'FKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'GKZ%' AND e.enquiry_no NOT LIKE '%CMB%'  OR e.enquiry_abbr LIKE 'IKZ%' AND e.enquiry_no NOT LIKE '%CMB%' ))

            GROUP BY rs.region
        
