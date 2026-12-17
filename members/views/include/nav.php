<!-- Navigation -->
<?php
$s1 = $this->uri->segment(1);
$s2 = $this->uri->segment(2);
?>
<!-- Sidebar -->
<nav class="navbar-nav bg-gradient-53 sidebar sidebar-dark accordion " id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <span class="sr-only">Philsocmicro</span>
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-microscope fa-3x"></i>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <ul class="list-unstyled">
        <li class="nav-item"><?php echo anchor('dashboard', '<span class="d-inline-block min-nav"><i class="fas fa-tachometer-alt fa-fw "></i></span> <span>Dashboard</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item"><?php echo anchor('profile', '<span class="d-inline-block min-nav"><i class="fas fa-user-circle fa-fw "></i></span> <span>View Profile</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item"><?php echo anchor('payments', '<span class="d-inline-block min-nav"><i class="fas fa-credit-card fa-fw "></i></span> <span>Payments</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item"><?php echo anchor('events', '<span class="d-inline-block min-nav"><i class="fas fa-calendar fa-fw "></i></span> <span>Event Signup</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item" style="display: none;"><?php echo anchor('activities', '<span class="d-inline-block min-nav"><i class="fas fa-tasks fa-fw"></i></span> <span>Activity</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item"><?php echo anchor('abstracts', '<span class="d-inline-block min-nav"><i class="fas fa-file-alt fa-fw "></i></span> <span>Submit Abstracts</span>', ['class' => 'nav-link']); ?></li>
        
        <li class="nav-item" style="display: none;"><?php echo anchor('invitations', '<span class="d-inline-block min-nav"><i class="fas fa-envelope-open fa-fw "></i></span> <span>Files / Invitations</span>', ['class' => 'nav-link']); ?></li>
        <li class="nav-item"><?php echo anchor('feedback', '<span class="d-inline-block min-nav"><i class="fas fa-comment-alt fa-fw "></i></span> <span>Feedback</span>', ['class' => 'nav-link']); ?></li>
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
