<?php

namespace App\Controllers;

use App\Middlewares\AuthGuard;
use App\Models\Relatorio;
use App\Services\AuditService;
use Hcode\PageAdmin;
use TCPDF;

class RelatoriosController
{
    public static function index(): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor', 'Consultor']);

        $page = new PageAdmin();
        $page->setTpl('relatorios', [
            'viagens' => Relatorio::viagens(),
            'financeiro_empresa' => Relatorio::financeiroPorEmpresa(),
            'destinos' => Relatorio::gastosPorDestino(),
            'cancelamentos' => Relatorio::cancelamentos(),
        ]);
    }

    public static function export($tipo, $formato): void
    {
        AuthGuard::requireRole(['Administrador', 'Financeiro', 'Supervisor', 'Consultor']);

        $data = self::dataset($tipo);
        AuditService::log('relatorios', 'exportacao', ['tipo' => $tipo, 'formato' => $formato]);

        if ($formato === 'csv' || $formato === 'excel') {
            self::csv($tipo, $data);
            exit;
            return;
        }

        self::pdf($tipo, $data);
        exit;
    }

    private static function dataset(string $tipo): array
    {
        switch ($tipo) {
            case 'financeiro':
                return Relatorio::financeiroPorEmpresa();
            case 'destinos':
                return Relatorio::gastosPorDestino();
            case 'cancelamentos':
                return Relatorio::cancelamentos();
            case 'viagens':
            default:
                return Relatorio::viagens();
        }
    }

    private static function csv(string $tipo, array $data): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="relatorio-' . $tipo . '.csv"');

        $out = fopen('php://output', 'w');
        if (!$out) {
            return;
        }

        if ($data) {
            fputcsv($out, array_keys($data[0]), ';');
            foreach ($data as $row) {
                fputcsv($out, $row, ';');
            }
        }

        fclose($out);
    }

    private static function pdf(string $tipo, array $data): void
    {
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');
        $pdf->SetCreator('Confianca Viagens');
        $pdf->SetTitle('Relatorio ' . $tipo);
        $pdf->SetMargins(10, 12, 10);
        $pdf->AddPage();

        $html = '<h2>Relatorio: ' . htmlspecialchars($tipo) . '</h2><table border="1" cellpadding="4">';
        if ($data) {
            $html .= '<tr>';
            foreach (array_keys($data[0]) as $header) {
                $html .= '<th>' . htmlspecialchars($header) . '</th>';
            }
            $html .= '</tr>';

            foreach ($data as $row) {
                $html .= '<tr>';
                foreach ($row as $value) {
                    $html .= '<td>' . htmlspecialchars((string) $value) . '</td>';
                }
                $html .= '</tr>';
            }
        }
        $html .= '</table>';

        $pdf->writeHTML($html);
        self::streamPdf($pdf, 'relatorio-' . $tipo . '.pdf');
    }

    private static function streamPdf(TCPDF $pdf, string $filename): void
    {
        $content = $pdf->Output($filename, 'S');

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header_remove('Content-Type');
        header('Content-Type: application/pdf', true);
        header('Content-Disposition: inline; filename="' . $filename . '"', true);
        header('Content-Transfer-Encoding: binary', true);
        header('Accept-Ranges: bytes', true);
        header('Cache-Control: private, max-age=0, must-revalidate', true);
        header('Pragma: public', true);
        header('Content-Length: ' . strlen($content), true);

        echo $content;
        exit;
    }
}
