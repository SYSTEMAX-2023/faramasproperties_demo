<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyCategoryController;
use App\Http\Controllers\PropertyFeatureController;
use App\Http\Controllers\PropertyServiceController;
use App\Http\Controllers\PropertyCategoryTypeController;
use App\Http\Controllers\PaymentReminderTypeController;
use App\Http\Controllers\PaymentReminderController;


use App\Http\Controllers\UserController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserGroupController;

use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\ContractTemplateController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;

use App\Http\Controllers\StructureController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ServiceBillController;
use App\Http\Controllers\ServiceBillCategoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentCategoryController;
use App\Http\Controllers\PaymentStatementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ElectricityTokenController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


///////Clear Cache
Route::get('/cleareverything', function () {
    
    $clearconfig = Artisan::call('config:clear');
    echo "Config cleared<br>";

    $clearcache = Artisan::call('cache:clear');
    echo "Cache cleared<br>";

    $clearview = Artisan::call('view:clear');
    echo "View cleared<br>";
    
    $clearroute = Artisan::call('route:clear');
    echo "Route cleared<br>";

    // $clearconfig = Artisan::call('config:cache');
    // echo "Config cached<br>";

});

Route::get('/test-ip', function () {
    $ip = request()->server('SERVER_ADDR');
    return "Server IP: " . $ip;
});

Route::get('reminder',[HomeController::class, 'reminder'])->name('reminder');


Route::get('sales_chart',[ChartController::class, 'sales_chart'])->name('sales_chart');
Route::get('sample_print',[HomeController::class, 'sample_print'])->name('sample_print');
Route::get('json',[HomeController::class, 'json'])->name('json_get');
Route::get('sms',[HomeController::class, 'send'])->name('sms');
Route::get('/',[HomeController::class, 'home'])->name('home')->middleware('auth');
Route::get('home',[HomeController::class, 'home'])->name('home')->middleware('auth');
Route::get('test',[HomeController::class, 'test'])->name('test')->middleware('auth');
Route::post('job/reminder',[HomeController::class, 'reminder'])->name('reminder_job')->middleware('auth');
Route::post('job/penalties',[HomeController::class, 'penalties'])->name('penalties_job')->middleware('auth');
Route::get('login',[HomeController::class, 'login'])->name('login');
Route::post('json',[HomeController::class, 'json'])->name('json');


Route::post('update_password',[LoginController::class, 'update_password'])->name('update_password')->middleware('auth');
Route::get('change_password',[LoginController::class, 'change_password'])->name('change_password')->middleware('auth');
Route::post('login',[LoginController::class, 'authenticate'])->name('authenticate');
Route::get('logout',[LoginController::class, 'logout'])->name('logout');

// Payment Properties
// ----------------------------------
Route::get('property/custom/{slug}',[PropertyController::class, 'custom'])->name('property_custom')->middleware('auth');
Route::get('property/list',[PropertyController::class, 'list'])->name('property_list')->middleware('auth');
Route::get('property/handle_over/list',[PropertyController::class, 'handle_over_list'])->name('property_handle_over_list')->middleware('auth');
Route::get('property/return/list',[PropertyController::class, 'return_list'])->name('property_return_list')->middleware('auth');
Route::get('property/create', [PropertyController::class, 'create'])->name('property_create')->middleware('auth');
Route::get('property/edit/{slug}',[PropertyController::class, 'edit'])->name('property_edit')->middleware('auth');
Route::get('property/handle_over/{slug}',[PropertyController::class, 'handle_over'])->name('property_handle_over')->middleware('auth');
Route::get('property/return/{slug}',[PropertyController::class, 'return'])->name('property_return')->middleware('auth');

Route::post('property/update',[PropertyController::class, 'update'])->name('property_update')->middleware('auth');
Route::post('property/store',[PropertyController::class, 'store'])->name('property_store')->middleware('auth');
Route::post('property/handle_over_store',[PropertyController::class, 'handle_over_store'])->name('property_handle_over_store')->middleware('auth');
Route::post('property/return_store',[PropertyController::class, 'return_store'])->name('property_return_store')->middleware('auth');
Route::post('property/delete',[PropertyController::class, 'delete'])->name('property_delete')->middleware('auth');
Route::post('property/search',[PropertyController::class, 'search_by_floor'])->name('property_search_by_floor')->middleware('auth');

// Payment Properties
// ----------------------------------
Route::get('notification/list',[NotificationController::class, 'list'])->name('notification_list')->middleware('auth');
Route::get('notification/create', [NotificationController::class, 'create'])->name('notification_create')->middleware('auth');
Route::get('notification/edit/{slug}',[NotificationController::class, 'edit'])->name('notification_edit')->middleware('auth');
Route::get('notification/view/{slug}',[NotificationController::class, 'view'])->name('notification_view')->middleware('auth');

Route::post('notification/update',[NotificationController::class, 'update'])->name('notification_update')->middleware('auth');
Route::post('notification/store',[NotificationController::class, 'store'])->name('notification_store')->middleware('auth');
Route::post('notification/delete',[NotificationController::class, 'delete'])->name('notification_delete')->middleware('auth');

