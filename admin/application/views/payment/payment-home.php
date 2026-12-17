<div class="col-md-12 col-sm-12 col-xs-12" hidden>
    <div class="page-title">
        <div class="title_left">
            <h1><?php echo $title?></h1>
        </div>
    </div>
    <div class="row top_tiles">
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="alert alert-success alert-dismissible fade in">'.$message.'</p>';
        endif;
        ?>
        <div class="animated flipInY col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="tile-stats">
                <div class="icon"><i class="fa fa-credit-card"></i></div>
                <div class="count"><?php echo $paymentcount; ?></div>
                <h3>Payments</h3>
                <p>Number of Transactions</p>
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_content">
                    <div class="col-lg-1 col-sm-12 col-md-12"><span class="btn btn-default">filters</span> </div>
                    <div class="col-lg-11 col-sm-12 col-md-12">
                        <div class="pull-left">
                            <span class="btn btn-success "><a href="/admin/payments/recent200/" class="text-white">Recent 200</a></span>
                            <span class="btn btn-success "><a href="/admin/payments/recent500/" class="text-white">Recent 500</a></span>
                            <span class="btn btn-success "><a href="/admin/payments/recent800/" class="text-white">Recent 800</a></span>
                            <span class="btn btn-success "><a href="/admin/payments/fulllist/" class="text-white">Full List</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Payment Management tool </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p>Welcome to the simplified and improved dashboard view of the Payments manager of Philsocmicro. this particular change was made to addrees the performance concerns regarding to the previos payments window manager.
                    </p>
                    <p>Use the advance filters above to manage transactions effectively. as the larger the filter number the slower the application responds
                    </p>
                    Note that only transactions fron the registration domain will be proccessed here. for third party concerns such as dragonpay use the box next to this to login
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Dragon Pay Dashboard</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="form-group">
                        <img src="https://www.dragonpay.ph/wp-content/themes/wp365_theme/img/logo_dragonpay.png" alt="DragonPay">
                        <ul>
                            <li><a href="https://gw.dragonpay.ph/GenPay.aspx?merchantid=PSMGEN"> Transaction URL</a></li>
                            <li><a href="https://gw.dragonpay.ph/AdminWeb/LoginPage.aspx"> Admin URL </a></li>
                        </ul>
                    </div>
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
			<h1 class="h3 mb-0 text-gray-800"><?php echo $title?></h1>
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
			<div id="leftcards" class="col-lg-6 position-relative">
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="pull-left">
							<?php echo anchor('payments/recent-50', 'Recent 50','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-200', 'Recent 200','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-500', 'Recent 500','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-800', 'Recent 800','class=" btn btn-success text-white"'); ?>

						</div>
					</div>
				</div>
				<div id="download-payements" class="card shadow mb-4">
					<div class="card-header"><span class="h6">Payments </span></div>
					<div class="card-body">
						<div class="position-relative">
							<a href="#" class="float-right btn-circle btn-success btn-lg"><i class="fas fa-credit-card"></i></a>
							With the growing number of transactions processed by psm. There was a need for a change in handling received payments for end users and henceforth
							<p>Welcome to the simplified and improved dashboard view of the Payments manager of Philsocmicro. this particular change was made to addrees the performance concerns regarding to the previos payments window manager.
							</p>
							<p>Use the advance filters above to manage transactions effectively. as the larger the filter number the slower the application responds
							</p>
							Note that only transactions fron the registration domain will be proccessed here. for third party concerns such as dragonpay use the box next to this to login

						</div>
					</div>
				</div>

			</div>
			<div id="rightcards" class="col-lg-6 position-relative">
				<div id="download-payements" class="card shadow mb-4">
					<div class="card-header"><span class="h6">Dragonpay </span></div>
					<div class="card-body">
						<div class="position-relative">
							<img src="<?php echo external_url(); ?>images/dragonpay-logo-small.jpg" alt="DragonPay" class="float-right">
							Dragonpay is an alternative online payment option which provides greater security and convenience than traditional credit cards. ... We allow buyers and sellers to conduct e-commerce without the use of traditional credit cards or PayPal
							<ul class="list-unstyled">
								<li>Transaction URL<a href="https://gw.dragonpay.ph/GenPay.aspx?merchantid=PSMGEN" class=""> <i class="fas fa-link"></i></a></li>
								<li>Admin URL<a href="https://gw.dragonpay.ph/AdminWeb/LoginPage.aspx"> <i class="fas fa-link"></i> </a></li>
							</ul>
						</div>
					</div>
				</div>
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="pull-left">
							<?php echo anchor('payments/full-list', 'Full List','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-c1', 'Cluster 1','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-c2', 'Cluster 2','class=" btn btn-success text-white"'); ?>
							<?php echo anchor('payments/recent-con', 'Convention','class=" btn btn-success text-white"'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

