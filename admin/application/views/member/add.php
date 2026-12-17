<?php
$form = array(
    'class'         => 'form col-lg-8',
);

$membertype = array('' => '- - Select - -');
if (is_array($membership)) :
    foreach ($membership as $type) :
        $membertype[$type->MSID] = $type->type;
    endforeach;
endif;

$username = array(
    'class'         => 't30 form-control'. form_error('username', ' ', ' '),
    'name'          => 'username',
    'value'         => set_value('username'),
    'id'            => 'username'
);

$password = array(
    'class'         => 't30 form-control'. form_error('password', ' ', ' '),
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password'
);

$cpassword = array(
    'class'         => 't30 form-control'. form_error('cpassword', ' ', ' '),
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword'
);

$mtitle = array(
    ''              => '- - Please Select - -',
    'Prof'          => 'Prof.',
    'Assoc. Prof.'   => 'Assoc. Prof',
    'Assist. Prof.' => 'Assist. Prof.',
    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
);

$firstname = array(
    'class'         => 't30 form-control'. form_error('firstname', ' ', ' '),
    'name'          => 'firstname',
    'value'         => set_value('firstname'),
    'id'            => 'firstname'
);

$lastname = array(
    'class'         => 't30 form-control'. form_error('lastname', ' ', ' '),
    'name'          => 'lastname',
    'value'         => set_value('lastname'),
    'id'            => 'lastname'
);

$maiden = array(
    'class'         => 't30 form-control'. form_error('maiden', ' ', ' '),
    'name'          => 'maiden',
    'value'         => set_value('maiden'),
    'id'            => 'maiden'
);

$gender = array(
    ''              => '- - Select Gender - -',
    'Male'          => 'Male',
    'Female'        => 'Female'
);

$address = array(
    'class'         => 't60 form-control'. form_error('address', ' ', ' '),
    'name'          => 'address',
    'value'         => set_value('address'),
    'id'            => 'address'
);

$email = array(
    'class'         => 't30 form-control'. form_error('email', ' ', ' '),
    'name'          => 'email',
    'value'         => set_value('email'),
    'id'            => 'email'
);

$contact = array(
    'class'         => 't30 form-control'. form_error('contact', ' ', ' '),
    'name'          => 'contact',
    'value'         => set_value('contact'),
    'id'            => 'contact'
);

$mobile = array(
    'class'         => 't30 form-control'. form_error('mobile', ' ', ' '),
    'name'          => 'mobile',
    'value'         => set_value('mobile'),
    'id'            => 'mobile'
);

$fax = array(
    'class'         => 't30 form-control'. form_error('fax', ' ', ' '),
    'name'          => 'fax',
    'value'         => set_value('fax'),
    'id'            => 'fax'
);

$image = array(
    'class'         => form_error('image', ' ', ' '),
    'name'          => 'image',
);

$affiliation = array(
    'class'         => 't30 form-control'. form_error('affiliation', ' ', ' '),
    'name'          => 'affiliation',
    'value'         => set_value('affiliation'),
    'id'            => 'affiliation'
);

$aff_address = array(
    'class'         => 't60 form-control'. form_error('aff_address', ' ', ' '),
    'name'          => 'aff_address',
    'value'         => set_value('aff_address'),
    'id'            => 'aff_address'
);

$active = array(
    'name'          => 'active ',
    'value'         => '1',
    'checked'       => TRUE
);

$submit = array(
    'name'          => 'submit',
    'value'         => 'Create Account'
);
?>
<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Add Member</h1> <span><?php echo anchor('members', 'Back to Member list'); ?></span>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <?php
                            $members_msg = $this->session->flashdata('members_error');
                            if (!empty($members_msg)) :
                                echo '<p class="alert alert-danger alert-dismissible fade in">'.$members_msg.'</p>';
                            endif;
                            ?>
                            <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Membership</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_dropdown('membership',$membertype, set_value('membership'),'class="t30 form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Username</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($username); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Password</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_password($password); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Confirm Password</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_password($cpassword); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Image</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                         <img src="<?php echo external_url();?>/uploads/member/default.png" class="thumb media-left pull-left" width="70" />
                                    <?php
                                    if ($this->authentication->get_error_message() == 'Invalid image file'):
                                        echo 'Invalid image file';
                                    endif;
                                    echo form_upload($image);
                                    ?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Title</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_dropdown('title', $mtitle, set_value('title'), 'class="form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Firstname</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($firstname); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Lastname</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($lastname); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Maiden Lastname </label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($maiden); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Gender</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_dropdown('genter', $gender, set_value('gender'), 'class="form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Nationality</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_dropdown('nationality',$countries, set_value('nationality'),'class="t30 form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_textarea($address); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Email Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($email); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Contact Number</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($contact); ?>
                                    <small>(Country code / Area code / Number) e.g. +66-2-123-4567</small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Mobile</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($mobile); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">FAX</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($fax); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Institution/Affiliation</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_input($affiliation); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="affiliation" class="control-label col-md-3 col-sm-3 col-xs-12">Institution/Affiliation Address</label>
                                <div class="col-md-9 col-sm-9 col-xs-12">
                                    <?php echo form_textarea($aff_address); ?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Active</label>
                                <div class="col-md-9 col-sm-9 col-xs-12 check-box">
                                    <div class="checkbox">
                                        <label>
                                            <?php echo form_checkbox($active); ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6 col-sm-6 col-xs-12 offset-md-3"><?php echo form_submit($submit); ?></div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



