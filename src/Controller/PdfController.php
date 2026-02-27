<?php

namespace App\Controller;

use KNPLabs\Snappy\Core\Frontend\HtmlToPdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PdfController extends AbstractController
{
    public function __construct()
    {
    }

    #[Route('/pdf', name: 'app_pdf')]
    public function index(): Response
    {
        return $this->render('pdf/index.html.twig', [
            'controller_name' => 'PdfController',
        ]);
    }

    #[Route('/pdf/generate', name: 'app_pdf_generate')]
    public function generatePdf(HtmlToPdf $htmlToPdf): Response
    {
        // Render HTML content from Twig template
        $html = $this->renderView('pdf/sample.html.twig', [
            'title' => 'Sample PDF Document',
            'date' => new \DateTime(),
        ]);

        // Generate PDF from HTML using KnpSnappy v2
        // v2 returns a StreamInterface instead of string
        $pdfStream = $htmlToPdf->generateFromHtml($html);

        // Create a Response with the PDF stream
        return new Response(
            $pdfStream->getContents(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="sample.pdf"',
            ]
        );
    }

    #[Route('/pdf/download', name: 'app_pdf_download')]
    public function downloadPdf(HtmlToPdf $htmlToPdf): Response
    {
        // Render HTML content
        $html = $this->renderView('pdf/sample.html.twig', [
            'title' => 'Downloaded PDF Document',
            'date' => new \DateTime(),
        ]);

        // Generate PDF with custom options using closure
        $pdfStream = $htmlToPdf
            ->withOptions(static function ($options) {
                // v2 uses options object with chainable API
                return $options
                    ->setPageOrientation(\KNPLabs\Snappy\Core\Backend\Options\PageOrientation::Landscape)
                    ->withExtraOption('margin-top', 10)
                    ->withExtraOption('margin-right', 10)
                    ->withExtraOption('margin-bottom', 10)
                    ->withExtraOption('margin-left', 10);
            })
            ->generateFromHtml($html);

        // Return PDF as download attachment
        return new Response(
            $pdfStream->getContents(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="document.pdf"',
            ]
        );
    }
}

