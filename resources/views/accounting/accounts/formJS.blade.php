{{--   <script>--}}
    $scope.getFileName = getFileName
    {{-- $scope.types = @json(\App\Model\Accounting\Account::getTypeForSelect()); --}}
    $scope.accounts = @json(\App\Model\Accounting\Account::getForSelect());
    $scope.type_accounts = @json(\App\Model\Accounting\TypeAccount::getForSelect());