// Payment Payments
// ----------------------------------
Route::get('payment/list',[PaymentController::class, 'list'])->name('payment_list')->middleware('auth');
Route::get('payment/create/{slug}', [PaymentController::class, 'create'])->name('payment_create')->middleware('auth');
Route::get('payment/edit/{slug}',[PaymentController::class, 'edit'])->name('payment_edit')->middleware('auth');
Route::get('payment/view/{slug}',[PaymentController::class, 'view'])->name('payment_view')->middleware('auth');
Route::post('payment/pdf',[PaymentController::class, 'payment_pdf'])->name('payment_pdf')->middleware('auth');
Route::post('payment/receive',[PaymentController::class, 'recieve'])->name('payment_recieve')->middleware('auth');
Route::post('payment/update',[PaymentController::class, 'update'])->name('payment_update')->middleware('auth');
Route::post('payment/store',[PaymentController::class, 'store'])->name('payment_store')->middleware('auth');
Route::post('payment/delete',[PaymentController::class, 'delete'])->name('payment_delete')->middleware('auth');
Route::post('payment/email',[PaymentController::class, 'email'])->name('payment_email')->middleware('auth');


// Account
// ----------------------------------
Route::get('landlord/list',[LandlordController::class, 'list'])->name('landlord_list')->middleware('auth');
Route::get('landlord/create', [LandlordController::class, 'create'])->name('landlord_create')->middleware('auth');
Route::get('landlord/edit/{slug}',[LandlordController::class, 'edit'])->name('landlord_edit')->middleware('auth');
Route::get('landlord/view/{slug}',[LandlordController::class, 'view'])->name('landlord_view')->middleware('auth');

Route::post('landlord/update',[LandlordController::class, 'update'])->name('landlord_update')->middleware('auth');
Route::post('landlord/store',[LandlordController::class, 'store'])->name('landlord_store')->middleware('auth');
Route::post('landlord/delete',[LandlordController::class, 'delete'])->name('landlord_delete')->middleware('auth');


// Account
// ----------------------------------
Route::get('account/list',[AccountController::class, 'list'])->name('account_list')->middleware('auth');
Route::get('account/create', [AccountController::class, 'create'])->name('account_create')->middleware('auth');
Route::get('account/edit/{slug}',[AccountController::class, 'edit'])->name('account_edit')->middleware('auth');
Route::get('account/view/{slug}',[AccountController::class, 'view'])->name('account_view')->middleware('auth');

Route::post('account/update',[AccountController::class, 'update'])->name('account_update')->middleware('auth');
Route::post('account/store',[AccountController::class, 'store'])->name('account_store')->middleware('auth');
Route::post('account/delete',[AccountController::class, 'delete'])->name('account_delete')->middleware('auth');


// Discount Discounts
// ----------------------------------
Route::get('discount/list',[DiscountController::class, 'list'])->name('discount_list')->middleware('auth');
Route::get('discount/create/{slug}', [DiscountController::class, 'create'])->name('discount_create')->middleware('auth');
Route::get('discount/edit/{slug}',[DiscountController::class, 'edit'])->name('discount_edit')->middleware('auth');

Route::post('discount/receive',[DiscountController::class, 'recieve'])->name('discount_recieve')->middleware('auth');
Route::post('discount/update',[DiscountController::class, 'update'])->name('discount_update')->middleware('auth');
Route::post('discount/store',[DiscountController::class, 'store'])->name('discount_store')->middleware('auth');
Route::post('discount/delete',[DiscountController::class, 'delete'])->name('discount_delete')->middleware('auth');

// Payment Categories
// ----------------------------------
Route::get('payment/reminder/list',[PaymentReminderController::class, 'list'])->name('payment_reminder_list')->middleware('auth');
Route::get('payment/reminder/create', [PaymentReminderController::class, 'create'])->name('payment_reminder_create')->middleware('auth');
Route::get('payment/reminder/edit/{slug}',[PaymentReminderController::class, 'edit'])->name('payment_reminder_edit')->middleware('auth');

Route::post('payment/reminder/update',[PaymentReminderController::class, 'update'])->name('payment_reminder_update')->middleware('auth');
Route::post('payment/reminder/store',[PaymentReminderController::class, 'store'])->name('payment_reminder_store')->middleware('auth');
Route::post('payment/reminder/delete',[PaymentReminderController::class, 'delete'])->name('payment_reminder_delete')->middleware('auth');


// Payment Categories
// ----------------------------------
Route::get('payment/category/list',[PaymentCategoryController::class, 'list'])->name('payment_category_list')->middleware('auth');
Route::get('payment/category/create', [PaymentCategoryController::class, 'create'])->name('payment_category_create')->middleware('auth');
Route::get('payment/category/edit/{slug}',[PaymentCategoryController::class, 'edit'])->name('payment_category_edit')->middleware('auth');

Route::post('payment/category/update',[PaymentCategoryController::class, 'update'])->name('payment_category_update')->middleware('auth');
Route::post('payment/category/store',[PaymentCategoryController::class, 'store'])->name('payment_category_store')->middleware('auth');
Route::post('payment/category/delete',[PaymentCategoryController::class, 'delete'])->name('payment_category_delete')->middleware('auth');


