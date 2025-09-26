<?php
namespace App\Http\Controllers;

use App\Mail\OTPVerification;
use App\Models\Answers;
use App\Models\CMS;
use App\Models\Collections;
use App\Models\Contacts;
use App\Models\FragranceFamilies;
use App\Models\Layers;
use App\Models\LikeDislike;
use App\Models\Notes;
use App\Models\Notifications;
use App\Models\Quizs;
use App\Models\ScentOfTheDays;
use App\Models\Scents;
use App\Models\User;
use App\Models\UserAnswers;
use App\Models\WeeklyScentRecommendations;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    // public function socialLogin(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         "type" => "nullable",
    //         "email" => "required|email",
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }

    //     // Check if user already exists
    //     $checkExisting = User::where("email", $request->email)->where("type", $request->type)->exists();

    //     if ($checkExisting) {

    //         // If the user exists, log them in
    //         $user = User::where("email", $request->email)->where("type", $request->type)->first();

    //         // Check if user status is 0 (inactive)
    //         if ($user->status == 0) {
    //             $message = "No User Found!";
    //             $data = compact("message");
    //             return response($data, 401)->header("Content-type", "Application/json");
    //         }

    //         $message = "Logged In Successfully !";
    //         $data = compact("message", "user");

    //         return response($data, 200)->header("Content-type", "Application/json");
    //     } else {

    //         $name = $request->name ?? 'Unknown';
    //         $email = $request->email;
    //         $type = $request->type;
    //         $phone_number = $request->phone_number ?? '';

    //         // Create the user
    //         $new = new User;
    //         $new->name = $name;
    //         $new->type = $type;
    //         $new->email = $email;
    //         $new->phone_number = $phone_number;
    //         $new->password = Hash::make(Str::random(16));

    //         if ($request->hasFile('profile_picture')) {
    //             $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->profile_picture->extension();
    //             $request->profile_picture->move(public_path('user'), $fileName);
    //             $new->profile_picture = $fileName;
    //         } else {
    //             $profile_picture = null;
    //         }

    //         $new->save();

    //         $id = $new->id;
    //         $user = User::find($id);

    //         $message = "User created and logged in successfully!";
    //         $data = compact("message", "user");

    //         return response($data, 200)->header("Content-type", "Application/json");
    //     }
    // }

    // public function socialLogin(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email' => 'required|email',
    //         'name' => 'nullable|string',
    //         'type' => 'nullable|string',
    //         'phone_number' => 'nullable|string',
    //         // 'profile_picture' => 'nullable',
    //         'name' => 'nullable',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json($validator->errors(), 422);
    //     }

    //     // Check if the user already exists by email
    //     $user = User::where('email', $request->email)->first();

    //     if ($user) {
    //         if ($user->status == 0) {
    //             return response()->json(['message' => 'User is inactive.'], 401);
    //         }

    //         return response()->json([
    //             'message' => 'User logged in successfully!',
    //             'user' => $user
    //         ], 200);
    //     }

    //     // Create a new user
    //     $new = new User;
    //     $new->name = $request->name;
    //     $new->email = $request->email;
    //     $new->type = $request->type;
    //     $new->phone_number = $request->phone_number ?? '';
    //     $new->password = Hash::make(Str::random(16)); // Random password

    //     if ($request->hasFile('profile_picture')) {
    //         $fileName = Str::random(16) . now()->format('s') . '.' . $request->profile_picture->extension();
    //         $request->profile_picture->move(public_path('user'), $fileName);
    //         $new->profile_picture = $fileName;
    //     }

    //     $new->save();

    //     return response()->json([
    //         'message' => 'User created and logged in successfully!',
    //         'user' => $new
    //     ], 200);
    // }

    public function socialLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'        => 'required|email',
            'name'         => 'nullable|string',
            'type'         => 'nullable|string',
            'phone_number' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Allowed social login types
        $allowedTypes = ['google', 'facebook', 'social'];

        if ($request->filled('type') && ! in_array($request->type, $allowedTypes)) {
            return response()->json(['message' => 'Login not allowed for this user type.'], 403);
        }

        $user = User::where('email', $request->email)->first();

        if ($user) {
            if ($user->status == 0) {
                return response()->json(['message' => 'User is inactive.'], 401);
            }

            // Optional: check if existing user's type matches the current login type
            if ($request->filled('type') && $user->type !== $request->type) {
                return response()->json(['message' => 'User type mismatch. Please login with correct method.'], 403);
            }

            return response()->json([
                'message' => 'User logged in successfully!',
                'user'    => $user,
            ], 200);
        }

        // Create new user
        $new               = new User;
        $new->name         = $request->name;
        $new->email        = $request->email;
        $new->type         = $request->type;
        $new->phone_number = $request->phone_number ?? '';
        $new->password     = Hash::make(Str::random(16)); // Random password

        if ($request->hasFile('profile_picture')) {
            $fileName = Str::random(16) . now()->format('s') . '.' . $request->profile_picture->extension();
            $request->profile_picture->move(public_path('user'), $fileName);
            $new->profile_picture = $fileName;
        }

        $new->save();

        return response()->json([
            'message' => 'User created and logged in successfully!',
            'user'    => $new,
        ], 200);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name"         => "nullable",
            "type"         => "nullable",
            "preferences"  => "nullable",
            "email"        => "nullable|email",
            "password"     => "nullable|min:8",
            "phone_number" => "nullable",

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $name         = $request->name;
        $email        = $request->email;
        $password     = $request->password;
        $type         = $request->type;
        $preferences  = $request->preferences;
        $phone_number = $request->phone_number;

        $checking = User::where("email", $email)->exists();

        if ($checking == false) {

            $new               = new User;
            $new->name         = $name;
            $new->type         = $type;
            $new->preferences  = $preferences;
            $new->email        = $email;
            $new->phone_number = $phone_number;
            $new->password     = Hash::make($password);

            if ($request->hasFile('profile_picture')) {
                $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->profile_picture->extension();
                $request->profile_picture->move(public_path('user'), $fileName);
                $new->profile_picture = $fileName;
            } else {
                $profile_picture = null;
            }

            $new->save();
            $id      = $new->id;
            $user    = User::find($id);
            $message = "User has been registered successfully !";
            $data    = compact("message", "user");

            return response($data, 200)->header("Content-type", "Application/json");
        } else {
            $message = "Email Already Exists";

            $data = compact("message");

            return response($data, 400)->header("Content-type", "Application/json");
        }
    }

    // public function login(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         "email" => "nullable|email",
    //         "password" => "required",
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     $email = $request->email;
    //     $password = $request->password;

    //     $emailCheck = User::where("email", $email)->first();

    //     if ($emailCheck) {
    //         // Check if user status is 0 (iactivee)
    //         if ($emailCheck->status == 0) {
    //             $message = "No User Found!";
    //             $data = compact("message");
    //             return response($data, 401)->header("Content-type", "Application/json");
    //         }

    //         if ($emailCheck->status == 1) {
    //             if (Hash::check($password, $emailCheck->password)) {
    //                 $message = "Authorized Successfully !";
    //                 $user = User::find($emailCheck->id);
    //                 $data = compact("message", "user");

    //                 return response($data, 200)->header("Content-type", "Application/json");
    //             } else {
    //                 $message = "Password not matched !";
    //                 $data = compact("message");

    //                 return response($data, 401)->header("Content-type", "Application/json");
    //             }
    //         }
    //     } else {
    //         $message = "No User Found !";
    //         $data = compact("message");

    //         return response($data, 401)->header("Content-type", "Application/json");
    //     }
    // }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email"    => "nullable|email",
            "password" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $email    = $request->email;
        $password = $request->password;

        $emailCheck = User::where("email", $email)->first();

        if ($emailCheck) {
            // Check if user is inactive
            if ($emailCheck->status == 0) {
                return response()->json(['message' => "User is inactive."], 401);
            }

            // Check if type is not allowed
            if ($emailCheck->type !== 'email') {
                return response()->json(['message' => "Login not allowed for this user type."], 403);
            }

            // Check password
            if (Hash::check($password, $emailCheck->password)) {
                $user = User::find($emailCheck->id);
                return response()->json([
                    'message' => "Authorized Successfully!",
                    'user'    => $user,
                ], 200);
            } else {
                return response()->json(['message' => "Password not matched!"], 401);
            }
        } else {
            return response()->json(['message' => "No User Found!"], 401);
        }
    }

    public function verify_otp($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            "code" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $getUser = User::find($id);

            $userCode    = $request->code;
            $verfiedCode = $getUser->OTP;

            if ($userCode == $verfiedCode) {
                // User::where("id", $id)->update([
                //     "activated" => true
                // ]);

                if (isset($request->email) && $request->email != null) {
                    User::where("id", $id)->update([
                        "email" => $request->email,
                    ]);
                }

                $message = "Verified Successfully !";
                $data    = compact("message");

                return response($data, 200)->header("Content-type", "Application/json");
            } else {
                $message = "Provided OTP is invalid. Please check your email.";
                $data    = compact("message");

                return response($data, 400)->header("Content-type", "Application/json");
            }
        } catch (\Throwable $th) {
            $message = "Something went wrong. Please try again later.";
            $data    = compact("message");

            return response($data, 400)->header("Content-type", "Application/json");
        }
    }

    public function resend_OTP($id)
    {
        $user  = User::find($id);
        $code  = random_int(000000, 999999);
        $name  = $user->name;
        $email = $user->email;

        User::where("id", $id)->update([
            "OTP" => $code,
        ]);

        Mail::to($email)->send(new OTPVerification($name, $code));

        $message = "OTP has been resended to email. Please check email";
        $data    = compact("message");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function forget_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" => "required|email",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $email = $request->email;

            $getUser = User::where("email", $email)->first();

            if ($getUser) {
                $name  = $getUser->name;
                $email = $getUser->email;
                $code  = random_int(000000, 999999);

                User::where("id", $getUser->id)->update([
                    "OTP" => $code,
                ]);

                Mail::to($email)->send(new OTPVerification($name, $code));

                $message = "OTP has been sent to your email address. Please check your email.";
                $user    = User::find($getUser->id);

                $data = compact("message", "user");

                return response($data, 200)->header("Content-type", "Application/json");
            } else {
                $message = "No user found.";
                $data    = compact("message");

                return response($data, 400)->header("Content-type", "Application/json");
            }
        } catch (\Throwable $th) {
            $message = "Something went wrong. Pleae try again later.";
            $data    = compact("message");

            return response($data, 400)->header("Content-type", "Application/json");
        }
    }

    public function update_password($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            "password"         => "required|min:8",
            "confirm_password" => "required|same:password",
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $password = Hash::make($request->password);

            User::where("id", $id)->update([
                "password" => $password,
            ]);

            $message = "New Password has been updated successfully.";
            $data    = compact("message");

            return response($data, 200)->header("Content-type", "Application/json");
        } catch (\Throwable $th) {
            $message = "Something went wrong. Pleae try again later.";

            $data = compact("message");

            return response($data, 400)->header("Content-type", "Application/json");
        }
    }

    public function updateProfile($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name"                  => "nullable",
            "email"                 => "nullable|email",
            "email"                 => "nullable|email",
            "preferences"           => "nullable",
            "password"              => "nullable|min:8|confirmed",
            "password_confirmation" => "nullable|min:8",

        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $userData = [
            "name"         => $request->name,
            "email"        => $request->email,
            "phone_number" => $request->phone_number,
            "preferences"  => $request->preferences,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_picture')) {
            $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->profile_picture->extension();
            $request->profile_picture->move(public_path('user'), $fileName);
            $userData['profile_picture'] = $fileName;
        }

        User::where("id", $id)->update($userData);

        $user = User::find($id);

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $user->id;
        $notification->title       = "Profile Updated";
        $notification->description = "Your profile has been updated successfully.";
        $notification->status      = 0;
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        $message = "Profile has been updated successfully!";

        $data = compact("user", "message");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function deleteAccount($id, Request $request)
    {
        $user = User::find($id);

        $user->delete();

        $message = "Your account has been deleted successfully !";

        $data = compact("message");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getUser($id)
    {
        $user = User::find($id);

        if ($user) {

            $data = compact("user");

            return response($data, 200)->header("Content-type", "Application/json");
        } else {

            $message = "User not found!";
            $data    = compact("message");

            return response($data, 404)->header("Content-type", "Application/json");
        }
    }

    public function storeContact(Request $request)
    {
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required',
            // 'type' => 'required',
        ]);

        $contact          = new Contacts();
        $contact->name    = $request->name;
        $contact->email   = $request->email;
        $contact->message = $request->message;
        // $contact->type = $request->type;

        $contact->save();

        $message = 'Contact lead successfully created.';

        $data = compact("message", "contact");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getCms()
    {
        $cms = CMS::first();

        $data = compact("cms");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getNotifications()
    {
        $list = Notifications::where("role", "all")->latest()->get();

        $data = compact("list");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getNotificationsByUserId($id)
    {
        $list = Notifications::where("user_id", $id)->get();

        $data = compact("list");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getQuiz()
    {
        $quizzes = Quizs::with(['questions.answers'])->get();

        $formattedData = [
            "Quiz" => $quizzes->map(function ($quiz) {
                return $quiz->questions->map(function ($question) {
                    $answersFormatted = [];

                    foreach ($question->answers as $index => $answer) {
                        $key                = "option";
                        $answersFormatted[] = [
                            $key => $answer->answer,
                            "id" => $answer->id,
                        ];
                    }

                    return [
                        "question" => $question->question,
                        "answers"  => $answersFormatted,
                    ];
                })->toArray(); // One array per quiz
            })->toArray()
        ];

        return response()->json($formattedData);
    }

    public function submitAnswers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'   => 'required|exists:users,id',
            'answers'   => 'required|array|min:5|max:5',
            'answers.*' => 'exists:answers,id',
            'quizz_id'  => 'required|exists:quizzes,id',
        ]);

        if ($validator->fails()) {
            $firstError = collect($validator->errors()->all())->first();

            return response()->json([
                'message' => $firstError,
            ], 422);
        }

        $userId    = $request->user_id;
        $quizzId   = $request->quizz_id;
        $answerIds = $request->answers;

        $quiz             = Quizs::find($quizzId);
        $quizName         = $quiz ? $quiz->title : 'Unknown Quiz';
        $collectedAnswers = [];

        foreach ($answerIds as $id) {
            $answer = Answers::with('question')->find($id);

            if ($answer) {
                UserAnswers::create([
                    'user_id'  => $userId,
                    'question' => $answer->question->question ?? 'N/A',
                    'answer'   => $answer->answer ?? 'N/A',
                ]);

                $collectedAnswers[] = $answer->answer;
            }
        }

        $answersText = implode(', ', $collectedAnswers);

        $prompt = "Generate a personality-based scent identity report using these answers: $answersText. Create 6 points of covering personality traits, ideal scent categories, emotional tones, and inspirational elements. Keep it unique and motivational.";

        $apiKey   = env('OPENAI_API_KEY');
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model'    => 'gpt-4',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        $content = $response->json('choices.0.message.content');

        $user                  = User::find($userId);
        $user->identity_report = $content;
        $user->quizz_id        = $quizName;
        $user->save();
        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $user->id;
        $notification->title       = "Identity Report Generated";
        $notification->description = "Your personality-based scent identity report has been generated successfully.";
        $notification->status      = 0;
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();
        return response()->json([
            'message' => 'Answers submitted and report generated successfully!',
            'user'    => $user,
        ]);
    }
    public function getScents()
    {
        $scents = Scents::with('metas')->get();

        $likeDislikes = LikeDislike::all()->groupBy('scent_id');

        $response = $scents->map(function ($scent) use ($likeDislikes) {
            $groupedMetas = $scent->metas->groupBy('parent');

            $likeDislikeForScent = $likeDislikes->get($scent->id, collect())->map(function ($item) {
                return [
                    'user_id'      => $item->user_id,
                    'like_dislike' => $item->like_dislike,
                ];
            });

            return [
                'id'           => $scent->id,
                'name'         => $scent->name,
                'brand_name'   => $scent->brand_name,
                'description'  => $scent->description,
                'winter'       => $scent->winter,
                'summer'       => $scent->summer,
                'autumn'       => $scent->autumn,
                'spring'       => $scent->spring,
                'release_date' => $scent->release_date,
                'like_dislike' => $likeDislikeForScent,
                'metas'        => [
                    'images' => $groupedMetas->get('images', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                    'notes'  => $groupedMetas->get('notes', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                ],
            ];
        });

        return response()->json([
            'scents' => $response,
        ]);
    }

    public function addFavourite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id"  => "required|exists:users,id",
            "scent_id" => "required|exists:scents,id",
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status"  => "error",
                "message" => "Validation error",
                "errors"  => $validator->errors(),
            ], 422);
        }

        $user  = User::findOrFail($request->user_id);
        $scent = Scents::findOrFail($request->scent_id);

        $exists = $user->favourites()->where('scents.id', $request->scent_id)->exists();

        if (! $exists) {
            $user->favourites()->attach($request->scent_id);
            $message = "Added to favorites.";

            $notification              = new Notifications();
            $notification->role        = "user";
            $notification->user_id     = $user->id;
            $notification->title       = "Scent Added to Favourites";
            $notification->description = "The scent \"{$scent->name}\" has been added to your favorites.";
            $notification->status      = 0; // unread
            $notification->created_at  = now();
            $notification->updated_at  = now();
            $notification->save();
        } else {
            $message = "Already in favorites.";
        }

        // Load favourites with metas
        $favourites = $user->favourites()->with('metas')->get();

        // Transform the favourites
        $transformedFavourites = $favourites->map(function ($scent) {
            $groupedMetas = $scent->metas->groupBy('parent');

            return [
                'id'          => $scent->id,
                'name'        => $scent->name,
                'brand_name'  => $scent->brand_name,
                'description' => $scent->description,
                'winter'      => $scent->winter,
                'summer'      => $scent->summer,
                'autumn'      => $scent->autumn,
                'spring'      => $scent->spring,
                'metas'       => [
                    'images' => $groupedMetas->get('images', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                    'notes'  => $groupedMetas->get('notes', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                ],
            ];
        });

        return response()->json([
            "status"     => "success",
            "message"    => $message,
            "user"       => $user,
            "favourites" => $transformedFavourites,
        ]);
    }

    public function removeFavourite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id"  => "required|exists:users,id",
            "scent_id" => "required|exists:scents,id",
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status"  => "error",
                "message" => "Validation error",
                "errors"  => $validator->errors(),
            ], 422);
        }

        $user  = User::findOrFail($request->user_id);
        $scent = Scents::findOrFail($request->scent_id);

        $user->favourites()->detach($request->scent_id);

        $message = "Removed from favorites.";

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $user->id;
        $notification->title       = "Scent Removed from Favourites";
        $notification->description = "The scent \"{$scent->name}\" has been removed from your favorites.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Load updated favourites with metas
        $favourites = $user->favourites()->with('metas')->get();

        // Transform favourites
        $transformedFavourites = $favourites->map(function ($scent) {
            $groupedMetas = $scent->metas->groupBy('parent');

            return [
                'id'          => $scent->id,
                'name'        => $scent->name,
                'brand_name'  => $scent->brand_name,
                'description' => $scent->description,
                'winter'      => $scent->winter,
                'summer'      => $scent->summer,
                'autumn'      => $scent->autumn,
                'spring'      => $scent->spring,
                'metas'       => [
                    'images' => $groupedMetas->get('images', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                    'notes'  => $groupedMetas->get('notes', collect())->map(function ($meta) {
                        return [
                            'id'     => $meta->id,
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }),
                ],
            ];
        });

        return response()->json([
            "status"     => "success",
            "message"    => $message,
            "user"       => $user,
            "favourites" => $transformedFavourites,
        ]);
    }

    public function getFragrance()
    {
        $fragnance = FragranceFamilies::get();

        $data = compact("fragnance");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function getNotes()
    {
        $note = Notes::get();

        $data = compact("note");

        return response($data, 200)->header("Content-type", "Application/json");
    }

    public function storeColection(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id'          => 'required|exists:users,id',
            'perfume_name'     => 'required|string|max:255',
            'brand'            => 'required|string|max:255',
            'fragrance_family' => 'required|exists:fragrance_families,id',
            'launch_year'      => 'required|digits:4|integer',
            'longevity'        => 'nullable|string|max:255',
            'notes'            => 'nullable',
            'tag'              => 'required',
            'rating'           => 'required|integer|min:1|max:5',
            'like_dislike'     => 'nullable|in:like,dislike',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $collection                   = new Collections();
        $collection->user_id          = $request->user_id;
        $collection->perfume_name     = $request->perfume_name;
        $collection->brand            = $request->brand;
        $collection->fragrance_family = $request->fragrance_family;
        $collection->launch_year      = $request->launch_year;
        $collection->longevity        = $request->longevity;
        $collection->tag              = $request->tag;
        $collection->rating           = $request->rating;
        $collection->like_dislike     = $request->like_dislike ?? null;

        $noteArray = [];

        if (is_array($request->notes)) {
            $noteArray = $request->notes;
        } elseif (is_string($request->notes)) {
            $trimmedNotes = trim($request->notes, '"');
            $decoded      = json_decode($trimmedNotes, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $noteArray = $decoded;
            }
        }

        $collection->notes = json_encode(array_map('intval', $noteArray));

        if (! empty($request->image)) {
            $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->image->extension();
            $request->image->move(public_path('collection'), $fileName);
            $collection->image = $fileName;
        }

        $collection->save();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $collection->user_id;
        $notification->title       = "New Collection Added";
        $notification->description = "You have added '{$collection->perfume_name}' to your collection.";
        $notification->status      = 0;
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);
        $notes           = Notes::whereIn('id', $noteArray)->get();

        return response([
            "message"          => "Collection stored successfully!",
            "collection"       => $collection,
            "fragrance_family" => $fragranceFamily,
            "notes"            => $notes,
        ], 200)->header("Content-type", "application/json");

    }

    public function updateCollection($id, Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id'          => 'required|exists:users,id',
            'perfume_name'     => 'required|string|max:255',
            'brand'            => 'required|string|max:255',
            'fragrance_family' => 'required|exists:fragrance_families,id',
            'launch_year'      => 'required|digits:4|integer',
            'longevity'        => 'nullable|string|max:255',
            'notes'            => 'nullable',
            'tag'              => 'required',
            'rating'           => 'required|integer|min:1|max:5',
            'like_dislike'     => 'nullable|in:like,dislike',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $collection                   = Collections::find($id);
        $collection->user_id          = $request->user_id;
        $collection->perfume_name     = $request->perfume_name;
        $collection->brand            = $request->brand;
        $collection->fragrance_family = $request->fragrance_family;
        $collection->launch_year      = $request->launch_year;
        $collection->longevity        = $request->longevity;
        $collection->rating           = $request->rating;
        $collection->tag              = $request->tag;
        $collection->like_dislike     = $request->like_dislike ?? null;

        $noteArray = [];

        if (is_array($request->notes)) {
            $noteArray = $request->notes;
        } elseif (is_string($request->notes)) {
            $trimmedNotes = trim($request->notes, '"');
            $decoded      = json_decode($trimmedNotes, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $noteArray = $decoded;
            }
        }

        $collection->notes = json_encode(array_map('intval', $noteArray));

        if (! empty($request->image)) {
            $fileName = Str::random(16) . Carbon::now()->format("s") . '.' . $request->image->extension();
            $request->image->move(public_path('collection'), $fileName);
            $collection->image = $fileName;
        }

        $collection->save();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $collection->user_id;
        $notification->title       = "Collection Updated";
        $notification->description = "You have updated your '{$collection->perfume_name}'.";
        $notification->status      = 0;
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);
        $notes           = Notes::whereIn('id', $noteArray)->get();

        // Get all remaining collections for the user
        $userId = $request->user_id;
        
        $collections = Collections::where("user_id", $userId)->get();

        $fullData = $collections->map(function ($collection) {
            $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);

            $noteIds = json_decode($collection->notes, true);
            $notes   = Notes::whereIn('id', $noteIds)->get();

            return [
                'id'               => $collection->id,
                'user_id'          => $collection->user_id,
                'perfume_name'     => $collection->perfume_name,
                'brand'            => $collection->brand,
                'launch_year'      => $collection->launch_year,
                'longevity'        => $collection->longevity,
                'rating'           => $collection->rating,
                'image'            => $collection->image,
                'created_at'       => $collection->created_at,
                'updated_at'       => $collection->updated_at,
                'fragrance_family' => $fragranceFamily,
                'notes'            => $notes,
            ];
        });

        return response()->json([
            'message'    => 'Collection has been deleted successfully!',
            'collection' => $fullData,
        ], 200);

    }

    // please imeplement this response
    public function getCollection()
    {
        $collections = Collections::all();

        $fullData = $collections->map(function ($collection) {
            $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);

            $noteIds = json_decode($collection->notes, true);
            $notes   = Notes::whereIn('id', $noteIds)->get();

            return [
                'id'               => $collection->id,
                'user_id'          => $collection->user_id,
                'perfume_name'     => $collection->perfume_name,
                'brand'            => $collection->brand,
                'launch_year'      => $collection->launch_year,
                'longevity'        => $collection->longevity,
                'rating'           => $collection->rating,
                'image'            => $collection->image,
                'like_dislike'     => $collection->like_dislike,
                'created_at'       => $collection->created_at,
                'updated_at'       => $collection->updated_at,
                'fragrance_family' => $fragranceFamily,
                'notes'            => $notes,
                'tag' => $collection->tag ?? "Not Available"
            ];
        });

        return response()->json([
            'collection' => $fullData,
        ]);
    }

    public function getCollectionByUser($id)
    {
        $collections = Collections::where("user_id", $id)->get();

        $fullData = $collections->map(function ($collection) {
            $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);

            $noteIds = json_decode($collection->notes, true);
            $notes   = Notes::whereIn('id', $noteIds)->get();

            return [
                'id'               => $collection->id,
                'user_id'          => $collection->user_id,
                'perfume_name'     => $collection->perfume_name,
                'brand'            => $collection->brand,
                'launch_year'      => $collection->launch_year,
                'longevity'        => $collection->longevity,
                'rating'           => $collection->rating,
                'like_dislike'     => $collection->like_dislike,
                'image'            => $collection->image,
                'created_at'       => $collection->created_at,
                'updated_at'       => $collection->updated_at,
                'fragrance_family' => $fragranceFamily,
                'notes'            => $notes,
                'tag' => $collection->tag ?? "Not Available"
            ];
        });

        return response()->json([
            'collection' => $fullData,
        ]);
    }

    public function deleteCollection($id)
    {
        $collection = Collections::find($id);

        if (! $collection) {
            return response()->json([
                'message' => 'Collection not found.',
            ], 404);
        }

        $userId      = $collection->user_id;
        $perfumeName = $collection->perfume_name;

        // Delete the collection
        $collection->delete();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $userId;
        $notification->title       = "Collection Deleted";
        $notification->description = "Your collection \"{$perfumeName}\" has been deleted successfully.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Get all remaining collections for the user
        $collections = Collections::where("user_id", $userId)->get();

        $fullData = $collections->map(function ($collection) {
            $fragranceFamily = FragranceFamilies::find($collection->fragrance_family);

            $noteIds = json_decode($collection->notes, true);
            $notes   = Notes::whereIn('id', $noteIds)->get();

            return [
                'id'               => $collection->id,
                'user_id'          => $collection->user_id,
                'perfume_name'     => $collection->perfume_name,
                'brand'            => $collection->brand,
                'launch_year'      => $collection->launch_year,
                'longevity'        => $collection->longevity,
                'rating'           => $collection->rating,
                'image'            => $collection->image,
                'created_at'       => $collection->created_at,
                'updated_at'       => $collection->updated_at,
                'fragrance_family' => $fragranceFamily,
                'notes'            => $notes,
            ];
        });

        return response()->json([
            'message'    => 'Collection has been deleted successfully!',
            'collection' => $fullData,
        ], 200);
    }

    // -------------------------Scent of the Day-------------------------
    public function storeScentOfTheDay(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'collection_id' => 'required|exists:collections,id',
            'date'          => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $collection = Collections::find($request->collection_id);

        // Store scent of the day
        $todayScent                = new ScentOfTheDays();
        $todayScent->collection_id = $request->collection_id;
        $todayScent->user_id       = $collection->user_id;
        $todayScent->date          = $request->date;
        $todayScent->layer_id      = 0;
        $todayScent->is_layer      = 0;
        $todayScent->save();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $collection->user_id;
        $notification->title       = "Scent of the Day Added";
        $notification->description = "You've selected '{$collection->perfume_name}' as your scent of the day for {$request->date}.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Fetch all scent of the day items for this user
        $scentOfTheDayData = ScentOfTheDays::with(['collection' => function ($query) {
            $query->with('fragranceFamily');
        }])
            ->where("user_id", $collection->user_id)
        // ->where('layer_id', 0)
            ->get()
            ->map(function ($item) {
                $collection = $item->collection;

                // Handle notes
                $notes = [];
                if ($collection && $collection->notes) {
                    $noteIds = json_decode($collection->notes, true);
                    $notes   = Notes::whereIn('id', $noteIds)->get();
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'name'       => $item->name,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'collection' => [
                        'id'               => $collection->id ?? null,
                        'perfume_name'     => $collection->perfume_name ?? null,
                        'brand'            => $collection->brand ?? null,
                        'launch_year'      => $collection->launch_year ?? null,
                        'longevity'        => $collection->longevity ?? null,
                        'rating'           => $collection->rating ?? null,
                        'image'            => $collection->image ?? null,
                        'fragrance_family' => $collection->fragranceFamily ?? null,
                        'notes'            => $notes,
                        'created_at'       => $collection->created_at ?? null,
                        'updated_at'       => $collection->updated_at ?? null,
                    ],
                ];
            });

        return response()->json([
            'message'       => 'Scent of the day added successfully.',
            'scentOfTheDay' => $scentOfTheDayData,
        ], 200);
    }

    public function getScentOfTheDay($id)
    {
        $scentOfTheDay = ScentOfTheDays::with(['collection' => function ($query) {
            $query->with('fragranceFamily'); // Assuming relationship exists
        }])
            ->where("user_id", $id)
        // ->where('layer_id', 0)
            ->get()
            ->map(function ($item) {
                $collection = $item->collection;

                // Parse notes
                $notes = [];
                if ($collection && $collection->notes) {
                    $noteIds = json_decode($collection->notes, true);
                    $notes   = Notes::whereIn('id', $noteIds)->get();
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'name'       => $item->name,

                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'collection' => [
                        'id'               => $collection->id ?? null,
                        'perfume_name'     => $collection->perfume_name ?? null,
                        'brand'            => $collection->brand ?? null,
                        'launch_year'      => $collection->launch_year ?? null,
                        'longevity'        => $collection->longevity ?? null,
                        'rating'           => $collection->rating ?? null,
                        'image'            => $collection->image ?? null,
                        'fragrance_family' => $collection->fragranceFamily ?? null,
                        'notes'            => $notes,
                    ],
                ];
            });

        return response([
            'scentOfTheDay' => $scentOfTheDay,
        ], 200)->header("Content-type", "Application/json");
    }

    public function deleteScentOfTheDay($id)
    {
        $scentOfTheDay = ScentOfTheDays::find($id);

        if (! $scentOfTheDay) {
            return response()->json([
                'message' => 'Scent of the day not found.',
            ], 404);
        }

        $userId = $scentOfTheDay->user_id;
        $name   = $scentOfTheDay->name;

        $scentOfTheDay->delete();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $userId;
        $notification->title       = "Scent of the Day Deleted";
        $notification->description = "The scent of the day \"{$name}\" has been deleted successfully.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Fetch updated scent of the day collections
        $scentOfTheDayData = ScentOfTheDays::with(['collection' => function ($query) {
            $query->with('fragranceFamily');
        }])
            ->where("user_id", $userId)
        // ->where('layer_id', 0)
            ->get()
            ->map(function ($item) {
                $collection = $item->collection;

                // Parse notes
                $notes = [];
                if ($collection && $collection->notes) {
                    $noteIds = json_decode($collection->notes, true);
                    $notes   = Notes::whereIn('id', $noteIds)->get();
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'name'       => $item->name,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'collection' => [
                        'id'               => $collection->id ?? null,
                        'perfume_name'     => $collection->perfume_name ?? null,
                        'brand'            => $collection->brand ?? null,
                        'launch_year'      => $collection->launch_year ?? null,
                        'longevity'        => $collection->longevity ?? null,
                        'rating'           => $collection->rating ?? null,
                        'image'            => $collection->image ?? null,
                        'fragrance_family' => $collection->fragranceFamily ?? null,
                        'notes'            => $notes,
                    ],
                ];
            });

        return response()->json([
            'message'       => 'Scent of the day deleted successfully.',
            'scentOfTheDay' => $scentOfTheDayData,
        ], 200);
    }
    // -------------------------Scent of the Day-------------------------

    public function getRecommendations(Request $request)
    {
        $userId = $request->user_id;

        // Step 1: Get all scents (name and brand only)
        $scents = Scents::select('name', 'brand_name')->get()->toArray();

        // Step 2: Get user's perfume collection
        $userCollection = Collections::where('user_id', $userId)
            ->select('perfume_name', 'brand')
            ->get()->toArray();

        if (empty($userCollection)) {
            return response()->json(['error' => 'No perfumes found for this user.'], 404);
        }

        // Step 3: Prepare prompt
        $prompt = "You are a fragrance expert AI. Based on the following user collection, recommend 2 perfumes from the scent list below.\n\n";
        $prompt .= "User Collection (Perfume Name - Brand):\n";
        foreach ($userCollection as $item) {
            $prompt .= "- {$item['perfume_name']} by {$item['brand']}\n";
        }

        $prompt .= "\nAvailable Scent List:\n";
        foreach ($scents as $scent) {
            $prompt .= "- {$scent['name']} by {$scent['brand_name']}\n";
        }

        $prompt .= "\nOnly recommend 2 scents from the scent list that match the user's taste. Respond with the name and brand only, like:\n1. Scent Name by Brand\n2. Scent Name by Brand";

        // Step 4: Call OpenAI API
        $apiKey = env('OPENAI_API_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model'    => 'gpt-4',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'OpenAI API request failed'], 500);
        }

        $reply = $response->json('choices')[0]['message']['content'] ?? '';

        // Step 5: Extract recommended scent names and brands
        preg_match_all('/\d\.\s*(.*?)\s+by\s+(.*)/i', $reply, $matches, PREG_SET_ORDER);

        $recommendedScents = [];

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $userId;
        $notification->title       = "Fragrance Recommendations Ready";
        $notification->description = "We’ve picked 2 scent recommendations just for you. Check them out now!";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        foreach ($matches as $match) {
            $name  = trim($match[1]);
            $brand = trim($match[2]);

            $scent = Scents::with('metas')
                ->whereRaw('LOWER(name) = ?', [Str::lower($name)])
                ->whereRaw('LOWER(brand_name) = ?', [Str::lower($brand)])
                ->first();

            if ($scent) {
                // Format metas into notes and images
                $notes  = [];
                $images = [];

                foreach ($scent->metas as $meta) {
                    if ($meta->parent === 'notes') {
                        $notes[] = [
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    } elseif ($meta->parent === 'images') {
                        $images[] = [
                            'key'    => $meta->key,
                            'value'  => $meta->value,
                            'value2' => $meta->value2,
                        ];
                    }
                }

                $groupedMetas = $scent->metas->groupBy('parent');

                $recommendedScents[] = [
                    'id'          => $scent->id,
                    'name'        => $scent->name,
                    'brand_name'  => $scent->brand_name,
                    'description' => $scent->description,
                    'winter'      => $scent->winter,
                    'summer'      => $scent->summer,
                    'autumn'      => $scent->autumn,
                    'spring'      => $scent->spring,
                    'metas'       => [
                        'images' => $groupedMetas->get('images', collect())->map(function ($meta) {
                            return [
                                'id'     => $meta->id,
                                'key'    => $meta->key,
                                'value'  => $meta->value,
                                'value2' => $meta->value2,
                            ];
                        }),
                        'notes'  => $groupedMetas->get('notes', collect())->map(function ($meta) {
                            return [
                                'id'     => $meta->id,
                                'key'    => $meta->key,
                                'value'  => $meta->value,
                                'value2' => $meta->value2,
                            ];
                        }),
                    ],
                ];
            }
        }

        return response()->json([
            'scents' => $recommendedScents,
        ]);
    }

    public function createCustomLayer(Request $request)
    {
        $request->validate([
            'user_id'                       => 'required|exists:users,id',
            'collection_id'                 => 'required|exists:collections,id',
            'extra_perfumes'                => 'required|array|min:1|max:2',
            'extra_perfumes.*.perfume_name' => 'required|string',
            'extra_perfumes.*.brand'        => 'required|string',
        ]);

        $userId       = $request->user_id;
        $collectionId = $request->collection_id;
        $extras       = $request->extra_perfumes;

        // Get collection
        $mainCollection = Collections::where('id', $collectionId)
            ->where('user_id', $userId)
            ->first();

        if (! $mainCollection) {
            return response()->json([
                'error' => 'Collection not found or does not belong to the user.',
            ], 403);
        }

        // Build layer name and brand list
        $layerNameParts = [$mainCollection->perfume_name];
        $brandNames     = [$mainCollection->brand];

        foreach ($extras as $extra) {
            $layerNameParts[] = $extra['perfume_name'];
            $brandNames[]     = $extra['brand'];
        }

        $layerName = implode(' & ', $layerNameParts);

        // Copy image to layer folder (keeping same name)
        $originalImage = public_path('collection/' . $mainCollection->image);
        $targetFolder  = public_path('layer/');
        $newImage      = $targetFolder . $mainCollection->image;

        if (! File::exists($originalImage)) {
            return response()->json(['error' => 'Original image not found.'], 404);
        }

        if (! File::exists($targetFolder)) {
            File::makeDirectory($targetFolder, 0755, true);
        }

        File::copy($originalImage, $newImage);

        // Save to database
        $layer                = new Layers();
        $layer->user_id       = $userId;
        $layer->collection_id = $collectionId;
        $layer->layer_name    = $layerName;
        $layer->brand_name    = json_encode($brandNames);
        $layer->image         = $mainCollection->image;
        $layer->save();

        $layer->brand_name = json_decode($layer->brand_name);

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $userId;
        $notification->title       = "New Custom Layer Created";
        $notification->description = "You've successfully created a new fragrance layer: \"$layerName\".";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        return response()->json([
            'message' => 'Custom layer created successfully.',
            'layer'   => $layer,
        ]);
    }

    public function deleteLayer($id)
    {
        $layer = Layers::find($id);

        if (! $layer) {
            return response()->json([
                'error' => 'Layer not found.',
            ], 404);
        }

        $userId    = $layer->user_id;
        $layerName = $layer->layer_name;

        // Delete the layer
        $layer->delete();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $userId;
        $notification->title       = "Layer Deleted";
        $notification->description = "The layer \"{$layerName}\" has been deleted successfully.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Get all remaining layers for the user
        $layers = Layers::where("user_id", $userId)->get();

        $fullData = $layers->map(function ($layer) {
            $collection = Collections::find($layer->collection_id);

            $notes = [];
            if ($collection && $collection->notes) {
                $noteIds = json_decode($collection->notes, true);
                $notes   = Notes::whereIn('id', $noteIds)->get();
            }

            return [
                'id'            => $layer->id,
                'user_id'       => $layer->user_id,
                'collection_id' => $layer->collection_id,
                'layer_name'    => $layer->layer_name,
                'brand_name'    => $layer->brand_name ? json_decode($layer->brand_name, true) : [],
                'image'         => $layer->image,
                'created_at'    => $layer->created_at,
                'updated_at'    => $layer->updated_at,
                'notes'         => $notes,
            ];
        });

        return response()->json([
            'message' => 'Layer deleted successfully.',
            'layers'  => $fullData,
        ], 200);
    }

    public function getLayersByUser($user_id)
    {
        $layers = Layers::where('user_id', $user_id)->get();

        if ($layers->isEmpty()) {
            return response()->json([
                'message' => 'No layers found for this user.',
            ], 404);
        }

        // Decode brand_name from JSON string to array
        $layers->transform(function ($layer) {
            $layer->brand_name = json_decode($layer->brand_name);
            return $layer;
        });

        $data = compact("layers");
        return response($data, 200)->header("Content-type", "Application/json");
    }

    // -------------------------Layer of the Day-------------------------

    public function storeLayerOfTheDay(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'layer_id' => 'required|exists:layers,id',
            'date'     => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $layer = Layers::find($request->layer_id);

        // Save layer of the day
        $layerOfTheDay                = new ScentOfTheDays();
        $layerOfTheDay->layer_id      = $request->layer_id;
        $layerOfTheDay->user_id       = $layer->user_id;
        $layerOfTheDay->collection_id = $layer->collection_id;
        $layerOfTheDay->date          = $request->date;
        $layerOfTheDay->scent_id      = null;
        $layerOfTheDay->is_layer      = 1;
        $layerOfTheDay->name          = $layer->layer_name;
        $layerOfTheDay->save();

        $notification              = new Notifications();
        $notification->role        = "user";
        $notification->user_id     = $layer->user_id;
        $notification->title       = "Layer of the Day";
        $notification->description = "Your custom layer \"{$layer->layer_name}\" has been selected as the Layer of the Day for {$request->date}.";
        $notification->status      = 0; // unread
        $notification->created_at  = now();
        $notification->updated_at  = now();
        $notification->save();

        // Fetch all scent of the day items for this user (without any conditions except user_id)
        $scentOfTheDayData = ScentOfTheDays::with(['collection' => function ($query) {
            $query->with('fragranceFamily');
        }, 'layer'])
            ->where("user_id", $layer->user_id)
            ->get()
            ->map(function ($item) {
                $collection = $item->collection;
                $layer      = $item->layer;

                // Handle collection data
                $collectionData = null;
                if ($collection) {
                    $notes = [];
                    if ($collection->notes) {
                        $noteIds = json_decode($collection->notes, true);
                        $notes   = Notes::whereIn('id', $noteIds)->get();
                    }

                    $collectionData = [
                        'id'               => $collection->id,
                        'perfume_name'     => $collection->perfume_name,
                        'brand'            => $collection->brand,
                        'launch_year'      => $collection->launch_year,
                        'longevity'        => $collection->longevity,
                        'rating'           => $collection->rating,
                        'image'            => $collection->image,
                        'fragrance_family' => $collection->fragranceFamily,
                        'notes'            => $notes,
                        'created_at'       => $collection->created_at,
                        'updated_at'       => $collection->updated_at,
                    ];
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'name'       => $item->name,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'is_layer'   => $item->is_layer,
                    'collection' => $collectionData,
                    // 'layer' => $layerData,
                ];
            });

        return response()->json([
            'message'       => 'Layer of the day added successfully.',
            'scentOfTheDay' => $scentOfTheDayData,
        ], 200);
    }

    public function getLayerOfTheDay($userId)
    {
        $layerOfTheDayData = ScentOfTheDays::with('layer')
            ->where('user_id', $userId)
        // ->where('is_layer', 1)
            ->get()
            ->map(function ($item) {
                $layer = $item->layer;

                $notes = [];
                if ($layer && $layer->collection_id) {
                    $collection = Collections::find($layer->collection_id);
                    if ($collection && $collection->notes) {
                        $noteIds = json_decode($collection->notes, true);
                        $notes   = Notes::whereIn('id', $noteIds)->get();
                    }
                }

                // Handle case where layer is null
                if (! $layer) {
                    return [
                        'id'         => $item->id,
                        'user_id'    => $item->user_id,
                        'date'       => $item->date,
                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                        'collection' => null,
                    ];
                }

                // Safely decode brand_name
                $brandName = null;
                if ($layer->brand_name) {
                    $brandName = json_decode($layer->brand_name, true);
                    // Handle JSON decode errors if needed
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        $brandName = $layer->brand_name; // Return as-is if not valid JSON
                    }
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'collection' => [
                        'id'            => $layer->id,
                        'user_id'       => $layer->user_id,
                        'collection_id' => $layer->collection_id,
                        'layer_name'    => $layer->layer_name,
                        'brand_name'    => $brandName,
                        'image'         => $layer->image,
                        'created_at'    => $layer->created_at,
                        'updated_at'    => $layer->updated_at,
                        'notes'         => $notes,
                    ],
                ];
            });

        return response()->json([
            'message'       => 'Layer of the day list fetched successfully.',
            'scentOfTheDay' => $layerOfTheDayData,
        ], 200);
    }

    public function deleteLayerOfTheDay($id)
    {
        $entry = ScentOfTheDays::find($id);

        if (! $entry) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Layer of the day not found.',
            ], 404);
        }

        $userId = $entry->user_id;
        $entry->delete();

        // Fetch all remaining entries for the user after deletion
        $layerOfTheDayData = ScentOfTheDays::with('layer')
            ->where('user_id', $userId)
        // ->where('is_layer', 1)
            ->get()
            ->map(function ($item) {
                $layer = $item->layer;

                $notes = [];
                if ($layer && $layer->collection_id) {
                    $collection = Collections::find($layer->collection_id);
                    if ($collection && $collection->notes) {
                        $noteIds = json_decode($collection->notes, true);
                        $notes   = Notes::whereIn('id', $noteIds)->get();
                    }
                }

                return [
                    'id'         => $item->id,
                    'user_id'    => $item->user_id,
                    'date'       => $item->date,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'collection' => [
                        'id'            => $layer->id ?? null,
                        'user_id'       => $layer->user_id ?? null,
                        'collection_id' => $layer->collection_id ?? null,
                        'layer_name'    => $layer->layer_name ?? null,
                        'brand_name'    => $layer->brand_name ? json_decode($layer->brand_name, true) : null,
                        'image'         => $layer->image ?? null,
                        'created_at'    => $layer->created_at ?? null,
                        'updated_at'    => $layer->updated_at ?? null,
                        'notes'         => $notes,
                    ],
                ];
            });

        return response()->json([
            'message'       => 'Layer of the day deleted successfully.',
            'scentOfTheDay' => $layerOfTheDayData,
        ], 200);
    }
    // -------------------------Layer of the Day-------------------------

    public function recommendWeeklyScents()
    {
        $weekNumber = now()->weekOfYear;

        // 1. Get all users
        $allUsers    = User::all();
        $finalOutput = [];

        foreach ($allUsers as $user) {
            // 2. Check if user already has this week's recommendation
            $existing = WeeklyScentRecommendations::where('user_id', $user->id)
                ->where('week_number', $weekNumber)
                ->first();

            if (! $existing) {
                // 3. Get user collection
                $collections = Collections::where('user_id', $user->id)->get();

                if ($collections->isEmpty()) {
                    continue;
                }

                // 4. Build collection summary
                $userSummary = $collections->map(function ($c) {
                    // Get notes data from the 'notes' table based on the notes IDs
                    $notes = Notes::whereIn('id', json_decode($c->notes))
                        ->get()
                        ->map(function ($note) {
                            return [
                                'id'         => $note->id,
                                'name'       => $note->name,
                                'image'      => $note->image,
                                'created_at' => $note->created_at,
                            ];
                        });

                    // Get fragrance family data from the 'fragrance_family' table based on the fragrance_family ID
                    $fragranceFamily = FragranceFamilies::find($c->fragrance_family);

                    return [
                        'perfume_name'     => $c->perfume_name,
                        'brand'            => $c->brand,
                        'fragrance_family' => [
                            'id'         => $fragranceFamily->id,
                            'name'       => $fragranceFamily->name,
                            'created_at' => $fragranceFamily->created_at,
                        ],
                        'notes'            => $notes,
                        'rating'           => $c->rating,
                    ];
                });

                // 5. Build scent list for AI context (using only collection data)
                $userCollectionSummary = $userSummary->map(function ($item) {
                    $notesNames = implode(', ', $item['notes']->pluck('name')->toArray());
                    return "{$item['perfume_name']} by {$item['brand']}, family: {$item['fragrance_family']['name']}, notes: {$notesNames}, rating: {$item['rating']}";
                })->implode('; ');

                // 6. Build AI prompt
                $prompt = "User's collection: {$userCollectionSummary}. Recommend up to 7 scents ONLY from the user's collection based on similarity or complementarity.";

                // 7. Call OpenAI (using user collection data only)
                $apiKey   = env('OPENAI_API_KEY');
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model'    => 'gpt-4',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

                $content = $response->json('choices.0.message.content');

                // 8. Match response scents to real ones (using the collection data only)
                $matchedScentIds = [];
                foreach ($collections as $collection) {
                    if (str_contains($content, $collection->perfume_name) && str_contains($content, $collection->brand)) {
                        $matchedScentIds[] = $collection->id;
                    }
                }

                // Limit to 7 scents if more than 7 are matched
                $matchedScentIds = array_slice($matchedScentIds, 0, 7);

                // 9. Store recommendation
                WeeklyScentRecommendations::create([
                    'user_id'                    => $user->id,
                    'week_number'                => $weekNumber,
                    'recommended_collection_ids' => json_encode($matchedScentIds),
                ]);
            }

            // 10. Return latest 2 weeks recommendations
            $latestRecommendations = WeeklyScentRecommendations::where('user_id', $user->id)
                ->orderByDesc('week_number')
                ->take(2)
                ->get();

            $weeklyScents = $latestRecommendations->map(function ($rec) {
                $collections       = Collections::whereIn('id', json_decode($rec->recommended_collection_ids))->get();
                $scentsWithDetails = $collections->map(function ($c) {
                    // Get notes data from the 'notes' table based on the notes IDs
                    $notes = Notes::whereIn('id', json_decode($c->notes))
                        ->get()
                        ->map(function ($note) {
                            return [
                                'id'         => $note->id,
                                'name'       => $note->name,
                                'image'      => $note->image,
                                'created_at' => $note->created_at,
                            ];
                        });

                    // Get fragrance family data from the 'fragrance_family' table based on the fragrance_family ID
                    $fragranceFamily = FragranceFamilies::find($c->fragrance_family);

                    return [
                        'id'               => $c->id,
                        'perfume_name'     => $c->perfume_name,
                        'brand'            => $c->brand,
                        'launch_year'      => $c->launch_year,
                        'longevity'        => $c->longevity,
                        'rating'           => $c->rating,

                        'image'            => $c->image,
                        'fragrance_family' => [
                            'id'         => $fragranceFamily->id,
                            'name'       => $fragranceFamily->name,
                            'created_at' => $fragranceFamily->created_at,
                        ],
                        'notes'            => $notes,

                    ];
                });

                return [
                    'week'   => $rec->week_number,
                    'scents' => $scentsWithDetails,
                ];
            });

            $finalOutput[] = [
                'user_id'          => $user->id,
                'latest_two_weeks' => $weeklyScents,
            ];
        }

        return response()->json([
            'message' => 'Weekly scent recommendations generated for all users.',
            'users'   => $finalOutput,
        ]);
    }

    public function getWeeklyScentByUser($userId)
    {
        // Get the latest 2 weeks of scent recommendations for the specific user
        $recommendations = WeeklyScentRecommendations::where('user_id', $userId)->orderByDesc('week_number')->take(2)->get();

        // Map through the recommendations to get the related scents and their details
        $result = $recommendations->map(function ($rec) use ($userId) {
            // Get the scents that were recommended for this week
            $scents = Collections::whereIn('id', json_decode($rec->recommended_collection_ids))
                ->where('user_id', $userId)
                ->get();

            // Prepare the scent data with the necessary details
            $scentsWithDetails = $scents->map(function ($scent) {
                //    here we get notes data
                $notes = Notes::whereIn('id', json_decode($scent->notes))
                    ->get()
                    ->map(function ($note) {
                        return [
                            'id'         => $note->id,
                            'name'       => $note->name,
                            'image'      => $note->image,
                            'created_at' => $note->created_at,
                        ];
                    });

                //    here we get fragrace data
                $fragranceFamily = FragranceFamilies::find($scent->fragrance_family);

                return [
                    'id'               => $scent->id,
                    'perfume_name'     => $scent->perfume_name,
                    'brand'            => $scent->brand,
                    'launch_year'      => $scent->launch_year,
                    'longevity'        => $scent->longevity,
                    'rating'           => $scent->rating,
                    'image'            => $scent->image,
                    'fragrance_family' => [
                        'id'         => $fragranceFamily->id,
                        'name'       => $fragranceFamily->name,
                        'created_at' => $fragranceFamily->created_at,
                    ],
                    'notes'            => $notes,
                ];
            });

            return [
                'week'       => $rec->week_number,
                'collection' => $scentsWithDetails,
            ];
        });

        return response()->json([
            'user_id'         => $userId,
            'recommendations' => $result,
        ]);
    }
    public function likeDislike(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'scent_id'     => 'required|exists:scents,id',
            'user_id'      => 'required|exists:users,id',
            'like_dislike' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $existing = LikeDislike::where('scent_id', $request->scent_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($existing) {
            if ($existing->like_dislike == $request->like_dislike) {
                return response()->json([
                    'message' => $request->like_dislike == 1
                    ? 'You have already liked this scent.'
                    : 'You have already disliked this scent.',
                    'data'    => LikeDislike::where('user_id', $request->user_id)->get(),
                ], 409);
            } else {
                $existing->like_dislike = $request->like_dislike;
                $existing->save();

                return response()->json([
                    'message' => $request->like_dislike == 1
                    ? 'You have changed your reaction to like.'
                    : 'You have changed your reaction to dislike.',
                    'data'    => LikeDislike::where('user_id', $request->user_id)->get(),
                ]);
            }
        }

        $data               = new LikeDislike();
        $data->scent_id     = $request->scent_id;
        $data->user_id      = $request->user_id;
        $data->like_dislike = $request->like_dislike;
        $data->save();

        return response()->json([
            'message' => $request->like_dislike == 1
            ? 'You have liked this scent.'
            : 'You have disliked this scent.',
            'data'    => LikeDislike::where('user_id', $request->user_id)->get(),
        ]);
    }

    public function collectionReact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'       => 'required|exists:users,id',
            'collection_id' => 'required|exists:collections,id',
            'like_dislike'  => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $collection = Collections::where('id', $request->collection_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($collection) {
            if ($collection->like_dislike == $request->like_dislike) {
                $message = $request->like_dislike == 1
                ? 'You have already liked this collection.'
                : 'You have already disliked this collection.';
            } else {
                $collection->like_dislike = $request->like_dislike;
                $collection->save();

                $message = $request->like_dislike == 1
                ? 'You have changed your reaction to like.'
                : 'You have changed your reaction to dislike.';
            }
        } else {
            $collection               = Collections::find($request->collection_id);
            $collection->like_dislike = $request->like_dislike;
            $collection->save();

            $message = $request->like_dislike == 1
            ? 'You have liked this collection.'
            : 'You have disliked this collection.';
        }

        $userCollections = Collections::where('user_id', $request->user_id)->get();

        $fullData = $userCollections->map(function ($col) {
            $fragranceFamily = FragranceFamilies::find($col->fragrance_family);
            $noteIds         = json_decode($col->notes, true);
            $notes           = Notes::whereIn('id', $noteIds)->get();

            return [
                'id'               => $col->id,
                'user_id'          => $col->user_id,
                'perfume_name'     => $col->perfume_name,
                'brand'            => $col->brand,
                'launch_year'      => $col->launch_year,
                'longevity'        => $col->longevity,
                'rating'           => $col->rating,
                'image'            => $col->image,
                'like_dislike'     => $col->like_dislike,
                'created_at'       => $col->created_at,
                'updated_at'       => $col->updated_at,
                'fragrance_family' => $fragranceFamily,
                'notes'            => $notes,
            ];
        });

        return response()->json([
            'message'    => $message,
            'collection' => $fullData,
        ]);

    }

    public function getLikeDislike(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ]);
        }
        $data = LikeDislike::where('user_id', $request->user_id)->get();
        return response()->json([
            'data' => $data,
        ]);
    }

}
