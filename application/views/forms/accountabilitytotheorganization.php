<div class="row">
	<div class="col-100" style="margin-top:20px">
		<span class="contentheader-big-taa redborder-right">
		Accountability to the Organization
		</span>
		<span class="contentheader-square-navy">
			<?php 
			echo $nilai_accountabilitytotheorganization; 
			?>
		</span>
		<span class="contentheader-small-taa redborder-left">
			<?php
			if($nilai_accountabilitytotheorganization < 13){
				echo 'Low';
			}
			else if($nilai_accountabilitytotheorganization > 18){
				echo 'High';
			}
			else{
				echo 'Average';
			}
			?>
		</span>
		<span class="contentheader-square-green">
			18
		</span>
	</div>
</div>
<div class="row">
	<?php 
	if($nilai_accountabilitytotheorganization < 13){
		$deskripsi = 'Anda mungin tidak memiliki kesempatan untuk mempresentasikan hasil kerja tim kepada organisasi. Namun mungkin juga Anda merasa tidak perlu untuk menjelaskan hasil kerja tim Anda kepada organisasi.';
	}
	else if($nilai_accountabilitytotheorganization > 18){
		$deskripsi = 'Anda mau dan mampu untuk mempertanggungjawabkan tindakan tim kepada organisasi. Anda menempatkan diri Anda sebagai wakil bagi tim Anda. Anda merasa bahwa diri Anda merupakan tampilan dari kelompok Anda.';
	}
	else{
		$deskripsi = 'Anda menunjukkan tanggung jawab Anda di dalam organisasi. Namun keberadaan Anda belum  menampikan kerja tim Anda. Hasil kerja tim lebih dikenali daripada Anda yang memberikan kontribusi untuk memberikan hasil tersebut.';
	}
	?>
	<p class="narasi-taa"><?php echo $deskripsi;?></p>
	<p class="narasi">Saran Pengembangan</p>
</div>
<div class="container-fluid" style="margin-top:10px">
	<table class="table">
		<?php 
		$saran = array(
		//1
			'Ciptakan interdependensi. Bentuklah struktur tim sedemikian sehingga masing-masing anggota membutuhkan satu dengan yang lain untuk menuntaskan tugas mereka. Ketika anggota tim bergantung antara satu dengan yang lain baik untuk pertukaran informasi dan penuntasan  tugas-tugas mereka, mereka akan bertindak sebagai satu kesatuan. Dengan demikian komunikasi dan koordinasi akan semakin berkembang.',
		//2
			'Hargai dan tegur tim secara keseluruhan. Pastikan agar paling tidak sebagian porsi penghargaan kepada anggota tim terkait dengan kinerja tim secara keseluruhan. Pada akhirnya hal ini akan menghasilkan interdependensi. Anggota tim akan memiliki pemikiran bahwa saya akan diberikan penghargaan apabila tim saya berhasil.',
		//3
			'Definisikan tujuan dan ukurlah kemajuannya. Sebagaimana dengan tujuan individual di tim, tujuan tim pun haruslah spesifik dan terkait dengan tujuan organisasi. Tujuan hendaknya diketahui secara publik. Tindakan mengumumkan hasil tim merupakan hal yang baik.',
		//4
			'Pastikan bahwa tim memahami bahwa mereka memiliki jawaban atas keputusan mereka. Hambat sikap ""Saya yang mengerjakan semua"". Anggota tim yang cenderung menginginkan mengambil pengharggan atas tindakan kelompok atau yang cenderung memuji pencapaian individual mereka dibandingkan yang lain perlu mendapatkan teguran bahwa upaya-upaya semacam itu merupakan tindakan yang tidak dapat diterima.',
		//5
			'Buatlah organisasi lebih ""ramping"". Ketika hanya ada sedikit jenjang dalam sebuah organisasi, tindakan kelompok akan lebih mudah terlihat dan akuntabilitas tetap berada pada anggota tim, alih-alih disalurkan ke level yang tinggi.'
		);

		for($i = 0; $i <= sizeof($saran)-1; $i++){
		?>
		<tr>
			<td class="no-saran-taa"><?php echo $i+1; echo '.';?></td>
			<td><?php echo $saran[$i];?></td>
		</tr>
		<?php 
		} ?>
	</table>
</div>