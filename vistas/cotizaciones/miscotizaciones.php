<?php
/** Vista cliente: cotizaciones recibidas. */
$controlador = new controladorcotizacion();
$controladorOrden = new controladororden();
$controladorSolicitud = new controladorsolicitud();
$idCliente = (int)$_SESSION['id_usuario'];

if (isset($_POST['aceptar'])) {
    $idCotizacion = (int)$_POST['id_cotizacion'];
    $cotizacion = $controlador->consultar($idCotizacion);

    if ($cotizacion && (int)$cotizacion['id_cliente'] === $idCliente) {
        try {
            $controlador->estado($idCotizacion, 'aceptada');
            $controladorSolicitud->estado($cotizacion['id_solicitud'], 'aceptada');
            $controladorOrden->crear($idCotizacion, $cotizacion['monto'], 'pendiente');

            echo '<div class="admin-crud-alert">Cotización aceptada. Se generó una orden de servicio.</div>';
        } catch (Throwable $e) {
            echo '<div class="admin-alert">La orden ya existe o no pudo generarse.</div>';
        }
    }
}

if (isset($_POST['rechazar'])) {
    $idCotizacion = (int)$_POST['id_cotizacion'];
    $cotizacion = $controlador->consultar($idCotizacion);

    if ($cotizacion && (int)$cotizacion['id_cliente'] === $idCliente) {
        $controlador->estado($idCotizacion, 'rechazada');
    }
}

$resultado = $controlador->porCliente($idCliente);
?>

<section class="view-panel">
    <div class="view-heading">
        <div class="view-heading-title">
            <span class="heading-icon">
                <span class="ui-icon ui-icon-quote"></span>
            </span>
            <h2>Mis cotizaciones</h2>
        </div>
        <p>Acepta o rechaza las propuestas recibidas.</p>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Prestador</th>
                    <th>Monto</th>
                    <th>Descripción</th>
                    <th>Tiempo</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_cotizacion']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>$<?php echo number_format((float)$row['monto'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                        <td><?php echo htmlspecialchars($row['tiempo_estimado']); ?></td>
                        <td>
                            <span class="workflow-pill">
                                <?php echo ucfirst($row['estado']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['estado'] === 'enviada'): ?>
                                <form method="post" class="action-group">
                                    <input
                                        type="hidden"
                                        name="id_cotizacion"
                                        value="<?php echo $row['id_cotizacion']; ?>"
                                    >
                                    <button class="btn-action btn-edit" type="submit" name="aceptar">
                                        <span class="ui-icon ui-icon-check"></span>
                                        <span>Aceptar</span>
                                    </button>
                                    <button class="btn-action btn-delete" type="submit" name="rechazar">
                                        <span class="ui-icon ui-icon-x"></span>
                                        <span>Rechazar</span>
                                    </button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
