<!DOCTYPE html>
<html>
<head>
	<title>Hasil CFIT &amp; GATB</title>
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
					<strong>HASIL TES IQ GATB DAN CFIT</strong>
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
			<?php if (sizeof($cfitList) >= 4) { ?>
				<tr>
					<td><strong style="font-size:14pt"><u>IQ CFIT</u></strong></td>
					<td width="10px">:</td>
					<td><strong style="font-size:14pt"><?php echo $IQCFIT ?></strong></td>
				</tr>
				<tr>
					<td align="center"><strong>TES 1</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo (isset($cfitList[0])) ? $cfitList[0]->correct : 0 ?></td>
					<td align="center" width="140px"><strong>TES 3</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo (isset($cfitList[2])) ? $cfitList[2]->correct : 0 ?></td>
				</tr>
				<tr>
					<td align="center"><strong>TES 2</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo (isset($cfitList[1])) ? $cfitList[1]->correct : 0 ?></td>
					<td align="center" width="140px"><strong>TES 4</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo (isset($cfitList[3])) ? $cfitList[3]->correct : 0 ?></td>
				</tr>
				<tr><td colspan="6"><br/></td></tr>
			<?php } ?>

			<?php if ($flagGATB == 1) { ?>
				<tr>
					<td><strong style="font-size:14pt"><u>IQ GATB</u></strong></td>
					<td width="10px">:</td>
					<td><strong style="font-size:14pt"><?php echo $IQGATB ?></strong></td>
				</tr>
				<tr>
					<td align="center"><strong>TES 1</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo $gatb1 ?></td>
					<td align="center" width="140px"><strong>TES 3</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo $gatb3 ?></td>
				</tr>
				<tr>
					<td align="center"><strong>TES 2</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo $gatb2 ?></td>
					<td align="center" width="140px"><strong>TES 4</strong></td>
					<td width="10px">:</td>
					<td width="20%"><?php echo $gatb4 ?></td>
				</tr>
			<?php } ?>
			<tr>
				<td colspan="6"><br/></td>
			</tr>
			<tr>
				<td colspan="6" align="right">
					Copyright &copy; 2020 - PT ARA Indonesia
				</td>
			</tr>
		</table>
		
	</div>
</body>
</html>