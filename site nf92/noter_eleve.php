<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <link href="style.css" rel='stylesheet' type='text/css'>
</head>
<body>
  <?php
    @$idseance=$_POST["idseance"];
    if (!empty($idseance)){
      include ("connexion.php");
      $query="SELECT themes.nom, seances.DateSeance
      FROM seances INNER JOIN themes ON seances.idtheme=themes.idtheme
      WHERE idseance=$idseance";
      //va chercher le nom du theme de la seance et la date de la séance
      //echo "<br>$query<br>";
      $result= mysqli_query($connect,$query);
      if(!$result){
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo"<br>La requête a échoué: ".mysqli_error($connect);
        exit;
      }
      $row_seance=mysqli_fetch_row($result);
      echo("<h2>Notation des <span class='mato'>élèves</span> de la séance $row_seance[0] du $row_seance[1]</h2><br>");
      $query="SELECT eleves.ideleve, prenom, nom, note
      FROM eleves
      INNER JOIN inscription ON eleves.ideleve=inscription.ideleve
      WHERE idseance=$idseance";
      //va chercher l'id de l'eleve son prenom son nom et sa note
      //echo "<br>$query<br>";
      $result= mysqli_query($connect,$query);
      if(!$result){
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo"<br>La requête a échoué: ".mysqli_error($connect);
        exit;
      }
      while($row_eleve_note=mysqli_fetch_row($result)){
        @$note=$_POST["$row_eleve_note[0]"];
        //echo $note;
        if (!empty($note)){
          //cas ou la note a été rempli par l'utilisateur ou est déjà existente (et donc rempli de base au niveau du formulaire)
          $query="UPDATE inscription SET note=$note WHERE ideleve=$row_eleve_note[0]";
          //echo "<br>$query<br>";
          $result2= mysqli_query($connect,$query);
          if(!$result2){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
        }else{
          //cas où la note n'a pas été remplie ou alors a été réinitialisée volontairement
          $query="UPDATE inscription SET note=-1 WHERE ideleve=$row_eleve_note[0]";
          //echo "<br>$query<br>";
          $result2= mysqli_query($connect,$query);
          if(!$result2){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
        }
      }
      echo"Les notes ont correctement été mise à jour";
      mysqli_close($connect);
    }else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("Erreur de saisie de données<br>");
      echo("<a href='validation_seance.php'> Veuillez refaire la requête</a><br>");
    }
  ?>
</body>
</html>
