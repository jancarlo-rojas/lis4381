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
	<meta name="description" content="This online portfolio that demonstrates the work that I've done to compelete the calculator in LIS4381 Web Applications Development.">
	<meta name="author" content="Jancarlo Rojas">
	<link rel="icon" href="favicon.ico">

	<title>Simple Calculator</title>
		<?php include_once("../css/include_css.php"); ?>
</head>
<body>

	<?php include_once("../global/nav.php"); ?>

	<div class="container">
		<div class="starter-template">
					<div class="page-header">
						<?php include_once("global/header.php"); ?>	
					</div>
        
        <?php
        //use for both non-function and function versions (see below)
        if (!empty($_POST))
        {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $operation = $_POST['operation'];

            if (preg_match('/^[-+]?[0-9]*\.?[0-9]+$/', $num1) && preg_match('/^[-+]?[0-9]*\.?[0-9]+$/', $num2))

            {
                //exit(print_r($_POST));

                echo '<h2>' . "$operation" . '<h2>';

                //using functions version
                //create UDFs
                function AddNum($x, $y)
                {
                    echo "$x" . " + " . "$y" . " = ";
                    echo $x + $y;
                }

                function SubtractNum($x, $y)
                {
                    echo "$x" . " - " . "$y" . " = ";
                    echo $x - $y;
                }

                function MultiplyNum($x, $y)
                {
                    echo "$x" . " * " . "$y" . " = ";
                    echo $x * $y;
                }

                function DivideNum($x, $y)
                {
                    if($y == 0)
                    {
                        echo "Cannot divide by zero!";
                    }
                    else
                    {
                        echo "$x" . " / " . "$y" . " = ";
                        echo $x / $y;
                    }
                }

                function PowerNum($x, $y)
                {
                    echo "$x" . " raised to the power of " . "$y" . " = ";
                    echo pow($x,$y);
                }

                //call functions
                if($operation == 'addition')
                {
                    AddNum($num1, $num2); //TON: Type, order, number
                }

                else if($operation == 'subtraction')
                {
                    SubtractNum($num1, $num2);
                }

                else if($operation == 'multiplication')
                {
                    MultiplyNum($num1, $num2);
                }

                else if($operation == 'division')
                {
                    DivideNum($num1, $num2);
                }

                else if($operation == 'exponentiation')
                {
                    PowerNum($num1, $num2);
                }

                else
                {
                    echo "Must select an operation.";
                }

                ?>
                <p>
                <?php
            } //end preg_match

            else
            {
                echo "Must eneter a valid number.";
            }

        } //end if(!empty($_POST))

        else
        {
            header('Location: index.php');
        }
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
