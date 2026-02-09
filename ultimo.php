<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <script>
        // Este bloque de código se ejecutará cuando el archivo PHP haya procesado los datos
        <?php

        require('cone.php'); // Asegúrate de que este archivo contiene la conexión a la base de datos.

        // Consultar el último registro de la base de datos
        $stmt_last = $cn->prepare("SELECT * FROM sti ORDER BY ID DESC LIMIT 1");
        if (!$stmt_last) {
            echo "Error en la preparación de la consulta: " . $cn->error;
            exit;
        }

        $stmt_last->execute();
        $result_last = $stmt_last->get_result();

        if ($result_last->num_rows > 0) {
            // Extraer el último registro
            $last_record = $result_last->fetch_assoc();

            // Convertir el registro a formato JSON
            $final_last = json_encode($last_record, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

            // Mostrar el SweetAlert con la información del último registro
            echo "
                Swal.fire({
                    title: 'Último Registro',
                    html: 'Información del último registro: <pre>$final_last</pre>',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirigir a otra página
                        window.location.href = 'SEDENA.HTML'; // Cambia 'nueva_pagina.php' por la URL a la que quieras redirigir
                    }
                });
            ";
        } else {
            echo "No hay registros en la base de datos.";
        }

        // Cierra la declaración
        $stmt_last->close();
        ?>
    </script>
</body>
</html>

</body>
</html>
