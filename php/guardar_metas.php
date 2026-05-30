<?php
include("bd.php");
include("seguridad.php"); // 🔹 asegura que el usuario esté logueado

$id_usuario = $_SESSION['id_usuario']; // tomamos el id del usuario activo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $meta = $_POST['meta'];
    $ahorrado = $_POST['ahorrado'];

    // Verificar si ya existe una meta para este usuario
    $query = "SELECT * FROM meta WHERE id_usuario = $id_usuario";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Ya tiene una meta → no permitir crear otra
        echo "<script>alert('Ya tienes una meta activa. Elimina la actual para crear otra.'); window.location='metas.php';</script>";
    } else {
        // Insertar nueva meta con relación al usuario
        $insert = "INSERT INTO meta (nombre_meta, monto_objetivo, monto_actual, id_usuario) 
                   VALUES ('$nombre', '$meta', '$ahorrado', '$id_usuario')";
        mysqli_query($conn, $insert);

        header("Location: metas.php");
        exit();
    }
}
?>