// Property Categories
// ----------------------------------
Route::get('property/category/list',[PropertyCategoryController::class, 'list'])->name('property_category_list')->middleware('auth');
Route::get('property/category/create', [PropertyCategoryController::class, 'create'])->name('property_category_create')->middleware('auth');
Route::get('property/category/edit/{slug}',[PropertyCategoryController::class, 'edit'])->name('property_category_edit')->middleware('auth');

Route::post('property/category/update',[PropertyCategoryController::class, 'update'])->name('property_category_update')->middleware('auth');
Route::post('property/category/store',[PropertyCategoryController::class, 'store'])->name('property_category_store')->middleware('auth');
Route::post('property/category/delete',[PropertyCategoryController::class, 'delete'])->name('property_category_delete')->middleware('auth');


// Property Electricity Token
// ----------------------------------
Route::get('property/electricity/token/list',[ElectricityTokenController::class, 'list'])->name('property_electricity_token_list')->middleware('auth');
Route::get('property/electricity/token/create',[ElectricityTokenController::class, 'create'])->name('property_electricity_token_create')->middleware('auth');
Route::post('property/electricity/token/store',[ElectricityTokenController::class, 'store'])->name('property_electricity_token_store')->middleware('auth');
Route::post('property/electricity/token/search',[ElectricityTokenController::class, 'search_by_property'])->name('token_search_by_property')->middleware('auth');
Route::get('property/electricity/token/edit/{slug}',[ElectricityTokenController::class, 'edit'])->name('property_electricity_token_edit')->middleware('auth');
Route::post('property/electricity/token/update',[ElectricityTokenController::class, 'update'])->name('property_electricity_token_update')->middleware('auth');
Route::post('property/electricity/token/delete',[ElectricityTokenController::class, 'delete'])->name('property_electricity_token_delete')->middleware('auth');

 



// Property Type Categories
// ----------------------------------
Route::get('property/type/category/list',[PropertyCategoryTypeController::class, 'list'])->name('property_category_type_list')->middleware('auth');
Route::get('property/type/category/create', [PropertyCategoryTypeController::class, 'create'])->name('property_category_type_create')->middleware('auth');
Route::get('property/type/category/edit/{slug}',[PropertyCategoryTypeController::class, 'edit'])->name('property_category_type_edit')->middleware('auth');

Route::post('property/type/category/update',[PropertyCategoryTypeController::class, 'update'])->name('property_category_type_update')->middleware('auth');
Route::post('property/type/category/store',[PropertyCategoryTypeController::class, 'store'])->name('property_category_type_store')->middleware('auth');
Route::post('property/type/category/delete',[PropertyCategoryTypeController::class, 'delete'])->name('property_category_type_delete')->middleware('auth');


// Payment Type Categories
// ----------------------------------
Route::get('payment/reminder/type/list',[PaymentReminderTypeController::class, 'list'])->name('payment_reminder_type_list')->middleware('auth');
Route::get('payment/reminder/type/create', [PaymentReminderTypeController::class, 'create'])->name('payment_reminder_type_create')->middleware('auth');
Route::get('payment/reminder/type/edit/{slug}',[PaymentReminderTypeController::class, 'edit'])->name('payment_reminder_type_edit')->middleware('auth');

Route::post('payment/reminder/type/update',[PaymentReminderTypeController::class, 'update'])->name('payment_reminder_type_update')->middleware('auth');
Route::post('payment/reminder/type/store',[PaymentReminderTypeController::class, 'store'])->name('payment_reminder_type_store')->middleware('auth');
Route::post('payment/reminder/type/delete',[PaymentReminderTypeController::class, 'delete'])->name('payment_reminder_type_delete')->middleware('auth');


// Property Services
// ----------------------------------
Route::get('property/service/list',[PropertyServiceController::class, 'list'])->name('property_service_list')->middleware('auth');
Route::get('property/service/create', [PropertyServiceController::class, 'create'])->name('property_service_create')->middleware('auth');
Route::get('property/service/edit/{slug}',[PropertyServiceController::class, 'edit'])->name('property_service_edit')->middleware('auth');

Route::post('property/service/update',[PropertyServiceController::class, 'update'])->name('property_service_update')->middleware('auth');
Route::post('property/service/store',[PropertyServiceController::class, 'store'])->name('property_service_store')->middleware('auth');
Route::post('property/service/delete',[PropertyServiceController::class, 'delete'])->name('property_service_delete')->middleware('auth');


// Property Features
// ----------------------------------
Route::get('property/feature/list',[PropertyFeatureController::class, 'list'])->name('property_feature_list')->middleware('auth');
Route::get('property/feature/create', [PropertyFeatureController::class, 'create'])->name('property_feature_create')->middleware('auth');
Route::get('property/feature/edit/{slug}',[PropertyFeatureController::class, 'edit'])->name('property_feature_edit')->middleware('auth');

Route::post('property/feature/update',[PropertyFeatureController::class, 'update'])->name('property_feature_update')->middleware('auth');
Route::post('property/feature/store',[PropertyFeatureController::class, 'store'])->name('property_feature_store')->middleware('auth');
Route::post('property/feature/delete',[PropertyFeatureController::class, 'delete'])->name('property_feature_delete')->middleware('auth');


