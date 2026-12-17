<?php
$form = array(
    'class'         => 'form form-horizontal form-label-left'
);

$paid = array(
    'class'         => 't30 form-control col-md-7 col-xs-12'. form_error('paid', ' ', ' '),
    'name'          => 'paid',
    'value'         => set_value('paid', $payment->paid),
    'id'            => 'paid'
);

$status = array(
    '' => '- - Select - -',
    '0' => 'Uncleared',
    '1' => 'Cleared'
);

$receipt = array(
    'class'         => 't30 form-control col-md-7 col-xs-1'. form_error('receipt', ' ', ' '),
    'name'          => 'receipt',
    'value'         => set_value('receipt', $payment->receipt),
    'id'            => 'receipt'
);

$submit = array(
  	'class' =>	'btn btn-primary',
    'name'          => 'submit',
    'value'         => 'Confirm'
);
?>
<div class="col-md-12 col-sm-12 col-xs-12" hidden>
<div class="page-title">
	<div class="title_left">
		<h1>Transaction Details</h1>
	</div>
	<div class="to-do pull-right">
		<span class="btn bg-primary"><?php echo anchor('payments', 'Cancel','class="text-white"'); ?></span>
	</div>
</div>
<div class="clearfix" hidden></div>
<div class="row">
	<div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
			<div class="x_content">
                <?php
                $payment_msg = $this->session->flashdata('message');
                if (!empty($payment_msg)) :
                    echo '<p class="msg error">'.$payment_msg.'</p>';
                endif;
                ?>
				<table class="table table-hover">
					<colgroup>
						<col class="t20" />
						<col class="t80" />
					</colgroup>
					<tbody>
					<tr>
						<th class="text-right">Transaction ID</th>
						<td><?php echo $payment->gTID; ?></td>
					</tr>
					<tr>
						<th class="text-right">Name</th>
						<td><?php echo $payment->title.' '.$payment->firstname .' '.$payment->lastname .'<br />'. $payment->gUID; ?></td>
					</tr>
					<tr>
						<th class="text-right">Affiliation</th>
						<td><?php echo $payment->affiliation; ?></td>
					</tr>
					<tr>
						<th class="text-right">Affiliation Address</th>
						<td><?php echo $payment->aff_address; ?></td>
					</tr>
					<tr>
						<th class="text-right">Membership Type</th>
						<td><?php echo $payment->type; ?></td>
					</tr>
					<tr>
						<th class="text-right">Amount to be paid</th>
						<td><?php echo $payment->amount; ?></td>
					</tr>
					<tr>
						<th class="text-right">Payment Type</th>
						<td><?php echo $payment->payment_type; ?></td>
					</tr>
					<tr>
						<th class="text-right">Date Paid</th>
						<td><?php echo date('M d, Y', strtotime($payment->pdate)). ' - ' . date('h:i:s a', strtotime($payment->time)); ?></td>
					</tr>
					<tr>
						<th class="text-right">Branch Code</th>
						<td><?php echo $payment->branch; ?></td>
					</tr>
					<tr>
						<th class="text-right">Payment Notes</th>
						<td><?php echo $payment->notes; ?></td>
					</tr>
					<tr>
						<th class="text-right">Attachment</th>
						<td>
                            <?php if ($payment->filename) : ?>
								<?php echo anchor(external_url().'uploads/payments/'.$payment->filename, 'View Attached File', 'target="_blank"'); ?>
                            <?php else : ?>
								none
                            <?php endif; ?>
						</td>
					</tr>
					</tbody>
				</table>
                <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
				<div class="form-group">
					<label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Amount Paid <span class="req">*</span></label>
                    <div class="col-md-9 col-sm-9 col-xs-12">
					<?php echo form_input($paid); ?>
					</div>
				</div>
				<div class="form-group">
					<label for="status" class="control-label col-md-3 col-sm-3 col-xs-12">Status <span class="req">*</span></label>
					<div class="col-md-9 col-sm-9 col-xs-12">
					<?php echo form_dropdown('status', $status, set_value('status', $payment->status), 'class="t30 form-control col-md-7 col-xs-12"'); ?>
					</div>
				</div>
				<div class="form-group">
					<label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Receipt</label>
					<div class="col-md-9 col-sm-9 col-xs-12"> <?php echo form_input($receipt); ?>
					</div>
				</div>
				<div class="clearfix"></div>
				<div class="form-group">
					<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3"><?php echo form_submit($submit); ?></div>
				</div>
                <?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>
