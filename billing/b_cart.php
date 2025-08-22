<?php 

	include('config/db_connect_admin.php');

	$billno = '';

	if (isset($_GET['bill_no'])) {

		$billno = mysqli_real_escape_string($connect, $_GET['bill_no']);	
	}

	$model_id = $quantity = $amount = $bill_no = '';
	$errors = array('model_id' => '', 'quantity' => '', 'amount' => '', 'bill_no' => '');


	if (isset($_POST['add_more']) || isset($_POST['make_payment'])) {	
		if (empty($_POST['model_id'])) {
			$errors['model_id'] = 'Model_id is required <br />';
		} else {
			$model_id = $_POST['model_id'];
	        }

		}

		if (empty($_POST['quantity'])) {
			$errors['quantity'] = 'A quantity is required <br />';
		} else {
			$quantity = $_POST['quantity'];
		}

	

		if (array_filter($errors)) {
		} else {

			$model_id = mysqli_real_escape_string($connect, $_POST['model_id']);
			$quantity = mysqli_real_escape_string($connect, $_POST['quantity']);
			$bill_no = mysqli_real_escape_string($connect, $_GET['bill_no']);


			$sql0 = "SELECT pn.price FROM p_name pn, product p, cart c WHERE p.model_id = $model_id AND pn.name_id = p.name_id";

			$result0 = mysqli_query($connect, $sql0);

			$czip = mysqli_fetch_row($result0);

			$price = $czip[0];

			mysqli_free_result($result0);

			$amount = $price*$quantity;

			
			$sql = "INSERT INTO cart(model_id,quantity,amount,bill_no) VALUES('$model_id', '$quantity', '$amount', '$bill_no')";
			if (mysqli_query($connect, $sql)) {
				if (isset($_POST['add_more'])) {
					header("Location: b_cart.php?bill_no=$bill_no");
				} elseif (isset($_POST['make_payment'])) {
					header("Location: pay_payment.php?bill_no=$bill_no");

				}

			} else {
				echo 'query error: ' . mysqli_error($connect);
			}
		}

		mysqli_close($connect);

	

?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>

	<section class="container darkred-text">
		<h4 class="center">Add Items</h4>
		<form class="white" action="b_cart.php?bill_no=<?php echo htmlspecialchars($_GET['bill_no']); ?>" method="POST">

			<h5 class="center">Bill no : <?php echo htmlspecialchars($_GET['bill_no']); ?></h5>

			<label>Model Id</label>
			<input type="number" name="model_id" value="<?php echo htmlspecialchars($model_id) ?>">
			<div class="red-text"><?php echo $errors['model_id']; ?></div>

			<label>Quantity </label>
			<input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity) ?>">
			<div class="red-text"><?php echo $errors['quantity']; ?></div>			
			
			<div class="center">
				<input type="submit" name="add_more" value="Add more" class="btn brand z-depth-0">
				<input type="submit" name="make_payment" value="Make Payment" class="btn brand z-depth-0">
			</div>
		</form>
	</section>

	<?php include('templates/footer.php'); ?>

</html>