<?php
session_start();
include('cadre.php');
require_once("config.php");
?>
<html>
<div class="corp">
    <div class="borderLine"></div>
   
<center><pre>
<div class="formulaire">

<?php
if(isset($_POST['numprof'])){//s'il a cliquer sur ajouter la 2eme fois
$nomcl=$_POST['nomcl'];
$numprof=$_POST['numprof'];
$promo=$_POST['promotion'];
$compte=(mysqli_query($conn,"select count(*) as nb from classe where nom='$nomcl' and promotion='$promo'"))->fetch_array();
$bool=true;
if($compte['nb']>0){
$bool=false;
echo '<h2>Erreur d\'insertion, l\'enregistrement existe déja </h2>';
}
if($bool==true){
mysqli_query($conn,"insert into classe(nom,numprofcoord,promotion) values ('$nomcl','$numprof','$promo')");
?> <SCRIPT LANGUAGE="Javascript">	alert("Ajouté avec succés!"); </SCRIPT> <?php
}
echo '<br/><a href="ajout_classe.php">Revenir à la page pécédente !</a>';
}
else {
$data=mysqli_query($conn,"select numprof,nom from prof");//select pour les promotions
 ?>
 <form action="ajout_classe.php" method="POST">
    <h2>Ajouter une classe</h2>
 Nom classe<input type="text" name="nomcl"><br/><br/>
 Promotion<input type="text" name="promotion"><br/><br/>
 Prof coordinataire : <select name="numprof"> <br/><br/>
<?php while($a=($data)->fetch_array()){
echo '<option value="'.$a['numprof'].'">'.$a['nom'].'</option>';
}?></select><br/><br/>
<center><input type="image" src="button.png"></center>
</form>
<br/><a href="index.php">Revenir à la page principale !</a>
</div>
</pre></center>
<?php
}
?>
</div>
</pre>
</center>
</div>
</html>

<style>
    /*=============== GOOGLE FONTS ===============*/
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap");
/*=============== VARIABLES CSS ===============*/
:root {
  /*========== Colors ==========*/
  /*Color mode HSL(hue, saturation, lightness)*/
  --white-color: hsl(0, 0%, 100%);
  --black-color: hsl(0, 0%, 0%);
  /*========== Font and typography ==========*/
  /*.5rem = 8px | 1rem = 16px ...*/
  --body-font: "Poppins", sans-serif;
  --h1-font-size: 1.75rem;
  --normal-font-size: 1rem;
  --small-font-size: .813rem;
  /*========== Font weight ==========*/
  --font-medium: 500;
}

* {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}
.corp {
  position: relative;
   max-width: 400px;
  height: 350px;
  margin: 50px auto;
  border: 2px solid rgba(255, 255, 255, 1);
  backdrop-filter: blur(20px);
  padding: 30px;
  border-radius: 8px;
  color: black;
  font-family: Arial, sans-serif;
  overflow: hidden;
}
 .corp::before{
   content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,#45f3ff,#45f3ff,#45f3ff);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;
 }
 .corp::after{
   content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,#45f3ff,#45f3ff,#45f3ff);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;
    animation-delay: -3s;
 }

 .borderLine{
   position: absolute;
   top: 0;
   inset: 0;
}

.borderLine::before{
   content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,#ff2770,#ff2770,#ff2770);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;
   animation-delay: -1.5s;
}

.borderLine::after{
   content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,#ff2770,#ff2770,#ff2770);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;
   animation-delay: -4.5s;
}


 @keyframes animate{
   0%{
      transform: rotate(Odeg);
   }
      100%{
      transform: rotate(360deg);
   }
 }

.corp form{
    position: absolute;
    inset: 4px;
    background: linear-gradient(45deg,gray,gray,gray);
    padding: 50px 40px;
    border-radius: 8px;
    z-index: 2;
    display: flex;
    flex-direction: column;

}

 .corp form h2{
    color: #fff;
    font-weight: 500;
    text-align: center;
    letter-spacing: 0.1em;
 }

    
</style>
