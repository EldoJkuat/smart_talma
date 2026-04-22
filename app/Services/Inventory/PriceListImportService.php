<?php

namespace App\Services\Inventory;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Symfony\Component\Process\Process;
use Illuminate\Support\Str;

class PriceListImportService
{
    public function __construct(private readonly StockService $stockService)
    {
    }

    public function import(UploadedFile $file, int $branchId, ?string $sheetName = null): array
    {
        $rows = $this->loadRows($file, $sheetName);

        if (count($rows) < 2) {
            throw new RuntimeException('The workbook does not contain enough data to import.');
        }

        $headerMap = $this->mapHeaderIndexes(array_shift($rows));

        $created = 0;
        $updated = 0;
        $restocked = 0;
        $skipped = 0;
        $defaultCategory = Category::query()->firstOrCreate(['name' => 'Imported Price List']);

        foreach ($rows as $row) {
            $name = trim((string) ($row[$headerMap['item']] ?? ''));

            if ($name === '') {
                $skipped++;
                continue;
            }

            $retail = $this->parseMoney($row[$headerMap['retail']] ?? null);
            $wholesale = $this->parseMoney($row[$headerMap['wholesale']] ?? null);
            $technician = $this->parseMoney($row[$headerMap['technician']] ?? null);
            $qty = (int) ($row[$headerMap['qty']] ?? 0);

            $product = Product::query()->firstOrNew(['name' => $name]);
            $isNew = ! $product->exists;

            $product->fill([
                'sku' => $product->sku ?: $this->generateSku($name),
                'category_id' => $product->category_id ?: $defaultCategory->id,
                'buying_price' => $product->buying_price ?: 0,
                'selling_price' => $retail ?? $product->selling_price ?? 0,
                'reorder_level' => $product->reorder_level ?? 0,
                'is_active' => true,
            ]);
            $product->save();

            $this->upsertPrice($product, 'retail', $retail ?? (float) $product->selling_price);
            $this->upsertPrice($product, 'wholesale', $wholesale ?? $retail ?? (float) $product->selling_price);
            $this->upsertPrice($product, 'technician', $technician ?? $retail ?? (float) $product->selling_price);

            if ($qty > 0) {
                $this->stockService->addStock($product, $branchId, $qty, 'Imported from Excel price list');
                $restocked++;
            }

            $isNew ? $created++ : $updated++;
        }

        return compact('created', 'updated', 'restocked', 'skipped');
    }

    protected function loadRows(UploadedFile $file, ?string $sheetName = null): array
    {
        $python = 'C:\\Users\\mondi\\.cache\\codex-runtimes\\codex-primary-runtime\\dependencies\\python\\python.exe';
        $script = base_path('tools/read_price_list.py');

        if (! file_exists($python) || ! file_exists($script)) {
            throw new RuntimeException('Spreadsheet import runtime is not available.');
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
        $tempPath = storage_path('app/tmp/'.Str::uuid().'.'.$extension);

        if (! is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        copy($file->getRealPath(), $tempPath);

        try {
            $process = new Process(array_values(array_filter([
                $python,
                $script,
                $tempPath,
                $sheetName,
            ], fn ($value) => $value !== null && $value !== '')));

            $process->setTimeout(60);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new RuntimeException('Unable to read the price list workbook: '.$process->getErrorOutput());
            }

            $decoded = json_decode($process->getOutput(), true);

            if (! isset($decoded['rows']) || ! is_array($decoded['rows'])) {
                throw new RuntimeException('Workbook reader returned invalid data.');
            }

            return $decoded['rows'];
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    protected function mapHeaderIndexes(array $headerRow): array
    {
        $normalized = [];

        foreach ($headerRow as $column => $value) {
            $normalized[strtolower(trim((string) $value))] = $column;
        }

        $required = [
            'item' => 'item',
            'qty' => 'qty',
            'retail' => 'retail price',
            'wholesale' => 'wholesale price',
            'technician' => 'technician price',
        ];

        foreach ($required as $key => $header) {
            if (! isset($normalized[$header])) {
                throw new RuntimeException("Missing expected column: {$header}");
            }
        }

        return [
            'item' => $normalized['item'],
            'qty' => $normalized['qty'],
            'retail' => $normalized['retail price'],
            'wholesale' => $normalized['wholesale price'],
            'technician' => $normalized['technician price'],
        ];
    }

    protected function parseMoney(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $clean = trim((string) $value);

        if ($clean === '') {
            return null;
        }

        return (float) preg_replace('/[^\d.\-]/', '', $clean);
    }

    protected function upsertPrice(Product $product, string $priceType, float $amount): void
    {
        ProductPrice::query()->updateOrCreate(
            [
                'product_id' => $product->id,
                'price_type' => $priceType,
            ],
            [
                'amount' => $amount,
            ]
        );
    }

    protected function generateSku(string $name): string
    {
        $slug = strtoupper(substr(preg_replace('/[^A-Za-z0-9]+/', '', $name), 0, 8));

        return $slug.'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
