<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><?php echo $title?></h1>
        </div>
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div><strong>Legacy Section:</strong> This Abstract Submissions window is a legacy module and is kept for historical record purposes only.</div>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-12 position-relative">
                <div id="greetins" class="card shadow mb-4">
                    <div class="card-body">
                        <div class="position-relative">
                            <h4 class="h5">Greetings!</h4>
                            <?php
                            $message = $this->session->flashdata('message');
                            if (!empty($message)) :
                                echo '<p class="msg success">'.$message.'</p>';
                            endif;
                            $category1 = array('' => '- - Pro/Student - -', 'P' => 'Professional', 'NP' => 'Undergraduate');
                            $category2 = array('' => '- - Comp/NonComp - -', 'C' => 'Competing', 'NC' => 'Non-competing');
                            $category3 = array(
                                ''   => '- - Oral/Poster - -',
                                'OP' => 'Oral presentation',
                                'PP' => 'Poster presentation'
                            );
                            $category4 = array(
                                ''   => '- - Specialty - -',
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

                            $form = array(
                                'class' => 'form',
                            );
                            $submit = array(
                                'name' => 'Submit',
                                'value' => 'View',
                                'style' => 'background:#9fa500; border:1px solid #878c00; color:#fff; clear:both; font-size:14px; padding:6px 8px '
                            );
                            ?>
                            <?php echo form_open('abstracts/filter-search', $form); ?>
                            <table class="w-100 table-sm mb-4">
                                <tbody>
                                <tr>
                                    <td class="text-center"><i class="fas fa-filter"></i></td>
                                    <td>
                                        <div class="d-flex flex-wrap ">
                                            <?php echo form_dropdown('cat1', $category1, set_value('cat1', $cat1), 'class="col-auto col-lg-2 form-control"'); ?>
                                            <?php echo form_dropdown('cat2', $category2, set_value('cat2', $cat2), 'class="col-auto col-lg-2 form-control"'); ?>
                                            <?php echo form_dropdown('cat3', $category3, set_value('cat3', $cat3), 'class="col-auto col-lg-2 form-control"'); ?>
                                            <?php echo form_dropdown('cat4', $category4, set_value('cat4', $cat4), 'class="col-auto col-lg-2 form-control"'); ?>
                                            <button type="submit" class="btn btn-info">View</button>
                                        </div>

                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <?php echo form_close(); ?>
                            <table id="myList" class="table table-sm table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th class="aligncenter">#</th>
                                    <th>Fullname</th>
                                    <th>Cat 1</th>
                                    <th>Cat 2</th>
                                    <th>Cat 3</th>
                                    <th>Cat 4</th>
                                    <th>Date</th>
                                    <th class="aligncenter">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (is_array($files)) : ?>
                                    <?php foreach ($files as $file) : ?>
                                        <tr>
                                            <td><?php echo $file->FID; ?></td>
                                            <td><?php echo $file->firstname . ' ' . $file->lastname; ?><br><?php echo $file->filename; ?></td>
                                            <td class="text-center"><?php echo $file->category1; ?></td>
                                            <td class="text-center"><?php echo $file->category2; ?></td>
                                            <td class="text-center"><?php echo $file->category3; ?></td>
                                            <td class="text-center"><?php echo $file->category4; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($file->date)); ?></td>
                                            <td class="actions">
                                                <?php echo anchor('abstracts/details/'.$file->FID, '<i class="fas fa-edit"></i><span class="sr-only">edit</span>', 'class="btn-circle btn-info mr-2"'); ?>
                                                <?php echo anchor(external_url().'uploads/abstracts/'.$file->file, '<i class="fas fa-arrow-down"></i><span class="sr-only">View</span>', 'class="btn-circle btn-info" target="_blank"'); ?>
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
    </div>
</div>

