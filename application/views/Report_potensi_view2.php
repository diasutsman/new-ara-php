<!DOCTYPE html>
<html>
	<head>
		<title>Hasil Laporan Tes Potensi</title>
		<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
		<link rel="stylesheet" href="<?php echo base_url().'bootstrap/css/bootstrap.css';?>">
		<link rel="stylesheet" href="<?php echo base_url().'dist/css/form.css';?>">
		<!-- Print Preview -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
		<style>
		    body {
		        font-family: Arial, Helvetica, sans-serif;
		        font-size: 13px;
		        margin: 20px;
		    }

		    .section-title {
		        font-weight: bold;
		        font-size: 20px;
		        color: #555;
		        margin-bottom: 8px;
		    }

		    .profil-table {
		        width: 100%;
		        border-collapse: collapse;
		        border: 2px solid #1f4e79; /* bingkai tabel luar */
		    }

		    .profil-table th,
		    .profil-table td {
		        border: 1px solid #d0d0d0;
		        padding: 6px 8px;
		    }

		    .profil-table thead th {
		        background-color: #1f4e79;
		        color: #ffffff;
		        font-weight: bold;
		        text-align: center;
		    }

		    .profil-table thead .title-left {
		        text-align: left;
		    }

		    .profil-table thead .has-arrow {
		        position: relative;
		        padding-right: 18px;
		    }

		    .profil-table thead .has-arrow::after {
		        content: "▼";
		        font-size: 9px;
		        position: absolute;
		        right: 6px;
		        top: 50%;
		        transform: translateY(-50%);
		    }

		    .profil-table tbody td {
		        vertical-align: middle;
		    }

		    .profil-table tbody tr:nth-child(even) {
		        background-color: #f5f5f5;
		    }

		    .col-no {
		        width: 30px;
		        text-align: center;
		    }

		    .col-desc {
		        width: 340px;
		    }

		    .col-level {
		        width: 40px;
		        text-align: center;
		    }

		    .col-skj,
		    .col-gap {
		        width: 50px;
		        text-align: center;
		        font-weight: bold;
		    }

		    .mark-x {
		        color: #c0392b;
		        font-size: 18px;
		        font-weight: bold;
		    }

		    /* Baris ringkasan bawah */
		    .summary-main {
		        background-color: #1f4e79;
		        color: #ffffff;
		        font-weight: bold;
		        text-align: center;
		    }

		    .summary-sub {
		        background-color: #1f4e79;
		        color: #ffffff;
		        font-weight: bold;
		        text-align: center;
		    }
		    .ringkasan-table {
		        width: 100%;
		        border-collapse: collapse;
		        border: 2px solid #1f4e79; /* garis luar */
		    }

		    .ringkasan-table th,
		    .ringkasan-table td {
		        border: 1px solid #d0d0d0;
		        padding: 6px 8px;
		    }

		    .ringkasan-table thead th {
		        background-color: #1f4e79;
		        color: #ffffff;
		        font-weight: bold;
		        text-align: center;
		    }

		    .ringkasan-table tbody tr:nth-child(odd) {
		        background-color: #ffffff;
		    }

		    .ringkasan-table tbody tr:nth-child(even) {
		        background-color: #f2f2f2;
		    }

		    .ringkasan-table td {
		        vertical-align: middle;
		    }
		    .uraian-table {
		        width: 100%;
		        border-collapse: collapse;
		        border: 2px solid #1f4e79;
		    }

		    .uraian-table th,
		    .uraian-table td {
		        border: 1px solid #d0d0d0;
		        padding: 6px 8px;
		    }

		    .uraian-table thead th {
		        background-color: #1f4e79;
		        color: #ffffff;
		        font-weight: bold;
		        text-align: center;
		        position: relative;
		    }

		    /* Panah sort */
		    .uraian-table thead .has-arrow::after {
		        content: "▼";
		        font-size: 9px;
		        position: absolute;
		        right: 8px;
		        top: 6px;
		    }

		    /* Alternating row */
		    .uraian-table tbody tr:nth-child(odd) {
		        background-color: #ffffff;
		    }

		    .uraian-table tbody tr:nth-child(even) {
		        background-color: #f5f5f5;
		    }

		    .col-no {
		        width: 30px;
		        text-align: center;
		    }
		    .col-desc {
		        width: 300px;
		        font-weight: bold;
		    }
		    .col-uraian {
		        width: auto;
		        text-align: left;
		    }
		</style>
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
					Hasil Test - LAPORAN POTENSI
				</div>
				<div class="col-xs-4 col-logo">
					<img style="height:35px; width;auto" src="<?php echo $this->config->item('web_url').'/dist/img/logo_ara.png';?>"/>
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

		<div style="margin: 40px auto; padding:20px; width: 100%; min-height: 280px; border: thin solid black">
		<div class="section-title">I. PROFIL POTENSIAL</div>

		<table class="profil-table">
		    <thead>
		        <tr>
		            <th rowspan="2" class="col-no has-arrow"></th>
		            <th rowspan="2" class="col-desc title-left has-arrow">DESKRIPSI POTENSIAL</th>
		            <th colspan="5">TINGKAT KEMAHIRAN</th>
		            <th rowspan="2" class="col-skj">SKJ</th>
		            <th rowspan="2" class="col-gap">GAP</th>
		        </tr>
		        <tr>
		            <th class="col-level has-arrow">1</th>
		            <th class="col-level has-arrow">2</th>
		            <th class="col-level has-arrow">3</th>
		            <th class="col-level has-arrow">4</th>
		            <th class="col-level has-arrow">5</th>
		        </tr>
		    </thead>
		    <tbody>
		        <tr>
		            <td class="col-no">1</td>
		            <td class="col-desc">Kemampuan Intelektual</td>
		            <td class="col-level" align="center"><?php echo ($finalGTB == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGTB == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGTB == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGTB == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGTB == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalGTB - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">2</td>
		            <td class="col-desc">Kemampuan Interpersonal</td>
		            <td class="col-level" align="center"><?php echo ($finalInter == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalInter == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalInter == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalInter == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalInter == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalInter - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">3</td>
		            <td class="col-desc">Kesadaran Diri</td>
		            <td class="col-level" align="center"><?php echo ($finalSA == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalSA == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalSA == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalSA == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalSA == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalSA - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">4</td>
		            <td class="col-desc">Kemampuan Berpikir Kritis &amp; Strategis</td>
		            <td class="col-level" align="center"><?php echo ($finalCT == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalCT == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalCT == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalCT == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalCT == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalCT - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">5</td>
		            <td class="col-desc">Kemampuan Menyelesaikan Masalah</td>
		            <td class="col-level" align="center"><?php echo ($finalPS == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalPS == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalPS == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalPS == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalPS == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalPS - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">6</td>
		            <td class="col-desc">Kecerdasan Emosional</td>
		            <td class="col-level" align="center"><?php echo ($finalEQ == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalEQ == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalEQ == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalEQ == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalEQ == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalEQ - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">7</td>
		            <td class="col-desc">Kemampuan Belajar Cepat &amp; Mengembangkan Diri</td>
		            <td class="col-level" align="center"><?php echo ($finalLA == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalLA == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalLA == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalLA == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalLA == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalLA - 3 ?></td>
		        </tr>
		        <tr>
		            <td class="col-no">8</td>
		            <td class="col-desc">Motivasi &amp; Komitmen</td>
		           <td class="col-level" align="center"><?php echo ($finalGrit == 1) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGrit == 2) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGrit == 3) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGrit == 4) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-level" align="center"><?php echo ($finalGrit == 5) ? "<span class='mark-x'>&times;</span>" : "" ?></td>
		            <td class="col-skj">3</td>
		            <td class="col-gap"><?php echo $finalGrit - 3 ?></td>
		        </tr>
		    </tbody>
		    <tfoot>
		        <tr>
		            <td colspan="9" class="summary-main">
		                JPM Potensial : <?php 
		                $jpm = ($finalGrit + $finalLA + $finalEQ + $finalInter + $finalPS + $finalCT + $finalGTB + $finalSA) / 8 * 20;
		                echo number_format($jpm,2) ?>
		            </td>
		        </tr>
		        <tr>
		            <td colspan="9" class="summary-sub">
		                Kategori Potensial : <?php if ($jpm >= 80) {
		                	echo "Tinggi";
		                } else if ($jpm >= 60) {
		                	echo "Menengah";
		                } else {
		                	echo "Rendah"; 
		                }
		                ?>
		            </td>
		        </tr>
		    </tfoot>
		</table>
		
	</div>

		<!-- ========================== SUB - DESKRIPSI DAN SKOR =================== -->
		<div class="container-fluid printedarea">
			<div class="section-title">II. RINGKASAN PROFIL POTENSIAL</div>

			<table class="ringkasan-table">
			    <thead>
			        <tr>
			            <th width="50%">AREA KEKUATAN</th>
			            <th>AREA PENGEMBANGAN</th>
			        </tr>
			    </thead>
			    <tbody>
			        <tr>
			            <td><?php if ($finalGTB >= 3) echo "<b>Kemampuan Intelektual</b>"; ?></td>
			            <td><?php if ($finalGTB < 3) echo "<b>Kemampuan Intelektual</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalInter >= 3) echo "<b>Kemampuan Interpersonal</b>"; ?></td>
			            <td><?php if ($finalInter < 3) echo "<b>Kemampuan Interpersonal</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalSA >= 3) echo "<b>Kesadaran Diri</b>"; ?></td>
			            <td><?php if ($finalSA < 3) echo "<b>Kesadaran Diri</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalCT >= 3) echo "<b>Kemampuan Berpikir Kritis & Strategis</b>"; ?></td>
			            <td><?php if ($finalCT < 3) echo "<b>Kemampuan Berpikir Kritis & Strategis</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalPS >= 3) echo "<b>Kemampuan Menyelesaikan Masalah</b>"; ?></td>
			            <td><?php if ($finalPS < 3) echo "<b>Kemampuan Menyelesaikan Masalah</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalEQ >= 3) echo "<b>Kecerdasan Emosional</b>"; ?></td>
			            <td><?php if ($finalEQ < 3) echo "<b>Kecerdasan Emosional</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalLA >= 3) echo "<b>Kemampuan Belajar Cepat & Mengembangkan Diri</b>"; ?></td>
			            <td><?php if ($finalLA < 3) echo "<b>Kemampuan Belajar Cepat & Mengembangkan Diri</b>"; ?></td>
			        </tr>
			        <tr>
			            <td><?php if ($finalGrit >= 3) echo "<b>Motivasi & Komitmen</b>"; ?></td>
			            <td><?php if ($finalGrit < 3) echo "<b>Motivasi & Komitmen</b>"; ?></td>
			        </tr>
			    </tbody>
			</table>
		</div>
		<div class="container-fluid printedarea" style="margin-top: 40px">
			<div class="section-title">III. URAIAN POTENSIAL</div>

			<table class="uraian-table">
			    <thead>
			        <tr>
			            <th class="col-no has-arrow"></th>
			            <th width="30%" class="col-desc has-arrow">DESKRIPSI POTENSIAL</th>
			            <th class="col-uraian has-arrow">Uraian</th>
			        </tr>
			    </thead>

			    <tbody>
			        <tr>
			            <td class="col-no">1</td>
			            <td class="col-desc">Kemampuan Intelektual</td>
			            <td class="col-uraian"><?php echo $uraianGTB ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">2</td>
			            <td class="col-desc">Kemampuan Interpersonal</td>
			            <td><?php echo $uraianInter ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">3</td>
			            <td class="col-desc">Kesadaran Diri</td>
			            <td><?php echo $uraianSA ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">4</td>
			            <td class="col-desc">Kemampuan Berpikir Kritis &amp; Strategis</td>
			            <td><?php echo $uraianCT ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">5</td>
			            <td class="col-desc">Kemampuan Menyelesaikan Masalah</td>
			            <td><?php echo $uraianPS ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">6</td>
			            <td class="col-desc">Kecerdasan Emosional</td>
			            <td><?php echo $uraianEQ ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">7</td>
			            <td class="col-desc">Kemampuan Belajar Cepat &amp; Mengembangkan Diri</td>
			            <td><?php echo $uraianLA ?></td>
			        </tr>
			        <tr>
			            <td class="col-no">8</td>
			            <td class="col-desc">Motivasi &amp; Komitmen</td>
			            <td><?php echo $uraianGrit ?></td>
			        </tr>

			    </tbody>
			</table>
		</div>
	</body>
</html>