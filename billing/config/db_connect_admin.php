<?php 
	$connect = mysqli_connect('localhost', 'root', '', 'billingdatabase');
	if (!$connect) {
		echo "Connection error: " . msqli_connect_error();
	}

 ?>
