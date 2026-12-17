<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        $settings_msg = $this->session->flashdata('settings_error');
        if (!empty($settings_msg)) :
            echo '<p class="text-success">' . $settings_msg . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <table class="table table-sm table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>Setting</th>
                                    <th class="text-center" style="width: 20%;">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Membership Settings</td>
                                    <td class="text-center actions">
                                        <?php echo anchor('settings/membership', 'View', 'class="btn btn-info btn-sm"'); ?>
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