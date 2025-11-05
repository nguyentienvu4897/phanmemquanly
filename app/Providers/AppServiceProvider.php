<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Validator;
use DB;
use Illuminate\Support\Arr;
use App\Model\Common\Config;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
		\Illuminate\Database\Query\Builder::macro('toRawSql', function(){
			return array_reduce($this->getBindings(), function($sql, $binding){
				return preg_replace('/\?/', is_numeric($binding) ? $binding : "'".$binding."'" , $sql, 1);
			}, $this->toSql());
		});

		\Illuminate\Database\Eloquent\Builder::macro('toRawSql', function(){
			return ($this->getQuery()->toRawSql());
		});

        Validator::extend('uniqueContactPhone', function ($attribute, $value, $parameters, $validator) {
            // $count = DB::table('customer_contacts')
            //             ->where('phones', 'regexp', "(^|, |,)".$value."(,|$)");
            // if (isset($parameters[0])) $count = $count->where('customer_id', '!=', $parameters[0]);
            // $count = $count->count();

            // return $count === 0;

            $contacts = Arr::get($validator->getData(), 'contacts', null);
            $count = 0;
            foreach($contacts as $contact) {
                if (isset($contact['phones']) && in_array($value, $contact['phones'])) {
                    $count++;
                }
            }
            return $count == 1;
        }, 'Đã tồn tại');

        Validator::extend('uniqueContactPhoneFast', function ($attribute, $value, $parameters, $validator) {
            $contact = $validator->getData();
            $count = DB::table('customer_contacts')
                        ->where('phones', 'regexp', "(^|, |,)".$value."(,|$)")
                        ->where('customer_id', $contact['customer_id']);
            if (isset($parameters[0])) $count = $count->where('id', '!=', $parameters[0]);
            $count = $count->count();
            return $count == 0;
        }, 'Đã tồn tại');

        Validator::extend('uniqueDepartment', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table('departments')
                        ->where($parameters[0], '=', $value)
                        ->where('company_id', $parameters[1]);
            if (isset($parameters[2])) $count = $count->where('id', '!=', $parameters[2]);
            $count = $count->count();
            return $count == 0;
        }, 'Đã tồn tại trên hệ thống');

        Validator::extend('uniquePart', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table('parts')
                        ->where($parameters[0], '=', $value)
                        ->where('department_id', $parameters[1]);
            if (isset($parameters[2])) $count = $count->where('id', '!=', $parameters[2]);
            $count = $count->count();
            return $count == 0;
        }, 'Đã tồn tại trên hệ thống');

        Validator::extend('uniqueSupplierContactPhone', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table('supplier_contacts')
                        ->where('phones', 'regexp', "(^|, |,)".$value."(,|$)");
            if (isset($parameters[0])) $count = $count->where('supplier_id', '!=', $parameters[0]);
            $count = $count->count();

            return $count === 0;
        }, 'Đã tồn tại trên hệ thống');

        Validator::extend('uniqueFullnameAndMobile', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table($parameters[0])
                        ->where('fullname', mb_strtoupper($parameters[1], "UTF-8"))
                        ->where('mobile', 'regexp', "(^|, |,)".$value."(,|$)");
            if (isset($parameters[2])) $count = $count->where('id', '!=', $parameters[2]);
            $count = $count->count();

            return $count === 0;
        }, 'Đã tồn tại với số điện thoại này');

        Validator::extend('uniqueMobiles', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table($parameters[0])
                        ->where('mobile', 'regexp', "(^|, |,)".$value."(,|$)");
            if (isset($parameters[1])) $count = $count->where('id', '!=', $parameters[1]);
            $count = $count->count();

            return $count === 0;
        }, 'Đã tồn tại trên hệ thống');

        Validator::extend('uniqueCategory', function ($attribute, $value, $parameters, $validator) {
            $parent_id = Arr::get($validator->getData(), 'parent_id', null);
            $count = DB::table('categories')
                        ->where('parent_id', $parent_id)
                        ->where('name', $value);
            if (isset($parameters[0])) $count = $count->where('id', '!=', $parameters[0]);
            $count = $count->count();

            return $count === 0;
        }, 'Đã tồn tại');

        Validator::extend('uniqueBarcode', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table('barcodes')
                        ->where($parameters[0], '=', mb_strtoupper($value, "UTF-8"))
                        ->where('manufacture_id', $parameters[1]);
            if (isset($parameters[2])) $count = $count->where('id', '!=', $parameters[2]);
            $count = $count->count();
            return $count == 0;
        }, 'Đã tồn tại trên hệ thống');

        Validator::extend('uniquePIBarcode', function ($attribute, $value, $parameters, $validator) {
            $count = DB::table('pi_barcodes')
                ->where($parameters[0], '=', mb_strtoupper($value, "UTF-8"))
                ->where('manufacture_id', $parameters[1]);
            if (isset($parameters[2])) $count = $count->where('id', '!=', $parameters[2]);
            $count = $count->count();
            return $count == 0;
        }, 'Đã tồn tại trên hệ thống');

        config(['admin' => 13]);
        config(['beginning_stock' => '2023-04-01']);
        if (Schema::hasTable('configs')) {
            $config = Config::getConfig();
            view()->share('config', $config);
        };

        if (Schema::hasTable('configs')) {
            $config = Config::getConfig();
            view()->share('config', $config);
        }

        if (!Type::hasType('double')) {
            Type::addType('double', 'Doctrine\DBAL\Types\FloatType');
        } else {
            Type::overrideType('double', 'Doctrine\DBAL\Types\FloatType');
        }
    }
}
