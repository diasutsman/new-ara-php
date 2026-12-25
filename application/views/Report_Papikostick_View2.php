<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test PAPI KOSTICK</title>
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
				Hasil Test - PAPI KOSTICK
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

	
	<div class="content">
		<table width="100%" style="margin-top: 280px">
			<tr>
				<td colspan="2" valign="middle" align="center" style="font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important; font-weight: 300; letter-spacing: 3px;">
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
					ARAH KERJA
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>

		<section class="page-break">
			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Peranan Sebagai Pekerja Keras</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">G</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['G']) ? $report['G'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['G']) ? $report['G'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Santai, kerja adalah sesuatu yang menyenangkan-bukan beban yang membutuhkan usaha besar. Mungkin termotivasi untuk mencari cara atau sistem yang dpt mempermudah dirinya dlm menyelesaikan pekerjaan.";
								else if ($val >= 3 && $val <= 4)
									echo "Bekerja keras sesuai tuntutan, menyalurkan usahanya untuk hal-hal	yang bermanfaat / menguntungkan.";
								else if ($val >= 5 && $val <= 7)
									echo "Bekerja keras, tetapi  jelas tujuan yang ingin dicapainya.";
								else 
									echo "Ingin tampil sebagai pekerja keras, sangat suka bila orang lain memandangnya sebagai pekerja keras. Cenderung menciptakan pekerjaan.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>


			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Hasrat Untuk Berprestasi</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">A</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['A']) ? $report['A'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['A']) ? $report['A'] : 0;
								if ($val >= 0 && $val <= 4)
									echo "Tidak kompetitif, mapan, puas. Tidak terdorong untuk menghasilkan prestasi,	tidak berusaha untuk mencapai sukses, membutuhkan dorongan dari luar diri,	tidak berinisiatif, tidak memanfaatkan kemampuan diri secara optimal, ragu	akan tujuan diri, misalnya sebagai akibat promosi / perubahan struktur jabatan.";
								else if ($val >= 5 && $val <= 7)
									echo "Tahu akan tujuan yang ingin dicapainya dan dapat merumuskannya,	realistis akan kemampuan diri, dan berusaha untuk mencapai target.";
								else
									echo "Sangat berambisi untuk berprestasi dan menjadi yang terbaik, menyukai tantangan,	cenderung mengejar kesempurnaan, menetapkan target yang tinggi, 'self-starter',	merumuskan kerja dg baik. Tidak realistis akan kemampuannya, sulit dipuaskan	,mudah kecewa, harapan yang tinggi mungkin mengganggu orang lain.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Menyelesaikan Tugas Secara Pribadi</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">N</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['N']) ? $report['N'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['N']) ? $report['N'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Tidak terlalu merasa perlu untuk menuntaskan sendiri tugas-tugasnya, senang menangani beberapa pekerjaan sekaligus, mudah mendelegasikan tugas.	Komitmen rendah, cenderung meninggalkan tugas  sebelum tuntas, konsentrasi mudah buyar, mungkin suka berpindah pekerjaan.";
								else if ($val >= 3 && $val <= 5)
									echo "Cukup memiliki komitmen untuk menuntaskan tugas, akan tetapi	jika memungkinkan akan mendelegasikan sebagian dari pekerjaan-nya kepada orang lain.";
								else if ($val >= 6 && $val <= 7)
									echo "Komitmen tinggi, lebih suka menangani pekerjaan satu demi satu,	akan tetapi masih dapat mengubah prioritas jika terpaksa.";
								else
									echo "Memiliki komitmen yang sangat tinggi thd tugas, sangat ingin menyelesaikan tugas, tekun dan tuntas dlm menangani pekerjaan satu demi satu hingga tuntas. Perhatian terpaku pada satu tugas, sulit untuk menangani beberapa.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>			

		<!-- <div class="header-space"></div> -->

		<table width="100%" style="margin-top: 0px">
			<tr>
				<td class="papikostick-tab-table-title">
					KEPEMIMPINAN
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>

		<section>
			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Mengendalikan Orang Lain</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">P</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['P']) ? $report['P'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['P']) ? $report['P'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Permisif, akan memberikan kesempatan pada orang lain untuk memimpin. Tidak mau mengontrol orang lain dan tidak mau	mempertanggung jawabkan hasil kerja bawahannya.";
								else if ($val >= 2 && $val <= 3)
									echo "Enggan mengontrol orang lain & tidak mau mempertanggung jawabkan	hasil kerja bawahannya, lebih memberi kebebasan kpada bawahan untuk	memilih cara sendiri dlm penyelesaian tugas dan meminta bawahan 	untuk mempertanggungjawabkan hasilnya masing-masing.";
								else if ($val == 4)
									echo "Cenderung enggan melakukan fungsi pengarahan, pengendalian	dan pengawasan, kurang aktif memanfaatkan kapasitas bawahan	secara optimal, cenderung bekerja sendiri dalam mencapai	tujuan kelompok.";
								else if ($val == 5)
									echo "Bertanggung jawab, akan melakukan fungsi pengarahan, pengendalian	dan pengawasan, tapi tidak mendominasi.";
								else if ($val >= 6 && $val <= 7)
									echo "Dominan dan bertanggung jawab, akan melakukan fungsi pengarahan,	pengendalian dan pengawasan.";
								else
									echo "Sangat dominan, sangat mempengaruhi & mengawasi orang lain, bertanggung	jawab atas tindakan & hasil kerja bawahan. Posesif, tidak ingin berada di 	bawah pimpinan orang lain, cemas bila tidak berada di posisi pemimpin, 	mungkin sulit untuk bekerja sama dgn rekan yang sejajar kedudukannya.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Peranan Sebagai Pemimpin</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">L</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['L']) ? $report['L'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['L']) ? $report['L'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Puas dengan peran sebagai bawahan, memberikan kesempatan 	pada orang lain untuk memimpin, tidak dominan. Tidak percaya diri;	sama sekali tidak berminat untuk berperan sebagai pemimpin, 	bersikap pasif dalam kelompok.";
								else if ($val >= 2 && $val <= 3)
									echo "Tidak percaya diri dan tidak ingin memimpin atau mengawasi orang lain.";
								else if ($val == 4)
									echo "Kurang percaya diri dan kurang berminat untuk menjadi pemimpin.";
								else if ($val == 5)
									echo "Cukup percaya diri, tidak secara aktif mencari posisi kepemimpinan akan tetapi juga tidak akan menghindarinya.";
								else if ($val >= 6 && $val <= 7)
									echo "Percaya diri dan ingin berperan sebagai pemimpin.";
								else
									echo "Sangat percaya diri untuk berperan sebagai atasan & sangat mengharapkan	posisi tersebut. Lebih mementingkan citra & status kepemimpinannya	dari pada efektifitas kelompok, mungkin akan tampil angkuh atau	terlalu percaya diri.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Mudah Membuat Keputusan</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">I</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['I']) ? $report['I'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['I']) ? $report['I'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Sangat berhati - hati, memikirkan langkah- langkahnya secara	 bersungguh - sungguh. Lamban dlm mengambil keputusan, terlalu lama merenung, cenderung menghindar mengambil keputusan.";
								else if ($val >= 2 && $val <= 3)
									echo "Enggan mengambil keputusan.";
								else if ($val == 4 && $val <= 5)
									echo "Berhati - hati dlm pengambilan keputusan.";
								else if ($val >= 6 && $val <= 7)
									echo "Cukup percaya diri dlm pengambilan keputusan, mau mengambil	resiko, dpt memutuskan dgn cepat, mengikuti alur logika.";
								else
									echo "Sangat yakin dl mengambil keputusan, cepat tanggap thd situasi, berani	mengambil resiko, mau memanfaatkan kesempatan. Impulsif, dpt membuat keputusan yang tidak praktis, cenderung lebih mementingkan kecepatan daripada akurasi, tidak sabar, cenderung meloncat pada keputusan.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->

		<table width="100%" style="margin-top: 30px">
			<tr>
				<td class="papikostick-tab-table-title">
					AKTIFITAS
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>

		<section>
			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Tempo Kerja</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">T</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['T']) ? $report['T'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['T']) ? $report['T'] : 0;
								if ($val >= 0 && $val <= 3)
									echo "Santai. Kurang peduli akan waktu, kurang memiliki rasa urgensi, membuang-buang waktu, bukan pekerja yang tepat waktu.";
								else if ($val >= 4 && $val <= 6)
									echo "Cukup aktif dalam segi mental, dapat menyesuaikan tempo kerjanya dengan tuntutan pekerjaan / lingkungan.";
								else
									echo "Cekatan, selalu siaga, bekerja cepat, ingin segera menyelesaikan tugas.	Negatifnya : Tegang, cemas, impulsif, mungkin ceroboh,	banyak gerakan yang tidak perlu.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row page-break" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Stamina</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">V</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['V']) ? $report['V'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['V']) ? $report['V'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Cocok untuk pekerjaan di belakang meja. Cenderung lamban,	tidak tanggap, mudah lelah, daya tahan lemah.";
								else if ($val >= 3 && $val <= 6)
									echo "Dapat bekerja di belakang meja dan senang jika sesekali harus	terjun ke lapangan atau melaksanakan tugas-tugas yang bersifat mobile.";
								else
									echo "Menyukai aktifitas fisik ( a.l. : olah raga), enerjik, memiliki stamina	untuk menangani tugas-tugas berat, tidak mudah lelah. Tidak betah	duduk lama, kurang dapat konsentrasi  'di belakang meja'.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<table width="100%" style="margin-top: 50px">
				<tr>
					<td class="papikostick-tab-table-title">
						PERGAULAN
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Memperoleh Perhatian</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">X</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['X']) ? $report['X'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['X']) ? $report['X'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Sederhana, rendah hati, tulus, tidak sombong dan tidak suka menampilkan diri. Terlalu sederhana, cenderung merendahkan kapasitas diri, tidak percaya diri, cenderung menarik diri dan pemalu.";
								else if ($val >= 2 && $val <= 3)
									echo "Sederhana, cenderung diam, cenderung pemalu, tidak suka menonjolkan diri.";
								else if ($val >= 4 && $val <= 5)
									echo "Mengharapkan pengakuan lingkungan dan tidak mau diabaikan	tetapi tidak mencari-cari perhatian.";
								else
									echo "Bangga akan diri dan gayanya sendiri, senang menjadi pusat perha-	tian, mengharapkan penghargaan dari lingkungan. Mencari-cari perhatian dan suka menyombongkan diri.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>

		<!-- <div class="header-space"></div> -->
		

		<section id="pergaulan" class="page-break">
			
			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Kebutuhan Betah Terhadap Kelompok</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">B</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['B']) ? $report['B'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['B']) ? $report['B'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Mandiri ( dari segi emosi ) , tidak mudah dipengaruhi oleh tekanan kelompok. Penyendiri, kurang peka akan sikap & kebutuhan kelompok, mungkin sulit menyesuaikan diri.";
								else if ($val >= 3 && $val <= 5)
									echo "Selektif dlm bergabung dg kelompok, hanya mau berhubungan dg	kelompok di lingkungan kerja apabila bernilai & sesuai minat, tidak	terlalu mudah dipengaruhi.";
								else
									echo "Suka bergabung dlm kelompok, sadar akan sikap & kebutuhan kelompok, suka bekerja sama, ingin menjadi bagian dari kelompok, ingin disukai & diakui oleh lingkungan; sangat tergantung pada kelompok lebih memperhatikan kebutuhan kelompok daripada pekerjaan.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Kebutuhan Untuk Menyayangi</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">O</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['O']) ? $report['O'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['O']) ? $report['O'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Menjaga jarak, lebih memperhatikan hal - hal kedinasan, tidak mudah dipengaruhi oleh individu tertentu, objektif & analitis. Tampil dingin, tidak acuh, tidak ramah, suka berahasia, mungkin tidak sadar akan	perasaan orang lain, & mungkin sulit menyesuaikan diri.";
								else if ($val >= 3 && $val <= 5)
									echo "Tidak mencari atau menghindari hubungan antar pribadi di lingkungan kerja, masih mampu menjaga jarak.";
								else
									echo "Peka akan kebutuhan orang lain, sangat memikirkan hal - hal yang dibutuhkan	orang lain, suka menjalin hub persahabatan yang hangat & tulus. Sangat 	perasa, mudah tersinggung, cenderung subjektif, dpt terlibat terlalu dlm/intim	dg individu tertentu dlm pekerjaan, sangat tergantung pada individu tertentu.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Pergaulan Luas</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">S</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['S']) ? $report['S'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['S']) ? $report['S'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Dpt. bekerja sendiri, tidak membutuhkan kehadiran orang lain. Menarik	diri, kaku dlm bergaul, canggung dlm situasi sosial, lebih memperhatikan	hal - hal lain daripada manusia.";
								else if ($val >= 3 && $val <= 4)
									echo "Kurang percaya diri & kurang aktif dlm menjalin hubungan sosial.";
								else
									echo "Percaya diri & sangat senang bergaul, menyukai interaksi sosial, bisa 	menciptakan suasana yang menyenangkan, mempunyai inisiatif & mampu menjalin	hubungan & komunikasi, memperhatikan orang lain. Mungkin membuang-	buang waktu untuk aktifitas sosial, kurang peduli akan penyelesaian tugas.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
			
		</section>

		<!-- <div class="header-space"></div> -->
		<section>
			

			<table width="100%" style="margin-top: 50px">
				<tr>
					<td class="papikostick-tab-table-title">
						GAYA KERJA
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Hasrat Untuk Berubah</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">Z</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['Z']) ? $report['Z'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['Z']) ? $report['Z'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Mudah beradaptasi dg pekerjaan rutin tanpa merasa bosan, tidak membutuhkan variasi, menyukai lingkungan stabil dan tidak berubah.	Konservatif, menolak perubahan, sulit menerima hal-hal baru, tidak	dapat beradaptasi dengan situasi yang  berbeda-beda.";
								else if ($val >= 2 && $val <= 3)
									echo "Enggan berubah, tidak siap untuk beradaptasi, hanya mau menerima	perubahan jika alasannya jelas dan meyakinkan.";
								else if ($val >= 4 && $val <= 5)
									echo "Mudah beradaptasi, cukup menyukai perubahan.";
								else if ($val >= 6 && $val <= 7)
									echo "Antusias terhadap perubahan dan akan mencari hal-hal baru, tetapi	masih selektif ( menilai kemanfaatannya ).";
								else
									echo "Sangat menyukai perubahan, gagasan baru/variasi, aktif mencari 	perubahan, antusias dg hal-hal baru, fleksibel dlm berpikir, mudah 	beradaptasi pada situasi yang berbeda-beda. Gelisah, frustasi, mudah bosan, sangat	membutuhkan variasi, tidak menyukai tugas/situasi yang rutin-monoton.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Suka Pekerjaan Yang Teratur</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">C</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['C']) ? $report['C'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['C']) ? $report['C'] : 0;
								if ($val >= 0 && $val <= 2)
									echo "Lebih mementingkan fleksibilitas daripada struktur, pendekatan kerja lebih ditentukan oleh situasi daripada oleh perencanaan	sebelumnya, mudah beradaptasi.";
								else if ($val >= 3 && $val <= 4)
									echo "Fleksibel tapi masih cukup memperhatikan keteraturan atau sistematika kerja.";
								else if ($val >= 5 && $val <= 6)
									echo "Memperhatikan keteraturan dan sistematika kerja, tapi cukup fleksibel.";
								else
									echo "Sistematis, bermetoda, berstruktur, rapi dan teratur, dapat menata tugas dengan baik.  Cenderung kaku, tidak fleksibel.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Suka Pekerjaan Yang Terperinci</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">D</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['D']) ? $report['D'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['D']) ? $report['D'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Melihat pekerjaan scr makro, membedakan hal penting dari yang kurang penting,	mendelegasikan detil pada orang lain, generalis. Menghindari detail, konsekuensinya	mungkin bertindak tanpa data yang cukup/akurat, bertindak ceroboh pada	hal  yang butuh kecermatan. Dpt mengabaikan proses yang vital dlm evaluasi data.";
								else if ($val >= 2 && $val <= 3)
									echo "Cukup peduli akan akurasi dan kelengkapan data.";
								else if ($val >= 4 && $val <= 6)
									echo "Tertarik untuk menangani sendiri detail.";
								else
									echo "Sangat menyukai detail, sangat peduli akan akurasi dan kelengkapan data,	 Cenderung terlalu terlibat dengan detail sehingga melupakan tujuan utama.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>

		
		<!-- <div class="header-space"></div> -->
		<section id="gaya-kerja">
			

			
			<div class="row page-break" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Tipe Teoritis</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">R</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['R']) ? $report['R'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['R']) ? $report['R'] : 0;
								if ($val >= 0 && $val <= 3)
									echo "Tipe pelaksana, praktis - pragmatis, mengandalkan pengalaman 	masa lalu dan intuisi. Bekerja tanpa perencanaan, mengandalkan perasaan.";
								else if ($val >= 4 && $val <= 5)
									echo "Pertimbangan mencakup aspek teoritis ( konsep atau pemikiran baru )	 dan aspek praktis ( pengalaman ) secara berimbang.";
								else if ($val >= 6 && $val <= 7)
									echo "Suka memikirkan suatu problem secara mendalam, merujuk pada  	teori dan konsep.";
								else
									echo "Tipe pemikir, sangat berminat pada gagasan, konsep, teori, mencari alternatif baru, menyukai perencanaan. Mungkin sulit dimengerti oleh orang lain, terlalu teoritis dan tidak praktis, mengawang-awang dan berbelit-belit.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<table width="100%" style="margin-top: 50px">
				<tr>
					<td class="papikostick-tab-table-title">
						SIFAT
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Pengendalian Emosi</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">E</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['E']) ? $report['E'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['E']) ? $report['E'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Sangat terbuka, terus terang, mudah terbaca (dari air muka, tindakan,	perkataan, sikap). Tidak dapat mengendalikan emosi, cepat 	bereaksi, kurang mengindahkan/tidak mempunyai 'nilai' yang 	mengharuskannya menahan emosi.";
								else if ($val >= 2 && $val <= 3)
									echo "Terbuka, mudah mengungkap pendapat atau perasaannya	mengenai suatu hal kepada orang lain.";
								else if ($val >= 4 && $val <= 6)
									echo "Mampu mengungkap atau menyimpan perasaan, dapat mengendalikan emosi.";
								else
									echo "Mampu menyimpan pendapat atau perasaannya, tenang, dapat 	mengendalikan emosi, menjaga jarak. Tampil pasif dan tidak acuh, mungkin sulit mengungkapkan emosi/perasaan/pandangan.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Agresif</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">K</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['K']) ? $report['K'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['K']) ? $report['K'] : 0;
								if ($val >= 0 && $val <= 1)
									echo "Sabar, tidak menyukai konflik. Mengelak atau menghindar dari konflik,	pasif, menekan atau menyembunyikan perasaan sesungguhnya, menghindari konfrontasi, lari dari konflik, tidak mau mengakui adanya konflik.";
								else if ($val >= 2 && $val <= 3)
									echo "Lebih suka menghindari konflik, akan mencari rasionalisasi untuk dpt menerima situasi dan melihat permasalahan dari sudut pandang orang lain.";
								else if ($val >= 4 && $val <= 5)
									echo "Tidak mencari atau menghindari konflik, mau mendengarkan pandangan orang lain tetapi dapat menjadi keras kepala saat mempertahankan pandangannya.";
								else if ($val >= 6 && $val <= 7)
									echo "Akan menghadapi konflik, mengungkapkan serta memaksakan pandangan dengan cara positif.";
								else
									echo "Terbuka, jujur, terus terang, asertif, agresif, reaktif, mudah tersinggung, mudah meledak, curiga, berprasangka, suka berkelahi atau  berkonfrontasi, berpikir negatif.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>

		
		<!-- <div class="header-space"></div> -->
		<section id="sifat" >

			

			<table width="100%" style="margin-top: 50px">
				<tr>
					<td class="papikostick-tab-table-title">
						KETAATAN
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Dukungan Untuk Atasan</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">F</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['F']) ? $report['F'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['F']) ? $report['F'] : 0;
								if ($val >= 0 && $val <= 3)
									echo "Otonom, dapat bekerja sendiri tanpa campur tangan orang lain,	motivasi timbul krn pekerjaan itu sendiri - bukan krn pujian dr otoritas.	Mempertanyakan otoritas, cenderung tidak puas thdp atasan, 	loyalitas lebih didasari kepentingan pribadi.";
								else if ($val >= 4 && $val <= 6)
									echo "Loyal pada Perusahaan.";
								else if ($val == 7)
									echo "Loyal pada pribadi atasan.";
								else
									echo "Loyal, berusaha dekat dg pribadi atasan, ingin menyenangkan	atasan, sadar akan harapan atasan akan dirinya.  Terlalu memperhatikan	 cara menyenangkan atasan, tidak berani berpendirian lain, tidak mandiri.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="row" style="width: 100%; margin: 15px auto 0;">
				<table width="100%">
					<tr>
						<td class="col-md-5 papikostick-col-left" style="padding-right: 50px;">
							<table width="100%">
								<tr >
									<td colspan="3" class="papikostick-title-left" style="padding:5px">Kebutuhan Taat Pada Aturan Dan Pengarahan</td>
								</tr>
								<tr>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="center" class="papikostick-skor-box">W</td>
									<td style="width: 10%;">&nbsp;</td>
									<td align="center" class="papikostick-skor-box-outline"><?php echo isset($report['W']) ? $report['W'] : 0 ?></td>
								</tr>
							</table>
						</td>
						<td class="col-md-7 papikostick-col-right" valign="top">
							<p class="papikostick-title-right">
								<?php 
								$val = isset($report['W']) ? $report['W'] : 0;
								if ($val >= 0 && $val <= 3)
									echo "Hanya butuh gambaran ttg kerangka tugas scr garis besar, berpatokan pada tujuan, dpt bekerja dlm suasana yang kurang berstruktur, berinsiatif, mandiri. Tidak	patuh, cenderung mengabaikan/tidak paham pentingnya peraturan/prosedur,	suka membuat peraturan sendiri yang bisa bertentangan dg yang telah ada.";
								else if ($val >= 4 && $val <= 5)
									echo "Perlu pengarahan awal dan tolok ukur keberhasilan.";
								else if ($val >= 6 && $val <= 7)
									echo "Membutuhkan uraian rinci mengenai tugas, dan batasan tanggung jawab serta wewenang.";
								else
									echo "Patuh pada kebijaksanaan, peraturan dan struktur oranganisasi. Ingin segala sesuatunya diuraikan secara rinci, kurang memiliki	inisiatif, tidak fleksibel, terlalu tergantung pada oranganisasi, berharap 'disuapi'.";
								?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</section>
	</div>	
	
</body>
</html>
<script type="text/javascript">
	// window.print();
</script>