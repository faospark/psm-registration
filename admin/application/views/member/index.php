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
		<div class="card shadow mb-4">
			<div class="card-body">
				<div class="row align-items-end mb-3">
					<div class="col-md-4 mb-2 mb-md-0">
						<label for="filterMsid" class="small font-weight-bold text-muted mb-1">Membership Type</label>
						<select id="filterMsid" class="form-control form-control-sm">
							<option value="">All Membership Types</option>
							<?php if (!empty($membership_types) && is_array($membership_types)) : ?>
								<?php foreach ($membership_types as $mtype) : ?>
									<option value="<?php echo (int) $mtype->MSID; ?>"><?php echo htmlspecialchars((string) $mtype->type, ENT_QUOTES, 'UTF-8'); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
					</div>
					<div class="col-md-3 mb-2 mb-md-0">
						<label for="filterStatus" class="small font-weight-bold text-muted mb-1">Account Status</label>
						<select id="filterStatus" class="form-control form-control-sm">
							<option value="">All Statuses</option>
							<option value="1">Active</option>
							<option value="0">Inactive</option>
						</select>
					</div>
					<div class="col-md-5 text-md-right">
						<button type="button" id="resetMemberFilters" class="btn btn-outline-secondary btn-sm">
							<i class="fas fa-undo fa-sm"></i> Reset Filters
						</button>
					</div>
				</div>
				<div class="mb-3">
					<div class="small font-weight-bold text-muted mb-1">Last Name Letter</div>
					<div class="d-flex flex-wrap" id="memberLetterFilter">
						<button type="button" class="btn btn-sm btn-info mr-1 mb-1 member-letter-btn" data-letter="">All</button>
						<?php foreach (range('A', 'Z') as $letter) : ?>
							<button type="button" class="btn btn-sm btn-outline-info mr-1 mb-1 member-letter-btn" data-letter="<?php echo $letter; ?>" style="min-width: 30px;"><?php echo $letter; ?></button>
						<?php endforeach; ?>
					</div>
				</div>
				<table id="membersServerTable" class="table table-sm table-striped table-bordered" style="width: 100%">
					<thead>
						<tr>
							<th class="aligncenter" style="width: 90px;">PSM ID</th>
							<th>Name</th>
							<th style="width: 230px;">Membership</th>
							<th class="aligncenter" style="width: 110px;">Actions</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<script>
	window.PSM_MEMBERSHIP_TYPES = <?php echo json_encode(!empty($membership_types) ? array_map(function($t) {
		return array('msid' => (int) $t->MSID, 'type' => (string) $t->type);
	}, $membership_types) : array()); ?>;
</script>
