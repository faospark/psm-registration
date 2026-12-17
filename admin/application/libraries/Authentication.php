<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

require_once('phpass-0.5/PasswordHash.php');

define('STATUS_ACTIVATED', '1');
define('STATUS_NOT_ACTIVATED', '1');

class Authentication {

    private $error = array();

    function __construct() {
        $this->ci = & get_instance();
        $this->ci->load->model('user_model', 'users');
    }

    /**
     * Login user on the site. Return TRUE if login is successful
     * (user exists and activated, password is correct), otherwise FALSE.
     *
     * @param	string	(username or email or both depending on settings in config file)
     * @param	string
     * @param	bool
     * @return	bool
     */
    function login($login, $password) {
        if (! is_null($user = $this->ci->users->get_user_by_username($login))) :
            $hasher = new PasswordHash(10, TRUE);
            if ($hasher->CheckPassword($password, $user->password)) :
                $this->ci->session->set_userdata(
                        array(
                            'UID' => $user->UID,
                            'username' => $user->username,
                            'fullname' => "$user->firstname $user->lastname",
                            'email' => $user->email,
                            'status' => (($user->activated == 1) ? STATUS_ACTIVATED : STATUS_NOT_ACTIVATED),
                            'access' => (($user->access == 1) ? 1 : 0)
                ));
                return TRUE;
            endif;
        endif;
        return FALSE;
    }

    /**
     * Logout user from the site
     *
     * @return	void
     */
    function logout() {
        $this->ci->session->unset_userdata(array('UID', 'username', 'fullname', 'email', 'status', 'access'));
        $this->ci->session->sess_destroy();
    }

    /**
     * Check if user logged in. Also test if user is activated or not.
     *
     * @param	bool
     * @return	bool
     */
    function is_logged_in($activated = TRUE) {
        return ($this->ci->session->userdata('status') == (1)) ? TRUE : FALSE;
    }

    /**
     * Check if user access level is Super Admin.
     *
     * @param	bool
     * @return	bool
     */
    function access_level() {
        return $this->ci->session->userdata('access');
    }

    /**
     * Get user_id
     *
     * @return	string
     */
    function get_user_id() {
        return $this->ci->session->userdata('UID');
    }

    /**
     * Get username
     *
     * @return	string
     */
    function get_username() {
        return $this->ci->session->userdata('username');
    }

    /**
     * Get username
     *
     * @return	string
     */
    function get_fullname() {
        return $this->ci->session->userdata('fullname');
    }

    /**
     * Create new user on the site and return some data about it:
     * user_id, username, password, email, new_email_key (if any).
     *
     * @param	string
     * @param	string
     * @param	string
     * @param	bool
     * @return	array
     */
    function create_user($userdata) {
        if ((strlen($userdata['username']) > 0) AND !$this->ci->users->is_username_available($userdata['username'])) {
            $this->error = 'Username already exist!';
        } elseif (!$this->ci->users->is_email_available($userdata['email'])) {
            $this->error = 'Email address already exist!';
        } else {
            if ($this->validateImage()) :
                $valid = FALSE;
            endif;
            // Hash password using phpass
            $hasher = new PasswordHash(10, TRUE);
            $hashed_password = $hasher->HashPassword($userdata['password']);
            $userdata['password'] = $hashed_password;

            return $this->ci->users->create_user($userdata);
        }
        return NULL;
    }
    
    /**
     * Create new user on the site and return some data about it:
     * user_id, username, password, email, new_email_key (if any).
     *
     * @param	string
     * @param	string
     * @param	string
     * @param	bool
     * @return	array
     */
    function createMember($memberdata) {
        $this->ci->load->model('member_model', 'members');
        if ((strlen($memberdata['username']) > 0) AND !$this->ci->members->is_username_available($memberdata['username'])) {
            $this->error = 'Member\'s Username already exist!';
        } elseif (!$this->ci->members->is_email_available($memberdata['email'])) {
            $this->error = 'Email address already exist!';
        } else {
            if ($this->validateImage()) :
                return NULL;
            endif;
            // Hash password using phpass
            $hasher = new PasswordHash(10, TRUE);
            $hashed_password = $hasher->HashPassword($memberdata['password']);
            $memberdata['password'] = $hashed_password;

            return $this->ci->members->create_member($memberdata);
        }
        return NULL;
    }
    
