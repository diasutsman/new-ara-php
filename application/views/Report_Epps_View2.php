<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test EPPS</title>
	<?php include "includes/include_js_css.php"; ?>
	<!-- <style type="text/css" media="print">
	  @page { size: landscape; }
	</style> -->
</head>
<body>
	<!-- <div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div> -->
	<div class="header-for-print">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - Edward Personal Preference Schedule (EPPS)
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

	<!-- <div class="header-space"></div> -->
	<div class="content">
		<table width="100%" style="margin-top: 220px">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-weight: 300; letter-spacing: 3px; font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
					EDWARD PERSONALITY PREFERENCE SCHEDULE
				</td>
			</tr>
		</table>

		<section id="defeat" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Achievement</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" class="nsp-fs-12">Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Achievement"])) ? $skor["Achievement"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Achievement"])) ? $dicts["Achievement"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Intepretasi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Achievement"])) ? $dicts["Achievement"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="collaborate" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Deference</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Deference"])) ? $skor["Deference"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Deference"])) ? $dicts["Deference"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Deference"])) ? $dicts["Deference"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="accomodate" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Order</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Order"])) ? $skor["Order"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Order"])) ? $dicts["Order"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Order"])) ? $dicts["Order"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="withdraw" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Exhibition</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Exhibition"])) ? $skor["Exhibition"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Exhibition"])) ? $dicts["Exhibition"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Exhibition"])) ? $dicts["Exhibition"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->
		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Autonomy</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Autonomy"])) ? $skor["Autonomy"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Autonomy"])) ? $dicts["Autonomy"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Autonomy"])) ? $dicts["Autonomy"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Affiliation</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Affiliation"])) ? $skor["Affiliation"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Affiliation"])) ? $dicts["Affiliation"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Affiliation"])) ? $dicts["Affiliation"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Intraception</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Intraception"])) ? $skor["Intraception"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Intraception"])) ? $dicts["Intraception"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Intraception"])) ? $dicts["Intraception"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Succorance</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Succorance"])) ? $skor["Succorance"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Succorance"])) ? $dicts["Succorance"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Succorance"])) ? $dicts["Succorance"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->
		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Dominance</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Dominance"])) ? $skor["Dominance"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Dominance"])) ? $dicts["Dominance"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Dominance"])) ? $dicts["Dominance"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Abasement</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Abasement"])) ? $skor["Abasement"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Abasement"])) ? $dicts["Abasement"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Abasement"])) ? $dicts["Abasement"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Nurturance</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Nurturance"])) ? $skor["Nurturance"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Nurturance"])) ? $dicts["Nurturance"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Nurturance"])) ? $dicts["Nurturance"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Change</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Change"])) ? $skor["Change"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Change"])) ? $dicts["Change"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Change"])) ? $dicts["Change"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->
		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Endurance</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Endurance"])) ? $skor["Endurance"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Endurance"])) ? $dicts["Endurance"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Endurance"])) ? $dicts["Endurance"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Heterosexuality</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Heterosexuality"])) ? $skor["Heterosexuality"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Heterosexuality"])) ? $dicts["Heterosexuality"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Heterosexuality"])) ? $dicts["Heterosexuality"]->description_text : "" ?>
				</p>
			</div>
		</section>

		<section id="compromise" style="margin-top: 20px;">
			<div class="row" style="">
				<div class="col-md-7 row tls-col-left " style="margin-left: 15px; margin-right: inherit">
					<div class="col-md-6">
						<p class="nsp-fs-16" style="font-weight: 300;">Kategori</p>
					</div>
					<div class="col-md-6" style="text-align: right; padding-right: 50px;">
						<p class="tls-title-left">Aggression</p>
					</div>
				</div>
				<div class="col-md-5 tls-col-right" style="padding-left: 50px;">
					<div>
						<div>
							<table width="100%">
								<tr class="tls-title-right">
									<td align="center" >Skor</td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="tls-skor-box"><?php echo (isset($skor["Aggression"])) ? $skor["Aggression"] : 0 ?></td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="tls-skor-text"><?php echo (isset($dicts["Aggression"])) ? $dicts["Aggression"]->keterangan : "" ?></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div style="margin-top: 10px; border-bottom: solid 2px #f7665e !important; border-right: solid 2px #f7665e !important;">
				<h4 style="color: #25619a; font-weight: 300;">Deskripsi</h4>
				<p class="nsp-paragraph-text-desc">
					<?php echo (isset($dicts["Aggression"])) ? $dicts["Aggression"]->description_text : "" ?>
				</p>
			</div>
		</section>
	</div>
	
</body>
</html>
<script type="text/javascript">
	// window.print();
</script>