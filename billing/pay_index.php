<?php 

	include('config/db_connect_admin.php');
	$pay_sql = 'SELECT customer_id, name FROM customer ORDER BY customer_id';
	$pay_result = mysqli_query($connect, $pay_sql);
	$payment = mysqli_fetch_all($pay_result, MYSQLI_ASSOC);
	mysqli_free_result($pay_result);
	mysqli_close($connect);
?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>

	<h4 class="center darkred-text">Customers</h4>
	<div class="container">
		<div class="row">
			<?php foreach ($payment as $pmt): ?>
				<div class="col s6 md3">
					<div class="card z-depth-0">
						<div class="card-content center">

							<h6><?php echo htmlspecialchars($pmt['customer_id']); ?></h6>
							<p>Name: <?php echo htmlspecialchars($pmt['name']); ?></p>
							
						</div>
						<div class="card-action right-align">
							<a class="brand-text" href="pay_details1.php?id=<?php echo $pmt['customer_id']?>">more info</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php include('templates/footer.php'); ?>

</html>