let todasLasTransacciones = [];

document.addEventListener('DOMContentLoaded', () => {
    cargarTotales();
    guardarTransaccionesOriginales();
    
    document.getElementById('formTransaccion').addEventListener('submit', guardarTransaccion);
    document.getElementById('searchInput').addEventListener('input', filtrarTransacciones);
    document.getElementById('filterTipo').addEventListener('change', filtrarTransacciones);
    document.getElementById('filterCategoria').addEventListener('change', filtrarTransacciones);
    document.getElementById('filterFecha').addEventListener('change', filtrarTransacciones);
    
    const modal = document.getElementById('modalTransaccion');
    modal.addEventListener('hidden.bs.modal', resetFormulario);
});

function guardarTransaccionesOriginales() {
    const filas = document.querySelectorAll('#tableTransacciones tbody tr[data-id]');
    todasLasTransacciones = Array.from(filas).map(fila => ({
        id: fila.dataset.id,
        descripcion: fila.cells[1].textContent.trim(),
        categoria: fila.dataset.categoria || '',
        monto: fila.cells[3].textContent.trim(),
        tipo: fila.cells[4].textContent.trim().toLowerCase(),
        fecha: fila.cells[5].textContent.trim(),
        elemento: fila
    }));
    
    actualizarContadorRegistros();
}

async function cargarTotales() {
    try {
        const response = await fetch('../backend/transacciones_crud.php?action=totales');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('totalIngresos').textContent = formatearMoneda(data.ingresos);
            document.getElementById('totalEgresos').textContent = formatearMoneda(data.egresos);
            document.getElementById('balance').textContent = formatearMoneda(data.balance);
        }
    } catch (error) {
        console.error('Error al cargar totales:', error);
    }
}

async function guardarTransaccion(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const id = document.getElementById('transaccionId').value;
    
    formData.append('action', id ? 'editar' : 'crear');
    
    try {
        const response = await fetch('../backend/transacciones_crud.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalTransaccion')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al procesar la solicitud', 'danger');
        console.error(error);
    }
}

async function editarTransaccion(id) {
    try {
        const response = await fetch(`../backend/transacciones_crud.php?action=obtener&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('modalTitle').textContent = 'Editar Transacción';
            document.getElementById('transaccionId').value = data.data.id;
            document.getElementById('numero_comprobante').value = data.data.numero_comprobante || '';
            document.getElementById('descripcion').value = data.data.descripcion;
            document.getElementById('monto').value = data.data.monto;
            document.getElementById('tipo').value = data.data.tipo;
            document.getElementById('observaciones').value = data.data.observaciones || '';
            
            // Filtrar y seleccionar categoría
            filtrarCategorias();
            document.getElementById('categoria_id').value = data.data.categoria_id;
            
            new bootstrap.Modal(document.getElementById('modalTransaccion')).show();
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al cargar los datos', 'danger');
        console.error(error);
    }
}

async function eliminarTransaccion(id) {
    if (!confirm('¿Estás seguro de eliminar esta transacción? Esta acción afectará el libro diario y no se puede deshacer.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('id', id);
        
        const response = await fetch('../backend/transacciones_crud.php', {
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
                fila.remove();
                cargarTotales();
                guardarTransaccionesOriginales();
            }, 300);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al eliminar', 'danger');
        console.error(error);
    }
}

function filtrarTransacciones() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const tipoFiltro = document.getElementById('filterTipo').value.toLowerCase();
    const categoriaFiltro = document.getElementById('filterCategoria').value.toLowerCase();
    const fechaFiltro = document.getElementById('filterFecha').value;
    
    todasLasTransacciones.forEach(trans => {
        let mostrar = true;
        
        if (searchTerm && !trans.descripcion.toLowerCase().includes(searchTerm)) {
            mostrar = false;
        }
        
        if (tipoFiltro && trans.tipo !== tipoFiltro) {
            mostrar = false;
        }
        
        if (categoriaFiltro && trans.categoria.toLowerCase() !== categoriaFiltro) {
            mostrar = false;
        }
        
        if (fechaFiltro) {
            const fechaTrans = trans.fecha.split(' ')[0].split('/').reverse().join('-');
            if (fechaTrans !== fechaFiltro) {
                mostrar = false;
            }
        }
        
        trans.elemento.style.display = mostrar ? '' : 'none';
    });
    
    actualizarContadorRegistros();
}

function limpiarFiltros() {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterTipo').value = '';
    document.getElementById('filterCategoria').value = '';
    document.getElementById('filterFecha').value = '';
    
    todasLasTransacciones.forEach(trans => {
        trans.elemento.style.display = '';
    });
    
    actualizarContadorRegistros();
}

// Filtrar categorías según tipo seleccionado
function filtrarCategorias() {
    const tipo = document.getElementById('tipo').value;
    const categoriaSelect = document.getElementById('categoria_id');
    const opciones = categoriaSelect.querySelectorAll('option');
    
    if (!tipo) {
        categoriaSelect.innerHTML = '<option value="">Seleccione tipo primero...</option>';
        return;
    }
    
    opciones.forEach(opcion => {
        if (opcion.value === '') {
            opcion.style.display = '';
            opcion.textContent = 'Seleccionar categoría...';
        } else {
            const tipoOpcion = opcion.dataset.tipo;
            opcion.style.display = (tipoOpcion === tipo) ? '' : 'none';
        }
    });
    
    categoriaSelect.value = '';
}

function resetFormulario() {
    document.getElementById('modalTitle').textContent = 'Nueva Transacción';
    document.getElementById('formTransaccion').reset();
    document.getElementById('transaccionId').value = '';
    document.getElementById('categoria_id').innerHTML = '<option value="">Seleccione tipo primero...</option>';
}

function formatearMoneda(valor) {
    return '$' + parseFloat(valor).toLocaleString('es-CO', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function actualizarContadorRegistros() {
    const visibles = todasLasTransacciones.filter(t => t.elemento.style.display !== 'none').length;
    document.getElementById('totalRegistros').textContent = `${visibles} registro${visibles !== 1 ? 's' : ''}`;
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