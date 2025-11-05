@php
    $accept_delete = $accept_delete ?? true;
@endphp
<div class="form-group">
    {!! ($title ?? false) ? "<label>$title:</label>" : '' !!} </label>
    <div class="d-flex flex-wrap">
        <div class="document-item" ng-repeat="d in {{ $object_name }}.{{ $field_name }}">
            <a ng-if="{{ $accept_delete }}" href="javascript:void(0)" class="remove" ng-click="{{ $object_name }}.deleteFile(d, '{{ $field_name }}')">
                <i class="fa fa-times"></i>
            </a>
            <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
            <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
        </div>
        <div class="document-item" ng-repeat="d in {{ $object_name }}.addition_{{ $field_name }}"
            title="<% d.name ? d.name : 'Chọn file' %>"
            ng-class="{'error': errors && errors['{{ $validate_name ?? $field_name }}.' + $index]}">
            <a href="javascript:void(0)" class="remove" ng-click="{{ $object_name }}.removeFile($index, '{{ $field_name }}')"><i
                    class="fa fa-times"></i></a>
            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                for="<% d.element_id %>" ng-if="!d.name"></label>
            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                for="<% d.element_id %>" ng-if="d.name"></label>
            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                for="<% d.element_id %>"><% d.name ? d.name : 'Chọn file' %></label>
            <input class="d-none attachments" type="file"
                accept=".pdf,.jpg,.png,.jpeg,.docx,.zip" id="<% d.element_id %>">
        </div>
        <div class="document-item" id="addFileBtn">
            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                ng-click="{{ $object_name }}.addFile('{{ $field_name }}')"></a>
        </div>
    </div>
    <span class="invalid-feedback d-block" role="alert">
        <strong><% errors[{{ $validate_name ?? $field_name }}][0] %></strong>
    </span>
</div>
