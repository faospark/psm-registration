<div class="top-block">
    <h1>Edit Account Details</h1>
    <div class="to-do">
        <span></span>
    </div>
</div>

<?php
$form = array(
    'class'         => 'form',
);

$username = array(
    'class'         => 't30 '. form_error('username', ' ', ' '),
    'name'          => 'username',
    'value'         => set_value('username', $member->username),
    'id'            => 'username',
    'READONLY'      => 'READONLY'
);

$password = array(
    'class'         => 't30 '. form_error('password', ' ', ' '),
    'name'          => 'password',
    'value'         => set_value('password'),
    'id'            => 'password',
);

$cpassword = array(
    'class'         => 't30 '. form_error('cpassword', ' ', ' '),
    'name'          => 'cpassword',
    'value'         => set_value('cpassword'),
    'id'            => 'cpassword',
);

$title = array(
    ''              => '- - Please Select - -',
    'Prof'          => 'Prof.',
    'Assoc. Prof.'   => 'Assoc. Prof',
    'Assist. Prof.' => 'Assist. Prof.',
    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
);

$firstname = array(
	'class'         => 't30 '. form_error('firstname', ' ', ' '),
	'name'          => 'firstname',
	'value'         => set_value('firstname', $member->firstname),
	'id'            => 'firstname',
);

$lastname = array(
	'class'         => 't30 '. form_error('lastname', ' ', ' '),
	'name'          => 'lastname',
	'value'         => set_value('lastname', $member->lastname),
	'id'            => 'lastname',
);

$maiden = array(
    'class'         => 't30 '. form_error('maiden', ' ', ' '),
    'name'          => 'maiden',
    'value'         => set_value('maiden', $member->maiden),
    'id'            => 'maiden'
);

$gender = array(
    ''              => '- - Select Gender - -',
    'Male'          => 'Male',
    'Female'        => 'Female'
);

$address = array(
	'class'         => 't30 '. form_error('address', ' ', ' '),
	'name'          => 'address',
	'value'         => set_value('address', $member->address),
	'id'            => 'address',
);

$email = array(
    'class'         => 't30 '. form_error('email', ' ', ' '),
    'name'          => 'email',
    'value'         => set_value('email', $member->email),
    'id'            => 'email',
);

$contact = array(
	'class'         => 't30 '. form_error('contact', ' ', ' '),
	'name'          => 'contact',
	'value'         => set_value('contact', $member->contact),
	'id'            => 'contact',
);

$mobile = array(
    'class'         => 't30 '. form_error('mobile', ' ', ' '),
    'name'          => 'mobile',
    'value'         => set_value('mobile', $member->mobile),
    'id'            => 'mobile'
);

$fax = array(
    'class'         => 't30 '. form_error('fax', ' ', ' '),
    'name'          => 'fax',
    'value'         => set_value('fax', $member->fax),
    'id'            => 'fax'
);

$image = array(
    'class'         => form_error('image', ' ', ' '),
    'name'          => 'image',
);

$affiliation = array(
    'class'         => 't30 '. form_error('affiliation', ' ', ' '),
    'name'          => 'affiliation',
    'value'         => set_value('affiliation', $member->affiliation),
    'id'            => 'affiliation'
);

$aff_address = array(
    'class'         => 't60 '. form_error('aff_address', ' ', ' '),
    'name'          => 'aff_address',
    'value'         => set_value('aff_address', $member->aff_address),
    'id'            => 'aff_address'
);

$submit = array(
    'name'          => 'submit',
    'value'         => 'Update',
);

$members_msg = $this->session->flashdata('members_error');
if (!empty($members_msg)) :
    echo '<p class="msg error">'.$members_msg.'</p>';
endif;
?>

<?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
<?php echo form_hidden('cusername', $member->username); ?>
<?php echo form_hidden('cemail', $member->email); ?>
    <div class="tab">
        <?php if ($member->image) : ?>
            <img src="<?php echo external_url(); ?>uploads/member/<?php echo $member->image; ?>" class="thumb" width="70" />
        <?php else : ?>
            <img src="<?php echo external_url();?>/uploads/member/default.png" class="thumb" width="70" />
        <?php endif; ?>
    </div>
    <div>
        <label for="">Photo</label>
        <?php
        if ($this->authentication->get_error_message() == 'Invalid image file'):
            echo 'Invalid image file';
        endif;
        echo form_upload($image);
        ?>
    </div>
    <div>
        <label for="">Title <span class="req">*</span></label>
        <?php echo form_dropdown('title',$title, $member->title); ?>
    </div>
    <div>
        <label for="">Firstname <span class="req">*</span></label>
        <?php echo form_input($firstname); ?>
    </div>
    <div>
        <label for="">Lastname <span class="req">*</span></label>
        <?php echo form_input($lastname); ?>
    </div>
    <div>
        <label for="">Maiden Lastname </label>
        <?php echo form_input($maiden); ?>
    </div>
    <div>
        <label for="">Gender <span class="req">*</span></label>
        <?php echo form_dropdown('gender',$gender, $member->gender); ?>
    </div>
    <div>
        <label for="">Nationality <span class="req">*</span></label>
        <?php echo form_dropdown('nationality', $countries, $member->nationality); ?>
    </div>
    <div>
        <label for="">Address</label>
        <?php echo form_textarea($address); ?>
    </div>
    <div>
        <label for="">Email Address <span class="req">*</span></label>
        <?php echo form_input($email); ?>
    </div>
    <div>
        <label for="">Contact Number</label>
        <?php echo form_input($contact); ?>
        <small>(Country code / Area code / Number) e.g. +66-2-123-4567</small>
    </div>
    <div>
        <label for="">Mobile</label>
        <?php echo form_input($mobile); ?>
    </div>
    <div>
        <label for="">FAX</label>
        <?php echo form_input($fax); ?>
    </div>
    <div>
        <label for="">Institution/Affiliation</label>
        <?php echo form_input($affiliation); ?>
    </div>
    <div>
        <label for="affiliation">Institution/Affiliation Address</label>
        <?php echo form_textarea($aff_address); ?>
    </div>
    <div></div><div></div>
    <div>
        <label for="">Username <span class="req">*</span></label>
        <?php echo form_input($username); ?>
    </div>
    <div>
        <label for="">Password <span class="req">*</span></label>
        <?php echo form_password($password); ?>
    </div>
    <div>
        <label for="">Confirm Pass. <span class="req">*</span></label>
        <?php echo form_password($cpassword); ?>
    </div>
    <?php echo form_submit($submit); ?>
<?php echo form_close(); ?>
