<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <?php
      @$idseance=$_POST["idseance"];
      @$ideleve=$_POST["ideleve"];
      if (!empty($idseance)&&!empty($ideleve)){
        include ("connexion.php");//connexion a la BDD
        $query="SELECT nom, prenom FROM eleves WHERE ideleve=$ideleve"; //sert a aller chercher le nom et le prénom de l'élève
        //echo "<br>$query<br>";
        $result= mysqli_query($connect,$query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $roweleve=mysqli_fetch_row($result);
        $query="SELECT themes.nom, seances.DateSeance, seances.EffMax
        FROM seances INNER JOIN themes ON seances.idtheme=themes.idtheme
        WHERE idseance=$idseance";
        // permet d'aller chercher le nom du theme, la date et l'effectif max de la séance
        //echo "<br>$query<br>";
        $result=mysqli_query($connect,$query);
        if(!$result){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
        }
        $row_donnee=mysqli_fetch_row($result);
        echo("<h2>Inscription de <span class='mato'>l'élève</span> $roweleve[1] $roweleve[0]<br> dans la <span class='mato'>séance</span> $row_donnee[0] du $row_donnee[1]</h2><br>");
        //affiche prénom nom de l'élève et le thème de la séance
        $effectifmax=$row_donnee[2];
        $query="SELECT * FROM inscription WHERE $idseance=idseance";
        //echo "<br>$query<br>";
        $result= mysqli_query($connect,$query);
        if (!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $nbr_inscription=mysqli_num_rows($result); //correspond aux nombres d'inscription a une séance
        if ($effectifmax<=$nbr_inscription){
          echo"Erreur la séance est pleine<br>";
          echo"Veuillez inscrire l'élève à une autre <a href='inscription_eleve.php'>séance</a><br>";
          exit;
        }
        $query="SELECT * FROM inscription WHERE $idseance=idseance AND $ideleve=ideleve";
        //verification si l'élève n'est pas déjà inscrit
        //echo "<br>$query<br>";
        $result= mysqli_query($connect,$query);
        if (!$result){
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $deja_inscrit=mysqli_num_rows($result);
        if($deja_inscrit>=1){
          echo"L'élève est déjà inscrit<br>";
          echo("<a href='accueil.html'> retour à l'accueil</a><br>");
          exit;
        }
        $query="insert into inscription values (\"$idseance\", \"$ideleve\", \"-1\")";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        echo "<br>L'inscription à correctement été effectuée<br>";
        mysqli_close($connect);
      }else{
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo("Erreur de la saisie de données<br>");
        echo("<a href='inscription_eleve.php'> Veuillez refaire la requête</a><br>");
      }
    ?>
  </body>
</html>
