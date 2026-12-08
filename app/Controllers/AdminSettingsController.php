<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ApplicationSettings;
use NaijaSolarShop\Services\WhatsAppNumber;

final class AdminSettingsController extends Controller
{
    private const WHATSAPP_KEY = ApplicationSettings::WHATSAPP_BUSINESS_NUMBER;

    public function __construct(
        private readonly AdminAuthController $auth = new AdminAuthController(),
        private readonly ApplicationSettings $settings = new ApplicationSettings(),
    ) {
    }

    public function index(): void
    {
        $admin = $this->auth->requireAdmin();
        $savedNumber = $this->settings->get(self::WHATSAPP_KEY);
        $displayNumber = $savedNumber ? '+' . $savedNumber : '';
        $data = [
            'title' => 'Website settings',
            'currentPath' => (new Request())->path(),
            'admin' => $admin,
            'whatsappNumber' => $_SESSION['_admin_whatsapp_old'] ?? $displayNumber,
            'productPricesVisible' => $this->settings->productPricesVisible(),
            'notice' => $_SESSION['_admin_whatsapp_notice'] ?? null,
            'error' => $_SESSION['_admin_whatsapp_error'] ?? null,
            'priceNotice' => $_SESSION['_admin_price_notice'] ?? null,
            'priceError' => $_SESSION['_admin_price_error'] ?? null,
        ];
        unset($_SESSION['_admin_whatsapp_old'], $_SESSION['_admin_whatsapp_notice'], $_SESSION['_admin_whatsapp_error'], $_SESSION['_admin_price_notice'], $_SESSION['_admin_price_error']);
        $content = View::render('admin/whatsapp-settings', $data, false);
        echo View::render('admin/layout', $data + ['content' => $content], false);
    }

    public function saveWhatsApp(): never
    {
        $admin = $this->auth->requireAdmin();
        verify_csrf();

        $input = is_string($_POST['whatsapp_number'] ?? null) ? trim($_POST['whatsapp_number']) : '';
        $normalized = strlen($input) <= 40 ? WhatsAppNumber::normalize($input) : null;
        if ($normalized === null) {
            $_SESSION['_admin_whatsapp_old'] = substr($input, 0, 40);
            $_SESSION['_admin_whatsapp_error'] = 'Enter a valid international phone number (8–15 digits). Nigerian numbers beginning with 0 are accepted and saved with country code 234.';
            Response::redirect('/admin/settings');
        }

        try {
            $this->settings->save(self::WHATSAPP_KEY, $normalized, (int) $admin['id']);
            $_SESSION['_admin_whatsapp_notice'] = 'WhatsApp number saved. New quote enquiries will use +' . $normalized . '.';
        } catch (\Throwable $error) {
            error_log('[admin WhatsApp settings] ' . $error->getMessage());
            $_SESSION['_admin_whatsapp_old'] = '+' . $normalized;
            $_SESSION['_admin_whatsapp_error'] = 'The WhatsApp number could not be saved. Please try again.';
        }
        Response::redirect('/admin/settings');
    }

    public function savePriceVisibility(): never
    {
        $admin = $this->auth->requireAdmin();
        verify_csrf();

        $value = $_POST['product_price_visibility'] ?? null;
        if (!is_string($value) || !in_array($value, ['0', '1'], true)) {
            $_SESSION['_admin_price_error'] = 'Choose whether product prices should be shown publicly.';
            Response::redirect('/admin/settings');
        }

        try {
            $this->settings->save(ApplicationSettings::PRODUCT_PRICE_VISIBILITY, $value, (int) $admin['id']);
            $_SESSION['_admin_price_notice'] = $value === '1'
                ? 'Product prices are now visible on the public website.'
                : 'Product prices are now hidden on the public website.';
        } catch (\Throwable $error) {
            error_log('[admin price visibility] ' . $error->getMessage());
            $_SESSION['_admin_price_error'] = 'The price visibility setting could not be saved. Please try again.';
        }

        Response::redirect('/admin/settings');
    }
}
