<?php include('c:\laragon\www\PHP-projet\header.php'); ?>
<?php include('c:\laragon\www\PHP-projet\db_connection.php'); ?>

 <div class="box1">
            <h2>Category List</h2>
            <div id="search">
                <form action="Category.php" method="GET">
                    <input type="text" class="form-control" value="<?php if(isset($_GET['query'])){echo $_GET['query'];} ?>" name="query" placeholder="Rechercher une categorie..." required>
                    <button type="submit" class="btn btn-primary" onclick="<?php if (empty($search)):?>window.location.href='Category.php'<?php endif; ?>">Rechercher</button>
                </form>
            <button type="button" class="btn btn-primary" onclick="window.location.href='AddCategory.php'">
                    Ajouter category
            </button>
            </div>
</div>
    <div class="box2"> 
        <table class="table  table-hover table-bordred table-striped">
            <thead>
                <tr>
                    <th>N</th>
                    <th>Code</th>
                    <th>Libellé</th>
                    <th>     Actions   </th>
                </tr>
                
            </thead>
            <tbody>
                <tr>
                <?php 
                        $parPage = 5;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $debut = ($page - 1) * $parPage;

                        //Calcul du page total de categorie pour la pagination
                        $totalRequest = mysqli_query($conn, "SELECT COUNT(*) as total FROM category");
                        $categoryTotal = mysqli_fetch_assoc($totalRequest);
                        $pagesTotales = ceil($categoryTotal['total'] / $parPage);

                    //ici on essaye de voir d'abord si la bare de recherche cntient quelquechose si non, on exécute la
                    //pour afficher tous les categories sinon on affichera que ceux rechercher
                    $search = $_GET['query'] ?? '';
                    if (!empty($search)) {
                        $sql = "select * from category  where code like '%$search%' || libelle like '%$search%'";
                        $result = mysqli_query($conn,$sql);
                        //header('location:index.php');
                        $search=null;
                    } else {

                        $query = "select * from `category`  ORDER BY id_category DESC LIMIT $debut, $parPage ";
                        $result = mysqli_query($conn, $query);

                    }
                 
                //affichage des lignes de la reponse à notre réquête, et le script php à côté de nos liens de pages 
                //nous permettra re récupérer l'id de la category concerner pour manipulation
                 if(!$result){
                    die("query failed".mysqli_error($conn));
                 }else{
                    //print_r($result);
                    $j = (($page - 1) * $parPage) + 1;
                   
                    while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?php echo $j++ ?></td>
                            <td><?php echo $row['code']; ?></td>
                            <td><?php echo $row['libelle']; ?></td>
                            <td><a class="btn btn-primary" href="DetailsCategory.php?id_category=<?php echo $row['id_category']; ?>">Details</a></td>
                            <td><a class="btn btn-success" href="UpdateCategory.php?id_category=<?php echo $row['id_category']; ?>">Update</a></td>
                            <td><a class="btn btn-danger" href="DeleteCategory.php?id_category=<?php echo $row['id_category']; ?>" 
                                onclick="return confirm('Etes vous sûr de vouloir supprimer l élement ID <?php echo $row['id_category']; ?> ')"> Delete </a></td>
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
            

<?php include('c:\laragon\www\PHP-projet\footer.php'); ?>        
   