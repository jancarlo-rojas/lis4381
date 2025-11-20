<?php

require_once "../global/connection.php";


$cus_id_v = 1;


$query = 
"SELECT *
FROM customer
WHERE cus_id = :cus_id_v";


$statement = $db->prepare($query);


$statement->bindValue(':cus_id_v', $cus_id_v);


$statement->execute();


$result = $statement->fetch();
while($result != null)
{
  echo $result['cus_lname']. "<br />";
  $result = $statement->fetch();
}


$statement->closeCursor();


$db = null; 
?>
