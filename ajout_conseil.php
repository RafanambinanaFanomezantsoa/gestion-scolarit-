<?php
session_start();
include('cadre.php');
// require_once("config.php");
?>
<div class="corp">
    <div class="borderLine"></div>

<pre>
<?php
if(isset($_POST['nomcl']) and isset($_POST['radiosem'])){
$nomcl=$_POST['nomcl'];
$promo=$_POST['promotion'];
$semestre=$_POST['radiosem'];
$code_classe=mysqli_query($conn,"select codecl from classe where nom='$nomcl' and promotion='$promo'")->fetch_array();
$codecl=$code_classe['codecl'];


$compte=(mysqli_query($conn,"select count(*) as nb from conseil where numsem='$semestre' and codecl='$codecl'"))->fetch_array();
if($compte['nb']>0){
?>
<SCRIPT LANGUAGE="Javascript">alert("erreur! Ce conseil existe déja ");</SCRIPT>
<?php
}
else{
mysqli_query($conn,"insert into conseil(numsem,codecl) values ('$semestre','$codecl')");
/*
 a la veille de chaque conseil de classe :   on suppose qu'un etudiant passe 2 devoir dans la m�me mati�re dans un semestre,on specifie le semestre dans la requete,alors si on regroup par numel et codemat on va trouver au max 2 notes
*/
$bulletin=mysqli_query($conn,"select eleve.numel,matiere.codemat,avg(note) as moyen from eleve,devoir,matiere,evaluation,classe where matiere.codemat=devoir.codemat and classe.codecl=devoir.codecl and devoir.numdev=evaluation.numdev and evaluation.numel=eleve.numel and devoir.codecl=(select codecl from classe where nom='$nomcl' and promotion='$promo') and numsem='$semestre' group by numel,matiere.codemat");
while($b=($bulletin)->fetch_array()){
$numel=$b['numel'];
$codemat=$b['codemat'];
$notef=$b['moyen'];
mysqli_query($conn,"insert into bulletin(numsem,numel,codemat,notefinal) values('$semestre','$numel','$codemat','$notef')");
}
?>	<SCRIPT LANGUAGE="Javascript">alert("Ajouté avec succés!");</SCRIPT> 	<?php
}
?>
<br/><br/><a href="ajout_conseil.php">Revenir à la page precedente !</a>
</form>

<?php
}
else {
$data=mysqli_query($conn,"select distinct promotion from classe order by promotion desc");
$retour=mysqli_query($conn,"select distinct nom from classe"); // afficher les classes
?>
<form method="post" action="ajout_conseil.php" class="formulaire">
    <h2>Ajouter une Conseil</h2>
<p>Veuillez choisir le Semestre,<br> la promotion et la classe</p><br/><br/><br/>
Promotion      :       <select name="promotion"> 
<?php while($a=($data)->fetch_array()){
echo '<option value="'.$a['promotion'].'">'.$a['promotion'].'</option>';
}?></select><br/><br/>
Classe              :       <select name="nomcl"> 
<?php while($a=($retour)->fetch_array()){
echo '<option value="'.$a['nom'].'">'.$a['nom'].'</option>';
}?></select><br/><br/>
Semestre        :        <select name="radiosem"><?php for($i=1;$i<=4;$i++){ echo '<option value="'.$i.'">Semestre'.$i.'</option>'; } ?>
</select><br/><br/>
<input type="submit" value="Valider">
</form>
<?php } ?>
</pre>
</div>
</body>
</html>

<style>
    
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

 .corp form p{
    color: #fff;
    font-weight: 500;
    text-align: center;
    letter-spacing: 0.1em;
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

</style>