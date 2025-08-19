<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <link href="style.css" rel='stylesheet' type='text/css'>
<title> Ajout d'un thème </title>
</head>
<body>
  <?php
    @$nom=$_POST["nom"];
    @$descriptif=$_POST["descriptif"];
    if (!empty($nom)&&!empty($descriptif)){
        include ("connexion.php");//connexion a la base de donnée
      echo("<h2>Ajout du <span class='mato'>thème</span> $nom<br>ayant comme description : \"$descriptif\"</h2><br>");
      // verification si le theme n'existe pas déjà
      $query="SELECT nom, supprime, descriptif FROM themes WHERE nom=\"$nom\""; // va chercher un thème ayant le même nom
      //echo "<br>$query2<br>";
      $result=mysqli_query($connect, $query);
      if(!$result){
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo"<br>La requête a échoué: ".mysqli_error($connect);
        exit;
      }
      //cas d'un thème avec un même nom
      if(mysqli_num_rows($result)>=1){

        echo"Le thème existe déjà<br>";
        $row=mysqli_fetch_row($result);
        //cas ou le thème est "supprimé" dans la base de données (supprime=1)
        if ($row[1]==1){
          $query="UPDATE themes SET supprime = 0 WHERE nom=\"$nom\"";
          //echo "<br>$query<br>";
          $result=mysqli_query($connect, $query);
          if(!$result){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          $query="UPDATE themes SET descriptif=\"$descriptif\" WHERE nom=\"$nom\"";
          //echo "<br>$query<br>";
          $result= mysqli_query($connect,$query);
          if(!$result){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          echo"Ce thème n'est cependant pas actif il a donc été réactivé<br>";
          echo"La description a été changée de $row[2]<br>à $descriptif";
        //cas ou le thème est actif
        }else{
          echo("<a href='accueil.html'>retour à l'accueil</a><br>");
        }
        //cas d'un thème avec un nouveau nom
      }else{
        $query="insert into themes values (NULL, \"$nom\", 0, \"$descriptif\")";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        echo "<br>Le thème à correctement été ajouté<br>";
      }
      mysqli_close($connect);
    }else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("un des champs n'est pas rempli<br>");
      echo("<a href='ajout_theme.html'> Veuillez reremplir le formulaire</a><br>");
    }
  ?>
</body>
</html>
