<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->


<?php
include("bd.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM Meta WHERE id_meta=$id";
    mysqli_query($conn, $query);

    header("Location: metas.php");
    exit();
}
?>
