<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-25 12:15:36 --> 404 Page Not Found: Assets/admin
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-04-25 12:15:36 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:23:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:23:02 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:23:03 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'arrivals.id' at line 74 - Invalid query: SELECT 
            enquiry.id AS enquiry_id,
            enquiry.enquiry_no,
            enquiry.enquiry_abbr,
            enquiry.split_count,

            arrivals.id AS arrival_id,

            enquiry.check_in_date AS enquiry_checkin,
            enquiry.check_out_date AS enquiry_checkout,

            MIN(arrival_hotel_details.checkin_date) AS split_min_checkin,
            MAX(arrival_hotel_details.checkout_date) AS split_max_checkout,

            combo_enquiry.id AS combo_enquiry_id,
            combo_enquiry.enquiry_abbr AS combo_enquiry_abbr,
            combo_enquiry.check_in_date AS combo_checkin,
            combo_enquiry.check_out_date AS combo_checkout,

            '2026-04-25' as selected_date,

            CASE 
                WHEN arrivals.combo_enquiry_id IS NOT NULL 
                    AND '2026-04-25' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date 
                    THEN 'COMBO_MATCH'

                WHEN enquiry.split_count = 0 
                    AND '2026-04-25' BETWEEN enquiry.check_in_date AND enquiry.check_out_date 
                    THEN 'NORMAL_MATCH'

                WHEN enquiry.split_count > 0 
                    AND '2026-04-25' BETWEEN arrival_hotel_details.checkin_date AND arrival_hotel_details.checkout_date
                    THEN 'SPLIT_MATCH'

                ELSE 'NO_MATCH'
            END AS match_type
         FROM enquiry LEFT JOIN arrivals ON arrivals.enquiry_id = enquiry.id LEFT JOIN combo_enquiry ON combo_enquiry.id = arrivals.combo_enquiry_id LEFT JOIN arrival_hotel_details ON arrival_hotel_details.enquiry_id = enquiry.id AND arrival_hotel_details.arrival_id = arrivals.id WHERE 
            enquiry.status != 'cancel-at-arrival'
            AND arrivals.status IN ('complete', 'file-closed', 'in-progress')
            AND (
                (
                    -- NORMAL ENQUIRY ONLY
                    arrivals.combo_enquiry_id IS NULL
                    AND (
                        (
                            enquiry.split_count = 0
                            AND '2026-04-25' BETWEEN enquiry.check_in_date AND enquiry.check_out_date
                        )
                        OR
                        (
                            enquiry.split_count > 0
                            AND '2026-04-25' BETWEEN arrival_hotel_details.checkin_date 
                                            AND arrival_hotel_details.checkout_date
                            AND EXISTS (
                                SELECT 1 
                                FROM itinerary i
                                WHERE i.arrival_id = arrivals.id
                                AND i.date = '2026-04-25'
                                AND i.status != 'deleted'
                            )
                        )
                    )
                )

                OR

                (
                    -- COMBO ENQUIRY ONLY
                    arrivals.combo_enquiry_id IS NOT NULL
                    AND '2026-04-25' BETWEEN combo_enquiry.check_in_date AND combo_enquiry.check_out_date
                )
            )
            
         arrivals.id
ERROR - 2026-04-25 12:27:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:27:50 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:43:11 --> 404 Page Not Found: Assets/admin
ERROR - 2026-04-25 12:43:11 --> 404 Page Not Found: Assets/admin
