<?php
/** Seguimiento legible de cotizaciones enviadas por el prestador. */
$controladorPrestador = new controladorprestador();
$prestador = $controladorPrestador->consultarPorUsuario((int)$_SESSION['id_usuario']);
$controlador = new controladorcotizacion();
$resultado = $prestador ? $controlador->porPrestador($prestador['id_prestador']) : false;
$filtro = $_GET['estado'] ?? 'todas';
?>
<section class="view-panel provider-quotes-page">
    <div class="view-heading"><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-quote"></span></span><h2>Cotizaciones</h2></div><p>Consulta el estado de las propuestas que enviaste.</p></div>
    <nav class="view-tabs compact-tabs" aria-label="Filtrar cotizaciones"><a class="<?php echo $filtro === 'todas' ? 'active' : ''; ?>" href="?cargar=cotizacionesprestador&estado=todas">Todas</a><a class="<?php echo $filtro === 'enviada' ? 'active' : ''; ?>" href="?cargar=cotizacionesprestador&estado=enviada">Pendientes</a><a class="<?php echo $filtro === 'aceptada' ? 'active' : ''; ?>" href="?cargar=cotizacionesprestador&estado=aceptada">Aceptadas</a><a class="<?php echo $filtro === 'rechazada' ? 'active' : ''; ?>" href="?cargar=cotizacionesprestador&estado=rechazada">Rechazadas</a></nav>
    <div class="workflow-list">
        <?php $hay = false; if ($resultado): while ($row = mysqli_fetch_assoc($resultado)): if ($filtro !== 'todas' && $row['estado'] !== $filtro) continue; $hay = true; ?>
            <article class="decision-card provider-quote-card">
                <div class="decision-card-head"><div><span class="catalog-category">Cotización #<?php echo (int)$row['id_cotizacion']; ?></span><h3><?php echo htmlspecialchars($row['cliente']); ?></h3><p><?php echo htmlspecialchars($row['nombre_servicio']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo $row['estado'] === 'enviada' ? 'Esperando respuesta' : ucfirst($row['estado']); ?></span></div>
                <dl class="detail-grid"><div><dt>Monto de la cotización</dt><dd class="detail-price">$<?php echo number_format((float)$row['monto'], 2); ?></dd></div><div><dt>Tiempo estimado</dt><dd><?php echo htmlspecialchars($row['tiempo_estimado'] ?: 'Por confirmar'); ?></dd></div><div><dt>Alcance</dt><dd><?php echo htmlspecialchars($row['descripcion'] ?: 'Sin detalle adicional'); ?></dd></div><div><dt>Fecha de envío</dt><dd><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></dd></div></dl>
                <?php if ($row['estado'] === 'aceptada'): ?><a class="btn-action btn-edit" href="?cargar=ordenesprestador">Ver orden</a><?php elseif ($row['estado'] === 'enviada'): ?><p class="status-explanation">Te avisaremos cuando el cliente responda.</p><?php endif; ?>
            </article>
        <?php endwhile; endif; ?>
        <?php if (!$hay): ?><div class="empty-card"><span class="ui-icon ui-icon-quote ui-icon-xl"></span><h3>No hay cotizaciones en este estado</h3><p>Las propuestas que envíes desde Solicitudes aparecerán aquí.</p><a class="btn-action btn-edit" href="?cargar=solicitudesprestador">Ver solicitudes</a></div><?php endif; ?>
    </div>
</section>
