<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait SetDeletedByTrait
{
    protected function runSoftDelete()
    {
        $this->runSoftDeleteOriginal();

        // update deleted_by TANPA kena global scope
        if (auth()->check()) {
            $this->newModelQuery()
                ->where($this->getKeyName(), $this->getKey())
                ->update([
                    'deleted_by' => auth()->user()->nik
                ]);
        }
    }
}
