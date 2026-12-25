<?php

$files = [
    "application/views/Assessment_report_view.php",
    "application/views/Assessment_result_view.php",
    "application/views/Change_pass_member.php",
    "application/views/Change_pass_user.php",
    "application/views/Change_pass_view.php",
    "application/views/Classroom_detail_view.php",
    "application/views/Dashboard_view.php",
    "application/views/Detail_view.php",
    "application/views/Exam_detail_view.php",
    "application/views/Home_view.php",
    "application/views/Index.php",
    "application/views/Potential_view.php",
    "application/views/Preview_result_view.php",
    "application/views/Profile_edit_view.php",
    "application/views/Report_view.php",
    "application/views/Timelist_view.php",
    "application/views/User_view.php"
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;

    $content = file_get_contents($file);

    // Skip if already migrated fully (we check if lg:ml-[250px] is present)
    if (strpos($content, 'lg:ml-[250px]') !== false) {
        echo "Skipping $file (already has new layout)\n";
        continue;
    }

    // 1. Extract the title
    preg_match('/<title>(.*?)<\/title>/', $content, $titleMatch);
    $title = $titleMatch ? $titleMatch[1] : '<?php echo APP_NAME; ?> | Dashboard';

    // 2. Extract page header/banner text
    $bannerTitle = 'Page View';
    if (preg_match('/<section class="content-header">\s*(?:<h1>\s*)?([^<]+?)(?:<\/h1>|\s*<\/section>)/', $content, $headerMatch)) {
        $bannerTitle = trim($headerMatch[1]);
    }

    // 3. Extract the inner content
    // We want everything inside <section class="content"> up to </section>
    $innerContent = "";
    if (preg_match('/<section class="content">(.*?)<\/section>\s*(?:<\/div>)?\s*(<div class="d_none".*?<\/div>|)/is', $content, $contentMatch)) {
        $innerContent = $contentMatch[1] . "\n" . (isset($contentMatch[2]) ? $contentMatch[2] : "");
    } else if (preg_match('/<section class="content">(.*?)<\/section>/is', $content, $contentMatch)) {
        $innerContent = $contentMatch[1];
    } else {
        // If no <section class="content">, maybe just everything after navigation.php and before footer.php
        if (preg_match('/(?:navigation\.php" \?>|new_sidebar\.php"; \?>|new_sidebar\.php" \?>)(.*?)<\/body>/is', $content, $contentMatch)) {
            $innerContent = $contentMatch[1];
            // Remove footer includes
            $innerContent = preg_replace('/<\?php\s+include\s+"includes\/footer\.php";\s*\?>/is', '', $innerContent);
            $innerContent = preg_replace('/<div class="content-wrapper">/is', '', $innerContent);
            $innerContent = preg_replace('/<\/div>\s*$/is', '', $innerContent);
        }
    }

    // 4. Extract bottom scripts/includes (after </section> and before </body>)
    $bottomScripts = "";
    if (preg_match('/<\/section>(.*?)(?:<\/body>|<\/html>)/is', $content, $scriptMatch)) {
        $bottom = $scriptMatch[1];
        // Clean out footer, wrapper div closes
        $bottom = preg_replace('/<\?php\s+include\s+"includes\/footer\.php";\s*\?>/is', '', $bottom);
        $bottom = str_replace('</div>', '', $bottom);
        $bottom = str_replace('<div class="d_none"', '<div class="d_none"', $bottom); // keep d_none
        $bottomScripts = trim($bottom);
    }

    // Replace old buttons with new gradient style
    // <button ... class="btn btn-primary" ...> to <button ... class="bg-gradient-to-r ..." style="...">
    $innerContent = preg_replace('/class="([^"]*?)btn btn-primary([^"]*?)"/', 'class="$1 $2 text-white px-4 py-2 rounded-lg font-bold shadow hover:opacity-90 transition-opacity" style="background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%);"', $innerContent);

    // Build the new HTML structure
    $newContent = <<<HTML
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>{$title}</title>
  <?php \$this->load->view('includes/new_header'); ?>
  <!-- Favicon -->
  <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

  <!-- Stylesheet -->
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>bootstrap/css/bootstrap-2.css">
  
  <!-- jQuery 2.2.3 (required for Bootstrap 3.3.6) -->
  <script src="<?= base_url() ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
  <!-- Bootstrap 3.3.6 JS (for modals, dropdowns, etc.) -->
  <script src="<?= base_url() ?>bootstrap/js/bootstrap.min.js"></script>
</head>

<body class="bg-white antialiased" x-data="{ sidebarOpen: false }">

  <?php include "includes/new_sidebar.php"; ?>

  <!-- MAIN CONTENT -->
  <main class="lg:ml-[250px] pt-[110px] pb-20 min-h-screen">
    <div class="p-6 lg:p-8 ">

      <!-- Banner -->
      <div class="relative rounded-[20px] overflow-hidden mb-6
            bg-[#00AEF0] lg:bg-gradient-to-r lg:from-[#00AEF0] lg:to-white
            shadow-[0px_4px_5.5px_rgba(0,0,0,0.13)]" style="box-shadow: 0px 4px 5.5px rgba(0, 0, 0, 0.13);border-radius: 20px;">
        <div class="absolute inset-0 hidden lg:block">
          <img src="<?php echo base_url(); ?>dist/img/bg-banner-all.png"
            alt=""
            class="w-full h-full object-cover object-center"
            onerror="this.style.display='none'">
        </div>
        <div class="relative z-10 p-8">
          <h2 class="text-white text-xl font-bold">{$bannerTitle}</h2>
        </div>
      </div>

      <!-- Main Card -->
      <div class="bg-zinc-100 rounded-[20px] p-6">
        <div class="bg-white rounded-2xl p-6">
{$innerContent}
        </div>
      </div>

    </div>
  </main>

{$bottomScripts}
</body>
</html>
HTML;

    file_put_contents($file, $newContent);
    echo "Migrated $file\n";
}

?>
