<?php
    $form = array(
        'class' => 'form form-horizontal form-label-left'
    );
    $date1 = array(
        'class'       => 'form-control form-control-sm ' . form_error('date1', ' ', ' '),
        'name'        => 'date1',
        'value'       => set_value('date1'),
        'id'          => 'date1',
        'readonly'    => 'true',
        'placeholder' => 'Choose Date'
    );
    $date2 = array(
        'class'       => 'form-control form-control-sm ' . form_error('date2', ' ', ' '),
        'name'        => 'date2',
        'value'       => set_value('date2'),
        'id'          => 'date2',
        'readonly'    => 'true',
        'placeholder' => 'Choose Date'
    );
    $submit = array(
        'class' => 'btn btn-primary btn-sm',
        'name'  => 'submit',
        'value' => 'Download CSV'
    );
?>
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
        ?>

        <!-- Summary KPI Row -->
        <div class="row mb-3">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-left-info shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Registered Members</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo number_format((int) $memberscount); ?></div>
                                <div class="small text-muted">Total sign-ups</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-left-success shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Abstracts</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo number_format((int) $abstractcount); ?></div>
                                <div class="small text-muted">Submitted abstracts (legacy)</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-copy fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-left-warning shadow-sm h-100 py-2">
                    <div class="card-body py-2">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Payments</div>
                                <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo number_format((int) $paymentcount); ?></div>
                                <div class="small text-muted">Recorded transactions (legacy)</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Cards Row -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 d-flex align-items-center">
                        <i class="fas fa-home text-primary mr-2"></i>
                        <span class="font-weight-bold text-gray-800 small text-uppercase">Welcome</span>
                    </div>
                    <div class="card-body">
                        <img class="img-fluid lozad float-right ml-3 mb-2" style="max-width: 96px;" src="/assets/img/android-chrome-192x192.png" alt="PSM logo" data-loaded="true">
                        <p class="mb-2 text-gray-700">Welcome to the PSM Administration Panel. Manage members, schedules, exports, and historical records from the sidebar.</p>
                        <a class="btn btn-primary btn-sm" href="https://www.psm.org.ph/psm-events" target="_blank" rel="noopener">
                            <i class="fas fa-external-link-alt fa-sm mr-1"></i> PSM Events
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 d-flex align-items-center">
                        <i class="fas fa-file-csv text-success mr-2"></i>
                        <span class="font-weight-bold text-gray-800 small text-uppercase">Download Payment Summary (CSV)</span>
                    </div>
                    <div class="card-body">
                        <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
                        <div class="form-group row mb-2">
                            <label for="date1" class="col-md-3 col-form-label col-form-label-sm font-weight-bold text-muted">Date From</label>
                            <div class="col-md-7">
                                <?php echo form_input($date1); ?>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label for="date2" class="col-md-3 col-form-label col-form-label-sm font-weight-bold text-muted">Date To</label>
                            <div class="col-md-7">
                                <?php echo form_input($date2); ?>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <div class="col-md-7 offset-md-3">
                                <?php echo form_submit($submit); ?>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 d-flex align-items-center">
                        <i class="fas fa-bolt text-info mr-2"></i>
                        <span class="font-weight-bold text-gray-800 small text-uppercase">Quick Links</span>
                    </div>
                    <div class="card-body py-3">
                        <div class="d-flex flex-wrap justify-content-around text-center">
                            <a class="text-info p-2" data-toggle="tooltip" data-placement="top" title="Mail" href="https://mails.psm.org.ph" target="_blank" rel="noopener">
                                <i class="fas fa-envelope fa-2x d-block mb-1"></i><small class="text-muted">Mail</small>
                            </a>
                            <a class="text-info p-2" data-toggle="tooltip" data-placement="top" title="Google Drive" href="https://gdrive.psm.org.ph" target="_blank" rel="noopener">
                                <i class="fab fa-google-drive fa-2x d-block mb-1"></i><small class="text-muted">Drive</small>
                            </a>
                            <a class="text-info p-2" data-toggle="tooltip" data-placement="top" title="Cloudflare" href="https://dash.cloudflare.com/login" target="_blank" rel="noopener">
                                <i class="fas fa-cloud fa-2x d-block mb-1"></i><small class="text-muted">Cloudflare</small>
                            </a>
                            <a class="text-info p-2" data-toggle="tooltip" data-placement="top" title="Calendar" href="https://calendar.psm.org.ph" target="_blank" rel="noopener">
                                <i class="fas fa-calendar fa-2x d-block mb-1"></i><small class="text-muted">Calendar</small>
                            </a>
                            <a class="text-info p-2" data-toggle="tooltip" data-placement="top" title="Google Admin" href="https://admin.google.com" target="_blank" rel="noopener">
                                <i class="fab fa-google fa-2x d-block mb-1"></i><small class="text-muted">Workspace</small>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-header py-2 d-flex align-items-center">
                        <i class="fas fa-credit-card text-warning mr-2"></i>
                        <span class="font-weight-bold text-gray-800 small text-uppercase">Dragonpay</span>
                    </div>
                    <div class="card-body">
                        <img src="<?php echo external_url(); ?>images/dragonpay-logo-small.jpg" alt="DragonPay" class="float-right ml-3 mb-2">
                        <p class="small text-muted mb-2">External Dragonpay payment gateway links for checking third-party transactions:</p>
                        <div class="d-flex flex-wrap">
                            <a href="https://gw.dragonpay.ph/GenPay.aspx?merchantid=PSMGEN" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm mr-2 mb-1">
                                <i class="fas fa-link fa-sm mr-1"></i> Transaction URL
                            </a>
                            <a href="https://gw.dragonpay.ph/AdminWeb/LoginPage.aspx" target="_blank" rel="noopener" class="btn btn-outline-info btn-sm mb-1">
                                <i class="fas fa-lock fa-sm mr-1"></i> Admin URL
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
