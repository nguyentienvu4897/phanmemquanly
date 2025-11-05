<?php

namespace App\Model\Sale;
use App\BaseModel;
use App\Model\Product\ProductUnit;
use App\Product;
use App\Employee;
use Auth;
use App\Model\Common\File;
use \Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Model\Sale\QuotationTemplateRelation;
use App\Helpers\FileHelper;

class QuotationTemplate extends BaseModel
{
    public CONST TYPES = [
        [
            'id' => 1,
            'name' => 'Báo giá mẫu'
        ],
        [
            'id' => 2,
            'name' => 'Báo giá mẫu cha'
        ]
    ];

    public CONST CHILD_TYPE = 1;
    public CONST PARENT_TYPE = 2;

    public function products() {
        return $this->hasMany(QuotationTemplateProduct::class, 'parent_id', 'id');
    }

    public function quotation_templates() {
        return $this->belongsToMany('App\Model\Sale\QuotationTemplate', 'App\Model\Sale\QuotationTemplateRelation', 'parent_id', 'quotation_template_id');
    }

    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function syncAttachments($attachments, $delete_attachments) {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'quotation_templates', $this->id, self::class);
        }
    }

    public static function getDataForEdit($id) {
        $result = self::query()->where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->with(['model', 'units.unit'])->select(['id', 'name', 'code', 'model_id', 'avatar']);
                        },
                    ]);
                },
                'quotation_templates',
                'attachments'
            ])
            ->first();

        return $result;
    }

    public static function getDataForUse($id) {
        $object = self::find($id);
        $result = [
			'id' => $id,
            'products' => [],
            'attachments' => $object->attachments
        ];
        foreach ($object->products as $p) {
            $data = $p->product->data;
            $data['qty'] = $p->qty;
            $data['quantity'] = $p->qty;
            $data['unit_id'] = $p->unit_id;
            array_push($result['products'], $data);
        }
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_update',
        ]);
        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncProducts($products) {
        QuotationTemplateProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $item = new QuotationTemplateProduct();
            $item->parent_id = $this->id;
            $item->product_id = $p['product_id'];
            $item->qty = $p['qty'];
            $item->unit_id = @$p['unit_id'] ? $p['unit_id'] : null;
            $item->save();
        }
    }

    public function updateParent() {
        $parents = QuotationTemplateRelation::where('quotation_template_id', $this->id)->pluck('parent_id');;
        foreach($parents as $parent_id) {
            $quotation_template = QuotationTemplate::query()->find($parent_id);
            $quotation_templates = QuotationTemplateRelation::where('parent_id', $parent_id)->pluck('quotation_template_id');
            if($quotation_template) $quotation_template->syncQuotationTemplate($quotation_templates);
        }
    }

    public function syncQuotationTemplate($quotation_templates) {
        QuotationTemplateProduct::where('parent_id', $this->id)->delete();
        File::where('fileable_type', self::class)->where('fileable_id', $this->id)->delete();
        QuotationTemplateRelation::where('parent_id', $this->id)->delete();
        $products = [];
        foreach($quotation_templates as $quotation_template_id) {
            $quotation_template = self::find($quotation_template_id);
            if($quotation_template) {
                $item = new QuotationTemplateRelation();
                $item->parent_id = $this->id;
                $item->quotation_template_id = $quotation_template->id;

                $listProducts = $quotation_template->products;
                foreach($listProducts as $product) {
                    $products = self::mergeProduct($products, $product);
                }

                foreach($quotation_template->attachments as $attachment) {
                    $file = new File();
                    $file->name = $attachment->name;
                    $file->path = $attachment->path;
                    $file->fileable_type = $attachment->fileable_type;
                    $file->fileable_id = $this->id;
                    $file->save();
                }

                $item->save();
            }
        }
        $this->save();
        $this->syncProducts($products);
    }

    public static function mergeProduct($products, $item) {
        $exist = false;
        foreach($products as $indexP => $objectP) {
            if($objectP['product_id'] == $item->product_id) {
                $exist = true;
                $products[$indexP]['qty'] = $products[$indexP]['qty'] + $item->qty;
            }
        }
        if(!$exist) {
            $object = [
                'product_id' => $item->product_id,
                'qty' => $item->qty
            ];
            array_push($products, $object);
        }
        return $products;
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function printData($object, $type)
    {
        $result = [];
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TEMPLATE_NAME'] = mb_strtoupper($object->name, "UTF-8");
        $result['NOTE'] = $object->note;
        $result['CHI_TIET'] = '';
        if($type == 'detail') {
            $quotation_templates = $object->quotation_templates;
            foreach($quotation_templates as $quotation_template) {
                $header = '<div style="font-size: 24px; text-align: center; margin: 20px 0;"><b>'.$quotation_template->name.'</b></div>';
                $result['CHI_TIET'] = $result['CHI_TIET'].$header.$quotation_template->product_table;
            }
        } else {
            if($type == 'print_short') {
                $result['CHI_TIET'] = $object->product_table_short;
            } else  $result['CHI_TIET'] = $object->product_table;
        }
        return $result;
    }

    public function getProductTableAttribute($value)
    {
        $data = '';
        $totalQty = 0;
        $totalAmount = 0;
        $products = $this->products;
        foreach ($products as $indexProduct => $product) {
            $totalQty += $product->qty;

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($indexProduct + 1).'</td>';
            $data = $data.'<td>
                <div>
                    <b>'.$product->product->name.'</b>
                </div>
                <div>
                    Model: '.$product->product->model->name.'</br>'.$product->attribute.'
                </div>
            </td>';

            if($product->unit) {
                $unitName = $product->unit->name;
                $productUnit = ProductUnit::query()->where(['product_id' => $product->product_id,
                    'unit_id' => $product->unit->id])->first();

                if(! $productUnit) {
                    $price = $product->product->base_price;
                } else {
                    $price = $productUnit->prices->filter(function ($p) {
                       return $p->price_type_id == 1;
                    })->first()->price;
                }

            } else {
                $unitName = $product->product->base_unit->name;
                $price = $product->product->base_price;
            }

            $amount = $price * $product->qty;
            $totalAmount += $amount;

            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'/'.$unitName.'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($price).'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($amount).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->guarantee_data.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.($product->product->avatar ? '<img width="75" height="75" src="'.$product->product->avatar.'">' : '').'</td>';
            $data = $data.'</tr>';
        }
        $footer = '';
        $footer = $footer.'<tr>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td style="text-align: center"><b>'.formatCurrency($totalQty).'</b></td>
            <td style="text-align: right"><b>'.formatCurrency($totalAmount).'</b></td>
            <td colspan="3"></td>
        </tr>';
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$footer.
            '
            </tbody>
        </table>';
        return $result;
    }

    public function getProductTableShortAttribute($value)
    {
        $data = '';
        $totalQty = 0;
        $totalAmount = 0;
        $products = $this->products;
        foreach ($products as $indexProduct => $product) {
            $totalQty += $product->qty;

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($indexProduct + 1).'</td>';
            $data = $data.'<td>
                <div>
                    <b>'.$product->product->name.'</b>
                </div>
                <div>
                    Model: '.$product->product->model->name.'
                </div>
            </td>';

            if($product->unit) {
                $unitName = $product->unit->name;
                $productUnit = ProductUnit::query()->where(['product_id' => $product->product_id,
                    'unit_id' => $product->unit->id])->first();

                if(! $productUnit) {
                    $price = $product->product->base_price;
                } else {
                    $price = $productUnit->prices->filter(function ($p) {
                        return $p->price_type_id == 1;
                    })->first()->price;
                }

            } else {
                $unitName = $product->product->base_unit->name;
                $price = $product->product->base_price;
            }

            $amount = $price * $product->qty;
            $totalAmount += $amount;

            $data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'/'.$unitName.'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($price).'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($amount).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->guarantee_data.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">'.($product->product->avatar ? '<img width="75" height="75" src="'.$product->product->avatar.'">' : '').'</td>';
            $data = $data.'</tr>';
        }
        $footer = '';
        $footer = $footer.'<tr>
            <td colspan="2" style="text-align: center"><b>Tổng cộng</b></td>
            <td style="text-align: center"><b>'.formatCurrency($totalQty).'</b></td>
            <td style="text-align: right"><b>'.formatCurrency($totalAmount).'</b></td>
            <td colspan="3"></td>
        </tr>';
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>No</b></td>
                    <td style="text-align: center"><b>Tên sản phẩm</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                    <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
                    <td style="text-align: center"><b>Bảo hành</b></td>
                    <td style="text-align: center"><b>Hình ảnh tham khảo</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$footer.
            '
            </tbody>
        </table>';
        return $result;
    }

    public static function getTableQuotationTemplate()
    {
        $data = self::query()->latest()->get();

        $table_str = '';
        foreach ($data as $k => $item) {
            $table_str .= '
                <tr>
                    <td style="text-align: center;"> '.($k + 1).' </td>
                    <td style="text-align: left;">'.$item->name.' </td>
                    <td style="text-align: left;">'.$item->employee->fullname.' </td>
                    <td style="text-align: left;">'.$item->updated_at->format('d/m/Y').' </td>

                </tr>
               ';
        }

        return '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center"><b>STT</b></td>
                        <td style="text-align: center"><b>Tên mẫu báo giá</b></td>
                        <td style="text-align: center"><b>Người sửa gần nhất</b></td>
                        <td style="text-align: center"><b>Ngày sửa</b></td>
                    </tr>
                </thead>
                <tbody>'
            . $table_str .
            '</tbody>

            </table>';
    }
}
