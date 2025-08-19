<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <?php
      @$idtheme=$_POST["idtheme"];
      if (!empty($idtheme)){
        include ("connexion.php");//connexion a la base de donnée
        //va chercher le nom du thème qu'on supprime
        $query="SELECT nom FROM themes WHERE idtheme=$idtheme";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect,$query);
        if (!$result){

          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $row=mysqli_fetch_row($result);//row=nom du thème
        echo("<h2>Suppression du <span class='mato'>thème</span> $row[0]</h2><br>");
        $query="UPDATE themes SET supprime=1 WHERE idtheme=$idtheme";
        //echo "<br>$query<br>";
        $result= mysqli_query($connect,$query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        echo "Le thème a correctement été supprimé<br>";
        mysqli_close($connect);
      }else{
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo("un des champs n'est pas rempli.<br>");
        echo("<a href='ajout_seance.php'> Veuillez reremplir le formulaire</a><br>");
      }
    ?>
  </body>
</html>
