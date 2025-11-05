@php
    $form = $object_name ?? 'form';
@endphp
<div class="col-md-3" ng-if="showSelection.company">
    <div class="form-group custom-group">
        <label>Công ty</label>
        <select class="form-control select2" ng-model="{{ $form }}.companies" multiple ng-change="changeCompany(); filter(1)">
            <option ng-repeat="c in companies" value="<% c.id %>" ng-selected="arrayInclude({{ $form }}.companies, c.id)">
                <% c.name %>
            </option>
        </select>
    </div>
</div>

<div class="col-md-3" ng-if="showSelection.department || showSelection.part">
    <div class="form-group custom-group">
        <label>Phòng ban</label>
        <select class="form-control select2" ng-model="{{ $form }}.departments" multiple ng-change="changeDepartment(); filter(1)">
            <optgroup ng-repeat="c in departmentsGroupByCompany" label="<% c.name %>">
                <option ng-repeat="d in c.departments" value="<% d.id %>" ng-selected="arrayInclude({{ $form }}.departments, d.id)">
                    <% d.name %>
                </option>
            </optgroup>
        </select>
    </div>
</div>

<div class="col-md-3" ng-if="showSelection.part">
    <div class="form-group custom-group">
        <label>Bộ phận</label>
        <select class="form-control select2" ng-model="{{ $form }}.parts" multiple ng-change="changePart(); filter(1)">
            <optgroup ng-repeat="d in partsGroupByDepartment" label="<% d.name %>">
                <option ng-repeat="p in d.parts" value="<% p.id %>" ng-selected="arrayInclude({{ $form }}.parts, p.id)">
                    <% p.name %>
                </option>
            </optgroup>
        </select>
    </div>
</div>

<div class="col-md-3" ng-if="showSelection.employee">
    <div class="form-group custom-group">
        <label>Nhân viên</label>
        <select class="form-control select2" ng-model="{{ $form }}.employees" multiple ng-change="filter(1)">
            <option ng-repeat="c in availableEmployees" value="<% c.id %>" ng-selected="arrayInclude({{ $form }}.employees, c.id)">
                <% c.name %>
            </option>
        </select>
    </div>
</div>
