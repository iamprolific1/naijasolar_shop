<?php
declare(strict_types=1);

namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;
use PDO;

final class ProductManagementRepository
{
    public function paginate(array $filters, int $page = 1, int $perPage = 20): array
    {
        $where = [];
        $values = [];
        if (($filters['status'] ?? 'active') !== 'all') {
            $where[] = 'is_active = ?';
            $values[] = ($filters['status'] ?? 'active') === 'archived' ? 0 : 1;
        }
        if (($filters['brand'] ?? '') !== '') { $where[] = 'brand = ?'; $values[] = $filters['brand']; }
        if (($filters['q'] ?? '') !== '') { $where[] = '(name LIKE ? OR brand LIKE ? OR slug LIKE ? OR inverter_model LIKE ?)'; $term = '%' . trim($filters['q']) . '%'; array_push($values, $term, $term, $term, $term); }
        $clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $pdo = Database::connection();
        $count = $pdo->prepare('SELECT COUNT(*) FROM products' . $clause);
        $count->execute($values);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $order=match($filters['sort']??'newest'){'name_asc'=>'name ASC','price_asc'=>'price_ngn IS NULL, price_ngn ASC, name ASC','price_desc'=>'price_ngn IS NULL, price_ngn DESC, name ASC',default=>'created_at DESC, name ASC'};
        $statement = $pdo->prepare('SELECT id, slug, name, brand, tier, capacity_value, capacity_unit, image_url, price_ngn, is_active, created_at FROM products' . $clause . ' ORDER BY is_active DESC, ' . $order . ' LIMIT ? OFFSET ?');
        $i = 1;
        foreach ($values as $value) $statement->bindValue($i++, $value);
        $statement->bindValue($i++, $perPage, PDO::PARAM_INT);
        $statement->bindValue($i, ($page - 1) * $perPage, PDO::PARAM_INT);
        $statement->execute();
        return ['items' => $statement->fetchAll(), 'page' => $page, 'pages' => $pages, 'total' => $total];
    }

    public function find(string $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? ProductCatalog::decode($row) : null;
    }

    public function slugExists(string $slug, ?string $exceptId = null): bool
    {
        $stmt = Database::connection()->prepare('SELECT 1 FROM products WHERE slug = ? AND (? IS NULL OR id <> ?) LIMIT 1');
        $stmt->execute([$slug, $exceptId, $exceptId]);
        return (bool) $stmt->fetchColumn();
    }

    public function save(array $product, bool $create): void
    {
        $columns = ['slug','name','brand','tier','capacity_value','capacity_unit','summary','description','inverter_model','specifications','included','powers','requirements','limitations','monitoring','generator_support','parallel_expansion','image_url','price_ngn','pricing_status','pricing_sources','pricing_researched_at','pricing_notes','verification_status','availability_status'];
        $values = [];
        foreach ($columns as $column) {
            $value = $product[$column] ?? null;
            if (in_array($column, ['specifications','included','powers','requirements','limitations','pricing_sources'], true)) $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $values[] = $value;
        }
        if ($create) {
            $stmt = Database::connection()->prepare('INSERT INTO products (id,' . implode(',', $columns) . ',is_active) VALUES (' . implode(',', array_fill(0, count($columns) + 2, '?')) . ')');
            $stmt->execute(array_merge([$product['id']], $values, [1]));
            return;
        }
        $set = implode(',', array_map(static fn(string $column): string => $column . ' = ?', $columns));
        $stmt = Database::connection()->prepare('UPDATE products SET ' . $set . ' WHERE id = ?');
        $stmt->execute([...$values, $product['id']]);
    }

    public function setActive(string $id, bool $active): bool
    {
        $stmt = Database::connection()->prepare('UPDATE products SET is_active = ? WHERE id = ?');
        $stmt->execute([$active ? 1 : 0, $id]);
        return $stmt->rowCount() > 0 || $this->find($id) !== null;
    }

    public function dashboardMetrics(): array
    {
        $pdo = Database::connection();
        return [
            'active_products' => (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn(),
            'inquiries' => (int) $pdo->query('SELECT COUNT(*) FROM product_inquiries')->fetchColumn(),
            'new_inquiries' => (int) $pdo->query("SELECT COUNT(*) FROM product_inquiries WHERE enquiry_status = 'new'")->fetchColumn(),
            'approved_reviews' => (int) $pdo->query("SELECT COUNT(*) FROM reviews WHERE publication_status = 'approved' AND verification_status = 'verified' AND publication_consent_at IS NOT NULL")->fetchColumn(),
            'active_subscribers' => (int) $pdo->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE status = 'active'")->fetchColumn(),
        ];
    }

    public function recentProducts(int $limit = 5): array
    {
        $limit = max(1, min(10, $limit));
        return Database::connection()->query('SELECT id, name, brand, capacity_value, capacity_unit, price_ngn, created_at FROM products ORDER BY created_at DESC LIMIT ' . $limit)->fetchAll();
    }
}
