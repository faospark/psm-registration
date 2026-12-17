<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Update Membership Status</h1>
        </div>
        <?php
        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-8">
                <!-- <iframe class="w-100" src="https://docs.google.com/forms/d/e/1FAIpQLScduoluvIDVyd-vdKRPc1iIJRXuBncGQzGVTe4ory70cABlqg/viewform?embedded=true" width="100%" height="1200" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe> -->
				Good day, 
				If you happen to be an existing member or is already a life member and is still not reflective  
            </div>
            <div class="col-lg-4">
                <div id="quickactions" class="card border-left-primary shadow mb-4">
                    <div class="bg-white card-body small">
                          <div class="pt-3 pb-3 col-12 alert-secondary">
                              <span class="float-right ml-3 text-secondary"><i class="fas fa-database fa-2x "></i></span>
                          Please undestand PSM keeps a separate database of members separate from our online database
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
