<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit();
}

require_once __DIR__ . '/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

switch ($action) {
    case 'crear':
        crearTransaccion($conn, $usuario_id);
        break;
    
    case 'editar':
        editarTransaccion($conn);
        break;
    
    case 'eliminar':
        eliminarTransaccion($conn);
        break;
    
    case 'obtener':
        obtenerTransaccion($conn);
        break;
    
    case 'totales':
        obtenerTotales($conn);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

// ========== CREAR TRANSACCIÓN ==========
function crearTransaccion($conn, $usuario_id) {
    $descripcion = trim($_POST['descripcion'] ?? '');
    $monto = floatval($_POST['monto'] ?? 0);
    $tipo = trim($_POST['tipo'] ?? '');
    $categoria_id = intval($_POST['categoria_id'] ?? 0);
    $numero_comprobante = trim($_POST['numero_comprobante'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');
    
    // Validaciones
    if (empty($descripcion) || $monto <= 0 || !in_array($tipo, ['ingreso', 'egreso'])) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        return;
    }
    
    if ($categoria_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Debe seleccionar una categoría contable']);
        return;
    }
    
    // Generar número de comprobante automático si no se proporciona
    if (empty($numero_comprobante)) {
        $year = date('Y');
        $sqlCount = "SELECT COUNT(*) as total FROM transacciones WHERE YEAR(fecha) = $year";
        $count = $conn->query($sqlCount)->fetch_assoc()['total'];
        $numero_comprobante = 'COMP-' . $year . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    }
    
    $sql = "INSERT INTO transacciones (numero_comprobante, descripcion, monto, tipo, categoria_id, observaciones, usuario_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsssi", $numero_comprobante, $descripcion, $monto, $tipo, $categoria_id, $observaciones, $usuario_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Transacción registrada exitosamente',
            'id' => $conn->insert_id,
            'comprobante' => $numero_comprobante
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== EDITAR TRANSACCIÓN ==========
function editarTransaccion($conn) {
    $id = intval($_POST['id'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $monto = floatval($_POST['monto'] ?? 0);
    $tipo = trim($_POST['tipo'] ?? '');
    $categoria_id = intval($_POST['categoria_id'] ?? 0);
    $numero_comprobante = trim($_POST['numero_comprobante'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');
    
    if ($id <= 0 || empty($descripcion) || $monto <= 0 || !in_array($tipo, ['ingreso', 'egreso'])) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        return;
    }
    
    if ($categoria_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Debe seleccionar una categoría contable']);
        return;
    }
    
    $sql = "UPDATE transacciones 
            SET numero_comprobante = ?, descripcion = ?, monto = ?, tipo = ?, categoria_id = ?, observaciones = ?
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsisi", $numero_comprobante, $descripcion, $monto, $tipo, $categoria_id, $observaciones, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Transacción actualizada exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== ELIMINAR TRANSACCIÓN ==========
function eliminarTransaccion($conn) {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    $sql = "DELETE FROM transacciones WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Transacción eliminada']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar']);
    }
    
    $stmt->close();
}

// ========== OBTENER TRANSACCIÓN (para editar) ==========
function obtenerTransaccion($conn) {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    $sql = "SELECT id, numero_comprobante, descripcion, monto, tipo, categoria_id, observaciones 
            FROM transacciones WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Transacción no encontrada']);
    }
    
    $stmt->close();
}

// ========== OBTENER TOTALES ==========
function obtenerTotales($conn) {
    $sql = "SELECT 
                SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) as total_ingresos,
                SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) as total_egresos
            FROM transacciones";
    
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    
    $ingresos = floatval($row['total_ingresos'] ?? 0);
    $egresos = floatval($row['total_egresos'] ?? 0);
    
    echo json_encode([
        'success' => true,
        'ingresos' => $ingresos,
        'egresos' => $egresos,
        'balance' => $ingresos - $egresos
    ]);
}

$conn->close();
?>