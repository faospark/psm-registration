<?php 
    $s1 = $this->uri->segment(1);
?>
<div class="col-01" id="sidebar">
    <ul>
        <li><?php echo anchor('dashboard', 'Dashboard', ($s1 == 'dashboard') ? 'class="active"' : ""); ?></li>
        <li><?php echo anchor('abstracts', 'Abstracts', ((($s1 == 'abstracts') OR ($s1 == 'abstract')) ? 'class="active"' : "")); ?></li>
        <li><?php echo anchor('payments', 'Payments', ((($s1 == 'payments') OR ($s1 == 'payment')) ? 'class="active"' : "")); ?></li>
        <li><?php echo anchor('invitations', 'Invitations', ((($s1 == 'invitations') OR ($s1 == 'invitation')) ? 'class="active"' : "")); ?></li>
		<li><?php echo anchor('downloads', 'Downloads', ((($s1 == 'downloads') OR ($s1 == 'invitation')) ? 'class="active"' : "")); ?></li>
    </ul>
</div>
