<?php

namespace App\Services;

class NumberFormatService
{
    /**
     * Format currency
     *
     * @param float $amount
     * @param string $locale
     * @return string
     */
    public function formatCurrency($amount, $locale = 'id')
    {
        return format_currency($amount, $locale);
    }

    /**
     * Format number
     *
     * @param float $number
     * @param int $decimalPlaces
     * @param string $locale
     * @return string
     */
    public function formatNumber($number, $decimalPlaces = null, $locale = 'id')
    {
        return format_number($number, $decimalPlaces, $locale);
    }

    /**
     * Format percentage
     *
     * @param float $number
     * @param int $decimalPlaces
     * @return string
     */
    public function formatPercentage($number, $decimalPlaces = null)
    {
        return format_percentage($number, $decimalPlaces);
    }

    /**
     * Format weight
     *
     * @param float $weight
     * @param int $decimalPlaces
     * @return string
     */
    public function formatWeight($weight, $decimalPlaces = null)
    {
        return format_weight($weight, $decimalPlaces);
    }

    /**
     * Format dimension
     *
     * @param float $dimension
     * @param int $decimalPlaces
     * @return string
     */
    public function formatDimension($dimension, $decimalPlaces = null)
    {
        return format_dimension($dimension, $decimalPlaces);
    }

    /**
     * Format quantity
     *
     * @param int $quantity
     * @return string
     */
    public function formatQuantity($quantity)
    {
        return format_quantity($quantity);
    }

    /**
     * Format phone number
     *
     * @param string $phone
     * @param bool $showCountryCode
     * @return string
     */
    public function formatPhone($phone, $showCountryCode = null)
    {
        return format_phone($phone, $showCountryCode);
    }

    /**
     * Format file size
     *
     * @param int $bytes
     * @return string
     */
    public function formatFileSize($bytes)
    {
        return format_file_size($bytes);
    }

    /**
     * Generate invoice number
     *
     * @param int $sequence
     * @return string
     */
    public function generateInvoiceNumber($sequence)
    {
        return generate_invoice_number($sequence);
    }

    /**
     * Generate order number
     *
     * @param int $sequence
     * @return string
     */
    public function generateOrderNumber($sequence)
    {
        return generate_order_number($sequence);
    }

    /**
     * Generate work order number
     *
     * @param int $sequence
     * @return string
     */
    public function generateWorkOrderNumber($sequence)
    {
        return generate_work_order_number($sequence);
    }

    /**
     * Parse formatted number
     *
     * @param string $formattedNumber
     * @param string $locale
     * @return float
     */
    public function parseNumber($formattedNumber, $locale = 'id')
    {
        return parse_number($formattedNumber, $locale);
    }

    /**
     * Parse formatted currency
     *
     * @param string $formattedCurrency
     * @param string $locale
     * @return float
     */
    public function parseCurrency($formattedCurrency, $locale = 'id')
    {
        return parse_currency($formattedCurrency, $locale);
    }

    /**
     * Get configuration for specific format
     *
     * @param string $format
     * @param string $locale
     * @return array
     */
    public function getConfig($format, $locale = 'id')
    {
        return config("format.locale.{$locale}.{$format}", config("format.{$format}"));
    }

    /**
     * Format multiple values at once
     *
     * @param array $data
     * @param array $formats
     * @param string $locale
     * @return array
     */
    public function formatMultiple($data, $formats, $locale = 'id')
    {
        $formatted = [];

        foreach ($formats as $field => $format) {
            if (isset($data[$field])) {
                switch ($format['type']) {
                    case 'currency':
                        $formatted[$field] = $this->formatCurrency($data[$field], $locale);
                        break;
                    case 'number':
                        $decimalPlaces = $format['decimal_places'] ?? null;
                        $formatted[$field] = $this->formatNumber($data[$field], $decimalPlaces, $locale);
                        break;
                    case 'percentage':
                        $decimalPlaces = $format['decimal_places'] ?? null;
                        $formatted[$field] = $this->formatPercentage($data[$field], $decimalPlaces);
                        break;
                    case 'weight':
                        $decimalPlaces = $format['decimal_places'] ?? null;
                        $formatted[$field] = $this->formatWeight($data[$field], $decimalPlaces);
                        break;
                    case 'dimension':
                        $decimalPlaces = $format['decimal_places'] ?? null;
                        $formatted[$field] = $this->formatDimension($data[$field], $decimalPlaces);
                        break;
                    case 'quantity':
                        $formatted[$field] = $this->formatQuantity($data[$field]);
                        break;
                    case 'phone':
                        $showCountryCode = $format['show_country_code'] ?? null;
                        $formatted[$field] = $this->formatPhone($data[$field], $showCountryCode);
                        break;
                }
            }
        }

        return $formatted;
    }

    /**
     * Parse multiple formatted values at once
     *
     * @param array $data
     * @param array $formats
     * @param string $locale
     * @return array
     */
    public function parseMultiple($data, $formats, $locale = 'id')
    {
        $parsed = [];

        foreach ($formats as $field => $format) {
            if (isset($data[$field])) {
                switch ($format['type']) {
                    case 'currency':
                        $parsed[$field] = $this->parseCurrency($data[$field], $locale);
                        break;
                    case 'number':
                        $parsed[$field] = $this->parseNumber($data[$field], $locale);
                        break;
                }
            }
        }

        return $parsed;
    }

    /**
     * Validate if a string matches the expected format
     *
     * @param string $value
     * @param string $format
     * @param string $locale
     * @return bool
     */
    public function validateFormat($value, $format, $locale = 'id')
    {
        $config = $this->getConfig($format, $locale);

        switch ($format) {
            case 'currency':
                $pattern = '/^' . preg_quote($config['symbol']) . '\s*[\d' . preg_quote($config['thousands_separator']) . ']+' . preg_quote($config['decimal_separator']) . '?\d*$/';
                return preg_match($pattern, $value);
            case 'number':
                $pattern = '/^[\d' . preg_quote($config['thousands_separator']) . ']+' . preg_quote($config['decimal_separator']) . '?\d*$/';
                return preg_match($pattern, $value);
            case 'phone':
                $pattern = '/^\+?[\d\s\-\(\)]+$/';
                return preg_match($pattern, $value);
            default:
                return true;
        }
    }

    /**
     * Get available locales
     *
     * @return array
     */
    public function getAvailableLocales()
    {
        return array_keys(config('format.locale', []));
    }

    /**
     * Get available formats
     *
     * @return array
     */
    public function getAvailableFormats()
    {
        return array_keys(config('format', []));
    }
} 