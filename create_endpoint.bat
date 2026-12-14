@echo off
setlocal EnableExtensions
cd /d "%~dp0"

set "TARGET_NAME=%~1"
set "CUSTOM_PATH=%~2"

if not defined TARGET_NAME set /p "TARGET_NAME=Controller veya kaynak adi (orn: GradeController veya Api/GradeController): "
if not defined TARGET_NAME (
    echo [HATA] Controller veya kaynak adi girilmedi.
    exit /b 1
)

if not defined CUSTOM_PATH set /p "CUSTOM_PATH=Ek klasor/path (opsiyonel, orn: Api veya Api/v1): "

where php >nul 2>nul
if errorlevel 1 (
    echo [HATA] PHP bulunamadi. PHP'yi PATH degiskenine ekleyin.
    exit /b 1
)

set "TMP_PHP=%TEMP%\gen_api_crud_%RANDOM%_%RANDOM%.php"
set "MARKER_LINE="
for /f "tokens=1 delims=:" %%N in ('findstr /n /b /c:":__PHP_CODE__" "%~f0"') do set "MARKER_LINE=%%N"

if not defined MARKER_LINE (
    echo [HATA] Gomme PHP kodu bulunamadi.
    exit /b 1
)

more +%MARKER_LINE% "%~f0" > "%TMP_PHP%"
if errorlevel 1 (
    echo [HATA] Gecici PHP dosyasi olusturulamadi.
    del "%TMP_PHP%" >nul 2>nul
    exit /b 1
)

php -l "%TMP_PHP%" >nul
if errorlevel 1 (
    echo [HATA] Generator PHP kodunda sozdizimi hatasi var.
    php -l "%TMP_PHP%"
    del "%TMP_PHP%" >nul 2>nul
    exit /b 1
)

php "%TMP_PHP%" "%TARGET_NAME%" "%CUSTOM_PATH%"
set "EXIT_CODE=%ERRORLEVEL%"
del "%TMP_PHP%" >nul 2>nul
exit /b %EXIT_CODE%

:__PHP_CODE__
<?php
declare(strict_types=1);

$rawName = str_replace('\\', '/', trim($argv[1] ?? '', " \t\n\r\0\x0B/\\"));
$rawPath = str_replace('\\', '/', trim($argv[2] ?? '', " \t\n\r\0\x0B/\\"));

if ($rawName === '') {
    fwrite(STDERR, "[HATA] Gecersiz kaynak adi.\n");
    exit(1);
}

function normalizeSegments(string $value): array
{
    $segments = array_values(array_filter(explode('/', $value), static fn($v) => $v !== ''));
    foreach ($segments as $segment) {
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_-]*$/', $segment)) {
            fwrite(STDERR, "[HATA] Gecersiz klasor veya kaynak parcasi: {$segment}\n");
            exit(1);
        }
    }
    return $segments;
}

function studly(string $value): string
{
    $value = str_replace(['-', '_'], ' ', $value);
    return str_replace(' ', '', ucwords($value));
}

function singular(string $word): string
{
    $lower = strtolower($word);

    if (preg_match('/[^aeiou]ies$/', $lower)) {
        return substr($word, 0, -3) . 'y';
    }
    if (preg_match('/(ches|shes|xes|zes)$/', $lower)) {
        return substr($word, 0, -2);
    }
    if (preg_match('/(sses)$/', $lower)) {
        return substr($word, 0, -2);
    }
    if (preg_match('/s$/', $lower) && !preg_match('/(ss|us|is)$/', $lower)) {
        return substr($word, 0, -1);
    }
    return $word;
}

function plural(string $word): string
{
    $lower = strtolower($word);
    if (preg_match('/[^aeiou]y$/', $lower)) {
        return substr($word, 0, -1) . 'ies';
    }
    if (preg_match('/(s|x|z|ch|sh)$/', $lower)) {
        return $word . 'es';
    }
    return $word . 's';
}

function snake(string $value): string
{
    $value = preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $value);
    return strtolower((string) $value);
}

function writeFile(string $path, string $contents): void
{
    $directory = dirname($path);

    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException("Klasor olusturulamadi: {$directory}");
    }

    if (file_exists($path)) {
        echo "[ATLANDI] Zaten var: {$path}\n";
        return;
    }

    if (file_put_contents($path, $contents, LOCK_EX) === false) {
        throw new RuntimeException("Dosya yazilamadi: {$path}");
    }

    echo "[OLUSTURULDU] {$path}\n";
}

