<!-- Main Content -->
<div id="content" class="stylebg overflow-hidden">
    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow position-relative">
        <!-- Sidebar Toggle (Topbar) -->
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i> <span class="sr-only">Main Menu</span>
        </button>
        <div class="h3 ml-lg-2 mb-0 font-weight-bold ">Philsocmicro Admin</div>
        <!-- Topbar Navbar -->
        <nav class="navbar-nav ml-auto">
            <!-- Nav Item - Alerts -->
            <!-- Nav Item - Messages -->
            <div class="topbar-divider d-none d-sm-block"></div>
            <!-- Nav Item - User Information -->
            <div class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="sr-only">usermenu</span>  <span class="mr-2 d-none d-lg-inline text-gray-600 small">Welcome Back <?php echo $this->authentication->get_username() ?>! </span><span class="btn-primary btn-circle btn-sm"><i class="fas fa-user-circle"></i></span>
                </a>
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                    <?php echo anchor('user/edit/'.$this->authentication->get_user_id(), '<i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> View Profile', ['class' => 'dropdown-item']); ?>
                    <?php echo anchor('logout', '<i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> <span>Logout</span>', ['class' => 'dropdown-item']); ?>

                </div>
            </div>
        </nav>
    </nav>
    <!-- End of Topbar -->