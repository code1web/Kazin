<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>Original Budget Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #fff;
        }
        .budget-report {
            width: 100%;
            border-collapse: collapse;
        }
        .budget-report th, .budget-report td {
            border: 2px solid #161616ff;
            padding: 4px;
            text-align: center;

        }
        .budget-report th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .header-section {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-bottom: 3px solid #adadad;
        }
        .total-row {
            background-color: #e8f4fd;
            font-weight: bold;
        }
        .service-row {
            background-color: #fff;
        }
        .date-row {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .main-title {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .sub-title {
            font-size: 20px;
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
    <style>
        .budget-report {
            border-collapse: collapse;
            width: 100%;
        }
        .budget-report th, .budget-report td {
            border: 1px solid #000000;
            padding: 5px 8px;
            text-align: center;
        }
        .date-gap-row {
            height: 15px;
            background-color: #f5f5f5;
        }
        .total-row {
            font-weight: bold;
        }
        .value-display {
            padding: 3px;
            display: block;
            min-height: 24px;
        }
        .card {
            margin: 1% 10%;
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
        }
        body {
            background-color: #ededed;
        }
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
            flex-direction: column;
        }
        .loading-spinner {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .spinner {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 2s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner">
        <div class="spinner"></div>
        <h4>Generating PDF...</h4>
        <p>Please wait while we generate your budget report.</p>
    </div>
</div>
<div class="card">
    <div class="header-section">
        <div class="main-title text-center">ORIGINAL BUDGET REPORT | <?php echo date('d M Y', strtotime($report->check_in_date)); ?> - <?php echo date('d M Y', strtotime($report->check_out_date)); ?></div>
        <div style="display: flex; justify-content: center; column-gap: 83px;"> 
        <div class="sub-title">
            <?php 
            $company_name = '';
            if (!empty($report->company_id)) {
                $company = $this->db
                    ->select('name')
                    ->from('company')
                    ->where('company_id', $report->company_id)
                    ->get()
                    ->row();

                if (!empty($company->name)) {
                    $company_name = $company->name;
                }
            }
            echo $company_name ; ?> - <?php echo $report->enquiry_no ?? ''; ?>
        </div>
        <div class="sub-title">Person - <?php echo $report->number_persons + $report->number_child; ?></div>
        </div>
    </div>

<?php
$guideCosts = json_decode($report->guide_cost, true);
$ticketCosts = json_decode($report->ticket_cost ?? '[]', true);
$mandatoryServices = json_decode($report->mandatory_services ?? '[]', true);
$mandatoryChildServices = json_decode($report->child_mandatory_services ?? '[]', true);
$outside_cost = json_decode($report->outside_cost ?? '[]', true);
$activity_cost = json_decode($report->activity_cost ?? '[]', true);
$entrance_cost = json_decode($report->entrance_cost ?? '[]', true);
$dinner_transfer_data = json_decode($report->dinner_transfer_data ?? '[]', true);
$hotel_cost = json_decode($report->hotel_cost ?? '[]', true);
$totalTransport = $report->total_transport ?? 0;
$discount_bundle_price = $report->discount_bundle_price ?? 0;
$guide_details = $report->guide_details ?? '';
$itinerary_details = $report->itinerary_details ?? '';
$meal_type_daywise_price = $report->meal_type_daywise_price ?? '';
$entertainment_daywise_price = $report->daywise_entertainment ?? '';
$cnb = $report->cnb ?? '';
$cnb_count = $report->cnb_count ?? '';
$cwb = $report->cwb ?? '';
$cwb_count = $report->cwb_count ?? '';
$driverCosts = json_decode($report->driver_cost ?? '[]', true);

// Parse meal data
$mealData = [];
if ($meal_type_daywise_price) {
    $mealData = json_decode($meal_type_daywise_price, true);
}

$entertainmentData = [];
if ($entertainment_daywise_price) {
    $entertainmentData = json_decode($entertainment_daywise_price, true);
}

$startDate = $report->check_in_date ?? date('Y-m-d');
$endDate = $report->check_out_date ?? date('Y-m-d', strtotime($startDate . ' + 6 days'));

$startDateTime = new DateTime($startDate);
$endDateTime = new DateTime($endDate);
$totalDays = $endDateTime->diff($startDateTime)->days + 1;
$lastDay = $totalDays - 1;

$exchangeRate = $report->roe;

$currency_query = $this->db
    ->select('currency_abbr')
    ->from('currency_value')
    ->where('currency_name', $report->currency)
    ->get();

if ($currency_query->num_rows() > 0) {
    $currency_data = $currency_query->row();
    $currency_abbr = $currency_data->currency_abbr;
} else {
    $currency_abbr ='';
}

$itineraryDays = [];
if ($itinerary_details) {
    $itineraryData = json_decode($itinerary_details, true);
    if ($itineraryData && is_array($itineraryData)) {
        foreach ($itineraryData as $dayKey => $dayData) {
            $dayNumber = (int)str_replace('itinerary_sites_id_', '', $dayKey) - 1; 
            if ($dayNumber >= 0) {
                $itineraryDays[$dayNumber] = $dayData['itinerary'] ?? [];
            }
        }
    }
}

$itemsByDate = [];

function addItemToDate(&$itemsByDate, $startDate, $dayNumber, $service, $frequency, $rate, $total, $type = 'service', $remarks = '', $itemId = '') {
    $dateKey = date('Y-m-d', strtotime($startDate . ' + ' . $dayNumber . ' days'));
    $displayDate = date('d M', strtotime($startDate . ' + ' . $dayNumber . ' days'));
    
    if (!isset($itemsByDate[$dateKey])) {
        $itemsByDate[$dateKey] = [
            'display_date' => $displayDate,
            'date_key' => $dateKey,
            'items' => []
        ];
    }
    
    $itemsByDate[$dateKey]['items'][] = [
        'service' => $service,
        'frequency' => $frequency,
        'rate' => $rate,
        'total' => $total,
        'type' => $type,
        'remarks' => $remarks,
        'item_id' => $itemId ?: uniqid()
    ];
}

function generateItemId($type, $index) {
    return $type . '_' . $index;
}

if ($guideCosts && is_array($guideCosts)) {
    foreach ($guideCosts as $index => $guideDay) {
        $dayNumber = $guideDay['day'];
        $rate = ($guideDay['qty'] > 0 && $guideDay['total'] > 0) ? 
                $guideDay['total'] / $guideDay['qty'] : 0;
        
        $itemId = generateItemId('guide', $index);
        
        addItemToDate(
            $itemsByDate,
            $startDate,
            $dayNumber,
            'Day Guide',
            $guideDay['qty'],
            $rate,
            $guideDay['total'],
            'guide',
            '',
            $itemId
        );
    }
}

// $mark_final_date = $report->modified;
// $cutoff_date = '2026-04-17';
// if($mark_final_date >= $cutoff_date){
//     // 1. Safely retrieve and decode data
//     $hotel_cost = $report->hotel_cost ?? [];
//     if (is_string($hotel_cost)) {
//         $hotel_cost = json_decode($hotel_cost, true);
//         if (json_last_error() !== JSON_ERROR_NONE) $hotel_cost = [];
//     }
//     if (!is_array($hotel_cost)) $hotel_cost = [];

//     $room_breakdown_data = $report->room_breakdown ?? [];
//     if (is_string($room_breakdown_data)) {
//         $room_breakdown_data = json_decode($room_breakdown_data);
//     }
//     if (!is_array($room_breakdown_data) && !is_object($room_breakdown_data)) {
//         $room_breakdown_data = [];
//     }

//     // 2. Helper variables
//     $markup_split = $report->markup_split ?? 'no';
//     $startDate = $report->from_date ?? $report->trip_start_date ?? date('Y-m-d');
//     $dayNumber = 0; // Change if hotels start on different days

//     // 3. Build lookup arrays from room_breakdown
//     $adultLookup = []; 
//     $childLookup = [];

//     foreach ($room_breakdown_data as $breakdown) {
//         $hotel = $breakdown->hotel_name ?? '';
//         $category = $breakdown->category_name ?? '';
        
//         // Check if 'rooms' exists and is an array/object before looping
//         if (isset($breakdown->rooms) && (is_array($breakdown->rooms) || is_object($breakdown->rooms))) {
//             foreach ($breakdown->rooms as $room) {
//                 if ($room->type === 'adult') {
//                     $key = $hotel . '|' . $category . '|' . $room->capacity;
//                     $adultLookup[$key] = ($adultLookup[$key] ?? 0) + $room->count;
//                 } elseif ($room->type === 'child') {
//                     $roomTypeName = $room->room_type;
//                     if (stripos($roomTypeName, 'CNB') !== false) {
//                         $childKey = $hotel . '|' . $category . '|CNB';
//                         $childLookup[$childKey] = ($childLookup[$childKey] ?? 0) + $room->count;
//                     } elseif (stripos($roomTypeName, 'CWB') !== false) {
//                         $childKey = $hotel . '|' . $category . '|CWB';
//                         $childLookup[$childKey] = ($childLookup[$childKey] ?? 0) + $room->count;
//                     }
//                 }
//             }
//         }
//         // Optional: else log or ignore missing rooms
//     }

//     // 4. Occupancy capacity mapping
//     $occupancyMapping = [
//         'Single Occupancy' => 1,
//         'Double Occupancy' => 2,
//         'Triple Occupancy' => 3,
//         'Quad Occupancy'   => 4,
//         'Quint Occupancy'  => 5,
//         'Sext Occupancy'   => 6
//     ];

//     $hotelCostTotal = 0;
//     $hotelItems = [];

//     // 5. Process hotel_cost
//     foreach ($hotel_cost as $hotelCategory => $hotels) {
//         foreach ($hotels as $hotelNameRaw => $roomData) {
//             // Clean hotel name (remove trailing _1_2_3_5 etc.)
//             $cleanHotelName = preg_replace('/_\d+(?:_\d+)*$/', '', $hotelNameRaw);

//             // Detect format (new vs old) – we assume new format because of the cutoff date
//             $isNewFormat = isset($roomData['hotel_id']) || isset($roomData['hotel_city']) || isset($roomData['nights']);

//             if ($isNewFormat) {
//                 // ---------- NEW FORMAT ----------
//                 $hotelNights = $roomData['nights'] ?? [];
//                 $totalNightsForHotel = count($hotelNights);

//                 foreach ($roomData as $key => $value) {
//                     // Skip meta fields
//                     if (in_array($key, ['hotel_id', 'hotel_city', 'nights', 'hotel_name'])) continue;

//                     // Extract room type and nights from key like "Deluxe Room (king Bed)_nights_1_2_3_5"
//                     if (strpos($key, '_nights_') !== false) {
//                         $parts = explode('_nights_', $key);
//                         $roomType = $parts[0];
//                         $nightNumbers = explode('_', $parts[1]);
//                         $nightsCount = count($nightNumbers);
//                     } else {
//                         $roomType = $key;
//                         $nightsCount = $totalNightsForHotel;
//                     }

//                     // Ensure $value is an array
//                     if (!is_array($value)) {
//                         $value = [$value];
//                     }

//                     foreach ($value as $occupancyString) {
//                         if (!is_string($occupancyString) || strpos($occupancyString, '__') === false) continue;
//                         list($occupancyType, $cost) = explode('__', $occupancyString);
//                         $cost = (int)$cost;

//                         // --- Adult occupancy ---
//                         if (isset($occupancyMapping[$occupancyType])) {
//                             $capacity = $occupancyMapping[$occupancyType];
//                             $lookupKey = $cleanHotelName . '|' . $roomType . '|' . $capacity;
//                             $roomCount = $adultLookup[$lookupKey] ?? 0;
//                             if ($roomCount == 0) continue;

//                             $serviceName = "$cleanHotelName - $roomType ($occupancyType)";
//                             $frequency = $roomCount;

//                             if ($markup_split == 'yes') {
//                                 $rate = $cost; // per room per night
//                                 $total = $rate * $roomCount * $nightsCount;
//                             } else {
//                                 $rate = $cost * $capacity; // per room per night
//                                 $total = $rate * $roomCount * $nightsCount;
//                             }

//                             $hotelItems[] = [
//                                 'name'      => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate'      => $rate,
//                                 'total'     => $total,
//                                 'type'      => 'hotel_adult'
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                         // --- CNB ---
//                         elseif ($occupancyType === 'CNB Occupancy') {
//                             $lookupKey = $cleanHotelName . '|' . $roomType . '|CNB';
//                             $childCount = $childLookup[$lookupKey] ?? 0;
//                             if ($childCount == 0) continue;

//                             $serviceName = "$cleanHotelName - $roomType (CNB)";
//                             $frequency = $childCount;
//                             $rate = $cost;
//                             $total = ($markup_split == 'yes') ? $rate * $frequency * $nightsCount : $rate * $frequency;

//                             $hotelItems[] = [
//                                 'name'      => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate'      => $rate,
//                                 'total'     => $total,
//                                 'type'      => 'hotel_cnb'
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                         // --- CWB ---
//                         elseif ($occupancyType === 'CWB Occupancy') {
//                             $lookupKey = $cleanHotelName . '|' . $roomType . '|CWB';
//                             $childCount = $childLookup[$lookupKey] ?? 0;
//                             if ($childCount == 0) continue;

//                             $serviceName = "$cleanHotelName - $roomType (CWB)";
//                             $frequency = $childCount;
//                             $rate = $cost;
//                             $total = ($markup_split == 'yes') ? $rate * $frequency * $nightsCount : $rate * $frequency;

//                             $hotelItems[] = [
//                                 'name'      => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate'      => $rate,
//                                 'total'     => $total,
//                                 'type'      => 'hotel_cwb'
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                     }
//                 }
//             } else {
//                 foreach ($roomData as $roomType => $occupancyArray) {
//                     $lookupKey = $cleanHotelName . '|' . $roomType;
//                     $roomsBreakdown = $breakdownLookup[$lookupKey] ?? [];

//                     foreach ($occupancyArray as $occupancyString) {
//                         if (!is_string($occupancyString) || strpos($occupancyString, '__') === false) continue;
//                         list($occupancyType, $cost) = explode('__', $occupancyString);
//                         $cost = (int)$cost;

//                         // Adult occupancies
//                         if (isset($occupancyMapping[$occupancyType])) {
//                             $capacity = $occupancyMapping[$occupancyType]['capacity'];
//                             $roomCount = 0;
//                             foreach ($roomsBreakdown as $roomObj) {
//                                 if ($roomObj->type === 'adult' && $roomObj->capacity == $capacity) {
//                                     $roomCount = $roomObj->count;
//                                     break;
//                                 }
//                             }
//                             if ($roomCount == 0) {
//                                 // Optional: fallback to 1 if you trust the data
//                                 // $roomCount = 1;
//                                 continue; // skip if no room count found
//                             }

//                             $serviceName = "$cleanHotelName - $roomType ($occupancyType)";
//                             $frequency = $roomCount;

//                             if ($markup_split == 'yes') {
//                                 $rate = $cost;
//                                 $total = $rate * $roomCount * $tripNights;
//                             } else {
//                                 $rate = $cost * $capacity;
//                                 $total = $rate * $roomCount * $tripNights;
//                             }

//                             $hotelItems[] = [
//                                 'name' => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate' => $rate,
//                                 'total' => $total,
//                                 'type' => 'hotel_adult',
//                                 'room_type' => $occupancyType,
//                                 'room_count' => $roomCount,
//                                 'capacity' => $capacity,
//                                 'nights' => $tripNights,
//                                 'cost_per_person' => $cost,
//                                 'markup_split' => $markup_split
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                         // CNB
//                         elseif ($occupancyType === 'CNB Occupancy' && $cnb_count > 0) {
//                             $serviceName = "$cleanHotelName - $roomType (CNB)";
//                             $frequency = $cnb_count;

//                             $rate = $cost;
//                             $total = ($markup_split == 'yes') ? $rate * $frequency * $tripNights : $rate * $frequency;

//                             $hotelItems[] = [
//                                 'name' => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate' => $rate,
//                                 'total' => $total,
//                                 'type' => 'hotel_cnb',
//                                 'nights' => $tripNights,
//                                 'markup_split' => $markup_split
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                         // CWB (same pattern)
//                         elseif ($occupancyType === 'CWB Occupancy' && $cwb_count > 0) {
//                             $serviceName = "$cleanHotelName - $roomType (CWB)";
//                             $frequency = $cwb_count;

//                             $rate = $cost;
//                             $total = ($markup_split == 'yes') ? $rate * $frequency * $tripNights : $rate * $frequency;

//                             $hotelItems[] = [
//                                 'name' => $serviceName,
//                                 'frequency' => $frequency,
//                                 'rate' => $rate,
//                                 'total' => $total,
//                                 'type' => 'hotel_cwb',
//                                 'nights' => $tripNights,
//                                 'markup_split' => $markup_split
//                             ];
//                             $hotelCostTotal += $total;
//                         }
//                     }
//                 }
//             }
//         }
//     }

//     foreach ($hotelItems as $index => $item) {
//         $itemId = generateItemId('hotel_' . $item['type'], md5($item['name']) . '_' . $index);
        
//         addItemToDate(
//             $itemsByDate,
//             $startDate,
//             $dayNumber,
//             $item['name'],      // service name
//             $item['frequency'], // frequency
//             $item['rate'],      // rate
//             $item['total'],     // total
//             'hotel',            // type (used for row styling)
//             '',                 // meal period (not used)
//             $itemId
//         );
//     }

// }else{
//     if (empty($report->room_breakdown)) {
//         // HOTEL COSTS - Handle both formats with CNB/CWB separate rows
//         $hotelCostTotal = 0;
//         if ($hotel_cost && is_array($hotel_cost)) {
//             $dayNumber = 0; 
//             $hotelItems = []; // Array to store all hotel items
            
//             $cnb = $report->cnb ?? 0;
//             $cnb_count = $report->cnb_count ?? 0;
//             $cwb = $report->cwb ?? 0;
//             $cwb_count = $report->cwb_count ?? 0;
            
//             foreach ($hotel_cost as $hotelCategory => $hotels) {
//                 foreach ($hotels as $hotelName => $roomData) {
//                     // New format with hotel_id, hotel_city, nights
//                     if (isset($roomData['hotel_id']) || isset($roomData['hotel_city'])) {
//                         $nights = $roomData['nights'] ?? 1;
                        
//                         foreach ($roomData as $key => $value) {
//                             if (in_array($key, ['hotel_id', 'hotel_city', 'nights'])) {
//                                 continue;
//                             }
//                             if (is_array($value)) {
//                                 foreach ($value as $occupancyData) {
//                                     if (is_string($occupancyData) && strpos($occupancyData, '__') !== false) {
//                                         $parts = explode('__', $occupancyData);
//                                         $occupancyType = $parts[0] ?? '';
//                                         $cost = (int)$parts[1] ?? 0;
                                        
//                                         // Calculate per night cost
//                                         $perNightCost = $cost;
//                                         $totalCost = $cost * (int)$nights;
                                        
//                                         // Create separate items for each occupancy type
//                                         switch($occupancyType) {
//                                             case 'Single Occupancy':
//                                             case 'Double Occupancy': 
//                                             case 'Triple Occupancy':
//                                                 $serviceName = "$hotelName ($occupancyType)";
//                                                 $frequency = $report->number_persons ?? 1;
//                                                 $rate = $perNightCost * $frequency;
//                                                 $total = $totalCost * $frequency;
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_adult'
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                                 break;
                                                
//                                             case 'CNB Occupancy':
//                                                 if ($cnb > 0 && $cnb_count > 0) {
//                                                     $serviceName = "$hotelName (CNB Occupancy)";
//                                                     $frequency = $cnb_count;
//                                                     $rate = $perNightCost * $frequency;
//                                                     $total = $totalCost * $frequency;
                                                    
//                                                     $hotelItems[] = [
//                                                         'name' => $serviceName,
//                                                         'frequency' => $frequency,
//                                                         'rate' => $rate,
//                                                         'total' => $total,
//                                                         'type' => 'hotel_cnb'
//                                                     ];
//                                                     $hotelCostTotal += $total;
//                                                 }
//                                                 break;
                                                
//                                             case 'CWB Occupancy':
//                                                 if ($cwb > 0 && $cwb_count > 0) {
//                                                     $serviceName = "$hotelName (CWB Occupancy)";
//                                                     $frequency = $cwb_count;
//                                                     $rate = $perNightCost * $frequency;
//                                                     $total = $totalCost * $frequency;
                                                    
//                                                     $hotelItems[] = [
//                                                         'name' => $serviceName,
//                                                         'frequency' => $frequency,
//                                                         'rate' => $rate,
//                                                         'total' => $total,
//                                                         'type' => 'hotel_cwb'
//                                                     ];
//                                                     $hotelCostTotal += $total;
//                                                 }
//                                                 break;
//                                         }
//                                     }
//                                 }
//                             }
//                         }
//                     } 
//                     // Old format - direct room types
//                     else {
//                         foreach ($roomData as $roomType => $occupancies) {
//                             foreach ($occupancies as $occupancyData) {
//                                 if (is_string($occupancyData) && strpos($occupancyData, '__') !== false) {
//                                     $parts = explode('__', $occupancyData);
//                                     $occupancyType = $parts[0] ?? '';
//                                     $cost = (int)$parts[1] ?? 0;
                                    
//                                     switch($occupancyType) {
//                                         case 'Single Occupancy':
//                                         case 'Double Occupancy': 
//                                         case 'Triple Occupancy':
//                                             $serviceName = "$hotelName ($occupancyType)";
//                                             $frequency = $report->number_persons ?? 1;
//                                             $rate = $cost;
//                                             $total = $cost * $frequency;
                                            
//                                             $hotelItems[] = [
//                                                 'name' => $serviceName,
//                                                 'frequency' => $frequency,
//                                                 'rate' => $rate,
//                                                 'total' => $total,
//                                                 'type' => 'hotel_adult'
//                                             ];
//                                             $hotelCostTotal += $total;
//                                             break;
                                            
//                                         case 'CNB Occupancy':
//                                             if ($cnb > 0 && $cnb_count > 0) {
//                                                 $serviceName = "$hotelName (CNB Occupancy)";
//                                                 $frequency = $cnb_count;
//                                                 $rate = $cost;
//                                                 $total = $cost * $frequency;
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_cnb'
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                             }
//                                             break;
                                            
//                                         case 'CWB Occupancy':
//                                             if ($cwb > 0 && $cwb_count > 0) {
//                                                 $serviceName = "$hotelName (CWB Occupancy)";
//                                                 $frequency = $cwb_count;
//                                                 $rate = $cost;
//                                                 $total = $cost * $frequency;
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_cwb'
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                             }
//                                             break;
//                                     }
//                                 }
//                             }
//                         }
//                     }
//                 }
//             }
            
//             // Add all hotel items to itemsByDate
//             foreach ($hotelItems as $index => $item) {
//                 $itemId = generateItemId('hotel_' . $item['type'], md5($item['name']) . '_' . $index);
                
//                 addItemToDate(
//                     $itemsByDate,
//                     $startDate,
//                     $dayNumber,
//                     $item['name'],
//                     $item['frequency'],
//                     $item['rate'],
//                     $item['total'],
//                     'hotel',
//                     '',
//                     $itemId
//                 );
//             }
//         }
//     }else{
//         // 07 Feb 2026 updated 
//         $hotelCostTotal = 0;
//         if ($hotel_cost && is_array($hotel_cost)) {
//             $dayNumber = 0; 
//             $hotelItems = []; 
            
//             $roomBreakdown = [];
//             if (!empty($report->room_breakdown)) {
//                 $roomBreakdown = json_decode($report->room_breakdown, true);
//             }
            
//             $markup_split = $report->markup_split ?? 'no';
            
//             $cnb = $report->cnb ?? 0;
//             $cnb_count = $report->cnb_count ?? 0;
//             $cwb = $report->cwb ?? 0;
//             $cwb_count = $report->cwb_count ?? 0;
            
//             // Mapping from occupancy type to room type key and capacity
//             $occupancyMapping = [
//                 'Single Occupancy' => ['key' => 'single', 'capacity' => 1],
//                 'Double Occupancy' => ['key' => 'double', 'capacity' => 2],
//                 'Triple Occupancy' => ['key' => 'triple', 'capacity' => 3],
//                 'Quad Occupancy' => ['key' => 'quad', 'capacity' => 4],
//                 'Quint Occupancy' => ['key' => 'quint', 'capacity' => 5],
//                 'Sext Occupancy' => ['key' => 'sext', 'capacity' => 6]
//             ];
            
//             foreach ($hotel_cost as $hotelCategory => $hotels) 
//             {
//                 foreach ($hotels as $hotelName => $roomData) 
//                 {
//                     $cleanHotelName = preg_replace('/_\d+(?:_\d+)*$/', '', $hotelName);
                    
//                     $isNewFormat = isset($roomData['hotel_id']) || isset($roomData['hotel_city']) || isset($roomData['nights']);
                    
//                     if ($isNewFormat) {
//                         $hotel_id = $roomData['hotel_id'] ?? 0;
//                         $hotel_city = $roomData['hotel_city'] ?? '';
//                         $hotel_nights = $roomData['nights'] ?? [];
                        
//                         foreach ($roomData as $key => $value) {
//                             if (in_array($key, ['hotel_id', 'hotel_city', 'nights', 'hotel_name'])) {
//                                 continue;
//                             }
                            
//                             if (is_array($value)) {
//                                 $roomTypeNights = [];
//                                 if (strpos($key, '_nights_') !== false) {
//                                     $parts = explode('_nights_', $key);
//                                     if (isset($parts[1])) {
//                                         $nightNumbers = explode('_', $parts[1]);
//                                         $roomTypeNights = array_map('intval', $nightNumbers);
//                                     }
//                                 }
                                
//                                 $nightsCount = count($roomTypeNights);
//                                 if ($nightsCount == 0) {
//                                     $nightsCount = count($hotel_nights);
//                                 }
                                
//                                 foreach ($value as $occupancyData) {
//                                     if (is_string($occupancyData) && strpos($occupancyData, '__') !== false) {
//                                         $parts = explode('__', $occupancyData);
//                                         $occupancyType = $parts[0] ?? '';
//                                         $cost = (int)$parts[1] ?? 0;
                                        
//                                         if (isset($occupancyMapping[$occupancyType])) {
//                                             $mapping = $occupancyMapping[$occupancyType];
//                                             $roomTypeKey = $mapping['key'];
//                                             $capacity = $mapping['capacity'];
                                            
//                                             $roomCount = $roomBreakdown[$roomTypeKey]['room_count'] ?? 0;
                                            
//                                             if ($roomCount > 0) {
//                                                 $serviceName = "$cleanHotelName ($occupancyType)";
//                                                 $frequency = $roomCount;
                                                
//                                                 if ($markup_split == 'yes') {
//                                                     $rate = $cost * $nightsCount; // Cost per room per night
//                                                     $total = ($rate * $roomCount); 
//                                                 } else {
//                                                     $rate = $cost * $capacity; 
//                                                     $total = ($cost * $capacity * $roomCount); // (cost per person * capacity * room count) * nights
//                                                 }
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_adult',
//                                                     'room_type' => $occupancyType,
//                                                     'room_count' => $roomCount,
//                                                     'capacity' => $capacity,
//                                                     'nights' => $nightsCount,
//                                                     'cost_per_person' => $cost,
//                                                     'markup_split' => $markup_split,
//                                                     'format' => 'new'
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                             }
//                                         } 
//                                         // Handle CNB and CWB
//                                         elseif ($occupancyType === 'CNB Occupancy') {
//                                             if ($cnb > 0 && $cnb_count > 0) {
//                                                 $serviceName = "$cleanHotelName (CNB Occupancy)";
//                                                 $frequency = $cnb_count;
                                                
