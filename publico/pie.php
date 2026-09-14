<?php
$raiz = isset($raiz) ? $raiz : '../';
?>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo-box">
                    <img
                        src="<?php echo $raiz; ?>assets/img/logo-kindo-oscuro.png?v=1"
                        alt="Kindo"
                        class="footer-logo"
                        width="829"
                        height="300"
                    >
                </div>
                <p class="footer-slogan">Lo que necesitas, cuando lo necesitas.</p>
                <p>Conectamos a personas de Ocosingo con prestadores de servicios locales.</p>
            </div>

            <div>
                <h4>Explorar</h4>
                <p><a href="<?php echo $raiz; ?>publico/servicios.php">Servicios</a></p>
                <p><a href="<?php echo $raiz; ?>publico/prestadores.php">Prestadores</a></p>
                <p><a href="<?php echo $raiz; ?>publico/como_funciona.php">Cómo funciona</a></p>
            </div>

            <div>
                <h4>Contacto</h4>
                <p><span class="ui-icon ui-icon-pin"></span> Ocosingo, Chiapas</p>
                <p><span class="ui-icon ui-icon-mail"></span> contacto@kindo.local</p>
            </div>
        </div>

        <div class="footer-bottom">
            © 2026 Kindo · Servicios locales en Ocosingo.
        </div>
    </div>
</footer>

<script src="<?php echo $raiz; ?>js/scripts.js?v=45"></script>
