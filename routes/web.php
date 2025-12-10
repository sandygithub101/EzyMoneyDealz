<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SpExpertController;
use App\Http\Controllers\CustomAuthController; 
use App\Http\Controllers\UserController; 
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\ExpertController; 
use App\Http\Controllers\CategoryController;  
use App\Http\Controllers\ServiceDocumentsController; 
use App\Http\Controllers\UserSelectedServiceController;
use App\Http\Controllers\UserRequestedServiceController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\RazorpayPaymentController;
use App\Http\Controllers\ForgotPasswordController;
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




Route::get('/expert/add-referral', function () {
    return view('expert.add-referral');
});
Route::get('/expert/add-ref', function () {
    return view('expert.add-ref');
});

Route::get('/user-add-referral',[UserSelectedServiceController::class,'user_referral']);
Route::post('/user-insert-referral', [SpExpertController::class,'userinsertReferral']);
Route::post('/user-add-referral-service-select',[UserSelectedServiceController::class,'user_referral_service_select']);

Route::get('razorpay-payment', [RazorpayPaymentController::class, 'index']);
Route::post('razorpay-payment', [RazorpayPaymentController::class, 'store'])->name('razorpay.payment.store');


Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');

Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 

Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');

Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');



// Route::get('forget-password', [CustomAuthController::class, 'forgetPasswordIndex'])->name('forgetPasswordIndex');
// Route::post('forget-password-insert', [CustomAuthController::class, 'forgetPasswordInsert'])->name('forgetPasswordInsert');
// Route::get('reset-password/{token}', [CustomAuthController::class, 'resetPasswordIndex']);
// Route::post('reset-password-insert', [CustomAuthController::class, 'resetPasswordInsert']);


//  Route::get('razorpay-showview', [RazorpayPaymentController::class, 'paymentview'])->name('razorpay.payment.show');
//  Route::post('razorpay-showview', [RazorpayPaymentController::class, 'paymentview1'])->name('razorpay.payment.show');
 

// Route::get('razorpay-showview1', [RazorpayPaymentController::class, 'paymentshow']);

// Route::get('/user-refferal',[UserSelectedServiceController::class,'userrefferalManage']);
// Route::get('/user-referral-data',[UserSelectedServiceController::class,'user_refferal_get_data']);




////////service///////////////
// Route::get('/service', [ServiceController::class,'service'])->name('service');
// Route::post('/service-view', [ServiceController::class,'postService'])->name('service-insert');
// Route::get('/view', [ServiceController::class,'table'])->name('table');
// Route::get('/edit/{id?}',[ServiceController::class,'edit'])->name('edit');
// Route::get('/update/{id?}',[ServiceController::class, 'update'])->name('update');
// Route::post('/delete/{id?}',[ServiceController::class,'delete'])->name('delete');
/////////////spExpert//////////////////////////
// Route::get('/spExpert', [SpExpertController::class,'spExpert'])->name('spExpert');
// Route::post('/spExpert-view', [SpExpertController::class,'spExpertpost'])->name('spExpert-insert');
// Route::get('/view1', [SpExpertController::class,'tables'])->name('tables');
// Route::get('/edit1/{id?}',[SpExpertController::class,'edits'])->name('edit1');
// Route::get('/updates/{id?}',[SpExpertController::class, 'updates'])->name('update');
// Route::post('/delete/{id?}',[SpExpertController::class,'delete1'])->name('delete');


// Route::get('/',function(){
//     return view('index');
// });
Route::get('/user-assign',[CustomAuthController::class,'UserassignJob']);
Route::get('/user-assign-job',[CustomAuthController::class,'userShowAssignJob']);






Route::get('send-mail', [MailController::class, 'index']);

// Route::get('/', [CustomAuthController::class, 'index'])->name('login');
Route::get('/login', [CustomAuthController::class, 'index'])->name('login');
Route::post('/custom-login', [CustomAuthController::class, 'customLogin'])->name('user-login');

