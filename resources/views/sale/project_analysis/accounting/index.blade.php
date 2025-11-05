@php
    $form = $object_name ?? 'form';
    $no_comment = $no_comment ?? false;
    $is_preview = $is_preview ?? false;
@endphp

<!-- Thông tin cơ bản -->
<div class="col-md-4">
    @include('sale.project_analysis.accounting.basic-info')
</div>

<div class="col-md-4">
    <!-- Phòng thực hiện -->
    @include('sale.project_analysis.accounting.commission-sales')
</div>

<div class="col-md-4">
    @include('sale.project_analysis.accounting.business-result')
</div>