//                                                 // For CNB, always use per child calculation
                                                
//                                                 if ($markup_split == 'yes') {
//                                                     $rate = $cost;
//                                                     $total = ($cost * $frequency) * $nightsCount;
//                                                 } else {
//                                                     $rate = $cost; // Cost per child per night
//                                                     $total = ($cost * $frequency); // (cost per person * capacity * room count) * nights
//                                                 }
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_cnb',
//                                                     'nights' => $nightsCount,
//                                                     'markup_split' => $markup_split
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                             }
//                                         }
//                                         elseif ($occupancyType === 'CWB Occupancy') {
//                                             if ($cwb > 0 && $cwb_count > 0) {
//                                                 $serviceName = "$cleanHotelName (CWB Occupancy)";
//                                                 $frequency = $cwb_count;
                                                
//                                                 // For CWB, always use per child calculation
//                                                 // $rate = $cost; // Cost per child per night
//                                                 // $total = ($cost * $frequency) * $nightsCount;
//                                                 if ($markup_split == 'yes') {
//                                                     $rate = $cost;
//                                                     $total = ($cost * $frequency) * $nightsCount;
//                                                 } else {
//                                                     $rate = $cost; // Cost per child per night
//                                                     $total = ($cost * $frequency); // (cost per person * capacity * room count) * nights
//                                                 }
                                                
