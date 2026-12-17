<?php $s1 = $this->uri->segment(1); ?>
<?php if (($s1 == '') || ($s1 == 'login') || ($s1 == 'sign-up') || ($s1 == 'forgot-password') || ($s1 == 'reset-password')) : ?>
    <footer class="mt-5 pull-right fixed-bottom text-white help-block p-2 text-center">
        <small>
            <?php date('Y') ?> &COPY; Philippine Society For Microbiology Inc.
        </small>
    </footer>
    </div><!-- .container -->

    <script src="<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/slick/slick.js"></script>
    <script>
        $('.thepoint').slick({
            dots: true,
            speed: 500,
            autoplay: false,
            adaptiveHeight: true,
            infinite: false,
            arrows: false,
        });
        $('[data-toggle="tooltip"]').tooltip();
    </script>
    <style>
        .slick-dots li button:before {
            font-size: 11px;
        }
    </style>
<?php else : ?>
    <footer class="mt-5 pull-right help-block p-2 text-center">
        <small>
            <?php echo CI_VERSION;
            date('Y') ?> &COPY; Philippine Society For Microbiology Inc. <span class="m4">{memory_usage}</span> <span>{elapsed_time}</span>
        </small>
    </footer>
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded bg-primary rounded-circle" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- New Version -->
    <script src="<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script defer src="<?php echo external_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-migrate.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="<?php echo external_url(); ?>assets/js/sb-admin-2.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/js/lightbox.js"></script>
    <?php $s1 = $this->uri->segment(1); ?>
    <?php if (($s1 === 'dashboard')) : ?>
        <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.min.js"></script>
    <?php endif; ?>
    <?php $s1 = $this->uri->segment(2); ?>
    <?php if (($s1 === 'add') || ($s1 === 'edit')) : ?>
        <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.min.js"></script>
    <?php endif; ?>
    <?php $s1 = $this->uri->segment(1); ?>
    <?php if (($s1 === 'abstracts' || $s1 === 'activities' || $s1 === 'payments' || $s1 === 'members' || $s1 === 'schedules' || $s1 === 'users')) : ?>
        <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/datatables/jquery.dataTables.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/responsive-table/js/dataTables.responsive.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/responsive-table/js/responsive.bootstrap4.js"></script>
    <?php endif; ?>
    <script type="text/javascript">
        $(document).ready(function() {
            $(function() {
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if (($s1 === 'payments')) : ?>
                    $("#date").datepicker({
                        dateFormat: "yy-mm-dd",
                        changeMonth: true,
                        changeYear: true
                    });
                    $('.table').DataTable({
                        responsive: true,
                        "order": [
                            [0, "desc"]
                        ]
                    });
                <?php endif; ?>
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if (($s1 === 'abstracts') || ($s1 === 'schedules') || ($s1 === 'users')) : ?>
                    $('.table').DataTable({
                        responsive: true,
                        "order": [
                            [0, "desc"]
                        ]
                    });
                <?php endif; ?>
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if (($s1 === 'members')) : ?>
                    $('.table').DataTable({
                        pageLength: 50,
                        responsive: true,
                        searching: false,
                        "order": [
                            [1, "asc"]
                        ],
                        
                    });
                    $(document).on('click', '.delete[data-uid]', function(e) {
                        e.preventDefault();
                        var uid = $(this).data('uid');
                        var name = $(this).data('name');
                        lbdialog({
                            content: 'Are you sure do you want to delete this User: ' + name + '?',
                            cancelButton: {
                                text: 'No'
                            },
                            OKButton: {
                                text: 'Yes',
                                callback: function() {
                                    location.href = '<?php echo base_url(); ?>member/delete/' + uid;
                                }
                            }
                        });
                    });
                    var adminCsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
                    var adminCsrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
                    $(document).on('change', '.quick-membership', function() {
                        var $select = $(this);
                        var uid = $select.data('uid');
                        var msid = $select.val();
                        var prev = $select.data('prev');
                        var $status = $select.siblings('.membership-status');
                        $select.prop('disabled', true);
                        $status.html('<span class="text-muted">Saving...</span>');
                        var postData = { uid: uid, msid: msid };
                        postData[adminCsrfName] = adminCsrfHash;
                        $.ajax({
                            url: '<?php echo base_url(); ?>members/change-membership',
                            type: 'POST',
                            dataType: 'json',
                            data: postData,
                            success: function(res) {
                                if (res && res.csrf_hash) {
                                    adminCsrfHash = res.csrf_hash;
                                }
                                if (res && res.status === 'ok') {
                                    $select.data('prev', msid);
                                    $status.html('<span class="text-success"><i class="fas fa-check"></i> Saved</span>');
                                    setTimeout(function() { $status.html(''); }, 2000);
                                } else {
                                    $select.val(prev);
                                    $status.html('<span class="text-danger">Failed</span>');
                                }
                            },
                            error: function() {
                                $select.val(prev);
                                $status.html('<span class="text-danger">Error saving</span>');
                            },
                            complete: function() {
                                $select.prop('disabled', false);
                            }
                        });
                    });
                <?php endif; ?>
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if (($s1 === 'profile') || ($s1 === 'payments')) : ?>
                    $(".custom-file-input").on("change", function() {
                        var fileName = $(this).val().split("\\").pop();
                        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
                    });
                <?php endif; ?>
                <?php $s1 = $this->uri->segment(2); ?>
                <?php if (($s1 === 'add') || ($s1 === 'edit')) : ?>
                    $(".date").datepicker({
                        dateFormat: "yy-mm-dd",
                        changeMonth: true,
                        changeYear: true
                    });

                <?php endif; ?>

                <?php $s1 = $this->uri->segment(1); ?>
                <?php if (($s1 === 'dashboard')) : ?>
                    $(document).ready(function() {
                        $(function() {
                            $("#date").datepicker({
                                dateFormat: "yy-mm-dd",
                                changeMonth: true,
                                changeYear: true
                            });
                        });
                    });
                    $(function() {
                        $("#startdate").datepicker({
                            dateFormat: "yy/mm/dd"
                        });
                        $("#date1").datepicker({
                            dateFormat: "yy-mm-dd",
                            changeMonth: true,
                            changeYear: true,
                            onClose: function(selectedDate) {
                                $("#date2").datepicker("option", "minDate", selectedDate);
                            }
                        });
                        $("#date2").datepicker({
                            dateFormat: "yy-mm-dd",
                            defaultDate: "+1d",
                            changeMonth: true,
                            changeYear: true,
                            onClose: function(selectedDate) {
                                $("#date1").datepicker("option", "maxDate", selectedDate);
                            }
                        });
                        $(function() {
                            $("#date").datepicker({
                                dateFormat: "yy-mm-dd",
                                changeMonth: true,
                                changeYear: true
                            });
                        });
                    });
                <?php endif; ?>

            });
        });
        $(document).ready(function() {
            $(function() {



            });
        });

        $('[data-toggle="tooltip"]').tooltip();

        $('#sidebarToggle').on('click', function() {
            $('#tagnav').toggleClass('fa-rotate-180')
        });
        const observer = lozad();
        observer.observe();
        <?php if (($s1 === 'activities')) : ?>
            ScrollReveal().reveal('.reveal');
        <?php endif; ?>
    </script>
    </div><!-- #wrapper -->
<?php endif; ?>
<script>
    (function(i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function() {
            (i[r].q = i[r].q || []).push(arguments)
        }, i[r].l = 1 * new Date();
        a = s.createElement(o),
            m = s.getElementsByTagName(o)[0];
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m)
    })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');
    ga('create', 'UA-16991782-8', 'auto');
    ga('send', 'pageview');
</script>
</body>

</html>