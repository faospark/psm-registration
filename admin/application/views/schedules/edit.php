<?php
$form = array(
    'class' => 'form col-lg-8'
);

$stitle = array(
    'class' => 'form-control ' . form_error('title', ' ', ' '),
    'name'  => 'title',
    'value' => set_value('title', $schedule->title),
    'id'    => 'title'
);

$startdate = array(
    'class'       => 'form-control date ' . form_error('startdate', ' ', ' '),
    'name'        => 'startdate',
    'placeholder' => 'Choose Date',
    'value'       => set_value('startdate', $schedule->startdate),
    'id'          => 'date1',
    'readonly'    => 'true'
);

$enddate = array(
    'class'       => 'form-control date ' . form_error('enddate', ' ', ' '),
    'name'        => 'enddate',
    'placeholder' => 'Choose Date',
    'value'       => set_value('enddate', $schedule->enddate),
    'id'          => 'date2',
    'readonly'    => 'true'
);

$active = array(
    'name'    => 'active',
    'value'   => '1',
    'checked' => (($schedule->active) ? TRUE : FALSE)
);

$submit = array(
    'class' => 'btn btn-primary',
    'name'  => 'submit',
    'value' => 'Update'
);
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('schedules', 'Back to Schedules', 'class="btn btn-secondary btn-sm"'); ?>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<p class="text-danger">' . $members_msg . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>
                            <div class="form-group row">
                                <label for="title" class="col-md-3 col-form-label">Title <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($stitle); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="date1" class="col-md-3 col-form-label">Start Date <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <?php echo form_input($startdate); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="date2" class="col-md-3 col-form-label">End Date</label>
                                <div class="col-md-9">
                                    <?php echo form_input($enddate); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Active</label>
                                <div class="col-md-9 d-flex align-items-center">
                                    <?php echo form_checkbox($active); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-9 offset-md-3">
                                    <?php echo form_submit($submit); ?>
                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>