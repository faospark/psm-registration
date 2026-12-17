<?php $s1 = $this->uri->segment(1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Philsocmicro Online Dashboard">
    <meta name="author" content="Philsocmicro Admin">
    <title><?php echo $title; ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo external_url(); ?>assets/img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo external_url(); ?>assets/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo external_url(); ?>assets/img/favicon-16x16.png">
    <link rel="manifest" href="<?php echo external_url(); ?>assets/img/site.webmanifest">
    <link rel="mask-icon" href="<?php echo external_url(); ?>assets/img/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://www.google-analytics.com">
    <script>
        if (!(window.fetch && window.Promise && [].includes && Object.assign && window.Map)) {
            document.write('<script src="https://polyfill.io/v3/polyfill.min.js?features=IntersectionObserver%2ClocalStorage%2Cfetch%2CrequestAnimationFrame%2C%7Ehtml5-elements"></scr' + 'ipt>')
        }
    </script>
    <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/fontawesome/js/all.min.js' as='script'/>
    <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/pace/pace.min.js' as='script'/>
    <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js' as='script'/>
    <link rel="preload" href="<?php echo external_url(); ?>assets/css/sb-admin-2.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/css/sb-admin-2.min.css">
    </noscript>
    <link rel="preload" href="<?php echo external_url(); ?>assets/css/m-admin.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/css/m-admin.css">
    </noscript>
    <?php if (($s1 == '') || ($s1 == 'login') || ($s1 == 'sign-up') || ($s1 == 'forgot-password') || ($s1 == 'reset-password')) : ?>
        <link rel="preload" href="<?php echo external_url(); ?>assets/vendor/slick/slick.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/slick/slick.css"></noscript>
        <link rel="preload" href="<?php echo external_url(); ?>assets/vendor/slick/slick-theme.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/slick/slick-theme.css"></noscript>
        <style type="text/css">
            body {
                background-color: #2b4284;
                background-image: linear-gradient(180deg, #033a1e 10%, #126673 100%);
                background-size: cover;
            }

        </style>
    <?php else : ?>
        <link rel="preload" href="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.css"></noscript>
        <link rel="preload" href="<?php echo external_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.css"></noscript>
        <link rel="preload" href="<?php echo external_url(); ?>assets/vendor/responsive-table/css/responsive.bootstrap4.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/responsive-table/css/responsive.bootstrap4.min.css"></noscript>
        <style type="text/css">
            body {
                background-color: #2b4284;
                background-image: linear-gradient(180deg, #033a1e 10%, #126673 100%);
                background-size: cover;
            }
            .sidebar{
                background-image: linear-gradient(180deg, #0e93a0 10%, #227dbe 100%);
                background-size: cover;
            }
            .stylebg::before {
                background-color: #348892;
            }
        </style>
    <?php endif; ?>
    <script> (function (w) {"use strict";if (!w.loadCSS) {w.loadCSS = function () {};}var rp = loadCSS.relpreload = {};rp.support = (function () {var ret;try {ret = w.document.createElement("link").relList.supports("preload");} catch (e) {ret = false;}return function () {return ret;};})();rp.bindMediaToggle = function (link) {var finalMedia = link.media || "all";function enableStylesheet() {link.media = finalMedia;}/* bind load handlers to enable media*/if (link.addEventListener) {link.addEventListener("load", enableStylesheet);} else if (link.attachEvent) {link.attachEvent("onload", enableStylesheet);}setTimeout(function () {link.rel = "stylesheet";link.media = "only x";});setTimeout(enableStylesheet, 3000);};rp.poly = function () {if (rp.support()) {return;}var links = w.document.getElementsByTagName("link");for (var i = 0; i < links.length; i++) {var link = links[i];if (link.rel === "preload" && link.getAttribute("as") === "style" && !link.getAttribute("data-loadcss")) {/* prevent rerunning on link*/link.setAttribute("data-loadcss", true);rp.bindMediaToggle(link);}}};if (!rp.support()) {rp.poly();var run = w.setInterval(rp.poly, 500);if (w.addEventListener) {w.addEventListener("load", function () {rp.poly();w.clearInterval(run);});} else if (w.attachEvent) {w.attachEvent("onload", function () {rp.poly();w.clearInterval(run);});}}/* commonjs*/if (typeof exports !== "undefined") {exports.loadCSS = loadCSS;} else {w.loadCSS = loadCSS;}}(typeof global !== "undefined" ? global : this));</script>
    <script async src="<?php echo external_url(); ?>assets/vendor/fontawesome/js/all.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/lozadjs/lozad.min.js"></script>
    <script async src="<?php echo external_url(); ?>assets/vendor/pace/pace.min.js"></script>
    <?php if (($s1 === 'activities')) : ?>
        <script src="<?php echo external_url(); ?>assets/vendor/scrollrevealjs/scrollreveal.min.js"></script>
    <?php endif; ?>
    <!--[if lt IE 9]>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js" integrity="sha256-3Jy/GbSLrg0o9y5Z5n1uw0qxZECH7C6OQpVBgNFYa0g=" crossorigin="anonymous"></script>
    <![endif]-->
</head>
<?php if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $_SERVER['REMOTE_ADDR'] = $_SERVER['HTTP_CF_CONNECTING_IP'];
}
?>
<body class="page-top">
<?php $s1 = $this->uri->segment(1); ?>
<?php if (($s1 == '') || ($s1 === 'login') || ($s1 === 'sign-up') || ($s1 === 'forgot-password') || ($s1 === 'reset-password')) : ?>
<div class="container">
<?php else : ?>
<div id="wrapper">
<?php endif; ?>
    