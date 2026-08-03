<?php

namespace App\Controller;

use App\Service\CsvImporter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ImportController extends AbstractController
{
    // src/Controller/ImportController.php
    #[Route('/admin/import', name: 'app_import', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function import(Request $request, CsvImporter $importer): Response
    {
        if ($request->isMethod('POST')) {
            /** @var UploadedFile $file */
            $file = $request->files->get('csv_file');

            if ($file) {
                $count = $importer->import($file->getPathname());
                $this->addFlash('success', "$count lignes importées.");
                return $this->redirectToRoute('app_import');
            }
        }

        return $this->render('import/index.html.twig');
    }
}
