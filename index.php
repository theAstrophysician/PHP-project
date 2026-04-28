<?php include('header.php'); ?>
<?php include('db_connection.php'); ?>

 <div class="box1">
            <h2>Products List</h2>
            <div id="search">
                <form action="index.php" method="GET">
                    <input type="text" class="form-control" value="<?php if(isset($_GET['query'])){echo $_GET['query'];} ?>" name="query" placeholder="Rechercher un produit..." required>
                    <button type="submit" class="btn btn-primary" onclick="<?php if (empty($search)):?>window.location.href='index.php'<?php endif; ?>">Rechercher</button>
                </form>
            <button type="button" class="btn btn-primary" onclick="window.location.href='AddProduct.php';">
                    Ajouter produits
            </button>
             </div>
</div>
    <div class="box2"> 
        <table class="table  table-hover table-bordred table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Category</th>
                    <th>     Actions   </th>
                </tr>
                
            </thead>
            <tbody>
                <tr>
                <?php 
                    //ici on essaye de voir d'abord si la bare de recherche cntient quelquechose si non, on exécute la
                    //pour afficher tous les produits sinon on affichera que ceux rechercher
                    $search = $_GET['query'] ?? '';
                    if (!empty($search)) {
                        $sql = "select * from (select p.*, c.code from `products` p JOIN `category` c ON  p.id_category = c.id_category) as tabAll where name_product like '%$search%' || description like '%$search%'";
                        $result = mysqli_query($conn,$sql);
                        //header('location:index.php');
                        $search=null;
                    } else {
                        $query = "select p.*, c.* from `products` p JOIN `category` c ON  p.id_category = c.id_category ";
                        $result = mysqli_query($conn, $query);
                    }
                 
                //affichage des lignes de la reponse à notre réquête, et le script php à côté de nos liens de pages 
                //nous permettra re récupérer l'id du produit concerner pour manipulation
                 if(!$result){
                    die("query failed".mysqli_error($conn));
                 }else{
                    //print_r($result);
                    while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?php echo $row['id_product']; ?></td>
                            <td><?php echo $row['name_product']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><?php echo $row['price'];?></td>
                            <td><?php echo $row['code'];?></td>
                            <td><a class="btn btn-primary" href="DetailsProduct.php?id_product=<?php echo $row['id_product']; ?>">Details</a></td>
                            <td><a class="btn btn-success" href="UpdateProduct.php?id_product=<?php echo $row['id_product']; ?>">Update</a></td>
                            <td><a class="btn btn-danger" href="DeleteProduct.php?id_product=<?php echo $row['id_product']; ?>" 
                                onclick="return confirm('Etes vous sûr de vouloir supprimer l élement ID <?php echo $row['id_product']; ?> ')"> Delete </a></td>
                        </tr>
                        <?php  
                    }
                 }
                ?>
                
            </tbody>
        </table>
    </div>    

        

<?php include('footer.php'); ?>        
   