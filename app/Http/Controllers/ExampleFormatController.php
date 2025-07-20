<?php

namespace App\Http\Controllers;

use App\Services\NumberFormatService;
use Illuminate\Http\Request;

class ExampleFormatController extends Controller
{
    protected $numberFormatService;

    public function __construct(NumberFormatService $numberFormatService)
    {
        $this->numberFormatService = $numberFormatService;
    }

    /**
     * Display examples of number formatting
     */
    public function index()
    {
        $examples = [
            'currency' => [
                'raw' => 1500000,
                'formatted' => $this->numberFormatService->formatCurrency(1500000),
                'formatted_en' => $this->numberFormatService->formatCurrency(1500000, 'en'),
            ],
            'number' => [
                'raw' => 1234.5678,
                'formatted' => $this->numberFormatService->formatNumber(1234.5678),
                'formatted_3_decimal' => $this->numberFormatService->formatNumber(1234.5678, 3),
                'formatted_en' => $this->numberFormatService->formatNumber(1234.5678, 2, 'en'),
            ],
            'percentage' => [
                'raw' => 25.5,
                'formatted' => $this->numberFormatService->formatPercentage(25.5),
                'formatted_1_decimal' => $this->numberFormatService->formatPercentage(25.5, 1),
            ],
            'weight' => [
                'raw' => 2.5,
                'formatted' => $this->numberFormatService->formatWeight(2.5),
                'formatted_2_decimal' => $this->numberFormatService->formatWeight(2.5, 2),
            ],
            'dimension' => [
                'raw' => 150.75,
                'formatted' => $this->numberFormatService->formatDimension(150.75),
                'formatted_1_decimal' => $this->numberFormatService->formatDimension(150.75, 1),
            ],
            'quantity' => [
                'raw' => 1234,
                'formatted' => $this->numberFormatService->formatQuantity(1234),
            ],
            'phone' => [
                'raw' => '081234567890',
                'formatted' => $this->numberFormatService->formatPhone('081234567890'),
                'formatted_no_country' => $this->numberFormatService->formatPhone('081234567890', false),
            ],
            'file_size' => [
                'raw' => 1048576,
                'formatted' => $this->numberFormatService->formatFileSize(1048576),
            ],
            'document_numbers' => [
                'invoice' => $this->numberFormatService->generateInvoiceNumber(1),
                'order' => $this->numberFormatService->generateOrderNumber(1),
                'work_order' => $this->numberFormatService->generateWorkOrderNumber(1),
            ],
        ];

        return view('example-format.index', compact('examples'));
    }

    /**
     * Show form for testing number parsing
     */
    public function showParseForm()
    {
        return view('example-format.parse-form');
    }

    /**
     * Parse formatted numbers
     */
    public function parseNumbers(Request $request)
    {
        $request->validate([
            'currency' => 'required|string',
            'number' => 'required|string',
            'percentage' => 'required|string',
        ]);

        $parsed = [
            'currency' => [
                'input' => $request->input('currency'),
                'parsed' => $this->numberFormatService->parseCurrency($request->input('currency')),
                'is_valid' => $this->numberFormatService->validateFormat($request->input('currency'), 'currency'),
            ],
            'number' => [
                'input' => $request->input('number'),
                'parsed' => $this->numberFormatService->parseNumber($request->input('number')),
                'is_valid' => $this->numberFormatService->validateFormat($request->input('number'), 'number'),
            ],
            'percentage' => [
                'input' => $request->input('percentage'),
                'parsed' => $this->numberFormatService->parseNumber(str_replace('%', '', $request->input('percentage'))),
                'is_valid' => $this->numberFormatService->validateFormat($request->input('percentage'), 'number'),
            ],
        ];

        return view('example-format.parse-result', compact('parsed'));
    }

