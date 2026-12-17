<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('user/add', '<i class="fas fa-plus fa-sm text-white-50"></i> Add New', array('class' => 'btn btn-success btn-sm shadow-sm')); ?>
        </div>
        <?php
        $users_msg = $this->session->flashdata('users_error');
        if (!empty($users_msg)) :
            echo '<p class="text-success">' . $users_msg . '</p>';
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
                                    <th>Name</th>
                                    <th class="text-center">Image Thumb</th>
                                    <th>Username</th>
                                    <th>Last Login</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (is_array($users)) : ?>
                                    <?php foreach ($users as $user) : ?>
                                        <?php if ($user->username != 'admin') : ?>
                                            <tr>
                                                <td><?php echo $user->firstname . ' ' . $user->lastname; ?></td>
                                                <td class="text-center">
                                                    <?php if ($user->image) : ?>
                                                        <img src="<?php echo external_url(); ?>uploads/user/<?php echo $user->image; ?>" class="img-thumbnail" width="50" />
                                                    <?php else : ?>
                                                        <img src="<?php echo external_url(); ?>uploads/user/default.png" class="img-thumbnail" width="50" />
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $user->username; ?></td>
                                                <td><?php echo date('M d, Y', strtotime($user->created)); ?></td>
                                                <td class="text-center actions">
                                                    <?php echo anchor('user/edit/' . $user->UID, 'Edit', 'class="btn btn-info btn-sm mr-1 edit"'); ?>
                                                    <?php $javascript = "
                javascript:lbdialog({
                    content: 'Are you sure do you want to delete this User: " . $user->firstname . " " . $user->lastname . "?',
                    cancelButton: {text: 'No'},
                    OKButton: { text: 'Yes',
                        callback: function() {
                            location.href = '" . base_url() . "user/delete/" . $user->UID . "';
                        }
                    }
                })";
                                                    ?>
                                                    <?php if ($user->UID == $this->authentication->get_user_id()) : ?>
                                                        <span class="btn btn-secondary btn-sm disabled delete-disable">Delete</span>
                                                    <?php else : ?>
                                                        <a href="<?php echo $javascript; ?>" class="btn btn-danger btn-sm delete" data-tip="Delete">Delete</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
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