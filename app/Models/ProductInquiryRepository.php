<?php
declare(strict_types=1);

namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;
use PDO;

final class ProductInquiryRepository
{
    public function create(array $inquiry): string
    {
        $pdo = Database::connection();
        $reference = 'NSS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $statement = $pdo->prepare(<<<'SQL'
            INSERT INTO product_inquiries (
                inquiry_reference, customer_name, customer_phone, customer_email,
                customer_state, customer_city, property_type, product_id,
                product_name_snapshot, product_brand_snapshot,
                product_capacity_value_snapshot, product_capacity_unit_snapshot,
                enquiry_type, customer_message
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            SQL);
        $statement->execute([
            $reference,
            $inquiry['customer_name'],
            $inquiry['customer_phone'],
            $inquiry['customer_email'],
            $inquiry['customer_state'],
            $inquiry['customer_city'],
            $inquiry['property_type'],
            $inquiry['product']['id'] ?? null,
            $inquiry['product']['name'] ?? null,
            $inquiry['product']['brand'] ?? null,
            $inquiry['product']['capacity_value'] ?? null,
            $inquiry['product']['capacity_unit'] ?? null,
            $inquiry['enquiry_type'],
            $inquiry['customer_message'],
        ]);
        return $reference;
    }

    public function paginate(int $page = 1, int $perPage = 25, string $status = 'all'): array
    {
        $allowedStatuses = ['new', 'contacted', 'in_discussion', 'quoted', 'converted', 'closed'];
        if (!in_array($status, $allowedStatuses, true)) $status = 'all';
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $where = $status === 'all' ? '' : ' WHERE i.enquiry_status = ?';
        $pdo = Database::connection();
        $count = $pdo->prepare('SELECT COUNT(*) FROM product_inquiries i' . $where);
        $status === 'all' ? $count->execute() : $count->execute([$status]);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $statement = $pdo->prepare('SELECT i.*, p.slug AS product_slug, a.display_name AS updated_by_name FROM product_inquiries i LEFT JOIN products p ON p.id = i.product_id LEFT JOIN admin_users a ON a.id = i.updated_by_admin_id' . $where . ' ORDER BY FIELD(i.enquiry_status, \'new\', \'contacted\', \'in_discussion\', \'quoted\', \'converted\', \'closed\'), i.created_at DESC, i.id DESC LIMIT ? OFFSET ?');
        $index = 1;
        if ($status !== 'all') $statement->bindValue($index++, $status, PDO::PARAM_STR);
        $statement->bindValue($index++, $perPage, PDO::PARAM_INT);
        $statement->bindValue($index, ($page - 1) * $perPage, PDO::PARAM_INT);
        $statement->execute();
        return ['items' => $statement->fetchAll(), 'page' => $page, 'pages' => $pages, 'total' => $total, 'status' => $status];
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, min(10, $limit));
        $statement = Database::connection()->query('SELECT inquiry_reference, customer_name, customer_city, product_name_snapshot, enquiry_status, created_at FROM product_inquiries ORDER BY created_at DESC, id DESC LIMIT ' . $limit);
        return $statement->fetchAll();
    }

    public function updateStatus(int $id, string $status, int $adminId): bool
    {
        if (!in_array($status, ['new', 'contacted', 'in_discussion', 'quoted', 'converted', 'closed'], true)) return false;
        $statement = Database::connection()->prepare('UPDATE product_inquiries SET enquiry_status = ?, updated_by_admin_id = ? WHERE id = ?');
        $statement->execute([$status, $adminId, $id]);
        if ($statement->rowCount() > 0) return true;
        $exists = Database::connection()->prepare('SELECT 1 FROM product_inquiries WHERE id = ? LIMIT 1');
        $exists->execute([$id]);
        return (bool) $exists->fetchColumn();
    }
}
