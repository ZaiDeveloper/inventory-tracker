<?php

namespace App\Jobs;

use App\Imports\ProductStatusImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Support\Facades\{Log, Storage};
use Maatwebsite\Excel\Facades\Excel;

class ProcessProductImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public function backoff(): array
    {
        return [60, 120, 180];
    }

    public function __construct(
        public string $filePath
    ) {}

    public function handle(): void
    {
        try {
            $absolutePath = Storage::path($this->filePath);
            Excel::import(new ProductStatusImport, $absolutePath);

            // Cleanup: Delete the file after successful import
            if (Storage::exists($this->filePath)) {
                Storage::delete($this->filePath);
            }
        } catch (\Exception $e) {
            Log::error("Failed to process product import: {$e->getMessage()}", [
                'file' => $this->filePath,
                'exception' => $e
            ]);
            throw $e;
        }
    }
}