    function validateImage(){
        if ($_FILES['image']['size'] > 0) :
            $allowedExts = array("gif", "jpeg", "jpg", "png");
            $temp = explode(".", $_FILES["image"]["name"]);
            $extension = end($temp);
            if ((($_FILES["image"]["type"] == "image/gif") || ($_FILES["image"]["type"] == "image/jpeg") || ($_FILES["image"]["type"] == "image/jpg") || ($_FILES["image"]["type"] == "image/pjpeg") || ($_FILES["image"]["type"] == "image/x-png") || ($_FILES["image"]["type"] == "image/png")) && in_array($extension, $allowedExts)) {
                if ($_FILES["image"]["error"] > 0) {
                    $this->error = $_FILES["file"]["error"];
                    return true;
                }
            } else {
                $this->error = "Invalid image file";
                return true;
            }
        endif;
        return false;
    }

    /**
     * Check if username available for registering.
     * Can be called for instant form validation.
     *
     * @param	string
     * @return	bool
     */
    function is_username_available($username) {
        return ((strlen($username) > 0) AND $this->ci->users->is_username_available($username));
    }

    /**
     * Check if email available for registering.
     * Can be called for instant form validation.
     *
     * @param	string
     * @return	bool
     */
    function is_email_available($email) {
        return ((strlen($email) > 0) AND $this->ci->users->is_email_available($email));
    }
    
    /**
     * Check if email available for registering.
     * Can be called for instant form validation.
     *
     * @param	string
     * @return	bool
     */
    function is_email_exist($email) {
        return ((strlen($email) > 0) AND $this->ci->users->is_email_exist($email));
    }

    function update_user($UID, $firstname, $lastname, $email, $cemail, $address, $contact, $active, $username, $cusername, $password) {
        $valid = TRUE;
        
        if ($cusername != $username ) :
            if ((strlen($username) > 0) AND !$this->ci->users->is_username_available($username)) :
                $this->error = 'Username already exist!';
                $valid = FALSE;
            endif;
        endif;
        
        if ($cemail != $email) :
            if (!$this->ci->users->is_email_available($email)) :
                $this->error = 'Email address already exist!';
                $valid = FALSE;
            endif;
        endif;
        
        if ($this->validateImage()) :
            $valid = FALSE;
        endif;
        
        if ($valid) :
            $data = array(
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'address' => $address,
                'contact' => $contact,
                'activated' => $active,
                /*'usertype' => $usertype,*/
                'username' => $username,
                'last_ip' => $this->ci->input->ip_address(),
            );

            // Hash password using phpass
            if ($password):
                $hasher = new PasswordHash(10, TRUE);
                $hashed_password = $hasher->HashPassword($password);
                $data['password'] = $hashed_password;
            endif;

            return $this->ci->users->update_user($data, $UID);
            
        endif; 
        return NULL;
    }
    
    function updateMember($UID, $cemail, $cusername, $password, $memberdata) {
        $this->ci->load->model('member_model', 'members');
        $valid = TRUE;
        
        if ($cusername != $memberdata['username']) :
            if ((strlen($memberdata['username']) > 0) AND !$this->ci->members->is_username_available($memberdata['username'])) :
                $this->error = 'Member\'s username already exist!';
                $valid = FALSE;
            endif;
        endif;
        
        if ($cemail != $memberdata['email']) :
            if (!$this->ci->members->is_email_available($memberdata['email'])) :
                $this->error = 'Email address already exist!';
                $valid = FALSE;
            endif;
        endif;
        
        if ($this->validateImage()) :
            $valid = FALSE;
        endif;
        
        if ($valid) :
            // Hash password using phpass
            if ($password):
                $hasher = new PasswordHash(10, TRUE);
                $hashed_password = $hasher->HashPassword($password);
                $memberdata['password'] = $hashed_password;
            endif;

            return $this->ci->members->updateMember($UID, $memberdata);
            
        endif; 
        return $valid;
    }

