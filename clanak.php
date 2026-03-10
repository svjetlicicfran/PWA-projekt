<?php
include 'includes/header.html';

include 'includes/db_connection.php';

$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($article_id <= 0) {
    echo "<div class='container my-5'><p>Invalid article ID.</p></div>";
    include 'includes/footer.html';
    exit;
}

$stmt = $conn->prepare("SELECT title, content, image_path FROM Article WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 0) {
    echo "<div class='container my-5'><p>Article not found or is hidden.</p></div>";
    include 'includes/footer.html';
    exit;
}

$article = $result->fetch_assoc();

?>

<div class="container">
    <div class="row my-4">
        <div class="col-6">
            <h1><?php echo htmlspecialchars($article['title']); ?></h1>
        </div>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['is_admin']): ?>


        <div class="col-2">
            <h1>
                <a href="administrator.php?id=<?php echo $article_id; ?>" class="btn btn-primary w-100">Edit</a>
            </h1>
        </div>

        <?php elseif(!isset($_SESSION['user'])):?>

        <div class="col-2">
            <h1>
                <a href="login.php?id=<?php echo $article_id; ?>" class="btn btn-primary w-100">Login to edit</a>
            </h1>
        </div>

        <?php elseif(isset($_SESSION['user']) && !$_SESSION['user']['is_admin']):?>

        <div class="col-2">
            <h1>
                <a href="#" class="btn btn-primary w-100">No admin rights</a>
            </h1>
        </div>



        <?php endif; ?>


    </div>

    <div class="row my-4">
        <img src="<?php echo htmlspecialchars($article['image_path']); ?>" class="card-img-top" style="width: 100%; height: 500px; object-fit: cover;" alt="Article image">
    </div>

    <div class="row my-4">
        <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
    </div>
</div>


<?php include 'includes/footer.html'; ?>
