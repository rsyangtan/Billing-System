<?php 

	include('config/db_connect_admin.php');

	$customer_id =  '';
	$errors = array('customer_id' => '');

	if (isset($_POST['submit'])) {

		if (empty($_POST['customer_id'])) {
			$errors['customer_id'] = 'A Customer_id is required. <br />';
		} else {
			$customer_id = $_POST['customer_id'];
            $p_sql = "SELECT customer_id FROM customer WHERE customer_id = $customer_id";
			$result = mysqli_query($connect, $p_sql);
			$cid = mysqli_fetch_row($result);
			$p_cid = $cid[0];
			mysqli_free_result($result);
			if ($customer_id != $p_cid) {
				$errors['customer_id'] = "Customer bearing customer id: $customer_id does not exit, Please add the customer first.";
			}		
		}

		if (array_filter($errors)) {

		} else {

			$customer = mysqli_real_escape_string($connect, $_POST['customer_id']);
			$sql = "INSERT INTO billing_counter(customer_id) VALUE ('$customer')";
			if (!mysqli_query($connect, $sql)) {
				echo 'query error: ' . mysqli_error($connect);
			}

			date_default_timezone_set('Asia/Calcutta');
			$date1 = date("Y-m-d");


			$sql1 = "SELECT bill_no FROM billing_counter WHERE bdate LIKE '$date1%' AND customer_id = $customer ";
			$result1 = mysqli_query($connect, $sql1);
			$cid1 = mysqli_fetch_row($result1);
			$p_cid1 = $cid1[0];

			mysqli_free_result($result1);
			header("Location: b_cart.php?bill_no=$p_cid1&c_id=$customer");
		}

		mysqli_close($connect);
	}
?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>

	<section class="container darkred-text">
		<h4 class="center">Billing</h4>
		<form class="white" action="b_bill.php" method="POST">
			
			<label>Customer_id: </label>
			<input type="number" name="customer_id" value="<?php echo htmlspecialchars($customer_id) ?>">
			<div class="red-text"><?php echo $errors['customer_id']; ?></div>
			<div class="center">
				<input type="submit" name="submit" value="submit" class="btn brand z-depth-0">
			</div>
		</form>
	</section>

	<?php include('templates/footer.php'); ?>
</html>