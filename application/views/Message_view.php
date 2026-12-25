<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo APP_NAME; ?> | View Message</title>
  <?php include "includes/include_js_css.php"; ?>
</head>
<body class="bd-blast">
  <!--<div id="jsonValue"  style="display: none"><?php echo $monthly_trans; ?></div>-->
  <!-- <div class="wrapper"> -->

    <!-- Header Navbar: style can be found in header.less -->
    <?php // require("includes/header.php") ?>
    <!-- <body> -->
      <!-- Left side column. contains the logo and sidebar -->
      <?php // require("includes/navigation.php") ?>
      <!-- <div class="content-wrapper"> -->
        <section class="content">
            <div class="row">
              <div class="col-xs-12">
                <div class="box">
                  <div class="box-header">
                    <h3 class="box-title">View Message</h3>
                  </div>
                  <div class="box-body">
                    <?php echo $viewProduct->messages ?>
                    </div>
                  </div>
                  
                </div>
                
              </div>

            </section>
        
      <!-- </div> -->
          
  </body>
  </html>
