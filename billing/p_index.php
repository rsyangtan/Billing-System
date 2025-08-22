<?php 
	include('config/db_connect_admin.php');
	$p_sql = 'SELECT p.model_id, n.name, p.type  FROM product p, p_name n WHERE n.name_id = p.name_id ORDER BY p.model_id';
	$p_result = mysqli_query($connect, $p_sql);
	$product = mysqli_fetch_all($p_result, MYSQLI_ASSOC);
	mysqli_free_result($p_result);
	mysqli_close($connect);
?>

<!DOCTYPE html>
<html>
	
	<?php include('templates/header.php'); ?>
    <table>
		<tr>
	<h4 class="center darkred-text">Products</h4>
</tr>
	<div class="container">
		<div class="row">
			<?php foreach ($product as $pdt): ?>
				<div class="col s6 md3">
					<div class="card z-depth-0">
						<div class="card-content center">
							<h6><?php echo htmlspecialchars($pdt['model_id']); ?></h6>
							<div><?php echo htmlspecialchars($pdt['name']); ?></div>
							<div>Type: <?php echo htmlspecialchars($pdt['type']); ?></div>
						</div>
						<div class="card-action right-align">
							<a class="brand-text" href="p_details.php?id=<?php echo $pdt['model_id']?>">more info</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php include('templates/footer.php'); ?>
	</table>

</html>