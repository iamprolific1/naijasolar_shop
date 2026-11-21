<?php
declare(strict_types=1);

namespace NaijaSolarShop\Services;

use NaijaSolarShop\Models\ProductCatalog;

final class InquirySubmissionService
{
    public const STATES = [
        'Abia','Adamawa','Akwa Ibom','Anambra','Bauchi','Bayelsa','Benue','Borno','Cross River','Delta','Ebonyi','Edo','Ekiti','Enugu','Federal Capital Territory','Gombe','Imo','Jigawa','Kaduna','Kano','Katsina','Kebbi','Kogi','Kwara','Lagos','Nasarawa','Niger','Ogun','Ondo','Osun','Oyo','Plateau','Rivers','Sokoto','Taraba','Yobe','Zamfara',
    ];

    public const ENQUIRY_TYPES = [
        'understand_package' => 'I need help understanding this package',
        'customize_package' => 'I want to customise this package',
        'installation_guidance' => 'I need installation guidance',
        'suitability' => 'I want to know if this suits my energy needs',
        'other' => 'Other',
    ];

    public function validate(array $input): array
    {
        $errors = [];
        $old = [];
        foreach (['customer_name', 'customer_phone', 'customer_email', 'customer_state', 'customer_city', 'property_type', 'enquiry_type', 'customer_message', 'product_id'] as $key) {
            $old[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }

        $length = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
        $name = $old['customer_name'];
        if ($length($name) < 2 || $length($name) > 190) $errors['customer_name'] = 'Enter your name (2–190 characters).';

        $phone = $old['customer_phone'];
        if ($phone === '' || $length($phone) > 32 || !preg_match('/^[+0-9().\s-]{7,32}$/D', $phone) || strlen(preg_replace('/\D+/', '', $phone) ?? '') < 7) {
            $errors['customer_phone'] = 'Enter a valid phone number with at least 7 digits.';
        }

        $email = $old['customer_email'];
        if ($email !== '' && (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) $errors['customer_email'] = 'Enter a valid email address or leave this field blank.';

        if (!in_array($old['customer_state'], self::STATES, true)) $errors['customer_state'] = 'Choose a state or the Federal Capital Territory.';
        if ($length($old['customer_city']) < 2 || $length($old['customer_city']) > 120) $errors['customer_city'] = 'Enter your city or area (2–120 characters).';
        if (!in_array($old['property_type'], ['residential', 'commercial'], true)) $errors['property_type'] = 'Choose residential or commercial.';
        if (!array_key_exists($old['enquiry_type'], self::ENQUIRY_TYPES)) $errors['enquiry_type'] = 'Choose the kind of guidance you need.';

        $message = $old['customer_message'];
        if ($length($message) < 5 || $length($message) > 5000) $errors['customer_message'] = 'Add a short note about your requirements (5–5,000 characters).';

        $product = null;
        if ($old['product_id'] !== '') {
            if (strlen($old['product_id']) > 120) {
                $errors['product_id'] = 'The selected package could not be found. You can continue with a general enquiry.';
            } else {
                $product = ProductCatalog::findForEnquiry($old['product_id']);
                if (!$product) $errors['product_id'] = 'The selected package is no longer available. You can continue with a general enquiry.';
            }
        }

        return [
            'errors' => $errors,
            'old' => $old,
            'values' => [
                'customer_name' => $name,
                'customer_phone' => $phone,
                'customer_email' => $email === '' ? null : $email,
                'customer_state' => $old['customer_state'],
                'customer_city' => $old['customer_city'],
                'property_type' => $old['property_type'],
                'enquiry_type' => $old['enquiry_type'],
                'customer_message' => $message,
                'product' => $product,
            ],
            'product' => $product,
        ];
    }

    public function rateLimited(array $session, int $now): bool
    {
        $submissions = is_array($session['_inquiry_submissions'] ?? null) ? $session['_inquiry_submissions'] : [];
        $recent = array_filter($submissions, static fn($time): bool => is_int($time) && $time > $now - 3600);
        return count($recent) >= 3;
    }

    public function recordSubmission(array &$session, int $now): void
    {
        $submissions = is_array($session['_inquiry_submissions'] ?? null) ? $session['_inquiry_submissions'] : [];
        $recent = array_values(array_filter($submissions, static fn($time): bool => is_int($time) && $time > $now - 3600));
        $recent[] = $now;
        $session['_inquiry_submissions'] = $recent;
    }
}
