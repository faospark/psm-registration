<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-3">
			<div>
				<h1 class="h3 mb-0 text-gray-800 d-inline-block"><?php echo $title; ?></h1>
				<span class="badge badge-primary badge-pill ml-2 align-middle" style="font-size: 0.85rem;"><?php echo number_format($memberscount); ?> total</span>
			</div>
			<?php echo anchor('member/add', '<i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Add New Member', 'class="btn btn-success btn-sm shadow-sm mt-2 mt-sm-0"'); ?>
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

		<!-- Search & Quick Recency Bar -->
		<div class="card shadow-sm border-left-primary mb-3">
			<div class="card-body py-3">
				<div class="row align-items-center">
					<div class="col-lg-6 mb-2 mb-lg-0">
						<?php echo form_open('members/search', array('method' => 'get', 'class' => 'mb-0')); ?>
						<div class="input-group">
							<input type="text" name="q" class="form-control" placeholder="Search by name, email, username, or PSM ID..." required>
							<div class="input-group-append">
								<button class="btn btn-primary" type="submit"><i class="fas fa-search fa-sm mr-1"></i> Search</button>
							</div>
						</div>
						<?php echo form_close(); ?>
					</div>
					<div class="col-lg-6 d-flex flex-wrap align-items-center justify-content-lg-end">
						<span class="small font-weight-bold text-muted text-uppercase mr-2 mb-1 mb-lg-0">Recent:</span>
						<div class="btn-group btn-group-sm" role="group" aria-label="Recent members">
							<?php echo anchor('members/recent-50', '50', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('members/recent-200', '200', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('members/recent-500', '500', 'class="btn btn-outline-success font-weight-bold"'); ?>
							<?php echo anchor('members/recent-800', '800', 'class="btn btn-outline-success font-weight-bold"'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Equal-Height Browse Filters -->
		<div class="row mb-3">
			<?php if (!empty($membership_types) && is_array($membership_types)) : ?>
				<div class="col-lg-4 mb-3 mb-lg-0">
					<div class="card shadow-sm h-100">
						<div class="card-header py-2 d-flex align-items-center">
							<i class="fas fa-id-badge text-primary mr-2"></i>
							<span class="font-weight-bold text-gray-800 small text-uppercase">By Membership Type</span>
						</div>
						<div class="card-body py-3 d-flex flex-wrap align-content-start">
							<?php foreach ($membership_types as $mtype) : ?>
								<?php echo anchor('members/type/' . (int) $mtype->MSID, htmlspecialchars((string) $mtype->type, ENT_QUOTES, 'UTF-8'), 'class="btn btn-outline-primary btn-sm mr-2 mb-2"'); ?>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>
			<div class="<?php echo (!empty($membership_types) && is_array($membership_types)) ? 'col-lg-8' : 'col-lg-12'; ?>">
				<div class="card shadow-sm h-100">
					<div class="card-header py-2 d-flex align-items-center justify-content-between">
						<div>
							<i class="fas fa-sort-alpha-down text-info mr-2"></i>
							<span class="font-weight-bold text-gray-800 small text-uppercase">By Last Name</span>
						</div>
						<div class="btn-group btn-group-sm" role="group" aria-label="Last name ranges">
							<?php echo anchor('members/list-a-to-d', 'A–D', 'class="btn btn-info font-weight-bold"'); ?>
							<?php echo anchor('members/list-e-to-o', 'E–O', 'class="btn btn-info font-weight-bold"'); ?>
							<?php echo anchor('members/list-p-to-z', 'P–Z', 'class="btn btn-info font-weight-bold"'); ?>
						</div>
					</div>
					<div class="card-body py-2 d-flex flex-wrap align-items-center">
						<?php foreach (range('A', 'Z') as $letter) : ?>
							<?php echo anchor('members/letter/' . strtolower($letter), $letter, 'class="btn btn-outline-info btn-sm mr-1 my-1 px-0 text-center" style="width: 30px;"'); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>

		<!-- Latest 10 Registered Members -->
		<?php if (!empty($recent_members) && is_array($recent_members)) : ?>
			<div class="card shadow-sm mb-4">
				<div class="card-header py-2 d-flex align-items-center justify-content-between">
					<div>
						<i class="fas fa-user-clock text-success mr-2"></i>
						<span class="font-weight-bold text-gray-800 small text-uppercase">Latest 10 Registered Members</span>
					</div>
					<?php echo anchor('members/recent-50', 'View Recent 50 &rarr;', 'class="btn btn-sm btn-outline-primary py-0 px-2"'); ?>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-sm table-hover table-striped mb-0" style="width: 100%">
							<thead class="thead-light">
								<tr>
									<th class="text-center" style="width: 85px;">PSM ID</th>
									<th>Member</th>
									<th style="width: 230px;">Membership</th>
									<th class="text-center" style="width: 110px;">Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($recent_members as $member) : ?>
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
												<?php echo htmlspecialchars((string) ($member->email ?? ''), ENT_QUOTES, 'UTF-8'); ?>
												&middot; ID: <?php echo htmlspecialchars((string) ($member->gUID ?? ''), ENT_QUOTES, 'UTF-8'); ?>
												&middot; <?php echo !empty($member->created) ? date('M d, Y', strtotime((string) $member->created)) : '—'; ?>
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
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
