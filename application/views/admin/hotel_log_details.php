<?php include('admin_head_css.php'); ?>
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-content-wrapper">
            <div class="page-bar">
                <div class="row page-titles">
                    <div class="col-lg-6 col-sm-6 col-6 align-self-center">
                        <h4 class="text-themecolor">Hotel Log Details - <?= htmlspecialchars($quote_label) ?></h4>
                    </div>
                    <div class="col-lg-6 col-sm-6 col-6 align-self-center text-end">
                        <a href="<?= base_url('hotel-log-view?enquiry_id=' . base64_encode($enquiry_id ?? '')); ?>" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="page-content">
                <?= $this->session->flashdata('message'); unset($_SESSION['message']); ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-box">
                            <div class="card-body">
                                <div class="table-scrollable">
                                    <?php if (!empty($logs)): ?>
                                        <table id="hotel_log_table" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Hotel Name</th>
                                                    <th>IP Address</th>
                                                    <th>Click Count</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; foreach ($logs as $log): ?>
                                                    <tr>
                                                        <td><?= $i++ ?></td>
                                                        <td><?= htmlspecialchars($log->hotel_name ?: 'N/A') ?></td>
                                                        <td><?= htmlspecialchars($log->ip) ?></td>
                                                        <td><span class="badge bg-primary"><?= $log->count ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php else: ?>
                                        <div class="alert alert-warning">No hotel logs found for this quotation.</div>
                                    <?php endif; ?>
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
        $('#hotel_log_table').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>