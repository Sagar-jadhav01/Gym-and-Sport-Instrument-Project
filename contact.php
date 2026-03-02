<?php
$Name =Filter_input(INPUT_POST, 'Name');
$Email =Filter_input(INPUT_POST, 'Email');
$Phone =Filter_input(INPUT_POST, 'Phone');
$Subject =Filter_input(INPUT_POST, 'Subject');
$Message =Filter_input(INPUT_POST, 'Message');


if (!empty($Name)){
	if (!empty($Email)){
		if (!empty($Phone)){
			if (!empty($Subject)){
				if (!empty($Message)){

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
$sql = "INSERT INTO contact (Name,Email,Phone,Subject,Message) values ('$Name','$Email','$Phone','$Subject','$Message')";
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
echo "Message should not be empty";
die();
}
}
else{
echo "Subject should not be empty";
die();
}
}
else{
echo "Phone should not be empty";
die();
}
}
else{
echo "Email should not be empty";
die();
}
}
else{
echo "Name should not be empty";
die();
}



?>