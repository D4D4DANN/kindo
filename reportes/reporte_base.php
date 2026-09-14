<?php
require_once __DIR__ . '/fpdf.php';

/**
 * Plantilla base de los reportes PDF de Kindo.
 */
class ServiciosPDF extends FPDF{
    public $tituloReporte;
    public $subtituloReporte;

    public function __construct($orientacion, $titulo, $subtitulo = ''){
        parent::__construct($orientacion, 'mm', 'Letter');

        $this->tituloReporte = $titulo;
        $this->subtituloReporte = $subtitulo;

        $this->SetMargins(14, 46, 14);
        $this->SetAutoPageBreak(true, 18);
        $this->AliasNbPages();
    }

    public function Header(){
        $anchoPagina = $this->GetPageWidth();

        // Franja institucional.
        $this->SetFillColor(30, 64, 175);
        $this->Rect(0, 0, $anchoPagina, 34, 'F');

        // Variante clara del logotipo, preparada para la franja institucional.
        $logo = dirname(__DIR__) . '/assets/img/logo-kindo-oscuro.png';

        if (file_exists($logo)) {
            $this->Image($logo, 14, 7, 54);
        }

        // Título del reporte.
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 18);
        $this->SetXY(75, 7);
        $this->Cell(
            $anchoPagina - 89,
            9,
            $this->txt($this->tituloReporte),
            0,
            1,
            'R'
        );

        if ($this->subtituloReporte !== '') {
            $this->SetFont('Arial', '', 9.5);
            $this->SetXY(75, 20);
            $this->Cell(
                $anchoPagina - 89,
                6,
                $this->txt($this->subtituloReporte),
                0,
                1,
                'R'
            );
        }

        $this->SetY(45);
    }

    public function Footer(){
        $this->SetY(-14);
        $this->SetDrawColor(191, 219, 254);
        $this->Line(
            14,
            $this->GetY(),
            $this->GetPageWidth() - 14,
            $this->GetY()
        );

        $this->SetY(-11);
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(100, 116, 139);

        $texto = 'Kindo · Página '
            . $this->PageNo()
            . '/{nb} · '
            . date('d/m/Y H:i');

        $this->Cell(0, 6, $this->txt($texto), 0, 0, 'C');
    }

    public function txt($texto){
        $texto = (string)($texto ?? '');
        $convertido = @iconv(
            'UTF-8',
            'ISO-8859-1//TRANSLIT',
            $texto
        );

        return $convertido !== false ? $convertido : $texto;
    }

    public function resumen($texto){
        $this->SetFillColor(239, 246, 255);
        $this->SetDrawColor(191, 219, 254);
        $this->SetTextColor(30, 64, 175);
        $this->SetFont('Arial', '', 9);
        $this->MultiCell(0, 6, $this->txt($texto), 1, 'L', true);
        $this->Ln(6);
    }

    public function encabezadoTabla($headers, $widths){
        $this->SetFillColor(219, 234, 254);
        $this->SetDrawColor(96, 165, 250);
        $this->SetTextColor(30, 64, 175);
        $this->SetFont('Arial', 'B', 8.2);

        foreach ($headers as $indice => $encabezado) {
            $this->Cell(
                $widths[$indice],
                8,
                $this->txt($encabezado),
                1,
                0,
                'L',
                true
            );
        }

        $this->Ln();
    }

    public function filaTabla($data, $widths, $aligns = [], $fill = false){
        if ($this->GetY() > $this->GetPageHeight() - 25) {
            $this->AddPage();
        }

        if ($fill) {
            $this->SetFillColor(248, 250, 252);
        } else {
            $this->SetFillColor(255, 255, 255);
        }

        $this->SetDrawColor(203, 213, 225);
        $this->SetTextColor(15, 23, 42);
        $this->SetFont('Arial', '', 7.3);

        foreach ($data as $indice => $valor) {
            $alineacion = $aligns[$indice] ?? 'L';
            $texto = $this->cortar($valor, $widths[$indice]);

            $this->Cell(
                $widths[$indice],
                7,
                $this->txt($texto),
                1,
                0,
                $alineacion,
                true
            );
        }

        $this->Ln();
    }

    private function cortar($texto, $width){
        $texto = trim((string)($texto ?? ''));

        if ($texto === '') {
            return 'N/A';
        }

        $maximo = $width - 3;

        if ($this->GetStringWidth($this->txt($texto)) <= $maximo) {
            return $texto;
        }

        while (
            strlen($texto) > 0
            && $this->GetStringWidth($this->txt($texto . '...')) > $maximo
        ) {
            $texto = function_exists('mb_substr')
                ? mb_substr($texto, 0, -1, 'UTF-8')
                : substr($texto, 0, -1);
        }

        return $texto . '...';
    }
}
?>
