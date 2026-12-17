<?php
$form = [
    'class'         => 'form-horizontal user '
];

$membertype = ['' => '- - Select - -'];
if (is_array($membership)) :
    foreach ($membership as $type) :
        $membertype[$type->MSID] = $type->type;
    endforeach;
endif;
$mterr = form_error('membership', ' ', ' ');

$username = [
    'class'         => 'form-control',
    'name'          => 'username',
    'value'         => set_value('username'),
    'id'            => 'username'
];
$unerr = form_error('username', ' ', ' ');
(($unerr) ? $username['id'] = 'inputError1' : '' );
$password = [
    'class'         => 'form-control',
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password',
    'placeholder'   => 'Minimum of 8 Characters'
];
$pwerr = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '' );


$cpassword = [
    'class'         => 'form-control',
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword',
    'placeholder'   => 'Must Match Above'
];
$cpwerr = form_error('cpassword', ' ', ' ');
(($cpwerr) ? $cpassword['id'] = 'inputError1' : '' );

$title = [
    ''              => '- - Please Select - -',
//    'Prof'          => 'Prof.',
//    'Assoc. Prof.'   => 'Assoc. Prof.',
//    'Assist. Prof.' => 'Assist. Prof.',
//    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
];
$terr = form_error('title', ' ', ' ');

$firstname = [
	'class'         => 'form-control',
	'name'          => 'firstname',
	'value'         => set_value('firstname'),
	'id'            => 'firstname',
	'placeholder'   => 'Juan Miguel'
];
$fnerr = form_error('firstname', ' ', ' ');
(($fnerr) ? $firstname['id'] = 'inputError1' : '' );

$lastname = [
	'class'         => 'form-control',
	'name'          => 'lastname',
	'value'         => set_value('lastname'),
	'id'            => 'lastname',
	'placeholder'   => 'Dela Cruz'
];
$lnerr = form_error('lastname', ' ', ' ');
(($lnerr) ? $lastname['id'] = 'inputError1' : '' );

$maiden = [
    'class'         => 'form-control',
    'name'          => 'maiden',
    'value'         => set_value('maiden'),
    'id'            => 'maiden'
];

$gender = [
    ''              => '- - Select Gender - -',
    'Male'          => 'Male',
    'Female'        => 'Female'
];
$gerr = form_error('gender', ' ', ' ');
$nerr = form_error('nationality', ' ', ' ');

$address = [
	'class'         => 'form-control',
	'name'          => 'address',
	'value'         => set_value('address'),
	'id'            => 'address',
    'rows'          => 5
];

$email = [
    'class'         => 'form-control',
    'name'          => 'email',
    'value'         => set_value('email'),
    'id'            => 'email',
	'placeholder'   => 'sample@somemail.com'

];
$eerr = form_error('email', ' ', ' ');
(($eerr) ? $email['id'] = 'inputError1' : '' );

$contact = [
	'class'         => 'form-control',
	'name'          => 'contact',
	'value'         => set_value('contact'),
	'id'            => 'contact'
];

$mobile = [
	'class'         => 'form-control',
	'name'          => 'mobile',
	'value'         => set_value('mobile'),
	'id'            => 'mobile'
];

$fax = [
	'class'         => 'form-control',
	'name'          => 'fax',
	'value'         => set_value('fax'),
	'id'            => 'fax'
];

$image = [
    'class'         => 'form-control',
    'name'          => 'image'
];

$affiliation = [
    'class'         => 'form-control',
    'name'          => 'affiliation',
    'value'         => set_value('affiliation'),
    'id'            => 'affiliation'
];

$aff_address = [
    'class'         => 'form-control',
    'name'          => 'aff_address',
    'value'         => set_value('aff_address'),
    'id'            => 'aff_address',
    'rows'          => 5
];

