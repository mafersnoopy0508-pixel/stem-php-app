<?php
// Aplicación STEM: Simulador de Lanzamiento de Proyectiles (Física)
$v0 = isset($_POST['v0']) ? floatval($_POST['v0']) : 25; // Velocidad inicial m/s
$angle = isset($_POST['angle']) ? floatval($_POST['angle']) : 45; // Ángulo en grados
$g = 9.81; // Constante de Gravedad m/s^2

// Fórmulas Físicas
$rad = deg2rad($angle);
$t_total = (2 * $v0 * sin($rad)) / $g;
$h_max = (pow($v0 * sin($rad), 2)) / (2 * $g);
$range_max = (pow($v0, 2) * sin(2 * $rad)) / $g;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Simulador STEM - Movimiento Parabólico</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #f0f4f8; color: #333; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
        h1 { color: #1a365d; text-align: center; font-size: 22px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #3182ce; color: white; padding: 10px 15px; border: none; border-radius: 4px; width: 100%; cursor: pointer; font-size: 16px; }
        button:hover { background: #2b6cb0; }
        .results { margin-top: 20px; padding: 15px; background: #e2e8f0; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border-bottom: 1px solid #cbd5e0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔬 Simulador de Cinemática STEM</h1>
        <form method="POST">
            <div class="form-group">
                <label>Velocidad Inicial (m/s):</label>
                <input type="number" name="v0" step="0.1" value="<?php echo $v0; ?>" required>
            </div>
            <div class="form-group">
                <label>Ángulo de Lanzamiento (°):</label>
                <input type="number" name="angle" step="1" min="1" max="89" value="<?php echo $angle; ?>" required>
            </div>
            <button type="submit">Calcular Trayectoria</button>
        </form>

        <div class="results">
            <h3>Resultados Teóricos (g = 9.81 m/s²):</h3>
            <table>
                <tr><td><b>Tiempo de Vuelo:</b></td><td><?php echo number_format($t_total, 2); ?> s</td></tr>
                <tr><td><b>Altura Máxima (H):</b></td><td><?php echo number_format($h_max, 2); ?> m</td></tr>
                <tr><td><b>Alcance Máximo (R):</b></td><td><?php echo number_format($range_max, 2); ?> m</td></tr>
            </table>
        </div>
    </div>
</body>
</html>
