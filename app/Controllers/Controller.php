<?php
declare(strict_types=1);
namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ApplicationSettings;
use NaijaSolarShop\Services\WhatsAppNumber;

abstract class Controller
{
    protected function view(string $name, array $data = []): void
    {
        try {
            $storedNumber = (new ApplicationSettings())->get(ApplicationSettings::WHATSAPP_BUSINESS_NUMBER) ?? '';
            $data['whatsappNumber'] = WhatsAppNumber::normalize($storedNumber);
        } catch (\Throwable) {
            $data['whatsappNumber'] = null;
        }
        echo View::render($name, $data);
    }
}
