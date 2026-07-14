<?php
$pageTitle = 'Ingresa a tu cuenta';
require __DIR__ . '/../partials/header.php';
?>
<section class="page-hero compact">
    <p class="eyebrow">Clientes EasyFund</p>
    <h1>Ingresa a tu cuenta</h1>
    <p>Consulta tus cuotas, paga en línea, revisa renovaciones y actualiza tus datos.</p>
</section>
<section class="login-layout">
    <form class="login-card">
        <label>Correo electrónico<input type="email" placeholder="tu@email.com"></label>
        <label>Contraseña<input type="password" placeholder="********"></label>
        <button class="btn btn-primary btn-block" type="button">Ingresar</button>
        <a href="#">¿No puedes ingresar?</a>
    </form>
    <div class="support-card">
        <h2>¿Primera vez en EasyFund?</h2>
        <p>Simula tu crédito, completa la solicitud y crea tu usuario durante el proceso.</p>
        <a class="btn btn-secondary" href="<?= e(page_url('inicio', 'simulador')) ?>">Simular crédito</a>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
