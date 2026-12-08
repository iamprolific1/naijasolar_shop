<?php
declare(strict_types=1);
namespace NaijaSolarShop\Models;

final class FeaturedPackageCatalog
{
    /** Three representative database products per brand tier. */
    public static function collections(): array
    {
        $tiers=['ElitePower'=>'ElitePower','PrimePower'=>'PrimePower','CorePower'=>'CorePower'];$collections=[];
        foreach($tiers as $tier=>$brand){$products=array_values(array_filter(ProductCatalog::all(['tier'=>$tier]),static fn($p)=>$p['brand']===$brand));$collections[strtolower($tier)]=['name'=>$tier,'products'=>array_map(static function($p){$p['collection']=$p['tier'];return $p;},array_slice($products,0,3))];}
        return $collections;
    }
}
