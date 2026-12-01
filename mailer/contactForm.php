<?php

require 'email.php';
try{
   
$html= "";
$subject = 'Enquiry From Denvax';
$postParameter=[];
$required = ["name","email","mobile_number","preferred_date","brief_overview"];
    foreach($required  as $item){
        if(!isset($_POST[$item])){
           echo generateJSON(400,"","Fill all values");
           exit();
        }
    }
foreach($_POST as $field => $value){
    $html .= "<p><b>$field </b> = ".htmlspecialchars_decode($value)."</p>";
    $postParameter[$field] = htmlspecialchars_decode($value);
}
$mail_status = sendMail($subject,$html);


    $requestBody = $postParameter;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://script.google.com/macros/s/AKfycbwcc341PPrv0ob6BoltpKVaW9W7BHddbfrNZbyG7bywO6oLUS6ioiFIXRLoWnqdGpHCIA/exec');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
    $response = curl_exec($ch);
    if(curl_errno($ch)) {
        echo generateJSON(500,"","Error occured");
    } else {
        echo generateJSON(200,"","");
    }
    curl_close($ch);
}catch(\Exception $e){
    echo generateJSON(500,"","Error occured");
}


function generateJSON($code,$data="",$message=""){
    return json_encode([
         'status' => $code,
         'data' => $data,
         'message' => $message
    ]);
}


?>
