<?php
/** Vista administrador: listado de categorías. */
$controlador = new controladorcategoria();
$resultado = $controlador->index();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-category"></span>
                </span>
                <h2>Categorías de servicio</h2>
            </div>
            <p>Administra las categorías que organizan los servicios publicados.</p>
        </div>

        <div class="admin-heading-actions">
            <a class="btn-admin btn-admin-secondary" href="reportes/reporte_categorias.php" target="_blank">
                <span class="ui-icon ui-icon-file"></span>
                <span>Reporte PDF</span>
            </a>

            <a class="btn-admin" href="?cargar=crearcategoria">
                <span class="ui-icon ui-icon-plus"></span>
                <span>Nuevo registro</span>
            </a>
        </div>
    </div>

    <div class="toolbar-row">
        <label class="admin-live-filter" for="filtroCategorias">
            <span class="ui-icon ui-icon-search"></span>
            <input
                id="filtroCategorias"
                class="admin-input"
                type="search"
                placeholder="Filtrar por categoría, descripción, icono o estado..."
                autocomplete="off"
                data-live-filter="tablaCategorias"
            >
            <span class="admin-filter-count" data-live-filter-count="tablaCategorias"></span>
        </label>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="tablaCategorias">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Icono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_categoria']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['nombre_categoria']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                        <td>
                            <span class="category-admin-icon">
                                <span class="ui-icon ui-icon-<?php echo htmlspecialchars($row['icono']); ?>"></span>
                                <?php echo htmlspecialchars($row['icono']); ?>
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
                                    href="?cargar=editarcategoria&id_categoria=<?php echo $row['id_categoria']; ?>"
                                >
                                    <span class="ui-icon ui-icon-edit"></span>
                                    <span>Editar</span>
                                </a>

                                <a
                                    class="btn-action btn-delete"
                                    href="?cargar=eliminarcategoria&id_categoria=<?php echo $row['id_categoria']; ?>"
                                    data-confirm-delete
                                    data-confirm-title="Eliminar categoría"
                                    data-confirm-message="¿Estás seguro de eliminar esta categoría?"
                                >
                                    <span class="ui-icon ui-icon-trash"></span>
                                    <span>Eliminar</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <tr class="admin-filter-empty" data-filter-empty style="display:none;">
                    <td colspan="6">No se encontraron categorías que coincidan con el filtro.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