try {
    $nameParts = normalizeSegments($rawName);
    $last = array_pop($nameParts);
    $last = preg_replace('/Controller$/i', '', $last);

    if ($last === '') {
        throw new RuntimeException("Kaynak adi bos olamaz.");
    }

    $baseName = studly(singular($last));
    if (!preg_match('/^[A-Z][A-Za-z0-9]*$/', $baseName)) {
        throw new RuntimeException("Gecersiz sinif adi: {$baseName}");
    }

    $pathSegments = array_merge(normalizeSegments($rawPath), $nameParts);
    $pathSegments = array_map('studly', $pathSegments);

    $subPath = implode('/', $pathSegments);
    $subNs = implode('\\', $pathSegments);

    $modelClass = $baseName;
    $controllerClass = $baseName . 'Controller';
    $serviceClass = $baseName . 'Service';
    $resourceClass = $baseName . 'Resource';
    $collectionClass = $baseName . 'Collection';
    $factoryClass = $baseName . 'Factory';

    $modelNs = 'App\\Models' . ($subNs !== '' ? '\\' . $subNs : '');
    $controllerNs = 'App\\Http\\Controllers' . ($subNs !== '' ? '\\' . $subNs : '');
    $serviceNs = 'App\\Services' . ($subNs !== '' ? '\\' . $subNs : '');
    $requestNs = 'App\\Http\\Requests' . ($subNs !== '' ? '\\' . $subNs : '') . '\\' . $baseName;
    $resourceNs = 'App\\Http\\Resources' . ($subNs !== '' ? '\\' . $subNs : '') . '\\' . $baseName;
    $factoryNs = 'Database\\Factories' . ($subNs !== '' ? '\\' . $subNs : '');

    $modelDir = 'app/Models' . ($subPath !== '' ? '/' . $subPath : '');
    $controllerDir = 'app/Http/Controllers' . ($subPath !== '' ? '/' . $subPath : '');
    $serviceDir = 'app/Services' . ($subPath !== '' ? '/' . $subPath : '');
    $requestDir = 'app/Http/Requests' . ($subPath !== '' ? '/' . $subPath : '') . '/' . $baseName;
    $resourceDir = 'app/Http/Resources' . ($subPath !== '' ? '/' . $subPath : '') . '/' . $baseName;
    $factoryDir = 'database/factories' . ($subPath !== '' ? '/' . $subPath : '');

    $table = snake(plural($baseName));
    $variable = lcfirst($baseName);
    $serviceVariable = lcfirst($serviceClass);

    $modelCode = <<<PHP
<?php

namespace {$modelNs};

use {$factoryNs}\\{$factoryClass};
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class {$modelClass} extends Model
{
    use HasFactory;

    protected \$table = '{$table}';

    protected \$fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): {$factoryClass}
    {
        return {$factoryClass}::new();
    }
}

PHP;

    $factoryCode = <<<PHP
<?php

namespace {$factoryNs};

use {$modelNs}\\{$modelClass};
use Illuminate\\Database\\Eloquent\\Factories\\Factory;

class {$factoryClass} extends Factory
{
    protected \$model = {$modelClass}::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'content' => fake()->paragraph(),
        ];
    }
}

PHP;

    $migrationCode = <<<PHP
<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{$table}', function (Blueprint \$table) {
            \$table->id();
            \$table->string('title');
            \$table->text('content')->nullable();
            \$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{$table}');
    }
};

PHP;

    writeFile("{$modelDir}/{$modelClass}.php", $modelCode);
    writeFile("{$factoryDir}/{$factoryClass}.php", $factoryCode);

    $migrationName = date('Y_m_d_His') . "_create_{$table}_table.php";
    writeFile("database/migrations/{$migrationName}", $migrationCode);

    $requestDefinitions = [
        'Index' => "            // Query filtrelerini buraya ekleyebilirsiniz",
        'Show' => "            // Gerekirse parametre kurallarini buraya ekleyebilirsiniz",
        'Store' => "            'title' => ['required', 'string', 'max:255'],\n            'content' => ['nullable', 'string'],",
        'Update' => "            'title' => ['sometimes', 'required', 'string', 'max:255'],\n            'content' => ['sometimes', 'nullable', 'string'],",
        'Destroy' => "            // Silme islemi icin ek kurala ihtiyac yok",
    ];

    foreach ($requestDefinitions as $action => $rules) {
        $class = $action . $baseName . 'Request';
        $requestCode = <<<PHP
<?php

namespace {$requestNs};

use Illuminate\\Foundation\\Http\\FormRequest;

class {$class} extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
{$rules}
        ];
    }
}

PHP;
        writeFile("{$requestDir}/{$class}.php", $requestCode);
    }

    $resourceCode = <<<PHP
<?php

namespace {$resourceNs};

use Illuminate\\Http\\Request;
use Illuminate\\Http\\Resources\\Json\\JsonResource;

