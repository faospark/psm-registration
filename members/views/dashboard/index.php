<?php $this->load->view('include/nav'); ?>
<?php
$firstname =  $member->firstname;

// We'll process this feed with all of the default options.
$feed = new SimplePie();

// Set which feed to process.
$feed->set_feed_url('https://www.psm.org.ph/feed/');
$feed->set_cache_location(APPPATH . '/cache');
// Run SimplePie.
$feed->init();

// This makes sure that the content is sent to the browser as text/html and the UTF-8 character set (since we didn't change it).
$feed->handle_content_type();

function checkIfDatePassed($targetDate) {
	$currentDate = date('Y-m-d');
	if ($currentDate > $targetDate) {
		return 'd-none hidden';
	} else {
		return '';
	}
}

// Usage examples:
//$targetDate1 = '2024-01-19';
//$targetDate2 = '2024-03-15';

// echo checkIfDatePassed($targetDate1); // Example usage 1
// echo checkIfDatePassed($targetDate2); // Example usage 2
?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php
	$this->load->view('include/top-bar');
	?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-tachometer-alt mr-3"></i>Dashboard</h1>
		</div>

		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<p class="msg success">' . $message . '</p>';
		endif;
		?>
		<?php if (!empty($membership->type) && in_array(strtolower(trim($membership->type)), array('member', 'life member'))) : ?>
			<div class="row">
				<div class="col-lg-10">
					<div class="card shadow mb-4 border-left-warning">
						<div class="card-header bg-psm53 text-white d-flex align-items-center justify-content-between py-3">
							<span><i class="fas fa-bullhorn mr-2"></i><strong>PSM Members Referendum</strong></span>
							<span class="badge badge-warning text-dark px-2 py-1">Action Required</span>
						</div>
						<div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between p-4">
							<div class="pr-md-4 mb-3 mb-md-0">
								<h5 class="font-weight-bold text-gray-800 mb-2">Proposed Amendment to Article XIII, Section 2 (Annual Convention Scheduling)</h5>
								<p class="small text-secondary mb-0">
									The Philippine Society for Microbiology, Inc. (PSM) is conducting an official referendum on the proposed amendment allowing the PSM Executive Board to schedule the Annual Convention and Scientific Meeting <strong>on any date within the month of July</strong> (instead of every third Thursday of July). Your participation is important—please cast your vote below.
								</p>
							</div>
							<div class="flex-shrink-0">
								<a href="https://docs.google.com/forms/d/e/1FAIpQLSfScqdATm9ExXT4_7MM6RoANfUcFI4rITD-wImYDcaWvRZ5IQ/viewform?usp=pp_url&entry.2128313796=<?php echo urlencode($member->gUID); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-warning btn-lg more-r text-nowrap px-4">
									<b>Cast Your Vote</b> <i class="fas fa-external-link-alt ml-2"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<div class="row">
			<div id="leftcards" class="col-lg-6">

				<div class="active-schedules" hidden>
					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th class="aligncenter">#</th>
								<th>Important</th>
								<th>Start Date</th>
								<th>End Date</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody>
							<?php if (is_array($schedules)) : ?>
								<?php foreach ($schedules as $schedule) : ?>
									<?php if ($schedule->active == 1): // Show only active schedules 
									?>
										<tr>
											<td><?php echo $schedule->SID; ?></td>
											<td><?php echo $schedule->title; ?></td>
											<td><?php echo date('M d, Y', strtotime($schedule->startdate)); ?></td>
											<td><?php echo (($schedule->enddate != '0000-00-00') ? date('M d, Y', strtotime($schedule->enddate)) : ''); ?></td>
											<td><?php echo $schedule->active; ?></td>
										</tr>
									<?php endif; ?>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div id="greetins" class="card shadow mb-4">
					<div class="card-body">
						<div class="position-relative small">
							<h4 class="h5">Welcome Back <?php //echo $this->authentication->get_username();

														echo $firstname;
														?> !</h4>
							<p><span class="float-right"><img class="img-fluid lozad animated--fade-in" style="max-width: 150px" src="/assets/img/android-chrome-192x192.png" alt="dashoard icon"></span></p>

							<p> Hope you are having a great day. Certain things have changed in Philsocmicro. <br>
								We have simplified the registration to two steps: Payment and then Form Sign-up. No more
								waiting of clearance of transaction </p>

							<p>Preferred Method of Payment are now e-wallets like Gcash and Pay/Maya as well as Bank
								transfer using your bank’s Payment facility or application. <br>
								Bank Deposit Slips are still accepted <br>
								Proof of payment should be and Image file/ screenshot of your transaction receipt or
								confimation</p>

							Our sign-up form is now powered by google workspace. <br>
							We highly encourage you to use a gmail account or any google workspace powered email
							acccount because we would require you to upload files for transactions.
							<br>
							Thank you for your insterest and have a great day.
							<style>
								.servey.Member .servey.Life {
									visibility: visible;
								}

								.servey.Non-member {
									visibility: hidden;
									display: none;
								}
							</style>
							<div class="p-3 mt-3 mb-3 bg-light border-left-primary">
								<h3 class="text-primary mb-3">
									<i class="fas fa-bullhorn mr-2"></i>Important Announcement
								</h3>

								<div class="alert alert-info mb-3 hidden d-none">
									<h5 class="hide-me">Cluster 1 Symposium</h5>

									<div class="row mt-3">
										<div class="col-md-6">
											<h6><i class="fas fa-tag mr-2"></i>Theme:</h6>
											<p class="mb-3">Microbial Innovations
												Driving Sustainability and
												Securing Planetary Health</p>

											<h6><i class="fas fa-map-marker-alt mr-2"></i>Location:</h6>
											<p class="mb-3">
												De La Salle University Laguna Campus
