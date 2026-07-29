<?php
$total_quotations        = (int) ($total_quotations ?? 0);
$total_hotel_logs        = (int) ($total_hotel_logs ?? 0);
$quotations_with_logs    = (int) ($quotations_with_logs ?? 0);
$quotations_without_logs = (int) ($quotations_without_logs ?? 0);

$tracking_percentage = 0;

if ($total_quotations > 0) {
    $tracking_percentage = round(
        ($quotations_with_logs / $total_quotations) * 100,
        1
    );
}
?>

<style>
    .hotel-log-dashboard {
        --primary-color: #207da6;
        --primary-dark: #155d7d;
        --success-color: #22a06b;
        --warning-color: #f59e0b;
        --danger-color: #e05252;
        --info-color: #536dfe;
        --text-dark: #243447;
        --text-muted: #718096;
        --border-color: #e7edf3;
        --body-bg: #f5f8fb;

        padding-bottom: 30px;
    }

    .hotel-log-dashboard .dashboard-heading {
        background:
            linear-gradient(
                135deg,
                var(--primary-dark) 0%,
                var(--primary-color) 55%,
                #2ca4c8 100%
            );
        border-radius: 16px;
        padding: 28px 30px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(32, 125, 166, 0.18);
        margin-bottom: 24px;
    }

    .hotel-log-dashboard .dashboard-heading::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        right: -60px;
        top: -90px;
    }

    .hotel-log-dashboard .dashboard-heading::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        right: 110px;
        bottom: -80px;
    }

    .hotel-log-dashboard .heading-content {
        position: relative;
        z-index: 2;
    }

    .hotel-log-dashboard .heading-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-right: 16px;
        flex-shrink: 0;
    }

    .hotel-log-dashboard .heading-title {
        font-size: 25px;
        line-height: 1.3;
        font-weight: 700;
        margin: 0 0 5px;
        color: #ffffff;
    }

    .hotel-log-dashboard .heading-subtitle {
        margin: 0;
        color: rgba(255, 255, 255, 0.82);
        font-size: 14px;
    }

    .hotel-log-dashboard .refresh-button {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-radius: 9px;
        padding: 9px 16px;
        font-weight: 600;
        transition: all 0.25s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .hotel-log-dashboard .refresh-button:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.24);
        transform: translateY(-1px);
    }

    .hotel-log-dashboard .stat-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 15px;
        padding: 21px;
        height: 100%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(31, 45, 61, 0.06);
        transition: all 0.25s ease;
    }

    .hotel-log-dashboard .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(31, 45, 61, 0.11);
    }

    .hotel-log-dashboard .stat-card::after {
        content: "";
        position: absolute;
        width: 72px;
        height: 72px;
        border-radius: 50%;
        right: -25px;
        top: -25px;
        opacity: 0.09;
    }

    .hotel-log-dashboard .stat-card.card-primary::after {
        background: var(--primary-color);
    }

    .hotel-log-dashboard .stat-card.card-info::after {
        background: var(--info-color);
    }

    .hotel-log-dashboard .stat-card.card-success::after {
        background: var(--success-color);
    }

    .hotel-log-dashboard .stat-card.card-danger::after {
        background: var(--danger-color);
    }

    .hotel-log-dashboard .stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
    }

    .hotel-log-dashboard .stat-label {
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .hotel-log-dashboard .stat-number {
        color: var(--text-dark);
        font-size: 29px;
        line-height: 1;
        font-weight: 750;
        margin: 0;
    }

    .hotel-log-dashboard .stat-description {
        color: #5f6f81 !important;
        font-size: 12px;
        font-weight: 700;
        margin-top: 13px;
        margin-bottom: 0;
    }

    .hotel-log-dashboard .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .hotel-log-dashboard .card-primary .stat-icon {
        background: rgba(32, 125, 166, 0.12);
        color: var(--primary-color);
    }

    .hotel-log-dashboard .card-info .stat-icon {
        background: rgba(83, 109, 254, 0.11);
        color: var(--info-color);
    }

    .hotel-log-dashboard .card-success .stat-icon {
        background: rgba(34, 160, 107, 0.11);
        color: var(--success-color);
    }

    .hotel-log-dashboard .card-danger .stat-icon {
        background: rgba(224, 82, 82, 0.11);
        color: var(--danger-color);
    }

    .hotel-log-dashboard .content-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(31, 45, 61, 0.06);
    }

    .hotel-log-dashboard .content-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .hotel-log-dashboard .content-card-title {
        color: var(--text-dark);
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .hotel-log-dashboard .content-card-subtitle {
        color: var(--text-muted) !important;
        font-weight: 700;
        font-size: 12px;
        margin: 4px 0 0;
    }

    .hotel-log-dashboard .content-card-body {
        padding: 22px;
    }

    .hotel-log-dashboard .tracking-rate-box {
        background: linear-gradient(135deg, #f4fbff, #f8fbfd);
        border: 1px solid #dcecf4;
        border-radius: 13px;
        padding: 22px;
    }

    .hotel-log-dashboard .tracking-rate {
        color: var(--primary-color);
        font-size: 34px;
        line-height: 1;
        font-weight: 750;
        margin: 6px 0 12px;
    }

    .hotel-log-dashboard .custom-progress {
        height: 10px;
        background: #e9f0f4;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 13px;
    }

    .hotel-log-dashboard .custom-progress-bar {
        height: 100%;
        border-radius: 20px;
        background: linear-gradient(
            90deg,
            var(--primary-color),
            #2ba8c7
        );
        transition: width 0.4s ease;
    }

    .hotel-log-dashboard .summary-table {
        margin-bottom: 0;
    }

    .hotel-log-dashboard .summary-table thead th {
        background: #f7f9fc;
        color: #5c6b7a;
        border-color: var(--border-color);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 13px 16px;
    }

    .hotel-log-dashboard .summary-table tbody td {
        border-color: var(--border-color);
        padding: 14px 16px;
        vertical-align: middle;
        color: #445466;
        font-size: 14px;
    }

    .hotel-log-dashboard .summary-table tbody tr:hover {
        background: #fbfdff;
    }

    .hotel-log-dashboard .summary-name {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .hotel-log-dashboard .summary-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hotel-log-dashboard .icon-primary {
        color: var(--primary-color);
        background: rgba(32, 125, 166, 0.11);
    }

    .hotel-log-dashboard .icon-info {
        color: var(--info-color);
        background: rgba(83, 109, 254, 0.11);
    }

    .hotel-log-dashboard .icon-success {
        color: var(--success-color);
        background: rgba(34, 160, 107, 0.11);
    }

    .hotel-log-dashboard .icon-danger {
        color: var(--danger-color);
        background: rgba(224, 82, 82, 0.11);
    }

    .hotel-log-dashboard .count-badge {
        display: inline-block;
        min-width: 68px;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
    }

    .hotel-log-dashboard .badge-primary-soft {
        color: var(--primary-color);
        background: rgba(32, 125, 166, 0.11);
    }

    .hotel-log-dashboard .badge-info-soft {
        color: var(--info-color);
        background: rgba(83, 109, 254, 0.11);
    }

    .hotel-log-dashboard .badge-success-soft {
        color: var(--success-color);
        background: rgba(34, 160, 107, 0.11);
    }

    .hotel-log-dashboard .badge-danger-soft {
        color: var(--danger-color);
        background: rgba(224, 82, 82, 0.11);
    }

    .hotel-log-dashboard .mini-detail {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 0;
        border-bottom: 1px dashed var(--border-color);
    }

    .hotel-log-dashboard .mini-detail:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .hotel-log-dashboard .mini-detail:first-child {
        padding-top: 0;
    }

    .hotel-log-dashboard .mini-detail-label {
        color: var(--text-muted);
        font-size: 13px;
    }

    .hotel-log-dashboard .mini-detail-value {
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 700;
    }

    @media (max-width: 767px) {
        .hotel-log-dashboard .dashboard-heading {
            padding: 22px 18px;
        }

        .hotel-log-dashboard .heading-title {
            font-size: 21px;
        }

        .hotel-log-dashboard .refresh-button {
            margin-top: 16px;
        }

        .hotel-log-dashboard .content-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .hotel-log-dashboard .stat-number {
            font-size: 25px;
        }
    }
</style>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-bar">
            <div class="row page-titles">
                <div class="col-lg-3 col-sm-6 col-6 align-self-center">
                    <h4 class="text-themecolor">Hotel Log Summary</h4>
                </div>
                <div class="col-lg-2 only-for-dashbord"></div>
                <div class="col-lg-7 col-sm-6 col-6 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb justify-content-end">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
                            <li class="breadcrumb-item active">Hotel Log Summary</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content-wrapper hotel-log-dashboard mt-3">

            <?php
                $selected_location = $filters['location'] ?? 'all';
                $selected_booking  = $filters['booking_type'] ?? '';
                $selected_from     = $filters['from_date'] ?? '';
                $selected_to       = $filters['to_date'] ?? '';
                $selected_status   = $filters['status'] ?? '';
            ?>

            <style>
                .hotel-report-filter {
                    background: #ffffff;
                    border: 1px solid #e5ebf1;
                    border-radius: 14px;
                    box-shadow: 0 5px 18px rgba(31, 45, 61, 0.06);
                    margin-bottom: 24px;
                    overflow: hidden;
                }

                .hotel-report-filter .filter-header {
                    background: #f8fafc;
                    border-bottom: 1px solid #e5ebf1;
                    padding: 16px 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 15px;
                }

                .hotel-report-filter .filter-heading {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }

                .hotel-report-filter .filter-heading-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 10px;
                    background: rgba(32, 125, 166, 0.12);
                    color: #207da6;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 17px;
                    flex-shrink: 0;
                }

                .hotel-report-filter .filter-title {
                    color: #27384a;
                    font-size: 16px;
                    font-weight: 700;
                    margin: 0;
                }

                .hotel-report-filter .filter-subtitle {
                    color: #7a8998 !important;
                    font-size: 12px;
                    margin: 3px 0 0 !important;
                }

                .hotel-report-filter .filter-body {
                    padding: 20px;
                }

                .hotel-report-filter .filter-field {
                    margin-bottom: 4px;
                }

                .hotel-report-filter .filter-label {
                    display: block;
                    color: #536273;
                    font-size: 12px;
                    font-weight: 700;
                    margin-bottom: 7px;
                }

                .hotel-report-filter .filter-control {
                    width: 100%;
                    height: 38px;
                    border: 1px solid #d9e2eb;
                    border-radius: 8px;
                    background: #ffffff;
                    color: #344457;
                    font-size: 13px;
                    padding: 6px 11px;
                    box-shadow: none;
                    transition: border-color 0.2s ease, box-shadow 0.2s ease;
                }

                .hotel-report-filter .filter-control:focus {
                    border-color: #207da6;
                    box-shadow: 0 0 0 3px rgba(32, 125, 166, 0.10);
                    outline: none;
                }

                .hotel-report-filter select.filter-control {
                    cursor: pointer;
                }

                .hotel-report-filter .date-input-container {
                    position: relative;
                    width: 100%;
                }

                .hotel-report-filter .date-display-input {
                    width: 100%;
                    height: 38px;
                    border: 1px solid #d9e2eb;
                    border-radius: 8px;
                    background: #ffffff;
                    color: #344457;
                    font-size: 13px;
                    padding: 6px 40px 6px 11px;
                    cursor: pointer;
                    box-shadow: none;
                }

                .hotel-report-filter .date-display-input:focus {
                    border-color: #207da6;
                    box-shadow: 0 0 0 3px rgba(32, 125, 166, 0.10);
                    outline: none;
                }

                .hotel-report-filter .actual-date-input {
                    position: absolute;
                    right: 8px;
                    top: 50%;
                    width: 24px;
                    height: 28px;
                    padding: 0;
                    border: none;
                    background: transparent;
                    transform: translateY(-50%);
                    cursor: pointer;
                    opacity: 0;
                    z-index: 3;
                }

                .hotel-report-filter .date-calendar-icon {
                    position: absolute;
                    right: 11px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #207da6;
                    font-size: 15px;
                    pointer-events: none;
                    z-index: 2;
                }

                .hotel-report-filter .filter-actions {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    height: 38px;
                }

                .hotel-report-filter .btn-filter {
                    min-height: 38px;
                    border-radius: 8px;
                    padding: 8px 14px;
                    font-size: 13px;
                    font-weight: 600;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 6px;
                    white-space: nowrap;
                }

                .hotel-report-filter .btn-apply-filter {
                    background: #207da6;
                    border: 1px solid #207da6;
                    color: #ffffff;
                }

                .hotel-report-filter .btn-apply-filter:hover,
                .hotel-report-filter .btn-apply-filter:focus {
                    background: #176b8f;
                    border-color: #176b8f;
                    color: #ffffff;
                }

                .hotel-report-filter .btn-reset-filter {
                    background: #f1f4f7;
                    border: 1px solid #dce4eb;
                    color: #536273;
                }

                .hotel-report-filter .btn-reset-filter:hover,
                .hotel-report-filter .btn-reset-filter:focus {
                    background: #e5ebf0;
                    color: #344457;
                }

                @media (max-width: 767px) {
                    .hotel-report-filter .filter-header {
                        padding: 14px 16px;
                    }

                    .hotel-report-filter .filter-body {
                        padding: 16px;
                    }

                    .hotel-report-filter .filter-field {
                        margin-bottom: 15px;
                    }

                    .hotel-report-filter .filter-actions {
                        height: auto;
                    }

                    .hotel-report-filter .btn-filter {
                        flex: 1;
                    }
                }
            </style>

            <div class="hotel-report-filter">

                <div class="filter-header">
                    <div class="filter-heading">

                        <div class="filter-heading-icon">
                            <i class="fa fa-filter"></i>
                        </div>

                        <div>
                            <h3 class="filter-title">
                                Report Filters
                            </h3>

                            <p class="filter-subtitle">
                                Filter quotation and hotel email log records
                            </p>
                        </div>

                    </div>
                </div>

                <div class="filter-body">

                    <form method="get"
                        action="<?= current_url(); ?>"
                        id="hotelLogFilterForm">

                        <div class="row align-items-end">

                            <!-- Location -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label for="locationFilter"
                                        class="filter-label">
                                        Location
                                    </label>

                                    <select name="location"
                                            id="locationFilter"
                                            class="filter-control form-control form-control-sm">

                                        <?php foreach ($locations as $location_name => $types): ?>

                                            <option value="<?= html_escape($location_name); ?>"
                                                <?= $selected_location === $location_name
                                                    ? 'selected'
                                                    : ''; ?>>

                                                <?= $location_name === 'all'
                                                    ? 'All Locations'
                                                    : ucwords($location_name); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>
                            </div>

                            <!-- Booking Type -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label for="bookingTypeFilter"
                                        class="filter-label">
                                        Booking Type
                                    </label>

                                    <select name="booking_type"
                                            id="bookingTypeFilter"
                                            class="filter-control form-control form-control-sm">

                                        <option value="">
                                            All Booking Types
                                        </option>

                                    </select>

                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label for="date_from"
                                        class="filter-label">
                                        From Date
                                    </label>

                                    <div class="date-input-container">

                                        <input type="text"
                                            id="date_from_show"
                                            class="date-display-input form-control form-control-sm"
                                            value="<?= !empty($selected_from)
                                                    ? date(
                                                        'd-M-Y',
                                                        strtotime($selected_from)
                                                    )
                                                    : ''; ?>"
                                            placeholder="Select From Date"
                                            readonly>

                                        <i class="fa fa-calendar date-calendar-icon"></i>

                                        <input type="date"
                                            name="from_date"
                                            id="date_from"
                                            class="actual-date-input"
                                            value="<?= html_escape($selected_from); ?>">

                                    </div>

                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label for="date_to"
                                        class="filter-label">
                                        To Date
                                    </label>

                                    <div class="date-input-container">

                                        <input type="text"
                                            id="date_to_show"
                                            class="date-display-input form-control form-control-sm"
                                            value="<?= !empty($selected_to)
                                                    ? date(
                                                        'd-M-Y',
                                                        strtotime($selected_to)
                                                    )
                                                    : ''; ?>"
                                            placeholder="Select To Date"
                                            readonly>

                                        <i class="fa fa-calendar date-calendar-icon"></i>

                                        <input type="date"
                                            name="to_date"
                                            id="date_to"
                                            class="actual-date-input"
                                            value="<?= html_escape($selected_to); ?>"
                                            min="<?= html_escape($selected_from); ?>">

                                    </div>

                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label for="statusFilter"
                                        class="filter-label">
                                        Status
                                    </label>

                                    <select name="status"
                                            id="statusFilter"
                                            class="filter-control form-control form-control-sm">

                                        <option value="">
                                            All Statuses
                                        </option>

                                        <?php foreach ($status_rows as $status_row): ?>

                                            <?php
                                            $status_value = trim(
                                                (string) $status_row->status
                                            );
                                            ?>

                                            <option value="<?= html_escape($status_value); ?>"
                                                <?= strtolower($selected_status) ===
                                                    strtolower($status_value)
                                                    ? 'selected'
                                                    : ''; ?>>

                                                <?= html_escape(
                                                    ucwords(
                                                        str_replace(
                                                            ['_', '-'],
                                                            ' ',
                                                            $status_value
                                                        )
                                                    )
                                                ); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="col-xl-2 col-lg-4 col-md-6">
                                <div class="filter-field">

                                    <label class="filter-label d-none d-md-block">
                                        &nbsp;
                                    </label>

                                    <div class="filter-actions">

                                        <button type="submit"
                                                class="btn btn-sm btn-filter btn-apply-filter">

                                            <i class="fa fa-search"></i>
                                            Apply

                                        </button>

                                        <a href="<?= current_url(); ?>"
                                        class="btn btn-sm btn-filter btn-reset-filter">

                                            <i class="fa fa-refresh"></i>
                                            Reset

                                        </a>

                                    </div>

                                </div>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

            <!-- Page Heading -->
            <div class="dashboard-heading">
                <div class="heading-content">
                    <div class="row align-items-center">

                        <div class="col-md-8">
                            <div class="d-flex align-items-center">

                                <div class="heading-icon">
                                    <i class="fa fa-chart-bar"></i>
                                </div>

                                <div>
                                    <h1 class="heading-title">
                                        Hotel Email Log Summary
                                    </h1>

                                    <p class="heading-subtitle">
                                        Overall quotation and hotel link click tracking report
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-4 text-md-end">
                            <a href="<?= current_url(); ?>"
                               class="refresh-button">
                                <i class="fa fa-refresh"></i>
                                Refresh Data
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="row">

                <!-- Total Quotations -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                    <div class="stat-card card-primary">

                        <div class="stat-top">
                            <div>
                                <div class="stat-label">
                                    Total Quotations
                                </div>

                                <h2 class="stat-number">
                                    <?= number_format($total_quotations); ?>
                                </h2>
                            </div>

                            <div class="stat-icon">
                                <i class="fa fa-file"></i>
                            </div>
                        </div>

                        <p class="stat-description">
                            All quotation records available in the system
                        </p>

                    </div>
                </div>

                <!-- Total Hotel Clicks -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                    <div class="stat-card card-info">

                        <div class="stat-top">
                            <div>
                                <div class="stat-label">
                                    Total Hotel Clicks
                                </div>

                                <h2 class="stat-number">
                                    <?= number_format($total_hotel_logs); ?>
                                </h2>
                            </div>

                            <div class="stat-icon">
                                <i class="fa fa-mouse-pointer"></i>
                            </div>
                        </div>

                        <p class="stat-description">
                            Total rows recorded in hotel email logs
                        </p>

                    </div>
                </div>

                <!-- Quotations With Logs -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                    <div class="stat-card card-success">

                        <div class="stat-top">
                            <div>
                                <div class="stat-label">
                                    With Hotel Logs
                                </div>

                                <h2 class="stat-number">
                                    <?= number_format($quotations_with_logs); ?>
                                </h2>
                            </div>

                            <div class="stat-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                        </div>

                        <p class="stat-description">
                            Unique quotations with at least one hotel click
                        </p>

                    </div>
                </div>

                <!-- Quotations Without Logs -->
                <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
                    <div class="stat-card card-danger">

                        <div class="stat-top">
                            <div>
                                <div class="stat-label">
                                    Without Hotel Logs
                                </div>

                                <h2 class="stat-number">
                                    <?= number_format($quotations_without_logs); ?>
                                </h2>
                            </div>

                            <div class="stat-icon">
                                <i class="fa fa-times-circle"></i>
                            </div>
                        </div>

                        <p class="stat-description">
                            Quotations having no hotel email click record
                        </p>

                    </div>
                </div>

            </div>

            <div class="row">

                <!-- Tracking Overview -->
                <div class="col-xl-4 col-lg-5 mb-4">
                    <div class="content-card h-100">

                        <div class="content-card-header">
                            <div>
                                <h3 class="content-card-title">
                                    Tracking Overview
                                </h3>

                                <p class="content-card-subtitle">
                                    Hotel click coverage across quotations
                                </p>
                            </div>

                            <i class="fa fa-line-chart text-muted"></i>
                        </div>

                        <div class="content-card-body">

                            <div class="tracking-rate-box">
                                <div class="text-muted small">
                                    Tracking coverage
                                </div>

                                <div class="tracking-rate">
                                    <?= number_format($tracking_percentage, 1); ?>%
                                </div>

                                <div class="text-muted small">
                                    <?= number_format($quotations_with_logs); ?>
                                    out of
                                    <?= number_format($total_quotations); ?>
                                    quotations have hotel logs.
                                </div>

                                <div class="custom-progress">
                                    <div class="custom-progress-bar"
                                         style="width: <?= min(100, $tracking_percentage); ?>%;">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">

                                <div class="mini-detail">
                                    <span class="mini-detail-label">
                                        Total quotation records
                                    </span>

                                    <span class="mini-detail-value">
                                        <?= number_format($total_quotations); ?>
                                    </span>
                                </div>

                                <div class="mini-detail">
                                    <span class="mini-detail-label">
                                        Unique tracked quotations
                                    </span>

                                    <span class="mini-detail-value text-success">
                                        <?= number_format($quotations_with_logs); ?>
                                    </span>
                                </div>

                                <div class="mini-detail">
                                    <span class="mini-detail-label">
                                        Untracked quotations
                                    </span>

                                    <span class="mini-detail-value text-danger">
                                        <?= number_format($quotations_without_logs); ?>
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <!-- Summary Table -->
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="content-card h-100">

                        <div class="content-card-header">
                            <div>
                                <h3 class="content-card-title">
                                    Overall Summary
                                </h3>

                                <p class="content-card-subtitle">
                                    Complete quotation and hotel click statistics
                                </p>
                            </div>

                            <span class="count-badge badge-primary-soft">
                                <?= number_format($total_hotel_logs); ?> Logs
                            </span>
                        </div>

                        <div class="table-responsive">
                            <table class="table summary-table">

                                <thead>
                                    <tr>
                                        <th>Summary Type</th>
                                        <th class="text-center" style="width: 160px;">
                                            Count
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>
                                            <div class="summary-name">
                                                <span class="summary-icon icon-primary">
                                                    <i class="fa fa-file"></i>
                                                </span>

                                                <div>
                                                    <strong>
                                                        Total Quotations
                                                    </strong>

                                                    <div class="text-muted small">
                                                        All quotation records
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="count-badge badge-primary-soft">
                                                <?= number_format($total_quotations); ?>
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="summary-name">
                                                <span class="summary-icon icon-info">
                                                    <i class="fa fa-mouse-pointer"></i>
                                                </span>

                                                <div>
                                                    <strong>
                                                        Total Hotel Email Logs
                                                    </strong>

                                                    <div class="text-muted small">
                                                        All hotel click entries
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="count-badge badge-info-soft">
                                                <?= number_format($total_hotel_logs); ?>
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="summary-name">
                                                <span class="summary-icon icon-success">
                                                    <i class="fa fa-check-circle"></i>
                                                </span>

                                                <div>
                                                    <strong>
                                                        Quotations With Hotel Logs
                                                    </strong>

                                                    <div class="text-muted small">
                                                        Unique tracked quotations
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="count-badge badge-success-soft">
                                                <?= number_format($quotations_with_logs); ?>
                                            </span>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="summary-name">
                                                <span class="summary-icon icon-danger">
                                                    <i class="fa fa-times-circle"></i>
                                                </span>

                                                <div>
                                                    <strong>
                                                        Quotations Without Hotel Logs
                                                    </strong>

                                                    <div class="text-muted small">
                                                        Quotations not clicked yet
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="count-badge badge-danger-soft">
                                                <?= number_format($quotations_without_logs); ?>
                                            </span>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const locations = <?= json_encode(
            $locations,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        ); ?>;

        const savedBookingType = <?= json_encode($selected_booking); ?>;

        const locationFilter  = document.getElementById('locationFilter');
        const bookingFilter   = document.getElementById('bookingTypeFilter');

        const fromDateInput   = document.getElementById('date_from');
        const toDateInput     = document.getElementById('date_to');

        const fromDateDisplay = document.getElementById('date_from_show');
        const toDateDisplay   = document.getElementById('date_to_show');

        function loadBookingTypes(selectedValue = '') {
            const selectedLocation = locationFilter.value || 'all';
            const bookingTypes = locations[selectedLocation] || [];

            bookingFilter.innerHTML = '';

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'All Booking Types';

            bookingFilter.appendChild(defaultOption);

            bookingTypes.forEach(function (bookingType) {
                const option = document.createElement('option');

                option.value = bookingType;
                option.textContent = bookingType;

                if (bookingType === selectedValue) {
                    option.selected = true;
                }

                bookingFilter.appendChild(option);
            });
        }

        function formatDisplayDate(dateValue) {
            if (!dateValue) {
                return '';
            }

            const parts = dateValue.split('-');

            if (parts.length !== 3) {
                return '';
            }

            const months = [
                'Jan', 'Feb', 'Mar', 'Apr',
                'May', 'Jun', 'Jul', 'Aug',
                'Sep', 'Oct', 'Nov', 'Dec'
            ];

            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1;
            const day = parts[2];

            if (monthIndex < 0 || monthIndex > 11) {
                return '';
            }

            return day + '-' + months[monthIndex] + '-' + year;
        }

        function openDatePicker(input) {
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        loadBookingTypes(savedBookingType);

        locationFilter.addEventListener('change', function () {
            loadBookingTypes('');
        });

        fromDateDisplay.addEventListener('click', function () {
            openDatePicker(fromDateInput);
        });

        toDateDisplay.addEventListener('click', function () {
            openDatePicker(toDateInput);
        });

        fromDateInput.addEventListener('change', function () {
            const selectedFromDate = this.value;

            fromDateDisplay.value = formatDisplayDate(selectedFromDate);

            /*
            * To date में From date से पहले की dates disable होंगी.
            */
            toDateInput.min = selectedFromDate;

            /*
            * Existing To date invalid हो तो clear करें.
            */
            if (
                selectedFromDate !== '' &&
                toDateInput.value !== '' &&
                toDateInput.value < selectedFromDate
            ) {
                toDateInput.value = '';
                toDateDisplay.value = '';
            }
        });

        toDateInput.addEventListener('change', function () {
            toDateDisplay.value = formatDisplayDate(this.value);
        });

        /*
        * Page load पर minimum To date set करें.
        */
        if (fromDateInput.value !== '') {
            toDateInput.min = fromDateInput.value;
        }
    });
</script>