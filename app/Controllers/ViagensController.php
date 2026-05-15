<?php

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Models\Viagem;
use Hcode\Model\Colaboradores;
use Hcode\Model\User;
use Hcode\PageAdmin;
use TCPDF;

class ViagensController
{
    public static function index(): void
    {
        User::verifyLogin();

        $page = new PageAdmin();
        $page->setTpl('viagens', [
            'viagens' => Viagem::listAll(),
            'msgError' => Colaboradores::getError(),
            'msgSuccess' => Colaboradores::getSuccess(),
        ]);
    }

    public static function create(): void
    {
        User::verifyLogin();

        $page = new PageAdmin();
        $page->setTpl('viagens-create', [
            'empresas' => Viagem::empresas(),
            'passageiros' => Viagem::passageiros(),
            'orcamentos' => Viagem::orcamentos(),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function store(): void
    {
        User::verifyLogin();
        Csrf::validateRequest();

        $user = User::getFromSession();
        $_POST['consultor_id'] = $user->getiduser();

        $id = Viagem::create($_POST);
        Response::redirect('/admin/viagens/' . $id);
    }

    public static function show($id): void
    {
        User::verifyLogin();

        $viagem = Viagem::get((int) $id);
        if (!$viagem) {
            Response::redirect('/admin/viagens');
        }

        $page = new PageAdmin();
        $page->setTpl('viagens-detail', [
            'viagem' => $viagem,
            'passageiros' => Viagem::passengers((int) $id),
            'financeiro' => Viagem::financialEntries((int) $id),
            'emissoes' => Viagem::emissions((int) $id),
            'csrf_field' => Csrf::field(),
        ]);
    }

    public static function analyze($id): void
    {
        self::status((int) $id, 'Em analise');
    }

    public static function approve($id): void
    {
        self::status((int) $id, 'Aprovada');
    }

    public static function cancel($id): void
    {
        self::status((int) $id, 'Cancelada');
    }

    public static function finance($id): void
    {
        User::verifyLogin();
        Csrf::validateRequest();

        Viagem::validateFinance((int) $id);
        Response::redirect('/admin/viagens/' . (int) $id);
    }

    public static function emit($id): void
    {
        User::verifyLogin();
        Csrf::validateRequest();

        $user = User::getFromSession();
        Viagem::emit((int) $id, (int) $user->getiduser());
        Response::redirect('/admin/viagens/' . (int) $id);
    }

    public static function pdf($id): void
    {
        User::verifyLogin();

        $viagem = Viagem::get((int) $id);
        if (!$viagem) {
            Response::redirect('/admin/viagens');
        }

        $passageiros = Viagem::passengers((int) $id);
        $emissoes = Viagem::emissions((int) $id);
        $emissao = $emissoes[0] ?? [];

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8');
        $pdf->SetCreator('Confianca Viagens');
        $pdf->SetAuthor('Confianca Viagens');
        $pdf->SetTitle('Comprovante de Emissao');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(false, 10);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        self::addTravelPdfPage($pdf);

        $blue = [28, 21, 122];
        $gray = [230, 230, 230];
        $black = [0, 0, 0];
        $y = 45.0;

        self::sectionHeader($pdf, $y, ' Informacoes para contato', $blue);
        $y += 15;
        self::setText($pdf, 10, $black);
        $contactLines = [
            'Empresa: ' . ($viagem['empresa'] ?? ''),
            'OS: ' . ($viagem['numero_os'] ?? '') . '  ' . ($viagem['status_os'] ?? ''),
            'Consultor: ' . ($viagem['consultor'] ?? $viagem['responsavel'] ?? ''),
            'Telefone: ' . ($viagem['empresa_telefone'] ?? ''),
            'E-mail: ' . ($viagem['empresa_email'] ?? ''),
            trim(($viagem['origem'] ?? '') . ' x ' . ($viagem['destino'] ?? '')),
        ];
        foreach ($contactLines as $line) {
            $y = self::ensurePdfSpace($pdf, $y, 6);
            $pdf->Text(12, $y, $line);
            $y += 6;
        }

        $y += 4;
        self::sectionHeader($pdf, $y, 'Passageiros', $blue, 'Centro de custo');
        $y += 15;
        self::setText($pdf, 10, $black);
        $passengerStartY = $y;
        foreach ($passageiros as $passageiro) {
            $y = self::ensurePdfSpace($pdf, $y, 6);
            $pdf->Text(12, $y, mb_strtoupper($passageiro['nome_passageiros'] ?? '', 'UTF-8'));
            $y += 6;
        }
        if (!$passageiros) {
            $pdf->Text(12, $y, '(Sem passageiros vinculados)');
            $y += 6;
        }
        $pdf->Text(107, $passengerStartY, (string) ($viagem['orgao'] ?: ($viagem['contrato'] ?? '')));

        $y += 10;
        self::sectionHeader($pdf, $y, 'Localizador ' . ($emissao['localizador'] ?? $viagem['localizador'] ?? ''), $blue);
        $y = self::ensurePdfSpace($pdf, $y + 5, 18);
        self::setText($pdf, 10, $black, 'B');
        $pdf->Text(12, $y + 10, 'Status:');
        self::setText($pdf, 10, ($viagem['status'] === 'Emitida' ? [255, 0, 0] : $black));
        $pdf->Text(30, $y + 10, $viagem['status'] ?? '');
        self::setText($pdf, 10, $black, 'B');
        $pdf->Text(120, $y + 10, 'Data emissao:');
        self::setText($pdf, 10, $black);
        $pdf->Text(160, $y + 10, self::dateBr($emissao['data_emissao'] ?? $viagem['orcamento_data_emissao'] ?? null));
        $y += 28;

        $flightHeaders = ['VOO', 'ORIGEM', 'DESTINO', 'DURACAO', 'ESCALAS', 'BAGAGEM', 'FAMILIA', 'CLASSE'];
        $flightX = [12, 25, 65, 105, 130, 150, 170, 190];
        self::tableHeader($pdf, $y, $flightHeaders, $flightX, $gray);
        $flightNumber = $viagem['companhia'] ?: ($viagem['orcamento_companhia'] ?: ($viagem['localizador'] ?? ''));
        $flight = [
            $flightNumber,
            $viagem['origem'] ?? '',
            $viagem['destino'] ?? '',
            $viagem['orcamento_duracao'] ?? '',
            $viagem['escalas'] ?: ($viagem['orcamento_escalas'] ?? ''),
            $viagem['bagagem'] ?: ($viagem['orcamento_bagagem'] ?? ''),
            $viagem['orcamento_familia'] ?? '',
            $viagem['classe'] ?: ($viagem['orcamento_classe'] ?? ''),
        ];
        self::tableRow($pdf, $y, $flight, $flightX, [12, 35, 35, 20, 18, 18, 18, 15]);

        $y += 10;
        self::simpleTitle($pdf, $y, 'Tarifa por trecho');
        $y += 15;
        $fareHeaders = ['ORIGEM', 'DESTINO', 'TARIFA', 'TX.EMBARQUE'];
        $fareX = [12, 85, 150, 175];
        self::tableHeader($pdf, $y, $fareHeaders, $fareX, $gray);
        $tarifa = (float) ($viagem['orcamento_tarifa'] ?? $viagem['valor_total'] ?? 0);
        $taxa = (float) ($viagem['orcamento_taxa'] ?? 0);
        $txEmbarque = (float) ($viagem['orcamento_tx_embarque'] ?? 0);
        self::tableRow($pdf, $y, [
            $viagem['origem'] ?? '',
            $viagem['destino'] ?? '',
            self::moneyBr($tarifa),
            self::moneyBr($txEmbarque),
        ], $fareX, [65, 55, 25, 25]);

        $y += 15;
        self::simpleTitle($pdf, $y, 'Assentos');
        $y += 15;
        $seatHeaders = ['PASSAGEIROS', 'VOO', 'ASSENTOS', 'VALOR'];
        $seatX = [12, 90, 130, 170];
        self::tableHeader($pdf, $y, $seatHeaders, $seatX, $gray);
        foreach ($passageiros as $passageiro) {
            self::tableRow($pdf, $y, [
                $passageiro['nome_passageiros'] ?? '',
                $flightNumber,
                $passageiro['assento'] ?? '',
                self::moneyBr((float) ($passageiro['valor'] ?? $viagem['valor_total'] ?? 0)),
            ], $seatX, [70, 35, 35, 25]);
        }
        if (!$passageiros) {
            self::tableRow($pdf, $y, ['(Sem assentos registrados)', '', '', ''], $seatX, [70, 35, 35, 25]);
        }

        $y += 15;
        self::simpleTitle($pdf, $y, 'Tickets');
        $y += 15;
        $ticketHeaders = ['PASSAGEIRO', 'TICKET'];
        $ticketX = [12, 120];
        self::tableHeader($pdf, $y, $ticketHeaders, $ticketX, $gray);
        foreach ($passageiros as $passageiro) {
            self::tableRow($pdf, $y, [
                $passageiro['nome_passageiros'] ?? '',
                $passageiro['ticket'] ?? ($emissao['ticket'] ?? ''),
            ], $ticketX, [100, 70]);
        }
        if (!$passageiros) {
            self::tableRow($pdf, $y, ['(Sem tickets registrados)', ''], $ticketX, [100, 70]);
        }

        $y += 12;
        self::sectionHeader($pdf, $y, ' Pagamento', $blue);
        $y += 15;
        $numPassageiros = max(1, count($passageiros));
        $totalIndividual = $tarifa + $taxa + $txEmbarque;
        if ($totalIndividual <= 0) {
            $totalIndividual = (float) ($viagem['valor_total'] ?? 0);
        }
        $totalGeral = (float) ($viagem['valor_total'] ?? ($totalIndividual * $numPassageiros));
        $payHeaders = ['#', 'TARIFA', 'TAXA', 'TX.EMBARQUE', 'TOTAL INDIVIDUAL', 'TOTAL POR TIPO'];
        $payX = [12, 45, 75, 103, 138, 178];
        self::tableHeader($pdf, $y, $payHeaders, $payX, [240, 240, 240]);
        self::tableRow($pdf, $y, [
            $numPassageiros . ' Passageiro' . ($numPassageiros > 1 ? 's' : ''),
            self::moneyBr($tarifa),
            self::moneyBr($taxa),
            self::moneyBr($txEmbarque),
            self::moneyBr($totalIndividual),
            self::moneyBr($totalGeral),
        ], $payX, [30, 27, 25, 32, 38, 28], 8);

        self::setText($pdf, 10, $black, 'B');
        $y += 5;
        $pdf->Text(150, $y, 'Total');
        $pdf->Text(180, $y, self::moneyBr($totalGeral));
        $y += 8;
        $pdf->Text(150, $y, 'Assento');
        $pdf->Text(180, $y, self::moneyBr(0));

        $pdf->StartTransform();
        $pdf->Rotate(90, 207, 277);
        self::setText($pdf, 8, [150, 150, 150]);
        $pdf->Text(207, 277, 'emitido por Confianca agencia de viagens');
        $pdf->StopTransform();

        self::streamPdf($pdf, 'comprovante-viagem-' . (int) $id . '.pdf');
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

    private static function addTravelPdfPage(TCPDF $pdf): void
    {
        $pdf->AddPage();
        $background = dirname(__DIR__, 2) . '/res/img/PAPEL_TIMBRADO_ORIGINAL.png';
        if (is_file($background)) {
            $pdf->Image($background, 0, 0, 210, 297, 'PNG', '', '', false, 300, '', false, false, 0);
        }
        $pdf->SetFont('dejavusans', '', 10);
    }

    private static function ensurePdfSpace(TCPDF $pdf, float $y, float $needed): float
    {
        if ($y + $needed > 280) {
            self::addTravelPdfPage($pdf);
            return 20;
        }

        return $y;
    }

    private static function setText(TCPDF $pdf, int $size, array $rgb, string $style = ''): void
    {
        $pdf->SetFont('dejavusans', $style, $size);
        $pdf->SetTextColor($rgb[0], $rgb[1], $rgb[2]);
    }

    private static function sectionHeader(TCPDF $pdf, float &$y, string $left, array $blue, ?string $right = null): void
    {
        $y = self::ensurePdfSpace($pdf, $y, 10);
        $pdf->SetDrawColor($blue[0], $blue[1], $blue[2]);
        $pdf->SetLineWidth(0.6);
        $pdf->Rect(10, $y, 190, 10);
        if ($right !== null) {
            $pdf->Line(105, $y, 105, $y + 10);
        }
        self::setText($pdf, 12, $blue, 'B');
        $pdf->Text(12, $y + 3, $left);
        if ($right !== null) {
            $pdf->Text(107, $y + 3, $right);
        }
    }

    private static function simpleTitle(TCPDF $pdf, float &$y, string $title): void
    {
        $y = self::ensurePdfSpace($pdf, $y, 10);
        self::setText($pdf, 12, [0, 0, 0], 'B');
        $pdf->Text(12, $y + 3, $title);
    }

    private static function tableHeader(TCPDF $pdf, float &$y, array $headers, array $xPositions, array $fill): void
    {
        $y = self::ensurePdfSpace($pdf, $y, 8);
        $pdf->SetFillColor($fill[0], $fill[1], $fill[2]);
        $pdf->Rect(10, $y - 2, 190, 8, 'F');
        self::setText($pdf, 8, [0, 0, 0], 'B');
        foreach ($headers as $index => $header) {
            $pdf->Text($xPositions[$index], $y, $header);
        }
        $y += 8;
    }

    private static function tableRow(TCPDF $pdf, float &$y, array $values, array $xPositions, array $widths, float $lineHeight = 6): void
    {
        $wrapped = [];
        $maxLines = 1;
        foreach ($values as $index => $value) {
            $lines = self::wrapPdfText((string) $value, $widths[$index] ?? 25);
            $wrapped[$index] = $lines;
            $maxLines = max($maxLines, count($lines));
        }

        $y = self::ensurePdfSpace($pdf, $y, $maxLines * $lineHeight);
        self::setText($pdf, 8, [0, 0, 0]);
        foreach ($wrapped as $index => $lines) {
            $pdf->MultiCell($widths[$index] ?? 25, $lineHeight, implode("\n", $lines), 0, 'L', false, 0, $xPositions[$index], $y);
        }
        $y += $maxLines * $lineHeight;
    }

    private static function wrapPdfText(string $text, float $width): array
    {
        $text = trim($text);
        if ($text === '') {
            return [''];
        }

        $maxChars = max(8, (int) floor($width / 2.2));
        $wrapped = wordwrap($text, $maxChars, "\n", true);
        return explode("\n", $wrapped);
    }

    private static function dateBr($date): string
    {
        if (empty($date)) {
            return '';
        }

        return date('d/m/Y H:i', strtotime((string) $date));
    }

    private static function moneyBr(float $value): string
    {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }

    private static function status(int $id, string $status): void
    {
        User::verifyLogin();
        Csrf::validateRequest();

        Viagem::changeStatus($id, $status);
        Response::redirect('/admin/viagens/' . $id);
    }
}
