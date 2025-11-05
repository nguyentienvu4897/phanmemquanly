<div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">In hợp đồng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Mẫu in</label>
                    <select class="form-control" id="select-print-template">
                        <option value="">Chọn mẫu in</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="button" class="btn btn-success btn-cons btn-handle-print">
                        <i class="fa fa-print"></i> IN
                    </button>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script>
    $(document).ready(function () {
        let options = printOptions.map(o => {
            return `<option value="${o.url}">${o.title}</option>`
        })
        $('#select-print-template').append(options)
    })

    let contractId = null;
    $(document).on('click', '.print-contract', function (event) {
        event.preventDefault();
        contractId = $(this).data('id');
        $('#selectTemplatePrint').modal('show')
    })

    $(document).on('click', '.btn-handle-print', function (event) {
        event.preventDefault();
        let url = $('#select-print-template').val()
        url = url.replace('contractId', contractId);
        window.open(url, '_blank').focus();
    })
</script>
