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

    The Philippine Society for Microbiology, Inc., (PSM) will be holding its Cluster 2 Symposium on March 21, 2020 (Saturday) at the 4/F The Verdure, Henry Sy, Sr. Hall, De La Salle University with the theme, “Microbiology: From Concepts to Applications Towards Sustainable Development”.

    No Poverty, Zero Hunger, Responsible Consumption and Production, Life On Land, and Life Below Water - these are just some of the Sustainable Development Goals which are part of the United Nations' 2030 Agenda. Embracing these agenda, the scientific community is now gearing towards attaining these goals, and Microbiology is at the forefront of creating concepts that would help bridge the roads leading to a more sustainable future. The applications of microbiology are fundamental to the global transformation that the Sustainable Development Goals aim to achieve.

    In this regard and in behalf of PSM, I would like to cordially invite you to participate in our event. The PSM Cluster 2 Symposium has invited speakers that are known experts in the field of Agricultural-, Aquatic-, Environmental-, and Industrial Microbiology.

    Please note that PSM will not cover the costs of any of the fees related to your participation in the symposium.  Costs related to travel, accommodation, transportation and symposium registration will be the responsibility of the participant or his Institution.

    Thank you very much and we hope to see you on March 21, 2020!



Sincerely,
<img src="https://registration.psm.org.ph/images/invitation/sir-jordan-sig.png" />
<b>Christian Jordan O. dela Rosa, MSc</b>
Chair, Cluster 2 Symposium

</pre>
        </td>
    </tr>
</table>

</body>
</html>
<?php //print_r($member) ; ?>