// Contracts
// ----------------------------------
Route::post('contract/pdf',[ContractController::class, 'pdf'])->name('contract_pdf')->middleware('auth');
Route::post('contract/print',[ContractController::class, 'print'])->name('contract_print')->middleware('auth');
Route::post('contract/summary',[ContractController::class, 'summary'])->name('contract_summary')->middleware('auth');
Route::get('contract/list',[ContractController::class, 'list'])->name('contract_list')->middleware('auth');
Route::get('contract/create', [ContractController::class, 'create'])->name('contract_create')->middleware('auth');
Route::get('contract/edit/{slug}',[ContractController::class, 'edit'])->name('contract_edit')->middleware('auth');
Route::get('contract/renew/{slug}',[ContractController::class, 'renew'])->name('contract_renew')->middleware('auth');
Route::get('contract/view/{slug}',[ContractController::class, 'view'])->name('contract_view')->middleware('auth');
Route::get('contract/payments/{slug}',[ContractController::class, 'payments'])->name('contract_payments')->middleware('auth');


Route::post('contract/upload_agreement',[ContractController::class, 'upload_agreement'])->name('contract_upload_agreement')->middleware('auth');
Route::post('contract/approve',[ContractController::class, 'approve'])->name('contract_approve')->middleware('auth');
Route::post('contract/verify',[ContractController::class, 'verify'])->name('contract_verify')->middleware('auth');
Route::post('contract/unverify',[ContractController::class, 'unverify'])->name('contract_unverify')->middleware('auth');
Route::post('contract/update',[ContractController::class, 'update'])->name('contract_update')->middleware('auth');
Route::post('contract/clone',[ContractController::class, 'clone'])->name('contract_clone')->middleware('auth');
Route::post('contract/store',[ContractController::class, 'store'])->name('contract_store')->middleware('auth');
Route::post('contract/delete',[ContractController::class, 'delete'])->name('contract_delete')->middleware('auth');
Route::post('contract/search',[ContractController::class, 'search'])->name('contract_search')->middleware('auth');
Route::post('contract/email',[ContractController::class, 'email'])->name('contract_email')->middleware('auth');


// Rentals
// ----------------------------------
Route::post('rental/pdf',[RentalController::class, 'pdf'])->name('rental_pdf')->middleware('auth');
Route::get('rental/list',[RentalController::class, 'list'])->name('rental_list')->middleware('auth');
Route::get('rental/create', [RentalController::class, 'create'])->name('rental_create')->middleware('auth');
Route::get('rental/edit/{slug}',[RentalController::class, 'edit'])->name('rental_edit')->middleware('auth');
Route::get('rental/view/{slug}',[RentalController::class, 'view'])->name('rental_view')->middleware('auth');

Route::post('rental/approve',[RentalController::class, 'approve'])->name('rental_approve')->middleware('auth');
Route::post('rental/verify',[RentalController::class, 'verify'])->name('rental_verify')->middleware('auth');
Route::post('rental/update',[RentalController::class, 'update'])->name('rental_update')->middleware('auth');
Route::post('rental/store',[RentalController::class, 'store'])->name('rental_store')->middleware('auth');
Route::post('rental/delete',[RentalController::class, 'delete'])->name('rental_delete')->middleware('auth');

// Expenses
// ----------------------------------
Route::post('expense/pdf',[ExpenseController::class, 'pdf'])->name('expense_pdf')->middleware('auth');
Route::get('expense/list',[ExpenseController::class, 'list'])->name('expense_list')->middleware('auth');
Route::get('expense/create', [ExpenseController::class, 'create'])->name('expense_create')->middleware('auth');
Route::get('expense/edit/{slug}',[ExpenseController::class, 'edit'])->name('expense_edit')->middleware('auth');
Route::get('expense/view/{slug}',[ExpenseController::class, 'view'])->name('expense_view')->middleware('auth');
Route::post('expense/attachment',[ExpenseController::class, 'expense_pdf'])->name('expense_attachment')->middleware('auth');
Route::post('expense/approve',[ExpenseController::class, 'approve'])->name('expense_approve')->middleware('auth');
Route::post('expense/verify',[ExpenseController::class, 'verify'])->name('expense_verify')->middleware('auth');
Route::post('expense/update',[ExpenseController::class, 'update'])->name('expense_update')->middleware('auth');
Route::post('expense/store',[ExpenseController::class, 'store'])->name('expense_store')->middleware('auth');
Route::post('expense/delete',[ExpenseController::class, 'delete'])->name('expense_delete')->middleware('auth');


// Maintenances
// ----------------------------------
Route::post('maintenance/pdf',[MaintenanceController::class, 'pdf'])->name('maintenance_pdf')->middleware('auth');
Route::get('maintenance/list',[MaintenanceController::class, 'list'])->name('maintenance_list')->middleware('auth');
Route::get('maintenance/create', [MaintenanceController::class, 'create'])->name('maintenance_create')->middleware('auth');
Route::get('maintenance/feedback/{slug}',[MaintenanceController::class, 'feedback'])->name('maintenance_feedback')->middleware('auth');
Route::get('maintenance/edit/{slug}',[MaintenanceController::class, 'edit'])->name('maintenance_edit')->middleware('auth');
Route::get('maintenance/view/{slug}',[MaintenanceController::class, 'view'])->name('maintenance_view')->middleware('auth');

