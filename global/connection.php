<?php
//comment out next line if using on remote host
$IP="local";
$options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION);

//example:
if ($IP=="local")
{ //Data source name (DSN) contains information about a specific database in order to connect to it.
	$dsn = 'mysql:host=localhost;port=3306;dbname=jlr22k';
	$username = 'root';
	$password = 'mysql';
}

//contact your Web host for DB connection documentation
else
{
	$dsn = 'mysql:host=localhost;port=3306;dbname=yourdbname';
	$username = 'yourusername';
	$password = 'yourpassword';
}

try 
{
  //instantiate new PDO connection
  $db = new PDO($dsn, $username, $password, $options);
	  //echo "Connected successfully using pdo extension!<br /><br />";
} 
catch (PDOException $e) 
{
	//only use for testing, to avoid providing security exploits
	//after testing, create custom error message
  //echo $e->getMessage();  //display error on this page
	// Make connection failure non-fatal so callers can fallback (CSV, etc.).
	$db = null;
	$connection_error = $e->getMessage();
	// log the error to PHP error log for debugging
	error_log('DB connection failed: ' . $connection_error);
	// Do NOT include error.php or exit here; let the caller decide how to handle lack of DB.
}
?>
