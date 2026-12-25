<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test TLS</title>
	<?php include "includes/include_js_css.php"; ?>
	<!-- Print Preview -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
</head>
<body>
	<div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div>
	<div class="header-for-print">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - TLS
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

	<!-- <div class="footer-for-print">
	</div> -->
	<div class="header-space"></div>
	<div class="content">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important; color: #ffffff !important;">
					LAPORAN SURVEY KEPEMIMPINAN
				</td>
			</tr>
		</table>

		<section class="page-break" id="communication" style="margin-top: 100px; padding: 0 30px;">

			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						A. KOMUNIKASI
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Communication"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">KOMUNIKASI</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Komunikasi merupakan suatu proses penyampaian informasi, pesan, atau gagasan yang disampaikan oleh komunikator kepada komunikan, dengan menggunakan media akhirnya mendapatkan umpan balik atau efek tertentu. Komunikasi berjalan dinamis dan dapat berubah silir berganti sesuai dengan situasi.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $communication ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_communication->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_communication->saran ?>
			</div>
		</section>

		<div class="header-space"></div>
		<section id="thinking-skills" style="margin-top: 0px; padding: 0 30px;">
			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						B. KETERAMPILAN BERPIKIR
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Thinking Skills"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">KETERAMPILAN BERPIKIR</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Keterampilan berpikir merupakan sebuah proses kognitif yang kita gunakan untuk memecahkan masalah, membuat keputusan, bertanya, membuat rencana, mengatur dan membuat informasi secara objektif, bukan berdasarkan emosi.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $thinking_skills ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_thinking_skills->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_thinking_skills->saran ?>
			</div>
		</section>

		<section class="page-break" id="administration" style="margin-top: 50px; padding: 0 40px;">
			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						C. ADMINISTRASI
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Administration"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">ADMINISTRASI</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Administrasi adalah kemampuan untuk melaksanakan seluruh rangkaian kegiatan perkantoran secara efisien dan efektif, kapan pun dan di mana pun pekerjaan itu harus dilakukan, serta menggerakkan mereka yang melaksanakannya, dalam rangka mencapai suatu tujuan.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $administration ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_administration->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_administration->saran ?>
			</div>
		</section>

		<div class="header-space"></div>
		<section id="influence-skills" style="margin-top: 10px; padding: 0 40px;">
			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						D. KETERAMPILAN MEMPENGARUHI ORANG LAIN
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Influence Skills"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">KETERAMPILAN MEMPENGARUHI ORANG LAIN</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Keterampilan mempengaruhi orang lain merupakan kemampuan untuk dapat membujuk dan mendorong orang lain untuk mendukung gagasan/ide yang kita miliki. Termasuk di dalamnya mengarahkan orang lain untuk berperilaku sesuai tujuan tertentu, memanfaatkan taktik dengan cara yang dapat menjalin koneksi dan menginspirasi mereka.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $influence_skills ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_influence_skills->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_influence_skills->saran ?>
			</div>
		</section>

		<section class="page-break" id="interpersonal-skills" style="margin-top: 50px; padding: 0 40px;">
			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						E. KETERAMPILAN INTERPERSONAL
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Interpersonal Skills"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">KETERAMPILAN INTERPERSONAL</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Keterampilan interpersonal <i>(interpersonal skills)</i> merupakan kemampuan yang digunakan dalam berinteraksi dan berkomunikasi dengan orang lain menggunakan komunikasi verbal dan non verbal, seperti peka terhadap gestur tubuh yang ditampilkan dan dapat menginterpretasinya secara akurat sebagai efektif respon.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $interpersonal_skills ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_interpersonal_skills->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_interpersonal_skills->saran ?>
			</div>
		</section>

		<div class="header-space"></div>
		<section id="change-management" style="margin-top: 10px; padding: 0 40px;">
			<div class="row">
				<div class="col-100">
					<span style="color: navy;font-size: 14pt">
						F. MANAJEMEN PERUBAHAN
					</span>
					<br/><br/>
					<table width="100%" style="border-collapse: collapse;border:none">
						<tbody>
							<tr>
								<td width="12.5%" align="center" style="font-size: 8pt;border:thin solid black">Sangat Kurang</td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%" <?php 
										if ($i <= 12) {
											echo "style='background: #d99594 !important;border:thin solid black'";
										} else if ($i <= 17) {
											echo "style='background: #fbd4b4 !important;border:thin solid black'";
										} else if ($i <= 28) {
											echo "style='background: #ffffcf !important;border:thin solid black'";
										} else {
											echo "style='background: yellow !important;border:thin solid black'";
										}
									?>><?php if ($i == $skor["Change Management"]) { ?>
											<img src="<?php echo base_url() ?>dist/img/person-icon.png" style="height:20px !important" />
										<?php } ?>
									</td>
								<?php } ?>
								<td width="12.5%" align="center"  style="font-size: 8pt;border:thin solid black">Sangat Baik</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td style="border:none"></td>
								<?php for($i=6;$i<=36;$i++) { ?>
									<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
								<?php } ?>
								<td style="border:none"></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
			<br/>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
				<b style="color: #ffffff !important">MANAJEMEN PERUBAHAN</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Manajemen perubahan  adalah suatu alat, proses, dan teknik untuk mengelola seluruh akibat yang dihasilkan karena adanya perubahan dalam sebuah organisasi. Termasuk di dalamnya mengubah perilaku individu, tim, dan organisasi kepada kondisi masa depan yang diinginkan. Semuanya digunakan sebagai alat untuk dapat memimpin individu/tim/organisasi melalui perubahan dan mencapai tujuan bersama
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Kriteria: <?php echo $change_management ?></b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				<?php echo $desc_change_management->deskripsi ?>
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">Saran Pengembangan</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<?php echo $desc_change_management->saran ?>
			</div>
		</section>
	</div>
</body>
</html>
<script type="text/javascript">
	// window.print();
</script>