<?php
/** Vista administrador: listado de usuarios. */
$controlador = new controladorusuario();
$resultado = $controlador->index();

function nombreRol($bandera){
    if ((int)$bandera === 1) {
        return 'Administrador';
    }

    if ((int)$bandera === 2) {
        return 'Prestador';
    }

    return 'Cliente';
}
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-users"></span>
                </span>
                <h2>Usuarios</h2>
            </div>
            <p>Administra las cuentas y el tipo de perfil de acceso.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_usuarios.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>

            <a class="btn-admin" href="?cargar=crearusuario">
                <span class="ui-icon ui-icon-plus"></span>
                <span>Nuevo registro</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroUsuarios">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroUsuarios"
                class="admin-input"
                type="search"
                placeholder="Filtrar por nombre, correo, teléfono, usuario, perfil o estado..."
                autocomplete="off"
                data-live-filter="tablaUsuarios"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaUsuarios"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaUsuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Contacto</th>
                    <th>Usuario</th>
                    <th>Perfil</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_usuario']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['nombre']); ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($row['telefono']); ?>
                            <small class="table-secondary"><?php echo htmlspecialchars($row['correo']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                        <td><span class="role-pill"><?php echo nombreRol($row['bandera']); ?></span></td>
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
                                    href="?cargar=editarusuario&id_usuario=<?php echo $row['id_usuario']; ?>"
                                >
                                    <span class="ui-icon ui-icon-edit"></span>
                                    <span>Editar</span>
                                </a>

                                <a
                                    class="btn-action btn-delete"
                                    href="?cargar=eliminarusuario&id_usuario=<?php echo $row['id_usuario']; ?>"
                                    data-confirm-delete
                                    data-confirm-title="Eliminar usuario"
                                    data-confirm-message="¿Estás seguro de eliminar este usuario?"
                                >
                                    <span class="ui-icon ui-icon-trash"></span>
                                    <span>Eliminar</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="7">No se encontraron usuarios que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
