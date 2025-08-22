<?php 
    include('config/db_connect_admin.php');
    $name = $type = $price = $quantity = $category = '';
    $errors = array('name' => '', 'type' => '', 'price' => '', 'quantity' => '', 'category' => '');

    // Check form is submitted for update
    if (isset($_POST['update'])) {
    
        // Validate name
        if (empty($_POST['name'])) {
            $errors['name'] = 'Name is required <br />';
        } else {
            $name = $_POST['name'];
            if (!preg_match('/^[a-zA-Z0-9\s]+$/', $name)) {
                $errors['name'] = "Name should contain letters, numbers, and spaces only.";
            }
        }

        // Validate type
        if (empty($_POST['type'])) {
            $errors['type'] = 'A type is required <br />';
        } else {
            $type = $_POST['type'];
            if (!preg_match('/^[a-zA-Z\s]+$/', $type)) {
                $errors['type'] = "Type should contain letters and spaces only.";
            }
        }

        // Validate category
        if (empty($_POST['category'])) {
            $errors['category'] = 'Category is required <br />';
        } else {
            $category = $_POST['category'];
            if (!preg_match('/^[a-zA-Z0-9\s]+$/', $category)) {
                $errors['category'] = "Category should contain letters, numbers, and spaces only.";
            }
        }

        // Validate price
        if (empty($_POST['price'])) {
            $errors['price'] = 'Price is required <br />';
        } else {
            $price = $_POST['price'];
        }

        // Validate quantity
        if (empty($_POST['quantity'])) {
            $errors['quantity'] = 'Quantity is required <br />';
        } else {
            $quantity = $_POST['quantity'];
        }

        // Check  validation errors
        if (!array_filter($errors)) {
            $name = mysqli_real_escape_string($connect, $_POST['name']);
            $type = mysqli_real_escape_string($connect, $_POST['type']);
            $category = mysqli_real_escape_string($connect, $_POST['category']);
            $price = mysqli_real_escape_string($connect, $_POST['price']);
            $quantity = mysqli_real_escape_string($connect, $_POST['quantity']);
            $product_id = mysqli_real_escape_string($connect, $_POST['product_id']);

            $sql = "UPDATE p_name n
                    JOIN product p ON p.name_id = n.name_id
                    JOIN product_shelves ps ON p.type = ps.type
                    SET n.name = '$name', n.price = '$price', n.quantity = '$quantity',
                        ps.type = '$type', ps.category = '$category'
                    WHERE p.model_id = '$product_id'";

            if (mysqli_query($connect, $sql)) {
                header('Location: p_index.php');
            } else {
                echo 'Query error: ' . mysqli_error($connect);
            }
        }
    }

    if (isset($_POST['delete'])) {
        $id_to_delete = mysqli_real_escape_string($connect, $_POST['product_id']);
        $sql = "DELETE FROM product WHERE model_id = $id_to_delete";

        if (mysqli_query($connect, $sql)) {
            header('Location: p_index.php');
        } else {
            echo 'query error: ' . mysqli_error($connect);
        }
    }

    if (isset($_GET['id'])) {
        $product_id = mysqli_real_escape_string($connect, $_GET['id']);
        $sql = "SELECT p.model_id, n.name, n.price, n.quantity, ps.type, ps.category
                FROM product p
                JOIN p_name n ON p.name_id = n.name_id
                JOIN product_shelves ps ON p.type = ps.type
                WHERE p.model_id = '$product_id'";

        $result = mysqli_query($connect, $sql);
        $product = mysqli_fetch_assoc($result);
        mysqli_free_result($result);

        $name = $product['name'];
        $type = $product['type'];
        $category = $product['category'];
        $price = $product['price'];
        $quantity = $product['quantity'];
    }

?>

<!DOCTYPE html>
<html>
    
    <?php include('templates/header.php'); ?>

    <section class="container darkred-text">
        <h4 class="center">Edit Product</h4>
        <form class="white" action="p_details.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id) ?>">

            <label>Name </label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name) ?>">
            <div class="red-text"><?php echo $errors['name']; ?></div>
            <label>Type: </label>
            <input type="text" name="type" value="<?php echo htmlspecialchars($type) ?>">
            <div class="red-text"><?php echo $errors['type']; ?></div>
            <label>Category: </label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($category) ?>">
            <div class="red-text"><?php echo $errors['category']; ?></div>
            <label>Price (in Rs. only)</label>
            <input type="number" name="price" value="<?php echo htmlspecialchars($price) ?>">
            <div class="red-text"><?php echo $errors['price']; ?></div>
            <label>Quantity </label>
            <input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity) ?>">
            <div class="red-text"><?php echo $errors['quantity']; ?></div>
            
            <div class="center">
                <input type="submit" name="update" value="Update" class="btn brand z-depth-0">
                <input type="submit" name="delete" value="Delete" class="btn brand z-depth-0 red">
            </div>
        </form>
    </section>

    <?php include('templates/footer.php'); ?>

</html>
