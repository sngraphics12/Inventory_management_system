<?php 
// database connection
include_once "connection.php";
?>


<!-- add product code -->

      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Product Form</h4>
                  <p class="card-description">
                    Add Product Form
                  </p>
                 <form class="forms-sample" method="post" action="code.php" enctype="multipart/form-data">

  <!-- Product Name -->
  <div class="form-group">
    <label for="proName">Product Name</label>
    <input type="text" 
           name="pro_name" 
           class="form-control" 
           id="proName" 
           placeholder="Name"
           required 
           pattern="^[A-Za-z\s]+$" 
           title="Only alphabets and spaces are allowed">
  </div>

  <!-- Category Dropdown -->
  <div class="form-group">
    <label for="exampleSelectCat">Select Category</label>
    <select name="choose_cat" class="form-control" id="exampleSelectCat" required>
      <option value="">-- Select Category --</option>
      <?php
      $catQuery = mysqli_query($connection,"select * from categories");
      foreach($catQuery as $catData){
          ?>
          <option value="<?php echo $catData['category_id']?>"><?php echo $catData['category_name']?></option>
          <?php
      }
      ?>
    </select>
  </div>

  <!-- Stock Keeping Unit -->
  <div class="form-group">
    <label for="stockUnit">Stock Keeping Unit</label>
    <input type="text" 
           name="stock_unit" 
           class="form-control" 
           id="stockUnit" 
           placeholder="Stock Keeping Unit"
           required 
           pattern="^[A-Za-z0-9\-]+$"
           title="Only letters, numbers, and dashes are allowed"
>
  </div>

  <!-- Purchase Price -->
  <div class="form-group">
    <label for="purchasePrice">Purchase Price</label>
    <input type="text" 
           name="purchase_price" 
           class="form-control" 
           id="purchasePrice" 
           placeholder="Purchase Price"
           required 
           pattern="^\d+(\.\d{1,2})?$" 
           title="Only numbers or decimals allowed (e.g. 100 or 100.50)">
  </div>

  <!-- Sale Price -->
  <div class="form-group">
    <label for="salePrice">Sale Price</label>
    <input type="text" 
           name="sale_price" 
           class="form-control" 
           id="salePrice" 
           placeholder="Sale Price"
           required 
           pattern="^\d+(\.\d{1,2})?$" 
           title="Only numbers or decimals allowed (e.g. 100 or 100.50)">
  </div>

  <!-- Quantity -->
  <div class="form-group">
    <label for="qty">Quantity</label>
    <input type="text" 
           name="qty" 
           class="form-control" 
           id="qty" 
           placeholder="Quantity"
           required 
           pattern="^[0-9]+$" 
           title="Only numbers are allowed">
  </div>

  <!-- Product Image -->
  <div class="form-group">
    <label>Product Image</label>
    <input type="file" name="pro_img" class="file-upload-default d-none" id="fileInput" required>
    
    <div class="input-group col-xs-12">
      <input type="text" class="form-control file-upload-info" placeholder="Upload Image" readonly>
      <span class="input-group-append" name="pro_img">
        <button class="file-upload-browse btn btn-primary" type="button" onclick="document.getElementById('fileInput').click()">Upload</button>
      </span>
    </div>
  </div>

  <script>
    const fileInput = document.getElementById('fileInput');
    const textInput = document.querySelector('.file-upload-info');

    fileInput.addEventListener('change', function(){
      if(this.files.length > 0){
        textInput.value = this.files[0].name;
      }
    });
  </script>

  <!-- Buttons -->
  <button type="submit" name="product" class="btn btn-primary mr-2">Submit</button>
  <button type="button" class="btn btn-primary" onclick="window.location.href='public.php?product'">Back</button>

</form>

                </div>
              </div>
            </div>
                   <!-- content-wrapper ends -->