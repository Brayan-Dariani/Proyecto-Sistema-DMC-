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
        crearMovimiento($conn, $usuario_id);
        break;
    
    case 'eliminar':
        eliminarMovimiento($conn);
        break;
    
    case 'stock':
        obtenerStock($conn);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

// ========== CREAR MOVIMIENTO ==========
function crearMovimiento($conn, $usuario_id) {
    $producto = trim($_POST['producto'] ?? '');
    $cantidad = intval($_POST['cantidad'] ?? 0);
    $movimiento = trim($_POST['movimiento'] ?? '');
    
    // Validaciones
    if (empty($producto)) {
        echo json_encode(['success' => false, 'message' => 'El nombre del producto es requerido']);
        return;
    }
    
    if ($cantidad <= 0) {
        echo json_encode(['success' => false, 'message' => 'La cantidad debe ser mayor a 0']);
        return;
    }
    
    if (!in_array($movimiento, ['entrada', 'salida'])) {
        echo json_encode(['success' => false, 'message' => 'Tipo de movimiento inválido']);
        return;
    }
    
    // Verificar stock disponible si es salida
    if ($movimiento === 'salida') {
        $sqlStock = "SELECT SUM(CASE WHEN movimiento = 'entrada' THEN cantidad ELSE -cantidad END) as stock 
                     FROM inventarios 
                     WHERE producto = ?";
        $stmt = $conn->prepare($sqlStock);
        $stmt->bind_param("s", $producto);
        $stmt->execute();
        $result = $stmt->get_result();
        $stockActual = $result->fetch_assoc()['stock'] ?? 0;
        $stmt->close();
        
        if ($stockActual < $cantidad) {
            echo json_encode([
                'success' => false, 
                'message' => "Stock insuficiente. Disponible: $stockActual unidades"
            ]);
            return;
        }
    }
    
    // Insertar movimiento
    $sql = "INSERT INTO inventarios (producto, cantidad, movimiento, usuario_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisi", $producto, $cantidad, $movimiento, $usuario_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Movimiento registrado exitosamente',
            'id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== ELIMINAR MOVIMIENTO ==========
function eliminarMovimiento($conn) {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    // Verificar que el movimiento existe
    $sqlVerif = "SELECT id FROM inventarios WHERE id = ?";
    $stmt = $conn->prepare($sqlVerif);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Movimiento no encontrado']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Eliminar
    $sql = "DELETE FROM inventarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Movimiento eliminado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== OBTENER STOCK ACTUAL ==========
function obtenerStock($conn) {
    $producto = $_GET['producto'] ?? '';
    
    if (empty($producto)) {
        echo json_encode(['success' => false, 'message' => 'Producto no especificado']);
        return;
    }
    
    $sql = "SELECT SUM(CASE WHEN movimiento = 'entrada' THEN cantidad ELSE -cantidad END) as stock 
            FROM inventarios 
            WHERE producto = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $producto);
    $stmt->execute();
    $result = $stmt->get_result();
    $stock = $result->fetch_assoc()['stock'] ?? 0;
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'producto' => $producto,
        'stock' => max(0, $stock)
    ]);
}

$conn->close();
?>