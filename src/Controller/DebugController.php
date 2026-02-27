<?php

namespace App\Controller;

use KNPLabs\Snappy\Backend\Dompdf\DompdfAdapter;
use Psr\Http\Message\StreamFactoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DebugController extends AbstractController
{
    public function __construct(
        private StreamFactoryInterface $streamFactory,
    )
    {
    }

    #[Route('/debug', name: 'app_debug')]
    public function index(): Response
    {
        dump($this->streamFactory);

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
}
