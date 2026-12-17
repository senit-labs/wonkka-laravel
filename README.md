# Wonkka for Laravel

The official Laravel package for the [Wonkka API](https://wonkka.app/developers):
the [PHP SDK](https://github.com/senit-labs/wonkka-php) with its configuration, a
facade and a middleware for webhooks. It works with Laravel 10, 11 and 12.

```bash
composer require wonkka/wonkka-laravel
```

Set your key in `.env`:

```
WONKKA_API_KEY=wk_test_...
```

```php
use Wonkka\Laravel\Facades\Wonkka;

$orders = Wonkka::orders()->list(['status' => 'confirmed'])['data'];
```

A key that starts with `wk_test_` talks to the sandbox: no money moves and no
real customer is written to.

The client is also in the container, to inject it instead of the facade:

```php
public function __construct(private \Wonkka\Wonkka $wonkka) {}
```

## Timeouts and retries

Each answer is waited for 30 seconds. A request that got none, or that
failed on Wonkka's side (408, 429, 500, 502, 503, 504), is sent again up to
2 times, waiting a little longer each time or what `Retry-After` says. Both
are set in `.env`:

```
WONKKA_TIMEOUT=10
WONKKA_MAX_RETRIES=0
```

Every write carries an `Idempotency-Key` of its own, the same on each retry,
so a write whose answer was lost is never applied twice.

To change anything else, such as the URL, publish the configuration:

```bash
php artisan vendor:publish --tag=wonkka-config
```

## Every page of a list

```php
use Wonkka\Paginator;

foreach (Paginator::each(Wonkka::products()->list(...), ['limit' => 100]) as $product) {
    logger($product['name']);
}
```

## Errors

A request the API refuses throws a `Wonkka\WonkkaException`. Branch on its
`errorCode`, which never changes; the message is for people.

```php
use Wonkka\WonkkaException;

try {
    Wonkka::orders()->progress($orderId, ['status' => 'ready']);
} catch (WonkkaException $error) {
    if ($error->errorCode !== 'order.cannot_move') {
        throw $error;
    }
}
```

A request that never got an answer, once its retries ran out, throws a
`Wonkka\ConnectionException` instead.

## Webhooks

Set the secret of your webhook in `.env` and put the middleware on its route.
A request Wonkka did not sign is answered with a 401 and never reaches your
code; the event of one it did sign is on the request.

```
WONKKA_WEBHOOK_SECRET=whsec_...
```

```php
use Illuminate\Http\Request;
use Wonkka\Laravel\Http\Middleware\VerifyWebhook;

Route::post('/webhooks/wonkka', function (Request $request) {
    $event = $request->attributes->get('wonkka_event');
    if ($event['type'] === 'order.created') {
        // $event['data'] is the order.
    }
    return response()->noContent();
})->middleware(VerifyWebhook::class);
```

Leave that route out of CSRF protection, as any route another system posts to.
