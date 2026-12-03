<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CatalogImportController;
use App\Http\Controllers\Admin\CatalogPreviewController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\LaunchReadinessController;
use App\Http\Controllers\Admin\SeoRedirectController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\QuoteController as AdminQuoteController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\SearchSuggestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/a-propos', [SiteController::class, 'about'])->name('about');
Route::view('/contact', 'store.contact')->name('contact');
Route::get('/secteurs', [SectorController::class, 'index'])->name('sectors.index');
Route::get('/secteurs/{sector}', [SectorController::class, 'show'])->name('sectors.show');
Route::get('/formations', [\App\Http\Controllers\TrainingController::class, 'index'])->name('training.index');
Route::post('/formations/demande', [\App\Http\Controllers\TrainingController::class, 'store'])->middleware('throttle:5,1')->name('training.store');
Route::get('/produits', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/recherche/suggestions', SearchSuggestionController::class)
    ->middleware('throttle:40,1')->name('search.suggestions');
Route::get('/categories/{category:slug}', [StorefrontController::class, 'catalog'])->name('category.show');
Route::get('/produits/{slug}', [StorefrontController::class, 'product'])->name('product.show');
Route::permanentRedirect('/installation-videosurveillance-conakry', '/equipements-videosurveillance-conakry');
Route::get('/equipements-videosurveillance-conakry', [BlogController::class, 'index'])->name('solution.videosurveillance');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::view('/mentions-legales', 'store.legal.mentions')->name('legal.mentions');
Route::view('/politique-de-confidentialite', 'store.legal.privacy')->name('legal.privacy');
Route::view('/conditions-de-vente', 'store.legal.sales')->name('legal.sales');
Route::get('/demande-de-devis', [QuoteController::class, 'create'])->name('quote.create');
Route::post('/demande-de-devis', [QuoteController::class, 'store'])
    ->middleware('throttle:8,1')->name('quote.store');

Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter', [CartController::class, 'add'])->middleware('throttle:30,1')->name('cart.add');
Route::post('/panier/mettre-a-jour', [CartController::class, 'update'])->name('cart.update');
Route::get('/commande', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/commande', [CheckoutController::class, 'store'])->middleware('throttle:5,1')->name('checkout.store');
Route::get('/commande/demande-recue', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/suivi-commande/{order}', [OrderTrackingController::class, 'show'])
    ->middleware(['signed', 'throttle:30,1'])->name('order.track');

Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'show'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:manage-catalog'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/produits')->name('home');
    Route::get('/formations', [\App\Http\Controllers\Admin\TrainingController::class, 'index'])->name('training.index');
    Route::get('/formations/creer', [\App\Http\Controllers\Admin\TrainingController::class, 'create'])->name('training.create');
    Route::post('/formations', [\App\Http\Controllers\Admin\TrainingController::class, 'store'])->name('training.store');
    Route::get('/formations/{trainingSession}/modifier', [\App\Http\Controllers\Admin\TrainingController::class, 'edit'])->name('training.edit');
    Route::put('/formations/{trainingSession}', [\App\Http\Controllers\Admin\TrainingController::class, 'update'])->name('training.update');
    Route::patch('/formations/demandes/{trainingRequest}', [\App\Http\Controllers\Admin\TrainingController::class, 'updateRequest'])->name('training.requests.update');
    Route::get('/recette', LaunchReadinessController::class)->name('launch-readiness');
    Route::get('/articles', [AdminBlogPostController::class, 'index'])->name('blog.index');
    Route::get('/articles/creer', [AdminBlogPostController::class, 'create'])->name('blog.create');
    Route::post('/articles', [AdminBlogPostController::class, 'store'])->name('blog.store');
    Route::get('/articles/{blogPost}/modifier', [AdminBlogPostController::class, 'edit'])->name('blog.edit');
    Route::put('/articles/{blogPost}', [AdminBlogPostController::class, 'update'])->name('blog.update');
    Route::get('/articles/{blogPost}/apercu', [AdminBlogPostController::class, 'preview'])->name('blog.preview');
    Route::patch('/articles/{blogPost}/archiver', [AdminBlogPostController::class, 'archive'])->name('blog.archive');
    Route::delete('/articles/{blogPost}', [AdminBlogPostController::class, 'destroy'])->name('blog.destroy');
    Route::post('/apercu-catalogue/preparer', CatalogPreviewController::class)->name('preview.prepare');
    Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produits/creer', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produits', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produits/{product}/modifier', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produits/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/produits/{product}/archiver', [ProductController::class, 'archive'])->name('products.archive');
    Route::patch('/produits/{product}/images/{image}', [ProductImageController::class, 'update'])->name('products.images.update');
    Route::delete('/produits/{product}/images/{image}', [ProductImageController::class, 'destroy'])->name('products.images.destroy');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('/imports', [CatalogImportController::class, 'index'])->name('imports.index');
    Route::post('/imports', [CatalogImportController::class, 'store'])->middleware('throttle:3,1')->name('imports.store');
    Route::get('/imports/{batch}', [CatalogImportController::class, 'show'])->name('imports.show');
    Route::post('/imports/{batch}/lignes/{row}/approuver', [CatalogImportController::class, 'approve'])->name('imports.approve');
    Route::post('/imports/{batch}/approuver-selection', [CatalogImportController::class, 'bulkApprove'])->name('imports.bulk-approve');
    Route::post('/imports/{batch}/lignes/{row}/ignorer', [CatalogImportController::class, 'skip'])->name('imports.skip');
    Route::delete('/imports/{batch}', [CatalogImportController::class, 'purge'])->name('imports.purge');
    Route::get('/redirections-seo', [SeoRedirectController::class, 'index'])->name('seo-redirects.index');
    Route::post('/redirections-seo', [SeoRedirectController::class, 'store'])->name('seo-redirects.store');
    Route::patch('/redirections-seo/{seoRedirect}/activer', [SeoRedirectController::class, 'activate'])->name('seo-redirects.activate');
    Route::patch('/redirections-seo/{seoRedirect}/desactiver', [SeoRedirectController::class, 'deactivate'])->name('seo-redirects.deactivate');
    Route::delete('/redirections-seo/{seoRedirect}', [SeoRedirectController::class, 'destroy'])->name('seo-redirects.destroy');
    Route::get('/devis', [AdminQuoteController::class, 'index'])->name('quotes.index');
    Route::patch('/devis/{quote}', [AdminQuoteController::class, 'update'])->name('quotes.update');
    Route::get('/commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}/reserver', [OrderController::class, 'reserve'])->name('orders.reserve');
    Route::patch('/commandes/{order}/confirmer', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::patch('/commandes/{order}/annuler', [OrderController::class, 'cancel'])->name('orders.cancel');
});
