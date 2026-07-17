  </div><!-- End petugas-content-area -->
</div><!-- End petugas-main -->
<!-- END MAIN AREA -->

<!-- Bootstrap JS -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Select2 -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/select2/dist/js/select2.full.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- Bootstrap Datepicker -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<script>
$(document).ready(function() {

  // ---- SIDEBAR TOGGLE (desktop collapse) ----
  var $sidebar = $('#petugas-sidebar');
  var $main = $('#petugas-main');
  var $collapseBtn = $('#sidebarCollapseBtn');
  var isMobile = $(window).width() < 992;

  // Load saved state
  if (!isMobile && localStorage.getItem('sidebarCollapsed') === 'true') {
    $sidebar.addClass('collapsed');
    $main.addClass('expanded');
  }

  $collapseBtn.on('click', function() {
    $sidebar.toggleClass('collapsed');
    $main.toggleClass('expanded');
    localStorage.setItem('sidebarCollapsed', $sidebar.hasClass('collapsed') ? 'true' : 'false');
  });

  // ---- TOPBAR TOGGLE (mobile open/close) ----
  $('#topbarToggle').on('click', function() {
    if (isMobile) {
      $sidebar.toggleClass('mobile-open');
      $('#sidebarOverlay').toggleClass('show');
    } else {
      $sidebar.toggleClass('collapsed');
      $main.toggleClass('expanded');
      localStorage.setItem('sidebarCollapsed', $sidebar.hasClass('collapsed') ? 'true' : 'false');
    }
  });

  // Overlay click closes mobile sidebar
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

  // ---- NOTIFICATION DROPDOWN ----
  $('#notifToggle').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('#notifDropdown').toggleClass('show');
    $('#userDropdownMenu').removeClass('show');
  });

  // ---- USER DROPDOWN ----
  $('#userDropdownToggle').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('#userDropdownMenu').toggleClass('show');
    $('#notifDropdown').removeClass('show');
  });

  // Close dropdowns when clicking outside
  $(document).on('click', function(e) {
    if (!$('#notifDropdownWrap').is(e.target) && $('#notifDropdownWrap').has(e.target).length === 0) {
      $('#notifDropdown').removeClass('show');
    }
    if (!$('#userDropdownWrap').is(e.target) && $('#userDropdownWrap').has(e.target).length === 0) {
      $('#userDropdownMenu').removeClass('show');
    }
  });

  // ---- AUTO REFRESH NOTIFICATION ----
  setInterval(function() {
    if (!$('#notifDropdown').hasClass('show')) {
      $.ajax({
        url: '<?= base_url("dashboard/get_notification_count");?>',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          if (data.count > 0) {
            if ($('.notif-badge').length > 0) {
              $('.notif-badge').text(data.count).show();
            } else {
              $('#notifToggle').append('<span class="notif-badge">' + data.count + '</span>');
            }
          } else {
            $('.notif-badge').hide();
          }
        },
        error: function() { /* silently fail */ }
      });
    }
  }, 30000);

  // ---- DATA TABLES ----
  if ($('.data-table').length) {
    $('.data-table').DataTable({
      "language": {
        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
      }
    });
  }

  // ---- SELECT2 ----
  if ($('.select2').length) {
    $('.select2').select2();
  }

  // ---- RESPONSIVE RESIZE ----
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
