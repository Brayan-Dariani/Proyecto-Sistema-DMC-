<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configurar zona horaria
date_default_timezone_set('America/Bogota');

// Configuración de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');
$options->set('chroot', realpath(__DIR__ . '/../'));
$dompdf = new Dompdf($options);

// Solo inventarios
$desde = $_GET['desde'] ?? '';
$hasta = $_GET['hasta'] ?? '';

$sql = "SELECT i.id, i.producto, i.cantidad, i.movimiento, i.fecha, u.usuario 
        FROM inventarios i 
        JOIN usuarios u ON i.usuario_id = u.id 
        WHERE 1=1";

$titulo = "Reporte de Inventario";

// Filtros de fecha
$filtroTexto = "";
if ($desde && $hasta) {
    $sql .= " AND DATE(i.fecha) BETWEEN '$desde' AND '$hasta'";
    $filtroTexto = "Período: " . date('d/m/Y', strtotime($desde)) . " - " . date('d/m/Y', strtotime($hasta));
} elseif ($desde) {
    $sql .= " AND DATE(i.fecha) >= '$desde'";
    $filtroTexto = "Desde: " . date('d/m/Y', strtotime($desde));
} elseif ($hasta) {
    $sql .= " AND DATE(i.fecha) <= '$hasta'";
    $filtroTexto = "Hasta: " . date('d/m/Y', strtotime($hasta));
} else {
    $filtroTexto = "Todos los registros";
}

$sql .= " ORDER BY i.fecha DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error al obtener datos: " . $conn->error);
}

$totalRegistros = $result->num_rows;

// Calcular totales de inventario
$sqlTotales = "SELECT 
                COUNT(*) as total_movimientos,
                SUM(CASE WHEN movimiento = 'entrada' THEN cantidad ELSE 0 END) as total_entradas,
                SUM(CASE WHEN movimiento = 'salida' THEN cantidad ELSE 0 END) as total_salidas
               FROM inventarios i
               WHERE 1=1";

if ($desde && $hasta) {
    $sqlTotales .= " AND DATE(i.fecha) BETWEEN '$desde' AND '$hasta'";
} elseif ($desde) {
    $sqlTotales .= " AND DATE(i.fecha) >= '$desde'";
} elseif ($hasta) {
    $sqlTotales .= " AND DATE(i.fecha) <= '$hasta'";
}

$resTotales = $conn->query($sqlTotales);
$rowTotales = $resTotales->fetch_assoc();
$totalEntradas = $rowTotales['total_entradas'] ?? 0;
$totalSalidas = $rowTotales['total_salidas'] ?? 0;
$balance = $totalEntradas - $totalSalidas;

// Convertir logo a base64
$logoPath = __DIR__ . '/../assets/img/Logo de Sistema DMC 3.png';
$logoData = '';
if (file_exists($logoPath)) {
    $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
    $logoData = base64_encode(file_get_contents($logoPath));
    $logoSrc = 'data:image/' . $logoType . ';base64,' . $logoData;
} else {
    $logoSrc = '';
}

// Determinar si usar página única o múltiple
$usarPaginaUnica = ($totalRegistros <= 15);

