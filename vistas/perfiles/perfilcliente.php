<?php
/** Perfil personal del cliente, centrado en coordinación, avisos y seguridad. */
$controlador = new controladorusuario();
$row = $controlador->consultar((int)$_SESSION['id_usuario']);

if (isset($_POST['guardar'])) {
    $resultado = $controlador->editar($row['id_usuario'], $_POST['nombre'], $_POST['correo'], $_POST['telefono'], $row['usuario'], $row['password'], $row['bandera'], $row['estado']);
    if ($resultado) {
        $_SESSION['nombre'] = $_POST['nombre'];
        $row = $controlador->consultar((int)$_SESSION['id_usuario']);
        echo '<div class="admin-crud-alert">Tus datos se actualizaron correctamente.</div>';
    }
}
?>

<section class="form-panel profile-page client-profile-page">
    <div class="form-heading">
        <div><div class="form-heading-title"><span class="heading-icon"><span class="ui-icon ui-icon-profile"></span></span><h2>Mi perfil</h2></div><p>Mantén actualizados tus datos para coordinar tus servicios.</p></div>
    </div>

    <div class="privacy-note"><span class="ui-icon ui-icon-lock"></span><p>Tus datos de contacto se comparten solo con el prestador cuando aceptas una cotización.</p></div>

    <div class="profile-layout">
        <form method="post" data-submit-loading class="profile-primary">
            <div class="section-title"><span class="ui-icon ui-icon-user"></span><div><h3>Datos de contacto</h3><p>El prestador usará estos datos para coordinar la visita.</p></div></div>
            <div class="form-grid profile-form-grid">
                <div class="form-field form-field-full"><label for="nombre">Nombre completo</label><input class="admin-input" type="text" name="nombre" id="nombre" autocomplete="name" value="<?php echo htmlspecialchars($row['nombre']); ?>" required></div>
                <div class="form-field form-field-full"><label for="correo">Correo electrónico</label><input class="admin-input" type="email" name="correo" id="correo" autocomplete="email" value="<?php echo htmlspecialchars($row['correo']); ?>" required></div>
                <div class="form-field form-field-full"><label for="telefono">Teléfono</label><input class="admin-input" type="tel" inputmode="tel" name="telefono" id="telefono" autocomplete="tel" value="<?php echo htmlspecialchars($row['telefono']); ?>"></div>
            </div>
            <div class="form-actions"><button class="btn-admin" type="submit" name="guardar" data-loading-label="Guardando cambios"><span class="ui-icon ui-icon-save"></span><span>Guardar cambios</span></button></div>
        </form>

        <aside class="profile-supporting">
            <section class="preference-section">
                <div class="section-title"><span class="ui-icon ui-icon-comment"></span><div><h3>Preferencias de avisos</h3><p>Elige cómo quieres enterarte de cambios importantes.</p></div></div>
                <label class="preference-row"><span><strong>Avisos en la plataforma</strong><small>Cotizaciones nuevas y cambios de estado.</small></span><input type="checkbox" data-profile-preference="in-app" checked><i aria-hidden="true"></i></label>
                <label class="preference-row"><span><strong>Recordatorios por correo</strong><small>Actualizaciones sobre tus servicios contratados.</small></span><input type="checkbox" data-profile-preference="email" checked><i aria-hidden="true"></i></label>
            </section>
            <section class="security-section">
                <div class="section-title"><span class="ui-icon ui-icon-lock"></span><div><h3>Seguridad</h3><p>Protege tu cuenta con una contraseña segura.</p></div></div>
                <a class="btn-action btn-edit" href="mailto:soporte@kindo.mx?subject=Cambio%20de%20contrase%C3%B1a">Solicitar cambio de contraseña</a>
            </section>
        </aside>
    </div>
</section>
