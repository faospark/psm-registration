<?php $s1 = $this->uri->segment(1); ?>
<?php if (($s1 == '') || ($s1 == 'login') || ($s1 == 'sign-up') || ($s1 == 'forgot-password') || ($s1 == 'reset-password')) : ?>
    <footer class="mt-5 pull-right fixed-bottom text-white help-block p-2 text-center">
        <small>
            <?php date('Y') ?> &COPY; Philippine Society For Microbiology Inc.
        </small>
    </footer>
    </div><!-- .container -->

    <!-- <script src="<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js"></script> -->
    <script src="<?php echo external_url(); ?>assets/js/jquery-3.6.3.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- <script src="<?php echo external_url(); ?>assets/vendor/slick/slick.js"></script> -->
	<script>
       /*  $('.thepoint').slick({
            dots: true,
            speed: 500,
            autoplay:false,
            adaptiveHeight: true,
            infinite: false,
			arrows: false,
        }); */
        $('[data-toggle="tooltip"]').tooltip();
	</script>
	<style>
		.slick-dots li button:before{
			font-size: 11px;
		}
	</style>
<?php else : ?>
<footer class="mt-5 pull-right help-block p-2 text-center">
    <small>
       <?php echo CI_VERSION;  date('Y') ?> &COPY; Philippine Society For Microbiology Inc. <span class="m4 sr-only">{memory_usage}</span> <span class=" sr-only">{elapsed_time}</span>
    </small>
</footer>
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded bg-primary rounded-circle" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- New Version -->
    <!-- <script src="<?php echo external_url(); ?>assets/vendor/jquery/jquery.min.js"></script> -->
    <script src="<?php echo external_url(); ?>assets/js/jquery-3.6.3.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script defer src="<?php echo external_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-migrate.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="<?php echo external_url(); ?>assets/js/sb-admin-2.min.js"></script>
    <script src="<?php echo external_url(); ?>assets/js/lightbox.js"></script>
    <?php $s1 = $this->uri->segment(1); ?>
    <?php if ( ($s1 === 'abstracts'|| $s1 === 'activities'|| $s1 ==='payments')) : ?>
        <script defer src="<?php echo external_url(); ?>assets/vendor/jquery/jquery-ui.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/datatables/jquery.dataTables.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/responsive-table/js/dataTables.responsive.js"></script>
        <script defer src="<?php echo external_url(); ?>assets/vendor/responsive-table/js/responsive.bootstrap4.js"></script>
    <?php endif;?>
    <script type="text/javascript">
        $(document).ready(function(){
            $(function(){
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if ( ($s1 === 'payments')) : ?>
                $("#date").datepicker({
                    dateFormat: "yy-mm-dd",
                    changeMonth: true,
                    changeYear: true
                });
                $('.table').DataTable( {
                    responsive: true,
                    "order": [[ 0, "desc" ]]
                } );
                <?php endif;?>
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if ( ($s1 === 'abstracts')) : ?>
                $('.table').DataTable( {
                    responsive: true
                } );
                <?php endif;?>
                <?php $s1 = $this->uri->segment(1); ?>
                <?php if ( ($s1 === 'profile' )|| ( $s1 === 'payments' ) ) : ?>
                $(".custom-file-input").on("change", function() {
                    var fileName = $(this).val().split("\\").pop();
                    $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
                });
                <?php endif;?>


            });
        });
        $('[data-toggle="tooltip"]').tooltip();

        $('#sidebarToggle').on('click', function () {
            $('#tagnav').toggleClass('fa-rotate-180')
        });
        // const observer = lozad(); observer.observe();
        <?php if (($s1 === 'activities')) : ?>
        ScrollReveal().reveal('.reveal');
        <?php endif; ?>
	</script>
</div><!-- #wrapper -->
<?php endif; ?>
</body>
</html>
