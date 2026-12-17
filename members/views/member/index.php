<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php
	$this->load->view('include/top-bar');
	?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-user-circle mr-3"></i>Member's Profile
			</h1>
		</div>
		<?php
		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<p class="text-success">' . $message . '</p>';
		endif;
		?>
		<div class="row">
			<div id="leftcards" class="col-lg-4" style="display: grid; place-items: center ;">
				<div id="greetins" class="card shadow mb-4 w-100" style="/* width: calc(100% - 2rem) ; */">
					<div style="width: 100%; height: 8rem;" class="profbg"></div>
					<style>
						.profbg {
							background-color: #ffffff;
							background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25'%3E%3Cdefs%3E%3ClinearGradient id='a' gradientUnits='userSpaceOnUse' x1='0' x2='0' y1='0' y2='100%25' gradientTransform='rotate(240)'%3E%3Cstop offset='0' stop-color='%23ffffff'/%3E%3Cstop offset='1' stop-color='%23249BFF'/%3E%3C/linearGradient%3E%3Cpattern patternUnits='userSpaceOnUse' id='b' width='540' height='450' x='0' y='0' viewBox='0 0 1080 900'%3E%3Cg fill-opacity='0.1'%3E%3Cpolygon fill='%23444' points='90 150 0 300 180 300'/%3E%3Cpolygon points='90 150 180 0 0 0'/%3E%3Cpolygon fill='%23AAA' points='270 150 360 0 180 0'/%3E%3Cpolygon fill='%23DDD' points='450 150 360 300 540 300'/%3E%3Cpolygon fill='%23999' points='450 150 540 0 360 0'/%3E%3Cpolygon points='630 150 540 300 720 300'/%3E%3Cpolygon fill='%23DDD' points='630 150 720 0 540 0'/%3E%3Cpolygon fill='%23444' points='810 150 720 300 900 300'/%3E%3Cpolygon fill='%23FFF' points='810 150 900 0 720 0'/%3E%3Cpolygon fill='%23DDD' points='990 150 900 300 1080 300'/%3E%3Cpolygon fill='%23444' points='990 150 1080 0 900 0'/%3E%3Cpolygon fill='%23DDD' points='90 450 0 600 180 600'/%3E%3Cpolygon points='90 450 180 300 0 300'/%3E%3Cpolygon fill='%23666' points='270 450 180 600 360 600'/%3E%3Cpolygon fill='%23AAA' points='270 450 360 300 180 300'/%3E%3Cpolygon fill='%23DDD' points='450 450 360 600 540 600'/%3E%3Cpolygon fill='%23999' points='450 450 540 300 360 300'/%3E%3Cpolygon fill='%23999' points='630 450 540 600 720 600'/%3E%3Cpolygon fill='%23FFF' points='630 450 720 300 540 300'/%3E%3Cpolygon points='810 450 720 600 900 600'/%3E%3Cpolygon fill='%23DDD' points='810 450 900 300 720 300'/%3E%3Cpolygon fill='%23AAA' points='990 450 900 600 1080 600'/%3E%3Cpolygon fill='%23444' points='990 450 1080 300 900 300'/%3E%3Cpolygon fill='%23222' points='90 750 0 900 180 900'/%3E%3Cpolygon points='270 750 180 900 360 900'/%3E%3Cpolygon fill='%23DDD' points='270 750 360 600 180 600'/%3E%3Cpolygon points='450 750 540 600 360 600'/%3E%3Cpolygon points='630 750 540 900 720 900'/%3E%3Cpolygon fill='%23444' points='630 750 720 600 540 600'/%3E%3Cpolygon fill='%23AAA' points='810 750 720 900 900 900'/%3E%3Cpolygon fill='%23666' points='810 750 900 600 720 600'/%3E%3Cpolygon fill='%23999' points='990 750 900 900 1080 900'/%3E%3Cpolygon fill='%23999' points='180 0 90 150 270 150'/%3E%3Cpolygon fill='%23444' points='360 0 270 150 450 150'/%3E%3Cpolygon fill='%23FFF' points='540 0 450 150 630 150'/%3E%3Cpolygon points='900 0 810 150 990 150'/%3E%3Cpolygon fill='%23222' points='0 300 -90 450 90 450'/%3E%3Cpolygon fill='%23FFF' points='0 300 90 150 -90 150'/%3E%3Cpolygon fill='%23FFF' points='180 300 90 450 270 450'/%3E%3Cpolygon fill='%23666' points='180 300 270 150 90 150'/%3E%3Cpolygon fill='%23222' points='360 300 270 450 450 450'/%3E%3Cpolygon fill='%23FFF' points='360 300 450 150 270 150'/%3E%3Cpolygon fill='%23444' points='540 300 450 450 630 450'/%3E%3Cpolygon fill='%23222' points='540 300 630 150 450 150'/%3E%3Cpolygon fill='%23AAA' points='720 300 630 450 810 450'/%3E%3Cpolygon fill='%23666' points='720 300 810 150 630 150'/%3E%3Cpolygon fill='%23FFF' points='900 300 810 450 990 450'/%3E%3Cpolygon fill='%23999' points='900 300 990 150 810 150'/%3E%3Cpolygon points='0 600 -90 750 90 750'/%3E%3Cpolygon fill='%23666' points='0 600 90 450 -90 450'/%3E%3Cpolygon fill='%23AAA' points='180 600 90 750 270 750'/%3E%3Cpolygon fill='%23444' points='180 600 270 450 90 450'/%3E%3Cpolygon fill='%23444' points='360 600 270 750 450 750'/%3E%3Cpolygon fill='%23999' points='360 600 450 450 270 450'/%3E%3Cpolygon fill='%23666' points='540 600 630 450 450 450'/%3E%3Cpolygon fill='%23222' points='720 600 630 750 810 750'/%3E%3Cpolygon fill='%23FFF' points='900 600 810 750 990 750'/%3E%3Cpolygon fill='%23222' points='900 600 990 450 810 450'/%3E%3Cpolygon fill='%23DDD' points='0 900 90 750 -90 750'/%3E%3Cpolygon fill='%23444' points='180 900 270 750 90 750'/%3E%3Cpolygon fill='%23FFF' points='360 900 450 750 270 750'/%3E%3Cpolygon fill='%23AAA' points='540 900 630 750 450 750'/%3E%3Cpolygon fill='%23FFF' points='720 900 810 750 630 750'/%3E%3Cpolygon fill='%23222' points='900 900 990 750 810 750'/%3E%3Cpolygon fill='%23222' points='1080 300 990 450 1170 450'/%3E%3Cpolygon fill='%23FFF' points='1080 300 1170 150 990 150'/%3E%3Cpolygon points='1080 600 990 750 1170 750'/%3E%3Cpolygon fill='%23666' points='1080 600 1170 450 990 450'/%3E%3Cpolygon fill='%23DDD' points='1080 900 1170 750 990 750'/%3E%3C/g%3E%3C/pattern%3E%3C/defs%3E%3Crect x='0' y='0' fill='url(%23a)' width='100%25' height='100%25'/%3E%3Crect x='0' y='0' fill='url(%23b)' width='100%25' height='100%25'/%3E%3C/svg%3E");
							background-attachment: fixed;
							background-size: cover;
							/* filter: hue-rotate(271deg); */
						}
					</style>
					<div class="card-header arge text-right">
						PSM ID <?php echo $member->gUID; ?>
					</div>
					<div class="card-body">
						<div class="position-relative text-secondary">
							<div class="">
								<div class="pt-3 pb-3 alert-info text-center id-pic">
									<?php if ($member->image) : ?>
										<img src="<?php echo external_url(); ?>uploads/member/<?php echo $member->image; ?>?nocache=<?php echo time() ?>" width="100" style="max-height: 100px" class="img-circle img-fluid rounded-circle" />
									<?php else : ?>
										<img src="<?php echo external_url(); ?>/uploads/member/default.png" width="100" class="img-circle img-fluid rounded-circle" />
									<?php endif; ?>
								</div>
								<div class="p-3">
								
									<h3 class=""> <?php echo  $member->firstname . ' ' . $member->lastname; ?>
									</h3>
									<div class="font-italic" ">
								<span style="font-size: 1.5rem"><?php echo $membership->type; ?> </span>
											<button class="badge-pill bg-warning text-black small" data-toggle="modal" data-target="#exampleModal">Change</button>
										</div>
									<div class=""><strong>Chapter</strong> : 
										<?php echo ucwords($member->chapter); ?>  </div>
									<div class=""><strong>Division</strong> : 
										<?php echo ucwords($member->division); ?> </div>
									<div class="" hidden><strong>Date Registered :</strong>
										<?php echo date('M d, Y', strtotime($member->created)); ?> </div>
			


									<!-- Modal -->
									<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
										<div class="modal-dialog modal-dialog-centered" role="document">
											<div class="modal-content">
												<div class="modal-header text-white bg-psm53-m">
													<h5 class="modal-title" id="exampleModalLabel">For Members and Life Members</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true" class="text-white">&times;</span>
													</button>
												</div>
												<div class="modal-body">
												Good day,<br>
