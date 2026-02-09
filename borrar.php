<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://fonts.googleapis.com/css2?family=Nosifer&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<?php 
require('cone.php');

// Obtener el valor de 'sill' desde el formulario
$CLAVE = isset($_POST['sill_php']) ? $_POST['sill_php'] : '';

if ($CLAVE != '') {
    // Consultar si existe un registro con el valor de 'sill'
    $buscar = $cn->query("SELECT * FROM sti WHERE sill = '$CLAVE'");

    if ($buscar && $buscar->num_rows > 0) {
        // Realizar la eliminación del registro
        $cn->query("DELETE FROM sti WHERE sill = '$CLAVE'");
        
        if ($cn->affected_rows > 0) {
            echo "Registro eliminado correctamente.";
        } else {
            echo "No se pudo eliminar el registro: " . $cn->error;
        }
    } else {
        echo "No existe el registro con sill = '$CLAVE'.";
    }
} else {
    echo "Debe ingresar un valor para 'sill'.";
}

$cn->close();
?>
