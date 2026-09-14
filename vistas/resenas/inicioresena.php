<?php
/** Vista administrador: moderación de reseñas. */
$controlador = new controladorresena();

if (isset($_POST['estado_resena'])) {
    $controlador->estado(
        $_POST['id_resena'],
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
                    <span class="ui-icon ui-icon-reviews"></span>
                </span>
                <h2>Reseñas</h2>
            </div>
            <p>Modera las opiniones y calificaciones publicadas por los clientes.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_resenas.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroResenas">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroResenas"
                class="admin-input"
                type="search"
                placeholder="Filtrar por cliente, servicio, prestador, comentario o estado..."
                autocomplete="off"
                data-live-filter="tablaResenas"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaResenas"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaResenas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Prestador</th>
                    <th>Calificación</th>
                    <th>Comentario</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_resena']; ?></td>
                        <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>
                            <span class="rating-stars">★ <?php echo (int)$row['calificacion']; ?>/5</span>
                        </td>
                        <td><?php echo htmlspecialchars($row['comentario']); ?></td>
                        <td><?php echo ucfirst($row['estado']); ?></td>
                        <td>
                            <form method="post" class="inline-admin-form">
                                <input type="hidden" name="id_resena" value="<?php echo $row['id_resena']; ?>">

                                <select class="admin-select compact" name="estado">
                                    <option value="visible" <?php echo $row['estado'] === 'visible' ? 'selected' : ''; ?>>Visible</option>
                                    <option value="oculta" <?php echo $row['estado'] === 'oculta' ? 'selected' : ''; ?>>Oculta</option>
                                </select>

                                <button class="btn-action btn-edit" name="estado_resena">
                                    <span class="ui-icon ui-icon-save"></span>
                                    <span>Guardar</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="8">No se encontraron reseñas que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
