<?php
/** Vista cliente: búsqueda de servicios. */
$controlador = new controladorservicio();
$controladorFavorito = new controladorfavorito();
$idCliente = (int)$_SESSION['id_usuario'];

if (isset($_GET['favorito'])) {
    try {
        $controladorFavorito->crear($idCliente, (int)$_GET['favorito']);
    } catch (Throwable $e) {
        // El servicio ya puede estar guardado como favorito.
    }
}

$buscar = trim($_GET['buscar'] ?? '');
$resultado = $buscar !== ''
    ? $controlador->buscar($buscar)
    : $controlador->activos();
?>

<section class="view-panel">
    <div class="view-heading admin-heading-row">
        <div>
            <div class="view-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-search"></span>
                </span>
                <h2>Buscar servicios</h2>
            </div>
            <p>Encuentra prestadores y genera una solicitud.</p>
        </div>
    </div>

    <form class="admin-search-form" method="get">
        <input type="hidden" name="cargar" value="buscarservicios">
        <div class="admin-search-box">
            <span class="ui-icon ui-icon-search"></span>
            <input
                class="admin-input"
                type="search"
                name="buscar"
                value="<?php echo htmlspecialchars($buscar); ?>"
                placeholder="Electricista, plomería, tecnología..."
            >
        </div>
        <button class="btn-admin" type="submit">
            <span class="ui-icon ui-icon-search"></span>
            <span>Buscar</span>
        </button>
    </form>

    <br>

    <div class="service-grid admin-service-grid">
        <?php while ($servicio = mysqli_fetch_assoc($resultado)): ?>
            <article class="service-card">
                <span class="badge">
                    <?php echo htmlspecialchars($servicio['nombre_categoria']); ?>
                </span>

                <h3><?php echo htmlspecialchars($servicio['nombre_servicio']); ?></h3>
                <p class="muted"><?php echo htmlspecialchars($servicio['descripcion']); ?></p>
                <p><strong><?php echo htmlspecialchars($servicio['nombre_comercial']); ?></strong></p>

                <div class="price">
                    $<?php echo number_format((float)$servicio['precio_base'], 2); ?>
                </div>

                <div class="action-group">
                    <a
                        class="btn-admin"
                        href="?cargar=missolicitudes&servicio=<?php echo $servicio['id_servicio']; ?>"
                    >
                        <span class="ui-icon ui-icon-request"></span>
                        <span>Solicitar</span>
                    </a>

                    <a
                        class="btn-admin btn-admin-secondary"
                        href="?cargar=buscarservicios&favorito=<?php echo $servicio['id_servicio']; ?>"
                    >
                        <span class="ui-icon ui-icon-heart"></span>
                        <span>Favorito</span>
                    </a>

                    <a
                        class="btn-admin btn-admin-secondary"
                        target="_blank"
                        href="publico/detalle_servicio.php?id_servicio=<?php echo $servicio['id_servicio']; ?>"
                    >
                        <span class="ui-icon ui-icon-eye"></span>
                        <span>Ver</span>
                    </a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
