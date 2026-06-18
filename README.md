# INF Company Authorize

Shared authorization decision builder for Laravel and Hyperf applications.

The package focuses on API response abilities:

- RBAC abilities in `response.meta.abilities`
- ABAC/resource abilities in `response.data[*].abilities`
- A shared decision shape that frontend applications can consume consistently

```json
{
  "abilities": {
    "detail": { "allowed": true },
    "update": {
      "allowed": true,
      "fields": {
        "*": { "allowed": false },
        "title": { "allowed": true },
        "quantity": { "allowed": true }
      }
    },
    "delete": { "allowed": true }
  }
}
```

## Installation

```bash
composer require inf-company/authorize
```

For local package development this package expects `inf-company/api-response-base`
to be available through the local path repository configured in `composer.json`.

## Core Usage

```php
use InfCompany\Authorize\ResourceAbilitiesResolver;

$abilities = ResourceAbilitiesResolver::make()
    ->allow('detail')
    ->fields('update', [
        'title',
        'quantity' => ['allowed' => false, 'reason' => 'Quantity locked'],
    ])
    ->deny('delete', 'Archived')
    ->resolve();
```

This produces:

```php
[
    'detail' => ['allowed' => true],
    'update' => [
        'allowed' => true,
        'fields' => [
            '*' => ['allowed' => false],
            'title' => ['allowed' => true],
            'quantity' => ['allowed' => false, 'reason' => 'Quantity locked'],
        ],
    ],
    'delete' => ['allowed' => false, 'reason' => 'Archived'],
]
```

For page-level RBAC maps:

```php
use InfCompany\Authorize\ResourceAbilitiesResolver;
use InfCompany\ApiResponseBase\Meta;

$meta = Meta::abilities(ResourceAbilitiesResolver::fromBooleanMap([
    'create' => $user->can('product.create'),
    'delete' => $user->can('product.delete'),
])->resolve());
```

## Model Usage

```php
use InfCompany\Authorize\Concerns\HasResourceAbilities;
use InfCompany\Authorize\Contracts\HasResourceAbilities as HasResourceAbilitiesContract;
use InfCompany\Authorize\ResourceAbilitiesResolver;

class Product extends Model implements HasResourceAbilitiesContract
{
    use HasResourceAbilities;

    public function resolveAbilities(mixed $user = null): array|ResourceAbilitiesResolver
    {
        return $this->abilityResolver()
            ->allow('detail')
            ->fields('update', [
                'title',
                'quantity' => $this->isLocked()
                    ? ['allowed' => false, 'reason' => 'Quantity locked']
                    : true,
            ])
            ->action('delete', $user?->can('delete', $this) ?? false);
    }
}
```

## Laravel API Resource Usage

```php
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use InfCompany\Authorize\Laravel\Concerns\IncludesResourceAbilities;

class ProductResource extends JsonResource
{
    use IncludesResourceAbilities;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'abilities' => $this->resourceAbilities($request),
        ];
    }
}
```

The Laravel service provider is listed for package discovery and registers
`ResourceAbilitiesResolver` as an empty singleton. It does not bind
`InfCompany\ApiResponseBase\Contracts\AbilitiesResolver` by default, so existing
API responses will not suddenly emit empty `meta.abilities`.

Bind your own resolver if you want automatic `meta.abilities` injection through
`inf-company/api-response-laravel`:

```php
use InfCompany\ApiResponseBase\Contracts\AbilitiesResolver;

$this->app->bind(AbilitiesResolver::class, ProductPageAbilitiesResolver::class);
```

## Hyperf Usage

The Hyperf `ConfigProvider` registers `ResourceAbilitiesResolver` as a dependency.
Use the core builder in resources, transformers, or services:

```php
use InfCompany\Authorize\ResourceAbilities;

$abilities = ResourceAbilities::resolve($product, $user);
```

To integrate page-level abilities with `inf-company/api-response-hyperf`, bind an
implementation of `InfCompany\ApiResponseBase\Contracts\AbilitiesResolver` in
your Hyperf dependency config.

## Design Notes

- Backends should return decisions, not frontend policy logic.
- Use `meta.abilities` for page-level RBAC.
- Use `data[*].abilities` for row/resource-level ABAC.
- Explicit field decisions override the `*` fallback.
- The frontend should treat these decisions as UX hints only; backend policies
  remain the source of truth.
