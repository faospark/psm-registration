<?php
if (is_array($schedules)) : ?>
    <hr />
    <table class="table">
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
                <td><?php echo ($sched->enddate != '0000-00-00')? 'Starts : '.date('F d, Y', strtotime($sched->startdate)) .'<br />Ends : '. date('F d, Y', strtotime($sched->enddate)): 'Starts : '.date('F d, Y', strtotime($sched->startdate)); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>