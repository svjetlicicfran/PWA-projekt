<?php include 'includes/header.html'; ?>


<form action="skripta.php" method="POST" enctype="multipart/form-data" class="container mt-5">
  <div class="my-5">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" id="title" class="form-control" required>
  </div>
    <hr>


  <div class="my-5">
    <label for="description" class="form-label">Description</label>
    <input type="text" name="description" id="description" class="form-control" required>
  </div>
    <hr>

<div class="my-5">
      <label for="category" class="form-label">Category</label>
      <select name="category" id="category" class="form-select" required>
        <option value="" disabled selected>Select a category</option>
        <option value="Politics">Politics</option>
        <option value="Sport">Sports</option>
        <option value="Nature">Nature</option>
      </select> 
    </div>
    
    <hr>


    <div class="form-check my-4">
  <input class="form-check-input" type="checkbox" value="1" name="hidden" id="hidden">
  <label class="form-check-label" for="hidden">
    Mark article as hidden
  </label>
</div>


<hr>

  <div class="my-5">
    <label for="content" class="form-label">Content</label>
    <textarea name="content" id="content" rows="5" class="form-control" required></textarea>
  </div> <hr>



  <div class="my-5">
    <label for="image" class="form-label">Upload Image</label>
    <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
  </div>


  <button type="submit" class="btn btn-primary">Publish Article</button>
</form>





<?php include 'includes/footer.html'; ?>
