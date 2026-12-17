<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-credit-card mr-3"></i>Payment Method A ( Transactions Through DragonPay)</h1>
        </div>
        <?php
        $members_msg = $this->session->flashdata('members_error');
        if ( ! empty($members_msg)) :
            echo '<p class="msg text-danger">' . $members_msg . '</p>';
        endif;

        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments.html" class="nav-link ">Information</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/history.html" class="nav-link">History</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/dragonpay.html" class="nav-link active">Method A</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/make.html" class="nav-link">Method B</a></li>
        </ul>
        <div class="row">
        <div class="col-12 mb-4"> <div class="alert-danger p-3 small"> This is now a Legacy Module and will be retired soon </div></div>
            <div id="leftcards" class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-gradient-primary text-white">Information</div>
                    <div class="card-body overflow-hidden w-100">

                    <div class="alert-danger p-3 small"><i class="fas fa-info-circle fa-fw fa-5x float-left"></i> Please be informed PSM is in the process of updating the payment process of the dashboard. In line with this, payments via the dashboard won’t be available for the time being. If you happen to have applied for membership for the upcoming cluster 1 symposium before September 18, 2022, rest assured that you are slotted to take your oath on Cluster 1 Symposium this December . 
Thank you for understanding 
                        </div>
                        <br>
                        <img src="<?php echo external_url(); ?>images/dragonpay-logo-small.jpg" alt="DragonPay" class="float-right">
                        <h4>Getting Started</h4>

                        <p class="mb-3 small">PSM has partnered with Dragonpay as the organization’s official payment gateway system. Dragonpay has a wide array of payment options/channel. Make sure to click the list button on the help box to see if your choice of payment method is available</p>
                        <div class="alert-danger p-3 small"><i class="fas fa-info-circle fa-fw fa-5x float-left"></i> Due to the recent changes from dragonpay
                          you need to report your transaction via payment B
                        </div>
                        <div class="alert-primary p-3 small mb-3">
                            Before you start Clicking the <span class="cblue">blue button</span> that says <b>Pay Online Here</b>  Please make sure to read the instructions below.


                        </div>
                        <ol class="pl-3">
                            <li class="mb-3"><a class="rounded float-right ml-2 mb-2" href="<?php echo external_url(); ?>assets/img/dragonpay-window-info.png">
                                    <img itemprop="image" src="<?php echo external_url(); ?>assets/img/dragonpay-window-info.png"
                                         class="rounded img-thumbnail" alt="dragonpay small" style="max-width: 200px">
                                    <small class="d-block"> click to enlarge</small>
                                </a>Fill Up the necessary information needed. Then click Pay Button
                                <ul class="small alert-info p-2 ml-3">
                                    <li>Invoice No: Use your <strong>PSM ID Number</strong> found in the dashboard</li>
                                    <li>Amount: input the registration cost</li>
                                    <li>Email: preferably the same as the one you are using with your PSM online account</li>
                                    <li>Remark: Name of the event you are attending</li>
                                </ul>
                            </li>
                            <li class="mb-3">Select/click the proper Payment Method/Channel of your choice. Online Banking , Over-the Counter/ATM Banking , etc 
                            if you want to see the full list <a href="JavaScript:void(0);" data-toggle="modal" data-target="#dragonModal">Click Here</a></li>
                            <li class="mb-3">Tick the checkbox to agree with the terms and conditions of the service </li>
                            <li class="mb-3">Click the "Send Instructions Via Email" button. This is dependent on which payment channel you have chosen and email address you have provided earlier  </li>
                            <li class="mb-3"><a class="rounded float-right ml-2 mb-2" href="<?php echo external_url(); ?>assets/img/dragonpay-instructions-d.png">
                                    <img itemprop="image" src="<?php echo external_url(); ?>assets/img/dragonpay-instructions-d.png"
                                         class="rounded img-thumbnail" alt="dragonpay small" style="max-width: 200px">
                                    <small class="d-block"> click to enlarge</small>
                                </a>You will be redirected to an invoice window at the same time You may check your email to see the payment instructions  </li>
                            <li class="mb-3">Depending on your chosen Payment Method. you will see on your email additional instructions on how to accomplish your transaction. Please read it carefully <br>
                            <div class="small alert-info p-3">For Over the counter payments please make sure to comply with the set deadline to accomplish your transaction because it has an expiration time</div></li>

                            <li class="mb-3">Once you have accomplished all the tasks. you will receive a payment confirmation from DragonPay</li>
                            <li class="mb-3"> Due to the recent changes from dragonpay
                          you need to report your transaction via payment B</li>

                        </ol>
                        <div class="alert-info p-3 small"><i class="fas fa-info-circle fa-fw fa-5x float-left"></i>Transactions though dragonpay will not appear on the user dashboard on philsocmiro. You may opt to file your confirmation email from dragonpay as proof payment using payment method B. Read more on how to file your transaction report by <a href="https://www.psm.org.ph/guides-notes-faqs/traditional-payment-instructions-via-banks-etc/" rel="noopener" target="_blank">Reading Here</a>.
                            <br><br> if you used someone else's card or you were paid for by someone on dragonpay you need to report your transaction via payment B
                        </div>



                    </div>
                </div>
            </div>
            <div id="aside-1" class="col-lg-4">
                <div id="Payonline" class="card shadow mb-4">
                    <div class="bg-gradient-primary card-body small">
                        <div class="pt-3 pb-3 col-12 alert-info" >
                        <!-- https://gw.dragonpay.ph/GenPay.aspx?merchantid=PSMGEN -->
