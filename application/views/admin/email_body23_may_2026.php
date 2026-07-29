<?php 
$transportation_cost = json_decode($transportationData, true);
$saved_created_date = $saved_created_date ?? '';
$cutoff_date = '2026-03-01';
$itinerary_entry_ticket_html = '';
if (!empty($itinerary_entry_ticket) && is_array($itinerary_entry_ticket)) 
    {
        $unique_tickets = array_unique($itinerary_entry_ticket);
    foreach ($unique_tickets as $ticket) {
        $itinerary_entry_ticket_html .= '<li style="position:relative; color:#555555; margin-bottom:6px;">' . $ticket . '</li>';
    }
}
$daywise_transfer_data = json_decode($daywise_transfer_data, true);
if (!is_array($daywise_transfer_data)) {
    $daywise_transfer_data = [];
}

$output = '';
$train_ids = [];
foreach ($daywise_transfer_data as $item) {
    if (isset($item['transfer_mode']) && $item['transfer_mode'] === 'train') {
        $train_ids[] = $item['train_id'];
    }
}
$train_ids = array_unique($train_ids);
$schedules = [];
if (!empty($train_ids)) {
    $this->db->select('train_schedule.*, train.train_name');
    $this->db->from('train_schedule');
    $this->db->join('train', 'train.id = train_schedule.train_id', 'left');
    $this->db->where_in('train_schedule.id', $train_ids);
    $query = $this->db->get();
    foreach ($query->result() as $row) {
        $schedules[$row->id] = $row;
    }
}

$output = '';
$count = count($daywise_transfer_data);
for ($i = 0; $i < $count; $i++) {
    $item = $daywise_transfer_data[$i];
    if (!isset($item['transfer_mode']) || $item['transfer_mode'] !== 'train') {
        continue;
    }
    $day = $item['day'];
    $train_id = $item['train_id'];
    $ticket_type = $item['type'] ?? '';
    if (!isset($schedules[$train_id])) {
        $output .= "<li style='...'>Day $day: Train details not found (ID: $train_id)</li>";
        continue;
    }
    $schedule = $schedules[$train_id];
    $train_name = $schedule->train_name;
    $train_number = $schedule->train_number;
    $departing = $schedule->departing_station;
    $arrival = $schedule->arrival_station;
    $ticket_label = ucwords(str_replace('_', ' ', $ticket_type));

    // Check next day for same train name and ticket type
    $combined = false;
    if ($i + 1 < $count) {
        $next = $daywise_transfer_data[$i + 1];
        if (isset($next['transfer_mode']) && $next['transfer_mode'] === 'train') {
            $next_train_id = $next['train_id'];
            $next_ticket = $next['type'] ?? '';
            if (isset($schedules[$next_train_id])) {
                $next_schedule = $schedules[$next_train_id];
                if ($next_schedule->train_name == $train_name && $next_ticket == $ticket_type) {
                    // Same train and ticket type – combine
                    $next_day = $next['day'];
                    $next_departing = $next_schedule->departing_station;
                    $next_arrival = $next_schedule->arrival_station;
                    $output .= "<li style='position:relative; color:#555555; margin-bottom:6px;'><i class='fa fa-train'></i> $train_name ($ticket_label) – $departing to $arrival AND $next_departing to $next_arrival <strong><b>(subject to availability)</b></strong></li>";
                    $combined = true;
                    $i++; // skip next
                }
            }
        }
    }
    if (!$combined) {
        // Single day
        $output .= "<li style='position:relative; color:#555555; margin-bottom:6px;'><i class='fa fa-train'></i> $train_name ($train_number) ($ticket_label) – $departing to $arrival <strong><b>(subject to availability)</b></strong></li>";
    }
}

