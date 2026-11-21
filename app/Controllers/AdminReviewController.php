<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ReviewRepository;

final class AdminReviewController extends Controller
{
    private AdminAuthController $auth;
    private ReviewRepository $reviews;

    public function __construct()
    {
        $this->auth = new AdminAuthController();
        $this->reviews = new ReviewRepository();
    }

    public function index(): void
    {
        $admin = $this->auth->requireAdmin();
        $status = (string) ($_GET['status'] ?? 'pending');
        if (!in_array($status, ['pending', 'approved', 'rejected', 'all'], true)) $status = 'pending';
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $queue = $this->reviews->moderationQueue($status, $page === false ? 1 : max(1, (int) $page));
        $data = [
            'title' => 'Review moderation',
            'currentPath' => (new Request())->path(),
            'admin' => $admin,
            'queue' => $queue,
            'notice' => $_SESSION['_admin_review_notice'] ?? null,
            'error' => $_SESSION['_admin_review_error'] ?? null,
        ];
        unset($_SESSION['_admin_review_notice'], $_SESSION['_admin_review_error']);
        $content = View::render('admin/reviews', $data, false);
        echo View::render('admin/layout', $data + ['content' => $content], false);
    }

    public function activity(): void
    {
        $admin = $this->auth->requireAdmin();
        $administratorOptions = $this->reviews->moderationAdministrators();
        $requestedAdmin = filter_var($_GET['admin_id'] ?? 0, FILTER_VALIDATE_INT);
        $adminId = $requestedAdmin === false ? 0 : max(0, (int) $requestedAdmin);
        if ($adminId > 0 && !in_array($adminId, array_map(static fn(array $item): int => (int) $item['id'], $administratorOptions), true)) $adminId = 0;
        $action = is_string($_GET['action'] ?? null) ? $_GET['action'] : '';
        if (!in_array($action, ['', 'verify', 'approve', 'reject', 'unverify', 'reopen'], true)) $action = '';
        $from = is_string($_GET['from'] ?? null) && $this->validDate($_GET['from']) ? $_GET['from'] : '';
        $to = is_string($_GET['to'] ?? null) && $this->validDate($_GET['to']) ? $_GET['to'] : '';
        $filterNotice = null;
        if ($from !== '' && $to !== '' && $from > $to) {
            $from = $to = '';
            $filterNotice = 'The start date must be on or before the end date. Date filters were cleared.';
        }
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $filters = ['from' => $from, 'to' => $to, 'action' => $action, 'admin_id' => $adminId];
        $activity = $this->reviews->moderationActivity($filters, $page === false ? 1 : max(1, (int) $page));
        $data = [
            'title' => 'Moderation activity',
            'currentPath' => (new Request())->path(),
            'admin' => $admin,
            'activity' => $activity,
            'administratorOptions' => $administratorOptions,
            'filterNotice' => $filterNotice,
        ];
        $content = View::render('admin/activity', $data, false);
        echo View::render('admin/layout', $data + ['content' => $content], false);
    }

    private function validDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    public function moderate(string $id): never
    {
        $admin = $this->auth->requireAdmin();
        verify_csrf();
        $reviewId = filter_var($id, FILTER_VALIDATE_INT);
        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
        $method = is_string($_POST['verification_method'] ?? null) ? $_POST['verification_method'] : '';
        $note = is_string($_POST['note'] ?? null) ? trim($_POST['note']) : '';
        $noteLength = function_exists('mb_strlen') ? mb_strlen($note, 'UTF-8') : strlen($note);
        if ($reviewId === false || $reviewId < 1 || $noteLength > 2000) {
            $_SESSION['_admin_review_error'] = 'The moderation request is invalid. Keep notes to 2,000 characters.';
        } else {
            try {
                $this->reviews->moderate((int) $reviewId, (int) $admin['id'], $action, $method, $note);
                $_SESSION['_admin_review_notice'] = 'Review updated.';
            } catch (\DomainException $error) {
                $_SESSION['_admin_review_error'] = $error->getMessage();
            } catch (\PDOException $error) {
                error_log('[admin review moderation] ' . $error->getMessage());
                $_SESSION['_admin_review_error'] = 'We could not save this moderation change. Verify the review status and required consent, then try again.';
            }
        }
        Response::redirect('/admin/reviews');
    }
}
