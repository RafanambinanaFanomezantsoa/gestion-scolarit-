<?php
include('cadre.php');
?>
<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = mysqli_real_escape_string($conn, $_POST["pseudo"]);
    $passe = mysqli_real_escape_string($conn, $_POST["passe"]);
    $type = mysqli_real_escape_string($conn, $_POST["type"]);

    // $passe = password_hash($passe, PASSWORD_DEFAULT); // Sécurité (optionnel)

    $sql = "INSERT INTO login (pseudo, passe, type) VALUES ('$pseudo', '$passe', '$type')";

    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>Inscription réussie.</p>";
    } else {
        echo "<p class='error'>Erreur : " . mysqli_error($conn) . "</p>";
    }

    mysqli_close($conn);
}
?>
<head>
<style>
    * {
      box-sizing: border-box;
    }

    /* .body {
      margin: 0;
      padding: 0;
      background-image: url('fond1.webp'); 
      background-size: cover;
      background-position: center;
      font-family: Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    } */


      .body1{
        margin: auto;
        background-image: url('fond1.webp');
        background-position: center;
        background-size: contain;
      }
.Inscription {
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

.Inscription form{
    position: absolute;
    inset: 4px;
    background: linear-gradient(45deg,gray,gray,gray);
    padding: 50px 40px;
    border-radius: 8px;
    z-index: 2;
    display: flex;
    flex-direction: column;

}
.Inscription:before{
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

.Inscription:after{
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

@keyframes animate{
   0%{
      transform: rotate(Odeg);
   }
      100%{
      transform: rotate(360deg);
   }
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




    h2 {
      color: white;
      margin-bottom: 20px;
      text-align: center;
      
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #444;
    }

    input[type="text"],
    input[type="password"]{
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    select{
           width: 100%;
     /* padding: 10px;*/
     /* margin-top: 5px;*/
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

button{
  width: 50%;
  padding: 10px;
  background-color: #3498db;
  border: none;
  border-radius: 4px;
  color: white;
  font-weight: bold;
  cursor: pointer;
  margin-top: -30px;
  display: block;         
  margin: 30px auto 0;    
}


    button:hover {
      background-color: #2980b9;
    }

    .success {
      color: green;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .error {
      color: red;
      font-weight: bold;
      margin-bottom: 20px;
    }
  </style>
</head>

<body class="body1">
  <div class="Inscription">
   <span class="borderLine"></span>

  <h2>Inscription</h2>

  <form action="inscription.php" method="post">
    <div class="inputBox">
    <label for="pseudo">Pseudo :</label>
    <input type="text" name="pseudo" id="pseudo" required>

    <label for="passe">Mot de passe :</label>
    <input type="password" name="passe" id="passe" required>

    <label for="type">Type :</label>
    <select name="type" id="type" required>
      <option value="admin">Admin</option>
      <option value="prof">Prof</option>
      <option value="etudiant">Étudiant</option>
    </select>
    </div>
    <button type="submit">S'inscrire</button>
  </form>
  </div>
  <?php include("footer.php"); ?>
</body>