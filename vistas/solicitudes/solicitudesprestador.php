<?php
/** Bandeja de solicitudes del prestador, optimizada para revisar y cotizar. */
$controladorPrestador = new controladorprestador();
$prestador = $controladorPrestador->consultarPorUsuario((int)$_SESSION['id_usuario']);
if (!$prestador) return;
$controladorSolicitud = new controladorsolicitud();
$controladorCotizacion = new controladorcotizacion();

if (isset($_POST['cotizar'])) {
    try {
        $controladorCotizacion->crear($_POST['id_solicitud'], $prestador['id_prestador'], $_POST['monto'], $_POST['descripcion'], $_POST['tiempo_estimado']);
        $controladorSolicitud->estado($_POST['id_solicitud'], 'cotizada');
        echo '<div class="admin-crud-alert">Cotización enviada.</div>';
    } catch (Throwable $e) {
        echo '<div class="admin-alert">Esta solicitud ya tiene una cotización de tu perfil.</div>';
    }
}
$resultado = $controladorSolicitud->porPrestador($prestador['id_prestador']);
?>
<section class="view-panel provider-requests-page">
    <div class="view-heading"><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-request"></span></span><h2>Solicitudes</h2></div><p>Revisa lo que necesitan tus clientes y responde con una cotización.</p></div>
    <div class="workflow-list">
        <?php $hay = false; while ($row = mysqli_fetch_assoc($resultado)): $hay = true; $accionable = in_array($row['estado'], ['pendiente', 'en_revision'], true); ?>
            <article class="provider-request-card">
                <div class="decision-card-head"><div><span class="catalog-category">Solicitud #<?php echo (int)$row['id_solicitud']; ?></span><h3><?php echo htmlspecialchars($row['cliente']); ?></h3><p><?php echo htmlspecialchars($row['nombre_servicio']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?></span></div>
                <dl class="detail-grid"><div><dt>Necesidad</dt><dd><?php echo htmlspecialchars($row['descripcion']); ?></dd></div><div><dt>Presupuesto objetivo</dt><dd class="detail-price"><?php echo $row['presupuesto'] ? '$' . number_format((float)$row['presupuesto'], 2) : 'Abierto'; ?></dd></div><div><dt>Zona</dt><dd><?php echo htmlspecialchars($row['direccion'] ?: 'Por confirmar'); ?></dd></div><div><dt>Recibida</dt><dd><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></dd></div></dl>
                <?php if ($accionable): ?><details class="quote-details"><summary class="btn-admin"><span class="ui-icon ui-icon-quote"></span><span>Crear cotización</span></summary><form method="post" class="quote-form"><input type="hidden" name="id_solicitud" value="<?php echo (int)$row['id_solicitud']; ?>"><div class="form-field"><label>Monto</label><input class="admin-input" type="number" name="monto" step="0.01" min="0" required></div><div class="form-field"><label>Tiempo estimado</label><input class="admin-input" type="text" name="tiempo_estimado" placeholder="Ej. 2 horas"></div><div class="form-field form-field-full"><label>Alcance de la propuesta</label><textarea class="admin-textarea" name="descripcion" required></textarea></div><button class="btn-admin" type="submit" name="cotizar"><span class="ui-icon ui-icon-send"></span><span>Enviar cotización</span></button></form></details><?php else: ?><p class="status-explanation">Esta solicitud ya fue procesada. Puedes darle seguimiento desde Cotizaciones.</p><?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php if (!$hay): ?><div class="empty-card"><span class="ui-icon ui-icon-request ui-icon-xl"></span><h3>No tienes solicitudes nuevas</h3><p>Cuando un cliente solicite uno de tus servicios, aparecerá aquí.</p><a class="btn-action btn-edit" href="?cargar=misservicios">Revisar mi catálogo</a></div><?php endif; ?>
    </div>
</section>
