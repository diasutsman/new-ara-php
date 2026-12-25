<center>
	<table style="margin-top:30px">
		<tr>
			<td class="tdmodel tdmodel-left">
				<div class="row">
					<div class="col-xs-4 textcenter">
						INVISIBLE
					</div>
				</div>
			</td>
			<td class="tdmodel tdmodel-right">
				<div class="row">
					<div class="col-xs-4 textcenter">
						VISIBLE
					</div>
				</div>
			</td>
		</tr>
		<tr>
			<td class="tdmodel-content-left">
				&nbsp;
			</td>
			<td>
				&nbsp;
			</td>
		</tr>
	</table>

</center>
<div class="col-xs-200" style="margin-top:-195px">
	<div class="row">
		<div class="col-xs-12 col-xs-200-header" style="margin-left:351px">
			<center>Staying Focus</center>
		</div>
		<div class="col-xs-12 col-xs-200 bordersign-half" style="margin-left:351px">
			<?php 
			for($sf = 1; $sf <= $nilai_stayingfocused; $sf++) { ?>
			<div class="ruler-small-50">
				<p>-</p>
				<p style="margin-top:-13px">-</p>
				<p style="margin-top:-13px">-</p>
			</div>
			<?php } ?>
		</div>
		<div class="col-xs-12 col-xs-200 nilainya" style="margin-left:351px">
			<p class=""><?php echo $nilai_stayingfocused;?></p>
		</div>
	</div>
</div>
<div class="col-xs-200" style="margin-top:15px">
	<div class="row">
		<div class="col-xs-12 col-xs-200-header" style="margin-left:550px">
			<center>Capturing the Message</center>
		</div>
		<div class="col-xs-12 col-xs-200 bordersign-half" style="margin-left:550px">
			<?php 
			for($cm = 1; $cm <= $nilai_capturingthemessage; $cm++) { ?>
			<div class="ruler-small-50">
				<p>-</p>
				<p style="margin-top:-13px">-</p>
				<p style="margin-top:-13px">-</p>
			</div>
			<?php } ?>
		</div>
		<div class="col-xs-12 col-xs-200 nilainya" style="margin-left:550px">
			<p class=""><?php echo $nilai_capturingthemessage;?></p>
		</div>
	</div>
</div>
<div class="col-xs-200" style="margin-top:15px">
	<div class="row">
		<div class="col-xs-12 col-xs-200-header" style="margin-left:750px">
			<center>Helping the Speakers</center>
		</div>
		<div class="col-xs-12 col-xs-200 bordersign-half" style="margin-left:750px">
			<?php 
			for($cm = 1; $cm <= $nilai_helpingthespeakers; $cm++) { ?>
			<div class="ruler-small-50">
				<p>-</p>
				<p style="margin-top:-13px">-</p>
				<p style="margin-top:-13px">-</p>
			</div>
			<?php } ?>
		</div>
		<div class="col-xs-12 col-xs-200 nilainya" style="margin-left:750px">
			<p class=""><?php echo $nilai_helpingthespeakers;?></p>
		</div>
	</div>
</div>