$flight_details=
'<div style="background-color: #d6d8d9;padding: 0 10px 10px;">
<div class="title" style="padding: 12px 20px; margin: 0 0 5px; background-color: #d6d8d9; text-align: center;"><h4 style="padding: 0; margin: 0; color: #6060a9; text-decoration: none; text-transform: capitalize;">FLIGHT ENVISAGED</h4></div>
    <div class="text">
        <div class="flight-wrapper">
            <div class="flight-card from" style="width:100%;margin:5px 0px; display: flex;  padding: 12px; background-color: #fff;box-sizing: border-box;">
            
                <div class="card-header" style="width: 24%; font-size: 15px; font-weight: 600; color: #2e3b4e; border-right: dashed 1px #ccc; margin-bottom: 6px; padding-bottom: 15px; display: flex;  align-items: center; gap: 8px;"> <i class="fa-solid fa-plane-arrival"></i> <h4 style="padding: 0; margin: 0; color: #000; text-decoration: none; text-transform: capitalize;display: inline;">Arrival</h4></div>
                <div style="width: 75%;padding-left: 20px;">';
    if($this->input->post('arrival_airline') !=''){
    $flight_details.='
                <div class="flight-row" style="margin-bottom: 4px; display: flex; justify-content: space-between;">
                    <div class="label" style="font-size: 12px; color: #555; text-transform: uppercase;margin-bottom: 4px;">Airline:</div>
                    <div class="value" style="font-size: 14px; font-weight: 500; color: #2d3748;">&nbsp;&nbsp;'.$this->input->post('arrival_airline').'</div>
                </div>';
    }
    $flight_details.='<div class="flight-row" style="margin-bottom: 4px; display: flex; justify-content: space-between;">
                    <div class="label" style="font-size: 12px; color: #555; text-transform: uppercase;margin-bottom: 4px;">Time:</div>
                    <div class="value" style="font-size: 14px; font-weight: 500; color: #2d3748;">&nbsp;&nbsp;'.ucfirst($this->input->post('arrival_time')).'</div>
                </div>
                </div>
            </div>
            <div class="flight-card to" style="width: 100%;margin:5px 0px; display: flex;  padding: 12px; background-color: #fff;box-sizing: border-box;">
            
                <div class="card-header" style="width: 24%; font-size: 15px; font-weight: 600; color: #2e3b4e; border-right: dashed 1px #ccc; margin-bottom: 6px; padding-bottom: 15px; display: flex;  align-items: center; gap: 8px;"><i class="fa-solid fa-plane-departure"></i> <h4 style="padding: 0; margin: 0; color: #000; text-decoration: none; text-transform: capitalize;display: inline;">Departure</h4></div>
                <div style="width: 75%;padding-left: 20px;">';
                if($this->input->post('departing_airline') !=''){
    $flight_details.='
                <div class="flight-row" style="margin-bottom: 4px; display: flex; justify-content: space-between;">
                    <div class="label" style="font-size: 12px; color: #555; text-transform: uppercase;margin-bottom: 4px;">Airline:</div>
                    <div class="value" style="font-size: 14px; font-weight: 500; color: #2d3748;">&nbsp;&nbsp;'.$this->input->post('departing_airline').'</div>
                </div>';
    }
    $flight_details.='
                <div class="flight-row" style="margin-bottom: 4px; display: flex; justify-content: space-between;">
                    <div class="label" style="font-size: 12px; color: #555; text-transform: uppercase;margin-bottom: 4px;">Time:</div>
                    <div class="value" style="font-size: 14px; font-weight: 500; color: #2d3748;">&nbsp;&nbsp;'.ucfirst($this->input->post('departing_time')).'</div>
                </div>
                </div>
            </div>
        </div>
        </div>
</div>
</div>';


$enquiry_id = $postData['enquiry_id'];
$short_itinerary='<div class="title" style="padding: 12px 20px; background-color: #d6d8d9; text-align:center;margin-top: 0px; display: inline-block;
    width: 100%;    position: relative;    margin-bottom: -12px;
    box-sizing: border-box; justify-content: space-between; align-items: center;">
                   
                    <h4 style="padding: 0; margin: 0; color: #6060a9; text-decoration: none; text-transform: capitalize; flex: 1; text-align: center;">SHORT ITINERARY - '.$enquiry->number_of_nights.' NIGHT - '.($enquiry->number_of_nights+1).' DAYS</h4>
                   <b style="color:blue;text-decoration:none; white-space: nowrap;text-align: center;
    width: 100%;display: inline-block;">
                            <a style="color:blue;" href="' . base_url('brief-itinerary/' . base64_encode($enquiry_id)) . '" target="_blank">Click here for detailed itinerary.</a>
                        </b>
                    
                </div>';

if($postData['guideyes'] == 'yes'){
    $guide = $postData['driver_cum_guide'] == 'guide' ? 'Guide' : 'Driver Cum Guide';
}else{
    $guide = 'Driver';
}

