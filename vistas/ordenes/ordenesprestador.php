<?php
/** Órdenes del prestador con avance y siguiente acción explícita. */
$controladorPrestador = new controladorprestador();
$prestador = $controladorPrestador->consultarPorUsuario((int)$_SESSION['id_usuario']);
$controlador = new controladororden();
if ($prestador && isset($_POST['guardar'])) {
    $estados = ['pendiente', 'en_proceso', 'completada', 'cancelada'];
    $estado = in_array($_POST['estado'] ?? '', $estados, true) ? $_POST['estado'] : 'pendiente';
    $controlador->estado((int)$_POST['id_orden'], $estado);
    echo '<div class="admin-crud-alert">El cliente verá el nuevo estado de la orden.</div>';
}
$resultado = $prestador ? $controlador->porPrestador($prestador['id_prestador']) : false;
?>
<section class="view-panel provider-orders-page">
    <div class="view-heading"><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-orders"></span></span><h2>Órdenes</h2></div><p>Actualiza el avance de los trabajos aceptados.</p></div>
    <div class="workflow-list">
        <?php $hay = false; if ($resultado): while ($row = mysqli_fetch_assoc($resultado)): $hay = true; $estado = $row['estado']; ?>
            <article class="order-card provider-order-card">
                <div class="decision-card-head"><div><span class="catalog-category">Orden #<?php echo (int)$row['id_orden']; ?></span><h3><?php echo htmlspecialchars($row['cliente']); ?></h3><p><?php echo htmlspecialchars($row['nombre_servicio']); ?></p></div><span class="workflow-pill status-<?php echo htmlspecialchars($estado); ?>"><?php echo ucfirst(str_replace('_', ' ', $estado)); ?></span></div>
                <div class="labeled-meta"><span><small>Total del servicio</small>$<?php echo number_format((float)$row['total'], 2); ?></span><span><small>Fecha de creación</small><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></span></div>
                <?php if ($estado !== 'cancelada'): ?><div class="process-steps provider-progress"><span class="done">Confirmada</span><span class="<?php echo in_array($estado, ['en_proceso', 'completada'], true) ? 'done' : ''; ?>">En servicio</span><span class="<?php echo $estado === 'completada' ? 'done' : ''; ?>">Completada</span></div><?php endif; ?>
                <?php if ($estado === 'pendiente'): ?><form method="post" class="order-actions"><input type="hidden" name="id_orden" value="<?php echo (int)$row['id_orden']; ?>"><input type="hidden" name="estado" value="en_proceso"><button class="btn-admin" type="submit" name="guardar">Iniciar servicio</button></form>
                <?php elseif ($estado === 'en_proceso'): ?><form method="post" class="order-actions"><input type="hidden" name="id_orden" value="<?php echo (int)$row['id_orden']; ?>"><input type="hidden" name="estado" value="completada"><button class="btn-admin" type="submit" name="guardar"><span class="ui-icon ui-icon-check"></span><span>Marcar como completada</span></button></form>
                <?php elseif ($estado === 'completada'): ?><p class="status-explanation">Trabajo finalizado. La reseña del cliente aparecerá en la reputación de tu perfil.</p><?php endif; ?>
            </article>
        <?php endwhile; endif; ?>
        <?php if (!$hay): ?><div class="empty-card"><span class="ui-icon ui-icon-orders ui-icon-xl"></span><h3>No tienes órdenes activas</h3><p>Cuando un cliente acepte una cotización, la orden aparecerá aquí.</p><a class="btn-action btn-edit" href="?cargar=solicitudesprestador">Ir a solicitudes</a></div><?php endif; ?>
    </div>
</section>
