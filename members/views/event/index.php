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

//event_type
$event_type = array(
    ''             => '- - Select - -',
    'DragonPay'         => 'DragonPay',
    //	'Check'        => 'Check',
    //	'Courier'      => 'Courier',
    'Bank Deposit' => 'Bank Deposit (PSM BPI Account)'
);
$pterr        = form_error('event_type', ' ', ' ');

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
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-calendar mr-3"></i> Event Signup </h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <ul class="nav nav-tabs mb-4" hidden>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events.html" class="nav-link active">Quick Actions</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/history.html" class="nav-link" hidden>History</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/dragonpay.html" class="nav-link">Method A</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/make.html" class="nav-link">Method B</a></li>
        </ul>
        <div class="row">
            <div class="col-12">
            </div>
            <div id="leftcards" class="col-lg-6">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="p-3">

                            <?php echo anchor('payments', ' <div class="btn btn-warning btn-circle btn-lg float-right text-white" alt="For registration queries, please contact PSM thru support@psm.org.ph"><i class="fas fa-credit-card fa-fw text-white "></i></div>'); ?>

                            <h3> Step 1 - Accomplish Payment </h3>
                            <div class=" d-flex flex-wrap " style="gap:2rem">
                                <div class="col-12 col-xl-6 text-center">
                                    <a href="/payments.html" data-toggle="tooltip" title="Convemtion Announcement" target="_blank" style="color:burlywood; border: 1px solid #f5f5f7;" class="p-4 bg-psm53 mr-xl-0 mb-3 d-block text-center rounded">
                                        <div class="position-relative overflow-hidden" style="margin:auto">
                                        <span class="position-absolute fa-3x text-success" ></span>
                                                <i class="fas fa-credit-card fa-5x text-warning"></i>
                                        </div>
                                        <small class="text-white">Payment Options</small>
                                    </a>
                                    <?php echo anchor('payments', 'Settle Fees using the following Payment Options', ['title' => 'Payment Instructions', 'class' => 'btn btn-warning text-dark d-block text-black sr-only']); ?>

                                </div>
                                <div class="col small">
                                    <ul>
                                        <li>
                                           Before proceeding, make sure you have paid the appropriate amount of fees for the event you are signing-up for . if you have not done so please click on the Payments Options link
                                        </li>
                                        <li>
                                           Make sure to have a digital copy or screenshot  of the your proof of payment issued by the payment channel you chose.
                                        </li>
                                        <li>
                                           Validation of Payment will now happen through the payment application/ method of your choice. You will no longer need for clearance of payment on this server
                                        </li>

                                    </ul>
                                </div>

                            </div>


                        </div>

                    </div>
                </div>
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class=" p-3">
                            <h3> Step 2 - Event Form Sign-up</h3>
                            <div class="panel-body">
                                <div class="small m-3">
								By clicking the appropriate link below, you will be redirected to our web form, powered by Google Workspace.
