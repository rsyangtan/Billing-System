<?php 
	include('config/db_connect_admin.php');
	$c_sql = 'SELECT customer_id, name, email  FROM customer ORDER BY customer_id';
	$c_result = mysqli_query($connect, $c_sql);
	$customer = mysqli_fetch_all($c_result, MYSQLI_ASSOC);
	mysqli_free_result($c_result);
	mysqli_close($connect);
?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>

	<h4 class="center darkred-text">Customers</h4>
	<div class="container">
		<div class="row">
			<?php foreach ($customer as $cust): ?>
				<div class="col s6 md3">
					<div class="card z-depth-0">
						<div class="card-content center">
							<h6><?php echo htmlspecialchars($cust['customer_id']); ?></h6>
							<div><?php echo htmlspecialchars($cust['name']); ?></div>
							<div><?php echo htmlspecialchars($cust['email']); ?></div>
						</div>
						<div class="card-action right-align">
							<a class="brand-text" href="c_details.php?id=<?php echo $cust['customer_id']?>">more info</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
			
		</div>
	</div>

	<?php include('templates/footer.php'); ?>

</html>