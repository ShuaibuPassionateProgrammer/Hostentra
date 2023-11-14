<?php
require_once ("../includes/initialize.php");
  if (!isset($_SESSION['GUESTID'])){
      redirect("index.php");
     }

 ?>
<textarea name="txt" id="" placeholder="No Message Found!" cols="30" rows="5"></textarea>
<?php
				 
			 $query="SELECT G_MESSAGE FROM tblpayment";
				
				$mydb->setQuery($query);
				$res = $mydb->loadResultList();

?>
<div>

</div>