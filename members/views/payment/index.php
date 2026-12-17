<?php
$form = array();

$membershiptype = array(
    'class'    => 'form-control',
    'name'     => 'membership',
    'value'    => set_value('membership', $membership->type),
    'id'       => 'membership',
    'READONLY' => 'READONLY'
);

$amount = array(
    'class'    => 'form-control',
    'name'     => 'amount',
    'value'    => set_value('amount', $membership->amount),
    'id'       => 'amount',
    'READONLY' => 'READONLY'
);

//payment_type
$payment_type = array(
    ''             => '- - Select - -',
    'DragonPay'         => 'DragonPay',
    //	'Check'        => 'Check',
    //	'Courier'      => 'Courier',
    'Bank Deposit' => 'Bank Deposit (PSM BPI Account)'
);
$pterr        = form_error('payment_type', ' ', ' ');

$startdate = array(
    'class'    => 'form-control',
    'name'     => 'date',
    'value'    => set_value('date'),
    'id'       => 'date',
    'READONLY' => 'READONLY'
);
$sderr     = form_error('date', ' ', ' ');

$paid = array(
    'class' => 'form-control',
    'name'  => 'paid',
    'value' => set_value('paid'),
    'id'    => 'paid'
);
$perr = form_error('paid', ' ', ' ');

$branch = array(
    'class' => 'form-control',
    'name'  => 'branch',
    'value' => set_value('branch'),
    'id'    => 'branch'
);
$bcerr  = form_error('branch', ' ', ' ');

$notes = array(
    'class' => 'form-control',
    'name'  => 'notes',
    'value' => set_value('notes'),
    'id'    => 'notes',
    'rows'  => 5
);
$nerr  = form_error('notes', ' ', ' ');

$attach = array(
    'class' => 'form-control',
    'name'  => 'attach'
);
?>


