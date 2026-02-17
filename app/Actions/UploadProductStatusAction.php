<?php

namespace App\Actions;

use App\Jobs\ProcessProductImportJob;
use Lorisleiva\Actions\Concerns\AsAction;

class UploadProductStatusAction
{
    use AsAction;

    public function handle(string $filePath)
    {
        ProcessProductImportJob::dispatch($filePath);
    }
}
