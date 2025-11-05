@php
    $form = $object_name ?? 'form';
    $disable_label = $label ?? 'show';
    $permissions = $permissions ?? [];
    $disable_part = $disable_part ?? false;
    $disable_employee = $disable_employee ?? false;
    $manager_department_ids = array_unique(auth()->user()->manage_departments);
@endphp

@if (@$permissions['is_all_company'])
    <div class="col-md-3">
        <div class="form-group custom-group">
            @if ($disable_label == 'show') <label class="{{ (isset($isRequire)) ? 'required-label' : '' }}">Công ty</label> @endif
            <select class="form-control select2"  id="select-company" ng-model="{{ $form }}.company_id" ng-change="onChangeCompany()">
                <option value="">Chọn công ty</option>
                <option ng-repeat="c in companies track by $index" value="<% c.id %>" ng-selected="c.id == {{ $form }}.company_id">
                    <% c.name %>
                </option>
            </select>
            <span class="text-danger">
                <% errors.company_id %>
            </span>
        </div>
    </div>
@endif
@if (@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department'] && count($manager_department_ids) > 1)
    <div class="col-md-3">
        <div class="form-group custom-group">
            @if ($disable_label == 'show') <label class="{{ (isset($isRequire)) ? 'required-label' : '' }}">Phòng ban</label> @endif
            <select class="form-control select2"  id="select-department" ng-model="{{ $form }}.department_id" ng-change="onChangeDepartment()">
                <option value="">Chọn phòng ban</option>
                <option ng-repeat="d in departments track by $index" value="<% d.id %>" ng-selected="d.id == {{ $form }}.department_id">
                    <% d.name %>
                </option>
            </select>
            <span class="text-danger">
                <% errors.department_id %>
            </span>
        </div>
    </div>
@endif
@if ((@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department']) && !$disable_part)
    <div class="col-md-3">
        <div class="form-group custom-group">
            @if ($disable_label == 'show') <label>Bộ phận</label> @endif
            <select class="form-control select2"  id="select-part" ng-model="{{ $form }}.part_id" ng-change="onChangePart()">
                <option value="">Chọn bộ phận</option>
                <option ng-repeat="b in parts track by $index" value="<% b.id %>" ng-selected="b.id == {{ $form }}.part_id">
                    <% b.name %>
                </option>
            </select>
        </div>
    </div>
@endif
@if ((@$permissions['is_all_company'] || @$permissions['is_company'] || @$permissions['is_department'] || @$permissions['is_part']) && !$disable_employee)
    <div class="col-md-3">
        <div class="form-group custom-group">
            @if ($disable_label == 'show') <label>Nhân viên</label> @endif
            <select class="form-control select2" id="select-employee" ng-model="{{ $form }}.employee_id" ng-change="changeEmployee()">
                <option value="">Chọn nhân viên</option>
                <option ng-repeat="e in employees track by $index" value="<% e.id %>" ng-selected="e.id == {{ $form }}.employee_id">
                    <% e.name %>
                </option>
            </select>
            <span class="text-danger">
                <% errors.employee_id %>
            </span>
        </div>
    </div>
@endif

