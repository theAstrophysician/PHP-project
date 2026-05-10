<?php include('header.php')?>
<?php include('db_connection.php')?>

<?php 
//premièrement en cas de post des données ou update on comfirme et aura l'éxecution de la requête et update nos données sans problème
//mais avent cela avec la methide GET nous permettra de trouve id du produit conserner se connecter 
//pour entrer ses données, déja en dans la base de données et après ça on poura modifier ses données pour un update plus facile
    if($_SERVER['REQUEST_METHOD'] == "POST"){
    
            $id_product = $_POST['id_product'];
            $name_product = $_POST['name_product'];
            $description = $_POST['description'];
            $quantity = $_POST['quantity'];
            $price = $_POST['price'];
            $id_category = $_POST['category'];


            if(empty($name_product) || empty($description) || empty($quantity) || empty($price) || empty($id_category)){
                echo "Veuiller remplir tout les champs.", "<br>";
            }else if (!preg_match("/^[a-zA-Z\s]+$/", $name_product)) {

                echo "Le nom du produit doit pas contenir de chiffres (chiffres)";

            }else{
                 $query = "UPDATE `products` set  name_product = '$name_product', description = '$description', quantity = '$quantity',
                            price = '$price', id_category = '$id_category'  where id_product = '$id_product' ";

                
                $result = mysqli_query($conn, $query);    
                if($result){
                    header('location:index.php?update_msg=You have successfully updated the data.');
                    exit();
                }else{
                    die("query failed".mysqli_error($conn));
                } 
            }

                       
    } else {
            if(isset($_GET['id_product'])){
            
                $id_product = $_GET['id_product'] ;

                $query = "select * from  products natural join category  where  id_product = '$id_product' ";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);

                if($row){
                    $name_product = $row['name_product'];
                    $description = $row['description'];
                    $quantity = $row['quantity'];
                    $price = $row['price'];
                    $id_category = $row['id_category'];
                }else{
                    die("query failed".mysqli_error($conn));
                }
            }else{
                echo "Produit nos en stock";
                exit();
            } 
    }
?>

<!-- notre formulaire de modification même que paramètre que le premier-->
<div class="container mt-4"></div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Update Produit</h5>
        </div>
        <div class="card-body">
            <form action="UpdateProduct.php" method="POST">
                <input type="hidden" name="id_product" id="id_product" value="<?php echo $id_product; ?>">

                <div class="mb-3">
                    <label for="name_product" class="form-label">Nom du produit</label>
                    <input type="text" class="form-control" id="name_product" name="name_product"  value="<?php echo $name_product; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required> <?php echo $description; ?> </textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="quantity" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" value="<?php echo $quantity; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Prix (fcfa)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?php echo $price; ?>" required>
                            <span class="input-group-text">fcfa</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-select" id="category" name="category"  required>
                    <?php 
                    //affichage des options de category avec la column libelle
                        $query2 = "select * from  `category` ";
                        $result2 = mysqli_query($conn, $query2);
                        
                        if(!$result2){
                            die("query failed".mysqli_error($conn));
                        }else{
                            //print_r($result);
                            while($row = mysqli_fetch_assoc($result2)){

                                 $selected = ($row['id_category'] == $id_category) ? "selected" : "";

                               echo "<option value = '{$row['id_category']}' $selected > {$row['libelle']} </option>";
                            }
                        }    
                    ?>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" onclick="window.location.href='index.php?status=success'">Annuler</button>
                    <button type="submit" class="btn btn-primary" >Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('footer.php')?>