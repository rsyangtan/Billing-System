<?php include('login/dbcon.php'); ?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="login/style.css">
</head>
<body>
<div class="form-wrapper">
  
  <form action="index_login.php" method="post">
    <h3>Login here</h3>
	
    <div class="form-item">
		<input type="text" name="user" required="required" placeholder="Username" autofocus required></input>
    </div>
    
    <div class="form-item">
		<input type="password" name="pass" required="required" placeholder="Password" required></input>
    </div>
    
    <div class="button-panel">
		<input type="submit" class="button" title="Log In" name="login" value="Login"></input>
    </div>
  </form>
</div>

</body>
</html>