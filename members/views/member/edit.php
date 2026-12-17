<?php
$form = [
    'class'         => 'row'
];

$username = [
    'class'         => 'form-control',
    'name'          => 'username',
    'value'         => set_value('username', $member->username),
    'id'            => 'username',
    'READONLY'      => 'READONLY'
];
$unerr = form_error('username', ' ', ' ');
(($unerr) ? $username['id'] = 'inputError1' : '' );

$password = [
    'class'         => 'form-control',
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password'
];
$pwerr = form_error('password', ' ', ' ');
(($pwerr) ? $password['id'] = 'inputError1' : '' );

$cpassword = [
    'class'         => 'form-control',
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword'
];
$cpwerr = form_error('cpassword', ' ', ' ');
(($cpwerr) ? $cpassword['id'] = 'inputError1' : '' );

$title = [
    ''              => '- - Please Select - -',
    'Prof'          => 'Prof.',
    'Assoc. Prof.'   => 'Assoc. Prof.',
    'Assist. Prof.' => 'Assist. Prof.',
    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
];
$terr = form_error('title', ' ', ' ');

$firstname = [
	'class'         => 'form-control',
	'name'          => 'firstname',
	'value'         => set_value('firstname', $member->firstname),
	'id'            => 'firstname'
];
$fnerr = form_error('firstname', ' ', ' ');
(($fnerr) ? $firstname['id'] = 'inputError1' : '' );

$lastname = [
	'class'         => 'form-control',
	'name'          => 'lastname',
	'value'         => set_value('lastname', $member->lastname),
	'id'            => 'lastname'
];
$lnerr = form_error('lastname', ' ', ' ');
(($lnerr) ? $lastname['id'] = 'inputError1' : '' );

$maiden = [
    'class'         => 'form-control',
    'name'          => 'maiden',
    'value'         => set_value('maiden', $member->maiden),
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
	'value'         => set_value('address', $member->address),
	'id'            => 'address',
    'rows'          => 5
];

$email = [
    'class'         => 'form-control',
    'name'          => 'email',
    'value'         => set_value('email', $member->email),
    'id'            => 'email'
];
$eerr = form_error('email', ' ', ' ');
(($eerr) ? $email['id'] = 'inputError1' : '' );

$chapter = [
    '' => '- - Select - -',
    'national' => 'National',
    'northern luzon' => 'Northern Luzon',
    'visayas' => 'Visayas',
    'bicol' => 'Bicol',
    'mindanao' => 'Mindanao'
];
$chaperr = form_error('chapter', ' ', ' ');

$division = [
    ''                           => '- - Select - -',
    'Basic Microbiology'         => 'Basic Microbiology',
    'Microbiology Education'     => 'Microbiology Education',
    'Medical Microbiology'       => 'Medical Microbiology',
    'Food Microbiology'          => 'Food Microbiology',
    'Veterinary Microbiology'    => 'Veterinary Microbiology',
    'Agricultural Microbiology'  => 'Agricultural Microbiology',
    'Industrial Microbiology'    => 'Industrial Microbiology',
    'Aquatic Microbiology'       => 'Aquatic Microbiology',
    'Environmental Microbiology' => 'Environmental Microbiology',
];
$diverr = form_error('division', ' ', ' ');

$contact = array(
	'class'         => 'form-control',
	'name'          => 'contact',
	'value'         => set_value('contact', $member->contact),
	'id'            => 'contact'
);

$mobile = array(
    'class'         => 'form-control',
    'name'          => 'mobile',
    'value'         => set_value('mobile', $member->mobile),
    'id'            => 'mobile'
);

$fax = array(
    'class'         => 'form-control',
    'name'          => 'fax',
    'value'         => set_value('fax', $member->fax),
    'id'            => 'fax'
);

$image = array(
    'class'         => 'custom-file-input',
    'name'          => 'image',
      'type'          => 'file'
);

$affiliation = array(
    'class'         => 'form-control',
    'name'          => 'affiliation',
    'value'         => set_value('affiliation', $member->affiliation),
    'id'            => 'affiliation'
);

$aff_address = array(
    'class'         => 'form-control',
    'name'          => 'aff_address',
    'value'         => set_value('aff_address', $member->aff_address),
    'id'            => 'aff_address',
    'rows'          => 5
);


