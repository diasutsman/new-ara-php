<div class="row">
	<div class="col-100" style="margin-top:20px">
		<center>
			<b>Mutual Accountability</b>
		</center>
		<br/>
		<table width="100%" style="border-collapse: collapse;border:none">
			<thead>
				<tr>
					<th width="25%" class="text-center" style="border:thin solid black"><b>Dimensions of Team Accountability</b></th>
					<th width="25%" class="text-center" style="background: #fde9d9 !important;border:thin solid black" colspan="10"><b>Low</b></th>
					<th width="25%" class="text-center" style="background: #ffff8f !important;border:thin solid black" colspan="10"><b>Average</b></th>
					<th width="25%" class="text-center" style="background: #eaf1dd !important;border:thin solid black" colspan="9"><b>High</b></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td style="font-size: 8pt;border:thin solid black">Mutual Accountability</td>
					<?php for($i=7;$i<=35;$i++) { ?>
						<td align="center" width="2.5%" <?php 
							if ($i <= 16) {
								echo "style='background: #fde9d9 !important;border:thin solid black'";
							} else if ($i <= 26) {
								echo "style='background: #ffff8f !important;border:thin solid black'";
							} else {
								echo "style='background: #eaf1dd !important;border:thin solid black'";
							}
						?>><?php if (($i + 1) == $skor["Accountability to the Team"]) { ?>
								<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
							<?php } ?></td>
					<?php } ?>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<td style="border:none"></td>
					<?php for($i=7;$i<=35;$i++) { ?>
						<td align="center" width="2.5%"><span style="font-size:7pt"><?php echo $i ?></span></td>
					<?php } ?>
				</tr>
			</tfoot>
		</table>

		<!-- <span class="contentheader-square-navy">
			<?php 
			echo $nilai_personalresponsibility; 
			?>
		</span>
		<span class="contentheader-small-taa redborder-left">
			<?php
			if($nilai_personalresponsibility < 13){
				echo 'Low';
			}
			else if($nilai_personalresponsibility > 18){
				echo 'High';
			}
			else{
				echo 'Average';
			}
			?>
		</span>
		<span class="contentheader-square-green">
			15
		</span> -->
	</div>
</div>
<div class="row" style="border: thin solid black;padding:2px 10px">
	<?php 
	if($nilai_accountabilitytotheteam < 16){
		$deskripsi = 'Anda cenderung tidak merasa memiliki tanggung jawab terhadap organisasi. Ia merasa tidak memiliki kepentingan atas organisasinya.';
	}
	else if($nilai_accountabilitytotheteam > 26){
		$deskripsi = 'Anda menunjukkan tanggung jawab yang besar terhadao kesepakatan yang ditetapkan bersama dalam organisasi, mampu menerapkan kesepakatan dan menyelesaikan masalah atau konflik dengan mengikuti proses standar penyelesaian masalah';
	}
	else{
		$deskripsi = 'Anda cukup menunjukkan tanggung jawab untuk menentukan kesepakatan bersama tim atau rekan kerja. Anda juga cukup bertanggung jawab atas konsekuensi dari kesepakatan yang telah anda ambil bersama tim atau rekan kerja.';
	}
	?>
	<?php echo $deskripsi;?>
	<!-- <p class="narasi-taa"><?php echo $deskripsi;?></p> -->
	<!-- <p class="narasi">Saran Pengembangan</p> -->
</div>
<div class="row" style="border: thin solid black;border-top:none;padding:2px 10px">
	Saran Pengembangan
</div>
<div class="row" style="border: thin solid black;border-top:none;padding:2px 10px">
	Mutual Accountability menunjukkan bahwa individu dalam satu organisasi saling mengandalkan satu sama lain dan bertanggung jawab untuk menepati komitmen dan kesepakatan bersama. Hal yang dapat dilakukan untuk membangun Mutual Accountability adalah dengan:
	<?php 
	$saran = array(
		'Sepakati bersama rekan kerja terkait apa yang ingin dihasilkan. Fokus pada tujuan yang ingin dicapai. Identifikasi bagaimana kesuksesan itu akan tercapai.',
		'Jelaskan ekspektasi bersama yang telah ditentukan di dalam tim atau organisasi Anda. Ekspektasi diperlukan agar tim Anda dapat melakukan kinerja sesuai dengan kesepakatan yang telah ada.',
		'Hadapi masalah/konflik yang muncul melalui komunikasi terbuka dengan rekan kerja Anda, dan berfokus pada penyelesaian masalah.',
		'Atasi permasalahan yang dihadapi oleh organisasi dengan membuat prioritas yang jelas, singkirkan rasa superioritas, libatkan diri dalam penyelesaian konflik yang terjadi.'

	//1
		// 'Dukung tim untuk menetapkan tujuan yang menantang. Hal ini akan menciptakan kegembiraan dalam tim dan menjaga semua anggota menjadi terlibat.',
	//2
		// 'Jalankan konsensus dalam pengambilan keputusan. Perasaan memiliki terhadap tindakan kelompok akan muncul ketika semua anggota terlibat secara penuh dalam pengambilan keputusan kelompok. Menjalankan konsensus dalam pengambilan keputusan akan memastikan bahwa tiap anggota kelompok memiliki perasaan bahwa tindakan kelompok adalah juga tindakan mereka masing-masing.',
	//3
		// 'Buatlah signifikansi kerja kelompok menjadi lebih jelas. Perasaan tanggung jawab personal akan muncul pula jika anggota tim merasa bahwa kerja mereka merupakan hal yang penting. Tunjukkan bagaimana tugas-tugas kelompok selaras dengan tujuan organisasi untuk menggambarkan signifikansinya.'
	); ?>
	<!-- <table class="table">
		<?php
		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
		<tr>
			<td class="no-saran-taa"><?php echo $i+1; echo '.';?></td>
			<td><?php echo $saran[$i];?></td>
		</tr>
		<?php 
		} ?>
	</table> -->
	<ul style="list-style-type: disc;padding-left: 15px;">
		<?php
		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
			<li style="list-style: disc;"><?php echo $saran[$i];?></li>
		<?php } ?>
	</ul>
</div>