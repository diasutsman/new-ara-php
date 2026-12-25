<!DOCTYPE html>
<html>
	<head>
		<title>Hasil Laporan Learning to Listen</title>
		<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
		<link rel="stylesheet" href="<?php echo base_url().'bootstrap/css/bootstrap.css';?>">
		<link rel="stylesheet" href="<?php echo base_url().'dist/css/form.css';?>">
		<!-- Print Preview -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
	</head>
	<body>
		<!-- <button id="outer" onclick="window.print()">Cetak Halaman Web</button> -->
		<!-- <div id="print-modal-controls" style="display: block;z-index: 99999;padding:1px">
			<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
		</div> -->
		<!-- Document header -->
		<div class="container-fluid header printedarea"> 
			<div class="row">
				<div class="col-xs-6 smallsize italic">
					<span>Dicetak tgl: </span> 
					<?php 
					$tanggal = date_create();
					echo date_format($tanggal, "n/j/Y H:i:sA");
					?>
				</div>
				<div class="col-xs-6 italic floatright">
					<!-- 1 dari 3 halaman -->
				</div>
			</div>
			<!-- ok -->
			<div class="row">
				<div class="col-xs-7 mainheader blueheader">
					Hasil Test - LEARNING TO LISTEN
				</div>
				<div class="col-xs-4 col-logo">
					<img style="height:35px; width:auto" src="<?php echo $this->config->item("web_url"); ?>/dist/img/logo_ara.png"/>
				</div>
			</div>
			<!-- ok -->
			<div class="row">
				<div class="col-xs-12" style="margin-top:20px;padding-bottom:5px;border-bottom:1px solid #0099e6 !important;">
				<table class="tableheader">
					<tr>
						<td style="width: 150px" class="first">Nama Assessment</td>
						<td width="10px" class="second">:</td>
						<td class="third"><?php echo $class->classNm ?></td>
					</tr>
					<tr>
						<td class="first">Deskripsi</td>
						<td class="second" width="10px">:</td>
						<td class="third"><?php echo $class->info ?></td>
					</tr>
					<tr>
						<td class="first">Waktu Test</td>
						<td class="second" width="10px">:</td>
						<td class="third"><?php echo date('d M Y', strtotime($class->startDt)) ?> s/d <?php echo date('d M Y', strtotime($class->endDt)) ?></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td class="first">Nama Peserta</td>
						<td class="second" width="10px">:</td>
						<td class="third"><strong><?php echo $users->employee_name ?></strong></td>
					</tr>
					<tr>
						<td class="first">ID</td>
						<td class="second" width="10px">:</td>
						<td class="third"><?php echo $users->nip ?></td>
					</tr>
					<tr>
						<td class="first">Jabatan</td>
						<td class="second" width="10px">:</td>
						<td class="third"><?php echo $users->jabatan ?></td>
					</tr>
					<tr>
						<td class="first">Unit Kerja</td>
						<td class="second" width="10px">:</td>
						<td class="third"><?php echo ($users->unker == "") ? "-" : $users->unker ?></td>
					</tr>
				</table>
				</div>
			</div>
			<!-- ok -->
			<!-- end of document header -->
		</div>

		<!-- ========================== SUB - DESKRIPSI DAN SKOR =================== -->
		<div class="container-fluid printedarea">
			<div class="row">
				<div class="subformheader" style="margin-top:10px">
					<span class="contentheader-full blueheader" style="font-size: 14pt">
						<center><b>LAPORAN LEARNING TO LISTEN</b></center>
					</span>
				</div>
			</div>
			<!-- ok -->
			<br/><br/>
			<?php $nilaiakhir = $nilai_stayingfocused + $nilai_capturingthemessage + $nilai_helpingthespeakers; ?>
			<table width="100%" style="border-collapse: collapse;border:none">
				<thead>
					<tr>
						<th width="20%" class="text-center" style="border:thin solid black"></th>
						<th width="20%" class="text-center" style="background: #d99594 !important;border:thin solid black" colspan="7"><b><i>Needs Attention</i>/Membutuhkan Perhatian</b></th>
						<th width="20%" class="text-center" style="background: #fbd4b4 !important;border:thin solid black" colspan="12"><b><i>Room for Improvement</i>/Ruang untuk Peningkatan</b></th>
						<th width="20%" class="text-center" style="background: #eaf1dd !important;border:thin solid black" colspan="3"><b><i>Effective</i>/ Efektif</b></th>
						<th width="20%" class="text-center" style="background: #92d050 !important;border:thin solid black" colspan="3"><b><i>Highly Effective</i>/ Sangat Efektif</b></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td style="font-size: 8pt;border:thin solid black">Penilaian Akhir</td>
						<?php for($i=0;$i<25;$i++) { ?>
							<td align="center" width="3.2%" <?php 
								if ($i < 7) {
									echo "style='background: #d99594 !important;border:thin solid black'";
								} else if ($i < 19) {
									echo "style='background: #fbd4b4 !important;border:thin solid black'";
								} else if ($i < 22) {
									echo "style='background: #eaf1dd !important;border:thin solid black'";
								} else {
									echo "style='background: #92d050 !important;border:thin solid black'";
								}
							?>><?php if ($nilaiakhir >= ($i * 5 + 30) && $nilaiakhir < (($i + 1) * 5 + 30)) { ?>
									<img src="dist/img/person-icon.png" height="20px" />
								<?php } ?>
							</td>
						<?php } ?>
					</tr>
					<tr>
				</tbody>
				<tfoot>
					<tr>
						<td style="border:none"></td>
						<?php for($i=0;$i<25;$i++) { ?>
							<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo ($i * 5 + 30) ?></span></td>
						<?php } ?>
					</tr>
				</tfoot>
			</table>

			<?php
			// echo $stayingfocused;
			?>
			<br/><br/>
			<b><i>DIMENSIONS OF LISTENING</i></b>
		</div>
		<div class="container-fluid printedarea">
			<?php
			echo $stayingfocused;
			?>
		</div>
		<br/>
		<div class="container-fluid printedarea">
			<?php
			echo $capturingthemessage;
			?>
		</div>
		<br/>
		<div class="container-fluid printedarea" style="margin-top: 160px">
			<?php
			echo $helpingthespeakers;
			?>
		</div>
		<!-- ========================== SUB - LISTENING MODEL =================== -->
		<!-- <div class="container-fluid printedarea">
			<div class="row">
				<div class="subformheader" style="margin-top:10px">
					<span class="contentheader-full blueheader">
						LISTENING MODEL
					</span>
				</div>
			</div>
			<?php
			// echo $thelisteningmeter;
			?>
		</div> -->

	<!-- 	<div class="container-fluid printedarea">
			<div class="row">
				<div class="col-xs-12" style="margin-top:50px">
					<span class="contentheader-full bgbluetosca">
						The Listening Model
					</span>
				</div>
			</div>
			
			<?php
			// echo $thelisteningmodel;
			?>
		</div> -->
		
	</body>
</html>