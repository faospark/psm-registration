<?php
$login = array(
    'class'       => 'form-control form-control-user',
    'name'        => 'login',
    'value'       => set_value('login'),
    'id'          => 'login',
    'placeholder' => 'Username',
    'required' => 'required'
);
$lerr  = form_error('login', ' ', ' ');
(($lerr) ? $login['id'] = 'inputError1' : '');
$password = array(
    'class'       => 'form-control form-control-user',
    'name'        => 'password',
    'value'       => set_value('password'),
    'id'          => 'password',
    'placeholder' => 'Password',
    'type' => 'password',
    'required' => 'required'
);
$pwerr    = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '');
?>
<!-- Outer Row -->
<div class="row justify-content-center">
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
                            <?php echo form_open($this->uri->uri_string(), 'class="user"'); ?>
                            <?php
                            $msg = $this->session->flashdata('members_error');
                            $err = $this->session->flashdata('err');
                            if (($msg)) : ?>
                                <div class="alert alert-<?php echo(($err) ? 'danger' : 'success'); ?> alert-dismissible  col-sm-12" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong class=""><?php echo $msg; ?></strong>.
                                </div>
                            <?php endif; ?>

                            <div class="form-group<?php echo(($lerr) ? ' has-error' : ''); ?>">
                                <label for="email" class="col-sm-12 control-label text-left sr-only">Username</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-secondary text-white log-icon" style="width: 2.8rem;"><i class="fa fa-user" aria-hidden="true"></i></div>
                                    </div>
                                    <?php echo form_input($login); ?>
                                </div>
                            </div>
                            <div class="form-group<?php echo(($pwerr) ? ' has-error' : ''); ?>">
                                <label for="password" class="col-sm-12 control-label text-left sr-only">Password</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-secondary text-white log-icon" style="width: 2.8rem;"><i class="fa fa-lock" aria-hidden="true"></i></div>
                                    </div>
                                    <?php echo form_password($password); ?>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-primary-53 btn-user btn-block">Login</button>
                            <hr>
                            <div class="form-group" >
                                <div class="text-center">
                                    <?php echo anchor('forgot-password', 'Recover Account/ Forgot Password?', 'class=""'); ?>
                                </div>

                                <div class="col-sm-12 text-center">
                                    <?php echo anchor('sign-up', 'Sign up for a new account', 'class=""'); ?>
                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>