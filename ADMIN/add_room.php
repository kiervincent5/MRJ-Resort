<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

include_once '../FUNC/config.php';

// Handle form submission
if(isset($_POST['type']) && isset($_POST['price']) && isset($_POST['description'])){
    // Get User Inputs
    $type = $_POST['type'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $fileName = $_FILES['file']['name'];
    $fileSize = $_FILES['file']['size'];
    $tmpName = $_FILES['file']['tmp_name'];
    $error = $_FILES['file']['error'];

    if($error === 0){
        $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
        $img_ex_lc = strtolower($img_ex);
        $allowed_exs = array('jpg', 'jpeg', 'png', 'webp');
        
        if(in_array($img_ex_lc, $allowed_exs)){
            // Create UPLOADS directory if it doesn't exist
            if(!is_dir('UPLOADS')){
                mkdir('UPLOADS', 0755, true);
            }

            // Add "MRJ-" prefix to the file name
            $new_img_name = uniqid("MRJ-", true).'.'.$img_ex_lc;
            $img_upload_paths = 'UPLOADS/'.$new_img_name;
            
            if(move_uploaded_file($tmpName, $img_upload_paths)){
                // Prepare and execute the database insert
                $stmt = $conn->prepare("INSERT INTO `rooms_form` (`room_type`, `price`, `description`, `stars`, `image`) VALUES (?, ?, ?, ?, ?)");
                $stars = 5; // Default stars rating
                $stmt->bind_param("sdsis", $type, $price, $desc, $stars, $new_img_name);

                if($stmt->execute()){
                    $_SESSION['success'] = "Room added successfully!";
                    header('location: admin_add_delete.php');
                    exit();
                } else {
                    $error_msg = "Error: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error_msg = "Failed to upload the image.";
            }
        } else {
            $error_msg = "File type not allowed. Only JPG, JPEG, PNG, AND WEBP files are accepted.";
        }
    } else {
        $error_msg = "Error uploading the file. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Room</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <nav>
        <ul>
            <div class="container">
                <div class="content">
                    <h1><?php echo $_SESSION['admin_name']; ?></h1>
                </div>
            </div>
        </ul>
    </nav>

    <div class="box">
        <h1>Add New Room</h1>
        
        <?php if(isset($error_msg)): ?>
            <p style="color: var(--admin-danger); text-align: center; padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: var(--radius-md); margin-bottom: 1rem;">
                <?php echo $error_msg; ?>
            </p>
        <?php endif; ?>
        
        <form class="contain" method="post" enctype="multipart/form-data">
            <label for="type">Room Type</label>
            <input type="text" name="type" id="type" required placeholder="e.g., Standard, Deluxe, Suite">
            
            <label for="price">Price (PHP per night)</label>
            <input type="number" name="price" id="price" required placeholder="e.g., 1500">
            
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" required placeholder="Enter room description..." style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body); font-size: 1rem; margin-bottom: var(--spacing-md);"></textarea>
            
            <div class="form-group">
                <label for="image">Upload Room Image</label><br>
                <input type="file" id="image" name="file" required>
                <p style="font-size: 0.85rem; color: var(--gray-600); margin-top: 0.5rem;">Accepted formats: JPG, JPEG, PNG, WEBP</p>
            </div>
            
            <input type="submit" value="Add Room" name="submit">
            <br>
            <a href="admin_add_delete.php" class="btns">Cancel</a>
        </form>
    </div>
</body>
</html>
