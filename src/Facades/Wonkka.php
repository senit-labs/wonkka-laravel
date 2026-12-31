<?php

// Generated from the API contract by sdks/generators/php.ts. Do not edit:
// change the contract and run the SDK test with -u.

declare(strict_types=1);

namespace Wonkka\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * The Wonkka API from anywhere in the application:
 * `Wonkka::products()->list()`.
 *
 * @method static \Wonkka\Resources\Account account()
 * @method static \Wonkka\Resources\Locations locations()
 * @method static \Wonkka\Resources\Products products()
 * @method static \Wonkka\Resources\Discounts discounts()
 * @method static \Wonkka\Resources\Customers customers()
 * @method static \Wonkka\Resources\Records records()
 * @method static \Wonkka\Resources\Conversations conversations()
 * @method static \Wonkka\Resources\Surveys surveys()
 * @method static \Wonkka\Resources\Assistant assistant()
 * @method static \Wonkka\Resources\Orders orders()
 * @method static \Wonkka\Resources\Bookings bookings()
 * @method static \Wonkka\Resources\Classes classes()
 * @method static \Wonkka\Resources\Enrollments enrollments()
 * @method static \Wonkka\Resources\Memberships memberships()
 * @method static \Wonkka\Resources\Access access()
 * @method static \Wonkka\Resources\Payments payments()
 * @method static \Wonkka\Resources\WorkOrders workOrders()
 * @method static \Wonkka\Resources\DiningRoom diningRoom()
 * @method static \Wonkka\Resources\Invoices invoices()
 * @method static \Wonkka\Resources\Webhooks webhooks()
 * @method static \Wonkka\Resources\Events events()
 *
 * @see \Wonkka\Wonkka
 */
class Wonkka extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Wonkka\Wonkka::class;
    }

    /**
     * The client keeps its resources as properties; the facade reads them
     * as methods, the way a facade is called.
     *
     * @param string $method
     * @param array<int, mixed> $args
     */
    public static function __callStatic($method, $args)
    {
        $client = static::getFacadeRoot();
        if ($args === [] && property_exists($client, $method)) {
            return $client->{$method};
        }

        return $client->{$method}(...$args);
    }
}
