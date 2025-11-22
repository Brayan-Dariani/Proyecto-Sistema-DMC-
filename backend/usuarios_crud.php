<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit();
}

// Verificar que sea gerente general
if ($_SESSION['rol'] !== 'gerente general') {
    echo json_encode(['success' => false, 'message' => 'No tiene permisos']);
    exit();
}

require_once __DIR__ . '/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'listar':
        listarUsuarios($conn);
        break;
    
    case 'obtener':
        obtenerUsuario($conn);
        break;
    
    case 'crear':
        crearUsuario($conn);
        break;
    
    case 'editar':
        editarUsuario($conn);
        break;
    
    case 'eliminar':
        eliminarUsuario($conn);
        break;
    
    case 'estadisticas':
        obtenerEstadisticas($conn);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

// ========== LISTAR USUARIOS ==========
function listarUsuarios($conn) {
    $sql = "SELECT id, nombre, usuario, rol, creado_en FROM usuarios ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $usuarios = [];
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $usuarios]);
}

// ========== OBTENER USUARIO ==========
function obtenerUsuario($conn) {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    $sql = "SELECT id, nombre, usuario, rol FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    }
    
    $stmt->close();
}

// ========== CREAR USUARIO ==========
function crearUsuario($conn) {
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $rol = trim($_POST['rol'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($usuario) || empty($clave) || empty($rol)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
        return;
    }
    
    if (strlen($clave) < 4) {
        echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 4 caracteres']);
        return;
    }
    
    if (!in_array($rol, ['gerente general', 'contador', 'asistente_contable'])) {
        echo json_encode(['success' => false, 'message' => 'Rol no válido']);
        return;
    }
    
    // Verificar si el usuario ya existe
    $sqlCheck = "SELECT id FROM usuarios WHERE usuario = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $usuario);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    
    if ($resultCheck->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe']);
        $stmtCheck->close();
        return;
    }
    $stmtCheck->close();
    
    // Insertar usuario
    $sql = "INSERT INTO usuarios (nombre, usuario, clave, rol) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $usuario, $clave, $rol);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Usuario creado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al crear usuario: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== EDITAR USUARIO ==========
function editarUsuario($conn) {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $rol = trim($_POST['rol'] ?? '');
    
    // Validaciones
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    if (empty($nombre) || empty($usuario) || empty($rol)) {
        echo json_encode(['success' => false, 'message' => 'Nombre, usuario y rol son requeridos']);
        return;
    }
    
    if (!in_array($rol, ['gerente general', 'contador', 'asistente_contable'])) {
        echo json_encode(['success' => false, 'message' => 'Rol no válido']);
        return;
    }
    
    // Verificar si el usuario existe en otro registro
    $sqlCheck = "SELECT id FROM usuarios WHERE usuario = ? AND id != ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("si", $usuario, $id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    
    if ($resultCheck->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe']);
        $stmtCheck->close();
        return;
    }
    $stmtCheck->close();
    
    // Actualizar con o sin contraseña
    if (!empty($clave)) {
        if (strlen($clave) < 4) {
            echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 4 caracteres']);
            return;
        }
        $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, clave = ?, rol = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $usuario, $clave, $rol, $id);
    } else {
        $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, rol = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $nombre, $usuario, $rol, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== ELIMINAR USUARIO ==========
function eliminarUsuario($conn) {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        return;
    }
    
    // No permitir eliminar al usuario actual
    if ($id == $_SESSION['usuario_id']) {
        echo json_encode(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta']);
        return;
    }
    
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar: ' . $conn->error]);
    }
    
    $stmt->close();
}

// ========== OBTENER ESTADÍSTICAS ==========
function obtenerEstadisticas($conn) {
    $sql = "SELECT 
                SUM(CASE WHEN rol = 'gerente general' THEN 1 ELSE 0 END) as gerentes,
                SUM(CASE WHEN rol = 'contador' THEN 1 ELSE 0 END) as contadores,
                SUM(CASE WHEN rol = 'asistente_contable' THEN 1 ELSE 0 END) as asistentes
            FROM usuarios";
    
    $result = $conn->query($sql);
    $stats = $result->fetch_assoc();
    
    echo json_encode([
        'success' => true,
        'gerentes' => $stats['gerentes'] ?? 0,
        'contadores' => $stats['contadores'] ?? 0,
        'asistentes' => $stats['asistentes'] ?? 0
    ]);
}

$conn->close();
?>
