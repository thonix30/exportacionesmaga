// Variables globales
let registrosActuales = [];
let filtros = {
    pais: '',
    categoria: '',
    emisor: '',
    busqueda: '',
    fechaDesde: '',
    fechaHasta: ''
};

// Manejar selección de archivo
document.getElementById('excelFile').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || '';
    document.getElementById('fileName').textContent = fileName ? `Archivo seleccionado: ${fileName}` : '';
});

// Manejar subida de archivo
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('excelFile');
    if (!fileInput.files[0]) {
        alert('Por favor selecciona un archivo');
        return;
    }
    
    const formData = new FormData();
    formData.append('excel_file', fileInput.files[0]);
    
    document.getElementById('loading').style.display = 'block';
    document.getElementById('uploadBtn').disabled = true;
    
    try {
        const response = await fetch('procesar_excel.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        document.getElementById('loading').style.display = 'none';
        document.getElementById('uploadBtn').disabled = false;
        
        if (result.success) {
            document.getElementById('successMessage').textContent = 
                `Se insertaron ${result.insertados} registros correctamente. ${result.errores > 0 ? `Hubo ${result.errores} errores.` : ''}`;
            document.getElementById('successModal').classList.add('active');
            fileInput.value = '';
            document.getElementById('fileName').textContent = '';
            cargarDatos();
            cargarFiltros();
        } else {
            alert('Error: ' + result.message + (result.error ? '\n\nDetalle: ' + result.error : ''));
        }
    } catch (error) {
        document.getElementById('loading').style.display = 'none';
        document.getElementById('uploadBtn').disabled = false;
        alert('Error al procesar el archivo: ' + error.message);
    }
});

// Cerrar modal
function closeModal() {
    document.getElementById('successModal').classList.remove('active');
    location.reload();
}

// Función de búsqueda
function buscar() {
    filtros.busqueda = document.getElementById('searchInput').value;
    cargarDatos(1);
}

// Cargar datos en la tabla
async function cargarDatos(page = 1, search = '') {
    try {
        const searchTerm = search || filtros.busqueda || '';
        const url = `api.php?page=${page}&search=${encodeURIComponent(searchTerm)}&pais=${filtros.pais}&categoria=${filtros.categoria}&emisor=${filtros.emisor}&fechaDesde=${filtros.fechaDesde}&fechaHasta=${filtros.fechaHasta}`;
        const response = await fetch(url);
        const data = await response.json();
        
        registrosActuales = data.records;
        
        let html = '<table><thead><tr>';
        html += '<th>Empresa</th>';
        html += '<th>Certificado</th>';
        html += '<th>Fecha</th>';
        html += '<th>Categoría</th>';
        html += '<th>País</th>';
        html += '<th>Producto</th>';
        html += '<th>Destinatario</th>';
        html += '<th>Aduana</th>';
        html += '<th>Emisor</th>';
        html += '<th>Peso (kg)</th>';
        html += '<th>Valor FOB</th>';
        html += '<th>Acciones</th>';
        html += '</tr></thead><tbody>';
        
        data.records.forEach((record, index) => {
            html += '<tr>';
            html += `<td><strong>${record.nombre_empresa}</strong></td>`;
            html += `<td>${record.certificado}</td>`;
            html += `<td>${record.fecha_emision}</td>`;
            html += `<td><span class="badge badge-success">${record.categoria_producto}</span></td>`;
            html += `<td>${record.pais_destino}</td>`;
            html += `<td>${record.producto}</td>`;
            html += `<td>${record.destinatario}</td>`;
            html += `<td>${record.aduana}</td>`;
            html += `<td>${record.emisor}</td>`;
            html += `<td>${parseFloat(record.peso_neto).toLocaleString('es-GT', {minimumFractionDigits: 2})}</td>`;
            html += `<td>$${parseFloat(record.valor_fob).toLocaleString('es-GT', {minimumFractionDigits: 2})}</td>`;
            html += `<td><button class="btn-detalle" onclick="verDetalle(${index})">Ver Detalle</button></td>`;
            html += '</tr>';
        });
        
        html += '</tbody></table>';
        
        // Paginación
        if (data.total_pages > 1) {
            html += '<div class="pagination">';
            for (let i = 1; i <= data.total_pages; i++) {
                html += `<button class="page-btn ${i === data.current_page ? 'active' : ''}" 
                        onclick="cargarDatos(${i}, '${searchTerm}')">${i}</button>`;
            }
            html += '</div>';
        }
        
        document.getElementById('tableContainer').innerHTML = html;
    } catch (error) {
        console.error('Error al cargar datos:', error);
        alert('Error al cargar los datos. Verifica que la base de datos esté configurada correctamente.');
    }
}

