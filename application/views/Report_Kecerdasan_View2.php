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
	<!-- <div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div> -->
	<div class="header-for-print" style="margin-bottom: 0px;height: auto">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - Kecerdasan
				</td>
				<td width="50%" align="right">
					<img src="<?php echo $this->config->item("web_url"); ?>/dist/img/logo_report.png" width="200px" />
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

	<div class="content" style="padding-top: 270px">
		<table width="100%" >
			<tr>
				<td width="150px"  align="center">
					<!-- <div class=" pull-left"> -->
						<table class="blue-box" width="100%">
							<tr>
								<td align="center" style="font-size:18pt">IQ CFIT</td>
							</tr>
							<tr>
								<td align="center" style="font-size:42pt"><?php echo $IQCFIT ?></td>
							</tr>
						</table>
					<!-- </div> -->
				</td>
				<td width="150px">
					<!-- <div class="blue-box pull-left" style="margin-left: 20px"> -->
						<table class="blue-box" width="100%">
							<tr>
								<td align="center" style="font-size:18pt">IQ GATB</td>
							</tr>
							<tr>
								<td align="center" style="font-size:42pt"><?php echo $IQGATB ?></td>
							</tr>
						</table>
					<!-- </div> -->
				</td>
				<td valign="top" style="padding-top: 0px">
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
				<td colspan="4" valign="middle" align="center">
					<br/><br/><br/><br/><br/><br/>
				</td>
			</tr>
			<tr>
				<td colspan="4" valign="middle" align="center" class="table-blue-header">
					GRAFIK KECERDASAN INDIVIDU
				</td>
			</tr>
			<tr>
				<td colspan="4" align="center">
					<br/><br/>
					<img src="uploads/downloads/chart.png" height="450px" style="max-width: none !important" />
					<br/><br/>
				</td>
			</tr>
		</table>

		<!-- <div class="header-space"></div> -->
		<table width="100%" style="margin-top: 46px">
			<tr>
				<td colspan="2" valign="middle" align="center">
					<br/><br/><br/><br/>
				</td>
			</tr>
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
					<!-- <div > -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $kecerdasan_umum ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div > -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_konseptual ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_analisa ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_sintesa ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_logis ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $berpikir_kritis ?></td>
							</tr>
						</table>
					<!-- </div> -->
				</td>
				<td class="td-desc-box">
					 <?php echo $berpikir_kritis_text ?>
				</td>
			</tr>
		</table>
		<!-- <div class="header-space"></div> -->
		<table width="100%" style="margin-top: 0px">
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="300px" class="cell-header" align="right">
					Penalaran Numerik
				</td>
				<td>
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $penalaran_numerik ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $daya_konsentrasi ?></td>
							</tr>
						</table>
					<!-- </div> -->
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
					<!-- <div class="small-blue-box"> -->
						<table width="100%" class="small-blue-box">
							<tr>
								<td align="center" style="font-size:32pt"><?php echo $penalaran_verbal ?></td>
							</tr>
						</table>
					<!-- </div> -->
				</td>
				<td class="td-desc-box">
					 <?php echo $penalaran_verbal_text ?>
				</td>
			</tr>
		</table>
	</div>
</body>
</html>