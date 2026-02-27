<?php

namespace App\Controller;

use Knp\Bundle\SnappyBundle\Snappy\Response\PdfResponse;
use Knp\Snappy\Pdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PdfController extends AbstractController
{
    #[Route('/pdf', name: 'app_pdf')]
    public function index(): Response
    {
        return $this->render('pdf/index.html.twig', [
            'controller_name' => 'PdfController',
        ]);
    }

    #[Route('/pdf/generate', name: 'app_pdf_generate')]
    public function generatePdf(Pdf $pdf): Response
    {
        // Render HTML content
        $html = $this->renderView('pdf/sample.html.twig', [
            'title' => 'Sample PDF Document',
            'date' => new \DateTime(),
        ]);

        // Generate PDF from HTML
        return new PdfResponse(
            $pdf->getOutputFromHtml($html),
            'sample.pdf'
        );
    }

    #[Route('/pdf/download', name: 'app_pdf_download')]
    public function downloadPdf(Pdf $pdf): Response
    {
        // Generate PDF directly from a URL or view
        $html = $this->renderView('pdf/sample.html.twig', [
            'title' => 'Downloaded PDF Document',
            'date' => new \DateTime(),
        ]);

        return new PdfResponse(
            $pdf->getOutputFromHtml($html, [
                'orientation' => 'Portrait',
                'page-size' => 'A4',
                'margin-top' => 10,
                'margin-right' => 10,
                'margin-bottom' => 10,
                'margin-left' => 10,
            ]),
            'document.pdf',
            'application/pdf',
            'attachment' // Force download
        );
    }
}

