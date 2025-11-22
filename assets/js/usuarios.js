// Variables globales
let todosLosUsuarios = [];

// Cargar al iniciar
document.addEventListener('DOMContentLoaded', () => {
    cargarUsuarios();
    cargarEstadisticas();
    
    // Event listeners
    document.getElementById('formUsuario').addEventListener('submit', guardarUsuario);
    document.getElementById('searchUsuario').addEventListener('input', filtrarUsuarios);
    document.getElementById('togglePassword').addEventListener('click', togglePassword);
    
    // Reset modal al cerrar
    const modal = document.getElementById('modalUsuario');
    modal.addEventListener('hidden.bs.modal', resetFormulario);
});

// ========== CARGAR USUARIOS ==========
async function cargarUsuarios() {
    try {
        const response = await fetch('../backend/usuarios_crud.php?action=listar');
        const data = await response.json();
        
        if (data.success) {
            todosLosUsuarios = data.data;
            renderizarTabla(data.data);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al cargar usuarios', 'danger');
        console.error(error);
    }
}

// ========== RENDERIZAR TABLA ==========
function renderizarTabla(usuarios) {
    const tbody = document.querySelector('#tablaUsuarios tbody');
    
    if (usuarios.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-2">No hay usuarios registrados</p>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = usuarios.map(u => {
        const rolBadge = getRolBadge(u.rol);
        const fecha = new Date(u.creado_en).toLocaleDateString('es-CO');
        
        return `
            <tr data-id="${u.id}">
                <td class="fw-bold">#${u.id}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="user-avatar">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <span>${u.nombre}</span>
                    </div>
                </td>
                <td class="text-muted">@${u.usuario}</td>
                <td>${rolBadge}</td>
                <td class="text-muted">${fecha}</td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary" onclick="editarUsuario(${u.id})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(${u.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

// ========== OBTENER BADGE DE ROL ==========
function getRolBadge(rol) {
    const badges = {
        'gerente general': '<span class="role-badge gerente"><i class="bi bi-star-fill"></i> Gerente General</span>',
        'contador': '<span class="role-badge contador"><i class="bi bi-calculator"></i> Contador</span>',
        'asistente_contable': '<span class="role-badge asistente"><i class="bi bi-person-workspace"></i> Asistente Contable</span>'
    };
    return badges[rol] || rol;
}

// ========== CARGAR ESTADÍSTICAS ==========
async function cargarEstadisticas() {
    try {
        const response = await fetch('../backend/usuarios_crud.php?action=estadisticas');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('totalGerentes').textContent = data.gerentes;
            document.getElementById('totalContadores').textContent = data.contadores;
            document.getElementById('totalAsistentes').textContent = data.asistentes;
        }
    } catch (error) {
        console.error('Error al cargar estadísticas:', error);
    }
}

// ========== GUARDAR USUARIO ==========
async function guardarUsuario(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const id = document.getElementById('userId').value;
    
    // Validar contraseña en creación
    const clave = formData.get('clave');
    if (!id && (!clave || clave.length < 4)) {
        mostrarAlerta('La contraseña debe tener al menos 4 caracteres', 'warning');
        return;
    }
    
    formData.append('action', id ? 'editar' : 'crear');
    
    try {
        const response = await fetch('../backend/usuarios_crud.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalUsuario')).hide();
            cargarUsuarios();
            cargarEstadisticas();
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al guardar usuario', 'danger');
        console.error(error);
    }
}

// ========== EDITAR USUARIO ==========
async function editarUsuario(id) {
    try {
        const response = await fetch(`../backend/usuarios_crud.php?action=obtener&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const usuario = data.data;
            
            document.getElementById('modalTitle').textContent = 'Editar Usuario';
            document.getElementById('userId').value = usuario.id;
            document.getElementById('nombre').value = usuario.nombre;
            document.getElementById('usuario').value = usuario.usuario;
            document.getElementById('rol').value = usuario.rol;
            document.getElementById('clave').value = '';
            document.getElementById('clave').required = false;
            document.getElementById('labelClave').textContent = '';
            document.getElementById('helpClave').textContent = 'Dejar vacío para mantener la actual';
            
            new bootstrap.Modal(document.getElementById('modalUsuario')).show();
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al cargar datos del usuario', 'danger');
        console.error(error);
    }
}

// ========== ELIMINAR USUARIO ==========
async function eliminarUsuario(id) {
    if (!confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('id', id);
        
        const response = await fetch('../backend/usuarios_crud.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            
            // Eliminar fila con animación
            const fila = document.querySelector(`tr[data-id="${id}"]`);
            fila.style.transition = 'all 0.3s ease';
            fila.style.opacity = '0';
            fila.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                cargarUsuarios();
                cargarEstadisticas();
            }, 300);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    } catch (error) {
        mostrarAlerta('Error al eliminar usuario', 'danger');
        console.error(error);
    }
}

// ========== FILTRAR USUARIOS ==========
function filtrarUsuarios() {
    const searchTerm = document.getElementById('searchUsuario').value.toLowerCase();
    
    const usuariosFiltrados = todosLosUsuarios.filter(u => 
        u.nombre.toLowerCase().includes(searchTerm) ||
        u.usuario.toLowerCase().includes(searchTerm) ||
        u.rol.toLowerCase().includes(searchTerm)
    );
    
    renderizarTabla(usuariosFiltrados);
}

// ========== TOGGLE PASSWORD ==========
function togglePassword() {
    const input = document.getElementById('clave');
    const icon = document.getElementById('eyeIcon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// ========== RESET FORMULARIO ==========
function resetFormulario() {
    document.getElementById('modalTitle').textContent = 'Nuevo Usuario';
    document.getElementById('formUsuario').reset();
    document.getElementById('userId').value = '';
    document.getElementById('clave').required = true;
    document.getElementById('labelClave').textContent = '*';
    document.getElementById('helpClave').textContent = 'Requerida al crear usuario';
    document.getElementById('clave').type = 'password';
    document.getElementById('eyeIcon').classList.remove('bi-eye-slash');
    document.getElementById('eyeIcon').classList.add('bi-eye');
}

// ========== MOSTRAR ALERTA ==========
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