//                                                 $hotelItems[] = [
//                                                     'name' => $serviceName,
//                                                     'frequency' => $frequency,
//                                                     'rate' => $rate,
//                                                     'total' => $total,
//                                                     'type' => 'hotel_cwb',
//                                                     'nights' => $nightsCount,
//                                                     'markup_split' => $markup_split
//                                                 ];
//                                                 $hotelCostTotal += $total;
//                                             }
//                                         }
//                                     }
//                                 }
//                             }
//                         }
//                     } 
//                     // Old format - direct room types
//                     else {
//                         // For old format, get trip nights
//                         $tripNights =  1;
                        
//                         foreach ($roomData as $roomType => $occupancies) {
//                             foreach ($occupancies as $occupancyData) {
//                                 if (is_string($occupancyData) && strpos($occupancyData, '__') !== false) {
//                                     $parts = explode('__', $occupancyData);
//                                     $occupancyType = $parts[0] ?? '';
//                                     $cost = (int)$parts[1] ?? 0;
                                    
//                                     if (isset($occupancyMapping[$occupancyType])) {
//                                         $mapping = $occupancyMapping[$occupancyType];
//                                         $roomTypeKey = $mapping['key'];
//                                         $capacity = $mapping['capacity'];
                                        
//                                         // Get room count from room breakdown
//                                         $roomCount = $roomBreakdown[$roomTypeKey]['room_count'] ?? 0;
                                        