if(!empty($vehicle_name))
{
    $vehicle_name = $vehicle_name;
}else{
    $vehicle_name = 'No Vehicle';
}

$country_lower = strtolower($country);
if ($country_lower === 'georgia') {
    $time_text = '9 Hrs (10AM – 7PM Only)';
} elseif ($country_lower === 'uzbekistan') {
    $time_text = '10 Hrs (10AM – 8PM Only)';
} else {
    // Default for Kazakhstan and any other country
    $time_text = '12 Hrs (10AM – 10PM Only)';
}
    
$inclusions=' <div style="background-color: #d6d8d9;padding-bottom: 10px;">
    <div class="title" style=" background-color: #d6d8d9; text-align: center;">
        <h4 style="padding: 12px 20px; margin: 0; color:red; text-decoration: none; text-transform: capitalize;">ABOVE PRICE INCLUDES</h4>
    </div>';
     if($this->input->post('hotel_status')=="yes"){
    $inclusions.='<div style="padding: 10px 15px;margin: 0 10px;background-color: #fff;">
    <h4 style="padding: 0; margin: 0; color: #000; text-decoration: none; text-transform: capitalize;display: inline;">Stay :</h4>
    <p style="padding: 0; margin: 0;display: inline;color:#555555;">As Mentioned Above</p>
    </div>';}

    $inclusions.='<div class="text">
    
        <div class="our-inclusion" style="padding: 0 10px;">
        
            <div class="inclusion-item" style="background-color: #fff;margin: 10px 0px;}">
            
                <div class="box" style="padding: 10px 0;width: 100%; height: 100%; border-left: solid 1px #ccc; background-color: #fff !important;">
                    <h4 style="padding-left: 12px;padding-top: 0; margin: 10px 0px;">Transportation & Guide Services</h4>
                    <ul style="margin:0; padding-left:25px;">';?>
                    <?php 
                      $vehicle_links = [];

                        if (!empty($transportation_cost) && (is_array($transportation_cost) || is_object($transportation_cost))) {
                            foreach ($transportation_cost as $d) {

                                $vehicle_links[] = '<a href="'.base_url('transport-details/'.base64_encode($d['transport_id'])).'" 
                                target="_blank" 
                                style="color:#555555; text-decoration:none; border-bottom:1px solid blue;">
                                '.$d['vehicle_name'].'
                                <span><img src="'.base_url('assets/images/camera_icon.png').'" alt="meal data not available" style="width: 30px;margin-left: 5px;vertical-align: middle;" ></span></a>';
                            }
                        }

                        $vehicle_names = implode(', ', $vehicle_links);
                     ?>  
                        <?php 
                        $inclusions .= '<li style="position:relative; color:#555555; margin-bottom:6px;">
                        All transfers & sightseeing by private vehicle (' . ($vehicle_name ? $vehicle_names : $vehicle_name) . ') for ' . $time_text . '
                        </li>
                        <li style="position:relative;  color:#555555; margin-bottom:6px;">Airport – hotel – airport transfers</li>';
                       
                        if (strtolower($country) == 'kazakhstan') {
                            $inclusions.='<li style="position:relative;  color:#555555; margin-bottom:6px;">Dinner Transfers Only</li>';
                        }
                        $inclusions.='<li style="position:relative;  color:#555555; margin-bottom:6px;">All transfers & sightseeing include services of an English-speaking '.$guide.'.</li>
                        <li style="position:relative;  color:#555555; margin-bottom:6px;">Airport meet & greet by our English-speaking staff.</li>';
                    if (!empty($postData['luggage_vehicle']))   {
                         $inclusions.='<li style="position:relative;  color:#555555; margin-bottom:6px;">Luggage Vehicle</li>';
                        }
                        
                       if (in_array(strtolower($country), ['georgia','uzbekistan'])) {
                            $inclusions.=  $output;
                        }
                    $inclusions.='</ul>
                </div>
            </div>';
                
            $meal_type_daywise_price =  $postData['meal_type_daywise_price'];
            $meal_data = json_decode($meal_type_daywise_price, true);
            $meal_counts = [];

            if (is_array($meal_data)) {
                foreach ($meal_data as $day => $meals) {
                    // $meals has keys like 'indian', 'international'
                    foreach ($meals as $meal_type_label => $meal_type_data) {
                        // $meal_type_data is an array with numeric keys (meal IDs)
                        foreach ($meal_type_data as $meal_id => $meal_details) {
                            // $meal_id is the actual meal ID (7, 9, 2, etc.)
                            if (isset($meal_counts[$meal_id])) {
                                $meal_counts[$meal_id]++;  // count occurrences across days/meals
                            } else {
                                $meal_counts[$meal_id] = 1;
                            }
                        }
                    }
                }
            }

        $inclusions.='
            <div class="inclusion-item" style="background-color: #fff;margin: 10px 0px;">
                <div class="box" style="padding: 10px 0;width: 100%; height: 100%; border-left: solid 1px #ccc; background-color: #fff !important;">
                    <h4 style="padding-left: 12px; padding-top: 0; margin: 10px 0px;">Entrance & Activities</h4>
                    <ul style="margin:0; padding-left:25px;">';
                    $inclusions.='
                    '.$itinerary_entry_ticket_html.'
                    '.$day_wise_entrance.'
                         ' . $activites;
                    if (!empty($postData['final_toll_price']) && $postData['final_toll_price'] > 0) {
                        $inclusions .= '<li style="color:#555555;">Toll Included</li>';
                    }
                    
                    if (strtolower($country) == 'uzbekistan' && $this->input->post('hotel_status') == "yes") {
                        $inclusions.='<li style="position:relative;  color:#555555; margin-bottom:6px;">Tourist tax is included.</li>';
                    }
                    $inclusions .= '</ul>
                </div>
            </div>';
            
          
            if($this->input->post('hotel_status') == "yes" || !empty($meal_counts)) {
            $inclusions .= '<div class="inclusion-item" style=" background-color: #fff; margin: 10px 0px;">
                <div class="box" style="padding: 10px 0;width: 100%; height: 100%; border-left: solid 1px #ccc; background-color: #fff !important;">
                    <h4 style="padding-left: 12px;padding-top: 0; margin: 10px 0px;">Meals</h4>
                    <ul style="margin:0; padding-left:12px; margin-left:12px;">';

                        if($this->input->post('hotel_status') == "yes") {
                                $inclusions .= "<li style='position:relative; color:#555555; margin-bottom:6px; margin-left:0px;'>Breakfast at your hotel.</li>";
                            }

                            $meal_ids = array_keys($meal_counts);

                            if (!empty($meal_ids)) {
                                $query = $this->db
                                    ->select('*')
                                    ->from('meal_per_person_cost')
                                    ->where_in('id', $meal_ids)
                                    ->where('status', 'active')
                                    ->get();
                            
                                $result = $query->result_array();
                            } else {
                                $result = [];
                            }

                            if (empty($saved_created_date) || (strtotime($saved_created_date) && date('Y-m-d', strtotime($saved_created_date)) > $cutoff_date)) {
                                foreach ($meal_counts as $type => $count) {
                                    if ($count > 0) {

                                        foreach ($result as $row) {

                                            if ($row['id'] == $type) {

                                                $buffetId   = base64_encode($row['id']);
                                                $buffetName = ucfirst($row['Buffet']);
                                                $remarks    = trim($row['remarks']);
                                                $cType    = trim($row['ctype']);

                                                // Check if remarks exist
                                                if (!empty($remarks)) {

                                                    // Create hyperlink only if remarks available
                                                    $url = base_url("meal-menu/" . $buffetId);

                                                    $buffetDisplay = '<a href="'.$url.'" target="_blank" 
                                                        style="color:#000; text-decoration:none; border-bottom:1px solid #007bff;" title="click on the link to view meal menu">
                                                        '.$buffetName.'
                                                    <span><img src="'.base_url('assets/images/camera_icon.png').'" alt="meal data not available" style="width: 30px;margin-left: 5px;vertical-align: middle;" ></span></a>';

                                                } else {

                                                    // Plain text if no remarks
                                                    $buffetDisplay = '<span style="font-weight:500;">'.$buffetName.'</span>';
                                                }

                                                $email_summary = $count . ' X ' . ucfirst($cType) . ' ' . $buffetDisplay;

                                                $inclusions .= "<li style='position:relative;color:#555;margin-bottom:6px;'>$email_summary</li>";

                                                break;
                                            }
                                        }
                                    }
                                }
                            } else {
                                foreach ($meal_counts as $meal_id => $count) {
                                    if ($count > 0) {
                                        // Find the matching meal record
                                        $buffet_name = null;
                                        foreach ($result as $row) {
                                            if ($row['id'] == $meal_id) {
                                                $buffet_name = ucfirst($row['Buffet']);
                                                break;
                                            }
                                        }
                                        if ($buffet_name) {
                                            $email_summary = $count . ' - ' . $buffet_name;
                                            $inclusions .= "<li style='position:relative; color:#555555; margin-bottom:6px;'>$email_summary</li>";
                                        }
                                    }
                                }
                            }

                    $inclusions.='</ul>
                </div>
                 </div>'; }
                
            $inclusions.='<div class="inclusion-item" style=" background-color: #fff; margin: 10px 0px;">
                <div class="box" style="padding: 10px 0;width: 100%; height: 100%; border-left: solid 1px #ccc; background-color: #fff !important;">
                    <h4 style="padding-left: 12px;padding-top: 5px; margin: 10px 0px;">Complimentary Services</h4>
                    <ul style="margin:0; padding-left:25px;">';
                    $mandatory_services_json = $form['mandatory_services'] ?? '[]';
                    $mandatory_services = json_decode($mandatory_services_json, true);
                        if (!empty($mandatory_services)) {
                            // $service_text1 = rtrim(explode("|", $mandatory_services[0]['service'])[0], "_");
                            // $price1        = explode("|", $mandatory_services[0]['service'])[1];
                            // $qnty1         = $mandatory_services[0]['qnty'];

                            // $service_text2 = rtrim(explode("|", $mandatory_services[1]['service'])[0], "_");
                            // $price2        = explode("|", $mandatory_services[1]['service'])[1];
                            // $qnty2         = $mandatory_services[1]['qnty'];

                            // $service_text3 = rtrim(explode("|", $mandatory_services[2]['service'])[0], "_");
                            // $price3        = explode("|", $mandatory_services[2]['service'])[1];
                            // $qnty3         = $mandatory_services[2]['qnty'];

                            // $service_text4 = rtrim(explode("|", $mandatory_services[3]['service'])[0], "_");
                            // $price4        = explode("|", $mandatory_services[3]['service'])[1];
                            // $qnty4         = $mandatory_services[3]['qnty'];
                             if (isset($mandatory_services[0]['service'])) {
                                $service_text1 = rtrim(explode("|", $mandatory_services[0]['service'])[0], "_");
                                $price1        = explode("|", $mandatory_services[0]['service'])[1];
                                $qnty1         = $mandatory_services[0]['qnty'];
                            }

                            if (isset($mandatory_services[1]['service'])) {
                                $service_text2 = rtrim(explode("|", $mandatory_services[1]['service'])[0], "_");
                                $price2        = explode("|", $mandatory_services[1]['service'])[1];
                                $qnty2         = $mandatory_services[1]['qnty'];
                            }

                            if (isset($mandatory_services[2]['service'])) {
                                $service_text3 = rtrim(explode("|", $mandatory_services[2]['service'])[0], "_");
                                $price3        = explode("|", $mandatory_services[2]['service'])[1];
                                $qnty3         = $mandatory_services[2]['qnty'];
                            }

                            if (isset($mandatory_services[3]['service'])) {
                                $service_text4 = rtrim(explode("|", $mandatory_services[3]['service'])[0], "_");
                                $price4        = explode("|", $mandatory_services[3]['service'])[1];
                                $qnty4         = $mandatory_services[3]['qnty'];
                            }


                            // $inclusions .= "<li style='position:relative;  color:#555555; margin-bottom:6px;'>$service_text3</li>";
                            // $inclusions .= "<li style='position:relative;  color:#555555; margin-bottom:6px;'>$service_text2</li>";
                            // $inclusions .= "<li style='position:relative;  color:#555555; margin-bottom:6px;'>$service_text4</li>";
                            // $inclusions .= "<li style='position:relative;  color:#555555; margin-bottom:6px;'>$service_text1</li>";
                            if (isset($mandatory_services[2]['service'])) $inclusions .= "<li style='color:#555;margin-bottom:6px;'>$service_text3</li>";
                            if (isset($mandatory_services[1]['service'])) $inclusions .= "<li style='color:#555;margin-bottom:6px;'>$service_text2</li>";
                            if (isset($mandatory_services[3]['service'])) $inclusions .= "<li style='color:#555;margin-bottom:6px;'>$service_text4</li>";
                            if (isset($mandatory_services[0]['service'])) $inclusions .= "<li style='color:#555;margin-bottom:6px;'>$service_text1</li>";


                            // foreach ($mandatory_services as $service) {
                            //     // print_r()
                                // $service_text = rtrim(explode("|", $service['service'])[0], "_");
                                // $price = explode("|", $service['service'])[1];
                                // $qnty = $service['qnty'];
                            //     $inclusions .= "<li style='position:relative;  color:#555555; margin-bottom:6px;'>{$service_text}</li>";
                            // }
                        } else {
                            $inclusions .="<li style='position:relative;  color:#555555; margin-bottom:6px;'>No mandatory services provided.</li>";
                        }
                    $inclusions.='</ul>
                </div>
            </div>
             
        </div>
    </div>
</div>';
$href = ($country === 'kazakhstan')
    ? 'href="' . base_url('assets/additional_activities.pdf') . '" target="_blank"'
    : '';
$activities_html='<br><span><b style="font-size: 18px;"><i class="fas fa-tasks"></i> Click here for <a ' . $href . '>Additional Activities.</b></a></span><br><br>';
$fremark = $postData['fremark'];
?>
<!DOCTYPE html><html><head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
       @media screen and (max-width:576px) {
        
            .flight-card{
                width:100% !important;
                margin-bottom: 5px;
            }
            tr.responsive-row {
            display: flex;
            flex-wrap: wrap;
            }
            tr.responsive-row>td{
                width:100% !important;
            }
        }

        th, td {
            padding:5px 5px 3px 5px;
         
        }
 
        .title {
      
            background-color: antiquewhite;
            background-color: #d6d8d9;
            text-align: center;
        }
        label {
            font-weight: bold;
        }
        
        .label {
            font-size: 12px;
            color: #778093;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .value {
            font-size: 14px;
            font-weight: 500;
            color: #2d3748;
        }
        .title>h4 {
            padding: 0;
            margin: 0;
            color: #000;
            text-decoration: none;
            text-transform: capitalize;
        }
        
        .box {
            width: 100%;
           
        }

        .box h4 {
            padding-left: 12px;
            padding-top: 12px;
        }

        .activites-item {
            background: #d6d8d9;
            display: flex;
            /* width: 33.33%; */
            padding: 8px 20px;
            margin-bottom: 6px;
        }

        .our-activites {
            display: flex;
        }

        .activites-item>div:nth-child(1) {
            width: 10%;
        }
        .activites-item>div:nth-child(2) {
            width: 6%;
        }
        .activites-item>div:nth-child(3) {
            width: 80%;
        }
        .our-activites>div {
            width: 33.33%;
        }
        .activites-item i {
            color: #6c6c6c;
        }

        .btn-container {
            text-align: center;
            margin-top: 40px;
        }

        #copyBtn {
            background: #4CAF50;
            color: white;
            font-size: 16px;
            font-weight: 600;
            padding: 12px 24px;
            border: none; 
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        #copyBtn:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0,0,0,0.15);
        }

        #copyBtn:active {
            transform: translateY(1px);
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
    </style>
    </head>

    <body style="max-width:1200px; margin:50px auto;">
        <div class="table-container" style="p:0; margin:0;" id ="emailBody">
            
            <!--<div class="header" style="background-color:#d6d8d9;margin: -50px 0 !important;;-->
            <!--display:flex; align-items:center; justify-content:space-between; padding:10px 20px;">-->
            
            <!--    <img style="max-width:95px;" src="https://crm.kazindmc.com/assets/images/login-logo.png" alt="">-->

            <!--    <span style="font-size:16px;color:#2e3b4e;max-width:600px;">-->
            <!--        <span style="font-weight:700;">The Most Trusted, Reliable & Innovative DMC for</span><br> <span style="text-transform:uppercase;">Armenia, Kazakhstan, Azerbaijan, Belarus, Georgia and Uzbekistan</span>-->
            <!--    </span>-->
            <!--</div>-->
            
             <table class="top-table header" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color:#d6d8d9;">
                        <tr>
                            <!-- Logo column -->
                            <td align="left" style="">
                            <img src="https://crm.kazindmc.com/assets/images/login-logo.png" alt="Logo" width="95" style="display:block; border:0; max-width:95px;">
                            </td>

                            <!-- Text column -->
                            <td align="right" style="font-size:15px;color:#2e3b4e;padding-right:8px;">
                            <span style="font-weight:700;">The Most Trusted, Reliable & Innovative DMC for</span><br>
                 
                            <span style="display: block;width: 100%;"><ul style="text-transform:uppercase;display: inline-flex;margin:0px;">
                            <!--<li style="padding-right: 18px;font-size: 12px;color:#B85C38;">Armenia</li>-->
                            <!--<li style="color:#ed1e88;padding-right: 18px;font-size: 12px;">Kazakhstan</li>-->
                            <!--<li style="color:#ec1f23;padding-right: 18px;font-size: 12px;">Azerbaijan</li>-->
                            <!--<li style="color:#d0a600;padding-right: 18px;font-size: 12px;">Belarus</li>-->
                            <!--<li style="color:#31448e;padding-right: 18px;font-size: 12px;">Georgia</li>-->
                            <!--<li style="color:#1ca9c9;font-size: 12px;">Uzbekistan</li>-->
                            <li style="color:#ed1e88;padding-right: 18px;font-size: 12px;">Kazakhstan</li>
                            <li style="color:#31448e;padding-right: 18px;font-size: 12px;">Georgia</li>
                            <li style="color:#ec1f23;padding-right: 18px;font-size: 12px;">Azerbaijan</li>
                            <li style="color:#1ca9c9;padding-right: 18px;font-size: 12px;">Uzbekistan</li>
                            <li style="padding-right: 18px;font-size: 12px;color:#B85C38;">Armenia</li>
                            <li style="color:#d0a600;font-size: 12px;">Belarus</li>
                            </ul></span>
                            
                            </td>
                        </tr>
                    </table>

            <table style="width:100%;">
               <?php  $check_in_date = date('d M Y', strtotime($enquiry->check_in_date)); 
                 $check_out_date = date('d M Y', strtotime($enquiry->check_out_date)); ?>
                <tr><td colspan="12" align="left">Dear Mr/Mrs <?= $this->input->post('agent_name'); ?>,</td></tr>
                <tr><td colspan="12" align="left">Greetings from Kazin DMC!!</td></tr>
                <tr><td colspan="12" align="left" style="padding-top: 20px;">Please find given below Commercial Proposal of (<?= ucfirst($country) ?>)<b> No of pax(<?=$total_persons?>)</b> <?php if($total_child > 0){ echo '- ('.$total_adults.' Adult, '.$total_child.' Child)'; } ?> <span style="color: #6060a9;"> <b>For <?= $enquiry->number_of_nights?>N</b>/<b><?=($enquiry->number_of_nights+1)?>D</b></span></td></tr>
                <tr><td colspan="12" align="left" style="padding-top: 10px;"><b>Check In:</b> <?= $check_in_date ?></td></tr>
                <tr><td colspan="12" align="left" style="padding-top: 10px;"><b>Check Out:</b> <?= $check_out_date ?></td></tr>
                <?php if($fremark !=''){?>
                <tr>
                    <td colspan="12" style="padding:0;">
                        <div style="background-color:#d6d8d9;padding:3px 3px;display:inline-block;">
                            <div style="background-color:#fff;padding:5px 8px;display:inline-block;line-height:20px;word-break:break-word;">
                                <strong style="color:#000;">Remark :</strong>
                                <span><?= $fremark; ?></span>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                <tr><td colspan="12" align="left" style="padding-top: 14px;"><?= $enquiry->number_of_nights;?>N Land Package (<?= (($this->input->post('hotel_status')=="yes")?'<label style="color:red;">With Hotel</label>':'<label style="color:red;">Without Hotel</label>')?>)</td></tr>
                
                <tr><td colspan="12" align="left"><?= $cost_html;?></td></tr>
                <tr><td colspan="12" align="left"><?php echo $inclusions; ?></td></tr>
                <tr><td colspan="12" align="left"><?php echo $flight_details; ?></td></tr>
                <tr><td colspan="12" align="left"><?php echo $short_itinerary; ?></td></tr>
                <tr><td colspan="12" align="left"><?php echo $only_itinerary_html; ?></td></tr>
                <br>
                <tr><td colspan="12" align="left"><?php echo $activities_html; ?></td></tr>
                
                <!--<tr><td colspan="12" align="left"><span style="text-decoration:underline;font-weight:bold;color:black;">IMPORTANT NOTE:</span> - -->
                <!--<div style="color:red;">1. Above quote is valid for 72 hrs</div>-->
                <!--<div style="color:red;">2. Above quote is subject to currency fluctuation</div>-->
                <!--<div style="color:red;">3. Today's ROE 1U$= <?= $currency->currency_abbr; ?>'<?= $postData['roe'] ? $postData['roe'] : $currency->country_currency_value; ?> Tenge</div>-->
                <!--<div style="color:red;">4. We encourage our partners to conduct due diligence and review hotel feedback online before making any bookings.</div>-->
                <!--</td></tr>-->
                <br><br>
                <!--<tr><td style="background-color:#d6d8d9;" colspan="12" align="left"><span style="color:#1974D2;text-decoration:underline;font-weight:bold;">EXCLUSIONS:</span><br><?= $this->input->post('exclusions')?></td></tr>  -->
                <!--<tr><td style="background-color:#d6d8d9;" colspan="12" align="left"><span style="color:#1974D2;text-decoration:underline;font-weight:bold;">IMPORTANT NOTES:</span><br><?= $this->input->post('important_notes')?></td></tr>  -->
                <!--<tr><td style="background-color:#d6d8d9;" colspan="12" align="left"><span style="color:#1974D2;text-decoration:underline;font-weight:bold;">CANCELLATION POLICY:</span><br><?= $this->input->post('cancellation_policy')?></td></tr>  -->
               
                <tr class="responsive-row">
                    <td colspan="12" style="background-color:#d6d8d9;padding-top: 10px;display: block;margin-bottom: 4px;"  align="left"><span style="color:#1974D2;text-decoration:underline;font-weight:bold;padding-left: 15px;">EXCLUSIONS:</span><br><?= $this->input->post('exclusions')?>
                
                </td>
                </tr>
                <tr>
                    <td style="background-color:#d6d8d9;padding-top: 10px;display: block;margin-bottom: 4px;"  align="left"><span style="color:#1974D2;text-decoration:underline;font-weight:bold;padding-left: 15px;
                         display: inline-block;">IMPORTANT NOTES:</span><br><div style="padding-left:24px;margin-top:5px;"> 
                         <div style="color:red;">1. Above quote is valid for 72 hrs</div>
                         <div style="color:red;">2. Above quote is subject to currency fluctuation</div>
                        <div style="color:red;">3. This costing is calculated at an ROE  of 1 USD = <?= $postData['roe'] ? $postData['roe'] : $currency->country_currency_value; ?> <?= $currency_abbr; ?>.</div>

                        <div style="color:red;">4. We encourage our partners to conduct due diligence and review hotel feedback online before making any bookings.</div></div><?= $this->input->post('important_notes')?>
            
                    </td>
                </tr>
                <tr>
            <td style="background-color:#d6d8d9;padding-top: 10px;display: block;margin-bottom: 4px;">
               
                <span style="color:#1974D2;text-decoration:underline;font-weight:bold;padding-left: 15px;">CANCELLATION POLICY:</span><br><div style="padding-left: 20px;"><?= $this->input->post('cancellation_policy')?></div>
            </td>  
                </tr>  
                <!--<tr><td colspan="12" align="left" height="25px"></td></tr>-->
                <!--<tr><td colspan="12" align="left">Regards,</td></tr>-->
                <!--<tr><td colspan="12" align="left">Jasmine<br>OPS - FIT DESK (KAZAKHSTAN)</td></tr>-->
            </table>
        </div>
    </body>
</html>

<!-- Copy button -->
<?php $email_preview = $this->input->get('email');?>
<!-- Copy button -->
<div class="btn-container" <?= ($email_preview === 'preview') ? 'style="display:none;"' : '' ?>>
    <button id="copyBtn">Copy Email Body</button>
</div>
<script>
    document.getElementById("copyBtn").addEventListener("click", function () {
        let emailBody = document.getElementById("emailBody").innerHTML;

        // Use Clipboard API with HTML support
        navigator.clipboard.write([
            new ClipboardItem({
                "text/html": new Blob([emailBody], { type: "text/html" }),
                "text/plain": new Blob([emailBody], { type: "text/plain" }) // fallback plain text
            })
        ]).then(function () {
            alert("Email body with design copied! Paste it into your email.");
        }).catch(function (err) {
            alert("Failed to copy: " + err);
        });
    });
</script>
</body>
</html>