<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <style>
        .table {
            counter-reset: row-num;
        }

        .table tbody tr {
            counter-increment: row-num;
        }

        .table tbody tr td:first-child::before {
            content: counter(row-num) ". ";
        }
    </style>
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-credit-card mr-3"></i>Payments Info</h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <ul class="nav nav-tabs mb-4" hidden>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments.html" class="nav-link active">Information</a></li>
            <li class="nav-item" hidden><a href="<?php echo external_url(); ?>payments/history.html" class="nav-link">History</a></li>
            <li class="nav-item" hidden><a href="<?php echo external_url(); ?>payments/dragonpay.html" class="nav-link">Method A</a></li>
            <li class="nav-item" hidden><a href="<?php echo external_url(); ?>payments/make.html" class="nav-link">Method B</a></li>
        </ul>
        <div class="row">
            <div class="col-12 col-lg-10">
            <div id="warningupdate" class="card shadow mb-4">
                    <div class="card-body bg-gradient-53">
                        <div class="position-relative alert-info p-3 small ">
                            <h3>Payments General Reminders</h3>
                            <ul class=" pl-3">
                                <li><strong>One Account, One Registration Policy</strong>: Each attendee must register individually, even when bulk or multiple payments are made through a single transaction. You may use the same proof of payment for upload.</li>
                                <li><strong>Official Receipt</strong>: Upon request, the Official Receipt will be provided to you during the event you are attending.</li>
                                <li><strong>Non-Registration</strong>: Failure to report payment or use the Google form sign-up will be considered as non-registration.</li>
                                <li><strong>No Walk-In Registration</strong>: Strictly no walk-in registration will be permitted at any PSM event.</li>
                                <li><strong>Student Registration</strong>: Proof of student status must be provided at the time of registration.</li>
                            </ul>
                            <p>For inquiries, please email <a href="mailto:support@psm.org.ph">support@psm.org.ph</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <?php echo mailto('support@psm.org.ph', '<button type="button" class="btn btn-warning btn-circle btn-lg float-right" alt="For registration queries, please contact PSM thru support@psm.org.ph"><i class="fas fa-envelope "></i></button>'); ?>

                        <div class=" small mb-4">
                            Due to recent world events, electronic wallets and payment applications have become an integral part of our daily lives. The vast majority of transactions made for the last couple of PSM events have been through these payment channels.</div>
                        <div class=" small mb-4">

                            Therefore, we would like to inform you that the preferred payment methods for our events will now be the use of such applications and bank money transfers via your bank's app/facility. It is your responsibility to learn how to use these channels and applications. Payment validation will now be done through these channels, eliminating the need for further validation from the Philsocmicro Server. PSM will also accept bank deposit slips. Please choose the payment method or channel that suits you best.</div>
                        <div class="entry-content tar-post-zoom" itemprop="articleBody">
                            <p class=" d-none">Below are the approved registration rates for the upcoming 53r annual conventions and scientific meeting.<br>
                                For more information kindly click this link : <a href="https://www.psm.org.ph/psm-53/" rel="noopener" target="_blank">PSM 53</a> </p>
                            <div class=" d-grid grid-12 g-half-columns gap-2">
                                <div class=" hidden d-none">
                                    <h3 class="font-w-400 c48gold inline-me">Convention Rates</h3>
                                    <div>
                                        <p><u><b>Approved Rates for PSM 53 FY 2023-2024</b></u><i> </i></p>
                                        <table style="border-collapse: collapse; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th class="tg-0lax">category</th>
                                                    <th class="tg-0lax">Early Registration <br /> (Deadline May 31, 2024)</th>
                                                    <th class="tg-0lax">Regular Registration</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="tg-0lax">Undergraduate students</td>
                                                    <td class="tg-0lax">PhP 2,800</td>
                                                    <td class="tg-0lax">PhP 3,200</td>
                                                </tr>
                                                <tr>
                                                    <td class="tg-0lax">Member</td>
                                                    <td class="tg-0lax">PhP 3,800</td>
                                                    <td class="tg-0lax">PhP 4,300</td>
                                                </tr>
                                                <tr>
                                                    <td class="tg-0lax">Non Member</td>
                                                    <td class="tg-0lax">PhP 4,500</td>
                                                    <td class="tg-0lax">PhP 6,000</td>
                                                </tr>
                                                <tr>
                                                    <td class="tg-0lax">Foreign Participants</td>
                                                    <td class="tg-0lax">USD 150</td>
                                                    <td class="tg-0lax">USD 200</td>
                                                </tr>
                                                <tr>
                                                    <td class="tg-0lax">Accompanying Person </td>
                                                    <td class="tg-0lax">PhP 4,500</td>
                                                    <td class="tg-0lax">PhP 6,000</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <hr>
                                        <p>&nbsp;</p>
                                    </div>
                                </div>
                                <div class=>
                                    <h3>Membership Fees</h3>
                                    <table width="377">
                                        <tbody>
                                            <tr>
                                                <td width="187">Membership Application Fee</td>
                                                <td width="190">PhP 800</td>
                                            </tr>
                                            <tr>
                                                <td width="187">Annual Dues</td>
                                                <td width="190">PhP 500</td>
                                            </tr>
                                            <tr>
                                                <td width="187">Life Member**</td>
                                                <td width="190">PhP 5000</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class=" sr-only hidden">
                            <h4>Event Rates</h4>
                            <i class="bold">Below are the Approved Rates for PSM 53 Cluster 2 Symposium</i>
                            <hr>
                            <div class=" ">
                                <b>On-site&nbsp;</b>
                                <ul class=" ml-4">
                                    <li>Php 1000 &nbsp;– Member*</li>
                                    <li>Php 1200 &nbsp;– Non-Member *</li>
                                    <li>Php 800 – Undergraduate **<br>
                                        <span class="d-none">*<strong>For registered regular members and non-members: </strong>On-site rate includes AM Snack, PM Snack, Lunch and Symposium kit<br>
                                            **<strong>For undergraduate students (discounted rate):</strong> On-site rate includes AM Snack, PM Snack, Symposium kit (Lunch NOT included)</span>
                                    </li>
                                </ul>
                                <b>Remote / Online :</b>
                                <ul class=" ml-4">
                                    <li>Php 800 &nbsp;– Member*</li>
                                    <li>Php 1000 &nbsp;– Non-Member *</li>
                                    <li>Php 600 – Undergraduate **<br>
                                        <span class="d-none">*<strong>For registered regular members and non-members: </strong>On-site rate includes AM Snack, PM Snack, Lunch and Symposium kit<br>
                                            **<strong>For undergraduate students (discounted rate):</strong> On-site rate includes AM Snack, PM Snack, Symposium kit (Lunch NOT included)</span>
                                    </li>
                                </ul>


                            </div>
                            <br>

                        </div>

                    </div>
                </div>

            </div>
            <div class="col-lg-5">
                <div id="apps" class="card shadow mb-4">
                    <div class="card-body bg-gradient-53">
                        <div class="text-white p-3">
                            <h4>Payment via Applications </h4>
                            <div class="panel-body">

                                <img src="<?php echo base_url(); ?>assets/img/apps.png" alt="BPI" class="float-right l;-2" style="width:180px">
                                <p>you may send your Payments via GCash or Pay/Maya applications through the PSM Office Secretary Account</p>
                                <p>
                                    <b>Account name: <span class="font-weight-bolder">Regina Duque</span></b><br>
                                    <b>Account number: <span class="font-weight-bolder">0905 375 0535</span></b>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="quickactions" class="card  shadow mb-4">
                    <div class="card-body bg-gradient-53">
                        <div class="text-white p-3">
                            <h4> <i class="fa fa-money-bill-wave fa-lg float-right"></i>Payment via PSM Bank Account</h4>
                            <div class="panel-body">
                                <img src="<?php echo external_url(); ?>images/bpi-logo-small.jpg" alt="BPI" class="float-right ml-2">
                                <p>The option below is for Bank deposits, fund transfer via ATM or Online Bank transfer <br>
                                    You may directly send your payment to PSM’s BPI account:</p>
                                <p>
                                    <b>Account name: <span class="font-weight-bolder">Philippine Society for Microbiology</span></b><br>
                                    <b>Account number: <span class="font-weight-bolder">0913-2425-48</span></b>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                

            </div>

        </div>


    </div>