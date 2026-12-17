<?php
$form = array(
    'class'         => 'user',

);
$email = array(
    'class'         => 'form-control form-control-user',
    'name' => 'email',
    'value' => set_value('email'),
    'type' => 'email'
);
?>
<div class="row justify-content-center animated fadeIn">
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

                            <?php echo form_open($this->uri->uri_string(), $form); ?>
                            <?php
                            $login_msg = $this->session->flashdata('login_error');
                            $err = $this->session->flashdata('err');
                            if ((trim(form_error('email', ' ', ' ')) === 'err')):
                                echo '<div class="alert alert-danger">Invalid Email Address!</div>';
                            elseif ($login_msg) :
                                echo '<div class="alert alert-success ' .(($err)? 'has-danger' : 'success'). '">'.$login_msg.'</div>';
                            endif;
                            ?>
                            <div class="form-group">
                                <label for="email" class="col-sm-12 control-label text-left sr-only">Email</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-secondary text-white log-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                                    </div>
                                    <?php echo form_input($email); ?>
                                </div>
                            </div>
                            <input type="submit" name="submit" value="Reset Password" class="btn btn-info btn-block submit">
                            <hr>
                            <div class="form-group" >
                                <div class="text-center">
                                    <?php echo anchor('login', 'Back to Login', 'class="text-info"'); ?>
                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
