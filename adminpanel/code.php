<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- sweet alert library link -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- sweet alert library link -->
</body>
</html>

<?php 
// DATABASE CONNECTION

include_once "connection.php";

// ADD CATEGORY CODE

if(isset($_POST['category'])){
    $cat_name= $_POST['cat_name'];

    // file uploading code
    $file_name = $_FILES['img']['name'];
    $file_size = $_FILES['img']['size'];   //bytes
    $file_tmp_name = $_FILES['img']['tmp_name'];
    $file_type = pathinfo($file_name,PATHINFO_EXTENSION);

    $destination="img/categories/".$file_name;

    if($file_size <= 5000000){

        if($file_type == "jpg" || $file_type == "jpeg" || $file_type == "png" ){

            if(move_uploaded_file($file_tmp_name,$destination)){

                $query = mysqli_query($connection,"INSERT INTO categories 
                (category_name,category_image) 
                VALUES ('$cat_name','$file_name')");
        
                if($query){
                    echo "<script> 
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Category added successfully'
                    }).then(() => {
                        window.location.assign('public.php?category');
                    });
                    </script>";
                }
            }
            else{
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Image not uploaded'
                }).then(() => {
                    window.location.assign('public.php?addcategory');
                });
                </script>";
            }
        }
        else{
            echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Invalid File',
                text: 'File type must be jpg, jpeg or png'
            }).then(() => {
                window.location.assign('public.php?addcategory');
            });
            </script>";
        }
       
    }
    else{
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'File Too Large',
            text: 'File size must be 5MB or less'
        }).then(() => {
            window.location.assign('public.php?addcategory');
        });
        </script>";
    }
}



// CATEGORY DELETE CODE 

if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);

    if ($connection->query("DELETE FROM categories WHERE category_id=$id")) {
        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Category deleted successfully!'
            }).then(() => {
                window.location.href = 'public.php?category'; // same page reload
            });
        }
        </script>";
    } else {
        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error while deleting category!'
            }).then(() => {
                window.location.href = 'public.php?category';
            });
        }
        </script>";
    }
}



// CATEGORY UPDATE CODE


if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['category_name']);

    // Image Upload
    if (!empty($_FILES['category_image']['name'])) {
        $file_name = $_FILES['category_image']['name'];
        $file_size = $_FILES['category_image']['size'];
        $file_tmp = $_FILES['category_image']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validation: File type & size
        if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
            if ($file_size <= 5000000) { // 5MB
                $image = basename($file_name);
                move_uploaded_file($file_tmp, "img/categories/" . $image);

                $connection->query("UPDATE categories 
                    SET category_name='$name', category_image='$image' 
                    WHERE category_id=$id");

                echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Category updated successfully!'
                    }).then(() => {
                        window.location.href='public.php?category';
                    });
                }
                </script>";
            } else {
                echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Image must be 5MB or less.'
                    }).then(() => {
                        window.location.href='public.php?category';
                    });
                }
                </script>";
            }
        } else {
            echo "<script>
            window.onload = function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid File',
                    text: 'Only JPG, JPEG, and PNG are allowed.'
                }).then(() => {
                    window.location.href='public.php?category';
                });
            }
            </script>";
        }
    } else {
        // Only update name
        $connection->query("UPDATE categories SET category_name='$name' WHERE category_id=$id");

        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Category updated successfully!'
            }).then(() => {
                window.location.href='public.php?category';
            });
        }
        </script>";
    }
}



