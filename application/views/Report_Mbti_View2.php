<!DOCTYPE html>
<html>
<head>
	<title>Laporan Hasil Test - MBTI</title>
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
				Hasil Test - MBTI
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
	<!-- <div class="footer-for-print">
	</div> -->
	<!-- <div class="header-space"></div> -->
	<div class="content">
		<table class="table-personality-style page-break" width="100%">
			<tr>
				<td colspan="5" valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
					PERSONALITY STYLE
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" class="mbti-tab-peronality-style">PERSONALITY STYLE ANDA</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td style="background: #fcfcdb !important;">&nbsp;</td>
				<td colspan="2" class="mbti-tab-extrovert"><?php echo ($report['E'] >= $report['I']) ? "Extrovert" : "Introvert" ?></td>
				<td colspan="2" class="mbti-tab-introvert"><?php echo ($report['E'] >= $report['I']) ? "Introvert" : "Extrovert" ?></td>
			</tr>
			<tr>
				<td class="tab-1">
					Fokus Perhatian
				</td>
				<td class="tab-2"><?php echo ($report['E'] >= $report['I']) ? "E" : "I" ?></td>
				<td class="tab-3">
					<?php echo ($report['E'] >= $report['I']) ? "Cenderung memperoleh kekuatan
					dari luar dirinya (berinteraksi dengan
					orang lain, beraktivitas, dan
					kepuasan dari benda)." : "Cenderung memperoleh kekuatan
					Cenderung memperoleh kekuatan
					dari dalam diri (perenungan, berpikir
					dan berpandangan, introspeksi,
					merasakan dan mengolah emosi)." ?>
				</td>
				<td class="tab-4"><?php echo ($report['E'] >= $report['I']) ? "I" : "E" ?></td>
				<td class="tab-5">
					<?php echo ($report['E'] >= $report['I']) ? "Cenderung memperoleh kekuatan
					Cenderung memperoleh kekuatan
					dari dalam diri (perenungan, berpikir
					dan berpandangan, introspeksi,
					merasakan dan mengolah emosi)." : "Cenderung memperoleh kekuatan
					dari luar dirinya (berinteraksi dengan
					orang lain, beraktivitas, dan
					kepuasan dari benda)." ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td style="background: #fcfcdb !important">&nbsp;</td>
				<td colspan="2" class="mbti-tab-extrovert"><?php echo ($report['N'] >= $report['S']) ? "Intuition" : "Sensing" ?></td>
				<td colspan="2" class="mbti-tab-introvert"><?php echo ($report['N'] >= $report['S']) ? "Sensing" : "Intuition" ?></td>
			</tr>
			<tr>
				<td class="tab-1">
					Cara Memperoleh Informasi
				</td>
				<td class="tab-2"><?php echo ($report['N'] >= $report['S']) ? "N" : "S" ?></td>
				<td class="tab-3">
					<?php echo ($report['N'] >= $report['S']) ? "Cenderung mengandalkan informasi
					berdasarkan intuisi (indera ke-6),
					mementingkan apa yang dirasa dan
					melihat kemungkinan-kemungkinan
					yang muncul atau akan terjadi." : "Cenderung mengandalkan informasi
					berdasarkan pancaindera, bersifat
					aktual." ?>
				</td>
				<td class="tab-4"><?php echo ($report['N'] >= $report['S']) ? "S" : "N" ?></td>
				<td class="tab-5">
					<?php echo ($report['N'] >= $report['S']) ? "Cenderung mengandalkan informasi
					berdasarkan pancaindera, bersifat
					aktual." : "Cenderung mengandalkan informasi
					berdasarkan intuisi (indera ke-6),
					mementingkan apa yang dirasa dan
					melihat kemungkinan-kemungkinan
					yang muncul atau akan terjadi." ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td style="background: #fcfcdb !important">&nbsp;</td>
				<td colspan="2" class="mbti-tab-extrovert"><?php echo ($report['T'] >= $report['F']) ? "Thinking" : "Feeling" ?></td>
				<td colspan="2" class="mbti-tab-introvert"><?php echo ($report['T'] >= $report['F']) ? "Feeling" : "Thinking" ?></td>
			</tr>
			<tr>
				<td class="tab-1">
					Cara Membuat Keputusan
				</td>
				<td class="tab-2"><?php echo ($report['T'] >= $report['F']) ? "T" : "F" ?></td>
				<td class="tab-3">
					<?php echo ($report['T'] >= $report['F']) ? "Cenderung mengorganisir dan
					menstrukturkan informasi yang
					diperoleh sehingga dapat menyusun
					keputusan yang logis, faktual, dan
					obyektif." : "Cenderung mengorganisir dan
					menstrukturkan informasi yang
					diperoleh dan menghasilkan
					keputusan berdasarkan nilai pribadi
					dan kemanusiaan." ?>
				</td>
				<td class="tab-4"><?php echo ($report['T'] >= $report['F']) ? "F" : "T" ?></td>
				<td class="tab-5">
					<?php echo ($report['T'] >= $report['F']) ? "Cenderung mengorganisir dan
					menstrukturkan informasi yang
					diperoleh dan menghasilkan
					keputusan berdasarkan nilai pribadi
					dan kemanusiaan." : "Cenderung mengorganisir dan
					menstrukturkan informasi yang
					diperoleh sehingga dapat menyusun
					keputusan yang logis, faktual, dan
					obyektif." ?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td style="background: #fcfcdb !important">&nbsp;</td>
				<td colspan="2" class="mbti-tab-extrovert"><?php echo ($report['P'] >= $report['J']) ? "Perceiving" : "Judging" ?></td>
				<td colspan="2" class="mbti-tab-introvert"><?php echo ($report['P'] >= $report['J']) ? "Judging" : "Perceiving" ?></td>
			</tr>
			<tr>
				<td class="tab-1">
					Orientasi Terhadap Dunia Luar
				</td>
				<td class="tab-2"><?php echo ($report['P'] >= $report['J']) ? "P" : "J" ?></td>
				<td class="tab-3">
					<?php echo ($report['P'] >= $report['J']) ? "Cenderung memiliki kehidupan yang
					fleksibel dan spontan." : "Cenderung memiliki kehidupan yang
					teratur dan terstruktur." ?>
				</td>
				<td class="tab-4"><?php echo ($report['P'] >= $report['J']) ? "J" : "P" ?></td>
				<td class="tab-5">
					<?php echo ($report['P'] >= $report['J']) ? "Cenderung memiliki kehidupan yang
					teratur dan terstruktur." : "Cenderung memiliki kehidupan yang
					fleksibel dan spontan."?>
				</td>
			</tr>
		</table>
		<!-- <div class="header-space"></div> -->
		<table class="margin-top-200" width="100%" style="height: 10px !important;">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important">
					DESKRIPSI TENTANG ANDA
				</td>
			</tr>
		</table>
		<div class="mbti-uraian-panjang" style="padding:0px 60px">
			<?php echo $mbti->uraianPanjang ?>
		</div>
		
		<!-- <div class="header-space"></div> -->
		<section id="ciri-umum" style="margin-top: 40px">
			<div class="text-center">
				<div class="mbti-title-box">
					<p class="mbti-title">Ciri-ciri umum</p>
				</div>
				<div style="margin-top: 20px;">
					<p ><?php echo $mbti->ciriUmum ?></p>
				</div>
			</div>
		</section>
		<div class="header-space" style="height: 30px"></div>
		<section id="preferensi" style="margin-top: 40px">
			<div class="text-center margin-top-200">
				<div class="mbti-title-box" style="width: 600px;">
					<p class="mbti-title">Preferensi (kecenderungan) meliputi:</p>
				</div>
				<div style="margin-top: 30px; padding: 0 5%;">
					<p>
					<?php echo $mbti->preferensi ?>
					</p>
				</div>
			</div>
		</section>
		
		<section style="margin-top: 50px" class="page-break">
			<div class="text-center margin-top-200">
				<div class="mbti-title-box" style="width: 600px;">
					<p class="mbti-title">Merindukan suatu lingkungan yang mencakup:</p>
				</div>
				<div style="margin-top: 50px; padding: 0 5%;">
					<p>
					<?php echo $mbti->lingkungan ?>
					</p>
				</div>
			</div>
		</section>
		<!-- <div class="header-space" style="height: 240px"></div> -->
		<section id="lebih-seimbang" style="margin-top: 0px">
			<div class="text-center">
				<div class="mbti-title-box" style="width: 400px;">
					<p class="mbti-title">Lebih seimbang bila:</p>
				</div>
				<div style="margin-top: 30px; padding: 0 10%;">
					<p>
					<?php echo $mbti->seimbangBila ?>
					</p>
				</div>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->
		<section id="bidang-karir" style="margin-top: 60px" class="page-break">
			<div class="text-center">
				<div class="mbti-title-box" style="width: 800px;">
					<p class="mbti-title">Bidang karir yang cocok untuk Personal Style Anda:</p>
				</div>
				<div style="margin-top: 30px; padding: 0 10%;">
					<p >
						<?php echo $mbti->karir ?>
					</p>
				</div>
			</div>
		</section>
		<!-- <div class="header-space" style="height: 150px"></div> -->
		<section id="kontribusi-tim" style="margin-top: 100px">
			<div class="text-center">
				<div class="mbti-title-box" style="width: 300px;">
					<p class="mbti-title">Kontribusi Tim</p>
				</div>
				<div style="margin-top: 20px; padding: 0 8%;">
					<p>
					<?php echo $mbti->kontribusi ?>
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