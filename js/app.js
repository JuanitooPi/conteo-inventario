let currentFilters = {
    search: '',
    categoria_id: '',
    marca_id: '',
    conteo: ''
};

let categorias = [];
let marcas = [];
let editModal;

document.addEventListener('DOMContentLoaded', function() {
    editModal = new bootstrap.Modal(document.getElementById('editModal'));
    cargarFiltros();
    cargarProductos();
    inicializarEventos();
});

function inicializarEventos() {
    // Búsqueda con debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentFilters.search = e.target.value;
            cargarProductos();
        }, 300);
    });

    // Filtros
    document.getElementById('categoriaFilter').addEventListener('change', function(e) {
        currentFilters.categoria_id = e.target.value;
        cargarProductos();
    });

    document.getElementById('marcaFilter').addEventListener('change', function(e) {
        currentFilters.marca_id = e.target.value;
        cargarProductos();
    });

    document.getElementById('conteoFilter').addEventListener('change', function(e) {
        currentFilters.conteo = e.target.value;
        cargarProductos();
    });

    document.getElementById('resetFilters').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        document.getElementById('categoriaFilter').value = '';
        document.getElementById('marcaFilter').value = '';
        document.getElementById('conteoFilter').value = '';
        currentFilters = { search: '', categoria_id: '', marca_id: '', conteo: '' };
        cargarProductos();
    });

    document.getElementById('saveEdit').addEventListener('click', guardarEdicion);
}

async function cargarFiltros() {
    try {
        // Cargar categorías
        const catResponse = await fetch('api/filtros/categorias.php');
        const catData = await catResponse.json();
        if (catData.success) {
            categorias = catData.data;
            llenarSelect('categoriaFilter', catData.data);
            llenarSelect('editCategoria', catData.data);
        }

        // Cargar marcas
        const marResponse = await fetch('api/filtros/marcas.php');
        const marData = await marResponse.json();
        if (marData.success) {
            marcas = marData.data;
            llenarSelect('marcaFilter', marData.data);
            llenarSelect('editMarca', marData.data);
        }
    } catch (error) {
        console.error('Error cargando filtros:', error);
    }
}

function llenarSelect(elementId, datos) {
    const select = document.getElementById(elementId);
    if (!select) return;
    
    // Mantener la primera opción si es un filtro
    if (elementId.includes('Filter')) {
        select.innerHTML = '<option value="">Todas</option>';
    } else {
        select.innerHTML = '';
    }
    
    datos.forEach(item => {
        const option = document.createElement('option');
        option.value = item.id;
        option.textContent = item.nombre;
        select.appendChild(option);
    });
}

async function cargarProductos() {
    try {
        const params = new URLSearchParams(currentFilters);
        const response = await fetch(`api/productos/listar.php?${params}`);
        const data = await response.json();
        
        if (data.success) {
            mostrarProductos(data.data);
            document.getElementById('resultCount').textContent = `${data.total} productos`;
        }
    } catch (error) {
        console.error('Error cargando productos:', error);
    }
}

function mostrarProductos(productos) {
    const tbody = document.getElementById('productosTableBody');
    tbody.innerHTML = '';

    productos.forEach(producto => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input conteo-check" 
                           data-id="${producto.id}" ${producto.contado ? 'checked' : ''}>
                </div>
            </td>
            <td>${producto.codigo}</td>
            <td>${producto.nombre}</td>
            <td>${producto.categoria_nombre || 'Sin categoría'}</td>
            <td>${producto.marca_nombre || 'Sin marca'}</td>
            <td>$${parseFloat(producto.precio_costo).toFixed(2)}</td>
            <td>$${parseFloat(producto.precio_venta).toFixed(2)}</td>
            <td>${producto.stock}</td>
            <td>
                <button class="btn btn-sm btn-warning edit-btn" data-id="${producto.id}">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger delete-btn" data-id="${producto.id}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
    });

    // Event listeners para los checkboxes de conteo
    document.querySelectorAll('.conteo-check').forEach(checkbox => {
        checkbox.addEventListener('change', marcarConteo);
    });

    // Event listeners para botones de editar y eliminar
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => abrirModalEdicion(btn.dataset.id));
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => eliminarProducto(btn.dataset.id));
    });
}

async function marcarConteo(event) {
    const checkbox = event.target;
    const id = checkbox.dataset.id;
    const contado = checkbox.checked ? 1 : 0;

    try {
        const response = await fetch('api/productos/marcar-conteo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id, contado })
        });

        const data = await response.json();
        if (!data.success) {
            checkbox.checked = !checkbox.checked;
            alert('Error al marcar el conteo');
        }
    } catch (error) {
        console.error('Error:', error);
        checkbox.checked = !checkbox.checked;
        alert('Error al marcar el conteo');
    }
}

async function abrirModalEdicion(id) {
    try {
        const response = await fetch(`api/productos/obtener.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const producto = data.data;
            document.getElementById('editId').value = producto.id;
            document.getElementById('editCodigo').value = producto.codigo;
            document.getElementById('editNombre').value = producto.nombre;
            document.getElementById('editCategoria').value = producto.categoria_id || '';
            document.getElementById('editMarca').value = producto.marca_id || '';
            document.getElementById('editPrecioCosto').value = producto.precio_costo;
            document.getElementById('editPrecioVenta').value = producto.precio_venta;
            document.getElementById('editStock').value = producto.stock;
            
            editModal.show();
        }
    } catch (error) {
        console.error('Error cargando producto:', error);
    }
}

async function guardarEdicion() {
    const producto = {
        id: document.getElementById('editId').value,
        codigo: document.getElementById('editCodigo').value,
        nombre: document.getElementById('editNombre').value,
        categoria_id: document.getElementById('editCategoria').value,
        marca_id: document.getElementById('editMarca').value,
        precio_costo: document.getElementById('editPrecioCosto').value,
        precio_venta: document.getElementById('editPrecioVenta').value,
        stock: document.getElementById('editStock').value
    };

    try {
        const response = await fetch('api/productos/actualizar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(producto)
        });

        const data = await response.json();
        
        if (data.success) {
            editModal.hide();
            cargarProductos(); // Recargar manteniendo filtros
            alert('Producto actualizado correctamente');
        } else {
            alert('Error al actualizar el producto');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al actualizar el producto');
    }
}

async function eliminarProducto(id) {
    if (!confirm('¿Estás seguro de eliminar este producto?')) {
        return;
    }

    try {
        const response = await fetch('api/productos/eliminar.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id })
        });

        const data = await response.json();
        
        if (data.success) {
            cargarProductos(); // Recargar manteniendo filtros
            alert('Producto eliminado correctamente');
        } else {
            alert('Error al eliminar el producto');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar el producto');
    }
}