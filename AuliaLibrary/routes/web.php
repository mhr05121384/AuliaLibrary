use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth','role:student'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'index'])->name('student.dashboard');
    Route::get('/books/{category}', [StudentController::class, 'books'])->name('student.books');
    Route::post('/borrow/{book}', [StudentController::class, 'borrow'])->name('student.borrow');
    Route::get('/history', [StudentController::class, 'history'])->name('student.history');
});
