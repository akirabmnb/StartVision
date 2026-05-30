<?php
include("bd.php");
include("seguridad.php");

$id_usuario = $_SESSION['id_usuario'];
$id_desafio = 1;   // este es el desafío 1
$puntos = 20;      // recompensa del desafío fácil

// Revisar si ya existe un registro para este usuario y desafío
$sql_check = "SELECT puntos_ganados FROM usuario_desafio 
              WHERE id_usuario='$id_usuario' AND id_desafio='$id_desafio'";
$res_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($res_check) > 0) {
    $row_check = mysqli_fetch_assoc($res_check);
    // Si ya tiene puntos (mayores a 0), mostrar mensaje y no sumar más
    if ($row_check['puntos_ganados'] > 0) {
        echo "<script>alert('⚠️ Ya no puedes sumar más puntos porque ya completaste este desafío.'); window.location='ranking.php';</script>";
        exit;
    } else {
        // Si nunca ganó, puede actualizar ahora
        $sql_update = "UPDATE usuario_desafio 
                       SET estado='Completado', puntos_ganados='$puntos' 
                       WHERE id_usuario='$id_usuario' AND id_desafio='$id_desafio'";
        mysqli_query($conn, $sql_update);
        echo "<script>alert('✅ Se sumaron $puntos puntos del Desafío 1'); window.location='ranking.php';</script>";
        exit;
    }
} else {
    // Primera vez que juega este desafío → insertar
    $sql_insert = "INSERT INTO usuario_desafio (id_usuario, id_desafio, estado, puntos_ganados)
                   VALUES ('$id_usuario', '$id_desafio', 'Completado', '$puntos')";
    mysqli_query($conn, $sql_insert);
    echo "<script>alert('✅ Se sumaron $puntos puntos del Desafío 1'); window.location='ranking.php';</script>";
    exit;
}
?>
