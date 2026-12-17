<?php
$form = array(
    'class'         => 'form-horizontal'
);

$membertype = array('' => '- - Select - -');
if (is_array($membership)) :
    foreach ($membership as $type) :
        $membertype[$type->MSID] = $type->type;
    endforeach;
endif;
$mterr = form_error('membership', ' ', ' ');

$username = array(
    'class'         => 'form-control',
    'name'          => 'username',
    'value'         => set_value('username'),
    'id'            => 'username'
);
$unerr = form_error('username', ' ', ' ');
(($unerr) ? $username['id'] = 'inputError1' : '' );

$password = array(
    'class'         => 'form-control',
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password'
);
$pwerr = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '' );

$cpassword = array(
    'class'         => 'form-control',
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword'
);
$cpwerr = form_error('cpassword', ' ', ' ');
(($cpwerr) ? $cpassword['id'] = 'inputError1' : '' );

$title = array(
    ''              => '- - Please Select - -',
    'Prof'          => 'Prof.',
    'Assoc. Prof.'   => 'Assoc. Prof.',
    'Assist. Prof.' => 'Assist. Prof.',
    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
);
$terr = form_error('title', ' ', ' ');

$firstname = array(
    'class'         => 'form-control',
    'name'          => 'firstname',
    'value'         => set_value('firstname'),
    'id'            => 'firstname'
);
$fnerr = form_error('firstname', ' ', ' ');
(($fnerr) ? $firstname['id'] = 'inputError1' : '' );

$lastname = array(
    'class'         => 'form-control',
    'name'          => 'lastname',
    'value'         => set_value('lastname'),
    'id'            => 'lastname'
);
$lnerr = form_error('lastname', ' ', ' ');
(($lnerr) ? $lastname['id'] = 'inputError1' : '' );

$maiden = array(
    'class'         => 'form-control',
    'name'          => 'maiden',
    'value'         => set_value('maiden'),
    'id'            => 'maiden'
);

$gender = array(
    ''              => '- - Select Gender - -',
    'Male'          => 'Male',
    'Female'        => 'Female'
);
$gerr = form_error('gender', ' ', ' ');
$nerr = form_error('nationality', ' ', ' ');

$address = array(
    'class'         => 'form-control',
    'name'          => 'address',
    'value'         => set_value('address'),
    'id'            => 'address',
    'rows'          => 5
);

$email = array(
    'class'         => 'form-control',
    'name'          => 'email',
    'value'         => set_value('email'),
    'id'            => 'email'
);
$eerr = form_error('email', ' ', ' ');
(($eerr) ? $email['id'] = 'inputError1' : '' );

$contact = array(
    'class'         => 'form-control',
    'name'          => 'contact',
    'value'         => set_value('contact'),
    'id'            => 'contact'
);

$mobile = array(
    'class'         => 'form-control',
    'name'          => 'mobile',
    'value'         => set_value('mobile'),
    'id'            => 'mobile'
);

$fax = array(
    'class'         => 'form-control',
    'name'          => 'fax',
    'value'         => set_value('fax'),
    'id'            => 'fax'
);

$image = array(
    'class'         => 'form-control',
    'name'          => 'image'
);

$affiliation = array(
    'class'         => 'form-control',
    'name'          => 'affiliation',
    'value'         => set_value('affiliation'),
    'id'            => 'affiliation'
);

$aff_address = array(
    'class'         => 'form-control',
    'name'          => 'aff_address',
    'value'         => set_value('aff_address'),
    'id'            => 'aff_address',
    'rows'          => 5
);

