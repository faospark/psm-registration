<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>
<body>
<img src="https://registration.psm.org.ph/images/invitation/header2.png" width="800px" height="137px" />
<table width="800px" border="0px" cellspacing="1px" cellpadding="10px" >
    <tr>
        <td width="250px" valign="top" style="font-size: xx-small;" align="center">
            <?php require_once 'officers.php'?>
        </td>
        <td valign="top">
<pre>
<?php echo date('d F Y'); ?>


<b><?php echo $member->title . ' ' . $member->firstname . ' ' . $member->lastname; ?></b>
<?php echo $member->affiliation; ?> <br/>
<?php echo word_wrap($member->aff_address, 30); ?>

Dear <?php echo $member->title . ' ' . $member->lastname; ?>;

Greetings! 

The Philippine Society for Microbiology (PSM) would like to formally invite you to attend/participate in the coming PSM Cluster 1 Symposium with the theme “Moving Forward: Microbiology Breakthroughs Towards a Sustainable and Innovative Future” on December 3, 2022, via hybrid platform, with the physical venue at the Ricardo and Dr. Rosita Leong Hall Auditorium, Ateneo de Manila University, Katipunan Avenue, Loyola Heights, Quezon City.

The symposium will feature talks related to trends and practices in five microbiology sub-disciplines namely Food Microbiology, Medical Microbiology, Basic Microbiology,
Veterinary Microbiology, and Microbiology Education.

Please note that PSM will not cover the cost of any of the fees related to your participation in the symposium. Costs related to travel, accommodation, transportation, and symposium registration will be the responsibility of the participant or his Institution.


Sincerely,
<img src="https://registration.psm.org.ph/images/invitation/maam-carmi.png" />
<b>Carmela Vannette B. Vicera, MSc</b>
PSM Cluster 1 Chair
FY <?php echo date('Y'); ?>-2022

</pre>
        </td>
    </tr>
</table>

</body>
</html>
<?php //print_r($member) ; ?>