Route::get('/user-registration',[CustomAuthController::class,'user'])->name('user');
Route::get('/',[CustomAuthController::class,'userIndex']);
Route::post('/user-insert',[CustomAuthController::class,'userInsert'])->name('user-insert');

Route::get('/userSelectService/{id?}',[UserSelectedServiceController::class,'userSelectedService'])->name('userSelectedService');
Route::post('/specialType',[UserSelectedServiceController::class,'specialType'])->name('specialType');
Route::post('/razorpay-showview',[RazorpayPaymentController::class,'normalType'])->name('normalType');

Route::get('/paymentview',[RazorpayPaymentController::class,'normalType1'])->name('normalType1');

Route::get('/serviceDetails',[UserSelectedServiceController::class,'serviceDetaildata']);
route::get('/serviceDetails',function(){
return view('userServiceDetails');
});
Route::get('/serviceDetails-get-data',[UserSelectedServiceController::class,'get_data_service']);
Route::POST('/get-serviceType',[ServiceController::class,'getServiceType']);
// Route::get('/user-refferal',[UserSelectedServiceController::class,'userrefferalManage']);
// Route::get('/user-referral-data',[UserSelectedServiceController::class,'user_refferal_get_data']);



Route::post('/userSelectDocument',[UserSelectedServiceController::class,'userSelectedDocument']);

Route::middleware(['auth', 'user-access:user'])->group(function () {
    Route::get('/user-dashboard', [UserController::class, 'index'])->name('home');
    Route::get('signout', [CustomAuthController::class, 'signOut'])->name('signout');


    Route::POST('ajax-user-selected-service', [UserRequestedServiceController::class, 'user_requested_service']);
    Route::get('/user-refferal',[UserSelectedServiceController::class,'userrefferalManage'])->name('userrefferalManage');
    Route::post('/user-insert-referral',[UserSelectedServiceController::class,'userinsertReferral']); 
    Route::get('/user-referral-data',[UserSelectedServiceController::class,'user_refferal_get_data']);





   
});


/*------------------------------------------ 
-------------------------------------------- 
All Admin Routes List 
-------------------------------------------- 
--------------------------------------------*/
Route::get('services/{slug}',[ServiceController::class,'ServicesSlug']);
Route::get('category/{slug}',[CategoryController::class,'CategorySlug']);

