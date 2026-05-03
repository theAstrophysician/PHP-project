<?php include('db_connection.php');?>
<?php  include('header.php');?>

<?php
    if(isset($_GET['id_product'])){
        $id_product = $_GET['id_product'];

        $sql = "select * from products p natural join category c where id_product = '$id_product';";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);

        if(!$row){
            die("There are error".mysqli_error($conn));
        }else{
            
            $id_product = $row['id_product'];
            $name_product = $row['name_product'];
            $description = $row['description'];
            $quantity = $row['quantity'];
            $price = $row['price']; 
            $code = $row['code'];
        }
    }else{
        echo "Produit non disponible en stock";
    }
?>

<div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Details Produit</h5>
        </div>
        <div class="card-body">
            <form action="DetailsProduct.php" method="POST">
                

                <div class="margin-b">
                    <label for="id_product" class="form-label">ID_produit </label>
                    <input type="text" class="form-control"  name="id_product" id="id_product" value="<?php echo $id_product;?>" readonly>
                </div>

                <div class="margin-b">
                    <label for="name_product" class="form-label">Nom du produit</label>
                    <input type="text" class="form-control" id="name_product" name="name_product"  value="<?php echo $name_product; ?>" readonly>
                </div>

                <div class="margin-b">
                        <label for="quantity" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantity" name="quantity"  value="<?php echo $quantity; ?>" readonly>
                </div>

                <div class="margin-b">
                        <label for="price" class="form-label">Prix (fcfa)</label>
                            <input type="number" class="form-control" id="price"  value="<?php echo $price; ?>" readonly>
                            <span class="input-group-text">fcfa</span>
                </div>

                
                <div class="margin-b">
                    <label for="description" class="form-label">Description : </label>
                    <textarea class="form-control" id="description" name="description" rows="3" readonly> <?php echo $description; ?> </textarea>
                </div>

                <div class="margin-b">
                    <label for="category" class="form-label">Category : </label>
                    <input type="text" class="form-control" id="category" name="name_product"  value="<?php echo $code; ?>" readonly>
                </div>
                
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-danger" onclick="window.location.href='index.php' ">Return</button>
                </div>
            </form>
        </div>
    </div>
</div>