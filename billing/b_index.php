<?php 

	include('config/db_connect_admin.php');
	$b_sql = 'SELECT b.bill_no, c.name, b.bdate  FROM customer c, billing_counter b WHERE c.customer_id = b.customer_id ORDER BY b.bill_no';
	$b_result = mysqli_query($connect, $b_sql);
	$bill = mysqli_fetch_all($b_result, MYSQLI_ASSOC);
	mysqli_free_result($b_result);
	mysqli_close($connect);

?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>

	<h4 class="center darkred-text">Bills</h4>
	<div class="container">
		<div class="row">
			<?php foreach ($bill as $bil): ?>
				<div class="col s6 md3">
					<div class="card z-depth-0">
						<div class="card-content center">
							<h6><?php echo htmlspecialchars($bil['bill_no']); ?></h6>
							<div>Name: <?php echo htmlspecialchars($bil['name']); ?></div>
							<div>Paid on: <?php echo date($bil['bdate']); ?></div>
						</div>
						<div class="card-action right-align">
							<a class="brand-text" href="b_details.php?id=<?php echo $bil['bill_no']?>">more info</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
			
		</div>
	</div>

	<?php include('templates/footer.php'); ?>

</html>