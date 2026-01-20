<?php
session_start();

// Authentication check
if(!isset($_SESSION['admin_name'])){
   header('location:../login.php');
   exit();
}

include_once '../FUNC/config.php';

$room = null;

// Fetch room details
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM rooms_form WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();
    $stmt->close();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])){
    $id = $_POST['id'];
    $room_type = $_POST['type'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Check if new image is uploaded
    if(isset($_FILES['file']) && $_FILES['file']['error'] === 0){
        $fileName = $_FILES['file']['name'];
        $tmpName = $_FILES['file']['tmp_name'];
        
        $img_ex = pathinfo($fileName, PATHINFO_EXTENSION);
        $img_ex_lc = strtolower($img_ex);
        $allowed_exs = array('jpg', 'jpeg', 'png', 'webp');
        
        if(in_array($img_ex_lc, $allowed_exs)){
            $new_img_name = uniqid("MRJ-", true).'.'.$img_ex_lc;
            $img_upload_path = 'UPLOADS/'.$new_img_name;
            
            if(move_uploaded_file($tmpName, $img_upload_path)){
                // Update with new image
                $stmt = $conn->prepare("UPDATE rooms_form SET room_type = ?, price = ?, description = ?, image = ? WHERE id = ?");
                $stmt->bind_param("sissi", $room_type, $price, $description, $new_img_name, $id);
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, and WEBP allowed.";
        }
    } else {
        // Update without changing image
        $stmt = $conn->prepare("UPDATE rooms_form SET room_type = ?, price = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sisi", $room_type, $price, $description, $id);
    }
    
    if(!isset($error) && $stmt->execute()){
        $_SESSION['success'] = "Room updated successfully!";
        header('location: admin_add_delete.php');
        exit();
    } elseif(!isset($error)) {
        $error = "Error updating room: " . $conn->error;
    }
    
    if(isset($stmt)) $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room</title>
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
        <h1>Edit Room</h1>
        
        <?php if(isset($error)): ?>
            <p style="color: var(--admin-danger); text-align: center; padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: var(--radius-md); margin-bottom: 1rem;">
                <?php echo $error; ?>
            </p>
        <?php endif; ?>
        
        <?php if($room): ?>
            <form class="contain" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $room['id']; ?>">
                
                <label for="type">Room Type</label>
                <input type="text" name="type" id="type" value="<?php echo htmlspecialchars($room['room_type']); ?>" required>
                
                <label for="price">Price (PHP per night)</label>
                <input type="number" name="price" id="price" value="<?php echo $room['price']; ?>" required>
                
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4" style="width: 100%; padding: 0.75rem; border: 2px solid var(--gray-300); border-radius: var(--radius-md); font-family: var(--font-body); font-size: 1rem; margin-bottom: var(--spacing-md);" required><?php echo htmlspecialchars($room['description']); ?></textarea>
                
                <div style="margin-bottom: var(--spacing-md);">
                    <label>Current Image</label><br>
                    <img src="UPLOADS/<?php echo $room['image']; ?>" alt="Room Image" style="max-width: 300px; border-radius: var(--radius-md); margin-top: 0.5rem;">
                </div>
                
                <div class="form-group">
                    <label for="image">Upload New Image (optional)</label><br>
                    <input type="file" id="image" name="file">
                    <p style="font-size: 0.85rem; color: var(--gray-600); margin-top: 0.5rem;">Leave empty to keep current image</p>
                </div>
                
                <input type="submit" name="update" value="Update Room">
                <br>
                <a href="admin_add_delete.php" class="btns">Cancel</a>
            </form>
        <?php else: ?>
            <p style="text-align: center; color: var(--admin-danger);">Room not found.</p>
            <a href="admin_add_delete.php" class="btns" style="display: block; text-align: center; margin-top: 1rem;">Back to Rooms</a>
        <?php endif; ?>
    </div>
</body>
</html>
