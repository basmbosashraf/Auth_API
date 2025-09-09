<?php





use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});



Route::middleware(['auth:sanctum', 'role:manager'])->get('/manager-dashboard', function () {
    return "Welcome Manager!";
});

Route::middleware(['auth:sanctum', 'role:branch_manager'])->get('/branch-dashboard', function () {
    return "Welcome Branch Manager!";
});

Route::middleware(['auth:sanctum', 'role:employee'])->get('/employee-dashboard', function () {
    return "Welcome Employee!";
});

Route::middleware(['auth:sanctum', 'role:manager,branch_manager'])->get('/reports', function () {
    return "Reports for Managers only.";
});
