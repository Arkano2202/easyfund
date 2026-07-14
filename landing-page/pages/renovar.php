<?php
$pageTitle = 'Renueva tu crédito';
require __DIR__ . '/../partials/header.php';
?>
<section class="page-hero compact">
    <p class="eyebrow">Clientes con buen comportamiento</p>
    <h1>Renueva tu crédito EasyFund</h1>
    <p>Si ya eres cliente, consulta beneficios, cupo disponible y opciones de desembolso adicional.</p>
</section>
<section class="split-section">
    <div>
        <h2>Beneficios de renovar</h2>
        <p>La renovación está pensada para clientes que han pagado responsablemente y necesitan liquidez adicional sin repetir todo el proceso desde cero.</p>
        <ul class="clean-list">
            <li>Consulta de cupo disponible</li>
            <li>Menos pasos para clientes conocidos</li>
            <li>Opciones de plazo ajustadas a tu comportamiento</li>
        </ul>
        <a class="btn btn-primary" href="<?= e(page_url('ingresar')) ?>">Ingresar y renovar</a>
    </div>
    <div class="renew-panel">
        <strong>Renovación en 3 pasos</strong>
        <span>Ingresa</span>
        <span>Consulta tu oferta</span>
        <span>Firma digitalmente</span>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