<?php
// echo anchor('#', '<i class="fa fa-credit-card fa-fw"></i> Pay Online Here', 'class="btn btn-primary btn-lg " disbaled target="_blank"'); ?> 
                            
                        </div>
                    </div>
                </div>
                <div id="Dragonlist" class="card  shadow mb-4">
                    <div class="bg-white border-left-primary card-body pl-3 pr-3 small">
                        <span class="float-right"><button data-toggle="modal" data-target="#dragonModal" class="btn btn-primary rounded-circle"><i class="fas fa-list-ul"></i> <span class="sr-only">toggle list of dragonpay options</span></button></span>
                        <span class="h5">List of Payment Options</span><br>
                        PSM DragonPay Account. Has a wide array payment options available. click the list button to the right to view the full list
                        span
                    </div>
                </div>
                <div id="DragonNotes" class="card  shadow mb-4">
                    <div class="bg-white border-left-primary card-body pl-3 pr-3 small">
                        <i>Additional DragonPay Charges </i><br>
                        All Transactions made through DragonPay is subject to additional Charges depending on the payment method chosen.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="dragonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title" id="exampleModalLabel">List of Payment Options via Dragonpay</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="text-white">&times;</span>
                    </button>
                </div>
                <div class="modal-body small">
                    Dragonpay Prepaid Credits <br>
                    <br>
                    ------ ONLINE BANKING AND E-WALLET ------<br>
                    BDO Internet Banking<br>
                    Metrobankdirect<br>
                    Chinabank Online<br>
                    Landbank ATM Online<br>
                    Maybank Online Banking<br>
                    PSBank Online<br>
                    RCBC Online Banking<br>
                    RobinsonsBank Online Bills Payment<br>
                    Unionbank Internet Banking (NEW)<br>
                    UCPB Connect<br>
                    Coins.ph Wallet / Bitcoin<br>
                    GrabPay<br><br>
                    ----- OVER-THE-COUNTER/ATM BANKING -----<br><br>
                    Banco de Oro ATM<br>
                    BDO Cash Deposit w/ Ref<br>
                    Metrobank Cash Payment<br>
                    AUB Online/Cash Payment<br>
                    Chinabank ATM/Cash Payment<br>
                    EastWest Online/Cash Payment<br>
                    Landbank Cash Payment<br>
                    PNB Internet Banking Bills Payment<br>
                    PNB Cash Payment<br>
                    RCBC Cash Payment<br>
                    RobinsonsBank Cash Payment<br>
                    RCBC Savings Cash Payment<br>
                    Security Bank Cash Payment<br>
                    Unionbank Cash Payment<br>
                    UCPB ATM/Cash Payment<br>
                    ----- OVER-THE-COUNTER OTHERS -----<br><br>
                    Bayad Center<br>
                    LBC<br>
                    SM Dept/Supermarket/Savemore Counter<br>
                    Cebuana Lhuillier Bills Payment<br>
                    M. Lhuillier<br>
                    Robinsons Dept Store<br>
                    ECPay (Pawnshops, Payment Centers)<br>
                    RuralNet Banks and Coops<br>
                    ----- MORE -----<br><br>
                    GCash<br>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
</div>