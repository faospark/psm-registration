<?php
$form = [
    'class'         => 'form-horizontal user '
];

$required = "required";

$membertype = [
    '5' => 'Non-Member'
];
// if (is_array($membership)) :
//     foreach ($membership as $type) :
//         $membertype[$type->MSID] = $type->type;
//     endforeach;
// endif;
$mterr = form_error('membership', ' ', ' ');

$username = [
    'class'         => 'form-control',
    'name'          => 'username',
    'value'         => set_value('username'),
    'id'            => 'username'
];
$unerr = form_error('username', ' ', ' ');
(($unerr) ? $username['id'] = 'inputError1' : '');
$password = [
    'class'         => 'form-control',
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password',
    'minlength'            => '8',
    'placeholder'   => 'Minimum of 8 Characters'

];
$pwerr = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '');


$cpassword = [
    'class'         => 'form-control',
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword',
    'placeholder'   => 'Must Match Above',
];
$cpwerr = form_error('cpassword', ' ', ' ');
(($cpwerr) ? $cpassword['id'] = 'inputError1' : '');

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
    'placeholder'   => 'Ex: Juan Miguel'
];
$fnerr = form_error('firstname', ' ', ' ');
(($fnerr) ? $firstname['id'] = 'inputError1' : '');

$lastname = [
    'class'         => 'form-control ',
    'name'          => 'lastname',
    'value'         => set_value('lastname'),
    'id'            => 'lastname',
    'placeholder'   => 'Ex: Dela Cruz'
];
$lnerr = form_error('lastname', ' ', ' ');
(($lnerr) ? $lastname['id'] = 'inputError1' : '');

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
(($eerr) ? $email['id'] = 'inputError1' : '');

$contact = [
    'class'         => 'form-control',
    'name'          => 'contact',
    'value'         => set_value('contact'),
    'id'            => 'contact'
];


$image = [
    'class'         => 'form-control',
    'name'          => 'image'
];


$capcha = [
    'name' => 'captcha',
    'placeholder' => 'This is Case Sensitive',
    'class' => 'form-control'
];
$cerr = form_error('captcha', ' ', ' ');
(($cerr) ? $capcha['id'] = 'inputError1' : '');
?>
<!-- Outer Row -->
<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-6 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->

                <div class="p-5 psm-class">
                    <div class="text-center">
                        <h1 class="h3 text-info mb-4 font-weight-bold">Create a PSM Online Account</h1>
                    </div>
                    <?php
                    echo form_open_multipart($this->uri->uri_string(), $form);
                    echo form_hidden('caprandom', $random);
                    ?>
                    <div>
                        <?php
                        $msg = $this->session->flashdata('members_error');
                        $err = $this->session->flashdata('err');
                        if (($msg) || (validation_errors())) : ?>
                            <div class="alert alert-danger alert-dismissible w-100 fade show animated fadeIn" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong class=""><?php echo 'Please Fill up the Required Fields In Red specified below'; ?></strong>
                                <div><?php echo validation_errors(); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="thepoint w-100">

                        <div class=" sr-only form-group<?php echo (($mterr) ? ' has-danger' : ''); ?>">
                            <label for="membership" class="mb-1 control-label small">Membership
                            </label>
                            <?php echo form_dropdown('membership', $membertype, set_value('membership'), 'selected class="form-control"'); ?>
                        </div>
                        <div class="form-group<?php echo (($unerr) ? ' has-danger' : ''); ?>">
                            <label for="username" class=" mb-1 control-label small">Username </label>
                            <?php echo form_input($username, null, $required); ?>
                        </div>
                        <div class="form-group<?php echo (($pwerr) ? ' has-danger' : ''); ?>">
                            <label for="password" class=" mb-1 control-label small">Password </label>
                            <?php echo form_password($password, null, $required); ?>
                        </div>
                        <div class="form-group<?php echo (($cpwerr) ? ' has-danger' : ''); ?>">
                            <label for="cpassword" class=" mb-1 control-label small">Confirm Pass.
                            </label>
                            <?php echo form_password($cpassword, null, $required); ?>
                        </div>
                        <div class="form-group<?php echo (($eerr) ? ' has-danger' : ''); ?>">
                            <label for="email" class=" mb-1 control-label small">Email Address
                            </label>
                            <?php echo form_input($email, null, $required); ?>
                        </div>

                        <div class="form-group<?php echo (($fnerr) ? ' has-danger' : ''); ?>">
                            <label for="firstname" class=" mb-1 control-label small">First Name
                            </label>
                            <?php echo form_input($firstname, null, $required); ?>
                        </div>
                        <div class="form-group<?php echo (($lnerr) ? ' has-danger' : ''); ?>">
                            <label for="lastname" class=" mb-1 control-label small">Last Name
                            </label>
                            <?php echo form_input($lastname, null, $required); ?>
                        </div>

                        <div class="form-group">
                            <label class=" mb-1 control-label small"></label>
                            <div id="captcha"><?php echo $random; ?></div>
                        </div>
                        <div class="form-group<?php echo (($cerr) ? ' has-danger' : ''); ?>">
                            <label class=" mb-1 control-label small">Captcha </label>
                            <?php echo form_input($capcha); ?>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-user btn-block">Submit</button>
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