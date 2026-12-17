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
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
        </div>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <span class="h6">Export Members to CSV</span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Download member names, emails, and membership details as a CSV file for use with external mailing tools (e.g., Brevo, MailerLite, Mailchimp) or spreadsheets.</p>
                        <?php echo form_open($this->uri->uri_string(), array('class' => 'form col-lg-8')); ?>
                        <div class="form-group row">
                            <label for="msid" class="col-md-3 col-form-label">Membership Type</label>
                            <div class="col-md-9">
                                <?php echo form_dropdown('msid', $type_options, '', 'id="msid" class="form-control"'); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="status" class="col-md-3 col-form-label">Account Status</label>
                            <div class="col-md-9">
                                <?php echo form_dropdown('status', $status_options, 'active', 'id="status" class="form-control"'); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" name="export" value="1" class="btn btn-primary">
                                    <i class="fas fa-download fa-sm text-white-50 mr-1"></i> Download CSV
                                </button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
