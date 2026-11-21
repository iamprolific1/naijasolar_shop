<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ProductInquiryRepository;
use NaijaSolarShop\Models\ProductManagementRepository;

final class AdminDashboardController extends Controller
{
    public function __construct(private readonly AdminAuthController $auth = new AdminAuthController(), private readonly ProductManagementRepository $products = new ProductManagementRepository(), private readonly ProductInquiryRepository $inquiries = new ProductInquiryRepository()) {}

    public function index(): void
    {
        $admin=$this->auth->requireAdmin();
        $metrics=$this->products->dashboardMetrics();
        $recentProducts=$this->products->recentProducts();
        $recentInquiries=$this->inquiries->recent(5);
        $data=['title'=>'Dashboard','currentPath'=>(new Request())->path(),'admin'=>$admin,'metrics'=>$metrics,'recentProducts'=>$recentProducts,'recentInquiries'=>$recentInquiries];
        $content=View::render('admin/dashboard',$data,false);
        echo View::render('admin/layout',$data+['content'=>$content],false);
    }
}
