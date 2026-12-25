<!DOCTYPE html>
<html>
	<head>
		<title>Hasil Laporan Team Accountability</title>
		<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
		<link rel="stylesheet" href="<?php echo base_url().'bootstrap/css/bootstrap.css';?>">
		<link rel="stylesheet" href="<?php echo base_url().'dist/css/form.css';?>">
		<!-- Print Preview -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
	</head>
	<body>
		<!-- <button class="outer" onclick="window.print()">Cetak Halaman Web</button> -->
		<div id="print-modal-controls" style="display: block;z-index: 99999;padding:1px">
			<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
		</div>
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
					Hasil Test - TEAM ACCOUNTABILITY
				</div>
				<div class="col-xs-4 col-logo">
					<img style="height:35px; width;auto" src="<?php echo base_url().'dist/img/logo_ara.png';?>"/>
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
				<div class="subformheader" style="margin-top:0px">
					<span class="contentheader-full blueheader" style="font-size: 14pt">
						<b>LAPORAN TEAM ACCOUNTABILITY</b>
					</span>
				</div>
			</div>
			<!-- ok -->
			<br/><br/>
			<table width="100%" style="border-collapse: collapse;border:none">
				<thead>
					<tr>
						<th width="25%" class="text-center" style="border:thin solid black"><b>Dimensions of Team Accountability</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="10"><b>Low</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="10"><b>Average</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="9"><b>High</b></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td style="font-size: 8pt;border:thin solid black">Personal Accountability</td>
						<?php for($i=7;$i<=35;$i++) { ?>
							<td align="center" width="2.5%" <?php 
								if ($i <= 16) {
									echo "style='background: #fde9d9 !important;border:thin solid black'";
								} else if ($i <= 26) {
									echo "style='background: #ffff8f !important;border:thin solid black'";
								} else {
									echo "style='background: #eaf1dd !important;border:thin solid black'";
								}
							?>><?php if (($i + 1) == $skor["Personal Responsibility"]) { ?>
									<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
								<?php } ?>
							</td>
						<?php } ?>
					</tr>
					<tr>
						<td style="font-size: 8pt;border:thin solid black">Mutual Accountability</td>
						<?php for($i=7;$i<=35;$i++) { ?>
							<td align="center" width="2.5%" <?php 
								if ($i <= 16) {
									echo "style='background: #fde9d9 !important;border:thin solid black'";
								} else if ($i <= 26) {
									echo "style='background: #ffff8f !important;border:thin solid black'";
								} else {
									echo "style='background: #eaf1dd !important;border:thin solid black'";
								}
							?>><?php if (($i + 1) == $skor["Accountability to the Team"]) { ?>
									<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
								<?php } ?></td>
						<?php } ?>
					</tr>
					<tr>
						<td style="font-size: 8pt;border:thin solid black">Dealing with Broken Agreements</td>
						<?php for($i=7;$i<=35;$i++) { ?>
							<td align="center" width="2.5%" <?php 
								if ($i <= 16) {
									echo "style='background: #fde9d9 !important;border:thin solid black'";
								} else if ($i <= 26) {
									echo "style='background: #ffff8f !important;border:thin solid black'";
								} else {
									echo "style='background: #eaf1dd !important;border:thin solid black'";
								}
							?>><?php if (($i + 1) == $skor["Accountability to Customer"]) { ?>
									<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
								<?php } ?></td>
						<?php } ?>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td style="border:none"></td>
						<?php for($i=7;$i<=35;$i++) { ?>
							<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
						<?php } ?>
					</tr>
				</tfoot>
			</table>
			<?php
			// echo $personalresponsibility;
			?>
			<br/><br/>
			<b>Dimensions of Team Accountability</b>
		</div>
		<div class="container-fluid printedarea">
			<?php
			echo $personalresponsibility;
			?>
		</div>
		<div class="container-fluid printedarea">
			<?php
			echo $accountabilitytotheteam;
			?>
		</div>
		<!-- <div class="container-fluid printedarea">
			<?php
			echo $accountabilitytotheorganization;
			?>
		</div> -->
		<div class="container-fluid printedarea">
			<?php
			echo $accountabilitytocustomers;
			?>
		</div>
		
	</body>
</html>