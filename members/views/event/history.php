
<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-history mr-3"></i>Event History</h1>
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
            <li class="nav-item"><a href="<?php echo external_url(); ?>events.html" class="nav-link ">Quick Actions</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/history.html" class="nav-link active">History</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/dragonpay.html" class="nav-link">Method A</a></li>
            <li class="nav-item"><a href="<?php echo external_url(); ?>events/make.html" class="nav-link">Method B</a></li>
        </ul>
        <div class="row">
            <div id="leftcards" class="col-lg-8">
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
                            <?php if ( is_array( $events ) ) : ?>
                            <?php foreach ( $events as $event ) : ?>
                            <tr>
                                <td class=""><small class="small bg-info text-white rounded-pill p-1"><?php echo $event->TID; ?></small></td>
                                <td class="">
                                    <?php echo $event->type; ?><br>
                                    <?php echo $event->event_type; ?><br>
                                    <?php echo $event->txnature; ?><br>

                                </td>

                                <!--<td class="aligncenter">--><?php //echo $event->amount; ?><!--</td>-->
                                <td class=""><?php echo $event->paid; ?></td>
                                <td class="">
                                    <?php if ( !empty($event->filename)) : ?>
                                        <i class="fa fa-circle text-success"></i> Uploaded
                                    <?php else : ?>
                                        <i class="fa fa-circle text-danger"></i> Empty
                                    <?php endif; ?>
                                </td>
                                <td class=""><small><?php echo date('M d, Y', strtotime($event->pdate)) . ' <br/>' . date('h:i:s a', strtotime($event->time)); ?></small></td>
                                <td class="">
                                    <?php
                                    if ( $event->status ) :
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
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-secondary card-body small">
                        <span class="float-right ml-3 text-white"><i class="fas fa-file-alt fa-2x "></i></span>
                        <h4 class="h5 m-0 font-weight-bold text-white mb-3">Recently Uploaded an Abstract? </h4>
                        <div class="pt-3 pb-3 col-12 bg-white"> Make sure that you have an updated contact information on your extended credentials section of your profile</div>
                    </div>
                </div>
                <div id="MethodA" class="shadow mb-4 d-flex flex-wrap">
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