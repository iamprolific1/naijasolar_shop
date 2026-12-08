<?php
declare(strict_types=1);

namespace NaijaSolarShop\Controllers;

use NaijaSolarShop\Core\Request;
use NaijaSolarShop\Core\Response;
use NaijaSolarShop\Core\View;
use NaijaSolarShop\Models\ProductManagementRepository;

final class AdminProductController extends Controller
{
    private const BRANDS = ['ElitePower' => 'ElitePower', 'PrimePower' => 'PrimePower', 'CorePower' => 'CorePower'];
    public function __construct(private readonly AdminAuthController $auth = new AdminAuthController(), private readonly ProductManagementRepository $products = new ProductManagementRepository()) {}

    public function index(): void
    {
        $admin = $this->auth->requireAdmin();
        $status = is_string($_GET['status'] ?? null) && in_array($_GET['status'], ['active','archived','all'], true) ? $_GET['status'] : 'active';
        $brand = is_string($_GET['brand'] ?? null) && isset(self::BRANDS[$_GET['brand']]) ? $_GET['brand'] : '';
        $search = is_string($_GET['q'] ?? null) ? substr(trim($_GET['q']), 0, 120) : '';
        $sort = is_string($_GET['sort'] ?? null) && in_array($_GET['sort'], ['newest','name_asc','price_asc','price_desc'], true) ? $_GET['sort'] : 'newest';
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $list = $this->products->paginate(['status'=>$status,'brand'=>$brand,'q'=>$search,'sort'=>$sort], $page === false ? 1 : max(1,(int)$page));
        $data = ['title'=>'Products','currentPath'=>(new Request())->path(),'admin'=>$admin,'list'=>$list,'status'=>$status,'brand'=>$brand,'search'=>$search,'sort'=>$sort,'notice'=>$_SESSION['_admin_product_notice']??null,'error'=>$_SESSION['_admin_product_error']??null];
        unset($_SESSION['_admin_product_notice'],$_SESSION['_admin_product_error']);
        $content = View::render('admin/products',$data,false);
        echo View::render('admin/layout',$data+['content'=>$content],false);
    }

    public function create(): void { $this->form(null); }
    public function edit(string $id): void { $this->form($id); }

    private function form(?string $id): void
    {
        $admin = $this->auth->requireAdmin();
        $product = $id === null ? null : $this->products->find(rawurldecode($id));
        if ($id !== null && !$product) { http_response_code(404); $_SESSION['_admin_product_error']='That product could not be found.'; Response::redirect('/admin/products'); }
        $data=['title'=>$product?'Edit product':'Add product','currentPath'=>(new Request())->path(),'admin'=>$admin,'product'=>$product,'brands'=>self::BRANDS,'notice'=>$_SESSION['_admin_product_notice']??null,'error'=>$_SESSION['_admin_product_error']??null,'formOld'=>is_array($_SESSION['_admin_product_old']??null)?$_SESSION['_admin_product_old']:[]];
        unset($_SESSION['_admin_product_notice'],$_SESSION['_admin_product_error'],$_SESSION['_admin_product_old']);
        $content=View::render('admin/product-form',$data,false);
        echo View::render('admin/layout',$data+['content'=>$content],false);
    }

