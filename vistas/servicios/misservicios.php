<?php
$controladorPrestador = new controladorprestador();
$prestador = $controladorPrestador->consultarPorUsuario((int)$_SESSION['id_usuario']);
if (!$prestador) { echo '<div class="admin-alert">Tu perfil de prestador no está disponible.</div>'; return; }

$controlador = new controladorservicio();
$controladorCategoria = new controladorcategoria();

if (isset($_POST['cambiar_estado'])) {
    $idServicio = (int)$_POST['id_servicio'];
    $servicio = $controlador->consultar($idServicio);
    $nuevoEstado = $_POST['estado'] === 'activo' ? 'activo' : 'inactivo';
    if ($servicio && (int)$servicio['id_prestador'] === (int)$prestador['id_prestador']) {
        $controlador->estado($idServicio, $nuevoEstado);
        echo '<div class="admin-crud-alert">Servicio ' . ($nuevoEstado === 'activo' ? 'activado' : 'pausado') . '.</div>';
    }
}
if (isset($_GET['eliminar_servicio'])) {
    try {
        $idServicio = (int)$_GET['eliminar_servicio'];
        $servicio = $controlador->consultar($idServicio);
        if ($servicio && (int)$servicio['id_prestador'] === (int)$prestador['id_prestador']) $controlador->eliminar($idServicio);
    } catch (Throwable $e) { echo '<div class="admin-alert">Este servicio tiene actividad asociada. Puedes pausarlo.</div>'; }
}
if (isset($_POST['registrar']) && $controlador->crear($prestador['id_prestador'], $_POST['id_categoria'], $_POST['nombre_servicio'], $_POST['descripcion'], $_POST['precio_base'], $_POST['modalidad'], $_POST['tiempo_estimado'], 'activo')) {
    echo '<div class="admin-crud-alert">Servicio publicado en tu catálogo.</div>';
}
$categorias = $controladorCategoria->activas();
$resultado = $controlador->porPrestador($prestador['id_prestador']);
$controladorSolicitudes = new controladorsolicitud();
$solicitudesNuevas = 0;
$resultadoSolicitudes = $controladorSolicitudes->porPrestador($prestador['id_prestador']);
while ($resultadoSolicitudes && $solicitud = mysqli_fetch_assoc($resultadoSolicitudes)) {
    if (in_array($solicitud['estado'], ['pendiente', 'en_revision'], true)) $solicitudesNuevas++;
}
?>
<section class="view-panel catalog-view">
    <div class="view-heading admin-heading-row">
        <div><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-services"></span></span><h2>Mi catálogo</h2></div><p>Administra los servicios que los clientes encontrarán en el sitio público.</p></div>
        <button class="btn-admin" type="button" data-toggle-panel="new-service-panel"><span class="ui-icon ui-icon-plus"></span><span>Agregar servicio</span></button>
    </div>
    <div class="quick-form-card collapsible-panel" id="new-service-panel" hidden>
        <div class="dashboard-section-heading"><div><h3>Nuevo servicio</h3><p>Agrega la información principal de tu oferta.</p></div><button class="icon-button" type="button" data-toggle-panel="new-service-panel" aria-label="Cerrar">×</button></div>
        <form method="post" class="form-grid">
            <div class="form-field"><label for="nombre_servicio">Nombre</label><input class="admin-input" type="text" name="nombre_servicio" id="nombre_servicio" required></div>
            <div class="form-field"><label for="id_categoria">Categoría</label><select class="admin-select" name="id_categoria" id="id_categoria"><?php while ($categoria = mysqli_fetch_assoc($categorias)): ?><option value="<?php echo $categoria['id_categoria']; ?>"><?php echo htmlspecialchars($categoria['nombre_categoria']); ?></option><?php endwhile; ?></select></div>
            <div class="form-field"><label for="precio_base">Precio base</label><input class="admin-input" type="number" name="precio_base" id="precio_base" step="0.01" min="0" required></div>
            <div class="form-field"><label for="modalidad">Modalidad</label><select class="admin-select" name="modalidad" id="modalidad"><option value="por_servicio">Por servicio</option><option value="por_hora">Por hora</option><option value="por_proyecto">Por proyecto</option><option value="cotizacion">Cotización</option></select></div>
            <div class="form-field"><label for="tiempo_estimado">Tiempo estimado</label><input class="admin-input" type="text" name="tiempo_estimado" id="tiempo_estimado" placeholder="Ej. 2 horas"></div>
            <div class="form-field form-field-full"><label for="descripcion">Descripción</label><textarea class="admin-textarea" name="descripcion" id="descripcion" required></textarea></div>
            <div class="form-actions-full"><button class="btn-admin" type="submit" name="registrar"><span class="ui-icon ui-icon-plus"></span><span>Publicar servicio</span></button></div>
        </form>
    </div>
    <?php if ($solicitudesNuevas > 0): ?>
        <a class="provider-notice" href="?cargar=solicitudesprestador"><span class="summary-icon"><span class="ui-icon ui-icon-request"></span></span><span><strong><?php echo $solicitudesNuevas; ?> solicitud<?php echo $solicitudesNuevas === 1 ? '' : 'es'; ?> nueva<?php echo $solicitudesNuevas === 1 ? '' : 's'; ?></strong><small>Lista para revisar y cotizar</small></span><span>Ir a solicitudes →</span></a>
    <?php endif; ?>
    <div class="catalog-grid">
        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
            <article class="catalog-card <?php echo $row['estado'] === 'inactivo' ? 'is-paused' : ''; ?>">
                <div class="catalog-card-top"><span class="catalog-icon"><span class="ui-icon ui-icon-services"></span></span><span class="status-pill <?php echo htmlspecialchars($row['estado']); ?>"><span></span><?php echo $row['estado'] === 'activo' ? 'Publicado' : 'Pausado'; ?></span></div>
                <div><span class="catalog-category"><?php echo htmlspecialchars($row['nombre_categoria']); ?></span><h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($row['descripcion']); ?></p></div>
                <div class="catalog-details"><strong>$<?php echo number_format((float)$row['precio_base'], 2); ?></strong><span><?php echo htmlspecialchars(str_replace('_', ' ', $row['modalidad'])); ?></span><?php if ($row['tiempo_estimado']): ?><span><?php echo htmlspecialchars($row['tiempo_estimado']); ?></span><?php endif; ?></div>
                <div class="catalog-actions">
                    <form method="post"><input type="hidden" name="id_servicio" value="<?php echo $row['id_servicio']; ?>"><input type="hidden" name="estado" value="<?php echo $row['estado'] === 'activo' ? 'inactivo' : 'activo'; ?>"><button class="btn-action btn-edit" type="submit" name="cambiar_estado"><?php echo $row['estado'] === 'activo' ? 'Pausar' : 'Activar'; ?></button></form>
                    <a class="btn-action btn-delete" href="?cargar=misservicios&eliminar_servicio=<?php echo $row['id_servicio']; ?>" data-confirm-delete data-confirm-title="Eliminar servicio" data-confirm-message="¿Seguro que deseas eliminar este servicio? Si ya tiene actividad, es mejor pausarlo."><span class="ui-icon ui-icon-trash"></span><span>Eliminar</span></a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
