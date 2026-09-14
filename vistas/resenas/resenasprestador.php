<?php
/** Vista prestador: reseñas de sus servicios. */
$controladorPrestador = new controladorprestador();
$prestador = $controladorPrestador->consultarPorUsuario((int)$_SESSION['id_usuario']);
$controlador = new controladorresena();

$resultado = $prestador
    ? $controlador->porPrestador($prestador['id_prestador'])
    : false;
?>

<section class="view-panel">
    <div class="view-heading">
        <div class="view-heading-title">
            <span class="heading-icon">
                <span class="ui-icon ui-icon-reviews"></span>
            </span>
            <h2>Reseñas de mis servicios</h2>
        </div>
        <p>Opiniones publicadas por tus clientes.</p>
    </div>

    <?php if ($resultado): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Servicio</th>
                        <th>Calificación</th>
                        <th>Comentario</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                        <?php if ($row['estado'] !== 'visible') continue; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_servicio']); ?></td>
                            <td>
                                <span class="rating-stars">
                                    ★ <?php echo $row['calificacion']; ?>/5
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($row['comentario']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['fecha_registro'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
