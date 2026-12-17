<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-file-alt mr-3"></i>Abstracts</h1>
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
        <div id="leftcards" class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-primary text-white">Summary</div>
                <div class="card-body overflow-hidden w-100">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th class="aligncenter">File No.</th>
                            <th>Title</th>
                            <th>Filename</th>
                            <th>Date</th>
                            <th>Status</th>
                            <!--                <th class="aligncenter">Actions</th>-->
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (is_array($files)) : ?>
                            <?php foreach ($files as $file) : ?>
                                <tr>
                                    <td class="aligncenter"><?php echo $file->FID; ?></td>
                                    <td><?php echo $file->title; ?></td>
                                    <td><?php echo $file->filename; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($file->date)); ?></td>
                                    <td><?php echo $file->status; ?></td>
                                    <!--                   <td class="actions">-->
                                    <?php //echo anchor('abstract/resend-receipt-confirmation/'.$this->authentication->get_user_id().'/'.$file->FID, 'Resend', 'class="view"'); ?>
                                    <!--                    --><?php //$javascript = "
                                    //                            javascript:lbdialog({
                                    //                                content: 'Are you sure do you want to delete this file: " . $file->filename . "?',
                                    //                                cancelButton: {text: 'No'},
                                    //                                OKButton: { text: 'Yes',
                                    //                                    callback: function() {
                                    //                                        location.href = '" . base_url() . "abstract/delete/" . $file->FID . "';
                                    //                                    }
                                    //                                }
                                    //                            })";
                                    //                    ?>
                                    <!--                    <a href="--><?php //echo $javascript; ?><!--" class="delete" data-tip="Delete" id='myLink'>Delete</a>-->
                                    <!--                    </td>-->
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td>Nothing to show</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="aside-1" class="col-lg-4">
            <div id="quickactions" class="card shadow mb-4">
                <div class="bg-gradient-primary card-body small">
                    <div class="pt-3 pb-3 col-12 alert-info">
                        <?php echo anchor('abstract/upload', '<i class="fa fa-upload fa-fw"></i> Submit', 'class="btn btn-info btn-lg"'); ?>
                    </div>
                </div>
            </div>
            <div id="quickactions" class="card shadow mb-4">
                <div class="bg-gradient-info card-body small">
                    <span class="float-right ml-3 text-white"><i class="fas fa-file-alt fa-2x "></i></span>
                    <h4 class="h5 m-0 font-weight-bold text-white mb-3">Recently Uploaded an Abstract? </h4>
                    <div class="pt-3 pb-3 col-12 bg-white"> Make sure that you have an updated contact information on your extended credentials section of your profile</div>
                </div>
            </div>
        </div>
     </div>
    </div>
</div>
