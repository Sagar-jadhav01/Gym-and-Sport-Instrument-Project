<?php
$Email_id =Filter_input(INPUT_POST, 'Email_id');
$Phone_number =Filter_input(INPUT_POST, 'Phone_number');
$Aadhar =Filter_input(INPUT_POST, 'Aadhar');
$Require_quentity =Filter_input(INPUT_POST, 'Require_quentity');
$Payment_type =Filter_input(INPUT_POST, 'Payment_type');
$Cardholdername =Filter_input(INPUT_POST, 'Cardholdername');
$Card_Number =Filter_input(INPUT_POST, 'Card_Number');
$Cardexpire =Filter_input(INPUT_POST, 'Cardexpire');
$Cvv =Filter_input(INPUT_POST, 'Cvv');
$Address =Filter_input(INPUT_POST, 'Address');



if (!empty($Email_id)){
		if (!empty($Phone_number)){
			if (!empty($Aadhar)){
				if (!empty($Require_quentity)){
					if (!empty($Payment_type)){
						if (!empty($Cardholdername)){
							if (!empty($Card_Number)){
								if (!empty($Cardexpire)){
									if (!empty($Cvv)){
										if (!empty($Address)){
											

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "project";
// Create connection
$conn = new mysqli ($host, $dbusername, $dbpassword, $dbname);


if (mysqli_connect_error()){
die('Connect Error ('. mysqli_connect_errno() .') '
. mysqli_connect_error());
}
else{
$sql = "INSERT INTO booking (Email_id,Phone_number,Aadhar,Require_quentity,Payment_type,Cardholdername,Card_Number,Cardexpire,Cvv,Address) values ('$Email_id','$Phone_number','$Aadhar','$Require_quentity','$Payment_type','$Cardholdername','$Card_Number','$Cardexpire','$Cvv','$Address')";
if ($conn->query($sql)){
echo "New record is inserted sucessfully";
}
else{
echo "Error: ". $sql ."
". $conn->error;
}
$conn->close();
}

}
else{
echo "Address should not be empty";
die();
}
}
else{
echo "Cvv should not be empty";
die();
}
}
else{
echo "Cardexpire should not be empty";
die();
}
}
else{
echo "Card_Number should not be empty";
die();
}
}
else{
echo "Cardholdername should not be empty";
die();
}
}
else{
echo "Payment_type should not be empty";
die();
}
}
else{
echo "Require_quentity should not be empty";
die();
}
}
else{
echo "Adhar should not be empty";
die();
}
}
else{
echo "Phone_numbershould not be empty";
die();
}
}
else{
echo "Email should not be empty";
die();
}


?>