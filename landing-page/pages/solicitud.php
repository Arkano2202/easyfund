<?php
$pageTitle = 'Solicita tu crédito';
require __DIR__ . '/../partials/header.php';
$amount = isset($_GET['monto']) ? (int) $_GET['monto'] : 500000;
$term = isset($_GET['cuotas']) ? (int) $_GET['cuotas'] : 1;
?>
<section class="page-hero compact">
    <p class="eyebrow">Solicitud EasyFund</p>
    <h1>Completa tu solicitud en línea</h1>
    <p>Déjanos tus datos básicos y continuaremos con validación de identidad, información laboral y cuenta bancaria.</p>
</section>
<section class="form-shell">
    <form class="lead-form" method="post" action="#">
        <div class="form-grid">
            <label>Nombre completo<input name="nombre" required placeholder="Tu nombre"></label>
            <label>Cédula<input name="cedula" required placeholder="Número de documento"></label>
            <label>Celular<input name="celular" required placeholder="300 000 0000"></label>
            <label>Correo electrónico<input type="email" name="correo" required placeholder="tu@email.com"></label>
            <label>Monto solicitado<input name="monto" value="<?= e((string) $amount) ?>"></label>
            <label>Cuotas<input name="cuotas" value="<?= e((string) $term) ?>"></label>
            <label class="full">Actividad económica<input name="actividad" placeholder="Empleado, independiente, pensionado..."></label>
            <label class="full checkbox-row"><input type="checkbox" required> Acepto ser contactado por EasyFund para continuar la solicitud.</label>
        </div>
        <button class="btn btn-primary" type="submit">Enviar solicitud</button>
        <p class="form-note">En la siguiente etapa conectaremos este formulario con MySQL y un panel de gestión.</p>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
