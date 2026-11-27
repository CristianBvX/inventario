<?php

namespace backend\services\reportes;

use kartik\mpdf\Pdf;
use Yii;
use yii\web\Controller;

/**
 * Servicio responsable de exportar reportes en distintos formatos.
 */
class ReportExportService
{
    public const PERFIL_ESTANDAR = 'estandar';
    public const PERFIL_INVENTARIO_SIGE = 'inventario-sige';

    /**
     * Genera un PDF a partir de la vista y parametros provistos.
     */
    public function generarPdf(
        string $titulo,
        string $vista,
        array $params,
        Controller $controller,
        string $perfil = self::PERFIL_ESTANDAR
    ): string
    {
        $content = $controller->renderPartial($vista, $params);
        $esInventarioSige = $perfil === self::PERFIL_INVENTARIO_SIGE;
        $pdf = new Pdf([
            'mode' => Pdf::MODE_CORE,
            'format' => $esInventarioSige ? Pdf::FORMAT_LETTER : Pdf::FORMAT_A4,
            'orientation' => $esInventarioSige ? Pdf::ORIENT_LANDSCAPE : Pdf::ORIENT_PORTRAIT,
            'marginTop' => $esInventarioSige ? 28 : 20,
            'marginBottom' => $esInventarioSige ? 18 : 20,
            'marginLeft' => $esInventarioSige ? 12 : 15,
            'marginRight' => $esInventarioSige ? 12 : 15,
            'content' => $content,
            'cssFile' => $this->cssFileForView($vista, $esInventarioSige),
            'options' => [
                'title' => $titulo,
            ],
            'methods' => [
                'SetHeader' => [
                    $esInventarioSige
                        ? '|SIE JDRH | ' . $titulo . '|'
                        : '||' . $titulo . '||',
                ],
                'SetFooter' => [
                    $esInventarioSige
                        ? '|Observaciones del inventario del SIGE | Página {PAGENO} de {nbpg}|'
                        : '||Reportes oficiales | ' . date('Y-m-d H:i') . '||',
                ],
            ],
        ]);

        return $pdf->render();
    }

    private function cssFileForView(string $vista, bool $esInventarioSige = false): array
    {
        $fileName = basename($vista);
        $cssFiles = ['@backend/views/reportes/pdf/css/base.css'];

        if ($esInventarioSige) {
            $cssFiles[] = '@backend/views/reportes/pdf/css/inventario-sige.css';
        }

        if (!empty($fileName)) {
            $viewAlias = '@backend/views/reportes/pdf/css/' . $fileName . '.css';
            $viewPath = Yii::getAlias($viewAlias);
            if (file_exists($viewPath)) {
                $cssFiles[] = $viewAlias;
            }
        }

        return $cssFiles;
    }
}
