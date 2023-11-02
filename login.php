<?php
 require_once ("includes/initialize.php"); 

 if(isset($_POST['gsubmit'])){

  $email = trim($_POST['username']);
  $upass  = trim($_POST['pass']);
  $h_upass = sha1($upass);
  
   if ($email == '' OR $upass == '') { 
      ?>
      <script>
         alert("Please Insert your Login Details!");

      </script>
      
      <?php
               redirect(WEB_ROOT."booking/index.php?view=logininfo");

    } else {   
        $guest = new Guest();
        $res = $guest::guest_login($email,$h_upass);

        if ($res==true){
           ?>
           <script>
                       alert(" Login Successful!")
           </script>
           <?php
           redirect(WEB_ROOT."booking/index.php?view=booking");
        }else{
           ?>
           <script>
          alert("Invalid Username or Password! Please Check Again!!!");
           </script>
           <?php
                          redirect(WEB_ROOT."booking/index.php?view=logininfo");

            
        }
 
 }
 }
?>