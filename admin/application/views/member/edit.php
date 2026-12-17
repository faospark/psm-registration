<?php
$form = array(
    'class' => 'psm-form',
    'id'    => 'member-edit-form',
);

$membertype = array('' => '- - Select - -');
if (is_array($membership)) :
    foreach ($membership as $type) :
        $membertype[$type->MSID] = $type->type;
    endforeach;
endif;

$username = array(
    'class'    => 'form-control ' . form_error('username', ' ', ' '),
    'name'     => 'username',
    'value'    => set_value('username', $member->username),
    'id'       => 'username',
    'readonly' => 'readonly'
);

$password = array(
    'class'       => 'form-control ' . form_error('password', ' ', ' '),
    'name'        => 'password',
    'value'       => set_value('password'),
    'id'          => 'password',
    'placeholder' => 'Leave blank to keep current'
);

$cpassword = array(
    'class'       => 'form-control ' . form_error('cpassword', ' ', ' '),
    'name'        => 'cpassword',
    'value'       => set_value('cpassword'),
    'id'          => 'cpassword',
    'placeholder' => 'Confirm new password'
);

$mtitle = array(
    ''              => '- - Select - -',
    'Prof'          => 'Prof.',
    'Assoc. Prof.'  => 'Assoc. Prof',
    'Assist. Prof.' => 'Assist. Prof.',
    'Dr'            => 'Dr.',
    'Mr.'           => 'Mr.',
    'Ms.'           => 'Ms.'
);

$firstname = array(
    'class' => 'form-control ' . form_error('firstname', ' ', ' '),
    'name'  => 'firstname',
    'value' => set_value('firstname', $member->firstname),
    'id'    => 'firstname'
);

$lastname = array(
    'class' => 'form-control ' . form_error('lastname', ' ', ' '),
    'name'  => 'lastname',
    'value' => set_value('lastname', $member->lastname),
    'id'    => 'lastname'
);

$maiden = array(
    'class' => 'form-control ' . form_error('maiden', ' ', ' '),
    'name'  => 'maiden',
    'value' => set_value('maiden', $member->maiden),
    'id'    => 'maiden'
);

$gender = array(
    ''       => '- - Select Gender - -',
    'Male'   => 'Male',
    'Female' => 'Female'
);

$address = array(
    'class' => 'form-control ' . form_error('address', ' ', ' '),
    'name'  => 'address',
    'value' => set_value('address', $member->address),
    'id'    => 'address',
    'rows'  => '3'
);

$email = array(
    'class' => 'form-control ' . form_error('email', ' ', ' '),
    'name'  => 'email',
    'value' => set_value('email', $member->email),
    'id'    => 'email'
);

$contact = array(
    'class' => 'form-control ' . form_error('contact', ' ', ' '),
    'name'  => 'contact',
    'value' => set_value('contact', $member->contact),
    'id'    => 'contact'
);

$mobile = array(
    'class' => 'form-control ' . form_error('mobile', ' ', ' '),
    'name'  => 'mobile',
    'value' => set_value('mobile', $member->mobile),
    'id'    => 'mobile'
);

$fax = array(
    'class' => 'form-control ' . form_error('fax', ' ', ' '),
    'name'  => 'fax',
    'value' => set_value('fax', $member->fax),
    'id'    => 'fax'
);

$image = array(
    'class' => 'form-control-file ' . form_error('image', ' ', ' '),
    'name'  => 'image',
    'id'    => 'image'
);

$affiliation = array(
    'class' => 'form-control ' . form_error('affiliation', ' ', ' '),
    'name'  => 'affiliation',
    'value' => set_value('affiliation', $member->affiliation),
    'id'    => 'affiliation'
);

$aff_address = array(
    'class' => 'form-control ' . form_error('aff_address', ' ', ' '),
    'name'  => 'aff_address',
    'value' => set_value('aff_address', $member->aff_address),
    'id'    => 'aff_address',
    'rows'  => '3'
);

$active = array(
    'id'      => 'active',
    'name'    => 'active',
    'value'   => '1',
    'checked' => ($member->activated) ? TRUE : FALSE,
);

$chapter = array(
    ''               => '- - Select - -',
    'national'       => 'National',
    'northern luzon' => 'Northern Luzon',
    'visayas'        => 'Visayas',
    'bicol'          => 'Bicol',
    'mindanao'       => 'Mindanao'
);

