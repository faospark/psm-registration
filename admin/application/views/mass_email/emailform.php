<?php
$type_options = array('' => 'All Membership Types');
if (!empty($membership_types) && is_array($membership_types)) :
    foreach ($membership_types as $mtype) :
        $type_options[$mtype->MSID] = $mtype->type;
    endforeach;
endif;

$status_options = array(
    'active'   => 'Active Members Only',
    'all'      => 'All Members',
    'inactive' => 'Inactive Members Only'
);
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
        </div>
        <div class="card shadow-sm border-left-primary mb-4">
            <div class="card-header py-2 d-flex align-items-center">
                <i class="fas fa-file-export text-primary mr-2"></i>
                <span class="font-weight-bold text-gray-800 small text-uppercase">Export Members to CSV</span>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Download member names, emails, and membership details as a CSV file for external mailing tools (e.g., Brevo, MailerLite, Mailchimp) or spreadsheets.</p>
                <?php echo form_open($this->uri->uri_string(), array('class' => 'form col-lg-7 px-0')); ?>
                <div class="form-group row mb-2">
                    <label for="msid" class="col-md-4 col-form-label col-form-label-sm font-weight-bold text-muted">Membership Type</label>
                    <div class="col-md-8">
                        <?php echo form_dropdown('msid', $type_options, '', 'id="msid" class="form-control form-control-sm"'); ?>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label for="status" class="col-md-4 col-form-label col-form-label-sm font-weight-bold text-muted">Account Status</label>
                    <div class="col-md-8">
                        <?php echo form_dropdown('status', $status_options, 'active', 'id="status" class="form-control form-control-sm"'); ?>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <div class="col-md-8 offset-md-4">
                        <button type="submit" name="export" value="1" class="btn btn-primary btn-sm">
                            <i class="fas fa-download fa-sm text-white-50 mr-1"></i> Download CSV
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>
