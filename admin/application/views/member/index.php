<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?> <small class="text-muted h6">(<?php echo number_format($memberscount); ?> total)</small></h1>
			<?php echo anchor('member/add', '<i class="fas fa-plus fa-sm text-white-50"></i> Add New Member', 'class="btn btn-success btn-sm shadow-sm"'); ?>
		</div>
		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<p class="text-success">' . $message . '</p>';
		endif;
		$members_msg = $this->session->flashdata('members_error');
		if (!empty($members_msg)) :
			echo '<p class="text-info">' . $members_msg . '</p>';
		endif;
		?>
		<div class="row">
			<div id="leftcards" class="col-lg-12 position-relative">
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="position-relative">
							<p class="mb-3">Browse registrants by recency, membership type, last name, or search directly below.</p>
							<?php echo form_open('members/search', array('method' => 'get', 'class' => '')); ?>
							<div class="input-group" style="max-width: 540px;">
								<input type="text" name="q" class="form-control" placeholder="Search by name, email, username, or PSM ID..." required>
								<div class="input-group-append">
									<button class="btn btn-primary" type="submit"><i class="fas fa-search fa-sm"></i> Search</button>
								</div>
							</div>
							<?php echo form_close(); ?>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div id="recent-members" class="card shadow mb-4">
							<div class="card-header"><span class="h6">Recent Members by the Last</span></div>
							<div class="card-body">
								<div class="position-relative">
									<?php echo anchor('members/recent-50', '50', 'class="btn btn-success btn-circle btn-lg mr-1 mb-1"'); ?>
									<?php echo anchor('members/recent-200', '200', 'class="btn btn-success btn-circle btn-lg mr-1 mb-1"'); ?>
									<?php echo anchor('members/recent-500', '500', 'class="btn btn-success btn-circle btn-lg mr-1 mb-1"'); ?>
									<?php echo anchor('members/recent-800', '800', 'class="btn btn-success btn-circle btn-lg mb-1"'); ?>
								</div>
							</div>
						</div>
						<?php if (!empty($membership_types) && is_array($membership_types)) : ?>
							<div id="by-membership-type" class="card shadow mb-4">
								<div class="card-header"><span class="h6">By Membership Type</span></div>
								<div class="card-body">
									<div class="d-flex flex-wrap">
										<?php foreach ($membership_types as $mtype) : ?>
											<?php echo anchor('members/type/' . $mtype->MSID, htmlspecialchars((string) $mtype->type, ENT_QUOTES, 'UTF-8'), 'class="btn btn-outline-primary btn-sm mr-2 mb-2"'); ?>
										<?php endforeach; ?>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>
					<div class="col-lg-6">
						<div id="by-group-letters" class="card shadow mb-4">
							<div class="card-header"><span class="h6">By Last Name</span></div>
							<div class="card-body">
								<div class="position-relative">
									<div class="mb-3">
										<?php echo anchor('members/list-a-to-d', 'A - D', 'class="btn btn-info btn-lg mr-1 mb-1"'); ?>
										<?php echo anchor('members/list-e-to-o', 'E - O', 'class="btn btn-info btn-lg mr-1 mb-1"'); ?>
										<?php echo anchor('members/list-p-to-z', 'P - Z', 'class="btn btn-info btn-lg mb-1"'); ?>
									</div>
									<hr>
									<div class="small text-muted mb-2">By Single Letter:</div>
									<div class="d-flex flex-wrap">
										<?php foreach (range('A', 'Z') as $letter) : ?>
											<?php echo anchor('members/letter/' . strtolower($letter), $letter, 'class="btn btn-outline-info btn-sm mr-1 mb-1" style="min-width: 34px;"'); ?>
										<?php endforeach; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<?php if (!empty($recent_members) && is_array($recent_members)) : ?>
					<div class="card shadow mb-4">
						<div class="card-header d-flex align-items-center justify-content-between">
							<span class="h6 mb-0">Latest 10 Registered Members</span>
							<?php echo anchor('members/recent-50', 'View Recent 50 &rarr;', 'class="btn btn-sm btn-outline-primary"'); ?>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-sm table-striped table-bordered mb-0" style="width: 100%">
									<thead>
										<tr>
											<th class="aligncenter" style="width: 85px;">PSM ID</th>
											<th>Name</th>
											<th style="width: 220px;">Membership</th>
											<th class="aligncenter" style="width: 110px;">Actions</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($recent_members as $member) : ?>
											<tr>
												<td class="aligncenter"><?php echo (int) $member->UID; ?></td>
												<td>
													<span style="font-size: 1.05rem"><?php echo htmlspecialchars(ucwords((string) ($member->lastname ?? '')) . ', ' . ucwords((string) ($member->firstname ?? '')), ENT_QUOTES, 'UTF-8'); ?></span>
													<?php if (!empty($member->activated)) : ?>
														<span class="badge badge-success ml-1">Active</span>
													<?php else : ?>
														<span class="badge badge-secondary ml-1">Inactive</span>
													<?php endif; ?>
													<br><small class="text-muted"><?php echo htmlspecialchars((string) ($member->email ?? ''), ENT_QUOTES, 'UTF-8'); ?></small>
													<br><small>ID: <?php echo htmlspecialchars((string) ($member->gUID ?? ''), ENT_QUOTES, 'UTF-8'); ?> &middot; Created: <?php echo !empty($member->created) ? date('M d, Y', strtotime((string) $member->created)) : '—'; ?></small>
												</td>
												<td>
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
												<td class="actions aligncenter">
													<?php echo anchor(
														'member/edit/' . $member->UID,
														'<i class="fas fa-edit"></i><span class="sr-only">Edit</span>',
														'class="edit btn btn-info text-white btn-circle"'
													); ?>
													<a href="#"
														class="delete btn btn-circle btn-danger"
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
	</div>
</div>
