<?php

// app/Http/Controllers/QuoteController.php
namespace App\Http\Controllers;

use App\Http\Requests\QuoteProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use App\Services\WhatsAppService;

class QuoteController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected WhatsAppService $whatsAppService
    ) {}

    public function calculatePrice(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $variations = $request->variations ?? [];
        
        $finalPrice = $this->productService->calculateFinalPrice($product, $variations);
        
        return response()->json([
            'success' => true,
            'final_price' => number_format($finalPrice, 2),
            'final_price_raw' => $finalPrice
        ]);
    }

    public function generateWhatsAppLink(QuoteProductRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        
        $message = $this->whatsAppService->generateQuoteMessage($product, $request->validated());
        
        // Puedes obtener el número de WhatsApp desde la configuración
        $phoneNumber = config('services.whatsapp.number', null);
        
        $whatsappUrl = $this->whatsAppService->generateWhatsAppUrl($message, $phoneNumber);
        
        return redirect($whatsappUrl);
    }
}