<!-- add category code -->

      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Category Form</h4>
                  <p class="card-description">
                    Add Category Form
                  </p>
                  <form class="forms-sample" method="post" action="code.php" enctype="multipart/form-data">

                    <div class="form-group">
  <label for="exampleInputName1">Category Name</label>
  <input type="text" 
         name="cat_name" 
         class="form-control" 
         id="exampleInputName1" 
         placeholder="Name"
         required 
         pattern="[A-Za-z\s]+" 
         title="Only alphabets and spaces are allowed">
</div>

                    
                    <div class="form-group">
  <label>Category Image</label>
  <input type="file" name="img" class="file-upload-default d-none" id="fileInput">
  
  <div class="input-group col-xs-12">
    <input type="text" class="form-control file-upload-info" placeholder="Upload Image" readonly>
    <span class="input-group-append" name="cat_image">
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

                    
                    
                    <button type="submit" name="category" class="btn btn-primary mr-2">Submit</button>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='public.php?category'">
  Back
</button>

                  </form>
                </div>
              </div>
            </div>
                   <!-- content-wrapper ends -->