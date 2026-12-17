<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-envelope-open mr-3"></i>Invitations / Downloads</h1>
        </div>
        <?php
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<p class="msg text-danger">'.$members_msg.'</p>';
        endif;

        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div class="col-12 mb-4">

            </div>
            <div id="leftcards" class="col-lg-8">
                <div class="d-none flex-wrap justify-content-between">
                    <a href="https://www.psm.org.ph/cluster-symposia/cluster-one/"  data-toggle="tooltip" title="Cluster 1 Announcement" target="_blank" style="border: 1px solid #f5f5f7; " class="pl-5 pb-3 pt-3 pr-5 bg-info mr-4 mb-3 order-3 d-block text-center">
                        <div class="position-relative">
                            <span class="position-absolute fa-3x text-info">C1</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Cluster 1</small>
                    </a>
                    <a href="https://www.psm.org.ph/cluster-symposia/cluster-two/" data-toggle="tooltip" title="Cluster 2 Announcement" target="_blank" style="border: 1px solid #f5f5f7;" class="pl-5 pb-3 pt-3 pr-5 bg-success mr-4 mb-3 order-3 d-block text-center">
                        <div class="position-relative overflow-hidden">
                            <span class="position-absolute fa-3x text-success">C2</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Cluster 2</small>
                    </a>
                    <a href="#" data-toggle="tooltip" title="Convemtion Announcement" target="_blank" style="border: 1px solid #f5f5f7;"  class="pl-5 pb-3 pt-3 pr-5 bg-primary mr-4  mr-xl-0 mb-3 order-3 d-block text-center">
                        <div class="position-relative overflow-hidden">
                            <span class="position-absolute fa-1x mt-4 ml-1" style="left:.4rem">PSM</span>
                            <span class="position-absolute fa-3x mt-4 ml-1" style="left:.4rem">52</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Convention</small>
                    </a>


                </div>
                <div class="card shadow mb-4">
                    <div class="card-header bg-head text-white">Invitations</div>
                    <div class="card-body overflow-hidden w-100">
                        <table class="table bg-white table-sm" style="margin-bottom: 0; display:none " >
                            <thead>
                            <tr>
                                <th class="text-center"></th>
                                <th>Title</th>
                                <th class=""></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-pdf fa-2x"></i></td>
                                <td>PSM Annual Convention and Scientific Meeting <sup>updated</sup> <br> <small>Invitation</small></td>
                                <td class="text-center">
                                    <?php echo anchor('invitations/view/1', '<i class="fa fa-eye fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-pdf fa-2x"></i></td>
                                <td>PSM Cluster 1 Symposium  <br> <small>Invitation</small></td>
                                <td class="text-center">
                                    <?php echo anchor('invitations/view/2', '<i class="fa fa-eye fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-pdf fa-2x"></i></td>
                                <td>PSM Cluster 2 Symposium  <br> <small>Invitation</small></td>
                                <td class="text-center">
                                    <?php echo anchor('invitations/view/3', '<i class="fa fa-eye fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="alert-info small p-3">
						<h4>Important Announcement: Self-Generated Invitations are Back!</h4>
                        <h6>We are excited to announce the return of self-generated invitations. Simply click on the event you would like to participate in:</h6>
                        <div class="d-flex flex-wrap">
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSdWhHU1HAzTMaSWOO7rQsLw6XvlRvlreL0yK1ZZIxwv_fO_tw/viewform?usp=dialog"  data-toggle="tooltip" title="Cluster 1 Invitation" target="_blank" style="border: 1px solid #f5f5f7; " class="pl-5 pb-3 pt-3 pr-5 bg-info mr-4 mb-3 order-3 d-block text-center">
                        <div class="position-relative">
                            <span class="position-absolute fa-3x text-info">C1</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Cluster 1</small>
                    </a>
                    <a href="https://docs.google.com/forms/d/e/1FAIpQLSf3UFsV9Zr_cXAE-KTz27TQ1WXW49GLVKyx_nuR72SeWDpZkg/viewform?usp=dialog" data-toggle="tooltip" title="Cluster 2 Announcement" data-toggle="tooltip" title="Cluster 2 Invitation" target="_blank" style="border: 1px solid #f5f5f7;" class="pl-5 pb-3 pt-3 pr-5 bg-success mr-4 mb-3 order-3 d-block text-center">
                        <div class="position-relative overflow-hidden">
                            <span class="position-absolute fa-3x text-success">C2</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Cluster 2</small>
                    </a>
                    <a href="#" data-toggle="tooltip" title="Convemtion Announcement" data-toggle="tooltip" title="PSM Convention" target="_blank" style="border: 1px solid #f5f5f7;"  class="pl-5 pb-3 pt-3 pr-5 bg-primary mr-4  mr-xl-0 mb-3 order-3 d-block text-center">
                        <div class="position-relative overflow-hidden">
                            <span class="position-absolute fa-1x mt-4 ml-1" style="left:.4rem">PSM</span>
                            <span class="position-absolute fa-3x mt-4 ml-1" style="left:.4rem">54</span>
                            <i class="fas fa-file fa-5x text-white"></i>
                        </div>
                        <small class="text-white">Convention</small>
                    </a>


                </div>
<div class=" d-none">
<p> We would like to inform you that the old module for self-generated invites has been retired. If you wish to receive an invite for a PSM event, please send a request to support@psm.org.ph, with a copy to philsocmicro@yahoo.com, and use the subject line "Request for PSM Event Invite".</p>

<p> your email, please include your name, your PSM dashboard ID number, the name of the event you would like to participate in, and the name of the recipient to whom the invite should be addressed. PSM support will get back to you as soon as possible </p>

<p>Thank you for your cooperation, and we look forward to seeing you at our upcoming events.</p>

<p>Best regards,<br>
PSM Support</p>

</div>

                        </div>

                    </div>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-header bg-head text-white">Grant Forms</div>
                    <div class="card-body overflow-hidden w-100">
                        <table class="table bg-white table-sm " style="margin-bottom: 0" >
                            <thead>
                            <tr>
                                <th class="text-center"></th>
                                <th>Title</th>
                                <th class=""></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>TSG Deed of Undertaking  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MX3RLczR3VU4yU0U/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>Application for Thesis Subsidy Grant (TSG)  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MTjZuMEVQeXZhSGc/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>Application for Thesis Reproduction Grant (TRG)  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MMGxYM21wVFJOWUU/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            </tbody>
                        </table>



                    </div>
                </div>
                <div class="card shadow mb-4 " hidden>
                    <div class="card-header bg-gradient-primary text-white">FY 2018-2019 Flyers</div>
                    <div class="card-body overflow-hidden w-100">
                        <table class="table bg-white table-sm " style="margin-bottom: 0" >
                            <thead>
                            <tr>
                                <th class="text-center"></th>
                                <th>Title</th>
                                <th class=""></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>TSG Deed of Undertaking  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MX3RLczR3VU4yU0U/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>Application for Thesis Subsidy Grant (TSG)  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MTjZuMEVQeXZhSGc/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
                                <td>Application for Thesis Reproduction Grant (TRG)  <br> <small>PSM Form</small></td>
                                <td class="text-center">
                                    <?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MMGxYM21wVFJOWUU/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="aside-1" class="col-lg-4 d-none">
			<div class="card bg-gradient-53 shadow" style="max-width: 600px">
                    <div class="text-white p-3 small">
                        <h4> PSM 52 Collectibles Now Available </h4>
                        <div class="panel-body p-3">
                            
                        </div>
                    </div>
                </div>
                <div id="quickactions" class="card shadow mb-4" hidden>
                    <div class="bg-gradient-info card-body small">
                        <span class="float-right ml-3 text-white"><i class="fas fa-envelope-open fa-2x "></i></span>
                        <h4 class="h5 m-0 font-weight-bold text-white mb-3">Please Read!</h4>
                        <div class="pt-3 pb-3 col-12 bg-white">
                            Welcome to the latest version of our files/ invitation section. If there are missing files/ broken links or not updated version of the files feel free to use the report button below
                        </div>
                    </div>
                </div>
                <div id="quickactions" class="card shadow mb-4" hidden>
                    <div class="bg-gradient-primary card-body small">
                        <div class="pt-3 pb-3 col-12 alert-info">
                            <?php echo anchor('feedback', '<i class="fa fa-link fa-fw"></i> Report', 'class="btn btn-info btn-lg"'); ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
