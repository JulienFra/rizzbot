<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Services\PersonalDataExport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExportController extends Controller
{
    public function __invoke(Request $request, PersonalDataExport $export): StreamedResponse
    {
        $data = $export->for($request->user());

        return response()->streamDownload(
            fn () => print (json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)),
            'rizzbot-mes-donnees.json',
            ['Content-Type' => 'application/json', 'Cache-Control' => 'no-store'],
        );
    }
}