<br>
If you happen to be a member or a life member but it is still not reflecting on the dashboard, please do not hesitate to email us at <a href="mailto:support@psm.org.ph">support@psm.org.ph</a>. Make sure to attach your certificate of membership or life membership.
<br><br>
For non-members, please use the appropriate form on the right side of this page.

<!--Assuming there is a form element with id="form" on the right side of the page-->





												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												</div>
											</div>
										</div>
									</div>

								</div>
							</div>
							<div class="panel-footer pl-3 pr-3">
								<?php echo anchor('profile/edit', 'Update Profile', 'class="btn bg-psm53-b" style="border-radius:2rem"'); ?>
							</div>
						</div>
					</div>
				</div>

			</div>
			<div class="col-lg-6">
				<div class="types-mem row m-0 <?php echo $membership->type; ?> ">
					<div class="card dock-1 bg-psm53 text-white col-lg-6 p-3 ">
						<div class="card-body ">
							<h3>Membership Application</h3>
							<span class="float-right" hidden><button data-toggle="modal" data-target="#dragonModal" class="btn btn-primary rounded-circle"><i class="fas fa-list-ul"></i> <span class="sr-only">toggle list of dragonpay options</span></button></span>
							<p class="text">Do you want to become a member of the Society? click the form to get started </p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSchv_7i25WVWRrVKnAaN-m2mXHter1WJHlt6Xt5mHfUI_lrcg/viewform?usp=pp_url&entry.1397100074=<?php echo $member->gUID; ?>" target="_blank" class="btn btn-warning more-r">
								<b>Become a Member</b>
							</a>

						</div>

					</div>
					<div class="card dock-2 bg-psm53-s text-white col-lg-6 p-3">
						<div class="card-body">
							<h3>Annual Due</h3>
							<p class="text">For Existing members please pay your Membership Annual due here </p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSddiuCwhx-Su0d-jvTjZJGSqwgKTfnUqOtFUzoCAUlKEqwykg/viewform?usp=pp_url&entry.1397100074=<?php echo $member->gUID; ?>" target="_blank" class="btn btn-warning more-r">
								<b>Pay Annual Due </b>
							</a>

						</div>
					</div>
					<div class="card dock-3 bg-psm53-s text-white col-lg-6 p-3">
						<div class="card-body">
							<h3>Lifetime Membership</h3>
							<p class="text small">Requires at least 1 year or membership and or proof of membership on upload , exempts a member for paying annual dues </p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSfWl8X79wdwWg4kmQydzhwaX1uLK79SRynxCmaobOpxTuwViQ/viewform?usp=pp_url&entry.1397100074=<?php echo $member->gUID; ?>" target="_blank" class="btn btn-warning more-r ">
								<b>Become a Life Member</b>
							</a>

						</div>
					</div>
					<div class="card dock-4 bg-psm53 text-white col-lg-6 p-3">
						<div class="card-body">
							<h3>Information</h3>
							<div class="d-flex flex-wrap justify-content-center">
								<div class="col-2 text-center">
									<?php echo anchor('https://www.psm.org.ph/grants/trg/', 'TSG', ['title' => 'Thesis Reproduction Grant', 'class' => 'btn-circle btn-lg btn-circle btn-lg bg-psm53-s text-white']); ?>
								</div>
								<div class="col-2 text-center">
									<?php echo anchor('https://www.psm.org.ph/grants/tsg/', 'TRG', ['title' => 'Thesis Subsidy Grant', 'class' => 'btn-circle btn-lg btn-circle btn-lg bg-psm53-s text-white']); ?>
								</div>
								<div class="col-2 text-center">
									<?php echo anchor('https://www.psm.org.ph/grants/yrg/', 'YRG', ['title' => 'Young Researchers Grant', 'class' => 'btn-circle btn-lg btn-circle btn-lg bg-psm53-s text-white']); ?>
								</div>
								<div class="col-2 text-center">
									<?php echo anchor('https://www.psm.org.ph/guides-notes-faqs/', 'FAQs', ['title' => 'Frequently Asked Questions', 'class' => 'btn-circle btn-lg btn-warning']); ?>
								</div>
								<div class="col-2 text-center">
									<?php echo anchor('profile/resend-registration-confirmation', '<i class="fa fa-paper-plane fa-fw"></i> <span class="sr-only">Resend Account Confirmation</span>', 'class="btn-circle btn-lg btn-info"'); ?>
								</div>
							</div>
						</div>
					</div>
					<div></div>


				</div>
			</div>
		</div>
		<?php if (!empty($membership->type) && in_array(strtolower(trim($membership->type)), array('member', 'life member'))) : ?>
			<div class="row mt-4">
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
	</div>
	<div class="modal fade" id="dragonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header bg-gradient-primary text-white">
					<h5 class="modal-title" id="exampleModalLabel">List of Payment Options via Dragonpay</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true" class="text-white">&times;</span>
					</button>
				</div>
				<div class="modal-body small">
					Dragonpay Prepaid Credits <br>
					<br>
					------ ONLINE BANKING AND E-WALLET ------<br>
					BDO Internet Banking<br>
					Metrobankdirect<br>
					Chinabank Online<br>
					Landbank ATM Online<br>
					Maybank Online Banking<br>
					PSBank Online<br>
					RCBC Online Banking<br>
					RobinsonsBank Online Bills Payment<br>
					Unionbank Internet Banking (NEW)<br>
					UCPB Connect<br>
					Coins.ph Wallet / Bitcoin<br>
					GrabPay<br><br>
					----- OVER-THE-COUNTER/ATM BANKING -----<br><br>
					Banco de Oro ATM<br>
					BDO Cash Deposit w/ Ref<br>
					Metrobank Cash Payment<br>
					AUB Online/Cash Payment<br>
					Chinabank ATM/Cash Payment<br>
					EastWest Online/Cash Payment<br>
					Landbank Cash Payment<br>
					PNB Internet Banking Bills Payment<br>
					PNB Cash Payment<br>
					RCBC Cash Payment<br>
					RobinsonsBank Cash Payment<br>
					RCBC Savings Cash Payment<br>
					Security Bank Cash Payment<br>
					Unionbank Cash Payment<br>
					UCPB ATM/Cash Payment<br>
					----- OVER-THE-COUNTER OTHERS -----<br><br>
					Bayad Center<br>
					LBC<br>
					SM Dept/Supermarket/Savemore Counter<br>
					Cebuana Lhuillier Bills Payment<br>
					M. Lhuillier<br>
					Robinsons Dept Store<br>
					ECPay (Pawnshops, Payment Centers)<br>
					RuralNet Banks and Coops<br>
					----- MORE -----<br><br>
					GCash<br>
				</div>
				<div class="modal-footer">
				</div>
			</div>
		</div>
	</div>
</div>
