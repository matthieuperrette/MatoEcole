<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h2>Affichage de <span class='mato'>l'élève<span></h2><br>
    <?php
      @$ideleve=$_POST["eleve"];
      if (!empty($ideleve)){
        include ("connexion.php");//connexion a la base de donnée
        $query="SELECT * FROM eleves WHERE ideleve=$ideleve";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $row=mysqli_fetch_row($result);
        echo ("$row[2] $row[1] est né(e) le $row[3] et s'est inscrit(e) le $row[4]"); //affiche toutes les informations de l'élève sauf son id
        mysqli_close($connect);
      }else{
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo("Erreur concernant la saisie des données<br>");
        echo("<a href='consultation_eleve.php'> Veuillez reeffectuer la requête</a><br>");
      }
    ?>
  </body>
</html>
