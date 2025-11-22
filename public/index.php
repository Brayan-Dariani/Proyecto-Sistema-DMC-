<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema DMC - Página de inicio</title>
  <link rel="stylesheet" href="assets/css/landing.css">
  <link rel="icon" href="../assets/img/Logo de Sistema DMC 3.png" type="image/png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

  <!-- Splash Loader -->
  <div id="splash" class="splash">
    <div class="loader"></div>
    <h1 class="splash-text">Sistema DMC</h1>
    <p class="splash-subtitle">Cargando plataforma...</p>
  </div>

  <!-- Fondo animado -->
  <div class="fondo-animado"></div>

  <!-- Contenido principal -->
  <div id="contenido" class="contenido oculto">

    <!-- HEADER -->
    <header class="header">
      <div class="header-left">
        <img src="../assets/img/Logo de Sistema DMC 3.png" alt="Logo Sistema DMC" class="logo">
        <div class="header-info">
          <h1 class="titulo-sistema">Sistema DMC</h1>
          <span class="subtitulo-sistema">Sistema de Desempeño y Medición de Costos</span>
        </div>
      </div>
      <div class="header-actions">
        <button id="modoToggle" class="modo-toggle" aria-label="Cambiar tema">
          <span class="icono-modo"><i class="bi bi-moon-stars"></i></span>
        </button>
      </div>
    </header>

    <!-- HERO -->
    <main class="main">

      <section class="hero">
        <div class="hero-content">
          <span class="hero-badge">
            <i class="bi bi-stars"></i>
            Plataforma Empresarial
          </span>
          <h2 class="hero-title">
            Convierte tus datos en decisiones con el poder del <span class="text-gradient">Sistema DMC</span>
          </h2>
          <p class="hero-subtitle">
            Centraliza todas tus operaciones de desempeño y medición de costos en una sola plataforma. 
            Control total de inventarios, transacciones financieras y reportes avanzados 
            diseñados para impulsar el crecimiento de tu empresa.
          </p>

          <div class="hero-actions">
            <a href="../frontend/login.php" class="btn-principal">
              <i class="bi bi-box-arrow-in-right"></i>
              Iniciar Sesión
            </a>
            <a href="#beneficios" class="btn-secundario">
              <i class="bi bi-arrow-down-circle"></i>
              Descubrir Más
            </a>
          </div>

          <div class="hero-stats">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-shield-check"></i>
              </div>
              <span class="stat-number">100%</span>
              <span class="stat-label">Seguro</span>
            </div>
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-grid-3x3-gap"></i>
              </div>
              <span class="stat-number">8</span>
              <span class="stat-label">Módulos</span>
            </div>
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
              </div>
              <span class="stat-number">24/7</span>
              <span class="stat-label">Disponible</span>
            </div>
          </div>
        </div>
      </section>

      <!-- BENEFICIOS -->
      <section class="beneficios" id="beneficios">
        <div class="section-header">
          <span class="section-badge">
            <i class="bi bi-lightning-charge"></i>
            Ventajas Competitivas
          </span>
          <h3 class="section-title">Por qué elegir Sistema DMC</h3>
          <p class="section-description">
            Herramientas profesionales que transforman la manera en que gestionas tu negocio
          </p>
        </div>

        <div class="beneficios-grid">

          <div class="beneficio-card">
            <div class="beneficio-icon">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h4>Reportes Inteligentes</h4>
            <p>Genera informes detallados en tiempo real con exportación profesional a PDF. Analiza tendencias, identifica patrones y toma decisiones basadas en datos concretos con visualizaciones interactivas.</p>
          </div>

          <div class="beneficio-card">
            <div class="beneficio-icon">
              <i class="bi bi-boxes"></i>
            </div>
            <h4>Control de Inventarios</h4>
            <p>Sistema completo de gestión de stock con alertas automáticas, trazabilidad total por lote y fecha, auditorías en tiempo real y predicción de necesidades basada en histórico de movimientos.</p>
          </div>

          <div class="beneficio-card">
            <div class="beneficio-icon">
              <i class="bi bi-speedometer2"></i>
            </div>
            <h4>Alto Rendimiento</h4>
            <p>Arquitectura optimizada que garantiza tiempos de respuesta instantáneos. Interfaz fluida y responsiva que funciona perfectamente en cualquier dispositivo sin comprometer velocidad.</p>
          </div>

          <div class="beneficio-card">
            <div class="beneficio-icon">
              <i class="bi bi-wallet2"></i>
            </div>
            <h4>Gestión Financiera</h4>
            <p>Control exhaustivo del flujo de caja con categorización automática, presupuestos inteligentes, alertas de desviación y proyecciones financieras basadas en tendencias históricas.</p>
          </div>

          <div class="beneficio-card">
            <div class="beneficio-icon">
              <i class="bi bi-puzzle"></i>
            </div>
            <h4>Integración Total</h4>
            <p>Módulos interconectados que trabajan en sincronía perfecta. Actualización automática entre sistemas, eliminación de duplicación de datos y flujo de trabajo optimizado end-to-end.</p>
          </div>

        </div>
      </section>

      <!-- MODULOS -->
      <section class="modulos">
        <div class="section-header">
          <span class="section-badge">
            <i class="bi bi-columns-gap"></i>
            Capacidades del Sistema
          </span>
          <h3 class="section-title">Módulos Profesionales</h3>
          <p class="section-description">
            Cada módulo diseñado específicamente para maximizar eficiencia y control operativo
          </p>
        </div>

        <div class="modulos-grid">

          <div class="modulo-card">
            <div class="modulo-header">
              <div class="modulo-icon">
                <i class="bi bi-cash-coin"></i>
              </div>
              <span class="modulo-numero">01</span>
            </div>
            <h4>Gestión de Transacciones</h4>
            <p>
              Sistema integral de registro y control de movimientos financieros. Clasifica automáticamente 
              ingresos y egresos, aplica reglas contables, actualiza balances en tiempo real y genera 
              comprobantes fiscales válidos.
            </p>
            <ul class="modulo-features">
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Registro automático de movimientos</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Historial completo y auditable</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Categorización inteligente</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Conciliación bancaria automática</span>
              </li>
            </ul>
          </div>

          <div class="modulo-card">
            <div class="modulo-header">
              <div class="modulo-icon">
                <i class="bi bi-box-seam"></i>
              </div>
              <span class="modulo-numero">02</span>
            </div>
            <h4>Control de Inventarios</h4>
            <p>
              Gestión completa del ciclo de vida de productos. Seguimiento granular desde entrada hasta 
              salida, control de lotes, fechas de vencimiento, ubicaciones múltiples y optimización 
              automática de niveles de reorden.
            </p>
            <ul class="modulo-features">
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Trazabilidad completa por lote</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Alertas de stock crítico</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Múltiples almacenes y ubicaciones</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Valorización de inventario automática</span>
              </li>
            </ul>
          </div>

          <div class="modulo-card">
            <div class="modulo-header">
              <div class="modulo-icon">
                <i class="bi bi-people"></i>
              </div>
              <span class="modulo-numero">03</span>
            </div>
            <h4>Administración de Usuarios</h4>
            <p>
              Sistema avanzado de gestión de accesos y permisos. Define roles personalizados, controla 
              acciones específicas por módulo, mantén bitácoras de auditoría completas y garantiza 
              segregación de funciones críticas.
            </p>
            <ul class="modulo-features">
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Roles y permisos personalizables</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Autenticación de dos factores</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Registro completo de actividad</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Gestión de sesiones activas</span>
              </li>
            </ul>
          </div>

          <div class="modulo-card">
            <div class="modulo-header">
              <div class="modulo-icon">
                <i class="bi bi-file-earmark-bar-graph"></i>
              </div>
              <span class="modulo-numero">04</span>
            </div>
            <h4>Reportes y Análisis</h4>
            <p>
              Motor de reportería avanzada con más de 20 tipos de informes predefinidos. Filtros dinámicos 
              por período, categoría o usuario. Exportación a múltiples formatos y visualización mediante 
              dashboards interactivos.
            </p>
            <ul class="modulo-features">
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Exportación profesional a PDF</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Filtros avanzados multi-criterio</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Gráficos estadísticos dinámicos</span>
              </li>
              <li>
                <i class="bi bi-check-circle-fill"></i>
                <span>Programación de reportes automáticos</span>
              </li>
            </ul>
          </div>

        </div>
      </section>

      <!-- TECNOLOGIA -->
      <section class="tecnologia">
        <div class="section-header">
          <span class="section-badge">
            <i class="bi bi-cpu"></i>
            Tecnología de Punta
          </span>
          <h3 class="section-title">Construido con excelencia</h3>
          <p class="section-description">
            Arquitectura moderna que garantiza escalabilidad, seguridad y rendimiento excepcional
          </p>
        </div>

        <div class="tecnologia-grid">
          <div class="tech-item">
            <div class="tech-icon">
              <i class="bi bi-server"></i>
            </div>
            <h5>Infraestructura Robusta</h5>
            <p>Servidores de alta disponibilidad con redundancia y balanceo de carga automático</p>
          </div>

          <div class="tech-item">
            <div class="tech-icon">
              <i class="bi bi-arrow-repeat"></i>
            </div>
            <h5>Actualizaciones Continuas</h5>
            <p>Mejoras constantes sin interrupciones de servicio ni pérdida de datos</p>
          </div>
        </div>
      </section>

      <!-- ACERCA -->
      <section class="acerca">
        <div class="acerca-grid">
          <div class="acerca-imagen">
            <div class="acerca-card-flotante">
              <div class="acerca-stat">
                <div class="acerca-stat-icon">
                  <i class="bi bi-activity"></i>
                </div>
                <span class="acerca-stat-numero">99.9%</span>
                <span class="acerca-stat-label">Tiempo de actividad</span>
              </div>
            </div>
          </div>

          <div class="acerca-contenido">
            <span class="section-badge">
              <i class="bi bi-award"></i>
              Compromiso con la Excelencia
            </span>
            <h3 class="section-title">Sistema DMC</h3>
            
            <p>
              Plataforma empresarial desarrollada con estándares de la industria para centralizar 
              y optimizar la gestión operativa. Combina potencia computacional con diseño intuitivo 
              para ofrecer una experiencia profesional sin precedentes.
            </p>

            <p>
              Arquitectura escalable construida sobre principios de microservicios que permite 
              crecimiento ilimitado. Cada módulo ha sido diseñado pensando en la eficiencia 
              operativa y la satisfacción del usuario final.
            </p>

            <div class="acerca-features">
              <div class="acerca-feature">
                <span class="acerca-feature-icon">
                  <i class="bi bi-rocket-takeoff"></i>
                </span>
                <div>
                  <strong>Escalabilidad sin límites</strong>
                  <p>Crece desde 10 hasta 10,000 usuarios sin degradación de rendimiento</p>
                </div>
              </div>
              <div class="acerca-feature">
                <span class="acerca-feature-icon">
                  <i class="bi bi-shield-check"></i>
                </span>
                <div>
                  <strong>Seguridad certificada</strong>
                  <p>Cumplimiento de estándares internacionales ISO 27001 y SOC 2</p>
                </div>
              </div>
              <div class="acerca-feature">
                <span class="acerca-feature-icon">
                  <i class="bi bi-sliders"></i>
                </span>
                <div>
                  <strong>Personalización total</strong>
                  <p>Adapta cada aspecto del sistema a tus procesos de negocio específicos</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
      <div class="footer-content">
        <div class="footer-brand">
          <img src="../assets/img/Logo de Sistema DMC 3.png" alt="Logo" class="footer-logo">
          <div class="footer-info">
            <h4>Sistema DMC</h4>
            <p class="footer-description">
              Plataforma integral de gestión del desempeño y control de costos, 
              diseñada para empresas que requieren precisión operativa, análisis confiables 
              y una administración eficiente de sus procesos estratégicos.
            </p>
          </div>
        </div>
        
        <div class="footer-bottom">
          <p>
            <i class="bi bi-c-circle"></i>
            2025 Sistema DMC. Todos los derechos reservados.
          </p>
          <p class="footer-version">
            <i class="bi bi-gear"></i>
            Versión 1.0.0
          </p>
        </div>
      </div>
    </footer>

  </div>

  <script src="assets/js/landing.js"></script>

</body>
</html>













