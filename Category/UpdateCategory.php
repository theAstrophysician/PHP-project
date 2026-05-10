<?php include('c:\laragon\www\PHP-projet\header.php')?>
<?php include('c:\laragon\www\PHP-projet\db_connection.php')?>

<?php 
//première en cas de post des données ou update on comfirme et aura éxecute de la requête et update nos données sans problème
//mais avent cela avec la methide GET nous permettra de trouve id du produit conserner se connecter 
//pour entrer ses données, déja en dans la base de données et après ça on poura modifier ses données pour un update plus facile
    if($_SERVER['REQUEST_METHOD'] == "POST"){
    
            $id_category = $_POST['id_category'];
            $code = $_POST['code'];
            $libelle = $_POST['libelle'];
            
            if(empty($code) || empty($libelle) ){
                echo "Veuiller remplir tout les champs.", "<br>";
            }else if (!preg_match("/^[a-zA-Z\s]+$/", $code)) {

                echo "Le code ne doit pas contenir de chiffres (chiffres)";

            }else{

                $query = "UPDATE `category` set  code = '$code', libelle = '$libelle', id_category = '$id_category'  where id_category = '$id_category' ";

                $result = mysqli_query($conn, $query);    
                if($result){
                    header('location:Category.php?update_msg=You have successfully updated the data.');
                    exit();
                }else{
                    die("query failed".mysqli_error($conn));
                }  
            }

    } else {
            if(isset($_GET['id_category'])){
            
                $id_category = $_GET['id_category'] ;

                $query = "select * from   category  where  id_category = '$id_category' ";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);

                if($row){
                    $code = $row['code'];
                    $libelle = $row['libelle'];
                    
                }else{
                    die("query failed".mysqli_error($conn));
                }
            }else{
                echo "Category non en stock";
                exit();
            } 
    }
?>

<!-- notre formulaire de modification même que paramètre que le premier-->
<div class="container mt-4"></div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Update Category</h5>
        </div>
        <div class="card-body">
            <form action="UpdateCategory.php" method="POST">
                <input type="hidden" name="id_category" id="id_category" value="<?php echo $id_category; ?>">

                <div class="mb-3">
                    <label for="code" class="form-label">Code</label>
                    <input type="text" class="form-control" id="code" name="code"  value="<?php echo $code; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="libelle" class="form-label">Libellé</label>
                    <textarea class="form-control" id="libelle" name="libelle" rows="2" required> <?php echo $libelle; ?> </textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" onclick="window.location.href='Category.php?status=success'">Annuler</button>
                    <button type="submit" class="btn btn-primary" >Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('c:\laragon\www\PHP-projet\footer.php')?>