Laguna Boulevard, LTI Spine Road,
Barangays Biñan and Malamig,Biñan City, Laguna
											</p>
										</div>

										<div class="col-md-6">
											<h6><i class="fas fa-calendar-alt mr-2"></i>Date:</h6>
											<p class="mb-3">January 30 2027<br>8:00 AM - 3:00 PM</p>

											<h6 hidden><i class="fas fa-clock mr-2"></i>Registration Deadline:</h6>
											<p class="mb-3" hidden><strong class="text-danger">April 17, 2026</strong></p>
										</div>
									</div>
								</div>

								<div class="card d-none">
									<div class="card-header bg-success text-white">
										<h5 class="mb-0"><i class="fas fa-money-bill-wave mr-2"></i>Registration Rates</h5>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="col-md-4 text-center mb-3">
												<div class="border rounded p-3 h-100">
													<i class="fas fa-user-graduate fa-2x text-info mb-2"></i>
													<h6>Undergraduate</h6>
													<h4 class="text-info">₱5000</h4>
												</div>
											</div>
											<div class="col-md-4 text-center mb-3">
												<div class="border rounded p-3 h-100">
													<i class="fas fa-user-check fa-2x text-success mb-2"></i>
													<h6>Members</h6>
													<h4 class="text-success">₱8000</h4>
												</div>
											</div>
											<div class="col-md-4 text-center mb-3">
												<div class="border rounded p-3 h-100">
													<i class="fas fa-user fa-2x text-warning mb-2"></i>
													<h6>Non-members</h6>
													<h4 class="text-warning">₱10,000</h4>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<a class=" text-white bg-psm53 text-center text-capitalize p-3 d-block mt-3
							
							<?php
							$targetDate1 = '2026-04-17';
							echo checkIfDatePassed($targetDate1); // Example usage 1
							?>
							" style="font-size: 2.5rem; border-radius:3rem" href="<?php echo external_url(); ?>events.html"> Sign-up for Cluster 1 Symposiumss</a>
						</div>
						<div class=" mt-3 alert alert-danger small d-none" hidden>
							<p><strong>Important Notice: For PSM Members</strong></p>


							<p> We need you to participate in answering the referendum regarding rescheduling the 54th Annual Convention. if you dont not see a box named PSM Members Referendum below that has a large link that says cast vote for referendum
								If your account does not reflect your membership status, kindly email support@psm.org.ph for assistance so we can upgrade your account.</p>

							<p>Thank you for your participation!</p>


						</div>
					</div>
				</div>
				<div class="card shadow mb-4 servey <?php echo $membership->type; ?> d-none">
					<div class="card-header bg-head text-white"> PSM <?php echo $membership->type; ?>s Referendum</div>
					<div class="card-body overflow-hidden w-100">
						<p><strong>Important Notice: Referendum on Rescheduling the 54th Annual Convention</strong></p>

						<p>Dear PSM Members,</p>

						<p>We need your input on a proposed change to the dates of our 54th Annual Convention and Scientific Meeting. This form is exclusively for members. If your account does not reflect your membership status, kindly email support for assistance.</p>

						<p>Thank you for your participation!</p>

						<a class=" text-white bg-dark text-center text-capitalize p-3 d-block mt-3" style="font-size: 2.5rem; border-radius:3rem" href="https://docs.google.com/forms/d/e/1FAIpQLSdKIf-9m6rUy6kV6LZBg_0YbYVeha45S-0duE-vsQVIcpnLRQ/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>"> Cast Vote for Referendum</a>

					</div>
				</div>
				<div class="card shadow mb-4">
					<div class="card-header bg-head text-white">Invitations</div>
					<div class="card-body overflow-hidden w-100">
						<h4>Self-Generated Invitations are Back!</h4>
						<h6>We are excited to announce the return of self-generated invitations. Simply click on the event you would like to participate in:</h6>
						<div class="d-flex flex-wrap gap-2">
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSdWhHU1HAzTMaSWOO7rQsLw6XvlRvlreL0yK1ZZIxwv_fO_tw/viewform?usp=dialog" data-toggle="tooltip" title="Cluster 1 Invite" target="_blank" class=" boxI bg-info d-block text-center">
								<div class="position-relative">
									<span class="position-absolute fa-3x text-info">C1</span>
									<i class="fas fa-file fa-5x text-white"></i>
								</div>
								<small class="text-white">Download <br /> Invitation</small>
							</a>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSf3UFsV9Zr_cXAE-KTz27TQ1WXW49GLVKyx_nuR72SeWDpZkg/viewform?usp=dialog" title="Cluster 2 Invite" data-toggle="tooltip" title="Cluster 2 Invitation" class="boxI bg-success d-block text-center">
								<div class="position-relative overflow-hidden">
									<span class="position-absolute fa-3x text-success">C2</span>
									<i class="fas fa-file fa-5x text-white"></i>
								</div>
								<small class="text-white availability">Download <br /> Invitation</small>
							</a>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSdLCz_GxIuP6WFD9lcQAqvgtZJ25baMJtjZb4EZxT8UxhTaZA/viewform?usp=dialog" title="Convention Invite" data-toggle="tooltip" title="PSM Convention" class="boxI bg-psm53 d-block text-center">
								<div class="position-relative overflow-hidden ">
									<span class="position-absolute fa-1x mt-4 ml-1">PSM</span>
									<span class="position-absolute fa-3x mt-4 ml-1">55</span>
									<i class="fas fa-file fa-5x text-white"></i>
								</div>
								<small class="text-white availability">Download <br /> Invitation</small>
							</a>
						</div>
						<script>
							function checkInviteLinks() {
								document.querySelectorAll("a.boxI").forEach(anchor => {
									if (anchor.getAttribute("href") === "#") {
										// Find the child element with class "availability" inside the anchor
										let availabilityElement = anchor.querySelector(".availability");
										if (availabilityElement) {
											availabilityElement.textContent = "Not yet available";
										}
									}
								});
							}

							checkInviteLinks(); // Run the function when the page loads
						</script>
					</div>
				</div>
				<div class="card shadow mb-4 d-none">
					<div class="card-header bg-head text-white">Grant Forms</div>
					<div class="card-body overflow-hidden w-100">
						<table class="table bg-white table-sm " style="margin-bottom: 0">
							<thead>
								<tr>
									<th class="text-center"></th>
									<th>Title</th>
									<th class=""></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>TSG Deed of Undertaking <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MX3RLczR3VU4yU0U/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>Application for Thesis Subsidy Grant (TSG) <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MTjZuMEVQeXZhSGc/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>Application for Thesis Reproduction Grant (TRG) <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MMGxYM21wVFJOWUU/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div class="card shadow mb-4 d-none">
					<div class="card-header bg-head text-white">Grant Forms</div>
					<div class="card-body overflow-hidden w-100">
						<table class="table bg-white table-sm " style="margin-bottom: 0">
							<thead>
								<tr>
									<th class="text-center"></th>
									<th>Title</th>
									<th class=""></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>TSG Deed of Undertaking <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MX3RLczR3VU4yU0U/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>Application for Thesis Subsidy Grant (TSG) <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MTjZuMEVQeXZhSGc/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
								<tr>
									<td class="text-center"><i class="fas fa-file-alt fa-2x"></i></td>
									<td>Application for Thesis Reproduction Grant (TRG) <br> <small>PSM Form</small></td>
									<td class="text-center">
										<?php echo anchor('https://drive.google.com/file/d/0B5krq9FzAZ9MMGxYM21wVFJOWUU/view?usp=sharing', '<i class="fas fa-arrow-down fa-2x"></i>', 'class="view" target="_blank"'); ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				
			</div>
			<div id="sidebar" class="col-lg-4">
				<div id="quickactions" class="card shadow mb-4" style="border-radius: 1.5rem; overflow:hidden">
					<div class=" card-body" style="background-color:#232f59; ">
						<h4 class="h5 m-0 font-weight-bold text-white w-100 mb-2">Quick Actions </h4>
						<div class="row position-relative">
							<div class="col-2 text-center">
								<?php echo anchor('profile/edit', '<i class="fas  fa-user-circle fa-fw"></i><span class="sr-only">title</span>', ['title' => 'Update Profile', 'class' => 'btn-circle btn-lg btn-warning', 'data-toggle' => 'tooltip', 'data-placement' => 'top']); ?>
							</div>
							<div class="col-2 text-center">
								<?php echo anchor('events', '<i class="fas fa-calendar fa-fw"></i><span class="sr-only">Event</span>', ['title' => 'Event Sign-up', 'class' => 'btn-circle btn-lg btn-warning', 'data-toggle' => 'tooltip', 'data-placement' => 'top']); ?>
							</div>
							<div class="col-2 text-center">
								<?php echo anchor('payments', '<i class="fas  fa-credit-card fa-fw"></i><span class="sr-only">payments</span>', ['title' => 'Payments', 'class' => 'btn-circle btn-lg btn-warning', 'data-toggle' => 'tooltip', 'data-placement' => 'top']); ?>
							</div>
							<div class="col-2 text-center d-none" hidden>
								<?php echo anchor('invitations', '<i class="fas  fa-envelope-open fa-fw"></i><span class="sr-only">invitations</span>', ['title' => 'Invitations', 'class' => 'btn-circle btn-lg btn-warning', 'data-toggle' => 'tooltip', 'data-placement' => 'top']); ?>
							</div>
							<div class="col-2 text-center">
								<?php echo anchor('abstracts', '<i class="fas fa-file-alt fa-fw"></i><span class="sr-only">abstracts</span>', ['title' => 'Submit Abstracts', 'class' => 'btn-circle btn-lg btn-warning', 'data-toggle' => 'tooltip', 'data-placement' => 'top']); ?>
							</div>
						</div>
					</div>
				</div>
				<div id="warningupdate" class="card shadow mb-4">
					<div class="card-body bg-gradient-53">
						<div class="position-relative alert-primary small p-3 mb-4" hidden>
							<span class="float-right ml-3"><i class="fas fa-user fa-4x "></i></span>
							<h4>Important</h4>
							<p>To all members, please update your extended credentials on your user profile by clicking
								the button below</p>
							<?php echo anchor('profile/edit', '<i class="fa fa-edit fa-fw"></i> Update Profile', 'class="btn btn-danger btn-sm"'); ?>
						</div>
						<div class="position-relative alert-info p-3 ">
							<h3>General Reminders</h3>
							<span class="float-right ml-3"><i class="fas fa-receipt fa-4x "></i></span>
							<div class="p-3">
								<ul>
									<li>The Official Receipt will be given to you during the event that you are
										attending upon request.</li>
									<li>Failure to report Payment / use google form sign-up is considered
										non-registration</li>
									<li>Strictly NO WALK-IN Registration on any PSM event</li>
									<li>Students: Proof of status needs to be provided at time of registration.</li>
									<li>For inquiries, email at [ support@psm.org.ph ] .</li>
								</ul>
								See you!
								</p>
							</div>
						</div>
					</div>
				</div>
				<div id="sitenews" class="card shadow mb-4">
					<div class="card-header py-3">
						<h6 class="m-0 font-weight-bold text-primary">Site News <i class="d-inline-block fas fa-rss ml-lg-auto float-right c-orange"></i></h6>
					</div>
					<div class="card-body">
						<div class="bg-white pads-me">
							<ul class="list-unstyled"><?php foreach ($feed->get_items(0, 5) as $item) : ?>
									<li class="mb-1">
										<a href="<?php echo $item->get_permalink(); ?>"><?php echo $item->get_title(); ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="w-100">
							<?php
							if (is_array($schedules)) : ?>
								<table class="table table-sm small">
									<thead>
										<tr>
											<th class="aligncenter">Events</th>
											<th>Dates</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($schedules as $sched) : ?>
											<tr>
												<td><?php echo $sched->title; ?></td>
												<td><?php echo ($sched->enddate !== '0000-00-00') ? 'Starts : ' . date('F d, Y', strtotime($sched->startdate)) . '<br />Ends : ' . date('F d, Y', strtotime($sched->enddate)) : 'Starts : ' . date('F d, Y', strtotime($sched->startdate)); ?>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="card bg-gradient-53 shadow d-none" style="max-width: 600px">
					<div class="text-white p-3 small">
						<h4> PSM 52 Collectibles Now Available </h4>
						<div class="panel-body p-3">
							<img class="img image mb-4" style="width:100%" src="<?php echo base_url(); ?>assets/img/psm-52-c.png" alt="PSM 52 Items" class="float-right">
							<!-- https://docs.google.com/forms/d/e/1FAIpQLSfK6GriBoZ_4QvuWOTxuxcceC1AU1GNZnFmR5E4soNGERx-VA/viewform?usp=sf_link -->
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSfK6GriBoZ_4QvuWOTxuxcceC1AU1GNZnFmR5E4soNGERx-VA/viewform?usp=sf_link " target="_blank" class="btn btn-warning btn-lg ">
								<b>Order now </b>
							</a>
						</div>
					</div>
				</div>
				
				
			</div>

		</div>