//                                         if ($roomCount > 0) {
//                                             $serviceName = "$cleanHotelName ($occupancyType)";
//                                             $frequency = $roomCount;
                                            
//                                             // For old format, always multiply by capacity (per person pricing)
//                                             $rate = $cost * $capacity; // Rate per room per night
//                                             $total = ($cost * $capacity * $roomCount) * $tripNights;
                                            
//                                             $hotelItems[] = [
//                                                 'name' => $serviceName,
//                                                 'frequency' => $frequency,
//                                                 'rate' => $rate,
//                                                 'total' => $total,
//                                                 'type' => 'hotel_adult',
//                                                 'room_type' => $occupancyType,
//                                                 'room_count' => $roomCount,
//                                                 'capacity' => $capacity,
//                                                 'nights' => $tripNights,
//                                                 'cost_per_person' => $cost,
//                                                 'format' => 'old'
//                                             ];
//                                             $hotelCostTotal += $total;
//                                         }
//                                     }
//                                     // Handle CNB and CWB
//                                     elseif ($occupancyType === 'CNB Occupancy') {
//                                         if ($cnb > 0 && $cnb_count > 0) {
//                                             $serviceName = "$cleanHotelName (CNB Occupancy)";
//                                             $frequency = $cnb_count;
                                            
//                                             // For CNB, cost is per child per night
//                                             $rate = $cost; // Cost per child per night
//                                             $total = ($cost * $frequency) * $tripNights;
                                            
//                                             $hotelItems[] = [
//                                                 'name' => $serviceName,
//                                                 'frequency' => $frequency,
//                                                 'rate' => $rate,
//                                                 'total' => $total,
//                                                 'type' => 'hotel_cnb',
//                                                 'nights' => $tripNights
//                                             ];
//                                             $hotelCostTotal += $total;
//                                         }
//                                     }
//                                     elseif ($occupancyType === 'CWB Occupancy') {
//                                         if ($cwb > 0 && $cwb_count > 0) {
//                                             $serviceName = "$cleanHotelName (CWB Occupancy)";
//                                             $frequency = $cwb_count;
                                            
//                                             // For CWB, cost is per child per night
//                                             $rate = $cost; // Cost per child per night
//                                             $total = ($cost * $frequency) * $tripNights;
                                            
//                                             $hotelItems[] = [
//                                                 'name' => $serviceName,
//                                                 'frequency' => $frequency,
//                                                 'rate' => $rate,
//                                                 'total' => $total,
//                                                 'type' => 'hotel_cwb',
//                                                 'nights' => $tripNights
//                                             ];
//                                             $hotelCostTotal += $total;
//                                         }
//                                     }
//                                 }
//                             }
//                         }
//                     }
//                 }
//             }
            
//             // Add all hotel items to itemsByDate
//             foreach ($hotelItems as $index => $item) {
//                 $itemId = generateItemId('hotel_' . $item['type'], md5($item['name']) . '_' . $index);
                
//                 addItemToDate(
//                     $itemsByDate,
//                     $startDate,
//                     $dayNumber,
//                     $item['name'],
//                     $item['frequency'],
//                     $item['rate'],
//                     $item['total'],
//                     'hotel',
//                     '',
//                     $itemId
//                 );
//             }
//         }
//     }
// }

if ($mandatoryServices && is_array($mandatoryServices)) {
    foreach ($mandatoryServices as $index => $serviceItem) {
        $serviceParts = explode('_|_', $serviceItem['service']);
        $serviceName = $serviceParts[0] ?? $serviceItem['service'];
        $serviceRate = isset($serviceParts[1]) ? (int)$serviceParts[1] : 0;
        $quantity = (int)$serviceItem['qnty'];
        $totalCost = $serviceRate * $quantity;
        
        $dayNumber = $lastDay;
        
        if (strpos($serviceName, 'Refreshing napkins') !== false || 
            strpos($serviceName, 'chocolate inside the vehicle upon arrival') !== false) {
            $dayNumber = 0; 
        }
        
        $itemId = generateItemId('mandatory', $index);
        
        addItemToDate(
            $itemsByDate,
            $startDate,
            $dayNumber,
            $serviceName,
            $quantity,
            $serviceRate,
            $totalCost,
            'mandatory',
            '',
            $itemId
        );
    }
}


if ($mandatoryChildServices && is_array($mandatoryChildServices)) {
    foreach ($mandatoryChildServices as $index => $serviceItem) {
        $serviceParts = explode('_|_', $serviceItem['service']);
        $serviceName = $serviceParts[0] ?? $serviceItem['service'];
        $serviceRate = isset($serviceParts[1]) ? (int)$serviceParts[1] : 0;
        $quantity = (int)$serviceItem['qnty'];
        $totalCost = $serviceRate * $quantity;
        
        $dayNumber = $lastDay;
        
        if (strpos($serviceName, 'Refreshing napkins') !== false || 
            strpos($serviceName, 'chocolate inside the vehicle upon arrival') !== false) {
            $dayNumber = 0; 
        }
        
        $itemId = generateItemId('mandatory', $index);
        
        addItemToDate(
            $itemsByDate,
            $startDate,
            $dayNumber,
            $serviceName,
            $quantity,
            $serviceRate,
            $totalCost,
            'mandatory',
            '',
            $itemId
        );
    }
}

// if ($ticketCosts && is_array($ticketCosts)) {
//     foreach ($ticketCosts as $groupIndex => $ticketGroup) {
//         if (isset($ticketGroup['tickets']) && is_array($ticketGroup['tickets'])) {
//             foreach ($ticketGroup['tickets'] as $ticketIndex => $ticket) {
//                 $dayNumber = isset($ticketGroup['day']) ? (int)$ticketGroup['day'] : 0;
//                 $dayNumber = max(0, $dayNumber - 1);
//                 if (isset($ticket['adult_count']) && $ticket['adult_count'] > 0) {
//                     $itemId = generateItemId('ticket_adult', $groupIndex . '_' . $ticketIndex . '_adult');
                    
//                     addItemToDate(
//                         $itemsByDate,
//                         $startDate,
//                         $dayNumber,
//                         $ticket['ticket_for'] . ' (Adult)',
//                         $ticket['adult_count'],
//                         $ticket['price'],
//                         $ticket['adult_count'] * $ticket['price'],
//                         'ticket',
//                         '',
//                         $itemId
//                     );
//                 }
                
//                 // Child ticket अलग row में (अगर child count > 0)
//                 if (isset($ticket['child_count']) && $ticket['child_count'] > 0) {
//                     $childPrice = isset($ticket['child_price']) ? $ticket['child_price'] : $ticket['price'];
//                     $itemId = generateItemId('ticket_child', $groupIndex . '_' . $ticketIndex . '_child');
                    
//                     addItemToDate(
//                         $itemsByDate,
//                         $startDate,
//                         $dayNumber,
//                         $ticket['ticket_for'] . ' (Child)',
//                         $ticket['child_count'],
//                         $childPrice,
//                         $ticket['child_count'] * $childPrice,
//                         'ticket',
//                         '',
//                         $itemId
//                     );
//                 }
//             }
//         }
//     }
// }

