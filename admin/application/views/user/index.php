<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
            <?php echo anchor('user/add', '<i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Add Administrator', array('class' => 'btn btn-success btn-sm shadow-sm mt-2 mt-sm-0')); ?>
        </div>
        <?php
        $users_msg = $this->session->flashdata('users_error');
        if (!empty($users_msg)) :
            echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $users_msg . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header py-2 d-flex align-items-center">
                <i class="fas fa-user-shield text-primary mr-2"></i>
                <span class="font-weight-bold text-gray-800 small text-uppercase">Administrator Accounts</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="myList" class="table table-sm table-hover table-striped table-bordered" style="width: 100%">
                        <thead class="thead-light">
                            <tr>
                                <th>Name</th>
                                <th class="text-center" style="width: 80px;">Photo</th>
                                <th>Username</th>
                                <th>Created</th>
                                <th class="text-center" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (is_array($users)) : ?>
                                <?php foreach ($users as $user) : ?>
                                    <?php if ($user->username != 'admin') : ?>
                                        <tr>
                                            <td class="align-middle font-weight-bold text-gray-900"><?php echo htmlspecialchars((string) ($user->firstname ?? '') . ' ' . (string) ($user->lastname ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="text-center align-middle">
                                                <?php $img = !empty($user->image) ? $user->image : 'default.png'; ?>
                                                <img src="<?php echo external_url(); ?>uploads/user/<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail rounded-circle" width="42" height="42" style="object-fit: cover;" alt="Avatar" />
                                            </td>
                                            <td class="align-middle"><?php echo htmlspecialchars((string) ($user->username ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="align-middle small"><?php echo !empty($user->created) ? date('M d, Y', strtotime((string) $user->created)) : '—'; ?></td>
                                            <td class="text-center align-middle actions">
                                                <?php echo anchor('user/edit/' . $user->UID, '<i class="fas fa-edit"></i><span class="sr-only">Edit</span>', 'class="btn btn-info btn-sm btn-circle mr-1 edit"'); ?>
                                                <?php if ($user->UID == $this->authentication->get_user_id()) : ?>
                                                    <span class="btn btn-secondary btn-sm btn-circle disabled delete-disable" title="Cannot delete active account"><i class="fas fa-trash"></i></span>
                                                <?php else : ?>
                                                    <?php $safeName = htmlspecialchars((string) ($user->firstname ?? '') . ' ' . (string) ($user->lastname ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                                    <a href="javascript:lbdialog({content: 'Are you sure you want to delete this User: <?php echo addslashes($safeName); ?>?', cancelButton: {text: 'No'}, OKButton: { text: 'Yes', callback: function() { location.href = '<?php echo base_url(); ?>user/delete/<?php echo (int) $user->UID; ?>'; } }})" class="btn btn-danger btn-sm btn-circle delete" data-tip="Delete"><i class="fas fa-trash"></i><span class="sr-only">Delete</span></a>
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
