<?php include('header.php'); ?>
<?php include('db_connection.php'); ?>

 <div class="box1">
            <h2>Products List</h2>
            <div id="search">
                <form action="index.php" method="GET">
                    <input type="text" class="form-control" value="<?php if(isset($_GET['query'])){echo $_GET['query'];} ?>" name="query" placeholder="Rechercher un produit..." required>
                    <button type="submit" class="btn btn-primary" onclick="<?php if (empty($search)):?>window.location.href='index.php'<?php endif; ?>">Rechercher</button>
                </form>
            <button type="button" class="btn btn-primary" onclick="window.location.href='AddProduit.php'">
                    Ajouter produits
            </button>
            </div>
</div>
    <div class="box2"> 
        <table class="table  table-hover table-bordred table-striped">
            <thead>
                <tr>
                    <th>N</th>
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
                        $parPage = 5;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $debut = ($page - 1) * $parPage;

                        //Calcul du page total de produits pour la pagination
                        $totalRequest = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
                        $produitTotal = mysqli_fetch_assoc($totalRequest);
                        $pagesTotales = ceil($produitTotal['total'] / $parPage);

                    //ici on essaye de voir d'abord si la bare de recherche cntient quelquechose si non, on exécute la
                    //pour afficher tous les produits sinon on affichera que ceux rechercher
                    $search = $_GET['query'] ?? '';
                    if (!empty($search)) {
                        $sql = "select * from (select p.*, c.code from `products` p JOIN `category` c ON  p.id_category = c.id_category) as tabAll where name_product like '%$search%' || description like '%$search%'";
                        $result = mysqli_query($conn,$sql);
                        //header('location:index.php');
                        $search=null;
                    } else {

                        $query = "select p.*, c.* from `products` p JOIN `category` c ON  p.id_category = c.id_category ORDER BY id_product DESC LIMIT $debut, $parPage ";
                        $result = mysqli_query($conn, $query);

                    }
                 
                //affichage des lignes de la reponse à notre réquête, et le script php à côté de nos liens de pages 
                //nous permettra re récupérer l'id du produit concerner pour manipulation
                 if(!$result){
                    die("query failed".mysqli_error($conn));
                 }else{
                    //print_r($result);
                    $i = (($page - 1) * $parPage) + 1;
                   
                    while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?php echo $i++ ?></td>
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
        
        <nav>
        <ul class="pagination">
            <!-- Pour le bouton Précédent -->
            <?php if ($page > 1): ?>
                <li><a href="?page=<?= $page - 1 ?>">« Précédent</a></li>
            <?php else: ?>
                <li><span class="disabled">« Précédent</span></li>
            <?php endif; ?>

            <!-- L'affichage des numéros de pages -->
            <?php 
            // On limite l'affichage au nombre totale de nos pages
            for ($i = 1; $i <= $pagesTotales; $i++): 
            ?>
                <li>
                    <a href="?page=<?= $i ?>" class="<?= ($page == $i) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- Pour le bouton Suivant -->
            <?php if ($page < $pagesTotales): ?>
                <li><a href="?page=<?= $page + 1 ?>">Suivant »</a></li>
            <?php else: ?>
                <li><span class="disabled">Suivant »</span></li>
            <?php endif; ?>
        </ul>
    </nav>
            

<?php include('footer.php'); ?>        
   