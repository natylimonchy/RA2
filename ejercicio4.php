<!DOCTYPE html>
<html>
<body>
   <?php
    if (isset($_FILES["fileToUpload"])) {
        $target_dir = "upload/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
    ?>
    <form method='POST' enctype="multipart/form-data">
        <h2>
            <input type="file" name="fileToUpload">
            <input type="submit" value="Enviar">
    </form>
</body>
</html>