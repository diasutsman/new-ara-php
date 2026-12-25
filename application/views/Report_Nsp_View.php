<!DOCTYPE html>
<html>
<head>
	<title>Hasil Test NSP</title>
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
				Hasil Test - NSP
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
		<table width="100%" >
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-size: 20px;padding:5px;color: #0080bf !important">
					PROFIL GAYA NEGOSIASI
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<div id="container" style="width: 920px">
						
					</div>
				</td>
			</tr>
		</table>
		<br/>
		<div class="col-md-12">
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Tujuan dari Negotiating Style Profile adalah untuk membantu siapa pun yang bernegosiasi mendapatkan pemahaman yang lebih baik tentang bagaimana perilaku individu akan memengaruhi mitra negosiasinya dan hasil negosiasinya. Negosiasi dapat didefinisikan sebagai bentuk komunikasi khusus. Bernegosiasi dengan orang atau kelompok lain adalah komunikasi yang bertujuan untuk saling memuaskan kebutuhan. Setiap pihak dalam diskusi memiliki kepentingan yang ingin dia puaskan, dan pihak lain dibutuhkan dalam beberapa cara untuk membantu memuaskan kepentingan tersebut.
				NSP menawarkan kerangka kerja sederhana mengenai bagaimana seseorang melakukan negosiasi. Perilaku negosiasi dikategorikan ke dalam lima gaya yaitu Defeat, Collaborate, Accommodate, Withdraw dan Compromize.
				Umpan balik dapat digunakan dalam situasi pembelajaran apa pun di mana individu ingin memahami pendekatan mereka saat ini untuk bernegosiasi dan menegaskan atau memodifikasi pendekatan mereka jika tampaknya sesuai.
			</div>
			<div class="row contentheader-full blueheader" style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
				<b style="color: #ffffff !important">MANFAAT MENGETAHUI GAYA NEGOSIASI</b>
			</div>
			<div class="row" style="border: 2px solid rgb(0,154,192);padding:2px 10px">
				Ketika individu telah menyadari gaya negosiasi mereka sendiri, mereka dapat belajar bernegosiasi secara efektif dengan memperoleh keterampilan negosiasi yang baik, membangun kekuatan negosiasi, dan menawarkan diskusi menyeluruh tentang bagaimana berhasil dalam negosiasi. Interpretasi yang dihasilkan bukan merupakan suatu penilaian yang mutlak, melainkan kecenderungan individu dalam melakukan negosiasi. 
			</div>
		</div>

		<!-- <div style="position: relative;">
			<table style="width: 40%; transform: rotate(-90deg); position: absolute; top: 35%; left: 0px;">
				<tr>
					<td align="center" colspan="3" style="font-size: 18px;">Concern Of Relationship</td>
				</tr>
				<tr>
					<tr>
						<td align="center">Low</td>
						<td align="center">Mod</td>
						<td align="center">High</td>
					</tr>
				</tr>
			</table>

			<table width="50%" class="table-nsp-negotiating">
				<tr class="border-bold-blue-b">
					<td align="center" width="30px" class="bg-biru-gelap fs-18 border-bold-blue-r border-bold-blue-b" style="padding: 4px;">N3</td>
					<td width="250px" class="bg-biru fs-18" style="padding: 4px;"><?php echo $accomodate ?></td>
					<td width="100px" class="bg-biru">&nbsp;</td>
					<td width="15px" class="bg-biru border-bold-blue-r">&nbsp;</td>
					<td width="15px" class="bg-biru">&nbsp;</td>
					<td width="100px" class="bg-biru">&nbsp;</td>
					<td align="right" width="250px" class="bg-biru fs-18" style="padding: 4px;"><?php echo $collaborate ?></td>
					<td align="center" width="30px" class="bg-biru-gelap fs-18 border-bold-blue-l border-bold-blue-b" style="padding: 4px;">N2</td>
				</tr>
				<tr class="bg-biru-muda">
					<td align="center" colspan="4"  class="fs-24 border-bold-blue-r">Accomodate</td>
					<td align="center" colspan="4" class="fs-24" >Collaborate</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2">&nbsp;</td>
					<td colspan="2" class="border-bold-blue-r">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2">&nbsp;</td>
					<td width="100px" class="border-bold-blue">&nbsp;</td>
					<td align="center" colspan="2" class="bg-biru-gelap border-bold-blue-tb fs-18" style="padding: 4px;">N5</td>
					<td width="100px" class="border-bold-blue">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td align="center" colspan="2" class="fs-18" style="font-style: italic; font-weight: 300;">Build friendly relationship</td>
					<td align="center" colspan="4" class="fs-18 bg-biru border-bold-blue">High</td>
					<td align="center" colspan="2" class="fs-18" style="font-style: italic; font-weight: 300;">Creative problem solve so both parties win</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2" class="border-bold-blue-b">&nbsp;</td>
					<td align="center" colspan="4" class="fs-24 border-bold-blue-lr" >Compromise</td>
					<td colspan="2" class="border-bold-blue-b">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2">&nbsp;</td>
					<td colspan="4" class="border-bold-blue-lr">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td align="center" colspan="2" class="fs-18" style="font-style: italic; font-weight: 300;">Take whatever you can get</td>
					<td align="center" colspan="4" class="border-bold-blue-lr fs-18" style="font-style: italic; font-weight: 300; ">Split the difference</td>
					<td align="center" colspan="2" class="fs-18" style="font-style: italic; font-weight: 300;">Be a winner at any cost</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2">&nbsp;</td>
					<td colspan="4" class="border-bold-blue-lr border-bold-blue-b">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td colspan="2">&nbsp;</td>
					<td colspan="2" class="border-bold-blue-r" >&nbsp;</td>
					<td colspan="2">&nbsp;</td>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr class="bg-biru-muda">
					<td align="center" colspan="4"  class="fs-24 border-bold-blue-r">Withdraw</td>
					<td align="center" colspan="4" class="fs-24" >Defeat</td>
				</tr>
				<tr class="border-bold-blue-b">
					<td align="center" width="30px" class="bg-biru-gelap fs-18 border-bold-blue-r border-bold-blue-b" style="padding: 4px;">N4</td>
					<td width="250px" class="bg-biru fs-18" style="padding: 4px;"><?php echo $withdraw?></td>
					<td width="100px" class="bg-biru">&nbsp;</td>
					<td width="15px" class="bg-biru border-bold-blue-r">&nbsp;</td>
					<td width="15px" class="bg-biru">&nbsp;</td>
					<td width="100px" class="bg-biru">&nbsp;</td>
					<td align="right" width="250px" class="bg-biru fs-18" style="padding: 4px;"><?php echo $defeat?></td>
					<td align="center" width="30px" class="bg-biru-gelap fs-18 border-bold-blue-l border-bold-blue-b" style="padding: 4px;">N1</td>
				</tr>
			</table>

			<table width="40%;" style="margin: 0 auto;">
				<tr >
					<td align="left" style="width: 33.3%;">Low</td>
					<td align="center" style="width: 33.3%;">Mod</td>
					<td align="right" style="width: 33.3%;">High</td>
				</tr>
				<tr>
					<td align="center" colspan="3" style="font-size: 18px;">
						Concern For Substance
					</td>
				</tr>
			</table>
		</div> -->
		<div style="clear:both"></div>
		<div class="header-space"></div>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 20px">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-weight: 300; font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
					<b style="color: #ffffff !important">KECENDERUNGAN PROFIL NEGOSIASI</b>
				</td>
			</tr>
		</table>
		<?php $n = 0; ?>
		<?php if ($defeat == "High") { ?>
			<section id="defeat" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: #aaaaaa !important; border: 2px solid #aaaaaa;padding:2px 10px">
					<b><i style="color: #ffffff !important">DEFEAT</i></b>
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					Sdr. <?php echo $users->employee_name ?> cenderung bertekad untuk mengalahkan pihak lain apapun risikonya.  Sdr. <?php echo $users->employee_name ?> cenderung untuk tidak memikirkan kepentingan orang lain karena baginya kepentingan pihak lain tidak penting.  Sdr. <?php echo $users->employee_name ?> tidak tertarik untuk membangun atau mempertahankan hubungan jangka panjang yang efektif. Pola ini ditandai dengan persaingan/kompetisi menang-kalah, tekanan, intimidasi, hubungan permusuhan.  Sdr. <?php echo $users->employee_name ?> berusaha mendapatkan sebanyak mungkin untuk mendapatkan apa yang menjadi targetnya dan mungkin menggunakan tekanan, intimidasi, atau interaksi permusuhan untuk melakukan hal tersebut.
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
					<b style="color: #ffffff !important">Karakteristik</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					<ul>
					  <li>Tawar-menawar yang keras</li>
					  <li>Terlibat dalam kompetisi menang-kalah. (Aku menang kamu kalah)</li>
					  <li>Kepentingan kita yang bertentangan tidak dapat didamaikan</li>
					  <li>Kemenangan total adalah tujuan utama</li>
					  <li>Dalam kesuksesan negosiasi yang berhasil, setiap orang harus berjuang keras</li>
					  <li>Bersikeras pada pendapat/prinsip pribadi</li>
					  <li>Berusaha untuk menekan, mengancam. Menggertak, bersikap agresif, meremehkan, menyinggung, mengganggu, mengkhianati. tawar-menawar</li>
					  <li>Tidak percaya pada siapapun</li>
					  <li>Orang lain adalah lawan</li>
					  <li>Menjadi petarung yang tangguh</li>
					</ul>
				</div>
			</section>
		<?php $n++; } ?>
		<?php if ($n == 2) { ?>
			<div class="header-space"></div>
			<br/><br/><br/><br/><br/><br/>
		<?php } ?>

		<?php if ($collaborate == "High") { ?>
			<section id="collaborate" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: #aaaaaa !important; border: 2px solid #aaaaaa;padding:2px 10px">
					<b><i style="color: #ffffff !important">COLLABORATIVE</i></b>
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					Sdr. <?php echo $users->employee_name ?>  percaya bahwa kedua rangkaian perilaku itu penting. Tidak hanya hasil dari “kesepakatan” yang penting, tetapi membangun dan memelihara hubungan bisnis jangka panjang juga penting. Pola ini ditandai dengan mencari kepentingan bersama secara kreatif dengan perilaku pemecahan masalah dan mengakui bahwa kedua belah pihak harus mendapatkan apa yang mereka inginkan agar negosiasinya benar-benar berhasil. Perilaku kolaboratif dan solusi sinergis adalah hasilnya. Negosiator ini bekerja untuk membangun hubungan kolaboratif sehingga kedua belah pihak bisa menang.
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
					<b style="color: #ffffff !important">Karakteristik</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					<ul>
					  <li>Negosiasi adalah situasi pemecahan masalah yang kreatif.</li>
					  <li>Kita memiliki kepentingan yang sama. Kita perlu membentuk kemitraan.</li>
					  <li>Kedua belah pihak mendapatkan kebutuhannya dan masing-masing merasa terpuaskan.</li>
					  <li>Masing-masing pihak mengeksplorasi kepentingan bersama dan bekerja untuk keuntungan bersama.</li>
					  <li>Mendasarkan semuanya pada prinsip, bukan tekanan.</li>
					  <li>Mencoba untuk mencapai hasil berdasarkan kriteria objektif.</li>
					  <li>Mencoba untuk menciptakan solusi yang sinergis dan kreatif untuk semua masalah negosiasi.</li>
					  <li>Melakukan kolaborasi dengan pihak lain.</li>
					  <li>Kedua belah pihak menang.</li>
					  <li>Mencari solusi integratif.</li>
					</ul>
				</div>
			</section>
		<?php $n++; } ?>
		<?php if ($n == 2) { ?>
			<div class="header-space"></div>
			<br/><br/><br/><br/><br/><br/>
		<?php } ?>

		<?php if ($accomodate == "High") { ?>
			<section id="accomodate" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: #aaaaaa !important; border: 2px solid #aaaaaa;padding:2px 10px">
					<b><i style="color: #ffffff !important">ACCOMODATE</i></b>
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					Sdr. <?php echo $users->employee_name ?> mengeluarkan upaya minimal untuk mencapai kesepakatan terbaik. Fokusnya adalah untuk membangun relasi yang positif dengan orang lain. Dalam jangka panjang, relasinya tersebut akan membuahkan hasil. Pola ini dicirikan dengan upaya untuk mengutamakan keharmonisan, menghindari perbedaan substantif, tidak memberikan tekanan untuk mempertahankan hubungan, dan menempatkan hubungan interpersonal di atas hasil yang dicapai. Negosiator ini menghindari untuk menciptakan konfrontasi. Mengakomodasi kebutuhan untuk pihak lain menjadi gaya utama dari negosiator ini.
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
					<b style="color: #ffffff !important">Karakteristik</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					<ul>
					  <li>Hubungan yang baik akan menghasilkan kesepakatan yang baik</li>
					  <li>Menjaga keharmonisan, jaga perdamaian, ramah</li>
					  <li>Menghindari konfrontasi yang tidak menyenangkan</li>
					  <li>Menjadi orang yang menyenangkan dan membuat orang bahagia</li>
					  <li>Membuat konsesi untuk memajukan hubungan</li>
					  <li>Mempercayai orang lain tanpa reservasi</li>
					  <li>Mengungkapkan keuntungan Anda sehingga pihak lain tahu apa yang Anda kejar</li>
					  <li>Tidak memberi tekanan dan mempertahankan hubungan</li>
					</ul>
				</div>
			</section>
		<?php $n++; } ?>
		<?php if ($n == 2) { ?>
			<div class="header-space"></div>
			<br/><br/><br/><br/><br/><br/>
		<?php } ?>

		<?php if ($withdraw == "High") { ?>
			<section  id="withdraw" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: #aaaaaa !important; border: 2px solid #aaaaaa;padding:2px 10px">
					<b><i style="color: #ffffff !important">WITHDRAW</i></b>
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					Sdr. <?php echo $users->employee_name ?> kurang memiliki minat dalam membuat kesepakatan terbaik.  Sdr. <?php echo $users->employee_name ?> juga kurang memiliki minat dalam memelihara dan mengembangkan hubungan bisnis yang baik.  Sdr. <?php echo $users->employee_name ?> memiliki gaya perilaku yang menunjukkan kurangnya perhatian terhadap hasil negosiasi dan perasaan tidak berdaya dalam melakukan negosiasi.  Sdr. <?php echo $users->employee_name ?> juga mengakui bahwa orang lain dapat melakukan negosiasi yang lebih baik darinya, sehingga  Sdr. <?php echo $users->employee_name ?> terkesan pasrah dalam melakukan negosiasi. Tidak masalah baginya untuk mengalami kegagalan dalam negosiasi. Pola ini ditandai dengan perasaan tidak berdaya, ketidakpedulian terhadap hasil, pasrah, menyerah dan bersedia menerima keputusan dari pihak lain. Menarik diri dari pihak lain dan menghapus diri menjadi ciri khas dari perilaku Anda.
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
					<b style="color: #ffffff !important">Karakteristik</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					<ul>
					  <li>Cuek; mudah mengundurkan diri</li>
					  <li>Tetap low profile</li>
					  <li>Hindari situasi konfrontatif</li>
					  <li>Lakukan seminimal mungkin untuk menjaga penampilan</li>
					  <li>Hasil negosiasi bukan pengaruh dari saya</li>
					  <li>Secara realistis, Anda mengambil apapun yang bersedia diakui orang lain</li>
					  <li>Orang lain terlahir sebagai negosiator lebih baik</li>
					  <li>Melupakan, melepaskan, mengorbankan, menyerah</li>
					</ul>
				</div>
			</section>
		<?php $n++; } ?>
		<?php if ($n == 2) { ?>
			<div class="header-space"></div>
			<br/><br/><br/><br/><br/><br/>
		<?php } ?>

		<?php if ($n == 4) { ?>
			<div class="header-space"></div>
			<div class="header-space"></div>
		<?php } ?>
		<?php if ($compromise == "High") { ?>
			<section id="compromise" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: #aaaaaa !important; border: 2px solid #aaaaaa;padding:2px 10px">
					<b><i style="color: #ffffff !important">COMPROMISE</i></b>
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					Sdr. <?php echo $users->employee_name ?>  memiliki tingkat kepedulian pada tingkat sedang terhadap kedua dimensi perilaku. Ia percaya bahwa beberapa perhatian harus ditunjukkan untuk menjalin hubungan jangka panjang dengan pihak lain atau hasil negosiasi tidak akan memadai. Pola ini ditandai dengan adanya kompromi, memenuhi setengah dari kebutuhan pihak lain, mencari pertukaran, dan mengambil jalan tengah. Pengurangan konflik dinilai lebih baik daripada melakukan pemecahan masalah sinergis. Menemukan kesepakatan yang dapat diterima oleh kedua belah pihak adalah tujuan dari negosiator ini. Meskipun gaya ini dapat menghasilkan hasil yang masuk akal, namun tidak menghasilkan penyelesaian optimal yang dapat dicapai melalui perhatian yang tinggi terhadap kedua dimensi perilaku.
				</div>
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);border-top:none;padding:2px 10px">
					<b style="color: #ffffff !important">Karakteristik</b>
				</div>
				<div style="background: #eeeeee !important;padding:2px 10px">
					<ul>
					  <li>Mudah berkompromi.</li>
					  <li>Setuju untuk mengambil jalan tengah.</li>
					  <li>Mencari solusi yang tidak merugikan pihak manapun.</li>
					  <li>Menemukan solusi cepat dan mudah yang dapat kita sepakati bersama.</li>
					  <li>Memberikan sesuatu untuk mendapatkan sesuatu.</li>
					  <li>Mencari pertukaran.</li>
					  <li>Tidak ada yang kehilangan atau mendapatkan segalanya.</li>
					  <li>Setiap orang pergi dengan membawa sesuatu.</li>
					  <li>Kita saling mendukung dan saling membantu.</li>
					  <li>Kadang menang dan kadang bisa juga kalah.</li>
					</ul>
				</div>
			</section>
		<?php $n++; } ?>
		
		<?php if ($n == 0) { ?>
			<section id="compromise" style="margin-top: 20px;">
				<div style="text-align:left; color:#ffffff !important; background: rgb(0,154,192) !important; border: 2px solid rgb(0,154,192);padding:2px 10px">
					<b style="color: #ffffff !important">Kecenderungan yang muncul</b>
				</div>
				<div style="background: #eeeeee !important;padding:40px 10px">
					<i>Tidak memiliki kecenderungan pada gaya negosiasi. Silahkan melihat saran dan pengembangan.</i>
				</div>
			</section>
		<?php  } ?>
		<div style="clear:both" class="page-break"></div>
		<div class="header-space"></div>
		<table width="100%" style="margin-top: 20px">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-weight: 300; font-size: 20px;padding:5px;background: rgb(0,154,192) !important;color: #ffffff !important;">
					<b style="color: #ffffff !important">SARAN PENGEMBANGAN</b>
				</td>
			</tr>
		</table>
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle">
					Variasi dari masing-masing gaya ini mungkin sesuai dalam kondisi tertentu. Selanjutnya, negosiator dapat memilih salah satu dari lima gaya untuk negosiasi tertentu. Misalnya, pihak lain mungkin benar-benar memiliki kekuasaan superior atas subjek negosiasi. Dalam hal itu, gaya Withdraw mungkin satu-satunya tindakan yang layak jika kesepakatan ingin dicapai.
					<br/><br/>
					Namun, disarankan bahwa penerapan Gaya Kolaborasi yang konsisten menawarkan kemungkinan terbesar untuk menghasilkan hasil negosiasi dengan kualitas tertinggi dan kepuasan yang paling bertahan lama bagi pihak-pihak yang terlibat. Jika kepuasan kebutuhan timbal balik menjadi perhatian utama para pihak dan strategi pemecahan masalah dimanfaatkan untuk memenuhi kebutuhan ini, maka hasil negosiasi dan hubungan para pihak akan menguntungkan.
				</td>
			</tr>
		</table>
		<table width="100%" style="margin-top: 20px">
			<tr>
				<td colspan="3" valign="middle" align="center" style="font-weight: 300; font-size: 20px;padding:5px;background: #aaaaaa !important;color: #ffffff !important;">
					<b style="color: #ffffff !important">KETERAMPILAN INTERPERSONAL YANG DAPAT DIKEMBANGKAN</b>
				</td>
			</tr>
		</table>
		<table width="100%">
			<tr>
				<td colspan="3" valign="middle">
					<?php if ($collaborate == "High" || $n == 0) { ?>
						Model Gaya Negosiasi adalah representasi dua dimensi dari perilaku negosiasi, Oleh karena itu keterampilan interpersonal yang spesifik dan metode negosiasi yang pasti dapat dipelajari oleh negosiator untuk meningkatkan keterampilan mereka dan membantu mereka bergerak ke arah gaya Kolaborasi.
						<br/><br/>
						Enam keterampilan interpersonal telah diidentifikasi dan, jika dipraktikkan secara teratur, dapat membantu negosiator bergerak ke arah Kolaborasi. Keterampilan ini meliputi:
						<br/>
						<ol>
							<li>Perilaku Asertif — Harus dapat secara jujur dan terbuka menyatakan kebutuhannya, sembari menghormati kebutuhan dan perhatian pihak lain. Hargai kebutuhan orang lain seperti menghargai kebutuhan Anda sendiri.</li>
							<li>Membangun Iklim yang Mendukung — Kedua belah pihak lebih mungkin untuk berkolaborasi jika mereka merasa bekerja di lingkungan yang saling mendukung dan saling menghormati. Dukunglah pihak lain untuk mendukung Anda dan Anda perlu juga untuk memberikan dukungan pada pihak lainnya.</li>
							<li>Mendengarkan secara aktif — Salah satu kunci untuk negosiasi kolaboratif yang sukses adalah kedua belah pihak secara aktif mendengarkan satu sama lain. Mendengarkan secara aktif berarti berusaha untuk mendengar, memahami, dan menanggapi apa yang dikatakan orang lain.</li>
							<li>Sensitivitas Perilaku Nonverbal — Banyak hal tentang bagaimana perasaan seseorang dikomunikasikan melalui perilaku nonverbalnya. Negosiator yang sukses mampu mengenali, menafsirkan, dan menanggapi perilaku nonverbal pihak lain dengan tepat. Anda perlu memahami setiap gerak-gerik dan gestur yang ditampilkan oleh pihak lain.</li>
							<li>Menggunakan Pertanyaan untuk Meningkatkan Penerimaan — Agar kolaborasi dapat terjadi, kedua belah pihak perlu memahami kebutuhan dan kepentingan pihak lain. Mengajukan pertanyaan memastikan bahwa kebutuhan dan kekhawatiran ini dibawa ke meja.</li>
							<li>Menghadapi dan Bekerja Melalui Perbedaan — Ajaklah pihak lain untuk saling berhadapan dalam sebuah negosiasi. Dalam hal ini pasti akan ada perbedaan, baik dalam pendapat, pandangan, prinsip ataupun tujuan. Anda perlu mengakui perbedaan-perbedaan ini dan menggunakannya secara konstruktif dalam percakapan. Selain mengakuinya, Anda juga perlu untuk menerima perbedaan tersebut dan memanfaatkan perbedaan tersebut untuk saling mendukung.</li>
						</ol>
					<?php } else { ?>
						Selain keterampilan interpersonal diperlukan metode atau pendekatan yang akan meningkatkan hasil win-win (semua pihak merasa diuntungkan) dalam negosiasi. Metode itu meliputi:
						<ul>
						  <li>Persiapan yang komprehensif sebelum melakukan negosiasi;</li>
						  <li>Pembukaan yang tepat untuk mengatur suasana negosiasi;</li>
						  <li>Melakukan eksplorasi kebutuhan masing-masing pihak;</li>
						  <li>Melakukan pengembangan alternatif yang kreatif;</li>
						  <li>Menggunakan kriteria yang objektif untuk mengevaluasi kesepakatan;</li>
						  <li>Penutupan yang tepat untuk mendefinisikan kesepakatan;</li>
						  <li>Kritik dan saran terhadap hasil negosiasi untuk evaluasi.</li>
						</ul>
						Bernegosiasi dengan orang lain adalah proses kreatif yang dapat dipengaruhi oleh pemikiran, persiapan, dan latihan keterampilan. Model Gaya Negosiasi dirancang untuk membantu negosiator fokus pada keterampilan dan metode yang mungkin menghasilkan hasil yang sinergis.
					<?php } ?>
				</td>
			</tr>
		</table>
	</div>
	
