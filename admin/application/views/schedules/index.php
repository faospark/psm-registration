<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('schedule/add', '<i class="fas fa-plus fa-sm text-white-50"></i> Add Schedule', array('class' => 'btn btn-success btn-sm shadow-sm')); ?>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        $schedule_msg = $this->session->flashdata('schedule_msg');
        if (!empty($schedule_msg)) :
            echo '<p class="text-info">' . $schedule_msg . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <table id="myList" class="table table-sm table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th class="aligncenter">#</th>
                                    <th>Important</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th class="aligncenter">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (is_array($schedules)) : ?>
                                    <?php foreach ($schedules as $schedule) : ?>
                                        <tr>
                                            <td><?php echo $schedule->SID; ?></td>
                                            <td><?php echo $schedule->title; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($schedule->startdate)); ?></td>
                                            <td><?php echo (($schedule->enddate != '0000-00-00' && !empty($schedule->enddate)) ? date('M d, Y', strtotime($schedule->enddate)) : ''); ?></td>
                                            <td><?php echo $schedule->active; ?></td>
                                            <td class="actions">
                                                <?php echo anchor('schedule/edit/' . $schedule->SID, 'Edit', 'class="btn btn-info btn-sm mr-1"'); ?>
                                                <?php $javascript = "
                        javascript:lbdialog({
                            content: 'Are you sure do you want to delete this Schedule: " . $schedule->title . "?',
                            cancelButton: {text: 'No'},
                            OKButton: { text: 'Yes',
                                callback: function() {
                                    location.href = '" . base_url() . "schedule/delete/" . $schedule->SID . "';
                                }
                            }
                        })";
                                                ?>
                                                <a href="<?php echo $javascript; ?>" class="btn btn-danger btn-sm delete" data-tip="Delete">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
