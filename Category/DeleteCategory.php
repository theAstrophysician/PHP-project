<?php include('c:\laragon\www\PHP-projet\db_connection.php') ?>
<?php 
//comme son nom l'indique fichier nous permettant de supprimer une ligne de category en venant sur cette page et retourner
//sur la page principale instantanement
    if(isset($_GET['id_category'])){
        $id_category = $_GET['id_category'];

        try{
             $query = " DELETE  from `category` where id_category = '$id_category'; ";
             $result = mysqli_query($conn,$query);

            if($result){
                    header('location:confirmation.html');
                    exit();
                }else{
                    die("query failed".mysqli_error($conn));
                }  
        }catch(mysqli_sql_exception ){
            header('location:no_confirmation.html');
            echo "Action impossible : Vous devez d'abord supprimer (ou déplacer) les produits qui appartiennent à cette catégorie";
        }
    }    
?>