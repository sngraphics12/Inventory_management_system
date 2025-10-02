<!-- view category code -->
            <?php 
// databse connection
include_once "connection.php";

?>
      
      
      
      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        
        <div class="table-responsive">
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        
        <!-- Title and Add Button Row -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title mb-0">Categories Table</h4>
          <a href="public.php?addcategory" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Category
          </a>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table id="example" class="table table-bordered table-hover text-center align-middle" style="width:100%;">
            <thead class="table-purple text-white">
              <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 30%;">Category Name</th>
                <th style="width: 35%;">Image</th>
                <th style="width: 30%;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $result = $connection->query("SELECT * FROM categories ORDER BY category_id DESC");
              if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                      echo "<tr>";
                      echo "<td>" . $row['category_id'] . "</td>";
                      echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";

                      // image show
                      if (!empty($row['category_image'])) {
                          echo "<td>
                            <img src='img/categories/" . htmlspecialchars($row['category_image']) . "'
                                 width='90' height='90' style='object-fit:cover; border-radius:8px;'>
                          </td>";
                      } else {
                          echo "<td><span class='text-muted'>No Image</span></td>";
                      }

                      // actions
                      echo "<td>
                        <div class='btn-group'>
                          <button class='btn btn-sm btn-warning editBtn' 
        data-id='" . $row['category_id'] . "' 
        data-name='" . htmlspecialchars($row['category_name']) . "' 
        data-image='" . htmlspecialchars($row['category_image']) . "'>
  <i class='bi bi-pencil-square'></i> Edit
</button>

                          <button class='btn btn-sm btn-danger deleteBtn' 
                                  data-id='" . $row['category_id'] . "'>
                            <i class='bi bi-trash'></i> Delete
                          </button>
                        </div>
                      </td>";
                      echo "</tr>";
                  }
              } else {
                  echo "<tr><td colspan='4'>No categories found</td></tr>";
              }
              ?>
            </tbody>
          </table>

          <!-- Purple theme for table header -->
<style>
  .table-purple {
    background-color: #6f42c1 !important;
  }
</style>
        </div>

      </div>
    </div>
  </div>
</div>


<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border border-2 border-purple rounded-3 shadow">

      <!-- Header -->
      <div class="modal-header bg-purple text-white rounded-top-3">
        <h5 class="modal-title fw-bold" id="deleteModalLabel">
          <i class="bi bi-trash me-2"></i> Confirm Delete
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body text-center">
        <p>Are you sure you want to delete this category?</p>
      </div>

      <!-- Footer -->
      <div class="modal-footer d-flex justify-content-end gap-2">
        <form id="deleteForm" method="POST" action="code.php">
          <input type="hidden" name="id" id="deleteId">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </button>
          <button type="submit" name="delete" class="btn btn-purple text-white">
            <i class="bi bi-check-circle me-1"></i> Yes, Delete
          </button>
        </form>
      </div>

    </div>
  </div>
</div>


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border border-2 border-purple rounded-3 shadow">

      <!-- Header -->
      <div class="modal-header bg-purple text-white rounded-top-3">
        <h5 class="modal-title fw-bold" id="editModalLabel">
          <i class="bi bi-pencil-square me-2"></i> Edit Category
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <form id="editForm" method="POST" action="code.php" enctype="multipart/form-data">
          <input type="hidden" name="id" id="editId">

          <!-- Category Name -->
<div class="mb-3">
  <label class="form-label">Category Name</label>
  <input type="text" 
         class="form-control" 
         name="category_name" 
         id="editName" 
         required
         pattern="[A-Za-z ]+" 
         title="Only alphabets and spaces are allowed">
</div>


          <!-- Current Image Preview -->
          <div class="mb-3 text-center">
            <label class="form-label d-block">Current Image</label>
            <img id="currentImage" src="" alt="No Image" 
                 class="img-thumbnail mb-2" 
                 style="max-width:120px; max-height:120px; object-fit:cover; border-radius:8px;">
          </div>

          <!-- Upload New Image -->
          <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file" class="form-control" name="category_image" id="newImage">
          </div>

          <!-- Footer -->
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i> Cancel
            </button>
            <button type="submit" name="update" class="btn btn-purple text-white">
              <i class="bi bi-check-circle me-1"></i> Save Changes
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>


<!-- Purple Theme -->
<style>
  .bg-purple { background-color: #6f42c1 !important; }
  .btn-purple { background-color: #6f42c1; border: none; }
  .btn-purple:hover { background-color: #5a32a3; }
  .border-purple { border-color: #6f42c1 !important; }
</style>


<!-- Bootstrap JS (important for cancel/close buttons to work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
  // Delete Button Click
  document.querySelectorAll(".deleteBtn").forEach(btn => {
    btn.addEventListener("click", function() {
      let id = this.getAttribute("data-id");
      document.getElementById("deleteId").value = id;
      new bootstrap.Modal(document.getElementById("deleteModal")).show();
    });
  });

  // Edit Button Click
  document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", function() {
      let id = this.getAttribute("data-id");
      let name = this.getAttribute("data-name");
      let image = this.getAttribute("data-image"); 

      document.getElementById("editId").value = id;
      document.getElementById("editName").value = name;

      // Show current image
      let imgTag = document.getElementById("currentImage");
      if (image && image.trim() !== "") {
        imgTag.src = "img/categories/" + image;
      } else {
        imgTag.src = "https://via.placeholder.com/120x120?text=No+Image";
      }

      document.getElementById("newImage").value = "";

      new bootstrap.Modal(document.getElementById("editModal")).show();
    });
  });

  // Live preview of newly selected image
  document.getElementById("newImage").addEventListener("change", function(e) {
    if (e.target.files && e.target.files[0]) {
      let reader = new FileReader();
      reader.onload = function(ev) {
        document.getElementById("currentImage").src = ev.target.result;
      };
      reader.readAsDataURL(e.target.files[0]);
    }
  });
</script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">





        




        