<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <link href="style.css" rel='stylesheet' type='text/css'>
</head>
<body>
  <?php
    @$nom=$_POST["name"];
    @$datedenaissance=$_POST["datenaissance"];
    @$prenom=$_POST["prenom"];
    //echo("$nom $prenom $datedenaissance");
    if (!empty($nom)&&!empty($prenom)&&!empty($datedenaissance)){
      echo("<h2>Ajout de <span class='mato'>l'élève</span> $prenom $nom né(e) le $datedenaissance</h2><br>");
      date_default_timezone_set('Europe/Paris');
      $date=date("Y\-m\-d");
      echo("<br>la date est: $date<br>");
      include ("connexion.php");//connexion a la base de données
      $query="insert into eleves values (NULL, \"$nom\", \"$prenom\", \"$datedenaissance\", \"$date\")";
      //echo "<br>$query<br>";
      $result=mysqli_query($connect, $query);
      if(!$result){
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo"<br>La requête a échoué: ".mysqli_error($connect);
        exit;
      }
        echo "<br>L'élève a correctement été ajouté<br>";
      mysqli_close($connect);
    }else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("Un des champs n'est pas rempli.<br>");
      echo("<a href='ajout_eleve.html'> Veuillez reremplir le formulaire</a><br>");
    }
  ?>
</body>
</html>
