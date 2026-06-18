<?php

declare(strict_types=1);

namespace Ayd\Authorize\Laravel\Concerns;

use Illuminate\Http\Request;
use Ayd\Authorize\ResourceAbilities;

trait IncludesResourceAbilities
{
    protected function resourceAbilities(Request $request): array
    {
        return ResourceAbilities::resolve($this->resource, $request->user());
    }
}
