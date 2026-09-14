<?php
/** Vista administrador: comentarios realizados sobre los servicios. */
$controlador = new controladorcomentario();

if (isset($_POST['estado_comentario'])) {
    $controlador->estado(
        $_POST['id_comentario'],
        $_POST['estado']
    );
}

$resultado = $controlador->index();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-comment"></span>
                </span>
                <h2>Comentarios</h2>
            </div>
            <p>Consulta y modera las preguntas y comentarios realizados sobre los servicios.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_comentarios.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroComentarios">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroComentarios"
                class="admin-input"
                type="search"
                placeholder="Filtrar por cliente, servicio, prestador, comentario o estado..."
                autocomplete="off"
                data-live-filter="tablaComentarios"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaComentarios"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaComentarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Prestador</th>
                    <th>Comentario</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_comentario']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['cliente']); ?></strong>
                            <small class="table-secondary"><?php echo htmlspecialchars($row['correo']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td class="comment-cell"><?php echo htmlspecialchars($row['comentario']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_registro'])); ?></td>
                        <td>
                            <span class="status-pill <?php echo $row['estado'] === 'visible' ? 'activo' : 'inactivo'; ?>">
                                <span></span>
                                <?php echo ucfirst($row['estado']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="comment-actions">
                                <form method="post" class="inline-admin-form">
                                    <input type="hidden" name="id_comentario" value="<?php echo $row['id_comentario']; ?>">
                                    <select class="admin-select compact" name="estado">
                                        <option value="visible" <?php echo $row['estado'] === 'visible' ? 'selected' : ''; ?>>Visible</option>
                                        <option value="oculto" <?php echo $row['estado'] === 'oculto' ? 'selected' : ''; ?>>Oculto</option>
                                    </select>
                                    <button class="btn-action btn-edit" name="estado_comentario">
                                        <span class="ui-icon ui-icon-save"></span>
                                        <span>Guardar</span>
                                    </button>
                                </form>

                                <a
                                    class="btn-action btn-delete"
                                    href="?cargar=eliminarcomentario&id_comentario=<?php echo $row['id_comentario']; ?>"
                                    data-confirm-delete
                                    data-confirm-title="Eliminar comentario"
                                    data-confirm-message="¿Estás seguro de eliminar este comentario?"
                                >
                                    <span class="ui-icon ui-icon-trash"></span>
                                    <span>Eliminar</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="8">No se encontraron comentarios que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
