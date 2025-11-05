<?php

namespace App\ExcelExports;

use App\Services\PrintTemplate\FirmQuotationPrint;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Quotation;

class FirmQuotationTabProductExcel implements FromView, WithEvents, WithTitle
{
    use Exportable;

    protected $tab;
    protected $type;
    protected $sum;
    public function __construct($tab, $type, $sum = [])
    {
        $this->tab = $tab;
        $this->type = $type;
        $this->sum = $sum;
    }

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $s = new FirmQuotationPrint();

        if($this->type == 'product') {
            $data['PRODUCT_TAB'] = $s->getTabProuductTable4Excel($this->tab);
            $title = $this->tab->name;
        } elseif ($this->type == 'revenue_cost') {
            $data['PRODUCT_TAB'] = $s->getTableRevenueProductCost4Excel($this->tab);
            $title = 'DỊCH VỤ ĐI KÈM';
        } elseif ($this->type == 'cost') {
            $data['PRODUCT_TAB'] = $s->getTableProductCost4Excel($this->tab);
            $title = 'CHI PHÍ KHÁC';
        } elseif ($this->type == 'delivery_cost') {
            $data['PRODUCT_TAB'] = $s->getTableProductDelivery4Execl($this->tab);
            $title = 'CHI PHÍ VẬN CHUYỂN';
        }
        elseif ($this->type == 'total_cost') {
            $data['PRODUCT_TAB'] = $s->getTotalPaymentTable4Excel($this->sum);
            $title = 'TỔNG HỢP THANH TOÁN';
        }


        return view('sale.firm.quotations.exports.quotation_product_tab', compact('data', 'title'));
    }

    public function registerEvents(): array
    {
        return [
        ];
    }

    public function title(): string
    {
        if($this->type == 'product') {
            return $this->tab->name;
        }
        if($this->type == 'revenue_cost') {
            return 'DICH_VU_DI_KEM';
        }
        if($this->type == 'cost') {
            return 'CHI_PHI_KHAC';
        }
        if($this->type == 'delivery_cost') {
            return 'CHI_PHI_VAN_CHUYEN';
        }
        if($this->type == 'total_cost') {
            return 'TONG_HOP_THANH_TOAN';
        }

        return '';
    }
}