Route::group(['prefix' => '/admin'], function()
{








    Route::get('/', [CustomAuthController::class, 'indexAdmin'])->name('admin.login');
    Route::get('/login', [CustomAuthController::class, 'indexAdmin'])->name('admin.login');
    Route::post('/custom-login', [CustomAuthController::class, 'customAdminLogin'])->name('login.custom');

    Route::get('/admin-refferal-manage',[CustomAuthController::class,'adminrefferalManage'])->name('adminrefferalManage');
    Route::get('/admin-referral-data',[CustomAuthController::class,'admin_refferal_get_data']);
    Route::get('/admin-refferal',[CustomAuthController::class,'adminrefferal'])->name('adminrefferal');
    Route::post('/admin-add-referal',[CustomAuthController::class,'admin_referral_service_select']);
    Route::post('/admin-insert',[CustomAuthController::class,'adminInsertReferral'])->name('adminInsertReferral');

    Route::get('/admin-user-registration-data',[CustomAuthController::class,'user_registration_get_data']);
    Route::get('/admin-user-registration',[CustomAuthController::class,'user_registration']);





    Route::middleware(['auth', 'user-access:admin'])->group(function () { 
        Route::get('/admin-dashboard', [AdminController::class, 'adminHome'])->name('admin.dashboard'); 
        Route::get('/admin-signout', [CustomAuthController::class, 'signOutAdmin'])->name('admin-signout');
        Route::get('/service', [ServiceController::class,'service'])->name('service');
        Route::post('/service-view', [ServiceController::class,'postService'])->name('service-insert');
        Route::get('/table', [ServiceController::class,'table'])->name('table');
        Route::get('/edit/{id?}',[ServiceController::class,'edit'])->name('edit');
        Route::post('/update/{id?}',[ServiceController::class, 'update'])->name('updateAdmin');
        Route::post('/delete/{id?}',[ServiceController::class,'delete'])->name('delete');
        Route::get('/add-category', [CategoryController::class,'addcategory'])->name('addcategory');
         Route::post('/add-category-view', [CategoryController::class,'postaddcategory'])->name('Category-insert');
         Route::get('/category-table', [CategoryController::class,'Categorytable'])->name('tableCategory');
         Route::get('/category-edit/{id?}',[CategoryController::class,'Categoryedit'])->name('editCategory');
         Route::post('/category-update/{id?}',[CategoryController::class, 'Categoryupdate'])->name('updateCategory');
         Route::post('/category-delete/{id?}',[CategoryController::class,'Categorydelete'])->name('delete');

         Route::get('/service-document',[ServiceDocumentsController::class,'serviceDocument'])->name('serviceDocument');
         Route::post('/service-document-view',[ServiceDocumentsController::class,'serviceDocumentInsert'])->name('serviceDocumentInsert');
         Route::get('/table-ServiceDocuments', [ServiceDocumentsController::class,'ServiceDocumentstable'])->name('ServiceDocumentstable');
         Route::get('/ServiceDocuments-edit/{id?}',[ServiceDocumentsController::class,'ServiceDocumentsedit'])->name('ServiceDocumentsedit');
         Route::post('/ServiceDocuments-update/{id?}',[ServiceDocumentsController::class, 'ServiceDocumentsupdate'])->name('ServiceDocumentsupdate');
         Route::post('/ServiceDocuments-delete/{id?}',[ServiceDocumentsController::class,'ServiceDocumentsdelete'])->name('ServiceDocumentsdelete');
            
         Route::get('/service-type',[ServiceTypeController::class,'serviceTypeMaster'])->name('serviceTypeMaster');
         Route::post('/service-type-insert',[ServiceTypeController::class,'serviceTypeMasterInsert'])->name('serviceTypeMasterInsert');
         Route::get('/service-type-table', [ServiceTypeController::class,'serviceTypeMasterTable'])->name('serviceTypeMasterTable');
         Route::get('/service-type-edit/{id?}',[ServiceTypeController::class,'serviceTypeEdit'])->name('serviceTypeEdit');
         Route::post('/service-type-update/{id?}',[ServiceTypeController::class,'serviceTypeUpdate'])->name('serviceTypeupdateAdmin');
         Route::post('/service-type-delete/{id?}',[ServiceTypeController::class,'serviceTypedelete'])->name('serviceTypedelete');


        Route::get('expert-list',function(){
            return view('admin.expert-list');
        });
        Route::get('add-expert',function(){
            return view('admin.add-expert');
        });
        Route::GET('/get-add-service',[SpExpertController::class,'addExpert']);

         Route::get('bid-request-list',function(){
            return view('admin.bid-request-list');
        });
        Route::get('job-assign',function(){
            return view('admin.job-assign');
        });



        Route::group(['prefix' => '/ajax'], function(){
            Route::GET('/get-expert-list',[SpExpertController::class,'get_expert_list']);
            Route::POST('/delete-expert',[SpExpertController::class,'delete_expert']);
            Route::post('/spExpert-insert', [SpExpertController::class,'spExpertpost']);
            Route::POST('/get-expert-for-update',[SpExpertController::class,'get_for_update']);
            Route::POST('/expert-update',[SpExpertController::class,'expert_update']);
           
           Route::GET('/get_request_service',[UserRequestedServiceController::class,'get_request_service']);
             Route::GET('/get_bit_request',[UserRequestedServiceController::class,'get_bit_request']);
             Route::POST('/bid-status-change',[UserRequestedServiceController::class,'bid_status_change']);
             Route::POST('/bid-allot',[UserRequestedServiceController::class,'bid_allot']);
             Route::POST('/assign_bit',[UserRequestedServiceController::class,'get_assign_bit']);
             Route::POST('/get_expt_name',[UserRequestedServiceController::class,'get_expert_name']);
             Route::POST('/get-add-service',[SpExpertController::class,'addExpert']);
              Route::POST('/special_service_allot',[UserRequestedServiceController::class,'allot_service']);
             Route::POST('/get-document',[ServiceController::class,'getdocument']);
             Route::POST('/get-serviceType',[ServiceController::class,'getServiceType']);

           

        });

    });
});


