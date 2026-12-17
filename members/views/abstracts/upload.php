<?php
$form = array(
    'class'         => 'row',
);

$title = array(
    'class'         => 'form-control',
    'name'          => 'title',
    'value'         => set_value('title'),
    'id'            => 'title',
    'rows'          => 5
);
$terr = form_error('title', ' ', ' ');
(($terr) ? $title['id'] = 'inputError1' : '' );

$category1 = array('' => '- - Select Category 1 - -', 'P' => 'Professional', 'NP' => 'Undergraduate');
$category2 = array('' => '- - Select Category 2 - -', 'C' => 'Competing', 'NC' => 'Non-competing');
$category3 = array(
    '' => '- - Select Category 3 - -',
    'OP' => 'Oral presentation',
    'PP' => 'Poster presentation'
);
$category4 = array(
    '' => '- - Select Category 4 - -',
    'BM' => 'Basic Microbiology',
    'ME' => 'Microbiology Education',
    'FE' => 'Food Microbiology',
    'MM' => 'Medical Microbiology',
    'VM' => 'Veterinary Microbiology',
    'AgriM' => 'Agricultural Microbiology',
    'AquaM' => 'Aquatic Microbiology',
    'EM' => 'Environmental Microbiology',
    'IM' => 'Industrial Microbiology'
);

$rawfile = array(
    'class'         => 'form-control',
    'name'          => 'rawfile'
);

$rawfileerr = form_error('rawfile', ' ', ' ');
(($rawfileerr) ? $rawfile['id'] = 'inputError1' : '' );

$cat1err = form_error('category1', ' ', ' ');
$cat2err = form_error('category2', ' ', ' ');
$cat3err = form_error('category3', ' ', ' ');
$cat4err = form_error('category4', ' ', ' ');
?>

<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-arrow-up mr-3"></i> Upload Abstracts</h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
            <?php echo form_open_multipart($this->uri->uri_string(), $form); ?>

            <div id="leftcards" class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-gradient-primary text-white">Upload Form</div>
                    <div class="card-body overflow-hidden w-100">
                        <div class="form-group<?php echo (($terr) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Paper Title <span class="req">*</span></label>
                            <?php echo form_textarea($title); ?>
                        </div>
                        <div class="form-group<?php echo (($cat1err) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Choose from Professional or Undergraduate category <span class="req">*</span></label>
                            <?php echo form_dropdown('category1', $category1, set_value('category1'), 'class="form-control"'); ?>
                        </div>
                        <div class="form-group<?php echo (($cat2err) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Competing or Non-competing? <span class="req">*</span></label>
                            <?php echo form_dropdown('category2', $category2, set_value('category2'), 'class="form-control"'); ?>
                        </div>
                        <div class="form-group<?php echo (($cat3err) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Oral or Poster Paper Presentation? <span class="req">*</span></label>
                            <?php echo form_dropdown('category3', $category3, set_value('category3'), 'class="form-control"'); ?>
                        </div>
                        <div class="form-group<?php echo (($cat4err) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Choose field <span class="req">*</span></label>
                            <?php echo form_dropdown('category4', $category4, set_value('category4'), 'class="form-control"'); ?>
                        </div>
                        <div class="form-group<?php echo (($rawfileerr) ? ' has-danger' : '' ); ?>">
                            <label for="" class="control-label">Upload file. <span class="req">*</span></label>
                            <?php
                            if ($this->authentication->get_error_message() == 'Invalid file'):
                                echo 'Invalid file';
                            endif;
                            echo form_upload($rawfile);
                            ?>
                            <small>Acceptable file type is .doc or .docx only.</small>
                        </div>


                    </div>
                </div>
            </div>
            <div id="aside-1" class="col-lg-4">
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-primary card-body small">
                        <div class="pt-3 pb-3 col-12 alert-info">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-upload fa-fw"></i> Upload</button>
                         </div>
                    </div>
                </div>
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-info card-body small">
                        <span class="float-right ml-3 text-white"><i class="fas fa-file-alt fa-2x "></i></span>
                        <h4 class="h5 m-0 font-weight-bold text-white mb-3">Special Note </h4>
                        <div class="pt-3 pb-3 col-12 bg-white"> Make sure that you have an updated contact information on your extended credentials section of your profile</div>
                    </div>
                </div>
                <div id="quickactions" class="card shadow mb-4">
                    <div class="bg-gradient-danger card-body small">
                        <div class="pt-3 pb-3 col-12 alert-danger">if you missed out a field the form fiels will be highlighted in Red</div>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>

    </div>
</div>