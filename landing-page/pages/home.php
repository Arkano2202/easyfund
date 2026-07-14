<?php
$pageTitle = 'Préstamos en línea sin filas ni papeleo';
require __DIR__ . '/../partials/header.php';
$rateSettings = easyfund_rate_settings();
$initialAmount = 500000;
$initialPayment = $initialAmount * (1 + ($rateSettings['monthly_rate'] / 100));
?>
<section class="hero" id="inicio">
    <div class="hero-content">
        <p class="eyebrow">Crédito online 100% digital</p>
        <h1>Préstamos en línea sin filas ni papeleo</h1>
        <p class="hero-copy">En EasyFund te ayudamos a solicitar dinero rápido, con cuotas claras y un proceso diseñado para completarse desde tu celular.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#simulador">Simula tu préstamo</a>
            <a class="btn btn-ghost" href="<?= e(page_url('solicitud')) ?>">Solicita ahora</a>
        </div>
        <div class="hero-badges">
            <span>Desde $500.000</span>
            <span>Hasta $2.000.000</span>
            <span>1 a 6 cuotas</span>
        </div>
    </div>
    <aside class="simulator" id="simulador" aria-label="Simulador de crédito EasyFund" data-monthly-rate="<?= e((string) $rateSettings['monthly_rate']) ?>">
        <div class="simulator-header">
            <span>Simulador</span>
            <strong>Tu cuota estimada</strong>
        </div>
        <label for="amount">¿Cuánto dinero quieres recibir?</label>
        <output id="amountOutput">$ 500.000</output>
        <input id="amount" type="range" min="500000" max="2000000" step="50000" value="500000">
        <div class="range-labels"><span>$500.000</span><span>$2.000.000</span></div>

        <label>¿En cuántas cuotas?</label>
        <div class="installments" data-installments>
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <button type="button" class="<?= $i === 1 ? 'active' : '' ?>" data-term="<?= $i ?>"><?= $i ?></button>
            <?php endfor; ?>
        </div>

        <div class="quote-box">
            <div><span>Tasa estimada</span><strong id="rateOutput"><?= e(number_format($rateSettings['monthly_rate'], 2, '.', '')) ?>% M.V.</strong></div>
            <div><span>Valor cuota</span><strong id="paymentOutput"><?= e(money_cop($initialPayment)) ?></strong></div>
        </div>
        <p class="hint rate-note">Tasa porcentaje <?= e(number_format($rateSettings['applied_ea'], 2, ',', '.')) ?>% E.A.</p>
        <button class="plan-button" type="button" data-plan-open>Plan de pago</button>
        <a class="btn btn-primary btn-block" id="applyLink" href="<?= e(page_url('solicitud')) ?>">Quiero mi crédito</a>
    </aside>
</section>