</div>
<div class="clearfix"></div>

<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php
	$this->load->view('include/top-bar');
	?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><?php echo  $title ?></h1> <span><?php echo anchor('payments', 'Back to Payments list', 'class ="text-white btn btn-info"'); ?></span>
		</div>
		<div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
			<i class="fas fa-exclamation-triangle mr-2"></i>
			<div><strong>Legacy Section:</strong> This Payments window is a legacy module and is kept for historical record purposes only.</div>
		</div>
		<div class="row">
			<div id="leftcards" class="col-lg-12 position-relative">
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="x_content">
							<?php
							$message = $this->session->flashdata('message');
							if ( ! empty($message)) :
								echo '<p class="text-success">' . $message . '</p>';
							endif;
							?>
							<table class="table table-hover">
								<colgroup>
									<col class="t20" />
									<col class="t80" />
								</colgroup>
								<tbody>
								<tr>
									<th class="text-right">Transaction ID</th>
									<td><?php echo $payment->gTID; ?></td>
								</tr>
								<tr>
									<th class="text-right">Name</th>
									<td><?php echo $payment->title.' '.$payment->firstname .' '.$payment->lastname .'<br />'. $payment->gUID; ?></td>
								</tr>
								<tr>
									<th class="text-right">Affiliation</th>
									<td><?php echo $payment->affiliation; ?></td>
								</tr>
								<tr>
									<th class="text-right">Affiliation Address</th>
									<td><?php echo $payment->aff_address; ?></td>
								</tr>
								<tr>
									<th class="text-right">Membership Type</th>
									<td><?php echo $payment->type; ?></td>
								</tr>
								<tr>
									<th class="text-right">Amount to be paid</th>
									<td><?php echo $payment->amount; ?></td>
								</tr>
								<tr>
									<th class="text-right">Payment Type</th>
									<td><?php echo $payment->payment_type; ?></td>
								</tr>
								<tr>
									<th class="text-right">Date Paid</th>
									<td><?php echo date('M d, Y', strtotime($payment->pdate)). ' - ' . date('h:i:s a', strtotime($payment->time)); ?></td>
								</tr>
								<tr>
									<th class="text-right">Branch Code</th>
									<td><?php echo $payment->branch; ?></td>
								</tr>
								<tr>
									<th class="text-right">Payment Notes</th>
									<td><?php echo $payment->notes; ?></td>
								</tr>
								<tr>
									<th class="text-right">Attachment</th>
									<td>
										<?php if ($payment->filename) : ?>
											<?php echo anchor(external_url().'uploads/payments/'.$payment->filename, 'View Attached File', 'target="_blank"'); ?>
										<?php else : ?>
											none
										<?php endif; ?>
									</td>
								</tr>
								</tbody>
							</table>
							<?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
							<div class="form-group">
								<label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Amount Paid <span class="req">*</span></label>
								<div class="col-md-9 col-sm-9 col-xs-12">
									<?php echo form_input($paid); ?>
								</div>
							</div>
							<div class="form-group">
								<label for="status" class="control-label col-md-3 col-sm-3 col-xs-12">Status <span class="req">*</span></label>
								<div class="col-md-9 col-sm-9 col-xs-12">
									<?php echo form_dropdown('status', $status, set_value('status', $payment->status), 'class="t30 form-control col-md-7 col-xs-12"'); ?>
								</div>
							</div>
							<div class="form-group">
								<label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Receipt</label>
								<div class="col-md-9 col-sm-9 col-xs-12"> <?php echo form_input($receipt); ?>
								</div>
							</div>
							<div class="clearfix"></div>
							<div class="form-group">
								<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3"><?php echo form_submit($submit); ?></div>
							</div>
							<?php echo form_close(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
