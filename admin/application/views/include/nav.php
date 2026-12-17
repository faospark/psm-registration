<?php 
    $s1 = $this->uri->segment(1);
?>

<!-- Sidebar -->
<nav class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <span class="sr-only">Philsocmicro</span>
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-flask fa-3x"></i>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <ul class="list-unstyled">
        <li class="nav-item"><?php echo anchor('dashboard', '<span class="d-inline-block min-nav"><i class="fas fa-tachometer-alt"></i></span>Dashboard', ($s1 === 'dashboard') ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('abstracts', '<span class="d-inline-block min-nav"><i class="fas fa-list-alt"></i></span>Abstracts Manager', ($s1 === 'abstracts') ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('members', '<span class="d-inline-block min-nav"><i class="fas fa-users"></i></span>Members Manager', (($s1 === 'members')||($s1 === 'member')) ?'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('payments', '<span class="d-inline-block min-nav"><i class="fas fa-money-bill"></i></span>Payments Manager', (($s1 === 'payments')||($s1 === 'payment')) ?'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('export-members', '<span class="d-inline-block min-nav"><i class="fas fa-file-csv"></i></span>Export Members', (($s1 === 'export-members')||($s1 === 'mass-email')) ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('schedules', '<span class="d-inline-block min-nav"><i class="fas fa-calendar"></i></span>Schedules', (($s1 === 'schedules')||($s1 === 'schedule')) ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('settings', '<span class="d-inline-block min-nav"><i class="fas fa-cogs"></i></span>Settings', (($s1 === 'settings')||($s1 === 'setting')) ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li class="nav-item"><?php echo anchor('users', '<span class="d-inline-block min-nav"><i class="fas fa-user"></i></span>Admin Manager', (($s1 === 'users')||($s1 === 'user')) ? 'class="nav-link font-weight-bold"' :  'class="nav-link"'); ?></li>
        <li role="separator" class="divider">
            <hr>
        </li>
        <li class="nav-item"><?php echo anchor('logout', '<span class="d-inline-block min-nav"><i class="fas fa-sign-out-alt fa-fw "></i></span> <span>Logout</span>', ['class' => 'nav-link']); ?></li>
    </ul>
    <!-- Nav Item - Dashboard -->


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0 text-white" id="sidebarToggle"><i id="tagnav" class="fas text-white fa-chevron-circle-left"></i> <span class="sr-only">Collapse Menu</span></button>
    </div>

</nav>
<!-- End of Sidebar -->