Route::post('maintenance/feedback',[MaintenanceController::class, 'feedback_store'])->name('maintenance_feedback_store')->middleware('auth');
Route::post('maintenance/approve',[MaintenanceController::class, 'approve'])->name('maintenance_approve')->middleware('auth');
Route::post('maintenance/verify',[MaintenanceController::class, 'verify'])->name('maintenance_verify')->middleware('auth');
Route::post('maintenance/update',[MaintenanceController::class, 'update'])->name('maintenance_update')->middleware('auth');
Route::post('maintenance/store',[MaintenanceController::class, 'store'])->name('maintenance_store')->middleware('auth');
Route::post('maintenance/delete',[MaintenanceController::class, 'delete'])->name('maintenance_delete')->middleware('auth');



// Tenant Maintenances Request
// ----------------------------------
Route::get('maintenance/request/list',[MaintenanceRequestController::class, 'list'])->name('maintenance_request_list')->middleware('auth');
Route::get('maintenance/request/edit/{slug}',[MaintenanceRequestController::class, 'edit'])->name('maintenance_request_edit')->middleware('auth');
Route::get('maintenance/request/create', [MaintenanceRequestController::class, 'create'])->name('maintenance_request_create')->middleware('auth');
Route::get('/maintenance/request/get_tenant_structure', [MaintenanceRequestController::class, 'get_tenant_structure'])->middleware('auth');
Route::post('maintenance/request/store',[MaintenanceRequestController::class, 'store'])->name('maintenance_new_request')->middleware('auth');
Route::get('maintenance/request/view/{slug}',[MaintenanceRequestController::class, 'view'])->name('maintenance_request_view')->middleware('auth');
Route::get('/maintenance/request/get_tenant_structure', [MaintenanceRequestController::class, 'get_tenant_structure'])->middleware('auth');
Route::post('maintenance/request/update',[MaintenanceRequestController::class, 'update'])->name('maintenance_request_update')->middleware('auth');
Route::post('maintenance/request/delete',[MaintenanceRequestController::class, 'delete'])->name('maintenance_request_delete')->middleware('auth');


// Tenant Payment Statement
// ----------------------------------
Route::get('payment/statement/list',[PaymentStatementController::class, 'list'])->name('payment_statement_list')->middleware('auth');
Route::get('payment/statement/edit/{slug}',[PaymentStatementController::class, 'edit'])->name('payment_statement_edit')->middleware('auth');
Route::get('payment/statement/create', [PaymentStatementController::class, 'create'])->name('payment_statement_create')->middleware('auth');
Route::get('payment/statement/get_tenant_structure', [PaymentStatementController::class, 'get_tenant_structure'])->middleware('auth');
Route::post('payment/statement/store',[PaymentStatementController::class, 'store'])->name('payment_statement_new_request')->middleware('auth');
Route::get('payment/statement/view/{slug}',[PaymentStatementController::class, 'view'])->name('payment_statement_view')->middleware('auth');
Route::get('payment/statement/get_tenant_structure', [PaymentStatementController::class, 'get_tenant_structure'])->middleware('auth');
Route::post('payment/statement/update',[PaymentStatementController::class, 'update'])->name('payment_statement_update')->middleware('auth');
Route::post('payment/statement/delete',[PaymentStatementController::class, 'delete'])->name('payment_statement_delete')->middleware('auth');



// Contract Types
// ----------------------------------
Route::get('contract/type/list',[ContractTypeController::class, 'list'])->name('contract_type_list')->middleware('auth');
Route::get('contract/type/create', [ContractTypeController::class, 'create'])->name('contract_type_create')->middleware('auth');
Route::get('contract/type/edit/{slug}',[ContractTypeController::class, 'edit'])->name('contract_type_edit')->middleware('auth');

Route::post('contract/type/update',[ContractTypeController::class, 'update'])->name('contract_type_update')->middleware('auth');
Route::post('contract/type/store',[ContractTypeController::class, 'store'])->name('contract_type_store')->middleware('auth');
Route::post('contract/type/delete',[ContractTypeController::class, 'delete'])->name('contract_type_delete')->middleware('auth');


// Expense Types
// ----------------------------------
Route::get('expense/type/list',[ExpenseTypeController::class, 'list'])->name('expense_type_list')->middleware('auth');
Route::get('expense/type/create', [ExpenseTypeController::class, 'create'])->name('expense_type_create')->middleware('auth');
Route::get('expense/type/edit/{slug}',[ExpenseTypeController::class, 'edit'])->name('expense_type_edit')->middleware('auth');

Route::post('expense/type/update',[ExpenseTypeController::class, 'update'])->name('expense_type_update')->middleware('auth');
Route::post('expense/type/store',[ExpenseTypeController::class, 'store'])->name('expense_type_store')->middleware('auth');
Route::post('expense/type/delete',[ExpenseTypeController::class, 'delete'])->name('expense_type_delete')->middleware('auth');

