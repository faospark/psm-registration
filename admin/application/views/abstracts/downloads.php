<?php
$date_from = array(
    'class'       => 'form-control date mr-2 mb-2 ' . form_error('dfrom', ' ', ' '),
    'name'        => 'dfrom',
    'value'       => set_value('dfrom', $date_from),
    'id'          => 'date1',
    'readonly'    => 'true',
    'placeholder' => 'From Date'
);

$date_to = array(
    'class'       => 'form-control date mr-2 mb-2 ' . form_error('dto', ' ', ' '),
    'name'        => 'dto',
    'value'       => set_value('dto', $date_to),
    'id'          => 'date2',
    'readonly'    => 'true',
    'placeholder' => 'To Date'
);

$category1 = array('' => '- - ALL - -', 'P' => 'Professional', 'NP' => 'Undergraduate');
$category2 = array('' => '- - ALL - -', 'C' => 'Competing', 'NC' => 'Non-competing');
$category3 = array(
    ''   => '- - ALL - -',
    'OP' => 'Oral presentation',
    'PP' => 'Poster presentation'
);
$category4 = array(
    ''      => '- - ALL - -',
    'BM'    => 'Basic Microbiology',
    'ME'    => 'Microbiology Education',
    'FE'    => 'Food Microbiology',
    'MM'    => 'Medical Microbiology',
    'VM'    => 'Veterinary Microbiology',
    'AgriM' => 'Agricultural Microbiology',
    'AquaM' => 'Aquatic Microbiology',
    'EM'    => 'Environmental Microbiology',
    'IM'    => 'Industrial Microbiology'
);

$form = array(
    'class' => 'form mb-4'
);

$select_form = array(
    'class' => 'form',
    'id'    => 'download_form'
);

$select_all = array(
    'name'  => 'check_all',
    'id'    => 'check_all',
    'value' => '1'
);
?>
<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?> - Downloads</h1>
            <?php echo anchor('abstracts', 'Back to Abstracts', 'class="btn btn-secondary btn-sm"'); ?>
        </div>
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div><strong>Legacy Section:</strong> This Abstract Submissions window is a legacy module and is kept for historical record purposes only.</div>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <?php echo form_open('abstracts/downloads-filter-search', $form); ?>
                            <div class="d-flex flex-wrap align-items-center mb-2">
                                <span class="mr-2"><i class="fas fa-filter"></i></span>
                                <?php echo form_input($date_from); ?>
                                <?php echo form_input($date_to); ?>
                            </div>
                            <div class="d-flex flex-wrap align-items-center">
                                <?php echo form_dropdown('cat1', $category1, set_value('cat1', $cat1), 'class="col-auto col-lg-2 form-control mr-2 mb-2"'); ?>
                                <?php echo form_dropdown('cat2', $category2, set_value('cat2', $cat2), 'class="col-auto col-lg-2 form-control mr-2 mb-2"'); ?>
                                <?php echo form_dropdown('cat3', $category3, set_value('cat3', $cat3), 'class="col-auto col-lg-2 form-control mr-2 mb-2"'); ?>
                                <?php echo form_dropdown('cat4', $category4, set_value('cat4', $cat4), 'class="col-auto col-lg-2 form-control mr-2 mb-2"'); ?>
                                <button type="submit" class="btn btn-info mr-2 mb-2">View</button>
                                <button type="button" class="btn btn-primary mb-2" id="download_checked">Download</button>
                            </div>
                            <?php echo form_close(); ?>

                            <?php echo form_open('#', $select_form); ?>
                            <table id="myList" class="table table-sm table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th class="text-center"><?php echo form_checkbox($select_all); ?></th>
                                    <th class="text-center">#</th>
                                    <th>Fullname</th>
                                    <th>Filename</th>
                                    <th>Category 1</th>
                                    <th>Category 2</th>
                                    <th>Category 3</th>
                                    <th>Category 4</th>
                                    <th>Date</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (is_array($files)) : ?>
                                    <?php foreach ($files as $file) : ?>
                                        <?php
                                        $selection = array(
                                            'name'  => 'selection[]',
                                            'id'    => 'selection',
                                            'value' => $file->file
                                        );
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo form_checkbox($selection); ?></td>
                                            <td class="text-center"><?php echo $file->FID; ?></td>
                                            <td><?php echo $file->firstname . ' ' . $file->lastname; ?></td>
                                            <td><?php echo $file->filename; ?></td>
                                            <td class="text-center"><?php echo $file->category1; ?></td>
                                            <td class="text-center"><?php echo $file->category2; ?></td>
                                            <td class="text-center"><?php echo $file->category3; ?></td>
                                            <td class="text-center"><?php echo $file->category4; ?></td>
                                            <td class="text-center"><?php echo date('M d, Y', strtotime($file->date)); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
