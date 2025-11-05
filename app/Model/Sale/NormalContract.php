<?php

namespace App\Model\Sale;

use App\Contract;

class NormalContract extends Contract
{
    protected $table = 'contracts';

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('type', '=', self::HOP_DONG);
        return $query;
    }
}
