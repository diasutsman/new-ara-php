<!DOCTYPE html>
<html>
<head>
	<title>Hasil SPM</title>
	<?php include "includes/include_js_css.php"; ?>
	<style type="text/css" media="print">
	  /*@page { size: landscape; }*/
	</style>
</head>
<body>
	
	<div style="margin: 40px auto; padding:20px; width: 520px; min-height: 280px; border: thin solid black">
		<table width="100%">
			<tr>
				<td colspan="6" valign="middle" align="center" style="font-size: 24px;padding:5px;">
					<img src="<?php echo $this->config->item("web_url"); ?>/dist/img/logo_report.png" width="300px" />
					<!-- <div id="print-modal-controls" style="display: block;z-index: 99999; right: calc(50% - 250px); top: 45px">
						<a href="javascript:void(0)" onclick="window.print()" class="print" title="Print page">Print page</a>
					</div> -->
				</td>
			</tr>
			<tr>
				<td colspan="6" valign="middle" align="right" style="padding:5px;">
					<strong><em><?php echo date('d M Y') ?></em></strong>
					<hr style="margin-top:10px" />
				</td>
			</tr>
			<tr>
				<td align="center" colspan="6">
					<strong>HASIL TES STANDARD PROGRESSIVE MATRICES</strong>
					<br/><br/>
				</td>
			</tr>
			<tr>
				<td valign="top" width="140px">Ruang Assessment</td>
				<td valign="top" width="10px">:</td>
				<td colspan="3"><?php echo $class->classNm ?></td>
			</tr>
			<tr>
				<td valign="top">ID</td>
				<td valign="top" width="10px">:</td>
				<td colspan="3"><?php echo $users->nip ?></td>
			</tr>
			<tr>
				<td valign="top">Nama Peserta</td>
				<td valign="top" width="10px">:</td>
				<td colspan="3"><strong><?php echo $users->employee_name ?></strong></td>
			</tr>
			
			<tr>
				<td valign="top">Jabatan</td>
				<td valign="top" width="10px">:</td>
				<td colspan="3"><?php echo $users->jabatan ?></td>
			</tr>
			<tr>
				<td valign="top">Tanggal Lahir</td>
				<td valign="top" width="10px">:</td>
				<td colspan="3"><?php echo ($users->birthDt == "") ? "-" : date('d M Y',strtotime($users->birthDt)) ?></td>
			</tr>
			<tr>
				<td colspan="6">
					<hr style="border-color: rgb(0,154,192) !important; margin-top: 20px;" />
				</td>
			</tr>
			<tr>
				<td><strong style="font-size:14pt"><u>SCORE</u></strong></td>
				<td width="10px">:</td>
				<td><strong style="font-size:14pt"><?php echo (isset($spm)) ? $spm : 0 ?></strong></td>
			</tr>
			<tr>
				<td><strong>CONVERSION SCORE</strong></td>
				<td width="10px">:</td>
				<td width="20%"><?php echo (isset($dict)) ? $dict->konversi_skor : 0 ?></td>
				<td width="140px"><strong>KATEGORISASI</strong></td>
				<td width="10px">:</td>
				<td width="20%"><?php echo (isset($dict)) ? $dict->interpretasi_ind : 0 ?></td>
			</tr>
			<tr>
				<td valign="top"><strong>INTEPRETASI</strong></td>
				<td valign="top" width="10px">:</td>
				<td colspan="4"><?php echo (isset($dict)) ? $dict->description_text : 0 ?></td>
			</tr>
			<tr><td colspan="6"><br/></td></tr>
			<tr>
				<td colspan="6" align="right">
					Copyright &copy; 2023 - PT ARA Indonesia
				</td>
			</tr>
		</table>
		
	</div>
</body>
</html>