// HTML del PDF
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        @page {
            margin: ' . ($usarPaginaUnica ? '20px' : '15px') . ';
        }
        
        body { 
            font-family: "DejaVu Sans", sans-serif; 
            color: #333; 
            font-size: ' . ($usarPaginaUnica ? '11px' : '10px') . ';
        }
        
        .header { 
            text-align: center; 
            margin-bottom: ' . ($usarPaginaUnica ? '25px' : '15px') . '; 
            padding-bottom: ' . ($usarPaginaUnica ? '20px' : '12px') . '; 
            border-bottom: 3px solid #0d47a1; 
        }
        
        .header-content {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .logo-container {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
            text-align: left;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            border-radius: 8px;
        }
        
        .title-container {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        
        .header h1 { 
            color: #0d47a1; 
            font-size: ' . ($usarPaginaUnica ? '22px' : '20px') . '; 
            margin-bottom: 5px; 
            font-weight: 700;
        }
        
        .header h2 { 
            color: #666; 
            font-size: ' . ($usarPaginaUnica ? '15px' : '14px') . '; 
            font-weight: normal; 
        }
        
        .info-box { 
            background: #e3f2fd; 
            padding: ' . ($usarPaginaUnica ? '12px' : '10px') . '; 
            border-radius: 6px; 
            margin-bottom: ' . ($usarPaginaUnica ? '20px' : '12px') . '; 
            border-left: 4px solid #0d47a1; 
        }
        
        .info-box p { 
            margin: 3px 0; 
            font-size: ' . ($usarPaginaUnica ? '10px' : '9px') . '; 
        }
        
        .info-box strong { color: #0d47a1; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: ' . ($usarPaginaUnica ? '15px' : '10px') . ' 0; 
            background: white; 
        }
        
        thead { 
            background: linear-gradient(135deg, #0d47a1, #1976d2); 
        }
        
        th { 
            color: white; 
            padding: ' . ($usarPaginaUnica ? '10px 8px' : '8px 6px') . '; 
            text-align: left; 
            font-weight: 600; 
            font-size: ' . ($usarPaginaUnica ? '10px' : '9px') . '; 
            text-transform: uppercase; 
        }
        
        td { 
            padding: ' . ($usarPaginaUnica ? '9px 8px' : '7px 6px') . '; 
            border-bottom: 1px solid #e0e0e0; 
            font-size: ' . ($usarPaginaUnica ? '10px' : '9px') . '; 
        }
        
        tbody tr:nth-child(even) { background-color: #f8f9fa; }
        
        .badge { 
            display: inline-block; 
            padding: ' . ($usarPaginaUnica ? '4px 10px' : '3px 8px') . '; 
            border-radius: 12px; 
            font-size: ' . ($usarPaginaUnica ? '9px' : '8px') . '; 
            font-weight: 600; 
        }
        
        .badge-entrada { background: #00968815; color: #009688; }
        .badge-salida { background: #e5393515; color: #e53935; }
        
        .totales-box { 
            margin-top: ' . ($usarPaginaUnica ? '25px' : '15px') . '; 
            padding: ' . ($usarPaginaUnica ? '18px' : '12px') . '; 
            background: #f8f9fa; 
            border-radius: 8px; 
            border: 2px solid #0d47a1; 
        }
        
        .totales-box h3 { 
            color: #0d47a1; 
            font-size: ' . ($usarPaginaUnica ? '13px' : '12px') . '; 
            margin-bottom: ' . ($usarPaginaUnica ? '12px' : '10px') . '; 
        }
        
        .totales-grid { display: table; width: 100%; }
        .total-item { display: table-row; }
        
        .total-label { 
            display: table-cell; 
            padding: ' . ($usarPaginaUnica ? '7px' : '6px') . '; 
            font-weight: 600; 
            width: 50%; 
            font-size: ' . ($usarPaginaUnica ? '11px' : '10px') . ';
        }
        
        .total-value { 
            display: table-cell; 
            padding: ' . ($usarPaginaUnica ? '7px' : '6px') . '; 
            text-align: right; 
            font-size: ' . ($usarPaginaUnica ? '12px' : '11px') . '; 
            font-weight: 700; 
        }
        
        .total-entradas { color: #009688; }
        .total-salidas { color: #e53935; }
        .total-balance { color: #0d47a1; font-size: ' . ($usarPaginaUnica ? '14px' : '12px') . '; }
        
        .footer { 
            margin-top: ' . ($usarPaginaUnica ? '30px' : '20px') . '; 
            padding-top: ' . ($usarPaginaUnica ? '12px' : '10px') . '; 
            border-top: 2px solid #e0e0e0; 
            text-align: center; 
            font-size: ' . ($usarPaginaUnica ? '9px' : '8px') . '; 
            color: #666; 
        }
        
        .no-data { 
            text-align: center; 
            padding: 40px; 
            color: #999; 
            font-style: italic; 
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            ' . ($logoSrc ? '<div class="logo-container"><img src="' . $logoSrc . '" class="logo" alt="Logo"></div>' : '') . '
            <div class="title-container">
                <h1>Sistema DMC</h1>
                <h2>' . $titulo . '</h2>
            </div>
        </div>
    </div>
    
    <div class="info-box">
        <p><strong>Fecha de generación:</strong> ' . date("d/m/Y h:i:s A") . '</p>
        <p><strong>Filtro aplicado:</strong> ' . $filtroTexto . '</p>
        <p><strong>Total de registros:</strong> ' . $totalRegistros . '</p>
    </div>';

if ($result->num_rows > 0) {
    $html .= '<table><thead><tr>
            <th style="width: 8%;">ID</th>
            <th style="width: 28%;">Producto</th>
            <th style="width: 15%;">Cantidad</th>
            <th style="width: 14%;">Movimiento</th>
            <th style="width: 20%;">Fecha</th>
            <th style="width: 15%;">Usuario</th>
        </tr></thead><tbody>';
    
    while ($row = $result->fetch_assoc()) {
        $clase = 'badge-' . strtolower($row['movimiento']);
        $fechaFormateada = date('d/m/Y h:i A', strtotime($row['fecha']));
        
        $html .= '<tr>
            <td>' . htmlspecialchars($row['id']) . '</td>
            <td>' . htmlspecialchars($row['producto']) . '</td>
            <td>' . number_format($row['cantidad']) . ' unidades</td>
            <td><span class="badge ' . $clase . '">' . ucfirst(htmlspecialchars($row['movimiento'])) . '</span></td>
            <td>' . $fechaFormateada . '</td>
            <td>' . htmlspecialchars($row['usuario']) . '</td>
        </tr>';
    }
    
    $html .= '</tbody></table>';
    
    // Totales
    $balanceColor = $balance >= 0 ? 'total-balance' : 'total-salidas';
    $html .= '
    <div class="totales-box">
        <h3>Resumen de Movimientos</h3>
        <div class="totales-grid">
            <div class="total-item">
                <div class="total-label">Total Entradas:</div>
                <div class="total-value total-entradas">' . number_format($totalEntradas) . ' unidades</div>
            </div>
            <div class="total-item">
                <div class="total-label">Total Salidas:</div>
                <div class="total-value total-salidas">' . number_format($totalSalidas) . ' unidades</div>
            </div>
            <div class="total-item">
                <div class="total-label">Balance Neto:</div>
                <div class="total-value ' . $balanceColor . '">' . number_format($balance) . ' unidades</div>
            </div>
        </div>
    </div>';
} else {
    $html .= '<div class="no-data">No se encontraron registros de inventario para los filtros seleccionados.</div>';
}

$html .= '
    <div class="footer">
        <p><strong>Sistema DMC</strong> - Gestión Contable Profesional</p>
        <p>© ' . date("Y") . ' Todos los derechos reservados | Documento generado automáticamente</p>
    </div>
</body>
</html>';

// Renderizar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Nombre del archivo
$nombreArchivo = "reporte_inventario_" . date("Ymd_His") . ".pdf";
$dompdf->stream($nombreArchivo, ["Attachment" => true]);

$conn->close();
?>






