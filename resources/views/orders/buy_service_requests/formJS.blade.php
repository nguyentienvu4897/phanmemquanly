{{--   <script>--}}
    $scope.costs = @json(\App\Model\Accounting\Cost::getForSelect());
    $scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
    $scope.getFileName = getFileName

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

    

