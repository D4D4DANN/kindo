<?php
/** Inicio del cliente: resumen útil sin duplicar el seguimiento detallado. */
$idCliente = (int)$_SESSION['id_usuario'];
$controladorSolicitudes = new controladorsolicitud();
$controladorCotizaciones = new controladorcotizacion();
$controladorOrdenes = new controladororden();

$solicitudes = [];
$cotizaciones = [];
$ordenes = [];

$resultadoSolicitudes = $controladorSolicitudes->porCliente($idCliente);
while ($resultadoSolicitudes && $fila = mysqli_fetch_assoc($resultadoSolicitudes)) {
    $solicitudes[] = $fila;
}

$resultadoCotizaciones = $controladorCotizaciones->porCliente($idCliente);
while ($resultadoCotizaciones && $fila = mysqli_fetch_assoc($resultadoCotizaciones)) {
    $cotizaciones[] = $fila;
}

$resultadoOrdenes = $controladorOrdenes->porCliente($idCliente);
while ($resultadoOrdenes && $fila = mysqli_fetch_assoc($resultadoOrdenes)) {
    $ordenes[] = $fila;
}

$solicitudesActivas = count(array_filter($solicitudes, fn($item) => !in_array($item['estado'], ['cancelada', 'completada'], true)));
$cotizacionesNuevas = count(array_filter($cotizaciones, fn($item) => $item['estado'] === 'enviada'));
$ordenesActivas = count(array_filter($ordenes, fn($item) => in_array($item['estado'], ['pendiente', 'en_proceso'], true)));
$actividad = array_slice($solicitudes, 0, 4);
?>

<section class="dashboard-home">
    <div class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">Panel de cliente</span>
            <h2>Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?>.</h2>
            <p>Aquí tienes un resumen de tu actividad reciente.</p>
        </div>
        <a class="btn-admin" href="index.php">
            <span class="ui-icon ui-icon-search"></span>
            <span>Buscar en el sitio público</span>
        </a>
    </div>

    <div class="summary-grid" aria-label="Resumen de actividad">
        <a class="summary-card summary-card-blue" href="?cargar=missolicitudes">
            <span class="summary-icon"><span class="ui-icon ui-icon-request"></span></span>
            <span><strong><?php echo $solicitudesActivas; ?></strong><small>Solicitudes activas</small></span>
            <span class="ui-icon ui-icon-arrow-right"></span>
        </a>
        <a class="summary-card summary-card-green" href="?cargar=missolicitudes&tab=cotizaciones">
            <span class="summary-icon"><span class="ui-icon ui-icon-quote"></span></span>
            <span><strong><?php echo $cotizacionesNuevas; ?></strong><small>Cotizaciones nuevas</small></span>
            <span class="ui-icon ui-icon-arrow-right"></span>
        </a>
        <a class="summary-card summary-card-violet" href="?cargar=missolicitudes&tab=ordenes">
            <span class="summary-icon"><span class="ui-icon ui-icon-orders"></span></span>
            <span><strong><?php echo $ordenesActivas; ?></strong><small>Órdenes en proceso</small></span>
            <span class="ui-icon ui-icon-arrow-right"></span>
        </a>
    </div>

    <div class="dashboard-section-heading">
        <div><h3>Actividad reciente</h3><p>Un vistazo rápido a tus últimas solicitudes.</p></div>
        <a href="?cargar=missolicitudes">Ver todas</a>
    </div>

    <div class="workflow-list">
        <?php if (!$actividad): ?>
            <div class="empty-card">
                <span class="ui-icon ui-icon-request ui-icon-xl"></span>
                <h3>Aún no tienes solicitudes</h3>
                <p>Explora el sitio público y elige el servicio que necesitas.</p>
                <a class="btn-admin" href="index.php">Explorar servicios</a>
            </div>
        <?php endif; ?>

        <?php foreach ($actividad as $row): ?>
            <article class="workflow-card workflow-card-compact">
                <span class="workflow-card-icon"><span class="ui-icon ui-icon-services"></span></span>
                <div class="workflow-card-main">
                    <div class="workflow-card-title">
                        <div><h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($row['nombre_comercial']); ?></p></div>
                       
                    </div>
                    <div class="workflow-meta">
                        <span><span class="ui-icon ui-icon-clock"></span><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></span>
                        <span><?php echo $row['presupuesto'] ? '$' . number_format((float)$row['presupuesto'], 2) : 'Presupuesto abierto'; ?></span>
                    </div>
                </div>
                 <span class="workflow-pill status-<?php echo htmlspecialchars($row['estado']); ?>"><?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?></span>
                <a class="btn-action btn-edit" href="?cargar=missolicitudes">Ver solicitud</a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php foreach ($ordenes as $orden): ?>
        <?php if ($orden['estado'] === 'completada'): ?>
            <div class="review-prompt">
                <span class="workflow-card-icon"><span class="ui-icon ui-icon-star"></span></span>
                <div><strong>¿Cómo fue <?php echo htmlspecialchars($orden['nombre_servicio']); ?>?</strong><p>Tu experiencia ayuda a otros clientes.</p></div>
                <a class="btn-action btn-edit" href="?cargar=misresenas">Dejar reseña</a>
            </div>
            <?php break; ?>
        <?php endif; ?>
    <?php endforeach; ?>
</section>
