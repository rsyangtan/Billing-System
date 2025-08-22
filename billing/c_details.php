<?php 
include('config/db_connect_admin.php');
$name = $email = $phone_no = $zipcode = '';
$errors = array('name' => '', 'email' => '', 'phone_no' => '', 'zipcode' => '');

// Check if the form is submitted for update
if (isset($_POST['update'])) {

    // Validate name
    if (empty($_POST['name'])) {
        $errors['name'] = 'Name is required <br />';
    } else {
        $name = $_POST['name'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
            $errors['name'] = "Name should be letters and spaces only.";
        }
    }

    // Validate email
    if (empty($_POST['email'])) {
        $errors['email'] = 'Email is required <br />';
    } else {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email must be a valid email address';
        }
    }

    // Validate phone number
    if (empty($_POST['phone_no'])) {
        $errors['phone_no'] = 'Phone number is required <br />';
    } else {
        $phone_no = $_POST['phone_no'];
        if (!preg_match('/^[0-9]{10}$/', $phone_no)) {
            $errors['phone_no'] = 'Phone number must be a valid 10-digit number';
        }
    }

    // Validate zipcode
    if (empty($_POST['zipcode'])) {
        $errors['zipcode'] = 'Zipcode is required <br />';
    } else {
        $zipcode = $_POST['zipcode'];
        if (!preg_match('/^[0-9]{5,6}$/', $zipcode)) {
            $errors['zipcode'] = 'Zipcode must be a valid 5 or 6 digit number';
        }
    }

    // Check validation errors
    if (!array_filter($errors)) {
        $name = mysqli_real_escape_string($connect, $_POST['name']);
        $email = mysqli_real_escape_string($connect, $_POST['email']);
        $phone_no = mysqli_real_escape_string($connect, $_POST['phone_no']);
        $zipcode = mysqli_real_escape_string($connect, $_POST['zipcode']);
        $customer_id = mysqli_real_escape_string($connect, $_POST['customer_id']);
        $sql = "UPDATE customer SET name='$name', email='$email', phone_no='$phone_no', zipcode='$zipcode' WHERE customer_id='$customer_id'";
        if (mysqli_query($connect, $sql)) {
            header('Location: c_index.php');
            exit;
        } else {
            echo 'Query error: ' . mysqli_error($connect);
        }
    }
}

// Check form is submitted for delete
if (isset($_POST['delete'])) {
    $id_to_delete = mysqli_real_escape_string($connect, $_POST['customer_id']);

    $sql = "DELETE FROM customer WHERE customer_id = $id_to_delete";

    if (mysqli_query($connect, $sql)) {
        header('Location: c_index.php');
        exit;
    } else {
        echo 'Query error: ' . mysqli_error($connect);
    }
}

if (isset($_GET['id'])) {
    $customer_id = mysqli_real_escape_string($connect, $_GET['id']);
    $sql = "SELECT c.customer_id, c.name, c.email, c.phone_no, c.zipcode 
            FROM customer c 
            WHERE c.customer_id = $customer_id";

    $result = mysqli_query($connect, $sql);
    $customer = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html>

<?php include('templates/header.php'); ?>

<section class="container  darkslategray-text">
    <h4 class ="center">Edit Customer</h4>
        <form  class="white"action="c_details.php" method="POST">
            <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer['customer_id']); ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>">
            <div class="red-text"><?php echo $errors['name']; ?></div>
            <label>Email</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">
            <div class="red-text"><?php echo $errors['email']; ?></div>
            <label>Phone Number</label>
            <input type="text" name="phone_no" value="<?php echo htmlspecialchars($customer['phone_no']); ?>">
            <div class="red-text"><?php echo $errors['phone_no']; ?></div>
            <label>Zipcode</label>
            <input type="text" name="zipcode" value="<?php echo htmlspecialchars($customer['zipcode']); ?>">
            <div class="red-text"><?php echo $errors['zipcode']; ?></div>

            <div class="center">
                <input type="submit" name="update" value="Update" class="btn brand z-depth-0">
                <input type="submit" name="delete" value="Delete" class="btn brand z-depth-0 red">
            </div>
        </form>
	</section>

<?php include('templates/footer.php'); ?>

</html>
