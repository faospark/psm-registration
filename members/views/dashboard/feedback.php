<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-comment-alt mr-3"></i>Feedback</h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <style>
            .frame {
                border-style: none;
                min-height: 877px;
            }

            @media (min-width: 992px) {}
        </style>
       
        <div class="row">
            <div id="leftcards" class="col-lg-7 position-relative">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="row p-3">
                            <div class="col-12 col-lg-4 bg-gradient-53 p-3" style="display:grid; place-items:center">
                                <img src="<?php echo base_url() ?>assets/img/coloredemail.svg" alt="" width="200" class="alignnone size-full lozad animated fadeIn" />
                            </div>
                            <div class="col-12 col-lg-8">
                                <h4 class=" wow bounceIn animated" style="visibility: visible;">PSM Support Team</h4>
                                <p>
                                    For Cluster Symposia , Convention , Membership , Sponsorship and other PSM related inquiries please email us at <strong>support@psm.org.ph</strong>.
                                    <br> For governmental transactions or legal inquiries please contact us at <strong>philsocmicro@yahoo.com</strong>
                                </p>
                                <p>
                                    Please understand PSM support has a small dedicated team in handling inquiries. we ask of you to exercise professionalism and kindness when corresponding with the team.
                                </p>
                                <p>We will try our best to answer your question or resolve your predicament as soon as we can.</p>
                            </div>
                            <div class='balice block-me pads-r'>



                                For Accreditation and PAM Exam related inquiries please contact them on <a href="https://philippineacademyofmicrobiology.org/">PAM's Website</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div id="quickactions" class="card border-left-primary shadow mb-4">
                    <div class="bg-white card-body small">
                        <div class="pt-3 pb-3 col-12 alert-secondary">
                            <span class="float-right ml-3 text-secondary"><i class="fas fa-database fa-2x "></i></span>
                            Please do not use this form to submit your proof of payment. pleae use payment option B .
                            <br> Important links
                            <a href="https://www.psm.org.ph/guides-notes-faqs/privacy-policy/" class="d-block">Privacy Policy</a>
                            <a href="https://www.psm.org.ph/guides-notes-faqs/refund-cancellation-policy/" class="d-block">Refund And Cancellation Policy</a>
                            <a href="https://www.psm.org.ph/guides-notes-faqs/standard-psm-fees/" class="d-block">Standard PSM Fees</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>