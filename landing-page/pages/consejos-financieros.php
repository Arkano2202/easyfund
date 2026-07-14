<?php
$pageTitle = 'Consejos financieros';
$active = 'consejos';
require __DIR__ . '/../partials/header.php';

/**
 * Imprime el icono SVG correspondiente a cada consejo financiero.
 */
function render_tip_icon(string $icon): void
{
    if ($icon === 'budget') {
        echo '<svg viewBox="0 0 64 64"><path d="M14 10h36v44H14V10Zm8 10h20M22 30h6m8 0h6M22 40h6m8 0h6"/></svg>';
    } elseif ($icon === 'saving') {
        echo '<svg viewBox="0 0 64 64"><path d="M16 34c0-10 8-18 20-18h8v8h4a6 6 0 0 1 6 6v11a6 6 0 0 1-6 6h-4v7H22v-7h-1a9 9 0 0 1-9-9v-2h4Zm8-18 8-8 8 8M39 30h.1"/></svg>';
    } elseif ($icon === 'choice') {
        echo '<svg viewBox="0 0 64 64"><path d="M14 16h18v18H14V16Zm18 28h18M38 20h12m-12 8h8M14 43l6 6 12-14"/></svg>';
    } elseif ($icon === 'debt') {
        echo '<svg viewBox="0 0 64 64"><path d="M10 20h44v28H10V20Zm0 9h44M20 40h12m11-4 8 8m0-8-8 8"/></svg>';
    } elseif ($icon === 'emergency') {
        echo '<svg viewBox="0 0 64 64"><path d="M32 8 52 18v15c0 12-8 20-20 25-12-5-20-13-20-25V18L32 8Zm0 15v18m-9-9h18"/></svg>';
    } elseif ($icon === 'tracking') {
        echo '<svg viewBox="0 0 64 64"><path d="M17 8h30v48H17V8Zm8 14h14M25 32h14M25 42h8M43 36l7 7 8-14"/></svg>';
    } elseif ($icon === 'education') {
        echo '<svg viewBox="0 0 64 64"><path d="M8 24 32 12l24 12-24 12L8 24Zm10 8v12c9 7 19 7 28 0V32M56 24v18"/></svg>';
    } elseif ($icon === 'compare') {
        echo '<svg viewBox="0 0 64 64"><path d="M12 14h18v36H12V14Zm22 8h18v28H34V22ZM18 24h6m16 8h6M18 40h6m16 8h6"/></svg>';
    } elseif ($icon === 'goals') {
        echo '<svg viewBox="0 0 64 64"><path d="M32 54a22 22 0 1 0-22-22 22 22 0 0 0 22 22Zm0-10a12 12 0 1 0-12-12 12 12 0 0 0 12 12Zm0-20v8l6 4"/></svg>';
    } else {
        echo '<svg viewBox="0 0 64 64"><path d="M10 50h44M16 44V28m12 16V18m12 26V32m12 12V12M12 34c12-10 22-12 31-2l9-10"/></svg>';
    }
}
?>
<section class="page-hero financial-hero">
    <p class="eyebrow">Educación financiera</p>
    <h1>Consejos financieros para tomar mejores decisiones</h1>
    <p>Ideas simples y prácticas para cuidar tu dinero, crear mejores hábitos y usar el crédito con responsabilidad.</p>
</section>

<section class="section financial-tips financial-tips-page">
    <div class="tips-showcase">
        <div class="tips-quote-card">
            <span class="tips-quote-mark" aria-hidden="true">“</span>
            <p>La libertad financiera no depende de cuánto ganas, sino de cómo administras el dinero que tienes.</p>
            <strong>Empieza hoy con pequeños cambios y tu futuro te lo agradecerá.</strong>
        </div>
        <div class="tips-visual" aria-hidden="true">
            <svg viewBox="0 0 320 240">
                <rect class="tips-visual-bg" x="22" y="28" width="276" height="184" rx="24"/>
                <path class="tips-visual-grid" d="M54 84h212M54 124h212M54 164h212M82 62v124M134 62v124M186 62v124M238 62v124"/>
                <path class="tips-visual-area" d="M56 166c29-29 52-43 78-31 28 13 47-2 70-31 17-22 38-35 63-42v104H56Z"/>
                <path class="tips-visual-line" d="M56 166c29-29 52-43 78-31 28 13 47-2 70-31 17-22 38-35 63-42"/>
                <circle class="tips-visual-dot" cx="134" cy="135" r="7"/>
                <circle class="tips-visual-dot" cx="204" cy="104" r="7"/>
                <circle class="tips-visual-dot is-final" cx="267" cy="62" r="8"/>
                <rect class="tips-visual-card" x="54" y="54" width="92" height="44" rx="12"/>
                <path class="tips-visual-card-line" d="M72 70h48M72 84h30"/>
                <circle class="tips-visual-badge" cx="246" cy="156" r="28"/>
                <path class="tips-visual-check" d="m232 157 10 10 20-25"/>
            </svg>
        </div>
    </div>

    <div class="tips-grid tips-accordion">
        <?php foreach ($financialTips as $index => $tip): ?>
            <button class="tip-card" type="button" data-tip-card aria-expanded="false">
                <span class="tip-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="tip-icon tip-icon-<?= e($tip['icon']) ?>" aria-hidden="true">
                    <?php render_tip_icon($tip['icon']); ?>
                </span>
                <h3><?= e($tip['title']) ?></h3>
                <p><?= e($tip['text']) ?></p>
            </button>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
