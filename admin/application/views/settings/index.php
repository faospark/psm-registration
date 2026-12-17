<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $message . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        $settings_msg = $this->session->flashdata('settings_error');
        if (!empty($settings_msg)) :
            echo '<div class="alert alert-info alert-dismissible fade show py-2" role="alert">' . $settings_msg . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header py-2 d-flex align-items-center">
                <i class="fas fa-cogs text-primary mr-2"></i>
                <span class="font-weight-bold text-gray-800 small text-uppercase">System Settings</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="pl-3">Setting</th>
                                <th class="text-center" style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="align-middle pl-3 font-weight-bold text-gray-800">Membership Settings</td>
                                <td class="text-center align-middle actions">
                                    <?php echo anchor('settings/membership', '<i class="fas fa-sliders-h fa-sm mr-1"></i> Manage', 'class="btn btn-info btn-sm"'); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
