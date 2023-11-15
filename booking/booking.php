<?php
require 'config.php';

// if (@$_SESSION['from']==""){
//   message("Please Choose check in Date and Check out Out date to continue reservation!", "error");
//   redirect(WEB_ROOT.'index.php?page=5');
 
// }
// if (@$_SESSION['to']==""){
//   message("Please Choose check in Date and Check out Out date to continue reservation!", "error");
//   redirect(WEB_ROOT.'index.php?page=5');
// }


//   $arrival = $_SESSION['from']; 
//  $departure = $_SESSION['to'];


 /*if(!isset($_POST['adults'])){
    message("Choose from Adults!", "error");  
    redirect(".WEB_ROOT. 'booking/");
    //exit;
 }*/
 /* if(isset($_POST['adults'])&&isset($_POST['child'])){
    $_SESSION['roomid']=$_POST['roomid'];
  $_SESSION['adults'] = $_POST['adults'];
  $_SESSION['child']  = $_POST['child'];
   */

if(isset($_GET['id'])){
    removetocart($_GET['id']);
}
 if (isset($_POST['clear'])){
   unset($_SESSION['pay']);
   unset($_SESSION['monbela_cart']);
   message("The cart is empty.","success");
  redirect(WEB_ROOT."booking/");
 }
?>
 <div id="accom-title"  > 
    <div  class="pagetitle">   
            <h1  >Your Booking Cart 
                 
            </h1> 
        </div> 
  </div>
<div id="bread">
   <ol class="breadcrumb">
      <li><a href="<?php echo WEB_ROOT ;?>index.php">Home</a>
      </li>
      <li class="active">Booking Cart</li>
      <!-- <li  style="color: #02aace; float:right"> <?php print  $msg; ?></li> -->
  </ol> 
</div>

 
          <table class="table table-hover">

             <thead>
              <tr  bgcolor="#999999">
              <!-- <th width="10">#</th> -->
              <th align="center" width="120">Room</th>
              <th align="center" width="120">Check In</th>
              <th align="center" width="120">Check Out</th> 
              <th  width="120">Price</th> 
              <th align="center" width="120">Days</th>
              <th align="center" width="90">Amount</th>
              <th align="center" width="90">Action</th> 
            </tr> 
          </thead>
          <tbody>
              
            <?php 

             $payable = 0;
            if (isset( $_SESSION['monbela_cart'])){


             $count_cart = count($_SESSION['monbela_cart']);

                for ($i=0; $i < $count_cart  ; $i++) {  

                    $query = "SELECT * FROM `tblroom` r ,`tblaccomodation` a WHERE r.`ACCOMID`=a.`ACCOMID` AND ROOMID=" . $_SESSION['monbela_cart'][$i]['monbelaroomid'];
                     $mydb->setQuery($query);
                     $cur = $mydb->loadResultList(); 
                      foreach ($cur as $result) { 

                         echo '<tr>'; 
                        // echo '<td></td>';
                        echo '<td>'. $result->ROOM.' '. $result->ROOMDESC.' </td>';
                        echo '<td>'.date_format(date_create( $_SESSION['monbela_cart'][$i]['monbelacheckin']),"m/d/Y").'</td>';
                        echo '<td>'.date_format(date_create( $_SESSION['monbela_cart'][$i]['monbelacheckout']),"m/d/Y").'</td>';
                        echo '<td > &#8358 '. $result->PRICE.'</td>'; 
                        echo '<td>'.$_SESSION['monbela_cart'][$i]['monbeladay'].'</td>';
                        echo '<td > &#8358 '. $_SESSION['monbela_cart'][$i]['monbelaroomprice'].'</td>';
                        echo '<td ><a href="index.php?view=processcart&id='.$result->ROOMID.'">Remove</td>';                        
                          
                      }
                          
                    
                      $payable += $_SESSION['monbela_cart'][$i]['monbelaroomprice'];
                 
                }

                $_SESSION['pay'] = $payable;
  
              } 
            ?>
          </tbody>
          <tfoot>
            <tr>
           <td colspan="5"><h4 align="right">Total:</h4></td>
           <td colspan="5">
             <h4><b> <?php  echo isset($_SESSION['pay']) ? ' &#8358 '. $_SESSION['pay'] :'Your booking cart is empty.';?></b></h4>
                         
            </td>
            </tr>
          </tfoot>  
        </table> 
        <form method="post" action="">
        <div class="col-xs-12 col-sm-12" align="right">

        <?php
             if (isset($_SESSION['monbela_cart'])){
            
              ?>
                <a  href="<?php echo WEB_ROOT; ?>index.php?p=rooms" class="btn btn-primary" align="right"name="clear">Add Another Room</a>
             <button type="submit" class="btn btn-primary" align="right"name="clear">Clear Cart</button>
        </form>
        <?php
        require 'config.php';
       
        
      ?>

        <form method="post" id="paymentForm">
        <input type="hidden" name="room_name" value="<?=$result->ROOM.' '. $result->ROOMDESC ?>">
        <input type="hidden" id="room_price" value="<?=$_SESSION['pay'] ?>">
        
  <?php
              if (isset($_SESSION['GUESTID'])){
                ?>
                <div class="form-group">
    <label for="email">Email Address</label>
    <input type="email" id="email-address" required />
  </div>
  <div class="form-group">
    <label for="amount">Amount</label>
    <input type="tel" id="amount" value="<?= $_SESSION['pay'] ?>"   readonly/>
  </div>
  <div class="form-group">
    <label for="first-name">Paying For</label>
    <input type="text" id="first-name" value="<?=$result->ROOM.' '. $result->ROOMDESC ?>" readonly/>
  </div>
  
             <div class="form-submit">
    <button type="submit" class="btn btn-danger" onclick="payWithPaystack()"> Pay </button>
  </div>
               <?php 
              }else{ 
                ?>
                
                <a href="<?php echo WEB_ROOT; ?>booking/index.php?view=logininfo" class="btn btn-primary btn-Success"align="right"name="continue">Procced To Sign In</a>
            <?php
 
             
              }
            }else{


            }

             ?>
          </div>

                  
        </form>
        <script src="https://js.paystack.co/v1/inline.js"></script>

        <script>
const paymentForm = document.getElementById('paymentForm');
paymentForm.addEventListener("submit", payWithPaystack, false);

function payWithPaystack(e) {
  e.preventDefault();

  let handler = PaystackPop.setup({
    key: 'pk_test_4f4ea748ac2f00e19eace2e32aa043562cdd319b', // Replace with your public key
    email: document.getElementById("email-address").value,
    amount: document.getElementById("amount").value * 100,
    ref: ''+Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
    // label: "Optional string that replaces customer email"
    onClose: function(){
      alert('Window closed.');
    },
    callback: function(response){
      let message = 'Payment complete! Reference: ' + response.reference;
      alert(message);
     
        window.location.replace("http://localhost/Hostentra/booking/index.php?view=payment");
   
     
    }
  
  });

  handler.openIframe();
 
}

</script>
