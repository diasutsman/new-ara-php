<!DOCTYPE html>
<html>
<head>
  <!-- <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
  <!-- <title><?php echo APP_NAME; ?> | User Account</title> -->
  <?php include "includes/include_report_css.php"; ?>
  <style>
  table {
      border-collapse: collapse;
      width: 100%;
      table-layout: fixed; /* wajib di mPDF untuk stabil */
  }

  td, th {
      word-wrap: break-word;
      white-space: normal !important;
      padding: 8px;
      font-size: 11px !important;
  }

  img {
      float: right; /* mPDF kadang tidak stabil */
      margin-top: -10px;
  }

  @page {
      margin-top: 8mm;
      margin-left: 8mm;
      margin-right: 8mm;
      margin-bottom: 8mm;
  }
  </style>
</head>
<body>
  <img class="pull-right" src="./dist/img/logo_ara.png" width="165px" style="box-shadow:0 0 5px #CECECE" />
  <center style="margin-left: 414px">
  	<h1 style="font-family: Calibri">Data Admin</h1>
  </center>
  <br/><br/>
  <div class="pull-right">Tgl Cetak : <?php echo date('d M Y') ?></div>
  <div style="clear: both"></div>
  <table class="table table-bordered table-striped report">
  	<thead>
  		<tr>
  			<th width="30px">No.</th>
  			<th>Nama Peserta</th>
        <th width="110px">Username</th>
        <th width="110px">Password</th>
  			<th width="110px">Position</th>
        <th width="110px">Email</th>
        <th width="110px">Phone</th>
  		</tr>
  	</thead>
  	<tbody>
  		<?php 
  			$no = 1;
  			foreach ($view_user as $user) : 
  				if ($user->Position == "Admin") : ?>
	  		<tr>
	  			<td align="center"><?php echo $no ?>.</td>
	  			<td><?php echo $user->employee_name ?></td>
	  			<td><?php echo $user->username ?></td>
          <td><?php echo $this->encryption->decrypt($user->password) ?></td>
	  			<td><?php echo $user->Position ?></td>
          <td><?php echo $user->email ?></td>
          <td><?php echo $user->phone ?></td>
	  		</tr>
  		<?php
  					$no++;
  				endif; 
  			endforeach; ?>
  	</tbody>
  </table>
</body>
</html>