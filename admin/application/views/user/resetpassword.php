<?php
$password = array(
    'class' => (trim(form_error('password', 'alert alert-danger alert-dismissible fade in ', ' '))) ? "req-box" : "",
    'name' => 'password',
    'placeholder' => 'Password',
    'value' => set_value('password'),
);
$cpassword = array(
    'class' => (trim(form_error('confirm_password', ' ', ' '))) ? "req-box" : "",
    'name' => 'confirm_password',
    'placeholder' => 'Confirm Password',
    'value' => set_value('confirm_password'),
);
?>
<div id="form-login">
    <div class="logo-wrap">
        <img src="<?php echo external_url(); ?>images/admin/logo.png" />
    </div>
    <?php echo form_open($this->uri->uri_string(), 'class="form"'); ?>
    <?php
    $login_msg = $this->session->flashdata('login_error');
    $err = $this->session->flashdata('err');
    if ((trim(form_error('login', ' ', ' ')) == 'err')):
        echo '<p class="msg error">Invalid username or password!</p>';
    elseif ($login_msg) :
        echo '<p class="msg ' .(($err)? 'error' : 'success'). '">'.$login_msg.'</p>';
    endif;
    ?>
    <div>
        <label>Email address:</label>
        <p class="mtop5 cbtm"><?php echo $username; ?></p>
    </div>

    <div>
        <label>New Password</label>
        <?php echo form_password($password); ?>
        <?php echo (trim(form_error('password', ' ', ' ')) !== 'req-box') ? form_error('password', ' ', ' ') : ""; ?>
    </div>
    <div>
        <label>Confirm Password</label>
        <?php echo form_password($cpassword); ?>
        <?php echo (trim(form_error('confirm_password', ' ', ' ')) !== 'req-box') ? form_error('confirm_password', ' ', ' ') : ""; ?>
    </div>
    <input type="submit" name="submit" value="Reset Password">
    </form>
</div>
