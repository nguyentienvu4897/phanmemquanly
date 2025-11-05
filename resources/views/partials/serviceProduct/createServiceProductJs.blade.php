$scope.product = new TmpProduct({
  product_type: 'service_product',
  product_cate: 'service_product',
  is_service_product: true
});
$scope.cates = cates;
$scope.unittechs = @json(\App\Model\Product\Unittech::select(['id', 'name'])->get());
$scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
$scope.arrayInclude = arrayInclude;
$scope.getNamePrice = getNamePrice;

$scope.changeGroup = function() {
    if($scope.product.group_id != "") {
        sendRequest({
            type: 'GET',
            url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
            success: function(response) {
                response.attributes.forEach(val => {
                    val.require = true;
                })
                $scope.product.attributes = response.attributes;
            }
        }, $scope);
    }
};

$scope.product.galleries = [];
var galleries_options = {
    url: "{{ route('uploadProductImg') }}",
    headers: {
        'X-CSRF-TOKEN': CSRF_TOKEN
    },
    autoProcessQueue: true,
    uploadMultiple: true,
    parallelUploads: 5,
    maxFilesize: 5,
    acceptedFiles: ".jpeg,.jpg,.png",
    dictFileTooBig: 'Image is bigger than 5MB',
    addRemoveLinks: true,
    previewsContainer: null,
    hiddenInputContainer: "body",
    success: function (file, res) {
        if (res.success) {
            var url = res.data.pop();
            file.url = url;
            if (file.previewElement) file.previewElement.parentNode.removeChild(file.previewElement);
            $scope.product.galleries.push(url);
            $scope.$apply();
        }
    }
}
$("div#galleries").dropzone(galleries_options);

$(document).on('change', "#upload-avatar", function() {
    if (this.files && this.files[0]) {
        var url = "{{ route('uploadProductImg') }}";
        var data = new FormData();
        data.append('_token', CSRF_TOKEN);
        data.append('file[]', this.files[0]);
        $scope.image_loading = true;
        $.ajax({
            url: url,
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: 'post',
            success: function (res) {
                res = JSON.parse(res);
                if (res.success) {
                    $scope.product.avatar = res.data.pop();
                    $scope.image_loading = false;
                    $scope.$apply();
                }
            }
        });
    }
})

$scope.deleteImg = function(name) {
    $.ajax({
        type: 'POST',
        url: "{{ route('deleteImg') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            img: name
        },
        success: function(response) {
            if (response.success) {
                $scope.product.galleries = $scope.product.galleries.filter(function(img) {return img != name});
                $scope.$apply();
            }
        }
    });
}
let tmpProductServiceCallback = null;
$scope.submit = function() {
    var url = "{{ route('productStoreService') }}";
    $scope.loadingTmpProduct = true;
    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
        },
        data: {...$scope.product.submit_data},
        success: function(response) {
            if (response.success) {
                if (tmpProductServiceCallback) tmpProductServiceCallback(response);
                $("#addNewServiceProduct").modal("hide");
                toastr.success(response.message);
                $scope.errors = null;
                $scope.product = new TmpProduct({
                  product_type: 'service_product',
                  product_cate: 'service_product',
                  is_service_product: true
                });
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function(error) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingTmpProduct = false;
            $scope.$applyAsync();
        }
    });
}