class {$resourceClass} extends JsonResource
{
    public function toArray(Request \$request): array
    {
        return [
            'id' => \$this->id,
            'title' => \$this->title,
            'content' => \$this->content,
            'created_at' => \$this->created_at?->toISOString(),
            'updated_at' => \$this->updated_at?->toISOString(),
        ];
    }
}

PHP;
    writeFile("{$resourceDir}/{$resourceClass}.php", $resourceCode);

    $collectionCode = <<<PHP
<?php

namespace {$resourceNs};

use Illuminate\\Http\\Request;
use Illuminate\\Http\\Resources\\Json\\ResourceCollection;

class {$collectionClass} extends ResourceCollection
{
    public \$collects = {$resourceClass}::class;

    public function toArray(Request \$request): array
    {
        return \$this->collection->toArray();
    }
}

PHP;
    writeFile("{$resourceDir}/{$collectionClass}.php", $collectionCode);

    $serviceCode = <<<PHP
<?php

namespace {$serviceNs};

use {$modelNs}\\{$modelClass};
use Illuminate\\Contracts\\Pagination\\LengthAwarePaginator;

class {$serviceClass}
{
    public function paginate(int \$perPage = 15): LengthAwarePaginator
    {
        return {$modelClass}::query()->latest()->paginate(\$perPage);
    }

    public function find({$modelClass} \${$variable}): {$modelClass}
    {
        return \${$variable};
    }

    public function create(array \$data): {$modelClass}
    {
        return {$modelClass}::query()->create(\$data);
    }

    public function update({$modelClass} \${$variable}, array \$data): {$modelClass}
    {
        \${$variable}->update(\$data);

        return \${$variable}->fresh();
    }

    public function delete({$modelClass} \${$variable}): void
    {
        \${$variable}->delete();
    }
}

PHP;
    writeFile("{$serviceDir}/{$serviceClass}.php", $serviceCode);

    $controllerCode = <<<PHP
<?php

namespace {$controllerNs};

use App\\Http\\Controllers\\Controller;
use {$modelNs}\\{$modelClass};
use {$requestNs}\\Destroy{$baseName}Request;
use {$requestNs}\\Index{$baseName}Request;
use {$requestNs}\\Show{$baseName}Request;
use {$requestNs}\\Store{$baseName}Request;
use {$requestNs}\\Update{$baseName}Request;
use {$resourceNs}\\{$collectionClass};
use {$resourceNs}\\{$resourceClass};
use {$serviceNs}\\{$serviceClass};
use Illuminate\\Http\\JsonResponse;

class {$controllerClass} extends Controller
{
    public function __construct(protected {$serviceClass} \${$serviceVariable})
    {
    }

    public function index(Index{$baseName}Request \$request): {$collectionClass}
    {
        \$perPage = max(1, min(100, (int) \$request->integer('per_page', 15)));
        \$items = \$this->{$serviceVariable}->paginate(\$perPage);

        return new {$collectionClass}(\$items);
    }

    public function store(Store{$baseName}Request \$request): JsonResponse
    {
        \${$variable} = \$this->{$serviceVariable}->create(\$request->validated());

        return (new {$resourceClass}(\${$variable}))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Show{$baseName}Request \$request, {$modelClass} \${$variable}): {$resourceClass}
    {
        return new {$resourceClass}(\$this->{$serviceVariable}->find(\${$variable}));
    }

    public function update(Update{$baseName}Request \$request, {$modelClass} \${$variable}): {$resourceClass}
    {
        \$updated = \$this->{$serviceVariable}->update(\${$variable}, \$request->validated());

        return new {$resourceClass}(\$updated);
    }

    public function destroy(Destroy{$baseName}Request \$request, {$modelClass} \${$variable}): JsonResponse
    {
        \$this->{$serviceVariable}->delete(\${$variable});

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}

PHP;
    writeFile("{$controllerDir}/{$controllerClass}.php", $controllerCode);

    $routeResource = strtolower(plural($baseName));
    $routePrefix = $subPath !== '' ? strtolower(str_replace('/', '.', $subPath)) . '.' : '';
    $routeUri = ($subPath !== '' ? strtolower($subPath) . '/' : '') . $routeResource;
    $routeName = $routePrefix . $routeResource;

    echo "\n[OK] CRUD dosyalari olusturuldu.\n";
    echo "routes/api.php dosyasina eklenecek satir:\n\n";
    echo "use {$controllerNs}\\{$controllerClass};\n";
    echo "Route::apiResource('{$routeUri}', {$controllerClass}::class)->names('{$routeName}');\n";
    echo "\nNot: Laravel proje kok dizininde calistirin. Var olan dosyalarin uzerine yazilmaz.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "[HATA] " . $exception->getMessage() . "\n");
    exit(1);
}