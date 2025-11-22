document.addEventListener("DOMContentLoaded", async () => {
  await cargarResumen();
  await cargarGraficoFinanciero();
});

// ========================================
// CARGAR RESUMEN DE TARJETAS
// ========================================
async function cargarResumen() {
  try {
    const response = await fetch("../backend/reportes.php?action=resumen");
    if (!response.ok) throw new Error("Error al cargar datos");
    
    const data = await response.json();
    console.log("Datos resumen:", data);

    // Actualizar tarjetas
    animateCounter('[data-type="ingresos"]', data.ingresos || 0);
    animateCounter('[data-type="egresos"]', data.egresos || 0);
    animateCounter('[data-type="saldo"]', data.saldo || 0);
    animateCounter('[data-type="inventario"]', data.inventario || 0, false);

  } catch (error) {
    console.error("Error:", error);
    showError("No se pudieron cargar los datos del resumen");
  }
}

// ========================================
// ANIMAR CONTADORES
// ========================================
function animateCounter(selector, finalValue, isCurrency = true) {
  const element = document.querySelector(selector);
  if (!element) return;

  let current = 0;
  const increment = finalValue / 50;
  const duration = 1000;
  const stepTime = duration / 50;

  const timer = setInterval(() => {
    current += increment;
    if (current >= finalValue) {
      current = finalValue;
      clearInterval(timer);
    }
    
    element.textContent = isCurrency 
      ? `$${Math.round(current).toLocaleString('es-CO')}` 
      : Math.round(current);
  }, stepTime);
}

// ========================================
// CARGAR GRÁFICO FINANCIERO MENSUAL
// ========================================
let chartFinanciero = null;
let chartDistribucion = null;

async function cargarGraficoFinanciero() {
  try {
    const year = document.getElementById('chartYear')?.value || new Date().getFullYear();
    const response = await fetch(`../backend/reportes.php?action=graficos_mensual&year=${year}`);
    
    if (!response.ok) throw new Error('Error al cargar gráficos');
    
    const data = await response.json();
    console.log("Datos gráfico mensual:", data);

    // Destruir gráfico anterior si existe
    if (chartFinanciero) {
      chartFinanciero.destroy();
    }
    if (chartDistribucion) {
      chartDistribucion.destroy();
    }

    // ========================================
    // GRÁFICO DE BARRAS AGRUPADAS
    // ========================================
    const ctxBar = document.getElementById('chartFinanciero');
    if (ctxBar) {
      chartFinanciero = new Chart(ctxBar.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
          datasets: [
            {
              label: 'Ingresos',
              data: data.ingresosMensuales || Array(12).fill(0),
              backgroundColor: 'rgba(0, 150, 136, 0.8)',
              borderColor: '#009688',
              borderWidth: 2,
              borderRadius: 8,
              barThickness: 40
            },
            {
              label: 'Egresos',
              data: data.egresosMensuales || Array(12).fill(0),
              backgroundColor: 'rgba(229, 57, 53, 0.8)',
              borderColor: '#e53935',
              borderWidth: 2,
              borderRadius: 8,
              barThickness: 40
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: {
                usePointStyle: true,
                padding: 20,
                font: { size: 13, weight: 'bold' }
              }
            },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.9)',
              padding: 15,
              titleFont: { size: 14, weight: 'bold' },
              bodyFont: { size: 13 },
              callbacks: {
                label: function(context) {
                  return context.dataset.label + ': $' + context.parsed.y.toLocaleString('es-CO');
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  return '$' + value.toLocaleString('es-CO');
                },
                font: { size: 10 }
              },
              grid: {
                color: 'rgba(0,0,0,0.05)',
                drawBorder: false
              }
            },
            x: {
              grid: { display: false },
              ticks: { font: { size: 11, weight: 'bold' } }
            }
          },
          interaction: {
            mode: 'index',
            intersect: false
          }
        }
      });
    }

    // ========================================
    // GRÁFICO DE DONA
    // ========================================
    const ctxPie = document.getElementById('chartDistribucion');
    if (ctxPie) {
      const totalIngresos = data.totalIngresos || 0;
      const totalEgresos = data.totalEgresos || 0;

      chartDistribucion = new Chart(ctxPie.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: ['Ingresos', 'Egresos'],
          datasets: [{
            data: [totalIngresos, totalEgresos || 0.01],
            backgroundColor: ['#009688', '#e53935'],
            borderWidth: 0,
            hoverOffset: 15
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.9)',
              padding: 15,
              callbacks: {
                label: function(context) {
                  const value = context.parsed;
                  const total = totalIngresos + totalEgresos;
                  const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                  return context.label + ': $' + value.toLocaleString('es-CO') + ' (' + percentage + '%)';
                }
              }
            }
          },
          cutout: '75%'
        }
      });
    }

    // ========================================
    // ACTUALIZAR RESUMEN EJECUTIVO
    // ========================================
    actualizarResumenEjecutivo(data);

  } catch (error) {
    console.error("Error al cargar gráfico:", error);
    showError("Error al cargar el análisis financiero");
  }
}

// ========================================
// ACTUALIZAR RESUMEN EJECUTIVO
// ========================================
function actualizarResumenEjecutivo(data) {
  const balance = (data.totalIngresos || 0) - (data.totalEgresos || 0);
  const totalOp = (data.totalIngresos || 0) + (data.totalEgresos || 0);
  const promedio = totalOp / 12;
  
  // Balance positivo
  document.getElementById('balancePositivo').textContent = '$' + balance.toLocaleString('es-CO');
  document.getElementById('progressPositivo').style.width = '100%';
  
  // Total operaciones
  document.getElementById('totalOperaciones').textContent = Math.round(totalOp).toLocaleString('es-CO');
  document.getElementById('progressOperaciones').style.width = '75%';
  
  // Promedio mensual
  document.getElementById('promedioMensual').textContent = '$' + Math.round(promedio).toLocaleString('es-CO');
  document.getElementById('progressPromedio').style.width = '60%';
  
  // Mes con mayor actividad
  const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
  const ingresos = data.ingresosMensuales || [];
  const maxIndex = ingresos.indexOf(Math.max(...ingresos));
  document.getElementById('mesMayor').textContent = meses[maxIndex] || 'N/A';
}

// ========================================
// MOSTRAR ERRORES
// ========================================
function showError(msg) {
  const alert = document.createElement("div");
  alert.className = "alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3";
  alert.style.zIndex = "9999";
  alert.innerHTML = `
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    ${msg} 
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  `;
  document.querySelector(".content")?.prepend(alert);
  setTimeout(() => alert.remove(), 4000);
}

// ========================================
// CAMBIAR AÑO DEL GRÁFICO
// ========================================
document.getElementById('chartYear')?.addEventListener('change', () => {
  cargarGraficoFinanciero();
});

