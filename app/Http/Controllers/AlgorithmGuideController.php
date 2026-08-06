<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;

class AlgorithmGuideController extends Controller
{
    /**
     * Render the Algorithms & Analytics Guide (PDF) — the same dompdf pipeline
     * used for lab reports, so the document matches the system branding.
     */
    public function download()
    {
        $dompdf = new Dompdf($this->pdfOptions());
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml(view('pdf.algorithm-guide')->render());
        $this->registerPoppins($dompdf);
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="algorithm-guide.pdf"',
            'Cache-Control'       => 'private, max-age=0, must-revalidate',
        ]);
    }

    private function pdfOptions(): Options
    {
        $fontDir = storage_path('fonts/dompdf');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $options = new Options();
        $options->setChroot([resource_path('fonts/poppins/ttf'), public_path()]);
        $options->setFontDir($fontDir);

        return $options;
    }

    private function registerPoppins(Dompdf $dompdf): void
    {
        $dir = resource_path('fonts/poppins/ttf');
        $metrics = $dompdf->getFontMetrics();

        foreach ([
            ['weight' => 'normal', 'file' => 'Poppins-Regular.ttf'],
            ['weight' => 'bold',   'file' => 'Poppins-Bold.ttf'],
        ] as $face) {
            $metrics->registerFont(
                ['family' => 'Poppins', 'weight' => $face['weight'], 'style' => 'normal'],
                $dir . '/' . $face['file']
            );
        }
    }
}
