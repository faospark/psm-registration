<?php $s1 = $this->uri->segment(1); ?>
<?php if (($s1 == '') || ($s1 == 'login') || ($s1 == 'sign-up') || ($s1 == 'forgot-password') || ($s1 == 'reset-password')) : ?>
    <footer class="mt-5 pull-right fixed-bottom text-white help-block p-2 text-center">
        <small>
            <?php echo date('Y'); ?> &COPY; Philippine Society For Microbiology Inc.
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
            <?php echo CI_VERSION . ' | ' . date('Y'); ?> &COPY; Philippine Society For Microbiology Inc. <span class="m4">{memory_usage}</span> <span>{elapsed_time}</span>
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
                    function escHtml(str) {
                        return String(str == null ? '' : str)
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#39;');
                    }
                    if ($('#membersServerTable').length) {
                        var activeLetter = '';
                        var memberTypes = window.PSM_MEMBERSHIP_TYPES || [];
                        var membersTable = $('#membersServerTable').DataTable({
                            processing: true,
                            serverSide: true,
                            responsive: true,
                            pageLength: 25,
                            lengthMenu: [[25, 50, 100], [25, 50, 100]],
                            searchDelay: 350,
                            order: [[0, 'desc']],
                            ajax: {
                                url: '<?php echo base_url(); ?>members/datatable',
                                type: 'GET',
                                data: function(d) {
                                    d.msid = $('#filterMsid').val();
                                    d.status = $('#filterStatus').val();
                                    d.letter = activeLetter;
                                }
                            },
                            columns: [
                                { data: 'uid', className: 'aligncenter' },
                                {
                                    data: 'lastname',
                                    render: function(data, type, row) {
                                        var badge = row.activated
                                            ? '<span class="badge badge-success ml-1">Active</span>'
                                            : '<span class="badge badge-secondary ml-1">Inactive</span>';
                                        var full = escHtml((row.lastname || '') + ', ' + (row.firstname || ''));
                                        return '<span style="font-size: 1.05rem; text-transform: capitalize;">' + full + '</span>' + badge
                                            + '<br><small class="text-muted">' + escHtml(row.email) + '</small>'
                                            + '<br><small>ID: ' + escHtml(row.guid) + ' &middot; Created: ' + escHtml(row.created) + ' &middot; Last login: ' + escHtml(row.last_login) + '</small>';
                                    }
                                },
                                {
                                    data: 'msid',
                                    render: function(data, type, row) {
                                        var opts = '';
                                        for (var i = 0; i < memberTypes.length; i++) {
                                            var sel = (String(memberTypes[i].msid) === String(row.msid)) ? ' selected' : '';
                                            opts += '<option value="' + memberTypes[i].msid + '"' + sel + '>' + escHtml(memberTypes[i].type) + '</option>';
                                        }
                                        return '<select class="form-control form-control-sm quick-membership" data-uid="' + row.uid + '" data-prev="' + row.msid + '">' + opts + '</select>'
                                            + '<small class="membership-status d-block mt-1"></small>';
                                    }
                                },
                                {
                                    data: null,
                                    orderable: false,
                                    searchable: false,
                                    className: 'actions aligncenter',
                                    render: function(data, type, row) {
                                        var nameAttr = escHtml((row.firstname || '') + ' ' + (row.lastname || ''));
                                        return '<a href="<?php echo base_url(); ?>member/edit/' + row.uid + '" class="edit btn btn-info text-white btn-circle mr-1"><i class="fas fa-edit"></i><span class="sr-only">Edit</span></a>'
                                            + '<a href="#" class="delete btn btn-circle btn-danger" data-uid="' + row.uid + '" data-name="' + nameAttr + '" data-tip="Delete"><i class="fas fa-trash"></i><span class="sr-only">Delete</span></a>';
                                    }
                                }
                            ]
                        });
                        $('#filterMsid, #filterStatus').on('change', function() {
                            membersTable.ajax.reload();
                        });
                        $(document).on('click', '.member-letter-btn', function() {
                            activeLetter = $(this).data('letter') || '';
                            $('.member-letter-btn').removeClass('btn-info').addClass('btn-outline-info');
                            $(this).removeClass('btn-outline-info').addClass('btn-info');
                            membersTable.ajax.reload();
                        });
                        $('#resetMemberFilters').on('click', function() {
                            $('#filterMsid').val('');
                            $('#filterStatus').val('');
                            activeLetter = '';
                            $('.member-letter-btn').removeClass('btn-info').addClass('btn-outline-info');
                            $('.member-letter-btn[data-letter=""]').removeClass('btn-outline-info').addClass('btn-info');
                            membersTable.search('').ajax.reload();
                        });
                    } else if ($('#myList').length) {
                        $('#myList').DataTable({
                            pageLength: 50,
                            responsive: true,
                            searching: false,
                            "order": [
                                [1, "asc"]
                            ]
                        });
                    }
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
                        var oldTimer = $status.data('timer');
                        if (oldTimer) {
                            clearTimeout(oldTimer);
                        }
                        $select.prop('disabled', true);
                        $status.html('<span class="badge badge-light text-muted">Saving...</span>');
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
                                    $status.html('<span class="badge badge-success"><i class="fas fa-check"></i> Saved</span>');
                                    var t = setTimeout(function() { $status.html(''); }, 3500);
                                    $status.data('timer', t);
                                } else {
                                    $select.val(prev);
                                    $status.html('<span class="badge badge-danger">Failed</span>');
                                }
                            },
                            error: function() {
                                $select.val(prev);
                                $status.html('<span class="badge badge-danger">Error saving</span>');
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
</body>

</html>