if ($ticketCosts && is_array($ticketCosts)) {
    foreach ($ticketCosts as $groupIndex => $ticketGroup) {
        if (!isset($ticketGroup['tickets']) || !is_array($ticketGroup['tickets'])) {
            continue;
        }
        
        $dayNumber = isset($ticketGroup['day']) ? (int)$ticketGroup['day'] : 0;
        $dayNumber = max(0, $dayNumber - 1); // convert 1‑based to 0‑based
        
        foreach ($ticketGroup['tickets'] as $ticketIndex => $ticket) {
            $ticketName = $ticket['ticket_for'] ?? 'Ticket';
            
            // ---- Adult row (if any) ----
            $adultCount = isset($ticket['adult_count']) ? (int)$ticket['adult_count'] : 0;
            if ($adultCount > 0) {
                $adultPrice = isset($ticket['price']) ? (float)$ticket['price'] : 0;
                $adultTotal = isset($ticket['adult_total']) ? (float)$ticket['adult_total'] : ($adultCount * $adultPrice);
                
                $itemId = generateItemId('ticket_adult', $groupIndex . '_' . $ticketIndex . '_adult');
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $ticketName . ' (Adult)',
                    $adultCount, $adultPrice, $adultTotal,
                    'ticket', '', $itemId
                );
            }
            
            // ---- Child rows: age‑based OR flat ----
            $isAgeBased = isset($ticket['age_based']) && $ticket['age_based'] == 1;
            
            if ($isAgeBased && isset($ticket['child_ranges']) && is_array($ticket['child_ranges'])) {
                // Age‑based child pricing – one row per age range
                foreach ($ticket['child_ranges'] as $rangeIndex => $range) {
                    $childCount = isset($range['count']) ? (int)$range['count'] : 0;
                    if ($childCount <= 0) continue;
                    
                    $childPrice = isset($range['price']) ? (float)$range['price'] : 0;
                    $childTotal = isset($range['subtotal']) ? (float)$range['subtotal'] : ($childCount * $childPrice);
                    $ageLabel = $range['age_range'] ?? ($range['age_from'] ?? 0) . '-' . ($range['age_to'] ?? 0) . ' yrs';
                    
                    $itemId = generateItemId('ticket_child_range', $groupIndex . '_' . $ticketIndex . '_range_' . $rangeIndex);
                    addItemToDate(
                        $itemsByDate, $startDate, $dayNumber,
                        $ticketName . ' (' . $ageLabel . ')',
                        $childCount, $childPrice, $childTotal,
                        'ticket', '', $itemId
                    );
                }
            } else {
                // Flat child pricing (old format)
                $childCount = isset($ticket['child_count']) ? (int)$ticket['child_count'] : 0;
                if ($childCount > 0) {
                    $childPrice = isset($ticket['child_price']) ? (float)$ticket['child_price'] : (isset($ticket['price']) ? (float)$ticket['price'] : 0);
                    $childTotal = isset($ticket['child_total']) ? (float)$ticket['child_total'] : ($childCount * $childPrice);
                    
                    $itemId = generateItemId('ticket_child', $groupIndex . '_' . $ticketIndex . '_child');
                    addItemToDate(
                        $itemsByDate, $startDate, $dayNumber,
                        $ticketName . ' (Child)',
                        $childCount, $childPrice, $childTotal,
                        'ticket', '', $itemId
                    );
                }
            }
        }
    }
}

// $activityCostTotal = 0;
// if ($activity_cost && is_array($activity_cost)) {
//     if (isset($activity_cost['activity_data']) && is_array($activity_cost['activity_data'])) {
//         foreach ($activity_cost['activity_data'] as $dayIndex => $dayData) {
//             $dayNumber = isset($dayData['day']) ? (int)$dayData['day'] : 0;
//             $dayNumber = max(0, $dayNumber - 1);
            
//             if (isset($dayData['activities']) && is_array($dayData['activities'])) {
//                 foreach ($dayData['activities'] as $activityIndex => $activity) {
//                     $activityName = isset($activity['activity_name']) ? $activity['activity_name'] : 'Activity';
                    
//                     // Adult activity अलग row में
//                     $adultCount = isset($activity['adult_count']) ? (int)$activity['adult_count'] : 0;
//                     if ($adultCount > 0) {
//                         $adultPrice = isset($activity['adult_price']) ? (float)$activity['adult_price'] : 0;
//                         $adultTotal = $adultPrice * $adultCount;
//                         $activityCostTotal += $adultTotal;
                        
//                         $itemId = generateItemId('activity_adult', $dayIndex . '_' . $activityIndex . '_adult');
                        
//                         addItemToDate(
//                             $itemsByDate,
//                             $startDate,
//                             $dayNumber,
//                             $activityName . ' (Adult)',
//                             $adultCount,
//                             $adultPrice,
//                             $adultTotal,
//                             'activity',
//                             'Activity',
//                             $itemId
//                         );
//                     }
                    
//                     // Child activity अलग row में
//                     $childCount = isset($activity['child_count']) ? (int)$activity['child_count'] : 0;
//                     if ($childCount > 0) {
//                         $childPrice = isset($activity['child_price']) ? (float)$activity['child_price'] : 0;
//                         $childTotal = $childPrice * $childCount;
//                         $activityCostTotal += $childTotal;
                        
//                         $itemId = generateItemId('activity_child', $dayIndex . '_' . $activityIndex . '_child');
                        
//                         addItemToDate(
//                             $itemsByDate,
//                             $startDate,
//                             $dayNumber,
//                             $activityName . ' (Child)',
//                             $childCount,
//                             $childPrice,
//                             $childTotal,
//                             'activity',
//                             'Activity',
//                             $itemId
//                         );
//                     }
//                 }
//             }
//         }
//     }
//     elseif (isset($activity_cost[0]) && is_array($activity_cost[0])) {
//         foreach ($activity_cost as $dayIndex => $dayData) {
//             $dayNumber = isset($dayData['day']) ? (int)$dayData['day'] : 0;
//             $dayNumber = max(0, $dayNumber - 1);
            
//             if (isset($dayData['activities']) && is_array($dayData['activities'])) {
//                 foreach ($dayData['activities'] as $activityIndex => $activity) {
//                     $activityName = isset($activity['activity_name']) ? $activity['activity_name'] : 'Activity';
                    
//                     // Adult activity अलग row में
//                     $adultCount = isset($activity['adult_count']) ? (int)$activity['adult_count'] : 0;
//                     if ($adultCount > 0) {
//                         $adultPrice = isset($activity['adult_price']) ? (float)$activity['adult_price'] : 0;
//                         $adultTotal = $adultPrice * $adultCount;
//                         $activityCostTotal += $adultTotal;
                        
//                         $itemId = generateItemId('activity_adult', $dayIndex . '_' . $activityIndex . '_adult');
                        
//                         addItemToDate(
//                             $itemsByDate,
//                             $startDate,
//                             $dayNumber,
//                             $activityName . ' (Adult)',
//                             $adultCount,
//                             $adultPrice,
//                             $adultTotal,
//                             'activity',
//                             'Activity',
//                             $itemId
//                         );
//                     }
                    
//                     // Child activity अलग row में
//                     $childCount = isset($activity['child_count']) ? (int)$activity['child_count'] : 0;
//                     if ($childCount > 0) {
//                         $childPrice = isset($activity['child_price']) ? (float)$activity['child_price'] : 0;
//                         $childTotal = $childPrice * $childCount;
//                         $activityCostTotal += $childTotal;
                        
//                         $itemId = generateItemId('activity_child', $dayIndex . '_' . $activityIndex . '_child');
                        
//                         addItemToDate(
//                             $itemsByDate,
//                             $startDate,
//                             $dayNumber,
//                             $activityName . ' (Child)',
//                             $childCount,
//                             $childPrice,
//                             $childTotal,
//                             'activity',
//                             'Activity',
//                             $itemId
//                         );
//                     }
//                 }
//             }
//         }
//     }
// }

$activityCostTotal = 0;
if ($activity_cost && is_array($activity_cost)) {
    // Helper function to add activity rows (adult, child, group)
    $addActivityRows = function($dayNumber, $activity, $activityName, $dayIndex, $activityIndex) use (&$activityCostTotal, &$itemsByDate, $startDate) {
        
        // ---- GROUP row (if activity is group pricing) ----
        if (isset($activity['is_group']) && $activity['is_group'] == 1) {
            $groupCount = isset($activity['group_count']) ? (int)$activity['group_count'] : 0;
            if ($groupCount > 0) {
                $groupPrice = isset($activity['group_price']) ? (float)$activity['group_price'] : 0;
                $groupTotal = isset($activity['group_total']) ? (float)$activity['group_total'] : ($groupPrice * $groupCount);
                $groupSize = isset($activity['group_size']) ? (int)$activity['group_size'] : 0;
                $groupLabel = $groupSize > 0 ? " (Group of $groupSize)" : " (Group)";
                $activityCostTotal += $groupTotal;
                
                $itemId = generateItemId('activity_group', $dayIndex . '_' . $activityIndex . '_group');
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $activityName . $groupLabel,
                    $groupCount, $groupPrice, $groupTotal,
                    'activity', 'Activity', $itemId
                );
            }
            // If group, do NOT add adult/child rows (skip further processing)
            return;
        }
        
        // ---- Adult row (only if not group) ----
        $adultCount = isset($activity['adult_count']) ? (int)$activity['adult_count'] : 0;
        if ($adultCount > 0) {
            $adultPrice = isset($activity['adult_price']) ? (float)$activity['adult_price'] : 0;
            $adultTotal = isset($activity['adult_total']) ? (float)$activity['adult_total'] : ($adultPrice * $adultCount);
            $activityCostTotal += $adultTotal;
            
            $itemId = generateItemId('activity_adult', $dayIndex . '_' . $activityIndex . '_adult');
            addItemToDate(
                $itemsByDate, $startDate, $dayNumber,
                $activityName . ' (Adult)',
                $adultCount, $adultPrice, $adultTotal,
                'activity', 'Activity', $itemId
            );
        }
        
        // ---- Child rows (age ranges OR flat) ----
        if (isset($activity['child_age_ranges']) && is_array($activity['child_age_ranges']) && !empty($activity['child_age_ranges'])) {
            // Age‑based child pricing
            foreach ($activity['child_age_ranges'] as $rangeIndex => $range) {
                $childCount = isset($range['count']) ? (int)$range['count'] : 0;
                if ($childCount <= 0) continue;
                
                $childPrice = isset($range['price']) ? (float)$range['price'] : 0;
                $childTotal = isset($range['total']) ? (float)$range['total'] : ($childPrice * $childCount);
                $ageLabel = ($range['age_from'] ?? 0) . '-' . ($range['age_to'] ?? 0) . ' yrs';
                
                $activityCostTotal += $childTotal;
                $itemId = generateItemId('activity_child', $dayIndex . '_' . $activityIndex . '_range_' . $rangeIndex);
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $activityName . ' (' . $ageLabel . ')',
                    $childCount, $childPrice, $childTotal,
                    'activity', 'Activity', $itemId
                );
            }
        } else {
            // Flat child pricing (old format)
            $childCount = isset($activity['child_count']) ? (int)$activity['child_count'] : 0;
            if ($childCount > 0) {
                $childPrice = isset($activity['child_price']) ? (float)$activity['child_price'] : 0;
                $childTotal = isset($activity['child_total']) ? (float)$activity['child_total'] : ($childPrice * $childCount);
                $activityCostTotal += $childTotal;
                
                $itemId = generateItemId('activity_child', $dayIndex . '_' . $activityIndex . '_child');
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $activityName . ' (Child)',
                    $childCount, $childPrice, $childTotal,
                    'activity', 'Activity', $itemId
                );
            }
        }
    };
    
    // Case 1: New format with 'activity_data' key
    if (isset($activity_cost['activity_data']) && is_array($activity_cost['activity_data'])) {
        foreach ($activity_cost['activity_data'] as $dayIndex => $dayData) {
            $dayNumber = isset($dayData['day']) ? (int)$dayData['day'] : 0;
            $dayNumber = max(0, $dayNumber - 1);
            
            if (isset($dayData['activities']) && is_array($dayData['activities'])) {
                foreach ($dayData['activities'] as $activityIndex => $activity) {
                    $activityName = isset($activity['activity_name']) ? $activity['activity_name'] : 'Activity';
                    $addActivityRows($dayNumber, $activity, $activityName, $dayIndex, $activityIndex);
                }
            }
        }
    }
    // Case 2: Old format (numeric array)
    elseif (isset($activity_cost[0]) && is_array($activity_cost[0])) {
        foreach ($activity_cost as $dayIndex => $dayData) {
            $dayNumber = isset($dayData['day']) ? (int)$dayData['day'] : 0;
            $dayNumber = max(0, $dayNumber - 1);
            
            if (isset($dayData['activities']) && is_array($dayData['activities'])) {
                foreach ($dayData['activities'] as $activityIndex => $activity) {
                    $activityName = isset($activity['activity_name']) ? $activity['activity_name'] : 'Activity';
                    $addActivityRows($dayNumber, $activity, $activityName, $dayIndex, $activityIndex);
                }
            }
        }
    }
}

