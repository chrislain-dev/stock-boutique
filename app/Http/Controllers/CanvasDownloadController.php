<?php

namespace App\Http\Controllers;

use App\Services\ExcelCanvasService;

class CanvasDownloadController extends Controller
{
    public function __construct(private ExcelCanvasService $canvas) {}

    public function productModel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return $this->canvas->generateProductModelCanvas();
    }

    public function product(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return $this->canvas->generateProductCanvas();
    }

    public function reseller(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return $this->canvas->generateResellerCanvas();
    }

    public function supplier(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return $this->canvas->generateSupplierCanvas();
    }
}
