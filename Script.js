const urlParams = new URLSearchParams("../index.php");
if (urlParams.get('status') === 'success') {
    alert("Opération réussie avec succés !");
}