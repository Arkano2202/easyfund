<?php
$appName = 'EasyFund';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$baseUrl = $basePath === '' || $basePath === '/' ? '' : $basePath;

/**
 * Carga variables de entorno desde un archivo .env local.
 *
 * Ignora lineas vacias y comentarios, y solo registra variables que no
 * existan previamente en el entorno del servidor.
 */
function load_env_file(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");

        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

/**
 * Obtiene una variable de entorno con un valor opcional por defecto.
 */
function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

load_env_file(__DIR__ . '/.env');

$db = [
    'host' => env_value('DB_HOST'),
    'name' => env_value('DB_NAME'),
    'user' => env_value('DB_USER'),
    'pass' => env_value('DB_PASS'),
    'charset' => env_value('DB_CHARSET', 'utf8mb4'),
];

/**
 * Convierte una tasa efectiva anual a tasa mensual vencida.
 */
function annual_effective_to_monthly(float $annualRate): float
{
    return (pow(1 + ($annualRate / 100), 1 / 12) - 1) * 100;
}

/**
 * Extrae una tasa numerica desde una respuesta JSON o texto plano.
 */
function parse_reference_rate(string $payload, string $field = ''): ?float
{
    $data = json_decode($payload, true);
    if (is_array($data)) {
        $value = $data;
        foreach (array_filter(explode('.', $field)) as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) {
                $value = null;
                break;
            }
            $value = $value[$key];
        }

        if ($field !== '' && is_numeric($value)) {
            return (float) $value;
        }

        $payload = json_encode($data, JSON_UNESCAPED_UNICODE) ?: $payload;
    }

    if (preg_match('/(\d{1,3}(?:[.,]\d{1,4})?)\s*%?/', $payload, $matches)) {
        return (float) str_replace(',', '.', $matches[1]);
    }

    return null;
}

/**
 * Obtiene la tasa de referencia, la cachea 12 horas y calcula la tasa EasyFund.
 */
function easyfund_rate_settings(): array
{
    $fallbackRate = (float) env_value('REFERENCE_RATE_FALLBACK_EA', '28.79');
    $discountPoints = (float) env_value('REFERENCE_RATE_DISCOUNT_POINTS', '2');
    $ttl = max(3600, (int) env_value('REFERENCE_RATE_CACHE_TTL', '43200'));
    $sourceUrl = env_value('REFERENCE_RATE_SOURCE_URL');
    $sourceField = env_value('REFERENCE_RATE_JSON_FIELD');
    $cacheDir = dirname(__DIR__) . '/storage/cache';
    $cacheFile = $cacheDir . '/reference-rate.json';

    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0775, true);
    }

    $cached = null;
    if (is_file($cacheFile)) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached) && isset($cached['reference_ea'], $cached['updated_at']) && time() - (int) $cached['updated_at'] < $ttl) {
            $referenceRate = (float) $cached['reference_ea'];
            $appliedRate = max(0, $referenceRate - $discountPoints);

            return [
                'reference_ea' => $referenceRate,
                'applied_ea' => $appliedRate,
                'monthly_rate' => annual_effective_to_monthly($appliedRate),
                'updated_at' => (int) $cached['updated_at'],
                'source' => $cached['source'] ?? 'cache',
            ];
        }
    }

    $referenceRate = null;
    if ($sourceUrl !== '') {
        $context = stream_context_create(['http' => ['timeout' => 4]]);
        $payload = @file_get_contents($sourceUrl, false, $context);
        if (is_string($payload) && $payload !== '') {
            $referenceRate = parse_reference_rate($payload, $sourceField);
        }
    }

    if ($referenceRate === null || $referenceRate <= 0) {
        $referenceRate = isset($cached['reference_ea']) ? (float) $cached['reference_ea'] : $fallbackRate;
    }

    $cacheData = [
        'reference_ea' => $referenceRate,
        'updated_at' => time(),
        'source' => $sourceUrl !== '' ? $sourceUrl : 'fallback_env',
    ];

    @file_put_contents($cacheFile, json_encode($cacheData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    $appliedRate = max(0, $referenceRate - $discountPoints);

    return [
        'reference_ea' => $referenceRate,
        'applied_ea' => $appliedRate,
        'monthly_rate' => annual_effective_to_monthly($appliedRate),
        'updated_at' => (int) $cacheData['updated_at'],
        'source' => $cacheData['source'],
    ];
}

/**
 * Construye rutas publicas para archivos y recursos del sitio.
 *
 * Los assets viven dentro de landing-page, mientras que las paginas se
 * resuelven desde el index principal.
 */
function url_path(string $path = ''): string
{
    global $baseUrl;
    $path = ltrim($path, '/');
    if (str_starts_with($path, 'assets/')) {
        return $baseUrl . '/landing-page/' . $path;
    }
    return $baseUrl . '/' . $path;
}

/**
 * Construye URLs internas usando el enrutador central del index.
 */
function page_url(string $page = 'inicio', string $anchor = ''): string
{
    global $baseUrl;
    $url = $baseUrl . '/index.php';
    if ($page !== 'inicio') {
        $url .= '?page=' . rawurlencode($page);
    }
    if ($anchor !== '') {
        $url .= '#' . ltrim($anchor, '#');
    }
    return $url;
}

/**
 * Formatea un valor numerico como pesos colombianos.
 */
function money_cop(float|int $amount): string
{
    return '$ ' . number_format((float) $amount, 0, ',', '.');
}

/**
 * Escapa texto antes de imprimirlo en HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
