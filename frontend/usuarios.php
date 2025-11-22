<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Verificar que solo el gerente general pueda acceder
if ($_SESSION['rol'] !== 'gerente general') {
    header("Location: dashboard.php");
    exit();
}
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <!-- Header del módulo -->
  <div class="module-header fade-in">
    <div>
      <h2><i class="bi bi-people"></i> Gestión de Usuarios</h2>
      <p class="text-muted mb-0">Administra los usuarios del sistema</p>
    </div>
    <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#modalUsuario">
      <i class="bi bi-person-plus"></i> Nuevo Usuario
    </button>
  </div>

  <!-- Estadísticas rápidas -->
  <div class="row g-3 mb-4 fade-in">
    <div class="col-md-4">
      <div class="user-stat-card gerente">
        <i class="bi bi-person-badge"></i>
        <div>
          <p>Gerentes Generales</p>
          <h4 id="totalGerentes">0</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="user-stat-card contador">
        <i class="bi bi-calculator"></i>
        <div>
          <p>Contadores</p>
          <h4 id="totalContadores">0</h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="user-stat-card asistente">
        <i class="bi bi-person-workspace"></i>
        <div>
          <p>Asistentes Contables</p>
          <h4 id="totalAsistentes">0</h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla de usuarios -->
  <div class="modern-card fade-in">
    <div class="card-header-modern">
      <h5><i class="bi bi-table"></i> Lista de Usuarios</h5>
      <div class="input-group" style="width: 300px;">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" id="searchUsuario" placeholder="Buscar usuario...">
      </div>
    </div>
    <div class="table-responsive">
      <table class="table modern-table" id="tablaUsuarios">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre Completo</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Fecha de Creación</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- Se carga dinámicamente -->
        </tbody>
      </table>
    </div>
  </div>
</main>

<!-- Modal para Crear/Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Nuevo Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formUsuario">
        <div class="modal-body">
          <input type="hidden" id="userId" name="id">
          
          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-person"></i> Nombre Completo *
            </label>
            <input type="text" class="form-control" id="nombre" name="nombre" 
                   placeholder="Ej: Juan Pérez" required>
          </div>

          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-person-circle"></i> Nombre de Usuario *
            </label>
            <input type="text" class="form-control" id="usuario" name="usuario" 
                   placeholder="Ej: juanperez" required>
            <small class="text-muted">Sin espacios ni caracteres especiales</small>
          </div>

          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-lock"></i> Contraseña <span id="labelClave">*</span>
            </label>
            <div class="input-group">
              <input type="password" class="form-control" id="clave" name="clave" 
                     placeholder="Mínimo 4 caracteres">
              <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
            <small class="text-muted" id="helpClave">Requerida al crear usuario</small>
          </div>

          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-briefcase"></i> Rol *
            </label>
            <select class="form-select" id="rol" name="rol" required>
              <option value="">Seleccionar rol...</option>
              <option value="gerente general">Gerente General</option>
              <option value="contador">Contador</option>
              <option value="asistente_contable">Asistente Contable</option>
            </select>
          </div>

          <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle"></i> 
            <strong>Importante:</strong> El usuario tendrá acceso según su rol asignado.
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
<script src="../assets/js/usuarios.js"></script>

