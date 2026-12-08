<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Models\ApplicationSettings;
use NaijaSolarShop\Models\ProductCatalog;
use NaijaSolarShop\Services\WhatsAppNumber;

final class QuoteController extends Controller
{
    public function whatsapp(string $productIdentifier): never
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');

        try {
            $identifier = rawurldecode($productIdentifier);
            if ($identifier === '' || strlen($identifier) > 120) {
                $this->jsonError(404, 'This solar package could not be found.');
            }

            $product = ProductCatalog::findForEnquiry($identifier);
            if (!$product) $this->jsonError(404, 'This solar package is no longer available in the catalogue.');

            $number = WhatsAppNumber::normalize((new ApplicationSettings())->get(ApplicationSettings::WHATSAPP_BUSINESS_NUMBER) ?? '');
            if (!$number) $this->jsonError(503, 'WhatsApp enquiries are not configured yet. Please contact an advisor or contact our team.');

            $showPrice = (new ApplicationSettings())->productPricesVisible();
            $messageLines = [
                'Hello NaijaSolarShop,',
                '',
                "I'm interested in the following solar package:",
                '',
                'Product: ' . $product['name'],
                'Brand: ' . $product['brand'],
                'Capacity: ' . $product['capacity_value'] . ' ' . $product['capacity_unit'],
            ];
            if ($showPrice) {
                $price = $product['price_ngn'] === null ? 'Price on request' : 'NGN ' . number_format((int) $product['price_ngn']);
                $messageLines[] = 'Listed Price: ' . $price;
            }
            $message = implode("\n", array_merge($messageLines, [
                'Reference: ' . $product['id'],
                '',
                "I'd like to discuss my energy requirements and understand the available options for this package.",
                'Please guide me on the next steps.',
                '',
                'Thank you.',
            ]));

            echo json_encode(['ok' => true, 'url' => 'https://wa.me/' . $number . '?text=' . rawurlencode($message)], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
            exit;
        } catch (\Throwable $error) {
            error_log('[whatsapp quote] ' . $error->getMessage());
            $this->jsonError(503, 'We could not prepare the WhatsApp enquiry. Please try again or contact an advisor.');
        }
    }

    private function jsonError(int $status, string $message): never
    {
        http_response_code($status);
        echo json_encode(['ok' => false, 'message' => $message], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        exit;
    }
}
