<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../backend/db.php';

// Filtros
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
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <!-- Header del módulo -->
  <div class="module-header fade-in">
    <div>
      <h2><i class="bi bi-journal-text"></i> Libro Diario Contable</h2>
      <p class="text-muted mb-0">Registro cronológico de todas las operaciones contables</p>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-success btn-modern" onclick="exportarLibroDiario()">
        <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
      </button>
      <a href="transacciones.php" class="btn btn-secondary btn-modern">
        <i class="bi bi-arrow-left"></i> Volver
      </a>
    </div>
  </div>

  <!-- Filtros -->
  <div class="modern-card mb-4 fade-in">
    <div class="card-body">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label class="form-label fw-semibold">Fecha Desde</label>
          <input type="date" class="form-control" name="fecha_desde" 
                 value="<?php echo $fecha_desde; ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Fecha Hasta</label>
          <input type="date" class="form-control" name="fecha_hasta" 
                 value="<?php echo $fecha_hasta; ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Tipo</label>
          <select class="form-select" name="tipo">
            <option value="">Todos</option>
            <option value="ingreso" <?php echo $tipo === 'ingreso' ? 'selected' : ''; ?>>Ingresos</option>
            <option value="egreso" <?php echo $tipo === 'egreso' ? 'selected' : ''; ?>>Egresos</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
          <button type="submit" class="btn btn-primary flex-grow-1">
            <i class="bi bi-funnel"></i> Filtrar
          </button>
          <a href="libro_diario.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-clockwise"></i>
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Resumen -->
  <div class="row g-3 mb-4 fade-in">
    <div class="col-md-4">
      <div class="summary-card ingreso">
        <i class="bi bi-clipboard-check"></i>
        <div>
          <p>Total Debe (Ingresos)</p>
          <h4>$<?php echo number_format($totales['total_debe'] ?? 0, 2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card egreso">
        <i class="bi bi-clipboard-x"></i>
        <div>
          <p>Total Haber (Egresos)</p>
          <h4>$<?php echo number_format($totales['total_haber'] ?? 0, 2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card balance">
        <i class="bi bi-calculator"></i>
        <div>
          <p>Diferencia</p>
          <h4 class="<?php echo ($totales['total_debe'] - $totales['total_haber']) >= 0 ? 'text-success' : 'text-danger'; ?>">
            $<?php echo number_format(abs($totales['total_debe'] - $totales['total_haber']), 2); ?>
          </h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla Libro Diario -->
  <div class="modern-card fade-in">
    <div class="card-header-modern">
      <h5><i class="bi bi-table"></i> Asientos Contables</h5>
      <span class="badge bg-info"><?php echo $result->num_rows; ?> registros</span>
    </div>
    <div class="table-responsive">
      <table class="table modern-table table-hover">
        <thead>
          <tr>
            <th>N° Comprobante</th>
            <th>Fecha</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th class="text-end">Debe</th>
            <th class="text-end">Haber</th>
            <th>Usuario</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="fw-bold text-primary">
                  <?php echo $row['numero_comprobante'] ? '#' . $row['numero_comprobante'] : '-'; ?>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?></td>
                <td>
                  <div>
                    <?php echo htmlspecialchars($row['descripcion']); ?>
                    <?php if($row['observaciones']): ?>
                      <br><small class="text-muted">
                        <i class="bi bi-info-circle"></i> <?php echo htmlspecialchars($row['observaciones']); ?>
                      </small>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <?php if($row['categoria']): ?>
                    <span class="badge bg-secondary">
                      <?php echo htmlspecialchars($row['categoria']); ?>
                    </span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-end fw-bold text-success">
                  <?php echo $row['debe'] > 0 ? '$' . number_format($row['debe'], 2) : '-'; ?>
                </td>
                <td class="text-end fw-bold text-danger">
                  <?php echo $row['haber'] > 0 ? '$' . number_format($row['haber'], 2) : '-'; ?>
                </td>
                <td><?php echo htmlspecialchars($row['registrado_por']); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="text-muted mt-2">No hay registros en el período seleccionado</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
        <tfoot class="table-light">
          <tr class="fw-bold">
            <td colspan="4" class="text-end">TOTALES:</td>
            <td class="text-end text-success">
              $<?php echo number_format($totales['total_debe'] ?? 0, 2); ?>
            </td>
            <td class="text-end text-danger">
              $<?php echo number_format($totales['total_haber'] ?? 0, 2); ?>
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Nota contable -->
  <div class="alert alert-info mt-4 fade-in">
    <i class="bi bi-info-circle"></i>
    <strong>Nota:</strong> El Libro Diario es un registro cronológico obligatorio donde se anotan todas las operaciones. 
    <strong>Debe</strong> representa los ingresos y <strong>Haber</strong> los egresos. Ambos deben equilibrarse.
  </div>
</main>

<?php include('includes/footer.php'); ?>

<script>
function exportarLibroDiario() {
    const params = new URLSearchParams(window.location.search);
    window.open(`../backend/exportar_libro_diario.php?${params.toString()}`, '_blank');
}
</script>