    /**
     * Change email for activation and return some data about user:
     * user_id, username, email, new_email_key.
     * Can be called for not activated users only.
     *
     * @param	string
     * @return	array
     */
    function change_email($email) {
        $UID = $this->ci->session->userdata('UID');

        if (!is_null($user = $this->ci->users->get_user_by_id($UID, FALSE))) {

            $data = array(
                'UID' => $UID,
                'username' => $user->username,
                'email' => $email,
            );
            if (strtolower($user->email) == strtolower($email)) {  // leave activation key as is
                $data['new_email_key'] = $user->new_email_key;
                return $data;
            } elseif ($this->ci->users->is_email_available($email)) {
                $data['new_email_key'] = md5(rand() . microtime());
                $this->ci->users->set_new_email($UID, $email, $data['new_email_key'], FALSE);
                return $data;
            } else {
                $this->error = array('email' => 'auth_email_in_use');
            }
        }
        return NULL;
    }

    /**
     * Activate user using given key
     *
     * @param	string
     * @param	string
     * @param	bool
     * @return	bool
     */
    function activate_user($user_id, $activation_key, $activate_by_email = TRUE) {
        $this->ci->users->purge_na($this->ci->config->item('email_activation_expire', 'tank_auth'));

        if ((strlen($user_id) > 0) AND (strlen($activation_key) > 0)) {
            return $this->ci->users->activate_user($user_id, $activation_key, $activate_by_email);
        }
        return FALSE;
    }

    /**
     * Set new password key for user and return some data about user:
     * user_id, username, email, new_pass_key.
     * The password key can be used to verify user when resetting his/her password.
     *
     * @param	string
     * @return	array
     */
    function forgot_password($login) {
        if (strlen($login) > 0) {
            if (!is_null($user = $this->ci->users->get_user_by_login($login))) {

                $data = array(
                    'UID' => $user->UID,
                    'username' => $user->username,
                    'email' => $user->email,
                    'new_pass_key' => md5(rand() . microtime()),
                );

                $this->ci->users->set_password_key($user->UID, $data['new_pass_key']);
                return $data;
            } else {
                $this->error = array('login' => 'auth_incorrect_email_or_username');
            }
        }
        return NULL;
    }

    /**
     * Check if given password key is valid and user is authenticated.
     *
     * @param	string
     * @param	string
     * @return	bool
     */
    function can_reset_password($user_id, $new_pass_key) {
        if ((strlen($user_id) > 0) AND (strlen($new_pass_key) > 0)) {
            return $this->ci->users->can_reset_password(
                            $user_id, $new_pass_key, $this->ci->config->item('forgot_password_expire', 'tank_auth'));
        }
        return FALSE;
    }

    /**
     * Replace user password (forgotten) with a new one (set by user)
     * and return some data about it: user_id, username, new_password, email.
     *
     * @param	string
     * @param	string
     * @return	bool
     */
    function reset_password($UID, $password) {
        if ((strlen($UID) > 0) AND (strlen($password) > 0)) {

            if (!is_null($user = $this->ci->users->get_user_by_id($UID))) {

                // Hash password using phpass
                $hasher = new PasswordHash(10,TRUE);
                $hashed_password = $hasher->HashPassword($password);

                if ($this->ci->users->reset_password($UID, $hashed_password)) { // success
                    // Clear all user's autologins
//                    $this->ci->load->model('tank_auth/user_autologin');
//                    $this->ci->user_autologin->clear($user->id);
                    return TRUE;
//                    return array(
//                        'user_id' => $user_id,
//                        'username' => $user->username,
//                        'email' => $user->email,
//                        'new_password' => $new_password,
//                    );
                }
            }
        }
        return NULL;
    }

    /**
     * Change user password (only when user is logged in)
     *
     * @param	string
     * @param	string
     * @return	bool
     */
    function change_password($old_pass, $new_pass) {
        $user_id = $this->ci->session->userdata('user_id');

        if (!is_null($user = $this->ci->users->get_user_by_id($user_id, TRUE))) {

            // Check if old password correct
            $hasher = new PasswordHash(
                            $this->ci->config->item('phpass_hash_strength', 'tank_auth'),
                            $this->ci->config->item('phpass_hash_portable', 'tank_auth'));
            if ($hasher->CheckPassword($old_pass, $user->password)) {   // success
                // Hash new password using phpass
                $hashed_password = $hasher->HashPassword($new_pass);

                // Replace old password with new one
                $this->ci->users->change_password($user_id, $hashed_password);
                return TRUE;
            } else {               // fail
                $this->error = array('old_password' => 'auth_incorrect_password');
            }
        }
        return FALSE;
    }

