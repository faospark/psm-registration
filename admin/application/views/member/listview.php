<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php $this->load->view('include/top-bar'); ?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
			<div>
				<?php echo anchor('member/add', '<i class="fas fa-plus fa-sm text-white-50"></i> Add New Member', 'class="btn btn-success btn-sm shadow-sm mr-1"'); ?>
				<?php echo anchor('members', 'Back to Members Manager', 'class="btn btn-secondary btn-sm shadow-sm"'); ?>
			</div>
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
				<div class="card shadow mb-4">
					<div class="card-body">
						<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
							<div class="d-flex flex-wrap mb-2 mb-md-0">
								<?php foreach (range('A', 'Z') as $letter) : ?>
									<?php $is_active = (isset($active_letter) && $active_letter === $letter); ?>
									<?php echo anchor(
										'members/letter/' . strtolower($letter),
										$letter,
										'class="btn btn-sm mr-1 mb-1 ' . ($is_active ? 'btn-info' : 'btn-outline-info') . '" style="min-width: 30px;"'
									); ?>
								<?php endforeach; ?>
							</div>
							<?php echo form_open('members/search', array('method' => 'get', 'class' => 'mb-2 mb-md-0')); ?>
							<div class="input-group input-group-sm" style="width: 260px;">
								<input type="text" name="q" class="form-control" placeholder="Search member..." value="<?php echo isset($search_query) ? htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
								<div class="input-group-append">
									<button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
								</div>
							</div>
							<?php echo form_close(); ?>
						</div>
						<table id="myList" class="table mt-4 table-sm table-striped table-bordered" style="width: 100%">
							<thead>
								<tr>
									<th class="aligncenter">PSM ID</th>
									<th>Name</th>
									<th style="width: 220px;">Membership</th>
									<th class="aligncenter">Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php if (is_array($members)) :
									foreach ($members as $member) : ?>
										<tr>
											<td class="aligncenter"><?php echo $member->UID; ?></td>
											<td class="">
												<span style="font-size: 1.1rem"><?php echo htmlspecialchars(ucwords((string) ($member->lastname ?? '')) . ', ' . ucwords((string) ($member->firstname ?? '')), ENT_QUOTES, 'UTF-8'); ?></span>
												<?php if (!empty($member->activated)) : ?>
													<span class="badge badge-success ml-1">Active</span>
												<?php else : ?>
													<span class="badge badge-secondary ml-1">Inactive</span>
												<?php endif; ?>
												<br><small>ID: <?php echo htmlspecialchars((string) ($member->gUID ?? ''), ENT_QUOTES, 'UTF-8'); ?></small>
												<br><small>created: <?php echo !empty($member->created) ? date('M d, Y', strtotime((string) $member->created)) : '—'; ?></small>
												<br><small>Last login : <?php echo (!empty($member->last_login) && strtotime((string) $member->last_login) > 0) ? date('M d, Y', strtotime((string) $member->last_login)) : 'Never'; ?></small>
											</td>
											<td>
												<?php if (!empty($membership_types) && is_array($membership_types)) : ?>
													<select class="form-control form-control-sm quick-membership"
														data-uid="<?php echo $member->UID; ?>"
														data-prev="<?php echo $member->MSID; ?>">
														<?php foreach ($membership_types as $mtype) : ?>
															<option value="<?php echo $mtype->MSID; ?>" <?php echo ((string) $member->MSID === (string) $mtype->MSID) ? 'selected' : ''; ?>>
																<?php echo htmlspecialchars($mtype->type, ENT_QUOTES, 'UTF-8'); ?>
															</option>
														<?php endforeach; ?>
													</select>
													<small class="membership-status d-block mt-1"></small>
												<?php endif; ?>
											</td>
											<td class="actions">
												<?php echo anchor(
													'member/edit/' . $member->UID,
													'<i class="fas fa-edit"></i><span class="sr-only">Edit</span>',
													'class="edit btn btn-info text-white btn-circle"'
												); ?>
												<a href="#"
													class="delete btn btn-circle btn-danger"
													data-uid="<?php echo $member->UID; ?>"
													data-name="<?php echo htmlspecialchars($member->firstname . ' ' . $member->lastname, ENT_QUOTES); ?>"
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
</div>