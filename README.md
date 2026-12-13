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

## Upgrading to v3.0.1

v3.0.1 fixes duplicate numbers when several records are saved at the same time.
Publish and run the new migration, which makes counter names unique:

```bash
composer update shan016/laravel-autonumber
php artisan vendor:publish --provider="Shan016\AutoNumber\AutoNumberServiceProvider" --tag=migrations
php artisan migrate
```

If a counter was stored more than once, the migration keeps the row with the
highest number. It does not change numbers already saved on your own models, so
check those for duplicates yourself.

Numbers are unique but can have gaps, for example when saving a record fails
after its number was generated. Save the record inside a database transaction if
a failed save should also roll back the number.

## Upgrading from v2 to v3

1. Upgrade your application to Laravel 13 and PHP 8.3 or higher.
2. Run `composer require shan016/laravel-autonumber:^3.0`.
3. Publish and run the new migration, as described above for v3.0.1.

No changes to your models or configuration are needed. Do not republish the
configuration with `--force` if you have customised it: changing `format` or
`length` restarts the affected counters.

### What changed in v3

* Added support for Laravel 13.
* Fixed the `LogicException` thrown on Laravel 13 when a model using `AutoNumberTrait` boots.
* Dropped support for Laravel 12 and below, and PHP 8.2 and below.

## Contributing

Issues and pull requests are welcome.

## License

MIT
