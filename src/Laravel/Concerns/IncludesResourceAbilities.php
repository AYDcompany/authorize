<?php

declare(strict_types=1);

namespace InfCompany\Authorize\Laravel\Concerns;

use Illuminate\Http\Request;
use InfCompany\Authorize\ResourceAbilities;

trait IncludesResourceAbilities
{
    protected function resourceAbilities(Request $request): array
    {
        return ResourceAbilities::resolve($this->resource, $request->user());
    }
}
