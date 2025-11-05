<div class="modal fade" id="selectEmployees" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Chọn đại diện bên giao</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="get" action="{{ route('warehouseExport.printAcceptanceReport', 'warehouseExportId') }}" id="formPrintAcceptanceReport">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Chọn biên bản <span class="text-danger">(*)</span></label>
                        <select class="form-control" id="template-list" name="template_id">
                            <option value="">Chọn mẫu in</option>
                            @foreach($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                            @endforeach
                        </select>
                        <span class="invalid-feedback templates-errors d-none" role="alert">
                            <strong>Vui lòng chọn 1 mẫu in</strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>Nhân viên đại diện <span class="text-danger">(*)</span></label>
                        <select class="form-control select2-in-modal" id="employees-list" name="employee_id">

                        </select>
                        <span class="invalid-feedback employees-errors d-none" role="alert">
                            <strong>Vui lòng chọn 1 nhân viên đại diện</strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="required-label">Đại diện người nhận <span class="text-danger">(*)</span></label>
                        <input class="form-control" type="text" name="employee_receiver" id="employee_receiver">
                        <span class="invalid-feedback employee_receiver-errors d-none" role="alert">
                            <strong>Vui lòng nhập đại diện người nhận</strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label>Chức vụ <span class="text-danger">(*)</span></label>
                        <input class="form-control" type="text" name="role_name"  id="role_name">
                        <span class="invalid-feedback role_name-errors d-none" role="alert">
                            <strong>Vui lòng nhập chức vụ</strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="required-label">Số điện thoại <span class="text-danger">(*)</span></label>
                        <input class="form-control telephone-input" type="text" name="telephone" id="telephone">
                        <span class="invalid-feedback telephone-errors d-none" role="alert">
                            <strong>Vui lòng nhập số điện thoạt</strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"> <i class="fa fa-print"></i> In</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Thoát</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    let objectId
    $(document).ready(function () {
        if (typeof genSelectEmployees !== 'undefined' && genSelectEmployees) {
            let options = EMPLOYEES.map(e => {
                return `<option value="${e.id}">${e.name}</option>`
            })
            options.unshift('<option value="">Chọn nhân viên</option>')
            $('#employees-list').empty();
            $('#employees-list').append(options);
        }
    })
    $(document).on('click', '.print-acceptance-report', function (e) {
        e.preventDefault();
        objectId = $(this).data('object-id');
        if (typeof genSelectEmployees === 'undefined' || !genSelectEmployees) {
            let url = '{{ route('warehouseExport.getEmployeesInstallPlan', 'objectId') }}'.replace('objectId', objectId);

            $.ajax({
                type: 'GET',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
                    let options;
                    if (response.success && response.data.length) {
                        options = response.data.map(e => {
                            return `<option value="${e.employee_id}">${e.info.fullname} - ${e.info.code} ${e.is_leader ? '(trưởng nhóm)' : ''}</option>`
                        })
                    } else {
                        options = EMPLOYEES.map(e => {
                            return `<option value="${e.id}">${e.name}</option>`
                        })
                        options.unshift('<option value="">Chọn nhân viên</option>')
                    }
                    $('#employees-list').empty();
                    $('#employees-list').append(options);
                    $('#selectEmployees').modal('show');
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {

                }
            });
        } else {
            $('#selectEmployees').modal('show');
        }

    })

    $('#formPrintAcceptanceReport').submit(function (e) {
        e.preventDefault();
        if ($('#employees-list').val() && $('#template-list').val() && $('#employee_receiver').val() && $('#role_name').val() && $('#telephone').val()) {
            $('.templates-errors').addClass('d-none').removeClass('d-block');
            $('.employees-errors').addClass('d-none').removeClass('d-block');
            $('.employee_receiver-errors').addClass('d-none').removeClass('d-block');
            $('.role_name-errors').addClass('d-none').removeClass('d-block');
            $('.telephone-errors').addClass('d-none').removeClass('d-block');
            let url = urlPrint.replace('objectId', objectId),
                template_id = $('#template-list').val(),
                employee_id = $('#employees-list').val(),
                employee_receiver = $('#employee_receiver').val(),
                role_name = $('#role_name').val(),
                telephone = $('#telephone').val();
            url += `?template_id=${template_id}&employee_id=${employee_id}&employee_receiver=${employee_receiver}&role_name=${role_name}&telephone=${telephone}`
            window.open(url, '_blank').focus();
        } else {
            if(!$('#template-list').val()) {
                $('.templates-errors').removeClass('d-none').addClass('d-block');
            }
            if(!$('#employees-list').val()) {
                $('.employees-errors').removeClass('d-none').addClass('d-block');
            }
            if(!$('#employee_receiver').val()) {
                $('.employee_receiver-errors').removeClass('d-none').addClass('d-block');
            }
            if(!$('#role_name').val()) {
                $('.role_name-errors').removeClass('d-none').addClass('d-block');
            }
            if(!$('#telephone').val()) {
                $('.telephone-errors').removeClass('d-none').addClass('d-block');
            }
        }
    })
</script>
