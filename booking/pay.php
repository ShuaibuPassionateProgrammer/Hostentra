<?php
$product_name=$_POST['room_name'];
$price= $_POST['room_price'];


/*include 'C:\xampp\htdocs\hostentra\booking\instamojo.php';
const API_KEY ="test_f04165b4bdb0362fd4f7552d7be";
const AUTH_TOKEN = "test_ef6877f9a037ee6b3b3687413a6";
$api = new Instamojo\Instamojo(API_KEY, AUTH_TOKEN,'https://test.instamojo.com/api/1.1/');        
try {
    $response = $api->paymentRequestCreate(array(
        "purpose" => $product_name,
        "amount" => $price,
        "allow_repeated_payments"=> false,
        "redirect_url" => "http://localhost/hostentra/booking/index.php?view=payment"
        //"webhook"=>
        ));
   // print_r($response);
   $pay_url= $response['longurl'];
   header("location:$pay_url");
}
catch (Exception $e) {
    print('Error: ' . $e->getMessage());
}
*/
?>


