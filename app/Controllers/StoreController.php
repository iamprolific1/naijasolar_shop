<?php
declare(strict_types=1);
namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Models\ProductCatalog;
use NaijaSolarShop\Models\FeaturedPackageCatalog;
use NaijaSolarShop\Models\ReviewRepository;
use NaijaSolarShop\Services\InquirySubmissionService;

final class StoreController extends Controller
{
    private function page(string $name, array $data = []): void
    {
        $data['currentPath'] = (new Request())->path();
        $data['flash'] = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        $this->view('pages/' . $name, $data);
    }
    public function home(): void
    {
        $this->page('home', [
            'packageCollections' => FeaturedPackageCatalog::collections(),
            'testimonials' => (new ReviewRepository())->publishedTestimonials(3),
        ]);
    }
    public function shop(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'brand' => (string) ($_GET['brand'] ?? ''),
            'tier' => (string) ($_GET['tier'] ?? ''),
            'capacity' => (string) ($_GET['capacity'] ?? ''),
            'sort' => (string) ($_GET['sort'] ?? ''),
        ];
        if (!in_array($filters['brand'], ['Deye','Growatt','Felicity'], true)) $filters['brand'] = '';
        if (!in_array($filters['tier'], ['Elite','Prime','Core'], true)) $filters['tier'] = '';
        if (!in_array($filters['sort'], ['','price_asc','price_desc'], true)) $filters['sort'] = '';
        $capacities = ProductCatalog::capacities();
        if (!in_array($filters['capacity'], $capacities, true)) $filters['capacity'] = '';
        $catalog=ProductCatalog::paginate(['q'=>$filters['q'],'brand'=>$filters['brand'],'tier'=>$filters['tier'],'capacity'=>$filters['capacity'],'sort'=>$filters['sort']],max(1,(int)($_GET['page']??1)),12);
        $this->page('shop',['products'=>$catalog['products'],'filters'=>$filters,'capacities'=>$capacities,'totalProducts'=>$catalog['total'],'currentPage'=>$catalog['page'],'totalPages'=>$catalog['pages'],'perPage'=>$catalog['perPage']]);
    }
    public function product(string $id): void
    {
        $product = ProductCatalog::find(rawurldecode($id));
        if (!$product) { http_response_code(404); $this->page('not-found'); return; }
        $this->page('product', [
            'product' => $product,
            'relatedProducts' => ProductCatalog::related($product['brand'], $product['id'], 3),
            'productReviews' => (new ReviewRepository())->publishedProductReviews((string) $product['id']),
        ]);
    }
    public function contact(): void
    {
        $requestedProduct = is_string($_GET['product'] ?? null) ? trim($_GET['product']) : '';
        $oldInput = is_array($_SESSION['_inquiry_old'] ?? null) ? $_SESSION['_inquiry_old'] : [];
        $oldProductId = is_string($oldInput['product_id'] ?? null) ? trim($oldInput['product_id']) : '';
        $productLookup = $requestedProduct !== '' ? $requestedProduct : $oldProductId;
        $selectedProduct = $productLookup === '' ? null : ProductCatalog::findForEnquiry($productLookup);
        if (empty($_SESSION['_inquiry_request_token']) || in_array($_SESSION['_inquiry_request_token'], $_SESSION['_inquiry_completed_tokens'] ?? [], true)) {
            $_SESSION['_inquiry_request_token'] = bin2hex(random_bytes(32));
        }
        $this->page('contact', [
            'title' => 'Talk to a solar expert',
            'selectedProduct' => $selectedProduct,
            'productSelectionInvalid' => $productLookup !== '' && $selectedProduct === null,
            'inquiryStates' => InquirySubmissionService::STATES,
            'inquiryTypes' => InquirySubmissionService::ENQUIRY_TYPES,
            'inquiryErrors' => $_SESSION['_inquiry_errors'] ?? [],
            'inquiryOld' => $oldInput,
            'inquiryNotice' => $_SESSION['_inquiry_notice'] ?? null,
            'inquiryRequestToken' => $_SESSION['_inquiry_request_token'],
        ]);
        unset($_SESSION['_inquiry_errors'], $_SESSION['_inquiry_old'], $_SESSION['_inquiry_notice']);
    }
    public function finder(): void { $this->page('finder'); }
    public function affiliate(): void { $this->page('affiliate'); }
    public function about(): void { $this->page('about'); }
    public function faq(): void { $this->page('faq'); }
    public function terms(): void { $this->page('terms'); }
    public function privacy(): void { $this->page('privacy'); }
    public function admin(string $section = ''): void { $this->page($section === '' ? 'admin-login' : 'admin-unavailable'); }
    public function notFound(): void { http_response_code(404); $this->page('not-found'); }
}
