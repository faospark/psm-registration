<?php
$email = array(
    'class' => 'form-control',
    'name' => 'email',
    'value' => set_value('email')
);
$eerr = form_error('email', ' ', ' ');
(($eerr) ? $email['id'] = 'inputError1' : '' );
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
                                <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Recover Account</h1>
                            </div>
                            <?php echo form_open($this->uri->uri_string(), 'class=""'); ?>
                            <?php
                            //oldclass form-horizontal
                            $msg = $this->session->flashdata('members_error');
                            $err = $this->session->flashdata('err');
                            if (($msg)||(trim(form_error('email', ' ', ' ')) === 'err')) : ?>
                                <div class="alert alert-danger alert-dismissible col-sm-12" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <?php if (form_error('email', ' ', ' ')): ?>
                                        <strong class="">Invalid Email Address!</strong>.
                                    <?php elseif ($msg) : ?>
                                        <strong class=""><?php echo $msg; ?></strong>.
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <br />
                            <div class="form-group<?php echo (($eerr) ? ' has-error' : '' ); ?>">
                                <label for="email" class="col-sm-12 control-label">Email Address</label>
                                <div class="col-sm-12">
                                    <?php echo form_input($email); ?>
                                </div>
                            </div>
                            <div class="form-group text-center">
                                <div class="col-sm-12 logbottom">
                                    <button type="submit" class="btn btn-primary btn-xs">Reset Password</button>
                                    <?php echo anchor('login', 'Back to Login', 'class="btn btn-default btn-xs"'); ?>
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
</div>