<?php
/** Vista cliente: registro y listado de sus reseñas. */
$controlador = new controladorresena();
$controladorServicio = new controladorservicio();
$idCliente = (int)$_SESSION['id_usuario'];

if (isset($_POST['publicar'])) {
    $resultadoCrear = $controlador->crear(
        $idCliente,
        $_POST['id_servicio'],
        $_POST['calificacion'],
        $_POST['comentario'],
        'visible'
    );

    if ($resultadoCrear) {
        echo '<div class="admin-crud-alert">Reseña publicada.</div>';
    }
}

$servicios = $controladorServicio->porCliente($idCliente);
$hayServicios = $servicios && mysqli_num_rows($servicios) > 0;
$resultado = $controlador->porCliente($idCliente);
?>

<section class="view-panel">
    <div class="view-heading">
        <div class="view-heading-title">
            <span class="heading-icon">
                <span class="ui-icon ui-icon-reviews"></span>
            </span>
            <h2>Mis reseñas</h2>
        </div>
        <p>Comparte tu experiencia con servicios que has solicitado.</p>
    </div>

    <div class="section-intro">
        <div><h3>Deja una reseña</h3><p>Tu opinión ayuda a otros clientes a elegir con mayor confianza.</p></div>
    </div>

    <?php if ($hayServicios): ?>
      <div class="quick-form-card">
        <form method="post" class="form-grid" id="review-form">
            <div class="form-field">
                <label for="id_servicio">Servicio</label>
                <select class="admin-select" name="id_servicio" id="id_servicio" required>
                    <?php while ($servicio = mysqli_fetch_assoc($servicios)): ?>
                        <option value="<?php echo $servicio['id_servicio']; ?>">
                            <?php
                                echo htmlspecialchars(
                                    $servicio['nombre_servicio'] . ' · ' . $servicio['nombre_comercial']
                                );
                            ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="calificacion">Calificación</label>
                <select class="admin-select" name="calificacion" id="calificacion" required>
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?php echo $i; ?>">
                            <?php echo $i; ?> estrellas
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-field form-field-full">
                <label for="comentario">Comentario</label>
                <textarea
                    class="admin-textarea"
                    name="comentario"
                    id="comentario"
                    maxlength="600"
                    required
                ></textarea>
            </div>

            <div class="form-actions-full">
                <button class="btn-admin" type="submit" name="publicar">
                    <span class="ui-icon ui-icon-comment"></span>
                    <span>Publicar reseña</span>
                </button>
            </div>
        </form>
      </div>
    <?php else: ?>
      <div class="empty-state"><span class="ui-icon ui-icon-reviews"></span><h3>Aún no hay un servicio para reseñar</h3><p>Cuando completes un servicio podrás compartir aquí tu experiencia.</p><a class="btn-admin" href="?cargar=missolicitudes&tab=ordenes">Ver mis órdenes</a></div>
    <?php endif; ?>

    <div class="section-intro review-history-heading"><div><h3>Tus reseñas</h3><p>Consulta las experiencias que ya compartiste.</p></div></div>
    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
      <div class="review-list">
        <?php while ($resena = mysqli_fetch_assoc($resultado)): ?>
          <article class="review-card">
            <div class="review-head">
              <div><h3><?php echo htmlspecialchars($resena['nombre_servicio']); ?></h3><p><?php echo htmlspecialchars($resena['nombre_comercial']); ?></p></div>
              <span class="status-pill <?php echo htmlspecialchars($resena['estado']); ?>"><span></span><?php echo htmlspecialchars(ucfirst($resena['estado'])); ?></span>
            </div>
            <div class="review-rating" aria-label="<?php echo (int)$resena['calificacion']; ?> de 5 estrellas"><span aria-hidden="true">★★★★★</span><strong><?php echo (int)$resena['calificacion']; ?>/5</strong></div>
            <p><?php echo nl2br(htmlspecialchars($resena['comentario'])); ?></p>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-state compact-empty"><p>Todavía no has publicado reseñas.</p></div>
    <?php endif; ?>
</section>
