<?php
/** Vista administrador: listado y seguimiento de solicitudes. */
$controlador = new controladorsolicitud();

if (isset($_POST['cambiar_estado'])) {
    $controlador->estado(
        $_POST['id_solicitud'],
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
                    <span class="ui-icon ui-icon-request"></span>
                </span>
                <h2>Solicitudes</h2>
            </div>
            <p>Consulta y da seguimiento a las solicitudes realizadas por los clientes.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_solicitudes.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroSolicitudes">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroSolicitudes"
                class="admin-input"
                type="search"
                placeholder="Filtrar por cliente, servicio, prestador, presupuesto o estado..."
                autocomplete="off"
                data-live-filter="tablaSolicitudes"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaSolicitudes"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaSolicitudes">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Prestador</th>
                    <th>Presupuesto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Actualizar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_solicitud']; ?></td>
                        <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>
                            <?php
                                echo $row['presupuesto'] !== null
                                    ? '$' . number_format((float)$row['presupuesto'], 2)
                                    : 'Por definir';
                            ?>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></td>
                        <td>
                            <span class="workflow-pill">
                                <?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?>
                            </span>
                        </td>
                        <td>
                            <form method="post" class="inline-admin-form">
                                <input type="hidden" name="id_solicitud" value="<?php echo $row['id_solicitud']; ?>">

                                <select class="admin-select compact" name="estado">
                                    <?php
                                        $estados = [
                                            'pendiente',
                                            'en_revision',
                                            'cotizada',
                                            'aceptada',
                                            'cancelada',
                                            'completada'
                                        ];
                                    ?>

                                    <?php foreach ($estados as $estado): ?>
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
                    <td colspan="8">No se encontraron solicitudes que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
