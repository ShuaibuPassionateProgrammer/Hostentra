<?php
require 'config.php';

if (isset($_POST['submitmsg'])){
    
  $send_message = $_POST['usermsg'];
  $sql="INSERT INTO tblpayment (G_MESSAGE) VALUES ('$send_message')";
  if(mysqli_query ($conn,$sql)){
   ?>
    <script>
   alert("Message Send Successfully");
</script>
<?php
}

else{
    ?>
    <script>
    alert("Failed to send message");
    </script>
<?php

}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>

<!-- Popper JS -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-info">
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 bg-light mt-5 rounded">
                <h2 class="text-center p-2">Chart Board</h2>
                <form action="" method="post" class="p-2" enctype="multipart/form-data" id="form-box">
                <div class="form-group">

                </div>
                
                <div class="form-group">
                    <textarea  type="text" name="usermsg" class="form-control" placeholder="whrite message" > </textarea>      
                    </div>
                   
                    <div class="form-group">
                    <input  type="submit" name="submitmsg" class="form-control" value="Send" />
                </div>
                <div class="form-group">
                    <h4 class="text-center"></h4>
                </div>
                </div>
</div>
</div>
</body>
</html>