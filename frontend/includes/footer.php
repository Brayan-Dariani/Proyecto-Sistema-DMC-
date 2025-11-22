<footer class="footer-modern">
    <div class="footer-content">
      <div class="footer-left">
        <p class="footer-copy">
          &copy; <?php echo date('Y'); ?> <strong>Sistema DMC</strong> - Sistema de Desempeño y Medicion de Costos
        </p>
      </div>
      
      <div class="footer-center">
        <div class="footer-links">
          <a href="dashboard.php" title="Dashboard">
            <i class="bi bi-house"></i>
          </a>
          <a href="transacciones.php" title="Transacciones">
            <i class="bi bi-cash-coin"></i>
          </a>
          <a href="inventarios.php" title="Inventarios">
            <i class="bi bi-box-seam"></i>
          </a>
          <a href="reportes.php" title="Reportes">
            <i class="bi bi-file-earmark-bar-graph"></i>
          </a>
        </div>
      </div>
      
      <div class="footer-right">
        <p class="footer-version">v1.0.0</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <?php 
  // Cargar scripts específicos solo en dashboard
  $current_page = basename($_SERVER['PHP_SELF']);
  if ($current_page === 'dashboard.php'): 
  ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="../assets/js/dashboard.js?v=<?php echo time(); ?>"></script>
  <?php endif; ?>

</body>
</html>




