
<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-history mr-3"></i>Payment History</h1>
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
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments.html" class="nav-link ">Information</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>payments/history.html" class="nav-link active">History</a></li>
            <li class="nav-item" hidden><a href="<?php echo external_url(); ?>payments/dragonpay.html" class="nav-link">Method A</a></li>
            <li class="nav-item" hidden><a href="<?php echo external_url(); ?>payments/make.html" class="nav-link">Method B</a></li>
        </ul>
        <div class="row">
            <div class="col-12 mb-4"> <div class="alert-danger p-3 small"> This is now a Legacy Module and is officially retired.  </div></div>
            <div id="leftcards" class="col-lg-8" hidden>
                <div class="card shadow mb-4">
                    <div class="card-header bg-gradient-primary text-white">Summary</div>
                    <div class="card-body overflow-hidden w-100">
                        <div class="alert-info p-2 small mb-2"> This is Responsive Table, if there are missing cells please make sure to click the Plus icon on the left </div>
                        <table class="table table-sm">
                            <thead>
                            <tr>
                                <th class="">#</th>
                                <th class="">Info</th>
                                <!--<th class="aligncenter">Convention Fee</th>-->
                                <th class="">Amount Paid</th>
                                <th class="">File Attachment</th>
                                <th class="">Transaction Date/Time</th>
                                <th class="">Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ( is_array( $payments ) ) : ?>
                            <?php foreach ( $payments as $payment ) : ?>
                            <tr>
                                <td class=""><small class="small bg-info text-white rounded-pill p-1"><?php echo $payment->TID; ?></small></td>
                                <td class="">
                                    <?php echo $payment->type; ?><br>
                                    <?php echo $payment->payment_type; ?><br>
                                    <?php echo $payment->txnature; ?><br>

                                </td>

                                <!--<td class="aligncenter">--><?php //echo $payment->amount; ?><!--</td>-->
                                <td class=""><?php echo $payment->paid; ?></td>
                                <td class="">
                                    <?php if ( !empty($payment->filename)) : ?>
                                        <i class="fa fa-circle text-success"></i> Uploaded
                                    <?php else : ?>
                                        <i class="fa fa-circle text-danger"></i> Empty
                                    <?php endif; ?>
                                </td>
                                <td class=""><small><?php echo date('M d, Y', strtotime($payment->pdate)) . ' <br/>' . date('h:i:s a', strtotime($payment->time)); ?></small></td>
                                <td class="">
                                    <?php
                                    if ( $payment->status ) :
                                        echo '<i class="fa fa-check-circle text-success" aria-hidden="true"></i> <span class="text-success">Cleared</span>';
                                    else :
                                        echo '<i class="fa fa-circle text-warning" aria-hidden="true"></i> <span class="text-warning">Pending</span>';
                                    endif;
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr><td colspan="4">Nothing to show</td></tr>
                            <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="aside-1" class="col-lg-4">

                <div id="MethodA" class="shadow mb-4 row flex-wrap" hidden>
                    <div class="card-body bg-gradient-primary text-white col-6">
                        <div class="panel-body bg-white p-2">
                            <div class="w-100 text-center">
                                <a href="dragonpay.html" target="_blank" class="text-primary ">
                                    <b>Method A </b>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body bg-gradient-info text-white col-6">
                        <div class="panel-body bg-white p-2">
                            <div class="w-100 text-center">
                                <a href="make.html" target="_blank" class="text-primary ">
                                    <b>Method B </b>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="MethodB" class="card shadow mb-4">

                </div>


            </div>
        </div>
    </div>
</div>