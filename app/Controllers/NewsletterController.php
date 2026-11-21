<?php
declare(strict_types=1);
namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Database;
use NaijaSolarShop\Models\NewsletterRepository;
use NaijaSolarShop\Services\NewsletterMailer;

final class NewsletterController extends Controller
{
    public function __construct(private readonly NewsletterRepository $subscribers=new NewsletterRepository(),private readonly NewsletterMailer $mailer=new NewsletterMailer()) {}

    public function subscribe(): never
    {
        verify_csrf();header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
        if (trim((string)($_POST['website']??''))!=='') $this->reply(200,['ok'=>true,'message'=>'If the address can be subscribed, a confirmation email will arrive shortly.']);
        $now=time();$recent=array_filter($_SESSION['_newsletter_requests']??[],static fn($v)=>is_int($v)&&$v>$now-3600);
        if(count($recent)>=3){http_response_code(429);$this->reply(429,['ok'=>false,'message'=>'Please wait before requesting another confirmation email.']);}
        $email=is_string($_POST['email']??null)?strtolower(trim($_POST['email'])):'';
        if(strlen($email)>254||filter_var($email,FILTER_VALIDATE_EMAIL)===false){http_response_code(422);$this->reply(422,['ok'=>false,'message'=>'Enter a valid email address.']);}
        if(($_POST['consent']??'')!=='1'){http_response_code(422);$this->reply(422,['ok'=>false,'message'=>'Please confirm that you want to receive these email updates.']);}
        try {
            if(!$this->subscribers->canSendConfirmation($email))$this->reply(200,['ok'=>true,'message'=>'If the address can be subscribed, a confirmation email will arrive shortly.']);
            $raw=bin2hex(random_bytes(32));$unsubscribe=bin2hex(random_bytes(32));
            $this->subscribers->createPending($email,hash('sha256',$raw),hash('sha256',$unsubscribe),'homepage_newsletter');
            $base=rtrim((string)(require BASE_PATH.'/config/app.php')['url'],'/');
            $confirm=$base.'/newsletter/confirm?token='.rawurlencode($raw);
            $unsubscribeUrl=$base.'/newsletter/unsubscribe?token='.rawurlencode($unsubscribe);
            $this->mailer->sendConfirmation($email,$confirm,$unsubscribeUrl);
            $_SESSION['_newsletter_requests'][]=$now;
            $this->reply(200,['ok'=>true,'message'=>'Check your inbox for a confirmation link. Your subscription becomes active after you confirm.']);
        } catch(\Throwable $error) {
            error_log('[newsletter subscribe] '.$error->getMessage());http_response_code(503);
            $this->reply(503,['ok'=>false,'message'=>'We could not send a confirmation email right now. Please try again later.']);
        }
    }

    public function confirm(): void
    {
        $token=is_string($_GET['token']??null)?$_GET['token']:'';$ok=preg_match('/^[a-f0-9]{64}$/D',$token)===1&&$this->subscribers->confirm(hash('sha256',$token));
        $this->view('pages/newsletter-result',['title'=>'Newsletter confirmation','success'=>$ok,'heading'=>$ok?'You’re subscribed':'This confirmation link is invalid or expired.','message'=>$ok?'Thanks for confirming. You’ll receive practical solar tips, product updates and expert insights from NaijaSolarShop.':'Request a new confirmation from the newsletter form and use the latest email link.']);
    }

    public function unsubscribe(): void
    {
        $token=is_string($_GET['token']??null)?$_GET['token']:'';$ok=preg_match('/^[a-f0-9]{64}$/D',$token)===1&&$this->subscribers->unsubscribe(hash('sha256',$token));
        $this->view('pages/newsletter-result',['title'=>'Newsletter preferences','success'=>$ok,'heading'=>$ok?'You have unsubscribed':'This unsubscribe link is invalid or already used.','message'=>$ok?'You will not receive further newsletter campaigns from NaijaSolarShop.':'Please contact support@naijasolarshop.com if you need help.']);
    }

    private function reply(int $status,array $payload): never {http_response_code($status);echo json_encode($payload,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT);exit;}
}
