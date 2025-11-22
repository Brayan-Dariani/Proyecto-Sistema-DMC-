<?php
require_once __DIR__ . '/db.php';

// ====================================================
// 1️⃣ ENDPOINT: resumen para el dashboard (JSON)
// ====================================================
if (isset($_GET['action']) && $_GET['action'] === 'resumen') {
    header('Content-Type: application/json');

    // Totales de ingresos y egresos
    $sql = "SELECT 
                SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) AS ingresos,
                SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) AS egresos
            FROM transacciones";
    $res = $conn->query($sql);
    $data = $res->fetch_assoc();

    // Conteo de productos en inventario
    $sqlInv = "SELECT COUNT(*) AS total_productos FROM inventarios";
    $resInv = $conn->query($sqlInv);
    $inv = $resInv->fetch_assoc();

    // Calcular saldo
    $data['saldo'] = $data['ingresos'] - $data['egresos'];
    $data['inventario'] = $inv['total_productos'];

    echo json_encode($data);
    exit;
}

// ====================================================
// 2️⃣ REPORTES FILTRABLES (HTML)
// ====================================================

$tipo = $_GET['tipo'] ?? 'transacciones';
$desde = $_GET['desde'] ?? null;
$hasta = $_GET['hasta'] ?? null;

if ($tipo === 'transacciones') {
    $sql = "SELECT t.id, t.descripcion, t.monto, t.tipo, t.fecha, u.usuario 
            FROM transacciones t 
            JOIN usuarios u ON t.usuario_id = u.id 
            WHERE 1=1";
} elseif ($tipo === 'inventarios') {
    $sql = "SELECT i.id, i.producto, i.cantidad, i.movimiento, i.fecha, u.usuario 
            FROM inventarios i 
            JOIN usuarios u ON i.usuario_id = u.id 
            WHERE 1=1";
} else {
    echo "<div class='alert alert-danger'>Tipo de reporte inválido.</div>";
    exit();
}

// Filtros de fecha
if ($desde && $hasta) {
    $sql .= " AND DATE(fecha) BETWEEN '$desde' AND '$hasta'";
} elseif ($desde) {
    $sql .= " AND DATE(fecha) >= '$desde'";
} elseif ($hasta) {
    $sql .= " AND DATE(fecha) <= '$hasta'";
}

$sql .= " ORDER BY fecha DESC";

$result = $conn->query($sql);

// ====================================================
// 3️⃣ CONSTRUCCIÓN DE TABLA HTML
// ====================================================
if ($result->num_rows > 0) {
    echo "<div class='card shadow'>";
    echo "<div class='card-body'>";
    echo "<table class='table table-striped table-bordered'>";
    echo "<thead class='table-dark'>";

    if ($tipo === 'transacciones') {
        echo "<tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Monto</th>
                <th>Tipo</th>
                <th>Usuario</th>
                <th>Fecha</th>
              </tr>";
    } else {
        echo "<tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Movimiento</th>
                <th>Usuario</th>
                <th>Fecha</th>
              </tr>";
    }

    echo "</thead><tbody>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $valor) {
            echo "<td>" . htmlspecialchars($valor) . "</td>";
        }
        echo "</tr>";
    }

    echo "</tbody></table>";
    echo "</div></div>";
} else {
    echo "<div class='alert alert-warning mt-3'>No se encontraron resultados para los filtros seleccionados.</div>";
}

$conn->close();
?>

