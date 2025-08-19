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
      include ("connexion.php");
      $query="SELECT * FROM eleves WHERE nom=\"$nom\" AND prenom=\"$prenom\""; // va chercher un thème ayant le même nom
      //echo "<br>$query2<br>";
      $result=mysqli_query($connect, $query);
      if(!$result){
        echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
        echo"<br>La requête a échoué: ".mysqli_error($connect);
        exit;
      }
      // verification s'il' n'existe pas déjà un élève avec le meme nom (utilisation du while dans le cas ou plusieurs personnes du meme nom existe)
      if(mysqli_num_rows($result)>=1){
        //cas ou il existe déjà un élève avec le même nom
        while($row=mysqli_fetch_row($result)){
          echo"$prenom $nom né(e) le $row[3] existe déjà et s'est inscris le $row[4]<br>";
        }
        echo"Voulez vous quand même ajouter $prenom $nom né(e) le $datedenaissance ?";
        echo"<form method='POST' action='ajouter_eleve.php'>
        <INPUT type='hidden' name='name' value='$nom'>
        <INPUT type='hidden' name='prenom' value='$prenom'>
        <INPUT type='hidden' name='datenaissance' value='$datedenaissance'>
        <br><INPUT type='submit' value='Oui'><br>
        </form>
        <a href='accueil.html' target='accueil'><button>Non</button></a><br>";//on renvoi un formulaire vers une page simple d'ajout ou on retourn a l'acceuil
      }else{
        //cas simple d'ajout d'élève
        date_default_timezone_set('Europe/Paris');
        $date=date("Y\-m\-d");
        //echo("<br>la date est: $date<br>");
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
      }
    }else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("Un des champs n'est pas rempli.<br>");
      echo("<a href='ajout_eleve.html'> Veuillez reremplir le formulaire</a><br>");
    }
  ?>
</body>
</html>
