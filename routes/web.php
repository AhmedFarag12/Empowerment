<?php


use App\Models\Intro;
use App\Models\Client;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanel\AuthController;
use App\Http\Controllers\AdminPanel\PageController;
use App\Http\Controllers\AdminPanel\RoleController;
use App\Http\Controllers\AdminPanel\AdminController;
use App\Http\Controllers\AdminPanel\FactsController;
use App\Http\Controllers\AdminPanel\CitiesController;
use App\Http\Controllers\AdminPanel\IntrosController;
use App\Http\Controllers\AdminPanel\OffersController;
use App\Http\Controllers\AdminPanel\ClientsController;
use App\Http\Controllers\AdminPanel\CouponsController;
use App\Http\Controllers\AdminPanel\CoursesController;
use App\Http\Controllers\AdminPanel\LessonsController;
use App\Http\Controllers\AdminPanel\ReportsController;
use App\Http\Controllers\AdminPanel\SettingController;
use App\Http\Controllers\AdminPanel\ArticlesController;
use App\Http\Controllers\AdminPanel\ContactsController;
use App\Http\Controllers\AdminPanel\LecturesController;
use App\Http\Controllers\AdminPanel\PackagesController;
use App\Http\Controllers\AdminPanel\SectionsController;
use App\Http\Controllers\AdminPanel\ContactUsController;
use App\Http\Controllers\AdminPanel\CountriesController;
use App\Http\Controllers\AdminPanel\DashboardController;
use App\Http\Controllers\AdminPanel\QuestionsController;
use App\Http\Controllers\AdminPanel\CategoriesController;
use App\Http\Controllers\AdminPanel\ResearchesController;
use App\Http\Controllers\AdminPanel\NotificationController;
use App\Http\Controllers\AdminPanel\ConsultationsController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\AdminPanel\CategoryArticleController;
use App\Http\Controllers\AdminPanel\CategoryResearchController;
use App\Http\Controllers\AdminPanel\CategoryConsultationController;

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

Route::group(
    [
        'prefix'     => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::middleware(['guest'])->group(function () {
            Route::get('/', [AuthController::class, 'login'])->name('auth.login');
            Route::post('/login', [AuthController::class, 'postLogin'])->name('post.login');
        });

        Route::middleware('auth:web')->group(function () {
            // Route::get('/dashboard', function () {
            //     return view('welcome');
            // })->name('dashboard');


            Route::get('/dashboard', DashboardController::class)->name('dashboard');

            Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

            Route::middleware('isSuperAdmin')->group(function () {
                Route::get('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('admins.destroy');
                Route::resource('admins', AdminController::class)->except('destroy');
                Route::get('/role/delete/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
                Route::resource('role', RoleController::class)->except('destroy');
            });
            Route::resource('pages', PageController::class)->except(['destroy', 'show', 'create', 'store']);
            Route::get('/notification/delete/{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
            Route::resource('notification', NotificationController::class)->except(['show', 'edit', 'update', 'destroy']);

            // // settings
            // Route::get('/settings/edit', [SettingController::class, 'edit'])->name('settings.edit');
            // Route::put('/settings/update', [SettingController::class, 'update'])->name('settings.update');

            // settings
            Route::get('/settings/edit',   [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings/update', [SettingController::class, 'update'])->name('settings.update');

            // contacts
            Route::get('/contacts/edit', [ContactsController::class, 'edit'])->name('contacts.edit');
            Route::put('/contacts/update', [ContactsController::class, 'update'])->name('contacts.update');

            Route::get('/courses/delete/{course}', [CoursesController::class, 'destroy'])->name('courses.destroy');
            Route::resource('courses', CoursesController::class)->except(['destroy']);

            Route::get('/categories/delete/{category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');
            Route::resource('categories', CategoriesController::class)->except(['destroy']);

            Route::get('/lessons/delete/{lesson}', [LessonsController::class, 'destroy'])->name('lessons.destroy');
            Route::resource('lessons', LessonsController::class)->except(['destroy']);

            Route::get('/lectures/delete/{lecture}', [LecturesController::class, 'destroy'])->name('lectures.destroy');
            Route::resource('lectures', LecturesController::class)->except(['destroy']);

            Route::get('/countries/delete/{country}', [CountriesController::class, 'destroy'])->name('countries.destroy');
            Route::resource('countries', CountriesController::class)->except(['destroy']);

            Route::get('/cities/delete/{city}', [CitiesController::class, 'destroy'])->name('cities.destroy');
            Route::resource('cities', CitiesController::class)->except(['destroy']);


            // Route::get('/packages/delete/{package}', [PackagesController::class, 'destroy']);
            Route::resource('packages', PackagesController::class);

            Route::get('/articles/delete/{article}', [ArticlesController::class, 'destroy'])->name('articles.destroy');
            Route::resource('articles', ArticlesController::class);
            Route::resource('category-articles', CategoryArticleController::class);


            Route::get('/researches/delete/{research}', [ResearchesController::class, 'destroy'])->name('researches.destroy');
            Route::resource('researches', ResearchesController::class);
            Route::resource('category-researches', CategoryResearchController::class);


            Route::get('/consultations/delete/{research}', [ConsultationsController::class, 'destroy'])->name('consultations.destroy');
            Route::resource('consultations', ConsultationsController::class);
            Route::resource('category_consultations', CategoryConsultationController::class);

            Route::resource('clients', ClientsController::class);

            Route::get('/intros/delete/{intro}', [IntrosController::class, 'destroy'])->name('intros.destroy');
            Route::resource('intros', IntrosController::class)->except(['destroy']);

            Route::get('/facts/delete/{fact}', [FactsController::class, 'destroy'])->name('facts.destroy');
            Route::resource('facts', FactsController::class)->except(['destroy']);


            Route::get('/sections/delete/{section}', [SectionsController::class, 'destroy'])->name('sections.destroy');
            Route::resource('sections', SectionsController::class)->except(['destroy']);

            Route::get('/offers/delete/{offer}', [OffersController::class, 'destroy'])->name('offers.destroy');
            Route::resource('offers', OffersController::class);
            Route::get('/admin/offers/items/{type}', [OffersController::class, 'getItems'])->name('offers.items');

            Route::get('/questions/delete/{question}', [QuestionsController::class, 'destroy'])->name('questions.destroy');
            Route::resource('questions', QuestionsController::class);

            Route::get('/get-lessons/{course_id}', [LessonsController::class, 'getLessons']);
            Route::get('/get-lessons/{course_id}', [LecturesController::class, 'getLessons'])->name('get.lessons');

            Route::resource('contact-us', ContactUsController::class);
            Route::delete('/messages/{id}', [ContactUsController::class, 'destroy'])->name('contact-us.destroy');

            Route::get('/coupons/delete/{coupon}', [CouponsController::class, 'destroy'])->name('coupons.destroy');
            Route::resource('coupons', CouponsController::class);

            // Route::resource('reports', ReportsController::class);
            Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
            Route::get('reports/export', [ReportsController::class, 'export'])->name('reports.export');

            Route::get('/add/keyword/{counter}', function ($counter) {
                return view('AdminPanel.articles.keyword', ['counter' => $counter])->render();
            });

            Route::get('/add/keyword/{counter}', function ($counter) {
                return view('AdminPanel.courses.keyword', ['counter' => $counter])->render();
            });
        });
    }
);
