<div class="form-group">
    <label>{{ $title }}: </label>
    <div class="d-flex">
        <div class="document-item" ng-repeat="d in {{ $form_document }}">
            <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                <i class="fa fa-times"></i>
            </a>
            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
        </div>
        <div class="document-item" ng-repeat="d in addition_attachments"
            title="<% d.name ? d.name : 'Chọn file' %>"
            ng-class="{'error': errors && errors['{{ $field_name }}.' + $index]}">
            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                    class="fa fa-times"></i></a>
            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                for="document<% $index %>" ng-if="!d.name"></label>
            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                for="document<% $index %>" ng-if="d.name"></label>
            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
            <input class="d-none attachments" data-index="<% $index %>" type="file"
                accept=".pdf,.jpg,.png,.jpeg,.docx,.xls,.xlsx" id="document<% $index %>" name="attachments[]">
        </div>
        <div class="document-item">
            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                ng-click="addFile()"></a>
        </div>
    </div>
    <span class="invalid-feedback d-block" role="alert">
        <strong><% errors['{{ $field_name }}'][0] %></strong>
    </span>
</div>
