<?php
require_once __DIR__ . '/db.php';

// ====================================================
// 1️⃣ RESUMEN PARA DASHBOARD (JSON)
// ====================================================
if (isset($_GET['action']) && $_GET['action'] === 'resumen') {
    header('Content-Type: application/json; charset=utf-8');

    $sql = "SELECT 
                COALESCE(SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END), 0) AS ingresos,
                COALESCE(SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END), 0) AS egresos
            FROM transacciones";
    $res = $conn->query($sql);
    $data = $res ? $res->fetch_assoc() : ['ingresos' => 0, 'egresos' => 0];

    $sqlInv = "SELECT COUNT(*) AS total_productos FROM inventarios";
    $resInv = $conn->query($sqlInv);
    $inv = $resInv ? $resInv->fetch_assoc() : ['total_productos' => 0];

    $data['saldo'] = $data['ingresos'] - $data['egresos'];
    $data['inventario'] = $inv['total_productos'];

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ====================================================
// 2️⃣ DATOS PARA GRÁFICOS DIARIOS (JSON)
// ====================================================
if (isset($_GET['action']) && $_GET['action'] === 'graficos') {
    header('Content-Type: application/json; charset=utf-8');
    
    $period = isset($_GET['period']) ? intval($_GET['period']) : 30;
    
    // Consulta de datos por día
    $sql = "SELECT 
                DATE(fecha) as fecha,
                COALESCE(SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END), 0) AS ingresos,
                COALESCE(SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END), 0) AS egresos
            FROM transacciones
            WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL $period DAY)
            GROUP BY DATE(fecha)
            ORDER BY fecha ASC";
    
    $result = $conn->query($sql);
    
    $fechas = [];
    $ingresos = [];
    $egresos = [];
    $totalIngresos = 0;
    $totalEgresos = 0;
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fechas[] = date('d/m', strtotime($row['fecha']));
            $ingresos[] = floatval($row['ingresos']);
            $egresos[] = floatval($row['egresos']);
            $totalIngresos += floatval($row['ingresos']);
            $totalEgresos += floatval($row['egresos']);
        }
    }
    
    echo json_encode([
        'fechas' => $fechas,
        'ingresos' => $ingresos,
        'egresos' => $egresos,
        'totalIngresos' => $totalIngresos,
        'totalEgresos' => $totalEgresos
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ====================================================
// 3️⃣ DATOS PARA GRÁFICO MENSUAL (JSON)
// ====================================================
if (isset($_GET['action']) && $_GET['action'] === 'graficos_mensual') {
    header('Content-Type: application/json; charset=utf-8');
    
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
    
    // Inicializar arrays de 12 meses
    $ingresosMensuales = array_fill(0, 12, 0);
    $egresosMensuales = array_fill(0, 12, 0);
    
    // Consulta por mes
    $sql = "SELECT 
                MONTH(fecha) as mes,
                SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) AS ingresos,
                SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) AS egresos
            FROM transacciones
            WHERE YEAR(fecha) = $year
            GROUP BY MONTH(fecha)
            ORDER BY mes ASC";
    
    $result = $conn->query($sql);
    
    $totalIngresos = 0;
    $totalEgresos = 0;
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $mesIndex = intval($row['mes']) - 1; // 0-11
            $ingresosMensuales[$mesIndex] = floatval($row['ingresos']);
            $egresosMensuales[$mesIndex] = floatval($row['egresos']);
            $totalIngresos += floatval($row['ingresos']);
            $totalEgresos += floatval($row['egresos']);
        }
    }
    
    echo json_encode([
        'ingresosMensuales' => $ingresosMensuales,
        'egresosMensuales' => $egresosMensuales,
        'totalIngresos' => $totalIngresos,
        'totalEgresos' => $totalEgresos,
        'year' => $year
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ====================================================
// 4️⃣ REPORTES DETALLADOS (HTML)
// ====================================================
$tipo = $_GET['tipo'] ?? 'transacciones';
$movimiento = $_GET['movimiento'] ?? '';
$desde = $_GET['desde'] ?? null;
$hasta = $_GET['hasta'] ?? null;

$valoresPermitidos = ['transacciones', 'inventarios'];
if (!in_array($tipo, $valoresPermitidos)) {
    echo "<div class='alert alert-danger'>Tipo de reporte inválido.</div>";
    exit;
}

if ($tipo === 'transacciones') {
    $sql = "SELECT t.id AS ID, t.descripcion AS Descripción, t.monto AS Monto, 
                   t.tipo AS Tipo, u.usuario AS Usuario, t.fecha AS Fecha
            FROM transacciones t
            JOIN usuarios u ON t.usuario_id = u.id
            WHERE 1=1";
} else {
    $sql = "SELECT i.id AS ID, i.producto AS Producto, i.cantidad AS Cantidad, 
                   i.movimiento AS Movimiento, u.usuario AS Usuario, i.fecha AS Fecha
            FROM inventarios i
            JOIN usuarios u ON i.usuario_id = u.id
            WHERE 1=1";
    
    // Filtro adicional de movimiento para inventarios
    if ($movimiento && in_array($movimiento, ['entrada', 'salida'])) {
        $sql .= " AND i.movimiento = '" . $conn->real_escape_string($movimiento) . "'";
    }
}

// Filtros de fecha
if ($desde && $hasta) {
    $sql .= " AND DATE(fecha) BETWEEN '" . $conn->real_escape_string($desde) . "' AND '" . $conn->real_escape_string($hasta) . "'";
} elseif ($desde) {
    $sql .= " AND DATE(fecha) >= '" . $conn->real_escape_string($desde) . "'";
} elseif ($hasta) {
    $sql .= " AND DATE(fecha) <= '" . $conn->real_escape_string($hasta) . "'";
}

$sql .= " ORDER BY fecha DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<div class='card shadow'><div class='card-body'><div class='table-responsive'>";
    echo "<table class='table table-hover table-striped table-bordered align-middle'>";
    echo "<thead class='table-dark text-center'>";

    $campos = array_keys($result->fetch_assoc());
    echo "<tr>";
    foreach ($campos as $columna) {
        echo "<th>" . htmlspecialchars($columna) . "</th>";
    }
    echo "</tr></thead><tbody>";

    $result->data_seek(0);
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $valor) {
            echo "<td>" . htmlspecialchars($valor) . "</td>";
        }
        echo "</tr>";
    }

    echo "</tbody></table></div></div></div>";
} else {
    echo "<div class='alert alert-warning mt-3'><i class='bi bi-exclamation-triangle'></i> No se encontraron resultados para los filtros seleccionados.</div>";
}

$conn->close();
?>

