<style>
    .budget-date-container{
        position:relative;
        width:100%
    }
    .budget-date-display{
        width:100%;
        height:44px;
        padding-right:45px;
        background:#fff!important;
        color:#111!important;
        cursor:pointer!important
    }
    .budget-native-date{
        position:absolute;
        top:0;
        right:0;
        width:45px;
        height:44px;
        opacity:0;
        cursor:pointer;
        z-index:3
    }
    .budget-date-icon{
        position:absolute;
        top:0;
        right:0;
        width:45px;
        height:44px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#1974d2;
        background:#eef5ff;
        border-left:1px solid #dbe3ec;
        border-radius:0 8px 8px 0;
        pointer-events:none;
        z-index:2
    }
    .budget-tracking-page{padding-bottom:30px}
    .budget-filter-card{border:0;border-radius:14px;background:#fff;box-shadow:0 5px 22px rgba(15,23,42,.07);overflow:hidden}
    .budget-filter-header{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid #edf0f3;background:linear-gradient(135deg,#f8fbff,#eef5fc)}
    .budget-filter-title{margin:0;color:#17324d;font-size:17px;font-weight:700}
    .budget-filter-subtitle{margin-top:4px;color:#718096;font-size:12px}
    .budget-filter-body{padding:20px 22px}
    .budget-filter-body .form-label{margin-bottom:7px;color:#475569;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.35px}
    .budget-filter-body .form-control,.budget-filter-body .form-select{height:44px;border:1px solid #dbe3ec;border-radius:9px;font-size:13px}
    .budget-filter-body .form-control:focus,.budget-filter-body .form-select:focus{border-color:#1974d2;box-shadow:0 0 0 3px rgba(25,116,210,.12)}
    .budget-filter-body .btn{height:44px;border-radius:9px;font-size:13px;font-weight:700}
    .budget-summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:20px}
    .budget-summary-card{position:relative;padding:22px;border:0;border-radius:15px;background:#fff;box-shadow:0 5px 22px rgba(15,23,42,.08);overflow:hidden;transition:.2s ease}
    .budget-summary-card:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(15,23,42,.13)}
    .budget-summary-card::before{content:"";position:absolute;top:0;left:0;width:5px;height:100%}
    .budget-summary-card.total::before{background:#1974d2}
    .budget-summary-card.final::before{background:#198754}
    .budget-summary-card.pending::before{background:#f0ad00}
    .summary-card-top{display:flex;align-items:center;justify-content:space-between;gap:14px}
    .summary-card-label{margin:0;color:#64748b;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.35px}
    .summary-card-icon{display:flex;align-items:center;justify-content:center;width:45px;height:45px;border-radius:12px;font-size:19px}
    .total .summary-card-icon{background:#e8f2ff;color:#1974d2}
    .final .summary-card-icon{background:#e3f7ea;color:#198754}
    .pending .summary-card-icon{background:#fff2c8;color:#b27b00}
    .summary-count-button{display:inline-block;margin-top:14px;padding:0;border:0;background:transparent;font-size:34px;font-weight:800;line-height:1;color:#182230;cursor:pointer}
    .summary-count-button:hover{color:#1974d2}
    .summary-card-note{display:block;margin-top:7px;color:#94a3b8;font-size:12px}
    .active-filter-box{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:17px;padding-top:15px;border-top:1px dashed #dce4ec}
    .active-filter-label{color:#64748b;font-size:12px;font-weight:700}
    .active-filter-badge{display:inline-flex;align-items:center;padding:6px 10px;border-radius:20px;background:#eef5ff;color:#1765ae;font-size:11px;font-weight:700}
    @media(max-width:992px){.budget-summary-grid{grid-template-columns:1fr}}


    #finalBudgetDetailsModal .modal-dialog{max-width:95%;margin:25px auto}
    #finalBudgetDetailsModal .modal-content{border:0;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    #finalBudgetDetailsModal .modal-header{padding:18px 22px;background:linear-gradient(135deg,#163a5f,#1974d2);color:#fff;border:0;align-items:flex-start}
    #finalBudgetDetailsModal .modal-title{display:block;font-size:20px;font-weight:700}
    .final-budget-subtitle{display:block;margin-top:4px;font-size:13px;color:rgba(255,255,255,.8)}
    .final-budget-legend{display:flex;flex-wrap:wrap;gap:8px;margin-top:13px}
    .legend-item{display:inline-flex;align-items:center;gap:7px;padding:6px 11px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.2);border-radius:20px;font-size:12px;font-weight:600}
    .legend-dot{width:9px;height:9px;border-radius:50%;display:inline-block}
    .legend-dot.saving{background:#43d17d}
    .legend-dot.exceeded{background:#ff7272}
    .legend-dot.equal{background:#ffc107}
    #finalBudgetDetailsModal .btn-close{filter:invert(1);opacity:1}
    #finalBudgetDetailsModal .modal-body{padding:20px;background:#f5f7fa}
    .final-budget-table-card{background:#fff;border:1px solid #e7ebf0;border-radius:12px;overflow:hidden}
    #final_budget_details_table{margin:0!important}
    #final_budget_details_table thead th{background:#edf3f9;color:#243447;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.3px;white-space:nowrap;border-color:#dfe6ed;vertical-align:middle}
    #final_budget_details_table tbody td{vertical-align:middle;font-size:13px;border-color:#edf0f3;padding:11px 10px}
    #final_budget_details_table tbody tr:hover{background:#f4f9ff}
    .enquiry-number{font-weight:700;color:#1974d2}
    .quote-badge{display:inline-flex;align-items:center;justify-content:center;min-width:72px;padding:7px 11px;border-radius:20px;background:#e8f2ff;color:#1261ad;font-size:12px;font-weight:700}
    .amount-value{font-weight:600;color:#263238;white-space:nowrap}
    .difference-box{display:inline-flex;flex-direction:column;align-items:flex-end;gap:3px}
    .difference-amount{display:inline-block;min-width:105px;padding:6px 10px;border-radius:6px;font-weight:700;text-align:center;white-space:nowrap}
    .difference-status{font-size:11px;font-weight:600}
    .difference-saving .difference-amount{background:#dff7e8;color:#13743b}
    .difference-saving .difference-status{color:#198754}
    .difference-exceeded .difference-amount{background:#ffe2e5;color:#b42332}
    .difference-exceeded .difference-status{color:#dc3545}
    .difference-equal .difference-amount{background:#fff0bf;color:#765900}
    .difference-equal .difference-status{color:#997000}
    .margin-positive{font-weight:700;color:#198754}
    .margin-negative{font-weight:700;color:#dc3545}
    .margin-zero{font-weight:700;color:#d49100}
    .saved-date{white-space:nowrap;color:#5f6b76;font-size:12px}
    #finalBudgetDetailsModal .modal-footer{padding:12px 20px;background:#fff;border-top:1px solid #e5e9ed}
    @media(max-width:768px){
        #finalBudgetDetailsModal .modal-dialog{max-width:100%;margin:8px}
        #finalBudgetDetailsModal .modal-header{padding:15px}
        #finalBudgetDetailsModal .modal-body{padding:10px}
    }
</style>
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-content-wrapper">
            <div class="page-content budget-tracking-page">
                    <div class="page-bar">
                        <div class="row page-titles">
                            <div class="col-md-5 col-5 align-self-center">
                                <h4 class="text-themecolor">Budget Tracking Report</h4>
                            </div>
                            <div class="col-md-7 col-7 align-self-center text-end">
                                <div class="d-flex justify-content-end align-items-center">
                                    <ol class="breadcrumb justify-content-end">
                                        <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard');?>" style="color:#212529;">Home</a></li>
                                        <li class="breadcrumb-item active"><a href="<?php echo base_url('budget-report-tracking');?>" style="color:#01c0c8;">Budget Tracking Report</a></li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="budget-filter-card mt-4">
                    <div class="budget-filter-header">
                        <div>
                            <h5 class="budget-filter-title">
                                Budget Tracking Filters
                            </h5>
            
                            <div class="budget-filter-subtitle">
                                Filter quote final and final-budget records by date
                            </div>
                        </div>
            
                        <i class="fa fa-filter text-primary" style="font-size:20px;"></i>
                    </div>
            
                    <div class="budget-filter-body">
                        <form method="get" action="<?= current_url() ?>" id="budgetTrackingFilterForm">
                            <div class="row g-3 align-items-end">
            
                            <div class="col-md-3">
                                <label for="from_date">From Date</label>
                                <div class="budget-date-container">
                                    <input type="text" id="from_date_display" class="form-control budget-date-display" value="<?= !empty($filters['from_date'])?date('d M Y',strtotime($filters['from_date'])):'' ?>" placeholder="Select from date" readonly>
                                    <?= form_input([
                                        'type'=>'date',
                                        'name'=>'from_date',
                                        'id'=>'from_date',
                                        'class'=>'budget-native-date',
                                        'value'=>$filters['from_date']??''
                                    ]) ?>
                                    <span class="budget-date-icon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="to_date">To Date</label>
                                <div class="budget-date-container">
                                    <input type="text" id="to_date_display" class="form-control budget-date-display" value="<?= !empty($filters['to_date'])?date('d M Y',strtotime($filters['to_date'])):'' ?>" placeholder="Select to date" readonly>
                                    <?= form_input([
                                        'type'=>'date',
                                        'name'=>'to_date',
                                        'id'=>'to_date',
                                        'class'=>'budget-native-date',
                                        'value'=>$filters['to_date']??''
                                    ]) ?>
                                    <span class="budget-date-icon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
            
                                <!-- <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Budget Status</label>
            
                                    <select name="status" id="budget_status" class="form-select">
                                        <option value="all" <?= ($filters['status']??'all')==='all'?'selected':'' ?>>
                                            All
                                        </option>
            
                                        <option value="pending" <?= ($filters['status']??'')==='pending'?'selected':'' ?>>
                                            Pending
                                        </option>
            
                                        <option value="final_budget" <?= ($filters['status']??'')==='final_budget'?'selected':'' ?>>
                                            Final Budget
                                        </option>
                                    </select>
                                </div> -->
            
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary flex-fill">
                                            <i class="fa fa-filter"></i>
                                            Apply Filter
                                        </button>
            
                                        <a href="<?= current_url() ?>" class="btn btn-outline-secondary flex-fill">
                                            <i class="fa fa-refresh"></i>
                                            Reset
                                        </a>
                                    </div>
                                </div>
            
                            </div>
            
                            <?php
                            $hasFilter=
                                !empty($filters['from_date']) ||
                                !empty($filters['to_date']) ||
                                ($filters['status']??'all')!=='all';
                            ?>
            
                            <?php if($hasFilter): ?>
                                <div class="active-filter-box">
                                    <span class="active-filter-label">
                                        Active filters:
                                    </span>
            
                                    <?php if(!empty($filters['from_date'])): ?>
                                        <span class="active-filter-badge">
                                            From <?= date('d M Y',strtotime($filters['from_date'])) ?>
                                        </span>
                                    <?php endif; ?>
            
                                    <?php if(!empty($filters['to_date'])): ?>
                                        <span class="active-filter-badge">
                                            To <?= date('d M Y',strtotime($filters['to_date'])) ?>
                                        </span>
                                    <?php endif; ?>
            
                                    <?php if(($filters['status']??'all')!=='all'): ?>
                                        <span class="active-filter-badge">
                                            <?= ($filters['status']==='pending')?'Pending':'Final Budget' ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            
                <div class="budget-summary-grid">
            
                    <div class="budget-summary-card total">
                        <div class="summary-card-top">
                            <h6 class="summary-card-label">Total Quote Final</h6>

                            <span class="summary-card-icon">
                                <i class="fa fa-file-text-o"></i>
                            </span>
                        </div>

                        <span class="summary-count-button summary-count-static">
                            <?= (int)($budget_summary['total_quote_final']??0) ?>
                        </span>

                        <span class="summary-card-note">
                            Based on quotation modified date
                        </span>
                    </div>
            
                    <div class="budget-summary-card final" title="Click on count for view final budget data.">
                        <div class="summary-card-top">
                            <h6 class="summary-card-label">Final Budget</h6>

                            <span class="summary-card-icon">
                                <i class="fa fa-check-circle"></i>
                            </span>
                        </div>

                        <button
                            type="button"
                            class="summary-count-button"
                            id="showFinalBudgetDetails"
                        >
                            <?= (int)($budget_summary['total_final_budget']??0) ?>
                        </button>

                        <span class="summary-card-note">
                            Click count to view final-budget details
                        </span>
                    </div>
            
                    <div class="budget-summary-card pending">
                        <div class="summary-card-top">
                            <h6 class="summary-card-label">Pending Budget</h6>

                            <span class="summary-card-icon">
                                <i class="fa fa-clock-o"></i>
                            </span>
                        </div>

                        <span class="summary-count-button summary-count-static">
                            <?= (int)($budget_summary['total_pending_budget']??0) ?>
                        </span>

                        <span class="summary-card-note">
                            Final budget is still pending
                        </span>
                    </div>
            
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="finalBudgetDetailsModal" tabindex="-1" aria-labelledby="finalBudgetDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="modal-title" id="finalBudgetDetailsModalLabel">
                        Budget Tracking Details
                    </span>

                    <span class="final-budget-subtitle" id="budgetModalSubtitle">
                        Click Final Budget count to load details
                    </span>

                    <div class="final-budget-legend">
                        <span class="legend-item">
                            <span class="legend-dot saving"></span>
                            Budget greater than actual
                        </span>

                        <span class="legend-item">
                            <span class="legend-dot exceeded"></span>
                            Actual greater than budget
                        </span>

                        <span class="legend-item">
                            <span class="legend-dot equal"></span>
                            No difference
                        </span>
                    </div>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="final-budget-table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover w-100" id="final_budget_details_table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Enquiry No</th>
                                    <th class="text-center">Enquiry ID</th>
                                    <th class="text-center">Quote</th>
                                    <th class="text-end">Total Budget</th>
                                    <th class="text-end">Total Actual</th>
                                    <th class="text-end">Difference</th>
                                    <th class="text-end">Margin</th>
                                    <th>Saved Date</th>
                                </tr>
                            </thead>

                            <tbody id="budgetTrackingDetailsBody">
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        Click Final Budget count to load details.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#budget_tracking_table').DataTable({
            responsive: true,
            searching: false,
            paging: false,
            info: false,
            ordering: false
        });
    });

    $(document).ready(function(){
        const fromDate=document.getElementById('from_date');
        const toDate=document.getElementById('to_date');
        const fromDisplay=document.getElementById('from_date_display');
        const toDisplay=document.getElementById('to_date_display');

        function formatDisplayDate(value){
            if(!value){
                return '';
            }

            const parts=value.split('-');

            if(parts.length!==3){
                return '';
            }

            const months=[
                'Jan','Feb','Mar','Apr','May','Jun',
                'Jul','Aug','Sep','Oct','Nov','Dec'
            ];

            const year=parts[0];
            const month=parseInt(parts[1],10);
            const day=parts[2];

            if(month<1 || month>12){
                return '';
            }

            return day+' '+months[month-1]+' '+year;
        }

        function openDatePicker(input){
            if(typeof input.showPicker==='function'){
                input.showPicker();
            }else{
                input.focus();
                input.click();
            }
        }

        function updateToMinDate(){
            toDate.min=fromDate.value||'';

            if(
                fromDate.value &&
                toDate.value &&
                toDate.value<fromDate.value
            ){
                toDate.value='';
                toDisplay.value='';
            }
        }

        fromDisplay.value=formatDisplayDate(fromDate.value);
        toDisplay.value=formatDisplayDate(toDate.value);
        updateToMinDate();

        fromDate.addEventListener('change',function(){
            fromDisplay.value=formatDisplayDate(this.value);
            updateToMinDate();
        });

        toDate.addEventListener('change',function(){
            if(
                fromDate.value &&
                this.value &&
                this.value<fromDate.value
            ){
                this.value='';
                toDisplay.value='';
                alert('To Date cannot be earlier than From Date.');
                return;
            }

            toDisplay.value=formatDisplayDate(this.value);
        });

        fromDisplay.addEventListener('click',function(){
            openDatePicker(fromDate);
        });

        toDisplay.addEventListener('click',function(){
            openDatePicker(toDate);
        });

        $('#budgetTrackingFilterForm').on('submit',function(event){
            if(
                fromDate.value &&
                toDate.value &&
                toDate.value<fromDate.value
            ){
                event.preventDefault();
                alert('To Date cannot be earlier than From Date.');
                return false;
            }
        });
    });
</script>
<script>
    $(document).ready(function(){
        let finalBudgetTable=null;
        let finalBudgetRequest=null;

        function escapeHtml(value){
            return $('<div>').text(value??'').html();
        }

        function showFinalBudgetModal(){
            const modalElement=document.getElementById(
                'finalBudgetDetailsModal'
            );

            if(window.bootstrap && bootstrap.Modal){
                bootstrap.Modal
                    .getOrCreateInstance(modalElement)
                    .show();
            }else{
                $('#finalBudgetDetailsModal').modal('show');
            }
        }

        function destroyFinalBudgetTable(){
            if(
                $.fn.DataTable &&
                $.fn.DataTable.isDataTable(
                    '#final_budget_details_table'
                )
            ){
                $('#final_budget_details_table')
                    .DataTable()
                    .clear()
                    .destroy();
            }

            finalBudgetTable=null;
        }

        function showFinalBudgetMessage(
            message,
            className,
            showSpinner
        ){
            const icon=showSpinner
                ? '<i class="fa fa-spinner fa-spin me-1"></i>'
                : '';

            $('#budgetTrackingDetailsBody').html(
                '<tr>'+
                    '<td colspan="9" class="text-center py-5 '+className+'">'+
                        icon+
                        escapeHtml(message)+
                    '</td>'+
                '</tr>'
            );
        }

        $('#showFinalBudgetDetails').on('click',function(){
            const $button=$(this);

            destroyFinalBudgetTable();

            $('#finalBudgetDetailsModalLabel').text(
                'Final Budget Details'
            );

            $('#budgetModalSubtitle').text(
                'Loading final-budget records...'
            );

            showFinalBudgetMessage(
                'Loading final-budget details...',
                'text-primary',
                true
            );

            showFinalBudgetModal();

            if(finalBudgetRequest!==null){
                finalBudgetRequest.abort();
                finalBudgetRequest=null;
            }

            $button.prop('disabled',true);

            finalBudgetRequest=$.ajax({
                url:"<?= base_url('admin/BudgetReport/budget_tracking_details_ajax') ?>",
                type:'GET',
                dataType:'json',
                cache:false,

                data:{
                    from_date:$('#from_date').val()||'',
                    to_date:$('#to_date').val()||''
                },

                success:function(response){
                    if(!response || response.success!==true){
                        const message=response && response.message
                            ? response.message
                            : 'Unable to load final-budget details.';

                        $('#budgetModalSubtitle').text(
                            'Unable to load records'
                        );

                        showFinalBudgetMessage(
                            message,
                            'text-danger',
                            false
                        );

                        return;
                    }

                    $('#budgetModalSubtitle').text(
                        response.total+
                        ' final-budget records found'
                    );

                    if(
                        !Array.isArray(response.rows) ||
                        response.rows.length===0
                    ){
                        showFinalBudgetMessage(
                            'No final-budget records found.',
                            'text-muted',
                            false
                        );

                        return;
                    }

                    let html='';

                    response.rows.forEach(function(row,index){
                        const differenceRaw=Number(
                            row.difference_raw||0
                        );

                        const differenceSign=
                            differenceRaw>0?'+':'';

                        const differenceHtml=
                            '<div class="difference-box difference-'+
                                escapeHtml(row.difference_class)+
                            '">'+
                                '<span class="difference-amount">'+
                                    differenceSign+
                                    escapeHtml(row.difference)+
                                '</span>'+
                                '<span class="difference-status">'+
                                    escapeHtml(row.difference_status)+
                                '</span>'+
                            '</div>';

                        const marginHtml=
                            '<span class="'+
                                escapeHtml(row.margin_class)+
                            '">'+
                                escapeHtml(row.margin_percentage)+
                            '</span>';

                        html+=
                            '<tr>'+

                                '<td class="text-center">'+
                                    (index+1)+
                                '</td>'+

                                '<td>'+
                                    '<span class="enquiry-number">'+
                                        escapeHtml(row.enquiry_no)+
                                    '</span>'+
                                '</td>'+

                                '<td class="text-center">'+
                                    Number(row.enquiry_id||0)+
                                '</td>'+

                                '<td class="text-center">'+
                                    '<span class="quote-badge">'+
                                        'Quote '+
                                        Number(row.quote_number||1)+
                                    '</span>'+
                                '</td>'+

                                '<td class="text-end">'+
                                    '<span class="amount-value">'+
                                        escapeHtml(row.total_budget)+
                                    '</span>'+
                                '</td>'+

                                '<td class="text-end">'+
                                    '<span class="amount-value">'+
                                        escapeHtml(row.total_actual)+
                                    '</span>'+
                                '</td>'+

                                '<td class="text-end" data-order="'+
                                    differenceRaw+
                                '">'+
                                    differenceHtml+
                                '</td>'+

                                '<td class="text-end" data-order="'+
                                    Number(row.margin_raw||0)+
                                '">'+
                                    marginHtml+
                                '</td>'+

                                '<td data-order="'+
                                    escapeHtml(row.record_date_raw)+
                                '">'+
                                    '<span class="saved-date">'+
                                        escapeHtml(row.saved_date)+
                                    '</span>'+
                                '</td>'+

                            '</tr>';
                    });

                    $('#budgetTrackingDetailsBody').html(html);

                    finalBudgetTable=$(
                        '#final_budget_details_table'
                    ).DataTable({
                        responsive:true,
                        pageLength:10,
                        lengthMenu:[
                            [10,25,50,100,-1],
                            [10,25,50,100,'All']
                        ],
                        order:[[8,'desc']],

                        columnDefs:[
                            {
                                targets:[0,2,3],
                                className:'text-center'
                            },
                            {
                                targets:[4,5,6,7],
                                className:'text-end'
                            }
                        ],

                        language:{
                            search:'Search records:',
                            emptyTable:'No final-budget records found',
                            zeroRecords:'No matching records found'
                        }
                    });
                },

                error:function(xhr,textStatus){
                    if(textStatus==='abort'){
                        return;
                    }

                    let message=
                        'Server error while loading final-budget details.';

                    if(
                        xhr.responseJSON &&
                        xhr.responseJSON.message
                    ){
                        message=xhr.responseJSON.message;
                    }

                    $('#budgetModalSubtitle').text(
                        'Unable to load records'
                    );

                    showFinalBudgetMessage(
                        message,
                        'text-danger',
                        false
                    );

                    console.error(
                        'Final-budget AJAX error:',
                        xhr.responseText
                    );
                },

                complete:function(){
                    finalBudgetRequest=null;
                    $button.prop('disabled',false);
                }
            });
        });

        $('#budgetTrackingFilterForm').on(
            'submit',
            function(event){
                const fromDate=$('#from_date').val();
                const toDate=$('#to_date').val();

                if(fromDate && toDate && fromDate>toDate){
                    event.preventDefault();

                    alert(
                        'From Date cannot be greater than To Date.'
                    );

                    return false;
                }
            }
        );

        $('#finalBudgetDetailsModal').on(
            'hidden.bs.modal',
            function(){
                if(finalBudgetRequest!==null){
                    finalBudgetRequest.abort();
                    finalBudgetRequest=null;
                }

                destroyFinalBudgetTable();

                $('#budgetTrackingDetailsBody').html(
                    '<tr>'+
                        '<td colspan="9" class="text-center text-muted py-4">'+
                            'Click Final Budget count to load details.'+
                        '</td>'+
                    '</tr>'
                );

                $('#budgetModalSubtitle').text(
                    'Click Final Budget count to load details'
                );

                $('#showFinalBudgetDetails').prop(
                    'disabled',
                    false
                );
            }
        );
    });
</script>