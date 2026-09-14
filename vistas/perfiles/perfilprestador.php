<?php
/** Perfil profesional y reputación del prestador en un mismo destino. */
$controlador = new controladorprestador();
$prestador = $controlador->consultarPorUsuario((int)$_SESSION['id_usuario']);
if (!$prestador) { echo '<div class="admin-alert">Tu perfil profesional aún no está creado.</div>'; return; }

$tab = ($_GET['tab'] ?? 'informacion') === 'reputacion' ? 'reputacion' : 'informacion';
if (isset($_POST['guardar'])) {
    $resultado = $controlador->editar($prestador['id_prestador'], $_POST['nombre_comercial'], $_POST['especialidad'], $_POST['descripcion'], $_POST['direccion'], $_POST['disponibilidad'], $_POST['radio_cobertura'], $prestador['estado_verificacion'], $prestador['estado']);
    if ($resultado) { $prestador = $controlador->consultarPorUsuario((int)$_SESSION['id_usuario']); echo '<div class="admin-crud-alert">Perfil actualizado.</div>'; }
}
$claseVerificacion = $prestador['estado_verificacion'] === 'verificado' ? 'activo' : 'pendiente';
$controladorResena = new controladorresena();
$resultadoResenas = $controladorResena->porPrestador($prestador['id_prestador']);
$resenas = [];
$suma = 0;
while ($resultadoResenas && $resena = mysqli_fetch_assoc($resultadoResenas)) {
    if ($resena['estado'] !== 'visible') continue;
    $resenas[] = $resena;
    $suma += (int)$resena['calificacion'];
}
$promedio = count($resenas) ? $suma / count($resenas) : 0;
?>
<section class="form-panel profile-page provider-profile-page">
    <div class="form-heading"><div><div class="form-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-profile"></span></span><h2>Mi perfil profesional</h2></div><p>Esta información y tu reputación aparecen en el sitio público.</p></div><span class="status-pill <?php echo $claseVerificacion; ?>"><span></span><?php echo ucfirst($prestador['estado_verificacion']); ?></span></div>
    <nav class="view-tabs profile-tabs" aria-label="Secciones del perfil"><a class="<?php echo $tab === 'informacion' ? 'active' : ''; ?>" href="?cargar=perfilprestador&tab=informacion">Información</a><a class="<?php echo $tab === 'reputacion' ? 'active' : ''; ?>" href="?cargar=perfilprestador&tab=reputacion">Reputación</a></nav>

    <?php if ($tab === 'informacion'): ?>
        <form method="post" data-submit-loading>
            <div class="section-title"><span class="ui-icon ui-icon-user"></span><div><h3>Información pública</h3><p>Ayuda a los clientes a entender qué haces y dónde trabajas.</p></div></div>
            <div class="form-grid">
                <div class="form-field"><label for="nombre_comercial">Nombre comercial</label><input class="admin-input" type="text" name="nombre_comercial" id="nombre_comercial" value="<?php echo htmlspecialchars($prestador['nombre_comercial']); ?>" required></div>
                <div class="form-field"><label for="especialidad">Especialidad</label><input class="admin-input" type="text" name="especialidad" id="especialidad" value="<?php echo htmlspecialchars($prestador['especialidad']); ?>" required></div>
                <div class="form-field form-field-full"><label for="descripcion">Descripción</label><textarea class="admin-textarea" name="descripcion" id="descripcion"><?php echo htmlspecialchars($prestador['descripcion']); ?></textarea></div>
                <div class="form-field"><label for="direccion">Dirección o zona</label><input class="admin-input" type="text" name="direccion" id="direccion" value="<?php echo htmlspecialchars($prestador['direccion']); ?>"></div>
                <div class="form-field"><label for="disponibilidad">Horario de atención</label><input class="admin-input" type="text" name="disponibilidad" id="disponibilidad" value="<?php echo htmlspecialchars($prestador['disponibilidad']); ?>"></div>
                <div class="form-field"><label for="radio_cobertura">Radio de cobertura (km)</label><input class="admin-input" type="number" name="radio_cobertura" id="radio_cobertura" min="1" value="<?php echo (int)$prestador['radio_cobertura']; ?>"></div>
            </div>
            <div class="form-actions"><button class="btn-admin" type="submit" name="guardar"><span class="ui-icon ui-icon-save"></span><span>Guardar cambios</span></button><a class="btn-admin btn-admin-secondary" target="_blank" href="publico/perfil_prestador.php?id_prestador=<?php echo (int)$prestador['id_prestador']; ?>"><span class="ui-icon ui-icon-eye"></span><span>Ver perfil público</span></a></div>
        </form>
    <?php else: ?>
        <div class="reputation-summary"><div><strong><?php echo number_format($promedio, 1); ?></strong><span>de 5</span><small><?php echo count($resenas); ?> reseña<?php echo count($resenas) === 1 ? '' : 's'; ?></small></div><p><span class="ui-icon ui-icon-check"></span>Las reseñas ayudan a generar confianza en tu perfil público.</p></div>
        <div class="review-list">
            <?php foreach ($resenas as $resena): ?>
                <article class="review-card"><div class="review-head"><div><h3><?php echo htmlspecialchars($resena['cliente']); ?></h3><p><?php echo htmlspecialchars($resena['nombre_servicio']); ?></p></div><time><?php echo date('d/m/Y', strtotime($resena['fecha_registro'])); ?></time></div><div class="review-rating" aria-label="<?php echo (int)$resena['calificacion']; ?> de 5 estrellas"><?php for ($i = 0; $i < (int)$resena['calificacion']; $i++): ?><span class="ui-icon ui-icon-star"></span><?php endfor; ?><strong><?php echo (int)$resena['calificacion']; ?>/5</strong></div><p><?php echo htmlspecialchars($resena['comentario']); ?></p></article>
            <?php endforeach; ?>
            <?php if (!$resenas): ?><div class="empty-card"><span class="ui-icon ui-icon-star ui-icon-xl"></span><h3>Aún no tienes reseñas</h3><p>Las opiniones aparecerán aquí cuando completes servicios.</p></div><?php endif; ?>
        </div>
    <?php endif; ?>
</section>
