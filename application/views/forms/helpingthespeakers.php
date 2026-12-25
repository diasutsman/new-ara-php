<div class="row">
	<div class="col-100" style="margin-top:20px">
		<center>
			<b><i>Helping The Speaker</i>/Membantu Pembicara</b>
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
					<td style="font-size: 8pt;border:thin solid black"><b><i>Helping the Speaker/ Membantu Pembicara</i></b></td>
					<?php for($i=10;$i<=50;$i++) { ?>
						<td align="center" width="1.8%" <?php 
							if ($i <= 23) {
								echo "style='background: #fde9d9 !important;border:thin solid black'";
							} else if ($i <= 44) {
								echo "style='background: #ffff8f !important;border:thin solid black'";
							} else {
								echo "style='background: #eaf1dd !important;border:thin solid black'";
							}
						?>><?php if ($i == $nilai_helpingthespeakers) { ?>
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
	if($nilai_helpingthespeakers <= 32){
		$deskripsi = 'Anda cenderung tidak memberikan dukungan yang memadai kepada pembicara selama percakapan. Melalui tindakan fisik seperti membungkuk, gelisah, membiarkan mata teralih ke berbagai arah, atau menatap dengan kosong, Anda mengindikasikan bahwa Anda tidak utuh dalam mendengarkan. Anda cenderung menunjukkan bahwa Anda tidak sepenuhnya mendengarkan dengan menyela, mengubah topik pembicaraan, dan terlihat bingung sehingga tidak membantu pembicara melanjutkan penjelasan.';
	}
	else if($nilai_helpingthespeakers > 44){
		$deskripsi = 'Anda memberikan dukungan yang sangat baik kepada pembicara, baik secara fisik maupun verbal. Anda menunjukkan perhatian dengan menjaga kontak mata, mengangguk setuju jika perlu, menggunakan ekspresi wajah untuk merespons, dan memperlihatkan sikap tubuh yang terlibat seperti miringkan tubuh ke depan atau duduk tegak. Anda secara konsisten membantu pembicara kembali ke jalur yang benar setelah gangguan dan mengingatkan mereka terhadap poin-poin yang ingin mereka sampaikan.';
	}
	else{
		$deskripsi = 'Anda cenderung memberikan dukungan yang cukup kepada pembicara selama percakapan. Anda mengirimkan sinyal fisik dan verbal yang mendorong orang lain, seperti menjaga postur tubuh yang waspada dan merespons dengan komentar yang sesuai. Namun, perlu diingat bahwa hal ini tidak selalu dilakukan secara konsisten. Meskipun secara umum Anda menunjukkan sikap perhatian, terkadang Anda terlibat dalam perilaku yang mengganggu atau menunggu pembicara untuk meneruskan kembali penjelasannya.';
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
		'Ambil napas panjang dan dalam, ketika Anda merasa tergoda untuk menginterupsi pembicara. Beri mereka kesempatan untuk menyelesaikan pikiran mereka sebelum Anda merespons.',
		'Usahakan untuk memposisikan diri Anda dalam perspektif pembicara. Dengan mengasah empati, Anda akan lebih mampu memberikan dukungan yang dibutuhkan oleh pembicara.',
		'Aktif dalam mengelola isyarat nonverbal Anda. Perhatikan bagaimana pembicara merespons dan atur isyarat nonverbal Anda agar sesuai dan mendukung mereka.',
		'Pikirkan tentang bagaimana orang lain mungkin memandang Anda. Memiliki kesadaran ini dapat memotivasi Anda untuk lebih berhati-hati dalam kata-kata dan tindakan Anda.',
		'Tahan ego Anda. Fokuslah pada pembicara dan berikan perhatian penuh kepada mereka, bukan pada diri sendiri.',
		'Hilangkan gangguan sebelum memulai percakapan. Singkirkan potensi godaan atau gangguan yang dapat mengganggu perhatian Anda selama percakapan.',
		'Berpikir seperti akan diuji. Melibatkan pikiran kritis dan mempertanyakan informasi yang disampaikan oleh pembicara dapat membantu Anda memahami dan memproses informasi dengan lebih baik.'
	); ?>
	<ul style="list-style-type: disc;padding-left: 15px;">
		<?php
		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
			<li style="list-style: disc;"><?php echo $saran[$i];?></li>
		<?php } ?>
	</ul>
</div>