<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
	<?php
	$this->load->view('include/top-bar');
	?>
	<div class="container-fluid">
		<div class="d-sm-flex align-items-center justify-content-between mb-4">
			<h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-file-alt mr-3"></i>Abstracts</h1>
		</div>
		<?php
		$members_msg = $this->session->flashdata('members_error');
		if (!empty($members_msg)) :
			echo '<p class="msg text-danger">' . $members_msg . '</p>';
		endif;

		$message = $this->session->flashdata('message');
		if (!empty($message)) :
			echo '<p class="text-success">' . $message . '</p>';
		endif;
		?>
		<div class="row">
			<div id="aside-1" class="col-lg-10">
				<div id="quickactions" class="card shadow mb-4" style="border-radius:1.5rem; overflow:hidden">
					<div class="bg-head card-body small">
						<div class="pt-3 pb-3 col-12 alert-info">
								<h4 class="alert-heading">Important Notice!</h4>
								<p>The old abstract submission form has been retired and replaced with our Google Workspace forms.</p>
								<p><strong>Please read the instructions/mechanics at the top of each form carefully.</strong></p>
								<hr>
								<p class="mb-0 text-danger fw-bold">⚠ Abstract submission through these forms <u>does not</u> substitute for convention registration.</p>

							<p>During the evaluation of your paper, certain categories may require you to provide proof of payment. Please note that this <strong>does not constitute event registration</strong>. You must complete the main registration form to be fully registered.</p>

							<p>If your submission is conditional (e.g., tied to special institutional funding or subject to timed release), please contact <strong>PSM</strong> via support@psm.org.ph so we can properly mark your submission and address any concerns.</p>

						</div>
					</div>
				</div>

			</div>
			<div id="leftcards" class="col-lg-10">
				<style>
					.types-mem {
						/* flex :1; */
						gap: 1rem;

					}
				</style>
				
				<div class="types-mem row m-0">
					<div class="card dock-1 bg-gradient-53 text-white col-lg-5 p-3 ">
						<div class="card-body ">
							<small class="bpc">Open</small>
							<h3>Best Paper Competition</h3>
							<p class="text">For Best Paper Competition Abstracts</p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSeqSSL_k09xrmov5kms3gLJ16Q7SC5sX_Bc5H9w1M2NAcm2oQ/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>" target="_blank" class=" pull-right btn btn-warning more-r">
								<b>Submit</b>
							</a>

						</div>

					</div>
					<div class="card dock-1 bg-gradient-53 text-white col-lg-5 p-3 ">
						<div class="card-body ">
							<small class="ts">Open</small>
							<h3>Technical Sessions</h3>
							<p class="text">For Non-competing Oral Abstracts</p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSdpAfctNU2n2beU0QfNxKcGfvcCln5tRNAfWKxvkKUpXfDXhQ/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>" target="_blank" class=" pull-right btn btn-warning more-r">
								<b>Submit</b>
							</a>
						</div>
					</div>
					
					<div class="card dock-1 bg-psm53 text-white col-lg-5 p-3 ">
						<div class="card-body ">
							<small class="ppc">Open</small>
							<h3>Best Poster Paper Competition</h3>

							<p class="text">Competing Poster Abstract Submission Form</p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSfXbdobCU_L-sAj8ljnMk4DNLUv3cMesVNW19QWAJMuxbefyg/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>" target="_blank" class=" pull-right btn btn-warning more-r">
								<b>Submit</b>
							</a>
						</div>
					</div>
					<div class="card dock-1 bg-psm53 text-white col-lg-5 p-3 ">
						<div class="card-body ">
							<small class="ncpp">Open</small>
							<h3>Non-Competing Poster Paper</h3>
							<p class="text">For Non-competing Poster Abstract Submission Form</p>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSdnPnWOwM191NsJgVowVrTaFi7BOXzfzRrIq40KBYNoYeRDjg/viewform?usp=pp_url&entry.2128313796=<?php echo $member->gUID; ?>" target="_blank" class=" pull-right btn btn-warning more-r">
								<b>Submit</b>
							</a>
						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
</div>
<style>
.bpc ,.ts ,.ppc  ,.ncpp {
	font-size: 0.8rem;
	text-transform: uppercase;
	font-weight: 800;
	opacity: 0.7;
	color: goldenrod !important;
}
.pull-right {
	float: right;
}
</style>

<script>
	// Check if current date is April 27, 2026
	const currentDate = new Date();
	const targetDate1 = new Date(2026, 3, 27); // Month is 0-indexed, so 3 = April
	const targetDate2 = new Date(2026, 4, 23); // Month is 0-indexed, so 4 = May
	
	// Check for April 27, 2026 - close bpc
	if (currentDate.getFullYear() === targetDate1.getFullYear() &&
		currentDate.getMonth() === targetDate1.getMonth() &&
		currentDate.getDate() === targetDate1.getDate()) {
		
		// Find all elements with class "bpc"
		const bpcElements = document.querySelectorAll('.bpc');
		
		// Replace "Open" with "Closed" in each element
		bpcElements.forEach(element => {
			element.textContent = element.textContent.replace(/Open/g, 'Closed');
		});
	}
	
	// Check for May 23, 2026 - close ts, ppc, and ncpp
	if (currentDate.getFullYear() === targetDate2.getFullYear() &&
		currentDate.getMonth() === targetDate2.getMonth() &&
		currentDate.getDate() === targetDate2.getDate()) {
		
		// Find all elements with classes "ts", "ppc", and "ncpp"
		const elements = document.querySelectorAll('.ts, .ppc, .ncpp');
		
		// Replace "Open" with "Closed" in each element
		elements.forEach(element => {
			element.textContent = element.textContent.replace(/Open/g, 'Closed');
		});
	}
</script>