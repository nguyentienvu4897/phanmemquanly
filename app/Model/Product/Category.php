<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Product\ProductCategory;
use App\Model\Product\TmpProductCategory;

class Category extends BaseModel
{
    //
    protected $fillable = [
        'name', 'description', 'parent_id', 'position', 'status', 'created_by', 'updated_by'
    ];

    public function children() {
        return $this->hasMany('App\Model\Product\Category', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Product\Category', 'parent_id', 'id');
    }

    public function products() {
        return $this->belongsToMany('App\Product', 'App\Model\Product\ProductCategory', 'category_id', 'product_id' );
    }

    public function canDelete() {
        $children_count = Category::where('parent_id', $this->id)->where('status', 1)->count();
        if ($children_count > 0) return false;
        $product_categories = ProductCategory::where('category_id', $this->id)->count();
        if ($product_categories > 0) return false;
        $tmp_product_categories = TmpProductCategory::where('category_id', $this->id)->count();
        if ($tmp_product_categories > 0) return false;
        return true;
    }

    public static function getChildren($id) {
        $root = Category::where('id', $id)
            ->with(self::recursiveEagerLoad())
            ->first();

        return self::getChildrenIds($root);
    }

    public static function getChildrenIds($item) {
        $result = [$item->id];
        if (!$item->children) return $result;
        foreach($item->children as $child) {
            $result = array_merge($result, self::getChildrenIds($child));
        }
        return $result;
    }

    public static function getAll($except = NULL) {
        return Category::where('parent_id', NULL)->where('status', 1)->where('id', '!=', $except)
            ->with(self::recursiveEagerLoad($except))
            ->get();
    }

    public static function recursiveEagerLoad($except = NULL) {
        return [
            'children' => function($query) use ($except) {
                $query->where('status', 1)->where('id', '!=', $except)->with(self::recursiveEagerLoad());
            }
        ];
    }

    public static function recursiveSelectOption($categories, $selected = [], $prefix = '') {
        $result = '';
        foreach ($categories as $category) {
            $result = $result.'<option class="'.(count($category->children) ? 'parent-option' : '').'" value="'.$category->id.'" '.(in_array($category->id, $selected) ? 'selected' : '').'>'.$prefix.' '.htmlspecialchars($category->name).'</option>';
            $result = $result.self::recursiveSelectOption($category->children, $selected, $prefix."|---");
        }
        return $result;
    }
}
