<?php include('admin_head_css.php'); ?>
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-content-wrapper">
            <div class="page-bar">
                <div class="row page-titles">
                    <div class="col-lg-3 col-sm-6 col-6 align-self-center">
                        <h4 class="text-themecolor">All Quotations</h4>
                    </div>
                    <div class="col-lg-2 only-for-dashbord"></div>
                    <div class="col-lg-7 col-sm-6 col-6 align-self-center text-end">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb justify-content-end">
                                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo base_url('enquiry-followup'); ?>">QueryBoard</a></li>
                                <li class="breadcrumb-item active">Quotation List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-content">
                <?php echo $this->session->flashdata('message'); unset($_SESSION['message']); ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-box">
                            <div class="card-body">
                                <div class="table-scrollable">
                                    <table id="hotel_log" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>SR No.</th>
                                                <th>Quotation No</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($quotations)): ?>
                                                <?php $i = 1; foreach ($quotations as $quote): ?>
                                                    <tr>
                                                        <td><?= $i ?></td>
                                                        <td>Quote <?= $i ?></td>
                                                        <td><?= date('d-M-Y', strtotime($quote->created ?? $quote->created ?? '')) ?></td>
                                                        <td>
                                                            <?php if ((int) $quote->hotel_log_count > 0): ?>

                                                                <a href="<?= base_url(
                                                                    'hotel-log-details?quotation_id=' . base64_encode($quote->id)
                                                                ); ?>"
                                                                class="btn btn-sm btn-primary"
                                                                target="_blank"
                                                                title="Click here for view hotel email logs">
                                                                    View Logs
                                                                </a>

                                                            <?php else: ?>
                                                                <span title="No Hotel Email Logs Available" >
                                                                    <button
                                                                        class="btn btn-sm btn-primary"
                                                                        disabled>
                                                                            View Logs
                                                                    </button>
                                                                </span>

                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php $i++; endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="4" class="text-center">No quotations found for this enquiry.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#hotel_log').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>