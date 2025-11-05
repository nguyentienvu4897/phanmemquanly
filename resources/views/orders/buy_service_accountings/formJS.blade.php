{{--   <script>--}}
    $scope.costs = @json(\App\Model\Accounting\Cost::getForSelect());
    $scope.accounts = @json(\App\Model\Accounting\Account::getForSelect());
    $scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
    $scope.getFileName = getFileName
    $scope.types = @json(\App\Model\Sale\BuyServiceAccountingRequest::TYPES);
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
        return $scope.addition_attachments[$scope.addition_attachments.length - 1];
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })

    $(document).on('change', '#attachments-chooser', function(e) {
        Array.from(this.files).forEach(file => {
            let item = $scope.addFile();
            let index = $scope.addition_attachments.length - 1;
            setTimeout(() => {
                let e = document.getElementById(`document${index}`);
                let dataTransfer = new DataTransfer()
                dataTransfer.items.add(file)
                e.files = dataTransfer.files
                $(e).trigger('change');
            })
        });
        $scope.$apply();
    })

    $('.select2-supplier-all').select2({
    placeholder: "Chọn nhà cung cấp",
    allowClear: true,
    ajax: {
        delay: 350,
        url: '{{ route('searchSupplier') }}',
        data: function (params) {
            return {
                keywords: params.term
            };
        },
        dataType: 'json',
        processResults: function (data) {
            let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
            $scope.form.customer = data.data;
            return {
                results: customers
            };
        }
    }
});