    /**
     * Change user email (only when user is logged in) and return some data about user:
     * user_id, username, new_email, new_email_key.
     * The new email cannot be used for login or notification before it is activated.
     *
     * @param	string
     * @param	string
     * @return	array
     */
    function set_new_email($new_email, $password) {
        $user_id = $this->ci->session->userdata('user_id');

        if (!is_null($user = $this->ci->users->get_user_by_id($user_id, TRUE))) {

            // Check if password correct
            $hasher = new PasswordHash(10, TRUE);
            if ($hasher->CheckPassword($password, $user->password)) {   // success
                $data = array(
                    'user_id' => $user_id,
                    'username' => $user->username,
                    'new_email' => $new_email,
                );

                if ($user->email == $new_email) {
                    $this->error = array('email' => 'auth_current_email');
                } elseif ($user->new_email == $new_email) {  // leave email key as is
                    $data['new_email_key'] = $user->new_email_key;
                    return $data;
                } elseif ($this->ci->users->is_email_available($new_email)) {
                    $data['new_email_key'] = md5(rand() . microtime());
                    $this->ci->users->set_new_email($user_id, $new_email, $data['new_email_key'], TRUE);
                    return $data;
                } else {
                    $this->error = array('email' => 'auth_email_in_use');
                }
            } else {               // fail
                $this->error = array('password' => 'auth_incorrect_password');
            }
        }
        return NULL;
    }

    /**
     * Activate new email, if email activation key is valid.
     *
     * @param	string
     * @param	string
     * @return	bool
     */
    function activate_new_email($user_id, $new_email_key) {
        if ((strlen($user_id) > 0) AND (strlen($new_email_key) > 0)) {
            return $this->ci->users->activate_new_email(
                            $user_id, $new_email_key);
        }
        return FALSE;
    }

    /**
     * Delete user from the site (only when user is logged in)
     *
     * @param	string
     * @return	bool
     */
    function delete_user($UID) {
        if (!is_null($user = $this->ci->users->get_user_by_id($UID))) {
            if (!$user->access == 1) :
                $this->ci->users->delete_user($UID);
                return TRUE;
            else :
                return FALSE;
            endif;
        }
        return FALSE;
    }

    /**
     * Get error message.
     * Can be invoked after any failed operation such as login or register.
     *
     * @return	string
     */
    function get_error_message() {
        return $this->error;
    }

    /**
     * Save data for user's autologin
     *
     * @param	int
     * @return	bool
     */
    private function create_autologin($user_id) {
        $this->ci->load->helper('cookie');
        $key = substr(md5(uniqid(rand() . get_cookie($this->ci->config->item('sess_cookie_name')))), 0, 16);

        $this->ci->load->model('tank_auth/user_autologin');
        $this->ci->user_autologin->purge($user_id);

        if ($this->ci->user_autologin->set($user_id, md5($key))) {
            set_cookie(array(
                'name' => $this->ci->config->item('autologin_cookie_name', 'tank_auth'),
                'value' => serialize(array('user_id' => $user_id, 'key' => $key)),
                'expire' => $this->ci->config->item('autologin_cookie_life', 'tank_auth'),
            ));
            return TRUE;
        }
        return FALSE;
    }

    /**
     * Clear user's autologin data
     *
     * @return	void
     */
    private function delete_autologin() {
        $this->ci->load->helper('cookie');
        if ($cookie = get_cookie($this->ci->config->item('autologin_cookie_name', 'tank_auth'), TRUE)) {

            $data = unserialize($cookie);

            $this->ci->load->model('tank_auth/user_autologin');
            $this->ci->user_autologin->delete($data['user_id'], md5($data['key']));

            delete_cookie($this->ci->config->item('autologin_cookie_name', 'tank_auth'));
        }
    }

