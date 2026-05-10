<?php include('header.php')?>
<?php include('db_connection.php')?>
    

<!-- ici on a le formulaire d'ajout-->
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Ajout de Produit</h5>
        </div>
        <div class="card-body">
            <form action="AddProduit.php" method="POST">
                <input type="hidden" name="id_product" id="id_product">

                <div class="mb-3">
                    <label for="name_product" class="form-label">Nom du produit</label>
                    <input type="text" class="form-control" id="name_product" name="name_product" placeholder="ex: MacBook Air M2" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Détails du produit..." required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="quantity" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Prix (fcfa)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                            <span class="input-group-text">fcfa</span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-select" id="category" name="category" required>
                    <option selected disabled value="">Choisir une catégorie...</option>
                    <?php 
                        //ici la requête permettant d'affiche les différents options de libélle de category
                        $query2 = "select * from  `category` ";
                        $result2 = mysqli_query($conn, $query2);
                        
                        if(!$result2){
                            die("query failed".mysqli_error($conn));
                        }else{
                            //print_r($result);
                            while($row = mysqli_fetch_assoc($result2)){
                            echo "<option value= '{$row['id_category']}' > {$row['libelle']} </option>";
                            }
                        }    
                        //
                    ?>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" onclick="window.location.href='index.php' ">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php 

      //ici ont recupère les donner envoyer à notre serveur via post
        if($_SERVER["REQUEST_METHOD"] == "POST"){

          
            $name_product = $_POST['name_product'];
            $description = $_POST['description'];
            $quantity = $_POST['quantity'];
            $price = $_POST['price'];
            $category = $_POST['category'];

               
        
            
            //ici vérification puis connection à la base de données et execution de la réquête
            if(empty($name_product) || empty($description) || empty($quantity) || empty($price) || empty($category)){
                echo "Veuiller remplir tout les champs.", "<br>";
            }else if (!preg_match("/^[a-zA-Z\s]+$/", $name_product)) {

                echo "Le nom du produit doit pas contenir de chiffres (chiffres)";

            }else{
                $sql = "INSERT INTO `products` (name_product,description,quantity,price,id_category) VALUES ('$name_product','$description','$quantity','$price','$category')";
                try{
                    mysqli_query($conn , $sql);
                    header('location:index.php?insert_msg= Product registred successfully');
                    exit();
                }
                catch(mysqli_sql_exception){
                 die("query failed".mysqli_error($conn));
                }
            }
        }
        mysqli_close($conn);
?>

<?php include ('footer.php')?>
