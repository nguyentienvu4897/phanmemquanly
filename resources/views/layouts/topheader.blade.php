<nav class="navbar header-navbar pcoded-header top-header" ng-controller="Notification">
    <div class="navbar-wrapper">

        <div class="navbar-container container-fluid">
            <div>
                <ul class="nav-right">
                    <li class="header-notification">
                        <a href="javascript:void(0)" ng-mouseover="readAll()">
                            <i class="fa fa-bell-o"></i>
                            <span class="badge" ng-if="notifications && unread"><% unread %></span>
                            <span class="badge" ng-if="!notifications"><i class="fa fa-spin fa-spinner"></i></span>
                        </a>
                        <ul class="show-notification">
                            <li class="border-bottom">
                                <h6>Thông báo</h6>
                            </li>
                            <li class="p-0 notification-list" id="notification-list">
                                <ul>
                                    <li ng-if="notifications && !notifications.length && !loading">
                                        Bạn chưa có thông báo nào.
                                    </li>
                                    <li ng-repeat="notification in notifications track by $index" class="notification-item border-bottom" ng-class="{'unread': notification.status == 0}">
                                        <div class="media" ng-click="showNotification(notification)">
                                            <img class="d-flex align-self-center" ng-src="<% notification.sender_avatar || '/images/default-avatar.png' %>" alt="<% notification.sender_name %>">
                                            <div class="media-body">
                                                <p class="notification-msg" ng-bind-html="trustAsHtml(notification.content)"></p>
                                                <span class="notification-time"><% calculateTime(notification.created_at) %></span>
                                            </div>
                                        </div>
                                    </li>
                                    <li ng-if="!notifications || loading" class="text-center p-2">
                                        <i class="fa fa-spin fa-spinner"></i>
                                    </li>
                                </ul>
                            </li>
                            <li class="text-center border-top">
                                <a href="{{ route('notificationList') }}">Xem tất cả</a>
                            </li>
                        </ul>
                    </li>
                    @php($companies = Auth::user()->companies)
                    @if(count($companies) > 1)
                    @php($current_company = session('current_company'))
                    <li class="user-profile header-notification">
                        <a href="#!">
                            <i class="fa fa-refresh"></i>
                        </a>
                        <ul class="show-notification profile-notification">
                            <li class="border-bottom">
                                <h6>Công ty</h6>
                            </li>
                            @foreach($companies as $company)
                            <li class="{{ $current_company && $company->id === $current_company->id ? 'selected-company' : ''}}">
                                <a href="{{ route('selectCompany', ['id' => $company->id]) }}">
                                    {{ $company->name }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    @endif
                    <li class="user-profile header-notification">
                        <a href="#!">
                            <img src="{{ Auth::user()->avatar }}" onerror="this.onerror=null;this.src='/images/default-avatar.png';" alt="Ảnh đại diện">
                            <span>{{ Auth::user()->fullname  }}</span>
                            <i class="fa fa-angle-down"></i>
                        </a>
                        <ul class="show-notification profile-notification" id="user-menu">
                            <li>
                                <a href="{{ route('changeProfileInfo') }}">
                                    <i class="fa fa-cog"></i> Cập nhật tài khoản
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('myTmpProductIndex') }}">
                                    <i class="fa fa-tags"></i> Hàng tạm của tôi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('warehouseInfo.expiringBorrow') }}">
                                    <i class="fa fa-clock-o"></i> Hàng sắp hết hạn mượn</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('borrowExtendRequest.index') }}">
                                    <i class="fa fa-clock-o"></i> Gia hạn hàng mượn</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('warehouseInfo.expiringPrepick') }}">
                                    <i class="fa fa-clock-o"></i> Hàng sắp hết hạn giữ</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('prepickExtendRequest.index') }}">
                                    <i class="fa fa-clock-o"></i> Gia hạn hàng giữ</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('warehouseInfo.prepickEmployee') }}">
                                    <i class="fa fa-clock-o"></i> Hàng giữ của tôi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('customerRegister.forEmployee') }}">
                                    <i class="fa fa-user"></i> Khách hàng của tôi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}">
                                    <i class="fa fa-sign-out"></i> Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<audio class="d-none" src="{{ asset('audio/notification.mp3') }}" id="notification-audio"></audio>
@include('layouts.js.notificationJs')
