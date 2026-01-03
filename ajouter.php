<?php


require ('../commandes.php');

?>

<!DOCTYPE HTML>

<html><head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js" integrity="sha384-VQqxDN0EQCkWoxt/0vsQvZswzTHUVOImccYmSyhJTp7kGtPed0Qcx8rK9h9YEgx+" crossorigin="anonymous"></script></HEAD>
<BODY>
<div class="album py-5 bg-body-tertiary">
    <div class="container">

      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
<form method="POST">
  
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Nom de produit</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name=nom required>
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">titre de l'image</label>
    <input type="text" class="form-control" id="exampleInputEmail1"  name=image required>
	</div>
	
	<div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">prix</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name=prix required>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">description</label>
    <input type="textarea" class="form-control" id="exampleInputPassword1" name=desc required>
  </div> 
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">categorie</label>
    <input type="textarea" class="form-control" id="exampleInputPassword1" name=categoerie required>
  </div>
  <button type="submit"  name="valider" class="btn btn-primary">Ajouter un nouveau produit</button>
</form>
</div></div></div>

</BODY></html>
<?php 
if (isset($_POST['valider'])){
	if (isset($_POST['nom']) AND isset($_POST['image']) AND isset($_POST['prix']) AND isset($_POST['desc']) AND isset($_POST['categorie'])){	
		if (!empty($_POST['nom']) AND !empty($_POST['image']) AND !empty($_POST['prix']) AND !empty($_POST['desc']) AND !empty($_POST['categorie'])){	
       
$nom=htmlspecialchars(strip_tags($_POST['nom']));
$image=htmlspecialchars(strip_tags($_POST['image']));
$prix=htmlspecialchars(strip_tags($_POST['prix']));
$desc=htmlspecialchars(strip_tags($_POST['desc']));
$categorie=htmlspecialchars(strip_tags($_POST['categorie']));
try{
ajouter($nom,$image,$prix,$desc , $categorie);
}catch(Exception $e){
	$e->getMessage();
}
}
}
}
?>
