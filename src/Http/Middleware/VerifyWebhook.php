<?php

declare(strict_types=1);

namespace Wonkka\Laravel\Http\Middleware;

use Closure;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Wonkka\WebhookVerificationException;
use Wonkka\Webhooks;

/**
 * Lets a webhook through only when Wonkka signed it, and leaves its event
 * on the request: `$request->attributes->get('wonkka_event')`.
 */
class VerifyWebhook
{
    public function __construct(private Repository $config)
    {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $secret = $this->config->get('wonkka.webhook_secret');
        if (empty($secret)) {
            throw new \RuntimeException('Set WONKKA_WEBHOOK_SECRET to receive Wonkka webhooks.');
        }
        try {
            $event = Webhooks::verify($request->getContent(), $request->headers->all(), $secret);
        } catch (WebhookVerificationException $refused) {
            throw new HttpException(401, $refused->getMessage(), $refused);
        }
        $request->attributes->set('wonkka_event', $event);

        return $next($request);
    }
}
