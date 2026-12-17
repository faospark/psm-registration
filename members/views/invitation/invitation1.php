<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>
<body>
<img src="https://registration.psm.org.ph/images/invitation/header51.png" width="900" />


<table width="800px" border="0px" cellspacing="1px" cellpadding="10px" >
    <tr>
        <td width="250px" valign="top" style="font-size: xx-small;" align="center">
<?php require_once 'officers.php'?>
        </td>
        <td valign="top">
<pre>

<?php echo date('d F Y'); ?>

<b><?php echo $member->title . ' ' . $member->firstname . ' ' . $member->lastname; ?></b>
<?php echo $member->affiliation; ?><br>
<?php echo word_wrap($member->aff_address, 30); ?><br>
Dear <?php echo $member->title . ' ' . $member->lastname; ?>:

Greetings!

The Philippine Society for Microbiology, Inc (PSM) will be having its 51st Annual Convention and Scientific Meeting on July 21-22, 2022 via online or virtual platform. The theme for this year is “Onward PSM 100: Revitalizing the Landscape of Research and Education through Microbiology in the Philippines”.

In line with this, we are pleased to invite you to join us in this year’s virtual gathering of microbiologists to share with you some valuable scientific knowledge and updates relevant to microbiology research and education. We have a very good line up of invited experts in different fields of microbiology for our speakers.
For more details about the registration process, convention fees and payment details, please visit the link below.
https://www.psm.org.ph/psm-events/psm-51/

We look forward to your attendance in this event. For more details and announcements, please visit the PSM’s official website at www.psm.org.ph and the official PSM Facebook page https://www.facebook.com/philsocmicro.


Very truly yours,


<img  src="https://registration.psm.org.ph/images/invitation/pess.png">
<span style="display: none ;"><b>Donna May D. Papa, RMT, PhD, DPAM</b>
Over-all Congress Organizer
President
Philippine Society for Microbiology F.Y. 2021-2022</span>


</pre>
        </td>
    </tr>
</table>

</body>
</html>
