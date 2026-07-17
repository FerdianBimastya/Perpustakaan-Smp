  </div><!-- End kepsek-content-area -->
</div><!-- End kepsek-main -->
<!-- END MAIN AREA -->

<!-- Bootstrap JS -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- Bootstrap Datepicker -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<script>
$(document).ready(function() {

  // ---- SIDEBAR TOGGLE (desktop collapse) ----
  var $sidebar = $('#kepsek-sidebar');
  var $main = $('#kepsek-main');
  var $collapseBtn = $('#sidebarCollapseBtn');
  var isMobile = $(window).width() < 992;

  // Load saved state
  if (!isMobile && localStorage.getItem('kepsekSidebarCollapsed') === 'true') {
    $sidebar.addClass('collapsed');
    $main.addClass('expanded');
  }

  $collapseBtn.on('click', function() {
    $sidebar.toggleClass('collapsed');
    $main.toggleClass('expanded');
    localStorage.setItem('kepsekSidebarCollapsed', $sidebar.hasClass('collapsed') ? 'true' : 'false');
  });

  // ---- TOPBAR TOGGLE ----
  $('#topbarToggle').on('click', function() {
    if (isMobile) {
      $sidebar.toggleClass('mobile-open');
      $('#sidebarOverlay').toggleClass('show');
    } else {
      $sidebar.toggleClass('collapsed');
      $main.toggleClass('expanded');
      localStorage.setItem('kepsekSidebarCollapsed', $sidebar.hasClass('collapsed') ? 'true' : 'false');
    }
  });

  $('#sidebarOverlay').on('click', function() {
    $sidebar.removeClass('mobile-open');
    $('#sidebarOverlay').removeClass('show');
  });

  // ---- SUBMENU TOGGLE ----
  $('.submenu-toggle').on('click', function(e) {
    e.preventDefault();
    var $parent = $(this).closest('.nav-item');
    if (!$sidebar.hasClass('collapsed')) {
      $parent.toggleClass('open');
    }
  });

  // ---- USER DROPDOWN ----
  $('#userDropdownToggle').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('#userDropdownMenu').toggleClass('show');
  });

  $(document).on('click', function(e) {
    if (!$('#userDropdownWrap').is(e.target) && $('#userDropdownWrap').has(e.target).length === 0) {
      $('#userDropdownMenu').removeClass('show');
    }
  });

  // ---- DATA TABLES ----
  if ($('.data-table').length) {
    $('.data-table').DataTable({
      "language": {
        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
      }
    });
  }

  // ---- RESPONSIVE ----
  $(window).on('resize', function() {
    isMobile = $(window).width() < 992;
  });

  // ---- FLASH MESSAGE AUTO DISMISS ----
  setTimeout(function() {
    $('.alert-dismissible').fadeOut('slow');
  }, 4000);
});
</script>
</body>
</html>
