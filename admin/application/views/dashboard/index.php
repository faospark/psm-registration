<?php
    $form = array(
        'class' => 'form form-horizontal form-label-left'
    );
    $date1 = array(
        'class'         => 'form-control '. form_error('date1', ' ', ' '),
        'name'          => 'date1',
        'value'         => set_value('date1'),
        'id'            => 'date1',
        'readonly'      => 'true',
        'placeholder' => 'Choose Date'
    );
    $date2 = array(
        'class'         => 'form-control '. form_error('date2', ' ', ' '),
        'name'          => 'date2',
        'value'         => set_value('date2'),
        'id'            => 'date2',
        'readonly'      => 'true',
        'placeholder' => 'Choose Date'
    );

    $submit = array(
      	'class'			=> 'btn btn-primary',
        'name'          => 'submit',
        'value'         => 'Download CSV'
    );

?>

<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title?></h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div class="col-12">
            </div>
            <div class="w-100 d-flex flex-wrap mb-4">
                <div class="col-lg-4 col-md-4">
                    <div class="card">
                        <div class="card-body bg-gradient-info text-white">
                            <div class="icon float-right"><i class="fas fa-3x fa-users"></i></div>
                            <div class="count h3"><?php echo $memberscount; ?></div>
                            <h4>Sign ups</h4>
                            <small>Number of People who have singed up</small></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="card">
                        <div class="card-body bg-gradient-success text-white">
                            <div class="icon float-right"><i class="fas fa-3x fa-copy"></i></div>
                            <div class="count h3"><?php echo $abstractcount; ?></div>
                            <h4>Abstracts</h4>
                            <small>Number of Submitted Abstracts</small></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="card">
                        <div class="card-body bg-gradient-warning text-white">
                            <div class="ico float-right"><i class="fas fa-3x fa-credit-card"></i></div>
                            <div class="count h3"><?php echo $paymentcount; ?></div>
                            <h4>Payments</h4>
                            <small>Number of Transactions</small>
                        </div>
                    </div>
                </div>
            </div>

            <div id="leftcards" class="col-lg-6 position-relative">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <h4 class="h5">Greetings!</h4>
                            <p><span class="float-right"><img class="img-fluid lozad animated--fade-in" style="max-width: 150px" src="/assets/img/android-chrome-192x192.png" alt="dashoard icon" data-loaded="true"></span>
                                Welcome to a better version of the administration panel of PSM. Since the anonoucement of Bootstrap 3 being depricated . it is only logucal to upgrade to a newer version of theme</p>
                            <p><a class="btn btn-primary btn-sm" href="https://www.psm.org.ph/psm-events" role="button">Learn more</a></p>

                        </div>
                    </div>
                </div>

                <div id="download-payements" class="card shadow mb-4">
                    <div class="card-header"><span class="h6">Download Payment Summary in CSV</span></div>
                    <div class="card-body">
                        <div class="position-relative">
                            <div class="form-group w-100">
                                <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
                                <div class="form-group row">
                                    <label for="" class="control-label col-md-3 ">Date from :</label>
                                    <div class="col-md-6">
                                        <?php echo form_input($date1); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="" class="control-label col-md-3 ">Date to :</label>
                                    <div class="col-md-6"><?php echo form_input($date2); ?></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6 col-sm-6 offset-md-3"><?php echo form_submit($submit); ?></div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-lg-6">
                <div id="Quick Actions" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <h4 class="h5 sr-only">Application and Service!</h4>
                            <div class="d-flex flex-wrap ">
                                <div class="col-3 col-md-auto text-center"><a class="text-info" data-toggle="tooltip" data-placemnet="top" title="mails" href="https://mails.psm.org.ph"><i class="fas fa-envelope fa-3x fa-fw"></i></a></div>
                                <div class="col-3 col-md-auto text-center"><a class="text-info" data-toggle="tooltip" data-placemnet="top" title="Google Drive" href="https://gdrive.psm.org.ph"><i class="fab fa-google-drive fa-3x fa-fw"></i></a></div>
                                <div class="col-3 col-md-auto text-center"><a class="text-info" data-toggle="tooltip" data-placemnet="top" title="Cloudflare" href="https://dash.cloudflare.com/login"><i class="fas fa-cloud fa-3x fa-fw"></i></a></div>
                                <div class="col-3 col-md-auto text-center"><a class="text-info" data-toggle="tooltip" data-placemnet="top" title="Calendar" href="https://calendar.psm.org.ph"><i class="fas fa-calendar fa-3x fa-fw"></i></a></div>
                                <div class="col-3 col-md-auto text-center"><a class="text-info" data-toggle="tooltip" data-placemnet="top" title="Gsuite" href="https://admin.google.com"><i class="fab fa-google fa-3x fa-fw"></i></a></div>
                                <div class="col-3 col-md-auto text-center sr-only"><a class="text-info" data-toggle="tooltip" title="Facebook Group" href="https://www.facebook.com/groups/philsocmicro/"><i class="fab fa-facebook fa-3x fa-fw"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="download-payements" class="card shadow mb-4">
                    <div class="card-header"><span class="h6">Dragonpay </span></div>
                    <div class="card-body">
                        <div class="position-relative">
                            <img src="<?php echo external_url(); ?>images/dragonpay-logo-small.jpg" alt="DragonPay" class="float-right">
                            Dragonpay is an alternative online payment option which provides greater security and convenience than traditional credit cards. ... We allow buyers and sellers to conduct e-commerce without the use of traditional credit cards or PayPal
                            <ul class="list-unstyled">
                                <li>Transaction URL<a href="https://gw.dragonpay.ph/GenPay.aspx?merchantid=PSMGEN"> <i class="fas fa-link"></i></a></li>
                                <li>Admin URL<a href="https://gw.dragonpay.ph/AdminWeb/LoginPage.aspx"> <i class="fas fa-link"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

