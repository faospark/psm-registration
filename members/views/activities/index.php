<?php $this->load->view('include/nav');?>
<div id="content-wrapper" class="d-flex flex-column">
    <?php
    $this->load->view('include/top-bar');
    ?>
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800"><i class="fas text-secondary fa-tasks mr-3"></i>Activites</h1>
        </div>
        <?php
        $members_msg = $this->session->flashdata('members_error');
        if (!empty($members_msg)) :
            echo '<p class="msg text-danger">'.$members_msg.'</p>';
        endif;

        $message = $this->session->flashdata('message');
        if ( ! empty($message)) :
            echo '<p class="text-success">' . $message . '</p>';
        endif;
        ?>
        <div class="row">
            <div id="leftcards" class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-gradient-primary text-white">Recent Activities </div>
                    <div class="card-body overflow-hidden w-100">
                        <div class="page">
                            <div class="timeline">
                                <div class="timeline__group">
                                    <span class="timeline__year rounded-pill">Payments History</span>
                                    <?php if ( is_array( $payments ) ) : ?>
                                        <?php foreach ( $payments as $payment ) : ?>
                                            <div class="timeline__box reveal">
                                                <div class="timeline__date rounded-left">
                                                <span class="timeline__day">
                                                         <?php
                                                         if ($payment->status) :
                                                             echo '<i class="fas fa-check-circle text-success" aria-hidden="true"></i>';
                                                         else :
                                                             echo '<i class="fas fa-circle text-warning" aria-hidden="true"></i>';
                                                         endif;
                                                         ?>
                                                </span>
                                                </div>
                                                <div class="timeline__post small">
                                                    <div class="timeline__content">
                                                        <span class="badge-pill float-right small bg-primary text-white"><?php echo $payment->TID; ?></span>
                                                        <span class="d-block"><?php echo date('d/m/Y', strtotime($payment->pdate)); ?></span>
                                                        <span class="d-block">Membership Type : <?php echo $payment->type; ?></span>
                                                        <span class="d-block">Amount Paid : <?php echo $payment->paid; ?></span>
                                                        <span class="d-block">Has Attachment : <?php if ( ! empty($payment->filename)) : ?>
                                                                <i class="fa fa-circle text-success"></i> Uploaded
                                                            <?php else : ?>
                                                                <i class="fa fa-circle text-danger"></i> Empty
                                                            <?php endif; ?></span>

                                                        <?php
                                                        if ($payment->status) :
                                                            echo '<span class="text-success font-weight-bold">Cleared</span>';
                                                        else :
                                                            echo '<span class="text-warning font-weight-bold">Pending</span>';
                                                        endif;
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="timeline__box reveal">
                                            <div class="timeline__date rounded-left">
                                                <span class="timeline__day">
                                                    <i class="fas fa-circle text-info" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                            <div class="timeline__post small">
                                                <div class="timeline__content">
                                                    Nothing to Show
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    </div>
                                <div class="timeline__group">
                                    <span class="timeline__year rounded-pill">Submitted Abstracts</span>
                                    <?php if ( is_array( $files ) ) : ?>
                                        <?php foreach ( $files as $file ) : ?>
                                            <div class="timeline__box reveal">
                                                <div class="timeline__date rounded-left">
                                                <span class="timeline__day">
                                                    <i class="fas fa-file text-info fa-fw" aria-hidden="true"></i>
                                                </span>
                                                </div>
                                                <div class="timeline__post small">
                                                    <div class="timeline__content">
                                                        <span class="badge-pill float-right small bg-primary text-white"><?php echo $file->FID; ?></span>
                                                        <span class="d-block h4"><?php echo ucwords($file->title) ; ?></span>
                                                        <span class="d-block">Filename: <?php echo $file->filename; ?></span>
                                                        <span class="d-block">Date Submitted: <?php echo date('M d, Y', strtotime($file->created)); ?></span>
                                                        <?php if ($file->category1 ==='P'): ?>
                                                        <span class="d-block">Professional</span>
                                                        <?php elseif ($file->category1 ==='NP'): ?>
                                                         <span class="d-block">Undergraduate</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="timeline__box">
                                            <div class="timeline__date rounded-left">
                                                <span class="timeline__day">
                                                    <i class="fas fa-circle text-info" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                            <div class="timeline__post small">
                                                <div class="timeline__content">
                                                    Nothing to Show
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>

                                </div>
                            
                        </div>

                    </div>
                </div>


            </div>
            <div id="aside-1" class="col-lg-4">
                <div id="quickactions" class="card shadow mb-4">
                    <div class="border-left-info card-body small">

                            <span class="float-right ml-3 text-info"><i class="fas fa-info-circle fa-2x "></i></span>
                            Welcome to a new section of the site. Here you will find 3 of your latest payments and latest abstracs submitted
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
<style>
    .timeline{
        --uiTimelineMainColor: var(--timelineMainColor, #222);
        --uiTimelineSecondaryColor: var(--timelineSecondaryColor, #fff);

        position: relative;
        padding-top: 3rem;
        padding-bottom: 3rem;
    }

    .timeline:before{
        content: "";
        width: 4px;
        height: 100%;
        background-color: var(--uiTimelineMainColor);

        position: absolute;
        top: 0;
    }

    .timeline__group{
        position: relative;
    }

    .timeline__group:not(:first-of-type){
        margin-top: 4rem;
    }

    .timeline__year{
        padding: .5rem 1.5rem;
        color: var(--uiTimelineSecondaryColor);
        background-color: var(--uiTimelineMainColor);

        position: absolute;
        left: 0;
        top: 0;
    }

    .timeline__box{
        position: relative;
    }

    .timeline__box:not(:last-of-type){
        margin-bottom: 30px;
    }

    .timeline__box:before{
        content: "";
        width: 100%;
        height: 2px;
        background-color: var(--uiTimelineMainColor);

        position: absolute;
        left: 0;
        z-index: -1;
    }

    .timeline__date{
        min-width: 65px;
        position: absolute;
        left: 0;

        box-sizing: border-box;
        padding: .5rem 1.5rem;
        text-align: center;

        background-color: var(--uiTimelineMainColor);
        color: var(--uiTimelineSecondaryColor);
    }

    .timeline__day{
        font-size: 2rem;
        font-weight: 700;
        display: block;
    }

    .timeline__month{
        display: block;
        font-size: .8em;
        text-transform: uppercase;
    }

    .timeline__post{
        padding: 1.5rem 2rem;
        border-radius: 2px;
        border-left: 3px solid var(--uiTimelineMainColor);
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, .12), 0 1px 2px 0 rgba(0, 0, 0, .24);
        background-color: var(--uiTimelineSecondaryColor);
    }

    @media screen and (min-width: 641px){

        .timeline:before{
            left: 30px;
        }

        .timeline__group{
            padding-top: 55px;
        }

        .timeline__box{
            padding-left: 80px;
        }

        .timeline__box:before{
            top: 50%;
            transform: translateY(-50%);
        }

        .timeline__date{
            top: 50%;
            margin-top: -27px;
        }
    }

    @media screen and (max-width: 640px){

        .timeline:before{
            left: 0;
        }

        .timeline__group{
            padding-top: 40px;
        }

        .timeline__box{
            padding-left: 20px;
            padding-top: 70px;
        }

        .timeline__box:before{
            top: 90px;
        }

        .timeline__date{
            top: 0;
        }
    }

    .timeline{
        --timelineMainColor: #4557bb;
        font-size: 16px;
    }
</style>