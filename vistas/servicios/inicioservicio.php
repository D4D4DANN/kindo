<?php
/** Vista administrador: listado de servicios. */
$controlador = new controladorservicio();
$resultado = $controlador->index();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-services"></span>
                </span>
                <h2>Servicios</h2>
            </div>
            <p>Administra los servicios que ofrecen los prestadores.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_servicios.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>

            <a class="btn-admin" href="?cargar=crearservicio">
                <span class="ui-icon ui-icon-plus"></span>
                <span>Nuevo registro</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroServicios">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroServicios"
                class="admin-input"
                type="search"
                placeholder="Filtrar por servicio, categoría, prestador, modalidad o estado..."
                autocomplete="off"
                data-live-filter="tablaServicios"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaServicios"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaServicios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Categoría</th>
                    <th>Prestador</th>
                    <th>Precio base</th>
                    <th>Modalidad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_servicio']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['nombre_servicio']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nombre_categoria']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>$<?php echo number_format((float)$row['precio_base'], 2); ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $row['modalidad'])); ?></td>
                        <td>
                            <span class="status-pill <?php echo $row['estado']; ?>">
                                <span></span>
                                <?php echo ucfirst($row['estado']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-group">
                                <a
                                    class="btn-action btn-edit"
                                    href="?cargar=editarservicio&id_servicio=<?php echo $row['id_servicio']; ?>"
                                >
                                    <span class="ui-icon ui-icon-edit"></span>
                                    <span>Editar</span>
                                </a>

                                <a
                                    class="btn-action btn-delete"
                                    href="?cargar=eliminarservicio&id_servicio=<?php echo $row['id_servicio']; ?>"
                                    data-confirm-delete
                                    data-confirm-title="Eliminar servicio"
                                    data-confirm-message="¿Estás seguro de eliminar este servicio?"
                                >
                                    <span class="ui-icon ui-icon-trash"></span>
                                    <span>Eliminar</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="8">No se encontraron servicios que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
