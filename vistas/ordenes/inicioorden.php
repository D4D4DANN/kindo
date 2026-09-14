<?php
/** Vista administrador: listado de órdenes de servicio. */
$controlador = new controladororden();

if (isset($_POST['cambiar_estado'])) {
    $controlador->estado(
        $_POST['id_orden'],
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
                    <span class="ui-icon ui-icon-orders"></span>
                </span>
                <h2>Órdenes de servicio</h2>
            </div>
            <p>Consulta los trabajos generados a partir de cotizaciones aceptadas.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_ordenes.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroOrdenes">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroOrdenes"
                class="admin-input"
                type="search"
                placeholder="Filtrar por servicio, cliente, prestador, total o estado..."
                autocomplete="off"
                data-live-filter="tablaOrdenes"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaOrdenes"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaOrdenes">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Cliente</th>
                    <th>Prestador</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Actualizar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_orden']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>$<?php echo number_format((float)$row['total'], 2); ?></td>
                        <td>
                            <span class="workflow-pill">
                                <?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?>
                            </span>
                        </td>
                        <td>
                            <form class="inline-admin-form" method="post">
                                <input type="hidden" name="id_orden" value="<?php echo $row['id_orden']; ?>">

                                <select class="admin-select compact" name="estado">
                                    <?php foreach (['pendiente', 'en_proceso', 'completada', 'cancelada'] as $estado): ?>
                                        <option
                                            value="<?php echo $estado; ?>"
                                            <?php echo $row['estado'] === $estado ? 'selected' : ''; ?>
                                        >
                                            <?php echo ucfirst(str_replace('_', ' ', $estado)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button class="btn-action btn-edit" name="cambiar_estado">
                                    <span class="ui-icon ui-icon-save"></span>
                                    <span>Guardar</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="7">No se encontraron órdenes que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
