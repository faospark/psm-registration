<?php
$s3 = $this->uri->segment(3);
$form = array(
    'class' => 'form form-inline mb-4',
);
$type = array(
    'class'       => 'form-control mr-2 ' . form_error('type', ' ', ' '),
    'name'        => 'type',
    'value'       => ($s3) ? set_value('type', $mem->type) : set_value('type'),
    'id'          => 'type',
    'placeholder' => 'Membership Type'
);

$publish = array(
    'name'    => 'publish',
    'id'      => 'publish',
    'class'   => 'form-check-input',
    'value'   => '1',
    'checked' => (($s3) ? (($mem->publish) ? TRUE : FALSE) : TRUE)
);

$submit = array(
    'class' => 'btn btn-primary btn-sm',
    'name'  => 'submit',
    'value' => ($s3) ? 'Update' : 'Add'
);
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('settings', 'Back to Settings', 'class="btn btn-secondary btn-sm"'); ?>
        </div>
        <?php
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<p class="text-success">' . $members_msg . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <?php echo form_open($this->uri->uri_string(), $form); ?>
                            <div class="form-group mr-3">
                                <label for="type" class="mr-2">Type</label>
                                <?php echo form_input($type); ?>
                            </div>
                            <div class="form-check mr-3">
                                <?php echo form_checkbox($publish); ?>
                                <label class="form-check-label" for="publish">Show</label>
                            </div>
                            <?php echo form_submit($submit); ?>
                            <?php if ($s3) : ?>
                                <?php echo anchor('settings/membership', 'Cancel', 'class="btn btn-secondary btn-sm ml-2"'); ?>
                            <?php endif; ?>
                            <?php echo form_close(); ?>

                            <table class="table table-sm table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>Type</th>
                                    <th class="text-center" style="width: 15%;">Show</th>
                                    <th class="text-center" style="width: 20%;">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (is_array($membership)) : ?>
                                    <?php foreach ($membership as $member) : ?>
                                        <tr>
                                            <td><?php echo $member->type; ?></td>
                                            <td class="text-center"><?php echo $member->publish; ?></td>
                                            <td class="text-center actions">
                                                <?php echo anchor('settings/membership/edit/' . $member->MSID, 'Edit', 'class="btn btn-info btn-sm mr-1 edit"'); ?>
                                                <?php $javascript = "
                            javascript:lbdialog({
                                content: 'Are you sure do you want to delete this User-type: " . $member->type . "?',
                                cancelButton: {text: 'No'},
                                OKButton: { text: 'Yes',
                                    callback: function() {
                                        location.href = '" . base_url() . "settings/membership/delete/" . $member->MSID . "';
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