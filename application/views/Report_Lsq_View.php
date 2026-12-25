<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test LSQ</title>
	<?php include "includes/include_js_css.php"; ?>
	<!-- <style type="text/css" media="print">
	  @page { size: landscape; }
	</style> -->
</head>
<body>
	<div id="print-modal-controls" style="display: block;z-index: 99999">
		<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
	</div>
	<div class="header-for-print">
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 24px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
				Hasil Test - LSQ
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

	<div class="header-space"></div>
	<div class="content">
		<table width="100%" style="margin-top: 0px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					LAPORAN GAYA BELAJAR ANDA
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<div id="container" style="width: 400px">
						
					</div>
				</td>
			</tr>
		</table>
		<!-- <table width="80%" class="lsq-style-table" style="margin: 40px auto 0;">
			<tr>
				<td colspan="2" class="title-big-left"><?php echo $activist ?></td>
				<td colspan="2" class="title-big-right"><?php echo $reflector ?></td>
			</tr>
			<tr style="border-bottom: solid 1px #00abd6 !important;">
				<td colspan="2" align="right" class="title-small-left">Activist</td>
				<td colspan="2" align="left" class="title-small-right">Reflector</td>
			</tr>
			<tr>
				<td colspan="2" align="right" class="title-small-left">Theorist</td>
				<td colspan="2" align="left" class="title-small-right">Pragmatist</td>
			</tr>
			<tr>
				<td colspan="2" class="title-big-left"><?php echo $theorist ?></td>
				<td colspan="2" class="title-big-right"><?php echo $pragmatist ?></td>
			</tr>
		</table> -->
		<table width="100%" style="margin-top: 0px;border:thin solid white;border-collapse: collapse;" border="1">
			<thead>
				<tr>
					<th width="25%" class="text-center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">ACTIVIST</th>
					<th width="25%" class="text-center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">REFLECTOR</th>
					<th width="25%" class="text-center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">THEORIST</th>
					<th width="25%" class="text-center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">PRAGMATIST</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td align="center" style="padding:5px;background: <?php echo ($pragmatist == "Sangat Kuat" || $pragmatist == "Kuat") ? "rgb(197,224,179) " : "rgb(217,226,243)"; ?> !important"><b><?php echo $activist ?></b></td>
					<td align="center" style="padding:5px;background: <?php echo ($pragmatist == "Sangat Kuat" || $pragmatist == "Kuat") ? "rgb(197,224,179)" : "rgb(217,226,243)"; ?> !important"><b><?php echo $reflector ?></b></td>
					<td align="center" style="padding:5px;background: <?php echo ($pragmatist == "Sangat Kuat" || $pragmatist == "Kuat") ? "rgb(197,224,179)" : "rgb(217,226,243)"; ?> !important"><b><?php echo $theorist ?></b></td>
					<td align="center" style="padding:5px;background: <?php echo ($pragmatist == "Sangat Kuat" || $pragmatist == "Kuat") ? "rgb(197,224,179)" : "rgb(217,226,243)"; ?> !important"><b><?php echo $pragmatist ?></b></td>
				</tr>
			</tbody>
		</table>

		<!-- <section class="page-break" id="study-style" style="margin-top: 30px;">
			<div class="lsq-paragraph-study-style">
				<div class="lsq-border-left"></div>
					<div class="text-center">
						<p class="lsq-paragraph">
							Gaya belajar dapat dibedakan menjadi empat pilihan yaitu tipe Aktivist, Reflector, Theorist dan Pragmatist.<br/>
							Sebagian ahli menyatakan keempat gaya belajar ini dapat dikelompokan dalam dua kelompok besar yaitu: "doing" atau belajar
							dengan melakukan dan "thinking" atau belajar melalui proses pengolahan informasi secara mental.<br/><br/>

							Tipe kelompok “doing” merupakan kombinasi dari tipe Aktivist dan Pragmatist.<br/>
							Individu dengan pilihan belajar tipe “doing” dominan menggunakan bagian otak kanannya yang mengatur fungsi intuitif
							spontanitas, kualitatif.<br/><br/>

							Tipe kelompok “thinking” merupakan gabungan dari tipe Reflector dan Theorist.<br/>
							Mereka banyak menggunakan bagian otak kiri yang mengatur fakta, kemampuan analisa dan kemampuan kuantitatif.<br/><br/>

							Pada dasarnya, kita memiliki gaya belajar yang lebih kuat pada suatu tipe tertentu, namun gaya belajar juga dapat diubah.<br/>
							Mengubah gaya belajar seringkali diperlukan, agar kita dapat beradaptasi dengan lingkungan pekerjaan atau lingkungan
							kehidupan yang baru.
						</p>
					</div>
				<div class="lsq-border-right"></div>
			</div>
			<div style="width: 100%; margin: 0 auto; margin-top: 18px;">
				<h5 style="text-decoration: underline; color: #0d5973 !important;">Manfaat mengetahui Gaya Belajar:</h5>
				<ul style="padding: 0 40px;">
					<li style="font-size: 14px; font-weight: 300;">
						Bagi anda secara pribadi, memahami gaya belajar yang dominan dan pengaruhnya terhadap hasil pembelajaran dan adaptasi di
						pekerjaan. Anda dapat merubah gaya belajar anda sehingga anda dapat meningkatkan kemampuan dan adaptasi dengan lebih cepat.
					</li>
					<li style="font-size: 14px; font-weight: 300;">
						Bagi anda yang berfungsi sebaga atasan, anda mengetahui gaya belajar tim anda untuk memaksimalkan pembelajaran bersama dalam
						rangka mencapai tugas-tugas di organisasi.
					</li>
				</ul>
			</div>
		</section> -->

		<!-- <div class="header-space"></div> -->
		<br/><br/>
		<table width="100%" style="margin-top: 0px">
			<tr>
				<td valign="middle" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					GAYA BELAJAR Sdr. <?php echo $users->employee_name ?>
				</td>
			</tr>
			<tr>
				<td>
					<p class="lsq-paragraph">
						Berdasarkan hasil evaluasi gaya belajar, Sdr. <?php echo $users->employee_name ?> menunjukkan gaya belajar <?php
							$list = array(); 
							if (sizeof($sangat_kuat) > 0) {
								array_push($list, "<b>Sangat Kuat</b> pada ".implode(", ", $sangat_kuat));
							}
							if (sizeof($kuat) > 0) {
								array_push($list, "<b>Kuat</b> pada ".implode(", ", $kuat));
							}
							if (sizeof($sedang) > 0) {
								array_push($list, "<b>Sedang</b> pada ".implode(", ", $sedang));
							}
							if (sizeof($lemah) > 0) {
								array_push($list, "<b>Lemah</b> pada ".implode(", ", $lemah));
							}
							if (sizeof($sangat_lemah) > 0) {
								array_push($list, "<b>Sangat Lemah</b> pada ".implode(", ", $sangat_lemah));
							}

							echo implode(", ", $list);
						?>. Pada halaman berikutnya akan diuraikan cara belajar yang efektif dan kurang efektif, serta kekuatan dan kelemahan pada area yang Sangat Kuat dan Kuat.
					</p>
				</td>
			</tr>
			<tr>
				<td valign="middle" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					PENJELASAN UMUM
				</td>
			</tr>
			<tr>
				<td>
					<p class="lsq-paragraph">
						Dalam proses pembelajaran, terdapat banyak faktor yang mempengaruhi efektivitas belajar, namun dengan memperhatikan gaya belajar individu, proses pembelajaran dapat berlangsung lebih efektif. 
						Gaya belajar dapat dibedakan menjadi empat pilihan yaitu tipe Aktivist, Reflector, Theorist dan Pragmatist. Sebagian ahli menyatakan keempat gaya belajar ini dapat dikelompokan dalam dua kelompok besar yaitu: "doing" atau belajar dengan melakukan dan "thinking" atau belajar melalui proses pengolahan informasi secara mental.
						Tipe kelompok “doing” merupakan kombinasi dari tipe Aktivist dan Pragmatist.
						Individu dengan pilihan belajar tipe “doing” dominan menggunakan bagian otak kanannya yang mengatur fungsi intuitif spontanitas, kualitatif.
						Tipe kelompok “thinking” merupakan gabungan dari tipe Reflector dan Theorist.
						Mereka banyak menggunakan bagian otak kiri yang mengatur fakta, kemampuan analisa dan kemampuan kuantitatif.

						Pada dasarnya, kita memiliki gaya belajar yang lebih kuat pada suatu tipe tertentu, namun gaya belajar juga dapat diubah. Mengubah gaya belajar seringkali diperlukan, agar kita dapat beradaptasi dengan lingkungan pekerjaan atau lingkungan kehidupan yang baru.
					</p>
				</td>
			</tr>
		</table>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 100px">
			<tr>
				<td valign="middle" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					MANFAAT MENGETAHUI GAYA BELAJAR
				</td>
			</tr>
			<tr>
				<td>
					<p class="lsq-paragraph">
						<ul>
							<li>
								Bagi anda secara pribadi, memahami gaya belajar yang dominan dan pengaruhnya terhadap hasil pembelajaran dan adaptasi di pekerjaan. Anda dapat merubah gaya belajar anda sehingga anda dapat meningkatkan kemampuan dan adaptasi dengan lebih cepat.
							</li>
							<li>
								Bagi anda yang berfungsi sebaga atasan, anda mengetahui gaya belajar tim anda untuk memaksimalkan pembelajaran bersama dalam rangka mencapai tugas-tugas di organisasi.
							</li>
						</ul>
					</p>
				</td>
			</tr>
			<!-- <tr>
				<td class="lsq-tab-table-title">
					<?php echo $first ?>
				</td>
				<td>&nbsp;</td>
			</tr> -->
		</table>
		<br/><br/>
		<?php if (isset($first)) { ?>
		<table width="100%" style="margin-top: 0px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					KUAT ATAU SANGAT KUAT PADA PILIHAN GAYA BELAJAR
				</td>
			</tr>
		</table>
		<table width="100%" style="margin-top: 40px">
			<tr>
				<td colspan="2" align="center" style="padding:5px;background: darkgray !important;color: #ffffff !important; font-weight: bold">
					<?php echo $first ?>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Paling Efektif Bila:
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Kurang Efektif Bila:
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $firstTrait->belajarEfektif ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $firstTrait->belajarKurang ?>
					</p>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kekuatan
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kelemahan
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $firstTrait->kekuatan ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $firstTrait->kelemahan ?>
					</p>
				</td>
			</tr>
		</table>
		<?php } ?>

		<?php if (isset($second)) { ?>
		<div class="header-space"></div>
		<div class="header-space"></div>

		<table width="100%" style="margin-top: 0px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					KUAT ATAU SANGAT KUAT PADA PILIHAN GAYA BELAJAR
				</td>
			</tr>
		</table>

		<table width="100%" style="margin-top: 40px">
			<tr>
				<td colspan="2" align="center" style="padding:5px;background: darkgray !important;color: #ffffff !important; font-weight: bold">
					<?php echo $second ?>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Paling Efektif Bila:
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Kurang Efektif Bila:
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $secondTrait->belajarEfektif ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $secondTrait->belajarKurang ?>
					</p>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kekuatan
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kelemahan
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $secondTrait->kekuatan ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $secondTrait->kelemahan ?>
					</p>
				</td>
			</tr>
		</table>
		<?php } ?>

		<?php if (isset($third)) { ?>
		<div class="header-space"></div>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 220px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					KUAT ATAU SANGAT KUAT PADA PILIHAN GAYA BELAJAR
				</td>
			</tr>
		</table>

		<table width="100%" style="margin-top: 40px">
			<tr>
				<td colspan="2" align="center" style="padding:5px;background: darkgray !important;color: #ffffff !important; font-weight: bold">
					<?php echo $third ?>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Paling Efektif Bila:
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Kurang Efektif Bila:
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $thirdTrait->belajarEfektif ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $thirdTrait->belajarKurang ?>
					</p>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kekuatan
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kelemahan
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $thirdTrait->kekuatan ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $thirdTrait->kelemahan ?>
					</p>
				</td>
			</tr>
		</table>
		<?php } ?>

		<?php if (isset($fourth)) { ?>
		<div class="header-space"></div>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 220px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					KUAT ATAU SANGAT KUAT PADA PILIHAN GAYA BELAJAR
				</td>
			</tr>
		</table>

		<table width="100%" style="margin-top: 40px">
			<tr>
				<td colspan="2" align="center" style="padding:5px;background: darkgray !important;color: #ffffff !important; font-weight: bold">
					<?php echo $fourth ?>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Paling Efektif Bila:
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Belajar Kurang Efektif Bila:
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $fourthTrait->belajarEfektif ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $fourthTrait->belajarKurang ?>
					</p>
				</td>
			</tr>
			<tr>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kekuatan
				</td>
				<td width="50%" style="padding:8px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: bold">
					Kelemahan
				</td>
			</tr>
			<tr>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $fourthTrait->kekuatan ?>
					</p>
				</td>
				<td class="lsq-text" valign="top" style="background: #EEEEEE !important">
					<p class="lsq-paragraph">
						<?php echo $fourthTrait->kelemahan ?>
					</p>
				</td>
			</tr>
		</table>
		<?php } ?>

		<div class="header-space"></div>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 180px">
			<tr>
				<td valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
					SARAN PENGEMBANGAN
				</td>
			</tr>
			<tr>
				<td>
					<p class="lsq-paragraph">
						<br/>
						<b>ACTIVIST</b>
						Bagaimana Meningkatkan Gaya Belajar Activist<br/>
						Hambatan umum meliputi:
						<ul>
							<li>Takut akan kegagalan dan kesalahan</li>
							<li>Takut menjadi bahan ejekan</li>
							<li>Kecemasan dalam mencoba hal-hal baru atau asing</li>
							<li>Keinginan yang terlalu kuat untuk memikirkan hal-hal dengan baik sebelumnya</li>
							<li>Keraguan diri; kurang percaya diri</li>
							<li>Menjalani hidup dengan terlalu serius atau sungguh-sungguh</li>
						</ul>
						Tindakan yang ia rencanakan harus bisa dilakukan dan bersifat spesifik. Rencana tersebut
						merupakan sebuah komitmen untuk memberikan semangat kepada Ia untuk melakukan sesuatu yang biasanya tidak pernah Ia lakukan. Ia akan cenderung lebih mudah memulai suatu tindakan apabila tidak terlalu memikirkan sampai dalam. Beberapa contoh tindakan yang dapat dilakukan untuk memperkuat gaya Activist adalah sebagai berikut:
						<ul>
							<li>Setidaknya sekali dalam seminggu, lakukan hal yang tidak pernah Ia lakukan sebelumnya, seperti pergi ke kantor dengan rekan kerja; olahraga di hari libur; ganti susunan furnitur yang ada di kamar ia, dan sebagainya</li>
							<li>Berlatih memulai percakapan dengan orang asing. Pilih orang secara acak seperti di pertemuan besar, konferensi, atau acara lainnya kemudian paksa diri Ia untuk memulai dan mempertahankan percakapan dengan orang tersebut</li>
						</ul>
					</p>
				</td>
			</tr>
		</table>
		<table width="100%" style="margin-top: 0px">
			<tr>
				<td>
					<p class="lsq-paragraph">
						<br/><br/>
						<b>REFLECTOR</b>
						Bagaimana Meningkatkan Gaya Belajar Reflector<br/><br/>
						Hambatan umum meliputi:
						<ul>
							<li>Memiliki waktu yang singkat untuk merencanakan atau berpikir</li>
							<li>Memiliki preferensi untuk berpindah ke aktivitas lain secara cepat</li>
							<li>Tidak sabar untuk bertindak</li>
							<li>Keengganan untuk mendengarkan dengan baik</li>
							<li>Keengganan untuk menuliskan suatu hal</li>
						</ul>
						Tindakan yang Ia rencanakan harus bisa dilakukan dan bersifat spesifik. Rencana tersebut merupakan sebuah komitmen untuk memberikan semangat untuk melakukan sesuatu yang biasanya tidak pernah Ia lakukan. Ia akan cenderung lebih mudah memulai suatu tindakan apabila tidak terlalu memikirkan sampai dalam. Beberapa contoh tindakan yang dapat dilakukan untuk memperkuat gaya Reflector adalah sebagai berikut:
						<ul>
							<li>Latihan mengamati, terutama pada rapat dengan agenda yang tidak melibatkan dirinya secara langsung. Pelajari perilaku orang lain. Catat siapa yang bicara paling banyak, siapa yang menginterupsi siapa, apa yang menyebabkan ketidaksetujuan, dan sebagainya. Pelajari juga perilaku nonverbal seperti gerak tubuh condong kedepan atau kebelakang, menggunakan gestur untuk menekankan suatu topik, melihat jam tangan, dan sebagainya</li>
							<li>Latihan mengulas kembali rapat atau acara yang telah selesai. Lihat kembali agenda mana yang berjalan dengan baik, mana yang dapat ditingkatkan kembali. Catat pembelajaran yang didapatkan dari aktivitas ini</li>
						</ul>
					</p>
				</td>
			</tr>
		</table>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 180px">
			<tr>
				<td>
					<p class="lsq-paragraph">
						<br/><br/>
						<b>THEORIST</b>
						Bagaimana Meningkatkan Gaya Belajar Theorist<br/><br/>
						Hambatan umum meliputi:
						<ul>
							<li>Melihat sesuatu pada nilai nominalnya</li>
							<li>Memiliki preferensi terhadap intuisi dan subjektivitas</li>
							<li>Ketidaksukaan terhadap kehidupan yang terstruktur</li>
							<li>Memberikan prioritas tinggi pada bersenang-senang/spontanitas</li>
						</ul>
						Tindakan yang Ia rencanakan harus bisa dilakukan dan bersifat spesifik. Rencana tersebut merupakan sebuah komitmen untuk memberikan semangat dalam melakukan sesuatu yang biasanya tidak pernah Ia lakukan. Ia akan cenderung lebih mudah memulai suatu tindakan apabila tidak terlalu memikirkan sampai dalam. Beberapa contoh tindakan yang dapat dilakukan untuk memperkuat gaya Theorist adalah sebagai berikut:
						<ul>
							<li>Berlatih melihat kelemahan/inkonsistensi dari pandangan orang lain. Lihat laporan, catat inkonsistensi yang ada. Ambil dua koran yang berbeda pandangan, lakukan analisis terhadap perbedaan sudut pandang tersebut</li>
							<li>Ambil suatu situasi kompleks, lakukan analisis terkait mengapa hal tersebut bisa berkembang menjadi saat ini, apa yang dapat dilakukan secara berbeda.</li>
						</ul>
						<br/><br/>
						<b>PRAGMATIST</b>
						Bagaimana Meningkatkan Gaya Belajar Pragmatist<br/><br/>
						Hambatan umum meliputi:
						<ul>
							<li>Preferensi untuk solusi yang sempurna (bukan praktis) terhadap suatu masalah</li>
							<li>Melihat teknik yang bermanfaat sebagai sesuatu yang terlalu sederhana</li>
							<li>Membiarkan hal-hal terbuka daripada melakukan tindakan tertentu</li>
							<li>Mempercayai bahwa ide orang lain tidak akan bekerja dalam situasinya</li>
						</ul>
						Tindakan yang Ia rencanakan harus bisa dilakukan dan bersifat spesifik. Rencana tersebut merupakan sebuah komitmen untuk memberikan semangat kepadanya untuk melakukan sesuatu yang biasanya tidak pernah Ia lakukan. Ia akan cenderung lebih mudah memulai suatu tindakan apabila tidak terlalu memikirkan sampai dalam. Beberapa contoh tindakan yang dapat dilakukan untuk memperkuat gaya Pragmatist adalah sebagai berikut:
						<ul>
							<li>Dalam sebuah rapat atau diskusi apapun, fokus untuk menghasilkan rencana aksi.</li>
							<li>Buat sebuah aturan dalam diri untuk tidak pernah muncul dalam diskusi tanpa memiliki rencana aksi, baik untuk diri sendiri maupun untuk orang lain.</li>
							<li>Rencana aksi yang dibuat harus spesifik dan mencantumkan tenggat waktu.</li>
							<li>Pelajari teknik yang digunakan oleh orang lain dan gunakan teknik tersebut dalam situasi.</li>
							<li>Ketika Ia melihat sesuatu yang dilaksanakan secara bagus oleh mereka, tiru. Ajak orang lain untuk memberikan umpan balik terhadap teknik yang Ia gunakan.</li>
						</ul>
					</p>
				</td>
			</tr>
		</table>
	</div>
</body>
</html>
<script type="text/javascript">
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
			categories: ['Activist', 'Reflector', 'Pragmatist', 'Theorist'],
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
			data: [<?php echo $report['ACTIVIST'] ?>, <?php echo $report['REFLECTOR'] ?>, <?php echo $report['THEORIST'] ?>, <?php echo $report['PRAGMATIST'] ?>],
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
</script>