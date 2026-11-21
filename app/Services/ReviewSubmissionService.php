<?php
declare(strict_types=1);

namespace NaijaSolarShop\Services;

use NaijaSolarShop\Models\ReviewRepository;

final class ReviewSubmissionService
{
    private const SESSION_LIMIT = 3;
    private const WINDOW_SECONDS = 3600;

    public function __construct(private readonly ReviewRepository $reviews)
    {
    }

    /**
     * @return array{values: array<string, mixed>, errors: array<string, string>, old: array<string, string>}
     */
    public function validate(array $input): array
    {
        $name = $this->text($input, 'customer_name');
        $email = $this->text($input, 'customer_email');
        $title = $this->text($input, 'title');
        $comment = $this->text($input, 'comment');
        $product = $this->text($input, 'product_id');
        $orderReference = strtoupper($this->text($input, 'order_reference_submitted'));
        $ratingRaw = $input['rating'] ?? null;
        $rating = is_scalar($ratingRaw) ? filter_var((string) $ratingRaw, FILTER_VALIDATE_INT) : false;
        $consent = isset($input['publication_consent']) && (string) $input['publication_consent'] === '1';

        $old = [
            'customer_name' => $name,
            'customer_email' => $email,
            'title' => $title,
            'comment' => $comment,
            'product_id' => $product,
            'order_reference_submitted' => $orderReference,
            'rating' => $rating === false ? '' : (string) $rating,
            'publication_consent' => $consent ? '1' : '',
        ];
        $errors = [];

        foreach (['customer_name' => $name, 'customer_email' => $email, 'title' => $title, 'comment' => $comment, 'order_reference_submitted' => $orderReference] as $field => $value) {
            if (preg_match('//u', $value) !== 1) $errors[$field] = 'Enter valid text using standard characters.';
        }
        if ($name === '') $errors['customer_name'] = 'Enter the name you would like shown if your review is approved.';
        elseif ($this->length($name) > 190) $errors['customer_name'] = 'Keep your name to 190 characters or fewer.';

        if ($email !== '' && (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) {
            $errors['customer_email'] = 'Enter a valid email address or leave this field blank.';
        }
        if ($title !== '' && $this->length($title) > 160) $errors['title'] = 'Keep the title to 160 characters or fewer.';
        if ($comment === '') $errors['comment'] = 'Write a few words about your experience.';
        elseif ($this->length($comment) < 10) $errors['comment'] = 'Please add a little more detail (at least 10 characters).';
        elseif ($this->length($comment) > 3000) $errors['comment'] = 'Keep your review to 3,000 characters or fewer.';

        if ($rating === false || $rating < 1 || $rating > 5) $errors['rating'] = 'Choose a rating from 1 to 5 stars.';

        if ($product !== '' && $this->reviews->productId($product) === null) {
            $errors['product_id'] = 'Choose a product from the list, or select general service feedback.';
        }
        if ($orderReference !== '' && (strlen($orderReference) > 40 || preg_match('/^[A-Z0-9-]+$/', $orderReference) !== 1)) {
            $errors['order_reference_submitted'] = 'Use only letters, numbers and hyphens in the order reference.';
        }
        if (!$consent) $errors['publication_consent'] = 'Confirm that your name and feedback may be shown if the review is approved.';

        return [
            'values' => [
                'product_id' => $product === '' ? null : $this->reviews->productId($product),
                'order_reference_submitted' => $orderReference === '' ? null : $orderReference,
                'customer_name' => $name,
                'customer_email' => $email === '' ? null : $email,
                'rating' => $rating === false ? null : $rating,
                'title' => $title === '' ? null : $title,
                'comment' => $comment,
                'publication_consent_at' => $consent ? gmdate('Y-m-d H:i:s') : null,
            ],
            'errors' => $errors,
            'old' => $old,
        ];
    }

    public function isRateLimited(array $session): bool
    {
        $rate = $session['_review_rate_limit'] ?? null;
        if (!is_array($rate) || !isset($rate['started_at'], $rate['count'])) return false;
        if (time() - (int) $rate['started_at'] >= self::WINDOW_SECONDS) return false;
        return (int) $rate['count'] >= self::SESSION_LIMIT;
    }

    public function recordSuccessfulSubmission(array &$session): void
    {
        $rate = $session['_review_rate_limit'] ?? null;
        if (!is_array($rate) || !isset($rate['started_at'], $rate['count']) || time() - (int) $rate['started_at'] >= self::WINDOW_SECONDS) {
            $rate = ['started_at' => time(), 'count' => 0];
        }
        $rate['count'] = (int) $rate['count'] + 1;
        $session['_review_rate_limit'] = $rate;
    }

    private function text(array $input, string $key): string
    {
        $value = $input[$key] ?? '';
        if (!is_string($value) && !is_numeric($value)) return '';
        $value = trim((string) $value);
        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }
}
