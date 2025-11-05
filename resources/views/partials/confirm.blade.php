<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script>
$(document).on('click', 'a.delete', function($event, confirm) {
    var self = this;
    let text = $(self).data('text');
    if (!text) {
        text = 'Bạn chắc chắn muốn xóa bản ghi này?';
    }
    $event.preventDefault();
    swal({
        title: "Xác nhận xóa!",
        text: text,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            window.location.href = $(self).attr("href");
        }
    })
})
$(document).on('click', 'a.lock', function($event, confirm) {
    var self = this;
    $event.preventDefault();
    swal({
        title: "Xác nhận khóa!",
        text: "Bạn chắc chắn muốn khóa bản ghi này?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            window.location.href = $(self).attr("href");
        }
    })
})
$(document).on('click', 'a.unlock', function($event, confirm) {
    var self = this;
    $event.preventDefault();
    swal({
        title: "Xác nhận mở khóa!",
        text: "Bạn chắc chắn muốn mở khóa bản ghi này?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            window.location.href = $(self).attr("href");
        }
    })
})
$(document).on('click', 'a.confirm', function($event, confirm) {
    var self = this;
    $event.preventDefault();
    swal({
        title: "Xác nhận!",
        text: "Bạn chắc chắn muốn thực hiện hành động này?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            window.location.href = $(self).attr("href");
        }
    })
})

$(document).on('click', 'a.cancel_approve', function($event, confirm) {
    var self = this;
    let text = $(self).data('text');
    if (!text) {
        text = 'Bạn chắc chắn muốn xóa bản ghi này?';
    }
    $event.preventDefault();
    swal({
        title: "Xác nhận hủy duyệt!",
        text: `Bạn chắc chắn thực hiện thao tác này? <br>
        <div class="form-group text-left">
            <label class="form-label">Ghi chú</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" id="text"></textarea>
            <span class="invalid-feedback d-none" role="alert" id="required_note">
                <strong>Bạn phải nhập ghi chú </strong>
            </span>
        </div>`,
        html: true,
        type: "warning",
        showCancelButton: true,
        closeOnConfirm: false,
        // showLoaderOnConfirm: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
    }, function(isConfirm) {
        let val = document.getElementById('text').value;
        let url = $(self).data("url");
        if (isConfirm === false) return false;
        if (val === "") {
            $('#required_note').removeClass('d-none').addClass('d-block')
            return false
        } else {
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    approve_comment: val
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.reload();
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                }
            });
        }

    })
})

$(document).on('click', 'a.confirm_close', function($event, confirm) {
    var self = this;
    $event.preventDefault();
    swal({
        title: "Xác nhận đóng hợp đồng!",
        text: "Bạn chắc chắn muốn thực hiện hành động này?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            window.location.href = $(self).attr("href");
        }
    })
})

</script>
