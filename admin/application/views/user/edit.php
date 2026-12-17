<?php
$form = array(
    'class' => 'form col-lg-8',
);

$firstname = array(
    'class' => 'form-control ' . form_error('firstname', ' ', ' '),
    'name'  => 'firstname',
    'value' => set_value('firstname', $user->firstname),
    'id'    => 'firstname',
);

$lastname = array(
    'class' => 'form-control ' . form_error('lastname', ' ', ' '),
    'name'  => 'lastname',
    'value' => set_value('lastname', $user->lastname),
    'id'    => 'lastname',
);

$email = array(
    'class' => 'form-control ' . form_error('email', ' ', ' '),
    'name'  => 'email',
    'value' => set_value('email', $user->email),
    'id'    => 'email',
);

$address = array(
    'class' => 'form-control ' . form_error('address', ' ', ' '),
    'name'  => 'address',
    'value' => set_value('address', $user->address),
    'id'    => 'address',
    'rows'  => '3',
);

$contact = array(
    'class' => 'form-control ' . form_error('contact', ' ', ' '),
    'name'  => 'contact',
    'value' => set_value('contact', $user->contact),
    'id'    => 'contact',
);

$image = array(
    'class' => 'form-control-file ' . form_error('image', ' ', ' '),
    'name'  => 'image',
    'id'    => 'image',
);

$active = array(
    'name'    => 'active',
    'value'   => '1',
    'checked' => (($user->activated) ? TRUE : FALSE),
);

$username = array(
    'class' => 'form-control ' . form_error('username', ' ', ' '),
    'name'  => 'username',
    'value' => set_value('username', $user->username),
    'id'    => 'username',
);

$password = array(
    'class' => 'form-control ' . form_error('password', ' ', ' '),
    'name'  => 'password',
    'value' => set_value('password'),
    'id'    => 'password',
);

$cpassword = array(
    'class' => 'form-control ' . form_error('cpassword', ' ', ' '),
    'name'  => 'cpassword',
    'value' => set_value('cpassword'),
    'id'    => 'cpassword',
);

$submit = array(
    'class' => 'btn btn-primary',
    'name'  => 'submit',
    'value' => 'Update',
);
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('users', 'Back to user list', 'class="btn btn-secondary btn-sm"'); ?>
        </div>
        <?php
        $users_msg = $this->session->flashdata('users_error');
        if (!empty($users_msg)) :
            echo '<p class="text-danger">' . $users_msg . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
                            <?php echo form_hidden('cusername', $user->username); ?>
                            <?php echo form_hidden('cemail', $user->email); ?>
                            <div class="form-group row">
                                <label for="firstname" class="col-md-3 col-form-label">Firstname <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($firstname); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lastname" class="col-md-3 col-form-label">Lastname <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($lastname); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-md-3 col-form-label">Email Address <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($email); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="address" class="col-md-3 col-form-label">Address</label>
                                <div class="col-md-9">
                                    <?php echo form_textarea($address); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="contact" class="col-md-3 col-form-label">Contact Number</label>
                                <div class="col-md-9">
                                    <?php echo form_input($contact); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="image" class="col-md-3 col-form-label">Image</label>
                                <div class="col-md-9">
                                    <div class="mb-2">
                                        <?php if ($user->image) : ?>
                                            <img src="<?php echo external_url(); ?>uploads/user/<?php echo $user->image; ?>" class="img-thumbnail thumb" width="70" />
                                        <?php else : ?>
                                            <img src="<?php echo external_url(); ?>uploads/user/default.png" class="img-thumbnail thumb" width="70" />
                                        <?php endif; ?>
                                    </div>
                                    <?php echo form_upload($image); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Active</label>
                                <div class="col-md-9 d-flex align-items-center">
                                    <?php echo form_checkbox($active); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="username" class="col-md-3 col-form-label">Username <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($username); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-md-3 col-form-label">Password</label>
                                <div class="col-md-9">
                                    <?php echo form_password($password); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cpassword" class="col-md-3 col-form-label">Confirm Password</label>
                                <div class="col-md-9">
                                    <?php echo form_password($cpassword); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-9 offset-md-3">
                                    <?php echo form_submit($submit); ?>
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
