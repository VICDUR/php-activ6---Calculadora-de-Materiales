<?php
session_start();

if (!isset($_SESSION['materiales']) || !isset($_SESSION['cantMezcla'])) {
    die("No hay datos para exportar.");
}

$materiales = $_SESSION['materiales'];
$cantMezcla = $_SESSION['cantMezcla'];

// Cabeceras para forzar descarga
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="resultado_calculo.txt"');

// Encabezado
$output = "Resultados del Cálculo\n";
$output .= str_repeat("=", 70) . "\n";
$output .= sprintf("%-12s %-12s %-15s %s\n", "Material", "Porcentaje", "Cantidad (g/lt)", "Valor $");
$output .= str_repeat("=", 70) . "\n";

$totalCantidad = 0;
$totalCosto = 0;

// Filas de datos
foreach ($materiales as $mat) {
    $cantidad = ($mat["porcentaje"] / 100) * $cantMezcla;
    $costo = $mat["valor"] * ($mat["porcentaje"] / 100);

    $totalCantidad += $cantidad;
    $totalCosto += $costo;

    $output .= sprintf(
        "%-12s %-12s %-15s %s\n",
        $mat['nombre'] . " " . $mat['porcentaje'] . "%",
        number_format($mat['porcentaje'], 0) . "%",
        number_format($cantidad, 2),
        "$" . number_format($costo, 2)
    );
}

// Totales
$output .= str_repeat("=", 70) . "\n";
$output .= sprintf(
    "%-12s %-12s %-15s %s\n",
    "TOTAL",
    "100%",
    number_format($totalCantidad, 2),
    "$" . number_format($totalCosto, 2)
);

// Imprimir para descargar
echo $output;
?>
