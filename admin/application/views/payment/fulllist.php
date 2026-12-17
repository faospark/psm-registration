<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><?php echo isset($title) ? $title : 'Full List Payments'; ?></h1>
			<?php echo anchor('payments', 'Back to Payments', 'class="btn btn-info btn-sm text-white"'); ?>
		</div>
		<div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
			<i class="fas fa-exclamation-triangle mr-2"></i>
			<div><strong>Legacy Section:</strong> This Payments window is a legacy module and is kept for historical record purposes only.</div>
		</div>
		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<p class="text-success">' . $message . '</p>';
		endif;
		?>
		<div class="row">
			<div id="leftcards" class="col-lg-12 position-relative">
				<div class="card shadow mb-4">
					<div class="card-body">
						<div class="position-relative">
							<table id="myList" class="table table-sm table-striped table-bordered">
								<thead>
								<tr>
									<th class="text-center">TID</th>
									<th>Name</th>
									<th>Payment Details</th>
									<th>Notes</th>
									<th class="text-center">File</th>
									<th class="text-center">Status</th>
									<th class="text-center">Actions</th>
								</tr>
								</thead>
								<tbody>
								<?php if (is_array($payments)) : ?>
									<?php foreach ($payments as $payment) : ?>
										<tr>
											<td class="text-center"><?php echo $payment->TID; ?></td>
											<td>
												<?php echo $payment->title . ' ' . $payment->firstname . ' ' . $payment->lastname . '<br />' . $payment->gUID; ?><br>
												Payment Type: <?php echo $payment->txnature; ?>
											</td>
											<td style="font-size: 12px">
												Type: <?php echo $payment->type; ?><br>
												Payment Type: <?php echo $payment->payment_type; ?><br>
												Paid: <?php echo $payment->paid; ?><br>
												<?php echo date('M d, Y', strtotime($payment->pdate)) . '<br />' . date('h:i:s a', strtotime($payment->time)); ?>
											</td>
											<td><?php echo $payment->notes; ?></td>
											<td class="text-center">
												<?php if (!empty($payment->filename)) : ?>
													<i class="fa fa-circle text-success"></i>
												<?php else : ?>
													<i class="fa fa-circle text-danger"></i>
												<?php endif; ?>
											</td>
											<td class="text-center actions">
												<?php
												if ($payment->status) :
													echo anchor('payments/status/' . $payment->TID, 'Cleared', 'class="badge badge-success publish"');
												else :
													echo anchor('payments/status/' . $payment->TID, 'Uncleared', 'class="badge badge-warning unpublish"');
												endif;
												?>
											</td>
											<td class="text-center actions">
												<?php echo anchor('payments/details/' . $payment->TID, 'View', 'class="btn btn-info btn-sm mr-1 edit"'); ?>
												<?php $javascript = "
									javascript:lbdialog({
										content: 'Are you sure do you want to delete this User: " . $payment->title . ' ' . $payment->firstname . ' ' . $payment->lastname . '<br />Transaction ID: ' . $payment->TID . "?',
										cancelButton: {text: 'No'},
										OKButton: { text: 'Yes',
											callback: function() {
												location.href = '" . base_url() . "payments/delete/" . $payment->TID . "';
											}
										}
									})";
												?>
												<a href="<?php echo $javascript; ?>" class="btn btn-danger btn-sm delete" data-tip="Delete">Delete</a>
											</td>
										</tr>
									<?php endforeach; ?>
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

