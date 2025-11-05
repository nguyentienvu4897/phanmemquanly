<?php

namespace App\Traits;

/**
 * ImplementDepartmentTrait
 */
trait GenerateCodeTrait
{
    public function getPrefix()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        return "$company_code.$this->prefix.";
    }

    /**
     * @return void
     */
    public function generateCode()
    {
        $prefix_code = $this->getPrefix();
        $this->code = autoGenerateCode(5, $prefix_code, self::class);
    }
}
