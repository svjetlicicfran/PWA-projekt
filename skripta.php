<?php
include 'includes/header.html';


$databaseAddress = "localhost";
$databaseName = "projekt";
$databaseUsername = "root"; 
$databasePassword = "";

$conn = new mysqli($databaseAddress, $databaseUsername, $databasePassword, $databaseName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$title          = $_POST['title'];
$description    = $_POST['description'];
$content        = $_POST['content'];
$category       = $_POST['category'];
$hidden         = isset($_POST['hidden']) ? 1 : 0;
$categoryId     = '';


$imagePath = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $imageName = basename($_FILES['image']['name']);
    $uploadDir = 'assetes/images/';
    $imagePath = $uploadDir . $imageName;

    // Check if image already exists
    if (!file_exists($imagePath)) {
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            die("Image upload failed.");
        }
    }
    // If file exists, we just reuse the path

} else {
    die("No image uploaded.");
}

//// Get category ID from name
$stmt = $conn->prepare("SELECT id FROM Kategorija WHERE naziv = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();




if ($row = $result->fetch_assoc()) {
    $categoryId = $row['id'];
} else {
    die("Category not found.");
}


$insert = $conn->prepare("INSERT INTO Article (title, description, content, image_path, category_id, is_hidden) VALUES (?, ?, ?, ?, ?, ?)");
$insert->bind_param("ssssii", $title, $description, $content, $imagePath, $categoryId, $hidden);


?>



<div class="container">

    <div class="row my-4">

    <?php
        if ($insert->execute()) {
            echo ("<h1>Clanak uspjesno unesen</h1>");
        } else {
            echo "Error: " . $insert->error;
        }
        $conn->close();
        

    ?>

    </div>

    <div class="row my-4">
        <h1> <?php echo ("Title: ". $title . "<br>"); echo("Description: " . $description . "<br>"); echo("Kategorija: " . $category . "<br>"); echo("Image path: " . $imagePath . "<br>"); echo("Is hidden: " . $hidden . "<br>") ?> </h1>
    </div>

    <div class="row my-4">
        
        <img src=" <?php echo($imagePath) ?> " class="card-img-top" width="100%" height="500px">
        
    </div>


    <div class="row my-4">
        
        <p> 
            <?php
                echo($content)    
            ?>

        </p>
    
    </div>



</div>


<?php include 'includes/footer.html'; ?>