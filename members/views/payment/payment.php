<?php
$form = array(
    'class'         => 'row'
);

$membershiptype = array(
    'class'         => 'form-control',
    'name'          => 'membership',
    'value'         => set_value('membership', $membership->type),
    'id'            => 'membership',
    'READONLY'      => 'READONLY'
);

$amount = array(
    'class'         => 'form-control',
    'name'          => 'amount',
    'value'         => set_value('amount', $membership->amount),
    'id'            => 'amount',
    'type'           => 'number',
    'READONLY'      => 'READONLY'
);

//payment_type
$payment_type = array(
    '' => '- - Select - -',
    'DragonPay' => 'DragonPay',
//    'Check' => 'Check',
//    'Aurumpay Bayad Center' => 'Aurumpay Bayad Center',
    'Bank Deposit' => 'Bank Deposit (PSM BPI Account)'
);
$pterr = form_error('payment_type', ' ', ' ');

$txnature = array(
	'' => '- - Select - -',
	'Cluster 1' => 'Cluster 1',
	'Cluster 2' => 'Cluster 2',
	'PSM Convention' => 'National Convention',
	'Additional Payments' => 'Membership or Annual Due',
//    'Check' => 'Check',
//    'Aurumpay Bayad Center' => 'Aurumpay Bayad Center',
	'Accompanying Person' => 'Accompanying Person (for Convention)'
);
$txerr = form_error('txnature', ' ', ' ');

$startdate = array(
    'class'         => 'form-control',
    'name'          => 'date',
    'value'         => set_value('date'),
    'type'         => 'date',

    'id'            => 'date',
    'READONLY'      => 'READONLY'
);
$sderr = form_error('date', ' ', ' ');

$paid = array(
    'class'         => 'form-control',
    'name'          => 'paid',
    'value'         => set_value('paid'),
    'type'          => 'number',
    'id'            => 'paid'
);
$perr = form_error('paid', ' ', ' ');

$branch = array(
    'class'         => 'form-control',
    'name'          => 'branch',
    'value'         => set_value('branch'),
    'id'            => 'branch'
);
$bcerr = form_error('branch', ' ', ' ');

$notes = array(
    'class'         => 'form-control',
    'name'          => 'notes',
    'value'         => set_value('notes'),
    'id'            => 'notes',
    'rows'          => 5
);
$nerr = form_error('notes', ' ', ' ');

$attach = array(
    'class'         => 'custom-file-input',
    'name'          => 'attach'
);
?>

<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-credit-card mr-3"></i>Payment Method B ( PSM Site Tracking )</h1>
        </div>
        
        <?php
        $payment_msg = $this->session->flashdata('message');
        if (!empty($payment_msg)) :
            echo '<p class="alert alert-info">'.$payment_msg.'</p>';
        endif;
        ?>
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments.html" class="nav-link ">Information</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/history.html" class="nav-link">History</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/dragonpay.html" class="nav-link">Method A</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/make.html" class="nav-link active">Method B</a></li>
        </ul>
        
            <?php echo form_open_multipart('payments/make', $form); ?>
            <div class="col-12 mb-4"> <div class="alert-danger p-3 small"> This is now a Legacy Module and will be retired soon </div></div>
            <div id="leftcards" class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-gradient-info text-white">Information</div>
                    <div class="card-body overflow-hidden w-100">
                        <div class="form-group">
                            <h5><u><?php echo $member->gUID .' : '. $member->title.' '.$member->firstname.' '.$member->lastname; ?></u></h5>
                        </div>
                        <div class="form-group sr-only">
                            <label for="">Membership</label>
                            <?php echo form_input($membershiptype); ?>
                        </div>
                        <div class="form-group sr-only">
                            <label for="">Amount to be paid</label>
                            <?php echo form_input($amount); ?>
                        </div>
                        <div class="row">
                            <div class="form-group<?php echo(($pterr) ? ' has-danger' : ''); ?> col-lg-6">
                                <label for="paymenttype" class="control-label">Payment Type </label>
                                <?php echo form_dropdown('payment_type', $payment_type, set_value('payment_type'), 'class="form-control"'); ?>
                            </div>
                            <div class="form-group<?php echo(($txerr) ? ' has-danger' : ''); ?> col-lg-6">
                                <label for="paymenttype" class="control-label">Payment For </label>
                                <?php echo form_dropdown('txnature', $txnature, set_value('txnature'), 'class="form-control"'); ?>
                            </div>
                        </div>
                        <div class="form-group<?php echo (($sderr) ? ' has-danger' : '' ); ?>">
                            <label for="datepaid" class="control-label">Date Paid  </label>
                            <?php echo form_input($startdate); ?>
                        </div>
                        <div class="row">
                            <div class="form-group<?php echo(($perr) ? ' has-danger' : ''); ?> col-lg-6">
                                <label for="amountpaid" class="control-label">Amount Paid </label>
                                <?php echo form_input($paid); ?>
                            </div>
                            <div class="form-group<?php echo(($bcerr) ? ' has-danger' : ''); ?> col-lg-6">
                                <label for="branchcode" class="control-label">Branch Code / Ref # </label>
                                <?php echo form_input($branch); ?>
                            </div>
                        </div>
                            <div>Upload</div>
                        <div class="custom-file mb-4">
                            <label for="attach" class="custom-file-label">Attach File...</label>
                            <?php
                            if ($this->authentication->get_error_message() == 'Invalid file'):
                                echo 'Invalid file';
                            endif;
                            echo form_upload($attach);
                            ?>
                            <small class="mb-4">a good size Phone Camera shot would do. </small>
                        </div>
                        <div class="mt-3 form-group<?php echo (($nerr) ? ' has-danger' : '' ); ?>">
                            <label for="notes" class="control-label">Payment Notes  <span class="req">*</span></label>
                            <?php echo form_textarea($notes); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div id="aside-1" class="col-lg-4">
                <div id="Payonline" class="card shadow mb-4">
                    <div class="bg-gradient-info card-body small">
                        <div class="pt-3 pb-3 col-12 alert-info">
                            <button type="submit" class="btn btn-success btn-lg" style="margin-left: .5rem" disabled><i class="fa fa-money-bill-wave fa-lg"></i> Send Payment</button>
                        </div>
                    </div>
                </div>
                <div id="Paymentguide" class="card shadow mb-4">
                    <div class="bg-white border-left-info card-body pl-3 pr-3 small">
                        <h5>Guide</h5>
                        <img src="<?php echo external_url().'images/BPI Guide.gif'; ?>" class="img-fluid"/>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>
    </div>

</div>