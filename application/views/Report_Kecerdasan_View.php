<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test Kecerdasan</title>
	<?php include "includes/include_js_css.php"; ?>
	<style type="text/css" media="print">
	  /*@page { size: landscape; }*/
	</style>
</head>
<body>
	<div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div>
	<div class="header-for-print">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - Kecerdasan
				</td>
				<td width="50%" align="right">
					<img src="<?php echo base_url() ?>dist/img/logo_report.png" width="200px" />
				</td>
			</tr>
			<tr>
				<td width="150px">Nama Assessment</td>
				<td width="10px">:</td>
				<td><?php echo $class->classNm ?></td>
			</tr>
			<tr>
				<td>Deskripsi</td>
				<td width="10px">:</td>
				<td><?php echo $class->info ?></td>
			</tr>
			<tr>
				<td>Waktu Test</td>
				<td width="10px">:</td>
				<td><?php echo date('d M Y', strtotime($class->startDt)) ?> s/d <?php echo date('d M Y', strtotime($class->endDt)) ?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>Nama Peserta</td>
				<td width="10px">:</td>
				<td><strong><?php echo $users->employee_name ?></strong></td>
			</tr>
			<tr>
				<td>ID</td>
				<td width="10px">:</td>
				<td><?php echo $users->nip ?></td>
			</tr>
			<tr>
				<td>Jabatan</td>
				<td width="10px">:</td>
				<td><?php echo $users->jabatan ?></td>
			</tr>
			<tr>
				<td>Unit Kerja</td>
				<td width="10px">:</td>
				<td><?php echo ($users->unker == "") ? "-" : $users->unker ?></td>
			</tr>
		</table>
		<hr style="border-color: rgb(0,154,192) !important; margin-top: 0;" />
	</div>

	<div class="content">
		<table width="100%" >
			<thead class="report-table">
				<tr>
					<td>
						<div class="header-space"></div>
					</td>
				</tr>
			</thead>
			<tr>
				<td width="300px" valign="top" align="center">
					<div class="blue-box pull-left">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:18pt">IQ CFIT</td>
							</tr>
							<tr>
								<td align="center" style="font-size:42pt"><?php echo $IQCFIT ?></td>
							</tr>
						</table>
					</div>

					<div class="blue-box pull-left" style="margin-left: 20px">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:18pt">IQ GATB</td>
							</tr>
							<tr>
								<td align="center" style="font-size:42pt"><?php echo $IQGATB ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td valign="top" style="padding-top: 30px">
					<table cellpadding="5px" width="100%" style="font-size: 14pt">
						<tr>
							<td width="185px">- Klasifikasi</td>
							<td width="20px">:</td>
							<td><strong>
								<?php 
									switch ($kecerdasan_umum) {
										case 1 : echo 'Very Bad'; break;
										case 2 : echo 'Average'; break;
										case 3 : echo 'Good'; break;
										case 4 : echo 'Very Good'; break;
										case 5 : echo 'Excellent'; break;
									}
								?>
							</strong></td>
						</tr>
						<tr>
							<td>- Klasifikasi Lain</td>
							<td>:</td>
							<td><strong>-</strong></td>
						</tr>
						<tr>
							<td>- Min Skor (Skala 5)</td>
							<td>:</td>
							<td><strong>3</strong> &nbsp;Rata-rata</td>
						</tr>
						<tr>
							<td>- Min Skor (Skala 7)</td>
							<td>:</td>
							<td><strong>3</strong> &nbsp;Rata-rata batas bawah</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="2" valign="middle" align="center">
					<br/><br/>
				</td>
			</tr>
			<tr>
				<td colspan="2" valign="middle" align="center" class="table-blue-header">
					GRAFIK KECERDASAN INDIVIDU
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<br/><br/>
					<div id="container" style="width: 400px">
						
					</div>
				</td>
			</tr>
		</table>

		<div class="header-space"></div>
		<table width="100%" style="margin-top: 46px">
			<tr>
				<td colspan="3" valign="middle" align="center" class="table-blue-header">
					KOMPETENSI YANG DIEVALUASI
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Kecerdasan Umum
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $kecerdasan_umum ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					<?php echo $kecerdasan_umum_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Berpikir Konseptual
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_konseptual ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					<?php echo $berpikir_konseptual_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Berpikir Analisa
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_analisa ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $berpikir_analisa_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Berpikir Sintesa
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_sintesa ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $berpikir_sintesa_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Kemampuan Berpikir Logis
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_logis ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $berpikir_logis_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Berpikir Kritis
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_kritis ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $berpikir_kritis_text ?>
				</td>
			</tr>
		</table>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 90px">
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Penalaran Numerik
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $penalaran_numerik ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $penalaran_numerik_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Daya Konsentrasi
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $daya_konsentrasi ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					<?php echo $daya_konsentrasi_text ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Penalaran Verbal
				</td>
				<td>
					<div class="small-blue-box">
						<table width="100%">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $penalaran_verbal ?></td>
							</tr>
						</table>
					</div>
				</td>
				<td class="td-desc-box">
					 <?php echo $penalaran_verbal_text ?>
				</td>
			</tr>
		</table>
	</div>
</body>
</html>
<script type="text/javascript">
	// $(document).ready(function(e) {
	// 	$('a.print-preview').printPreview();
	// })
	
	// $(document).bind('keydown',function(e) {
	// 	var code = (e.keyCode ? e.keyCode : e.which);
	// 	if (code == 80 && !$('#print-modal').length) {
	// 		$.printPreview.loadPrintPreview();
	// 		return false;
	// 	}           
	// });


	Highcharts.chart('container', {

		chart: {
			polar: true,
			type: 'line'
		},

		title: {
			text: '',
			x: -80
		},

		pane: {
			size: '80%'
		},

		xAxis: {
			categories: ['Kecerdasan Umum', 'Berpikir Konseptual', 'Berpikir Analisa', 'Berpikir Sintesa',
			'Kemampuan Berpikir Logis', 'Berpikir Kritis', 'Penalaran Numerik', 'Daya Konsentrasi', 'Penalaran Verbal'],
			tickmarkPlacement: 'on',
			lineWidth: 0
		},

		yAxis: {
			gridLineInterpolation: 'polygon',
			lineWidth: 0,
			min: 0
		},

		tooltip: {
			shared: true,
			pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:,.0f}</b><br/>'
		},

		legend: {
			align: 'center',
	        verticalAlign: 'bottom',
	        x: 0,
	        y: 0
		},

		series: [{
			name: 'Grafik Kecerdasan',
			type: 'area',
			data: [<?php echo $kecerdasan_umum ?>, <?php echo $berpikir_konseptual ?>, <?php echo $berpikir_analisa ?>, <?php echo $berpikir_sintesa ?>, <?php echo $berpikir_logis ?>, <?php echo $berpikir_kritis ?>,<?php echo $penalaran_numerik ?>,<?php echo $daya_konsentrasi ?>,<?php echo $penalaran_verbal ?>],
			pointPlacement: 'on'
		}],

		responsive: {
			rules: [{
				condition: {
					maxWidth: 500
				},
				chartOptions: {
					legend: {
						align: 'center',
						verticalAlign: 'bottom',
						layout: 'horizontal'
					},
					pane: {
						size: '70%'
					}
				}
			}]
		}

	});
	// window.print();
	// window.location = base_url;
</script>