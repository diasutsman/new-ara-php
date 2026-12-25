<div class="row">
	<div class="col-xs-11 mainheader greenheader header-2">
		The Listening Meter
	</div>
	<div class="col-xs-1 mainheader lumutheader header-2">
		<?php 
		//query total nilai
		$nilaiakhir = $nilai_stayingfocused + $nilai_capturingthemessage + $nilai_helpingthespeakers;
		echo $nilaiakhir;
		?>
	</div>
</div>
<div class="row">
	<table>
		<tr>
			<td class="col-xs-1 zone-small bgred">
				&nbsp;&nbsp;&nbsp;&nbsp;
			</td>
			<td class="zone" style="padding-bottom:0px">
				<div class="row">
					<div class="redzone">
						DANGERZONE
					</div>
					<div class="yellowzone">
						ROOM FOR IMPROVEMENT
					</div>
					<div class="greenzone">
						EFFECTIVE
					</div>
					<div class="blueskyzone">
						SUPERSTAR
					</div>
				</div>
			</td>
			<td class="zone-small col-xs-1 bgbluesky">
				&nbsp;&nbsp;&nbsp;&nbsp;
			</td>
		</tr>
	</table>
	<table style="margin-top:10px">
		<tr>
			<td class="meter-small red-right col-xs-1">
				LOW
			</td>
			<td class="ruler col-xs-10" style="padding-bottom:0px">
				<div class="row">
					<?php 

					for($i = 1; $i <= $nilaiakhir; $i++) { ?>
					<div class="ruler15x">
						<p>-</p>
						<p style="margin-top:-13px">-</p>
						<p style="margin-top:-13px">-</p>
					</div>
					<?php } ?>
				</div>
				<div class="row" style="margin-top:10px">
					<?php 
					for($i = 1; $i <= 149; $i++) {
					if($i%15 == 0){ ?>
					<div class="ruler15x-left">
						<span style="margin-left:-28px"><?php echo $i; echo ' ';?></span>
					</div>
					<?php }
					else{
					?>
						<div class="ruler15x">
						&nbsp;
						</div>
					<?php }
					} 

					// if($i == 150){
					?>
					<div class="ruler15x-right">
						<span style="margin-left:-28px"><?php echo $i; ?></span>
					</div>
					<?php //}
					?>
				</div>
			</td>
			<td class="meter-small blue-left col-xs-1">
				HIGH
			</td>
		</tr>
		<tr>
			<td colspan="3" class="kesimpulan col-xs-12">
				<?php 
				if($nilaiakhir <= 60){
					echo 'DANGER ZONE';
				}
				else if($nilaiakhir <= 120){
					echo "ROOM FOR IMPROVEMENT";
				}
				else if($nilaiakhir <= 135){
					echo "EFFECTIVE";
				}
				else if($nilaiakhir <= 150){
					echo "SUPERSTAR";
				}
				?>
			</td>
		</tr>
	</table>
</div>