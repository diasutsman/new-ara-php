<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test Kemampuan Diferensial (TKD)</title>
	<?php include "includes/include_js_css.php"; ?>
	<style type="text/css" media="print">
	  /* @page { size: landscape; } */
	</style>
</head>
<body>
	<!-- <div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div> -->
	<div class="header-for-print">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - Tes Kemampuan Diferensial (TKD)
				</td>
				<td width="50%" align="right" style="padding-right: 25px">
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
				<td>Waktu Ujian</td>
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
		<!-- <div class="header-space"></div> -->

		<table width="100%" style="margin-top: 220px">
			<tr>
				<td colspan="2"valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					KATEGORI DAN SKOR
				</td>
			</tr>
			<tr>
				<td height="40px;">
					&nbsp;
				</td>
			</tr>
			<tr>
				<td class="papikostick-tab-table-title">
					HASIL INTERPRETASI
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>

		<section>
			<!-- <div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" >Comprehension (Sosial)</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php // echo $dict1->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php // echo isset($tkd1) ? $tkd1 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php // echo $dict1->interpretasi ?>
					</p>
				</div>
			</div> -->

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" >Pengetahuan Umum (Menyelesaikan Kalimat)</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict2->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd2) ? $tkd2 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict2->interpretasi ?>
					</p>
				</div>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" >Verbal Analysis</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict3->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd3) ? $tkd3 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict3->interpretasi ?>
					</p>
				</div>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">Arithmatic Reasoning (Hitungan)</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict5->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd5) ? $tkd5 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict5->interpretasi ?>
					</p>
				</div>
			</div>
		</section>			

		<!-- <div class="header-space"></div> -->

		<!-- <table width="100%" style="margin-top: 0px">
			<tr>
				<td class="papikostick-tab-table-title">
					&nbsp;
				</td>
				<td>&nbsp;</td>
			</tr>
		</table> -->

		<section>
			

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">Logical Reasoning (Deret Angka)</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict6->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd6) ? $tkd6 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict6->interpretasi ?>
					</p>
				</div>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">Melengkapi Kalimat</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict7->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd7) ? $tkd7 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict7->interpretasi ?>
					</p>
				</div>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">General Discrimination (Mencari Ketidaksamaan)</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict8->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd8) ? $tkd8 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict8->interpretasi ?>
					</p>
				</div>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->

		<!-- <table width="100%" style="margin-top: 0px">
			<tr>
				<td class="papikostick-tab-table-title">
					&nbsp;
				</td>
				<td>&nbsp;</td>
			</tr>
		</table> -->

		<section >
			

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">Persepsi Sintesis (Menyusun potongan gambar)</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict9->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd9) ? $tkd9 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict9->interpretasi ?>
					</p>
				</div>
			</div>

			<!-- <table width="100%" style="margin-top: 50px">
				<tr>
					<td class="papikostick-tab-table-title">
						&nbsp;
					</td>
					<td>&nbsp;</td>
				</tr>
			</table> -->

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<div class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="papikostick-title-left">
									<td colspan="3" align="center">Abstract Reasoning (Abstraksi)</td>
								<!-- <td>&nbsp;</td>
									<td>&nbsp;</td> -->
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box"><?php echo $dict10->taraf ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($tkd10) ? $tkd10 : 0 ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-7 papikostick-col-right">
					<p class="papikostick-title-right">
						<?php echo $dict10->interpretasi ?>
					</p>
				</div>
			</div>
		</section>
	</div>	
	
</body>
</html>
<script type="text/javascript">
	// window.print();
</script>