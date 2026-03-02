<?php
$Email_id =Filter_input(INPUT_POST, 'Email_id');
$Password =Filter_input(INPUT_POST, 'Password');
$comfom_password =Filter_input(INPUT_POST, 'comfom_password');
$gender =Filter_input(INPUT_POST, 'gender');
$phone_number =Filter_input(INPUT_POST, 'phone_number');


if (!empty($Email_id)){
	if (!empty($Password)){
		if (!empty($comfom_password)){
			if (!empty($gender)){
				if (!empty($phone_number)){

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
$sql = "INSERT INTO register (Email_id,Password,comfom_password,gender,phone_number) values ('$Email_id','$Password','$comfom_password','$gender','$phone_number')";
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
echo "phone_number should not be empty";
die();
}
}
else{
echo "gender should not be empty";
die();
}
}
else{
echo "coformpassword should not be empty";
die();
}
}
else{
echo "password should not be empty";
die();
}
}
else{
echo "email should not be empty";
die();
}



?>