<section class="section" id="beneficios">
    <div class="section-heading">
        <p class="eyebrow">Más que un préstamo</p>
        <h2>Beneficios de solicitar tu crédito con EasyFund</h2>
    </div>
    <div class="benefit-grid">
        <?php foreach ($benefits as $benefit): ?>
            <button class="benefit-card" type="button" data-benefit-card aria-expanded="false">
                <span class="benefit-icon benefit-icon-<?= e($benefit['icon']) ?>" aria-hidden="true">
                    <?php if ($benefit['icon'] === 'support'): ?>
                        <svg viewBox="0 0 64 64"><path d="M18 35v-7a14 14 0 0 1 28 0v7M18 35h-4a4 4 0 0 1-4-4v-3a4 4 0 0 1 4-4h4v11Zm28 0h4a4 4 0 0 0 4-4v-3a4 4 0 0 0-4-4h-4v11ZM28 48h8m-2-8c-2 4-5 6-10 6"/></svg>
                    <?php elseif ($benefit['icon'] === 'digital'): ?>
                        <svg viewBox="0 0 64 64"><path d="M22 8h20a5 5 0 0 1 5 5v38a5 5 0 0 1-5 5H22a5 5 0 0 1-5-5V13a5 5 0 0 1 5-5Zm8 40h4M25 18h14M24 29h16M24 37h10"/></svg>
                    <?php elseif ($benefit['icon'] === 'transfer'): ?>
                        <svg viewBox="0 0 64 64"><path d="M10 20h32m-8-8 8 8-8 8M54 44H22m8-8-8 8 8 8M14 38c0-8 6-14 14-14m8 16c8 0 14-6 14-14"/></svg>
                    <?php elseif ($benefit['icon'] === 'clarity'): ?>
                        <svg viewBox="0 0 64 64"><path d="M16 10h26l8 8v36H16V10Zm25 0v10h9M24 28h18M24 36h18M24 44h10"/></svg>
                    <?php elseif ($benefit['icon'] === 'score'): ?>
                        <svg viewBox="0 0 64 64"><path d="M12 48a20 20 0 0 1 40 0H12Zm20-6 12-16M20 48v-5m24 5v-5M18 29l4 4m24-4-4 4M32 24v6"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 64 64"><path d="M48 22a18 18 0 1 0 4 20M48 22h-9m9 0v-9M16 42a18 18 0 0 0 30 0M24 32h16M32 24v16"/></svg>
                    <?php endif; ?>
                </span>
                <h3><?= e($benefit['title']) ?></h3>
                <p><?= e($benefit['text']) ?></p>
                <span class="benefit-detail"><?= e($benefit['detail']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<section class="split-section">
    <div>
        <p class="eyebrow">Dinero para tus planes</p>
        <h2>Tu aliado financiero para resolver imprevistos</h2>
        <p>EasyFund está pensado para emergencias, gastos personales, educación, hogar o capital de trabajo pequeño. La clave es que sepas cuánto pagarás antes de aceptar.</p>
        <a class="btn btn-secondary" href="<?= e(page_url('solicitud')) ?>">Iniciar solicitud</a>
    </div>
    <div class="stats-panel">
        <div><strong>24/7</strong><span>Simulación disponible</span></div>
        <div><strong>100%</strong><span>Solicitud digital</span></div>
        <div><strong>6</strong><span>Cuotas máximas iniciales</span></div>
    </div>
</section>

<section class="about-section" id="quienes-somos">
    <div class="about-copy">
        <p class="eyebrow">Quiénes somos</p>
        <h2>Transparencia que genera confianza</h2>
        <p>EasyFund nace para transformar la forma en que las personas acceden a soluciones financieras. Creemos que solicitar un crédito no debería ser un proceso complejo, lento o lleno de incertidumbre.</p>
        <p>Nuestra marca representa cercanía, innovación y confianza: una alternativa de financiamiento ágil, transparente y humana para quienes necesitan una respuesta oportuna.</p>
        <div class="about-actions">
            <button class="btn btn-primary" type="button" data-brandbook-open>Leer brandbook</button>
            <a class="btn btn-ghost-dark" href="#requisitos">Ver requisitos</a>
        </div>
    </div>
    <div class="about-panel">
        <div class="about-logo-card">
            <img src="<?= e(url_path('assets/img/LogoColor-web.png')) ?>" alt="EasyFund">
        </div>
        <div class="about-values">
            <button class="about-value-card" type="button" data-about-value aria-expanded="false">
                <strong>Transparencia</strong>
                <span>Comunicación clara para decidir con confianza.</span>
            </button>
            <button class="about-value-card" type="button" data-about-value aria-expanded="false">
                <strong>Seguridad</strong>
                <span>Protección de información y recursos.</span>
            </button>
            <button class="about-value-card" type="button" data-about-value aria-expanded="false">
                <strong>Agilidad</strong>
                <span>Procesos simples cuando más se necesitan.</span>
            </button>
            <button class="about-value-card" type="button" data-about-value aria-expanded="false">
                <strong>Responsabilidad</strong>
                <span>Integridad y compromiso en cada decisión.</span>
            </button>
        </div>
    </div>
</section>

<section class="section muted" id="requisitos">
    <div class="section-heading">
        <p class="eyebrow">Antes de empezar</p>
        <h2>Requisitos para pedir tu préstamo en línea</h2>
    </div>
    <div class="requirement-list">
        <?php foreach ($requirements as $index => $requirement): ?>
            <button class="requirement-item" type="button" data-requirement-card aria-expanded="false">
                <span class="requirement-number"><?= $index + 1 ?></span>
                <span class="requirement-icon requirement-icon-<?= e($requirement['icon']) ?>" aria-hidden="true">
                    <?php if ($requirement['icon'] === 'person'): ?>
                        <svg viewBox="0 0 64 64"><path d="M24 24a8 8 0 1 0-8-8 8 8 0 0 0 8 8Zm16 0a8 8 0 1 0-8-8 8 8 0 0 0 8 8ZM11 52V39a11 11 0 0 1 22 0v13M31 40h16M42 35l7 5-7 5M35 52V39a11 11 0 0 1 18-8"/></svg>
                    <?php elseif ($requirement['icon'] === 'id'): ?>
                        <svg viewBox="0 0 64 64"><path d="M12 18h40a4 4 0 0 1 4 4v28a4 4 0 0 1-4 4H12a4 4 0 0 1-4-4V22a4 4 0 0 1 4-4Zm12 0v-6h16v6M18 43c2-6 14-6 16 0M26 34a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm16-4h8m-8 9h8"/></svg>
                    <?php elseif ($requirement['icon'] === 'bank'): ?>
                        <svg viewBox="0 0 64 64"><path d="M8 26h48L32 12 8 26Zm6 0v24m12-24v24m12-24v24m12-24v24M9 50h46M6 56h52"/></svg>
                    <?php elseif ($requirement['icon'] === 'phone'): ?>
                        <svg viewBox="0 0 64 64"><path d="M23 8h18a5 5 0 0 1 5 5v38a5 5 0 0 1-5 5H23a5 5 0 0 1-5-5V13a5 5 0 0 1 5-5Zm5 8h8m-4 32h.1M46 34l8 7-8 7"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 64 64"><path d="M12 44c8-14 17-18 29-15l11 3M12 44l10 8c11-2 20-6 30-17M16 25h14m-7-7v14m28-11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    <?php endif; ?>
                </span>
                <span class="requirement-title"><?= e($requirement['title']) ?></span>
                <span class="requirement-text"><?= e($requirement['text']) ?></span>
                <span class="requirement-detail"><?= e($requirement['detail']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <p class="eyebrow">Proceso simple</p>
        <h2>Cómo solicitar tu préstamo en minutos</h2>
    </div>
    <div class="steps">
        <?php foreach ($steps as $index => $step): ?>
            <button class="step-card" type="button" data-step-card aria-expanded="false">
                <span class="step-number"><?= $index + 1 ?></span>
                <span class="step-icon step-icon-<?= e($step['icon']) ?>" aria-hidden="true">
                    <?php if ($step['icon'] === 'calculator'): ?>
                        <svg viewBox="0 0 64 64"><path d="M18 8h28a4 4 0 0 1 4 4v40a4 4 0 0 1-4 4H18a4 4 0 0 1-4-4V12a4 4 0 0 1 4-4Zm6 10h16M24 30h.1M32 30h.1M40 30h.1M24 40h.1M32 40h.1M40 40h.1M24 49h16"/></svg>
                    <?php elseif ($step['icon'] === 'form'): ?>
                        <svg viewBox="0 0 64 64"><path d="M16 10h25l7 7v37H16V10Zm24 0v9h8M24 28h17M24 36h17M24 44h10M14 24l-6 6 6 6"/></svg>
                    <?php elseif ($step['icon'] === 'shield'): ?>
                        <svg viewBox="0 0 64 64"><path d="M32 8 50 16v14c0 12-7 21-18 26-11-5-18-14-18-26V16l18-8Zm-8 24 6 6 12-14"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 64 64"><path d="M12 22h40a4 4 0 0 1 4 4v22a4 4 0 0 1-4 4H12a4 4 0 0 1-4-4V26a4 4 0 0 1 4-4Zm0 8h44M42 40h6M17 22l8-10h18l8 10"/></svg>
                    <?php endif; ?>
                </span>
                <h3><?= e($step['title']) ?></h3>
                <p><?= e($step['text']) ?></p>
                <span class="step-detail"><?= e($step['detail']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<section class="section testimonials">
    <div class="section-heading">
        <p class="eyebrow">Confianza</p>
        <h2>Historias de clientes EasyFund</h2>
        <p class="section-intro">Opiniones ficticias de referencia para esta versión inicial. Cuando EasyFund tenga perfil verificado, conectaremos reseñas reales.</p>
    </div>
    <div class="testimonial-controls" aria-label="Filtrar testimonios">
        <button class="active" type="button" data-testimonial-filter="all">Todas</button>
        <button type="button" data-testimonial-filter="5">5 estrellas</button>
        <button type="button" data-testimonial-filter="4">4+ estrellas</button>
    </div>
    <div class="testimonial-carousel" data-testimonial-carousel>
        <button class="carousel-arrow" type="button" data-testimonial-prev aria-label="Testimonio anterior">‹</button>
        <div class="testimonial-viewport">
            <div class="testimonial-grid" data-testimonial-track>
                <?php foreach ($testimonials as $testimonial): ?>
                    <figure class="testimonial-card" data-testimonial-card data-rating="<?= e((string) $testimonial['rating']) ?>">
                        <button type="button" class="testimonial-button" aria-expanded="false">
                            <img src="<?= e(url_path($testimonial['photo'])) ?>" alt="Retrato ilustrado de <?= e($testimonial['name']) ?>">
                            <span class="testimonial-meta">
                                <strong><?= e($testimonial['name']) ?></strong>
                                <small><?= e($testimonial['city']) ?></small>
                            </span>
                            <span class="stars" aria-label="<?= e((string) $testimonial['rating']) ?> de 5 estrellas">
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <span class="<?= $testimonial['rating'] >= $star ? 'filled' : ($testimonial['rating'] > $star - 1 ? 'half' : '') ?>">★</span>
                                <?php endfor; ?>
                            </span>
                        </button>
                        <blockquote><?= e($testimonial['text']) ?></blockquote>
                        <figcaption><?= e($testimonial['rating']) ?> / 5</figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
        <button class="carousel-arrow" type="button" data-testimonial-next aria-label="Siguiente testimonio">›</button>
        <div class="carousel-dots" data-testimonial-dots aria-label="Seleccionar testimonio"></div>
    </div>
</section>

<section class="section faq" id="preguntas">
    <div class="section-heading">
        <p class="eyebrow">Preguntas frecuentes</p>
        <h2>Lo que debes saber antes de solicitar</h2>
    </div>
    <div class="faq-list">
        <?php foreach ($faqs as $index => $faq): ?>
            <details <?= $index === 0 ? 'open' : '' ?>>
                <summary>
                    <span class="faq-number"><?= $index + 1 ?></span>
                    <span><?= e($faq['q']) ?></span>
                    <span class="faq-toggle" aria-hidden="true"></span>
                </summary>
                <p><?= e($faq['a']) ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>

<div class="plan-modal" data-plan-modal hidden>
    <div class="plan-dialog">
        <button type="button" class="modal-close" data-plan-close aria-label="Cerrar">x</button>
        <h2>Plan de pago estimado</h2>
        <p>Esta proyección es informativa. El contrato final puede incluir seguros, garantías, impuestos u otros costos autorizados.</p>
        <table>
            <thead><tr><th>Cuota</th><th>Capital</th><th>Interés</th><th>Total</th></tr></thead>
            <tbody data-plan-body></tbody>
        </table>
    </div>
</div>
<div class="brandbook-modal" data-brandbook-modal hidden>
    <div class="brandbook-dialog">
        <div class="brandbook-topbar">
            <div>
                <strong>Brandbook EasyFund</strong>
                <span data-brandbook-counter>Página 1 de 3</span>
            </div>
            <button type="button" class="modal-close" data-brandbook-close aria-label="Cerrar">x</button>
        </div>
        <div class="brandbook-stage">
            <button class="brandbook-arrow" type="button" data-brandbook-prev aria-label="Página anterior">‹</button>
            <div class="brandbook-page-shell">
                <img data-brandbook-page src="<?= e(url_path('assets/img/brandbook/page-08.jpg')) ?>" alt="Página 1 del brandbook EasyFund">
            </div>
            <button class="brandbook-arrow" type="button" data-brandbook-next aria-label="Página siguiente">›</button>
        </div>
        <div class="brandbook-progress" aria-hidden="true"><span data-brandbook-progress></span></div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
