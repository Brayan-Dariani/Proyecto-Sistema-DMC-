let todosLosMovimientos = [];

document.addEventListener('DOMContentLoaded', () => {
    guardarMovimientosOriginales();
    
    document.getElementById('formMovimiento').addEventListener('submit', registrarMovimiento);
    document.getElementById('filterMovimiento').addEventListener('change', filtrarMovimientos);
    document.getElementById('searchProducto').addEventListener('input', filtrarMovimientos);
    
    const modal = document.getElementById('modalMovimiento');
    modal.addEventListener('hidden.bs.modal', resetFormulario);
    
    document.getElementById('producto').addEventListener('change', verificarStockDisponible);
    document.getElementById('movimiento').addEventListener('change', verificarStockDisponible);
});

function guardarMovimientosOriginales() {
    const filas = document.querySelectorAll('#tableMovimientos tbody tr');
    todosLosMovimientos = Array.from(filas).map(fila => {
        if (!fila.dataset.id) return null;
        return {
            id: fila.dataset.id,
            producto: fila.cells[0].textContent.trim(),
            movimiento: fila.cells[2].textContent.trim().toLowerCase(),
            elemento: fila
        };
    }).filter(m => m !== null);
}

async function registrarMovimiento(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    formData.append('action', 'crear');
    
    try {
        const response = await fetch('../backend/inventarios_crud.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalMovimiento')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al procesar la solicitud', 'danger');
        console.error(error);
    }
}

async function eliminarMovimiento(id) {
    if (!confirm('¿Estás seguro de eliminar este movimiento? Esto afectará el stock del producto.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('id', id);
        
        const response = await fetch('../backend/inventarios_crud.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            
            const fila = document.querySelector(`tr[data-id="${id}"]`);
            fila.style.transition = 'all 0.3s ease';
            fila.style.opacity = '0';
            fila.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                location.reload();
            }, 300);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al eliminar', 'danger');
        console.error(error);
    }
}

async function verificarStockDisponible() {
    const producto = document.getElementById('producto').value.trim();
    const movimiento = document.getElementById('movimiento').value;
    
    if (!producto || movimiento !== 'salida') return;
    
    try {
        const response = await fetch(`../backend/inventarios_crud.php?action=stock&producto=${encodeURIComponent(producto)}`);
        const data = await response.json();
        
        if (data.success) {
            const cantidadInput = document.getElementById('cantidad');
            cantidadInput.max = data.stock;
            
            if (data.stock === 0) {
                mostrarAlerta(`Sin stock disponible de "${producto}"`, 'warning');
                cantidadInput.disabled = true;
            } else {
                cantidadInput.disabled = false;
                cantidadInput.placeholder = `Máx: ${data.stock} unidades`;
            }
        }
    } catch (error) {
        console.error('Error al verificar stock:', error);
    }
}

function filtrarMovimientos() {
    const searchTerm = document.getElementById('searchProducto').value.toLowerCase();
    const tipoFiltro = document.getElementById('filterMovimiento').value.toLowerCase();
    
    todosLosMovimientos.forEach(mov => {
        let mostrar = true;
        
        if (searchTerm && !mov.producto.toLowerCase().includes(searchTerm)) {
            mostrar = false;
        }
        
        if (tipoFiltro && mov.movimiento !== tipoFiltro) {
            mostrar = false;
        }
        
        mov.elemento.style.display = mostrar ? '' : 'none';
    });
}

function resetFormulario() {
    document.getElementById('formMovimiento').reset();
    document.getElementById('cantidad').disabled = false;
    document.getElementById('cantidad').placeholder = '';
    document.getElementById('cantidad').max = '';
}

function mostrarAlerta(mensaje, tipo) {
    const alertaDiv = document.createElement('div');
    alertaDiv.className = `alert alert-${tipo} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    alertaDiv.style.zIndex = '9999';
    alertaDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertaDiv);
    
    setTimeout(() => {
        alertaDiv.remove();
    }, 4000);
}