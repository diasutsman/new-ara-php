<!-- Favicon -->
<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

<!-- Stylesheet -->
<!-- Tell the browser to be responsive to screen width -->
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<!-- Bootstrap 3.3.6 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap-2.css">
<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap.css"> -->
<!-- Font Awesome -->
<link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/font-awesome.min.css">
<!-- Ionicons -->
<link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/ionicons.min.css">
<!-- jvectormap -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/jvectormap/jquery-jvectormap-1.2.2.css">
<!-- Datatable -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datatables/jquery.dataTables.min.css">
<!-- Data Tables Net -->
<link rel="stylesheet" href="<?php echo base_url() ?>plugins/datatables.net-bs/css/dataTables.bootstrap.min.css" />
<link rel="stylesheet" href="<?php echo base_url() ?>plugins/datatables.net-bs/css/fixedColumns.dataTables.min.css" />
<!-- Print Preview -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
<!-- Chosen -->
<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/chosen/chosen.css">
<!-- Theme style -->


<!-- AdminLTE Skins. Choose a skin from the css/skins
folder instead of downloading all of them to reduce the load. -->
<link rel="stylesheet" href="<?php echo base_url(); ?>dist/css/AdminLTE.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/map.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>dist/jquery-ui-1.11.2/jquery-ui.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>dist/jquery-ui-1.11.2/jquery-timepicker/jquery-ui-timepicker-addon.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>dist/css/skins/_all-skins.css?t=<?php echo time() ?>">
<!-- Javascript -->

<!-- jQuery 2.2.3 -->
<script src="<?php echo base_url(); ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?php echo base_url(); ?>bootstrap/js/bootstrap.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url(); ?>plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>dist/js/app.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo base_url(); ?>plugins/sparkline/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?php echo base_url(); ?>plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- SlimScroll 1.3.0 -->
<script src="<?php echo base_url(); ?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- ChartJS 1.0.1 -->
<script src="<?php echo base_url(); ?>plugins/chartjs/Chart.min.js"></script>
<script src="<?php echo base_url(); ?>dist/js/demo.js"></script>
<!-- HighChart-->
<script src="<?php echo base_url(); ?>bootstrap/js/highcharts.js"></script>
<script src="<?php echo base_url(); ?>bootstrap/js/highcharts-more.js"></script>
<script src="<?php echo base_url(); ?>bootstrap/js/accessibility.js"></script>
<!-- <script src="<?php echo base_url(); ?>bootstrap/js/exporting.js"></script> -->
<!-- DataTables -->
<!-- <script src="<?php echo base_url(); ?>plugins/datatables/jquery.dataTables.min.js"></script> -->
<!-- <script src="<?php echo base_url(); ?>plugins/datatables/dataTables.bootstrap.min.js"></script> -->
<!-- DataTables Net -->
<script src="<?php echo base_url() ?>plugins/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>plugins/datatables.net/js/dataTables.fixedColumns.min.js"></script>
<script src="<?php echo base_url() ?>plugins/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- Chosen -->
<script src="<?php echo base_url() ?>plugins/chosen/chosen.jquery.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>plugins/input-mask/jquery.inputmask.js"></script>
<script src="<?php echo base_url(); ?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="<?php echo base_url(); ?>plugins/input-mask/jquery.inputmask.extensions.js"></script>
<!-- Datepicker -->
<script src="<?php echo base_url(); ?>dist/jquery-ui-1.11.2/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>dist/jquery-ui-1.11.2/jquery-timepicker/jquery-ui-timepicker-addon.js"></script>
<script src="<?php echo base_url(); ?>dist/jquery-ui-1.11.2/jquery-timepicker/jquery-ui-sliderAccess.js"></script>
<!-- CK Editor -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/ckfinder/ckfinder.js"></script>
<!-- Screenshot -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/screenshot/html2canvas.min.js"></script>
<!-- Print Preview -->
<script type="text/javascript" src="<?php echo base_url(); ?>plugins/printPreview/src/jquery.print-preview.js"></script>
<!-- Masonry Grid -->
<script src="<?php echo base_url(); ?>plugins/masonry/masonry.pkgd.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>dist/js/global.js?t=<?php echo time() ?>"></script>


<script type="text/javascript">
	var base_url = "<?php echo base_url(); ?>";
</script>

<style type="text/css">
	/* Modal bisa discroll jika lebih tinggi dari layar */
	.modal {
	    overflow-y: auto !important;
	}

	.modal-dialog {
	    margin: 30px auto !important;
	}

	.modal-content {
	    max-height: calc(100vh - 60px);
	    display: flex;
	    flex-direction: column;
	}

	.modal-body {
	    overflow-y: auto !important;
	    overflow-x: auto !important;
	    -webkit-overflow-scrolling: touch;
	    max-height: calc(100vh - 180px);
	}

	.classroom-detail-page .manage-menu {
	  display: none;
	  position: fixed;
	  z-index: 99999;
	  min-width: 210px;
	  max-height: calc(100vh - 20px);
	  overflow-y: auto;
	  overflow-x: hidden;
	  background: #ffffff;
	  border: 1px solid #e5e7eb;
	  border-radius: 12px;
	  box-shadow: 0 16px 35px rgba(15, 23, 42, 0.16);
	  padding: 8px;
	  list-style: none;
	  text-align: left;
	  margin: 0;
	}

	main {
		padding-top: 72px !important;
	}

	/* Bootstrap 3 */
	body.modal-open {
	    overflow-y: auto !important;
	    padding-right: 0 !important;
	}

	/* Responsive DataTables and Form optimization for mobile devices (<= 768px, including 414px) */
	@media (max-width: 768px) {
		html, body { max-width: 100%; overflow-x: hidden !important; }
		.content-wrapper, .content, .main-footer { max-width: 100%; }
		.content { padding-left: 12px !important; padding-right: 12px !important; }
		.row { margin-left: 0 !important; margin-right: 0 !important; }
		[class*="col-"] { max-width: 100%; }
		.form-control, .chosen-container { max-width: 100%; }
		.btn { min-height: 42px; }
		.table-responsive { border: 0 !important; }
		.dataTables_wrapper {
			overflow-x: auto !important;
			-webkit-overflow-scrolling: touch !important;
			width: 100% !important;
		}
		.dataTables_wrapper .dataTables_length,
		.dataTables_wrapper .dataTables_filter {
			float: none !important;
			text-align: left !important;
			display: block !important;
			width: 100% !important;
			margin-bottom: 10px !important;
		}
		.dataTables_wrapper .dataTables_filter {
			margin-top: 6px !important;
		}
		.dataTables_wrapper .dataTables_filter input {
			width: 100% !important;
			max-width: 100% !important;
			box-sizing: border-box !important;
			margin-left: 0 !important;
			height: 42px !important;
			border-radius: 12px !important;
		}
		.dataTables_wrapper .dataTables_info {
			float: none !important;
			text-align: center !important;
			width: 100% !important;
			padding: 10px 0 !important;
			font-size: 11px !important;
		}
		.dataTables_wrapper .dataTables_paginate {
			float: none !important;
			text-align: center !important;
			width: 100% !important;
			display: flex !important;
			justify-content: center !important;
			flex-wrap: wrap !important;
			gap: 4px !important;
		}
		table.dataTable,
		table.assessment-table,
		table.progress-table,
		table.user-table,
		table.classroom-table {
			min-width: 620px !important;
		}
	}
</style>

<!-- Global Zoom Controller Floating Action Widget -->
<script src="<?php echo base_url(); ?>dist/js/global_zoom.js?v=<?php echo time(); ?>"></script>