// Invoice Types
// ----------------------------------

Route::get('discount/create/{slug}', [DiscountController::class, 'create'])->name('discount_create')->middleware('auth');
Route::post('discount/receive',[DiscountController::class, 'recieve'])->name('discount_recieve')->middleware('auth');


Route::get('invoice/service_charge_list',[InvoiceController::class, 'service_charge_list'])->name('invoice_service_charge_list')->middleware('auth');
Route::get('invoice/day_rental_list',[InvoiceController::class, 'day_rental_list'])->name('invoice_day_rental_list')->middleware('auth');
Route::get('invoice/security_deposit',[InvoiceController::class, 'security_deposit_list'])->name('security_deposit_list')->middleware('auth');
Route::get('invoice/list',[InvoiceController::class, 'list'])->name('invoice_list')->middleware('auth');
Route::get('invoice/create', [InvoiceController::class, 'create'])->name('invoice_create')->middleware('auth');
Route::get('invoice/discount/{slug}',[InvoiceController::class, 'discount'])->name('invoice_discount')->middleware('auth');
Route::get('invoice/edit/{slug}',[InvoiceController::class, 'edit'])->name('invoice_edit')->middleware('auth');
Route::get('invoice/contract/view/{slug}',[InvoiceController::class, 'contract_invoice_view'])->name('contract_invoice_view')->middleware('auth');
Route::get('invoice/view/{slug}',[InvoiceController::class, 'view'])->name('invoice_view')->middleware('auth');
Route::get('invoice/service_bill/view/{slug}',[InvoiceController::class, 'service_bill_invoice_view'])->name('service_bill_invoice_view')->middleware('auth');
Route::get('invoice/payments/{slug}',[InvoiceController::class, 'payments'])->name('invoice_payments')->middleware('auth');
Route::get('invoice/payment_statement/{slug}',[InvoiceController::class, 'payment_statement'])->name('invoice_payment_statement')->middleware('auth');


Route::post('invoice/create/service-bill',[InvoiceController::class, 'invoice_create_service_bill'])->name('service_bill_invoice_create')->middleware('auth');
Route::post('invoice/create/payment-schedule',[InvoiceController::class, 'invoice_create_payment_schedule'])->name('payment_schedule_invoice_create')->middleware('auth');

Route::post('invoice/email',[InvoiceController::class, 'email'])->name('invoice_email')->middleware('auth');
Route::post('invoice/pdf',[InvoiceController::class, 'pdf'])->name('invoice_pdf')->middleware('auth');
Route::post('invoice/discount',[InvoiceController::class, 'discount_store'])->name('discount_store')->middleware('auth');
Route::post('invoice/approve',[InvoiceController::class, 'approve'])->name('invoice_approve')->middleware('auth');
Route::post('invoice/void',[InvoiceController::class, 'void'])->name('invoice_void')->middleware('auth');
Route::post('invoice/verify',[InvoiceController::class, 'verify'])->name('invoice_verify')->middleware('auth');

Route::post('invoice/search',[InvoiceController::class, 'search'])->name('invoice_search')->middleware('auth');
Route::post('invoice/update',[InvoiceController::class, 'update'])->name('invoice_update')->middleware('auth');
Route::post('invoice/store',[InvoiceController::class, 'store'])->name('invoice_store')->middleware('auth');
Route::post('invoice/delete',[InvoiceController::class, 'delete'])->name('invoice_delete')->middleware('auth');


// Contract Templates
// ----------------------------------
Route::get('contract/template/list',[ContractTemplateController::class, 'list'])->name('contract_template_list')->middleware('auth');
Route::get('contract/template/create', [ContractTemplateController::class, 'create'])->name('contract_template_create')->middleware('auth');
Route::get('contract/template/edit/{slug}',[ContractTemplateController::class, 'edit'])->name('contract_template_edit')->middleware('auth');

Route::post('contract/template/update',[ContractTemplateController::class, 'update'])->name('contract_template_update')->middleware('auth');
Route::post('contract/template/store',[ContractTemplateController::class, 'store'])->name('contract_template_store')->middleware('auth');
Route::post('contract/template/delete',[ContractTemplateController::class, 'delete'])->name('contract_template_delete')->middleware('auth');


// UserGroups
// ----------------------------------
Route::get('usergroup/list',[UserGroupController::class, 'list'])->name('user_group_list')->middleware('auth');
Route::get('usergroup/create', [UserGroupController::class, 'create'])->name('user_group_create')->middleware('auth');
Route::get('usergroup/edit/{slug}',[UserGroupController::class, 'edit'])->name('user_group_edit')->middleware('auth');

Route::post('usergroup/update',[UserGroupController::class, 'update'])->name('user_group_update')->middleware('auth');
Route::post('usergroup/store',[UserGroupController::class, 'store'])->name('user_group_store')->middleware('auth');
Route::post('usergroup/delete',[UserGroupController::class, 'delete'])->name('user_group_delete')->middleware('auth');


