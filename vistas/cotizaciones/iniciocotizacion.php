<?php
/** Vista administrador: listado de cotizaciones. */
$controlador = new controladorcotizacion();
$resultado = $controlador->index();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-quote"></span>
                </span>
                <h2>Cotizaciones</h2>
            </div>
            <p>Consulta las cotizaciones enviadas por los prestadores.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_cotizaciones.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroCotizaciones">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroCotizaciones"
                class="admin-input"
                type="search"
                placeholder="Filtrar por solicitud, cliente, prestador, servicio, monto o estado..."
                autocomplete="off"
                data-live-filter="tablaCotizaciones"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaCotizaciones"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaCotizaciones">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Solicitud</th>
                    <th>Cliente</th>
                    <th>Prestador</th>
                    <th>Servicio</th>
                    <th>Monto</th>
                    <th>Tiempo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_cotizacion']; ?></td>
                        <td>#<?php echo $row['id_solicitud']; ?></td>
                        <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td>$<?php echo number_format((float)$row['monto'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['tiempo_estimado']); ?></td>
                        <td>
                            <span class="workflow-pill"><?php echo ucfirst($row['estado']); ?></span>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="8">No se encontraron cotizaciones que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