// ------------------------------------------------------------------
// ENTRANCE COSTS (sites, museums, etc.) – day-wise (supports group pricing)
// ------------------------------------------------------------------
if (!empty($entrance_cost) && is_array($entrance_cost)) {
    foreach ($entrance_cost as $entranceDayGroup) {
        // Skip if no day or entrances
        if (!isset($entranceDayGroup['day']) || !isset($entranceDayGroup['entrances'])) {
            continue;
        }
        
        $dayNumber = (int)$entranceDayGroup['day'] - 1; // convert 1‑based to 0‑based
        if ($dayNumber < 0 || $dayNumber >= $totalDays) continue;
        
        $entrances = $entranceDayGroup['entrances'];
        if (!is_array($entrances)) continue;
        
        foreach ($entrances as $entrance) {
            $entranceName = $entrance['entrance_name'] ?? 'Entrance';
            
            // Check if this is a group entrance
            $isGroup = isset($entrance['is_group']) && $entrance['is_group'] == 1;
            
            if ($isGroup) {
                // ---- Group row ----
                $groupCount = isset($entrance['group_count']) ? (int)$entrance['group_count'] : 0;
                if ($groupCount > 0) {
                    $groupPrice = isset($entrance['group_price']) ? (float)$entrance['group_price'] : 0;
                    $groupTotal = isset($entrance['group_total']) ? (float)$entrance['group_total'] : ($groupPrice * $groupCount);
                    $personsPerGroup = isset($entrance['persons_per_group']) ? (int)$entrance['persons_per_group'] : 0;
                    $groupLabel = $personsPerGroup > 0 ? " (Group of $personsPerGroup)" : " (Group)";
                    
                    $itemId = generateItemId('entrance_group', $entrance['entrance_id'] ?? uniqid());
                    addItemToDate(
                        $itemsByDate, $startDate, $dayNumber,
                        $entranceName . $groupLabel,
                        $groupCount, $groupPrice, $groupTotal,
                        'entrance', '', $itemId
                    );
                }
                // Skip adult/child rows for group entrances
                continue;
            }
            
            // ---- Adult row (non-group) ----
            $adultPrice = $entrance['adult_price'] ?? 0;
            $adultCount = $entrance['adult_count'] ?? 0;
            $adultTotal = $entrance['adult_total'] ?? ($adultPrice * $adultCount);
            
            if ($adultCount > 0 && $adultPrice > 0) {
                $itemId = generateItemId('entrance_adult', $entrance['entrance_id'] ?? uniqid());
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $entranceName . ' (Adult)',
                    $adultCount, $adultPrice, $adultTotal,
                    'entrance', '', $itemId
                );
            }
            
            // ---- Child age group rows ----
            if (isset($entrance['child_age_ranges']) && is_array($entrance['child_age_ranges'])) {
                foreach ($entrance['child_age_ranges'] as $ageRange) {
                    $childCount = $ageRange['count'] ?? 0;
                    $childPrice = $ageRange['price'] ?? 0;
                    $childTotal = $ageRange['total'] ?? ($childPrice * $childCount);
                    $ageLabel = ($ageRange['age_from'] ?? 0) . '-' . ($ageRange['age_to'] ?? 0) . ' yrs';
                    
                    if ($childCount > 0) {
                        $itemId = generateItemId('entrance_child', ($entrance['entrance_id'] ?? uniqid()) . '_' . ($ageRange['age_range_id'] ?? uniqid()));
                        addItemToDate(
                            $itemsByDate, $startDate, $dayNumber,
                            $entranceName . ' (' . $ageLabel . ')',
                            $childCount, $childPrice, $childTotal,
                            'entrance', '', $itemId
                        );
                    }
                }
            }
        }
    }
}

$outsideCostByDate = [];
$outsideCostTotal = 0;
$vehicleNames = [];

if ($outside_cost && is_array($outside_cost)) {
    foreach ($outside_cost as $outsideIndex => $outsideDay) {
        $dayNumber = $outsideDay['day'];
        
        if (isset($outsideDay['vehicles']) && is_array($outsideDay['vehicles'])) {
            foreach ($outsideDay['vehicles'] as $vehicleIndex => $vehicle) {
                
                $vehicleName = $vehicle['vehicle_name'] ?? 'Vehicle';
                if (!in_array($vehicleName, $vehicleNames)) {
                    $vehicleNames[] = $vehicleName;
                }
                
                $siteScene = $vehicle['sitescene'] ?? '';
                $siteId = $vehicle['site_id'] ?? '';
                $qty = $vehicle['qty'] ?? 1;
                
                // Main vehicle price (price + parking)
                $price = ($vehicle['price'] ?? 0) + ($vehicle['parking'] ?? 0);
                $vehicleTotal = ($price * $qty);
                
                // Toll amount (if any)
                $tollAmount = $vehicle['toll'] ?? 0;
                
                $outsideCostTotal += $vehicleTotal + $tollAmount;
                
                $vehicleItemId = generateItemId('outside', $outsideIndex . '_' . $vehicleIndex . '_vehicle');
                $tollItemId = generateItemId('outside', $outsideIndex . '_' . $vehicleIndex . '_toll');
                
                // Map to itinerary day if site_id exists
                $actualDayNumber = $dayNumber;
                
                if ($siteId && !empty($itineraryDays)) {
                    foreach ($itineraryDays as $itineraryDayNum => $itineraryItems) {
                        foreach ($itineraryItems as $itineraryItem) {
                            if (isset($itineraryItem['site_id']) && $itineraryItem['site_id'] == $siteId) {
                                $actualDayNumber = $itineraryDayNum;
                                break 2;
                            }
                        }
                    }
                }
                
                if (!isset($outsideCostByDate[$actualDayNumber])) {
                    $outsideCostByDate[$actualDayNumber] = [];
                }
                
                // Add vehicle row (with supplement in bracket)
                $serviceName = $siteScene;
                if ($vehicle['parking'] ?? 0 > 0) {
                    $serviceName .= " (Supplement " . number_format($vehicle['parking'], 0, '.', '') . ")";
                }
                
                $outsideCostByDate[$actualDayNumber][] = [
                    'service' => $serviceName . " (Supplement)",
                    'frequency' => $qty,
                    'rate' => $price,
                    'total' => $vehicleTotal,
                    'type' => 'outside',
                    'item_id' => $vehicleItemId,
                    'site_id' => $siteId,
                    'is_vehicle' => true
                ];
                
                // Add separate row for toll if toll amount > 0
                if ($tollAmount > 0) {
                    $outsideCostByDate[$actualDayNumber][] = [
                        'service' => $serviceName . " (Toll)",
                        'frequency' => $qty,
                        'rate' => $tollAmount,
                        'total' => $tollAmount,
                        'type' => 'outside_toll',
                        'item_id' => $tollItemId,
                        'site_id' => $siteId,
                        'is_toll' => true,
                        'parent_vehicle' => $vehicleItemId
                    ];
                }
            }
        }
    }
}

foreach ($outsideCostByDate as $dayNumber => $outsideItems) {
    $dateKey = date('Y-m-d', strtotime($startDate . ' + ' . $dayNumber . ' days'));
    
    if (!isset($itemsByDate[$dateKey])) {
        $displayDate = date('d M', strtotime($startDate . ' + ' . $dayNumber . ' days'));
        $itemsByDate[$dateKey] = [
            'display_date' => $displayDate,
            'date_key' => $dateKey,
            'items' => []
        ];
    }
    
    foreach ($outsideItems as $item) {
        $itemsByDate[$dateKey]['items'][] = $item;
    }
}

