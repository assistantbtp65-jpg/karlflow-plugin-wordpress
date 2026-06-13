$ErrorActionPreference = "Stop"

$root = Split-Path -Parent $PSScriptRoot
$pluginFile = Join-Path $root "karlflow-widget.php"
$readmeFile = Join-Path $root "readme.txt"

if (-not (Test-Path -LiteralPath $pluginFile)) {
    throw "Missing karlflow-widget.php"
}

if (-not (Test-Path -LiteralPath $readmeFile)) {
    throw "Missing readme.txt"
}

$plugin = Get-Content -LiteralPath $pluginFile -Raw
$readme = Get-Content -LiteralPath $readmeFile -Raw

$requiredPluginSnippets = @(
    "Plugin Name: Karlflow Widget",
    "Text Domain: karlflow-widget",
    "define('KARLFLOW_WIDGET_DEFAULT_BASE_URL', 'https://www.karlflow.fr');",
    "define('KARLFLOW_WIDGET_VERSION', '0.3.1');",
    "add_action('wp_enqueue_scripts', 'karlflow_widget_enqueue_script');"
)

foreach ($snippet in $requiredPluginSnippets) {
    if (-not $plugin.Contains($snippet)) {
        throw "Plugin file is missing expected snippet: $snippet"
    }
}

$requiredReadmeSnippets = @(
    "Stable tag: 0.3.1",
    "= Service externe =",
    "https://www.karlflow.fr/widget/chatbot.js",
    "https://www.karlflow.fr/cgv",
    "https://www.karlflow.fr/politique-confidentialite"
)

foreach ($snippet in $requiredReadmeSnippets) {
    if (-not $readme.Contains($snippet)) {
        throw "readme.txt is missing expected snippet: $snippet"
    }
}

if ($plugin.Contains("https://app.karlflow.fr") -or $readme.Contains("https://app.karlflow.fr")) {
    throw "Plugin package must not reference https://app.karlflow.fr"
}

Write-Host "Karlflow WordPress plugin verification passed."
