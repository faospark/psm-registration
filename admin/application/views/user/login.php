<?php
$form = array(
    'class'         => 'user',

);
$login = array(
	'class'         => 'form-control form-control-user',
	'name'          => 'login',
	'value'         => set_value('login'),
	'id'            => 'login',
	'placeholder'	=> 'Username',
    'required'	=> 'required'
);
$password = array(
	'class'         => 'form-control form-control-user',
	'name'          => 'password',
	'value'         => set_value('password'),
	'id'            => 'password',
    'placeholder'	=> 'Password',
    'required'	=> 'required'
);
$submit = array(
  	'class'			=> 'btn btn-info btn-user btn-block',
    'name'          => 'submit',
    'value'         => 'Login',

);
?>
<!-- Outer Row -->
<div class="row justify-content-center animated fadeIn">
    <div class="col-xl-6 col-lg-6 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-12">
                        <div class="p-5 psm-class">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Philsocmicro</h1>
                            </div>
                            <?php
                            $login_msg = $this->session->flashdata('login_error');
                            $err = $this->session->flashdata('err');
                            if ((trim(form_error('login ', ' ', ' ')) === 'err')):
                                echo '<div class="alert alert-danger alert-dismissible">Invalid username!</div>';
                            elseif ((trim(form_error('password', ' ', ' ')) === 'err')):
                                echo '<div class="alert alert-danger alert-dismissible">Invalid password!</div>';
                            elseif ($login_msg) :
                                echo '<div class="msg ' . (($err) ? 'text-danger' : 'text-success') . '">' . $login_msg . '</p>';
                            endif;
                            ?>
                            <?php echo form_open($this->uri->uri_string(), $form); ?>

                            <div class="form-group">
                                <label for="email" class="col-sm-12 control-label text-left sr-only">Username</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-secondary text-white log-icon"><i class="fa fa-user" aria-hidden="true"></i></div>
                                    </div>
                                    <?php echo form_input($login); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="password" class="col-sm-12 control-label text-left sr-only">Password</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-secondary text-white log-icon"><i class="fa fa-lock" aria-hidden="true"></i></div>
                                    </div>
                                    <?php echo form_password($password); ?>
                                </div>
                            </div>
                            <?php echo form_submit($submit); ?>
                            <hr>
                            <div class="form-group" >
                                <div class="text-center">
                                    <?php echo anchor('forgot-password', 'Recover Account/ Forgot Password?', 'class="text-info"'); ?>
                                </div>

                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
