<?php

namespace App\Http\Controllers;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResponseController extends Controller
{
    public function response(Request $request): Response {
        return response('hello response');
    }

    public function header(Request $request): Response {
        $body = [
            'firstName' => 'Rifki',
            'lastName' => 'Afandi'
        ];

        return response(json_encode($body), 200)->header('Content-Type', 'application/json')->withHeaders([
            'Author' => 'Rifki Jaya Afandi',
            'App' => 'Belajar Laravel'
        ]);
    }

    public function responseView(Request $request): Response {
        return response()->view('hello', [
            'name' => 'Rifki'
        ]);
    }

    public function responseJson(Request $request): JsonResponse {
        $body = [
            'firstName' => 'Rifki',
            'lastName' => 'Afandi'
        ];

        return response()->json($body);
    }

    public function responseFile(Request $request): BinaryFileResponse {
        return response()->file(storage_path('app/public/pictures/rifki.jpg'));
    }

    public function responseDonwload(Request $request): BinaryFileResponse {
        return response()->download(storage_path('app/public/pictures/rifki.jpg'));
    }
}

