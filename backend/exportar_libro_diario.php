<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configuración de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf($options);

// Obtener parámetros de filtro
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';
$tipo = $_GET['tipo'] ?? '';

// Construir query
$sql = "SELECT * FROM libro_diario WHERE 1=1";

if ($fecha_desde) {
    $sql .= " AND DATE(fecha) >= '$fecha_desde'";
}
if ($fecha_hasta) {
    $sql .= " AND DATE(fecha) <= '$fecha_hasta'";
}
if ($tipo) {
    $sql .= " AND tipo = '$tipo'";
}

$sql .= " ORDER BY fecha DESC, id DESC";
$result = $conn->query($sql);

// Calcular totales
$sqlTotales = "SELECT 
    SUM(debe) as total_debe,
    SUM(haber) as total_haber
    FROM libro_diario WHERE 1=1";

if ($fecha_desde) $sqlTotales .= " AND DATE(fecha) >= '$fecha_desde'";
if ($fecha_hasta) $sqlTotales .= " AND DATE(fecha) <= '$fecha_hasta'";
if ($tipo) $sqlTotales .= " AND tipo = '$tipo'";

$totales = $conn->query($sqlTotales)->fetch_assoc();

// Texto de filtros
$filtrosTexto = "Todos los registros";
if ($fecha_desde && $fecha_hasta) {
    $filtrosTexto = "Período: " . date('d/m/Y', strtotime($fecha_desde)) . " - " . date('d/m/Y', strtotime($fecha_hasta));
} elseif ($fecha_desde) {
    $filtrosTexto = "Desde: " . date('d/m/Y', strtotime($fecha_desde));
} elseif ($fecha_hasta) {
    $filtrosTexto = "Hasta: " . date('d/m/Y', strtotime($fecha_hasta));
}

if ($tipo) {
    $filtrosTexto .= " | Tipo: " . ucfirst($tipo);
}

// Convertir logo a base64
$logoPath = __DIR__ . '/../assets/img/Logo de Sistema DMC 3.png';
$logoData = base64_encode(file_get_contents($logoPath));
$logoSrc = 'data:image/png;base64,' . $logoData;

