<?php
/** Vista administrador: listado de prestadores. */
$controlador = new controladorprestador();
$resultado = $controlador->index();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-providers"></span>
                </span>
                <h2>Prestadores</h2>
            </div>
            <p>Administra los perfiles profesionales registrados en la plataforma.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_prestadores.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>

            <a class="btn-admin" href="?cargar=crearprestador">
                <span class="ui-icon ui-icon-plus"></span>
                <span>Nuevo registro</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroPrestadores">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroPrestadores"
                class="admin-input"
                type="search"
                placeholder="Filtrar por prestador, especialidad, contacto o estado..."
                autocomplete="off"
                data-live-filter="tablaPrestadores"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaPrestadores"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaPrestadores">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Prestador</th>
                    <th>Especialidad</th>
                    <th>Contacto</th>
                    <th>Verificación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_prestador']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['nombre_comercial']); ?></strong>
                            <small class="table-secondary"><?php echo htmlspecialchars($row['nombre']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['especialidad']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['telefono']); ?>
                            <small class="table-secondary"><?php echo htmlspecialchars($row['correo']); ?></small>
                        </td>
                        <td>
                            <?php
                                $claseVerificacion = 'pendiente';
                                if ($row['estado_verificacion'] === 'verificado') {
                                    $claseVerificacion = 'activo';
                                } elseif ($row['estado_verificacion'] === 'rechazado') {
                                    $claseVerificacion = 'inactivo';
                                }
                            ?>
                            <span class="status-pill <?php echo $claseVerificacion; ?>">
                                <span></span>
                                <?php echo ucfirst($row['estado_verificacion']); ?>
                            </span>
                        </td>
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
                                    href="?cargar=editarprestador&id_prestador=<?php echo $row['id_prestador']; ?>"
                                >
                                    <span class="ui-icon ui-icon-edit"></span>
                                    <span>Editar</span>
                                </a>

                                <a
                                    class="btn-action btn-delete"
                                    href="?cargar=eliminarprestador&id_prestador=<?php echo $row['id_prestador']; ?>"
                                    data-confirm-delete
                                    data-confirm-title="Eliminar prestador"
                                    data-confirm-message="¿Estás seguro de eliminar este prestador?"
                                >
                                    <span class="ui-icon ui-icon-trash"></span>
                                    <span>Eliminar</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="7">No se encontraron prestadores que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