// Use the same cutoff date as hotel costing
$mark_final_date_meal = $report->modified;
$cutoff_date_meal = '2026-04-17';

if ($mark_final_date_meal >= $cutoff_date_meal) {
    // ------------------------------
    // NEW MEAL STRUCTURE (with child age groups) – includes buffet name
    // ------------------------------
    if (!empty($mealData) && is_array($mealData)) {

        // Step 1: Collect all unique meal IDs from the data
        $mealIds = [];
        foreach ($mealData as $dayMeals) {
            if (!is_array($dayMeals)) continue;
            foreach ($dayMeals as $cuisineMeals) {
                if (!is_array($cuisineMeals)) continue;
                foreach ($cuisineMeals as $mealId => $details) {
                    if (is_numeric($mealId)) {
                        $mealIds[$mealId] = $mealId;
                    }
                }
            }
        }

        // Step 2: Fetch buffet names from database
        $buffetNames = [];
        if (!empty($mealIds)) {
            $query = $this->db->select('id, buffet')
                ->from('meal_per_person_cost')
                ->where_in('id', $mealIds)
                ->get();
            foreach ($query->result() as $row) {
                $buffetNames[$row->id] = $row->buffet;
            }
        }

        // Step 3: Build entertainment lookup array by day_key and meal_id
        $entertainmentLookup = [];
        if (!empty($entertainmentData) && is_array($entertainmentData)) {
            foreach ($entertainmentData as $dayKey => $dayEntertainment) {
                if (!is_array($dayEntertainment)) continue;
                foreach ($dayEntertainment as $mealId => $entertainmentItems) {
                    if (!is_array($entertainmentItems)) continue;
                    foreach ($entertainmentItems as $entName => $details) {
                        $entertainmentLookup[$dayKey][$mealId][$entName] = $details;
                    }
                }
            }
        }

        // Step 4: Process each day and meal – add entertainment immediately after each meal's rows
        foreach ($mealData as $dayKey => $dayMeals) {
            // Skip 'all'
            if (strtolower($dayKey) === 'all') continue;
            
            // Extract day number
            $dayNumber = 0;
            if (preg_match('/day[_\s]?(\d+)/i', $dayKey, $matches)) {
                $dayNumber = (int)$matches[1] - 1;
            } else {
                continue;
            }
            if ($dayNumber < 0 || $dayNumber >= $totalDays) continue;
            
            if (!is_array($dayMeals)) continue;
            
            foreach ($dayMeals as $cuisineType => $mealsByCuisine) {
                if (!is_array($mealsByCuisine)) continue;
                
                foreach ($mealsByCuisine as $mealId => $mealDetails) {
                    if (!isset($mealDetails['adult'])) continue;
                    
                    // Get buffet name (default to meal ID if not found)
                    $buffetName = $buffetNames[$mealId] ?? 'Meal ' . $mealId;
                    $ctype = $mealDetails['ctype'] ?? $cuisineType;
                    $serviceBase = ucfirst($ctype) . ' (' . ucfirst($buffetName) . ')';
                    
                    $adultData = $mealDetails['adult'];
                    $adultPrice = $adultData['price'] ?? 0;
                    $adultCount = $adultData['count'] ?? 0;
                    $adultTotal = $adultData['total'] ?? ($adultPrice * $adultCount);
                    
                    // ---- Adult row ----
                    if ($adultCount > 0 && $adultPrice > 0) {
                        $itemId = generateItemId('meal_adult', $dayKey . '_' . $cuisineType . '_' . $mealId);
                        addItemToDate(
                            $itemsByDate, $startDate, $dayNumber,
                            $serviceBase . ' (Adult)',
                            $adultCount, $adultPrice, $adultTotal,
                            'meal', '', $itemId
                        );
                    }
                    
                    // ---- Child groups rows ----
                    if (isset($mealDetails['child_groups']) && is_array($mealDetails['child_groups'])) {
                        foreach ($mealDetails['child_groups'] as $groupIndex => $group) {
                            $childCount = $group['count'] ?? 0;
                            $childPrice = $group['price'] ?? 0;
                            $childTotal = $group['total'] ?? ($childPrice * $childCount);
                            $range = $group['range'] ?? 'Child';
                            
                            if ($childCount > 0) {
                                $itemId = generateItemId('meal_child', $dayKey . '_' . $cuisineType . '_' . $mealId . '_' . $groupIndex);
                                addItemToDate(
                                    $itemsByDate, $startDate, $dayNumber,
                                    $serviceBase . ' (' . $range . ')',
                                    $childCount, $childPrice, $childTotal,
                                    'meal', '', $itemId
                                );
                            }
                        }
                    }
                    
                    // ---- ENTERTAINMENT for this exact meal (Belly Dance, etc.) ----
                    if (isset($entertainmentLookup[$dayKey][$mealId])) {
                        foreach ($entertainmentLookup[$dayKey][$mealId] as $entName => $details) {
                            $price = $details['price'] ?? 0;
                            $qty   = $details['qty'] ?? 1;
                            $total = $details['total'] ?? ($price * $qty);
                            if ($price <= 0) continue;
                            
                            $serviceName = ucwords($entName);
                            $itemId = generateItemId('entertainment', $dayKey . '_' . $mealId . '_' . $entName);
                            
                            addItemToDate(
                                $itemsByDate, $startDate, $dayNumber,
                                $serviceName,
                                $qty, $price, $total,
                                'entertainment',  // type for optional styling
                                '', $itemId
                            );
                        }
                    }
                }
            }
        }
    }
} else {
    // ------------------------------
    // OLD MEAL STRUCTURE (simple price per person)
    // ------------------------------
    if (!empty($mealData) && is_array($mealData)) {
        foreach ($mealData as $dayKey => $dayMeals) {
            if (strtolower($dayKey) === 'all') continue;
            
            $dayNumber = 0;
            if (preg_match('/day[_\s]?(\d+)/i', $dayKey, $matches)) {
                $dayNumber = (int)$matches[1] - 1;
            } else {
                continue;
            }
            if ($dayNumber < 0 || $dayNumber >= $totalDays) continue;
            
            if (!is_array($dayMeals)) continue;
            
            foreach ($dayMeals as $mealType => $mealDetails) {
                if (!is_array($mealDetails)) continue;
                
                $mealName = ucfirst($mealType);
                if (isset($mealDetails['cusine']) && !empty($mealDetails['cusine'])) {
                    $mealName .= " ({$mealDetails['cusine']})";
                }
                
                $price = $mealDetails['price'] ?? 0;
                $totalPersons = $mealDetails['total_persons'] ?? 0;
                $mealTotal = $mealDetails['meal_total'] ?? ($price * $totalPersons);
                
                if ($price <= 0) continue;
                if ($totalPersons <= 0) $totalPersons = 1;
                if ($mealTotal <= 0) $mealTotal = $price * $totalPersons;
                
                $itemId = generateItemId('meal', $dayKey . '_' . $mealType);
                addItemToDate(
                    $itemsByDate, $startDate, $dayNumber,
                    $mealName, $totalPersons, $price, $mealTotal,
                    'meal', '', $itemId
                );
            }
        }
    }
}

// ------------------------------------------------------------------
// DINNER TRANSFER COSTS – per day
// ------------------------------------------------------------------
if (!empty($dinner_transfer_data) && is_array($dinner_transfer_data)) {
    foreach ($dinner_transfer_data as $dayKey => $transferItems) {
        // Skip empty or non‑day keys (e.g., stray [4] => [])
        if (empty($transferItems) || !is_array($transferItems)) {
            continue;
        }
        
        // Extract day number from keys like "day_1", "Day_1", "day 1"
        if (preg_match('/day[_\s]?(\d+)/i', $dayKey, $matches)) {
            $dayNumber = (int)$matches[1] - 1; // convert 1‑based to 0‑based
            if ($dayNumber < 0 || $dayNumber >= $totalDays) {
                continue;
            }
        } else {
            continue; // not a valid day key
        }
        
        foreach ($transferItems as $mealId => $details) {
            $price = $details['price'] ?? 0;
            $qty   = $details['qty'] ?? 1;
            $total = $details['total'] ?? ($price * $qty);
            
            if ($price <= 0) {
                continue;
            }
            
            $serviceName = 'Dinner Transfer';
            $itemId = generateItemId('dinner_transfer', $dayKey . '_' . $mealId);
            
            addItemToDate(
                $itemsByDate, $startDate, $dayNumber,
                $serviceName,
                $qty, $price, $total,
                'dinner_transfer',  // type for optional styling
                '', $itemId
            );
        }
    }
}

// ------------------------------------------------------------------
// DRIVER COSTS – day-wise (food, accommodation, guide charge)
// ------------------------------------------------------------------
if (!empty($driverCosts) && is_array($driverCosts)) {
    foreach ($driverCosts as $driverItem) {
        if (!isset($driverItem['day'])) continue;
        $dayNumber = (int)$driverItem['day'] - 1;
        if ($dayNumber < 0 || $dayNumber >= $totalDays) continue;
        
        $qty = isset($driverItem['qty']) ? (int)$driverItem['qty'] : 1;
        
        // Food
        if (isset($driverItem['food']) && $driverItem['food'] > 0) {
            $foodPrice = (float)$driverItem['food'];
            $foodTotal = $foodPrice * $qty;
            $itemId = generateItemId('driver_food', $driverItem['index'] ?? uniqid());
            addItemToDate($itemsByDate, $startDate, $dayNumber, 'Driver (Food)', $qty, $foodPrice, $foodTotal, 'driver', '', $itemId);
        }
        
        // Accommodation
        if (isset($driverItem['accomodation']) && $driverItem['accomodation'] > 0) {
            $accomPrice = (float)$driverItem['accomodation'];
            $accomTotal = $accomPrice * $qty;
            $itemId = generateItemId('driver_accom', $driverItem['index'] ?? uniqid());
            addItemToDate($itemsByDate, $startDate, $dayNumber, 'Driver (Accommodation)', $qty, $accomPrice, $accomTotal, 'driver', '', $itemId);
        }
        
        // Guide charge (driver guide charge)
        if (isset($driverItem['guide_charge']) && $driverItem['guide_charge'] > 0) {
            $guidePrice = (float)$driverItem['guide_charge'];
            $guideTotal = $guidePrice * $qty;
            $itemId = generateItemId('driver_guide', $driverItem['index'] ?? uniqid());
            addItemToDate($itemsByDate, $startDate, $dayNumber, 'Driver (Day Charge)', $qty, $guidePrice, $guideTotal, 'driver', '', $itemId);
        }
    }
}

