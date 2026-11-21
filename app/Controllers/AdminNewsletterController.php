<?php
declare(strict_types=1);
namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\NewsletterRepository;

final class AdminNewsletterController extends Controller
{
    public function __construct(private readonly AdminAuthController $auth=new AdminAuthController(),private readonly NewsletterRepository $subscribers=new NewsletterRepository()){}
    public function index(): void
    {
        $admin=$this->auth->requireAdmin();$status=is_string($_GET['status']??null)?$_GET['status']:'all';if(!in_array($status,['all','pending_confirmation','active','unsubscribed'],true))$status='all';
        $search=is_string($_GET['q']??null)?substr(trim($_GET['q']),0,254):'';$page=max(1,(int)($_GET['page']??1));$list=$this->subscribers->paginate($status,$search,$page);
        $data=['title'=>'Newsletter subscribers','currentPath'=>(new Request())->path(),'admin'=>$admin,'list'=>$list,'status'=>$status,'search'=>$search];
        $content=View::render('admin/newsletter',$data,false);echo View::render('admin/layout',$data+['content'=>$content],false);
    }
    public function export(): never
    {
        $this->auth->requireAdmin();$rows=$this->subscribers->activeConfirmed();header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="naijasolarshop-active-subscribers.csv"');header('Cache-Control: no-store');
        $out=fopen('php://output','wb');fputcsv($out,['Email','Consent date','Source','Confirmed date','Created date']);foreach($rows as $r){$email=preg_match('/^[=+@\-]/',$r['email'])?"'".$r['email']:$r['email'];fputcsv($out,[$email,$r['consent_at'],$r['consent_source'],$r['confirmed_at'],$r['created_at']]);}fclose($out);exit;
    }
}
