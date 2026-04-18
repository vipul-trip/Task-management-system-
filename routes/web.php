<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AdminController;

 



Route::get('/',[AuthController::class,"login"])->name('login');
Route::post('post-login',[AuthController::class,"postLogin"])->name('postLogin');

Route::get('register',[AuthController::class,"register"])->name('register');
Route::post('post-register',[AuthController::class,"postRegister"])->name('postRegister');





Route::middleware('auth')->group( function () {
    Route::get('dashboard',[AuthController::class,"dashboard"])->name('dashboard');
    Route::get('tasks/task-list',[TaskController::class,"viewTaskList"])->name('viewTaskList');
    Route::get('tasks/task-list/add',[TaskController::class,"addTask"])->name('addTask'); //phla
    Route::post('tasks/task-list/save',[TaskController::class,"saveTask"])->name('saveTask'); //dusra
    Route::get('tasks/task-list/view/{id}',[TaskController::class,"viewTask"])->name('viewTask');
    Route::get('tasks/task-list/edit/{id}',[TaskController::class,"editTask"])->name('editTask');
    Route::post('tasks/task-list/update',[TaskController::class,"updateTask"])->name('updateTask');
    Route::get('tasks/task-list/{id}/task-update-history',[TaskController::class,"taskUpdateHistory"])->name('taskUpdateHistory');
    Route::post('tasks/task-list/update-Assignee',[TaskController::class,"updateAssignee"])->name('updateAssignee');
    Route::post('tasks/task-list/update-Due-Date',[TaskController::class,"updateDueDate"])->name('updateDueDate');
    Route::post('tasks/task-list/update-Assign-Date',[TaskController::class,"updateAssignDate"])->name('updateAssignDate');
    Route::get('tasks/task-list/delete/{id}',[TaskController::class,"deleteTask"])->name('deleteTask');
    Route::post('tasks/task-list/save-task-note',[TaskController::class,"saveTaskNote"])->name('saveTaskNote');


    Route::get('user-list',[AuthController::class,"viewUserList"])->name('viewUserList');
    Route::get('user-list/add',[AuthController::class,"addUser"])->name('addUser');
    Route::post('user-list/save',[AuthController::class,"saveUser"])->name('saveUser');
    Route::post('user-list/update',[AuthController::class,"updateUser"])->name('updateUser');
    Route::get('user-list/change-status/{id}',[AuthController::class,"changeStatus"])->name('changeStatus');
    Route::get('user-list/delete/{id}',[AuthController::class,"deleteUser"])->name('deleteUser');
    Route::get('user-list/edit/{id}',[AuthController::class,"editUser"])->name('editUser');
    Route::get('logout',[AuthController::class,"logout"])->name('logout');


    Route::get('admin/roles',[AdminController::class,"viewRoles"])->name('viewRoles');
    Route::post('admin/roles/save-role',[AdminController::class,"saveRole"])->name('saveRole');
    Route::post('admin/roles/update-role',[AdminController::class,"updateRole"])->name('updateRole');
    Route::post('admin/roles/delete',[AdminController::class,"deleteRole"])->name('deleteRole');
    Route::get('admin/role-menus',[AdminController::class,"viewRoleMenus"])->name('viewRoleMenus');
    Route::get('admin/users',[AdminController::class,"viewUsers"])->name('viewUsers');

});


