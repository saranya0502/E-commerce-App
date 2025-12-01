<?php

namespace App\Models;
use App\Models\MainCategory;   // ✅ Correct
use App\Models\SubCategory;    // ✅ Correct
use App\Models\ChildCategory;  // ✅ Correct
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'category_id',
        'subcategory_id',
        'childcategory_id',
        'productname',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'discount_price',
        'taxable',
        'tax_rate',
        'weight',
        'dimensions',
        'stock',
        'stock_status',
        'status',
        'featured',
        'productimage'
    ];

    protected $casts = [
        'taxable' => 'boolean',
        'featured' => 'boolean',
        'status' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    // ============================
    // 🔗 RELATIONSHIPS
    // ============================

    // Admin (User)
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Main Category
 public function maincategory()
    {
        return $this->belongsTo(MainCategory::class, 'category_id');
    }

    // Sub Category relationship
    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'subcategory_id');
    }

    // Child Category relationship
    public function childcategory()
    {
        return $this->belongsTo(ChildCategory::class, 'childcategory_id');
    }
    // ============================
    // 📸 IMAGE PATH ACCESSOR
    // ============================

    public function getImageUrlAttribute()
    {
        if ($this->productimage) {
            return asset('uploads/products/' . $this->productimage);
        }

        return asset('default/no-image.png');
    }

}
