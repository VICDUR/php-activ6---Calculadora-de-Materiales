<?php
session_start();
include 'includes/header.php';
?>

<main>
    <h2>Resultados del Cálculo</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Cantidad total de mezcla
        $cantMezcla   = $_POST['cantMezcla'];

        // Valores unitarios ($) de cada material
        $valueCemento   = $_POST['valueCemento'];
        $valueYeso      = $_POST['valueYeso'];
        $valueAgua      = $_POST['valueAgua'];
        $valueAcronal   = $_POST['valueAcronal'];
        $valueMarmolina = $_POST['valueMarmolina'];
        $valueBorax     = $_POST['valueBorax'];

        // Porcentajes definidos
        $materiales = [
            ["nombre" => "Cemento",   "porcentaje" => 36, "valor" => $valueCemento],
            ["nombre" => "Yeso",      "porcentaje" => 26, "valor" => $valueYeso],
            ["nombre" => "Agua",      "porcentaje" => 18, "valor" => $valueAgua],
            ["nombre" => "Acronal",   "porcentaje" => 7,  "valor" => $valueAcronal],
            ["nombre" => "Marmolina", "porcentaje" => 10, "valor" => $valueMarmolina],
            ["nombre" => "Bórax",     "porcentaje" => 3,  "valor" => $valueBorax],
        ];

        // Guardar en sesión para exportar después
        $_SESSION['cantMezcla'] = $cantMezcla;
        $_SESSION['materiales'] = $materiales;

        // Calcular totales
        $totalCantidad = 0;
        $totalCosto = 0;

        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Material</th>
                <th>Porcentaje (%)</th>
                <th>Cantidad (g/lt)</th>
                <th>Valor $</th>
              </tr>";

        foreach ($materiales as $mat) {
            $cantidad = ($mat["porcentaje"] / 100) * $cantMezcla;
            $costo = $mat["valor"] * ($mat["porcentaje"] / 100);

            $totalCantidad += $cantidad;
            $totalCosto += $costo;

            echo "<tr>
                    <td>{$mat['nombre']}</td>
                    <td>{$mat['porcentaje']}%</td>
                    <td>" . number_format($cantidad, 2) . "</td>
                    <td>$" . number_format($costo, 2) . "</td>
                  </tr>";
        }

        echo "<tr>
                <th>Total</th>
                <th>100%</th>
                <th>" . number_format($totalCantidad, 2) . "</th>
                <th>$" . number_format($totalCosto, 2) . "</th>
              </tr>";
        echo "</table>";

        // Botones de exportación
        echo '<div style="margin-top:20px;">
                <a href="export_txt.php" class="btn">Descargar texto plano</a>
              </div>';

    } else {
        echo "<p>No se recibieron datos.</p>";
    }
    ?>
</main>

<?php include 'includes/footer.php'; ?>
