<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-3">
			<h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
		</div>
		<div class="alert alert-warning d-flex align-items-center py-2 mb-3" role="alert">
			<i class="fas fa-exclamation-triangle mr-2"></i>
			<div><strong>Legacy Section:</strong> This Payments window is a legacy module and is kept for historical record purposes only.</div>
		</div>
		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $message . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
		endif;
		?>

		<!-- Quick Filter Bar -->
		<div class="card shadow-sm border-left-success mb-3">
			<div class="card-body py-3">
				<div class="row align-items-center">
					<div class="col-lg-6 mb-2 mb-lg-0 d-flex flex-wrap align-items-center">
						<span class="small font-weight-bold text-muted text-uppercase mr-2">Recent:</span>
						<div class="btn-group btn-group-sm" role="group">
							<?php echo anchor('payments/recent-50', '50', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('payments/recent-200', '200', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('payments/recent-500', '500', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('payments/recent-800', '800', 'class="btn btn-outline-success font-weight-bold"'); ?>
						</div>
					</div>
					<div class="col-lg-6 d-flex flex-wrap align-items-center justify-content-lg-end">
						<span class="small font-weight-bold text-muted text-uppercase mr-2">By Group:</span>
						<div class="btn-group btn-group-sm" role="group">
							<?php echo anchor('payments/recent-c1', 'Cluster 1', 'class="btn btn-outline-info font-weight-bold"'); ?>
							<?php echo anchor('payments/recent-c2', 'Cluster 2', 'class="btn btn-outline-info font-weight-bold"'); ?>
							<?php echo anchor('payments/recent-con', 'Convention', 'class="btn btn-outline-info font-weight-bold"'); ?>
							<?php echo anchor('payments/full-list', 'Full List', 'class="btn btn-outline-secondary font-weight-bold"'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Info & Dragonpay Row -->
		<div class="row">
			<div class="col-lg-6 mb-3">
				<div class="card shadow-sm h-100">
					<div class="card-header py-2 d-flex align-items-center">
						<i class="fas fa-credit-card text-success mr-2"></i>
						<span class="font-weight-bold text-gray-800 small text-uppercase">Payment Records</span>
					</div>
					<div class="card-body">
						<p class="small text-muted mb-2">Use the filters above to browse historical payment records. Smaller ranges (Recent 50 / 200) load fastest.</p>
						<p class="small text-muted mb-0">Only transactions recorded on the registration portal appear here. For third-party Dragonpay transactions, use the Dragonpay links alongside.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6 mb-3">
				<div class="card shadow-sm h-100">
					<div class="card-header py-2 d-flex align-items-center">
						<i class="fas fa-external-link-alt text-warning mr-2"></i>
						<span class="font-weight-bold text-gray-800 small text-uppercase">Dragonpay</span>
					</div>
					<div class="card-body">
						<img src="<?php echo external_url(); ?>images/dragonpay-logo-small.jpg" alt="DragonPay" class="float-right ml-3 mb-2">
						<p class="small text-muted mb-2">External Dragonpay gateway links for verifying online payments:</p>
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