</body>
</html>
<script type="text/javascript">
	// window.print();
	var states = ["<?php echo $defeat ?>","<?php echo $collaborate ?>","<?php echo $accomodate ?>","<?php echo $withdraw ?>","<?php echo $compromise ?>"];
	Highcharts.chart('container', {

	    title: {
	        text: '',
	        align: 'left'
	    },

	    yAxis: {
	        title: {
	            text: ''
	        },
	        min: 0, // Set the minimum value of the y-axis
        	max: 42 
	    },

	    xAxis: {
	        categories: ["N1, Defeat", "N2, Collaborate", "N3, Accomodate", "N4, Withdraw", "N5, Compromise"]
	    },

	    plotOptions: {
	        series: {
	            label: {
	                connectorAllowed: false
	            }
	        }
	    },

	    series: [{
	        name: '',
	        data: [<?php echo $skor["Defeat"] ?>, <?php echo $skor["Collaborate"] ?>, <?php echo $skor["Accommodate"] ?>, <?php echo $skor["Withdraw"] ?>, <?php echo $skor["Compromise"] ?>]
	    }],

	    plotOptions: {
		    line: {
		      dataLabels: {
		        enabled: true, // Enable data labels
		        formatter: function() {
		          // Display the category and value for each data point
		          var label = this.point.category + ': ' + this.y;
		          // Get the corresponding limit condition for the data point
		          var limitCondition = 16;
		          // Apply the limit condition for the category label
		          if (this.point.category == "N1, Defeat")
		          	return label + "<br/><span style='color:red'>" + states[0] + "</span>";
		          else if (this.point.category == "N2, Collaborate")
		          	return label + "<br/><span style='color:red'>" + states[1] + "</span>";
		          else if (this.point.category == "N3, Accomodate")
		          	return label + "<br/><span style='color:red'>" + states[2] + "</span>";
		          else if (this.point.category == "N4, Withdraw")
		          	return label + "<br/><span style='color:red'>" + states[3] + "</span>";
		          else if (this.point.category == "N5, Compromise")
		          	return label + "<br/><span style='color:red'>" + states[4] + "</span>";
		        },
		        style: {
		          textOutline: '1px contrast', // Add contrast to the text outline
		          fontWeight: 'bold' // Set the font weight to bold
		        }
		      }
		    }
		},

	    responsive: {
	        rules: [{
	            condition: {
	                maxWidth: 500
	            },
	            chartOptions: {
	                legend: {
	                    layout: 'horizontal',
	                    align: 'center',
	                    verticalAlign: 'bottom'
	                }
	            }
	        }]
	    }

	});



</script>