$division = array(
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
);

$avatar_url = !empty($member->image)
    ? external_url() . 'uploads/member/' . $member->image
    : external_url() . 'uploads/member/default.png';
$full_name = trim(($member->title ? $member->title . ' ' : '') . ucwords($member->firstname) . ' ' . ucwords($member->lastname));
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column" style="background-color: #f8fafc;">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid psm-modern pb-4">
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<div class="psm-alert"><i class="fas fa-check-circle mr-2"></i>' . $message . '</div>';
        endif;
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<div class="psm-alert"><i class="fas fa-check-circle mr-2"></i>' . $members_msg . '</div>';
        endif;
        ?>

        <div class="psm-hero">
            <div class="psm-hero-identity">
                <img src="<?php echo $avatar_url; ?>" alt="Profile Photo" class="psm-avatar" />
                <div>
                    <h1 class="psm-hero-name"><?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?></h1>
                    <div class="psm-hero-meta">
                        <span class="psm-id-pill">
                            <span>PSM ID: <?php echo htmlspecialchars($member->gUID, ENT_QUOTES, 'UTF-8'); ?></span>
                            <button type="button" class="psm-id-copy" id="copy-psm-id" data-id="<?php echo htmlspecialchars($member->gUID, ENT_QUOTES, 'UTF-8'); ?>" title="Copy PSM ID">
                                <i class="far fa-copy"></i>
                            </button>
                        </span>
                        <?php if (!empty($member->activated)) : ?>
                            <span class="psm-status-pill is-active"><span class="psm-status-dot"></span>Active</span>
                        <?php else : ?>
                            <span class="psm-status-pill is-inactive"><span class="psm-status-dot"></span>Inactive</span>
                        <?php endif; ?>
                        <?php if (!empty($member->created)) : ?>
                            <span>Registered <?php echo date('M d, Y', strtotime($member->created)); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($member->last_login) && $member->last_login !== '0000-00-00') : ?>
                            <span>&middot; Last login <?php echo date('M d, Y', strtotime($member->last_login)); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                <?php echo anchor('members', '<i class="fas fa-arrow-left mr-1"></i> Back', 'class="psm-btn-ghost"'); ?>
                <button type="submit" form="member-edit-form" name="submit" value="Update" class="psm-btn-primary">
                    <i class="fas fa-save mr-1"></i> Save Changes
                </button>
            </div>
        </div>

        <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
        <?php echo form_hidden('cusername', $member->username); ?>
        <?php echo form_hidden('cemail', $member->email); ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="psm-card">
                    <div class="psm-card-header">
                        <h2 class="psm-card-title">Personal Information</h2>
                    </div>
                    <div class="psm-card-body">
                        <div class="form-row">
                            <div class="col-md-3 psm-field">
                                <label for="title" class="psm-label">Title</label>
                                <?php echo form_dropdown('title', $mtitle, $member->title, 'id="title" class="form-control"'); ?>
                            </div>
                            <div class="col-md-5 psm-field">
                                <label for="firstname" class="psm-label">First Name</label>
                                <?php echo form_input($firstname); ?>
                            </div>
                            <div class="col-md-4 psm-field">
                                <label for="lastname" class="psm-label">Last Name</label>
                                <?php echo form_input($lastname); ?>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-4 psm-field">
                                <label for="maiden" class="psm-label">Maiden Last Name</label>
                                <?php echo form_input($maiden); ?>
                            </div>
                            <div class="col-md-4 psm-field">
                                <label for="gender" class="psm-label">Gender</label>
                                <?php echo form_dropdown('gender', $gender, $member->gender, 'id="gender" class="form-control"'); ?>
                            </div>
                            <div class="col-md-4 psm-field">
                                <label for="nationality" class="psm-label">Nationality</label>
                                <?php echo form_dropdown('nationality', $countries, $member->nationality, 'id="nationality" class="form-control"'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="psm-card">
                    <div class="psm-card-header">
                        <h2 class="psm-card-title">Contact &amp; Affiliation</h2>
                    </div>
                    <div class="psm-card-body">
                        <div class="form-row">
                            <div class="col-md-6 psm-field">
                                <label for="email" class="psm-label">Email Address</label>
                                <?php echo form_input($email); ?>
                            </div>
                            <div class="col-md-6 psm-field">
                                <label for="mobile" class="psm-label">Mobile</label>
                                <?php echo form_input($mobile); ?>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 psm-field">
                                <label for="contact" class="psm-label">Contact Number</label>
                                <?php echo form_input($contact); ?>
                                <span class="psm-hint">Country code / Area code / Number (e.g. +63-2-123-4567)</span>
                            </div>
                            <div class="col-md-6 psm-field">
                                <label for="fax" class="psm-label">Fax</label>
                                <?php echo form_input($fax); ?>
                            </div>
                        </div>
                        <div class="psm-field">
                            <label for="address" class="psm-label">Address</label>
                            <?php echo form_textarea($address); ?>
                        </div>
                        <div class="psm-field">
                            <label for="affiliation" class="psm-label">Institution / Affiliation</label>
                            <?php echo form_input($affiliation); ?>
                        </div>
                        <div class="psm-field">
                            <label for="aff_address" class="psm-label">Institution / Affiliation Address</label>
                            <?php echo form_textarea($aff_address); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="psm-card">
                    <div class="psm-card-header">
                        <h2 class="psm-card-title">Membership &amp; Chapter</h2>
                    </div>
                    <div class="psm-card-body">
                        <div class="psm-field">
                            <label for="membership" class="psm-label">Membership Type</label>
                            <?php echo form_dropdown('membership', $membertype, $member->MSID, 'id="membership" class="form-control"'); ?>
                        </div>
                        <div class="psm-field">
                            <label for="chapter" class="psm-label">Chapter</label>
                            <?php echo form_dropdown('chapter', $chapter, $member->chapter, 'id="chapter" class="form-control"'); ?>
                        </div>
                        <div class="psm-field">
                            <label for="division" class="psm-label">Division</label>
                            <?php echo form_dropdown('division', $division, $member->division, 'id="division" class="form-control"'); ?>
                        </div>
                        <div class="psm-switch-row mt-3">
                            <div>
                                <div class="psm-label mb-0">Account Active</div>
                                <span class="psm-hint mt-0">Allow member to sign in</span>
                            </div>
                            <label class="psm-switch">
                                <?php echo form_checkbox($active); ?>
                                <span class="psm-switch-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="psm-card">
                    <div class="psm-card-header">
                        <h2 class="psm-card-title">Account &amp; Security</h2>
                    </div>
                    <div class="psm-card-body">
                        <div class="psm-field">
                            <label for="username" class="psm-label">Username</label>
                            <?php echo form_input($username); ?>
                        </div>
                        <div class="psm-field">
                            <label for="password" class="psm-label">New Password</label>
                            <?php echo form_password($password); ?>
                        </div>
                        <div class="psm-field">
                            <label for="cpassword" class="psm-label">Confirm Password</label>
                            <?php echo form_password($cpassword); ?>
                            <span class="psm-hint">Leave blank to keep the current password.</span>
                        </div>
                    </div>
                </div>

                <div class="psm-card">
                    <div class="psm-card-header">
                        <h2 class="psm-card-title">Profile Photo</h2>
                    </div>
                    <div class="psm-card-body">
                        <div class="d-flex align-items-center mb-3" style="gap: 0.85rem;">
                            <img src="<?php echo $avatar_url; ?>" alt="Current Photo" class="psm-avatar" style="width: 52px; height: 52px;" />
                            <div class="psm-hint mt-0">JPG, PNG, or GIF</div>
                        </div>
                        <?php
                        if ($this->authentication->get_error_message() === 'Invalid image file') :
                            echo '<div class="text-danger small mb-2">Invalid image file</div>';
                        endif;
                        echo form_upload($image);
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-2" style="gap: 0.5rem;">
            <?php echo anchor('members', 'Cancel', 'class="psm-btn-ghost"'); ?>
            <button type="submit" name="submit" value="Update" class="psm-btn-primary">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
        </div>

        <?php echo form_close(); ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var copyBtn = document.getElementById('copy-psm-id');
    if (copyBtn && navigator.clipboard) {
        copyBtn.addEventListener('click', function() {
            var id = copyBtn.getAttribute('data-id');
            navigator.clipboard.writeText(id).then(function() {
                copyBtn.innerHTML = '<i class="fas fa-check text-success"></i>';
                setTimeout(function() {
                    copyBtn.innerHTML = '<i class="far fa-copy"></i>';
                }, 1500);
            });
        });
    }
});
</script>
