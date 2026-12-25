<div class="row">
	<div class="col-100" style="margin-top:20px">
		<center>
			<b>Personal Responsibility</b>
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
					<td style="font-size: 8pt;border:thin solid black">Personal Accountability</td>
					<?php for($i=7;$i<=35;$i++) { ?>
						<td align="center" width="2.5%" <?php 
							if ($i <= 16) {
								echo "style='background: #fde9d9 !important;border:thin solid black'";
							} else if ($i <= 26) {
								echo "style='background: #ffff8f !important;border:thin solid black'";
							} else {
								echo "style='background: #eaf1dd !important;border:thin solid black'";
							}
						?>><?php if (($i + 1) == $skor["Personal Responsibility"]) { ?>
								<img src="<?php echo base_url() ?>dist/img/person-icon.png" height="20px" />
							<?php } ?>
						</td>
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
	if($nilai_personalresponsibility < 16){
		$deskripsi = 'Anda cenderung merasa tidak memilik kendali atas situasi yang terjadi. Hal ini membuat Anda kurang memiliki rasa tanggung jawab terhadap konsekuensi dari sikap dan tindakan yang anda lakukan sehingga akan dapat merugikan rekan kerja dan organisasi anda.';
	}
	else if($nilai_personalresponsibility > 26){
		$deskripsi = 'Anda menunjukkan tanggung jawab yang besar terhadap sikap dan tindakan yang berasal dari diri Anda sendiri melalui membangun kepercayaan, mencari feedback, mempelajari kesalahan, dan mengatasi hambatan sikap seperti ketidakberdayaan dan victim mentality.';
	}
	else{
		$deskripsi = 'Anda cukup menunjukkan tanggung jawab terhadap konsekuensi dari sikap dan tindakan yang anda lakukan. Ada kalanya Anda akan menolak menerima tanggung jawab yang diberikan kepada Anda apabila dirasakan tidak mampu mengemban tanggung jawab tersebut';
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
	Personal Accountability perlu ditingkatkan agar individu dapat bertanggung jawab atas konsekuensi dan hasil dari pilihan dan tindakannya. Hal ini dapat dilakukan dengan cara:
	<?php 
	$saran = array(
		'Bangun kepercayaan dengan rekan kerja Anda. Kepercayaan dibangun melalui motivasi yang positif, integritas, kompetensi, dan tindak lanjut Anda terhadap pekerjaan sehingga akan merasa memiliki tanggung jawab dalam tindakan yang Anda lakukan.',
		'Secara aktif, minta umpan balik kepada rekan kerja atau atasan Anda sehingga mereka mendapatkan gambaran yang jelas terkait kinerja Anda dalam organisasi.',
		'Jadikan kesalahan sebagai sarana untuk mengembangkan diri lebih jauh. Gunakan kritik dan saran yang telah diberikan untuk membantu Anda memperbaiki diri sehingga menjadi pribadi yang bertanggung jawab.',
		'Atasi situasi negatif dengan mengubah sudut pandang Anda, identifikasi hal-hal yang dapat Anda kendalikan dengan bertanya "bagaimana?" daripada "mengapa?"',
		'Fokus pada solusi, bukan pada siapa yang bersalah.'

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