// Construcción del HTML optimizado
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 15mm 10mm;
            size: A4 landscape;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #333;
            font-size: 8px;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0d47a1;
        }
        
        .header-flex {
            display: table;
            width: 100%;
        }
        
        .header-left {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
        }
        
        .header-center {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            border-radius: 8px;
        }
        
        .header h1 {
            color: #0d47a1;
            font-size: 18px;
            margin-bottom: 3px;
        }
        
        .header h2 {
            color: #666;
            font-size: 13px;
            font-weight: normal;
            margin-bottom: 5px;
        }
        
        .info-box {
            background: #e3f2fd;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 12px;
            border-left: 3px solid #0d47a1;
            font-size: 7px;
        }
        
        .info-box p {
            margin: 2px 0;
        }
        
        .info-box strong {
            color: #0d47a1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 7px;
        }
        
        thead {
            background: linear-gradient(135deg, #0d47a1, #1976d2);
        }
        
        th {
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-weight: 600;
            font-size: 7px;
            text-transform: uppercase;
        }
        
        td {
            padding: 5px 4px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: top;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tfoot {
            background: #f8f9fa;
            font-weight: bold;
        }
        
        tfoot td {
            padding: 8px 4px;
            border-top: 2px solid #0d47a1;
            font-size: 8px;
        }
        
        .text-end {
            text-align: right;
        }
        
        .text-success {
            color: #009688;
            font-weight: 600;
        }
        
        .text-danger {
            color: #e53935;
            font-weight: 600;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 6px;
            font-weight: 600;
            background: #e0e0e0;
            color: #666;
        }
        
        .totales-box {
            margin-top: 12px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 6px;
            border: 2px solid #0d47a1;
        }
        
        .totales-box h3 {
            color: #0d47a1;
            font-size: 10px;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .totales-grid {
            display: table;
            width: 100%;
        }
        
        .total-item {
            display: table-row;
        }
        
        .total-label {
            display: table-cell;
            padding: 4px;
            font-weight: 600;
            font-size: 8px;
        }
        
        .total-value {
            display: table-cell;
            padding: 4px;
            text-align: right;
            font-size: 9px;
            font-weight: 700;
        }
        
        .footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            font-size: 7px;
            color: #666;
        }
        
        .nota-contable {
            margin-top: 12px;
            padding: 8px;
            background: #fff3cd;
            border-left: 3px solid #ffc107;
            font-size: 7px;
            line-height: 1.4;
        }
        
        .small-text {
            font-size: 6px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-flex">
            <div class="header-left">
                <img src="' . $logoSrc . '" class="logo" alt="Logo">
            </div>
            <div class="header-center">
                <h1>Sistema DMC</h1>
                <h2>Libro Diario Contable</h2>
            </div>
        </div>
    </div>
    
    <div class="info-box">
        <p><strong>Generado:</strong> ' . date("d/m/Y H:i:s") . ' | <strong>Filtro:</strong> ' . $filtrosTexto . ' | <strong>Registros:</strong> ' . $result->num_rows . '</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">N° Comp.</th>
                <th style="width: 9%;">Fecha</th>
                <th style="width: 28%;">Descripción</th>
                <th style="width: 16%;">Categoría</th>
                <th style="width: 12%;" class="text-end">Debe</th>
                <th style="width: 12%;" class="text-end">Haber</th>
                <th style="width: 13%;">Usuario</th>
            </tr>
        </thead>
        <tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>';
        $html .= '<td>' . ($row['numero_comprobante'] ? '#' . htmlspecialchars($row['numero_comprobante']) : '-') . '</td>';
        $html .= '<td>' . date('d/m/y H:i', strtotime($row['fecha'])) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['descripcion']);
        if ($row['observaciones']) {
            $html .= '<br><span class="small-text">(' . htmlspecialchars(substr($row['observaciones'], 0, 50)) . ')</span>';
        }
        $html .= '</td>';
        $html .= '<td>' . ($row['categoria'] ? '<span class="badge">' . htmlspecialchars($row['categoria']) . '</span>' : '-') . '</td>';
        $html .= '<td class="text-end text-success">' . ($row['debe'] > 0 ? '$' . number_format($row['debe'], 2) : '-') . '</td>';
        $html .= '<td class="text-end text-danger">' . ($row['haber'] > 0 ? '$' . number_format($row['haber'], 2) : '-') . '</td>';
        $html .= '<td>' . htmlspecialchars($row['registrado_por']) . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="7" style="text-align:center; padding:20px; color:#999;">No hay registros</td></tr>';
}

$diferencia = abs($totales['total_debe'] - $totales['total_haber']);
$colorDiferencia = ($totales['total_debe'] - $totales['total_haber']) >= 0 ? 'text-success' : 'text-danger';

$html .= '
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end">TOTALES:</td>
                <td class="text-end text-success">$' . number_format($totales['total_debe'] ?? 0, 2) . '</td>
                <td class="text-end text-danger">$' . number_format($totales['total_haber'] ?? 0, 2) . '</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <div class="totales-box">
        <h3>Resumen Contable</h3>
        <div class="totales-grid">
            <div class="total-item">
                <div class="total-label">Debe (Ingresos):</div>
                <div class="total-value text-success">$' . number_format($totales['total_debe'] ?? 0, 2) . '</div>
            </div>
            <div class="total-item">
                <div class="total-label">Haber (Egresos):</div>
                <div class="total-value text-danger">$' . number_format($totales['total_haber'] ?? 0, 2) . '</div>
            </div>
            <div class="total-item">
                <div class="total-label">Diferencia:</div>
                <div class="total-value ' . $colorDiferencia . '">$' . number_format($diferencia, 2) . '</div>
            </div>
        </div>
    </div>
    
    <div class="nota-contable">
        <strong>Nota:</strong> El Libro Diario registra cronológicamente todas las operaciones. <strong>Debe</strong> = ingresos, <strong>Haber</strong> = egresos. Deben estar balanceados.
    </div>
    
    <div class="footer">
        <p>Sistema DMC - Gestión Contable © ' . date("Y") . '</p>
    </div>
</body>
</html>';

// Renderizar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Nombre del archivo
$nombreArchivo = "libro_diario_" . date("Ymd_His") . ".pdf";
$dompdf->stream($nombreArchivo, ["Attachment" => true]);

$conn->close();
exit;
?>