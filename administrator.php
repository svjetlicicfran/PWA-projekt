<?php
include 'includes/header.html';
include 'includes/db_connection.php';

$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($article_id <= 0) {
    echo "<div class='container my-5'><p>Invalid article ID.</p></div>";
    include 'includes/footer.html';
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $content = $_POST['content'] ?? '';

    $stmt = $conn->prepare("UPDATE Article SET title = ?, description = ?, content = ? WHERE id = ?");
    $stmt->bind_param("sssi", $title, $description, $content, $article_id);

    if ($stmt->execute()) {
        echo "<div class='container my-4 alert alert-success'>Article updated successfully.</div>";
    } else {
        echo "<div class='container my-4 alert alert-danger'>Failed to update article.</div>";
    }
}

// Fetch article
$stmt = $conn->prepare("SELECT title, description, content FROM Article WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container my-5'><p>Article not found.</p></div>";
    include 'includes/footer.html';
    exit;
}

$article = $result->fetch_assoc();

?>

<div class="container my-5">
    <h2>Edit Article</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="<?php echo htmlspecialchars($article['title']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <input name="description" class="form-control" value="<?php echo htmlspecialchars($article['description']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="8" required><?php echo htmlspecialchars($article['content']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save Changes</button>
    </form>
</div>

<?php include 'includes/footer.html'; ?>
