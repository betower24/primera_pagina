<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://fonts.googleapis.com/css2?family=Nosifer&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
</body>
</html>
<?php

require('cone.php'); // Asegúrate de que este archivo contiene la conexión a la base de datos.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los dos últimos registros de la tabla 'sti'
    $stmt_last_two = $cn->prepare("SELECT * FROM sti ORDER BY ID DESC LIMIT 2");

    if (!$stmt_last_two) {
        echo "Error en la preparación de la consulta: " . $cn->error;
        exit;
    }

    $stmt_last_two->execute();
    $result_last_two = $stmt_last_two->get_result();

    if ($result_last_two->num_rows == 2) {
        // Recuperar los dos últimos registros (último y penúltimo)
        $records = $result_last_two->fetch_all(MYSQLI_ASSOC);
        $last_record = $records[0]; // Último registro
        $previous_record = $records[1]; // Penúltimo registro

        // Convertir los registros a formato JSON para pasarlos al SweetAlert
        $final_last = json_encode($last_record, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        $final_previous = json_encode($previous_record, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        // Mostrar los registros en una alerta usando SweetAlert y redirigir a otra página después de aceptar
        echo "<script>
            Swal.fire({
                title: 'Registro Encontrado',
                html: 'Registro Anterior: <pre>$final_previous</pre>',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirigir a otra página
                    window.location.href = 'SEDENA.HTML'; // Cambia 'nueva_pagina.php' a la URL que desees
                }
            });
        </script>";

    } else {
        echo "<div>No se encontraron suficientes registros en la base de datos.</div>";
    }

    // Cierra la declaración
    $stmt_last_two->close();
}

?>





