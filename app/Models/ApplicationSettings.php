<?php
declare(strict_types=1);

namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;

final class ApplicationSettings
{
    public const WHATSAPP_BUSINESS_NUMBER = 'whatsapp_business_number';
    public const PRODUCT_PRICE_VISIBILITY = 'product_price_visibility';

    public function productPricesVisible(): bool
    {
        return $this->get(self::PRODUCT_PRICE_VISIBILITY) !== '0';
    }

    public function get(string $key): ?string
    {
        $statement = Database::connection()->prepare('SELECT setting_value FROM application_settings WHERE setting_key = ? LIMIT 1');
        $statement->execute([$key]);
        $value = $statement->fetchColumn();
        return $value === false ? null : (string) $value;
    }

    public function save(string $key, string $value, int $adminId): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO application_settings (setting_key, setting_value, updated_by_admin_id) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_by_admin_id = VALUES(updated_by_admin_id)'
        );
        $statement->execute([$key, $value, $adminId]);
    }
}
