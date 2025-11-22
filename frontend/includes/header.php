<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema DMC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/estilo.css?v=<?php echo time(); ?>">
  <link rel="icon" href="../assets/img/Logo de Sistema DMC 3.png">
</head>
<body>

  <!-- ===== HEADER MEJORADO ===== -->
  <header class="header-modern">
    <div class="header-content">
      <!-- Título -->
      <div class="header-brand">
        <div class="brand-text">
          <h3 class="brand-title">Sistema DMC</h3>
          <span class="brand-subtitle">Sistema de Desempeño y Medición de Costos</span>
        </div>
      </div>

      <!-- Menú de navegación rápida -->
      <nav class="header-nav d-none d-lg-flex">
        <a href="dashboard.php" class="nav-item" title="Dashboard">
          <i class="bi bi-speedometer2"></i>
          <span>Inicio</span>
        </a>
        <a href="transacciones.php" class="nav-item" title="Transacciones">
          <i class="bi bi-cash-coin"></i>
          <span>Transacciones</span>
        </a>
        <a href="inventarios.php" class="nav-item" title="Inventarios">
          <i class="bi bi-box-seam"></i>
          <span>Inventarios</span>
        </a>
        <a href="reportes.php" class="nav-item" title="Reportes">
          <i class="bi bi-file-earmark-bar-graph"></i>
          <span>Reportes</span>
        </a>
      </nav>

      <!-- Información de usuario -->
      <div class="header-actions">
        
        <!-- Dropdown de usuario -->
        <div class="user-dropdown">
          <button class="user-button" id="userDropdownBtn">
            <div class="user-avatar">
              <i class="bi bi-person-circle"></i>
            </div>
            <div class="user-details d-none d-md-block">
              <span class="user-name"><?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
              <span class="user-role"><?php echo htmlspecialchars($_SESSION['rol']); ?></span>
            </div>
            <i class="bi bi-chevron-down"></i>
          </button>

          <!-- Menu desplegable -->
          <div class="user-menu" id="userMenu">
            <div class="user-menu-header">
              <div class="user-avatar-large">
                <i class="bi bi-person-circle"></i>
              </div>
              <div>
                <p class="menu-user-name"><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
                <p class="menu-user-role"><?php echo htmlspecialchars($_SESSION['rol']); ?></p>
              </div>
            </div>
            <div class="user-menu-divider"></div>
            <a href="dashboard.php" class="user-menu-item">
              <i class="bi bi-house"></i>
              <span>Inicio</span>
            </a>
            <?php if ($_SESSION['rol'] === 'gerente general'): ?>
              <a href="usuarios.php" class="user-menu-item">
                <i class="bi bi-people"></i>
                <span>Gestión de Usuarios</span>
              </a>
            <?php endif; ?>
            <div class="user-menu-divider"></div>
            <a href="logout.php" class="user-menu-item logout">
              <i class="bi bi-box-arrow-right"></i>
              <span>Cerrar Sesión</span>
            </a>
          </div>
        </div>

        <!-- Botón menú móvil -->
        <button class="mobile-menu-btn d-lg-none" id="mobileMenuBtn">
          <i class="bi bi-list"></i>
        </button>
      </div>
    </div>
  </header>

  <script>
    // Toggle del menú de usuario
    document.getElementById('userDropdownBtn').addEventListener('click', function(e) {
      e.stopPropagation();
      document.getElementById('userMenu').classList.toggle('active');
    });

    // Cerrar menú al hacer clic fuera
    document.addEventListener('click', function(e) {
      const userMenu = document.getElementById('userMenu');
      const userButton = document.getElementById('userDropdownBtn');
      
      if (!userButton.contains(e.target) && !userMenu.contains(e.target)) {
        userMenu.classList.remove('active');
      }
    });

    // Toggle sidebar en móvil
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    if (mobileMenuBtn) {
      mobileMenuBtn.addEventListener('click', function() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
          sidebar.classList.toggle('active');
        }
      });
    }
  </script>








