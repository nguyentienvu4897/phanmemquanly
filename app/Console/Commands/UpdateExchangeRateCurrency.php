<?php

namespace App\Console\Commands;

use App\Model\Accounting\Currency;
use Illuminate\Console\Command;

class UpdateExchangeRateCurrency extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currency:update_exchange_rate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cập nhật tỉ giá ngoại tệ';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $ch = curl_init();
        $headr = array();
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headr);
        curl_setopt($ch, CURLOPT_URL, "https://portal.vietcombank.com.vn/Usercontrols/TVPortal.TyGia/pXML.aspx?b=10" ); // get the url contents
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch,CURLOPT_USERAGENT,'spider');

        $data = curl_exec($ch); // execute curl request
        curl_close($ch);

        $xml = simplexml_load_string($data);
        $json = json_encode($xml);

        $result_array = json_decode($json, TRUE);

        $currencies = Currency::query()->whereNotIn('code', ['VNĐ'])->get();

        foreach ($currencies as $currency) {
            $searchResultKey = array_search($currency->code, array_column(array_column($result_array['Exrate'], '@attributes'), 'CurrencyCode'));

            if ($searchResultKey) {
                $currencies->exchange_rate = $result_array['Exrate'][$searchResultKey]['@attributes'];
                $floatValue = floatval(str_replace(',', '', $result_array['Exrate'][$searchResultKey]['@attributes']['Sell']));
                $currency->exchange_rate = $floatValue;
                $currency->save();
            }
        }

    }
}
