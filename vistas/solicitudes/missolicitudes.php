<?php
/** Centro de actividad del cliente: solicitudes, cotizaciones y órdenes en un solo flujo. */
$idCliente = (int)$_SESSION['id_usuario'];
$tab = $_GET['tab'] ?? 'solicitudes';
$tabsPermitidas = ['solicitudes', 'cotizaciones', 'ordenes'];
if (!in_array($tab, $tabsPermitidas, true)) $tab = 'solicitudes';

$controladorSolicitud = new controladorsolicitud();
$controladorServicio = new controladorservicio();
$controladorCotizacion = new controladorcotizacion();
$controladorOrden = new controladororden();

if (isset($_POST['registrar'])) {
    if ($controladorSolicitud->crear($idCliente, $_POST['id_servicio'], $_POST['descripcion'], $_POST['direccion'], $_POST['fecha_preferida'], $_POST['presupuesto'], 'pendiente')) {
        echo '<div class="admin-crud-alert">Solicitud enviada. Te avisaremos cuando el prestador responda.</div>';
    }
}

if (isset($_POST['aceptar']) || isset($_POST['rechazar'])) {
    $idCotizacion = (int)($_POST['id_cotizacion'] ?? 0);
    $cotizacion = $controladorCotizacion->consultar($idCotizacion);
    if ($cotizacion && (int)$cotizacion['id_cliente'] === $idCliente) {
        if (isset($_POST['aceptar'])) {
            try {
                $controladorCotizacion->estado($idCotizacion, 'aceptada');
                $controladorSolicitud->estado($cotizacion['id_solicitud'], 'aceptada');
                $controladorOrden->crear($idCotizacion, $cotizacion['monto'], 'pendiente');
                echo '<div class="admin-crud-alert">Cotización aceptada. Ya puedes seguir la orden.</div>';
                $tab = 'ordenes';
            } catch (Throwable $e) {
                echo '<div class="admin-alert">La orden ya existe o no pudo generarse.</div>';
            }
        } else {
            $controladorCotizacion->estado($idCotizacion, 'rechazada');
            echo '<div class="admin-crud-alert">Cotización rechazada.</div>';
        }
    }
}

$seleccion = (int)($_GET['servicio'] ?? 0);
$servicios = $controladorServicio->activos();
$resultadoSolicitudes = $controladorSolicitud->porCliente($idCliente);
$resultadoCotizaciones = $controladorCotizacion->porCliente($idCliente);
$resultadoOrdenes = $controladorOrden->porCliente($idCliente);
?>

