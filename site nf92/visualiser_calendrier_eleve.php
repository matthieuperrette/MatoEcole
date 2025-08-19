
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1>Calendrier de <span class='mato'>l'élève<span></h1><br>
    <?php
      @$ideleve=$_POST["eleve"];
      $test=true;
      $test2=true;
      if (!empty($ideleve)){
        include ("connexion.php");//connexion a la base de donnée
        $query="SELECT eleves.nom, eleves.prenom, themes.nom,seances.DateSeance
        FROM (eleves
        INNER JOIN inscription ON eleves.ideleve=inscription.ideleve
        INNER JOIN seances ON seances.idseance=inscription.idseance
        INNER JOIN themes ON themes.idtheme=seances.idtheme)
        WHERE eleves.ideleve=$ideleve AND seances.DateSeance>=CURDATE()
        ORDER BY seances.DateSeance ASC"; // met le tableau dans l'ordre ascendant par rapport a la date de la séance
        //Construit un tableau avec le nom prenom de l'élève, la date des séances et le nom du thème des séances au quel l'élève est inscrit
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        while($row=mysqli_fetch_row($result)){
          if($test){ //correspond a la première entré dans la boucle
            echo"<p class='gras'>L'élève $row[1] $row[0] est inscris à :</p>";
            echo"La séance de $row[2] du $row[3]<br>";
            $test=false;
            $test2=false;
          }else{
            echo"La séance de $row[2] du $row[3]<br>";
          }
        }
        if($test2){
          echo"L'élève n'est inscrit à aucune séance";
        }
        mysqli_close($connect);
      }else{
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo("Erreur dans la saisie de données<br>");
        echo("<a href='consultation_eleve.php'> Veuillez reeffectuer la requête</a><br>");
      }
    ?>
  </body>
</html>