$capcha = [
    'name'=>'captcha',
    'placeholder' => 'This is Case Sensitive',
    'class' => 'form-control'
];
$cerr = form_error('captcha', ' ', ' ');
(($cerr) ? $capcha['id'] = 'inputError1' : '' );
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
                                <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Register/ Create a new Account</h1>
                            </div>
                            <?php
                            echo form_open_multipart($this->uri->uri_string(), $form);
                            echo form_hidden('caprandom', $random);
                            ?>
                            <br>
                            <div>
                                <?php if (validation_errors()) { ?>
                                    <div class="alert alert-danger w-100 alert-dismissible fade show animated fadeIn " role="alert"> <?php echo validation_errors(); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php } ?>
                                <?php
                                $msg = $this->session->flashdata('members_error');
                                $err = $this->session->flashdata('err');
                                if (($msg) || (validation_errors())) : ?>
                                    <div class="alert alert-danger alert-dismissible w-100 fade show animated fadeIn" role="alert">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <strong class=""><?php echo 'Please Fill up the Required Fields In Red'; ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="row thepoint">
                                <div class="w-100">
                                    <div class="form-group<?php echo(($mterr) ? ' has-danger' : ''); ?>">
                                        <label for="membership" class="col-sm-4 control-label">Membership
                                            </label>
                                            <?php echo form_dropdown('membership', $membertype, set_value('membership'), 'class="form-control"'); ?>
                                    </div>
                                    <div class="form-group<?php echo(($unerr) ? ' has-danger' : ''); ?>">
                                        <label for="username" class="col-sm-4 control-label">Username </label>
                                       <?php echo form_input($username); ?>
                                    </div>
                                    <div class="form-group<?php echo(($pwerr) ? ' has-danger' : ''); ?>">
                                        <label for="password" class="col-sm-4 control-label">Password </label>
                                            <?php echo form_password($password); ?>
                                    </div>
                                    <div class="form-group<?php echo(($cpwerr) ? ' has-danger' : ''); ?>">
                                        <label for="cpassword" class="col-sm-4 control-label">Confirm Pass.
                                            </label>
                                             <?php echo form_password($cpassword); ?>
                                    </div>
                                    <div class="text-center small">Page 1 of 2</div>
                                    <div class="sr-only form-group">
                                        <label for="photo" class="col-sm-4 control-label">Photo</label>
                                            <?php
                                            if ($this->authentication->get_error_message() === 'Invalid image file'):
                                                echo 'Invalid image file';
                                            endif;
                                            echo form_upload($image);
                                            ?>
                                    </div>
                                </div>
                                <div class="w-100">
                                    <div class="form-group<?php echo(($terr) ? ' has-danger' : ''); ?>">
                                        <label for="title" class="col-sm-4 control-label">Title
                                            </label>
                                            <?php echo form_dropdown('title', $title, set_value('title'), 'class="form-control"'); ?>
                                    </div>
                                    <div class="form-group<?php echo(($fnerr) ? ' has-danger' : ''); ?>">
                                        <label for="firstname" class="col-sm-4 control-label">First Name
                                            </label>
                                            <?php echo form_input($firstname); ?>
                                    </div>
                                    <div class="form-group<?php echo(($lnerr) ? ' has-danger' : ''); ?>">
                                        <label for="lastname" class="col-sm-4 control-label">Surname
                                            </label>
                                            <?php echo form_input($lastname); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">Maiden Lastname </label>
                                            <?php echo form_input($maiden); ?>
                                    </div>
                                    <div class="sr-only form-group<?php echo(($gerr) ? ' has-danger' : ''); ?>">
                                        <label for="" class="col-sm-4 control-label">Gender </label>
                                            <?php echo form_dropdown('gender', $gender, set_value('gender'), 'class="form-control"'); ?>
                                    </div>
                                    <div class="sr-only form-group<?php echo(($nerr) ? ' has-danger' : ''); ?>">
                                        <label for="nationality" class="col-sm-4 control-label">Country of Origin
                                            </label>
                                            <?php echo form_dropdown('nationality', $countries, set_value('nationality'), 'class="form-control"'); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">Address</label>
                                            <?php echo form_textarea($address); ?>
                                    </div>
                                    <div class="form-group<?php echo(($eerr) ? ' has-danger' : ''); ?>">
                                        <label for="" class="col-sm-4 control-label">Email Address
                                            </label>
                                            <?php echo form_input($email); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">Contact Number</label>
                                            <?php echo form_input($contact); ?>
                                            <p class="help-block">(Country code / Area code / Number) <br/>e.g. +66-2-123-4567</p>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">Mobile</label>
                                            <?php echo form_input($mobile); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">FAX</label>
                                            <?php echo form_input($fax); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="" class="col-sm-4 control-label">Institution / Affiliation</label>
                                            <?php echo form_input($affiliation); ?>
                                    </div>
                                    <div class="sr-only form-group">
                                        <label for="affiliation" class="col-sm-4 control-label">Institution / Affiliation Address</label>
                                            <?php echo form_textarea($aff_address); ?>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label"></label>
                                            <div id="captcha"><?php echo $random; ?></div>
                                    </div>
                                    <div class="form-group<?php echo(($cerr) ? ' has-danger' : ''); ?>">
                                        <label class="col-sm-4 control-label">Captcha </label>
                                            <?php echo form_input($capcha); ?>
                                    </div>
                                    <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-user btn-block">Submit</button>
                                    </div>
                                    <div class="text-center small">Page 2 of 2</div>
                                </div>
                            </div>
                             <?php echo form_close(); ?>
                            <hr>
                            <div class="text-center"><?php echo anchor('login', 'Back to Login', 'class=""'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>