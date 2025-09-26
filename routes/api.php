

<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('testt', function(){
    return response()->json('done');
});

// API for Registration
Route::post('/registration', [ApiController::class, "register"]);

// API for Forget Password
Route::post('/forget-password', [ApiController::class, "forget_password"]);

// API for OTP Verification
Route::post('/otp-verification/{id}', [ApiController::class, "verify_otp"]);

// API for Resent OTP Verification
Route::get('/resend-otp/{id}', [ApiController::class, "resend_OTP"]);

// API for Update Password
Route::post('/update-password/{id}', [ApiController::class, "update_password"]);

// API forr Updating Profile
Route::post('/update-profile/{id}', [ApiController::class, "updateProfile"]);

// API for Delete User Account
Route::get('/delete-account/{id}', [ApiController::class, "deleteAccount"]);

// API for User Login
Route::post('/login', [ApiController::class, "login"]);

// API forr Social Login
Route::post('/social-login', [ApiController::class, "socialLogin"]);

// API For get user by user_id
Route::get('/user/{id}', [ApiController::class, 'getUser']);

// API For Getting Notifications by userId
Route::get('/get-notifications/{id}', [ApiController::class, "getNotificationsByUserId"]);

// API for Contact Lead
Route::post('/store-contacts', [ApiController::class, "storeContact"]);

// API For Getting CMS
Route::get('/cms', [ApiController::class, "getCms"]);

// API For Getting Notifications
Route::get('/get-notifications', [ApiController::class, "getNotifications"]);

// API For Getting quizes list
Route::get('/quiz-list', [ApiController::class, 'getQuiz']);

// API For Getting submit user answers with user_id
Route::post('/submit-answers', [ApiController::class, 'submitAnswers']);

// API For Getting scent list
Route::get('/scents', [ApiController::class, 'getScents']);

// API For Adding To Fav.
Route::post('/add-favourite', [ApiController::class, "addFavourite"]);

// API For Removing Fav.
Route::post('/remove-favourite', [ApiController::class, "removeFavourite"]);

// API For Getting fragrance family list
Route::get('/fragrance-families', [ApiController::class, 'getFragrance']);

// API For Getting note list
Route::get('/notes', [ApiController::class, 'getNotes']);

// API to store user collection list
Route::post('/store-collections', [ApiController::class, 'storeColection']);

// API For Updating Collection
Route::post('/update-collection/{id}', [ApiController::class, "updateCollection"]);

// API For Getting collection list
Route::get('/collections', [ApiController::class, 'getCollection']);

// API For Getting collection list by userId
Route::get('/collections/{id}', [ApiController::class, 'getCollectionByUser']);

// API for Delete collection by collection_id
Route::get('/delete-collection/{id}', [ApiController::class, "deleteCollection"]);

// API to store scent of the day
Route::post('/store-scent-of-the-day', [ApiController::class, 'storeScentOfTheDay']);

// API For Getting ScentOfTheDay list
Route::get('/scent-of-day/{id}', [ApiController::class, 'getScentOfTheDay']);

// API For Getting ScentOfTheDay list
Route::get('/delete-scent-of-day/{id}', [ApiController::class, 'deleteScentOfTheDay']);

// API For Getting scent ai recommendation
Route::post('/ai-scent-recommendations', [ApiController::class, 'getRecommendations']);

// API to store user custom layer
Route::post('/create-custom-layer', [ApiController::class, 'createCustomLayer']);

// API for Delete User layer by layer id
Route::get('/delete-layer/{id}', [ApiController::class, 'deleteLayer']);

// API for Getting layer by user id
Route::get('/layer/{id}', [ApiController::class, 'getLayersByUser']);

Route::post('/store-layer-of-the-day', [ApiController::class, 'storeLayerOfTheDay']);

// API For delete layerOfTheDay list
Route::get('/delete-layer-of-day/{id}', [ApiController::class, 'deleteLayerOfTheDay']);

// API For Getting LayerOfTheDay list
Route::get('/layer-of-day/{id}', [ApiController::class, 'getLayerOfTheDay']);


Route::post('/generate-weekly-recommendations', [ApiController::class, 'recommendWeeklyScents']);


Route::get('/weekly-scent-recommendations/{userId}', [ApiController::class, 'getWeeklyScentByUser']);


Route::post('like-dislike', [APiController::class, 'likeDislike']);

Route::post('all-like-dislike', [ApiController::class, 'getLikeDislike']);

Route::post('collection-react', [ApiController::class, 'collectionReact']);



