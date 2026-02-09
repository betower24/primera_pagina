<?php
require('cone.php');

$folio = $_POST['folio_php'];

if (!$cn->connect_errno) {
    $consulta = $cn->query("SELECT * FROM sti WHERE folio = '$folio'");

    if ($consulta->num_rows > 0) {
        $registro = $consulta->fetch_assoc();
        echo json_encode([
            'exito' => true,
            'folio' => $registro['folio'],
            'sill' => $registro['sill'],
            'serie' => $registro['serie'],
            'falla' => $registro['falla'],
            'uu' => $registro['uu'],
            'fecha' => $registro['fecha'],
            'equipo' => $registro['equipo'],
            'marca' => $registro['marca'],
            'modelo' => $registro['modelo'],
            'situacion' => $registro['situacion'],
            'noOficio' => $registro['noOficio'],
            'fechaOficio' => $registro['fechaOficio'],
            'observacion' => $registro['observacion'],
            'piezas' => $registro['piezas'],
            'descripcion' => $registro['descripcion'],
            'parte' => $registro['parte'],
            'num_serie' => $registro['num_serie'],
            'reparacion' => $registro['reparacion'],
            'fechaTermino' => $registro['fechaTermino'],
            'responsable' => $registro['responsable'],
            'verificacion' => $registro['verificacion'],
            'oficio' => $registro['oficio']
        ]);
    } else {
        echo json_encode(['exito' => false]);
    }
    $cn->close();
} else {
    echo json_encode(['exito' => false]);
}
?>