?>
<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Account</h1>
        </div>
        <?php
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<p class="msg text-danger">'.$members_msg.'</p>';
        endif;

        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>

            <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
            <?php echo form_hidden('cusername', $member->username); ?>
            <?php echo form_hidden('cemail', $member->email); ?>
            <div id="leftcards" class="col-lg-6">
                <div class="card shadow mb-4">
                        <div class="card-header bg-gradient-primary text-white">Profile Primary</div>
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-sm-4 text-center">
                                    <?php if ($member->image) : ?>
                                        <img alt="profile pic" src="<?php echo external_url(); ?>uploads/member/<?php echo $member->image; ?>?nocache=<?php echo time()?> " class="thumb img-fluid"  style="max-height: 200px" />
                                    <?php else : ?>
                                        <img alt="profile pic" src="<?php echo external_url();?>/uploads/member/default.png" class="thumb" width="70" />
                                    <?php endif; ?>
                                </div>
                                <div class="col-sm-8">
                                    <div class="custom-file">
                                        <?php
                                        if ($this->authentication->get_error_message() === 'Invalid image file'):
                                            echo 'Invalid image file';
                                        endif;
                                        echo form_upload($image,$member->image);
                                        ?>
                                        <label class="custom-file-label" for="photo">Choose File...</label>
                                        <div class="mt-3 alert-info p-3 small">Please make sure you upload a sensible size image. Width is maximum 300px</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row<?php echo(($chaperr) ? ' has-danger' : ''); ?>">
                                <label for="chapter" class="col-sm-4 control-label">Chapter <small class="badge-pill bg-info text-white small">New</small></label>
                                <div class="col-sm-8"><?php echo form_dropdown('chapter', $chapter, $member->chapter, 'class="form-control"'); ?></div>
                            </div>
                            <div class="form-group row<?php echo(($diverr) ? ' has-danger' : ''); ?>">
                                <label for="division" class="col-sm-4 control-label">Division <small class="badge-pill bg-info text-white small">New</small></label>
                                <div class="col-sm-8"><?php echo form_dropdown('division', $division, $member->division, 'class="form-control"'); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($terr) ? ' has-danger' : '' ); ?>">
                                <label for="title" class="col-sm-4 control-label">Title </label>
                                <div class="col-sm-8"><?php echo form_dropdown('title', $title, $member->title, 'class="form-control"'); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($fnerr) ? ' has-danger' : '' ); ?>">
                                <label for="firstname" class="col-sm-4 control-label">Firstname </label>
                                <div class="col-sm-8"><?php echo form_input($firstname); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($lnerr) ? ' has-danger' : '' ); ?>">
                                <label for="lastname" class="col-sm-4 control-label">Lastname </label>
                                <div class="col-sm-8"><?php echo form_input($lastname); ?></div>
                            </div>
                            <div class="form-group row ">
                                <label for="maidenname" class="col-sm-4 control-label">Maiden Lastname/ Middle Name </label>
                                <div class="col-sm-8"><?php echo form_input($maiden); ?></div>
                            </div>


               
                            <div class="form-group row ">
                                <label for="" class="col-sm-4 control-label">Mobile</label>
                                <div class="input-group col-sm-8">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">+63</div>
                                    </div>
                                    <?php echo form_input($mobile); ?>
                                    <small class="font-italic d-block w-100">for Philippines only</small>
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label for="" class="col-sm-4 control-label">Institution / Affiliation</label>
                                <div class="col-sm-8"><?php echo form_input($affiliation); ?></div>
                            </div>
                        </div>
                </div>
               
                <div class="card shadow mb-4" style="display: none">
                        <div class="card-header bg-gradient-primary text-white">Extended Credentials</div>
                        <div class="card-body">

                            <div class="form-group row ">
                                <label for="" class="col-sm-4 control-label">Address</label>
                                <div class="col-sm-8"><?php echo form_textarea($address); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($gerr) ? ' has-danger' : '' ); ?>">
                                <label for="gender" class="col-sm-4 control-label">Gender</label>
                                <div class="col-sm-8"><?php echo form_dropdown('gender',$gender, $member->gender, 'class="form-control"'); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($nerr) ? ' has-danger' : '' ); ?>">
                                <label for="nationality" class="col-sm-4 control-label">Nationality </label>
                                <div class="col-sm-8"><?php echo form_dropdown('nationality', $countries, $member->nationality, 'class="form-control"'); ?></div>
                            </div>
                            <div class="form-group row ">
                                <label for="" class="col-sm-4 control-label">Contact Number</label>
                                <div class="col-sm-8"><?php echo form_input($contact); ?>
                                    <small class="help-block">(Country code / Area code / Number) e.g. +66-2-123-4567</small>
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label for="" class="col-sm-4 control-label">FAX</label>
                                <div class="col-sm-8"><?php echo form_input($fax); ?></div>
                            </div>
                           
                            <div class="form-group row ">
                                <label for="affiliation" class="col-sm-4 control-label">Institution / Affiliation Address</label>
                                <div class="col-sm-8"><?php echo form_textarea($aff_address); ?></div>
                            </div>
                        </div>
                </div>

            </div>
            <div id="aside-1" class="col-lg-6">
            <div class="card shadow mb-4">
                        <div class="card-header bg-gradient-primary text-white">Login Credentials</div>
                        <div class="card-body">
                        <div class="panel-heading large">
                                PSM ID <?php echo $member->gUID; ?>
                            </div>
                            <div class="form-group row <?php echo (($unerr) ? ' has-danger' : '' ); ?>">
                                <label for="" class="col-sm-4 control-label">Username </label>
                                <div class="col-sm-8"><?php echo form_input($username); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($pwerr) ? ' has-danger' : '' ); ?>">
                                <label for="" class="col-sm-4 control-label">Password </label>
                                <div class="col-sm-8"><?php echo form_password($password); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($cpwerr) ? ' has-danger' : '' ); ?>">
                                <label for="" class="col-sm-4 control-label">Confirm Password </label>
                                <div class="col-sm-8"><?php echo form_password($cpassword); ?></div>
                            </div>
                            <div class="form-group row <?php echo (($eerr) ? ' has-danger' : '' ); ?>">
                                <label for="email" class="col-sm-4 control-label">Email Address </label>
                                <div class="col-sm-8"><?php echo form_input($email); ?></div>
                            </div>
                        </div>
                </div>
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-primary card-body small">
                         <div class="pt-3 pb-3 col-12 alert-info">
                             <button type="submit" class="btn btn-primary btn-lg" >Update</button>
                         </div>
                    </div>
                </div>
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-danger card-body small hidden" hidden>
                        <span class="float-right ml-3 text-white"><i class="fas fa-file-alt fa-2x "></i></span>
                        <h4 class="h5 m-0 font-weight-bold text-white mb-3">Recently Uploaded an Abstract? </h4>
                        <div class="pt-3 pb-3 col-12 alert-danger"> Make sure that you have an updated contact information on your extended credentials section of your profile</div>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>
    </div>
</div>