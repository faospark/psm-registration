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
		<?php
		$message = $this->session->flashdata('message');
		if ( ! empty($message)) :
			echo '<p class="text-success">' . $message . '</p>';
		endif;
		?>
		<div class="row">
			<div id="leftcards" class="col-lg-12 position-relative">
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="position-relative">
						<?php
						$message = $this->session->flashdata('message');
						if (!empty($message)) :
							echo '<p class="alert alert-success alert-dismissible fade in">'.$message.'</p>';
						endif;
						?>
							<table id="myList" class="table table-striped table-bordered" >
								<thead>
								<tr>
									<th class="aligncenter">TID</th>
									<th class="aligncenter">File</th>
									<th class="aligncenter">Payment Details</th>
									<th class="text-center">Status</th>
									<th class="action">Actions</th>
								</tr>
								</thead>
								<tbody>
								<?php if (is_array($payments)) : ?>
									<?php foreach($payments as $payment) : ?>
										<tr>
											<td ><?php echo $payment->TID; ?></td>
											<td class="text-center">
												<?php if ( !empty($payment->filename)) : ?>
													<i class="fa fa-circle text-success"></i>
												<?php else : ?>
													<i class="fa fa-circle text-danger"></i>
												<?php endif; ?>
											</td>
											<td style="font-size: 12px">
												<?php echo $payment->title.' '.$payment->firstname .' '.$payment->lastname.'<br />'.$payment->gUID; ?><br>
												Payment Type: <?php echo $payment->txnature; ?><br >
												<hr>
												Type: <?php echo $payment->type; ?><br >
												Payment Type: <?php echo $payment->payment_type; ?><br >
												Paid : <?php echo $payment->paid; ?><br>
												<?php echo date('M d, Y', strtotime($payment->pdate)).'<br />'.date('h:i:s a', strtotime($payment->time)); ?>
												<small>
													<?php echo $payment->notes; ?>

												</small>
											</td>
											<td class="actions">
												<?php
												if ($payment->status) :
													echo anchor('payments/status/'.$payment->TID, 'Cleared', 'class="publish"');
												else :
													echo anchor('payments/status/'.$payment->TID, 'Uncleared', 'class="unpublish"');
												endif;
												?>
											</td>
											<td class="actions">
												<?php echo anchor('payments/details/'.$payment->TID, 'View', 'class="edit"'); ?>
												<?php $javascript = "
									javascript:lbdialog({
										content: 'Are you sure do you want to delete this User: " . $payment->title.' '.$payment->firstname .' '.$payment->lastname.'<br />Transaction ID: '. $payment->TID . "?',
										cancelButton: {text: 'No'},
										OKButton: { text: 'Yes',
											callback: function() {
												location.href = '" . base_url() . "payments/delete/" . $payment->TID . "';
											}
										}
									})";
												?>
												<a href="<?php echo $javascript; ?>" class="delete" data-tip="Delete" id='myLink'>Delete</a>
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
