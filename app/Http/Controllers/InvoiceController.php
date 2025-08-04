<?php

namespace App\Http\Controllers;

use App\Models\RetailSell;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class RetailSellPrintController extends Controller
{
    public function export($id)
    {
        $sell = RetailSell::findOrFail($id);

        $html = view('exports.retail-sell', compact('sell'))->render();

        mb_internal_encoding('UTF-8');

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'fontDir' => array_merge($fontDirs, [public_path('fonts')]),
            'fontdata' => $fontData + [
                'scheherazade' => ['R' => 'ScheherazadeNew-Medium.ttf'],
            ],
            'default_font' => 'scheherazade',
            'mode' => 'utf-8',
            'format' => 'A5-L', // حالت افقی و A5
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->autoLangToFont = true;

        $mpdf->WriteHTML($html);

        $fileName = 'retail_sell_' . $sell->id . '_' . time() . '.pdf';

        return $mpdf->Output($fileName, \Mpdf\Output\Destination::DOWNLOAD);
    }
}
