<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FoodPlateScannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class FoodScanController extends Controller
{
    public function __construct(private FoodPlateScannerService $scanner)
    {
    }

    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|string|max:6000000',
            'mimeType' => 'nullable|string|in:image/jpeg,image/jpg,image/png,image/webp',
        ]);

        $mimeType = (string) ($request->input('mimeType') ?: 'image/jpeg');
        if ($mimeType === 'image/jpg') {
            $mimeType = 'image/jpeg';
        }

        try {
            $result = $this->scanner->scan((string) $request->input('image'), $mimeType);

            return response()->json($result);
        } catch (RuntimeException $e) {
            $code = $e->getCode();
            $status = in_array($code, [429, 502, 503], true) ? $code : 500;

            return response()->json(['message' => $e->getMessage()], $status);
        }
    }
}
