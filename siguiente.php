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
    // Obtener el último registro de la tabla (con el ID más alto)
    $stmt_last = $cn->prepare("SELECT * FROM sti ORDER BY ID DESC LIMIT 1");

    if (!$stmt_last) {
        echo "Error en la preparación de la consulta: " . $cn->error;
        exit;
    }

    $stmt_last->execute();
    $result_last = $stmt_last->get_result();

    if ($result_last->num_rows > 0) {
        $last_record = $result_last->fetch_assoc(); // Último registro
        $last_id = $last_record['ID']; // ID del último registro

        // Obtener el registro anterior (ID - 1)
        $stmt_previous = $cn->prepare("SELECT * FROM sti WHERE ID = ? LIMIT 1");
        $previousID = $last_id - 1;
        $stmt_previous->bind_param("i", $previousID);
        $stmt_previous->execute();
        $result_previous = $stmt_previous->get_result();

        if ($result_previous->num_rows > 0) {
            $previous_record = $result_previous->fetch_assoc(); // Registro anterior
            $previous_id = $previous_record['ID']; // ID del registro anterior

            // Obtener el siguiente registro al anterior (ID + 1)
            $stmt_next = $cn->prepare("SELECT * FROM sti WHERE ID = ? LIMIT 1");
            $nextID = $previous_id + 1;
            $stmt_next->bind_param("i", $nextID);
            $stmt_next->execute();
            $result_next = $stmt_next->get_result();

            if ($result_next->num_rows > 0) {
                $next_record = $result_next->fetch_assoc(); // Registro siguiente al anterior
            } else {
                $next_record = null; // No hay siguiente registro
            }

        } else {
            $previous_record = null; // No hay registro anterior
            $next_record = null;
        }

        // Convertir el siguiente registro al anterior a formato JSON para mostrarlo en SweetAlert
        $final_next = $next_record ? json_encode($next_record, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) : 'No hay siguiente registro';

        // Mostrar el siguiente registro al anterior en una alerta usando SweetAlert
        echo "<script>
            Swal.fire({
                title: 'Siguiente al Anterior Registro',
                html: 'Siguiente Registro: <pre>$final_next</pre>',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirigir a otra página si lo deseas
                    window.location.href = 'SEDENA.HTML'; // Cambia 'nueva_pagina.php' a la URL que desees
                }
            });
        </script>";

    } else {
        echo "<div>No se encontraron registros en la base de datos.</div>";
    }

    // Cierra las declaraciones
    $stmt_last->close();
    $stmt_previous->close();
    $stmt_next->close();
}

?>
