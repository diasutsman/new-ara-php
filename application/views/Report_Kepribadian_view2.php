<!DOCTYPE html>
<html>
	<head>
		<title>Hasil Laporan Kepribadian dan Potensi Akademik</title>
		<link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />
		<link rel="stylesheet" href="<?php echo base_url().'bootstrap/css/bootstrap.css';?>">
		<link rel="stylesheet" href="<?php echo base_url().'dist/css/form.css';?>">
		<!-- Print Preview -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>plugins/printPreview/src/css/print-preview.css">
	</head>
	<body>
		<!-- <button class="outer" onclick="window.print()">Cetak Halaman Web</button> -->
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
					Hasil Test - KEPRIBADIAN DAN POTENSI AKADEMIK
				</div>
				<div class="col-xs-4 col-logo">
					<img style="height:35px; width;auto" src="<?php echo $this->config->item("web_url"); ?>/dist/img/logo_ara.png"/>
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

		<div style="margin: 40px auto; padding:20px; width: 520px; min-height: 280px; border: thin solid black">
		<table width="100%">
			<tr>
				<td align="center" colspan="6">
					<strong>SKOR TES POTENSI AKADEMIK DAN KEPRIBADIAN</strong>
					<br/><br/>
				</td>
			</tr>
			
			<?php if ($tpa != null) { ?>
				<tr>
					<td width="200px"><strong style="font-size:14pt"><u>Potensi Akademik</u></strong></td>
					<td width="10px">:</td>
					<td><strong style="font-size:14pt"><?php echo $totalTPA ?></strong></td>
				</tr>
				<tr><td colspan="3"><br/></td></tr>
			<?php } ?>
			<tr>
				<td><strong style="font-size:14pt"><u>Honesty–Humility</u></strong></td>
				<td width="10px">:</td>
				<td><span style="font-size:14pt"><?php 
				if ($honesty <6 )
					$honText = "Kurang";
				else if ($honesty <= 9)
					$honText = "Cukup";
				else 
					$honText = "Baik";
				echo $honText; ?></span></td>
			</tr>
			<tr>
				<td colspan="3">
					<?php $desk = $Dictionary_model->get_dict_by_category_and_desc(7, "Honesty-Humility", $honText); ?>
					<?php echo $desk->description2;?>
				</td>
			</tr>
			
			<tr>
				<td colspan="3"><br/></td>
			</tr>

			<tr>
				<td><strong style="font-size:14pt"><u>Conscientiousness </u></strong></td>
				<td width="10px">:</td>
				<td><span style="font-size:14pt"><?php 
				if ($cons <6 )
					$conText = "Kurang";
				else if ($cons <= 9)
					$conText = "Cukup";
				else 
					$conText = "Baik";
				echo $conText; ?></span></td>
			</tr>
			<tr>
				<td colspan="3">
					<?php $desk = $Dictionary_model->get_dict_by_category_and_desc(7, "Conscientiousness", $conText); ?>
					<?php echo $desk->description2;?>
				</td>
			</tr>

			<tr>
				<td colspan="3"><br/></td>
			</tr>
		</table>
		
	</div>

		<!-- ========================== SUB - DESKRIPSI DAN SKOR =================== -->
		<div class="container-fluid printedarea">
			<div class="row">
				<div class="subformheader" style="margin-top:0px">
					<span class="contentheader-full blueheader" style="font-size: 14pt">
						<b>LAPORAN KEPRIBADIAN</b>
					</span>
				</div>
			</div>
			<!-- ok -->
			<br/><br/>
			<table width="100%" style="border-collapse: collapse;border:none">
				<thead>
					<tr>
						<th width="25%" class="text-center" style="border:thin solid black"><b>Dimensions of Kepribadian</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="29"><b>Kurang</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="10"><b>Cukup</b></th>
						<th width="25%" class="text-center" style="border:thin solid black" colspan="11"><b>Baik</b></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($result as $key => $value) { ?>
						<tr>
							<td style="font-size: 8pt;border:thin solid black"><?php echo $key ?></td>
							<?php for($i=1;$i<=50;$i++) { ?>
								<td align="center" width="1.5%" <?php 
									if ($i <= 29) {
										echo "style='background: #fde9d9 !important;border:thin solid black'";
									} else if ($i <= 39) {
										echo "style='background: #ffff8f !important;border:thin solid black'";
									} else {
										echo "style='background: #eaf1dd !important;border:thin solid black'";
									}
								?>><?php if ($i == $skor[$key]) { ?>
										<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
									<?php } ?>
								</td>
							<?php } ?>
						</tr>
					<?php } ?>
				</tbody>
				<tfoot>
					<tr>
						<td style="border:none"></td>
						<?php for($i=1;$i<=50;$i++) { ?>
							<td align="center" width="1.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
						<?php } ?>
					</tr>
				</tfoot>
			</table>
			<?php
			// echo $personalresponsibility;
			?>
			<br/><br/>
			<b>Dimensions of Kepribadian</b>
		</div>
		<?php foreach($result as $key => $value) { ?>
			<div class="container-fluid printedarea">
				<div class="row">
					<div class="col-100" style="margin-top:20px">
						<center>
							<b><?php echo $key ?></b>
						</center>
						<br/>
						<table width="100%" style="border-collapse: collapse;border:none">
							<thead>
								<tr>
									<th width="25%" class="text-center" style="border:thin solid black"><b>Dimensions of Kepribadian</b></th>
									<th width="25%" class="text-center" style="background: #fde9d9 !important;border:thin solid black" colspan="29"><b>Kurang</b></th>
									<th width="25%" class="text-center" style="background: #ffff8f !important;border:thin solid black" colspan="10"><b>Cukup</b></th>
									<th width="25%" class="text-center" style="background: #eaf1dd !important;border:thin solid black" colspan="11"><b>Baik</b></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td style="font-size: 8pt;border:thin solid black"><?php echo $key ?></td>
									<?php for($i=1;$i<=50;$i++) { ?>
										<td align="center" width="1.5%" <?php 
											if ($i <= 29) {
												echo "style='background: #fde9d9 !important;border:thin solid black'";
											} else if ($i <= 39) {
												echo "style='background: #ffff8f !important;border:thin solid black'";
											} else {
												echo "style='background: #eaf1dd !important;border:thin solid black'";
											}
										?>><?php if ($i == $skor[$key]) { ?>
												<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
											<?php } ?>
										</td>
									<?php } ?>
								</tr>
							</tbody>
							<tfoot>
								<tr>
									<td style="border:none"></td>
									<?php for($i=1;$i<=50;$i++) { ?>
										<td align="center" width="1.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
									<?php } ?>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
				<div class="row" style="border: thin solid black;padding:2px 10px">
					<b>Deskrispi</b>
				</div>
				<div class="row" style="border: thin solid black;border-top:none;padding:2px 10px">
					<?php $desk = $Dictionary_model->get_dict_by_category_and_desc(7, $key, $result[$key]); ?>
					<?php echo $desk->description2;?>
				</div>
			</div>
		<?php } ?>
		
	</body>
</html>