// ADD PRODUCT CODE
if(isset($_POST['product'])){
    $choose_cat= $_POST['choose_cat'];
    $pro_name= $_POST['pro_name'];
    $stock_unit= $_POST['stock_unit'];
    $purchase_price= $_POST['purchase_price'];
    $sale_price= $_POST['sale_price'];
    $pro_qty= $_POST['qty'];

    // file uploading code
    $file_name = $_FILES['pro_img']['name'];
    $file_size = $_FILES['pro_img']['size'];
    $file_tmp_name = $_FILES['pro_img']['tmp_name'];
    $file_type = pathinfo($file_name,PATHINFO_EXTENSION);

    $destination="img/products/".$file_name;

    if($file_size <= 5000000){

        if($file_type == "jpg" || $file_type == "jpeg" || $file_type == "png" ){

            if(move_uploaded_file($file_tmp_name,$destination)){

                $query = mysqli_query($connection,"INSERT INTO products 
                (categoryid,product_name,sku,purchase_price,sale_price,quantity,product_image) 
                VALUES ('$choose_cat','$pro_name','$stock_unit','$purchase_price','$sale_price',$pro_qty,'$file_name')");

                if($query){
                    // ✅ get last inserted product id
                    $last_id = mysqli_insert_id($connection);

                    // ✅ QR Code generate
                    include_once "phpqrcode/phpqrcode.php"; 

                    // QR content
                    $qr_content = "Product ID: $last_id\nSale Price: $sale_price";

                    // QR image save path
                    $qr_filename = "qrcodes/product_".$last_id.".png";

                    // generate QR
                    QRcode::png($qr_content, $qr_filename, QR_ECLEVEL_L, 4);

                    // optionally: save QR path in database
                    mysqli_query($connection,"UPDATE products SET qrcode='$qr_filename' WHERE product_id='$last_id'");

                    echo "<script>
                        window.onload = function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Product Added!',
                                text: 'Product added successfully with QR code'
                            }).then(() => {
                                window.location.href = 'public.php?product';
                            });
                        }
                    </script>";
                }

            }
            else{
                echo "<script>
                    window.onload = function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed!',
                            text: 'Product image not uploaded!'
                        }).then(() => {
                            window.location.href = 'public.php?addproduct';
                        });
                    }
                </script>";
            }
        }

        else{
            echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File!',
                        text: 'File type must be jpg, jpeg or png'
                    }).then(() => {
                        window.location.href = 'public.php?addproduct';
                    });
                }
            </script>";
        }
       
    }
    else{
        echo "<script>
            window.onload = function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'File Too Large!',
                    text: 'File size must be 5MB or less'
                }).then(() => {
                    window.location.href = 'public.php?addproduct';
                });
            }
        </script>";
    }
}



// PRODUCT DELETE CODE
if (isset($_POST['product_delete'])) {
    $id = intval($_POST['id']);

    // Step 1: Get image name before deleting
    $result = $connection->query("SELECT product_image FROM products WHERE product_id='$id'");
    $row = $result->fetch_assoc();
    $image = $row['product_image'];

    // Step 2: Delete product record
    $sql = "DELETE FROM products WHERE product_id='$id'";
    if ($connection->query($sql)) {

        // Step 3: Delete image file from folder (if exists and not empty)
        if (!empty($image) && file_exists("img/products/" . $image)) {
            unlink("img/products/" . $image);
        }

        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Product deleted successfully!'
            }).then(() => {
                window.location.href = 'public.php?product';
            });
        }
        </script>";
    } else {
        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error while deleting product!'
            }).then(() => {
                window.location.href = 'public.php?product';
            });
        }
        </script>";
    }
}





// PRODUCT UPDATE CODE
if (isset($_POST['product_update'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['product_name']);
    $sku = trim($_POST['product_sku']);
    $purchase_price = floatval($_POST['purchase_price']);
    $sale_price = floatval($_POST['sale_price']);
    $quantity = intval($_POST['product_quantity']);

    $updateQuery = "";

    // If new image uploaded
    if (!empty($_FILES['product_image']['name'])) {
        $image = basename($_FILES['product_image']['name']);
        $file_size = $_FILES['product_image']['size'];
        $file_type = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (($file_type == "jpg" || $file_type == "jpeg" || $file_type == "png") && $file_size <= 5000000) {
            move_uploaded_file($_FILES['product_image']['tmp_name'], "img/products/" . $image);
            $updateQuery = "UPDATE products 
                            SET product_name='$name', sku ='$sku', 
                                purchase_price='$purchase_price', sale_price='$sale_price', 
                                quantity='$quantity', product_image='$image' 
                            WHERE product_id =$id";
        } else {
            echo "<script>
            window.onload = function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File!',
                    text: 'Only JPG, JPEG, PNG files under 5MB are allowed.'
                }).then(() => {
                    window.location.href = 'public.php?product';
                });
            }
            </script>";
            exit;
        }
    } else {
        $updateQuery = "UPDATE products 
                        SET product_name='$name', sku ='$sku', 
                            purchase_price='$purchase_price', sale_price='$sale_price', 
                            quantity='$quantity' 
                        WHERE product_id='$id'";
    }

    if ($connection->query($updateQuery)) {
        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Product updated successfully!'
            }).then(() => {
                window.location.href = 'public.php?product';
            });
        }
        </script>";
    } else {
        echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error while updating product!'
            }).then(() => {
                window.location.href = 'public.php?product';
            });
        }
        </script>";
    }
}



?>


