<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ProductInquiryRepository;

final class AdminInquiryController extends Controller
{
    private const STATUSES = ['new', 'contacted', 'in_discussion', 'quoted', 'converted', 'closed'];

    public function __construct(
        private readonly AdminAuthController $auth = new AdminAuthController(),
        private readonly ProductInquiryRepository $inquiries = new ProductInquiryRepository(),
    ) {
    }

    public function index(): void
    {
        $admin = $this->auth->requireAdmin();
        $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : 'all';
        if ($status !== 'all' && !in_array($status, self::STATUSES, true)) $status = 'all';
        $requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $queue = $this->inquiries->paginate($requestedPage === false ? 1 : max(1, (int) $requestedPage), 25, $status);
        $data = [
            'title' => 'Customer enquiries',
            'currentPath' => (new Request())->path(),
            'admin' => $admin,
            'queue' => $queue,
            'statuses' => self::STATUSES,
            'notice' => $_SESSION['_admin_inquiry_notice'] ?? null,
            'error' => $_SESSION['_admin_inquiry_error'] ?? null,
        ];
        unset($_SESSION['_admin_inquiry_notice'], $_SESSION['_admin_inquiry_error']);
        $content = View::render('admin/inquiries', $data, false);
        echo View::render('admin/layout', $data + ['content' => $content], false);
    }

    public function updateStatus(string $id): never
    {
        $admin = $this->auth->requireAdmin();
        verify_csrf();
        $inquiryId = filter_var($id, FILTER_VALIDATE_INT);
        $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
        if ($inquiryId === false || $inquiryId < 1 || !in_array($status, self::STATUSES, true)) {
            $_SESSION['_admin_inquiry_error'] = 'The status update was invalid.';
        } else {
            try {
                if ($this->inquiries->updateStatus((int) $inquiryId, $status, (int) $admin['id'])) {
                    $_SESSION['_admin_inquiry_notice'] = 'Enquiry status updated.';
                } else {
                    $_SESSION['_admin_inquiry_error'] = 'The enquiry was not found or its status is already current.';
                }
            } catch (\Throwable $error) {
                error_log('[admin inquiry update] ' . $error->getMessage());
                $_SESSION['_admin_inquiry_error'] = 'The enquiry status could not be updated. Please try again.';
            }
        }
        Response::redirect('/admin/inquiries');
    }
}