<br> - Your PSM ID and event details will be automatically pre-filled for your convenience.
<br> - A copy of your response will be sent to you via email after you have signed up.
<br> - Once you have completed this web form, you will be considered registered for the event you have signed up for and will receive a confirmation email.
<br> - Please note that each registration entry is still subject to evaluation by the secretariat. If there are any issues with your registration, the team will promptly email you.
                             

                                </div>
                                <div class=" bg-gray-400 p-3 text-dark m-3 small">
                                    - Please ready your proof of Payment as it is needed to for the next steps
                                    <br>- An email account or any google workspace powered email address is required to use for uploading your proof of payment
                                    </div>
                                <div class="d-flex flex-wrap" style="gap: 2rem;">
                                    <div class=" col text-center">
                                        <div data-toggle="tooltip" title="Cluster 1 Announcement" target="_blank" style="border: 1px solid #f5f5f7; " class="pl-5 pb-3 pt-3 pr-5 bg-info mb-3 order-3 d-block text-center">
                                            <div class="position-relative">
                                                <span class="position-absolute fa-3x text-info">C1</span>
                                                <i class="fas fa-file fa-5x text-white"></i>
                                            </div>
                                            <small class="text-white">Cluster 1</small>
                                        </div>
                                        <a href="https://docs.google.com/forms/d/e/1FAIpQLSeKSVgQ7qnjUr9rYrAEbSBm-4DBeCfHgdGySOkEnpWOXO3wCg/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>&entry.1986074291=Cluster+1" target="_blank" class="btn btn-info btn-sm d-block">

                                                          <b>Sign-up for Cluster 1 Symposium </b>
                                        </a>
                                    </div>
                                    <div class=" col text-center">
                                        <div data-toggle="tooltip" title="Cluster 2 Announcement" target="_blank" style="border: 1px solid #f5f5f7;" class="pl-5 pb-3 pt-3 pr-5 bg-success mb-3 order-3 d-block text-center">
                                            <div class="position-relative overflow-hidden">
                                                <span class="position-absolute fa-3x text-success">C2</span>
                                                <i class="fas fa-file fa-5x text-white"></i>
                                            </div>
                                            <small class="text-white">Cluster 2</small>
                                        </div>
                                        <a href="
                                        https://docs.google.com/forms/d/e/1FAIpQLSfeAtnvhlJqYNKnMgpw_ko_zA-OmrtPLlTfMH9QCbi5Mo6xEw/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>&entry.1986074291=Cluster+2" target="_blank" class="btn btn-success btn-sm d-block">
                                            <b>Sign-up for Cluster 2 Symposium </b>
                                        </a>
                                    </div>
                                    <div class="col text-center">
                                        <a href="#######https://docs.google.com/forms/d/e/1FAIpQLScbGvwM5mivk5XgPlgxl_BBkIEPGZK6w1qdLLJ5bsmPKS7sYQ/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>&entry.1986074291=PSM+55" data-toggle="tooltip" title="Convention Announcement" target="_blank" style="color:burlywood; border: 1px solid #f5f5f7;" class="pl-5 pb-3 pt-3 pr-5 bg-psm53 mr-xl-0 mb-3 order-3 d-block text-center">
                                            <div class="position-relative overflow-hidden" style="max-width: 4rem; margin:auto">
                                                <span class="position-absolute fa-1x mt-4 ml-1" style="left:.4rem">PSM</span>
                                                <span class="position-absolute fa-3x mt-4 ml-1" style="left:.4rem">55</span>
                                                <i class="fas fa-file fa-5x text-white"></i>
                                            </div>
                                            <small class="text-white">Convention</small>
                                        </a>
                                        <!-- onclick="alert('Registration for the PSM Convention is now closed.'); return false;" -->
                                        <!-- https://docs.google.com/forms/d/e/1FAIpQLSfP5mfhKLjtgfQTDSu-BILA9cnu3N4z5su2n5AFcTvI49Yaew/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>&entry.1986074291=PSM+54 -->
                                        <a href="#####https://docs.google.com/forms/d/e/1FAIpQLScbGvwM5mivk5XgPlgxl_BBkIEPGZK6w1qdLLJ5bsmPKS7sYQ/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>&entry.1986074291=PSM+55"  target="_blank" class="btn bg-psm53 text-white btn-sm d-block">
                                            <b>Sign-up for<br/> PSM Convention</b>
                                        </a>
                                        


                                    </div>

                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div id="quickactions" class="card  shadow mb-4">
                <div id="warningupdate" class="card shadow mb-4">
                    <div class="card-body bg-gradient-53">

                                            <div class="position-relative alert-primary small p-3 mb-4" hidden>
                            <span class="float-right ml-3"><i class="fas fa-user fa-4x "></i></span>
                            <h4>Important</h4>
                            <p>To all members, please update your extended credentials on your user profile by clicking the button below</p>
                            <?php echo anchor('profile/edit', '<i class="fa fa-edit fa-fw"></i> Update Profile', 'class="btn btn-danger btn-sm"'); ?>
                        </div>
                        <div class="position-relative alert-info p-3 " >
                            <h3>General Reminders</h3>
                            <div class="p-3 small">
                                <ul>
                                    <li>One Account One Registration Policy </li>
                                    <li>For bulk/ Multiple Payments done through a single transaction , you may use the same proof of payment for upload but is still required to register individually </li>
                                    <li>The Official Receipt will be given to you during the event that you are attending upon request.</li>
                                    <li>Failure to report Payment / use google form sign-up is considered non-registration</li>
                                    <li>Strictly NO WALK-IN Registration on any PSM event</li>
                                    <li>Students: Proof of status needs to be provided at time of registration.</li>
                                    <li>For inquiries, email at [ support@psm.org.ph ] .</li>
                                </ul>
                                See you!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                    <div id="greetins" class="card shadow mb-4" hidden>
                        <div class="card-body bg-gradient-primary text-white">
                            <div class=" p-3 small">
                                <h3> Step 1 - Accomplish Payment </h3>
                                <h4>
                                    <i class="fa fa-circle fa-lg float-right"></i> Cluster 1 Symposium
                                </h4>
                                <div class="panel-body">
                                    <p style="font-size: smaller;">
                                        -By clicking the link below you will be transferred to our form powered by google workspace
                                        <br>- Please ready your proof of Payment
                                        <br>- once you accomplished this form you are now considered registered for cluster 1 symposium
                                    </p>
                                    <!--<img src="--><?php //echo external_url().'images/transaction flow.png'; 
                                                        ?>
                                    <!--" width="75%"/>-->
                                    <div class="w-100 text-center">
                                        <a href="<?php echo external_url(); ?>events/signup.html" target="_blank" class="btn btn-primary btn-lg ">
                                            <b>Sign up for </b>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body bg-gradient-53 d-none">
                        <div class="text-white p-3 small">
                            <h4> PSM 52 Collectibles Now Available </h4>
                            <div class="panel-body p-3">
                                <img class="img image mb-4" style="width:100%" src="<?php echo base_url(); ?>assets/img/psm-52-c.png" alt="PSM 52 Items" class="float-right">
                                <!-- https://docs.google.com/forms/d/e/1FAIpQLSfK6GriBoZ_4QvuWOTxuxcceC1AU1GNZnFmR5E4soNGERx-VA/viewform?usp=sf_link -->
                                <a href="https://docs.google.com/forms/d/e/1FAIpQLSfK6GriBoZ_4QvuWOTxuxcceC1AU1GNZnFmR5E4soNGERx-VA/viewform?usp=sf_link " target="_blank" class="btn btn-warning btn-lg ">
                                    <b>Order now </b>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
