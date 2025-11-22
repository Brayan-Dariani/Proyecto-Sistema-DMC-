<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../backend/db.php';

// Obtener categorías para el select
$sqlCategorias = "SELECT id, nombre, tipo FROM categorias_contables ORDER BY tipo, nombre";
$categorias = $conn->query($sqlCategorias);

// Consultar transacciones con categorías
$sql = "SELECT t.id, t.numero_comprobante, t.descripcion, t.monto, t.tipo, t.fecha, 
               t.observaciones, c.nombre as categoria, u.usuario AS usuario_nombre 
        FROM transacciones t 
        LEFT JOIN categorias_contables c ON t.categoria_id = c.id
        JOIN usuarios u ON t.usuario_id = u.id
        ORDER BY t.fecha DESC";
$result = $conn->query($sql);
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <!-- Header del módulo -->
  <div class="module-header fade-in">
    <div>
      <h2><i class="bi bi-cash-coin"></i> Gestión de Transacciones</h2>
      <p class="text-muted mb-0">Registra y administra ingresos y egresos con categorías contables</p>
    </div>
    <div class="d-flex gap-2">
      <a href="libro_diario.php" class="btn btn-success btn-modern">
        <i class="bi bi-journal-text"></i> Libro Diario
      </a>
      <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalTransaccion">
        <i class="bi bi-plus-circle"></i> Nueva Transacción
      </button>
    </div>
  </div>

  <!-- Filtros y búsqueda -->
  <div class="row g-3 mb-4 fade-in">
    <div class="col-md-3">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" id="searchInput" placeholder="Buscar...">
      </div>
    </div>
    <div class="col-md-2">
      <select class="form-select" id="filterTipo">
        <option value="">Todos los tipos</option>
        <option value="ingreso">Ingresos</option>
        <option value="egreso">Egresos</option>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-select" id="filterCategoria">
        <option value="">Todas las categorías</option>
        <?php 
        $categorias->data_seek(0);
        while($cat = $categorias->fetch_assoc()): 
        ?>
          <option value="<?php echo htmlspecialchars($cat['nombre']); ?>">
            <?php echo htmlspecialchars($cat['nombre']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-2">
      <input type="date" class="form-control" id="filterFecha">
    </div>
    <div class="col-md-2">
      <button class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">
        <i class="bi bi-arrow-clockwise"></i> Limpiar
      </button>
    </div>
  </div>

  <!-- Resumen rápido -->
  <div class="row g-3 mb-4 fade-in">
    <div class="col-md-4">
      <div class="summary-card ingreso">
        <i class="bi bi-arrow-up-circle"></i>
        <div>
          <p>Total Ingresos</p>
          <h4 id="totalIngresos">$0</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card egreso">
        <i class="bi bi-arrow-down-circle"></i>
        <div>
          <p>Total Egresos</p>
          <h4 id="totalEgresos">$0</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="summary-card balance">
        <i class="bi bi-calculator"></i>
        <div>
          <p>Balance</p>
          <h4 id="balance">$0</h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla de transacciones -->
  <div class="modern-card fade-in">
    <div class="card-header-modern">
      <h5><i class="bi bi-table"></i> Historial Completo</h5>
      <span class="badge bg-primary" id="totalRegistros">0 registros</span>
    </div>
    <div class="table-responsive">
      <table class="table modern-table" id="tableTransacciones">
        <thead>
          <tr>
            <th>N° Comprobante</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Monto</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Usuario</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr data-id="<?php echo $row['id']; ?>" 
                  data-categoria="<?php echo htmlspecialchars($row['categoria'] ?? ''); ?>">
                <td class="fw-bold text-primary">
                  <?php echo $row['numero_comprobante'] ? '#' . $row['numero_comprobante'] : '-'; ?>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="transaction-icon <?php echo $row['tipo']; ?>">
                      <i class="bi bi-<?php echo $row['tipo'] === 'ingreso' ? 'arrow-down' : 'arrow-up'; ?>"></i>
                    </div>
                    <div>
                      <span class="d-block"><?php echo htmlspecialchars($row['descripcion']); ?></span>
                      <?php if($row['observaciones']): ?>
                        <small class="text-muted">
                          <i class="bi bi-info-circle"></i> <?php echo htmlspecialchars($row['observaciones']); ?>
                        </small>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td>
                  <?php if($row['categoria']): ?>
                    <span class="badge bg-secondary">
                      <i class="bi bi-tag"></i> <?php echo htmlspecialchars($row['categoria']); ?>
                    </span>
                  <?php else: ?>
                    <span class="text-muted">Sin categoría</span>
                  <?php endif; ?>
                </td>
                <td class="fw-bold text-<?php echo $row['tipo'] === 'ingreso' ? 'success' : 'danger'; ?>">
                  $<?php echo number_format($row['monto'], 2); ?>
                </td>
                <td>
                  <span class="badge-modern <?php echo $row['tipo']; ?>">
                    <?php echo ucfirst($row['tipo']); ?>
                  </span>
                </td>
                <td class="text-muted"><?php echo date('d/m/Y H:i', strtotime($row['fecha'])); ?></td>
                <td><?php echo htmlspecialchars($row['usuario_nombre']); ?></td>
                <td>
                  <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary" onclick="editarTransaccion(<?php echo $row['id']; ?>)">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarTransaccion(<?php echo $row['id']; ?>)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="text-center py-5">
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

<!-- Modal para Crear/Editar Transacción -->
<div class="modal fade" id="modalTransaccion" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Nueva Transacción</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formTransaccion">
        <div class="modal-body">
          <input type="hidden" id="transaccionId" name="id">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">N° Comprobante (Opcional)</label>
              <input type="text" class="form-control" id="numero_comprobante" name="numero_comprobante" 
                     placeholder="Ej: COMP-2025-001">
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Tipo *</label>
              <select class="form-select" id="tipo" name="tipo" required onchange="filtrarCategorias()">
                <option value="">Seleccionar...</option>
                <option value="ingreso">Ingreso</option>
                <option value="egreso">Egreso</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción *</label>
            <input type="text" class="form-control" id="descripcion" name="descripcion" 
                   placeholder="Describe la transacción" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Categoría Contable *</label>
              <select class="form-select" id="categoria_id" name="categoria_id" required>
                <option value="">Seleccione tipo primero...</option>
                <?php 
                $categorias->data_seek(0);
                while($cat = $categorias->fetch_assoc()): 
                ?>
                  <option value="<?php echo $cat['id']; ?>" data-tipo="<?php echo $cat['tipo']; ?>">
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Monto *</label>
              <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number" class="form-control" id="monto" name="monto" 
                       step="0.01" min="0.01" placeholder="0.00" required>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea class="form-control" id="observaciones" name="observaciones" 
                      rows="2" placeholder="Información adicional (opcional)"></textarea>
          </div>

          <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle"></i> 
            <strong>Importante:</strong> Las categorías contables ayudan a clasificar y analizar mejor tus finanzas.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/transacciones.js"></script>
