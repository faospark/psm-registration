<?php
$form = array(
    'class'         => 'form'
);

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

$status = array(
    '' => '- - Select - -',
    'pending' => 'Pending',
    'received' => 'Received',
    'approved' => 'Approved'
);

$submit = array(
    'name'          => 'Update',
    'value'         => 'Update',
    'class'=> 'btn btn-info offset-md-2'
);
?>
<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title?></h1> <span><?php echo anchor('abstracts', 'Cancel'); ?></span>
        </div>
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div><strong>Legacy Section:</strong> This Abstract Submissions window is a legacy module and is kept for historical record purposes only.</div>
        </div>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
	                        <?php
	                        $message = $this->session->flashdata('message');
	                        if ( ! empty($message)) :
		                        echo '<p class="text-success">' . $message . '</p>';
	                        endif;
	                        ?>
                            <?php echo form_open($this->uri->uri_string(), $form); ?>
                            <table class="table table-responsive">
                                <tbody>
                                <tr>
                                    <th width="15%">Abstract ID</th>
                                    <td><?php echo $abstract->FID; ?></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo $abstract->firstname . ' ' . $abstract->lastname; ?></td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td><?php echo nl2br(word_wrap($abstract->title, 50)); ?></td>
                                </tr>
                                <tr>
                                    <th>Filename</th>
                                    <td><?php echo anchor(external_url().'uploads/abstracts/'.$abstract->file, $abstract->filename, 'target="_blank"'); ?></td>
                                </tr>
                                <tr>
                                    <th>Category 1</th>
                                    <td><?php echo $category1[$abstract->category1]; ?></td>
                                </tr>
                                <tr>
                                    <th>Category 2</th>
                                    <td><?php echo $category2[$abstract->category2]; ?></td>
                                </tr>
                                <tr>
                                    <th>Category 3</th>
                                    <td><?php echo $category3[$abstract->category3]; ?></td>
                                </tr>
                                <tr>
                                    <th>Category 4</th>
                                    <td><?php echo $category4[$abstract->category4]; ?></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>           <label for="status" class="text-right sr-only">Status <span class="req">*</span></label>
                                        <?php echo form_dropdown('status', $status, set_value('status', $abstract->status),'class= "form-control"'); ?></td>
                                </tr>
                                </tbody>
                            </table>
                            <div>

                            </div>
                            <?php echo form_submit($submit); ?>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

