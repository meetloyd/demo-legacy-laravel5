<?php

// Old pattern: closure routes + string controller references

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', 'AuthController@showLogin')->name('login');
Route::post('/login', 'AuthController@login');
Route::post('/register', 'AuthController@register');
Route::post('/logout', 'AuthController@logout')->name('logout');

// Old pattern: Route::resource with string controller
Route::resource('invoices', 'InvoiceController');

// Admin routes with legacy middleware
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/dashboard', function () {
        $totalInvoices = \App\Models\Invoice::count();
        $unpaid = \App\Models\Invoice::unpaid()->count();
        $overdue = \App\Models\Invoice::overdue()->count();
        return view('admin.dashboard', compact('totalInvoices', 'unpaid', 'overdue'));
    });

    Route::get('/users', function () {
        $users = \App\Models\User::all(); // No pagination!
        return view('admin.users', compact('users'));
    });
});
