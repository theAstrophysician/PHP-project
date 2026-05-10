<?php include('c:\laragon\www\PHP-projet\header.php')?>
<?php include('c:\laragon\www\PHP-projet\db_connection.php')?>
    

<!-- ici on a le formulaire d'ajout-->
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Ajout de Category</h5>
        </div>
        <div class="card-body">
            <form action="AddCategory.php" method="POST">
                <input type="hidden" name="id_category" id="id_category">

                <div class="mb-3">
                    <label for="code" class="form-label">Code </label>
                    <input type="text" class="form-control" id="code" name="code" placeholder="ex: ELC " required>
                </div>

                <div class="mb-3">
                    <label for="libelle" class="form-label">Libellé </label>
                    <textarea class="form-control" id="libelle" name="libelle" rows="2" placeholder="Libéllé pour la categorie..." required></textarea>
                </div>


                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary" onclick="window.location.href='Category.php' ">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php 

      //ici ont recupère les donner envoyer à notre serveur via post
        if($_SERVER["REQUEST_METHOD"] == "POST"){

            $code = $_POST['code'];
            $libelle = $_POST['libelle'];
           
        
            
            //ici vérification puis connection à la base de données et execution de la réquête
            if(empty($code) || empty($libelle) ){
                echo "Veuiller remplir tout les champs.", "<br>";
            }else if (!preg_match("/^[a-zA-Z\s]+$/", $code)) {

                echo "Le code ne doit pas contenir de chiffres (chiffres)";

            }else{
                $sql = "INSERT INTO `category` (code, libelle) VALUES ('$code','$libelle')";
                try{
                    mysqli_query($conn , $sql);
                    header('location:Category.php?insert_msg= Product registred successfully');
                    exit();
                }
                catch(mysqli_sql_exception){
                 die("query failed".mysqli_error($conn));
                }
            }
        }
        mysqli_close($conn);
?>

<?php include ('c:\laragon\www\PHP-projet\footer.php')?>
