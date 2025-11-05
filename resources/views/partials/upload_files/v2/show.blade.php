<div class="form-group">
    {!! ($title ?? false) ? "<label>$title:</label>" : '' !!} </label>
    <div class="d-flex">
        <div class="document-item" ng-repeat="d in {{ $object_name }}.{{ $field_name }}">
            <a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
            <a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
        </div>
    </div>
</div>
