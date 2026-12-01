<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Simo\Marketplace\Support\Marketplace;
use Webkul\DataTransfer\Helpers\Import;
use Webkul\DataTransfer\Repositories\ImportBatchRepository;
use Webkul\DataTransfer\Repositories\ImportRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class CsvImportController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ImportRepository $importRepository,
        protected ImportBatchRepository $importBatchRepository,
        protected ProductRepository $productRepository
    ) {}

    /**
     * Show the CSV upload form.
     */
    public function index()
    {
        return view('marketplace::seller.csv-import.index');
    }

    /**
     * Import the uploaded CSV through the stock product importer.
     *
     * The stock importer creates the products; this controller then stamps
     * the logged-in seller on every created row and sends the products back
     * to pending approval, exactly like a product created in the dashboard.
     */
    public function store(Request $request)
    {
        $seller = auth('seller')->user();

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');

        $skus = $this->readSkus($file);

        if (empty($skus)) {
            return redirect()->route('shop.marketplace.seller.csv_import.index')
                ->with('error', trans('marketplace::operations.csv_import.no_rows'));
        }

        try {
            $import = $this->importRepository->create([
                'type' => 'products',
                'action' => Import::ACTION_APPEND,
                'validation_strategy' => Import::VALIDATION_STRATEGY_SKIP_ERRORS,
                'allowed_errors' => 10,
                'field_separator' => ',',
                'process_in_queue' => false,
                'file_path' => '',
            ]);

            $import = $this->importRepository->update([
                'file_path' => $file->storeAs(
                    'imports/'.$import->id,
                    basename($file->getClientOriginalName()),
                    'private'
                ),
            ], $import->id);

            $helper = app(Import::class)->setImport($import);

            if (! $helper->validate() || ! $helper->isValid()) {
                return redirect()->route('shop.marketplace.seller.csv_import.index')
                    ->with('error', trans('marketplace::operations.csv_import.invalid', [
                        'errors' => $this->firstErrors($helper->getFormattedErrors()),
                    ]));
            }

            if (! $helper->getImport()->processed_rows_count) {
                return redirect()->route('shop.marketplace.seller.csv_import.index')
                    ->with('error', trans('marketplace::operations.csv_import.no_rows'));
            }

            $helper->started();

            foreach ($this->batchesInState($import->id, Import::STATE_PENDING) as $batch) {
                $helper->start($batch);
            }

            if ($helper->isLinkingRequired()) {
                $helper->linking();

                foreach ($this->batchesInState($import->id, Import::STATE_PROCESSED) as $batch) {
                    $helper->link($batch);
                }
            }

            if ($helper->isIndexingRequired()) {
                $helper->indexing();

                foreach ($this->batchesInState($import->id, Import::STATE_LINKED) as $batch) {
                    $helper->index($batch);
                }
            }

            $helper->completed();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('shop.marketplace.seller.csv_import.index')
                ->with('error', trans('marketplace::operations.csv_import.failed', [
                    'error' => $e->getMessage(),
                ]));
        }

        $created = $this->stampSeller($skus, $seller->id);

        Marketplace::reindexFlat();

        return redirect()->route('shop.marketplace.seller.csv_import.index')
            ->with('success', trans('marketplace::operations.csv_import.success', [
                'created' => $created,
            ]));
    }

    /**
     * SKUs from the first column of the uploaded CSV.
     */
    protected function readSkus(UploadedFile $file): array
    {
        $skus = [];

        $handle = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return $skus;
        }

        $header = fgetcsv($handle);

        $skuIndex = $header ? array_search('sku', $header) : false;

        if ($skuIndex === false) {
            fclose($handle);

            return $skus;
        }

        while (($row = fgetcsv($handle)) !== false) {
            $sku = trim((string) ($row[$skuIndex] ?? ''));

            if ($sku !== '') {
                $skus[] = $sku;
            }
        }

        fclose($handle);

        return array_values(array_unique($skus));
    }

    /**
     * Import batches of one import in a given state.
     */
    protected function batchesInState(int $importId, string $state): array
    {
        return $this->importBatchRepository
            ->findWhere(['import_id' => $importId, 'state' => $state])
            ->all();
    }

    /**
     * First few validation errors as one readable line.
     */
    protected function firstErrors(array $errors): string
    {
        $messages = [];

        foreach ($errors as $error) {
            $messages[] = is_string($error) ? $error : json_encode($error);

            if (count($messages) >= 3) {
                break;
            }
        }

        return implode('; ', $messages);
    }

    /**
     * Stamp the seller on the imported products and send them to approval.
     *
     * Products already owned by this seller are re-checked too: a re-import
     * updates them from the CSV (including status 1), so the approval gate
     * must be re-applied or an edit would publish itself.
     */
    protected function stampSeller(array $skus, int $sellerId): int
    {
        $created = 0;

        foreach ($skus as $sku) {
            $product = $this->productRepository->findOneByField('sku', $sku);

            if (! $product) {
                continue;
            }

            if ($product->seller_id && (int) $product->seller_id !== $sellerId) {
                continue;
            }

            $product->forceFill(['seller_id' => $sellerId])->save();

            if (Marketplace::approvalRequired()) {
                Marketplace::setProductStatus($product, 0);
            }

            $created++;
        }

        return $created;
    }
}
