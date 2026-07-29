    <style>
        ul.timeline {
            list-style-type: none;
            position: relative;
        }

        ul.timeline:before {
            content: ' ';
            background: #d4d9df;
            display: inline-block;
            position: absolute;
            left: 29px;
            width: 2px;
            height: 100%;
            z-index:9;
        }
        .my-card {
            background-color: #ffffff;
            margin-bottom: 25px;
            padding: 0 15px;
        }

        ul.timeline>li {
            margin: 5px 0;
            padding-left: 10px;
			border-bottom : 6px solid #FFF;
        }

        ul.timeline>li:before {
            content: ' ';
            background: white;
            display: inline-block;
            position: absolute;
            border-radius: 50%;
            border: 3px solid #22c0e8;
            left: 20px;
            width: 20px;
            height: 20px;
            z-index:9;
        }

        div.info>div {
            border: 1px solid #efecec;
        }

        .lbl-bold {
            font-weight: 600 !important;
        }

        .select2-container--bootstrap {
            box-shadow: 0px 0px 5px 2px #e2e2e3 !important;
        }

        .select2-container--bootstrap .select2-dropdown--below .select2-results {
            max-height: 400px;
            overflow-y: scroll;
        }
		#cke_1_contents { height:80px !important; }
		.alert { padding: .25rem 1.00rem !important; }
		#fremark {
            overflow-y: hidden;
            resize: none;  /* optional: prevent manual resize */
        }
        
        /* Add to your CSS file or in a style tag */
        .costing-section .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .costing-section .card-header {
            border-radius: 8px 8px 0 0 !important;
        }

        #costing-table-container table {
            font-size: 14px;
            margin-bottom: 0;
        }

        #costing-table-container table th {
            background-color: #f8f9fa;
            font-weight: 600;
            vertical-align: middle !important;
        }

        #costing-table-container table td {
            vertical-align: middle !important;
        }

        #refresh-costing-btn {
            margin-top: -5px;
        }
        #costing-table-container, table td, table th {
            border:solid 1px #363636;
        }

    </style>
    <script type="text/javascript" src="<?php echo base_url(); ?>/ckeditor/ckeditor.js"></script>
    <script>
        CKEDITOR.config.toolbar = [{
                name: 'basicstyles',
                groups: ['basicstyles', 'cleanup'],
                items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
            },
            {
                name: 'styles',
                items: ['Styles', 'Format', 'Font', 'FontSize']
            },
            {
                name: 'colors',
                items: ['TextColor', 'BGColor']
            },
            {
                name: 'paragraph',
                groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
                items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-',
                    'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl',
                    'Language'
                ]
            },
            '/',
            {
                name: 'clipboard',
                groups: ['clipboard', 'undo'],
                items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
            },
            {
                name: 'insert',
                items: ['Table']
            }
        ];
    </script>
<?php 
$enquiry_id = base64_decode($this->input->get('enquiry_id'));

if (!empty($enquiry_id)) {
    $this->db->select('id, created');
    $this->db->from('quotations');
    $this->db->where('enquiry_id', $enquiry_id);
    $this->db->order_by('created', 'ASC');
    $this->db->limit(1);

    $query = $this->db->get();
    $row = $query->row();

    if ($row) {
        $first_quote_id = $row->id;
        $first_created_date = $row->created;
        // Now use these values as needed
    } else {
        $first_created_date = '';
    }

}
?>
    <div class="page-wrapper">
        <!-- start page container -->
        <div class="container-fluid">
            <!-- start page content -->
            <div class="page-content-wrapper">
                <div class="page-content">

                    <?php echo $this->session->flashdata('message');
                    unset($_SESSION['message']);
                    ?>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card-box">
                                <?php 
                                    $vehicles = [];
                                    $guides = [];
                                    $mandatory_services = [];
                                    $hotel_details = [];
                                    $family_details = [];
                                    
                                    $enquiry_id = base64_decode($this->input->get('enquiry_id'));
                                    if(array_key_exists('chk_vehicle', $this->input->get())){
                                        foreach($this->input->get('chk_vehicle') AS $key=>$val){
                                            $vehicles[] = ['vehicle_id'=>$val,'qnty'=>$this->input->get('vehicle_quantity')[$key]] ;
                                        }
                                    }
                                    if($this->input->get('guide')=='yes'){
                                        $pattern = '/^guide_languages_/i';
                                        $guide_arr = array_filter($this->input->get(), function($key) use ($pattern) {
                                            return preg_match($pattern, $key);
                                        }, ARRAY_FILTER_USE_KEY );
                                        $i=0;
                                        foreach($guide_arr AS $key=>$val){
                                            $guides[] = ['guide_languages'=>implode(',',$this->input->get($key)),'qnty'=>$this->input->get('guide_quantity')[$i], 'type' => $this->input->get('driver_cum_guide')] ;
                                            $i++;
                                        }                                        
                                    }
                                    foreach($this->input->get('hdn_mandatory_services') AS $key=>$val){
                                        $mandatory_services[] = ['service'=>$val,'qnty'=>$this->input->get('mandatory_services_qnty')[$key]];
                                    }
                                    
                                    $roomData = [];
                                    foreach ($_POST as $key => $value) {
                                        if (preg_match('/^family_(\d+)_adults$/', $key, $matches)) {
                                            $i = $matches[1]; // family number
                                            $adults = $this->input->post("family_{$i}_adults");
                                            $children = $this->input->post("family_{$i}_child");

                                            if (is_array($adults)) {
                                                foreach ($adults as $room_no => $adultCount) {
                                                    $room_index = $room_no + 1;
                                                    $child_ages = [];
                                                    // Get child ages for this specific room
                                                    $child_age_key = "family_{$i}_room_{$room_index}_child_age";
                                                    $child_ages_input = $this->input->post($child_age_key);
                                                    
                                                    if (is_array($child_ages_input)) {
                                                        $child_ages = array_map('intval', $child_ages_input);
                                                    }
                                                    
                                                    $roomData[] = [
                                                        'family_no' => $i,
                                                        'room_no' => $room_index,
                                                        'adults' => (int)$adultCount,
                                                        'children' => isset($children[$room_no]) ? (int)$children[$room_no] : 0,
                                                        'child_ages' => $child_ages // Add child ages to the data
                                                    ];
                                                }
                                            }
                                        }
                                    }


                                    // foreach ($adults as $key => $val) {
                                    //     $family_details[] = (object)[
                                    //         'adults' => (int)$val,
                                    //         'children' => isset($children[$key]) ? (int)$children[$key] : 0
                                    //     ];
                                    // }
                                if($this->input->get('hotel') =='yes'){
                                    foreach($this->input->get('hotel_category') AS $key=>$val){
                                        $hotel_details[] = ['category'=>$val,'qnty'=>$this->input->get('num_comparison_hotels')[$key],
                                                                'room_type'=>$this->input->get(str_replace(' ','_', strtolower($val)).'_room_type')];
                                    }
                                }

                                    
                                    $city_names   = $this->input->post('arrival_cities');
                                    $city_names   = is_array($city_names) ? $city_names : [];
                                    array_unshift($city_names, "");

                                    $city_details = $this->input->post('city_details');
                                    $city_details = is_array($city_details) ? $city_details : [];
                                    
                                    
                                    $complete_transfer_data = $this->input->get('day_wise_transfer_data') ?? '';
                                    $transfers = json_decode($complete_transfer_data, true);
                                    $hasTrain = false;
                                    if (is_array($transfers)) {
                                        foreach ($transfers as $transfer) {
                                            if (isset($transfer['transfer_mode']) && $transfer['transfer_mode'] == 'train') {
                                                $hasTrain = true;
                                                break;
                                            }
                                        }
                                    }
                                    if (!$hasTrain) {
                                        $routeChangeData = json_decode($this->input->get('routeChangeData') ?? '', true);
                                        if (is_array($routeChangeData)) {
                                            foreach ($routeChangeData as $section) {
                                                if (isset($section['transfer_mode']) && $section['transfer_mode'] === 'train') {
                                                    $hasTrain = true;
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                    

                                    $city_route_transfer = $this->input->get('routeChangeData') ?? '';
                                    
                                    $saved_guide_costs = json_decode($this->input->get('guide_cost'), true) ?? [];
                                    // print_r($saved_guide_costs);
                                    $saved_itinerary_details = json_decode($this->input->get('itinerary_details'), true) ?? [];
                                    $saved_airport_pic_drop_cost = json_decode($this->input->get('airport_pic_drop_cost'), true) ?? [];
                                    $saved_luggage_vehicle_cost = json_decode($this->input->get('luggage_vehicle_cost'), true) ?? [];
                                    $saved_vehicle = json_decode($this->input->get('saved_vehicle'), true) ?? [];
                                    $saved_overnight_cost = json_decode($this->input->get('saved_overnight_cost'), true) ?? [];
                                    
                                    $saved_outside_cost = json_decode($this->input->get('saved_outside_cost'), true) ?? [];
                                    $savedBySiteVehicle = [];
                                    if (!empty($saved_outside_cost)) {
                                        foreach ($saved_outside_cost as $dayData) {
                                            foreach ($dayData['vehicles'] as $v) {
                                                $siteId  = $v['site_id'];
                                                $vehicle = $v['vehicle_name'];

                                                $savedBySiteVehicle[$siteId][$vehicle] = [
                                                    'price'   => $v['price'],
                                                    'toll'    => $v['toll'],
                                                    'parking' => $v['parking'],
                                                    'qty'     => $v['qty'],
                                                    'total'   => $v['total'],
                                                ];
                                            }
                                        }
                                    }
                                    
                                    $saved_full_day_cost = json_decode($this->input->get('saved_full_day_cost'), true) ?? [];
                                    if (!function_exists('getSavedDayCost')) {
                                        function getSavedDayCost($day, $vehicleName, $saved_full_day_cost) {
                                            foreach ($saved_full_day_cost as $saved) {
                                                if ((int)$saved['day'] === (int)$day) {
                                                    foreach ($saved['vehicles'] as $veh) {
                                                        if (strtolower($veh['vehicle_name']) === strtolower($vehicleName)) {
                                                            return $veh; 
                                                        }
                                                    }
                                                }
                                            }
                                            return null;
                                        }
                                    }
                                    $saved_total_transport_without_tol= $this->input->get('saved_total_transport_without_tol');
                                    $saved_discount_bundle_price = $this->input->get('saved_discount_bundle_price');
                                    $saved_ticket_cost = $this->input->get('saved_ticket_cost');
                                    $saved_tickets_data = [];
                                    if (!empty($saved_ticket_cost)) {
                                        $saved_tickets_data = json_decode($saved_ticket_cost, true);
                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                            $saved_tickets_data = [];
                                        }
                                    }
                                    
                                    $special_guide_sites = [1, 4, 297];

                                    // Function to find saved ticket for a specific site
                                    // function findSavedTicket($saved_tickets, $site_id, $adults_num, $child_num, $ticket_type = null, $skip_count_check = false) {
                                    //     foreach ($saved_tickets as $day_tickets) {
                                    //         print_r($saved_tickets);
                                    //         foreach ($day_tickets['tickets'] as $ticket) {
                                    //             // Check if site_id matches
                                    //             if ($ticket['site_id'] == $site_id) {
                                                    
                                    //                 // Check ticket_type if specified
                                    //                 if ($ticket_type) {
                                    //                     // If ticket_type is specified, it must match
                                    //                     if (!isset($ticket['ticket_type']) || $ticket['ticket_type'] !== $ticket_type) {
                                    //                         continue;
                                    //                     }
                                    //                 }
                                                    
                                    //                 // For individual tickets, check adult_count and child_count
                                    //                 if ($ticket_type === 'individual' || (!isset($ticket['ticket_type']) && isset($ticket['adult_count']))) {
                                    //                     if ($skip_count_check) {
                                    //                         return $ticket;
                                    //                     }
                                    //                     if (isset($ticket['adult_count'], $ticket['child_count']) && 
                                    //                         $ticket['adult_count'] == $adults_num && 
                                    //                         $ticket['child_count'] == $child_num) {
                                    //                         return $ticket;
                                    //                     }
                                    //                 }
                                    //                 // For group tickets, we might match by total persons or just site_id
                                    //                 elseif ($ticket_type === 'group' || (isset($ticket['ticket_type']) && $ticket['ticket_type'] === 'group')) {
                                    //                     if ($skip_count_check) {
                                    //                         return $ticket;
                                    //                     }
                                    //                     // For group tickets, we can match by site_id only, or check group capacity
                                    //                     if (isset($ticket['group_size'], $ticket['group_count'])) {
                                    //                         $total_capacity = $ticket['group_size'] * $ticket['group_count'];
                                    //                         $total_persons = $adults_num + $child_num;
                                    //                         if ($total_persons <= $total_capacity) {
                                    //                             return $ticket;
                                    //                         }
                                    //                     } else {
                                    //                         // If no group_size info, just match by site_id for group tickets
                                    //                         return $ticket;
                                    //                     }
                                    //                 }
                                    //                 // Fallback: if no ticket_type but has adult_count/child_count
                                    //                 elseif (isset($ticket['adult_count'], $ticket['child_count']) && 
                                    //                         $ticket['adult_count'] == $adults_num && 
                                    //                         $ticket['child_count'] == $child_num) {
                                    //                     return $ticket;
                                    //                 }
                                    //             }
                                    //         }
                                    //     }
                                    //     return null;
                                    // }
                                    
                                    
                                    // function findSavedTicket($saved_tickets, $site_id, $adults_num, $child_num, $ticket_type = null, $skip_count_check = false) {
                                    //     foreach ($saved_tickets as $day_tickets) {
                                    //         foreach ($day_tickets['tickets'] as $ticket) {
                                    //             // Check site_id
                                    //             if ($ticket['site_id'] != $site_id) {
                                    //                 continue;
                                    //             }
                                                
                                    //             // Check ticket_type if specified
                                    //             if ($ticket_type && (!isset($ticket['ticket_type']) || $ticket['ticket_type'] !== $ticket_type)) {
                                    //                 continue;
                                    //             }
                                                
                                    //             // For individual tickets
                                    //             if ($ticket_type === 'individual' || (!isset($ticket['ticket_type']) && isset($ticket['adult_count']))) {
                                    //                 if ($skip_count_check) {
                                    //                     return $ticket;
                                    //                 }
                                                    
                                    //                 // Check adult count
                                    //                 if (isset($ticket['adult_count']) && $ticket['adult_count'] == $adults_num) {
                                    //                     // Calculate total child count from saved data
                                    //                     $saved_child_count = 0;
                                    //                     if (isset($ticket['child_count'])) {
                                    //                         $saved_child_count = $ticket['child_count'];
                                    //                     } elseif (isset($ticket['child_ranges']) && is_array($ticket['child_ranges'])) {
                                    //                         foreach ($ticket['child_ranges'] as $range) {
                                    //                             $saved_child_count += (int)($range['count'] ?? 0);
                                    //                         }
                                    //                     }
                                                        
                                    //                     if ($saved_child_count == $child_num) {
                                    //                         return $ticket;
                                    //                     }
                                    //                 }
                                    //             }
                                    //             // For group tickets
                                    //             elseif ($ticket_type === 'group' || (isset($ticket['ticket_type']) && $ticket['ticket_type'] === 'group')) {
                                    //                 if ($skip_count_check) {
                                    //                     return $ticket;
                                    //                 }
                                    //                 // Match by total persons capacity
                                    //                 if (isset($ticket['group_size'], $ticket['group_count'])) {
                                    //                     $total_capacity = $ticket['group_size'] * $ticket['group_count'];
                                    //                     $total_persons = $adults_num + $child_num;
                                    //                     if ($total_persons <= $total_capacity) {
                                    //                         return $ticket;
                                    //                     }
                                    //                 } else {
                                    //                     // Fallback: just match by site_id
                                    //                     return $ticket;
                                    //                 }
                                    //             }
                                    //             // Fallback for legacy flat child_count
                                    //             elseif (isset($ticket['adult_count'], $ticket['child_count']) && 
                                    //                     $ticket['adult_count'] == $adults_num && 
                                    //                     $ticket['child_count'] == $child_num) {
                                    //                 return $ticket;
                                    //             }
                                    //         }
                                    //     }
                                    //     return null;
                                    // }

                                    // function findSavedTicket($saved_tickets, $site_id, $adults_num, $child_num, $ticket_type = null, $skip_count_check = false) {
                                    //     foreach ($saved_tickets as $day_tickets) {
                                    //         foreach ($day_tickets['tickets'] as $ticket) {
                                    //             if ((string)$ticket['site_id'] !== (string)$site_id) {
                                    //                 continue;
                                    //             }
                                    //             if ($ticket_type && (!isset($ticket['ticket_type']) || $ticket['ticket_type'] !== $ticket_type)) {
                                    //                 continue;
                                    //             }
                                                
                                    //             // For individual tickets: always verify adult and child counts, even if skip_count_check is true
                                    //             if ($ticket_type === 'individual' || (!isset($ticket['ticket_type']) && isset($ticket['adult_count']))) {
                                    //                 // Check adult count
                                    //                 if (isset($ticket['adult_count']) && $ticket['adult_count'] == $adults_num) {
                                    //                     $saved_child_count = 0;
                                    //                     if (isset($ticket['child_count'])) {
                                    //                         $saved_child_count = (int)$ticket['child_count'];
                                    //                     } elseif (isset($ticket['child_ranges']) && is_array($ticket['child_ranges'])) {
                                    //                         foreach ($ticket['child_ranges'] as $range) {
                                    //                             $saved_child_count += (int)($range['count'] ?? 0);
                                    //                         }
                                    //                     }
                                    //                     if ($saved_child_count == $child_num) {
                                    //                         return $ticket; // exact match found
                                    //                     }
                                    //                 }
                                    //                 // If skip_count_check is true but counts don't match, continue to next ticket
                                    //                 continue;
                                    //             }
                                                
                                    //             // For group tickets: skip count check if allowed
                                    //             if ($ticket_type === 'group' || (isset($ticket['ticket_type']) && $ticket['ticket_type'] === 'group')) {
                                    //                 if ($skip_count_check) {
                                    //                     return $ticket;
                                    //                 }
                                    //                 // Otherwise verify capacity
                                    //                 if (isset($ticket['group_size'], $ticket['group_count'])) {
                                    //                     $total_capacity = $ticket['group_size'] * $ticket['group_count'];
                                    //                     $total_persons = $adults_num + $child_num;
                                    //                     if ($total_persons <= $total_capacity) {
                                    //                         return $ticket;
                                    //                     }
                                    //                 } else {
                                    //                     return $ticket;
                                    //                 }
                                    //             }
                                    //         }
                                    //     }
                                    //     return null;
                                    // }

                                    function findSavedTicket($saved_tickets, $site_id, $adults_num, $child_num, $day, $ticket_type = null, $skip_count_check = false) {
                                        // Find the day entry that matches
                                        foreach ($saved_tickets as $day_tickets) {
                                            if (!isset($day_tickets['day']) || $day_tickets['day'] != $day) {
                                                continue;
                                            }
                                            // Now search only within this day's tickets
                                            foreach ($day_tickets['tickets'] as $ticket) {
                                                if ((string)$ticket['site_id'] !== (string)$site_id) continue;
                                                if ($ticket_type && (!isset($ticket['ticket_type']) || $ticket['ticket_type'] !== $ticket_type)) continue;
                                                
                                                // For individual tickets
                                                if ($ticket_type === 'individual' || (!isset($ticket['ticket_type']) && isset($ticket['adult_count']))) {
                                                    if (isset($ticket['adult_count']) && $ticket['adult_count'] == $adults_num) {
                                                        $saved_child_count = 0;
                                                        if (isset($ticket['child_count'])) {
                                                            $saved_child_count = (int)$ticket['child_count'];
                                                        } elseif (isset($ticket['child_ranges']) && is_array($ticket['child_ranges'])) {
                                                            foreach ($ticket['child_ranges'] as $range) {
                                                                $saved_child_count += (int)($range['count'] ?? 0);
                                                            }
                                                        }
                                                        if ($saved_child_count == $child_num) {
                                                            return $ticket;
                                                        }
                                                    }
                                                    continue;
                                                }
                                                
                                                // For group tickets
                                                if ($ticket_type === 'group' || (isset($ticket['ticket_type']) && $ticket['ticket_type'] === 'group')) {
                                                    if ($skip_count_check) return $ticket;
                                                    if (isset($ticket['group_size'], $ticket['group_count'])) {
                                                        $total_capacity = $ticket['group_size'] * $ticket['group_count'];
                                                        $total_persons = $adults_num + $child_num;
                                                        if ($total_persons <= $total_capacity) return $ticket;
                                                    } else {
                                                        return $ticket;
                                                    }
                                                }
                                            }
                                        }
                                        return null;
                                    }

                                    $saved_activity_cost = $this->input->get('saved_activity_cost');
                                    $saved_update_margin = $this->input->get('saved_update_margin');
                                    $saved_reduced_margins = json_decode($this->input->get('saved_reduced_margins'), true) ?? [];
                                    $saved_reduced_land_margins = json_decode($this->input->get('saved_reduced_land_margins'), true) ?? [];
                                    $saved_entrance_cost = $this->input->get('saved_entrance_cost');


                                    //echo '<pre>';print_r($hotel_details);exit;
                                    $luggage_vehicle = $this->input->get('luggage_vehicle') == 'yes' ? implode(',', (array) $this->input->get('hdn_luggage_vehicle')) : '';

                                    $same_hotels_all_nights = (array_key_exists('chk_all_hotels', $this->input->get()))?'yes':'no';
                                    $markup_split = $this->input->get('markup_split');
                                    $hotel_markup_percentage = ($markup_split == 'yes') ? $this->input->get('hotel_markup_percentage') : '';
                                    $cusine = $this->input->get('cusine');
                                    $days = $this->input->get('days');
                                    $data_meal = $this->input->get('meals');
                                    $belly_dance_data = $this->input->get('belly_dance');
                                    $meal_price_data = $this->input->get('meal_price');
                                    $db_data = $this->db->where('id', $this->input->get('quotation_id'))->get('quotations')->row();
                                    $final_meal_data = [
                                        'cusine' => $cusine,
                                        'days'   => $days,
                                        'meals'  => $data_meal
                                    ];
                                    $meal_json = json_encode($final_meal_data);
                                    $adults_num = (int)$this->input->get('number_of_adults');
                                    $child_num = (int)$this->input->get('number_of_child');
                                    $total_persons = $adults_num + $child_num;
                                    $total_meal_cost = 0;

                                    // Check if "all" meals or day-wise
                                    $total_child_meal_cost = 0;
                                    $all_day_meal_prices = [];
                                    
                                    $country_id = $this->db->select('id')
                                                            ->from('countries')
                                                            ->where('LOWER(name)', strtolower($country))
                                                            ->get()
                                                            ->row('id');
                                    
                                    if($this->input->get('arrival_time') !='')
                                    {
                                        $arrival_time_new = $this->input->get('arrival_time') ;
                                    }
                                    else{
                                        $arrival_time_new = $this->input->get('arrival_time_selection') ;
                                    }
                                    if($this->input->get('departing_time') !='')
                                    {
                                        $departing_time_new = $this->input->get('departing_time') ;
                                    }
                                    else{
                                        $departing_time_new = $this->input->get('departing_time_selection') ;
                                    }
                                    if($this->input->get('origin_city') != '')
                                    {
                                        $origin_city_new = $this->input->get('origin_city') ;
                                    }
                                    else{
                                        $origin_city_new = $this->input->get('origin_city_on') ;
                                    }
                                    
                                     if($this->input->get('early_checkin') =='on')
                                        {
                                            $early_checkin = $this->input->get('early_checkin') ;
                                        }
                                        else{
                                            $early_checkin = 'no' ;
                                        }
                                        if($this->input->get('late_checkout') =='on')
                                        {
                                            $late_checkout = $this->input->get('late_checkout') ;
                                        }
                                        else{
                                            $late_checkout = 'no' ;
                                        }
                                        
                                    $quotation_save = ['roe'=>$this->input->get('roe'),'currency'=>$this->input->get('hdn_roe_name'),
                                        'with_flight_details'=>$this->input->get('fligt_details'), 'early_checkin' => $early_checkin,
                                        'late_checkout'=>$late_checkout,'number_of_adults'=>$this->input->get('number_of_adults'),'number_of_child'=>$this->input->get('number_of_child'),'no_of_nights'=>$this->input->get('number_of_nights'),'checkin_date'=>$details->check_in_date,'checkout_date'=>$details->check_out_date,
                                        'city_of_origin'=>$origin_city_new,'city_of_arrival'=>$this->input->get('arrival_city'),
                                        'arrival_airline'=>$this->input->get('arrival_airline'),'arrival_time'=>$arrival_time_new,
                                        'departure_city'=>$this->input->get('departure_city'),'departing_airline'=>$this->input->get('departing_airline'),
                                        'departing_time'=>$departing_time_new,'city_details'=>implode(',',$this->input->get('arrival_cities')),
                                        'city_transfer'=> json_encode($complete_transfer_data), 'city_route_transfer'=>json_encode($city_route_transfer), 'meal'=> $this->input->get('meal'),
                                        'airport_pick_drop'=>$this->input->get('airport_pick_drop'),'vehicles'=>json_encode($vehicles),
                                        'luggage_vehicle'=>$luggage_vehicle,'guide_details'=>json_encode($guides), 'land_markup'=>$this->input->get('markup_percentage'),
                                        'group_type'=>$this->input->get('group_type'),'created_by'=>$this->session->userdata('id'),
                                        'markup_split' => $markup_split, 'hotel_markup_percentage' => $hotel_markup_percentage,
                                        'same_hotels_all_nights'=>$same_hotels_all_nights,'hotel_details'=>json_encode($hotel_details),'enquiry_id'=>$enquiry_id,
                                        'family_details'=>json_encode($roomData),'meal_type'=>$meal_json];
                                    
                                    $start_date = new DateTime($details->check_in_date);
                                    $last_date = new DateTime($details->check_out_date);
                                    $diff = $last_date->diff($start_date);
                                    $nights = $diff->days;
                                    
                                     $vehicles_json = '';
                                    if (!empty($vehicles)) {
                                        $vehicles_json = json_encode($vehicles); 
                                    }
                                ?>
                                <input type="hidden" value='<?= $vehicles_json; ?>' name="vehicless" id="vehicless">
                                <input type="hidden" value="<?=$this->input->get('origin_city');?>" name="origin_city" id="origin_city">
                                <input type="hidden" value="<?=$this->input->get('arrival_city');?>" name="arrival_city" id="arrival_city">
                                <input type="hidden" value="<?=$this->input->get('arrival_airline');?>" name="arrival_airline" id="arrival_airline">
                                <?php if($this->input->get('arrival_time') !=''){ ?>
                                    <input type="hidden" value="<?=$this->input->get('arrival_time');?>" name="arrival_time" id="arrival_time">
                                <?php } else { ?>
                                    <input type="hidden" value="<?=$this->input->get('arrival_time_selection');?>" name="arrival_time" id="arrival_time">
                                <?php } ?>
                                <input type="hidden" value="<?=$this->input->get('departure_city');?>" name="departure_city" id="departure_city">
                                <input type="hidden" value="<?=$this->input->get('departing_airline');?>" name="departing_airline" id="departing_airline">
                                <?php if($this->input->get('departing_time') !=''){ ?>
                                    <input type="hidden" value="<?=$this->input->get('departing_time');?>" name="departing_time" id="departing_time">
                                <?php } else { ?>
                                    <input type="hidden" value="<?=$this->input->get('departing_time_selection');?>" name="departing_time" id="departing_time">
                                <?php } ?>
                                <input type="hidden" value="<?=$this->input->get('airport_pick_drop');?>" name="airport_pick_drop" id="airport_pick_drop">
                                <input type="hidden" value="<?= htmlspecialchars(json_encode($mandatory_services), ENT_QUOTES, 'UTF-8'); ?>" name="mandatory_services" id="mandatory_services">
                                <input type="hidden" value="<?=$this->input->get('driver_cum_guide');?>" name="driver_cum_guide" id="driver_cum_guide">
                                <input type="hidden" value="<?=$this->input->get('guide');?>" name="guideyes" id="guideyes">
                                <input type="hidden" value="<?=$this->input->get('roe');?>" name="roe" id="roe">
                                <input type="hidden" value="<?=$this->input->get('agent_name');?>" name="agent_name" id="agent_name">
                                <input type="hidden" value="<?=$this->input->get('early_checkin');?>" name="early_checkin" id="early_checkin">
                                <input type="hidden" value="<?=$luggage_vehicle;?>" name="luggage_vehicle" id="luggage_vehicle">


                                <div class="card-head p-3 mt-3" style="background-color: #3333 !important; color:#fff !important;">
                                    <header>Create Quotation (<?php echo $nights.' Nights / '.($nights+1).' Days'; ?>)</header>
                                    <div class="tools">
                                    </div>
                                </div>
								
                                <div class="card-body row">                                   

                                    <div class="col-lg-8" style="background-color:#f8fcff;">
                                        <?php echo form_open_multipart('', ['id' => 'frm-timeline']); ?>
                                        <input type="hidden" name="enquiry_id" value="<?=$details->id ?>">
                                        <input type="hidden" name="hotel_status" value="<?=$this->input->get('hotel') ?>">
                                        <input type="hidden" name="hdn_group_type" value="<?=$this->input->get('hdn_group_type') ?>">
                                        <div class="row">

                                            <div class="col-md-10 pt-3">
                                                <h4 class="lbl-bold" style="text-align:center;">Quotation Itinerary Timeline</h4>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                               
                                                <ul class="timeline">
                                                    <?php if (!empty($template_content)): ?>
                                                        <?php
                                                        $i = 0;
                                                        $itinerary_date = $template_content[0]->date;
                                                        $luggage_vehicle_price = 0;
                                                        $final_ticket_price = 0;
                                                        $guide_pick_drop = [];
                                                        $guide_days = [];
                                                        $quotation_itinerary = [];
                                                        $temp_itinerary = [];
                                                        $all_days_total = 0;
                                                        $day_travel_total = 0;
                                                        $all_days_outside_transport = 0;
                                                        $all_days_full_day_total = 0;
                                                        $all_day_luggage_total = 0;
                                                        $all_days_airport_total = 0;
                                                        $all_day_activities_total = 0;
                                                        $outside_hotel_toll = 0;
                                                        $overnight_toll_price = 0;
                                                        $outside_toll_price = 0;
                                                        $all_day_entrance_adult_total = 0;
                                                        $all_day_entrance_child_total = 0;
                                                        $all_day_entrance_group_total = 0;
                                                        ?>

                                                        <?php 
                                                        // print_r($this->input->get('day_wise_transfer_data'));
                                                        // print_r($this->input->get('routeChangeData'));
                                                        foreach ($template_content as $key => $list): ?>
                                                            <?php
                                                            $outsidecity_flag = $insidecity_flag = true;

                                                            // Get itinerary data
                                                            $itinerary_sites_id = $this->input->get('hdn_site_id');
                                                            $itinerary_sites = $this->input->get('hdn_itinerary_content');
                                                            $itinerary_activities = $this->input->get('hdn_activities');
                                                            $hasItinerary = false;
                                                            
                                                            if (!empty($itinerary_sites_id[$key])):
                                                                foreach ($itinerary_sites_id[$key] as $site):
                                                                    if (!empty($site)):
                                                                        $hasItinerary = true;
                                                                        break;
                                                                    endif;
                                                                endforeach;
                                                            endif;
                                                            
                                                            $itinerary_entrance_data = $this->input->post('hdn_entrance_data') ?: [];
                                                            ?>
                                                            

                                                            <?php if ($key == 0 || $itinerary_date != $list->date): ?>
                                                                <li class="itinerary_li">
                                                                    <input type="radio" name="rdo-edit" class="rdo">
                                                                    <span class="label label-primary itinerary_date" style="padding:10px;">
                                                                        <span style="font-size:13px;">Day : <?= $i + 1 ?></span>
                                                                    </span>
                                                                    <span style="display:inline-flex;">
                                                                        <input type="text" name="" class="ms-1 form-control dt-dateformat-show" value="<?php echo date('d-M-Y', strtotime($list->date)); ?>" style="width:45%;" readonly>
                                                                        <input type="date" value="<?php echo $list->date; ?>" class="ms-1 dt-dateformat" name="itinerary_date[]" style="width: 5%;background: transparent;border: 0;position: relative;right: 10%;">
                                                                    </span>
                                                                    <span id="" style="margin-left: -165px; font-weight: bold;"><?php echo date('l', strtotime($list->date)); ?></span>
                                                                    <br>

                                                                    <?php
                                                                    $i++;
                                                                    $itinerary_sites_id = $this->input->get('hdn_site_id');
                                                                    $itinerary_sites = $this->input->get('hdn_itinerary_content');
                                                                    $itinerary_activities = $this->input->get('hdn_activities');
                                                                    
                                                                    if ($this->input->get('chk_vehicle') != ''):
                                                                        $transport_id = implode(',', $this->input->get('chk_vehicle'));
                                                                        $where = ' transportation_costs.transport_id IN (' . $transport_id . ') AND transportation_costs.type IN ("full-day")';
                                                                        $where .= ' AND date(transportation_costs.valid_from) <= "' . $details->check_in_date . '" AND date(transportation_costs.valid_to) >= "' . $details->check_out_date . '"';
                                                                        $join = [['type' => 'LEFT', 'join_table' => 'transportation', 'condition' => 'transportation.id = transportation_costs.transport_id']];
                                                                        $transportation_cost = $this->common_model->get_data('transportation_costs', '', '', '*', $where, '', $count = false, $join);
                                                                    endif;

                                                                   
            $hasOutsideArr = [];
            $dayHasOnlyMiscNoCost = false;
            
            if (!empty($itinerary_sites_id[$key])):
                $miscSites = 0;
                $totalSites = count($itinerary_sites_id[$key]);
                foreach ($itinerary_sites_id[$key] as $site_id):
                    $whereMisc = 'sites.id=' . $site_id . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                    $siteCheck = $this->common_model->get_data('sites', '', '', '*', $whereMisc, '', '', '');
                    if (!empty($siteCheck)):
                        $miscSites++;
                    endif;
                endforeach;
                
                if ($miscSites == $totalSites):
                    $dayHasOnlyMiscNoCost = true;
                endif;
            endif;

            $dayHasOnlyMiscNoCostArr[$key] = $dayHasOnlyMiscNoCost;

            $hasOutside = false;
            if (!empty($itinerary_sites_id[$key])):
                foreach ($itinerary_sites_id[$key] as $site_id):
                    $where2 = 'sites.id=' . $site_id . ' AND (category !="miscellaneous" OR category !="transfers") ';
                    $sites = $this->common_model->get_data('sites', '', '', '*', $where2, '', '', '');
                    if (!empty($sites) && $sites[0]->location_ids > 0):
                        $hasOutside = true;
                        break;
                    endif;
                endforeach;
            endif;
            $hasOutsideArr[$key] = $hasOutside;

            // Parse day-wise transfer mode data (moved outside loop)
            $daywiseTransferModeRaw = $this->input->get('day_wise_transfer_data');
            $daywiseTransferMode = json_decode($daywiseTransferModeRaw, true);
            $transferModeByDay = [];
            $explicitGuideTravel = []; // stores explicit yes/no per day
            if (is_array($daywiseTransferMode)) {
                foreach ($daywiseTransferMode as $item) {
                    if (isset($item['day'])) {
                        $day = (int)$item['day'];
                        $transferModeByDay[$day] = $item;
                        // Record explicit travel_with_guide value
                        if (isset($item['travel_with_guide'])) {
                            $explicitGuideTravel[$day] = ($item['travel_with_guide'] === 'yes');
                        }
                    }
                }
            }

            $finalGuideTravel = $explicitGuideTravel; 
            $maxDay = count($template_content);
            for ($day = 1; $day < $maxDay; $day++) {
                if (isset($explicitGuideTravel[$day]) && $explicitGuideTravel[$day] === true &&
                    isset($transferModeByDay[$day]['travel_with_guide']) && 
                    $transferModeByDay[$day]['travel_with_guide'] === 'yes') {
                    $nextDay = $day + 1;
                    if (!isset($explicitGuideTravel[$nextDay]) || $explicitGuideTravel[$nextDay] !== false) {
                        $finalGuideTravel[$nextDay] = true;
                    }
                }   
            }
            $currentDayNumber = $key + 1; 
            $isTrainOvernight = isset($finalGuideTravel[$currentDayNumber]) && $finalGuideTravel[$currentDayNumber] === true;
            
            // Build explicit driver flags from input
            $explicitDriverOvernight = []; // true = overnight, false = drop_off
            foreach ($daywiseTransferMode as $item) {
                if (isset($item['day'])) {
                    $day = (int)$item['day'];
                    if (isset($item['transfer_mode']) && $item['transfer_mode'] === 'road' && isset($item['overnight_type'])) {
                        if ($item['overnight_type'] === 'overnight') {
                            $explicitDriverOvernight[$day] = true;
                        } elseif ($item['overnight_type'] === 'drop_off') {
                            $explicitDriverOvernight[$day] = false;
                        }
                    }
                }
            }

            // Propagate driver flag to the next day (similar to guide travel)
            $finalDriverOvernight = $explicitDriverOvernight;
            $maxDay = count($template_content); // already defined in your code
            for ($day = 1; $day < $maxDay; $day++) {
                if (isset($explicitDriverOvernight[$day]) && $explicitDriverOvernight[$day] === true) {
                    $nextDay = $day + 1;
                    // Propagate unless the next day explicitly forbids it (drop_off)
                    if (!isset($explicitDriverOvernight[$nextDay]) || $explicitDriverOvernight[$nextDay] !== false) {
                        $finalDriverOvernight[$nextDay] = true;
                    }
                }
            }
            ?>


            <!-- REMOVED MEAL TABLE FROM HERE -->

           <?php if ($this->input->get('guide') == 'yes'): ?>
                <?php
                $pattern = '/^guide_languages_/i';
                $guide_arr = array_filter(
                    $this->input->get(),
                    function ($key) use ($pattern) {
                        return preg_match($pattern, $key);
                    },
                    ARRAY_FILTER_USE_KEY
                );

                $guides = [];
                $gIndex = 0;
                foreach ($guide_arr as $gKey => $val):
                    $saved_costs = $saved_qty = $saved_total = null;
                    // compare saved vs current itinerary
                    $currentSites = $itinerary_sites_id[$key] ?? [];
                    $savedDaySites = array_column($saved_itinerary_details['itinerary_sites_id_' . ($key + 1)]['itinerary'] ?? [], 'site_id');
                    $itineraryMatches = !array_diff($currentSites, $savedDaySites) && !array_diff($savedDaySites, $currentSites);

                    if ($itineraryMatches && !empty($saved_guide_costs)):
                        foreach ($saved_guide_costs as $saved):
                            if ((int) $saved['day'] === (int) $key && (int) $saved['index'] === $gIndex + 1):
                                $saved_costs = $saved['costs'];
                                $saved_qty = $saved['qty'];
                                $saved_total = $saved['total'];
                                break;
                            endif;
                        endforeach;
                    endif;

                    $guides[] = [
                        'guide_languages' => implode(',', $this->input->get($gKey)),
                        'qnty' => $this->input->get('guide_quantity')[$gIndex],
                        'type' => $this->input->get('driver_cum_guide'),
                        'saved_costs' => $saved_costs,
                        'saved_qty' => $saved_qty,
                        'saved_total' => $saved_total,
                    ];
                    $gIndex++;
                endforeach;
                ?>

                <?php
                $main_arrival_city = strtolower($this->input->get('arrival_city'));
                $arrival_cities = array_map('strtolower', $this->input->get('arrival_cities') ?? []);
                $day_city = strtolower($arrival_cities[$key] ?? '');
                $isDifferentCity = $day_city !== $main_arrival_city;
                $isFirstOrLast = $key == 0 || $key == count($template_content) - 1;
                $airportPickDrop = $this->input->get('airport_pick_drop') == 'yes';

                $hasDriverCumGuide = false;
                foreach ($guides as $g):
                    if ($g['type'] == 'driver_guide'):
                        $hasDriverCumGuide = true;
                        break;
                    endif;
                endforeach;

                
                static $prevDifferentCityGuide = false;
                $isFirstDayBackGuide = $prevDifferentCityGuide;
                
                    if (!empty($guides)):
                            $day_total = 0;
                            $transport_ids = $this->input->get('chk_vehicle') ?? [];
                        ?>
                        
                        <div class="alert alert-dark mt-2" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                            <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                <div class="col-md-2"><span style="color:#ef2100;float:left;"><i class="fa fa-user"></i> Guide</span></div>
                                <div class="col-md-1">Languages</div>
                                <?php if ($isDifferentCity):
                                    if($isTrainOvernight){ ?>
                                    <div class="col-md-2">Food</div>
                                    <div class="col-md-2">Accommodation</div>
                                    <div class="col-md-2">Day charge</div>
                                    <?php }elseif(!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]){ ?>
                                        <div class="col-md-6">Outside Cost</div>
                                   <?php }else{ ?>
                                        <div class="col-md-6">Per Day Cost</div>
                                   <?php }?>
                                <?php elseif (!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]): ?>
                                    <div class="col-md-6">Outside Cost</div>
                                <?php else: ?>
                                    <div class="col-md-6">Per Day Cost</div>
                                <?php endif; ?>
                                <div class="col-md-1">Qty</div>
                                <div class="col-md-2">Total</div>
                            </div>

                            <?php foreach ($guides as $g): ?>
                                <?php
                                $languages = explode(',', strtolower($g['guide_languages']));
                                $langConditions = [];

                                foreach ($languages as $lang) {
                                    $langConditions[] = 'FIND_IN_SET("' . trim($lang) . '", LOWER(auxiliary_guide.languages))';
                                }
                                $where = 'LOWER(auxiliary_guide.location) = "' . strtolower($country) . '" 
                                    AND (' . implode(' OR ', $langConditions) . ')
                                    AND auxiliary_guide.status = "active" ';
                                if (!empty($g['type'])):
                                    $arr_map = ['guide' => 'guide', 'driver_guide' => 'driver_cum_guide'];
                                    
                                    if($g['type'] == 'driver_guide'){
                                        $transport_ids = $this->input->get('chk_vehicle') ?? [];
                                        
                                        if (!empty($transport_ids)) {
                                            $transport_ids_str = implode(',', array_map('intval', $transport_ids));
                                            $where2 = "transportation.id IN (" . $transport_ids_str . ")";
                                            $select2 = 'transportation.vehicle_name as vehicle';
                                            $dbData = $this->common_model->get_data('transportation', '', '', $select2, $where2, '', $count = false);
                                            
                                            if (in_array(8, $transport_ids) || in_array(6, $transport_ids)) {
                                                if (!empty($dbData)) {
                                                    $vehicle_names = array_map(fn($v) => strtolower(trim($v->vehicle)), $dbData);
                                                    $vehicle_list = '"' . implode('","', $vehicle_names) . '"';
                                                    $where .= ' AND auxiliary_guide.guide_type = "' . $arr_map[$g['type']] . '" AND LOWER(vehicle) IN (' . $vehicle_list . ')';
                                                }
                                            } else {
                                                $where .= ' AND auxiliary_guide.guide_type = "' . $arr_map[$g['type']] . '" AND vehicle IS NULL';
                                            }
                                        } else {
                                            echo "No transport IDs selected";
                                        }
                                    }
                                    else{
                                         $where .= ' AND auxiliary_guide.guide_type = "' . $arr_map[$g['type']] . '" ';
                                    }
                                endif;

                                $guide_prices = $this->common_model->get_data('auxiliary_guide', '', '', '*', $where, '', false);
                                if (!empty($guide_prices)):
                                    ?>
                                    <div class="row p-2 bg-grey" style="line-height:0.7">
                                        <div class="col-md-2"><?= ucwords(str_replace('_', ' ', $arr_map[$g['type']])) ?></div>
                                        <div class="col-md-1"><?= strtoupper($g['guide_languages']) ?></div>
                                        <?php
                                        // ---------------- GUIDE CHARGES LOGIC ----------------
                                        
                                        if ($isDifferentCity):
                                            // $quotation_data = $this->db->where('id', $this->input->get('quotation_id'))->get('quotations')->row();
                                            // $guideDetails = [];
                                            // $type = '';
                                            // if (!empty($quotation_data) && !empty($quotation_data->guide_details)) {
                                            //     $guideDetails = json_decode($quotation_data->guide_details, true);
                                            //     $type = strtolower($guideDetails[0]['type'] ?? '');
                                            // }
                                            // if($this->input->get('driver_cum_guide') == 'driver_guide' && $type == 'driver_guide'){
                                            //     $food_charge = $g['saved_costs'][0] ?? $guide_prices[0]->food_charge;
                                            //     $accommodation_charge = $g['saved_costs'][1] ?? $guide_prices[0]->accommodation_charge;
                                            //     $day_charge = $g['saved_costs'][2] ?? $guide_prices[0]->guide_charge;
                                            // }elseif($this->input->get('driver_cum_guide') == 'guide' && $type == 'guide'){
                                            //     $food_charge = $g['saved_costs'][0] ?? $guide_prices[0]->food_charge;
                                            //     $accommodation_charge = $g['saved_costs'][1] ?? $guide_prices[0]->accommodation_charge;
                                            //     $day_charge = $g['saved_costs'][2] ?? $guide_prices[0]->guide_charge;
                                            // }else{
                                            //     $food_charge = $guide_prices[0]->food_charge ?? '';
                                            //     $accommodation_charge = $guide_prices[0]->accommodation_charge ?? '';
                                            //     $day_charge = $guide_prices[0]->guide_charge ?? '';
                                            // }

                                            // $cost = $food_charge + $accommodation_charge + $day_charge;

                                            $quotation_data = $this->db
                                                ->where('id', $this->input->get('quotation_id'))
                                                ->get('quotations')
                                                ->row();

                                            $guideDetails = [];
                                            $oldType = '';

                                            if (!empty($quotation_data) && !empty($quotation_data->guide_details)) {
                                                $guideDetails = json_decode($quotation_data->guide_details, true);
                                                $oldType = strtolower($guideDetails[0]['type'] ?? '');
                                            }

                                            // Current selected type
                                            $currentType = $this->input->get('driver_cum_guide');

                                            // Check TYPE change
                                            $typeChanged = ($currentType !== $oldType);


                                            // VEHICLE check
                                            $savedVehicles = json_decode($quotation_data->vehicles ?? '[]', true);
                                            $savedVehicles = is_array($savedVehicles) ? $savedVehicles : [];

                                            $savedVehicleIds = array_column($savedVehicles, 'vehicle_id');
                                            $savedVehicleIds = is_array($savedVehicleIds) ? $savedVehicleIds : [];

                                            $transport_ids = is_array($transport_ids) ? $transport_ids : [];

                                            sort($savedVehicleIds);
                                            sort($transport_ids);

                                            $vehicleChanged = $savedVehicleIds !== $transport_ids;


                                            // FINAL DECISION
                                            if (!$vehicleChanged && !$typeChanged) {

                                                // Use saved costs
                                                $food_charge          = $g['saved_costs'][0] ?? ($guide_prices[0]->food_charge ?? 0);
                                                $accommodation_charge = $g['saved_costs'][1] ?? ($guide_prices[0]->accommodation_charge ?? 0);
                                                $day_charge           = $g['saved_costs'][2] ?? ($guide_prices[0]->guide_charge ?? 0);

                                            } else {

                                                // Use fresh pricing
                                                $food_charge          = $guide_prices[0]->food_charge ?? 0;
                                                $accommodation_charge = $guide_prices[0]->accommodation_charge ?? 0;
                                                $day_charge           = $guide_prices[0]->guide_charge ?? 0;
                                            }

                                            $cost = $food_charge + $accommodation_charge + $day_charge;

                                            if($isTrainOvernight){
                                                echo '<div class="col-md-2"><input type="text" value="' . $food_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                                echo '<div class="col-md-2"><input type="text" value="' . $accommodation_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                                echo '<div class="col-md-2"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                            }
                                            elseif (!empty($dayHasOnlyMiscNoCostArr[$key]) && $dayHasOnlyMiscNoCostArr[$key]){
                                                    $cost = 0;
                                                    echo '<div class="col-md-6">No Charge</div>';
                                            }
                                            elseif (!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]){
                                                $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->outday_charge;
                                                $cost = $day_charge;

                                                echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                            }
                                            else{
                                                $quotation_data = $this->db->where('id', $this->input->get('quotation_id'))->get('quotations')->row();
                                                $guideDetails = [];
                                                $type = '';
                                                if (!empty($quotation_data) && !empty($quotation_data->guide_details)) {
                                                    $guideDetails = json_decode($quotation_data->guide_details, true);
                                                    $type = strtolower($guideDetails[0]['type'] ?? '');
                                                }
                                                // var_dump(lcfirst($type));
                                                //  strtolower($type);
                                                if($this->input->get('driver_cum_guide') == 'driver_guide' && $type == 'driver_guide'){
                                                    $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->day_charge;
                                                }elseif($this->input->get('driver_cum_guide') == 'guide' && $type == 'guide'){
                                                    $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->day_charge;
                                                }else{
                                                    $day_charge = $guide_prices[0]->day_charge ?? '';
                                                }
                                                $cost = $day_charge;

                                                echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                            }
                                            $prevDayNum = $key; 
                                            $prevTravelGuide = isset($finalGuideTravel[$prevDayNum]) && $finalGuideTravel[$prevDayNum] === true;
                                        elseif ($isFirstDayBackGuide && $prevTravelGuide):
                                            $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->outday_charge;
                                            $cost = $day_charge;

                                            echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                        elseif (empty($itinerary_sites_id[$key]) && !($isFirstOrLast && $airportPickDrop) && !$isDifferentCity):
                                            $cost = 0;
                                            echo '<div class="col-md-6">No Charge</div>';
                                        elseif (!empty($dayHasOnlyMiscNoCostArr[$key]) && $dayHasOnlyMiscNoCostArr[$key]):
                                            $cost = 0;
                                            echo '<div class="col-md-6">No Charge</div>';
                                        elseif ($isFirstOrLast):
                                            if (empty($itinerary_sites_id[$key])):
                                                $cost = 0;
                                                echo '<div class="col-md-6">No Charge</div>';
                                            else:
                                                $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->day_charge;

                                                // First day handling (arrival time)
                                            if (!isset($g['saved_costs'][0])) {
                                                if ($key == 0) {
                                                    $firstDaySpecial = false;
                                                    if (!empty($itinerary_sites_id[0])) {
                                                        foreach ($itinerary_sites_id[0] as $sId) {
                                                            if (empty($sId)) continue;
                                                            $whereSpec = 'sites.id=' . $sId . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                                                            $sp = $this->common_model->get_data('sites', '', '', '*', $whereSpec, '', '', '');
                                                            if (!empty($sp)) {
                                                                $firstDaySpecial = true;
                                                                break;
                                                            }
                                                        }
                                                    }
                                                    if ($firstDaySpecial) {
                                                        $arrival_time = $this->input->get('arrival_time');
                                                        if (!empty($arrival_time) || !empty($this->input->get('arrival_time_selection'))) {
                                                            // arrival >= 16:00 => half day
                                                            if (strtotime($arrival_time) >= strtotime('16:00') || $this->input->get('arrival_time_selection') =='evening' ) {
                                                                $day_charge = ceil($day_charge / 2);
                                                            }
                                                        }
                                                    }
                                                }

                                                // Last day handling (departure time)
                                                $lastIndex = count($template_content) - 1;
                                                if ($key == $lastIndex) {
                                                    $lastDaySpecial = false;
                                                    if (!empty($itinerary_sites_id[$lastIndex])) {
                                                        foreach ($itinerary_sites_id[$lastIndex] as $sId) {
                                                            if (empty($sId)) continue;
                                                            $whereSpec = 'sites.id=' . $sId . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                                                            $sp = $this->common_model->get_data('sites', '', '', '*', $whereSpec, '', '', '');
                                                            if (!empty($sp)) {
                                                                $lastDaySpecial = true;
                                                                break;
                                                            }
                                                        }
                                                    }

                                                    if ($lastDaySpecial) {
                                                        $departing_time = $this->input->get('departing_time');
                                                        if (!empty($departing_time) || !empty($this->input->get('departing_time_selection'))) {
                                                            // departing before 10:00 => no charge
                                                            if ((!empty($departing_time) && strtotime($departing_time) < strtotime('10:00')) || (!empty($this->input->get('departing_time_selection')) && $this->input->get('departing_time_selection') == 'morning')) {
                                                                $day_charge = 0;
                                                            }
                                                            // departing >=10:00 and <16:00 => half day
                                                            else if (strtotime($departing_time) < strtotime('16:00') || $this->input->get('departing_time_selection') =='evening') {
                                                                $day_charge = ceil($day_charge / 2);
                                                            }
                                                            // departing >=16:00 => full day (keep $day_charge)
                                                        }
                                                    }
                                                }
                                            }

                                                $cost = $day_charge;
                                                echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                            endif;
                                        elseif (!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]):
                                            $day_charge = $g['saved_costs'][0] ?? $guide_prices[0]->outday_charge;
                                            $cost = $day_charge;

                                            echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                        else:
                                            // $quotation_data = $this->db->where('id', $this->input->get('quotation_id'))->get('quotations')->row();
                                            // $guideDetails = [];
                                            // $type = '';
                                            // if (!empty($quotation_data) && !empty($quotation_data->guide_details)) {
                                            //     $guideDetails = json_decode($quotation_data->guide_details, true);
                                            //     $type = strtolower($guideDetails[0]['type'] ?? '');
                                            // }
                                            // print_r($type);
                                            // echo'<br>';
                                            // print_r($guideDetails);
                                            // echo'<br><br>';
                                            // print_r(json_decode($quotation_data->vehicles));
                                            // print_r($transport_ids ?? []);
                                            // die;
                                            // echo'<br>';
                                            $quotation_data = $this->db
                                                ->where('id', $this->input->get('quotation_id'))
                                                ->get('quotations')
                                                ->row();

                                            $guideDetails = [];
                                            $oldType = '';

                                            if (!empty($quotation_data) && !empty($quotation_data->guide_details)) {
                                                $guideDetails = json_decode($quotation_data->guide_details, true);
                                                $oldType = strtolower($guideDetails[0]['type'] ?? '');
                                            }

                                            // Vehicle check
                                            $savedVehicles = json_decode($quotation_data->vehicles ?? '{}', true) ;
                                            $savedVehicleIds = array_column($savedVehicles ?? [], 'vehicle_id');

                                            sort($savedVehicleIds);
                                            sort($transport_ids);

                                            $vehicleChanged = $savedVehicleIds !== $transport_ids;

                                            // Type check
                                            $currentType = $this->input->get('driver_cum_guide');
                                            $typeChanged = $currentType !== $oldType;

                                            // FINAL DECISION
                                            if (!$vehicleChanged && !$typeChanged) {

                                                // SAFE to use saved data
                                                $day_charge = $g['saved_costs'][0] ?? ($guide_prices[0]->day_charge ?? '');

                                            } else {

                                                // Use fresh price
                                                $day_charge = $guide_prices[0]->day_charge ?? '';
                                            }

                                            $cost = $day_charge;

                                            echo '<div class="col-md-6"><input type="text" value="' . $day_charge . '" class="guide-price" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                        endif;

                                        $qty = $g['saved_qty'] ?? $g['qnty'];
                                        $total_cost = $g['saved_total'] ?? $cost * $qty;
                                        $day_total += $total_cost;

                                        echo '<div class="col-md-1"><input type="text" value="' . $qty . '" class="guide-qty" data-day="' . $key . '" data-index="' . $gIndex . '"></div>';
                                        echo '<div class="col-md-2"><input type="text" value="' . $total_cost . '" class="guide-total" data-day="' . $key . '" data-index="' . $gIndex . '" readonly></div>';
                                        ?>  
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <input type="hidden" value="<?= $day_total ?>" class="day-total" data-day="<?= $key ?>">
                        </div>
                        <?php $all_days_total += $day_total; 
                        $prevDifferentCityGuide = $isDifferentCity; ?>
                        
                    <?php endif; ?>
                <?php endif; ?>
            <?php //endif; ?>
            
            <?php
                // Parse saved daywise data from database
                $saved_daywise_train = !empty($db_data->daywise_train) ? json_decode($db_data->daywise_train, true) : [];
                $saved_daywise_road = !empty($db_data->daywise_road) ? json_decode($db_data->daywise_road, true) : [];
                $saved_daywise_train_transport = !empty($db_data->daywise_train_transport) ? json_decode($db_data->daywise_train_transport, true) : [];
                // ----------------------------------------------------------------------
                // Decode and expand road days automatically
                // ----------------------------------------------------------------------
                $showData = false;
                foreach ($transportation_cost as $cost) {
                    if ($cost->overnight_full_day === 'yes') {
                        $showData = true;
                        break;
                    }
                }
                
                $main_arrival_city = strtolower($this->input->get('arrival_city'));
                $arrival_cities    = array_map('strtolower', $this->input->get('arrival_cities') ?? []);

                $daywiseTransferModeRaw = $this->input->get('day_wise_transfer_data');
                $daywiseTransferModeArr = json_decode($daywiseTransferModeRaw, true) ?? [];
                // print_r($daywiseTransferModeArr);

                // Build a map keyed by day (1‑based) from explicit input
                $explicitModesByDay = [];
                foreach ($daywiseTransferModeArr as $item) {
                    if (isset($item['day'])) {
                        $explicitModesByDay[(int)$item['day']] = $item;
                    }
                }

                $totalDays = count($arrival_cities);

                // Loop through all days and add missing road days when conditions are met
                for ($day = 1; $day <= $totalDays; $day++) {
                    if (isset($explicitModesByDay[$day])) {
                        continue;
                    }

                    if ($day > 1 && isset($explicitModesByDay[$day - 1])) {
                        $prev = $explicitModesByDay[$day - 1];
                        if (isset($prev['transfer_mode']) && $prev['transfer_mode'] === 'road') {
                            $prevCity  = $arrival_cities[$day - 2] ?? '';
                            $currentCity = $arrival_cities[$day - 1] ?? '';

                            // if ($currentCity === $prevCity && $currentCity !== $main_arrival_city) {
                            //     if (isset($prev['overnight_type']) && $prev['overnight_type'] === 'overnight') {
                            //         $explicitModesByDay[$day] = [
                            //             'day' => $day,
                            //             'transfer_mode' => 'road'
                            //         ];
                            //     }
                            // }
                            if ($currentCity === $prevCity && $currentCity !== $main_arrival_city) {
                                if (isset($prev['overnight_type']) && $prev['overnight_type'] === 'overnight') {
                                    $explicitModesByDay[$day] = [
                                        'day' => $day,
                                        'transfer_mode' => 'road',
                                        'overnight_type' => $prev['overnight_type'],          // copy
                                        'travel_with_guide' => $prev['travel_with_guide'] ?? 'no', // copy, default 'no'
                                        'route_change' => $prev['route_change'] ?? 'no'       // copy, default 'no'
                                    ];
                                }
                            }
                        }
                    }
                }
                
                foreach ($explicitModesByDay as $day => $data) {
                    $city = $arrival_cities[$day - 1] ?? '';
                    if ($city === $main_arrival_city && isset($data['transfer_mode']) && $data['transfer_mode'] === 'road') {
                        if (isset($data['overnight_type']) && $data['overnight_type'] === 'drop_off') {
                            continue; // keep this day
                        }
                        unset($explicitModesByDay[$day]);
                    }
                }

                // Rebuild as a simple 0‑indexed array (optional) and create $transferMap (0‑based)
                $daywiseTransferModeArr = array_values($explicitModesByDay);
                $transferMap = [];
                foreach ($daywiseTransferModeArr as $row) {
                    if (isset($row['day'])) {
                        $transferMap[(int)$row['day'] - 1] = $row;
                    }
                }

                $transferData  = $transferMap[$key] ?? null;
                $hasTransfer   = !empty($transferData);
                $transferMode  = $transferData['transfer_mode'] ?? '';
                $overnight_type  = $transferData['overnight_type'] ?? '';
                $trainId       = $transferData['train_id'] ?? null;
                $ticketType    = $transferData['type'] ?? null;                        
                $train_arrival    = $transferData['train_arrive'] ?? null;
                $train_departure    = $transferData['train_depart'] ?? null;
                $travel_with_guide    = $transferData['travel_with_guide'] ?? null;
                $route_change    = $transferData['route_change'] ?? null;
                $day_trip    = $transferData['daytrip'] ?? null;

                $isTrainDay = $hasTransfer && $transferMode === 'train';
                $isRoadDay  = $hasTransfer && $transferMode === 'road';

                $trainSchedule = $this->db
                    ->select('train_schedule.*, train.train_name')
                    ->from('train_schedule')
                    ->join('train', 'train.id = train_schedule.train_id', 'left')
                    ->where('train_schedule.id', $trainId)
                    ->get()
                    ->row();

                $trainPrice = 0;

                if ($trainSchedule) {
                    switch ($ticketType) {
                        case 'economy_class':
                            $trainPrice = $trainSchedule->economy_ticket_price ?? 0;
                            break;
                        case 'business_class':
                            $trainPrice = $trainSchedule->ticket_price ?? 0;
                            break;
                        case 'first_class':
                            $trainPrice = $trainSchedule->first_class_ticket_price ?? 0;
                            break;
                        case 'second_class':
                            $trainPrice = $trainSchedule->second_class_ticket_price ?? 0;
                            break;
                        case 'sitting':
                            $trainPrice = $trainSchedule->sitting_ticket_price ?? 0;
                            break;
                        case 'vip':
                            $trainPrice = $trainSchedule->vip_ticket_price ?? 0;
                            break;
                        case 'sleeper':
                            $trainPrice = $trainSchedule->sleeper_class_ticket_price ?? 0;
                            break;
                        case 'coupe':
                            $trainPrice = $trainSchedule->coupe_class_ticket_price ?? 0;
                            break;
                        case 'sv':
                            $trainPrice = $trainSchedule->sv_class_ticket_price ?? 0;
                            break;
                    }
                }

                $main_arrival_city = strtolower($this->input->get('arrival_city'));
                $arrival_cities = array_map('strtolower', $this->input->get('arrival_cities') ?? []);
                $day_city = strtolower($arrival_cities[$key] ?? '');
                $prev_day_city = strtolower($arrival_cities[$key - 1] ?? $this->input->get('arrival_city'));
                $next_day_city = strtolower($arrival_cities[$key + 1] ?? '');
                $isDifferentCity = $day_city !== $main_arrival_city;
                $isChargeDay = $day_city !== '' && $day_city !== $main_arrival_city && $prev_day_city === $main_arrival_city;

                $wasDifferentYesterday = $prev_day_city !== '' && $prev_day_city !== $main_arrival_city;
                $skipOutsideCharge = $isDifferentCity || $wasDifferentYesterday;

                $country = strtolower($country) ?? '';
                // print_r($this->input->get('guide_cost'));
                ?>
                                                                        
                    <?php
                            $pattern = '/^guide_languages_/i';
                            $guide_arr = array_filter(
                                $this->input->get(),
                                function ($key) use ($pattern) {
                                    return preg_match($pattern, $key);
                                },
                                ARRAY_FILTER_USE_KEY
                            );

                            $guides = [];
                            $gIndex = 0;
                            foreach ($guide_arr as $gKey => $val):
                                $saved_costs = $saved_qty = $saved_total = null;
                                // compare saved vs current itinerary
                                $currentSites = $itinerary_sites_id[$key] ?? [];
                                $savedDaySites = array_column($saved_itinerary_details['itinerary_sites_id_' . ($key + 1)]['itinerary'] ?? [], 'site_id');
                                $itineraryMatches = !array_diff($currentSites, $savedDaySites) && !array_diff($savedDaySites, $currentSites);

                                if ($itineraryMatches && !empty($saved_guide_costs)):
                                    foreach ($saved_guide_costs as $saved):
                                        if ((int) $saved['day'] === (int) $key && (int) $saved['index'] === $gIndex + 1):
                                            $saved_costs = $saved['costs'];
                                            $saved_qty = $saved['qty'];
                                            $saved_total = $saved['total'];
                                            break;
                                        endif;
                                    endforeach;
                                endif;

                                $guides[] = [
                                    'guide_languages' => implode(',', $this->input->get($gKey)),
                                    'qnty' => $this->input->get('guide_quantity')[$gIndex],
                                    'type' => $this->input->get('driver_cum_guide'),
                                    'saved_costs' => $saved_costs,
                                    'saved_qty' => $saved_qty,
                                    'saved_total' => $saved_total,
                                ];
                                $gIndex++;
                            endforeach;
                            ?>

                            <?php

                            $saved_driver_cost_json = $this->input->get('saved_driver_cost');
                            $saved_driver_data = [];
                            if (!empty($saved_driver_cost_json)) {
                                $saved_driver_data = json_decode($saved_driver_cost_json, true);
                            }

                            $main_arrival_city = strtolower($this->input->get('arrival_city'));
                            $arrival_cities = array_map('strtolower', $this->input->get('arrival_cities') ?? []);
                            $day_city = strtolower($arrival_cities[$key] ?? '');
                            $isDifferentCity = $day_city !== $main_arrival_city;
                            $isFirstOrLast = $key == 0 || $key == count($template_content) - 1;
                            $airportPickDrop = $this->input->get('airport_pick_drop') == 'yes';


                            $currentDayNumber = $key + 1;
                            $isDriverDay = $isDifferentCity && $isRoadDay && isset($finalDriverOvernight[$currentDayNumber]) && $finalDriverOvernight[$currentDayNumber] === true;
                            if ($isDriverDay)
                            {
                                $totalVehicleQty = 0;
                                if (isset($vehicles) && is_array($vehicles) && isset($qnty) && is_array($qnty)) 
                                {
                                    foreach ($qnty as $q) {
                                        $totalVehicleQty += (int)$q;
                                    }
                                }
                                if ($totalVehicleQty > 0) {
                                    $day_total = 0;
                                    $driverIdx = 0; 
                                ?>
                                    <div class="alert alert-dark mt-2" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                            <div class="col-md-2"><span style="color:#ef2100;float:left;"><i class="fa fa-user"></i> Driver</span></div>
                                            <div class="col-md-1">Languages</div>
                                            <div class="col-md-2">Food</div>
                                            <div class="col-md-2">Accommodation</div>
                                            <div class="col-md-2">Day charge</div>
                                            <div class="col-md-1">Qty</div>
                                            <div class="col-md-2">Total</div>
                                        </div>
                                            <?php
                                            $where = 'LOWER(auxiliary_guide.location) = "' . strtolower($country) . '" 
                                                    AND auxiliary_guide.guide_type = "driver"
                                                    AND auxiliary_guide.status = "active"';
                                            $guide_prices = $this->common_model->get_data('auxiliary_guide', '', '', '*', $where, '', false);

                                            if (!empty($guide_prices)):
                                                $default_food  = $guide_prices[0]->food_charge;
                                                $default_acc   = $guide_prices[0]->accommodation_charge;
                                                $default_charge= $guide_prices[0]->guide_charge;

                                                $saved_entry = null;
                                                foreach ($saved_driver_data as $entry) {
                                                    if ((int)$entry['day'] === (int)$key && (int)$entry['index'] === $driverIdx) {
                                                        $saved_entry = $entry;
                                                        break;
                                                    }
                                                }
                                           
                                                $food_charge  = $saved_entry['food'] ?? $default_food;
                                                $accommodation_charge   = $saved_entry['accomodation'] ?? $default_acc; // note spelling
                                                $guide_charge = $saved_entry['guide_charge'] ?? $default_charge;
                                                $qty          = $saved_entry['qty'] ?? $totalVehicleQty;
                                                $total_cost   = $saved_entry['total'] ?? (($food_charge + $accommodation_charge + $guide_charge) * $qty);
                                                $day_total += $total_cost;
                                            ?>
                                                <div class="row p-2 bg-grey" style="line-height:0.7">
                                                    <div class="col-md-1"></div>
                                                    <div class="col-md-2"><?= strtoupper($guide_prices[0]->languages); ?></div>
                                                    <div class="col-md-2">
                                                        <input type="text" value="<?= $food_charge ?>" class="driver-price form-control form-control-sm"
                                                            data-day="<?= $key ?>" data-index="<?= $driverIdx ?>">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" value="<?= $accommodation_charge ?>" class="driver-price form-control form-control-sm"
                                                            data-day="<?= $key ?>" data-index="<?= $driverIdx ?>">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" value="<?= $guide_charge ?>" class="driver-price form-control form-control-sm"
                                                            data-day="<?= $key ?>" data-index="<?= $driverIdx ?>">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <input type="text" value="<?= $qty ?>" class="driver-qty form-control form-control-sm"
                                                            data-day="<?= $key ?>" data-index="<?= $driverIdx ?>">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" value="<?= $total_cost ?>" class="driver-total form-control form-control-sm"
                                                            data-day="<?= $key ?>" data-index="<?= $driverIdx ?>" readonly>
                                                    </div>
                                                </div>
                                            <?php
                                                $driverIdx++;
                                            endif; ?>
                                        <input type="hidden" value="<?= $day_total ?>" class="driver-day-total" data-day="<?= $key ?>">
                                    </div>
                            <?php
                                    $all_days_total += $day_total;
                                } 
                            }
                            ?>
        

                    <?php 
                    if ($route_change == 'yes' || $day_trip == 'yes') 
                    {
                        // Decode and group route change data
                        $routeChangeDataRaw = $this->input->get('routeChangeData');
                        $routeChangeData = json_decode($routeChangeDataRaw, true) ?? [];
                        $sectionsByDay = [];
                        foreach ($routeChangeData as $section) {
                            $day = (int)$section['day'];
                            $sectionsByDay[$day][] = $section;
                        }

                        $dayNumber = $key + 1; 
                        $sections = $sectionsByDay[$dayNumber] ?? [];

                        if (!empty($sections)) {
                            // Pre‑fetch common data once per day (vehicles, quantities, etc.)
                            $transportIds = [];
                            if (!empty($transportation_cost)) {
                                foreach ($transportation_cost as $row) {
                                    $transportIds[] = $row->transport_id;
                                }
                            }
                            $vehicleQuantities = $this->input->get('vehicle_quantity');
                            $adultCount = $this->input->get('number_of_adults') ?? 1;
                            $childCount = $this->input->get('number_of_child') ?? 0;

                            // Pre‑fetch full‑day periods for Uzbekistan train logic
                            $fullDayPeriods = [];
                            if (!empty($transportIds) && $country == 'uzbekistan') {
                                $fullDayQuery = $this->db
                                    ->where_in('transport_id', $transportIds)
                                    ->where('type', 'full-day')
                                    ->where('valid_from <=', $list->date)
                                    ->where('valid_to >=', $list->date)
                                    ->get('transportation_costs')
                                    ->result();
                                foreach ($fullDayQuery as $fd) {
                                    $fullDayPeriods[$fd->transport_id][] = [
                                        'start' => $fd->start_time,
                                        'end'   => $fd->end_time
                                    ];
                                }
                            }

                            // Pre‑fetch saved data for this day (from $saved_daywise_road, $saved_daywise_train_transport, $saved_daywise_train)
                            $savedRoadDataForDay = [];
                            foreach ($saved_daywise_road as $saved) {
                                if (isset($saved['day']) && $saved['day'] == $dayNumber) {
                                    $savedRoadDataForDay = $saved['vehicles'] ?? [];
                                    break;
                                }
                            }
                            $savedTrainTransportDataForDay = [];
                            foreach ($saved_daywise_train_transport as $saved) {
                                if (isset($saved['day']) && $saved['day'] == $dayNumber) {
                                    $savedTrainTransportDataForDay = $saved['vehicles'] ?? [];
                                    break;
                                }
                            }
                            $savedTrainDataForDay = [];
                            foreach ($saved_daywise_train as $saved) {
                                if (isset($saved['day']) && $saved['day'] == $dayNumber) {
                                    $savedTrainDataForDay = $saved['trains'] ?? [];
                                    break;
                                }
                            }

                            // Track cities to determine first road segment in a city (for toll)
                            $citiesInDay = []; // array of to_city in order of sections

                            // Process each section
                            foreach ($sections as $sectionIdx => $section) {
                                $transferMode = $section['transfer_mode'] ?? '';

                                if ($transferMode === 'road') {
                                    // --- ROAD SECTION (mirrors $isRoadDay logic) ---
                                    $fromCity = strtolower($section['from_city'] ?? '');
                                    $toCity   = strtolower($section['to_city'] ?? '');
                                    $overnightType = $section['overnight_type'] ?? '';

                                    // Determine if this is the first road section in this city (for toll)
                                    $isFirstRoadDayInCity = true;
                                    if (in_array($toCity, $citiesInDay)) {
                                        $isFirstRoadDayInCity = false;
                                    }
                                    $citiesInDay[] = $toCity;

                                    // --- Fetch costs and vehicle data (same as in 'no' branch) ---
                                    $baseCosts = $tollCosts = $parkingCosts = [];
                                    $routeData = [];
                                    $vehicleNames = [];

                                    if (!empty($transportIds)) {
                                        // transportation_costs
                                        $costQuery = $this->db
                                            ->where_in('transport_id', $transportIds)
                                            ->where('valid_from <=', $list->date)
                                            ->where('valid_to >=', $list->date)
                                            ->get('transportation_costs')
                                            ->result();
                                        foreach ($costQuery as $c) {
                                            switch ($c->type) {
                                                case 'transfer-cost': $baseCosts[$c->transport_id] = $c->price; break;
                                                case 'transfer-cost-toll': $tollCosts[$c->transport_id] = $c->price; break;
                                                case 'transfer-cost-parking': $parkingCosts[$c->transport_id] = $c->price; break;
                                            }
                                        }

                                        // transfer_routes (using section's from/to cities)
                                        $routeQuery = $this->db
                                            ->where_in('transport_id', $transportIds)
                                            ->where('from_city', $fromCity)
                                            ->where('to_city', $toCity)
                                            ->where('valid_from <=', $list->date)
                                            ->where('valid_to >=', $list->date)
                                            ->where('status', 'active')
                                            ->get('transfer_routes')
                                            ->result();
                                        foreach ($routeQuery as $r) {
                                            $routeData[$r->transport_id] = [
                                                'cost'    => $r->cost,
                                                'toll'    => $r->toll ?? 0,
                                                'parking' => $r->parking ?? 0
                                            ];
                                        }

                                        // vehicle names
                                        $vehicles = $this->db->where_in('id', $transportIds)->get('transportation')->result();
                                        foreach ($vehicles as $v) {
                                            $vehicleNames[$v->id] = $v->vehicle_name;
                                        }
                                    }

                                    // Prepare saved road data for this section (if any)
                                    $savedRoadDataForSection = [];
                                    if (!empty($savedRoadDataForDay)) {
                                        foreach ($savedRoadDataForDay as $sv) {
                                            // If saved data has a section field, filter; otherwise assume it's for this day (no section)
                                            if (!isset($sv['section']) || $sv['section'] == $sectionIdx) {
                                                $savedRoadDataForSection[] = $sv;
                                            }
                                        }
                                    }

                                    $totalTransferCost = 0;
                                    $roadVehiclesData = [];

                                    // Start HTML block
                                    ?>
                                    <div class="alert alert-dark mt-2" data-day="<?= $dayNumber ?>" data-section="<?= $sectionIdx ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                            <div class="col-md-3"><span style="color:#ef2100;"><i class="fa fa-car"></i> <?= ucfirst(str_replace('_', ' ', $overnightType) ?: 'Overnight') ?> <?= ucfirst($toCity); ?><?= $fromCity ? " ({$fromCity} → {$toCity})" : '' ?></span></div>
                                            <div class="col-md-3">Vehicle Name</div>
                                            <div class="col-md-2">Price</div>
                                            <div class="col-md-1">Parking</div>
                                            <div class="col-md-1">Qty.</div>
                                            <div class="col-md-2">Total</div>
                                        </div>

                                        <?php
                                        $index = 0;
                                        foreach ($transportIds as $transportId):
                                            $vehicleName = '';
                                            $price = $toll = $parking = 0;
                                            $quantity = 1;

                                            // Check saved data first
                                            $savedVehicle = null;
                                            foreach ($savedRoadDataForSection as $sv) {
                                                if ($sv['transport_id'] == $transportId) {
                                                    $savedVehicle = $sv;
                                                    break;
                                                }
                                            }

                                            if ($savedVehicle) {
                                                $price = (float)$savedVehicle['price'];
                                                $toll = (float)($savedVehicle['toll'] ?? 0);
                                                $parking = (float)($savedVehicle['parking'] ?? 0);
                                                $quantity = (int)$savedVehicle['qty'];
                                                $vehicleName = $savedVehicle['vehicle_name'] ?? '';
                                            } else {
                                                // Quantity from input
                                                if (isset($vehicleQuantities[$index]) && is_numeric($vehicleQuantities[$index])) {
                                                    $quantity = (int)$vehicleQuantities[$index];
                                                }

                                                // Price: routeData first, then baseCosts
                                                $price = $routeData[$transportId]['cost'] ?? $baseCosts[$transportId] ?? 0;
                                                $toll = $routeData[$transportId]['toll'] ?? $tollCosts[$transportId] ?? 0;
                                                $parking = $routeData[$transportId]['parking'] ?? $parkingCosts[$transportId] ?? 0;
                                                $vehicleName = $vehicleNames[$transportId] ?? 'Vehicle';
                                            }

                                            // Toll only on first road segment in this city
                                            if (!$isFirstRoadDayInCity) {
                                                $toll = 0;
                                            }

                                            $vehicleTotal = ($price + $parking) * $quantity;
                                            $totalTransferCost += $vehicleTotal;

                                            if ($price >= 0 && !empty(trim($vehicleName))) {
                                                $roadVehiclesData[] = [
                                                    'transport_id' => $transportId,
                                                    'vehicle_name' => trim($vehicleName),
                                                    'price'        => (float)$price,
                                                    'toll'         => (float)$toll,
                                                    'parking'      => (float)$parking,
                                                    'qty'          => (int)$quantity,
                                                    'total'        => (float)$vehicleTotal,
                                                    'section'      => $sectionIdx
                                                ];
                                            }
                                            ?>

                                            <div class="row road-transfer-row"
                                                data-day="<?= $dayNumber ?>"
                                                data-section="<?= $sectionIdx ?>"
                                                data-transport-id="<?= $transportId ?>"
                                                data-index="<?= $index ?>"
                                                style="line-height: 15px;margin-top: 2px;">
                                                <div class="col-md-3"></div>
                                                <div class="col-md-3">
                                                    <?= htmlspecialchars($vehicleName); ?>&nbsp;
                                                    <?php if ($isFirstRoadDayInCity): ?>
                                                        <br><strong>Toll</strong>
                                                        <input type="text" class="road_toll form-control form-control-sm" value="<?=$toll; ?>">
                                                        <input type="hidden" class="road_toll_perunit" value="<?= $toll ?>">
                                                    <?php else: ?>
                                                        <input type="hidden" class="road_toll" value="0">
                                                        <input type="hidden" class="road_toll_perunit" value="0">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="road_price form-control form-control-sm" value="<?= $price; ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="road_parking form-control form-control-sm" value="<?= $parking; ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="road_qty form-control form-control-sm" value="<?= $quantity; ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="road_total form-control form-control-sm" value="<?= $vehicleTotal; ?>" readonly>
                                                </div>
                                            </div>

                                            <?php
                                            $index++;
                                        endforeach;
                                        ?>
                                    </div>

                                    <?php if (!empty($roadVehiclesData)): ?>
                                        <input type="hidden"
                                            id="daywiseRoadData_<?= $dayNumber ?>_section_<?= $sectionIdx ?>"
                                            class="daywise-road-data"
                                            data-day="<?= $dayNumber ?>"
                                            data-section="<?= $sectionIdx ?>"
                                            value='<?= json_encode(['day' => (int)$dayNumber, 'section' => $sectionIdx, 'type' => 'road', 'vehicles' => $roadVehiclesData]); ?>'>
                                    <?php endif; ?>
                                    <?php
                                } // end if road

                                elseif ($transferMode === 'train') 
                                {
                                    // --- TRAIN SECTION (mirrors $isTrainDay logic) ---
                                    $fromCity = strtolower($section['from_city'] ?? '');
                                    $toCity   = strtolower($section['to_city'] ?? '');
                                    $trainId  = $section['train_id'] ?? '';
                                    $ticketType = $section['ticket_type'] ?? '';
                                    $trainDepart = $section['train_depart'] ?? '';
                                    $trainArrive = $section['train_arrive'] ?? '';
                                    $overnightType = $section['overnight_type'] ?? '';
                                    $route_travel_with_guide = $section['travel_with_guide'] ?? '';

                                    if (empty($fromCity) || empty($toCity) || empty($trainId) || empty($ticketType)) {
                                        continue; // skip incomplete sections
                                    }

                                    // Fetch train schedule
                                    $trainSchedule = $this->db->select('train_schedule.*, train.train_name')
                                        ->from('train_schedule')
                                        ->join('train', 'train.id = train_schedule.train_id', 'left')
                                        ->where('train_schedule.id', $trainId)
                                        ->get()
                                        ->row();

                                    if (!$trainSchedule) {
                                        continue;
                                    }

                                    // ---- 1. STATION TRANSFER VEHICLES (same as 'no' branch) ----
                                    $costs = [];
                                    $routeCosts = [];
                                    $vehicleNames = [];

                                    if (!empty($transportIds)) {
                                        // transportation_costs (train-transfer-cost)
                                        $costQuery = $this->db
                                            ->where_in('transport_id', $transportIds)
                                            ->where('type', 'train-transfer-cost')
                                            ->where('valid_from <=', $list->date)
                                            ->where('valid_to >=', $list->date)
                                            ->get('transportation_costs')
                                            ->result();
                                        foreach ($costQuery as $c) {
                                            $costs[$c->transport_id] = $c->price;
                                        }

                                        // train_transfer_routes (fallback)
                                        $routeQuery = $this->db
                                            ->where_in('transport_id', $transportIds)
                                            ->where('from_city', $fromCity)
                                            ->where('to_city', $toCity)
                                            ->where('valid_from <=', $list->date)
                                            ->where('valid_to >=', $list->date)
                                            ->where('status', 'active')
                                            ->get('train_transfer_routes')
                                            ->result();
                                        foreach ($routeQuery as $r) {
                                            $routeCosts[$r->transport_id] = $r->cost;
                                        }

                                        // vehicle names
                                        $vehicles = $this->db->where_in('id', $transportIds)->get('transportation')->result();
                                        foreach ($vehicles as $v) {
                                            $vehicleNames[$v->id] = $v->vehicle_name;
                                        }
                                    }

                                    // Saved station transfer data for this section
                                    $savedTrainTransportForSection = [];
                                    if (!empty($savedTrainTransportDataForDay)) {
                                        foreach ($savedTrainTransportDataForDay as $sv) {
                                            if (!isset($sv['section']) || $sv['section'] == $sectionIdx) {
                                                $savedTrainTransportForSection[] = $sv;
                                            }
                                        }
                                    }

                                    $totalTransferCost = 0;
                                    $trainTransportVehiclesData = [];

                                    // Start station transfer HTML
                                    ?>
                                    <div class="alert alert-dark mt-2" data-day="<?= $dayNumber ?>" data-section="<?= $sectionIdx ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                            <div class="col-md-2"><span style="color:#ef2100;"><i class="fa fa-car"></i> Station Transfer</span></div>
                                            <div class="col-md-3">Vehicle Name</div>
                                            <div class="col-md-2"><?= ($country == 'uzbekistan') ? 'One/Two Way' : 'Two Way' ?></div>
                                            <div class="col-md-2">Price</div>
                                            <div class="col-md-1">Qty.</div>
                                            <div class="col-md-2">Total</div>
                                        </div>

                                        <?php
                                        $index = 0;
                                        foreach ($transportIds as $transportId):
                                            $vehicleName = '';
                                            $price = 0;
                                            $quantity = 1;
                                            $savedVehicleFound = false;

                                            // Check saved data
                                            foreach ($savedTrainTransportForSection as $savedVehicle) {
                                                if ($savedVehicle['transport_id'] == $transportId) {
                                                    $price = (float)$savedVehicle['price'];
                                                    $quantity = (int)$savedVehicle['qty'];
                                                    $vehicleName = $savedVehicle['vehicle_name'] ?? '';
                                                    $savedVehicleFound = true;
                                                    break;
                                                }
                                            }

                                            if (!$savedVehicleFound) {
                                                if (isset($vehicleQuantities[$index]) && is_numeric($vehicleQuantities[$index])) {
                                                    $quantity = (int)$vehicleQuantities[$index];
                                                }
                                                $price = $costs[$transportId] ?? $routeCosts[$transportId] ?? 0;
                                                $vehicleName = $vehicleNames[$transportId] ?? 'Vehicle';
                                            }

                                            // Determine multiplier (One/Two Way) for Uzbekistan
                                            $multiplier = 2;
                                            $isOneWay = false;
                                            if ($country == 'uzbekistan') {
                                                if (!empty($train_arrival) && isset($fullDayPeriods[$transportId])) {
                                                    $arrivalTime = date('H:i:s', strtotime($train_arrival));
                                                    $departureTime = date('H:i:s', strtotime($train_departure));
                                                    foreach ($fullDayPeriods[$transportId] as $period) {
                                                        if (($arrivalTime >= $period['start'] && $arrivalTime <= $period['end']) ||
                                                            ($departureTime >= $period['start'] && $departureTime <= $period['end'])) {
                                                            $multiplier = 1;
                                                            $isOneWay = true;
                                                            break;
                                                        }
                                                    }
                                                }
                                            }

                                            $vehicleTotal = $price * $quantity * $multiplier;
                                            $totalTransferCost += $vehicleTotal;

                                            if ($price >= 0 && !empty(trim($vehicleName))) {
                                                // $trainTransportVehiclesData[] = [
                                                //     'transport_id' => $transportId,
                                                //     'vehicle_name' => trim($vehicleName),
                                                //     'price'        => (float)$price,
                                                //     'qty'          => (int)$quantity,
                                                //     'total'        => (float)$vehicleTotal,
                                                //     'section'      => $sectionIdx
                                                // ];
                                                $trainTransportVehiclesData[] = [
                                                    'transport_id' => $transportId,
                                                    'vehicle_name' => trim($vehicleName),
                                                    'price' => (float)$price,
                                                    'qty' => (int)$quantity,
                                                    'total' => (float)$vehicleTotal
                                                ];
                                            }
                                            ?>

                                            <div class="row train-transport-transfer-row"
                                                data-day="<?= $dayNumber ?>"
                                                data-section="<?= $sectionIdx ?>"
                                                data-transport-id="<?= $transportId ?>"
                                                data-multiplier="<?= $multiplier ?>"
                                                data-index="<?= $index ?>"
                                                style="line-height: 15px;margin-top: 2px;">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-3"><?= htmlspecialchars($vehicleName); ?>&nbsp;</div>
                                                <div class="col-md-2">X<?= $multiplier ?></div>
                                                <div class="col-md-2">
                                                    <input type="text" class="train_transport_price form-control form-control-sm" value="<?=$price; ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="train_transport_qty form-control form-control-sm" value="<?= $quantity; ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="train_transport_total form-control form-control-sm" value="<?=$vehicleTotal; ?>" readonly>
                                                </div>
                                            </div>

                                            <?php
                                            $index++;
                                        endforeach;
                                        ?>
                                    </div>

                                    <?php if (!empty($trainTransportVehiclesData)): ?>
                                        <input type="hidden"
                                            id="daywiseTrainTransportData_<?= $dayNumber ?>"
                                            class="daywise-train-transport-data"
                                            data-day="<?= $dayNumber ?>"
                                            value='<?= json_encode(['day' => (int)$dayNumber, 'type' => 'train', 'vehicles' => $trainTransportVehiclesData]); ?>'>
                                    <?php endif; ?>

                                    <?php
                                    // ---- 2. TRAIN SCHEDULE (Railway Transfer) ----
                                    // Saved train data for this section
                                    $savedTrainForSection = [];
                                    if (!empty($savedTrainDataForDay)) {
                                        foreach ($savedTrainDataForDay as $st) {
                                            if (!isset($st['section']) || $st['section'] == $sectionIdx) {
                                                $savedTrainForSection[] = $st;
                                            }
                                        }
                                    }

                                    // Determine adult/child counts (same as in 'no' branch)
                                    if ($this->input->get('guide') === 'yes') {
                                        
                                        if ($route_travel_with_guide === 'yes') {
                                            $adultCount = $this->input->get('number_of_adults') + 1;
                                        } else {
                                            $adultCount = $this->input->get('number_of_adults');
                                        }
                                    } else {
                                        $adultCount = $this->input->get('number_of_adults');
                                    }
                                    $childCount = $this->input->get('number_of_child') ?? 0;

                                    $typePriceMap = [
                                        'economy_class'  => 'economy_ticket_price',
                                        'business_class' => 'ticket_price',
                                        'first_class'    => 'first_class_ticket_price',
                                        'second_class'   => 'second_class_ticket_price',
                                        'sitting'        => 'sitting_ticket_price',
                                        'vip'            => 'vip_ticket_price',
                                        'sleeper'        => 'sleeper_class_ticket_price',
                                        'coupe'          => 'coupe_class_ticket_price',
                                        'sv'             => 'sv_class_ticket_price',
                                    ];
                                    $childTypePriceMap = [
                                        'economy_class'  => 'economy__child_ticket_price',
                                        'business_class' => 'business_child_ticket_price',
                                        'first_class'    => 'first_class_child_ticket_price',
                                        'second_class'   => 'second_class_child_ticket_price',
                                        'sitting'        => 'sitting_child_ticket_price',
                                        'vip'            => 'vip_child_ticket_price',
                                        'sleeper'        => 'sleeper_class_child_ticket_price',
                                        'coupe'          => 'coupe_class_child_ticket_price',
                                        'sv'             => 'sv_class_child_ticket_price',
                                    ];

                                    $priceColumn = $typePriceMap[$ticketType] ?? null;
                                    $childPriceColumn = $childTypePriceMap[$ticketType] ?? null;

                                    $savedAdult = null;
                                    $savedChild = null;
                                    foreach ($savedTrainForSection as $st) {
                                        if (isset($st['train_id']) && $st['train_id'] == $trainId) {
                                            $passType = $st['passenger_type'] ?? 'adult';
                                            if ($passType === 'adult') {
                                                $savedAdult = $st;
                                            } elseif ($passType === 'child') {
                                                $savedChild = $st;
                                            }
                                        }
                                    }

                                    $trainGrandTotal = 0;
                                    $trainVehiclesData = [];

                                    // Adult processing
                                    if ($savedAdult) {
                                        $trainPrice = (float)($savedAdult['price'] ?? 0);
                                        $adultQty   = (int)($savedAdult['qty'] ?? $adultCount);
                                    } else {
                                        $trainPrice = $priceColumn ? ($trainSchedule->$priceColumn ?? 0) : 0;
                                        $adultQty   = $adultCount;
                                    }
                                    $trainTotal = $trainPrice * $adultQty;
                                    $trainGrandTotal += $trainTotal;

                                    $trainVehiclesData[] = [
                                        'train_id'          => $trainId,
                                        'train_name'        => $trainSchedule->train_name ?? '',
                                        'ticket_type'       => $ticketType,
                                        'ticket_type_label' => ucwords(str_replace('_', ' ', $ticketType)),
                                        'passenger_type'    => 'adult',
                                        'price'             => (float)$trainPrice,
                                        'qty'               => (int)$adultQty,
                                        'total'             => (float)$trainTotal,
                                        'section'           => $sectionIdx
                                    ];

                                    // Start train schedule HTML
                                    ?>
                                    <div class="alert alert-dark mt-2 outside-section train-section"
                                        data-day="<?= $dayNumber ?>"
                                        data-section="<?= $sectionIdx ?>"
                                        style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">

                                        <div class="row" style="line-height:10px;margin-top:2px;font-weight:600;margin-bottom:2px;text-align:left !important;">
                                            <div class="col-md-12">
                                                <span style="color:#0d6efd;"><i class="fa fa-train"></i> Railway Tickets</span>
                                                <span style="color:#ef2100;;">(<?= ucfirst($fromCity) ?> → <?= ucfirst($toCity) ?>)</small>
                                            </div>
                                        </div>

                                        <div class="row train-row"
                                            data-day="<?= $dayNumber ?>"
                                            data-section="<?= $sectionIdx ?>"
                                            data-train-id="<?= $trainId ?>"
                                            data-train-type="<?= $ticketType ?>"
                                            data-passenger-type="adult"
                                            data-train-total="<?= $trainTotal ?>">
                                            <div class="col-md-3"></div>
                                            <div class="col-md-3">
                                                <strong><b>Train Name</b></strong><br>
                                                <?= $trainSchedule->train_name ?><br>
                                                <small><?= ucwords(str_replace('_',' ', $ticketType)) ?></small>
                                            </div>
                                            <div class="col-md-2">
                                                <strong><b>Adult Price</b></strong>
                                                <input type="text"
                                                    class="form-control form-control-sm train-price"
                                                    value="<?=$trainPrice; ?>"
                                                    data-original-price="<?= $trainPrice ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <strong><b>Adult Qty</b></strong>
                                                <input type="text"
                                                    class="form-control form-control-sm train-qty"
                                                    value="<?= $adultQty; ?>" 
                                                    readonly>
                                            </div>
                                            <div class="col-md-2">
                                                <strong><b>Adult Total</b></strong>
                                                <input type="text" class="form-control form-control-sm train-total" value="<?=$trainTotal;?>" readonly>
                                            </div>
                                        </div>

                                        <?php if ($childCount > 0): ?>
                                            <?php
                                            // Child processing – full age‑based logic from 'no' branch
                                            $childRows = [];

                                            if ($savedChild) {
                                                $childRows[] = [
                                                    'label' => $savedChild['ticket_type_label'] ?? 'Child',
                                                    'price' => (float)($savedChild['price'] ?? 0),
                                                    'qty'   => (int)($savedChild['qty'] ?? 0),
                                                    'total' => (float)($savedChild['total'] ?? 0)
                                                ];
                                            } else {
                                                $ticketTypeClean = str_replace(['_class'], '', $ticketType);
                                                $flagColumn = $ticketTypeClean . '_child_age';
                                                $useAgeBased = isset($trainSchedule->$flagColumn) && strtolower($trainSchedule->$flagColumn) == 'yes';

                                                if ($useAgeBased) {
                                                    $inputAges = $this->input->get('child_ages');
                                                    if (!empty($inputAges)) {
                                                        if (is_array($inputAges)) {
                                                            $ages = array_map('intval', $inputAges);
                                                        } else {
                                                            $ages = array_map('intval', explode(',', $inputAges));
                                                        }
                                                    } else {
                                                        $ages = [];
                                                    }

                                                    $agePriceRecords = $this->db
                                                        ->select('id, age_from, age_to, price')
                                                        ->from('train_child_age_price')
                                                        ->where('train_schedule_id', $trainId)
                                                        ->where('class_type', $ticketTypeClean)
                                                        ->where('status', 'active')
                                                        ->get()
                                                        ->result();

                                                    $groups = [];
                                                    for ($d = 0; $d < $childCount; $d++) {
                                                        $childAge = $ages[$d % count($ages)];
                                                        $matchedRecord = null;
                                                        foreach ($agePriceRecords as $record) {
                                                            if ($childAge >= $record->age_from && $childAge <= $record->age_to) {
                                                                $matchedRecord = $record;
                                                                break;
                                                            }
                                                        }
                                                        if ($matchedRecord) {
                                                            $groupKey = $matchedRecord->id;
                                                            if (!isset($groups[$groupKey])) {
                                                                $groups[$groupKey] = [
                                                                    'price' => (float)$matchedRecord->price,
                                                                    'label' => $matchedRecord->age_from . '-' . $matchedRecord->age_to,
                                                                    'qty'   => 0,
                                                                    'total' => 0
                                                                ];
                                                            }
                                                            $groups[$groupKey]['qty']++;
                                                            $groups[$groupKey]['total'] += $matchedRecord->price;
                                                        } else {
                                                            $groupKey = 'no_range';
                                                            if (!isset($groups[$groupKey])) {
                                                                $groups[$groupKey] = [
                                                                    'price' => 0,
                                                                    'label' => 'Other (no price)',
                                                                    'qty'   => 0,
                                                                    'total' => 0
                                                                ];
                                                            }
                                                            $groups[$groupKey]['qty']++;
                                                        }
                                                    }
                                                    foreach ($groups as $group) {
                                                        $childRows[] = [
                                                            'label' => 'Child (' . $group['label'] . ')',
                                                            'price' => $group['price'],
                                                            'qty'   => $group['qty'],
                                                            'total' => $group['total']
                                                        ];
                                                    }
                                                } else {
                                                    // Fixed child price
                                                    $fixedPrice = $childPriceColumn ? ($trainSchedule->$childPriceColumn ?? 0) : 0;
                                                    $childRows[] = [
                                                        'label' => 'Child',
                                                        'price' => (float)$fixedPrice,
                                                        'qty'   => (int)$childCount,
                                                        'total' => (float)$fixedPrice * $childCount
                                                    ];
                                                }
                                            }

                                            if (!empty($childRows)) {
                                                ?>
                                                <div class="row">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-3"><strong><b>Age Range</b></strong></div>
                                                    <div class="col-md-2"><strong><b>Price</b></strong></div>
                                                    <div class="col-md-2"><strong><b>Qty</b></strong></div>
                                                    <div class="col-md-2"><strong><b>Total</b></strong></div>
                                                </div>
                                                <?php
                                            }

                                            foreach ($childRows as $row) {
                                                $trainGrandTotal += $row['total'];
                                                $trainVehiclesData[] = [
                                                    'train_id'          => $trainId,
                                                    'train_name'        => $trainSchedule->train_name ?? '',
                                                    'ticket_type'       => $ticketType,
                                                    'ticket_type_label' => $row['label'],
                                                    'passenger_type'    => 'child',
                                                    'price'             => $row['price'],
                                                    'qty'               => $row['qty'],
                                                    'total'             => $row['total'],
                                                    'section'           => $sectionIdx
                                                ];
                                                ?>
                                                <div class="row train-row mt-2"
                                                    data-day="<?= $dayNumber ?>"
                                                    data-section="<?= $sectionIdx ?>"
                                                    data-train-id="<?= $trainId ?>"
                                                    data-train-name="<?= htmlspecialchars($trainSchedule->train_name) ?>"
                                                    data-train-type="<?= $ticketType ?>"
                                                    data-passenger-type="child"
                                                    data-label="<?= htmlspecialchars($row['label']) ?>"
                                                    data-train-total="<?= $row['total'] ?>">
                                                    <div class="col-md-3"></div>
                                                    <div class="col-md-3"><?= htmlspecialchars($row['label']) ?></div>
                                                    <div class="col-md-2">
                                                        <input type="text"
                                                            class="form-control form-control-sm train-child-price"
                                                            value="<?=$row['price']; ?>"
                                                            data-original-price="<?= $row['price'] ?>">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text"
                                                            class="form-control form-control-sm train-child-qty"
                                                            value="<?= $row['qty'] ?>" 
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text"
                                                            class="form-control form-control-sm train-child-total"
                                                            value="<?=$row['total']; ?>" 
                                                            readonly>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($trainVehiclesData)): ?>
                                        <input type="hidden"
                                            id="daywiseTrainData_<?= $dayNumber ?>_section_<?= $sectionIdx ?>"
                                            class="daywise-train-data"
                                            data-day="<?= $dayNumber ?>"
                                            data-section="<?= $sectionIdx ?>"
                                            value='<?= json_encode(['day' => (int)$dayNumber, 'section' => $sectionIdx, 'type' => 'train', 'trains' => $trainVehiclesData]); ?>'>
                                    <?php endif; ?>

                                    <?php
                                } // end if train
                            } // end foreach section
                        } // end if !empty sections
                    } 
                    elseif($route_change =='no')
                    {
                        if ($isRoadDay): ?>
                            <?php if ($country == 'kazakhstan'): ?>
                                <?php if ($isChargeDay): ?>
                            <div class="alert alert-dark mt-2 outside-section" data-day="<?= $key ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:2px;">
                                    <div class="col-md-3"><span style="color:#ef2100;"><i class="fa fa-car"></i> Overnight <?= ucfirst($day_city) ?></span></div>
                                    <div class="col-md-3">Vehicle Name</div>
                                    <div class="col-md-2">Price</div>
                                    <div class="col-md-2">Qty</div>
                                    <div class="col-md-2">Total</div>
                                </div>
                                <?php if ($this->input->get('chk_vehicle') != ''):
                                    $transport_ids = $this->input->get('chk_vehicle') ?? [];
                                    $qntyArr = $this->input->get('vehicle_quantity') ?? [];
                                    $day_travel_total = 0;

                                    if (!empty($transport_ids)):
                                        foreach ($transport_ids as $idx => $t_id):
                                            $qty = 1;
                                            $travel_price = $toll_price = $total = 0;
                                            $vehicle_name = '';

                                            $stay_city = "Overnight Stay " . ucfirst($day_city);
                                            $where = "outsidecity_transportation_costs.transport_id = " . $t_id . " 
                                                AND location_masters.location = '" . $stay_city . "'";
                                            $select = 'outsidecity_transportation_costs.*, transportation.vehicle_name as vehicle';
                                            $join = [
                                                ['type' => 'LEFT', 'join_table' => 'transportation', 'condition' => 'transportation.id = outsidecity_transportation_costs.transport_id'],
                                                ['type' => 'LEFT', 'join_table' => 'location_masters', 'condition' => 'location_masters.id = outsidecity_transportation_costs.location_ids'],
                                            ];
                                            $dbData = $this->common_model->get_data('outsidecity_transportation_costs', '', '', $select, $where, '', $count = false, $join);

                                            $db_vehicle_name = '';
                                            $db_price = $db_toll = 0;
                                            if (!empty($dbData)):
                                                $d = $dbData[0];
                                                $db_vehicle_name = ucfirst($d->vehicle ?? '');
                                                $db_price = (float) $d->price;
                                                $db_toll = (float) $d->toll_price;
                                            endif;

                                            $savedRow = null;
                                            foreach ($saved_overnight_cost as $s):
                                                if ($s['day'] == $key && isset($s['vehicle_name']) && strtolower($s['vehicle_name']) == strtolower($db_vehicle_name)):
                                                    $savedRow = $s;
                                                    break;
                                                endif;
                                            endforeach;

                                            if ($savedRow):
                                                $vehicle_name = $savedRow['vehicle_name'];
                                                $qty = (int) $savedRow['qty'];
                                                $travel_price = (float) $savedRow['travel'];
                                                $toll_price = (float) $savedRow['toll'];
                                                $total = (float) $savedRow['total'];
                                            else:
                                                $vehicle_name = $db_vehicle_name;
                                                $qty = (int) ($qntyArr[$idx] ?? 1);
                                                $travel_price = $db_price;
                                                $toll_price = $db_toll;
                                                $total = $travel_price * $qty;
                                            endif;
                                            ?>
                                            <div class="row travel-row" data-day="<?= $key ?>" data-vehicle="<?= ucfirst($vehicle_name) ?>">
                                                <div class="col-md-3"></div>
                                                <div class="col-md-3">
                                                    <?= ucfirst($d->vehicle) ?><br>
                                                    Toll: <input type="text" value="<?= $toll_price ?>" class="toll-price">
                                                </div>
                                                <div class="col-md-2"><input type="text" value="<?= $travel_price ?>" class="travel-price"></div>
                                                <div class="col-md-2"><input type="text" value="<?= $qty ?>" class="travel-qty"></div>
                                                <div class="col-md-2"><input type="text" value="<?= $total ?>" class="travel-total" readonly></div>
                                            </div>
                                            <?php
                                            $day_travel_total += $total;
                                            $overnight_toll_price += $toll_price;
                                        endforeach;
                                    endif;
                                endif; ?>
                            </div>
                            <input type="hidden" class="travel-grand" name="hdn_travel_city_cost_<?= $key ?>" id="hdn_travel_city_cost_<?= $key ?>" value="<?= $day_travel_total ?>"/>
                        <?php endif; ?>
                            <?php else: ?>
                                <?php
                                
                                // Determine if this is the first road day in this city (for toll visibility)
                                $dayCity = strtolower($arrival_cities[$key] ?? '');
                                $prevDayCity = strtolower($arrival_cities[$key - 1] ?? '');
                                $isFirstRoadDayInCity = ($dayCity !== $prevDayCity) || ($key > 0 && (!isset($transferMap[$key-1]) || $transferMap[$key-1]['transfer_mode'] !== 'road'));

                                $transportIds = [];
                                $totalTransferCost = 0;
                                $roadVehiclesData = [];

                                // CHECK SAVED ROAD DATA FIRST
                                $savedRoadData = [];
                                foreach ($saved_daywise_road as $saved) {
                                    if (isset($saved['day']) && $saved['day'] == ($key + 1) && isset($saved['vehicles'])) {
                                        $savedRoadData = $saved['vehicles'];
                                        break;
                                    }
                                }

                                if (!empty($transportation_cost)) {
                                    foreach ($transportation_cost as $row) {
                                        $transportIds[] = $row->transport_id;
                                    }
                                }

                                // Get vehicle quantities from input
                                $vehicleQuantities = $this->input->get('vehicle_quantity');

                                if (!empty($transportIds)):
                                    // Prepare arrays for costs from transportation_costs table
                                    $baseCosts = [];      // type = 'transfer-cost'
                                    $tollCosts = [];      // type = 'transfer-cost-toll'
                                    $parkingCosts = [];   // type = 'transfer-cost-parking'

                                    $costQuery = $this->db
                                        ->where_in('transport_id', $transportIds)
                                        ->where('valid_from <=', $list->date)
                                        ->where('valid_to >=', $list->date)
                                        ->get('transportation_costs')
                                        ->result();

                                    foreach ($costQuery as $c) {
                                        switch ($c->type) {
                                            case 'transfer-cost':
                                                $baseCosts[$c->transport_id] = $c->price;
                                                break;
                                            case 'transfer-cost-toll':
                                                $tollCosts[$c->transport_id] = $c->price;
                                                break;
                                            case 'transfer-cost-parking':
                                                $parkingCosts[$c->transport_id] = $c->price;
                                                break;
                                        }
                                    }

                                    $routeData = [];
                                    $getfrom_City = strtolower($prev_day_city == strtolower($day_city) ? $this->input->get('arrival_city') : $prev_day_city);
                                    
                                    $routeQuery = $this->db
                                        ->where_in('transport_id', $transportIds)
                                        ->where('from_city', strtolower($getfrom_City))
                                        ->where('to_city', strtolower($day_city))
                                        ->where('valid_from <=', $list->date)
                                        ->where('valid_to >=', $list->date)
                                        ->where('status', 'active')
                                        ->get('transfer_routes')
                                        ->result();
                                    foreach ($routeQuery as $r) {
                                        $routeData[$r->transport_id] = [
                                            'cost' => $r->cost,
                                            'toll' => isset($r->toll) ? $r->toll : 0,
                                            'parking' => isset($r->parking) ? $r->parking : 0
                                        ];
                                    }

                                    // Fetch vehicle names
                                    $vehicleNames = [];
                                    $vehicles = $this->db
                                        ->where_in('id', $transportIds)
                                        ->get('transportation')
                                        ->result();
                                    foreach ($vehicles as $v) {
                                        $vehicleNames[$v->id] = $v->vehicle_name;
                                    }
                                    ?>

                                    <div class="alert alert-dark mt-2" data-day="<?= $key+1 ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                            <div class="col-md-3"><span style="color:#ef2100;"><i class="fa fa-car"></i> <?= ucfirst(str_replace('_', ' ', $overnight_type) ?: 'Overnight') ?> <?= ucfirst($day_city); ?><?= $showData ? '' : ' + Full Day Tour' ?></span></div>
                                            <div class="col-md-3">Vehicle Name</div>
                                            <div class="col-md-2">Price</div>
                                            <div class="col-md-1">Parking</div>
                                            <div class="col-md-1">Qty.</div>
                                            <div class="col-md-2">Total</div>
                                        </div>

                                        <?php
                                        $index = 0;
                                        foreach ($transportIds as $transportId):
                                            $vehicleName = '';
                                            $price = 0;
                                            $toll = 0;
                                            $parking = 0;
                                            $quantity = 1;
                                            $savedVehicleFound = false;

                                            // Check saved data first (overrides all DB values)
                                            foreach ($savedRoadData as $savedVehicle) {
                                                if (isset($savedVehicle['transport_id']) && $savedVehicle['transport_id'] == $transportId) {
                                                    $price = (float)$savedVehicle['price'];
                                                    $toll = isset($savedVehicle['toll']) ? (float)$savedVehicle['toll'] : 0;
                                                    $parking = isset($savedVehicle['parking']) ? (float)$savedVehicle['parking'] : 0;
                                                    $quantity = (int)$savedVehicle['qty'];
                                                    $vehicleName = $savedVehicle['vehicle_name'] ?? '';
                                                    $savedVehicleFound = true;
                                                    break;
                                                }
                                            }

                                            // If not saved, get from DB
                                            if (!$savedVehicleFound) {
                                                // Quantity from input
                                                if (isset($vehicleQuantities[$index]) && is_numeric($vehicleQuantities[$index])) {
                                                    $quantity = (int)$vehicleQuantities[$index];
                                                }

                                                // Base price: from transportation_costs (transfer-cost) or transfer_routes cost
                                                $price = isset($baseCosts[$transportId]) ? (float)$baseCosts[$transportId] : (isset($routeData[$transportId]['cost']) ? (float)$routeData[$transportId]['cost'] : 0);

                                                // Toll: from transportation_costs (transfer-cost-toll) or transfer_routes toll
                                                $toll = isset($tollCosts[$transportId]) ? (float)$tollCosts[$transportId] : (isset($routeData[$transportId]['toll']) ? (float)$routeData[$transportId]['toll'] : 0);

                                                // Parking: from transportation_costs (transfer-cost-parking) or transfer_routes parking
                                                $parking = isset($parkingCosts[$transportId]) ? (float)$parkingCosts[$transportId] : (isset($routeData[$transportId]['parking']) ? (float)$routeData[$transportId]['parking'] : 0);

                                                // Vehicle name from transportation table
                                                $vehicleName = $vehicleNames[$transportId] ?? 'Vehicle';
                                            }

                                            // --- TOLL HANDLING FOR CONSECUTIVE DAYS ---
                                            // If this is NOT the first road day in this city, force toll to zero
                                            if (!$isFirstRoadDayInCity) {
                                                $toll = 0;
                                            }

                                            // Calculate total: (price + parking) * quantity (toll excluded)
                                            $vehicleTotal = ($price + $parking) * $quantity;
                                            $totalTransferCost += $vehicleTotal;

                                            // Add to data array (include toll, even if zero, for consistency)
                                            if ($price >= 0 && !empty(trim($vehicleName))) {
                                                $roadVehiclesData[] = [
                                                    'transport_id' => $transportId,
                                                    'vehicle_name' => trim($vehicleName),
                                                    'price' => (float)$price,
                                                    'toll' => (float)$toll,
                                                    'parking' => (float)$parking,
                                                    'qty' => (int)$quantity,
                                                    'total' => (float)$vehicleTotal
                                                ];
                                            }
                                            ?>

                                            <!-- Display the vehicle row -->
                                            <div class="row road-transfer-row"
                                                data-day="<?= $key + 1; ?>"
                                                data-transport-id="<?= $transportId; ?>"
                                                data-index="<?= $index; ?>"
                                                style="line-height: 15px;margin-top: 2px;">
                                                <div class="col-md-3"></div>
                                                <div class="col-md-3">
                                                    <?= htmlspecialchars($vehicleName); ?>&nbsp;
                                                    <?php if ($isFirstRoadDayInCity): ?>
                                                        <br><strong>Toll</strong>
                                                        <input type="text" class="road_toll form-control form-control-sm" value="<?= $toll ?>">
                                                        <input type="hidden" class="road_toll_perunit" value="<?= $toll ?>">
                                                    <?php else: ?>
                                                        <!-- Hidden toll input for consecutive days -->
                                                        <input type="hidden" class="road_toll" value="0">
                                                        <input type="hidden" class="road_toll_perunit" value="0">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="road_price form-control form-control-sm" value="<?= $price ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="road_parking form-control form-control-sm" value="<?= $parking ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="road_qty form-control form-control-sm" value="<?= $quantity; ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="road_total form-control form-control-sm" value="<?= $vehicleTotal ?>" readonly>
                                                </div>
                                            </div>

                                            <?php $index++; endforeach; ?>
                                    </div>

                                    <?php if (!empty($roadVehiclesData)): ?>
                                        <input type="hidden"
                                            id="daywiseRoadData_<?= $key + 1; ?>"
                                            class="daywise-road-data"
                                            data-day="<?= $key + 1; ?>"
                                            value='<?= json_encode(['day' => (int)$key + 1, 'type' => 'road', 'vehicles' => $roadVehiclesData]); ?>'>
                                    <?php endif; ?>
                                <?php endif;?>
                            <?php endif; ?>

                        <?php elseif ($isTrainDay): ?>
                            <?php                          
                                $transportIds = [];
                                $totalTransferCost = 0;
                                $trainTransportVehiclesData = [];

                                // CHECK SAVED TRAIN DATA FIRST
                                $savedTrainTransportData = [];
                                foreach ($saved_daywise_train_transport as $saved) {
                                    if (isset($saved['day']) && $saved['day'] == ($key + 1) && isset($saved['vehicles'])) {
                                        $savedTrainTransportData = $saved['vehicles'];
                                        break;
                                    }
                                }

                                if (!empty($transportation_cost)) {
                                    foreach ($transportation_cost as $row) {
                                        $transportIds[] = $row->transport_id;
                                    }
                                }

                                // Get vehicle quantities from input
                                $vehicleQuantities = $this->input->get('vehicle_quantity');

                                if (!empty($transportIds)): 
                                    // Pre-fetch all possible costs for these transport IDs to avoid per-row queries
                                    $transportIdsStr = implode(',', $transportIds);
                                    
                                    // Fetch full‑day periods for these transport IDs
                                    $fullDayPeriods = [];
                                    $fullDayQuery = $this->db
                                        ->where_in('transport_id', $transportIds)
                                        ->where('type', 'full-day')
                                        ->where('valid_from <=', $list->date)
                                        ->where('valid_to >=', $list->date)
                                        ->get('transportation_costs')
                                        ->result();
                                    foreach ($fullDayQuery as $fd) {
                                        $fullDayPeriods[$fd->transport_id][] = [
                                            'start' => $fd->start_time,
                                            'end'   => $fd->end_time
                                        ];
                                    }
                                    
                                    // Fetch from transportation_costs table
                                    $costs = [];
                                    $costQuery = $this->db
                                        ->where_in('transport_id', $transportIds)
                                        ->where('type', 'train-transfer-cost')
                                        ->where('valid_from <=', $list->date)
                                        ->where('valid_to >=', $list->date)
                                        ->get('transportation_costs')
                                        ->result();
                                    foreach ($costQuery as $c) {
                                        $costs[$c->transport_id] = $c->price;
                                    }
                                    
                                    $getFrom_City = strtolower($prev_day_city == strtolower($day_city) ? $this->input->get('arrival_city') : $prev_day_city);

                                    // Fetch from train_transfer_routes table (fallback)
                                    $routeCosts = [];
                                    $routeQuery = $this->db
                                        ->where_in('transport_id', $transportIds)
                                        ->where('from_city', strtolower($getFrom_City))
                                        ->where('to_city', strtolower($day_city))
                                        ->where('valid_from <=', $list->date)
                                        ->where('valid_to >=', $list->date)
                                        ->where('status', 'active')
                                        ->get('train_transfer_routes')
                                        ->result();
                                    foreach ($routeQuery as $r) {
                                        $routeCosts[$r->transport_id] = $r->cost;
                                    }
                                    
                                    // Fetch vehicle names for all transport IDs (if not already in saved data)
                                    $vehicleNames = [];
                                    $vehicles = $this->db
                                        ->where_in('id', $transportIds)
                                        ->get('transportation')
                                        ->result();
                                    foreach ($vehicles as $v) {
                                        $vehicleNames[$v->id] = $v->vehicle_name;
                                    }
                                    ?>
                                    
                                    <div class="alert alert-dark mt-2" data-day="2" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                            <div class="col-md-2"><span style="color:#ef2100;"><i class="fa fa-car"></i> Station Transfer</span></div>
                                            <div class="col-md-3">Vehicle Name</div>
                                            <div class="col-md-2">One/Two Way</div>
                                            <div class="col-md-2">Price</div>
                                            <div class="col-md-1">Qty.</div>
                                            <div class="col-md-2">Total</div>
                                        </div>
                                        
                                        <?php
                                        $index = 0;
                                        foreach ($transportIds as $transportId) {
                                            $vehicleName = '';
                                            $price = 0;
                                            $quantity = 1;
                                            $savedVehicleFound = false;
                                            
                                            // Check saved data first
                                            foreach ($savedTrainTransportData as $savedVehicle) {
                                                if (isset($savedVehicle['transport_id']) && $savedVehicle['transport_id'] == $transportId) {
                                                    $price = (float)$savedVehicle['price'];
                                                    $quantity = (int)$savedVehicle['qty'];
                                                    $vehicleName = $savedVehicle['vehicle_name'] ?? '';
                                                    $savedVehicleFound = true;
                                                    break;
                                                }
                                            }
                                            
                                            // If not saved, get from pre-fetched data
                                            if (!$savedVehicleFound) {
                                                // Quantity from input
                                                if (isset($vehicleQuantities[$index]) && is_numeric($vehicleQuantities[$index])) {
                                                    $quantity = (int)$vehicleQuantities[$index];
                                                }
                                                
                                                // Price from transportation_costs
                                                if (isset($costs[$transportId])) {
                                                    $price = $costs[$transportId];
                                                }
                                                // Fallback to train_transfer_routes
                                                elseif (isset($routeCosts[$transportId])) {
                                                    $price = $routeCosts[$transportId];
                                                }
                                                
                                                // Vehicle name from transportation table
                                                $vehicleName = $vehicleNames[$transportId] ?? 'Vehicle';
                                            }
                                            
                                            $multiplier = 2;
                                            $isOneWay = false;
                                            if($country == 'uzbekistan'){
                                                if (!empty($train_arrival) && isset($fullDayPeriods[$transportId])) {
                                                    $arrivalTime = date('H:i:s', strtotime($train_arrival));
                                                    $departureTime = date('H:i:s', strtotime($train_departure));
                                                    foreach ($fullDayPeriods[$transportId] as $period) {
                                                        if (($arrivalTime >= $period['start'] && $arrivalTime <= $period['end']) || ($departureTime >= $period['start'] && $departureTime <= $period['end'])) {
                                                            $multiplier = 1;
                                                            $isOneWay = true;
                                                            break;
                                                        }
                                                    }
                                                }
                                            }
                                            
                                            // Calculate total for this vehicle
                                            $vehicleTotal = $price * $quantity * $multiplier;
                                            $totalTransferCost += $vehicleTotal;
                                            
                                            // Add to data array ONLY if price > 0 and name not empty
                                            if ($price >= 0 && !empty(trim($vehicleName))) {
                                                $trainTransportVehiclesData[] = [
                                                    'transport_id' => $transportId,
                                                    'vehicle_name' => trim($vehicleName),
                                                    'price' => (float)$price,
                                                    'qty' => (int)$quantity,
                                                    'total' => (float)$vehicleTotal
                                                ];
                                            }
                                            ?>
                                            
                                            <!-- Display the vehicle row (always show, even if invalid for hidden data) -->
                                            <div class="row train-transport-transfer-row" 
                                                data-day="<?php echo $key + 1; ?>" 
                                                data-transport-id="<?php echo $transportId; ?>"                        
                                                data-multiplier="<?php echo $multiplier; ?>"
                                                data-index="<?php echo $index; ?>" 
                                                style="line-height: 15px;margin-top: 2px;">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-3"><?php echo htmlspecialchars($vehicleName); ?>&nbsp;</div>
                                                <div class="col-md-2">X<?php echo $multiplier; ?></div>
                                                <div class="col-md-2">
                                                    <input type="text" class="train_transport_price form-control form-control-sm" value="<?php echo $price ?>">
                                                </div>
                                                <div class="col-md-1">
                                                    <input type="text" class="train_transport_qty form-control form-control-sm" value="<?php echo $quantity; ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" class="train_transport_total form-control form-control-sm" value="<?php echo $vehicleTotal ?>" readonly>
                                                </div>
                                            </div>
                                            
                                            <?php 
                                            $index++;
                                        }
                                        ?>
                                    </div>
                                    
                                    <?php if (!empty($trainTransportVehiclesData)): ?>
                                        <input type="hidden" 
                                            id="daywiseTrainTransportData_<?php echo $key + 1; ?>" 
                                            class="daywise-train-transport-data" 
                                            data-day="<?php echo $key + 1; ?>"
                                            value='<?php echo json_encode(['day' => (int)$key + 1, 'type' => 'train', 'vehicles' => $trainTransportVehiclesData]); ?>'>
                                    <?php endif; ?>
                                <?php endif; ?>
                            
                            <?php if ($isTrainDay && $trainSchedule): ?>
                                <?php 
                                    if($this->input->get('guide') === 'yes'){
                                        if($travel_with_guide === 'yes'){
                                            $adultCount = $this->input->get('number_of_adults') + 1 ?? 1;
                                        }else{
                                            $adultCount = $this->input->get('number_of_adults') ?? 1;
                                        }
                                    }else{
                                        $adultCount = $this->input->get('number_of_adults') ?? 1;
                                    }
                                    $childCount = $this->input->get('number_of_child') ?? 0;
                                    
                                    $savedTrainData = [];
                                    $useSavedData = true;

                                    foreach ($saved_daywise_train as $saved) {
                                        if (isset($saved['day']) && $saved['day'] == ($key + 1) && isset($saved['trains'])) {

                                            $savedTrainData = $saved['trains'];

                                            // --- Extract saved values ---
                                            $savedTrainId = null;
                                            $savedTicketType = null;
                                            $savedAdultQty = 0;
                                            $savedChildQty = 0;

                                            foreach ($savedTrainData as $train) {
                                                if (!$savedTrainId) {
                                                    $savedTrainId = $train['train_id'] ?? null;
                                                    $savedTicketType = $train['ticket_type'] ?? null;
                                                }

                                                if (($train['passenger_type'] ?? '') === 'adult') {
                                                    $savedAdultQty += (int)$train['qty'];
                                                }

                                                if (($train['passenger_type'] ?? '') === 'child') {
                                                    $savedChildQty += (int)$train['qty'];
                                                }
                                            }

                                            if (
                                                (string)$savedTrainId !== (string)$trainId ||
                                                (string)$savedTicketType !== (string)$ticketType ||
                                                (int)$savedAdultQty !== (int)$adultCount ||
                                                (int)$savedChildQty !== (int)$childCount
                                            ) {
                                                $useSavedData = false;
                                            }

                                            break;
                                        }
                                    }

                                    // Force recalculation if mismatch
                                    if (!$useSavedData) {
                                        $savedTrainData = [];
                                    }
                                    

                                    $trainGrandTotal = 0;
                                    $trainVehiclesData = [];

                                    if ($isTrainDay && $trainSchedule):
                                        $typePriceMap = [
                                            'economy_class'  => 'economy_ticket_price',
                                            'business_class' => 'ticket_price',
                                            'first_class'    => 'first_class_ticket_price',
                                            'second_class'   => 'second_class_ticket_price',
                                            'sitting'        => 'sitting_ticket_price',
                                            'vip'            => 'vip_ticket_price',
                                            'sleeper'        => 'sleeper_class_ticket_price',
                                            'coupe'          => 'coupe_class_ticket_price',
                                            'sv'             => 'sv_class_ticket_price',
                                        ];

                                        $childTypePriceMap = [
                                            'economy_class'  => 'economy__child_ticket_price',
                                            'business_class' => 'business_child_ticket_price',
                                            'first_class'    => 'first_class_child_ticket_price',
                                            'second_class'   => 'second_class_child_ticket_price',
                                            'sitting'        => 'sitting_child_ticket_price',
                                            'vip'            => 'vip_child_ticket_price',
                                            'sleeper'        => 'sleeper_class_child_ticket_price',
                                            'coupe'          => 'coupe_class_child_ticket_price',
                                            'sv'             => 'sv_class_child_ticket_price',
                                        ];

                                        $priceColumn = $typePriceMap[$ticketType] ?? null;
                                        $childPriceColumn = $childTypePriceMap[$ticketType] ?? null;

                                        // Get adult and child counts from input
                                        // $adultCount = $this->input->get('number_of_adults') ?? 1;
                                        // $childCount = $this->input->get('number_of_child') ?? 0;

                                        // --- Locate saved entries for this train (adult and child) ---
                                        $savedAdult = null;
                                        $savedChild = null;
                                        foreach ($savedTrainData as $savedTrain) {
                                            if (isset($savedTrain['train_id']) && $savedTrain['train_id'] == $trainId) {
                                                // Determine passenger type (default to 'adult' for backward compatibility)
                                                $passType = $savedTrain['passenger_type'] ?? 'adult';
                                                if ($passType === 'adult') {
                                                    $savedAdult = $savedTrain;
                                                } elseif ($passType === 'child') {
                                                    $savedChild = $savedTrain;
                                                }
                                            }
                                        }

                                        // --- ADULT PROCESSING ---
                                        if ($savedAdult) {
                                            $trainPrice = (float)($savedAdult['price'] ?? 0);
                                            $adultQty   = (int)($savedAdult['qty'] ?? $adultCount);
                                        } else {
                                            $trainPrice = $priceColumn ? ($trainSchedule->$priceColumn ?? 0) : 0;
                                            $adultQty   = $adultCount;
                                        }
                                        $trainTotal = $trainPrice * $adultQty;
                                        $trainGrandTotal += $trainTotal;

                                        // Prepare adult train data for JSON
                                        $trainVehiclesData[] = [
                                            'train_id'          => $trainId,
                                            'train_name'        => $trainSchedule->train_name ?? '',
                                            'ticket_type'       => $ticketType,
                                            'ticket_type_label' => ucwords(str_replace('_', ' ', $ticketType)),
                                            'passenger_type'    => 'adult',
                                            'price'             => (float)$trainPrice,
                                            'qty'               => (int)$adultQty,
                                            'total'             => (float)$trainTotal
                                        ];
                                        ?>

                                        <!-- Adult row -->
                                        <div class="alert alert-dark mt-2 outside-section train-section"
                                            data-day="<?= $key + 1 ?>"
                                            style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">

                                            <div class="row" style="line-height:10px;margin-top:2px;font-weight:600;margin-bottom:2px;">
                                                <div class="col-md-3">
                                                    <span style="color:#0d6efd;"><i class="fa fa-train"></i> Railway Tickets</span>
                                                </div>
                                            </div>

                                        

                                                <div class="row train-row"
                                                    data-day="<?= $key + 1 ?>"
                                                    data-train-id="<?= $trainId ?>"
                                                    data-train-type="<?= $ticketType ?>"
                                                    data-passenger-type="adult"
                                                    data-train-total="<?= $trainTotal ?>">

                                                    <div class="col-md-3"></div>

                                                    <div class="col-md-3">
                                                        <strong><b>Train Name</b></strong><br>
                                                        <?= $trainSchedule->train_name ?><br>
                                                        <small><?= ucwords(str_replace('_',' ', $ticketType)) ?></small>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <strong><b>Adult Price</b></strong>
                                                        <input type="text"
                                                            class="form-control form-control-sm train-price"
                                                            value="<?= $trainPrice ?>"
                                                            data-original-price="<?= $trainPrice ?>">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <strong><b>Adult Qty</b></strong>
                                                        <input type="text"
                                                            class="form-control form-control-sm train-qty"
                                                            value="<?= $adultQty ?>" 
                                                            readonly>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <strong><b>Adult Total</b></strong>
                                                        <input type="text"
                                                            class="form-control form-control-sm train-total"
                                                            value="<?= $trainTotal ?>" 
                                                            readonly>
                                                    </div>
                                                </div>

                                            <?php if ($childCount > 0):
                                                // Collect all saved child entries for this train (multiple possible after change)
                                                $savedChildren = [];
                                                foreach ($savedTrainData as $savedTrain) {
                                                    if (isset($savedTrain['train_id']) && $savedTrain['train_id'] == $trainId) {
                                                        $passType = $savedTrain['passenger_type'] ?? 'adult';
                                                        if ($passType === 'child') {
                                                            $savedChildren[] = $savedTrain;
                                                        }
                                                    }
                                                }

                                                $childRows = [];

                                                if (!empty($savedChildren)) {
                                                    // Use saved data directly (backward compatible)
                                                    foreach ($savedChildren as $savedChild) {
                                                        $childRows[] = [
                                                            'label' => $savedChild['ticket_type_label'] ?? 'Child',
                                                            'price' => (float)($savedChild['price'] ?? 0),
                                                            'qty'   => (int)($savedChild['qty'] ?? 0),
                                                            'total' => (float)($savedChild['total'] ?? 0)
                                                        ];
                                                    }
                                                } else {
                                                    $ticketType = str_replace(['_class'], '', $ticketType);
                                                    // No saved child data – compute fresh
                                                    $flagColumn = $ticketType . '_child_age';
                                                    $useAgeBased = isset($trainSchedule->$flagColumn) && strtolower($trainSchedule->$flagColumn) == 'yes';

                                                    if ($useAgeBased) {
                                                        // Age‑based pricing enabled
                                                        $inputAges = $this->input->get('child_ages');
                                                        if (!empty($inputAges)) {
                                                            if (is_array($inputAges)) {
                                                                $ages = array_map('intval', $inputAges);
                                                            } else {
                                                                // Assume comma-separated string
                                                                $ages = array_map('intval', explode(',', $inputAges));
                                                            }
                                                        }else{
                                                                $ages = [];
                                                        }
                                                        // Fetch all age‑price records for this train schedule and class type
                                                        $agePriceRecords = $this->db
                                                            ->select('id, age_from, age_to, price')
                                                            ->from('train_child_age_price')
                                                            ->where('train_schedule_id', $trainId)
                                                            ->where('class_type', $ticketType)
                                                            ->where('status', 'active')
                                                            ->get()
                                                            ->result();

                                                        // Group children by the age range they fall into
                                                        $groups = [];
                                                        for ($d = 0; $d < $childCount; $d++) {
                                                            $childAge = $ages[$d % count($ages)];
                                                            $matchedRecord = null;
                                                            foreach ($agePriceRecords as $record) {
                                                                if ($childAge >= $record->age_from && $childAge <= $record->age_to) {
                                                                    $matchedRecord = $record;
                                                                    break;
                                                                }
                                                            }

                                                            if ($matchedRecord) {
                                                                $groupKey = $matchedRecord->id;
                                                                if (!isset($groups[$groupKey])) {
                                                                    $groups[$groupKey] = [
                                                                        'price' => (float)$matchedRecord->price,
                                                                        'label' => $matchedRecord->age_from . '-' . $matchedRecord->age_to,
                                                                        'qty'   => 0,
                                                                        'total' => 0
                                                                    ];
                                                                }
                                                                $groups[$groupKey]['qty']++;
                                                                $groups[$groupKey]['total'] += $matchedRecord->price;
                                                            } else {
                                                                $groupKey = 'no_range';  
                                                                if (!isset($groups[$groupKey])) {
                                                                    $groups[$groupKey] = [
                                                                        'price' => 0,
                                                                        'label' => 'Other (no price)',
                                                                        'qty'   => 0,
                                                                        'total' => 0
                                                                    ];
                                                                }
                                                                $groups[$groupKey]['qty']++;
                                                            }
                                                        }

                                                        // Convert groups to child rows
                                                        foreach ($groups as $group) {
                                                            $childRows[] = [
                                                                'label' => 'Child (' . $group['label'] . ')',
                                                                'price' => $group['price'],
                                                                'qty'   => $group['qty'],
                                                                'total' => $group['total']
                                                            ];
                                                        }
                                                    } else {
                                                        // Use fixed child price column
                                                        $fixedPrice = $childPriceColumn ? ($trainSchedule->$childPriceColumn ?? 0) : 0;
                                                        $childRows[] = [
                                                            'label' => 'Child',
                                                            'price' => (float)$fixedPrice,
                                                            'qty'   => (int)$childCount,
                                                            'total' => (float)$fixedPrice * $childCount
                                                        ];
                                                    }
                                                }

                                                if (!empty($childRows)) { ?>
                                                    <div class="row">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-3"><strong><b>Age Range</b></strong></div>
                                                        <div class="col-md-2"><strong><b>Price</b></strong></div>
                                                        <div class="col-md-2"><strong><b>Qty</b></strong></div>
                                                        <div class="col-md-2"><strong><b>Total</b></strong></div>
                                                    <?php
                                                }

                                                // Now output each child row and accumulate totals
                                                foreach ($childRows as $row) {
                                                    $trainGrandTotal += $row['total'];
                                                    $trainVehiclesData[] = [
                                                        'train_id'          => $trainId,
                                                        'train_name'        => $trainSchedule->train_name ?? '',
                                                        'ticket_type'       => $ticketType,
                                                        'ticket_type_label' => $row['label'],
                                                        'passenger_type'    => 'child',
                                                        'price'             => $row['price'],
                                                        'qty'               => $row['qty'],
                                                        'total'             => $row['total']
                                                    ];
                                                    ?>
                                                    <!-- Child row HTML (one per group) -->
                                                        <div class="row train-row mt-2"
                                                            data-day="<?= $key + 1 ?>"
                                                            data-train-id="<?= $trainId ?>"
                                                            data-train-name="<?= htmlspecialchars($trainSchedule->train_name) ?>"
                                                            data-train-type="<?= $ticketType ?>"
                                                            data-passenger-type="child"
                                                            data-label="<?= htmlspecialchars($row['label']) ?>"
                                                            data-train-total="<?= $row['total'] ?>">

                                                            <div class="col-md-3"></div>
                                                            <div class="col-md-3"><?= htmlspecialchars($row['label']) ?></div>
                                                            <div class="col-md-2">
                                                                <input type="text"
                                                                    class="form-control form-control-sm train-child-price"
                                                                    value="<?= $row['price'] ?>"
                                                                    data-original-price="<?= $row['price'] ?>">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="text"
                                                                    class="form-control form-control-sm train-child-qty"
                                                                    value="<?= $row['qty'] ?>" 
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="text"
                                                                    class="form-control form-control-sm train-child-total"
                                                                    value="<?= $row['total']?>" 
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                    <?php
                                                }
                                            endif; ?>
                                            </div>
                                            
                                        <!--</div>-->

                                        <!-- Hidden input for daywise train data JSON (includes both adult and child) -->
                                        <?php if (!empty($trainVehiclesData)): ?>
                                            <input type="hidden" 
                                                id="daywiseTrainData_<?php echo $key + 1; ?>" 
                                                class="daywise-train-data" 
                                                data-day="<?php echo $key + 1; ?>"
                                                value='<?php echo json_encode([
                                                    'day'    => (int)$key + 1,
                                                    'type'   => 'train',
                                                    'trains' => $trainVehiclesData
                                                ]); ?>'>
                                        <?php endif; ?>

                                    <?php endif; ?>
                            <?php endif; ?>

                        <?php endif;
                        
                    } 
                // end elseif route_change == 'yes'?>
                                                                    
                                                                    <?php if ($list->content != ''): ?>
                                                                        <div style="margin:0 0 !important;">
                                                                            <i title="Remove" class="fa fa-close edit-remove" style="color:red;cursor: pointer;float: right;margin-top: 5px;position:relative;"></i>
                                                                            
                                                                            <?php
                                                                            if ($key == 0 && !empty($airport_transfer_in)):
                                                                                $airport_transfer = $airport_transfer_in;
                                                                                $input_name = 'hdn_airport_in_total';
                                                                                $airport_pick_drop = '<span style="color:#ef2100;"><i class="fa fa-plane"></i> Airport Pickup</span>';
                                                                                $guide_pick_drop[] = '0.5';
                                                                            elseif ($key == count($template_content) - 1 && !empty($airport_transfer_out)):
                                                                                $airport_transfer = $airport_transfer_out;
                                                                                $input_name = 'hdn_airport_out_total';
                                                                                $airport_pick_drop = '<span style="color:#ef2100;"><i class="fa fa-plane"></i> Airport Drop</span>';
                                                                                $guide_pick_drop[] = '0.5';
                                                                            else:
                                                                                $airport_transfer = [];
                                                                            endif;
                                                                            
                                                                            if (!empty($airport_transfer)): ?>
                                                                                <?php if ($key == 0 && !empty($airport_transfer_in)): ?>
                                                                                    <div class="airport-section airport-pickup">
                                                                                        <div class="alert alert-dark" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                            <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                                <div class="col-md-3"><?= $airport_pick_drop ?></div>
                                                                                                <div class="col-md-4">Vehicle Name</div>
                                                                                                <div class="col-md-2">Price</div>
                                                                                                <div class="col-md-1">Qty.</div>
                                                                                                <div class="col-md-2">Total</div>
                                                                                            </div>
                                                                                            <?php
                                                                                            $aIndex = 0;
                                                                                            $total = 0;
                                                                                            foreach ($airport_transfer_in as $airport_in):
                                                                                                $qty = $airport_in['quantity'] ?? 1;
                                                                                                $price = $airport_in['price'] ?? 0;

                                                                                                foreach ($saved_airport_pic_drop_cost as $saved):
                                                                                                    if ($saved['type'] === 'pickup' && $saved['vehicle_name'] === $airport_in['vehicle_name']):
                                                                                                        $price = $saved['price'] ?? $price;
                                                                                                        $qty = $saved['quantity'] ?? $qty;
                                                                                                        break;
                                                                                                    endif;
                                                                                                endforeach;
                                                                                                $rowTotal = $price * $qty;
                                                                                                ?>
                                                                                                <div class="row airport-row" data-index="<?= $aIndex ?>">
                                                                                                    <div class="col-md-3"></div>
                                                                                                    <div class="col-md-4"><?= $airport_in['vehicle_name'] ?></div>
                                                                                                    <div class="col-md-2"><input type="text" value="<?= $price ?>" class="airport-price"></div>
                                                                                                    <div class="col-md-1"><input type="text" value="<?= $qty ?>" class="airport-qty"></div>
                                                                                                    <div class="col-md-2"><input type="text" value="<?= $rowTotal ?>" class="airport-total" readonly></div>
                                                                                                </div>
                                                                                                <?php $aIndex++; ?>
                                                                                            <?php endforeach; ?>
                                                                                            <?php $all_days_airport_total += $rowTotal; ?>
                                                                                            <input type="hidden" class="airport-grand" id="hdn_airport_in_total" name="hdn_airport_in_total" value="<?= $rowTotal ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                <?php endif; ?>

                                                                                <?php if ($key == count($template_content) - 1 && !empty($airport_transfer_out)): ?>
                                                                                    <div class="airport-section airport-drop">
                                                                                        <div class="alert alert-dark" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                            <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                                <div class="col-md-3"><?= $airport_pick_drop ?></div>
                                                                                                <div class="col-md-4">Vehicle Name</div>
                                                                                                <div class="col-md-2">Price</div>
                                                                                                <div class="col-md-1">Qty.</div>
                                                                                                <div class="col-md-2">Total</div>
                                                                                            </div>
                                                                                            <?php
                                                                                            $aIndex = 0;
                                                                                            $total = 0;
                                                                                            foreach ($airport_transfer_out as $airport_out):
                                                                                                $qty = $airport_out['quantity'] ?? 1;
                                                                                                $price = $airport_out['price'] ?? 0;

                                                                                                foreach ($saved_airport_pic_drop_cost as $saved):
                                                                                                    if ($saved['type'] === 'drop' && $saved['vehicle_name'] === $airport_out['vehicle_name']):
                                                                                                        $price = $saved['price'] ?? $price;
                                                                                                        $qty = $saved['quantity'] ?? $qty;
                                                                                                        break;
                                                                                                    endif;
                                                                                                endforeach;
                                                                                                $rowTotal = $price * $qty;
                                                                                                ?>
                                                                                                <div class="row airport-row" data-index="<?= $aIndex ?>">
                                                                                                    <div class="col-md-3"></div>
                                                                                                    <div class="col-md-4"><?= $airport_out['vehicle_name'] ?></div>
                                                                                                    <div class="col-md-2"><input type="text" value="<?= $price ?>" class="airport-price"></div>
                                                                                                    <div class="col-md-1"><input type="text" value="<?= $qty ?>" class="airport-qty"></div>
                                                                                                    <div class="col-md-2"><input type="text" value="<?= $rowTotal ?>" class="airport-total" readonly></div>
                                                                                                </div>
                                                                                                <?php $aIndex++; ?>
                                                                                            <?php endforeach; ?>
                                                                                            <?php $all_days_airport_total += $rowTotal; ?>
                                                                                            <input type="hidden" class="airport-grand" id="hdn_airport_out_total" name="hdn_airport_out_total" value="<?= $rowTotal ?>">
                                                                                        </div>
                                                                                    </div>
                                                                                <?php endif; ?>

                                                                                <?php if ($this->input->get('luggage_vehicle') == 'yes'):
                                                                                    $luggage_vehicle = $this->input->get('hdn_luggage_vehicle');
                                                                                    $luggage_total = 0;
                                                                                    ?>
                                                                                    <div class="alert alert-dark luggage-section" style="margin-bottom:2px !important;padding:1px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                        <?php
                                                                                        $lIndex = 0;
                                                                                        foreach ($luggage_vehicle as $luggage_list):
                                                                                            $luggage_arr = explode('__', $luggage_list);
                                                                                            $vehicleName = $luggage_arr[0] ?? '';
                                                                                            $price = $luggage_arr[1] ?? 0;
                                                                                            $qty = $luggage_arr[2] ?? 1;
                                                                                            
                                                                                            // foreach ($saved_luggage_vehicle_cost as $saved):
                                                                                            //     if ($saved['vehicle_name'] === $vehicleName):
                                                                                            //         $price = $saved['price'] ?? $price;
                                                                                            //         $qty = $saved['quantity'] ?? $qty;
                                                                                            //         break;
                                                                                            //     endif;
                                                                                            // endforeach;
                                                                                            if ($key == 0) {
                                                                                                // First day (Arrival day) - use first saved item (index 0)
                                                                                                if (isset($saved_luggage_vehicle_cost[0]) && 
                                                                                                    $saved_luggage_vehicle_cost[0]['vehicle_name'] === $vehicleName) {
                                                                                                    $price = $saved_luggage_vehicle_cost[0]['price'] ?? $price;
                                                                                                    $qty = $saved_luggage_vehicle_cost[0]['quantity'] ?? $qty;
                                                                                                }
                                                                                            } elseif ($key == count($template_content) - 1) {
                                                                                                // Last day (Departure day) - use second saved item (index 1)
                                                                                                if (isset($saved_luggage_vehicle_cost[1]) && 
                                                                                                    $saved_luggage_vehicle_cost[1]['vehicle_name'] === $vehicleName) {
                                                                                                    $price = $saved_luggage_vehicle_cost[1]['price'] ?? $price;
                                                                                                    $qty = $saved_luggage_vehicle_cost[1]['quantity'] ?? $qty;
                                                                                                }
                                                                                            }
                                                                                            $rowTotal = $price * $qty;
                                                                                            $luggage_total += $rowTotal;
                                                                                            ?>
                                                                                            <div class="row luggage-row" data-index="<?= $lIndex ?>" style="line-height: 15px;margin-top: 1px;">
                                                                                                <div class="col-md-7">
                                                                                                    <span style="color:#ef2100;float:left;">
                                                                                                        <i class="fa fa-car"></i> Luggage Vehicle
                                                                                                    </span>
                                                                                                    <?= $vehicleName ?>
                                                                                                </div>
                                                                                                <div class="col-md-2">
                                                                                                    <input type="text" value="<?= $price ?>" class="luggage-price" data-index="<?= $lIndex ?>">
                                                                                                </div>
                                                                                                <div class="col-md-1">
                                                                                                    <input type="text" value="<?= $qty ?>" class="luggage-qty" data-index="<?= $lIndex ?>">
                                                                                                </div>
                                                                                                <div class="col-md-2">
                                                                                                    <input type="text" value="<?= $rowTotal ?>" class="luggage-total" data-index="<?= $lIndex ?>" readonly>
                                                                                                </div>										
                                                                                            </div>
                                                                                            <?php $lIndex++; ?>
                                                                                        <?php endforeach; ?>
                                                                                        <?php $all_day_luggage_total += $luggage_total; ?>
                                                                                        <input type="hidden" name="hdn_luggage_price" id="hdn_luggage_price" class="luggage-grand" value="<?= $luggage_total ?>"/>
                                                                                    </div>
                                                                                <?php endif; ?>
                                                                            <?php endif; ?>	
                                                                            
                                                                            <span>
                                                                                <i class="fas fa-hand-point-right" style="cursor:pointer;display:inline-flex; width:2%;" title="Edit" id="<?php echo $list->id; ?>"></i>
                                                                            </span>
                                                                            <span class="txt-edit" style="display:inline-table; width:97%;padding:3px;"><?php echo urldecode($list->content); ?></span>
                                                                            <input type="hidden" name="itinerary_title_<?= $i ?>[]" value="<?= urldecode($list->content) ?>">
                                                                            <input type="hidden" name="itinerary_title_search_<?= $i ?>[]" value="<?= urldecode($list->content) ?>">
                                                                            <input type="hidden" name="itinerary_sites_id_<?= $i ?>[]" value="0">
                                                                            <input type="hidden" name="itinerary_text_<?= $i ?>[]" value="<?= urldecode($list->content) ?>">
                                                                            <input type="hidden" name="itinerary_remarks_<?= $i ?>[]" value="<?= $list->remarks ?>">
                                                                            <input type="hidden" name="itinerary_time_<?= $i ?>[]" value="<?= $list->time ?>">
                                                                        </div>
                                                                    <?php endif; ?>

                                                                    <?php
                                                                    $main_arrival_city = strtolower($this->input->get('arrival_city'));
                                                                        $arrival_cities = array_map('strtolower', $this->input->get('arrival_cities') ?? []);
                                                                        $day_city = strtolower($arrival_cities[$key] ?? '');
                                                                        $isDifferentCity = $day_city !== $main_arrival_city && $day_city != '';
                                                                        $prev_day_city = strtolower($arrival_cities[$key - 1] ?? $this->input->get('arrival_city'));
                                                                        $next_day_city = strtolower($arrival_cities[$key + 1] ?? '');

                                                                        static $prevDifferentCity = false; 

                                                                        // ----- OVERNIGHT CITY DAY (different from main arrival) -----
                                                                        if ($isDifferentCity):
                                                                            // Only show the block if at least one vehicle supports overnight full day
                                                                            if ($showData && !empty($transportation_cost) && $insidecity_flag && $this->input->get('chk_vehicle[]') != ''):
                                                                                $qnty = $this->input->get('vehicle_quantity[]');
                                                                                $vehicles = $this->input->get('chk_vehicle[]');
                                                                                ?>
                                                                                <div class="alert alert-dark mt-2" data-day="<?= $key + 1 ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                    <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                        <div class="col-md-3"><span style="color:#ef2100;"><i class="fa fa-taxi"></i> Full Day Tour</span></div>
                                                                                        <div class="col-md-4">Vehicle Name</div>
                                                                                        <div class="col-md-2">Price</div>
                                                                                        <div class="col-md-1">Qty.</div>
                                                                                        <div class="col-md-2">Total</div>
                                                                                    </div>
                                                                                    <?php
                                                                                    $transportation_total = 0;
                                                                                    foreach ($transportation_cost as $d):
                                                                                        $key_index = array_search($d->id, $vehicles);
                                                                                        if ($key_index !== false):
                                                                                            $savedVeh = getSavedDayCost($key + 1, $d->vehicle_name, $saved_full_day_cost);
                                                                                            if ($savedVeh):
                                                                                                $price = $savedVeh['price'];
                                                                                                $qty = $savedVeh['qty'];
                                                                                                $total = $savedVeh['total'];
                                                                                            else:
                                                                                                $price = $d->price;
                                                                                                $qty = $qnty[$key_index];
                                                                                                $total = $price * $qty;
                                                                                            endif;
                                                                                            ?>
                                                                                            <div class="row full-transport-row" style="line-height: 15px;margin-top: 2px;">
                                                                                                <div class="col-md-3"></div>
                                                                                                <div class="col-md-4"><?= $d->vehicle_name ?></div>
                                                                                                <div class="col-md-2"><input type="text" class="full_price" value="<?= $price ?>"></div>
                                                                                                <div class="col-md-1"><input type="text" class="full_qty" value="<?= $qty ?>"></div>
                                                                                                <div class="col-md-2"><input type="text" class="full_total" value="<?= $total ?>" readonly></div>
                                                                                            </div>
                                                                                            <?php $transportation_total += $total; ?>
                                                                                        <?php endif; ?>
                                                                                    <?php endforeach; ?>
                                                                                    <?php $all_days_full_day_total += $transportation_total; ?>
                                                                                    <input type="hidden" class="total" name="hdn_transportation_inside_<?= $key ?>" value="<?= $transportation_total ?>">
                                                                                </div>
                                                                                <?php $insidecity_flag = false; ?>
                                                                            <?php endif; // end if $showData ?>

                                                                        <?php else: // ----- NON-OVERNIGHT DAY (same as main arrival city) -----

                                                                            // Check if this is the first day back after an overnight stay
                                                                            $isFirstDayBack = $prevDifferentCity; // true if previous day was different

                                                                            $dayHasOnlyMiscNoCost = false;
                                                                            $dayHasNoItinerary = empty($itinerary_sites_id[$key]);
                                                                            if (!$dayHasNoItinerary):
                                                                                $miscSites = 0;
                                                                                $totalSites = count($itinerary_sites_id[$key]);
                                                                                foreach ($itinerary_sites_id[$key] as $site_id):
                                                                                    $whereMisc = 'sites.id=' . $site_id . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                                                                                    $siteCheck = $this->common_model->get_data('sites', '', '', '*', $whereMisc);
                                                                                    if (!empty($siteCheck)):
                                                                                        $miscSites++;
                                                                                    endif;
                                                                                endforeach;
                                                                                if ($miscSites == $totalSites):
                                                                                    $dayHasOnlyMiscNoCost = true;
                                                                                endif;
                                                                            endif;

                                                                            if (!empty($transportation_cost) && $this->input->get('chk_vehicle[]') != ''):
                                                                                $qnty = $this->input->get('vehicle_quantity[]');
                                                                                $vehicles = $this->input->get('chk_vehicle[]');

                                                                                // For the first day back, we ignore the hide conditions and always show the full day tour
                                                                                $shouldHide = !$isFirstDayBack && ($dayHasNoItinerary || $dayHasOnlyMiscNoCost);

                                                                                if ($shouldHide):
                                                                                    echo '<input type="hidden" class="total" name="hdn_transportation_inside_' . $key . '" value="0">';
                                                                                else:
                                                                                    ?>
                                                                                    <div class="alert alert-dark mt-2" data-day="<?= $key + 1 ?>" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                        <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                            <div class="col-md-3"><span style="color:#ef2100;"><i class="fa fa-taxi"></i> Full Day Tour</span></div>
                                                                                            <div class="col-md-4">Vehicle Name</div>
                                                                                            <div class="col-md-2">Price</div>
                                                                                            <div class="col-md-1">Qty.</div>
                                                                                            <div class="col-md-2">Total</div>
                                                                                        </div>
                                                                                    
                                                                                        <?php
                                                                                        $transportation_total = 0;
                                                                                        foreach ($transportation_cost as $d):
                                                                                            $key_index = array_search($d->id, $vehicles);
                                                                                            if ($key_index !== false):
                                                                                                $savedVeh = getSavedDayCost($key + 1, $d->vehicle_name, $saved_full_day_cost);
                                                                                                if ($savedVeh):
                                                                                                    $effectivePrice = $savedVeh['price'];
                                                                                                    $qty = $savedVeh['qty'];
                                                                                                    $total = $savedVeh['total'];
                                                                                                else:
                                                                                                    $price = $d->price;
                                                                                                    $qty = $qnty[$key_index];
                                                                                                    
                                                                                                    $effectivePrice = $price;
                                                                                                    $lastIndex = count($template_content) - 1;
                                                                                                    
                                                                                                    // FIRST DAY LOGIC
                                                                                                    if ($key == 0) {
                                                                                                        $firstDaySpecial = false;
                                                                                                        if (!empty($itinerary_sites_id[0])) {
                                                                                                            foreach ($itinerary_sites_id[0] as $sId) {
                                                                                                                if (empty($sId)) continue;
                                                                                                                $whereSpec = 'sites.id=' . $sId . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                                                                                                                $sp = $this->common_model->get_data('sites', '', '', '*', $whereSpec, '', '', '');
                                                                                                                if (!empty($sp)) { 
                                                                                                                    $firstDaySpecial = true; 
                                                                                                                    break;
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                        if ($firstDaySpecial) {
                                                                                                            $arrival_time = $this->input->get('arrival_time');
                                                                                                            if ((!empty($arrival_time) || !empty($this->input->get('arrival_time_selection'))) && (strtotime($arrival_time) >= strtotime('16:00') || $this->input->get('arrival_time_selection') =='evening' )) {
                                                                                                                $whereHalfDay = 'transportation_costs.transport_id = ' . $d->transport_id . ' AND transportation_costs.type = "halfday"';
                                                                                                                $whereHalfDay .= ' AND date(transportation_costs.valid_from) <= "' . $details->check_in_date . '" AND date(transportation_costs.valid_to) >= "' . $details->check_out_date . '"';
                                                                                                                $halfDayCost = $this->common_model->get_data('transportation_costs', '', '', 'price', $whereHalfDay, '', false);
                                                                                                                
                                                                                                                if (!empty($halfDayCost) && isset($halfDayCost[0]->price)) {
                                                                                                                    $effectivePrice = $halfDayCost[0]->price;
                                                                                                                } else {
                                                                                                                    $effectivePrice = ceil($price / 2);
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                    
                                                                                                    // LAST DAY LOGIC
                                                                                                    if ($key == $lastIndex) {
                                                                                                        $lastDaySpecial = false;
                                                                                                        if (!empty($itinerary_sites_id[$lastIndex])) {
                                                                                                            foreach ($itinerary_sites_id[$lastIndex] as $sId) {
                                                                                                                if (empty($sId)) continue;
                                                                                                                $whereSpec = 'sites.id=' . $sId . ' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                                                                                                                $sp = $this->common_model->get_data('sites', '', '', '*', $whereSpec, '', '', '');
                                                                                                                if (!empty($sp)) { 
                                                                                                                    $lastDaySpecial = true; 
                                                                                                                    break;
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                        if ($lastDaySpecial) {
                                                                                                            $departing_time = $this->input->get('departing_time');
                                                                                                            if (!empty($departing_time) || !empty($this->input->get('departing_time_selection'))) {
                                                                                                                if ((strtotime($departing_time) < strtotime('10:00') && !empty($departing_time)) || ($this->input->get('departing_time_selection') =='morning')) {
                                                                                                                    $effectivePrice = 0;
                                                                                                                } 
                                                                                                                elseif (strtotime($departing_time) < strtotime('16:00') || $this->input->get('departing_time_selection') =='evening' ) {
                                                                                                                    $whereHalfDay = 'transportation_costs.transport_id = ' . $d->transport_id . ' AND transportation_costs.type = "halfday"';
                                                                                                                    $whereHalfDay .= ' AND date(transportation_costs.valid_from) <= "' . $details->check_in_date . '" AND date(transportation_costs.valid_to) >= "' . $details->check_out_date . '"';
                                                                                                                    $halfDayCost = $this->common_model->get_data('transportation_costs', '', '', 'price', $whereHalfDay, '', false);
                                                                                                                    
                                                                                                                    if (!empty($halfDayCost) && isset($halfDayCost[0]->price)) {
                                                                                                                        $effectivePrice = $halfDayCost[0]->price;
                                                                                                                    } else {
                                                                                                                        $effectivePrice = ceil($price / 2);
                                                                                                                    }
                                                                                                                } else {
                                                                                                                    $effectivePrice = $price;
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                    
                                                                                                    $total = $effectivePrice * $qty;
                                                                                                endif;
                                                                                                ?>
                                                                                                <div class="row full-transport" style="line-height: 15px;margin-top: 2px;">
                                                                                                    <div class="col-md-3"></div>
                                                                                                    <div class="col-md-4"><?= $d->vehicle_name ?></div>
                                                                                                    <div class="col-md-2"><input type="text" class="full_i_price" value="<?= $effectivePrice ?>"></div>
                                                                                                    <div class="col-md-1"><input type="text" class="full_i_qty" value="<?= $qty ?>"></div>
                                                                                                    <div class="col-md-2"><input type="text" class="full_i_total" value="<?= $total ?>" readonly></div>
                                                                                                </div>
                                                                                            <?php
                                                                                            $transportation_total += $total;
                                                                                            endif;
                                                                                        endforeach; ?>
                                                                                        <?php $all_days_full_day_total += $transportation_total; ?>
                                                                                        <input type="hidden" class="total" name="hdn_transportation_inside_<?= $key ?>" value="<?= $transportation_total ?>">
                                                                                    </div>
                                                                                    <?php
                                                                                endif;
                                                                                $insidecity_flag = false;
                                                                            endif; ?>
                                                                        <?php endif; ?>

                                                                        <?php
                                                                        // Update the flag for the next iteration
                                                                        $prevDifferentCity = $isDifferentCity;
                                                                    ?>

                                                                    <?php
                                                                    $k = 0;
                                                                    $outsidecity_flag = $insidecity_flag = true;
                                                                    if (array_key_exists($key, $itinerary_sites_id)):
                                                                        $guide_days[$key] = 1;
                                                                        $currentDay = $key;

                                                                        foreach ($itinerary_sites_id[$key] as $k => $site_id):
                                                                            $outsidecity_transportation = [];
                                                                            if ($this->input->get('chk_vehicle') != '' && is_numeric($site_id)):
                                                                                $where = 'outsidecity_transportation_costs.sites_id = ' . $site_id . ' AND outsidecity_transportation_costs.transport_id IN (' . $transport_id . ') AND outsidecity_transportation_costs.status = "active"';
                                                                                $where .= ' AND date(outsidecity_transportation_costs.valid_from) <= "' . $details->check_in_date . '" AND date(outsidecity_transportation_costs.valid_to) >= "' . $details->check_out_date . '"';
                                                                                $join = [['type' => 'LEFT', 'join_table' => 'transportation', 'condition' => 'transportation.id = outsidecity_transportation_costs.transport_id']];
                                                                                $outsidecity_transportation = $this->common_model->get_data('outsidecity_transportation_costs', '', '', '*', $where, '', $count = false, $join);
                                                                            endif;
                                                                            $sitescene_name = $itinerary_sites[$key][$k] ?? '';
                                                                            $site_id = $itinerary_sites_id[$key][$k] ?? '';
                                                                            ?>
                                                                            <div style="margin:0 0 !important;">
                                                                                <i title="Remove" class="fa fa-close edit-remove" style="color:red;cursor: pointer;float: right;margin-top: 5px;position:relative;"></i>
                                                                                <span>
                                                                                    <i class="fas fa-hand-point-right" style="cursor:pointer;display:inline-flex; width:2%;" title="Edit" id="<?php echo $list->id; ?>"></i>
                                                                                </span>
                                                                                <span class="txt-edit" style="display:inline-table; width:85%;padding:3px;font-weight:600;"><?php echo urldecode($itinerary_sites[$key][$k]); ?></span>
                                                                                <input type="hidden" class="site-info" data-site-id="<?= $site_id ?>" data-site-name="<?= htmlspecialchars($sitescene_name) ?>">
                                                                                
                                                                                <?php

                                                                                $cutoff_sitescene = '2026-04-14 00:00:00';
                                                                                $saved_last_quotation_date = $first_created_date ?? '';
                                                                                if ($saved_last_quotation_date >= $cutoff_sitescene || $saved_last_quotation_date == '') {

                                                                                    $temp_itinerary['itinerary'][] = ['site_id' => $itinerary_sites_id[$key][$k], 'site_text' => $itinerary_sites[$key][$k]];
                                                                                    
                                                                                    $where = ' sites.id = ' . $site_id;
                                                                                    $sites_ticket = $this->common_model->get_data('sites', '', '', '*', $where, '', $count = false);
                                                                                    
                                                                                    $adults_num = $this->input->get('number_of_adults');
                                                                                    $child_num = $this->input->get('number_of_child');
                                                                                    $Total_pax = $adults_num + $child_num;
        
                                                                                    // Determine if this is individual or group pricing
                                                                                    $is_group_ticket = ((int)$sites_ticket[0]->number_of_persons != '0' && (int)$sites_ticket[0]->group_entry_ticket_fee !== 0);

                                                                                    $saved_ticket = null;
                                                                                    if (!empty($saved_tickets_data)) {
                                                                                        $ticket_type = $is_group_ticket ? 'group' : 'individual';
                                                                                        $skip_count = ($this->input->get('guide') == 'yes' && in_array($site_id, $special_guide_sites));
                                                                                        $current_day_number = $currentDay + 1;
                                                                                        $saved_ticket = findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $current_day_number, $ticket_type, $skip_count);
                                                                                        // findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $ticket_type, $skip_count);
                                                                                    }
        
                                                                                    // Set default prices from master data
                                                                                    $adult_ticket = (int) $sites_ticket[0]->entry_ticket_fee;
                                                                                    $child_ticket = $sites_ticket[0]->child_entry_ticket_fee;
                                                                                    
                                                                                    if ($sites_ticket[0]->entry_ticket == 'yes') {
        
                                                                                        $is_group_ticket = ((int)$sites_ticket[0]->number_of_persons != '0' && (int)$sites_ticket[0]->group_entry_ticket_fee !== 0);
                                                                                        $saved_ticket = null;
                                                                                        if (!empty($saved_tickets_data)) {
                                                                                            $ticket_type = $is_group_ticket ? 'group' : 'individual';
                                                                                            $skip_count = ($this->input->get('guide') == 'yes' && in_array($site_id, $special_guide_sites));
                                                                                            $current_day_number = $currentDay + 1;
                                                                                            $saved_ticket = findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $current_day_number, $ticket_type, $skip_count);
                                                                                            // findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $ticket_type, $skip_count);
                                                                                        }
                                                                                        
                                                                                        $use_age_based_pricing = (isset($sites_ticket[0]->itinerary_child_age_status) && $sites_ticket[0]->itinerary_child_age_status == 1);
                                                                                        $adult_ticket = (int) $sites_ticket[0]->entry_ticket_fee;
                                                                                        $child_ticket = $sites_ticket[0]->child_entry_ticket_fee;
                                                                                        
                                                                                        // Restore adult ticket price from saved data
                                                                                        if ($saved_ticket && (isset($saved_ticket['ticket_type']) ? $saved_ticket['ticket_type'] === 'individual' : true)) {
                                                                                            $adult_ticket = isset($saved_ticket['price']) ? (int)$saved_ticket['price'] : $adult_ticket;
                                                                                        }
                                                                                        
                                                                                        // Build child pricing data (age‑based or simple)
                                                                                        $child_ranges_data = [];
                                                                                        $use_saved_child = false;
                                                                                        if ($use_age_based_pricing && $child_num > 0) {
                                                                                            $child_ages = $this->input->get('child_ages');

                                                                                            if (!is_array($child_ages)) {
                                                                                                $child_ages = trim($child_ages, '[]'); // remove brackets
                                                                                                $child_ages = explode(',', $child_ages);
                                                                                            }

                                                                                            // Clean values
                                                                                            $child_ages = array_map(function($age) {
                                                                                                return (int) trim($age);
                                                                                            }, $child_ages);

                                                                                            // Remove empty
                                                                                            $child_ages = array_filter($child_ages, function($age) {
                                                                                                return $age !== 0 || $age === 0; // keep 0 also if valid
                                                                                            });

                                                                                            // Reindex
                                                                                            $child_ages = array_values($child_ages);
                                                                                            
                                                                                            if (!empty($child_ages)) {
                                                                                                $saved_child_ranges = [];
                                                                                                $saved_child_count = 0;
                                                                                                if ($saved_ticket && isset($saved_ticket['child_ranges']) && is_array($saved_ticket['child_ranges'])) {
                                                                                                    foreach ($saved_ticket['child_ranges'] as $sr) {
                                                                                                        $saved_child_count += (int)($sr['count'] ?? 0);
                                                                                                    }
                                                                                                    if ($saved_child_count == $child_num) {
                                                                                                        $saved_child_ranges = $saved_ticket['child_ranges'];
                                                                                                        $use_saved_child = true;
                                                                                                    }
                                                                                                }
                                                                                                
                                                                                                if ($use_saved_child && !empty($saved_child_ranges)) {
                                                                                                    foreach ($saved_child_ranges as $saved_range) {
                                                                                                        if (isset($saved_range['from']) && isset($saved_range['to'])) {
                                                                                                            $from = $saved_range['from'];
                                                                                                            $to = $saved_range['to'];
                                                                                                            $key1 = $from . '-' . $to;
                                                                                                        } elseif (isset($saved_range['age_range'])) {
                                                                                                            $parts = explode('-', $saved_range['age_range']);
                                                                                                            $from = (int)$parts[0];
                                                                                                            $to = (int)$parts[1];
                                                                                                            $key1 = $saved_range['age_range'];
                                                                                                        } else {
                                                                                                            continue;
                                                                                                        }
                                                                                                        $child_ranges_data[$key1] = [
                                                                                                            'from'     => $from,
                                                                                                            'to'       => $to,
                                                                                                            'price'    => (int)$saved_range['price'],
                                                                                                            'count'    => (int)$saved_range['count'],
                                                                                                            'subtotal' => (int)$saved_range['subtotal']
                                                                                                        ];
                                                                                                    }
                                                                                                } else {
                                                                                                    $this->db->select('agefrom, ageto, amount');
                                                                                                    $this->db->from('itinerary_child_age_cost');
                                                                                                    $this->db->where('itinerary_id', $site_id);
                                                                                                    $this->db->where('status', 'active');
                                                                                                    $query = $this->db->get();
                                                                                                    $age_ranges = $query->result_array();
                                                                                                    
                                                                                                    if ($age_ranges) {
                                                                                                        foreach ($child_ages as $age) {
                                                                                                            $age = (int)$age;
                                                                                                            $matched = false;
                                                                                                            foreach ($age_ranges as $range) {
                                                                                                                if ($age >= $range['agefrom'] && $age <= $range['ageto']) {
                                                                                                                    $key1 = $range['agefrom'] . '-' . $range['ageto'];
                                                                                                                    if (!isset($child_ranges_data[$key1])) {
                                                                                                                        $child_ranges_data[$key1] = [
                                                                                                                            'from'      => $range['agefrom'],
                                                                                                                            'to'        => $range['ageto'],
                                                                                                                            'price'     => (int)$range['amount'],
                                                                                                                            'count'     => 0,
                                                                                                                            'subtotal'  => 0
                                                                                                                        ];
                                                                                                                    }
                                                                                                                    $child_ranges_data[$key1]['count']++;
                                                                                                                    $child_ranges_data[$key1]['subtotal'] += (int)$range['amount'];
                                                                                                                    $matched = true;
                                                                                                                    break;
                                                                                                                }
                                                                                                            }
                                                                                                            if (!$matched) {
                                                                                                                $child_ranges_data['undefined'][] = $age;
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                        } else {
                                                                                            if ($child_num > 0 && $saved_ticket && isset($saved_ticket['child_count']) && $saved_ticket['child_count'] == $child_num) {
                                                                                                $child_ticket = isset($saved_ticket['child_price']) ? (int)$saved_ticket['child_price'] : $child_ticket;
                                                                                                $use_saved_child = true;
                                                                                            }
                                                                                        }
                                                                                        
                                                                                        // ------------------------------------------------------------------
                                                                                        if ((int) $sites_ticket[0]->number_of_persons == '0' && ($adult_ticket !== 0 || (int) $child_ticket !== 0)) {
                                                                                            
                                                                                            // Calculate adult total with possible guide extra person
                                                                                            $adult_totals = (int) $adult_ticket * (int) $adults_num;
                                                                                            $guide_extra_text = '';
                                                                                            $last_quotation_date = $this->input->get('last_quotation_date');
                                                                                            $kok_cutoff_date = '2026-03-21 16:05:00';
                                                                                            if ($this->input->get('guide') == 'yes') {
                                                                                                if( empty($last_quotation_date) || $last_quotation_date > $kok_cutoff_date ) {
                                                                                                    if ($site_id == 4 && $Total_pax < 2) {
                                                                                                        $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                        $guide_extra_text = ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                    }
                                                                                                } else {
                                                                                                    if ($site_id == 4 && $Total_pax < 4) {
                                                                                                        $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                        $guide_extra_text = ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                    }
                                                                                                }
                                                                                                if ($site_id == 1 && $Total_pax < 4) {
                                                                                                    $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                    $guide_extra_text = ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                }
                                                                                                if ($site_id == 297 && $Total_pax < 6) {
                                                                                                    $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                    $guide_extra_text = ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                }
                                                                                            }
                                                                                            
                                                                                            // Calculate total tickets (for final sum)
                                                                                            if ($saved_ticket && $use_saved_child && isset($saved_ticket['total'])) {
                                                                                                $total_tickets = (int)$saved_ticket['total'];
                                                                                            } else {
                                                                                                $total_tickets = $adult_totals;
                                                                                                if ($child_num > 0) {
                                                                                                    if ($use_age_based_pricing && !empty($child_ranges_data)) {
                                                                                                        foreach ($child_ranges_data as $key1 => $range) {
                                                                                                            if ($key1 === 'undefined') continue;
                                                                                                            $total_tickets += $range['subtotal'];
                                                                                                        }
                                                                                                    } else {
                                                                                                        $total_tickets += (int) $child_num * (int) $child_ticket;
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                            
                                                                                            $has_valid_ranges = false;
                                                                                            if ($use_age_based_pricing && !empty($child_ranges_data)) {
                                                                                                foreach ($child_ranges_data as $key1 => $range) {
                                                                                                    if ($key1 !== 'undefined') {
                                                                                                        $has_valid_ranges = true;
                                                                                                        break;
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                            ?>
                                                                                            <div class="alert alert-dark" data-day="<?php echo $currentDay + 1; ?>" data-site-id="<?= $site_id ?>" style="margin:5px 0; padding:10px;">
                                                                                                <div class="table-responsive">
                                                                                                    <table class="table table-sm table-bordered" style="margin-bottom:0; font-size:13px;">
                                                                                                        <tbody>
                                                                                                            <!-- ================= ADULT SECTION ================= -->
                                                                                                            <tr class="table-secondary">
                                                                                                                <th style="width:45%"><span style="color:#ef2100;">Ticket For</span></th>
                                                                                                                <th style="width:20%">Adult Price</th>
                                                                                                                <th style="width:15%">Adult Qty</th>
                                                                                                                <th style="width:20%">Adult Total</th>
                                                                                                            </tr>
                                                                                                            <tr class="ticket-row adult-row">
                                                                                                                <td>
                                                                                                                    <?= htmlspecialchars($sites_ticket[0]->entry_ticket_for) ?>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <input type="text" class="adult_ticket form-control form-control-sm" value="<?= (int) $adult_ticket ?>" data-adults="<?= (int) $adults_num ?>">
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    x <?= (int) $adults_num ?>
                                                                                                                    <?php if ($guide_extra_text): ?>
                                                                                                                        <span class="text-danger"><?= $guide_extra_text ?></span>
                                                                                                                    <?php endif; ?>
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <input type="text" class="adult_ticket_row_total form-control form-control-sm" value="<?= $adult_totals ?>" readonly>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            
                                                                                                            <!-- ================= CHILD SECTION ================= -->
                                                                                                            <?php if ($child_num > 0): ?>
                                                                                                                <tr class="table-secondary">
                                                                                                                    <th></th>
                                                                                                                    <th>Child Price</th>
                                                                                                                    <th>Child Qty</th>
                                                                                                                    <th>Child Total</th>
                                                                                                                </tr>
                                                                                                                
                                                                                                                <?php if ($use_age_based_pricing && $has_valid_ranges): ?>
                                                                                                                    <?php foreach ($child_ranges_data as $range_key => $range_data): ?>
                                                                                                                        <?php if ($range_key === 'undefined') continue; ?>
                                                                                                                        <tr class="child-range-row" data-range-key="<?= $range_key ?>">
                                                                                                                            <td>Age <?= $range_data['from'] ?>-<?= $range_data['to'] ?></td>
                                                                                                                            <td>
                                                                                                                                <input type="text" class="child_ticket_range_price form-control form-control-sm" value="<?= $range_data['price'] ?>" data-range="<?= $range_data['from'] ?>_<?= $range_data['to'] ?>">
                                                                                                                            </td>
                                                                                                                            <td>x <?= $range_data['count'] ?></td>
                                                                                                                            <td>
                                                                                                                                <input type="text" class="child_ticket_range_total form-control form-control-sm" value="<?= $range_data['subtotal'] ?>" readonly>
                                                                                                                            </td>
                                                                                                                        </tr>
                                                                                                                    <?php endforeach; ?>
                                                                                                                    <?php if (!empty($child_ranges_data['undefined'])): ?>
                                                                                                                        <tr class="text-danger">
                                                                                                                            <td colspan="4">⚠️ Child price not defined for age(s): <?= implode(', ', $child_ranges_data['undefined']) ?></td>
                                                                                                                        </tr>
                                                                                                                    <?php endif; ?>
                                                                                                                <?php elseif (!$use_age_based_pricing): ?>
                                                                                                                    <tr class="child-row">
                                                                                                                        <td><?= htmlspecialchars($sites_ticket[0]->entry_ticket_for) ?> (Child)</td>
                                                                                                                        <td>
                                                                                                                            <input type="text" class="child_ticket form-control form-control-sm" value="<?= (int) $child_ticket ?>" data-children="<?= (int) $child_num ?>">
                                                                                                                        </td>
                                                                                                                        <td>x <?= (int) $child_num ?></td>
                                                                                                                        <td>
                                                                                                                            <input type="text" class="child_ticket_row_total form-control form-control-sm" value="<?= (int) $child_ticket * (int) $child_num ?>" readonly>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                <?php else: ?>
                                                                                                                    <tr class="text-warning">
                                                                                                                        <td colspan="4">⚠️ Child price not defined for the given age(s)</td>
                                                                                                                    </tr>
                                                                                                                <?php endif; ?>
                                                                                                            <?php endif; ?>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                            <?php
                                                                                            $final_ticket_price += $total_tickets;
                                                                                            
                                                                                        } elseif ((int) $sites_ticket[0]->number_of_persons != '0' && (int) $sites_ticket[0]->group_entry_ticket_fee !== 0) {
                                                                                            $persons_group = ceil(($adults_num + $child_num) / $sites_ticket[0]->number_of_persons);
                                                                                            $group_ticket_price = $sites_ticket[0]->group_entry_ticket_fee;
                                                                                            $total_tickets = $persons_group * $group_ticket_price;
                                                                                            if ($saved_ticket && (isset($saved_ticket['ticket_type']) ? $saved_ticket['ticket_type'] === 'group' : true)) {
                                                                                                $group_ticket_price = isset($saved_ticket['price']) ? (int)$saved_ticket['price'] : $group_ticket_price;
                                                                                                $total_tickets = isset($saved_ticket['total']) ? (int)$saved_ticket['total'] : $total_tickets;
                                                                                                $is_saved_ticket = true;
                                                                                            } else {
                                                                                                $is_saved_ticket = false;
                                                                                            }
                                                                                            ?>
                                                                                            <div class="alert alert-dark" data-day="<?php echo $currentDay + 1; ?>" style="margin:5px 0; padding:10px;">
                                                                                                <div class="table-responsive">
                                                                                                    <table class="table table-sm table-bordered" style="margin-bottom:0; font-size:13px;">
                                                                                                        <thead>
                                                                                                            <tr>
                                                                                                                <th style="width:40%">Ticket For</th>
                                                                                                                <th style="width:20%">Persons per Group</th>
                                                                                                                <th style="width:20%">Group Cost</th>
                                                                                                                <th style="width:20%">Total</th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody>
                                                                                                            <tr class="ticket-row">
                                                                                                                <td><?= htmlspecialchars($sites_ticket[0]->entry_ticket_for) ?></td>
                                                                                                                <td><?= $sites_ticket[0]->number_of_persons ?></td>
                                                                                                                <td>
                                                                                                                    <input type="text" class="group_ticket form-control form-control-sm" value="<?= $group_ticket_price ?>" data-group-size="<?= $sites_ticket[0]->number_of_persons ?>">
                                                                                                                    <input type="hidden" class="group_count" value="<?= $persons_group ?>">
                                                                                                                </td>
                                                                                                                <td>
                                                                                                                    <input type="text" class="ticket_total form-control form-control-sm" value="<?= $total_tickets ?>" readonly>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                            <?php
                                                                                            $final_ticket_price += $total_tickets;
                                                                                        }
                                                                                    }
                                                                                
                                                                                }else{
                                                                                    
                                                                                    $temp_itinerary['itinerary'][] = ['site_id' => $itinerary_sites_id[$key][$k], 'site_text' => $itinerary_sites[$key][$k]];
                                                                                    
                                                                                    $where = ' sites.id = ' . $site_id;
                                                                                    $sites_ticket = $this->common_model->get_data('sites', '', '', '*', $where, '', $count = false);
                                                                                    
                                                                                    $adults_num = $this->input->get('number_of_adults');
                                                                                    $child_num = $this->input->get('number_of_child');
                                                                                    $Total_pax = $adults_num + $child_num;

                                                                                    // Determine if this is individual or group pricing
                                                                                    $is_group_ticket = ((int)$sites_ticket[0]->number_of_persons != '0' && (int)$sites_ticket[0]->group_entry_ticket_fee !== 0);
                                                                                    $saved_ticket = null;
                                                                                    if (!empty($saved_tickets_data)) {
                                                                                        $ticket_type = $is_group_ticket ? 'group' : 'individual';
                                                                                        $skip_count = ($this->input->get('guide') == 'yes' && in_array($site_id, $special_guide_sites));
                                                                                        $saved_ticket = findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $ticket_type, $skip_count);
                                                                                    }

                                                                                    // Set default prices from master data
                                                                                    $adult_ticket = (int) $sites_ticket[0]->entry_ticket_fee;
                                                                                    $child_ticket = $sites_ticket[0]->child_entry_ticket_fee;

                                                                                    
                                                                                    if ($sites_ticket[0]->entry_ticket == 'yes'):
                                                                                        
                                                                                        $is_group_ticket = ((int)$sites_ticket[0]->number_of_persons != '0' && (int)$sites_ticket[0]->group_entry_ticket_fee !== 0);
                                                                                    
                                                                                        $saved_ticket = null;
                                                                                        if (!empty($saved_tickets_data)) {
                                                                                            $ticket_type = $is_group_ticket ? 'group' : 'individual';
                                                                                            $skip_count = ($this->input->get('guide') == 'yes' && in_array($site_id, $special_guide_sites));
                                                                                            $saved_ticket = findSavedTicket($saved_tickets_data, $site_id, $adults_num, $child_num, $ticket_type, $skip_count);
                                                                                        }
                                                                                        $adult_ticket = (int) $sites_ticket[0]->entry_ticket_fee;
                                                                                        $child_ticket = $sites_ticket[0]->child_entry_ticket_fee;

                                                                                        if ((int) $sites_ticket[0]->number_of_persons == '0' && ($adult_ticket !== 0 || (int) $child_ticket !== 0)):
                                                                                                    if ($saved_ticket && (isset($saved_ticket['ticket_type']) ? $saved_ticket['ticket_type'] === 'individual' : true)) {
                                                                                                    $adult_ticket = isset($saved_ticket['price']) ? (int)$saved_ticket['price'] : $adult_ticket;
                                                                                                    $child_ticket = isset($saved_ticket['child_price']) ? (int)$saved_ticket['child_price'] : $child_ticket;
                                                                                                    $total_tickets = isset($saved_ticket['total']) ? (int)$saved_ticket['total'] : (int) $adults_num * (int) $adult_ticket + (int) $child_num * (int) $child_ticket;
                                                                                                    $is_saved_ticket = true;
                                                                                                } else {
                                                                                                    // Use master data prices
                                                                                                    $total_tickets = (int) $adults_num * (int) $adult_ticket + (int) $child_num * (int) $child_ticket;
                                                                                                    $is_saved_ticket = false;
                                                                                                }

                                                                                            ?>
                                                                                            <div class="alert alert-dark" data-day="<?php echo $currentDay + 1; ?>" style="margin:0 0 !important;padding:2px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                                <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                                    <div class="col-md-3"><span style="color:#ef2100;float:left;"><i class="fa fa-file-text"></i>Ticket For </span></div>
                                                                                                    <div class="col-md-2">Adult Cost</div>
                                                                                                    <div class="col-md-2">Adults</div>
                                                                                                    <?php if ($child_num != 0): ?>
                                                                                                        <div class="col-md-2">Child Cost</div>
                                                                                                        <div class="col-md-1">Child</div>
                                                                                                    <?php endif; ?>
                                                                                                    <div class="col-md-2">Total</div>    
                                                                                                </div>    
                                                                                                <div class="row ticket-row" data-site-id="<?= $site_id ?>">
                                                                                                    <div class="col-md-3" style="font-weight: 400;"><span style="float:left;"><?php echo $sites_ticket[0]->entry_ticket_for; ?></span></div>
                                                                                                    <div class="col-md-2"><input type="text" class="adult_ticket" value="<?php echo (int) $adult_ticket; ?>" data-adults="<?php echo (int) $adults_num; ?>"> </div>
                                                                                                    <div class="col-md-2"><?php echo (int) $adults_num; ?>
                                                                                                    <?php  
                                                                                                        if ($this->input->get('guide') == 'yes') {
                                                                                                            
                                                                                                            $last_quotation_date = $this->input->get('last_quotation_date');
                                                                                                            $kok_cutoff_date = '2026-03-21 16:05:00';
                                                                                                            // echo $last_quotation_date;
                                                                                                            if( empty($last_quotation_date) || $last_quotation_date > $kok_cutoff_date ) 
                                                                                                            {
                                                                                                                if ($site_id == 4 && $Total_pax < 2) {
                                                                                                                    echo ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                                }
                                                                                                            }else{
                                                                                                                // RULE 1: Site ID 1 → pax < 4
                                                                                                                if ($site_id == 4 && $Total_pax < 4) {
                                                                                                                    echo ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                                }
                                                                                                            }
                                                                                                            
                                                                                                            // RULE 1: Site ID 1  → pax < 4
                                                                                                            if ($site_id == 1 && $Total_pax < 4) {
                                                                                                                echo ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                            }

                                                                                                            // RULE 2: Site ID 297 → pax < 6
                                                                                                            if ($site_id == 297 && $Total_pax < 6) {
                                                                                                                echo ' + ' . ucwords(str_replace('_', ' ', $arr_map[$g['type']]));
                                                                                                            }
                                                                                                        }
                                                                                                        ?></div>
                                                                                                    <?php if ($child_num != 0): ?>
                                                                                                        <div class="col-md-2"><input type="text" class="child_ticket" value="<?php echo (int) $child_ticket; ?>" data-children="<?php echo (int) $child_num; ?>"> </div>
                                                                                                        <div class="col-md-1"> x <?php echo (int) $child_num; ?></div>
                                                                                                    <?php endif; 
                                                                                                    $adult_totals= (int) $adult_ticket * (int) $adults_num;
                                                                                                    if ($this->input->get('guide') == 'yes') {
                                                                                                        
                                                                                                        if( empty($last_quotation_date) || $last_quotation_date > $kok_cutoff_date ) 
                                                                                                        {
                                                                                                            if ($site_id == 4 && $Total_pax < 2) {
                                                                                                                $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                            }
                                                                                                        }else{
                                                                                                            if ($site_id == 4 && $Total_pax < 4) {
                                                                                                                $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                            }
                                                                                                        }
                                                                                                        
                                                                                                        // RULE 1 → site 1 & 4
                                                                                                        if ($site_id == 1 && $Total_pax < 4) {
                                                                                                            $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                        }
                                                    
                                                                                                        // RULE 2 → site 297
                                                                                                        if ($site_id == 297 && $Total_pax < 6) {
                                                                                                            $adult_totals = (int)$adult_ticket * ((int)$adults_num + 1);
                                                                                                        }
                                                                                                    }
                                                                                                    ?>
                                                                                                    <div class="col-md-2">
                                                                                                        <input type="text" class="adult_ticket_row_total" value="<?php echo $adult_totals; ?>" readonly>
                                                                                                        <?php if ($child_num != 0): ?>
                                                                                                            <input type="text" class="child_ticket_row_total" value="<?php echo (int) $child_ticket * (int) $child_num; ?>" readonly>
                                                                                                        <?php endif; ?>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>  
                                                                                            <?php $final_ticket_price = $final_ticket_price + $total_tickets;
                                                                                            ?>
                                                                                        <?php elseif ((int) $sites_ticket[0]->number_of_persons != '0' && (int) $sites_ticket[0]->group_entry_ticket_fee !== 0):
                                                                                            $persons_group = ceil(($adults_num + $child_num) / $sites_ticket[0]->number_of_persons);
                                                                                            $group_ticket_price = $sites_ticket[0]->group_entry_ticket_fee;
                                                                                            $total_tickets = $persons_group * $group_ticket_price;
                                                                                            if ($saved_ticket && (isset($saved_ticket['ticket_type']) ? $saved_ticket['ticket_type'] === 'group' : true)) {
                                                                                                $group_ticket_price = isset($saved_ticket['price']) ? (int)$saved_ticket['price'] : $group_ticket_price;
                                                                                                $total_tickets = isset($saved_ticket['total']) ? (int)$saved_ticket['total'] : $total_tickets;
                                                                                                $is_saved_ticket = true;
                                                                                            } else {
                                                                                                $is_saved_ticket = false;
                                                                                            }
                                                                                            ?>
                                                                                            <div class="alert alert-dark" data-day="<?php echo $currentDay + 1; ?>" style="margin:0 0 !important;padding:2px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                                <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                                    <div class="col-md-3"><span style="color:#ef2100;float:left;"><i class="fa fa-file-text"></i>Ticket For </span></div>
                                                                                                    <div class="col-md-3">Perons in Group</div>
                                                                                                    <div class="col-md-2">Group Cost</div>
                                                                                                    <div class="col-md-2">Group</div>
                                                                                                    <div class="col-md-2">Total</div>    
                                                                                                </div>    
                                                                                                <div class="row ticket-row">
                                                                                                    <div class="col-md-3" style="font-weight: 400;"><span style="float:left;"><?php echo $sites_ticket[0]->entry_ticket_for; ?></span></div>
                                                                                                    <div class="col-md-3"><?= $sites_ticket[0]->number_of_persons ?></div>
                                                                                                    <div class="col-md-2"><input type="text" class="group_ticket" value="<?= $group_ticket_price ?>" data-group-size="<?= $sites_ticket[0]->number_of_persons ?>"></div>
                                                                                                    <div class="col-md-2"> <input type="text" class="group_count" value="<?= $persons_group ?>"></div>
                                                                                                    <div class="col-md-2"><input type="text" class="ticket_total" value="<?php echo $total_tickets; ?>" readonly></div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <?php $final_ticket_price = $final_ticket_price + $total_tickets;
                                                                                            ?>
                                                                                        <?php endif; ?>
                                                                                    <?php endif; 
                                                                                
                                                                                }

                                                                                ?>
                                                                                <?php
                                                                                    // ==================== ENTRANCE DISPLAY (per site) ====================
                                                                                    $site_id = $itinerary_sites_id[$key][$k];

                                                                                    // Ensure totals are initialized before use
                                                                                    $all_day_entrance_adult_total  = $all_day_entrance_adult_total ?? 0;
                                                                                    $all_day_entrance_child_total  = $all_day_entrance_child_total ?? 0;
                                                                                    $all_day_entrance_group_total  = $all_day_entrance_group_total ?? 0;

                                                                                    if (!empty($itinerary_entrance_data[$key][$site_id])):
                                                                                        $json_str = $itinerary_entrance_data[$key][$site_id];
                                                                                        $entrance_data = json_decode($json_str, true);
                                                                                        if ($entrance_data && !empty($entrance_data['entrance_ids']) && $entrance_data['site_id'] == $site_id):
                                                                                            $site_id_from_entrance = $entrance_data['site_id'];
                                                                                            $entrance_ids = $entrance_data['entrance_ids'];

                                                                                            $temp_itinerary['itinerary_entrance'][] = $entrance_ids;
                                                                                            ?>
                                                                                            <div class="alert alert-dark p-2 mt-2">
                                                                                                <?php
                                                                                                $entrance_adult_total = 0;
                                                                                                $entrance_child_total = 0;
                                                                                                $entrance_group_total = 0;

                                                                                                // Pre-fetch all child age ranges for all entrances to avoid multiple queries
                                                                                                $age_ranges_cache = [];
                                                                                                if (!empty($entrance_ids)) {
                                                                                                    $this->db->where_in('entrance_id', $entrance_ids);
                                                                                                    $age_ranges_query = $this->db->get('entrance_child_age_prices');
                                                                                                    foreach ($age_ranges_query->result() as $range) {
                                                                                                        $age_ranges_cache[$range->entrance_id][] = $range;
                                                                                                    }
                                                                                                }

                                                                                                // Retrieve child ages from request (if any)
                                                                                                // $child_ages_input = $this->input->get('child_ages');
                                                                                                // if (is_string($child_ages_input)) {
                                                                                                //     $child_ages = array_map('intval', explode(',', $child_ages_input));
                                                                                                // } else {
                                                                                                //     $child_ages = $child_ages_input ?? [];
                                                                                                // }

                                                                                                $child_ages = $this->input->get('child_ages');

                                                                                                if (!is_array($child_ages)) {
                                                                                                    $child_ages = trim($child_ages, '[]'); // remove brackets
                                                                                                    $child_ages = explode(',', $child_ages);
                                                                                                }

                                                                                                // Clean values
                                                                                                $child_ages = array_map(function($age) {
                                                                                                    return (int) trim($age);
                                                                                                }, $child_ages);

                                                                                                // Remove empty
                                                                                                $child_ages = array_filter($child_ages, function($age) {
                                                                                                    return $age !== 0 || $age === 0; // keep 0 also if valid
                                                                                                });

                                                                                                // Reindex
                                                                                                $child_ages = array_values($child_ages);

                                                                                                // --- Load saved entrance cost data (if any) ---
                                                                                                $saved_entrance_cost = $this->input->get('saved_entrance_cost');
                                                                                                $saved_entrance_data = [];
                                                                                                if (!empty($saved_entrance_cost)) {
                                                                                                    $decoded = json_decode($saved_entrance_cost, true);
                                                                                                    if (is_array($decoded)) {
                                                                                                        foreach ($decoded as $day_data) {
                                                                                                            $day = $day_data['day'];
                                                                                                            if (isset($day_data['entrances']) && is_array($day_data['entrances'])) {
                                                                                                                foreach ($day_data['entrances'] as $entr) {
                                                                                                                    $entr_id = $entr['entrance_id'];
                                                                                                                    $saved_entrance_data[$day][$entr_id] = $entr;
                                                                                                                }
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                }

                                                                                                foreach ($entrance_ids as $idx => $entrance_id):
                                                                                                    // Fetch entrance details including group fields
                                                                                                    $entrance_query = $this->db->query(
                                                                                                        "SELECT id, entrance_name, adult_price, child_price, entrance_child_age, group_price, number_of_persons 
                                                                                                        FROM site_entrance_costs WHERE id = ?",
                                                                                                        [$entrance_id]
                                                                                                    );
                                                                                                    if ($entrance_query->num_rows() == 0) continue;
                                                                                                    $entrance = $entrance_query->row();

                                                                                                    $entrance_name = $entrance->entrance_name;
                                                                                                    $rowId = "ent_row_" . $key . "_" . $k . "_" . $idx;

                                                                                                    $saved_for_day = $saved_entrance_data[$key] ?? [];
                                                                                                    if (empty($saved_for_day)) {
                                                                                                        // maybe saved uses 1-indexed day? Try $key+1 if $key is 0-indexed.
                                                                                                        $saved_for_day = $saved_entrance_data[$key+1] ?? [];
                                                                                                    }
                                                                                                    $saved_entr = $saved_for_day[$entrance_id] ?? null;

                                                                                                    if ($saved_entr) {
                                                                                                        if (isset($saved_entr['adult_price'])) {
                                                                                                            $adult_price = (int)$saved_entr['adult_price'];
                                                                                                        }
                                                                                                        // For group entrances, we might need to override group price later; but saved data shows is_group false, so we ignore.
                                                                                                    }

                                                                                                    // Check if group pricing is enabled for this entrance
                                                                                                    $is_group_entrance = ((int)$entrance->number_of_persons != 0 && (int)$entrance->group_price !== 0);

                                                                                                    if ($is_group_entrance):
                                                                                                        // --- GROUP PRICING ---
                                                                                                        $total_pax = $adults_num + $child_num;
                                                                                                        $groups_needed = ceil($total_pax / $entrance->number_of_persons);
                                                                                                        $group_price = (int)$entrance->group_price;
                                                                                                        // Override group price if saved data exists for group? Saved data not showing group, but we can add.
                                                                                                        if ($saved_entr && isset($saved_entr['group_price'])) {
                                                                                                            $group_price = (int)$saved_entr['group_price'];
                                                                                                        }
                                                                                                        $group_total = $groups_needed * $group_price;

                                                                                                        ?>
                                                                                                        <div class="mb-1 border-bottom pb-2">
                                                                                                            <div class="row g-1 mb-1" style="font-weight:600;">
                                                                                                                <div class="col-3" style="color:#ef2100;">Entrance For</div>
                                                                                                                <div class="col-3">Persons In Group</div>
                                                                                                                <div class="col-2">Group Cost</div>
                                                                                                                <div class="col-2">Group</div>
                                                                                                                <div class="col-2">Total</div>    
                                                                                                            </div>    
                                                                                                            <div class="row g-1 align-items-center">
                                                                                                                <div class="col-3"><strong><?= htmlspecialchars($entrance_name) ?></strong></div>
                                                                                                                <div class="col-3"><?= $entrance->number_of_persons ?></div>
                                                                                                                <div class="col-2">
                                                                                                                    <input type="text" class="entrance_group_price" 
                                                                                                                        data-row="<?= $rowId ?>"
                                                                                                                        data-day="<?= $key ?>"
                                                                                                                        data-site-id="<?= $site_id ?>"
                                                                                                                        data-entrance-id="<?= $entrance_id ?>"
                                                                                                                        data-entrance="<?= htmlspecialchars($entrance_name) ?>"
                                                                                                                        data-group-size="<?= $entrance->number_of_persons ?>"
                                                                                                                        value="<?= $group_price ?>"
                                                                                                                        style="max-width:100px; margin:0 auto;">
                                                                                                                </div>
                                                                                                                <div class="col-2">
                                                                                                                    <input type="text" class="entrance_group_count" 
                                                                                                                        data-row="<?= $rowId ?>"
                                                                                                                        value="<?= $groups_needed ?>"
                                                                                                                        style="max-width:60px; margin:0 auto;">
                                                                                                                </div>
                                                                                                                <div class="col-2">
                                                                                                                    <input type="text" class="entrance_group_total" 
                                                                                                                        data-row="<?= $rowId ?>"
                                                                                                                        value="<?= $group_total ?>" readonly
                                                                                                                        style="max-width:100px; margin:0 auto;">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <?php
                                                                                                        $entrance_group_total += $group_total;

                                                                                                    else:
                                                                                                        // --- INDIVIDUAL PRICING (adult + child) ---
                                                                                                        $adult_price = (int)$entrance->adult_price;
                                                                                                        if ($saved_entr && isset($saved_entr['adult_price'])) {
                                                                                                            $adult_price = (int)$saved_entr['adult_price'];
                                                                                                        }
                                                                                                        $adult_count = $adults_num;
                                                                                                        $adult_total = $adult_price * $adult_count;
                                                                                                        ?>
                                                                                                        <div class="mb-1 border-bottom pb-2">
                                                                                                            <div class="row g-1 mb-1" style="font-weight:600;">
                                                                                                                <div class="col-2" style="color:#ef2100;">Entrance For</div>
                                                                                                                <div class="col-2">Adult Cost</div>
                                                                                                                <div class="col-1">Adults</div>
                                                                                                                <div class="col-2">Adults Total</div>
                                                                                                                <?php if ($child_num != 0): ?>
                                                                                                                    <div class="col-5">Child Details</div>
                                                                                                                <?php endif; ?>
                                                                                                            </div>

                                                                                                            <!-- Adult row -->
                                                                                                            <div class="row g-1 align-items-center">
                                                                                                                <div class="col-2"><strong><?= htmlspecialchars($entrance_name) ?></strong></div>
                                                                                                                <div class="col-2">
                                                                                                                    <input type="text" class="entrance_adult_price" 
                                                                                                                        data-row="<?= $rowId ?>" 
                                                                                                                        data-day="<?= $key ?>" 
                                                                                                                        data-site-id="<?= $site_id ?>" 
                                                                                                                        data-entrance-id="<?= $entrance_id ?>" 
                                                                                                                        data-entrance="<?= htmlspecialchars($entrance_name) ?>" 
                                                                                                                        value="<?= $adult_price ?>" style="max-width:100px; margin:0 auto;">
                                                                                                                </div>
                                                                                                                <div class="col-1 text-center">
                                                                                                                    <span>x <?= $adult_count ?></span>
                                                                                                                    <input type="hidden" class="entrance_adults_count" data-row="<?= $rowId ?>" value="<?= $adult_count ?>">
                                                                                                                </div>
                                                                                                                <div class="col-2">
                                                                                                                    <input type="text" class="entrance_adult_total" data-row="<?= $rowId ?>" value="<?= $adult_total ?>" readonly style="max-width:100px; margin:0 auto;">
                                                                                                                </div>

                                                                                                                <?php if ($child_num != 0): ?>
                                                                                                                    <div class="col-5">
                                                                                                                        <?php
                                                                                                                        // Child handling: age‑based or simple
                                                                                                                        if ($entrance->entrance_child_age == 'yes') {
                                                                                                                            // Use cached age ranges for this entrance
                                                                                                                            $age_ranges = $age_ranges_cache[$entrance_id] ?? [];

                                                                                                                            if (!empty($age_ranges)) {
                                                                                                                                // Count children per age range
                                                                                                                                $range_counts = [];
                                                                                                                                foreach ($age_ranges as $range) {
                                                                                                                                    $range_counts[$range->id] = 0;
                                                                                                                                }
                                                                                                                                foreach ($child_ages as $age) {
                                                                                                                                    foreach ($age_ranges as $range) {
                                                                                                                                        if ($age >= $range->age_from && $age <= $range->age_to) {
                                                                                                                                            $range_counts[$range->id]++;
                                                                                                                                            break;
                                                                                                                                        }
                                                                                                                                    }
                                                                                                                                }

                                                                                                                                // Prepare saved price lookup for age ranges if any
                                                                                                                                $saved_range_prices = [];
                                                                                                                                if ($saved_entr && isset($saved_entr['child_age_ranges']) && is_array($saved_entr['child_age_ranges'])) {
                                                                                                                                    foreach ($saved_entr['child_age_ranges'] as $saved_range) {
                                                                                                                                        $saved_range_prices[$saved_range['age_range_id']] = $saved_range['price'];
                                                                                                                                    }
                                                                                                                                }

                                                                                                                                $child_total_sum = 0;
                                                                                                                                foreach ($age_ranges as $idx_range => $range) {
                                                                                                                                    $count = $range_counts[$range->id];
                                                                                                                                    if ($count == 0) continue;

                                                                                                                                    // Use saved price if available, otherwise default from DB
                                                                                                                                    $price = isset($saved_range_prices[$range->id]) ? (float)$saved_range_prices[$range->id] : (float)$range->price;

                                                                                                                                    $rowId_child = $rowId . "_child_" . $idx_range;
                                                                                                                                    $range_total = $price * $count;
                                                                                                                                    $child_total_sum += $range_total;
                                                                                                                                    ?>
                                                                                                                                    <div class="row g-1 mb-2 child-age-row">
                                                                                                                                        <div class="col-4">Age <?= $range->age_from ?>–<?= $range->age_to ?> years</div>
                                                                                                                                        <div class="col-2">
                                                                                                                                            <input type="text" class="entrance_child_age_price"
                                                                                                                                                data-row="<?= $rowId_child ?>"
                                                                                                                                                data-day="<?= $key ?>"
                                                                                                                                                data-site-id="<?= $site_id ?>"
                                                                                                                                                data-entrance-id="<?= $entrance_id ?>"
                                                                                                                                                data-age-range-id="<?= $range->id ?>"
                                                                                                                                                data-age-from="<?= $range->age_from ?>"
                                                                                                                                                data-age-to="<?= $range->age_to ?>"
                                                                                                                                                value="<?= $price ?>"
                                                                                                                                                style="max-width:100px; margin:0 auto;">
                                                                                                                                        </div>
                                                                                                                                        <div class="col-2 text-center">
                                                                                                                                            <span> x <?= $count ?></span>
                                                                                                                                            <input type="hidden" class="entrance_child_age_count" data-row="<?= $rowId_child ?>" value="<?= $count ?>">
                                                                                                                                        </div>
                                                                                                                                        <div class="col-2">
                                                                                                                                            <input type="text" class="entrance_child_age_total" data-row="<?= $rowId_child ?>" value="<?= $range_total ?>" readonly style="max-width:100px; margin:0 auto;">
                                                                                                                                        </div>
                                                                                                                                    </div>
                                                                                                                                    <?php
                                                                                                                                }
                                                                                                                                $entrance_child_total = $child_total_sum;
                                                                                                                            } else {
                                                                                                                                // No age ranges defined: fallback to simple child price
                                                                                                                                $child_price = (int)$entrance->child_price;
                                                                                                                                $child_count = $child_num;
                                                                                                                                $child_total = $child_price * $child_count;
                                                                                                                                $entrance_child_total = $child_total;
                                                                                                                                ?>
                                                                                                                                <div class="row g-1 align-items-center">
                                                                                                                                    <div class="col-4">Child (standard)</div>
                                                                                                                                    <div class="col-2">
                                                                                                                                        <input type="text" class="entrance_child_price"
                                                                                                                                            data-row="<?= $rowId ?>"
                                                                                                                                            data-day="<?= $key ?>"
                                                                                                                                            data-site-id="<?= $site_id ?>"
                                                                                                                                            data-entrance-id="<?= $entrance_id ?>"
                                                                                                                                            data-entrance="<?= htmlspecialchars($entrance_name) ?>"
                                                                                                                                            value="<?= $child_price ?>"
                                                                                                                                            style="max-width:100px; margin:0 auto;">
                                                                                                                                    </div>
                                                                                                                                    <div class="col-2 text-center">
                                                                                                                                        <span>x <?= $child_count ?></span>
                                                                                                                                        <input type="hidden" class="entrance_children_count" data-row="<?= $rowId ?>" value="<?= $child_count ?>">
                                                                                                                                    </div>
                                                                                                                                    <div class="col-2">
                                                                                                                                        <input type="text" class="entrance_child_total" data-row="<?= $rowId ?>" value="<?= $child_total ?>" readonly style="max-width:100px; margin:0 auto;">
                                                                                                                                    </div>
                                                                                                                                </div>
                                                                                                                                <?php
                                                                                                                            }
                                                                                                                        } else {
                                                                                                                            // Simple child pricing (original behaviour)
                                                                                                                            $child_price = (int)$entrance->child_price;
                                                                                                                            $child_count = $child_num;
                                                                                                                            $child_total = $child_price * $child_count;
                                                                                                                            $entrance_child_total = $child_total;
                                                                                                                            ?>
                                                                                                                            <div class="row g-1 align-items-center">
                                                                                                                                <div class="col-4">Child (standard)</div>
                                                                                                                                <div class="col-2">
                                                                                                                                    <input type="text" class="entrance_child_price"
                                                                                                                                        data-row="<?= $rowId ?>"
                                                                                                                                        data-day="<?= $key ?>"
                                                                                                                                        data-site-id="<?= $site_id ?>"
                                                                                                                                        data-entrance-id="<?= $entrance_id ?>"
                                                                                                                                        data-entrance="<?= htmlspecialchars($entrance_name) ?>"
                                                                                                                                        value="<?= $child_price ?>"
                                                                                                                                        style="max-width:100px; margin:0 auto;">
                                                                                                                                </div>
                                                                                                                                <div class="col-2 text-center">
                                                                                                                                    <span>x <?= $child_count ?></span>
                                                                                                                                    <input type="hidden" class="entrance_children_count" data-row="<?= $rowId ?>" value="<?= $child_count ?>">
                                                                                                                                </div>
                                                                                                                                <div class="col-2">
                                                                                                                                    <input type="text" class="entrance_child_total" data-row="<?= $rowId ?>" value="<?= $child_total ?>" readonly style="max-width:100px; margin:0 auto;">
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                            <?php
                                                                                                                        }
                                                                                                                        ?>
                                                                                                                    </div>
                                                                                                                <?php endif; ?>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <?php
                                                                                                        $entrance_adult_total += $adult_total;
                                                                                                        $entrance_child_total += $entrance_child_total ?? 0;
                                                                                                    endif;
                                                                                                endforeach;
                                                                                                ?>
                                                                                            </div>
                                                                                            <?php
                                                                                            // Add both individual and group totals to the overall day totals
                                                                                            $all_day_entrance_adult_total += $entrance_adult_total;
                                                                                            $all_day_entrance_child_total += $entrance_child_total;
                                                                                            $all_day_entrance_group_total += $entrance_group_total;
                                                                                        endif;
                                                                                    endif;
                                                                                    // ==================== END ENTRANCE DISPLAY ====================
                                                                                ?>

                                                                                <?php  
                                                                                    $activities_total = 0;
                                                                                    if ($itinerary_activities[$key][$k] != ''):
                                                                                        // --- Pre-fetch all activity child age ranges for activities on this day ---
                                                                                        $activity_ids = [];
                                                                                        $activities_list = explode(',', $itinerary_activities[$key][$k]);
                                                                                        foreach ($activities_list as $act) {
                                                                                            $a = explode('_|_', $act);
                                                                                            $act_name = explode('__', $a[0])[0];
                                                                                            $act_query = $this->db->query("SELECT id FROM site_activities_costs WHERE activity = ?", [$act_name]);
                                                                                            if ($act_query->num_rows() > 0) {
                                                                                                $activity_ids[] = $act_query->row()->id;
                                                                                            }
                                                                                        }
                                                                                        $activity_ids = array_unique($activity_ids);

                                                                                        $activity_age_ranges_cache = [];
                                                                                        if (!empty($activity_ids)) {
                                                                                            $this->db->where_in('activity_id', $activity_ids);
                                                                                            $ranges_query = $this->db->get('activity_child_age_prices');
                                                                                            foreach ($ranges_query->result() as $range) {
                                                                                                $activity_age_ranges_cache[$range->activity_id][] = $range;
                                                                                            }
                                                                                        }

                                                                                        // --- Load saved activity cost data (if any) ---
                                                                                        $saved_activity_cost = $this->input->get('saved_activity_cost');
                                                                                        $saved_data = [];
                                                                                        if (!empty($saved_activity_cost)) {
                                                                                            $decoded = json_decode($saved_activity_cost, true);
                                                                                            if (isset($decoded['activity_data']) && is_array($decoded['activity_data'])) {
                                                                                                foreach ($decoded['activity_data'] as $day_data) {
                                                                                                    $day = $day_data['day'];
                                                                                                    if (isset($day_data['activities']) && is_array($day_data['activities'])) {
                                                                                                        foreach ($day_data['activities'] as $act_data) {
                                                                                                            $act_id = $act_data['activity_id'];
                                                                                                            $saved_data[$day][$act_id] = $act_data;
                                                                                                        }
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                        }

                                                                                        ?>
                                                                                        <ol class="alert alert-dark" style="line-height:0.5rem;margin:0 0 !important;margin-top: 5px !important;">
                                                                                            <?php
                                                                                            $temp_itinerary['itinerary_activities'][] = $itinerary_activities[$key][$k];
                                                                                            $activities = explode(',', $itinerary_activities[$key][$k]);
                                                                                            foreach ($activities as $idx => $act):
                                                                                                $a = explode('_|_', $act);
                                                                                                $act_name_prices = explode('__', $a[0]);
                                                                                                $persons = explode('__', $a[1]);
                                                                                                $rowId = "act_row_" . $key . "_" . $k . "_" . $idx;

                                                                                                $activity_name = $act_name_prices[0];
                                                                                                $adult_price = (int)$act_name_prices[1];
                                                                                                $child_price = isset($act_name_prices[2]) ? (int)$act_name_prices[2] : 0;

                                                                                                // $adult_count = (int)$persons[0];
                                                                                                // $child_count = (int)$persons[1];
                                                                                                $adult_count = (int)$this->input->get('number_of_adults');
                                                                                                $child_count = (int)$this->input->get('number_of_child');

                                                                                                // Fetch group pricing fields
                                                                                                $activity_query = $this->db->query("SELECT id, activity_child_age, group_price, number_of_persons FROM site_activities_costs WHERE activity = ?", [$activity_name]);
                                                                                                $activity_id = 0;
                                                                                                $activity_child_age = 'no';
                                                                                                $group_price = 0;
                                                                                                $number_of_persons = 0;
                                                                                                if ($activity_query->num_rows() > 0) {
                                                                                                    $activity_row = $activity_query->row();
                                                                                                    $activity_id = $activity_row->id;
                                                                                                    $activity_child_age = $activity_row->activity_child_age;
                                                                                                    $group_price = (int)$activity_row->group_price;
                                                                                                    $number_of_persons = (int)$activity_row->number_of_persons;
                                                                                                }

                                                                                                $total_pax = $adult_count + $child_count;
                                                                                
                                                                                                $is_group_activity = ($number_of_persons > 0 && $group_price > 0 && $total_pax > 0);
                                                                                 
                                                                                                $site_id = $itinerary_sites_id[$key][$k] ?? '';
                                                                                                if ($is_group_activity):
                                                                                                        $groups_needed = ceil($total_pax / $number_of_persons);
                                                                                                        $group_total = $groups_needed * $group_price;
                                                                                                        $currentDay = $key + 1;

                                                                                                        // Retrieve saved data for THIS activity on THIS day
                                                                                                        $saved_act = $saved_data[$currentDay][$activity_id] ?? null;
                                                                                                        if (isset($saved_act['group_count'])) {
                                                                                                            $groups_needed = (int)$saved_act['group_count'];
                                                                                                        } else {
                                                                                                            $groups_needed = ($number_of_persons > 0) ? ceil($total_pax / $number_of_persons) : 0;
                                                                                                        }
                                                                                                        // Use saved group total if available, otherwise calculate
                                                                                                        if (isset($saved_act['group_total'])) {
                                                                                                            $group_total = (int)$saved_act['group_total'];
                                                                                                        } else {
                                                                                                            $group_total = $groups_needed * $group_price;
                                                                                                        }

                                                                                                        if (isset($saved_act['group_price'])) {
                                                                                                            $group_price = (int)$saved_act['group_price'];
                                                                                                        } else {
                                                                                                            $group_price = $group_price;
                                                                                                        }
                                                                                                                                                                                                                
                                                                                                        ?>
                                                                                                        <div class="activity_section mt-2 row">
                                                                                                            <div class="heading col-lg-4"><strong><b style="color:red;">Activity (Group)</b></strong></div>
                                                                                                            <div class="price col-lg-2"><strong><b>Persons/Group</b></strong></div>
                                                                                                            <div class="qty col-lg-2"><strong><b>Group Cost</b></strong></div>
                                                                                                            <div class="total col-lg-2"><strong><b>Groups</b></strong></div>
                                                                                                            <div class="total col-lg-2"><strong><b>Total</b></strong></div>
                                                                                                        </div>
                                                                                                        <div class="row align-items-center">
                                                                                                            <div class="col-lg-4 mt-2 p-2"><strong><?= implode(' ', array_slice(explode(' ', $activity_name), 0, 5)); ?></strong></div>
                                                                                                            <div class="col-lg-2 mt-2"><?= $number_of_persons ?></div>
                                                                                                            <div class="col-lg-2 mt-2">
                                                                                                                <input type="text" class="activity_group_price"
                                                                                                                    data-row="<?= $rowId ?>"
                                                                                                                    data-day="<?= $key + 1 ?>"
                                                                                                                    data-site-id="<?= $site_id ?>"
                                                                                                                    data-activity-id="<?= $activity_id ?>"
                                                                                                                    data-activity="<?= htmlspecialchars($activity_name) ?>"
                                                                                                                    data-group-size="<?= $number_of_persons ?>"
                                                                                                                    value="<?= $group_price ?>"
                                                                                                                    style="max-width:100px;">
                                                                                                            </div>
                                                                                                            <div class="col-lg-2 mt-2">
                                                                                                                <input type="text" class="activity_group_count"
                                                                                                                    data-row="<?= $rowId ?>"
                                                                                                                    value="<?= $groups_needed ?>"
                                                                                                                    style="max-width:80px;">
                                                                                                                <input type="hidden" class="activity_group_total_val" value="<?= $group_total ?>">
                                                                                                            </div>
                                                                                                            <div class="col-lg-2 mt-1">
                                                                                                                <input type="text" class="activity_group_total_display"
                                                                                                                    data-row="<?= $rowId ?>"
                                                                                                                    value="<?= $group_total ?>"
                                                                                                                    readonly style="max-width:100px;">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <?php
                                                                                                        $activities_total += $group_total;
                                                                                                else:
                                                                                                    $dayIndex = $i;
                                                                                                    ?>
                                                                                                    <div class="activity_section mt-2 row">
                                                                                                        <div class="heading col-lg-3">
                                                                                                            <strong><b style="color:red;">Activity</b></strong>
                                                                                                        </div>
                                                                                                        <div class="price col-lg-3">
                                                                                                            <strong><b>Adult Price</b></strong>
                                                                                                        </div>
                                                                                                        <div class="qty col-lg-3">
                                                                                                            <strong><b>Qty</b></strong>
                                                                                                        </div>
                                                                                                        <div class="total col-lg-3">
                                                                                                            <strong><b>Adult Total</b></strong>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="row <?= $idx == 0 ? 'mt-2' : '' ?>">
                                                                                                        <div class="col-lg-3 mt-3">
                                                                                                            <strong style="font-weight:600;"><?= htmlspecialchars($activity_name) ?></strong>
                                                                                                        </div>
                                                                                                        <div class="col-lg-3 mt-3">
                                                                                                            <input type="number" class="activity_adult_price"
                                                                                                                data-row="<?= $rowId ?>"
                                                                                                                data-day="<?= $dayIndex ?>"
                                                                                                                data-site-id="<?= $site_id ?>"
                                                                                                                data-activity-id="<?= $activity_id ?>"
                                                                                                                data-activity="<?= htmlspecialchars($activity_name) ?>"
                                                                                                                value="<?= $adult_price ?>" style="max-width:60px;">
                                                                                                            <input type="hidden" class="activity_adults_count" data-row="<?= $rowId ?>" value="<?= $adult_count ?>">
                                                                                                        </div>
                                                                                                        <div class="col-lg-3 mt-3">
                                                                                                            x <?= $adult_count ?>
                                                                                                        </div>
                                                                                                        <div class="col-lg-3 mt-3">
                                                                                                            <input type="number" class="activity_adult_total" data-row="<?= $rowId ?>"
                                                                                                                value="<?= $adult_price * $adult_count ?>" readonly style="max-width:80px;">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <li class="<?= $idx == 0 ? 'mt-2' : '' ?>">
                                                                                                        <?php if ($child_num != 0): ?>
                                                                                                        <div class="mt-3">
                                                                                                            <div class="row">
                                                                                                                <div class="col-lg-3">
                                                                                                                    <strong><b>Child Details:</b></strong>
                                                                                                                </div>
                                                                                                                <div class="col-lg-3">
                                                                                                                    <strong><b>Child Prices:</b></strong>
                                                                                                                </div>
                                                                                                                <div class="col-lg-3">
                                                                                                                    <strong><b>Child Qty:</b></strong>
                                                                                                                </div>
                                                                                                                <div class="col-lg-3">
                                                                                                                    <strong><b>Child Total:</b></strong>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                                <?php
                                                                                                                if ($activity_child_age == 'yes') {
                                                                                                                    $age_ranges = $activity_age_ranges_cache[$activity_id] ?? [];
                                                                                                                    if (!empty($age_ranges)) {
                                                                                                                        // Count children per age range (still needed for counts)
                                                                                                                        $range_counts = [];
                                                                                                                        foreach ($age_ranges as $range) {
                                                                                                                            $range_counts[$range->id] = 0;
                                                                                                                        }
                                                                                                                        foreach ($child_ages as $age) {
                                                                                                                            foreach ($age_ranges as $range) {
                                                                                                                                if ($age >= $range->age_from && $age <= $range->age_to) {
                                                                                                                                    $range_counts[$range->id]++;
                                                                                                                                    break;
                                                                                                                                }
                                                                                                                            }
                                                                                                                        }

                                                                                                                        // Prepare saved price lookup for age ranges if any
                                                                                                                        $saved_range_prices = [];
                                                                                                                        if (isset($saved_act['child_age_ranges']) && is_array($saved_act['child_age_ranges'])) {
                                                                                                                            foreach ($saved_act['child_age_ranges'] as $saved_range) {
                                                                                                                                $saved_range_prices[$saved_range['age_range_id']] = $saved_range['price'];
                                                                                                                            }
                                                                                                                        }

                                                                                                                        $child_total_sum = 0;
                                                                                                                        foreach ($age_ranges as $idx_range => $range) {
                                                                                                                            $count = $range_counts[$range->id];
                                                                                                                            if ($count == 0) continue;

                                                                                                                            // Use saved price if available, otherwise default from DB
                                                                                                                            $price = isset($saved_range_prices[$range->id]) ? (float)$saved_range_prices[$range->id] : (float)$range->price;
                                                                                                                            $rowId_child = $rowId . "_child_" . $idx_range;
                                                                                                                            $range_total = $price * $count;
                                                                                                                            $child_total_sum += $range_total;
                                                                                                                            ?>
                                                                                                                            <div class="row g-1 mt-2 activity-child-age-row">
                                                                                                                                <div class="col-lg-3 mt-1">Age <?= $range->age_from ?>–<?= $range->age_to ?> years</div>
                                                                                                                                <div class="col-lg-3 mt-1">
                                                                                                                                    <input type="text" class="activity_child_age_price"
                                                                                                                                        data-row="<?= $rowId_child ?>"
                                                                                                                                        data-day="<?= $dayIndex ?>"
                                                                                                                                        data-site-id="<?= $site_id ?>"
                                                                                                                                        data-activity-id="<?= $activity_id ?>"
                                                                                                                                        data-age-range-id="<?= $range->id ?>"
                                                                                                                                        data-age-from="<?= $range->age_from ?>"
                                                                                                                                        data-age-to="<?= $range->age_to ?>"
                                                                                                                                        value="<?= $price ?>"
                                                                                                                                        style="max-width:100px;">
                                                                                                                                </div>
                                                                                                                                <div class="col-lg-3 mt-1">
                                                                                                                                        <span class="ms-2"> x <?= $count ?></span>
                                                                                                                                    <input type="hidden" class="activity_child_age_count" data-row="<?= $rowId_child ?>" value="<?= $count ?>">
                                                                                                                                </div>
                                                                                                                                <div class="col-lg-3 mt-1">
                                                                                                                                    <input type="text" class="activity_child_age_total" data-row="<?= $rowId_child ?>"
                                                                                                                                        value="<?= $range_total ?>" readonly style="max-width:100px;">
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                            <?php
                                                                                                                        }
                                                                                                                        $activity_child_total = $child_total_sum;
                                                                                                                    } else {
                                                                                                                        // No age ranges defined: fallback to simple child price from string
                                                                                                                        // Also check if saved data has a child_total or child_price? For simplicity, we use default.
                                                                                                                        $child_total = $child_price * $child_count;
                                                                                                                        $activity_child_total = $child_total;
                                                                                                                        ?>
                                                                                                                        <div class="row g-1 mt-2">
                                                                                                                            <div class="col-lg-3 mt-1">Child (standard)</div>
                                                                                                                            <div class="col-lg-3 mt-1">
                                                                                                                                <input type="number" class="activity_child_price"
                                                                                                                                    data-row="<?= $rowId ?>"
                                                                                                                                    data-day="<?= $dayIndex ?>"
                                                                                                                                    data-site-id="<?= $site_id ?>"
                                                                                                                                    data-activity-id="<?= $activity_id ?>"
                                                                                                                                    data-activity="<?= htmlspecialchars($activity_name) ?>"
                                                                                                                                    value="<?= $child_price ?>" style="max-width:100px;">
                                                                                                                            </div>
                                                                                                                            <div class="col-lg-3 mt-1">
                                                                                                                                <span class="ms-2"> x <?= $child_count ?></span>
                                                                                                                                <input type="hidden" class="activity_children_count" data-row="<?= $rowId ?>" value="<?= $child_count ?>">
                                                                                                                            </div>
                                                                                                                            <div class="col-lg-3 mt-1">
                                                                                                                                <input type="number" class="activity_child_total" data-row="<?= $rowId ?>"
                                                                                                                                    value="<?= $child_total ?>" readonly style="max-width:100px;">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                        <?php
                                                                                                                    }
                                                                                                                } else {
                                                                                                                    // Simple child pricing – use saved adult price? Not needed; child price may be overridden via saved data? Not in structure.
                                                                                                                    $child_total = $child_price * $child_count;
                                                                                                                    $activity_child_total = $child_total;
                                                                                                                    ?>
                                                                                                                    <div class="row g-1 mt-2">
                                                                                                                        <div class="col-lg-3 mt-1">Child (standard)</div>
                                                                                                                        <div class="col-lg-3 mt-1">
                                                                                                                            <input type="number" class="activity_child_price"
                                                                                                                                data-row="<?= $rowId ?>"
                                                                                                                                data-day="<?= $dayIndex ?>"
                                                                                                                                data-site-id="<?= $site_id ?>"
                                                                                                                                data-activity-id="<?= $activity_id ?>"
                                                                                                                                data-activity="<?= htmlspecialchars($activity_name) ?>"
                                                                                                                                value="<?= $child_price ?>" style="max-width:100px;">
                                                                                                                        </div>
                                                                                                                        <div class="col-lg-3 mt-1">
                                                                                                                            <span class="ms-2"> x <?= $child_count ?></span>
                                                                                                                            <input type="hidden" class="activity_children_count" data-row="<?= $rowId ?>" value="<?= $child_count ?>">
                                                                                                                        </div>
                                                                                                                        <div class="col-lg-3 mt-1">
                                                                                                                            <input type="number" class="activity_child_total" data-row="<?= $rowId ?>"
                                                                                                                                value="<?= $child_total ?>" readonly style="max-width:100px;">
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                    <?php
                                                                                                                }
                                                                                                                ?>
                                                                                                            </div>
                                                                                                        <?php endif; ?>
                                                                                                    </li>
                                                                                                    <input type="hidden" name="itinerary_activities_<?= $i ?>[]"
                                                                                                        value="<?= $activity_name . ' Adult: ' . $adult_count . ' Child: ' . $child_count ?>">
                                                                                                    <?php
                                                                                                    // Add to total: adult total is always $adult_price * $adult_count
                                                                                                    $activities_total += $adult_price * $adult_count;
                                                                                                    // Add child total (simple or age-based)
                                                                                                    $activities_total += $activity_child_total ?? 0;
                                                                                                endif;
                                                                                                    ?>
                                                                                            <?php endforeach; ?>
                                                                                        </ol>
                                                                                    <?php endif; ?>
                                                                                    <?php $all_day_activities_total += $activities_total; 
                                                                                ?>

                                                                                <?php 
                                                                                $saved_created_date = $this->input->get('saved_created_date') ?? '';
                                                                                $site_outside_cost = 'no'; 
                                                                                $cutoff_date = '2026-02-24';
                                                                                if ((empty($saved_created_date) || date('Y-m-d', strtotime($saved_created_date)) > $cutoff_date)) {
                                                                                    if (is_numeric($site_id)) {
                                                                                        $site_result = $this->common_model->get_data('sites', '', '', 'outcity_cost', 'id = ' . (int)$site_id, '', false);
                                                                                        if (!empty($site_result) && isset($site_result[0])) {
                                                                                            $site_outside_cost = $site_result[0]->outcity_cost ?? 'no';
                                                                                        }
                                                                                    }
                                                                                }
                                                                                if ((!$skipOutsideCharge || $site_outside_cost === 'yes') &&!empty($outsidecity_transportation) && $this->input->get('chk_vehicle[]') != ''):
                                                                                    $qnty = $this->input->get('vehicle_quantity[]');
                                                                                    $vehicles = $this->input->get('chk_vehicle[]');
                                                                                    if (!empty($outsidecity_transportation)):
                                                                                        ?>
                                                                                        <div class="alert alert-dark mt-3" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                                                            <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">
                                                                                                <div class="col-md-2"><span style="color:#ef2100;"><i class="fa fa-taxi"></i> Outside City</span></div>
                                                                                                <div class="col-md-3">Vehicle Name</div>
                                                                                                <div class="col-md-2">Price</div>
                                                                                                <div class="col-md-2">Parking</div>
                                                                                                <div class="col-md-1">Qty.</div>
                                                                                                <div class="col-md-2">Total</div>
                                                                                            </div>
                                                                                            <?php
                                                                                            $transportation_total2 = 0;
                                                                                            $outside_toll_price = 0;
                                                                                            foreach ($outsidecity_transportation as $d):
                                                                                                $key_index = array_search($d->id, $vehicles);
                                                                                                if ($key_index !== false):
                                                                                                    // Default (from DB)
                                                                                                    $price = $d->price;
                                                                                                    $toll = $d->toll_price;
                                                                                                    $parking = $d->parking_price;
                                                                                                    $qty = $qnty[$key_index];
                                                                                                    $total = ($price + $parking) * $qty;

                                                                                                    if (isset($savedBySiteVehicle[$site_id][$d->vehicle_name])) 
                                                                                                    {
                                                                                                        $saved   = $savedBySiteVehicle[$site_id][$d->vehicle_name];
                                                                                                        $price   = $saved['price'];
                                                                                                        $toll    = $saved['toll'];
                                                                                                        $parking = $saved['parking'];
                                                                                                        $qty     = $saved['qty'];
                                                                                                        $total   = $saved['total'];
                                                                                                    }
                                                                                                    ?>
                                                                                                    <div class="row outside-transport-row" style="line-height: 15px;margin-top: 2px;">
                                                                                                        <div class="col-md-2"></div>
                                                                                                        <div class="col-md-3">
                                                                                                            <?= $d->vehicle_name ?><br>
                                                                                                            Toll: <input type="text" name="" class="out_toll" value="<?= $toll ?>">
                                                                                                        </div>
                                                                                                        <div class="col-md-2"><input type="text" name="" class="out_price" value="<?= $price ?>"></div>
                                                                                                        <div class="col-md-2"><input type="text" name="" class="out_parking" value="<?= $parking ?>"></div>
                                                                                                        <div class="col-md-1"><input type="text" class="out_qty" value="<?= $qty ?>"></div>
                                                                                                        <div class="col-md-2"><input type="text" class="out_total" value="<?= $total ?>" readonly></div>
                                                                                                    </div>
                                                                                                    <?php
                                                                                                    $transportation_total2 = $transportation_total2 + $total;
                                                                                                    $outside_toll_price += $toll;
                                                                                                endif;
                                                                                            endforeach;
                                                                                            ?>
                                                                                            <input type="hidden" class="total-outside" name="hdn_transportation_outside_<?= $key ?>" value="<?= $transportation_total2 ?>">
                                                                                            <input type="hidden" class="site-id" value="<?= $site_id ?>">
                                                                                            <input type="hidden" class="site-name" value="<?= htmlspecialchars($sitescene_name) ?>">
                                                                                        </div>
                                                                                        <?php $all_days_outside_transport += $transportation_total2; ?>
                                                                                    <?php endif; ?>
                                                                                    <?php $outsidecity_flag = false; ?>
                                                                                <?php endif; ?>

                                                                                <input type="hidden" name="itinerary_title_<?= $i ?>[]" value="<?php echo urldecode($itinerary_sites[$key][$k]); ?>">
                                                                                <input type="hidden" name="itinerary_title_search_<?= $i ?>[]" value="<?php echo urldecode($itinerary_sites[$key][$k]); ?>">
                                                                                <input type="hidden" name="itinerary_sites_id_<?= $i ?>[]" value="<?php echo urldecode($itinerary_sites_id[$key][$k]); ?>">
                                                                                <input type="hidden" name="itinerary_text_<?= $i ?>[]" value="<?php echo urldecode($itinerary_sites[$key][$k]); ?>">
                                                                                <input type="hidden" name="itinerary_remarks_<?= $i ?>[]" value="">
                                                                                <input type="hidden" name="itinerary_time_<?= $i ?>[]" value="">
                                                                                <?php if($sites_ticket[0]->entry_ticket == 'yes'){ 
                                                                                    $ticket_for = $sites_ticket[0]->entry_ticket_for;
                                                                                    $site_name = $sites_ticket[0]->site_name;
                                                                                
                                                                                    if (!empty($ticket_for)) {
                                                                                        $ticket_for_with_site = $ticket_for . ' (' . $site_name . ')';?>
                                                                                        <input type="hidden" name="itinerary_entry_ticket_<?= $i ?>[]" value="<?= htmlspecialchars($ticket_for_with_site, ENT_QUOTES, 'UTF-8'); ?>">
                                                                                <?php } 
                                                                                } ?>

                                                                            </div>
                                                                        <?php endforeach; ?>
                                                                    <?php else:
                                                                        $guide_days[$key] = 0;
                                                                    endif;
                                                                    
                                                                    $itinerary_date = $list->date;
                                                                    if (!array_key_exists($key + 1, $template_content) || $itinerary_date != $template_content[$key + 1]->date):
                                                                        $quotation_itinerary['itinerary_sites_id_' . $i] = !empty($temp_itinerary) ? $temp_itinerary : [];
                                                                        $temp_itinerary = []; ?>

                                                                            <!-- ================== MEAL DETAILS TABLE - MOVED TO END ================== -->
                                                                                
                                                                        <?php
                                                                            if ($this->input->get('meal') == 'yes') {

                                                                                // Retrieve child parameters
                                                                                $cutoff_date_meal = '2026-02-26 00:00:00';
                                                                                $child_ages = $this->input->get('child_ages');
                                                                                $child_count = (int)$this->input->get('number_of_child');

                                                                                // Convert child_ages to an array if needed
                                                                                if (is_string($child_ages) && !empty($child_ages)) {
                                                                                    $decoded = json_decode($child_ages, true);
                                                                                    if (is_array($decoded)) {
                                                                                        $child_ages = $decoded;
                                                                                    } else {
                                                                                        $child_ages = array_map('intval', explode(',', $child_ages));
                                                                                    }
                                                                                } elseif (!is_array($child_ages)) {
                                                                                    $child_ages = [];
                                                                                }

                                                                                $cutoff_child_meal = '2026-03-26 00:00:00';
                                                                                // $saved_created_meal_date = $this->input->get('saved_created_date') ?? '';
                                                                                $saved_created_meal_date = $this->input->get('last_quotation_date') ?? '';
                                                                                if ($saved_created_meal_date > $cutoff_child_meal || $saved_created_meal_date == '') {
                                                                                    $adults_count = (int)$this->input->get('number_of_adults');
                                                                                    $child_count_display = $child_count;
                                                                                } else {
                                                                                    $adults_count = (int)$this->input->get('number_of_adults') + $child_count;
                                                                                    $child_count_display = 0;
                                                                                    $child_ages = [];
                                                                                    $child_count = 0;
                                                                                }

                                                                                $total_persons = $adults_count + $child_count;

                                                                                // ------------------------------------------------------------------
                                                                                // Build lookup arrays for saved data
                                                                                // ------------------------------------------------------------------
                                                                                $saved_meal_json = is_string($meal_price_data) ? json_decode($meal_price_data, true) : (is_array($meal_price_data) ? $meal_price_data : []);
                                                                                $saved_entertainment_json = is_string($belly_dance_data) ? json_decode($belly_dance_data, true) : (is_array($belly_dance_data) ? $belly_dance_data : []);
                                                                                $saved_meal_data = $saved_meal_json ?: [];
                                                                                $saved_entertainment_data = $saved_entertainment_json ?: [];

                                                                                // We'll use these to store the final data for hidden inputs
                                                                                $all_day_meal_prices = [];
                                                                                $all_day_entertainment = [];

                                                                                // ------------------------------------------------------------------
                                                                                // Determine day key for the current day
                                                                                // ------------------------------------------------------------------
                                                                                $current_day_number = $key + 1;
                                                                                $day_key = ($this->input->get('days') == 'all') ? "Day_{$current_day_number}" : "day_{$current_day_number}";

                                                                                $has_meals_for_day = false;

                                                                                echo '<div class="alert mt-2" style="background-color:#3333;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">';
                                                                                echo '<h6 align="left" style="margin-bottom:5px;color:#ef2100; font-weight:600"><i class="fa fa-cutlery"></i> Meals</h6>';
                                                                                echo '<table border="1" cellpadding="6" cellspacing="0" class="table table-sm table-bordered text-center" data-day-key="' . $day_key . '">';
                                                                                echo '<thead>';
                                                                                echo '<th>Meal Type</th>';
                                                                                echo '<th>Cuisine Type</th>';
                                                                                echo '<th>Price (Adult)</th>';
                                                                                echo '<th>Adult Count</th>';
                                                                                echo '<th>Adult Total</th>';
                                                                                if ($child_count_display > 0 && ($saved_created_meal_date > $cutoff_child_meal || $saved_created_meal_date == '')) {
                                                                                    echo '<th>Child Age Group</th>';
                                                                                    echo '<th>Child Price</th>';
                                                                                    echo '<th>Child Count</th>';
                                                                                    echo '<th>Child Total</th>';
                                                                                }
                                                                                echo '</tr>';
                                                                                echo '</thead><tbody>';

                                                                                // ------------------------------------------------------------------
                                                                                // CASE 1: MEALS APPLY TO ALL DAYS (data_meal['all'])
                                                                                // ------------------------------------------------------------------
                                                                                if (isset($data_meal['all'])) {
                                                                                    $day_form_key = ($this->input->get('days') == 'all') ? "Day_{$current_day_number}" : "day_{$current_day_number}";

                                                                                    foreach ($data_meal['all'] as $buffet_type => $meal_ids) {
                                                                                        foreach ($meal_ids as $meal_id => $val) {
                                                                                            if ($val != 1) continue;

                                                                                            $meal_info = $this->db
                                                                                                ->select('buffet, price, child_price, child_with_age')
                                                                                                ->from('meal_per_person_cost')
                                                                                                ->where('id', $meal_id)
                                                                                                ->where('ctype', $cusine)
                                                                                                ->where('country', $country_id)
                                                                                                ->where('status', 'active')
                                                                                                ->get()
                                                                                                ->row();

                                                                                            if (!$meal_info) continue;

                                                                                            // --- Get saved data for this day/meal (if exists) ---
                                                                                            $saved_meal = $saved_meal_data[$day_form_key][$meal_id] ?? null;

                                                                                            // --- Adult price and total ---
                                                                                            if ($saved_meal && isset($saved_meal['adult']['price'])) {
                                                                                                $adult_price = (float)$saved_meal['adult']['price'];
                                                                                                $adult_total = (float)$saved_meal['adult']['total'];
                                                                                            } else {
                                                                                                $adult_price = (float)$meal_info->price;
                                                                                                if ($country == 'kazakhstan') {
                                                                                                    if ($total_persons < 4 && $total_persons > 0) {
                                                                                                        $adult_price = round(($adult_price * 4) / $total_persons);
                                                                                                    }
                                                                                                }
                                                                                                $adult_total = $adult_price * $adults_count;
                                                                                            }

                                                                                            // --- Child groups ---
                                                                                            if ($saved_meal && isset($saved_meal['child_groups'])) {
                                                                                                $child_groups = $saved_meal['child_groups'];
                                                                                            } else {
                                                                                                $child_groups = [];
                                                                                                if ($child_count_display > 0 && ($saved_created_meal_date > $cutoff_child_meal || $saved_created_meal_date == '')) {
                                                                                                    if (isset($meal_info->child_with_age) && $meal_info->child_with_age == 'yes') {
                                                                                                        $age_prices = $this->db
                                                                                                            ->select('age_from, age_to, price')
                                                                                                            ->from('meal_child_age_price')
                                                                                                            ->where('meal_id', $meal_id)
                                                                                                            ->where('status', 'active')
                                                                                                            ->get()
                                                                                                            ->result();

                                                                                                        if (!empty($age_prices)) {
                                                                                                            $temp_groups = [];
                                                                                                            foreach ($child_ages as $age) {
                                                                                                                foreach ($age_prices as $ap) {
                                                                                                                    if ($age >= $ap->age_from && $age <= $ap->age_to) {
                                                                                                                        $key = $ap->age_from . '-' . $ap->age_to;
                                                                                                                        if (!isset($temp_groups[$key])) {
                                                                                                                            $temp_groups[$key] = [
                                                                                                                                'range' => $key,
                                                                                                                                'price' => (float)$ap->price,
                                                                                                                                'count' => 0,
                                                                                                                                'total' => 0
                                                                                                                            ];
                                                                                                                        }
                                                                                                                        $temp_groups[$key]['count']++;
                                                                                                                        break;
                                                                                                                    }
                                                                                                                }
                                                                                                            }
                                                                                                            foreach ($temp_groups as &$group) {
                                                                                                                $group['total'] = $group['price'] * $group['count'];
                                                                                                                $child_groups[] = $group;
                                                                                                            }
                                                                                                        }
                                                                                                    } else {
                                                                                                        $child_price = isset($meal_info->child_price) ? (float)$meal_info->child_price : 0;
                                                                                                        $child_groups[] = [
                                                                                                            'range' => 'Child (Flat)',
                                                                                                            'price' => $child_price,
                                                                                                            'count' => $child_count_display,
                                                                                                            'total' => $child_price * $child_count_display
                                                                                                        ];
                                                                                                    }
                                                                                                }
                                                                                            }

                                                                                            // Store for hidden input
                                                                                            $all_day_meal_prices[$day_form_key][$meal_id] = [
                                                                                                'adult' => [
                                                                                                    'price' => $adult_price,
                                                                                                    'count' => $adults_count,
                                                                                                    'total' => $adult_total
                                                                                                ],
                                                                                                'child_groups' => $child_groups,
                                                                                                'child_with_age' => $meal_info->child_with_age ?? 'no'
                                                                                            ];

                                                                                            $has_meals_for_day = true;

                                                                                            // --- Output main row (with first child group if any) ---
                                                                                            $show_child_columns = ($child_count_display > 0 && !empty($child_groups));
                                                                                            $first_group = $show_child_columns ? $child_groups[0] : null;

                                                                                            echo '<tr data-meal-id="' . $meal_id . '" ' . ($first_group ? 'data-group="' . htmlspecialchars($first_group['range']) . '"' : '') . '>';
                                                                                            echo '<td>' . ucwords(str_replace('_', ' ', $meal_info->buffet)) . '</td>';
                                                                                            echo '<td>' . $cusine . '</td>';
                                                                                            echo '<td><input type="number" class="meal-price form-control form-control-sm" name="meal_price[' . $day_form_key . '][' . $meal_id . ']" value="' . $adult_price . '" data-persons="' . $adults_count . '"></td>';
                                                                                            echo '<td>' . $adults_count . '</td>';
                                                                                            echo '<td><input type="number" class="meal-total form-control form-control-sm" value="' . $adult_total . '" readonly></td>';

                                                                                            if ($first_group) {
                                                                                                echo '<td>' . $first_group['range'] . '</td>';
                                                                                                echo '<td><input type="number" class="child-price form-control form-control-sm" name="child_price[' . $day_form_key . '][' . $meal_id . '][' . htmlspecialchars($first_group['range']) . ']" value="' . $first_group['price'] . '"></td>';
                                                                                                echo '<td><input type="number" class="child-count-input form-control form-control-sm" name="child_count[' . $day_form_key . '][' . $meal_id . '][' . htmlspecialchars($first_group['range']) . ']" value="' . $first_group['count'] . '" readonly></td>';
                                                                                                echo '<td><input type="number" class="child-total form-control form-control-sm" value="' . $first_group['total'] . '" readonly></td>';
                                                                                            } elseif ($show_child_columns) {
                                                                                                echo '<td colspan="4"></td>';
                                                                                            }
                                                                                            echo '</tr>';

                                                                                            // Output extra child rows if more than one group
                                                                                            if (count($child_groups) > 1) {
                                                                                                for ($j = 1; $j < count($child_groups); $j++) {
                                                                                                    $group = $child_groups[$j];
                                                                                                    echo '<tr data-meal-id="' . $meal_id . '" data-group="' . htmlspecialchars($group['range']) . '">';
                                                                                                    echo '<td colspan="2"></td>';
                                                                                                    echo '<td></td><td></td><td></td>';
                                                                                                    echo '<td>' . $group['range'] . '</td>';
                                                                                                    echo '<td><input type="number" class="child-price form-control form-control-sm" name="child_price[' . $day_form_key . '][' . $meal_id . '][' . htmlspecialchars($group['range']) . ']" value="' . $group['price'] . '"></td>';
                                                                                                    echo '<td><input type="number" class="child-count-input form-control form-control-sm" name="child_count[' . $day_form_key . '][' . $meal_id . '][' . htmlspecialchars($group['range']) . ']" value="' . $group['count'] . '" readonly></td>';
                                                                                                    echo '<td><input type="number" class="child-total form-control form-control-sm" value="' . $group['total'] . '" readonly></td>';
                                                                                                    echo '</tr>';
                                                                                                }
                                                                                            }

                                                                                            // --- Belly Dance (Entertainment) ---
                                                                                            if (empty($saved_created_meal_date) || date('Y-m-d', strtotime($saved_created_meal_date)) > $cutoff_date_meal) {
                                                                                                $entertainment = $this->db
                                                                                                    ->select('price')
                                                                                                    ->from('meal_entertainment_cost')
                                                                                                    ->where('meal_id', $meal_id)
                                                                                                    ->where('status', 'active')
                                                                                                    ->get()
                                                                                                    ->row();

                                                                                                if ($entertainment && $entertainment->price > 0) {
                                                                                                    $belly_price = (float)$entertainment->price;
                                                                                                    $belly_qty = 1;
                                                                                                    if (isset($saved_entertainment_data[$day_form_key][$meal_id])) {
                                                                                                        $belly_price = $saved_entertainment_data[$day_form_key][$meal_id]['price'];
                                                                                                        $belly_qty   = $saved_entertainment_data[$day_form_key][$meal_id]['qty'];
                                                                                                    }
                                                                                                    $belly_total = $belly_price * $belly_qty;

                                                                                                    echo '<tr>';
                                                                                                    echo '<td>Belly Dance</td>';
                                                                                                    echo '<td>' . $cusine . '</td>';
                                                                                                    echo '<td><input type="number" class="meal-dance-price form-control form-control-sm" name="entertainment_price[' . $day_form_key . '][' . $meal_id . '][belly_dance]" value="' . $belly_price . '"></td>';
                                                                                                    echo '<td><input type="number" class="meal-price-qty form-control form-control-sm" name="entertainment_qty[' . $day_form_key . '][' . $meal_id . '][belly_dance]" value="' . $belly_qty . '"></td>';
                                                                                                    echo '<td><input type="number" class="meal-total form-control form-control-sm" value="' . $belly_total . '" readonly></td>';
                                                                                                    if ($show_child_columns) echo '<td colspan="4"></td>';
                                                                                                    echo '</tr>';

                                                                                                    $all_day_entertainment[$day_form_key][$meal_id] = [
                                                                                                        'price' => $belly_price,
                                                                                                        'qty'   => $belly_qty,
                                                                                                        'total' => $belly_total
                                                                                                    ];
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }
                                                                                // ------------------------------------------------------------------
                                                                                // CASE 2: MEALS ARE DAY‑SPECIFIC (data_meal[$day_key])
                                                                                // ------------------------------------------------------------------
                                                                                elseif (isset($data_meal[$day_key])) {
                                                                                    foreach ($data_meal[$day_key] as $buffet_type => $meal_ids) {
                                                                                        foreach ($meal_ids as $meal_id => $val) {
                                                                                            if ($val != 1) continue;

                                                                                            $meal_info = $this->db
                                                                                                ->select('buffet, price, child_price, child_with_age')
                                                                                                ->from('meal_per_person_cost')
                                                                                                ->where('id', $meal_id)
                                                                                                ->where('ctype', $cusine)
                                                                                                ->where('country', $country_id)
                                                                                                ->where('status', 'active')
                                                                                                ->get()
                                                                                                ->row();

                                                                                            if (!$meal_info) continue;

                                                                                            // --- Saved data for this day/meal ---
                                                                                            $saved_meal = $saved_meal_data[$day_key][$meal_id] ?? null;

                                                                                            // --- Adult price and total ---
                                                                                            if ($saved_meal && isset($saved_meal['adult']['price'])) {
                                                                                                $adult_price = (float)$saved_meal['adult']['price'];
                                                                                                $adult_total = (float)$saved_meal['adult']['total'];
                                                                                            } else {
                                                                                                $adult_price = (float)$meal_info->price;
                                                                                                if ($country == 'kazakhstan') {
                                                                                                    if ($total_persons < 4 && $total_persons > 0) {
                                                                                                        $adult_price = round(($adult_price * 4) / $total_persons);
                                                                                                    }
                                                                                                }
                                                                                                $adult_total = $adult_price * $adults_count;
                                                                                            }

                                                                                            // --- Child groups ---
                                                                                            if ($saved_meal && isset($saved_meal['child_groups'])) {
                                                                                                $child_groups = $saved_meal['child_groups'];
                                                                                            } else {
                                                                                                $child_groups = [];
                                                                                                if ($child_count_display > 0 && ($saved_created_meal_date > $cutoff_child_meal || $saved_created_meal_date == '')) {
                                                                                                    if (isset($meal_info->child_with_age) && $meal_info->child_with_age == 'yes') {
                                                                                                        $age_prices = $this->db
                                                                                                            ->select('age_from, age_to, price')
                                                                                                            ->from('meal_child_age_price')
                                                                                                            ->where('meal_id', $meal_id)
                                                                                                            ->where('status', 'active')
                                                                                                            ->get()
                                                                                                            ->result();

                                                                                                        if (!empty($age_prices)) {
                                                                                                            $temp_groups = [];
                                                                                                            foreach ($child_ages as $age) {
                                                                                                                foreach ($age_prices as $ap) {
                                                                                                                    if ($age >= $ap->age_from && $age <= $ap->age_to) {
                                                                                                                        $key = $ap->age_from . '-' . $ap->age_to;
                                                                                                                        if (!isset($temp_groups[$key])) {
                                                                                                                            $temp_groups[$key] = [
                                                                                                                                'range' => $key,
                                                                                                                                'price' => (float)$ap->price,
                                                                                                                                'count' => 0,
                                                                                                                                'total' => 0
                                                                                                                            ];
                                                                                                                        }
                                                                                                                        $temp_groups[$key]['count']++;
                                                                                                                        break;
                                                                                                                    }
                                                                                                                }
                                                                                                            }
                                                                                                            foreach ($temp_groups as &$group) {
                                                                                                                $group['total'] = $group['price'] * $group['count'];
                                                                                                                $child_groups[] = $group;
                                                                                                            }
                                                                                                        }
                                                                                                    } else {
                                                                                                        $child_price = isset($meal_info->child_price) ? (float)$meal_info->child_price : 0;
                                                                                                        $child_groups[] = [
                                                                                                            'range' => 'Child (Flat)',
                                                                                                            'price' => $child_price,
                                                                                                            'count' => $child_count_display,
                                                                                                            'total' => $child_price * $child_count_display
                                                                                                        ];
                                                                                                    }
                                                                                                }
                                                                                            }

                                                                                            // Store for hidden input
                                                                                            $all_day_meal_prices[$day_key][$meal_id] = [
                                                                                                'adult' => [
                                                                                                    'price' => $adult_price,
                                                                                                    'count' => $adults_count,
                                                                                                    'total' => $adult_total
                                                                                                ],
                                                                                                'child_groups' => $child_groups,
                                                                                                'child_with_age' => $meal_info->child_with_age ?? 'no'
                                                                                            ];

                                                                                            $has_meals_for_day = true;

                                                                                            // --- Output main row ---
                                                                                            $show_child_columns = ($child_count_display > 0 && !empty($child_groups));
                                                                                            $first_group = $show_child_columns ? $child_groups[0] : null;

                                                                                            echo '<tr data-meal-id="' . $meal_id . '" ' . ($first_group ? 'data-group="' . htmlspecialchars($first_group['range']) . '"' : '') . '>';
                                                                                            echo '<td>' . ucwords(str_replace('_', ' ', $meal_info->buffet)) . '</td>';
                                                                                            echo '<td>' . $cusine . '</td>';
                                                                                            echo '<td><input type="number" class="meal-price form-control form-control-sm" name="meal_price[' . $day_key . '][' . $meal_id . ']" value="' . $adult_price . '" data-persons="' . $adults_count . '"></td>';
                                                                                            echo '<td>' . $adults_count . '</td>';
                                                                                            echo '<td><input type="number" class="meal-total form-control form-control-sm" value="' . $adult_total . '" readonly></td>';

                                                                                            if ($first_group) {
                                                                                                echo '<td>' . $first_group['range'] . '</td>';
                                                                                                echo '<td><input type="number" class="child-price form-control form-control-sm" name="child_price[' . $day_key . '][' . $meal_id . '][' . htmlspecialchars($first_group['range']) . ']" value="' . $first_group['price'] . '"></td>';
                                                                                                echo '<td><input type="number" class="child-count-input form-control form-control-sm" name="child_count[' . $day_key . '][' . $meal_id . '][' . htmlspecialchars($first_group['range']) . ']" value="' . $first_group['count'] . '" readonly></td>';
                                                                                                echo '<td><input type="number" class="child-total form-control form-control-sm" value="' . $first_group['total'] . '"></td>';
                                                                                            } elseif ($show_child_columns) {
                                                                                                echo '<td colspan="4"></td>';
                                                                                            }
                                                                                            echo '</tr>';

                                                                                            // Output extra child rows if more than one group
                                                                                            if (count($child_groups) > 1) {
                                                                                                for ($j = 1; $j < count($child_groups); $j++) {
                                                                                                    $group = $child_groups[$j];
                                                                                                    echo '<tr data-meal-id="' . $meal_id . '" data-group="' . htmlspecialchars($group['range']) . '">';
                                                                                                    echo '<td colspan="2"></td>';
                                                                                                    echo '<td></td><td></td><td></td>';
                                                                                                    echo '<td>' . $group['range'] . '</td>';
                                                                                                    echo '<td><input type="number" class="child-price form-control form-control-sm" name="child_price[' . $day_key . '][' . $meal_id . '][' . htmlspecialchars($group['range']) . ']" value="' . $group['price'] . '"></td>';
                                                                                                    echo '<td><input type="number" class="child-count-input form-control form-control-sm" name="child_count[' . $day_key . '][' . $meal_id . '][' . htmlspecialchars($group['range']) . ']" value="' . $group['count'] . '" readonly></td>';
                                                                                                    echo '<td><input type="number" class="child-total form-control form-control-sm" value="' . $group['total'] . '" readonly></td>';
                                                                                                    echo '</tr>';
                                                                                                }
                                                                                            }

                                                                                            // --- Belly Dance (Entertainment) ---
                                                                                            if (empty($saved_created_meal_date) || date('Y-m-d', strtotime($saved_created_meal_date)) > $cutoff_date_meal) {
                                                                                                $entertainment = $this->db
                                                                                                    ->select('price')
                                                                                                    ->from('meal_entertainment_cost')
                                                                                                    ->where('meal_id', $meal_id)
                                                                                                    ->where('status', 'active')
                                                                                                    ->get()
                                                                                                    ->row();

                                                                                                if ($entertainment && $entertainment->price > 0) {
                                                                                                    $belly_price = (float)$entertainment->price;
                                                                                                    $belly_qty = 1;
                                                                                                    if (isset($saved_entertainment_data[$day_key][$meal_id])) {
                                                                                                        $belly_price = $saved_entertainment_data[$day_key][$meal_id]['price'];
                                                                                                        $belly_qty   = $saved_entertainment_data[$day_key][$meal_id]['qty'];
                                                                                                    }
                                                                                                    $belly_total = $belly_price * $belly_qty;

                                                                                                    echo '<tr>';
                                                                                                    echo '<td>Belly Dance</td>';
                                                                                                    echo '<td>' . $cusine . '</td>';
                                                                                                    echo '<td><input type="number" class="meal-dance-price form-control form-control-sm" name="entertainment_price[' . $day_key . '][' . $meal_id . '][belly_dance]" value="' . $belly_price . '"></td>';
                                                                                                    echo '<td><input type="number" class="meal-price-qty form-control form-control-sm" name="entertainment_qty[' . $day_key . '][' . $meal_id . '][belly_dance]" value="' . $belly_qty . '"></td>';
                                                                                                    echo '<td><input type="number" class="meal-total form-control form-control-sm" value="' . $belly_total . '" readonly></td>';
                                                                                                    if ($show_child_columns) echo '<td colspan="4"></td>';
                                                                                                    echo '</tr>';

                                                                                                    $all_day_entertainment[$day_key][$meal_id] = [
                                                                                                        'price' => $belly_price,
                                                                                                        'qty'   => $belly_qty,
                                                                                                        'total' => $belly_total
                                                                                                    ];
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }

                                                                                // If no meals for this day, show placeholder
                                                                                if (!$has_meals_for_day) {
                                                                                    echo '<tr><td colspan="9">No meals for this day</td></tr>';
                                                                                }

                                                                                echo '</tbody></table>';
                                                                                echo '</div>'; // close alert div
                                                                            ?>
                                    
                                                                        <input type="hidden" id="meal_type_daywise_price_<?= $current_day_number ?>" name="meal_type_daywise_price[<?= $day_key ?>]" value='<?= json_encode($all_day_meal_prices[$day_key] ?? []) ?>'>
                                                                        <input type="hidden" id="entertainment_daywise_data_<?= $current_day_number ?>" name="entertainment_daywise_data[<?= $day_key ?>]" value='<?= json_encode($all_day_entertainment[$day_key] ?? []) ?>'>
                                                                        <!-- ================== END MEAL TABLE ================== -->
                                                                        <?php }
                                                                        ?>
                                                                        </li>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                            
                                                            <input type="radio" name="rdo-edit" class="rdo hide" value="new">
                                                        <?php endif; ?>
                                                    </ul>
                    </div>
                                <!--div class="col-md-2">Remarks</div-->
                    
                </div>
                                        
                        <input type="hidden" id="hdn-operational-days" value="">
                        <input type="hidden" name="markup_percentage" value="<?=$this->input->get('markup_percentage')?>">
                        <input type="hidden" name="hotel_markup_percentage" value="<?=$hotel_markup_percentage;?>">
                        <!-- <input type="hidden" name="hdn_final_ticket_price" id="hdn_final_ticket_price" value="<?php echo $final_ticket_price; ?>"/> -->
                        <?php echo form_close(); ?>
                    </div>	
                                    
                                    <div class="col-lg-4">
                                        <div id="msg"></div>
                                        <?php echo form_open_multipart('', ['id' => 'frm1']); ?>
										
                                        <div class="row">
                                            <div class="col-lg-6 p-t-20 hide">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <select name="itinerary_type" id="itinerary_type"
                                                        class="mdl-textfield__input" style="padding-top:13px;">
                                                        <option value=""></option>
                                                        <option value="sitescene">Sightseeing</option>
                                                        <!--option value="activity">Activity</option>
                                                        <option value="night-life">Night Life</option>
                                                        <option value="restaurants">Restaurants</option>
                                                        <option value="transfers">Transfers</option>
                                                        <option value="miscellaneous">Miscellaneous</option-->
                                                    </select>
                                                    <label class="mdl-textfield__label">Suggestions</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 p-t-20 hide">
                                                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"
                                                    style="padding-top:27px;">
                                                    <select name="itinerary_values" id="itinerary_values"
                                                        class="mdl-textfield__input" style="padding-top:13px;">
                                                        <option value=""></option>
                                                    </select>
                                                    <!--label class="mdl-textfield__label">Select..</label-->
                                                </div>
                                            </div>
                                            <div class="col-lg-6 p-t-20 hide">
                                                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"
                                                    style="display: inline-flex;">
                                                    <input type="text" name="" class="mdl-textfield__input dt-date-show"
                                                        value="" style="width:90%;" readonly>
                                                    <input type="date" id="frm_date" name=""
                                                        class="mdl-textfield__input dt-date" style="width:7%;">
                                                    <label class="mdl-textfield__label">Date</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 p-t-20 hide">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input type="time" id="frm_time" name=""
                                                        class="mdl-textfield__input">
                                                    <label class="mdl-textfield__label">Time</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 hide" id="chk_suggestions"
                                                style="background-color:#f8fcff;display:none;padding:7px;word-wrap:break-word;">

                                            </div>
                                            <div class="col-lg-12 p-t-20 hide">
                                                <label class="" style="font-weight: 600;font-size: 14px">Title</label>
                                                <textarea class="form-control" name="title" id="title" required=""></textarea>
                                                <script>
                                                    CKEDITOR.replace('title');
                                                </script>
                                                <br>
                                            </div>
											
                                            <div class="col-lg-8 p-t-2 hide">
						                    <div id="msg-show" style=""></div>
                                            </div>
                                            <div class="col-lg-4 p-t-2 hide">
                                                <button type="button" class="btn btn-primary" id="btn-add-update" style="float:right;">Add & Update >></button><br>
                                            </div>
                                            
                                            <div class="col-lg-12 p-t-20">
                                                <div class="panel-group" id="accordion">
                                                        <div class="">
                                                                <div class="">
                                                                        <h6 class="panel-title"><i class="fa fa-edit"></i>
                                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">
                                                                        Inclusions</a>
                                                                        </h6>
                                                                </div>
                                                                <div id="collapse1" class="panel-collapse collapse in">
                                                                        <div class="panel-body">
                                                                                <textarea class="form-control" name="inclusions" id="inclusions" required="">
                                                                                <ul>
                                                                                        <?php if(!empty($transportation)){ ?>
                                                                                                <li>Complimentary access to&nbsp;Free-WiFi&nbsp;in the vehicle during tours.</li>
                                                                                                <li>Welcome with chocolates &amp; refreshing napkins.</li>
                                                                                                <li>All transfers &amp; sightseeing by private vehicle&nbsp;(&nbsp;<?php echo implode(' , ', array_column($transportation, 'vehicle_name')); ?>&nbsp;)&nbsp;for 12 Hrs (10AM – 10PM Only, Within City Limits)&nbsp;&nbsp;&nbsp;</li>
                                                                                                <li>All transfers &amp; sightseeing include services of an English-speaking&nbsp;Guide.</li>
                                                                                        <?php } if(!empty($airport_transfer_in)){  ?>
                                                                                                <li>Airport meet&nbsp;&amp; greet by our English-speaking staff.</li>
                                                                                        <?php } 
                                                                                        $itinerary_html = $this->input->get('hdn_itinerary_content');
                                                                                        if(!empty($itinerary_html)){
                                                                                                foreach($itinerary_html AS $html){
                                                                                                        foreach($html AS $li){
                                                                                                                echo '<li>'.$li.'</li>';
                                                                                        }}} ?>
                                                                                        <li>2 bottles of water per person during all excursions &amp; transfers.</li>
                                                                                        <li>A parting gift courtesy&nbsp;Kazin DMC.&nbsp;</li>
                                                                                        <li>Hotel taxes included.</li>
                                                                                        <li>24 x 7 assistance by our ground staff.</li>
                                                                                </ul>
                                                                                </textarea>
                                                                                <script>
                                                                                        CKEDITOR.replace('inclusions');
                                                                                </script>
                                                                        </div>
                                                                </div>
                                                        </div>
                                                        <div class="">
                                                                <div class="">
                                                                        <h6 class="panel-title"><i class="fa fa-edit"></i>
                                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">
                                                                        Exclusions</a>
                                                                        </h6>
                                                                </div>
                                                                <div id="collapse2" class="panel-collapse collapse">
                                                                        <div class="panel-body">
                                                                                <textarea class="form-control" name="exclusions" id="exclusions" required="">
                                                                                <ol><li>Extra excursions. Any expenditure of Personal nature. E.g., Laundry, Tips, phone calls etc.</li><li>Meals, unless or otherwise specified in the above quote.</li><li>Anything not mentioned above</li><li>Entrance charges to Nightclubs, monuments etc.</li><li>Consumption of food &amp; beverages at Nightclub/s.</li><li>Beverage consumption during lunches &amp; dinner.<br></li></ol>
                                                                                </textarea>
                                                                                <script>
                                                                                        CKEDITOR.replace('exclusions');
                                                                                </script>
                                                                        </div>
                                                                </div>
                                                        </div>
                                                        <div class="">
                                                                <div class="">
                                                                        <h6 class="panel-title"><i class="fa fa-edit"></i>
                                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">
                                                                        Important Notes</a>
                                                                        </h6>
                                                                </div>
                                                                <div id="collapse3" class="panel-collapse collapse in">
                                                                    <div class="panel-body">
                                                                        <textarea class="form-control" name="important_notes" id="important_notes" required="">
                                                                        <ol>
                                                                            <li>Airfare is not included and may change at the time of finalization of the booking.</li>
                                                                            <li>The above package is based on the exact number of PAX mentioned.</li>
                                                                            <li>Check-in time: 14:00 – 15:00 hrs & Check-out time: 11:00 – 12:00 hrs, and may vary by property.</li>
                                                                            <li>The above is just a quotation and is subject to availability &amp; currency fluctuation.</li>
                                                                            <li>Above is just a quote and we are not holding reservations.</li>
                                                                            <li>While we may make recommendations for hotels all around the world, we do not guarantee and are not responsible for the services or the hardware provided by the hotel/s suggested by us. We strongly urge you to do your own research and make an informed choice.</li>
                                                                            <li><b>Some hotels may require a mandatory security deposit of USD 100–200 per room, per stay (refundable as per hotel policy).</b><br></li>
                                                                        </ol>
                                                                        </textarea>
                                                                        <script>
                                                                            CKEDITOR.replace('important_notes');
                                                                        </script>
                                                                    </div>
                                                                </div>
                                                        </div>
                                                        <div class="">
                                                                <div class="">
                                                                        <h6 class="panel-title"><i class="fa fa-edit"></i>
                                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">
                                                                        Cancellation Policy</a>
                                                                        </h6>
                                                                </div>
                                                                <div id="collapse4" class="panel-collapse collapse">
                                                                        <div class="panel-body">
                                                                                <textarea class="form-control" name="cancellation_policy" id="cancellation_policy" required="">
                                                                                <p><strong>Standard FIT Cancellation Policy</strong></p><ul><li style="margin-left: 47.25pt;">Within 72 hrs of departure – 100% Non-Refundable</li><li style="margin-left: 47.25pt;">Before 72 hrs of Departure – Nil Cancellation</li></ul><p><strong>Groups Cancellation Policy - 100% Non-Refundable once booked</strong></p>
                                                                                </textarea>
                                                                                <script>
                                                                                    CKEDITOR.replace('cancellation_policy');
                                                                                </script>
                                                                        </div>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>
                                    </div>
                                        <?php echo form_close(); ?>
                                    </div>
                                </div>
                        <div class="my-card">
                                <?php 
                                 $updown_total=0;
                        if($this->input->get('hotel') == 'yes'){  
                             if($this->input->get('hdn_group_type') == 'family')
                            {
                                $hotel_costing = $hotel_names = []; 
                                $num = 1;
                                $hotel_nights = [];
                                $number_of_nights = $this->input->get('number_of_nights');
                                $nights = 1;

                                $quotation_hotel_details = [];
                                $hotel_costing_category_wise = [];
                                $hotel_costing_category_wise_child_cnb = [];
                                $hotel_costing_category_wise_child_cwb = [];
                                $hotel_names_category_wise  = [];
                                $hotel_room_category_names_wise = [];
                                $temp_arr = [];

                                // NEW: Arrays to store per-person CNB and CWB costs
                                $hotel_cnb_per_person = [];
                                $hotel_cwb_per_person = [];

                                foreach($this->input->get('hotel_category') AS $category){ 
                                $hotel_costing = [];
                                $hotel_names = [];
                                $temp_arr = ['hotel_category'=>$category];  

                                if(array_key_exists('chk_all_hotels', $this->input->get()))
                                {
                                    $allHotelsArr = [];
                                    for($i = 1; $i <= $number_of_nights; $i++){
                                        $nightHotels = $this->input->get('hdn_night_'.$i.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                        if(!empty($nightHotels)){
                                            sort($nightHotels);
                                            $allHotelsArr[] = implode('|', $nightHotels);
                                        }
                                    }
                                    $allSameHotels = count(array_unique($allHotelsArr)) === 1;
                                    if($allSameHotels){
                                        $number_of_nights = 1;
                                        $nights = $this->input->get('number_of_nights');
                                        if ($this->input->get('early_checkin') == 'on') {
                                            $nights++;
                                        }
                                    } else {
                                        $number_of_nights = $this->input->get('number_of_nights');
                                        $nights = 1;

                                        $hotelNightWise = [];
                                        for($i = 1; $i <= $this->input->get('number_of_nights'); $i++){
                                            $nightHotels = $this->input->get('hdn_night_'.$i.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                            if(!empty($nightHotels)){
                                                foreach($nightHotels as $hId){
                                                    if($hId == '') continue;
                                                    if(!isset($hotelNightWise[$hId])) $hotelNightWise[$hId] = 0;
                                                    $hotelNightWise[$hId]++;
                                                }
                                            }
                                        }
                                        $hotel_nights[$category] = $hotelNightWise;
                                    }
                                }
                                ?>
                                <div class="col-md-12 text-center pt-2">
                                    <h5 class="bold" style="padding: 10px;background-color: #f1f6f9;"><?php echo $category; ?></h5>
                                </div> 
                                <?php
                                $hotel_night_count = [];
                                for ($n = 1; $n <= $number_of_nights; $n++) { 
                                    $hdn_hotel_ids = $this->input->get('hdn_night_'.$n.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                    if (!empty($hdn_hotel_ids)) {
                                        $uniqueHotels = array_unique($hdn_hotel_ids);

                                        foreach ($uniqueHotels as $list) {
                                            if ($list == '') continue;

                                // Initialize array if not already
                                if (!isset($hotel_night_count[$list])) {
                                    $hotel_night_count[$list] = [];
                                }

                                // Add night number instead of incrementing count
                                $hotel_night_count[$list][] = $n;
                            }
                        }
                    }

                    $earlyCheckinHotels = [];
                    if ($this->input->get('early_checkin') == 'on') {
                        $day1_hotels = $this->input->get('hdn_night_1_'.str_replace(' ', '_', strtolower($category)).'_ids');
                        if (!empty($day1_hotels)) {
                            foreach ($day1_hotels as $day1_hotel_id) {
                                if ($day1_hotel_id != '') {
                                    $earlyCheckinHotels[] = $day1_hotel_id;
                                    $hotel_night_count[$day1_hotel_id] = $hotel_night_count[$day1_hotel_id] ?? [];
                                    $hotel_night_count[$day1_hotel_id][] = 0; 
                                
                                }
                            }
                        }
                    }

                    for($n=1;$n<=$number_of_nights;$n++){ 
                        $temp_arr['night'] = $n;
                        
                    ?>
                    <div class="card-body row">
                            
                        <?php
                        $hdn_hotel_ids = $this->input->get('hdn_night_'.$n.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                        foreach($hdn_hotel_ids AS $list){
                            if($list == ''){ continue; }
                            
                            $hotel_grand_total_adult = 0;
                            $hotel_grand_total_child_cnb = 0;
                            $hotel_grand_total_child_cwb = 0;
                            
                            // NEW: Variables for CNB and CWB per-person calculation
                            $total_cnb_children_count = 0;
                            $total_cnb_cost = 0;
                            $total_cwb_children_count = 0;
                            $total_cwb_cost = 0;
                            
                            // Track if CNB/CWB exists for this hotel
                            $hasCNBForHotel = false;
                            $hasCWBForHotel = false;
                            
                            $where = 'hotels.id = '.$list;
                            $hotel_name = $this->common_model->get_data('hotels','', '', 'hotels.name,hotels.id, hotels.city, hotels.destination',$where, '', $count = false);
                            $temp_category_all = [];
                            $hotel_id = $hotel_name[0]->id ?? ''; 
                            if (in_array($hotel_id, $earlyCheckinHotels)) {
                                $night_text = '(Nights + Early Checkin)';
                            } else {
                                $night_text = '(Nights)';
                            }
                            
                            if (!empty($hotel_name) && isset($hotel_name[0]->id)) {
                                $currentDestination = $hotel_name[0]->destination;
                                $isOutsideDestination = (strtolower($currentDestination) !== strtolower($main_arrival_city));

                                $temp_arr_1 = $temp_arr + [
                                        'hotel_name' => $hotel_name[0]->name,
                                        'hotel_city' => $hotel_name[0]->city,
                                        'hotel_id'   => $hotel_name[0]->id
                                    ];
                            } else {
                                    $temp_arr_1 = $temp_arr + [
                                        'hotel_name' => 'NA (Proceed without hotel)',
                                        'hotel_city' => '',
                                        'hotel_id'   => 0
                                    ];
                            }
                            
                        ?>
                                
                            <?php if(!empty($this->input->get('night_'.$n.'_category_ids_'.$list)) && $this->input->get('hotel')=='yes'){
                                    $grand_total_chld = 0;
                                    $grand_total=0;
                                    $temp_category_all = []; ?>
                                    
                                    <div class="col-md-6" style="border:1px solid;">
                                        <div class="col-md-12 text-center bg-info" style="color:#FFF;font-weight:600;padding:2px;">
                                            <h5 class="bold"><?php echo ($this->input->get('hotel')=='yes')?'Hotel Costing ('.ucfirst($hotel_name[0]->name).')':'<label style="color:#ff0202;">Without Hotel</label>'; ?></h5>
                                        </div>
                                    <?php   
                                    
                                    foreach($this->input->get('night_'.$n.'_category_ids_'.$list) AS $c){
                                        $k=0;
                                        $category_arr = explode('_', $c);
                                
                                        $cat_key = str_replace(' ', '_', $category);
                                        if (!isset($hotel_room_category_names_wise[$cat_key])) {
                                            $hotel_room_category_names_wise[$cat_key] = [];
                                        }
                                    if (!isset($hotel_room_category_names_wise[$cat_key][$hotel_name[0]->id])) {
                                            $hotel_room_category_names_wise[$cat_key][$hotel_name[0]->id] = [];
                                        }
                                        if (!in_array($category_arr[1], $hotel_room_category_names_wise[$cat_key][$hotel_name[0]->id])) {
                                            $hotel_room_category_names_wise[$cat_key][$hotel_name[0]->id][] = $category_arr[1];
                                        }
                            ?>
                            
                                <div class="row mb-2">
                                    <div class="col-md-12 bold text-center">&nbsp;</div>
                                    <div class="col-md-4 bold">Category</div>
                                    <div class="col-md-8 bold" style="text-align:right;">Costing</div>
                                </div>

                                <div class="row p-2 bg-grey" style="line-height:1.2">             
                                    <div class="col-md-4" style="font-weight:600;"><?php echo $category_arr[1]; ?></div>
                                    <div class="col-md-8 hotel-block" style="text-align:right;" >
                                        <ul style="list-style-type:none;font-size: inherit;line-height: inherit;">
                                            <?php 
                                                $sub_total = 0;
                                                $sub_total_adult = 0;
                                                $sub_total_child_cnb = 0;
                                                $sub_total_child_cwb = 0;
                                                $tt=0;
                                                $temp_category = [];
                                                foreach($this->input->get('night_'.$n.'_'.$category_arr[0].'_'.$list.'_hotel_prices') AS $key=>$val){
                                                    $total_adult=0;
                                                    $total_child_cnb=0;
                                                    $total_child_cwb=0;
                                                    $temp_category[] = ['room_type'=>$val,'room_count'=>$this->input->get($category_arr[0].'_room_cnt')[$key]];
                                                    
                                                    foreach($val AS $pr){
                                                        $prices = explode(' ',$pr);
                                                        $str = $pr;
                                                        // Separate room occupancy
                                                        preg_match('/\d+\((A|C)\)/', $str, $matchesOccupancy);
                                                        $room_occupancy = isset($matchesOccupancy[0]) ? $matchesOccupancy[0] : '';
                                                        $isChild = strpos($room_occupancy, '(C)') !== false;
                                                        $occLabel = [
                                                            '1(A)' => 'Single Occupancy',
                                                            '2(A)' => 'Double Occupancy',
                                                            '3(A)' => 'Triple Occupancy',
                                                            '1(C)' => 'Single Child Occupancy',
                                                            '2(C)' => 'Double Child Occupancy',
                                                            '3(C)' => 'Triple Child Occupancy',
                                                        ];
                                                        $occupancyText = $occLabel[$room_occupancy] ?? '';
                                                        
                                                        // NEW: Calculate child count for CNB and CWB
                                                        if ($isChild) {
                                                            preg_match('/\d+/', $room_occupancy, $matches);
                                                            $childCount = isset($matches[0]) ? (int)$matches[0] : 1;
                                                            
                                                            if (strpos($pr, 'CNB') !== false) {
                                                                $total_cnb_children_count += $childCount * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                            } else if (strpos($pr, 'CWB') !== false) {
                                                                $total_cwb_children_count += $childCount * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                            } else {
                                                                // Default to CNB if no type specified
                                                                $total_cnb_children_count += $childCount * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                            }
                                                        }
                                                ?>
                                            <li>
                                                <div class="hotel-row"
                                                    data-category="<?= str_replace(' ', '_', $category) ?>"
                                                    data-hotel-id="<?= htmlspecialchars($hotel_id) ?>"
                                                    data-room="<?= htmlspecialchars($category_arr[1]) ?>" 
                                                    data-occupancy="<?= $occupancyText ?>"
                                                    data-type="<?= $isChild ? 'child' : 'adult' ?>">
                                                <?php
                                                
                                                $hotel_nights_array = $hotel_night_count[$hotel_name[0]->id] ?? [1]; 
                                                $hotel_night_value = count($hotel_nights_array);
                                                $indexKey = $hotel_name[0]->id . '_' . $c . '_' . $tt;
                                                if($number_of_nights !=1){
                                                    echo $pr ?><input type="text" value="<?=$prices[1];?>" class="per-night" style="max-width:70px !important;" data-nights="<?= $hotel_night_value ?>" data-rooms="<?= $this->input->get($category_arr[0].'_room_cnt')[$key]; ?>" data-index="<?= $indexKey ?>" data-type="<?= $isChild ? 'child' : 'adult' ?>"> x <?=$hotel_night_value.$night_text ?> = <label style="font-weight:600;">
                                                    <?php  
                                                    $amt=$hotel_night_value*$prices[1]; 
                                                    if($isChild) {
                                                        // Check if it's CNB or CWB
                                                        if (strpos($pr, 'CNB') !== false) {
                                                            $total_child_cnb = $total_child_cnb + $amt;
                                                            $hasCNBForHotel = true;
                                                            // NEW: Accumulate total CNB cost
                                                            $total_cnb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        } else if (strpos($pr, 'CWB') !== false) {
                                                            $total_child_cwb = $total_child_cwb + $amt;
                                                            $hasCWBForHotel = true;
                                                            // NEW: Accumulate total CWB cost
                                                            $total_cwb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        } else {
                                                            // Default to CNB if no type specified
                                                            $total_child_cnb = $total_child_cnb + $amt;
                                                            $hasCNBForHotel = true;
                                                            // NEW: Accumulate total CNB cost
                                                            $total_cnb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        }
                                                    } else {
                                                        $total_adult=$total_adult+$amt;
                                                    }
                                                    ?>
                                                    <input type="text" value="<?=$amt;?>" class="night-total" data-index="<?= $indexKey ?>" data-type="<?= $isChild ? 'child' : 'adult' ?>" style="max-width:90px !important;" readonly>
                                                <?php  }else{
                                                    echo $pr . '<br>';?><input type="text" value="<?=$prices[1];?>" class="per-night" style="max-width:70px !important;" data-nights="<?= $nights ?>"  data-rooms="<?= $this->input->get($category_arr[0].'_room_cnt')[$key]; ?>" data-index="<?= $indexKey ?>" data-type="<?= $isChild ? 'child' : 'adult' ?>"> x <?=$nights.$night_text ?> = <label style="font-weight:600;">
                                                    <?php  
                                                    $amt=$nights*$prices[1];
                                                    if($isChild) {
                                                        if (strpos($pr, 'CNB') !== false) {
                                                            $total_child_cnb = $total_child_cnb + $amt;
                                                            $hasCNBForHotel = true;
                                                            // NEW: Accumulate total CNB cost
                                                            $total_cnb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        } else if (strpos($pr, 'CWB') !== false) {
                                                            $total_child_cwb = $total_child_cwb + $amt;
                                                            $hasCWBForHotel = true;
                                                            // NEW: Accumulate total CWB cost
                                                            $total_cwb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        } else {
                                                            $total_child_cnb = $total_child_cnb + $amt;
                                                            $hasCNBForHotel = true;
                                                            // NEW: Accumulate total CNB cost
                                                            $total_cnb_cost += $amt * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                                        }
                                                    } else {
                                                        $total_adult=$total_adult+$amt;
                                                    }
                                                    ?>
                                                    <input type="text" value="<?=$amt;?>" class="night-total" data-index="<?= $indexKey ?>" data-type="<?= $isChild ? 'child' : 'adult' ?>" style="max-width:90px !important;" readonly>
                                                <?php } ?></label></div></li>
                                            <?php   } ?>
                                            <li class="mb-2">Number Of Rooms: <?=$this->input->get($category_arr[0].'_room_cnt')[$key]; 
                                            $total_adult = $total_adult * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                            $total_child_cnb = $total_child_cnb * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                            $total_child_cwb = $total_child_cwb * $this->input->get($category_arr[0].'_room_cnt')[$key];
                                            ?></li>
                                            <hr style="margin-top:0;margin-bottom:8px;">
                                            
                                            <?php 
                                            $sub_total_adult = $sub_total_adult + $total_adult;  
                                            $sub_total_child_cnb = $sub_total_child_cnb + $total_child_cnb;
                                            $sub_total_child_cwb = $sub_total_child_cwb + $total_child_cwb; 
                                            $tt++;
                                        }  
                                            ?>

                                            <li>
                                                <span style="font-weight: 600;border-top: 1px solid #a19e9e;border-bottom: 1px solid #a19e9e;">
                                                    Adult Total : <input type="text" value="<?=$sub_total_adult?>" class="hotel-sub-total-adult" style="max-width:90px !important;" readonly>
                                                </span>
                                            </li>
                                        <?php 
                                            // Check if this specific category has CNB or CWB
                                            $hasCategoryCNB = false;
                                            $hasCategoryCWB = false;

                                            foreach($this->input->get('night_'.$n.'_'.$category_arr[0].'_'.$list.'_hotel_prices') AS $key=>$val){
                                                foreach($val AS $pr){
                                                    if (strpos($pr, 'CNB') !== false) {
                                                        $hasCategoryCNB = true;
                                                    }
                                                    if (strpos($pr, 'CWB') !== false) {
                                                        $hasCategoryCWB = true;
                                                    }
                                                }
                                            }

                                            if ($hasCategoryCNB): ?>
                                            <li>
                                                <span style="font-weight: 600;border-top: 1px solid #a19e9e;border-bottom: 1px solid #a19e9e;">
                                                    Child CNB Total : <input type="text" value="<?=$sub_total_child_cnb?>" class="hotel-sub-total-child-cnb" style="max-width:90px !important;" readonly>
                                                </span>
                                            </li>
                                            <?php endif; ?>
                                            <?php if ($hasCategoryCWB): ?>
                                            <li>
                                                <span style="font-weight: 600;border-top: 1px solid #a19e9e;border-bottom: 1px solid #a19e9e;">
                                                    Child CWB Total : <input type="text" value="<?=$sub_total_child_cwb?>" class="hotel-sub-total-child-cwb" style="max-width:90px !important;" readonly>
                                                </span>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                                    <?php 
                                    $hotel_grand_total_adult += $sub_total_adult; 
                                    $hotel_grand_total_child_cnb += $sub_total_child_cnb;
                                    $hotel_grand_total_child_cwb += $sub_total_child_cwb;
                                    $temp_category_all[$c] = $temp_category;
                                    $grand_total = $hotel_grand_total_adult;
                                    $grand_total_chld_cnb = $hotel_grand_total_child_cnb;
                                    $grand_total_chld_cwb = $hotel_grand_total_child_cwb;
                                    
                            }  ?> 
                            <div class="row">
                                <div class="col-md-12 text-right" style="font-weight:600;font-size:15px;">
                                    <span style="float:right;">
                                        Adult Grand Total: <input type="text" value="<?=$hotel_grand_total_adult?>" class="hotel-grand-total" style="max-width:120px !important;" readonly><br>
                                        <?php 
                                        // Check if there are any CNB child occupancies for this hotel
                                        $hasCNB = false;
                                        $hasCWB = false;
                                        
                                        // Check through all room categories to see if CNB or CWB exists
                                        foreach($this->input->get('night_'.$n.'_category_ids_'.$list) AS $c){
                                            $category_arr = explode('_', $c);
                                            foreach($this->input->get('night_'.$n.'_'.$category_arr[0].'_'.$list.'_hotel_prices') AS $key=>$val){
                                                foreach($val AS $pr){
                                                    if (strpos($pr, 'CNB') !== false) {
                                                        $hasCNB = true;
                                                    }
                                                    if (strpos($pr, 'CWB') !== false) {
                                                        $hasCWB = true;
                                                    }
                                                }
                                            }
                                        }
                                        
                                        if ($hasCNB): ?>
                                        Child CNB Grand Total: <input type="text" value="<?=$hotel_grand_total_child_cnb?>" class="hotel-grand-total-child-cnb" style="max-width:120px !important;" readonly><br>
                                        <?php endif; ?>
                                        <?php if ($hasCWB): ?>
                                        Child CWB Grand Total: <input type="text" value="<?=$hotel_grand_total_child_cwb?>" class="hotel-grand-total-child-cwb" style="max-width:120px !important;" readonly><br>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php 
                            // NEW: Calculate and store per-person CNB and CWB costs
                            $catKey = str_replace(' ', '_', $category);
                            $hotelId = $hotel_name[0]->id ?? 0;
                            
                            // Calculate CNB per person
                            if ($total_cnb_children_count > 0 && $total_cnb_cost > 0) {
                                $cnb_per_person = $total_cnb_cost / $total_cnb_children_count;
                                
                                if (!isset($hotel_cnb_per_person[$catKey])) {
                                    $hotel_cnb_per_person[$catKey] = [];
                                }
                                $hotel_cnb_per_person[$catKey][$hotelId] = $cnb_per_person;
                            }
                            
                            // Calculate CWB per person
                            if ($total_cwb_children_count > 0 && $total_cwb_cost > 0) {
                                $cwb_per_person = $total_cwb_cost / $total_cwb_children_count;
                                
                                if (!isset($hotel_cwb_per_person[$catKey])) {
                                    $hotel_cwb_per_person[$catKey] = [];
                                }
                                $hotel_cwb_per_person[$catKey][$hotelId] = $cwb_per_person;
                            }
                            ?>
                            
                            <?php 
                            $updown_total=0;
                            if(!empty($transport_id)){
                                if ($isOutsideDestination) {
                                    $where = 'outsidecity_transportation_costs.location_ids = '.$hotel_name[0]->id.'
                                            AND outsidecity_transportation_costs.transport_id IN ('.$transport_id.')
                                            AND outsidecity_transportation_costs.status = "active" 
                                            AND outsidecity_transportation_costs.hotel_outside_status = 1 ';
                                    $where .= ' AND date(outsidecity_transportation_costs.valid_from) <= "'.$details->check_in_date.'"
                                            AND date(outsidecity_transportation_costs.valid_to) >= "'.$details->check_out_date.'"';

                                    $join = [
                                        ['type' => 'LEFT','join_table' => 'transportation','condition' => 'transportation.id = outsidecity_transportation_costs.transport_id']
                                    ];

                                    $outsidecity_transportation = $this->common_model->get_data(
                                        'outsidecity_transportation_costs','', '', '*',$where, '', $count = false,$join
                                    );

                                    $qntyArr = $this->input->get('vehicle_quantity') ?? [];
                                    $vehicles = $this->input->get('chk_vehicle') ?? [];

                                    if (!empty($outsidecity_transportation)) {
                                        $outsidetotal = 0;
                                        foreach ($outsidecity_transportation as $d) {
                                            $key_index = array_search($d->transport_id, $vehicles);
                                            if ($key_index !== false) {
                                                $qty   = (int)($qntyArr[$key_index] ?? 1);
                                                $total = ($d->price + $d->parking_price) * $qty;
                                                $outsidetotal += $total;
                                                $updown_total = $total * 2;
                                                $outside_hotel_toll= $d->toll_price;
                                                ?>
                                                <div class="alert alert-dark mt-2" style="margin-bottom:2px !important;padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">
                                                    <div class=""><span style="color:#ef2100;font-weight:600;"><i class="fa fa-bus"></i> Travelling Outside Hotel Cost</span></div>
                                                    <div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:2px;">
                                                        <div class="col-md-2">Vehicle Name</div>
                                                        <div class="col-md-1">Toll</div>
                                                        <div class="col-md-1">Price</div>
                                                        <div class="col-md-2">Parking</div>
                                                        <div class="col-md-1">Qty</div>
                                                        <div class="col-md-2">One Way</div>
                                                        <div class="col-md-3">Up & Down</div>
                                                    </div>
                                                    <div class="row transport-row_out_hotel" data-transport-id="<?= $d->transport_id ?>" data-key="<?= $key_index ?>">
                                                        <div class="col-md-2"><?= $d->vehicle_name ?? '-' ?></div>
                                                        <div class="col-md-1"><input type="number" class="toll" value="<?= $d->toll_price ?>"></div>
                                                        <div class="col-md-1"><input type="number" class=" price" value="<?= $d->price ?>"></div>
                                                        <div class="col-md-2"><input type="number" class="parking" value="<?= $d->parking_price ?>"></div>
                                                        <div class="col-md-1"><input type="number" class="qty" value="<?= $qty ?>"></div>
                                                        <div class="col-md-2"><input type="text" class="total" value="<?= $total ?>" readonly></div>
                                                        <div class="col-md-3"><input type="text" class="updown_total" value="<?= $updown_total ?>" readonly></div>
                                                    </div>

                                                </div>
                                                <?php
                                            }
                                        }
                                    }
                                }
                            }
                                ?>
                                </div>
                            <?php  } 
                            $catKey = str_replace(' ', '_', $category);
                            $hotelId = $hotel_name[0]->id ?? 0;
                            $hotelLabel = !empty($hotel_name[0]->name) ? $hotel_name[0]->name : "NA";

                            if (!isset($hotel_costing_category_wise[$catKey][$hotelId])) {
                                $hotel_costing_category_wise[$catKey][$hotelId] = 0;

                                // Initialize child total arrays
                                if (!isset($hotel_costing_category_wise_child_cnb[$catKey])) {
                                    $hotel_costing_category_wise_child_cnb[$catKey] = [];
                                }
                                if (!isset($hotel_costing_category_wise_child_cwb[$catKey])) {
                                    $hotel_costing_category_wise_child_cwb[$catKey] = [];
                                }

                                // hotel nights calculation
                                if ($number_of_nights != 1) {
                                    $hotelNightCount = $hotel_night_count[$hotelId] ?? $nights;
                                    $hotel_names_category_wise[$catKey][$hotelId] = [
                                    'hotel_id'   => $hotelId,
                                    'hotel_name' => $hotelLabel,
                                    'hotel_city' => $hotel_name[0]->city ?? '',
                                    'nights'     => $hotelNightCount
                                ];
                                } else {
                                    $hotelNightCount = $nights;
                                    $hotel_names_category_wise[$catKey][$hotelId] = [
                                        'hotel_name' => $hotelLabel
                                    ];
                                }
                            }

                            // Store adult total in the existing array
                            $hotel_costing_category_wise[$catKey][$hotelId] += $hotel_grand_total_adult;
                            
                            // Store child totals - only store if they exist for this hotel
                            if ($hasCNBForHotel) {
                                $hotel_costing_category_wise_child_cnb[$catKey][$hotelId] = ($hotel_costing_category_wise_child_cnb[$catKey][$hotelId] ?? 0) + $hotel_grand_total_child_cnb;
                            }
                            // If CNB doesn't exist for this hotel, don't set any value (it will remain blank in JSON)
                            
                            if ($hasCWBForHotel) {
                                $hotel_costing_category_wise_child_cwb[$catKey][$hotelId] = ($hotel_costing_category_wise_child_cwb[$catKey][$hotelId] ?? 0) + $hotel_grand_total_child_cwb;
                            }
                            // If CWB doesn't exist for this hotel, don't set any value (it will remain blank in JSON)
                        
                        $temp_arr_1['hotel_room_details'] = json_encode($temp_category_all);
                        array_push($quotation_hotel_details, $temp_arr_1);
                        } ?> </div> <?php }  
                        }
                    ?>
                    <input type="hidden" name="hotel_costing_category_wise" id="hotel_costing_category_wise" value='<?=json_encode($hotel_costing_category_wise) ?>'>
                    <input type="hidden" name="hotel_costing_category_wise_child" id="hotel_costing_category_wise_child" value='<?=json_encode($hotel_costing_category_wise_child_cnb) ?>'>
                    <input type="hidden" name="hotel_costing_category_wise_child_cwb" id="hotel_costing_category_wise_child_cwb" value='<?=json_encode($hotel_costing_category_wise_child_cwb) ?>'>
                    <input type="hidden" name="hotel_names_category_wise" id="hotel_names_category_wise" value='<?=json_encode($hotel_names_category_wise)?>'>
                    <input type="hidden" name="hotel_room_category_names_wise" id="hotel_room_category_names_wise" value='<?=json_encode($hotel_room_category_names_wise) ?>'>
                    <input type="hidden" name="hotel_nights" id="hotel_nights" value='<?=json_encode($hotel_nights)?>'>
                    
                    <!-- NEW: Hidden inputs for per-person CNB and CWB costs -->
                    <input type="hidden" name="hotel_cnb_per_person" id="hotel_cnb_per_person" value='<?=json_encode($hotel_cnb_per_person) ?>'>
                    <input type="hidden" name="hotel_cwb_per_person" id="hotel_cwb_per_person" value='<?=json_encode($hotel_cwb_per_person) ?>'>

                <?php }
                    else if($this->input->get('hdn_group_type') == 'individual')
                    {
                        $occupancy_arr = ['1(A)'=>'Single','2(A)'=>'Double','3(A)'=>'Triple', '4(A)'=>'Quad', '5(A)'=>'Quint', '6(A)'=>'Sext', '1(C)' => 'Child', 'CNB' => 'CNB','CWB' => 'CWB'];
                        $divide_by = ['1(A)'=>1,'2(A)'=>2,'3(A)'=>3, '4(A)'=>4, '5(A)'=>5, '6(A)'=>6, '1(C)'=>1, 'CNB'=>1, 'CWB'=>1];
                        $hotel_costing = $hotel_names = []; $num = 1;
                        $hotel_nights = [];
                        
                        $number_of_nights = $this->input->get('number_of_nights');
                        $quotation_hotel_details = [];
                        $temp_arr = [];
                        $global_any_hotel_has_different_prices = false;

                        foreach($this->input->get('hotel_category') AS $category)
                        { 
                            $hotel_costing = [];
                            $hotel_names = [];
                            $temp_arr = ['hotel_category'=>$category];
                            
                            $number_of_nights = $this->input->get('number_of_nights');
                            $nights = $this->input->get('number_of_nights');
                            
                            if ($this->input->get('early_checkin') == 'on') {
                                $nights++;
                            }
                            if ($this->input->get('late_checkout') == 'on') {
                                $nights++;
                            }
                            
                            $hotelNightWise = [];
                            $hotel_nights = [];
                            for($i = 1; $i <= $this->input->get('number_of_nights'); $i++){
                                $nightHotels = $this->input->get('hdn_night_'.$i.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                if(!empty($nightHotels)){
                                    foreach($nightHotels as $hId){
                                        if($hId == '') continue;
                                        if(!isset($hotelNightWise[$hId])) $hotelNightWise[$hId] = 0;
                                        $hotelNightWise[$hId]++;
                                    }
                                }
                            }
                            $hotel_nights[$category] = $hotelNightWise;
                            ?>
                            <div class="col-md-12 text-center pt-2">
                                <h5 class="bold" style="padding: 10px;background-color: #cad6ddff;"><?php echo $category; ?></h5>
                            </div> 
                            <?php
                            
                            $hotel_night_count = [];
                            
                            for ($n = 1; $n <= $number_of_nights; $n++) { 
                                $hdn_hotel_ids = $this->input->get('hdn_night_'.$n.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                
                                if (!empty($hdn_hotel_ids)) {
                                    $uniqueHotels = array_unique($hdn_hotel_ids);

                                    foreach ($uniqueHotels as $list) {
                                        if ($list == '') continue;

                                        if (!isset($hotel_night_count[$list])) {
                                            $hotel_night_count[$list] = [];
                                        }

                                        $hotel_night_count[$list][] = $n;
                                    }
                                }
                            }
                            
                            // Get ALL unique hotel IDs for this category (across all nights)
                            $all_category_hotel_ids = array_keys($hotel_night_count);
                            
                            $earlyCheckinHotels = [];
                            $lateCheckoutHotels = [];
                            
                            if ($this->input->get('early_checkin') == 'on') {
                                $day1_hotels = $this->input->get('hdn_night_1_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                if (!empty($day1_hotels)) {
                                    foreach ($day1_hotels as $day1_hotel_id) {
                                        if ($day1_hotel_id != '') {
                                            $earlyCheckinHotels[] = $day1_hotel_id;
                                        }
                                    }
                                }
                            }
                            if ($this->input->get('late_checkout') == 'on') {
                                $last_night = $this->input->get('number_of_nights');
                                $last_night_hotels = $this->input->get('hdn_night_'.$last_night.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                if (!empty($last_night_hotels)) {
                                    foreach ($last_night_hotels as $last_night_hotel_id) {
                                        if ($last_night_hotel_id != '') {
                                            $lateCheckoutHotels[] = $last_night_hotel_id;
                                        }
                                    }
                                }
                            }

                            $response_arr = [];
                            $all_hotel_groups = [];
                            
                            // Create a cache of hotel details
                            $hotel_details_cache = [];
                            foreach($all_category_hotel_ids as $hotel_id) {
                                // FIX: Handle hotel_id = 0
                                if ($hotel_id == '0' || $hotel_id == 0) {
                                    $hotel_details_cache[$hotel_id] = [
                                        'name' => 'Proceed with same hotel',
                                        'city' => '',
                                        'destination' => ''
                                    ];
                                    continue; // Skip database query for hotel_id = 0
                                }
                                
                                $where = 'hotels.id = '.$hotel_id;
                                $hotel_name_data = $this->common_model->get_data('hotels','', '', 'hotels.name,hotels.city, hotels.destination',$where, '', $count = false);
                                
                                if(!empty($hotel_name_data)) {
                                    $hotel_details_cache[$hotel_id] = [
                                        'name' => $hotel_name_data[0]->name,
                                        'city' => $hotel_name_data[0]->city,
                                        'destination' => $hotel_name_data[0]->destination
                                    ];
                                } else {
                                    // If hotel not found in DB but ID exists
                                    $hotel_details_cache[$hotel_id] = [
                                        'name' => 'Hotel #' . $hotel_id,
                                        'city' => '',
                                        'destination' => ''
                                    ];
                                }
                            }
                            
                            // Track which hotels have same price across all nights
                            $hotels_with_same_price_all_nights = [];
                            
                            // Collect all hotel groups for this category
                            foreach($hotel_night_count as $hotel_id => $nights_array) {
                                // FIX: Handle hotel_id = 0
                                if (!isset($hotel_details_cache[$hotel_id])) {
                                    if ($hotel_id == '0' || $hotel_id == 0) {
                                        $hotel_details_cache[$hotel_id] = [
                                            'name' => 'Proceed with same hotel',
                                            'city' => '',
                                            'destination' => ''
                                        ];
                                    } else {
                                        continue;
                                    }
                                }
                                
                                $hotel_name = $hotel_details_cache[$hotel_id]['name'];
                                $hotel_city = $hotel_details_cache[$hotel_id]['city'];
                                
                                // Group nights by category AND price patterns
                                $category_groups = [];
                                $current_group = [];
                                $last_categories = null;
                                $last_prices = null;
                                $current_categories = null;
                                $current_prices = null;
                                
                                // Sort nights
                                sort($nights_array);
                                
                                foreach($nights_array as $night) {
                                    // Get categories for this night
                                    $current_categories = $this->input->get('night_'.$night.'_category_ids_'.$hotel_id);
                                    
                                    // Get prices for current night's categories
                                    $current_prices = [];
                                    if(!empty($current_categories)) {
                                        foreach($current_categories as $c) {
                                            $category_arr = explode('_', $c);
                                            $prices_key = 'night_'.$night.'_'.$category_arr[0].'_'.$hotel_id.'_hotel_prices';
                                            $price_data = $this->input->get($prices_key);
                                            if(!empty($price_data)) {
                                                $current_prices[$c] = $price_data;
                                            }
                                        }
                                    }
                                    
                                    // If no categories, use previous night's categories AND prices
                                    if(empty($current_categories) && !empty($last_categories)) {
                                        $current_categories = $last_categories;
                                        $current_prices = $last_prices;
                                    }
                                    
                                    if(empty($current_group)) {
                                        $current_group = [
                                            'nights' => [$night],
                                            'categories' => $current_categories,
                                            'prices' => $current_prices,
                                            'start_night' => $night
                                        ];
                                    } else {
                                        // Compare categories AND prices INLINE (no function call)
                                        $cats1 = $current_categories;
                                        $cats2 = $current_group['categories'];
                                        $prices1 = $current_prices;
                                        $prices2 = $current_group['prices'];
                                        
                                        // Compare categories
                                        $categories_same = false;
                                        if(empty($cats1) && empty($cats2)) {
                                            $categories_same = true;
                                        } elseif(empty($cats1) || empty($cats2)) {
                                            $categories_same = false;
                                        } else {
                                            $cats1_copy = $cats1;
                                            $cats2_copy = $cats2;
                                            sort($cats1_copy);
                                            sort($cats2_copy);
                                            $categories_same = ($cats1_copy == $cats2_copy);
                                        }
                                        
                                        $are_same = $categories_same;
                                        
                                        // If categories are same, compare prices
                                        if($categories_same) {
                                            $prices_same = false;
                                            if(empty($prices1) && empty($prices2)) {
                                                $prices_same = true;
                                            } elseif(empty($prices1) || empty($prices2)) {
                                                $prices_same = false;
                                            } else {
                                                // Sort both price arrays for comparison
                                                $sorted_prices1 = [];
                                                $sorted_prices2 = [];
                                                
                                                foreach($prices1 as $key => $price_array1) {
                                                    $sorted1 = [];
                                                    if(is_array($price_array1)) {
                                                        foreach($price_array1 as $inner_array1) {
                                                            if(is_array($inner_array1)) {
                                                                sort($inner_array1);
                                                                $sorted1[] = $inner_array1;
                                                            } else {
                                                                $sorted1[] = $inner_array1;
                                                            }
                                                        }
                                                        sort($sorted1);
                                                    }
                                                    $sorted_prices1[$key] = $sorted1;
                                                }
                                                
                                                foreach($prices2 as $key => $price_array2) {
                                                    $sorted2 = [];
                                                    if(is_array($price_array2)) {
                                                        foreach($price_array2 as $inner_array2) {
                                                            if(is_array($inner_array2)) {
                                                                sort($inner_array2);
                                                                $sorted2[] = $inner_array2;
                                                            } else {
                                                                $sorted2[] = $inner_array2;
                                                            }
                                                        }
                                                        sort($sorted2);
                                                    }
                                                    $sorted_prices2[$key] = $sorted2;
                                                }
                                                
                                                // Compare using JSON
                                                $prices_same = (json_encode($sorted_prices1) == json_encode($sorted_prices2));
                                            }
                                            $are_same = $prices_same;
                                        }
                                        
                                        if($are_same) {
                                            $current_group['nights'][] = $night;
                                        } else {
                                            $category_groups[] = $current_group;
                                            $current_group = [
                                                'nights' => [$night],
                                                'categories' => $current_categories,
                                                'prices' => $current_prices,
                                                'start_night' => $night
                                            ];
                                        }
                                    }
                                    
                                    if(!empty($current_categories)) {
                                        $last_categories = $current_categories;
                                        $last_prices = $current_prices;
                                    }
                                }
                                
                                if(!empty($current_group)) {
                                    $category_groups[] = $current_group;
                                }
                                
                                // Check if this hotel has the same price for ALL nights it appears
                                if(count($category_groups) == 1) {
                                    $group = $category_groups[0];
                                    
                                    // Check if this hotel appears for all nights (1 to number_of_nights)
                                    $expected_nights = range(1, $number_of_nights);
                                    $hasAllNights = empty(array_diff($expected_nights, $group['nights']));
                                    
                                    if($hasAllNights) {
                                        $hotels_with_same_price_all_nights[$hotel_id] = true;
                                    }
                                }
                                
                                // Create groups for display
                                foreach($category_groups as $group_index => $group) {
                                    if(empty($group['nights']) || empty($group['categories'])) continue;
                                    
                                    $group_nights = $group['nights'];
                                    $night_count = count($group_nights);
                                    $start_night = min($group_nights);
                                    $end_night = max($group_nights);
                                    
                                    // Check for early checkin and late checkout
                                    $hasEarlyCheckin = in_array($hotel_id, $earlyCheckinHotels) && $start_night == 1;
                                    $hasLateCheckout = in_array($hotel_id, $lateCheckoutHotels) && $end_night == $number_of_nights;
                                    
                                    // Adjust night count for early checkin/late checkout - ADD FULL NIGHT FOR EACH
                                    $adjusted_night_count = $night_count;
                                    $extra_nights_text = '';
                                    
                                    if ($hasEarlyCheckin) {
                                        $adjusted_night_count += 1; // Add full night for early checkin
                                        $extra_nights_text .= ' + Early Checkin';
                                    }
                                    if ($hasLateCheckout) {
                                        $adjusted_night_count += 1; // Add full night for late checkout
                                        $extra_nights_text .= ' + Late Checkout';
                                    }
                                    
                                    // Prepare nights array with special indicators for early checkin/late checkout
                                    $nights_with_special = $group_nights;
                                    
                                    if ($hasEarlyCheckin) {
                                        // Add 0 for early checkin at the beginning
                                        array_unshift($nights_with_special, 0);
                                    }
                                    if ($hasLateCheckout) {
                                        // Add -1 for late checkout at the end
                                        $nights_with_special[] = -1;
                                    }
                                    
                                    $all_hotel_groups[] = [
                                        'hotel_id' => $hotel_id,
                                        'hotel_name' => $hotel_name,
                                        'hotel_city' => $hotel_city,
                                        'nights' => $group_nights,
                                        'nights_with_special' => $nights_with_special,
                                        'night_count' => $night_count,
                                        'adjusted_night_count' => $adjusted_night_count,
                                        'start_night' => $start_night,
                                        'end_night' => $end_night,
                                        'categories' => $group['categories'],
                                        'prices' => $group['prices'], // Store prices in group
                                        'first_night' => $group_nights[0],
                                        'isOutsideDestination' => (strtolower($hotel_details_cache[$hotel_id]['destination']) !== strtolower($main_arrival_city)),
                                        'sort_key' => $hotel_name . '_' . $start_night,
                                        'hasEarlyCheckin' => $hasEarlyCheckin,
                                        'hasLateCheckout' => $hasLateCheckout,
                                        'extra_nights_text' => $extra_nights_text,
                                        'has_same_price_all_nights' => isset($hotels_with_same_price_all_nights[$hotel_id])
                                    ];
                                }
                            }
                            
                            // ====== NEW NIGHT-WISE PROCESSING ======
                            // Create array to organize hotels by night
                            $hotels_by_night = [];
                            
                            // Initialize array for all nights
                            for ($night = 1; $night <= $number_of_nights; $night++) {
                                $hotels_by_night[$night] = [];
                            }
                            
                            // Get selection order from night 1
                            $selection_order_night1 = [];
                            $night1_hotels = $this->input->get('hdn_night_1_'.str_replace(' ', '_', strtolower($category)).'_ids');
                            if (!empty($night1_hotels)) {
                                foreach ($night1_hotels as $hotel_id) {
                                    if ($hotel_id != '' && !in_array($hotel_id, $selection_order_night1)) {
                                        $selection_order_night1[] = $hotel_id;
                                    }
                                }
                            }
                            
                            // Process each night separately to organize hotels
                            for ($night = 1; $night <= $number_of_nights; $night++) {
                                $hdn_hotel_ids = $this->input->get('hdn_night_'.$night.'_'.str_replace(' ', '_', strtolower($category)).'_ids');
                                
                                if (!empty($hdn_hotel_ids)) {
                                    // Sort hotels by selection order from night 1
                                    $sorted_hotel_ids = [];
                                    
                                    // First, add hotels in selection order
                                    foreach ($selection_order_night1 as $ordered_hotel_id) {
                                        if (in_array($ordered_hotel_id, $hdn_hotel_ids)) {
                                            $sorted_hotel_ids[] = $ordered_hotel_id;
                                        }
                                    }
                                    
                                    // Then add any remaining hotels not in selection order
                                    foreach ($hdn_hotel_ids as $hotel_id) {
                                        if ($hotel_id == '0' || $hotel_id == 0) {
                                            $sorted_hotel_ids[] = $hotel_id;
                                        } else {
                                            if (!in_array($hotel_id, $selection_order_night1) && !in_array($hotel_id, $sorted_hotel_ids)) {
                                                $sorted_hotel_ids[] = $hotel_id;
                                            }
                                        }
                                    }
                                    
                                    // Store sorted hotels for this night
                                    $hotels_by_night[$night] = $sorted_hotel_ids;
                                }
                            }
                            
                            // Get total unique hotels count for pricing logic
                            $total_unique_hotels_in_category = count($all_category_hotel_ids);
                            
                            // Check if ALL hotels have same price for all nights
                            $all_hotels_same_price = true;

                            $category_any_hotel_has_different_prices = false;

                            if ($total_unique_hotels_in_category > 0) {
                                foreach($all_category_hotel_ids as $check_hotel_id) {
                                    if (!isset($hotels_with_same_price_all_nights[$check_hotel_id])) {
                                        $all_hotels_same_price = false;
                                        $category_any_hotel_has_different_prices = true;
                                        $global_any_hotel_has_different_prices = true; // Update global flag
                                        break;
                                    }
                                }
                            }
                            
                            // Now create quotation_hotel_details in NIGHT-WISE order
                            $category_quotation_hotel_details = [];
                            
                            // Process each night
                            for ($night = 1; $night <= $number_of_nights; $night++) {
                                if (empty($hotels_by_night[$night])) continue;
                                
                                // For each hotel in this night
                                foreach ($hotels_by_night[$night] as $hotel_id) {
                                    // FIX: Don't skip hotel_id = 0, but handle it differently
                                    if ($hotel_id == '' || !isset($hotel_details_cache[$hotel_id])) continue;
                                    
                                    $hotel_name = $hotel_details_cache[$hotel_id]['name'];
                                    $hotel_city = $hotel_details_cache[$hotel_id]['city'];
                                    
                                    // Check if this hotel has same price for all nights
                                    $has_same_price_all_nights = isset($hotels_with_same_price_all_nights[$hotel_id]);
                                    
                                    // Determine if we should add this hotel for this night
                                    $should_add = true;
                                    
                                    // CASE C: Single hotel, same price all nights → Only add for Night 1
                                    if ($total_unique_hotels_in_category == 1 && $has_same_price_all_nights && $night > 1) {
                                        $should_add = false;
                                    }
                                    // CASE A: Multiple hotels, ALL have same price → Only add for Night 1
                                    else if ($total_unique_hotels_in_category > 1 && $all_hotels_same_price && $night > 1) {
                                        $should_add = false;
                                    }
                                    // CASE B & D: Add for all nights
                                    
                                    if (!$should_add) {
                                        continue;
                                    }
                                    
                                    // Get room details for this specific night
                                    $hotel_room_details = [];
                                    $current_categories = $this->input->get('night_'.$night.'_category_ids_'.$hotel_id);
                                    
                                    // FIX: For hotel_id = 0, we don't have categories or prices
                                    if ($hotel_id == '0' || $hotel_id == 0) {
                                        // For hotel_id = 0, create empty room details
                                        $hotel_room_details = '[]';
                                    } 
                                    else if(!empty($current_categories)) {
                                        foreach($current_categories as $c) {
                                            $category_arr = explode('_', $c);
                                            $room_name = $category_arr[1];
                                            
                                            // Get prices for this category
                                            $prices_key = 'night_'.$night.'_'.$category_arr[0].'_'.$hotel_id.'_hotel_prices';
                                            $price_data = $this->input->get($prices_key);
                                            
                                            if(!empty($price_data)) {
                                                $room_details = [];
                                                foreach($price_data as $price_array) {
                                                    $room_types = [];
                                                    foreach($price_array as $pr) {
                                                        $room_types[] = $pr;
                                                    }
                                                    
                                                    $room_details[] = [
                                                        'room_type' => $room_types,
                                                        'room_count' => ''
                                                    ];
                                                }
                                                
                                                $hotel_room_details[$category_arr[0].'_'.$room_name] = $room_details;
                                            }
                                        }
                                    } else {
                                        // If no categories for this specific night, try to find from night 1
                                        $current_categories = $this->input->get('night_1_category_ids_'.$hotel_id);
                                        
                                        if(!empty($current_categories)) {
                                            foreach($current_categories as $c) {
                                                $category_arr = explode('_', $c);
                                                $room_name = $category_arr[1];
                                                
                                                // Get prices from night 1
                                                $prices_key = 'night_1_'.$category_arr[0].'_'.$hotel_id.'_hotel_prices';
                                                $price_data = $this->input->get($prices_key);
                                                
                                                if(!empty($price_data)) {
                                                    $room_details = [];
                                                    foreach($price_data as $price_array) {
                                                        $room_types = [];
                                                        foreach($price_array as $pr) {
                                                            $room_types[] = $pr;
                                                        }
                                                        
                                                        $room_details[] = [
                                                            'room_type' => $room_types,
                                                            'room_count' => ''
                                                        ];
                                                    }
                                                    
                                                    $hotel_room_details[$category_arr[0].'_'.$room_name] = $room_details;
                                                }
                                            }
                                        }
                                    }
                                    
                                    // Add to quotation_hotel_details
                                    // FIX: Encode hotel_room_details properly
                                    $category_quotation_hotel_details[] = [
                                        'hotel_category' => $category,
                                        'night' => $night,
                                        'hotel_name' => $hotel_name,
                                        'hotel_city' => $hotel_city,
                                        'hotel_id' => $hotel_id,
                                        'hotel_room_details' => (is_array($hotel_room_details) && !empty($hotel_room_details)) ? 
                                                                json_encode($hotel_room_details) : $hotel_room_details
                                    ];
                                }
                            }
                            
                            // Merge with main array
                            $quotation_hotel_details = array_merge($quotation_hotel_details, $category_quotation_hotel_details);
                            // echo '<prev'; print_r($quotation_hotel_details); echo '</prev>';
                            // Sort groups for display by selection order
                            $sorted_hotel_groups = [];
                            foreach($selection_order_night1 as $hotel_id) {
                                foreach($all_hotel_groups as $group) {
                                    if ($group['hotel_id'] == $hotel_id) {
                                        $sorted_hotel_groups[] = $group;
                                    }
                                }
                            }
                            
                            // Add any remaining groups not in selection order
                            foreach($all_hotel_groups as $group) {
                                if (!in_array($group['hotel_id'], $selection_order_night1)) {
                                    $sorted_hotel_groups[] = $group;
                                }
                            }
                            
                            $all_hotel_groups = $sorted_hotel_groups;
                            
                            // Distribute groups across rows of 3
                            $rows = [];
                            $current_row = [];
                            foreach($all_hotel_groups as $group) {
                                $current_row[] = $group;
                                
                                if(count($current_row) == 3) {
                                    $rows[] = $current_row;
                                    $current_row = [];
                                }
                            }
                            
                            // Add remaining groups if any
                            if(!empty($current_row)) {
                                $rows[] = $current_row;
                            }
                            
                            // Display each row
                            foreach($rows as $row_index => $row_groups) {
                                ?>
                                <div class="row mb-3">
                                    <?php
                                    foreach($row_groups as $group_index => $group) {
                                        $hotel_id = $group['hotel_id'];
                                        $nights_array = $group['nights'];
                                        $nights_with_special = $group['nights_with_special'];
                                        $night_count = $group['night_count'];
                                        $adjusted_night_count = $group['adjusted_night_count'];
                                        $start_night = $group['start_night'];
                                        $end_night = $group['end_night'];
                                        $first_night = $group['first_night'];
                                        $hasEarlyCheckin = $group['hasEarlyCheckin'];
                                        $hasLateCheckout = $group['hasLateCheckout'];
                                        $extra_nights_text = $group['extra_nights_text'];
                                        
                                        // Night text for display
                                        $night_text_display = '';
                                        if($night_count == 1) {
                                            $night_text_display = 'Night ' . $start_night;
                                        } elseif($end_night - $start_night + 1 == $night_count) {
                                            $night_text_display = 'Nights ' . $start_night . ' to ' . $end_night;
                                        } else {
                                            $night_text_display = 'Nights ' . implode(', ', $nights_array);
                                        }
                                        
                                        // Add extra nights text for early checkin/late checkout
                                        $display_text = $night_text_display .''. $extra_nights_text .' (' . $adjusted_night_count . ' nights)' ;
                                        
                                        $grand_total = 0;
                                        
                                        // FIX: Check if this is hotel_id = 0
                                        if ($hotel_id == '0' || $hotel_id == 0) {
                                            ?>
                                            <!-- Card for No Hotel Selected -->
                                            <!-- <div class="col-md-4 mb-1 mt-2">
                                                <div class="card h-100" style="border:2px solid #020202ff;">
                                                    <div class="card-header bg-warning text-white text-center">
                                                        <h4>No Hotel Selected</h4>
                                                        <small style="font-size:12px;"><?php echo $display_text; ?></small>
                                                    </div>
                                                    <div class="card m-2 p-3 text-center">
                                                        <p><i class="fa fa-hotel fa-2x text-muted"></i></p>
                                                        <p class="text-muted">No hotel was selected for this option.</p>
                                                        <p class="text-muted small">Hotel ID: 0</p>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <?php
                                        } else {
                                            ?>
                                            <!-- Card for Hotel Group -->
                                            <div class="col-md-4 mb-1 mt-2">
                                                <div class="card h-100" style="border:2px solid #020202ff;">
                                                    <div class="card-header bg-info text-white text-center">
                                                        <h4><?php echo ucfirst($group['hotel_name']); ?></h4>
                                                        <small style="font-size:12px;"><?php echo $display_text; ?></small>
                                                    </div>
                                                    <div class="card m-2">
                                                        <?php   
                                                            foreach($group['categories'] AS $c) {
                                                                $category_arr = explode('_', $c);
                                                                
                                                                // Use stored prices from the group
                                                                $prices_data = $group['prices'][$c] ?? null;
                                                                
                                                                // If no stored prices, try to find from first night in group
                                                                if(empty($prices_data)) {
                                                                    $prices_key = 'night_'.$first_night.'_'.$category_arr[0].'_'.$hotel_id.'_hotel_prices';
                                                                    $prices_data = $this->input->get($prices_key);
                                                                }
                                                                
                                                                // If still no prices, try to find from any night
                                                                if(empty($prices_data)) {
                                                                    foreach($nights_array as $night) {
                                                                        $prices_key = 'night_'.$night.'_'.$category_arr[0].'_'.$hotel_id.'_hotel_prices';
                                                                        $prices_data = $this->input->get($prices_key);
                                                                        if(!empty($prices_data)) break;
                                                                    }
                                                                }
                                                                
                                                                if(empty($prices_data)) continue;
                                                                ?>
                                                                
                                                                <div class="hotel-category-section mb-2">
                                                                    <div class="row mb-1">
                                                                        <div class="col-6"><strong>Category:</strong></div>
                                                                        <div class="col-6 text-right"><strong>Costing</strong></div>
                                                                    </div>

                                                                    <div class="p-2 bg-light rounded">             
                                                                        <div class="font-weight-bold text-info mb-1"><?php echo $category_arr[1]; ?></div>
                                                                        <div>
                                                                            <ul class="list-unstyled mb-0">
                                                                                <?php 
                                                                                    $sub_total = 0;
                                                                                    $tt = 0;
                                                                                    $temp_category = [];
                                                                                    
                                                                                    foreach($prices_data as $key => $val) {
                                                                                        $total = 0;
                                                                                        $temp_category[] = ['room_type'=>$val,'room_count'=>''];
                                                                                    
                                                                                        foreach($val as $pr) {
                                                                                            $prices = explode(' ', $pr);
                                                                                            
                                                                                            $indexKey = $hotel_id . '_' . $c . '_' . $tt . '_nights_' . implode('_', $nights_with_special);
                                                                                            
                                                                                            $occupancy_display = '';
                                                                                            if ($prices[0] == '1(C)') {
                                                                                                $bed_type = isset($prices[2]) ? $prices[2] : 'CNB';
                                                                                                $occupancy_display = $bed_type . ' Occupancy';
                                                                                            } else {
                                                                                                $occupancy_display = $occupancy_arr[$prices[0]] . ' Occupancy';
                                                                                            }
                                                                                            
                                                                                            // Check if hotel has same price for all nights
                                                                                            $has_same_price_all_nights = $group['has_same_price_all_nights'];
                                                                                            
                                                                                            // MULTIPLY BY ADJUSTED NIGHT COUNT (includes early checkin/late checkout as FULL NIGHTS)
                                                                                            // if($markup_split == 'yes') {
                                                                                            //     $perNight = ceil($prices[1]);
                                                                                            //     $amt = ceil($prices[1]);
                                                                                            // } else {    
                                                                                            //     $perNight = ceil(($prices[1])/$divide_by[$prices[0]]);
                                                                                            //     $amt = ceil(($adjusted_night_count * $prices[1])/$divide_by[$prices[0]]);
                                                                                            // }
                                                                                            $use_prpn = false;

                                                                                            // Case 1: If markup_split is 'yes' AND (global OR category has different prices)
                                                                                            if($markup_split == 'yes' && ($global_any_hotel_has_different_prices || $category_any_hotel_has_different_prices)) {
                                                                                                $use_prpn = true;
                                                                                                // PRPN Pricing
                                                                                                $perNight = ceil($prices[1]);
                                                                                                $amt = ceil($prices[1]); // For PRPN, amt is same as perNight
                                                                                            } else {    
                                                                                                // PP Pricing (Per Person)
                                                                                                $perNight = ceil(($prices[1])/$divide_by[$prices[0]]);
                                                                                                $amt = ceil(($adjusted_night_count * $prices[1])/$divide_by[$prices[0]]);
                                                                                            }
                                                                                            
                                                                                            // if($markup_split == 'yes' && $global_any_hotel_has_different_prices) 
                                                                                            // {
                                                                                            //     // If ANY hotel in ANY category has different prices → ALL hotels show PRPN
                                                                                            //     $perNight = ceil($prices[1]);
                                                                                            //     $amt = ceil($prices[1]);
                                                                                            // } else {    
                                                                                            //     // When markup_split != 'yes' → Always PP
                                                                                            //     $perNight = ceil(($prices[1])/$divide_by[$prices[0]]);
                                                                                            //     $amt = ceil(($adjusted_night_count * $prices[1])/$divide_by[$prices[0]]);
                                                                                            // }
                                                                                        
                                                                                            $total = $total + $amt;
                                                                                            // print_r($has_same_price_all_nights);
                                                                                            ?>
                                                                                            <li class="mb-1">
                                                                                                <div class="hotel-row small"
                                                                                                    data-category="<?= str_replace(' ', '_', $category) ?>"
                                                                                                    data-hotel="<?= $group['hotel_name'] ?>"
                                                                                                    data-room="<?= $category_arr[1] ?>"
                                                                                                    data-hotel-id="<?= $hotel_id ?>"
                                                                                                    data-hotel-city="<?= $group['hotel_city'] ?>"
                                                                                                    data-nights="<?= $adjusted_night_count ?>"
                                                                                                    data-night-numbers="<?= implode('_', $group['nights']) ?>"
                                                                                                    data-has-same-price="<?= $has_same_price_all_nights ? 'true' : 'false' ?>"
                                                                                                    data-occupancy="<?= 
                                                                                                        ($prices[0] == '1(C)') 
                                                                                                            ? (isset($prices[2]) ? $prices[2] : 'CNB') . ' Occupancy'
                                                                                                            : $occupancy_arr[$prices[0]] . ' Occupancy' 
                                                                                                    ?>"
                                                                                                    <?php if(!$use_prpn) { ?>
                                                                                                    data-amount="<?= $amt ?>"
                                                                                                    <?php } ?>
                                                                                                    <?php if($use_prpn) { ?>
                                                                                                    data-is-prpn="true"
                                                                                                    <?php } ?>>
                                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                                        <span class="" style="font-size:11px;"><?= $occupancy_display ?></span>
                                                                                                        <div class="text-right">
                                                                                                            <?php if($use_prpn) { ?>
                                                                                                                <input type="text" value="<?= $perNight; ?>" class="per-night form-control form-control-sm d-inline-block" style="width: 60px;" data-nights="<?= $adjusted_night_count ?>" data-index="<?= $indexKey ?>"> 
                                                                                                                <small class='ml-1' style='font-size:10px;'>(PRPN)</small>
                                                                                                            <?php } else { ?>
                                                                                                                <input type="text" value="<?= $perNight; ?>" class="per-night form-control form-control-sm d-inline-block" style="width: 60px;" data-nights="<?= $adjusted_night_count ?>" data-index="<?= $indexKey ?>"> 
                                                                                                                <small class='ml-1' style="font-size:10px;">x <?= $adjusted_night_count ?> Nights</small>
                                                                                                                <input type="text" value="<?= $amt; ?>" class="night-total form-control form-control-sm d-inline-block ml-1" style="width: 70px;" data-index="<?= $indexKey ?>" readonly>
                                                                                                                <small style="font-size:10px;">(PP)</small>
                                                                                                            <?php } ?>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </li>

                                                                                            <?php
                                                                                            
                                                                                            // Create a unique identifier for this hotel + night group
                                                                                            $hotel_night_identifier = $group['hotel_name'] . '_' . implode('_', $group['nights']);
                                                                                            $total_nght = (int) $this->input->get('number_of_nights');
                                                                

                                                                                            // Determine the room category key
                                                                                            if ($has_same_price_all_nights) {
                                                                                        
                                                                                                $roomCategory = $category_arr[1];
                                                                                            } else {
                                                                                                if (!isset($response_arr[$hotel_night_identifier])) {
                                                                                                    $response_arr[$hotel_night_identifier] = [
                                                                                                        'hotel_name' => $group['hotel_name'],
                                                                                                        'hotel_id' => $hotel_id,
                                                                                                        'hotel_city' => $group['hotel_city'],
                                                                                                        'nights' => $group['nights']
                                                                                                    ];
                                                                                                }
                                                                                                $roomCategory = $category_arr[1] . '_nights_' . implode('_', $group['nights']);
                                                                                            }
                                                                                            
                                                                                            if (!isset($response_arr[$hotel_night_identifier][$roomCategory])) {
                                                                                                $response_arr[$hotel_night_identifier][$roomCategory] = [];
                                                                                            }
                                                                                            
                                                                                            $occupancyType = $occupancy_display . '__' . $amt;
                                                                                            $occupancyExists = false;
                                                                                            
                                                                                            // Check if this occupancy already exists
                                                                                            foreach ($response_arr[$hotel_night_identifier][$roomCategory] as $index => $existingOccupancy) {
                                                                                                if ($existingOccupancy === $occupancyType) {
                                                                                                    $occupancyExists = true;
                                                                                                    break;
                                                                                                }
                                                                                            }
                                                                                            
                                                                                            if (!$occupancyExists) {
                                                                                                $response_arr[$hotel_night_identifier][$roomCategory][] = $occupancyType;
                                                                                            }
                                                                                        } 
                                                                                        $tt++;
                                                                                    }
                                                                                ?>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php 
                                                                // print_r($hotel_night_identifier);
                                                                $grand_total = $grand_total + $sub_total;
                                                            } 
                                                        ?>
                                                        <?php 
                                                        // Show outside transportation cost if needed
                                                        if ($group['isOutsideDestination'] && !empty($transport_id)) {
                                                            $where = 'outsidecity_transportation_costs.location_ids = '.$hotel_id.'
                                                                    AND outsidecity_transportation_costs.transport_id IN ('.$transport_id.')
                                                                    AND outsidecity_transportation_costs.status = "active" 
                                                                    AND outsidecity_transportation_costs.hotel_outside_status = 1 ';
                                                            $where .= ' AND date(outsidecity_transportation_costs.valid_from) <= "'.$details->check_in_date.'"
                                                                    AND date(outsidecity_transportation_costs.valid_to) >= "'.$details->check_out_date.'"';

                                                            $join = [
                                                                ['type' => 'LEFT','join_table' => 'transportation','condition' => 'transportation.id = outsidecity_transportation_costs.transport_id']
                                                            ];

                                                            $outsidecity_transportation = $this->common_model->get_data(
                                                                'outsidecity_transportation_costs','', '', '*',$where, '', $count = false,$join
                                                            );

                                                            $qntyArr = $this->input->get('vehicle_quantity') ?? [];
                                                            $vehicles = $this->input->get('chk_vehicle') ?? [];

                                                            if (!empty($outsidecity_transportation)) {
                                                                $outsidetotal = 0;
                                                                foreach ($outsidecity_transportation as $d) {
                                                                    $key_index = array_search($d->transport_id, $vehicles);
                                                                    if ($key_index !== false) {
                                                                        $qty   = (int)($qntyArr[$key_index] ?? 1);
                                                                        $total = ($d->price + $d->parking_price) * $qty;
                                                                        $outsidetotal += $total;
                                                                        $updown_total = $total * 2;
                                                                        ?>
                                                                        <div class="mt-2 p-1 border rounded">
                                                                            <small class="text-danger"><i class="fa fa-bus"></i> Outside Transport</small>
                                                                            <div class="row small">
                                                                                <div class="col-4"><strong><?= $d->vehicle_name ?? '-' ?></strong></div>
                                                                                <div class="col-8 text-right">
                                                                                    <span class="badge badge-dark">Toll: <?= $d->toll_price ?></span>
                                                                                    <span class="badge badge-info">Qty: <?= $qty ?></span>
                                                                                    <span class="badge badge-success">₹<?= $updown_total ?></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    }
                                    
                                    // Fill empty slots if row has less than 3 groups
                                    $empty_slots = 3 - count($row_groups);
                                    for($i = 0; $i < $empty_slots; $i++) {
                                        ?>
                                        <div class="col-md-4"></div>
                                        <?php
                                    }
                                    ?>
                                </div> <!-- End of row -->
                                <?php
                            }
                            
                            $hotel_costing_category_wise[str_replace(' ', '_', $category)] = $response_arr;
                        }
                        // echo '<pre>'; print_r($hotel_costing_category_wise); echo '</pre>';
                        ?>
                        <input type="hidden" name="hotel_costing_category_wise" id="hotel_costing_category_wise" value='<?=json_encode($hotel_costing_category_wise) ?>'>
                        <input type="hidden" name="hotel_nights" id="hotel_nights" value='<?=json_encode($hotel_nights)?>'>
                        <?php 
                    }      
                        
                        }
                            $nights = (int) $this->input->get('number_of_nights');
                            $total_days = $nights + 1;

                            // Fill itinerary daywise
                            for ($i = 1; $i <= $total_days; $i++) {
                                $day_key = 'itinerary_sites_id_' . $i;

                                if (!isset($quotation_itinerary[$day_key])) {
                                    // Empty day with empty itinerary
                                    $quotation_itinerary[$day_key] = (object)['itinerary' => []];
                                } else {
                                    // Day exists, ensure itinerary is a flat array of objects
                                    if (is_object($quotation_itinerary[$day_key])) {
                                        if (isset($quotation_itinerary[$day_key]->itinerary)) {
                                            // If nested array exists, flatten it
                                            if (is_array($quotation_itinerary[$day_key]->itinerary)) {
                                                $flattened = [];
                                                foreach ($quotation_itinerary[$day_key]->itinerary as $item) {
                                                    if (is_array($item)) {
                                                        $flattened = array_merge($flattened, $item);
                                                    } else {
                                                        $flattened[] = $item;
                                                    }
                                                }
                                                $quotation_itinerary[$day_key]->itinerary = $flattened;
                                            }
                                        } else {
                                            // If itinerary key missing, create empty array
                                            $quotation_itinerary[$day_key]->itinerary = [];
                                        }
                                    } elseif (is_array($quotation_itinerary[$day_key])) {
                                        // Convert array to object with flat itinerary
                                        $flattened = [];
                                        foreach ($quotation_itinerary[$day_key] as $item) {
                                            if (is_array($item)) {
                                                $flattened = array_merge($flattened, $item);
                                            } else {
                                                $flattened[] = $item;
                                            }
                                        }
                                        $quotation_itinerary[$day_key] = (object)['itinerary' => $flattened];
                                    }
                                }
                            }

                            // Sort by day number to ensure correct order
                            ksort($quotation_itinerary, SORT_NATURAL);
                            // Encode JSON
                            $quotation_save['itinerary_details'] = json_encode($quotation_itinerary, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                            
                            // $quotation_save['itinerary_details'] = json_encode($quotation_itinerary);
                            ?>
                            <!--<form id="frm-quotation">-->
                            <!--     <input type="hidden" name="quotation_arr" value='<?= htmlspecialchars(json_encode($quotation_save), ENT_QUOTES, 'UTF-8'); ?>' />-->
                            <!--    <input type="hidden" name="hotel_arr" value='<?= htmlspecialchars(json_encode($quotation_hotel_details), ENT_QUOTES, 'UTF-8'); ?>' />-->
                            <!--</form>    -->

                            <?php 
                            // $hasOutsideArr = [];
                            // foreach($template_content as $key => $list){
                            //     $dayHasOnlyMiscNoCost = false;
                            //     if (!empty($itinerary_sites_id[$key])) {
                            //         $miscSites = 0;
                            //         $totalSites = count($itinerary_sites_id[$key]);
                            //         foreach($itinerary_sites_id[$key] as $site_id){
                            //             $whereMisc = 'sites.id='.$site_id.' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost"';
                            //             $siteCheck = $this->common_model->get_data('sites','', '', '*',$whereMisc, '', '','');
                            //             if (!empty($siteCheck)) {
                            //                 $miscSites++;
                            //             }
                            //         }
                            //         if ($miscSites == $totalSites) {
                            //             $dayHasOnlyMiscNoCost = true;
                            //         }
                            //     }

                            //     $dayHasOnlyMiscNoCostArr[$key] = $dayHasOnlyMiscNoCost;

                            //     $hasOutside = false;
                            //     if (!empty($itinerary_sites_id[$key])) {
                            //         foreach($itinerary_sites_id[$key] as $site_id){
                            //             $where2 = 'sites.id='.$site_id.' AND (category="miscellaneous" OR category="transfers") AND miscellaneous_cost="withoutcost" ';
                            //             $sites = $this->common_model->get_data('sites','', '', '*',$where2, '', '','');
                            //             if (!empty($sites) && $sites[0]->location_ids > 0) {
                            //                 $hasOutside = true;
                            //                 break;
                            //             }
                            //         }
                            //     }
                            //     $hasOutsideArr[$key] = $hasOutside;
                            // }

                            // if ($this->input->get('guide') == 'yes') {
                            //     $pattern = '/^guide_languages_/i';
                            //     $guide_arr = array_filter($this->input->get(), function($key) use ($pattern) {
                            //         return preg_match($pattern, $key);
                            //     }, ARRAY_FILTER_USE_KEY);

                            //     $guides = [];
                            //     $gIndex = 0;
                            //     foreach ($guide_arr as $gKey => $val) {
                            //         $guides[] = [
                            //             'guide_languages' => implode(',', $this->input->get($gKey)),
                            //             'qnty' => $this->input->get('guide_quantity')[$gIndex],
                            //             'type' => $this->input->get('driver_cum_guide')
                            //         ];
                            //         $gIndex++;
                               // } ?>

                          
                                  <!-- <div class="card-body row">
                                    <div class="col-md-12 text-center">
                                        <h5 class="bold" style="font-weight: 600;font-size:1.3rem;">Guides</h5> -->
                                        <?php   
                                        // $main_arrival_city = strtolower($this->input->get('arrival_city'));
                                        // $arrival_cities = array_map('strtolower', $this->input->get('arrival_cities') ?? []);

                                        // $all_days_total = 0; 

                                        // foreach($template_content as $key => $list){
                                        //     $day_city = strtolower($arrival_cities[$key] ?? '');
                                        //     $isDifferentCity = ($day_city !== $main_arrival_city);
                                        //     $isFirstOrLast = ($key == 0 || $key == (count($template_content) - 1));
                                        //     $airportPickDrop = ($this->input->get('airport_pick_drop') == 'yes');

                                        //     $hasDriverCumGuide = false;
                                        //     foreach ($guides as $g) {
                                        //         if ($g['type'] == 'driver_guide') {
                                        //             $hasDriverCumGuide = true;
                                        //             break;
                                        //         }
                                        //     }
                                        //     if (empty($itinerary_sites_id[$key]) && !($isFirstOrLast && $airportPickDrop) && !($isDifferentCity)) {
                                                ?>
                                                <!-- <div class="row mt-2 p-1" style="font-weight:600;color:#FFF;background-color:#207da6;">
                                                    <div class="col-md-2">Day <?= ($key+1) ?> - <?= date("d M Y", strtotime($list->date)) ?></div>
                                                    <div class="col-md-10 text-left">No Charge (No Itinerary)</div>
                                                </div> -->
                                                <?php
                                            //     continue;
                                            // }
                                            // if (!empty($guides)) { 
                                              //  $day_total = 0; ?>
                                                
                                                <!-- <div class="row  mt-2 p-1" style="font-weight:600;margin-bottom:6px;color:#FFF;background-color:#207da6;">
                                                    <div class="col-md-2">Day <?= ($key+1) ?> - <?= date("d M Y", strtotime($list->date)) ?></div>
                                                    <div class="col-md-2">Guide</div>
                                                    <div class="col-md-1">Languages</div> -->
                                                    <?php //if ($isDifferentCity) { ?>
                                                        <!-- <div class="col-md-1">Food</div>
                                                        <div class="col-md-1">Accommodation</div>
                                                        <div class="col-md-2">Day charge</div> -->
                                                    <?php //} elseif (!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]) { ?>
                                                        <!-- <div class="col-md-4">Outside Cost</div> -->
                                                    <?php //} else { ?>
                                                        <!-- <div class="col-md-4">Per Day Cost</div> -->
                                                    <?php //} ?>
                                                    <!-- <div class="col-md-1">Number</div>
                                                    <div class="col-md-2">Total</div>
                                                </div> -->

                                                <?php 
                                                // foreach ($guides as $g) {
                                                //     $where = 'LOWER(auxiliary_guide.location) = "'.strtolower($country).'" 
                                                //             AND auxiliary_guide.languages = "'.strtolower($g['guide_languages']).'" 
                                                //             AND auxiliary_guide.status = "active" ';

                                                //     if (!empty($g['type'])) {
                                                //         $arr_map = ['guide'=>'guide','driver_guide'=>'driver_cum_guide'];
                                                //         $where .= ' AND auxiliary_guide.guide_type = "'.$arr_map[$g['type']].'"';
                                                //     }

                                                //     $guide_prices = $this->common_model->get_data('auxiliary_guide', '', '', '*', $where, '', false);
                                                //     if (!empty($guide_prices)) {
                                                        ?>
                                                        <!-- <div class="row p-2 bg-grey" style="line-height:0.7">
                                                            <div class="col-md-2"></div>
                                                            <div class="col-md-2" style="font-weight:500"><?= ucwords(str_replace('_', ' ', $arr_map[$g['type']])); ?></div>
                                                            <div class="col-md-1" style="font-weight:500"><?= strtoupper($g['guide_languages']); ?></div> -->
                                                        <?php   

                                                        // if (!empty($dayHasOnlyMiscNoCostArr[$key]) && $dayHasOnlyMiscNoCostArr[$key]) {
                                                        //     $cost = 0;
                                                        //     echo '<div class="col-md-4">No Charge</div>';
                                                        // }
                                                        // elseif ($isDifferentCity) {
                                                        //         $cost = $guide_prices[0]->food_charge + $guide_prices[0]->accommodation_charge + $guide_prices[0]->day_charge;
                                                        //         echo '<div class="col-md-1"><input type="text" value="'.$guide_prices[0]->food_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"></div>';
                                                        //         echo '<div class="col-md-1"><input type="text" value="'.$guide_prices[0]->accommodation_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"></div>';
                                                        //         echo '<div class="col-md-2"><input type="text" value="'.$guide_prices[0]->day_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"></div>';
                                                        // }
                                                        // elseif ($isFirstOrLast) 
                                                        // {
                                                        //     if (empty($itinerary_sites_id[$key])) {
                                                        //         $cost = 0; 
                                                        //         echo '<div class="col-md-4">No Charge</div>';
                                                        //     } elseif(!empty($itinerary_sites_id[$key])) {
                                                        //         $cost = $guide_prices[0]->day_charge; 
                                                        //         echo '<div class="col-md-4"><input type="text" value="'.$guide_prices[0]->day_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"></div>';
                                                        //     }
                                                        // } 
                                                        // elseif (!empty($hasOutsideArr[$key]) && $hasOutsideArr[$key]) {
                                                        //     $cost = $guide_prices[0]->outday_charge;
                                                        //     echo '<div class="col-md-4"><input type="text" value="'.$guide_prices[0]->outday_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"> </div>';
                                                        // } 
                                                        // else {
                                                        //     $cost = $guide_prices[0]->day_charge;
                                                        //     echo '<div class="col-md-4"><input type="text" value="'.$guide_prices[0]->day_charge.'" class="guide-price" data-day="'.$key.'" data-index="'.$gIndex.'"></div>';
                                                        // }

                                                        // $total_cost = $cost * $g['qnty'];
                                                        // $day_total += $total_cost; ?>
                                                            <!-- <div class="col-md-1" style="font-weight:500"><input type="text" value="<?= $g['qnty']; ?>" class="guide-qty" data-day="<?= $key ?>" data-index="<?= $gIndex ?>"></div>
                                                            <div class="col-md-2" style="font-weight:500"><input type="text" value="<?= $total_cost; ?>" class="guide-total" data-day="<?= $key ?>" data-index="<?= $gIndex ?>"></div>
                                                        </div> -->
                                                    <?php //} 
                                               // } ?>

                                                <!-- <div class="row p-1" style="font-weight:600;background:#1d819214;">
                                                    <div class="col-md-10 text-right"><span style="float: right;">Day Total :</span></div>
                                                    <div class="col-md-2"><input type="text" value="<?= $day_total; ?>" class="day-total" data-day="<?= $key ?>"></div>
                                                </div> -->
                                            <?php 
                                        //     $all_days_total += $day_total; 
                                        //     } 
                                        // } ?>

                                        <!-- <div class="row p-1 mt-2" style="font-weight:600;background:#6bafba7a;    border-top: solid 1px #000;">
                                            <div class="col-md-10 text-right"><span style="float: right;">All Days Total :</span></div>
                                            <div class="col-md-2"><input type="text" name="" value="<?= $all_days_total; ?>" id="all_days_total" ></div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="hdn_guide_grand_total" name="hdn_guide_grand_total" value="<?=$all_days_total?>"/> -->
                            <?php //} ?>

               
                                <!-- <div class="card-body row">
                                    <div class="col-md-12 text-center">
                                        <h5 class="bold">Guides</h5>
                                    <div class="row bg-info mb-2" style="color:#FFF;font-weight:600;">    
                                        <div class="col-md-3" style="font-weight:600;">Guide</div>
                                        <div class="col-md-3" style="font-weight:600;">Languages</div>
                                        <div class="col-md-3" style="font-weight:600;">Cost</div>
                                        <div class="col-md-1" style="font-weight:600;">Number</div>
                                        <div class="col-md-2" style="font-weight:600;">Duration</div>
                                    </div>
                                    </div>
                                     
                                    <div class="col-md-12 text-center"> -->
                                        <?php //echo '<pre>'; print_r($guide_pick_drop); print_r($guide_days);exit;
                                        $guide_grand_total = 0;
                                    if($this->input->get('guide')=='yes'){
                                        $pattern = '/^guide_languages_/i';
                                        $guide_matches = array_filter($this->input->get(), function($key) use ($pattern) {
                                            return preg_match($pattern, $key);
                                        }, ARRAY_FILTER_USE_KEY );
                                        $j = 0;
                                        $guide_working_days = 0;
                                        
                                        foreach($guide_matches AS $key=>$guide_list){
                                            sort($guide_list);
                                            $where = 'LOWER(auxiliary_guide.location) = "'.strtolower($country).'" AND auxiliary_guide.languages = "'.implode(',',$guide_list).'" AND auxiliary_guide.status = "active" ';
                                            if(array_key_exists('driver_cum_guide', $this->input->get()) && $this->input->get('driver_cum_guide') <> ''){
                                                $arr_map = ['guide'=>'guide','driver_guide'=>'driver_cum_guide'];
                                                $where .= ' AND auxiliary_guide.guide_type = "'.$arr_map[$this->input->get('driver_cum_guide')].'"';
                                            }
                                            $guide_prices = $this->common_model->get_data('auxiliary_guide','', '', '*',$where, '', $count = false);
                                            if(!empty($guide_prices)){
                                                if($guide_prices[0]->guide_type == 'guide')
                                                {
                                                    foreach($guide_days AS $d){
                                                        if($d == 1) 
                                                        { 
                                                            $guide_working_days = $guide_working_days + 1; }
                                                        }
                                                }
                                                else if ($guide_prices[0]->guide_type == 'driver_cum_guide')
                                                {
                                                    foreach($guide_days AS $k=>$d){
                                                        if($k == 0 && $d == 0 && !empty($guide_pick_drop)) { 
                                                            $guide_working_days = $guide_working_days + 0.5;
                                                        }else if($k == count($guide_days)-1 && $d == 0 && !empty($guide_pick_drop)){
                                                            $guide_working_days = $guide_working_days + 0.5;
                                                        }else if($d==1){
                                                            $guide_working_days = $guide_working_days + 1;
                                                        }
                                                    }
                                                }
                                                
                                        ?>
                                            <!-- <div class="row p-2 bg-grey" style="line-height:1.2">             
                                                <div class="col-md-3" style="font-weight:600;"><?php echo 'Guide '.($j+1); ?></div>
                                                <div class="col-md-3" style="font-weight:600;"><?php echo strtoupper(implode(' , ',$guide_list)); ?></div>
                                                <div class="col-md-3" style="font-weight:600;"><?php echo (!empty($guide_prices))?$guide_prices[0]->day_charge:''; ?></div>
                                                <div class="col-md-1" style="font-weight:600;"><?php echo $this->input->get('guide_quantity')[$j]; ?></div>
                                                <div class="col-md-2" style="font-weight:600;"><?=$guide_working_days?></div>
                                            </div> -->
                                        <?php  
                                            $guide_grand_total = $guide_grand_total + ($guide_prices[0]->day_charge * $this->input->get('guide_quantity')[$j] * ($guide_working_days));
                                            }else {
                                               // echo 'No Matching Language Guides Found.';
                                            }
                                            $j++;
                                        } ?>
                                        
                                        <!-- <div class="row" style="background-color: #f5f5f5;font-weight:600;border-top:1px solid;">
                                            <div class="offset-9 col-md-3" style="font-weight:600;text-align: right;padding: 0 22px;"><?php echo $guide_grand_total; ?></div>
                                        </div> -->
                                     
                                    <?php } 
                                    else{ //echo 'No Guide';
                                     }?>
                                    <!-- <input type="hidden" id="hdn_guide_grand_total" name="hdn_guide_grand_total" value="<?=$guide_grand_total?>"/>
                                    </div>  
                                </div> -->
                                <?php
                                    $daywiseTransferData = $this->input->get('day_wise_transfer_data') ?? '';
                                ?>
                                <form id="frm-quotation">
                                <input type="hidden" name="quotation_arr" value='<?= htmlspecialchars(json_encode($quotation_save), ENT_QUOTES, 'UTF-8'); ?>' />
                                <input type="hidden" name="hotel_arr" value='<?= htmlspecialchars(json_encode($quotation_hotel_details), ENT_QUOTES, 'UTF-8'); ?>' />
                                <input type="hidden" id="hdn_guide_arr" name="guide_arr">
                                <input type="hidden" id="airport_pic_drop" name="airport_pic_drop">
                                <input type="hidden" id="luggage_vehicle_cost" name="luggage_vehicle_cost">
                                <input type="hidden" id="full_day_cost" name="full_day_cost">
                                <input type="hidden" id="overnight_cost" name="overnight_cost">
                                <input type="hidden" id="outside_cost" name="outside_cost">
                                <input type="hidden" id="sitescene_cost" name="sitescene_cost">
                                <input type="hidden" id="activity_cost" name="activity_cost">
                                <input type="hidden" id="entrance_data_json" name="entrance_data_json">
                                
                                <input type="hidden" id="meal_type_daywise_price" name="meal_type_daywise_price" value='<?= htmlspecialchars(json_encode($all_day_meal_prices), ENT_QUOTES, 'UTF-8') ?>'>
                                <input type="hidden" id="entertainment_daywise_data" name="entertainment_daywise_data" value='<?= htmlspecialchars(json_encode($all_day_entertainment), ENT_QUOTES, 'UTF-8') ?>'>
                                
                                <input type='hidden' class='grandTotalMeal' name='meal_cost' id="grandTotalMeal" value="<?php echo $total_meal_cost; ?>">
                                <input type="hidden" class='childMealCost' name="child_meal_cost" id="childMealCost" value="<?php echo $total_child_meal_cost; ?>">
                                
                                <input type="hidden" name="transportation" id="transportationData" value='<?=json_encode($transportation_cost)?>'>

                                <input type='hidden' class='saved_created_date' name='saved_created_date' value="<?php echo $this->input->get('saved_created_date') ?? ''; ?>">
                                <input type='hidden' class='daywise_transfer_data' name='daywise_transfer_data' value="<?= htmlspecialchars($daywiseTransferData ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                
                                <input type='hidden' class='routewise_transfer_data' name='routewise_transfer_data' value="<?=htmlspecialchars($this->input->get('routeChangeData') ?? '', ENT_QUOTES, 'UTF-8') ?>">

                                <input type="hidden" name="hotel_cost" id="hotel_cost" value='<?=json_encode($hotel_costing_category_wise) ?>'>
                                
                                <input type="hidden" name="saved_reduced_margins" id="saved_reduced_margins" value='<?=json_encode($saved_reduced_margins) ?>'>
                                <input type="hidden" name="saved_reduced_land_margins" id="saved_reduced_land_margins" value='<?=json_encode($saved_reduced_land_margins) ?>'>
                                
                                <input type="hidden" id="driver_data_json" name="driver_data_json" value='<?= htmlspecialchars($existing_driver_json ?? '') ?>'>        
                                
                                <div class="costing-section mt-1 mb-2">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">
                                            <b>Do you want to give the best quote?</b>&nbsp;&nbsp;

                                            <input type="radio" name="update_margin" value="yes"
                                                <?php if (!empty($saved_update_margin) && $saved_update_margin === 'yes') echo 'checked'; ?>>
                                            Yes

                                            <input type="radio" name="update_margin" value="no"
                                                <?php 
                                                    if (empty($saved_update_margin) || $saved_update_margin === 'no') {
                                                        echo 'checked';
                                                    }
                                                ?>>
                                            No
                                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <?php if($hotel_markup_percentage){ ?>
                                                <span style="color:black !important;"><b>Hotel Markup: <?=$hotel_markup_percentage;?>%</b></span>&nbsp;&nbsp;&nbsp;&nbsp;
                                            <?php } ?>
                                            <span style="color:black !important;"><b><?php if($hotel_markup_percentage){echo 'Land';}?> Markup: <?=$this->input->get('markup_percentage');?>%</b></span>
                                        </h5>
                                    </div>
                                    <div id="costing-table-container" style="overflow-y: scroll">
                                        <div class="text-center p-3">
                                            <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                                            <p class="mt-2 text-primary">Costing table will load in 2 seconds...</p>
                                        </div>
                                    </div>
                                </div>


                                <div class="card-body row">
                                    <div class="col-md-8">
                                        <h5 class="bold text-center" style="font-weight: 600;font-size:1.3rem;">Adult Mandatory Services</h5>
                                    <div class="row  mb-2 p-1" style="color:#FFF;font-weight:600;background-color:#207da6;">    
                                        <div class="col-md-3" style="font-weight:600;">Name</div>
                                        <div class="col-md-3" style="font-weight:600;">Cost</div>
                                        <div class="col-md-3" style="font-weight:600;">Quantity</div>
                                        <div class="col-md-3" style="font-weight:600;">Total</div>
                                    </div>
                                    <!-- </div>
                                     
                                    <div class="col-md-8 text-center"> -->
                                        <?php
                                        // $mandatory_grand_total = 0;
                                        // $j = 0;
                                        // foreach($this->input->get('hdn_mandatory_services') AS $services_list){ 
                                        //     $arr = explode('_|_',$services_list);
                                        //     $cost = $arr[1];
                                        //     $qnty = $this->input->get('mandatory_services_qnty')[$j];
                                        //     $total = $cost * $qnty;
                                         if (!empty($template_content)) {
                                        $lastIndex = count($template_content) - 1;
                                        $allSiteIds = (array) ($this->input->get('hdn_site_id') ?? []);
                                        $lastDaySiteIds = isset($allSiteIds[$lastIndex]) ? (array) $allSiteIds[$lastIndex] : [];
                                        $filtered = array_values(array_filter($lastDaySiteIds, fn($v) => $v !== '' && is_numeric($v)));
                                        if (!empty($filtered)) {
                                            $site_ids_str = implode(',', $filtered);
                                            $where2 = "sites.id IN ($site_ids_str) AND (category='miscellaneous' OR category='transfers') AND miscellaneous_cost='withoutcost'";
                                            
                                            $matching_sites = $this->common_model->get_data('sites', '', '', '*', $where2, '', '', '');
                                            
                                            $matching_ids = [];
                                            foreach ($matching_sites as $site) {
                                                $matching_ids[] = $site->id;
                                            }
                                            $non_matching_ids = array_diff($filtered, $matching_ids);
                                             count($non_matching_ids);
                                            if(count($non_matching_ids) == 0) {
                                                $total_guest = (int)$this->input->get('number_of_adults');
                                                $bottle= $total_guest*2;
                                            }else{
                                                $bottle= 0;
                                            }
                          
                                        }
                                    }

                                        $mandatory_grand_total = 0;
                                        $j = 0;
                                        $mandatory_services = $this->input->get('hdn_mandatory_services');
                                        $total_items = count($mandatory_services);
                                        $index = 0;
                                        foreach($this->input->get('hdn_mandatory_services') AS $services_list){ 

                                            $arr = explode('_|_',$services_list);
                                            $cost = $arr[1];
                                            $qnty = $this->input->get('mandatory_services_qnty')[$index];
                                           
                                            if ($index === $total_items - 1) {
                                                if(empty($saved_itinerary_details))
                                                {
                                                    $qnty = (int)$qnty - (int)$bottle;
                                                }else{
                                                    $qnty = (int)$qnty;
                                                }
                                                if ($qnty < 0) $qnty = 0;
                                            }

                                            $total = $cost * $qnty;
                                            $index++;
                                        ?>
                                            <div class="row p-2 bg-grey mandatory-row" data-index="<?= $j ?>" style="line-height:1.2">             
                                                <div class="col-md-3" style="font-weight:600;"><?= $arr[0]; ?></div>
                                                <div class="col-md-3" style="font-weight:600;">
                                                    <input type="text" name="mandatory_services_cost[]"  value="<?= $cost ?>" class="mandatory-cost" data-index="<?= $j ?>">
                                                </div>
                                                <div class="col-md-3" style="font-weight:600;">
                                                    <input type="text"  name="mandatory_services_qnty[]" value="<?= $qnty ?>" class="mandatory-qty" data-index="<?= $j ?>">
                                                    <input type="hidden" name="mandatory_services_name[]" value="<?= $arr[0] ?>">
                                                </div>
                                                <div class="col-md-3" style="font-weight:600;">
                                                    <input type="text" value="<?= $total ?>" class="mandatory-total" data-index="<?= $j ?>" readonly>
                                                </div>
                                            </div>
                                        <?php 
                                            $mandatory_grand_total += $total;                                            
                                            $j++;
                                        } ?>
                                        <div class="row p-1" style="background:#6bafba7a;font-weight:600;border-top:1px solid;">
                                            <div class="offset-9 col-md-3" style="font-weight:600;">
                                                <input type="text" value="<?= $mandatory_grand_total; ?>" id="mandatory_grand_total" readonly>
                                            </div>
                                        </div>
                                        <!-- <input type="text" id="hdn_mandatory_grand_total" name="hdn_mandatory_grand_total" value="<?= $mandatory_grand_total ?>"/> -->
                                    </div>                                  
                                    
                            <input type="hidden" name="totalTrainPrice" value="" id="totalTrainPrice">
                            <input type="hidden" name="totalChildTrainPrice" value="" id="totalChildTrainPrice">
                            <input type="hidden" name="totalRoadPrice" value="" id="totalRoadPrice">
                            <input type="hidden" name="totalTrainTansportPrice" value="" id="totalTrainTansportPrice">
                            <input type="hidden" id="daywise_train_transport_data" name="daywise_train_transport_data" value="">
                            <input type="hidden" id="daywiseRoadData" name="daywise_road_data" value="">
                            <input type="hidden" id="daywiseTrainData" name="daywise_train_data" value="">
                            
                            <input type="hidden" value="<?=$all_days_airport_total;?>" id="all_days_airport_total">
                            <input type="hidden" value="<?=$all_day_luggage_total;?>" id="all_day_luggage_total">
                            <input type="hidden" value="<?=$day_travel_total;?>" id="day_travel_total">
                            <input type="hidden" value="<?=$all_days_outside_transport;?>" id="all_days_outside_transport">
                            <input type="hidden" value="<?=$all_days_full_day_total;?>" id="all_days_full_day_total">
                            <input type="hidden" value="<?=$updown_total;?>" id="updown_total">
                
                            <input type="hidden" value="<?=$overnight_toll_price;?>" id="overnight_toll_price">
                            <input type="hidden" value="<?=$outside_toll_price;?>" id="outside_toll_price">
                            <input type="hidden" value="<?=$outside_hotel_toll;?>" id="outside_hotel_toll">

                            <?php $final_transport=$all_days_full_day_total+ $updown_total +$day_travel_total+ $all_days_outside_transport + $all_day_luggage_total + $all_days_airport_total;
                            $final_transport_without_toll = $final_transport;
                            $final_toll_price = $overnight_toll_price+$outside_toll_price+$outside_hotel_toll;
                            ?>
           
                            
                        <!-- <div class="alert pt-5" style="margin-bottom:4px !important;padding:6px;font-size:14px;"> -->
                            <div class="col-md-1" ></div>
                            <div class="col-md-3" style="">
                                <h5 class="bold text-center" style="font-weight: 600;font-size:1.3rem;">Transport Bundle</h5>
                            <div class="row p-1" style="color:#FFF;font-weight:600;background-color:#207da6;">
                                <div class="col-md-7 text-right">Type</div>
                                <div class="col-md-5 text-right">Price</div>
                                <!-- <div class="col-md-4 text-right">Changed Price</div> -->
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Transport Bundle</div>
                                 <input type="hidden" value="<?php echo $saved_total_transport_without_tol;?>" id="saved_total_transport_without_tol">
                                <div class="col-md-5 text-right"><input type="text" name="final_transport_without_toll" id="final_transport_without_toll" readonly>
                            </div>
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Discount Transport Bundle</div>
                                <div class="col-md-5 text-right"><input type="text" name="discount_bundle_price" id="discount_bundle_price" value="<?php echo $saved_discount_bundle_price  ?>" oninput="triggerMarginTableLoad()">
                            </div>
                            </div>
                            <?php if ($hasTrain): ?>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Train Transfer Adult</div>
                                <div class="col-md-5 text-right"><input type="text" name="train_adult_price" id="train_adult_price" value="" readonly>
                            </div>
                            </div>
                            <?php endif; ?>
                            <?php if ($hasTrain && $this->input->get('number_of_child') > 0): ?>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Train Transfer Child</div>
                                <div class="col-md-5 text-right"><input type="text" name="train_child_price" id="train_child_price" value="" readonly>
                            </div>
                            </div>
                            <?php endif; ?>
                            <div class="row" style="font-weight:600;">
                                <div class="col-md-12" class="form-group">
                                    <label for=""><b>Email Remark</b></label>
                                    <textarea type="text" name="fremark" id="fremark" placeholder="Enter Email Remark" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 p-t-20 text-right">
                                <!--<button type="button" id="btn-submit-save"-->
                                <!--    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-info">Save</button>-->
                                <!--<button type="button" id="btn-submit"-->
                                <!--    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-primary">Email</button>-->
                                <!--<a href="#" id="btn-email-body" target="_blank" -->
                                <!--class="p-1 mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-primary">-->
                                <!--Email Body-->
                                <!--</a>-->
                                 <a href="#" id="btn-email-body" target="_blank" class="p-1 mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-info" style="pointer-events:none; opacity:0.6;">
                                Save and Email Body
                                </a>
                                
                                <a href="#" id="btn-email-body-preview" target="_blank" class="p-1 mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-primary" style="pointer-events:none; opacity:0.6;">Email Body Preview</a>
                                

                            </div>
                            <div class="col-lg-12 p-t-20 text-right">
                                <div id="msg_div"></div>
                            </div>
                            </div>
                            <!-- <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Toll</div>
                                <div class="col-md-5 text-right"> -->
                                    <input type="hidden" value="<?=$final_toll_price;?>" id="final_toll_price" name="final_toll_price" readonly>
                                <!-- </div>
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-7 text-right">Updated </div>
                                <div class="col-md-5 text-right"> -->
                                    <input type="hidden" value="<?=$final_transport;?>" id="final_transport" name="final_transport">
                                <!-- </div>
                            </div> -->
                            <!-- <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-4 text-right">Sitescene</div>
                                <div class="col-md-4 text-right"><span><?=$final_ticket_price;?></span></div>
                                <div class="col-md-4 text-right"> -->
                                    <input type="hidden" value="<?=$final_ticket_price;?>" id="hdn_final_ticket_price" name="hdn_final_ticket_price">
                                    <input type="hidden" value="" id="hdn_final_group_ticket_price" name="hdn_final_group_ticket_price">
                                    <input type="hidden" value="" id="hdn_final_child_ticket_price" name="hdn_final_child_ticket_price">

                                <!-- </div>
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-4 text-right">Activities</div>
                                <div class="col-md-4 text-right"><span><?=$all_day_activities_total;?></span></div>
                                <div class="col-md-4 text-right"> -->
                                    <input type="hidden" value="<?=$all_day_activities_total;?>" id="all_day_activities_total" name="all_day_activities_total">
                                    <input type="hidden" value="" id="all_day_child_activities_total" name="all_day_child_activities_total">
                                    <input type="hidden" id="hdn_group_activity_total" value="0">


                                <!-- </div>
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-4 text-right">Guide</div>
                                <div class="col-md-4 text-right"><span><?= $all_days_total; ?></span></div>
                                <div class="col-md-4 text-right"> -->
                                    <input type="hidden" value="<?= $all_days_total; ?>" id="hdn_guide_grand_total" name="hdn_guide_grand_total">
                                <!-- </div>
                            </div>
                            <div class="row p-1" style="font-weight:600;">
                                <div class="col-md-4 text-right">Mandatory Services</div>
                                <div class="col-md-4 text-right"><span><?=$mandatory_grand_total;?></span></div>
                                <div class="col-md-4 text-right"> -->
                                    <input type="hidden" id="hdn_mandatory_grand_total" name="hdn_mandatory_grand_total" value="<?= $mandatory_grand_total ?>"/>
                                    
                                    <input type="hidden" name="entrance_group_total" id="entrance_group_total" value="<?= $all_day_entrance_group_total ?? 0 ?>">
                                    <input type="hidden" name="entrance_adult_total" id="entrance_adult_total" value="<?= $all_day_entrance_adult_total ?? 0 ?>">
                                    <input type="hidden" name="entrance_child_total" id="entrance_child_total" value="<?= $all_day_entrance_child_total ?? 0 ?>">
                                    
                                    <input type="hidden" name="driver_grand_total" id="driver_grand_total" class="form-control form-control-sm" value="0">
                                    
                                    <input type="hidden" id="saved_overall_amout" name="saved_overall_amout" value="<?= $overall_amount['overall_total'] ?? '' ?>"/>
                                    <input type="hidden" id="reference_id" name="reference_id" value=""/>
                                <!-- </div>
                            </div> -->
                            </div>
                            
                            <?php if(($this->input->get('saved_created_date') > '2026-03-17 17:19:31' && $this->input->get('saved_child_mandatory_services') !='[]' && $this->input->get('number_of_child') > 0) || $this->input->get('saved_created_date') =='' && $this->input->get('number_of_child') > 0){ ?>
                            <div class="card-body row">
                                <div class="col-md-8">
                                    <h5 class="bold text-center" style="font-weight: 600;font-size:1.3rem;">Child Mandatory Services</h5>
                                    <div class="row mb-2 p-1" style="color:#FFF;font-weight:600;background-color:#207da6;">    
                                        <div class="col-md-3" style="font-weight:600;">Name</div>
                                        <div class="col-md-3" style="font-weight:600;">Cost</div>
                                        <div class="col-md-3" style="font-weight:600;">Quantity</div>
                                        <div class="col-md-3" style="font-weight:600;">Total</div>
                                    </div>
                                    <?php
                                    // Bottle calculation based on last day sites (same logic as adult)
                                    if (!empty($template_content)) {
                                        $lastIndex = count($template_content) - 1;
                                        $allSiteIds = (array) ($this->input->get('hdn_site_id') ?? []);
                                        $lastDaySiteIds = isset($allSiteIds[$lastIndex]) ? (array) $allSiteIds[$lastIndex] : [];
                                        $filtered = array_values(array_filter($lastDaySiteIds, fn($v) => $v !== '' && is_numeric($v)));
                                        if (!empty($filtered)) {
                                            $site_ids_str = implode(',', $filtered);
                                            $where2 = "sites.id IN ($site_ids_str) AND (category='miscellaneous' OR category='transfers') AND miscellaneous_cost='withoutcost'";
                                            $matching_sites = $this->common_model->get_data('sites', '', '', '*', $where2, '', '', '');
                                            $matching_ids = [];
                                            foreach ($matching_sites as $site) {
                                                $matching_ids[] = $site->id;
                                            }
                                            $non_matching_ids = array_diff($filtered, $matching_ids);
                                            if (count($non_matching_ids) == 0) {
                                                $total_guest = (int)$this->input->get('number_of_child');
                                                $bottle = $total_guest * 2;
                                            } else {
                                                $bottle = 0;
                                            }
                                        }
                                    }

                                    $child_mandatory_grand_total = 0;
                                    $j = 0;
                                    $child_mandatory_services = $this->input->get('child_hdn_mandatory_services');
                                    $total_items = count($child_mandatory_services);
                                    $index = 0;
                                    foreach ($child_mandatory_services as $services_list) { 
                                        $arr = explode('_|_', $services_list);
                                        $cost = $arr[1];
                                        $qnty = $this->input->get('child_mandatory_services_qnty')[$index];

                                        // Adjust quantity for the last item if no saved itinerary
                                        if ($index === $total_items - 1) {
                                            if (empty($saved_itinerary_details)) {
                                                $qnty = (int)$qnty - (int)$bottle;
                                            } else {
                                                $qnty = (int)$qnty;
                                            }
                                            if ($qnty < 0) $qnty = 0;
                                        }

                                        $total = $cost * $qnty;
                                        $index++;
                                    ?>
                                        <div class="row p-2 bg-grey mandatory-row" data-index="<?= $j ?>" style="line-height:1.2">             
                                            <div class="col-md-3" style="font-weight:600;"><?= $arr[0]; ?></div>
                                            <div class="col-md-3" style="font-weight:600;">
                                                <input type="text" name="child_mandatory_services_cost[]" value="<?= $cost ?>" class="child-mandatory-cost" data-index="<?= $j ?>">
                                            </div>
                                            <div class="col-md-3" style="font-weight:600;">
                                                <input type="text" name="child_mandatory_services_qnty[]" value="<?= $qnty ?>" class="child-mandatory-qty" data-index="<?= $j ?>">
                                                <input type="hidden" name="child_mandatory_services_name[]" value="<?= $arr[0] ?>">
                                            </div>
                                            <div class="col-md-3" style="font-weight:600;">
                                                <input type="text" value="<?= $total ?>" class="child-mandatory-total" data-index="<?= $j ?>" readonly>
                                            </div>
                                        </div>
                                    <?php 
                                        $child_mandatory_grand_total += $total;
                                        $j++;
                                    } ?>
                                    <div class="row p-1" style="background:#6bafba7a;font-weight:600;border-top:1px solid;">
                                        <div class="offset-9 col-md-3" style="font-weight:600;">
                                            <input type="text" value="<?= $child_mandatory_grand_total; ?>" id="child_mandatory_grand_total" readonly>
                                        </div>
                                    </div>
                                </div>     
                                </div>
                            </div>
                            <?php }?>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
         </div>
    </div>
</div>

<script>
    // document.addEventListener('DOMContentLoaded', function() {
    //     // Load initial data from PHP
    //     let allMealData = <?= json_encode($all_day_meal_prices) ?>;
    //     let allEntertainmentData = <?= json_encode($all_day_entertainment) ?>;

    //     const mealHidden = document.getElementById('meal_type_daywise_price');
    //     const entHidden = document.getElementById('entertainment_daywise_data');

    //     // ------------------------------------------------------------------
    //     // Helper: sort an object by its keys in natural order (Day_1, Day_2...)
    //     // ------------------------------------------------------------------
    //     function sortObjectByKeys(obj) {
    //         return Object.keys(obj)
    //             .sort((a, b) => {
    //                 // Extract numeric part from "Day_X" or "day_X"
    //                 const numA = parseInt(a.replace(/\D/g, ''), 10);
    //                 const numB = parseInt(b.replace(/\D/g, ''), 10);
    //                 return numA - numB;
    //             })
    //             .reduce((sorted, key) => {
    //                 sorted[key] = obj[key];
    //                 return sorted;
    //             }, {});
    //     }

    //     // ------------------------------------------------------------------
    //     // Update hidden fields with sorted data
    //     // ------------------------------------------------------------------
    //     function updateMealHidden() {
    //         allMealData = sortObjectByKeys(allMealData);
    //         mealHidden.value = JSON.stringify(allMealData);
    //     }

    //     function updateEntertainmentHidden() {
    //         allEntertainmentData = sortObjectByKeys(allEntertainmentData);
    //         entHidden.value = JSON.stringify(allEntertainmentData);
    //     }

    //     // ------------------------------------------------------------------
    //     // Update meal data (modifies allMealData and calls updateMealHidden)
    //     // ------------------------------------------------------------------
    //     function setMealData(dayKey, mealId, price, totalPersons) {
    //         if (!allMealData[dayKey]) allMealData[dayKey] = {};
    //         allMealData[dayKey][mealId] = {
    //             ...(allMealData[dayKey][mealId] || {}),
    //             price: price,
    //             meal_total: price * totalPersons
    //         };
    //         updateMealHidden();
    //     }

    //     // ------------------------------------------------------------------
    //     // Update entertainment data (modifies allEntertainmentData and calls updateEntertainmentHidden)
    //     // ------------------------------------------------------------------
    //     function setEntertainmentData(dayKey, mealId, price, qty) {
    //         if (!allEntertainmentData[dayKey]) allEntertainmentData[dayKey] = {};
    //         allEntertainmentData[dayKey][mealId] = {
    //             price: price,
    //             qty: qty,
    //             total: price * qty
    //         };
    //         updateEntertainmentHidden();
    //     }

    //     // ------------------------------------------------------------------
    //     // Calculate belly dance row total
    //     // ------------------------------------------------------------------
    //     function updateBellyRow($row) {
    //         const price = parseFloat($row.find('.meal-dance-price').val()) || 0;
    //         const qty = parseFloat($row.find('.meal-price-qty').val()) || 0;
    //         const total = price * qty;
    //         $row.find('.meal-total').val(total);
    //         return { price, qty, total };
    //     }

    //     // ------------------------------------------------------------------
    //     // Update grand total (sum of all .meal-total)
    //     // ------------------------------------------------------------------
    //     function updateGrandTotal() {
    //         let grandTotal = 0;
    //         document.querySelectorAll('.meal-total').forEach(el => {
    //             grandTotal += parseFloat(el.value) || 0;
    //         });
    //         document.querySelectorAll('.grandTotalMeal').forEach(el => {
    //             if (el.tagName === 'INPUT') el.value = grandTotal;
    //             else el.textContent = grandTotal.toLocaleString();
    //         });
    //     }

    //     // ------------------------------------------------------------------
    //     // Event listeners
    //     // ------------------------------------------------------------------
    //     $(document).on('input', '.meal-price', function() {
    //         const $row = $(this).closest('tr');
    //         const price = parseFloat($(this).val()) || 0;
    //         const persons = parseInt($(this).data('persons')) || 0;
    //         const total = price * persons;
    //         $row.find('.meal-total').val(total);

    //         const match = $(this).attr('name').match(/meal_price\[(.*?)\]\[(.*?)\]/);
    //         if (match) {
    //             const dayKey = match[1];
    //             const mealId = match[2];
    //             setMealData(dayKey, mealId, price, persons);
    //         }
    //         updateGrandTotal();
    //     });

    //     $(document).on('input', '.meal-dance-price', function() {
    //         const $row = $(this).closest('tr');
    //         const { price, qty } = updateBellyRow($row);

    //         const match = $(this).attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
    //         if (match) {
    //             const dayKey = match[1];
    //             const mealId = match[2];
    //             setEntertainmentData(dayKey, mealId, price, qty);
    //         }
    //         updateGrandTotal();
    //     });

    //     $(document).on('input', '.meal-price-qty', function() {
    //         const $row = $(this).closest('tr');
    //         const { price, qty } = updateBellyRow($row);

    //         // Try to get identifiers from quantity input, fallback to price input
    //         let match = $(this).attr('name').match(/entertainment_qty\[(.*?)\]\[(.*?)\]/);
    //         if (!match) {
    //             const priceInput = $row.find('.meal-dance-price');
    //             match = priceInput.attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
    //         }
    //         if (match) {
    //             const dayKey = match[1];
    //             const mealId = match[2];
    //             setEntertainmentData(dayKey, mealId, price, qty);
    //         }
    //         updateGrandTotal();
    //     });

    //     // ------------------------------------------------------------------
    //     // Initialize on page load
    //     // ------------------------------------------------------------------
    //     // Sort initial data
    //     allMealData = sortObjectByKeys(allMealData);
    //     allEntertainmentData = sortObjectByKeys(allEntertainmentData);
    //     mealHidden.value = JSON.stringify(allMealData);
    //     entHidden.value = JSON.stringify(allEntertainmentData);

    //     $('.meal-price').each(function() {
    //         const $row = $(this).closest('tr');
    //         const price = parseFloat($(this).val()) || 0;
    //         const persons = parseInt($(this).data('persons')) || 0;
    //         const total = price * persons;
    //         $row.find('.meal-total').val(total);

    //         const match = $(this).attr('name').match(/meal_price\[(.*?)\]\[(.*?)\]/);
    //         if (match) {
    //             const dayKey = match[1];
    //             const mealId = match[2];
    //             setMealData(dayKey, mealId, price, persons);
    //         }
    //     });

    //     $('.meal-dance-price').each(function() {
    //         const $row = $(this).closest('tr');
    //         const { price, qty } = updateBellyRow($row);
    //         const match = $(this).attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
    //         if (match) {
    //             const dayKey = match[1];
    //             const mealId = match[2];
    //             setEntertainmentData(dayKey, mealId, price, qty);
    //         }
    //     });

    //     updateGrandTotal();
    // });

document.addEventListener('DOMContentLoaded', function() {
        // Load initial data from PHP
        let allMealData = <?= json_encode($all_day_meal_prices) ?>;
        let allEntertainmentData = <?= json_encode($all_day_entertainment) ?>;

        const mealHidden = document.getElementById('meal_type_daywise_price');
        const entHidden  = document.getElementById('entertainment_daywise_data');
        const childMealHidden = document.getElementById('childMealCost'); // if exists

        // ------------------------------------------------------------------
        // Helper: sort an object by its keys in natural order
        // ------------------------------------------------------------------
        function sortObjectByKeys(obj) {
            return Object.keys(obj)
                .sort((a, b) => {
                    const numA = parseInt(a.replace(/\D/g, ''), 10);
                    const numB = parseInt(b.replace(/\D/g, ''), 10);
                    return numA - numB;
                })
                .reduce((sorted, key) => {
                    sorted[key] = obj[key];
                    return sorted;
                }, {});
        }

        // ------------------------------------------------------------------
        // Update hidden fields with sorted data
        // ------------------------------------------------------------------
        // function updateMealHidden() {
        //     allMealData = sortObjectByKeys(allMealData);
        //     mealHidden.value = JSON.stringify(allMealData);
        // }
        function updateMealHidden() {
            allMealData = sortObjectByKeys(allMealData);
            // Update the combined field
            mealHidden.value = JSON.stringify(allMealData);
            
            // Update each per‑day hidden field
            Object.keys(allMealData).forEach(dayKey => {
                const dayHidden = document.getElementById(`meal_type_daywise_price_${dayKey}`);
                if (dayHidden) {
                    dayHidden.value = JSON.stringify(allMealData[dayKey]);
                }
            });
        }

        function updateEntertainmentHidden() {
            allEntertainmentData = sortObjectByKeys(allEntertainmentData);
            entHidden.value = JSON.stringify(allEntertainmentData);
        }

        // ------------------------------------------------------------------
        // Update adult meal data
        // ------------------------------------------------------------------
        function setMealData(dayKey, mealId, price, adultCount) {
            if (!allMealData[dayKey]) allMealData[dayKey] = {};
            // if (!allMealData[dayKey][mealId]) {
            //     allMealData[dayKey][mealId] = { adult: {}, child_groups: [] };
            // }
            if (!allMealData[dayKey][mealId]) {
                allMealData[dayKey][mealId] = { adult: {}, child_groups: [] };
            }

            if (!allMealData[dayKey][mealId].child_groups) {
                allMealData[dayKey][mealId].child_groups = [];
            }
            allMealData[dayKey][mealId].adult = {
                price: price,
                count: adultCount,
                total: price * adultCount
            };
            updateMealHidden();
        }

        function setChildGroupData(dayKey, mealId, groupRange, price, count) {
            if (!allMealData[dayKey]) allMealData[dayKey] = {};

            if (!allMealData[dayKey][mealId]) {
                allMealData[dayKey][mealId] = { adult: {}, child_groups: [] };
            }

            if (!allMealData[dayKey][mealId].child_groups) {
                allMealData[dayKey][mealId].child_groups = [];
            }

            let groups = allMealData[dayKey][mealId].child_groups;

            let existing = groups.find(g => g.range === groupRange);

            if (existing) {
                existing.price = price;
                existing.count = count;
                existing.total = price * count;
            } else {
                groups.push({
                    range: groupRange,
                    price: price,
                    count: count,
                    total: price * count
                });
            }

            updateMealHidden();
        }

        // ------------------------------------------------------------------
        // Update entertainment data
        // ------------------------------------------------------------------
        function setEntertainmentData(dayKey, mealId, price, qty) {
            if (!allEntertainmentData[dayKey]) allEntertainmentData[dayKey] = {};
            allEntertainmentData[dayKey][mealId] = {
                price: price,
                qty: qty,
                total: price * qty
            };
            updateEntertainmentHidden();
        }

        // ------------------------------------------------------------------
        // Update belly dance row total
        // ------------------------------------------------------------------
        function updateBellyRow($row) {
            const price = parseFloat($row.find('.meal-dance-price').val()) || 0;
            const qty = parseFloat($row.find('.meal-price-qty').val()) || 0;
            const total = price * qty;
            $row.find('.meal-total').val(total);
            return { price, qty, total };
        }

        // ------------------------------------------------------------------
        // Update child row total
        // ------------------------------------------------------------------
        function updateChildRow($row) {
            const price = parseFloat($row.find('.child-price').val()) || 0;
            const count = parseInt($row.find('.child-count-input').val()) || 0;
            const total = price * count;
            $row.find('.child-total').val(total);
            return { price, count, total, range: $row.data('group') };
        }

        // ------------------------------------------------------------------
        // Update grand total (sum of all .meal-total and .child-total)
        // ------------------------------------------------------------------
        function updateGrandTotal() {
            let grandTotal = 0;
            // Adult totals (including belly dance)
            document.querySelectorAll('.meal-total').forEach(el => {
                grandTotal += parseFloat(el.value) || 0;
            });
            // Child totals
            // document.querySelectorAll('.child-total').forEach(el => {
            //     grandTotal += parseFloat(el.value) || 0;
            // });
            document.querySelectorAll('.grandTotalMeal').forEach(el => {
                if (el.tagName === 'INPUT') el.value = grandTotal;
                else el.textContent = grandTotal.toLocaleString();
            });
            // Update child total hidden if exists
            if (childMealHidden) {
                let childTotal = 0;
                document.querySelectorAll('.child-total').forEach(el => {
                    childTotal += parseFloat(el.value) || 0;
                });
                childMealHidden.value = childTotal;
            }
        }

        // ------------------------------------------------------------------
        // Event listener for adult meal price changes
        // ------------------------------------------------------------------
        $(document).on('input', '.meal-price', function() {
            const $row = $(this).closest('tr');
            const price = parseFloat($(this).val()) || 0;
            const adultCount = parseInt($(this).data('persons')) || 0;

            const adultTotal = price * adultCount;
            $row.find('.meal-total').first().val(adultTotal);

            const match = $(this).attr('name').match(/meal_price\[(.*?)\]\[(.*?)\]/);
            if (match) {
                const dayKey = match[1];
                const mealId = match[2];
                setMealData(dayKey, mealId, price, adultCount);
            }
            updateGrandTotal();
        });

        // ------------------------------------------------------------------
        // Event listener for child price / count changes
        // ------------------------------------------------------------------
        $(document).on('input', '.child-price, .child-count-input', function() {
            const $row = $(this).closest('tr');
            const mealId = $row.data('meal-id');
            const groupRange = $row.data('group');
            const { price, count } = updateChildRow($row);

            // Determine day key from the table's data-day-key attribute
            const $table = $row.closest('table');
            const dayKey = $table.data('day-key');
            if (dayKey && mealId && groupRange) {
                setChildGroupData(dayKey, mealId, groupRange, price, count);
                updateGrandTotal();
            }
        });

        // ------------------------------------------------------------------
        // Event listeners for belly dance price/quantity changes
        // ------------------------------------------------------------------
        $(document).on('input', '.meal-dance-price', function() {
            const $row = $(this).closest('tr');
            const { price, qty } = updateBellyRow($row);

            const match = $(this).attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
            if (match) {
                const dayKey = match[1];
                const mealId = match[2];
                setEntertainmentData(dayKey, mealId, price, qty);
            }
            updateGrandTotal();
        });


        $(document).on('input', '.meal-price-qty', function() {
            const $row = $(this).closest('tr');
            const { price, qty } = updateBellyRow($row);

            let match = $(this).attr('name').match(/entertainment_qty\[(.*?)\]\[(.*?)\]/);
            if (!match) {
                const priceInput = $row.find('.meal-dance-price');
                match = priceInput.attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
            }
            if (match) {
                const dayKey = match[1];
                const mealId = match[2];
                setEntertainmentData(dayKey, mealId, price, qty);
            }
            updateGrandTotal();
        });

        // ------------------------------------------------------------------
        // Initialize on page load
        // ------------------------------------------------------------------
        // Sort initial data
        allMealData = sortObjectByKeys(allMealData);
        allEntertainmentData = sortObjectByKeys(allEntertainmentData);
        mealHidden.value = JSON.stringify(allMealData);
        entHidden.value = JSON.stringify(allEntertainmentData);

        // Initialize adult meal rows
        $('.meal-price').each(function() {
            const $row = $(this).closest('tr');
            const price = parseFloat($(this).val()) || 0;
            const adultCount = parseInt($(this).data('persons')) || 0;
            const adultTotal = price * adultCount;
            $row.find('.meal-total').first().val(adultTotal);

            const match = $(this).attr('name').match(/meal_price\[(.*?)\]\[(.*?)\]/);
            if (match) {
                const dayKey = match[1];
                const mealId = match[2];
                setMealData(dayKey, mealId, price, adultCount);
            }
        });

        // Initialize child rows
        $('.child-price, .child-count-input').each(function() {
            const $row = $(this).closest('tr');
            const mealId = $row.data('meal-id');
            const groupRange = $row.data('group');
            const price = parseFloat($row.find('.child-price').val()) || 0;
            const count = parseInt($row.find('.child-count-input').val()) || 0;
            const total = price * count;
            $row.find('.child-total').val(total);

            const $table = $row.closest('table');
            const dayKey = $table.data('day-key');
            if (dayKey && mealId && groupRange) {
                setChildGroupData(dayKey, mealId, groupRange, price, count);
            }
        });

        // Initialize belly dance rows
        $('.meal-dance-price').each(function() {
            const $row = $(this).closest('tr');
            const { price, qty } = updateBellyRow($row);
            const match = $(this).attr('name').match(/entertainment_price\[(.*?)\]\[(.*?)\]/);
            if (match) {
                const dayKey = match[1];
                const mealId = match[2];
                setEntertainmentData(dayKey, mealId, price, qty);
            }
        });

        updateGrandTotal();
    });
</script>

 <script>
        $(document).ready(function() {

        // Function to calculate and update totals for train transport
        function updateTrainTransportTotals(day) {
            let dayTotal = 0;
            let dayVehicles = [];

            // Get all rows for the specified day
            $(`.train-transport-transfer-row[data-day="${day}"]`).each(function() {
                const $row = $(this);
                const transportId = $row.data('transport-id');
                const vehicleName = $row.find('.col-md-3').text().trim();
                const multiplier = parseInt($row.data('multiplier')) || 2;   // <-- read multiplier

                // Get price and quantity values
                let price = parseFloat($row.find('.train_transport_price').val().replace(/,/g, '')) || 0;
                let qty = parseInt($row.find('.train_transport_qty').val()) || 0;

                // Calculate total for this vehicle using the multiplier
                let total = price * qty * multiplier;

                // Update total field
                $row.find('.train_transport_total').val(total.toFixed(0));

                // Add to day total
                dayTotal += total;

                // Add to vehicles array if price > 0 and vehicle name exists
                if (price >= 0 && vehicleName) {
                    dayVehicles.push({
                        transport_id: transportId,
                        vehicle_name: vehicleName,
                        price: price,
                        qty: qty,
                        total: total
                    });
                }
            });

            // Update total for this day
            $(`#dayTotalTrainTransport_${day}`).val(dayTotal.toFixed(0));

            // Update the daywise data input
            if (dayVehicles.length > 0) {
                let dayData = {
                    day: parseInt(day),
                    type: 'train',
                    vehicles: dayVehicles
                };
                $(`#daywiseTrainTransportData_${day}`).val(JSON.stringify(dayData));
            } else {
                $(`#daywiseTrainTransportData_${day}`).val('');
            }
            updateFinalTransport();

            return dayTotal;
        }

        // Function to calculate and update overall total
        function updateOverallTotal() {
            let grandTotal = 0;

            // Find all unique days
            let days = [];
            $('.train-transport-transfer-row').each(function() {
                let day = $(this).data('day');
                if (!days.includes(day)) {
                    days.push(day);
                }
            });

            // Calculate total for each day and sum them
            days.forEach(function(day) {
                let dayTotal = 0;
                $(`.train-transport-transfer-row[data-day="${day}"]`).each(function() {
                    let price = parseFloat($(this).find('.train_transport_price').val().replace(/,/g, '')) || 0;
                    let qty = parseInt($(this).find('.train_transport_qty').val()) || 0;
                    let multiplier = parseInt($(this).data('multiplier')) || 2;   // <-- read multiplier
                    dayTotal += price * qty * multiplier;
                });
                grandTotal += dayTotal;
            });

            // Update overall total input
            $('#totalTrainTansportPrice').val(grandTotal.toFixed(0));

            // Collect all days data for the main input
            let allDaysData = [];
            days.forEach(function(day) {
                let dayDataStr = $(`#daywiseTrainTransportData_${day}`).val();
                if (dayDataStr) {
                    try {
                        allDaysData.push(JSON.parse(dayDataStr));
                    } catch(e) {
                        console.error('Error parsing day data:', e);
                    }
                }
            });

            // Update the main daywise_train_transport_data input
            if (allDaysData.length > 0) {
                $('#daywise_train_transport_data').val(JSON.stringify(allDaysData));
            } else {
                $('#daywise_train_transport_data').val('');
            }
            updateFinalTransport();
        }

        // Event handlers remain unchanged (they call the updated functions)
        $(document).on('input', '.train_transport_price', function() {
            const $row = $(this).closest('.train-transport-transfer-row');
            const day = $row.data('day');

            let value = $(this).val().replace(/[^0-9.]/g, '');
            if (value) {
                value = parseFloat(value).toFixed(0);
                $(this).val(value);
            }

            updateTrainTransportTotals(day);
            updateOverallTotal();
        });

        $(document).on('input', '.train_transport_qty', function() {
            const $row = $(this).closest('.train-transport-transfer-row');
            const day = $row.data('day');

            let value = $(this).val().replace(/[^0-9]/g, '');
            if (value) {
                value = parseInt(value);
                if (value < 0) value = 0;
                $(this).val(value);
            } else {
                $(this).val(0);
            }

            updateTrainTransportTotals(day);
            updateOverallTotal();
        });

        $(document).on('blur', '.train_transport_price', function() {
            let value = $(this).val().replace(/[^0-9.]/g, '');
            if (value) {
                value = parseFloat(value);
                if (!isNaN(value)) {
                    $(this).val(value.toFixed(0));
                } else {
                    $(this).val('0.00');
                }
            } else {
                $(this).val('0.00');
            }
            $(this).trigger('input');
        });

        $(document).on('blur', '.train_transport_qty', function() {
            let value = $(this).val().replace(/[^0-9]/g, '');
            if (value) {
                value = parseInt(value);
                if (value < 0) value = 0;
                $(this).val(value);
            } else {
                $(this).val('0');
            }
            $(this).trigger('input');
        });

        // Initialisation
        function initializeTotals() {
            let days = [];
            $('.train-transport-transfer-row').each(function() {
                let day = $(this).data('day');
                if (!days.includes(day)) {
                    days.push(day);
                }
            });

            days.forEach(function(day) {
                updateTrainTransportTotals(day);
            });

            updateOverallTotal();
        }

        setTimeout(initializeTotals, 100);
    });
</script>
<script>
    
    function getTotalRoadAmount() {
        let total = 0;
        $('.road_total').each(function () {
            let val = parseFloat($(this).val()) || 0;
            total += val;
        });
        $('#totalRoadPrice').val(total.toFixed(0));
        return total;
    }

    function updateTollDisplay($row) {
        // Called when quantity changes: update visible toll = perUnit * qty
        let perUnit = parseFloat($row.find('.road_toll_perunit').val()) || 0;
        let qty = parseFloat($row.find('.road_qty').val()) || 1;
        let totalToll = perUnit * qty;
        $row.find('.road_toll').val(totalToll.toFixed(0));
        updateFinalToll();
    }

    function updatePerUnitFromToll($row) {
        // Called when user edits the visible toll: recalc per-unit
        let totalToll = parseFloat($row.find('.road_toll').val()) || 0;
        let qty = parseFloat($row.find('.road_qty').val()) || 1;
        let perUnit = qty > 0 ? totalToll / qty : 0;
        $row.find('.road_toll_perunit').val(perUnit.toFixed(2)); // store with decimals if needed
    }

    function updateRoadRowTotal($row) {
        let price = parseFloat($row.find('.road_price').val()) || 0;
        let parking = parseFloat($row.find('.road_parking').val()) || 0;
        let qty = parseFloat($row.find('.road_qty').val()) || 1;
        let total = (price + parking) * qty;
        $row.find('.road_total').val(total.toFixed(0));
        updateFinalTransport();
        updateFinalToll();
        return total;
    }

    function updateDaywiseRoadData() {
        let allDaysData = [];
        $('.daywise-road-data').each(function() {
            try {
                let value = $(this).val();
                if (value) {
                    let dayData = JSON.parse(value);
                    allDaysData.push(dayData);
                }
            } catch(e) {
                console.error('Error parsing road data:', e);
            }
        });
        $('#daywiseRoadData').val(JSON.stringify(allDaysData));
        updateFinalTransport();
        updateFinalToll();
        return allDaysData;
    }

    function updateDayRoadData($inputElement) {
        let $row = $inputElement.closest('.road-transfer-row');
        let day = $row.data('day');
        let transportId = $row.data('transport-id');
        let vehicleName = $row.find('.col-md-3').eq(1).text().trim();
        let price = parseFloat($row.find('.road_price').val()) || 0;
        let perUnitToll = parseFloat($row.find('.road_toll_perunit').val()) || 0; // from hidden
        let parking = parseFloat($row.find('.road_parking').val()) || 0;
        let qty = parseFloat($row.find('.road_qty').val()) || 1;
        let total = (price + parking) * qty;

        $row.find('.road_total').val(total.toFixed(0));

        let $dayField = $('#daywiseRoadData_' + day);
        if ($dayField.length) {
            try {
                let dayData = JSON.parse($dayField.val());
                dayData.day = parseInt(day);
                if (!dayData.vehicles) dayData.vehicles = [];

                let found = false;
                for (let i = 0; i < dayData.vehicles.length; i++) {
                    if (dayData.vehicles[i].transport_id == transportId) {
                        dayData.vehicles[i].price = price;
                        dayData.vehicles[i].toll = perUnitToll;      // store per-unit
                        dayData.vehicles[i].parking = parking;
                        dayData.vehicles[i].total = total;
                        dayData.vehicles[i].qty = qty;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    dayData.vehicles.push({
                        transport_id: transportId,
                        vehicle_name: vehicleName,
                        price: price,
                        toll: perUnitToll,
                        parking: parking,
                        qty: qty,
                        total: total
                    });
                }
                $dayField.val(JSON.stringify(dayData));
            } catch(e) {
                console.error('Error updating day data:', e);
            }
        } else {
            let newData = {
                day: parseInt(day),
                vehicles: [{
                    transport_id: transportId,
                    vehicle_name: vehicleName,
                    price: price,
                    toll: perUnitToll,
                    parking: parking,
                    qty: qty,
                    total: total
                }]
            };
            $('<input>', {
                type: 'hidden',
                id: 'daywiseRoadData_' + day,
                class: 'daywise-road-data',
                'data-day': day,
                value: JSON.stringify(newData)
            }).appendTo('form:first');
        }
        updateDaywiseRoadData();
        updateFinalTransport();
        updateFinalToll();
        return total;
    }

    function initializeRoadData() {
        // No need to multiply on load – PHP already set visible toll to total.
        // Just ensure the hidden per-unit field is present.
        $('.road-transfer-row').each(function() {
            let $row = $(this);
            let day = $row.data('day');
            if (day !== undefined) {
                // Call once to populate the day's JSON (uses hidden per-unit)
                updateDayRoadData($row.find('.road_price'));
            }
        });
        updateDaywiseRoadData();
        getTotalRoadAmount();
    }

    // Event handlers
    $(document).on('keyup change', '.road_price, .road_parking, .road_qty:not([readonly])', function () {
        let $row = $(this).closest('.road-transfer-row');
        if ($(this).hasClass('road_qty')) {
            updateTollDisplay($row);
        }
        updateRoadRowTotal($row);
        updateDayRoadData($(this));
        getTotalRoadAmount();
        updateAllTransportationData();
    });

    $(document).on('keyup change', '.road_toll', function () {
        let $row = $(this).closest('.road-transfer-row');
        updatePerUnitFromToll($row);
        updateRoadRowTotal($row);
        updateDayRoadData($(this));
        getTotalRoadAmount();
        updateFinalToll();
        updateAllTransportationData();
    });

    function getAdultChildTotal(){
        $adult = $('#totalTrainPrice').val();
        $child = $('#totalChildTrainPrice').val();
        $('#train_adult_price').val($adult);
        $('#train_child_price').val($child);
    }

    function getTotalChildTrainAmount() {
        let total = 0;
        $('.train-row[data-passenger-type="child"] .train-child-total').each(function () {
            let val = parseFloat($(this).val()) || 0;
            total += val;
        });
        $('#totalChildTrainPrice').val(total.toFixed(0));
        getAdultChildTotal();
        return total;
    }

    function getTotalTrainAmount() {
        let total = 0;
        $('.train-total').each(function () {
            let val = parseFloat($(this).val()) || 0;
            total += val;
        });

        $('#totalTrainPrice').val(total.toFixed(0));
        getAdultChildTotal();
        return total;
    }

    function updateTrainRowTotal($row) {
        let price = parseFloat($row.find('.train-price').val()) || 0;
        let qty = parseFloat($row.find('.train-qty').val()) || 1;
        let total = price * qty;
        
        $row.find('.train-total').val(total.toFixed(0));
        getAdultChildTotal();
        return total;
    }

    function updateTrainChildRowTotal($row) {
        let price = parseFloat($row.find('.train-child-price').val()) || 0;
        let qty = parseFloat($row.find('.train-child-qty').val()) || 1;
        let total = price * qty;
        
        $row.find('.train-child-total').val(total.toFixed(0));
        getAdultChildTotal();
        return total;
    }

    // function updateDaywiseTrainData() {
    //     let allDaysData = [];
        
    //     $('.daywise-train-data').each(function(index) {
    //         try {
    //             let value = $(this).val();
    //             if (value && value !== '') {
    //                 let dayData = JSON.parse(value);
    //                 allDaysData.push(dayData);
    //             }
    //         } catch(e) {
    //             console.error('Error parsing train data for day:', $(this).data('day'), e);
    //         }
    //     });
        
    //     // Update the master hidden field with JSON string
    //     let jsonString = JSON.stringify(allDaysData);
    //     $('#daywiseTrainData').val(jsonString);
    //     return allDaysData;
    // }
    
    function updateDaywiseTrainData() {
        let allDaysData = [];
        
        $('.daywise-train-data').each(function(index) {
            try {
                let value = $(this).val();
                if (value && value !== '') {
                    let dayData = JSON.parse(value);
                    allDaysData.push(dayData);
                }
            } catch(e) {
                console.error('Error parsing train data for day:', $(this).data('day'), e);
            }
        });
        
        // Update the master hidden field with JSON string
        let jsonString = JSON.stringify(allDaysData);
        $('#daywiseTrainData').val(jsonString);
        return allDaysData;
    }

    function updateDayTrainData($input) {
        let $rowElement = $input.closest('.train-row');
        let day = $rowElement.data('day');
        if (day === undefined || day === null || day === '') {
            console.warn('Skipping train row without day:', $rowElement);
            return 0;
        }

        let trainId = $rowElement.data('train-id');
        let ticketType = $rowElement.data('train-type');
        let passengerType = $rowElement.data('passenger-type') || 'adult';
        let trainName = $rowElement.data('train-name') || '';
        let ticketTypeLabel = $rowElement.data('label') || '';

        // Get price and quantity based on passenger type
        let price, qty;
        if (passengerType === 'child') {
            price = parseFloat($rowElement.find('.train-child-price').val()) || 0;
            qty = parseFloat($rowElement.find('.train-child-qty').val()) || 1;
        } else {
            price = parseFloat($rowElement.find('.train-price').val()) || 0;
            qty = parseFloat($rowElement.find('.train-qty').val()) || 1;
        }
        let total = price * qty;

        // Update the correct total field
        if (passengerType === 'child') {
            $rowElement.find('.train-child-total').val(total.toFixed(0));
        } else {
            $rowElement.find('.train-total').val(total.toFixed(0));
        }

        // Update day's hidden JSON
        let $dayHiddenField = $('#daywiseTrainData_' + day);
        if ($dayHiddenField.length) {
            try {
                let currentValue = $dayHiddenField.val();
                let dayData = currentValue ? JSON.parse(currentValue) : { 
                    day: parseInt(day), 
                    type: 'train',
                    trains: [] 
                };
                dayData.day = parseInt(day);
                dayData.type = 'train';
                if (!dayData.trains) dayData.trains = [];

                // --- FIX: match using ticket_type_label as well ---
                let trainFound = false;
                for (let i = 0; i < dayData.trains.length; i++) {
                    if (dayData.trains[i].train_id == trainId && 
                        dayData.trains[i].ticket_type == ticketType &&
                        dayData.trains[i].passenger_type == passengerType &&
                        dayData.trains[i].ticket_type_label == ticketTypeLabel) {
                        // Update existing
                        dayData.trains[i].price = price;
                        dayData.trains[i].qty = qty;
                        dayData.trains[i].total = total;
                        trainFound = true;
                        break;
                    }
                }

                // Add new if not found
                if (!trainFound) {
                    dayData.trains.push({
                        train_id: trainId,
                        train_name: trainName,
                        ticket_type: ticketType,
                        ticket_type_label: ticketTypeLabel,
                        passenger_type: passengerType,
                        price: price,
                        qty: qty,
                        total: total
                    });
                }

                $dayHiddenField.val(JSON.stringify(dayData));
            } catch(e) {
                console.error('Error updating train data for day:', day, e);
            }
        } else {
            // Create hidden field if missing
            let newDayData = {
                day: parseInt(day),
                type: 'train',
                trains: [{
                    train_id: trainId,
                    train_name: trainName,
                    ticket_type: ticketType,
                    ticket_type_label: ticketTypeLabel,
                    passenger_type: passengerType,
                    price: price,
                    qty: qty,
                    total: total
                }]
            };
            $('<input>', {
                type: 'hidden',
                id: 'daywiseTrainData_' + day,
                class: 'daywise-train-data',
                'data-day': day,
                value: JSON.stringify(newDayData)
            }).appendTo('form:first');
        }

        // Update master JSON and totals
        updateDaywiseTrainData();
        getTotalTrainAmount();
        if (passengerType === 'child') {
            getTotalChildTrainAmount();
        }
        getAdultChildTotal();
        return total;
    }

    // Bind change events on price inputs
    $(document).on('change', '.train-price, .train-child-price', function() {
        updateDayTrainData($(this));
    });

    // function updateDayTrainData($input) 
    // {
    //     let $rowElement = $input.closest('.train-row');
    //     let day = $rowElement.data('day');
    //     // Validate day – if missing, abort
    //     if (day === undefined || day === null || day === '') {
    //         console.warn('Skipping train row without day:', $rowElement);
    //         return 0;
    //     }
    //     let trainId = $rowElement.data('train-id');
    //     let ticketType = $rowElement.data('train-type');
    //     let passengerType = $rowElement.data('passenger-type') || 'adult';

    //     // Extract details using correct fields for passenger type
    //     let trainName = $rowElement.find('.col-md-3').first().clone().children().remove().end().text().trim();
    //     let ticketTypeLabel = $rowElement.find('small').text().trim();

    //     let price, qty;
    //     if (passengerType === 'child') {
    //         price = parseFloat($rowElement.find('.train-child-price').val()) || 0;
    //         qty = parseFloat($rowElement.find('.train-child-qty').val()) || 1;
    //     } else {
    //         price = parseFloat($rowElement.find('.train-price').val()) || 0;
    //         qty = parseFloat($rowElement.find('.train-qty').val()) || 1;
    //     }
    //     let total = price * qty;

    //     // Update the correct total field
    //     if (passengerType === 'child') {
    //         $rowElement.find('.train-child-total').val(total.toFixed(0));
    //     } else {
    //         $rowElement.find('.train-total').val(total.toFixed(0));
    //     }
        
    //     // Update day's hidden JSON
    //     let $dayHiddenField = $('#daywiseTrainData_' + day);
        
    //     if ($dayHiddenField.length) {
    //         try {
    //             let currentValue = $dayHiddenField.val();
    //             let dayData = currentValue ? JSON.parse(currentValue) : { 
    //                 day: parseInt(day), 
    //                 type: 'train',
    //                 trains: [] 
    //             };
                
    //             dayData.day = parseInt(day);
    //             dayData.type = 'train';
    //             if (!dayData.trains) dayData.trains = [];
                
    //             // Find matching entry (train_id + ticket_type + passenger_type)
    //             let trainFound = false;
    //             for (let i = 0; i < dayData.trains.length; i++) {
    //                 if (dayData.trains[i].train_id == trainId && 
    //                     dayData.trains[i].ticket_type == ticketType &&
    //                     dayData.trains[i].passenger_type == passengerType) {
    //                     // Update existing
    //                     dayData.trains[i].price = price;
    //                     dayData.trains[i].total = total;
    //                     dayData.trains[i].qty = qty;
    //                     trainFound = true;
    //                     break;
    //                 }
    //             }
                
    //             // Add new if not found
    //             if (!trainFound) {
    //                 dayData.trains.push({
    //                     train_id: trainId,
    //                     train_name: trainName,
    //                     ticket_type: ticketType,
    //                     ticket_type_label: ticketTypeLabel,
    //                     passenger_type: passengerType,
    //                     price: price,
    //                     qty: qty,
    //                     total: total
    //                 });
    //             }
                
    //             $dayHiddenField.val(JSON.stringify(dayData));
                
    //         } catch(e) {
    //             console.error('Error updating train data for day:', day, e);
    //         }
    //     } else {
    //         // Create hidden field if missing
    //         let newDayData = {
    //             day: parseInt(day),
    //             type: 'train',
    //             trains: [{
    //                 train_id: trainId,
    //                 train_name: trainName,
    //                 ticket_type: ticketType,
    //                 ticket_type_label: ticketTypeLabel,
    //                 passenger_type: passengerType,
    //                 price: price,
    //                 qty: qty,
    //                 total: total
    //             }]
    //         };
    //         $('<input>', {
    //             type: 'hidden',
    //             id: 'daywiseTrainData_' + day,
    //             class: 'daywise-train-data',
    //             'data-day': day,
    //             value: JSON.stringify(newDayData)
    //         }).appendTo('form:first');
    //     }
        
    //     // Update master JSON and totals
    //     updateDaywiseTrainData();
    //     getTotalTrainAmount();
    //     if (passengerType === 'child') {
    //         getTotalChildTrainAmount();
    //     }
    //     getAdultChildTotal();
    //     return total;
    // }

    function initializeTrainData() {
        // Remove any existing daywise fields with invalid day
        $('.daywise-train-data').each(function() {
            let day = $(this).data('day');
            if (day === undefined || day === null || isNaN(parseInt(day))) {
                $(this).remove();
            }
        });

        $('.train-row').each(function() {
            let $row = $(this);
            let day = $row.data('day');
            if (day !== undefined) {
                // Find the appropriate price field
                let $priceField = $row.hasClass('child') ? 
                    $row.find('.train-child-price') : 
                    $row.find('.train-price');
                updateDayTrainData($priceField);
            }
        });
        updateDaywiseTrainData();
        getTotalTrainAmount();
        getTotalChildTrainAmount();
    }

    function updateAllTransportationData() {
        let allRoadData = updateDaywiseRoadData();
        let allTrainData = updateDaywiseTrainData();
        
        let allTransportData = {
            road: allRoadData,
            train: allTrainData
        };
        
        // Create combined master field
        $('#daywiseTransportData').val(JSON.stringify(allTransportData));
        
        return allTransportData;
    }

    function resetTransportationData() {
        // Clear existing data
        $('.daywise-road-data, .daywise-train-data').remove();
        
        // Reinitialize
        initializeRoadData();
        initializeTrainData();
        updateAllTransportationData();
    }

    function exportTransportationData() {
        return {
            road: JSON.parse($('#daywiseRoadData').val() || '[]'),
            train: JSON.parse($('#daywiseTrainData').val() || '[]'),
            totals: {
                road: getTotalRoadAmount(),
                train: getTotalTrainAmount(),
                combined: getTotalRoadAmount() + getTotalTrainAmount()
            }
        };
    }

    function loadTransportationData(data) {
        if (data.road) {
            $('#daywiseRoadData').val(JSON.stringify(data.road));
        }
        if (data.train) {
            $('#daywiseTrainData').val(JSON.stringify(data.train));
        }
        // Trigger recalculation
        initializeRoadData();
        initializeTrainData();
    }

    $(document).ready(function () {
        console.log('Document ready - Initializing transportation data...');
        
        // Initialize totals
        getTotalTrainAmount();
        getTotalRoadAmount();

        // Initialize data with a small delay to ensure DOM is fully loaded
        setTimeout(function() {
            initializeRoadData();
            initializeTrainData();
            updateAllTransportationData();
            console.log('Transportation data initialized successfully');
        }, 100);

        // Set up mutation observer to catch dynamically added rows
        const observer = new MutationObserver(function(mutations) {
            let shouldUpdate = false;
            
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    $(mutation.addedNodes).each(function() {
                        if ($(this).hasClass && ($(this).hasClass('road-transfer-row') || $(this).hasClass('train-row'))) {
                            shouldUpdate = true;
                        }
                    });
                }
            });
            
            if (shouldUpdate) {
                setTimeout(function() {
                    initializeRoadData();
                    initializeTrainData();
                    updateAllTransportationData();
                }, 50);
            }
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    });

    $(document).on('keyup change', '.train-price', function () 
    {
        let $row = $(this);
        updateTrainRowTotal($row.closest('.train-row')); 
        updateDayTrainData($row);
        updateAllTransportationData();
    });

    $(document).on('keyup change', '.train-qty:not([readonly])', function () {
        let $row = $(this).closest('.train-row');
        
        updateTrainRowTotal($row);
        updateDayTrainData($row.find('.train-price'));
        getTotalTrainAmount();
        updateAllTransportationData();
    });

    $(document).on('keyup change', '.train-child-price', function () {
        let $row = $(this).closest('.train-row');
        updateTrainChildRowTotal($row);
        updateDayTrainData($(this));
        updateAllTransportationData();
    });

    $(document).on('keyup change', '.train-child-qty:not([readonly])', function () {
        let $row = $(this).closest('.train-row');
        updateTrainChildRowTotal($row);
        updateDayTrainData($row.find('.train-child-price'));
        updateAllTransportationData();
    });

    $(document).on('submit', 'form', function() {
        // Final update before submission
        updateAllTransportationData();
        
        // Log data for debugging
        console.log('Form submission - Transportation Data:', exportTransportationData());
        
        return true;
    });

    function clearTransportationData() {
        $('.daywise-road-data, .daywise-train-data').remove();
        $('#daywiseRoadData, #daywiseTrainData, #daywiseTransportData').val('');
        console.log('All transportation data cleared');
    }
    
    $(document).ready(function() {
        $("#itinerary_values").select2({
            placeholder: "Select.."
        });

        $("#itinerary_values").on("change", function() {
            var opts = $(this).val().split("|");
            var html = '';
            const v = ["sitescene", "night-life", "activity", "transfers", "miscellaneous"];
            if (v.indexOf($("#itinerary_type").val()) !== -1) {
                var labels = ['Name', 'Departing Time', 'Entry Ticket','Days Of Operation'];
                var class_name;
                $.each(opts, function(i, val) {
                    class_name = '';
                    if(labels[i] == 'Days Of Operation'){
                        class_name = 'text-capitalize';
                        if(val == ""){ val = 'monday,tuesday,wednesday,thursday,friday,saturday,sunday'; }
                        $("#hdn-operational-days").val(val);
                    }
                    html += '<label class="bold" style="line-height:0 !important;">' + labels[i] +
                        ': </label> <span class="suggesstions" style="cursor:pointer; margin-right:5px;border:1px solid #daf8ff;padding:2px;" title="Click to add">' +
                        val + '</span><br>';
                    CKEDITOR.instances["title"].setData('<strong>' + opts[0] +
                        '</strong>');
                });
                $("#frm_time").val(opts[2]).parent("div").addClass("is-focused");
            } else if ($("#itinerary_type").val() === "restaurants") {
                var labels = ['Name', 'Cuisine', 'Description'];
                $.each(opts, function(i, val) {
                    html += '<label class="bold">' + labels[i] +
                        ': </label> <span class="suggesstions" style="cursor:pointer; margin-right:5px;border:1px solid #daf8ff;padding:2px;" title="Click to add">' +
                        val + '</span><br>';
                    CKEDITOR.instances["title"].setData('<strong>' + opts[0] +
                        '</strong>');
                });
            }
            var id = $(this).find(':selected').attr("data-id");
            var type = $(this).find(':selected').attr("data-type");
            /*$.ajax({
                url: "<?php //echo site_url('get-itinerary-master-remarks'); ?>",
                type: "post",
                data: {
                    'id': id,
                    'type': type
                },
                dataType: 'JSON',
                //contentType : false,
                //processData: false,
                success: function(data) {
                    if (data.response === "s") {
                        html += '<label class="bold">Remarks:</label><br><ol>';
                        $.each(data.details, function(i, val) {
                            html +=
                                '<li class="add-remarks" style="cursor:pointer; margin-right:5px;border:1px solid #daf8ff;padding:2px;" title="Click to remarks">' +
                                val["remarks"] + '</li>';
                        });
                        html += '</ol>';
                    } else if (data.response === "e") {

                    }
                },
                complete: function() {
                    $("#chk_suggestions").fadeIn().html(html);
                }
            });*/
            $("#chk_suggestions").fadeIn().html(html);
        });

        $("#itinerary_type").on("change", function() {
            var d = $(this).val();
            $("#chk_suggestions").html("").fadeOut();
            $.ajax({
                url: "<?php echo site_url('get-itinerary-suggesstions'); ?>",
                type: "post",
                data: {
                    "type": d,
                    "location": "<?php echo $details->enquiry_abbr; ?>"
                },
                dataType: 'JSON',
                //contentType : false,
                //processData: false,
                success: function(data) {
                    $("#msg").html("").html(data.msg);
                    $("#itinerary_values").empty().append(
                        '<option value=""></option>');
                    if (data.response === "s") {
                        const v = ["sitescene", "night-life", "activity",
                            "transfers", "miscellaneous"
                        ];
                        if (v.indexOf($("#itinerary_type").val()) !== -1) {
                            $.each(data.details, function(i, val) {
                                $("#itinerary_values").append(
                                    '<option data-type="sites" data-id="' + val.id + '" value="' + val.site_name + '|' + val
                                    .departing_time_from_hotel +
                                    '|' + val.entry_ticket + '|' +val.days_of_operation + '">' +
                                    val.site_name + '</option>');
                            });
                        } else if ($("#itinerary_type").val() ===
                            "restaurants") {
                            $.each(data.details, function(i, val) {
                                $("#itinerary_values").append(
                                    '<option data-type="restaurants" data-id="' +
                                    val.id + '" value="' + val
                                    .name + '|' + val.cuisine +
                                    '|' + val.description + '">' +
                                    val.name + '</option>');
                            });
                        }
                    } else if (data.response === "e") {

                    }
                }
            });
        });

        $("#frm1").on('click', '.suggesstions', function() {
            CKEDITOR.instances["description"].insertHtml($(this).html());
        });

        $("#frm1").on('click', '.add-remarks', function() {
            CKEDITOR.instances["itinerary_remarks"].insertHtml($(this).html());
        });

        function stripHtmlTags(input) {
            var div = document.createElement('div');
            div.innerHTML = input;
            return div.textContent || div.innerText || "";
        }

        // Remove special characters and extra spaces
        function cleanText(input) {
            var decodedText = decodeURIComponent(input);

            // Strip HTML tags, but keep special characters
            var plainText = decodedText.replace(/<\/?[^>]+(>|$)/g, "").trim();

            return plainText;
        }

        $("#btn-add").on("click", function() {
            //var txt = CKEDITOR.instances["description"].getData();
            var title = CKEDITOR.instances["title"].getData();
            var remarks = CKEDITOR.instances["itinerary_remarks"].getData();
            var sites_id = $("#itinerary_values").find(':selected').attr("data-id");
            if(!sites_id){
                $("#msg-show").html('<div class="alert alert-danger">Itinerary Title Not Selected!</div>');                                
                return false;
            }
            if ($("#frm_date").val() === "" || $("#frm_time").val() ===
                "" /*|| txt === ""*/ ) {
                $("#msg-show").html(
                    '<div class="alert alert-danger">Date, Time Are Mandatory!</div>');
                //$("html, body").animate({ scrollTop: 0 }, 3000);
                return false;
            } 
            const frm_date = new Date($("#frm_date").val());
            const day_Name = new Date(frm_date).toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
            var operational_days = ($("#hdn-operational-days").val()!="")?$("#hdn-operational-days").val().split(","):['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            if($.inArray(day_Name, operational_days) === -1){
                alert("Not operational on "+day_Name);
                return false;
            }
            
            const formattedDate = frm_date.toLocaleString("en-GB", {
                day: "numeric",
                month: "short",
                year: "numeric"
            });
            var num_class = $('li.itinerary_li').length;

            //txt = txt.replace(/(<p>|<\/p>)/g, "");
            title = title.replace(/(<p>|<\/p>)/g, "");
            remarks = remarks.replace(/(<p>|<\/p>)/g, "");
            if (num_class === 0) {
                html =
                    '<li class="itinerary_li"><span class="label label-primary itinerary_date" style="padding:5px;">' +
                    formattedDate + '</span><br>';
                html += '<input type="hidden" value="' + $("#frm_date").val() +
                    '" name="itinerary_date[]"></li>';
                $(".timeline").append(html);
            } else if ($("input[name='itinerary_date[]']").eq(num_class - 1).val() !== $(
                    "#frm_date").val()) {
                html =
                    '<li class="itinerary_li"><span class="label label-primary itinerary_date" style="padding:5px;">' +
                    formattedDate + '</span><br>';
                html += '<input type="hidden" value="' + $("#frm_date").val() +
                    '" name="itinerary_date[]"></li>';
                $(".timeline").append(html);
            }
            var idx = $('#frm-timeline li.itinerary_li').last().index() - 1;
            html_li = '<div style="margin:7px 0 0;">';
            html_li +=
                '<i title="Remove" class="fa fa-window-close edit-remove" style="color:red;cursor: pointer;float: right;margin-top: 5px;position:relative;"></i>';
            html_li += '<label class="lbl-bold">' + $("#frm_time").val() +
                'Hrs</label> <span style="display:inline-flex; width:59%; flex-flow: wrap ;border-right:1px solid #f3f0ed;padding:3px;">' +
                title + '</span>';
            html_li +=
                '<span style="display:inline-flex; width:25%padding:6px;">' +
                remarks + '</span>';
            html_li += '<input type="hidden" name="itinerary_title_' + idx + '[]" value="' +
                encodeURI(title) + '" >';
            html_li += '<input type="hidden" name="itinerary_title_search_' + idx + '[]" value="' +
                cleanText(title) + '" >';
            html_li += '<input type="hidden" name="itinerary_sites_id_' + idx + '[]" value="' +
                sites_id + '" >';
            html_li += '<input type="hidden" name="itinerary_text_' + idx + '[]" value="' +
                encodeURI(txt) + '" >';
            html_li += '<input type="hidden" name="itinerary_remarks_' + idx +
                '[]" value="' + encodeURI(remarks) + '">';
            html_li += '<input type="hidden" name="itinerary_time_' + idx + '[]" value="' +
                $("#frm_time").val() + '"></div>';

            $('#frm-timeline li.itinerary_li').eq(idx).append(html_li);
            CKEDITOR.instances["description"].setData('');
            CKEDITOR.instances["title"].setData('');
            $("#itinerary_remarks").val('');
            //$("html, body").animate({ scrollTop: 0 }, 3000);
            $("#frm_time").val('');
            $("#msg-show").html(
                '<div class="alert alert-success">Added Successfully</div>');
        });

        $("#frm-timeline").on("click", '.edit-remove', function(e) {
            if (!confirm('Are You Sure?')) {
                return false;
            }
            e.preventDefault();
            $(this).parent().remove();
        });

        $("#itinerary_template").on("change", function() {
            var id = $(this).val();
            window.location.href =
                "<?php echo base_url('create-itinerary?id=' . $this->input->get('id') . '&temp_id='); ?>" +
                btoa(id);
        });

        $("#frm-timeline").on("click", '.edit', function(e) {
            $("#btn-edit").show();
            $("#btn-add").hide();
            $("#btn-add-update").hide();
            var id = $(this).attr("id");
            var idx = $(this).index('.edit');
            $("#frm_time").val($(".lbl-edit").eq(idx).html()).parent("div").addClass(
                "is-focused");
            CKEDITOR.instances["title"].setData($(".txt-edit").eq(idx).html());
            $("#itinerary_remarks").val($(".rm-edit").eq(idx).html()).parent("div")
                .addClass("is-focused");
            $("#btn-add").hide();
            $("#btn-edit").show().attr("u_id", btoa(id)).attr("val-idx", idx);
            $('.rdo').prop('checked', false);
            $("#msg, #msg-show").html('');
        });

        $("#btn-edit").on("click", function() {
            const frm_date = new Date($("#frm_date").val());
            const day_Name = new Date(frm_date).toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
            var operational_days = ($("#hdn-operational-days").val()!="")?$("#hdn-operational-days").val().split(","):['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            if($.inArray(day_Name, operational_days) === -1){
                alert("Not operational on "+day_Name);
                return false;
            }
            var idx = $(this).attr("val-idx");
            var txt = CKEDITOR.instances["description"].getData();
            var title = CKEDITOR.instances["title"].getData();
            txt = txt.replace(/(<p>|<\/p>)/g, "");
            title = txt.replace(/(<p>|<\/p>)/g, "");
            $(".lbl-edit").eq(idx).html($("#frm_time").val());
            $(".txt-edit").eq(idx).html(txt);
            $(".rm-edit").eq(idx).html($("#itinerary_remarks").val());
            $("input[name='itinerary_title_" + idx + "[]']").val(encodeURI(title));
            $("input[name='itinerary_title_search_" + idx + "[]']").val(cleanText(title));
            $("input[name='itinerary_text_" + idx + "[]']").val(encodeURI(txt));
            $("input[name='itinerary_remarks_" + idx + "[]']").val($("#itinerary_remarks")
                .val());
            $("input[name='itinerary_time_" + idx + "[]']").val($("#frm_time").val());
            CKEDITOR.instances["description"].setData('');
            $("#itinerary_remarks").val('');
            //$("html, body").animate({ scrollTop: 0 }, 3000);
            $("#frm_time").val('');
            $("#msg-show").html(
                '<div class="alert alert-success">Added Successfully</div>');
        });

        $(".rdo").on("click", function() {
            $("#btn-edit").hide();
            $("#btn-add").hide();
            $("#btn-add-update").hide();
            $("#msg, #msg-show").html('');
            if (parseInt($(".rdo").length) === (parseInt($(this).index(".rdo")) + 1)) {
                $("#btn-add").show();
            } else {
                $("#frm_date").val($("input[name='itinerary_date[]']").eq($(this).index(
                    ".rdo")).val()).parent().addClass("is-focused");
                $("#btn-add-update").show();
                $(".dt-date").trigger("change");
            }
        });
        
            var transport_prices='';
        $("#btn-add-update").on("click", function() {
            var idx = $("input:radio.rdo:checked").index(".rdo"); 
            var title = CKEDITOR.instances["title"].getData();
            var sites_id = $("#itinerary_values").find(':selected').attr("data-id");
            if(!sites_id){
                $("#msg-show").html('<div class="alert alert-danger">Itinerary Title Not Selected!</div>');                                
                return false;
            }
            if ($("#frm_time").val() === "" /*|| txt === ""*/ ) {
                $("#msg-show").html(
                    '<div class="alert alert-danger">Date, Time Are Mandatory!</div>');
                return false;
            }
            const day_Name = new Date($("#frm_date").val()).toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
            var operational_days = ($("#hdn-operational-days").val()!="")?$("#hdn-operational-days").val().split(","):['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            if($.inArray(day_Name, operational_days) === -1){
                alert("Not operational on "+day_Name);
                return false;
            }
                var transport_prices = '';
                $.ajax({
                url: "<?php echo site_url('admin/quotation/transport_prices'); ?>",
                type: "post",
                    data: {"site_id":sites_id,"transports_id":"<?php echo ($this->input->get('chk_vehicle')<>'')?implode(',',$this->input->get('chk_vehicle')):''; ?>",
                        "checkin_date":"<?=$details->check_in_date ?>","checkout_date":"<?=$details->check_out_date ?>"},
                                    dataType: 'JSON',
                    async: false,
                success: function(data) {									
                $("#msg-show").html("").html(data.msg);
                var q = "<?=implode(",",($this->input->get('vehicle_quantity[]')<>'')?$this->input->get('vehicle_quantity[]'):[]); ?>";
                var qnty = q.split(",");
                var v = "<?=implode(",",($this->input->get('chk_vehicle[]')<>'')?$this->input->get('chk_vehicle[]'):[]); ?>";
                var vehicles = v.split(",");
                if (data.response === "s") {
                var flag_outside = flag_inside = true;
                var ele_name_outside = 'hdn_transportation_outside_'+idx;
                var ele_name_inside = 'hdn_transportation_inside_'+idx;

                $("#frm-timeline .total").each(function(index, element) {
                    if($(this).attr("name") == ele_name_outside) { 
                        flag_outside = false; 
                        return false;
                    }
                });

                $("#frm-timeline .total").each(function(index, element) {
                    if($(this).attr("name") == ele_name_inside){ 
                        flag_inside = false; 
                        return false;
                    }											
                });										

                if(data.details.transportation.length > 0 && flag_outside){
                    transport_prices = '<div class="alert alert-info" style="padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">';
                    transport_prices += '<div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">';
                    transport_prices += '<div class="col-md-5">Vehicle Name</div><div class="col-md-1">Price</div><div class="col-md-1">Toll</div>';
                    transport_prices += '<div class="col-md-2">Parking</div><div class="col-md-1">Qty.</div><div class="col-md-2">Total</div></div>';
                    var transportation_total = 0;
                    $.each(data.details.transportation, function(i, d) {
                            if(vehicles.indexOf(d.id) != -1){
                                    var total = (parseInt(d.price) + parseInt(d.toll_price) + parseInt(d.parking_price))*parseInt(qnty[vehicles.indexOf(d.id)]);
                                    transport_prices += '<div class="row" style="line-height: 15px;margin-top: 2px;">';
                                    transport_prices += '<div class="col-md-5">'+d.vehicle_name+'</div><div class="col-md-1">'+d.price+'</div><div class="col-md-1">'+d.toll_price+'</div>';
                                    transport_prices += '<div class="col-md-2">'+d.parking_price+'</div><div class="col-md-1">'+qnty[vehicles.indexOf(d.id)]+'</div><div class="col-md-2">'+total+'</div></div>';
                                    transportation_total = parseInt(transportation_total) + parseInt(total);
                            }
                    });
                    transport_prices += '<input type="hidden" class="total" name="hdn_transportation_outside_'+idx+'" value="'+transportation_total+'"></div>';
                    //console.log(transport_prices);
                }
                if(data.details.transportation_cost.length > 0 && flag_inside){
                    transport_prices += '<div class="alert alert-info" style="padding:4px;text-transform:capitalize;font-size:12px;text-align:center;">';
                    transport_prices += '<div class="row" style="line-height: 10px;margin-top: 2px;font-weight:600;margin-bottom:6px;">';
                    transport_prices += '<div class="col-md-5">Vehicle Name</div><div class="col-md-2">Full Day Price</div>';
                    transport_prices += '<div class="col-md-1">Qty.</div><div class="col-md-2">Total</div></div>';
                    var transportation_total = 0;
                    $.each(data.details.transportation_cost, function(i, d) {
                            if(vehicles.indexOf(d.id) != -1){
                                    var total = (parseInt(d.price))*parseInt(qnty[vehicles.indexOf(d.id)]);
                                    transport_prices += '<div class="row" style="line-height: 15px;margin-top: 2px;">';
                                    transport_prices += '<div class="col-md-5">'+d.vehicle_name+'</div><div class="col-md-2">'+d.price+'</div>';
                                    transport_prices += '<div class="col-md-1">'+qnty[vehicles.indexOf(d.id)]+'</div><div class="col-md-2">'+total+'</div></div>';
                                    transportation_total = parseInt(transportation_total) + parseInt(total);
                            }
                    });
                    transport_prices += '<input type="hidden" class="total" name="hdn_transportation_inside_'+idx+'" value="'+transportation_total+'"></div>';
                }
                    } else if (data.response === "e") {
                        
                    }
                }
            });
            //console.log(transport_prices);
            title = title.replace(/(<p>|<\/p>)/g, "");
            
            html_li = '<div style="margin:7px 0 0;">';
            html_li +=
                '<i title="Remove" class="fa fa-close edit-remove" style="color:red;cursor: pointer;float: right;margin-top: 5px;position:relative;"></i>';
            html_li += '<label class="lbl-bold lbl-time">' + $("#frm_time").val() +
                '</label><strong>Hrs</strong> <span style="width:60%">' + title +  '</span>';
            html_li += transport_prices;
            html_li += '<input type="hidden" name="itinerary_title_' + idx + '[]" value="' +
                encodeURI(title) + '" >';
            html_li += '<input type="hidden" name="itinerary_title_search_' + idx + '[]" value="' +
                cleanText(title) + '" >';
            html_li += '<input type="hidden" name="itinerary_sites_id_' + idx + '[]" value="' +
                sites_id + '" >';
            html_li += '<input type="hidden" name="itinerary_time_' + idx + '[]" value="' +
                $("#frm_time").val() + '">';
            html_li += '</div>';
            var flag = false;
            
            /*$("#frm-timeline .lbl-time").each(function(index, element) {
                if ($(this).parent().parent().index('.itinerary_li') === idx) {
                    var start = $(this).html().split(":");
                    var end = $("#frm_time").val().split(":");

                    var lbl_time = new Date(0, 0, 0, start[0], start[1], 0);
                    var new_time = new Date(0, 0, 0, end[0], end[1], 0);
                    //console.log(lbl_time.getTime()+"_____"+new_time.getTime());
                    //if(Date.now($(this).html()) > Date.now($("#frm_time").val())){ 
                    if (lbl_time > new_time) {
                        var p_idx = $(this).parent().index("p");
                        $('#frm-timeline p').eq(p_idx).before(html_li);
                        flag = true;
                        return false;
                    }
                }
            });*/
            if (flag === false) {
                $('#frm-timeline li.itinerary_li').eq(idx).append(html_li);
            }
            //CKEDITOR.instances["description"].setData('');
            CKEDITOR.instances["title"].setData('');
            //$("#itinerary_remarks").val('');
            //$("html, body").animate({ scrollTop: 0 }, 3000);
            $("#frm_time").val('');
            $("#msg-show").html(
                '<div class="alert alert-success">Added Successfully</div>');
        });

        $("#frm-timeline").on("change", ".dt-dateformat", function() {
            var idx = $(this).index(".dt-dateformat");
            const selectedDate = new Date($(".dt-dateformat").eq(idx).val());
            //const lastDayDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth() + 1, 0);
            const options = {
                year: 'numeric',
                month: 'short',
                day: '2-digit'
            };
            const formattedDate = selectedDate.toLocaleDateString('en-IN', options);

            if ($(".dt-dateformat").eq(idx).val() != "" && formattedDate !=
                "Invalid Date") {
                $(".dt-dateformat-show").eq(idx).val(formattedDate).parent().addClass(
                    'is-focused');
            } else {
                $(".dt-dateformat-show").eq(idx).val('');
            }
        });
        $("#frm1").on("change", ".dt-date", function() {
            var idx = $(this).index(".dt-date");
            const selectedDate = new Date($(".dt-date").eq(idx).val());
            //const lastDayDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth() + 1, 0);
            const options = {
                year: 'numeric',
                month: 'short',
                day: '2-digit'
            };
            const formattedDate = selectedDate.toLocaleDateString('en-IN', options);

            if ($(".dt-date").eq(idx).val() != "" && formattedDate != "Invalid Date") {
                $(".dt-date-show").eq(idx).val(formattedDate).parent().addClass(
                    'is-focused');
            } else {
                $(".dt-date-show").eq(idx).val('');
            }
        });

    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateInputs = document.querySelectorAll('.dt-dateformat');
        
        dateInputs.forEach((input, index) => {
            const dateValue = input.value;
            if (dateValue) {
                const dayName = new Date(dateValue).toLocaleDateString('en-US', { weekday: 'long' });
                const dayDisplay = document.getElementById(`day-display-${index}`);
                if (dayDisplay) dayDisplay.textContent = dayName;
            }
        });
    });

    function recalcGuideTotals() 
    {
        let allDaysTotal = 0;
        $(".day-total").each(function () {
            let day = $(this).data("day");
            let dayTotal = 0;
            
            $(".guide-qty[data-day='" + day + "']").each(function () {
                let index = $(this).data("index");
                let qty = parseFloat($(this).val()) || 0;

                let cost = 0;
                $(".guide-price[data-day='" + day + "'][data-index='" + index + "']").each(function () {
                    cost += parseFloat($(this).val()) || 0;
                });

                let total = cost * qty;
                $(".guide-total[data-day='" + day + "'][data-index='" + index + "']").val(total);
                dayTotal += total;
            });

            $(this).val(dayTotal);
            allDaysTotal += dayTotal;
        });

        $("#all_days_total").val(allDaysTotal);
        $("#guide_grand_total").val(allDaysTotal);
        $("#hdn_guide_grand_total").val(allDaysTotal);

        let guide_arr = collectGuideData();
        $("#hdn_guide_arr").val(JSON.stringify(guide_arr));
        
        triggerMarginTableLoad();
    }

    $(document).on("input", ".guide-price, .guide-qty", recalcGuideTotals);
    
    function collectGuideData() 
    {
        let guides = [];

        $(".guide-qty").each(function () {
            let day = $(this).data("day");
            let index = $(this).data("index");

            let qty   = parseFloat($(this).val()) || 0;
            let total = parseFloat($(".guide-total[data-day='" + day + "'][data-index='" + index + "']").val()) || 0;

            let costs = [];
            $(".guide-price[data-day='" + day + "'][data-index='" + index + "']").each(function () {
                costs.push(parseFloat($(this).val()) || 0);
            });

            if (costs.length === 0) {
                costs = [0];
            }

            guides.push({
                day: day,
                index: index,
                costs: costs,
                qty: qty,
                total: total
            });
        });

        return guides;
    }

    $(document).on("input", ".guide-price, .guide-qty", recalcGuideTotals);
    // 🔹 also run once on page load (so hidden field is always initialized)
    $(document).ready(function () {
        recalcGuideTotals();
    });

    // function recalcMandatoryTotals() 
    // {
    //     let grandTotal = 0;
    //     $(".mandatory-row").each(function () {
    //         let index = $(this).data("index");

    //         let cost = parseFloat($(".mandatory-cost[data-index='"+index+"']").val()) || 0;
    //         let qty  = parseFloat($(".mandatory-qty[data-index='"+index+"']").val()) || 0;

    //         let total = cost * qty;
    //         $(".mandatory-total[data-index='"+index+"']").val(total);

    //         grandTotal += total;
    //     });

    //     $("#mandatory_grand_total").val(grandTotal);
    //     $("#hdn_mandatory_grand_total").val(grandTotal);
        
    //     triggerMarginTableLoad();
    // }

    // $(document).on("input", ".mandatory-cost, .mandatory-qty", recalcMandatoryTotals);
    
    // 17 March 2026
    function recalcMandatoryTotals() {
        let grandTotal = 0;
        $(".mandatory-row").each(function () {
            let $row = $(this);
            let cost = parseFloat($row.find(".mandatory-cost").val()) || 0;
            let qty  = parseFloat($row.find(".mandatory-qty").val()) || 0;
            let total = cost * qty;
            $row.find(".mandatory-total").val(total);
            grandTotal += total;
        });
        $("#mandatory_grand_total").val(grandTotal);
        $("#hdn_mandatory_grand_total").val(grandTotal);
        triggerMarginTableLoad();
    }

    function recalcChildMandatoryTotals() {
        let childGrandTotal = 0;
        // Use the same row class, but only process rows that contain child inputs
        $(".mandatory-row").each(function () {
            let $row = $(this);
            let $costInput = $row.find(".child-mandatory-cost");
            if ($costInput.length) {                 // this is a child row
                let cost = parseFloat($costInput.val()) || 0;
                let qty  = parseFloat($row.find(".child-mandatory-qty").val()) || 0;
                let total = cost * qty;
                $row.find(".child-mandatory-total").val(total);
                childGrandTotal += total;
            }
        });
        $("#child_mandatory_grand_total").val(childGrandTotal);
        $("input[name='child_mandatory_grand_total']").val(childGrandTotal);
        triggerMarginTableLoad();
    }

    $(document).on("input", ".mandatory-cost, .mandatory-qty", recalcMandatoryTotals);
    $(document).on("input", ".child-mandatory-cost, .child-mandatory-qty", recalcChildMandatoryTotals);
    
    
    function updateFinalTransport() {
        let airport       = parseFloat($("#all_days_airport_total").val())      || 0;
        let luggage       = parseFloat($("#all_day_luggage_total").val())       || 0;
        let travel        = parseFloat($("#day_travel_total").val())            || 0;
        let outside       = parseFloat($("#all_days_outside_transport").val())  || 0;
        let fullDay       = parseFloat($("#all_days_full_day_total").val())     || 0;
        let updown        = parseFloat($("#updown_total").val())                || 0;
        
        let totalRoadPrice       = parseFloat($("#totalRoadPrice").val()) || 0;
        let totalTrainTansportPrice   = parseFloat($("#totalTrainTansportPrice").val()) || 0;

        // let total = airport + luggage + travel + outside + fullDay + updown;
        // $("#final_transport_without_toll").val(total);
        let overnightToll = parseFloat($("#overnight_toll_price").val()) || 0;
        let outsideToll   = parseFloat($("#outside_toll_price").val())   || 0;
        let hotelToll     = parseFloat($("#outside_hotel_toll").val())   || 0;
        let roadTollTotal = 0;
        $(".road_toll").each(function () {
            let val = parseFloat($(this).val()) || 0;
            roadTollTotal += val;
        });

        let total = airport + luggage + travel + outside + fullDay + updown + totalTrainTansportPrice + totalRoadPrice;
        let saved_total_transport_without_tol     = parseFloat($("#saved_total_transport_without_tol").val())   || 0;
        // Subtract tolls to match PHP logic
        let withoutToll = total + (overnightToll + outsideToll + hotelToll + roadTollTotal);

        $("#final_transport_without_toll").val(total);
        $("#final_transport").val(withoutToll);

    }
    function updateFinalToll() {
        let overnightToll = parseFloat($("#overnight_toll_price").val()) || 0;
        let outsideToll   = parseFloat($("#outside_toll_price").val())   || 0;
        let hotelToll     = parseFloat($("#outside_hotel_toll").val())   || 0;
        let roadTollTotal = 0;
        $(".road_toll").each(function () {
            let val = parseFloat($(this).val()) || 0;
            roadTollTotal += val;
        });

        let finalToll = overnightToll + outsideToll + hotelToll + roadTollTotal;

        $("#final_toll_price").val(finalToll);
    }
    
    function updateAirportData() 
    {
        let allRowsData = [];

        // Loop through all airport sections (pickup + drop)
        $(".airport-section").each(function() {
            $(this).find(".airport-row").each(function() {
                let price = parseFloat($(this).find(".airport-price").val()) || 0;
                let qty   = parseFloat($(this).find(".airport-qty").val()) || 0;
                let total = price * qty;

                $(this).find(".airport-total").val(total);

                allRowsData.push({
                    type: $(this).closest(".airport-section").hasClass("airport-pickup") ? "pickup" : "drop",
                    vehicle_name: $(this).find(".col-md-4").text().trim(),
                    price: price,
                    quantity: qty,
                    total: total
                });
            });
        });

        // Store combined rows in a single input
        $("#airport_pic_drop").val(JSON.stringify(allRowsData));

        // Update each section grand total
        $(".airport-section").each(function() {
            let sectionTotal = 0;
            $(this).find(".airport-row").each(function() {
                sectionTotal += parseFloat($(this).find(".airport-total").val()) || 0;
            });
            $(this).find(".airport-grand").val(sectionTotal);
        });

        // Update overall total for all days
        let allDaysTotal = 0;
        $(".airport-grand").each(function() {
            allDaysTotal += parseFloat($(this).val()) || 0;
        });
        $("#all_days_airport_total").val(allDaysTotal);

        updateFinalTransport();
    }

    // Trigger on input changes
    $(document).on("input", ".airport-section .airport-price, .airport-section .airport-qty", updateAirportData);

    updateAirportData();
    
    
   function updateLuggageData() 
    {
        $(".luggage-section").each(function() {
            let section = $(this);
            let sectionTotal = 0;

            section.find(".luggage-row").each(function () {
                let price = parseFloat($(this).find(".luggage-price").val()) || 0;
                let qty   = parseFloat($(this).find(".luggage-qty").val()) || 0;
                let rowTotal = price * qty;

                $(this).find(".luggage-total").val(rowTotal);
                sectionTotal += rowTotal;
            });

            section.find(".luggage-grand").val(sectionTotal);
        });

        let allDaysLuggageTotal = 0;
        $(".luggage-grand").each(function() {
            allDaysLuggageTotal += parseFloat($(this).val()) || 0;
        });
        $("#all_day_luggage_total").val(allDaysLuggageTotal);

        let luggageRows = [];
        $(".luggage-section .luggage-row").each(function() {
            let vehicleName = $(this).find(".col-md-7").contents().filter(function() {
                return this.nodeType === 3;
            }).text().replace(/\s+/g, ' ').trim();
            let price  = parseFloat($(this).find(".luggage-price").val()) || 0;
            let qty    = parseFloat($(this).find(".luggage-qty").val()) || 0;
            let total  = parseFloat($(this).find(".luggage-total").val()) || 0;

            luggageRows.push({
                vehicle_name: vehicleName,
                price: price,
                quantity: qty,
                total: total
            });
        });
        $("#luggage_vehicle_cost").val(JSON.stringify(luggageRows));
        updateFinalTransport();
    }
    $(document).ready(function() {
        updateLuggageData();
    });
    $(document).on("input", ".luggage-section .luggage-price, .luggage-section .luggage-qty", function () {
        updateLuggageData();
    });


    function updateTravelTotals() 
    {
        let allDaysTotal = 0;
        let allDaysToll  = 0;
        let overnightArr = [];   

        $(".outside-section").each(function() {
            let sectionTotal = 0;
            let sectionToll  = 0;
            let sectionQty   = 0;
            let day          = $(this).data("day");

            $(this).find(".travel-row").each(function() {
                let price = parseFloat($(this).find(".travel-price").val()) || 0;
                let toll  = parseFloat($(this).find(".toll-price").val())   || 0;
                let qty   = parseFloat($(this).find(".travel-qty").val())   || 0;
                let vehicle_name = $(this).data("vehicle") || "";

                let rowTotal = price * qty;
                $(this).find(".travel-total").val(rowTotal);

                sectionTotal += rowTotal;
                sectionToll  += toll; 
                sectionQty   += qty;  

                // push row wise
                overnightArr.push({
                    day: day,
                    vehicle_name: vehicle_name,
                    travel: rowTotal,
                    toll: toll,
                    qty: qty,
                    total: rowTotal
                });
            });

            $(this).find(".travel-grand").val(sectionTotal);

            allDaysTotal += sectionTotal;
            allDaysToll  += sectionToll;
        });

        // update totals
        $("#day_travel_total").val(allDaysTotal);
        $("#overnight_toll_price").val(allDaysToll);

        $("#overnight_cost").val(JSON.stringify(overnightArr));

        updateFinalTransport();
        updateFinalToll();
    }

    $(document).on("input", ".outside-section .travel-price, .outside-section .toll-price, .outside-section .travel-qty", function() {
        updateTravelTotals();
    });

    $(document).ready(function() {
        updateTravelTotals();
    });

    function updateAllDaysFullDayTotal() {
        var allDaysTotal = 0;
        var fullDayByDay = [];

        $(".alert").each(function () {
            let $alert = $(this);
            let dayNo = parseInt($alert.data("day")) || 0;
            let dayTotal = 0;
            let vehicles = [];

            // Different city full-day rows
            $alert.find(".full-transport-row").each(function () {
                let r = $(this);
                let price = parseFloat(r.find(".full_price").val()) || 0;
                let qty   = parseInt(r.find(".full_qty").val()) || 0;
                let total = parseFloat(r.find(".full_total").val()) || 0;

                vehicles.push({
                    vehicle_name: r.find("div.col-md-4").text().trim(),
                    price: price,
                    qty: qty,
                    total: total
                });

                dayTotal += total;
            });

            // Inside city full-day rows
            $alert.find(".full-transport").each(function () {
                let r = $(this);
                let price = parseFloat(r.find(".full_i_price").val()) || 0;
                let qty   = parseInt(r.find(".full_i_qty").val()) || 0;
                let total = parseFloat(r.find(".full_i_total").val()) || 0;

                vehicles.push({
                    vehicle_name: r.find("div.col-md-4").text().trim(),
                    price: price,
                    qty: qty,
                    total: total
                });

                dayTotal += total;
            });

            if (dayTotal > 0) {
                fullDayByDay.push({
                    day: dayNo,
                    vehicles: vehicles
                });
            }

            allDaysTotal += dayTotal;
            $alert.find("input[type=hidden].total").val(dayTotal);
        });

        // existing logic
        $("#all_days_full_day_total").val(allDaysTotal);

        // new: day-wise array in hidden input
        $("#full_day_cost").val(JSON.stringify(fullDayByDay));

        updateFinalTransport();
    }

    $(document).on("input", ".full_price, .full_qty", function () {
        var row = $(this).closest(".full-transport-row");

        var price = parseFloat(row.find(".full_price").val()) || 0;
        var qty   = parseInt(row.find(".full_qty").val()) || 0;

        var total = price * qty;
        row.find(".full_total").val(total);

        var dayTotal = 0;
        row.closest(".alert").find(".full_total").each(function () {
            dayTotal += parseFloat($(this).val()) || 0;
        });

        row.closest(".alert").find("input[type=hidden].total").val(dayTotal);

        updateAllDaysFullDayTotal();
    });

    $(document).on("input", ".full_i_price, .full_i_qty", function () {
        var row = $(this).closest(".full-transport");

        var price = parseFloat(row.find(".full_i_price").val()) || 0;
        var qty   = parseInt(row.find(".full_i_qty").val()) || 0;

        var total = price * qty;
        row.find(".full_i_total").val(total);

        var dayTotal = 0;
        row.closest(".alert").find(".full_i_total").each(function () {
            dayTotal += parseFloat($(this).val()) || 0;
        });

        row.closest(".alert").find("input[type=hidden].total").val(dayTotal);

        updateAllDaysFullDayTotal();
    });

    $(document).ready(function () {
        updateAllDaysFullDayTotal();
    });
    
    $(document).on("input", ".out_price, .out_toll, .out_parking, .out_qty", function () {
        var row = $(this).closest(".outside-transport-row");
        var alertDiv = row.closest(".alert");

        var price = parseFloat(row.find(".out_price").val()) || 0;
        var toll = parseFloat(row.find(".out_toll").val()) || 0;
        var parking = parseFloat(row.find(".out_parking").val()) || 0;
        var qty = parseInt(row.find(".out_qty").val()) || 0;

        var total = (price + parking) * qty;
        row.find(".out_total").val(total);

        var dayTotal = 0;
        var dayTollTotal = 0;
        alertDiv.find(".outside-transport-row").each(function () {
            let r = $(this);
            let pr = parseFloat(r.find(".out_price").val()) || 0;
            let tl = parseFloat(r.find(".out_toll").val()) || 0;
            let pk = parseFloat(r.find(".out_parking").val()) || 0;
            let qt = parseInt(r.find(".out_qty").val()) || 0;

            dayTotal += (pr + pk) * qt;
            dayTollTotal += tl * qt;
        });

        alertDiv.find("input[type=hidden].total-outside").val(dayTotal);

        var allDaysTotal = 0;
        var allDaysToll = 0;
        $(".alert").each(function () {
            let $alert = $(this);

            allDaysTotal += parseFloat($alert.find("input[type=hidden].total-outside").val()) || 0;

            $alert.find(".outside-transport-row").each(function () {
                let r  = $(this);
                let tl = parseFloat(r.find(".out_toll").val()) || 0;
                let qt = parseInt(r.find(".out_qty").val())    || 0;
                allDaysToll += tl;  
            });
        });

        $("#all_days_outside_transport").val(allDaysTotal);
        $("#outside_toll_price").val(allDaysToll);
        var vehiclesByDay = [];
        $(".alert").each(function () {
            let $alert = $(this);
            
            if ($alert.find(".outside-transport-row").length === 0) {
                return;
            }
            
            let siteId = $alert.find("input.site-id").val() || '';
            let sitesceneName = $alert.find("input.site-name").val() || '';
            
            if (!sitesceneName) {
                let siteSpan = $alert.find(".txt-edit");
                if (siteSpan.length > 0) {
                    sitesceneName = siteSpan.text().trim();
                }
            }

            let dayVehicles = [];
            let dayTotal = 0;

            $alert.find(".outside-transport-row").each(function () {
                let r = $(this);
                let vehicleName = r.find("div.col-md-3").text().trim();
                vehicleName = vehicleName.split('\n')[0].trim();
                
                dayVehicles.push({
                    vehicle_name: vehicleName,
                    price: parseFloat(r.find(".out_price").val()) || 0,
                    toll: parseFloat(r.find(".out_toll").val()) || 0,
                    parking: parseFloat(r.find(".out_parking").val()) || 0,
                    qty: parseInt(r.find(".out_qty").val()) || 0,
                    total: parseFloat(r.find(".out_total").val()) || 0,
                    sitescene: sitesceneName, 
                    site_id: siteId 
                });
                
                dayTotal += parseFloat(r.find(".out_total").val()) || 0;
            });

            if (dayVehicles.length > 0) {
                let dayNo = parseInt($alert.data("day")) || 0;
                
                vehiclesByDay.push({ 
                    day: dayNo, 
                    vehicles: dayVehicles,
                });
                
                allDaysTotal += dayTotal;
            }
        });

        vehiclesByDay.sort(function(a, b) {
            return a.day - b.day;
        });

        $("#outside_cost").val(JSON.stringify(vehiclesByDay));

        updateFinalTransport();
        updateFinalToll();
    });

    $(document).ready(function () {
        $(".out_price, .out_toll, .out_parking, .out_qty").trigger("input");
    });


    let cutoff_sitescene = '2026-04-15 00:00:00';
    let saved_last_quotation_date = "<?= $first_created_date ?? '' ?>";

    if (
        saved_last_quotation_date === '' ||
        new Date(saved_last_quotation_date) >= new Date(cutoff_sitescene)
    ) {
        
        // $(document).on("input", ".adult_ticket, .child_ticket, .group_ticket, .group_count", function () 
        // {
        //     var row = $(this).closest(".ticket-row");
        //     // var $alert = row.closest(".alert-dark");
            
        //     var oldAdultTotal = parseFloat(row.find(".adult_ticket_row_total").val()) || 0;
        //     var oldChildTotal = parseFloat(row.find(".child_ticket_row_total").val()) || 0;
        //     var oldGroupTotal = parseFloat(row.find(".ticket_total").val()) || 0;

        //     var newAdultTotal = 0;
        //     var newChildTotal = 0;
        //     var newGroupTotal = 0;

        //     if (row.find(".group_ticket").length > 0) {
        //         // GROUP CALCULATION
        //         var groupCost = parseFloat(row.find(".group_ticket").val()) || 0;
        //         var groupCount = parseInt(row.find(".group_count").val()) || 0;
        //         newGroupTotal = groupCost * groupCount;
                
        //         // Update group row total
        //         row.find(".ticket_total").val(newGroupTotal);
        //     } else {
        //         // ADULT/CHILD CALCULATION
        //         var adultPrice = parseFloat(row.find(".adult_ticket").val()) || 0;
        //         var childPrice = parseFloat(row.find(".child_ticket").val()) || 0;

        //         var adultsNum = parseInt(row.find(".adult_ticket").data("adults")) || 0;
        //         var childNum  = parseInt(row.find(".child_ticket").data("children")) || 0;

        //         var guide = "<?php echo $this->input->get('guide'); ?>";
        //         var siteId = parseInt(row.data("site-id")) || 0;
        //         var totalGuests = adultsNum + childNum;
                
        //         var last_quotation_date = "<?php echo $this->input->get('last_quotation_date'); ?>";
        //         var kok_cutoff_date = '2026-03-21 16:05:00';

        //         if(last_quotation_date == '' || last_quotation_date > kok_cutoff_date)
        //         {
        //             if (guide === "yes" && siteId === 4 && totalGuests < 2) {
        //                 adultsNum = adultsNum + 1;
        //             }
        //         }  
        //         else
        //         {
        //             if (guide === "yes" && siteId === 4 && totalGuests < 4) {
        //                 adultsNum = adultsNum + 1;
        //             }
        //         } 

        //         if (guide === "yes" && siteId === 1 && totalGuests < 4) {
        //             adultsNum = adultsNum + 1;
        //         }

        //         // RULE 2: For site 297 → total pax < 6
        //         if (guide === "yes" && siteId === 297 && totalGuests < 6) {
        //             adultsNum = adultsNum + 1;
        //         }

        //         newAdultTotal = adultsNum * adultPrice;
        //         newChildTotal = childNum * childPrice;

        //         // Update individual row totals
        //         row.find(".adult_ticket_row_total").val(newAdultTotal);
        //         if (row.find(".child_ticket_row_total").length > 0) {
        //             row.find(".child_ticket_row_total").val(newChildTotal);
        //         }
        //      console.log(newAdultTotal,'adult_ticket_row_total');
        //     }

        //     // Calculate grand totals for all rows
        //     var finalAdultTotal = 0;
        //     var finalChildTotal = 0;
        //     var finalGroupTotal = 0;

        //     $(".adult_ticket_row_total").each(function() {
        //         finalAdultTotal += parseFloat($(this).val()) || 0;
        //     });

        //     $(".child_ticket_row_total").each(function() {
        //         finalChildTotal += parseFloat($(this).val()) || 0;
        //     });

        //     $(".ticket_total").each(function() {
        //         finalGroupTotal += parseFloat($(this).val()) || 0;
        //     });
           
        //     // Update global totals
        //     $("#hdn_final_ticket_price").val(finalAdultTotal);
        //     $("#hdn_final_child_ticket_price").val(finalChildTotal);
        //     console.log($("#hdn_final_child_ticket_price").val(), 'finalChildTotal');
        //     $("#hdn_final_group_ticket_price").val(finalGroupTotal);
        //     triggerMarginTableLoad();
        // });

        //  // Initialize on page load
        // $(document).ready(function() {
        //     $(".adult_ticket, .child_ticket, .group_ticket, .group_count").trigger("input");
        // });

        $(document).on("input", ".adult_ticket, .child_ticket, .group_ticket, .group_count", function () 
        {
            var row = $(this).closest(".ticket-row");
            var $alert = row.closest(".alert-dark");

            // Get site ID safely
            var siteId = parseInt($alert.data("site-id")) || 0;

            // Get base values (DO NOT MODIFY THESE)
            var adultPrice = parseFloat($alert.find(".adult_ticket").val()) || 0;
            var childPrice = parseFloat($alert.find(".child_ticket").val()) || 0;

            var adultsNum = <?= (int)$this->input->get('number_of_adults');?> || 0;
            var childNum  = <?= (float)$this->input->get('number_of_child');?> || 0;

            var guide = "<?php echo $this->input->get('guide'); ?>";
            var last_quotation_date = "<?php echo $this->input->get('last_quotation_date'); ?>";
            var kok_cutoff_date = '2026-03-21 16:05:00';

            var totalGuests = adultsNum + childNum;

            // Use NEW variable (IMPORTANT FIX)
            var finalAdultsNum = adultsNum;

            // -------------------------------
            // APPLY GUIDE RULES (FIXED)
            // -------------------------------
            if (guide === "yes") {

                if (siteId === 4) {
                    if (last_quotation_date === '' || last_quotation_date > kok_cutoff_date) {
                        if (totalGuests < 2) {
                            finalAdultsNum = adultsNum + 1;
                        }
                    } else {
                        if (totalGuests < 4) {
                            finalAdultsNum = adultsNum + 1;
                        }
                    }
                }

                if (siteId === 1 && totalGuests < 4) {
                    finalAdultsNum = adultsNum + 1;
                }

                if (siteId === 297 && totalGuests < 6) {
                    finalAdultsNum = adultsNum + 1;
                }
            }

            var newAdultTotal = 0;
            var newChildTotal = 0;
            var newGroupTotal = 0;

            // -------------------------------
            // GROUP CALCULATION
            // -------------------------------
            if (row.find(".group_ticket").length > 0) {

                var groupCost = parseFloat(row.find(".group_ticket").val()) || 0;
                var groupCount = parseInt(row.find(".group_count").val()) || 0;

                newGroupTotal = groupCost * groupCount;

                row.find(".ticket_total").val(newGroupTotal);

            } else {

                // -------------------------------
                // INDIVIDUAL CALCULATION
                // -------------------------------
                newAdultTotal = finalAdultsNum * adultPrice;
                newChildTotal = childNum * childPrice;

                row.find(".adult_ticket_row_total").val(newAdultTotal);

                if (row.find(".child_ticket_row_total").length > 0) {
                    row.find(".child_ticket_row_total").val(newChildTotal);
                }
            }

            // -------------------------------
            // GRAND TOTAL CALCULATION
            // -------------------------------
            var finalAdultTotal = 0;
            var finalChildTotal = 0;
            var finalGroupTotal = 0;

            $(".adult_ticket_row_total").each(function() {
                finalAdultTotal += parseFloat($(this).val()) || 0;
            });

            $(".child_ticket_row_total").each(function() {
                finalChildTotal += parseFloat($(this).val()) || 0;
            });

            $(".ticket_total").each(function() {
                finalGroupTotal += parseFloat($(this).val()) || 0;
            });

            // -------------------------------
            // UPDATE HIDDEN FIELDS
            // -------------------------------
            $("#hdn_final_ticket_price").val(finalAdultTotal);
            $("#hdn_final_child_ticket_price").val(finalChildTotal);
            $("#hdn_final_group_ticket_price").val(finalGroupTotal);

            console.log("Adult:", finalAdultTotal, "Child:", finalChildTotal, "Group:", finalGroupTotal);

            triggerMarginTableLoad();
        });

        // -------------------------------
        // INITIAL LOAD
        // -------------------------------
        $(document).ready(function() {
            setTimeout(function() {
                $(".adult_ticket, .child_ticket, .group_ticket, .group_count").trigger("input");
            }, 100);
        });

    } else {
        
        $(document).on("input", ".adult_ticket, .child_ticket, .group_ticket, .group_count", function () {
            var row = $(this).closest(".ticket-row");
            
            var oldAdultTotal = parseFloat(row.find(".adult_ticket_row_total").val()) || 0;
            var oldChildTotal = parseFloat(row.find(".child_ticket_row_total").val()) || 0;
            var oldGroupTotal = parseFloat(row.find(".ticket_total").val()) || 0;

            var newAdultTotal = 0;
            var newChildTotal = 0;
            var newGroupTotal = 0;

            if (row.find(".group_ticket").length > 0) {
                // GROUP CALCULATION
                var groupCost = parseFloat(row.find(".group_ticket").val()) || 0;
                var groupCount = parseInt(row.find(".group_count").val()) || 0;
                newGroupTotal = groupCost * groupCount;
                row.find(".ticket_total").val(newGroupTotal);
            } else {
                // ADULT/CHILD CALCULATION
                var adultPrice = parseFloat(row.find(".adult_ticket").val()) || 0;
                var childPrice = parseFloat(row.find(".child_ticket").val()) || 0;
                var adultsNum = <?= (int)$this->input->get('number_of_adults');?> || 0;
                var childNum  = <?= (float)$this->input->get('number_of_child');?> || 0;
                // var adultsNum = parseInt(row.find(".adult_ticket").data("adults")) || 0;
                // var childNum  = parseInt(row.find(".child_ticket").data("children")) || 0;

                var guide = "<?php echo $this->input->get('guide'); ?>";
                // FIX: get siteId from the alert container
                var siteId = parseInt(row.data("site-id")) || 0;
                var totalGuests = adultsNum + childNum;
                
                var last_quotation_date = "<?php echo $this->input->get('last_quotation_date'); ?>";
                var kok_cutoff_date = '2026-03-21 16:05:00';

                if (last_quotation_date == '' || last_quotation_date > kok_cutoff_date) {
                    if (guide === "yes" && siteId === 4 && totalGuests < 2) {
                        adultsNum = adultsNum + 1;
                    }
                } else {
                    if (guide === "yes" && siteId === 4 && totalGuests < 4) {
                        adultsNum = adultsNum + 1;
                    }
                }

                if (guide === "yes" && siteId === 1 && totalGuests < 4) {
                    adultsNum = adultsNum + 1;
                }
                if (guide === "yes" && siteId === 297 && totalGuests < 6) {
                    adultsNum = adultsNum + 1;
                }

                newAdultTotal = adultsNum * adultPrice;
                newChildTotal = childNum * childPrice;

                row.find(".adult_ticket_row_total").val(newAdultTotal);
                if (row.find(".child_ticket_row_total").length > 0) {
                    row.find(".child_ticket_row_total").val(newChildTotal);
                }
            }

            // Sum totals across all tickets
            var finalAdultTotal = 0;
            var finalChildTotal = 0;
            var finalGroupTotal = 0;

            $(".adult_ticket_row_total").each(function() {
                finalAdultTotal += parseFloat($(this).val()) || 0;
            });
            $(".child_ticket_row_total").each(function() {
                finalChildTotal += parseFloat($(this).val()) || 0;
            });
            $(".ticket_total").each(function() {
                finalGroupTotal += parseFloat($(this).val()) || 0;
            });

            $("#hdn_final_ticket_price").val(finalAdultTotal);
            $("#hdn_final_child_ticket_price").val(finalChildTotal);
            $("#hdn_final_group_ticket_price").val(finalGroupTotal);
            triggerMarginTableLoad();
        });    

         // Initialize on page load
        $(document).ready(function() {
            $(".adult_ticket, .child_ticket, .group_ticket, .group_count").trigger("input");
        });

    }

    // Updated 01 Feb 2026
    $(document).on('input', '.per-night', function() 
    {
        var $row = $(this).closest('li');
        var nights = parseFloat($(this).data('nights')) || 1;
        var rooms = parseFloat($(this).data('rooms')) || 1;
        var price = parseFloat($(this).val()) || 0;
        var type = $(this).data('type');
        
        // Check if this is PRPN pricing (no night-total field shown)
        var isPRPN = $row.find('.night-total').length === 0;
        
        if (isPRPN) {
            // For PRPN, total is just the price (room cost per night)
            var rowTotal = price;
        } else {
            // For PP, multiply by nights
            var rowTotal = nights * price;
            $row.find('.night-total').val(rowTotal);
        }

        // Calculate subtotals for adult and child separately
        var categoryTotalAdult = 0;
        var categoryTotalChild = 0;
        
        $row.closest('ul').find('li').each(function() {
            var isPRPNItem = $(this).find('.night-total').length === 0;
            var nightTotal = 0;
            
            if (isPRPNItem) {
                nightTotal = parseFloat($(this).find('.per-night').val()) || 0;
            } else {
                nightTotal = parseFloat($(this).find('.night-total').val()) || 0;
            }
            
            var roomCount = parseFloat($(this).find('.per-night').data('rooms')) || 1;
            var itemType = $(this).find('.per-night').data('type');
            
            if (itemType === 'child') {
                categoryTotalChild += nightTotal * roomCount;
            } else {
                categoryTotalAdult += nightTotal * roomCount;
            }
        });
        
        $row.closest('ul').find('.hotel-sub-total-adult').val(categoryTotalAdult);
        $row.closest('ul').find('.hotel-sub-total-child').val(categoryTotalChild);

        // Calculate grand totals for adult and child separately
        var hotelTotalAdult = 0;
        var hotelTotalChild = 0;
        
        $(this).closest('.col-md-6').find('.hotel-sub-total-adult').each(function() {
            hotelTotalAdult += parseFloat($(this).val()) || 0;
        });
        
        $(this).closest('.col-md-6').find('.hotel-sub-total-child').each(function() {
            hotelTotalChild += parseFloat($(this).val()) || 0;
        });
        
        $(this).closest('.col-md-6').find('.hotel-grand-total').val(hotelTotalAdult);
        $(this).closest('.col-md-6').find('.hotel-grand-total-child').val(hotelTotalChild);
        $(this).closest('.col-md-6').find('.hotel-grand-total-combined').val(hotelTotalAdult + hotelTotalChild);
        
        <?php if($this->input->get('hdn_group_type') == 'individual') { ?>
        updateHotelCostingJSON();
        <?php }?>
        <?php if($this->input->get('hdn_group_type') == 'family'){ ?>
            updateFamilyHotelCostingJSON();
        <?php } ?>
    });

    // Updated 01 Feb 2026
    function updateHotelCostingJSON() 
    {
        let costingData = {};
        
        // Build a map to track hotel information
        let hotelInfoMap = {};
        
        console.log("=== STEP 1: Collecting hotel information ===");
        
        // First pass: collect all hotel data
        $(".hotel-row").each(function(index) 
        {
            var parentRow = $(this);
            var category  = parentRow.data("category");
            var hotelName = parentRow.data("hotel");
            var hotelId   = parentRow.data("hotel-id");
            var hotelCity = parentRow.data("hotel-city");
            var room      = parentRow.data("room");
            var nightNumbersAttr = parentRow.data("night-numbers");
            var hasSamePrice = parentRow.data("has-same-price");
            
            if (!category || !hotelName) return;
            
            // Create a unique key for this hotel + night group
            // This is CRITICAL: Different night groups should be treated separately
            var nightGroupKey = nightNumbersAttr || 'all';
            var hotelKey = hotelName + '_' + nightGroupKey;
            
            if (!hotelInfoMap[category]) hotelInfoMap[category] = {};
            if (!hotelInfoMap[category][hotelKey]) {
                hotelInfoMap[category][hotelKey] = {
                    hotelName: hotelName,
                    id: hotelId,
                    city: hotelCity,
                    nightGroup: nightNumbersAttr,
                    allNights: new Set(),
                    rooms: new Set(),
                    nightsByRoom: {},
                    hasSamePriceAllNights: hasSamePrice
                };
            }
            
            // Parse night numbers
            let nightNumbers = [];
            if (nightNumbersAttr !== undefined && nightNumbersAttr !== null) {
                if (Array.isArray(nightNumbersAttr)) {
                    nightNumbers = nightNumbersAttr;
                } else if (typeof nightNumbersAttr === 'string') {
                    if (nightNumbersAttr.trim() !== '') {
                        nightNumbers = nightNumbersAttr.split('_').map(n => {
                            let num = parseInt(n.trim());
                            return isNaN(num) ? null : num;
                        }).filter(n => n !== null);
                    }
                } else if (typeof nightNumbersAttr === 'number') {
                    nightNumbers = [nightNumbersAttr];
                }
            }
            
            console.log(`Row ${index}: Hotel=${hotelName}, NightGroup=${nightGroupKey}, Room=${room}, Nights=${nightNumbers.join(',')}`);
            
            // Add to sets
            nightNumbers.forEach(night => {
                if (night !== null && !isNaN(night)) {
                    hotelInfoMap[category][hotelKey].allNights.add(night);
                }
            });
            
            hotelInfoMap[category][hotelKey].rooms.add(room);
            
            // Track nights for this specific room
            if (!hotelInfoMap[category][hotelKey].nightsByRoom[room]) {
                hotelInfoMap[category][hotelKey].nightsByRoom[room] = new Set();
            }
            nightNumbers.forEach(night => {
                if (night !== null && !isNaN(night)) {
                    hotelInfoMap[category][hotelKey].nightsByRoom[room].add(night);
                }
            });
        });

        // Debug: Show collected hotel info
        console.log("=== Collected Hotel Info ===");
        for (let category in hotelInfoMap) {
            console.log(`Category: ${category}`);
            for (let hotelKey in hotelInfoMap[category]) {
                let info = hotelInfoMap[category][hotelKey];
                console.log(`  Hotel Key: ${hotelKey}`);
                console.log(`    Hotel Name: ${info.hotelName}`);
                console.log(`    Night Group: ${info.nightGroup}`);
                console.log(`    All Nights: ${Array.from(info.allNights).sort((a,b) => a-b).join(',')}`);
                console.log(`    Rooms: ${Array.from(info.rooms).join(', ')}`);
                console.log(`    Has Same Price All Nights: ${info.hasSamePriceAllNights}`);
                for (let room in info.nightsByRoom) {
                    console.log(`    Room "${room}" nights: ${Array.from(info.nightsByRoom[room]).sort((a,b) => a-b).join(',')}`);
                }
            }
        }
        
        console.log("=== STEP 2: Building costing data ===");
        
        // Second pass: build costing data
        $(".hotel-row").each(function(index) 
        {
            var parentRow = $(this);
            var category  = parentRow.data("category");
            var hotelName = parentRow.data("hotel");
            var room      = parentRow.data("room");
            var occupancy = parentRow.data("occupancy");
            var isPRPN    = parentRow.data("is-prpn") === true;
            var hasSamePrice = parentRow.data("has-same-price");
            var nightNumbersAttr = parentRow.data("night-numbers");
            
            if (!category || !hotelName || !room || !occupancy) return;

            // Find the correct hotel info by matching night group
            var hotelInfo = null;
            var hotelKey = null;
            
            if (hotelInfoMap[category]) {
                // Look for hotel with matching name AND night group
                for (let key in hotelInfoMap[category]) {
                    if (hotelInfoMap[category][key].hotelName === hotelName) {
                        // Check if night group matches
                        if (hotelInfoMap[category][key].nightGroup === nightNumbersAttr) {
                            hotelInfo = hotelInfoMap[category][key];
                            hotelKey = key;
                            break;
                        }
                    }
                }
            }
            
            if (!hotelInfo) return;
            
            // Get nights for this specific night group
            var allNights = Array.from(hotelInfo.allNights).sort((a, b) => a - b);
            var roomNights = hotelInfo.nightsByRoom[room] ? 
                Array.from(hotelInfo.nightsByRoom[room]).sort((a, b) => a - b) : 
                [];
            
            // Determine hotel identifier - use the night group from data
            var hotelIdentifier = hotelName;
            if (allNights.length > 0) {
                hotelIdentifier = hotelName + '_' + allNights.join('_');
            }
            
            // Check if we need metadata
            var needsMetadata = false;
            if (hasSamePrice === false || hasSamePrice === 'false') {
                needsMetadata = true;
            }
            
            console.log(`Row ${index}: Hotel=${hotelIdentifier}, NightGroup=${nightNumbersAttr}, NeedsMetadata=${needsMetadata}`);
            
            // Determine room category
            var roomCategory = room;
            if (needsMetadata && roomNights.length > 0) {
                roomCategory = room + '_nights_' + roomNights.join('_');
            }
            
            // Get the amount
            var amount = 0;
            if (isPRPN) {
                amount = parseFloat(parentRow.closest('li').find('.per-night').val()) || 0;
            } else {
                var $nightTotal = parentRow.closest('li').find('.night-total');
                amount = $nightTotal.length ? parseFloat($nightTotal.val()) || 0 : 0;
            }

            if (!costingData[category]) costingData[category] = {};
            if (!costingData[category][hotelIdentifier]) {
                costingData[category][hotelIdentifier] = {};
            }
            
            // Add metadata if needed
            if (needsMetadata && Object.keys(costingData[category][hotelIdentifier]).length === 0) {
                // Add metadata exactly like PHP does
                costingData[category][hotelIdentifier]['hotel_name'] = hotelName;
                costingData[category][hotelIdentifier]['hotel_id'] = hotelInfo.id;
                costingData[category][hotelIdentifier]['hotel_city'] = hotelInfo.city;
                costingData[category][hotelIdentifier]['nights'] = allNights.length > 0 ? allNights : roomNights;
                
                console.log(`Added metadata to ${hotelIdentifier}`);
            }
            
            if (!costingData[category][hotelIdentifier][roomCategory]) {
                costingData[category][hotelIdentifier][roomCategory] = [];
            }

            // Check if this occupancy already exists
            let existsIndex = -1;
            for (let i = 0; i < costingData[category][hotelIdentifier][roomCategory].length; i++) {
                if (costingData[category][hotelIdentifier][roomCategory][i].startsWith(occupancy)) {
                    existsIndex = i;
                    break;
                }
            }
            
            if (existsIndex >= 0) {
                costingData[category][hotelIdentifier][roomCategory][existsIndex] = occupancy + "__" + amount;
            } else {
                costingData[category][hotelIdentifier][roomCategory].push(occupancy + "__" + amount);
            }
        });
        
        console.log("=== FINAL COSTING DATA ===");
        console.log(JSON.stringify(costingData, null, 2));
        
        $("#hotel_costing_category_wise").val(JSON.stringify(costingData));
        $("#hotel_cost").val(JSON.stringify(costingData));
        triggerMarginTableLoad();
    }

    function updateFamilyHotelCostingJSON() {
        let costingData = {};

        $(".hotel-row").each(function() {
            var parentRow = $(this);
            var category  = parentRow.data("category");   
            var hotelId   = parentRow.data("hotel-id");
            var amount    = parseFloat(parentRow.find(".night-total").val()) || 0;

            if (!category || !hotelId) return;

            if (!costingData[category]) costingData[category] = {};
            if (!costingData[category][hotelId]) costingData[category][hotelId] = 0;

            costingData[category][hotelId] += amount;
        });

        $("#hotel_costing_category_wise").val(JSON.stringify(costingData));
    }
  
    function updateUpdownTotal() 
    {
        let total = 0;
        let tollTotal = 0;
        $(".transport-row_out_hotel").each(function() {
            let price   = parseFloat($(this).find(".price").val())   || 0;
            let toll    = parseFloat($(this).find(".toll").val())    || 0;
            let parking = parseFloat($(this).find(".parking").val()) || 0;
            let qty     = parseFloat($(this).find(".qty").val())     || 1;

            let oneWay = (price + parking) * qty;
            let upDown = oneWay * 2;

            $(this).find(".total").val(oneWay);
            $(this).find(".updown_total").val(upDown);

            total += upDown; 
            tollTotal += (toll); 
        });

        $("#updown_total").val(total);
        $("#outside_hotel_toll").val(tollTotal);
        updateFinalTransport();
        updateFinalToll();
    }

    $(document).on("input", ".transport-row_out_hotel input.price, .transport-row_out_hotel input.toll, .transport-row_out_hotel input.parking, .transport-row_out_hotel input.qty", function() {
        updateUpdownTotal();
        
    });

    $(document).on("input", "#mandatory_grand_total", function() {
        var value = $(this).val(); 
        $("#hdn_mandatory_grand_total").val(value); 
    });

    let activityCostsByDay = [];

    function recalcActivityTotals(mainRowId) {
        // --- Adult part ---
        let adultPriceEl = document.querySelector(`.activity_adult_price[data-row="${mainRowId}"]`);
        if (!adultPriceEl) {
            console.warn(`Adult price element not found for row ${mainRowId}`);
            return;
        }
        let adultPrice = parseFloat(adultPriceEl.value) || 0;
        let adultsEl = document.querySelector(`.activity_adults_count[data-row="${mainRowId}"]`);
        let adults = adultsEl ? parseInt(adultsEl.value) || 0 : 0;
        let adultTotal = adultPrice * adults;

        // Update adult total field
        let adultTotalEl = document.querySelector(`.activity_adult_total[data-row="${mainRowId}"]`);
        if (adultTotalEl) adultTotalEl.value = Math.round(adultTotal);

        // --- Child part: simple or age‑based ---
        let childTotal = 0;

        // Check for simple child price element (if present)
        let simpleChildPriceEl = document.querySelector(`.activity_child_price[data-row="${mainRowId}"]`);
        if (simpleChildPriceEl) {
            // Simple child pricing (fallback)
            let childPrice = parseFloat(simpleChildPriceEl.value) || 0;
            let childrenEl = document.querySelector(`.activity_children_count[data-row="${mainRowId}"]`);
            let children = childrenEl ? parseInt(childrenEl.value) || 0 : 0;
            childTotal = childPrice * children;
            // Update simple child total field
            let childTotalEl = document.querySelector(`.activity_child_total[data-row="${mainRowId}"]`);
            if (childTotalEl) childTotalEl.value = Math.round(childTotal);
        } else {
            // Age‑based: recalc each age row total and sum them
            let agePriceEls = document.querySelectorAll(`.activity_child_age_price`);
            agePriceEls.forEach(agePriceEl => {
                let row = agePriceEl.dataset.row;
                if (row && row.startsWith(mainRowId + '_child_')) {
                    let price = parseFloat(agePriceEl.value) || 0;
                    let count = parseInt(document.querySelector(`.activity_child_age_count[data-row="${row}"]`)?.value) || 0;
                    let total = price * count;
                    // Update the total field for this age row
                    let totalEl = document.querySelector(`.activity_child_age_total[data-row="${row}"]`);
                    if (totalEl) totalEl.value = Math.round(total);
                    childTotal += total;
                }
            });
        }

        // --- Update global daily totals ---
        let allDayAdultTotal = 0;
        let allDayChildTotal = 0;

        document.querySelectorAll('.activity_adult_total').forEach(el => {
            allDayAdultTotal += parseFloat(el.value) || 0;
        });
        document.querySelectorAll('.activity_child_total').forEach(el => {
            allDayChildTotal += parseFloat(el.value) || 0;
        });
        document.querySelectorAll('.activity_child_age_total').forEach(el => {
            allDayChildTotal += parseFloat(el.value) || 0;
        });

        // Update global inputs (adjust IDs if needed)
        let allDayAdultInput = document.getElementById('all_day_activities_total');
        if (allDayAdultInput) allDayAdultInput.value = Math.round(allDayAdultTotal);
        let allDayChildInput = document.getElementById('all_day_child_activities_total');
        if (allDayChildInput) allDayChildInput.value = Math.round(allDayChildTotal);

        // Update JSON and trigger any dependent functions
        updateActivityCostsByDay();
        if (typeof triggerMarginTableLoad === 'function') triggerMarginTableLoad();
    }

    function recalcGroupTotals(rowId) {
        // Find the group price and count fields for this row
        let priceEl = document.querySelector(`.activity_group_price[data-row="${rowId}"]`);
        let countEl = document.querySelector(`.activity_group_count[data-row="${rowId}"]`);
        if (!priceEl || !countEl) return;

        let price = parseFloat(priceEl.value) || 0;
        let groups = parseInt(countEl.value) || 0;
        let total = price * groups;

        // Update display field
        let displayEl = document.querySelector(`.activity_group_total_display[data-row="${rowId}"]`);
        if (displayEl) displayEl.value = Math.round(total);

        // Update hidden field (if needed elsewhere)
        let hiddenValEl = document.querySelector(`.activity_group_total_val[data-row="${rowId}"]`);
        if (hiddenValEl) hiddenValEl.value = Math.round(total);

        // Refresh all day totals and the hidden #hdn_group_activity_total
        updateActivityCostsByDay();
        if (typeof triggerMarginTableLoad === 'function') triggerMarginTableLoad();
    }

    function updateActivityCostsByDay() {
        // Reset global array
        activityCostsByDay = [];

        // 1. Collect unique days from adult, child-age, and group price elements
        let days = new Set();
        document.querySelectorAll('.activity_adult_price[data-day]').forEach(el => {
            days.add(parseInt(el.dataset.day));
        });
        document.querySelectorAll('.activity_group_price[data-day]').forEach(el => {
            days.add(parseInt(el.dataset.day));
        });
        let daysArray = Array.from(days).sort((a, b) => a - b);

        let totalAdultAllDays = 0;
        let totalChildAllDays = 0;
        let totalGroupAllDays = 0;

        // 2. Process each day
        daysArray.forEach(day => {
            let dayActivities = [];
            let dayTotal = 0;
            let dayAdultTotal = 0;
            let dayChildTotal = 0;
            let dayGroupTotal = 0;

            // ----- Adult & Child activities (unchanged) -----
            let adultPriceEls = document.querySelectorAll(`.activity_adult_price[data-day="${day}"]`);
            adultPriceEls.forEach(adultPriceEl => {
                let mainRowId = adultPriceEl.dataset.row;
                let activityName = adultPriceEl.dataset.activity;
                let siteId = adultPriceEl.dataset.siteId ? parseInt(adultPriceEl.dataset.siteId) : null;
                let activityId = adultPriceEl.dataset.activityId ? parseInt(adultPriceEl.dataset.activityId) : null;

                let adultPrice = parseFloat(adultPriceEl.value) || 0;
                let adults = parseInt(document.querySelector(`.activity_adults_count[data-row="${mainRowId}"]`)?.value) || 0;
                let adultTotal = adultPrice * adults;

                let childTotal = 0;
                let childAgeRanges = [];

                let simpleChildPriceEl = document.querySelector(`.activity_child_price[data-row="${mainRowId}"]`);
                if (simpleChildPriceEl) {
                    let childPrice = parseFloat(simpleChildPriceEl.value) || 0;
                    let children = parseInt(document.querySelector(`.activity_children_count[data-row="${mainRowId}"]`)?.value) || 0;
                    childTotal = childPrice * children;
                } else {
                    let agePriceEls = document.querySelectorAll('.activity_child_age_price');
                    agePriceEls.forEach(agePriceEl => {
                        let row = agePriceEl.dataset.row;
                        if (row && row.startsWith(mainRowId + '_child_')) {
                            let ageRangeId = agePriceEl.dataset.ageRangeId ? parseInt(agePriceEl.dataset.ageRangeId) : null;
                            let ageFrom = agePriceEl.dataset.ageFrom ? parseInt(agePriceEl.dataset.ageFrom) : null;
                            let ageTo = agePriceEl.dataset.ageTo ? parseInt(agePriceEl.dataset.ageTo) : null;
                            let price = parseFloat(agePriceEl.value) || 0;
                            let count = parseInt(document.querySelector(`.activity_child_age_count[data-row="${row}"]`)?.value) || 0;
                            let total = parseFloat(document.querySelector(`.activity_child_age_total[data-row="${row}"]`)?.value) || 0;
                            childTotal += total;
                            childAgeRanges.push({
                                age_range_id: ageRangeId,
                                age_from: ageFrom,
                                age_to: ageTo,
                                price: price,
                                count: count,
                                total: total
                            });
                        }
                    });
                }

                let activityTotal = adultTotal + childTotal;
                dayTotal += activityTotal;
                dayAdultTotal += adultTotal;
                dayChildTotal += childTotal;

                let activity = {
                    activity_id: activityId,
                    activity_name: activityName,
                    site_id: siteId,
                    adult_price: adultPrice,
                    adult_count: adults,
                    adult_total: Math.round(adultTotal)
                };

                if (simpleChildPriceEl) {
                    let childPrice = parseFloat(simpleChildPriceEl.value) || 0;
                    let children = parseInt(document.querySelector(`.activity_children_count[data-row="${mainRowId}"]`)?.value) || 0;
                    activity.child_price = childPrice;
                    activity.child_count = children;
                    activity.child_total = Math.round(childPrice * children);
                } else if (childAgeRanges.length > 0) {
                    activity.child_age_ranges = childAgeRanges;
                    activity.child_total = Math.round(childTotal);
                } else {
                    activity.child_total = 0;
                }

                dayActivities.push(activity);
            });

            // ----- Group activities (preserve each individually) -----
            let groupPriceEls = document.querySelectorAll(`.activity_group_price[data-day="${day}"]`);
            groupPriceEls.forEach(priceEl => {
                let rowId = priceEl.dataset.row;
                let activityId = priceEl.dataset.activityId ? parseInt(priceEl.dataset.activityId) : null;
                let siteId = priceEl.dataset.siteId ? parseInt(priceEl.dataset.siteId) : null;
                let activityName = priceEl.dataset.activity || 'Group Activity';
                let groupSize = priceEl.dataset.groupSize ? parseInt(priceEl.dataset.groupSize) : 0;
                
                let groupPrice = parseFloat(priceEl.value) || 0;
                let countEl = document.querySelector(`.activity_group_count[data-row="${rowId}"]`);
                let groups = countEl ? (parseInt(countEl.value) || 0) : 0;
                let groupTotal = groupPrice * groups;
                
                if (groupTotal > 0) {
                    dayGroupTotal += groupTotal;
                    dayTotal += groupTotal;
                    
                    dayActivities.push({
                        activity_id: activityId,
                        activity_name: activityName,
                        site_id: siteId,
                        is_group: true,
                        group_size: groupSize,
                        group_price: groupPrice,
                        group_count: groups,
                        group_total: Math.round(groupTotal)
                    });
                }
            });

            totalAdultAllDays += dayAdultTotal;
            totalChildAllDays += dayChildTotal;
            totalGroupAllDays += dayGroupTotal;

            activityCostsByDay.push({
                day: day,
                activities: dayActivities,
                day_total: Math.round(dayTotal),
                day_adult_total: Math.round(dayAdultTotal),
                day_child_total: Math.round(dayChildTotal),
                day_group_total: Math.round(dayGroupTotal)
            });
        });

        // 3. Update JSON field
        let finalArray = { activity_data: activityCostsByDay };
        let activityCostInput = document.getElementById('activity_cost');
        if (activityCostInput) {
            activityCostInput.value = JSON.stringify(finalArray);
        }

        // 4. Update global adult/child totals (excluding groups)
        let allDayAdultInput = document.getElementById('all_day_activities_total');
        if (allDayAdultInput) allDayAdultInput.value = Math.round(totalAdultAllDays);
        let allDayChildInput = document.getElementById('all_day_child_activities_total');
        if (allDayChildInput) allDayChildInput.value = Math.round(totalChildAllDays);

        // 5. Update hidden group total field
        let groupTotalHidden = document.getElementById('hdn_group_activity_total');
        if (groupTotalHidden) groupTotalHidden.value = Math.round(totalGroupAllDays);

        return finalArray;
    }

    function initializeActivityTotals() {
        // Collect all main row IDs from .activity_adult_price elements
        let mainRowIds = new Set();
        document.querySelectorAll('.activity_adult_price').forEach(el => {
            let rowId = el.getAttribute('data-row');
            if (rowId) mainRowIds.add(rowId);
        });

        // Recalculate totals for each main row
        mainRowIds.forEach(rowId => recalcActivityTotals(rowId));

        // Add event listener for adult price changes
        document.querySelectorAll('.activity_adult_price').forEach(input => {
            input.addEventListener('input', function() {
                let rowId = this.getAttribute('data-row');
                recalcActivityTotals(rowId);
            });
        });

        // Add event listener for simple child price changes (if any)
        document.querySelectorAll('.activity_child_price').forEach(input => {
            input.addEventListener('input', function() {
                let rowId = this.getAttribute('data-row');
                recalcActivityTotals(rowId);
            });
        });

        // Add event listener for age‑based child price changes
        document.querySelectorAll('.activity_child_age_price').forEach(input => {
            input.addEventListener('input', function() {
                let row = this.getAttribute('data-row');
                // Row ID format: act_row_1_1_0_child_0 → extract main part
                let mainRowId = row.split('_child_')[0];
                recalcActivityTotals(mainRowId);
            });
        });

        // Group activity: price change
        document.querySelectorAll('.activity_group_price').forEach(input => {
            input.addEventListener('input', function() {
                let rowId = this.getAttribute('data-row');
                recalcGroupTotals(rowId);
            });
        });

        // Group activity: number of groups change
        document.querySelectorAll('.activity_group_count').forEach(input => {
            input.addEventListener('input', function() {
                let rowId = this.getAttribute('data-row');
                recalcGroupTotals(rowId);
            });
        });

        let groupRowIds = new Set();
        document.querySelectorAll('.activity_group_price').forEach(el => {
            let rowId = el.getAttribute('data-row');
            if (rowId) groupRowIds.add(rowId);
        });
        groupRowIds.forEach(rowId => recalcGroupTotals(rowId));
        // Generate JSON once on load
        updateActivityCostsByDay();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeActivityTotals);
    } else {
        initializeActivityTotals();
    }

    
    function recalcFinalTransport() {
        let bundle = parseFloat($("#final_transport_without_toll").val()) || 0;
        let toll   = parseFloat($("#final_toll_price").val()) || 0;
        let total = bundle + toll;
        $("#final_transport").val(total);
    }
    
    // New 06 Feb 2026 updated
    $(document).on('input', '.per-night', function() {
        let $input = $(this);
        let nights = parseInt($input.data('nights')) || 1;
        let indexKey = $input.data('index');
        let perNight = parseFloat($input.val()) || 0;

        console.log('=== INPUT CHANGED ===', { indexKey, nights, perNight });
        
        // Debug the current row data
        let $row = $input.closest('.hotel-row');
        let occupancyText = $row.data('occupancy') || '';
        console.log('Row data:', {
            hotelId: $row.data('hotel-id'),
            hotelName: $row.data('hotel-name'),
            category: $row.data('category'),
            occupancy: occupancyText
        });

        // Check if this is PRPN (Per Room Per Night) or PP (Per Person)
        let isPRPN = $row.data('is-prpn') === true;
        console.log('Is PRPN?', isPRPN);

        // Update the total display
        let total = perNight * nights;
        $input.closest('.hotel-row').find('.night-total').val(total);

        // Get current hotel_arr value
        let hotelArrValue = $('input[name="hotel_arr"]').val();
        if (!hotelArrValue) {
            console.log('No hotel_arr value found');
            return;
        }

        try {
            let hotelData = JSON.parse(hotelArrValue);
            console.log('Available hotels:', hotelData.map(h => ({id: h.hotel_id, night: h.night, name: h.hotel_name})));
            
            // Parse indexKey - format: "7_7_Standard Room (king Bed)_0_nights_1_5"
            let keyParts = indexKey.split('_');
            console.log('Key parts:', keyParts);
            
            if (keyParts.length < 4) {
                console.log('Invalid key format - expected at least 4 parts');
                return;
            }

            // Extract parts
            let targetHotelId = keyParts[0]; // "7"
            
            let nightsIndex = keyParts.indexOf('nights');
            if (nightsIndex === -1) {
                console.log('"nights" not found in key parts');
                return;
            }
            
            // TT index should be before "nights"
            let ttIndex = parseInt(keyParts[nightsIndex - 1]); // "0"
            
            // Category is everything between hotelId and ttIndex
            let targetCategory = keyParts.slice(1, nightsIndex - 1).join('_'); // "7_Standard Room (king Bed)"
            
            // Get ALL nights in this combination (after "nights")
            let targetNights = [];
            for (let i = nightsIndex + 1; i < keyParts.length; i++) {
                let nightNum = parseInt(keyParts[i]);
                if (!isNaN(nightNum) && nightNum > 0) {
                    targetNights.push(nightNum);
                }
            }
            
            console.log('Parsed:', {
                targetHotelId,
                targetCategory,
                ttIndex,
                targetNights: targetNights
            });

            let updated = false;
            
            // Determine group type
            let group_type = "<?= $this->input->get('hdn_group_type'); ?>";
            console.log('Group type:', group_type);
            
            // Map occupancy text to codes
            let occupancyMap = {};
            if (group_type === "individual") {
                occupancyMap = {
                    'Single Occupancy': { code: '1(A)', multiplier: 1 },
                    'Double Occupancy': { code: '2(A)', multiplier: 2 },
                    'Triple Occupancy': { code: '3(A)', multiplier: 3 },
                    'Quad Occupancy': { code: '4(A)', multiplier: 4 },
                    'Quint Occupancy': { code: '5(A)', multiplier: 5 },
                    'Sext Occupancy': { code: '6(A)', multiplier: 6 },
                    'CNB Occupancy': { code: '1(C)', suffix: 'CNB', multiplier: 1 },
                    'CWB Occupancy': { code: '1(C)', suffix: 'CWB', multiplier: 1 },
                };
            } else if (group_type === "family") {
                occupancyMap = {
                    'Single Occupancy': { code: '1(A)', multiplier: 1 },
                    'Double Occupancy': { code: '2(A)', multiplier: 1 },
                    'Triple Occupancy': { code: '3(A)', multiplier: 1 },
                    'Single Child Occupancy': { code: '1(C)', suffix: 'CNB', multiplier: 1 },
                    'Double Child Occupancy': { code: '2(C)', suffix: 'CNB', multiplier: 1 },
                    'Triple Child Occupancy': { code: '3(C)', suffix: 'CNB', multiplier: 1 }
                };
            }
            
            let occupancyInfo = occupancyMap[occupancyText.trim()];
            
            if (!occupancyInfo) {
                console.log('No occupancy mapping found for:', occupancyText);
                console.log('Available mappings:', Object.keys(occupancyMap));
                return;
            }
            
            let targetOccupancyCode = occupancyInfo.code;
            let suffix = occupancyInfo.suffix || ''; // Get suffix for CNB/CWB
            
            // IMPORTANT: Only use multiplier for PP (Per Person), NOT for PRPN
            let multiplier = isPRPN ? 1 : occupancyInfo.multiplier;
            
            console.log('Target code:', targetOccupancyCode, 'Suffix:', suffix, 'Is PRPN:', isPRPN, 'Multiplier:', multiplier);

            // Update ALL nights in the combination
            for (let i = 0; i < hotelData.length; i++) {
                let hotel = hotelData[i];
                
                // Check if this hotel entry matches our hotel ID AND is one of the target nights
                if (hotel.hotel_id == targetHotelId && targetNights.includes(hotel.night)) {
                    console.log('Found matching hotel for update:', {
                        id: hotel.hotel_id,
                        night: hotel.night,
                        name: hotel.hotel_name
                    });
                    
                    try {
                        let roomDetails = JSON.parse(hotel.hotel_room_details);
                        console.log('Room details keys for night', hotel.night, ':', Object.keys(roomDetails));
                        
                        // Check if the category exists
                        if (!roomDetails[targetCategory]) {
                            console.log('Category key not found for night', hotel.night, ':', targetCategory);
                            console.log('Available keys:', Object.keys(roomDetails));
                            
                            // Try to find a similar key (maybe different formatting)
                            let matchingKey = null;
                            for (let key of Object.keys(roomDetails)) {
                                if (key.includes(targetCategory) || targetCategory.includes(key)) {
                                    matchingKey = key;
                                    console.log('Found similar key:', key);
                                    break;
                                }
                            }
                            
                            if (!matchingKey) {
                                console.log('No matching category found for night', hotel.night);
                                continue;
                            }
                            
                            targetCategory = matchingKey;
                        }
                        
                        console.log('Using category for night', hotel.night, ':', targetCategory);
                        let categoryArray = roomDetails[targetCategory];
                        
                        if (categoryArray && categoryArray[ttIndex]) {
                            let roomObj = categoryArray[ttIndex];
                            
                            // Update room types
                            if (roomObj.room_type && Array.isArray(roomObj.room_type)) {
                                console.log('Room types before update (night', hotel.night, '):', roomObj.room_type);
                                
                                let roomTypeUpdated = false;
                                for (let j = 0; j < roomObj.room_type.length; j++) {
                                    let rt = roomObj.room_type[j];
                                    let parts = rt.trim().split(' ');
                                    
                                    if (parts.length >= 2) {
                                        let occupancyCode = parts[0];
                                        
                                        // Check if this is the matching occupancy
                                        let matches = false;
                                        
                                        // CRITICAL FIX: Handle adult occupancy (with or without suffix)
                                        if (occupancyCode === targetOccupancyCode) {
                                            // Check for CNB/CWB child occupancy
                                            if (suffix) {
                                                // For CNB/CWB, check if suffix matches
                                                if (parts.length >= 3 && parts[2] === suffix) {
                                                    matches = true;
                                                }
                                            } else {
                                                // For adult occupancy (1(A), 2(A), 3(A), etc.)
                                                // Check if it's NOT a child occupancy (doesn't have CNB/CWB suffix)
                                                // OR if it does have CNB/CWB but it's still adult occupancy code
                                                if (parts.length === 2) {
                                                    // No suffix - definitely adult
                                                    matches = true;
                                                } else if (parts.length >= 3) {
                                                    // Has suffix, check if it's not a child occupancy
                                                    // Adult occupancy might have CNB/CWB suffix in data, but we should still update it
                                                    matches = true;
                                                }
                                            }
                                        }
                                        
                                        if (matches) {
                                            // FIXED: For PRPN, use perNight directly (no multiplier)
                                            // For PP, multiply by occupancy multiplier
                                            let updatedPrice = isPRPN ? perNight : (perNight * multiplier);
                                            
                                            // Build the new price string
                                            let newPriceStr = occupancyCode + ' ' + updatedPrice;
                                            
                                            // Add suffix for CNB/CWB if it exists in our mapping
                                            if (suffix) {
                                                newPriceStr += ' ' + suffix;
                                            } else {
                                                // For adult, preserve any existing suffix from original data
                                                if (parts.length > 2) {
                                                    newPriceStr += ' ' + parts.slice(2).join(' ');
                                                }
                                            }
                                            
                                            roomObj.room_type[j] = newPriceStr;
                                            roomTypeUpdated = true;
                                            updated = true;
                                            console.log('Updated room type to (night', hotel.night, '):', roomObj.room_type[j], 
                                                    'Is PRPN:', isPRPN, 'Multiplier used:', multiplier);
                                            break;
                                        }
                                    }
                                }
                                
                                if (roomTypeUpdated) {
                                    // Update the hotel data for this specific night
                                    hotel.hotel_room_details = JSON.stringify(roomDetails);
                                    console.log('Updated hotel data for night', hotel.night);
                                } else {
                                    console.log('Room type not found for code (night', hotel.night, '):', targetOccupancyCode, 
                                            'Suffix:', suffix || 'none');
                                    console.log('Available room types:', roomObj.room_type);
                                    
                                    // DEBUG: Try to find what's available
                                    for (let j = 0; j < roomObj.room_type.length; j++) {
                                        let rt = roomObj.room_type[j];
                                        console.log('  - Checking:', rt, 'code:', rt.trim().split(' ')[0]);
                                    }
                                }
                            }
                        } else {
                            console.log('TT index not found or category array empty for night', hotel.night);
                        }
                        
                    } catch (e) {
                        console.error('Error processing room details for night', hotel.night, ':', e);
                    }
                }
            }
            
            if (updated) {
                // Update the hidden input with ALL changes
                $('input[name="hotel_arr"]').val(JSON.stringify(hotelData));
                console.log('SUCCESS: hotel_arr updated for all nights:', targetNights);
                
                // Log verification
                console.log('Verification - updated hotel_arr preview:', 
                    JSON.stringify(JSON.parse($('input[name="hotel_arr"]').val()).filter(h => 
                        h.hotel_id == targetHotelId && targetNights.includes(h.night)
                    ), null, 2));
            } else {
                console.log('No updates were made. Check debug logs above.');
            }

        } catch (error) {
            console.error('Error parsing hotel_arr:', error);
        }
    });

</script>

<script>   
    function autoResizeTextarea(el) {
        el.style.height = "auto";      // Reset height
        el.style.height = el.scrollHeight + "px";  // Set to content height
    }
    
    $(document).on("input", "#fremark", function () {
        autoResizeTextarea(this);
    });
    
    // For initial content (if any)
    $(document).ready(function () {
        autoResizeTextarea(document.getElementById("fremark"));
    });

</script>

<script>
    $(document).ready(function() {
        let cutoff_sitescene = '2026-04-15 00:00:00';
        let saved_last_quotation_date = "<?= $first_created_date ?? '' ?>";

        if (
            saved_last_quotation_date === '' ||
            new Date(saved_last_quotation_date) >= new Date(cutoff_sitescene)
        ) {
            
            function updateTicketCosts() {
                var ticketsByDay = {};

                // Find all ticket containers
                $('.alert.alert-dark').each(function() {
                    var $alert = $(this);

                    // Check if this is a ticket container (has ticket-row)
                    if ($alert.find('.ticket-row').length === 0) {
                        return;
                    }

                    var day = parseInt($alert.data('day'));
                    if (isNaN(day)) {
                        var parentWithDay = $alert.closest('[data-day]');
                        if (parentWithDay.length) {
                            day = parseInt(parentWithDay.data('day'));
                        } else {
                            day = 0;
                        }
                    }

                    // Get site info (adjust if needed)
                    var siteInfo = $alert.siblings('.site-info').first() ||
                                $alert.closest('div[style*="margin:0 0"]').find('.site-info').first();
                    var siteId = siteInfo ? siteInfo.data('site-id') : '';
                    var siteName = siteInfo ? siteInfo.data('site-name') :
                                $alert.closest('div[style*="margin:0 0"]').find('.txt-edit').text().trim();

                    var ticketRow = $alert.find('.ticket-row').first();

                    if (!ticketsByDay[day]) {
                        ticketsByDay[day] = { day: day, tickets: [] };
                    }

                    if (ticketRow.find('.adult_ticket').length) {
                        processIndividualTicket($alert, siteId, siteName, day, ticketsByDay);
                    } else if (ticketRow.find('.group_ticket').length) {
                        processGroupTicket($alert, siteId, siteName, day, ticketsByDay);
                    }
                });

                // Convert to array and sort
                var sitesceneCosts = [];
                var days = Object.keys(ticketsByDay).sort(function(a, b) {
                    return parseInt(a) - parseInt(b);
                });
                days.forEach(function(dayKey) {
                    sitesceneCosts.push(ticketsByDay[dayKey]);
                });

                $('#sitescene_cost').val(JSON.stringify(sitesceneCosts));

                // Calculate total child price across all tickets
                var totalChildPriceAll = 0;
                for (var d in ticketsByDay) {
                    if (ticketsByDay.hasOwnProperty(d)) {
                        for (var t of ticketsByDay[d].tickets) {
                            if (t.age_based && t.child_ranges) {
                                for (var r of t.child_ranges) {
                                    totalChildPriceAll += (r.subtotal || 0);
                                }
                            } else if (t.child_total !== undefined) {
                                totalChildPriceAll += t.child_total;
                            }
                        }
                    }
                }
                $('#hdn_final_child_ticket_price').val(totalChildPriceAll);
                console.log("Ticket costs by day:", sitesceneCosts);
            }

            function processIndividualTicket($alert, siteId, siteName, day, ticketsByDay) {
                // Find adult row (first .ticket-row.adult-row)
                var $adultRow = $alert.find('.ticket-row.adult-row').first();
                if (!$adultRow.length) return;

                var adultPrice = parseFloat($adultRow.find('.adult_ticket').val()) || 0;
                var adultCount = parseInt($adultRow.find('.adult_ticket').data('adults')) || 0;

                // Check for age-based child rows
                var $childRangeRows = $alert.find('tr.child-range-row');
                var isAgeBased = ($childRangeRows.length > 0);

                var childTotal = 0;
                var totalChildCount = 0;
                var childPriceForDisplay = 0;
                var childRangesData = [];

                if (isAgeBased) {
                    // Process each age range row
                    $childRangeRows.each(function() {
                        var $row = $(this);
                        var $cells = $row.find('td');
                        if ($cells.length < 4) return;

                        // First cell: "Age X-Y"
                        var ageRangeText = $cells.eq(0).text().trim().replace('Age ', '');
                        // Second cell: input with class child_ticket_range_price
                        var price = parseFloat($cells.eq(1).find('.child_ticket_range_price').val()) || 0;
                        // Third cell: "x N"
                        var qtyText = $cells.eq(2).text().trim();
                        var qtyMatch = qtyText.match(/x\s*(\d+)/);
                        var count = qtyMatch ? parseInt(qtyMatch[1]) : 0;
                        var subtotal = price * count;

                        // Update the total field in fourth cell
                        $cells.eq(3).find('.child_ticket_range_total').val(subtotal);

                        childTotal += subtotal;
                        totalChildCount += count;

                        childRangesData.push({
                            age_range: ageRangeText,
                            price: price,
                            count: count,
                            subtotal: subtotal
                        });
                    });
                    childPriceForDisplay = (totalChildCount > 0) ? (childTotal / totalChildCount) : 0;
                } else {
                    // Simple child ticket (single row)
                    var $childRow = $alert.find('tr.child-row');
                    if ($childRow.length) {
                        var $childInput = $childRow.find('.child_ticket');
                        if ($childInput.length) {
                            childPriceForDisplay = parseFloat($childInput.val()) || 0;
                            totalChildCount = parseInt($childInput.data('children')) || 0;
                            childTotal = childPriceForDisplay * totalChildCount;
                            $childRow.find('.child_ticket_row_total').val(childTotal);
                        }
                    }
                }

                // Guide conditions (same as before)
                var guide = "<?php echo $this->input->get('guide'); ?>";
                var totalGuests = adultCount + totalChildCount;
                var finalAdultCount = adultCount;
                var last_quotation_date = "<?php echo $this->input->get('last_quotation_date'); ?>";
                var kok_cutoff_date = '2026-03-21 16:05:00';
                if (last_quotation_date == '' || last_quotation_date > kok_cutoff_date) {
                    if (guide === "yes" && siteId == 4 && totalGuests < 2) finalAdultCount = adultCount + 1;
                } else {
                    if (guide === "yes" && siteId == 4 && totalGuests < 4) finalAdultCount = adultCount + 1;
                }
                if (guide === "yes" && siteId == 1 && totalGuests < 4) finalAdultCount = adultCount + 1;
                if (guide === "yes" && siteId == 297 && totalGuests < 6) finalAdultCount = adultCount + 1;

                var adultTotal = finalAdultCount * adultPrice;
                var totalCost = adultTotal + childTotal;
                var ticketFor = $adultRow.find('td').eq(0).text().trim();
                $adultRow.find('.adult_ticket_row_total').val(adultTotal);

                var ticketObj = {
                    ticket_type: 'individual',
                    ticket_for: ticketFor,
                    price: adultPrice,
                    adult_count: adultCount,
                    adult_total: adultTotal,
                    total: totalCost,
                    sitescene: siteName,
                    site_id: siteId ? siteId.toString() : '',
                    age_based: isAgeBased
                };

                if (isAgeBased) {
                    ticketObj.child_ranges = childRangesData;
                } else {
                    ticketObj.child_price = childPriceForDisplay;
                    ticketObj.child_count = totalChildCount;
                    ticketObj.child_total = childTotal;
                }

                ticketsByDay[day].tickets.push(ticketObj);
            }
            
            // Helper to collect detailed range data (optional, for debugging or later use)
            function collectChildRanges(row) {
                var ranges = [];
                row.find('.child-range-row').each(function() {
                    var $rangeRow = $(this);
                    var ageText = $rangeRow.find('.col-md-6').text().trim(); // e.g., "Age 0-6"
                    var price = parseFloat($rangeRow.find('.child_ticket_range_price').val()) || 0;
                    var countText = $rangeRow.find('.col-md-1').text().trim();
                    var countMatch = countText.match(/x\s*(\d+)/);
                    var count = countMatch ? parseInt(countMatch[1]) : 0;
                    var subtotal = price * count;
                    ranges.push({
                        age_range: ageText.replace('Age ', ''),
                        price: price,
                        count: count,
                        subtotal: subtotal
                    });
                });
                return ranges;
            }
            
            function processGroupTicket(row, siteId, siteName, day, ticketsByDay) {
                var groupPrice = parseFloat(row.find('.group_ticket').val()) || 0;
                var groupCount = parseInt(row.find('.group_count').val()) || 0;
                var totalCost = groupPrice * groupCount;
                var groupSize = parseInt(row.find('.group_ticket').data('group-size')) || 0;
                var ticketFor = row.find('.col-md-3 span').text().trim();
                
                // Update display field
                row.find('.ticket_total').val(totalCost);
                
                ticketsByDay[day].tickets.push({
                    ticket_type: 'group',
                    ticket_for: ticketFor,
                    price: groupPrice,
                    group_size: groupSize,
                    group_count: groupCount,
                    adult_total: totalCost,
                    child_total: 0,
                    total: totalCost,
                    sitescene: siteName,
                    site_id: siteId ? siteId.toString() : ''
                });
            }
            
            // Event handlers – include changes on age-based child price inputs
            $(document).on('change keyup', '.adult_ticket, .child_ticket, .group_ticket, .group_count, .child_ticket_range_price', function() {
                updateTicketCosts();
            });

        } else {

            function updateTicketCosts() {
                var ticketsByDay = {}; // Object to group tickets by day
                
                // Find all ticket containers
                $('.alert.alert-dark').each(function() {
                    var $alert = $(this);
                    
                    // Check if this is a ticket container (has ticket-row)
                    if ($alert.find('.ticket-row').length === 0) {
                        return; // Skip if not a ticket container
                    }
                    
                    // Get day from data-day attribute
                    var day = parseInt($alert.data('day'));
                    if (isNaN(day)) {
                        // Try to find day from parent elements
                        var parentWithDay = $alert.closest('[data-day]');
                        if (parentWithDay.length) {
                            day = parseInt(parentWithDay.data('day'));
                        } else {
                            day = 0; // Default to day 0
                        }
                    }
                    
                    // Get site information
                    var siteInfo = $alert.siblings('.site-info').first() || 
                                $alert.closest('div[style*="margin:0 0"]').find('.site-info').first();
                    
                    var siteId = siteInfo ? siteInfo.data('site-id') : '';
                    var siteName = siteInfo ? siteInfo.data('site-name') : 
                                $alert.closest('div[style*="margin:0 0"]').find('.txt-edit').text().trim();
                    
                    var ticketRow = $alert.find('.ticket-row').first();
                    
                    if (!ticketsByDay[day]) {
                        ticketsByDay[day] = {
                            day: day,
                            tickets: []
                        };
                    }
                    
                    if (ticketRow.find('.adult_ticket').length) {
                        // Individual ticket calculation
                        processIndividualTicket(ticketRow, siteId, siteName, day, ticketsByDay);
                    } else if (ticketRow.find('.group_ticket').length) {
                        // Group ticket calculation
                        processGroupTicket(ticketRow, siteId, siteName, day, ticketsByDay);
                    }
                });
                
                // Convert to array and sort
                var sitesceneCosts = [];
                var days = Object.keys(ticketsByDay).sort(function(a, b) {
                    return parseInt(a) - parseInt(b);
                });
                
                days.forEach(function(dayKey) {
                    sitesceneCosts.push(ticketsByDay[dayKey]);
                });
                
                // Store in hidden field
                $('#sitescene_cost').val(JSON.stringify(sitesceneCosts));
                console.log("Ticket costs by day:", sitesceneCosts);
            }
        
            function processIndividualTicket(row, siteId, siteName, day, ticketsByDay) {
                var adultPrice = parseFloat(row.find('.adult_ticket').val()) || 0;
                var adultCount = parseInt(row.find('.adult_ticket').data('adults')) || 0;
                
                var childPrice = 0;
                var childCount = 0;
                var childTicketInput = row.find('.child_ticket');
                if (childTicketInput.length) {
                    childPrice = parseFloat(childTicketInput.val()) || 0;
                    childCount = parseInt(childTicketInput.data('children')) || 0;
                }
                
                // Apply guide conditions
                var guide = "<?php echo $this->input->get('guide'); ?>";
                var totalGuests = adultCount + childCount;
                
                var finalAdultCount = adultCount;
                // if (guide === "yes" && (siteId === 1 || siteId === 4) && totalGuests < 4) {
                //     finalAdultCount = adultCount + 1;
                // }
                
                var last_quotation_date = "<?php echo $this->input->get('last_quotation_date'); ?>";
                var kok_cutoff_date = '2026-03-21 16:05:00';

                if(last_quotation_date =='' || last_quotation_date > kok_cutoff_date)
                {
                    if (guide === "yes" && siteId === 4 && totalGuests < 2) {
                        finalAdultCount = adultCount + 1;
                    }
                }
                else
                {
                    if (guide === "yes" && siteId === 4 && totalGuests < 4) {
                        finalAdultCount = adultCount + 1;
                    }
                }

                if (guide === "yes" && siteId === 1 && totalGuests < 4) {
                    finalAdultCount = adultCount + 1;
                }
            
                
                if (guide === "yes" && siteId === 297 && totalGuests < 6) {
                    finalAdultCount = adultCount + 1;
                }
                
                // Calculate totals
                var adultTotal = finalAdultCount * adultPrice;
                var childTotal = childCount * childPrice;
                var totalCost = adultTotal + childTotal;
                
                var ticketFor = row.find('.col-md-3 span').text().trim();
                
                // Update display fields
                row.find('.adult_ticket_row_total').val(adultTotal);
                if (childTicketInput.length) {
                    row.find('.child_ticket_row_total').val(childTotal);
                }
                
                ticketsByDay[day].tickets.push({
                    ticket_type: 'individual',
                    ticket_for: ticketFor,
                    price: adultPrice,
                    child_price: childPrice,
                    adult_count: finalAdultCount,
                    child_count: childCount,
                    adult_total: adultTotal,
                    child_total: childTotal,
                    total: totalCost,
                    sitescene: siteName,
                    site_id: siteId ? siteId.toString() : ''
                });
            }
            
            function processGroupTicket(row, siteId, siteName, day, ticketsByDay) {
                var groupPrice = parseFloat(row.find('.group_ticket').val()) || 0;
                var groupCount = parseInt(row.find('.group_count').val()) || 0;
                var totalCost = groupPrice * groupCount;
                var groupSize = parseInt(row.find('.group_ticket').data('group-size')) || 0;
                var ticketFor = row.find('.col-md-3 span').text().trim();
                
                // Update display field
                row.find('.ticket_total').val(totalCost);
                
                ticketsByDay[day].tickets.push({
                    ticket_type: 'group',
                    ticket_for: ticketFor,
                    price: groupPrice,
                    group_size: groupSize,
                    group_count: groupCount,
                    adult_total: totalCost,
                    child_total: 0,
                    total: totalCost,
                    sitescene: siteName,
                    site_id: siteId ? siteId.toString() : ''
                });
            }
            
            // Event handlers
            $(document).on('change keyup', '.adult_ticket, .child_ticket, .group_ticket, .group_count', function() {
                updateTicketCosts();
            });

        }
        
        // Initialize
        setTimeout(updateTicketCosts, 500);
    });
  
    // ==================== ENTRANCE GROUP PRICE HANDLERS ====================
    // Update group total when group price changes
    $(document).on('input', '.entrance_group_price', function() {
        var row = $(this).data('row');
        var price = parseFloat($(this).val()) || 0;
        var count = parseFloat($('.entrance_group_count[data-row="'+row+'"]').val()) || 0;
        $('.entrance_group_total[data-row="'+row+'"]').val(price * count);
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });
    
    // Update group total when number of groups changes
    $(document).on('input', '.entrance_group_count', function() {
        var row = $(this).data('row');
        var count = parseFloat($(this).val()) || 0;
        var price = parseFloat($('.entrance_group_price[data-row="'+row+'"]').val()) || 0;
        $('.entrance_group_total[data-row="'+row+'"]').val(price * count);
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });
    
    // ==================== INDIVIDUAL ENTRANCE HANDLERS (UPDATED) ====================
    $(document).on('input', '.entrance_adult_price', function() {
        var row = $(this).data('row');
        var price = parseFloat($(this).val()) || 0;
        var count = parseFloat($('.entrance_adults_count[data-row="'+row+'"]').val()) || 0;
        $('.entrance_adult_total[data-row="'+row+'"]').val(price * count);
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });
    
    $(document).on('input', '.entrance_child_price', function() {
        var row = $(this).data('row');
        var price = parseFloat($(this).val()) || 0;
        var count = parseFloat($('.entrance_children_count[data-row="'+row+'"]').val()) || 0;
        $('.entrance_child_total[data-row="'+row+'"]').val(price * count);
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });

    // ==================== AGE-BASED CHILD HANDLERS ====================
    $(document).on('input', '.entrance_child_age_price', function() {
        console.log('Age price changed');
        var row = $(this).data('row');
        var price = parseFloat($(this).val()) || 0;
        var count = parseFloat($('.entrance_child_age_count[data-row="'+row+'"]').val()) || 0;
        var total = price * count;
        $('.entrance_child_age_total[data-row="'+row+'"]').val(total);
        console.log('Age row total:', total);
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });

    // ==================== GRAND TOTALS (UPDATED) ====================
    function updateEntranceGrandTotals() {
        var adultTotal = 0;
        var childTotal = 0;      // simple child totals
        var childAgeTotal = 0;    // age‑based child totals
        var groupTotal = 0;

        // Sum adult totals
        $('.entrance_adult_total').each(function() {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) adultTotal += val;
        });

        // Sum simple child totals
        $('.entrance_child_total').each(function() {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) childTotal += val;
        });

        // Sum age‑based child totals
        $('.entrance_child_age_total').each(function() {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) childAgeTotal += val;
        });

        // Sum group totals
        $('.entrance_group_total').each(function() {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) groupTotal += val;
        });

        var combinedChildTotal = childTotal + childAgeTotal;

        console.log('Totals: adult=' + adultTotal + ', child=' + combinedChildTotal + ', group=' + groupTotal);

        // Update UI fields – change these IDs to match your actual elements
        $('#entrance_adult_total').val(adultTotal.toFixed(0));
        $('#entrance_child_total').val(combinedChildTotal.toFixed(0));
        $('#entrance_group_total').val(groupTotal.toFixed(0));
        $('#entrance_total').val((adultTotal + combinedChildTotal + groupTotal).toFixed(0));
    }

    // ==================== JSON GENERATION (UPDATED) ====================
    function generateEntranceDataJson() {
        var entranceData = [];
        var dayMap = {};

        // Collect all unique main row IDs (from adult or group price elements)
        var mainRowIds = new Set();
        $('.entrance_adult_price').each(function() { mainRowIds.add($(this).data('row')); });
        $('.entrance_group_price').each(function() { mainRowIds.add($(this).data('row')); });

        console.log('Main rows found:', mainRowIds.size);

        mainRowIds.forEach(function(mainRow) {
            var $adultElem = $('.entrance_adult_price[data-row="'+mainRow+'"]');
            var $groupElem = $('.entrance_group_price[data-row="'+mainRow+'"]');
            var $elem = $adultElem.length ? $adultElem : $groupElem;

            if (!$elem.length) return;

            var day = $elem.data('day');
            var siteId = $elem.data('site-id');
            var entranceId = $elem.data('entrance-id');
            var entranceName = $elem.data('entrance');
            var isGroup = $('.entrance_group_price[data-row="'+mainRow+'"]').length > 0;

            var entranceItem = {
                entrance_id: entranceId,
                entrance_name: entranceName,
                site_id: siteId,
                is_group: isGroup
            };

            if (isGroup) {
                entranceItem.group_price = parseFloat($('.entrance_group_price[data-row="'+mainRow+'"]').val()) || 0;
                entranceItem.group_count = parseFloat($('.entrance_group_count[data-row="'+mainRow+'"]').val()) || 0;
                entranceItem.group_total = parseFloat($('.entrance_group_total[data-row="'+mainRow+'"]').val()) || 0;
                entranceItem.persons_per_group = parseInt($('.entrance_group_price[data-row="'+mainRow+'"]').data('group-size')) || 0;
            } else {
                // Adult data
                entranceItem.adult_price = parseFloat($('.entrance_adult_price[data-row="'+mainRow+'"]').val()) || 0;
                entranceItem.adult_count = parseFloat($('.entrance_adults_count[data-row="'+mainRow+'"]').val()) || 0;
                entranceItem.adult_total = parseFloat($('.entrance_adult_total[data-row="'+mainRow+'"]').val()) || 0;

                // Check for simple child pricing
                var $childPriceElem = $('.entrance_child_price[data-row="'+mainRow+'"]');
                if ($childPriceElem.length) {
                    entranceItem.child_price = parseFloat($childPriceElem.val()) || 0;
                    entranceItem.child_count = parseFloat($('.entrance_children_count[data-row="'+mainRow+'"]').val()) || 0;
                    entranceItem.child_total = parseFloat($('.entrance_child_total[data-row="'+mainRow+'"]').val()) || 0;
                } else {
                    // Age-based child pricing
                    var childAgeRows = [];
                    $('.entrance_child_age_price').each(function() {
                        var row = $(this).data('row');
                        if (row.indexOf(mainRow + '_child_') === 0) {
                            var ageFrom = $(this).data('age-from');
                            var ageTo = $(this).data('age-to');
                            var ageRangeId = $(this).data('age-range-id');
                            var price = parseFloat($(this).val()) || 0;
                            var count = parseFloat($('.entrance_child_age_count[data-row="'+row+'"]').val()) || 0;
                            var total = parseFloat($('.entrance_child_age_total[data-row="'+row+'"]').val()) || 0;
                            childAgeRows.push({
                                age_range_id: ageRangeId,
                                age_from: ageFrom,
                                age_to: ageTo,
                                price: price,
                                count: count,
                                total: total
                            });
                        }
                    });
                    if (childAgeRows.length) {
                        entranceItem.child_age_ranges = childAgeRows;
                    }
                }
            }

            if (!dayMap[day]) {
                dayMap[day] = { day: day, entrances: [] };
            }
            dayMap[day].entrances.push(entranceItem);
        });

        entranceData = Object.keys(dayMap)
            .sort(function(a, b) { return parseInt(a) - parseInt(b); })
            .map(function(key) { return dayMap[key]; });

        var jsonString = JSON.stringify(entranceData);
        console.log('Generated JSON:', jsonString);
        $('#entrance_data_json').val(jsonString);
        // triggerMarginTableLoad(); // Uncomment if needed
    }

    // ==================== INITIALIZATION ====================
    $(document).ready(function() {
        updateEntranceGrandTotals();
        generateEntranceDataJson();
    });

$(document).ready(function() {
    function recalcDriverTotals() {
        // 1. For each driver row, calculate row total and update driver-total field
        $('.driver-price, .driver-qty').off('input').on('input', function() {
            var $row = $(this).closest('.row'); // the row containing price and qty inputs
            var day = $(this).data('day');
            var index = $(this).data('index');

            // Find the three price inputs in this row (same day+index)
            var $food = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(0);
            var $acc = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(1);
            var $charge = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(2);
            var $qty = $('.driver-qty[data-day="'+day+'"][data-index="'+index+'"]');
            var $total = $('.driver-total[data-day="'+day+'"][data-index="'+index+'"]');

            var food = parseFloat($food.val()) || 0;
            var acc = parseFloat($acc.val()) || 0;
            var charge = parseFloat($charge.val()) || 0;
            var qty = parseFloat($qty.val()) || 0;

            var rowTotal = (food + acc + charge) * qty;
            $total.val(rowTotal.toFixed(0));

            var dayTotal = 0;
            $('.driver-total[data-day="'+day+'"]').each(function() {
                dayTotal += parseFloat($(this).val()) || 0;
            });
            $('.driver-day-total[data-day="'+day+'"]').val(dayTotal.toFixed(0));

            var grandTotal = 0;
            $('.driver-day-total').each(function() {
                grandTotal += parseFloat($(this).val()) || 0;
            });
            $('#driver_grand_total').val(grandTotal.toFixed(0));

             var driverData = collectDriverData(); // We'll define this next
            $('#driver_data_json').val(JSON.stringify(driverData));
        });

        // Trigger once on page load to set initial totals
        $('.driver-price').first().trigger('input');
        
    }

    recalcDriverTotals();
    
});

function collectDriverData() {
    var driverData = [];

    $('.driver-price[data-day]').each(function() {
        var day = $(this).data('day');
        var index = $(this).data('index');

        var exists = driverData.some(item => item.day === day && item.index === index);
        if (!exists) 
        {
            var $food   = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(0);
            var $acc    = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(1);
            var $charge = $('.driver-price[data-day="'+day+'"][data-index="'+index+'"]').eq(2);
            var $qty    = $('.driver-qty[data-day="'+day+'"][data-index="'+index+'"]');
            var $total  = $('.driver-total[data-day="'+day+'"][data-index="'+index+'"]');

            driverData.push({
                day: parseInt(day),
                index: parseInt(index),
                food: parseFloat($food.val()) || 0,
                accomodation: parseFloat($acc.val()) || 0,
                guide_charge: parseFloat($charge.val()) || 0,
                qty: parseFloat($qty.val()) || 0,
                total: parseFloat($total.val()) || 0
            });
        }
    });

    return driverData;
}    
</script>
<script>
 $(document).ready(function() {
	    
	     $("#btn-email-body").on("click", function(event) {
            event.preventDefault();

            let myForm = document.getElementById("frm-timeline");
            var data = new FormData(myForm);

            var hotelCosting = $('#hotel_costing_category_wise').val();
            var transport = parseFloat($('#final_transport').val()) || 0;
            var ticketAdult = parseFloat($('#hdn_final_ticket_price').val()) || 0;
            var ticketGroup = parseFloat($('#hdn_final_group_ticket_price').val()) || 0;
            var ticketChild = parseFloat($('#hdn_final_child_ticket_price').val()) || 0;
            var activitiesAdult = parseFloat($('#all_day_activities_total').val()) || 0;
            var activitiesChild = parseFloat($('#all_day_child_activities_total').val()) || 0;
            var activitiesGroup = parseFloat($('#hdn_group_activity_total').val()) || 0;
            var mandatoryTotal = parseFloat($('#hdn_mandatory_grand_total').val()) || 0;
            var child_mandatoryTotal = parseFloat($('#child_mandatory_grand_total').val()) || 0;
            
            var guideTotal = parseFloat($('#hdn_guide_grand_total').val()) || 0;
            var discount_bundle_price = parseFloat($('#discount_bundle_price').val()) || 0;
            var meal_total = parseFloat($('.grandTotalMeal').val()) || 0;
            var child_meal_total = parseFloat($('.childMealCost').val()) || 0;
            var final_transport = transport - discount_bundle_price;
            var train_adult_price = parseFloat($('#train_adult_price').val()) || 0;
            var train_child_price = parseFloat($('#train_child_price').val()) || 0;
            
            var driver_grand_total = parseFloat($('#driver_grand_total').val()) || 0;
            var entrance_group_total = parseFloat($('#entrance_group_total').val()) || 0;
            var entrance_child_total = parseFloat($('#entrance_child_total').val()) || 0;
            var entrance_adult_total = parseFloat($('#entrance_adult_total').val()) || 0;

            var db_total = parseFloat($('#saved_overall_amout').val()) || 0;

            var hotelTotal = 0;
            if (hotelCosting) {
                try {
                    var hotelData = JSON.parse(hotelCosting);

                    // Function to recursively extract and sum numeric values
                    function sumNumericValues(obj) {
                        var total = 0;
                        if (typeof obj === 'object' && obj !== null) {
                            Object.values(obj).forEach(function(value) {
                    
                                if (Array.isArray(value)) {
                                    value.forEach(function(item) {
                                        if (typeof item === 'string' && item.includes('__')) {
                                            var parts = item.split('__');
                                            var numValue = parseFloat(parts[parts.length - 1]);
                                            if (!isNaN(numValue)) {
                                                total += numValue;
                                            }
                                        }
                                    });
                                }
                    
                                else if (typeof value === 'object') {
                                    total += sumNumericValues(value);
                                }
                    
                                else if (typeof value === 'string' && value.includes('__')) {
                                    var parts = value.split('__');
                                    var numValue = parseFloat(parts[parts.length - 1]);
                                    if (!isNaN(numValue)) {
                                        total += numValue;
                                    }
                                }
                    
                            });
                        }

                        return total;
                    }

                    hotelTotal = sumNumericValues(hotelData);

                } catch(e) {
                    console.error('Error parsing hotel JSON:', e);
                }
            }

            var overall_amount = hotelTotal + final_transport + ticketAdult + ticketGroup + ticketChild + activitiesAdult + activitiesChild + activitiesGroup + mandatoryTotal + guideTotal + meal_total + train_child_price + train_adult_price + + driver_grand_total + entrance_group_total + entrance_child_total + entrance_adult_total + child_mandatoryTotal + child_meal_total;
            window.pendingEmailBodyData = data;
            // Check if amounts are different
            if (overall_amount !== db_total) {
                // Show confirmation popup
                showPriceDifferencePopup(db_total, overall_amount);
            } else {
                // Amounts are equal, directly save quotation
                // saveQuotation();
                // redirectToEmailBody(data);
                saveQuotation(function() {
                    if (window.lastSavedQuoteId) {
                        // Add quote_id to BOTH data objects
                        data.set('quote_id', window.lastSavedQuoteId);
                        window.pendingEmailBodyData.set('quote_id', window.lastSavedQuoteId);
                        console.log("Added quote_id to data:", window.lastSavedQuoteId);
                    }
                    redirectToEmailBody(data);
                });
            }
        });

        $("#btn-email-body-preview").on("click", function(event) 
        {
            event.preventDefault(); // Prevent default anchor behavior

            let myForm = document.getElementById("frm-timeline");
            var data = new FormData(myForm);

            // Add CKEditor and other fields like in your button handler
            data.set('inclusions', CKEDITOR.instances["inclusions"].getData());
            data.set('exclusions', CKEDITOR.instances["exclusions"].getData());
            data.set('important_notes', CKEDITOR.instances["important_notes"].getData());
            data.set('cancellation_policy', CKEDITOR.instances["cancellation_policy"].getData());
            data.set('origin_city', $("#origin_city").val());
            data.set('arrival_city', $("#arrival_city").val());
            data.set('arrival_airline', $("#arrival_airline").val());
            data.set('arrival_time', $("#arrival_time").val());
            data.set('departure_city', $("#departure_city").val());
            data.set('departing_airline', $("#departing_airline").val());
            data.set('departing_time', $("#departing_time").val());
            data.set('airport_pick_drop', $("#airport_pick_drop").val());
            data.set('mandatory_services', $("#mandatory_services").val());
            data.set('driver_cum_guide', $("#driver_cum_guide").val());
            data.set('guideyes', $("#guideyes").val());
            data.set('vehicless', $("#vehicless").val());
            data.set('roe', $("#roe").val());
            data.set('agent_name', $("#agent_name").val());
            data.set('fremark', $("#fremark").val());
            data.set('final_toll_price', $("#final_toll_price").val());
            data.set('early_checkin', $("#early_checkin").val());
            data.set('luggage_vehicle', $("#luggage_vehicle").val());
            data.set('saved_created_date', $(".saved_created_date").val());
            data.set('transportationData', $("#transportationData").val());
            data.set('daywise_transfer_data', $(".daywise_transfer_data").val());
            data.set('routewise_transfer_data', $(".routewise_transfer_data").val());
            
            if($("#hotel_total").length > 0){
                data.set('hotel_total',$("#hotel_total").val());
            }else{ data.set('hotel_total','0'); }

            if($("#hotel_total_1").length > 0){
                data.set('hotel_total_1',$("#hotel_total_1").val());
            }else{ data.set('hotel_total_1','0'); }

            if($("#hotel_total_2").length > 0){
                data.set('hotel_total_2',$("#hotel_total_2").val());
            }else{ data.set('hotel_total_2','0'); }

            if($("#hotel_names_1").length > 0){
                data.set('hotel_names_1',$("#hotel_names_1").val());
            }else{ data.set('hotel_names_1',''); }

            if($("#hotel_names_2").length > 0){
                data.set('hotel_names_2',$("#hotel_names_2").val());
            }else{ data.set('hotel_names_2',''); }

            if($("#hdn_guide_grand_total").length > 0){
                data.set('hdn_guide_grand_total',$("#hdn_guide_grand_total").val());
            }else{ data.set('hdn_guide_grand_total',''); }

            if($("#hotel_nights").length > 0){
                data.set('hotel_nights',$("#hotel_nights").val());
            }else{ data.set('hotel_nights',''); }

            if($("#hdn_mandatory_grand_total").length > 0){
                data.set('hdn_mandatory_grand_total',$("#hdn_mandatory_grand_total").val());
            }else{ data.set('hdn_mandatory_grand_total',''); }
            
            if($("#child_mandatory_grand_total").length > 0){
                data.set('child_mandatory_grand_total',$("#child_mandatory_grand_total").val());
            }else{ data.set('child_mandatory_grand_total',''); }

            if($("#final_transport").length > 0){
                data.set('final_transport',$("#final_transport").val());
            }else{ data.set('final_transport',''); }

            if($("#discount_bundle_price").length > 0){
                data.set('discount_bundle_price',$("#discount_bundle_price").val());
            }else{ data.set('discount_bundle_price',''); }

            if($("#hdn_final_ticket_price").length > 0){
                data.set('hdn_final_ticket_price',$("#hdn_final_ticket_price").val());
            }else{ data.set('hdn_final_ticket_price',''); }

            if($("#all_day_activities_total").length > 0){
                data.set('all_day_activities_total',$("#all_day_activities_total").val());
            }else{ data.set('all_day_activities_total',''); }

            if($("#hdn_final_group_ticket_price").length > 0){
                data.set('hdn_final_group_ticket_price',$("#hdn_final_group_ticket_price").val());
            }else{ data.set('hdn_final_group_ticket_price',''); }

            if($("#all_day_child_activities_total").length > 0){
                data.set('all_day_child_activities_total',$("#all_day_child_activities_total").val());
            }else{ data.set('all_day_child_activities_total',''); }

            if($("#hdn_group_activity_total").length > 0){
                data.set('hdn_group_activity_total',$("#hdn_group_activity_total").val());
            }else{ data.set('hdn_group_activity_total',''); }

            if($("#hdn_final_child_ticket_price").length > 0){
                data.set('hdn_final_child_ticket_price',$("#hdn_final_child_ticket_price").val());
            }else{ data.set('hdn_final_child_ticket_price',''); }
            
            if($("#entrance_group_total").length > 0){
                data.set('entrance_group_total',$("#entrance_group_total").val());
            }else{ data.set('entrance_group_total',''); }

            if($("#entrance_adult_total").length > 0){
                data.set('entrance_adult_total',$("#entrance_adult_total").val());
            }else{ data.set('entrance_adult_total',''); }

            if($("#entrance_child_total").length > 0){
                data.set('entrance_child_total',$("#entrance_child_total").val());
            }else{ data.set('entrance_child_total',''); }
            
            if($("#driver_grand_total").length > 0){
                data.set('driver_grand_total',$("#driver_grand_total").val());
            }else{ data.set('driver_grand_total',''); }

            if($(".grandTotalMeal").length > 0){
                data.set('grandTotalMeal',$(".grandTotalMeal").val());
            }else{ data.set('grandTotalMeal',''); }

            if($("#meal_type_daywise_price").length > 0){
                data.set('meal_type_daywise_price',$("#meal_type_daywise_price").val());
            }else{ data.set('meal_type_daywise_price',''); }
            
            if($("#entertainment_daywise_data").length > 0){
                data.set('entertainment_daywise_data',$("#entertainment_daywise_data").val());
            }else{ data.set('entertainment_daywise_data',''); }

            if($("#hotel_costing_category_wise").length > 0){
                data.set('hotel_costing_category_wise',$("#hotel_costing_category_wise").val());
            }else{ data.set('hotel_costing_category_wise',''); }

            if($("#hotel_costing_category_wise_child").length > 0){
                data.set('hotel_costing_category_wise_child',$("#hotel_costing_category_wise_child").val());
            }else{ data.set('hotel_costing_category_wise_child',''); }

            if($("#hotel_costing_category_wise_child_cwb").length > 0){
                data.set('hotel_costing_category_wise_child_cwb',$("#hotel_costing_category_wise_child_cwb").val());
            }else{ data.set('hotel_costing_category_wise_child_cwb',''); }

            if($("#hotel_cnb_per_person").length > 0){
                data.set('hotel_cnb_per_person',$("#hotel_cnb_per_person").val());
            }else{ data.set('hotel_cnb_per_person',''); }

            if($("#hotel_cwb_per_person").length > 0){
                data.set('hotel_cwb_per_person',$("#hotel_cwb_per_person").val());
            }else{ data.set('hotel_cwb_per_person',''); }

            if($("#hotel_names_category_wise").length > 0){
                data.set('hotel_names_category_wise',$("#hotel_names_category_wise").val());
            }else{ data.set('hotel_names_category_wise',''); }

            if($("#hotel_room_category_names_wise").length > 0){
                data.set('hotel_room_category_names_wise',$("#hotel_room_category_names_wise").val());
            }else{ data.set('hotel_room_category_names_wise',''); }
            
            if($("#train_child_price").length > 0){
                data.set('train_child_price',$("#train_child_price").val());
            }else{ data.set('train_child_price',''); }

            if($("#train_adult_price").length > 0){
                data.set('train_adult_price',$("#train_adult_price").val());
            }else{ data.set('train_adult_price',''); }
            
            if($("#entrance_data_json").length > 0){
                data.set('entrance_data_json',$("#entrance_data_json").val());
            }else{ data.set('entrance_data_json',''); }

            const markupData = collectMarkupValues();

            data.set('reduced_margins', JSON.stringify(markupData.reduced_margins));
            data.set('reduced_land_margins', JSON.stringify(markupData.reduced_land_margins));
            // Create a temporary form to submit normally (for page redirect)
            var tempForm = document.createElement("form");
            tempForm.action = "<?php echo site_url('admin/quotation/get_email_body?email=preview'); ?>";
            tempForm.method = "POST";
            tempForm.target = "_blank";

            // Append all FormData to this form
            data.forEach((value, key) => {
                var input = document.createElement("input");
                input.type = "hidden";
                input.name = key;
                input.value = value;
                tempForm.appendChild(input);
            });

            document.body.appendChild(tempForm);
            tempForm.submit();
        });
        
         // Function to redirect to email body page
        function redirectToEmailBody(data) 
        {
            var quoteId = data.get('quote_id');
            if (!quoteId && window.lastSavedQuoteId) {
                data.set('quote_id', window.lastSavedQuoteId);
                console.log("Added missing quote_id to data:", window.lastSavedQuoteId);
            }
            // Add CKEditor and other fields like in your button handler
            data.set('inclusions', CKEDITOR.instances["inclusions"].getData());
            data.set('exclusions', CKEDITOR.instances["exclusions"].getData());
            data.set('important_notes', CKEDITOR.instances["important_notes"].getData());
            data.set('cancellation_policy', CKEDITOR.instances["cancellation_policy"].getData());
            data.set('origin_city', $("#origin_city").val());
            data.set('arrival_city', $("#arrival_city").val());
            data.set('arrival_airline', $("#arrival_airline").val());
            data.set('arrival_time', $("#arrival_time").val());
            data.set('departure_city', $("#departure_city").val());
            data.set('departing_airline', $("#departing_airline").val());
            data.set('departing_time', $("#departing_time").val());
            data.set('airport_pick_drop', $("#airport_pick_drop").val());
            data.set('mandatory_services', $("#mandatory_services").val());
            data.set('driver_cum_guide', $("#driver_cum_guide").val());
            data.set('guideyes', $("#guideyes").val());
            data.set('vehicless', $("#vehicless").val());
            data.set('roe', $("#roe").val());
            data.set('agent_name', $("#agent_name").val());
            data.set('fremark', $("#fremark").val());
            data.set('final_toll_price', $("#final_toll_price").val());
            data.set('early_checkin', $("#early_checkin").val());
            data.set('luggage_vehicle', $("#luggage_vehicle").val());
            data.set('saved_created_date', $(".saved_created_date").val());
            data.set('transportationData', $("#transportationData").val());
            data.set('daywise_transfer_data', $(".daywise_transfer_data").val());
            data.set('routewise_transfer_data', $(".routewise_transfer_data").val());

            if($("#hotel_total").length > 0){
                data.set('hotel_total',$("#hotel_total").val());
            }else{ data.set('hotel_total','0'); }

            if($("#hotel_total_1").length > 0){
                data.set('hotel_total_1',$("#hotel_total_1").val());
            }else{ data.set('hotel_total_1','0'); }

            if($("#hotel_total_2").length > 0){
                data.set('hotel_total_2',$("#hotel_total_2").val());
            }else{ data.set('hotel_total_2','0'); }

            if($("#hotel_names_1").length > 0){
                data.set('hotel_names_1',$("#hotel_names_1").val());
            }else{ data.set('hotel_names_1',''); }

            if($("#hotel_names_2").length > 0){
                data.set('hotel_names_2',$("#hotel_names_2").val());
            }else{ data.set('hotel_names_2',''); }

            if($("#hdn_guide_grand_total").length > 0){
                data.set('hdn_guide_grand_total',$("#hdn_guide_grand_total").val());
            }else{ data.set('hdn_guide_grand_total',''); }

            if($("#hotel_nights").length > 0){
                data.set('hotel_nights',$("#hotel_nights").val());
            }else{ data.set('hotel_nights',''); }

            if($("#hdn_mandatory_grand_total").length > 0){
                data.set('hdn_mandatory_grand_total',$("#hdn_mandatory_grand_total").val());
            }else{ data.set('hdn_mandatory_grand_total',''); }
            
            if($("#child_mandatory_grand_total").length > 0){
                data.set('child_mandatory_grand_total',$("#child_mandatory_grand_total").val());
            }else{ data.set('child_mandatory_grand_total',''); }

            if($("#final_transport").length > 0){
                data.set('final_transport',$("#final_transport").val());
            }else{ data.set('final_transport',''); }

            if($("#discount_bundle_price").length > 0){
                data.set('discount_bundle_price',$("#discount_bundle_price").val());
            }else{ data.set('discount_bundle_price',''); }

            if($("#hdn_final_ticket_price").length > 0){
                data.set('hdn_final_ticket_price',$("#hdn_final_ticket_price").val());
            }else{ data.set('hdn_final_ticket_price',''); }

            if($("#all_day_activities_total").length > 0){
                data.set('all_day_activities_total',$("#all_day_activities_total").val());
            }else{ data.set('all_day_activities_total',''); }

            if($("#hdn_final_group_ticket_price").length > 0){
                data.set('hdn_final_group_ticket_price',$("#hdn_final_group_ticket_price").val());
            }else{ data.set('hdn_final_group_ticket_price',''); }

            if($("#all_day_child_activities_total").length > 0){
                data.set('all_day_child_activities_total',$("#all_day_child_activities_total").val());
            }else{ data.set('all_day_child_activities_total',''); }

            if($("#hdn_group_activity_total").length > 0){
                data.set('hdn_group_activity_total',$("#hdn_group_activity_total").val());
            }else{ data.set('hdn_group_activity_total',''); }

            if($("#hdn_final_child_ticket_price").length > 0){
                data.set('hdn_final_child_ticket_price',$("#hdn_final_child_ticket_price").val());
            }else{ data.set('hdn_final_child_ticket_price',''); }
            
            if($("#entrance_group_total").length > 0){
                data.set('entrance_group_total',$("#entrance_group_total").val());
            }else{ data.set('entrance_group_total',''); }

            if($("#entrance_adult_total").length > 0){
                data.set('entrance_adult_total',$("#entrance_adult_total").val());
            }else{ data.set('entrance_adult_total',''); }

            if($("#entrance_child_total").length > 0){
                data.set('entrance_child_total',$("#entrance_child_total").val());
            }else{ data.set('entrance_child_total',''); }
            
            if($("#driver_grand_total").length > 0){
                data.set('driver_grand_total',$("#driver_grand_total").val());
            }else{ data.set('driver_grand_total',''); }

            if($(".grandTotalMeal").length > 0){
                data.set('grandTotalMeal',$(".grandTotalMeal").val());
            }else{ data.set('grandTotalMeal',''); }

            if($("#meal_type_daywise_price").length > 0){
                data.set('meal_type_daywise_price',$("#meal_type_daywise_price").val());
            }else{ data.set('meal_type_daywise_price',''); }
            
            if($("#entertainment_daywise_data").length > 0){
                data.set('entertainment_daywise_data',$("#entertainment_daywise_data").val());
            }else{ data.set('entertainment_daywise_data',''); }

            if($("#hotel_costing_category_wise").length > 0){
                data.set('hotel_costing_category_wise',$("#hotel_costing_category_wise").val());
            }else{ data.set('hotel_costing_category_wise',''); }

            if($("#hotel_costing_category_wise_child").length > 0){
                data.set('hotel_costing_category_wise_child',$("#hotel_costing_category_wise_child").val());
            }else{ data.set('hotel_costing_category_wise_child',''); }

            if($("#hotel_costing_category_wise_child_cwb").length > 0){
                data.set('hotel_costing_category_wise_child_cwb',$("#hotel_costing_category_wise_child_cwb").val());
            }else{ data.set('hotel_costing_category_wise_child_cwb',''); }

            if($("#hotel_cnb_per_person").length > 0){
                data.set('hotel_cnb_per_person',$("#hotel_cnb_per_person").val());
            }else{ data.set('hotel_cnb_per_person',''); }

            if($("#hotel_cwb_per_person").length > 0){
                data.set('hotel_cwb_per_person',$("#hotel_cwb_per_person").val());
            }else{ data.set('hotel_cwb_per_person',''); }

            if($("#hotel_names_category_wise").length > 0){
                data.set('hotel_names_category_wise',$("#hotel_names_category_wise").val());
            }else{ data.set('hotel_names_category_wise',''); }

            if($("#hotel_room_category_names_wise").length > 0){
                data.set('hotel_room_category_names_wise',$("#hotel_room_category_names_wise").val());
            }else{ data.set('hotel_room_category_names_wise',''); }

            if($("#train_child_price").length > 0){
                data.set('train_child_price',$("#train_child_price").val());
            }else{ data.set('train_child_price',''); }

            if($("#train_adult_price").length > 0){
                data.set('train_adult_price',$("#train_adult_price").val());
            }else{ data.set('train_adult_price',''); }
            
            if($("#entrance_data_json").length > 0){
                data.set('entrance_data_json',$("#entrance_data_json").val());
            }else{ data.set('entrance_data_json',''); }


            const markupData = collectMarkupValues();

            data.set('reduced_margins', JSON.stringify(markupData.reduced_margins));
            data.set('reduced_land_margins', JSON.stringify(markupData.reduced_land_margins));
            // Create a temporary form to submit normally (for page redirect)
            var tempForm = document.createElement("form");
            tempForm.action = "<?php echo site_url('admin/quotation/get_email_body'); ?>";
            tempForm.method = "POST";
            tempForm.target = "_blank";

            // Append all FormData to this form
            data.forEach((value, key) => {
                var input = document.createElement("input");
                input.type = "hidden";
                input.name = key;
                input.value = value;
                tempForm.appendChild(input);
            });

            document.body.appendChild(tempForm);
            tempForm.submit();
            // Clear the pending data
            window.pendingEmailBodyData = null;
        }

        // Function to show price difference popup
        function showPriceDifferencePopup(dbTotal, overallAmount) {
            const marginPrice = overallAmount - dbTotal;
            // Create popup HTML
            var popupHTML = `
                <div id="priceDiffPopup" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; display:flex; justify-content:center; align-items:center;">
                    <div style="background:white; padding:30px; border-radius:10px; width:500px; max-width:90%; box-shadow:0 5px 15px rgba(0,0,0,0.3);">
                        <h3 style="color:#333; margin-top:0;">Price Difference Detected</h3>
                        <div style="margin:20px;">
                            <p style="color:#555 !important; font-size:16px; margin:20px !important;">
                                <strong>CRM quotation price:</strong> ${dbTotal.toLocaleString('en-IN')}
                            </p>
                            <p style="color:#555 !important; font-size:16px; margin:20px !important;">
                                <strong>CRM Customised cost:</strong> ${overallAmount.toLocaleString('en-IN')}
                            </p>
                            <p style="color:#ff9800 !important; font-weight:bold; margin:20px !important;">
                                <strong style="">Difference Price:</strong> ${marginPrice.toLocaleString('en-IN')}
                            </p>
                            <p style="color:#ff9800 !important; font-weight:bold; margin:20px !important;">
                                Are you sure to continue with the customised price?
                            </p>
                        </div>
                        <div style="display:flex; justify-content:flex-end; gap:15px;">
                            <button id="cancelSave" style="padding:10px 25px; background:#f44336; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">
                                Cancel
                            </button>
                            <button id="confirmSave" style="padding:10px 25px; background:#4CAF50; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">
                                Yes, Continue
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add popup to body
            $('body').append(popupHTML);
            
            // Add event listeners for popup buttons
            $('#cancelSave').on('click', function() {
                $('#priceDiffPopup').remove();
                // $("#btn-submit-save").html("Save").removeAttr("disabled");
                window.pendingEmailBodyData = null;
            });

            $('#confirmSave').on('click', function() {
                $('#priceDiffPopup').remove();
                
                // Collect data for OTP generation - FIXED: Added module_type
                var otpData = {
                    user_id: '<?php echo $this->session->userdata("id"); ?>', 
                    module_type: 'price_update', // ADDED THIS
                    reference_id: $('#reference_id').val(),
                    email: '<?php echo $this->session->userdata("email"); ?>'
                };
                
                console.log('Sending OTP Data:', otpData); // Debug log
                
                // Show loading state
                $('#confirmSave').prop('disabled', true).text('Generating OTP...');
                
                // Generate OTP via AJAX
                $.ajax({
                    url: '<?php echo base_url("admin/quotation/generate_otp"); ?>',
                    type: 'POST',
                    data: otpData,
                    dataType: 'json',
                    success: function(response) {
                        console.log('OTP Generation Response:', response); // Debug log
                        
                        if (response.success) {
                            // Show OTP verification popup
                            showOTPVerificationPopup();

                            // Store complete OTP data using the function
                            storeOTPData(response);
                            
                        } else {
                            alert('Failed to generate OTP: ' + (response.message || 'Unknown error'));
                        }
                        $('#confirmSave').prop('disabled', false).text('Confirm Save');
                    },
                    error: function(xhr, status, error) {
                        console.error('OTP Generation Error:', status, error);
                        alert('Error generating OTP. Please try again.');
                        $('#confirmSave').prop('disabled', false).text('Confirm Save');
                    }
                });
            });

        }

        // Function to store OTP data in localStorage
        function storeOTPData(response) {
            var otpData = {
                otp_id: response.otp_id,
                user_id: response.user_id || '<?php echo $this->session->userdata("id"); ?>',
                module_type: 'price_update',
                reference_id: response.reference_id || $('#reference_id').val(),
                email: '<?php echo $this->session->userdata("email"); ?>',
                generated_at: new Date().getTime()
            };
            
            localStorage.setItem('current_otp_data', JSON.stringify(otpData));
            console.log('Stored OTP Data:', otpData);
        }

        // Function to show OTP verification popup
        function showOTPVerificationPopup() {
            // Create OTP popup HTML
            var otpPopupHTML = `
                <div id="otpPopup" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:10000; display:flex; justify-content:center; align-items:center;">
                    <div style="background:white; padding:30px; border-radius:10px; width:400px; max-width:90%; box-shadow:0 5px 15px rgba(0,0,0,0.3);">
                        <h3 style="color:#333 !important; margin-top:0;">Verify with OTP</h3>
                        <p style="color:#666 !important; margin-bottom:20px;">An OTP has been sent to your registered email.</p>
                        
                        <div style="margin-bottom:25px;">
                            <label style="display:block; margin-bottom:8px; color:#555; font-weight:bold;">Enter OTP:</label>
                            <input type="text" id="otpInput" maxlength="6" style="width:100%; padding:12px; border:2px solid #ddd; border-radius:5px; font-size:18px; letter-spacing:5px; text-align:center;" placeholder="Enter 6-digit OTP">
                            <div id="otpError" style="color:#f44336 !important; font-size:14px; margin-top:5px; display:none;"></div>
                            <div id="otpSuccess" style="color:#4CAF50 !important; font-size:14px; margin-top:5px; display:none;"></div>
                        </div>
                        
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                            <button id="resendOTP" style="background:none; border:none; color:#2196F3; cursor:pointer; font-size:14px;">
                                Resend OTP
                            </button>
                            <div id="otpTimer" style="color:#666; font-size:14px;">OTP expires in: 10:00</div>
                        </div>
                        
                        <div style="display:flex; justify-content:flex-end; gap:15px;">
                            <button id="cancelOTP" style="padding:10px 25px; background:#f44336; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">
                                Cancel
                            </button>
                            <button id="verifyOTP" style="padding:10px 25px; background:#2196F3; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">
                                Verify & Save
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            // Add popup to body
            $('body').append(otpPopupHTML);
            
            // Start OTP timer (10 minutes)
            startOTPTimer(600);
            
            // Focus on OTP input
            setTimeout(function() {
                $('#otpInput').focus();
            }, 100);
            
            // Add event listeners for OTP popup buttons
            $('#cancelOTP').on('click', function() {
                clearOTPTimer();
                localStorage.removeItem('current_otp_data');
                window.pendingEmailBodyData = null;
                $('#otpPopup').remove();
                // $("#btn-submit-save").html("Save").removeAttr("disabled");
            });

            
            $('#verifyOTP').on('click', function() {
                verifyOTP();
            });
            
            $('#resendOTP').on('click', function() {
                resendOTP();
            });
            
            // Allow Enter key to submit OTP
            $('#otpInput').on('keypress', function(e) {
                if (e.which === 13) {
                    verifyOTP();
                }
            });
        }

        // Function to verify OTP
        // function verifyOTP() {
        //     var enteredOTP = $('#otpInput').val().trim();
        //     var storedOTPData = localStorage.getItem('current_otp_data');
            
        //     console.log('Verifying OTP:', enteredOTP); // Debug log
        //     console.log('Stored Data:', storedOTPData); // Debug log
            
        //     // Hide previous messages
        //     $('#otpError').hide();
        //     $('#otpSuccess').hide();
            
        //     // Validate OTP format
        //     if (enteredOTP.length !== 6 || !/^\d+$/.test(enteredOTP)) {
        //         $('#otpError').text('Please enter a valid 6-digit OTP').show();
        //         $('#otpInput').addClass('error').focus();
        //         return;
        //     }
            
        //     // Check if OTP data exists in localStorage
        //     if (!storedOTPData) {
        //         $('#otpError').text('OTP session expired. Please generate a new OTP.').show();
        //         return;
        //     }
            
        //     try {
        //         var otpData = JSON.parse(storedOTPData);
        //         console.log('Parsed OTP Data:', otpData); // Debug log
                
        //         // Show verifying state
        //         $('#verifyOTP').prop('disabled', true).text('Verifying...');
                
        //         // Send verification request to server
        //         $.ajax({
        //             url: '<?php echo base_url("admin/quotation/verify_otp"); ?>',
        //             type: 'POST',
        //             data: {
        //                 otp_id: otpData.otp_id,
        //                 otp_code: enteredOTP,
        //                 user_id: otpData.user_id,
        //                 reference_id: otpData.reference_id
        //             },
        //             dataType: 'json',
        //             success: function(response) {
        //                 console.log('OTP Verification Response:', response); // Debug log
                        
        //                 if (response.success) {
        //                     // OTP verified successfully
        //                     $('#otpSuccess').text('✓ OTP verified successfully!').show();
                            
        //                     // Clear stored OTP data
        //                     localStorage.removeItem('current_otp_data');
        //                     clearOTPTimer();
                            
        //                     // First save the quotation
        //                     saveQuotation(function() {
        //                         // After saving, redirect to email body
        //                         setTimeout(function() {
        //                             $('#otpPopup').remove();
        //                             if (window.pendingEmailBodyData) {
        //                                 redirectToEmailBody(window.pendingEmailBodyData);
        //                             }
        //                         }, 1000);
        //                     });
                            
        //                 } else {
        //                     // OTP verification failed
        //                     $('#otpError').text(response.message || 'OTP does not match. Please try again.').show();
        //                     $('#verifyOTP').prop('disabled', false).text('Verify & Save');
        //                     $('#otpInput').val('').focus();
        //                 }
        //             },
        //             error: function(xhr, status, error) {
        //                 console.error('OTP Verification AJAX Error:', status, error);
        //                 $('#otpError').text('Error verifying OTP. Please try again.').show();
        //                 $('#verifyOTP').prop('disabled', false).text('Verify & Save');
        //             }
        //         });
                
        //     } catch(e) {
        //         console.error('Error parsing stored OTP data:', e);
        //         $('#otpError').text('Error processing OTP data. Please generate a new OTP.').show();
        //     }
        // }
        
        function verifyOTP() {
            var enteredOTP = $('#otpInput').val().trim();
            var storedOTPData = localStorage.getItem('current_otp_data');
            
            console.log('Verifying OTP:', enteredOTP);
            console.log('Stored Data:', storedOTPData);
            
            // Hide previous messages
            $('#otpError').hide();
            $('#otpSuccess').hide();
            
            // Validate OTP format
            if (enteredOTP.length !== 6 || !/^\d+$/.test(enteredOTP)) {
                $('#otpError').text('Please enter a valid 6-digit OTP').show();
                $('#otpInput').addClass('error').focus();
                return;
            }
            
            // Check if OTP data exists in localStorage
            if (!storedOTPData) {
                $('#otpError').text('OTP session expired. Please generate a new OTP.').show();
                return;
            }
            
            try {
                var otpData = JSON.parse(storedOTPData);
                console.log('Parsed OTP Data:', otpData); // Debug log
                
                // Show verifying state
                $('#verifyOTP').prop('disabled', true).text('Verifying...');
                
                // Send verification request to server
                $.ajax({
                    url: '<?php echo base_url("admin/quotation/verify_otp"); ?>',
                    type: 'POST',
                    data: {
                        otp_id: otpData.otp_id,
                        otp_code: enteredOTP,
                        user_id: otpData.user_id,
                        reference_id: otpData.reference_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('OTP Verification Response:', response);
                        
                        if (response.success) {
                            // OTP verified successfully
                            $('#otpSuccess').text('✓ OTP verified successfully!').show();
                            
                            // Clear stored OTP data
                            localStorage.removeItem('current_otp_data');
                            clearOTPTimer();
                            
                            // First save the quotation
                            saveQuotation(function(quotationId) {
                                // After saving, save updated quotation log
                                if (quotationId && quotationId > 0) {
                                    saveUpdatedQuotationLog(quotationId);
                                }
                                
                                // After saving, redirect to email body
                                setTimeout(function() {
                                    $('#otpPopup').remove();
                                    if (window.pendingEmailBodyData) {
                                        redirectToEmailBody(window.pendingEmailBodyData);
                                    }
                                }, 1000);
                            });
                            
                        } else {
                            // OTP verification failed
                            $('#otpError').text(response.message || 'OTP does not match. Please try again.').show();
                            $('#verifyOTP').prop('disabled', false).text('Verify & Save');
                            $('#otpInput').val('').focus();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('OTP Verification AJAX Error:', status, error);
                        $('#otpError').text('Error verifying OTP. Please try again.').show();
                        $('#verifyOTP').prop('disabled', false).text('Verify & Save');
                    }
                });
                
            } catch(e) {
                console.error('Error parsing stored OTP data:', e);
                $('#otpError').text('Error processing OTP data. Please generate a new OTP.').show();
            }
        }

        // Timer functions
        var otpTimerInterval;

        function startOTPTimer(duration) {
            var timer = duration;
            var timerDisplay = $('#otpTimer');
            
            clearInterval(otpTimerInterval);
            
            otpTimerInterval = setInterval(function() {
                var minutes = parseInt(timer / 60, 10);
                var seconds = parseInt(timer % 60, 10);
                
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;
                
                timerDisplay.text('OTP expires in: ' + minutes + ":" + seconds);
                
                if (--timer < 0) {
                    clearInterval(otpTimerInterval);
                    timerDisplay.text('OTP expired');
                    $('#verifyOTP').prop('disabled', true);
                    $('#otpError').text('OTP has expired. Please generate a new one.').show();
                    localStorage.removeItem('current_otp_data');
                }
            }, 1000);
        }

        function clearOTPTimer() {
            clearInterval(otpTimerInterval);
        }

        // Function to resend OTP
        function resendOTP() {
            $('#resendOTP').prop('disabled', true).text('Resending...');
            $('#otpError').hide();
            $('#otpSuccess').hide();
            
            // Get stored OTP data
            var storedOTPData = localStorage.getItem('current_otp_data');
            
            if (storedOTPData) {
                var otpData = JSON.parse(storedOTPData);
                
                // Also check if we have form data pending
                if (!window.pendingEmailBodyData) {
                    $('#otpError').text('Form data lost. Please cancel and try again.').show();
                    $('#resendOTP').prop('disabled', false).text('Resend OTP');
                    return;
                }
                
                // Resend OTP request
                $.ajax({
                    url: '<?php echo base_url("admin/quotation/generate_otp"); ?>',
                    type: 'POST',
                    data: {
                        user_id: otpData.user_id,
                        module_type: 'price_update',
                        reference_id: otpData.reference_id,
                        email: otpData.email
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Store new OTP data
                            storeOTPData(response);
                            
                            // Reset timer
                            startOTPTimer(600);
                            
                            // Clear input
                            $('#otpInput').val('').focus();
                            
                            // Show success message
                            $('#otpSuccess').text('New OTP sent successfully!').show();
                            setTimeout(function() {
                                $('#otpSuccess').hide();
                            }, 3000);
                            
                            // Disable resend button temporarily
                            $('#resendOTP').prop('disabled', true);
                            
                            // Enable resend button after 30 seconds
                            var resendTimeout = 30;
                            var resendInterval = setInterval(function() {
                                resendTimeout--;
                                $('#resendOTP').text(`Resend OTP (${resendTimeout}s)`);
                                
                                if (resendTimeout <= 0) {
                                    clearInterval(resendInterval);
                                    $('#resendOTP').prop('disabled', false).text('Resend OTP');
                                }
                            }, 1000);
                            
                        } else {
                            $('#otpError').text('Failed to resend OTP: ' + (response.message || 'Unknown error')).show();
                            $('#resendOTP').prop('disabled', false).text('Resend OTP');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Resend OTP Error:', status, error);
                        $('#otpError').text('Error resending OTP. Please try again.').show();
                        $('#resendOTP').prop('disabled', false).text('Resend OTP');
                    }
                });
            } else {
                // No stored data, check if we have form data
                if (!window.pendingEmailBodyData) {
                    $('#otpError').text('Session expired. Please cancel and try again.').show();
                    $('#resendOTP').prop('disabled', false).text('Resend OTP');
                    return;
                }
                
                // Try to regenerate OTP from scratch
                $('#resendOTP').text('Generating...');
                
                $.ajax({
                    url: '<?php echo base_url("admin/quotation/generate_otp"); ?>',
                    type: 'POST',
                    data: {
                        user_id: '<?php echo $this->session->userdata("id"); ?>',
                        module_type: 'price_update',
                        reference_id: $('#reference_id').val(),
                        email: '<?php echo $this->session->userdata("email"); ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Store new OTP data
                            storeOTPData(response);
                            
                            // Reset timer
                            startOTPTimer(600);
                            
                            // Clear input
                            $('#otpInput').val('').focus();
                            
                            // Show success message
                            $('#otpSuccess').text('New OTP generated successfully!').show();
                            setTimeout(function() {
                                $('#otpSuccess').hide();
                            }, 3000);
                            
                            // Disable resend button temporarily
                            $('#resendOTP').prop('disabled', true);
                            
                            // Enable resend button after 30 seconds
                            var resendTimeout = 30;
                            var resendInterval = setInterval(function() {
                                resendTimeout--;
                                $('#resendOTP').text(`Resend OTP (${resendTimeout}s)`);
                                
                                if (resendTimeout <= 0) {
                                    clearInterval(resendInterval);
                                    $('#resendOTP').prop('disabled', false).text('Resend OTP');
                                }
                            }, 1000);
                            
                        } else {
                            $('#otpError').text('Failed to generate OTP: ' + (response.message || 'Unknown error')).show();
                            $('#resendOTP').prop('disabled', false).text('Resend OTP');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Generate OTP Error:', status, error);
                        $('#otpError').text('Error generating OTP. Please try again.').show();
                        $('#resendOTP').prop('disabled', false).text('Resend OTP');
                    }
                });
            }
        }

        // Function to save quotation (original AJAX call)
        // function saveQuotation(callback) {
        //     let myForm = document.getElementById("frm-quotation");
        //     var data = new FormData(myForm);
        //     $("#btn-submit-save").html("Saving..").attr("disabled", "disabled");
            
        //     $.ajax({
        //         url: "<?php echo site_url('admin/quotation/save_quotation'); ?>",
        //         type: "post",
        //         data: data,
        //         dataType: 'JSON',
        //         contentType: false,
        //         processData: false,
        //         success: function(data) {
        //             $("#msg_div").html("").html(data.msg);
        //             if (data.response === "s") {
        //                 $("#btn-submit-save").html("<i class='fa fa-check'></i> Saved");
        //                 if (typeof callback === 'function') {
        //                     callback();
        //                 }
        //             } else if (data.response === "e") {
        //                 $("#btn-submit-save").html("Save").removeAttr("disabled");
        //             }
        //         },
        //         error: function() {
        //             $("#btn-submit-save").html("Save").removeAttr("disabled");
        //             alert("Error saving quotation. Please try again.");
        //         }
        //     });
        // }
        
        function saveQuotation(callback) {
            let myForm = document.getElementById("frm-quotation");
            var data = new FormData(myForm);
            
             const markupData = collectMarkupValues();
            data.set('reduced_margins', JSON.stringify(markupData.reduced_margins));
            data.set('reduced_land_margins', JSON.stringify(markupData.reduced_land_margins));

            $("#btn-email-body").html("Saving..").attr("disabled", "disabled");
            
            $.ajax({
                url: "<?php echo site_url('admin/quotation/save_quotation'); ?>",
                type: "post",
                data: data,
                dataType: 'JSON',
                contentType: false,
                processData: false,
                success: function(data) {
                    $("#msg_div").html("").html(data.msg);
                    if (data.response === "s") {
                        $("#btn-email-body").html("<i class='fa fa-check'></i> Saved");
                        
                        // Get the quotation ID from response if available
                        var quotationId = data.quotation_id || data.id || 0;
                        if (data.quotation_id) {
                            window.lastSavedQuoteId = data.quotation_id;
                            console.log("Quotation saved with ID:", data.quotation_id);
                        }
                        // Save updated quotation log AFTER successful save
                        if (quotationId > 0) {
                            setTimeout(function() {
                                saveUpdatedQuotationLog(quotationId);
                            }, 500);
                        }
                        
                        if (typeof callback === 'function') {
                            callback();
                        }
                    } else if (data.response === "e") {
                        $("#btn-email-body").html("Save").removeAttr("disabled");
                    }
                },
                error: function() {
                    $("#btn-email-body").html("Save").removeAttr("disabled");
                    alert("Error saving quotation. Please try again.");
                }
            });
        }

        // Function to save updated quotation log
        function saveUpdatedQuotationLog(quotationId) {
            // Get all necessary field values
            var hotelCosting = $('#hotel_costing_category_wise').val();
            var transport = parseFloat($('#final_transport').val()) || 0;
            var ticketAdult = parseFloat($('#hdn_final_ticket_price').val()) || 0;
            var ticketGroup = parseFloat($('#hdn_final_group_ticket_price').val()) || 0;
            var ticketChild = parseFloat($('#hdn_final_child_ticket_price').val()) || 0;
            var activitiesAdult = parseFloat($('#all_day_activities_total').val()) || 0;
            var activitiesChild = parseFloat($('#all_day_child_activities_total').val()) || 0;
            var activitiesGroup = parseFloat($('#hdn_group_activity_total').val()) || 0;
            var adult_mandatoryTotal = parseFloat($('#hdn_mandatory_grand_total').val()) || 0;
            var child_mandatoryTotal = parseFloat($('#child_mandatory_grand_total').val()) || 0;
            var guideTotal = parseFloat($('#hdn_guide_grand_total').val()) || 0;
            var discount_bundle_price = parseFloat($('#discount_bundle_price').val()) || 0;
            var driver_grand_total = parseFloat($('#driver_grand_total').val()) || 0;
            var entrance_group_total = parseFloat($('#entrance_group_total').val()) || 0;
            var entrance_child_total = parseFloat($('#entrance_child_total').val()) || 0;
            var entrance_adult_total = parseFloat($('#entrance_adult_total').val()) || 0;
            var meal_total = parseFloat($('.grandTotalMeal').val()) || 0;
            var child_meal_total = parseFloat($('.childMealCost').val()) || 0;
            var enquiryId = <?= base64_decode($this->input->get('enquiry_id')); ?>;
            var quotation_log_id = parseFloat($('#reference_id').val()) || 0;
            var train_adult_price = parseFloat($('#train_adult_price').val()) || 0;
            var train_child_price = parseFloat($('#train_child_price').val()) || 0;
            
            // Calculate hotel total from JSON
            var hotelTotal = 0;
            if (hotelCosting) {
                try {
                    var hotelData = JSON.parse(hotelCosting);

                    // Function to recursively extract and sum numeric values
                    function sumNumericValues(obj) {
                        var total = 0;

                        if (typeof obj === 'object' && obj !== null) {
                            Object.values(obj).forEach(function(value) {
                                if (Array.isArray(value)) {
                                    // Handle arrays like ["Single Occupancy__190000", "Double Occupancy__110000"]
                                    value.forEach(function(item) {
                                        if (typeof item === 'string') {
                                            // Split by "__" and get the last part
                                            var parts = item.split('__');
                                            if (parts.length > 1) {
                                                var numValue = parseFloat(parts[parts.length - 1]);
                                                if (!isNaN(numValue)) {
                                                    total += numValue;
                                                }
                                            }
                                        }
                                    });
                                } else if (typeof value === 'object') {
                                    // Recursively process nested objects
                                    total += sumNumericValues(value);
                                } else if (typeof value === 'string') {
                                    // Check if string contains "__" pattern
                                    if (value.includes('__')) {
                                        var parts = value.split('__');
                                        var numValue = parseFloat(parts[parts.length - 1]);
                                        if (!isNaN(numValue)) {
                                            total += numValue;
                                        }
                                    }
                                } else if (typeof value === 'number') {
                                    total += value;
                                }
                            });
                        }

                        return total;
                    }

                    hotelTotal = sumNumericValues(hotelData);

                } catch(e) {
                    console.error('Error parsing hotel JSON:', e);
                }
            }

            // Calculate final transport (after discount)
            var finalTransport = transport - discount_bundle_price;
            
            // Calculate tickets total
            var ticketsTotal = ticketAdult + ticketGroup + ticketChild;
            
            // Calculate activities total
            var activitiesTotal = activitiesAdult + activitiesChild + activitiesGroup;
            
            var entranceTotal = entrance_group_total + entrance_child_total + entrance_adult_total;
            
            var mandatoryTotal = child_mandatoryTotal + adult_mandatoryTotal ;
            var grandTotal = meal_total + child_meal_total;
            // Calculate overall total
            var overallTotal = hotelTotal + finalTransport + ticketsTotal + activitiesTotal + mandatoryTotal + guideTotal + meal_total + train_adult_price + train_child_price + driver_grand_total + entranceTotal + child_meal_total;
            
            // Send only the necessary data to PHP
            // PHP will get existing data from database and calculate margin/difference
            $.ajax({
                url: '<?php echo site_url("admin/quotation/save_updated_quotation_log"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    enquiry_id: enquiryId,
                    quotation_id: quotationId,
                    reference_id: quotation_log_id,
                    hotel_costing_category_wise: hotelCosting,
                    final_transport: transport,
                    hdn_final_ticket_price: ticketAdult,
                    hdn_final_group_ticket_price: ticketGroup,
                    hdn_final_child_ticket_price: ticketChild,
                    all_day_activities_total: activitiesAdult,
                    all_day_child_activities_total: activitiesChild,
                    all_day_group_acitivities: activitiesGroup,
                    hdn_mandatory_grand_total: adult_mandatoryTotal,
                    child_mandatory_grand_total: child_mandatoryTotal,
                    hdn_guide_grand_total: guideTotal,
                    discount_bundle_price: discount_bundle_price,
                    meal_total: grandTotal,
                    train_adult_price:train_adult_price,
                    train_child_price:train_child_price,
                    driver_grand_total: driver_grand_total,
                    entrance_group_total : entrance_group_total,
                    entrance_child_total : entrance_child_total,
                    entrance_adult_total : entrance_adult_total,
                },
                success: function(response) {
                    console.log('Updated quotation log saved:', response);
                    
                    // Update the saved overall amount for next comparison
                    if (response.success && response.updated_overall_total) {
                        $('#saved_overall_amout').val(response.updated_overall_total);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error saving updated quotation log:', error);
                }
            });
        }
		// Function to capture and send data
		function captureQuotationData() {
			// Get all hidden field values
			var hotelCosting = $('#hotel_costing_category_wise').val();
			var transport = parseFloat($('#final_transport').val()) || 0;
			var ticketAdult = parseFloat($('#hdn_final_ticket_price').val()) || 0;
			var ticketGroup = parseFloat($('#hdn_final_group_ticket_price').val()) || 0;
			var ticketChild = parseFloat($('#hdn_final_child_ticket_price').val()) || 0;
			var activitiesAdult = parseFloat($('#all_day_activities_total').val()) || 0;
			var activitiesChild = parseFloat($('#all_day_child_activities_total').val()) || 0;
            var activitiesGroup = parseFloat($('#hdn_group_activity_total').val()) || 0;
			var mandatoryTotal = parseFloat($('#hdn_mandatory_grand_total').val()) || 0;
			var child_mandatoryTotal = parseFloat($('#child_mandatory_grand_total').val()) || 0;
			
			var guideTotal = parseFloat($('#hdn_guide_grand_total').val()) || 0;
			var mealTotal = parseFloat($('.grandTotalMeal').val()) || 0;
			var child_meal_total = parseFloat($('.childMealCost').val()) || 0;
            var discount_bundle_price = parseFloat($('#discount_bundle_price').val()) || 0;
            var train_adult_price = parseFloat($('#train_adult_price').val()) || 0;
            var train_child_price = parseFloat($('#train_child_price').val()) || 0;
            
            var driver_grand_total = parseFloat($('#driver_grand_total').val()) || 0;
            var entrance_group_total = parseFloat($('#entrance_group_total').val()) || 0;
            var entrance_child_total = parseFloat($('#entrance_child_total').val()) || 0;
            var entrance_adult_total = parseFloat($('#entrance_adult_total').val()) || 0;
            var grandTotal = mealTotal + child_meal_total;
			// Get enquiry_id from URL
			var urlParams = new URLSearchParams(window.location.search);
			var roe = $('#roe').val() || 0;
			var enquiryId = <?= base64_decode($this->input->get('enquiry_id')); ?>

			// Calculate hotel total from JSON
			var hotelTotal = 0;
			if (hotelCosting) {
				try {
					var hotelData = JSON.parse(hotelCosting);

					// Function to recursively extract and sum numeric values
					function sumNumericValues(obj) {
						var total = 0;

						if (typeof obj === 'object' && obj !== null) {
							Object.values(obj).forEach(function(value) {
								if (Array.isArray(value)) {
									// Handle arrays like ["Single Occupancy__190000", "Double Occupancy__110000"]
									value.forEach(function(item) {
										if (typeof item === 'string') {
											// Split by "__" and get the last part
											var parts = item.split('__');
											if (parts.length > 1) {
												var numValue = parseFloat(parts[parts.length - 1]);
												if (!isNaN(numValue)) {
													total += numValue;
												}
											}
										}
									});
								} else if (typeof value === 'object') {
									// Recursively process nested objects
									total += sumNumericValues(value);
								} else if (typeof value === 'string') {
									// Check if string contains "__" pattern
									if (value.includes('__')) {
										var parts = value.split('__');
										var numValue = parseFloat(parts[parts.length - 1]);
										if (!isNaN(numValue)) {
											total += numValue;
										}
									}
								} else if (typeof value === 'number') {
									total += value;
								}
							});
						}

						return total;
					}

					hotelTotal = sumNumericValues(hotelData);

				} catch(e) {
					console.error('Error parsing hotel JSON:', e);
				}
			}

			// Send data to server via AJAX
			$.ajax({
				url: '<?php echo site_url("admin/quotation/save_quotation_log"); ?>?enquiry_id=' + (enquiryId),
				type: 'POST',
				dataType: 'json',
				data: {
					enquiry_id: enquiryId,
					roe: roe,
					hotel_costing_category_wise: hotelCosting,
					final_transport: transport,
					hdn_final_ticket_price: ticketAdult,
					hdn_final_group_ticket_price: ticketGroup,
					hdn_final_child_ticket_price: ticketChild,
					all_day_activities_total: activitiesAdult,
					all_day_child_activities_total: activitiesChild,
                    all_day_group_acitivities: activitiesGroup,
					hdn_mandatory_grand_total: mandatoryTotal,
					child_mandatory_grand_total: child_mandatoryTotal,
					hdn_guide_grand_total: guideTotal,
                    discount_bundle_price:discount_bundle_price,
                    meal_total:grandTotal,
                    train_adult_price:train_adult_price,
                    train_child_price:train_child_price,
                    driver_grand_total: driver_grand_total,
                    entrance_group_total: entrance_group_total,
                    entrance_child_total: entrance_child_total,
                    entrance_adult_total: entrance_adult_total,
				},
				success: function(response) {
					console.log('Quotation log saved:', response);
                    
                    if(response){
                        $('#saved_overall_amout').val(response.overall_total);
                        $('#reference_id').val(response.id);
                    }
				},
				error: function(xhr, status, error) {
					console.error('Error saving quotation log:', error);
				}
			});
		}

		// Execute after 1 seconds of page load
		setTimeout(function() {
			captureQuotationData();
		}, 1000);
	});
</script>
<script>   

function loadCostingTableAfterDelay() 
{
    setTimeout(function() {
        loadCostingTable();
    }, 3000); 
}
function disableEmailButtons() {
    $('#btn-email-body, #btn-email-body-preview')
        .addClass('disabled')
        .css({ 'pointer-events': 'none', 'opacity': '0.6' });
}

function enableEmailButtons() {
    $('#btn-email-body, #btn-email-body-preview')
        .removeClass('disabled')
        .css({ 'pointer-events': 'auto', 'opacity': '1' });
}
    // Update loadCostingTable to send reduced margins
function loadCostingTable() 
{
    disableEmailButtons();
    let myForm = document.getElementById("frm-timeline");
    var data = new FormData(myForm);
    const markupData = collectMarkupValues();
    
    // Send reduced margins SEPARATELY
    data.set('reduced_margins', JSON.stringify(markupData.reduced_margins)); // Hotel reduced margins
    data.set('reduced_land_margins', JSON.stringify(markupData.reduced_land_margins)); // Land package reduced margins
    
    console.log("=== SENDING DATA TO SERVER ===");
    console.log("Hotel reduced margins count:", markupData.reduced_margins.length);
    console.log("Land package reduced margins count:", markupData.reduced_land_margins.length);
    console.log("=== END SENDING DATA ===");
    
    addFormDataToCostingRequest(data);
    
    $('#costing-table-container').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading costing table...</div>');
    
    $.ajax({
        url: "<?php echo site_url('admin/quotation/get_cost_table_ajax'); ?>",
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        success: function(response) {
            try {
                var result = JSON.parse(response);
                if (result.success) {
                    $('#costing-table-container').html(result.cost_html);
                    console.log("Costing table loaded successfully");
                    
                    // Initialize markup collection AFTER table loads
                    setTimeout(function() {
                        initializeMarkupListeners();
                        initializeMarginUpdateListener();
                        enableEmailButtons();
                    }, 100);
                    
                } else {
                    disableEmailButtons();
                    $('#costing-table-container').html('<div class="alert alert-danger">Error: ' + (result.error || 'Unknown error') + '</div>');
                }
            } catch(e) {
                disableEmailButtons();
                console.error("Error parsing response:", e);
                console.error("Response was:", response.substring(0, 500) + "...");
                $('#costing-table-container').html('<div class="alert alert-danger">Error loading costing table. Please check console for details.</div>');
            }
        },
        error: function(xhr, status, error) {
            disableEmailButtons();
            console.error("AJAX Error:", error);
            $('#costing-table-container').html('<div class="alert alert-danger">Failed to load costing table. Please try again.</div>');
        }
    });
}

const style = document.createElement('style');
style.textContent = `
    .readonly-markup {
        background-color: #f5f5f5 !important;
        cursor: not-allowed !important;
        opacity: 0.7 !important;
    }
    .markup-input:read-only {
        background-color: #f5f5f5;
        cursor: not-allowed;
        opacity: 0.7;
    }
`;
document.head.appendChild(style);

function setMarkupInputsReadonly() {
    const isYesSelected = $('input[name="update_margin"]:checked').val() === 'yes';
    
    // Set readonly attribute on all markup inputs
    $('.markup-input, .cnb-markup-input, .cwb-markup-input, .land-markup-input, .reduced-margin-input').each(function() {
        const $input = $(this);
        
        if (isYesSelected) {
            // Remove readonly and styling
            // $input.removeAttr('readonly').removeClass('readonly-markup');
        } else {
            // Set readonly and add styling
            // $input.attr('readonly', 'readonly').addClass('readonly-markup');
        }
    });
    
    // Log for debugging
    console.log(`Markup inputs set to ${isYesSelected ? 'EDITABLE' : 'READONLY'}`);
}

// Update the initializeMarkupListeners function to include reduced margin inputs
function initializeMarkupListeners() {
    console.log("Initializing markup listeners...");
    
    // Add class to all markup input fields
    $('input[type="number"]').each(function() {
        const $input = $(this);
        // Check if this is a markup input (not in readonly fields AND not a land markup)
        if (!$input.attr('readonly') && !$input.hasClass('markup-input') && 
            !$input.hasClass('land-markup-input') && !$input.hasClass('reduced-margin-input')) {
            $input.addClass('markup-input');
            
            // Add data attributes for hotel info
            const $td = $input.closest('td');
            const $tr = $input.closest('tr');
            
            // Try to extract hotel info from table structure
            extractAndSetHotelInfo($input, $td, $tr);
        }
    });
    
    // Also find and initialize land package markups
    $('input[type="number"].land-markup').each(function() {
        const $input = $(this);
        if (!$input.hasClass('land-markup-input')) {
            $input.addClass('land-markup-input');
            
            // Determine if this is adult, CNB, or CWB markup
            const label = $input.closest('tr').find('td:first-child').text().toLowerCase();
            if (label.includes('cnb') || label.includes('child')) {
                $input.attr('data-type', 'cnb');
            } else if (label.includes('cwb')) {
                $input.attr('data-type', 'cwb');
            } else {
                $input.attr('data-type', 'adult');
            }
        }
    });
    
    // Initialize reduced margin inputs
    $('input.reduced-margin-input').each(function() {
        const $input = $(this);
        if (!$input.attr('data-type')) {
            // Determine type based on context
            const label = $input.closest('tr').find('th').text().toLowerCase();
            if (label.includes('cnb') || label.includes('child')) {
                $input.attr('data-type', 'cnb');
            } else if (label.includes('cwb')) {
                $input.attr('data-type', 'cwb');
            } else {
                $input.attr('data-type', 'adult');
            }
        }
    });
    
    console.log("Markup listeners initialized. Found " + $('.markup-input').length + " markup inputs.");
    console.log("Land markup inputs found: " + $('.land-markup-input').length);
    console.log("Reduced margin inputs found: " + $('.reduced-margin-input').length);
    
    // Set the readonly state based on radio button selection
    setMarkupInputsReadonly();
}

function initializeMarginUpdateListener() {
    console.log("Initializing margin update listener...");
    
    // Remove any existing listeners to prevent duplicates
    $(document).off('change', 'input[name="update_margin"]');
    
    // Add change listener to radio buttons
    $(document).on('change', 'input[name="update_margin"]', function() {
        console.log(`Margin update option changed to: ${$(this).val()}`);
        setMarkupInputsReadonly();
    });
    
    // Set initial state based on default selection
    setTimeout(function() {
        setMarkupInputsReadonly();
    }, 100);
}

// NEW FUNCTION: Extract and set hotel info for markup inputs
function extractAndSetHotelInfo($input, $td, $tr) {
    const colIndex = $td.index();
    const $table = $input.closest('table');
    
    // Check if this is a simple rating table (without packages)
    if ($table.hasClass('rating-table')) {
        // Simple table structure
        const ratingRow = $table.find('tr:first-child');
        const hotelRow = $table.find('tr:nth-child(2)');
        const categoryRow = $table.find('tr:nth-child(3)');
        const occupancyRow = $table.find('tr:nth-child(4)');
        
        // Find which rating column this belongs to
        let rating = '';
        let hotel = '';
        let roomCategory = '';
        let occupancy = '';
        
        // Get rating from headers
        ratingRow.find('th[colspan]').each(function() {
            const $th = $(this);
            const colspan = parseInt($th.attr('colspan') || 1);
            const startCol = $th.index();
            const endCol = startCol + colspan - 1;
            
            if (colIndex >= startCol && colIndex <= endCol) {
                rating = $th.text().trim();
                return false;
            }
        });
        
        // Get hotel name
        hotelRow.find('td[colspan]').each(function() {
            const $td = $(this);
            const colspan = parseInt($td.attr('colspan') || 1);
            const startCol = $td.index();
            const endCol = startCol + colspan - 1;
            
            if (colIndex >= startCol && colIndex <= endCol) {
                hotel = $td.text().trim()
                    .replace(/\(\d+N\)/g, '')
                    .replace(/\(Guaranteed Early Check‑In Included\)/g, '')
                    .trim();
                return false;
            }
        });
        
        // Get room category
        categoryRow.find('td[colspan]').each(function() {
            const $td = $(this);
            const colspan = parseInt($td.attr('colspan') || 1);
            const startCol = $td.index();
            const endCol = startCol + colspan - 1;
            
            if (colIndex >= startCol && colIndex <= endCol) {
                roomCategory = $td.text().trim()
                    .replace(/Click to view category details/g, '')
                    .replace(/<img[^>]*>/g, '')
                    .trim();
                return false;
            }
        });
        
        // Get occupancy type
        const occupancyCell = occupancyRow.find('td').eq(colIndex);
        if (occupancyCell.length) {
            occupancy = occupancyCell.text().trim();
        }
        
        // Set data attributes
        $input.attr('data-rating', rating);
        $input.attr('data-hotel', hotel);
        $input.attr('data-room-category', roomCategory);
        $input.attr('data-occupancy', occupancy);
        $input.attr('data-col-index', colIndex);
        
        // CRITICAL FIX: Identify CNB/CWB inputs and add proper classes
        if (occupancy.includes('CNB')) {
            $input.addClass('cnb-markup-input');
            $input.attr('data-type', 'cnb');
            // Use different naming for child markups
            $input.attr('data-col-index', `cnb_${colIndex}`);
        } else if (occupancy.includes('CWB')) {
            $input.addClass('cwb-markup-input');
            $input.attr('data-type', 'cwb');
            $input.attr('data-col-index', `cwb_${colIndex}`);
        } else {
            // Adult markup
            $input.attr('data-type', 'adult');
        }
        
    } else {
        // Package table structure
        const packageName = $tr.find('td:first-child').text().trim() || 
                           $tr.prevAll('tr:has(td[rowspan])').find('td:first-child').text().trim();
        
        const hotelCell = $tr.find('td:nth-child(2)');
        let hotel = hotelCell.text().trim().split('(')[0].trim();
        
        $input.attr('data-package', packageName);
        $input.attr('data-hotel', hotel);
        $input.attr('data-col-index', colIndex);
        $input.attr('data-row-index', $tr.index());
        $input.attr('data-type', 'adult');
    }
}

  // Update collectMarkupValues to separate land package reduced margins
function collectMarkupValues() 
{
    console.log("Collecting markup values...");
    
    const markupValues = {};
    const landMarkupValues = {}; // Regular land package markups (text values)
    const packageMarkupValues = {};
    const structuredMarkupValues = {};
    const reducedMarginsArray = []; // Array for hotel reduced margins
    const reducedLandMarginsArray = []; // NEW: Separate array for land package reduced margins
    const childMarkupValues = {
        cnb: {},
        cwb: {}
    };
    
    // Collect all markup inputs (excluding reduced margins)
    $('.markup-input:not(.reduced-margin-input)').each(function(index) {
        const $input = $(this);
        
        // Skip land package markups - they're collected separately
        if ($input.hasClass('land-markup-input')) {
            return; // Skip this input
        }
        
        const value = parseFloat($input.val()) || 0;
        
        // Get data attributes
        const rating = $input.attr('data-rating') || '';
        const hotel = $input.attr('data-hotel') || '';
        const roomCategory = $input.attr('data-room-category') || '';
        const occupancy = $input.attr('data-occupancy') || '';
        const package = $input.attr('data-package') || '';
        const colIndex = $input.attr('data-col-index') || index;
        const rowIndex = $input.attr('data-row-index') || '';
        const type = $input.attr('data-type') || 'adult';
        
        // Check if this is a CNB or CWB markup
        if (type === 'cnb' || occupancy.includes('CNB') || $input.hasClass('cnb-markup-input')) {
            const key = `cnb_markup_${colIndex}`;
            childMarkupValues.cnb[key] = {
                value: value,
                hotel: hotel,
                room_category: roomCategory,
                occupancy: occupancy,
                rating: rating,
                col_index: colIndex,
                type: 'cnb'
            };
        } else if (type === 'cwb' || occupancy.includes('CWB') || $input.hasClass('cwb-markup-input')) {
            const key = `cwb_markup_${colIndex}`;
            childMarkupValues.cwb[key] = {
                value: value,
                hotel: hotel,
                room_category: roomCategory,
                occupancy: occupancy,
                rating: rating,
                col_index: colIndex,
                type: 'cwb'
            };
        } else {
            const key = `markup_${colIndex}`;
            markupValues[key] = {
                value: value,
                hotel: hotel,
                room_category: roomCategory,
                occupancy: occupancy,
                rating: rating,
                package: package,
                col_index: colIndex,
                row_index: rowIndex,
                type: 'adult'
            };
        }
    });
    
    // Collect REGULAR land package markups (text values) - separate from reduced
    $('.land-markup-input:not(.reduced-margin-input)').each(function() {
        const $input = $(this);
        const type = $input.attr('data-type') || 'adult';
        const value = parseFloat($input.val()) || 0;
        landMarkupValues[type] = value;
        console.log(`Added regular land package markup: ${type} = ${value}`);
    });
    
    // COLLECT ALL REDUCED MARGINS
    $('.reduced-margin-input').each(function() {
        const $input = $(this);
        const type = $input.attr('data-type') || 'adult';
        const value = parseFloat($input.val()) || 0;
        const hotel = $input.attr('data-hotel') || '';
        const roomCategory = $input.attr('data-room-category') || '';
        const occupancy = $input.attr('data-occupancy') || '';
        const rating = $input.attr('data-rating') || '';
        const colIndex = $input.attr('data-col-index') || '';
        const package = $input.attr('data-package') || '';
        
        // Create reduced margin object with all details
        const reducedMarginObj = {
            type: type,
            hotel: hotel,
            room_category: roomCategory,
            occupancy: occupancy,
            rating: rating,
            col_index: colIndex,
            package: package,
            value: value,
            input_name: $input.attr('name') || '',
            input_class: $input.attr('class') || ''
        };
        
        // SEPARATE LAND PACKAGE REDUCED MARGINS
        if (type.startsWith('land_')) {
            // Add to land package reduced margins array
            reducedLandMarginsArray.push(reducedMarginObj);
            console.log(`Collected LAND PACKAGE reduced margin:`, reducedMarginObj);
        } else {
            // Add to hotel reduced margins array
            reducedMarginsArray.push(reducedMarginObj);
            console.log(`Collected HOTEL reduced margin:`, reducedMarginObj);
        }
    });
    
    console.log("=== COLLECTED DATA SUMMARY ===");
    console.log("Hotel reduced margins collected:", reducedMarginsArray.length);
    console.log("Land package reduced margins collected:", reducedLandMarginsArray.length);
    console.log("Land package regular markups:", landMarkupValues);
    console.log("=== END SUMMARY ===");
    
    return {
        hotel_markups: markupValues,
        land_package_markups: landMarkupValues, // Regular land package values (text)
        package_markups: packageMarkupValues,
        structured_markups: structuredMarkupValues,
        child_markups: childMarkupValues,
        reduced_margins: reducedMarginsArray,  // Hotel reduced margins
        reduced_land_margins: reducedLandMarginsArray  // Land package reduced margins (separate)
    };
}

function addFormDataToCostingRequest(data) 
{
    
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances["inclusions"]) {
        data.set('inclusions', CKEDITOR.instances["inclusions"].getData());
    }
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances["exclusions"]) {
        data.set('exclusions', CKEDITOR.instances["exclusions"].getData());
    }
    
    // Add all the form fields
    var fields = [
        'origin_city', 'arrival_city', 'arrival_airline', 'arrival_time',
        'departure_city', 'departing_airline', 'departing_time',
        'airport_pick_drop', 'mandatory_services', 'driver_cum_guide',
        'guideyes', 'vehicless', 'roe', 'agent_name', 'fremark',
        'final_toll_price', 'early_checkin', 'luggage_vehicle',
        'hotel_total', 'hotel_total_1', 'hotel_total_2',
        'hotel_names_1', 'hotel_names_2', 'hdn_guide_grand_total',
        'hotel_nights', 'hdn_mandatory_grand_total', 'final_transport', 'child_mandatory_grand_total',
        'discount_bundle_price', 'hdn_final_ticket_price', 'entrance_group_total',
        'all_day_activities_total', 'hdn_final_group_ticket_price', 'entrance_adult_total', 'entrance_child_total',
        'all_day_child_activities_total', 'hdn_final_child_ticket_price',
        'hdn_group_activity_total',
        'grandTotalMeal', 'meal_type_daywise_price', 'driver_grand_total',
        'hotel_costing_category_wise', 'hotel_costing_category_wise_child',
        'hotel_costing_category_wise_child_cwb', 'hotel_cnb_per_person',
        'hotel_cwb_per_person', 'hotel_names_category_wise', 'train_child_price', 'train_adult_price',
        'hotel_room_category_names_wise', 'markup_percentage',
        'hotel_markup_percentage', 'hdn_group_type', 'hotel_status', 'saved_reduced_margins', 'saved_reduced_land_margins'
    ];
    
    fields.forEach(function(field) {
        var element = $('#' + field);
        if (element.length > 0) {
            data.set(field, element.val());
        }
    });
    
    if (!data.get('hotel_total')) data.set('hotel_total', '0');
    if (!data.get('hotel_total_1')) data.set('hotel_total_1', '0');
    if (!data.get('hotel_total_2')) data.set('hotel_total_2', '0');
    if (!data.get('hotel_status')) data.set('hotel_status', 'yes');

}

function triggerCostingTableLoad() {
    loadCostingTable();
}

$(document).ready(function() 
{
    loadCostingTableAfterDelay();
    initializeMarginUpdateListener();
});
function triggerMarginTableLoad() 
{
    loadCostingTableAfterDelay();
    initializeMarginUpdateListener();
}
</script>

