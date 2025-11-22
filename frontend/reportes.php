<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/../backend/db.php';
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<main class="content">
  <!-- Header del módulo -->
  <div class="module-header fade-in">
    <div>
      <h2><i class="bi bi-box-seam"></i> Reportes de Inventario</h2>
      <p class="text-muted mb-0">Genera reportes detallados de movimientos de inventario</p>
    </div>
  </div>

  <!-- Formulario de filtros -->
  <div class="modern-card mb-4 fade-in">
    <div class="card-header-modern">
      <h5><i class="bi bi-funnel"></i> Configurar Reporte</h5>
    </div>
    <div class="card-body">
      <form id="filtrosReporte">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label fw-semibold">
              <i class="bi bi-arrow-left-right"></i> Tipo de Movimiento
            </label>
            <select id="tipoMovimiento" name="movimiento" class="form-select">
              <option value="">Todos los movimientos</option>
              <option value="entrada">📥 Entradas</option>
              <option value="salida">📤 Salidas</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">
              <i class="bi bi-calendar-event"></i> Fecha Desde
            </label>
            <input type="date" id="fechaInicio" name="desde" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">
              <i class="bi bi-calendar-check"></i> Fecha Hasta
            </label>
            <input type="date" id="fechaFin" name="hasta" class="form-control">
          </div>

          <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="button" id="btnGenerar" class="btn btn-primary flex-fill btn-modern">
              <i class="bi bi-search"></i> Generar
            </button>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-12">
            <div class="alert alert-info mb-0 d-flex align-items-start">
              <i class="bi bi-info-circle me-2 mt-1" style="font-size: 1.2rem;"></i>
              <div class="small">
                <strong>Consejos:</strong>
                <ul class="mb-0 mt-1 ps-3">
                  <li>Deja las fechas vacías para ver todos los registros históricos</li>
                  <li>Filtra por tipo de movimiento para análisis específicos</li>
                  <li>Los reportes incluyen resumen de entradas, salidas y balance</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Estadísticas rápidas -->
  <div class="row g-3 mb-4 d-none" id="statsReporte">
    <div class="col-md-3">
      <div class="stat-card stat-ingresos">
        <div class="stat-icon"><i class="bi bi-box-arrow-in-down"></i></div>
        <div class="stat-content">
          <p class="stat-label">Total Entradas</p>
          <h3 class="stat-value" id="totalEntradas">0</h3>
          <span class="stat-badge success">unidades</span>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="stat-card stat-egresos">
        <div class="stat-icon"><i class="bi bi-box-arrow-up"></i></div>
        <div class="stat-content">
          <p class="stat-label">Total Salidas</p>
          <h3 class="stat-value" id="totalSalidas">0</h3>
          <span class="stat-badge danger">unidades</span>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="stat-card stat-saldo">
        <div class="stat-icon"><i class="bi bi-calculator"></i></div>
        <div class="stat-content">
          <p class="stat-label">Balance</p>
          <h3 class="stat-value" id="balance">0</h3>
          <span class="stat-badge info">neto</span>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="stat-card stat-inventario">
        <div class="stat-icon"><i class="bi bi-list-check"></i></div>
        <div class="stat-content">
          <p class="stat-label">Registros</p>
          <h3 class="stat-value" id="totalRegistros">0</h3>
          <span class="stat-badge warning">movimientos</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Loading -->
  <div id="loadingReporte" class="text-center py-5 d-none">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
      <span class="visually-hidden">Cargando...</span>
    </div>
    <p class="mt-3 text-muted fw-semibold">Generando reporte de inventario...</p>
  </div>

  <!-- Contenedor del reporte -->
  <div id="contenedorReporte" class="fade-in"></div>

  <!-- Acciones de exportación -->
  <div id="accionesExport" class="d-none fade-in mt-4">
    <div class="modern-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h6 class="mb-1">
              <i class="bi bi-download"></i> Exportar Reporte
            </h6>
            <p class="text-muted mb-0 small">Descarga el reporte de inventario en formato PDF</p>
          </div>
          <button class="btn btn-danger btn-modern" id="btnPDF">
            <i class="bi bi-file-earmark-pdf"></i> Descargar PDF
          </button>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include('includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const hoy = new Date().toISOString().split('T')[0];
    $('#fechaInicio, #fechaFin').attr('max', hoy);

    // Generar reporte
    $("#btnGenerar").on("click", function() {
        const movimiento = $("#tipoMovimiento").val();
        const desde = $("#fechaInicio").val();
        const hasta = $("#fechaFin").val();

        // Validar fechas
        if (desde && hasta && desde > hasta) {
            mostrarAlerta('La fecha "Desde" no puede ser mayor que "Hasta"', 'warning');
            return;
        }

        $("#loadingReporte").removeClass("d-none");
        $("#contenedorReporte").html('');
        $("#accionesExport").addClass("d-none");
        $("#statsReporte").addClass("d-none");

        // Petición AJAX
        $.ajax({
            url: "../backend/reportes.php",
            type: "GET",
            data: { 
                tipo: 'inventarios',
                movimiento: movimiento,
                desde: desde,
                hasta: hasta
            },
            success: function(data) {
                $("#loadingReporte").addClass("d-none");
                $("#contenedorReporte").html(data);
                $("#accionesExport").removeClass("d-none");
                
                // Calcular estadísticas
                calcularEstadisticas();
                
                // Scroll suave
                $('html, body').animate({
                    scrollTop: $("#statsReporte").offset().top - 20
                }, 500);
            },
            error: function(xhr, status, error) {
                $("#loadingReporte").addClass("d-none");
                mostrarAlerta('Error al generar el reporte. Intenta nuevamente.', 'danger');
                console.error('Error:', error);
            }
        });
    });

    // Calcular estadísticas del reporte
    function calcularEstadisticas() {
        const filas = $("#contenedorReporte tbody tr");
        let entradas = 0, salidas = 0, totalRegs = 0;

        filas.each(function() {
            const tipo = $(this).find("td:eq(3)").text().trim().toLowerCase();
            const cantidad = parseInt($(this).find("td:eq(2)").text().replace(/\D/g, '')) || 0;
            
            if (tipo.includes('entrada')) {
                entradas += cantidad;
            } else if (tipo.includes('salida')) {
                salidas += cantidad;
            }
            totalRegs++;
        });

        const balance = entradas - salidas;

        $("#totalEntradas").text(entradas.toLocaleString('es-CO'));
        $("#totalSalidas").text(salidas.toLocaleString('es-CO'));
        $("#balance").text(balance.toLocaleString('es-CO'));
        $("#totalRegistros").text(totalRegs);
        
        // Cambiar color del balance
        const balanceEl = $("#balance");
        balanceEl.removeClass('text-success text-danger');
        balanceEl.addClass(balance >= 0 ? 'text-success' : 'text-danger');

        $("#statsReporte").removeClass("d-none");
    }

    // Exportar PDF
    $("#btnPDF").on("click", function() {
        const desde = $("#fechaInicio").val();
        const hasta = $("#fechaFin").val();
        
        window.open(
            `../backend/generar_pdf.php?desde=${desde}&hasta=${hasta}`,
            '_blank'
        );
    });

    // Mostrar alertas
    function mostrarAlerta(mensaje, tipo) {
        const alertaDiv = $('<div>')
            .addClass(`alert alert-${tipo} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`)
            .css('z-index', '9999')
            .html(`
                <i class="bi bi-${tipo === 'warning' ? 'exclamation-triangle' : 'check-circle'}-fill me-2"></i>
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `);
        
        $('body').append(alertaDiv);
        setTimeout(() => alertaDiv.alert('close'), 4000);
    }
});
</script>

<style>
#contenedorReporte .card {
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.table-responsive {
    max-height: 600px;
    overflow-y: auto;
}

.table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #0d47a1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #1976d2;
}

#statsReporte {
    animation: fadeInDown 0.6s ease-out;
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>




