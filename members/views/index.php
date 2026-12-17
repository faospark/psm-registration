<div id="form-login">
    <div class="logo-wrap">
        <!--<p style="color: white;"><img src="<?php /*echo external_url(); */?>images/admin/logo.png" />Welcome to PSM Online Registration!</p>-->
        <div class="logo-wrap top-bar">
            <div class="big-logo"></div>
            <div style="color: white; font-weight:bold; text-align:left; padding-left:64px">Welcome to PSM!</div>
        </div>
    </div>
    <div class="form logmennu">
        <div align="center"><?php echo anchor('login', 'Log-in'); ?></div>
        <div align="center"><?php echo anchor('sign-up', 'Sign-up'); ?></div>
    </div>
    <?php
    if (is_array($schedules)) : ?>
    <hr />
    <table style="font-size: medium; color: black;">
        <colgroup>
            <col class="t25" />
            <col class="t20" />
        </colgroup>
        <thead>
        <tr>
            <th class="aligncenter">Important</th>
            <th>Dates</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($schedules as $sched) : ?>
        <tr>
            <td><?php echo $sched->title; ?></td>
            <td><?php echo ($sched->enddate != '0000-00-00')? 'Starts : '.date('F d, Y', strtotime($sched->startdate)) .'<br />Ends : '. date('F d, Y', strtotime($sched->enddate)): 'Starts '.date('F d, Y', strtotime($sched->startdate)); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<p class="login-footer">&COPY; <?php echo anchor('http://www.armontsys.com', 'Armont Business Solutions') . ' &#149; ' . date('Y'); ?> | PSM Inc.</p>