<?php 
// database connection
include_once "connection.php";
?>

<div class="main-panel">        
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-body">

            <!-- Title and Add Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="card-title mb-0">Products Table</h4>
              <a href="public.php?addproduct" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Product
              </a>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table id="example" class="table table-bordered table-hover text-center align-middle" style="width:100%;">
                <thead class="table-purple text-white">
                  <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 25%;">Product Name</th>
                    <th style="width: 15%;">Stock Keeping Unit</th>
                    <th style="width: 15%;">Purchase Price</th>
                    <th style="width: 25%;">Sale Price</th>
                    <th style="width: 15%;">Quantity</th>
                    <th style="width: 15%;">Image</th>
                    <th style="width: 15%;">QR CODE</th>
                    <th style="width: 15%;">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $result = $connection->query("SELECT * FROM products ORDER BY product_id DESC");
                  if ($result && $result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td>" . $row['product_id'] . "</td>";
                          echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['sku']) . "</td>";
                          echo "<td>Rs. " . htmlspecialchars($row['purchase_price']) . "</td>";
                          echo "<td>Rs. " . htmlspecialchars($row['sale_price']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['quantity']) . "</td>";
                          

                          // product image
                          if (!empty($row['product_image'])) {
                              echo "<td>
                                <img src='img/products/" . htmlspecialchars($row['product_image']) . "'
                                     width='90' height='90' style='object-fit:cover; border-radius:8px;'>
                              </td>";
                          } else {
                              echo "<td><span class='text-muted'>No Image</span></td>";
                          }

                          if (!empty($row['qrcode'])) {
    echo "<td><img src='" . htmlspecialchars($row['qrcode']) . "' width='90'></td>";
} else {
    echo "<td><span class='text-muted'>No QR</span></td>";
}


                          echo "<td>
  <div class='btn-group'>
    <button class='btn btn-sm btn-warning editBtn' 
            data-id='" . $row['product_id'] . "' 
            data-name='" . htmlspecialchars($row['product_name']) . "' 
            data-sku='" . htmlspecialchars($row['sku']) . "' 
            data-purchase_price='" . htmlspecialchars($row['purchase_price']) . "' 
            data-sale_price='" . htmlspecialchars($row['sale_price']) . "' 
            data-quantity='" . htmlspecialchars($row['quantity']) . "' 
            data-image='" . htmlspecialchars($row['product_image']) . "'>
      <i class='bi bi-pencil-square'></i> Edit
    </button>

    <button class='btn btn-sm btn-danger deleteBtn' 
            data-id='" . $row['product_id'] . "'>
      <i class='bi bi-trash'></i> Delete
    </button>
  </div>
</td>";

                          echo "</tr>";
                      }
                  } else {
                      echo "<tr><td colspan='6'>No products found</td></tr>";
                  }
                  ?>
                </tbody>
              </table>


              <style>
  .table-purple {
    background-color: #6f42c1 !important;
    color: #fff !important;
  }
  .bg-purple { background-color: #6f42c1 !important; }
  .btn-purple { background-color: #6f42c1; border: none; }
  .btn-purple:hover { background-color: #5a32a3; }
  .border-purple { border-color: #6f42c1 !important; }
</style>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Product Modal -->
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
        <p>Are you sure you want to delete this <strong>product</strong>?</p>
      </div>

      <!-- Footer -->
      <div class="modal-footer d-flex justify-content-end gap-2">
        <form id="deleteForm" method="POST" action="code.php">
          <input type="hidden" name="id" id="deleteId">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cancel
          </button>
          <button type="submit" name="product_delete" class="btn btn-purple text-white">
            <i class="bi bi-check-circle me-1"></i> Yes, Delete
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
  // Product Delete Button Click
  document.querySelectorAll(".deleteBtn").forEach(btn => {
    btn.addEventListener("click", function() {
      let id = this.getAttribute("data-id");
      document.getElementById("deleteId").value = id;
      new bootstrap.Modal(document.getElementById("deleteModal")).show();
    });
  });
</script>



<!-- Edit Product Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border border-2 border-purple rounded-3 shadow">

      <!-- Header -->
      <div class="modal-header bg-purple text-white rounded-top-3">
        <h5 class="modal-title fw-bold" id="editModalLabel">
          <i class="bi bi-pencil-square me-2"></i> Edit Product
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <form id="editForm" method="POST" action="code.php" enctype="multipart/form-data">
          <input type="hidden" name="id" id="editId">

          <!-- Product Name -->
          <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="product_name" id="editName"
                   pattern="^[A-Za-z\s]+$" title="Only alphabets allowed" required>
          </div>

          <!-- SKU -->
          <div class="mb-3">
            <label class="form-label">Stock Keeping Unit</label>
            <input type="text" class="form-control" name="product_sku" id="editSku"
                   pattern="^[A-Za-z0-9\-]+$" title="Alphabets, numbers and dash allowed" required>
          </div>

          <!-- Purchase Price -->
          <div class="mb-3">
            <label class="form-label">Purchase Price</label>
            <input type="number" class="form-control" name="purchase_price" id="editPurchasePrice"
                   min="1" required>
          </div>

          <!-- Sale Price -->
          <div class="mb-3">
            <label class="form-label">Sale Price</label>
            <input type="number" class="form-control" name="sale_price" id="editSalePrice"
                   min="1" required>
          </div>

          <!-- Quantity -->
          <div class="mb-3">
            <label class="form-label">Product Quantity</label>
            <input type="number" class="form-control" name="product_quantity" id="editQuantity"
                   min="1" required>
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
            <input type="file" class="form-control" name="product_image" id="newImage"
                   accept=".jpg,.jpeg,.png">
          </div>

          <!-- Footer -->
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i> Cancel
            </button>
            <button type="submit" name="product_update" class="btn btn-purple text-white">
              <i class="bi bi-check-circle me-1"></i> Save Changes
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
 // Product Edit Button Click
 document.addEventListener("DOMContentLoaded", function () {
   document.querySelectorAll(".editBtn").forEach(button => {
     button.addEventListener("click", function () {
       document.getElementById("editId").value = this.dataset.id;
       document.getElementById("editName").value = this.dataset.name;
       document.getElementById("editSku").value = this.dataset.sku;
       document.getElementById("editPurchasePrice").value = this.dataset.purchase_price;
       document.getElementById("editSalePrice").value = this.dataset.sale_price;
       document.getElementById("editQuantity").value = this.dataset.quantity;

       const currentImage = document.getElementById("currentImage");
       currentImage.src = this.dataset.image ? "img/products/" + this.dataset.image : "";
       currentImage.alt = this.dataset.image ? "Product Image" : "No Image";

       new bootstrap.Modal(document.getElementById("editModal")).show();
     });
   });
 });

 // Live preview for new image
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



<!-- Bootstrap JS (important for cancel/close buttons to work) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">



        




        
