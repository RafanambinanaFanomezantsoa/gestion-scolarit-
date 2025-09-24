<?php
include('cadre.php');
?>
<div class="connexion2">
  <span class="borderLine"></span>

  <?php if (!isset($_SESSION['admin']) && !isset($_SESSION['prof']) && !isset($_SESSION['etudiant'])): ?>
    <form action="index.php" method="post">
      <fieldset>
        <legend>Authentification</legend>
        <div class="inputBox">
        <label for="pseudo">Pseudo :</label>
        <input type="text" name="pseudo" id="pseudo" required>
        
        <i></i>
        <label for="mdp">Mot de passe :</label>
        <input type="password" name="mdp" id="mdp" required>
       
        <i></i>
        </div>
        <button type="submit">Connexion</button>
      </fieldset>
    </form>
  <?php else: ?>
    <li><a href="index.php?sortir=1">Déconnexion</a></li>
  <?php endif; ?>
</div>
<?php include "./footer.php";?>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Popins',sans-serif;
 }

body{
  font-size: 1rem;
  margin: 0;
  padding: 0;
  background-image: url('clear.jpg'); 
  background-repeat: no-repeat;
  min-height: 100vh;
  font-family: Arial, sans-serif;
  background-position: center ;
  justify-content: center;
  align-items: center;
  background-size: 270vh; 
}
.connexion2 {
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
.connexion2:before{
     content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,blue,blue,blue);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;

}
.connexion2 form{
    position: absolute;
    inset: 4px;
    background: linear-gradient(45deg,gray,gray,gray);
    padding: 50px 40px;
    border-radius: 8px;
    z-index: 2;
    display: flex;
    flex-direction: column;

}
.connexion2:after{
   content: '';
   position: absolute;
   top: -50%;
   left: -50%;
   width: 380px;
   height: 420px;
   background: linear-gradient(0deg,transparent,transparent,blue,blue,blue);
   z-index: 1;
   transform-origin: bottom right;
   animation: animate 6s linear infinite;
    animation-delay: -3s;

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
.borderLine{
   position: absolute;
   top: 0;
   inset: 0;
}


@keyframes animate{
   0%{
      transform: rotate(Odeg);
   }
      100%{
      transform: rotate(360deg);
   }
 }


 

 .connexin2 form .inputBox input{
    position: relative;
    width: 100%;
    padding: 20px 10px 10px;
    background: transparent;
    outline: none;
    box-shadow: none;
    color: #23242a;
    font-size: 1em;
    letter-spacing: 0.05em;
    transition: 0.5s;
    z-index: 10;
    border: none;
 }

 .connexion2 form .inputBox input:valid ~ span,
  .connexion2 form .inputBox input:focus ~ span{
    color: #fff;
    font-size: 0.75em;
    transform: translateY(-34px);
  }

 


fieldset {
  border: none;
}

legend {
      color: #fff;
    font-weight: 500;
    text-align: center;
    letter-spacing: 0.1em;

}

label {
  display: block;
  margin-bottom: 6px;
}

input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border: none;
  border-radius: 4px;
  background: #ecf0f1;
  color: #2c3e50;
}

button {
  width: 50%;
  padding: 10px;
  background-color: #3498db;
  border: none;
  border-radius: 4px;
  color: white;
  font-weight: bold;
  cursor: pointer;
  margin-top: 30px;
  display: block;         
  margin: 30px auto 0;    
}

button:hover {
  background-color: #2980b9;
}

a {
  text-decoration: none;
}

</style>