@php
    $form = $object_name ?? 'form';
    $no_comment = $no_comment ?? false;
    $is_preview = $is_preview ?? false;
@endphp

<!-- Thông tin cơ bản -->
@if(!$is_preview && (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc') ))
<div class="col-md-4">
@else
<div class="col-md-4" ng-class="{ 'offset-md-2': !{{ $form }}.departments_support.length }">
@endif
    @include('partials.sale.support_accounting.basic-info')
</div>
@if($is_preview)
    <div class="col-md-4">
        <!-- Phòng thực hiện -->
    @include('partials.sale.support_accounting.department-main')

    </div>
    <div class="col-md-4">
    <!-- Phòng hỗ trợ -->
    @include('partials.sale.support_accounting.departments-support')

    </div>
@else
<div class="col-md-4">
    <!-- Phòng thực hiện -->
    @include('partials.sale.support_accounting.department-main')

    <!-- Phòng hỗ trợ -->
    @include('partials.sale.support_accounting.departments-support')

</div>
@endif

@if(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc'))
<div class="col-md-4" ng-if="!isPreview">
    <!-- Dự kiến kết quả kinh doanh -->
    @include('partials.sale.support_accounting.business-result')
</div>
@endif

@if (!$no_comment && !$is_preview)
    <div class="col-md-12">
        <hr>
        <div class="form-group" ng-if="{{ $form }}.valid_approve_document">
            <label class="form-label">File đính kèm (PDF)</label>
            <span class="text-danger">(*)</span>
            <div class="form-control"><a href="<% {{ $form }}.valid_approve_document %>" target="_blank"><i class="fa fa-file-pdf-o"></i> <% getFileName({{ $form }}.valid_approve_document) %> </a></div>
        </div>
        <div class="form-group" ng-if="{{ $form }}.change_valid_approver_note">
            <label class="form-label">Ghi chú chuyển duyệt hiệu lực</label>
            <textarea rows="3" class="form-control" ng-model="{{ $form }}.change_valid_approver_note" disabled=""></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Ghi chú duyệt</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" ng-model="{{ $form }}.valid_comment"></textarea>
            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_comment']">
			<strong><% errors['valid_comment'][0] %></strong>
		</span>
        </div>
    </div>
@endIf
