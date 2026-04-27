<?php include('db_connection.php') ?>
<?php 
//comme son nom l'indique fichier nous permettant de supprimer une ligne de produit en venant sur cette page et retourner
//sur la page principale instantanement
    if(isset($_GET['id_product'])){
        $id_product = $_GET['id_product'];

        $query = " DELETE  from `products` where id_product = '$id_product'; ";

        $result = mysqli_query($conn,$query);

         if($result){
                header('location:index.php?delete_msg=You have successfully updated the data.');
                exit();
            }else{
                die("query failed".mysqli_error($conn));
            }  
    }

?>