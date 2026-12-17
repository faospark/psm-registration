<?php
/**
 * Created by IntelliJ IDEA.
 * User: acswebdev
 * Date: 5/11/15
 * Time: 10:54 AM
 */

class pdf {

    function __construct() {
        $CI = & get_instance();
        log_message('Debug', 'mPDF class is loaded.');
    }

    function load($param = NULL) {
        include_once ('mpdf/mpdf.php');

        if ($param == NULL) :
            $param = '"en-GB-x","A4","","",10,10,10,10,6,3';
        endif;

        return new mPDF($param);
    }
}