// Sort by date
ksort($itemsByDate);

// Recalculate subtotal with meals included
$subtotal = 0;
foreach ($itemsByDate as $dateData) {
    foreach ($dateData['items'] as $item) {
        $subtotal += $item['total'];
    }
}

$bundlePriceRemark = '';
if (!empty($vehicleNames)) {
    $bundlePriceRemark = implode(', ', $vehicleNames);
}

$netBundlePrice = ($totalTransport - $discount_bundle_price) - $outsideCostTotal;
if ($netBundlePrice < 0) {
    $netBundlePrice = 0;
}

// Calculate final total including meals
$finalTotal = $subtotal + $netBundlePrice; 

$usdAmount = ($exchangeRate > 0) ? $finalTotal / $exchangeRate : 0;
?>

<table class="budget-report" style="border:2px solid #000000ff;">
    <thead>
        <tr >
            <th colspan="4" style="background-color: #FF7C80;"></th>
            <th style="background-color: #FF7C80;">AGGREED BUDGET</th>
        </tr>
        <tr>
            <th style="background-color: #E6B8B7;">DATE</th>
            <th style="background-color: #E6B8B7;">SERVICES</th>
            <th style="background-color: #E6B8B7;">FREQUENCY</th>
            <th style="background-color: #E6B8B7;">RATE IN <?php echo $currency_abbr; ?></th>
            <th style="background-color: #E6B8B7;">TOTAL IN <?php echo $currency_abbr; ?></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $hasData = !empty($itemsByDate);
        $previousDateKey = null;
        $dateCounter = 0;
        
        if ($hasData) {
            foreach ($itemsByDate as $dateKey => $dateData) {
                // Add gap between different dates
                if ($previousDateKey !== null && $dateCounter > 0) {
                    echo '<tr class="date-gap-row">';
                    echo '<td colspan="8"></td>';
                    echo '</tr>';
                }
                
                $displayDate = $dateData['display_date'];
                $items = $dateData['items'];
                $rowspan = count($items);
                
                foreach ($items as $index => $item) {
                    // Set background color based on item type
                    $bgColor = '';
                    $rowBgColor = '';
                    if ($item['type'] === 'activity') {
                        $bgColor = 'style="background-color: #ffffffff;"';
                    } elseif ($item['type'] === 'hotel') {
                        $bgColor = 'style="background-color: #ffffffff;"';
                    } elseif ($item['type'] === 'outside') {
                        $bgColor = 'style="background-color: #ffffffff !important;"';
                    } elseif ($item['type'] === 'meal') {
                        $bgColor = 'style="background-color: #ffffffff;"';
                    }
                    
                    // Determine if this is the first row for this date
                    $isFirstRow = ($index === 0);
                    
                    // Format rate display
                    $rateDisplay = '';
                    if (is_string($item['rate']) && strpos($item['rate'], '/') !== false) {
                        $rateParts = explode('/', $item['rate']);
                        $rateDisplay = number_format($rateParts[0], 0, '.', '');
                        if (isset($rateParts[1]) && $rateParts[1] > 0) {
                            $rateDisplay .= '/' . number_format($rateParts[1], 0, '.', '');
                        }
                    } else {
                        $rateDisplay = number_format($item['rate'], 0, '.', '');
                    }
        ?>
        <tr <?php echo $rowBgColor; ?> data-item-id="<?php echo $item['item_id']; ?>" data-date-key="<?php echo $dateKey; ?>">
            <?php if ($isFirstRow): ?>
           
            <td rowspan="<?php echo $rowspan; ?>" <?php echo $rowBgColor; ?> style="vertical-align: top;">
                <b><?php echo htmlspecialchars($displayDate); ?></b>
            </td>
            <?php endif; ?>
            
            <td <?php echo $bgColor; ?>  data-service="<?php echo htmlspecialchars($item['service']); ?>">
                <?php if ($item['type'] === 'outside'): ?>
                    <?php echo htmlspecialchars($item['service']); ?>
                <?php else: ?>
                    <?php echo htmlspecialchars($item['service']); ?>
                <?php endif; ?>
            </td>
            
            <td <?php echo $bgColor; ?>>
                <span class="value-display"><?php echo $item['frequency']; ?></span>
            </td>
            
            <td <?php echo $bgColor; ?>>
                <span class="value-display"><?php echo $rateDisplay; ?></span>
            </td>
            
            <td style="background-color: #eccdccff;" class="budget-total" data-item-id="<?php echo $item['item_id']; ?>">
                <span class="value-display"><?php echo number_format($item['total'], 0, '.', ''); ?></span>
            </td>
        </tr>
        <?php
                }
                $previousDateKey = $dateKey;
                $dateCounter++;
            }
        
            $lastDate = date('d M', strtotime($startDate . ' + ' . $lastDay . ' days'));
        ?>
    
        <?php if ($totalTransport > 0): ?>
        <!-- Bundle Price -->
        <tr class="outside-section">
            <td></td>
            <td style="font-weight: 800;background-color: #FFC000 !important;">Bundle Price</td>
            <td>
                <span class="value-display">1</span>
            </td>
            <td>
                <span class="value-display"><?php echo number_format($netBundlePrice, 0, '.', ''); ?></span>
            </td>
            <td style="background-color: #eccdccff;" id="bundle-budget-total">
                <span class="value-display"><?php echo number_format($netBundlePrice, 0, '.', ''); ?></span>
            </td>
        </tr>
        <?php endif; ?>

        <!-- Gap before totals -->
        <tr class="date-gap-row">
            <td colspan="8"></td>
        </tr>

        <!-- Total Amount -->
        <tr style="font-weight: bold; background-color: #FFE4E1;">
            <td colspan="4" style="text-align: right;">TOTAL AMOUNT IN (<?php echo $currency_abbr; ?>)</td>
            <td id="total-budget-amount">
                <span class="value-display"><?php echo number_format($finalTotal, 0, '.', ''); ?></span>
            </td>
        </tr>

        <!-- Exchange Rate -->
        <tr style="font-weight: bold;">
            <td colspan="4" style="text-align: right;">EXCHANGE RATE ROE</td>
            <td id="original-exchange-rate">
                <span class="value-display"><?php echo number_format($exchangeRate, 2, '.', ''); ?></span>
            </td>
        </tr>

        <!-- Amount in USD -->
        <tr style="font-weight: bold; background-color: #E8F4F8;">
            <td colspan="4" style="text-align: right;">AMOUNT IN USD</td>
            <td id="usd-budget-amount">
                <span class="value-display"><?php echo number_format($usdAmount, 0, '.', ''); ?></span>
            </td>
        </tr>
        
        <?php
        } else {
        ?>
        <tr>
            <td colspan="8" style="text-align: center;">No cost data available</td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<div class="text-center" style="margin-top: 30px; margin-bottom: 30px;">
    <!-- <button onclick="downloadPDF()" class="btn btn-success" style="margin-right: 15px;">
        <i class="glyphicon glyphicon-download"></i> Download PDF
    </button> -->
    <button onclick="window.close()" class="btn btn-danger">
        <i class="glyphicon glyphicon-remove"></i> Close
    </button>
</div>
</div>
<script>
    // Download PDF Function
    function downloadPDF() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.style.display = 'flex';
        
        // Get the card element
        const element = document.querySelector('.card');
        
        // Generate filename
        const companyName = "<?php echo addslashes($company_name); ?>";
        const enquiryNo = "<?php echo $report->enquiry_no ?? ''; ?>";
        const checkInDate = "<?php echo date('d-M-Y', strtotime($report->check_in_date)); ?>";
        const checkOutDate = "<?php echo date('d-M-Y', strtotime($report->check_out_date)); ?>";
        const filename = `Budget_Report_${companyName}_${enquiryNo}_${checkInDate}_to_${checkOutDate}.pdf`;
        
        // PDF options
        const options = {
            margin: [10, 10, 10, 10],
            filename: filename,
            image: { 
                type: 'jpeg', 
                quality: 0.98 
            },
            html2canvas: { 
                scale: 2,
                useCORS: true,
                scrollY: 0,
                backgroundColor: '#FFFFFF',
                logging: false
            },
            jsPDF: { 
                unit: 'mm', 
                format: 'a4', 
                orientation: 'portrait' 
            }
        };
        
        // Generate and download PDF
        html2pdf()
            .set(options)
            .from(element)
            .save()
            .then(() => {
                // Hide loading overlay
                loadingOverlay.style.display = 'none';
                
                // Show success message
                showNotification('PDF downloaded successfully!', 'success');
            })
            .catch((error) => {
                // Hide loading overlay
                loadingOverlay.style.display = 'none';
                
                // Show error message
                showNotification('Error generating PDF. Please try again.', 'error');
                console.error('PDF generation error:', error);
            });
    }
    
    // Show notification
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            z-index: 10000;
            transition: opacity 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease-out;
        `;
        
        notification.style.backgroundColor = type === 'success' ? '#4CAF50' : '#f44336';
        notification.textContent = message;
        
        // Add animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
</script>
</body>
</html>