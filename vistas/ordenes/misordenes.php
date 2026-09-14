<?php
/** Vista cliente: órdenes generadas desde cotizaciones aceptadas. */
$controlador = new controladororden();
$resultado = $controlador->porCliente((int)$_SESSION['id_usuario']);
?>

<section class="view-panel">
    <div class="view-heading">
        <div class="view-heading-title">
            <span class="heading-icon">
                <span class="ui-icon ui-icon-orders"></span>
            </span>
            <h2>Mis órdenes</h2>
        </div>
        <p>Servicios generados a partir de cotizaciones aceptadas.</p>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Servicio</th>
                    <th>Prestador</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="table-id">#<?php echo $row['id_orden']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_comercial']); ?></td>
                        <td>$<?php echo number_format((float)$row['total'], 2); ?></td>
                        <td>
                            <span class="workflow-pill">
                                <?php echo ucfirst(str_replace('_', ' ', $row['estado'])); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