    public function save(?string $id = null): never
    {
        $this->auth->requireAdmin(); verify_csrf();
        $existing = $id === null ? null : $this->products->find(rawurldecode($id));
        if ($id !== null && !$existing) { $_SESSION['_admin_product_error']='That product could not be found.'; Response::redirect('/admin/products'); }
        $name=trim((string)($_POST['name']??''));
        $brand=(string)($_POST['brand']??'');
        $capacity=filter_var($_POST['capacity_value']??null,FILTER_VALIDATE_FLOAT);
        $unit=trim((string)($_POST['capacity_unit']??''));
        $slug=strtolower(trim((string)($_POST['slug']??'')));
        if ($slug==='') $slug=strtolower($name);
        $slug=preg_replace('/[^a-z0-9]+/','-',$slug) ?? '';
        $slug=trim($slug,'-');
        $priceRaw=trim((string)($_POST['price_ngn']??''));
        $pricingStatus=is_string($_POST['pricing_status']??null)?$_POST['pricing_status']:'provided';
        $pricingSourcesRaw=trim((string)($_POST['pricing_sources']??''));
        $pricingDate=trim((string)($_POST['pricing_researched_at']??''));
        $errors=[];
        $length=static fn(string $value): int=>function_exists('mb_strlen')?mb_strlen($value,'UTF-8'):strlen($value);
        if ($length($name)>190 || $length($name)<3) $errors[]='Product name must contain 3–190 characters.';
        if (!isset(self::BRANDS[$brand])) $errors[]='Choose a supported brand.';
        if ($capacity===false || $capacity<=0 || $capacity>999.99) $errors[]='Enter a valid capacity up to 999.99 for the current catalogue schema.';
        if (!in_array($unit,['kVA','kW','W','Ah','kWh','Model'],true)) $errors[]='Choose a supported capacity unit.';
        if ($slug==='' || strlen($slug)>96 || $this->products->slugExists($slug,$existing['id']??null)) $errors[]='Enter a unique valid product slug no longer than 96 characters.';
        if ($priceRaw!=='' && (!ctype_digit($priceRaw) || (float)$priceRaw>PHP_INT_MAX)) $errors[]='Price must be a whole number in Nigerian naira, or blank for price on request.';
        if(!in_array($pricingStatus,['provided','verified','indicative','price_on_request'],true))$errors[]='Choose a supported pricing status.';
        $pricingSources=[];
        if($pricingSourcesRaw!==''){
            try{$decodedSources=json_decode($pricingSourcesRaw,true,16,JSON_THROW_ON_ERROR);if(!is_array($decodedSources)||!array_is_list($decodedSources))throw new \RuntimeException();foreach($decodedSources as $source){if(!is_string($source)||trim($source)===''||$length($source)>500)throw new \RuntimeException();}$pricingSources=$decodedSources;}
            catch(\Throwable){$errors[]='Pricing sources must be a JSON array of source URLs or descriptions.';}
        }
        if($pricingDate!==''&&(!$this->validDate($pricingDate)||$pricingDate>date('Y-m-d')))$errors[]='Enter a valid pricing research date that is not in the future.';
        if($priceRaw!==''&&$pricingStatus==='price_on_request')$errors[]='A product with a listed price needs a provided, verified or indicative pricing status.';
        if($priceRaw!==''&&in_array($pricingStatus,['verified','indicative'],true)&&($pricingSources===[]||$pricingDate===''))$errors[]='Verified or indicative prices require at least one source and a research date.';
        foreach (['summary'=>500,'description'=>12000,'inverter_model'=>255,'pricing_notes'=>2000,'pricing_sources'=>4000] as $field=>$max) { if ($length(trim((string)($_POST[$field]??'')))>$max) $errors[]='One or more product text fields are too long.'; }
        $json=[];
        foreach (['specifications','included','powers','requirements','limitations'] as $field) {
            $raw=trim((string)($_POST[$field]??''));
            try { $decoded=$raw===''?($field==='specifications'?new \stdClass():[]):json_decode($raw,true,32,JSON_THROW_ON_ERROR); if (($field==='specifications' && !is_array($decoded)) || ($field!=='specifications' && !is_array($decoded))) throw new \RuntimeException(); $json[$field]=$decoded; }
            catch (\Throwable) { $errors[]='Technical fields must contain valid JSON. Check the ' . str_replace('_',' ',$field) . ' field.'; }
        }
        $imageUrl=$existing['image_url']??'';
        if ($errors) { $_SESSION['_admin_product_error']=implode(' ',$errors); $_SESSION['_admin_product_old']=$_POST; Response::redirect($existing?'/admin/products/'.rawurlencode($existing['id']).'/edit':'/admin/products/create'); }
        $newImagePath=null;
        try { if (isset($_FILES['image']) && (int)($_FILES['image']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE) { $imageUrl=$this->storeImage($_FILES['image']); $newImagePath=BASE_PATH.'/public'.$imageUrl; } }
        catch (\RuntimeException $error) { $_SESSION['_admin_product_error']=$error->getMessage(); $_SESSION['_admin_product_old']=$_POST; Response::redirect($existing?'/admin/products/'.rawurlencode($existing['id']).'/edit':'/admin/products/create'); }
        if ($imageUrl==='') { $_SESSION['_admin_product_error']='A product image is required.'; $_SESSION['_admin_product_old']=$_POST; Response::redirect('/admin/products/create'); }
        $price=$priceRaw===''?null:(int)$priceRaw;
        $data=[
            'id'=>$existing['id']??$slug,'slug'=>$slug,'name'=>$name,'brand'=>$brand,'tier'=>self::BRANDS[$brand],
            'capacity_value'=>(float)$capacity,'capacity_unit'=>$unit,'summary'=>trim((string)($_POST['summary']??'')),'description'=>trim((string)($_POST['description']??'')),
            'inverter_model'=>trim((string)($_POST['inverter_model']??''))?:null,'specifications'=>$json['specifications'],'included'=>$json['included'],'powers'=>$json['powers'],'requirements'=>$json['requirements'],'limitations'=>$json['limitations'],
            'monitoring'=>trim((string)($_POST['monitoring']??''))?:null,'generator_support'=>trim((string)($_POST['generator_support']??''))?:null,'parallel_expansion'=>trim((string)($_POST['parallel_expansion']??''))?:null,
            'image_url'=>$imageUrl,'price_ngn'=>$price,'pricing_status'=>$price===null?'price_on_request':$pricingStatus,
            'pricing_sources'=>$pricingSources,'pricing_researched_at'=>$pricingDate!==''?$pricingDate:null,'pricing_notes'=>trim((string)($_POST['pricing_notes']??''))?:null,
            'verification_status'=>$existing['verification_status']??'unverified','availability_status'=>$existing['availability_status']??null,
        ];
        try { $this->products->save($data,$existing===null); $_SESSION['_admin_product_notice']=$existing?'Product updated.':'Product created.'; }
        catch (\Throwable $error) { if($newImagePath!==null&&is_file($newImagePath))@unlink($newImagePath); error_log('[admin product save] '.$error->getMessage()); $_SESSION['_admin_product_error']='The product could not be saved. Check the product details and try again.'; $_SESSION['_admin_product_old']=$_POST; Response::redirect($existing?'/admin/products/'.rawurlencode($existing['id']).'/edit':'/admin/products/create'); }
        unset($_SESSION['_admin_product_old']); Response::redirect('/admin/products');
    }

    public function toggle(string $id): never
    {
        $this->auth->requireAdmin(); verify_csrf();
        $product=$this->products->find(rawurldecode($id));
        if (!$product) $_SESSION['_admin_product_error']='That product could not be found.';
        else { try { $this->products->setActive($product['id'],!(bool)$product['is_active']); $_SESSION['_admin_product_notice']=$product['is_active']?'Product archived.':'Product restored to the catalogue.'; } catch (\Throwable $error) { error_log('[admin product archive] '.$error->getMessage()); $_SESSION['_admin_product_error']='The product status could not be changed.'; } }
        Response::redirect('/admin/products');
    }

    private function storeImage(array $upload): string
    {
        if (($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK || (int)($upload['size']??0)>5*1024*1024) throw new \RuntimeException('Upload a product image no larger than 5 MB.');
        $tmp=(string)($upload['tmp_name']??'');
        if (!is_uploaded_file($tmp)) throw new \RuntimeException('The image upload could not be verified.');
        $info=@getimagesize($tmp); $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        if (!$info || !isset($extensions[$mime]) || ($info['mime']??'')!==$mime) throw new \RuntimeException('Use a valid JPEG, PNG or WebP image.');
        $directory=BASE_PATH.'/public/assets';
        $name='product-'.bin2hex(random_bytes(16)).'.'.$extensions[$mime];
        if (!move_uploaded_file($tmp,$directory.'/'.$name)) throw new \RuntimeException('The image could not be saved. Please try again.');
        return '/assets/'.$name;
    }

    private function validDate(string $date): bool
    {
        $parsed=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        return $parsed!==false&&$parsed->format('Y-m-d')===$date;
    }
}
