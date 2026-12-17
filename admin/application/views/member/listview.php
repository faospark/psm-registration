<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-3">
			<h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
			<div class="mt-2 mt-sm-0">
				<?php echo anchor('member/add', '<i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Add New Member', 'class="btn btn-success btn-sm shadow-sm mr-1"'); ?>
				<?php echo anchor('members', '<i class="fas fa-arrow-left fa-sm mr-1"></i> Back to Members', 'class="btn btn-secondary btn-sm shadow-sm"'); ?>
			</div>
		</div>
		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $message . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
		endif;
		$members_msg = $this->session->flashdata('members_error');
		if (!empty($members_msg)) :
			echo '<div class="alert alert-info alert-dismissible fade show py-2" role="alert">' . $members_msg . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
		endif;
		?>

		<div class="card shadow-sm border-left-primary mb-3">
			<div class="card-body py-2">
				<div class="d-flex flex-wrap align-items-center justify-content-between">
					<div class="d-flex flex-wrap my-1">
						<?php foreach (range('A', 'Z') as $letter) : ?>
							<?php $is_active = (isset($active_letter) && $active_letter === $letter); ?>
							<?php echo anchor(
								'members/letter/' . strtolower($letter),
								$letter,
								'class="btn btn-sm mr-1 my-1 px-0 text-center ' . ($is_active ? 'btn-info' : 'btn-outline-info') . '" style="width: 28px;"'
							); ?>
						<?php endforeach; ?>
					</div>
					<?php echo form_open('members/search', array('method' => 'get', 'class' => 'my-1')); ?>
					<div class="input-group input-group-sm" style="width: 260px;">
						<input type="text" name="q" class="form-control" placeholder="Search member..." value="<?php echo isset($search_query) ? htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
						<div class="input-group-append">
							<button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
						</div>
					</div>
					<?php echo form_close(); ?>
				</div>
			</div>
		</div>

		<div class="card shadow-sm mb-4">
			<div class="card-body">
				<div class="table-responsive">
					<table id="myList" class="table table-sm table-hover table-striped table-bordered" style="width: 100%">
						<thead class="thead-light">
							<tr>
								<th class="text-center" style="width: 85px;">PSM ID</th>
								<th>Member</th>
								<th style="width: 230px;">Membership</th>
								<th class="text-center" style="width: 110px;">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (is_array($members)) :
								foreach ($members as $member) : ?>
									<tr>
										<td class="text-center align-middle font-weight-bold text-gray-700"><?php echo (int) $member->UID; ?></td>
										<td class="align-middle py-2">
											<span class="font-weight-bold text-gray-900"><?php echo htmlspecialchars(ucwords((string) ($member->lastname ?? '')) . ', ' . ucwords((string) ($member->firstname ?? '')), ENT_QUOTES, 'UTF-8'); ?></span>
											<?php if (!empty($member->activated)) : ?>
												<span class="badge badge-success ml-1">Active</span>
											<?php else : ?>
												<span class="badge badge-secondary ml-1">Inactive</span>
											<?php endif; ?>
											<div class="small text-muted">
												ID: <?php echo htmlspecialchars((string) ($member->gUID ?? ''), ENT_QUOTES, 'UTF-8'); ?>
												&middot; Created: <?php echo !empty($member->created) ? date('M d, Y', strtotime((string) $member->created)) : '—'; ?>
												&middot; Last login: <?php echo (!empty($member->last_login) && strtotime((string) $member->last_login) > 0) ? date('M d, Y', strtotime((string) $member->last_login)) : 'Never'; ?>
											</div>
										</td>
										<td class="align-middle">
											<?php if (!empty($membership_types) && is_array($membership_types)) : ?>
												<select class="form-control form-control-sm quick-membership"
													data-uid="<?php echo (int) $member->UID; ?>"
													data-prev="<?php echo (int) $member->MSID; ?>">
													<?php foreach ($membership_types as $mtype) : ?>
														<option value="<?php echo (int) $mtype->MSID; ?>" <?php echo ((string) $member->MSID === (string) $mtype->MSID) ? 'selected' : ''; ?>>
															<?php echo htmlspecialchars((string) $mtype->type, ENT_QUOTES, 'UTF-8'); ?>
														</option>
													<?php endforeach; ?>
												</select>
												<small class="membership-status d-block mt-1"></small>
											<?php endif; ?>
										</td>
										<td class="actions text-center align-middle">
											<?php echo anchor(
												'member/edit/' . $member->UID,
												'<i class="fas fa-edit"></i><span class="sr-only">Edit</span>',
												'class="edit btn btn-info btn-sm text-white btn-circle mr-1"'
											); ?>
											<a href="#"
												class="delete btn btn-sm btn-circle btn-danger"
												data-uid="<?php echo (int) $member->UID; ?>"
												data-name="<?php echo htmlspecialchars((string) ($member->firstname ?? '') . ' ' . (string) ($member->lastname ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
												data-tip="Delete">
												<i class="fas fa-trash"></i><span class="sr-only">Delete</span>
											</a>
										</td>
									</tr>
							<?php endforeach;
							endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
