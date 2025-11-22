<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../backend/db.php';

// Obtener stock actual de productos (agrupado)
$sqlStock = "SELECT 
                producto,
                SUM(CASE WHEN movimiento = 'entrada' THEN cantidad ELSE -cantidad END) as stock_actual
             FROM inventarios 
             GROUP BY producto 
             HAVING stock_actual > 0
             ORDER BY producto ASC";
$stockResult = $conn->query($sqlStock);

// Obtener últimos movimientos
$sqlMovimientos = "SELECT i.id, i.producto, i.cantidad, i.movimiento, i.fecha, u.usuario 
                   FROM inventarios i 
                   JOIN usuarios u ON i.usuario_id = u.id 
                   ORDER BY i.fecha DESC 
                   LIMIT 20";
$movimientos = $conn->query($sqlMovimientos);

// Estadísticas rápidas
$sqlStats = "SELECT 
                COUNT(DISTINCT producto) as total_productos,
                SUM(CASE WHEN movimiento = 'entrada' THEN cantidad ELSE 0 END) as total_entradas,
                SUM(CASE WHEN movimiento = 'salida' THEN cantidad ELSE 0 END) as total_salidas
             FROM inventarios";
$stats = $conn->query($sqlStats)->fetch_assoc();
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <!-- Header del módulo -->
  <div class="module-header fade-in">
    <div>
      <h2><i class="bi bi-box-seam"></i>Gestión de Inventarios (materiales e insumos)</h2>
      <p class="text-muted mb-0">Controla entradas, salidas y stock de productos</p>
    </div>
    <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalMovimiento">
      <i class="bi bi-plus-circle"></i> Registrar Movimiento
    </button>
  </div>

  <!-- Estadísticas rápidas -->
  <div class="row g-3 mb-4 fade-in">
    <div class="col-md-4">
      <div class="summary-card productos">
        <i class="bi bi-boxes"></i>
        <div>
          <p>Productos Activos</p>
          <h4><?php echo $stats['total_productos'] ?? 0; ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card entradas">
        <i class="bi bi-arrow-down-circle"></i>
        <div>
          <p>Total Entradas</p>
          <h4><?php echo number_format($stats['total_entradas'] ?? 0); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card salidas">
        <i class="bi bi-arrow-up-circle"></i>
        <div>
          <p>Total Salidas</p>
          <h4><?php echo number_format($stats['total_salidas'] ?? 0); ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Stock actual y Movimientos -->
  <div class="row g-4 fade-in">
    <!-- Stock Actual -->
    <div class="col-lg-5">
      <div class="modern-card">
        <div class="card-header-modern">
          <h5><i class="bi bi-clipboard-data"></i> Stock Actual</h5>
          <span class="badge bg-primary">En tiempo real</span>
        </div>
        <div class="stock-list">
          <?php if ($stockResult->num_rows > 0): ?>
            <?php while($producto = $stockResult->fetch_assoc()): ?>
              <?php 
                $stock = $producto['stock_actual'];
                $alerta = $stock < 10 ? 'bajo' : ($stock < 50 ? 'medio' : 'normal');
              ?>
              <div class="stock-item <?php echo $alerta; ?>">
                <div class="stock-info">
                  <span class="stock-name"><?php echo htmlspecialchars($producto['producto']); ?></span>
                  <span class="stock-badge <?php echo $alerta; ?>">
                    <?php if($alerta === 'bajo'): ?>
                      <i class="bi bi-exclamation-triangle-fill"></i> Stock bajo
                    <?php endif; ?>
                  </span>
                </div>
                <div class="stock-cantidad">
                  <strong><?php echo number_format($stock); ?></strong>
                  <small>unidades</small>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="empty-state">
              <i class="bi bi-inbox"></i>
              <p>No hay productos en stock</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Historial de Movimientos -->
    <div class="col-lg-7">
      <div class="modern-card">
        <div class="card-header-modern">
          <h5><i class="bi bi-clock-history"></i> Últimos Movimientos</h5>
          <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="width: auto;" id="filterMovimiento">
              <option value="">Todos</option>
              <option value="entrada">Entradas</option>
              <option value="salida">Salidas</option>
            </select>
            <input type="text" class="form-control form-control-sm" id="searchProducto" placeholder="Buscar..." style="width: 200px;">
          </div>
        </div>
        <div class="table-responsive">
          <table class="table modern-table" id="tableMovimientos">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Tipo</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($movimientos->num_rows > 0): ?>
                <?php while($mov = $movimientos->fetch_assoc()): ?>
                  <tr data-id="<?php echo $mov['id']; ?>">
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="movement-icon <?php echo $mov['movimiento']; ?>">
                          <i class="bi bi-<?php echo $mov['movimiento'] === 'entrada' ? 'box-arrow-in-down' : 'box-arrow-up'; ?>"></i>
                        </div>
                        <span><?php echo htmlspecialchars($mov['producto']); ?></span>
                      </div>
                    </td>
                    <td class="fw-bold"><?php echo number_format($mov['cantidad']); ?></td>
                    <td>
                      <span class="badge-modern <?php echo $mov['movimiento']; ?>">
                        <?php echo ucfirst($mov['movimiento']); ?>
                      </span>
                    </td>
                    <td class="text-muted"><?php echo htmlspecialchars($mov['usuario']); ?></td>
                    <td class="text-muted"><?php echo date('d/m/Y H:i', strtotime($mov['fecha'])); ?></td>
                    <td>
                      <button class="btn btn-sm btn-outline-danger" onclick="eliminarMovimiento(<?php echo $mov['id']; ?>)">
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-2">No hay movimientos registrados</p>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal para Registrar Movimiento -->
<div class="modal fade" id="modalMovimiento" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Registrar Movimiento de Inventario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formMovimiento">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Producto *</label>
            <input type="text" class="form-control" id="producto" name="producto" 
                   placeholder="Ej: Cemento Gris 50kg" list="productosExistentes" required>
            <datalist id="productosExistentes">
              <?php 
              $stockResult->data_seek(0);
              while($p = $stockResult->fetch_assoc()): 
              ?>
                <option value="<?php echo htmlspecialchars($p['producto']); ?>">
              <?php endwhile; ?>
            </datalist>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Cantidad *</label>
              <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tipo de Movimiento *</label>
              <select class="form-select" id="movimiento" name="movimiento" required>
                <option value="">Seleccionar...</option>
                <option value="entrada">Entrada (Ingreso)</option>
                <option value="salida">Salida (Uso/Venta)</option>
              </select>
            </div>
          </div>

          <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle"></i> <strong>Nota:</strong> Las entradas aumentan el stock, las salidas lo disminuyen.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Registrar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/inventarios.js"></script>


