@php
    $support_accounting = $support ?? 'form.support_accounting';
    $settlement = $settlement ?? 'form.settlement_info';
    $export = $export ?? 'form.export_info';
    $annex = $annex ?? 'form.annex_info';
    $diff = $diff ?? 'form.diff_info';
    $index = $index ?? '';
@endphp

<div class="row">
    <div class="offset-1 col-md-10" ng-if="!form.isFirmContract">
        @include('sale.settlement_contract.partials.basic-info')
    </div>

    <div class="offset-1 col-md-10" ng-if="!form.isFirmContract">
        @include('sale.settlement_contract.partials.department-main')
        @if(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc'))
            @include('sale.settlement_contract.partials.business-result')
        @endif
    </div>

    <div class="offset-1 col-md-10" ng-if="form.isFirmContract">
        @include('sale.settlement_contract.firm-contract.basic-info')
    </div>

    <div class="offset-1 col-md-10" ng-if="form.isFirmContract">
        @include('sale.settlement_contract.firm-contract.department-main')
        {{-- @if (isset($data) && isset($data['support_accounting']['departments_support']) && count($data['support_accounting']['departments_support']) > 0) --}}
        @include('sale.settlement_contract.firm-contract.departments-support')
        {{-- @endif --}}
        @if(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc'))
            @include('sale.settlement_contract.firm-contract.business-result')
        @endif
    </div>
</div>