// Permissions
// ----------------------------------
Route::get('permission/list',[PermissionController::class, 'list'])->name('permission_list')->middleware('auth');
Route::get('permission/create', [PermissionController::class, 'create'])->name('permission_create')->middleware('auth');
Route::get('permission/edit/{slug}',[PermissionController::class, 'edit'])->name('permission_edit')->middleware('auth');

Route::post('permission/update',[PermissionController::class, 'update'])->name('permission_update')->middleware('auth');
Route::post('permission/store',[PermissionController::class, 'store'])->name('permission_store')->middleware('auth');
Route::post('permission/delete',[PermissionController::class, 'delete'])->name('permission_delete')->middleware('auth');


// Roles
// ----------------------------------
Route::get('role/list',[RoleController::class, 'list'])->name('role_list')->middleware('auth');
Route::get('role/create', [RoleController::class, 'create'])->name('role_create')->middleware('auth');
Route::get('role/edit/{slug}',[RoleController::class, 'edit'])->name('role_edit')->middleware('auth');
Route::get('role/assign/{slug}',[RoleController::class, 'assign'])->name('role_assign')->middleware('auth');

Route::post('role/update',[RoleController::class, 'update'])->name('role_update')->middleware('auth');
Route::post('role/store',[RoleController::class, 'store'])->name('role_store')->middleware('auth');
Route::post('role/delete',[RoleController::class, 'delete'])->name('role_delete')->middleware('auth');
Route::post('role/assign',[RoleController::class, 'assign_sync'])->name('assign_sync')->middleware('auth');


// Users
// ----------------------------------
Route::get('user/list',[UserController::class, 'list'])->name('user_list')->middleware('auth');
Route::get('user/staff',[UserController::class, 'staff'])->name('staff_list')->middleware('auth');
Route::get('user/prospects',[UserController::class, 'prospect'])->name('prospect_list')->middleware('auth');
Route::get('user/create', [UserController::class, 'create'])->name('user_create')->middleware('auth');
Route::get('user/edit/{slug}',[UserController::class, 'edit'])->name('user_edit')->middleware('auth');
Route::get('user/structure/assign/{slug}',[UserController::class, 'structure_assign'])->name('structure_assign')->middleware('auth');

Route::post('user/update',[UserController::class, 'update'])->name('user_update')->middleware('auth');
Route::post('user/store',[UserController::class, 'store'])->name('user_store')->middleware('auth');
Route::post('user/delete',[UserController::class, 'delete'])->name('user_delete')->middleware('auth');
Route::post('user/structure/assign',[UserController::class, 'structure_assign_sync'])->name('structure_assign_sync')->middleware('auth');


// Tenants
// ----------------------------------
Route::get('tenant/view/{slug}',[TenantController::class, 'view'])->name('tenant_view')->middleware('auth');
Route::get('tenant/list',[TenantController::class, 'list'])->name('tenant_list')->middleware('auth');
Route::get('tenant/create', [TenantController::class, 'create'])->name('tenant_create')->middleware('auth');
Route::get('tenant/edit/{slug}',[TenantController::class, 'edit'])->name('tenant_edit')->middleware('auth');
Route::get('tenant/statement/{slug}',[TenantController::class, 'statement'])->name('tenant_statement')->middleware('auth');

Route::post('tenant/update',[TenantController::class, 'update'])->name('tenant_update')->middleware('auth');
Route::post('tenant/store',[TenantController::class, 'store'])->name('tenant_store')->middleware('auth');
Route::post('tenant/delete',[TenantController::class, 'delete'])->name('tenant_delete')->middleware('auth');

// Structures
// ----------------------------------
Route::get('structure/list',[StructureController::class, 'list'])->name('structure_list')->middleware('auth');
Route::get('structure/create', [StructureController::class, 'create'])->name('structure_create')->middleware('auth');
Route::get('structure/edit/{slug}',[StructureController::class, 'edit'])->name('structure_edit')->middleware('auth');

Route::post('structure/update',[StructureController::class, 'update'])->name('structure_update')->middleware('auth');
Route::post('structure/store',[StructureController::class, 'store'])->name('structure_store')->middleware('auth');
Route::post('structure/delete',[StructureController::class, 'delete'])->name('structure_delete')->middleware('auth');

// Floors
// ----------------------------------
Route::get('floor/list',[FloorController::class, 'list'])->name('floor_list')->middleware('auth');
Route::get('floor/create', [FloorController::class, 'create'])->name('floor_create')->middleware('auth');
Route::get('floor/edit/{slug}',[FloorController::class, 'edit'])->name('floor_edit')->middleware('auth');

Route::post('floor/update',[FloorController::class, 'update'])->name('floor_update')->middleware('auth');
Route::post('floor/store',[FloorController::class, 'store'])->name('floor_store')->middleware('auth');
Route::post('floor/delete',[FloorController::class, 'delete'])->name('floor_delete')->middleware('auth');


// Settings
// ----------------------------------
Route::get('setting/list',[SettingController::class, 'list'])->name('setting_list')->middleware('auth');
Route::get('setting/create', [SettingController::class, 'create'])->name('setting_create')->middleware('auth');
Route::get('setting/edit/{slug}',[SettingController::class, 'edit'])->name('setting_edit')->middleware('auth');

