<?php
//show errors: at least 1 and 4...
ini_set('display_errors', 1);
//ini_set('log_errors', 1);
//ini_set('error_log', dirname(__FILE__) . '/error_log.txt');
error_reporting(E_ALL);

//use for inital test of form inputs
//exit(print_r($_POST));

//exit(print_r($_POST)); //display $_POST array values from form

// or, for nicer display in browser...
/*
echo "<pre>";
print_r($_POST);
echo "</pre>";
exit(); //stop processing, otherwise, errors below
//After testing, comment out above lines.
               
//code to process inserts goes here
*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="This online portfolio that demonstrates the work that I've done to compelete the Write/Read File Assignment LIS4381 Web Applications Development.">
	<meta name="author" content="Jancarlo Rojas">
	<link rel="icon" href="favicon.ico">

	<title>Write/Read File</title>
		<?php include_once("../css/include_css.php"); ?>
</head>
<body>

	<?php include_once("../global/nav.php"); ?>

	<div class="container">
		<div class="starter-template">
					<div class="page-header">
						<?php include_once("global/header.php"); ?>	
					</div>
                    <p class="text-justify">
        
        <?php
        //create/open file for appending write/read
        //Note: w+ = Read/Write. OPens and truncates file
        $myfile = fopen("file.txt", "w+") or exit("Unable to open file!");
        $txt = $_POST['comment'];
        fwrite($myfile, $txt); //write to file
        fclose($myfile); //close file

        //Note: r+ = Read/Write. Starts at beginning of file
        $myfile = fopen("file.txt", "r+") or exit("Unable to open file!");
        //output one line until end-of-file
        while(!feof($myfile)) {
            echo fgets($myfile) . "<br />";
        }
        //echo fread($myfile,filesize("file.txt)); //read from file
        fclose($myfile);

        ?>
        </p>

        <?php include_once "global/footer.php"; ?>

    </div> <!--starter template-->
    </div> <!--end container-->

    <!-- Bootstrap JavaScript
	================================================== -->
	<!-- Placed at end of document so pages load faster -->
			<?php include_once("../js/include_js.php"); ?>
    
    <script>
    $(document).ready(function(){
        $('#myTable').DataTable({
            responsive: true
        })
    });
    </script>

    </body>
</html>
