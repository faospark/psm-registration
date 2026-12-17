<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>
<body>
<img src="<?php echo base_url().'images/invitation/header1.jpg'; ?>" height="200px" width="800px" />
<table width="800px" border="0px" cellspacing="1px" cellpadding="10px" >
    <tr>
        <td width="250px" valign="top" style="font-size: xx-small;" align="center">
<pre style="color: #293e5d;">
<p style="font-size: 120%">
<b>BOARD OF  DIRECTORS</b>
2014 -2015
<b>___________________</b></p>
Windell L. Rivera, PhD, FPAM
<i>President</i>

Marian P. de Leon, PhD
<i>Vice President</i>

Pierangeli G. Vital, PhD
<i>Corresponding Secretary</i>

Luiza H. Galarion, MSc
<i>Recording Secretary</i>

Jeffrey B. Galvez, MSc
<i>Treasurer</i>

Benigno Glenn R. Ricaforte, MBA
<i>Auditor</i>

Leslie Michelle M. Dalmacio, PhD, DPAM
<i>Business Manager</i>

Christian Jordan O. delaRosa, MSc
<i>Public Relations Officer</i>

Olivia C. Emata, MSc, DPAM
<i>Ex-officio</i>

<p style="font-size: 120%">
<b>DIVISION
REPRESENTATIVES
___________________</b></p>
Ursela G. Bigol, MSc
<i>Basic Microbiology</i>

Donna May D. Papa, MSc
<i>Medical Microbiology</i>

Elizabeth C. Conde, DVM
<i>Veterinary Microbiology</i>

Bernadette C. Mendoza, DrPH
<i>Microbiology Education</i>

Andrew D. Montecillo, MSc
<i>Agricultural Microbiology</i>

Davin Edric V. Adao, MSc
<i>Aquatic Microbiology</i>

Ma. Angela Z. Dimasupil, MSc
<i>Environmental Microbiology</i>

Eleanor B. Leyeza, MSc
<i>Industrial Microbiology</i>
<p style="font-size: 120%">
<b>PAM
REPRESENTATIVE
___________________</b></p>
Virginia L. Barraquio, PhD, FPAM
<i>Chair, PAM</i>
</pre>
        </td>
        <td valign="top">
<pre>
<?php echo date('d F Y'); ?>



<b><?php echo $member->title . ' ' . $member->firstname . ' ' . $member->lastname; ?></b>
<?php echo $member->affiliation; ?>

<?php echo word_wrap($member->aff_address, 30); ?>

Dear <?php echo $member->title . ' ' . $member->lastname; ?>:

I am pleased to invite you to attend the 44th PSM Annual Convention and Scientific Meeting, which will take place in Marriott Hotel, Manila on July 16–17, 2015. I hope that you will be able to participate in this exciting event, either by presenting scientific data or taking part in the discussions.

This Letter of Invitation is to facilitate your funding application from your institution or visa application only for attending this convention and does not imply any different relationship or financial assistance.

I look forward to the possibility of meeting you in Manila.


Very truly yours,
<img src="<?php echo base_url().'/images/invitation/sign1.png'; ?>" />
<b>PIERANGELI G. VITAL, PhD</b>
Chair, Convention Secretariat
</pre>
        </td>
    </tr>
</table>
<img src="<?php echo base_url().'images/invitation/footer1.jpg'; ?>" width="800px" />
</body>
</html>
<?php //print_r($member) ; ?>