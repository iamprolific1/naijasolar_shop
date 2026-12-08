<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Models\ReviewRepository;
use NaijaSolarShop\Services\ReviewSubmissionService;

final class ReviewController extends Controller
{
    private ReviewRepository $reviews;
    private ReviewSubmissionService $submission;

    public function __construct()
    {
        $this->reviews = new ReviewRepository();
        $this->submission = new ReviewSubmissionService($this->reviews);
    }

    public function form(): void
    {
        $oldInput = is_array($_SESSION['_review_old'] ?? null) ? $_SESSION['_review_old'] : [];
        $requestedProduct = is_string($_GET['product'] ?? null) ? trim($_GET['product']) : '';
        if (isset($oldInput['product_id']) && is_string($oldInput['product_id'])) {
            $oldInput['product_id'] = $this->reviews->productSlug($oldInput['product_id']) ?? $oldInput['product_id'];
        }
        $requestedProductSlug = $requestedProduct !== '' ? $this->reviews->productSlug($requestedProduct) : null;
        if (!array_key_exists('product_id', $oldInput) && $requestedProductSlug !== null) {
            $oldInput['product_id'] = $requestedProductSlug;
        }
        $data = [
            'title' => 'Share your experience',
            'currentPath' => (new Request())->path(),
            'products' => $this->reviews->productChoices(),
            'reviewErrors' => $_SESSION['_review_errors'] ?? [],
            'reviewOld' => $oldInput,
            'reviewNotice' => $_SESSION['_review_notice'] ?? null,
        ];
        unset($_SESSION['_review_errors'], $_SESSION['_review_old'], $_SESSION['_review_notice']);
        $this->view('pages/review-form', $data);
    }

    public function publicIndex(): void
    {
        $requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $page = $requestedPage === false ? 1 : max(1, (int) $requestedPage);
        $requestedRating = filter_var($_GET['rating'] ?? 0, FILTER_VALIDATE_INT);
        $rating = $requestedRating !== false && $requestedRating >= 1 && $requestedRating <= 5 ? (int) $requestedRating : 0;
        $requestedProduct = is_string($_GET['product'] ?? null) ? trim($_GET['product']) : '';
        $productId = $requestedProduct !== '' ? ($this->reviews->productId($requestedProduct) ?? '') : '';
        $this->view('pages/reviews', [
            'title' => 'Verified customer stories',
            'currentPath' => (new Request())->path(),
            'reviewPage' => $this->reviews->publishedReviewsPage($page, 10, $rating, $productId),
            'reviewProducts' => $this->reviews->productChoices(),
        ]);
    }

    public function submit(): never
    {
        verify_csrf();

        if (trim((string) ($_POST['company_website'] ?? '')) !== '') {
            $_SESSION['_review_notice'] = 'Thank you for sharing your feedback. It has been received for review.';
            Response::redirect('/reviews/new');
        }

        if ($this->submission->isRateLimited($_SESSION)) {
            $_SESSION['_review_errors'] = ['form' => 'You have reached the submission limit for this session. Please try again in about an hour.'];
            $_SESSION['_review_old'] = $this->oldInput($_POST);
            Response::redirect('/reviews/new');
        }

        $result = $this->submission->validate($_POST);
        if ($result['errors'] !== []) {
            $_SESSION['_review_errors'] = $result['errors'];
            $_SESSION['_review_old'] = $result['old'];
            Response::redirect('/reviews/new');
        }

        $this->reviews->create($result['values']);
        $this->submission->recordSuccessfulSubmission($_SESSION);
        $_SESSION['_review_notice'] = 'Thank you for sharing your feedback. We will review it before it appears publicly.';
        Response::redirect('/reviews/new');
    }

    private function oldInput(array $input): array
    {
        $old = [];
        foreach (['customer_name','customer_email','title','comment','product_id','order_reference_submitted','rating','publication_consent'] as $key) {
            if (isset($input[$key]) && is_scalar($input[$key])) $old[$key] = (string) $input[$key];
        }
        return $old;
    }
}
