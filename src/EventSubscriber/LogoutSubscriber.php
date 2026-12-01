<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Http\Event\LogoutEvent;

class LogoutSubscriber implements EventSubscriberInterface
{
    public function onLogoutEvent(LogoutEvent $event): void
    {
        $request = $event->getRequest();
        $returnTo = $request->query->getString('returnTo');
        if ('' === $returnTo) {
            return;
        }

        // An absolute URL on the current host: browsers read "//evil.example" or "/\evil.example" as another site
        $event->setResponse(new RedirectResponse($request->getUriForPath('/' . ltrim($returnTo, '/'))));
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LogoutEvent::class => 'onLogoutEvent',
        ];
    }
}
