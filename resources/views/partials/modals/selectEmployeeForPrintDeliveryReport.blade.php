<div class="modal fade" id="selectEmployeeForPrintDeliveryReport" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Chọn đại diện người giao</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="get" action="#" id="formPrintDeliveryReport">
                <div class="modal-body">
                    <div class="form-group">
                        <select class="form-control select2-in-modal" name="employee_id">
                            <option value="">Chọn nhân viên</option>
                            @foreach (App\Employee::getAll() as $e)
                                <option value="{{ $e->id }}">{{ $e->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Thoát</button>
                    <button type="submit" class="btn btn-primary">In</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $(document).on('click', '.print-delivery-report', function (e) {
        e.preventDefault();
        let warehouseExportId = $(this).data('warehouse-export-id');
        let formAction = '{{ route('warehouseExport.printDeliveryReport', 'warehouseExportId') }}'.replace('warehouseExportId', warehouseExportId);

        $('#formPrintDeliveryReport').attr('action', formAction);
        $('#selectEmployeeForPrintDeliveryReport').modal('show');
    })
    $(document).on('click', '.print-delivery-equipment-report', function (e) {
        e.preventDefault();
        let warehouseExportId = $(this).data('warehouse-export-id');
        let formAction = '{{ route('warehouseExport.printEquipmentReport', 'warehouseExportId') }}'.replace('warehouseExportId', warehouseExportId);

        $('#formPrintDeliveryReport').attr('action', formAction);
        $('#selectEmployeeForPrintDeliveryReport').modal('show');
    })
</script>
