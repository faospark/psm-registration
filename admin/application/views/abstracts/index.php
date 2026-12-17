<?php $this->load->view('include/nav'); ?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php $this->load->view('include/top-bar'); ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
        </div>
        <div class="alert alert-warning d-flex align-items-center py-2 mb-3" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div><strong>Legacy Section:</strong> This Abstract Submissions window is a legacy module and is kept for historical record purposes only.</div>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if (!empty($message)) :
            echo '<div class="alert alert-success alert-dismissible fade show py-2" role="alert">' . $message . '<button type="button" class="close py-2" data-dismiss="alert">&times;</button></div>';
        endif;
        $category1 = array('' => '-- Pro/Student --', 'P' => 'Professional', 'NP' => 'Undergraduate');
        $category2 = array('' => '-- Comp/NonComp --', 'C' => 'Competing', 'NC' => 'Non-competing');
        $category3 = array('' => '-- Oral/Poster --', 'OP' => 'Oral presentation', 'PP' => 'Poster presentation');
        $category4 = array(
            ''      => '-- Specialty --',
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
        ?>

        <div class="card shadow-sm border-left-info mb-3">
            <div class="card-body py-2">
                <?php echo form_open('abstracts/filter-search', array('class' => 'form-row align-items-center')); ?>
                <div class="col-md-2 my-1">
                    <?php echo form_dropdown('cat1', $category1, set_value('cat1', $cat1), 'class="form-control form-control-sm"'); ?>
                </div>
                <div class="col-md-2 my-1">
                    <?php echo form_dropdown('cat2', $category2, set_value('cat2', $cat2), 'class="form-control form-control-sm"'); ?>
                </div>
                <div class="col-md-3 my-1">
                    <?php echo form_dropdown('cat3', $category3, set_value('cat3', $cat3), 'class="form-control form-control-sm"'); ?>
                </div>
                <div class="col-md-3 my-1">
                    <?php echo form_dropdown('cat4', $category4, set_value('cat4', $cat4), 'class="form-control form-control-sm"'); ?>
                </div>
                <div class="col-md-2 my-1">
                    <button type="submit" class="btn btn-info btn-sm btn-block"><i class="fas fa-filter fa-sm mr-1"></i> Filter</button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="myList" class="table table-sm table-hover table-striped table-bordered" style="width: 100%">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 65px;">#</th>
                                <th>Author &amp; File</th>
                                <th class="text-center">Cat 1</th>
                                <th class="text-center">Cat 2</th>
                                <th class="text-center">Cat 3</th>
                                <th class="text-center">Cat 4</th>
                                <th>Date</th>
                                <th class="text-center" style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (is_array($files)) : ?>
                                <?php foreach ($files as $file) : ?>
                                    <tr>
                                        <td class="text-center align-middle font-weight-bold text-gray-700"><?php echo (int) $file->FID; ?></td>
                                        <td class="align-middle">
                                            <span class="font-weight-bold text-gray-900"><?php echo htmlspecialchars((string) ($file->firstname ?? '') . ' ' . (string) ($file->lastname ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                            <div class="small text-muted"><?php echo htmlspecialchars((string) ($file->filename ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                                        </td>
                                        <td class="text-center align-middle"><?php echo htmlspecialchars((string) ($file->category1 ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-center align-middle"><?php echo htmlspecialchars((string) ($file->category2 ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-center align-middle"><?php echo htmlspecialchars((string) ($file->category3 ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="text-center align-middle"><?php echo htmlspecialchars((string) ($file->category4 ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="align-middle small"><?php echo !empty($file->date) ? date('M d, Y', strtotime((string) $file->date)) : '—'; ?></td>
                                        <td class="actions text-center align-middle">
                                            <?php echo anchor('abstracts/details/' . $file->FID, '<i class="fas fa-edit"></i><span class="sr-only">Edit</span>', 'class="btn btn-info btn-sm btn-circle mr-1"'); ?>
                                            <?php echo anchor(external_url() . 'uploads/abstracts/' . $file->file, '<i class="fas fa-download"></i><span class="sr-only">Download</span>', 'class="btn btn-secondary btn-sm btn-circle" target="_blank"'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
