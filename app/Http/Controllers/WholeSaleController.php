<?php

namespace App\Http\Controllers;

use App\Models\wholeSell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class WholeSaleController extends Controller
{
    public function export($id)
    {
        $sell = wholeSell::findOrFail($id);

        $html = view('exports.whole_sell', compact('sell'))->render();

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
            'format' => 'A5-L', 
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->autoLangToFont = true;

        $mpdf->WriteHTML($html);

        $fileName = 'فروش عمده ـ فاکتور نمبر ـ' . $sell->id . '_' . '.pdf';

        return $mpdf->Output($fileName, \Mpdf\Output\Destination::DOWNLOAD);
    }
}
