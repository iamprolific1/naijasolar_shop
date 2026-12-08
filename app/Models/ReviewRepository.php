<?php
declare(strict_types=1);

namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;

final class ReviewRepository
{
    public function productChoices(): array
    {
        return Database::connection()->query(
            'SELECT slug AS id, name, brand, capacity_value, capacity_unit FROM products WHERE is_active = 1 ORDER BY capacity_value, brand'
        )->fetchAll();
    }

    public function productId(string $candidate): ?string
    {
        $statement = Database::connection()->prepare('SELECT id FROM products WHERE (id = ? OR slug = ?) AND is_active = 1 LIMIT 1');
        $statement->execute([$candidate, $candidate]);
        $id = $statement->fetchColumn();
        return $id === false ? null : (string) $id;
    }

    public function productSlug(string $candidate): ?string
    {
        $statement = Database::connection()->prepare('SELECT slug FROM products WHERE (id = ? OR slug = ?) AND is_active = 1 LIMIT 1');
        $statement->execute([$candidate, $candidate]);
        $slug = $statement->fetchColumn();
        return $slug === false ? null : (string) $slug;
    }

    public function create(array $review): int
    {
        $statement = Database::connection()->prepare(<<<'SQL'
            INSERT INTO reviews (
                product_id, order_reference_submitted, customer_name, customer_email,
                rating, title, comment, publication_status, verification_status,
                publication_consent_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'unverified', ?)
            SQL);
        $statement->execute([
            $review['product_id'],
            $review['order_reference_submitted'],
            $review['customer_name'],
            $review['customer_email'],
            $review['rating'],
            $review['title'],
            $review['comment'],
            $review['publication_consent_at'],
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    /** Returns only customer stories that have both verified authenticity and publication consent. */
    public function publishedTestimonials(int $limit = 3): array
    {
        $pdo = Database::connection();
        $criteria = "r.publication_status = 'approved' AND r.verification_status = 'verified' AND r.publication_consent_at IS NOT NULL";
        $summary = $pdo->query('SELECT COUNT(*) AS review_count, AVG(r.rating) AS average_rating FROM reviews r WHERE ' . $criteria)->fetch();
        $limit = min(12, max(1, $limit));
        $statement = $pdo->prepare('SELECT r.customer_name, r.rating, r.title, r.comment, r.created_at, p.name AS product_name FROM reviews r LEFT JOIN products p ON p.id = r.product_id WHERE r.publication_status = \'approved\' AND r.verification_status = \'verified\' AND r.publication_consent_at IS NOT NULL ORDER BY r.created_at DESC, r.id DESC LIMIT ?');
        $statement->bindValue(1, $limit, \PDO::PARAM_INT);
        $statement->execute();
        return [
            'count' => (int) ($summary['review_count'] ?? 0),
            'average' => $summary['average_rating'] === null ? null : (float) $summary['average_rating'],
            'items' => $statement->fetchAll(),
        ];
    }

    /** Returns a product's public review summary and content without private submission fields. */
    public function publishedProductReviews(string $productId, int $limit = 5): array
    {
        $pdo = Database::connection();
        $summaryStatement = $pdo->prepare("SELECT COUNT(*) AS review_count, AVG(rating) AS average_rating FROM reviews WHERE product_id = ? AND publication_status = 'approved' AND verification_status = 'verified' AND publication_consent_at IS NOT NULL");
        $summaryStatement->execute([$productId]);
        $summary = $summaryStatement->fetch();
        $limit = min(20, max(1, $limit));
        $statement = $pdo->prepare("SELECT r.customer_name, r.rating, r.title, r.comment, r.created_at FROM reviews r WHERE r.product_id = ? AND r.publication_status = 'approved' AND r.verification_status = 'verified' AND r.publication_consent_at IS NOT NULL ORDER BY r.created_at DESC, r.id DESC LIMIT ?");
        $statement->bindValue(1, $productId, \PDO::PARAM_STR);
        $statement->bindValue(2, $limit, \PDO::PARAM_INT);
        $statement->execute();
        return [
            'count' => (int) ($summary['review_count'] ?? 0),
            'average' => $summary['average_rating'] === null ? null : (float) $summary['average_rating'],
            'items' => $statement->fetchAll(),
        ];
    }

    /** Returns the public review index and a count/average summary from the same publishable set. */
    public function publishedReviewsPage(int $page, int $perPage = 10, int $rating = 0, string $productId = ''): array
    {
        $pdo = Database::connection();
        $criteria = "r.publication_status = 'approved' AND r.verification_status = 'verified' AND r.publication_consent_at IS NOT NULL";
        $summary = $pdo->query('SELECT COUNT(*) AS review_count, AVG(r.rating) AS average_rating FROM reviews r WHERE ' . $criteria)->fetch();
        $filters = [];
        $filterValues = [];
        if ($rating >= 1 && $rating <= 5) { $filters[] = 'r.rating = ?'; $filterValues[] = $rating; }
        if ($productId !== '') { $filters[] = 'r.product_id = ?'; $filterValues[] = $productId; }
        $where = $criteria . ($filters === [] ? '' : ' AND ' . implode(' AND ', $filters));
        $countStatement = $pdo->prepare('SELECT COUNT(*) FROM reviews r WHERE ' . $where);
        $countStatement->execute($filterValues);
        $filteredCount = (int) $countStatement->fetchColumn();
        $pages = max(1, (int) ceil($filteredCount / $perPage));
        $page = min(max(1, $page), $pages);
        $statement = $pdo->prepare('SELECT r.customer_name, r.rating, r.title, r.comment, r.created_at, p.name AS product_name FROM reviews r LEFT JOIN products p ON p.id = r.product_id WHERE ' . $where . ' ORDER BY r.created_at DESC, r.id DESC LIMIT ? OFFSET ?');
        $index = 1;
        foreach ($filterValues as $value) $statement->bindValue($index++, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        $statement->bindValue($index++, $perPage, \PDO::PARAM_INT);
        $statement->bindValue($index, ($page - 1) * $perPage, \PDO::PARAM_INT);
        $statement->execute();
        return [
            'count' => (int) ($summary['review_count'] ?? 0),
            'average' => $summary['average_rating'] === null ? null : (float) $summary['average_rating'],
            'filteredCount' => $filteredCount,
            'reviews' => $statement->fetchAll(),
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
            'filters' => ['rating' => $rating, 'product' => $productId],
        ];
    }

    public function moderationQueue(string $status, int $page, int $perPage = 20): array
    {
        $pdo = Database::connection();
        $where = $status === 'all' ? '' : 'WHERE r.publication_status = ?';
        $count = $pdo->prepare('SELECT COUNT(*) FROM reviews r ' . $where);
        $status === 'all' ? $count->execute() : $count->execute([$status]);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $sql = 'SELECT r.id, r.product_id, r.order_reference_submitted, r.customer_name, r.customer_email, r.rating, r.title, r.comment, r.publication_status, r.verification_status, r.verified_at, r.verification_method, r.admin_notes, r.publication_consent_at, r.created_at, p.name AS product_name, p.brand AS product_brand, a.display_name AS verified_by_name FROM reviews r LEFT JOIN products p ON p.id = r.product_id LEFT JOIN admin_users a ON a.id = r.verified_by_admin_id ' . $where . ' ORDER BY FIELD(r.publication_status, \'pending\', \'rejected\', \'approved\'), r.created_at DESC LIMIT ? OFFSET ?';
        $statement = $pdo->prepare($sql);
        $index = 1;
        if ($status !== 'all') $statement->bindValue($index++, $status, \PDO::PARAM_STR);
        $statement->bindValue($index++, $perPage, \PDO::PARAM_INT);
        $statement->bindValue($index, ($page - 1) * $perPage, \PDO::PARAM_INT);
        $statement->execute();
        $reviews = $statement->fetchAll();
        $reviewIds = array_map(static fn(array $review): int => (int) $review['id'], $reviews);
        return ['reviews' => $reviews, 'history' => $this->moderationHistory($reviewIds), 'page' => $page, 'pages' => $pages, 'total' => $total, 'status' => $status];
    }

    /** @param list<int> $reviewIds @return array<int, list<array<string, mixed>>> */
    private function moderationHistory(array $reviewIds): array
    {
        if ($reviewIds === []) return [];
        $placeholders = implode(',', array_fill(0, count($reviewIds), '?'));
        $statement = Database::connection()->prepare('SELECT h.review_id, h.action, h.previous_publication_status, h.new_publication_status, h.previous_verification_status, h.new_verification_status, h.verification_method, h.note, h.created_at, a.display_name AS admin_name FROM review_moderation_events h INNER JOIN admin_users a ON a.id = h.admin_user_id WHERE h.review_id IN (' . $placeholders . ') ORDER BY h.created_at DESC, h.id DESC');
        $statement->execute($reviewIds);
        $history = [];
        foreach ($statement->fetchAll() as $event) $history[(int) $event['review_id']][] = $event;
        return $history;
    }

    /** Administrator list for the audit log, including inactive admins with historical events. */
    public function moderationAdministrators(): array
    {
        return Database::connection()->query(<<<'SQL'
            SELECT DISTINCT a.id, a.display_name
            FROM review_moderation_events h
            INNER JOIN admin_users a ON a.id = h.admin_user_id
            ORDER BY a.display_name, a.id
            SQL)->fetchAll();
    }

    /** @return array{events: list<array<string, mixed>>, page: int, pages: int, total: int, filters: array<string, mixed>} */
    public function moderationActivity(array $filters, int $page, int $perPage = 25): array
    {
        $pdo = Database::connection();
        $where = [];
        $values = [];
        if (($filters['from'] ?? '') !== '') { $where[] = 'h.created_at >= ?'; $values[] = $filters['from'] . ' 00:00:00'; }
        if (($filters['to'] ?? '') !== '') { $where[] = 'h.created_at < DATE_ADD(?, INTERVAL 1 DAY)'; $values[] = $filters['to'] . ' 00:00:00'; }
        if (($filters['action'] ?? '') !== '') { $where[] = 'h.action = ?'; $values[] = $filters['action']; }
        if ((int) ($filters['admin_id'] ?? 0) > 0) { $where[] = 'h.admin_user_id = ?'; $values[] = (int) $filters['admin_id']; }
        $clause = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);
        $count = $pdo->prepare('SELECT COUNT(*) FROM review_moderation_events h' . $clause);
        $count->execute($values);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $sql = 'SELECT h.id, h.review_id, h.action, h.previous_publication_status, h.new_publication_status, h.previous_verification_status, h.new_verification_status, h.verification_method, h.note, h.created_at, a.display_name AS admin_name, r.customer_name, p.name AS product_name FROM review_moderation_events h INNER JOIN admin_users a ON a.id = h.admin_user_id INNER JOIN reviews r ON r.id = h.review_id LEFT JOIN products p ON p.id = r.product_id' . $clause . ' ORDER BY h.created_at DESC, h.id DESC LIMIT ? OFFSET ?';
        $statement = $pdo->prepare($sql);
        $index = 1;
        foreach ($values as $value) $statement->bindValue($index++, $value, is_int($value) ? \PDO::PARAM_INT : \PDO::PARAM_STR);
        $statement->bindValue($index++, $perPage, \PDO::PARAM_INT);
        $statement->bindValue($index, ($page - 1) * $perPage, \PDO::PARAM_INT);
        $statement->execute();
        return ['events' => $statement->fetchAll(), 'page' => $page, 'pages' => $pages, 'total' => $total, 'filters' => $filters];
    }

    public function moderate(int $reviewId, int $adminId, string $action, string $method, string $note): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('SELECT publication_status, verification_status, verified_by_admin_id, verified_at, verification_method, admin_notes, publication_consent_at FROM reviews WHERE id = ? FOR UPDATE');
            $statement->execute([$reviewId]);
            $review = $statement->fetch();
            if (!$review) throw new \DomainException('This review could not be found.');

            $publication = (string) $review['publication_status'];
            $verification = (string) $review['verification_status'];
            $verifiedBy = $review['verified_by_admin_id'];
            $verifiedAt = $review['verified_at'];
            $verificationMethod = $review['verification_method'];
            switch ($action) {
                case 'verify':
                    if ($publication !== 'pending' || $verification !== 'unverified') throw new \DomainException('Only pending, unverified reviews can be verified.');
                    if (!in_array($method, ['order_reference', 'installation_record', 'customer_follow_up', 'other'], true)) throw new \DomainException('Choose how authenticity was checked.');
                    $noteLength = function_exists('mb_strlen') ? mb_strlen($note, 'UTF-8') : strlen($note);
                    if ($noteLength < 10) throw new \DomainException('Add at least 10 characters describing the evidence checked.');
                    $verification = 'verified';
                    $verifiedBy = $adminId;
                    $verifiedAt = gmdate('Y-m-d H:i:s');
                    $verificationMethod = $method;
                    break;
                case 'approve':
                    if ($publication !== 'pending' || $verification !== 'verified') throw new \DomainException('Verify a pending review before approving it.');
                    if (empty($review['publication_consent_at'])) throw new \DomainException('Publication consent is not recorded. Contact the customer for consent before approving this review.');
                    $publication = 'approved';
                    break;
                case 'reject':
                    if ($publication === 'rejected') throw new \DomainException('This review is already rejected.');
                    $publication = 'rejected';
                    break;
                case 'reopen':
                    if ($publication !== 'rejected') throw new \DomainException('Only rejected reviews can be reopened.');
                    $publication = 'pending';
                    break;
                case 'unverify':
                    if ($verification !== 'verified') throw new \DomainException('This review is not verified.');
                    $verification = 'unverified';
                    $verifiedBy = null;
                    $verifiedAt = null;
                    $verificationMethod = null;
                    if ($publication === 'approved') $publication = 'pending';
                    break;
                default:
                    throw new \DomainException('Choose a supported moderation action.');
            }

            $effectiveNote = $note === '' ? $review['admin_notes'] : $note;
            $update = $pdo->prepare('UPDATE reviews SET publication_status = ?, verification_status = ?, verified_by_admin_id = ?, verified_at = ?, verification_method = ?, admin_notes = ? WHERE id = ?');
            $update->execute([$publication, $verification, $verifiedBy, $verifiedAt, $verificationMethod, $effectiveNote, $reviewId]);
            $event = $pdo->prepare('INSERT INTO review_moderation_events (review_id, admin_user_id, action, previous_publication_status, new_publication_status, previous_verification_status, new_verification_status, verification_method, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $event->execute([$reviewId, $adminId, $action, $review['publication_status'], $publication, $review['verification_status'], $verification, $action === 'verify' ? $method : null, $note === '' ? null : $note]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }
}
