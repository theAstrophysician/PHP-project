<?php include('c:\laragon\www\PHP-projet\db_connection.php');?>
<?php  include('c:\laragon\www\PHP-projet\header.php');?>

<?php
    if(isset($_GET['id_category'])){
        $id_category = $_GET['id_category'];

        $sql = "select * from category  where id_category = '$id_category';";
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_assoc($result);

        if(!$row){
            die("There are error".mysqli_error($conn));
        }else{
            
            $code = $row['code'];
            $libelle = $row['libelle'];
        }
    }else{
        echo "Category non disponible en stock";
    }
?>

<div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Details category</h5>
        </div>
        <div class="card-body">
            <form action="DetailsCategory.php" method="POST">
                

                <div class="margin-b">
                    <label for="id_category" class="form-label">ID_category </label>
                    <input type="text" class="form-control"  name="id_category" id="id_category" value="<?php echo $id_category;?>" readonly>
                </div>

                <div class="margin-b">
                    <label for="code" class="form-label">Code : </label>
                    <input type="text" class="form-control" id="code" name="code"  value="<?php echo $code; ?>" readonly>
                </div>

                
                <div class="margin-b">
                    <label for="libelle" class="form-label">Libellé : </label>
                    <textarea class="form-control" id="libelle" name="libelle" rows="2" readonly> <?php echo $libelle; ?> </textarea>
                </div>

               
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-danger" onclick="window.location.href='Category.php' ">Return</button>
                </div>
            </form>
        </div>
    </div>
</div>