    /**
     * Login user automatically if he/she provides correct autologin verification
     *
     * @return	void
     */
    private function autologin() {
        if (!$this->is_logged_in() AND !$this->is_logged_in(FALSE)) {   // not logged in (as any user)
            $this->ci->load->helper('cookie');
            if ($cookie = get_cookie($this->ci->config->item('autologin_cookie_name', 'tank_auth'), TRUE)) {

                $data = unserialize($cookie);

                if (isset($data['key']) AND isset($data['user_id'])) {

                    $this->ci->load->model('tank_auth/user_autologin');
                    if (!is_null($user = $this->ci->user_autologin->get($data['user_id'], md5($data['key'])))) {

                        // Login user
                        $this->ci->session->set_userdata(array(
                            'user_id' => $user->id,
                            'username' => $user->username,
                            'status' => STATUS_ACTIVATED,
                        ));

                        // Renew users cookie to prevent it from expiring
                        set_cookie(array(
                            'name' => $this->ci->config->item('autologin_cookie_name', 'tank_auth'),
                            'value' => $cookie,
                            'expire' => $this->ci->config->item('autologin_cookie_life', 'tank_auth'),
                        ));

                        $this->ci->users->update_login_info(
                                $user->id, $this->ci->config->item('login_record_ip', 'tank_auth'), $this->ci->config->item('login_record_time', 'tank_auth'));
                        return TRUE;
                    }
                }
            }
        }
        return FALSE;
    }

