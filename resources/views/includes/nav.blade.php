@php
// $menu = intdiv($data['level'],10);
// $sub = $data['level'];
@endphp

<header class="main-nav">
    <div class="sidebar-user text-center">
        {{-- <img class="img-90 rounded-circle" src="{{ url('assets/images/dashboard/1.png') }}" alt=""> --}}
        <div class="badge-bottom">
        </div><a href="{{ url('/') }}">
            <h6 class="mt-3 f-14 f-w-600">{{ \Auth::user()->fullName }}</h6>
        </a>
        </td>
        <p class="mb-0 font-roboto">
            @foreach (Auth::user()->roles as $role)
            {{$role->description ?? ''}}
            @endforeach
        </p>
    </div>
    <nav>
        <div class="main-navbar">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
                    </li>
                    <li class="dropdown"><a class="nav-link menu-title link-nav" href="{{ url('/') }}"><i data-feather="monitor"></i><span>Dashboard</span></a></li>

                    @canany(['USER_CREATE', 'USER_EDIT', 'USER_DELETE', 'USER_APPROVE', 'USER_VERIFY',
                    'ROLE_CREATE', 'ROLE_EDIT', 'ROLE_DELETE', 'ROLE_APPROVE', 'ROLE_VERIFY',
                    'PERMISSION_CREATE', 'PERMISSION_EDIT', 'PERMISSION_DELETE', 'PERMISSION_APPROVE', 'PERMISSION_VERIFY',
                    'LANDLORD_ACCOUNT_CREATE', 'LANDLORD_ACCOUNT_EDIT', 'LANDLORD_ACCOUNT_DELETE',
                    'LANDLORD_CREATE', 'LANDLORD_EDIT', 'LANDLORD_DELETE'])
                    <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="users"></i><span>Users</span></a>
                        <ul class="nav-submenu menu-content">
                            @canany(['USER_CREATE', 'USER_EDIT', 'USER_DELETE', 'USER_APPROVE', 'USER_VERIFY'])
                            <li><a href="{{ route('user_list') }}">All Users</a></li>
                            @endcanany
                            @canany(['LANDLORD_CREATE', 'LANDLORD_EDIT', 'LANDLORD_DELETE'])
                            <li><a href="{{ route('landlord_list') }}">Landlord Lists</a></li>
                            @endcanany
                            @canany(['LANDLORD_ACCOUNT_CREATE', 'LANDLORD_ACCOUNT_EDIT', 'LANDLORD_ACCOUNT_DELETE'])
                            <li><a href="{{ route('account_list') }}">Landlord Accounts</a></li>
                            @endcanany
                            @canany(['ROLE_CREATE', 'ROLE_EDIT', 'ROLE_DELETE', 'ROLE_APPROVE', 'ROLE_VERIFY'])
                            <li><a href="{{ route('role_list') }}">User Roles</a></li>
                            @endcanany
                            @canany(['PERMISSION_CREATE', 'PERMISSION_EDIT', 'PERMISSION_DELETE', 'PERMISSION_APPROVE', 'PERMISSION_VERIFY'])
                            <li><a href="{{ route('permission_list') }}">Permissions</a></li>
                            @endcanany
                        </ul>
                    </li>
                    @endcanany
                    @canany(['TENANT_CREATE', 'TENANT_EDIT', 'TENANT_DELETE', 'TENANT_APPROVE', 'TENANT_VERIFY'])
                    <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="user-check"></i><span>Tenants</span></a>
                        <ul class="nav-submenu menu-content">
                            <li><a href="{{ route('tenant_list')}}">Tenants</a></li>
                        </ul>
                    </li>
                    @endcanany
                    @canany(['STRUCTURE_CREATE', 'STRUCTURE_EDIT', 'STRUCTURE_DELETE', 'STRUCTURE_APPROVE', 'STRUCTURE_VERIFY', 'FLOOR_CREATE', 'FLOOR_EDIT', 'FLOOR_DELETE', 'FLOOR_APPROVE', 'FLOOR_VERIFY', 'PROPERTY_CREATE', 'PROPERTY_EDIT', 'PROPERTY_DELETE', 'PROPERTY_APPROVE', 'PROPERTY_VERIFY', 'PROPERTY_CATEGORY_CREATE', 'PROPERTY_CATEGORY_EDIT', 'PROPERTY_CATEGORY_DELETE', 'PROPERTY_CATEGORY_APPROVE', 'PROPERTY_CATEGORY_VERIFY', 'PROPERTY_TYPE_CATEGORY_CREATE', 'PROPERTY_TYPE_CATEGORY_EDIT', 'PROPERTY_TYPE_CATEGORY_DELETE', 'PROPERTY_TYPE_CATEGORY_APPROVE', 'PROPERTY_TYPE_CATEGORY_VERIFY', 'PROPERTY_SERVICE_CREATE', 'PROPERTY_SERVICE_EDIT', 'PROPERTY_SERVICE_DELETE', 'PROPERTY_SERVICE_APPROVE', 'PROPERTY_SERVICE_VERIFY', 'PROPERTY_FEATURE_CREATE', 'PROPERTY_FEATURE_EDIT', 'PROPERTY_FEATURE_DELETE', 'PROPERTY_FEATURE_APPROVE', 'PROPERTY_FEATURE_VERIFY', 'PROPERTY_HANDLE_OVER_CREATE', 'PROPERTY_HANDLE_OVER_EDIT', 'PROPERTY_HANDLE_OVER_DELETE', 'PROPERTY_HANDLE_OVER_APPROVE', 'PROPERTY_HANDLE_OVER_VERIFY'])
                    <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="home"></i><span>Properties</span></a>
                        <ul class="nav-submenu menu-content"> @canany(['STRUCTURE_CREATE', 'STRUCTURE_EDIT', 'STRUCTURE_DELETE', 'STRUCTURE_APPROVE', 'STRUCTURE_VERIFY'])
                            <li><a href="{{ route('structure_list') }}">Structures</a></li>
                            @endcanany
                            @canany(['FLOOR_CREATE', 'FLOOR_EDIT', 'FLOOR_DELETE', 'FLOOR_APPROVE', 'FLOOR_VERIFY'])
                            <li><a href="{{ route('floor_list') }}">Floors</a></li>
                            @endcanany
                            @canany(['PROPERTY_CREATE', 'PROPERTY_EDIT', 'PROPERTY_DELETE', 'PROPERTY_APPROVE', 'PROPERTY_VERIFY'])
                            <li><a href="{{ route('property_list') }}">Properties</a></li>
                            @endcanany
                            
                            @canany(['PROPERTY_CATEGORY_CREATE', 'PROPERTY_CATEGORY_EDIT', 'PROPERTY_CATEGORY_DELETE', 'PROPERTY_CATEGORY_APPROVE', 'PROPERTY_CATEGORY_VERIFY'])
                            <li><a href="{{ route('property_category_list') }}">Property Categories</a></li>
                            @endcanany
                            @canany(['PROPERTY_TYPE_CATEGORY_CREATE', 'PROPERTY_TYPE_CATEGORY_EDIT', 'PROPERTY_TYPE_CATEGORY_DELETE', 'PROPERTY_TYPE_CATEGORY_APPROVE', 'PROPERTY_TYPE_CATEGORY_VERIFY'])
                            <li><a href="{{ route('property_category_type_list') }}">Property Type Categories</a></li>
                            @endcanany
                            @canany(['PROPERTY_SERVICE_CREATE', 'PROPERTY_SERVICE_EDIT', 'PROPERTY_SERVICE_DELETE', 'PROPERTY_SERVICE_APPROVE', 'PROPERTY_SERVICE_VERIFY'])
                            <li><a href="{{ route('property_service_list')}}">Property Services</a></li>
                            @endcanany
                            @canany(['PROPERTY_FEATURE_CREATE', 'PROPERTY_FEATURE_EDIT', 'PROPERTY_FEATURE_DELETE', 'PROPERTY_FEATURE_APPROVE', 'PROPERTY_FEATURE_VERIFY'])
                            <li><a href="{{ route('property_feature_list')}}">Property Features</a></li>
                            @endcanany
                            @canany(['PROPERTY_HANDLE_OVER_CREATE', 'PROPERTY_HANDLE_OVER_EDIT', 'PROPERTY_HANDLE_OVER_DELETE', 'PROPERTY_HANDLE_OVER_APPROVE', 'PROPERTY_HANDLE_OVER_VERIFY'])
                            <li><a href="{{ route('property_handle_over_list')}}">Property Handle Over</a></li>
                            <li><a href="{{ route('property_return_list')}}">Property Return</a></li>
                            @endcanany
                             @canany(['PROPERTY_CREATE', 'PROPERTY_EDIT', 'PROPERTY_DELETE', 'PROPERTY_APPROVE', 'PROPERTY_VERIFY'])
                            <li><a href="{{ route('property_electricity_token_list') }}">Electricity Tokens</a></li>
                            @endcanany
                        </ul>
                    </li>
                    @endcanany
                    @canany(['CONTRACT_CREATE', 'CONTRACT_EDIT', 'CONTRACT_DELETE', 'CONTRACT_APPROVE', 'CONTRACT_VERIFY', 'CONTRACT_TYPE_CREATE', 'CONTRACT_TYPE_EDIT', 'CONTRACT_TYPE_DELETE', 'CONTRACT_TYPE_APPROVE', 'CONTRACT_TYPE_VERIFY'])
                    <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="bookmark"></i><span>Contracts</span></a>
                        <ul class="nav-submenu menu-content">
                            @canany(['CONTRACT_CREATE', 'CONTRACT_EDIT', 'CONTRACT_DELETE', 'CONTRACT_APPROVE', 'CONTRACT_VERIFY'])
                            <li><a href="{{ route('contract_list') }}">Contracts</a></li>
                            @endcanany
                            @canany(['CONTRACT_TYPE_CREATE', 'CONTRACT_TYPE_EDIT', 'CONTRACT_TYPE_DELETE', 'CONTRACT_TYPE_APPROVE', 'CONTRACT_TYPE_VERIFY'])
                            <li><a href="{{ route('contract_type_list') }}">Contract Types</a></li>
                            @endcanany
                            {{-- @canany(['CONTRACT_CREATE', 'CONTRACT_EDIT', 'CONTRACT_DELETE', 'CONTRACT_APPROVE', 'CONTRACT_VERIFY', 'CONTRACT_TYPE_CREATE', 'CONTRACT_TYPE_EDIT', 'CONTRACT_TYPE_DELETE', 'CONTRACT_TYPE_APPROVE', 'CONTRACT_TYPE_VERIFY'])
                            <li><a href="{{ route('contract_template_list') }}">Contract Templates</a>
                    </li>
                    @endcanany --}}
                </ul>
                </li>
                @endcanany
                @canany(['DAY_RENTAL_CREATE', 'DAY_RENTAL_EDIT', 'DAY_RENTAL_DELETE', 'DAY_RENTAL_APPROVE', 'DAY_RENTAL_VERIFY'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="target"></i><span>Day Rental</span></a>
                    <ul class="nav-submenu menu-content">
                        <li><a href="{{ route('rental_list') }}">Day Rentals</a></li>
                    </ul>
                </li>
                @endcanany
                @canany(['RENT_INVOICE_CREATE',
                'RENT_INVOICE_EDIT','RENT_INVOICE_DELETE','RENT_INVOICE_APPROVE','RENT_INVOICE_VERIFY','SERVICE_CHARGES_INVOICE_CREATE','SERVICE_CHARGES_INVOICE_EDIT','SERVICE_CHARGES_INVOICE_DELETE','SERVICE_CHARGES_INVOICE_APPROVE','SERVICE_CHARGES_INVOICE_VERIFY','PAYMENT_CREATE','PAYMENT_EDIT','PAYMENT_DELETE','PAYMENT_APPROVE','PAYMENT_VERIFY','PAYMENT_CATEGORY_CREATE','PAYMENT_CATEGORY_EDIT','PAYMENT_CATEGORY_DELETE','PAYMENT_CATEGORY_APPROVE','PAYMENT_CATEGORY_VERIFY','SERVICE_BILL_CREATE','SERVICE_BILL_EDIT','SERVICE_BILL_DELETE','SERVICE_BILL_APPROVE','SERVICE_BILL_VERIFY','SERVICE_BILLS_CATEGORY_CREATE','SERVICE_BILLS_CATEGORY_EDIT','SERVICE_BILLS_CATEGORY_DELETE','SERVICE_BILLS_CATEGORY_APPROVE','SERVICE_BILLS_CATEGORY_VERIFY','EXPENSE_CREATE','EXPENSE_EDIT','EXPENSE_DELETE','EXPENSE_APPROVE','EXPENSE_VERIFY','EXPENSE_TYPE_CREATE','EXPENSE_TYPE_EDIT','EXPENSE_TYPE_DELETE','EXPENSE_TYPE_APPROVE','EXPENSE_TYPE_VERIFY','PAYMENT_REMINDER_CREATE','PAYMENT_REMINDER_EDIT','PAYMENT_REMINDER_DELETE','PAYMENT_REMINDER_APPROVE','PAYMENT_REMINDER_VERIFY','PAYMENT_REMINDER_TYPE_CREATE','PAYMENT_REMINDER_TYPE_EDIT','PAYMENT_REMINDER_TYPE_DELETE','PAYMENT_REMINDER_TYPE_APPROVE','PAYMENT_REMINDER_TYPE_VERIFY'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="trending-up"></i><span>Finances</span></a>
                    <ul class="nav-submenu menu-content">@canany(['RENT_INVOICE_CREATE',
                        'RENT_INVOICE_EDIT','RENT_INVOICE_DELETE','RENT_INVOICE_APPROVE','RENT_INVOICE_VERIFY'])
                        <li><a href="{{ route('invoice_list') }}">Invoices</a></li>
                        @endcanany
                        @canany(['SERVICE_CHARGES_INVOICE_CREATE', 'SERVICE_CHARGES_INVOICE_EDIT', 'SERVICE_CHARGES_INVOICE_DELETE', 'SERVICE_CHARGES_INVOICE_APPROVE', 'SERVICE_CHARGES_INVOICE_VERIFY'])
                        <li><a href="{{ route('invoice_service_charge_list') }}">Service Charges Invoices</a></li>
                        @endcanany
                        @canany(['SERVICE_CHARGES_INVOICE_CREATE', 'SERVICE_CHARGES_INVOICE_EDIT', 'SERVICE_CHARGES_INVOICE_DELETE', 'SERVICE_CHARGES_INVOICE_APPROVE', 'SERVICE_CHARGES_INVOICE_VERIFY'])
                        <li><a href="{{ route('invoice_day_rental_list') }}">Day Rental Invoices</a></li>
                        @endcanany
                        @canany(['SERVICE_CHARGES_INVOICE_CREATE', 'SERVICE_CHARGES_INVOICE_EDIT', 'SERVICE_CHARGES_INVOICE_DELETE', 'SERVICE_CHARGES_INVOICE_APPROVE', 'SERVICE_CHARGES_INVOICE_VERIFY'])
                        <li><a href="{{ route('security_deposit_list') }}">Security Deposit Invoices</a></li>
                        @endcanany
                        @canany(['PAYMENT_CREATE', 'PAYMENT_EDIT', 'PAYMENT_DELETE', 'PAYMENT_APPROVE', 'PAYMENT_VERIFY'])
                        <li><a href="{{ route('payment_list') }}">Payments</a></li>
                        @endcanany
                        @canany(['PAYMENT_CATEGORY_CREATE', 'PAYMENT_CATEGORY_EDIT', 'PAYMENT_CATEGORY_DELETE', 'PAYMENT_CATEGORY_APPROVE', 'PAYMENT_CATEGORY_VERIFY'])
                        <li><a href="{{ route('payment_category_list') }}">Payment Categories</a></li>
                        @endcanany
                        @canany(['SERVICE_BILL_CREATE', 'SERVICE_BILL_EDIT', 'SERVICE_BILL_DELETE', 'SERVICE_BILL_APPROVE', 'SERVICE_BILL_VERIFY'])
                        <li><a href="{{ route('service_bill_list') }}">Service Bills</a></li>
                        @endcanany
                        @canany(['SERVICE_BILL_CATEGORY_CREATE', 'SERVICE_BILL_CATEGORY_EDIT', 'SERVICE_BILL_CATEGORY_DELETE', 'SERVICE_BILL_CATEGORY_APPROVE', 'SERVICE_BILL_CATEGORY_VERIFY'])
                        <li><a href="{{ route('service_bill_category_list') }}">Service Bills Categories</a></li>
                        @endcanany
                        @canany(['EXPENSE_CREATE', 'EXPENSE_EDIT', 'EXPENSE_DELETE', 'EXPENSE_APPROVE', 'EXPENSE_VERIFY'])
                        <li><a href="{{ route('expense_list') }}">Expenses</a></li>
                        @endcanany
                        @canany(['EXPENSE_TYPE_CREATE', 'EXPENSE_TYPE_EDIT', 'EXPENSE_TYPE_DELETE', 'EXPENSE_TYPE_APPROVE', 'EXPENSE_TYPE_VERIFY'])
                        <li><a href="{{ route('expense_type_list') }}">Expense Types</a></li>
                        @endcanany
                        @canany(['PAYMENT_REMINDER_CREATE', 'PAYMENT_REMINDER_EDIT', 'PAYMENT_REMINDER_DELETE', 'PAYMENT_REMINDER_APPROVE', 'PAYMENT_REMINDER_VERIFY'])
                        <li><a href="{{ route('payment_reminder_list') }}">Payment Reminders</a></li>
                        @endcanany
                        @canany(['PAYMENT_REMINDER_TYPE_CREATE', 'PAYMENT_REMINDER_TYPE_EDIT', 'PAYMENT_REMINDER_TYPE_DELETE', 'PAYMENT_REMINDER_TYPE_APPROVE', 'PAYMENT_REMINDER_TYPE_VERIFY'])
                        <li><a href="{{ route('payment_reminder_type_list') }}">Payment Reminder Types</a></li>
                        @endcanany
                    </ul>
                </li>
                @endcanany
                @canany(['MAINTENACE_CREATE', 'MAINTENACE_EDIT', 'MAINTENACE_DELETE', 'MAINTENACE_APPROVE', 'MAINTENACE_VERIFY'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="activity"></i><span>Maintenace</span></a>
                    <ul class="nav-submenu menu-content">
                        <li><a href="{{ route('maintenance_list') }}">Maintenace Records</a></li>
                        <li><a href="{{ route('maintenance_request_list') }}">Maintenace Request</a></li>
                        <li><a href="{{ route('payment_statement_list') }}">Payment Statement</a></li>
                    </ul>
                </li>
                @endcanany
                @canany(['REPORT_TENANTS','REPORT_TENANT_PAYMENTS','REPORT_CONTRACTS','REPORT_PROPERTIES',
                'REPORT_OCCUPANCY','REPORT_MAINTENANCE','REPORT_GENERAL_COLLECTIONS','REPORT_GENERAL_EXECUTIVE','REPORT_SERVICE_CHARGE_COLLECTIONS','REPORT_RENT_COLLECTIONS','REPORT_SERVICE_BILLS_COLLECTIONS','REPORT_SERVICE_CHARGE_DUE','REPORT_RENT_DUE','REPORT_BILLS_DUE','REPORT_DAY_RENTAL_COLLECTIONS','REPORT_EXPENSES_REPORT','REPORT_INCOME_REPORT'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="clipboard"></i><span>Reports</span></a>
                    <ul class="nav-submenu menu-content">
                        @can('REPORT_TENANTS')
                        <li><a href="{{ route('tenants_report') }}">Tenants Report</a></li>
                        @endcan
                        @can('REPORT_TENANT_PAYMENTS')
                        <li><a href="{{ route('tenant_payments_report') }}">Tenant Payments</a></li>
                        @endcan
                         @can('REPORT_TENANT_PAYMENTS')
                        <li><a href="{{ route('payment_statement') }}">Payment Statement</a></li>
                        @endcan
                        @can('REPORT_CONTRACTS')
                        <li><a href="{{ route('contracts_report') }}">Contracts Report</a></li>
                        @endcan
                        @can('REPORT_PROPERTIES')
                        <li><a href="{{ route('properties_report') }}">Properties Report</a></li>
                        @endcan
                        @can('REPORT_OCCUPANCY')
                        <li><a href="{{ route('occupance_report') }}">Occupancy Report</a></li>
                        @endcan
                        @can('REPORT_MAINTENANCE')
                        <li><a href="{{ route('maintenance_report') }}">Maintenance Report</a></li>
                        @endcan
                        @canany(['REPORT_GENERAL_COLLECTIONS','REPORT_GENERAL_EXECUTIVE','REPORT_SERVICE_CHARGE_COLLECTIONS','REPORT_RENT_COLLECTIONS','REPORT_SERVICE_BILLS_COLLECTIONS','REPORT_SERVICE_CHARGE_DUE','REPORT_RENT_DUE','REPORT_BILLS_DUE','REPORT_DAY_RENTAL_COLLECTIONS','REPORT_EXPENSES_REPORT','REPORT_INCOME_REPORT'])
                        <li><a href="{{ route('finance_report') }}">Finance Report</a></li>
                        @endcanany
                    </ul>
                </li>
                @endcanany
                @canany(['SETTING_CREATE', 'SETTING_EDIT', 'SETTING_DELETE', 'SETTING_APPROVE', 'SETTING_VERIFY'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="settings"></i><span>Settings</span></a>
                    <ul class="nav-submenu menu-content">
                        <li><a href="{{ route('setting_list') }}">Settings</a></li>
                    </ul>
                </li> @endcanany
                @canany(['NOTIFICATION_MAINTENANCE_VERIFY', 'NOTIFICATION_MAINTENANCE_APPROVE', 'NOTIFICATION_INVOICE_CREATED', 'NOTIFICATION_INVOICE_DUE', 'NOTIFICATION_INVOICE_REMINDER_SENT', 'NOTIFICATION_CONTRACT_VERIFY', 'NOTIFICATION_CONTRACT_DUE', 'NOTIFICATION_CONTRACT_APPROVE'])
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="bell"></i><span>Notifications</span></a>
                    <ul class="nav-submenu menu-content">
                        <li><a href="{{ route('notification_list') }}">Notifications</a></li>
                    </ul>
                </li>
                @endcanany
                @can('TEST_PANE')
                <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i data-feather="zap"></i><span>Testing</span></a>
                    <ul class="nav-submenu menu-content">
                        <li><a href="{{ route('test') }}">Test Pane</a></li>
                    </ul>
                </li>
                @endcan
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </div>
    </nav>
</header>
