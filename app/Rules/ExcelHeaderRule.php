<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\HeadingRowImport;

class ExcelHeaderRule implements ValidationRule
{
    public function __construct(
        protected array $requiredHeaders = ['product_id', 'types', 'brand', 'model', 'capacity', 'status']
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value instanceof UploadedFile) {
            return;
        }

        try {
            $headings = (new HeadingRowImport())->toArray($value);
            $headers = $headings[0][0] ?? [];

            $missing = array_diff($this->requiredHeaders, $headers);

            if (!empty($missing)) {
                $fail('The excel file is missing required columns: ' . implode(', ', $missing));
            }
        } catch (\Exception $e) {
            $fail('The excel file could not be read or is corrupted.');
        }
    }
}
