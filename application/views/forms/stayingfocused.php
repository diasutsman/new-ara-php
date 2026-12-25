<div class="row">
	<div class="col-100" style="margin-top:20px">
		<center>
			<b><i>Staying Focused</i>/Mempertahankan Fokus</b>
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
					<td style="font-size: 8pt;border:thin solid black"><b><i>Staying Focused/ Mempertahankan Fokus</i></b></td>
					<?php for($i=10;$i<=50;$i++) { ?>
						<td align="center" width="1.8%" <?php 
							if ($i <= 23) {
								echo "style='background: #fde9d9 !important;border:thin solid black'";
							} else if ($i <= 44) {
								echo "style='background: #ffff8f !important;border:thin solid black'";
							} else {
								echo "style='background: #eaf1dd !important;border:thin solid black'";
							}
						?>><?php if ($i == $nilai_stayingfocused) { ?>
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
	if($nilai_stayingfocused <= 32){
		$deskripsi = 'Anda memiliki kecenderungan kehilangan konsentrasi selama percakapan dan cenderung lengah saat orang lain mengajukan pertanyaan atau meminta umpan balik dari Anda. Anda cenderung masuk ke dalam situasi mendengarkan tanpa persiapan atau merasa sulit menangkis gangguan di lingkungan mental atau fisik Anda. Meskipun Anda tidak selalu menyadari bahwa perhatian Anda teralihkan, Anda cenderung enggan memaksakan diri untuk kembali fokus.';
	}
	else if($nilai_stayingfocused > 44){
		$deskripsi = 'Anda selalu mencurahkan perhatian penuh kepada pembicara. Ketika kehilangan konsentrasi sesekali, Anda dengan cepat menyadarinya dan kembali fokus pada percakapan. Anda secara teratur mempersiapkan diri untuk mendengarkan dan telah menemukan cara untuk mengurangi gangguan yang biasanya mengalihkan perhatian Anda.';
	}
	else{
		$deskripsi = 'Anda terkadang mendengarkan percakapan, namun Anda tidak melakukannya secara konsisten. Anda cenderung mempersiapkan diri untuk mendengarkan dari waktu ke waktu atau untuk percakapan dengan orang-orang tertentu. Meskipun kadang-kadang terganggu oleh faktor mental atau lingkungan, secara umum Anda mampu memusatkan perhatian pada pembicara dan apa yang mereka katakan.';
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
		'Ciptakan lingkungan mendengarkan yang reseptif, lingkungan yang optimal untuk memahami bahasa lisan. Pastikan lingkungan sekitar bebas dari gangguan yang dapat menjadi distraksi saat menyimak.',
		'Singkirkan masalah pribadi yang sedang Anda pikirkan. Singkirkan masalah dari pikiran Anda sampai percakapan berakhir.',
		'Tantang diri Anda untuk belajar hal baru. Ajukan pertanyaan kepada diri sendiri tentang apa yang Anda ketahui, apa yang tidak Anda ketahui, dan apa yang ingin Anda ketahui dalam percakapan tersebut.',
		'Ajukan pertanyaan awal. Tanyakan hal-hal yang ingin Anda ketahui kepada pembicara untuk memulai percakapan dengan lebih baik.',
		'Tetap fokus pada percakapan yang sedang berlangsung. Hindari memikirkan apa yang telah dikatakan oleh pembicara sebelumnya atau merumuskan tanggapan untuk pembicara di kepala Anda.',
		'Pertahankan kontak mata yang kuat dengan pembicara. Fokuskan mata Anda pada pembicara.',
		'Kenali kata-kata atau topik yang memicu emosi Anda. Dengan menyadari hal ini, Anda dapat mengontrol reaksi emosional jika pembicara membahas topik sensitif.',
		'Ketahui kapan saatnya untuk menunda mendengarkan. Jika Anda merasa lelah, tidak enak badan, atau mengalami stres yang berlebihan, pertimbangkan untuk menjadwalkan ulang percakapan agar Anda dapat memberikan perhatian sepenuhnya.'
	); ?>
	<ul style="list-style-type: disc;padding-left: 15px;">
		<?php
		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
			<li style="list-style: disc;"><?php echo $saran[$i];?></li>
		<?php } ?>
	</ul>
</div>