<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <?php
      @$date=$_POST["date"];
      @$effectif=$_POST["effectif"];
      @$idtheme=$_POST["theme"];
      if (!empty($date)&&!empty($effectif)&&!empty($idtheme)){
        echo("<h2>Ajout de la <span class='mato'>séance</span> du $date pouvant accueillir $effectif personnes</h2><br>");
        include ("connexion.php");//connexion a la base de donnée
        //verification si la séance n'existe pas déjà
        $query="SELECT idseance FROM seances WHERE idtheme=$idtheme AND DateSeance=\"$date\"";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect,$query);
        if (!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        if(mysqli_num_rows($result)>=1){
          //cas séance existe déjà
          echo"La séance existe déjà<br>";
          echo("<a href='accueil.html'> retour à l'accueil</a><br>");
          exit;
        }
        //ajout de la séance à la base de données
        $query="insert into seances values (NULL, \"$date\", \"$effectif\", \"$idtheme\")";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        echo "<br>La séance a correctement été ajoutée<br>";
        mysqli_close($connect);
      }
      else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("un des champs n'est pas rempli.<br>");
      echo("<a href='ajout_seance.php'> Veuillez reremplir le formulaire</a><br>");
      }
    ?>
  </body>
</html>
