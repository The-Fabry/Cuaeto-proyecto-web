<?php
include "models/conexion.php";
require_once "fpdf186/fpdf.php";
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 16);
$pdf->SetTitle("Reporte de Estudiantes", true);

$pdf->cell(40, 10, "Cedula", 1);
$pdf->cell(60, 10, "Nombre", 1);
$pdf->cell(80, 10, "Apellido", 1);

$sql = "SELECT * FROM estudiantes";
$respuesta = $conn->query($sql);
while ($fila = $respuesta->fetch_assoc()) {
    $pdf->Ln();
    $pdf->cell(40, 10, $fila["estCedula"], 1);
    $pdf->cell(60, 10, $fila["estNombre"], 1);
    $pdf->cell(80, 10, $fila["estApellido"], 1);
}

if (isset($_GET['descarga']) && $_GET['descarga'] == '1') {
    $pdf->Output('D', 'reporte_estudiantes.pdf');
} else {
    $pdf->Output('I', 'reporte_estudiantes.pdf');
}
?>