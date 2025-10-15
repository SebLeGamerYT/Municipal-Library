<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ThemeController extends AbstractController
{
    #[Route('/toggle-theme', name: 'app_toggle_theme', methods: ['POST'])]
    public function toggleTheme(): Response
    {
        $current = $this->getRequest()->cookies->get('theme', 'light');
        $next = $current === 'dark' ? 'light' : 'dark';

        $response = $this->redirect($this->generateUrl('app_book_index'));
        $response->headers->setCookie(Cookie::create('theme')->withValue($next)->withPath('/')->withExpires(strtotime('+1 year')));

        return $response;
    }
}