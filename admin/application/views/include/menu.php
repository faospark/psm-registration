<?php 
    $s1 = $this->uri->segment(1);
?>
<div class="col-md-3 left_col menu_fixed" id="sidebar">
	<div class="left_col scroll-view">
		<div class="navbar nav_title" style="border: 0;">
			<a href="#" class="site_title"><i class="fa fa-flask"></i> <span>PhilSocMicro</span></a>
		</div>
		<div class="clearfix"></div>
		<!-- menu profile quick info -->
		<div class="profile clearfix">
			<div class="profile_pic">
				<img src="<?php echo external_url(); ?>images/admin/logo.png" class="img-circle profile_img" />
			</div>
			<div class="profile_info">
				<span>Welcome,</span>
				<h2>System Admin</h2>
			</div>
			<div class="clearfix"></div>
		</div>
		<br>
		<!-- /menu profile quick info -->
	<!-- sidebar menu -->
	<div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
		<div class="menu_section">
			<h3>General</h3>
			<ul class="nav side-menu">
				<li><?php echo anchor('dashboard', '<i class="fa fa-tachometer"></i> Dashboard', ($s1 == 'dashboard') ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('abstracts', '<i class="fa fa-list-alt"></i> Abstracts Manager', ($s1 == 'abstracts') ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('members', '<i class="fa fa-users"></i> Members Manager', (($s1 == 'members')||($s1 == 'member')) ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('payments', '<i class="fa fa-money"></i> Payments Manager', (($s1 == 'payments')||($s1 == 'payment')) ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('mass-email', '<i class="fa fa-circle text-danger"></i> Mass Email', ($s1 == 'mass-email') ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('schedules', '<i class="fa fa-calendar"></i> Schedules', (($s1 == 'schedules')||($s1 == 'schedule')) ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('settings', '<i class="fa fa-cogs"></i> Settings', (($s1 == 'settings')||($s1 == 'setting')) ? 'class="active"' : ''); ?></li>
				<li><?php echo anchor('users', '<i class="fa fa-user"></i> Admin Manager', ($s1 == 'users') ? 'class="active"' : ''); ?></li>
			</ul>
		</div>
		</div>
	</div>
</div>
