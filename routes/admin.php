<?php

use App\Http\Controllers\AdminController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;


// Route For Login
Route::get('/', [AdminController::class, "login"])->name("admin.login");

// Route For Login Check
Route::post('/admin/login-check', [AdminController::class, "loginCheck"])->name("admin.login.check");

Route::prefix("admin")->group(function () {

    Route::middleware(Admin::class)->group(function () {

        // Route For Dashboard
        Route::get('/dashboard', [AdminController::class, "dashboard"])->name("admin.dashboard");

        // Route For Logout
        Route::get('/logout', [AdminController::class, "logout"])->name("admin.logout");

        // Admin Profile 
        Route::get('/profile', [AdminController::class, "adminProfile"])->name("admin.profile");

        // user Profile 
        Route::get('/profile', [AdminController::class, "adminProfile"])->name("admin.profile");

        Route::post('/update/{id}', [AdminController::class, "updateAdmin"])->name("admin.update");

        // User Management
        Route::prefix("user-management")->group(function () {

            // Route For List Of User
            Route::get('/', [AdminController::class, "userManagement"])->name("admin.user.management");

            // Route For Add User
            Route::get('/add', [AdminController::class, "addUser"])->name("admin.user.add");

            // Route For User Service
            Route::post('/store', [AdminController::class, "storeUser"])->name("admin.user.store");

            // Route For Edit User
            Route::get('/edit/{id}', [AdminController::class, "editUser"])->name("admin.user.edit");

            // Route For Update User
            Route::post('/update/{id}', [AdminController::class, "updateUser"])->name("admin.user.update");

            // Route For Delete User
            Route::get('/delete/{id}', [AdminController::class, "deleteUser"])->name("admin.user.delete");

            // Route For Edit Users View
            Route::get('/user-details/{id}', [AdminController::class, 'userDetails'])->name("admin.user.profile");
        });

        // Quiz Management
        Route::prefix("quiz-management")->group(function () {
            // Route For List Of quiz
            Route::get('/', [AdminController::class, "quizManagement"])->name("admin.quiz.management");

            // Rpute for view scent profile
            // Route::get('/view/{id}', function($id){
            //     return $id;
            // })->name('admin.scent.view');
            Route::get('/view/{id}', [AdminController::class, 'viewScentDetail'])->name('admin.scent.view');


            // Route For Adding quiz
            Route::get('/add', [AdminController::class, "addQuiz"])->name("admin.quiz.add");

            // Route For Adding quiz
            Route::post("/store", [AdminController::class, "storeQuiz"])->name("admin.quiz.store");

            // Route For Edit quiz 
            Route::get("/edit/{id}", [AdminController::class, 'editQuiz'])->name("admin.quiz.edit");

            Route::get("/show/{id}", [AdminController::class, 'showQuiz'])->name("admin.quiz.show");

            // Route For Update quiz
            Route::post('/update/{id}', [AdminController::class, "updateQuiz"])->name("admin.quiz.update");

            // Route For Deleting quiz 
            Route::get("/delete/{id}", [AdminController::class, 'deleteQuiz'])->name("admin.quiz.delete");
        });

        // question Management
        Route::prefix("question-management")->group(function () {
            // Route For List Of question
            Route::get('/', [AdminController::class, "questionManagement"])->name("admin.question.management");

            // Route For Adding question
            Route::get('/add', [AdminController::class, "addQuestion"])->name("admin.question.add");

            // Route For Adding question
            Route::post("/store", [AdminController::class, "storeQuestion"])->name("admin.question.store");

            // Route For Edit question 
            Route::get("/edit/{id}", [AdminController::class, 'editQuestion'])->name("admin.question.edit");

            // Route For Update question
            Route::post('/update/{id}', [AdminController::class, "updateQuestion"])->name("admin.question.update");

            // Route For Deleting question 
            Route::get("/delete/{id}", [AdminController::class, 'deleteQuestion'])->name("admin.question.delete");
        });

        // answer Management
        Route::prefix("answer-management")->group(function () {
            // Route For List Of answer
            Route::get('/', [AdminController::class, "answerManagement"])->name("admin.answer.management");

            // Route For Adding answer
            Route::get('/add', [AdminController::class, "addAnswer"])->name("admin.answer.add");

            // Route For Adding answer
            Route::post("/store", [AdminController::class, "storeAnswer"])->name("admin.answer.store");

            // Route For Edit answer 
            Route::get("/edit/{id}", [AdminController::class, 'editAnswer'])->name("admin.answer.edit");

            // Route For Update answer
            Route::post('/update/{id}', [AdminController::class, "updateAnswer"])->name("admin.answer.update");

            // Route For Deleting answer 
            Route::get("/delete/{id}", [AdminController::class, 'deleteAnswer'])->name("admin.answer.delete");
        });

        // notes Management
        Route::prefix("notes-management")->group(function () {
            // Route For List Of notes
            Route::get('/', [AdminController::class, "notesManagement"])->name("admin.notes.management");

            // Route For Adding notes
            Route::get('/add', [AdminController::class, "addNotes"])->name("admin.notes.add");

            // Route For Adding notes
            Route::post("/store", [AdminController::class, "storeNotes"])->name("admin.notes.store");

            // Route For Edit notes 
            Route::get("/edit/{id}", [AdminController::class, 'editNotes'])->name("admin.notes.edit");

            // Route For Update notes
            Route::post('/update/{id}', [AdminController::class, "updateNotes"])->name("admin.notes.update");

            // Route For Deleting notes 
            Route::get("/delete/{id}", [AdminController::class, 'deleteNotes'])->name("admin.notes.delete");
        });
        
        
         // fragrance Management
        Route::prefix("fragnance-management")->group(function () {
            // Route For List Of fragrance
            Route::get('/', [AdminController::class, "fragranceManagement"])->name("admin.fragnance.management");

            // Route For Adding fragrance
            Route::get('/add', [AdminController::class, "addFragrance"])->name("admin.fragrance.add");

            // Route For Adding fragrance
            Route::post("/store", [AdminController::class, "storeFragrance"])->name("admin.fragrance.store");

            // Route For Edit fragrance 
            Route::get("/edit/{id}", [AdminController::class, 'editFragrance'])->name("admin.fragrance.edit");

            // Route For Update fragrance
            Route::post('/update/{id}', [AdminController::class, "updateFragrance"])->name("admin.fragrance.update");

            // Route For Deleting fragrance 
            Route::get("/delete/{id}", [AdminController::class, 'deleteFragrance'])->name("admin.fragrance.delete");
        });
        
        
        

        // scent Management
        Route::prefix("scent-management")->group(function () {
            // Route For List Of scent
            Route::get('/', [AdminController::class, "scentManagement"])->name("admin.scent.management");

            // Route For Adding scent
            Route::get('/add', [AdminController::class, "addScent"])->name("admin.scent.add");

            // Route For Adding scent
            Route::post("/store", [AdminController::class, "storeScent"])->name("admin.scent.store");

            // Route For Edit scent 
            Route::get("/edit/{id}", [AdminController::class, 'editScent'])->name("admin.scent.edit");

            // Route For Update scent
            Route::post('/update/{id}', [AdminController::class, "updateScent"])->name("admin.scent.update");

            // Route For Deleting scent 
            Route::get("/delete/{id}", [AdminController::class, 'deleteScent'])->name("admin.scent.delete");
        });

      // collection Management
        Route::prefix("collection-management")->group(function () {
            // Route For List Of scent
            Route::get('/', [AdminController::class, "collectionManagement"])->name("admin.collection.management");

            Route::get('view-detail/{id}', [AdminController::class, 'viewCollections'])->name('admin.collection.user');
            // Route For Deleting scent 
            Route::get("/delete/{id}", [AdminController::class, 'deleteCollection'])->name("admin.collection.delete");
        });
 
       // sotd Management
        Route::prefix("sotd-management")->group(function () {
            // Route For List Of sotd
            Route::get('/', [AdminController::class, "sotdManagement"])->name("admin.sotd.management");

            Route::get('view-detail/{id}', [AdminController::class, 'viewSotd'])->name('admin.sotd.user');

            // Route For Deleting sotd 
            Route::get("/delete/{id}", [AdminController::class, 'deleteSotd'])->name("admin.sotd.delete");
        });

       // layer Management
        Route::prefix("layer-management")->group(function () {
            // Route For List Of layer
            Route::get('/', [AdminController::class, "layerManagement"])->name("admin.layer.management");

            // Route For Deleting layer 
            Route::get("/delete/{id}", [AdminController::class, 'deleteLayer'])->name("admin.layer.delete");

            Route::get('view-detail/{id}', [AdminController::class, 'userLayers'])->name('admin.layer.view');
        });


       // tray Management
         Route::prefix("tray-management")->group(function () {
            // Route For List Of tray
            Route::get('/', [AdminController::class, "trayManagement"])->name("admin.tray.management");

            Route::get('view-detail/{id}', [AdminController::class, 'userTrays'])->name('admin.tray.view');

            // Route For Deleting tray 
            Route::get("/delete/{id}", [AdminController::class, 'deleteTray'])->name("admin.tray.delete");
        });












        // Lead Management
        Route::prefix("lead-management")->group(function () {
            // Contact 
            Route::get("/", [AdminController::class, "leadManagement"])->name("admin.lead.management");

            // Contact Details
            Route::get("/details/{id}", [AdminController::class, 'leadDetail'])->name("admin.lead.detail");

            // Contact Delete
            Route::get("/delete/{id}", [AdminController::class, "leadDelete"])->name("admin.lead.delete");
        });

        // CMS
        Route::prefix("CMS")->group(function () {

            // Terms
            Route::get('/terms', [AdminController::class, "terms"])->name("admin.terms");

            // Updating Terms
            Route::post('/update-terms', [AdminController::class, "updateTerms"])->name("admin.update.terms");

            // Privacy
            Route::get('/privacy-policy', [AdminController::class, "privacy"])->name("admin.privacy");

            // Updating Polivacy Policy
            Route::post('/update-privacy', [AdminController::class, "updatePrivacy"])->name("admin.update.privacy");

            // Works
            Route::get('/works', [AdminController::class, "working"])->name("admin.working");

            // Updating TWorkserms
            Route::post('/update-works', [AdminController::class, "updateWorking"])->name("admin.update.working");
        });

        // Notification Management
        Route::prefix("notification-management")->group(function () {

            // List Of All Notifications
            Route::get('/list', [AdminController::class, "notificationManagement"])->name("admin.notification.management");

            // Add Notification
            Route::get('/add', [AdminController::class, "addNotification"])->name("admin.add.notification");

            // Store Notification
            Route::post('/store', [AdminController::class, "storeNotifications"])->name("admin.store.notification");

            // Route For Edit Notification 
            Route::get("/edit/{id}", [AdminController::class, 'editNotifications'])->name("admin.notification.edit");

            // Route For Update Notification
            Route::post('/update/{id}', [AdminController::class, "updateNotifications"])->name("admin.notification.update");

            // Delete Notification
            Route::get('/delete/{id}', [AdminController::class, "deleteNotification"])->name("admin.notification.delete");
        });
    });
});
