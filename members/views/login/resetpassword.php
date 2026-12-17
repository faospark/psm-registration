<?php
$password = array(
    'class' => 'form-control',
    'name' => 'password',
    'placeholder' => 'Password',
    'value' => set_value('password')
);
$pwerr = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '' );
$cpassword = array(
    'class' => 'form-control',
    'name' => 'confirm_password',
    'placeholder' => 'Confirm Password',
    'value' => set_value('confirm_password')
);
$cpwerr = form_error('cpassword', ' ', ' ');
(($cpwerr) ? $cpassword['id'] = 'inputError1' : '' );
?>
<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-6 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-12">
                        <div class="p-5 psm-class">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Reset Password</h1>
                            </div>
                            <?php echo form_open($this->uri->uri_string(), 'class=""'); ?>
                            <?php
                            $msg = $this->session->flashdata('members_error');
                            $err = $this->session->flashdata('err');
                            if (($msg)) : ?>
                                <div class="alert alert-danger alert-dismissible col-sm-12" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong class="col-md-offset-1"><?php echo $msg; ?></strong>.
                                </div>
                            <?php endif; ?>
                            <br />
                            <div class="form-group">
                                <label for="email" class="col-sm-1 control-label sr-only"> Email </label>
                                <div class="col-sm-10">
                                    <p class="mtop5 cbtm"> <i class="fas fa-envelope-o" aria-hidden="true"></i> <?php echo $username; ?></p>
                                </div>
                            </div>
                            <div class="form-group<?php echo (($pwerr) ? ' has-error' : '' ); ?>">
                                <label for="password" class="col-sm-12 control-label">New Password</label>
                                <div class="col-sm-12">
                                    <?php echo form_password($password); ?>
                                    <?php echo (trim(form_error('password', ' ', ' ')) != 'req-box') ? form_error('password', ' ', ' ') : ''; ?>
                                </div>
                            </div>
                            <div class="form-group<?php echo (($cpwerr) ? ' has-error' : '' ); ?>">
                                <label for="cpassword" class="col-sm-12 control-label">Confirm Password</label>
                                <div class="col-sm-12">
                                    <?php echo form_password($cpassword); ?>
                                    <?php echo (trim(form_error('confirm_password', ' ', ' ')) != 'req-box') ? form_error('confirm_password', ' ', ' ') : ''; ?>
                                </div>
                            </div>
                            <div class="form-group ">
                                <div class="col-sm-12 logbottom">
                                    <button type="submit" class="btn btn-primary btn-xs right">Reset Password</button>
                                </div>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>