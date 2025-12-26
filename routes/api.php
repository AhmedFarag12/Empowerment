<?php

use App\Models\Contact;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CityController;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\PageController;
use App\Http\Controllers\API\FactsController;
use App\Http\Controllers\API\IntrosController;
use App\Http\Controllers\API\OffersController;
use App\Http\Controllers\API\WishesController;
use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\CountryController;
use App\Http\Controllers\API\CouponsController;
use App\Http\Controllers\API\CoursesController;
use App\Http\Controllers\API\LectureController;
use App\Http\Controllers\API\SettingController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\ContactsController;
use App\Http\Controllers\API\PasswordController;
use App\Http\Controllers\API\ResearchController;
use App\Http\Controllers\API\ContatcUsController;
use App\Http\Controllers\API\QuestionsController;
use App\Http\Controllers\API\HomeSearchController;
use App\Http\Controllers\API\MyLearningController;
use App\Http\Controllers\API\SubsrcibesController;
use App\Http\Controllers\API\ConsultationController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\SectionsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [AuthController::class, 'login'])->middleware('CheckEmailVerified');
Route::post('register', [AuthController::class, 'register']);
Route::post('confirmSignupCode', [AuthController::class, 'confirmSignupCode']);
Route::Post('confrimCode', [AuthController::class, 'ConfrimCode']);
// Route::post('forget/password', [PasswordController::class, 'forgetPassword']);
Route::Post('forgetPassword',  [AuthController::class, 'forgotPassword']);
// Route::post('confirm/otp', [PasswordController::class, 'confirmOTP']);
Route::Post('confrimPassword', [AuthController::class, 'confirmPassword']);
Route::post('social/login', [AuthController::class, 'socialLogin']);


Route::get('page/{page}', PageController::class);
Route::get('pages', [PageController::class, 'index']);

Route::group(['middleware' => ['auth:client', 'isActive:client',]], function () {

    Route::get('profile', [AuthController::class, 'profile']);
    Route::get('logout', [AuthController::class, 'logout']);
    Route::post('fcm-token', [AuthController::class, 'updateFCMToken']);
    Route::post('update/profile', [AuthController::class, 'updateProfile']);
    // Route::post('reset/password', [PasswordController::class, 'resetPassword']);
    // Route::post('change/password', [PasswordController::class, 'changePassword']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::get('notification/', [NotificationController::class, 'showAll']);
    Route::get('notification/{id}', [NotificationController::class, 'showNotification']);
    Route::get('notification/mark/read', [NotificationController::class, 'markAllRead']);
    Route::get('notification/delete/{id}', [NotificationController::class, 'deleteNotification']);

    //subscribes
    Route::post('subscribe', [SubsrcibesController::class, 'subscribe']);

    // Courses
    Route::post('create-revirew-course', [CoursesController::class, 'createReview']);
    Route::post('/courseById-subscribe', [CoursesController::class, 'courseByIdSubscribe']);

    // Researches
    Route::post('create-revirew-research', [ResearchController::class, 'createReview']);
    Route::post('/researchById-subscribe', [ResearchController::class, 'researchByIdSubscribe']);

    // Consultations
    Route::post('create-revirew-consultation', [ConsultationController::class, 'createReview']);
    Route::post('/consultationById-subscribe', [ConsultationController::class, 'consultationByIdSubscribe']);

    // My Learning
    Route::get('my-learnings', [MyLearningController::class, 'myLearning']);
    Route::get('my-learnings/{id}', [MyLearningController::class, 'myLearningDetails']);
    Route::get('start-lecture/{lecture_id}', [MyLearningController::class, 'startLecture']);

    // Lectures
    Route::get('courses/{courseId}/lectures', [LectureController::class, 'getLecturesByCourseId']);


    // Wishes
    Route::post('wishlist', [WishesController::class, 'wishe']);
    Route::get('wishlist', [WishesController::class, 'getWishes']);
});

// Home
Route::get('/home', [HomeController::class, 'homePage']);

// Questions
Route::get('questions', [QuestionsController::class, 'index']);
Route::get('questions/{id}', [QuestionsController::class, 'show']);


// Courses
Route::get('courses', [CoursesController::class, 'index']);
Route::post('courseById', [CoursesController::class, 'show']);
Route::post('courses/filter/bycaregory', [CoursesController::class, 'coursesByCategory']);
Route::post('/courses/filter', [CoursesController::class, 'filterByRating']);

// facts
Route::get('facts', [FactsController::class, 'index']);
Route::get('facts/{id}', [FactsController::class, 'show']);


// Categories
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{id}', [CategoryController::class, 'show']);

// Articles
Route::get('articles', [ArticleController::class, 'index']);
Route::get('articles/{id}', [ArticleController::class, 'show']);
Route::get('category-articles', [ArticleController::class, 'categoryArticles']);
Route::post('articleById', [ArticleController::class, 'articleByCategoryId']);
// Route::post('articleDetailById', [ArticleController::class, 'articleById']);



// Researches
Route::get('researches', [ResearchController::class, 'index']);
Route::get('researches/{id}', [ResearchController::class, 'show']);
Route::get('categories-researches', [ResearchController::class, 'categoriesResearches']);
Route::post('researchById', [ResearchController::class, 'researchByCategoryId']);
Route::post('/researches/filter', [ResearchController::class, 'filterByRating']);

// Route::post('researchDetailById', [ResearchController::class, 'researchById']);
// Route::get('/filter/researches', [ResearchController::class, 'researchByCategory']);


// Consultations
Route::get('consultations', [ConsultationController::class, 'index']);
Route::get('consultations/{id}', [ConsultationController::class, 'show']);
Route::get('categories-consultations', [ConsultationController::class, 'categoriesConsultations']);
Route::post('/consultations/filter', [ConsultationController::class, 'filterByRating']);

// Route::get('/filter/consultations', [ConsultationController::class, 'consultationsByCategory']);


// Offers
Route::get('offers', [OffersController::class, 'index']);
Route::get('offers/{id}', [OffersController::class, 'show']);


// coupons

// countries
Route::get('countries', [CountryController::class, 'index']);
Route::get('countries/{id}', [CountryController::class, 'show']);


// cities
Route::get('cities', [CityController::class, 'index']);
Route::get('cities/{id}', [CityController::class, 'show']);

// Intros
Route::get('intros', [IntrosController::class, 'index']);
Route::get('intros/{id}', [IntrosController::class, 'show']);



// Home Search
Route::post('search', [HomeSearchController::class, 'search']);

// settings
Route::get('settings', [SettingController::class, 'index']);

// contact
Route::get('contacts', [ContactsController::class, 'index']);

// Sections
 Route::get('sections', [SectionsController::class, 'index']);
 Route::get('sections/{id}', [SectionsController::class, 'show']);


// contact us
Route::post('contact-us', [ContatcUsController::class, 'contactUs']);
