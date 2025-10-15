<?php

namespace App\EventListener;

use Symfony\Component\HttpKernel\Event\ResponseEvent;

class CspListener
{
    public function onKernelResponse(ResponseEvent $event): void
    {
        $response = $event->getResponse();

        // Définition du Content Security Policy minimal demandé
        $csp = "default-src 'self'; ";
        $csp .= "script-src 'self' https://trusted.cdn.com; ";
        $csp .= "style-src 'self'; ";
        $csp .= "img-src 'self'; ";
        $csp .= "font-src 'self';";

        $response->headers->set('Content-Security-Policy', $csp);
    }
}