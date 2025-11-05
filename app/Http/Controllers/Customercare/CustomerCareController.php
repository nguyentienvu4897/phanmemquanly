<?php

namespace App\Http\Controllers\Customercare;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Sale\Customer;

class CustomerCareController extends Controller
{
    protected $view = 'customercare.customermanager';
    public function show()
    {
        // $customer = Customer::where('id', $id)
        //     ->with([
        //         'contacts', 'deputies', 'customer_groups',
        //         'delivery_places' => function($q) {
        //             $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
        //         }
        //     ])
        //     ->firstOrFail();
        return view($this->view.'.show');
    }
}
