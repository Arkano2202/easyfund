<?php
$pageTitle = 'Cómo pagar tu crédito';
require __DIR__ . '/../partials/header.php';
?>
<section class="page-hero compact">
    <p class="eyebrow">Pagos EasyFund</p>
    <h1>Paga tu crédito de forma simple</h1>
    <p>Elige el medio que mejor se ajuste a ti y mantén tu historial al día.</p>
</section>
<section class="payment-grid">
    <article>
        <span class="tag">Recomendado</span>
        <h2>Pago en línea</h2>
        <p>Ingresa a tu cuenta, selecciona tu obligación y paga con transferencia o PSE cuando activemos el recaudo.</p>
        <a class="btn btn-primary" href="<?= e(page_url('ingresar')) ?>">Pagar ahora</a>
    </article>
    <article>
        <h2>Pago por WhatsApp</h2>
        <p>Solicita los datos de pago a un asesor y recibe acompañamiento personalizado.</p>
        <a class="btn btn-secondary" href="https://wa.me/573001112233">Escribir a WhatsApp</a>
    </article>
    <article>
        <h2>Puntos aliados</h2>
        <p>La integración con puntos físicos quedará preparada para convenios de recaudo futuros.</p>
        <a class="btn btn-ghost-dark" href="<?= e(page_url('ingresar')) ?>">Ver opciones</a>
    </article>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
