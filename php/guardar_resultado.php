<?php
include("bd.php");
include("seguridad.php");

$id_usuario = $_SESSION['id_usuario'];  
$id_desafio = $_POST['id_desafio'];
$resultado = $_POST['resultado'];

// Buscar cuántos puntos vale ese desafío
$sql = "SELECT puntos_recompensa FROM desafio WHERE id_desafio = '$id_desafio'";
$res = mysqli_query($conexion, $sql);
$row = mysqli_fetch_assoc($res);
$puntos = $row['puntos_recompensa'];

// Revisar si ya existe un registro para este usuario y desafío
$sql_check = "SELECT puntos_ganados FROM usuario_desafio 
              WHERE id_usuario='$id_usuario' AND id_desafio='$id_desafio'";
$res_check = mysqli_query($conexion, $sql_check);

if (mysqli_num_rows($res_check) > 0) {
    $row_check = mysqli_fetch_assoc($res_check);
    // Si ya tiene puntos (mayores a 0), no volver a dar
    if ($row_check['puntos_ganados'] > 0) {
        // Mantener lo que ya tenía
        $puntos_ganados = $row_check['puntos_ganados'];
    } else {
        // Si nunca ganó, puede actualizar ahora
        $puntos_ganados = ($resultado == "ganaste") ? $puntos : 0;
        $sql_update = "UPDATE usuario_desafio 
                       SET estado='$resultado', puntos_ganados='$puntos_ganados' 
                       WHERE id_usuario='$id_usuario' AND id_desafio='$id_desafio'";
        mysqli_query($conexion, $sql_update);
    }
} else {
    // Primera vez que juega este desafío → insertar
    $puntos_ganados = ($resultado == "ganaste") ? $puntos : 0;
    $sql_insert = "INSERT INTO usuario_desafio (id_usuario, id_desafio, estado, puntos_ganados)
                   VALUES ('$id_usuario', '$id_desafio', '$resultado', '$puntos_ganados')";
    mysqli_query($conexion, $sql_insert);
}

// Actualizar puntos totales del usuario
$sql3 = "UPDATE usuario 
         SET puntos_totales = (SELECT SUM(puntos_ganados) FROM usuario_desafio WHERE id_usuario = '$id_usuario')
         WHERE id_usuario = '$id_usuario'";
mysqli_query($conexion, $sql3);
?>
