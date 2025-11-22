<aside class="sidebar">
  <div class="sidebar-header">
    <img src="../assets/img/Logo de Sistema DMC 3.png" alt="Logo" class="sidebar-logo">
    <h5 class="sidebar-title">Menú Principal</h5>
  </div>

  <nav class="sidebar-nav">
    <a href="dashboard.php" class="sidebar-link">
      <i class="bi bi-speedometer2"></i>
      <span>Inicio</span>
    </a>
    
    <a href="transacciones.php" class="sidebar-link">
      <i class="bi bi-cash-coin"></i>
      <span>Transacciones</span>
    </a>
    
    <a href="inventarios.php" class="sidebar-link">
      <i class="bi bi-box-seam"></i>
      <span>Inventarios</span>
    </a>
    
    <a href="reportes.php" class="sidebar-link">
      <i class="bi bi-file-earmark-bar-graph"></i>
      <span>Reportes</span>
    </a>
    
    <?php if ($_SESSION['rol'] === 'gerente general'): ?>
      <a href="usuarios.php" class="sidebar-link">
        <i class="bi bi-people"></i>
        <span>Usuarios</span>
      </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar">
        <i class="bi bi-person-circle"></i>
      </div>
      <div class="user-info">
        <p class="user-name"><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
        <p class="user-role"><?php echo htmlspecialchars($_SESSION['rol']); ?></p>
      </div>
    </div>
    
    <a href="logout.php" class="sidebar-link logout-link">
      <i class="bi bi-box-arrow-right"></i>
      <span>Cerrar Sesión</span>
    </a>
  </div>
</aside>