    /**
     * Show multiple format example
     */
    public function multipleFormat()
    {
        $data = [
            'price' => 1500000,
            'quantity' => 1234,
            'weight' => 2.5,
            'discount' => 15.5,
            'dimension' => 150.75,
            'phone' => '081234567890',
        ];

        $formats = [
            'price' => ['type' => 'currency'],
            'quantity' => ['type' => 'quantity'],
            'weight' => ['type' => 'weight'],
            'discount' => ['type' => 'percentage'],
            'dimension' => ['type' => 'dimension'],
            'phone' => ['type' => 'phone', 'show_country_code' => true],
        ];

        $formatted = $this->numberFormatService->formatMultiple($data, $formats);

        return view('example-format.multiple', compact('data', 'formatted'));
    }

    /**
     * Show configuration
     */
    public function showConfig()
    {
        $config = [
            'currency' => $this->numberFormatService->getConfig('currency'),
            'number' => $this->numberFormatService->getConfig('number'),
            'percentage' => $this->numberFormatService->getConfig('percentage'),
            'weight' => $this->numberFormatService->getConfig('weight'),
            'dimension' => $this->numberFormatService->getConfig('dimension'),
            'quantity' => $this->numberFormatService->getConfig('quantity'),
            'phone' => $this->numberFormatService->getConfig('phone'),
            'file_size' => $this->numberFormatService->getConfig('file_size'),
            'custom' => $this->numberFormatService->getConfig('custom'),
        ];

        $availableLocales = $this->numberFormatService->getAvailableLocales();
        $availableFormats = $this->numberFormatService->getAvailableFormats();

        return view('example-format.config', compact('config', 'availableLocales', 'availableFormats'));
    }

    /**
     * API endpoint for formatting numbers
     */
    public function apiFormat(Request $request)
    {
        $request->validate([
            'type' => 'required|in:currency,number,percentage,weight,dimension,quantity,phone,file_size',
            'value' => 'required',
            'locale' => 'sometimes|string',
            'decimal_places' => 'sometimes|integer|min:0|max:10',
        ]);

        $type = $request->input('type');
        $value = $request->input('value');
        $locale = $request->input('locale', 'id');
        $decimalPlaces = $request->input('decimal_places');

        try {
            switch ($type) {
                case 'currency':
                    $formatted = $this->numberFormatService->formatCurrency($value, $locale);
                    break;
                case 'number':
                    $formatted = $this->numberFormatService->formatNumber($value, $decimalPlaces, $locale);
                    break;
                case 'percentage':
                    $formatted = $this->numberFormatService->formatPercentage($value, $decimalPlaces);
                    break;
                case 'weight':
                    $formatted = $this->numberFormatService->formatWeight($value, $decimalPlaces);
                    break;
                case 'dimension':
                    $formatted = $this->numberFormatService->formatDimension($value, $decimalPlaces);
                    break;
                case 'quantity':
                    $formatted = $this->numberFormatService->formatQuantity($value);
                    break;
                case 'phone':
                    $formatted = $this->numberFormatService->formatPhone($value);
                    break;
                case 'file_size':
                    $formatted = $this->numberFormatService->formatFileSize($value);
                    break;
                default:
                    return response()->json(['error' => 'Invalid format type'], 400);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'original' => $value,
                    'formatted' => $formatted,
                    'type' => $type,
                    'locale' => $locale,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * API endpoint for parsing formatted numbers
     */
    public function apiParse(Request $request)
    {
        $request->validate([
            'type' => 'required|in:currency,number',
            'value' => 'required|string',
            'locale' => 'sometimes|string',
        ]);

        $type = $request->input('type');
        $value = $request->input('value');
        $locale = $request->input('locale', 'id');

        try {
            switch ($type) {
                case 'currency':
                    $parsed = $this->numberFormatService->parseCurrency($value, $locale);
                    break;
                case 'number':
                    $parsed = $this->numberFormatService->parseNumber($value, $locale);
                    break;
                default:
                    return response()->json(['error' => 'Invalid parse type'], 400);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'formatted' => $value,
                    'parsed' => $parsed,
                    'type' => $type,
                    'locale' => $locale,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
} 