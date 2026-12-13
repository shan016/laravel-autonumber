# Laravel AutoNumber

Generate sequential, formatted numbers (such as `SO-00001`) for your Eloquent models.

## Compatibility

| Package | Laravel  | PHP  |
|---------|----------|------|
| v3.x    | 13       | 8.3+ |
| v2.x    | 8 – 12   | 8.1+ |
| v1.x    | 5.1 – 10 | 7.0+ |

Laravel 13 itself requires PHP 8.3 or higher.

## Installation

```bash
composer require shan016/laravel-autonumber:^3.0
```

Publish the configuration and migration, then migrate:

```bash
php artisan vendor:publish --provider="Shan016\AutoNumber\AutoNumberServiceProvider"
php artisan migrate
```

## Usage

Add `AutoNumberTrait` to your model and implement `getAutoNumberOptions()`:

```php
use Illuminate\Database\Eloquent\Model;
use Shan016\AutoNumber\AutoNumberTrait;

class Order extends Model
{
    use AutoNumberTrait;

    protected $fillable = ['customer'];

    public function getAutoNumberOptions()
    {
        return [
            'order_number' => [
                'format' => 'SO-?', // '?' is replaced with the number
                'length' => 5,      // number of digits
            ],
        ];
    }
}
```

```php
$order = Order::create(['customer' => 'John Doe']);

echo $order->order_number; // SO-00001
```

`format` also accepts a closure:

```php
'format' => fn () => 'INV/'.date('Y').'/?',
```

Each combination of model, format and length has its own counter, so changing
the format or length starts a new sequence.

## Upgrading from v2 to v3

1. Upgrade your application to Laravel 13 and PHP 8.3 or higher.
2. Run `composer require shan016/laravel-autonumber:^3.0`.

No changes to your models, configuration or database are needed. Do not
republish the configuration with `--force` if you have customised it: changing
`format` or `length` restarts the affected counters.

### What changed in v3

* Added support for Laravel 13.
* Fixed the `LogicException` thrown on Laravel 13 when a model using `AutoNumberTrait` boots.
* Dropped support for Laravel 12 and below, and PHP 8.2 and below.

## Contributing

Issues and pull requests are welcome.

## License

MIT
