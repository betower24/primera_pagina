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
// Obtener los datos del formulario
$folio = $_POST['folio_php'];
$sill = $_POST['sill_php'];
$serie = $_POST['serie_php'];
$falla = $_POST['falla_php'];
$uu = $_POST['uu_php'];
$fecha = $_POST['fecha_php'];
$equipo = $_POST['equipo_php'];
$marca = $_POST['marca_php'];
$modelo = $_POST['modelo_php'];
$situacion = $_POST['situacion_php'];

$oficio = $_POST['oficioR_php'];
$tarjeta = $_POST['tarjetaR_php'];
$cei = $_POST['ceiR_php'];
$fca = $_POST['fcaR_php'];

$noOficio = $_POST['oficio_php'];
$fechaOficio = $_POST['fecha_oficio_php']; // Aquí recogemos el valor del select
$observacion = $_POST['observacion_php'];
$piezas = $_POST['piezas_php'];
$descripcion = $_POST['desc_php'];
$parte   = $_POST['parte_php'];
$num_serie = $_POST['num_serie_php'];
$reparacion = $_POST['reparacion_php'];
$fechaTermino = $_POST['termino_php'];
$responsable = $_POST['responsable_php'];
$verificacion = $_POST['verificacion_php'];

// Conectar a la base de datos
require('cone.php');

if (!$cn->connect_errno) {
    // Actualizar el registro con los nuevos valores
    $actualizar = $cn->query("UPDATE sti SET sill = '$sill', serie = '$serie', falla = '$falla', uu = '$uu', fecha = '$fecha', equipo = '$equipo', marca = '$marca', modelo = '$modelo', situacion = '$situacion' , oficio = '$oficio',noOficio = '$noOficio', fechaOficio = '$fechaOficio', observacion = '$observacion', piezas = '$piezas', reparacion = '$reparacion'  , fechaTermino = '$fechaTermino', responsable = '$responsable'  , verificacion = '$verificacion' WHERE folio = '$folio'");

    if ($actualizar) {
        // Si la actualización fue exitosa
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Registro Actualizado',
                text: 'El registro se actualizó correctamente.',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = 'SEDENA.HTML';
            });
        </script>";
    } else {
        // Si hubo un error al actualizar
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error',
                text: 'Hubo un error al actualizar el registro.',
                icon: 'error',
                confirmButtonText: 'Intentar de nuevo'
            });
        </script>";
    }

    // Cerrar la conexión
    $cn->close();
} else {
    echo "Error en la conexión a la base de datos.";
}


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener el valor del radio button seleccionado
    $oficioSeleccionado = isset($_POST['oficioR_php']) ? $_POST['oficioR_php'] : '';

    // Si se seleccionó algún valor, procesar la inserción en la base de datos
    if (!empty($oficioSeleccionado)) {
        // Aquí puedes incluir otros campos que quieras insertar junto con el valor del radio button
        $folio = 'ABC123'; // Este es un ejemplo, deberías tomarlo de los datos del formulario
        $sill = 'SILL001'; // Otro ejemplo

        // Query para insertar en la base de datos
        $sql = "INSERT INTO sti (folio, sill, oficio) VALUES ('$folio', '$sill', '$oficioSeleccionado')";

        if ($conn->query($sql) === TRUE) {
            echo "Registro guardado con éxito";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Por favor, selecciona una opción.";
    }
}

$conn->close();
?>
