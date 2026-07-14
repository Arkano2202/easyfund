<?php require_once __DIR__ . '/../config/config.php'; ?>
</main>
<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <span class="footer-logo-card">
                <img class="footer-logo" src="<?= e(url_path('assets/img/LogoColor-web.png')) ?>" alt="EasyFund">
            </span>
        </div>
        <div>
            <h3>EasyFund</h3>
            <a href="<?= e(page_url('inicio', 'beneficios')) ?>">Beneficios</a>
            <a href="<?= e(page_url('inicio', 'requisitos')) ?>">Requisitos</a>
            <a href="<?= e(page_url('solicitud')) ?>">Solicitar crédito</a>
        </div>
        <div>
            <h3>Clientes</h3>
            <a href="<?= e(page_url('como-pagar')) ?>">Pagar tu crédito</a>
            <a href="<?= e(page_url('renovar')) ?>">Renovar crédito</a>
            <a href="<?= e(page_url('ingresar')) ?>">Mi cuenta</a>
        </div>
        <div>
            <h3>Atención</h3>
            <p>Lunes a viernes: 8 AM a 6 PM</p>
            <p>Sábados: 8 AM a 12 PM</p>
            <a class="whatsapp-link" href="https://wa.me/573001112233" aria-label="Contactar a EasyFund por WhatsApp">
                <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3a12.8 12.8 0 0 0-11 19.4L3.7 29l6.8-1.8A12.8 12.8 0 1 0 16 3Zm0 2.4a10.4 10.4 0 0 1 0 20.8 10.3 10.3 0 0 1-5.1-1.4l-.5-.3-3.2.9.8-3.1-.3-.5A10.4 10.4 0 0 1 16 5.4Zm-4 5.3c-.3 0-.7.1-1 .5-.4.4-1.3 1.3-1.3 3.1s1.3 3.6 1.5 3.9c.2.2 2.5 4 6.2 5.4 3.1 1.2 3.7.8 4.4.7.7-.1 2.1-.9 2.4-1.7.3-.8.3-1.5.2-1.7-.1-.2-.3-.3-.7-.5l-2.2-1.1c-.3-.1-.6-.2-.8.2l-1 1.2c-.2.2-.4.3-.8.1-.4-.2-1.5-.5-2.8-1.7-1-1-1.8-2.1-2-2.5-.2-.3 0-.5.2-.7l.5-.6c.2-.2.2-.4.3-.6.1-.2.1-.4 0-.6l-1-2.4c-.3-.7-.6-.7-.9-.7H12Z"/></svg>
                <span>WhatsApp EasyFund</span>
            </a>
        </div>
    </div>
    <div class="legal-note">
        <a class="sic-link" href="https://www.sic.gov.co/" target="_blank" rel="noopener noreferrer" aria-label="Visitar sitio web de la Superintendencia de Industria y Comercio">
            <span>Información al consumidor</span>
            <img src="<?= e(url_path('assets/img/logo-sic.svg')) ?>" alt="Superintendencia de Industria y Comercio">
        </a>
        <div class="legal-copy">
            <p>Los desembolsos se realizan en horario de lunes a viernes de 8:00 a.m. a 2:45 p.m., de acuerdo con los ciclos interbancarios de ACH. En todos los casos se excluyen los días feriados. APR/TAE máximo: 28,79%.</p>
            <p>Ejemplo representativo: para un crédito o préstamo de libre inversión por un monto de desembolso neto de COP $2.000.000, con score crediticio evaluado por Datacrédito - Experian, la tasa de interés efectiva anual APR (EA) es 12,28% y la T.M.V. es 0,97%, pagadero en 6 cuotas fijas cada 30 días de COP $352.846. El valor total financiado incluye fianza por cuenta y orden del fondo de garantía por COP $160.000 con IVA del 19% incluido. Valor total del préstamo a devolver a EasyFund: COP $2.117.076. Los plazos disponibles van desde 30 hasta 180 días.</p>
        </div>
    </div>
    <div class="footer-disclaimer">
        <p>EASYFUND SAS, NIT: 902074007-0 Edificio Capri Calle 61 No. 56 61 MEDELLÍN, ANTIOQUIA, COLOMBIA Copyright 2026 - Prohibida su reproducción total o parcial, así como su traducción a cualquier idioma sin autorización expresa de EasyFund.</p>
        <p>El uso de este sitio web implica la aceptación de los Términos y Condiciones, así como la Política de Privacidad de EasyFund. Horarios de atención: Lunes a Viernes de 8 am a 6 pm y Sábados de 8am a 12 pm. No aplica para días festivos.</p>
    </div>
</footer>
<script src="<?= e(url_path('assets/js/app.js?v=20260714-1')) ?>"></script>
</body>
</html>