/*------------------------------------------ 
-------------------------------------------- 
All expert Routes List 
-------------------------------------------- 
--------------------------------------------*/
Route::group(['prefix' => '/expert'], function()
{
    Route::get('/', [CustomAuthController::class, 'indexExpert'])->name('expert.login');
    Route::get('/login', [CustomAuthController::class, 'indexExpert'])->name('expert.login');
    Route::post('/custom-login', [CustomAuthController::class, 'customExpertLogin'])->name('login.expert');
    Route::get('/spExpert', [SpExpertController::class,'spExpert'])->name('spExpert');
    Route::post('/insert-referral', [SpExpertController::class,'insertReferral']);
    Route::post('/ad-ref', [SpExpertController::class,'addRef']);
    Route::post('/spExpert-view', [SpExpertController::class,'spExpertpost'])->name('spExpert-insert');
    Route::get('/view1', [SpExpertController::class,'tables'])->name('tables');
    Route::get('/edit1/{id?}',[SpExpertController::class,'edits'])->name('edit1');
    Route::get('/updates/{id?}',[SpExpertController::class, 'updates'])->name('update');
    Route::post('/delete/{id?}',[SpExpertController::class,'delete1'])->name('delete');
    Route::post('/service-select',[SpExpertController::class,'service_select']);
    Route::POST('/listOfcountry',[SpExpertController::class,'country']);
    Route::POST('/listOfstate',[SpExpertController::class,'state']);
    Route::POST('/listOfcity',[SpExpertController::class,'city']);
    Route::get('/expert-refferal', [SpExpertController::class,'refferalManage']);
    Route::get('/expert-refferal-get-data',[SpExpertController::class,'refferal_get_data']);
    Route::get('/expert-assign',[SpExpertController::class,'ExpertassignJob']);
    Route::get('/expert-assign-job',[SpExpertController::class,'assignJob']);
    Route::GET('/select-change-status', [SpExpertController::class, 'selectchangeExpertStatus']);
    

    Route::get('expert-forget-password', [SpExpertController::class, 'expertforgetPasswordIndex'])->name('expertforgetPasswordIndex');
    Route::post('expert-forget-password-insert', [SpExpertController::class, 'expertforgetPasswordInsert'])->name('expertforgetPasswordInsert');
    Route::get('expert-reset-password/{token}', [SpExpertController::class, 'expertresetPasswordIndex']);
    Route::post('expert-reset-password-insert', [SpExpertController::class, 'expertresetPasswordInsert']);
    Route::POST('/get-serviceType',[ServiceController::class,'getServiceType']);






    Route::middleware(['auth', 'user-access:expert'])->group(function () {

        Route::get('/expert-dashboard', [ExpertController::class, 'expertHome'])->name('expert.dashboard');
        Route::get('/expert-signout', [CustomAuthController::class, 'signOutExpert'])->name('expert-signout');
        Route::get('/get-new-bid', [UserRequestedServiceController::class, 'get_bid']);
        Route::POST('/apply-bid', [UserRequestedServiceController::class, 'apply_bid']);
        Route::GET('/get-apply-bid', [UserRequestedServiceController::class, 'get_apply_bid']);
        Route::POST('/change-status', [SpExpertController::class, 'changeExpertStatus']);
       

    });
});