// Ver detalle completo
function verDetalle(index) {
    const record = registrosActuales[index];
    
    let html = '<div class="detalle-grid">';
    
    const campos = [
        { label: 'Empresa', value: record.nombre_empresa },
        { label: 'Certificado', value: record.certificado },
        { label: 'Fecha de Emisión', value: record.fecha_emision },
        { label: 'Categoría de Producto', value: record.categoria_producto },
        { label: 'País de Destino', value: record.pais_destino },
        { label: 'Producto', value: record.producto },
        { label: 'Peso Neto (kg)', value: parseFloat(record.peso_neto).toLocaleString('es-GT', {minimumFractionDigits: 2}) },
        { label: 'Valor FOB', value: '$' + parseFloat(record.valor_fob).toLocaleString('es-GT', {minimumFractionDigits: 2}) },
        { label: 'Destinatario', value: record.destinatario },
        { label: 'Aduana', value: record.aduana },
        { label: 'Emisor', value: record.emisor },
        { label: 'Observaciones', value: record.observaciones || 'Sin observaciones' }
    ];
    
    campos.forEach(campo => {
        html += `<div class="detalle-label">${campo.label}:</div>`;
        html += `<div class="detalle-value">${campo.value}</div>`;
    });
    
    html += '</div>';
    
    document.getElementById('detalleContent').innerHTML = html;
    document.getElementById('modalDetalle').classList.add('active');
}

// Cerrar modal de detalle
function cerrarDetalle() {
    document.getElementById('modalDetalle').classList.remove('active');
}

// Cargar opciones de filtros
async function cargarFiltros() {
    try {
        const response = await fetch('api.php?get_filters=1');
        const data = await response.json();
        
        if (data.success) {
            // Llenar select de países
            const selectPais = document.getElementById('filtroPais');
            selectPais.innerHTML = '<option value="">Todos</option>';
            data.paises.forEach(pais => {
                selectPais.innerHTML += `<option value="${pais}">${pais}</option>`;
            });
            
            // Llenar select de categorías
            const selectCategoria = document.getElementById('filtroCategoria');
            selectCategoria.innerHTML = '<option value="">Todas</option>';
            data.categorias.forEach(cat => {
                selectCategoria.innerHTML += `<option value="${cat}">${cat}</option>`;
            });
            
            // Llenar select de emisores
            const selectEmisor = document.getElementById('filtroEmisor');
            selectEmisor.innerHTML = '<option value="">Todos</option>';
            data.emisores.forEach(em => {
                selectEmisor.innerHTML += `<option value="${em}">${em}</option>`;
            });
        }
    } catch (error) {
        console.error('Error al cargar filtros:', error);
    }
}

// Aplicar filtros
function aplicarFiltros() {
    filtros.pais = document.getElementById('filtroPais').value;
    filtros.categoria = document.getElementById('filtroCategoria').value;
    filtros.emisor = document.getElementById('filtroEmisor').value;
    filtros.fechaDesde = document.getElementById('fechaDesde').value;
    filtros.fechaHasta = document.getElementById('fechaHasta').value;
    cargarDatos(1);
}

// Limpiar filtros
function limpiarFiltros() {
    document.getElementById('filtroPais').value = '';
    document.getElementById('filtroCategoria').value = '';
    document.getElementById('filtroEmisor').value = '';
    document.getElementById('searchInput').value = '';
    document.getElementById('fechaDesde').value = '';
    document.getElementById('fechaHasta').value = '';
    filtros = { pais: '', categoria: '', emisor: '', busqueda: '', fechaDesde: '', fechaHasta: '' };
    cargarDatos(1);
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalDetalle').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarDetalle();
    }
});

// Cargar datos y filtros al iniciar
cargarDatos();
cargarFiltros();

// Buscar al presionar Enter
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        buscar();
    }
});