<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('schedule/add', '<i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Add Schedule', array('class' => 'btn btn-success btn-sm shadow-sm mt-2 mt-sm-0')); ?>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $message . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        $schedule_msg = $this->session->flashdata('schedule_msg');
        if (!empty($schedule_msg)) :
            echo '<div class="alert alert-info alert-dismissible fade show py-2" role="alert">' . $schedule_msg . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header py-2 d-flex align-items-center">
                <i class="fas fa-calendar-alt text-primary mr-2"></i>
                <span class="font-weight-bold text-gray-800 small text-uppercase">Schedules</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="myList" class="table table-sm table-hover table-striped table-bordered" style="width: 100%">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 65px;">#</th>
                                <th>Title</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 130px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (is_array($schedules)) : ?>
                                <?php foreach ($schedules as $schedule) : ?>
                                    <tr>
                                        <td class="text-center align-middle font-weight-bold text-gray-700"><?php echo (int) $schedule->SID; ?></td>
                                        <td class="align-middle font-weight-bold text-gray-900"><?php echo htmlspecialchars((string) ($schedule->title ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="align-middle small"><?php echo !empty($schedule->startdate) ? date('M d, Y', strtotime((string) $schedule->startdate)) : '—'; ?></td>
                                        <td class="align-middle small"><?php echo (($schedule->enddate != '0000-00-00' && !empty($schedule->enddate)) ? date('M d, Y', strtotime((string) $schedule->enddate)) : '—'); ?></td>
                                        <td class="text-center align-middle">
                                            <?php if (!empty($schedule->active)) : ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else : ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="actions text-center align-middle">
                                            <?php echo anchor('schedule/edit/' . $schedule->SID, '<i class="fas fa-edit"></i><span class="sr-only">Edit</span>', 'class="btn btn-info btn-sm btn-circle mr-1"'); ?>
                                            <?php $safeTitle = htmlspecialchars((string) ($schedule->title ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                            <a href="javascript:lbdialog({content: 'Are you sure you want to delete this Schedule: <?php echo addslashes($safeTitle); ?>?', cancelButton: {text: 'No'}, OKButton: { text: 'Yes', callback: function() { location.href = '<?php echo base_url(); ?>schedule/delete/<?php echo (int) $schedule->SID; ?>'; } }})" class="btn btn-danger btn-sm btn-circle delete" data-tip="Delete"><i class="fas fa-trash"></i><span class="sr-only">Delete</span></a>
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
