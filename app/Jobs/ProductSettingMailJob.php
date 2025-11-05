<?php

namespace App\Jobs;

use App\ExcelExports\ProductReportExport;
use App\ExcelExports\ProductReportSettingExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\ProductMail;
use App\Product;
use Mail;

class ProductSettingMailJob implements ShouldQueue
{
    public $timeout = 60000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $filter;
    protected $columnsArray;
    protected $column;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $columnsArray, $column, $filter)
    {
        $this->user = $user;
        $this->columnsArray = $columnsArray;
        $this->column = $column;
        $this->filter = (object) $filter->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $products = Product::searchByFilter($this->filter, $this->user->id)->get();
        $columnsArray = $this->columnsArray;
        $column = $this->column;
        $columnsTitlePrices = [];
        $datas = [];
        $column_prices = [];
        foreach ($products as $index => $p) {
            if (in_array('product_type', $columnsArray)) {
                $datas[$index]['product_type'] = isset(Product::PRODUCT_TYPES[$p->product_type]) ? Product::PRODUCT_TYPES[$p->product_type] : "Chưa xác định";
            }

            if (in_array('product_cate', $columnsArray)) {
                $cateArr = json_decode($p->product_cate, true);
                $datas[$index]['product_cate'] = isset(Product::PRODUCT_CATES[$cateArr[0] ?? '']) ? Product::PRODUCT_CATES[$cateArr[0]] : "Chưa xác định";
            }

            if (in_array('brand', $columnsArray)) {
                $datas[$index]['brand'] = $p->brand_id ? $p->brand->name : 'Chưa xác định';
            }

            if (in_array('origin_id', $columnsArray)) {
                $datas[$index]['origin_id'] = $p->origin_id ? $p->origin->name : 'Chưa xác định';
            }

            if (in_array('manufacture_id', $columnsArray)) {
                $datas[$index]['manufacture_id'] = $p->manufacture_id ? $p->manufacture->name : 'Chưa xác định';
            }

            if (in_array('code', $columnsArray)) {
                $datas[$index]['code'] = $p->code ? $p->code : 'Chưa xác định';
            }

            if (in_array('model_name', $columnsArray)) {
                $datas[$index]['model_name'] = $p->model_name ? $p->model_name : 'Chưa xác định';
            }

            if (in_array('name', $columnsArray)) {
                $datas[$index]['name'] = $p->name ? $p->name : 'Chưa xác định';
            }

            if (in_array('common_name', $columnsArray)) {
                $datas[$index]['common_name'] = $p->common_name ? $p->common_name : '';
            }

            if (in_array('english_name', $columnsArray)) {
                $datas[$index]['english_name'] = $p->english_name ? $p->english_name : '';
            }

            if (in_array('barcode', $columnsArray)) {
                $datas[$index]['barcode'] = $p->barcode ? $p->barcode : '';
            }

            if (in_array('norm', $columnsArray)) {
                $datas[$index]['norm'] = $p->norm ? $p->norm : '';
            }

            if (in_array('tech_coefficient', $columnsArray)) {
                $datas[$index]['tech_coefficient'] = $p->tech_coefficient ? $p->tech_coefficient : '';
            }

            if (in_array('guarantee', $columnsArray)) {
                if ($p->guarantee_type == 'ngay') {
                    $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Ngày' : '';
                } else if ($p->guarantee_type == 'thang') {
                    $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Tháng' : '';
                } else {
                    $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Năm'  : '';
                }  
            }

            if (in_array('note', $columnsArray)) {
                $datas[$index]['note'] = $p->note ? $p->note : '';
            }

            if (in_array('order_code', $columnsArray)) {
                $datas[$index]['order_code'] = $p->order_code ? $p->order_code->name : '';
            }

            if (in_array('suppliers', $columnsArray)) {
                $datas[$index]['suppliers'] = '';
                if ($p->suppliers) {
                    foreach ($p->suppliers as $s) {
                        $datas[$index]['suppliers'] .= $s->name . ', ';
                    }
                    $datas[$index]['suppliers'] = rtrim($datas[$index]['suppliers'], ', ');
                }
            }

            if (in_array('company_id', $columnsArray)) {
                $datas[$index]['company_id'] = $p->company_id ? $p->company->name : '';
            }

            if (in_array('customs_name', $columnsArray)) {
                $datas[$index]['customs_name'] = $p->customs_name ? $p->customs_name : '';
            }

            if (in_array('hs_code', $columnsArray)) {
                $datas[$index]['hs_code'] = $p->hs_code ? $p->hs_code : '';
            }

            if (in_array('vat_percent', $columnsArray)) {
                $datas[$index]['vat_percent'] = $p->vat_percent ? $p->vat_percent . '%' : '';
            }

            if (in_array('import_tax', $columnsArray)) {
                $datas[$index]['import_tax'] = $p->import_tax ? $p->import_tax  : '';
            }

            if (in_array('import_tax_has_co', $columnsArray)) {
                $datas[$index]['import_tax_has_co'] = $p->import_tax_has_co ? $p->import_tax_has_co  : '';
            }

            if (in_array('antidump_duty', $columnsArray)) {
                $datas[$index]['antidump_duty'] = $p->antidump_duty ? $p->antidump_duty  : '';
            }

            if (in_array('min_buy_qty', $columnsArray)) {
                $datas[$index]['min_buy_qty'] = $p->min_buy_qty ? $p->min_buy_qty  : '';
            }

            if (in_array('environment_tax_coefficient', $columnsArray)) {
                $datas[$index]['environment_tax_coefficient'] = $p->environment_tax_coefficient ? $p->environment_tax_coefficient  : '';
            }

            if (in_array('min_stock_qty', $columnsArray)) {
                $datas[$index]['min_stock_qty'] = $p->min_stock_qty ? $p->min_stock_qty  : '';
            }

            if (in_array('weight', $columnsArray)) {
                $datas[$index]['weight'] = $p->weight ? $p->weight  : '';
            }

            if (in_array('size', $columnsArray)) {
                $datas[$index]['size'] = $p->size ? $p->size  : '';
            }

            if (in_array('group_id', $columnsArray)) {
                $datas[$index]['group_id'] = $p->group_id ? $p->group->name : '';
            }

            if (in_array('attributes', $columnsArray)) {
                foreach ($p->attributes as $atrr) {
                    $datas[$index]['attributes'][] = $atrr->attribute ? ($atrr->attribute->name . ' - ' . $atrr->value . ' - ' . $atrr->unittech->name) : '';
                }
            }
    
            if (in_array('accessories', $columnsArray)) {
                foreach ($p->product_accessories as $access) {
                    $datas[$index]['accessories'][] = $access->product ? ($access->product->code . ' - ' . $access->product->name . ' - ' . $access->unit->name . ' - ' . $access->qty) : '';
                }
            }
    
            if (in_array('repair_accessories', $columnsArray)) {
                foreach ($p->repair_accessories as $repair) {
                    $datas[$index]['repair_accessories'][] = $repair->product ? ($repair->product->code . ' - ' . $repair->product->name) : '';
                }
            }
    
            if (in_array('install_accessories', $columnsArray)) {
                foreach ($p->install_accessories as $install) {
                    $datas[$index]['install_accessories'][] = $install->product ? ($install->product->code . ' - ' . $install->product->name . ' - ' . $install->unit->name . ' - ' . $install->qty) : '';
                }
            }
    
            if (in_array('recipe_products', $columnsArray)) {

                foreach ($p->recipe_products as $recipe) {
                    $datas[$index]['recipe_products'][] = $recipe->product ? ($recipe->product->code . ' - ' . $recipe->product->name . ' - ' . $recipe->unit->name . ' - ' . $recipe->qty) : '';
                }
            }

            if (in_array('standard_accessories', $columnsArray)) {
                $datas[$index]['standard_accessories'] = $p->standard_accessories ? $p->standard_accessories  : '';
            }

            if (in_array('product_attributes', $columnsArray)) {
                $datas[$index]['product_attributes'] = $p->product_attributes ? $p->product_attributes  : '';
            }
            

            if (in_array('avatar', $columnsArray)) {
                if (($p->avatar && !file_exists(public_path($p->avatar)))) {
                    $datas[$index]['avatar'] = '<img width="50" height="50" src="' . safeImage($p->avatar) . '" style="width: 50px; height: 50px">';
                } else {
                    $datas[$index]['avatar'] = '';
                }
            }

            if (in_array('videos', $columnsArray)) {
                $datas[$index]['videos'] = '';
                if ($p->videos) {
                    foreach ($p->videos as $v) {
                        $datas[$index]['videos'] .= $v->name . ' - '. $v->url . ', ';
                    }
                    $datas[$index]['suppliers'] = rtrim($datas[$index]['videos'], ', ');
                }
            }

            if (in_array('company_coefficients', $columnsArray)) {
                foreach ($p->company_coefficients as $com) {
                    $datas[$index]['company_coefficients'][] = $com->company ? ($com->company->name . ' - ' . $com->coefficient) : '';
                }
            }

            if (in_array('price', $columnsArray) || in_array('giabanle', $columnsArray) || in_array('giabanlo', $columnsArray) || in_array('giabuon', $columnsArray) || in_array('daily', $columnsArray) || in_array('giakhac', $columnsArray)) {
                foreach ($p->units as $unit) {
                    $column_prices[] = $unit->unit->id;
                    if (in_array('price', $columnsArray)) {
                        $datas[$index]['price_' . $unit->unit->id] = formatCurrency($unit->cost_price);
                        $columnsTitlePrices['price_' .  $unit->unit->id] = 'Giá vốn (' . $unit->unit->name . ')';
                    } 

                    foreach ($unit->prices as $price) {
                        if (in_array('giabanle', $columnsArray)) {
                            if ($price->price_type_id == 1) {
                                $datas[$index]['price_giabanle_' .  $unit->unit->id] = formatCurrency($price->price);
                                $datas[$index]['price_giabanle_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                $columnsTitlePrices['price_giabanle_' .  $unit->unit->id] = 'Giá bán lẻ (' . $unit->unit->name . ')';
                            }
                        }

                        if (in_array('giabanlo', $columnsArray)) {
                            if ($price->price_type_id == 5) {
                                $datas[$index]['price_giabanlo_' .  $unit->unit->id] = formatCurrency($price->price);
                                $datas[$index]['price_giabanlo_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                $columnsTitlePrices['price_giabanlo_' .  $unit->unit->id] = 'Giá bán lô (' . $unit->unit->name . ')';
                            }
                        }

                        if (in_array('giabuon', $columnsArray)) {
                            if ($price->price_type_id == 2) {
                                $datas[$index]['price_giabuon_' .  $unit->unit->id] = formatCurrency($price->price);
                                $datas[$index]['price_giabuon_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                $columnsTitlePrices['price_giabuon_' .  $unit->unit->id] = 'Giá đại lý cấp 1 (' . $unit->unit->name . ')';
                            }
                        }


                        if (in_array('daily', $columnsArray)) {
                            if ($price->price_type_id == 3) {
                                $datas[$index]['price_daily_' .  $unit->unit->id] = formatCurrency($price->price);
                                $datas[$index]['price_daily_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                $columnsTitlePrices['price_daily_' .  $unit->unit->id] = 'Giá đại lý cấp 2 (' . $unit->unit->name . ')';
                            }
                        }


                        if (in_array('giakhac', $columnsArray)) {
                            if ($price->price_type_id == 4) {
                                $datas[$index]['price_giakhac_' .  $unit->unit->id] = formatCurrency($price->price);
                                $datas[$index]['price_giakhac_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                $columnsTitlePrices['price_giakhac_' .  $unit->unit->id] = 'Giá đại lý cấp 3 (' . $unit->unit->name . ')';
                            }
                        }
                    
                    }
                }
            }
        }

        $column_prices = array_unique($column_prices);
        // Lấy cột để xuất
        $columnTitles = array_map(function ($col) use ($column) {
            return $column[$col] ?? $col;
        }, $columnsArray);

        $file = (new ProductReportSettingExport())
            ->forData($columnTitles, $columnsArray, $column_prices, $columnsTitlePrices, $datas)
            ->download('danh_sach_hang_hoa.xlsx')->getFile();
        Mail::to($this->user->email)->send(new ProductMail($file));

    }
}
