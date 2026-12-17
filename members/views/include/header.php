<?php $s1 = $this->uri->segment(1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex" >
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Philsocmicro Online Dashboard">
    <meta name="author" content="Philsocmicro">
    <title><?php echo $title; ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo external_url(); ?>assets/img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo external_url(); ?>assets/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo external_url(); ?>assets/img/favicon-16x16.png">
    <link rel="manifest" href="<?php echo external_url(); ?>assets/img/site.webmanifest">
    <link rel="mask-icon" href="<?php echo external_url(); ?>assets/img/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://www.googletagmanager.com/">
    <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/fontawesome/js/all.min.js' as='script' />
    <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/pace/pace.min.js' as='script' />
    <!-- <link rel='preload' href='<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js' as='script' /> -->
    <link rel='preload' href='<?php echo external_url(); ?>assets/js/jquery-3.6.3.min.js' as='script' />
    <!-- <link rel="stylesheet" href="<?php echo external_url(); ?>assets/css/sb-admin-2.min.css">
    <link rel="stylesheet" href="<?php echo external_url(); ?>assets/css/m-admin.css">
     -->
     <style>
     <?php echo file_get_contents("assets/css/sb-admin-2.min.css");?>
     <?php echo file_get_contents("assets/css/m-admin.css");?>
 
 </style>
    <script defer src="https://www.googletagmanager.com/gtag/js?id=G-ZBQJ73EGD4"></script>
	<script type="module">window.dataLayer = window.dataLayer || []; function gtag() { dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', 'G-ZBQJ73EGD4');</script>
    <?php if (($s1 == '') || ($s1 == 'login') || ($s1 == 'sign-up') || ($s1 == 'forgot-password') || ($s1 == 'reset-password')) : ?>
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/slick/slick.css">
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/slick/slick-theme.css">
        <style type="text/css">
            body {
                background-color: #4e73df;
                background-image: linear-gradient(180deg,#0D47A1 10%,#5C6BC0 100%);
                background-size: cover;
            }
        </style>
    <?php else : ?>
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.css">
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="<?php echo external_url(); ?>assets/vendor/responsive-table/css/responsive.bootstrap4.min.css">
    <?php endif; ?>
    <script defer src="<?php echo external_url(); ?>assets/vendor/fontawesome/js/all.min.js"></script>
    <script defer src="<?php echo external_url(); ?>assets/vendor/lozadjs/lozad.min.js"></script>
     <script async src="<?php echo external_url(); ?>assets/vendor/pace/pace.min.js"></script>
    <?php if (($s1 === 'activities')) : ?> 
        <script defer src="<?php echo external_url(); ?>assets/vendor/scrollrevealjs/scrollreveal.min.js"></script>
    <?php endif; ?>
</head>
<?php if (isset($_SERVER['HTTP_CF_CONNECTING_IP']))
    $_SERVER['REMOTE_ADDR'] = $_SERVER['HTTP_CF_CONNECTING_IP'];
?>
<body class="page-top bg-gradient-53">
<?php $s1 = $this->uri->segment(1); ?>
<?php if (($s1 == '') || ($s1 === 'login') || ($s1 === 'sign-up') || ($s1 === 'forgot-password') || ($s1 === 'reset-password')) : ?>
<div class="container">
<?php else : ?>
<div id="wrapper" class="psm54">
<?php endif; ?>
