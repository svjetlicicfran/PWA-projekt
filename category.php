<?php 
include 'includes/header.html'; 
    
    include 'includes/db_connection.php';

    $categoryID = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($categoryID <= 0) {
        echo "<div class='container my-5'><p>Invalid category ID.</p></div>";
        include 'includes/footer.html';
        exit;
    }

    $categoryQuery = "SELECT id, naziv FROM Kategorija WHERE id = $categoryID";
    $category = $conn->query($categoryQuery);

    if($category->num_rows === 0){
        echo "<div class='container my-5'><p>Category not found.</p></div>";
        include 'includes/footer.html';
        exit;
    }


    $category = $category->fetch_assoc();

?>




<div class="container my-5 border">
    <div class="row my-3">

        <h1>
            <?php echo htmlspecialchars($category['naziv']); ?>
        </h1> 

    </div>

     <?php

        $stmt = $conn->prepare("SELECT id, title, description, image_path FROM Article WHERE category_id = ?");
        $stmt->bind_param("i", $category['id']);
        $stmt->execute();
        $articles = $stmt->get_result();

        if ($articles->num_rows == 0){
          echo ("<p class=\"text-muted my-5\">No articles in this category.</p>");
        }

        //var_dump($articles)

    ?>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
      <?php while ($article = $articles->fetch_assoc()): ?>
        <div class="col">
          <div class="card h-100">
            <img src="<?php echo htmlspecialchars($article['image_path']); ?>" class="card-img-top" style="height: 250px; object-fit: cover;" alt="Article image">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h5>
              <p class="card-text"><?php echo htmlspecialchars(substr($article['description'], 0, 100)); ?>...</p>
            </div>
            <div class="card-footer">
              <a href="clanak.php?id=<?php echo $article['id']; ?>" class="btn btn-primary w-100">Read more</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    



</div>







<?php include 'includes/footer.html'; ?>
