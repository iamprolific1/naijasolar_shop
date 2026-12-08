<?php
declare(strict_types=1);
namespace NaijaSolarShop\Models;
use NaijaSolarShop\Core\Database;
use PDO;
final class ProductCatalog
{
    private const BRANDS=['ElitePower'=>'ElitePower','PrimePower'=>'PrimePower','CorePower'=>'CorePower'];
    public static function seedData(): array
    {
        $sizes=[[1.5,4,'1.84','24 V 100 Ah','2.4 kWh'],[3,8,'3.68','48 V 100 Ah','4.8 kWh'],[5,12,'5.52','48 V 200 Ah','9.6 kWh'],[8,18,'8.28','48 V 300 Ah','14.4 kWh'],[10,22,'10.12','48 V 400 Ah','19.2 kWh'],[12,26,'11.96','48 V 500 Ah','24 kWh'],[15,32,'14.72','48 V 600 Ah','28.8 kWh'],[20,42,'19.3','48 V 800 Ah','38.4 kWh'],[25,52,'23.9','48 V 1000 Ah','48 kWh'],[30,62,'28.5','48 V 1200 Ah','57.6 kWh']]; $out=[];
        $prices=['ElitePower'=>['1.5'=>1550000,'3'=>2650000,'5'=>4050000,'8'=>6050000,'10'=>7800000,'12'=>9300000,'15'=>11350000,'20'=>14600000,'25'=>17800000,'30'=>21050000],'CorePower'=>['1.5'=>1400000,'3'=>2350000,'5'=>3600000,'8'=>5400000,'10'=>6900000,'12'=>8250000,'15'=>10100000,'20'=>12950000,'25'=>15850000,'30'=>18700000],'PrimePower'=>['1.5'=>1450000,'3'=>2450000,'5'=>3750000,'8'=>5600000,'10'=>7200000,'12'=>8600000,'15'=>10500000,'20'=>13500000,'25'=>16500000,'30'=>19500000]];
        foreach($sizes as [$cap,$panels,$array,$battery,$storage]) foreach(self::BRANDS as $brand=>$tier){$label=(string)$cap;$slug=strtolower($brand).'-'.str_replace('.','-',$label).'-kva';$name="$tier $label".'k Solar System';$inv=self::inverter($brand,$label);$out[]=['id'=>$slug,'slug'=>$slug,'name'=>$name,'brand'=>$brand,'tier'=>$tier,'capacity_value'=>(float)$cap,'capacity_unit'=>'kVA','summary'=>"{$brand} {$label} kVA solar system.",'description'=>"{$brand} {$label} kVA solar system configured for Nigerian homes and businesses.",'inverter_model'=>$inv,'specifications'=>['inverter'=>$inv,'solar_array'=>"$panels × 460 W panels ($array kW total)",'battery'=>"$battery lithium battery ($storage)"],'included'=>[$inv,"$panels × 460 W solar panels ($array kW total)","$battery lithium battery ($storage)",'DC combiner, AC distribution, mounting, cables and earthing'],'powers'=>[],'requirements'=>[],'limitations'=>[],'monitoring'=>null,'generator_support'=>null,'parallel_expansion'=>null,'image_url'=>'https://placehold.co/600x450?text='.rawurlencode($name),'price_ngn'=>$prices[$brand][$label],'pricing_status'=>'provided','pricing_sources'=>[],'pricing_researched_at'=>null,'pricing_notes'=>'Price supplied by NaijaSolarShop in the implementation brief.','verification_status'=>'provided','availability_status'=>null];}
        $source=json_decode((string)file_get_contents(BASE_PATH.'/database/catalog.json'),true) ?: [];
        foreach($out as &$product){foreach($source as $record){if($record['brand']===$product['brand'] && (float)$record['capacity_value']===$product['capacity_value']){$product['description']=$record['description'];$product['summary']=$product['name'].' package.';$product['included']=$record['included'];$product['powers']=$record['powers'];$product['requirements']=$record['requirements'];$product['limitations']=$record['limitations'];$product['inverter_model']=$record['specifications']['inverter']??$product['inverter_model'];$product['specifications']=$record['specifications'];$product['monitoring']=is_array($record['monitoring'])?implode(' | ',$record['monitoring']):$record['monitoring'];$product['generator_support']=is_array($record['generator_support'])?implode(' | ',$record['generator_support']):$record['generator_support'];$product['parallel_expansion']=is_array($record['parallel_expansion'])?implode(' | ',$record['parallel_expansion']):$record['parallel_expansion'];break;}}}unset($product);
        return $out;
    }
    private static function inverter(string $brand,string $capacity): string {return match([$brand,$capacity]){['ElitePower','1.5']=>'ElitePower SUN-1.5K Hybrid Inverter (24 V, MPPT)',['PrimePower','3']=>'PrimePower SPF 3000TL HVM 48V Hybrid Inverter',['ElitePower','3']=>'ElitePower SUN-3K-SG04LP1 3kW 48V Hybrid Inverter',['PrimePower','5']=>'PrimePower SPF 5000ES 5kW 48V Hybrid Inverter',['ElitePower','5']=>'ElitePower SUN-5K-SG04LP1 5kW 48V Hybrid Inverter',default=>"$brand $capacity kVA 48 V Hybrid Inverter (MPPT)"};}
    public static function all(array $f=[]): array
    {
        $where = [];
        $values = [];
        foreach (['brand', 'tier'] as $key) {
            if (!empty($f[$key])) { $where[] = "$key = ?"; $values[] = $f[$key]; }
        }
        if (!empty($f['capacity'])) { $where[] = 'capacity_value = ?'; $values[] = $f['capacity']; }
        if (!empty($f['q'])) {
            $where[] = '(name LIKE ? OR brand LIKE ? OR CAST(capacity_value AS CHAR) LIKE ? OR inverter_model LIKE ?)';
            $term = '%' . trim($f['q']) . '%';
            array_push($values, $term, $term, $term, $term);
        }
        $where[] = 'is_active = 1';
        $sql = 'SELECT * FROM products' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $sql .= match ($f['sort'] ?? '') {
            'price_asc' => ' ORDER BY price_ngn IS NULL, price_ngn ASC',
            'price_desc' => ' ORDER BY price_ngn IS NULL, price_ngn DESC',
            default => ' ORDER BY capacity_value, FIELD(brand,"ElitePower","PrimePower","CorePower")',
        };
        $statement = Database::connection()->prepare($sql);
        $statement->execute($values);
        return array_map([self::class, 'decode'], $statement->fetchAll());
    }
    public static function paginate(array $f,int $page=1,int $perPage=12): array { $page=max(1,$page);$perPage=max(1,min(60,$perPage));$where=['is_active = 1'];$values=[];foreach(['tier'=>'tier','capacity'=>'capacity_value'] as $key=>$column){if(($f[$key]??'')!==''){$where[]="$column = ?";$values[]=$f[$key];}}if(($f['q']??'')!==''){$where[]='(name LIKE ? OR brand LIKE ? OR tier LIKE ? OR CAST(capacity_value AS CHAR) LIKE ? OR inverter_model LIKE ? OR CAST(included AS CHAR) LIKE ? OR CAST(powers AS CHAR) LIKE ?)';$term='%'.trim($f['q']).'%';array_push($values,$term,$term,$term,$term,$term,$term,$term);}$clause=' WHERE '.implode(' AND ',$where);$pdo=Database::connection();$count=$pdo->prepare('SELECT COUNT(*) FROM products'.$clause);$count->execute($values);$total=(int)$count->fetchColumn();$pages=max(1,(int)ceil($total/$perPage));$page=min($page,$pages);$order=match($f['sort']??''){'price_asc'=>'price_ngn IS NULL, price_ngn ASC, capacity_value ASC, brand ASC','price_desc'=>'price_ngn IS NULL, price_ngn DESC, capacity_value ASC, brand ASC',default=>'capacity_value ASC, FIELD(brand,"ElitePower","PrimePower","CorePower") ASC, id ASC'};$sql='SELECT id,slug,name,brand,tier,capacity_value,capacity_unit,summary,inverter_model,image_url,price_ngn FROM products'.$clause.' ORDER BY '.$order.' LIMIT ? OFFSET ?';$stmt=$pdo->prepare($sql);$i=1;foreach($values as $value)$stmt->bindValue($i++,$value);$stmt->bindValue($i++,$perPage,PDO::PARAM_INT);$stmt->bindValue($i,(($page-1)*$perPage),PDO::PARAM_INT);$stmt->execute();return ['products'=>$stmt->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages,'perPage'=>$perPage]; }
    public static function capacities(): array {return array_map('strval',Database::connection()->query('SELECT DISTINCT capacity_value FROM products WHERE is_active = 1 ORDER BY capacity_value')->fetchAll(PDO::FETCH_COLUMN));}
    public static function related(string $brand,string $excludeId,int $limit=3): array {$limit=max(1,min(6,$limit));$stmt=Database::connection()->prepare('SELECT id,slug,name,brand,tier,capacity_value,capacity_unit,summary,inverter_model,image_url,price_ngn FROM products WHERE is_active = 1 AND brand = ? AND id <> ? ORDER BY ABS(capacity_value - (SELECT capacity_value FROM products WHERE id = ?)) ASC, capacity_value ASC, id ASC LIMIT ?');$stmt->bindValue(1,$brand);$stmt->bindValue(2,$excludeId);$stmt->bindValue(3,$excludeId);$stmt->bindValue(4,$limit,PDO::PARAM_INT);$stmt->execute();return $stmt->fetchAll();}
    public static function find(string $id): ?array { return self::findForEnquiry($id); }
    public static function findForEnquiry(string $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM products WHERE is_active = 1 AND (id = ? OR slug = ?) LIMIT 1');
        $statement->execute([$id, $id]);
        $product = $statement->fetch();
        return $product ? self::decode($product) : null;
    }
    public function databaseAll(array $f=[]): array { $w=[];$p=[];if(!empty($f['brand'])&&isset(self::BRANDS[$f['brand']])){$w[]='brand=?';$p[]=$f['brand'];}if(!empty($f['tier'])){$w[]='tier=?';$p[]=$f['tier'];}if(!empty($f['search'])){$w[]='(name LIKE ? OR inverter_model LIKE ?)';$q='%'.trim($f['search']).'%';$p[]=$q;$p[]=$q;}$s='SELECT * FROM products'.($w?' WHERE '.implode(' AND ',$w):'');$s.=match($f['sort']??''){ 'price_asc'=>' ORDER BY price_ngn IS NULL, price_ngn ASC','price_desc'=>' ORDER BY price_ngn IS NULL, price_ngn DESC',default=>' ORDER BY capacity_value'};$q=Database::connection()->prepare($s);$q->execute($p);return array_map([self::class,'decode'],$q->fetchAll());}
    public static function decode(array $r): array {foreach(['specifications','included','powers','requirements','limitations','pricing_sources'] as $k)$r[$k]=json_decode((string)($r[$k]??'[]'),true)?:[];$r['capacity_value']=(float)$r['capacity_value'];$r['price_ngn']=$r['price_ngn']===null?null:(int)$r['price_ngn'];return $r;}
    public static function seed(PDO $pdo): void {$sql='INSERT INTO products (id,slug,name,brand,tier,capacity_value,capacity_unit,summary,description,inverter_model,specifications,included,powers,requirements,limitations,monitoring,generator_support,parallel_expansion,image_url,price_ngn,pricing_status,pricing_sources,pricing_researched_at,pricing_notes,verification_status,availability_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name),brand=VALUES(brand),tier=VALUES(tier),capacity_value=VALUES(capacity_value),capacity_unit=VALUES(capacity_unit),summary=VALUES(summary),description=VALUES(description),inverter_model=VALUES(inverter_model),specifications=VALUES(specifications),included=VALUES(included),powers=VALUES(powers),requirements=VALUES(requirements),limitations=VALUES(limitations),monitoring=VALUES(monitoring),generator_support=VALUES(generator_support),parallel_expansion=VALUES(parallel_expansion),image_url=VALUES(image_url),price_ngn=VALUES(price_ngn),pricing_status=VALUES(pricing_status),pricing_sources=VALUES(pricing_sources),pricing_researched_at=VALUES(pricing_researched_at),pricing_notes=VALUES(pricing_notes),verification_status=VALUES(verification_status),availability_status=VALUES(availability_status)';$q=$pdo->prepare($sql);foreach(self::seedData() as $x){$v=[];foreach(['id','slug','name','brand','tier','capacity_value','capacity_unit','summary','description','inverter_model'] as $k)$v[]=$x[$k];foreach(['specifications','included','powers','requirements','limitations'] as $k)$v[]=json_encode($x[$k],JSON_UNESCAPED_UNICODE);foreach(['monitoring','generator_support','parallel_expansion','image_url','price_ngn','pricing_status'] as $k)$v[]=$x[$k];$v[]=json_encode($x['pricing_sources']);$v[]=$x['pricing_researched_at'];$v[]=$x['pricing_notes'];$v[]=$x['verification_status'];$v[]=$x['availability_status'];$q->execute($v);}}
}
