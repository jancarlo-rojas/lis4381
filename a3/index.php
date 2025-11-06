<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Assignment 3">
  <meta name="author" content="">
  <link rel="icon" href="favicon.ico">

  <title>LIS4381 - Assignment3</title>
  <?php include_once("../css/include_css.php"); ?>
</head>
<body>

  <?php include_once("../global/nav.php"); ?>

  <div class="container">
    <div class="starter-template">
      <div class="page-header">
        <?php include_once("global/header.php"); ?>
      </div>

      <h2>Assignment 3</h2>
      <p class="text-justify">This assignment focused on creating a more complex Android application with multiple activities and a database backend. The goal was to deepen my understanding of Android development and database integration.</p>

      <h4>Screenshots</h4>
      <div class="row">
        <div class="col-sm-6">
          <img src="img/a3app1.png" class="img-responsive center-block" alt="App screenshot 1">
        </div>
        <div class="col-sm-6">
          <img src="img/a3app2.png" class="img-responsive center-block" alt="App screenshot 2">
        </div>
      </div>
      <div class="row" style="margin-top:15px;">
        <div class="col-sm-6">
          <img src="img/a3app3.png" class="img-responsive center-block" alt="App screenshot 3">
        </div>
        <div class="col-sm-6">
          <img src="img/a3app4.png" class="img-responsive center-block" alt="App screenshot 4">
        </div>
      </div>

      <h4 style="margin-top:20px;">ERD Inserts & Diagram</h4>
      <div class="row">
        <div class="col-xs-12 col-sm-4">
          <img src="img/a3erd1.png" class="img-responsive center-block" alt="ER Diagram 1">
        </div>
        <div class="col-xs-12 col-sm-4">
          <img src="img/a3erd2.png" class="img-responsive center-block" alt="ER Diagram 2">
        </div>
        <div class="col-xs-12 col-sm-4">
          <img src="img/a3erd3.png" class="img-responsive center-block" alt="ER Diagram 3">
        </div>
      </div>
      <div class="row" style="margin-top:15px;">
        <div class="col-sm-12 text-center">
          <p class="small text-muted">Primary ERD diagram for the assignment:</p>
          <img src="img/ERDa3.png" class="img-responsive center-block" alt="Primary ER Diagram" style="max-width:600px;">
        </div>
      </div>

      <h4 style="margin-top:20px;">Downloadable Files</h4>
      <p>You can download the assignment files below. Click the filename to download.</p>
      <ul>
        <li><a href="docs/a3.mwb" download>Download a3.mwb (MySQL Workbench model)</a></li>
        <li><a href="docs/a3.sql" download>Download a3.sql (SQL script)</a></li>
      </ul>

      <?php include_once "global/footer.php"; ?>
    </div>
  </div>

  <?php include_once("../js/include_js.php"); ?>

</body>
</html>
