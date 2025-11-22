<?php 
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Configurar zona horaria correcta
date_default_timezone_set('America/Bogota');

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];

require_once __DIR__ . '/../backend/db.php';

$sql = "SELECT descripcion, monto, tipo, fecha 
        FROM transacciones 
        ORDER BY fecha DESC 
        LIMIT 5";
$result = $conn->query($sql);
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <div class="welcome-banner fade-in">
    <div>
      <h2 class="mb-2">¡Hola, <?php echo htmlspecialchars($usuario); ?>!</h2>
      <p class="mb-0">Aquí está el resumen de tu operación</p>
    </div>
    <div class="date-badge">
      <?php echo date('d M Y'); ?>
    </div>
  </div>

  <div class="row g-4 mb-5 fade-in">
    <div class="col-xl-3 col-md-6">
      <div class="stat-card stat-ingresos">
        <div class="stat-icon">
          <i class="bi bi-arrow-up-circle"></i>
        </div>
        <div class="stat-content">
          <p class="stat-label">Ingresos Totales</p>
          <h3 class="stat-value" data-type="ingresos">$0</h3>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="stat-card stat-egresos">
        <div class="stat-icon">
          <i class="bi bi-arrow-down-circle"></i>
        </div>
        <div class="stat-content">
          <p class="stat-label">Egresos Totales</p>
          <h3 class="stat-value" data-type="egresos">$0</h3>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="stat-card stat-saldo">
        <div class="stat-icon">
          <i class="bi bi-wallet2"></i>
        </div>
        <div class="stat-content">
          <p class="stat-label">Saldo Disponible</p>
          <h3 class="stat-value" data-type="saldo">$0</h3>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-md-6">
      <div class="stat-card stat-inventario">
        <div class="stat-icon">
          <i class="bi bi-box-seam"></i>
        </div>
        <div class="stat-content">
          <p class="stat-label">Inventario</p>
          <h3 class="stat-value" data-type="inventario">0</h3>
          <span class="stat-badge warning">Productos activos</span>
        </div>
      </div>
    </div>
  </div>

  <!-- GRÁFICOS -->
<div class="row g-4 mb-4 fade-in">
  <div class="col-lg-12">
    <div class="modern-card">
      <div class="card-header-modern">
        <div>
          <h5><i class="bi bi-bar-chart-line"></i> Análisis Financiero Mensual</h5>
          <p class="text-muted mb-0 small">Comparativa de ingresos y egresos por mes</p>
        </div>
        <select class="form-select form-select-sm" style="width: auto;" id="chartYear">
          <option value="2024">Año 2024</option>
          <option value="2025" selected>Año 2025</option>
        </select>
      </div>
      <div style="position: relative; height: 400px; padding: 20px;">
        <canvas id="chartFinanciero"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- GRÁFICOS SECUNDARIOS -->
<div class="row g-4 mb-4 fade-in">
  <div class="col-lg-6">
    <div class="modern-card">
      <div class="card-header-modern">
        <h5><i class="bi bi-pie-chart"></i> Distribución Total</h5>
      </div>
      <div style="position: relative; height: 300px; padding: 20px;">
        <canvas id="chartDistribucion"></canvas>
      </div>
      <div class="legend-custom">
        <div class="legend-item">
          <span class="legend-dot" style="background: #009688;"></span>
          <span>Ingresos</span>
        </div>
        <div class="legend-item">
          <span class="legend-dot" style="background: #e53935;"></span>
          <span>Egresos</span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="modern-card">
      <div class="card-header-modern">
        <h5><i class="bi bi-graph-up-arrow"></i> Resumen Ejecutivo</h5>
      </div>
      <div class="p-4">
        <div class="stat-item-mini mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Balance Positivo</span>
            <span class="fw-bold text-success" id="balancePositivo">$0</span>
          </div>
          <div class="progress mt-2" style="height: 8px;">
            <div class="progress-bar bg-success" id="progressPositivo" style="width: 0%"></div>
          </div>
        </div>

        <div class="stat-item-mini mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Total Operaciones</span>
            <span class="fw-bold" id="totalOperaciones">0</span>
          </div>
          <div class="progress mt-2" style="height: 8px;">
            <div class="progress-bar bg-primary" id="progressOperaciones" style="width: 0%"></div>
          </div>
        </div>

        <div class="stat-item-mini mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Promedio Mensual</span>
            <span class="fw-bold text-info" id="promedioMensual">$0</span>
          </div>
          <div class="progress mt-2" style="height: 8px;">
            <div class="progress-bar bg-info" id="progressPromedio" style="width: 0%"></div>
          </div>
        </div>

        <div class="stat-item-mini">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Mes con Mayor Actividad</span>
            <span class="fw-bold text-warning" id="mesMayor">N/A</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  <!-- TABLA MODERNA -->
  <div class="modern-card fade-in">
    <div class="card-header-modern">
      <h5><i class="bi bi-clock-history"></i> Transacciones Recientes</h5>
      <a href="transacciones.php" class="btn btn-sm btn-outline-primary">Ver todas</a>
    </div>
    <div class="table-responsive">
      <table class="table modern-table">
        <thead>
          <tr>
            <th>Descripción</th>
            <th>Monto</th>
            <th>Tipo</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="transaction-icon <?php echo $row['tipo']; ?>">
                      <i class="bi bi-<?php echo $row['tipo'] === 'ingreso' ? 'arrow-down' : 'arrow-up'; ?>"></i>
                    </div>
                    <span><?php echo htmlspecialchars($row['descripcion']); ?></span>
                  </div>
                </td>
                <td class="fw-bold">$<?php echo number_format($row['monto'], 2); ?></td>
                <td>
                  <span class="badge-modern <?php echo $row['tipo']; ?>">
                    <?php echo ucfirst($row['tipo']); ?>
                  </span>
                </td>
                <td class="text-muted"><?php echo date('d/m/Y', strtotime($row['fecha'])); ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="text-muted mt-2">No hay transacciones registradas</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="../assets/js/dashboard.js"></script>








