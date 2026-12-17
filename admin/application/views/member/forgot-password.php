<?php
$email = array(
    'class' => form_error('email', ' ', ' '),
    'name' => 'email',
    'value' => set_value('email'),
);
?>
<div id="form-login">
    <div class="logo-wrap">
        <img src="<?php echo external_url(); ?>images/admin/logo.png" />
    </div>
    <?php echo form_open($this->uri->uri_string(), 'class="form"'); ?>
    <?php
    $login_msg = $this->session->flashdata('login_error');
    if ((trim(form_error('email', ' ', ' ')) == 'err')):
        echo '<p class="msg error">Invalid Email Address!</p>';
    elseif ($login_msg) :
        echo '<p class="msg error">' . $login_msg . '</p>';
    endif;
    ?>
    <div>
        <label for="email">Email Address</label>
        <?php echo form_input($email); ?>
    </div>
    <input type="submit" name="submit" value="Reset Password">
    <?php echo anchor('login', 'Back to Login', 'style="border: 1px solid red;"'); ?>
    </form>
</div>
<p class="login-footer">&COPY; <?php echo date("Y"); ?> Administrator | </p>