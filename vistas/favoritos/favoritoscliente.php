<?php
/** Vista cliente: servicios guardados para decidir y solicitar después. */
$controlador = new controladorfavorito();
$idCliente = (int)$_SESSION['id_usuario'];
if (isset($_GET['quitar'])) $controlador->eliminar($idCliente, (int)$_GET['quitar']);
$resultado = $controlador->porCliente($idCliente);
?>

<section class="view-panel favorites-page">
    <div class="view-heading"><div class="view-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-heart"></span></span><h2>Favoritos</h2></div><p>Guarda servicios para encontrarlos rápido cuando los necesites.</p></div>
    <div class="favorite-list">
        <?php $hayFavoritos = false; while ($row = mysqli_fetch_assoc($resultado)): $hayFavoritos = true; ?>
            <article class="favorite-card">
                <span class="favorite-icon"><span class="ui-icon ui-icon-services"></span></span>
                <div class="favorite-main">
                    <span class="catalog-category"><?php echo htmlspecialchars($row['nombre_categoria']); ?></span>
                    <h3><?php echo htmlspecialchars($row['nombre_servicio']); ?></h3>
                    <p><?php echo htmlspecialchars($row['nombre_comercial']); ?></p>
                    <div class="labeled-meta"><span><small>Precio inicial</small>$<?php echo number_format((float)$row['precio_base'], 2); ?></span><span><small>Disponibilidad</small>Consultar con el prestador</span></div>
                </div>
                <div class="favorite-actions">
                    <a class="btn-admin" href="?cargar=missolicitudes&servicio=<?php echo (int)$row['id_servicio']; ?>"><span class="ui-icon ui-icon-request"></span><span>Solicitar servicio</span></a>
                    <a class="btn-action btn-secondary-action" href="?cargar=favoritoscliente&quitar=<?php echo (int)$row['id_servicio']; ?>" data-confirm-action data-confirm-title="Quitar de favoritos" data-confirm-message="¿Quieres quitar este servicio de tus favoritos?" data-confirm-accept="Quitar">Quitar</a>
                </div>
            </article>
        <?php endwhile; ?>
        <?php if (!$hayFavoritos): ?><div class="empty-card"><span class="ui-icon ui-icon-heart ui-icon-xl"></span><h3>Aún no guardas servicios</h3><p>Explora profesionales de confianza y guarda los que quieras consultar después.</p><a class="btn-admin" href="index.php">Explorar servicios</a></div><?php endif; ?>
    </div>
</section>
