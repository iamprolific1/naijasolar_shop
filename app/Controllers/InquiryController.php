<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Models\ProductInquiryRepository;
use NaijaSolarShop\Services\InquirySubmissionService;

final class InquiryController extends Controller
{
    public function __construct(
        private readonly InquirySubmissionService $submission = new InquirySubmissionService(),
        private readonly ProductInquiryRepository $inquiries = new ProductInquiryRepository(),
    ) {
    }

    public function submit(): never
    {
        verify_csrf();
        $json = $this->wantsJson();

        $requestToken = is_string($_POST['_inquiry_request_token'] ?? null) ? $_POST['_inquiry_request_token'] : '';
        $knownToken = is_string($_SESSION['_inquiry_request_token'] ?? null) ? $_SESSION['_inquiry_request_token'] : '';
        $completedTokens = is_array($_SESSION['_inquiry_completed_tokens'] ?? null) ? $_SESSION['_inquiry_completed_tokens'] : [];
        if ($requestToken !== '' && in_array($requestToken, $completedTokens, true)) {
            $message = 'This enquiry was already received. Our team will follow up shortly.';
            if ($json) Response::json(['ok'=>true,'duplicate'=>true,'message'=>$message]);
            $_SESSION['_inquiry_notice'] = $message;
            Response::redirect('/inquiry?sent=1');
        }
        if ($requestToken === '' || $knownToken === '' || !hash_equals($knownToken, $requestToken)) {
            $freshToken=bin2hex(random_bytes(32));
            $_SESSION['_inquiry_request_token']=$freshToken;
            $message='This enquiry form session was refreshed. Please submit your details again.';
            if ($json) Response::json(['ok'=>false,'message'=>$message,'requestToken'=>$freshToken],409);
            $_SESSION['_inquiry_errors'] = ['form' => $message];
            $_SESSION['_inquiry_old'] = $this->oldInput($_POST);
            $this->redirectBack(null);
        }

        $now = time();
        if ($this->submission->rateLimited($_SESSION, $now)) {
            $message='You have reached the enquiry limit for this session. Please try again in about an hour.';
            if ($json) Response::json(['ok'=>false,'message'=>$message],429);
            $_SESSION['_inquiry_errors'] = ['form' => $message];
            $_SESSION['_inquiry_old'] = $this->oldInput($_POST);
            $this->redirectBack(null);
        }

        try {
            $result = $this->submission->validate($_POST);
        } catch (\Throwable $error) {
            error_log('[inquiry validation] ' . $error->getMessage());
            $message='We could not check your selected package right now. Please try again.';
            if ($json) Response::json(['ok'=>false,'message'=>$message],503);
            $_SESSION['_inquiry_errors'] = ['form' => $message];
            $_SESSION['_inquiry_old'] = $this->oldInput($_POST);
            $this->redirectBack(null);
        }

        if ($result['errors'] !== []) {
            error_log('[inquiry validation] rejected fields: ' . implode(',', array_keys($result['errors'])));
            if ($json) Response::json(['ok'=>false,'message'=>'Please correct the highlighted fields and submit again.','errors'=>$result['errors']],422);
            $_SESSION['_inquiry_errors'] = $result['errors'];
            $_SESSION['_inquiry_old'] = $result['old'];
            $this->redirectBack($result['product']);
        }

        try {
            $nextRequestToken=bin2hex(random_bytes(32));
            $reference = $this->inquiries->create($result['values']);
            $this->submission->recordSubmission($_SESSION, $now);
            $completedTokens[] = $requestToken;
            $_SESSION['_inquiry_completed_tokens'] = array_slice(array_values(array_unique($completedTokens)), -20);
            $_SESSION['_inquiry_request_token'] = $nextRequestToken;
            $message='Your enquiry has been received. Our team can now follow up with you.';
            if ($json) Response::json(['ok'=>true,'message'=>$message,'reference'=>$reference],201);
            $_SESSION['_inquiry_notice'] = $message . ' Reference: ' . $reference . '.';
            Response::redirect('/inquiry?sent=1');
        } catch (\Throwable $error) {
            error_log('[inquiry create] ' . $error->getMessage());
            $message='We could not save your enquiry. Please try again or contact our team. If it continues, contact support and mention that no reference was shown.';
            if ($json) Response::json(['ok'=>false,'message'=>$message],503);
            $_SESSION['_inquiry_errors'] = ['form' => $message];
            $_SESSION['_inquiry_old'] = $result['old'];
            $this->redirectBack($result['product']);
        }
    }

    private function wantsJson(): bool
    {
        return str_contains(strtolower((string)($_SERVER['HTTP_ACCEPT']??'')),'application/json');
    }

    private function redirectBack(?array $product): never
    {
        $path = $product ? '/inquiry?product=' . rawurlencode((string) $product['slug']) : '/inquiry';
        Response::redirect($path);
    }

    private function oldInput(array $input): array
    {
        $old = [];
        foreach (['customer_name', 'customer_phone', 'customer_email', 'customer_state', 'customer_city', 'property_type', 'enquiry_type', 'customer_message', 'product_id'] as $key) {
            $old[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }
        return $old;
    }
}
