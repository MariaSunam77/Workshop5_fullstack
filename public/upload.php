


<?php include '../includes/header.php';?>

<form class="mid-section" method="POST" enctype="multipart/form-data">
    <label for="newname">Rename file (optional):</label>
    <input type="text" name="newname" id="newname" placeholder="Enter new filename">
    <input type="file" name="portfolio" accept=".pdf,.png,.jpg">
    <button type="submit" name="uploadbtn">Upload</button>
</form>

<?php
$serverMethod = $_SERVER['REQUEST_METHOD'];
$submitVal = isset($_POST['uploadbtn']);


try {
    if ($serverMethod == "POST" && $submitVal && isset($_FILES['portfolio'])) {
        $file = $_FILES['portfolio']; 
        $fileSize = $file['size'];
        $tmpName = $file['tmp_name'];

        //Checking file size
        if ($fileSize > 2 * 1024 * 1024) {
            throw new Exception("File size exceeded, max is 2MB.");
        }
        //file format

        $allowed = ['pdf','png','jpg','jpeg'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                throw new Exception("Invalid file format. Only PDF, PNG, JPG allowed.");
        }


        //Renaming files :
        $filename = str_replace(' ', '_', $file['name']);
        $filename = time() . '_' . $filename;

        $filename = $file['tmp_name'];
        $destination ='../uploads/' . strrev($file['name']);

        //existance of a folder
        if (!is_dir('../uploads/')) {
            throw new Exception("Uploads folder does not exist.");
        }

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new Exception("File upload failed. Check folder permissions.");
        }

        // Convert size to KB or MB for readability
        if ($fileSize >= 1024*1024) {
         $sizeText = round($fileSize/(1024*1024), 2) . " MB";
        } else {
        $sizeText = round($fileSize/1024, 2) . " KB";
        }

        echo "<h3 style='color:green;font-size: 15px;
    text-align: center;
    font-family:arial ;
    margin: 20px;'>File uploaded successfully: $filename (Size: $sizeText)</h3>";
        }
        } catch (Exception $e) {
        echo "<h3 style='color:red;'>{$e->getMessage()}</h3>";
    }
?>



<?php include '../includes/footer.php';?>
