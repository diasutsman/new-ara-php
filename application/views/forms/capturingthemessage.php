<div class="row">
	<div class="col-100" style="margin-top:20px">
		<center>
			<b><i>Capturing The Message</i>/Menangkap Pesan</b>
		</center>
		<br/>
		<table width="100%" style="border-collapse: collapse;border:none">
			<thead>
				<tr>
					<th width="25%" class="text-center" style="border:thin solid black"><b>Dimensions of Listening</b></th>
					<th width="25%" class="text-center" style="background: #fde9d9 !important;border:thin solid black" colspan="14"><b>Dibawah Rata-Rata</b></th>
					<th width="25%" class="text-center" style="background: #ffff8f !important;border:thin solid black" colspan="21"><b>Rata-Rata</b></th>
					<th width="25%" class="text-center" style="background: #eaf1dd !important;border:thin solid black" colspan="6"><b>Diatas Rata-Rata</b></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td style="font-size: 8pt;border:thin solid black"><b><i>Capturing the Message/ Menangkap Pesan</i></b></td>
					<?php for($i=10;$i<=50;$i++) { ?>
						<td align="center" width="1.8%" <?php 
							if ($i <= 23) {
								echo "style='background: #fde9d9 !important;border:thin solid black'";
							} else if ($i <= 44) {
								echo "style='background: #ffff8f !important;border:thin solid black'";
							} else {
								echo "style='background: #eaf1dd !important;border:thin solid black'";
							}
						?>><?php if ($i == $nilai_capturingthemessage) { ?>
								<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
							<?php } ?>
						</td>
					<?php } ?>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<td style="border:none"></td>
					<?php for($i=10;$i<=50;$i++) { ?>
						<td align="center" width="1.8%"><span style="font-size:7pt"><?php echo $i ?></span></td>
					<?php } ?>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<br/>
<div class="row" style="border: 2px solid #0099e6;padding:2px 10px">
	<?php 
	if($nilai_capturingthemessage <= 32){
		$deskripsi = 'Anda sering meninggalkan percakapan karena ragu terhadap pesan pembicara atau kemudian mengetahui bahwa Anda salah memahaminya. Anda cenderung kesulitan dalam mendengarkan orang lain atau memisahkan apa yang Anda pikirkan tentang pembicara secara pribadi dengan isi pesannya. Anda merasa tidak nyaman dalam mengajukan pertanyaan, dan orang lain cenderung merasa frustrasi dalam mencoba menyampaikan ide atau informasi kepada Anda.';
	}
	else if($nilai_capturingthemessage > 44){
		$deskripsi = 'Anda selalu memahami pesan pembicara, meskipun itu bukan pesan yang Anda setujui atau yang Anda harapkan untuk didengar. Anda dapat memisahkan pesan dari orang yang menyampaikannya, orang lain merasa dipahami bahkan ketika Anda tidak setuju dengan sudut pandang mereka. Anda secara konsisten mengajukan pertanyaan untuk klarifikasi, meringkas poin pembicara, dan memperhatikan isyarat nonverbal pembicara.';
	}
	else{
		$deskripsi = 'Anda umumnya berusaha untuk memahami pesan pembicara dalam percakapan. Terkadang Anda mengajukan pertanyaan dan memberikan ringkasan untuk memperkuat pemahaman Anda, meskipun hal ini tidak dilakukan secara konsisten. Namun, terkadang Anda terlalu terpaku pada fakta dan detail sehingga melewatkan pesan utama atau kurang memperhatikan apakah isyarat nonverbal pembicara selaras dengan kata-katanya.';
	}
	
	?>
	<?php echo $deskripsi;?>
</div>
<div class="row contentheader-full blueheader" style="text-align:left; border: 2px solid #0099e6;border-top:none;padding:2px 10px">
	<b>Saran Pengembangan</b>
</div>
<div class="row" style="border: 2px solid #0099e6;border-top:none;padding:2px 10px">
	<?php 
	$saran = array(
		'Temukan kesamaan dengan pembicara. Jika Anda merasa sulit untuk tetap terbuka, cari kesamaan atau persamaan dengan pembicara.',
		'Perhatikan kata-kata transisi yang digunakan pembicara untuk mengikuti struktur pesan dengan lebih baik. Tanda urutan seperti "pertama", "kedua", dan "akhirnya" dapat membantu Anda memahami urutan atau kepentingan dari apa yang dikatakan.',
		'Dorong pembicara untuk berbicara tentang perasaannya, karena ini dapat memberikan wawasan tambahan yang penting.',
		'Perhatikan apa yang tidak dikatakan. Terkadang pembicara tidak menyampaikan seluruh pesan mereka, jadi ajukan pertanyaan untuk mendapatkan informasi yang lebih lengkap.',
		'Periksa konsistensi antara verbal dan nonverbal. Perhatikan apakah intonasi suara, ekspresi wajah, dan gerakan tubuh pembicara mendukung atau bertentangan dengan kata-kata yang mereka ucapkan.',
		'Gunakan pengulangan untuk mengingat pesan. Coba parafrasakan ide utama pembicara dan sampaikan kembali kepada mereka untuk memastikan pemahaman Anda sesuai.',
		'Ajukan berbagai jenis pertanyaan, seperti pertanyaan tindak lanjut untuk menggali gagasan pembicara, pertanyaan yang meminta penjelasan lebih lanjut, serta pertanyaan perbandingan atau kontras untuk membandingkan elemen pesan.',
		'Manfaatkan kecepatan mental Anda. Gunakan waktu ekstra untuk merangkum pesan pembicara secara internal, memungkinkan Anda untuk lebih memahami dan mengingatnya.'
	); ?>
	<ul style="list-style-type: disc;padding-left: 15px;">
		<?php
		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
			<li style="list-style: disc;"><?php echo $saran[$i];?></li>
		<?php } ?>
	</ul>
</div>