Route::post('setting/update',[SettingController::class, 'update'])->name('setting_update')->middleware('auth');
Route::post('setting/store',[SettingController::class, 'store'])->name('setting_store')->middleware('auth');
Route::post('setting/delete',[SettingController::class, 'delete'])->name('setting_delete')->middleware('auth');


// Service Bill
// ----------------------------------
Route::get('service_bill/list',[ServiceBillController::class, 'list'])->name('service_bill_list')->middleware('auth');
Route::get('service_bill/create', [ServiceBillController::class, 'create'])->name('service_bill_create')->middleware('auth');
Route::get('service_bill/edit/{slug}',[ServiceBillController::class, 'edit'])->name('service_bill_edit')->middleware('auth');
Route::get('service_bill/view/{slug}',[ServiceBillController::class, 'view'])->name('service_bill_view')->middleware('auth');


Route::post('service_bill/verify',[ServiceBillController::class, 'verify'])->name('service_bill_verify')->middleware('auth');
Route::post('service_bill/pdf',[ServiceBillController::class, 'pdf'])->name('service_bill_pdf')->middleware('auth');
// Route::post('service_bill/invoice_create',[ServiceBillController::class, 'invoice_create'])->name('service_bill_invoice_create')->middleware('auth');
Route::post('service_bill/update',[ServiceBillController::class, 'update'])->name('service_bill_update')->middleware('auth');
Route::post('service_bill/store',[ServiceBillController::class, 'store'])->name('service_bill_store')->middleware('auth');
Route::post('service_bill/delete',[ServiceBillController::class, 'delete'])->name('service_bill_delete')->middleware('auth');

// Service Bill Category
// ----------------------------------
Route::get('service_bill/category/list',[ServiceBillCategoryController::class, 'list'])->name('service_bill_category_list')->middleware('auth');
Route::get('service_bill/category/create', [ServiceBillCategoryController::class, 'create'])->name('service_bill_category_create')->middleware('auth');
Route::get('service_bill/category/edit/{slug}',[ServiceBillCategoryController::class, 'edit'])->name('service_bill_category_edit')->middleware('auth');

Route::post('service_bill/category/update',[ServiceBillCategoryController::class, 'update'])->name('service_bill_category_update')->middleware('auth');
Route::post('service_bill/category/store',[ServiceBillCategoryController::class, 'store'])->name('service_bill_category_store')->middleware('auth');
Route::post('service_bill/category/delete',[ServiceBillCategoryController::class, 'delete'])->name('service_bill_category_delete')->middleware('auth');


// Reports
// ----------------------------------
Route::get('reports/invoice_payments/all/{slug}',[ReportController::class, 'invoice_payments_all'])->name('invoice_payments_all_report')->middleware('auth');
Route::get('reports/tenant_payments/all/{slug}',[ReportController::class, 'tenant_payments_all'])->name('tenant_payments_all_report')->middleware('auth');
Route::get('reports/tenant_payments/bills/{slug}',[ReportController::class, 'tenant_payments_bills'])->name('tenant_payments_bills_report')->middleware('auth');
Route::get('reports/tenant_payments',[ReportController::class, 'tenant_payments'])->name('tenant_payments_report')->middleware('auth');
Route::get('reports/occupance',[ReportController::class, 'occupance'])->name('occupance_report')->middleware('auth');
Route::get('reports/maintenance',[ReportController::class, 'maintenance'])->name('maintenance_report')->middleware('auth');
Route::get('reports/tenants',[ReportController::class, 'tenants'])->name('tenants_report')->middleware('auth');
Route::get('reports/contracts',[ReportController::class, 'contracts'])->name('contracts_report')->middleware('auth');
Route::get('reports/properties',[ReportController::class, 'properties'])->name('properties_report')->middleware('auth');
Route::get('reports/finance',[ReportController::class, 'finance'])->name('finance_report')->middleware('auth');
Route::get('reports/payment_statement',[ReportController::class, 'payment_statement'])->name('payment_statement')->middleware('auth');


Route::post('reports/tenant_payments',[ReportController::class, 'tenant_payments_query'])->name('tenant_payments_query')->middleware('auth');
Route::post('reports/occupance',[ReportController::class, 'occupance_query'])->name('occupance_query')->middleware('auth');
Route::post('reports/maintenance',[ReportController::class, 'maintenance_query'])->name('maintenance_query')->middleware('auth');
Route::post('reports/contracts',[ReportController::class, 'contracts_query'])->name('contracts_query')->middleware('auth');
Route::post('reports/finance',[ReportController::class, 'finance_query'])->name('finance_query')->middleware('auth');
Route::post('reports/properties',[ReportController::class, 'properties_query'])->name('properties_query')->middleware('auth');
Route::post('reports/tenants_query',[ReportController::class, 'tenants_query'])->name('tenants_query')->middleware('auth');
Route::get('/fallback', static function (){ return view('fallback'); })->name('fallback');
Route::post('reports/payment_statement',[ReportController::class, 'payment_statement_query'])->name('payment_statement_query')->middleware('auth');

//expoert contract excell

Route::get('/contracts/export', [ReportController::class, 'exportContracts'])
    ->name('contracts.export');