$capcha = array(
    'name'=>'captcha',
    'placeholder' => 'Captcha',
    'class' => 'form-control'
);
$cerr = form_error('captcha', ' ', ' ');
(($cerr) ? $capcha['id'] = 'inputError1' : '' );
?>
<div class="row">
    <div id="form-login" class="regus">
        <div class="logo-wrap top-bar">
            <div class="big-logo"></div>
            <div style="color: white; font-weight:bold; text-align:left; padding-left:64px">Welcome to PSM Online Registration!</div>
        </div>
        <?php
        echo form_open_multipart($this->uri->uri_string(), $form);
        echo form_hidden('caprandom', $random);
        ?>
        <?php
        $msg = $this->session->flashdata('members_error');
        $err = $this->session->flashdata('err');
        if (($msg) || (validation_errors())) : ?>
            <div class="alert alert-danger alert-dismissible col-md-offset-2 col-sm-9" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <strong class="col-md-offset-1"><?php echo 'All fields with * is Required!'; ?></strong>
                <?php
                if ($error) :
                    echo '<br />'.$error;
                endif; ?>
            </div>
        <?php endif; ?>
        <br />
        <div class="form-group<?php echo (($mterr) ? ' has-error' : '' ); ?>">
            <label for="membership" class="col-sm-4 control-label">Membership <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_dropdown('membership', $membertype, set_value('membership'), 'class="form-control"'); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($unerr) ? ' has-error' : '' ); ?>">
            <label for="username" class="col-sm-4 control-label">Username <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_input($username); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($pwerr) ? ' has-error' : '' ); ?>">
            <label for="password" class="col-sm-4 control-label">Password <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_password($password); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($cpwerr) ? ' has-error' : '' ); ?>">
            <label for="cpassword" class="col-sm-4 control-label">Confirm Pass. <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_password($cpassword); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="photo" class="col-sm-4 control-label">Photo</label>
            <div class="col-sm-7">
                <?php
                if ($this->authentication->get_error_message() == 'Invalid image file'):
                    echo 'Invalid image file';
                endif;
                echo form_upload($image);
                ?>
            </div>
        </div>
        <div class="form-group<?php echo (($terr) ? ' has-error' : '' ); ?>">
            <label for="title" class="col-sm-4 control-label">Title <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_dropdown('title', $title, set_value('title'), 'class="form-control"'); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($fnerr) ? ' has-error' : '' ); ?>">
            <label for="firstname" class="col-sm-4 control-label">Firstname <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_input($firstname); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($lnerr) ? ' has-error' : '' ); ?>">
            <label for="lastname" class="col-sm-4 control-label">Lastname <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_input($lastname); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">Maiden Lastname </label>
            <div class="col-sm-7">
                <?php echo form_input($maiden); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($gerr) ? ' has-error' : '' ); ?>">
            <label for="" class="col-sm-4 control-label">Gender <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_dropdown('gender', $gender, set_value('gender'), 'class="form-control"'); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($nerr) ? ' has-error' : '' ); ?>">
            <label for="nationality" class="col-sm-4 control-label">Nationality <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_dropdown('nationality', $countries, set_value('nationality'), 'class="form-control"'); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">Address</label>
            <div class="col-sm-7">
                <?php echo form_textarea($address); ?>
            </div>
        </div>
        <div class="form-group<?php echo (($eerr) ? ' has-error' : '' ); ?>">
            <label for="" class="col-sm-4 control-label">Email Address <span class="pull-right">*</span></label>
            <div class="col-sm-7">
                <?php echo form_input($email); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">Contact Number</label>
            <div class="col-sm-7">
                <?php echo form_input($contact); ?>
                <p class="help-block">(Country code / Area code / Number) <br />e.g. +66-2-123-4567</p>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">Mobile</label>
            <div class="col-sm-7">
                <?php echo form_input($mobile); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">FAX</label>
            <div class="col-sm-7">
                <?php echo form_input($fax); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="" class="col-sm-4 control-label">Institution / Affiliation</label>
            <div class="col-sm-7">
                <?php echo form_input($affiliation); ?>
            </div>
        </div>
        <div class="form-group">
            <label for="affiliation" class="col-sm-4 control-label">Institution / Affiliation Address</label>
            <div class="col-sm-7">
                <?php echo form_textarea($aff_address); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"></label>
            <div class="col-sm-8">
                <div id="captcha"><?php echo $random; ?></div>
            </div>
        </div>
        <div class="form-group<?php echo (($cerr) ? ' has-error' : '' ); ?>">
            <label class="col-sm-4 control-label">Captcha <span class="pull-right">*</span></label>
            <div class="col-sm-3">
                <?php echo form_input($capcha); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"></label>
            <div class="col-sm-7 text-right">
                <?php echo anchor('', 'Back', 'class="btn btn-default btn-md"'); ?>
                <button type="submit" class="btn btn-primary btn-md">Submit</button>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>