    /**
     * Check if login attempts exceeded max login attempts (specified in config)
     *
     * @param	string
     * @return	bool
     */
    function is_max_login_attempts_exceeded($login) {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            $this->ci->load->model('tank_auth/login_attempts');
            return $this->ci->login_attempts->get_attempts_num($this->ci->input->ip_address(), $login)
                    >= $this->ci->config->item('login_max_attempts', 'tank_auth');
        }
        return FALSE;
    }

    /**
     * Increase number of attempts for given IP-address and login
     * (if attempts to login is being counted)
     *
     * @param	string
     * @return	void
     */
    private function increase_login_attempt($login) {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            if (!$this->is_max_login_attempts_exceeded($login)) {
                $this->ci->load->model('tank_auth/login_attempts');
                $this->ci->login_attempts->increase_attempt($this->ci->input->ip_address(), $login);
            }
        }
    }

    /**
     * Clear all attempt records for given IP-address and login
     * (if attempts to login is being counted)
     *
     * @param	string
     * @return	void
     */
    private function clear_login_attempts($login) {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            $this->ci->load->model('tank_auth/login_attempts');
            $this->ci->login_attempts->clear_attempts(
                    $this->ci->input->ip_address(), $login, $this->ci->config->item('login_attempt_expire', 'tank_auth'));
        }
    }

    function getCountries(){
        $countries = array(
            ''   => '- - Select - -',
            'AF' => 'Afghanistan',
            'AX' => 'Aland Islands',
            'AL' => 'Albania',
            'DZ' => 'Algeria',
            'AS' => 'American Samoa',
            'AD' => 'Andorra',
            'AO' => 'Angola',
            'AI' => 'Anguilla',
            'AQ' => 'Antarctica',
            'AG' => 'Antigua And Barbuda',
            'AR' => 'Argentina',
            'AM' => 'Armenia',
            'AW' => 'Aruba',
            'AU' => 'Australia',
            'AT' => 'Austria',
            'AZ' => 'Azerbaijan',
            'BS' => 'Bahamas',
            'BH' => 'Bahrain',
            'BD' => 'Bangladesh',
            'BB' => 'Barbados',
            'BY' => 'Belarus',
            'BE' => 'Belgium',
            'BZ' => 'Belize',
            'BJ' => 'Benin',
            'BM' => 'Bermuda',
            'BT' => 'Bhutan',
            'BO' => 'Bolivia',
            'BA' => 'Bosnia And Herzegovina',
            'BW' => 'Botswana',
            'BV' => 'Bouvet Island',
            'BR' => 'Brazil',
            'IO' => 'British Indian Ocean Territory',
            'BN' => 'Brunei Darussalam',
            'BG' => 'Bulgaria',
            'BF' => 'Burkina Faso',
            'BI' => 'Burundi',
            'KH' => 'Cambodia',
            'CM' => 'Cameroon',
            'CA' => 'Canada',
            'CV' => 'Cape Verde',
            'KY' => 'Cayman Islands',
            'CF' => 'Central African Republic',
            'TD' => 'Chad',
            'CL' => 'Chile',
            'CN' => 'China',
            'CX' => 'Christmas Island',
            'CC' => 'Cocos (Keeling) Islands',
            'CO' => 'Colombia',
            'KM' => 'Comoros',
            'CG' => 'Congo',
            'CD' => 'Congo, Democratic Republic',
            'CK' => 'Cook Islands',
            'CR' => 'Costa Rica',
            'CI' => 'Cote D\'Ivoire',
            'HR' => 'Croatia',
            'CU' => 'Cuba',
            'CY' => 'Cyprus',
            'CZ' => 'Czech Republic',
            'DK' => 'Denmark',
            'DJ' => 'Djibouti',
            'DM' => 'Dominica',
            'DO' => 'Dominican Republic',
            'EC' => 'Ecuador',
            'EG' => 'Egypt',
            'SV' => 'El Salvador',
            'GQ' => 'Equatorial Guinea',
            'ER' => 'Eritrea',
            'EE' => 'Estonia',
            'ET' => 'Ethiopia',
            'FK' => 'Falkland Islands (Malvinas)',
            'FO' => 'Faroe Islands',
            'FJ' => 'Fiji',
            'FI' => 'Finland',
            'FR' => 'France',
            'GF' => 'French Guiana',
            'PF' => 'French Polynesia',
            'TF' => 'French Southern Territories',
            'GA' => 'Gabon',
            'GM' => 'Gambia',
            'GE' => 'Georgia',
            'DE' => 'Germany',
            'GH' => 'Ghana',
            'GI' => 'Gibraltar',
            'GR' => 'Greece',
            'GL' => 'Greenland',
            'GD' => 'Grenada',
            'GP' => 'Guadeloupe',
            'GU' => 'Guam',
            'GT' => 'Guatemala',
            'GG' => 'Guernsey',
            'GN' => 'Guinea',
            'GW' => 'Guinea-Bissau',
            'GY' => 'Guyana',
            'HT' => 'Haiti',
            'HM' => 'Heard Island & Mcdonald Islands',
            'VA' => 'Holy See (Vatican City State)',
            'HN' => 'Honduras',
            'HK' => 'Hong Kong',
            'HU' => 'Hungary',
            'IS' => 'Iceland',
            'IN' => 'India',
            'ID' => 'Indonesia',
            'IR' => 'Iran, Islamic Republic Of',
            'IQ' => 'Iraq',
            'IE' => 'Ireland',
            'IM' => 'Isle Of Man',
            'IL' => 'Israel',
            'IT' => 'Italy',
            'JM' => 'Jamaica',
            'JP' => 'Japan',
            'JE' => 'Jersey',
            'JO' => 'Jordan',
            'KZ' => 'Kazakhstan',
            'KE' => 'Kenya',
            'KI' => 'Kiribati',
            'KR' => 'Korea',
            'KW' => 'Kuwait',
            'KG' => 'Kyrgyzstan',
            'LA' => 'Lao People\'s Democratic Republic',
            'LV' => 'Latvia',
            'LB' => 'Lebanon',
            'LS' => 'Lesotho',
            'LR' => 'Liberia',
            'LY' => 'Libyan Arab Jamahiriya',
            'LI' => 'Liechtenstein',
            'LT' => 'Lithuania',
            'LU' => 'Luxembourg',
            'MO' => 'Macao',
            'MK' => 'Macedonia',
            'MG' => 'Madagascar',
            'MW' => 'Malawi',
            'MY' => 'Malaysia',
            'MV' => 'Maldives',
            'ML' => 'Mali',
            'MT' => 'Malta',
            'MH' => 'Marshall Islands',
            'MQ' => 'Martinique',
            'MR' => 'Mauritania',
            'MU' => 'Mauritius',
            'YT' => 'Mayotte',
            'MX' => 'Mexico',
            'FM' => 'Micronesia, Federated States Of',
            'MD' => 'Moldova',
            'MC' => 'Monaco',
            'MN' => 'Mongolia',
            'ME' => 'Montenegro',
            'MS' => 'Montserrat',
            'MA' => 'Morocco',
            'MZ' => 'Mozambique',
            'MM' => 'Myanmar',
            'NA' => 'Namibia',
            'NR' => 'Nauru',
            'NP' => 'Nepal',
            'NL' => 'Netherlands',
            'AN' => 'Netherlands Antilles',
            'NC' => 'New Caledonia',
            'NZ' => 'New Zealand',
            'NI' => 'Nicaragua',
            'NE' => 'Niger',
            'NG' => 'Nigeria',
            'NU' => 'Niue',
            'NF' => 'Norfolk Island',
            'MP' => 'Northern Mariana Islands',
            'NO' => 'Norway',
            'OM' => 'Oman',
            'PK' => 'Pakistan',
            'PW' => 'Palau',
            'PS' => 'Palestinian Territory, Occupied',
            'PA' => 'Panama',
            'PG' => 'Papua New Guinea',
            'PY' => 'Paraguay',
            'PE' => 'Peru',
            'PH' => 'Philippines',
            'PN' => 'Pitcairn',
            'PL' => 'Poland',
            'PT' => 'Portugal',
            'PR' => 'Puerto Rico',
            'QA' => 'Qatar',
            'RE' => 'Reunion',
            'RO' => 'Romania',
            'RU' => 'Russian Federation',
            'RW' => 'Rwanda',
            'BL' => 'Saint Barthelemy',
            'SH' => 'Saint Helena',
            'KN' => 'Saint Kitts And Nevis',
            'LC' => 'Saint Lucia',
            'MF' => 'Saint Martin',
            'PM' => 'Saint Pierre And Miquelon',
            'VC' => 'Saint Vincent And Grenadines',
            'WS' => 'Samoa',
            'SM' => 'San Marino',
            'ST' => 'Sao Tome And Principe',
            'SA' => 'Saudi Arabia',
            'SN' => 'Senegal',
            'RS' => 'Serbia',
            'SC' => 'Seychelles',
            'SL' => 'Sierra Leone',
            'SG' => 'Singapore',
            'SK' => 'Slovakia',
            'SI' => 'Slovenia',
            'SB' => 'Solomon Islands',
            'SO' => 'Somalia',
            'ZA' => 'South Africa',
            'GS' => 'South Georgia And Sandwich Isl.',
            'ES' => 'Spain',
            'LK' => 'Sri Lanka',
            'SD' => 'Sudan',
            'SR' => 'Suriname',
            'SJ' => 'Svalbard And Jan Mayen',
            'SZ' => 'Swaziland',
            'SE' => 'Sweden',
            'CH' => 'Switzerland',
            'SY' => 'Syrian Arab Republic',
            'TW' => 'Taiwan',
            'TJ' => 'Tajikistan',
            'TZ' => 'Tanzania',
            'TH' => 'Thailand',
            'TL' => 'Timor-Leste',
            'TG' => 'Togo',
            'TK' => 'Tokelau',
            'TO' => 'Tonga',
            'TT' => 'Trinidad And Tobago',
            'TN' => 'Tunisia',
            'TR' => 'Turkey',
            'TM' => 'Turkmenistan',
            'TC' => 'Turks And Caicos Islands',
            'TV' => 'Tuvalu',
            'UG' => 'Uganda',
            'UA' => 'Ukraine',
            'AE' => 'United Arab Emirates',
            'GB' => 'United Kingdom',
            'US' => 'United States',
            'UM' => 'United States Outlying Islands',
            'UY' => 'Uruguay',
            'UZ' => 'Uzbekistan',
            'VU' => 'Vanuatu',
            'VE' => 'Venezuela',
            'VN' => 'Viet Nam',
            'VG' => 'Virgin Islands, British',
            'VI' => 'Virgin Islands, U.S.',
            'WF' => 'Wallis And Futuna',
            'EH' => 'Western Sahara',
            'YE' => 'Yemen',
            'ZM' => 'Zambia',
            'ZW' => 'Zimbabwe',
        );
        return $countries;
    }
}

/* End of file Tank_auth.php */
/* Location: ./application/libraries/Tank_auth.php */