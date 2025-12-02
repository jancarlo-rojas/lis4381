<?php
// Simple test page restored by assistant on user's request
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Test Page - LIS4381</title>
    <?php include_once("css/include_css.php"); ?>
    <style>
      .test-box { padding:20px; background:#f7f7f7; border:1px solid #ddd; margin-top:20px }
      pre { background:#111; color:#0f0; padding:12px; overflow:auto }
    </style>
  </head>
  <body>
    <?php include_once("global/nav_global.php"); ?>

    <div class="container">
      <div class="starter-template">
        <div class="page-header">
          <?php include_once("global/header.php"); ?>
        </div>

        <h2>Test Page</h2>
        <p class="text-muted">A small diagnostic/test page restored into the menu.</p>

        <div class="test-box">
          <h3>PHP Info</h3>
          <p>This section shows a subset of environment details useful for debugging.</p>
          <?php
            ob_start();
            phpinfo(INFO_GENERAL | INFO_CONFIGURATION | INFO_MODULES);
            $info = ob_get_clean();
            // phpinfo returns full HTML; to avoid duplicating <head> tags, show a small excerpt
            // Find the body content inside phpinfo output
            if (preg_match("~<body.*?>(.*)</body>~is", $info, $m)) {
              echo $m[1];
            } else {
              echo '<pre>'.htmlspecialchars($info).'</pre>';
            }
          ?>
        </div>

        <div class="test-box">
          <h3>Quick environment</h3>
          <pre>
Server: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'n/a'; ?>
PHP Version: <?php echo PHP_VERSION; ?>
Document Root: <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'n/a'; ?>
Script: <?php echo $_SERVER['SCRIPT_NAME'] ?? 'n/a'; ?>
        </pre>
        </div>

        <?php include_once "global/footer.php"; ?>
      </div>
    </div>

    <?php include_once("js/include_js.php"); ?>
  </body>
</html>
