<?php

namespace Novotja25\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
class PageController extends AbstractController {

    #[Route("/", "home")]
    public function home() : Response {
        return $this->render("base.html.twig", []);
    }

    #[Route("/test")]
    public function test() : Response {
        return $this->render("test.html.twig", ['kokot' => 'jara', 'jara' => 'test pecka']);
    }
}


#php bin/console debug:router ukaze vsechny web paths