<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\CmcS3Helper;
use App\Http\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Mockery\Exception;
use Response;
use App\Model\Sale\ComboCategory as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Auth;
use DB;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\ComboCampaignGroup;
use App\CustomClasses\Report;

class NewComboCategoryController extends Controller {

    use ResponseTrait;

    protected $view = 'sale.new_combo_categories';

    public function index() {
        return view($this->view.'.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('link_name', function ($object) {
                return '<a href="'. route('newComboCategory.show', $object->id) . '" title="Xem chi tiết">'.$object->name.'</a> ';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('from_date', function ($object) {
                return Carbon::parse($object->from_date)->format('d/m/Y');
            })
            ->editColumn('to_date', function ($object) {
                return Carbon::parse($object->to_date)->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('newComboCategory.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canExtend()) {
                    $result = $result.' <a href="javascript:void(0)" class="dropdown-item extend" title="Gia hạn"><i class="fa fa-angle-right"></i> Gia hạn</a>';
                }
                if ($object->canChangeStatus()) {
                    $result = $result.' <a href="'.route('newComboCategory.changeStatus', $object->id).'?status='.($object->status == 1 ? 2 : 1).'" class="dropdown-item" title="'.($object->status == 1 ? "Tạm dừng" : "Tiếp tục").'"><i class="fa fa-angle-right"></i> '.($object->status == 1 ? "Tạm dừng" : "Tiếp tục").'</a>';
                }

                $result = $result . '<a href="' . route('newComboCategory.create') . '?copy=' . $object->id . '" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a> ';
                $result = $result.' <a href="'.route('newComboCategory.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['link_name', 'action'])
            ->make(true);
    }

    public function create() {
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);

        $data_combo_campaigns = [];
        $combo_campaigns = ComboCampaign::where('type', '!=', '2')->where('combo_category_id', $id)->get();
        foreach($combo_campaigns as $combo_campaign) {
          array_push($data_combo_campaigns, ComboCampaign::getDataForEdit($combo_campaign->id));
        }
        $data['combo_campaigns'] = $data_combo_campaigns;

        $data_gifts = [];
        $gifts = ComboCampaign::where('type', '=', '2')->where('combo_category_id', $id)->get();
        foreach($gifts as $gift) {
          $item = ComboCampaign::getDataForEdit($gift->id);
          $group_ids = [];
          $list_group_ids = ComboCampaignGroup::where('parent_id', $gift->id)->pluck('combo_campaign_id')->toArray();
          foreach($list_group_ids as $list_group_id) {
            for($i = 0; $i < count($combo_campaigns); $i++) {
              if($list_group_id == $combo_campaigns[$i]->id) {
                array_push($group_ids, (string)$i);
              }
            }
          }
          $item['group_ids'] = $group_ids;
          array_push($data_gifts, $item);
        }
        $data['gifts'] = $data_gifts;
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function getDataForCopy(Request $request, $id)
    {
        $data = ThisModel::getDataForEdit($id);

        $data_combo_campaigns = [];
        $combo_campaigns = ComboCampaign::where('type', '!=', '2')->where('combo_category_id', $id)->get();
        foreach($combo_campaigns as $combo_campaign) {
            array_push($data_combo_campaigns, ComboCampaign::getDataForEdit($combo_campaign->id));
        }
        $data['combo_campaigns'] = $data_combo_campaigns;

        $data_gifts = [];
        $gifts = ComboCampaign::where('type', '=', '2')->where('combo_category_id', $id)->get();
        foreach($gifts as $gift) {
            $item = ComboCampaign::getDataForEdit($gift->id);
            $group_ids = [];
            $list_group_ids = ComboCampaignGroup::where('parent_id', $gift->id)->pluck('combo_campaign_id')->toArray();
            foreach($list_group_ids as $list_group_id) {
                for($i = 0; $i < count($combo_campaigns); $i++) {
                    if($list_group_id == $combo_campaigns[$i]->id) {
                        array_push($group_ids, (string)$i);
                    }
                }
            }
            $item['group_ids'] = $group_ids;
            unset($item['id']);
            array_push($data_gifts, $item);
        }
        $data['gifts'] = $data_gifts;

        return $this->responseSuccess($data);
    }


    public function print($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::CHUONG_TRINH_KHUYEN_MAI_MOI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data_new);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function getListDataForUse(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->employee_id || !$request->customer_id) {
            $json->data = [];
        } else {
            $objects = ThisModel::getListDataForUse($request);
            $data = [];
            foreach($objects as $object) {
                if (ThisModel::checkActive($object->id, $request->customer_id, $request->employee_id)) {
                    array_push($data, $object);
                }
            }
            $json->data = $data;
        }
        return Response::json($json);
    }

    public function getDataForUse(Request $request, $id) {
        $json = new stdClass();
        if (!$request->customer_id) {
            $json->success = false;
            $json->message = "Chưa đủ thông tin khách hàng để kiểm tra";
            return Response::json($json);
        }

        if (!$request->employee_id || !$request->customer_id) {
            $json->success = false;
            $json->message = "Chưa đủ thông tin để kiểm tra";
            return Response::json($json);
        }
        if (!ThisModel::checkActive($id, $request->customer_id, $request->employee_id)) {
            $json->success = false;
            $json->message = "Không thuộc phạm vi áp dụng chương trình";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForUse($id);
        return Response::json($json);
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $data_combo_campaigns = [];
        $combo_campaigns = ComboCampaign::where('type', '!=', '2')->where('combo_category_id', $id)->get();
        foreach($combo_campaigns as $combo_campaign) {
          array_push($data_combo_campaigns, ComboCampaign::getDataForEdit($combo_campaign->id));
        }
        $data['combo_campaigns'] = $data_combo_campaigns;

        $data_gifts = [];
        $gifts = ComboCampaign::where('type', '=', '2')->where('combo_category_id', $id)->get();
        foreach($gifts as $gift) {
          $item = ComboCampaign::getDataForEdit($gift->id);
          $group_ids = [];
          $list_group_ids = ComboCampaignGroup::where('parent_id', $gift->id)->pluck('combo_campaign_id')->toArray();
          foreach($list_group_ids as $list_group_id) {
            for($i = 0; $i < count($combo_campaigns); $i++) {
              if($list_group_id == $combo_campaigns[$i]->id) {
                array_push($group_ids, (string)$i);
              }
            }
          }
          $item['group_ids'] = $group_ids;
          array_push($data_gifts, $item);
        }
        $data['gifts'] = $data_gifts;
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request)
    {
        $rules = [
          'name' => ['required', 'max:255'],
          'from_date' => 'required|date|after_or_equal:today',
          'to_date' => 'required|date|after_or_equal:from_date',
          'status' => 'required|in:1,2',
          'scope' => 'required|in:1,2',
          'companies' => 'required_if:scope,2|nullable',
          'companies.*' => 'exists:companies,id',
          'customers' => 'required|in:1,2',
          'customer_groups' => 'required_if:customers,2|nullable|array|min:1',
          'customer_groups.*' => 'exists:customer_groups,id',
          'sellers' => 'required|in:1,2',
          'departments' => 'required_if:sellers,2|nullable|array|min:1',
          'departments.*' => 'exists:departments,id',
          'combo_campaigns' => 'required|array|min:1',
          'combo_campaigns.*.name' => 'required|max:255|unique:combo_campaigns,name',
          'combo_campaigns.*.products' => 'required|array|min:1',
          'combo_campaigns.*.products.*.product_id' => 'required|exists:products,id',
          'combo_campaigns.*.products.*.unit_id' => 'required|exists:units,id',
          'combo_campaigns.*.products.*.max_qty' => 'required|numeric|min:1',
          'combo_campaigns.*.products.*.buy_qty' => "required_if:combo_campaigns.*.type,=,1",
          'combo_campaigns.*.checkpoints' => 'required|array|min:1',
          'combo_campaigns.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
          'combo_campaigns.*.checkpoints.*.groups' => 'required|array|min:1',
          'combo_campaigns.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
          'combo_campaigns.*.checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
          'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
          'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
          'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
          'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.max_qty' => 'required|numeric|min:1|max:999999',

          'gifts' => 'nullable|array',
          'gifts.*.name' => 'required|max:255',
          'gifts.*.group_ids' => 'required|array|min:1',
          'gifts.*.checkpoints' => 'required|array|min:1',
          'gifts.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
          'gifts.*.checkpoints.*.groups' => 'required|array|min:1',
          'gifts.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
          'gifts.*.checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
          'gifts.*.checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
          'gifts.*.checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
          'gifts.*.checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
          'gifts.*.checkpoints.*.groups.*.options.*.products.*.max_qty' => 'required|numeric|min:1|max:999999',
      ];

      if ($request->approved == 1) {
          $rules = array_merge($rules, [
              'attachments' => 'required|array|min:1',
              'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
          ]);
      }

      $validate = Validator::make(
          $request->all(),
          $rules,
          [
              'name.required' => 'Bắt buộc phải nhập',
              'name.max' => 'Nhập tối đa 255 ký tự',
              'combo_category_id.required' => 'Bắt buộc phải chọn',
              'from_date.required' => 'Bắt buộc phải nhập',
              'from_date.date' => 'Không hợp lệ',
              'from_date.after_or_equal' => 'Không hợp lệ',
              'to_date.required' => 'Bắt buộc phải nhập',
              'to_date.date' => 'Không hợp lệ',
              'to_date.after_or_equal' => 'Phải kết thúc sau ngày bắt đầu',
              'status.required' => 'Bắt buộc phải chọn',
              'scope.required' => 'Bắt buộc phải chọn',
              'customers.required' => 'Bắt buộc phải chọn',
              'sellers.required' => 'Bắt buộc phải chọn',
              'companies.required_if' => 'Bắt buộc phải chọn',
              'customer_groups.required_if' => 'Bắt buộc phải chọn',
              'departments.required_if' => 'Bắt buộc phải chọn',
              'attachments.required' => 'Bắt buộc phải chọn',
              'attachments.min' => 'Bắt buộc phải chọn',
              'attachments.*.required' => 'Bắt buộc phải chọn',
              'attachments.*.file' => 'Không hợp lệ',
              'attachments.*.mimes' => 'Không hợp lệ',

              'combo_campaigns.*.name.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.name.unique' => 'Đã tồn tại',
              'combo_campaigns.*.combo_category_id.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.products.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.products.min' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.products.*.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.products.*.min' => 'Không hợp lệ',
              'combo_campaigns.*.promotions.*.min' => 'Không hợp lệ',
              'combo_campaigns.*.promotions.*.qty.required' => 'Không hợp lệ',
              'combo_campaigns.*.promotions.*.qty.min' => 'Không hợp lệ',
              'combo_campaigns.*.checkpoints.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.min' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.qty.min' => 'Không hợp lệ',
              'combo_campaigns.*.checkpoints.*.qty.max' => 'Không hợp lệ',
              'combo_campaigns.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
              'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.attachments.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.attachments.min' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.attachments.*.required' => 'Bắt buộc phải chọn',
              'combo_campaigns.*.attachments.*.file' => 'Không hợp lệ',
              'combo_campaigns.*.attachments.*.mimes' => 'Không hợp lệ',

              'gifts.*.name.required' => 'Bắt buộc phải nhập',
                'gifts.*.name.unique' => 'Đã tồn tại',
                'gifts.*.group_ids.required' => 'Bắt buộc phải nhập',
                'gifts.*.combo_category_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.promotions.*.min' => 'Không hợp lệ',
                'gifts.*.promotions.*.qty.required' => 'Không hợp lệ',
                'gifts.*.promotions.*.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.qty.max' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.min' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.*.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.*.file' => 'Không hợp lệ',
                'gifts.*.attachments.*.mimes' => 'Không hợp lệ',
          ]
      );

      $json = new stdClass();

      if ($validate->fails()) {
          $json->success = false;
          $json->errors = $validate->errors();
          $json->message = "Tạo thất bại!";
          return Response::json($json);
      }

      DB::beginTransaction();
      try {
          $object = new ThisModel();
          $object->name = $request->name;
          $object->from_date = $request->from_date;
          $object->to_date = $request->to_date;
          $object->scope = $request->scope;
          $object->sellers = $request->sellers;
          $object->customers = $request->customers;
          $object->note = $request->note;
          $object->is_old_campaign = 0;
          $object->status = $request->status;
          $object->approved = $request->approved == 1;

          if ($request->attachments) {
              $s3Client = new CmcS3Helper();
              $results = $s3Client->putFiles($request->attachments, 'promo_campaigns');
              $results[] = $object->attachments;
              $object->attachments = join(', ', $results);
          }

          $object->save();

          if ($object->scope == ThisModel::MOT_PHAN) {
              $object->companies()->sync($request->companies);
          }
          if ($object->sellers == ThisModel::MOT_PHAN) {
              $object->departments()->sync($request->departments);
          }
          if ($object->customers == ThisModel::MOT_PHAN) {
              $object->customer_groups()->sync($request->customer_groups);
          }


          // Save campaigns
          $combo_campaign_ids = [];
          $combo_campaigns = $request->combo_campaigns;
          foreach($combo_campaigns as $combo_campaign) {
              $campaign = new ComboCampaign();
              $campaign->type = $combo_campaign['type'];
              $campaign->code = randomString(10);
              $campaign->combo_category_id = $object->id;
              $campaign->name = $combo_campaign['name'];

              $campaign->save();

              $campaign->generateCode();
              array_push($combo_campaign_ids, $campaign->id);

              $campaign->syncDetails($combo_campaign['products'], $combo_campaign['checkpoints'], []);
          }

          // Save gifts
          $gifts = $request->gifts;
          if(!empty($gifts)) {
            foreach($gifts as $combo_campaign) {
              if(!empty($combo_campaign['id'])) {
                $gift = ComboCampaign::findOrFail($combo_campaign['id']);
                $gift->name = $combo_campaign['name'];
                $gift->type = $combo_campaign['type'];
                $gift->save();
                $gift->syncDetails([], $combo_campaign['checkpoints'], []);
                $gift->syncGroup($combo_campaign['group_ids'], $combo_campaign_ids);
              } else {
                $gift = new ComboCampaign();
                $gift->type = $combo_campaign['type'];
                $gift->code = randomString(10);
                $gift->combo_category_id = $object->id;
                $gift->name = $combo_campaign['name'];

                $gift->save();

                $gift->generateCode();
                array_push($combo_campaign_ids, $campaign->id);

                $gift->syncDetails([], $combo_campaign['checkpoints'], []);
                $gift->syncGroup($combo_campaign['group_ids'], $combo_campaign_ids);
              }
            }
          }

          DB::commit();
          $json->success = true;
          $json->message = "Tạo thành công!";

          return Response::json($json);
      } catch (Exception $e) {
          DB::rollBack();
          throw new Exception($e->getMessage());
          $json->success = false;
          $json->message = "Đã có lỗi xảy ra!";
          return Response::json($json);
      }
    }

    public function update(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa chương trình này";
            return Response::json($json);
        };

        $rule = [
            'name' => ['required', 'max:255'],
            'to_date' => 'required|date|after_or_equal:from_date',
            'status' => 'required|in:1,2',
            'scope' => 'required|in:1,2',
            'companies' => 'required_if:scope,2|nullable',
            'companies.*' => 'exists:companies,id',
            'customers' => 'required|in:1,2',
            'customer_groups' => 'required_if:customers,2|nullable|array|min:1',
            'customer_groups.*' => 'exists:customer_groups,id',
            'sellers' => 'required|in:1,2',
            'departments' => 'required_if:sellers,2|nullable|array|min:1',
            'departments.*' => 'exists:departments,id',

            'combo_campaigns' => 'required|array|min:1',
            'combo_campaigns.*.name' => 'required|max:255',
            'combo_campaigns.*.products' => 'required|array|min:1',
            'combo_campaigns.*.products.*.product_id' => 'required|exists:products,id',
            'combo_campaigns.*.products.*.unit_id' => 'required|exists:units,id',
            'combo_campaigns.*.products.*.max_qty' => 'required|numeric|min:1',
            'combo_campaigns.*.products.*.buy_qty' => "required_if:combo_campaigns.*.type,=,1",
            'combo_campaigns.*.checkpoints' => 'required|array|min:1',
            'combo_campaigns.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'combo_campaigns.*.checkpoints.*.groups' => 'required|array|min:1',
            'combo_campaigns.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
            'combo_campaigns.*.checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
            'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
            'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
            'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
            'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.*.max_qty' => 'required|numeric|min:1|max:999999',

            'gifts' => 'nullable|array',
            'gifts.*.name' => 'required|max:255',
            'gifts.*.group_ids' => 'required|array|min:1',
            'gifts.*.checkpoints' => 'required|array|min:1',
            'gifts.*.checkpoints.*.qty' => 'required|numeric|min:1|max:999999',
            'gifts.*.checkpoints.*.groups' => 'required|array|min:1',
            'gifts.*.checkpoints.*.groups.*.options' => 'required|array|min:1',
            'gifts.*.checkpoints.*.groups.*.options.*.products' => 'required|array|min:1',
            'gifts.*.checkpoints.*.groups.*.options.*.products.*.product_id' => 'required|exists:products,id',
            'gifts.*.checkpoints.*.groups.*.options.*.products.*.unit_id' => 'required|exists:units,id',
            'gifts.*.checkpoints.*.groups.*.options.*.products.*.qty' => 'required|numeric|min:1|max:999999',
            'gifts.*.checkpoints.*.groups.*.options.*.products.*.max_qty' => 'required|numeric|min:1|max:999999',
        ];

        if ($object->from_date > date('Y-m-d')) {
            $rule = array_merge($rule, [
                'from_date' => 'required|date|after_or_equal:today',
            ]);
        } else {
            $rule = array_merge($rule, [
                'from_date' => 'required|date',
            ]);
        }

        if (!$object->attachments && $request->approved == 1) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'combo_category_id.required' => 'Bắt buộc phải chọn',
                'from_date.required' => 'Bắt buộc phải nhập',
                'from_date.date' => 'Không hợp lệ',
                'from_date.after_or_equal' => 'Không hợp lệ',
                'to_date.required' => 'Bắt buộc phải nhập',
                'to_date.date' => 'Không hợp lệ',
                'to_date.after_or_equal' => 'Phải kết thúc sau ngày bắt đầu',
                'status.required' => 'Bắt buộc phải chọn',
                'scope.required' => 'Bắt buộc phải chọn',
                'customers.required' => 'Bắt buộc phải chọn',
                'sellers.required' => 'Bắt buộc phải chọn',
                'company_id.required_if' => 'Bắt buộc phải chọn',
                'customer_group_id.required_if' => 'Bắt buộc phải chọn',
                'department_id.required_if' => 'Bắt buộc phải chọn',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',

                'combo_campaigns.*.name.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.name.unique' => 'Đã tồn tại',
                'combo_campaigns.*.combo_category_id.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.products.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.products.min' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.products.*.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.products.*.min' => 'Không hợp lệ',
                'combo_campaigns.*.promotions.*.min' => 'Không hợp lệ',
                'combo_campaigns.*.promotions.*.qty.required' => 'Không hợp lệ',
                'combo_campaigns.*.promotions.*.qty.min' => 'Không hợp lệ',
                'combo_campaigns.*.checkpoints.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.min' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.qty.min' => 'Không hợp lệ',
                'combo_campaigns.*.checkpoints.*.qty.max' => 'Không hợp lệ',
                'combo_campaigns.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
                'combo_campaigns.*.checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.attachments.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.attachments.min' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.attachments.*.required' => 'Bắt buộc phải chọn',
                'combo_campaigns.*.attachments.*.file' => 'Không hợp lệ',
                'combo_campaigns.*.attachments.*.mimes' => 'Không hợp lệ',

                'gifts.*.name.required' => 'Bắt buộc phải nhập',
                'gifts.*.name.unique' => 'Đã tồn tại',
                'gifts.*.group_ids.required' => 'Bắt buộc phải nhập',
                'gifts.*.combo_category_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.promotions.*.min' => 'Không hợp lệ',
                'gifts.*.promotions.*.qty.required' => 'Không hợp lệ',
                'gifts.*.promotions.*.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.qty.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.qty.max' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.unit_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.checkpoints.*.groups.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.min' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.required' => 'Bắt buộc phải nhập',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.min' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.groups.*.options.*.products.qty.max' => 'Không hợp lệ',
                'gifts.*.checkpoints.*.groups.*.options.*.products.unit_id.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.min' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.*.required' => 'Bắt buộc phải chọn',
                'gifts.*.attachments.*.file' => 'Không hợp lệ',
                'gifts.*.attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->name = $request->name;
            $object->from_date = $request->from_date;
            $object->to_date = $request->to_date;
            $object->scope = $request->scope;
            $object->sellers = $request->sellers;
            $object->is_old_campaign = 0;
            $object->customers = $request->customers;
            if ($object->scope == ThisModel::MOT_PHAN) {
                $object->companies()->sync($request->companies);
            }
            if ($object->sellers == ThisModel::MOT_PHAN) {
                $object->departments()->sync($request->departments);
            }
            if ($object->customers == ThisModel::MOT_PHAN) {
                $object->customer_groups()->sync($request->customer_groups);
            }
            $object->status = $request->status;
            $object->note = $request->note;
            $object->approved = $request->approved == 1;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'promo_campaigns');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();


            $combo_campaigns = $request->combo_campaigns;
            // Save campaigns
            $comboCampaignIds = ComboCampaign::where('combo_category_id', $object->id)->where('type', '!=', '2')->get();
            foreach($comboCampaignIds as $comboCampaignId) {
              $deleted = true;
              foreach($combo_campaigns as $combo_campaign) {
                if(!empty($combo_campaign['id']) && $comboCampaignId->id == (int)$combo_campaign['id']) {
                  $deleted = false;
                }
              }
              if($deleted) $comboCampaignId->softDelete();
            }
            $combo_campaign_ids = [];
            foreach($combo_campaigns as $combo_campaign) {
                if(!empty($combo_campaign['id'])) {
                  $campaign = ComboCampaign::findOrFail($combo_campaign['id']);
                  $campaign->name = $combo_campaign['name'];
                  $campaign->type = $combo_campaign['type'];
                  $campaign->save();
                  array_push($combo_campaign_ids, $campaign->id);
                  $campaign->syncDetails($combo_campaign['products'], $combo_campaign['checkpoints'], []);
                } else {
                  $campaign = new ComboCampaign();
                  $campaign->type = $combo_campaign['type'];
                  $campaign->code = randomString(10);
                  $campaign->combo_category_id = $object->id;
                  $campaign->name = $combo_campaign['name'];

                  $campaign->save();

                  $campaign->generateCode();
                  array_push($combo_campaign_ids, $campaign->id);

                  $campaign->syncDetails($combo_campaign['products'], $combo_campaign['checkpoints'], []);
                }
            }

            // Save gifts
            $comboCampaignGiftIds = ComboCampaign::where('combo_category_id', $object->id)->where('type', '=', '2')->get();
            $gifts = $request->gifts;
            if(!empty($gifts)) {
              foreach($comboCampaignGiftIds as $comboCampaignGiftId) {
                $deleted = true;
                foreach($gifts as $gift) {
                  if(!empty($gift['id']) && $comboCampaignGiftId->id == (int)$gift['id']) {
                    $deleted = false;
                  }
                }
                if($deleted) $comboCampaignGiftId->softDelete();
              }
              foreach($gifts as $combo_campaign) {
                if(!empty($combo_campaign['id'])) {
                  $gift = ComboCampaign::findOrFail($combo_campaign['id']);
                  $gift->name = $combo_campaign['name'];
                  $gift->type = $combo_campaign['type'];
                  $gift->save();
                  $gift->syncDetails([], $combo_campaign['checkpoints'], []);
                  $gift->syncGroup($combo_campaign['group_ids'], $combo_campaign_ids);
                } else {
                  $gift = new ComboCampaign();
                  $gift->type = $combo_campaign['type'];
                  $gift->code = randomString(10);
                  $gift->combo_category_id = $object->id;
                  $gift->name = $combo_campaign['name'];

                  $gift->save();

                  $gift->generateCode();
                  array_push($combo_campaign_ids, $campaign->id);

                  $gift->syncDetails([], $combo_campaign['checkpoints'], []);
                  $gift->syncGroup($combo_campaign['group_ids'], $combo_campaign_ids);
                }
              }
            } else {
              foreach($comboCampaignGiftIds as $comboCampaignGiftId) {
                $comboCampaignGiftId->softDelete();
              }
            }

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function delete($id)
    {
        // $model = ProductModel::findOrFail($id);
        // if (!$model->canDelete()) {
        //     $message = array(
        //         "message" => "Model đã được sử dụng!",
        //         "alert-type" => "warning"
        //     );
        //     return redirect()->route('model.index')->with($message);
        // }
        // $model->status = 0;
        // $model->save();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('newComboCategory.index')->with($message);
    }

    public function extend(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canExtend()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền gia hạn chương trình này";
            return Response::json($json);
        };

        $rule = [
            'new_expire_date' => 'required|date|after_or_equal:'.$object->from_date,
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'new_expire_date.required' => 'Bắt buộc phải nhập',
                'new_expire_date.date' => 'Không hợp lệ',
                'new_expire_date.after_or_equal' => 'Không hợp lệ',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Gia hạn thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->to_date = $request->new_expire_date;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'promo_campaigns');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            DB::commit();
            $json->success = true;
            $json->message = "Gia hạn thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canChangeStatus()) {
            $object->status = $request->status;
            $object->save();
            $message = array(
                "message" => "Thao tác thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Thao tác thất bại!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('newComboCategory.index')->with($message);
    }
}
