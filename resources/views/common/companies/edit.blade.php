@extends('layouts.app')
@section('title')
    Sửa công ty
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('editCompany') }}
@endsection

@section('content')
    <div ng-controller="CompanyEdit">
        @include('common.companies.form')
    </div>
@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.common.Company')
<script>
    app.controller('CompanyEdit', function ($scope) {
        $scope.banks = @json($banks);
        $scope.bankBranches = {};
        $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
        let bankBranches = @json($bankBranches);
        $scope.company = new Company(@json($company));

        $scope.arrayInclude = arrayInclude;

        for (account in $scope.company.accounts) {
            $scope.bankBranches[$scope.company.accounts[account].bank_id] = bankBranches.filter(element => element.bank_id == $scope.company.accounts[account].bank_id);
        }

        $scope.company.nation_id = 1;
        $scope.roles = @json(\App\Model\Common\Role::getForSelect());
        $scope.companies = @json($companies);
        // $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
        $scope.warehouses = @json($warehouses);

        $scope.isEdit = !!$scope.company.id;

        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
		$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

        $scope.chooseBank = function (bank_id, index) {
            $scope.bankBranches[index] = bankBranches.filter(element => element.bank_id == bank_id);
            console.log($scope.bankBranches[index]);
        };

        $scope.provinces = {
			[$scope.company.nation_id]: @json($provinces)
		};

        $scope.districts = {
			[$scope.company.province_id]: @json($districts)
		};
        $scope.wards = {
			[$scope.company.district_id]: @json($wards)
		};
		$scope.hamlets = {
			[$scope.company.ward_id]: @json($hamlets)
		};

        @include('partials.modals.js.locationJs')

        $(document).on('change', ".upload-image", function() {
            if (this.files && this.files[0]) {
                var url = "{{ route('uploadImg') }}";
                var data = new FormData();
                data.append('_token', CSRF_TOKEN);
                data.append('file[]', this.files[0]);
                $.ajax({
                    url: url,
                    dataType: 'text',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: data,
                    type: 'post',
                    success: (res) => {
                        res = JSON.parse(res);
                        if (res.success) $scope.company[$(this).data('field')] = res.data.pop();
                        else toastr.warning(res.message);
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        })

        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.company.submit_data;
            data = jsonToFormData(data);
            if ($scope.company.file_name_passport) data.append('attachment_passport', $('#wr_document').get(0).files[0]);

            $.ajax({
                type: 'POST',
                url: "{{ route('company.update', $company->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                processData: false,
                contentType: false,
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('company.list') }}";
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $(document).on('change', '.wr_attachments', function (e) {
            let index = $(this).data('index');
            let filename = e.target.files[0].name;
            $scope.company.file_name_passport = filename;
            $scope.$applyAsync();
        })

        $scope.deleteFile = function () {
            $scope.company.file_name_passport = null;
            $scope.company.attachment_passport = null;
            $('#wr_document').val('');
            $scope.$applyAsync();
        }
    });
</script>
@endsection