<section class="view-panel activity-center">
    <div class="view-heading admin-heading-row">
        <div><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-request"></span></span><h2>Mis solicitudes</h2></div><p>Aquí puedes seguir cada servicio, desde la solicitud hasta su finalización.</p></div>
        <button class="btn-admin" type="button" data-toggle-panel="new-request-panel"><span class="ui-icon ui-icon-plus"></span><span>Nueva solicitud</span></button>
    </div>

    <nav class="view-tabs" aria-label="Etapas de tus servicios">
        <a class="<?php echo $tab === 'solicitudes' ? 'active' : ''; ?>" href="?cargar=missolicitudes&tab=solicitudes">Solicitudes</a>
        <a class="<?php echo $tab === 'cotizaciones' ? 'active' : ''; ?>" href="?cargar=missolicitudes&tab=cotizaciones">Cotizaciones</a>
        <a class="<?php echo $tab === 'ordenes' ? 'active' : ''; ?>" href="?cargar=missolicitudes&tab=ordenes">Órdenes</a>
    </nav>

    <div class="quick-form-card collapsible-panel" id="new-request-panel" <?php echo $seleccion ? '' : 'hidden'; ?>>
        <div class="dashboard-section-heading"><div><h3>Nueva solicitud</h3><p>Cuéntale al prestador qué necesitas.</p></div><button class="icon-button" type="button" data-toggle-panel="new-request-panel" aria-label="Cerrar">×</button></div>
        <form method="post" class="form-grid">
            <div class="form-field"><label for="id_servicio">Servicio</label><select class="admin-select" name="id_servicio" id="id_servicio" required><?php while ($servicio = mysqli_fetch_assoc($servicios)): ?><option value="<?php echo $servicio['id_servicio']; ?>" <?php echo $seleccion === (int)$servicio['id_servicio'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($servicio['nombre_servicio'] . ' · ' . $servicio['nombre_comercial']); ?></option><?php endwhile; ?></select></div>
            <div class="form-field"><label for="presupuesto">Presupuesto aproximado</label><input class="admin-input" type="number" name="presupuesto" id="presupuesto" step="0.01" min="0"></div>
            <div class="form-field"><label for="fecha_preferida">Fecha preferida</label><input class="admin-input" type="datetime-local" name="fecha_preferida" id="fecha_preferida"></div>
            <div class="form-field"><label for="direccion">Dirección o zona</label><input class="admin-input" type="text" name="direccion" id="direccion"></div>
            <div class="form-field form-field-full"><label for="descripcion">¿Qué necesitas?</label><textarea class="admin-textarea" name="descripcion" id="descripcion" required></textarea></div>
            <div class="form-actions-full"><button class="btn-admin" type="submit" name="registrar"><span class="ui-icon ui-icon-send"></span><span>Enviar solicitud</span></button></div>
        </form>
    </div>

    <?php if ($tab === 'solicitudes'): ?>
        <div class="section-intro"><div><h3>Solicitudes activas y anteriores</h3><p>Revisa el estado y la respuesta del prestador.</p></div></div>
        <div class="workflow-list">
            <?php $haySolicitudes = false; while ($row = mysqli_fetch_assoc($resultadoSolicitudes)): $haySolicitudes = true; ?>
                <article class="workflow-card service-row-card">
                    <span class="workflow-card-icon"><span class="ui-icon ui-icon-services"></span></span>
                    <div class="workflow-card-main">
                        <div class="workflow-card-title"><div><span class="catalog-category">Solicitud #<?php echo (int)$row['id_solicitud']; ?></span><h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($row['nombre_comercial']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?></span></div>
                        <p class="workflow-description"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                        <div class="labeled-meta"><span><small>Fecha</small><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></span><span><small>Presupuesto</small><?php echo $row['presupuesto'] ? '$' . number_format((float)$row['presupuesto'], 2) : 'Abierto'; ?></span><?php if (!empty($row['direccion'])): ?><span><small>Zona</small><?php echo htmlspecialchars($row['direccion']); ?></span><?php endif; ?></div>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php if (!$haySolicitudes): ?><div class="empty-card"><span class="ui-icon ui-icon-request ui-icon-xl"></span><h3>Aún no tienes solicitudes</h3><p>Explora servicios y cuéntale a un prestador qué necesitas.</p><a class="btn-admin" href="index.php">Explorar servicios</a></div><?php endif; ?>
        </div>
    <?php elseif ($tab === 'cotizaciones'): ?>
        <div class="section-intro"><div><h3>Cotizaciones recibidas</h3><p>Compara el alcance, el precio y el tiempo antes de decidir.</p></div></div>
        <div class="workflow-list">
            <?php $hayCotizaciones = false; while ($row = mysqli_fetch_assoc($resultadoCotizaciones)): $hayCotizaciones = true; ?>
                <article class="decision-card">
                    <div class="decision-card-head"><div><span class="catalog-category">Cotización #<?php echo (int)$row['id_cotizacion']; ?></span><h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($row['nombre_comercial']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo ucfirst($row['estado']); ?></span></div>
                    <dl class="detail-grid"><div><dt>Alcance</dt><dd><?php echo htmlspecialchars($row['descripcion'] ?: 'Sin detalle adicional'); ?></dd></div><div><dt>Precio</dt><dd class="detail-price">$<?php echo number_format((float)$row['monto'], 2); ?></dd></div><div><dt>Tiempo estimado</dt><dd><?php echo htmlspecialchars($row['tiempo_estimado'] ?: 'Por confirmar'); ?></dd></div><div><dt>Fecha de envío</dt><dd><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></dd></div></dl>
                    <?php if ($row['estado'] === 'enviada'): ?><form method="post" class="decision-actions"><input type="hidden" name="id_cotizacion" value="<?php echo (int)$row['id_cotizacion']; ?>"><button class="btn-admin" type="submit" name="aceptar"><span class="ui-icon ui-icon-check"></span><span>Aceptar cotización</span></button><button class="btn-action btn-secondary-action" type="submit" name="rechazar"><span>Rechazar</span></button></form><?php endif; ?>
                </article>
            <?php endwhile; ?>
            <?php if (!$hayCotizaciones): ?><div class="empty-card"><span class="ui-icon ui-icon-quote ui-icon-xl"></span><h3>Aún no has recibido cotizaciones</h3><p>Cuando un prestador responda, la propuesta aparecerá aquí.</p><a class="btn-action btn-edit" href="?cargar=missolicitudes&tab=solicitudes">Ver solicitudes</a></div><?php endif; ?>
        </div>
    <?php else: ?>
        <div class="section-intro"><div><h3>Órdenes de servicio</h3><p>Sigue el avance de los trabajos que ya aceptaste.</p></div></div>
        <div class="workflow-list">
            <?php $hayOrdenes = false; while ($row = mysqli_fetch_assoc($resultadoOrdenes)): $hayOrdenes = true; $completada = $row['estado'] === 'completada'; ?>
                <article class="order-card">
                    <div class="decision-card-head"><div><span class="catalog-category">Orden #<?php echo (int)$row['id_orden']; ?></span><h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($row['nombre_comercial']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?></span></div>
                    <div class="labeled-meta"><span><small>Total</small>$<?php echo number_format((float)$row['total'], 2); ?></span><span><small>Creada</small><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></span></div>
                    <?php if ($row['estado'] !== 'cancelada'): ?><div class="process-steps process-steps-large" aria-label="Progreso del servicio"><span class="done">Solicitud</span><span class="done">Cotización</span><span class="done">Orden</span><span class="<?php echo $completada ? 'done' : ''; ?>">Finalizada</span></div><p class="status-explanation"><?php echo $completada ? 'El servicio finalizó. Puedes compartir tu experiencia.' : 'El prestador está trabajando en tu servicio. Te avisaremos cuando haya novedades.'; ?></p><?php endif; ?>
                    <?php if ($completada): ?><a class="btn-action btn-edit" href="?cargar=misresenas">Dejar reseña</a><?php endif; ?>
                </article>
            <?php endwhile; ?>
            <?php if (!$hayOrdenes): ?><div class="empty-card"><span class="ui-icon ui-icon-orders ui-icon-xl"></span><h3>Aún no tienes órdenes</h3><p>Se creará una orden cuando aceptes una cotización.</p><a class="btn-action btn-edit" href="?cargar=missolicitudes&tab=cotizaciones">Ver cotizaciones</a></div><?php endif; ?>
        </div>
    <?php endif; ?>
</section>
